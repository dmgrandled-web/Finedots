/* FineDots Employee Portal — server API.
   Every request from the browser lands here. Nothing in the database is
   reachable from the browser directly; this module is the only door. */
import { createClient } from "@supabase/supabase-js";
import { supabaseAdmin } from "@/integrations/supabase/client.server";
import { mergeEmployeeDoc, maySettingKey, mergeCompanyData, type Sess } from "./portal-merge.server";

const SESSION_HOURS = 12;
const SESSION_IDLE_MIN = 10;      // required: signed out after 10 idle minutes
const OTP_MINUTES = 5;
const OTP_RESEND_COOLDOWN_SEC = 60;
const OTP_MAX_ATTEMPTS = 5;

const nowMs = () => Date.now();
const db = () => supabaseAdmin as any;

export class ApiError extends Error {
  constructor(public error: string, message: string, public status = 400, public extra: Record<string, unknown> = {}) {
    super(message);
  }
}
function fail(error: string, message: string, status = 400, extra: Record<string, unknown> = {}): never {
  throw new ApiError(error, message, status, extra);
}

/* ---- identity helpers ---- */
export const normEmail = (e: unknown) => String(e ?? "").trim().toLowerCase();
export const validEmail = (e: string) => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(e);
export const normMobile = (m: unknown) => {
  const digits = String(m ?? "").replace(/\D/g, "");
  return digits.length > 10 ? digits.slice(-10) : digits;
};
const isMobileInput = (v: string) => /^[+\d][\d\s\-()]{5,}$/.test(v.trim());
const maskEmail = (e: string) => {
  const [u, d] = e.split("@");
  if (!d || !u) return "your registered email";
  const head = u.slice(0, Math.min(2, u.length));
  return `${head}${"•".repeat(Math.max(2, u.length - 2))}@${d}`;
};

async function sha256Hex(s: string) {
  const buf = await crypto.subtle.digest("SHA-256", new TextEncoder().encode(s));
  return [...new Uint8Array(buf)].map((b) => b.toString(16).padStart(2, "0")).join("");
}
const randHex = (bytes: number) =>
  [...crypto.getRandomValues(new Uint8Array(bytes))].map((b) => b.toString(16).padStart(2, "0")).join("");

/* ---- request context ---- */
export type Ctx = {
  path: string;
  method: string;
  body: Record<string, any>;
  query: URLSearchParams;
  token: string;
  csrf: string;
  ip: string;
  ua: string;
  origin?: string;
};
export const inp = (c: Ctx, key: string, dflt: any = null) =>
  key in c.body ? c.body[key] : (c.query.get(key) ?? dflt);

/* ---- audit ---- */
async function audit(c: Ctx, s: Sess | null, action: string, target: string | null = null, detail: any = null) {
  try {
    await db().from("portal_audit_log").insert({
      ts: nowMs(), uid: s?.uid ?? null, role: s?.role ?? null,
      action, target, detail, ip: c.ip,
    });
  } catch { /* auditing must never break a request */ }
}

/* ---- sessions ---- */
async function issueSession(uid: string, role: string, refId: string | null, c: Ctx) {
  const token = randHex(32);
  const csrf = randHex(16);
  const now = nowMs();
  await db().from("portal_sessions").insert({
    token_hash: await sha256Hex(token), uid, role, ref_id: refId, csrf,
    created_at: now, last_seen: now, expires_at: now + SESSION_HOURS * 3600 * 1000,
    ip: c.ip, ua: c.ua,
  });
  return { token, csrf };
}

export async function currentSession(c: Ctx, required = true): Promise<Sess | null> {
  if (!c.token) {
    if (required) fail("not_authenticated", "Please sign in again.", 401);
    return null;
  }
  const hash = await sha256Hex(c.token);
  const { data: s } = await db().from("portal_sessions").select("*").eq("token_hash", hash).maybeSingle();
  const now = nowMs();
  if (!s) {
    if (required) fail("not_authenticated", "Please sign in again.", 401);
    return null;
  }
  if (Number(s.expires_at) < now) {
    await db().from("portal_sessions").delete().eq("token_hash", hash);
    if (required) fail("session_expired", "Your session has expired. Please sign in again.", 401);
    return null;
  }
  if (now - Number(s.last_seen) > SESSION_IDLE_MIN * 60 * 1000) {
    await db().from("portal_sessions").delete().eq("token_hash", hash);
    if (required) fail("session_idle", "You were signed out after 10 minutes of inactivity.", 401);
    return null;
  }
  await db().from("portal_sessions").update({ last_seen: now }).eq("token_hash", hash);
  return s as Sess;
}

async function requireRole(c: Ctx, roles: string | string[]) {
  const s = (await currentSession(c, true))!;
  const list = Array.isArray(roles) ? roles : [roles];
  if (!list.includes(s.role)) {
    fail("forbidden", `This is a ${list.join(" or ")}-only action; your account is signed in as ${s.role}.`, 403,
      { yourRole: s.role, requiredRole: list });
  }
  return s;
}
async function requireCsrf(c: Ctx) {
  if (["GET", "HEAD", "OPTIONS"].includes(c.method)) return;
  const s = (await currentSession(c, true))!;
  if (!c.csrf || c.csrf !== s.csrf) {
    fail("bad_csrf", "Your session token did not match. Refresh the page and try again.", 419);
  }
}

/* ---- data shaping ---- */
function decodeDoc(row: any) {
  const doc: Record<string, any> = { ...(row.doc ?? {}) };
  if (String(row.name ?? "").trim() !== "") doc["name"] = row.name;
  if (row.email) doc["email"] = row.email;
  if (row.department) doc["department"] = row.department;
  if (row.designation) doc["designation"] = row.designation;
  doc["id"] = row.id ?? doc["id"] ?? "";
  doc["_v"] = Number(row.version);
  doc["_updated"] = Number(row.updated_at);
  return doc;
}
function directoryEntry(row: any) {
  const doc = row.doc ?? {};
  return {
    id: row.id, name: row.name, department: row.department, designation: row.designation,
    role: row.role_name, dob: row.dob, doj: row.doj, photo: doc.photo ?? "",
  };
}

async function teamIdsOf(mid: string) {
  const { data: m } = await db().from("portal_managers").select("team, dept").eq("mid", mid).maybeSingle();
  if (!m) return [] as string[];
  const team: string[] = Array.isArray(m["team"]) ? m["team"] : [];
  const { data: emps } = await db()
    .from("portal_employees").select("id, department, manager_id").is("deleted_at", null);
  const ids: string[] = [];
  for (const e of emps ?? []) {
    if (e.manager_id === mid) { ids.push(e.id); continue; }
    if (team.includes(e.id)) { ids.push(e.id); continue; }
    if (!team.length && m["dept"] && !e.manager_id &&
        String(e.department ?? "").toLowerCase() === String(m["dept"]).toLowerCase()) ids.push(e.id);
  }
  return [...new Set(ids)];
}

async function visibleEmployeeIds(s: Sess) {
  if (s.role === "admin") {
    const { data } = await db().from("portal_employees").select("id").is("deleted_at", null);
    return (data ?? []).map((r: any) => r.id as string);
  }
  if (s.role === "manager") return teamIdsOf(s.ref_id ?? "");
  return s.ref_id ? [s.ref_id] : [];
}
async function mayWriteEmployee(s: Sess, empId: string) {
  if (s.role === "admin") return true;
  if (s.role === "manager") return (await teamIdsOf(s.ref_id ?? "")).includes(empId);
  return false;
}

/* ---- sign-in: identity lookup -------------------------------------------
   An employee signs in with their registered mobile number OR their
   registered email. Either way the one-time code goes to the email on
   their record — the identifier is only how we find them. */
type Account = { uid: string; role: string; refId: string | null; name: string; email: string; empId: string | null };

async function lookupAccount(identifier: string): Promise<Account | null> {
  const raw = identifier.trim();
  const email = normEmail(raw);
  const mobile = normMobile(raw);
  const byMobile = isMobileInput(raw) && mobile.length >= 10;

  if (byMobile) {
    const { data: e } = await db().from("portal_employees")
      .select("id, name, email, mobile").is("deleted_at", null).eq("active", true).eq("mobile", mobile).maybeSingle();
    if (e) {
      const { data: u } = await db().from("portal_users").select("emp_id, active").eq("uid", `emp:${e.id}`).maybeSingle();
      if (u && u.active === false) return null;
      return { uid: `emp:${e.id}`, role: "employee", refId: e.id, name: e.name, email: normEmail(e.email), empId: u?.emp_id ?? e.id };
    }
    const { data: u2 } = await db().from("portal_users")
      .select("uid, role, ref_id, email, emp_id, active").eq("mobile", mobile).maybeSingle();
    if (u2 && u2.active !== false) {
      return { uid: u2.uid, role: u2.role, refId: u2.ref_id, name: u2.role === "admin" ? "HR Desk" : "", email: normEmail(u2.email), empId: u2.emp_id };
    }
    return null;
  }

  if (!validEmail(email)) return null;

  const { data: e } = await db().from("portal_employees")
    .select("id, name, email").is("deleted_at", null).eq("active", true).eq("email", email).maybeSingle();
  if (e) {
    const { data: u } = await db().from("portal_users").select("emp_id, active").eq("uid", `emp:${e.id}`).maybeSingle();
    if (u && u.active === false) return null;
    return { uid: `emp:${e.id}`, role: "employee", refId: e.id, name: e.name, email, empId: u?.emp_id ?? e.id };
  }
  const { data: m } = await db().from("portal_managers")
    .select("mid, name, email").eq("active", true).eq("email", email).maybeSingle();
  if (m) {
    const { data: u } = await db().from("portal_users").select("emp_id, active").eq("uid", `mgr:${m["mid"]}`).maybeSingle();
    if (u && u.active === false) return null;
    return { uid: `mgr:${m["mid"]}`, role: "manager", refId: m["mid"], name: m["name"], email, empId: u?.emp_id ?? null };
  }
  const { data: u3 } = await db().from("portal_users")
    .select("uid, role, ref_id, email, emp_id, active").eq("email", email).maybeSingle();
  if (u3 && u3.active !== false) {
    return { uid: u3.uid, role: u3.role, refId: u3.ref_id, name: u3.role === "admin" ? "HR Desk" : "", email, empId: u3.emp_id };
  }

  /* First run only: the very first email to sign in becomes the HR / Admin
     account, because an empty portal has nobody who could grant it. Once that
     account exists this branch can never be reached again. */
  const { count } = await db().from("portal_users").select("uid", { count: "exact", head: true });
  if (!count) {
    return { uid: "admin", role: "admin", refId: null, name: "HR Desk", email, empId: "HR001" };
  }
  return null;
}

async function ensureUserRow(a: Account) {
  const { data } = await db().from("portal_users").select("uid").eq("uid", a.uid).maybeSingle();
  if (data) {
    await db().from("portal_users").update({ email: a.email || null }).eq("uid", a.uid);
    return;
  }
  await db().from("portal_users").insert({
    uid: a.uid, role: a.role, ref_id: a.refId, emp_id: a.empId,
    email: a.email || null, active: true, created_at: nowMs(),
  });
}

/* ---- one-time codes ----------------------------------------------------
   Delivery and verification of the code itself are handled by Lovable
   Cloud auth; the code never exists in this project's own tables. */
function authClient() {
  const clean = (v: unknown) => String(v ?? "").trim().replace(/^["']|["']$/g, "");
  const env = (import.meta as any)?.env ?? {};
  const url =
    clean(process.env["SUPABASE_URL"]) ||
    clean(process.env["VITE_SUPABASE_URL"]) ||
    clean(env.VITE_SUPABASE_URL);
  const key =
    clean(process.env["SUPABASE_PUBLISHABLE_KEY"]) ||
    clean(process.env["VITE_SUPABASE_PUBLISHABLE_KEY"]) ||
    clean(env.VITE_SUPABASE_PUBLISHABLE_KEY);
  if (!/^https?:\/\//.test(url) || !key) {
    fail(
      "config",
      "Sign-in is temporarily unavailable: the backend connection is not configured.",
      503,
    );
  }
  return createClient(url, key, {
    auth: { persistSession: false, autoRefreshToken: false },
    global: {
      fetch: (input: any, init: any) => {
        const h = new Headers(init?.headers);
        if (key.startsWith("sb_") && h.get("Authorization") === `Bearer ${key}`) h.delete("Authorization");
        h.set("apikey", key);
        return fetch(input, { ...init, headers: h });
      },
    },
  });
}

async function ensureAuthUser(email: string) {
  const { data } = await db().auth.admin.listUsers({ page: 1, perPage: 200 });
  const found = (data?.users ?? []).find((u: any) => normEmail(u.email) === email);
  if (found) return;
  await db().auth.admin.createUser({ email, email_confirm: true });
}

/* Shared tail of every sign-in: check the account is still live, note the
   login and hand back a fresh portal session. */
async function finishLogin(a: Account, c: Ctx) {
  await ensureUserRow(a);
  let name = a.name || (a.role === "admin" ? "HR Desk" : "");
  if (a.role === "employee" && a.refId) {
    const { data: e } = await db().from("portal_employees").select("name, active").eq("id", a.refId).maybeSingle();
    if (!e || e.active === false) fail("account_inactive", "This account has been deactivated. Contact HR.", 401);
    name = e.name;
  } else if (a.role === "manager" && a.refId) {
    const { data: m } = await db().from("portal_managers").select("name, active").eq("mid", a.refId).maybeSingle();
    if (!m || m.active === false) fail("account_inactive", "This account has been deactivated. Contact HR.", 401);
    name = m["name"];
  }
  await db().from("portal_users").update({ last_login: nowMs() }).eq("uid", a.uid);
  const sess = await issueSession(a.uid, a.role, a.refId, c);
  await audit(c, { uid: a.uid, role: a.role, ref_id: a.refId, csrf: "" }, "login", a.refId, { role: a.role });
  return { role: a.role, id: a.refId, name, empId: a.empId, csrf: sess.csrf, token: sess.token, idleMinutes: SESSION_IDLE_MIN };
}

/* ---- endpoints ---- */
export async function handle(c: Ctx): Promise<any> {
  switch (c.path) {
    /* ============ auth ============ */
    case "auth/request-otp": {
      const identifier = String(inp(c, "identifier", "") ?? "").trim();
      if (!identifier) fail("bad_request", "Enter your mobile number or registered email.");
      const a = await lookupAccount(identifier);
      if (!a) fail("no_account", "We could not find an active account for that mobile number or email. Check with HR.", 404);
      if (!a.email || !validEmail(a.email)) {
        fail("no_email", "There is no email address on your record, so a code cannot be sent. Ask HR to add one.", 400);
      }

      const key = `${a.uid}:login`;
      const now = nowMs();
      const { data: recent } = await db().from("portal_otp_requests")
        .select("*").eq("identifier", key).eq("consumed", false)
        .order("id", { ascending: false }).limit(1).maybeSingle();
      if (recent && now - Number(recent.last_sent_at) < OTP_RESEND_COOLDOWN_SEC * 1000) {
        const wait = Math.ceil((OTP_RESEND_COOLDOWN_SEC * 1000 - (now - Number(recent.last_sent_at))) / 1000);
        fail("cooldown", `Please wait ${wait} more second(s) before asking for another code.`, 429, { retryAfter: wait });
      }

      await ensureUserRow(a);
      await ensureAuthUser(a.email);
      const { error } = await authClient().auth.signInWithOtp({
        email: a.email,
        options: {
          shouldCreateUser: false,
          ...(c.origin ? { emailRedirectTo: `${c.origin}/auth/callback` } : {}),
        },
      });
      if (error) fail("mail_failed", "The code could not be emailed just now. Try again in a minute.", 502);

      await db().from("portal_otp_requests").update({ consumed: true }).eq("identifier", key).eq("consumed", false);
      await db().from("portal_otp_requests").insert({
        identifier: key, purpose: "login", expires_at: now + OTP_MINUTES * 60 * 1000,
        last_sent_at: now, created_at: now, ip: c.ip,
      });
      await audit(c, null, "otp_sent", a.uid);
      return { sentTo: maskEmail(a.email), validMinutes: OTP_MINUTES };
    }

    case "auth/verify-otp": {
      const identifier = String(inp(c, "identifier", "") ?? "").trim();
      const code = String(inp(c, "code", "") ?? "").replace(/\s/g, "");
      if (!identifier || !code) fail("bad_request", "Enter the code we emailed you.");
      const a = await lookupAccount(identifier);
      if (!a || !a.email) fail("no_account", "We could not find an active account for that mobile number or email.", 404);

      const key = `${a.uid}:login`;
      const { data: rec } = await db().from("portal_otp_requests")
        .select("*").eq("identifier", key).eq("consumed", false)
        .order("id", { ascending: false }).limit(1).maybeSingle();
      if (!rec) fail("otp_expired", "That code has expired. Ask for a new one.", 401);
      if (Number(rec.expires_at) < nowMs()) {
        await db().from("portal_otp_requests").update({ consumed: true }).eq("id", rec.id);
        fail("otp_expired", "That code has expired. Ask for a new one.", 401);
      }
      if (Number(rec.attempts) >= OTP_MAX_ATTEMPTS) {
        await db().from("portal_otp_requests").update({ consumed: true }).eq("id", rec.id);
        fail("otp_expired", "Too many wrong attempts. Ask for a new code.", 401);
      }

      const { data: v, error } = await authClient().auth.verifyOtp({ email: a.email, token: code, type: "email" });
      if (error || !v?.user) {
        await db().from("portal_otp_requests").update({ attempts: Number(rec.attempts) + 1 }).eq("id", rec.id);
        await audit(c, null, "otp_failed", a.uid);
        fail("bad_otp", "That code is not right.", 401);
      }
      await db().from("portal_otp_requests").delete().eq("id", rec.id);

      return await finishLogin(a, c);
    }

    /* Sign-in finished by tapping the link in the email instead of typing the
       code. The browser hands us the token the email created; we check it with
       Lovable Cloud auth and then open the same portal session. */
    case "auth/exchange": {
      const accessToken = String(inp(c, "accessToken", "") ?? "").trim();
      if (!accessToken) fail("bad_request", "That sign-in link is incomplete. Ask for a new code.");
      const { data: v, error } = await authClient().auth.getUser(accessToken);
      if (error || !v?.user?.email) fail("bad_otp", "That sign-in link has expired. Ask for a new code.", 401);
      const a = await lookupAccount(normEmail(v.user.email));
      if (!a) fail("no_account", "We could not find an active account for that email address.", 404);
      await db().from("portal_otp_requests").update({ consumed: true }).eq("identifier", `${a.uid}:login`).eq("consumed", false);
      return await finishLogin(a, c);
    }

    case "auth/me": {
      const s = await currentSession(c, false);
      if (!s) return { authenticated: false };
      const { data: u } = await db().from("portal_users").select("emp_id").eq("uid", s.uid).maybeSingle();
      let name = "HR Desk";
      if (s.role === "manager") {
        const { data } = await db().from("portal_managers").select("name").eq("mid", s.ref_id).maybeSingle();
        name = data?.name ?? "Manager";
      } else if (s.role === "employee") {
        const { data } = await db().from("portal_employees").select("name").eq("id", s.ref_id).maybeSingle();
        name = data?.name ?? "Employee";
      }
      return { authenticated: true, role: s.role, id: s.ref_id, name, csrf: s.csrf, empId: u?.emp_id ?? null, idleMinutes: SESSION_IDLE_MIN };
    }

    case "auth/logout": {
      const s = await currentSession(c, false);
      if (s) {
        await audit(c, s, "logout", s.ref_id ?? s.uid);
        await db().from("portal_sessions").delete().eq("token_hash", await sha256Hex(c.token));
      }
      return { loggedOut: true };
    }

    /* ============ bootstrap ============ */
    case "bootstrap": {
      const s = (await currentSession(c, true))!;
      const ids = await visibleEmployeeIds(s);
      const employees: Record<string, any> = {};
      if (ids.length) {
        const { data } = await db().from("portal_employees").select("*").is("deleted_at", null).in("id", ids);
        for (const r of data ?? []) employees[r.id] = decodeDoc(r);
      }
      const directory: Record<string, any> = {};
      const { data: dir } = await db().from("portal_employees").select("*").is("deleted_at", null).eq("active", true);
      for (const r of dir ?? []) directory[r.id] = directoryEntry(r);

      const settings: Record<string, any> = {};
      const { data: st } = await db().from("portal_settings").select("*");
      for (const r of st ?? []) settings[r.skey] = { doc: r.doc, v: Number(r.version) };

      const managers = await managerMap(s.role === "admin");
      return { me: { role: s.role, id: s.ref_id, csrf: s.csrf }, employees, directory, managers, settings, serverTime: nowMs() };
    }

    /* ============ employees ============ */
    case "employees/save": {
      await requireCsrf(c);
      const s = await requireRole(c, ["admin", "manager", "employee"]);
      const saved: Record<string, number> = {};
      const conflicts: Record<string, any> = {};
      const notes: string[] = [];

      for (const item of (inp(c, "changed", []) ?? []) as any[]) {
        const id = String(item?.id ?? "");
        const doc = item?.doc;
        const ver = Number(item?.version ?? 0);
        if (!id || !doc || typeof doc !== "object") continue;

        const { data: row } = await db().from("portal_employees").select("*").eq("id", id).maybeSingle();

        if (row && item.isNew) {
          notes.push(`${id}: that Employee ID already belongs to ${row.name || "another employee"} — use a different ID`);
          continue;
        }
        if (!row && s.role !== "admin") { notes.push(`${id}: only HR can create records`); continue; }
        if (row && !(await mayWriteEmployee(s, id)) && !(s.role === "employee" && s.ref_id === id)) {
          notes.push(`${id}: not yours to edit`); continue;
        }

        if (!row) {
          const email = normEmail(doc.email ?? "");
          if (email !== "" && !validEmail(email)) { notes.push(`${id}: that email address does not look valid`); continue; }
          const mobile = normMobile(doc.mobile ?? "");
          if (!email && !mobile) { notes.push(`${id}: add a mobile number or an email — sign-in needs one of them`); continue; }
          const fresh = { ...doc, id, email, mobile };
          const { error } = await db().from("portal_employees").insert({
            id, name: fresh.name ?? "", email: email || null, mobile: mobile || null,
            department: fresh.department ?? null, designation: fresh.designation ?? null,
            role_name: fresh.role ?? null, manager_id: fresh.managerId || null,
            emp_type: fresh.empType ?? "fulltime", dob: fresh.dob || null, doj: fresh.doj || null,
            active: true, doc: fresh, version: 1, updated_at: nowMs(), updated_by: s.uid,
          });
          if (error) {
            notes.push(`${id}: ${/duplicate|unique/i.test(error.message) ? "that email address is already on another record" : "could not be saved"}`);
            continue;
          }
          await db().from("portal_users").upsert({
            uid: `emp:${id}`, role: "employee", ref_id: id, emp_id: id.toUpperCase(),
            email: email || null, mobile: mobile || null, active: true, created_at: nowMs(),
          }, { onConflict: "uid" });
          await audit(c, s, "employee_create", id);
          saved[id] = 1;
          continue;
        }

        const existing = (row.doc ?? {}) as Record<string, any>;
        if (ver && Number(row.version) !== ver) { conflicts[id] = decodeDoc(row); continue; }
        const rejected: string[] = [];
        const merged = mergeEmployeeDoc(existing, doc, s, rejected);
        for (const r of rejected) notes.push(`${id} — ${r}`);
        merged["id"] = id;

        if (JSON.stringify(merged) === JSON.stringify(existing)) { saved[id] = Number(row.version); continue; }
        const emailCheck = normEmail(merged["email"] ?? row.email ?? "");
        if (emailCheck !== "" && !validEmail(emailCheck)) { notes.push(`${id}: that email address does not look valid`); continue; }
        merged["email"] = emailCheck;
        const mobileCheck = normMobile(merged["mobile"] ?? row.mobile ?? "");
        merged["mobile"] = mobileCheck;

        const newVer = Number(row.version) + 1;
        const { data: upd, error } = await db().from("portal_employees").update({
          name: merged["name"] ?? "", email: emailCheck || null, mobile: mobileCheck || null,
          department: merged["department"] ?? null, designation: merged["designation"] ?? null,
          role_name: merged["role"] ?? null, manager_id: merged["managerId"] || null,
          emp_type: merged["empType"] ?? "fulltime", dob: merged["dob"] || null, doj: merged["doj"] || null,
          doc: merged, version: newVer, updated_at: nowMs(), updated_by: s.uid,
        }).eq("id", id).eq("version", Number(row.version)).select("id");
        if (error) {
          notes.push(`${id}: ${/duplicate|unique/i.test(error.message) ? "that email address is already on another record" : "could not be saved"}`);
          continue;
        }
        if (!upd || !upd.length) {
          const { data: again } = await db().from("portal_employees").select("*").eq("id", id).maybeSingle();
          if (again) conflicts[id] = decodeDoc(again);
          continue;
        }
        await db().from("portal_users").update({ email: emailCheck || null, mobile: mobileCheck || null }).eq("uid", `emp:${id}`);
        await audit(c, s, "employee_save", id, { by: s.role });
        saved[id] = newVer;
      }

      for (const id of (inp(c, "deleted", []) ?? []) as string[]) {
        if (s.role !== "admin") { notes.push(`${id}: only HR can remove records`); continue; }
        await db().from("portal_employees")
          .update({ deleted_at: nowMs(), active: false, email: null, mobile: null }).eq("id", id);
        await db().from("portal_users").update({ active: false }).eq("uid", `emp:${id}`);
        await audit(c, s, "employee_delete", id);
      }
      return { saved, conflicts, notes, serverTime: nowMs() };
    }

    /* ============ settings ============ */
    case "settings/save": {
      await requireCsrf(c);
      const s = await requireRole(c, ["admin", "manager"]);
      const key = String(inp(c, "key", "") ?? "");
      let doc = inp(c, "doc", null);
      const ver = Number(inp(c, "version", 0) ?? 0);
      if (!maySettingKey(s, key)) fail("forbidden", "Your account cannot change that setting.", 403);
      if (!doc || typeof doc !== "object") fail("bad_request", "Nothing to save.");

      const { data: row } = await db().from("portal_settings").select("*").eq("skey", key).maybeSingle();
      if (!row) {
        await db().from("portal_settings").insert({ skey: key, doc, version: 1, updated_at: nowMs(), updated_by: s.uid });
        return { version: 1 };
      }
      if (ver && Number(row.version) !== ver) return { conflict: true, doc: row.doc, version: Number(row.version) };
      if (key === "companyData") doc = mergeCompanyData(row.doc ?? {}, doc, s);
      const newVer = Number(row.version) + 1;
      const { data: upd } = await db().from("portal_settings")
        .update({ doc, version: newVer, updated_at: nowMs(), updated_by: s.uid })
        .eq("skey", key).eq("version", Number(row.version)).select("skey");
      if (!upd || !upd.length) {
        const { data: again } = await db().from("portal_settings").select("*").eq("skey", key).maybeSingle();
        return { conflict: true, doc: again?.doc, version: Number(again?.version ?? 0) };
      }
      await audit(c, s, "settings_save", key, { by: s.role });
      return { version: newVer };
    }

    /* ============ managers & access ============ */
    case "managers/save": {
      await requireCsrf(c);
      const s = await requireRole(c, "admin");
      const m = (inp(c, "manager", {}) ?? {}) as Record<string, any>;
      const editingMid = String(m["mid"] ?? "");
      const empId = String(m["empId"] ?? "").trim().toUpperCase();
      const email = normEmail(m["email"] ?? "");
      const mobile = normMobile(m["mobile"] ?? "");
      if (email !== "" && !validEmail(email)) fail("bad_email", "That email address does not look valid.");
      if (!email) fail("bad_email", "A manager needs an email address — the sign-in code is sent there.");

      if (!editingMid) {
        if (!empId) fail("bad_request", "Give this manager an Employee ID, e.g. MGR001.");
        const { data: dup } = await db().from("portal_users").select("uid").eq("emp_id", empId).maybeSingle();
        if (dup) fail("duplicate_empid", "That Employee ID is already in use.");
        const mid = "m" + randHex(6);
        await db().from("portal_managers").insert({
          mid, name: m["name"] ?? "", email, dept: m["dept"] ?? null,
          team: Array.isArray(m["team"]) ? m["team"] : [], active: true, version: 1, updated_at: nowMs(),
        });
        await db().from("portal_users").insert({
          uid: `mgr:${mid}`, role: "manager", ref_id: mid, emp_id: empId,
          email, mobile: mobile || null, active: true, created_at: nowMs(),
        });
        await audit(c, s, "manager_save", mid, { new: true });
        return { mid, empId };
      }

      const mid = editingMid;
      await db().from("portal_managers").update({
        name: m["name"] ?? "", email, dept: m["dept"] ?? null,
        team: Array.isArray(m["team"]) ? m["team"] : [], updated_at: nowMs(),
        version: Number(m["_v"] ?? 0) + 1,
      }).eq("mid", mid);
      const { data: cur } = await db().from("portal_users").select("emp_id").eq("uid", `mgr:${mid}`).maybeSingle();
      if (cur && !cur.emp_id && empId) {
        const { data: dup } = await db().from("portal_users").select("uid").eq("emp_id", empId).maybeSingle();
        if (dup) fail("duplicate_empid", "That Employee ID is already in use.");
        await db().from("portal_users").update({ emp_id: empId }).eq("uid", `mgr:${mid}`);
      }
      await db().from("portal_users").update({ email, mobile: mobile || null }).eq("uid", `mgr:${mid}`);
      await audit(c, s, "manager_save", mid, { new: false });
      const { data: cur2 } = await db().from("portal_users").select("emp_id").eq("uid", `mgr:${mid}`).maybeSingle();
      return { mid, empId: cur2?.emp_id ?? "" };
    }

    case "managers/delete": {
      await requireCsrf(c);
      const s = await requireRole(c, "admin");
      const mid = String(inp(c, "mid", "") ?? "");
      await db().from("portal_managers")
        .update({ active: false, email: `x${mid}@disabled.local`, updated_at: nowMs() }).eq("mid", mid);
      await db().from("portal_users").update({ active: false, email: null, mobile: null }).eq("uid", `mgr:${mid}`);
      await db().from("portal_sessions").delete().eq("uid", `mgr:${mid}`);
      await audit(c, s, "manager_delete", mid);
      return {};
    }

    case "admin/set-active": {
      await requireCsrf(c);
      const s = await requireRole(c, "admin");
      const empId = String(inp(c, "empId", "") ?? "").trim().toUpperCase();
      const activeFlag = !!inp(c, "active", true);
      const { data: u } = await db().from("portal_users").select("uid, role, ref_id").eq("emp_id", empId).maybeSingle();
      if (!u) fail("not_found", "No account uses that Employee ID.", 404);
      await db().from("portal_users").update({ active: activeFlag }).eq("uid", u.uid);
      if (u.role === "manager") await db().from("portal_managers").update({ active: activeFlag, updated_at: nowMs() }).eq("mid", u.ref_id);
      if (u.role === "employee") await db().from("portal_employees").update({ active: activeFlag, updated_at: nowMs() }).eq("id", u.ref_id);
      if (!activeFlag) await db().from("portal_sessions").delete().eq("uid", u.uid);
      await audit(c, s, activeFlag ? "account_activated" : "account_deactivated", u.uid);
      return { active: activeFlag };
    }

    case "admin/email": {
      await requireCsrf(c);
      const s = await requireRole(c, "admin");
      const email = normEmail(inp(c, "email", ""));
      if (email !== "" && !validEmail(email)) fail("bad_email", "That email address does not look valid.");
      await db().from("portal_users").update({ email: email || null }).eq("uid", s.uid);
      await audit(c, s, "admin_email_set");
      return { email };
    }

    /* ============ sync ============ */
    case "sync": {
      const s = (await currentSession(c, true))!;
      const since = Number(inp(c, "since", 0) ?? 0);
      const ids = await visibleEmployeeIds(s);
      const employees: Record<string, any> = {};
      const removed: string[] = [];
      if (ids.length) {
        const { data } = await db().from("portal_employees").select("*").in("id", ids).gt("updated_at", since);
        for (const r of data ?? []) {
          if (r.deleted_at) removed.push(r.id);
          else employees[r.id] = decodeDoc(r);
        }
      }
      const settings: Record<string, any> = {};
      const { data: st } = await db().from("portal_settings").select("*").gt("updated_at", since);
      for (const r of st ?? []) settings[r.skey] = { doc: r.doc, v: Number(r.version) };

      const { count: mgrChanged } = await db().from("portal_managers")
        .select("mid", { count: "exact", head: true }).gt("updated_at", since);
      const managers = mgrChanged ? await managerMap(s.role === "admin") : null;

      const { count: empChanged } = await db().from("portal_employees")
        .select("id", { count: "exact", head: true }).gt("updated_at", since);
      let directory: Record<string, any> | null = null;
      if (empChanged) {
        directory = {};
        const { data: dir } = await db().from("portal_employees").select("*").is("deleted_at", null).eq("active", true);
        for (const r of dir ?? []) directory[r.id] = directoryEntry(r);
      }
      return { employees, removed, settings, managers, directory, serverTime: nowMs() };
    }

    /* ============ import / backup / logs ============ */
    case "import": {
      await requireCsrf(c);
      const s = await requireRole(c, "admin");
      const { count } = await db().from("portal_employees").select("id", { count: "exact", head: true });
      const force = !!inp(c, "force", false);
      if (count && !force) fail("not_empty", `There are already ${count} employee records. Pass force to merge anyway.`);

      const emps = (inp(c, "employees", {}) ?? {}) as Record<string, any>;
      let n = 0;
      const skipped: string[] = [];
      for (const [id, docRaw] of Object.entries(emps)) {
        if (!docRaw || typeof docRaw !== "object") continue;
        const doc: any = { ...docRaw, id };
        const email = normEmail(doc.email ?? "");
        const mobile = normMobile(doc.mobile ?? "");
        if (email && !validEmail(email)) { skipped.push(`${id}: the email on that record is not valid`); continue; }
        if (!email && !mobile) { skipped.push(`${id}: no email or mobile on the old record`); continue; }
        doc.email = email; doc.mobile = mobile;
        const payload = {
          id, name: doc.name ?? "", email: email || null, mobile: mobile || null,
          department: doc.department ?? null, designation: doc.designation ?? null,
          role_name: doc.role ?? null, manager_id: doc.managerId || null,
          emp_type: doc.empType ?? "fulltime", dob: doc.dob || null, doj: doc.doj || null,
          active: true, deleted_at: null, doc, updated_at: nowMs(), updated_by: s.uid,
        };
        const { error } = await db().from("portal_employees").upsert(payload, { onConflict: "id" });
        if (error) { skipped.push(`${id}: ${error.message}`); continue; }
        await db().from("portal_users").upsert({
          uid: `emp:${id}`, role: "employee", ref_id: id, emp_id: id.toUpperCase(),
          email: email || null, mobile: mobile || null, active: true, created_at: nowMs(),
        }, { onConflict: "uid" });
        n++;
      }
      for (const [k, doc] of Object.entries((inp(c, "settings", {}) ?? {}) as Record<string, any>)) {
        if (!["rolesConfig", "leavePolicy", "payExtras", "companyData", "eodPolicy"].includes(k)) continue;
        await db().from("portal_settings").upsert({ skey: k, doc, updated_at: nowMs(), updated_by: s.uid }, { onConflict: "skey" });
      }
      let mgrCount = 0;
      const managersSkipped: string[] = [];
      for (const [mid, mRaw] of Object.entries((inp(c, "managers", {}) ?? {}) as Record<string, any>)) {
        const m: any = mRaw;
        if (!m || typeof m !== "object") continue;
        const email = normEmail(m["email"] ?? "");
        if (!validEmail(email)) { managersSkipped.push(`${mid}: no valid email on the old record`); continue; }
        await db().from("portal_managers").upsert({
          mid, name: m["name"] ?? "", email, dept: m["dept"] ?? null,
          team: Array.isArray(m["team"]) ? m["team"] : [], active: true, updated_at: nowMs(),
        }, { onConflict: "mid" });
        await db().from("portal_users").upsert({
          uid: `mgr:${mid}`, role: "manager", ref_id: mid, email, active: true, created_at: nowMs(),
        }, { onConflict: "uid" });
        mgrCount++;
      }
      await audit(c, s, "import", null, { employees: n, managers: mgrCount });
      return { employees: n, managers: mgrCount, skipped, managersSkipped };
    }

    case "backup": {
      const s = await requireRole(c, "admin");
      const out: any = { generated: new Date().toISOString(), employees: {}, settings: {}, managers: {} };
      const { data: emps } = await db().from("portal_employees").select("*").is("deleted_at", null);
      for (const r of emps ?? []) out.employees[r.id] = r.doc;
      const { data: st } = await db().from("portal_settings").select("*");
      for (const r of st ?? []) out.settings[r.skey] = r.doc;
      const { data: mg } = await db().from("portal_managers").select("mid,name,email,dept,team").eq("active", true);
      for (const r of mg ?? []) out.managers[r.mid] = r;
      await audit(c, s, "backup_download");
      return { __raw: out, __filename: `finedots-backup-${new Date().toISOString().slice(0, 10)}.json` };
    }

    case "mail-log": {
      await requireRole(c, "admin");
      const limit = Math.min(200, Math.max(1, Number(inp(c, "limit", 50) ?? 50)));
      const { data } = await db().from("portal_audit_log").select("id, ts, action, target, uid")
        .in("action", ["otp_sent", "otp_failed"]).order("id", { ascending: false }).limit(limit);
      return {
        entries: (data ?? []).map((r: any) => ({
          id: r.id, ts: r.ts, to_email: r.target ?? "", sent: r.action === "otp_sent" ? 1 : 0,
          subject: r.action === "otp_sent" ? "Sign-in code" : "Wrong sign-in code entered", error: null,
        })),
      };
    }

    case "audit": {
      await requireRole(c, "admin");
      const limit = Math.min(500, Math.max(1, Number(inp(c, "limit", 100) ?? 100)));
      const { data } = await db().from("portal_audit_log").select("*").order("id", { ascending: false }).limit(limit);
      return { entries: data ?? [] };
    }

    case "health": {
      const { count } = await db().from("portal_employees").select("id", { count: "exact", head: true });
      return { status: "up", time: new Date().toISOString(), counts: { employees: count ?? 0 } };
    }
  }
  return fail("not_found", `Unknown endpoint: ${c.path}`, 404);
}

async function managerMap(includePrivate: boolean) {
  const out: Record<string, any> = {};
  const { data: rows } = await db().from("portal_managers").select("*").eq("active", true);
  const uids = (rows ?? []).map((r: any) => `mgr:${r.mid}`);
  const empIdByUid: Record<string, string> = {};
  if (uids.length) {
    const { data: us } = await db().from("portal_users").select("uid, emp_id").in("uid", uids);
    for (const u of us ?? []) empIdByUid[u.uid] = u.emp_id;
  }
  for (const r of rows ?? []) {
    const m: any = { mid: r.mid, name: r.name, dept: r.dept, team: Array.isArray(r.team) ? r.team : [], _v: Number(r.version) };
    if (includePrivate) { m["email"] = r.email; m["empId"] = empIdByUid[`mgr:${r.mid}`] ?? null; }
    out[r.mid] = m;
  }
  return out;
}

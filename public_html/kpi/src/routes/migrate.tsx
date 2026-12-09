import { createFileRoute } from "@tanstack/react-router";
import { useState } from "react";

export const Route = createFileRoute("/migrate")({
  head: () => ({
    meta: [
      { title: "Import Old Portal Data — FineDots Employee Portal" },
      {
        name: "description",
        content:
          "One-time tool to move employee records, KPI scores, leave requests and performance goals from the old portal into the new one-time-code portal.",
      },
      { property: "og:title", content: "Import Old Portal Data — FineDots" },
      {
        property: "og:description",
        content:
          "Move employees, KPI scores, leave and performance goals from the old portal into the new system.",
      },
      { property: "og:type", content: "website" },
      { name: "twitter:card", content: "summary" },
    ],
    links: [{ rel: "stylesheet", href: "/portal/portal.css" }],
  }),
  component: MigratePage,
});

const API = "/api/portal/";
const SETTING_KEYS = ["rolesConfig", "leavePolicy", "payExtras", "companyData", "eodPolicy"];

type Payload = {
  employees: Record<string, any>;
  managers: Record<string, any>;
  settings: Record<string, any>;
};

function normalise(raw: any): Payload {
  const out: Payload = { employees: {}, managers: {}, settings: {} };
  if (!raw || typeof raw !== "object") return out;

  // Old browser copy: { employees, portalAuth, rolesConfig, ... }
  // Old server backup: { employees, managers, settings }
  const emps = raw.employees ?? raw["fdv:employees"] ?? {};
  if (emps && typeof emps === "object") {
    if (Array.isArray(emps)) {
      for (const e of emps) if (e && e.id) out.employees[String(e.id)] = e;
    } else {
      out.employees = emps;
    }
  }

  const mgrs = raw.managers ?? raw.portalAuth?.managers ?? {};
  if (mgrs && typeof mgrs === "object") {
    if (Array.isArray(mgrs)) {
      for (const m of mgrs) if (m && (m.mid || m.id)) out.managers[String(m.mid ?? m.id)] = m;
    } else {
      out.managers = mgrs;
    }
  }

  const settings = raw.settings && typeof raw.settings === "object" ? raw.settings : raw;
  for (const k of SETTING_KEYS) {
    const v = settings?.[k] ?? raw?.[k];
    if (v) out.settings[k] = v;
  }
  return out;
}

function readBrowser(): any {
  const keys = ["employees", "rolesConfig", "leavePolicy", "portalAuth", "payExtras", "companyData", "eodPolicy"];
  const found: Record<string, any> = {};
  for (const k of keys) {
    let raw: string | null = null;
    try {
      raw = localStorage.getItem("fdv:" + k) ?? localStorage.getItem(k);
    } catch {
      raw = null;
    }
    if (raw == null) continue;
    try {
      found[k] = JSON.parse(raw);
    } catch {
      /* ignore unreadable entry */
    }
  }
  return found;
}

function countRecords(p: Payload) {
  const c = { weekly: 0, monthly: 0, attendance: 0, eods: 0, tasks: 0, payslips: 0, leave: 0, goals: 0, incentives: 0, claims: 0 };
  for (const e of Object.values(p.employees)) {
    const emp: any = e ?? {};
    c.weekly += (emp.weeklyScores ?? []).length;
    c.monthly += (emp.scores ?? []).length;
    c.attendance += (emp.attendance ?? []).length;
    c.eods += (emp.eods ?? []).length;
    c.tasks += (emp.tasks ?? []).length;
    c.payslips += (emp.payslips ?? []).length;
    c.leave += (emp.leaveRequests ?? []).length;
    c.goals += (emp.goals ?? emp.performanceGoals ?? []).length;
    c.incentives += (emp.incentives ?? []).length;
    c.claims += (emp.reimbursements ?? []).length;
  }
  return c;
}

async function call(path: string, body: any, token?: string, csrf?: string) {
  const res = await fetch(API + path, {
    method: "POST",
    headers: {
      "content-type": "application/json",
      ...(token ? { "x-session-token": token } : {}),
      ...(csrf ? { "x-csrf-token": csrf } : {}),
    },
    body: JSON.stringify(body ?? {}),
  });
  const d = await res.json().catch(() => ({ ok: false, message: "The server did not answer properly." }));
  if (!d.ok) throw d;
  return d;
}

function MigratePage() {
  const [identifier, setIdentifier] = useState("");
  const [code, setCode] = useState("");
  const [sent, setSent] = useState(false);
  const [session, setSession] = useState<{ token: string; csrf: string } | null>(null);
  const [loginMsg, setLoginMsg] = useState("");
  const [payload, setPayload] = useState<Payload | null>(null);
  const [source, setSource] = useState("");
  const [force, setForce] = useState(true);
  const [busy, setBusy] = useState(false);
  const [result, setResult] = useState<string>("");
  const [error, setError] = useState<string>("");

  const counts = payload ? countRecords(payload) : null;

  async function sendCode() {
    setLoginMsg("Sending a code…");
    try {
      const d = await call("auth/request-otp", { identifier: identifier.trim() });
      setSent(true);
      setLoginMsg(`Code sent to ${d.sentTo}. It is valid for ${d.validMinutes} minutes.`);
    } catch (e: any) {
      setLoginMsg(e.message ?? "Could not send a code.");
    }
  }

  async function verify() {
    setLoginMsg("Checking the code…");
    try {
      const d = await call("auth/verify-otp", { identifier: identifier.trim(), code: code.trim() });
      if (d.role !== "admin") {
        setLoginMsg("Only an HR/admin account can import data.");
        return;
      }
      setSession({ token: d.token, csrf: d.csrf });
      setLoginMsg("Signed in as HR.");
    } catch (e: any) {
      setLoginMsg(e.message ?? "That code is not right.");
    }
  }

  function scanBrowser() {
    const p = normalise(readBrowser());
    if (!Object.keys(p.employees).length && !Object.keys(p.managers).length) {
      setPayload(null);
      setSource("");
      setError("This browser holds no old portal data. Use the file option below instead.");
      return;
    }
    setError("");
    setSource("this browser");
    setPayload(p);
  }

  async function loadFile(file: File) {
    try {
      const p = normalise(JSON.parse(await file.text()));
      if (!Object.keys(p.employees).length && !Object.keys(p.managers).length) {
        setError("That file does not contain any employee or manager records.");
        return;
      }
      setError("");
      setSource(file.name);
      setPayload(p);
    } catch {
      setError("That file could not be read as JSON.");
    }
  }

  async function runImport() {
    if (!payload || !session) return;
    setBusy(true);
    setError("");
    setResult("Importing…");
    try {
      const d = await call("import", { force, ...payload }, session.token, session.csrf);
      const skipped = [...(d.skipped ?? []), ...(d.managersSkipped ?? [])];
      setResult(
        `Done. ${d.employees} employee record(s) and ${d.managers} manager account(s) are now in the new portal, along with your settings.` +
          (skipped.length ? `\n\nSkipped ${skipped.length} record(s):\n• ${skipped.join("\n• ")}` : ""),
      );
    } catch (e: any) {
      setResult("");
      setError(
        (e.message ?? "The import failed.") +
          (e.error === "not_empty" ? " Tick the merge box and try again." : ""),
      );
    } finally {
      setBusy(false);
    }
  }

  const box: React.CSSProperties = {
    background: "#fff",
    border: "1px solid #E8E7EB",
    borderRadius: 16,
    padding: 22,
    marginBottom: 14,
  };
  const input: React.CSSProperties = {
    width: "100%",
    padding: "10px 12px",
    border: "1px solid #E8E7EB",
    borderRadius: 10,
    fontSize: 14,
    fontFamily: "inherit",
  };
  const btn: React.CSSProperties = {
    border: "none",
    borderRadius: 10,
    padding: "11px 18px",
    fontSize: 13.5,
    fontWeight: 650,
    cursor: "pointer",
    background: "#17161A",
    color: "#fff",
    marginTop: 14,
    fontFamily: "inherit",
  };
  const label: React.CSSProperties = {
    display: "block",
    fontSize: 10,
    fontWeight: 800,
    letterSpacing: ".08em",
    textTransform: "uppercase",
    color: "#86858F",
    marginBottom: 6,
    marginTop: 12,
  };

  return (
    <main
      style={{
        background: "#F5F5F7",
        color: "#17161A",
        minHeight: "100vh",
        padding: "28px 16px 70px",
        fontFamily:
          "Inter,-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Arial,sans-serif",
      }}
    >
      <div style={{ maxWidth: 720, margin: "0 auto" }}>
        <h1 style={{ fontSize: 24, fontWeight: 800, margin: "0 0 8px" }}>Move your old portal data across</h1>
        <p style={{ color: "#86858F", fontSize: 13.5, lineHeight: 1.6, margin: "0 0 22px" }}>
          This brings employees, KPI scores, attendance, EODs, tasks, leave requests, payslips, incentives and
          performance goals into the new portal. Everything lands exactly where the portal expects it, so the screens
          stay the same.
        </p>

        <section style={box}>
          <h2 style={{ fontSize: 15, fontWeight: 700, margin: 0 }}>1 · Sign in as HR</h2>
          <p style={{ fontSize: 13, color: "#86858F", lineHeight: 1.6, margin: "6px 0 0" }}>
            Use the mobile number or email of the HR/admin account. We email a one-time code.
          </p>
          {!session && (
            <>
              <label style={label}>Mobile number or email</label>
              <input
                style={input}
                value={identifier}
                onChange={(e) => setIdentifier(e.target.value)}
                placeholder="9876543210 or hr@company.com"
              />
              {sent && (
                <>
                  <label style={label}>6-digit code</label>
                  <input style={input} value={code} onChange={(e) => setCode(e.target.value)} inputMode="numeric" />
                </>
              )}
              <div>
                <button style={btn} onClick={sent ? verify : sendCode} disabled={!identifier.trim()}>
                  {sent ? "Verify code" : "Email me a code"}
                </button>
                {sent && (
                  <button style={{ ...btn, background: "transparent", color: "#86858F", marginLeft: 8 }} onClick={sendCode}>
                    Resend
                  </button>
                )}
              </div>
            </>
          )}
          {loginMsg && <p style={{ fontSize: 13, marginTop: 12, color: session ? "#0E7C57" : "#17161A" }}>{loginMsg}</p>}
        </section>

        <section style={box}>
          <h2 style={{ fontSize: 15, fontWeight: 700, margin: 0 }}>2 · Choose where the old data is</h2>
          <p style={{ fontSize: 13, color: "#86858F", lineHeight: 1.6, margin: "6px 0 0" }}>
            Upload the JSON copy taken from the old portal (the “save a copy” file or a server backup). If you are on the
            very browser that ran the old portal, you can scan it directly.
          </p>
          <label style={label}>Old portal JSON file</label>
          <input
            type="file"
            accept="application/json,.json"
            style={input}
            onChange={(e) => {
              const f = e.target.files?.[0];
              if (f) void loadFile(f);
            }}
          />
          <button style={{ ...btn, background: "transparent", color: "#17161A", border: "1px solid #E8E7EB" }} onClick={scanBrowser}>
            Scan this browser instead
          </button>
          {counts && payload && (
            <div
              style={{
                marginTop: 14,
                padding: "13px 15px",
                borderRadius: 10,
                background: "#E8F5EF",
                border: "1px solid #BFE3D3",
                fontSize: 13,
                lineHeight: 1.7,
                color: "#0E7C57",
              }}
            >
              <b>Ready to import</b> from {source}.
              <ul style={{ margin: "6px 0 0", paddingLeft: 18 }}>
                <li>{Object.keys(payload.employees).length} employee record(s), {Object.keys(payload.managers).length} manager account(s)</li>
                <li>{counts.weekly} weekly review(s), {counts.monthly} consolidated month(s), {counts.goals} performance goal(s)</li>
                <li>{counts.attendance} attendance entr(ies), {counts.eods} EOD report(s), {counts.tasks} task(s)</li>
                <li>{counts.leave} leave request(s), {counts.payslips} payslip(s), {counts.incentives} incentive(s), {counts.claims} claim(s)</li>
                <li>{Object.keys(payload.settings).length} settings group(s): roles, leave policy, incentive types, EOD policy, calendar</li>
              </ul>
            </div>
          )}
        </section>

        <section style={box}>
          <h2 style={{ fontSize: 15, fontWeight: 700, margin: 0 }}>3 · Import</h2>
          <label style={{ display: "flex", gap: 8, alignItems: "center", fontSize: 13, marginTop: 12, color: "#17161A" }}>
            <input type="checkbox" checked={force} onChange={(e) => setForce(e.target.checked)} />
            Merge into records that already exist here (same employee ID is overwritten)
          </label>
          <button style={btn} onClick={runImport} disabled={!payload || !session || busy}>
            {busy ? "Importing…" : "Import now"}
          </button>
          {result && (
            <pre
              style={{
                whiteSpace: "pre-wrap",
                marginTop: 14,
                padding: "13px 15px",
                borderRadius: 10,
                background: "#E8F5EF",
                border: "1px solid #BFE3D3",
                color: "#0E7C57",
                fontSize: 13,
                fontFamily: "inherit",
              }}
            >
              {result}
            </pre>
          )}
          {error && (
            <p
              style={{
                marginTop: 14,
                padding: "13px 15px",
                borderRadius: 10,
                background: "#FDEDED",
                border: "1px solid #F6CFD0",
                color: "#BE0509",
                fontSize: 13,
              }}
            >
              {error}
            </p>
          )}
          <p style={{ fontSize: 13, color: "#86858F", marginTop: 14 }}>
            When it finishes, open the portal at <a href="/" style={{ color: "#BE0509", fontWeight: 700 }}>the home page</a> and sign in
            with your one-time code.
          </p>
        </section>
      </div>
    </main>
  );
}
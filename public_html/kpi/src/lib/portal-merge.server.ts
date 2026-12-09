/* Field-level write authorisation — a direct port of the portal's merge rules.
   The browser sends a whole employee document; we never trust it. We take the
   copy already in the database and apply only the parts this role may change. */

export type Sess = { uid: string; role: string; ref_id: string | null; csrf: string };
type Doc = Record<string, any>;

function arrById(list: any, key: string): Record<string, any> {
  const out: Record<string, any> = {};
  for (const x of (list ?? []) as any[]) if (x && x[key] != null) out[String(x[key])] = x;
  return out;
}
const weekKey = (x: any) => `${x?.month ?? ""}:${x?.week ?? ""}`;
const todayISO = () => new Date().toISOString().slice(0, 10);
const nowHM = () => new Date().toISOString().slice(11, 16);

export function mergeEmployeeDoc(existing: Doc, incoming: Doc, s: Sess, rejected: string[]): Doc {
  const role = s.role;
  if (role === "admin") return incoming;

  const out: Doc = { ...existing };
  const isSelf = role === "employee" && s.ref_id === (existing["id"] ?? null);

  if (role === "manager") {
    const mid = s.ref_id ?? "";

    const oldW: Record<string, any> = {};
    for (const w of (existing["weeklyScores"] ?? []) as any[]) oldW[weekKey(w)] = w;
    const newW: Record<string, any> = {};
    for (const raw of (incoming["weeklyScores"] ?? []) as any[]) {
      const w = { ...raw };
      const k = weekKey(w);
      const prev = oldW[k];
      if (prev && prev.status === "Approved") { newW[k] = prev; continue; }
      if (w.status === "Approved") { w.status = "Pending"; rejected.push(`weekly ${k}: only HR can approve`); }
      w.submittedBy = prev?.submittedBy ?? mid;
      w.reviewedBy = prev?.reviewedBy ?? "";
      w.reviewedOn = prev?.reviewedOn ?? "";
      w.reviewNote = prev?.reviewNote ?? "";
      newW[k] = w;
    }
    for (const k of Object.keys(oldW)) if (!(k in newW)) newW[k] = oldW[k];
    out["weeklyScores"] = Object.values(newW);

    const oldA = arrById(existing["attendance"], "month");
    const newA: Record<string, any> = {};
    for (const raw of (incoming["attendance"] ?? []) as any[]) {
      const a = { ...raw };
      const k = a.month ?? "";
      if (!k) continue;
      const prev = oldA[k];
      if (prev && prev.status === "Approved") { newA[k] = prev; continue; }
      if (a.status === "Approved") { a.status = "Pending"; rejected.push(`attendance ${k}: only HR can approve`); }
      a.submittedBy = prev?.submittedBy ?? mid;
      a.reviewedBy = prev?.reviewedBy ?? "";
      newA[k] = a;
    }
    for (const k of Object.keys(oldA)) if (!(k in newA)) newA[k] = oldA[k];
    out["attendance"] = Object.values(newA);

    out["eods"] = [...((incoming["eods"] ?? existing["eods"] ?? []) as any[])];
    out["tasks"] = [...((incoming["tasks"] ?? existing["tasks"] ?? []) as any[])];

    const oldI = arrById(existing["incentives"], "iid");
    const newI: Record<string, any> = {};
    for (const raw of (incoming["incentives"] ?? []) as any[]) {
      const x = { ...raw };
      const id = x.iid ?? "";
      if (oldI[id]) { newI[id] = oldI[id]; continue; }
      if (x.status !== "Pending") { x.status = "Pending"; rejected.push("incentive: managers propose, HR publishes"); }
      x.addedBy = mid; x.publishedBy = ""; x.publishedOn = "";
      newI[id] = x;
    }
    for (const id of Object.keys(oldI)) if (!(id in newI)) newI[id] = oldI[id];
    out["incentives"] = Object.values(newI);

    for (const f of ["basic","hra","conveyance","medical","special","otherAllow","varBase","ctc","pt","tds",
      "otherDed","dayRate","statutory","pfCeiling","email","mobile","incEnabled","reimbEnabled"]) {
      if (f in incoming && JSON.stringify(incoming[f] ?? null) !== JSON.stringify(existing[f] ?? null)) {
        rejected.push(`${f}: salary and access fields are HR-only`);
      }
    }
    return out;
  }

  if (isSelf) {
    const oldE = arrById(existing["eods"], "date");
    const newE: Record<string, any> = {};
    const today = todayISO();
    for (const raw of (incoming["eods"] ?? []) as any[]) {
      const r = { ...raw };
      const d = r.date ?? "";
      if (!d) continue;
      const prev = oldE[d];
      if (prev && prev.editedBy) { newE[d] = prev; rejected.push(`EOD ${d}: amended by your manager`); continue; }
      if (prev && d < today) { newE[d] = prev; rejected.push(`EOD ${d}: that day is closed`); continue; }
      if (prev) { r.late = prev.late; r.submittedAt = prev.submittedAt; r.filedBy = prev.filedBy; }
      else {
        r.filedBy = "self";
        r.submittedAt = `${today} ${nowHM()}`;
        r.late = d !== today || nowHM() > "23:00";
      }
      delete r.editedBy; delete r.editedAt; delete r.editNote;
      if (prev) for (const k of ["editedBy", "editedAt", "editNote"]) if (prev[k] != null) r[k] = prev[k];
      newE[d] = r;
    }
    for (const d of Object.keys(oldE)) if (!(d in newE)) newE[d] = oldE[d];
    out["eods"] = Object.values(newE);

    const oldT = arrById(existing["tasks"], "tid");
    const incT = arrById(incoming["tasks"], "tid");
    const newT: Record<string, any> = {};
    for (const tid of Object.keys(oldT)) {
      const t = { ...oldT[tid] };
      if (incT[tid]) {
        t.status = incT[tid].status ?? t.status;
        t.empRemark = incT[tid].empRemark ?? t.empRemark ?? "";
        t.updatedOn = todayISO();
        if (t.verify === "Reopened" && t.status === "Completed") t.verify = "Pending";
      }
      newT[tid] = t;
    }
    for (const tid of Object.keys(incT)) if (!oldT[tid]) rejected.push("task: only your manager can assign work");
    out["tasks"] = Object.values(newT);

    for (const coll of ["leaveRequests", "supportTickets", "reimbursements"]) {
      const prevList = (existing[coll] ?? []) as any[];
      const incList = (incoming[coll] ?? []) as any[];
      const kept = [...prevList];
      if (incList.length > prevList.length) {
        for (let i = prevList.length; i < incList.length; i++) {
          const item = { ...incList[i] };
          if (coll === "reimbursements") {
            item.status = "Pending"; item.submittedBy = "self";
            item.reviewedBy = ""; item.reviewedOn = ""; item.reviewNote = ""; item.payMonth = "";
          } else if (coll === "leaveRequests") item.status = "Pending";
          else item.status = "Open";
          item.submittedOn = todayISO();
          kept.push(item);
        }
      }
      out[coll] = kept;
    }
    for (const f of ["basic","hra","varBase","dayRate","scores","weeklyScores","attendance","incentives","payslips","statutory","email"]) {
      if (f in incoming && JSON.stringify(incoming[f] ?? null) !== JSON.stringify(existing[f] ?? null)) {
        rejected.push(`${f}: read-only for employees`);
      }
    }
    return out;
  }

  rejected.push("You may not edit this record.");
  return existing;
}

export function maySettingKey(s: Sess, key: string): boolean {
  if (s.role === "admin") return true;
  if (s.role === "manager") return key === "companyData";
  return false;
}

export function mergeCompanyData(existing: Doc, incoming: Doc, s: Sess): Doc {
  if (s.role === "admin") return incoming;
  const mid = s.ref_id;
  const out: Doc = { ...existing };
  const mine = ((incoming["notices"] ?? []) as any[])
    .filter((n) => n?.postedBy === mid)
    .map((n) => ({ ...n, audience: "team", mid, postedBy: mid }));
  const others = ((existing["notices"] ?? []) as any[]).filter((n) => n?.postedBy !== mid);
  out["notices"] = [...others, ...mine];
  out["holidays"] = existing["holidays"] ?? [];
  return out;
}

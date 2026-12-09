
/* =====================================================================
   FineDots Employee Portal
   Storage keys: employees | rolesConfig | leavePolicy | portalAuth
   ===================================================================== */

const STORAGE_KEY = 'employees';
const ROLES_KEY   = 'rolesConfig';
const LEAVE_KEY   = 'leavePolicy';
const AUTH_KEY    = 'portalAuth';
const EXTRAS_KEY  = 'payExtras';
const COMPANY_KEY = 'companyData';

let employees   = {};
let rolesConfig = { weights:{kpi:0.70, behaviour:0.20, attendance:0.10}, roles:{} };
let leavePolicy = { ot:{multiplier:1.5, hoursPerDay:8, daysPerMonth:26}, types:[] };
let auth        = { managers:{} };
let payExtras   = { incentiveTypes:[], reimbTypes:[] };
let companyData = { notices:[], holidays:[] };

let session = { role:null, id:null, name:'' };
let editingId = null;
let editingManagerId = null;


/* ---------------- server API client ----------------
   Everything lives in the central database. Nothing is kept in the browser
   except the copy currently on screen. */
const API_BASE = '/api/portal/';
const TOKEN_KEY = 'portalToken';

const api = {
  csrf: '',
  online: true,
  /* The sign-in token lives only for this browser tab, so closing the tab
     ends the session as well. The server independently signs a session out
     after 10 idle minutes. */
  token: (function(){ try{ return sessionStorage.getItem(TOKEN_KEY) || ''; }catch(e){ return ''; } })(),
  setToken(t){
    api.token = t || '';
    try{ t ? sessionStorage.setItem(TOKEN_KEY, t) : sessionStorage.removeItem(TOKEN_KEY); }catch(e){}
  },
  async call(path, opts){
    opts = opts || {};
    const init = {
      method: opts.method || (opts.body ? 'POST' : 'GET'),
      credentials: 'same-origin',
      headers: { 'Accept': 'application/json' }
    };
    if(api.token) init.headers['X-Session-Token'] = api.token;
    if(opts.body){
      init.headers['Content-Type'] = 'application/json';
      init.headers['X-CSRF-Token'] = api.csrf;
      init.body = JSON.stringify(opts.body);
    }
    let res, data;
    try{
      res = await fetch(API_BASE + path, init);
    }catch(err){
      api.setOnline(false);
      throw { error:'offline', message:'No connection to the server. Your last change was not saved.' };
    }
    api.setOnline(true);
    const text = await res.text();
    try{ data = text ? JSON.parse(text) : {}; }
    catch(e){
      throw { error:'bad_response', message:'The server sent something unexpected. Check that api/ is installed correctly.', raw:text.slice(0,300) };
    }
    if(!res.ok || data.ok === false){
      if(res.status === 401){ api.setToken(''); handleSignedOut(data.message); }
      throw data.error ? data : { error:'http_'+res.status, message:'Request failed.' };
    }
    return data;
  },
  get(path){ return api.call(path); },
  post(path, body){ return api.call(path, { body: body || {} }); },
  setOnline(v){
    if(api.online === v) return;
    api.online = v;
    const el = $('connBanner');
    if(el) el.style.display = v ? 'none' : 'block';
    if(!v) toast('Connection lost — changes are not being saved.', 'err');
    else toast('Back online.', 'ok');
  }
};

function handleSignedOut(msg){
  api.setToken(''); api.csrf = '';
  stopIdleWatch();
  if(!session.role) return;
  session = { role:null, id:null, name:'' };
  stopSync();
  setWho();
  showView('landing');
  toast(msg || 'You have been signed out.', 'err');
}

/* ---------------- small utilities ---------------- */
const $ = id => document.getElementById(id);
function esc(s){ return String(s==null?'':s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
function escAttr(s){ return String(s==null?'':s).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/'/g,'&#39;'); }
function jsStr(s){ return String(s==null?'':s).replace(/\\/g,'\\\\').replace(/'/g,"\\'").replace(/\n/g,' '); }
function cssId(s){ return String(s==null?'':s).replace(/[^a-zA-Z0-9]/g,'_'); }
function pct(n){ return Math.round((n||0)*100); }
function inr(n){ return Math.round(n||0).toLocaleString('en-IN'); }
function clamp(n, lo, hi){ return Math.max(lo, Math.min(hi, n)); }
function todayISO(){ return new Date().toISOString().slice(0,10); }
function thisMonth(){ return new Date().toISOString().slice(0,7); }
function initials(name){
  return String(name||'?').trim().split(/\s+/).slice(0,2).map(w=>w[0]||'').join('').toUpperCase() || '?';
}
const MONTHS = ['January','February','March','April','May','June','July','August','September','October','November','December'];
const MON3 = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
function monthLabel(v){ if(!v) return '—'; const [y,m]=v.split('-'); return MONTHS[parseInt(m,10)-1]+' '+y; }
function monthShort(v){ if(!v) return '—'; const [y,m]=v.split('-'); return MON3[parseInt(m,10)-1]+" '"+String(y).slice(2); }
function dateLabel(v){ if(!v) return '—'; const d=new Date(v); return isNaN(d)?'—':d.toLocaleDateString('en-GB',{day:'2-digit',month:'short',year:'numeric'}); }
function daysInMonth(month){ const [y,m]=(month||thisMonth()).split('-').map(Number); return new Date(y, m, 0).getDate(); }
function prevMonth(month){
  const [y,m]=month.split('-').map(Number); const d=new Date(y, m-2, 1);
  return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0');
}

/* Week blocks: W1 = 1st–7th, W2 = 8th–14th, W3 = 15th–21st, W4 = 22nd–28th, W5 = 29th–month end */
function weeksInMonth(month){ return daysInMonth(month) > 28 ? 5 : 4; }
function weekRange(month, week){
  const dim = daysInMonth(month);
  const from = (week-1)*7 + 1;
  const to = Math.min(dim, week*7);
  return { from, to };
}
function weekRangeLabel(month, week){
  const r = weekRange(month, week);
  const mon = month ? MON3[parseInt(month.split('-')[1],10)-1] : '';
  return r.from + '–' + r.to + ' ' + mon;
}

/* ---------------- toast ---------------- */
function toast(msg, kind){
  const wrap = $('toastWrap'); if(!wrap) return;
  const t = document.createElement('div');
  t.className = 'toast' + (kind ? ' '+kind : '');
  t.textContent = msg;
  wrap.appendChild(t);
  setTimeout(()=>{ t.style.transition='opacity .3s, transform .3s'; t.style.opacity='0'; t.style.transform='translateY(10px)'; }, 2600);
  setTimeout(()=> t.remove(), 3000);
}

/* ---------------- score bands ---------------- */
function band(score){
  const s = score||0;
  if(s >= 85) return { label:'Outstanding', cls:'b-good', fill:'good', color:'var(--good)' };
  if(s >= 70) return { label:'On target',   cls:'b-ok',   fill:'ink',  color:'var(--ink)' };
  if(s >= 55) return { label:'Needs focus', cls:'b-warn', fill:'warn', color:'var(--warn)' };
  return       { label:'Below standard',    cls:'b-bad',  fill:'red',  color:'var(--red)' };
}

/* ---------------- animation helpers ---------------- */
function activateViz(root){
  root = root || document;
  requestAnimationFrame(()=>{
    root.querySelectorAll('[data-arc]').forEach(el=>{
      el.style.strokeDashoffset = el.getAttribute('data-arc');
    });
    root.querySelectorAll('[data-fill]').forEach(el=>{
      el.style.width = el.getAttribute('data-fill') + '%';
    });
    root.querySelectorAll('[data-bar]').forEach(el=>{
      el.style.height = el.getAttribute('data-bar') + '%';
    });
    root.querySelectorAll('[data-draw]').forEach(p=>{
      let len = 0;
      try{ len = p.getTotalLength(); }catch(e){ len = 600; }
      p.style.strokeDasharray = len;
      p.style.strokeDashoffset = len;
      requestAnimationFrame(()=>{ p.style.strokeDashoffset = 0; });
    });
    root.querySelectorAll('.trend .area').forEach(a=> a.classList.add('on'));
    root.querySelectorAll('[data-count]').forEach(el=>{
      const to = parseFloat(el.getAttribute('data-count'))||0;
      const dec = parseInt(el.getAttribute('data-dec')||'0',10);
      countUp(el, to, 950, dec);
    });
  });
}
function countUp(el, to, dur, dec){
  const start = performance.now();
  function step(now){
    const p = clamp((now-start)/dur, 0, 1);
    const eased = 1 - Math.pow(1-p, 3);
    el.textContent = (to*eased).toFixed(dec||0);
    if(p < 1) requestAnimationFrame(step); else el.textContent = to.toFixed(dec||0);
  }
  requestAnimationFrame(step);
}

/* ---------------- visual builders ---------------- */
function dialSvg(score, opts){
  opts = opts || {};
  const size = opts.size || 172, sw = opts.stroke || 13;
  const r = (size - sw)/2, C = 2*Math.PI*r;
  const b = band(score);
  const target = C * (1 - clamp(score,0,100)/100);
  return `
    <div class="dial" style="width:${size}px;height:${size}px;">
      <svg viewBox="0 0 ${size} ${size}">
        <circle class="track" cx="${size/2}" cy="${size/2}" r="${r}" stroke-width="${sw}"></circle>
        <circle class="arc" cx="${size/2}" cy="${size/2}" r="${r}" stroke-width="${sw}"
          stroke="${b.color}" stroke-dasharray="${C}" style="stroke-dashoffset:${C}" data-arc="${target}"></circle>
      </svg>
      <div class="mid">
        <div class="num" data-count="${(score||0).toFixed(1)}" data-dec="1">0.0</div>
        <div class="of">out of 100</div>
      </div>
    </div>`;
}
function metricRow(label, weightNote, valuePct, fillClass){
  const v = clamp(valuePct||0, 0, 100);
  return `
    <div class="metric">
      <div class="top">
        <div class="lb">${esc(label)}${weightNote?` <span>${esc(weightNote)}</span>`:''}</div>
        <div class="vl">${v.toFixed(1)}%</div>
      </div>
      <div class="track"><div class="fill ${fillClass||'ink'}" data-fill="${v.toFixed(1)}"></div></div>
    </div>`;
}
/* Line + area trend chart. points: [{label, value}] */
function trendSvg(points, opts){
  opts = opts || {};
  const W = opts.width || 640, H = opts.height || 190;
  const padL = 30, padR = 14, padT = 16, padB = 26;
  if(!points.length) return '<div class="empty">Nothing to chart yet.</div>';
  const iw = W - padL - padR, ih = H - padT - padB;
  const n = points.length;
  const x = i => n===1 ? padL + iw/2 : padL + (iw * i/(n-1));
  const y = v => padT + ih * (1 - clamp(v,0,100)/100);
  const line = points.map((p,i)=> `${i?'L':'M'}${x(i).toFixed(1)},${y(p.value).toFixed(1)}`).join(' ');
  const area = line + ` L${x(n-1).toFixed(1)},${(padT+ih).toFixed(1)} L${x(0).toFixed(1)},${(padT+ih).toFixed(1)} Z`;
  const grid = [0,25,50,75,100].map(v=>`
    <line class="gl" x1="${padL}" y1="${y(v)}" x2="${W-padR}" y2="${y(v)}"></line>
    <text class="yl" x="${padL-7}" y="${y(v)+3}" text-anchor="end">${v}</text>`).join('');
  const dots = points.map((p,i)=>`
    <circle class="dot" cx="${x(i).toFixed(1)}" cy="${y(p.value).toFixed(1)}" r="4.2" style="animation-delay:${(0.55+i*0.07).toFixed(2)}s"></circle>`).join('');
  const labels = points.map((p,i)=>`
    <text class="xl" x="${x(i).toFixed(1)}" y="${H-7}" text-anchor="middle">${esc(p.label)}</text>`).join('');
  const values = opts.showValues===false ? '' : points.map((p,i)=>`
    <text class="vlab" x="${x(i).toFixed(1)}" y="${(y(p.value)-11).toFixed(1)}" text-anchor="middle">${p.value.toFixed(0)}</text>`).join('');
  return `
    <div class="trend-wrap">
      <svg class="trend" viewBox="0 0 ${W} ${H}" preserveAspectRatio="none" style="height:${H}px;">
        <defs>
          <linearGradient id="tg" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0%" stop-color="rgba(190,5,9,.18)"></stop>
            <stop offset="100%" stop-color="rgba(190,5,9,0)"></stop>
          </linearGradient>
        </defs>
        ${grid}
        <path class="area" d="${area}" fill="url(#tg)"></path>
        <path class="line" d="${line}" data-draw="1"></path>
        ${dots}${values}${labels}
      </svg>
    </div>`;
}
function weekStripHtml(e, month){
  const total = weeksInMonth(month);
  let cells = '';
  for(let w=1; w<=total; w++){
    const rec = getWeekly(e, month, w);
    if(!rec){
      cells += `<div class="week-cell empty" style="--d:${(w*0.06).toFixed(2)}s">
        <div class="wk">Week ${w}</div><div class="sc">—</div>
        <div class="st" style="color:var(--faint);">Not filed</div></div>`;
    } else {
      const b = band(rec.finalScore);
      const stCls = rec.status==='Pending' ? 'pending' : (rec.status==='Rejected' ? 'rejected' : '');
      const stColor = rec.status==='Approved' ? b.color : (rec.status==='Pending' ? 'var(--warn)' : 'var(--red)');
      cells += `<div class="week-cell ${stCls}" style="--d:${(w*0.06).toFixed(2)}s">
        <div class="wk">Week ${w}</div>
        <div class="sc" style="color:${stColor}">${rec.finalScore.toFixed(1)}</div>
        <div class="st" style="color:${stColor}">${rec.status}</div>
        <div class="spark" style="background:${stColor}" data-fill="${clamp(rec.finalScore,0,100).toFixed(0)}"></div>
      </div>`;
    }
  }
  return `<div class="week-strip">${cells}</div>`;
}

/* ---------------- persistence ---------------- */
function normaliseEmployee(e){
  e.payslips = e.payslips || [];
  e.leaveRequests = e.leaveRequests || [];
  e.supportTickets = e.supportTickets || [];
  e.scores = e.scores || [];
  e.weeklyScores = e.weeklyScores || [];
  e.attendance = e.attendance || [];
  e.role = e.role || '';
  e.managerId = e.managerId || '';
  e.tasks = e.tasks || [];
  e.eods = e.eods || [];
  e.incentives = e.incentives || [];
  e.incentives.forEach(x=>{ if(!x.status) x.status = 'Published'; });
  e.reimbursements = e.reimbursements || [];
  e.empType = e.empType || 'fulltime';
  e.dayRate = e.dayRate || 0;
  e.dob = e.dob || '';
  if(e.incEnabled == null) e.incEnabled = true;
  if(e.reimbEnabled == null) e.reimbEnabled = true;
  e.incTypes = e.incTypes || [];
  if(e.pfCeiling == null) e.pfCeiling = true;
  if(!e.statutory) e.statutory = { pf: e.empType!=='hybrid', esi: e.empType!=='hybrid' };
  (e.scores||[]).forEach(s=>{ if(!s.source) s.source = 'manual'; });
  return e;
}
let settingsVersions = {};   // key -> version last seen from the server
let empVersions = {};        // employee id -> version last seen
let empSnapshots = {};       // employee id -> JSON at last successful save
let directory = {};          // id -> { name, dob, doj, department, designation } for everyone
let lastSyncAt = 0;
let syncTimer = null;
let savingNow = false;

function defaultPayExtras(){
  return {
    incentiveTypes:[
      { id:'inc_perf', name:'Performance incentive', defaultAmount:0, active:true },
      { id:'inc_attend', name:'Attendance & discipline incentive', defaultAmount:0, active:true },
      { id:'inc_target', name:'Target / production incentive', defaultAmount:0, active:true },
      { id:'inc_referral', name:'Referral bonus', defaultAmount:0, active:true },
      { id:'inc_spot', name:'Spot award', defaultAmount:0, active:true }
    ],
    reimbTypes:[
      { id:'rb_travel', name:'Travel & conveyance', capPerMonth:0, active:true },
      { id:'rb_fuel', name:'Fuel', capPerMonth:0, active:true },
      { id:'rb_food', name:'Food & site allowance', capPerMonth:0, active:true },
      { id:'rb_phone', name:'Mobile & internet', capPerMonth:0, active:true },
      { id:'rb_tools', name:'Tools & materials', capPerMonth:0, active:true },
      { id:'rb_medical', name:'Medical', capPerMonth:0, active:true }
    ]
  };
}

function applySettings(bag){
  const pick = (k, fallback) => {
    if(bag && bag[k]){ settingsVersions[k] = bag[k].v; return bag[k].doc || fallback; }
    return undefined;
  };
  const rc = pick('rolesConfig');
  if(rc !== undefined) rolesConfig = rc;
  if(!rolesConfig || !rolesConfig.weights) rolesConfig = defaultRolesConfig();
  if(rolesConfig.weights.eod == null) rolesConfig.weights.eod = 0;
  if(!rolesConfig.roles || !Object.keys(rolesConfig.roles).length){
    if(!rolesConfig.roles) rolesConfig.roles = {};
  }

  const lp = pick('leavePolicy');
  if(lp !== undefined) leavePolicy = lp;
  if(!leavePolicy) leavePolicy = defaultLeavePolicy();
  if(!leavePolicy.ot) leavePolicy.ot = {multiplier:1.5, hoursPerDay:8, daysPerMonth:26};
  if(!Array.isArray(leavePolicy.types) || !leavePolicy.types.length) leavePolicy.types = defaultLeavePolicy().types;

  const pe = pick('payExtras');
  if(pe !== undefined) payExtras = pe;
  if(!payExtras) payExtras = defaultPayExtras();
  if(!Array.isArray(payExtras.incentiveTypes) || !payExtras.incentiveTypes.length) payExtras.incentiveTypes = defaultPayExtras().incentiveTypes;
  if(!Array.isArray(payExtras.reimbTypes) || !payExtras.reimbTypes.length) payExtras.reimbTypes = defaultPayExtras().reimbTypes;

  const cd = pick('companyData');
  if(cd !== undefined) companyData = cd;
  if(!companyData) companyData = { notices:[], holidays:[] };
  if(!Array.isArray(companyData.notices)) companyData.notices = [];
  if(!Array.isArray(companyData.holidays)) companyData.holidays = [];

  const ep = pick('eodPolicy');
  if(ep !== undefined) eodPolicy = ep;
  if(!eodPolicy || !eodPolicy.shiftStart) eodPolicy = defaultEodPolicy();
  const d = defaultEodPolicy();
  Object.keys(d).forEach(k=>{ if(eodPolicy[k]==null) eodPolicy[k] = d[k]; });
  if(!Array.isArray(eodPolicy.categories) || !eodPolicy.categories.length) eodPolicy.categories = d.categories;
}

function absorbEmployees(bag){
  Object.keys(bag||{}).forEach(id=>{
    const doc = bag[id];
    empVersions[id] = doc._v || 0;
    delete doc._v; delete doc._updated;
    employees[id] = normaliseEmployee(doc);
    empSnapshots[id] = JSON.stringify(employees[id]);
  });
}

async function loadAll(){
  const data = await api.get('bootstrap');
  api.csrf = (data.me && data.me.csrf) || api.csrf;
  employees = {}; empVersions = {}; empSnapshots = {};
  absorbEmployees(data.employees || {});
  directory = data.directory || {};
  auth = { managers: data.managers || {} };
  applySettings(data.settings || {});
  lastSyncAt = data.serverTime || 0;
}

/* Sends only the employees that actually changed, each with the version we
   loaded, so two people editing different records never overwrite each other. */
async function persistEmployees(){
  if(savingNow){ setTimeout(persistEmployees, 250); return; }
  const changed = [];
  Object.keys(employees).forEach(id=>{
    const json = JSON.stringify(employees[id]);
    if(empSnapshots[id] !== json){
      changed.push({ id, doc: employees[id], version: empVersions[id] || 0 });
    }
  });
  const deleted = Object.keys(empSnapshots).filter(id=> !employees[id]);
  if(!changed.length && !deleted.length) return;
  savingNow = true;
  try{
    const res = await api.post('employees/save', { changed, deleted });
    Object.keys(res.saved || {}).forEach(id=>{
      empVersions[id] = res.saved[id];
      empSnapshots[id] = JSON.stringify(employees[id]);
    });
    deleted.forEach(id=>{ delete empSnapshots[id]; delete empVersions[id]; });
    const conflicts = Object.keys(res.conflicts || {});
    if(conflicts.length){
      absorbEmployees(res.conflicts);
      toast('Someone else saved ' + conflicts.length + ' record(s) first. The newer version is now on screen.', 'err');
      refreshCurrentView();
    }
    (res.notes || []).forEach(n=> toast(n, 'err'));
    lastSyncAt = res.serverTime || lastSyncAt;
  }catch(err){
    toast(err.message || 'Could not save to the server.', 'err');
    throw err;
  }finally{
    savingNow = false;
  }
}

async function persistSetting(key, doc){
  try{
    const res = await api.post('settings/save', { key, doc, version: settingsVersions[key] || 0 });
    if(res.conflict){
      settingsVersions[key] = res.version;
      applySettings({ [key]: { doc: res.doc, v: res.version } });
      toast('Someone else changed that setting first — their version is now loaded.', 'err');
      refreshCurrentView();
      return false;
    }
    settingsVersions[key] = res.version;
    return true;
  }catch(err){
    toast(err.message || 'Could not save that setting.', 'err');
    return false;
  }
}
const persistRolesConfig = () => persistSetting('rolesConfig', rolesConfig);
const persistLeavePolicy = () => persistSetting('leavePolicy', leavePolicy);
const persistPayExtras   = () => persistSetting('payExtras', payExtras);
const persistCompanyData = () => persistSetting('companyData', companyData);
const persistEodPolicy   = () => persistSetting('eodPolicy', eodPolicy);
async function persistAuth(){ /* managers and PINs are saved through their own endpoints */ }

/* ---------------- live sync ---------------- */
function startSync(){
  stopSync();
  syncTimer = setInterval(pullChanges, 20000);
  document.addEventListener('visibilitychange', onVisible);
  window.addEventListener('focus', pullChanges);
}
function stopSync(){
  if(syncTimer) clearInterval(syncTimer);
  syncTimer = null;
  document.removeEventListener('visibilitychange', onVisible);
  window.removeEventListener('focus', pullChanges);
}
function onVisible(){ if(!document.hidden) pullChanges(); }

async function pullChanges(){
  if(!session.role || savingNow) return;
  try{
    const res = await api.get('sync?since=' + (lastSyncAt || 0));
    let touched = 0;
    const incoming = res.employees || {};
    Object.keys(incoming).forEach(id=>{
      const local = employees[id];
      const dirty = local && empSnapshots[id] !== JSON.stringify(local);
      if(dirty) return;                 // don't stamp on unsaved edits
      touched++;
    });
    absorbEmployees(incoming);
    (res.removed || []).forEach(id=>{ delete employees[id]; delete empSnapshots[id]; delete empVersions[id]; touched++; });
    if(res.settings && Object.keys(res.settings).length){ applySettings(res.settings); touched++; }
    if(res.managers){ auth.managers = res.managers; touched++; }
    if(res.directory){ directory = res.directory; }
    lastSyncAt = res.serverTime || lastSyncAt;
    if(touched) refreshCurrentView();
  }catch(err){ /* a failed poll is not worth interrupting anyone over */ }
}

/* Re-renders whichever screen is open, so synced changes appear without a reload. */
function refreshCurrentView(){
  try{
    if(session.role === 'admin'){
      const tab = document.querySelector('#adminTabs button.active');
      if(tab) showAdminTab(tab.getAttribute('data-tab'));
    } else if(session.role === 'manager'){
      const tab = document.querySelector('#mgrTabs button.active');
      if(tab) showMgrTab(tab.getAttribute('data-tab'));
    } else if(session.role === 'employee'){
      const tab = document.querySelector('#empTabs button.active');
      if(tab) showEmpTab(tab.getAttribute('data-tab'));
    }
  }catch(e){ /* ignore render races */ }
}

/* ---------------- defaults ---------------- */
function defaultRolesConfig(){
  return {
    weights:{kpi:0.60, behaviour:0.15, attendance:0.10, eod:0.15},
    roles:{
      "Sales Engineer":[
        {name:"Lead Sales & Conversion", weight:0.50},
        {name:"Project-based Activities", weight:0.30},
        {name:"Customer Follow-up & Relationship", weight:0.20}],
      "Technical Head":[
        {name:"Technical Support & Issue Resolution", weight:0.35},
        {name:"Quality Control & Product Improvement", weight:0.30},
        {name:"R&D / New Technology Initiatives", weight:0.20},
        {name:"Technical Guidance to Team", weight:0.15}],
      "Marketing In-charge":[
        {name:"Campaign Execution & Results", weight:0.35},
        {name:"Project-based Marketing Activities", weight:0.20},
        {name:"Digital Marketing Activities", weight:0.25},
        {name:"New Initiatives", weight:0.10},
        {name:"Regular Activities", weight:0.10}],
      "Accounts & Operations":[
        {name:"Payment Management", weight:0.35},
        {name:"Stationery & Inventory Management", weight:0.15},
        {name:"Filing & Documentation", weight:0.30},
        {name:"General Office Operations", weight:0.20}],
      "Production In-charge":[
        {name:"Service Completion & SLA", weight:0.35},
        {name:"Customer / Site Support & Coordination", weight:0.30},
        {name:"Production Team Management", weight:0.35}],
      "Production Coordinator":[
        {name:"Parcel & Logistics Management", weight:0.35},
        {name:"Local Purchase Management", weight:0.30},
        {name:"Production Coordination Support", weight:0.35}],
      "Production Assistant":[
        {name:"Local Work & Office Support", weight:0.30},
        {name:"Production Unit Support", weight:0.30},
        {name:"5S / Workplace Organization", weight:0.40}]
    }
  };
}
function defaultLeavePolicy(){
  return {
    ot: { multiplier:1.5, hoursPerDay:8, daysPerMonth:26 },
    types: [
      { name:"Sick Leave", period:"year", quota:12, mode:"range", paid:true },
      { name:"Casual Leave", period:"month", quota:1, mode:"range", paid:true },
      { name:"Permission (1 Hour)", period:"month", quota:2, mode:"hours", paid:true },
      { name:"Half-Day Leave", period:"month", quota:1, mode:"half", paid:true },
      { name:"Earned / Privilege Leave", period:"year", quota:15, mode:"range", paid:true },
      { name:"Compensatory Off", period:"month", quota:0, mode:"range", paid:true },
      { name:"Maternity Leave", period:"year", quota:182, mode:"range", paid:true },
      { name:"Paternity Leave", period:"year", quota:5, mode:"range", paid:true },
      { name:"Loss of Pay / Unpaid Leave", period:"year", quota:999, mode:"range", paid:false }
    ]
  };
}
function leaveUnit(type){ return type.mode==='hours' ? 'hours' : 'days'; }

/* ---------------- navigation & session ---------------- */
function showView(name){
  ['landing','adminLogin','mgrLogin','empLogin','empDash','mgrArea','adminArea']
    .forEach(v=>{ const el=$('view-'+v); if(el) el.classList.remove('active'); });
  const target = $('view-'+name);
  if(target) target.classList.add('active');
  window.scrollTo({top:0, behavior:'smooth'});
}
function setWho(){
  const w = $('topWho');
  if(!session.role){ w.innerHTML = ''; return; }
  const badge = session.role==='admin' ? '<span class="role-badge">HR / Admin</span>'
              : session.role==='manager' ? '<span class="role-badge mgr">Manager</span>'
              : '<span class="role-badge emp">Employee</span>';
  w.innerHTML = `${badge}<span class="name">${esc(session.name)}</span>
    <button class="icon-x" onclick="goHome()">Sign out</button>`;
}
function openChangePassword(){
  $('cpOld').value=''; $('cpNew').value=''; $('cpNew2').value=''; $('cpMsg').textContent='';
  $('changePasswordOverlay').style.display='flex';
  setTimeout(()=>{ const el=$('cpOld'); if(el) el.focus(); }, 100);
}
function closeChangePassword(){ $('changePasswordOverlay').style.display='none'; }
async function submitChangePassword(){
  const oldPassword = $('cpOld').value, newPassword = $('cpNew').value, confirmPw = $('cpNew2').value;
  const msg = $('cpMsg');
  if(!oldPassword){ msg.textContent = 'Enter your current password.'; return; }
  if(newPassword.length < 8){ msg.textContent = 'The new password should be at least 8 characters.'; return; }
  if(newPassword !== confirmPw){ msg.textContent = 'The two new passwords do not match.'; return; }
  msg.textContent = 'Updating…';
  try{
    await api.post('auth/change-password', { oldPassword, newPassword });
    msg.textContent = 'Password updated.';
    setTimeout(closeChangePassword, 1200);
  }catch(err){
    msg.textContent = err.message || 'Could not update the password.';
  }
}
/* ---------------- unified Employee ID + password login, identical for all three roles ----------------
   The role a person lands in comes back from the server based on their Employee
   ID alone — whichever of the three landing cards they clicked only decides which
   form is shown; it never determines where they actually end up. This matches the
   requirement that the frontend is never trusted for role. */
const LOGIN_VIEWS = { admin:'adminLogin', manager:'mgrLogin', employee:'empLogin' };
const otpState = { admin:{}, mgr:{}, emp:{} };

function openLogin(kind){
  showView(LOGIN_VIEWS[kind]);
  const prefix = kind === 'admin' ? 'admin' : (kind === 'manager' ? 'mgr' : 'emp');
  resetLoginForm(prefix);
  setTimeout(()=>{ const el = $(prefix + 'EmpId'); if(el) el.focus(); }, 150);
}
function resetLoginForm(prefix){
  const id = $(prefix + 'EmpId'), code = $(prefix + 'Password');
  if(id){ id.value = ''; id.disabled = false; }
  if(code) code.value = '';
  otpState[prefix] = {};
  const show = (sfx, on) => { const el = $(prefix + sfx); if(el) el.style.display = on ? '' : 'none'; };
  show('OtpField', false); show('VerifyBtn', false); show('ResendBtn', false); show('SendBtn', true);
  if($(prefix + 'LoginMsg')) $(prefix + 'LoginMsg').textContent = '';
}

function describeAuthError(err){
  if(err && err.error === 'setup_incomplete' && err.fix && err.fix.length){
    return (err.message||'Setup is not finished.') + ' ' + err.fix.join(' ');
  }
  if(err && err.error === 'bad_response' && err.raw){
    const snippet = String(err.raw).replace(/\s+/g,' ').trim().slice(0,180);
    return (err.message||'The server sent something unexpected.') + (snippet ? ' Server said: \u201c' + snippet + (String(err.raw).length>180?'\u2026':'') + '\u201d' : '');
  }
  if(err && err.error === 'server_error'){
    let out = err.message || 'The server hit an unexpected error.';
    if(err.detail) out += ' Detail: \u201c' + String(err.detail).slice(0,220) + '\u201d';
    else if(err.hint) out += ' ' + err.hint;
    return out;
  }
  return (err && err.message) || 'Something went wrong. Try again.';
}

/* Step 1 - ask for the one-time code. The person can type either their mobile
   number or their registered email; the code always goes to the email held on
   their record. */
async function requestOtp(prefix, resend){
  const idEl = $(prefix + 'EmpId');
  const identifier = (idEl.value || '').trim();
  const msg = $(prefix + 'LoginMsg');
  if(!identifier){ msg.textContent = 'Enter your mobile number or registered email.'; return; }
  const sendBtn = $(prefix + 'SendBtn'), resendBtn = $(prefix + 'ResendBtn');
  if(sendBtn) sendBtn.disabled = true;
  if(resendBtn) resendBtn.disabled = true;
  msg.textContent = resend ? 'Sending a new code\u2026' : 'Sending your code\u2026';
  try{
   const payload = identifier.includes('@')
  ? { email: identifier }
  : { mobile: identifier };

const res = await api.post('auth/request-otp', payload);
    otpState[prefix] = { identifier };
    idEl.disabled = true;
    const show = (sfx, on) => { const el = $(prefix + sfx); if(el) el.style.display = on ? '' : 'none'; };
    show('OtpField', true); show('VerifyBtn', true); show('ResendBtn', true); show('SendBtn', false);
    msg.textContent = 'We emailed a 6-digit code to ' + res.sentTo + '. It is valid for ' + res.validMinutes + ' minutes.';
    const codeEl = $(prefix + 'Password');
    if(codeEl){ codeEl.value = ''; setTimeout(()=>codeEl.focus(), 100); }
    startResendCooldown(prefix, 60);
  }catch(err){
    msg.textContent = describeAuthError(err);
    if(sendBtn) sendBtn.disabled = false;
    if(resendBtn) resendBtn.disabled = false;
  }
}
function startResendCooldown(prefix, secs){
  const btn = $(prefix + 'ResendBtn');
  if(!btn) return;
  clearInterval(otpState[prefix].timer);
  let left = secs;
  btn.disabled = true;
  const tick = () => {
    btn.textContent = left > 0 ? 'Resend in ' + left + 's' : 'Resend code';
    if(left <= 0){ btn.disabled = false; clearInterval(otpState[prefix].timer); }
    left--;
  };
  tick();
  otpState[prefix].timer = setInterval(tick, 1000);
}

/* Step 2 - check the code. The role comes back from the server, never from
   whichever card the person clicked. */
async function submitLogin(prefix){
  const identifier = otpState[prefix].identifier || ($(prefix + 'EmpId').value || '').trim();
  const code = ($(prefix + 'Password').value || '').replace(/\D/g,'');
  const msg = $(prefix + 'LoginMsg');
  if(!identifier){ msg.textContent = 'Enter your mobile number or registered email.'; return; }
  if(code.length !== 6){ msg.textContent = 'Enter the 6-digit code we emailed you.'; return; }
  msg.textContent = 'Checking your code\u2026';
  try{
   const payload = identifier.includes('@')
  ? { email: identifier, code }
  : { mobile: identifier, code };

const res = await api.post('auth/verify-otp', payload);
    api.csrf = res.csrf;
    api.setToken(res.token);
    if(res.idleMinutes) IDLE_MINUTES = res.idleMinutes;
    session = { role: res.role, id: res.id, name: res.name, empId: res.empId };
    clearInterval(otpState[prefix].timer);
    resetLoginForm(prefix);
    const dest = res.role === 'admin' ? 'adminArea' : (res.role === 'manager' ? 'mgrArea' : 'empDash');
    await afterLogin(dest);
  }catch(err){
    msg.textContent = describeAuthError(err);
  }
}

/* Signed out automatically after 10 quiet minutes, matching the server. */
let IDLE_MINUTES = 10;
let idleTimer = null;
function stopIdleWatch(){
  if(idleTimer){ clearTimeout(idleTimer); idleTimer = null; }
  ['click','keydown','mousemove','touchstart','scroll'].forEach(ev =>
    window.removeEventListener(ev, bumpIdle, { passive:true }));
}
function bumpIdle(){
  if(!session.role) return;
  if(idleTimer) clearTimeout(idleTimer);
  idleTimer = setTimeout(async ()=>{
    try{ await api.post('auth/logout', {}); }catch(e){}
    api.setToken(''); api.csrf = '';
    session = { role:null, id:null, name:'' };
    stopSync(); stopIdleWatch(); setWho(); showView('landing');
    toast('Signed out after ' + IDLE_MINUTES + ' minutes of inactivity.', 'err');
  }, IDLE_MINUTES * 60 * 1000);
}
function startIdleWatch(){
  stopIdleWatch();
  ['click','keydown','mousemove','touchstart','scroll'].forEach(ev =>
    window.addEventListener(ev, bumpIdle, { passive:true }));
  bumpIdle();
}

async function afterLogin(view){
  try{
    await loadAll();
  }catch(err){
    toast(err.message || 'Signed in, but the data could not be loaded.', 'err');
  }
  setWho();
  showView(view);
  if(view === 'adminArea') showAdminTab('directory');
  if(view === 'mgrArea')   showMgrTab('team');
  if(view === 'empDash')   showEmpTab('home');
  startSync();
  startIdleWatch();
}
async function goHome(){
  stopSync();
  stopIdleWatch();
  try{ await api.post('auth/logout', {}); }catch(e){ /* sign out locally regardless */ }
  session = { role:null, id:null, name:'' };
  editingId = null; editingManagerId = null;
  employees = {}; empSnapshots = {}; empVersions = {}; directory = {};
  auth = { managers:{} };
  api.csrf = '';
  api.setToken('');
  ['admin','mgr','emp'].forEach(resetLoginForm);
  setWho(); showView('landing');
}
function switchTabs(stripId, name){
  document.querySelectorAll('#'+stripId+' button').forEach(b=>{
    b.classList.toggle('active', b.getAttribute('data-tab')===name);
  });
}
function showAdminTab(name){
  if(session.role !== 'admin'){ handleSignedOut('Please sign in as HR Admin.'); return; }
  document.querySelectorAll('#view-adminArea > .view').forEach(v=>v.classList.remove('active'));
  const el = $('admin-'+name); if(el) el.classList.add('active');
  switchTabs('adminTabs', name);
  if(name==='directory'){ renderAdminOverview(); renderDirectory(); }
  if(name==='approvals') renderApprovals();
  if(name==='eod'){ showEodSection(currentEodSection); }
  if(name==='performance'){ populateEmployeeSelects(); showPerfSection(currentPerfSection); }
  if(name==='attendance'){ populateEmployeeSelects(); renderAttendanceForm('admin'); }
  if(name==='addedit') populateRoleSelect();
  if(name==='roles') renderRolesAdmin();
  if(name==='access') renderAccessAdmin();
  if(name==='leaveOT') renderLeaveOTAdmin();
  if(name==='extras'){ populateEmployeeSelects(); showExtrasSection(currentExtrasSection); }
  if(name==='company'){ showCompanySection(currentCompanySection); }
  if(name==='payslip' || name==='ctc') populateEmployeeSelects();
  if(name==='requests') renderAllRequests();
  updateBadges();
  window.scrollTo({top:0, behavior:'smooth'});
}
let currentPerfSection = 'weekly';
function showPerfSection(sub){
  currentPerfSection = sub;
  document.querySelectorAll('#admin-performance > .view').forEach(v=>v.classList.remove('active'));
  const el = $('perf-'+sub); if(el) el.classList.add('active');
  document.querySelectorAll('#perfSubnav button').forEach(b=> b.classList.toggle('active', b.getAttribute('data-sub')===sub));
  if(sub==='weekly') renderWeeklyForm('admin');
  if(sub==='monthly') renderMonthlyPanel();
  if(sub==='scoreboard'){ if(!$('sbMonth').value) $('sbMonth').value = thisMonth(); renderScoreboard(); }
}
function showMgrTab(name){
  if(session.role !== 'manager'){ handleSignedOut('Please sign in as a manager.'); return; }
  document.querySelectorAll('#view-mgrArea > .view').forEach(v=>v.classList.remove('active'));
  const el = $('mgr-'+name); if(el) el.classList.add('active');
  switchTabs('mgrTabs', name);
  if(name==='team') renderMgrTeam();
  if(name==='day') renderMgrDay();
  if(name==='notices') renderMgrNotices();
  if(name==='incentives') renderMgrIncentives();
  if(name==='weekly'){ populateEmployeeSelects(); renderWeeklyForm('mgr'); }
  if(name==='attendance'){ populateEmployeeSelects(); renderAttendanceForm('mgr'); }
  if(name==='submissions') renderMgrSubmissions();
  updateBadges();
  window.scrollTo({top:0, behavior:'smooth'});
}
function showEmpTab(name){
  if(session.role !== 'employee'){ handleSignedOut('Please sign in to view your dashboard.'); return; }
  document.querySelectorAll('#view-empDash > .view').forEach(v=>v.classList.remove('active'));
  const el = $('emp-'+name); if(el) el.classList.add('active');
  switchTabs('empTabs', name);
  if(!employees[session.id]){
    // One place to catch this instead of eleven — every panel below assumes the
    // logged-in employee's own record was loaded; if it wasn't, show one clear
    // reason instead of a silently blank tab wherever the person happens to click.
    if(el) el.innerHTML = `<div class="panel"><div class="empty">
      <b>Your profile could not be loaded.</b>
      Your login worked, but the server did not return your employee record
      (ID: ${esc(session.id||'unknown')}). Ask HR to check that this Employee ID
      matches your record under Directory → Edit.
    </div></div>`;
    return;
  }
  if(name==='home') renderEmpHome();
  if(name==='day') renderEmpDay();
  if(name==='performance') renderMyPerformance();
  if(name==='payslips') renderMyPayslips();
  if(name==='claims') renderMyClaims();
  if(name==='company') renderEmpCompany();
  if(name==='leave'){ populateLeaveTypeSelect(); onLeaveTypeChange(); renderMyBalances(); renderMyLeave(); }
  if(name==='support') renderMySupport();
  window.scrollTo({top:0, behavior:'smooth'});
}
function updateBadges(){
  const pend = pendingApprovals();
  const b = $('apprBadge');
  if(b){ b.style.display = pend.length ? 'inline-block' : 'none'; b.textContent = pend.length; }
  const claims = pendingClaims().length;
  const incPend = pendingIncentives().length;
  const cb = $('claimsBadge');
  if(cb){ const n = claims + incPend; cb.style.display = n ? 'inline-block' : 'none'; cb.textContent = n; }
  const ipb = $('incPendBadge');
  if(ipb){ ipb.style.display = incPend ? 'inline-block' : 'none'; ipb.textContent = incPend; }
  if(session.role==='manager'){
    const mineInc = pendingIncentives().filter(x=> x.rec.addedBy===session.id).length;
    const mib = $('mgrIncBadge');
    if(mib){ mib.style.display = mineInc ? 'inline-block' : 'none'; mib.textContent = mineInc; }
  }
  if(session.role==='manager'){
    const mine = pendingApprovals().filter(p=>p.rec.submittedBy===session.id).length;
    const rejected = allSubmissions(session.id).filter(p=>p.rec.status==='Rejected').length;
    const mb = $('mgrSubBadge');
    if(mb){ const n = mine + rejected; mb.style.display = n ? 'inline-block' : 'none'; mb.textContent = n; }
    const db = $('mgrDayBadge');
    if(db){
      const today = todayISO();
      const missing = isWorkingDay(today) ? teamOf(session.id).filter(e=> !getEod(e, today)).length : 0;
      db.style.display = missing ? 'inline-block' : 'none'; db.textContent = missing;
    }
  }
  if(session.role==='employee'){
    const e = employees[session.id];
    const eb = $('empDayBadge');
    const today = todayISO();
    const due = e && isWorkingDay(today) && !getEod(e, today);
    if(eb) eb.style.display = due ? 'inline-block' : 'none';
  }
}

/* =====================================================================
   SCORING ENGINE — weekly entry, monthly consolidation, approvals
   ===================================================================== */

function krasFor(e){ return (e && e.role && rolesConfig.roles[e.role]) ? rolesConfig.roles[e.role] : []; }
function isAutoKra(k){ return k && k.auto==='eod'; }
function hasAutoEod(kras){ return (kras||[]).some(isAutoKra); }
function autoEodWeight(kras){ return (kras||[]).reduce((s,k)=> s + (isAutoKra(k) ? (k.weight||0) : 0), 0); }
/* Recomputes every stored weekly record and rebuilds the months from them.
   Needed whenever weights, auto-KRA flags or EOD data change. */
function recalcAllScores(){
  let n = 0;
  Object.values(employees).forEach(e=>{
    const kras = krasFor(e);
    (e.weeklyScores||[]).forEach(wk=>{
      const st = eodStatsForWeek(e, wk.month, wk.week);
      wk.eodStats = st; wk.eodPct = st.pct;
      wk.achievements = wk.achievements || [];
      kras.forEach((k,i)=>{ if(isAutoKra(k)) wk.achievements[i] = st.pct; });
      const r = computeFinalScore(kras, wk.achievements, wk.behaviourPct, wk.attendance, st.pct);
      wk.kpiPct = r.kpiPct; wk.attendancePct = r.attendancePct; wk.finalScore = r.finalScore;
      n++;
    });
    const months = new Set([...(e.scores||[]).map(s=>s.month), ...(e.weeklyScores||[]).map(w=>w.month)]);
    months.forEach(m=> consolidateMonth(e, m, false));
  });
  return n;
}

function attendancePctFromCounts(late, absent, habitual){
  let p = 1 - (late||0)*0.05 - (absent||0)*0.15 - (habitual?0.25:0);
  return clamp(p, 0, 1);
}
function computeFinalScore(kraList, achievements, behaviourPct, att, eodPct){
  let kpiPct = 0;
  kraList.forEach((k,i)=>{ kpiPct += (k.weight||0) * (achievements[i]||0); });
  const attendancePct = attendancePctFromCounts(att.late, att.absent, att.habitual);
  const w = rolesConfig.weights;
  const ep = eodPct==null ? 0 : eodPct;
  const finalScore = (kpiPct*w.kpi + (behaviourPct||0)*w.behaviour + attendancePct*w.attendance + ep*(w.eod||0)) * 100;
  return { kpiPct, attendancePct, eodPct:ep, finalScore };
}

/* ---------------- weekly records ---------------- */
function getWeekly(e, month, week){
  return (e.weeklyScores||[]).find(r=> r.month===month && Number(r.week)===Number(week)) || null;
}
function weeklyForMonth(e, month){
  return (e.weeklyScores||[]).filter(r=> r.month===month).sort((a,b)=>a.week-b.week);
}
function approvedWeeks(e, month){
  return weeklyForMonth(e, month).filter(r=> r.status==='Approved');
}

/* ---------------- attendance records ---------------- */
function getAttendance(e, month){
  return (e.attendance||[]).find(a=> a.month===month) || null;
}
function approvedAttendance(e, month){
  const a = getAttendance(e, month);
  return (a && a.status==='Approved') ? a : null;
}

/* ---------------- monthly consolidation ---------------- */
function getMonthly(e, month){ return (e.scores||[]).find(s=> s.month===month) || null; }

function buildConsolidated(e, month){
  const weeks = approvedWeeks(e, month);
  if(!weeks.length) return null;
  const kras = krasFor(e);
  const n = weeks.length;
  const eod = eodStatsForMonth(e, month);
  /* Auto KRAs are scored from the month's own EOD data, not averaged from the weeks. */
  const achievements = kras.map((k,i)=> isAutoKra(k)
    ? eod.pct
    : weeks.reduce((s,w)=> s + (w.achievements[i]||0), 0) / n);
  const behaviourPct = weeks.reduce((s,w)=> s + (w.behaviourPct||0), 0) / n;

  const att = approvedAttendance(e, month);
  const counts = att
    ? { late: att.late||0, absent: att.absent||0, habitual: !!att.habitual, from:'register' }
    : { late: weeks.reduce((s,w)=>s+((w.attendance&&w.attendance.late)||0),0),
        absent: weeks.reduce((s,w)=>s+((w.attendance&&w.attendance.absent)||0),0),
        habitual: weeks.some(w=> w.attendance && w.attendance.habitual), from:'weeks' };

  const r = computeFinalScore(kras, achievements, behaviourPct, counts, eod.pct);
  return {
    month, achievements, behaviourPct,
    attendance: { late:counts.late, absent:counts.absent, habitual:counts.habitual },
    attendanceFrom: counts.from,
    kpiPct: r.kpiPct, attendancePct: r.attendancePct, eodPct: r.eodPct, eodStats: eod,
    finalScore: r.finalScore,
    source: 'weekly', weeks: weeks.map(w=>w.week), weekScores: weeks.map(w=>({week:w.week, score:w.finalScore})),
    savedOn: todayISO()
  };
}
/* Rewrites the month's record from approved weeks. Manual overrides are left alone unless forced. */
function consolidateMonth(e, month, force){
  const existing = getMonthly(e, month);
  if(existing && existing.source==='manual' && !force) return existing;
  const built = buildConsolidated(e, month);
  if(!built){
    if(existing && existing.source==='weekly'){
      e.scores = e.scores.filter(s=> s.month!==month);
    }
    return null;
  }
  const i = (e.scores||[]).findIndex(s=> s.month===month);
  if(i>=0) e.scores[i] = built; else e.scores.push(built);
  return built;
}
function monthlyHistory(e){
  return [...(e.scores||[])].sort((a,b)=> a.month < b.month ? 1 : -1);
}
function latestMonthly(e){ const h = monthlyHistory(e); return h.length ? h[0] : null; }
function careerSeries(e, count){
  return monthlyHistory(e).slice(0, count||8).reverse()
    .map(s=>({ label: monthShort(s.month), value: s.finalScore, month:s.month }));
}
function careerAverage(e){
  const h = e.scores||[]; if(!h.length) return 0;
  return h.reduce((s,x)=>s+x.finalScore,0)/h.length;
}

/* ---------------- manager scope ---------------- */
function teamOf(mid){
  const m = auth.managers[mid]; if(!m) return [];
  const team = m.team || [];
  return Object.values(employees).filter(e=>{
    if(e.managerId === mid) return true;
    if(team.indexOf(e.id) >= 0) return true;
    if(!team.length && m.dept && !e.managerId &&
       String(e.department||'').toLowerCase() === String(m.dept).toLowerCase()) return true;
    return false;
  }).sort((a,b)=>(a.name||'').localeCompare(b.name||''));
}
function myTeam(){ return session.role==='manager' ? teamOf(session.id) : Object.values(employees); }
function submitterName(id){
  if(id==='admin') return 'HR Desk';
  const m = auth.managers[id];
  return m ? m.name : (id || '—');
}

/* ---------------- approval queue ---------------- */
function pendingApprovals(){
  const out = [];
  Object.values(employees).forEach(e=>{
    (e.weeklyScores||[]).forEach(rec=>{
      if(rec.status==='Pending') out.push({ empId:e.id, empName:e.name, kind:'weekly', rec });
    });
    (e.attendance||[]).forEach(rec=>{
      if(rec.status==='Pending') out.push({ empId:e.id, empName:e.name, kind:'attendance', rec });
    });
  });
  return out.sort((a,b)=> String(a.rec.submittedOn||'').localeCompare(String(b.rec.submittedOn||'')));
}
function reviewedRecent(limit){
  const out = [];
  Object.values(employees).forEach(e=>{
    (e.weeklyScores||[]).forEach(rec=>{ if(rec.status!=='Pending' && rec.reviewedOn) out.push({empId:e.id, empName:e.name, kind:'weekly', rec}); });
    (e.attendance||[]).forEach(rec=>{ if(rec.status!=='Pending' && rec.reviewedOn) out.push({empId:e.id, empName:e.name, kind:'attendance', rec}); });
  });
  return out.sort((a,b)=> String(b.rec.reviewedOn||'').localeCompare(String(a.rec.reviewedOn||''))).slice(0, limit||12);
}
function allSubmissions(mid){
  const out = [];
  Object.values(employees).forEach(e=>{
    (e.weeklyScores||[]).forEach(rec=>{ if(rec.submittedBy===mid) out.push({empId:e.id, empName:e.name, kind:'weekly', rec}); });
    (e.attendance||[]).forEach(rec=>{ if(rec.submittedBy===mid) out.push({empId:e.id, empName:e.name, kind:'attendance', rec}); });
  });
  return out.sort((a,b)=> String(b.rec.submittedOn||'').localeCompare(String(a.rec.submittedOn||'')));
}

function approveItem(empId, kind, month, week){
  const e = employees[empId]; if(!e) return;
  const rec = kind==='weekly' ? getWeekly(e, month, week) : getAttendance(e, month);
  if(!rec) return;
  rec.status = 'Approved';
  rec.reviewedBy = 'admin'; rec.reviewedOn = todayISO(); rec.reviewNote = '';
  consolidateMonth(e, month, false);
  persistEmployees();
  toast(kind==='weekly' ? 'Week ' + week + ' approved — ' + monthLabel(month) + ' rebuilt.' : 'Attendance approved for ' + monthLabel(month) + '.', 'ok');
  renderApprovals(); updateBadges();
}
function rejectItem(empId, kind, month, week){
  const e = employees[empId]; if(!e) return;
  const rec = kind==='weekly' ? getWeekly(e, month, week) : getAttendance(e, month);
  if(!rec) return;
  const note = prompt('What should the manager fix before resubmitting?', rec.reviewNote || '');
  if(note === null) return;
  rec.status = 'Rejected';
  rec.reviewedBy = 'admin'; rec.reviewedOn = todayISO(); rec.reviewNote = note;
  consolidateMonth(e, month, false);
  persistEmployees();
  toast('Sent back to ' + submitterName(rec.submittedBy) + '.', '');
  renderApprovals(); updateBadges();
}
function approveAllPending(){
  const list = pendingApprovals();
  if(!list.length) return;
  if(!confirm('Approve all ' + list.length + ' pending item(s)?')) return;
  list.forEach(p=>{
    p.rec.status='Approved'; p.rec.reviewedBy='admin'; p.rec.reviewedOn=todayISO(); p.rec.reviewNote='';
  });
  Object.values(employees).forEach(e=>{
    const months = new Set((e.weeklyScores||[]).map(r=>r.month));
    months.forEach(m=> consolidateMonth(e, m, false));
  });
  persistEmployees();
  toast(list.length + ' item(s) approved.', 'ok');
  renderApprovals(); updateBadges();
}

/* =====================================================================
   WEEKLY ENTRY FORM (shared by manager + admin)
   ===================================================================== */
function wkIds(ctx){
  return ctx==='admin'
    ? { emp:'admWkEmp', month:'admWkMonth', week:'admWkWeek', form:'admWeeklyForm', hist:'admWeeklyHistory' }
    : { emp:'mgrWkEmp', month:'mgrWkMonth', week:'mgrWkWeek', form:'mgrWeeklyForm', hist:'mgrWeeklyHistory' };
}
function populateWeekSelect(ctx){
  const ids = wkIds(ctx);
  const monthEl = $(ids.month), weekEl = $(ids.week);
  if(!monthEl || !weekEl) return;
  if(!monthEl.value) monthEl.value = thisMonth();
  const total = weeksInMonth(monthEl.value);
  const keep = weekEl.value;
  let html = '';
  for(let w=1; w<=total; w++) html += `<option value="${w}">Week ${w} · ${weekRangeLabel(monthEl.value, w)}</option>`;
  weekEl.innerHTML = html;
  if(keep && Number(keep) <= total) weekEl.value = keep;
  else {
    const suggested = Math.min(total, Math.ceil(new Date().getDate()/7));
    weekEl.value = monthEl.value===thisMonth() ? suggested : 1;
  }
}
function renderWeeklyForm(ctx){
  const ids = wkIds(ctx);
  const area = $(ids.form); if(!area) return;
  populateWeekSelect(ctx);
  const id = $(ids.emp).value;
  const month = $(ids.month).value;
  const week = Number($(ids.week).value || 1);
  const histEl = $(ids.hist);
  if(!id){
    area.innerHTML = `<div class="empty" style="margin-top:16px;"><b>Pick a person to start</b>Choose a team member above and the week you're reviewing.</div>`;
    if(histEl) histEl.innerHTML = '';
    return;
  }
  const e = employees[id];
  const kras = krasFor(e);
  if(!kras.length){
    area.innerHTML = `<div class="empty" style="margin-top:16px;"><b>No KRAs to score</b>${esc(e.name)} has no role assigned, or the role has no KRAs. ${ctx==='admin'?'Fix it under Roles &amp; KPIs.':'Ask HR to set the role up.'}</div>`;
    if(histEl) histEl.innerHTML = '';
    return;
  }
  const rec = getWeekly(e, month, week);
  const locked = rec && rec.status==='Approved' && ctx==='mgr';
  const wkEod = eodStatsForWeek(e, month, week);
  const kraLines = kras.map((k,i)=>{
    if(isAutoKra(k)){
      const v = (wkEod.pct*100).toFixed(0);
      return `<div class="kra-line" style="background:var(--warn-soft);">
        <div class="lbl">${esc(k.name)} <span class="auto-tag">Auto</span>
          <small>Weight ${Math.round((k.weight||0)*100)}% of KPI · from this week's EOD: ${wkEod.filed}/${wkEod.expected} filed, ${wkEod.onTime} on time${wkEod.tasksTotal?', '+wkEod.tasksDone+'/'+wkEod.tasksTotal+' tasks done':''}</small></div>
        <input type="number" id="wk_kra_${i}" value="${v}" disabled title="Scored automatically from the EOD log">
      </div>`;
    }
    const v = rec ? Math.round((rec.achievements[i]||0)*100) : '';
    return `<div class="kra-line">
      <div class="lbl">${esc(k.name)}<small>Weight ${Math.round((k.weight||0)*100)}% of KPI</small></div>
      <input type="number" min="0" max="100" id="wk_kra_${i}" value="${v}" placeholder="0–100" oninput="previewWeekly('${ctx}')" ${locked?'disabled':''}>
    </div>`;
  }).join('');

  const statusLine = rec ? `
    <div class="note ${rec.status==='Rejected'?'red':(rec.status==='Pending'?'amber':'')}" style="margin-top:14px;">
      <b>${rec.status}</b> · filed by ${esc(submitterName(rec.submittedBy))} on ${rec.submittedOn}
      ${rec.reviewedOn?` · reviewed ${rec.reviewedOn}`:''}
      ${rec.reviewNote?`<br>HR note: ${esc(rec.reviewNote)}`:''}
      ${locked?'<br>Approved weeks are locked. Ask HR if a correction is needed.':''}
    </div>` : '';

  area.innerHTML = `
    <div class="divider"></div>
    <div class="head-row">
      <div>
        <div class="eyebrow">Scoring</div>
        <h2 style="margin-top:4px;">${esc(e.name)} · Week ${week} of ${monthLabel(month)}</h2>
        <p class="hint" style="margin-top:4px;">Covers ${weekRangeLabel(month, week)}. Role: ${esc(e.role||'—')}</p>
      </div>
      <span class="pill ${rec?rec.status:'soft'}">${rec?rec.status:'Not filed'}</span>
    </div>
    <div class="kra-input-list">${kraLines}</div>
    <div class="form-grid">
      <div class="field"><label>Behaviour score (0–100)</label>
        <input type="number" id="wk_behaviour" min="0" max="100" value="${rec?Math.round(rec.behaviourPct*100):''}" oninput="previewWeekly('${ctx}')" ${locked?'disabled':''}>
        <small>Teamwork, discipline, ownership.</small></div>
      <div class="field"><label>Late arrivals this week</label>
        <input type="number" id="wk_late" min="0" value="${rec?(rec.attendance.late||0):0}" oninput="previewWeekly('${ctx}')" ${locked?'disabled':''}></div>
      <div class="field"><label>Unapproved absences</label>
        <input type="number" id="wk_absent" min="0" value="${rec?(rec.attendance.absent||0):0}" oninput="previewWeekly('${ctx}')" ${locked?'disabled':''}></div>
      <div class="field"><label>Habitual lateness</label>
        <select id="wk_habitual" onchange="previewWeekly('${ctx}')" ${locked?'disabled':''}>
          <option value="N">No</option>
          <option value="Y" ${rec&&rec.attendance.habitual?'selected':''}>Yes</option>
        </select></div>
      <div class="field span2"><label>Note for HR (optional)</label>
        <textarea id="wk_note" placeholder="Anything HR should know when approving this week." ${locked?'disabled':''}>${esc(rec?rec.note||'':'')}</textarea></div>
    </div>
    <div id="wkPreview"></div>
    ${statusLine}
    <div class="actions">
      ${locked ? '' : `<button class="btn primary" onclick="saveWeekly('${ctx}')">${ctx==='admin' ? 'Save week (auto-approved)' : (rec&&rec.status==='Rejected' ? 'Resubmit for approval' : 'Send for approval')}</button>`}
      <button class="btn ghost" onclick="previewWeekly('${ctx}')">Recalculate</button>
      ${rec && ctx==='admin' ? `<button class="btn danger" onclick="deleteWeekly('${jsStr(e.id)}','${month}',${week})">Delete week</button>` : ''}
    </div>`;
  previewWeekly(ctx);
  renderWeeklyHistory(ctx, e, month);
}
function readWeeklyInputs(ctx){
  const ids = wkIds(ctx);
  const e = employees[$(ids.emp).value];
  const kras = krasFor(e);
  const eodEarly = e ? eodStatsForWeek(e, $(ids.month).value, Number($(ids.week).value||1)) : {pct:0};
  const achievements = kras.map((k,i)=>{
    if(isAutoKra(k)) return eodEarly.pct;
    const el = $('wk_kra_'+i);
    return el ? clamp((parseFloat(el.value)||0)/100, 0, 2) : 0;
  });
  const behaviourPct = clamp((parseFloat(($('wk_behaviour')||{}).value)||0)/100, 0, 1);
  const attendance = {
    late: parseFloat(($('wk_late')||{}).value)||0,
    absent: parseFloat(($('wk_absent')||{}).value)||0,
    habitual: ($('wk_habitual')||{}).value === 'Y'
  };
  const month = $(ids.month).value, week = Number($(ids.week).value||1);
  const eod = eodStatsForWeek(e, month, week);
  return { e, kras, achievements, behaviourPct, attendance, eod, note: (($('wk_note')||{}).value||'').trim() };
}
function previewWeekly(ctx){
  const box = $('wkPreview'); if(!box) return;
  const { kras, achievements, behaviourPct, attendance, eod } = readWeeklyInputs(ctx);
  const r = computeFinalScore(kras, achievements, behaviourPct, attendance, eod.pct);
  const b = band(r.finalScore);
  const wEod = rolesConfig.weights.eod || 0;
  const autoW = autoEodWeight(kras) * (rolesConfig.weights.kpi||0);
  const showEod = wEod || autoW;
  box.innerHTML = `
    <div class="summary-grid">
      <div class="cell"><div class="k">KPI achievement</div><div class="v">${(r.kpiPct*100).toFixed(1)}<small style="font-size:12px;">%</small></div></div>
      <div class="cell"><div class="k">Behaviour</div><div class="v">${(behaviourPct*100).toFixed(0)}<small style="font-size:12px;">%</small></div></div>
      <div class="cell"><div class="k">Attendance</div><div class="v">${(r.attendancePct*100).toFixed(0)}<small style="font-size:12px;">%</small></div></div>
      ${showEod ? `<div class="cell"><div class="k">EOD discipline</div><div class="v">${(eod.pct*100).toFixed(0)}<small style="font-size:12px;">%</small></div></div>` : ''}
      <div class="cell"><div class="k">Week score</div><div class="v">${r.finalScore.toFixed(1)}</div></div>
    </div>
    <div style="margin-top:-4px;display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
      <span class="band-pill ${b.cls}">${b.label}</span>
      <span style="font-size:11.5px;color:var(--muted);">EOD: ${eod.filed} of ${eod.expected} day(s) filed, ${eod.onTime} on time, ${(eod.taskPct*100).toFixed(0)}% of assigned tasks done${showEod?' · total EOD weight '+((wEod+autoW)*100).toFixed(0)+'% of the score':' — carries no weight yet'}</span>
    </div>`;
}
function saveWeekly(ctx){
  const ids = wkIds(ctx);
  const month = $(ids.month).value;
  const week = Number($(ids.week).value||1);
  if(!month){ toast('Pick a month first.', 'err'); return; }
  const { e, kras, achievements, behaviourPct, attendance, eod, note } = readWeeklyInputs(ctx);
  if(!e){ toast('Pick an employee first.', 'err'); return; }
  const r = computeFinalScore(kras, achievements, behaviourPct, attendance, eod.pct);
  const isAdmin = ctx==='admin';
  const existing = getWeekly(e, month, week);
  const rec = {
    month, week, achievements, behaviourPct, attendance, note,
    kpiPct: r.kpiPct, attendancePct: r.attendancePct, eodPct: r.eodPct, eodStats: eod,
    finalScore: r.finalScore,
    status: isAdmin ? 'Approved' : 'Pending',
    submittedBy: isAdmin ? 'admin' : session.id,
    submittedOn: todayISO(),
    reviewedBy: isAdmin ? 'admin' : '', reviewedOn: isAdmin ? todayISO() : '', reviewNote: ''
  };
  if(existing){ Object.assign(existing, rec); }
  else { e.weeklyScores.push(rec); }
  consolidateMonth(e, month, false);
  persistEmployees();
  toast(isAdmin
    ? 'Week ' + week + ' saved and approved. ' + monthLabel(month) + ' rebuilt.'
    : 'Week ' + week + ' sent to HR for approval.', 'ok');
  renderWeeklyForm(ctx);
  updateBadges();
}
function deleteWeekly(empId, month, week){
  if(!confirm('Delete week ' + week + ' of ' + monthLabel(month) + '? The month will be rebuilt from the remaining weeks.')) return;
  const e = employees[empId];
  e.weeklyScores = (e.weeklyScores||[]).filter(r=> !(r.month===month && Number(r.week)===Number(week)));
  consolidateMonth(e, month, false);
  persistEmployees();
  toast('Week deleted.', '');
  renderWeeklyForm('admin');
}
function renderWeeklyHistory(ctx, e, month){
  const ids = wkIds(ctx);
  const wrap = $(ids.hist); if(!wrap) return;
  const rows = weeklyForMonth(e, month);
  const mo = getMonthly(e, month);
  wrap.innerHTML = `
    <div class="panel">
      <div class="head-row">
        <div>
          <h2>${monthLabel(month)} at a glance</h2>
          <p class="hint">${rows.length ? 'Approved weeks average into the consolidated month score.' : 'No weeks filed for this month yet.'}</p>
        </div>
        ${mo ? `<div style="text-align:right;"><div class="eyebrow">Consolidated</div>
          <div style="font-size:26px;font-weight:800;letter-spacing:-.04em;">${mo.finalScore.toFixed(1)}</div>
          <span class="pill soft">${mo.source==='weekly' ? (mo.weeks||[]).length + ' week(s)' : 'manual override'}</span></div>` : ''}
      </div>
      ${weekStripHtml(e, month)}
      ${rows.length ? `<div class="table-wrap" style="margin-top:16px;">
        <table class="data-table"><thead><tr>
          <th>Week</th><th>Dates</th><th class="num">KPI</th><th class="num">Behaviour</th><th class="num">Attendance</th><th class="num">Score</th><th>Status</th><th>Filed by</th>
        </tr></thead><tbody>
        ${rows.map(r=>`<tr>
          <td><b>W${r.week}</b></td>
          <td>${weekRangeLabel(r.month, r.week)}</td>
          <td class="num">${(r.kpiPct*100).toFixed(1)}%</td>
          <td class="num">${(r.behaviourPct*100).toFixed(0)}%</td>
          <td class="num">${(r.attendancePct*100).toFixed(0)}%</td>
          <td class="num"><b>${r.finalScore.toFixed(1)}</b></td>
          <td><span class="pill ${r.status}">${r.status}</span></td>
          <td>${esc(submitterName(r.submittedBy))}</td>
        </tr>`).join('')}
        </tbody></table></div>` : ''}
    </div>`;
  activateViz(wrap);
}

/* =====================================================================
   ATTENDANCE FORM (shared)
   ===================================================================== */
function atIds(ctx){
  return ctx==='admin'
    ? { emp:'admAtEmp', month:'admAtMonth', form:'admAttendanceForm', hist:'admAttendanceHistory' }
    : { emp:'mgrAtEmp', month:'mgrAtMonth', form:'mgrAttendanceForm', hist:'mgrAttendanceHistory' };
}
function renderAttendanceForm(ctx){
  const ids = atIds(ctx);
  const area = $(ids.form); if(!area) return;
  if(!$(ids.month).value) $(ids.month).value = thisMonth();
  const id = $(ids.emp).value, month = $(ids.month).value;
  const histEl = $(ids.hist);
  if(!id){
    area.innerHTML = `<div class="empty" style="margin-top:16px;"><b>Pick a person to start</b>Attendance is filed one employee, one month at a time.</div>`;
    if(histEl) histEl.innerHTML = '';
    return;
  }
  const e = employees[id];
  const rec = getAttendance(e, month);
  const locked = rec && rec.status==='Approved' && ctx==='mgr';
  const dim = daysInMonth(month);
  const wkLate = weeklyForMonth(e, month).reduce((s,w)=>s+((w.attendance&&w.attendance.late)||0),0);
  const wkAbs  = weeklyForMonth(e, month).reduce((s,w)=>s+((w.attendance&&w.attendance.absent)||0),0);

  const hybrid = e.empType==='hybrid';
  const monthWorkingDays = (function(){
    const pad = n=>String(n).padStart(2,'0');
    return workingDaysBetween(month+'-01', month+'-'+pad(dim), null).length;
  })();
  area.innerHTML = `
    <div class="divider"></div>
    <div class="head-row">
      <div>
        <div class="eyebrow">Register · ${hybrid?'per-day staff':'monthly salaried'}</div>
        <h2 style="margin-top:4px;">${esc(e.name)} · ${monthLabel(month)}</h2>
        <p class="hint" style="margin-top:4px;">${hybrid
          ? 'Paid ₹'+inr(e.dayRate||0)+' per day worked. What you record here is what gets paid — there is no paid leave to fall back on.'
          : 'Weekly reviews so far total '+wkLate+' late arrival(s) and '+wkAbs+' absence(s). Numbers you approve here take priority over those.'}</p>
      </div>
      <span class="pill ${rec?rec.status:'soft'}">${rec?rec.status:'Not filed'}</span>
    </div>
    ${hybrid ? `<div class="note amber"><b>Per-day employee.</b> Wage for the month = days worked × ₹${inr(e.dayRate||0)}.
      Working days on the calendar this month, holidays excluded: ${monthWorkingDays}.</div>` : ''}
    <div class="form-grid">
      <div class="field"><label>${hybrid?'Payable days worked':'Days worked'}</label><input type="number" id="at_days" min="0" step="0.5" value="${rec?rec.daysWorked:''}" placeholder="e.g. 25" oninput="previewAttendancePay('${ctx}')" ${locked?'disabled':''}>
        ${hybrid?'<small id="at_payPreview">Enter days to see the wage.</small>':''}</div>
      <div class="field"><label>Total working days</label><input type="number" id="at_total" min="0" step="0.5" value="${rec?rec.totalDays:(hybrid?monthWorkingDays:(leavePolicy.ot.daysPerMonth||26))}" ${locked?'disabled':''}>
        <small>Calendar days this month: ${dim}</small></div>
      <div class="field"><label>Overtime hours</label><input type="number" id="at_ot" min="0" step="0.5" value="${rec?rec.otHours:0}" ${locked?'disabled':''}></div>
      <div class="field"><label>Late arrivals</label><input type="number" id="at_late" min="0" value="${rec?rec.late:wkLate}" ${locked?'disabled':''}></div>
      <div class="field"><label>Unapproved absences</label><input type="number" id="at_absent" min="0" value="${rec?rec.absent:wkAbs}" ${locked?'disabled':''}></div>
      <div class="field"><label>Habitual lateness</label>
        <select id="at_habitual" ${locked?'disabled':''}>
          <option value="N">No</option><option value="Y" ${rec&&rec.habitual?'selected':''}>Yes</option>
        </select></div>
      <div class="field span2"><label>Note (optional)</label>
        <textarea id="at_note" placeholder="Site visits, shift changes, approved comp-offs…" ${locked?'disabled':''}>${esc(rec?rec.note||'':'')}</textarea></div>
    </div>
    ${rec ? `<div class="note ${rec.status==='Rejected'?'red':(rec.status==='Pending'?'amber':'')}" style="margin-top:14px;">
      <b>${rec.status}</b> · filed by ${esc(submitterName(rec.submittedBy))} on ${rec.submittedOn}
      ${rec.reviewNote?`<br>HR note: ${esc(rec.reviewNote)}`:''}
      ${locked?'<br>Approved attendance is locked. Ask HR to reopen it.':''}
    </div>` : ''}
    <div class="actions">
      ${locked ? '' : `<button class="btn primary" onclick="saveAttendance('${ctx}')">${ctx==='admin' ? 'Save (auto-approved)' : (rec&&rec.status==='Rejected' ? 'Resubmit for approval' : 'Send for approval')}</button>`}
      ${rec && ctx==='admin' ? `<button class="btn danger" onclick="deleteAttendance('${jsStr(e.id)}','${month}')">Delete entry</button>` : ''}
    </div>`;
  if(hybrid) previewAttendancePay(ctx);
  renderAttendanceHistory(ctx, e);
}
function previewAttendancePay(ctx){
  const el = $('at_payPreview'); if(!el) return;
  const e = employees[$(atIds(ctx).emp).value]; if(!e) return;
  const d = parseFloat(($('at_days')||{}).value)||0;
  el.innerHTML = d ? '<b style="color:var(--ink);">' + d + ' × ₹' + inr(e.dayRate||0) + ' = ₹' + inr(d*(e.dayRate||0)) + '</b>' : 'Enter days to see the wage.';
}
function saveAttendance(ctx){
  const ids = atIds(ctx);
  const e = employees[$(ids.emp).value], month = $(ids.month).value;
  if(!e || !month){ toast('Pick an employee and month.', 'err'); return; }
  const daysWorked = parseFloat($('at_days').value);
  if(isNaN(daysWorked)){ toast('Enter the days worked.', 'err'); return; }
  const isAdmin = ctx==='admin';
  const rec = {
    month,
    daysWorked,
    totalDays: parseFloat($('at_total').value) || (leavePolicy.ot.daysPerMonth||26),
    otHours: parseFloat($('at_ot').value) || 0,
    late: parseFloat($('at_late').value) || 0,
    absent: parseFloat($('at_absent').value) || 0,
    habitual: $('at_habitual').value === 'Y',
    note: ($('at_note').value||'').trim(),
    status: isAdmin ? 'Approved' : 'Pending',
    submittedBy: isAdmin ? 'admin' : session.id,
    submittedOn: todayISO(),
    reviewedBy: isAdmin ? 'admin' : '', reviewedOn: isAdmin ? todayISO() : '', reviewNote: ''
  };
  const existing = getAttendance(e, month);
  if(existing) Object.assign(existing, rec); else e.attendance.push(rec);
  consolidateMonth(e, month, false);
  persistEmployees();
  toast(isAdmin ? 'Attendance saved for ' + monthLabel(month) + '.' : 'Attendance sent to HR for approval.', 'ok');
  renderAttendanceForm(ctx);
  updateBadges();
}
function deleteAttendance(empId, month){
  if(!confirm('Delete the attendance entry for ' + monthLabel(month) + '?')) return;
  const e = employees[empId];
  e.attendance = (e.attendance||[]).filter(a=> a.month!==month);
  consolidateMonth(e, month, false);
  persistEmployees();
  toast('Attendance entry deleted.', '');
  renderAttendanceForm('admin');
}
function renderAttendanceHistory(ctx, e){
  const wrap = $(atIds(ctx).hist); if(!wrap) return;
  const rows = [...(e.attendance||[])].sort((a,b)=> a.month<b.month?1:-1);
  if(!rows.length){ wrap.innerHTML = ''; return; }
  wrap.innerHTML = `
    <div class="panel">
      <h2>Attendance history — ${esc(e.name)}</h2>
      <div class="table-wrap">
        <table class="data-table"><thead><tr>
          <th>Month</th><th class="num">Days</th><th class="num">OT hrs</th><th class="num">Late</th><th class="num">Absent</th><th>Habitual</th><th>Status</th><th>Filed by</th>
        </tr></thead><tbody>
        ${rows.map(a=>`<tr>
          <td>${monthLabel(a.month)}</td>
          <td class="num">${a.daysWorked} / ${a.totalDays}</td>
          <td class="num">${a.otHours||0}</td>
          <td class="num">${a.late||0}</td>
          <td class="num">${a.absent||0}</td>
          <td>${a.habitual?'Yes':'No'}</td>
          <td><span class="pill ${a.status}">${a.status}</span></td>
          <td>${esc(submitterName(a.submittedBy))}</td>
        </tr>`).join('')}
        </tbody></table>
      </div>
    </div>`;
}

/* =====================================================================
   APPROVALS (admin)
   ===================================================================== */
function renderApprovals(){
  const area = $('approvalsArea'); if(!area) return;
  const list = pendingApprovals();
  if(!list.length){
    area.innerHTML = `<div class="empty"><b>Nothing waiting</b>When a manager files a weekly review or attendance, it shows up here for you to approve.</div>`;
  } else {
    area.innerHTML = `
      <div class="actions" style="margin:0 0 14px;"><button class="btn ghost sm" onclick="approveAllPending()">Approve all ${list.length}</button></div>
      <div class="list">
      ${list.map((p,i)=>{
        const r = p.rec;
        if(p.kind==='weekly'){
          const b = band(r.finalScore);
          return `<div class="item rise" style="--d:${(i*0.04).toFixed(2)}s">
            <div class="top">
              <span>${esc(p.empName)} · Week ${r.week} of ${monthLabel(r.month)}</span>
              <span class="band-pill ${b.cls}" style="margin:0;">${r.finalScore.toFixed(1)} · ${b.label}</span>
            </div>
            <div class="meta">Weekly KPI review · ${weekRangeLabel(r.month, r.week)} · filed by ${esc(submitterName(r.submittedBy))} on ${r.submittedOn}</div>
            <div class="body">KPI ${(r.kpiPct*100).toFixed(1)}% · Behaviour ${(r.behaviourPct*100).toFixed(0)}% · Attendance ${(r.attendancePct*100).toFixed(0)}% · ${r.attendance.late||0} late, ${r.attendance.absent||0} absent${r.attendance.habitual?', habitual':''}</div>
            ${r.note?`<div class="body" style="margin-top:6px;color:var(--muted);">Note: ${esc(r.note)}</div>`:''}
            <div class="row-actions">
              <button class="btn primary sm" onclick="approveItem('${jsStr(p.empId)}','weekly','${r.month}',${r.week})">Approve</button>
              <button class="btn danger sm" onclick="rejectItem('${jsStr(p.empId)}','weekly','${r.month}',${r.week})">Send back</button>
              <button class="btn ghost sm" onclick="openWeeklyInAdmin('${jsStr(p.empId)}','${r.month}',${r.week})">Open &amp; edit</button>
            </div>
          </div>`;
        }
        return `<div class="item rise" style="--d:${(i*0.04).toFixed(2)}s">
          <div class="top">
            <span>${esc(p.empName)} · Attendance for ${monthLabel(r.month)}</span>
            <span class="pill Pending">Pending</span>
          </div>
          <div class="meta">Monthly attendance · filed by ${esc(submitterName(r.submittedBy))} on ${r.submittedOn}</div>
          <div class="body">${r.daysWorked} of ${r.totalDays} days worked · ${r.otHours||0} OT hrs · ${r.late||0} late · ${r.absent||0} absent${r.habitual?' · habitual lateness':''}</div>
          ${r.note?`<div class="body" style="margin-top:6px;color:var(--muted);">Note: ${esc(r.note)}</div>`:''}
          <div class="row-actions">
            <button class="btn primary sm" onclick="approveItem('${jsStr(p.empId)}','attendance','${r.month}')">Approve</button>
            <button class="btn danger sm" onclick="rejectItem('${jsStr(p.empId)}','attendance','${r.month}')">Send back</button>
            <button class="btn ghost sm" onclick="openAttendanceInAdmin('${jsStr(p.empId)}','${r.month}')">Open &amp; edit</button>
          </div>
        </div>`;
      }).join('')}
      </div>`;
  }
  const hist = reviewedRecent(10);
  const hEl = $('approvalsHistory');
  hEl.innerHTML = hist.length ? `<div class="table-wrap">
    <table class="data-table"><thead><tr><th>Reviewed</th><th>Employee</th><th>Item</th><th class="num">Score</th><th>Outcome</th><th>Filed by</th></tr></thead><tbody>
    ${hist.map(p=>`<tr>
      <td>${p.rec.reviewedOn}</td>
      <td>${esc(p.empName)}</td>
      <td>${p.kind==='weekly' ? 'Week '+p.rec.week+' · '+monthShort(p.rec.month) : 'Attendance · '+monthShort(p.rec.month)}</td>
      <td class="num">${p.kind==='weekly' ? p.rec.finalScore.toFixed(1) : '—'}</td>
      <td><span class="pill ${p.rec.status}">${p.rec.status}</span></td>
      <td>${esc(submitterName(p.rec.submittedBy))}</td>
    </tr>`).join('')}
    </tbody></table></div>` : `<div class="empty">Approvals you action will be listed here.</div>`;
  activateViz(area);
}
function openWeeklyInAdmin(empId, month, week){
  showAdminTab('performance'); showPerfSection('weekly');
  $('admWkEmp').value = empId; $('admWkMonth').value = month;
  populateWeekSelect('admin'); $('admWkWeek').value = week;
  renderWeeklyForm('admin');
}
function openAttendanceInAdmin(empId, month){
  showAdminTab('attendance');
  $('admAtEmp').value = empId; $('admAtMonth').value = month;
  renderAttendanceForm('admin');
}

/* =====================================================================
   MONTHLY CONSOLIDATION PANEL (admin)
   ===================================================================== */
function renderMonthlyPanel(){
  const area = $('admMonthlyArea'); if(!area) return;
  if(!$('admMoMonth').value) $('admMoMonth').value = thisMonth();
  const id = $('admMoEmp').value, month = $('admMoMonth').value;
  const histWrap = $('admMonthlyHistory');
  if(!id){
    area.innerHTML = `<div class="empty" style="margin-top:16px;"><b>Pick an employee</b>You'll see the month built from its approved weeks, with the option to override it.</div>`;
    histWrap.innerHTML = '';
    return;
  }
  const e = employees[id];
  const mo = getMonthly(e, month);
  const built = buildConsolidated(e, month);
  const weeks = approvedWeeks(e, month);
  const total = weeksInMonth(month);
  const att = approvedAttendance(e, month);

  area.innerHTML = `
    <div class="divider"></div>
    <div class="head-row">
      <div>
        <div class="eyebrow">Consolidation</div>
        <h2 style="margin-top:4px;">${esc(e.name)} · ${monthLabel(month)}</h2>
        <p class="hint" style="margin-top:4px;">
          ${weeks.length} of ${total} weeks approved.
          Attendance counts come from ${att ? 'the approved attendance register' : 'the weekly reviews (no register entry approved yet)'}.
          EOD discipline is calculated from the daily logs and carries ${((rolesConfig.weights.eod||0) + autoEodWeight(krasFor(e))*(rolesConfig.weights.kpi||0))*100 | 0}% of the final score${hasAutoEod(krasFor(e))?' (including its weight inside KPI)':''}.
        </p>
      </div>
      ${mo ? `<span class="pill ${mo.source==='manual'?'ink':'Approved'}">${mo.source==='manual'?'Manual override':'Built from weeks'}</span>` : '<span class="pill soft">No score yet</span>'}
    </div>
    ${weekStripHtml(e, month)}
    ${built ? `
      <div class="summary-grid" style="margin-top:16px;">
        <div class="cell"><div class="k">KPI (avg of weeks)</div><div class="v">${(built.kpiPct*100).toFixed(1)}</div></div>
        <div class="cell"><div class="k">Behaviour (avg)</div><div class="v">${(built.behaviourPct*100).toFixed(0)}</div></div>
        <div class="cell"><div class="k">Attendance</div><div class="v">${(built.attendancePct*100).toFixed(0)}</div></div>
        ${((rolesConfig.weights.eod||0) || hasAutoEod(krasFor(e))) ? `<div class="cell"><div class="k">EOD discipline</div><div class="v">${((built.eodPct||0)*100).toFixed(0)}</div></div>` : ''}
        <div class="cell"><div class="k">Consolidated score</div><div class="v">${built.finalScore.toFixed(1)}</div></div>
      </div>` : `<div class="empty" style="margin-top:16px;"><b>No approved weeks</b>Approve at least one week, or set the score by hand below.</div>`}
    ${mo && built && Math.abs(mo.finalScore - built.finalScore) > 0.05 ? `
      <div class="note amber">The saved score (${mo.finalScore.toFixed(1)}) differs from what the approved weeks produce (${built.finalScore.toFixed(1)}). Rebuild to sync it.</div>` : ''}
    <div class="actions">
      <button class="btn primary" onclick="rebuildMonth()" ${built?'':'disabled'}>Rebuild from approved weeks</button>
      <button class="btn ghost" onclick="toggleManualOverride()">${mo && mo.source==='manual' ? 'Edit override' : 'Override by hand'}</button>
      ${mo ? `<button class="btn danger" onclick="clearMonthly()">Clear month score</button>` : ''}
    </div>
    <div id="manualOverrideBox" style="display:none;margin-top:16px;">
      <div class="divider"></div>
      <div class="eyebrow" style="margin-bottom:10px;">Manual override</div>
      <p class="hint">Use this only when weekly data is missing. An override stays put until you rebuild it.</p>
      <div class="form-grid">
        <div class="field"><label>KPI achievement %</label><input type="number" id="mo_kpi" min="0" max="100" value="${mo?(mo.kpiPct*100).toFixed(1):''}"></div>
        <div class="field"><label>Behaviour %</label><input type="number" id="mo_beh" min="0" max="100" value="${mo?(mo.behaviourPct*100).toFixed(0):''}"></div>
        <div class="field"><label>Late arrivals</label><input type="number" id="mo_late" min="0" value="${mo?(mo.attendance.late||0):0}"></div>
        <div class="field"><label>Absences</label><input type="number" id="mo_absent" min="0" value="${mo?(mo.attendance.absent||0):0}"></div>
        <div class="field"><label>Habitual lateness</label><select id="mo_hab"><option value="N">No</option><option value="Y" ${mo&&mo.attendance.habitual?'selected':''}>Yes</option></select></div>
      </div>
      <div class="actions"><button class="btn red" onclick="saveManualMonthly()">Save override</button></div>
    </div>`;
  activateViz(area);
  renderMonthlyHistory(e);
}
function toggleManualOverride(){
  const box = $('manualOverrideBox');
  box.style.display = box.style.display==='none' ? 'block' : 'none';
}
function rebuildMonth(){
  const e = employees[$('admMoEmp').value], month = $('admMoMonth').value;
  if(!e) return;
  const built = consolidateMonth(e, month, true);
  persistEmployees();
  toast(built ? monthLabel(month) + ' rebuilt: ' + built.finalScore.toFixed(1) + '/100.' : 'No approved weeks to build from.', built?'ok':'err');
  renderMonthlyPanel();
}
function saveManualMonthly(){
  const e = employees[$('admMoEmp').value], month = $('admMoMonth').value;
  if(!e || !month) return;
  const kpiPct = clamp((parseFloat($('mo_kpi').value)||0)/100, 0, 2);
  const behaviourPct = clamp((parseFloat($('mo_beh').value)||0)/100, 0, 1);
  const attendance = {
    late: parseFloat($('mo_late').value)||0,
    absent: parseFloat($('mo_absent').value)||0,
    habitual: $('mo_hab').value==='Y'
  };
  const attendancePct = attendancePctFromCounts(attendance.late, attendance.absent, attendance.habitual);
  const eod = eodStatsForMonth(e, month);
  const w = rolesConfig.weights;
  const finalScore = (kpiPct*w.kpi + behaviourPct*w.behaviour + attendancePct*w.attendance + eod.pct*(w.eod||0))*100;
  const kras = krasFor(e);
  const rec = {
    month, achievements: kras.map(k=> isAutoKra(k) ? eod.pct : kpiPct), behaviourPct, attendance,
    kpiPct, attendancePct, eodPct: eod.pct, eodStats: eod,
    finalScore, source:'manual', weeks:[], savedOn: todayISO()
  };
  const i = (e.scores||[]).findIndex(s=>s.month===month);
  if(i>=0) e.scores[i]=rec; else e.scores.push(rec);
  persistEmployees();
  toast('Override saved: ' + finalScore.toFixed(1) + '/100.', 'ok');
  renderMonthlyPanel();
}
function clearMonthly(){
  const e = employees[$('admMoEmp').value], month = $('admMoMonth').value;
  if(!confirm('Clear the consolidated score for ' + monthLabel(month) + '? Weekly records stay untouched.')) return;
  e.scores = (e.scores||[]).filter(s=> s.month!==month);
  persistEmployees();
  toast('Month score cleared.', '');
  renderMonthlyPanel();
}
function renderMonthlyHistory(e){
  const wrap = $('admMonthlyHistory'); if(!wrap) return;
  const rows = monthlyHistory(e);
  const series = careerSeries(e, 10);
  wrap.innerHTML = `
    <div class="panel">
      <h2>Career trend — ${esc(e.name)}</h2>
      <p class="hint">Consolidated monthly scores, most recent on the right.</p>
      ${series.length ? trendSvg(series, {height:200}) : '<div class="empty">No consolidated months yet.</div>'}
      ${rows.length ? `<div class="table-wrap" style="margin-top:16px;">
        <table class="data-table"><thead><tr><th>Month</th><th class="num">KPI</th><th class="num">Behaviour</th><th class="num">Attendance</th><th class="num">Score</th><th>Built from</th><th>Saved</th></tr></thead><tbody>
        ${rows.map(s=>`<tr>
          <td>${monthLabel(s.month)}</td>
          <td class="num">${(s.kpiPct*100).toFixed(1)}%</td>
          <td class="num">${(s.behaviourPct*100).toFixed(0)}%</td>
          <td class="num">${(s.attendancePct*100).toFixed(0)}%</td>
          <td class="num"><b>${s.finalScore.toFixed(1)}</b></td>
          <td>${s.source==='weekly' ? 'Weeks '+(s.weeks||[]).join(', ') : 'Manual'}</td>
          <td>${s.savedOn||'—'}</td>
        </tr>`).join('')}
        </tbody></table></div>` : ''}
    </div>`;
  activateViz(wrap);
}

/* =====================================================================
   SCOREBOARD (admin)
   ===================================================================== */
function renderScoreboard(){
  const area = $('scoreboardArea'); if(!area) return;
  const month = $('sbMonth').value || thisMonth();
  const list = Object.values(employees).map(e=>{
    const mo = getMonthly(e, month);
    const prev = getMonthly(e, prevMonth(month));
    return { e, mo, prev, score: mo ? mo.finalScore : null };
  }).sort((a,b)=> (b.score==null?-1:b.score) - (a.score==null?-1:a.score));

  const scored = list.filter(x=> x.score!=null);
  const avg = scored.length ? scored.reduce((s,x)=>s+x.score,0)/scored.length : 0;
  const prevScored = list.filter(x=> x.prev);
  const prevAvg = prevScored.length ? prevScored.reduce((s,x)=>s+x.prev.finalScore,0)/prevScored.length : 0;
  const delta = prevAvg ? avg - prevAvg : 0;

  if(!Object.keys(employees).length){
    area.innerHTML = `<div class="empty"><b>No employees yet</b>Add people to the directory to see a scoreboard.</div>`;
    return;
  }
  area.innerHTML = `
    <div class="stat-grid">
      <div class="stat"><div class="k">Company average</div><div class="v" data-count="${avg.toFixed(1)}" data-dec="1">0</div>
        <div class="d ${delta>=0?'up':'down'}">${prevAvg ? (delta>=0?'▲ ':'▼ ')+Math.abs(delta).toFixed(1)+' vs '+monthShort(prevMonth(month)) : 'No prior month'}</div></div>
      <div class="stat"><div class="k">Scored this month</div><div class="v">${scored.length}<small> / ${Object.keys(employees).length}</small></div>
        <div class="d">${Object.keys(employees).length - scored.length} still open</div></div>
      <div class="stat"><div class="k">Top score</div><div class="v" data-count="${scored.length?scored[0].score.toFixed(1):'0'}" data-dec="1">0</div>
        <div class="d">${scored.length?esc(scored[0].e.name):'—'}</div></div>
      <div class="stat"><div class="k">Below 55</div><div class="v">${scored.filter(x=>x.score<55).length}</div>
        <div class="d">Needs a conversation</div></div>
    </div>
    <div class="table-wrap">
      <table class="data-table"><thead><tr>
        <th>#</th><th>Employee</th><th>Role</th><th class="num">Score</th><th>Band</th><th class="num">Change</th><th>Weeks</th>
      </tr></thead><tbody>
      ${list.map((x,i)=>{
        const b = x.score!=null ? band(x.score) : null;
        const d = (x.score!=null && x.prev) ? x.score - x.prev.finalScore : null;
        return `<tr>
          <td>${i+1}</td>
          <td><b>${esc(x.e.name)}</b><br><span style="color:var(--muted);font-size:11px;">${esc(x.e.id)}</span></td>
          <td>${esc(x.e.role||'—')}</td>
          <td class="num">${x.score!=null?`<b>${x.score.toFixed(1)}</b>`:'—'}</td>
          <td>${b?`<span class="band-pill ${b.cls}" style="margin:0;">${b.label}</span>`:'<span class="pill soft">Not scored</span>'}</td>
          <td class="num" style="color:${d==null?'var(--muted)':(d>=0?'var(--good)':'var(--red)')}">${d==null?'—':(d>=0?'+':'')+d.toFixed(1)}</td>
          <td>${x.mo && x.mo.source==='weekly' ? (x.mo.weeks||[]).length+' approved' : (x.mo?'Manual':'—')}</td>
        </tr>`;
      }).join('')}
      </tbody></table>
    </div>`;
  activateViz(area);
}

/* =====================================================================
   EOD MODULE — daily task assignment, end-of-day reporting, EOD result
   Records: e.tasks[] and e.eods[]  ·  Settings: eodPolicy
   ===================================================================== */
let eodPolicy = null;

function defaultEodPolicy(){
  return {
    shiftStart:'09:30', shiftEnd:'18:30', slotMinutes:120, cutoff:'23:00',
    workWeek:'mon-sat', onTimeWeight:0.5,
    categories:[
      'Production / Job work','Customer site visit','Service &  installation','Quality check',
      'Purchase & vendor follow-up','Documentation & filing','Sales & lead follow-up',
      'Meeting / review','Training','Other'
    ]
  };
}

/* ---------------- time & date helpers ---------------- */
function parseTime(t){
  const m = String(t||'09:00').split(':');
  return (parseInt(m[0],10)||0)*60 + (parseInt(m[1],10)||0);
}
function fmtTime(mins){
  const h = Math.floor(mins/60)%24, m = mins%60;
  return String(h).padStart(2,'0')+':'+String(m).padStart(2,'0');
}
function fmt12(t){
  const mins = parseTime(t), h24 = Math.floor(mins/60), m = mins%60;
  const ap = h24 < 12 ? 'AM' : 'PM';
  const h = h24 % 12 === 0 ? 12 : h24 % 12;
  return h + (m ? ':'+String(m).padStart(2,'0') : ':00') + ' ' + ap;
}
function slotTemplate(){
  const s = parseTime(eodPolicy.shiftStart);
  let e = parseTime(eodPolicy.shiftEnd);
  const n = Math.max(30, parseInt(eodPolicy.slotMinutes,10)||120);
  if(e <= s) e = s + 480;
  const out = [];
  for(let t = s; t < e; t += n) out.push({ from: fmtTime(t), to: fmtTime(Math.min(t+n, e)) });
  return out;
}
function isWorkingDay(iso){
  if(typeof isDeclaredHoliday === 'function' && isDeclaredHoliday(iso)) return false;
  const d = new Date(iso+'T00:00:00');
  const day = d.getDay(); // 0 = Sunday
  if(eodPolicy.workWeek==='all') return true;
  if(eodPolicy.workWeek==='mon-fri') return day >= 1 && day <= 5;
  return day !== 0;
}
function dayLabel(iso){
  const d = new Date(iso+'T00:00:00');
  if(isNaN(d)) return '—';
  return d.toLocaleDateString('en-GB',{weekday:'short', day:'2-digit', month:'short'});
}
function shiftDate(iso, days){
  const d = new Date(iso+'T00:00:00');
  d.setDate(d.getDate()+days);
  return d.toISOString().slice(0,10);
}
function workingDaysBetween(fromISO, toISO, joinISO){
  const out = [];
  const today = todayISO();
  let cur = fromISO;
  let guard = 0;
  while(cur <= toISO && guard++ < 400){
    if(cur <= today && isWorkingDay(cur) && (!joinISO || cur >= joinISO)) out.push(cur);
    cur = shiftDate(cur, 1);
  }
  return out;
}

/* ---------------- record access ---------------- */
function getEod(e, date){ return (e.eods||[]).find(r=> r.date===date) || null; }
function tasksFor(e, date){ return (e.tasks||[]).filter(t=> t.date===date); }
function tasksInRange(e, fromISO, toISO){ return (e.tasks||[]).filter(t=> t.date>=fromISO && t.date<=toISO); }
function isEodLate(rec){ return !!(rec && rec.late); }
function eodLockedForSelf(e, date){
  const rec = getEod(e, date);
  if(!rec) return false;
  if(rec.editedBy) return true;            // a manager has touched it
  return date < todayISO();                 // past days are closed to the employee
}

/* ---------------- EOD result / statistics ---------------- */
function eodStatsForRange(e, fromISO, toISO){
  const days = workingDaysBetween(fromISO, toISO, e.doj);
  const expected = days.length;
  const eods = (e.eods||[]).filter(r=> r.date>=fromISO && r.date<=toISO && isWorkingDay(r.date));
  const filed = eods.length;
  const onTime = eods.filter(r=> !r.late).length;
  const tasks = tasksInRange(e, fromISO, toISO);
  const done = tasks.filter(t=> t.status==='Completed').length;
  const blocked = tasks.filter(t=> t.status==='Blocked').length;
  const filedRate = expected ? clamp(filed/expected, 0, 1) : 0;
  const onTimeRate = expected ? clamp(onTime/expected, 0, 1) : 0;
  const taskPct = tasks.length ? clamp(done/tasks.length, 0, 1) : filedRate;
  const w = clamp((eodPolicy.onTimeWeight==null?0.5:eodPolicy.onTimeWeight), 0, 1);
  const pct = expected ? clamp(onTimeRate*w + taskPct*(1-w), 0, 1) : 1;
  return {
    from:fromISO, to:toISO, expected, filed, onTime, late: filed-onTime,
    missing: Math.max(0, expected-filed), days,
    tasksTotal: tasks.length, tasksDone: done, tasksBlocked: blocked,
    filedRate, onTimeRate, taskPct, pct, na: expected===0
  };
}
function eodStatsForMonth(e, month){
  if(!month) return eodStatsForRange(e, todayISO(), todayISO());
  const dim = daysInMonth(month);
  return eodStatsForRange(e, month+'-01', month+'-'+String(dim).padStart(2,'0'));
}
function eodStatsForWeek(e, month, week){
  const r = weekRange(month, week);
  const pad = n => String(n).padStart(2,'0');
  return eodStatsForRange(e, month+'-'+pad(r.from), month+'-'+pad(r.to));
}

/* ---------------- task actions ---------------- */
function newTaskId(){ return 't' + Date.now().toString(36) + Math.floor(Math.random()*900+100); }

function assignTask(){
  const empId = $('tk_emp').value, date = $('tk_date').value;
  const title = $('tk_title').value.trim();
  if(!empId){ toast('Pick who the task is for.', 'err'); return; }
  if(!date){ toast('Pick the date for this task.', 'err'); return; }
  if(!title){ toast('Give the task a title.', 'err'); return; }
  const e = employees[empId];
  e.tasks = e.tasks || [];
  e.tasks.push({
    tid: newTaskId(), date, title,
    detail: $('tk_detail').value.trim(),
    priority: $('tk_priority').value,
    hours: parseFloat($('tk_hours').value) || 0,
    assignedBy: session.id, assignedOn: todayISO(),
    status: 'Assigned', empRemark: '', updatedOn: '', verify: 'Pending'
  });
  persistEmployees();
  $('tk_title').value = ''; $('tk_detail').value = ''; $('tk_hours').value = '';
  toast('Task assigned to ' + e.name + ' for ' + dayLabel(date) + '.', 'ok');
  refreshDayViews();
}
function deleteTask(empId, tid){
  if(!confirm('Delete this task? Any EOD lines pointing at it will show as unlinked work.')) return;
  const e = employees[empId];
  e.tasks = (e.tasks||[]).filter(t=> t.tid!==tid);
  persistEmployees();
  toast('Task deleted.', '');
  refreshDayViews();
}
function setTaskVerify(empId, tid, verdict){
  const e = employees[empId];
  const t = (e.tasks||[]).find(x=> x.tid===tid); if(!t) return;
  t.verify = verdict;
  if(verdict==='Reopened') t.status = 'In Progress';
  persistEmployees();
  const month = t.date.slice(0,7);
  consolidateMonth(e, month, false);
  persistEmployees();
  toast(verdict==='Accepted' ? 'Task accepted.' : 'Task reopened for ' + e.name + '.', verdict==='Accepted'?'ok':'');
  refreshDayViews();
}
function updateMyTask(tid){
  const e = employees[session.id];
  const t = (e.tasks||[]).find(x=> x.tid===tid); if(!t) return;
  t.status = $('mytk_st_'+tid).value;
  t.empRemark = ($('mytk_rm_'+tid).value||'').trim();
  t.updatedOn = todayISO();
  if(t.verify==='Reopened' && t.status==='Completed') t.verify = 'Pending';
  consolidateMonth(e, t.date.slice(0,7), false);
  persistEmployees();
  toast('Task updated.', 'ok');
  renderEmpDay();
}
function refreshDayViews(){
  if(session.role==='manager'){ renderMgrDay(); }
  else if(session.role==='admin'){ renderAdminEodLog(); }
  else if(session.role==='employee'){ renderEmpDay(); }
  updateBadges();
}

/* ---------------- EOD editor (shared by employee / manager / admin) ---------------- */
function eodEditorHtml(e, date, mode){
  const rec = getEod(e, date);
  const tpl = slotTemplate();
  const slots = (rec && rec.slots && rec.slots.length) ? rec.slots : tpl.map(s=>({
    from:s.from, to:s.to, taskId:'', category:'', work:'', status:'Completed'
  }));
  const dayTasks = tasksFor(e, date);
  const cats = eodPolicy.categories || [];
  const locked = mode==='self' && eodLockedForSelf(e, date);
  const cutoffPassed = date===todayISO() && parseTime(new Date().toTimeString().slice(0,5)) > parseTime(eodPolicy.cutoff);

  const rows = slots.map((s,i)=>`
    <tr>
      <td style="white-space:nowrap;font-weight:700;">${fmt12(s.from)}<br><span style="color:var(--muted);font-weight:500;">to ${fmt12(s.to)}</span></td>
      <td>
        <select id="eod_task_${i}" ${locked?'disabled':''}>
          <option value="">— Not against a task —</option>
          ${dayTasks.map(t=>`<option value="${escAttr(t.tid)}" ${s.taskId===t.tid?'selected':''}>${esc(t.title)}</option>`).join('')}
        </select>
      </td>
      <td>
        <select id="eod_cat_${i}" ${locked?'disabled':''}>
          <option value="">— Pick a category —</option>
          ${cats.map(c=>`<option value="${escAttr(c)}" ${s.category===c?'selected':''}>${esc(c)}</option>`).join('')}
        </select>
      </td>
      <td style="min-width:220px;"><input id="eod_work_${i}" value="${escAttr(s.work||'')}" placeholder="What did you actually do in this slot?" ${locked?'disabled':''}></td>
      <td>
        <select id="eod_st_${i}" ${locked?'disabled':''}>
          ${['Completed','In progress','Blocked','No work in this slot'].map(o=>`<option ${s.status===o?'selected':''}>${o}</option>`).join('')}
        </select>
      </td>
    </tr>`).join('');

  return `
    <div class="head-row">
      <div>
        <div class="eyebrow">End-of-day report</div>
        <h2 style="margin-top:4px;">${esc(e.name)} · ${dayLabel(date)}</h2>
        <p class="hint" style="margin-top:4px;">
          ${isWorkingDay(date) ? 'Slots come from the ' + fmt12(eodPolicy.shiftStart) + '–' + fmt12(eodPolicy.shiftEnd) + ' shift. Submit by ' + fmt12(eodPolicy.cutoff) + ' tonight.' : 'This is a non-working day, so no EOD is expected.'}
        </p>
      </div>
      <span class="pill ${rec ? (rec.late?'Rejected':'Approved') : 'soft'}">${rec ? (rec.late?'Filed late':'Filed on time') : 'Not filed'}</span>
    </div>

    ${rec ? `<div class="note" style="margin-bottom:14px;">
      Submitted ${esc(rec.submittedAt||'')} by ${esc(rec.filedBy==='self' ? e.name : submitterName(rec.filedBy))}${rec.late?' · past the deadline':''}
      ${rec.editedBy?`<br>Edited by ${esc(submitterName(rec.editedBy))} on ${esc(rec.editedAt||'')}${rec.editNote?' — '+esc(rec.editNote):''}`:''}
    </div>` : ''}

    ${locked ? `<div class="note amber">This day is closed for editing. ${rec&&rec.editedBy?'Your manager has amended it.':'Ask your manager if something needs correcting.'}</div>` : ''}
    ${!locked && cutoffPassed && !rec ? `<div class="note red"><b>Past the deadline.</b> You can still file this, but it will be recorded as late and will pull your EOD score down.</div>` : ''}

    <div class="table-wrap">
      <table class="data-table eod-table"><thead><tr>
        <th style="width:110px;">Time</th><th style="width:170px;">Task</th><th style="width:170px;">Category</th><th>Work done</th><th style="width:150px;">Status</th>
      </tr></thead><tbody>${rows}</tbody></table>
    </div>

    <div class="form-grid" style="margin-top:16px;">
      <div class="field span2"><label>Summary of the day</label>
        <textarea id="eod_summary" placeholder="Two or three lines on what moved forward today." ${locked?'disabled':''}>${esc(rec?rec.summary||'':'')}</textarea></div>
      <div class="field span2"><label>Blockers / help needed</label>
        <textarea id="eod_blockers" placeholder="Anything holding you up — material, approval, information." ${locked?'disabled':''}>${esc(rec?rec.blockers||'':'')}</textarea></div>
      <div class="field span2"><label>Plan for tomorrow</label>
        <textarea id="eod_tomorrow" placeholder="What you intend to pick up next." ${locked?'disabled':''}>${esc(rec?rec.tomorrow||'':'')}</textarea></div>
      ${mode!=='self' ? `<div class="field span2"><label>Edit note (visible to the employee)</label>
        <input id="eod_editnote" value="${escAttr(rec?rec.editNote||'':'')}" placeholder="Why you amended this record."></div>` : ''}
    </div>

    ${locked ? '' : `<div class="actions">
      <button class="btn primary" onclick="saveEod('${jsStr(e.id)}','${date}','${mode}')">${rec ? 'Update EOD' : 'Submit EOD'}</button>
      ${rec && mode!=='self' ? `<button class="btn danger" onclick="deleteEod('${jsStr(e.id)}','${date}','${mode}')">Delete EOD</button>` : ''}
    </div>`}`;
}
function saveEod(empId, date, mode){
  const e = employees[empId]; if(!e) return;
  const tpl = slotTemplate();
  const existing = getEod(e, date);
  const count = (existing && existing.slots && existing.slots.length) ? existing.slots.length : tpl.length;
  const slots = [];
  for(let i=0;i<count;i++){
    const base = (existing && existing.slots && existing.slots[i]) ? existing.slots[i] : tpl[i] || {from:'',to:''};
    slots.push({
      from: base.from, to: base.to,
      taskId: ($('eod_task_'+i)||{}).value || '',
      category: ($('eod_cat_'+i)||{}).value || '',
      work: (($('eod_work_'+i)||{}).value || '').trim(),
      status: ($('eod_st_'+i)||{}).value || 'Completed'
    });
  }
  const filledSlots = slots.filter(s=> s.work).length;
  if(!filledSlots){ toast('Fill in at least one time slot before submitting.', 'err'); return; }
  const summary = ($('eod_summary').value||'').trim();
  if(mode==='self' && !summary){ toast('Add a short summary of your day.', 'err'); return; }

  const now = new Date();
  const nowStamp = now.toISOString().slice(0,10) + ' ' + now.toTimeString().slice(0,5);
  let late;
  if(existing){ late = existing.late; }
  else {
    const filedToday = todayISO()===date;
    late = !filedToday || parseTime(now.toTimeString().slice(0,5)) > parseTime(eodPolicy.cutoff);
  }

  const rec = {
    date, slots, summary,
    blockers: ($('eod_blockers').value||'').trim(),
    tomorrow: ($('eod_tomorrow').value||'').trim(),
    slotsFilled: filledSlots,
    late,
    submittedAt: existing ? existing.submittedAt : nowStamp,
    filedBy: existing ? existing.filedBy : (mode==='self' ? 'self' : session.id)
  };
  if(mode!=='self'){
    rec.editedBy = session.id; rec.editedAt = nowStamp;
    rec.editNote = (($('eod_editnote')||{}).value||'').trim();
  } else if(existing){
    rec.editedBy = existing.editedBy; rec.editedAt = existing.editedAt; rec.editNote = existing.editNote;
  }

  e.eods = e.eods || [];
  const i = e.eods.findIndex(r=> r.date===date);
  if(i>=0) e.eods[i] = rec; else e.eods.push(rec);

  /* keep the slot statuses and task statuses in step */
  slots.forEach(s=>{
    if(!s.taskId) return;
    const t = (e.tasks||[]).find(x=> x.tid===s.taskId); if(!t) return;
    if(s.status==='Completed' && t.status!=='Completed'){ t.status='Completed'; t.updatedOn = todayISO(); }
    if(s.status==='Blocked' && t.status!=='Completed'){ t.status='Blocked'; t.updatedOn = todayISO(); }
  });

  consolidateMonth(e, date.slice(0,7), false);
  persistEmployees();
  toast(existing ? 'EOD updated.' : (late ? 'EOD submitted — recorded as late.' : 'EOD submitted on time.'), late && !existing ? '' : 'ok');
  if(mode==='self') renderEmpDay();
  else if(mode==='manager') renderMgrDay();
  else renderAdminEodLog();
  updateBadges();
}
function deleteEod(empId, date, mode){
  if(!confirm('Delete the EOD for ' + dayLabel(date) + '? It will count as not filed.')) return;
  const e = employees[empId];
  e.eods = (e.eods||[]).filter(r=> r.date!==date);
  consolidateMonth(e, date.slice(0,7), false);
  persistEmployees();
  toast('EOD deleted.', '');
  if(mode==='manager') renderMgrDay(); else renderAdminEodLog();
  updateBadges();
}

/* ---------------- employee: My Day & EOD ---------------- */
let empDayDate = null;
function renderEmpDay(){
  const e = employees[session.id]; if(!e) return;
  const area = $('empDayArea');
  if(!empDayDate) empDayDate = todayISO();
  const date = empDayDate;
  const tasks = tasksFor(e, date);
  const month = date.slice(0,7);
  const st = eodStatsForMonth(e, month);
  const rec = getEod(e, date);
  const wEod = rolesConfig.weights.eod || 0;

  const taskCards = tasks.length ? tasks.map(t=>`
    <div class="item">
      <div class="top">
        <span>${esc(t.title)}</span>
        <span style="display:flex;gap:6px;align-items:center;">
          <span class="pill soft">${esc(t.priority)}</span>
          <span class="pill ${t.status==='Completed'?'Approved':(t.status==='Blocked'?'Rejected':'Pending')}">${esc(t.status)}</span>
        </span>
      </div>
      <div class="meta">Assigned by ${esc(submitterName(t.assignedBy))}${t.hours?' · '+t.hours+' hr(s) expected':''}${t.verify==='Reopened'?' · reopened by your manager':''}${t.verify==='Accepted'?' · accepted':''}</div>
      ${t.detail?`<div class="body">${esc(t.detail)}</div>`:''}
      <div class="form-grid" style="margin-top:11px;">
        <div class="field"><label>Status</label>
          <select id="mytk_st_${t.tid}">
            ${['Assigned','In Progress','Completed','Blocked','Carried Forward'].map(o=>`<option ${t.status===o?'selected':''}>${o}</option>`).join('')}
          </select></div>
        <div class="field span2"><label>Your remark</label>
          <input id="mytk_rm_${t.tid}" value="${escAttr(t.empRemark||'')}" placeholder="Progress, quantity done, who you spoke to…"></div>
      </div>
      <div class="row-actions"><button class="btn primary sm" onclick="updateMyTask('${jsStr(t.tid)}')">Save status</button></div>
    </div>`).join('') : `<div class="empty"><b>No tasks assigned for this day</b>Your manager hasn't set anything specific — file your EOD against categories instead.</div>`;

  area.innerHTML = `
    <div class="panel rise">
      <div class="head-row">
        <div>
          <h2>My day</h2>
          <p class="hint">Update the tasks your manager assigned, then file your end-of-day report below.</p>
        </div>
        <div class="field" style="width:180px;"><label>Date</label>
          <input type="date" value="${date}" max="${todayISO()}" onchange="empDayDate=this.value; renderEmpDay();"></div>
      </div>
      <div class="stat-grid" style="margin-bottom:0;">
        <div class="stat"><div class="k">Today's EOD</div><div class="v" style="font-size:17px;">${rec?(rec.late?'Filed late':'Filed'):'Pending'}</div>
          <div class="d">${rec?('Submitted '+esc(rec.submittedAt||'')):('Due by '+fmt12(eodPolicy.cutoff))}</div></div>
        <div class="stat"><div class="k">${monthShort(month)} filed</div><div class="v">${st.filed}<small> / ${st.expected}</small></div>
          <div class="d">${st.missing?st.missing+' day(s) missed':'Fully up to date'}</div></div>
        <div class="stat"><div class="k">Tasks done</div><div class="v">${st.tasksDone}<small> / ${st.tasksTotal}</small></div>
          <div class="d">${st.tasksBlocked?st.tasksBlocked+' blocked':'Nothing blocked'}</div></div>
        <div class="stat"><div class="k">EOD score</div><div class="v" data-count="${(st.pct*100).toFixed(0)}">0</div>
          <div class="d">${wEod?'Worth '+pct(wEod)+'% of your monthly score':'No weight set yet'}</div></div>
      </div>
    </div>

    <div class="panel rise" style="--d:.08s">
      <h2>Tasks for ${dayLabel(date)}</h2>
      <p class="hint">${tasks.length?'Mark each one as you go — your EOD picks the status up automatically.':''}</p>
      <div class="list">${taskCards}</div>
    </div>

    <div class="panel rise" style="--d:.16s">
      ${eodEditorHtml(e, date, 'self')}
    </div>`;
  activateViz(area);
}

/* ---------------- manager: Tasks & EOD ---------------- */
let mgrDayDate = null;
let mgrDayFocus = null;
function renderMgrDay(){
  const area = $('mgrDayArea'); if(!area) return;
  if(!mgrDayDate) mgrDayDate = todayISO();
  const date = mgrDayDate;
  const team = teamOf(session.id);
  if(!team.length){
    area.innerHTML = `<div class="panel"><h2>Tasks &amp; EOD</h2>
      <div class="empty" style="margin-top:12px;"><b>No team yet</b>Ask HR to assign team members to your account.</div></div>`;
    return;
  }
  const opts = team.map(e=>`<option value="${escAttr(e.id)}">${esc(e.name)} (${esc(e.id)})</option>`).join('');
  const filed = team.filter(e=> getEod(e, date)).length;
  const pendingVerify = team.reduce((s,e)=> s + tasksFor(e,date).filter(t=>t.status==='Completed' && t.verify==='Pending').length, 0);

  area.innerHTML = `
    <div class="panel rise">
      <div class="head-row">
        <div>
          <h2>Tasks &amp; EOD</h2>
          <p class="hint">Assign the day's work, then check what came back. You can edit any team member's EOD.</p>
        </div>
        <div class="field" style="width:180px;"><label>Date</label>
          <input type="date" value="${date}" onchange="mgrDayDate=this.value; mgrDayFocus=null; renderMgrDay();"></div>
      </div>
      <div class="stat-grid" style="margin-bottom:0;">
        <div class="stat"><div class="k">EODs in</div><div class="v">${filed}<small> / ${team.length}</small></div>
          <div class="d">${team.length-filed?(team.length-filed)+' outstanding':'Everyone has filed'}</div></div>
        <div class="stat"><div class="k">Tasks assigned</div><div class="v">${team.reduce((s,e)=>s+tasksFor(e,date).length,0)}</div>
          <div class="d">${dayLabel(date)}</div></div>
        <div class="stat"><div class="k">Awaiting your check</div><div class="v">${pendingVerify}</div>
          <div class="d">${pendingVerify?'Completed, not yet accepted':'Nothing to verify'}</div></div>
        <div class="stat"><div class="k">Non-working day</div><div class="v" style="font-size:17px;">${isWorkingDay(date)?'No':'Yes'}</div>
          <div class="d">${eodPolicy.workWeek==='mon-sat'?'Mon–Sat schedule':(eodPolicy.workWeek==='mon-fri'?'Mon–Fri schedule':'All days')}</div></div>
      </div>
    </div>

    <div class="panel rise" style="--d:.06s">
      <h2>Assign a task</h2>
      <p class="hint">Short, checkable pieces of work. The employee updates the status and refers to it in their EOD.</p>
      <div class="form-grid">
        <div class="field"><label>Team member</label><select id="tk_emp">${opts}</select></div>
        <div class="field"><label>Date</label><input id="tk_date" type="date" value="${date}"></div>
        <div class="field"><label>Priority</label><select id="tk_priority"><option>High</option><option selected>Normal</option><option>Low</option></select></div>
        <div class="field"><label>Expected hours</label><input id="tk_hours" type="number" step="0.5" min="0" placeholder="e.g. 2"></div>
        <div class="field span2"><label>Task</label><input id="tk_title" placeholder="e.g. Complete LED panel assembly for job #4412"></div>
        <div class="field span2"><label>Detail (optional)</label><textarea id="tk_detail" placeholder="Specifics, quantities, contact person, location."></textarea></div>
      </div>
      <div class="actions"><button class="btn primary" onclick="assignTask()">Assign task</button></div>
    </div>

    <div class="panel rise" style="--d:.12s">
      <h2>${dayLabel(date)} — team status</h2>
      <div class="table-wrap">
        <table class="data-table"><thead><tr>
          <th>Employee</th><th>Tasks</th><th>EOD</th><th>Slots filled</th><th>Summary</th><th></th>
        </tr></thead><tbody>
        ${team.map(e=>{
          const t = tasksFor(e, date);
          const done = t.filter(x=>x.status==='Completed').length;
          const rec = getEod(e, date);
          return `<tr>
            <td><b>${esc(e.name)}</b><br><span style="color:var(--muted);font-size:11px;">${esc(e.role||e.id)}</span></td>
            <td>${t.length?done+' of '+t.length+' done':'—'}</td>
            <td>${rec?`<span class="pill ${rec.late?'Rejected':'Approved'}">${rec.late?'Late':'On time'}</span>`:'<span class="pill Pending">Not filed</span>'}</td>
            <td>${rec?(rec.slotsFilled||0)+' slot(s)':'—'}</td>
            <td style="white-space:normal;max-width:280px;color:var(--muted);">${rec?esc((rec.summary||'').slice(0,90))+((rec.summary||'').length>90?'…':''):'—'}</td>
            <td><button class="btn ghost sm" onclick="mgrDayFocus='${jsStr(e.id)}'; renderMgrDay();">${rec?'Open / edit':'File for them'}</button></td>
          </tr>`;
        }).join('')}
        </tbody></table>
      </div>
    </div>

    ${team.map(e=> tasksFor(e,date).length ? `
    <div class="panel rise" style="--d:.18s">
      <h2 class="eyebrow">${esc(e.name)} · tasks on ${dayLabel(date)}</h2>
      <div class="list">
      ${tasksFor(e,date).map(t=>`
        <div class="item">
          <div class="top"><span>${esc(t.title)}</span>
            <span style="display:flex;gap:6px;">
              <span class="pill soft">${esc(t.priority)}</span>
              <span class="pill ${t.status==='Completed'?'Approved':(t.status==='Blocked'?'Rejected':'Pending')}">${esc(t.status)}</span>
            </span></div>
          <div class="meta">${t.updatedOn?'Updated '+t.updatedOn:'Not touched yet'}${t.hours?' · '+t.hours+' hr(s) expected':''} · verification: ${esc(t.verify||'Pending')}</div>
          ${t.detail?`<div class="body">${esc(t.detail)}</div>`:''}
          ${t.empRemark?`<div class="body" style="margin-top:6px;color:var(--ink);"><b>Employee:</b> ${esc(t.empRemark)}</div>`:''}
          <div class="row-actions">
            ${t.status==='Completed' && t.verify!=='Accepted' ? `<button class="btn primary sm" onclick="setTaskVerify('${jsStr(e.id)}','${jsStr(t.tid)}','Accepted')">Accept</button>` : ''}
            ${t.status==='Completed' ? `<button class="btn ghost sm" onclick="setTaskVerify('${jsStr(e.id)}','${jsStr(t.tid)}','Reopened')">Reopen</button>` : ''}
            <button class="btn danger sm" onclick="deleteTask('${jsStr(e.id)}','${jsStr(t.tid)}')">Delete</button>
          </div>
        </div>`).join('')}
      </div>
    </div>` : '').join('')}

    ${mgrDayFocus && employees[mgrDayFocus] ? `
    <div class="panel rise" id="mgrEodEditor">
      ${eodEditorHtml(employees[mgrDayFocus], date, 'manager')}
    </div>` : ''}`;
  activateViz(area);
  if(mgrDayFocus && $('mgrEodEditor')) $('mgrEodEditor').scrollIntoView({behavior:'smooth', block:'start'});
}

/* ---------------- admin: EOD log, compliance, policy ---------------- */
let currentEodSection = 'log';
let admEodFocus = null;
function showEodSection(sub){
  currentEodSection = sub;
  document.querySelectorAll('#admin-eod > .view').forEach(v=>v.classList.remove('active'));
  const el = $('eod-'+sub); if(el) el.classList.add('active');
  document.querySelectorAll('#eodSubnav button').forEach(b=> b.classList.toggle('active', b.getAttribute('data-sub')===sub));
  if(sub==='log'){ if(!$('admEodDate').value) $('admEodDate').value = todayISO(); renderAdminEodLog(); }
  if(sub==='compliance'){ if(!$('admEodMonth').value) $('admEodMonth').value = thisMonth(); renderEodCompliance(); }
  if(sub==='policy') fillEodPolicyForm();
}
function renderAdminEodLog(){
  const area = $('admEodLogArea'); if(!area) return;
  if(!$('admEodDate').value) $('admEodDate').value = todayISO();
  const date = $('admEodDate').value;
  const list = Object.values(employees).sort((a,b)=>(a.name||'').localeCompare(b.name||''));
  if(!list.length){ area.innerHTML = `<div class="empty"><b>No employees yet</b>Add people to the directory first.</div>`; return; }
  const filed = list.filter(e=> getEod(e, date)).length;
  area.innerHTML = `
    <div class="stat-grid">
      <div class="stat"><div class="k">EODs filed</div><div class="v">${filed}<small> / ${list.length}</small></div><div class="d">${dayLabel(date)}</div></div>
      <div class="stat"><div class="k">Filed late</div><div class="v">${list.filter(e=>{const r=getEod(e,date); return r&&r.late;}).length}</div><div class="d">Past ${fmt12(eodPolicy.cutoff)}</div></div>
      <div class="stat"><div class="k">Tasks assigned</div><div class="v">${list.reduce((s,e)=>s+tasksFor(e,date).length,0)}</div><div class="d">Across the company</div></div>
      <div class="stat"><div class="k">Working day</div><div class="v" style="font-size:17px;">${isWorkingDay(date)?'Yes':'No'}</div><div class="d">Per EOD policy</div></div>
    </div>
    <div class="table-wrap">
      <table class="data-table"><thead><tr>
        <th>Employee</th><th>Department</th><th>Tasks</th><th>EOD</th><th>Submitted</th><th>Summary</th><th></th>
      </tr></thead><tbody>
      ${list.map(e=>{
        const rec = getEod(e, date), t = tasksFor(e, date);
        return `<tr>
          <td><b>${esc(e.name)}</b><br><span style="color:var(--muted);font-size:11px;">${esc(e.id)}</span></td>
          <td>${esc(e.department||'—')}</td>
          <td>${t.length?t.filter(x=>x.status==='Completed').length+' of '+t.length:'—'}</td>
          <td>${rec?`<span class="pill ${rec.late?'Rejected':'Approved'}">${rec.late?'Late':'On time'}</span>`:'<span class="pill Pending">Not filed</span>'}</td>
          <td>${rec?esc(rec.submittedAt||''):'—'}</td>
          <td style="white-space:normal;max-width:260px;color:var(--muted);">${rec?esc((rec.summary||'').slice(0,80))+((rec.summary||'').length>80?'…':''):'—'}</td>
          <td><button class="btn ghost sm" onclick="admEodFocus='${jsStr(e.id)}'; renderAdminEodLog();">${rec?'Open / edit':'File'}</button></td>
        </tr>`;
      }).join('')}
      </tbody></table>
    </div>
    ${admEodFocus && employees[admEodFocus] ? `
      <div class="divider"></div>
      <div id="admEodEditor">${eodEditorHtml(employees[admEodFocus], date, 'admin')}</div>` : ''}`;
  activateViz(area);
  if(admEodFocus && $('admEodEditor')) $('admEodEditor').scrollIntoView({behavior:'smooth', block:'center'});
}
function renderEodCompliance(){
  const area = $('admEodComplianceArea'); if(!area) return;
  if(!$('admEodMonth').value) $('admEodMonth').value = thisMonth();
  const month = $('admEodMonth').value;
  const list = Object.values(employees).map(e=>({ e, st: eodStatsForMonth(e, month) }))
    .sort((a,b)=> b.st.pct - a.st.pct);
  if(!list.length){ area.innerHTML = `<div class="empty"><b>No employees yet</b></div>`; return; }
  const avg = list.reduce((s,x)=>s+x.st.pct,0)/list.length;
  const wEod = rolesConfig.weights.eod || 0;
  area.innerHTML = `
    ${wEod ? '' : `<div class="note amber"><b>EOD carries no weight yet.</b> Set an EOD &amp; task weight under Roles &amp; KPIs for these numbers to affect the monthly score and performance-linked pay.</div>`}
    <div class="stat-grid">
      <div class="stat"><div class="k">Company EOD score</div><div class="v" data-count="${(avg*100).toFixed(0)}">0</div><div class="d">${monthLabel(month)}</div></div>
      <div class="stat"><div class="k">Fully compliant</div><div class="v">${list.filter(x=>x.st.missing===0 && x.st.expected>0).length}<small> / ${list.length}</small></div><div class="d">No missed days</div></div>
      <div class="stat"><div class="k">Late filings</div><div class="v">${list.reduce((s,x)=>s+x.st.late,0)}</div><div class="d">Past the deadline</div></div>
      <div class="stat"><div class="k">Weight in score</div><div class="v">${pct(wEod)}<small>%</small></div><div class="d">${wEod?'Feeds variable pay':'Not counted'}</div></div>
    </div>
    <div class="table-wrap">
      <table class="data-table"><thead><tr>
        <th>Employee</th><th class="num">Filed</th><th class="num">On time</th><th class="num">Late</th><th class="num">Missed</th>
        <th class="num">Tasks done</th><th class="num">EOD score</th><th>Effect on pay</th>
      </tr></thead><tbody>
      ${list.map(x=>{
        const st = x.st;
        const mo = getMonthly(x.e, month);
        const contribution = wEod ? st.pct*wEod*100 : 0;
        const varBase = x.e.varBase||0;
        const rupees = wEod ? Math.round(varBase * (contribution/100)) : 0;
        return `<tr>
          <td><b>${esc(x.e.name)}</b><br><span style="color:var(--muted);font-size:11px;">${esc(x.e.id)}</span></td>
          <td class="num">${st.filed} / ${st.expected}</td>
          <td class="num">${st.onTime}</td>
          <td class="num" style="color:${st.late?'var(--red)':'inherit'}">${st.late}</td>
          <td class="num" style="color:${st.missing?'var(--red)':'inherit'}">${st.missing}</td>
          <td class="num">${st.tasksTotal?st.tasksDone+' / '+st.tasksTotal:'—'}</td>
          <td class="num"><b>${(st.pct*100).toFixed(0)}%</b></td>
          <td>${wEod?`${contribution.toFixed(1)} of ${pct(wEod)} points · ≈ ₹${inr(rupees)} of variable pay`:'—'}${mo?'':' <span class="pill soft">month not scored</span>'}</td>
        </tr>`;
      }).join('')}
      </tbody></table>
    </div>
    <div class="note" style="margin-top:16px;">
      <b>How the EOD score works.</b> ${Math.round((eodPolicy.onTimeWeight||0.5)*100)}% of it is on-time filing against expected working days,
      the rest is the share of assigned tasks marked complete. Where no tasks were assigned, filing rate is used for both halves.
    </div>`;
  activateViz(area);
}
function fillEodPolicyForm(){
  $('eodStart').value = eodPolicy.shiftStart;
  $('eodEnd').value = eodPolicy.shiftEnd;
  $('eodSlot').value = String(eodPolicy.slotMinutes);
  $('eodCutoff').value = eodPolicy.cutoff;
  $('eodWorkWeek').value = eodPolicy.workWeek;
  $('eodOnTimeW').value = Math.round((eodPolicy.onTimeWeight==null?0.5:eodPolicy.onTimeWeight)*100);
  $('eodCategories').value = (eodPolicy.categories||[]).join('\n');
}
function saveEodPolicy(){
  const cats = ($('eodCategories').value||'').split('\n').map(s=>s.trim()).filter(Boolean);
  eodPolicy.shiftStart = $('eodStart').value || '09:30';
  eodPolicy.shiftEnd = $('eodEnd').value || '18:30';
  eodPolicy.slotMinutes = parseInt($('eodSlot').value,10) || 120;
  eodPolicy.cutoff = $('eodCutoff').value || '23:00';
  eodPolicy.workWeek = $('eodWorkWeek').value;
  eodPolicy.onTimeWeight = clamp((parseFloat($('eodOnTimeW').value)||0)/100, 0, 1);
  eodPolicy.categories = cats.length ? cats : defaultEodPolicy().categories;
  persistEodPolicy();
  toast('EOD policy saved — the template now has ' + slotTemplate().length + ' slot(s).', 'ok');
}

/* =====================================================================
   EMPLOYEE SIDE
   ===================================================================== */
function greeting(){
  const h = new Date().getHours();
  if(h < 12) return 'Good morning';
  if(h < 17) return 'Good afternoon';
  return 'Good evening';
}
let empPerfMonth = null;

function renderEmpHome(){
  const e = employees[session.id];
  if(!e){
    // Never leave this panel silently blank — that hides a real problem instead of
    // reporting it. If this fires, the logged-in employee's own record did not come
    // back from the server, which almost always means their account's Employee ID
    // doesn't exactly match their employee record's ID in the database.
    const area = $('empHomeArea');
    if(area) area.innerHTML = `<div class="panel"><div class="empty">
      <b>Your profile could not be loaded.</b>
      Your login worked, but the server did not return your employee record
      (ID: ${esc(session.id||'unknown')}). This usually means the Employee ID your
      account signs in with doesn't exactly match your record's ID in the database
      — ask HR to check this under Directory → Edit, or via the Employee ID shown
      under Managers &amp; Access.
    </div></div>`;
    return;
  }
  const area = $('empHomeArea');
  const latest = latestMonthly(e);
  const hist = monthlyHistory(e);
  const prev = hist.length > 1 ? hist[1] : null;
  const b = latest ? band(latest.finalScore) : null;
  const delta = (latest && prev) ? latest.finalScore - prev.finalScore : null;
  const month = thisMonth();
  const openWeeks = weeksInMonth(month) - approvedWeeks(e, month).length;

  const hybrid = e.empType==='hybrid';
  const notices = noticesFor(e);
  const incThis = incentiveTotal(e, month);
  const incSeries = incentiveSeries(e, 6);
  const people = peopleDates(month);
  const nextHols = upcomingHolidays(3);
  const lastSlip = (e.payslips||[]).length ? e.payslips[e.payslips.length-1] : null;
  const paidTypes = (leavePolicy.types||[]).filter(t=> t.paid && t.mode!=='hours');
  const leaveLeft = paidTypes.reduce((s,t)=> s + Math.max(0, computeLeaveBalance(e, t).balance), 0);
  const pendingLeave = (e.leaveRequests||[]).filter(r=>r.status==='Pending').length;
  const openTickets = (e.supportTickets||[]).filter(t=>t.status==='Open').length;
  const series = careerSeries(e, 8);

  area.innerHTML = `
    <div class="home-hero rise" style="flex-direction:column;align-items:stretch;">
      <div class="hero-company"><span class="dot"></span> FineDots Visual Technology Private Limited</div>
      <div class="hero-body">
        <div class="avatar">${e.photo?`<img src="${escAttr(e.photo)}">`:esc(initials(e.name))}</div>
        <div class="who-txt">
          <div class="hello">${greeting()}</div>
          <div class="nm">${esc((e.name||'').split(' ')[0])}</div>
          <div class="sub">${esc(e.designation||'—')} · ${esc(e.department||'—')}</div>
          <div class="tags">
            <span class="tag">${esc(e.id)}</span>
            ${e.role?`<span class="tag">${esc(e.role)}</span>`:''}
            <span class="tag">${hybrid?'Per-day':esc(e.workLoc||'Office')}</span>
            ${e.doj?`<span class="tag">Since ${dateLabel(e.doj)}</span>`:''}
          </div>
        </div>
        ${latest ? `<div class="hero-score">
          <div class="n" data-count="${latest.finalScore.toFixed(1)}" data-dec="1">0</div>
          <div class="l">${monthShort(latest.month)} score</div>
        </div>` : ''}
      </div>
      <div class="hero-strip">
        <div class="cell"><div class="k">Today</div><div class="v">${new Date().toLocaleDateString('en-GB',{weekday:'short', day:'2-digit', month:'short'})}</div></div>
        <div class="cell"><div class="k">EOD tonight</div><div class="v">${!isWorkingDay(todayISO()) ? 'Not needed' : (getEod(e, todayISO()) ? 'Filed' : 'Due ' + fmt12(eodPolicy.cutoff))}</div></div>
        <div class="cell"><div class="k">${monthShort(month)} weeks</div><div class="v">${approvedWeeks(e, month).length} / ${weeksInMonth(month)}</div></div>
        ${e.incEnabled?`<div class="cell"><div class="k">Incentives</div><div class="v">₹${inr(incThis)}</div></div>`:''}
      </div>
    </div>

    <div class="stat-grid">
      <div class="stat rise" style="--d:.06s">
        <div class="k">Current score</div>
        <div class="v">${latest?`<span data-count="${latest.finalScore.toFixed(1)}" data-dec="1">0</span><small> /100</small>`:'—'}</div>
        <div class="d ${delta==null?'':(delta>=0?'up':'down')}">${delta==null?(latest?'First month scored':'Not scored yet'):(delta>=0?'▲ ':'▼ ')+Math.abs(delta).toFixed(1)+' vs '+monthShort(prev.month)}</div>
      </div>
      <div class="stat rise" style="--d:.12s">
        <div class="k">This month</div>
        <div class="v">${approvedWeeks(e, month).length}<small> / ${weeksInMonth(month)} wks</small></div>
        <div class="d">${openWeeks>0?openWeeks+' week(s) still open':'All weeks reviewed'}</div>
      </div>
      <div class="stat rise" style="--d:.18s">
        <div class="k">${hybrid?'Days paid this month':'Paid leave left'}</div>
        <div class="v">${hybrid
          ? (function(){ const a=getAttendance(e, month); return a ? a.daysWorked+'<small> days</small>' : '—'; })()
          : leaveLeft+'<small> days</small>'}</div>
        <div class="d">${hybrid
          ? 'Paid ₹'+inr(e.dayRate||0)+' per day worked'
          : (pendingLeave?pendingLeave+' request(s) pending':'No pending requests')}</div>
      </div>
      ${e.incEnabled ? `<div class="stat rise" style="--d:.21s">
        <div class="k">Incentives ${monthShort(month)}</div>
        <div class="v">₹${inr(incThis)}</div>
        <div class="d">${incThis?incentivesFor(e,month).length+' award(s) recorded':'Nothing yet this month'}</div>
      </div>` : ''}
      <div class="stat rise" style="--d:.24s">
        <div class="k">Last net pay</div>
        <div class="v">${lastSlip?'₹'+inr(lastSlip.net):'—'}</div>
        <div class="d">${lastSlip?monthLabel(lastSlip.month):'No payslip published yet'}</div>
      </div>
    </div>

    ${(notices.current.length || notices.upcoming.length) ? `
    <div class="panel rise" style="--d:.27s">
      <div class="head-row">
        <div><h2>Notice board</h2><p class="hint">From HR and your manager.</p></div>
        <button class="btn ghost sm" onclick="showEmpTab('company')">All notices &amp; calendar →</button>
      </div>
      ${notices.current.length ? `<div class="list">${notices.current.slice(0,3).map(n=>noticeCard(n,false)).join('')}</div>` : ''}
      ${notices.upcoming.length ? `
        <div class="eyebrow" style="margin:${notices.current.length?'16px':'0'} 0 10px;">Coming up</div>
        <div class="list">${notices.upcoming.slice(0,3).map(n=>noticeCard(n,false)).join('')}</div>` : ''}
    </div>` : ''}

    <div class="panel rise" style="--d:.3s">
      <div class="head-row">
        <div>
          <h2>Where you stand</h2>
          <p class="hint">${latest?`Consolidated for ${monthLabel(latest.month)}, built from ${latest.source==='weekly'?(latest.weeks||[]).length+' approved weekly review(s)':'an HR entry'}.`:'Your score appears once your manager files a weekly review and HR approves it.'}</p>
        </div>
        <button class="btn ghost sm" onclick="showEmpTab('performance')">Full breakdown →</button>
      </div>
      ${latest ? `
        <div class="score-hero">
          ${dialSvg(latest.finalScore, {size:158})}
          <div class="metrics">
            ${metricRow('KPI achievement', pct(rolesConfig.weights.kpi)+'% weight', latest.kpiPct*100, 'ink')}
            ${metricRow('Behaviour', pct(rolesConfig.weights.behaviour)+'% weight', latest.behaviourPct*100, 'ink')}
            ${metricRow('Attendance', pct(rolesConfig.weights.attendance)+'% weight', latest.attendancePct*100, 'ink')}
            ${(rolesConfig.weights.eod||0) ? metricRow('EOD & task discipline', pct(rolesConfig.weights.eod)+'% weight', (latest.eodPct||0)*100, 'ink') : ''}
            <div style="margin-top:2px;"><span class="band-pill ${b.cls}">${b.label}</span></div>
          </div>
        </div>` : `<div class="empty"><b>No score yet</b>Nothing has been approved against your record so far.</div>`}
    </div>

    <div class="panel rise" style="--d:.36s">
      <h2>${monthLabel(month)} week by week</h2>
      <p class="hint">Each block is one week of the month. Only approved weeks count toward your monthly score.</p>
      ${weekStripHtml(e, month)}
    </div>

    ${series.length > 1 ? `
    <div class="panel rise" style="--d:.42s">
      <h2>Your trend</h2>
      <p class="hint">Last ${series.length} consolidated months · career average ${careerAverage(e).toFixed(1)}/100.</p>
      ${trendSvg(series, {height:190})}
    </div>` : ''}

    ${e.incEnabled ? `
    <div class="panel rise" style="--d:.44s">
      <div class="head-row">
        <div><h2>My incentives</h2><p class="hint">Total awarded each month over the last six months.</p></div>
        <button class="btn ghost sm" onclick="showEmpTab('claims')">Details &amp; claims →</button>
      </div>
      ${barChartSvg(incSeries, {height:150})}
    </div>` : ''}

    ${(people.length || nextHols.length) ? `
    <div class="panel rise" style="--d:.46s">
      <div class="head-row"><div><h2>Around the company</h2>
        <p class="hint">${monthLabel(month)} celebrations and the next holidays.</p></div></div>
      ${people.length ? peopleDatesHtml(month, true) : ''}
      ${nextHols.length ? `<div class="eyebrow" style="margin:${people.length?'16px':'0'} 0 10px;">Next holidays</div>
        <div class="list">${nextHols.map(h=>`<div class="item">
          <div class="top"><span>${esc(h.name)}</span><span class="pill ${h.type==='Public holiday'?'ink':'soft'}">${esc(h.type)}</span></div>
          <div class="meta">${dateLabel(h.date)} · ${new Date(h.date+'T00:00:00').toLocaleDateString('en-GB',{weekday:'long'})}</div>
        </div>`).join('')}</div>` : ''}
    </div>` : ''}

    <div class="panel rise" style="--d:.48s">
      <h2 class="eyebrow">Quick actions</h2>
      <div class="quick-row">
        <button class="btn ghost" onclick="showEmpTab('day')">File today's EOD</button>
        <button class="btn ghost" onclick="showEmpTab('leave')">Request leave</button>
        ${e.reimbEnabled?`<button class="btn ghost" onclick="showEmpTab('claims')">Claim a reimbursement</button>`:''}
        <button class="btn ghost" onclick="showEmpTab('payslips')">View payslips${(e.payslips||[]).length?' ('+e.payslips.length+')':''}</button>
        <button class="btn ghost" onclick="showEmpTab('support')">Raise a query${openTickets?' ('+openTickets+' open)':''}</button>
      </div>
    </div>`;
  activateViz(area);
}

function renderMyPerformance(){
  const e = employees[session.id]; if(!e) return;
  const area = $('empPerfArea');
  const hist = monthlyHistory(e);
  if(!hist.length && !(e.weeklyScores||[]).length){
    area.innerHTML = `<div class="panel"><h2>My performance</h2>
      <div class="empty" style="margin-top:12px;"><b>Nothing recorded yet</b>Your manager files a weekly review, HR approves it, and it shows up here.</div></div>`;
    return;
  }
  const months = [...new Set([...(e.scores||[]).map(s=>s.month), ...(e.weeklyScores||[]).map(w=>w.month)])].sort().reverse();
  if(!empPerfMonth || months.indexOf(empPerfMonth) < 0) empPerfMonth = months[0] || thisMonth();
  const month = empPerfMonth;
  const mo = getMonthly(e, month);
  const kras = krasFor(e);
  const b = mo ? band(mo.finalScore) : null;
  const series = careerSeries(e, 12);
  const idx = hist.findIndex(s=>s.month===month);
  const prev = idx >= 0 && hist[idx+1] ? hist[idx+1] : null;
  const delta = (mo && prev) ? mo.finalScore - prev.finalScore : null;
  const best = hist.length ? hist.reduce((a,c)=> c.finalScore>a.finalScore?c:a) : null;

  const kraBars = kras.map((k,i)=>{
    const ach = mo ? (mo.achievements[i]||0)*100 : 0;
    const contrib = mo ? (k.weight||0)*(mo.achievements[i]||0)*100 : 0;
    const fill = ach>=85?'good':(ach>=70?'ink':(ach>=55?'warn':'red'));
    return `<div class="metric">
      <div class="top">
        <div class="lb">${esc(k.name)}${isAutoKra(k)?' <span class="auto-tag">from EOD</span>':''} <span>weight ${Math.round((k.weight||0)*100)}%</span></div>
        <div class="vl">${ach.toFixed(0)}%</div>
      </div>
      <div class="track"><div class="fill ${fill}" data-fill="${clamp(ach,0,100).toFixed(1)}"></div></div>
      <div class="contrib" style="margin-top:5px;">Contributes ${contrib.toFixed(1)} of ${Math.round((k.weight||0)*100)} KPI points</div>
    </div>`;
  }).join('');

  const weeks = weeklyForMonth(e, month);

  area.innerHTML = `
    <div class="panel">
      <div class="head-row">
        <div>
          <h2>My performance</h2>
          <p class="hint">Your score is the average of the weekly reviews HR has approved for the month.</p>
        </div>
        <div class="field" style="width:200px;"><label>Month</label>
          <select onchange="empPerfMonth=this.value; renderMyPerformance();">
            ${months.map(m=>`<option value="${m}" ${m===month?'selected':''}>${monthLabel(m)}</option>`).join('')}
          </select>
        </div>
      </div>
      ${mo ? `
      <div class="score-hero">
        ${dialSvg(mo.finalScore)}
        <div class="metrics">
          ${metricRow('KPI achievement', pct(rolesConfig.weights.kpi)+'% weight', mo.kpiPct*100, 'ink')}
          ${metricRow('Behaviour', pct(rolesConfig.weights.behaviour)+'% weight', mo.behaviourPct*100, 'ink')}
          ${metricRow('Attendance', pct(rolesConfig.weights.attendance)+'% weight', mo.attendancePct*100, 'ink')}
          ${(rolesConfig.weights.eod||0) ? metricRow('EOD & task discipline', pct(rolesConfig.weights.eod)+'% weight', (mo.eodPct||0)*100, 'ink') : ''}
          <div style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin-top:2px;">
            <span class="band-pill ${b.cls}">${b.label}</span>
            ${delta!=null?`<span style="font-size:11.5px;font-weight:700;color:${delta>=0?'var(--good)':'var(--red)'}">${delta>=0?'▲':'▼'} ${Math.abs(delta).toFixed(1)} vs ${monthShort(prev.month)}</span>`:''}
          </div>
        </div>
      </div>
      <div class="note" style="margin-top:18px;margin-bottom:0;">
        ${mo.source==='weekly'
          ? `Built from week(s) ${(mo.weeks||[]).join(', ')} · ${mo.attendance.late||0} late arrival(s), ${mo.attendance.absent||0} absence(s) counted${mo.attendanceFrom==='register'?' from the attendance register':''}.`
          : 'Entered directly by HR for this month.'}
        ${(rolesConfig.weights.eod||0) ? (function(){
          const st = eodStatsForMonth(e, month);
          return `<br><b>EOD &amp; tasks:</b> ${st.filed} of ${st.expected} day(s) filed, ${st.onTime} on time${st.tasksTotal?', '+st.tasksDone+' of '+st.tasksTotal+' assigned tasks completed':''} — ${(st.pct*100).toFixed(0)}% discipline score carrying ${pct(rolesConfig.weights.eod)}% weight.`;
        })() : ''}
      </div>` : `<div class="empty"><b>${monthLabel(month)} is not consolidated yet</b>Weeks may still be pending approval.</div>`}
    </div>

    <div class="panel">
      <h2>Week by week — ${monthLabel(month)}</h2>
      <p class="hint">Pending weeks are waiting on HR. Rejected weeks go back to your manager to refile.</p>
      ${weekStripHtml(e, month)}
      ${weeks.length ? `<div class="table-wrap" style="margin-top:16px;">
        <table class="data-table"><thead><tr><th>Week</th><th>Dates</th><th class="num">KPI</th><th class="num">Behaviour</th><th class="num">Attendance</th><th class="num">Score</th><th>Status</th></tr></thead><tbody>
        ${weeks.map(w=>`<tr>
          <td><b>W${w.week}</b></td><td>${weekRangeLabel(w.month,w.week)}</td>
          <td class="num">${(w.kpiPct*100).toFixed(1)}%</td>
          <td class="num">${(w.behaviourPct*100).toFixed(0)}%</td>
          <td class="num">${(w.attendancePct*100).toFixed(0)}%</td>
          <td class="num"><b>${w.finalScore.toFixed(1)}</b></td>
          <td><span class="pill ${w.status}">${w.status}</span></td>
        </tr>`).join('')}
        </tbody></table></div>` : ''}
    </div>

    ${kras.length && mo ? `
    <div class="panel">
      <h2>KRA breakdown — ${esc(e.role||'—')}</h2>
      <p class="hint">Each KRA is scored 0–100% and contributes in proportion to its weight.</p>
      <div class="kra-bars">${kraBars}</div>
    </div>` : ''}

    ${series.length ? `
    <div class="panel">
      <div class="head-row">
        <div>
          <h2>Career progression</h2>
          <p class="hint">Every consolidated month on record.</p>
        </div>
        <div style="display:flex;gap:22px;text-align:right;">
          <div><div class="eyebrow">Average</div><div style="font-size:20px;font-weight:800;letter-spacing:-.03em;">${careerAverage(e).toFixed(1)}</div></div>
          ${best?`<div><div class="eyebrow">Best month</div><div style="font-size:20px;font-weight:800;letter-spacing:-.03em;">${best.finalScore.toFixed(1)}</div>
            <div style="font-size:10.5px;color:var(--muted);">${monthShort(best.month)}</div></div>`:''}
        </div>
      </div>
      ${trendSvg(series, {height:210})}
      <div class="table-wrap" style="margin-top:16px;">
        <table class="data-table"><thead><tr><th>Month</th><th class="num">KPI</th><th class="num">Behaviour</th><th class="num">Attendance</th><th class="num">Score</th><th>Band</th></tr></thead><tbody>
        ${hist.map(s=>{const bb=band(s.finalScore);return `<tr>
          <td>${monthLabel(s.month)}</td>
          <td class="num">${(s.kpiPct*100).toFixed(1)}%</td>
          <td class="num">${(s.behaviourPct*100).toFixed(0)}%</td>
          <td class="num">${(s.attendancePct*100).toFixed(0)}%</td>
          <td class="num"><b>${s.finalScore.toFixed(1)}</b></td>
          <td><span class="band-pill ${bb.cls}" style="margin:0;">${bb.label}</span></td>
        </tr>`;}).join('')}
        </tbody></table>
      </div>
      <div class="note" style="margin-top:16px;margin-bottom:0;">
        <b>How the bands work.</b> 85+ outstanding · 70–84 on target · 55–69 needs focus · below 55 below standard.
        Your monthly score also sets the performance-linked part of your pay.
      </div>
    </div>` : ''}`;
  activateViz(area);
}

/* ---------------- payslips ---------------- */
function renderMyPayslips(){
  const e = employees[session.id]; if(!e) return;
  const listEl = $('myPayslipsList');
  $('myPayslipView').innerHTML = '';
  const slips = [...(e.payslips||[])];
  if(!slips.length){
    listEl.innerHTML = `<div class="empty"><b>No payslips yet</b>They appear here once HR publishes your pay for a month.</div>`;
    return;
  }
  listEl.innerHTML = slips.map((p,i)=>i).reverse().map(i=>{
    const p = slips[i];
    return `<div class="item">
      <div class="top">
        <span>${p.month==='Unspecified'?'Unspecified period':monthLabel(p.month)}</span>
        <span style="font-variant-numeric:tabular-nums;">₹${inr(p.net)}</span>
      </div>
      <div class="meta">Published ${p.generatedOn}${p.finalScore!=null?' · score used '+p.finalScore.toFixed(1)+'/100':''}${p.otHours?' · '+p.otHours+' OT hrs':''}</div>
      <div class="row-actions"><button class="btn ghost sm" onclick="viewMyPayslip(${i})">Open payslip</button></div>
    </div>`;
  }).join('');
}
function viewMyPayslip(idx){
  const e = employees[session.id];
  const p = e.payslips[idx];
  $('myPayslipView').innerHTML = p.snapshot;
  $('myPayslipView').scrollIntoView({behavior:'smooth', block:'start'});
}

/* ---------------- leave ---------------- */
function bucketKey(period, dateStr){ return period==='year' ? (dateStr||'').slice(0,4) : (dateStr||'').slice(0,7); }
function requestQty(type, from, to, hours){
  if(type.mode==='hours') return parseFloat(hours)||0;
  if(type.mode==='half') return 0.5;
  if(!from || !to) return 0;
  const days = Math.round((new Date(to) - new Date(from))/86400000) + 1;
  return days > 0 ? days : 0;
}
function computeLeaveBalance(e, type, refDate){
  refDate = refDate || todayISO();
  const bucket = bucketKey(type.period, refDate);
  const used = (e.leaveRequests||[])
    .filter(r=> r.type===type.name && r.status==='Approved' && bucketKey(type.period, r.from)===bucket)
    .reduce((s,r)=> s + (r.qty!=null ? r.qty : requestQty(type, r.from, r.to, r.hours)), 0);
  return { quota:type.quota, used, balance:type.quota - used, period:type.period, unit:leaveUnit(type), bucket };
}
function overageForMonth(e, type, month){
  if(type.mode==='hours' || type.period==='month'){
    const used = (e.leaveRequests||[])
      .filter(r=> r.type===type.name && r.status==='Approved' && (r.from||'').slice(0,7)===month)
      .reduce((s,r)=> s + (r.qty!=null ? r.qty : requestQty(type, r.from, r.to, r.hours)), 0);
    let over = Math.max(0, used - type.quota);
    if(type.mode==='hours') over = over / (leavePolicy.ot.hoursPerDay||8);
    return over;
  }
  const year = month.slice(0,4);
  const cum = upto => (e.leaveRequests||[])
    .filter(r=> r.type===type.name && r.status==='Approved' && (r.from||'').slice(0,4)===year && (r.from||'').slice(0,7) <= upto)
    .reduce((s,r)=> s + (r.qty!=null ? r.qty : requestQty(type, r.from, r.to, r.hours)), 0);
  const prevKey = prevMonth(month);
  const cumThis = cum(month);
  const cumPrev = prevKey.slice(0,4)===year ? cum(prevKey) : 0;
  return Math.max(0, cumThis - type.quota) - Math.max(0, cumPrev - type.quota);
}
function autoLopDaysForMonth(e, month){
  let lop = 0;
  (leavePolicy.types||[]).forEach(type=>{
    if(!type.paid){
      const qty = (e.leaveRequests||[])
        .filter(r=> r.type===type.name && r.status==='Approved' && (r.from||'').slice(0,7)===month)
        .reduce((s,r)=> s + (r.qty!=null ? r.qty : requestQty(type, r.from, r.to, r.hours)), 0);
      lop += type.mode==='hours' ? qty/(leavePolicy.ot.hoursPerDay||8) : qty;
    } else {
      lop += overageForMonth(e, type, month);
    }
  });
  return Math.round(lop*100)/100;
}
function otHourlyRate(e){
  const fixed = (e.basic||0)+(e.hra||0)+(e.conveyance||0)+(e.medical||0)+(e.special||0)+(e.otherAllow||0);
  const days = leavePolicy.ot.daysPerMonth||26, hrs = leavePolicy.ot.hoursPerDay||8;
  return (days*hrs) > 0 ? fixed/(days*hrs) : 0;
}
function perDayRate(e){
  const fixed = (e.basic||0)+(e.hra||0)+(e.conveyance||0)+(e.medical||0)+(e.special||0)+(e.otherAllow||0);
  const days = leavePolicy.ot.daysPerMonth||26;
  return days>0 ? fixed/days : 0;
}
function populateLeaveTypeSelect(){
  const sel = $('leaveType'); if(!sel) return;
  sel.innerHTML = (leavePolicy.types||[]).map(t=>`<option value="${escAttr(t.name)}">${esc(t.name)}${t.paid?'':' (unpaid)'}</option>`).join('');
}
function onLeaveTypeChange(){
  const sel = $('leaveType'), wrap = $('leaveDateFields');
  if(!sel || !wrap) return;
  const type = (leavePolicy.types||[]).find(t=>t.name===sel.value);
  if(!type){ wrap.innerHTML=''; return; }
  if(type.mode==='hours'){
    wrap.innerHTML = `<div class="field"><label>Date</label><input id="leaveFrom" type="date"></div>
      <div class="field"><label>Hours</label><input id="leaveHours" type="number" step="0.5" min="0.5" value="1"></div>`;
  } else if(type.mode==='half'){
    wrap.innerHTML = `<div class="field"><label>Date</label><input id="leaveFrom" type="date"></div>`;
  } else {
    wrap.innerHTML = `<div class="field"><label>From</label><input id="leaveFrom" type="date"></div>
      <div class="field"><label>To</label><input id="leaveTo" type="date"></div>`;
  }
  const warn = $('leaveWarning'); if(warn) warn.style.display='none';
}
function renderMyBalances(){
  const e = employees[session.id]; if(!e) return;
  const grid = $('myBalanceGrid'); if(!grid) return;
  if(e.empType==='hybrid'){
    grid.innerHTML = `<div class="note amber" style="grid-column:1/-1;margin:0;">
      <b>You're on the per-day scheme.</b> Pay follows the days you actually work — ₹${inr(e.dayRate||0)} a day — so there is no paid
      leave balance to draw down. You can still record a day off below so your manager and HR know not to expect you.</div>`;
    return;
  }
  grid.innerHTML = (leavePolicy.types||[]).map((type,i)=>{
    const bal = computeLeaveBalance(e, type);
    return `<div class="bal ${bal.balance<0?'over':''} rise" style="--d:${(i*0.03).toFixed(2)}s">
      <div class="nm">${esc(type.name)}</div>
      <div class="big">${bal.balance}</div>
      <div class="sub">of ${bal.quota} ${bal.unit} · used ${bal.used}</div>
      <div class="tagline">${type.period==='year'?'Resets yearly':'Resets monthly'}${type.paid?'':' · unpaid'}</div>
    </div>`;
  }).join('');
}
function submitLeave(){
  const e = employees[session.id]; if(!e) return;
  const typeName = $('leaveType').value;
  const type = (leavePolicy.types||[]).find(t=>t.name===typeName);
  if(!type){ toast('Pick a leave type.', 'err'); return; }
  const fromEl = $('leaveFrom'), toEl = $('leaveTo'), hoursEl = $('leaveHours');
  const from = fromEl ? fromEl.value : '';
  const to = type.mode==='range' ? (toEl ? toEl.value : '') : from;
  const hours = hoursEl ? parseFloat(hoursEl.value)||0 : null;
  const reason = $('leaveReason').value.trim();
  if(!from || (type.mode==='range' && !to)){ toast('Pick the date(s) for this leave.', 'err'); return; }
  if(type.mode==='range' && to < from){ toast('The end date is before the start date.', 'err'); return; }
  if(type.mode==='hours' && (!hours || hours<=0)){ toast('Enter the number of hours.', 'err'); return; }
  const qty = requestQty(type, from, to, hours);
  const before = computeLeaveBalance(e, type, from).balance;
  e.leaveRequests.push({ type:typeName, from, to, hours, qty, reason, status:'Pending', submittedOn: todayISO() });
  persistEmployees();
  if(fromEl) fromEl.value=''; if(toEl) toEl.value=''; if(hoursEl) hoursEl.value='1';
  $('leaveReason').value = '';
  renderMyLeave(); renderMyBalances();
  const warn = $('leaveWarning');
  if(before - qty < 0 && type.paid){
    warn.style.display='block';
    warn.innerHTML = `<b>Beyond your balance.</b> The excess will show as loss of pay once this is approved and applied to your payslip.`;
  } else { warn.style.display='none'; }
  toast('Leave request submitted.', 'ok');
}
function renderMyLeave(){
  const e = employees[session.id]; if(!e) return;
  const listEl = $('myLeaveList');
  const items = [...(e.leaveRequests||[])].reverse();
  if(!items.length){ listEl.innerHTML = `<div class="empty"><b>No requests yet</b>Anything you submit above will be listed here with its status.</div>`; return; }
  listEl.innerHTML = items.map(r=>`
    <div class="item">
      <div class="top"><span>${esc(r.type)}</span><span class="pill ${r.status}">${r.status}</span></div>
      <div class="meta">${r.hours ? dateLabel(r.from)+' · '+r.hours+' hour(s)' : dateLabel(r.from)+' → '+dateLabel(r.to)}${r.qty!=null?' · '+r.qty+(r.hours?' hrs':' day(s)'):''} · submitted ${r.submittedOn}</div>
      ${r.reason?`<div class="body">${esc(r.reason)}</div>`:''}
    </div>`).join('');
}

/* ---------------- support ---------------- */
function submitSupport(){
  const e = employees[session.id]; if(!e) return;
  const category = $('supportCategory').value;
  const subject = $('supportSubject').value.trim();
  const message = $('supportMessage').value.trim();
  if(!subject || !message){ toast('Add both a subject and a message.', 'err'); return; }
  e.supportTickets.push({ category, subject, message, status:'Open', submittedOn: todayISO() });
  persistEmployees();
  $('supportSubject').value=''; $('supportMessage').value='';
  renderMySupport();
  toast('Query submitted.', 'ok');
}
function renderMySupport(){
  const e = employees[session.id]; if(!e) return;
  const listEl = $('mySupportList');
  const items = [...(e.supportTickets||[])].reverse();
  if(!items.length){ listEl.innerHTML = `<div class="empty"><b>No tickets</b>Raise a query above and HR will pick it up.</div>`; return; }
  listEl.innerHTML = items.map(t=>`
    <div class="item">
      <div class="top"><span>${esc(t.subject)}</span><span class="pill ${t.status}">${t.status}</span></div>
      <div class="meta">${esc(t.category)} · submitted ${t.submittedOn}</div>
      <div class="body">${esc(t.message)}</div>
    </div>`).join('');
}

/* =====================================================================
   MANAGER VIEWS
   ===================================================================== */
function renderMgrTeam(){
  const area = $('mgrTeamArea');
  const team = teamOf(session.id);
  const month = thisMonth();
  const m = auth.managers[session.id] || {};
  if(!team.length){
    area.innerHTML = `<div class="panel"><h2>My team</h2>
      <div class="empty" style="margin-top:12px;"><b>No one assigned yet</b>Ask HR to add team members to your account under Managers &amp; Access.</div></div>`;
    return;
  }
  const filedThisMonth = team.reduce((s,e)=> s + approvedWeeks(e, month).length, 0);
  const pendingMine = allSubmissions(session.id).filter(p=>p.rec.status==='Pending').length;
  const rejected = allSubmissions(session.id).filter(p=>p.rec.status==='Rejected').length;
  const totalWeeks = team.length * weeksInMonth(month);
  const scores = team.map(e=> getMonthly(e, month)).filter(Boolean).map(s=>s.finalScore);
  const avg = scores.length ? scores.reduce((a,b)=>a+b,0)/scores.length : 0;

  area.innerHTML = `
    <div class="home-hero rise" style="padding:22px;">
      <div class="who-txt">
        <div class="hello">${greeting()}</div>
        <div class="nm">${esc((m.name||'Manager').split(' ')[0])}</div>
        <div class="sub">${team.length} team member(s)${m.dept?' · '+esc(m.dept):''} · reviewing ${monthLabel(month)}</div>
      </div>
      <div style="text-align:center;z-index:1;">
        <div style="font-size:40px;font-weight:800;letter-spacing:-.05em;line-height:1;" data-count="${avg.toFixed(1)}" data-dec="1">0</div>
        <div style="font-size:10px;font-weight:800;letter-spacing:.1em;text-transform:uppercase;color:rgba(255,255,255,.55);margin-top:6px;">team average</div>
      </div>
    </div>
    <div class="stat-grid">
      <div class="stat rise" style="--d:.06s"><div class="k">Weeks approved</div><div class="v">${filedThisMonth}<small> / ${totalWeeks}</small></div><div class="d">${monthLabel(month)}</div></div>
      <div class="stat rise" style="--d:.12s"><div class="k">Awaiting HR</div><div class="v">${pendingMine}</div><div class="d">${pendingMine?'Sent for approval':'Nothing pending'}</div></div>
      <div class="stat rise" style="--d:.18s"><div class="k">Sent back</div><div class="v">${rejected}</div><div class="d">${rejected?'Needs refiling':'All clear'}</div></div>
      <div class="stat rise" style="--d:.24s"><div class="k">Team size</div><div class="v">${team.length}</div><div class="d">${esc(m.dept||'Mixed departments')}</div></div>
    </div>
    <div class="panel rise" style="--d:.3s">
      <h2>This month's review status</h2>
      <p class="hint">One row per person. Fill the open weeks, then HR approves them into the monthly score.</p>
      <div class="table-wrap">
        <table class="data-table"><thead><tr>
          <th>Employee</th><th>Role</th><th>Weeks filed</th><th class="num">Month score</th><th>Band</th><th></th>
        </tr></thead><tbody>
        ${team.map(e=>{
          const wk = weeklyForMonth(e, month);
          const ap = wk.filter(w=>w.status==='Approved').length;
          const pd = wk.filter(w=>w.status==='Pending').length;
          const rj = wk.filter(w=>w.status==='Rejected').length;
          const mo = getMonthly(e, month);
          const bb = mo ? band(mo.finalScore) : null;
          return `<tr>
            <td><b>${esc(e.name)}</b><br><span style="color:var(--muted);font-size:11px;">${esc(e.id)}</span></td>
            <td>${esc(e.role||'—')}</td>
            <td>${ap}/${weeksInMonth(month)} approved${pd?' · '+pd+' pending':''}${rj?' · '+rj+' sent back':''}</td>
            <td class="num">${mo?`<b>${mo.finalScore.toFixed(1)}</b>`:'—'}</td>
            <td>${bb?`<span class="band-pill ${bb.cls}" style="margin:0;">${bb.label}</span>`:'<span class="pill soft">Pending</span>'}</td>
            <td><button class="btn ghost sm" onclick="openMgrWeekly('${jsStr(e.id)}')">Review</button></td>
          </tr>`;
        }).join('')}
        </tbody></table>
      </div>
    </div>`;
  activateViz(area);
}
function openMgrWeekly(empId){
  showMgrTab('weekly');
  $('mgrWkEmp').value = empId;
  renderWeeklyForm('mgr');
}
function renderMgrSubmissions(){
  const area = $('mgrSubmissionsArea');
  const subs = allSubmissions(session.id);
  const pending = subs.filter(s=>s.rec.status==='Pending');
  const rejected = subs.filter(s=>s.rec.status==='Rejected');
  const approved = subs.filter(s=>s.rec.status==='Approved');
  const row = (p, showNote) => {
    const r = p.rec;
    const title = p.kind==='weekly'
      ? `${esc(p.empName)} · Week ${r.week} of ${monthLabel(r.month)}`
      : `${esc(p.empName)} · Attendance for ${monthLabel(r.month)}`;
    const detail = p.kind==='weekly'
      ? `Score ${r.finalScore.toFixed(1)}/100 · KPI ${(r.kpiPct*100).toFixed(1)}% · behaviour ${(r.behaviourPct*100).toFixed(0)}%`
      : `${r.daysWorked} of ${r.totalDays} days · ${r.otHours||0} OT hrs · ${r.late||0} late · ${r.absent||0} absent`;
    const fix = p.kind==='weekly'
      ? `<button class="btn ghost sm" onclick="openMgrWeeklyAt('${jsStr(p.empId)}','${r.month}',${r.week})">Open week</button>`
      : `<button class="btn ghost sm" onclick="openMgrAttendanceAt('${jsStr(p.empId)}','${r.month}')">Open attendance</button>`;
    return `<div class="item">
      <div class="top"><span>${title}</span><span class="pill ${r.status}">${r.status}</span></div>
      <div class="meta">Filed ${r.submittedOn}${r.reviewedOn?' · reviewed '+r.reviewedOn:''}</div>
      <div class="body">${detail}</div>
      ${showNote && r.reviewNote ? `<div class="body" style="margin-top:7px;color:var(--red);"><b>HR asked for:</b> ${esc(r.reviewNote)}</div>` : ''}
      <div class="row-actions">${fix}</div>
    </div>`;
  };
  area.innerHTML = `
    ${rejected.length ? `<div class="panel">
      <h2>Sent back to you</h2>
      <p class="hint">Fix what HR flagged and resubmit. These are not counting toward anyone's score right now.</p>
      <div class="list">${rejected.map(p=>row(p,true)).join('')}</div>
    </div>` : ''}
    <div class="panel">
      <h2>Waiting on HR</h2>
      <p class="hint">Filed and queued for approval.</p>
      ${pending.length ? `<div class="list">${pending.map(p=>row(p,false)).join('')}</div>`
        : `<div class="empty"><b>Nothing pending</b>Everything you've filed has been reviewed.</div>`}
    </div>
    <div class="panel">
      <h2 class="eyebrow">Approved (last 15)</h2>
      ${approved.length ? `<div class="table-wrap">
        <table class="data-table"><thead><tr><th>Employee</th><th>Item</th><th class="num">Score</th><th>Approved</th></tr></thead><tbody>
        ${approved.slice(0,15).map(p=>`<tr>
          <td>${esc(p.empName)}</td>
          <td>${p.kind==='weekly'?'Week '+p.rec.week+' · '+monthShort(p.rec.month):'Attendance · '+monthShort(p.rec.month)}</td>
          <td class="num">${p.kind==='weekly'?p.rec.finalScore.toFixed(1):'—'}</td>
          <td>${p.rec.reviewedOn||p.rec.submittedOn}</td>
        </tr>`).join('')}
        </tbody></table></div>` : `<div class="empty">Nothing approved yet.</div>`}
    </div>`;
}
function openMgrWeeklyAt(empId, month, week){
  showMgrTab('weekly');
  $('mgrWkEmp').value = empId; $('mgrWkMonth').value = month;
  populateWeekSelect('mgr'); $('mgrWkWeek').value = week;
  renderWeeklyForm('mgr');
}
function openMgrAttendanceAt(empId, month){
  showMgrTab('attendance');
  $('mgrAtEmp').value = empId; $('mgrAtMonth').value = month;
  renderAttendanceForm('mgr');
}

/* =====================================================================
   INCENTIVES · REIMBURSEMENTS · NOTICES · COMPANY CALENDAR
   ===================================================================== */

/* ---------------- type lookups ---------------- */
function incentiveTypeById(id){ return (payExtras.incentiveTypes||[]).find(t=>t.id===id) || null; }
function reimbTypeById(id){ return (payExtras.reimbTypes||[]).find(t=>t.id===id) || null; }
function typeName(list, id){ const t = list.find(x=>x.id===id); return t ? t.name : '(retired type)'; }
function activeIncentiveTypes(){ return (payExtras.incentiveTypes||[]).filter(t=>t.active); }
function activeReimbTypes(){ return (payExtras.reimbTypes||[]).filter(t=>t.active); }
function eligibleIncentiveTypes(e){
  const active = activeIncentiveTypes();
  if(!e || !(e.incTypes||[]).length) return active;
  return active.filter(t=> e.incTypes.indexOf(t.id) >= 0);
}
function newId(prefix){ return prefix + Date.now().toString(36) + Math.floor(Math.random()*900+100); }

/* ---------------- incentive data ---------------- */
function incentivesFor(e, month){ return (e.incentives||[]).filter(x=> x.month===month); }
function isLiveIncentive(x){ return x.status==='Published' || x.status==='Paid'; }
function publishedIncentivesFor(e, month){ return incentivesFor(e, month).filter(isLiveIncentive); }
function incentiveTotal(e, month){ return publishedIncentivesFor(e, month).reduce((s,x)=> s + (x.amount||0), 0); }
function unpublishedTotal(e, month){
  return incentivesFor(e, month).filter(x=> x.status==='Draft' || x.status==='Pending').reduce((s,x)=> s + (x.amount||0), 0);
}
function pendingIncentives(){
  const out = [];
  Object.values(employees).forEach(e=>{
    (e.incentives||[]).forEach(x=>{ if(x.status==='Pending') out.push({ empId:e.id, empName:e.name, rec:x }); });
  });
  return out.sort((a,b)=> String(a.rec.addedOn).localeCompare(String(b.rec.addedOn)));
}
function incentiveStatusPill(x){
  const cls = x.status==='Published' ? 'Approved' : (x.status==='Paid' ? 'ink' : (x.status==='Rejected' ? 'Rejected' : (x.status==='Pending' ? 'Pending' : 'soft')));
  const label = x.status==='Published' ? 'On payslip' : x.status;
  return `<span class="pill ${cls}">${label}</span>`;
}
function incentiveSeries(e, count){
  const months = [];
  let m = thisMonth();
  for(let i=0;i<(count||6);i++){ months.unshift(m); m = prevMonth(m); }
  return months.map(mo=>({ label: monthShort(mo), value: incentiveTotal(e, mo), month: mo }));
}
function incentiveBreakdown(e, months){
  const map = {};
  (e.incentives||[]).forEach(x=>{
    if(!isLiveIncentive(x)) return;
    if(months && months.indexOf(x.month) < 0) return;
    map[x.typeId] = (map[x.typeId]||0) + (x.amount||0);
  });
  return Object.keys(map).map(id=>({ id, name: typeName(payExtras.incentiveTypes||[], id), total: map[id] }))
    .sort((a,b)=> b.total - a.total);
}

/* ---------------- reimbursement data ---------------- */
function claimsFor(e, status){ return (e.reimbursements||[]).filter(r=> !status || r.status===status); }
function claimsPaidIn(e, month){
  return (e.reimbursements||[]).filter(r=> (r.status==='Approved' || r.status==='Paid') && r.payMonth===month);
}
function claimTotalPaidIn(e, month){ return claimsPaidIn(e, month).reduce((s,r)=> s + (r.amount||0), 0); }
function claimedThisMonth(e, typeId, month){
  return (e.reimbursements||[])
    .filter(r=> r.typeId===typeId && r.status!=='Rejected' && (r.date||'').slice(0,7)===month)
    .reduce((s,r)=> s + (r.amount||0), 0);
}
function pendingClaims(){
  const out = [];
  Object.values(employees).forEach(e=>{
    (e.reimbursements||[]).forEach(r=>{ if(r.status==='Pending') out.push({ empId:e.id, empName:e.name, rec:r }); });
  });
  return out.sort((a,b)=> String(a.rec.submittedOn).localeCompare(String(b.rec.submittedOn)));
}

/* ---------------- bar chart ---------------- */
function barChartSvg(points, opts){
  opts = opts || {};
  if(!points.length) return '<div class="empty">Nothing to chart yet.</div>';
  const max = Math.max.apply(null, points.map(p=>p.value).concat([1]));
  const money = opts.money !== false;
  return `<div class="bars" style="height:${opts.height||170}px;">
    ${points.map((p,i)=>{
      const h = max ? Math.max(p.value>0 ? 4 : 0, (p.value/max)*100) : 0;
      return `<div class="bar-col">
        <div class="bar-val" style="color:${p.value?'var(--ink)':'var(--faint)'}">${p.value ? (money?'₹'+inr(p.value):p.value) : '—'}</div>
        <div class="bar-track"><div class="bar ${p.value?'red':'flat'}" data-bar="${h.toFixed(1)}" style="--d:${(i*0.05).toFixed(2)}s"></div></div>
        <div class="bar-lab">${esc(p.label)}</div>
      </div>`;
    }).join('')}
  </div>`;
}

/* ---------------- holidays & working days ---------------- */
function holidaysIn(month){ return (companyData.holidays||[]).filter(h=> (h.date||'').slice(0,7)===month); }
function isDeclaredHoliday(iso){
  return (companyData.holidays||[]).some(h=> h.date===iso && h.type==='Public holiday');
}
function upcomingHolidays(limit){
  const t = todayISO();
  return (companyData.holidays||[]).filter(h=> h.date >= t)
    .sort((a,b)=> a.date.localeCompare(b.date)).slice(0, limit||5);
}
function addHoliday(){
  const date = $('hol_date').value, name = $('hol_name').value.trim();
  if(!date || !name){ toast('Add both a date and an occasion.', 'err'); return; }
  companyData.holidays = companyData.holidays.filter(h=> h.date!==date);
  companyData.holidays.push({ date, name, type: $('hol_type').value });
  persistCompanyData();
  $('hol_name').value = '';
  toast(name + ' added to the calendar.', 'ok');
  renderHolidays();
}
function removeHoliday(date){
  companyData.holidays = companyData.holidays.filter(h=> h.date!==date);
  persistCompanyData(); renderHolidays();
  toast('Removed from the calendar.', '');
}
function renderHolidays(){
  const wrap = $('holidaysList'); if(!wrap) return;
  const yr = $('hol_year');
  if(yr && !yr.value) yr.value = new Date().getFullYear();
  const year = yr ? String(yr.value) : String(new Date().getFullYear());
  const list = (companyData.holidays||[]).filter(h=> (h.date||'').slice(0,4)===year)
    .sort((a,b)=> a.date.localeCompare(b.date));
  if(!list.length){ wrap.innerHTML = `<div class="empty"><b>Nothing declared for ${esc(year)}</b>Add the year's holidays so they're excluded from EOD expectations.</div>`; return; }
  wrap.innerHTML = `<div class="table-wrap"><table class="data-table"><thead><tr>
    <th>Date</th><th>Day</th><th>Occasion</th><th>Type</th><th></th></tr></thead><tbody>
    ${list.map(h=>`<tr>
      <td><b>${dateLabel(h.date)}</b></td>
      <td>${new Date(h.date+'T00:00:00').toLocaleDateString('en-GB',{weekday:'long'})}</td>
      <td>${esc(h.name)}</td>
      <td><span class="pill ${h.type==='Public holiday'?'ink':'soft'}">${esc(h.type)}</span></td>
      <td><button class="btn danger sm" onclick="removeHoliday('${h.date}')">Remove</button></td>
    </tr>`).join('')}
  </tbody></table></div>`;
}

/* ---------------- birthdays & anniversaries ---------------- */
function peopleDates(month){
  const mm = month.slice(5,7);
  const out = [];
  Object.values(employees).forEach(e=>{
    if(e.dob && e.dob.slice(5,7)===mm)
      out.push({ e, kind:'Birthday', day: parseInt(e.dob.slice(8,10),10), date: e.dob, years:null });
    if(e.doj && e.doj.slice(5,7)===mm){
      const years = parseInt(month.slice(0,4),10) - parseInt(e.doj.slice(0,4),10);
      if(years >= 1) out.push({ e, kind:'Work anniversary', day: parseInt(e.doj.slice(8,10),10), date: e.doj, years });
    }
  });
  return out.sort((a,b)=> a.day - b.day);
}
function peopleDatesHtml(month, compact){
  const list = peopleDates(month);
  if(!list.length) return `<div class="empty">${compact?'No birthdays or anniversaries this month.':'<b>Nothing this month</b>Add dates of birth to employee records to populate this.'}</div>`;
  const today = new Date().getDate(), isThisMonth = month===thisMonth();
  return `<div class="list">${list.map(x=>{
    const isToday = isThisMonth && x.day===today;
    return `<div class="item" style="${isToday?'border-color:var(--red);background:var(--red-soft);':''}">
      <div class="top">
        <span>${x.kind==='Birthday'?'🎂':'🎉'} ${esc(x.e.name)}${isToday?' — today':''}</span>
        <span class="pill ${x.kind==='Birthday'?'soft':'Approved'}">${x.kind}${x.years?' · '+x.years+' yr'+(x.years>1?'s':''):''}</span>
      </div>
      <div class="meta">${MON3[parseInt(month.slice(5,7),10)-1]} ${x.day} · ${esc(x.e.designation||'—')}${x.e.department?' · '+esc(x.e.department):''}</div>
    </div>`;
  }).join('')}</div>`;
}
function renderPeopleDates(){
  const el = $('peopleDatesArea'); if(!el) return;
  const m = $('peopleMonth');
  if(m && !m.value) m.value = thisMonth();
  el.innerHTML = peopleDatesHtml(m ? m.value : thisMonth(), false);
}

/* ---------------- notices ---------------- */
function noticeVisibleTo(n, e){
  if(n.audience==='all') return true;
  if(n.audience==='dept') return String(e.department||'').toLowerCase() === String(n.dept||'').toLowerCase();
  if(n.audience==='team') return teamOf(n.mid).some(x=> x.id===e.id);
  return false;
}
function noticesFor(e){
  const t = todayISO();
  const mine = (companyData.notices||[]).filter(n=> noticeVisibleTo(n, e));
  return {
    upcoming: mine.filter(n=> n.date > t).sort((a,b)=> a.date.localeCompare(b.date)),
    current: mine.filter(n=> n.date <= t && (!n.until || n.until >= t)).sort((a,b)=> b.date.localeCompare(a.date)),
    past: mine.filter(n=> n.until && n.until < t).sort((a,b)=> b.date.localeCompare(a.date))
  };
}
function noticeCard(n, canDelete){
  const t = todayISO();
  const when = n.date > t ? 'Coming up' : (n.until && n.until < t ? 'Archived' : 'Current');
  return `<div class="item" style="${n.priority==='Important'?'border-left:3px solid var(--red);':''}">
    <div class="top">
      <span>${esc(n.title)}</span>
      <span style="display:flex;gap:6px;">
        ${n.priority==='Important'?'<span class="pill Rejected">Important</span>':''}
        <span class="pill ${when==='Coming up'?'Pending':(when==='Current'?'Approved':'soft')}">${when}</span>
      </span>
    </div>
    <div class="meta">${dateLabel(n.date)}${n.until?' → '+dateLabel(n.until):''} · ${n.audience==='all'?'Everyone':(n.audience==='dept'?esc(n.dept)+' department':'Team of '+esc(submitterName(n.mid)))} · posted by ${esc(submitterName(n.postedBy))}</div>
    <div class="body">${esc(n.body).replace(/\n/g,'<br>')}</div>
    ${canDelete?`<div class="row-actions"><button class="btn danger sm" onclick="deleteNotice('${jsStr(n.nid)}')">Delete</button></div>`:''}
  </div>`;
}
function postNotice(ctx){
  const pre = ctx==='mgr' ? 'mnt_' : 'nt_';
  const title = $(pre+'title').value.trim(), body = $(pre+'body').value.trim();
  if(!title || !body){ toast('A notice needs a headline and a message.', 'err'); return; }
  const n = {
    nid: newId('n'), title, body,
    date: $(pre+'date').value || todayISO(),
    until: $(pre+'until').value || '',
    priority: $(pre+'priority').value,
    postedBy: session.id, postedOn: todayISO()
  };
  if(ctx==='mgr'){ n.audience = 'team'; n.mid = session.id; }
  else {
    n.audience = $('nt_audience').value;
    n.dept = $('nt_dept').value.trim();
    if(n.audience==='dept' && !n.dept){ toast('Name the department, or set the audience to everyone.', 'err'); return; }
  }
  companyData.notices.push(n);
  persistCompanyData();
  $(pre+'title').value=''; $(pre+'body').value=''; $(pre+'until').value='';
  toast('Notice posted.', 'ok');
  if(ctx==='mgr') renderMgrNotices(); else renderNoticesAdmin();
}
function deleteNotice(nid){
  if(!confirm('Delete this notice?')) return;
  companyData.notices = companyData.notices.filter(n=> n.nid!==nid);
  persistCompanyData();
  toast('Notice deleted.', '');
  if(session.role==='manager') renderMgrNotices(); else renderNoticesAdmin();
}
function renderNoticesAdmin(){
  const wrap = $('noticesAdminArea'); if(!wrap) return;
  if(!$('nt_date').value) $('nt_date').value = todayISO();
  const t = todayISO();
  const all = [...(companyData.notices||[])].sort((a,b)=> b.date.localeCompare(a.date));
  const up = all.filter(n=> n.date > t), now = all.filter(n=> n.date<=t && (!n.until||n.until>=t)), old = all.filter(n=> n.until && n.until < t);
  wrap.innerHTML = `
    <div class="panel">
      <h2>Coming up</h2>
      ${up.length?`<div class="list">${up.map(n=>noticeCard(n,true)).join('')}</div>`:'<div class="empty">Nothing scheduled ahead.</div>'}
    </div>
    <div class="panel">
      <h2>On the board now</h2>
      ${now.length?`<div class="list">${now.map(n=>noticeCard(n,true)).join('')}</div>`:'<div class="empty">No live notices.</div>'}
    </div>
    <div class="panel">
      <h2 class="eyebrow">Archive</h2>
      ${old.length?`<div class="list">${old.map(n=>noticeCard(n,true)).join('')}</div>`:'<div class="empty">Nothing archived yet.</div>'}
    </div>`;
}
function renderMgrNotices(){
  const wrap = $('mgrNoticesArea'); if(!wrap) return;
  const team = teamOf(session.id);
  const mine = (companyData.notices||[]).filter(n=> n.postedBy===session.id).sort((a,b)=> b.date.localeCompare(a.date));
  wrap.innerHTML = `
    <div class="panel rise">
      <h2>Send a notice to your team</h2>
      <p class="hint">Goes to the home page of all ${team.length} team member(s). Date it ahead and it shows under "coming up" until then.</p>
      <div class="form-grid">
        <div class="field span2"><label>Headline</label><input id="mnt_title" placeholder="e.g. Shift change from Monday"></div>
        <div class="field"><label>Date</label><input id="mnt_date" type="date" value="${todayISO()}"></div>
        <div class="field"><label>Show until</label><input id="mnt_until" type="date"></div>
        <div class="field"><label>Priority</label><select id="mnt_priority"><option>Normal</option><option>Important</option></select></div>
        <div class="field span2"><label>Message</label><textarea id="mnt_body"></textarea></div>
      </div>
      <div class="actions"><button class="btn primary" onclick="postNotice('mgr')">Post to team</button></div>
    </div>
    <div class="panel rise" style="--d:.08s">
      <h2>Notices you've posted</h2>
      ${mine.length?`<div class="list">${mine.map(n=>noticeCard(n,true)).join('')}</div>`:'<div class="empty"><b>Nothing posted yet</b>Use this for shift changes, site instructions and reminders.</div>'}
    </div>`;
}

/* ---------------- admin: incentives ---------------- */
let currentExtrasSection = 'grant';
function showExtrasSection(sub){
  currentExtrasSection = sub;
  document.querySelectorAll('#admin-extras > .view').forEach(v=>v.classList.remove('active'));
  const el = $('extras-'+sub); if(el) el.classList.add('active');
  document.querySelectorAll('#extrasSubnav button').forEach(b=> b.classList.toggle('active', b.getAttribute('data-sub')===sub));
  if(sub==='grant'){ if(!$('inc_month').value) $('inc_month').value = thisMonth(); renderIncentiveForm(); }
  if(sub==='pending') renderPendingIncentives();
  if(sub==='claims') renderClaimsAdmin();
  if(sub==='types') renderTypesAdmin();
}
let currentCompanySection = 'notices';
function showCompanySection(sub){
  currentCompanySection = sub;
  document.querySelectorAll('#admin-company > .view').forEach(v=>v.classList.remove('active'));
  const el = $('company-'+sub); if(el) el.classList.add('active');
  document.querySelectorAll('#companySubnav button').forEach(b=> b.classList.toggle('active', b.getAttribute('data-sub')===sub));
  if(sub==='notices') renderNoticesAdmin();
  if(sub==='calendar') renderHolidays();
  if(sub==='people') renderPeopleDates();
}
function renderIncentiveForm(){
  const sel = $('inc_type'), e = employees[$('inc_emp').value];
  if(!e){
    sel.innerHTML = '<option value="">— Select an employee first —</option>';
    $('incentiveFormArea').innerHTML = `<div class="empty" style="margin-top:16px;"><b>Pick someone</b>You'll see what they've already been awarded this month.</div>`;
    $('incentiveHistory').innerHTML = '';
    return;
  }
  if(!e.incEnabled){
    sel.innerHTML = '<option value="">— Incentives disabled for this employee —</option>';
    $('incentiveFormArea').innerHTML = `<div class="note red" style="margin-top:16px;"><b>Incentives are switched off for ${esc(e.name)}.</b> Turn them on under Add / Edit Employee to award anything.</div>`;
    $('incentiveHistory').innerHTML = '';
    return;
  }
  const types = eligibleIncentiveTypes(e);
  sel.innerHTML = types.length ? types.map(t=>`<option value="${escAttr(t.id)}">${esc(t.name)}</option>`).join('')
    : '<option value="">— No active types this person is eligible for —</option>';
  onIncentiveTypeChange();
  const month = $('inc_month').value;
  const rows = incentivesFor(e, month);
  $('incentiveFormArea').innerHTML = rows.length ? `
    <div class="divider"></div>
    <div class="eyebrow" style="margin-bottom:10px;">Already recorded for ${monthLabel(month)}</div>
    <div class="list">${rows.map(x=>`
      <div class="item">
        <div class="top"><span>${esc(typeName(payExtras.incentiveTypes||[], x.typeId))}</span>
          <span style="display:flex;gap:8px;align-items:center;"><span>₹${inr(x.amount)}</span>${incentiveStatusPill(x)}</span></div>
        <div class="meta">Recorded ${x.addedOn} by ${esc(submitterName(x.addedBy))}${x.publishedOn?' · published '+x.publishedOn:''}</div>
        ${x.note?`<div class="body">${esc(x.note)}</div>`:''}
        <div class="row-actions">
          ${isLiveIncentive(x)
            ? (x.status==='Paid' ? '' : `<button class="btn ghost sm" onclick="unpublishIncentive('${jsStr(e.id)}','${jsStr(x.iid)}')">Pull off payslip</button>`)
            : `<button class="btn primary sm" onclick="publishIncentive('${jsStr(e.id)}','${jsStr(x.iid)}')">Publish to payslip</button>`}
          <button class="btn danger sm" onclick="deleteIncentive('${jsStr(e.id)}','${jsStr(x.iid)}')">Remove</button>
        </div>
      </div>`).join('')}</div>
    <div class="summary-grid" style="margin-top:14px;">
      <div class="cell"><div class="k">Entries</div><div class="v">${rows.length}</div></div>
      <div class="cell"><div class="k">Not yet published</div><div class="v">₹${inr(unpublishedTotal(e, month))}</div></div>
      <div class="cell"><div class="k">Goes to variable pay</div><div class="v">₹${inr(incentiveTotal(e, month))}</div></div>
    </div>` : `<div class="empty" style="margin-top:16px;">Nothing awarded to ${esc(e.name)} for ${monthLabel(month)} yet.</div>`;
  renderIncentiveHistory(e);
}
function onIncentiveTypeChange(){
  const t = incentiveTypeById($('inc_type').value);
  if(t && t.defaultAmount && !$('inc_amount').value) $('inc_amount').value = t.defaultAmount;
}
function grantIncentive(mode){
  const isMgr = session.role==='manager';
  if(isMgr) return grantIncentiveMgr();
  const e = employees[$('inc_emp').value];
  if(!e){ toast('Pick an employee.', 'err'); return; }
  if(!e.incEnabled){ toast('Incentives are disabled for this employee.', 'err'); return; }
  const typeId = $('inc_type').value;
  if(!typeId){ toast('Pick an incentive type.', 'err'); return; }
  const amount = parseFloat($('inc_amount').value)||0;
  if(amount <= 0){ toast('Enter an amount above zero.', 'err'); return; }
  const month = $('inc_month').value;
  if(!month){ toast('Set the month this incentive belongs to.', 'err'); return; }
  const publish = mode !== 'draft';
  e.incentives.push({
    iid: newId('i'), month, typeId, amount,
    note: $('inc_note').value.trim(),
    addedBy: session.id, addedOn: todayISO(),
    status: publish ? 'Published' : 'Draft',
    publishedBy: publish ? session.id : '', publishedOn: publish ? todayISO() : ''
  });
  persistEmployees();
  $('inc_amount').value=''; $('inc_note').value='';
  toast(publish
    ? '₹' + inr(amount) + ' published to ' + e.name + "'s " + monthLabel(month) + ' variable pay.'
    : 'Draft saved — it pays nothing until you publish it.', publish?'ok':'');
  renderIncentiveForm(); updateBadges();
}
function publishIncentive(empId, iid){
  const e = employees[empId];
  const x = (e.incentives||[]).find(i=> i.iid===iid); if(!x) return;
  x.status = 'Published'; x.publishedBy = session.id; x.publishedOn = todayISO();
  persistEmployees();
  toast('₹' + inr(x.amount) + ' added to ' + monthLabel(x.month) + ' variable pay.', 'ok');
  if(session.role==='manager') renderMgrIncentives(); else { renderIncentiveForm(); renderPendingIncentives(); }
  updateBadges();
}
function unpublishIncentive(empId, iid){
  const e = employees[empId];
  const x = (e.incentives||[]).find(i=> i.iid===iid); if(!x) return;
  if(x.status==='Paid'){ toast('This one is already on a published payslip — remove it there first.', 'err'); return; }
  x.status = 'Draft'; x.publishedBy = ''; x.publishedOn = '';
  persistEmployees();
  toast('Pulled back off the payslip.', '');
  renderIncentiveForm(); updateBadges();
}
function rejectIncentive(empId, iid){
  const e = employees[empId];
  const x = (e.incentives||[]).find(i=> i.iid===iid); if(!x) return;
  const note = prompt('Why is this not being approved?', '');
  if(note===null) return;
  x.status = 'Rejected'; x.reviewNote = note; x.publishedBy = session.id; x.publishedOn = todayISO();
  persistEmployees();
  toast('Sent back to ' + submitterName(x.addedBy) + '.', '');
  renderPendingIncentives(); renderIncentiveForm(); updateBadges();
}
function grantIncentiveMgr(){
  const e = employees[$('minc_emp').value];
  if(!e){ toast('Pick a team member.', 'err'); return; }
  if(!e.incEnabled){ toast('Incentives are switched off for this employee.', 'err'); return; }
  const typeId = $('minc_type').value;
  const amount = parseFloat($('minc_amount').value)||0;
  const month = $('minc_month').value;
  if(!typeId){ toast('Pick an incentive type.', 'err'); return; }
  if(amount <= 0){ toast('Enter an amount above zero.', 'err'); return; }
  if(!month){ toast('Set the month.', 'err'); return; }
  e.incentives.push({
    iid: newId('i'), month, typeId, amount,
    note: $('minc_note').value.trim(),
    addedBy: session.id, addedOn: todayISO(),
    status: 'Pending', publishedBy:'', publishedOn:'', reviewNote:''
  });
  persistEmployees();
  $('minc_amount').value=''; $('minc_note').value='';
  toast('Proposed ₹' + inr(amount) + ' for ' + e.name + ' — HR will publish it.', 'ok');
  renderMgrIncentives(); updateBadges();
}
function renderPendingIncentives(){
  const area = $('pendingIncentivesArea'); if(!area) return;
  const list = pendingIncentives();
  area.innerHTML = list.length ? `<div class="list">${list.map(p=>`
    <div class="item">
      <div class="top"><span>${esc(p.empName)} · ${esc(typeName(payExtras.incentiveTypes||[], p.rec.typeId))}</span>
        <span style="display:flex;gap:8px;align-items:center;"><span>₹${inr(p.rec.amount)}</span>${incentiveStatusPill(p.rec)}</span></div>
      <div class="meta">For ${monthLabel(p.rec.month)} · proposed by ${esc(submitterName(p.rec.addedBy))} on ${p.rec.addedOn}</div>
      ${p.rec.note?`<div class="body">${esc(p.rec.note)}</div>`:''}
      <div class="row-actions">
        <button class="btn primary sm" onclick="publishIncentive('${jsStr(p.empId)}','${jsStr(p.rec.iid)}')">Publish to payslip</button>
        <button class="btn danger sm" onclick="rejectIncentive('${jsStr(p.empId)}','${jsStr(p.rec.iid)}')">Reject</button>
      </div>
    </div>`).join('')}</div>`
    : `<div class="empty"><b>Nothing proposed</b>Incentives your managers put forward land here for you to publish.</div>`;
}
function renderMgrIncentives(){
  const area = $('mgrIncentivesArea'); if(!area) return;
  const team = teamOf(session.id).filter(e=> e.incEnabled);
  const mine = [];
  teamOf(session.id).forEach(e=> (e.incentives||[]).forEach(x=>{ if(x.addedBy===session.id) mine.push({e, x}); }));
  mine.sort((a,b)=> String(b.x.addedOn).localeCompare(String(a.x.addedOn)));
  const types = activeIncentiveTypes();
  area.innerHTML = `
    <div class="panel rise">
      <h2>Propose an incentive</h2>
      <p class="hint">HR reviews it and publishes it to the payslip. Published incentives are paid as part of variable pay for that month.</p>
      ${team.length && types.length ? `
      <div class="form-grid">
        <div class="field"><label>Team member</label><select id="minc_emp">
          ${team.map(e=>`<option value="${escAttr(e.id)}">${esc(e.name)} (${esc(e.id)})</option>`).join('')}</select></div>
        <div class="field"><label>Month</label><input id="minc_month" type="month" value="${thisMonth()}"></div>
        <div class="field"><label>Type</label><select id="minc_type">
          ${types.map(t=>`<option value="${escAttr(t.id)}">${esc(t.name)}</option>`).join('')}</select></div>
        <div class="field"><label>Amount (₹)</label><input id="minc_amount" type="number" min="0"></div>
        <div class="field span2"><label>Why (HR will read this)</label><input id="minc_note" placeholder="e.g. Covered two shifts during the Onam rush"></div>
      </div>
      <div class="actions"><button class="btn primary" onclick="grantIncentiveMgr()">Send to HR</button></div>`
      : `<div class="empty"><b>Nothing to propose against</b>${team.length?'No active incentive types.':'No team members with incentives enabled.'}</div>`}
    </div>
    <div class="panel rise" style="--d:.08s">
      <h2>What I've proposed</h2>
      ${mine.length ? `<div class="list">${mine.map(m=>`
        <div class="item">
          <div class="top"><span>${esc(m.e.name)} · ${esc(typeName(payExtras.incentiveTypes||[], m.x.typeId))}</span>
            <span style="display:flex;gap:8px;align-items:center;"><span>₹${inr(m.x.amount)}</span>${incentiveStatusPill(m.x)}</span></div>
          <div class="meta">${monthLabel(m.x.month)} · sent ${m.x.addedOn}${m.x.publishedOn?' · decided '+m.x.publishedOn:''}</div>
          ${m.x.note?`<div class="body">${esc(m.x.note)}</div>`:''}
          ${m.x.status==='Rejected'&&m.x.reviewNote?`<div class="body" style="color:var(--red);margin-top:6px;">HR: ${esc(m.x.reviewNote)}</div>`:''}
        </div>`).join('')}</div>`
        : `<div class="empty"><b>Nothing yet</b>Use this to recognise good work without waiting for the monthly review.</div>`}
    </div>`;
}
function deleteIncentive(empId, iid){
  if(!confirm('Remove this incentive? Any payslip already published keeps its own copy.')) return;
  const e = employees[empId];
  e.incentives = (e.incentives||[]).filter(x=> x.iid!==iid);
  persistEmployees();
  toast('Incentive removed.', '');
  renderIncentiveForm();
}
function renderIncentiveHistory(e){
  const wrap = $('incentiveHistory'); if(!wrap) return;
  const series = incentiveSeries(e, 6);
  const bd = incentiveBreakdown(e, series.map(s=>s.month));
  const all = [...(e.incentives||[])].sort((a,b)=> b.month.localeCompare(a.month));
  wrap.innerHTML = `
    <div class="panel">
      <h2>${esc(e.name)} — incentives over six months</h2>
      <p class="hint">Total awarded per month, whatever the type.</p>
      ${barChartSvg(series)}
      ${bd.length?`<div class="divider"></div>
        <div class="eyebrow" style="margin-bottom:10px;">By type</div>
        <div class="kra-bars">${bd.map(b=>{
          const max = bd[0].total || 1;
          return `<div class="metric">
            <div class="top"><div class="lb">${esc(b.name)}</div><div class="vl">₹${inr(b.total)}</div></div>
            <div class="track"><div class="fill red" data-fill="${((b.total/max)*100).toFixed(1)}"></div></div>
          </div>`;
        }).join('')}</div>`:''}
      ${all.length?`<div class="table-wrap" style="margin-top:16px;">
        <table class="data-table"><thead><tr><th>Month</th><th>Type</th><th class="num">Amount</th><th>Note</th><th>Recorded</th></tr></thead><tbody>
        ${all.map(x=>`<tr><td>${monthLabel(x.month)}</td><td>${esc(typeName(payExtras.incentiveTypes||[], x.typeId))}</td>
          <td class="num">₹${inr(x.amount)}</td><td style="white-space:normal;">${esc(x.note||'—')}</td><td>${x.addedOn}</td></tr>`).join('')}
        </tbody></table></div>`:''}
    </div>`;
  activateViz(wrap);
}

/* ---------------- admin: claims ---------------- */
function renderClaimsAdmin(){
  const area = $('claimsAdminArea'); if(!area) return;
  const pend = pendingClaims();
  const all = [];
  Object.values(employees).forEach(e=> (e.reimbursements||[]).forEach(r=> all.push({empId:e.id, empName:e.name, rec:r})));
  const decided = all.filter(x=> x.rec.status!=='Pending').sort((a,b)=> String(b.rec.submittedOn).localeCompare(String(a.rec.submittedOn))).slice(0,15);
  area.innerHTML = `
    ${pend.length ? `<div class="list">${pend.map(p=>{
      const r = p.rec, cap = reimbTypeById(r.typeId);
      const e = employees[p.empId];
      const used = claimedThisMonth(e, r.typeId, (r.date||'').slice(0,7));
      const over = cap && cap.capPerMonth > 0 && used > cap.capPerMonth;
      return `<div class="item">
        <div class="top"><span>${esc(p.empName)} · ${esc(typeName(payExtras.reimbTypes||[], r.typeId))}</span><span>₹${inr(r.amount)}</span></div>
        <div class="meta">Spent ${dateLabel(r.date)} · filed ${r.submittedOn} by ${esc(r.submittedBy==='self'?p.empName:submitterName(r.submittedBy))}</div>
        ${r.note?`<div class="body">${esc(r.note)}</div>`:''}
        ${over?`<div class="body" style="color:var(--red);margin-top:6px;"><b>Over the monthly cap</b> — ₹${inr(used)} claimed against a ₹${inr(cap.capPerMonth)} limit.</div>`:''}
        <div class="row-actions">
          <button class="btn primary sm" onclick="approveClaim('${jsStr(p.empId)}','${jsStr(r.rid)}')">Approve</button>
          <button class="btn danger sm" onclick="rejectClaim('${jsStr(p.empId)}','${jsStr(r.rid)}')">Reject</button>
        </div>
      </div>`;
    }).join('')}</div>` : `<div class="empty"><b>No claims waiting</b>Approved claims appear on the payslip for the month you set.</div>`}
    ${decided.length?`<div class="divider"></div>
      <div class="eyebrow" style="margin-bottom:10px;">Recently decided</div>
      <div class="table-wrap"><table class="data-table"><thead><tr>
        <th>Employee</th><th>Category</th><th class="num">Amount</th><th>Status</th><th>Pay month</th><th>Filed</th><th></th>
      </tr></thead><tbody>
      ${decided.map(x=>`<tr>
        <td>${esc(x.empName)}</td>
        <td>${esc(typeName(payExtras.reimbTypes||[], x.rec.typeId))}</td>
        <td class="num">₹${inr(x.rec.amount)}</td>
        <td><span class="pill ${x.rec.status==='Rejected'?'Rejected':'Approved'}">${x.rec.status}</span></td>
        <td>${x.rec.payMonth?monthShort(x.rec.payMonth):'—'}</td>
        <td>${x.rec.submittedOn}</td>
        <td>${x.rec.status==='Approved'?`<button class="btn ghost sm" onclick="changeClaimMonth('${jsStr(x.empId)}','${jsStr(x.rec.rid)}')">Change month</button>`:''}</td>
      </tr>`).join('')}
      </tbody></table></div>`:''}`;
}
function approveClaim(empId, rid){
  const e = employees[empId];
  const r = (e.reimbursements||[]).find(x=> x.rid===rid); if(!r) return;
  const month = prompt('Which month should this be paid in? (YYYY-MM)', thisMonth());
  if(month===null) return;
  if(!/^\d{4}-\d{2}$/.test(month)){ toast('Use the format YYYY-MM.', 'err'); return; }
  r.status = 'Approved'; r.payMonth = month;
  r.reviewedBy = session.id; r.reviewedOn = todayISO(); r.reviewNote = '';
  persistEmployees();
  toast('Approved — ₹' + inr(r.amount) + ' will appear on the ' + monthLabel(month) + ' payslip.', 'ok');
  renderClaimsAdmin(); updateBadges();
}
function rejectClaim(empId, rid){
  const e = employees[empId];
  const r = (e.reimbursements||[]).find(x=> x.rid===rid); if(!r) return;
  const note = prompt('Why is this being rejected?', '');
  if(note===null) return;
  r.status = 'Rejected'; r.reviewNote = note;
  r.reviewedBy = session.id; r.reviewedOn = todayISO();
  persistEmployees();
  toast('Claim rejected.', '');
  renderClaimsAdmin(); updateBadges();
}
function changeClaimMonth(empId, rid){
  const e = employees[empId];
  const r = (e.reimbursements||[]).find(x=> x.rid===rid); if(!r) return;
  const month = prompt('Pay this claim in which month? (YYYY-MM)', r.payMonth || thisMonth());
  if(month===null) return;
  if(!/^\d{4}-\d{2}$/.test(month)){ toast('Use the format YYYY-MM.', 'err'); return; }
  r.payMonth = month;
  persistEmployees(); renderClaimsAdmin();
  toast('Moved to ' + monthLabel(month) + '.', 'ok');
}

/* ---------------- admin: types & rules ---------------- */
function renderTypesAdmin(){
  const iWrap = $('incentiveTypesList');
  iWrap.innerHTML = (payExtras.incentiveTypes||[]).map((t,i)=>`
    <div class="leave-row" style="grid-template-columns:1.6fr .8fr 1.4fr .9fr 30px;">
      <input value="${escAttr(t.name)}" oninput="updateIncentiveType(${i},'name',this.value)">
      <input type="number" value="${t.defaultAmount||0}" placeholder="Default ₹" oninput="updateIncentiveType(${i},'defaultAmount',this.value)">
      <select onchange="updateIncentiveType(${i},'esiWages',this.value)" title="ESI treatment">
        <option value="yes" ${t.esiWages!==false?'selected':''}>Paid monthly — ESI wages</option>
        <option value="no" ${t.esiWages===false?'selected':''}>Paid over 2-monthly — outside ESI</option>
      </select>
      <select onchange="updateIncentiveType(${i},'active',this.value)">
        <option value="yes" ${t.active?'selected':''}>Active</option>
        <option value="no" ${!t.active?'selected':''}>Retired</option>
      </select>
      <button class="btn-x" onclick="removeIncentiveType(${i})">✕</button>
    </div>`).join('') || `<div class="empty"><b>No incentive types</b>Add the first one above.</div>`;

  const rWrap = $('reimbTypesList');
  rWrap.innerHTML = (payExtras.reimbTypes||[]).map((t,i)=>`
    <div class="leave-row" style="grid-template-columns:1.8fr 1fr 1fr 30px;">
      <input value="${escAttr(t.name)}" oninput="updateReimbType(${i},'name',this.value)">
      <input type="number" value="${t.capPerMonth||0}" placeholder="Monthly cap ₹" oninput="updateReimbType(${i},'capPerMonth',this.value)">
      <select onchange="updateReimbType(${i},'active',this.value)">
        <option value="yes" ${t.active?'selected':''}>Active</option>
        <option value="no" ${!t.active?'selected':''}>Retired</option>
      </select>
      <button class="btn-x" onclick="removeReimbType(${i})">✕</button>
    </div>`).join('') || `<div class="empty"><b>No categories</b>Add what people are allowed to claim.</div>`;
}
function addIncentiveType(){
  payExtras.incentiveTypes.push({ id:newId('inc_'), name:'New incentive', defaultAmount:0, active:true, esiWages:true });
  persistPayExtras(); renderTypesAdmin();
}
function removeIncentiveType(i){
  if(!confirm('Remove this type? Past awards keep their record.')) return;
  payExtras.incentiveTypes.splice(i,1); persistPayExtras(); renderTypesAdmin();
}
function updateIncentiveType(i, field, value){
  const t = payExtras.incentiveTypes[i];
  if(field==='name') t.name = value;
  if(field==='defaultAmount') t.defaultAmount = parseFloat(value)||0;
  if(field==='active') t.active = (value==='yes');
  if(field==='esiWages') t.esiWages = (value==='yes');
  persistPayExtras();
}
function addReimbType(){
  payExtras.reimbTypes.push({ id:newId('rb_'), name:'New category', capPerMonth:0, active:true });
  persistPayExtras(); renderTypesAdmin();
}
function removeReimbType(i){
  if(!confirm('Remove this category? Past claims keep their record.')) return;
  payExtras.reimbTypes.splice(i,1); persistPayExtras(); renderTypesAdmin();
}
function updateReimbType(i, field, value){
  const t = payExtras.reimbTypes[i];
  if(field==='name') t.name = value;
  if(field==='capPerMonth') t.capPerMonth = parseFloat(value)||0;
  if(field==='active') t.active = (value==='yes');
  persistPayExtras();
}

/* ---------------- employee: incentives & claims ---------------- */
function renderMyClaims(){
  const e = employees[session.id]; if(!e) return;
  const area = $('empClaimsArea');
  const series = incentiveSeries(e, 6);
  const month = thisMonth();
  const types = activeReimbTypes();
  const claims = [...(e.reimbursements||[])].sort((a,b)=> String(b.submittedOn).localeCompare(String(a.submittedOn)));
  const bd = incentiveBreakdown(e, series.map(s=>s.month));

  area.innerHTML = `
    ${e.incEnabled ? `
    <div class="panel rise">
      <div class="head-row">
        <div><h2>My incentives</h2><p class="hint">Once HR publishes an award it becomes part of your variable pay for that month.</p></div>
        <div style="text-align:right;">
          <div class="eyebrow">This month</div>
          <div style="font-size:24px;font-weight:800;letter-spacing:-.04em;">₹${inr(incentiveTotal(e, month))}</div>
        </div>
      </div>
      ${barChartSvg(series)}
      ${bd.length?`<div class="divider"></div>
      <div class="eyebrow" style="margin-bottom:10px;">Where it came from</div>
      <div class="kra-bars">${bd.map(b=>{
        const max = bd[0].total||1;
        return `<div class="metric">
          <div class="top"><div class="lb">${esc(b.name)}</div><div class="vl">₹${inr(b.total)}</div></div>
          <div class="track"><div class="fill red" data-fill="${((b.total/max)*100).toFixed(1)}"></div></div>
        </div>`;
      }).join('')}</div>`:'<div class="empty" style="margin-top:14px;">No incentives recorded in the last six months.</div>'}
      ${(e.incentives||[]).filter(isLiveIncentive).length?`<div class="table-wrap" style="margin-top:16px;">
        <table class="data-table"><thead><tr><th>Month</th><th>Type</th><th class="num">Amount</th><th>Note</th></tr></thead><tbody>
        ${[...(e.incentives||[])].filter(isLiveIncentive).sort((a,b)=>b.month.localeCompare(a.month)).map(x=>`<tr>
          <td>${monthLabel(x.month)}</td><td>${esc(typeName(payExtras.incentiveTypes||[], x.typeId))}</td>
          <td class="num">₹${inr(x.amount)}</td><td style="white-space:normal;">${esc(x.note||'—')}</td></tr>`).join('')}
        </tbody></table></div>`:''}
    </div>` : ''}

    ${e.reimbEnabled ? `
    <div class="panel rise" style="--d:.08s">
      <h2>Claim a reimbursement</h2>
      <p class="hint">HR approves the claim and picks which month it's paid in. It appears on that payslip as a non-taxable line.</p>
      ${types.length ? `
      <div class="form-grid">
        <div class="field"><label>Category</label><select id="rb_type" onchange="onClaimTypeChange()">
          ${types.map(t=>`<option value="${escAttr(t.id)}">${esc(t.name)}${t.capPerMonth?' · cap ₹'+inr(t.capPerMonth):''}</option>`).join('')}
        </select></div>
        <div class="field"><label>Date of expense</label><input id="rb_date" type="date" value="${todayISO()}" onchange="onClaimTypeChange()"></div>
        <div class="field"><label>Amount (₹)</label><input id="rb_amount" type="number" min="0" step="1"></div>
        <div class="field span2"><label>What was it for</label><input id="rb_note" placeholder="e.g. Auto fare to customer site, job #4412"></div>
      </div>
      <div id="claimCapNote"></div>
      <div class="actions"><button class="btn primary" onclick="submitClaim()">Submit claim</button></div>`
      : `<div class="empty">No claim categories are active. Ask HR to set them up.</div>`}
    </div>

    <div class="panel rise" style="--d:.16s">
      <h2>My claims</h2>
      ${claims.length ? `<div class="list">${claims.map(r=>`
        <div class="item">
          <div class="top"><span>${esc(typeName(payExtras.reimbTypes||[], r.typeId))}</span>
            <span style="display:flex;gap:8px;align-items:center;"><span>₹${inr(r.amount)}</span><span class="pill ${r.status==='Paid'?'Approved':r.status}">${r.status}</span></span></div>
          <div class="meta">Spent ${dateLabel(r.date)} · filed ${r.submittedOn}${r.payMonth?' · paid with '+monthLabel(r.payMonth):''}</div>
          ${r.note?`<div class="body">${esc(r.note)}</div>`:''}
          ${r.status==='Rejected'&&r.reviewNote?`<div class="body" style="color:var(--red);margin-top:6px;">HR: ${esc(r.reviewNote)}</div>`:''}
        </div>`).join('')}</div>`
        : `<div class="empty"><b>No claims yet</b>Anything you submit shows here with its status.</div>`}
    </div>` : ''}

    ${!e.incEnabled && !e.reimbEnabled ? `<div class="panel"><div class="empty">
      <b>Not enabled on your record</b>Incentives and reimbursements are switched off for your profile. Speak to HR if that looks wrong.</div></div>` : ''}`;
  activateViz(area);
  if(e.reimbEnabled && types.length) onClaimTypeChange();
}
function onClaimTypeChange(){
  const e = employees[session.id];
  const t = reimbTypeById($('rb_type').value);
  const note = $('claimCapNote'); if(!note) return;
  if(!t || !t.capPerMonth){ note.innerHTML = ''; return; }
  const month = ($('rb_date').value || todayISO()).slice(0,7);
  const used = claimedThisMonth(e, t.id, month);
  const left = t.capPerMonth - used;
  note.innerHTML = `<div class="note ${left<=0?'red':''}" style="margin-top:14px;margin-bottom:0;">
    <b>${esc(t.name)}</b> is capped at ₹${inr(t.capPerMonth)} a month. You've claimed ₹${inr(used)} for ${monthLabel(month)} —
    ${left>0?'₹'+inr(left)+' left':'you are at the limit, so anything further needs HR to make an exception'}.</div>`;
}
function submitClaim(){
  const e = employees[session.id]; if(!e) return;
  const typeId = $('rb_type').value;
  const amount = parseFloat($('rb_amount').value)||0;
  const date = $('rb_date').value;
  if(!typeId){ toast('Pick a category.', 'err'); return; }
  if(amount <= 0){ toast('Enter the amount you spent.', 'err'); return; }
  if(!date){ toast('When was the expense?', 'err'); return; }
  e.reimbursements.push({
    rid: newId('r'), typeId, amount, date,
    note: $('rb_note').value.trim(),
    status:'Pending', submittedBy:'self', submittedOn: todayISO(),
    reviewedBy:'', reviewedOn:'', reviewNote:'', payMonth:''
  });
  persistEmployees();
  $('rb_amount').value=''; $('rb_note').value='';
  toast('Claim submitted for ₹' + inr(amount) + '.', 'ok');
  renderMyClaims();
}

/* ---------------- employee: company tab ---------------- */
function renderEmpCompany(){
  const e = employees[session.id]; if(!e) return;
  const area = $('empCompanyArea');
  const n = noticesFor(e);
  const month = thisMonth();
  const hol = (companyData.holidays||[]).filter(h=> h.date >= todayISO()).sort((a,b)=>a.date.localeCompare(b.date));
  area.innerHTML = `
    <div class="panel rise">
      <h2>Coming up</h2>
      <p class="hint">Notices dated ahead of today.</p>
      ${n.upcoming.length?`<div class="list">${n.upcoming.map(x=>noticeCard(x,false)).join('')}</div>`:'<div class="empty">Nothing scheduled.</div>'}
    </div>
    <div class="panel rise" style="--d:.06s">
      <h2>On the board</h2>
      ${n.current.length?`<div class="list">${n.current.map(x=>noticeCard(x,false)).join('')}</div>`:'<div class="empty">No live notices.</div>'}
    </div>
    <div class="panel rise" style="--d:.12s">
      <h2>Holiday calendar</h2>
      <p class="hint">Declared holidays ahead of today.</p>
      ${hol.length?`<div class="table-wrap"><table class="data-table"><thead><tr><th>Date</th><th>Day</th><th>Occasion</th><th>Type</th></tr></thead><tbody>
        ${hol.map(h=>`<tr><td><b>${dateLabel(h.date)}</b></td>
          <td>${new Date(h.date+'T00:00:00').toLocaleDateString('en-GB',{weekday:'long'})}</td>
          <td>${esc(h.name)}</td><td><span class="pill ${h.type==='Public holiday'?'ink':'soft'}">${esc(h.type)}</span></td></tr>`).join('')}
        </tbody></table></div>`:'<div class="empty">No holidays declared yet.</div>'}
    </div>
    <div class="panel rise" style="--d:.18s">
      <h2>${monthLabel(month)} — birthdays &amp; anniversaries</h2>
      ${peopleDatesHtml(month, true)}
    </div>
    <div class="panel rise" style="--d:.24s">
      <h2 class="eyebrow">Past notices</h2>
      ${n.past.length?`<div class="list">${n.past.slice(0,10).map(x=>noticeCard(x,false)).join('')}</div>`:'<div class="empty">Nothing archived.</div>'}
    </div>`;
}

/* =====================================================================
   ADMIN — directory, employee records, roles, access, leave, pay
   ===================================================================== */
function employeeGross(e){
  return (e.basic||0)+(e.hra||0)+(e.conveyance||0)+(e.medical||0)+(e.special||0)+(e.otherAllow||0)+(e.varBase||0);
}
function populateEmployeeSelects(){
  const all = Object.values(employees).sort((a,b)=>(a.name||'').localeCompare(b.name||''));
  const blank = '<option value="">— Select employee —</option>';
  const opts = list => blank + list.map(e=>`<option value="${escAttr(e.id)}">${esc(e.name)} (${esc(e.id)})</option>`).join('');
  const fill = (id, list) => {
    const el = $(id); if(!el) return;
    const keep = el.value;
    el.innerHTML = opts(list);
    if(keep && employees[keep]) el.value = keep;
  };
  ['admWkEmp','admMoEmp','admAtEmp','selectEmployeeSlip','selectEmployeeCtc','inc_emp'].forEach(id=> fill(id, all));
  const team = session.role==='manager' ? teamOf(session.id) : all;
  ['mgrWkEmp','mgrAtEmp'].forEach(id=> fill(id, team));
}
function onEmpTypeChange(){
  const hybrid = $('f_empType').value === 'hybrid';
  const f = $('dayRateField');
  if(f) f.style.display = hybrid ? '' : 'none';
  if(hybrid){
    if($('f_pfOn').value==='yes' && !$('f_pfOn').dataset.touched) $('f_pfOn').value = 'no';
    if($('f_esiOn').value==='yes' && !$('f_esiOn').dataset.touched) $('f_esiOn').value = 'no';
  }
  updateGrossPreview();
}
function populateIncentiveTypeSelect(selected){
  const sel = $('f_incTypes'); if(!sel) return;
  sel.innerHTML = (payExtras.incentiveTypes||[]).map(t=>
    `<option value="${escAttr(t.id)}" ${(selected||[]).indexOf(t.id)>=0?'selected':''}>${esc(t.name)}${t.active?'':' (retired)'}</option>`).join('');
}
function populateRoleSelect(){
  const sel = $('f_role');
  if(sel){
    const keep = sel.value;
    const names = Object.keys(rolesConfig.roles||{}).sort();
    sel.innerHTML = '<option value="">— Unassigned —</option>' + names.map(n=>`<option value="${escAttr(n)}">${esc(n)}</option>`).join('');
    if(keep) sel.value = keep;
  }
  const msel = $('f_manager');
  if(msel){
    const keep = msel.value;
    const list = Object.values(auth.managers||{}).sort((a,b)=>(a.name||'').localeCompare(b.name||''));
    msel.innerHTML = '<option value="">— By department —</option>' + list.map(m=>`<option value="${escAttr(m.mid)}">${esc(m.name)}${m.dept?' · '+esc(m.dept):''}</option>`).join('');
    if(keep) msel.value = keep;
  }
}

function renderAdminOverview(){
  const wrap = $('adminOverview'); if(!wrap) return;
  const list = Object.values(employees);
  const month = thisMonth();
  const scored = list.map(e=>getMonthly(e, month)).filter(Boolean);
  const avg = scored.length ? scored.reduce((s,x)=>s+x.finalScore,0)/scored.length : 0;
  const pend = pendingApprovals().length;
  const openLeave = list.reduce((s,e)=> s + (e.leaveRequests||[]).filter(r=>r.status==='Pending').length, 0);
  const openTickets = list.reduce((s,e)=> s + (e.supportTickets||[]).filter(t=>t.status==='Open').length, 0);
  const eodToday = isWorkingDay(todayISO()) ? list.filter(e=> getEod(e, todayISO())).length : 0;
  wrap.innerHTML = `
    <div class="stat-grid">
      <div class="stat rise"><div class="k">People on record</div><div class="v">${list.length}</div>
        <div class="d">${Object.keys(auth.managers||{}).length} manager account(s)</div></div>
      <div class="stat rise" style="--d:.06s"><div class="k">${monthShort(month)} average</div>
        <div class="v" data-count="${avg.toFixed(1)}" data-dec="1">0</div>
        <div class="d">${scored.length} of ${list.length} scored</div></div>
      <div class="stat rise" style="--d:.12s"><div class="k">Awaiting approval</div><div class="v">${pend}</div>
        <div class="d">${pend ? `<span style="color:var(--red);font-weight:700;cursor:pointer;" onclick="showAdminTab('approvals')">Review now &rarr;</span>` : 'All clear'}</div></div>
      <div class="stat rise" style="--d:.18s"><div class="k">EODs in today</div><div class="v">${eodToday}<small> / ${list.length}</small></div>
        <div class="d">${isWorkingDay(todayISO())?'Working day':'Non-working day'}</div></div>
      <div class="stat rise" style="--d:.24s"><div class="k">Open requests</div><div class="v">${openLeave + openTickets}</div>
        <div class="d">${openLeave} leave · ${openTickets} support</div></div>
    </div>`;
  activateViz(wrap);
}

function renderDirectory(){
  const q = ($('searchBox').value || '').toLowerCase();
  const grid = $('directoryGrid'), empty = $('directoryEmpty');
  const list = Object.values(employees).filter(e=>
    !q || (e.name||'').toLowerCase().includes(q) || (e.id||'').toLowerCase().includes(q)
       || (e.designation||'').toLowerCase().includes(q) || (e.role||'').toLowerCase().includes(q)
  ).sort((a,b)=>(a.name||'').localeCompare(b.name||''));
  const month = thisMonth();
  if(!list.length){
    grid.innerHTML = '';
    empty.style.display = 'block';
    empty.innerHTML = Object.keys(employees).length
      ? `<div class="empty"><b>No matches</b>Try a different name, ID or role.</div>`
      : `<div class="empty"><b>No employees yet</b>Add your first record with the button above.</div>`;
    return;
  }
  empty.style.display = 'none';
  grid.innerHTML = list.map((e,i)=>{
    const mo = latestMonthly(e);
    const b = mo ? band(mo.finalScore) : null;
    const st = eodStatsForMonth(e, month);
    return `<div class="emp-card" style="--d:${(i*0.03).toFixed(2)}s">
      <div class="hd">
        <div class="ph">${e.photo?`<img src="${escAttr(e.photo)}">`:esc(initials(e.name))}</div>
        <div style="min-width:0;">
          <div class="nm">${esc(e.name||'(Unnamed)')}</div>
          <div class="dg">${esc(e.designation||'—')}${e.role?' · '+esc(e.role):''}</div>
          <div class="dg" style="font-size:10.5px;">${esc(e.id)} · ${e.email?'✉️ '+esc(e.email):'no email on file'}</div>
        </div>
      </div>
      <div class="mini">
        <div>Latest score<b>${mo?mo.finalScore.toFixed(1):'—'}</b></div>
        <div>EOD ${monthShort(month)}<b>${st.expected?(st.pct*100).toFixed(0)+'%':'—'}</b></div>
        <div>${e.empType==='hybrid'?'Per day':'Gross'}<b style="font-size:12.5px;">₹${inr(e.empType==='hybrid'?(e.dayRate||0):employeeGross(e))}</b></div>
      </div>
      ${b?`<div style="margin-top:10px;"><span class="band-pill ${b.cls}" style="margin:0;">${b.label} · ${monthShort(mo.month)}</span></div>`:''}
      <div class="row-actions">
        <button class="btn ghost sm" onclick="editEmployee('${jsStr(e.id)}')">Edit</button>
        <button class="btn ghost sm" onclick="resetEmployeePassword('${jsStr(e.id)}')">Reset password</button>
        <button class="btn ghost sm" onclick="openWeeklyInAdmin('${jsStr(e.id)}','${month}',1)">Score</button>
        <button class="btn ghost sm" onclick="openAttendanceInAdmin('${jsStr(e.id)}','${month}')">Attendance</button>
        <button class="btn ghost sm" onclick="showAdminTab('payslip'); setTimeout(()=>{ $('selectEmployeeSlip').value='${jsStr(e.id)}'; fillPayslipDefaults(); },60)">Payslip</button>
        <button class="btn danger sm" onclick="deleteEmployee('${jsStr(e.id)}')">Delete</button>
      </div>
    </div>`;
  }).join('');
}

function newEmployee(){
  editingId = null;
  populateRoleSelect();
  $('formTitle').textContent = 'Add employee';
  ['f_name','f_id','f_email','f_mobile','f_pan','f_uan','f_esiNo','f_bankAc','f_bankName','f_ctc','f_password'].forEach(id=> $(id).value='');
  $('f_role').value=''; $('f_manager').value='';
  $('f_designation').value='Production Manager'; $('f_department').value='Production';
  $('f_workLoc').value='Office'; $('f_doj').value='';
  $('f_basic').value=12000; $('f_hra').value=6000; $('f_conveyance').value=1600; $('f_medical').value=1250;
  $('f_special').value=0; $('f_otherAllow').value=0; $('f_varBase').value=8000;
  $('f_pt').value=200; $('f_tds').value=0; $('f_otherDed').value=0;
  $('f_dob').value=''; $('f_dayRate').value='';
  $('f_empType').value='fulltime'; $('f_incEnabled').value='yes'; $('f_reimbEnabled').value='yes';
  $('f_pfOn').value='yes'; $('f_esiOn').value='yes'; $('f_pfCeiling').value='yes';
  delete $('f_pfOn').dataset.touched; delete $('f_esiOn').dataset.touched;
  populateIncentiveTypeSelect([]);
  $('photoPreview').innerHTML='No photo'; $('photoPreview').dataset.photo='';
  $('f_passwordHint').textContent = 'Required when adding a new employee.';
  $('f_activeField').style.display = 'none';
  onEmpTypeChange();
  showAdminTab('addedit');
}
function editEmployee(id){
  const e = employees[id]; if(!e) return;
  editingId = id;
  populateRoleSelect();
  $('formTitle').textContent = 'Edit — ' + e.name;
  const set = (k,v)=> $(k).value = v==null?'':v;
  set('f_name', e.name); set('f_id', e.id); set('f_email', e.email); set('f_mobile', e.mobile);
  $('f_password').value = '';
  $('f_passwordHint').textContent = 'Leave blank to keep the current password, or type a new one to reset it.';
  $('f_activeField').style.display = 'block';
  $('f_active').value = (e.active === false) ? 'no' : 'yes';
  $('f_role').value = e.role||''; $('f_manager').value = e.managerId||'';
  set('f_designation', e.designation); set('f_department', e.department);
  $('f_workLoc').value = e.workLoc||'Office';
  set('f_doj', e.doj); set('f_dob', e.dob); set('f_dayRate', e.dayRate||'');
  $('f_empType').value = e.empType||'fulltime';
  $('f_incEnabled').value = e.incEnabled ? 'yes' : 'no';
  $('f_reimbEnabled').value = e.reimbEnabled ? 'yes' : 'no';
  $('f_pfCeiling').value = (e.pfCeiling===false) ? 'no' : 'yes';
  $('f_pfOn').value = (e.statutory&&e.statutory.pf) ? 'yes' : 'no';
  $('f_esiOn').value = (e.statutory&&e.statutory.esi) ? 'yes' : 'no';
  $('f_pfOn').dataset.touched = '1'; $('f_esiOn').dataset.touched = '1';
  populateIncentiveTypeSelect(e.incTypes||[]);
  set('f_pan', e.pan); set('f_uan', e.uan); set('f_esiNo', e.esiNo);
  set('f_bankAc', e.bankAc); set('f_bankName', e.bankName);
  set('f_basic', e.basic!=null?e.basic:12000); set('f_hra', e.hra!=null?e.hra:6000);
  set('f_conveyance', e.conveyance!=null?e.conveyance:1600); set('f_medical', e.medical!=null?e.medical:1250);
  set('f_special', e.special||0); set('f_otherAllow', e.otherAllow||0);
  set('f_varBase', e.varBase!=null?e.varBase:8000); set('f_ctc', e.ctc||'');
  set('f_pt', e.pt!=null?e.pt:200); set('f_tds', e.tds||0); set('f_otherDed', e.otherDed||0);
  $('photoPreview').innerHTML = e.photo?`<img src="${escAttr(e.photo)}">`:'No photo';
  $('photoPreview').dataset.photo = e.photo||'';
  onEmpTypeChange();
  showAdminTab('addedit');
}
async function toggleEmployeeActive(){
  if(!editingId){ toast('Save the employee first, then toggle their status.', 'err'); return; }
  const wantActive = $('f_active').value === 'yes';
  try{
    await api.post('admin/set-active', { empId: editingId, active: wantActive });
    toast(wantActive ? 'Account reactivated.' : 'Account deactivated — sign-in is now blocked.', 'ok');
    await pullChanges();
  }catch(err){
    toast(err.message || 'Could not change the account status.', 'err');
  }
}
async function resetEmployeePassword(id){
  const e = employees[id]; if(!e) return;
  const newPassword = prompt('New password for ' + e.name + ' (at least 8 characters):');
  if(newPassword === null) return;
  if(newPassword.length < 8){ toast('The password should be at least 8 characters.', 'err'); return; }
  try{
    await api.post('admin/reset-password', { empId: e.id, newPassword });
    toast('Password reset for ' + e.name + '.', 'ok');
  }catch(err){
    toast(err.message || 'Could not reset the password.', 'err');
  }
}
async function deleteEmployee(id){
  const name = employees[id] ? employees[id].name : 'this record';
  if(!confirm('Remove ' + name + ' from the portal? Scores, EODs and payslips go with it.')) return;
  const backup = employees[id];
  delete employees[id];
  renderDirectory(); renderAdminOverview(); populateEmployeeSelects();
  try{
    await persistEmployees();
    toast(name + ' removed.', '');
  }catch(err){
    // The optimistic local removal above must not stand if the server actually
    // refused it — otherwise the person sees "removed" and moves on, while the
    // record quietly reappears the next time anyone reloads.
    employees[id] = backup;
    renderDirectory(); renderAdminOverview(); populateEmployeeSelects();
    toast(err.message || (name + ' could not be removed — it has been put back.'), 'err');
  }
}
function handlePhoto(evt){
  const file = evt.target.files[0]; if(!file) return;
  const reader = new FileReader();
  reader.onload = function(ev){
    const img = new Image();
    img.onload = function(){
      const size = 160, canvas = document.createElement('canvas');
      canvas.width = size; canvas.height = size;
      const ctx = canvas.getContext('2d');
      const scale = Math.max(size/img.width, size/img.height);
      const w = img.width*scale, h = img.height*scale;
      ctx.drawImage(img, (size-w)/2, (size-h)/2, w, h);
      const url = canvas.toDataURL('image/jpeg', 0.72);
      $('photoPreview').innerHTML = `<img src="${url}">`;
      $('photoPreview').dataset.photo = url;
    };
    img.src = ev.target.result;
  };
  reader.readAsDataURL(file);
}
function updateGrossPreview(){
  const v = id => parseFloat($(id).value)||0;
  if($('f_empType') && $('f_empType').value==='hybrid'){
    const days = leavePolicy.ot.daysPerMonth||26;
    $('f_grossPreview').value = '₹' + inr(v('f_dayRate')*days) + ' at ' + days + ' days worked';
    return;
  }
  const fixed = v('f_basic')+v('f_hra')+v('f_conveyance')+v('f_medical')+v('f_special')+v('f_otherAllow');
  const gross = fixed + v('f_varBase');
  $('f_grossPreview').value = '₹' + inr(gross) + ' (fixed + variable base)';
  const el = $('wageRuleCheck');
  if(el){
    const share = fixed ? (v('f_basic')/fixed)*100 : 0;
    const ok = share >= 49.5;
    el.className = 'note ' + (ok ? '' : 'amber');
    el.innerHTML = ok
      ? `<b>Wage structure is compliant.</b> Basic is ${share.toFixed(0)}% of fixed remuneration — at or above the 50% the Code on Wages requires.`
      : `<b>Basic is only ${share.toFixed(0)}% of fixed remuneration.</b> The Code on Wages caps excluded allowances at 50%, so PF will be computed on
         ₹${inr(fixed*0.5)} rather than ₹${inr(v('f_basic'))}. Raising basic to ₹${inr(fixed*0.5)} would make the structure match what actually gets deducted.`;
  }
}
async function saveEmployee(){
  const id = $('f_id').value.trim().toUpperCase(), name = $('f_name').value.trim();
  const email = $('f_email').value.trim().toLowerCase(), mobile = $('f_mobile').value.trim();
  const password = $('f_password').value;
  const isNew = !editingId;   // captured now, before anything below can change editingId
  if(!id || !name){ toast('Name and employee ID are both required.', 'err'); return; }
  if(email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){ toast('That email address does not look valid.', 'err'); return; }
  if(mobile && !/^\d{10}$/.test(mobile)){ toast('The mobile number should be 10 digits.', 'err'); return; }
  if(isNew && password.length < 8){ toast('Set a password of at least 8 characters for this employee.', 'err'); return; }
  if(password && password.length < 8){ toast('The password should be at least 8 characters.', 'err'); return; }
  if(isNew && employees[id]){ toast('Employee ID ' + id + ' already belongs to ' + employees[id].name + '. Use a different ID.', 'err'); return; }
  const clash = Object.values(employees).find(e=> e.email && email && e.email===email && e.id!==editingId && e.id!==id);
  if(clash){ toast('That email is already on ' + clash.name + "'s record.", 'err'); return; }
  const existing = editingId ? employees[editingId] : null;
  if(editingId && editingId !== id) delete employees[editingId];
  const v = k => parseFloat($(k).value) || 0;
  const doc = normaliseEmployee({
    id, name, email, mobile,
    role: $('f_role').value,
    managerId: $('f_manager').value,
    designation: $('f_designation').value,
    department: $('f_department').value,
    workLoc: $('f_workLoc').value,
    doj: $('f_doj').value, dob: $('f_dob').value,
    empType: $('f_empType').value,
    dayRate: parseFloat($('f_dayRate').value)||0,
    incEnabled: $('f_incEnabled').value==='yes',
    reimbEnabled: $('f_reimbEnabled').value==='yes',
    incTypes: Array.from($('f_incTypes').selectedOptions||[]).map(o=>o.value),
    statutory: { pf: $('f_pfOn').value==='yes', esi: $('f_esiOn').value==='yes' },
    pfCeiling: $('f_pfCeiling').value==='yes',
    pan: $('f_pan').value, uan: $('f_uan').value, esiNo: $('f_esiNo').value,
    bankAc: $('f_bankAc').value, bankName: $('f_bankName').value,
    basic: v('f_basic'), hra: v('f_hra'), conveyance: v('f_conveyance'), medical: v('f_medical'),
    special: v('f_special'), otherAllow: v('f_otherAllow'), varBase: v('f_varBase'),
    ctc: v('f_ctc'), pt: v('f_pt'), tds: v('f_tds'), otherDed: v('f_otherDed'),
    photo: $('photoPreview').dataset.photo || '',
    payslips: existing ? existing.payslips||[] : [],
    leaveRequests: existing ? existing.leaveRequests||[] : [],
    supportTickets: existing ? existing.supportTickets||[] : [],
    scores: existing ? existing.scores||[] : [],
    weeklyScores: existing ? existing.weeklyScores||[] : [],
    attendance: existing ? existing.attendance||[] : [],
    tasks: existing ? existing.tasks||[] : [],
    eods: existing ? existing.eods||[] : [],
    incentives: existing ? existing.incentives||[] : [],
    reimbursements: existing ? existing.reimbursements||[] : []
  });

  // Sent directly rather than through the generic diff-batcher, since only this
  // one save needs to carry a password alongside the record — and the password
  // itself is never written into `doc`/the JSON column, only into the hashed
  // `users` row on the server.
  try{
    const payload = { id, doc, version: empVersions[id] || 0, isNew };
    if(password) payload.password = password;
    const res = await api.post('employees/save', { changed: [payload], deleted: [] });
    (res.notes || []).forEach(n=> toast(n, 'err'));
    if(res.saved && res.saved[id] != null){
      employees[id] = doc;
      empVersions[id] = res.saved[id];
      empSnapshots[id] = JSON.stringify(doc);
      renderDirectory(); renderAdminOverview(); populateEmployeeSelects();
      showAdminTab('directory');
      toast('Saved ' + name + '.', 'ok');
    } else if(res.conflicts && res.conflicts[id]){
      toast('Someone else saved this record first — reload and try again.', 'err');
    }
  }catch(err){
    toast(err.message || 'Could not save that employee.', 'err');
  }
}

/* ---------------- roles & weights ---------------- */
function renderGlobalWeightCheck(){
  const v = id => parseFloat($(id).value)||0;
  const total = v('gw_kpi')+v('gw_behaviour')+v('gw_attendance')+v('gw_eod');
  const el = $('globalWeightCheck');
  el.textContent = total + '%';
  el.className = 'wt ' + (total===100 ? 'ok' : 'bad');
  return total===100;
}
function saveGlobalWeights(){
  if(!renderGlobalWeightCheck()){ toast('The four weights must add up to exactly 100%.', 'err'); return; }
  const v = id => (parseFloat($(id).value)||0)/100;
  rolesConfig.weights = { kpi:v('gw_kpi'), behaviour:v('gw_behaviour'), attendance:v('gw_attendance'), eod:v('gw_eod') };
  persistRolesConfig();
  const touched = recalcAllScores();
  persistEmployees();
  toast('Weighting saved — ' + touched + ' weekly record(s) recalculated.', 'ok');
  renderRolesAdmin();
}
function renderRolesAdmin(){
  $('gw_kpi').value = pct(rolesConfig.weights.kpi);
  $('gw_behaviour').value = pct(rolesConfig.weights.behaviour);
  $('gw_attendance').value = pct(rolesConfig.weights.attendance);
  $('gw_eod').value = pct(rolesConfig.weights.eod||0);
  renderGlobalWeightCheck();
  const wrap = $('rolesList');
  const names = Object.keys(rolesConfig.roles).sort();
  const hintEl = $('rolesHint');
  if(hintEl){
    hintEl.innerHTML = 'List each job\'s KRAs with a weight — they must total 100% inside a role. Set a KRA to '
      + '<b>Auto · from EOD</b> and it scores itself from the daily log, so EOD carries weight inside KPI as well as '
      + 'through the separate EOD weight above (' + pct(rolesConfig.weights.eod||0) + '% right now).';
  }
  if(!names.length){ wrap.innerHTML = `<div class="empty"><b>No roles yet</b>Add a role, then list the KRAs it is scored on.</div>`; return; }
  wrap.innerHTML = names.map(roleName=>{
    const kras = rolesConfig.roles[roleName];
    const totalPct = Math.round(kras.reduce((s,k)=>s+(k.weight||0),0)*100);
    const used = Object.values(employees).filter(e=>e.role===roleName).length;
    return `<div class="role-card">
      <div class="role-top">
        <input class="role-name" value="${escAttr(roleName)}" onchange="renameRole('${jsStr(roleName)}', this.value)">
        <span class="pill soft">${used} employee(s)</span>
        <span class="wt ${totalPct===100?'ok':'bad'}" id="wt-${cssId(roleName)}">KRA weights ${totalPct}%</span>
      </div>
      ${kras.map((k,i)=>`
        <div class="kra-row">
          <input value="${escAttr(k.name)}" placeholder="KRA name" oninput="updateKra('${jsStr(roleName)}',${i},'name',this.value)">
          <select class="${isAutoKra(k)?'auto':''}" onchange="updateKra('${jsStr(roleName)}',${i},'auto',this.value)" title="How this KRA is scored">
            <option value="" ${!isAutoKra(k)?'selected':''}>Manager scores it</option>
            <option value="eod" ${isAutoKra(k)?'selected':''}>Auto · from EOD</option>
          </select>
          <input class="w" type="number" value="${Math.round((k.weight||0)*100)}" oninput="updateKra('${jsStr(roleName)}',${i},'weight',this.value)">
          <button class="btn-x" title="Remove KRA" onclick="removeKra('${jsStr(roleName)}',${i})">✕</button>
        </div>`).join('') || '<div class="empty" style="padding:12px;">No KRAs yet.</div>'}
      ${hasAutoEod(kras) ? `<div style="font-size:11px;color:var(--warn);font-weight:650;margin-top:4px;">
        EOD carries ${Math.round(autoEodWeight(kras)*100)}% of this role's KPI — ${(autoEodWeight(kras)*(rolesConfig.weights.kpi||0)*100).toFixed(1)} points of the final score.</div>` : ''}
      <div class="role-actions">
        <button class="btn ghost sm" onclick="addKra('${jsStr(roleName)}')">+ Add KRA</button>
        <button class="btn ghost sm" onclick="addKra('${jsStr(roleName)}','eod')">+ Add EOD-linked KRA</button>
        <button class="btn danger sm" onclick="removeRole('${jsStr(roleName)}')">Delete role</button>
      </div>
    </div>`;
  }).join('');
}
function addRole(){
  let name = 'New Role', n = 1;
  while(rolesConfig.roles[name]){ n++; name = 'New Role ' + n; }
  rolesConfig.roles[name] = [{name:'New KRA', weight:1.0}];
  persistRolesConfig(); renderRolesAdmin(); populateRoleSelect();
}
function renameRole(oldName, newName){
  newName = (newName||'').trim();
  if(!newName || newName===oldName){ renderRolesAdmin(); return; }
  if(rolesConfig.roles[newName]){ toast('A role with that name already exists.', 'err'); renderRolesAdmin(); return; }
  rolesConfig.roles[newName] = rolesConfig.roles[oldName];
  delete rolesConfig.roles[oldName];
  Object.values(employees).forEach(e=>{ if(e.role===oldName) e.role = newName; });
  persistRolesConfig(); persistEmployees();
  renderRolesAdmin(); populateRoleSelect();
  toast('Role renamed.', 'ok');
}
function removeRole(name){
  const used = Object.values(employees).filter(e=>e.role===name).length;
  if(!confirm('Delete "' + name + '"?' + (used?' '+used+' employee(s) will need a new role.':''))) return;
  delete rolesConfig.roles[name];
  persistRolesConfig(); renderRolesAdmin(); populateRoleSelect();
  toast('Role deleted.', '');
}
function addKra(roleName, auto){
  rolesConfig.roles[roleName].push(auto==='eod'
    ? { name:'EOD reporting & task completion', weight:0, auto:'eod' }
    : { name:'New KRA', weight:0 });
  persistRolesConfig(); renderRolesAdmin();
  if(auto==='eod') toast('Added an auto-scored KRA. Give it a weight and take the same amount off the others.', '');
}
function removeKra(roleName, idx){
  rolesConfig.roles[roleName].splice(idx,1);
  persistRolesConfig(); renderRolesAdmin();
}
function updateKra(roleName, idx, field, value){
  const kra = rolesConfig.roles[roleName][idx];
  if(field==='name') kra.name = value;
  if(field==='weight') kra.weight = (parseFloat(value)||0)/100;
  if(field==='auto'){
    if(value==='eod') kra.auto = 'eod'; else delete kra.auto;
    persistRolesConfig();
    const n = recalcAllScores();
    persistEmployees();
    renderRolesAdmin();
    toast(value==='eod'
      ? 'This KRA now scores itself from the EOD log — ' + n + ' weekly record(s) recalculated.'
      : 'Back to manual scoring — ' + n + ' weekly record(s) recalculated.', 'ok');
    return;
  }
  persistRolesConfig();
  const totalPct = Math.round(rolesConfig.roles[roleName].reduce((s,k)=>s+(k.weight||0),0)*100);
  const el = $('wt-' + cssId(roleName));
  if(el){ el.textContent = 'KRA weights ' + totalPct + '%'; el.className = 'wt ' + (totalPct===100?'ok':'bad'); }
}

/* ---------------- managers & access ---------------- */
async function renderMailLog(){
  const area = $('mailLogArea'); if(!area) return;
  area.innerHTML = '<div class="empty">Loading…</div>';
  try{
    const res = await api.get('mail-log?limit=40');
    const rows = res.entries || [];
    if(!rows.length){ area.innerHTML = '<div class="empty"><b>Nothing sent yet</b>Sign-in codes and reset codes will appear here.</div>'; return; }
    area.innerHTML = `<div class="table-wrap"><table class="data-table"><thead><tr>
      <th>Sent</th><th>To</th><th>About</th><th>Status</th></tr></thead><tbody>
      ${rows.map(r=>`<tr>
        <td>${new Date(Number(r.ts)).toLocaleString('en-IN')}</td>
        <td>${esc(r.to_email)}</td>
        <td>${esc(r.subject)}</td>
        <td><span class="pill ${r.sent==1?'Approved':'Rejected'}">${r.sent==1?'Sent':'Failed'}</span>${r.error?` <span style="color:var(--muted);font-size:11px;">${esc(r.error)}</span>`:''}</td>
      </tr>`).join('')}
      </tbody></table></div>`;
  }catch(err){
    area.innerHTML = `<div class="empty">${esc(err.message || 'Could not load the mail log.')}</div>`;
  }
}
async function renderAccessAdmin(){
  renderMailLog();
  try{
    const me = await api.get('auth/me');
    if(me.email && $('adminSignInEmail') && !$('adminSignInEmail').value) $('adminSignInEmail').value = me.email;
  }catch(e){ /* non-critical */ }
  const wrap = $('managersList');
  const list = Object.values(auth.managers||{}).sort((a,b)=>(a.name||'').localeCompare(b.name||''));
  const sel = $('m_team');
  if(sel){
    const keep = Array.from(sel.selectedOptions||[]).map(o=>o.value);
    sel.innerHTML = Object.values(employees).sort((a,b)=>(a.name||'').localeCompare(b.name||''))
      .map(e=>`<option value="${escAttr(e.id)}">${esc(e.name)} · ${esc(e.department||'—')}</option>`).join('');
    Array.from(sel.options).forEach(o=>{ if(keep.indexOf(o.value)>=0) o.selected = true; });
  }
  if(!list.length){
    wrap.innerHTML = `<div class="empty"><b>No manager accounts</b>Add one so weekly reviews and attendance don't all sit with you.</div>`;
    return;
  }
  wrap.innerHTML = `<div class="list">${list.map(m=>{
    const team = teamOf(m.mid);
    const filed = allSubmissions(m.mid);
    return `<div class="item">
      <div class="top"><span>${esc(m.name)}</span><span class="pill soft">${team.length} team member(s)</span></div>
      <div class="meta">${m.empId?'🔑 '+esc(m.empId)+' · ':''}${m.email?'✉️ '+esc(m.email)+' · ':''}${m.dept?esc(m.dept)+' · ':''}${filed.filter(f=>f.rec.status==='Pending').length} awaiting your approval</div>
      <div class="body">${team.length?esc(team.map(e=>e.name).join(', ')):'No one assigned yet — set a department or pick team members.'}</div>
      <div class="row-actions">
        <button class="btn ghost sm" onclick="editManager('${jsStr(m.mid)}')">Edit</button>
        <button class="btn ghost sm" onclick="resetManagerPassword('${jsStr(m.mid)}')">Reset password</button>
        <button class="btn danger sm" onclick="deleteManager('${jsStr(m.mid)}')">Remove</button>
      </div>
    </div>`;
  }).join('')}</div>`;
}
function newManager(){
  editingManagerId = null;
  $('mgrFormTitle').textContent = 'Add manager';
  $('m_name').value=''; $('m_empId').value=''; $('m_password').value=''; $('m_email').value=''; $('m_dept').value='';
  $('m_empIdField').style.display = 'block';
  $('m_passwordHint').textContent = 'Required when adding a new manager.';
  $('m_activeField').style.display = 'none';
  renderAccessAdmin();
  Array.from($('m_team').options).forEach(o=>o.selected=false);
  $('managerFormPanel').style.display='block';
  $('managerFormPanel').scrollIntoView({behavior:'smooth', block:'center'});
}
function editManager(mid){
  const m = auth.managers[mid]; if(!m) return;
  editingManagerId = mid;
  $('mgrFormTitle').textContent = 'Edit — ' + m.name;
  $('m_name').value = m.name||''; $('m_email').value = m.email||'';
  $('m_dept').value = m.dept||''; $('m_password').value = '';
  if(m.empId){
    // Already has a working Employee ID — this field cannot silently change it.
    $('m_empIdField').style.display = 'none';
    $('m_passwordHint').textContent = 'Leave blank to keep the current password, or type a new one to reset it.';
  } else {
    // Upgraded from an older version with no Employee ID yet — HR must assign one
    // before this manager can sign in at all.
    $('m_empIdField').style.display = 'block';
    $('m_empId').value = '';
    $('m_passwordHint').textContent = 'This account has no sign-in set up yet — give it an Employee ID and a password.';
  }
  $('m_activeField').style.display = 'block';
  $('m_active').value = (m.active === false) ? 'no' : 'yes';
  renderAccessAdmin();
  Array.from($('m_team').options).forEach(o=>{ o.selected = (m.team||[]).indexOf(o.value)>=0; });
  $('managerFormPanel').style.display='block';
  $('managerFormPanel').scrollIntoView({behavior:'smooth', block:'center'});
}
async function toggleManagerActive(){
  if(!editingManagerId){ return; }
  const wantActive = $('m_active').value === 'yes';
  const m = auth.managers[editingManagerId];
  if(!m || !m.empId){ toast('This manager has no Employee ID on file yet — save the record once first.', 'err'); return; }
  try{
    await api.post('admin/set-active', { empId: m.empId, active: wantActive });
    toast(wantActive ? 'Account reactivated.' : 'Account deactivated — sign-in is now blocked.', 'ok');
    await pullChanges();
  }catch(err){
    toast(err.message || 'Could not change the account status.', 'err');
  }
}
function cancelManagerForm(){
  editingManagerId = null;
  $('managerFormPanel').style.display='none';
}
async function saveManager(){
  const name = $('m_name').value.trim(), email = $('m_email').value.trim().toLowerCase();
  const empId = $('m_empId').value.trim().toUpperCase(), password = $('m_password').value;
  const claimingEmpId = $('m_empIdField').style.display !== 'none';   // new manager, or an old one with no ID yet
  if(!name){ toast('Give the manager a name.', 'err'); return; }
  if(email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){ toast('That email address does not look valid.', 'err'); return; }
  if(claimingEmpId){
    if(!empId){ toast('Give this manager an Employee ID, e.g. MGR001.', 'err'); return; }
    if(password.length < 8){ toast('Set a password of at least 8 characters for this manager.', 'err'); return; }
  } else if(password && password.length < 8){
    toast('The new password should be at least 8 characters.', 'err'); return;
  }
  try{
    const manager = {
      mid: editingManagerId || '', name, email,
      dept: $('m_dept').value.trim(),
      team: Array.from($('m_team').selectedOptions||[]).map(o=>o.value)
    };
    if(claimingEmpId) manager.empId = empId;
    if(password) manager.password = password;
    const res = await api.post('managers/save', { manager });
    await pullChanges();
    cancelManagerForm();
    renderAccessAdmin(); populateRoleSelect();
    toast('Manager saved.' + (res.empId ? ' Sign in with Employee ID ' + res.empId + '.' : ''), 'ok');
  }catch(err){
    toast(err.message || 'Could not save that manager.', 'err');
  }
}
async function resetManagerPassword(mid){
  const m = auth.managers[mid]; if(!m) return;
  if(!m.empId){ toast('This manager has no Employee ID on file — save the record once first.', 'err'); return; }
  const newPassword = prompt('New password for ' + m.name + ' (at least 8 characters):');
  if(newPassword === null) return;
  if(newPassword.length < 8){ toast('The password should be at least 8 characters.', 'err'); return; }
  try{
    await api.post('admin/reset-password', { empId: m.empId, newPassword });
    toast('Password reset for ' + m.name + '.', 'ok');
  }catch(err){
    toast(err.message || 'Could not reset the password.', 'err');
  }
}
async function deleteManager(mid){
  const m = auth.managers[mid];
  if(!confirm('Remove ' + (m?m.name:'this manager') + "'s access? Records they filed stay in place.")) return;
  try{
    await api.post('managers/delete', { mid });
    delete auth.managers[mid];
    Object.values(employees).forEach(e=>{ if(e.managerId===mid) e.managerId=''; });
    await persistEmployees();
    renderAccessAdmin();
    toast('Manager access removed.', '');
  }catch(err){
    toast(err.message || 'Could not remove that manager.', 'err');
  }
}
async function saveAdminEmail(){
  const email = $('adminSignInEmail').value.trim();
  if(!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)){ toast('Enter a valid email address.', 'err'); return; }
  try{
    await api.post('admin/email', { email });
    toast('HR sign-in email updated. Sign in with this address next time.', 'ok');
  }catch(err){
    toast(err.message || 'Could not save the sign-in email.', 'err');
  }
}
async function downloadBackup(){
  try{
    const data = await api.get('backup');
    const blob = new Blob([JSON.stringify(data, null, 2)], { type:'application/json' });
    const url = URL.createObjectURL(blob);
    const a = document.createElement('a');
    a.href = url; a.download = 'finedots-backup-' + todayISO() + '.json';
    document.body.appendChild(a); a.click(); a.remove();
    URL.revokeObjectURL(url);
    toast('Backup downloaded.', 'ok');
  }catch(err){ toast('Could not download the backup.', 'err'); }
}

/* ---------------- leave & OT settings ---------------- */
function saveOtSettings(){
  leavePolicy.ot = {
    multiplier: parseFloat($('ot_multiplier').value) || 1.5,
    hoursPerDay: parseFloat($('ot_hoursPerDay').value) || 8,
    daysPerMonth: parseFloat($('ot_daysPerMonth').value) || 26
  };
  persistLeavePolicy();
  toast('OT settings saved.', 'ok');
}
function renderLeaveOTAdmin(){
  $('ot_multiplier').value = leavePolicy.ot.multiplier;
  $('ot_hoursPerDay').value = leavePolicy.ot.hoursPerDay;
  $('ot_daysPerMonth').value = leavePolicy.ot.daysPerMonth;
  const wrap = $('leaveTypesList');
  if(!leavePolicy.types.length){ wrap.innerHTML = `<div class="empty"><b>No leave types</b>Add the first one with the button above.</div>`; return; }
  wrap.innerHTML = leavePolicy.types.map((t,i)=>`
    <div class="leave-row">
      <input value="${escAttr(t.name)}" oninput="updateLeaveType(${i},'name',this.value)">
      <select onchange="updateLeaveType(${i},'period',this.value)">
        <option value="year" ${t.period==='year'?'selected':''}>Per year</option>
        <option value="month" ${t.period==='month'?'selected':''}>Per month</option>
      </select>
      <input type="number" step="0.5" value="${t.quota}" oninput="updateLeaveType(${i},'quota',this.value)">
      <select onchange="updateLeaveType(${i},'mode',this.value)">
        <option value="range" ${t.mode==='range'?'selected':''}>Date range</option>
        <option value="half" ${t.mode==='half'?'selected':''}>Half-day</option>
        <option value="hours" ${t.mode==='hours'?'selected':''}>Hours</option>
      </select>
      <select onchange="updateLeaveType(${i},'paid',this.value)">
        <option value="yes" ${t.paid?'selected':''}>Paid</option>
        <option value="no" ${!t.paid?'selected':''}>Unpaid</option>
      </select>
      <button class="btn-x" title="Remove" onclick="removeLeaveType(${i})">✕</button>
    </div>`).join('');
}
function addLeaveType(){
  leavePolicy.types.push({ name:'New leave type', period:'month', quota:1, mode:'range', paid:true });
  persistLeavePolicy(); renderLeaveOTAdmin();
}
function removeLeaveType(i){
  leavePolicy.types.splice(i,1);
  persistLeavePolicy(); renderLeaveOTAdmin();
}
function updateLeaveType(i, field, value){
  const t = leavePolicy.types[i];
  if(field==='name') t.name = value;
  if(field==='period') t.period = value;
  if(field==='quota') t.quota = parseFloat(value)||0;
  if(field==='mode') t.mode = value;
  if(field==='paid') t.paid = (value==='yes');
  persistLeavePolicy();
  if(field!=='name' && field!=='quota') renderLeaveOTAdmin();
}

/* ---------------- payslip ---------------- */
function payslipHtml(e, month, days, lop, lopDays, scoreRecord, otHours){
  const hybrid = e.empType==='hybrid';
  const payableDays = (function(){
    const m = String(days||'').match(/^\s*([\d.]+)/);
    return m ? parseFloat(m[1]) : 0;
  })();
  const basic=e.basic||0, hra=e.hra||0, conveyance=e.conveyance||0, medical=e.medical||0,
        special=e.special||0, otherAllow=e.otherAllow||0;
  const dayWage = hybrid ? payableDays * (e.dayRate||0) : 0;
  const fixedTotal = hybrid ? dayWage : (basic+hra+conveyance+medical+special+otherAllow);
  const varBase = e.varBase||0;
  const finalScore = scoreRecord ? scoreRecord.finalScore : 0;
  const variableEarned = varBase * (finalScore/100);
  const otRate = hybrid ? ((e.dayRate||0)/(leavePolicy.ot.hoursPerDay||8)) : otHourlyRate(e);
  const otPay = (otHours||0) * otRate * (leavePolicy.ot.multiplier||1.5);
  const incentives = month ? publishedIncentivesFor(e, month) : [];
  const incentiveTotalAmt = incentives.reduce((s,x)=>s+(x.amount||0),0);
  const claims = month ? claimsPaidIn(e, month) : [];
  const claimTotal = claims.reduce((s,r)=>s+(r.amount||0),0);
  const gross = fixedTotal + variableEarned + otPay + incentiveTotalAmt;
  const pt=e.pt||0, tds=e.tds||0, otherDed=e.otherDed||0;
  const st = e.statutory || {pf:!hybrid, esi:!hybrid};

  /* --- PF wages: basic + DA only. Code on Wages 2019 (in force 21 Nov 2025) requires
     the excluded components to stay within 50% of total remuneration, so wages are
     topped up to 50% where the structure is allowance-heavy. --- */
  const baseWage = hybrid ? dayWage : basic;
  const totalRemuneration = fixedTotal;
  const wageFloor = totalRemuneration * 0.5;
  const toppedUp = baseWage < wageFloor - 0.5;
  let pfWages = Math.max(baseWage, wageFloor);
  const ceilingOn = e.pfCeiling !== false;
  const pfCeilingApplied = ceilingOn && pfWages > 15000;
  if(pfCeilingApplied) pfWages = 15000;
  const pf = st.pf ? pfWages*0.12 : 0;

  /* --- ESI wages: broad. Incentives paid at intervals of two months or less count;
     anything paid less often does not. Overtime counts for the contribution but is
     left out when testing the ₹21,000 coverage limit. --- */
  const esiIncentives = incentives.filter(x=>{
    const t = incentiveTypeById(x.typeId);
    return !t || t.esiWages !== false;
  }).reduce((s,x)=>s+(x.amount||0),0);
  const esiCoverageWages = fixedTotal + variableEarned + esiIncentives;
  const esiContribWages = esiCoverageWages + otPay;
  const esiCovered = st.esi && esiCoverageWages <= 21000;
  const esi = esiCovered ? esiContribWages*0.0075 : 0;
  const esiEmployer = esiCovered ? esiContribWages*0.0325 : 0;

  const totalDed = pf+esi+pt+tds+otherDed+lop;
  const netPay = gross - totalDed + claimTotal;
  const w = rolesConfig.weights;
  const eodStat = month ? eodStatsForMonth(e, month) : null;

  const composition = scoreRecord ? [
    'KPI ' + (scoreRecord.kpiPct*100).toFixed(0) + '% × ' + pct(w.kpi) + '%',
    'behaviour ' + (scoreRecord.behaviourPct*100).toFixed(0) + '% × ' + pct(w.behaviour) + '%',
    'attendance ' + (scoreRecord.attendancePct*100).toFixed(0) + '% × ' + pct(w.attendance) + '%',
    (w.eod||0) ? 'EOD ' + ((scoreRecord.eodPct||0)*100).toFixed(0) + '% × ' + pct(w.eod) + '%' : ''
  ].filter(Boolean).join(' · ') : '';

  const scoreRow = varBase > 0 ? (scoreRecord
    ? `<tr><td>Performance-linked variable pay<br><span style="color:var(--muted);font-size:10.5px;">Final score ${finalScore.toFixed(1)}/100 × base ₹${inr(varBase)}<br>${composition}</span></td><td>${inr(variableEarned)}</td></tr>`
    : `<tr><td>Performance-linked variable pay<br><span style="color:var(--red);font-size:10.5px;">No score consolidated for this month — nil paid</span></td><td>0</td></tr>`) : '';
  const otRow = (otHours||0) > 0
    ? `<tr><td>Overtime<br><span style="color:var(--muted);font-size:10.5px;">${otHours} hrs × ₹${otRate.toFixed(0)}/hr × ${leavePolicy.ot.multiplier}</span></td><td>${inr(otPay)}</td></tr>`
    : '';
  const incentiveRows = incentives.map(x=>
    `<tr><td>Incentive — ${esc(typeName(payExtras.incentiveTypes||[], x.typeId))}${x.note?`<br><span style="color:var(--muted);font-size:10.5px;">${esc(x.note)}</span>`:''}</td><td>${inr(x.amount)}</td></tr>`).join('');

  const fixedTable = hybrid ? `
        <table class="earn-h"><thead><tr><th>Daily wage</th><th>₹</th></tr></thead><tbody>
          <tr><td>Days paid<br><span style="color:var(--muted);font-size:10.5px;">${payableDays} day(s) × ₹${inr(e.dayRate||0)} per day</span></td><td>${inr(dayWage)}</td></tr>
          <tr><td><b>Subtotal — wage</b></td><td><b>${inr(dayWage)}</b></td></tr>
        </tbody></table>` : `
        <table class="earn-h"><thead><tr><th>Fixed salary</th><th>₹</th></tr></thead><tbody>
          <tr><td>Basic pay</td><td>${inr(basic)}</td></tr>
          <tr><td>HRA</td><td>${inr(hra)}</td></tr>
          <tr><td>Conveyance</td><td>${inr(conveyance)}</td></tr>
          <tr><td>Medical</td><td>${inr(medical)}</td></tr>
          <tr><td>Special allowance</td><td>${inr(special)}</td></tr>
          <tr><td>Other allowance</td><td>${inr(otherAllow)}</td></tr>
          <tr><td><b>Subtotal — fixed</b></td><td><b>${inr(fixedTotal)}</b></td></tr>
        </tbody></table>`;

  const variableTotal = variableEarned + incentiveTotalAmt;
  const extrasTable = (scoreRow || otRow || incentiveRows) ? `
        <table class="earn-h" style="margin-top:6px;"><thead><tr><th>Variable pay</th><th>₹</th></tr></thead><tbody>
          ${scoreRow}${incentiveRows}
          <tr><td><b>Total variable pay</b></td><td><b>${inr(variableTotal)}</b></td></tr>
          ${otRow}
        </tbody><tfoot><tr><td>Gross earnings</td><td>${inr(gross)}</td></tr></tfoot></table>`
      : `<table class="earn-h" style="margin-top:6px;"><tfoot><tr><td>Gross earnings</td><td>${inr(gross)}</td></tr></tfoot></table>`;

  const claimsBlock = claims.length ? `
    <div class="section-title">Reimbursements — not part of gross, not taxable</div>
    <div class="single-table"><table class="employer-h"><thead><tr><th>Claim</th><th>₹</th></tr></thead><tbody>
      ${claims.map(r=>`<tr><td>${esc(typeName(payExtras.reimbTypes||[], r.typeId))}${r.note?`<br><span style="color:var(--muted);font-size:10.5px;">${esc(r.note)} · ${dateLabel(r.date)}</span>`:''}</td><td>${inr(r.amount)}</td></tr>`).join('')}
    </tbody><tfoot><tr><td>Total reimbursed</td><td>${inr(claimTotal)}</td></tr></tfoot></table></div>` : '';

  return { netPay, totalDed, gross, variableEarned, variableTotal, otPay, incentiveTotal: incentiveTotalAmt, claimTotal, claims, incentives, html: `
  <div class="sheet">
    <div class="letterhead">
      <div><div class="company">FineDots Visual Technology Private Limited</div><div class="tag">Electronic Manufacturing · Payslip</div></div>
      <div class="meta"><strong>${monthLabel(month)}</strong>Work location: ${esc(e.workLoc||'Office')}</div>
    </div>
    <div class="empinfo">
      <div class="row"><span>Employee name</span><span>${esc(e.name)}</span></div>
      <div class="row"><span>Employee ID</span><span>${esc(e.id)}</span></div>
      <div class="row"><span>Designation</span><span>${esc(e.designation||'—')}</span></div>
      <div class="row"><span>Department</span><span>${esc(e.department||'—')}</span></div>
      <div class="row"><span>Employment type</span><span>${hybrid?'Hybrid — paid per day':'Full-time — monthly salary'}</span></div>
      <div class="row"><span>Role</span><span>${esc(e.role||'—')}</span></div>
      <div class="row"><span>Date of joining</span><span>${dateLabel(e.doj)}</span></div>
      <div class="row"><span>Days worked</span><span>${esc(days||'—')}</span></div>
      ${hybrid?`<div class="row"><span>Day rate</span><span>₹${inr(e.dayRate||0)}</span></div>`:`<div class="row"><span>Loss of pay (days)</span><span>${lopDays!=null?lopDays:'0'}</span></div>`}
      <div class="row"><span>Performance score</span><span>${scoreRecord?finalScore.toFixed(1)+' / 100':'—'}</span></div>
      <div class="row"><span>Variable pay</span><span>₹${inr(variableTotal)}${incentives.length?' (incl. '+incentives.length+' incentive'+(incentives.length>1?'s':'')+')':''}</span></div>
      <div class="row"><span>EOD compliance</span><span>${eodStat&&eodStat.expected?`${eodStat.filed}/${eodStat.expected} filed · ${(eodStat.pct*100).toFixed(0)}%`:'—'}</span></div>
      <div class="row"><span>PAN</span><span>${esc(e.pan||'—')}</span></div>
      <div class="row"><span>UAN / PF no.</span><span>${esc(e.uan||'—')}</span></div>
      <div class="row"><span>Bank A/c no.</span><span>${esc(e.bankAc||'—')}</span></div>
      <div class="row"><span>Bank / IFSC</span><span>${esc(e.bankName||'—')}</span></div>
    </div>
    <div class="tables">
      <div class="col-left">
        ${fixedTable}
        ${extrasTable}
      </div>
      <div class="col-right">
        <table class="ded-h"><thead><tr><th>Deductions</th><th>₹</th></tr></thead><tbody>
          <tr><td>PF — employee 12%${st.pf?`<br><span style="color:var(--muted);font-size:10.5px;">on PF wages ₹${inr(pfWages)}${pfCeilingApplied?' (₹15,000 ceiling)':''}</span>`:' — not applicable'}</td><td>${inr(pf)}</td></tr>
          <tr><td>ESI — employee 0.75%${st.esi?(esiCovered?`<br><span style="color:var(--muted);font-size:10.5px;">on ESI wages ₹${inr(esiContribWages)}</span>`:'<br><span style="color:var(--muted);font-size:10.5px;">above the ₹21,000 limit</span>'):' — not applicable'}</td><td>${inr(esi)}</td></tr>
          <tr><td>Professional tax</td><td>${inr(pt)}</td></tr>
          <tr><td>TDS</td><td>${inr(tds)}</td></tr>
          <tr><td>Other deductions</td><td>${inr(otherDed)}</td></tr>
          <tr><td>Loss of pay ${lopDays!=null?'('+lopDays+' day(s))':''}</td><td>${inr(lop)}</td></tr>
        </tbody><tfoot><tr><td>Total deductions</td><td>${inr(totalDed)}</td></tr></tfoot></table>
      </div>
    </div>
    <div class="section-title">Statutory basis</div>
    <div class="single-table"><table class="employer-h"><thead><tr><th>Basis of contribution</th><th>₹</th></tr></thead><tbody>
      <tr><td>PF wages — basic${toppedUp?' topped up to 50% of remuneration':''}<br><span style="color:var(--muted);font-size:10.5px;">Performance pay and incentives are output-linked and stay outside PF wages</span></td><td>${inr(st.pf?pfWages:0)}</td></tr>
      <tr><td>ESI wages${esiCovered?'':' — not covered this month'}<br><span style="color:var(--muted);font-size:10.5px;">Gross excluding overtime ₹${inr(esiCoverageWages)} against the ₹21,000 limit; overtime added back for the contribution</span></td><td>${inr(esiCovered?esiContribWages:0)}</td></tr>
      <tr><td>Employer PF 12% + ESI 3.25%<br><span style="color:var(--muted);font-size:10.5px;">Employer cost, not deducted from you</span></td><td>${inr((st.pf?pfWages*0.12:0)+esiEmployer)}</td></tr>
    </tbody></table></div>
    ${claimsBlock}
    <div class="netpay"><div class="label">Net pay${claimTotal?' (including ₹'+inr(claimTotal)+' reimbursed)':''}</div><div class="amt">₹${inr(netPay)}</div></div>
    <div class="footer">
      ${hybrid
        ? '<strong>Per-day wage</strong> is paid for the days recorded in the approved attendance register. There is no paid leave on this scheme.'
        : '<strong>Fixed</strong> salary is credited by month-end.'}
      <strong>Variable, overtime and incentive</strong> amounts are credited between the 1st and 10th of the following month.
      Incentives are part of gross earnings and of ESI wages where paid monthly, but stay outside PF wages as output-linked pay.
      Reimbursements are settled against approved claims and form no part of gross or taxable pay.
      Computed under the Code on Wages 2019 and Code on Social Security 2020. System-generated payslip.
    </div>
  </div>`};
}
function fillPayslipDefaults(){
  const id = $('selectEmployeeSlip').value, sel = $('ps_scoreSource'), e = employees[id];
  if(!e){ sel.innerHTML = '<option value="">— Select an employee first —</option>'; return; }
  const month = $('ps_month').value;
  const rows = monthlyHistory(e);
  sel.innerHTML = rows.map(s=>`<option value="${s.month}">${monthLabel(s.month)} — ${s.finalScore.toFixed(1)}/100${s.source==='manual'?' (manual)':''}</option>`).join('')
    + '<option value="">No score — nil variable pay</option>';
  if(month && rows.find(s=>s.month===month)) sel.value = month;
  else if(rows.length) sel.value = rows[0].month;

  const lopLabel = $('ps_lopAuto');
  if(month){
    const att = approvedAttendance(e, month);
    if(att){
      $('ps_days').value = att.daysWorked + '/' + att.totalDays;
      $('ps_ot').value = att.otHours || 0;
    }
    const lopDays = autoLopDaysForMonth(e, month);
    const lopAmt = Math.round(lopDays * perDayRate(e));
    $('ps_lop').value = lopAmt;
    if(lopLabel) lopLabel.textContent = '(auto: ' + lopDays + ' day(s) ≈ ₹' + inr(lopAmt) + ')' + (att?' · days & OT from approved attendance':'');
  } else if(lopLabel) lopLabel.textContent = '';
}
function generatePayslip(save){
  const e = employees[$('selectEmployeeSlip').value];
  if(!e){ toast('Pick an employee.', 'err'); return; }
  const month = $('ps_month').value;
  if(save && !month){ toast('Set the pay period before publishing.', 'err'); return; }
  const days = $('ps_days').value;
  const lop = parseFloat($('ps_lop').value) || 0;
  const otHours = parseFloat($('ps_ot').value) || 0;
  const lopDays = month ? autoLopDaysForMonth(e, month) : null;
  const scoreMonth = $('ps_scoreSource').value;
  const scoreRecord = scoreMonth ? getMonthly(e, scoreMonth) : null;
  const result = payslipHtml(e, month, days, lop, lopDays, scoreRecord, otHours);
  $('payslipResult').innerHTML = result.html;
  $('payslipResult').scrollIntoView({behavior:'smooth', block:'start'});
  if(save){
    const eodStat = eodStatsForMonth(e, month);
    (result.claims||[]).forEach(r=>{ r.status = 'Paid'; });
    (result.incentives||[]).forEach(x=>{ x.status = 'Paid'; });
    e.payslips.push({
      month: month || 'Unspecified', days, lop, lopDays, otHours,
      otPay: result.otPay, gross: result.gross, net: result.netPay,
      incentiveTotal: result.incentiveTotal, reimbursed: result.claimTotal,
      scoreMonth: scoreMonth || null, finalScore: scoreRecord ? scoreRecord.finalScore : null,
      eodPct: eodStat.pct, eodFiled: eodStat.filed, eodExpected: eodStat.expected,
      generatedOn: todayISO(), snapshot: result.html
    });
    persistEmployees();
    toast('Published to ' + e.name + "'s payslip history.", 'ok');
  }
}

/* ---------------- CTC ---------------- */
function fillCtcDefaults(){
  const e = employees[$('selectEmployeeCtc').value]; if(!e) return;
  $('ctc_amount').value = e.ctc && e.ctc>0 ? e.ctc : Math.round(employeeGross(e)*12*1.06);
}
function generateCtc(){
  const e = employees[$('selectEmployeeCtc').value] || {name:'', id:'', designation:'', pt:200, tds:0};
  const annualCTC = parseFloat($('ctc_amount').value) || 0;
  const monthlyCTC = annualCTC/12;
  const bonusPct = (parseFloat($('ctc_bonusPct').value)||0)/100;
  const insuranceMonthly = (parseFloat($('ctc_insurance').value)||0)/12;
  const pt = e.pt||200, tds = e.tds||0;
  const basicRatio = clamp((parseFloat(($('ctc_basicPct')||{}).value)||50)/100, 0.3, 0.7);
  const rough = 1 + 0.12*basicRatio + 0.0481*basicRatio + bonusPct*basicRatio;
  const roughGross = (monthlyCTC - insuranceMonthly)/rough;
  const esiApplies = roughGross <= 21000;
  const mult = 1 + 0.12*basicRatio + 0.0481*basicRatio + (esiApplies?0.0325:0) + bonusPct*basicRatio;
  const gross = (monthlyCTC - insuranceMonthly)/mult;
  const basic = gross*basicRatio;
  const employerPF=basic*0.12, gratuity=basic*0.0481, employerESI=esiApplies?gross*0.0325:0, monthlyBonus=basic*bonusPct;
  const variableTotal=gross*0.20, fixedTotal=gross-variableTotal;
  const hra=gross*0.20, conveyance=gross*0.05, medical=gross*0.05;
  const special=Math.max(0, fixedTotal-basic-hra-conveyance-medical);
  const attendance=variableTotal*0.30, noMemo=variableTotal*0.20, otherInc=variableTotal*0.20, kpi=variableTotal*0.30;
  const pfEmp=basic*0.12, esiEmp=esiApplies?gross*0.0075:0;
  const totalDed=pfEmp+esiEmp+pt+tds, netPay=gross-totalDed;
  $('ctcResult').innerHTML = `
  <div class="sheet">
    <div class="letterhead">
      <div><div class="company">FineDots Visual Technology Private Limited</div><div class="tag">CTC breakup statement</div></div>
      <div class="meta"><strong>${esc(e.designation||'Employee')}</strong>${esc(e.name||'')}</div>
    </div>
    <div class="hero">
      <div class="cell"><div class="k">Annual CTC</div><div class="v">₹${inr(annualCTC)}</div></div>
      <div class="cell"><div class="k">Monthly CTC</div><div class="v">₹${inr(monthlyCTC)}</div></div>
      <div class="cell"><div class="k">Monthly take-home</div><div class="v">₹${inr(netPay)}</div></div>
    </div>
    <div class="section-title">Step 1 — CTC to gross</div>
    <div class="single-table"><table class="employer-h"><thead><tr><th>Employer-side component</th><th>₹/mo</th></tr></thead><tbody>
      <tr><td>Monthly CTC</td><td>${inr(monthlyCTC)}</td></tr>
      <tr><td>Less: employer PF (12% of basic)</td><td>-${inr(employerPF)}</td></tr>
      <tr><td>Less: gratuity (4.81% of basic)</td><td>-${inr(gratuity)}</td></tr>
      <tr><td>Less: employer ESI (3.25% of gross)${esiApplies?'':' — N/A'}</td><td>-${inr(employerESI)}</td></tr>
      <tr><td>Less: statutory bonus (monthly equivalent)</td><td>-${inr(monthlyBonus)}</td></tr>
      <tr><td>Less: insurance / other benefits</td><td>-${inr(insuranceMonthly)}</td></tr>
    </tbody><tfoot><tr><td>Monthly gross salary</td><td>${inr(gross)}</td></tr></tfoot></table></div>
    <div class="note ${basicRatio>=0.5?'':'amber'}" style="margin:16px 24px 0;">
      ${basicRatio>=0.5
        ? `<b>Compliant structure.</b> Basic is ${Math.round(basicRatio*100)}% of gross, so the excluded allowances stay within the 50% the Code on Wages permits.`
        : `<b>Below the 50% wage rule.</b> Basic at ${Math.round(basicRatio*100)}% of gross means PF and gratuity will still be computed on 50%. Raise basic before issuing this.`}
    </div>
    <div class="section-title">Step 2 — gross split</div>
    <div class="tables">
      <div class="col-left">
        <table class="earn-h"><thead><tr><th>Fixed (${Math.round((1-0.20)*100)}%)</th><th>₹</th></tr></thead><tbody>
          <tr><td>Basic pay (${Math.round(basicRatio*100)}% of gross)</td><td>${inr(basic)}</td></tr><tr><td>HRA</td><td>${inr(hra)}</td></tr>
          <tr><td>Conveyance</td><td>${inr(conveyance)}</td></tr><tr><td>Medical</td><td>${inr(medical)}</td></tr>
          <tr><td>Special allowance</td><td>${inr(special)}</td></tr>
          <tr><td><b>Subtotal</b></td><td><b>${inr(fixedTotal)}</b></td></tr>
        </tbody></table>
        <table class="earn-h" style="margin-top:6px;"><thead><tr><th>Variable (20%)</th><th>₹</th></tr></thead><tbody>
          <tr><td>Attendance &amp; discipline</td><td>${inr(attendance)}</td></tr>
          <tr><td>Zero-memo incentive</td><td>${inr(noMemo)}</td></tr>
          <tr><td>Other incentive</td><td>${inr(otherInc)}</td></tr>
          <tr><td>Career / KPI incentive</td><td>${inr(kpi)}</td></tr>
          <tr><td><b>Subtotal</b></td><td><b>${inr(variableTotal)}</b></td></tr>
        </tbody><tfoot><tr><td>Gross earnings</td><td>${inr(gross)}</td></tr></tfoot></table>
      </div>
      <div class="col-right">
        <table class="ded-h"><thead><tr><th>Step 3 — deductions</th><th>₹</th></tr></thead><tbody>
          <tr><td>PF (employee)</td><td>${inr(pfEmp)}</td></tr>
          <tr><td>ESI (employee)${esiApplies?'':' — N/A'}</td><td>${inr(esiEmp)}</td></tr>
          <tr><td>Professional tax</td><td>${inr(pt)}</td></tr>
          <tr><td>TDS</td><td>${inr(tds)}</td></tr>
        </tbody><tfoot><tr><td>Total deductions</td><td>${inr(totalDed)}</td></tr></tfoot></table>
      </div>
    </div>
    <div class="netpay"><div class="label">Net monthly take-home</div><div class="amt">₹${inr(netPay)}</div></div>
    <div class="footer">Indicative breakup built to the Code on Wages 50% rule. PF is computed on basic, ESI on gross where it stays within ₹21,000.
      Confirm rates and state-specific professional tax with your compliance advisor before issuing an offer letter.</div>
  </div>`;
  $('ctcResult').scrollIntoView({behavior:'smooth', block:'start'});
}

/* ---------------- leave & support requests (admin) ---------------- */
function renderAllRequests(){
  const leaveList = $('allLeaveList'), supportList = $('allSupportList');
  let leaveRows = [], supportRows = [];
  Object.values(employees).forEach(e=>{
    (e.leaveRequests||[]).forEach((r,i)=> leaveRows.push({...r, empId:e.id, empName:e.name, idx:i}));
    (e.supportTickets||[]).forEach((t,i)=> supportRows.push({...t, empId:e.id, empName:e.name, idx:i}));
  });
  leaveRows.sort((a,b)=> String(b.submittedOn).localeCompare(String(a.submittedOn)));
  supportRows.sort((a,b)=> String(b.submittedOn).localeCompare(String(a.submittedOn)));

  leaveList.innerHTML = leaveRows.length ? leaveRows.map(r=>`
    <div class="item">
      <div class="top"><span>${esc(r.empName)} · ${esc(r.type)}</span>
        <select onchange="updateLeaveStatus('${jsStr(r.empId)}',${r.idx},this.value)" style="padding:5px 9px;font-size:11.5px;border-radius:8px;border:1px solid var(--line);">
          <option ${r.status==='Pending'?'selected':''}>Pending</option>
          <option ${r.status==='Approved'?'selected':''}>Approved</option>
          <option ${r.status==='Rejected'?'selected':''}>Rejected</option>
        </select>
      </div>
      <div class="meta">${r.hours ? dateLabel(r.from)+' · '+r.hours+' hour(s)' : dateLabel(r.from)+' → '+dateLabel(r.to)}${r.qty!=null?' · '+r.qty+(r.hours?' hrs':' day(s)'):''} · submitted ${r.submittedOn}</div>
      ${r.reason?`<div class="body">${esc(r.reason)}</div>`:''}
    </div>`).join('') : `<div class="empty"><b>No leave requests</b>They appear here as employees submit them.</div>`;

  supportList.innerHTML = supportRows.length ? supportRows.map(t=>`
    <div class="item">
      <div class="top"><span>${esc(t.empName)} · ${esc(t.subject)}</span>
        <select onchange="updateSupportStatus('${jsStr(t.empId)}',${t.idx},this.value)" style="padding:5px 9px;font-size:11.5px;border-radius:8px;border:1px solid var(--line);">
          <option ${t.status==='Open'?'selected':''}>Open</option>
          <option ${t.status==='Resolved'?'selected':''}>Resolved</option>
        </select>
      </div>
      <div class="meta">${esc(t.category)} · submitted ${t.submittedOn}</div>
      <div class="body">${esc(t.message)}</div>
    </div>`).join('') : `<div class="empty"><b>No support tickets</b>Nothing raised yet.</div>`;
}
function updateLeaveStatus(empId, idx, status){
  employees[empId].leaveRequests[idx].status = status;
  persistEmployees(); renderAllRequests();
  toast('Leave marked ' + status.toLowerCase() + '.', status==='Approved'?'ok':'');
}
function updateSupportStatus(empId, idx, status){
  employees[empId].supportTickets[idx].status = status;
  persistEmployees(); renderAllRequests();
  toast('Ticket marked ' + status.toLowerCase() + '.', 'ok');
}

/* =====================================================================
   BOOT
   ===================================================================== */
async function boot(){
  const m = thisMonth(), d = todayISO();
  [['admWkMonth',m],['mgrWkMonth',m],['admMoMonth',m],['sbMonth',m],['admAtMonth',m],['mgrAtMonth',m],
   ['admEodMonth',m],['inc_month',m],['peopleMonth',m]]
    .forEach(([id,v])=>{ const el=$(id); if(el && !el.value) el.value = v; });
  const de = $('admEodDate'); if(de && !de.value) de.value = d;
  const hy = $('hol_year'); if(hy && !hy.value) hy.value = new Date().getFullYear();
  const nd = $('nt_date'); if(nd && !nd.value) nd.value = d;

  // Defaults so the first paint has something sane even before the server replies.
  rolesConfig = defaultRolesConfig();
  leavePolicy = defaultLeavePolicy();
  payExtras   = defaultPayExtras();
  eodPolicy   = defaultEodPolicy();
  companyData = { notices:[], holidays:[] };

  // Is there already a valid session on this device?
  try{
    const me = await api.get('auth/me');
    if(me.authenticated){
      api.csrf = me.csrf;
      session = { role: me.role, id: me.id, name: me.name };
      await loadAll();
      setWho();
      if(me.role === 'admin'){ showView('adminArea'); showAdminTab('directory'); }
      else if(me.role === 'manager'){ showView('mgrArea'); showMgrTab('team'); }
      else { showView('empDash'); showEmpTab('home'); }
      if(me.idleMinutes) IDLE_MINUTES = me.idleMinutes;
      startSync();
      startIdleWatch();
      return;
    }
  }catch(err){
    if(err && err.error === 'offline'){
      showServerProblem(esc('The portal cannot reach the server. Check your connection and refresh.'));
      return;
    }
    if(err && err.error === 'setup_incomplete'){
      showServerProblem(esc(err.message||'Setup is not finished.') + (err.fix ? '<ul style="margin:10px 0 0;padding-left:18px;">' + err.fix.map(f=>'<li>'+esc(f)+'</li>').join('') + '</ul>' : ''));
      return;
    }
    if(err && (err.error === 'bad_response' || err.error === 'database_unavailable')){
      showServerProblem(esc(err.message || 'The server is not responding correctly. Check that the api folder is installed.'));
      return;
    }
  }
  populateRoleSelect(); populateEmployeeSelects();
  setWho(); showView('landing');
}
/* `html` must already be escaped by the caller for any part that came from outside
   this code (server messages, user input) — this function itself no longer escapes,
   so it can also be given trusted markup like the <ul> fix-list for setup errors. */
function showServerProblem(html){
  showView('landing');
  const el = $('serverProblem');
  if(el){ el.style.display = 'block'; el.innerHTML = '<b>Server not reachable.</b> ' + html; }
}
boot();

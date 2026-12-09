export const PORTAL_MARKUP = `

<div class="app-bar">
  <div class="brand">
    <div class="brand-mark">FD</div>
    <div class="brand-text">
      <div class="n">FineDots Visual Technology</div>
      <div class="t">Employee Portal</div>
    </div>
  </div>
  <div class="who" id="topWho"></div>
</div>

<div id="connBanner" style="display:none;background:var(--red);color:#fff;padding:9px 16px;font-size:12.5px;font-weight:650;text-align:center;">
  No connection to the server — changes are not being saved.
</div>

<div class="shell">

  <!-- ============ LANDING ============ -->
  <div id="view-landing" class="view active">
    <div class="landing-head rise">
      <h1>One portal for <em>people, pay</em><br>and performance.</h1>
      <p>Pick how you're signing in. Employees see their own score and payslips; managers file weekly reviews and attendance; HR approves and publishes.</p>
    </div>
    <div class="landing">
      <div class="choice rise" style="--d:.05s" onclick="openLogin('admin')">
        <div class="ic">🗂️</div>
        <h3>HR / Admin</h3>
        <p>Employee records, approvals, payslips, CTC, leave policy and final publishing.</p>
        <div class="go">Sign in with a one-time code →</div>
      </div>
      <div class="choice rise" style="--d:.12s" onclick="openLogin('manager')">
        <div class="ic">📋</div>
        <h3>Manager</h3>
        <p>File weekly KPI reviews and attendance for your team, then send them to HR for approval.</p>
        <div class="go">Sign in with a one-time code →</div>
      </div>
      <div class="choice rise" style="--d:.19s" onclick="openLogin('employee')">
        <div class="ic">📱</div>
        <h3>Employee</h3>
        <p>Your live performance score, payslips, leave balances and support tickets.</p>
        <div class="go">Sign in with a one-time code →</div>
      </div>
    </div>
    <div class="note red" id="serverProblem" style="display:none;max-width:800px;margin:22px auto 0;"></div>
    <div class="note" style="max-width:800px;margin:22px auto 0;">
      <b>Note.</b> All three roles sign in the same way: enter your mobile number or your registered email,
      then the 6-digit code we email you. There is no password to remember, and you are signed out
      automatically after 10 minutes of inactivity.
    </div>
  </div>

  <div id="view-adminLogin" class="view">
    <div class="panel auth-card rise">
      <h2>HR Admin sign-in</h2>
      <p class="hint">Enter your mobile number or your registered email. We will email you a 6-digit code.</p>
      <div class="field"><label>Mobile number or registered email</label><input id="adminEmpId" inputmode="email" placeholder="e.g. 9876543210 or you@company.com" autocomplete="username"></div>
      <div class="field" id="adminOtpField" style="display:none;"><label>6-digit code</label><input id="adminPassword" inputmode="numeric" maxlength="6" placeholder="------" autocomplete="one-time-code" style="letter-spacing:.4em;"></div>
      <div class="actions">
        <button class="btn primary" id="adminSendBtn" onclick="requestOtp('admin')">Send code</button>
        <button class="btn primary" id="adminVerifyBtn" style="display:none;" onclick="submitLogin('admin')">Sign in</button>
        <button class="btn ghost" id="adminResendBtn" style="display:none;" onclick="requestOtp('admin', true)">Resend code</button>
        <button class="btn ghost" onclick="goHome()">Back</button>
      </div>
      <div class="msg" id="adminLoginMsg"></div>
    </div>
  </div>

  <div id="view-mgrLogin" class="view">
    <div class="panel auth-card rise">
      <h2>Manager sign-in</h2>
      <p class="hint">Enter your mobile number or your registered email. We will email you a 6-digit code.</p>
      <div class="field"><label>Mobile number or registered email</label><input id="mgrEmpId" inputmode="email" placeholder="e.g. 9876543210 or you@company.com" autocomplete="username"></div>
      <div class="field" id="mgrOtpField" style="display:none;"><label>6-digit code</label><input id="mgrPassword" inputmode="numeric" maxlength="6" placeholder="------" autocomplete="one-time-code" style="letter-spacing:.4em;"></div>
      <div class="actions">
        <button class="btn primary" id="mgrSendBtn" onclick="requestOtp('mgr')">Send code</button>
        <button class="btn primary" id="mgrVerifyBtn" style="display:none;" onclick="submitLogin('mgr')">Sign in</button>
        <button class="btn ghost" id="mgrResendBtn" style="display:none;" onclick="requestOtp('mgr', true)">Resend code</button>
        <button class="btn ghost" onclick="goHome()">Back</button>
      </div>
      <div class="msg" id="mgrLoginMsg"></div>
    </div>
  </div>

  <div id="view-empLogin" class="view">
    <div class="panel auth-card rise">
      <h2>Employee sign-in</h2>
      <p class="hint">Enter your mobile number or your registered email. We will email you a 6-digit code.</p>
      <div class="field"><label>Mobile number or registered email</label><input id="empEmpId" inputmode="email" placeholder="e.g. 9876543210 or you@company.com" autocomplete="username"></div>
      <div class="field" id="empOtpField" style="display:none;"><label>6-digit code</label><input id="empPassword" inputmode="numeric" maxlength="6" placeholder="------" autocomplete="one-time-code" style="letter-spacing:.4em;"></div>
      <div class="actions">
        <button class="btn primary" id="empSendBtn" onclick="requestOtp('emp')">Send code</button>
        <button class="btn primary" id="empVerifyBtn" style="display:none;" onclick="submitLogin('emp')">Sign in</button>
        <button class="btn ghost" id="empResendBtn" style="display:none;" onclick="requestOtp('emp', true)">Resend code</button>
        <button class="btn ghost" onclick="goHome()">Back</button>
      </div>
      <div class="msg" id="empLoginMsg"></div>
    </div>
  </div>

  
<!-- ============ EMPLOYEE DASHBOARD ============ -->
  <div id="view-empDash" class="view">
    <div class="tabstrip" id="empTabs">
      <button class="active" data-tab="home" onclick="showEmpTab('home')">Home</button>
      <button data-tab="day" onclick="showEmpTab('day')">My Day &amp; EOD<span class="badge" id="empDayBadge" style="display:none;">!</span></button>
      <button data-tab="performance" onclick="showEmpTab('performance')">My Performance</button>
      <button data-tab="payslips" onclick="showEmpTab('payslips')">Payslips</button>
      <button data-tab="claims" onclick="showEmpTab('claims')">Incentives &amp; Claims</button>
      <button data-tab="company" onclick="showEmpTab('company')">Company</button>
      <button data-tab="leave" onclick="showEmpTab('leave')">Leave</button>
      <button data-tab="support" onclick="showEmpTab('support')">Support</button>
    </div>

    <div id="emp-home" class="view active">
      <div id="empHomeArea"></div>
    </div>

    <div id="emp-day" class="view">
      <div id="empDayArea"></div>
    </div>

    <div id="emp-performance" class="view">
      <div id="empPerfArea"></div>
    </div>

    <div id="emp-payslips" class="view">
      <div class="panel">
        <h2>My payslips</h2>
        <p class="hint">Published by HR against your record. Open any month to see the full breakup.</p>
        <div id="myPayslipsList" class="list"></div>
      </div>
      <div id="myPayslipView"></div>
    </div>

    <div id="emp-claims" class="view">
      <div id="empClaimsArea"></div>
    </div>

    <div id="emp-company" class="view">
      <div id="empCompanyArea"></div>
    </div>

    <div id="emp-leave" class="view">
      <div class="panel">
        <h2>Leave balances</h2>
        <p class="hint">Annual balances reset each calendar year. Monthly balances reset on the 1st.</p>
        <div id="myBalanceGrid" class="balance-grid"></div>
      </div>
      <div class="panel">
        <h2>Request leave</h2>
        <div class="form-grid">
          <div class="field"><label>Leave type</label><select id="leaveType" onchange="onLeaveTypeChange()"></select></div>
          <div id="leaveDateFields"></div>
          <div class="field span2"><label>Reason</label><textarea id="leaveReason" placeholder="Give your manager the context they need to approve this."></textarea></div>
        </div>
        <div id="leaveWarning" class="note amber" style="display:none;margin-top:14px;margin-bottom:0;"></div>
        <div class="actions"><button class="btn primary" onclick="submitLeave()">Submit request</button></div>
      </div>
      <div class="panel">
        <h2>Leave history</h2>
        <div id="myLeaveList" class="list"></div>
      </div>
    </div>

    <div id="emp-support" class="view">
      <div class="panel">
        <h2>Raise a support query</h2>
        <div class="form-grid">
          <div class="field"><label>Category</label>
            <select id="supportCategory"><option>Payslip Query</option><option>Leave Query</option><option>HR Policy</option><option>IT / System Access</option><option>Other</option></select>
          </div>
          <div class="field"><label>Subject</label><input id="supportSubject" placeholder="Short summary"></div>
          <div class="field span2"><label>Message</label><textarea id="supportMessage"></textarea></div>
        </div>
        <div class="actions"><button class="btn primary" onclick="submitSupport()">Submit query</button></div>
      </div>
      <div class="panel">
        <h2>My tickets</h2>
        <div id="mySupportList" class="list"></div>
      </div>
    </div>
  </div>

  <!-- ============ MANAGER PANEL ============ -->
  <div id="view-mgrArea" class="view">
    <div class="tabstrip" id="mgrTabs">
      <button class="active" data-tab="team" onclick="showMgrTab('team')">My Team</button>
      <button data-tab="day" onclick="showMgrTab('day')">Tasks &amp; EOD<span class="badge" id="mgrDayBadge" style="display:none;">0</span></button>
      <button data-tab="weekly" onclick="showMgrTab('weekly')">Weekly KPI Review</button>
      <button data-tab="attendance" onclick="showMgrTab('attendance')">Attendance</button>
      <button data-tab="incentives" onclick="showMgrTab('incentives')">Incentives<span class="badge" id="mgrIncBadge" style="display:none;">0</span></button>
      <button data-tab="notices" onclick="showMgrTab('notices')">Notices</button>
      <button data-tab="submissions" onclick="showMgrTab('submissions')">My Submissions<span class="badge" id="mgrSubBadge" style="display:none;">0</span></button>
    </div>

    <div id="mgr-team" class="view active">
      <div id="mgrTeamArea"></div>
    </div>

    <div id="mgr-day" class="view">
      <div id="mgrDayArea"></div>
    </div>

    <div id="mgr-weekly" class="view">
      <div class="panel controls">
        <div class="head-row">
          <div>
            <h2>Weekly KPI review</h2>
            <p class="hint">Score each KRA for one week at a time. HR approves it, and approved weeks roll up into the month's consolidated score.</p>
          </div>
        </div>
        <div class="form-grid">
          <div class="field"><label>Team member</label><select id="mgrWkEmp" onchange="renderWeeklyForm('mgr')"></select></div>
          <div class="field"><label>Month</label><input id="mgrWkMonth" type="month" onchange="renderWeeklyForm('mgr')"></div>
          <div class="field"><label>Week</label><select id="mgrWkWeek" onchange="renderWeeklyForm('mgr')"></select></div>
        </div>
        <div id="mgrWeeklyForm"></div>
      </div>
      <div id="mgrWeeklyHistory"></div>
    </div>

    <div id="mgr-attendance" class="view">
      <div class="panel controls">
        <h2>Monthly attendance</h2>
        <p class="hint">File days worked, overtime and discipline counts for the month. Once HR approves it, the payslip picks these numbers up automatically.</p>
        <div class="form-grid">
          <div class="field"><label>Team member</label><select id="mgrAtEmp" onchange="renderAttendanceForm('mgr')"></select></div>
          <div class="field"><label>Month</label><input id="mgrAtMonth" type="month" onchange="renderAttendanceForm('mgr')"></div>
        </div>
        <div id="mgrAttendanceForm"></div>
      </div>
      <div id="mgrAttendanceHistory"></div>
    </div>

    <div id="mgr-incentives" class="view">
      <div id="mgrIncentivesArea"></div>
    </div>

    <div id="mgr-notices" class="view">
      <div id="mgrNoticesArea"></div>
    </div>

    <div id="mgr-submissions" class="view">
      <div id="mgrSubmissionsArea"></div>
    </div>
  </div>

  <!-- ============ ADMIN PANEL ============ -->
  <div id="view-adminArea" class="view">
    <div class="tabstrip" id="adminTabs">
      <button class="active" data-tab="directory" onclick="showAdminTab('directory')">Directory</button>
      <button data-tab="approvals" onclick="showAdminTab('approvals')">Approvals<span class="badge" id="apprBadge" style="display:none;">0</span></button>
      <button data-tab="performance" onclick="showAdminTab('performance')">Performance</button>
      <button data-tab="eod" onclick="showAdminTab('eod')">EOD &amp; Tasks</button>
      <button data-tab="attendance" onclick="showAdminTab('attendance')">Attendance</button>
      <button data-tab="addedit" onclick="showAdminTab('addedit')">Add / Edit Employee</button>
      <button data-tab="roles" onclick="showAdminTab('roles')">Roles &amp; KPIs</button>
      <button data-tab="access" onclick="showAdminTab('access')">Managers &amp; Access</button>
      <button data-tab="leaveOT" onclick="showAdminTab('leaveOT')">Leave &amp; OT</button>
      <button data-tab="extras" onclick="showAdminTab('extras')">Incentives &amp; Claims<span class="badge" id="claimsBadge" style="display:none;">0</span></button>
      <button data-tab="company" onclick="showAdminTab('company')">Company</button>
      <button data-tab="payslip" onclick="showAdminTab('payslip')">Payslip</button>
      <button data-tab="ctc" onclick="showAdminTab('ctc')">CTC</button>
      <button data-tab="requests" onclick="showAdminTab('requests')">Requests</button>
    </div>

    <!-- Directory -->
    <div id="admin-directory" class="view active">
      <div id="adminOverview"></div>
      <div class="panel">
        <div class="searchbar">
          <input id="searchBox" placeholder="Search by name, ID, designation or role…" oninput="renderDirectory()">
          <button class="btn primary" onclick="newEmployee()">+ Add employee</button>
        </div>
        <div id="directoryGrid" class="directory"></div>
        <div id="directoryEmpty" style="display:none;"></div>
      </div>
    </div>

    <!-- Approvals -->
    <div id="admin-approvals" class="view">
      <div class="panel">
        <div class="head-row">
          <div>
            <h2>Pending approvals</h2>
            <p class="hint">Weekly KPI reviews and attendance filed by managers land here. Approving a weekly review rebuilds that month's consolidated score.</p>
          </div>
          <button class="btn ghost sm" onclick="renderApprovals()">Refresh</button>
        </div>
        <div id="approvalsArea"></div>
      </div>
      <div class="panel">
        <h2 class="eyebrow">Recently reviewed</h2>
        <div id="approvalsHistory"></div>
      </div>
    </div>

    <!-- Performance -->
    <div id="admin-performance" class="view">
      <div class="subnav" id="perfSubnav">
        <button class="active" data-sub="weekly" onclick="showPerfSection('weekly')">Weekly entry &amp; editing</button>
        <button data-sub="monthly" onclick="showPerfSection('monthly')">Monthly consolidation</button>
        <button data-sub="scoreboard" onclick="showPerfSection('scoreboard')">Company scoreboard</button>
      </div>

      <div id="perf-weekly" class="view active">
        <div class="panel controls">
          <h2>Weekly score entry</h2>
          <p class="hint">Anything you save here is approved immediately. Use it to add a missing week or correct a manager's numbers.</p>
          <div class="form-grid">
            <div class="field"><label>Employee</label><select id="admWkEmp" onchange="renderWeeklyForm('admin')"></select></div>
            <div class="field"><label>Month</label><input id="admWkMonth" type="month" onchange="renderWeeklyForm('admin')"></div>
            <div class="field"><label>Week</label><select id="admWkWeek" onchange="renderWeeklyForm('admin')"></select></div>
          </div>
          <div id="admWeeklyForm"></div>
        </div>
        <div id="admWeeklyHistory"></div>
      </div>

      <div id="perf-monthly" class="view">
        <div class="panel controls">
          <h2>Monthly consolidated score</h2>
          <p class="hint">The month's score is the average of its approved weeks. You can rebuild it from the weeks, or override it by hand when a week is missing.</p>
          <div class="form-grid">
            <div class="field"><label>Employee</label><select id="admMoEmp" onchange="renderMonthlyPanel()"></select></div>
            <div class="field"><label>Month</label><input id="admMoMonth" type="month" onchange="renderMonthlyPanel()"></div>
          </div>
          <div id="admMonthlyArea"></div>
        </div>
        <div id="admMonthlyHistory"></div>
      </div>

      <div id="perf-scoreboard" class="view">
        <div class="panel">
          <div class="head-row">
            <div>
              <h2>Company scoreboard</h2>
              <p class="hint">Latest consolidated score per employee, and how the company average has moved.</p>
            </div>
            <div class="field" style="width:170px;"><label>Month</label><input id="sbMonth" type="month" onchange="renderScoreboard()"></div>
          </div>
          <div id="scoreboardArea"></div>
        </div>
      </div>
    </div>

    <!-- EOD & Tasks -->
    <div id="admin-eod" class="view">
      <div class="subnav" id="eodSubnav">
        <button class="active" data-sub="log" onclick="showEodSection('log')">Daily log</button>
        <button data-sub="compliance" onclick="showEodSection('compliance')">Compliance &amp; result</button>
        <button data-sub="policy" onclick="showEodSection('policy')">EOD policy</button>
      </div>

      <div id="eod-log" class="view active">
        <div class="panel controls">
          <div class="head-row">
            <div>
              <h2>Daily work log</h2>
              <p class="hint">Every EOD filed for a date, with the tasks assigned against it. You can edit or file an EOD on anyone's behalf.</p>
            </div>
            <div class="field" style="width:180px;"><label>Date</label><input id="admEodDate" type="date" onchange="renderAdminEodLog()"></div>
          </div>
          <div id="admEodLogArea"></div>
        </div>
      </div>

      <div id="eod-compliance" class="view">
        <div class="panel">
          <div class="head-row">
            <div>
              <h2>EOD result for the month</h2>
              <p class="hint">On-time filing and task completion combine into the EOD discipline score, which carries its own weight in the monthly score and therefore in performance-linked pay.</p>
            </div>
            <div class="field" style="width:180px;"><label>Month</label><input id="admEodMonth" type="month" onchange="renderEodCompliance()"></div>
          </div>
          <div id="admEodComplianceArea"></div>
        </div>
      </div>

      <div id="eod-policy" class="view">
        <div class="panel controls">
          <h2>EOD template &amp; deadline</h2>
          <p class="hint">These settings build the pre-filled time slots employees fill in, and decide when an EOD counts as late.</p>
          <div class="form-grid">
            <div class="field"><label>Shift starts</label><input id="eodStart" type="time" value="09:30"></div>
            <div class="field"><label>Shift ends</label><input id="eodEnd" type="time" value="18:30"></div>
            <div class="field"><label>Slot length (minutes)</label>
              <select id="eodSlot"><option value="60">60</option><option value="90">90</option><option value="120">120</option><option value="180">180</option></select>
              <small>A 9:30–18:30 shift at 120 minutes gives 5 slots.</small>
            </div>
            <div class="field"><label>Submit by</label><input id="eodCutoff" type="time" value="23:00">
              <small>Anything filed after this on the same day counts as late.</small>
            </div>
            <div class="field"><label>Working days</label>
              <select id="eodWorkWeek">
                <option value="mon-sat">Monday to Saturday</option>
                <option value="mon-fri">Monday to Friday</option>
                <option value="all">Every day</option>
              </select>
            </div>
            <div class="field"><label>On-time filing weight</label><input id="eodOnTimeW" type="number" min="0" max="100" value="50">
              <small>The rest of the EOD score comes from task completion.</small>
            </div>
          </div>
          <div class="divider"></div>
          <h2>Work categories</h2>
          <p class="hint">These fill the category dropdown on each EOD slot. One per line.</p>
          <div class="field"><label>Categories</label><textarea id="eodCategories" style="min-height:120px;"></textarea></div>
          <div class="actions"><button class="btn primary" onclick="saveEodPolicy()">Save EOD policy</button></div>
        </div>
      </div>
    </div>

    <!-- Attendance -->
    <div id="admin-attendance" class="view">
      <div class="panel controls">
        <h2>Attendance register</h2>
        <p class="hint">Saved here it is approved straight away. Approved attendance feeds days worked, OT hours and the attendance component of the monthly score.</p>
        <div class="form-grid">
          <div class="field"><label>Employee</label><select id="admAtEmp" onchange="renderAttendanceForm('admin')"></select></div>
          <div class="field"><label>Month</label><input id="admAtMonth" type="month" onchange="renderAttendanceForm('admin')"></div>
        </div>
        <div id="admAttendanceForm"></div>
      </div>
      <div id="admAttendanceHistory"></div>
    </div>

    <!-- Add / Edit employee -->
    <div id="admin-addedit" class="view">
      <div class="panel controls">
        <h2 id="formTitle">Add employee</h2>
        <p class="hint">The Employee ID and password below are what this person uses to sign in — no email or OTP needed.</p>
        <div class="photo-row">
          <div class="photo-preview" id="photoPreview">No photo</div>
          <div><input type="file" id="photoInput" accept="image/*" onchange="handlePhoto(event)"></div>
        </div>
        <div class="form-grid">
          <div class="field"><label>Employee name</label><input id="f_name"></div>
          <div class="field"><label>Employee ID (sign-in)</label><input id="f_id" placeholder="e.g. EMP001" style="text-transform:uppercase;"></div>
          <div class="field" id="f_passwordField"><label>Password</label><input id="f_password" type="password" autocomplete="new-password" placeholder="At least 8 characters">
            <small id="f_passwordHint">Required when adding a new employee.</small></div>
          <div class="field"><label>Email (optional, notifications only)</label><input id="f_email" type="email" placeholder="name@company.com"></div>
          <div class="field"><label>Mobile number (contact only)</label><input id="f_mobile" maxlength="10" inputmode="numeric" placeholder="10-digit"></div>
          <div class="field" id="f_activeField" style="display:none;"><label>Account status</label>
            <select id="f_active" onchange="toggleEmployeeActive()"><option value="yes">Active — can sign in</option><option value="no">Deactivated — sign-in blocked</option></select></div>
          <div class="field"><label>Role (drives KPIs)</label>
            <select id="f_role"></select>
            <small>Set up roles and their KRAs under Roles &amp; KPIs.</small>
          </div>
          <div class="field"><label>Reporting manager</label>
            <select id="f_manager"></select>
            <small>Decides whose weekly reviews and attendance this person appears in.</small>
          </div>
          <div class="field"><label>Designation</label><input id="f_designation" value="Production Manager"></div>
          <div class="field"><label>Department</label><input id="f_department" value="Production"></div>
          <div class="field"><label>Work location</label>
            <select id="f_workLoc"><option>Office</option><option>Site</option><option>Office + Site</option></select>
          </div>
          <div class="field"><label>Date of joining</label><input id="f_doj" type="date"></div>
          <div class="field"><label>Date of birth</label><input id="f_dob" type="date">
            <small>Drives the birthday list everyone can see.</small></div>
          <div class="field"><label>Employment type</label>
            <select id="f_empType" onchange="onEmpTypeChange()">
              <option value="fulltime">Full-time (monthly salary)</option>
              <option value="hybrid">Hybrid / per-day</option>
            </select>
            <small>Per-day staff are paid for days worked, with no paid leave.</small></div>
          <div class="field" id="dayRateField"><label>Day rate (₹)</label><input id="f_dayRate" type="number" min="0" oninput="updateGrossPreview()"></div>
          <div class="field"><label>PAN</label><input id="f_pan"></div>
          <div class="field"><label>UAN / PF no.</label><input id="f_uan"></div>
          <div class="field"><label>ESI no.</label><input id="f_esiNo"></div>
          <div class="field"><label>Bank A/c no.</label><input id="f_bankAc"></div>
          <div class="field"><label>Bank name / IFSC</label><input id="f_bankName"></div>
        </div>

        <div class="divider"></div>
        <h2>Salary structure (₹ / month)</h2>
        <p class="hint">Each component is set per employee — nothing is auto-split. Under the Code on Wages, basic should be at least half of fixed remuneration, or PF gets computed on that half anyway.</p>
        <div class="form-grid">
          <div class="field"><label>Basic pay</label><input id="f_basic" type="number" value="12000" oninput="updateGrossPreview()"></div>
          <div class="field"><label>HRA</label><input id="f_hra" type="number" value="6000" oninput="updateGrossPreview()"></div>
          <div class="field"><label>Conveyance</label><input id="f_conveyance" type="number" value="1600" oninput="updateGrossPreview()"></div>
          <div class="field"><label>Medical</label><input id="f_medical" type="number" value="1250" oninput="updateGrossPreview()"></div>
          <div class="field"><label>Special allowance</label><input id="f_special" type="number" value="0" oninput="updateGrossPreview()"></div>
          <div class="field"><label>Other allowance</label><input id="f_otherAllow" type="number" value="0" oninput="updateGrossPreview()"></div>
          <div class="field"><label>Variable base (performance-linked)</label><input id="f_varBase" type="number" value="8000" oninput="updateGrossPreview()">
            <small>Paid in proportion to the month's final score.</small>
          </div>
          <div class="field"><label>Gross target</label><input id="f_grossPreview" disabled></div>
          <div class="field"><label>Annual CTC (₹, optional)</label><input id="f_ctc" type="number"></div>
        </div>

        <div class="divider"></div>
        <h2>Incentives &amp; reimbursements</h2>
        <p class="hint">Switch these off for anyone who shouldn't receive them — the tabs disappear from their portal.</p>
        <div class="form-grid">
          <div class="field"><label>Incentives</label>
            <select id="f_incEnabled"><option value="yes">Enabled</option><option value="no">Disabled</option></select></div>
          <div class="field"><label>Reimbursements</label>
            <select id="f_reimbEnabled"><option value="yes">Enabled</option><option value="no">Disabled</option></select></div>
          <div class="field span2"><label>Incentive types this person is eligible for</label>
            <select id="f_incTypes" multiple size="5"></select>
            <small>Leave empty to allow every active type.</small></div>
        </div>

        <div class="divider"></div>
        <h2>Deductions (₹ / month)</h2>
        <p class="hint">PF (12% of basic) and ESI (0.75% of gross, where applicable) are calculated on the payslip.</p>
        <div class="form-grid">
          <div class="field"><label>Professional tax</label><input id="f_pt" type="number" value="200"></div>
          <div class="field"><label>TDS</label><input id="f_tds" type="number" value="0"></div>
          <div class="field"><label>Other deductions</label><input id="f_otherDed" type="number" value="0"></div>
          <div class="field"><label>PF applicable</label>
            <select id="f_pfOn"><option value="yes">Yes — 12% of basic</option><option value="no">No</option></select></div>
          <div class="field"><label>ESI applicable</label>
            <select id="f_esiOn"><option value="yes">Yes — where gross ≤ ₹21,000</option><option value="no">No</option></select></div>
          <div class="field"><label>PF wage ceiling</label>
            <select id="f_pfCeiling"><option value="yes">Apply the ₹15,000 ceiling</option><option value="no">PF on full wages</option></select>
            <small>Most employers cap PF at ₹15,000 (₹1,800 a month).</small></div>
        </div>
        <div class="note" id="wageRuleCheck" style="margin-top:16px;"></div>

        <div class="actions">
          <button class="btn primary" onclick="saveEmployee()">Save employee</button>
          <button class="btn ghost" onclick="showAdminTab('directory')">Cancel</button>
        </div>
      </div>
    </div>

    <!-- Roles & KPIs -->
    <div id="admin-roles" class="view">
      <div class="panel controls">
        <h2>Score weighting</h2>
        <p class="hint">Final score /100 = KPI × w1 + behaviour × w2 + attendance × w3 + EOD discipline × w4. The four must total 100%. Give the EOD weight a value to make daily reporting count toward pay.</p>
        <div class="weight-line">
          <div class="field"><label>KPI weight</label><input id="gw_kpi" type="number" value="70" oninput="renderGlobalWeightCheck()"></div>
          <div class="eq">+</div>
          <div class="field"><label>Behaviour weight</label><input id="gw_behaviour" type="number" value="20" oninput="renderGlobalWeightCheck()"></div>
          <div class="eq">+</div>
          <div class="field"><label>Attendance weight</label><input id="gw_attendance" type="number" value="10" oninput="renderGlobalWeightCheck()"></div>
          <div class="eq">+</div>
          <div class="field"><label>EOD &amp; task weight</label><input id="gw_eod" type="number" value="0" oninput="renderGlobalWeightCheck()"></div>
          <div class="eq">=</div>
          <div id="globalWeightCheck" class="wt ok">100%</div>
        </div>
        <div class="actions"><button class="btn primary" onclick="saveGlobalWeights()">Save weighting</button></div>
      </div>
      <div class="panel">
        <div class="head-row">
          <div>
            <h2>Roles &amp; KRAs</h2>
            <p class="hint" id="rolesHint">List each job's KRAs with a weight — they must total 100% inside a role. Weekly and monthly scoring pull this list automatically.</p>
          </div>
          <button class="btn primary sm" onclick="addRole()">+ Add role</button>
        </div>
        <div id="rolesList"></div>
      </div>
    </div>

    <!-- Managers & Access -->
    <div id="admin-access" class="view">
      <div class="panel controls">
        <h2>HR sign-in email</h2>
        <p class="hint">There is no password — HR signs in with this email plus a one-time code sent to it, the same way managers and employees do. Change it any time; you'll need to sign back in with the new address afterward.</p>
        <div class="form-grid">
          <div class="field"><label>HR sign-in email</label><input id="adminSignInEmail" type="email" placeholder="hr@company.com"></div>
        </div>
        <div class="actions">
          <button class="btn primary" onclick="saveAdminEmail()">Save sign-in email</button>
          <button class="btn ghost" onclick="downloadBackup()">Download a backup</button>
        </div>
        <p class="hint" style="margin:12px 0 0;">The backup is a JSON file of every record in the database. Keep one off-site.</p>
      </div>
      <div class="panel">
        <div class="head-row">
          <div>
            <h2>Mail delivery log</h2>
            <p class="hint">Every sign-in code, password reset code, and new-manager notice the portal has tried to send. The code itself is never shown here — only whether delivery succeeded.</p>
          </div>
          <button class="btn ghost sm" onclick="renderMailLog()">Refresh</button>
        </div>
        <div id="mailLogArea"></div>
      </div>
      <div class="panel">
        <div class="head-row">
          <div>
            <h2>Managers</h2>
            <p class="hint">Managers file weekly KPI reviews and attendance for their team. Nothing they submit counts until you approve it.</p>
          </div>
          <button class="btn primary sm" onclick="newManager()">+ Add manager</button>
        </div>
        <div id="managersList"></div>
      </div>
      <div class="panel" id="managerFormPanel" style="display:none;">
        <h2 id="mgrFormTitle">Add manager</h2>
        <div class="form-grid">
          <div class="field"><label>Name</label><input id="m_name"></div>
          <div class="field" id="m_empIdField"><label>Employee ID (sign-in)</label><input id="m_empId" placeholder="e.g. MGR001" style="text-transform:uppercase;"></div>
          <div class="field"><label>Password</label><input id="m_password" type="password" autocomplete="new-password" placeholder="At least 8 characters">
            <small id="m_passwordHint">Required when adding a new manager.</small></div>
          <div class="field"><label>Email (optional, notifications only)</label><input id="m_email" type="email" placeholder="name@company.com"></div>
          <div class="field" id="m_activeField" style="display:none;"><label>Account status</label>
            <select id="m_active" onchange="toggleManagerActive()"><option value="yes">Active — can sign in</option><option value="no">Deactivated — sign-in blocked</option></select></div>
          <div class="field"><label>Department</label><input id="m_dept" placeholder="e.g. Production"></div>
          <div class="field span2"><label>Team members</label>
            <select id="m_team" multiple size="6"></select>
            <small>Leave empty to give this manager everyone in their department. Hold Ctrl / Cmd to pick several.</small>
          </div>
        </div>
        <div class="actions">
          <button class="btn primary" onclick="saveManager()">Save manager</button>
          <button class="btn ghost" onclick="cancelManagerForm()">Cancel</button>
        </div>
      </div>
    </div>

    <!-- Leave & OT -->
    <div id="admin-leaveOT" class="view">
      <div class="panel controls">
        <h2>Overtime settings</h2>
        <p class="hint">Hourly rate = fixed salary ÷ working days per month ÷ working hours per day. OT pay = OT hours × hourly rate × multiplier.</p>
        <div class="form-grid">
          <div class="field"><label>OT multiplier</label><input id="ot_multiplier" type="number" step="0.1" value="1.5"></div>
          <div class="field"><label>Working hours / day</label><input id="ot_hoursPerDay" type="number" step="0.5" value="8"></div>
          <div class="field"><label>Working days / month</label><input id="ot_daysPerMonth" type="number" step="1" value="26"></div>
        </div>
        <div class="actions"><button class="btn primary" onclick="saveOtSettings()">Save OT settings</button></div>
      </div>
      <div class="panel">
        <div class="head-row">
          <div>
            <h2>Leave policy</h2>
            <p class="hint">Set the entitlement per year or per month. "Hours" is for short permissions, "half-day" always consumes 0.5 day, "date range" is a normal multi-day leave. Unpaid types always count as loss of pay.</p>
          </div>
          <button class="btn primary sm" onclick="addLeaveType()">+ Add type</button>
        </div>
        <div class="leave-row" style="border-bottom:2px solid var(--ink);padding-bottom:8px;">
          <div class="ch">Leave type</div><div class="ch">Period</div><div class="ch">Quota</div><div class="ch">Mode</div><div class="ch">Paid?</div><div></div>
        </div>
        <div id="leaveTypesList"></div>
      </div>
    </div>

    <!-- Incentives & claims -->
    <div id="admin-extras" class="view">
      <div class="subnav" id="extrasSubnav">
        <button class="active" data-sub="grant" onclick="showExtrasSection('grant')">Award incentive</button>
        <button data-sub="pending" onclick="showExtrasSection('pending')">Manager proposals<span class="badge" id="incPendBadge" style="display:none;">0</span></button>
        <button data-sub="claims" onclick="showExtrasSection('claims')">Reimbursement claims</button>
        <button data-sub="types" onclick="showExtrasSection('types')">Types &amp; rules</button>
      </div>

      <div id="extras-grant" class="view active">
        <div class="panel controls">
          <h2>Award an incentive</h2>
          <p class="hint">Incentives are recorded against a month and appear on that month's payslip once you publish it.</p>
          <div class="form-grid">
            <div class="field"><label>Employee</label><select id="inc_emp" onchange="renderIncentiveForm()"></select></div>
            <div class="field"><label>Month</label><input id="inc_month" type="month" onchange="renderIncentiveForm()"></div>
            <div class="field"><label>Incentive type</label><select id="inc_type" onchange="onIncentiveTypeChange()"></select></div>
            <div class="field"><label>Amount (₹)</label><input id="inc_amount" type="number" min="0" step="1"></div>
            <div class="field span2"><label>Note (visible to the employee)</label><input id="inc_note" placeholder="e.g. Job #4412 delivered two days early"></div>
          </div>
          <div class="actions">
            <button class="btn red" onclick="grantIncentive('publish')">Record &amp; publish to payslip</button>
            <button class="btn ghost" onclick="grantIncentive('draft')">Save as draft</button>
          </div>
          <p class="hint" style="margin:12px 0 0;">Published incentives are added to <b>variable pay</b> on that month's payslip. A draft is recorded but pays nothing until you publish it.</p>
          <div id="incentiveFormArea"></div>
        </div>
        <div id="incentiveHistory"></div>
      </div>

      <div id="extras-pending" class="view">
        <div class="panel">
          <div class="head-row">
            <div>
              <h2>Incentives proposed by managers</h2>
              <p class="hint">Nothing here reaches a payslip until you publish it.</p>
            </div>
            <button class="btn ghost sm" onclick="renderPendingIncentives()">Refresh</button>
          </div>
          <div id="pendingIncentivesArea"></div>
        </div>
      </div>

      <div id="extras-claims" class="view">
        <div class="panel">
          <div class="head-row">
            <div>
              <h2>Reimbursement claims</h2>
              <p class="hint">Approve a claim and set which month it is paid in — it lands on that payslip as a non-taxable line.</p>
            </div>
            <button class="btn ghost sm" onclick="renderClaimsAdmin()">Refresh</button>
          </div>
          <div id="claimsAdminArea"></div>
        </div>
      </div>

      <div id="extras-types" class="view">
        <div class="panel">
          <div class="head-row">
            <div>
              <h2>Incentive types</h2>
              <p class="hint">Define what the company pays incentives for. Turn a type off to retire it without losing past records.</p>
            </div>
            <button class="btn primary sm" onclick="addIncentiveType()">+ Add type</button>
          </div>
          <div id="incentiveTypesList"></div>
        </div>
        <div class="panel">
          <div class="head-row">
            <div>
              <h2>Reimbursement categories</h2>
              <p class="hint">What employees can claim, and the monthly ceiling on each.</p>
            </div>
            <button class="btn primary sm" onclick="addReimbType()">+ Add category</button>
          </div>
          <div id="reimbTypesList"></div>
        </div>
      </div>
    </div>

    <!-- Company: calendar, notices, people dates -->
    <div id="admin-company" class="view">
      <div class="subnav" id="companySubnav">
        <button class="active" data-sub="notices" onclick="showCompanySection('notices')">Notices &amp; news</button>
        <button data-sub="calendar" onclick="showCompanySection('calendar')">Holiday calendar</button>
        <button data-sub="people" onclick="showCompanySection('people')">Birthdays &amp; anniversaries</button>
      </div>

      <div id="company-notices" class="view active">
        <div class="panel controls">
          <h2>Post a notice</h2>
          <p class="hint">Notices show on the home page. Give one a future date and it sits under "coming up" until that day.</p>
          <div class="form-grid">
            <div class="field span2"><label>Headline</label><input id="nt_title" placeholder="e.g. Diwali holiday schedule"></div>
            <div class="field"><label>Date</label><input id="nt_date" type="date"></div>
            <div class="field"><label>Show until</label><input id="nt_until" type="date"><small>Leave blank to keep it in the archive.</small></div>
            <div class="field"><label>Audience</label><select id="nt_audience"><option value="all">Everyone</option><option value="dept">One department</option></select></div>
            <div class="field"><label>Department</label><input id="nt_dept" placeholder="e.g. Production"></div>
            <div class="field"><label>Priority</label><select id="nt_priority"><option>Normal</option><option>Important</option></select></div>
            <div class="field span2"><label>Message</label><textarea id="nt_body"></textarea></div>
          </div>
          <div class="actions"><button class="btn primary" onclick="postNotice('admin')">Post notice</button></div>
        </div>
        <div id="noticesAdminArea"></div>
      </div>

      <div id="company-calendar" class="view">
        <div class="panel controls">
          <h2>Holiday calendar</h2>
          <p class="hint">Declared holidays are excluded from expected EOD days and from the working-day count.</p>
          <div class="form-grid">
            <div class="field"><label>Date</label><input id="hol_date" type="date"></div>
            <div class="field"><label>Occasion</label><input id="hol_name" placeholder="e.g. Onam"></div>
            <div class="field"><label>Type</label>
              <select id="hol_type"><option>Public holiday</option><option>Optional holiday</option><option>Company event</option></select>
            </div>
          </div>
          <div class="actions"><button class="btn primary" onclick="addHoliday()">Add to calendar</button></div>
        </div>
        <div class="panel">
          <div class="head-row">
            <div><h2>Calendar</h2><p class="hint">Sorted by date. Optional holidays and events don't affect pay or EOD expectations.</p></div>
            <div class="field" style="width:130px;"><label>Year</label><input id="hol_year" type="number" onchange="renderHolidays()"></div>
          </div>
          <div id="holidaysList"></div>
        </div>
      </div>

      <div id="company-people" class="view">
        <div class="panel">
          <div class="head-row">
            <div><h2>Birthdays &amp; work anniversaries</h2><p class="hint">Built from each employee's date of birth and date of joining.</p></div>
            <div class="field" style="width:180px;"><label>Month</label><input id="peopleMonth" type="month" onchange="renderPeopleDates()"></div>
          </div>
          <div id="peopleDatesArea"></div>
        </div>
      </div>
    </div>

    <!-- Payslip -->
    <div id="admin-payslip" class="view">
      <div class="panel controls">
        <h2>Payslip generator</h2>
        <p class="hint">Days worked and OT hours are pulled from approved attendance. Loss of pay is suggested from approved unpaid leave and any leave beyond balance — both stay editable. Nothing reaches the employee until you publish.</p>
        <div class="form-grid">
          <div class="field"><label>Employee</label><select id="selectEmployeeSlip" onchange="fillPayslipDefaults()"></select></div>
          <div class="field"><label>Pay period</label><input id="ps_month" type="month" onchange="fillPayslipDefaults()"></div>
          <div class="field"><label>Days worked / total</label><input id="ps_days" placeholder="e.g. 26/26"></div>
          <div class="field"><label>Performance score to use</label><select id="ps_scoreSource"></select></div>
          <div class="field"><label>OT hours</label><input id="ps_ot" type="number" step="0.5" value="0"></div>
          <div class="field"><label>Loss of pay (₹) <span id="ps_lopAuto" style="font-weight:500;color:var(--muted);text-transform:none;letter-spacing:0;"></span></label><input id="ps_lop" type="number" value="0"></div>
        </div>
        <div class="actions">
          <button class="btn primary" onclick="generatePayslip(false)">Preview</button>
          <button class="btn red" onclick="generatePayslip(true)">Publish to employee</button>
          <button class="btn ghost" onclick="window.print()">Print / save as PDF</button>
        </div>
      </div>
      <div id="payslipResult"></div>
    </div>

    <!-- CTC -->
    <div id="admin-ctc" class="view">
      <div class="panel controls">
        <h2>CTC calculator</h2>
        <div class="form-grid">
          <div class="field"><label>Employee</label><select id="selectEmployeeCtc" onchange="fillCtcDefaults()"></select></div>
          <div class="field"><label>Annual CTC (₹)</label><input id="ctc_amount" type="number" value="240000"></div>
          <div class="field"><label>Basic as % of gross</label><input id="ctc_basicPct" type="number" value="50" min="30" max="70">
            <small>50% or more keeps the structure within the Code on Wages.</small></div>
          <div class="field"><label>Statutory bonus (% of basic)</label><input id="ctc_bonusPct" type="number" value="8.33" step="0.01"></div>
          <div class="field"><label>Insurance / other benefits (₹/yr)</label><input id="ctc_insurance" type="number" value="0"></div>
        </div>
        <div class="actions">
          <button class="btn primary" onclick="generateCtc()">Calculate</button>
          <button class="btn ghost" onclick="window.print()">Print / save as PDF</button>
        </div>
      </div>
      <div id="ctcResult"></div>
    </div>

    <!-- Requests -->
    <div id="admin-requests" class="view">
      <div class="panel">
        <h2>Leave requests</h2>
        <div id="allLeaveList" class="list"></div>
      </div>
      <div class="panel">
        <h2>Support tickets</h2>
        <div id="allSupportList" class="list"></div>
      </div>
    </div>
  </div>

</div>

<div class="toast-wrap" id="toastWrap"></div>

<div id="changePasswordOverlay" style="display:none;position:fixed;inset:0;background:rgba(23,22,26,.45);z-index:300;align-items:center;justify-content:center;padding:20px;">
  <div class="panel auth-card" style="margin:0;max-width:380px;width:100%;">
    <h2>Change password</h2>
    <div class="field" style="margin-bottom:12px;"><label>Current password</label><input id="cpOld" type="password" autocomplete="current-password"></div>
    <div class="field" style="margin-bottom:12px;"><label>New password</label><input id="cpNew" type="password" autocomplete="new-password" placeholder="At least 8 characters"></div>
    <div class="field"><label>Confirm new password</label><input id="cpNew2" type="password" autocomplete="new-password"></div>
    <div class="actions">
      <button class="btn primary" onclick="submitChangePassword()">Update password</button>
      <button class="btn ghost" onclick="closeChangePassword()">Cancel</button>
    </div>
    <div class="msg" id="cpMsg"></div>
  </div>
</div>

`;

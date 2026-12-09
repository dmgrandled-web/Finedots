<?php
/* FineDots Employee Portal — API router */

require_once __DIR__ . '/config.php';
date_default_timezone_set(TIMEZONE);
if(DEBUG_ERRORS){ ini_set('display_errors','1'); error_reporting(E_ALL); }
else { ini_set('display_errors','0'); }

/* ---------------------------------------------------------------------
   Safety net: no matter what goes wrong below — a missing file, a class
   that failed to load, any uncaught error — this API always answers with
   valid JSON, never a raw PHP error page. A raw error page is what makes
   the frontend show "the server sent something unexpected"; this closes
   that off at the root instead of chasing each individual cause. */
function jsonCrashOut($message, $detail = null){
  if($detail !== null) error_log('FineDots Portal API fatal error: ' . $detail);
  if(!headers_sent()){
    http_response_code(500);
    header('Content-Type: application/json; charset=utf-8');
  }
  echo json_encode([
    'ok' => false,
    'error' => 'server_error',
    'message' => $message,
    'detail' => null,
    'hint' => 'Please try again later.',
  ], JSON_UNESCAPED_UNICODE);
}
set_exception_handler(function($e){
  portalLogException('unhandled Portal API exception', $e);
  jsonCrashOut('The server hit an unexpected error while handling that request.');
});
register_shutdown_function(function(){
  $err = error_get_last();
  if($err && in_array($err['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR], true)){
    if(!headers_sent()){
      http_response_code(500);
      header('Content-Type: application/json; charset=utf-8');
    }
    // A fatal error may have already printed its own HTML before we get here
    // (some PHP configurations can't fully suppress that) — ob_clean removes
    // any of that output so only our JSON reaches the browser.
    if(ob_get_length() !== false) @ob_clean();
    jsonCrashOut('The server hit a fatal error while handling that request.', $err['message'] . ' in ' . $err['file'] . ':' . $err['line']);
  }
});
ob_start();

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/merge.php';
require_once __DIR__ . '/mailer.php';
require_once __DIR__ . '/blog-comments.php';

if(ALLOW_ORIGIN){
  header('Access-Control-Allow-Origin: ' . ALLOW_ORIGIN);
  header('Access-Control-Allow-Credentials: true');
  header('Access-Control-Allow-Headers: Content-Type, X-CSRF-Token, X-Session-Token');
}
if(($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS'){ http_response_code(204); exit; }

$path = trim($_GET['path'] ?? '', '/');

if(str_starts_with($path, 'newsletter/') || str_starts_with($path, 'admin/newsletter/')){
  ini_set('display_errors', '0');
  error_reporting(E_ALL);
}

function newsletterApiRequirePost(){
  if(($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST'){
    header('Allow: POST');
    fail('method_not_allowed', 'Use POST to submit this request.', 405);
  }
  $contentType = strtolower(trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0]));
  if($contentType !== 'application/json'){
    fail('unsupported_content_type', 'Submit this request as JSON.', 415);
  }
  $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
  if($origin !== ''){
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
      || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $expectedScheme = $https ? 'https' : 'http';
    $expected = parse_url($expectedScheme . '://' . ($_SERVER['HTTP_HOST'] ?? ''));
    $received = parse_url($origin);
    $expectedPort = $expected['port'] ?? ($expectedScheme === 'https' ? 443 : 80);
    $receivedScheme = strtolower($received['scheme'] ?? '');
    $receivedPort = $received['port'] ?? ($receivedScheme === 'https' ? 443 : 80);
    if(!$expected || !$received
      || $receivedScheme !== $expectedScheme
      || strtolower($received['host'] ?? '') !== strtolower($expected['host'] ?? '')
      || $receivedPort !== $expectedPort){
      fail('cross_origin_request', 'This request could not be verified.', 403);
    }
  }
}

function newsletterApiRequireRateLimit($key, $maximum){
  try{
    if(!rateLimit($key, $maximum, 900)){
      fail('rate_limited', 'Too many attempts. Please try again later.', 429);
    }
  }catch(PDOException $e){
    portalLogException('newsletter rate-limit check failed', $e);
    fail('newsletter_unavailable', 'Newsletter service is temporarily unavailable. Please try again later.', 503);
  }
}

function newsletterApiValidateSubscription(){
  newsletterApiRequirePost();
  $payload = body(true);
  $honeypot = $payload['website'] ?? '';
  if(!is_string($honeypot) || trim($honeypot) !== ''){
    fail('invalid_request', 'Unable to process this request.', 400);
  }
  $emailInput = $payload['email'] ?? '';
  if(!is_string($emailInput)){
    fail('invalid_email', 'Please enter a valid email address.', 422);
  }
  $email = normEmail($emailInput);
  if(strlen($email) > 254 || !validEmail($email)){
    fail('invalid_email', 'Please enter a valid email address.', 422);
  }
  if(($payload['consent'] ?? false) !== true){
    fail('consent_required', 'Please confirm your newsletter subscription.', 422);
  }
  return $email;
}

function newsletterApiValidateUnsubscribeToken(){
  newsletterApiRequirePost();
  $payload = body(true);
  $tokenInput = $payload['token'] ?? '';
  $token = is_string($tokenInput) ? strtolower(trim($tokenInput)) : '';
  if(!preg_match('/^[a-f0-9]{64}$/', $token)){
    fail('invalid_unsubscribe_token', 'This unsubscribe link is invalid or expired.', 404);
  }
  return $token;
}

// The keygen tool has to work BEFORE the setup checks below, since its entire purpose
// is generating the value needed to pass one of those checks (APP_SECRET). It needs no
// database and no config beyond PHP itself, so it's handled first and returns immediately.
if($path === '' && isset($_GET['tool']) && $_GET['tool'] === 'keygen'){
  jsonOut(['ok'=>true, 'secret'=>bin2hex(random_bytes(32))]);
}

$newsletterEmail = null;
$newsletterUnsubscribeToken = null;
if($path === 'newsletter/subscribe'){
  $newsletterEmail = newsletterApiValidateSubscription();
}elseif($path === 'newsletter/unsubscribe'){
  $newsletterUnsubscribeToken = newsletterApiValidateUnsubscribeToken();
}

if(str_starts_with($path, 'newsletter/') || str_starts_with($path, 'admin/newsletter/')){
  try{
    ensureNewsletterSchema();
  }catch(Throwable $e){
    portalLogException('newsletter schema initialization failed', $e);
    fail('newsletter_unavailable', 'Newsletter service is temporarily unavailable. Please try again later.', 503);
  }
}else{
  ensureSchema();
}

if(str_starts_with($path, 'comments/') || str_starts_with($path, 'admin/blog-comments/')){
  blogCommentsDispatch($path);
}

switch($path){

/* =====================  newsletter  ===================== */
case 'newsletter/subscribe':
  newsletterApiRequireRateLimit('newsletter:' . hash('sha256', clientIp()), 8);

  $email = $newsletterEmail;
  $emailHash = hash('sha256', $email);
  $unsubscribeToken = bin2hex(random_bytes(32));
  $unsubscribeTokenHash = hash('sha256', $unsubscribeToken);
  $now = nowMs();
  $pdo = db();
  try{
    $pdo->beginTransaction();
    $lookup = $pdo->prepare('SELECT id, status FROM newsletter_subscribers WHERE email_hash = ?' . (isMysql() ? ' FOR UPDATE' : ''));
    $lookup->execute([$emailHash]);
    $existing = $lookup->fetch();
    if($existing && $existing['status'] === 'subscribed'){
      $pdo->commit();
      fail('duplicate_email', 'You are already subscribed to our newsletter.', 409);
    }
    if($existing){
      $save = $pdo->prepare("UPDATE newsletter_subscribers
        SET email = ?, subscribed_at = ?, consent = 1, consent_at = ?, status = 'subscribed',
            unsubscribed_at = NULL, unsubscribe_token_hash = ?
        WHERE id = ?");
      $save->execute([$email, $now, $now, $unsubscribeTokenHash, $existing['id']]);
    }else{
      $save = $pdo->prepare("INSERT INTO newsletter_subscribers
        (email, email_hash, subscribed_at, consent, consent_at, status, unsubscribe_token_hash)
        VALUES (?, ?, ?, 1, ?, 'subscribed', ?)");
      $save->execute([$email, $emailHash, $now, $now, $unsubscribeTokenHash]);
    }
    $pdo->commit();
  }catch(PDOException $e){
    if($pdo->inTransaction()) $pdo->rollBack();
    try{
      $lookup = $pdo->prepare("SELECT status FROM newsletter_subscribers WHERE email_hash = ?");
      $lookup->execute([$emailHash]);
      $existing = $lookup->fetch();
      if($existing && $existing['status'] === 'subscribed'){
        fail('duplicate_email', 'You are already subscribed to our newsletter.', 409);
      }
    }catch(PDOException $lookupError){
      portalLogException('newsletter duplicate lookup failed', $lookupError);
    }
    portalLogException('newsletter subscription save failed', $e);
    fail('newsletter_unavailable', 'Unable to subscribe right now. Please try again later.', 503);
  }
  ok([
    'message'=>'Thank you for subscribing! Stay tuned for our latest updates.',
    'unsubscribeToken'=>$unsubscribeToken
  ]);

case 'newsletter/unsubscribe':
  newsletterApiRequireRateLimit('newsletter-unsubscribe:' . hash('sha256', clientIp()), 12);
  $token = $newsletterUnsubscribeToken;
  try{
    $tokenHash = hash('sha256', $token);
    $pdo = db();
    $update = $pdo->prepare("UPDATE newsletter_subscribers
      SET status = 'unsubscribed', unsubscribed_at = ?
      WHERE unsubscribe_token_hash = ? AND status = 'subscribed'");
    $update->execute([nowMs(), $tokenHash]);
    if($update->rowCount() === 0){
      $lookup = $pdo->prepare('SELECT id FROM newsletter_subscribers WHERE unsubscribe_token_hash = ?');
      $lookup->execute([$tokenHash]);
      if(!$lookup->fetch()){
        fail('invalid_unsubscribe_token', 'This unsubscribe link is invalid or expired.', 404);
      }
    }
  }catch(PDOException $e){
    portalLogException('newsletter unsubscribe failed', $e);
    fail('newsletter_unavailable', 'Unable to update your subscription right now. Please try again later.', 503);
  }
  ok(['message'=>'You have been unsubscribed from our newsletter.']);

/* =====================  health  ===================== */
case 'health':
  $counts = [];
  // deleted_at IS NULL matches what the app actually shows; the raw table count
  // would include soft-deleted rows and could look confusingly higher.
  $counts['employees'] = (int)db()->query("SELECT COUNT(*) c FROM employees WHERE deleted_at IS NULL")->fetch()['c'];
  $counts['employees_including_deleted'] = (int)db()->query("SELECT COUNT(*) c FROM employees")->fetch()['c'];
  foreach(['managers','users','sessions'] as $t){
    $counts[$t] = (int)db()->query("SELECT COUNT(*) c FROM $t")->fetch()['c'];
  }
  $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
          || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
  ok([
    'status'=>'up', 'driver'=>DB_DRIVER, 'time'=>date('c'), 'counts'=>$counts,
    'configured'=> strlen(APP_SECRET) >= 32,
    'phpVersion'=> PHP_VERSION,
    'httpsDetected'=> $isHttps,
    'cookieWillBeSecure'=> $isHttps,
    'requestScheme'=> ($_SERVER['REQUEST_SCHEME'] ?? ($isHttps?'https':'http')),
    'host'=> $_SERVER['HTTP_HOST'] ?? '',
    'note'=> $counts['employees'] > 0
      ? 'The database has ' . $counts['employees'] . ' employee record(s). If the portal shows 0 after signing in, the problem is in the browser session/login, not in the database — check that you are signed in as the correct role and that api/health\'s "host" above exactly matches the URL you are opening the portal from.'
      : 'The database currently has 0 employee records. If you expected existing data here, verify that this install uses the intended server-side database configuration.'
  ]);

/* =====================  auth  ===================== */
case 'auth/login':
  // One flow for every role: Employee ID + password. No email, no OTP. The ID
  // alone determines the role — the frontend never says which role it thinks it
  // is, and the backend never trusts anything but what is actually in `users`.
  $empId = strtoupper(trim((string)inp('empId','')));
  $password = (string)inp('password','');
  if($empId === '') fail('bad_request','Enter your Employee ID.');
  if(!rateLimit('login:' . clientIp(), 20, 900)) fail('rate_limited','Too many attempts from this connection. Wait a few minutes.',429);

  // Deliberately does NOT filter by active=1 here — an inactive account with the
  // right password needs a different message than a wrong password does, and that
  // distinction is only safe to reveal *after* verifying the password matches
  // (so a guess against a genuinely wrong password still gets the generic reply,
  // never confirming an ID exists at all).
  $q = db()->prepare("SELECT * FROM users WHERE emp_id=?");
  $q->execute([$empId]);
  $u = $q->fetch();
  if(!$u){
    // Same generic response whether the ID doesn't exist or the password is
    // wrong — never confirm which one it was.
    fail('bad_credentials','That Employee ID and password do not match.',401);
  }
  loginGuard($u['uid']);
  if(!$u['pin_hash'] || !password_verify($password, $u['pin_hash'])){
    loginFailed($u['uid']);
    fail('bad_credentials','That Employee ID and password do not match.',401);
  }
  if(!$u['active']){
    // The password was genuinely correct — telling them that plainly, rather than
    // the generic message, is what actually gets this resolved instead of someone
    // assuming they forgot their own password. HR fixes this from Edit → Active.
    fail('account_inactive','Your password is correct, but this account is currently deactivated. Contact HR to reactivate it.',401);
  }

  // Confirm the underlying record (employee/manager) is itself still active —
  // a deactivated employee's login is blocked even if their `users` row survives.
  $name = 'HR Desk';
  if($u['role'] === 'manager'){
    $chk = db()->prepare("SELECT name, active FROM managers WHERE mid=?"); $chk->execute([$u['ref_id']]);
    $row = $chk->fetch();
    if(!$row || !$row['active']) fail('account_inactive','This account has been deactivated. Contact HR.',401);
    $name = $row['name'];
  } elseif($u['role'] === 'employee'){
    $chk = db()->prepare("SELECT name, active FROM employees WHERE id=? AND deleted_at IS NULL"); $chk->execute([$u['ref_id']]);
    $row = $chk->fetch();
    if(!$row || !$row['active']) fail('account_inactive','This account has been deactivated. Contact HR.',401);
    $name = $row['name'];
  }

  loginSucceeded($u['uid']);
  $sess = issueSession($u['uid'], $u['role'], $u['ref_id']);
  audit('login', $u['ref_id'], ['role'=>$u['role'], 'empId'=>$empId]);
  ok(['role'=>$u['role'], 'name'=>$name, 'id'=>$u['ref_id'], 'empId'=>$empId, 'csrf'=>$sess['csrf'], 'token'=>$sess['token']]);

case 'auth/change-password':
  // Any signed-in user changes their own password, given the current one.
  requireCsrf();
  $s = currentSession(true);
  $old = (string)inp('oldPassword','');
  $new = (string)inp('newPassword','');
  if(strlen($new) < 8) fail('weak_password','Use at least 8 characters for the new password.');
  $q = db()->prepare("SELECT pin_hash FROM users WHERE uid=?"); $q->execute([$s['uid']]);
  $row = $q->fetch();
  if(!$row || !password_verify($old, $row['pin_hash'])) fail('bad_credentials','The current password is not right.',401);
  db()->prepare("UPDATE users SET pin_hash=? WHERE uid=?")
      ->execute([password_hash($new, PASSWORD_DEFAULT), $s['uid']]);
  db()->prepare("DELETE FROM sessions WHERE uid=? AND token_hash<>?")
      ->execute([$s['uid'], hash('sha256', $_COOKIE[cookieName()] ?? '')]);
  audit('password_changed', $s['ref_id']);
  ok([]);

case 'admin/reset-password':
  // HR sets anyone's password directly — no old password needed, since HR is
  // already authenticated and authorised to manage every account.
  requireCsrf();
  requireRole('admin');
  $empId = strtoupper(trim((string)inp('empId','')));
  $new = (string)inp('newPassword','');
  if(strlen($new) < 8) fail('weak_password','Use at least 8 characters for the new password.');
  $q = db()->prepare("SELECT uid FROM users WHERE emp_id=?"); $q->execute([$empId]);
  $u = $q->fetch();
  if(!$u) fail('not_found','No account uses that Employee ID.',404);
  db()->prepare("UPDATE users SET pin_hash=?, failed_attempts=0, locked_until=NULL WHERE uid=?")
      ->execute([password_hash($new, PASSWORD_DEFAULT), $u['uid']]);
  db()->prepare("DELETE FROM sessions WHERE uid=?")->execute([$u['uid']]);
  audit('password_reset', $u['uid'], ['by'=>'admin']);
  ok([]);

case 'admin/set-active':
  // Activate/deactivate any account. A deactivated account's session is killed
  // immediately and every future login attempt is refused, even with the right
  // password — checked both in `users` here and again on the employee/manager
  // record itself at login time, in case the two ever disagree.
  requireCsrf();
  requireRole('admin');
  $empId = strtoupper(trim((string)inp('empId','')));
  $activeFlag = inp('active', true) ? 1 : 0;
  $q = db()->prepare("SELECT uid, role, ref_id FROM users WHERE emp_id=?"); $q->execute([$empId]);
  $u = $q->fetch();
  if(!$u) fail('not_found','No account uses that Employee ID.',404);
  db()->prepare("UPDATE users SET active=? WHERE uid=?")->execute([$activeFlag, $u['uid']]);
  if($u['role']==='manager') db()->prepare("UPDATE managers SET active=? WHERE mid=?")->execute([$activeFlag, $u['ref_id']]);
  if($u['role']==='employee') db()->prepare("UPDATE employees SET active=? WHERE id=?")->execute([$activeFlag, $u['ref_id']]);
  if(!$activeFlag) db()->prepare("DELETE FROM sessions WHERE uid=?")->execute([$u['uid']]);
  audit($activeFlag ? 'account_activated' : 'account_deactivated', $u['uid']);
  ok(['active'=>(bool)$activeFlag]);

/* =====================  common  ===================== */

case 'auth/me':
  $s = currentSession(false);
  if(!$s) ok(['authenticated'=>false]);
  $name = 'HR Desk'; $empId = null;
  $q = db()->prepare("SELECT emp_id FROM users WHERE uid=?"); $q->execute([$s['uid']]);
  $empId = $q->fetch()['emp_id'] ?? null;
  if($s['role']==='manager'){
    $q2 = db()->prepare("SELECT name FROM managers WHERE mid=?"); $q2->execute([$s['ref_id']]);
    $name = $q2->fetch()['name'] ?? 'Manager';
  } elseif($s['role']==='employee'){
    $q2 = db()->prepare("SELECT name FROM employees WHERE id=?"); $q2->execute([$s['ref_id']]);
    $name = $q2->fetch()['name'] ?? 'Employee';
  }
  ok(['authenticated'=>true,'role'=>$s['role'],'id'=>$s['ref_id'],'name'=>$name,'csrf'=>$s['csrf'],'empId'=>$empId]);

case 'auth/logout':
  $s = currentSession(false);
  if($s) audit('logout', $s['ref_id'] ?? $s['uid']);
  endSession();
  ok(['loggedOut'=>true]);

/* =====================  bootstrap  ===================== */
case 'bootstrap':
  $s = currentSession(true);
  $pdo = db();
  $ids = visibleEmployeeIds($s);

  $employees = [];
  if($ids){
    $in = implode(',', array_fill(0, count($ids), '?'));
    $q = $pdo->prepare("SELECT * FROM employees WHERE deleted_at IS NULL AND id IN ($in)");
    $q->execute($ids);
    foreach($q->fetchAll() as $r) $employees[$r['id']] = decodeDoc($r);
  }

  // Everyone gets a name-and-dates directory so birthdays and notices work.
  $directory = [];
  $q = $pdo->query("SELECT * FROM employees WHERE deleted_at IS NULL AND active=1");
  foreach($q->fetchAll() as $r) $directory[$r['id']] = directoryEntry($r);

  $settings = [];
  foreach($pdo->query("SELECT * FROM settings")->fetchAll() as $r){
    $settings[$r['skey']] = ['doc'=>json_decode($r['doc'], true), 'v'=>(int)$r['version']];
  }

  $managers = [];
  $mgrRows = $pdo->query("SELECT mid, name, email, dept, team, active, version FROM managers WHERE active=1")->fetchAll();
  $empIdByUid = [];
  if($mgrRows){
    $uidList = array_map(fn($r)=>'mgr:'.$r['mid'], $mgrRows);
    $in = implode(',', array_fill(0, count($uidList), '?'));
    $uq = $pdo->prepare("SELECT uid, emp_id FROM users WHERE uid IN ($in)");
    $uq->execute($uidList);
    foreach($uq->fetchAll() as $ur) $empIdByUid[$ur['uid']] = $ur['emp_id'];
  }
  foreach($mgrRows as $r){
    $m = ['mid'=>$r['mid'],'name'=>$r['name'],'dept'=>$r['dept'],
          'team'=>json_decode($r['team'] ?? '[]', true) ?: [], '_v'=>(int)$r['version']];
    if($s['role'] === 'admin'){ $m['email'] = $r['email']; $m['empId'] = $empIdByUid['mgr:'.$r['mid']] ?? null; }
    $managers[$r['mid']] = $m;
  }

  ok([
    'me'        => ['role'=>$s['role'], 'id'=>$s['ref_id'], 'csrf'=>$s['csrf']],
    'employees' => (object)$employees,
    'directory' => (object)$directory,
    'managers'  => (object)$managers,
    'settings'  => (object)$settings,
    'serverTime'=> nowMs(),
  ]);

/* =====================  employees  ===================== */
case 'employees/save':
  requireCsrf();
  $s = requireRole(['admin','manager','employee']);
  $pdo = db();
  $changed = inp('changed', []);
  $saved = []; $conflicts = []; $notes = [];

  foreach((array)$changed as $item){
    $id  = (string)($item['id'] ?? '');
    $doc = $item['doc'] ?? null;
    $ver = (int)($item['version'] ?? 0);
    if($id === '' || !is_array($doc)) continue;

    $q = $pdo->prepare("SELECT * FROM employees WHERE id=?"); $q->execute([$id]);
    $row = $q->fetch();

    // The "Add employee" form always means a brand-new record; if the ID typed
    // there collides with someone who already exists, this must be refused —
    // never silently treated as an edit of that other person. Reusing an ID by
    // accident is exactly what makes two different employees appear to share
    // one account, with whichever was saved last quietly overwriting the other.
    if($row && !empty($item['isNew'])){
      $notes[] = "$id: that Employee ID already belongs to " . ($row['name'] ?: 'another employee') . " — use a different ID";
      continue;
    }

    if(!$row && $s['role'] !== 'admin'){ $notes[] = "$id: only HR can create records"; continue; }
    if($row && !mayWriteEmployee($s, $id) && !($s['role']==='employee' && $s['ref_id']===$id)){
      $notes[] = "$id: not yours to edit"; continue;
    }

    if(!$row){
      $doc['id'] = $id;
      // Email is optional now — used only for notifications, never for login.
      $email = normEmail($doc['email'] ?? '');
      if($email !== '' && !validEmail($email)){ $notes[] = "$id: that email address does not look valid"; continue; }
      $doc['email'] = $email;
      $password = (string)($item['password'] ?? '');
      if(strlen($password) < 8){ $notes[] = "$id: set a password of at least 8 characters for this employee"; continue; }
      $st = $pdo->prepare("INSERT INTO employees
        (id,name,email,mobile,department,designation,role_name,manager_id,emp_type,dob,doj,active,doc,version,updated_at,updated_by)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,1,?,1,?,?)");
      try{
        $st->execute([$id, $doc['name'] ?? '', ($email ?: null), ($doc['mobile'] ?? '') ?: null, $doc['department'] ?? null,
          $doc['designation'] ?? null, $doc['role'] ?? null, ($doc['managerId'] ?? '') ?: null,
          $doc['empType'] ?? 'fulltime', ($doc['dob'] ?? '') ?: null, ($doc['doj'] ?? '') ?: null,
          json_encode($doc, JSON_UNESCAPED_UNICODE), nowMs(), $s['uid']]);
      }catch(PDOException $ex){
        $reason = isDupIdentity($ex->getMessage()) ? 'that email address is already on another record' : 'could not be saved';
        if(defined('DEBUG_ERRORS') && DEBUG_ERRORS) $reason .= ' (' . $ex->getMessage() . ')';
        $notes[] = "$id: $reason";
        continue;
      }
      // Employee ID (e.g. EMP001) is the employee's own record id — this is what
      // they log in with. The users row is created right here, at creation time,
      // since there is no lazy first-login step any more.
      $uid = 'emp:' . $id;
      $ex2 = $pdo->prepare("SELECT uid FROM users WHERE uid=?"); $ex2->execute([$uid]);
      if(!$ex2->fetch()){
        try{
          $pdo->prepare("INSERT INTO users (uid, role, ref_id, emp_id, email, pin_hash, active, created_at)
                        VALUES (?,?,?,?,?,?,1,?)")
              ->execute([$uid, 'employee', $id, strtoupper($id), ($email ?: null), password_hash($password, PASSWORD_DEFAULT), nowMs()]);
        }catch(PDOException $ex3){
          $notes[] = "$id: employee record saved, but that Employee ID is already used for sign-in by another account";
        }
      }
      audit('employee_create', $id);
      $saved[$id] = 1;
      continue;
    }

    $existing = json_decode($row['doc'], true) ?: [];
    if($ver && (int)$row['version'] !== $ver){
      $conflicts[$id] = decodeDoc($row);      // someone else got there first
      continue;
    }
    $rejected = [];
    $merged = mergeEmployeeDoc($existing, $doc, $s, $rejected);
    foreach($rejected as $r) $notes[] = "$id — $r";
    $merged['id'] = $id;

    if(json_encode($merged) === json_encode($existing)){
      $saved[$id] = (int)$row['version'];   // nothing to write
      continue;
    }
    $emailCheck = normEmail($merged['email'] ?? $row['email'] ?? '');
    if($emailCheck !== '' && !validEmail($emailCheck)){ $notes[] = "$id: that email address does not look valid"; continue; }
    $merged['email'] = $emailCheck;
    // HR resetting this employee's password goes through the same save call,
    // as an admin-only side effect — not stored in `doc`, never in plaintext.
    if($s['role'] === 'admin' && !empty($item['password'])){
      $newPass = (string)$item['password'];
      if(strlen($newPass) < 8){ $notes[] = "$id: the new password should be at least 8 characters"; }
      else{
        $pdo->prepare("UPDATE users SET pin_hash=?, failed_attempts=0, locked_until=NULL WHERE uid=?")
            ->execute([password_hash($newPass, PASSWORD_DEFAULT), 'emp:'.$id]);
        $pdo->prepare("DELETE FROM sessions WHERE uid=?")->execute(['emp:'.$id]);
        audit('password_reset', 'emp:'.$id, ['by'=>'admin']);
      }
    }
    $newVer = (int)$row['version'] + 1;
    $st = $pdo->prepare("UPDATE employees SET name=?, email=?, mobile=?, department=?, designation=?, role_name=?,
        manager_id=?, emp_type=?, dob=?, doj=?, doc=?, version=?, updated_at=?, updated_by=?
        WHERE id=? AND version=?");
    try{
      $st->execute([$merged['name'] ?? '', $emailCheck, ($merged['mobile'] ?? '') ?: null, $merged['department'] ?? null,
        $merged['designation'] ?? null, $merged['role'] ?? null, ($merged['managerId'] ?? '') ?: null,
        $merged['empType'] ?? 'fulltime', ($merged['dob'] ?? '') ?: null, ($merged['doj'] ?? '') ?: null,
        json_encode($merged, JSON_UNESCAPED_UNICODE), $newVer, nowMs(), $s['uid'], $id, (int)$row['version']]);
    }catch(PDOException $ex){
      $reason = isDupIdentity($ex->getMessage()) ? 'that email address is already on another record' : 'could not be saved';
      if(defined('DEBUG_ERRORS') && DEBUG_ERRORS) $reason .= ' (' . $ex->getMessage() . ')';
      $notes[] = "$id: $reason";
      continue;
    }
    if($st->rowCount() === 0){
      $q2 = $pdo->prepare("SELECT * FROM employees WHERE id=?"); $q2->execute([$id]);
      $conflicts[$id] = decodeDoc($q2->fetch());
      continue;
    }
    audit('employee_save', $id, ['by'=>$s['role']]);
    $saved[$id] = $newVer;
  }

  // deletions (HR only, soft)
  foreach((array)inp('deleted', []) as $id){
    if($s['role'] !== 'admin'){ $notes[] = "$id: only HR can remove records"; continue; }
    try{
      $pdo->prepare("UPDATE employees SET deleted_at=?, active=0, email=NULL, mobile=NULL WHERE id=?")->execute([nowMs(), $id]);
      $pdo->prepare("UPDATE users SET active=0 WHERE ref_id=? AND role='employee'")->execute([$id]);
      audit('employee_delete', $id);
    }catch(PDOException $ex){
      // Same pattern as the create/edit paths just above: a real database problem
      // here must come back as a normal, readable note in the JSON response — never
      // as an uncaught exception that turns into a generic crash page.
      $reason = 'could not be removed';
      if(defined('DEBUG_ERRORS') && DEBUG_ERRORS) $reason .= ' (' . $ex->getMessage() . ')';
      $notes[] = "$id: $reason";
    }
  }
  ok(['saved'=>(object)$saved, 'conflicts'=>(object)$conflicts, 'notes'=>$notes, 'serverTime'=>nowMs()]);

/* =====================  settings  ===================== */
case 'settings/save':
  requireCsrf();
  $s = requireRole(['admin','manager']);
  $key = (string)inp('key','');
  $doc = inp('doc', null);
  $ver = (int)inp('version', 0);
  if(!maySettingKey($s, $key)) fail('forbidden','Your account cannot change that setting.',403);
  if(!is_array($doc)) fail('bad_request','Nothing to save.');

  $pdo = db();
  $q = $pdo->prepare("SELECT * FROM settings WHERE skey=?"); $q->execute([$key]);
  $row = $q->fetch();
  if(!$row){
    $pdo->prepare("INSERT INTO settings (skey, doc, version, updated_at, updated_by) VALUES (?,?,1,?,?)")
        ->execute([$key, json_encode($doc, JSON_UNESCAPED_UNICODE), nowMs(), $s['uid']]);
    ok(['version'=>1]);
  }
  if($ver && (int)$row['version'] !== $ver){
    ok(['conflict'=>true, 'doc'=>json_decode($row['doc'], true), 'version'=>(int)$row['version']]);
  }
  $existing = json_decode($row['doc'], true) ?: [];
  if($key === 'companyData') $doc = mergeCompanyData($existing, $doc, $s);
  $newVer = (int)$row['version'] + 1;
  $st = $pdo->prepare("UPDATE settings SET doc=?, version=?, updated_at=?, updated_by=? WHERE skey=? AND version=?");
  $st->execute([json_encode($doc, JSON_UNESCAPED_UNICODE), $newVer, nowMs(), $s['uid'], $key, (int)$row['version']]);
  if($st->rowCount() === 0){
    $q2 = $pdo->prepare("SELECT * FROM settings WHERE skey=?"); $q2->execute([$key]); $r2 = $q2->fetch();
    ok(['conflict'=>true, 'doc'=>json_decode($r2['doc'], true), 'version'=>(int)$r2['version']]);
  }
  audit('settings_save', $key, ['by'=>$s['role']]);
  ok(['version'=>$newVer]);

/* =====================  managers & access  ===================== */
case 'managers/save':
  requireCsrf();
  $s = requireRole('admin');   // HR Admin is the only role that can create or approve managers
  $m = inp('manager', []);
  $editingMid = (string)($m['mid'] ?? '');
  $empId = strtoupper(trim((string)($m['empId'] ?? '')));
  $email = normEmail($m['email'] ?? '');   // optional, notifications only
  if($email !== '' && !validEmail($email)) fail('bad_email','That email address does not look valid.');
  $pdo = db();
  $isNew = ($editingMid === '');

  if($isNew){
    if($empId === '') fail('bad_request','Give this manager an Employee ID, e.g. MGR001.');
    $dup = $pdo->prepare("SELECT uid FROM users WHERE emp_id=?"); $dup->execute([$empId]);
    if($dup->fetch()) fail('duplicate_empid','That Employee ID is already in use.');
    $password = (string)($m['password'] ?? '');
    if(strlen($password) < 8) fail('weak_password','Set a password of at least 8 characters for this manager.');
    $mid = 'm' . bin2hex(random_bytes(6));   // internal key only, never shown or typed by anyone
    $team = json_encode(array_values((array)($m['team'] ?? [])));
    $pdo->prepare("INSERT INTO managers (mid,name,email,dept,team,active,version,updated_at) VALUES (?,?,?,?,?,1,1,?)")
        ->execute([$mid, $m['name'] ?? '', ($email ?: null), $m['dept'] ?? null, $team, nowMs()]);
    $pdo->prepare("INSERT INTO users (uid, role, ref_id, emp_id, email, pin_hash, active, created_at) VALUES (?,?,?,?,?,?,1,?)")
        ->execute(['mgr:'.$mid, 'manager', $mid, $empId, ($email ?: null), password_hash($password, PASSWORD_DEFAULT), nowMs()]);
    audit('manager_save', $mid, ['new'=>true, 'empId'=>$empId]);
    if($email) sendMail($email, 'Your FineDots manager account',
      "Hello {$m['name']},\n\nHR has set up your manager account on the FineDots portal.\n"
      . "Your Employee ID is $empId — sign in with that and the password HR shared with you separately.");
    ok(['mid'=>$mid, 'empId'=>$empId]);
  }

  // Editing an existing manager
  $mid = $editingMid;
  $team = json_encode(array_values((array)($m['team'] ?? [])));
  $pdo->prepare("UPDATE managers SET name=?, email=?, dept=?, team=?, version=version+1, updated_at=? WHERE mid=?")
      ->execute([$m['name'] ?? '', ($email ?: null), $m['dept'] ?? null, $team, nowMs(), $mid]);
  $pdo->prepare("UPDATE users SET email=? WHERE uid=?")->execute([($email ?: null), 'mgr:'.$mid]);

  // A manager upgraded from an older, email-only version of this app has no
  // Employee ID yet and cannot sign in at all until HR assigns one. That is only
  // permitted here as a one-time claim while emp_id is still empty — once set, it
  // cannot be silently changed through this same field again.
  $curRow = $pdo->query("SELECT emp_id FROM users WHERE uid='mgr:".$mid."'")->fetch();
  if($curRow && empty($curRow['emp_id']) && $empId !== ''){
    $dup = $pdo->prepare("SELECT uid FROM users WHERE emp_id=?"); $dup->execute([$empId]);
    if($dup->fetch()) fail('duplicate_empid','That Employee ID is already in use.');
    $pdo->prepare("UPDATE users SET emp_id=? WHERE uid=?")->execute([$empId, 'mgr:'.$mid]);
    audit('empid_assigned', 'mgr:'.$mid, ['empId'=>$empId]);
  }

  if(!empty($m['password'])){
    $newPass = (string)$m['password'];
    if(strlen($newPass) < 8) fail('weak_password','The new password should be at least 8 characters.');
    $pdo->prepare("UPDATE users SET pin_hash=?, failed_attempts=0, locked_until=NULL WHERE uid=?")
        ->execute([password_hash($newPass, PASSWORD_DEFAULT), 'mgr:'.$mid]);
    $pdo->prepare("DELETE FROM sessions WHERE uid=?")->execute(['mgr:'.$mid]);
    audit('password_reset', 'mgr:'.$mid, ['by'=>'admin']);
  }
  audit('manager_save', $mid, ['new'=>false]);
  $curEmpId = $pdo->query("SELECT emp_id FROM users WHERE uid='mgr:".$mid."'")->fetch()['emp_id'] ?? '';
  ok(['mid'=>$mid, 'empId'=>$curEmpId]);

case 'managers/delete':
  requireCsrf();
  requireRole('admin');
  $mid = (string)inp('mid','');
  db()->prepare("UPDATE managers SET active=0, email=CONCAT('x', mid, '@disabled.local'), updated_at=? WHERE mid=?")
      ->execute([nowMs(), $mid]);
  db()->prepare("UPDATE users SET active=0 WHERE uid=?")->execute(['mgr:'.$mid]);
  db()->prepare("DELETE FROM sessions WHERE uid=?")->execute(['mgr:'.$mid]);
  audit('manager_delete', $mid);
  ok([]);

case 'admin/email':
  // Optional notification email for HR — not used for login any more.
  requireCsrf();
  requireRole('admin');
  $email = normEmail(inp('email',''));
  if($email !== '' && !validEmail($email)) fail('bad_email','That email address does not look valid.');
  db()->prepare("UPDATE users SET email=? WHERE uid='admin'")->execute([$email ?: null]);
  audit('admin_email_set');
  ok(['email'=>$email]);

/* =====================  sync  ===================== */
case 'sync':
  $s = currentSession(true);
  $since = (int)inp('since', 0);
  $pdo = db();
  $ids = visibleEmployeeIds($s);
  $employees = []; $removed = [];
  if($ids){
    $in = implode(',', array_fill(0, count($ids), '?'));
    $q = $pdo->prepare("SELECT * FROM employees WHERE id IN ($in) AND updated_at > ?");
    $q->execute(array_merge($ids, [$since]));
    foreach($q->fetchAll() as $r){
      if($r['deleted_at']) { $removed[] = $r['id']; continue; }
      $employees[$r['id']] = decodeDoc($r);
    }
  }
  $settings = [];
  $q = $pdo->prepare("SELECT * FROM settings WHERE updated_at > ?"); $q->execute([$since]);
  foreach($q->fetchAll() as $r) $settings[$r['skey']] = ['doc'=>json_decode($r['doc'], true), 'v'=>(int)$r['version']];

  $managers = null;
  $q = $pdo->prepare("SELECT COUNT(*) c FROM managers WHERE updated_at > ?"); $q->execute([$since]);
  if((int)$q->fetch()['c'] > 0){
    $managers = [];
    $mgrRows2 = $pdo->query("SELECT mid,name,email,dept,team,version FROM managers WHERE active=1")->fetchAll();
    $empIdByUid2 = [];
    if($mgrRows2){
      $uidList2 = array_map(fn($r)=>'mgr:'.$r['mid'], $mgrRows2);
      $in2 = implode(',', array_fill(0, count($uidList2), '?'));
      $uq2 = $pdo->prepare("SELECT uid, emp_id FROM users WHERE uid IN ($in2)"); $uq2->execute($uidList2);
      foreach($uq2->fetchAll() as $ur) $empIdByUid2[$ur['uid']] = $ur['emp_id'];
    }
    foreach($mgrRows2 as $r){
      $m = ['mid'=>$r['mid'],'name'=>$r['name'],'dept'=>$r['dept'],
            'team'=>json_decode($r['team'] ?? '[]', true) ?: [], '_v'=>(int)$r['version']];
      if($s['role']==='admin'){ $m['email'] = $r['email']; $m['empId'] = $empIdByUid2['mgr:'.$r['mid']] ?? null; }
      $managers[$r['mid']] = $m;
    }
  }
  $directory = null;
  $q = $pdo->prepare("SELECT COUNT(*) c FROM employees WHERE updated_at > ?"); $q->execute([$since]);
  if((int)$q->fetch()['c'] > 0){
    $directory = [];
    foreach($pdo->query("SELECT * FROM employees WHERE deleted_at IS NULL AND active=1")->fetchAll() as $r)
      $directory[$r['id']] = directoryEntry($r);
  }
  ok(['employees'=>(object)$employees, 'removed'=>$removed, 'settings'=>(object)$settings,
      'managers'=>$managers === null ? null : (object)$managers,
      'directory'=>$directory === null ? null : (object)$directory,
      'serverTime'=>nowMs()]);

/* =====================  import (one-off migration)  ===================== */
case 'import':
  requireCsrf();
  $s = requireRole('admin');
  $pdo = db();
  $n = (int)$pdo->query("SELECT COUNT(*) c FROM employees")->fetch()['c'];
  $force = (bool)inp('force', false);
  if($n > 0 && !$force) fail('not_empty', "There are already $n employee records. Pass force to merge anyway.");

  $emps = (array)inp('employees', []);
  $count = 0; $skipped = [];
  foreach($emps as $id => $doc){
    if(!is_array($doc)) continue;
    $doc['id'] = $id;
    $email = normEmail($doc['email'] ?? '');
    if(!validEmail($email)){ $skipped[] = "$id: no valid email on the old record"; continue; }
    $c = $pdo->prepare("SELECT id FROM employees WHERE email=? AND id<>?"); $c->execute([$email, $id]);
    if($c->fetch()){ $skipped[] = "$id: email already used by another record"; continue; }
    $doc['email'] = $email;
    $st = $pdo->prepare("SELECT id FROM employees WHERE id=?"); $st->execute([$id]);
    $mobile = ($doc['mobile'] ?? '') ?: null;
    $params = [$doc['name'] ?? '', $email, $mobile, $doc['department'] ?? null, $doc['designation'] ?? null,
      $doc['role'] ?? null, ($doc['managerId'] ?? '') ?: null, $doc['empType'] ?? 'fulltime',
      ($doc['dob'] ?? '') ?: null, ($doc['doj'] ?? '') ?: null,
      json_encode($doc, JSON_UNESCAPED_UNICODE), nowMs(), $s['uid']];
    if($st->fetch()){
      $pdo->prepare("UPDATE employees SET name=?,email=?,mobile=?,department=?,designation=?,role_name=?,manager_id=?,
        emp_type=?,dob=?,doj=?,doc=?,version=version+1,updated_at=?,updated_by=?,deleted_at=NULL,active=1 WHERE id=?")
        ->execute(array_merge($params, [$id]));
    } else {
      $pdo->prepare("INSERT INTO employees (name,email,mobile,department,designation,role_name,manager_id,emp_type,
        dob,doj,doc,updated_at,updated_by,id,version,active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,1,1)")
        ->execute(array_merge($params, [$id]));
    }
    $count++;
  }
  foreach((array)inp('settings', []) as $k => $doc){
    if(!in_array($k, ['rolesConfig','leavePolicy','payExtras','companyData','eodPolicy'], true)) continue;
    $ex = $pdo->prepare("SELECT skey FROM settings WHERE skey=?"); $ex->execute([$k]);
    if($ex->fetch()){
      $pdo->prepare("UPDATE settings SET doc=?, version=version+1, updated_at=?, updated_by=? WHERE skey=?")
          ->execute([json_encode($doc, JSON_UNESCAPED_UNICODE), nowMs(), $s['uid'], $k]);
    } else {
      $pdo->prepare("INSERT INTO settings (skey,doc,version,updated_at,updated_by) VALUES (?,?,1,?,?)")
          ->execute([$k, json_encode($doc, JSON_UNESCAPED_UNICODE), nowMs(), $s['uid']]);
    }
  }
  $mgrCount = 0; $mgrSkipped = [];
  foreach((array)inp('managers', []) as $mid => $m){
    if(!is_array($m)) continue;
    $email = normEmail($m['email'] ?? '');
    if(!validEmail($email)){ $mgrSkipped[] = "$mid: no valid email on the old record"; continue; }
    $dup = $pdo->prepare("SELECT mid FROM managers WHERE email=? AND mid<>?"); $dup->execute([$email,$mid]);
    if($dup->fetch()){ $mgrSkipped[] = "$mid: email already used by another manager"; continue; }
    $team = json_encode(array_values((array)($m['team'] ?? [])));
    $ex = $pdo->prepare("SELECT mid FROM managers WHERE mid=?"); $ex->execute([$mid]);
    if($ex->fetch()){
      $pdo->prepare("UPDATE managers SET name=?,email=?,dept=?,team=?,active=1,updated_at=? WHERE mid=?")
          ->execute([$m['name'] ?? '', $email, $m['dept'] ?? null, $team, nowMs(), $mid]);
    } else {
      $pdo->prepare("INSERT INTO managers (mid,name,email,dept,team,active,version,updated_at) VALUES (?,?,?,?,?,1,1,?)")
          ->execute([$mid, $m['name'] ?? '', $email, $m['dept'] ?? null, $team, nowMs()]);
    }
    // Old PIN-based credentials cannot become a password (different security model).
    // A manager coming from the old system must use "Forgot password" once to set one.
    $uid = 'mgr:'.$mid;
    $u = $pdo->prepare("SELECT uid FROM users WHERE uid=?"); $u->execute([$uid]);
    if($u->fetch()){
      $pdo->prepare("UPDATE users SET email=?, active=1 WHERE uid=?")->execute([$email, $uid]);
    } else {
      $randomHash = password_hash(bin2hex(random_bytes(24)), PASSWORD_DEFAULT);
      $pdo->prepare("INSERT INTO users (uid,role,ref_id,email,pin_hash,active,created_at) VALUES (?,?,?,?,?,1,?)")
          ->execute([$uid,'manager',$mid,$email,$randomHash, nowMs()]);
    }
    $mgrCount++;
  }
  audit('import', null, ['employees'=>$count, 'managers'=>$mgrCount]);
  ok(['employees'=>$count, 'managers'=>$mgrCount, 'skipped'=>$skipped, 'managersSkipped'=>$mgrSkipped]);

/* =====================  backup  ===================== */
case 'backup':
  requireRole('admin');
  $pdo = db();
  $out = ['generated'=>date('c'), 'employees'=>[], 'settings'=>[], 'managers'=>[]];
  foreach($pdo->query("SELECT * FROM employees WHERE deleted_at IS NULL")->fetchAll() as $r)
    $out['employees'][$r['id']] = json_decode($r['doc'], true);
  foreach($pdo->query("SELECT * FROM settings")->fetchAll() as $r)
    $out['settings'][$r['skey']] = json_decode($r['doc'], true);
  foreach($pdo->query("SELECT mid,name,email,dept,team FROM managers WHERE active=1")->fetchAll() as $r){
    $r['team'] = json_decode($r['team'] ?? '[]', true) ?: [];
    $out['managers'][$r['mid']] = $r;
  }
  audit('backup_download');
  header('Content-Disposition: attachment; filename="finedots-backup-' . date('Y-m-d') . '.json"');
  jsonOut($out);

case 'admin/newsletter/list':
  requireRole('admin');
  $limit = min(200, max(1, (int)($_GET['limit'] ?? 100)));
  $offset = min(1000000, max(0, (int)($_GET['offset'] ?? 0)));
  try{
    $q = db()->prepare("SELECT id, email, subscribed_at, consent, consent_at, status, unsubscribed_at
      FROM newsletter_subscribers ORDER BY subscribed_at DESC LIMIT $limit OFFSET $offset");
    $q->execute();
    $entries = $q->fetchAll();
  }catch(PDOException $e){
    portalLogException('newsletter admin listing failed', $e);
    fail('newsletter_unavailable', 'Unable to load subscriber records right now.', 503);
  }
  audit('newsletter_list');
  ok(['entries'=>$entries, 'limit'=>$limit, 'offset'=>$offset]);

case 'admin/newsletter/export':
  requireRole('admin');
  try{
    $entries = db()->query("SELECT email, subscribed_at, consent, consent_at, status, unsubscribed_at
      FROM newsletter_subscribers ORDER BY subscribed_at DESC")->fetchAll();
  }catch(PDOException $e){
    portalLogException('newsletter admin export failed', $e);
    fail('newsletter_unavailable', 'Unable to export subscriber records right now.', 503);
  }
  audit('newsletter_export', null, ['count'=>count($entries)]);
  header('Content-Type: text/csv; charset=utf-8');
  header('X-Content-Type-Options: nosniff');
  header('Content-Disposition: attachment; filename="finedots-newsletter-' . date('Y-m-d') . '.csv"');
  header('Cache-Control: no-store, no-cache, must-revalidate');
  $output = fopen('php://output', 'w');
  fputcsv($output, ['email', 'subscribed_at', 'consent', 'consent_at', 'status', 'unsubscribed_at']);
  foreach($entries as $entry){
    $email = (string)$entry['email'];
    if(preg_match('/^[=+\-@\t\r]/', $email)) $email = "'" . $email;
    fputcsv($output, [
      $email,
      date('c', (int)floor((int)$entry['subscribed_at'] / 1000)),
      (int)$entry['consent'],
      $entry['consent_at'] === null ? '' : date('c', (int)floor((int)$entry['consent_at'] / 1000)),
      $entry['status'],
      $entry['unsubscribed_at'] === null ? '' : date('c', (int)floor((int)$entry['unsubscribed_at'] / 1000))
    ]);
  }
  fclose($output);
  exit;

case 'mail-log':
  // Admin-only, and even then the OTP code itself is never returned —
  // only whether an email was sent, when, to whom, and about what.
  requireRole('admin');
  $limit = min(200, max(1, (int)inp('limit', 50)));
  $q = db()->prepare("SELECT id, ts, to_email, subject, sent, error FROM mail_log ORDER BY id DESC LIMIT $limit");
  $q->execute();
  ok(['entries'=>$q->fetchAll()]);

case 'audit':
  requireRole('admin');
  $limit = min(500, max(1, (int)inp('limit', 100)));
  $q = db()->prepare("SELECT * FROM audit_log ORDER BY id DESC LIMIT $limit");
  $q->execute();
  ok(['entries'=>$q->fetchAll()]);

default:
  fail('not_found', 'Unknown endpoint: ' . $path, 404);
}

function isDupIdentity($msg){
  return str_contains($msg,'uq_emp_email') || str_contains($msg,'employees.email')
      || str_contains($msg,'uq_mgr_email') || str_contains($msg,'managers.email')
      || (str_contains($msg,'UNIQUE') && str_contains($msg,'email')) || str_contains($msg,'Duplicate entry');
}

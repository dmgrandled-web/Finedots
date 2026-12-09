<?php
/* Helpers: responses, sessions, authorisation, auditing, rate limiting. */

function nowMs(){ return (int)round(microtime(true)*1000); }
function nowS(){ return time(); }

function jsonOut($data, $code = 200){
  http_response_code($code);
  header('Content-Type: application/json; charset=utf-8');
  header('X-Content-Type-Options: nosniff');
  header('Cache-Control: no-store, no-cache, must-revalidate');
  header('Referrer-Policy: same-origin');
  echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
  exit;
}
function fail($error, $message, $code = 400, $extra = []){
  jsonOut(array_merge(['ok'=>false,'error'=>$error,'message'=>$message], $extra), $code);
}
function ok($data = []){ return jsonOut(array_merge(['ok'=>true], $data)); }

function clientIp(){
  foreach(['HTTP_CF_CONNECTING_IP','HTTP_X_FORWARDED_FOR','REMOTE_ADDR'] as $k){
    if(!empty($_SERVER[$k])) return substr(trim(explode(',', $_SERVER[$k])[0]), 0, 45);
  }
  return '';
}
function userAgent(){ return substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255); }

function normEmail($e){ return strtolower(trim((string)$e)); }
function validEmail($e){ return $e !== '' && filter_var($e, FILTER_VALIDATE_EMAIL) !== false; }

/* ---- OTP: generation, delivery, verification --------------------------
   The code itself NEVER appears in an HTTP response, a log accessible to
   the frontend, or anywhere in this file's return values. It exists only
   as a bcrypt hash in the database and in the body of the email sent. */
/* $identifier is the internal lookup/rate-limit key (e.g. "manager:name@x.com") and can be
   anything unique; $sendTo is the real mailbox the code is actually delivered to. Keeping
   these separate matters here specifically: the identifier is namespaced by role so the
   same email can't cross-authenticate as a different role, but the address PHPMailer sends
   to must be the bare email address, never the namespaced key. */
function issueOtp($identifier, $purpose, $sendTo, $subjectLine, $messageBuilder){
  $pdo = db();
  $now = nowMs();
  $recent = $pdo->prepare("SELECT last_sent_at FROM otp_codes WHERE identifier=? AND purpose=? AND consumed=0 ORDER BY id DESC LIMIT 1");
  $recent->execute([$identifier, $purpose]);
  $r = $recent->fetch();
  if($r && ($now - (int)$r['last_sent_at']) < OTP_RESEND_COOLDOWN_SEC * 1000){
    $wait = (int)ceil((OTP_RESEND_COOLDOWN_SEC * 1000 - ($now - (int)$r['last_sent_at'])) / 1000);
    fail('cooldown', "Please wait $wait more second(s) before requesting another code.", 429, ['retryAfter'=>$wait]);
  }
  $code = str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
  $pdo->prepare("UPDATE otp_codes SET consumed=1 WHERE identifier=? AND purpose=? AND consumed=0")
      ->execute([$identifier, $purpose]);
  $pdo->prepare("INSERT INTO otp_codes (identifier, purpose, code_hash, expires_at, last_sent_at, created_at, ip)
                VALUES (?,?,?,?,?,?,?)")
      ->execute([$identifier, $purpose, password_hash($code, PASSWORD_DEFAULT),
                 $now + OTP_MINUTES*60*1000, $now, $now, clientIp()]);
  $delivered = sendMail($sendTo, $subjectLine, $messageBuilder($code));
  // Only reachable once the account is already confirmed to exist (the caller checked
  // that before calling issueOtp), so surfacing a real delivery failure here does not
  // leak whether an email is registered — that protection lives earlier in the flow.
  if(!$delivered && defined('MAIL_TRANSPORT') && MAIL_TRANSPORT !== 'log'){
    fail('mail_failed', 'The code could not be emailed. Check Managers & Access → Mail delivery log for the exact reason, or ask HR to check the SMTP settings in api/config.php.', 502);
  }
  return true;
}

/* Returns ['ok'=>true] or fails the request with a clear reason. Never returns the code. */
function verifyOtp($identifier, $purpose, $code){
  $pdo = db();
  $st = $pdo->prepare("SELECT * FROM otp_codes WHERE identifier=? AND purpose=? AND consumed=0 ORDER BY id DESC LIMIT 1");
  $st->execute([$identifier, $purpose]);
  $o = $st->fetch();
  if(!$o) fail('otp_expired', 'That code has expired. Request a new one.', 401);
  if((int)$o['expires_at'] < nowMs()){
    $pdo->prepare("UPDATE otp_codes SET consumed=1 WHERE id=?")->execute([$o['id']]);
    fail('otp_expired', 'That code has expired. Request a new one.', 401);
  }
  if((int)$o['attempts'] >= OTP_MAX_ATTEMPTS){
    $pdo->prepare("UPDATE otp_codes SET consumed=1 WHERE id=?")->execute([$o['id']]);
    fail('otp_expired', 'Too many wrong attempts. Request a new code.', 401);
  }
  if(!password_verify((string)$code, $o['code_hash'])){
    $pdo->prepare("UPDATE otp_codes SET attempts = attempts + 1 WHERE id=?")->execute([$o['id']]);
    fail('bad_otp', 'That code is not right.', 401);
  }
  // Required behaviour: delete the OTP the moment it is successfully used —
  // nothing is left in the table for this code afterward, not even a "consumed" row.
  $pdo->prepare("DELETE FROM otp_codes WHERE id=?")->execute([$o['id']]);
  return true;
}

/* Looks up which account (if any) owns this email for the given role, returning
   enough to issue an OTP or a session without leaking whether the email exists
   to anyone who didn't already know. Deliberately silent about non-matches. */
function lookupLoginAccount($role, $email){
  $pdo = db();
  if($role === 'admin'){
    $q = $pdo->prepare("SELECT email FROM users WHERE uid='admin' AND email=?");
    $q->execute([$email]);
    if(!$q->fetch()) return null;
    return ['uid'=>'admin', 'id'=>null, 'name'=>'HR Desk', 'label'=>''];
  }
  if($role === 'manager'){
    $q = $pdo->prepare("SELECT mid, name FROM managers WHERE email=? AND active=1");
    $q->execute([$email]);
    $m = $q->fetch();
    if(!$m) return null;
    return ['uid'=>'mgr:'.$m['mid'], 'id'=>$m['mid'], 'name'=>$m['name'], 'label'=>' '.$m['name']];
  }
  if($role === 'employee'){
    $q = $pdo->prepare("SELECT id, name FROM employees WHERE email=? AND deleted_at IS NULL AND active=1");
    $q->execute([$email]);
    $e = $q->fetch();
    if(!$e) return null;
    return ['uid'=>'emp:'.$e['id'], 'id'=>$e['id'], 'name'=>$e['name'], 'label'=>' '.$e['name']];
  }
  return null;
}

function body($strictJson = false){
  static $b = null;
  if($b !== null) return $b;
  $raw = file_get_contents('php://input');
  if($raw === false || trim($raw) === ''){
    if($strictJson) fail('invalid_json', 'Submit a valid JSON request body.', 400);
    $b = [];
    return $b;
  }
  $decoded = json_decode($raw, true);
  if(json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)){
    if($strictJson){
      fail('invalid_json', 'Submit a valid JSON request body.', 400);
    }
    $b = $decoded ?: [];
    return $b;
  }
  $b = $decoded;
  return $b;
}
function inp($key, $default = null){
  $b = body();
  return array_key_exists($key, $b) ? $b[$key] : ($_GET[$key] ?? $default);
}

/* ---- rate limiting --------------------------------------------------- */
function rateLimit($key, $maxHits, $windowSec){
  $pdo = db();
  $key = substr($key, 0, 128);
  $now = nowS();
  $st = $pdo->prepare("SELECT hits, window_start FROM rate_limit WHERE rkey=?");
  $st->execute([$key]);
  $row = $st->fetch();
  if(!$row || ($now - (int)$row['window_start']) > $windowSec){
    $up = $pdo->prepare(isMysql()
      ? "INSERT INTO rate_limit (rkey,hits,window_start) VALUES (?,1,?) ON DUPLICATE KEY UPDATE hits=1, window_start=VALUES(window_start)"
      : "INSERT INTO rate_limit (rkey,hits,window_start) VALUES (?,1,?) ON CONFLICT(rkey) DO UPDATE SET hits=1, window_start=excluded.window_start");
    $up->execute([$key, $now]);
    return true;
  }
  if((int)$row['hits'] >= $maxHits) return false;
  $pdo->prepare("UPDATE rate_limit SET hits = hits + 1 WHERE rkey=?")->execute([$key]);
  return true;
}

/* ---- audit ----------------------------------------------------------- */
function audit($action, $target = null, $detail = null){
  try{
    $s = currentSession(false);
    $st = db()->prepare("INSERT INTO audit_log (ts, uid, role, action, target, detail, ip) VALUES (?,?,?,?,?,?,?)");
    $st->execute([
      nowMs(), $s['uid'] ?? null, $s['role'] ?? null, $action, $target,
      $detail === null ? null : json_encode($detail, JSON_UNESCAPED_UNICODE), clientIp()
    ]);
  }catch(Throwable $e){ /* auditing must never break a request */ }
}

/* ---- sessions -------------------------------------------------------- */
function cookieName(){ return 'fdv_session'; }

function issueSession($uid, $role, $refId){
  $token = bin2hex(random_bytes(32));
  $csrf  = bin2hex(random_bytes(16));
  $now   = nowMs();
  $exp   = $now + SESSION_HOURS * 3600 * 1000;
  $st = db()->prepare("INSERT INTO sessions (token_hash, uid, role, ref_id, csrf, created_at, last_seen, expires_at, ip, ua)
                       VALUES (?,?,?,?,?,?,?,?,?,?)");
  $st->execute([hash('sha256', $token), $uid, $role, $refId, $csrf, $now, $now, $exp, clientIp(), userAgent()]);
  $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
         || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
  setcookie(cookieName(), $token, [
    'expires'  => (int)($exp/1000),
    'path'     => '/',
    'secure'   => $secure,
    'httponly' => true,
    'samesite' => 'Lax',
  ]);
  return ['token'=>$token, 'csrf'=>$csrf, 'expires'=>$exp];
}

function currentSession($required = true){
  static $cached = null;
  if($cached !== null) return $cached;
  $token = $_COOKIE[cookieName()] ?? '';
  if(!$token && !empty($_SERVER['HTTP_X_SESSION_TOKEN'])) $token = $_SERVER['HTTP_X_SESSION_TOKEN'];
  if(!$token){
    if($required) fail('not_authenticated', 'Please sign in again.', 401);
    return $cached = [];
  }
  $st = db()->prepare("SELECT * FROM sessions WHERE token_hash=?");
  $st->execute([hash('sha256', $token)]);
  $s = $st->fetch();
  $now = nowMs();
  if(!$s){
    if($required) fail('not_authenticated', 'Please sign in again.', 401);
    return $cached = [];
  }
  if((int)$s['expires_at'] < $now){
    db()->prepare("DELETE FROM sessions WHERE token_hash=?")->execute([$s['token_hash']]);
    if($required) fail('session_expired', 'Your session has expired. Please sign in again.', 401);
    return $cached = [];
  }
  if($now - (int)$s['last_seen'] > SESSION_IDLE_MIN * 60 * 1000){
    db()->prepare("DELETE FROM sessions WHERE token_hash=?")->execute([$s['token_hash']]);
    if($required) fail('session_idle', 'You were signed out after a period of inactivity.', 401);
    return $cached = [];
  }
  db()->prepare("UPDATE sessions SET last_seen=? WHERE token_hash=?")->execute([$now, $s['token_hash']]);
  return $cached = $s;
}

function requireRole($roles){
  $s = currentSession(true);
  $roles = (array)$roles;
  if(!in_array($s['role'], $roles, true)){
    audit('denied', $_GET['path'] ?? '', ['role'=>$s['role'], 'needed'=>$roles]);
    $need = implode(' or ', $roles);
    fail('forbidden', "This is a $need-only action; your account is signed in as {$s['role']}.", 403,
      ['yourRole'=>$s['role'], 'requiredRole'=>$roles]);
  }
  return $s;
}
function requireCsrf(){
  $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
  if(in_array($method, ['GET','HEAD','OPTIONS'], true)) return;
  $s = currentSession(true);
  $sent = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? (body()['_csrf'] ?? '');
  if(!hash_equals((string)$s['csrf'], (string)$sent)){
    fail('bad_csrf', 'Your session token did not match. Refresh the page and try again.', 419);
  }
}
function endSession(){
  $token = $_COOKIE[cookieName()] ?? '';
  if($token) db()->prepare("DELETE FROM sessions WHERE token_hash=?")->execute([hash('sha256', $token)]);
  setcookie(cookieName(), '', ['expires'=>1, 'path'=>'/', 'httponly'=>true, 'samesite'=>'Lax']);
}

/* ---- login throttling ------------------------------------------------ */
function loginGuard($uid){
  $st = db()->prepare("SELECT failed_attempts, locked_until FROM users WHERE uid=?");
  $st->execute([$uid]);
  $u = $st->fetch();
  if($u && $u['locked_until'] && (int)$u['locked_until'] > nowMs()){
    $mins = (int)ceil(((int)$u['locked_until'] - nowMs())/60000);
    fail('locked', "Too many failed attempts. Try again in $mins minute(s).", 429);
  }
}
function loginFailed($uid){
  $pdo = db();
  $pdo->prepare("UPDATE users SET failed_attempts = failed_attempts + 1 WHERE uid=?")->execute([$uid]);
  $st = $pdo->prepare("SELECT failed_attempts FROM users WHERE uid=?");
  $st->execute([$uid]);
  $n = (int)($st->fetch()['failed_attempts'] ?? 0);
  if($n >= MAX_LOGIN_ATTEMPTS){
    $pdo->prepare("UPDATE users SET locked_until=? WHERE uid=?")
        ->execute([nowMs() + LOCKOUT_MINUTES*60*1000, $uid]);
  }
  audit('login_failed', $uid, ['attempts'=>$n]);
}
function loginSucceeded($uid){
  db()->prepare("UPDATE users SET failed_attempts=0, locked_until=NULL, last_login=? WHERE uid=?")
      ->execute([nowMs(), $uid]);
}

/* ---- data shaping ---------------------------------------------------- */
function decodeDoc($row){
  $doc = json_decode($row['doc'] ?? '{}', true) ?: [];
  // The `name`/`email`/`department`/`designation` columns are the ones actually
  // queried, indexed, and shown correct in a database tool — the `doc` JSON blob
  // is a convenience cache of the same record. If a row was ever touched outside
  // the normal Save flow (direct SQL, an older schema, a partial import) the two
  // can drift apart; when they do, the real columns win, never the cached blob.
  if(array_key_exists('name', $row) && trim((string)($row['name'] ?? '')) !== ''){
    $doc['name'] = $row['name'];
  }
  if(array_key_exists('email', $row) && !empty($row['email'])) $doc['email'] = $row['email'];
  if(array_key_exists('department', $row) && !empty($row['department'])) $doc['department'] = $row['department'];
  if(array_key_exists('designation', $row) && !empty($row['designation'])) $doc['designation'] = $row['designation'];
  $doc['id'] = $row['id'] ?? ($doc['id'] ?? '');
  $doc['_v'] = (int)$row['version'];
  $doc['_updated'] = (int)$row['updated_at'];
  return $doc;
}

/* Public fields any signed-in user may see about a colleague. */
function directoryEntry($row){
  $doc = json_decode($row['doc'] ?? '{}', true) ?: [];
  return [
    'id'          => $row['id'],
    'name'        => $row['name'],
    'department'  => $row['department'],
    'designation' => $row['designation'],
    'role'        => $row['role_name'],
    'dob'         => $row['dob'],
    'doj'         => $row['doj'],
    'photo'       => $doc['photo'] ?? '',
  ];
}

function teamIdsOf($mid){
  $pdo = db();
  $st = $pdo->prepare("SELECT team, dept FROM managers WHERE mid=?");
  $st->execute([$mid]);
  $m = $st->fetch();
  if(!$m) return [];
  $team = json_decode($m['team'] ?? '[]', true) ?: [];
  $ids = [];
  $q = $pdo->prepare("SELECT id, department, manager_id FROM employees WHERE deleted_at IS NULL");
  $q->execute();
  foreach($q->fetchAll() as $e){
    if($e['manager_id'] === $mid) { $ids[] = $e['id']; continue; }
    if(in_array($e['id'], $team, true)) { $ids[] = $e['id']; continue; }
    if(!count($team) && $m['dept'] && !$e['manager_id']
       && strcasecmp((string)$e['department'], (string)$m['dept']) === 0){ $ids[] = $e['id']; }
  }
  return array_values(array_unique($ids));
}

/* Which employee ids the current session may read in full. */
function visibleEmployeeIds($s){
  if($s['role'] === 'admin'){
    $rows = db()->query("SELECT id FROM employees WHERE deleted_at IS NULL")->fetchAll();
    return array_column($rows, 'id');
  }
  if($s['role'] === 'manager'){
    return teamIdsOf($s['ref_id']);
  }
  return $s['ref_id'] ? [$s['ref_id']] : [];
}

function mayWriteEmployee($s, $empId){
  if($s['role'] === 'admin') return true;
  if($s['role'] === 'manager') return in_array($empId, teamIdsOf($s['ref_id']), true);
  return false;
}

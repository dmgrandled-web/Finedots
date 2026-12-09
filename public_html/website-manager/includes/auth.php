<?php
/**
 * Authentication, sessions and role-based permissions.
 * Every protected page and action calls cms_require_login() and can()/require_can().
 */

const CMS_MODULES = [
    'dashboard' => ['view'],
    'products' => ['view', 'create', 'edit', 'publish', 'delete'],
    'solutions' => ['view', 'create', 'edit', 'publish', 'delete'],
    'blogs' => ['view', 'create', 'edit', 'publish', 'delete'],
    'downloads' => ['view', 'create', 'edit', 'publish', 'delete'],
    'reviews' => ['view', 'create', 'edit', 'publish', 'delete'],
    'media' => ['view', 'create', 'edit', 'delete'],
    'analytics' => ['view'],
    'trash' => ['view', 'delete'],
    'activity' => ['view'],
    'users' => ['view', 'edit'],
    'settings' => ['view', 'edit'],
];
const CMS_SUPER_ADMIN_ROLE = 1;
const CMS_LOGIN_MAX_PER_ACCOUNT = 5;
const CMS_LOGIN_MAX_PER_IP = 20;
const CMS_LOGIN_WINDOW_MIN = 15;

function cms_password_policy(string $password): ?string
{
    if (strlen($password) < 12) {
        return 'Use at least 12 characters.';
    }
    if (strlen($password) > 200) {
        return 'Use at most 200 characters.';
    }
    if (preg_match('/^(.)\1+$/', $password)) {
        return 'Choose a less predictable password.';
    }
    return null;
}

function cms_hash_password(string $password): string
{
    return password_hash($password, PASSWORD_DEFAULT);
}

/** Current signed-in user (re-validated against the database on every request). */
function cms_user(): ?array
{
    static $user = false;
    if ($user !== false) {
        return $user;
    }
    $user = null;
    $id = (int) ($_SESSION['cms_uid'] ?? 0);
    if ($id <= 0 || !cms_schema_ready()) {
        return null;
    }
    $timeout = max(5, (int) cms_setting('session_timeout_minutes', '30')) * 60;
    if (time() - (int) ($_SESSION['cms_last_seen'] ?? 0) > $timeout) {
        cms_end_session('Your session expired. Please sign in again.');
        return null;
    }
    $row = db_one('SELECT u.id, u.name, u.email, u.username, u.role_id, u.status, u.session_version, r.name AS role
                   FROM cms_users u JOIN cms_roles r ON r.id = u.role_id WHERE u.id = ?', [$id]);
    if (!$row || $row['status'] !== 'active' || (int) $row['session_version'] !== (int) ($_SESSION['cms_sv'] ?? -1)) {
        cms_end_session('Please sign in again.');
        return null;
    }
    $_SESSION['cms_last_seen'] = time();
    $row['id'] = (int) $row['id'];
    $row['role_id'] = (int) $row['role_id'];
    return $user = $row;
}

function cms_end_session(string $message = ''): void
{
    $_SESSION = [];
    session_regenerate_id(true);
    if ($message !== '') {
        $_SESSION['flash_login'] = $message;
    }
}

function cms_require_login(): array
{
    if (!cms_schema_ready()) {
        cms_db();
        cms_fatal('Database setup required', 'The CMS tables have not been created yet. Run the migration in migrations/cms/ (see docs/cms/DEPLOYMENT.md).');
    }
    $user = cms_user();
    if (!$user) {
        if (is_post()) {
            http_response_code(401);
            cms_fatal('Signed out', 'Your session ended. Please sign in again.', 401);
        }
        header('Location: ' . url('login', ['next' => $_SERVER['REQUEST_URI'] ?? '']));
        exit;
    }
    return $user;
}

function is_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
}

function cms_is_super_admin(): bool
{
    $u = cms_user();
    return $u !== null && $u['role_id'] === CMS_SUPER_ADMIN_ROLE;
}

function cms_permissions_for_role(int $roleId): array
{
    static $cache = [];
    if (!isset($cache[$roleId])) {
        $cache[$roleId] = [];
        foreach (db_all('SELECT module, action FROM cms_permissions WHERE role_id = ?', [$roleId]) as $r) {
            $cache[$roleId][$r['module'] . '.' . $r['action']] = true;
        }
    }
    return $cache[$roleId];
}

function can(string $module, string $action = 'view'): bool
{
    $u = cms_user();
    if (!$u) {
        return false;
    }
    if ($u['role_id'] === CMS_SUPER_ADMIN_ROLE) {
        return true;
    }
    if (in_array($module, ['users', 'settings'], true) || ($module === 'trash' && $action === 'purge')) {
        return false; // Super Admin only, regardless of configured permissions
    }
    return isset(cms_permissions_for_role($u['role_id'])[$module . '.' . $action]);
}

function require_can(string $module, string $action = 'view'): void
{
    if (!can($module, $action)) {
        cms_forbidden();
    }
}

function cms_forbidden(): void
{
    if (is_post()) {
        flash('You do not have permission to do that.', 'error');
        redirect($_SERVER['HTTP_REFERER'] ?? url('dashboard'));
    }
    http_response_code(403);
    cms_header(['title' => 'No access', 'section' => '', 'crumbs' => [['No access', null]]]);
    echo page_head('You do not have access to this page', 'Ask a Super Admin if you need this permission.');
    cms_footer();
    exit;
}

/** POST guard used by every state-changing request. */
function require_post_csrf(): void
{
    if (!is_post()) {
        http_response_code(405);
        header('Allow: POST');
        exit;
    }
    if (!csrf_valid()) {
        flash('Your form expired. Please try again.', 'error');
        redirect($_SERVER['HTTP_REFERER'] ?? url('dashboard'));
    }
}

/* ------------------------------------------------------------------ Login -- */

function cms_login_blocked(string $loginHash, string $ip): bool
{
    $since = date('Y-m-d H:i:s', time() - CMS_LOGIN_WINDOW_MIN * 60);
    $byAccount = (int) db_val('SELECT COUNT(*) FROM cms_login_attempts WHERE login_hash = ? AND success = 0 AND attempted_at > ?', [$loginHash, $since]);
    $byIp = (int) db_val('SELECT COUNT(*) FROM cms_login_attempts WHERE ip = ? AND success = 0 AND attempted_at > ?', [$ip, $since]);
    return $byAccount >= CMS_LOGIN_MAX_PER_ACCOUNT || $byIp >= CMS_LOGIN_MAX_PER_IP;
}

/**
 * @return array{ok:bool, error?:string}
 */
function cms_attempt_login(string $login, string $password): array
{
    $login = mb_strtolower(trim($login));
    $ip = client_ip();
    $loginHash = hash('sha256', $login);
    if (cms_login_blocked($loginHash, $ip)) {
        return ['ok' => false, 'error' => 'Too many failed attempts. Please wait ' . CMS_LOGIN_WINDOW_MIN . ' minutes and try again.'];
    }
    $user = db_one('SELECT id, password_hash, status, session_version, name FROM cms_users WHERE LOWER(email) = ? OR LOWER(username) = ? LIMIT 1', [$login, $login]);
    // Always run password_verify so response time does not reveal whether the account exists.
    $hash = $user['password_hash'] ?? '$2y$10$yETLO0So3f5ajOvRDiTaz.pWe4F1Fxokk9mMCWRR764RQ9HdkENbS';
    $valid = password_verify($password, (string) $hash) && $user && $user['status'] === 'active';
    db_exec('INSERT INTO cms_login_attempts (login_hash, ip, success) VALUES (?, ?, ?)', [$loginHash, $ip, $valid ? 1 : 0]);
    if (!$valid) {
        if ($user) {
            activity_log('login_failed', null, null, 'Failed sign-in for ' . $user['name'], (int) $user['id'], (string) $user['name']);
        }
        return ['ok' => false, 'error' => 'The email/username or password is incorrect.'];
    }
    if (password_needs_rehash((string) $user['password_hash'], PASSWORD_DEFAULT)) {
        db_exec('UPDATE cms_users SET password_hash = ? WHERE id = ?', [cms_hash_password($password), $user['id']]);
    }
    session_regenerate_id(true);
    $_SESSION = [];
    $_SESSION['cms_uid'] = (int) $user['id'];
    $_SESSION['cms_sv'] = (int) $user['session_version'];
    $_SESSION['cms_last_seen'] = time();
    $_SESSION['cms_csrf'] = bin2hex(random_bytes(32));
    db_exec('UPDATE cms_users SET last_login_at = NOW(), last_login_ip = ? WHERE id = ?', [$ip, $user['id']]);
    db_exec('DELETE FROM cms_login_attempts WHERE attempted_at < ?', [date('Y-m-d H:i:s', time() - 86400 * 30)]);
    activity_log('login', null, null, 'Signed in', (int) $user['id'], (string) $user['name']);
    return ['ok' => true];
}

/* ----------------------------------------------------- Invites and resets -- */

function cms_create_token(int $userId, string $purpose, int $ttlMinutes): string
{
    $token = bin2hex(random_bytes(32));
    db_exec('UPDATE cms_user_tokens SET used_at = NOW() WHERE user_id = ? AND purpose = ? AND used_at IS NULL', [$userId, $purpose]);
    db_exec('INSERT INTO cms_user_tokens (user_id, purpose, token_hash, expires_at) VALUES (?, ?, ?, ?)', [$userId, $purpose, hash('sha256', $token), date('Y-m-d H:i:s', time() + $ttlMinutes * 60)]);
    return $token;
}

function cms_find_token(string $token): ?array
{
    if (!preg_match('/^[a-f0-9]{64}$/', $token)) {
        return null;
    }
    return db_one('SELECT t.id, t.user_id, t.purpose, u.name, u.email FROM cms_user_tokens t JOIN cms_users u ON u.id = t.user_id
                   WHERE t.token_hash = ? AND t.used_at IS NULL AND t.expires_at > NOW()', [hash('sha256', $token)]);
}

function cms_absolute_url(string $path): string
{
    // Links in emails use the configured site URL, never the request's Host header.
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
    if (PHP_SAPI === 'cli-server' || preg_match('/^(localhost|127\.0\.0\.1)(:\d+)?$/', $host)) {
        return 'http://' . $host . $path;
    }
    $site = rtrim(cms_setting('site_url', CMS_LIVE_SITE), '/');
    return (preg_match('#^https://[a-z0-9.\-]+$#i', $site) ? $site : CMS_LIVE_SITE) . $path;
}

/** Sends mail only when the private config enables it. Returns whether a mail was handed to the mailer. */
function cms_send_mail(string $to, string $subject, string $body): bool
{
    $from = (string) (cms_private_config()['mail_from'] ?? '');
    if ($from === '' || !filter_var($from, FILTER_VALIDATE_EMAIL) || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return false;
    }
    $headers = "From: FineDots CMS <{$from}>\r\nContent-Type: text/plain; charset=UTF-8\r\nX-Auto-Response-Suppress: All";
    return @mail($to, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, $headers);
}

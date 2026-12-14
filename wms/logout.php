<?php
require __DIR__ . '/includes/bootstrap.php';
if (is_post() && csrf_valid()) {
    $u = cms_schema_ready() ? cms_user() : null;
    if ($u) {
        activity_log('logout', null, null, 'Signed out', $u['id'], $u['name']);
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', ['expires' => time() - 42000, 'path' => $p['path'], 'domain' => $p['domain'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => CMS_SESSION_SAMESITE]);
    }
    session_destroy();
    session_start();
    $_SESSION['flash_login'] = 'You have been signed out.';
}
redirect(url('login'));

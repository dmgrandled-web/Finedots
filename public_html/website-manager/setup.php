<?php
/**
 * One-time creation of the first Super Admin, from the browser.
 * Works only while cms_users is empty AND the private config defines a long
 * 'setup_token' that is entered here. Remove 'setup_token' afterwards.
 * (The command-line alternative is tools/cms-create-admin.php.)
 */
require __DIR__ . '/includes/bootstrap.php';
header('Referrer-Policy: no-referrer');
if (!cms_schema_ready()) {
    cms_db();
    cms_fatal('Database setup required', 'Run the CMS migration first (docs/cms/DEPLOYMENT.md).');
}
if ((int) db_val('SELECT COUNT(*) FROM cms_users') > 0) {
    http_response_code(404);
    cms_fatal('Not available', 'Setup has already been completed. Sign in, or ask a Super Admin for access.', 404);
}
$expected = (string) (cms_private_config()['setup_token'] ?? '');
if (strlen($expected) < 32) {
    http_response_code(404);
    cms_fatal('Not available', 'Browser setup is switched off. Add a setup_token of at least 32 characters to the private CMS config, or use tools/cms-create-admin.php.', 404);
}
$error = '';
if (is_post()) {
    $ip = client_ip();
    $key = hash('sha256', 'setup');
    if (!csrf_valid()) {
        $error = 'Your session expired. Please try again.';
    } elseif (cms_login_blocked($key, $ip)) {
        $error = 'Too many attempts. Wait ' . CMS_LOGIN_WINDOW_MIN . ' minutes.';
    } elseif (!hash_equals($expected, (string) ($_POST['setup_token'] ?? ''))) {
        db_exec('INSERT INTO cms_login_attempts (login_hash, ip, success) VALUES (?, ?, 0)', [$key, $ip]);
        $error = 'The setup token is not correct.';
    } else {
        $name = clean_text((string) ($_POST['name'] ?? ''), 120);
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $pw = (string) ($_POST['password'] ?? '');
        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Enter your name and a valid email address.';
        } elseif ($pw !== (string) ($_POST['confirm'] ?? '')) {
            $error = 'The two passwords do not match.';
        } elseif (($msg = cms_password_policy($pw)) !== null) {
            $error = $msg;
        } else {
            $created = db_tx(static function () use ($name, $email, $pw) {
                if ((int) db_val('SELECT COUNT(*) FROM cms_users FOR UPDATE') > 0) {
                    return false;
                }
                db_exec("INSERT INTO cms_users (name, email, password_hash, role_id, status, password_changed_at) VALUES (?, ?, ?, ?, 'active', NOW())",
                    [$name, $email, cms_hash_password($pw), CMS_SUPER_ADMIN_ROLE]);
                return (int) cms_db()->lastInsertId();
            });
            if ($created) {
                activity_log('user', 'user', $created, 'Created the first Super Admin (browser setup)', $created, $name);
                $_SESSION['flash_login'] = 'Super Admin created. Sign in, then remove setup_token from the private config.';
                redirect(url('login'));
            }
            $error = 'Setup has already been completed.';
        }
    }
}
auth_shell_open('First-time setup');
?>
  <form class="auth-card" method="post" action="<?= e(url('setup')) ?>" autocomplete="off">
    <?= csrf_field() ?>
    <img src="<?= e(site_url('assets/images/Logos/FineDots Logo.png')) ?>" alt="FineDots" style="height:34px;width:auto">
    <div><h1>Create the first Super Admin</h1></div>
    <p>This page works once, only while no CMS users exist. You need the setup token from the private server configuration.</p>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= icon('alert') ?><span><?= e($error) ?></span></div><?php endif; ?>
    <div class="field"><label for="setup_token">Setup token</label><input class="input" id="setup_token" name="setup_token" type="password" autocomplete="off" required></div>
    <div class="field"><label for="name">Your full name</label><input class="input" id="name" name="name" required maxlength="120" value="<?= e((string) ($_POST['name'] ?? '')) ?>"></div>
    <div class="field"><label for="email">Email</label><input class="input" id="email" name="email" type="email" autocomplete="username" required maxlength="254" value="<?= e((string) ($_POST['email'] ?? '')) ?>"></div>
    <?= password_input('password', 'Password (at least 12 characters)', 'new-password') ?>
    <?= password_input('confirm', 'Confirm password', 'new-password') ?>
    <button class="btn btn-primary btn-block" type="submit"><?= icon('shield') ?><span>Create Super Admin</span></button>
  </form>
<?php auth_shell_close();

<?php
require __DIR__ . '/includes/bootstrap.php';
if (!cms_schema_ready()) {
    cms_db();
    cms_fatal('Database setup required', 'The CMS tables have not been created yet.');
}
$sent = false;
$error = '';
if (is_post()) {
    if (!csrf_valid()) {
        $error = 'Your session expired. Please try again.';
    } else {
        $email = mb_strtolower(trim((string) ($_POST['email'] ?? '')));
        $ip = client_ip();
        // Reuse the login throttle so this form cannot be used to flood mailboxes.
        $key = hash('sha256', 'reset:' . $email);
        if (!cms_login_blocked($key, $ip) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
            db_exec('INSERT INTO cms_login_attempts (login_hash, ip, success) VALUES (?, ?, 0)', [$key, $ip]);
            $u = db_one("SELECT id, name, email FROM cms_users WHERE LOWER(email) = ? AND status = 'active' AND password_hash IS NOT NULL", [$email]);
            if ($u) {
                $token = cms_create_token((int) $u['id'], 'reset', 60);
                $link = cms_absolute_url(url('set-password', ['token' => $token]));
                $mailed = cms_send_mail($u['email'], 'Reset your FineDots CMS password', "Hello {$u['name']},\n\nUse this link within 60 minutes to set a new password for the FineDots website management portal:\n\n{$link}\n\nIf you did not ask for this, you can ignore this email. Your password has not been changed.\n");
                activity_log('password', 'user', (int) $u['id'], $mailed ? 'Password reset email sent' : 'Password reset requested (email not configured, not sent)', (int) $u['id'], $u['name']);
            }
        }
        // Same answer whether or not the account exists.
        $sent = true;
    }
}
auth_shell_open('Reset password');
?>
  <form class="auth-card" method="post" action="<?= e(url('forgot-password')) ?>">
    <?= csrf_field() ?>
    <img src="<?= e(site_url('assets/images/Logos/FineDots Logo.png')) ?>" alt="FineDots" style="height:34px;width:auto">
    <div><h1>Reset your password</h1></div>
    <p>Enter the email address on your CMS account. If it matches an active account, a reset link that expires in 60 minutes is sent to it.</p>
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= icon('alert') ?><span><?= e($error) ?></span></div><?php endif; ?>
    <?php if ($sent): ?>
      <div class="alert alert-ok" role="status"><?= icon('check') ?><span>If that address belongs to an active account, a reset link is on its way. If nothing arrives, ask a Super Admin to create a reset link for you in User Management.</span></div>
    <?php endif; ?>
    <div class="field"><label for="email">Email address</label><input class="input" id="email" name="email" type="email" autocomplete="email" required maxlength="254"></div>
    <button class="btn btn-primary btn-block" type="submit"><?= icon('send') ?><span>Send reset link</span></button>
    <a class="btn btn-ghost btn-block" href="<?= e(url('login')) ?>"><?= icon('chevron-left') ?><span>Back to sign in</span></a>
  </form>
<?php auth_shell_close();

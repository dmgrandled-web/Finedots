<?php
/** Accept an invitation or finish a password reset using a one-time token. */
require __DIR__ . '/includes/bootstrap.php';
header('Referrer-Policy: no-referrer');
if (!cms_schema_ready()) {
    cms_db();
    cms_fatal('Database setup required', 'The CMS tables have not been created yet.');
}
$token = (string) ($_POST['token'] ?? q('token'));
$t = cms_find_token($token);
$error = '';
if ($t && is_post()) {
    $pw = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');
    if (!csrf_valid()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($pw !== $confirm) {
        $error = 'The two passwords do not match.';
    } elseif (($msg = cms_password_policy($pw)) !== null) {
        $error = $msg;
    } elseif (in_array(mb_strtolower($pw), [mb_strtolower((string) $t['email']), mb_strtolower((string) $t['name'])], true)) {
        $error = 'Do not use your name or email as your password.';
    } else {
        $ok = db_tx(static function () use ($t, $pw) {
            // Mark the token used first so it can never be replayed.
            if (!db_exec('UPDATE cms_user_tokens SET used_at = NOW() WHERE id = ? AND used_at IS NULL', [$t['id']])) {
                return false;
            }
            db_exec("UPDATE cms_users SET password_hash = ?, password_changed_at = NOW(), session_version = session_version + 1,
                     status = IF(status = 'invited', 'active', status) WHERE id = ? AND status <> 'disabled'", [cms_hash_password($pw), $t['user_id']]);
            db_exec('UPDATE cms_user_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$t['user_id']]);
            return true;
        });
        if ($ok) {
            activity_log('password', 'user', (int) $t['user_id'], $t['purpose'] === 'invite' ? 'Accepted invitation and set a password' : 'Reset password with an emailed link', (int) $t['user_id'], (string) $t['name']);
            $_SESSION = [];
            session_regenerate_id(true);
            $_SESSION['flash_login'] = 'Your password is set. You can sign in now.';
            redirect(url('login'));
        }
        $error = 'This link has already been used.';
    }
}
auth_shell_open($t && $t['purpose'] === 'invite' ? 'Set up your account' : 'Choose a new password');
?>
  <form class="auth-card" method="post" action="<?= e(url('set-password')) ?>" autocomplete="off">
    <img src="<?= e(site_url('assets/images/Logos/FineDots Logo.png')) ?>" alt="FineDots" style="height:34px;width:auto">
    <?php if (!$t): ?>
      <div><h1>This link is not valid</h1></div>
      <p>It may have expired or already been used. Ask a Super Admin for a new link, or request a password reset.</p>
      <a class="btn btn-primary btn-block" href="<?= e(url('forgot-password')) ?>"><?= icon('key') ?><span>Reset password</span></a>
      <a class="btn btn-ghost btn-block" href="<?= e(url('login')) ?>"><?= icon('chevron-left') ?><span>Back to sign in</span></a>
    <?php else: ?>
      <?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>">
      <div><h1><?= $t['purpose'] === 'invite' ? 'Welcome, ' . e($t['name']) : 'Choose a new password' ?></h1></div>
      <p><?= $t['purpose'] === 'invite' ? 'Set a password for your FineDots CMS account (' . e($t['email']) . ').' : 'Set a new password for ' . e($t['email']) . '. You will be signed out everywhere else.' ?></p>
      <?php if ($error): ?><div class="alert alert-error" role="alert"><?= icon('alert') ?><span><?= e($error) ?></span></div><?php endif; ?>
      <input type="text" name="username" value="<?= e($t['email']) ?>" autocomplete="username" hidden>
      <?= password_input('password', 'New password (at least 12 characters)', 'new-password') ?>
      <?= password_input('confirm', 'Confirm new password', 'new-password') ?>
      <button class="btn btn-primary btn-block" type="submit"><?= icon('lock') ?><span>Save password</span></button>
    <?php endif; ?>
  </form>
<?php auth_shell_close();

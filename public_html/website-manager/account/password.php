<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = cms_require_login();
$error = '';
if (is_post()) {
    require_post_csrf();
    $current = (string) ($_POST['current'] ?? '');
    $new = (string) ($_POST['new'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');
    $hash = (string) db_val('SELECT password_hash FROM cms_users WHERE id = ?', [$user['id']]);
    if (!password_verify($current, $hash)) {
        $error = 'Your current password is not correct.';
        activity_log('password', 'user', $user['id'], 'Failed password change (wrong current password)');
    } elseif ($new !== $confirm) {
        $error = 'The new passwords do not match.';
    } elseif (($msg = cms_password_policy($new)) !== null) {
        $error = $msg;
    } elseif (hash_equals($current, $new)) {
        $error = 'Choose a password that is different from your current one.';
    } else {
        db_exec('UPDATE cms_users SET password_hash = ?, password_changed_at = NOW(), session_version = session_version + 1 WHERE id = ?', [cms_hash_password($new), $user['id']]);
        db_exec('UPDATE cms_user_tokens SET used_at = NOW() WHERE user_id = ? AND used_at IS NULL', [$user['id']]);
        // Keep this session; every other session is now signed out.
        session_regenerate_id(true);
        $_SESSION['cms_sv'] = (int) db_val('SELECT session_version FROM cms_users WHERE id = ?', [$user['id']]);
        activity_log('password', 'user', $user['id'], 'Changed password (other sessions signed out)');
        flash('Password updated. You were signed out on all other devices.');
        redirect(url('account/password'));
    }
}
cms_header(['title' => 'Change password', 'section' => '', 'crumbs' => [['Account', null], ['Change password', null]]]);
echo page_head('Change password', 'Use at least 12 characters. A passphrase of several words works well.');
?>
<form class="card" style="max-width:560px" method="post" action="<?= e(url('account/password')) ?>">
  <?= csrf_field() ?>
  <div class="card-b stack">
    <?php if ($error): ?><div class="alert alert-error" role="alert"><?= icon('alert') ?><span><?= e($error) ?></span></div><?php endif; ?>
    <input type="text" name="username" value="<?= e($user['email']) ?>" autocomplete="username" hidden>
    <?= password_input('current', 'Current password', 'current-password', 1) ?>
    <?= password_input('new', 'New password', 'new-password') ?>
    <?= password_input('confirm', 'Confirm new password', 'new-password') ?>
  </div>
  <div class="card-f row"><span class="muted small grow">Changing your password signs you out on every other device.</span><?= btn('Update password', ['variant' => 'primary', 'type' => 'submit', 'icon' => 'key']) ?></div>
</form>
<?php cms_footer();

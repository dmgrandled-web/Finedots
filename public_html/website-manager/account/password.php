<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
cms_header(['title' => 'Change password', 'section' => '', 'crumbs' => [['Account', null], ['Change password', null]]]);
echo page_head('Change password', 'Use at least 12 characters. A passphrase of several words works well.');
echo demo_note('Passwords are not stored in Phase 1. From Phase 2 they are hashed with password_hash() and every other session is signed out after a change.');
?>
<form class="card" style="max-width:560px" data-demo-form="Change password">
  <?= csrf_field() ?>
  <div class="card-b stack">
    <?php foreach (['current' => 'Current password', 'new' => 'New password', 'confirm' => 'Confirm new password'] as $n => $l): ?>
      <div class="field"><label for="pw-<?= $n ?>"><?= e($l) ?></label><div class="pw-field"><input class="input" id="pw-<?= $n ?>" type="password" autocomplete="<?= $n === 'current' ? 'current-password' : 'new-password' ?>" required minlength="<?= $n === 'current' ? 1 : 12 ?>"><button type="button" class="btn btn-ghost btn-sm btn-icon pw-toggle" data-pw-toggle aria-label="Show password"><svg class="i" aria-hidden="true"><use href="#i-eye"/></svg></button></div></div>
    <?php endforeach; ?>
  </div>
  <div class="card-f row"><span class="grow"></span><?= btn('Update password', ['variant' => 'primary', 'type' => 'submit', 'icon' => 'key']) ?></div>
</form>
<?php cms_footer();

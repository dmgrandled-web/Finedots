<?php
require __DIR__ . '/includes/bootstrap.php';
$sent = false;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && csrf_valid()) {
    // Phase 2: create a single-use, time-limited reset token and email it.
    // The response is always the same so it never reveals whether an account exists.
    $sent = true;
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Reset password · <?= e(CMS_NAME) ?></title>
<link rel="stylesheet" href="<?= e(asset('css/cms.min.css')) ?>">
</head>
<body>
<?= icon_sprite() ?>
<main class="auth-main" style="min-height:100vh">
  <form class="auth-card" method="post" action="<?= e(url('forgot-password')) ?>">
    <?= csrf_field() ?>
    <img src="<?= e(site_url('assets/images/Logos/FineDots Logo.png')) ?>" alt="FineDots" style="height:34px;width:auto">
    <div><h1>Reset your password</h1></div>
    <p>Enter the email address on your CMS account. If it matches an account, we will send a reset link that expires in 30 minutes.</p>
    <?php if ($sent): ?>
      <div class="alert alert-info" role="status"><?= icon('info') ?><span>Phase 1 preview: no email was sent. In Phase 2 this screen always shows the same confirmation, whether or not the address exists.</span></div>
    <?php endif; ?>
    <div class="field"><label for="email">Email address</label><input class="input" id="email" name="email" type="email" autocomplete="email" required></div>
    <button class="btn btn-primary btn-block" type="submit"><?= icon('send') ?><span>Send reset link</span></button>
    <a class="btn btn-ghost btn-block" href="<?= e(url('login')) ?>"><?= icon('chevron-left') ?><span>Back to sign in</span></a>
  </form>
</main>
</body>
</html>

<?php
require __DIR__ . '/includes/bootstrap.php';

$error = '';
$info = $_SESSION['flash_login'] ?? '';
unset($_SESSION['flash_login']);
$next = cms_safe_next(is_string($_GET['next'] ?? null) ? $_GET['next'] : '');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    if (!csrf_valid()) {
        $error = 'Your session expired. Please try again.';
    } elseif ($login === '' || $password === '') {
        $error = 'Enter your email or username and your password.';
    } else {
        /*
         * PHASE 1 ONLY: credentials are NOT checked. The form opens a demo
         * session so the UI can be reviewed. Phase 2 replaces this block with
         * password_verify() against cms_users, rate limiting and lockout.
         */
        session_regenerate_id(true);
        $_SESSION['cms_user'] = ['id' => 1, 'name' => 'Demo Super Admin', 'role' => 'Super Admin', 'email' => 'superadmin@example.com'];
        $_SESSION['cms_csrf'] = bin2hex(random_bytes(32));
        header('Location: ' . cms_safe_next((string) ($_POST['next'] ?? '')));
        exit;
    }
}
?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title>Sign in · <?= e(CMS_NAME) ?></title>
<link rel="icon" href="<?= e(site_url('assets/images/Logos/FineDots-Logo.ico')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/cms.min.css')) ?>">
<script src="<?= e(asset('js/cms.js')) ?>" defer></script>
</head>
<body>
<?= icon_sprite() ?>
<div class="auth">
  <section class="auth-side" aria-hidden="true">
    <div class="sb-logo"><img src="<?= e(site_url('assets/images/Logos/FineDots-white-logo.png')) ?>" alt="" width="44" height="34"><span class="sb-word">FineDots <small>CMS</small></span></div>
    <div>
      <h2>Website Management Portal</h2>
      <p>Manage products, solutions, blogs, downloads and testimonials on finedots.in without editing code.</p>
      <ul>
        <li><?= icon('check') ?>Draft, preview and publish with version history</li>
        <li><?= icon('check') ?>Role-based access for your team</li>
        <li><?= icon('check') ?>Recycle Bin for safe deletion</li>
      </ul>
    </div>
    <small>&copy; <?= date('Y') ?> <?= e(CMS_COMPANY) ?></small>
  </section>
  <main class="auth-main">
    <form class="auth-card" method="post" action="<?= e(url('login')) ?>" novalidate>
      <?= csrf_field() ?>
      <input type="hidden" name="next" value="<?= e($next) ?>">
      <div>
        <h1>Sign in</h1>
      </div>
      <p>to <?= e(CMS_NAME) ?></p>
      <div class="alert alert-info"><?= icon('info') ?><span><strong>Phase 1 preview.</strong> Sign-in is not connected yet. Enter any email and password to open the demo portal.</span></div>
      <?php if ($error): ?><div class="alert alert-error" role="alert"><?= icon('alert') ?><span><?= e($error) ?></span></div><?php endif; ?>
      <?php if ($info): ?><div class="alert alert-ok" role="status"><?= icon('check') ?><span><?= e($info) ?></span></div><?php endif; ?>
      <div class="field">
        <label for="login">Email or username</label>
        <input class="input" id="login" name="login" autocomplete="username" required autofocus value="<?= e((string) ($_POST['login'] ?? '')) ?>">
      </div>
      <div class="field">
        <label for="password">Password</label>
        <div class="pw-field">
          <input class="input" id="password" name="password" type="password" autocomplete="current-password" required>
          <button type="button" class="btn btn-ghost btn-sm btn-icon pw-toggle" data-pw-toggle aria-label="Show password"><svg class="i" aria-hidden="true"><use href="#i-eye"/></svg></button>
        </div>
      </div>
      <div class="auth-row">
        <label class="switch"><input type="checkbox" name="remember" value="1"><span class="track"></span>Keep me signed in on this device</label>
        <a href="<?= e(url('forgot-password')) ?>">Forgot password?</a>
      </div>
      <button type="submit" class="btn btn-primary btn-block"><?= icon('lock') ?><span>Secure sign in</span></button>
      <div class="auth-foot"><?= icon('shield') ?><span>Authorised FineDots staff only. Sign-in attempts are logged.</span></div>
    </form>
  </main>
</div>
</body>
</html>

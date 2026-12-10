<?php
/** Page shell: sidebar, top bar, shared modals. */

function cms_nav(): array
{
    return [
        'Overview' => [
            'dashboard' => ['Dashboard', 'dashboard', 'dashboard'],
        ],
        'Website content' => [
            'products' => ['Products', 'box', 'products/index'],
            'solutions' => ['Solutions', 'layers', 'solutions/index'],
            'blogs' => ['Blogs', 'file-text', 'blogs/index'],
            'downloads' => ['Downloads', 'download', 'downloads/index'],
            'reviews' => ['Google Reviews', 'star', 'reviews/index'],
        ],
        'Performance' => [
            'analytics' => ['Website Analytics', 'chart', 'analytics/index'],
        ],
        'Resources' => [
            'media' => ['Media Library', 'image', 'media/index'],
            'trash' => ['Recycle Bin', 'trash', 'trash/index'],
        ],
        'Administration' => [
            'users' => ['User Management', 'users', 'users/index'],
            'activity' => ['Activity Log', 'activity', 'activity/index'],
            'settings' => ['Settings', 'settings', 'settings/index'],
        ],
    ];
}

/**
 * $page: title, section, crumbs (list of [label, url|null]), body_class, scripts (extra JS files under assets/)
 */
function cms_header(array $page): void
{
    $user = cms_user() ?? ['id' => 0, 'name' => 'Guest', 'role' => '', 'email' => ''];
    $title = $page['title'] ?? 'Dashboard';
    $section = $page['section'] ?? '';
    $crumbs = $page['crumbs'] ?? [];
    $initials = implode('', array_map(static fn($w) => mb_substr($w, 0, 1), array_slice(preg_split('/\s+/', trim($user['name'])), -2)));
    ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<title><?= e($title) ?> · <?= e(CMS_NAME) ?></title>
<link rel="icon" href="<?= e(site_url('assets/images/Logos/FineDots-Logo.ico')) ?>">
<link rel="preload" href="<?= e(site_url('assets/fonts/PlusJakartaSans-Latin.woff2')) ?>" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/cms.min.css')) ?>">
<script src="<?= e(asset('js/cms.js')) ?>" defer></script>
<?php foreach ((array) ($page['scripts'] ?? []) as $script): ?><script src="<?= e(asset($script)) ?>" defer></script>
<?php endforeach; ?>
</head>
<body class="<?= e($page['body_class'] ?? '') ?>" data-site-base="<?= e(SITE_BASE) ?>" data-upload-url="<?= e(url('api/media-upload')) ?>">
<?= icon_sprite() ?>
<a class="skip-link" href="#main">Skip to content</a>
<div class="app" id="app">
  <aside class="sidebar" id="sidebar" aria-label="Main navigation">
    <div class="sb-brand">
      <a href="<?= e(url('dashboard')) ?>" class="sb-logo" aria-label="FineDots CMS dashboard">
        <img src="<?= e(site_url('assets/images/Logos/FineDots-white-logo.png')) ?>" alt="" width="36" height="28">
        <span class="sb-word">FineDots <small>CMS</small></span>
      </a>
      <button type="button" class="sb-collapse" data-sidebar-collapse aria-label="Collapse sidebar" title="Collapse sidebar"><?= icon('collapse') ?></button>
    </div>
    <nav class="sb-nav">
      <?php foreach (cms_nav() as $group => $items): $items = array_filter($items, static fn($k) => can($k, 'view'), ARRAY_FILTER_USE_KEY); if (!$items) { continue; } ?>
        <div class="sb-group">
          <div class="sb-label"><?= e($group) ?></div>
          <?php foreach ($items as $key => [$label, $ico, $path]): ?>
            <a href="<?= e(url($path)) ?>" class="sb-link<?= $key === $section ? ' is-active' : '' ?>"<?= $key === $section ? ' aria-current="page"' : '' ?> title="<?= e($label) ?>">
              <?= icon($ico) ?><span><?= e($label) ?></span>
              <?php if ($key === 'trash' && ($tc = count(content_trash()))): ?><span class="sb-count"><?= $tc ?></span><?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </nav>
    <div class="sb-foot">
      <span class="sb-phase"><?= icon('shield') ?><span>Signed in as <?= e($user['role']) ?></span></span>
    </div>
  </aside>
  <div class="sb-backdrop" data-sidebar-close></div>

  <div class="main">
    <header class="topbar">
      <button type="button" class="btn btn-ghost btn-icon tb-menu" data-sidebar-open aria-label="Open navigation"><?= icon('menu') ?></button>
      <div class="tb-title">
        <nav class="crumbs" aria-label="Breadcrumb">
          <a href="<?= e(url('dashboard')) ?>"><?= icon('home') ?><span class="sr-only">Dashboard</span></a>
          <?php foreach ($crumbs as [$label, $href]): ?>
            <?= icon('chevron-right', 'crumb-sep') ?>
            <?php if ($href): ?><a href="<?= e($href) ?>"><?= e($label) ?></a><?php else: ?><span aria-current="page"><?= e($label) ?></span><?php endif; ?>
          <?php endforeach; ?>
        </nav>
        <div class="tb-page"><?= e($title) ?></div>
      </div>
      <form class="tb-search" role="search" action="<?= e(url('search')) ?>" method="get">
        <?= icon('search') ?>
        <input type="search" name="q" placeholder="Search products, solutions, blogs…" aria-label="Search all content" value="<?= e(q('q')) ?>">
        <kbd>/</kbd>
      </form>
      <div class="tb-actions">
        <a class="btn btn-secondary btn-sm tb-live" href="<?= e(CMS_LIVE_SITE) ?>" target="_blank" rel="noopener"><?= icon('external') ?><span>View live website</span></a>
        <?php $notes = cms_notifications(); ?>
        <div class="dropdown">
          <button type="button" class="btn btn-ghost btn-icon tb-bell" data-dropdown aria-label="Notifications" aria-haspopup="true" aria-expanded="false"><?= icon('bell') ?><?php if ($notes): ?><span class="bell-dot"></span><?php endif; ?></button>
          <div class="dropdown-menu dropdown-wide" role="menu">
            <div class="dd-head">Notifications</div>
            <?php foreach ($notes as [$ico, $strong, $text, $href]): ?>
              <a class="dd-note" href="<?= e($href) ?>"><?= icon($ico) ?><span><strong><?= e($strong) ?></strong> <?= e($text) ?></span></a>
            <?php endforeach; ?>
            <?php if (!$notes): ?><div class="dd-note muted">Nothing needs your attention.</div><?php endif; ?>
          </div>
        </div>
        <div class="dropdown">
          <button type="button" class="tb-profile" data-dropdown aria-haspopup="true" aria-expanded="false">
            <span class="avatar"><?= e($initials) ?></span>
            <span class="tb-profile-text"><strong><?= e($user['name']) ?></strong><small><?= e($user['role']) ?></small></span>
            <?= icon('chevron-down') ?>
          </button>
          <div class="dropdown-menu" role="menu">
            <div class="dd-head"><?= e($user['email']) ?></div>
            <a class="dropdown-item" role="menuitem" href="<?= e(url('account/password')) ?>"><?= icon('key') ?>Change password</a>
            <?php if (can('activity')): ?><a class="dropdown-item" role="menuitem" href="<?= e(url('activity/index', ['user' => $user['id']])) ?>"><?= icon('activity') ?>My activity</a><?php endif; ?>
            <hr>
            <form method="post" action="<?= e(url('logout')) ?>"><?= csrf_field() ?><button type="submit" class="dropdown-item is-danger" role="menuitem"><?= icon('logout') ?>Sign out</button></form>
          </div>
        </div>
      </div>
    </header>
    <main class="content" id="main" tabindex="-1">
<?php
}

function cms_footer(): void
{
    ?>
    </main>
    <footer class="app-foot">
      <span>&copy; <?= date('Y') ?> <?= e(CMS_COMPANY) ?></span>
      <span><?= e(CMS_NAME) ?> · Times shown in Asia/Kolkata</span>
    </footer>
  </div>
</div>

<!-- Confirm dialog (delete / permanent delete) -->
<div class="modal" id="modal-confirm" role="dialog" aria-modal="true" aria-labelledby="confirm-title" hidden>
  <div class="modal-box modal-sm">
    <div class="modal-icon"><?= icon('trash') ?></div>
    <h2 id="confirm-title">Move to Recycle Bin?</h2>
    <p id="confirm-body">The item will be removed from the public website, navigation and sitemap. You can restore it from the Recycle Bin.</p>
    <div class="confirm-type" hidden>
      <label for="confirm-input">Type <strong>DELETE</strong> to confirm</label>
      <input class="input" id="confirm-input" autocomplete="off">
    </div>
    <div class="modal-actions">
      <button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>
      <button type="button" class="btn btn-danger" id="confirm-ok">Move to Recycle Bin</button>
    </div>
  </div>
</div>

<!-- Media picker (filled on first open) -->
<div class="modal" id="modal-media-picker" role="dialog" aria-modal="true" aria-labelledby="picker-title" hidden>
  <div class="modal-box modal-lg">
    <div class="modal-head"><h2 id="picker-title">Select from Media Library</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <div class="toolbar"><label class="search-field"><?= icon('search') ?><input type="search" placeholder="Search media…" aria-label="Search media" data-filter-grid="picker-grid"></label></div>
    <div class="media-grid media-grid-sm" id="picker-grid" data-src="<?= e(url('api/media-list')) ?>"><p class="muted small">Loading…</p></div>
    <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><button type="button" class="btn btn-primary" data-picker-insert>Use selected</button></div>
  </div>
</div>

<!-- Shared form for row actions (publish, hide, delete, restore, ...) -->
<form method="post" action="<?= e(url('action')) ?>" id="action-form" hidden>
  <?= csrf_field() ?>
  <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>">
</form>
<meta name="csrf" content="<?= e(csrf_token()) ?>" id="csrf-meta">

<div class="toasts" id="toasts" aria-live="polite"></div>
</body>
</html>
<?php
}

/** Real items that need attention, for the bell menu. */
function cms_notifications(): array
{
    $n = [];
    try {
        if (can('blogs', 'edit') && cms_table_exists('blog_comments')) {
            $pending = (int) db_val("SELECT COUNT(*) FROM blog_comments WHERE status = 'pending' AND parent_id IS NULL");
            if ($pending) {
                $n[] = ['message', $pending . ' comment' . ($pending === 1 ? '' : 's'), 'awaiting moderation', url('blogs/comments', ['status' => 'pending'])];
            }
        }
        foreach (content_types() as $key => $t) {
            if (!can($t['module'], 'publish')) {
                continue;
            }
            $c = (int) db_val("SELECT COUNT(*) FROM {$t['table']} WHERE status <> 'deleted' AND draft_data IS NOT NULL");
            if ($c) {
                $n[] = ['file', $c . ' ' . strtolower($c === 1 ? $t['label'] : $t['plural']), 'with unpublished changes', url($t['module'] . '/index', ['status' => 'changes'])];
            }
        }
    } catch (Throwable $e) {
        error_log('FineDots CMS: notifications failed: ' . get_class($e));
    }
    return $n;
}

/** Minimal page shell for signed-out screens (forgot password, set password, setup). */
function auth_shell_open(string $title): void
{
    ?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex, nofollow">
<meta name="referrer" content="no-referrer">
<title><?= e($title) ?> · <?= e(CMS_NAME) ?></title>
<link rel="icon" href="<?= e(site_url('assets/images/Logos/FineDots-Logo.ico')) ?>">
<link rel="stylesheet" href="<?= e(asset('css/cms.min.css')) ?>">
<script src="<?= e(asset('js/cms.js')) ?>" defer></script>
</head>
<body>
<?= icon_sprite() ?>
<main class="auth-main" style="min-height:100vh">
<?php
}

function auth_shell_close(): void
{
    echo "</main>\n</body>\n</html>\n";
}

function password_input(string $id, string $label, string $autocomplete, int $minlength = 12): string
{
    return '<div class="field"><label for="' . e($id) . '">' . e($label) . '</label><div class="pw-field"><input class="input" id="' . e($id) . '" name="' . e($id) . '" type="password" autocomplete="' . e($autocomplete) . '" required' . ($minlength > 1 ? ' minlength="' . $minlength . '"' : '') . ' maxlength="200"><button type="button" class="btn btn-ghost btn-sm btn-icon pw-toggle" data-pw-toggle aria-label="Show password"><svg class="i" aria-hidden="true"><use href="#i-eye"/></svg></button></div></div>';
}

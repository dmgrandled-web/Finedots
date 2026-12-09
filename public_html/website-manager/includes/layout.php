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
 * $page: title, section, crumbs (list of [label, url|null]), body_class
 */
function cms_header(array $page): void
{
    $user = cms_user() ?? ['name' => 'Guest', 'role' => '', 'email' => ''];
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
</head>
<body class="<?= e($page['body_class'] ?? '') ?>" data-site-base="<?= e(SITE_BASE) ?>">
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
      <?php foreach (cms_nav() as $group => $items): ?>
        <div class="sb-group">
          <div class="sb-label"><?= e($group) ?></div>
          <?php foreach ($items as $key => [$label, $ico, $path]): ?>
            <a href="<?= e(url($path)) ?>" class="sb-link<?= $key === $section ? ' is-active' : '' ?>"<?= $key === $section ? ' aria-current="page"' : '' ?> title="<?= e($label) ?>">
              <?= icon($ico) ?><span><?= e($label) ?></span>
              <?php if ($key === 'trash'): ?><span class="sb-count"><?= count(demo_trash()) ?></span><?php endif; ?>
            </a>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </nav>
    <div class="sb-foot">
      <span class="sb-phase"><?= icon('info') ?><span>Phase <?= CMS_PHASE ?> · UI preview</span></span>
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
        <div class="dropdown">
          <button type="button" class="btn btn-ghost btn-icon tb-bell" data-dropdown aria-label="Notifications" aria-haspopup="true" aria-expanded="false"><?= icon('bell') ?><span class="bell-dot"></span></button>
          <div class="dropdown-menu dropdown-wide" role="menu">
            <div class="dd-head">Notifications <span class="chip">Demo</span></div>
            <a class="dd-note" href="<?= e(url('blogs/comments')) ?>"><?= icon('message') ?><span><strong>1 comment</strong> awaiting moderation<small>2 days ago</small></span></a>
            <a class="dd-note" href="<?= e(url('products/edit', ['id' => 3])) ?>"><?= icon('file') ?><span><strong>Creative Displays</strong> draft is ready for review<small>3 days ago</small></span></a>
            <a class="dd-note" href="<?= e(url('analytics/index')) ?>"><?= icon('alert') ?><span><strong>Google Analytics</strong> is not connected<small>Settings › Integrations</small></span></a>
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
            <a class="dropdown-item" role="menuitem" href="<?= e(url('activity/index')) ?>"><?= icon('activity') ?>My activity</a>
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
      <span><?= e(CMS_NAME) ?> · Phase <?= CMS_PHASE ?> preview · Times shown in Asia/Kolkata</span>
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

<!-- Version history -->
<div class="modal" id="modal-history" role="dialog" aria-modal="true" aria-labelledby="history-title" hidden>
  <div class="modal-box">
    <div class="modal-head"><h2 id="history-title">Version history</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Version</th><th>Status</th><th>Edited by</th><th>Date</th><th>Note</th><th></th></tr></thead>
      <tbody>
      <?php foreach (demo_revisions() as $r): ?>
        <tr><td><strong>v<?= (int) $r['v'] ?></strong></td><td><?= status_badge($r['status']) ?></td><td><?= e($r['by']) ?></td><td><?= e(fmt_date($r['date'])) ?></td><td><?= e($r['note']) ?></td>
        <td class="t-right"><?= $r['status'] === 'archived' ? btn('Restore', ['size' => 'sm', 'icon' => 'restore', 'attrs' => demo_attr('Restore version')]) : btn('Compare', ['size' => 'sm', 'variant' => 'ghost', 'attrs' => demo_attr('Compare versions')]) ?></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <p class="muted small">Demo revisions. Restoring a version creates a new draft; it never overwrites the live page until published.</p>
  </div>
</div>

<!-- Media picker -->
<div class="modal" id="modal-media-picker" role="dialog" aria-modal="true" aria-labelledby="picker-title" hidden>
  <div class="modal-box modal-lg">
    <div class="modal-head"><h2 id="picker-title">Select from Media Library</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <div class="toolbar"><label class="search-field"><?= icon('search') ?><input type="search" placeholder="Search media…" aria-label="Search media" data-filter-grid="picker-grid"></label><?= btn('Upload new', ['size' => 'sm', 'icon' => 'upload', 'attrs' => demo_attr('Upload')]) ?></div>
    <div class="media-grid media-grid-sm" id="picker-grid">
      <?php foreach (demo_media() as $m): if ($m['mime'] === 'application/pdf') { continue; } ?>
        <button type="button" class="media-tile" data-pick data-name="<?= e(strtolower($m['name'])) ?>"><img src="<?= e(site_url($m['path'])) ?>" alt="" loading="lazy"><span><?= e($m['name']) ?></span></button>
      <?php endforeach; ?>
    </div>
    <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><button type="button" class="btn btn-primary" <?= demo_attr('Insert selected media') ?>>Insert selected</button></div>
  </div>
</div>

<div class="toasts" id="toasts" aria-live="polite"></div>
</body>
</html>
<?php
}

<?php
require __DIR__ . '/includes/bootstrap.php';
$user = cms_require_login();

$counts = demo_status_counts();
$stats = [
    ['Products', count(demo_products()), 'box', 'products/index'],
    ['Solutions', count(demo_solutions()), 'layers', 'solutions/index'],
    ['Blogs', count(demo_blogs()), 'file-text', 'blogs/index'],
    ['Downloads', count(demo_downloads()), 'download', 'downloads/index'],
    ['Website reviews', count(demo_testimonials()), 'star', 'reviews/index'],
    ['Published', $counts['published'], 'send', null],
    ['Drafts', $counts['draft'], 'edit', null],
    ['Hidden', $counts['hidden'], 'eye-off', null],
];

$recent = [];
foreach (demo_products() as $p) { $recent[] = ['Product', $p['name'], $p['updated'], $p['by'], $p['status'], url('products/edit', ['id' => $p['id']])]; }
foreach (demo_solutions() as $s) { $recent[] = ['Solution', $s['name'], $s['updated'], $s['by'], $s['status'], url('solutions/edit', ['id' => $s['id']])]; }
foreach (demo_blogs() as $b) { if ($b['source'] === 'local') { $recent[] = ['Blog', $b['title'], $b['updated'], $b['author'], $b['status'], url('blogs/edit', ['id' => $b['id']])]; } }
usort($recent, static fn($a, $b) => strcmp($b[2], $a[2]));
$drafts = array_values(array_filter($recent, static fn($r) => $r[4] === 'draft'));
$activityIcons = ['published' => 'send', 'edited' => 'edit', 'created' => 'plus', 'deleted' => 'trash', 'uploaded' => 'upload', 'login' => 'lock', 'hidden' => 'eye-off', 'restored' => 'restore', 'permissions' => 'shield'];

cms_header(['title' => 'Dashboard', 'section' => 'dashboard', 'crumbs' => [['Dashboard', null]]]);
$first = explode(' ', $user['name'])[0];
echo page_head('Welcome back, ' . $first, 'Here is what is happening across finedots.in.', btn('View live website', ['icon' => 'external', 'href' => CMS_LIVE_SITE, 'external' => true]) . btn('Add product', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('products/edit', ['new' => 1])]));
echo demo_note('All counts, activity and statuses below are demonstration data. Live counts are read from the CMS database from Phase 2.');
?>
<div class="stats">
  <?php foreach ($stats as [$label, $n, $ico, $href]): ?>
    <<?= $href ? 'a href="' . e(url($href)) . '"' : 'div' ?> class="stat">
      <div class="stat-top"><span><?= e($label) ?></span><span class="stat-ico"><?= icon($ico) ?></span></div>
      <div class="stat-val"><?= (int) $n ?></div>
    </<?= $href ? 'a' : 'div' ?>>
  <?php endforeach; ?>
  <a class="stat stat-na" href="<?= e(url('analytics/index')) ?>">
    <div class="stat-top"><span>Website visitors</span><span class="stat-ico"><?= icon('chart') ?></span></div>
    <div class="stat-val">Not connected</div>
    <div class="stat-sub">Connect Google Analytics</div>
  </a>
</div>

<div class="grid grid-main-side">
  <div class="stack" style="gap:16px">
    <section class="card">
      <header class="card-h"><h2>Quick actions</h2></header>
      <div class="card-b quick">
        <a href="<?= e(url('products/edit', ['new' => 1])) ?>"><?= icon('box') ?>Add product</a>
        <a href="<?= e(url('solutions/edit', ['new' => 1])) ?>"><?= icon('layers') ?>Add solution</a>
        <a href="<?= e(url('blogs/edit', ['new' => 1])) ?>"><?= icon('file-text') ?>Create blog</a>
        <a href="<?= e(url('downloads/edit', ['new' => 1])) ?>"><?= icon('upload') ?>Upload download</a>
        <a href="<?= e(url('reviews/edit', ['new' => 1])) ?>"><?= icon('star') ?>Add testimonial</a>
        <a href="https://analytics.google.com/" target="_blank" rel="noopener"><?= icon('chart') ?>Open Google Analytics</a>
        <a href="<?= e(CMS_LIVE_SITE) ?>" target="_blank" rel="noopener"><?= icon('globe') ?>View live website</a>
      </div>
    </section>

    <section class="card">
      <header class="card-h"><div><h2>Recently modified content</h2><p>Latest edits across all modules</p></div><?= btn('Activity log', ['size' => 'sm', 'variant' => 'ghost', 'href' => url('activity/index')]) ?></header>
      <div class="table-wrap">
        <table class="table table-cards">
          <thead><tr><th>Content</th><th>Type</th><th>Status</th><th>Updated</th><th>By</th></tr></thead>
          <tbody>
          <?php foreach (array_slice($recent, 0, 6) as [$type, $name, $date, $by, $status, $href]): ?>
            <tr>
              <td><a class="cell-main" href="<?= e($href) ?>"><strong><?= e($name) ?></strong></a></td>
              <td data-label="Type"><span class="chip"><?= e($type) ?></span></td>
              <td data-label="Status"><?= status_badge($status) ?></td>
              <td data-label="Updated" class="nowrap"><?= e(fmt_date($date)) ?></td>
              <td data-label="By"><?= e($by) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="card">
      <header class="card-h"><h2>Management modules</h2></header>
      <div class="card-b modules">
        <?php foreach (['Products' => ['box', 'products/index', 'Product pages, specs and carousel'], 'Solutions' => ['layers', 'solutions/index', 'Industry solution pages'], 'Blogs' => ['file-text', 'blogs/index', 'Articles and comments'], 'Downloads' => ['download', 'downloads/index', 'Brochures, media and software'], 'Reviews' => ['star', 'reviews/index', 'Testimonials and Google reviews'], 'Media Library' => ['image', 'media/index', 'Images, PDFs and video']] as $label => [$ico, $href, $desc]): ?>
          <a class="module" href="<?= e(url($href)) ?>"><span class="stat-ico"><?= icon($ico) ?></span><span><strong><?= e($label) ?></strong><small><?= e($desc) ?></small></span></a>
        <?php endforeach; ?>
      </div>
    </section>
  </div>

  <div class="stack" style="gap:16px">
    <section class="card">
      <header class="card-h"><h2>Connection status</h2></header>
      <div class="status-list">
        <div><span class="row"><?= icon('globe') ?>Website (finedots.in)</span><span class="conn conn-off">Not checked</span></div>
        <div><span class="row"><?= icon('database') ?>CMS database</span><span class="conn conn-off">Not connected · Phase 2</span></div>
        <div><span class="row"><?= icon('chart') ?>Google Analytics 4</span><span class="conn conn-off">Not connected</span></div>
        <div><span class="row"><?= icon('file-text') ?>Zoho Sites blog feed</span><span class="conn conn-off">Not checked</span></div>
      </div>
      <div class="card-f small muted">Statuses are real checks from Phase 2 onwards. Nothing here is simulated as “connected”.</div>
    </section>

    <section class="card">
      <header class="card-h"><h2>Drafts awaiting publication</h2><span class="chip"><?= count($drafts) ?></span></header>
      <ul class="list">
        <?php foreach ($drafts as [$type, $name, $date, $by, , $href]): ?>
          <li><span class="act-ico act-edited"><?= icon('edit') ?></span><div class="grow"><strong><?= e($name) ?></strong><small><?= e($type) ?> · <?= e($by) ?> · <?= e(fmt_date($date)) ?></small></div><?= btn('Review', ['size' => 'sm', 'href' => $href]) ?></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="card">
      <header class="card-h"><h2>Recent activity</h2><?= btn('View all', ['size' => 'sm', 'variant' => 'ghost', 'href' => url('activity/index')]) ?></header>
      <ul class="list">
        <?php foreach (array_slice(demo_activity(), 0, 6) as [$date, $who, $type, $what, $target]): ?>
          <li><span class="act-ico act-<?= e($type) ?>"><?= icon($activityIcons[$type] ?? 'activity') ?></span><div class="grow"><strong><?= e($what) ?><?= $target !== '' ? ' · ' . e($target) : '' ?></strong><small><?= e($who) ?> · <?= e(fmt_date($date)) ?></small></div></li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</div>
<?php cms_footer();

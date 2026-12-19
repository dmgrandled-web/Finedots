<?php
require __DIR__ . '/includes/bootstrap.php';
$user = cms_require_login();

$totals = ['published' => 0, 'draft' => 0, 'hidden' => 0, 'changes' => 0];
$stats = [];
$recent = [];
$drafts = [];
foreach (['product' => 'box', 'solution' => 'layers', 'blog' => 'file-text', 'download' => 'download', 'review' => 'star'] as $type => $ico) {
    $t = content_type($type);
    if (!can($t['module'], 'view')) {
        continue;
    }
    $c = content_counts($type);
    foreach ($totals as $k => $_) {
        $totals[$k] += $c[$k];
    }
    $stats[] = [$type === 'review' ? 'Website testimonials' : $t['plural'], $c['all'], $ico, $t['module'] . '/index'];
    foreach (db_all("SELECT c.id, c.title, c.status, c.updated_at, c.draft_data IS NOT NULL AS has_changes, u.name AS by_name FROM {$t['table']} c LEFT JOIN cms_users u ON u.id = c.updated_by WHERE c.status <> 'deleted' ORDER BY c.updated_at DESC LIMIT 6") as $r) {
        $row = [$t['label'], $r['title'], $r['updated_at'], $r['by_name'] ?? '—', $r['status'], url($t['module'] . '/edit', ['id' => $r['id']]), (bool) $r['has_changes']];
        $recent[] = $row;
        if ($r['status'] === 'draft' || $r['has_changes']) {
            $drafts[] = $row;
        }
    }
}
$stats[] = ['Published', $totals['published'], 'send', null];
$stats[] = ['Drafts', $totals['draft'], 'edit', null];
$stats[] = ['Hidden', $totals['hidden'], 'eye-off', null];
usort($recent, static fn($a, $b) => strcmp((string) $b[2], (string) $a[2]));
usort($drafts, static fn($a, $b) => strcmp((string) $b[2], (string) $a[2]));
$activity = can('activity', 'view')
    ? db_all('SELECT created_at, user_name, action, summary FROM cms_activity_log ORDER BY id DESC LIMIT 6')
    : db_all('SELECT created_at, user_name, action, summary FROM cms_activity_log WHERE user_id = ? ORDER BY id DESC LIMIT 6', [$user['id']]);
$pendingComments = cms_table_exists('blog_comments') && can('blogs', 'view') ? (int) db_val("SELECT COUNT(*) FROM blog_comments WHERE status = 'pending' AND parent_id IS NULL") : 0;
$quick = array_filter([
    can('products', 'create') ? [url('products/edit'), 'box', 'Add product'] : null,
    can('solutions', 'create') ? [url('solutions/edit'), 'layers', 'Add solution'] : null,
    can('blogs', 'create') ? [url('blogs/edit'), 'file-text', 'Create blog'] : null,
    can('downloads', 'create') ? [url('downloads/edit'), 'upload', 'Add download'] : null,
    can('reviews', 'create') ? [url('reviews/edit'), 'star', 'Add testimonial'] : null,
    can('media', 'create') ? [url('media/index'), 'image', 'Upload media'] : null,
]);

cms_header(['title' => 'Dashboard', 'section' => 'dashboard', 'crumbs' => [['Dashboard', null]]]);
$first = explode(' ', $user['name'])[0];
echo page_head('Welcome back, ' . $first, 'Here is what is happening across finedots.in.', btn('View live website', ['icon' => 'external', 'href' => CMS_LIVE_SITE, 'external' => true]) . (can('products', 'create') ? btn('Add product', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('products/edit')]) : ''));
if ($pendingComments) {
    echo note_box($pendingComments . ' blog comment' . ($pendingComments === 1 ? ' is' : 's are') . ' waiting for moderation.', 'Comments:');
}
?>
<div class="stats">
  <?php foreach ($stats as [$label, $n, $ico, $href]): ?>
    <<?= $href ? 'a href="' . e(url($href)) . '"' : 'div' ?> class="stat">
      <div class="stat-top"><span><?= e($label) ?></span><span class="stat-ico"><?= icon($ico) ?></span></div>
      <div class="stat-val"><?= (int) $n ?></div>
    </<?= $href ? 'a' : 'div' ?>>
  <?php endforeach; ?>
  <?php
  $visitors = null;
  $visitorsNote = 'Connect Google Analytics';
  if (can('analytics', 'view') && cms_ga4_problem() === '') {
      try {
          [$va, $vb] = cms_ga4_dates('30d');
          $visitors = (int) cms_ga4_report($va, $vb)['totals']['activeUsers'];
      } catch (CmsIntegrationError $e) {
          $visitorsNote = 'Google Analytics unavailable';
      }
  } ?>
  <a class="stat<?= $visitors === null ? ' stat-na' : '' ?>" href="<?= e(url('analytics/index')) ?>">
    <div class="stat-top"><span>Website visitors</span><span class="stat-ico"><?= icon('chart') ?></span></div>
    <div class="stat-val"><?= $visitors === null ? 'Not connected' : e(number_format($visitors)) ?></div>
    <div class="stat-sub"><?= $visitors === null ? e($visitorsNote) : 'Active users, last 30 days' ?></div>
  </a>
</div>

<div class="grid grid-main-side">
  <div class="stack" style="gap:16px">
    <section class="card">
      <header class="card-h"><h2>Quick actions</h2></header>
      <div class="card-b quick">
        <?php foreach ($quick as [$href, $ico, $label]): ?><a href="<?= e($href) ?>"><?= icon($ico) ?><?= e($label) ?></a><?php endforeach; ?>
        <a href="https://analytics.google.com/" target="_blank" rel="noopener"><?= icon('chart') ?>Open Google Analytics</a>
        <a href="<?= e(CMS_LIVE_SITE) ?>" target="_blank" rel="noopener"><?= icon('globe') ?>View live website</a>
      </div>
    </section>

    <section class="card">
      <header class="card-h"><div><h2>Recently modified content</h2><p>Latest edits across all modules</p></div><?= can('activity', 'view') ? btn('Activity log', ['size' => 'sm', 'variant' => 'ghost', 'href' => url('activity/index')]) : '' ?></header>
      <div class="table-wrap">
        <table class="table table-cards">
          <thead><tr><th>Content</th><th>Type</th><th>Status</th><th>Updated</th><th>By</th></tr></thead>
          <tbody>
          <?php if (!$recent): ?><tr class="empty-row"><td colspan="5">No content yet. Existing website content is imported in the content migration phase.</td></tr><?php endif; ?>
          <?php foreach (array_slice($recent, 0, 6) as [$type, $name, $date, $by, $status, $href, $changes]): ?>
            <tr>
              <td><a class="cell-main" href="<?= e($href) ?>"><strong><?= e($name) ?></strong></a></td>
              <td data-label="Type"><span class="chip"><?= e($type) ?></span></td>
              <td data-label="Status"><?= status_badge($status, $changes && $status !== 'draft') ?></td>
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
        <div><span class="row"><?= icon('database') ?>WMS database</span><span class="conn conn-ok">Connected</span></div>
        <div><span class="row"><?= icon('globe') ?>Website reads WMS content</span><?= fdc_enabled() ? '<span class="conn conn-ok">On</span>' : '<span class="conn conn-off">Off</span>' ?></div>
        <?php foreach ([['chart', 'Google Analytics 4', 'ga4', cms_ga4_problem()], ['star', 'Google Business Profile', 'gbp', cms_gbp_problem()], ['file-text', 'Zoho Sites blog feed', 'zoho', '']] as [$ico, $label, $svc, $prob]): [$cls, $state, $detail] = $svc === 'ga4' ? cms_ga4_chip() : cms_int_chip($svc, $prob); ?>
        <div><span class="row"><?= icon($ico) ?><?= e($label) ?></span><span class="conn <?= e($cls) ?>" title="<?= e($detail) ?>"><?= e($state) ?></span></div>
        <?php endforeach; ?>
      </div>
      <div class="card-f small muted">Only real, checked connections are shown as connected.</div>
    </section>

    <section class="card">
      <header class="card-h"><h2>Drafts awaiting publication</h2><span class="chip"><?= count($drafts) ?></span></header>
      <ul class="list">
        <?php if (!$drafts): ?><li class="muted small">Nothing is waiting to be published.</li><?php endif; ?>
        <?php foreach (array_slice($drafts, 0, 8) as [$type, $name, $date, $by, , $href]): ?>
          <li><span class="act-ico act-edited"><?= icon('edit') ?></span><div class="grow"><strong><?= e($name) ?></strong><small><?= e($type) ?> · <?= e($by) ?> · <?= e(fmt_date($date)) ?></small></div><?= btn('Review', ['size' => 'sm', 'href' => $href]) ?></li>
        <?php endforeach; ?>
      </ul>
    </section>

    <section class="card">
      <header class="card-h"><h2><?= can('activity', 'view') ? 'Recent activity' : 'Your recent activity' ?></h2><?= btn('View all', ['size' => 'sm', 'variant' => 'ghost', 'href' => url('activity/index', can('activity', 'view') ? [] : ['user' => $user['id']])]) ?></header>
      <ul class="list">
        <?php if (!$activity): ?><li class="muted small">No activity yet.</li><?php endif; ?>
        <?php foreach ($activity as $a): ?>
          <li><span class="act-ico act-<?= e($a['action']) ?>"><?= icon(CMS_ACTIVITY_ICONS[$a['action']] ?? 'activity') ?></span><div class="grow"><strong><?= e(activity_summary((string) $a['summary'])) ?></strong><small><?= e($a['user_name']) ?> · <?= e(fmt_date($a['created_at'])) ?></small></div></li>
        <?php endforeach; ?>
      </ul>
    </section>
  </div>
</div>
<?php cms_footer();

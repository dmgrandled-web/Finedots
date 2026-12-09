<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('analytics', 'view');
$range = q('range', '30d');
$ranges = ['today' => 'Today', 'yesterday' => 'Yesterday', '7d' => 'Last 7 days', '30d' => 'Last 30 days', 'month' => 'This month', 'last-month' => 'Last month', 'custom' => 'Custom'];
$metrics = [['Total users', 'users'], ['Active users', 'user'], ['New users', 'plus'], ['Sessions', 'activity'], ['Page views', 'eye'], ['Avg. engagement time', 'clock'], ['Engagement rate', 'zap'], ['Key events', 'star']];
$conversions = ['Website enquiries', 'Quote button clicks', 'Contact button clicks', 'Download clicks', 'Newsletter subscriptions'];
$empty = static fn(string $label, string $cls = '') => '<div class="chart-empty ' . $cls . '">' . icon('chart') . '<span>' . e($label) . '</span></div>';
cms_header(['title' => 'Website Analytics', 'section' => 'analytics', 'crumbs' => [['Performance', null], ['Website Analytics', null]]]);
echo page_head('Website Analytics', 'Traffic and conversions for finedots.in from Google Analytics 4.', btn('Open Google Analytics', ['variant' => 'primary', 'icon' => 'external', 'href' => 'https://analytics.google.com/', 'external' => true]));
?>
<div class="not-connected">
  <span class="stat-ico"><?= icon('alert') ?></span>
  <div class="grow">
    <strong>Not connected</strong>
    <p>The website already sends data to GA4 (tag <code><?= e(CMS_GA4_MEASUREMENT_ID) ?></code> in the site header). To show reports here, add the GA4 property ID and a read-only service account in Settings. No numbers are shown until real data is available.</p>
  </div>
  <?= btn('Connect in Settings', ['icon' => 'settings', 'href' => url('settings/index') . '#integrations']) ?>
</div>

<div class="toolbar card" style="margin-bottom:16px">
  <div class="seg" role="group" aria-label="Date range">
    <?php foreach ($ranges as $k => $l): ?><a href="<?= e(url('analytics/index', ['range' => $k])) ?>" class="<?= $range === $k ? 'is-active' : '' ?>"><?= e($l) ?></a><?php endforeach; ?>
  </div>
  <?php if ($range === 'custom'): ?>
    <input class="input select-sm" type="date" aria-label="From date"> <span class="muted">to</span> <input class="input select-sm" type="date" aria-label="To date">
  <?php endif; ?>
  <span class="spacer"></span>
  <div class="seg" role="group" aria-label="Granularity"><button type="button" class="is-active">Daily</button><button type="button">Weekly</button><button type="button">Monthly</button></div>
</div>

<div class="stats">
  <?php foreach ($metrics as [$label, $ico]): ?>
    <div class="stat stat-na"><div class="stat-top"><span><?= e($label) ?></span><span class="stat-ico"><?= icon($ico) ?></span></div><div class="stat-val">—</div><div class="stat-sub">Not connected</div></div>
  <?php endforeach; ?>
</div>

<div class="grid grid-main-side" style="margin-bottom:16px">
  <section class="card"><header class="card-h"><div><h2>Website traffic over time</h2><p>Users and sessions</p></div></header><?= $empty('Traffic chart appears after GA4 is connected') ?></section>
  <section class="card"><header class="card-h"><h2>Traffic acquisition</h2></header>
    <ul class="list">
      <?php foreach (['Organic search', 'Direct', 'Social', 'Paid advertising', 'Referral'] as $ch): ?><li><span class="grow"><?= e($ch) ?></span><span class="metric-na">—</span></li><?php endforeach; ?>
    </ul>
  </section>
</div>
<div class="grid grid-3">
  <section class="card"><header class="card-h"><h2>Top visited pages</h2></header><?= $empty('No data yet', 'chart-empty-sm') ?></section>
  <section class="card"><header class="card-h"><h2>Devices</h2></header>
    <ul class="list"><?php foreach (['Desktop' => 'monitor', 'Mobile' => 'phone', 'Tablet' => 'tablet'] as $d => $i): ?><li><?= icon($i) ?><span class="grow"><?= e($d) ?></span><span class="metric-na">—</span></li><?php endforeach; ?></ul>
  </section>
  <section class="card"><header class="card-h"><h2>Audience by location</h2></header><?= $empty('No data yet', 'chart-empty-sm') ?></section>
</div>
<section class="card" style="margin-top:16px">
  <header class="card-h"><div><h2>Conversion performance</h2><p>Shown only for events that are actually tracked in GA4.</p></div></header>
  <div class="table-wrap"><table class="table table-cards">
    <thead><tr><th>Event</th><th>Tracked in GA4</th><th>Count</th><th>Conversion rate</th></tr></thead>
    <tbody><?php foreach ($conversions as $c): ?><tr><td><strong><?= e($c) ?></strong></td><td data-label="Tracked"><span class="conn conn-off">Unknown until connected</span></td><td data-label="Count">—</td><td data-label="Rate">—</td></tr><?php endforeach; ?></tbody>
  </table></div>
</section>
<?php cms_footer();

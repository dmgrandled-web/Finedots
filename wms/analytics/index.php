<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('analytics', 'view');
$range = array_key_exists(q('range'), CMS_GA4_RANGES) ? q('range') : '30d';
$grain = array_key_exists(q('grain'), CMS_GA4_GRAINS) ? q('grain') : 'daily';
[$start, $end] = cms_ga4_dates($range, q('from'), q('to'));
$ga4Cfg = cms_ga4_config();
$problem = $ga4Cfg['problem'] ?? '';
$report = null;
$error = '';
if ($problem === '') {
    try {
        $report = cms_ga4_report($start, $end, $grain);
    } catch (CmsIntegrationError $e) {
        $error = $e->getMessage();
    }
}
$metrics = [
    ['Total users', 'users', 'totalUsers', 'int'], ['Active users', 'user', 'activeUsers', 'int'], ['New users', 'plus', 'newUsers', 'int'],
    ['Sessions', 'activity', 'sessions', 'int'], ['Page views', 'eye', 'screenPageViews', 'int'], ['Avg. engagement time', 'clock', 'avgEngagement', 'time'],
    ['Engagement rate', 'zap', 'engagementRate', 'pct'], ['Key events', 'star', 'keyEvents', 'int'],
];
// The conversions the business cares about, and the GA4 event names that would carry them.
$conversions = [
    'Website enquiries' => ['generate_lead', 'form_submit', 'enquiry', 'contact_form_submit'],
    'Quote button clicks' => ['quote_click', 'get_quote', 'request_quote'],
    'Contact button clicks' => ['contact_click', 'click_contact', 'phone_click', 'whatsapp_click', 'email_click'],
    'Download clicks' => ['file_download'],
    'Newsletter subscriptions' => ['sign_up', 'newsletter_signup', 'subscribe'],
];
$fmt = static function (float $v, string $kind): string {
    if ($kind === 'pct') {
        return number_format($v * 100, 1) . '%';
    }
    if ($kind === 'time') {
        $s = (int) round($v);
        return $s >= 60 ? intdiv($s, 60) . 'm ' . str_pad((string) ($s % 60), 2, '0', STR_PAD_LEFT) . 's' : $s . 's';
    }
    return number_format($v);
};
$empty = static fn(string $label, string $cls = '') => '<div class="chart-empty ' . $cls . '">' . icon('chart') . '<span>' . e($label) . '</span></div>';
$q = static fn(array $over) => url('analytics/index', array_filter($over + ['range' => $range, 'grain' => $grain] + ($range === 'custom' ? ['from' => $start, 'to' => $end] : []), static fn($v) => $v !== ''));

/** Horizontal magnitude bars: [[label, value], ...]. */
$bars = static function (array $rows, string $unit, string $emptyText, ?callable $label = null) use ($empty): string {
    $rows = array_values(array_filter($rows, static fn($r) => $r[1] > 0));
    if (!$rows) {
        return $empty($emptyText, 'chart-empty-sm');
    }
    $max = max(array_column($rows, 1)) ?: 1;
    $sum = array_sum(array_column($rows, 1)) ?: 1;
    $o = '<ul class="list bar-list">';
    foreach ($rows as [$name, $v]) {
        $o .= '<li><div class="grow"><div class="bar-row"><span class="bar-name">' . ($label ? $label($name) : e($name !== '' && $name !== '(not set)' ? $name : 'Unknown')) . '</span>'
            . '<span class="bar-val">' . number_format($v) . ' <small class="muted">' . number_format($v / $sum * 100, 1) . '%</small></span></div>'
            . '<span class="bar" title="' . e(number_format($v) . ' ' . $unit) . '"><span style="width:' . max(1, round($v / $max * 100, 1)) . '%"></span></span></div></li>';
    }
    return $o . '</ul>';
};

/** Users and sessions over time as an inline SVG line chart with a hover layer (cms.js). */
$lineChart = static function (array $series, string $grain): string {
    $n = count($series);
    $W = 720; $H = 240; $L = 44; $R = 12; $T = 12; $B = 28;
    $max = max(1, ...array_map(static fn($p) => max($p[1], $p[2]), $series));
    $mag = 10 ** floor(log10($max));
    $step = (int) max(1, ceil($max / 4 / ($mag / 2)) * ($mag / 2));
    $top = $step * 4;
    $x = static fn(int $i): float => $n === 1 ? $L + ($W - $L - $R) / 2 : $L + $i * ($W - $L - $R) / ($n - 1);
    $y = static fn(float $v): float => $T + ($H - $T - $B) * (1 - $v / $top);
    $svg = '<svg class="line-chart" viewBox="0 0 ' . $W . ' ' . $H . '" role="img" aria-label="Active users and sessions per ' . e(rtrim($grain === 'daily' ? 'day' : ($grain === 'weekly' ? 'week' : 'month'))) . '">';
    for ($g = 0; $g <= 4; $g++) {
        $gy = round($y($g * $step), 1);
        $svg .= '<line class="grid" x1="' . $L . '" x2="' . ($W - $R) . '" y1="' . $gy . '" y2="' . $gy . '"/><text class="axis" x="' . ($L - 8) . '" y="' . ($gy + 4) . '" text-anchor="end">' . e(number_format($g * $step)) . '</text>';
    }
    $every = max(1, (int) ceil($n / 7));
    foreach ($series as $i => $p) {
        if ($i % $every === 0 || $i === $n - 1 && $n <= 7) {
            $svg .= '<text class="axis" x="' . round($x($i), 1) . '" y="' . ($H - 8) . '" text-anchor="middle">' . e(cms_ga4_period_label($p[0], $grain)) . '</text>';
        }
    }
    foreach ([[1, 's-users'], [2, 's-sessions']] as [$k, $cls]) {
        $pts = implode(' ', array_map(static fn($i, $p) => round($x($i), 1) . ',' . round($y($p[$k]), 1), array_keys($series), $series));
        $svg .= $n > 1 ? '<polyline class="' . $cls . '" points="' . $pts . '"/>' : '';
        if ($n <= 40) {
            foreach ($series as $i => $p) {
                $svg .= '<circle class="' . $cls . '" r="4" cx="' . round($x($i), 1) . '" cy="' . round($y($p[$k]), 1) . '"/>';
            }
        }
    }
    $svg .= '<line class="crosshair" y1="' . $T . '" y2="' . ($H - $B) . '" x1="0" x2="0" visibility="hidden"/>';
    $colW = ($W - $L - $R) / max(1, $n - 1);
    foreach ($series as $i => $p) {
        $cx = $x($i);
        $svg .= '<rect class="hit" x="' . round(max(0, $cx - $colW / 2), 1) . '" y="0" width="' . round(max(8, $colW), 1) . '" height="' . $H . '" data-x="' . round($cx, 1) . '"'
            . ' data-tip="' . e(cms_ga4_period_label($p[0], $grain) . '|' . number_format($p[1]) . '|' . number_format($p[2])) . '"><title>' . e(cms_ga4_period_label($p[0], $grain) . ': ' . number_format($p[1]) . ' active users, ' . number_format($p[2]) . ' sessions') . '</title></rect>';
    }
    return '<div class="chart-wrap" data-line-chart><div class="chart-legend"><span class="lg lg-users">Active users</span><span class="lg lg-sessions">Sessions</span></div>' . $svg . '</svg><div class="chart-tip" hidden></div></div>';
};

// "Connect Google Analytics" (Super Admin only, POST + CSRF, then Google's consent screen).
$connectBtn = '';
if (cms_is_super_admin() && cms_ga4_oauth_client() && ($ga4Cfg['mode'] === 'oauth' || $problem !== '' || $error !== '')) {
    $label = cms_ga4_oauth_current() === [] ? 'Connect Google Analytics' : 'Reconnect Google Analytics';
    $connectBtn = '<form method="post" action="' . e(url('integrations/action')) . '" class="inline-form">' . csrf_field()
        . '<input type="hidden" name="do" value="ga4_connect"><input type="hidden" name="service" value="ga4"><input type="hidden" name="back" value="' . e(url('analytics/index')) . '">'
        . btn($label, ['variant' => 'primary', 'icon' => 'link', 'type' => 'submit']) . '</form>';
}
$needsChoice = $problem !== '' && $ga4Cfg['mode'] === 'oauth' && cms_ga4_oauth_refresh_token() !== '';

cms_header(['title' => 'Website Analytics', 'section' => 'analytics', 'crumbs' => [['Performance', null], ['Website Analytics', null]]]);
$refresh = $report ? '<form method="post" action="' . e(url('integrations/action')) . '" class="inline-form">' . csrf_field()
    . '<input type="hidden" name="do" value="refresh"><input type="hidden" name="service" value="ga4"><input type="hidden" name="range" value="' . e($range) . '"><input type="hidden" name="grain" value="' . e($grain) . '">'
    . '<input type="hidden" name="from" value="' . e($start) . '"><input type="hidden" name="to" value="' . e($end) . '"><input type="hidden" name="back" value="' . e($_SERVER['REQUEST_URI'] ?? '') . '">'
    . btn('Refresh', ['icon' => 'restore', 'type' => 'submit']) . '</form>' : '';
echo page_head('Website Analytics', 'Traffic and conversions for finedots.in from Google Analytics 4.', $refresh . btn('Open Google Analytics', ['variant' => 'primary', 'icon' => 'external', 'href' => 'https://analytics.google.com/', 'external' => true]));
?>
<?php if ($problem !== ''): ?>
<div class="not-connected">
  <span class="stat-ico"><?= icon('alert') ?></span>
  <div class="grow">
    <strong>Not connected</strong>
    <p>The website already sends data to GA4 (tag <code><?= e(CMS_GA4_MEASUREMENT_ID) ?></code> in the site header). To show reports here, a Super Admin connects Google Analytics with a Google account that can view the GA4 property (read-only access)<?= $ga4Cfg['mode'] === 'service_account' ? ', or completes the service-account settings' : '' ?>. <?= e($problem) ?><?= cms_is_super_admin() ? '' : ' Ask a Super Admin to connect it.' ?> No numbers are shown until real data is available.</p>
  </div>
  <?= $needsChoice ? '' : $connectBtn ?>
  <?= cms_is_super_admin() ? btn($needsChoice ? 'Choose GA4 property' : 'Connection settings', ['icon' => 'settings', 'variant' => $needsChoice ? 'primary' : 'secondary', 'href' => url('settings/index') . '#integrations']) : '' ?>
</div>
<?php elseif ($error !== ''): ?>
<div class="not-connected">
  <span class="stat-ico"><?= icon('alert') ?></span>
  <div class="grow"><strong>Google Analytics could not be read</strong><p><?= e($error) ?> No numbers are shown until the connection works again.</p></div>
  <?= $connectBtn ?>
  <?= cms_is_super_admin() ? btn('Connection settings', ['icon' => 'settings', 'href' => url('settings/index') . '#integrations']) : '' ?>
</div>
<?php endif; ?>

<form class="toolbar card" style="margin-bottom:16px" method="get" action="<?= e(url('analytics/index')) ?>">
  <div class="seg" role="group" aria-label="Date range">
    <?php foreach (CMS_GA4_RANGES as $k => $l): ?><a href="<?= e($q(['range' => $k, 'from' => '', 'to' => ''])) ?>" class="<?= $range === $k ? 'is-active' : '' ?>"<?= $range === $k ? ' aria-current="true"' : '' ?>><?= e($l) ?></a><?php endforeach; ?>
  </div>
  <?php if ($range === 'custom'): ?>
    <input type="hidden" name="range" value="custom"><input type="hidden" name="grain" value="<?= e($grain) ?>">
    <input class="input select-sm" type="date" name="from" value="<?= e($start) ?>" max="<?= e(date('Y-m-d')) ?>" aria-label="From date"> <span class="muted">to</span>
    <input class="input select-sm" type="date" name="to" value="<?= e($end) ?>" max="<?= e(date('Y-m-d')) ?>" aria-label="To date">
    <?= btn('Apply', ['size' => 'sm', 'type' => 'submit']) ?>
  <?php endif; ?>
  <span class="spacer"></span>
  <span class="muted small"><?= e(fmt_date($start)) ?><?= $start !== $end ? ' – ' . e(fmt_date($end)) : '' ?></span>
  <div class="seg" role="group" aria-label="Granularity">
    <?php foreach (['daily' => 'Daily', 'weekly' => 'Weekly', 'monthly' => 'Monthly'] as $k => $l): ?><a href="<?= e($q(['grain' => $k])) ?>" class="<?= $grain === $k ? 'is-active' : '' ?>"><?= e($l) ?></a><?php endforeach; ?>
  </div>
</form>

<div class="stats">
  <?php foreach ($metrics as [$label, $ico, $key, $kind]):
      if ($report) {
          $t = $report['totals'];
          $v = $key === 'avgEngagement' ? ($t['activeUsers'] > 0 ? $t['userEngagementDuration'] / $t['activeUsers'] : 0.0) : (float) $t[$key];
      } ?>
    <div class="stat<?= $report ? '' : ' stat-na' ?>"><div class="stat-top"><span><?= e($label) ?></span><span class="stat-ico"><?= icon($ico) ?></span></div>
      <div class="stat-val"><?= $report ? e($fmt($v, $kind)) : '—' ?></div>
      <div class="stat-sub"><?= $report ? 'Google Analytics 4' : ($problem !== '' ? 'Not connected' : 'Unavailable') ?></div></div>
  <?php endforeach; ?>
</div>

<div class="grid grid-main-side" style="margin-bottom:16px">
  <section class="card"><header class="card-h"><div><h2>Website traffic over time</h2><p>Active users and sessions<?= $grain !== 'daily' ? ' per ' . ($grain === 'weekly' ? 'week' : 'month') : ' per day' ?></p></div></header>
    <?php if ($report && $report['series']): ?>
      <div class="card-b"><?= $lineChart($report['series'], $grain) ?></div>
      <details class="card-b data-table-toggle"><summary class="small">Show as table</summary>
        <div class="table-wrap"><table class="table"><thead><tr><th>Period</th><th>Active users</th><th>Sessions</th></tr></thead><tbody>
        <?php foreach ($report['series'] as [$p, $u, $s]): ?><tr><td><?= e(cms_ga4_period_label($p, $grain)) ?></td><td><?= number_format($u) ?></td><td><?= number_format($s) ?></td></tr><?php endforeach; ?>
        </tbody></table></div>
      </details>
    <?php else: ?><?= $empty($report ? 'No traffic recorded in this period' : 'Traffic chart appears after GA4 is connected') ?><?php endif; ?>
  </section>
  <section class="card"><header class="card-h"><div><h2>Traffic acquisition</h2><p>Sessions by channel</p></div></header>
    <?= $report ? $bars($report['channels'], 'sessions', 'No sessions in this period') : $empty('No data yet', 'chart-empty-sm') ?>
  </section>
</div>
<div class="grid grid-3">
  <section class="card"><header class="card-h"><div><h2>Top visited pages</h2><p>Page views</p></div></header>
    <?= $report ? $bars($report['pages'], 'page views', 'No page views in this period', static fn($p) => '<a href="' . e(rtrim(CMS_LIVE_SITE, '/') . (str_starts_with($p, '/') ? $p : '/')) . '" target="_blank" rel="noopener" class="bar-link">' . e($p) . '</a>') : $empty('No data yet', 'chart-empty-sm') ?>
  </section>
  <section class="card"><header class="card-h"><div><h2>Devices</h2><p>Active users</p></div></header>
    <?= $report ? $bars(array_map(static fn($r) => [ucfirst($r[0]), $r[1]], $report['devices']), 'users', 'No users in this period') : $empty('No data yet', 'chart-empty-sm') ?>
  </section>
  <section class="card"><header class="card-h"><div><h2>Audience by location</h2><p>Active users by country</p></div></header>
    <?= $report ? $bars($report['countries'], 'users', 'No users in this period') : $empty('No data yet', 'chart-empty-sm') ?>
  </section>
</div>
<section class="card" style="margin-top:16px">
  <header class="card-h"><div><h2>Conversion performance</h2><p>Shown only for events that GA4 actually recorded in this period.</p></div></header>
  <div class="table-wrap"><table class="table table-cards">
    <thead><tr><th>Conversion</th><th>GA4 event</th><th>Count</th><th>Per 100 sessions</th></tr></thead>
    <tbody><?php
    $events = [];
    foreach ($report['events'] ?? [] as [$name, $count, $users, $key]) {
        $events[$name] = [$count, $users, $key];
    }
    $sessions = (float) ($report['totals']['sessions'] ?? 0);
    foreach ($conversions as $label => $names):
        $hit = array_values(array_filter($names, static fn($n) => isset($events[$n])));
        $count = array_sum(array_map(static fn($n) => $events[$n][0], $hit)); ?>
      <tr><td><strong><?= e($label) ?></strong></td>
        <td data-label="GA4 event"><?php if (!$report): ?><span class="conn conn-off">Unknown until connected</span><?php elseif ($hit): ?><code><?= e(implode(', ', $hit)) ?></code><?php else: ?><span class="conn conn-off">Not recorded in this period</span><?php endif; ?></td>
        <td data-label="Count"><?= $hit ? number_format($count) : '—' ?></td>
        <td data-label="Per 100 sessions"><?= $hit && $sessions > 0 ? number_format($count / $sessions * 100, 2) : '—' ?></td></tr>
    <?php endforeach; ?></tbody>
  </table></div>
  <?php if ($report): ?>
  <details class="card-b"><summary class="small">All events recorded in this period (<?= count($report['events']) ?>)</summary>
    <?php if ($report['events']): ?>
    <div class="table-wrap"><table class="table"><thead><tr><th>Event</th><th>Count</th><th>Users</th><th>Key event</th></tr></thead><tbody>
      <?php foreach ($report['events'] as [$name, $count, $users, $key]): ?><tr><td><code><?= e($name) ?></code></td><td><?= number_format($count) ?></td><td><?= number_format($users) ?></td><td><?= $key > 0 ? 'Yes · ' . number_format($key) : '<span class="muted">No</span>' ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <?php else: ?><p class="muted small">No events were recorded in this period.</p><?php endif; ?>
  </details>
  <div class="card-f small muted">Data from GA4 property <?= e($report['property']) ?>, fetched <?= e(fmt_date(date('Y-m-d H:i:s', (int) $report['fetched_at']))) ?>. Reports are kept for 15 minutes; GA4 itself can take up to 24–48 hours to finish processing recent days. A conversion appears here once the website sends that event to GA4.</div>
  <?php endif; ?>
</section>
<?php cms_footer();

<?php
require __DIR__ . '/../includes/bootstrap.php';
$me = cms_require_login();
$userFilter = (int) q('user', '0');
// Anyone may see their own activity; the full log needs the activity permission.
if (!can('activity', 'view') && $userFilter !== $me['id']) {
    cms_forbidden();
}
$action = q('action');
$from = q('from');
$to = q('to');
$search = trim(q('q'));
$where = ['1=1'];
$params = [];
if ($userFilter > 0) {
    $where[] = 'user_id = ?';
    $params[] = $userFilter;
}
if ($action !== '' && isset(CMS_ACTIVITY_ICONS[$action])) {
    $where[] = 'action = ?';
    $params[] = $action;
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from)) {
    $where[] = 'created_at >= ?';
    $params[] = $from . ' 00:00:00';
}
if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $to)) {
    $where[] = 'created_at <= ?';
    $params[] = $to . ' 23:59:59';
}
if ($search !== '') {
    $where[] = '(summary LIKE ? OR user_name LIKE ?)';
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $search) . '%';
    array_push($params, $like, $like);
}
$sql = 'FROM cms_activity_log WHERE ' . implode(' AND ', $where);
$total = (int) db_val('SELECT COUNT(*) ' . $sql, $params);
$per = 50;
$pages = max(1, (int) ceil($total / $per));
$page = max(1, min($pages, (int) q('page', '1')));

if (q('export') === 'csv' && can('activity', 'view')) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="finedots-wms-activity-' . date('Ymd-His') . '.csv"');
    $out = fopen('php://output', 'w');
    fputcsv($out, ['Date', 'User', 'Action', 'Content type', 'Content id', 'Details', 'IP']);
    foreach (db_all('SELECT created_at, user_name, action, content_type, content_id, summary, ip ' . $sql . ' ORDER BY id DESC LIMIT 20000', $params) as $r) {
        $r['summary'] = activity_summary((string) $r['summary']);
        // Prefix cells that a spreadsheet would treat as a formula.
        fputcsv($out, array_map(static fn($v) => is_string($v) && preg_match('/^[=+\-@\t\r]/', $v) ? "'" . $v : $v, array_values($r)));
    }
    exit;
}

$rows = db_all('SELECT * ' . $sql . ' ORDER BY id DESC LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per), $params);
$users = can('activity', 'view') ? db_all('SELECT id, name FROM cms_users ORDER BY name') : [];
$qs = static function (array $over) {
    return '?' . http_build_query(array_filter(array_merge($_GET, $over), static fn($v) => $v !== '' && $v !== null));
};
cms_header(['title' => 'Activity Log', 'section' => 'activity', 'crumbs' => [['Administration', null], ['Activity Log', null]]]);
echo page_head('Activity Log', 'Every change made in the WMS, with who made it and when. Passwords, keys and other secrets are never logged.',
    can('activity', 'view') ? btn('Export CSV', ['icon' => 'download', 'href' => $qs(['export' => 'csv', 'page' => null])]) : '');
?>
<section class="card">
  <form class="toolbar" method="get" action="<?= e(url('activity/index')) ?>">
    <label class="search-field"><?= icon('search') ?><input type="search" name="q" value="<?= e($search) ?>" placeholder="Search activity…" aria-label="Search activity"></label>
    <select class="select select-sm" name="action" aria-label="Action"><option value="">All actions</option><?php foreach (array_keys(CMS_ACTIVITY_ICONS) as $a): ?><option value="<?= e($a) ?>"<?= $a === $action ? ' selected' : '' ?>><?= e(ucfirst(str_replace('_', ' ', $a))) ?></option><?php endforeach; ?></select>
    <?php if ($users): ?><select class="select select-sm" name="user" aria-label="User"><option value="">All users</option><?php foreach ($users as $u): ?><option value="<?= (int) $u['id'] ?>"<?= (int) $u['id'] === $userFilter ? ' selected' : '' ?>><?= e($u['name']) ?></option><?php endforeach; ?></select><?php else: ?><input type="hidden" name="user" value="<?= (int) $me['id'] ?>"><?php endif; ?>
    <input class="input select-sm" type="date" name="from" value="<?= e($from) ?>" aria-label="From date"><span class="muted small">to</span><input class="input select-sm" type="date" name="to" value="<?= e($to) ?>" aria-label="To date">
    <?= btn('Apply', ['size' => 'sm', 'type' => 'submit']) ?>
    <?php if (array_filter([$search, $action, $from, $to]) || ($userFilter && $users)): ?><?= btn('Clear', ['size' => 'sm', 'variant' => 'ghost', 'href' => url('activity/index')]) ?><?php endif; ?>
  </form>
  <?php if (!$rows): ?>
    <div class="empty"><?= icon('activity') ?><strong>No activity found</strong></div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="table table-cards" id="act-table">
      <thead><tr><th>Date & time</th><th>User</th><th>Action</th><th>Details</th><th>IP address</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td class="nowrap"><?= e(fmt_date($r['created_at'])) ?></td>
          <td data-label="User" class="nowrap"><?= e($r['user_name']) ?></td>
          <td data-label="Action"><span class="row" style="flex-wrap:nowrap"><span class="act-ico act-<?= e($r['action']) ?>"><?= icon(CMS_ACTIVITY_ICONS[$r['action']] ?? 'activity') ?></span><?= e(ucfirst(str_replace('_', ' ', $r['action']))) ?></span></td>
          <td data-label="Details"><?= e(activity_summary((string) $r['summary'])) ?></td>
          <td data-label="IP" class="muted small"><?= e($r['ip'] ?? '') ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="pager"><span>Showing <?= ($page - 1) * $per + 1 ?>–<?= ($page - 1) * $per + count($rows) ?> of <?= $total ?></span><div class="pager-btns">
    <?= $page > 1 ? btn('', ['size' => 'sm', 'icon' => 'chevron-left', 'title' => 'Previous page', 'href' => $qs(['page' => $page - 1])]) : btn('', ['size' => 'sm', 'icon' => 'chevron-left', 'title' => 'Previous page', 'attrs' => 'disabled']) ?>
    <span class="pager-num is-current"><?= $page ?></span><span class="muted small">of <?= $pages ?></span>
    <?= $page < $pages ? btn('', ['size' => 'sm', 'icon' => 'chevron-right', 'title' => 'Next page', 'href' => $qs(['page' => $page + 1])]) : btn('', ['size' => 'sm', 'icon' => 'chevron-right', 'title' => 'Next page', 'attrs' => 'disabled']) ?>
  </div></div>
  <?php endif; ?>
</section>
<?php cms_footer();

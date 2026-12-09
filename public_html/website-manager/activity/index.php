<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$icons = ['published' => 'send', 'edited' => 'edit', 'created' => 'plus', 'deleted' => 'trash', 'uploaded' => 'upload', 'login' => 'lock', 'hidden' => 'eye-off', 'restored' => 'restore', 'permissions' => 'shield'];
cms_header(['title' => 'Activity Log', 'section' => 'activity', 'crumbs' => [['Administration', null], ['Activity Log', null]]]);
echo page_head('Activity Log', 'Every change made in the CMS, with who made it and when. Passwords, keys and other secrets are never logged.', btn('Export CSV', ['icon' => 'download', 'attrs' => demo_attr('Export CSV')]));
echo demo_note('Demo activity entries.');
?>
<section class="card">
  <div class="toolbar">
    <label class="search-field"><?= icon('search') ?><input type="search" placeholder="Search activity…" data-filter-table="act-table" aria-label="Search activity"></label>
    <select class="select select-sm" data-filter-col="action" data-filter-target="act-table" aria-label="Action"><option value="">All actions</option><?php foreach (array_keys($icons) as $a): ?><option value="<?= e($a) ?>"><?= e(ucfirst($a)) ?></option><?php endforeach; ?></select>
    <select class="select select-sm" data-filter-col="user" data-filter-target="act-table" aria-label="User"><option value="">All users</option><?php foreach (demo_users() as $u): ?><option value="<?= e(strtolower($u['name'])) ?>"><?= e($u['name']) ?></option><?php endforeach; ?></select>
    <input class="input select-sm" type="date" aria-label="From date"><span class="muted small">to</span><input class="input select-sm" type="date" aria-label="To date">
  </div>
  <div class="table-wrap">
    <table class="table table-cards" id="act-table">
      <thead><tr><th class="sortable">Date & time</th><th class="sortable">User</th><th>Action</th><th>Details</th><th>IP address</th></tr></thead>
      <tbody>
      <?php foreach (demo_activity() as $i => [$date, $who, $type, $what, $target]): ?>
        <tr>
          <td class="nowrap" data-sort="<?= e($date) ?>"><?= e(fmt_date($date)) ?></td>
          <td data-label="User" data-col="user" class="nowrap"><?= e($who) ?></td>
          <td data-label="Action" data-col="action" data-value="<?= e($type) ?>"><span class="row" style="flex-wrap:nowrap"><span class="act-ico act-<?= e($type) ?>"><?= icon($icons[$type] ?? 'activity') ?></span><?= e($what) ?></span></td>
          <td data-label="Details"><?= e($target ?: '—') ?></td>
          <td data-label="IP" class="muted small">203.0.113.<?= 10 + $i ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= pagination(count(demo_activity()), count(demo_activity())) ?>
</section>
<?php cms_footer();

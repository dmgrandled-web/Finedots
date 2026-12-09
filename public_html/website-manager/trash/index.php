<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('trash', 'view');
$typeFilter = q('type');
$rows = array_values(array_filter(content_trash(), static fn($r) => can(content_type($r['type'])['module'], 'view')));
$canPurge = can('trash', 'purge');
cms_header(['title' => 'Recycle Bin', 'section' => 'trash', 'crumbs' => [['Resources', null], ['Recycle Bin', null]]]);
echo page_head('Recycle Bin', 'Deleted content is kept here. Restored items come back unpublished until you publish them again.');
echo note_box($canPurge
    ? 'Permanent delete removes the item and its version history. Its old website address answers “410 Gone”, media files stay in the Media Library, and the activity log keeps a record.'
    : 'Only Super Admins can delete items permanently.');
$types = [];
foreach (content_types() as $k => $t) {
    $types[$k] = $t['label'];
}
?>
<div class="tabs" role="tablist">
  <a href="<?= e(url('trash/index')) ?>" class="<?= $typeFilter === '' ? 'is-active' : '' ?>">All <span class="count"><?= count($rows) ?></span></a>
  <?php foreach ($types as $k => $label): $n = count(array_filter($rows, static fn($r) => $r['type'] === $k)); if (!$n && $typeFilter !== $k) { continue; } ?>
    <a href="<?= e(url('trash/index', ['type' => $k])) ?>" class="<?= $typeFilter === $k ? 'is-active' : '' ?>"><?= e(content_type($k)['plural']) ?> <span class="count"><?= $n ?></span></a>
  <?php endforeach; ?>
</div>
<?php
if ($typeFilter !== '') {
    $rows = array_values(array_filter($rows, static fn($r) => $r['type'] === $typeFilter));
}
$bulkType = $typeFilter !== '' ? $typeFilter : '';
?>
<section class="card">
  <?= table_toolbar('trash-table', [], 'Search deleted items…') ?>
  <?php if ($bulkType !== ''): ?>
    <?= bulk_bar('trash-table', $bulkType, array_filter(['Restore' => can(content_type($bulkType)['module'], 'delete') ? 'restore' : null, 'Delete permanently' => $canPurge ? 'purge' : null])) ?>
  <?php endif; ?>
  <?php if (!$rows): ?>
    <div class="empty"><?= icon('trash') ?><strong>The Recycle Bin is empty</strong><p class="muted">Items you delete from any module are kept here until they are restored or permanently deleted.</p></div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="table table-cards" id="trash-table"<?= $bulkType !== '' ? ' data-selectable' : '' ?>>
      <thead><tr><?php if ($bulkType !== ''): ?><th class="col-check"><input type="checkbox" class="check" aria-label="Select all"></th><?php endif; ?><th class="sortable">Content</th><th class="sortable">Type</th><th class="sortable">Deleted by</th><th class="sortable">Deleted</th><th>Before deletion</th><th class="t-right">Actions</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): $m = content_type($r['type'])['module']; ?>
        <tr data-id="<?= (int) $r['id'] ?>">
          <?php if ($bulkType !== ''): ?><td class="col-check"><input type="checkbox" class="check" aria-label="Select <?= e($r['title']) ?>"></td><?php endif; ?>
          <td><div class="cell-main"><span class="thumb thumb-empty"><?= icon('trash') ?></span><strong><?= e($r['title']) ?></strong></div></td>
          <td data-label="Type"><span class="chip"><?= e($r['type_label']) ?></span></td>
          <td data-label="Deleted by" class="nowrap"><?= e($r['by_name'] ?? '—') ?></td>
          <td data-label="Deleted" class="nowrap" data-sort="<?= e($r['deleted_at']) ?>"><?= e(fmt_date($r['deleted_at'])) ?></td>
          <td data-label="Before deletion"><?= status_badge((string) ($r['prev_status'] ?: 'draft')) ?></td>
          <td class="t-right nowrap">
            <?php if (can($m, 'delete')): ?><?= btn('Restore', ['size' => 'sm', 'icon' => 'restore', 'attrs' => post_attr(['do' => 'restore', 'type' => $r['type'], 'id' => (int) $r['id']])]) ?><?php endif; ?>
            <?php if ($canPurge): ?><?= btn('', ['size' => 'sm', 'variant' => 'danger-ghost', 'icon' => 'trash', 'title' => 'Delete permanently', 'attrs' => post_attr(['do' => 'purge', 'type' => $r['type'], 'id' => (int) $r['id']], 'permanent', 'Permanently delete “' . $r['title'] . '”?')]) ?><?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?php endif; ?>
</section>
<?php if ($bulkType === '' && count($rows) > 1): ?><p class="muted small" style="margin-top:12px">Choose a content type tab to select several items at once.</p><?php endif; ?>
<?php cms_footer();

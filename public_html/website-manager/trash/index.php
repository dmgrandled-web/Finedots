<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$rows = demo_trash();
cms_header(['title' => 'Recycle Bin', 'section' => 'trash', 'crumbs' => [['Resources', null], ['Recycle Bin', null]]]);
echo page_head('Recycle Bin', 'Deleted content is kept here. Restored items come back as unpublished drafts until you publish them again.',
    btn('Empty Recycle Bin', ['variant' => 'danger-ghost', 'icon' => 'trash', 'attrs' => 'data-confirm="permanent" data-confirm-title="Permanently delete everything in the Recycle Bin?"']));
echo demo_note('Demo items. Only Super Admins can permanently delete. Deleted pages answer with a redirect or HTTP 410 so no broken links are left.');
?>
<section class="card">
  <?= table_toolbar('trash-table', ['type' => ['All content types', ['Product', 'Solution', 'Blog', 'Download', 'Testimonial']]], 'Search deleted items…') ?>
  <?= bulk_bar('trash-table', ['Restore', 'Delete permanently']) ?>
  <div class="table-wrap">
    <table class="table table-cards" id="trash-table" data-selectable>
      <thead><tr><th class="col-check"><input type="checkbox" class="check" aria-label="Select all"></th><th class="sortable">Content</th><th class="sortable">Type</th><th class="sortable">Deleted by</th><th class="sortable">Deleted</th><th>Previous status</th><th class="t-right">Actions</th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): ?>
        <tr>
          <td class="col-check"><input type="checkbox" class="check" aria-label="Select"></td>
          <td><div class="cell-main"><span class="thumb thumb-empty"><?= icon('trash') ?></span><strong><?= e($r['name']) ?></strong></div></td>
          <td data-label="Type" data-col="type"><span class="chip"><?= e($r['type']) ?></span></td>
          <td data-label="Deleted by" class="nowrap"><?= e($r['by']) ?></td>
          <td data-label="Deleted" class="nowrap"><?= e(fmt_date($r['date'])) ?></td>
          <td data-label="Previous status"><?= status_badge($r['prev']) ?></td>
          <td class="t-right nowrap"><?= btn('Restore', ['size' => 'sm', 'icon' => 'restore', 'attrs' => demo_attr('Restore as draft')]) ?> <?= btn('', ['size' => 'sm', 'variant' => 'danger-ghost', 'icon' => 'trash', 'title' => 'Delete permanently', 'attrs' => 'data-confirm="permanent" data-confirm-title="Permanently delete “' . e($r['name']) . '”?"']) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= pagination(count($rows), count($rows)) ?>
</section>
<?php cms_footer();

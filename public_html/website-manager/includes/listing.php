<?php
/** Shared listing table for Products and Solutions. */
function content_listing(string $module, string $singular, array $rows, array $categories): void
{
    $tableId = $module . '-table';
    $status = q('status');
    $tabs = ['' => 'All', 'published' => 'Published', 'draft' => 'Drafts', 'hidden' => 'Hidden'];
    echo '<div class="tabs" role="tablist">';
    foreach ($tabs as $key => $label) {
        $n = $key === '' ? count($rows) : count(array_filter($rows, static fn($r) => $r['status'] === $key));
        echo '<a role="tab" href="' . e(url($module . '/index', $key ? ['status' => $key] : [])) . '" class="' . ($status === $key ? 'is-active' : '') . '">' . e($label) . ' <span class="count">' . $n . '</span></a>';
    }
    echo '<a role="tab" href="' . e(url('trash/index', ['type' => $singular])) . '">' . icon('trash') . 'Recycle Bin</a></div>';
    if ($status !== '') {
        $rows = array_values(array_filter($rows, static fn($r) => $r['status'] === $status));
    }
    ?>
    <section class="card">
      <?= table_toolbar($tableId, ['category' => ['All categories', $categories], 'status' => ['Any status', ['Published', 'Draft', 'Hidden']]], 'Search ' . strtolower($module) . '…') ?>
      <?= bulk_bar($tableId) ?>
      <div class="table-wrap">
        <table class="table table-cards" id="<?= e($tableId) ?>" data-selectable data-reorder>
          <thead><tr>
            <th class="col-grip" aria-label="Reorder"></th>
            <th class="col-check"><input type="checkbox" class="check" aria-label="Select all"></th>
            <th class="sortable"><?= e($singular) ?></th>
            <th class="sortable">Category</th>
            <th class="sortable">Status</th>
            <th class="sortable">Order</th>
            <th class="sortable">Last updated</th>
            <th class="sortable">Updated by</th>
            <th class="col-actions"><span class="sr-only">Actions</span></th>
          </tr></thead>
          <tbody>
          <?php foreach ($rows as $r): $edit = url($module . '/edit', ['id' => $r['id']]); ?>
            <tr>
              <td class="col-grip" title="Drag to reorder"><?= icon('grip') ?></td>
              <td class="col-check"><input type="checkbox" class="check" aria-label="Select <?= e($r['name']) ?>"></td>
              <td><a class="cell-main" href="<?= e($edit) ?>"><?= thumb($r['thumb']) ?><span><strong><?= e($r['name']) ?></strong><small class="nowrap"><?= e($r['url']) ?></small></span></a></td>
              <td data-label="Category" data-col="category" class="nowrap"><?= e($r['category']) ?></td>
              <td data-label="Status" data-col="status" data-value="<?= e($r['status']) ?>"><?= status_badge($r['status']) ?></td>
              <td data-label="Order" data-col="order"><?= (int) $r['order'] ?></td>
              <td data-label="Last updated" class="nowrap" data-sort="<?= e($r['updated']) ?>"><?= e(fmt_date($r['updated'])) ?></td>
              <td data-label="Updated by" class="nowrap"><?= e($r['by']) ?></td>
              <td class="col-actions"><?= content_row_menu($edit, $r['url'], $r['status'], $r['name']) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?= pagination(count($rows), count($rows)) ?>
    </section>
    <p class="muted small" style="margin-top:12px">Drag rows to change the display order used by the <?= e(strtolower($module)) ?> page, navbar dropdown and footer links.</p>
    <?php
}

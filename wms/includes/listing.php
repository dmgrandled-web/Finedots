<?php
/**
 * Shared listing table for CMS content types (products, solutions, blogs, downloads, testimonials).
 * $extra: [column label => callable(array $row, array $data): string (HTML)].
 */

const CMS_LIST_THUMB = ['product' => 'hero_image', 'solution' => 'hero_image', 'blog' => 'featured_image', 'download' => 'thumbnail', 'review' => 'profile_image'];

function content_status_tabs(string $type, string $current): string
{
    $t = content_type($type);
    $c = content_counts($type);
    $tabs = ['' => ['All', $c['all']], 'published' => ['Published', $c['published']], 'draft' => ['Drafts', $c['draft']], 'hidden' => ['Hidden', $c['hidden']], 'changes' => ['Unpublished changes', $c['changes']]];
    $out = '<div class="tabs" role="tablist">';
    foreach ($tabs as $key => [$label, $n]) {
        if ($key === 'changes' && !$n && $current !== 'changes') {
            continue;
        }
        $out .= '<a role="tab" href="' . e(url($t['module'] . '/index', $key !== '' ? ['status' => $key] : [])) . '" class="' . ($current === $key ? 'is-active' : '') . '">' . e($label) . ' <span class="count">' . (int) $n . '</span></a>';
    }
    if (can('trash')) {
        $out .= '<a role="tab" href="' . e(url('trash/index', ['type' => $type])) . '">' . icon('trash') . 'Recycle Bin <span class="count">' . (int) $c['deleted'] . '</span></a>';
    }
    return $out . '</div>';
}

function content_listing(string $type, array $extra = [], bool $showCategory = true): void
{
    $t = content_type($type);
    $m = $t['module'];
    $tableId = $m . '-table';
    $status = q('status');
    $rows = content_list($type, $status);
    $canReorder = can($m, 'edit') && $status === '';
    $hasCat = $showCategory && $t['cat_table'];
    $bulk = [];
    if (can($m, 'publish')) {
        $bulk['Publish'] = 'publish';
        $bulk['Hide'] = 'hide';
    }
    if (can($m, 'delete')) {
        $bulk['Move to Recycle Bin'] = 'delete';
    }
    echo content_status_tabs($type, $status);
    $cats = array_column(content_categories($type), 'name');
    ?>
    <section class="card">
      <?= table_toolbar($tableId, ($hasCat && $cats ? ['category' => ['All categories', $cats]] : []), 'Search ' . strtolower($t['plural']) . '…') ?>
      <?= bulk_bar($tableId, $type, $bulk) ?>
      <?php if (!$rows): ?>
        <div class="empty"><?= icon('file') ?><strong><?= $status === '' ? 'No ' . e(strtolower($t['plural'])) . ' yet' : 'Nothing here' ?></strong><p class="muted"><?= $status === '' ? (can($m, 'create') ? 'Use “Add ' . e(strtolower($t['label'])) . '” to create the first one. A Super Admin can import the existing website content from Settings → Backup & recovery.' : 'Nothing has been added yet.') : 'No ' . e(strtolower($t['plural'])) . ' have this status.' ?></p></div>
      <?php else: ?>
      <div class="table-wrap">
        <table class="table table-cards" id="<?= e($tableId) ?>"<?= $bulk ? ' data-selectable' : '' ?><?= $canReorder ? ' data-reorder="' . e($type) . '" data-action="' . e(url('action')) . '"' : '' ?>>
          <thead><tr>
            <?php if ($canReorder): ?><th class="col-grip" aria-label="Reorder"></th><?php endif; ?>
            <?php if ($bulk): ?><th class="col-check"><input type="checkbox" class="check" aria-label="Select all"></th><?php endif; ?>
            <th class="sortable"><?= e($t['label']) ?></th>
            <?php if ($hasCat): ?><th class="sortable">Category</th><?php endif; ?>
            <?php foreach (array_keys($extra) as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
            <th class="sortable">Status</th>
            <th class="sortable">Order</th>
            <th class="sortable">Last updated</th>
            <th class="col-actions"><span class="sr-only">Actions</span></th>
          </tr></thead>
          <tbody>
          <?php foreach ($rows as $r):
              $d = content_working_data($r);
              $edit = url($m . '/edit', ['id' => $r['id']]);
              $public = content_public_url($type, (string) $r['slug'], $r['import_key'] ?? null);
              $img = (string) ($d[CMS_LIST_THUMB[$type]] ?? '');
              ?>
            <tr data-id="<?= (int) $r['id'] ?>">
              <?php if ($canReorder): ?><td class="col-grip" title="Drag to reorder"><?= icon('grip') ?></td><?php endif; ?>
              <?php if ($bulk): ?><td class="col-check"><input type="checkbox" class="check" aria-label="Select <?= e($r['title']) ?>"></td><?php endif; ?>
              <td><a class="cell-main" href="<?= e($edit) ?>"><?= thumb($img) ?><span><strong><?= e($d['title'] ?? $r['title']) ?></strong><small class="nowrap"><?= e($public !== '' ? $public : ($d['subtitle'] ?? $d['company'] ?? '')) ?></small></span></a></td>
              <?php if ($hasCat): ?><td data-label="Category" data-col="category" class="nowrap"><?= e($r['category_name'] ?? '') ?: '<span class="muted">—</span>' ?></td><?php endif; ?>
              <?php foreach ($extra as $label => $fn): ?><td data-label="<?= e($label) ?>"><?= $fn($r, $d) ?></td><?php endforeach; ?>
              <td data-label="Status" data-col="status" data-value="<?= e($r['status']) ?>"><?= status_badge($r['status'], (bool) $r['has_changes'] && $r['status'] !== 'draft') ?></td>
              <td data-label="Order" data-col="order"><?= (int) $r['display_order'] ?></td>
              <td data-label="Last updated" class="nowrap" data-sort="<?= e($r['updated_at']) ?>"><?= e(fmt_date($r['updated_at'])) ?><br><small class="muted"><?= e($r['updated_by_name'] ?? '—') ?></small></td>
              <td class="col-actions"><?= content_row_menu($type, $r) ?></td>
            </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?php [, $pager] = paginate($rows, 1000); echo $pager; ?>
      <?php endif; ?>
    </section>
    <?php if ($canReorder && count($rows) > 1): ?>
      <p class="muted small" style="margin-top:12px">Drag rows to change the display order used on the website. The order is saved as soon as you drop a row.</p>
    <?php endif; ?>
    <?php
}

/** Category manager modal for types that have categories. */
function category_modal(string $type): string
{
    $t = content_type($type);
    if (!$t['cat_table'] || !can($t['module'], 'edit')) {
        return '';
    }
    $rows = '';
    $row = static fn(string $id, string $name, int $n): string => '<div class="rep-row" draggable="true"><span class="rep-grip" title="Drag to reorder">' . icon('grip') . '</span>'
        . '<input type="hidden" name="category[id][]" value="' . e($id) . '"><input class="input" name="category[name][]" value="' . e($name) . '" placeholder="Category name" aria-label="Category name" maxlength="120">'
        . '<span class="muted small nowrap">' . ($id !== '' ? $n . ' item' . ($n === 1 ? '' : 's') : 'New') . '</span>'
        . '<button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-remove aria-label="Remove category" title="Remove (only when unused)">' . icon('x') . '</button></div>';
    foreach (content_categories($type) as $c) {
        $n = (int) db_val("SELECT COUNT(*) FROM {$t['table']} WHERE category_id = ?", [$c['id']]);
        $rows .= $row((string) $c['id'], $c['name'], $n);
    }
    return '<div class="modal" id="modal-categories" role="dialog" aria-modal="true" aria-labelledby="cat-title" hidden><div class="modal-box">'
        . '<div class="modal-head"><h2 id="cat-title">' . e($t['label']) . ' categories</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close">' . icon('x') . '</button></div>'
        . '<form method="post" action="' . e(url('action')) . '">' . csrf_field() . '<input type="hidden" name="do" value="categories"><input type="hidden" name="type" value="' . e($type) . '"><input type="hidden" name="back" value="' . e($_SERVER['REQUEST_URI'] ?? '') . '">'
        . '<div class="repeater" id="rep-categories" style="--rep-cols:2"><div class="rep-rows">' . $rows . '</div><template>' . $row('', '', 0) . '</template>'
        . btn('Add category', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'plus', 'attrs' => 'data-rep-add="rep-categories"']) . '</div>'
        . '<p class="muted small">Drag to reorder. Categories that are still used by an item (including the Recycle Bin) are kept when removed.</p>'
        . '<div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button>' . btn('Save categories', ['variant' => 'primary', 'type' => 'submit']) . '</div></form></div></div>';
}

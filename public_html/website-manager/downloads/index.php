<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$cats = ['Brochures & Specs', 'Media Assets', 'Manuals & Software'];
$tab = q('category');
$rows = demo_downloads();
cms_header(['title' => 'Downloads', 'section' => 'downloads', 'crumbs' => [['Website content', null], ['Downloads', null]]]);
echo page_head('Downloads Management', 'Files and links on the Downloads page. The card design, icons and category tabs on the website stay as they are.',
    btn('Upload download', ['variant' => 'primary', 'icon' => 'upload', 'href' => url('downloads/edit', ['new' => 1])]));
echo demo_note('Titles, files and links come from the current Downloads page. File sizes are filled in automatically from Phase 2.');
?>
<div class="tabs">
  <a href="<?= e(url('downloads/index')) ?>" class="<?= $tab === '' ? 'is-active' : '' ?>">All <span class="count"><?= count($rows) ?></span></a>
  <?php foreach ($cats as $c): ?>
    <a href="<?= e(url('downloads/index', ['category' => $c])) ?>" class="<?= $tab === $c ? 'is-active' : '' ?>"><?= e($c) ?> <span class="count"><?= count(array_filter($rows, static fn($r) => $r['category'] === $c)) ?></span></a>
  <?php endforeach; ?>
</div>
<?php if ($tab !== '') { $rows = array_values(array_filter($rows, static fn($r) => $r['category'] === $tab)); } ?>
<section class="card">
  <?= table_toolbar('dl-table', ['type' => ['All file types', ['PDF', 'WEBP', 'Link']], 'status' => ['Any status', ['Published', 'Draft', 'Hidden']]], 'Search downloads…') ?>
  <?= bulk_bar('dl-table') ?>
  <div class="table-wrap">
    <table class="table table-cards" id="dl-table" data-selectable data-reorder>
      <thead><tr><th class="col-grip"></th><th class="col-check"><input type="checkbox" class="check" aria-label="Select all"></th><th class="sortable">Download</th><th class="sortable">Category</th><th>Type</th><th>File / link</th><th>Size</th><th class="sortable">Status</th><th class="sortable">Order</th><th class="col-actions"></th></tr></thead>
      <tbody>
      <?php foreach ($rows as $r): $target = $r['file'] !== '' ? site_url($r['file']) : $r['external']; $edit = url('downloads/edit', ['id' => $r['id']]); ?>
        <tr>
          <td class="col-grip"><?= icon('grip') ?></td>
          <td class="col-check"><input type="checkbox" class="check" aria-label="Select"></td>
          <td><a class="cell-main" href="<?= e($edit) ?>"><?= $r['type'] === 'WEBP' ? thumb($r['file']) : '<span class="thumb thumb-empty">' . icon($r['type'] === 'Link' ? 'link' : 'file-text') . '</span>' ?><span><strong><?= e($r['title']) ?></strong></span></a></td>
          <td data-label="Category" class="nowrap"><?= e($r['category']) ?></td>
          <td data-label="Type" data-col="type"><span class="chip"><?= e($r['type']) ?></span></td>
          <td data-label="File / link"><a class="small muted" href="<?= e($target) ?>" target="_blank" rel="noopener"><?= e($r['file'] !== '' ? '/' . $r['file'] : parse_url($r['external'], PHP_URL_HOST)) ?></a></td>
          <td data-label="Size"><?= e($r['size']) ?></td>
          <td data-label="Status" data-col="status" data-value="<?= e($r['status']) ?>"><?= status_badge($r['status']) ?></td>
          <td data-label="Order" data-col="order"><?= (int) $r['order'] ?></td>
          <td class="col-actions"><?= row_menu([['Edit', 'edit', 'href="' . e($edit) . '"'], [$r['file'] !== '' ? 'Preview file' : 'Open link', 'eye', 'href="' . e($target) . '" target="_blank" rel="noopener"'], ['Replace file', 'refresh', 'href="' . e($edit) . '#replace"'], ['Hide', 'eye-off', demo_attr('Hide')], '-', ['Move to Recycle Bin', 'trash', 'data-confirm="delete" data-confirm-body="The download card is removed from the website. The file itself is kept while other content still uses it."']]) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= pagination(count($rows), count($rows)) ?>
</section>
<?php cms_footer();

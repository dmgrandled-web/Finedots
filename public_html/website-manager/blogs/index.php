<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$blogs = demo_blogs();
$src = q('source');
if (in_array($src, ['local', 'zoho'], true)) {
    $blogs = array_values(array_filter($blogs, static fn($b) => $b['source'] === $src));
}
cms_header(['title' => 'Blogs', 'section' => 'blogs', 'crumbs' => [['Website content', null], ['Blogs', null]]]);
echo page_head('Blogs Management', 'Articles on the Blogs page. FineDots CMS posts are edited here; Zoho Sites posts are edited in Zoho and only listed here.',
    btn('Comments', ['icon' => 'message', 'href' => url('blogs/comments')]) . btn('Open Zoho Sites', ['icon' => 'external', 'href' => 'https://finedots.zohosites.in/blogs', 'external' => true]) . btn('Create blog', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('blogs/edit', ['new' => 1])]));
echo demo_note('The two FineDots CMS posts are the existing local blog pages. The Zoho row is a placeholder: in Phase 5 Zoho posts are read from the live feed and are never edited from here.');
$all = demo_blogs();
?>
<div class="tabs" role="tablist">
  <a href="<?= e(url('blogs/index')) ?>" class="<?= $src === '' ? 'is-active' : '' ?>">All <span class="count"><?= count($all) ?></span></a>
  <a href="<?= e(url('blogs/index', ['source' => 'local'])) ?>" class="<?= $src === 'local' ? 'is-active' : '' ?>">FineDots CMS <span class="count"><?= count(array_filter($all, static fn($b) => $b['source'] === 'local')) ?></span></a>
  <a href="<?= e(url('blogs/index', ['source' => 'zoho'])) ?>" class="<?= $src === 'zoho' ? 'is-active' : '' ?>">Zoho Sites <span class="count"><?= count(array_filter($all, static fn($b) => $b['source'] === 'zoho')) ?></span></a>
</div>
<section class="card">
  <?= table_toolbar('blogs-table', ['status' => ['Any status', ['Published', 'Draft', 'Hidden']], 'category' => ['All categories', array_values(array_unique(array_column($all, 'category')))]], 'Search blogs…') ?>
  <?= bulk_bar('blogs-table', ['Publish', 'Unpublish', 'Move to Recycle Bin']) ?>
  <div class="table-wrap">
    <table class="table table-cards" id="blogs-table" data-selectable>
      <thead><tr><th class="col-check"><input type="checkbox" class="check" aria-label="Select all"></th><th class="sortable">Blog</th><th>Source</th><th class="sortable">Author</th><th class="sortable">Category</th><th class="sortable">Published</th><th class="sortable">Status</th><th class="sortable">Comments</th><th class="col-actions"><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>
      <?php foreach ($blogs as $b): $zoho = $b['source'] === 'zoho'; $edit = $zoho ? $b['url'] : url('blogs/edit', ['id' => $b['id']]); ?>
        <tr>
          <td class="col-check"><?php if (!$zoho): ?><input type="checkbox" class="check" aria-label="Select"><?php endif; ?></td>
          <td><a class="cell-main" href="<?= e($edit) ?>"<?= $zoho ? ' target="_blank" rel="noopener"' : '' ?>><?= thumb($b['cover']) ?><span><strong><?= e($b['title']) ?></strong><small><?= implode(' · ', array_map('e', $b['tags'])) ?: ($zoho ? 'Hosted on Zoho Sites' : '') ?></small></span></a></td>
          <td data-label="Source"><?= source_badge($b['source']) ?></td>
          <td data-label="Author" class="nowrap"><?= e($b['author']) ?></td>
          <td data-label="Category" data-col="category" class="nowrap"><?= e($b['category']) ?></td>
          <td data-label="Published" class="nowrap" data-sort="<?= e($b['published']) ?>"><?= $b['published'] !== '' ? e(date('d M Y', strtotime($b['published']))) : '<span class="muted">Not published</span>' ?><br><small class="muted">Updated <?= e(date('d M', strtotime($b['updated']))) ?></small></td>
          <td data-label="Status" data-col="status" data-value="<?= e($b['status']) ?>"><?= status_badge($b['status']) ?></td>
          <td data-label="Comments"><?= $b['comments'] === null ? '<span class="muted" title="Managed in Zoho">n/a</span>' : '<a href="' . e(url('blogs/comments')) . '">' . (int) $b['comments'] . '</a>' ?></td>
          <td class="col-actions"><?= $zoho
              ? row_menu([['Open in Zoho Sites', 'external', 'href="' . e($b['url']) . '" target="_blank" rel="noopener"'], ['View on website', 'eye', 'href="' . e(CMS_LIVE_SITE . '/blogs') . '" target="_blank" rel="noopener"']])
              : row_menu([['Edit', 'edit', 'href="' . e($edit) . '"'], ['Preview', 'eye', 'href="' . e(url('preview', ['page' => $b['url'] ?: '/blogs', 'title' => $b['title']])) . '"'], ['Comments', 'message', 'href="' . e(url('blogs/comments')) . '"'], $b['status'] === 'published' ? ['Unpublish', 'eye-off', demo_attr('Unpublish')] : ['Publish', 'send', demo_attr('Publish')], ['Version history', 'history', 'data-modal-open="modal-history"'], '-', ['Move to Recycle Bin', 'trash', 'data-confirm="delete"']]) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <?= pagination(count($blogs), count($blogs)) ?>
</section>
<?php cms_footer();

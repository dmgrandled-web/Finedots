<?php
/** Blogs Management: summary, filters, articles table with row and bulk actions. */
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('blogs', 'view');

$f = [
    'q' => q('q'), 'author' => q('author'), 'category' => q('category'), 'status' => q('status'),
    'from' => q('from'), 'to' => q('to'), 'sort' => q('sort', 'updated'), 'dir' => q('dir', 'desc'), 'page' => q('page', '1'), 'per' => q('per', '20'),
];
$counts = blog_counts();
$list = blog_dashboard_rows($f);
$comments = blog_comment_counts();
$authors = blog_author_filter_options();
$cats = content_categories('blog');
$source = blog_source();
$canPublish = can('blogs', 'publish');
$canDelete = can('blogs', 'delete');
$canCreate = can('blogs', 'create');
$canEdit = can('blogs', 'edit');

/** Link to this page with some filters changed. */
$link = static function (array $change) use ($f): string {
    $qs = array_filter(array_merge($f, ['page' => ''], $change), static fn($v) => $v !== '' && $v !== null);
    if (($qs['sort'] ?? '') === 'updated' && ($qs['dir'] ?? '') === 'desc') {
        unset($qs['sort'], $qs['dir']);
    }
    if (($qs['per'] ?? '') === '20') {
        unset($qs['per']);
    }
    return url('blogs/index', $qs);
};
$sortTh = static function (string $key, string $label) use ($f, $link): string {
    $active = $f['sort'] === $key || ($key === 'updated' && $f['sort'] === '');
    $dir = $active && $f['dir'] === 'asc' ? 'desc' : 'asc';
    if (!$active && in_array($key, ['date', 'updated'], true)) {
        $dir = 'desc';
    }
    $cls = $active ? ($f['dir'] === 'asc' ? ' sort-asc' : ' sort-desc') : '';
    return '<th class="th-sort-col' . $cls . '" aria-sort="' . ($active ? ($f['dir'] === 'asc' ? 'ascending' : 'descending') : 'none') . '"><a class="th-sort" href="' . e($link(['sort' => $key, 'dir' => $dir])) . '">' . e($label) . '</a></th>';
};
$statusBadge = static function (array $r): string {
    $label = ['published' => 'Published', 'draft' => 'Draft', 'hidden' => 'Unpublished'][$r['status']] ?? ucfirst($r['status']);
    $out = '<span class="badge badge-' . e($r['status']) . '"><span class="dot"></span>' . e($label) . '</span>';
    if ($r['has_changes'] && $r['live_data'] !== null && $r['status'] !== 'draft') {
        $out .= '<br><span class="badge badge-draft" title="Saved edits that are not on the website yet"><span class="dot"></span>Unpublished changes</span>';
    }
    return $out;
};

cms_header(['title' => 'Blogs Management', 'section' => 'blogs', 'crumbs' => [['Website content', null], ['Blogs', null]]]);
echo page_head('Blogs Management', 'Create, manage and publish articles directly to the FineDots website.',
    btn('Comments', ['icon' => 'message', 'href' => url('blogs/comments')])
    . ($canEdit ? btn('Authors', ['icon' => 'user', 'href' => url('blogs/authors')]) : '')
    . ($canEdit ? btn('Categories & tags', ['icon' => 'tag', 'href' => url('blogs/taxonomy')]) : '')
    . (cms_is_super_admin() ? btn('Zoho migration', ['icon' => 'database', 'href' => url('blogs/migration')]) : '')
    . ($canCreate ? btn('Create Blog', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('blogs/edit')]) : ''));

if ($source === 'zoho') {
    echo note_box('The public Blogs page still also lists the posts in the Zoho Sites feed. Articles published here appear on the website straight away. Once the Zoho articles have been migrated and checked, a Super Admin switches the Blogs page to FineDots CMS only under “Zoho migration”.', 'Transition period.');
}
?>
<div class="stats blog-stats">
  <?php foreach ([
      ['Total Blogs', $counts['total'], 'file-text', ''],
      ['Published Blogs', $counts['published'], 'send', 'published'],
      ['Draft Blogs', $counts['draft'], 'edit', 'draft'],
      ['Unpublished Blogs', $counts['hidden'], 'eye-off', 'hidden'],
  ] as [$label, $n, $ico, $st]): ?>
    <a class="stat<?= $f['status'] === $st && ($st !== '' || $f['status'] === '') ? ' is-current' : '' ?>" href="<?= e(url('blogs/index', $st !== '' ? ['status' => $st] : [])) ?>">
      <div class="stat-top"><span><?= e($label) ?></span><span class="stat-ico"><?= icon($ico) ?></span></div>
      <div class="stat-val"><?= (int) $n ?></div>
    </a>
  <?php endforeach; ?>
  <a class="stat" href="<?= e(can('trash') ? url('trash/index', ['type' => 'blog']) : '#') ?>">
    <div class="stat-top"><span>Deleted Blogs</span><span class="stat-ico"><?= icon('trash') ?></span></div>
    <div class="stat-val"><?= (int) $counts['deleted'] ?></div>
    <div class="stat-sub">In the Recycle Bin</div>
  </a>
</div>

<section class="card">
  <form class="toolbar blog-filters" method="get" action="<?= e(url('blogs/index')) ?>" role="search">
    <label class="search-field"><?= icon('search') ?><input type="search" name="q" value="<?= e($f['q']) ?>" placeholder="Search by blog title…" aria-label="Search by blog title"></label>
    <select class="select select-sm" name="author" aria-label="Filter by author">
      <option value="">All authors</option>
      <?php foreach ($authors as $k => $name): ?><option value="<?= e((string) $k) ?>"<?= $f['author'] === (string) $k ? ' selected' : '' ?>><?= e($name) ?></option><?php endforeach; ?>
    </select>
    <select class="select select-sm" name="category" aria-label="Filter by category">
      <option value="">All categories</option>
      <?php foreach ($cats as $c): ?><option value="<?= (int) $c['id'] ?>"<?= $f['category'] === (string) $c['id'] ? ' selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?>
    </select>
    <select class="select select-sm" name="status" aria-label="Filter by status">
      <?php foreach (['' => 'All statuses', 'published' => 'Published', 'draft' => 'Draft', 'hidden' => 'Unpublished', 'changes' => 'Unpublished changes'] as $k => $l): ?><option value="<?= e($k) ?>"<?= $f['status'] === $k ? ' selected' : '' ?>><?= e($l) ?></option><?php endforeach; ?>
    </select>
    <label class="date-filter"><span>From</span><input class="input input-sm" type="date" name="from" value="<?= e($f['from']) ?>" aria-label="Published from"></label>
    <label class="date-filter"><span>To</span><input class="input input-sm" type="date" name="to" value="<?= e($f['to']) ?>" aria-label="Published until"></label>
    <input type="hidden" name="sort" value="<?= e($f['sort']) ?>"><input type="hidden" name="dir" value="<?= e($f['dir']) ?>">
    <?= btn('Apply', ['size' => 'sm', 'icon' => 'filter', 'type' => 'submit']) ?>
    <?php if ($f['q'] . $f['author'] . $f['category'] . $f['status'] . $f['from'] . $f['to'] !== ''): ?><?= btn('Reset', ['size' => 'sm', 'variant' => 'ghost', 'href' => url('blogs/index')]) ?><?php endif; ?>
  </form>
  <?php
  $bulk = [];
  if ($canPublish) {
      $bulk['Publish'] = 'publish';
      $bulk['Unpublish'] = 'hide';
  }
  if ($canDelete) {
      $bulk['Move to Recycle Bin'] = 'delete';
  }
  echo bulk_bar('blogs-table', 'blog', $bulk);
  ?>
  <?php if (!$list['rows']): ?>
    <div class="empty"><?= icon('file-text') ?>
      <strong><?= $counts['total'] ? 'No articles match these filters' : 'No articles yet' ?></strong>
      <p class="muted"><?= $counts['total'] ? 'Change or reset the filters to see more articles.' : ($canCreate ? 'Click “Create Blog” to write the first article.' : 'Nothing has been added yet.') ?></p>
    </div>
  <?php else: ?>
  <div class="table-wrap">
    <table class="table table-cards blog-table" id="blogs-table"<?= $bulk ? ' data-selectable' : '' ?>>
      <thead><tr>
        <?php if ($bulk): ?><th class="col-check"><input type="checkbox" class="check" aria-label="Select all on this page"></th><?php endif; ?>
        <th class="col-thumb">Featured Image</th>
        <?= $sortTh('title', 'Blog Title') ?>
        <?= $sortTh('author', 'Author') ?>
        <?= $sortTh('category', 'Category') ?>
        <?= $sortTh('date', 'Published Date') ?>
        <?= $sortTh('updated', 'Last Updated') ?>
        <?= $sortTh('status', 'Status') ?>
        <th class="col-actions">Actions</th>
      </tr></thead>
      <tbody>
      <?php foreach ($list['rows'] as $r):
          $d = $r['d'];
          $id = (int) $r['id'];
          $public = blog_public_path((string) $r['slug'], $r['import_key']);
          [$cn, $cp] = $comments[$r['slug']] ?? [0, 0];
          $edit = url('blogs/edit', ['id' => $id]);
          $items = [[$canEdit ? 'Edit' : 'View', $canEdit ? 'edit' : 'eye', 'href="' . e($edit) . '"'],
              ['Preview', 'eye', 'href="' . e(url('preview', ['type' => 'blog', 'id' => $id])) . '"']];
          if ($r['status'] === 'published') {
              $items[] = ['View Live Article', 'external', 'href="' . e(CMS_LIVE_SITE . $public) . '" target="_blank" rel="noopener"'];
          }
          if ($canCreate) {
              $items[] = ['Duplicate', 'copy', post_attr(['do' => 'duplicate', 'type' => 'blog', 'id' => $id])];
          }
          if ($canPublish) {
              if ($r['status'] !== 'published') {
                  $items[] = ['Publish', 'send', post_attr(['do' => 'publish_one', 'type' => 'blog', 'id' => $id])];
              } elseif ($r['has_changes']) {
                  $items[] = ['Update Published Blog', 'send', post_attr(['do' => 'publish_one', 'type' => 'blog', 'id' => $id])];
              }
              if ($r['status'] === 'published') {
                  $items[] = ['Unpublish', 'eye-off', post_attr(['do' => 'hide', 'type' => 'blog', 'id' => $id], 'delete', 'Unpublish “' . $r['display_title'] . '”?', 'It is removed from the Blogs page, its article URL and the sitemap, but stays here. You can publish it again at any time.', 'Unpublish')];
              }
          }
          if ($cn) {
              $items[] = ['Comments (' . $cn . ')', 'message', 'href="' . e(url('blogs/comments', ['article' => $r['slug']])) . '"'];
          }
          if ($canDelete) {
              $items[] = '-';
              $items[] = ['Delete', 'trash', post_attr(['do' => 'delete', 'type' => 'blog', 'id' => $id], 'delete', 'Delete “' . $r['display_title'] . '”?', 'The article is removed from the website and moved to the Recycle Bin with its comments kept. You can restore it later; restored articles stay unpublished until you publish them.', 'Move to Recycle Bin')];
          }
          ?>
        <tr data-id="<?= $id ?>">
          <?php if ($bulk): ?><td class="col-check"><input type="checkbox" class="check" aria-label="Select <?= e($r['display_title']) ?>"></td><?php endif; ?>
          <td class="col-thumb"><?= blog_thumb((string) ($d['featured_image'] ?? '')) ?></td>
          <td data-label="Blog Title"><a class="cell-title" href="<?= e($edit) ?>"><strong><?= e($r['display_title']) ?></strong></a>
            <small class="muted blog-url"><?= e($public) ?></small>
            <?php if (str_starts_with((string) $r['import_key'], 'zoho:')): ?><span class="chip chip-ext" title="Migrated from Zoho Sites">From Zoho</span><?php endif; ?>
            <?php if ($cp): ?><a class="badge badge-pending" href="<?= e(url('blogs/comments', ['article' => $r['slug'], 'status' => 'pending'])) ?>"><span class="dot"></span><?= $cp ?> comment<?= $cp === 1 ? '' : 's' ?> pending</a><?php endif; ?>
          </td>
          <td data-label="Author"><?= $r['author_label'] !== '' ? e($r['author_label']) : '<span class="muted">—</span>' ?></td>
          <td data-label="Category"><?= e((string) $r['category_name']) ?: '<span class="muted">—</span>' ?></td>
          <td data-label="Published Date" class="nowrap"><?= $r['date'] !== '' ? e(fmt_date($r['date'])) : '<span class="muted">' . ($r['status'] === 'published' ? '—' : 'On publish') . '</span>' ?></td>
          <td data-label="Last Updated" class="nowrap"><?= e(fmt_date($r['updated_at'])) ?><br><small class="muted"><?= e($r['updated_by_name'] ?? '—') ?></small></td>
          <td data-label="Status"><?= $statusBadge($r) ?></td>
          <td class="col-actions"><?= row_menu($items) ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div class="pager">
    <span>Showing <?= ($list['page'] - 1) * $list['per'] + 1 ?>–<?= ($list['page'] - 1) * $list['per'] + count($list['rows']) ?> of <?= (int) $list['total'] ?></span>
    <div class="pager-btns">
      <form method="get" action="<?= e(url('blogs/index')) ?>" class="inline-form">
        <?php foreach ($f as $k => $v): if ($k !== 'per' && $k !== 'page' && $v !== ''): ?><input type="hidden" name="<?= e($k) ?>" value="<?= e($v) ?>"><?php endif; endforeach; ?>
        <select class="select select-sm" name="per" aria-label="Articles per page" data-autosubmit>
          <?php foreach ([10, 20, 50, 100] as $n): ?><option value="<?= $n ?>"<?= $list['per'] === $n ? ' selected' : '' ?>><?= $n ?> per page</option><?php endforeach; ?>
        </select>
      </form>
      <?= $list['page'] > 1 ? btn('', ['size' => 'sm', 'icon' => 'chevron-left', 'title' => 'Previous page', 'href' => $link(['page' => $list['page'] - 1])]) : btn('', ['size' => 'sm', 'icon' => 'chevron-left', 'title' => 'Previous page', 'attrs' => 'disabled']) ?>
      <span class="pager-num is-current"><?= (int) $list['page'] ?></span><span class="muted small">of <?= (int) $list['pages'] ?></span>
      <?= $list['page'] < $list['pages'] ? btn('', ['size' => 'sm', 'icon' => 'chevron-right', 'title' => 'Next page', 'href' => $link(['page' => $list['page'] + 1])]) : btn('', ['size' => 'sm', 'icon' => 'chevron-right', 'title' => 'Next page', 'attrs' => 'disabled']) ?>
    </div>
  </div>
  <?php endif; ?>
</section>
<?php
cms_footer();

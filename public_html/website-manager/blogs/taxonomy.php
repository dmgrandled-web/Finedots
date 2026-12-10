<?php
/** Blog categories and tags. */
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('blogs', 'view');
$canEdit = can('blogs', 'edit');

if (is_post()) {
    require_post_csrf();
    if (!$canEdit) {
        cms_forbidden();
    }
    $do = (string) ($_POST['do'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);
    $back = url('blogs/taxonomy');
    switch ($do) {
        case 'cat_add':
            [$cid, $err] = blog_category_create((string) ($_POST['name'] ?? ''));
            $err !== '' ? flash($err, 'error') : flash('Category added.');
            redirect($back);
        case 'cat_save':
            // Rename and reorder in one go.
            $names = (array) ($_POST['name'] ?? []);
            db_tx(function () use ($names) {
                $i = 0;
                foreach ($names as $cid => $name) {
                    $name = clean_text($name, 120);
                    if ($name === '') {
                        continue;
                    }
                    $slug = slugify($name) ?: 'category-' . (int) $cid;
                    if (db_val('SELECT id FROM cms_blog_categories WHERE slug = ? AND id <> ?', [$slug, (int) $cid])) {
                        $slug .= '-' . (int) $cid;
                    }
                    db_exec('UPDATE cms_blog_categories SET name = ?, slug = ?, display_order = ? WHERE id = ?', [$name, $slug, ++$i, (int) $cid]);
                }
            });
            activity_log('edited', 'blog', null, 'Updated blog categories');
            flash('Categories saved.');
            redirect($back);
        case 'cat_delete':
            $cat = db_one('SELECT id, name FROM cms_blog_categories WHERE id = ?', [$id]);
            if (!$cat) {
                redirect($back);
            }
            $inUse = blog_category_in_use($id);
            $to = (string) ($_POST['reassign'] ?? '');
            if ($inUse > 0 && $to === '') {
                flash('“' . $cat['name'] . '” is used by ' . $inUse . ' article' . ($inUse === 1 ? '' : 's') . '. Choose a category to move them to (or “No category”) before deleting it.', 'error');
                redirect(url('blogs/taxonomy', ['delete' => $id]));
            }
            $toId = ctype_digit($to) && (int) $to > 0 && (int) $to !== $id ? (int) $to : null;
            if ($toId !== null && !db_val('SELECT id FROM cms_blog_categories WHERE id = ?', [$toId])) {
                flash('Choose a valid category.', 'error');
                redirect(url('blogs/taxonomy', ['delete' => $id]));
            }
            db_tx(function () use ($id, $toId, $inUse) {
                if ($inUse > 0) {
                    blog_category_reassign($id, $toId);
                }
                db_exec('DELETE FROM cms_blog_categories WHERE id = ?', [$id]);
            });
            $toName = $toId ? (string) db_val('SELECT name FROM cms_blog_categories WHERE id = ?', [$toId]) : 'no category';
            activity_log('deleted', 'blog', null, 'Deleted blog category “' . $cat['name'] . '”' . ($inUse ? ' and moved ' . $inUse . ' article(s) to ' . $toName : ''));
            flash('Category deleted.' . ($inUse ? ' ' . $inUse . ' article' . ($inUse === 1 ? ' was' : 's were') . ' moved to ' . $toName . '.' : ''));
            redirect($back);
        case 'tag_add':
            $names = blog_tag_names((string) ($_POST['name'] ?? ''));
            blog_tags_sync($names);
            flash($names ? 'Tag' . (count($names) === 1 ? '' : 's') . ' added.' : 'Enter a tag name.', $names ? 'ok' : 'error');
            redirect($back . '#tags');
        case 'tag_rename':
            $tag = db_one('SELECT id, name FROM cms_blog_tags WHERE id = ?', [$id]);
            $new = clean_text($_POST['name'] ?? '', 80);
            if (!$tag || $new === '' || str_contains($new, ',')) {
                flash('Enter a new tag name without commas.', 'error');
                redirect($back . '#tags');
            }
            $n = blog_tag_rewrite($tag['name'], $new);
            $existing = db_val('SELECT id FROM cms_blog_tags WHERE slug = ? AND id <> ?', [blog_tag_slug($new), $id]);
            if ($existing) {
                db_exec('DELETE FROM cms_blog_tags WHERE id = ?', [$id]); // merged into the existing tag
            } else {
                db_exec('UPDATE cms_blog_tags SET name = ?, slug = ? WHERE id = ?', [$new, blog_tag_slug($new), $id]);
            }
            activity_log('edited', 'blog', null, 'Renamed blog tag “' . $tag['name'] . '” to “' . $new . '” on ' . $n . ' article(s)');
            flash('Tag renamed' . ($existing ? ' and merged' : '') . ' on ' . $n . ' article' . ($n === 1 ? '' : 's') . '. Published articles show the new name straight away.');
            redirect($back . '#tags');
        case 'tag_delete':
            $tag = db_one('SELECT id, name FROM cms_blog_tags WHERE id = ?', [$id]);
            if ($tag) {
                $n = blog_tag_rewrite($tag['name'], '');
                db_exec('DELETE FROM cms_blog_tags WHERE id = ?', [$id]);
                activity_log('deleted', 'blog', null, 'Deleted blog tag “' . $tag['name'] . '” from ' . $n . ' article(s)');
                flash('Tag deleted' . ($n ? ' and removed from ' . $n . ' article' . ($n === 1 ? '' : 's') : '') . '.');
            }
            redirect($back . '#tags');
    }
    redirect($back);
}

$cats = blog_categories_with_counts();
$tags = blog_tags_with_counts();
$deleting = q('delete') !== '' ? db_one('SELECT id, name FROM cms_blog_categories WHERE id = ?', [(int) q('delete')]) : null;
cms_header(['title' => 'Categories & tags', 'section' => 'blogs', 'crumbs' => [['Blogs', url('blogs/index')], ['Categories & tags', null]]]);
echo page_head('Categories & tags', 'Organise articles. Categories can be reordered; a category that is still used must be reassigned before it is deleted.',
    btn('All blogs', ['icon' => 'chevron-left', 'href' => url('blogs/index')]));
?>
<?php if ($deleting && $canEdit): $n = blog_category_in_use((int) $deleting['id']); ?>
<section class="card card-danger" style="margin-bottom:16px">
  <header class="card-h"><div><h2>Delete category “<?= e($deleting['name']) ?>”</h2><p><?= $n ?> article<?= $n === 1 ? '' : 's' ?> (any status, Recycle Bin included) use<?= $n === 1 ? 's' : '' ?> this category. Choose where to move <?= $n === 1 ? 'it' : 'them' ?>.</p></div></header>
  <form method="post" action="<?= e(url('blogs/taxonomy')) ?>" class="card-b row" style="gap:8px;flex-wrap:wrap">
    <?= csrf_field() ?><input type="hidden" name="do" value="cat_delete"><input type="hidden" name="id" value="<?= (int) $deleting['id'] ?>">
    <select class="select" name="reassign" required aria-label="Move articles to" style="max-width:320px">
      <option value="">— Move articles to… —</option>
      <?php foreach ($cats as $c): if ((int) $c['id'] !== (int) $deleting['id']): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option><?php endif; endforeach; ?>
      <option value="0">No category</option>
    </select>
    <?= btn('Move articles and delete', ['variant' => 'danger', 'icon' => 'trash', 'type' => 'submit']) ?><?= btn('Cancel', ['variant' => 'ghost', 'href' => url('blogs/taxonomy')]) ?>
  </form>
</section>
<?php endif; ?>
<div class="grid-2">
  <section class="card" id="categories">
    <header class="card-h"><div><h2>Categories</h2><p>Drag to reorder, edit names in place, then save.</p></div></header>
    <?php if ($canEdit): ?>
    <form method="post" action="<?= e(url('blogs/taxonomy')) ?>" class="toolbar"><?= csrf_field() ?><input type="hidden" name="do" value="cat_add">
      <input class="input input-sm" name="name" maxlength="120" placeholder="New category, e.g. LED Technology" aria-label="New category name" required dir="auto" style="flex:1">
      <?= btn('Add Category', ['size' => 'sm', 'variant' => 'primary', 'icon' => 'plus', 'type' => 'submit']) ?>
    </form>
    <?php endif; ?>
    <?php if (!$cats): ?>
      <div class="empty"><?= icon('tag') ?><strong>No categories yet</strong><p class="muted">Suggestions: LED Technology, Product Knowledge, Business Solutions, Industry Insights, Product Updates, Company News, Installation Projects, Digital Advertising. The Zoho migration imports the categories the articles already use.</p></div>
    <?php else: ?>
    <form method="post" action="<?= e(url('blogs/taxonomy')) ?>"><?= csrf_field() ?><input type="hidden" name="do" value="cat_save">
      <div class="rep-rows tax-list">
      <?php foreach ($cats as $c): ?>
        <div class="rep-row tax-row" draggable="<?= $canEdit ? 'true' : 'false' ?>">
          <span class="rep-grip" title="Drag to reorder"><?= icon('grip') ?></span>
          <input class="input input-sm" name="name[<?= (int) $c['id'] ?>]" value="<?= e($c['name']) ?>" maxlength="120" aria-label="Category name" dir="auto"<?= $canEdit ? '' : ' disabled' ?>>
          <span class="muted small nowrap" title="Published / all articles"><?= (int) $c['published'] ?> published · <?= (int) $c['count'] ?> total</span>
          <?php if ($canEdit): ?><?= btn('', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'trash', 'title' => 'Delete category', 'href' => url('blogs/taxonomy', ['delete' => (int) $c['id']])]) ?><?php endif; ?>
        </div>
      <?php endforeach; ?>
      </div>
      <?php if ($canEdit): ?><div class="card-f row" style="justify-content:flex-end"><?= btn('Save categories', ['size' => 'sm', 'icon' => 'save', 'type' => 'submit']) ?></div><?php endif; ?>
    </form>
    <?php endif; ?>
  </section>

  <section class="card" id="tags">
    <header class="card-h"><div><h2>Tags</h2><p>Renaming or deleting a tag updates every article that uses it.</p></div></header>
    <?php if ($canEdit): ?>
    <form method="post" action="<?= e(url('blogs/taxonomy')) ?>" class="toolbar"><?= csrf_field() ?><input type="hidden" name="do" value="tag_add">
      <input class="input input-sm" name="name" maxlength="300" placeholder="New tags, separated by commas" aria-label="New tags" required dir="auto" style="flex:1">
      <?= btn('Add', ['size' => 'sm', 'icon' => 'plus', 'type' => 'submit']) ?>
    </form>
    <?php endif; ?>
    <?php if (!$tags): ?>
      <div class="empty"><?= icon('tag') ?><strong>No tags yet</strong><p class="muted">Tags typed in the blog editor are added here automatically.</p></div>
    <?php else: ?>
    <div class="table-wrap"><table class="table">
      <thead><tr><th>Tag</th><th>Articles</th><th class="col-actions"><span class="sr-only">Actions</span></th></tr></thead>
      <tbody>
      <?php foreach ($tags as $tg): ?>
        <tr>
          <td><?php if ($canEdit): ?><form method="post" action="<?= e(url('blogs/taxonomy')) ?>" class="inline-form tag-rename"><?= csrf_field() ?><input type="hidden" name="do" value="tag_rename"><input type="hidden" name="id" value="<?= (int) $tg['id'] ?>"><input class="input input-sm" name="name" value="<?= e($tg['name']) ?>" maxlength="80" aria-label="Tag name" dir="auto"><?= btn('', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'save', 'title' => 'Rename tag', 'type' => 'submit']) ?></form><?php else: ?><?= e($tg['name']) ?><?php endif; ?></td>
          <td><?= (int) $tg['count'] ?></td>
          <td class="col-actions"><?php if ($canEdit): ?><?= btn('', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'trash', 'title' => 'Delete tag', 'attrs' => 'data-form-post="tag-action" data-do="tag_delete" data-id="' . (int) $tg['id'] . '" data-confirm="delete" data-confirm-title="Delete the tag “' . e($tg['name']) . '”?" data-confirm-body="It is removed from ' . (int) $tg['count'] . ' article(s), including published ones. The articles themselves are not changed otherwise." data-confirm-ok="Delete tag"']) ?><?php endif; ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table></div>
    <?php endif; ?>
  </section>
</div>
<form method="post" action="<?= e(url('blogs/taxonomy')) ?>" id="tag-action" hidden><?= csrf_field() ?><input type="hidden" name="do"><input type="hidden" name="id"></form>
<?php
cms_footer();

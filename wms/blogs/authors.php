<?php
/** Blog authors: add, edit, hide/show, reorder and remove (when unused). */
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
    switch ($do) {
        case 'save':
            [$newId, $errors] = blog_author_save($id, $_POST);
            if ($errors) {
                $_SESSION['cms_old']['author'] = $_POST;
                $_SESSION['cms_form_errors'] = $errors;
                flash(implode(' ', $errors), 'error');
                redirect(url('blogs/authors', ['edit' => $id ?: 'new']));
            }
            flash($id ? 'Author updated. Published articles now show the new details.' : 'Author added. Choose it in the blog editor.');
            redirect(url('blogs/authors'));
        case 'toggle':
            $a = blog_author($id);
            if ($a) {
                $new = $a['status'] === 'active' ? 'hidden' : 'active';
                db_exec('UPDATE cms_blog_authors SET status = ? WHERE id = ?', [$new, $id]);
                activity_log('edited', 'blog', null, ($new === 'hidden' ? 'Deactivated' : 'Activated') . ' blog author “' . $a['name'] . '”');
                flash($new === 'hidden' ? 'Author deactivated. Existing articles keep showing this author; it is no longer offered for new articles.' : 'Author activated.');
            }
            redirect(url('blogs/authors'));
        case 'delete':
            $a = blog_author($id);
            if ($a) {
                $n = blog_author_usage($id);
                if ($n > 0) {
                    flash('“' . $a['name'] . '” is credited on ' . $n . ' article' . ($n === 1 ? '' : 's') . ' (Recycle Bin included). Deactivate the author instead, or choose another author on those articles first.', 'error');
                } else {
                    db_exec('DELETE FROM cms_blog_authors WHERE id = ?', [$id]);
                    activity_log('deleted', 'blog', null, 'Removed blog author “' . $a['name'] . '”');
                    flash('Author removed.');
                }
            }
            redirect(url('blogs/authors'));
        case 'reorder':
            $ids = array_map('intval', (array) ($_POST['ids'] ?? []));
            db_tx(function () use ($ids) {
                foreach ($ids as $i => $aid) {
                    db_exec('UPDATE cms_blog_authors SET display_order = ? WHERE id = ?', [$i + 1, $aid]);
                }
            });
            flash('Order saved.');
            redirect(url('blogs/authors'));
    }
    redirect(url('blogs/authors'));
}

$editKey = q('edit');
$editing = $editKey === 'new' ? [] : ($editKey !== '' ? blog_author((int) $editKey) : null);
if (isset($_SESSION['cms_old']['author'])) {
    $editing = array_merge((array) $editing, $_SESSION['cms_old']['author']);
    unset($_SESSION['cms_old']['author']);
}
$authors = blog_authors();
$usage = [];
foreach ($authors as $a) {
    $usage[(int) $a['id']] = blog_author_usage((int) $a['id']);
}

cms_header(['title' => 'Blog authors', 'section' => 'blogs', 'crumbs' => [['Blogs', url('blogs/index')], ['Authors', null]]]);
echo page_head('Authors', 'Author profiles are chosen in the blog editor and shown on each article. Changing a profile updates every article that credits it.',
    btn('All blogs', ['icon' => 'chevron-left', 'href' => url('blogs/index')])
    . ($canEdit ? btn('Add Author', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('blogs/authors', ['edit' => 'new'])]) : ''));
if (!blog_tables_ready()) {
    echo '<div class="alert alert-error" role="alert">' . icon('alert') . '<span>The blog tables are missing. Run <code>migrations/cms/20261210_01_blog_native.mysql.sql</code> first.</span></div>';
    cms_footer();
    exit;
}
?>
<?php if ($editing !== null && $canEdit): $eid = (int) ($editing['id'] ?? 0); ?>
<section class="card form-section" style="margin-bottom:16px">
  <header class="card-h"><div><h2><?= $eid ? 'Edit author' : 'Add author' ?></h2><p>Name, designation, short biography and a square profile photo.</p></div></header>
  <form method="post" action="<?= e(url('blogs/authors')) ?>" class="card-b form-grid">
    <?= csrf_field() ?><input type="hidden" name="do" value="save"><input type="hidden" name="id" value="<?= $eid ?>">
    <?= field('Author Name', 'name', (string) ($editing['name'] ?? ''), ['required' => true, 'max' => 120, 'attrs' => ' dir="auto"']) ?>
    <?= field('Author Designation', 'designation', (string) ($editing['designation'] ?? ''), ['max' => 150, 'placeholder' => 'e.g. Head of Marketing', 'attrs' => ' dir="auto"']) ?>
    <?= field('Short Author Biography', 'bio', (string) ($editing['bio'] ?? ''), ['type' => 'textarea', 'rows' => 3, 'wide' => true, 'counter' => 400, 'attrs' => ' dir="auto" maxlength="1500"']) ?>
    <?= media_field('Author Profile Image', 'image', (string) ($editing['image'] ?? ''), 'Square image, at least 200 × 200 px.', 'image/*', 'Blogs') ?>
    <?= field('Status', 'status', (string) ($editing['status'] ?? 'active'), ['type' => 'select', 'options' => ['active' => 'Active (offered in the editor)', 'hidden' => 'Deactivated (kept on existing articles)'], 'keyed' => true]) ?>
    <div class="field field-wide row" style="gap:8px"><?= btn($eid ? 'Save author' : 'Add author', ['variant' => 'primary', 'icon' => 'save', 'type' => 'submit']) ?><?= btn('Cancel', ['variant' => 'ghost', 'href' => url('blogs/authors')]) ?></div>
  </form>
</section>
<?php endif; ?>
<section class="card">
  <?php if (!$authors): ?>
    <div class="empty"><?= icon('user') ?><strong>No authors yet</strong><p class="muted">Add the people who write for the FineDots blog. The Zoho migration also adds the authors of migrated articles.</p></div>
  <?php else: ?>
  <form method="post" action="<?= e(url('blogs/authors')) ?>" id="author-order"><?= csrf_field() ?><input type="hidden" name="do" value="reorder">
  <div class="table-wrap"><table class="table table-cards">
    <thead><tr><?php if ($canEdit): ?><th class="col-grip" aria-label="Reorder"></th><?php endif; ?><th>Author</th><th>Designation</th><th>Articles</th><th>Status</th><th class="col-actions"><span class="sr-only">Actions</span></th></tr></thead>
    <tbody class="rep-rows">
    <?php foreach ($authors as $a): $aid = (int) $a['id']; ?>
      <tr class="rep-row" draggable="<?= $canEdit ? 'true' : 'false' ?>">
        <?php if ($canEdit): ?><td class="col-grip" title="Drag to reorder"><?= icon('grip') ?><input type="hidden" name="ids[]" value="<?= $aid ?>"></td><?php endif; ?>
        <td><span class="cell-main"><?= $a['image'] !== '' ? '<img class="avatar-img" src="' . e(media_src($a['image'])) . '" alt="" width="36" height="36" loading="lazy">' : '<span class="avatar">' . e(mb_strtoupper(mb_substr($a['name'], 0, 1))) . '</span>' ?><span><strong><?= e($a['name']) ?></strong><?php if ((string) $a['bio'] !== ''): ?><small class="muted"><?= e(blog_summary((string) $a['bio'], 90)) ?></small><?php endif; ?></span></span></td>
        <td data-label="Designation"><?= e($a['designation']) ?: '<span class="muted">—</span>' ?></td>
        <td data-label="Articles"><?= $usage[$aid] ? '<a href="' . e(url('blogs/index', ['author' => 'id:' . $aid])) . '">' . $usage[$aid] . '</a>' : '<span class="muted">0</span>' ?></td>
        <td data-label="Status"><?= status_badge($a['status'] === 'active' ? 'active' : 'disabled') ?></td>
        <td class="col-actions nowrap"><?php if ($canEdit): ?>
          <?= btn('Edit', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'edit', 'href' => url('blogs/authors', ['edit' => $aid])]) ?>
          <?= row_menu([
              [$a['status'] === 'active' ? 'Deactivate' : 'Activate', $a['status'] === 'active' ? 'eye-off' : 'eye', 'data-form-post="author-action" data-do="toggle" data-id="' . $aid . '"'],
              '-',
              ['Remove', 'trash', 'data-form-post="author-action" data-do="delete" data-id="' . $aid . '" data-confirm="delete" data-confirm-title="Remove “' . e($a['name']) . '”?" data-confirm-body="Only authors that are not credited on any article can be removed." data-confirm-ok="Remove author"'],
          ]) ?>
        <?php endif; ?></td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php if ($canEdit && count($authors) > 1): ?><div class="card-f row" style="justify-content:space-between"><span class="muted small">Drag rows to change the order authors are offered in the editor.</span><?= btn('Save order', ['size' => 'sm', 'type' => 'submit']) ?></div><?php endif; ?>
  </form>
  <?php endif; ?>
</section>
<form method="post" action="<?= e(url('blogs/authors')) ?>" id="author-action" hidden><?= csrf_field() ?><input type="hidden" name="do"><input type="hidden" name="id"></form>
<?php
cms_footer();

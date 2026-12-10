<?php
/** Create Blog / Edit Blog: the native blog editor. */
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('blogs', 'view');

$id = (int) q('id', '0');
$row = $id > 0 ? content_get('blog', $id) : null;
if ($id > 0 && !$row) {
    flash('That article no longer exists.', 'error');
    redirect(url('blogs/index'));
}
if ($row && $row['status'] === 'deleted') {
    flash('“' . $row['title'] . '” is in the Recycle Bin. Restore it to edit it.', 'info');
    redirect(url('trash/index', ['type' => 'blog']));
}
if (!$row) {
    require_can('blogs', 'create');
}
$d = $row ? content_working_data($row) : [];
$key = 'blog:' . ($row ? (int) $row['id'] : 0);
if (isset($_SESSION['cms_old'][$key])) {
    $d = $_SESSION['cms_old'][$key] + $d; // values from a submission that failed validation
    unset($_SESSION['cms_old'][$key]);
}
$readonly = !can('blogs', $row ? 'edit' : 'create');
$canPublish = can('blogs', 'publish');
$isNew = $row === null;
$status = $row['status'] ?? 'draft';
$isLive = $status === 'published';
$hasChanges = !$isNew && $row['draft_data'] !== null && $row['live_data'] !== null;
$public = $isNew ? '' : blog_public_path((string) $row['slug'], $row['import_key']);
$authorId = (int) ($d['author_id'] ?? 0);
if ($isNew && !$authorId) {
    // Default to the author profile with the signed-in user's name, if there is one.
    foreach (blog_authors(true) as $a) {
        if (mb_strtolower($a['name']) === mb_strtolower(cms_user()['name'])) {
            $authorId = (int) $a['id'];
        }
    }
}
$legacy = is_array($d['legacy'] ?? null) ? $d['legacy'] : [];
$v = static fn(string $k, string $def = ''): string => dv($d, $k, $def);
$statusLabel = ['published' => 'Published', 'draft' => 'Draft', 'hidden' => 'Unpublished'][$status] ?? ucfirst($status);
$title = $isNew ? 'Create Blog' : ($v('title') !== '' ? $v('title') : $row['title']);

cms_header(['title' => $isNew ? 'Create Blog' : 'Edit blog', 'section' => 'blogs', 'body_class' => 'blog-editor-page',
    'scripts' => ['js/blog-editor.js'],
    'crumbs' => [['Blogs', url('blogs/index')], [$isNew ? 'Create Blog' : $title, null]]]);
echo page_head($title, $isNew ? 'Write the article, add images, preview it, then publish it to the FineDots website.' : ($isLive ? 'Edits are saved as a draft. The website keeps the published version until you click “Update Published Blog”.' : ''),
    btn('All blogs', ['icon' => 'chevron-left', 'href' => url('blogs/index')])
    . (!$isNew && can('blogs', 'create') ? btn('Duplicate', ['icon' => 'copy', 'attrs' => post_attr(['do' => 'duplicate', 'type' => 'blog', 'id' => (int) $row['id']])]) : ''));

if (q('published') === '1' && $isLive) {
    echo '<div class="alert alert-ok publish-done" role="status">' . icon('check') . '<span><strong>' . (q('updated') === '1' ? 'The published article was updated.' : 'Your blog is live on the FineDots website.') . '</strong> It now appears on the Blogs page, at its article URL and in the sitemap.</span>'
        . btn('View Live Article', ['variant' => 'primary', 'size' => 'sm', 'icon' => 'external', 'href' => CMS_LIVE_SITE . $public, 'external' => true]) . '</div>';
}
if ($readonly) {
    echo note_box('You can view this article but your role cannot change it.', 'Read only.');
}
if ($legacy) {
    echo note_box('Migrated from Zoho Sites on ' . fmt_date((string) ($legacy['migrated_at'] ?? '')) . '. Original: ' . (string) ($legacy['url'] ?? '') . '. Its website address and comments are unchanged.', 'Migrated article.');
}
echo section_nav(['sec-basic' => 'Basic information', 'sec-image' => 'Featured image', 'sec-body' => 'Content', 'sec-seo' => 'SEO settings']);
$errors = form_errors();
?>
<form class="editor editor-form blog-form" method="post" action="<?= e(url('action')) ?>" enctype="multipart/form-data" novalidate
      data-api="<?= e(url('blogs/api')) ?>" data-preview="<?= e(url('preview', ['type' => 'blog'])) ?>" data-new="<?= $isNew ? '1' : '0' ?>" data-live="<?= $isLive ? '1' : '0' ?>"
      data-edit-url="<?= e(url('blogs/edit')) ?>"<?= $readonly ? ' data-readonly' : '' ?>>
  <?= csrf_field() ?>
  <input type="hidden" name="type" value="blog">
  <input type="hidden" name="id" value="<?= $isNew ? 0 : (int) $row['id'] ?>" data-blog-id>
  <input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>">
  <fieldset class="editor-main plain"<?= $readonly ? ' disabled' : '' ?>>

    <section class="card form-section" id="sec-basic">
      <header class="card-h"><div><h2>Basic information</h2><p>English and Tamil text are both supported everywhere.</p></div></header>
      <div class="card-b form-grid">
        <?= field('Blog Title', 'title', $v('title'), ['required' => true, 'wide' => true, 'max' => 250, 'attrs' => ' data-slug-source lang="en" dir="auto" autocomplete="off"', 'placeholder' => 'e.g. How to choose the right LED video wall for your store']) ?>
        <div class="field field-wide">
          <label for="f-slug">URL Slug</label>
          <div class="input-group"><span class="input-prefix">finedots.in<?= e(str_starts_with((string) ($row['import_key'] ?? ''), 'zoho:') ? '/blogs/post?slug=' : '/blogs/') ?></span>
            <input class="input<?= isset($errors['slug']) ? ' is-invalid' : '' ?>" id="f-slug" name="slug" value="<?= e($v('slug')) ?>" data-slug pattern="[a-z0-9-]+" maxlength="120" autocomplete="off"></div>
          <?php if (isset($errors['slug'])): ?><small class="field-error"><?= e($errors['slug']) ?></small><?php endif; ?>
          <small class="help" data-slug-status>Created from the title. Lowercase letters, numbers and hyphens.<?= $isLive ? ' Changing it adds a permanent (301) redirect from the old address.' : '' ?></small>
        </div>
        <?= field('Short Description / Excerpt', 'excerpt', $v('excerpt'), ['type' => 'textarea', 'rows' => 3, 'wide' => true, 'counter' => 220, 'attrs' => ' dir="auto"', 'help' => 'Shown on the Blogs page card and used as the default meta description.']) ?>

        <div class="field">
          <label for="f-category-id">Blog Category</label>
          <div class="input-row">
            <select class="select" id="f-category-id" name="category_id" data-category-select>
              <?php foreach (category_options('blog') as $cid => $cname): ?><option value="<?= e((string) $cid) ?>"<?= (string) $cid === $v('category_id') ? ' selected' : '' ?>><?= e($cname) ?></option><?php endforeach; ?>
            </select>
            <?php if (can('blogs', 'edit')): ?><?= btn('', ['icon' => 'plus', 'title' => 'New category', 'attrs' => 'data-new-category']) ?><?php endif; ?>
          </div>
          <div class="inline-add" data-new-category-box hidden>
            <input class="input input-sm" type="text" maxlength="120" placeholder="New category name" aria-label="New category name" data-new-category-name>
            <?= btn('Add', ['size' => 'sm', 'variant' => 'primary', 'attrs' => 'data-new-category-save']) ?>
          </div>
        </div>
        <?= field('Publication Date', 'publish_date', $v('publish_date'), ['type' => 'date', 'help' => 'Leave empty to use the day it is first published.']) ?>

        <div class="field field-wide">
          <label for="f-tags-input">Blog Tags</label>
          <div class="tag-input" data-tag-input>
            <input type="hidden" name="tags" value="<?= e($v('tags')) ?>" data-tags-value>
            <span class="tag-chips" data-tag-chips></span>
            <input class="tag-type" id="f-tags-input" type="text" list="blog-tag-list" placeholder="Type a tag and press Enter" autocomplete="off" dir="auto" data-tag-type>
          </div>
          <datalist id="blog-tag-list"><?php foreach (blog_tags_with_counts() as $tg): ?><option value="<?= e($tg['name']) ?>"><?php endforeach; ?></datalist>
          <small class="help">Press Enter or comma after each tag. Existing tags are suggested as you type.</small>
        </div>

        <div class="field field-wide">
          <label for="f-author-id">Author <span class="req" aria-hidden="true">*</span></label>
          <div class="input-row">
            <select class="select<?= isset($errors['author_name']) ? ' is-invalid' : '' ?>" id="f-author-id" name="author_id" required data-author-select>
              <?php foreach (blog_author_options($authorId) as $aid => $aname): ?><option value="<?= e((string) $aid) ?>"<?= (string) $aid === (string) $authorId ? ' selected' : '' ?>><?= e($aname) ?></option><?php endforeach; ?>
            </select>
            <?php if (can('blogs', 'edit')): ?><?= btn('New author', ['icon' => 'plus', 'attrs' => 'data-modal-open="modal-author"']) ?><?= btn('Manage', ['variant' => 'ghost', 'href' => url('blogs/authors'), 'external' => true]) ?><?php endif; ?>
          </div>
          <?php if (isset($errors['author_name'])): ?><small class="field-error">Choose the author before publishing.</small><?php endif; ?>
          <?php if (!$authorId && $v('author_name') !== ''): ?><small class="help">This article currently credits “<?= e($v('author_name')) ?>” (typed before author profiles existed). Choose a profile to replace it, or leave it empty to keep it.</small><input type="hidden" name="author_name" value="<?= e($v('author_name')) ?>"><input type="hidden" name="author_image" value="<?= e($v('author_image')) ?>"><?php endif; ?>
          <div class="author-card" data-author-card<?= $authorId ? '' : ' hidden' ?>></div>
          <script type="application/json" id="blog-authors-data"><?= json_encode(array_map(static fn($a) => ['id' => (int) $a['id'], 'name' => $a['name'], 'designation' => $a['designation'], 'image' => $a['image'] !== '' ? media_src($a['image']) : ''], blog_authors()), JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE) ?></script>
        </div>
      </div>
    </section>

    <section class="card form-section" id="sec-image">
      <header class="card-h"><div><h2>Featured image</h2><p>Shown at the top of the article and on the Blogs page card. Recommended <?= e(BLOG_RECOMMENDED_IMAGE) ?>, JPG, PNG or WebP. JPG and PNG uploads are converted to WebP automatically when that makes them smaller.</p></div></header>
      <div class="card-b form-grid">
        <div class="field field-wide" data-media-field data-featured>
          <input type="hidden" name="featured_image" value="<?= e($v('featured_image')) ?>" data-media-input>
          <div class="featured-drop<?= $v('featured_image') !== '' ? ' has-image' : '' ?>" data-featured-drop tabindex="0" role="group" aria-label="Featured image">
            <div class="featured-preview" data-media-preview><?php if ($v('featured_image') !== '' && is_image_path($v('featured_image'))): ?><img src="<?= e(media_src($v('featured_image'))) ?>" alt=""><?php else: ?><?= icon('image') ?><?php endif; ?></div>
            <div class="featured-empty">
              <?= icon('upload') ?><strong>Drag and drop an image here</strong><span class="muted small">or</span>
              <div class="media-field-actions">
                <?php if (can('media', 'create')): ?><label class="btn btn-secondary btn-sm"><?= icon('upload') ?><span>Browse files</span><input type="file" class="sr-only" accept="image/jpeg,image/png,image/webp" data-featured-upload></label><?php endif; ?>
                <?= btn('Media Library', ['size' => 'sm', 'icon' => 'image', 'attrs' => 'data-media-pick']) ?>
              </div>
            </div>
            <div class="featured-actions">
              <?php if (can('media', 'create')): ?><label class="btn btn-secondary btn-sm"><?= icon('upload') ?><span>Replace</span><input type="file" class="sr-only" accept="image/jpeg,image/png,image/webp" data-featured-upload></label><?php endif; ?>
              <?= btn('Library', ['size' => 'sm', 'icon' => 'image', 'attrs' => 'data-media-pick']) ?>
              <?= btn('Remove', ['size' => 'sm', 'variant' => 'danger-ghost', 'icon' => 'x', 'attrs' => 'data-media-clear']) ?>
            </div>
          </div>
          <code class="small muted" data-media-path><?= e($v('featured_image') !== '' ? '/' . ltrim($v('featured_image'), '/') : 'No image selected') ?></code>
          <small class="help" data-featured-dims></small>
        </div>
        <?= field('Image alternative text', 'featured_alt', $v('featured_alt'), ['max' => 250, 'attrs' => ' dir="auto"', 'help' => 'Describe the image for screen readers and search engines. Defaults to the title.']) ?>
        <?= field('Image caption', 'featured_caption', $v('featured_caption'), ['max' => 300, 'attrs' => ' dir="auto"', 'help' => 'Optional. Shown under the image at the start of the article.']) ?>
      </div>
    </section>

    <section class="card form-section" id="sec-body">
      <header class="card-h"><div><h2>Content <span class="req" aria-hidden="true">*</span></h2><p>Write or paste from ChatGPT, Word or Google Docs; formatting is cleaned automatically.</p></div></header>
      <div class="card-b">
        <?= blog_rich_editor('content', $v('content'), isset($errors['content'])) ?>
      </div>
    </section>

    <section class="card form-section" id="sec-seo">
      <header class="card-h"><div><h2>SEO settings</h2><p>Empty fields use sensible defaults from the title and excerpt. Fill them in only to override.</p></div></header>
      <div class="card-b form-grid">
        <?= field('SEO Page Title', 'seo_title', $v('seo_title'), ['counter' => 60, 'wide' => true, 'max' => 70, 'attrs' => ' dir="auto" data-default-from="title" data-default-suffix=" | FineDots Blog"']) ?>
        <?= field('Meta Description', 'meta_description', $v('meta_description'), ['type' => 'textarea', 'rows' => 2, 'counter' => 160, 'wide' => true, 'attrs' => ' dir="auto" data-default-from="excerpt"']) ?>
        <?= field('Focus Keyword', 'focus_keyword', $v('focus_keyword'), ['max' => 100, 'attrs' => ' dir="auto"', 'help' => 'For editors only: the phrase this article should rank for. It is not output as a meta keywords tag.']) ?>
        <?= field('Canonical URL', 'canonical', $v('canonical'), ['placeholder' => 'Leave blank to use the article URL', 'help' => 'Only set this when the article is first published on another website.']) ?>
        <div class="field field-wide keyword-check" data-keyword-check hidden></div>
        <div class="bserp field-wide" aria-label="Google search result preview" data-serp data-base="finedots.in<?= e(str_starts_with((string) ($row['import_key'] ?? ''), 'zoho:') ? '/blogs/post?slug=' : '/blogs/') ?>">
          <span class="bserp-label">Google search preview</span>
          <span class="bserp-site"><span class="bserp-fav">F</span><span><strong>FineDots</strong><span class="bserp-url" data-serp-url></span></span></span>
          <span class="bserp-title" data-serp-title></span>
          <span class="bserp-desc" data-serp-desc></span>
        </div>
        <?= field('Open Graph Title', 'og_title', $v('og_title'), ['max' => 120, 'attrs' => ' dir="auto" data-default-from="seo_title"', 'help' => 'Title when shared on LinkedIn, WhatsApp, Facebook or X.']) ?>
        <?= field('Open Graph Description', 'og_description', $v('og_description'), ['max' => 300, 'attrs' => ' dir="auto" data-default-from="meta_description"']) ?>
        <?= media_field('Social Sharing Image', 'og_image', $v('og_image'), 'Recommended 1200 × 630 px. Defaults to the featured image.', 'image/*', 'Blogs') ?>
      </div>
    </section>
  </fieldset>

  <aside class="editor-aside">
    <div class="card publish-card">
      <div class="card-h"><h2>Publish</h2><span class="save-state" data-save-state aria-live="polite"></span></div>
      <div class="card-b stack">
        <div class="kv"><span>Status</span><span><span class="badge badge-<?= e($status) ?>"><span class="dot"></span><?= e($statusLabel) ?></span><?= $hasChanges ? ' <span class="badge badge-draft"><span class="dot"></span>Unpublished changes</span>' : '' ?></span></div>
        <?php if (!$isNew): ?>
          <div class="kv"><span>Last saved</span><strong data-last-saved><?= e(fmt_date($row['updated_at'])) ?></strong></div>
          <div class="kv"><span>Saved by</span><strong><?= e($row['updated_by_name'] ?? '—') ?></strong></div>
          <?php if ($row['published_at']): ?><div class="kv"><span>Last published</span><strong><?= e(fmt_date($row['published_at'])) ?></strong></div><?php endif; ?>
          <div class="kv"><span>Version</span><strong>v<?= (int) $row['version'] ?></strong></div>
        <?php else: ?>
          <div class="kv"><span>Last saved</span><strong data-last-saved>Not saved yet</strong></div>
        <?php endif; ?>
        <p class="muted small" data-autosave-note><?= $readonly ? '' : 'Your work is saved automatically as a private draft every 30 seconds. Autosave never publishes.' ?></p>
        <?php if (!$readonly): ?>
        <div class="publish-btns">
          <?= btn('Save Draft', ['icon' => 'save', 'type' => 'submit', 'attrs' => 'name="do" value="save"']) ?>
          <?= btn($isLive ? 'Preview Changes' : 'Preview', ['icon' => 'eye', 'attrs' => 'data-blog-preview']) ?>
          <?php if ($canPublish): ?>
            <?= btn($isLive ? 'Update Published Blog' : 'Publish Blog', ['variant' => 'primary', 'icon' => 'send', 'type' => 'submit', 'attrs' => 'name="do" value="publish" data-validate-publish data-blog-publish']) ?>
          <?php else: ?>
            <?= btn('Submit for approval', ['variant' => 'primary', 'icon' => 'send', 'type' => 'submit', 'attrs' => 'name="do" value="submit"']) ?>
          <?php endif; ?>
        </div>
        <?php else: ?>
          <?php if (!$isNew): ?><?= btn('Preview', ['icon' => 'eye', 'href' => url('preview', ['type' => 'blog', 'id' => (int) $row['id']])]) ?><?php endif; ?>
        <?php endif; ?>
        <?php if ($isLive): ?><?= btn('View Live Article', ['variant' => 'ghost', 'icon' => 'external', 'href' => CMS_LIVE_SITE . $public, 'external' => true]) ?><?php endif; ?>
        <?php if ($isLive && $canPublish): ?>
          <?= btn('Unpublish', ['variant' => 'ghost', 'icon' => 'eye-off', 'size' => 'sm', 'attrs' => post_attr(['do' => 'hide', 'type' => 'blog', 'id' => (int) $row['id']], 'delete', 'Unpublish this article?', 'It is removed from the Blogs page, its article URL and the sitemap, but stays in the CMS with its comments. You can publish it again at any time.', 'Unpublish')]) ?>
        <?php endif; ?>
      </div>
    </div>
    <?php if (!$isNew): $revs = content_revisions('blog', (int) $row['id'], 5); ?>
    <div class="card"><div class="card-h"><h2>Revision history</h2><?= btn('View all', ['size' => 'sm', 'variant' => 'ghost', 'attrs' => 'data-modal-open="modal-history"']) ?></div><ul class="timeline">
      <?php foreach ($revs as $r): ?><li><span class="tl-dot tl-<?= e($r['status']) ?>"></span><div><strong>v<?= (int) $r['version'] ?></strong> · <?= e($r['note']) ?><small><?= e($r['by_name'] ?? '—') ?> · <?= e(fmt_date($r['created_at'])) ?></small></div></li><?php endforeach; ?>
      <?php if (!$revs): ?><li class="muted small">No versions yet.</li><?php endif; ?>
    </ul><div class="card-f small muted">Every manual save and publish is kept. Restore any version as a draft.</div></div>
    <?php endif; ?>
    <div class="card"><div class="card-h"><h2>Appears on</h2></div><ul class="list">
      <?php foreach (['Blogs page (finedots.in/blogs)', 'Article page' . ($public !== '' ? ' (' . $public . ')' : ''), 'XML sitemap', 'Search results and social shares'] as $place): ?><li><?= icon('link') ?><span class="grow"><?= e($place) ?></span></li><?php endforeach; ?>
    </ul><div class="card-f small muted">Only published articles are public. Drafts, unpublished and deleted articles never appear on the website.</div></div>
    <?php if (!$isNew && can('blogs', 'delete')): ?>
      <div class="card card-danger"><div class="card-b"><?= btn('Delete', ['variant' => 'danger-ghost', 'icon' => 'trash', 'class' => 'btn-block', 'attrs' => post_attr(['do' => 'delete', 'type' => 'blog', 'id' => (int) $row['id']], 'delete', 'Delete this article?', 'It is removed from the website and moved to the Recycle Bin. Comments and images are kept. Restored articles stay unpublished until you publish them.', 'Move to Recycle Bin')]) ?></div></div>
    <?php endif; ?>
  </aside>
</form>
<?= history_modal('blog', $row) ?>

<div class="modal" id="modal-author" role="dialog" aria-modal="true" aria-labelledby="author-title" hidden><div class="modal-box">
  <div class="modal-head"><h2 id="author-title">New author</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid" data-author-form>
    <?= field('Author name', 'new_author_name', '', ['required' => true, 'max' => 120, 'wide' => true, 'attrs' => ' dir="auto"']) ?>
    <?= field('Designation', 'new_author_designation', '', ['max' => 150, 'wide' => true, 'placeholder' => 'e.g. Marketing Manager']) ?>
    <?= field('Short biography', 'new_author_bio', '', ['type' => 'textarea', 'rows' => 3, 'wide' => true, 'attrs' => ' dir="auto" maxlength="1500"']) ?>
    <?= media_field('Profile image', 'new_author_image', '', 'Square image, at least 200 × 200 px.', 'image/*', 'Blogs') ?>
  </div>
  <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Add author', ['variant' => 'primary', 'attrs' => 'data-author-save']) ?></div>
</div></div>

<div class="modal" id="modal-link" role="dialog" aria-modal="true" aria-labelledby="link-title" hidden><div class="modal-box modal-sm">
  <div class="modal-head"><h2 id="link-title">Hyperlink</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid">
    <?= field('Link address', 'link_url', '', ['wide' => true, 'placeholder' => 'https://… or /products/indoor-video-walls', 'attrs' => ' data-link-url']) ?>
    <?= field('Text to show', 'link_text', '', ['wide' => true, 'attrs' => ' data-link-text']) ?>
    <label class="check-row field-wide"><input type="checkbox" class="check" data-link-blank> Open in a new tab</label>
  </div>
  <div class="modal-actions"><?= btn('Remove link', ['variant' => 'danger-ghost', 'attrs' => 'data-link-remove']) ?><span class="grow"></span><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Apply', ['variant' => 'primary', 'attrs' => 'data-link-apply']) ?></div>
</div></div>

<div class="modal" id="modal-cta" role="dialog" aria-modal="true" aria-labelledby="cta-title" hidden><div class="modal-box modal-sm">
  <div class="modal-head"><h2 id="cta-title">Call-to-action button</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid">
    <?= field('Button text', 'cta_label', 'Get a Free Quote', ['wide' => true, 'max' => 60, 'attrs' => ' data-cta-label dir="auto"']) ?>
    <?= field('Button link', 'cta_href', '/contact', ['wide' => true, 'attrs' => ' data-cta-href', 'placeholder' => '/contact or https://…']) ?>
  </div>
  <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Insert button', ['variant' => 'primary', 'attrs' => 'data-cta-insert']) ?></div>
</div></div>

<div class="modal" id="modal-table" role="dialog" aria-modal="true" aria-labelledby="table-title" hidden><div class="modal-box modal-sm">
  <div class="modal-head"><h2 id="table-title">Insert table</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid">
    <?= field('Rows', 'table_rows', '3', ['type' => 'number', 'attrs' => ' min="1" max="30" data-table-rows']) ?>
    <?= field('Columns', 'table_cols', '3', ['type' => 'number', 'attrs' => ' min="1" max="8" data-table-cols']) ?>
    <label class="check-row field-wide"><input type="checkbox" class="check" checked data-table-head> First row is a heading</label>
  </div>
  <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Insert table', ['variant' => 'primary', 'attrs' => 'data-table-insert']) ?></div>
</div></div>

<div class="modal" id="modal-video" role="dialog" aria-modal="true" aria-labelledby="video-title" hidden><div class="modal-box modal-sm">
  <div class="modal-head"><h2 id="video-title">Embed YouTube video</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid"><?= field('YouTube link', 'video_url', '', ['wide' => true, 'placeholder' => 'https://www.youtube.com/watch?v=…', 'attrs' => ' data-video-url', 'help' => 'Only YouTube (and Vimeo) videos can be embedded. They load in privacy-enhanced mode.']) ?></div>
  <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Embed video', ['variant' => 'primary', 'attrs' => 'data-video-insert']) ?></div>
</div></div>
<?php
cms_footer();

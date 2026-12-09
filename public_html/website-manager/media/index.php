<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('media', 'view');
$media = media_list();
$usage = media_usage_counts();
$kinds = ['image' => 'Images', 'pdf' => 'PDF', 'video' => 'Video', 'file' => 'Other files'];
$canEdit = can('media', 'edit');
$canDelete = can('media', 'delete');
cms_header(['title' => 'Media Library', 'section' => 'media', 'crumbs' => [['Resources', null], ['Media Library', null]]]);
echo page_head('Media Library', 'Images, documents and videos used across the website. Select them directly from any editor.');
$exts = media_allowed_extensions();
?>
<?php if (can('media', 'create')): ?>
<label class="dropzone" data-upload-zone style="margin-bottom:16px">
  <?= icon('upload') ?>
  <strong>Drop files to upload, or click to browse</strong>
  <span class="small">Allowed: <?= e(strtoupper(implode(', ', $exts))) ?> · up to <?= (int) (media_max_bytes() / 1048576) ?> MB each<?= cms_setting('convert_webp', '1') === '1' ? ' · JPG and PNG are saved as WebP when that makes them smaller (same size and quality)' : '' ?></span>
  <input type="file" multiple accept="<?= e(implode(',', array_map(static fn($x) => '.' . $x, $exts))) ?>" class="sr-only">
</label>
<?php endif; ?>
<section class="card">
  <div class="toolbar">
    <label class="search-field"><?= icon('search') ?><input type="search" placeholder="Search media…" aria-label="Search media" data-filter-grid="media-grid"></label>
    <select class="select select-sm" data-grid-filter="media-grid" data-key="category" aria-label="Category"><option value="">All categories</option><?php foreach (CMS_MEDIA_CATEGORIES as $c): ?><option value="<?= e(strtolower($c)) ?>"><?= e($c) ?></option><?php endforeach; ?></select>
    <select class="select select-sm" data-grid-filter="media-grid" data-key="kind" aria-label="File type"><option value="">All file types</option><?php foreach ($kinds as $k => $l): ?><option value="<?= e($k) ?>"><?= e($l) ?></option><?php endforeach; ?></select>
    <?php if (can('media', 'create')): ?>
    <label class="small muted" for="upload-category" style="margin-left:auto">Upload to</label>
    <select class="select select-sm" id="upload-category" data-upload-category><?php foreach (CMS_MEDIA_CATEGORIES as $c): ?><option<?= $c === 'General' ? ' selected' : '' ?>><?= e($c) ?></option><?php endforeach; ?></select>
    <?php else: ?><span class="spacer"></span><?php endif; ?>
    <div class="seg" role="group" aria-label="View"><button type="button" class="is-active" data-view-set="grid" aria-label="Grid view"><?= icon('grid') ?></button><button type="button" data-view-set="list" aria-label="List view"><?= icon('list') ?></button></div>
  </div>
  <?php if (!$media): ?>
    <div class="empty"><?= icon('image') ?><strong>No files yet</strong><p class="muted">Upload images, brochures and videos here, or from any editor. Existing website images are added during the content migration.</p></div>
  <?php endif; ?>
  <div class="media-grid" id="media-grid">
    <?php foreach ($media as $m): $kind = media_kind($m['mime']); $used = $usage[$m['path']] ?? 0; $name = $m['title'] !== '' ? $m['title'] : $m['original_name']; ?>
      <article class="media-card" data-name="<?= e(mb_strtolower($name . ' ' . $m['path'])) ?>" data-category="<?= e(strtolower($m['category'])) ?>" data-kind="<?= e($kind) ?>">
        <button type="button" class="media-prev" data-modal-open="modal-media-<?= (int) $m['id'] ?>" aria-label="Open details for <?= e($name) ?>"><?= $kind === 'image' ? '<img src="' . e(media_src($m['path'])) . '" alt="" loading="lazy">' : icon($kind === 'video' ? 'video' : 'file-text') ?></button>
        <div class="media-meta">
          <strong title="<?= e($name) ?>"><?= e($name) ?></strong>
          <small><span><?= e(human_size((int) $m['size_bytes'])) ?></span><span><?= e(fmt_date($m['created_at'])) ?></span></small>
          <small><span><?= e($m['category']) ?></span><span><?= $used ? 'Used in ' . $used : 'Not used' ?></span></small>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php foreach ($media as $m):
    $kind = media_kind($m['mime']);
    $name = $m['title'] !== '' ? $m['title'] : $m['original_name'];
    $uses = media_usage($m['path']);
    $formId = 'media-form-' . (int) $m['id'];
    ?>
<div class="modal" id="modal-media-<?= (int) $m['id'] ?>" role="dialog" aria-modal="true" aria-label="Media details" hidden>
  <div class="modal-box modal-lg">
    <div class="modal-head"><h2><?= e($name) ?></h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <div class="grid grid-2">
      <div class="media-prev" style="border-radius:10px;aspect-ratio:4/3"><?= $kind === 'image' ? '<img src="' . e(media_src($m['path'])) . '" alt="">' : icon('file-text') ?></div>
      <div class="stack">
        <form method="post" action="<?= e(url('media/action')) ?>" id="<?= e($formId) ?>" class="stack">
          <?= csrf_field() ?><input type="hidden" name="do" value="details"><input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
          <?= field('Display title', 'title', $m['title'], ['attrs' => $canEdit ? '' : ' disabled', 'error_key' => '-']) ?>
          <?php if ($kind === 'image'): ?><?= field('Alternative text', 'alt_text', $m['alt_text'], ['placeholder' => 'Describe the image for screen readers and SEO', 'attrs' => $canEdit ? '' : ' disabled', 'error_key' => '-']) ?><?php endif; ?>
          <?= field('Category', 'category', $m['category'], ['type' => 'select', 'options' => CMS_MEDIA_CATEGORIES, 'attrs' => $canEdit ? '' : ' disabled', 'error_key' => '-']) ?>
        </form>
        <div class="kv"><span>File URL</span><code>/<?= e(ltrim($m['path'], '/')) ?></code></div>
        <div class="kv"><span>Type</span><strong><?= e($m['mime']) ?><?= $m['width'] ? ' · ' . (int) $m['width'] . ' × ' . (int) $m['height'] : '' ?></strong></div>
        <div class="kv"><span>Size</span><strong><?= e(human_size((int) $m['size_bytes'])) ?></strong></div>
        <div class="kv"><span>Uploaded</span><strong><?= e(fmt_date($m['created_at'])) ?><?= $m['uploaded_by_name'] ? ' by ' . e($m['uploaded_by_name']) : '' ?></strong></div>
        <div class="kv"><span>Used in</span><strong><?= $uses ? count($uses) . ' content item(s)' : 'Not used' ?></strong></div>
        <?php if ($uses): ?><ul class="list small"><?php foreach (array_slice($uses, 0, 6) as $u): ?><li><?= icon('link') ?><a href="<?= e(url(content_type($u['type'])['module'] . '/edit', ['id' => $u['id']])) ?>"><?= e($u['label'] . ': ' . $u['title']) ?></a><?= $u['status'] === 'deleted' ? ' <span class="muted">(Recycle Bin)</span>' : '' ?></li><?php endforeach; ?></ul><?php endif; ?>
        <div class="row">
          <?= btn('Copy URL', ['size' => 'sm', 'icon' => 'copy', 'attrs' => 'data-copy="' . e(media_src($m['path'])) . '"']) ?>
          <?= btn('Open', ['size' => 'sm', 'icon' => 'external', 'href' => media_src($m['path']), 'external' => true]) ?>
          <?php if ($canEdit && str_starts_with($m['path'], CMS_UPLOAD_DIR . '/')): ?>
            <form method="post" action="<?= e(url('media/action')) ?>" enctype="multipart/form-data" class="inline-form">
              <?= csrf_field() ?><input type="hidden" name="do" value="replace"><input type="hidden" name="id" value="<?= (int) $m['id'] ?>">
              <label class="btn btn-secondary btn-sm"><?= icon('refresh') ?><span>Replace</span><input type="file" name="file" class="sr-only" data-autosubmit></label>
            </form>
          <?php endif; ?>
          <?php if ($canDelete): ?>
            <?= $uses
                ? btn('Delete', ['size' => 'sm', 'variant' => 'danger-ghost', 'icon' => 'trash', 'attrs' => 'disabled title="In use. Remove it from that content first."'])
                : btn('Delete', ['size' => 'sm', 'variant' => 'danger-ghost', 'icon' => 'trash', 'attrs' => 'data-media-delete="' . (int) $m['id'] . '" data-confirm="delete" data-confirm-title="Delete this file?" data-confirm-body="The file is not used by any content. It is removed from the server and cannot be restored." data-confirm-ok="Delete file"']) ?>
          <?php endif; ?>
        </div>
        <?php if ($uses): ?><p class="small muted">This file is in use, so it cannot be deleted until it is removed from that content (including items in the Recycle Bin).</p><?php endif; ?>
      </div>
    </div>
    <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Close</button><?= $canEdit ? btn('Save details', ['variant' => 'primary', 'type' => 'submit', 'attrs' => 'form="' . e($formId) . '"']) : '' ?></div>
  </div>
</div>
<?php endforeach; ?>
<form method="post" action="<?= e(url('media/action')) ?>" id="media-delete-form" hidden><?= csrf_field() ?><input type="hidden" name="do" value="delete"><input type="hidden" name="id" value=""></form>
<?php cms_footer();

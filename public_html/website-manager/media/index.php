<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$media = demo_media();
cms_header(['title' => 'Media Library', 'section' => 'media', 'crumbs' => [['Resources', null], ['Media Library', null]]]);
echo page_head('Media Library', 'Images, documents and videos used across the website. Select them directly from any editor.');
echo demo_note('These are real files from the website folder, shown as a preview. Sizes, dates and usage counts are demo values. Uploads are saved from Phase 2.');
?>
<label class="dropzone" style="margin-bottom:16px">
  <?= icon('upload') ?>
  <strong>Drop files to upload, or click to browse</strong>
  <span class="small">Images (WebP, JPG, PNG), PDF and MP4 · up to 25 MB each · images are converted to WebP with original quality and aspect ratio kept</span>
  <input type="file" multiple accept=".webp,.jpg,.jpeg,.png,.pdf,.mp4" class="sr-only">
</label>
<section class="card">
  <div class="toolbar">
    <label class="search-field"><?= icon('search') ?><input type="search" placeholder="Search media…" aria-label="Search media" data-filter-grid="media-grid"></label>
    <select class="select select-sm" data-grid-filter="media-grid" data-key="category" aria-label="Category"><option value="">All categories</option><?php foreach (array_unique(array_column($media, 'category')) as $c): ?><option value="<?= e(strtolower($c)) ?>"><?= e($c) ?></option><?php endforeach; ?></select>
    <select class="select select-sm" data-grid-filter="media-grid" data-key="kind" aria-label="File type"><option value="">All file types</option><option value="image">Images</option><option value="pdf">PDF</option><option value="video">Video</option></select>
    <span class="spacer"></span>
    <div class="seg" role="group" aria-label="View"><button type="button" class="is-active" data-view-set="grid" aria-label="Grid view"><?= icon('grid') ?></button><button type="button" data-view-set="list" aria-label="List view"><?= icon('list') ?></button></div>
  </div>
  <div class="media-grid" id="media-grid">
    <?php foreach ($media as $m): $isImg = str_starts_with($m['mime'], 'image/'); ?>
      <article class="media-card" data-name="<?= e(strtolower($m['name'])) ?>" data-category="<?= e(strtolower($m['category'])) ?>" data-kind="<?= $isImg ? 'image' : 'pdf' ?>">
        <input type="checkbox" class="check" aria-label="Select <?= e($m['name']) ?>">
        <button type="button" class="media-prev" data-modal-open="modal-media-<?= (int) $m['id'] ?>" aria-label="Open details"><?= $isImg ? '<img src="' . e(site_url($m['path'])) . '" alt="" loading="lazy">' : icon('file-text') ?></button>
        <div class="media-meta">
          <strong title="<?= e($m['name']) ?>"><?= e($m['name']) ?></strong>
          <small><span><?= e($m['size']) ?></span><span><?= e(fmt_date($m['date'])) ?></span></small>
          <small><span><?= e($m['category']) ?></span><span><?= $m['used'] ? 'Used in ' . (int) $m['used'] : 'Not used' ?></span></small>
        </div>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php foreach ($media as $m): $isImg = str_starts_with($m['mime'], 'image/'); ?>
<div class="modal" id="modal-media-<?= (int) $m['id'] ?>" role="dialog" aria-modal="true" aria-label="Media details" hidden>
  <div class="modal-box modal-lg">
    <div class="modal-head"><h2><?= e($m['name']) ?></h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <div class="grid grid-2">
      <div class="media-prev" style="border-radius:10px;aspect-ratio:4/3"><?= $isImg ? '<img src="' . e(site_url($m['path'])) . '" alt="">' : icon('file-text') ?></div>
      <div class="stack">
        <?= field('Display title', 'title', pathinfo($m['name'], PATHINFO_FILENAME)) ?>
        <?php if ($isImg): ?><?= field('Alternative text', 'alt', $m['alt'], ['placeholder' => 'Describe the image for screen readers and SEO']) ?><?php endif; ?>
        <div class="kv"><span>File URL</span><code>/<?= e($m['path']) ?></code></div>
        <div class="kv"><span>Type</span><strong><?= e($m['mime']) ?></strong></div>
        <div class="kv"><span>Size</span><strong><?= e($m['size']) ?></strong></div>
        <div class="kv"><span>Uploaded</span><strong><?= e(fmt_date($m['date'])) ?></strong></div>
        <div class="kv"><span>Used in</span><strong><?= $m['used'] ? (int) $m['used'] . ' content item(s)' : 'Not used' ?></strong></div>
        <div class="row">
          <?= btn('Copy URL', ['size' => 'sm', 'icon' => 'copy', 'attrs' => 'data-copy="' . e(site_url($m['path'])) . '"']) ?>
          <?= btn('Open', ['size' => 'sm', 'icon' => 'external', 'href' => site_url($m['path']), 'external' => true]) ?>
          <?= btn('Replace', ['size' => 'sm', 'icon' => 'refresh', 'attrs' => demo_attr('Replace file')]) ?>
          <?= btn('Delete', ['size' => 'sm', 'variant' => 'danger-ghost', 'icon' => 'trash', 'attrs' => $m['used'] ? demo_attr('Delete blocked: file is used by ' . $m['used'] . ' item(s)') . ' title="In use. Remove it from content first."' : 'data-confirm="permanent" data-confirm-title="Delete this file?"']) ?>
        </div>
        <?php if ($m['used']): ?><p class="small muted">This file is in use, so it cannot be deleted until it is removed from that content.</p><?php endif; ?>
      </div>
    </div>
    <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Close</button><?= btn('Save details', ['variant' => 'primary', 'attrs' => demo_attr('Save media details')]) ?></div>
  </div>
</div>
<?php endforeach; ?>
<?php cms_footer();

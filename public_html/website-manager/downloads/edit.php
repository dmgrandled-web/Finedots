<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$isNew = q('new') === '1';
$id = (int) q('id', '1');
$d = null;
foreach (demo_downloads() as $row) {
    if ($row['id'] === $id) {
        $d = $row;
    }
}
if ($isNew || !$d) {
    $d = ['id' => 0, 'title' => '', 'category' => 'Brochures & Specs', 'type' => 'PDF', 'file' => '', 'external' => '', 'size' => '', 'version' => '', 'order' => 1, 'status' => 'draft'];
    $isNew = true;
}
cms_header(['title' => $isNew ? 'Upload download' : 'Edit download', 'section' => 'downloads', 'crumbs' => [['Downloads', url('downloads/index')], [$isNew ? 'New' : $d['title'], null]]]);
echo page_head($isNew ? 'Upload download' : $d['title'], 'Replacing a file updates the download button on the website automatically.');
echo demo_note('Demo form. Uploads are validated on the server in Phase 2 (allowed types, size limit, safe file names; executables and scripts are rejected).');
?>
<form class="editor editor-form" method="post" action="#" enctype="multipart/form-data" novalidate>
  <?= csrf_field() ?>
  <div class="editor-main">
    <?= section_card('Details',
        field('Download title', 'title', $d['title'], ['required' => true])
        . field('Category', 'category', $d['category'], ['type' => 'select', 'options' => ['Brochures & Specs', 'Media Assets', 'Manuals & Software'], 'required' => true])
        . field('Description', 'description', '', ['type' => 'textarea', 'rows' => 2, 'wide' => true])
        . field('File type', 'file_type', $d['type'], ['type' => 'select', 'options' => ['PDF', 'WEBP', 'JPG', 'PNG', 'ZIP', 'Link']])
        . field('Version', 'version', $d['version'], ['placeholder' => 'e.g. 2026.1'])
        . field('Display order', 'display_order', (string) $d['order'], ['type' => 'number'])
        . field('Document icon', 'icon', 'Auto (from file type)', ['type' => 'select', 'options' => ['Auto (from file type)', 'Document', 'Image', 'Software', 'Link']])
    ) ?>
    <section class="card" id="replace">
      <header class="card-h"><div><h2>File</h2><p>Upload a file or link to an external download.</p></div></header>
      <div class="card-b stack">
        <?php if ($d['file'] !== ''): ?>
          <div class="media-field"><div class="media-field-preview"><?= $d['type'] === 'WEBP' ? '<img src="' . e(site_url($d['file'])) . '" alt="">' : icon('file-text') ?></div><div class="media-field-body"><strong>Current file</strong><code>/<?= e($d['file']) ?></code><div class="media-field-actions"><?= btn('Preview', ['size' => 'sm', 'icon' => 'eye', 'href' => site_url($d['file']), 'external' => true]) ?><?= btn('Download', ['size' => 'sm', 'icon' => 'download', 'href' => site_url($d['file']), 'attrs' => 'download']) ?></div></div></div>
        <?php endif; ?>
        <label class="dropzone">
          <?= icon('upload') ?>
          <strong><?= $d['file'] !== '' ? 'Drop a new file to replace it' : 'Drop a file here or click to browse' ?></strong>
          <span class="small">PDF, WebP, JPG, PNG or ZIP · up to 25 MB</span>
          <input type="file" name="file" accept=".pdf,.webp,.jpg,.jpeg,.png,.zip" class="sr-only">
        </label>
        <?= field('External download URL', 'external_url', $d['external'], ['type' => 'url', 'placeholder' => 'https://…', 'help' => 'Use for software hosted by the manufacturer. Leave blank when a file is uploaded.']) ?>
        <?= media_field('Thumbnail', $d['type'] === 'WEBP' ? $d['file'] : '', 'Optional. Shown on media asset cards.') ?>
      </div>
    </section>
  </div>
  <?= editor_sidebar($d['status'], $isNew ? '' : '/downloads', '', 'Demo Marketing Admin', ['Downloads page · ' . $d['category'] . ' tab']) ?>
</form>
<?php cms_footer();

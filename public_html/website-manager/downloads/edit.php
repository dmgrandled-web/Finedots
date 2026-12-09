<?php
require __DIR__ . '/../includes/bootstrap.php';
[$t, $row, $d, $ro] = editor_load('download');
editor_open('download', $row, $d, $ro, []);
$file = dv($d, 'file_path');
$exts = array_values(array_intersect(media_allowed_extensions(), ['pdf', 'webp', 'jpg', 'jpeg', 'png', 'zip', 'mp4']));

echo section_card('Download details',
    field('Download title', 'title', dv($d, 'title'), ['required' => true, 'max' => 200])
    . field('Category', 'category_id', dv($d, 'category_id'), ['type' => 'select', 'options' => category_options('download'), 'keyed' => true, 'required' => true, 'help' => 'The tab it appears under on the Downloads page.'])
    . field('Description', 'description', dv($d, 'description'), ['type' => 'textarea', 'rows' => 2, 'wide' => true])
    . field('File type', 'file_type', dv($d, 'file_type', 'PDF'), ['type' => 'select', 'options' => ['PDF', 'WEBP', 'JPG', 'PNG', 'ZIP', 'MP4', 'Link'], 'help' => 'Set automatically when you upload a file.'])
    . field('Version', 'version', dv($d, 'version'), ['placeholder' => 'e.g. 2026.1', 'max' => 40])
    . field('Document icon', 'icon', dv($d, 'icon', 'auto'), ['type' => 'select', 'options' => ['auto' => 'Auto (from file type)', 'document' => 'Document', 'image' => 'Image', 'software' => 'Software', 'link' => 'Link'], 'keyed' => true])
, '', 'sec-basic');
?>
<section class="card form-section" id="sec-file">
  <header class="card-h"><div><h2>File</h2><p>Upload a file, choose one from the Media Library, or link to an external download.</p></div></header>
  <div class="card-b stack">
    <?= media_field('Current file', 'file_path', $file, 'Choose from the Media Library, or upload a new file below.', '.' . implode(',.', $exts), 'Downloads') ?>
    <?php if (can('media', 'create')): ?>
    <label class="dropzone">
      <?= icon('upload') ?>
      <strong><?= $file !== '' ? 'Choose a new file to replace it' : 'Choose a file to upload' ?></strong>
      <span class="small"><?= e(strtoupper(implode(', ', $exts))) ?> · up to <?= (int) (media_max_bytes() / 1048576) ?> MB · uploaded when you save</span>
      <input type="file" name="upload" accept="<?= e('.' . implode(',.', $exts)) ?>" class="sr-only" data-file-label>
    </label>
    <?php endif; ?>
    <?= field('External download URL', 'external_url', dv($d, 'external_url'), ['type' => 'url', 'placeholder' => 'https://…', 'help' => 'Use for software hosted by the manufacturer. Leave blank when a file is uploaded.']) ?>
    <?= field('File size label', 'file_size', dv($d, 'file_size'), ['placeholder' => 'Filled in automatically on upload', 'max' => 30]) ?>
    <?= field('Saved file name', 'download_name', dv($d, 'download_name'), ['placeholder' => 'Optional, e.g. Outdoor-Billboard-Installation.webp', 'max' => 150, 'help' => 'The name the visitor\'s browser saves the file as.']) ?>
    <?= media_field('Thumbnail', 'thumbnail', dv($d, 'thumbnail'), 'Optional. Shown on media asset cards.', 'image/*', 'Downloads') ?>
  </div>
</section>
<?php
editor_close('download', $row);

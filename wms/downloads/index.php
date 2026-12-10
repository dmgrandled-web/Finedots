<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('downloads', 'view');
cms_header(['title' => 'Downloads', 'section' => 'downloads', 'crumbs' => [['Website content', null], ['Downloads', null]]]);
echo page_head('Downloads Management', 'Files and links on the Downloads page. The card design, icons and category tabs on the website stay as they are.',
    (can('downloads', 'edit') ? btn('Manage categories', ['icon' => 'tag', 'attrs' => 'data-modal-open="modal-categories"']) : '')
    . (can('downloads', 'create') ? btn('Add download', ['variant' => 'primary', 'icon' => 'upload', 'href' => url('downloads/edit')]) : ''));
content_listing('download', [
    'Type' => static fn($r, $d) => '<span class="chip">' . e(dv($d, 'file_type', 'PDF')) . '</span>',
    'File / link' => static function ($r, $d) {
        $target = dv($d, 'file_path') !== '' ? media_src(dv($d, 'file_path')) : dv($d, 'external_url');
        return $target !== '' ? '<a class="small" href="' . e($target) . '" target="_blank" rel="noopener">' . e(basename(parse_url($target, PHP_URL_PATH) ?: $target)) . '</a>' : '<span class="muted small">No file yet</span>';
    },
    'Size' => static fn($r, $d) => e(dv($d, 'file_size')) ?: '<span class="muted">—</span>',
]);
echo category_modal('download');
cms_footer();

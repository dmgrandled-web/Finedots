<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('products', 'view');
cms_header(['title' => 'Products', 'section' => 'products', 'crumbs' => [['Website content', null], ['Products', null]]]);
echo page_head('Products Management', 'Product pages shown on the Products page, homepage Product Systems carousel, navbar dropdown, footer and related-product sections.',
    (can('products', 'edit') ? btn('Manage categories', ['icon' => 'tag', 'attrs' => 'data-modal-open="modal-categories"']) : '')
    . (can('products', 'create') ? btn('Add product', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('products/edit')]) : ''));
content_listing('product', [
    'Pixel pitch' => static fn($r, $d) => e(dv($d, 'pixel_pitch')) ?: '<span class="muted">—</span>',
]);
echo category_modal('product');
cms_footer();

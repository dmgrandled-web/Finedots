<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/listing.php';
cms_require_login();
cms_header(['title' => 'Products', 'section' => 'products', 'crumbs' => [['Website content', null], ['Products', null]]]);
echo page_head('Products Management', 'Product pages shown on the Products page, homepage Product Systems carousel, navbar dropdown, footer and related-product sections.',
    btn('Manage categories', ['icon' => 'tag', 'attrs' => 'data-modal-open="modal-categories"']) . btn('Add product', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('products/edit', ['new' => 1])]));
echo demo_note('Product names, URLs and images come from the current website. Statuses, dates and editors are demonstration values.');
content_listing('products', 'Product', demo_products(), demo_product_categories());
?>
<div class="modal" id="modal-categories" role="dialog" aria-modal="true" aria-labelledby="cat-title" hidden>
  <div class="modal-box">
    <div class="modal-head"><h2 id="cat-title">Product categories</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <?= repeater('rep-cats', 'Categories (drag to reorder)', [['category', 'Category name', 'e.g. Indoor Video Walls'], ['category_slug', 'Slug', 'indoor-video-walls']], array_map(static fn($c) => [$c, strtolower(str_replace([' ', '3d'], ['-', '3d'], $c))], demo_product_categories()), 'Add category') ?>
    <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Save categories', ['variant' => 'primary', 'attrs' => demo_attr('Save categories')]) ?></div>
  </div>
</div>
<?php cms_footer();

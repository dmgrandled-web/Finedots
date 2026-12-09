<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();

$isNew = q('new') === '1';
$id = (int) q('id', '1');
$product = null;
foreach (demo_products() as $p) {
    if ($p['id'] === $id) {
        $product = $p;
    }
}
if ($isNew || !$product) {
    $product = ['id' => 0, 'name' => '', 'category' => 'Indoor Video Walls', 'url' => '', 'thumb' => '', 'status' => 'draft', 'order' => count(demo_products()) + 1, 'updated' => '', 'by' => '—', 'pitch' => '', 'brightness' => '', 'refresh' => ''];
    $isNew = true;
}
$slug = $product['url'] !== '' ? basename($product['url']) : '';
$isIndoor = $product['id'] === 1;
$title = $isNew ? 'Add product' : 'Edit product';

cms_header(['title' => $title, 'section' => 'products', 'crumbs' => [['Products', url('products/index')], [$isNew ? 'New product' : $product['name'], null]]]);
echo page_head($isNew ? 'Add product' : $product['name'], $isNew ? 'New products are saved as drafts until you publish them.' : 'Editing ' . $product['url'],
    ($isNew ? '' : btn('View published page', ['icon' => 'external', 'href' => CMS_LIVE_SITE . $product['url'], 'external' => true]))
    . ($isNew ? '' : btn('Duplicate', ['icon' => 'copy', 'attrs' => demo_attr('Duplicate')])));
echo demo_note($isIndoor ? 'Values pre-filled from the current Indoor Video Walls page where available; the rest is demo content. Nothing is saved.' : 'Demo form. Nothing is saved in Phase 1.');

echo section_nav(['sec-basic' => 'Basic details', 'sec-hero' => 'Hero & media', 'sec-content' => 'Page content', 'sec-specs' => 'Specifications', 'sec-lists' => 'Features & applications', 'sec-cta' => 'Brochure & CTA', 'sec-seo' => 'SEO']);
?>
<form class="editor editor-form" method="post" action="#" novalidate>
  <?= csrf_field() ?>
  <div class="editor-main">
    <?= section_card('Basic details',
        field('Product name', 'name', $product['name'], ['required' => true, 'attrs' => ' data-slug-source', 'placeholder' => 'e.g. Indoor Video Walls'])
        . field('Product category', 'category', $product['category'], ['type' => 'select', 'options' => demo_product_categories(), 'required' => true])
        . field('Main heading', 'heading', $isIndoor ? 'Indoor LED Video Walls.' : $product['name'], ['required' => true, 'help' => 'Large hero title on the product page.'])
        . field('Subheading', 'subheading', $isIndoor ? 'Pioneers in the Industry' : '')
        . field('Short description', 'short_description', $isIndoor ? 'Provides sharp and vibrant images tailored for indoor spaces, ensuring your media stands out with exceptional fidelity.' : '', ['type' => 'textarea', 'rows' => 2, 'wide' => true, 'counter' => 200, 'help' => 'Used on the Products page card and the homepage carousel.'])
        . field('Display order', 'display_order', (string) $product['order'], ['type' => 'number', 'attrs' => ' min="1"'])
        . field('Product brochure', 'brochure', $isIndoor ? '/blogs/p2-5-indoor-video-wall.pdf' : '', ['placeholder' => 'Choose a PDF from Downloads or Media'])
    , 'Name, category and summary used across the website.', 'sec-basic') ?>

    <?= section_card('Hero & media',
        media_field('Hero banner', $product['thumb'] !== '' ? $product['thumb'] : '', 'Recommended 1920 × 1080 px WebP.')
        . field('Hero image alternative text', 'hero_alt', $product['name'] !== '' ? $product['name'] . ' installation by FineDots' : '', ['wide' => true])
        . gallery_field('Image gallery', $isIndoor ? ['assets/images/products-images/indoor/15.webp', 'assets/images/products-images/indoor/16.webp', 'assets/images/products-images/indoor/17.webp', 'assets/images/products-images/indoor/18.webp'] : [])
        . repeater('rep-videos', 'Product videos', [['video_url', 'Video URL', 'https://www.youtube.com/watch?v=…'], ['video_title', 'Title', 'Video title']], [], 'Add video')
    , 'Images appear in the hero, gallery and deployments sections.', 'sec-hero') ?>

    <section class="card form-section" id="sec-content">
      <header class="card-h"><div><h2>Page content</h2><p>Detailed description shown on the product page.</p></div></header>
      <div class="card-b"><?= rich_editor('detailed_description', $isIndoor ? '<h3>Visual Supremacy.</h3><p><strong>Lifelike Clarity.</strong> Provides sharp and vibrant images tailored for indoor spaces, ensuring your media stands out with exceptional fidelity.</p><ul><li>True Color Accuracy — Perfect Reproduction</li><li>Seamless Splicing — Zero Gap Displays</li></ul>' : '<p></p>') ?></div>
    </section>

    <?= section_card('Technical specifications',
        field('Pixel pitch', 'pixel_pitch', $product['pitch'], ['placeholder' => 'e.g. P2.5, P2, P1.86'])
        . field('Brightness', 'brightness', $product['brightness'], ['placeholder' => 'e.g. 800-1000 Nits'])
        . field('Refresh rate', 'refresh_rate', $product['refresh'], ['placeholder' => 'e.g. 3840 Hz'])
        . field('Viewing distance', 'viewing_distance', '', ['placeholder' => 'e.g. 2–25 m'])
        . field('Screen dimensions', 'dimensions', '', ['placeholder' => 'e.g. Custom, cabinet 500 × 500 mm'])
        . field('Resolution', 'resolution', '', ['placeholder' => 'e.g. 200 × 200 px per cabinet'])
        . field('IP rating', 'ip_rating', $isIndoor ? '' : '', ['placeholder' => 'e.g. IP30 / IP65'])
        . repeater('rep-specs', 'Additional specifications', [['spec_label', 'Label', 'e.g. Brand'], ['spec_value', 'Value', 'e.g. GRAND LED']], $isIndoor ? [['Usage Environment', 'Indoor'], ['Installation Type', 'Wall Mounted / Custom'], ['Brand', 'GRAND LED'], ['Country of Origin', 'Made in India']] : [['', '']], 'Add specification')
    , 'Shown in the “Technical Data” table.', 'sec-specs') ?>

    <?= section_card('Features, benefits & applications',
        repeater('rep-features', 'Features', [['feature_title', 'Title', 'e.g. True Color Accuracy'], ['feature_text', 'Description', 'e.g. Perfect Reproduction']], $isIndoor ? [['True Color Accuracy', 'Perfect Reproduction'], ['Seamless Splicing', 'Zero Gap Displays']] : [['', '']], 'Add feature')
        . repeater('rep-benefits', 'Benefits', [['benefit', 'Benefit', 'e.g. Low power consumption']], [['']], 'Add benefit')
        . repeater('rep-applications', 'Applications', [['application', 'Application', 'e.g. Corporate lobbies']], [['']], 'Add application')
    , '', 'sec-lists') ?>

    <?= section_card('Call to action',
        field('CTA button text', 'cta_text', 'Contact Us', ['required' => true])
        . field('CTA destination URL', 'cta_url', '/contact', ['required' => true, 'help' => 'A site path such as /contact or a full https:// link.'])
    , 'The button on the specifications panel.', 'sec-cta') ?>

    <?= seo_section($product['name'] !== '' ? $product['name'] . ' | FineDots Visual Technology' : '', $isIndoor ? 'Indoor LED video walls from FineDots with P1.56–P2.5 pixel pitch options, 3840 Hz refresh and seamless splicing.' : '', $slug, '/products/') ?>
  </div>
  <?= editor_sidebar($product['status'], $isNew ? '' : $product['url'], $product['updated'], $product['by'], ['Products page', 'Product detail page', 'Homepage Product Systems carousel', 'Navbar Products dropdown', 'Footer Products links', 'Related products sections']) ?>
</form>
<?php cms_footer();

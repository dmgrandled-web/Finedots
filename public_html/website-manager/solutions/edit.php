<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();

$isNew = q('new') === '1';
$id = (int) q('id', '1');
$sol = null;
foreach (demo_solutions() as $s) {
    if ($s['id'] === $id) {
        $sol = $s;
    }
}
if ($isNew || !$sol) {
    $sol = ['id' => 0, 'name' => '', 'category' => 'Advertising', 'url' => '', 'thumb' => '', 'status' => 'draft', 'order' => count(demo_solutions()) + 1, 'updated' => '', 'by' => '—'];
    $isNew = true;
}
$cats = array_values(array_unique(array_column(demo_solutions(), 'category')));
$slug = $sol['url'] !== '' ? basename($sol['url']) : '';
$folder = $sol['thumb'] !== '' ? dirname($sol['thumb']) : '';

cms_header(['title' => $isNew ? 'Add solution' : 'Edit solution', 'section' => 'solutions', 'crumbs' => [['Solutions', url('solutions/index')], [$isNew ? 'New solution' : $sol['name'], null]]]);
echo page_head($isNew ? 'Add solution' : $sol['name'], $isNew ? 'New solutions are saved as drafts until you publish them.' : 'Editing ' . $sol['url'],
    $isNew ? '' : btn('View published page', ['icon' => 'external', 'href' => CMS_LIVE_SITE . $sol['url'], 'external' => true]) . btn('Duplicate', ['icon' => 'copy', 'attrs' => demo_attr('Duplicate')]));
echo demo_note('Demo form. Text content is imported from the live page in Phase 3. Nothing is saved in Phase 1.');
echo section_nav(['sec-basic' => 'Basic details', 'sec-media' => 'Images', 'sec-content' => 'Page content', 'sec-lists' => 'Applications & benefits', 'sec-cases' => 'Case studies', 'sec-related' => 'Related products', 'sec-cta' => 'CTA', 'sec-seo' => 'SEO']);

$productOptions = '';
foreach (demo_products() as $p) {
    $productOptions .= '<label class="switch"><input type="checkbox" name="related[]" value="' . (int) $p['id'] . '"' . ($p['id'] <= 2 ? ' checked' : '') . '><span class="track"></span>' . e($p['name']) . '</label>';
}
?>
<form class="editor editor-form" method="post" action="#" novalidate>
  <?= csrf_field() ?>
  <div class="editor-main">
    <?= section_card('Basic details',
        field('Solution name', 'name', $sol['name'], ['required' => true, 'attrs' => ' data-slug-source'])
        . field('Category', 'category', $sol['category'], ['type' => 'select', 'options' => $cats, 'required' => true])
        . field('Page heading', 'heading', $sol['name'], ['required' => true])
        . field('Subheading', 'subheading', '')
        . field('Short description', 'short_description', '', ['type' => 'textarea', 'rows' => 2, 'wide' => true, 'counter' => 200, 'help' => 'Used on the Solutions page card.'])
        . field('Display order', 'display_order', (string) $sol['order'], ['type' => 'number', 'attrs' => ' min="1"'])
    , '', 'sec-basic') ?>

    <?= section_card('Images',
        media_field('Hero image', $sol['thumb'])
        . media_field('Background image', '')
        . gallery_field('Installation images', $folder !== '' ? [$folder . '/1.webp', $folder . '/10.webp', $folder . '/11.webp'] : [])
        . gallery_field('Gallery', [])
    , 'Use WebP where possible. Original aspect ratios are preserved.', 'sec-media') ?>

    <section class="card form-section" id="sec-content">
      <header class="card-h"><div><h2>Page content</h2><p>Detailed description.</p></div></header>
      <div class="card-b"><?= rich_editor('detailed_description', '<p></p>') ?></div>
    </section>

    <?= section_card('Applications, benefits & features',
        repeater('rep-apps', 'Industry applications', [['application', 'Application', 'e.g. Shopping mall atriums']], [['']], 'Add application')
        . repeater('rep-benefits', 'Benefits', [['benefit_title', 'Title', 'e.g. Higher footfall'], ['benefit_text', 'Description', 'Short explanation']], [['', '']], 'Add benefit')
        . repeater('rep-features', 'Features', [['feature', 'Feature', 'e.g. Remote content scheduling']], [['']], 'Add feature')
    , '', 'sec-lists') ?>

    <?= section_card('Case studies',
        repeater('rep-cases', 'Case studies', [['case_title', 'Title', 'e.g. Temple LED wall, Madurai'], ['case_location', 'Location', 'City'], ['case_url', 'Link', '/case-studies#…']], [['', '', '']], 'Add case study')
    , 'Optional links to case studies.', 'sec-cases') ?>

    <?= section_card('Related products', '<div class="field field-wide"><div class="stack" style="gap:10px">' . $productOptions . '</div><small class="help">Only published products appear on the live page.</small></div>', 'Shown in the “related products” section of this solution.', 'sec-related') ?>

    <?= section_card('Call to action',
        field('CTA text', 'cta_text', 'Get a Quote', ['required' => true])
        . field('CTA link', 'cta_url', '/contact', ['required' => true])
    , '', 'sec-cta') ?>

    <?= seo_section($sol['name'] !== '' ? $sol['name'] . ' | FineDots Visual Technology' : '', '', $slug, '/solutions/') ?>
  </div>
  <?= editor_sidebar($sol['status'], $isNew ? '' : $sol['url'], $sol['updated'], $sol['by'], ['Solutions page', 'Solution detail page', 'Navbar Solutions dropdown', 'Footer Solutions links', 'Homepage solution sections', 'XML sitemap']) ?>
</form>
<?php cms_footer();

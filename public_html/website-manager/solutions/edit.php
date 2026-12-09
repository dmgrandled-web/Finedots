<?php
require __DIR__ . '/../includes/bootstrap.php';
[$t, $row, $d, $ro] = editor_load('solution');
editor_open('solution', $row, $d, $ro, ['sec-basic' => 'Basic details', 'sec-media' => 'Images', 'sec-content' => 'Page content', 'sec-lists' => 'Applications & benefits', 'sec-cases' => 'Case studies', 'sec-related' => 'Related products', 'sec-cta' => 'CTA', 'sec-seo' => 'SEO']);

echo section_card('Basic details',
    field('Solution name', 'title', dv($d, 'title'), ['required' => true, 'max' => 200, 'attrs' => ' data-slug-source'])
    . field('Category', 'category_id', dv($d, 'category_id'), ['type' => 'select', 'options' => category_options('solution'), 'keyed' => true])
    . field('Page heading', 'heading', dv($d, 'heading'), ['required' => true, 'max' => 200])
    . field('Subheading', 'subheading', dv($d, 'subheading'), ['max' => 200])
    . field('Short description', 'short_description', dv($d, 'short_description'), ['type' => 'textarea', 'rows' => 2, 'wide' => true, 'counter' => 200, 'help' => 'Used on the Solutions page card.'])
, '', 'sec-basic');

echo section_card('Images',
    media_field('Hero image', 'hero_image', dv($d, 'hero_image'), 'Recommended 1920 × 1080 px WebP.', 'image/*', 'Solutions')
    . media_field('Background image', 'background_image', dv($d, 'background_image'), 'Optional section background.', 'image/*', 'Solutions')
    . gallery_field('Installation images', 'installation_images', (array) ($d['installation_images'] ?? []))
    . gallery_field('Gallery', 'gallery', (array) ($d['gallery'] ?? []))
, 'Use WebP where possible. Original aspect ratios are preserved.', 'sec-media');

echo '<section class="card form-section" id="sec-content"><header class="card-h"><div><h2>Page content</h2><p>Detailed description.</p></div></header><div class="card-b">'
    . rich_editor('detailed_description', dv($d, 'detailed_description')) . '</div></section>';

echo section_card('Applications, benefits & features',
    repeater('applications', 'Industry applications', [['text', 'Application', 'e.g. Shopping mall atriums']], (array) ($d['applications'] ?? []), 'Add application')
    . repeater('benefits', 'Benefits', [['title', 'Title', 'e.g. Higher footfall'], ['text', 'Description', 'Short explanation']], (array) ($d['benefits'] ?? []), 'Add benefit')
    . repeater('features', 'Features', [['text', 'Feature', 'e.g. Remote content scheduling']], (array) ($d['features'] ?? []), 'Add feature')
, '', 'sec-lists');

echo section_card('Case studies',
    repeater('case_studies', 'Case studies', [['title', 'Title', 'e.g. Temple LED wall, Madurai'], ['location', 'Location', 'City'], ['url', 'Link', '/case-studies#…']], (array) ($d['case_studies'] ?? []), 'Add case study')
, 'Optional links to case studies.', 'sec-cases');

$related = array_map('intval', (array) ($d['related_products'] ?? []));
$opts = '';
foreach (content_list('product') as $p) {
    $opts .= '<label class="switch"><input type="checkbox" name="related_products[]" value="' . (int) $p['id'] . '"' . (in_array((int) $p['id'], $related, true) ? ' checked' : '') . '><span class="track"></span>' . e($p['title']) . ($p['status'] !== 'published' ? ' <span class="muted small">(' . e($p['status']) . ')</span>' : '') . '</label>';
}
echo section_card('Related products', '<div class="field field-wide"><div class="stack" style="gap:10px">' . ($opts ?: '<p class="muted small">No products yet.</p>') . '</div><small class="help">Only published products appear on the live page.</small></div>', 'Shown in the “related products” section of this solution.', 'sec-related');

echo section_card('Call to action',
    field('CTA text', 'cta_text', dv($d, 'cta_text', 'Get a Quote'), ['required' => true, 'max' => 60])
    . field('CTA link', 'cta_url', dv($d, 'cta_url', '/contact'), ['required' => true])
, '', 'sec-cta');

echo seo_section($d, '/solutions/');
editor_close('solution', $row);

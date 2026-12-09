<?php
require __DIR__ . '/../includes/bootstrap.php';
[$t, $row, $d, $ro] = editor_load('blog');
if (!$row && !isset($d['author_name'])) {
    $d['author_name'] = cms_user()['name'];
}
editor_open('blog', $row, $d, $ro, ['sec-basic' => 'Article', 'sec-body' => 'Content', 'sec-meta' => 'Details', 'sec-seo' => 'SEO'], $row ? '' : 'Drafts stay private until you publish.');

echo section_card('Article',
    field('Blog title', 'title', dv($d, 'title'), ['required' => true, 'wide' => true, 'max' => 250, 'attrs' => ' data-slug-source'])
    . field('Short excerpt', 'excerpt', dv($d, 'excerpt'), ['type' => 'textarea', 'rows' => 2, 'wide' => true, 'counter' => 220, 'help' => 'Shown on the Blogs page card.'])
, '', 'sec-basic');

echo '<section class="card form-section" id="sec-body"><header class="card-h"><div><h2>Content <span class="req" aria-hidden="true">*</span></h2><p>Headings, lists, links, images, tables, quotes and YouTube/Vimeo videos.</p></div></header><div class="card-b">'
    . rich_editor('content', dv($d, 'content')) . '</div></section>';

echo section_card('Details',
    media_field('Featured image', 'featured_image', dv($d, 'featured_image'), 'Recommended 1200 × 630 px WebP.', 'image/*', 'Blogs')
    . field('Author name', 'author_name', dv($d, 'author_name'), ['required' => true, 'max' => 120])
    . field('Publication date', 'publish_date', dv($d, 'publish_date'), ['type' => 'date', 'help' => 'Leave empty to use the day it is first published.'])
    . media_field('Author image', 'author_image', dv($d, 'author_image'), 'Square image, at least 96 × 96 px.', 'image/*', 'Blogs')
    . field('Category', 'category_id', dv($d, 'category_id'), ['type' => 'select', 'options' => category_options('blog'), 'keyed' => true])
    . field('Tags', 'tags', dv($d, 'tags'), ['placeholder' => 'Comma separated, e.g. LED video walls, Retail', 'max' => 300])
, '', 'sec-meta');

echo seo_section($d, '/blogs/');
editor_close('blog', $row);

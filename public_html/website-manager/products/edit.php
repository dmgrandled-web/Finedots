<?php
require __DIR__ . '/../includes/bootstrap.php';
[$t, $row, $d, $ro] = editor_load('product');
editor_open('product', $row, $d, $ro, ['sec-basic' => 'Basic details', 'sec-hero' => 'Hero & media', 'sec-content' => 'Page content', 'sec-specs' => 'Specifications', 'sec-lists' => 'Features & applications', 'sec-cta' => 'Brochure & CTA', 'sec-seo' => 'SEO']);

echo section_card('Basic details',
    field('Product name', 'title', dv($d, 'title'), ['required' => true, 'max' => 200, 'attrs' => ' data-slug-source', 'placeholder' => 'e.g. Indoor Video Walls'])
    . field('Product category', 'category_id', dv($d, 'category_id'), ['type' => 'select', 'options' => category_options('product'), 'keyed' => true])
    . field('Main heading', 'heading', dv($d, 'heading'), ['required' => true, 'max' => 200, 'help' => 'Large hero title on the product page.'])
    . field('Subheading', 'subheading', dv($d, 'subheading'), ['max' => 200])
    . field('Series label', 'series', dv($d, 'series'), ['max' => 120, 'placeholder' => 'e.g. P2.5, P2, P1.8 Series', 'help' => 'Shown on the Products page card.'])
    . field('Card tagline', 'tagline', dv($d, 'tagline'), ['max' => 150, 'placeholder' => 'e.g. GRAND LED • Indoor Series', 'help' => 'Small label above the card title on the Products page.'])
    . field('Short description', 'short_description', dv($d, 'short_description'), ['type' => 'textarea', 'rows' => 2, 'wide' => true, 'counter' => 200, 'help' => 'Used on the Products page card and the homepage carousel.'])
, 'Name, category and summary used across the website.', 'sec-basic');

echo section_card('Hero & media',
    media_field('Hero banner', 'hero_image', dv($d, 'hero_image'), 'Recommended 1920 × 1080 px WebP.', 'image/*', 'Products')
    . field('Hero image alternative text', 'hero_alt', dv($d, 'hero_alt'), ['wide' => true, 'max' => 250, 'placeholder' => 'Describe the image for screen readers and search engines'])
    . gallery_field('Image gallery', 'gallery', (array) ($d['gallery'] ?? []))
    . repeater('videos', 'Product videos', [['url', 'Video URL', 'https://www.youtube.com/watch?v=…'], ['title', 'Title', 'Video title']], (array) ($d['videos'] ?? []), 'Add video')
, 'Images appear in the hero, gallery and deployments sections.', 'sec-hero');

echo '<section class="card form-section" id="sec-content"><header class="card-h"><div><h2>Page content</h2><p>Detailed description shown on the product page.</p></div></header><div class="card-b">'
    . rich_editor('detailed_description', dv($d, 'detailed_description')) . '</div></section>';

echo section_card('Technical specifications',
    field('Pixel pitch', 'pixel_pitch', dv($d, 'pixel_pitch'), ['placeholder' => 'e.g. P2.5, P2, P1.86'])
    . field('Brightness', 'brightness', dv($d, 'brightness'), ['placeholder' => 'e.g. 800-1000 Nits'])
    . field('Refresh rate', 'refresh_rate', dv($d, 'refresh_rate'), ['placeholder' => 'e.g. 3840 Hz'])
    . field('Viewing distance', 'viewing_distance', dv($d, 'viewing_distance'), ['placeholder' => 'e.g. 2–25 m'])
    . field('Screen dimensions', 'dimensions', dv($d, 'dimensions'), ['placeholder' => 'e.g. Custom, cabinet 500 × 500 mm'])
    . field('Resolution', 'resolution', dv($d, 'resolution'), ['placeholder' => 'e.g. 200 × 200 px per cabinet'])
    . field('IP rating', 'ip_rating', dv($d, 'ip_rating'), ['placeholder' => 'e.g. IP30 / IP65'])
    . repeater('specs', 'Additional specifications', [['label', 'Label', 'e.g. Brand'], ['value', 'Value', 'e.g. GRAND LED']], (array) ($d['specs'] ?? []), 'Add specification')
, 'Shown in the “Technical Data” table.', 'sec-specs');

echo section_card('Features, benefits & applications',
    repeater('features', 'Features', [['title', 'Title', 'e.g. True Color Accuracy'], ['text', 'Description', 'e.g. Perfect Reproduction']], (array) ($d['features'] ?? []), 'Add feature')
    . repeater('benefits', 'Benefits', [['text', 'Benefit', 'e.g. Low power consumption']], (array) ($d['benefits'] ?? []), 'Add benefit')
    . repeater('applications', 'Applications', [['text', 'Application', 'e.g. Corporate lobbies']], (array) ($d['applications'] ?? []), 'Add application')
, 'The first four features are the bullet points on the Products page card.', 'sec-lists');

echo section_card('Brochure & call to action',
    media_field('Product brochure', 'brochure', dv($d, 'brochure'), 'A PDF from the Media Library, or upload one.', '.pdf', 'Brochures')
    . field('CTA button text', 'cta_text', dv($d, 'cta_text', 'Contact Us'), ['required' => true, 'max' => 60])
    . field('CTA destination URL', 'cta_url', dv($d, 'cta_url', '/contact'), ['required' => true, 'help' => 'A site path such as /contact or a full https:// link.'])
, 'The button on the specifications panel.', 'sec-cta');

echo seo_section($d, '/products/');
editor_close('product', $row);

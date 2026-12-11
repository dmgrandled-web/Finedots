<?php
/**
 * DEVELOPMENT ONLY: fill an empty local CMS database with sample content and one
 * user per role, so every screen can be tried. Never run against production.
 *
 *   FD_CMS_ENV=development FD_SEED_PASSWORD='a-long-local-password' \
 *   FD_DB_HOST=127.0.0.1 FD_DB_NAME=fd_cms_dev FD_DB_USER=... FD_DB_PASS=... \
 *   php tools/cms-dev-seed.php
 *
 * Titles, paths and testimonial wording mirror the current website so screens look
 * familiar; statuses and dates are sample values. The real import is Phase 3.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (getenv('FD_CMS_ENV') !== 'development') {
    fwrite(STDERR, "Refusing to run: set FD_CMS_ENV=development (local databases only).\n");
    exit(1);
}
$seedPw = (string) getenv('FD_SEED_PASSWORD');
if (strlen($seedPw) < 12) {
    fwrite(STDERR, "Set FD_SEED_PASSWORD (at least 12 characters) for the sample users.\n");
    exit(1);
}
// Find the WMS: wms/ (local project), public_html/wms/ (Hostinger, tools/ in domains/finedots.in/)
// or public_html/ (a WMS with its own site folder).
foreach (['/wms', '/public_html/wms', '/public_html'] as $wmsDir) {
    if (is_file(dirname(__DIR__) . $wmsDir . '/includes/bootstrap.php')) {
        require dirname(__DIR__) . $wmsDir . '/includes/bootstrap.php';
        break;
    }
}
if (!defined('CMS_BOOTSTRAPPED')) {
    fwrite(STDERR, "WMS not found next to tools/ (looked for wms/, public_html/wms/, public_html/).\n");
    exit(1);
}
if (!cms_schema_ready()) {
    fwrite(STDERR, "Run the migration on the development database first.\n");
    exit(1);
}
$dbName = (string) db_val('SELECT DATABASE()');
if (stripos($dbName, 'u809267209') !== false) {
    fwrite(STDERR, "Refusing to seed what looks like the production database ({$dbName}).\n");
    exit(1);
}

$users = [
    [1, 'Dev Super Admin', 'super@dev.local', 'super'],
    [2, 'Dev Marketing Admin', 'marketing@dev.local', 'marketing'],
    [3, 'Dev Content Editor', 'editor@dev.local', 'editor'],
    [4, 'Dev Viewer', 'viewer@dev.local', 'viewer'],
];
foreach ($users as [$role, $name, $email, $username]) {
    db_exec("INSERT IGNORE INTO cms_users (name, email, username, password_hash, role_id, status, password_changed_at) VALUES (?, ?, ?, ?, ?, 'active', NOW())",
        [$name, $email, $username, cms_hash_password($seedPw), $role]);
}
if ((int) db_val('SELECT COUNT(*) FROM cms_products') > 0) {
    fwrite(STDOUT, "Users created. Content already exists (for example imported), so no sample content was added.\n");
    exit(0);
}

$cat = static fn(string $table, string $slug) => db_val("SELECT id FROM {$table} WHERE slug = ?", [$slug]) ?: null;
$make = static function (string $type, array $data, string $status) {
    $data['slug'] = $data['slug'] ?? slugify($data['title']);
    $id = content_create($type, $data, 'Sample content');
    if ($status === 'published' || $status === 'hidden') {
        $errs = content_publish($type, $id);
        if ($errs) {
            fwrite(STDERR, "Could not publish {$type} {$data['title']}: " . implode('; ', $errs) . "\n");
        }
    }
    if ($status === 'hidden') {
        content_set_hidden($type, $id);
    }
    return $id;
};

$products = [
    ['Indoor Video Walls', 'indoor-video-walls', 'assets/images/products-images/indoor/hero1.webp', 'P2.5, P2, P1.86, P1.56', 'published'],
    ['Outdoor Video Walls', 'outdoor-video-walls', 'assets/images/solutions-images/outdoor-door-advertising/1.webp', 'P3, P4, P5, P6', 'published'],
    ['Creative Displays', 'creative-displays', 'assets/images/products-images/creative-displays/hero1.webp', 'P1.8, P2, P2.5, P3', 'draft'],
    ['Vehicle Advertising Displays', 'vehicle-advertising-displays', 'assets/images/products-images/vehicles/hero1.webp', 'P3, P4, P5, P6', 'published'],
    ['3D Video Walls', '3d-video-walls', 'assets/images/products-images/3d-walls/hero1.webp', '', 'published'],
    ['Industrial Displays', 'industrial-displays', 'assets/images/products-images/industrial-displays/16.webp', '', 'hidden'],
];
foreach ($products as [$title, $slug, $img, $pitch, $status]) {
    $make('product', [
        'title' => $title, 'slug' => $slug, 'category_id' => (int) $cat('cms_product_categories', $slug) ?: null,
        'heading' => $title . '.', 'subheading' => 'Pioneers in the Industry', 'short_description' => 'Sample summary for ' . $title . '.',
        'detailed_description' => '<p>Sample description for ' . e($title) . '.</p>', 'hero_image' => $img, 'hero_alt' => $title . ' installation by FineDots',
        'gallery' => [], 'videos' => [], 'pixel_pitch' => $pitch, 'specs' => [['label' => 'Brand', 'value' => 'GRAND LED']],
        'features' => [], 'benefits' => [], 'applications' => [], 'cta_text' => 'Contact Us', 'cta_url' => '/contact',
        'seo_title' => $title . ' | FineDots Visual Technology', 'meta_description' => '',
    ], $status);
}

$solutions = [
    ['Advertising', 'advertising-solutions', 'assets/images/solutions-images/cloud-advertising/28.webp', 'published'],
    ['Bus Solutions', 'bus-solutions', 'assets/images/solutions-images/bus-route/16.webp', 'published'],
    ['Educational Institutions', 'educational-institution', 'assets/images/solutions-images/indoor-colleges/hero1.webp', 'published'],
    ['Hospitals Video Walls', 'hospitals-video-walls', 'assets/images/solutions-images/outdoor-hospital/1.webp', 'draft'],
    ['Retail', 'retail-solutions', 'assets/images/solutions-images/indoor-malls/12.webp', 'published'],
    ['Worship', 'worship-solutions', 'assets/images/solutions-images/church/33.webp', 'published'],
];
foreach ($solutions as [$title, $slug, $img, $status]) {
    $make('solution', [
        'title' => $title, 'slug' => $slug, 'heading' => $title, 'short_description' => 'Sample summary for ' . $title . '.',
        'hero_image' => $img, 'installation_images' => [], 'gallery' => [], 'applications' => [], 'benefits' => [], 'features' => [],
        'case_studies' => [], 'related_products' => [1, 2], 'cta_text' => 'Get a Quote', 'cta_url' => '/contact',
    ], $status);
}

foreach ([
    ['Transforming Spaces with LED Video Walls: The Future of Visual Communication', 'transforming-spaces-with-led-video-walls-the-future-of-visual-communication', 'blogs/1.webp', 'published'],
    ['How LED Video Walls Are Revolutionizing Retail, Worship & Advertising Spaces', 'how-led-video-walls-are-revolutionizing-retail-worship-advertising-spaces', 'assets/images/solutions-images/church/33.webp', 'published'],
    ['Choosing the Right Pixel Pitch for Your Venue (sample draft)', 'choosing-the-right-pixel-pitch', 'assets/images/products-images/indoor/15.webp', 'draft'],
] as [$title, $slug, $img, $status]) {
    $make('blog', ['title' => $title, 'slug' => $slug, 'excerpt' => 'Sample excerpt.', 'content' => '<p>Sample article body. The real article is imported in Phase 3.</p>',
        'featured_image' => $img, 'author_name' => 'FineDots Team', 'tags' => 'LED video walls', 'publish_date' => ''], $status);
}

foreach ([
    ['FineDots Product Brochure', 'brochures-specs', 'PDF', 'blogs/p2-5-indoor-video-wall.pdf', '', 'published'],
    ['Controller software (manufacturer site)', 'manuals-software', 'Link', '', 'https://www.novastar.tech/', 'published'],
] as [$title, $catSlug, $ft, $file, $ext, $status]) {
    $make('download', ['title' => $title, 'category_id' => (int) $cat('cms_download_categories', $catSlug), 'file_type' => $ft, 'icon' => 'auto', 'file_path' => $file, 'external_url' => $ext], $status);
}

foreach ([
    ['Sample Customer A', 'Local Guide', 5, 'Sample testimonial text for development. Replace with genuine reviews during migration.', 'published'],
    ['Sample Customer B', '', 4, 'Another sample testimonial for development only.', 'draft'],
] as [$name, $sub, $rating, $text, $status]) {
    $make('review', ['title' => $name, 'subtitle' => $sub, 'rating' => $rating, 'text' => $text, 'genuine' => true], $status);
}

fwrite(STDOUT, "Seeded sample content and users super@dev.local, marketing@dev.local, editor@dev.local, viewer@dev.local (password from FD_SEED_PASSWORD).\n");

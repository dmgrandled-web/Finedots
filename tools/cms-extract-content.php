<?php
/**
 * Reads the current website pages (read-only) and writes the Phase 3 import bundle:
 *
 *   migrations/cms/content/website-content.json   what the importer loads into the cms_* tables
 *   docs/cms/CONTENT-MAPPING.md                    where every value came from, and what stays in templates
 *
 * Run from the repository root:  php tools/cms-extract-content.php
 * It never changes a website file and needs no database. The importer never overwrites content
 * that is already in the CMS.
 *
 * Since Phase 4 the written pages print CMS values, so the JSON in the repository (taken from the
 * pages before Phase 4) is the import source and the CMS is where content is edited.
 *   php tools/cms-extract-content.php --doc-only   rebuilds CONTENT-MAPPING.md from that JSON
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
error_reporting(E_ALL);
$root = dirname(__DIR__);
$site = $root . '/public_html';
if (in_array('--doc-only', $argv, true)) {
    require __DIR__ . '/cms-mapping-doc.php';
    $bundle = json_decode((string) file_get_contents($root . '/migrations/cms/content/website-content.json'), true);
    file_put_contents($root . '/docs/cms/CONTENT-MAPPING.md', cms_mapping_doc($bundle));
    fwrite(STDOUT, "Rebuilt docs/cms/CONTENT-MAPPING.md from the committed content file.\n");
    exit(0);
}
if (is_file($site . '/includes/cms.php')) {
    fwrite(STDERR, "The pages already print CMS content (Phase 4), so extracting them again would read template code.\n"
        . "The committed migrations/cms/content/website-content.json is the import source. Use --doc-only to rebuild the mapping document.\n");
    exit(1);
}
libxml_use_internal_errors(true);

/* ------------------------------------------------------------- helpers -- */

function load_dom(string $file): array
{
    $html = (string) file_get_contents($file);
    $html = preg_replace('/<\?php.*?\?>/s', '', $html);
    $doc = new DOMDocument();
    $doc->loadHTML('<?xml encoding="utf-8"?>' . $html, LIBXML_NONET | LIBXML_NOWARNING | LIBXML_NOERROR);
    return [$doc, new DOMXPath($doc)];
}

function txt(?DOMNode $n): string
{
    if (!$n) {
        return '';
    }
    $copy = $n->cloneNode(true);
    if ($copy instanceof DOMElement) {
        foreach (iterator_to_array($copy->getElementsByTagName('br')) as $br) {
            $br->parentNode->replaceChild($copy->ownerDocument->createTextNode(' '), $br);
        }
    }
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode($copy->textContent, ENT_QUOTES | ENT_HTML5, 'UTF-8')));
}

function first(DOMXPath $x, string $q, ?DOMNode $ctx = null): ?DOMNode
{
    $r = $ctx ? $x->query($q, $ctx) : $x->query($q);
    return $r && $r->length ? $r->item(0) : null;
}

function cls(string $c): string
{
    return "contains(concat(' ', normalize-space(@class), ' '), ' {$c} ')";
}

/** Site-relative path for a local file reference, or '' for external/data URLs. */
function site_path(string $src): string
{
    $src = trim(html_entity_decode($src, ENT_QUOTES, 'UTF-8'));
    if ($src === '' || preg_match('#^(https?:|data:|//|mailto:|tel:|\#)#i', $src)) {
        return '';
    }
    $src = str_replace('\\', '/', $src);
    $src = preg_replace('#[?\#].*$#', '', $src);
    while (preg_match('#^(\./|\.\./|/)#', $src)) {
        $src = preg_replace('#^(\./|\.\./|/)#', '', $src);
    }
    return rawurldecode($src);
}

function file_ok(string $path): bool
{
    global $site;
    return $path !== '' && is_file($site . '/' . $path);
}

function page_title(DOMXPath $x): string
{
    return txt(first($x, '//title'));
}

function meta(DOMXPath $x, string $name): string
{
    $n = first($x, "//meta[@name='{$name}' or @property='{$name}']/@content");
    return $n ? trim(preg_replace('/\s+/u', ' ', $n->nodeValue)) : '';
}

/** Content images inside <main>, excluding the hero, tracking pixels and the CTA band. */
function content_images(DOMXPath $x, array $exclude = []): array
{
    $out = [];
    foreach ($x->query("//main//img[not(ancestor::*[@id='cta-section'])]") as $img) {
        $p = site_path($img->getAttribute('src'));
        if ($p === '' || in_array($p, $exclude, true) || isset($out[$p]) || str_contains($p, 'Logos/')) {
            continue;
        }
        $out[$p] = ['path' => $p, 'alt' => trim($img->getAttribute('alt')), 'exists' => file_ok($p)];
    }
    return array_values($out);
}

function shorten(string $s, int $max): string
{
    if (mb_strlen($s) <= $max) {
        return $s;
    }
    $cut = mb_substr($s, 0, $max);
    return rtrim(mb_substr($cut, 0, (int) mb_strrpos($cut, ' ')), " ,.;:—-") . '…';
}

function slug_of(string $s): string
{
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($s)), '-');
}

$warnings = [];
$media = [];
$addMedia = static function (string $path, string $category, string $alt = '') use (&$media, &$warnings): void {
    if ($path === '') {
        return;
    }
    if (!file_ok($path)) {
        $warnings[] = "Referenced file is missing in the repository: {$path}";
        return;
    }
    $media[$path] ??= ['path' => $path, 'category' => $category, 'alt' => $alt];
};

/* --------------------------------------------------------- Products -- */

[$pd, $px] = load_dom($site . '/products.php');
$productCards = [];
$order = 0;
foreach ($px->query("//section[" . cls('product-section') . "]") as $sec) {
    $a = first($px, ".//a[contains(@href, 'products/')]", $sec);
    if (!$a) {
        continue;
    }
    $slug = basename(site_path($a->getAttribute('href')), '.php');
    $bullets = [];
    foreach ($px->query(".//li//span", $sec) as $li) {
        $bullets[] = txt($li);
    }
    $productCards[$slug] = [
        'order' => ++$order,
        'name' => txt(first($px, './/h2', $sec)),
        'series' => txt(first($px, './/h3', $sec)),
        'summary' => txt(first($px, ".//div[" . cls('product-text') . "]/p[last()]", $sec)),
        'bullets' => $bullets,
    ];
}

$brochures = [
    'indoor-video-walls' => 'blogs/p2-5-indoor-video-wall.pdf',
    'outdoor-video-walls' => 'blogs/outdoor-video-wall.pdf',
    'vehicle-advertising-displays' => 'blogs/advertising-vehicle-led-screen.pdf',
];
$specFields = [
    'pixel_pitch' => '/pixel pitch/i', 'brightness' => '/brightness/i', 'refresh_rate' => '/refresh/i',
    'viewing_distance' => '/viewing distance/i', 'dimensions' => '/dimension|screen size|cabinet size/i',
    'resolution' => '/resolution/i', 'ip_rating' => '/^ip\b|ip rating|protection/i',
];

/** Readable summary of the page's own sections, used as the editable "detailed description". */
function section_summary(DOMXPath $x, array $skipIds): string
{
    $html = '';
    foreach ($x->query('//main//section') as $sec) {
        $id = $sec->getAttribute('id');
        if (in_array($id, $skipIds, true)) {
            continue;
        }
        $h3 = first($x, './/h3', $sec);
        $pairs = [];
        foreach ($x->query('.//h4', $sec) as $h4) {
            $p = first($x, 'following-sibling::p[1]', $h4);
            $pairs[] = [txt($h4), txt($p)];
        }
        $paras = [];
        foreach ($x->query('.//p[not(ancestor::*[h4])]', $sec) as $p) {
            $t = txt($p);
            if (mb_strlen($t) > 60) {
                $paras[] = $t;
            }
        }
        if (!$h3 || (!$pairs && !$paras)) {
            continue;
        }
        $html .= '<h3>' . htmlspecialchars(txt($h3)) . '</h3>';
        foreach (array_slice($paras, 0, 2) as $t) {
            $html .= '<p>' . htmlspecialchars($t) . '</p>';
        }
        if ($pairs) {
            $html .= '<ul>';
            foreach ($pairs as [$h, $t]) {
                $html .= '<li><strong>' . htmlspecialchars($h) . '</strong>' . ($t !== '' ? ' — ' . htmlspecialchars($t) : '') . '</li>';
            }
            $html .= '</ul>';
        }
    }
    return $html;
}

$products = [];
foreach (glob($site . '/products/*.php') as $file) {
    $slug = basename($file, '.php');
    [$d, $x] = load_dom($file);
    $card = $productCards[$slug] ?? null;
    if (!$card) {
        $warnings[] = "products/{$slug}.php is not linked from products.php; imported at the end of the list.";
    }
    $title = trim(explode('|', page_title($x))[0]);
    $heroImg = first($x, "//*[@id='hero-section']//img");
    $hero = $heroImg ? site_path($heroImg->getAttribute('src')) : '';
    $badge = first($x, "//*[@id='hero-section']//span[" . cls('uppercase') . "]");
    $tag = first($x, "//*[@id='hero-section']//p");

    $data = array_fill_keys(array_keys($specFields), '');
    $specs = [];
    foreach ($x->query("//*[@id='specs']//div[" . cls('justify-between') . "][span]") as $row) {
        $spans = $x->query('./span', $row);
        if ($spans->length < 2) {
            continue;
        }
        [$label, $value] = [txt($spans->item(0)), txt($spans->item(1))];
        $matched = false;
        foreach ($specFields as $field => $re) {
            if ($data[$field] === '' && preg_match($re, $label)) {
                $data[$field] = $value;
                $matched = true;
                break;
            }
        }
        if (!$matched) {
            $specs[] = ['label' => $label, 'value' => $value];
        }
    }
    $features = [];
    foreach ($card['bullets'] ?? [] as $b) {
        $features[] = ['title' => $b, 'text' => ''];
    }
    foreach ($x->query("//*[@id='visual-highlights' or @id='highlights-section']//h4") as $h4) {
        $features[] = ['title' => rtrim(txt($h4), '.'), 'text' => txt(first($x, 'following-sibling::p[1]', $h4))];
    }
    $applications = [];
    foreach ($x->query("//*[@id='applications-wrapper']//h4") as $h4) {
        $applications[] = rtrim(txt($h4), '.');
    }
    $cta = first($x, "//*[@id='specs']//a[contains(@href, 'contact')]");
    $images = content_images($x, [$hero]);
    $addMedia($hero, 'Products', $heroImg ? $heroImg->getAttribute('alt') : '');
    foreach ($images as $im) {
        $addMedia($im['path'], 'Products', $im['alt']);
    }
    $brochure = $brochures[$slug] ?? '';
    $addMedia($brochure, 'Brochures');
    $products[] = [
        'import_key' => 'site:products/' . $slug,
        'source' => 'public_html/products/' . $slug . '.php',
        'order' => $card['order'] ?? 99,
        'status' => 'published',
        'category_slug' => $slug,
        'data' => [
            'title' => $title,
            'slug' => $slug,
            'heading' => txt(first($x, "//*[@id='hero-section']//h1")),
            'subheading' => txt($badge),
            'short_description' => $card['summary'] ?? '',
            'detailed_description' => section_summary($x, ['hero-section', 'specs', 'applications-wrapper', 'cta-section']),
            'brochure' => $brochure,
            'hero_image' => $hero,
            'hero_alt' => $heroImg ? trim($heroImg->getAttribute('alt')) : '',
            'gallery' => array_column(array_filter($images, static fn($i) => $i['exists']), 'path'),
            'videos' => [],
            'specs' => $specs,
            'features' => $features,
            'benefits' => [],
            'applications' => $applications,
            'cta_text' => $cta ? txt($cta) : 'Contact Us',
            'cta_url' => '/contact',
            'seo_title' => page_title($x),
            'meta_description' => meta($x, 'description'),
            'canonical' => '',
            'og_title' => meta($x, 'og:title'),
            'og_description' => meta($x, 'og:description'),
            'og_image' => site_path(meta($x, 'og:image')),
        ] + $data + ['series' => $card['series'] ?? '', 'tagline' => txt($tag)],
    ];
}
usort($products, static fn($a, $b) => $a['order'] <=> $b['order']);

/* -------------------------------------------------------- Solutions -- */

[$sd, $sx] = load_dom($site . '/solutions.php');
$filters = [];
foreach ($sx->query("//button[@data-filter and @data-filter!='all']") as $b) {
    $filters[strtolower($b->getAttribute('data-filter'))] = txt($b);
}
$solutionCards = [];
$order = 0;
foreach ($sx->query("//a[" . cls('solution-card') . "]") as $a) {
    $p = site_path($a->getAttribute('href'));
    $slug = basename($p, '.php');
    $cat = strtolower($a->getAttribute('data-category'));
    $solutionCards[$slug][] = [
        'order' => ++$order,
        'category' => $cat,
        'title' => txt(first($sx, './/h3', $a)),
        'text' => txt(first($sx, './/h3/following-sibling::p[1]', $a)),
        'anchor' => (string) parse_url($a->getAttribute('href'), PHP_URL_FRAGMENT),
    ];
}
// A card category that is not one of the page's filter buttons is mapped explicitly.
$categoryFix = ['highways' => 'transit'];
// A page linked from cards in more than one filter keeps the category that names it best.
// hospitals-video-walls has a Resort card under Advertising and an Outdoor card under Healthcare.
$pageCategory = ['hospitals-video-walls' => 'healthcare'];

$solutions = [];
foreach (glob($site . '/solutions/*.php') as $file) {
    $slug = basename($file, '.php');
    [$d, $x] = load_dom($file);
    $cards = $solutionCards[$slug] ?? [];
    if (!$cards) {
        $warnings[] = "solutions/{$slug}.php is not linked from solutions.php; imported without a category.";
    }
    $cat = $cards[0]['category'] ?? '';
    $cat = $pageCategory[$slug] ?? ($categoryFix[$cat] ?? $cat);
    if (count(array_unique(array_column($cards, 'category'))) > 1 && !isset($pageCategory[$slug])) {
        $warnings[] = "solutions/{$slug}.php is linked from cards in several filters; imported under '{$cat}'.";
    }
    if ($cards && mb_strlen(trim($cards[0]['text'], ' .')) < 25) {
        $warnings[] = "solutions/{$slug}.php card description on solutions.php looks like a placeholder: \"{$cards[0]['text']}\".";
    }
    if ($cat !== '' && !isset($filters[$cat])) {
        $warnings[] = "solutions/{$slug}.php card category '{$cat}' is not a filter on solutions.php.";
    }
    $title = trim(explode('|', page_title($x))[0]);
    $heroImg = first($x, "//*[@id='hero-section']//img");
    $hero = $heroImg ? site_path($heroImg->getAttribute('src')) : '';
    $installation = [];
    foreach ($x->query("//main//section[.//h2[contains(translate(., 'DEPLOYMENTS', 'deployments'), 'deployment')] or .//h3[contains(., 'Installations')] or @id='workspace']//img") as $img) {
        $pth = site_path($img->getAttribute('src'));
        if (file_ok($pth) && !in_array($pth, $installation, true)) {
            $installation[] = $pth;
        }
    }
    $images = content_images($x, [$hero]);
    $gallery = array_values(array_diff(array_column(array_filter($images, static fn($i) => $i['exists']), 'path'), $installation));
    $benefits = $features = [];
    foreach ($x->query('//main//h4') as $h4) {
        $p = first($x, 'following-sibling::p[1]', $h4);
        $h = rtrim(txt($h4), '.');
        if ($h === '') {
            continue;
        }
        if ($p && txt($p) !== '') {
            $benefits[] = ['title' => $h, 'text' => txt($p)];
        } else {
            $features[] = $h;
        }
    }
    $applications = [];
    foreach ($cards as $c) {
        $applications[] = $c['title'];
    }
    $addMedia($hero, 'Solutions', $heroImg ? $heroImg->getAttribute('alt') : '');
    foreach ($images as $im) {
        $addMedia($im['path'], 'Solutions', $im['alt']);
    }
    $solutions[] = [
        'import_key' => 'site:solutions/' . $slug,
        'source' => 'public_html/solutions/' . $slug . '.php',
        'order' => $cards[0]['order'] ?? 99,
        'status' => 'published',
        'category_slug' => $cat,
        'data' => [
            'title' => $title,
            'slug' => $slug,
            'heading' => txt(first($x, "//*[@id='hero-section']//h1")),
            'subheading' => '',
            'short_description' => $cards[0]['text'] ?? '',
            'detailed_description' => section_summary($x, ['hero-section', 'cta-section', 'workspace']),
            'hero_image' => $hero,
            'background_image' => '',
            'installation_images' => $installation,
            'gallery' => $gallery,
            'applications' => array_values(array_unique($applications)),
            'benefits' => $benefits,
            'features' => array_values(array_unique($features)),
            'case_studies' => [],
            'related_products' => [],
            'cta_text' => 'Contact Us',
            'cta_url' => '/contact',
            'seo_title' => page_title($x),
            'meta_description' => meta($x, 'description'),
            'canonical' => '', 'og_title' => '', 'og_description' => '', 'og_image' => '',
        ],
        'cards' => $cards,
    ];
}
usort($solutions, static fn($a, $b) => $a['order'] <=> $b['order']);

/* ------------------------------------------------------------ Blogs -- */

$blogs = [];
$order = 0;
foreach (glob($site . '/blogs/*.php') as $file) {
    $slug = basename($file, '.php');
    if ($slug === 'post') {
        continue; // Zoho Sites posts: read from the live feed, never imported
    }
    [$d, $x] = load_dom($file);
    $banner = first($x, "//main//section[1]//img");
    $content = first($x, "//div[" . cls('editorial-content') . "]");
    $html = '';
    if ($content) {
        // Drop the share bar and join the decorative drop-cap letter back onto its word.
        foreach ($x->query(".//div[contains(., 'Share this post')][" . cls('border-t') . "]", $content) as $n) {
            $n->parentNode->removeChild($n);
        }
        foreach ($x->query(".//span[" . cls('float-left') . "]", $content) as $cap) {
            $next = $cap->nextSibling;
            $letter = txt($cap);
            if ($next && $next->nodeType === XML_TEXT_NODE) {
                $next->nodeValue = $letter . ltrim($next->nodeValue);
                $cap->parentNode->removeChild($cap);
            }
        }
        foreach ($content->childNodes as $c) {
            $html .= $d->saveHTML($c);
        }
        $html = preg_replace('#(src=")(\.\./)+#', '$1/', $html);
        $html = preg_replace('/\s+(class|style)="[^"]*"/', '', $html);
        $html = preg_replace('/\s+/u', ' ', $html);
    }
    $firstP = $content ? txt(first($x, './/p', $content)) : '';
    $dateNode = first($x, "//i[contains(@class, 'ph-calendar-blank')]/parent::*");
    $date = $dateNode ? date('Y-m-d', strtotime(txt($dateNode)) ?: time()) : '';
    $desc = meta($x, 'description');
    $author = preg_match('/\bby (.+?)\.?$/i', $desc, $m) ? trim($m[1]) : '';
    $img = $banner ? site_path($banner->getAttribute('src')) : '';
    $addMedia($img, 'Blogs', $banner ? $banner->getAttribute('alt') : '');
    foreach ($x->query("//div[" . cls('editorial-content') . "]//img") as $im) {
        $addMedia(site_path($im->getAttribute('src')), 'Blogs', $im->getAttribute('alt'));
    }
    $blogs[] = [
        'import_key' => 'site:blogs/' . $slug,
        'source' => 'public_html/blogs/' . $slug . '.php',
        'order' => ++$order,
        'status' => 'published',
        'category_slug' => '',
        'data' => [
            'title' => txt(first($x, '//main//h1')),
            'slug' => $slug,
            'excerpt' => shorten($firstP, 220),
            'content' => $html,
            'featured_image' => $img,
            'author_name' => $author,
            'author_image' => '',
            'tags' => '',
            'publish_date' => $date,
            'seo_title' => page_title($x),
            'meta_description' => $desc,
            'canonical' => '', 'og_title' => '', 'og_description' => '', 'og_image' => '',
        ],
    ];
}

/* -------------------------------------------------------- Downloads -- */

[$dd, $dx] = load_dom($site . '/downloads.php');
$downloads = [];
$order = 0;
$tabs = ['tab-brochures' => 'brochures-specs', 'tab-media' => 'media-assets', 'tab-manuals' => 'manuals-software'];
foreach ($tabs as $tabId => $catSlug) {
    foreach ($dx->query("//*[@id='{$tabId}']//a[@href]") as $a) {
        $href = $a->getAttribute('href');
        $local = site_path($href);
        $title = txt(first($dx, './/h3', $a));
        if ($title === '' && $a->hasAttribute('download')) {
            $title = ucwords(str_replace(['-', '_'], ' ', pathinfo($a->getAttribute('download'), PATHINFO_FILENAME)));
        }
        if ($title === '') {
            continue;
        }
        $type = $local !== '' ? strtoupper(pathinfo($local, PATHINFO_EXTENSION)) : 'Link';
        $size = $local !== '' && file_ok($local) ? filesize($site . '/' . $local) : 0;
        $addMedia($local, $catSlug === 'brochures-specs' ? 'Brochures' : 'Downloads');
        $downloads[] = [
            'import_key' => 'site:downloads/' . slug_of($title),
            'source' => 'public_html/downloads.php (' . $tabId . ')',
            'order' => ++$order,
            'status' => 'published',
            'category_slug' => $catSlug,
            'data' => [
                'title' => $title,
                'slug' => slug_of($title),
                'category_id' => null,
                'description' => '',
                'file_type' => in_array($type, ['PDF', 'WEBP', 'JPG', 'PNG', 'ZIP', 'MP4'], true) ? $type : 'Link',
                'version' => '',
                'icon' => 'auto',
                'file_path' => $local,
                'external_url' => $local === '' ? $href : '',
                'thumbnail' => $type === 'WEBP' ? $local : '',
                'file_size' => $size ? ($size >= 1048576 ? round($size / 1048576, 1) . ' MB' : round($size / 1024) . ' KB') : '',
                'download_name' => $a->getAttribute('download'),
            ],
        ];
    }
}

/* ---------------------------------------------------- Testimonials -- */

[$id, $ix] = load_dom($site . '/index.php');
$reviews = [];
$seen = [];
foreach ($ix->query("//div[" . cls('marquee-content') . "]//div[" . cls('hover-card-depth') . "]") as $card) {
    $name = txt(first($ix, './/h4', $card));
    $text = trim(txt(first($ix, ".//p[" . cls('font-heading') . "]", $card)), " \"“”");
    if ($name === '' || isset($seen[$name . $text])) {
        continue; // the marquee repeats every card for the infinite scroll
    }
    $seen[$name . $text] = true;
    $reviews[] = [
        'import_key' => 'site:testimonials/' . slug_of($name),
        'source' => 'public_html/index.php (CLIENT TRUST)',
        'order' => count($reviews) + 1,
        'status' => 'published',
        'category_slug' => '',
        'data' => [
            'title' => $name,
            'slug' => slug_of($name),
            'subtitle' => txt(first($ix, './/h4/following-sibling::p[1]', $card)),
            'company' => '', 'designation' => '', 'profile_image' => '',
            'rating' => $ix->query(".//i[contains(@class, 'ph-star')]", $card)->length ?: 5,
            'review_date' => '',
            'text' => $text,
            'genuine' => true,
        ],
    ];
}

/* --------------------------------------------------------- Settings -- */

[$cd, $cx] = load_dom($site . '/contact.php');
$tel = first($cx, "//a[starts-with(@href, 'tel:')]/@href");
$mail = first($cx, "//a[starts-with(@href, 'mailto:')]/@href");
$settings = [
    'public_phone' => $tel ? substr($tel->nodeValue, 4) : '',
    'public_email' => $mail ? substr($mail->nodeValue, 7) : '',
];

/* ----------------------------------------------------------- Output -- */

$bundle = [
    'format' => 'finedots-cms-import',
    'version' => 1,
    'generated_at' => date('c'),
    'source_commit' => trim((string) @shell_exec('git -C ' . escapeshellarg($root) . ' rev-parse --short HEAD')),
    'categories' => [
        'solution' => array_map(static fn($slug, $name) => ['slug' => $slug, 'name' => $name], array_keys($filters), $filters),
    ],
    'items' => ['product' => $products, 'solution' => $solutions, 'blog' => $blogs, 'download' => $downloads, 'review' => $reviews],
    'media' => array_values($media),
    'settings' => $settings,
    'warnings' => array_values(array_unique($warnings)),
];
@mkdir($root . '/migrations/cms/content', 0755, true);
file_put_contents($root . '/migrations/cms/content/website-content.json', json_encode($bundle, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n");

require __DIR__ . '/cms-mapping-doc.php';
file_put_contents($root . '/docs/cms/CONTENT-MAPPING.md', cms_mapping_doc($bundle));

$counts = array_map('count', $bundle['items']);
fwrite(STDOUT, 'Extracted: ' . json_encode($counts) . ', media files: ' . count($media) . ', warnings: ' . count($bundle['warnings']) . "\n");
foreach ($bundle['warnings'] as $w) {
    fwrite(STDOUT, "  ! {$w}\n");
}

<?php
/**
 * /sitemap.xml (the root .htaccess rewrites it here).
 *
 * With the CMS connected: the site's general pages come from sitemap.xml, and every product,
 * solution and blog page comes from the CMS (published items only, at their current URL, with
 * the date they were last published). Without it, sitemap.xml is sent unchanged.
 */
require __DIR__ . '/includes/cms.php';

header('Content-Type: application/xml; charset=utf-8');
$static = (string) @file_get_contents(__DIR__ . '/sitemap.xml');
$types = ['product' => ['0.8', 'monthly'], 'solution' => ['0.8', 'monthly'], 'blog' => ['0.7', 'monthly']];
$cms = [];
foreach (array_keys($types) as $type) {
    $cms[$type] = fdc_published($type);
    if ($cms[$type] === null) {
        echo $static; // CMS off or unreachable
        exit;
    }
}
if (fdc_preview_request()) {
    echo $static;
    exit;
}
$base = 'https://www.finedots.in';
$urls = [];
// General pages from the written sitemap; content pages are rebuilt below.
if (preg_match_all('#<url>(.*?)</url>#s', $static, $m)) {
    foreach ($m[1] as $u) {
        $loc = preg_match('#<loc>\s*(.*?)\s*</loc>#s', $u, $x) ? trim($x[1]) : '';
        $path = (string) parse_url($loc, PHP_URL_PATH);
        if ($loc === '' || preg_match('#^/(products|solutions|blogs)/.#', $path)) {
            continue;
        }
        $urls[] = [
            'loc' => $base . ($path === '' ? '/' : $path),
            'lastmod' => preg_match('#<lastmod>(.*?)</lastmod>#', $u, $x) ? $x[1] : '',
            'changefreq' => preg_match('#<changefreq>(.*?)</changefreq>#', $u, $x) ? $x[1] : '',
            'priority' => preg_match('#<priority>(.*?)</priority>#', $u, $x) ? $x[1] : '',
        ];
    }
}
foreach ($types as $type => [$priority, $freq]) {
    $dir = FDC_TYPES[$type]['dir'];
    $listed = [];
    foreach ($cms[$type] as $i) {
        $listed[$i['slug']] = true;
        $path = $type === 'blog' && str_starts_with((string) $i['import_key'], 'zoho:') ? '/blogs/post?slug=' . rawurlencode($i['slug']) : '/' . $dir . '/' . $i['slug'];
        $urls[] = ['loc' => $base . $path, 'lastmod' => substr($i['updated'], 0, 10), 'changefreq' => $freq, 'priority' => $priority];
    }
    // Written pages that are not in the CMS (not imported) and not removed.
    foreach (glob(__DIR__ . '/' . $dir . '/*.php') ?: [] as $f) {
        $slug = basename($f, '.php');
        if ($slug === 'post' || isset($listed[$slug]) || fdc_by_import_key($type, 'site:' . $dir . '/' . $slug) || !fdc_visible($type, $slug)) {
            continue;
        }
        $urls[] = ['loc' => $base . '/' . $dir . '/' . $slug, 'lastmod' => '', 'changefreq' => $freq, 'priority' => $priority];
    }
}
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n" . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo "  <url>\n    <loc>" . fdc_e($u['loc']) . "</loc>\n";
    foreach (['lastmod', 'changefreq', 'priority'] as $k) {
        if ($u[$k] !== '') {
            echo "    <{$k}>" . fdc_e($u[$k]) . "</{$k}>\n";
        }
    }
    echo "  </url>\n";
}
echo "</urlset>\n";

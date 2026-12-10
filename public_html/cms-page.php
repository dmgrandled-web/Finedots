<?php
/**
 * Serves /products/<slug>, /solutions/<slug> and /blogs/<slug> when no written page has that
 * name: pages created in the CMS, written pages whose slug was changed in the CMS, and the
 * 301 / 410 entries recorded by the CMS. The root .htaccess sends only such URLs here.
 */
require __DIR__ . '/includes/cms.php';

$dirs = ['products' => 'product', 'solutions' => 'solution', 'blogs' => 'blog'];
$dir = (string) ($_GET['fdc_dir'] ?? '');
$slug = strtolower((string) ($_GET['fdc_slug'] ?? ''));
unset($_GET['fdc_dir'], $_GET['fdc_slug']);
if (!isset($dirs[$dir]) || !preg_match('/^[a-z0-9-]{1,190}$/', $slug) || !fdc_enabled()) {
    fdc_stop(404);
}
$type = $dirs[$dir];
$_SERVER['SCRIPT_NAME'] = '/' . $dir . '/' . $slug . '.php'; // menus highlight the right section

// 1. A preview link for an item of this type (any slug: the draft may have a new one).
$item = fdc_preview_item($type);
if ($item && $item['slug'] !== $slug && ((fdc_all($type) ?? [])[$item['id']]['slug'] ?? '') !== $slug) {
    $item = null;
}
// 2. The published item with this slug.
if (!$item) {
    $found = fdc_by_slug($type, $slug);
    if ($found && $found['status'] === 'published' && $found['data'] !== null) {
        $item = $found;
    }
}
// 3. Recorded redirects and removals.
if (!$item) {
    $r = fdc_redirect('/' . $dir . '/' . $slug);
    if ($r && $r['code'] === 410) {
        fdc_stop(410);
    }
    if ($r && $r['code'] === 301 && $r['to'] !== '') {
        fdc_redirect_to($r['to']);
    }
    fdc_stop(404);
}

// A written page reached through its new slug keeps its own design.
if (preg_match('#^site:' . $dir . '/([a-z0-9-]+)$#', (string) $item['import_key'], $m) && is_file(__DIR__ . '/' . $dir . '/' . $m[1] . '.php')) {
    $GLOBALS['FDC_DISPATCHED'] = $item;
    chdir(__DIR__ . '/' . $dir);
    require __DIR__ . '/' . $dir . '/' . $m[1] . '.php';
    exit;
}
// Blog articles written in the CMS use the existing FineDots article layout (blogs/post.php).
if ($type === 'blog') {
    if (str_starts_with((string) $item['import_key'], 'zoho:') && empty($item['preview'])) {
        require_once __DIR__ . '/includes/blog-native.php';
        fdb_redirect($item); // migrated article: keep its original address
    }
    $GLOBALS['FDB_DISPATCHED'] = $item;
    chdir(__DIR__ . '/blogs');
    require __DIR__ . '/blogs/post.php';
    exit;
}
// Otherwise the shared template for the type.
$GLOBALS['FDC_ITEM'] = $item;
chdir(__DIR__ . '/' . $dir);
require __DIR__ . '/includes/cms-templates/' . $type . '.php';

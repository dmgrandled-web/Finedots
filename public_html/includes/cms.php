<?php
/**
 * FineDots CMS: read-only access for the public website.
 *
 * Rules that keep the live site safe:
 *  - Off until the private config sets 'public_enabled' => true (or FD_CMS_PUBLIC=1, or the PHP
 *    development server). While off, every page renders exactly as it is written.
 *  - Any database or cache problem is logged and the page falls back to its written content.
 *  - Only published content is shown. Drafts are shown only with a valid preview token created
 *    by a signed-in CMS user, and such responses are marked noindex and never cached.
 *  - A field the CMS has not changed since the import renders the page's own markup, so the
 *    site looks exactly the same until someone edits that field in the CMS.
 *
 * This file lives in public_html/includes, which the root .htaccess blocks from direct access.
 */

if (defined('FDC_LOADED')) {
    return;
}
define('FDC_LOADED', true);
require_once __DIR__ . '/perf.php';
const FDC_TYPES = [
    'product' => ['table' => 'cms_products', 'dir' => 'products', 'cat' => 'cms_product_categories'],
    'solution' => ['table' => 'cms_solutions', 'dir' => 'solutions', 'cat' => 'cms_solution_categories'],
    'blog' => ['table' => 'cms_blogs', 'dir' => 'blogs', 'cat' => 'cms_blog_categories'],
    'download' => ['table' => 'cms_downloads', 'dir' => '', 'cat' => 'cms_download_categories'],
    'review' => ['table' => 'cms_reviews', 'dir' => '', 'cat' => null],
];
const FDC_CACHE_TTL = 3600; // seconds; publishing in the CMS clears the cache straight away

/* ------------------------------------------------------------- Configuration -- */

function fdc_private_dir(): string
{
    $dir = getenv('FD_PRIVATE_DIR');
    if ($dir !== false && trim($dir) !== '') {
        return rtrim($dir, DIRECTORY_SEPARATOR);
    }
    return dirname(__DIR__, 2) . DIRECTORY_SEPARATOR . 'private';
}

function fdc_load_private(string $env, string $file): array
{
    $path = getenv($env);
    if ($path === false || trim($path) === '') {
        $path = fdc_private_dir() . DIRECTORY_SEPARATOR . $file;
    }
    if (!is_readable($path)) {
        return [];
    }
    try {
        $c = require $path;
        return is_array($c) ? $c : [];
    } catch (Throwable $e) {
        error_log('FineDots site: private configuration failed to load: ' . get_class($e));
        return [];
    }
}

function fdc_config(): array
{
    static $c = null;
    return $c ??= fdc_load_private('FD_CMS_PRIVATE_CONFIG', 'finedots-cms.php');
}

function fdc_setting(string $env, string $cmsKey, string $portalKey, string $default = ''): string
{
    static $portal = null;
    $v = getenv($env);
    if ($v !== false && $v !== '') {
        return (string) $v;
    }
    $c = fdc_config();
    if (isset($c[$cmsKey]) && is_scalar($c[$cmsKey]) && (string) $c[$cmsKey] !== '') {
        return (string) $c[$cmsKey];
    }
    $portal ??= fdc_load_private('FINEDOTS_PRIVATE_CONFIG', 'finedots-secrets.php');
    return isset($portal[$portalKey]) && is_scalar($portal[$portalKey]) ? (string) $portal[$portalKey] : $default;
}

function fdc_enabled(): bool
{
    static $on = null;
    if ($on !== null) {
        return $on;
    }
    if (getenv('FD_CMS_PUBLIC') === '0') {
        return $on = false;
    }
    return $on = PHP_SAPI === 'cli-server' || getenv('FD_CMS_PUBLIC') === '1' || (fdc_config()['public_enabled'] ?? false) === true;
}

function fdc_db(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }
    $pdo = null;
    $name = fdc_setting('FD_DB_NAME', 'db_name', 'DB_NAME');
    if ($name === '') {
        return null;
    }
    // After a failed connection, skip the database for a minute so visitors are not kept waiting.
    $down = fdc_cache_dir() . DIRECTORY_SEPARATOR . 'db-down';
    if (is_file($down) && filemtime($down) > time() - 60) {
        return null;
    }
    try {
        $pdo = new PDO(
            sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', fdc_setting('FD_DB_HOST', 'db_host', 'DB_HOST', 'localhost'), (int) fdc_setting('FD_DB_PORT', 'db_port', 'DB_PORT', '3306'), $name),
            fdc_setting('FD_DB_USER', 'db_user', 'DB_USER'),
            fdc_setting('FD_DB_PASS', 'db_pass', 'DB_PASS'),
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false, PDO::ATTR_TIMEOUT => 3]
        );
    } catch (Throwable $e) {
        error_log('FineDots site: CMS database unavailable, showing written content: ' . get_class($e));
        @touch($down);
        $pdo = null;
    }
    return $pdo;
}

/* --------------------------------------------------------------------- Cache -- */

function fdc_cache_dir(): string
{
    static $resolved = null;
    if ($resolved !== null) {
        return $resolved;
    }
    return $resolved = fdc_cache_dir_resolve();
}

function fdc_cache_dir_resolve(): string
{
    $dir = fdc_private_dir() . DIRECTORY_SEPARATOR . 'cms-cache';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    if (is_dir($dir) && is_writable($dir)) {
        return $dir;
    }
    $tmp = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'finedots-cms-cache-' . substr(hash('sha256', __DIR__), 0, 12);
    if (!is_dir($tmp)) {
        @mkdir($tmp, 0700, true);
    }
    return $tmp;
}

/** Remove every cached file. Called by the CMS after any content change. */
function fdc_cache_flush(): void
{
    foreach (glob(fdc_cache_dir() . DIRECTORY_SEPARATOR . 'fdc-*.json') ?: [] as $f) {
        @unlink($f);
    }
    // Also empty the LiteSpeed page cache (.htaccess section 8) so published changes show at once.
    if (!headers_sent()) {
        header('X-LiteSpeed-Purge: *', false);
    }
}

function fdc_cached(string $key, callable $build)
{
    static $mem = [];
    if (array_key_exists($key, $mem)) {
        return $mem[$key];
    }
    $file = fdc_cache_dir() . DIRECTORY_SEPARATOR . 'fdc-' . preg_replace('/[^a-z0-9_-]/i', '_', $key) . '.json';
    if (is_file($file) && filemtime($file) > time() - FDC_CACHE_TTL) {
        $v = json_decode((string) @file_get_contents($file), true);
        if (is_array($v) && array_key_exists('v', $v)) {
            return $mem[$key] = $v['v'];
        }
    }
    $v = $build();
    if ($v !== null) {
        $json = json_encode(['v' => $v], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        if (is_string($json) && is_file($file) && (string) @file_get_contents($file) === $json) {
            @touch($file); // unchanged: renew the timestamp instead of rewriting the file
        } elseif (is_string($json)) {
            $tmp = $file . '.' . bin2hex(random_bytes(4));
            if (@file_put_contents($tmp, $json) !== false) {
                @rename($tmp, $file);
            }
        }
    }
    return $mem[$key] = $v;
}

/* ------------------------------------------------------------------- Reading -- */

/**
 * Every item of a type, keyed by id: slug, status, order, category, import key,
 * live data (published or hidden items) and the data as it was first imported.
 * Returns null when the CMS is off or unreachable.
 */
function fdc_all(string $type): ?array
{
    if (!fdc_enabled() || !isset(FDC_TYPES[$type])) {
        return null;
    }
    return fdc_cached('items-' . $type, static function () use ($type) {
        $pdo = fdc_db();
        if (!$pdo) {
            return null;
        }
        $t = FDC_TYPES[$type];
        try {
            $catJoin = $t['cat'] ? "LEFT JOIN {$t['cat']} c ON c.id = x.category_id" : '';
            $catCols = $t['cat'] ? ', c.slug AS category_slug, c.name AS category_name' : ", '' AS category_slug, '' AS category_name";
            $rows = $pdo->query("SELECT x.id, x.slug, x.title, x.status, x.display_order, x.import_key, x.live_data, x.updated_at, x.published_at{$catCols}
                                 FROM {$t['table']} x {$catJoin} ORDER BY x.display_order, x.id")->fetchAll();
            $imported = [];
            $st = $pdo->prepare("SELECT content_id, data FROM cms_revisions WHERE content_type = ? AND note LIKE 'Imported from website%'");
            $st->execute([$type]);
            foreach ($st->fetchAll() as $r) {
                $imported[(int) $r['content_id']] = json_decode($r['data'], true) ?: [];
            }
        } catch (Throwable $e) {
            error_log('FineDots site: CMS read failed, showing written content: ' . get_class($e));
            return null;
        }
        $out = [];
        foreach ($rows as $r) {
            $id = (int) $r['id'];
            $out[$id] = [
                'id' => $id,
                'slug' => $r['slug'],
                'title' => $r['title'],
                'status' => $r['status'],
                'order' => (int) $r['display_order'],
                'import_key' => $r['import_key'],
                'category' => (string) $r['category_slug'],
                'category_name' => (string) $r['category_name'],
                'updated' => (string) ($r['published_at'] ?: $r['updated_at']),
                'data' => in_array($r['status'], ['published', 'hidden'], true) ? (json_decode((string) $r['live_data'], true) ?: null) : null,
                'imported' => $imported[$id] ?? null,
            ];
        }
        return $out;
    });
}

/** Published items of a type in display order (each with 'data'), or null when the CMS is off. */
function fdc_published(string $type): ?array
{
    $all = fdc_all($type);
    if ($all === null) {
        return null;
    }
    $list = array_filter($all, static fn($i) => $i['status'] === 'published' && $i['data'] !== null);
    if ($p = fdc_preview_item($type)) {
        $list[$p['id']] = $p; // the previewed item shows with its unpublished changes
        uasort($list, static fn($a, $b) => [$a['order'], $a['id']] <=> [$b['order'], $b['id']]);
    }
    return array_values($list);
}

function fdc_by_import_key(string $type, string $key): ?array
{
    foreach (fdc_all($type) ?? [] as $i) {
        if ($i['import_key'] === $key) {
            return $i;
        }
    }
    return null;
}

function fdc_by_slug(string $type, string $slug): ?array
{
    foreach (fdc_all($type) ?? [] as $i) {
        if ($i['slug'] === $slug) {
            return $i;
        }
    }
    return null;
}

/** The redirect recorded for a path: ['code' => 301|410, 'to' => path] or null. */
function fdc_redirect(string $path): ?array
{
    $map = fdc_enabled() ? fdc_cached('redirects', static function () {
        $pdo = fdc_db();
        if (!$pdo) {
            return null;
        }
        try {
            $out = [];
            foreach ($pdo->query('SELECT from_path, to_path, http_code FROM cms_redirects')->fetchAll() as $r) {
                $out[$r['from_path']] = ['code' => (int) $r['http_code'], 'to' => (string) $r['to_path']];
            }
            return $out;
        } catch (Throwable $e) {
            return null;
        }
    }) : null;
    return $map[$path] ?? null;
}

function fdc_site_setting(string $key, string $default = ''): string
{
    $all = fdc_enabled() ? fdc_cached('settings', static function () {
        $pdo = fdc_db();
        if (!$pdo) {
            return null;
        }
        try {
            return array_column($pdo->query('SELECT setting_key, setting_value FROM cms_settings')->fetchAll(), 'setting_value', 'setting_key');
        } catch (Throwable $e) {
            return null;
        }
    }) : null;
    return (string) ($all[$key] ?? $default);
}

/* ------------------------------------------------------------------- Preview -- */

/**
 * A valid preview request: ['type', 'id'] for the token in ?wms_preview (sent by the WMS), else null.
 * ?cms_preview is still accepted, so preview links opened before the WMS rename keep working.
 */
function fdc_preview_request(): ?array
{
    static $p = false;
    if ($p !== false) {
        return $p;
    }
    $p = null;
    $token = (string) ($_GET['wms_preview'] ?? $_GET['cms_preview'] ?? '');
    if (!fdc_enabled() || !preg_match('/^[a-f0-9]{64}$/', $token) || !($pdo = fdc_db())) {
        return null;
    }
    try {
        $st = $pdo->prepare('SELECT content_type, content_id FROM cms_preview_tokens WHERE token_hash = ? AND expires_at > NOW()');
        $st->execute([hash('sha256', $token)]);
        $r = $st->fetch();
    } catch (Throwable $e) {
        return null;
    }
    if (!$r) {
        return null;
    }
    header('X-Robots-Tag: noindex, nofollow', true);
    header('Cache-Control: no-store, private', true);
    return $p = ['type' => $r['content_type'], 'id' => (int) $r['content_id']];
}

/** The working (draft, else live) version of an item for preview. */
function fdc_preview_item(string $type): ?array
{
    $req = fdc_preview_request();
    if (!$req || $req['type'] !== $type || !($pdo = fdc_db())) {
        return null;
    }
    $t = FDC_TYPES[$type];
    try {
        $st = $pdo->prepare("SELECT id, slug, title, status, import_key, live_data, draft_data FROM {$t['table']} WHERE id = ?");
        $st->execute([$req['id']]);
        $r = $st->fetch();
    } catch (Throwable $e) {
        return null;
    }
    if (!$r) {
        return null;
    }
    $base = fdc_all($type)[(int) $r['id']] ?? [];
    $data = json_decode((string) ($r['draft_data'] ?? $r['live_data']), true) ?: [];
    return array_merge($base, ['id' => (int) $r['id'], 'slug' => $data['slug'] ?? $r['slug'], 'title' => $data['title'] ?? $r['title'],
        'status' => 'published', 'import_key' => $r['import_key'], 'data' => $data, 'preview' => true]);
}

function fdc_preview_banner(): string
{
    if (!fdc_preview_request()) {
        return '';
    }
    return '<div role="status" style="position:fixed;left:50%;bottom:16px;transform:translateX(-50%);z-index:99999;background:#111;color:#fff;font:600 13px/1.2 system-ui,sans-serif;padding:10px 16px;border-radius:999px;box-shadow:0 6px 24px rgba(0,0,0,.35)">Preview of unpublished changes · not visible to the public</div>';
}

/* --------------------------------------------------------------- Page gating -- */

/** Send a 404 or 410 page and stop. */
function fdc_stop(int $code): void
{
    http_response_code($code);
    header('Cache-Control: no-store', true);
    $title = $code === 410 ? 'This page has been removed' : 'Page not found';
    $text = $code === 410 ? 'The page you are looking for is no longer available.' : 'The page you are looking for does not exist or is not available right now.';
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">'
        . '<title>' . $title . ' | FineDots Visual Technology</title></head><body style="margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#0a0a0a;color:#fff;font-family:system-ui,sans-serif;text-align:center;padding:24px">'
        . '<div><p style="color:#be0509;font-weight:800;letter-spacing:.2em;font-size:12px">' . $code . '</p><h1 style="font-size:40px;margin:8px 0 12px">' . $title . '</h1><p style="color:#9a9aa5;max-width:420px;margin:0 auto 28px">' . $text . '</p>'
        . '<a href="/" style="display:inline-block;background:#be0509;color:#fff;text-decoration:none;font-weight:700;padding:12px 24px;border-radius:999px">Go to the homepage</a> '
        . '<a href="/contact" style="display:inline-block;color:#fff;text-decoration:none;font-weight:700;padding:12px 24px">Contact us</a></div></body></html>';
    exit;
}

function fdc_redirect_to(string $path): void
{
    $q = $_GET;
    unset($q['wms_preview'], $q['cms_preview']);
    header('Location: ' . $path . ($q ? '?' . http_build_query($q) : ''), true, 301);
    exit;
}

/**
 * Call at the top of a written page (products/x.php, solutions/x.php, blogs/x.php).
 * Returns the CMS item to overlay on the page, or null to render the page as written.
 * Sends 301 / 404 / 410 when the CMS has moved, hidden or removed the page.
 */
function fdc_page(string $type, string $fileSlug): ?array
{
    if (!fdc_enabled()) {
        return null;
    }
    $dir = FDC_TYPES[$type]['dir'];
    if (($p = fdc_preview_item($type)) && $p['import_key'] === 'site:' . $dir . '/' . $fileSlug) {
        return $p;
    }
    if (isset($GLOBALS['FDC_DISPATCHED']) && $GLOBALS['FDC_DISPATCHED']['import_key'] === 'site:' . $dir . '/' . $fileSlug) {
        return $GLOBALS['FDC_DISPATCHED']; // reached through its new slug
    }
    $item = fdc_by_import_key($type, 'site:' . $dir . '/' . $fileSlug);
    if ($item === null) {
        // Not in the CMS (not imported, or permanently deleted).
        $r = fdc_redirect('/' . $dir . '/' . $fileSlug);
        if ($r && $r['code'] === 410) {
            fdc_stop(410);
        }
        if ($r && $r['code'] === 301 && $r['to'] !== '') {
            fdc_redirect_to($r['to']);
        }
        return null;
    }
    if ($item['status'] === 'published' && $item['data'] !== null) {
        if ($item['slug'] !== $fileSlug) {
            fdc_redirect_to('/' . $dir . '/' . $item['slug']);
        }
        return $item;
    }
    if ($item['status'] === 'draft' && $item['data'] === null) {
        return null; // imported but never published: keep the written page
    }
    fdc_stop(404); // hidden, or in the Recycle Bin
}

/** True when a written listing entry for this page should be shown. */
function fdc_visible(string $type, string $fileSlug): bool
{
    if (!fdc_enabled()) {
        return true;
    }
    $item = fdc_by_import_key($type, 'site:' . FDC_TYPES[$type]['dir'] . '/' . $fileSlug);
    if ($item === null) {
        $r = fdc_redirect('/' . FDC_TYPES[$type]['dir'] . '/' . $fileSlug);
        return !($r && $r['code'] === 410);
    }
    return $item['status'] === 'published' || ($item['status'] === 'draft' && $item['data'] === null);
}

/** The public URL of a page whose file is $fileSlug (follows a changed slug). */
function fdc_url(string $type, string $fileSlug, string $prefix = '/'): string
{
    $item = fdc_enabled() ? fdc_by_import_key($type, 'site:' . FDC_TYPES[$type]['dir'] . '/' . $fileSlug) : null;
    $slug = $item && $item['status'] === 'published' ? $item['slug'] : $fileSlug;
    return $prefix . FDC_TYPES[$type]['dir'] . '/' . $slug;
}

/** Published items created in the CMS (no written page of their own). */
function fdc_cms_only(string $type): array
{
    return array_values(array_filter(fdc_published($type) ?? [], static fn($i) => $i['import_key'] === null || $i['import_key'] === ''));
}

/* -------------------------------------------------------------- Field output -- */

function fdc_e($v): string
{
    return htmlspecialchars((string) $v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** True when the CMS holds a value for $field that differs from what was imported. */
function fdc_changed(?array $item, string $field): bool
{
    if (!$item || !is_array($item['data'] ?? null) || !array_key_exists($field, $item['data'])) {
        return false;
    }
    if ($item['imported'] === null || !array_key_exists($field, $item['imported'])) {
        return true; // created in the CMS, or a field added after the import
    }
    return $item['data'][$field] !== $item['imported'][$field];
}

/** Changed CMS value (raw) or null to keep the written content. */
function fdc_val(?array $item, string $field)
{
    return fdc_changed($item, $field) ? $item['data'][$field] : null;
}

/**
 * Text: the escaped CMS value if it was changed in the CMS and is not empty,
 * otherwise the page's own (already escaped) markup.
 */
function fdc_t(?array $item, string $field, string $written): string
{
    $v = fdc_val($item, $field);
    return is_string($v) && trim($v) !== '' ? fdc_e($v) : $written;
}

/** A media path for use in src/href, relative to the page ($prefix '../' on sub-pages). */
function fdc_src(?array $item, string $field, string $written, string $prefix = '../'): string
{
    $v = fdc_val($item, $field);
    if (!is_string($v) || $v === '') {
        return $written;
    }
    return preg_match('#^(https?:)?//#i', $v) || str_starts_with($v, '/') ? fdc_e($v) : fdc_e($prefix . $v);
}

/** Media path as a site-absolute URL path. */
function fdc_media_url(string $path): string
{
    return $path === '' || preg_match('#^(https?:)?//#i', $path) || str_starts_with($path, '/') ? $path : '/' . $path;
}

/**
 * A heading written as "first<br><span …>second</span>": when the CMS heading was changed,
 * the last N words (N = words in the written second part) go into the styled span.
 * Returns [first, second] escaped, or null to keep the written markup.
 */
function fdc_heading_parts(?array $item, string $field, string $writtenSecond): ?array
{
    $v = fdc_val($item, $field);
    if (!is_string($v) || trim($v) === '') {
        return null;
    }
    $words = preg_split('/\s+/', trim($v));
    $n = max(1, count(preg_split('/\s+/', trim(html_entity_decode(strip_tags($writtenSecond))))));
    if (count($words) <= $n) {
        return ['', fdc_e(implode(' ', $words))];
    }
    return [fdc_e(implode(' ', array_slice($words, 0, -$n))), fdc_e(implode(' ', array_slice($words, -$n)))];
}

/**
 * <title>, description, canonical and Open Graph tags. Only fields changed in the CMS are
 * output; the page's own tags are used for the rest (pass them in $written).
 */
function fdc_seo_title(?array $item, string $written): string
{
    $v = fdc_val($item, 'seo_title');
    return is_string($v) && $v !== '' ? fdc_e($v) : $written;
}

function fdc_seo_extra(?array $item): string
{
    if (!$item) {
        return '';
    }
    $out = '';
    $d = $item['data'];
    if (fdc_preview_request()) {
        $out .= '<meta name="robots" content="noindex, nofollow">' . "\n";
    }
    if (($d['canonical'] ?? '') !== '' && fdc_changed($item, 'canonical')) {
        $out .= '    <link rel="canonical" href="' . fdc_e($d['canonical']) . '">' . "\n";
    }
    foreach (['og_title' => 'og:title', 'og_description' => 'og:description'] as $k => $prop) {
        if (($d[$k] ?? '') !== '' && fdc_changed($item, $k)) {
            $out .= '    <meta property="' . $prop . '" content="' . fdc_e($d[$k]) . '">' . "\n";
        }
    }
    if (($d['og_image'] ?? '') !== '' && fdc_changed($item, 'og_image')) {
        $img = fdc_media_url($d['og_image']);
        $out .= '    <meta property="og:image" content="' . fdc_e(str_starts_with($img, '/') ? 'https://www.finedots.in' . $img : $img) . '">' . "\n";
    }
    return $out;
}

/* ---------------------------------------------------------------- Navigation -- */

/**
 * Menu links for products or solutions. $written is the menu as written:
 * [[fileSlug, label], …]. Written links stay in their order with their labels; links to
 * hidden or removed pages are dropped; pages created in the CMS are added at the end.
 * Returns [[href, label], …] with $prefix in front of each href.
 */
function fdc_nav(string $type, array $written, string $prefix = ''): array
{
    $out = [];
    foreach ($written as [$slug, $label]) {
        if (!fdc_visible($type, $slug)) {
            continue;
        }
        $url = fdc_url($type, $slug, '');
        $item = fdc_enabled() ? fdc_by_import_key($type, 'site:' . FDC_TYPES[$type]['dir'] . '/' . $slug) : null;
        // Root-relative clean URL: a "page.php" link would cost visitors a 301 redirect per click.
        $out[] = ['/' . $url, fdc_t($item, 'title', $label)];
    }
    foreach (fdc_cms_only($type) as $i) {
        $out[] = ['/' . FDC_TYPES[$type]['dir'] . '/' . $i['slug'], fdc_e($i['data']['title'] ?? $i['title'])];
    }
    return $out;
}

/** True when any of the fields was changed in the CMS. */
function fdc_changed_any(?array $item, array $fields): bool
{
    foreach ($fields as $f) {
        if (fdc_changed($item, $f)) {
            return true;
        }
    }
    return false;
}

const FDC_SPEC_FIELDS = ['pixel_pitch' => 'Pixel Pitch Options', 'brightness' => 'Brightness', 'refresh_rate' => 'Refresh Rate',
    'viewing_distance' => 'Viewing Distance', 'dimensions' => 'Dimensions', 'resolution' => 'Resolution', 'ip_rating' => 'IP Rating'];

/** Specification rows of a product: the named spec fields, then the free-form rows. [[label, value], …] */
function fdc_spec_rows(?array $item): array
{
    $d = $item['data'] ?? [];
    $rows = [];
    foreach (FDC_SPEC_FIELDS as $k => $label) {
        if (trim((string) ($d[$k] ?? '')) !== '') {
            $rows[] = [$label, (string) $d[$k]];
        }
    }
    foreach ((array) ($d['specs'] ?? []) as $s) {
        if (is_array($s) && trim((string) ($s['label'] ?? '')) !== '') {
            $rows[] = [(string) $s['label'], (string) ($s['value'] ?? '')];
        }
    }
    return $rows;
}

/** Author shown on an article: the CMS value when set, otherwise the page's own. */
function fdc_author(?array $item, string $written): string
{
    $v = trim((string) ($item['data']['author_name'] ?? ''));
    return $v !== '' ? $v : $written;
}

/** A date field as "May 5, 2026" when changed in the CMS, otherwise the page's own text. */
function fdc_date(?array $item, string $field, string $written): string
{
    $v = fdc_val($item, $field);
    return is_string($v) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) ? fdc_e(date('M j, Y', strtotime($v))) : $written;
}

/** The published CMS item for a written page, or null. */
function fdc_written(string $type, string $fileSlug): ?array
{
    $item = fdc_enabled() ? fdc_by_import_key($type, 'site:' . FDC_TYPES[$type]['dir'] . '/' . $fileSlug) : null;
    if ($item && ($p = fdc_preview_item($type)) && $p['id'] === $item['id']) {
        return $p;
    }
    return $item && $item['status'] === 'published' ? $item : null;
}

/** Link to a written page: the page's own href unless the CMS changed its slug. */
function fdc_href(string $type, string $fileSlug, string $written, string $prefix = ''): string
{
    $item = fdc_written($type, $fileSlug);
    return $item && $item['slug'] !== $fileSlug ? fdc_e($prefix . FDC_TYPES[$type]['dir'] . '/' . $item['slug']) : $written;
}

/** Feature titles for a listing card (the first $n features). */
function fdc_card_features(?array $item, int $n = 4): array
{
    $out = [];
    foreach ((array) ($item['data']['features'] ?? []) as $f) {
        $t = trim((string) (is_array($f) ? ($f['title'] ?? '') : $f));
        if ($t !== '') {
            $out[] = $t;
        }
    }
    return array_slice($out, 0, $n);
}

/** Categories used by CMS-created items that have no filter button yet: [slug => name]. */
function fdc_extra_filters(string $type, array $written): array
{
    $out = [];
    foreach (fdc_cms_only($type) as $i) {
        if ($i['category'] !== '' && !in_array($i['category'], $written, true)) {
            $out[$i['category']] = $i['category_name'];
        }
    }
    return $out;
}

/**
 * Blog listing: adds published posts created in the CMS to the Zoho feed posts, newest first.
 * The written articles are not listed on the blog page today, so they are not added either.
 */
function fdc_merge_blog_posts(array $posts): array
{
    $extra = fdc_cms_only('blog');
    if (!$extra) {
        return $posts;
    }
    foreach ($extra as $i) {
        $d = $i['data'];
        $ts = ($d['publish_date'] ?? '') !== '' ? (int) strtotime($d['publish_date']) : (int) strtotime($i['updated']);
        $words = str_word_count(strip_tags((string) ($d['content'] ?? '')));
        $excerpt = trim((string) ($d['excerpt'] ?? '')) ?: mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags((string) ($d['content'] ?? '')))), 0, 220);
        $posts[] = [
            'slug' => $i['slug'], 'title' => (string) ($d['title'] ?? $i['title']), 'link' => '', 'pub_date' => '',
            'timestamp' => $ts, 'formatted_date' => $ts ? date('M d, Y', $ts) : '', 'read_time' => max(1, (int) round($words / 200)) . ' Min Read',
            'author' => (string) ($d['author_name'] ?? ''), 'author_image' => ($d['author_image'] ?? '') !== '' ? fdc_media_url($d['author_image']) : '',
            'excerpt' => $excerpt, 'image' => ($d['featured_image'] ?? '') !== '' ? fdc_media_url($d['featured_image']) : '', 'content_html' => '',
            'url' => 'blogs/' . $i['slug'],
        ];
    }
    usort($posts, static fn(array $a, array $b): int => $b['timestamp'] <=> $a['timestamp']);
    return $posts;
}

/**
 * Downloads or testimonials as the page should list them, or null to keep the written list:
 * null while every imported item is still published, unchanged and in its imported order,
 * and nothing was added. $category limits the check to one download category ('' for all);
 * $writtenCount is how many items the written list shows.
 */
function fdc_list(string $type, string $category, int $writtenCount): ?array
{
    $all = fdc_all($type);
    if ($all === null) {
        return null;
    }
    $in = array_filter($all, static fn($i) => $category === '' || $i['category'] === $category);
    $published = array_values(array_filter(fdc_published($type) ?? [], static fn($i) => $category === '' || $i['category'] === $category));
    $changed = (bool) fdc_preview_request()
        || count(array_filter($in, static fn($i) => (string) $i['import_key'] !== '')) !== $writtenCount; // deleted for good, or moved between categories
    $lastId = 0;
    foreach ($in as $i) {
        if ($i['import_key'] && $i['status'] !== 'published') {
            $changed = true; // hidden or in the Recycle Bin
        }
    }
    foreach ($published as $i) {
        if (!$i['import_key'] || $i['imported'] === null) {
            $changed = true; // added in the CMS
            continue;
        }
        $a = $i['data'];
        $b = $i['imported'];
        unset($a['category_id'], $b['category_id']);
        if ($a != $b || $i['id'] < $lastId) {
            $changed = true; // edited, or moved
        }
        $lastId = $i['id'];
    }
    return $changed ? $published : null;
}

/** Where a download points: the file (site path) or the external URL. */
function fdc_download_href(array $d): string
{
    $file = (string) ($d['file_path'] ?? '');
    return $file !== '' ? fdc_media_url($file) : (string) ($d['external_url'] ?? '#');
}

/** download="…" for files, target/rel for external links. */
function fdc_download_attrs(array $d): string
{
    if (($d['file_path'] ?? '') === '') {
        return ' target="_blank" rel="noopener"';
    }
    $name = trim((string) ($d['download_name'] ?? ''));
    return ' download' . ($name !== '' ? '="' . fdc_e($name) . '"' : '');
}

function fdc_initials(string $name): string
{
    $parts = preg_split('/\s+/', trim(preg_replace('/[^\p{L}\s]/u', '', $name)));
    $out = '';
    foreach (array_slice(array_filter($parts), 0, 2) as $p) {
        $out .= mb_strtoupper(mb_substr($p, 0, 1));
    }
    return $out;
}

/** Line under a reviewer's name: subtitle, else designation and company. */
function fdc_review_subtitle(array $d): string
{
    $s = trim((string) ($d['subtitle'] ?? ''));
    if ($s !== '') {
        return $s;
    }
    return implode(', ', array_filter([trim((string) ($d['designation'] ?? '')), trim((string) ($d['company'] ?? ''))]));
}

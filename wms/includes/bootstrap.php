<?php
/**
 * FineDots CMS bootstrap: configuration, security headers, session, helpers.
 *
 * The portal only runs when it is explicitly enabled:
 *   - PHP's built-in development server (php -S), or
 *   - the private CMS config (outside public_html) sets 'enabled' => true,
 *     or the environment variable FD_CMS_ENABLED=1.
 * Any other request receives HTTP 503, so uploading this folder cannot expose
 * the portal before it is configured.
 */

declare(strict_types=1);

if (defined('CMS_BOOTSTRAPPED')) {
    return;
}
define('CMS_BOOTSTRAPPED', true);
define('CMS_ROOT', dirname(__DIR__)); // the WMS application folder (wms/ locally, the subdomain's public_html on the server)
define('WMS_ROOT_PATH', CMS_ROOT);
define('CMS_PHASE', 5);
define('CMS_NAME', 'FineDots WMS'); // shown in tab titles, sidebar, footer and emails (constant name kept for compatibility)
define('CMS_COMPANY', 'FineDots Visual Technology Private Limited');
define('CMS_GA4_MEASUREMENT_ID', 'G-T6S8KZQ256'); // existing public tag in index.php (not a secret)

date_default_timezone_set('Asia/Kolkata');
ini_set('display_errors', '0');

// Unexpected errors are logged server-side; the browser gets a plain message without details.
set_exception_handler(static function (Throwable $e): void {
    error_log('FineDots CMS: ' . get_class($e) . ': ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, 'Error: ' . $e->getMessage() . "\n");
        exit(1);
    }
    if (!headers_sent()) {
        http_response_code(500);
    }
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Something went wrong</title><p style="font-family:sans-serif;padding:2rem">Something went wrong. Please reload the page and check whether your change was saved. If it keeps happening, tell your administrator the time it happened.</p>';
});

/* ---------------------------------------------------------------------------
 * Private configuration (outside the document root). Never committed.
 * ------------------------------------------------------------------------- */
function cms_private_config(): array
{
    static $config = null;
    if ($config !== null) {
        return $config;
    }
    $config = [];
    $path = getenv('FD_CMS_PRIVATE_CONFIG');
    if ($path === false || trim($path) === '') {
        $path = cms_private_dir() . DIRECTORY_SEPARATOR . 'finedots-cms.php';
    }
    if (is_readable($path)) {
        try {
            $loaded = require $path;
            if (is_array($loaded)) {
                $config = $loaded;
            }
        } catch (Throwable $e) {
            error_log('FineDots CMS: private configuration failed to load: ' . get_class($e));
        }
    }
    return $config;
}

/** True when the WMS folder sits inside the website's document root (Hostinger: public_html/wms). */
function wms_nested_in_site(): bool
{
    return is_file(dirname(CMS_ROOT) . '/includes/cms.php');
}

/**
 * The private folder, always outside every document root:
 *   Hostinger: domains/finedots.in/private      (WMS root = domains/finedots.in/public_html/wms;
 *              the same folder the website and the old CMS use)
 *   local:     <project>/private                (WMS root = <project>/wms)
 *   separate:  <site folder>/private            (WMS root = <site folder>/public_html)
 */
function cms_private_dir(): string
{
    $dir = getenv('FD_PRIVATE_DIR');
    if ($dir !== false && trim($dir) !== '') {
        return rtrim($dir, DIRECTORY_SEPARATOR);
    }
    return (wms_nested_in_site() ? dirname(CMS_ROOT, 2) : dirname(CMS_ROOT)) . DIRECTORY_SEPARATOR . 'private';
}

function cms_enabled(): bool
{
    if (PHP_SAPI === 'cli-server') {
        return true;
    }
    if (getenv('FD_CMS_ENABLED') === '1') {
        return true;
    }
    $c = cms_private_config();
    return ($c['enabled'] ?? false) === true || ($c['ui_preview'] ?? false) === true;
}

/* ---------------------------------------------------------------------------
 * Central URL and path configuration. Each value comes from, in order:
 * an environment variable, the private config (finedots-cms.php), then a default.
 *
 *   WMS_BASE_URL           wms_base_url       FD_WMS_BASE_URL        https://wms.finedots.in
 *   PUBLIC_SITE_URL        public_site_url    FD_PUBLIC_SITE_URL     https://www.finedots.in
 *   WMS_ROOT_PATH          (this application's folder)
 *   PUBLIC_SITE_ROOT_PATH  public_site_root   FD_PUBLIC_SITE_ROOT    found automatically, see below
 *   MEDIA_STORAGE_PATH     PUBLIC_SITE_ROOT_PATH/uploads/cms
 *   PUBLIC_MEDIA_URL       PUBLIC_SITE_URL/uploads/cms
 *
 * Media paths are stored in the database relative to the public site root (for example
 * "uploads/cms/2026/12/x.webp"), so the media storage folder and URL follow the public site
 * and existing public media URLs never change.
 * ------------------------------------------------------------------------- */
function wms_conf(string $key, string $env, string $default = ''): string
{
    $v = getenv($env);
    if ($v !== false && trim($v) !== '') {
        return trim($v);
    }
    $c = cms_private_config();
    if (isset($c[$key]) && is_scalar($c[$key]) && trim((string) $c[$key]) !== '') {
        return trim((string) $c[$key]);
    }
    return $default;
}

/** scheme://host[:port] of a URL, for the Content-Security-Policy. */
function wms_origin(string $url): string
{
    $p = parse_url($url);
    if (!$p || empty($p['scheme']) || empty($p['host'])) {
        return '';
    }
    return strtolower($p['scheme']) . '://' . strtolower($p['host']) . (isset($p['port']) ? ':' . $p['port'] : '');
}

(function (): void {
    $dev = PHP_SAPI === 'cli-server';
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
    $devHost = preg_match('/^[A-Za-z0-9.\-]+(:\d+)?$/', $host) ? $host : '127.0.0.1:8001';
    $wms = rtrim(wms_conf('wms_base_url', 'FD_WMS_BASE_URL', $dev ? 'http://' . $devHost : 'https://wms.finedots.in'), '/');
    $site = rtrim(wms_conf('public_site_url', 'FD_PUBLIC_SITE_URL', $dev ? 'http://127.0.0.1:8000' : 'https://www.finedots.in'), '/');
    if (!preg_match('#^https?://[A-Za-z0-9.\-]+(:\d+)?(/[A-Za-z0-9._~\-/]*)?$#', $wms)) {
        $wms = 'https://wms.finedots.in';
    }
    if (!preg_match('#^https?://[A-Za-z0-9.\-]+(:\d+)?$#', $site)) {
        $site = 'https://www.finedots.in';
    }

    // The public website's folder: configured, else the "public_html" next to wms/ (local
    // project layout), else the folder that contains the WMS (Hostinger: public_html/wms), else
    // domains/finedots.in/public_html next to a separate WMS site folder.
    $root = wms_conf('public_site_root', 'FD_PUBLIC_SITE_ROOT');
    if ($root === '') {
        foreach ([dirname(CMS_ROOT) . '/public_html', dirname(CMS_ROOT), dirname(CMS_ROOT, 2) . '/finedots.in/public_html'] as $try) {
            if (is_file($try . '/includes/cms.php') && realpath($try) !== realpath(CMS_ROOT)) {
                $root = $try;
                break;
            }
        }
    }
    $real = $root !== '' ? realpath($root) : false;

    define('WMS_BASE_URL', $wms);
    define('PUBLIC_SITE_URL', $site);
    define('PUBLIC_SITE_ROOT_PATH', $real !== false ? $real : '');
    define('MEDIA_STORAGE_PATH', PUBLIC_SITE_ROOT_PATH !== '' ? PUBLIC_SITE_ROOT_PATH . '/uploads/cms' : '');
    define('PUBLIC_MEDIA_URL', PUBLIC_SITE_URL . '/uploads/cms');
    define('CMS_LIVE_SITE', PUBLIC_SITE_URL); // "View live website" links
    // URL path of the portal on its host ('' when it is the root of wms.finedots.in).
    define('CMS_BASE', rtrim((string) parse_url(WMS_BASE_URL, PHP_URL_PATH), '/'));
    define('SITE_BASE', PUBLIC_SITE_URL);
})();

/* ---------------------------------------------------------------------------
 * Host lock. The WMS answers only on the host of WMS_BASE_URL (wms.finedots.in).
 * On Hostinger the WMS folder is public_html/wms, so the same files are also
 * reachable as https://www.finedots.in/wms/ and through other host names; those
 * requests get a plain 404 before any session, cookie or database work. The
 * .htaccess files block them too; this is the application-level guard.
 * The PHP development server is exempt unless FD_WMS_ENFORCE_HOST=1.
 * ------------------------------------------------------------------------- */
(function (): void {
    if (PHP_SAPI === 'cli' || (PHP_SAPI === 'cli-server' && getenv('FD_WMS_ENFORCE_HOST') !== '1')) {
        return;
    }
    $host = strtolower((string) ($_SERVER['HTTP_HOST'] ?? ''));
    $host = (string) preg_replace('/:\d+$/', '', rtrim($host, '.'));
    $allowed = strtolower((string) parse_url(WMS_BASE_URL, PHP_URL_HOST));
    if ($host !== '' && hash_equals($allowed, $host)) {
        return;
    }
    http_response_code(404);
    header('Content-Type: text/html; charset=utf-8');
    header('X-Robots-Tag: noindex, nofollow');
    header('Cache-Control: no-store');
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Not found</title><p style="font-family:sans-serif;padding:2rem">Not found.</p>';
    exit;
})();

/* ---------------------------------------------------------------------------
 * Security headers (management portal only; never sent by the public site)
 * ------------------------------------------------------------------------- */
header('X-Robots-Tag: noindex, nofollow, noarchive', true);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
$siteOrigin = wms_origin(PUBLIC_SITE_URL);
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https: " . $siteOrigin . "; media-src 'self' https: " . $siteOrigin . "; style-src 'self' 'unsafe-inline'; script-src 'self'; frame-src 'self' " . $siteOrigin . " https://finedots.in https://www.finedots.in https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com; form-action 'self' https://accounts.google.com; base-uri 'self'; frame-ancestors 'self'; object-src 'none'");
unset($siteOrigin);
if (PHP_SAPI !== 'cli' && PHP_SAPI !== 'cli-server' && str_starts_with(WMS_BASE_URL, 'https://')) {
    header('Strict-Transport-Security: max-age=31536000');
}
header('Cache-Control: no-store, private');

if (PHP_SAPI !== 'cli' && !cms_enabled()) {
    // Tell the administrator why (server error log only; the page itself stays generic).
    $cfgPath = getenv('FD_CMS_PRIVATE_CONFIG') ?: cms_private_dir() . DIRECTORY_SEPARATOR . 'finedots-cms.php';
    error_log(is_readable($cfgPath)
        ? "FineDots WMS: portal closed because 'enabled' => true is not set in $cfgPath"
        : "FineDots WMS: portal closed because the private configuration was not found at $cfgPath");
    http_response_code(503);
    header('Retry-After: 86400');
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Unavailable · FineDots WMS</title><p style="font-family:sans-serif;padding:2rem">The FineDots WMS (Website Management System) is not available yet.</p>';
    exit;
}

/* ---------------------------------------------------------------------------
 * The public website folder must be reachable: the WMS stores media there and
 * clears the website's content cache after every change.
 * ------------------------------------------------------------------------- */
if (PUBLIC_SITE_ROOT_PATH === '' || !is_file(PUBLIC_SITE_ROOT_PATH . '/includes/cms.php')) {
    error_log('FineDots WMS: public website folder not found; set public_site_root in the private config');
    if (PHP_SAPI === 'cli') {
        fwrite(STDERR, "Public website folder not found. Set 'public_site_root' in private/finedots-cms.php or FD_PUBLIC_SITE_ROOT.\n");
        exit(1);
    }
    http_response_code(503);
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Configuration needed</title><p style="font-family:sans-serif;padding:2rem">The management portal cannot find the public website folder. Set <code>public_site_root</code> in the private configuration (see docs/cms/WMS-DEPLOYMENT.md).</p>';
    exit;
}

/* ---------------------------------------------------------------------------
 * URL helpers. Portal links are root-relative to the WMS host; public website
 * links and media are absolute URLs on PUBLIC_SITE_URL.
 * ------------------------------------------------------------------------- */
function url(string $path = '', array $query = []): string
{
    $path = ltrim($path, '/');
    if ($path !== '' && !str_contains($path, '.') && !str_ends_with($path, '/')) {
        $path .= '.php';
    }
    $u = CMS_BASE . '/' . $path;
    return $query ? $u . '?' . http_build_query($query) : $u;
}

function site_url(string $path = ''): string
{
    return SITE_BASE . '/' . ltrim($path, '/');
}

function asset(string $path): string
{
    $file = CMS_ROOT . '/assets/' . ltrim($path, '/');
    $v = is_file($file) ? (string) filemtime($file) : '1';
    return CMS_BASE . '/assets/' . ltrim($path, '/') . '?v=' . $v;
}

function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function q(string $key, string $default = ''): string
{
    $v = $_GET[$key] ?? $default;
    return is_string($v) ? $v : $default;
}

/* ---------------------------------------------------------------------------
 * Session (separate cookie from the employee portal and public site)
 * ------------------------------------------------------------------------- */
// Host-only cookie (no Domain attribute), so it is sent to wms.finedots.in only and never to
// www.finedots.in or other subdomains. Over HTTPS the __Host- prefix makes the browser enforce
// Secure, Path=/ and no Domain.
//
// SameSite=Lax: the cookie is sent on top-level GET navigations from other sites, which is how
// Google returns to the OAuth redirect URIs (settings/ga4-oauth.php, settings/google-auth.php).
// With Strict the cookie was missing there, a new empty session replaced the signed-in one and
// the pending OAuth state was lost. Lax still withholds the cookie from cross-site POSTs, frames,
// images and fetches, and every state-changing request in the portal is POST + CSRF token.
const CMS_SESSION_SAMESITE = 'Lax';
const CMS_SESSION_COOKIE_VERSION = 2; // bump when the cookie attributes change
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name($https && CMS_BASE === '' ? '__Host-FDWMS' : 'FDWMSSESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => CMS_BASE . '/',
    'secure' => $https,
    'httponly' => true,
    'samesite' => CMS_SESSION_SAMESITE,
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
// OAuth callbacks (they define CMS_OAUTH_CALLBACK) never create a session: if a browser still
// arrives without the cookie, starting one would send a new cookie that overwrites the signed-in
// session. They answer with a same-site reload instead, which carries the existing cookie.
define('CMS_SESSION_COOKIE_SENT', isset($_COOKIE[session_name()]) && is_string($_COOKIE[session_name()]) && $_COOKIE[session_name()] !== '');
if (PHP_SAPI !== 'cli' && (CMS_SESSION_COOKIE_SENT || !defined('CMS_OAUTH_CALLBACK'))) {
    session_start();
    // Re-issue the cookie once for sessions created under the old attributes (SameSite=Strict),
    // so signed-in users get the new attributes without having to sign in again.
    if (CMS_SESSION_COOKIE_SENT && (int) ($_SESSION['cms_cookie_v'] ?? 0) !== CMS_SESSION_COOKIE_VERSION && !headers_sent()) {
        $p = session_get_cookie_params();
        setcookie(session_name(), session_id(), ['expires' => 0, 'path' => $p['path'], 'secure' => $p['secure'], 'httponly' => true, 'samesite' => CMS_SESSION_SAMESITE]);
    }
    $_SESSION['cms_cookie_v'] = CMS_SESSION_COOKIE_VERSION;
}


function csrf_token(): string
{
    if (empty($_SESSION['cms_csrf'])) {
        $_SESSION['cms_csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['cms_csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function csrf_valid(): bool
{
    $sent = $_POST['_csrf'] ?? '';
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}

/** Only allow redirects back into the portal. */
function cms_safe_next(string $next): string
{
    if ($next !== '' && str_starts_with($next, CMS_BASE . '/') && !str_starts_with($next, '//') && !str_contains($next, '\\') && !preg_match('/[\r\n]/', $next)) {
        return $next;
    }
    return url('dashboard');
}

function cms_fatal(string $title, string $message, int $code = 503): void
{
    http_response_code($code);
    echo '<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex"><title>' . e($title) . '</title>'
        . '<link rel="stylesheet" href="' . e(asset('css/cms.min.css')) . '"></head><body><main class="auth-main" style="min-height:100vh"><div class="auth-card"><h1>' . e($title) . '</h1><p class="muted">' . e($message) . '</p></div></main></body></html>';
    exit;
}

function flash(string $message, string $type = 'ok'): void
{
    $_SESSION['cms_flash'][] = [$type, $message];
}

function take_flashes(): array
{
    $f = $_SESSION['cms_flash'] ?? [];
    unset($_SESSION['cms_flash']);
    return $f;
}

function client_ip(): string
{
    return substr((string) ($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
}

function redirect(string $to): void
{
    header('Location: ' . $to, true, 303);
    exit;
}

require PUBLIC_SITE_ROOT_PATH . '/includes/cms.php'; // public site reader: cache flush, shared helpers
// The website's includes/perf.php (loaded by cms.php) adds responsive srcset URLs to every <img>
// in its pages. Those root-relative /assets/r/ paths exist only on www.finedots.in, so the
// filter is switched off for portal pages (it recognised only the old /website-manager path).
while (in_array('fdp_filter', ob_list_handlers(), true)) {
    ob_end_clean();
}
require __DIR__ . '/public-site.php';
require __DIR__ . '/db.php';
require __DIR__ . '/icons.php';
require __DIR__ . '/auth.php';
require __DIR__ . '/activity.php';
require __DIR__ . '/sanitize.php';
require __DIR__ . '/content.php';
require __DIR__ . '/media.php';
require __DIR__ . '/ui.php';
require __DIR__ . '/layout.php';
require __DIR__ . '/listing.php';
require __DIR__ . '/editor.php';
require __DIR__ . '/import.php';
require __DIR__ . '/integrations.php';
require __DIR__ . '/blogs.php';

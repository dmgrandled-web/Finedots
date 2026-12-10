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
define('CMS_ROOT', dirname(__DIR__));
define('CMS_PHASE', 5);
define('CMS_NAME', 'FineDots CMS');
define('CMS_COMPANY', 'FineDots Visual Technology Private Limited');
define('CMS_LIVE_SITE', 'https://finedots.in');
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

/** The private folder next to public_html (same convention as the employee portal). */
function cms_private_dir(): string
{
    $dir = getenv('FD_PRIVATE_DIR');
    if ($dir !== false && trim($dir) !== '') {
        return rtrim($dir, DIRECTORY_SEPARATOR);
    }
    $docRoot = dirname(CMS_ROOT); // public_html
    return dirname($docRoot) . DIRECTORY_SEPARATOR . 'private';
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
 * Security headers (management portal only; never sent by the public site)
 * ------------------------------------------------------------------------- */
header('X-Robots-Tag: noindex, nofollow, noarchive', true);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; script-src 'self'; frame-src 'self' https://finedots.in https://www.finedots.in https://www.youtube.com https://www.youtube-nocookie.com https://player.vimeo.com; form-action 'self' https://accounts.google.com; base-uri 'self'; frame-ancestors 'self'");
header('Cache-Control: no-store, private');

if (PHP_SAPI !== 'cli' && !cms_enabled()) {
    http_response_code(503);
    header('Retry-After: 86400');
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Unavailable</title><p style="font-family:sans-serif;padding:2rem">The FineDots management portal is not available yet.</p>';
    exit;
}

/* ---------------------------------------------------------------------------
 * URL helpers. The portal can live at /website-manager on the live site or in
 * a sub-path during local development; we derive the base from SCRIPT_NAME.
 * ------------------------------------------------------------------------- */
(function (): void {
    $script = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '/website-manager/index.php');
    $pos = strpos($script, '/website-manager/');
    $base = $pos === false ? '/website-manager' : substr($script, 0, $pos) . '/website-manager';
    define('CMS_BASE', $base);
    define('SITE_BASE', substr($base, 0, -strlen('/website-manager')));
})();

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
$https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
session_name('FDCMSSESSID');
session_set_cookie_params([
    'lifetime' => 0,
    'path' => CMS_BASE . '/',
    'secure' => $https,
    'httponly' => true,
    'samesite' => 'Strict',
]);
ini_set('session.use_strict_mode', '1');
ini_set('session.use_only_cookies', '1');
if (PHP_SAPI !== 'cli') {
    session_start();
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
    if ($next !== '' && str_starts_with($next, CMS_BASE . '/') && !str_contains($next, '\\') &&!preg_match('/[\r\n]/', $next)) {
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

require dirname(__DIR__, 2) . '/includes/cms.php'; // public site reader: cache flush, shared helpers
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

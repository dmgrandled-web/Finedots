<?php
/**
 * FineDots CMS bootstrap.
 *
 * PHASE 1 (UI preview): no database connection, no writes. Every screen renders
 * clearly labelled demonstration data from includes/demo-data.php.
 *
 * Access to the Phase 1 preview is limited to:
 *   - PHP's built-in development server (php -S) or requests from localhost, or
 *   - a server where the private CMS config (outside public_html) sets
 *     'ui_preview' => true, or the environment variable FD_CMS_UI_PREVIEW=1.
 * Any other request receives HTTP 503, so uploading this folder to Hostinger
 * cannot accidentally expose an unauthenticated demo portal.
 */

declare(strict_types=1);

if (defined('CMS_BOOTSTRAPPED')) {
    return;
}
define('CMS_BOOTSTRAPPED', true);
define('CMS_ROOT', dirname(__DIR__));
define('CMS_PHASE', 1);
define('CMS_DEMO_MODE', true);
define('CMS_NAME', 'FineDots CMS');
define('CMS_COMPANY', 'FineDots Visual Technology Private Limited');
define('CMS_LIVE_SITE', 'https://finedots.in');
define('CMS_GA4_MEASUREMENT_ID', 'G-T6S8KZQ256'); // existing public tag in index.php (not a secret)

date_default_timezone_set('Asia/Kolkata');
ini_set('display_errors', '0');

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
        $docRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? dirname(CMS_ROOT)) ?: dirname(CMS_ROOT);
        $path = dirname(rtrim($docRoot, DIRECTORY_SEPARATOR)) . DIRECTORY_SEPARATOR . 'private' . DIRECTORY_SEPARATOR . 'finedots-cms.php';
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

function cms_preview_allowed(): bool
{
    if (PHP_SAPI === 'cli-server') {
        return true;
    }
    $remote = $_SERVER['REMOTE_ADDR'] ?? '';
    if (in_array($remote, ['127.0.0.1', '::1'], true)) {
        return true;
    }
    if (getenv('FD_CMS_UI_PREVIEW') === '1') {
        return true;
    }
    return (cms_private_config()['ui_preview'] ?? false) === true;
}

/* ---------------------------------------------------------------------------
 * Security headers (management portal only; never sent by the public site)
 * ------------------------------------------------------------------------- */
header('X-Robots-Tag: noindex, nofollow, noarchive', true);
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('Referrer-Policy: same-origin');
header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
header("Content-Security-Policy: default-src 'self'; img-src 'self' data: https:; style-src 'self' 'unsafe-inline'; script-src 'self'; frame-src 'self' https://finedots.in https://www.finedots.in; form-action 'self'; base-uri 'self'; frame-ancestors 'self'");
header('Cache-Control: no-store, private');

if (!cms_preview_allowed()) {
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
session_start();

const CMS_IDLE_TIMEOUT = 1800; // 30 minutes (configurable in Settings from Phase 2)
if (isset($_SESSION['cms_last_seen']) && time() - (int) $_SESSION['cms_last_seen'] > CMS_IDLE_TIMEOUT) {
    $_SESSION = [];
    session_regenerate_id(true);
    $_SESSION['flash_login'] = 'Your session expired. Please sign in again.';
}
$_SESSION['cms_last_seen'] = time();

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

function cms_user(): ?array
{
    return $_SESSION['cms_user'] ?? null;
}

function cms_require_login(): array
{
    $user = cms_user();
    if (!$user) {
        header('Location: ' . url('login', ['next' => $_SERVER['REQUEST_URI'] ?? '']));
        exit;
    }
    return $user;
}

/** Only allow redirects back into the portal. */
function cms_safe_next(string $next): string
{
    if ($next !== '' && str_starts_with($next, CMS_BASE . '/') && !str_contains($next, '\\') &&!preg_match('/[\r\n]/', $next)) {
        return $next;
    }
    return url('dashboard');
}

require __DIR__ . '/icons.php';
require __DIR__ . '/demo-data.php';
require __DIR__ . '/ui.php';
require __DIR__ . '/layout.php';

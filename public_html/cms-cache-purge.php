<?php
/**
 * Cache purge endpoint for the WMS portal (wms.finedots.in).
 *
 * The WMS edits content in the shared database and clears the content cache directly. The
 * LiteSpeed page cache, however, can only be purged by a response from this site, so after
 * every change the WMS sends a signed POST here. Nothing else is accepted:
 *   - POST only, no cookies or CORS involved, never cached;
 *   - HMAC-SHA256 signature of "purge|<unix time>" with 'cache_purge_secret' from the private
 *     config (private/finedots-cms.php, outside public_html), valid for 5 minutes.
 * Without a configured secret the endpoint answers 404, as if it did not exist.
 */
declare(strict_types=1);

require __DIR__ . '/includes/cms.php';

header('Cache-Control: no-store, private');
header('X-Robots-Tag: noindex, nofollow');

$secret = (string) (fdc_config()['cache_purge_secret'] ?? '');
if (strlen($secret) < 32) {
    http_response_code(404);
    exit;
}
if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit;
}
$ts = (string) ($_POST['ts'] ?? '');
$sig = (string) ($_POST['sig'] ?? '');
if (!preg_match('/^\d{9,11}$/', $ts) || abs(time() - (int) $ts) > 300
    || !hash_equals(hash_hmac('sha256', 'purge|' . $ts, $secret), $sig)) {
    http_response_code(403);
    exit;
}
fdc_cache_flush();
header('X-LiteSpeed-Purge: *', false);
http_response_code(204);

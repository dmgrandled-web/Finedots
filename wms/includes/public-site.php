<?php
/**
 * Links between the WMS (wms.finedots.in) and the public website (www.finedots.in).
 *
 *  - Content lives in the shared database, and media in the website's uploads/cms folder, so
 *    publishing needs no code deployment. includes/cms.php (loaded from PUBLIC_SITE_ROOT_PATH)
 *    clears the website's content cache through the filesystem.
 *  - The website's LiteSpeed page cache belongs to the www.finedots.in virtual host, so a purge
 *    header sent by wms.finedots.in would not reach it. After a change, the WMS calls the
 *    website's signed purge endpoint (public_html/cms-cache-purge.php) instead.
 *  - Rich text is stored with root-relative image paths (/uploads/cms/…), exactly as before the
 *    move. Inside the WMS editors those paths are shown as absolute URLs on PUBLIC_SITE_URL, and
 *    turned back into root-relative paths when saved.
 */

/** Ask the public website to empty its page cache. Runs once per request, at the end. */
function wms_purge_public_site(): void
{
    static $queued = false;
    if ($queued || PHP_SAPI === 'cli') {
        return;
    }
    $queued = true;
    register_shutdown_function('wms_purge_public_site_now');
}

function wms_purge_public_site_now(): bool
{
    $secret = (string) (cms_private_config()['cache_purge_secret'] ?? '');
    if (strlen($secret) < 32 || !function_exists('curl_init')) {
        return false; // not configured: pages refresh when the page cache expires
    }
    $ts = (string) time();
    $ch = curl_init(PUBLIC_SITE_URL . '/cms-cache-purge');
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => http_build_query(['ts' => $ts, 'sig' => hash_hmac('sha256', 'purge|' . $ts, $secret)]),
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_CONNECTTIMEOUT => 3,
        CURLOPT_TIMEOUT => 5,
        CURLOPT_USERAGENT => 'FineDots-WMS',
    ]);
    $ok = curl_exec($ch) !== false && curl_getinfo($ch, CURLINFO_RESPONSE_CODE) === 204;
    if (!$ok) {
        error_log('FineDots WMS: website cache purge failed (HTTP ' . curl_getinfo($ch, CURLINFO_RESPONSE_CODE) . ')');
    }
    curl_close($ch);
    return $ok;
}

/** An image src on the public website → root-relative path, so stored content stays portable. */
function wms_site_relative(string $url): string
{
    $prefix = PUBLIC_SITE_URL . '/';
    return str_starts_with($url, $prefix) ? '/' . substr($url, strlen($prefix)) : $url;
}

/** Rich text for an editor inside the WMS: root-relative image paths become public URLs. */
function wms_html_for_editor(string $html): string
{
    return (string) preg_replace_callback(
        '#(<img\b[^>]*?\bsrc=)(["\'])(/(?!/)[^"\']*)\2#i',
        static fn(array $m): string => $m[1] . $m[2] . e(PUBLIC_SITE_URL) . $m[3] . $m[2],
        $html
    );
}

<?php
/**
 * Latest Instagram posts for the footer grid, cached on the server.
 *
 * The footer used to ask FeedSnap (feedsnap.app) for the feed from every visitor's browser.
 * This endpoint fetches it at most once every 30 minutes for everyone, keeps the last good
 * copy for up to 7 days if FeedSnap is down, lets only one request refresh at a time, and
 * only rewrites the cache file when the feed actually changed. No credentials are involved:
 * the FeedSnap feed is public.
 *
 * GET /instagram-feed  ->  {"posts":[{image_url, permalink, media_type, caption, children}]}
 */

const FD_IG_FEED_ID = 'RRpjPfvt';           // the only feed this endpoint serves (not an open proxy)
const FD_IG_TTL = 1800;                    // refresh at most every 30 minutes
const FD_IG_STALE_MAX = 7 * 86400;         // serve the last good copy for up to 7 days
const FD_IG_RETRY_AFTER = 300;             // after a failed refresh, retry in 5 minutes
const FD_IG_LIMIT = 6;

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$cacheFile = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'finedots_instagram_' . FD_IG_FEED_ID . '.json';

function fd_ig_send(?string $json, int $maxAge): void
{
    if ($json === null) {
        // 200 with an empty list (not an error status), so browsers log no console error;
        // the footer then tries FeedSnap directly, as it did before.
        header('Cache-Control: no-store');
        echo '{"posts":[]}';
        exit;
    }
    header('Cache-Control: public, max-age=' . $maxAge);
    echo $json;
    exit;
}

function fd_ig_fetch(): ?string
{
    $url = 'https://feedsnap.app/api/feed/' . rawurlencode(FD_IG_FEED_ID);
    $body = null;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_MAXREDIRS => 3,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_USERAGENT => 'FineDots-Website/1.0',
            CURLOPT_HTTPHEADER => ['Accept: application/json'],
        ]);
        $res = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $body = is_string($res) && $status >= 200 && $status < 300 ? $res : null;
    } elseif (ini_get('allow_url_fopen')) {
        $ctx = stream_context_create(['http' => ['timeout' => 5, 'header' => "Accept: application/json\r\nUser-Agent: FineDots-Website/1.0\r\n"]]);
        $res = @file_get_contents($url, false, $ctx);
        $body = is_string($res) ? $res : null;
    }
    if ($body === null) {
        return null;
    }
    $data = json_decode($body, true);
    $posts = is_array($data) ? ($data['all_posts'] ?? $data['posts'] ?? null) : null;
    if (!is_array($posts)) {
        return null;
    }
    // Keep only what the footer shows (small JSON, nothing else from the API is passed on).
    $absolute = static fn($u) => is_string($u) && $u !== '' ? (str_starts_with($u, '/') ? 'https://feedsnap.app' . $u : $u) : '';
    $out = [];
    foreach ($posts as $post) {
        if (!is_array($post) || count($out) >= FD_IG_LIMIT) {
            continue;
        }
        $image = $absolute($post['image_url'] ?? ($post['children'][0]['image_url'] ?? ''));
        $link = (string) ($post['permalink'] ?? $post['link_url'] ?? '');
        if ($image === '' || !preg_match('#^https://#i', $link)) {
            continue;
        }
        $out[] = [
            'image_url' => $image,
            'permalink' => $link,
            'media_type' => (string) ($post['media_type'] ?? 'IMAGE'),
            'caption' => mb_substr(trim(preg_replace('/\s+/u', ' ', (string) ($post['caption'] ?? ''))), 0, 90),
        ];
    }
    if (!$out) {
        return null;
    }
    $json = json_encode(['posts' => $out], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    return is_string($json) ? $json : null;
}

$age = is_file($cacheFile) ? time() - (int) filemtime($cacheFile) : PHP_INT_MAX;
if ($age < FD_IG_TTL) {
    $cached = @file_get_contents($cacheFile);
    if (is_string($cached) && $cached !== '') {
        fd_ig_send($cached, 900);
    }
}

// After a failed refresh, wait a few minutes before asking FeedSnap again.
$failFile = $cacheFile . '.fail';
$recentFailure = is_file($failFile) && (int) filemtime($failFile) > time() - FD_IG_RETRY_AFTER;

// One request refreshes; others meanwhile get the last good copy straight away.
$lock = $recentFailure ? null : @fopen($cacheFile . '.lock', 'c');
if ($recentFailure || ($lock && !flock($lock, LOCK_EX | LOCK_NB))) {
    $cached = $age < FD_IG_STALE_MAX ? @file_get_contents($cacheFile) : false;
    fd_ig_send(is_string($cached) && $cached !== '' ? $cached : null, 300);
}

$fresh = fd_ig_fetch();
$cached = $age < PHP_INT_MAX ? @file_get_contents($cacheFile) : false;
if ($fresh !== null) {
    if ($fresh !== $cached) {
        if (@file_put_contents($cacheFile . '.tmp', $fresh) !== false) {
            @rename($cacheFile . '.tmp', $cacheFile);
        }
    } else {
        @touch($cacheFile); // unchanged: the file's time records the last successful refresh
    }
    fd_ig_send($fresh, 900);
}

// FeedSnap unavailable: the last good copy while it is under 7 days old.
@touch($failFile);
fd_ig_send(is_string($cached) && $cached !== '' && $age < FD_IG_STALE_MAX ? $cached : null, 300);

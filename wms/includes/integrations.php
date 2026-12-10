<?php
/**
 * Phase 5 integrations: Google Analytics 4 (Data API), the Zoho Sites blog feed (read-only)
 * and Google Business Profile reviews.
 *
 * Rules:
 *   - Credentials come only from the private configuration outside public_html (or files next
 *     to it). They are never shown, logged, stored in the database or sent anywhere but Google.
 *   - Nothing is reported as connected until a real request has succeeded. Failures show the
 *     actual reason; no number is ever made up or estimated.
 *   - Responses are cached in the private cache folder so normal page loads stay fast, and a
 *     recent failure is remembered for a short time so a Google outage cannot slow every page.
 */

require_once dirname(CMS_ROOT) . '/includes/zoho-blogs.php'; // feed URL and parser shared with the Blogs page

const CMS_INT_TIMEOUT = 10;
const CMS_INT_FAIL_BACKOFF = 120;  // seconds to wait before retrying after a failure
const CMS_GA4_CACHE_TTL = 900;
const CMS_ZOHO_CACHE_TTL = 600;
const CMS_GBP_CACHE_TTL = 900;
const CMS_GOOGLE_TOKEN_URL = 'https://oauth2.googleapis.com/token';
const CMS_GOOGLE_AUTH_URL = 'https://accounts.google.com/o/oauth2/v2/auth';
const CMS_GOOGLE_REVOKE_URL = 'https://oauth2.googleapis.com/revoke';
const CMS_GA4_API = 'https://analyticsdata.googleapis.com/v1beta/';
const CMS_GA4_SCOPE = 'https://www.googleapis.com/auth/analytics.readonly';
const CMS_GBP_SCOPE = 'https://www.googleapis.com/auth/business.manage';
const CMS_GBP_ACCOUNTS_API = 'https://mybusinessaccountmanagement.googleapis.com/v1/';
const CMS_GBP_INFO_API = 'https://mybusinessbusinessinformation.googleapis.com/v1/';
const CMS_GBP_REVIEWS_API = 'https://mybusiness.googleapis.com/v4/';
const CMS_GBP_STARS = ['ONE' => 1, 'TWO' => 2, 'THREE' => 3, 'FOUR' => 4, 'FIVE' => 5];

final class CmsIntegrationError extends RuntimeException
{
}

/* ------------------------------------------------------------------ HTTP -- */

/**
 * Development only: FD_API_MOCK_BASE sends API calls to a local mock server
 * (<base>/<original host><path>). Ignored on the live server, which never runs as CLI.
 */
function cms_api_url(string $url): string
{
    $mock = getenv('FD_API_MOCK_BASE');
    if ($mock === false || $mock === '' || !in_array(PHP_SAPI, ['cli', 'cli-server'], true)) {
        return $url;
    }
    $p = parse_url($url);
    return rtrim($mock, '/') . '/' . ($p['host'] ?? '') . ($p['path'] ?? '') . (isset($p['query']) ? '?' . $p['query'] : '');
}

/** @return array{0:int,1:string} [HTTP status, body] */
function cms_http(string $method, string $url, array $headers = [], ?string $body = null): array
{
    if (!function_exists('curl_init')) {
        throw new CmsIntegrationError('The PHP cURL extension is not available on this server.');
    }
    $ch = curl_init(cms_api_url($url));
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CUSTOMREQUEST => $method,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_TIMEOUT => CMS_INT_TIMEOUT,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_USERAGENT => 'FineDots-CMS/1.0',
    ];
    if ($body !== null) {
        $opts[CURLOPT_POSTFIELDS] = $body;
    }
    curl_setopt_array($ch, $opts);
    $resp = curl_exec($ch);
    $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $err = curl_error($ch);
    curl_close($ch);
    if ($resp === false) {
        throw new CmsIntegrationError('Could not reach ' . parse_url($url, PHP_URL_HOST) . ($err !== '' ? ' (' . $err . ')' : '') . '.');
    }
    return [$status, (string) $resp];
}

/** JSON request; Google error responses become a readable CmsIntegrationError. */
function cms_http_json(string $method, string $url, array $headers = [], ?array $json = null, ?array $form = null): array
{
    $body = null;
    if ($json !== null) {
        $headers[] = 'Content-Type: application/json';
        $body = json_encode($json, JSON_UNESCAPED_SLASHES);
    } elseif ($form !== null) {
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        $body = http_build_query($form);
    }
    $headers[] = 'Accept: application/json';
    [$status, $resp] = cms_http($method, $url, $headers, $body);
    $data = $resp === '' ? [] : json_decode($resp, true);
    if ($status >= 400 || $status === 0) {
        $msg = '';
        if (is_array($data)) {
            $err = $data['error'] ?? null;
            $msg = is_array($err) ? (string) ($err['message'] ?? $err['status'] ?? '') : (string) ($data['error_description'] ?? $err ?? '');
        }
        $msg = trim(preg_replace('/\s+/', ' ', $msg));
        throw new CmsIntegrationError('Google answered HTTP ' . $status . ($msg !== '' ? ': ' . mb_substr($msg, 0, 300) : '.'), $status);
    }
    if (!is_array($data)) {
        throw new CmsIntegrationError('Unexpected response from ' . parse_url($url, PHP_URL_HOST) . '.');
    }
    return $data;
}

/* ------------------------------------------------------- Cache & status -- */

function cms_int_file(string $key): string
{
    return fdc_cache_dir() . DIRECTORY_SEPARATOR . 'int-' . preg_replace('/[^a-z0-9_-]/i', '_', $key) . '.json';
}

function cms_int_get(string $key, int $ttl): ?array
{
    $f = cms_int_file($key);
    if (!is_file($f) || ($ttl > 0 && filemtime($f) <= time() - $ttl)) {
        return null;
    }
    $v = json_decode((string) @file_get_contents($f), true);
    return is_array($v) ? $v : null;
}

function cms_int_put(string $key, array $value): void
{
    $f = cms_int_file($key);
    $tmp = $f . '.' . bin2hex(random_bytes(4));
    if (@file_put_contents($tmp, json_encode($value, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE), LOCK_EX) !== false) {
        @chmod($tmp, 0600);
        @rename($tmp, $f);
    }
}

function cms_int_clear(string $prefix): void
{
    foreach (glob(fdc_cache_dir() . DIRECTORY_SEPARATOR . 'int-' . $prefix . '*.json') ?: [] as $f) {
        @unlink($f);
    }
}

/** Last real result of talking to a service: ['ok' => bool, 'at' => int, 'message' => string]. */
function cms_int_status(string $service): ?array
{
    return cms_int_get('status-' . $service, 0);
}

function cms_int_set_status(string $service, bool $ok, string $message): void
{
    cms_int_put('status-' . $service, ['ok' => $ok, 'at' => time(), 'message' => mb_substr($message, 0, 400)]);
}

/** True while a recent failure should stop us from calling the service again. */
function cms_int_backing_off(string $service): bool
{
    $s = cms_int_status($service);
    return $s !== null && !$s['ok'] && (int) $s['at'] > time() - CMS_INT_FAIL_BACKOFF;
}

/**
 * Connection state for the status chips: [css class, label, detail].
 * Only a successful real request gives 'Connected'.
 */
function cms_int_chip(string $service, string $problem): array
{
    if ($problem !== '') {
        return ['conn-off', 'Not connected', $problem];
    }
    $s = cms_int_status($service);
    if ($s === null) {
        return ['conn-off', 'Not checked yet', 'Settings are in place. Use “Test connection” to check them.'];
    }
    $when = fmt_date(date('Y-m-d H:i:s', (int) $s['at']));
    return $s['ok']
        ? ['conn-ok', 'Connected', 'Last successful check ' . $when . ($s['message'] !== '' ? ' · ' . $s['message'] : '')]
        : ['conn-warn', 'Error', $s['message'] . ' (' . $when . ')'];
}

/* ----------------------------------------------------- Google sign-in -- */

/** A path from the private config must exist and must not be inside public_html. */
function cms_int_private_file(string $path): ?string
{
    if ($path === '' || !is_file($path) || !is_readable($path)) {
        return null;
    }
    $real = realpath($path);
    $docRoot = realpath(dirname(CMS_ROOT));
    if ($real === false || ($docRoot !== false && str_starts_with($real, $docRoot . DIRECTORY_SEPARATOR))) {
        return null;
    }
    return $real;
}

/** OAuth access token for a service-account key file (JWT bearer grant, RS256 via OpenSSL). */
function cms_google_sa_token(string $keyFile, string $scope): string
{
    $cacheKey = 'token-sa-' . substr(hash('sha256', $keyFile . '|' . $scope), 0, 16);
    $cached = cms_int_get($cacheKey, 0);
    if ($cached && (int) ($cached['expires'] ?? 0) > time() + 60) {
        return (string) $cached['token'];
    }
    if (!function_exists('openssl_sign')) {
        throw new CmsIntegrationError('The PHP OpenSSL extension is not available on this server.');
    }
    $key = json_decode((string) @file_get_contents($keyFile), true);
    if (!is_array($key) || ($key['type'] ?? '') !== 'service_account' || empty($key['client_email']) || empty($key['private_key'])) {
        throw new CmsIntegrationError('The service-account key file is not a valid Google service-account JSON key.');
    }
    $b64 = static fn(string $s): string => rtrim(strtr(base64_encode($s), '+/', '-_'), '=');
    $now = time();
    $head = ['alg' => 'RS256', 'typ' => 'JWT'];
    if (!empty($key['private_key_id'])) {
        $head['kid'] = (string) $key['private_key_id'];
    }
    $claims = ['iss' => $key['client_email'], 'scope' => $scope, 'aud' => CMS_GOOGLE_TOKEN_URL, 'iat' => $now, 'exp' => $now + 3600];
    $unsigned = $b64(json_encode($head)) . '.' . $b64(json_encode($claims, JSON_UNESCAPED_SLASHES));
    $pk = openssl_pkey_get_private((string) $key['private_key']);
    if ($pk === false || !openssl_sign($unsigned, $sig, $pk, OPENSSL_ALGO_SHA256)) {
        throw new CmsIntegrationError('The private key in the service-account key file could not be used.');
    }
    $res = cms_http_json('POST', CMS_GOOGLE_TOKEN_URL, [], null, [
        'grant_type' => 'urn:ietf:params:oauth:grant-type:jwt-bearer',
        'assertion' => $unsigned . '.' . $b64($sig),
    ]);
    if (empty($res['access_token'])) {
        throw new CmsIntegrationError('Google did not return an access token for the service account.');
    }
    cms_int_put($cacheKey, ['token' => $res['access_token'], 'expires' => $now + (int) ($res['expires_in'] ?? 3600)]);
    return (string) $res['access_token'];
}

/* ------------------------------------------------- Google Analytics 4 -- */

/** ['property' => digits, 'key' => readable key path] or ['problem' => why not]. */
function cms_ga4_config(): array
{
    $c = cms_private_config();
    $prop = preg_replace('#^properties/#', '', trim((string) ($c['ga4_property_id'] ?? '')));
    $keyPath = trim((string) ($c['ga4_service_account_json'] ?? ''));
    if ($prop === '' && $keyPath === '') {
        return ['problem' => 'Add ga4_property_id and ga4_service_account_json to the private configuration.'];
    }
    if (!ctype_digit($prop)) {
        return ['problem' => 'ga4_property_id must be the numeric GA4 property ID (Admin → Property details), not the G- measurement ID.'];
    }
    if ($keyPath === '') {
        return ['problem' => 'ga4_service_account_json (path to the service-account key file) is missing.'];
    }
    $key = cms_int_private_file($keyPath);
    if ($key === null) {
        return ['problem' => 'The service-account key file was not found or is not readable, or it is inside public_html (it must be in the private folder).'];
    }
    return ['property' => $prop, 'key' => $key];
}

function cms_ga4_problem(): string
{
    return cms_ga4_config()['problem'] ?? '';
}

const CMS_GA4_RANGES = ['today' => 'Today', 'yesterday' => 'Yesterday', '7d' => 'Last 7 days', '30d' => 'Last 30 days', 'month' => 'This month', 'last-month' => 'Last month', 'custom' => 'Custom'];

/** Resolve a range to explicit dates. @return array{0:string,1:string} [start, end] (Y-m-d) */
function cms_ga4_dates(string $range, string $from = '', string $to = ''): array
{
    $d = static fn(string $s): string => date('Y-m-d', strtotime($s));
    switch ($range) {
        case 'today': return [$d('today'), $d('today')];
        case 'yesterday': return [$d('yesterday'), $d('yesterday')];
        case '7d': return [$d('-7 days'), $d('yesterday')];
        case 'month': return [date('Y-m-01'), $d('today')];
        case 'last-month': return [$d('first day of last month'), $d('last day of last month')];
        case 'custom':
            $ok = static fn(string $v): bool => (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && strtotime($v) !== false;
            if ($ok($from) && $ok($to)) {
                [$a, $b] = strcmp($from, $to) <= 0 ? [$from, $to] : [$to, $from];
                $min = '2015-08-14'; // earliest date the Data API accepts
                $a = max($a, $min);
                $b = min($b, $d('today'));
                return [$a, max($a, $b)];
            }
            return [$d('-30 days'), $d('yesterday')];
        default: return [$d('-30 days'), $d('yesterday')];
    }
}

const CMS_GA4_GRAINS = ['daily' => 'date', 'weekly' => 'yearWeek', 'monthly' => 'yearMonth'];
const CMS_GA4_TOTALS = ['totalUsers', 'activeUsers', 'newUsers', 'sessions', 'screenPageViews', 'userEngagementDuration', 'engagementRate', 'keyEvents'];

/**
 * Real GA4 report for a date range. Cached for 15 minutes per range.
 * Throws CmsIntegrationError with Google's reason when it cannot be read.
 */
function cms_ga4_report(string $start, string $end, string $grain = 'daily', bool $refresh = false): array
{
    $cfg = cms_ga4_config();
    if (isset($cfg['problem'])) {
        throw new CmsIntegrationError($cfg['problem']);
    }
    $dim = CMS_GA4_GRAINS[$grain] ?? 'date';
    $cacheKey = 'ga4-' . $cfg['property'] . '-' . $start . '-' . $end . '-' . $dim;
    if (!$refresh && ($hit = cms_int_get($cacheKey, CMS_GA4_CACHE_TTL))) {
        return $hit;
    }
    if (!$refresh && cms_int_backing_off('ga4')) {
        throw new CmsIntegrationError((string) cms_int_status('ga4')['message']);
    }
    try {
        $token = cms_google_sa_token($cfg['key'], CMS_GA4_SCOPE);
        $dr = [['startDate' => $start, 'endDate' => $end]];
        $m = static fn(array $names): array => array_map(static fn($n) => ['name' => $n], $names);
        $byMetric = static fn(string $metric): array => [['metric' => ['metricName' => $metric], 'desc' => true]];
        $url = CMS_GA4_API . 'properties/' . $cfg['property'] . ':batchRunReports';
        $auth = ['Authorization: Bearer ' . $token];
        $a = cms_http_json('POST', $url, $auth, ['requests' => [
            ['dateRanges' => $dr, 'metrics' => $m(CMS_GA4_TOTALS)],
            ['dateRanges' => $dr, 'dimensions' => [['name' => $dim]], 'metrics' => $m(['activeUsers', 'sessions']), 'orderBys' => [['dimension' => ['dimensionName' => $dim]]], 'limit' => 1000],
            ['dateRanges' => $dr, 'dimensions' => [['name' => 'sessionDefaultChannelGroup']], 'metrics' => $m(['sessions']), 'orderBys' => $byMetric('sessions'), 'limit' => 10],
            ['dateRanges' => $dr, 'dimensions' => [['name' => 'pagePath']], 'metrics' => $m(['screenPageViews']), 'orderBys' => $byMetric('screenPageViews'), 'limit' => 10],
            ['dateRanges' => $dr, 'dimensions' => [['name' => 'deviceCategory']], 'metrics' => $m(['activeUsers']), 'orderBys' => $byMetric('activeUsers'), 'limit' => 5],
        ]]);
        $b = cms_http_json('POST', $url, $auth, ['requests' => [
            ['dateRanges' => $dr, 'dimensions' => [['name' => 'country']], 'metrics' => $m(['activeUsers']), 'orderBys' => $byMetric('activeUsers'), 'limit' => 8],
            ['dateRanges' => $dr, 'dimensions' => [['name' => 'eventName']], 'metrics' => $m(['eventCount', 'totalUsers', 'keyEvents']), 'orderBys' => $byMetric('eventCount'), 'limit' => 30],
        ]]);
    } catch (CmsIntegrationError $e) {
        cms_int_set_status('ga4', false, $e->getMessage());
        throw $e;
    }
    $reports = array_merge($a['reports'] ?? [], $b['reports'] ?? []);
    $rows = static function (int $i) use ($reports): array {
        $out = [];
        foreach ($reports[$i]['rows'] ?? [] as $r) {
            $out[] = [
                array_map(static fn($v) => (string) ($v['value'] ?? ''), $r['dimensionValues'] ?? []),
                array_map(static fn($v) => (float) ($v['value'] ?? 0), $r['metricValues'] ?? []),
            ];
        }
        return $out;
    };
    $t = $rows(0)[0][1] ?? array_fill(0, count(CMS_GA4_TOTALS), 0.0);
    $totals = array_combine(CMS_GA4_TOTALS, array_pad(array_slice($t, 0, count(CMS_GA4_TOTALS)), count(CMS_GA4_TOTALS), 0.0));
    $series = [];
    foreach ($rows(1) as [$d, $v]) {
        $series[$d[0]] = [(int) $v[0], (int) $v[1]];
    }
    if ($dim === 'date') { // GA leaves out days without data; show them as real zeros
        for ($ts = strtotime($start); $ts <= strtotime($end); $ts += 86400) {
            $series[date('Ymd', $ts)] ??= [0, 0];
        }
    }
    ksort($series);
    $pairs = static fn(int $i, int $metric = 0): array => array_map(static fn($r) => [$r[0][0], $r[1][$metric]], $rows($i));
    $report = [
        'property' => $cfg['property'], 'start' => $start, 'end' => $end, 'grain' => $grain, 'fetched_at' => time(),
        'totals' => $totals,
        'series' => array_map(null, array_keys($series), array_column($series, 0), array_column($series, 1)),
        'channels' => $pairs(2), 'pages' => $pairs(3), 'devices' => $pairs(4), 'countries' => $pairs(5),
        'events' => array_map(static fn($r) => [$r[0][0], (int) $r[1][0], (int) $r[1][1], (int) $r[1][2]], $rows(6)),
    ];
    cms_int_put($cacheKey, $report);
    cms_int_set_status('ga4', true, 'property ' . $cfg['property']);
    return $report;
}

/** Cheapest real check: today's active users. */
function cms_ga4_test(): string
{
    $r = cms_ga4_report(date('Y-m-d', strtotime('-7 days')), date('Y-m-d'), 'daily', true);
    return 'GA4 property ' . $r['property'] . ' answered: ' . number_format((int) $r['totals']['activeUsers']) . ' active users in the last 7 days.';
}

/** Label for a GA4 time dimension value (20261209, 202649, 202612). */
function cms_ga4_period_label(string $v, string $grain): string
{
    if ($grain === 'monthly' && strlen($v) === 6) {
        return date('M Y', strtotime(substr($v, 0, 4) . '-' . substr($v, 4, 2) . '-01'));
    }
    if ($grain === 'weekly' && strlen($v) === 6) {
        return 'Week ' . (int) substr($v, 4) . ', ' . substr($v, 0, 4);
    }
    return strlen($v) === 8 ? date('j M', strtotime($v)) : $v;
}

/* ---------------------------------------------------- Zoho blog feed -- */

/**
 * Read-only Zoho Sites posts, straight from the public RSS feed the website already uses.
 * ['ok' => bool, 'posts' => [...], 'error' => string, 'at' => int, 'stale' => bool]
 */
function cms_zoho_feed(bool $refresh = false): array
{
    if (!$refresh && ($hit = cms_int_get('zoho-feed', CMS_ZOHO_CACHE_TTL))) {
        return $hit;
    }
    $last = cms_int_get('zoho-feed', 0);
    if (!$refresh && $last && !$last['ok'] && (int) $last['at'] > time() - CMS_INT_FAIL_BACKOFF) {
        return $last;
    }
    $error = '';
    $posts = [];
    $body = fetchZohoUrl(cms_api_url(ZOHO_BLOG_FEED_URL));
    if ($body === null) {
        $error = 'The Zoho Sites feed (' . ZOHO_BLOG_FEED_URL . ') could not be reached.';
    } else {
        $prev = libxml_use_internal_errors(true);
        $valid = simplexml_load_string(preg_replace('/^\xEF\xBB\xBF/', '', trim($body))) !== false;
        libxml_clear_errors();
        libxml_use_internal_errors($prev);
        if (!$valid) {
            $error = 'The Zoho Sites feed answered, but not with a valid RSS feed.';
        } else {
            foreach (parseZohoFeedXml($body) as $p) {
                $posts[] = array_intersect_key($p, array_flip(['slug', 'title', 'link', 'timestamp', 'author', 'excerpt', 'image']));
            }
        }
    }
    if ($error !== '') {
        cms_int_set_status('zoho', false, $error);
        $res = ['ok' => false, 'posts' => $last['posts'] ?? [], 'error' => $error, 'at' => time(), 'stale' => !empty($last['posts'])];
    } else {
        cms_int_set_status('zoho', true, count($posts) . ' post' . (count($posts) === 1 ? '' : 's') . ' in the feed');
        $res = ['ok' => true, 'posts' => $posts, 'error' => '', 'at' => time(), 'stale' => false];
    }
    cms_int_put('zoho-feed', $res);
    return $res;
}

/* --------------------------------------------- Google Business Profile -- */

function cms_gbp_token_file(): string
{
    return cms_private_dir() . DIRECTORY_SEPARATOR . 'gbp-oauth.json';
}

/** OAuth client from the private config, or null. */
function cms_gbp_client(): ?array
{
    $c = cms_private_config();
    $id = trim((string) ($c['gbp_client_id'] ?? ''));
    $secret = trim((string) ($c['gbp_client_secret'] ?? ''));
    return $id !== '' && $secret !== '' ? ['id' => $id, 'secret' => $secret] : null;
}

function cms_gbp_refresh_token(): string
{
    $c = cms_private_config();
    if (!empty($c['gbp_refresh_token'])) {
        return (string) $c['gbp_refresh_token'];
    }
    $f = cms_gbp_token_file();
    $d = is_file($f) ? json_decode((string) @file_get_contents($f), true) : null;
    return is_array($d) ? (string) ($d['refresh_token'] ?? '') : '';
}

/** Where Google sends the owner back after authorising. Must be registered in Google Cloud. */
function cms_gbp_redirect_uri(): string
{
    $c = cms_private_config();
    if (!empty($c['gbp_redirect_uri'])) {
        return (string) $c['gbp_redirect_uri'];
    }
    $https = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    $host = preg_replace('/[^a-z0-9.:\-]/i', '', (string) ($_SERVER['HTTP_HOST'] ?? 'finedots.in'));
    return ($https ? 'https' : 'http') . '://' . $host . url('settings/google-auth');
}

/** Why reviews cannot be read yet ('' when everything needed is in place). */
function cms_gbp_problem(): string
{
    if (!cms_gbp_client()) {
        return 'Add gbp_client_id and gbp_client_secret (a Google Cloud OAuth client) to the private configuration.';
    }
    if (cms_gbp_refresh_token() === '') {
        return 'Not authorised yet. The Business Profile owner or a manager signs in with Google from Settings → Integrations.';
    }
    return '';
}

function cms_gbp_access_token(): string
{
    $cached = cms_int_get('token-gbp', 0);
    if ($cached && (int) ($cached['expires'] ?? 0) > time() + 60) {
        return (string) $cached['token'];
    }
    $client = cms_gbp_client();
    $refresh = cms_gbp_refresh_token();
    if (!$client || $refresh === '') {
        throw new CmsIntegrationError(cms_gbp_problem());
    }
    $res = cms_http_json('POST', CMS_GOOGLE_TOKEN_URL, [], null, [
        'grant_type' => 'refresh_token', 'refresh_token' => $refresh,
        'client_id' => $client['id'], 'client_secret' => $client['secret'],
    ]);
    if (empty($res['access_token'])) {
        throw new CmsIntegrationError('Google did not return an access token. Authorise Google Business Profile again.');
    }
    cms_int_put('token-gbp', ['token' => $res['access_token'], 'expires' => time() + (int) ($res['expires_in'] ?? 3600)]);
    return (string) $res['access_token'];
}

/** Exchange the authorisation code for a refresh token and store it in the private folder. */
function cms_gbp_store_authorisation(string $code): void
{
    $client = cms_gbp_client();
    if (!$client) {
        throw new CmsIntegrationError(cms_gbp_problem());
    }
    $res = cms_http_json('POST', CMS_GOOGLE_TOKEN_URL, [], null, [
        'grant_type' => 'authorization_code', 'code' => $code, 'redirect_uri' => cms_gbp_redirect_uri(),
        'client_id' => $client['id'], 'client_secret' => $client['secret'],
    ]);
    if (empty($res['refresh_token'])) {
        throw new CmsIntegrationError('Google did not return a long-lived token. Remove FineDots CMS access in the Google account (Google Account → Security → third-party connections) and authorise again.');
    }
    if (!str_contains(' ' . (string) ($res['scope'] ?? CMS_GBP_SCOPE) . ' ', ' ' . CMS_GBP_SCOPE . ' ')) {
        throw new CmsIntegrationError('Business Profile access was not granted. Tick the Business Profile permission on the Google consent screen.');
    }
    $f = cms_gbp_token_file();
    if (!is_dir(dirname($f)) || @file_put_contents($f, json_encode(['refresh_token' => $res['refresh_token'], 'created_at' => date('c')]), LOCK_EX) === false) {
        throw new CmsIntegrationError('The authorisation could not be saved: the private folder is not writable.');
    }
    @chmod($f, 0600);
    cms_int_clear('gbp');
    cms_int_clear('token-gbp');
    cms_int_put('token-gbp', ['token' => $res['access_token'] ?? '', 'expires' => time() + (int) ($res['expires_in'] ?? 0)]);
}

/** Revoke and forget the stored authorisation. */
function cms_gbp_disconnect(): void
{
    $refresh = cms_gbp_refresh_token();
    if ($refresh !== '') {
        try {
            cms_http('POST', CMS_GOOGLE_REVOKE_URL, ['Content-Type: application/x-www-form-urlencoded'], http_build_query(['token' => $refresh]));
        } catch (CmsIntegrationError $e) {
            // The local copy is removed anyway; access can also be removed in the Google account.
        }
    }
    @unlink(cms_gbp_token_file());
    cms_int_clear('gbp');
    cms_int_clear('token-gbp');
    cms_int_clear('status-gbp');
}

/** accounts/{a}/locations/{l} from the config, or discovered when the account has exactly one. */
function cms_gbp_location(string $token): array
{
    $cfg = trim((string) (cms_private_config()['gbp_location'] ?? ''));
    if ($cfg !== '') {
        if (!preg_match('#^accounts/\d+/locations/\d+$#', $cfg)) {
            throw new CmsIntegrationError("gbp_location must look like 'accounts/123/locations/456'.");
        }
        return ['name' => $cfg, 'title' => ''];
    }
    if ($hit = cms_int_get('gbp-location', 86400)) {
        return $hit;
    }
    $auth = ['Authorization: Bearer ' . $token];
    $found = [];
    foreach (cms_http_json('GET', CMS_GBP_ACCOUNTS_API . 'accounts?pageSize=20', $auth)['accounts'] ?? [] as $acc) {
        $acct = (string) ($acc['name'] ?? '');
        if (!preg_match('#^accounts/\d+$#', $acct)) {
            continue;
        }
        foreach (cms_http_json('GET', CMS_GBP_INFO_API . $acct . '/locations?readMask=name,title&pageSize=100', $auth)['locations'] ?? [] as $loc) {
            if (preg_match('#^locations/\d+$#', (string) ($loc['name'] ?? ''))) {
                $found[] = ['name' => $acct . '/' . $loc['name'], 'title' => (string) ($loc['title'] ?? '')];
            }
        }
    }
    if (!$found) {
        throw new CmsIntegrationError('The authorised Google account does not manage any Business Profile locations.');
    }
    if (count($found) > 1) {
        throw new CmsIntegrationError("This Google account manages several locations. Set 'gbp_location' in the private configuration to one of: "
            . implode('; ', array_map(static fn($l) => $l['title'] . ' (' . $l['name'] . ')', $found)) . '.');
    }
    cms_int_put('gbp-location', $found[0]);
    return $found[0];
}

/**
 * Reviews read from Google (up to 200, newest first).
 * ['location' => [...], 'average' => float|null, 'total' => int, 'reviews' => [...], 'fetched_at' => int]
 */
function cms_gbp_reviews(bool $refresh = false): array
{
    $problem = cms_gbp_problem();
    if ($problem !== '') {
        throw new CmsIntegrationError($problem);
    }
    if (!$refresh && ($hit = cms_int_get('gbp-reviews', CMS_GBP_CACHE_TTL))) {
        return $hit;
    }
    if (!$refresh && cms_int_backing_off('gbp')) {
        throw new CmsIntegrationError((string) cms_int_status('gbp')['message']);
    }
    try {
        $token = cms_gbp_access_token();
        $loc = cms_gbp_location($token);
        $reviews = [];
        $page = '';
        $avg = null;
        $total = 0;
        for ($i = 0; $i < 4; $i++) {
            $q = ['pageSize' => 50, 'orderBy' => 'updateTime desc'] + ($page !== '' ? ['pageToken' => $page] : []);
            $res = cms_http_json('GET', CMS_GBP_REVIEWS_API . $loc['name'] . '/reviews?' . http_build_query($q), ['Authorization: Bearer ' . $token]);
            $avg = isset($res['averageRating']) ? (float) $res['averageRating'] : $avg;
            $total = (int) ($res['totalReviewCount'] ?? $total);
            foreach ($res['reviews'] ?? [] as $r) {
                if (!preg_match('#^accounts/\d+/locations/\d+/reviews/[A-Za-z0-9_\-]+$#', (string) ($r['name'] ?? ''))) {
                    continue;
                }
                $reviews[] = [
                    'name' => (string) $r['name'],
                    'id' => (string) ($r['reviewId'] ?? basename((string) $r['name'])),
                    'reviewer' => !empty($r['reviewer']['isAnonymous']) ? 'Anonymous' : (string) ($r['reviewer']['displayName'] ?? 'Google user'),
                    'rating' => CMS_GBP_STARS[$r['starRating'] ?? ''] ?? 0,
                    'comment' => (string) ($r['comment'] ?? ''),
                    'created' => (string) ($r['createTime'] ?? ''),
                    'updated' => (string) ($r['updateTime'] ?? ''),
                    'reply' => isset($r['reviewReply']) ? ['comment' => (string) ($r['reviewReply']['comment'] ?? ''), 'updated' => (string) ($r['reviewReply']['updateTime'] ?? '')] : null,
                ];
            }
            $page = (string) ($res['nextPageToken'] ?? '');
            if ($page === '') {
                break;
            }
        }
    } catch (CmsIntegrationError $e) {
        cms_int_set_status('gbp', false, $e->getMessage());
        throw $e;
    }
    $out = ['location' => $loc, 'average' => $avg, 'total' => $total, 'reviews' => $reviews, 'fetched_at' => time()];
    cms_int_put('gbp-reviews', $out);
    cms_int_set_status('gbp', true, $total . ' review' . ($total === 1 ? '' : 's') . ($loc['title'] !== '' ? ' for ' . $loc['title'] : ''));
    return $out;
}

function cms_gbp_find_review(string $name): ?array
{
    foreach (cms_gbp_reviews()['reviews'] as $r) {
        if (hash_equals($r['name'], $name)) {
            return $r;
        }
    }
    return null;
}

/** Post or update the owner's public reply. */
function cms_gbp_reply(string $reviewName, string $comment): void
{
    cms_http_json('PUT', CMS_GBP_REVIEWS_API . $reviewName . '/reply', ['Authorization: Bearer ' . cms_gbp_access_token()], ['comment' => $comment]);
    cms_int_clear('gbp-reviews');
}

function cms_gbp_delete_reply(string $reviewName): void
{
    cms_http_json('DELETE', CMS_GBP_REVIEWS_API . $reviewName . '/reply', ['Authorization: Bearer ' . cms_gbp_access_token()]);
    cms_int_clear('gbp-reviews');
}

/** The customer's own words: Google appends "(Translated by Google)" sections to some comments. */
function cms_gbp_original_text(string $comment): string
{
    if (preg_match('/^\(Original\)\s*(.+)$/s', $comment, $m)) {
        return trim($m[1]);
    }
    return trim((string) preg_split('/\n*\(Translated by Google\)/', $comment)[0]);
}

/**
 * Copy a Google review into Website testimonials as a draft (never published automatically).
 * Returns the testimonial id. Importing the same review twice opens the existing one.
 */
function cms_gbp_import_review(array $r): int
{
    $key = 'gbp:' . $r['id'];
    $existing = db_val('SELECT id FROM cms_reviews WHERE import_key = ?', [$key]);
    if ($existing) {
        return (int) $existing;
    }
    $text = cms_gbp_original_text($r['comment']);
    if ($text === '' || $r['rating'] < 1) {
        throw new CmsIntegrationError('Only reviews with a star rating and written text can become website testimonials.');
    }
    $base = slugify($r['reviewer'] . '-google-review') ?: 'google-review';
    $slug = $base;
    for ($n = 2; db_val('SELECT id FROM cms_reviews WHERE slug = ?', [$slug]); $n++) {
        $slug = $base . '-' . $n;
    }
    $data = [
        'title' => clean_text($r['reviewer'], 120), 'subtitle' => '', 'company' => '', 'designation' => '', 'profile_image' => '',
        'rating' => max(1, min(5, (int) $r['rating'])), 'review_date' => substr($r['created'], 0, 10),
        'text' => clean_multiline($text, 3000), 'genuine' => true, 'slug' => $slug,
    ];
    $id = content_create('review', $data, 'Copied from Google Business Profile');
    db_exec('UPDATE cms_reviews SET import_key = ? WHERE id = ?', [$key, $id]);
    return $id;
}

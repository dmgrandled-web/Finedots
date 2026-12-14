<?php
/**
 * Local stand-in for the Google and Zoho APIs used by the CMS integrations (Phase 5).
 * Development and tests only. Never deploy.
 *
 *   php -S 127.0.0.1:8091 tools/dev-mock-apis.php
 *   FD_API_MOCK_BASE=http://127.0.0.1:8091 php -S 127.0.0.1:8090 ../tools/dev-router.php   (from public_html)
 *
 * The portal only honours FD_API_MOCK_BASE under the CLI / built-in server, never on the live site.
 * MOCK_STATE_DIR (default: system temp) holds mode.txt ("ok", "ga4-denied", "ga4-revoked", "ga4-no-admin", "gbp-denied", "zoho-down", "zoho-migration"),
 * sa-public.pem (to verify the service-account JWT) and the stored review replies.
 */

$dir = getenv('MOCK_STATE_DIR') ?: sys_get_temp_dir() . '/fd-mock-apis';
@mkdir($dir, 0700, true);
$mode = trim((string) @file_get_contents($dir . '/mode.txt')) ?: 'ok';
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$method = $_SERVER['REQUEST_METHOD'];
$body = (string) file_get_contents('php://input');
file_put_contents($dir . '/requests.log', $method . ' ' . $_SERVER['REQUEST_URI'] . "\n", FILE_APPEND);

$json = static function ($data, int $code = 200): void {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
};
$gerr = static fn(int $code, string $status, string $msg) => $json(['error' => ['code' => $code, 'message' => $msg, 'status' => $status]], $code);
$bearer = static function () use ($gerr): string {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
    if (!preg_match('/^Bearer (\S+)$/', $h, $m)) {
        $gerr(401, 'UNAUTHENTICATED', 'Request is missing required authentication credential.');
    }
    return $m[1];
};
$b64d = static fn(string $s): string => base64_decode(strtr($s, '-_', '+/') . str_repeat('=', (4 - strlen($s) % 4) % 4));

// ---- OAuth token endpoint
if ($path === '/oauth2.googleapis.com/token' && $method === 'POST') {
    parse_str($body, $f);
    $grant = $f['grant_type'] ?? '';
    if ($grant === 'urn:ietf:params:oauth:grant-type:jwt-bearer') {
        $parts = explode('.', (string) ($f['assertion'] ?? ''));
        $pub = @file_get_contents($dir . '/sa-public.pem');
        if (count($parts) !== 3 || !$pub || openssl_verify($parts[0] . '.' . $parts[1], $b64d($parts[2]), $pub, OPENSSL_ALGO_SHA256) !== 1) {
            $json(['error' => 'invalid_grant', 'error_description' => 'Invalid JWT Signature.'], 400);
        }
        $claims = json_decode($b64d($parts[1]), true);
        if (($claims['aud'] ?? '') !== 'https://oauth2.googleapis.com/token' || ($claims['exp'] ?? 0) < time()) {
            $json(['error' => 'invalid_grant', 'error_description' => 'Bad audience or expired.'], 400);
        }
        $json(['access_token' => 'ya29.sa-' . md5($claims['scope']), 'expires_in' => 3599, 'token_type' => 'Bearer']);
    }
    if ($grant === 'authorization_code' && ($f['code'] ?? '') === 'ga4-code') {
        // GA4 sign-in: PKCE verifier and the registered redirect URI are required.
        if (strlen((string) ($f['code_verifier'] ?? '')) < 43 || !str_ends_with((string) ($f['redirect_uri'] ?? ''), '/settings/ga4-oauth.php') || ($f['client_secret'] ?? '') === '') {
            $json(['error' => 'invalid_grant', 'error_description' => 'Bad Request'], 400);
        }
        $json(['access_token' => 'ya29.ga4user', 'refresh_token' => '1//ga4-refresh', 'expires_in' => 3599, 'scope' => 'https://www.googleapis.com/auth/analytics.readonly', 'token_type' => 'Bearer']);
    }
    if ($grant === 'authorization_code') {
        if (($f['code'] ?? '') !== 'good-code' || ($f['client_id'] ?? '') === '' || ($f['client_secret'] ?? '') === '') {
            $json(['error' => 'invalid_grant', 'error_description' => 'Bad Request'], 400);
        }
        $json(['access_token' => 'ya29.user', 'refresh_token' => '1//refresh-test', 'expires_in' => 3599, 'scope' => 'https://www.googleapis.com/auth/business.manage', 'token_type' => 'Bearer']);
    }
    if ($grant === 'refresh_token' && ($f['refresh_token'] ?? '') === '1//ga4-refresh') {
        if ($mode === 'ga4-revoked') {
            $json(['error' => 'invalid_grant', 'error_description' => 'Token has been expired or revoked.'], 400);
        }
        $json(['access_token' => 'ya29.ga4user', 'expires_in' => 3599, 'token_type' => 'Bearer']);
    }
    if ($grant === 'refresh_token') {
        if (($f['refresh_token'] ?? '') !== '1//refresh-test') {
            $json(['error' => 'invalid_grant', 'error_description' => 'Token has been expired or revoked.'], 400);
        }
        $json(['access_token' => 'ya29.user', 'expires_in' => 3599, 'token_type' => 'Bearer']);
    }
    $json(['error' => 'unsupported_grant_type'], 400);
}
if ($path === '/oauth2.googleapis.com/revoke') {
    file_put_contents($dir . '/revoked.txt', $body);
    $json([]);
}

// ---- GA4 Admin API (property list for the connected Google account)
if ($path === '/analyticsadmin.googleapis.com/v1beta/accountSummaries') {
    $bearer();
    if ($mode === 'ga4-no-admin') {
        $gerr(403, 'PERMISSION_DENIED', 'Google Analytics Admin API has not been used in project 123 before or it is disabled.');
    }
    $json(['accountSummaries' => [
        ['name' => 'accountSummaries/9001', 'account' => 'accounts/9001', 'displayName' => 'FineDots', 'propertySummaries' => [
            ['property' => 'properties/412345678', 'displayName' => 'finedots.in - GA4', 'propertyType' => 'PROPERTY_TYPE_ORDINARY', 'parent' => 'accounts/9001'],
            ['property' => 'properties/498765432', 'displayName' => 'Old test site', 'propertyType' => 'PROPERTY_TYPE_ORDINARY', 'parent' => 'accounts/9001'],
        ]],
    ]]);
}

// ---- GA4 Data API
if (preg_match('#^/analyticsdata\.googleapis\.com/v1beta/properties/(\d+):batchRunReports$#', $path, $m)) {
    $bearer();
    if ($mode === 'ga4-denied') {
        $gerr(403, 'PERMISSION_DENIED', 'User does not have sufficient permissions for this property.');
    }
    $req = json_decode($body, true);
    $reports = [];
    foreach ($req['requests'] as $r) {
        $dims = array_column($r['dimensions'] ?? [], 'name');
        $mets = array_column($r['metrics'], 'name');
        $rows = [];
        $mv = static fn(array $vals) => array_map(static fn($v) => ['value' => (string) $v], $vals);
        $dv = static fn(array $vals) => array_map(static fn($v) => ['value' => (string) $v], $vals);
        if (!$dims) {
            $rows[] = ['metricValues' => $mv([1234, 1100, 870, 1650, 4321, 158400, 0.6123, 37])];
        } elseif ($dims[0] === 'date') {
            $s = strtotime($r['dateRanges'][0]['startDate']);
            $e = strtotime($r['dateRanges'][0]['endDate']);
            for ($t = $s, $i = 0; $t <= $e; $t += 86400, $i++) {
                if ($i === 2) {
                    continue; // GA leaves out days without data
                }
                $rows[] = ['dimensionValues' => $dv([date('Ymd', $t)]), 'metricValues' => $mv([30 + ($i * 7) % 25, 40 + ($i * 11) % 30])];
            }
        } elseif ($dims[0] === 'yearWeek' || $dims[0] === 'yearMonth') {
            $rows[] = ['dimensionValues' => $dv([$dims[0] === 'yearWeek' ? '202648' : '202611']), 'metricValues' => $mv([300, 420])];
            $rows[] = ['dimensionValues' => $dv([$dims[0] === 'yearWeek' ? '202649' : '202612']), 'metricValues' => $mv([350, 470])];
        } else {
            $sets = [
                'sessionDefaultChannelGroup' => [['Organic Search', 800], ['Direct', 500], ['Referral', 200], ['Organic Social', 150]],
                'pagePath' => [['/', 2100], ['/products.php', 900], ['/contact.php', 300]],
                'deviceCategory' => [['desktop', 700], ['mobile', 380], ['tablet', 20]],
                'country' => [['India', 1000], ['United Arab Emirates', 60], ['(not set)', 5]],
                'eventName' => [['page_view', 4321, 1100, 0], ['session_start', 1650, 1100, 0], ['file_download', 42, 30, 0], ['generate_lead', 9, 9, 9]],
            ];
            foreach ($sets[$dims[0]] ?? [] as $row) {
                $rows[] = ['dimensionValues' => $dv([$row[0]]), 'metricValues' => $mv(array_slice($row, 1, count($mets)))];
            }
        }
        $reports[] = ['dimensionHeaders' => array_map(static fn($d) => ['name' => $d], $dims), 'metricHeaders' => array_map(static fn($n) => ['name' => $n, 'type' => 'TYPE_INTEGER'], $mets), 'rows' => $rows, 'rowCount' => count($rows), 'kind' => 'analyticsData#runReport'];
    }
    $json(['reports' => $reports, 'kind' => 'analyticsData#batchRunReports']);
}

// ---- Google Business Profile
if (str_starts_with($path, '/mybusiness')) {
    if ($bearer() !== 'ya29.user') {
        $gerr(401, 'UNAUTHENTICATED', 'Invalid credentials');
    }
    if ($mode === 'gbp-denied') {
        $gerr(403, 'PERMISSION_DENIED', 'Google My Business API has not been used in project 123 before or it is disabled.');
    }
}
if ($path === '/mybusinessaccountmanagement.googleapis.com/v1/accounts') {
    $json(['accounts' => [['name' => 'accounts/111', 'accountName' => 'FineDots', 'type' => 'PERSONAL']]]);
}
if ($path === '/mybusinessbusinessinformation.googleapis.com/v1/accounts/111/locations') {
    $json(['locations' => [['name' => 'locations/222', 'title' => 'FineDots Visual Technology']]]);
}
$repliesFile = $dir . '/replies.json';
$replies = json_decode((string) @file_get_contents($repliesFile), true) ?: ['r1' => ['comment' => 'Thank you!', 'updateTime' => '2026-11-02T10:00:00Z']];
if ($path === '/mybusiness.googleapis.com/v4/accounts/111/locations/222/reviews' && $method === 'GET') {
    $all = [
        ['reviewId' => 'r1', 'name' => 'accounts/111/locations/222/reviews/r1', 'reviewer' => ['displayName' => 'Asha Menon'], 'starRating' => 'FIVE', 'comment' => 'Excellent LED wall installation, on time and very professional.', 'createTime' => '2026-11-01T09:00:00Z', 'updateTime' => '2026-11-01T09:00:00Z'],
        ['reviewId' => 'r2', 'name' => 'accounts/111/locations/222/reviews/r2', 'reviewer' => ['displayName' => 'Ravi K'], 'starRating' => 'FOUR', 'comment' => "Good support team.\n\n(Translated by Google)\nGood support team.", 'createTime' => '2026-10-15T12:00:00Z', 'updateTime' => '2026-10-15T12:00:00Z'],
        ['reviewId' => 'r3', 'name' => 'accounts/111/locations/222/reviews/r3', 'reviewer' => ['isAnonymous' => true], 'starRating' => 'THREE', 'createTime' => '2026-09-01T08:00:00Z', 'updateTime' => '2026-09-01T08:00:00Z'],
    ];
    foreach ($all as &$r) {
        if (isset($replies[$r['reviewId']])) {
            $r['reviewReply'] = $replies[$r['reviewId']];
        }
    }
    $json(['reviews' => $all, 'averageRating' => 4.0, 'totalReviewCount' => 3]);
}
if (preg_match('#^/mybusiness\.googleapis\.com/v4/accounts/111/locations/222/reviews/(\w+)/reply$#', $path, $m)) {
    if ($method === 'PUT') {
        $replies[$m[1]] = ['comment' => json_decode($body, true)['comment'] ?? '', 'updateTime' => gmdate('Y-m-d\TH:i:s\Z')];
        file_put_contents($repliesFile, json_encode($replies));
        $json($replies[$m[1]]);
    }
    if ($method === 'DELETE') {
        unset($replies[$m[1]]);
        file_put_contents($repliesFile, json_encode($replies));
        $json([]);
    }
}

// ---- Zoho Sites blog migration fixture (mode "zoho-migration"): a richer feed, article pages,
// listing pages and real images, to test tools/cms-migrate-zoho-blogs.php without reaching Zoho.
if ($mode === 'zoho-migration' && str_starts_with($path, '/finedots.zohosites.in/')) {
    $z = 'https://finedots.zohosites.in';
    $posts = [
        'led-walls-for-retail' => ['LED walls for retail', 'Mon, 01 Dec 2026 10:00:00 +0530', 'Priya Raman', ['Retail', 'Indoor LED'],
            'How retail brands use LED walls to draw shoppers in.',
            '<p>Retail brands use <strong>LED video walls</strong> to <em>draw shoppers</em> into the store.</p><h2>Why LED</h2><p>Brightness and seamless joins.</p>'
            . '<p><img src="' . $z . '/images/retail-wall.jpg" alt="LED wall in a mall"></p><ul><li>High brightness</li><li>Long life</li></ul>'
            . '<p>Read also <a href="' . $z . '/blogs/post/choosing-pixel-pitch">choosing pixel pitch</a>.</p><table><tr><td>Pitch</td><td>2.5 mm</td></tr></table>'],
        'choosing-pixel-pitch' => ['Choosing pixel pitch', 'Fri, 14 Nov 2026 10:00:00 +0530', 'FineDots Team', ['Guides'],
            'A short guide to pixel pitch.',
            '<p>Pixel pitch is the distance between LEDs. Smaller pitch means closer viewing.</p><p><img src="' . $z . '/images/pitch.png"></p><blockquote>Rule of thumb: 1 mm per metre.</blockquote>'],
        'led-tamil-guide' => ['எல்இடி திரை வழிகாட்டி', 'Mon, 03 Nov 2026 09:30:00 +0530', 'Priya Raman', ['Guides'],
            'எல்இடி திரைகள் பற்றிய சுருக்கமான வழிகாட்டி.',
            '<p>எல்இடி திரைகள் கடைகளிலும் அரங்குகளிலும் பயன்படுத்தப்படுகின்றன.</p><h2>நன்மைகள்</h2><p>அதிக ஒளிர்வு மற்றும் நீண்ட ஆயுள்.</p>'],
    ];
    if ($path === '/finedots.zohosites.in/blogs/feed') {
        header('Content-Type: application/rss+xml; charset=UTF-8');
        echo '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:content="http://purl.org/rss/1.0/modules/content/"><channel><title>FineDots</title>';
        foreach ($posts as $slug => [$title, $date, $author, $cats, $desc, $html]) {
            echo '<item><title>' . htmlspecialchars($title) . '</title><link>' . $z . '/blogs/post/' . $slug . '</link><guid>' . $z . '/blogs/post/' . $slug . '</guid><pubDate>' . $date . '</pubDate><dc:creator>' . htmlspecialchars($author) . '</dc:creator>';
            foreach ($cats as $c) {
                echo '<category>' . htmlspecialchars($c) . '</category>';
            }
            echo '<description>' . htmlspecialchars($desc) . '</description><content:encoded><![CDATA[' . $html . ']]></content:encoded></item>';
        }
        echo '</channel></rss>';
        exit;
    }
    if ($path === '/finedots.zohosites.in/blogs') {
        $page = (int) ($_GET['page'] ?? 1);
        header('Content-Type: text/html; charset=UTF-8');
        echo $page === 1 ? '<a href="/blogs/post/led-walls-for-retail">1</a><a href="/blogs/post/choosing-pixel-pitch">2</a>'
            : ($page === 2 ? '<a href="/blogs/post/led-tamil-guide">3</a><a href="/blogs/post/old-summary-only-post">4</a>' : '');
        exit;
    }
    if (preg_match('#^/finedots\.zohosites\.in/blogs/post/([a-z0-9-]+)$#', $path, $m)) {
        header('Content-Type: text/html; charset=UTF-8');
        $p = $posts[$m[1]] ?? ($m[1] === 'old-summary-only-post' ? ['An older article', 'Mon, 02 Jun 2025 10:00:00 +0530', 'FineDots Team', [], 'Only a summary is public.', ''] : null);
        if (!$p) {
            http_response_code(404);
            exit;
        }
        $img = $m[1] === 'led-walls-for-retail' ? $z . '/images/retail-cover.png' : '';
        echo '<html><head><title>' . htmlspecialchars($p[0]) . ($m[1] === 'led-walls-for-retail' ? ' | LED Walls for Retail Stores' : ' | FineDots Blog') . '</title>'
            . '<meta name="description" content="' . htmlspecialchars($p[4] . ' (meta)') . '">'
            . ($img ? '<meta property="og:image" content="' . $img . '">' : '')
            . '<meta property="article:published_time" content="' . date('c', strtotime($p[1])) . '"><meta property="article:modified_time" content="' . date('c', strtotime($p[1]) + 86400) . '">'
            . '<script type="application/ld+json">' . json_encode(['@type' => 'BlogPosting', 'headline' => $p[0], 'author' => ['@type' => 'Person', 'name' => $p[2], 'image' => $z . '/images/author-' . substr(md5($p[2]), 0, 8) . '.png'], 'keywords' => 'led display, signage', 'articleBody' => strip_tags($p[5])], JSON_UNESCAPED_UNICODE) . '</script>'
            . '</head><body><p>' . htmlspecialchars($p[4]) . '</p></body></html>';
        exit;
    }
    if (preg_match('#^/finedots\.zohosites\.in/images/([a-z0-9-]+)\.(png|jpg)$#', $path, $m)) {
        $w = str_starts_with($m[1], 'author') ? 200 : 1600;
        $h = str_starts_with($m[1], 'author') ? 200 : 900;
        $im = imagecreatetruecolor($w, $h);
        $c = hexdec(substr(md5($m[1]), 0, 6));
        imagefilledrectangle($im, 0, 0, $w, $h, imagecolorallocate($im, ($c >> 16) & 255, ($c >> 8) & 255, $c & 255));
        imagefilledellipse($im, intdiv($w, 2), intdiv($h, 2), intdiv($h, 2), intdiv($h, 2), imagecolorallocate($im, 255, 255, 255));
        header('Content-Type: image/' . ($m[2] === 'jpg' ? 'jpeg' : 'png'));
        $m[2] === 'jpg' ? imagejpeg($im, null, 85) : imagepng($im);
        exit;
    }
    http_response_code(404);
    exit;
}

// ---- Zoho Sites feed
if ($path === '/finedots.zohosites.in/blogs/feed') {
    if ($mode === 'zoho-down') {
        http_response_code(503);
        exit;
    }
    header('Content-Type: application/rss+xml');
    echo '<?xml version="1.0" encoding="UTF-8"?><rss version="2.0" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:content="http://purl.org/rss/1.0/modules/content/"><channel><title>FineDots</title>'
        . '<item><title>LED walls for retail</title><link>https://finedots.zohosites.in/blogs/post/led-walls-for-retail</link><pubDate>Mon, 01 Dec 2026 10:00:00 +0530</pubDate><dc:creator>FineDots Team</dc:creator><description>How retail brands use LED walls.</description><content:encoded><![CDATA[<p><img src="https://finedots.zohosites.in/x.jpg">Body text</p>]]></content:encoded></item>'
        . '<item><title>Choosing pixel pitch</title><link>https://finedots.zohosites.in/blogs/post/choosing-pixel-pitch</link><pubDate>Fri, 14 Nov 2026 10:00:00 +0530</pubDate><dc:creator>FineDots Team</dc:creator><description>A short guide.</description><content:encoded><![CDATA[<p>Guide</p>]]></content:encoded></item>'
        . '</channel></rss>';
    exit;
}

$gerr(404, 'NOT_FOUND', 'Mock: no route for ' . $method . ' ' . $path);

<?php
/**
 * Live Zoho Sites blog feed sync helper.
 * Fetches, parses, sanitizes, and caches posts from https://finedots.zohosites.in/blogs/feed
 * so new or deleted posts on Zoho Sites automatically reflect on the PHP site.
 */

const ZOHO_BLOG_FEED_URL = 'https://finedots.zohosites.in/blogs/feed';
const ZOHO_BLOG_BASE_URL = 'https://finedots.zohosites.in';
const ZOHO_BLOG_CACHE_TTL = 900; // seconds; a fresh copy is fetched at most every 15 minutes
const ZOHO_BLOG_AUTHOR_CACHE_TTL = 86400; // seconds; author name/photo rarely change
const ZOHO_BLOG_RETRY_AFTER = 300; // seconds to wait before retrying Zoho after a failed fetch
const ZOHO_BLOG_FORCE_REFRESH_MIN = 60; // ?refresh=1 fetches again at most once a minute

/**
 * Fetch a raw response from a URL using cURL, PHP streams, or Windows TLS fallback.
 */
function fetchZohoUrl(string $url): ?string
{
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT => 5,
            CURLOPT_CONNECTTIMEOUT => 3,
            CURLOPT_USERAGENT => 'FineDots-BlogSync/1.0',
        ]);
        $body = curl_exec($ch);
        $status = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if (is_string($body) && $body !== '' && $status >= 200 && $status < 400) {
            return $body;
        }
    }

    if (ini_get('allow_url_fopen') && in_array('https', stream_get_wrappers(), true)) {
        $ctx = stream_context_create([
            'http' => [
                'method' => 'GET',
                'timeout' => 5,
                'header' => "User-Agent: FineDots-BlogSync/1.0\r\n",
            ],
        ]);
        $body = @file_get_contents($url, false, $ctx);
        if (is_string($body) && $body !== '') {
            return $body;
        }
    }

    // Fallback for Windows PHP installs without the cURL or OpenSSL extensions.
    if (stripos(PHP_OS_FAMILY, 'Windows') === 0 && function_exists('shell_exec')) {
        $cmd = 'curl.exe --fail --silent --show-error --location --max-time 8 --connect-timeout 5'
            . ' --user-agent ' . escapeshellarg('FineDots-BlogSync/1.0')
            . ' ' . escapeshellarg($url) . ' 2>NUL';
        $body = @shell_exec($cmd);
        if (is_string($body) && $body !== '') {
            return $body;
        }
    }

    return null;
}

/**
 * Normalize relative Zoho asset/page URLs to absolute URLs on finedots.zohosites.in.
 */
function absolutizeZohoUrl(string $url): string
{
    $url = trim($url);
    if ($url === '' || preg_match('#^(?:https?:)?//#i', $url) || str_starts_with($url, 'data:')) {
        return $url;
    }
    return ZOHO_BLOG_BASE_URL . (str_starts_with($url, '/') ? $url : '/' . $url);
}

/**
 * Clean Zoho Sites inline WYSIWYG HTML so it inherits FineDots editorial styling cleanly.
 */
function cleanZohoPostHtml(string $html): string
{
    $html = preg_replace('#<style\b[^>]*>.*?</style>#is', '', $html);
    $html = preg_replace('/(?:\x{00A0}|&nbsp;){2,}/u', ' ', $html);

    // Strip inline font/color/layout styles and Zoho editor attributes
    $html = preg_replace('/\s+data-(?:element-id|element-type|editor|equal-column|divider-border-color)="[^"]*"/i', '', $html);
    $html = preg_replace('/\s+style="[^"]*"/i', '', $html);

    // Absolutize relative src/href attributes
    $html = preg_replace_callback(
        '/\b(src|href)="([^"]+)"/i',
        static fn(array $m): string => $m[1] . '="' . htmlspecialchars(absolutizeZohoUrl($m[2]), ENT_QUOTES, 'UTF-8') . '"',
        $html
    );

    // Remove empty spacer headings/paragraphs/divs left by Zoho editor
    $html = preg_replace('#<(h[1-6]|p|div)\b[^>]*>(?:\s|<br\s*/?>|<span>\s*(?:<br\s*/?>)?\s*</span>)*</\1>#is', '', $html);

    return trim($html);
}

/**
 * Parse Zoho Sites RSS 2.0 XML into normalized post arrays.
 *
 * @return array<int, array<string, mixed>>
 */
function parseZohoFeedXml(string $xmlString): array
{
    $xmlString = preg_replace('/^\xEF\xBB\xBF/', '', trim($xmlString));
    $prevUseErrors = libxml_use_internal_errors(true);
    $xml = simplexml_load_string($xmlString, 'SimpleXMLElement', LIBXML_NOCDATA);
    libxml_clear_errors();
    libxml_use_internal_errors($prevUseErrors);

    if (!$xml || !isset($xml->channel->item)) {
        return [];
    }

    $posts = [];
    foreach ($xml->channel->item as $item) {
        $title = trim(html_entity_decode((string) $item->title, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        $link = trim((string) $item->link);
        $pubDate = trim((string) $item->pubDate);
        $rawDesc = trim(strip_tags(html_entity_decode((string) $item->description, ENT_QUOTES | ENT_HTML5, 'UTF-8')));

        $contentNs = $item->children('http://purl.org/rss/1.0/modules/content/');
        $rawContent = isset($contentNs->encoded) ? (string) $contentNs->encoded : '';
        $dcNs = $item->children('http://purl.org/dc/elements/1.1/');
        $author = trim((string) $dcNs->creator);
        if ($author === '') {
            $author = trim((string) $item->author);
        }

        // Extract first image from content for the card/hero banner
        $image = '';
        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $rawContent, $imgMatch)) {
            $image = absolutizeZohoUrl(html_entity_decode($imgMatch[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        }

        // Derive clean URL slug from Zoho post link
        $path = (string) parse_url($link, PHP_URL_PATH);
        $slug = trim((string) basename($path));
        if ($slug === '' || $slug === 'post') {
            $slug = substr(md5($link !== '' ? $link : $title), 0, 10);
        }

        $cleanHtml = cleanZohoPostHtml($rawContent);
        $plainText = trim(preg_replace('/\s+/', ' ', strip_tags($cleanHtml)));
        $wordCount = str_word_count($plainText);
        $readMinutes = max(1, (int) ceil($wordCount / 200));

        $excerpt = $rawDesc !== '' ? $rawDesc : $plainText;
        $strLen = function_exists('mb_strlen') ? mb_strlen($excerpt) : strlen($excerpt);
        if ($strLen > 180) {
            $excerpt = rtrim(function_exists('mb_substr') ? mb_substr($excerpt, 0, 177) : substr($excerpt, 0, 177)) . '...';
        }

        $timestamp = $pubDate !== '' ? strtotime($pubDate) : false;

        $posts[] = [
            'slug' => $slug,
            'title' => $title !== '' ? $title : 'Untitled Post',
            'link' => $link,
            'pub_date' => $pubDate,
            'timestamp' => $timestamp ?: 0,
            'formatted_date' => $timestamp ? date('M d, Y', $timestamp) : '',
            'read_time' => $readMinutes . ' Min Read',
            'author' => $author,
            'author_image' => '',
            'excerpt' => $excerpt,
            'image' => $image,
            'content_html' => $cleanHtml,
        ];
    }

    usort($posts, static fn(array $a, array $b): int => $b['timestamp'] <=> $a['timestamp']);
    return $posts;
}

/**
 * Extract an image URL from a JSON-LD ImageObject or URL value.
 */
function zohoAuthorImageUrl($image): string
{
    if (is_string($image)) {
        return trim($image);
    }

    if (!is_array($image)) {
        return '';
    }

    foreach (['url', 'contentUrl'] as $key) {
        if (isset($image[$key]) && is_string($image[$key]) && trim($image[$key]) !== '') {
            return trim($image[$key]);
        }
    }

    foreach ($image as $nestedImage) {
        $url = zohoAuthorImageUrl($nestedImage);
        if ($url !== '') {
            return $url;
        }
    }

    return '';
}

/**
 * Extract the credited author from a Zoho BlogPosting JSON-LD object.
 *
 * @return array{name: string, image: string, profile_url: string}
 */
function zohoAuthorFromSchema(array $schema): array
{
    $author = $schema['author'] ?? null;
    if (is_array($author) && isset($author[0])) {
        foreach ($author as $authorEntry) {
            if (is_array($authorEntry)) {
                $details = zohoAuthorFromSchema(['author' => $authorEntry]);
                if ($details['name'] !== '' || $details['image'] !== '') {
                    return $details;
                }
            }
        }
    } elseif (is_array($author)) {
        $name = isset($author['name']) && is_string($author['name']) ? trim($author['name']) : '';
        $profileUrl = isset($author['url']) && is_string($author['url']) ? trim($author['url']) : '';
        $image = zohoAuthorImageUrl($author['image'] ?? '');
        if ($name !== '' || $image !== '' || $profileUrl !== '') {
            return ['name' => $name, 'image' => $image, 'profile_url' => $profileUrl];
        }
    } elseif (is_string($author) && trim($author) !== '') {
        return ['name' => trim($author), 'image' => '', 'profile_url' => ''];
    }

    $graph = $schema['@graph'] ?? null;
    if (is_array($graph)) {
        foreach ($graph as $node) {
            if (is_array($node)) {
                $details = zohoAuthorFromSchema($node);
                if ($details['name'] !== '' || $details['image'] !== '') {
                    return $details;
                }
            }
        }
    }

    return ['name' => '', 'image' => '', 'profile_url' => ''];
}

/**
 * Read the author metadata embedded in a public Zoho Sites article page.
 *
 * @return array{name: string, image: string, profile_url: string}
 */
function parseZohoArticleAuthor(string $html): array
{
    if (preg_match_all(
        '#<script\b[^>]*type=["\']application/ld\+json["\'][^>]*>(.*?)</script\s*>#is',
        $html,
        $matches
    )) {
        foreach ($matches[1] as $json) {
            $schema = json_decode(trim($json), true);
            if (!is_array($schema)) {
                continue;
            }

            $schemas = isset($schema[0]) && is_array($schema[0]) ? $schema : [$schema];
            foreach ($schemas as $schemaNode) {
                if (is_array($schemaNode)) {
                    $author = zohoAuthorFromSchema($schemaNode);
                    if ($author['name'] !== '' || $author['image'] !== '') {
                        return $author;
                    }
                }
            }
        }
    }

    $author = ['name' => '', 'image' => '', 'profile_url' => ''];
    if (preg_match(
        '#<span\b[^>]*class=["\'][^"\']*\btheme-blog-author\b[^"\']*["\'][^>]*>.*?<a\b[^>]*href=["\']([^"\']+)["\'][^>]*>(.*?)</a>#is',
        $html,
        $matches
    )) {
        $author['profile_url'] = html_entity_decode($matches[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $author['name'] = trim(html_entity_decode(strip_tags($matches[2]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }

    return $author;
}

/**
 * Read an uploaded author photo from the Zoho author profile page, if present.
 */
function parseZohoAuthorProfileImage(string $html): string
{
    if (!preg_match(
        '#<div\b[^>]*class=["\'][^"\']*\btheme-blog-author-img\b[^"\']*["\'][^>]*>(.*?)</div>#is',
        $html,
        $avatar
    )) {
        return '';
    }

    if (!preg_match('/<img\b[^>]*\bsrc=["\']([^"\']+)["\']/i', $avatar[1], $image)) {
        return '';
    }

    return html_entity_decode($image[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/**
 * Restrict server-side metadata requests to public Zoho Sites pages.
 */
function normalizeZohoPageUrl(string $url): ?string
{
    $url = absolutizeZohoUrl($url);
    $parts = parse_url($url);
    $baseHost = (string) parse_url(ZOHO_BLOG_BASE_URL, PHP_URL_HOST);

    if (!is_array($parts)
        || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
        || strtolower((string) ($parts['host'] ?? '')) !== strtolower($baseHost)
    ) {
        return null;
    }

    return $url;
}

/**
 * Accept HTTPS profile images only; relative Zoho image paths are normalized first.
 */
function normalizeZohoAuthorImage(string $url): string
{
    $url = absolutizeZohoUrl(html_entity_decode(trim($url), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    $parts = parse_url($url);

    if (!is_array($parts)
        || strtolower((string) ($parts['scheme'] ?? '')) !== 'https'
        || empty($parts['host'])
    ) {
        return '';
    }

    return $url;
}

/**
 * Retrieve current author metadata from Zoho and cache it briefly per article.
 *
 * @return array{name: string, image: string}
 */
function getZohoBlogAuthorDetails(array $post): array
{
    $fallbackName = isset($post['author']) && is_string($post['author']) ? trim($post['author']) : '';
    $fallbackImage = isset($post['author_image']) && is_string($post['author_image'])
        ? normalizeZohoAuthorImage($post['author_image'])
        : '';
    $postUrl = isset($post['link']) && is_string($post['link']) ? normalizeZohoPageUrl($post['link']) : null;

    if ($postUrl === null) {
        error_log('FineDots blog author lookup skipped: invalid Zoho post URL for slug ' . ($post['slug'] ?? 'unknown'));
        return ['name' => $fallbackName, 'image' => $fallbackImage];
    }

    $cacheFile = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR
        . 'finedots_zoho_author_' . hash('sha256', $postUrl) . '.json';
    if (is_file($cacheFile) && (time() - filemtime($cacheFile)) < ZOHO_BLOG_AUTHOR_CACHE_TTL) {
        $cached = json_decode((string) @file_get_contents($cacheFile), true);
        if (is_array($cached)) {
            return [
                'name' => isset($cached['name']) && is_string($cached['name']) ? trim($cached['name']) : $fallbackName,
                'image' => isset($cached['image']) && is_string($cached['image'])
                    ? normalizeZohoAuthorImage($cached['image'])
                    : $fallbackImage,
            ];
        }
    }

    $html = fetchZohoUrl($postUrl);
    if ($html === null) {
        error_log('FineDots blog author lookup failed for slug ' . ($post['slug'] ?? 'unknown'));
        $fallback = ['name' => $fallbackName, 'image' => $fallbackImage];
        // Remember the failure briefly so each visitor does not wait on Zoho's timeout again.
        if (!is_file($cacheFile) && @file_put_contents($cacheFile, json_encode($fallback, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)) !== false) {
            @touch($cacheFile, time() - ZOHO_BLOG_AUTHOR_CACHE_TTL + ZOHO_BLOG_RETRY_AFTER);
        } elseif (is_file($cacheFile)) {
            @touch($cacheFile, time() - ZOHO_BLOG_AUTHOR_CACHE_TTL + ZOHO_BLOG_RETRY_AFTER);
            $cached = json_decode((string) @file_get_contents($cacheFile), true);
            if (is_array($cached) && !empty($cached['name'])) {
                return ['name' => (string) $cached['name'], 'image' => normalizeZohoAuthorImage((string) ($cached['image'] ?? ''))];
            }
        }
        return $fallback;
    }

    $metadata = parseZohoArticleAuthor($html);
    $name = $metadata['name'] !== '' ? $metadata['name'] : $fallbackName;
    $image = normalizeZohoAuthorImage($metadata['image'] !== '' ? $metadata['image'] : $fallbackImage);

    if ($image === '' && $metadata['profile_url'] !== '') {
        $profileUrl = normalizeZohoPageUrl($metadata['profile_url']);
        if ($profileUrl !== null) {
            $profileHtml = fetchZohoUrl($profileUrl);
            if ($profileHtml !== null) {
                $image = normalizeZohoAuthorImage(parseZohoAuthorProfileImage($profileHtml));
            }
        }
    }

    $details = ['name' => $name, 'image' => $image];
    $encoded = json_encode($details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    if (!is_string($encoded) || @file_put_contents($cacheFile, $encoded, LOCK_EX) === false) {
        error_log('FineDots blog author cache write failed for slug ' . ($post['slug'] ?? 'unknown'));
    }

    return $details;
}

/**
 * Return live posts from Zoho Sites with short-TTL caching and stale-cache fallback.
 *
 * @return array{posts: array<int, array<string, mixed>>, error: bool}
 */
function getZohoBlogPosts(bool $forceRefresh = false): array
{
    static $memo = null;
    if ($memo !== null && !$forceRefresh) {
        return $memo;
    }
    $cacheFile = rtrim(sys_get_temp_dir(), '/\\') . DIRECTORY_SEPARATOR . 'finedots_zoho_blogs_cache_v2.json';
    $age = is_file($cacheFile) ? time() - (int) filemtime($cacheFile) : PHP_INT_MAX;
    $readCache = static function () use ($cacheFile): ?array {
        $cached = json_decode((string) @file_get_contents($cacheFile), true);
        return is_array($cached) ? $cached : null;
    };

    // ?refresh=1 cannot be used to hammer Zoho: it only fetches when the copy is over a minute old.
    $fresh = $age < ($forceRefresh ? ZOHO_BLOG_FORCE_REFRESH_MIN : ZOHO_BLOG_CACHE_TTL);
    if ($fresh && ($cached = $readCache()) !== null) {
        return $memo = ['posts' => $cached, 'error' => false];
    }

    // One request refreshes the feed; others arriving meanwhile serve the last good copy
    // instead of all waiting on Zoho at once.
    $lock = @fopen($cacheFile . '.lock', 'c');
    $haveLock = $lock && flock($lock, LOCK_EX | LOCK_NB);
    if (!$haveLock && $age !== PHP_INT_MAX && ($cached = $readCache()) !== null) {
        if ($lock) {
            fclose($lock);
        }
        return $memo = ['posts' => $cached, 'error' => false];
    }

    try {
        $xmlString = fetchZohoUrl(ZOHO_BLOG_FEED_URL);
        if ($xmlString !== null) {
            $posts = parseZohoFeedXml($xmlString);
            if ($posts !== [] || stripos($xmlString, '<channel>') !== false) {
                $json = json_encode($posts, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                // Unchanged feed: only bump the timestamp instead of rewriting the file.
                if (is_string($json) && ($age === PHP_INT_MAX || (string) @file_get_contents($cacheFile) !== $json)) {
                    @file_put_contents($cacheFile . '.tmp', $json) !== false && @rename($cacheFile . '.tmp', $cacheFile);
                } else {
                    @touch($cacheFile);
                }
                return $memo = ['posts' => $posts, 'error' => false];
            }
        }

        // Zoho unreachable: keep serving the last good copy and retry in a few minutes,
        // so visitors do not each wait on the timeout.
        if (($cached = $age !== PHP_INT_MAX ? $readCache() : null) !== null) {
            @touch($cacheFile, time() - ZOHO_BLOG_CACHE_TTL + ZOHO_BLOG_RETRY_AFTER);
            return $memo = ['posts' => $cached, 'error' => false];
        }
        return $memo = ['posts' => [], 'error' => true];
    } finally {
        if ($lock) {
            flock($lock, LOCK_UN);
            fclose($lock);
        }
    }
}

/**
 * Find a single Zoho blog post by slug.
 */
function findZohoBlogPost(string $slug): ?array
{
    $result = getZohoBlogPosts();
    foreach ($result['posts'] as $post) {
        if ($post['slug'] === $slug) {
            return $post;
        }
    }
    return null;
}

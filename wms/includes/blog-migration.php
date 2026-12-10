<?php
/**
 * Zoho Sites → FineDots CMS blog migration (repeatable, non-destructive).
 *
 * Source: the public Zoho Sites RSS feed (full article HTML in content:encoded, the same data the
 * website shows today), each public article page (SEO title, meta description, featured image,
 * author and dates from its meta tags / BlogPosting data) and the Zoho blog listing pages (to find
 * articles the feed does not list). Nothing is changed or deleted on Zoho Sites.
 *
 * Each article is stored once with import_key 'zoho:<slug>' and keeps its Zoho slug, so its public
 * address (/blogs/post?slug=<slug>) and its comments (blog_comments.article_slug) stay the same.
 * Running again skips migrated articles; --update refreshes only articles nobody has edited in
 * the CMS since they were migrated.
 */

require_once PUBLIC_SITE_ROOT_PATH . '/includes/zoho-blogs.php';

const BLOG_MIGRATION_IMAGE_HOSTS = ['zohosites.in', 'zohosites.com', 'zohostatic.com', 'zohostatic.in', 'zohocdn.com', 'zohopublic.com', 'zohopublic.in', 'zohowebstatic.com', 'zoho.com', 'zoho.in', 'finedots.in'];
const BLOG_MIGRATION_MAX_IMAGE = 15 * 1024 * 1024;
const BLOG_MIGRATION_NOTE = 'Migrated from Zoho Sites';

/** GET a URL (https only, a few redirects, size-limited). @return array{0:int,1:string,2:string} [status, body, content-type] */
function blog_migration_get(string $url, int $maxBytes = 5242880): array
{
    if (!function_exists('curl_init')) {
        throw new RuntimeException('The PHP cURL extension is required for the migration.');
    }
    for ($hop = 0; $hop < 4; $hop++) {
        if (!preg_match('#^https://#i', $url)) {
            return [0, '', ''];
        }
        $ch = curl_init(cms_api_url($url));
        $buf = '';
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => false,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_CONNECTTIMEOUT => 6,
            CURLOPT_USERAGENT => 'FineDots-CMS-Migration/1.0',
            CURLOPT_PROTOCOLS => CURLPROTO_HTTPS | (getenv('FD_API_MOCK_BASE') ? CURLPROTO_HTTP : 0),
            CURLOPT_WRITEFUNCTION => static function ($ch, string $chunk) use (&$buf, $maxBytes): int {
                $buf .= $chunk;
                return strlen($buf) > $maxBytes ? 0 : strlen($chunk); // abort oversized downloads
            },
        ]);
        curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $type = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
        $location = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
        curl_close($ch);
        if ($status >= 300 && $status < 400 && $location !== '') {
            $url = $location;
            continue;
        }
        return [$status, strlen($buf) > $maxBytes ? '' : $buf, $type];
    }
    return [0, '', ''];
}

function blog_migration_host_allowed(string $url, array $extraHosts = []): bool
{
    $host = strtolower((string) parse_url($url, PHP_URL_HOST));
    foreach (array_merge(BLOG_MIGRATION_IMAGE_HOSTS, $extraHosts) as $h) {
        if ($host === $h || str_ends_with($host, '.' . $h)) {
            return true;
        }
    }
    return false;
}

/** Parse the RSS feed keeping everything the migration needs (categories, guid, raw HTML). */
function blog_migration_parse_feed(string $xml): array
{
    $xml = preg_replace('/^\xEF\xBB\xBF/', '', trim($xml));
    $prev = libxml_use_internal_errors(true);
    $doc = simplexml_load_string($xml, 'SimpleXMLElement', LIBXML_NOCDATA | LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($prev);
    if (!$doc || !isset($doc->channel)) {
        throw new RuntimeException('The Zoho feed is not a valid RSS feed.');
    }
    $posts = [];
    foreach ($doc->channel->item as $item) {
        $link = trim((string) $item->link);
        $slug = strtolower(trim(basename((string) parse_url($link, PHP_URL_PATH))));
        $content = $item->children('http://purl.org/rss/1.0/modules/content/');
        $dc = $item->children('http://purl.org/dc/elements/1.1/');
        $cats = [];
        foreach ($item->category as $c) {
            $c = trim(html_entity_decode((string) $c, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($c !== '') {
                $cats[] = $c;
            }
        }
        $posts[] = [
            'slug' => $slug,
            'title' => trim(html_entity_decode((string) $item->title, ENT_QUOTES | ENT_HTML5, 'UTF-8')),
            'link' => $link,
            'guid' => trim((string) $item->guid),
            'pub_date' => trim((string) $item->pubDate),
            'author' => trim((string) ($dc->creator ?? '')) ?: trim((string) $item->author),
            'description' => trim((string) $item->description),
            'content' => isset($content->encoded) ? (string) $content->encoded : '',
            'categories' => array_values(array_unique($cats)),
        ];
    }
    return $posts;
}

/** Article links found on the Zoho blog listing pages (to spot posts the feed does not include). */
function blog_migration_listing_slugs(int $maxPages = 20): array
{
    $slugs = [];
    for ($page = 1; $page <= $maxPages; $page++) {
        [$status, $html] = blog_migration_get(ZOHO_BLOG_BASE_URL . '/blogs' . ($page > 1 ? '?page=' . $page : ''));
        if ($status !== 200 || $html === '') {
            break;
        }
        preg_match_all('#/blogs/post/([a-z0-9][a-z0-9._-]{0,190})#i', $html, $m);
        $new = array_diff(array_map('strtolower', $m[1]), $slugs);
        if (!$new) {
            break; // no new links: last page (or the site ignores ?page=)
        }
        $slugs = array_merge($slugs, array_values($new));
    }
    return array_values(array_unique($slugs));
}

/** Meta data from a public Zoho article page. */
function blog_migration_page_meta(string $html): array
{
    $meta = ['title' => '', 'description' => '', 'og_image' => '', 'og_title' => '', 'og_description' => '', 'keywords' => [], 'published' => '', 'modified' => '', 'author' => '', 'author_image' => '', 'section' => '', 'body_text' => ''];
    if (preg_match('#<title[^>]*>(.*?)</title>#is', $html, $m)) {
        $meta['title'] = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    }
    $tag = static function (string $attr, string $name) use ($html): string {
        foreach ([
            '#<meta[^>]+' . $attr . '=["\']' . preg_quote($name, '#') . '["\'][^>]*content=["\']([^"\']*)["\']#i',
            '#<meta[^>]+content=["\']([^"\']*)["\'][^>]*' . $attr . '=["\']' . preg_quote($name, '#') . '["\']#i',
        ] as $re) {
            if (preg_match($re, $html, $m)) {
                return trim(html_entity_decode($m[1], ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            }
        }
        return '';
    };
    $meta['description'] = $tag('name', 'description');
    $meta['og_image'] = $tag('property', 'og:image');
    $meta['og_title'] = $tag('property', 'og:title');
    $meta['og_description'] = $tag('property', 'og:description');
    $meta['published'] = $tag('property', 'article:published_time');
    $meta['modified'] = $tag('property', 'article:modified_time');
    $meta['section'] = $tag('property', 'article:section');
    if (preg_match_all('#<meta[^>]+property=["\']article:tag["\'][^>]*content=["\']([^"\']*)["\']#i', $html, $mm)) {
        $meta['keywords'] = array_map(static fn($t) => trim(html_entity_decode($t, ENT_QUOTES | ENT_HTML5, 'UTF-8')), $mm[1]);
    }
    $author = parseZohoArticleAuthor($html);
    $meta['author'] = $author['name'];
    $meta['author_image'] = $author['image'];
    if (preg_match_all('#<script\b[^>]*type=["\']application/ld\+json["\'][^>]*>(.*?)</script\s*>#is', $html, $mm)) {
        foreach ($mm[1] as $json) {
            $d = json_decode(trim($json), true);
            foreach ((isset($d[0]) ? $d : [$d]) as $node) {
                if (!is_array($node) || !in_array($node['@type'] ?? '', ['BlogPosting', 'Article', 'NewsArticle'], true)) {
                    continue;
                }
                $meta['published'] = $meta['published'] ?: (string) ($node['datePublished'] ?? '');
                $meta['modified'] = $meta['modified'] ?: (string) ($node['dateModified'] ?? '');
                $meta['og_image'] = $meta['og_image'] ?: zohoAuthorImageUrl($node['image'] ?? '');
                $meta['body_text'] = (string) ($node['articleBody'] ?? '');
                if (!$meta['keywords'] && !empty($node['keywords'])) {
                    $meta['keywords'] = array_map('trim', is_array($node['keywords']) ? $node['keywords'] : explode(',', (string) $node['keywords']));
                }
                $meta['section'] = $meta['section'] ?: (is_string($node['articleSection'] ?? null) ? $node['articleSection'] : '');
            }
        }
    }
    $meta['keywords'] = array_values(array_filter(array_unique($meta['keywords'])));
    return $meta;
}

function blog_migration_text(string $html): string
{
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace(['<br>', '</p>', '</li>', '</h2>', '</h3>', '</td>'], ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
}

/**
 * Download one image into uploads/cms/zoho/ (once per source URL) and register it in the Media
 * Library. Returns ['ok', 'path', 'error'].
 */
function blog_migration_image(string $url, string $alt, bool $dry, array $extraHosts = []): array
{
    $url = html_entity_decode(trim($url), ENT_QUOTES | ENT_HTML5, 'UTF-8');
    if (!preg_match('#^https://#i', $url)) {
        return ['ok' => false, 'path' => '', 'error' => 'not an https image URL'];
    }
    if (!blog_migration_host_allowed($url, $extraHosts)) {
        return ['ok' => false, 'path' => '', 'error' => 'external host ' . parse_url($url, PHP_URL_HOST) . ' (kept as a remote image)'];
    }
    $base = slugify(pathinfo((string) parse_url($url, PHP_URL_PATH), PATHINFO_FILENAME), 50) ?: 'image';
    $key = substr(hash('sha256', $url), 0, 12);
    $existing = db_one("SELECT path FROM cms_media WHERE path LIKE ? AND original_name = ? LIMIT 1", [CMS_UPLOAD_DIR . '/zoho/%', mb_substr($url, 0, 255)]);
    if ($existing && is_file(PUBLIC_SITE_ROOT_PATH . '/' . $existing['path'])) {
        return ['ok' => true, 'path' => $existing['path'], 'error' => '', 'reused' => true];
    }
    if ($dry) {
        return ['ok' => true, 'path' => '(would download)', 'error' => ''];
    }
    [$status, $body] = blog_migration_get($url, BLOG_MIGRATION_MAX_IMAGE);
    if ($status !== 200 || $body === '') {
        return ['ok' => false, 'path' => '', 'error' => 'download failed (HTTP ' . $status . ')'];
    }
    $finfo = (new finfo(FILEINFO_MIME_TYPE))->buffer($body) ?: '';
    $ext = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'][$finfo] ?? '';
    $dim = $ext !== '' ? @getimagesizefromstring($body) : false;
    if ($ext === '' || !$dim) {
        return ['ok' => false, 'path' => '', 'error' => 'not a supported image (' . ($finfo ?: 'unknown type') . ')'];
    }
    $dir = media_root() . '/zoho';
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return ['ok' => false, 'path' => '', 'error' => 'uploads/cms/zoho is not writable'];
    }
    $name = $base . '-' . $key;
    $tmp = $dir . '/.' . $name . '.tmp';
    file_put_contents($tmp, $body);
    $final = $dir . '/' . $name . '.' . $ext;
    $mime = $finfo;
    // JPG/PNG → WebP when smaller (quality 90, same dimensions); the original is kept otherwise.
    if (in_array($ext, ['jpg', 'png'], true) && cms_setting('convert_webp', '1') === '1' && media_write_webp($tmp, $ext, $dir . '/' . $name . '.webp') && filesize($dir . '/' . $name . '.webp') < strlen($body)) {
        unlink($tmp);
        $final = $dir . '/' . $name . '.webp';
        $mime = 'image/webp';
    } else {
        @unlink($dir . '/' . $name . '.webp');
        rename($tmp, $final);
    }
    @chmod($final, 0644);
    media_make_variants($final);
    $path = CMS_UPLOAD_DIR . '/zoho/' . basename($final);
    db_exec('INSERT INTO cms_media (path, path_hash, original_name, title, alt_text, mime, size_bytes, width, height, category) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
             ON DUPLICATE KEY UPDATE size_bytes = VALUES(size_bytes)',
        [$path, hash('sha256', $path), mb_substr($url, 0, 255), mb_substr($alt !== '' ? $alt : $base, 0, 255), mb_substr($alt, 0, 500), $mime, (int) filesize($final), $dim[0], $dim[1], 'Blogs']);
    return ['ok' => true, 'path' => $path, 'error' => ''];
}

/**
 * Run the migration. $o: dry (bool), images (bool, download images), update (bool),
 * allow_incomplete (bool), feed_xml (string, use instead of fetching), hosts (extra image hosts).
 * Returns a report array (also saved to the private folder by the callers).
 */
function blog_migration_run(array $o = []): array
{
    $dry = !empty($o['dry']);
    $images = $o['images'] ?? true;
    $extraHosts = $o['hosts'] ?? [];
    $report = ['started_at' => date('c'), 'dry_run' => $dry, 'feed_url' => ZOHO_BLOG_FEED_URL, 'posts' => [], 'errors' => [],
        'summary' => ['feed' => 0, 'listing' => 0, 'not_in_feed' => [], 'imported' => 0, 'updated' => 0, 'skipped' => 0, 'incomplete' => 0, 'failed' => 0,
            'images_local' => 0, 'images_failed' => 0, 'comments' => 0, 'replies' => 0, 'orphan_comment_slugs' => []]];
    if (!blog_tables_ready()) {
        throw new RuntimeException('Run migrations/cms/20261210_01_blog_native.mysql.sql first.');
    }
    $xml = (string) ($o['feed_xml'] ?? '');
    if ($xml === '') {
        [$status, $xml] = blog_migration_get(ZOHO_BLOG_FEED_URL);
        if ($status !== 200 || $xml === '') {
            throw new RuntimeException('The Zoho Sites feed could not be read (HTTP ' . $status . '). Nothing was changed.');
        }
    }
    $feed = blog_migration_parse_feed($xml);
    $report['summary']['feed'] = count($feed);
    $listing = empty($o['feed_xml']) ? blog_migration_listing_slugs() : [];
    $report['summary']['listing'] = count($listing);
    $feedSlugs = array_column($feed, 'slug');
    $report['summary']['not_in_feed'] = array_values(array_diff($listing, $feedSlugs));

    // Articles only on the listing pages: read what the article page offers, never invent content.
    foreach ($report['summary']['not_in_feed'] as $slug) {
        $feed[] = ['slug' => $slug, 'title' => '', 'link' => ZOHO_BLOG_BASE_URL . '/blogs/post/' . $slug, 'guid' => '', 'pub_date' => '', 'author' => '', 'description' => '', 'content' => '', 'categories' => [], 'page_only' => true];
    }
    $catIds = [];
    foreach (content_categories('blog') as $c) {
        $catIds[mb_strtolower($c['name'])] = (int) $c['id'];
    }
    $migratedSlugs = [];
    foreach ($feed as $p) {
        $r = ['slug' => $p['slug'], 'title' => $p['title'], 'zoho_url' => $p['link'], 'status' => '', 'missing' => [], 'notes' => [], 'images' => [], 'words_source' => 0, 'words_cms' => 0, 'comments' => 0, 'replies' => 0, 'cms_id' => null];
        try {
            if (!preg_match('/^[a-z0-9][a-z0-9._-]{0,189}$/', $p['slug'])) {
                throw new RuntimeException('Could not read a valid slug from ' . $p['link']);
            }
            $key = 'zoho:' . $p['slug'];
            $existing = db_one('SELECT id, slug, status, version FROM cms_blogs WHERE import_key = ?', [$key]);
            $r['cms_id'] = $existing ? (int) $existing['id'] : null;
            if ($existing && empty($o['update'])) {
                $r['status'] = 'skipped';
                $r['notes'][] = 'Already migrated (CMS #' . $existing['id'] . ').';
                $migratedSlugs[] = $existing['slug'];
                blog_migration_count_comments($r, $existing['slug']);
                $report['summary']['skipped']++;
                $report['posts'][] = $r;
                continue;
            }
            if ($existing) {
                $edited = (int) db_val("SELECT COUNT(*) FROM cms_revisions WHERE content_type = 'blog' AND content_id = ? AND note NOT LIKE ?", [$existing['id'], BLOG_MIGRATION_NOTE . '%']);
                if ($edited > 0) {
                    $r['status'] = 'skipped';
                    $r['notes'][] = 'Edited in the CMS after migration; not overwritten.';
                    $migratedSlugs[] = $existing['slug'];
                    blog_migration_count_comments($r, $existing['slug']);
                    $report['summary']['skipped']++;
                    $report['posts'][] = $r;
                    continue;
                }
            }
            $clash = db_one('SELECT id, title FROM cms_blogs WHERE slug = ? AND (import_key IS NULL OR import_key <> ?)', [$p['slug'], $key]);
            if ($clash) {
                throw new RuntimeException('The slug is already used by CMS article #' . $clash['id'] . ' “' . $clash['title'] . '”. Rename that article first.');
            }

            [$st, $page] = blog_migration_get($p['link'] !== '' ? $p['link'] : ZOHO_BLOG_BASE_URL . '/blogs/post/' . $p['slug']);
            $meta = $st === 200 ? blog_migration_page_meta($page) : null;
            if (!$meta) {
                $r['notes'][] = 'Article page could not be read (HTTP ' . $st . '): SEO title, meta description and featured image taken from the feed only.';
            }
            $title = $p['title'] !== '' ? $p['title'] : (string) ($meta['og_title'] ?? '');
            if ($title === '' && !empty($meta['title'])) {
                $title = trim(preg_replace('/\s*\|[^|]*$/u', '', $meta['title']) ?? '');
            }
            $r['title'] = $title;
            $rawHtml = $p['content'];
            if ($rawHtml === '' && !empty($p['page_only'])) {
                $r['missing'][] = 'Complete article content (this article is not in the RSS feed; the public page only offers ' . ($meta && $meta['body_text'] !== '' ? 'a plain-text body without formatting or images' : 'a summary') . '). Export it from Zoho Sites and import it manually.';
            } elseif (trim(strip_tags($rawHtml, '<img>')) === '') {
                $r['missing'][] = 'Article content (empty in the feed)';
            }
            $clean = cleanZohoPostHtml($rawHtml);
            $r['words_source'] = count(preg_split('/\s+/u', blog_migration_text($clean), -1, PREG_SPLIT_NO_EMPTY));
            // Summary-only feeds: the description is the whole content. Never import that as the article.
            if ($rawHtml !== '' && $p['description'] !== '' && blog_migration_text($clean) === blog_migration_text($p['description']) && $r['words_source'] < 80) {
                $r['missing'][] = 'Complete article content (the feed only carries the summary)';
            }

            // Images inside the article → local media.
            $imgMap = [];
            if (preg_match_all('#<img\b[^>]*\bsrc="([^"]+)"[^>]*>#i', $clean, $mm, PREG_SET_ORDER)) {
                foreach ($mm as $im) {
                    $src = html_entity_decode($im[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                    $alt = preg_match('#\balt="([^"]*)"#i', $im[0], $a) ? html_entity_decode($a[1], ENT_QUOTES | ENT_HTML5, 'UTF-8') : '';
                    if (isset($imgMap[$src])) {
                        continue;
                    }
                    if (!$images) {
                        $r['images'][] = ['src' => $src, 'ok' => false, 'note' => 'not downloaded (--no-images)'];
                        continue;
                    }
                    $res = blog_migration_image($src, $alt !== '' ? $alt : $title, $dry, $extraHosts);
                    $r['images'][] = ['src' => $src, 'ok' => $res['ok'], 'path' => $res['path'], 'note' => $res['error'] ?: (!empty($res['reused']) ? 'already downloaded' : 'downloaded')];
                    if ($res['ok'] && !$dry) {
                        $imgMap[$src] = '/' . $res['path'];
                    }
                    $res['ok'] ? $report['summary']['images_local']++ : $report['summary']['images_failed']++;
                    if (!$alt) {
                        $r['notes'][] = 'An article image had no alternative text in Zoho; the article title is used in the Media Library.';
                    }
                }
            }
            $html = $clean;
            foreach ($imgMap as $from => $to) {
                $html = str_replace(['src="' . htmlspecialchars($from, ENT_QUOTES, 'UTF-8') . '"', 'src="' . $from . '"'], 'src="' . $to . '"', $html);
            }
            // Links between Zoho articles → the same article on finedots.in.
            $html = preg_replace_callback('#href="https?://finedots\.zohosites\.in/blogs/post/([a-z0-9][a-z0-9._-]*)[^"]*"#i', static fn($m) => 'href="/blogs/post?slug=' . strtolower($m[1]) . '"', $html) ?? $html;
            if (preg_match_all('#href="(https?://[^"]*zohosites\.in[^"]*)"#i', $html, $zl)) {
                $r['notes'][] = 'Links to other Zoho Sites pages kept as they are: ' . implode(', ', array_unique($zl[1]));
            }
            $html = clean_rich_html($html);
            $r['words_cms'] = count(preg_split('/\s+/u', blog_migration_text($html), -1, PREG_SPLIT_NO_EMPTY));
            if ($r['words_source'] && abs($r['words_source'] - $r['words_cms']) > max(3, (int) ($r['words_source'] * 0.01))) {
                $r['notes'][] = 'Word count changed during cleaning (' . $r['words_source'] . ' → ' . $r['words_cms'] . '): check the article.';
            }

            // Featured image: the article page's sharing image, else the first image (what the site shows today).
            $featured = '';
            $featuredSrc = (string) ($meta['og_image'] ?? '');
            if ($featuredSrc === '' && preg_match('#<img\b[^>]*\bsrc="([^"]+)"#i', $clean, $fm)) {
                $featuredSrc = html_entity_decode($fm[1], ENT_QUOTES | ENT_HTML5, 'UTF-8');
            }
            if ($featuredSrc !== '') {
                $featuredSrc = absolutizeZohoUrl($featuredSrc);
                if (isset($imgMap[$featuredSrc])) {
                    $featured = ltrim($imgMap[$featuredSrc], '/');
                } elseif ($images) {
                    $res = blog_migration_image($featuredSrc, $title, $dry, $extraHosts);
                    $featured = $res['ok'] && !$dry ? $res['path'] : ($res['ok'] ? '' : $featuredSrc);
                    if (!$res['ok']) {
                        $r['notes'][] = 'Featured image kept as a remote URL: ' . $res['error'];
                    }
                } else {
                    $featured = $featuredSrc;
                }
            } else {
                $r['notes'][] = 'No featured image in Zoho; the article is shown without one, as today. Add one in the editor if needed.';
            }

            // Author.
            $authorName = $p['author'] !== '' ? $p['author'] : (string) ($meta['author'] ?? '');
            $authorImg = '';
            $authorImgSrc = normalizeZohoAuthorImage((string) ($meta['author_image'] ?? ''));
            if ($authorImgSrc !== '' && $images) {
                $res = blog_migration_image($authorImgSrc, $authorName, $dry, $extraHosts);
                $authorImg = $res['ok'] && !$dry ? $res['path'] : '';
            }
            if ($authorName === '') {
                $r['missing'][] = 'Author name';
            } elseif ($authorImgSrc === '') {
                $r['notes'][] = 'No author photo in Zoho for ' . $authorName . '.';
            }
            $authorId = $dry || $authorName === '' ? 0 : blog_author_find_or_create($authorName, $authorImg, 'zoho:' . slugify($authorName));
            $author = $authorId ? blog_author($authorId) : null;

            // Category and tags.
            $cats = $p['categories'] ?: array_filter([(string) ($meta['section'] ?? '')]);
            $categoryId = null;
            if ($cats) {
                $first = $cats[0];
                if (!isset($catIds[mb_strtolower($first)]) && !$dry) {
                    [$cid] = blog_category_create($first);
                    $catIds[mb_strtolower($first)] = $cid;
                }
                $categoryId = $catIds[mb_strtolower($first)] ?? null;
            } else {
                $r['notes'][] = 'No category in Zoho; set one in the CMS if needed.';
            }
            $tags = blog_tag_names(implode(',', array_merge(array_slice($cats, 1), (array) ($meta['keywords'] ?? []))));

            // Dates.
            // Drop the weekday ("Mon, ") so a wrong weekday cannot shift the date to the next such day.
            $pubTs = strtotime(preg_replace('/^\s*[A-Za-z]{3,9},\s*/', '', $p['pub_date'] ?: (string) ($meta['published'] ?? '')) ?? '') ?: 0;
            $modTs = strtotime((string) ($meta['modified'] ?? '')) ?: $pubTs;
            if (!$pubTs) {
                $r['missing'][] = 'Publication date';
            }

            // SEO: keep Zoho's own title/description only when they differ from what the site would generate.
            $pageTitle = (string) ($meta['title'] ?? '');
            $seoTitle = $pageTitle !== '' && $pageTitle !== $title . ' | FineDots Blog' ? $pageTitle : '';
            $excerpt = trim(html_entity_decode(strip_tags($p['description']), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
            if ($excerpt === '' || ($r['words_source'] > 0 && blog_migration_text($p['description']) === blog_migration_text($clean))) {
                $excerpt = '';
                $r['notes'][] = 'No separate short description in Zoho; the website shows the start of the article, as it does today.';
            }
            $metaDesc = (string) ($meta['description'] ?? '');
            if ($meta && $metaDesc === '') {
                $r['notes'][] = 'No meta description on the Zoho page; the excerpt is used.';
            }

            $data = [
                'title' => $title, 'slug' => $p['slug'], 'excerpt' => mb_substr($excerpt, 0, 600), 'content' => $html,
                'featured_image' => $featured, 'featured_alt' => $title, 'featured_caption' => '',
                'author_id' => $authorId, 'author_name' => $author['name'] ?? $authorName, 'author_image' => $author['image'] ?? $authorImg,
                'author_designation' => $author['designation'] ?? '', 'author_bio' => (string) ($author['bio'] ?? ''),
                'category_id' => $categoryId, 'tags' => implode(', ', $tags), 'publish_date' => $pubTs ? date('Y-m-d', $pubTs) : '',
                'focus_keyword' => '', 'seo_title' => mb_substr($seoTitle, 0, 70), 'meta_description' => mb_substr($metaDesc, 0, 300), 'canonical' => '',
                'og_title' => '', 'og_description' => '', 'og_image' => '',
                'legacy' => ['source' => 'zoho', 'url' => $p['link'], 'guid' => $p['guid'], 'slug' => $p['slug'], 'published' => $p['pub_date'], 'modified' => $modTs ? date('c', $modTs) : '',
                    'seo_title' => $pageTitle, 'meta_description' => $metaDesc, 'migrated_at' => date('c'), 'content_sha256' => hash('sha256', $rawHtml)],
            ];
            if ($title === '') {
                $r['missing'][] = 'Title';
            }
            $complete = !$r['missing'];
            if (!$complete && empty($o['allow_incomplete'])) {
                $r['status'] = 'incomplete';
                $report['summary']['incomplete']++;
                blog_migration_count_comments($r, $p['slug']);
                $report['posts'][] = $r;
                continue;
            }
            if (!$dry) {
                $r['cms_id'] = blog_migration_store($existing, $key, $data, $pubTs, $modTs, $complete);
                blog_tags_sync($tags);
            }
            $migratedSlugs[] = $p['slug'];
            $r['status'] = $existing ? 'updated' : ($dry ? 'would import' : 'imported');
            $existing ? $report['summary']['updated']++ : $report['summary']['imported']++;
            blog_migration_count_comments($r, $p['slug']);
        } catch (Throwable $e) {
            $r['status'] = 'failed';
            $r['notes'][] = $e->getMessage();
            $report['summary']['failed']++;
        }
        $report['posts'][] = $r;
    }
    $report['summary']['comments'] = array_sum(array_column($report['posts'], 'comments'));
    $report['summary']['replies'] = array_sum(array_column($report['posts'], 'replies'));
    // Comments whose article is not a migrated or CMS article (would be orphaned after the switch).
    if (cms_table_exists('blog_comments')) {
        $known = array_merge($migratedSlugs, array_column(db_all('SELECT slug FROM cms_blogs'), 'slug'));
        foreach (db_all('SELECT article_slug, COUNT(*) n FROM blog_comments GROUP BY article_slug') as $c) {
            if (!in_array($c['article_slug'], $known, true)) {
                $report['summary']['orphan_comment_slugs'][$c['article_slug']] = (int) $c['n'];
            }
        }
    }
    $report['summary']['cms_zoho_articles'] = (int) db_val("SELECT COUNT(*) FROM cms_blogs WHERE import_key LIKE 'zoho:%' AND status <> 'deleted'");
    $report['finished_at'] = date('c');
    if (!$dry) {
        activity_log('imported', 'blog', null, 'Zoho blog migration: ' . $report['summary']['imported'] . ' imported, ' . $report['summary']['updated'] . ' updated, ' . $report['summary']['skipped'] . ' skipped, '
            . $report['summary']['incomplete'] . ' incomplete, ' . $report['summary']['failed'] . ' failed');
    }
    blog_migration_save_report($report);
    return $report;
}

function blog_migration_count_comments(array &$r, string $slug): void
{
    if (!cms_table_exists('blog_comments')) {
        return;
    }
    $r['comments'] = (int) db_val('SELECT COUNT(*) FROM blog_comments WHERE article_slug = ? AND parent_id IS NULL', [$slug]);
    $r['replies'] = (int) db_val('SELECT COUNT(*) FROM blog_comments WHERE article_slug = ? AND parent_id IS NOT NULL', [$slug]);
}

/** Insert (or refresh an unedited) migrated article as published, in one transaction. */
function blog_migration_store(?array $existing, string $key, array $data, int $pubTs, int $modTs, bool $complete): int
{
    return db_tx(function () use ($existing, $key, $data, $pubTs, $modTs, $complete) {
        $json = content_encode($data);
        $status = $complete ? 'published' : 'draft';
        $publishedAt = $pubTs ? date('Y-m-d H:i:s', $pubTs) : date('Y-m-d H:i:s');
        if ($existing) {
            $id = (int) $existing['id'];
            if (!$complete) { // never take a live article down: keep the refreshed copy as a draft
                db_exec('UPDATE cms_blogs SET draft_data = ? WHERE id = ?', [$json, $id]);
            } else {
                db_exec('UPDATE cms_blogs SET title = ?, category_id = ?, live_data = ?, draft_data = NULL, publish_date = ?, published_at = ?, created_at = ? WHERE id = ?',
                    [$data['title'], $data['category_id'], $json, $data['publish_date'] ?: null, $publishedAt, $pubTs ? date('Y-m-d H:i:s', $pubTs) : date('Y-m-d H:i:s'), $id]);
            }
        } else {
            $order = 1 + (int) db_val('SELECT COALESCE(MAX(display_order), 0) FROM cms_blogs');
            db_exec("INSERT INTO cms_blogs (title, slug, category_id, status, display_order, live_data, draft_data, import_key, publish_date, published_at, created_at, created_by, updated_by)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)",
                [$data['title'], $data['slug'], $data['category_id'], $status, $order, $complete ? $json : null, $complete ? null : $json, $key, $data['publish_date'] ?: null, $complete ? $publishedAt : null,
                    $pubTs ? date('Y-m-d H:i:s', $pubTs) : date('Y-m-d H:i:s'), cms_user()['id'] ?? null, cms_user()['id'] ?? null]);
            $id = (int) cms_db()->lastInsertId();
        }
        content_add_revision('blog', $id, $data, $complete ? 'published' : 'draft', BLOG_MIGRATION_NOTE . ($existing ? ' (refreshed)' : ''));
        return $id;
    });
}

function blog_migration_report_path(): string
{
    return cms_private_dir() . DIRECTORY_SEPARATOR . 'blog-migration-report.json';
}

function blog_migration_save_report(array $report): void
{
    $dir = cms_private_dir();
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }
    if (@file_put_contents(blog_migration_report_path(), json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) === false) {
        error_log('FineDots CMS: could not save the blog migration report to the private folder.');
    }
}

function blog_migration_last_report(): ?array
{
    $f = blog_migration_report_path();
    $r = is_file($f) ? json_decode((string) file_get_contents($f), true) : null;
    return is_array($r) ? $r : null;
}

/** Plain-text report for the command line. */
function blog_migration_report_text(array $rep): string
{
    $s = $rep['summary'];
    $out = ($rep['dry_run'] ? "DRY RUN — nothing was changed.\n" : '') . 'Zoho feed: ' . $s['feed'] . ' article(s); listing pages: ' . $s['listing'] . ' link(s)'
        . ($s['not_in_feed'] ? '; not in the feed: ' . implode(', ', $s['not_in_feed']) : '') . "\n";
    foreach ($rep['posts'] as $p) {
        $ok = count(array_filter($p['images'], static fn($i) => $i['ok']));
        $out .= sprintf("  [%s] %s (%s) — words %d→%d, images %d/%d, comments %d + %d replies%s\n", strtoupper($p['status']), $p['title'] ?: '(no title)', $p['slug'], $p['words_source'], $p['words_cms'], $ok, count($p['images']), $p['comments'], $p['replies'], $p['cms_id'] ? ', CMS #' . $p['cms_id'] : '');
        foreach ($p['missing'] as $m) {
            $out .= "      MISSING: {$m}\n";
        }
        foreach ($p['notes'] as $n) {
            $out .= "      note: {$n}\n";
        }
        foreach ($p['images'] as $i) {
            if (!$i['ok']) {
                $out .= '      image not migrated: ' . $i['src'] . ' — ' . $i['note'] . "\n";
            }
        }
    }
    $out .= sprintf(($rep['dry_run'] ? 'Would import' : 'Imported') . " %d, updated %d, skipped %d, incomplete %d, failed %d. Images local %d, failed %d. Comments %d, replies %d.\n",
        $s['imported'], $s['updated'], $s['skipped'], $s['incomplete'], $s['failed'], $s['images_local'], $s['images_failed'], $s['comments'], $s['replies']);
    if ($s['orphan_comment_slugs']) {
        $out .= 'Comments on articles that are not in the CMS: ' . json_encode($s['orphan_comment_slugs']) . "\n";
    }
    return $out;
}

<?php
/**
 * FineDots native blog: the public Blogs page and article pages read published articles from
 * the CMS database (cms_blogs). Read-only, prepared statements via includes/cms.php.
 *
 * Blog source (CMS → Blogs → Zoho migration, setting 'blog_source'):
 *   'cms'  : articles come only from the CMS; Zoho Sites is never contacted.
 *   'zoho' : the previous behaviour (Zoho Sites feed + articles created in the CMS). Default,
 *            and the controlled rollback. Also used automatically if the CMS database is down.
 * The private config may force it with 'blog_source' => 'zoho' | 'cms' (emergency switch).
 *
 * URLs: migrated Zoho articles keep their existing address /blogs/post?slug=<slug>; articles
 * written in the CMS live at /blogs/<slug>. Both render with blogs/post.php, the existing
 * FineDots article layout.
 */
require_once __DIR__ . '/cms.php';

if (defined('FDB_LOADED')) {
    return;
}
define('FDB_LOADED', true);
const FDB_SITE = 'https://www.finedots.in';
const FDB_WORDS_PER_MINUTE = 200;

function fdb_source(): string
{
    $forced = fdc_config()['blog_source'] ?? null;
    if ($forced === 'cms' || $forced === 'zoho') {
        return $forced;
    }
    if (!fdc_enabled() || fdc_all('blog') === null) {
        return 'zoho'; // CMS off or unreachable: keep the previous behaviour
    }
    return fdc_site_setting('blog_source', 'zoho') === 'cms' ? 'cms' : 'zoho';
}

function fdb_is_zoho_item(array $item): bool
{
    return str_starts_with((string) ($item['import_key'] ?? ''), 'zoho:');
}

/** Site path of an article. */
function fdb_path(array $item): string
{
    return fdb_is_zoho_item($item) ? '/blogs/post?slug=' . rawurlencode($item['slug']) : '/blogs/' . $item['slug'];
}

function fdb_words(string $html): int
{
    $text = trim(html_entity_decode(strip_tags(str_replace(['</p>', '</li>', '</h2>', '</h3>', '</h4>', '</td>', '<br>'], ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    return $text === '' ? 0 : count(preg_split('/[\s\x{00A0}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: []);
}

function fdb_summary(string $html, int $max): string
{
    $t = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(preg_replace('#<(br|/p|/li|/h[1-6]|/td|/th|/blockquote|/figcaption|/div)\b[^>]*>#i', '$0 ', $html) ?? $html), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    if (mb_strlen($t) <= $max) {
        return $t;
    }
    $cut = mb_substr($t, 0, $max - 1);
    $sp = mb_strrpos($cut, ' ');
    return rtrim($sp !== false && $sp > $max * 0.6 ? mb_substr($cut, 0, $sp) : $cut, ' ,.;:-') . '…';
}

/** A CMS article as the array the existing blog templates use (same keys as a Zoho feed post). */
function fdb_post(array $item): array
{
    $d = $item['data'] ?? [];
    $v = static fn(string $k): string => trim((string) ($d[$k] ?? ''));
    $date = $v('publish_date') !== '' ? $v('publish_date') : substr((string) ($item['updated'] ?? ''), 0, 10);
    $ts = $date !== '' ? (int) strtotime($date) : 0;
    $content = (string) ($d['content'] ?? '');
    $excerpt = $v('excerpt') !== '' ? $v('excerpt') : fdb_summary($content, 180);
    return [
        'slug' => (string) $item['slug'],
        'title' => $v('title') !== '' ? $v('title') : (string) $item['title'],
        'link' => '',
        'pub_date' => $date,
        'timestamp' => $ts,
        'formatted_date' => $ts ? date('M d, Y', $ts) : '',
        'read_time' => max(1, (int) ceil(fdb_words($content) / FDB_WORDS_PER_MINUTE)) . ' Min Read',
        'author' => $v('author_name'),
        'author_image' => $v('author_image') !== '' ? fdc_media_url($v('author_image')) : '',
        'author_designation' => $v('author_designation'),
        'author_bio' => $v('author_bio'),
        'excerpt' => $excerpt,
        'image' => $v('featured_image') !== '' ? fdc_media_url($v('featured_image')) : '',
        'image_alt' => $v('featured_alt') !== '' ? $v('featured_alt') : ($v('title') !== '' ? $v('title') : (string) $item['title']),
        'image_caption' => $v('featured_caption'),
        'content_html' => $content, // sanitised by the CMS when it was saved
        'url' => fdb_path($item),
        'category' => (string) ($item['category_name'] ?? ''),
        'tags' => array_values(array_filter(array_map('trim', explode(',', $v('tags'))))),
        'cms' => $item,
    ];
}

/** Published articles, newest first (a previewed draft is included for its preview link). */
function fdb_posts(): array
{
    $posts = array_map('fdb_post', fdc_published('blog') ?? []);
    usort($posts, static fn(array $a, array $b): int => [$b['timestamp'], $b['cms']['id']] <=> [$a['timestamp'], $a['cms']['id']]);
    return $posts;
}

/** Posts for the Blogs page, from the configured source. */
function fdb_listing_posts(bool $forceRefresh = false): array
{
    if (fdb_source() === 'cms') {
        return fdb_posts();
    }
    require_once __DIR__ . '/zoho-blogs.php';
    $feed = getZohoBlogPosts($forceRefresh);
    return fdc_merge_blog_posts($feed['posts']); // previous behaviour: Zoho feed + CMS-created posts
}

/**
 * The article to show on blogs/post.php, or sends a redirect / 404 / 410 and stops.
 * $dispatched: an item cms-page.php already resolved for /blogs/<slug>.
 */
function fdb_article_for_request(?array $dispatched = null): array
{
    if ($dispatched) {
        return fdb_post($dispatched);
    }
    $slug = strtolower(trim((string) ($_GET['slug'] ?? '')));
    $valid = (bool) preg_match('/^[a-z0-9][a-z0-9._-]{0,190}$/', $slug);
    if ($valid && fdc_enabled()) {
        $p = fdc_preview_item('blog');
        if ($p && ($p['slug'] === $slug || ((fdc_all('blog') ?? [])[$p['id']]['slug'] ?? '') === $slug)) {
            return fdb_post($p);
        }
    }
    if (fdb_source() === 'cms') {
        $item = $valid ? fdc_by_slug('blog', $slug) : null;
        if ($item && $item['status'] === 'published' && $item['data'] !== null) {
            if (!fdb_is_zoho_item($item)) {
                fdb_redirect($item); // written in the CMS: one address only
            }
            return fdb_post($item);
        }
        if ($valid) {
            $r = fdc_redirect('/blogs/' . $slug);
            if ($r && $r['code'] === 410) {
                fdc_stop(410);
            }
            if ($r && $r['code'] === 301 && $r['to'] !== '') {
                $to = fdc_by_slug('blog', basename($r['to']));
                if ($to && $to['status'] === 'published') {
                    fdb_redirect($to);
                }
            }
        }
        fdc_stop(404); // unpublished, deleted or never existed
    }
    // Previous behaviour: read the article from the Zoho Sites feed.
    require_once __DIR__ . '/zoho-blogs.php';
    $post = $slug !== '' ? findZohoBlogPost($slug) : null;
    if (!$post) {
        header('Location: ../blogs.php', true, 302);
        exit();
    }
    $authorDetails = getZohoBlogAuthorDetails($post);
    $post['author'] = $authorDetails['name'];
    $post['author_image'] = $authorDetails['image'];
    return $post;
}

/** 301 to an article's address, keeping other query parameters (utm_* etc.). */
function fdb_redirect(array $item): void
{
    $q = $_GET;
    unset($q['slug'], $q['wms_preview'], $q['cms_preview']);
    $path = fdb_path($item);
    header('Location: ' . $path . ($q ? (str_contains($path, '?') ? '&' : '?') . http_build_query($q) : ''), true, 301);
    exit;
}

/** Article HTML for output: responsive images for CMS uploads, lazy embeds, optional caption. */
function fdb_render_content(array $post): string
{
    $html = (string) ($post['content_html'] ?? '');
    if (!isset($post['cms'])) {
        return $html; // Zoho feed HTML, unchanged
    }
    $root = dirname(__DIR__);
    $html = preg_replace_callback('#<img\b([^>]*?)\ssrc="(/?uploads/cms/[^"]+?)\.(webp|jpe?g|png|gif)"([^>]*)>#i', static function (array $m) use ($root): string {
        $base = ltrim($m[2], '/');
        $srcset = [];
        foreach ([480, 800, 1200] as $w) {
            if (is_file($root . '/' . $base . '-' . $w . 'w.webp')) {
                $srcset[] = '/' . $base . '-' . $w . 'w.webp ' . $w . 'w';
            }
        }
        $attrs = $m[1] . $m[4];
        $file = $root . '/' . $base . '.' . $m[3];
        if (!preg_match('/\swidth="/', $attrs) && is_file($file) && ($size = @getimagesize($file))) {
            $attrs .= ' width="' . (int) $size[0] . '" height="' . (int) $size[1] . '"';
            $srcset[] = '/' . $base . '.' . $m[3] . ' ' . (int) $size[0] . 'w';
        } elseif ($srcset && preg_match('/\swidth="(\d+)"/', $attrs, $wm)) {
            $srcset[] = '/' . $base . '.' . $m[3] . ' ' . (int) $wm[1] . 'w';
        }
        $extra = count($srcset) > 1 ? ' srcset="' . fdc_e(implode(', ', $srcset)) . '" sizes="(min-width: 1024px) 760px, 100vw"' : '';
        if (!str_contains($attrs, 'decoding=')) {
            $extra .= ' decoding="async"';
        }
        return '<img' . $attrs . ' src="/' . fdc_e($base . '.' . $m[3]) . '"' . $extra . '>';
    }, $html) ?? $html;
    $html = preg_replace('#<iframe\b(?![^>]*\sloading=)#i', '<iframe loading="lazy"', $html) ?? $html;
    if (($post['image_caption'] ?? '') !== '') {
        $html = '<p class="fd-hero-caption">' . fdc_e($post['image_caption']) . '</p>' . $html;
    }
    return $html;
}

/**
 * Extra <head> tags for a CMS article: canonical, Open Graph / Twitter, BlogPosting structured
 * data, and noindex for previews. Fields left empty in the CMS fall back to sensible defaults.
 */
function fdb_head(array $post): string
{
    if (!isset($post['cms'])) {
        return '';
    }
    $item = $post['cms'];
    $d = $item['data'] ?? [];
    $v = static fn(string $k): string => trim((string) ($d[$k] ?? ''));
    $url = FDB_SITE . fdb_path($item);
    $canonical = $v('canonical') !== '' ? $v('canonical') : $url;
    $seoTitle = fdb_title($post);
    $desc = fdb_description($post);
    $abs = static fn(string $p): string => $p === '' ? '' : (preg_match('#^https?://#i', $p) ? $p : FDB_SITE . fdc_media_url($p));
    $image = $abs($v('og_image') !== '' ? $v('og_image') : $v('featured_image'));
    $out = '';
    if (!empty($item['preview'])) {
        $out .= '    <meta name="robots" content="noindex, nofollow">' . "\n";
    }
    $out .= '    <link rel="canonical" href="' . fdc_e($canonical) . '">' . "\n";
    $og = [
        'og:type' => 'article', 'og:site_name' => 'FineDots Visual Technology', 'og:url' => $url,
        'og:title' => $v('og_title') !== '' ? $v('og_title') : $seoTitle,
        'og:description' => $v('og_description') !== '' ? $v('og_description') : $desc,
        'og:image' => $image, 'og:image:alt' => $image !== '' ? $post['image_alt'] : '',
        'article:published_time' => $post['pub_date'] !== '' ? date('c', strtotime($post['pub_date'])) : '',
        'article:modified_time' => ($item['updated'] ?? '') !== '' ? date('c', strtotime($item['updated'])) : '',
        'article:section' => $post['category'],
    ];
    foreach ($og as $prop => $val) {
        if ($val !== '') {
            $out .= '    <meta property="' . $prop . '" content="' . fdc_e($val) . '">' . "\n";
        }
    }
    foreach ($post['tags'] as $tag) {
        $out .= '    <meta property="article:tag" content="' . fdc_e($tag) . '">' . "\n";
    }
    $out .= '    <meta name="twitter:card" content="' . ($image !== '' ? 'summary_large_image' : 'summary') . '">' . "\n";
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $url],
        'headline' => mb_substr($post['title'], 0, 110),
        'description' => $desc,
        'datePublished' => $post['pub_date'] !== '' ? date('c', strtotime($post['pub_date'])) : null,
        'dateModified' => ($item['updated'] ?? '') !== '' ? date('c', strtotime($item['updated'])) : null,
        'author' => $post['author'] !== '' ? array_filter(['@type' => 'Person', 'name' => $post['author'], 'jobTitle' => $post['author_designation'] ?: null, 'image' => $abs((string) ($d['author_image'] ?? '')) ?: null]) : ['@type' => 'Organization', 'name' => 'FineDots Visual Technology'],
        'publisher' => ['@type' => 'Organization', 'name' => 'FineDots Visual Technology', 'logo' => ['@type' => 'ImageObject', 'url' => FDB_SITE . '/assets/images/Logos/FineDots%20Logo.png']],
        'image' => $image !== '' ? [$image] : null,
        'articleSection' => $post['category'] ?: null,
        'keywords' => $post['tags'] ? implode(', ', $post['tags']) : null,
        'wordCount' => fdb_words($post['content_html']),
        'inLanguage' => preg_match('/[\x{0B80}-\x{0BFF}]/u', $post['title'] . ' ' . $post['excerpt']) ? 'ta' : 'en',
    ];
    $json = json_encode(array_filter($ld, static fn($x) => $x !== null && $x !== ''), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP);
    return $out . '    <script type="application/ld+json">' . $json . '</script>' . "\n";
}

function fdb_title(array $post): string
{
    $seo = trim((string) ($post['cms']['data']['seo_title'] ?? ''));
    return $seo !== '' ? $seo : $post['title'] . ' | FineDots Blog';
}

function fdb_description(array $post): string
{
    $meta = trim((string) ($post['cms']['data']['meta_description'] ?? ''));
    if ($meta !== '') {
        return $meta;
    }
    return $post['excerpt'] !== '' ? fdb_summary($post['excerpt'], 160) : $post['title'] . ' by FineDots Visual Technology.';
}

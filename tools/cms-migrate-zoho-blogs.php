<?php
/**
 * Migrate the Zoho Sites blog articles into the FineDots CMS (SSH on Hostinger, or locally).
 *
 *   php tools/cms-migrate-zoho-blogs.php --dry-run          # report only, changes nothing
 *   php tools/cms-migrate-zoho-blogs.php                    # migrate (skips articles already migrated)
 *   php tools/cms-migrate-zoho-blogs.php --update           # also refresh migrated articles nobody edited in the CMS
 *   php tools/cms-migrate-zoho-blogs.php --allow-incomplete # save incomplete articles as drafts (never published)
 *   php tools/cms-migrate-zoho-blogs.php --no-images        # keep Zoho image addresses instead of downloading
 *   php tools/cms-migrate-zoho-blogs.php --feed-file=feed.xml   # use a saved copy of the RSS feed
 *   php tools/cms-migrate-zoho-blogs.php --allow-host=cdn.example.com   # also download images from this host
 *   php tools/cms-migrate-zoho-blogs.php --json             # print the full report as JSON
 *
 * Only adds rows to cms_blogs, cms_revisions, cms_blog_authors, cms_blog_categories, cms_blog_tags and
 * cms_media, and files to public_html/uploads/cms/zoho/. Never changes Zoho Sites, blog_comments or the
 * website's blog source setting. Back up the database first. Exit code 0 = no failures.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
// Find the WMS: wms/ (local project), public_html/wms/ (Hostinger, tools/ in domains/finedots.in/)
// or public_html/ (a WMS with its own site folder).
foreach (['/wms', '/public_html/wms', '/public_html'] as $wmsDir) {
    if (is_file(dirname(__DIR__) . $wmsDir . '/includes/bootstrap.php')) {
        require dirname(__DIR__) . $wmsDir . '/includes/bootstrap.php';
        break;
    }
}
if (!defined('CMS_BOOTSTRAPPED')) {
    fwrite(STDERR, "WMS not found next to tools/ (looked for wms/, public_html/wms/, public_html/).\n");
    exit(1);
}
require_once CMS_ROOT . '/includes/blog-migration.php';

$opts = getopt('', ['dry-run', 'update', 'allow-incomplete', 'no-images', 'feed-file:', 'allow-host:', 'json', 'help']);
if (isset($opts['help'])) {
    fwrite(STDOUT, "Usage: php tools/cms-migrate-zoho-blogs.php [--dry-run] [--update] [--allow-incomplete] [--no-images] [--feed-file=feed.xml] [--allow-host=host] [--json]\n");
    exit(0);
}
if (!cms_schema_ready() || !blog_tables_ready()) {
    fwrite(STDERR, "The CMS tables are missing or the database is not configured. Run migrations/cms/*.sql first.\n");
    exit(1);
}
$feedXml = '';
if (isset($opts['feed-file'])) {
    $f = (string) $opts['feed-file'];
    if (!is_file($f)) {
        fwrite(STDERR, "Feed file not found: {$f}\n");
        exit(1);
    }
    $feedXml = (string) file_get_contents($f);
}
try {
    $report = blog_migration_run([
        'dry' => isset($opts['dry-run']),
        'update' => isset($opts['update']),
        'allow_incomplete' => isset($opts['allow-incomplete']),
        'images' => !isset($opts['no-images']),
        'feed_xml' => $feedXml,
        'hosts' => array_values(array_filter(array_map('strtolower', (array) ($opts['allow-host'] ?? [])))),
    ]);
} catch (Throwable $e) {
    fwrite(STDERR, 'Migration stopped: ' . $e->getMessage() . "\n");
    exit(1);
}
fwrite(STDOUT, isset($opts['json']) ? json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . "\n" : blog_migration_report_text($report));
fwrite(STDOUT, 'Report saved to ' . blog_migration_report_path() . "\n");
exit($report['summary']['failed'] > 0 ? 2 : 0);

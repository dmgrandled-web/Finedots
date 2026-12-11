<?php
/**
 * Import the existing website content into the FineDots CMS (SSH on Hostinger).
 *
 *   php tools/cms-import-content.php --dry-run   # preview, changes nothing
 *   php tools/cms-import-content.php             # import
 *   php tools/cms-import-content.php --file=path/to/website-content.json
 *
 * Reads migrations/cms/content/website-content.json by default. Only inserts into
 * cms_* tables; items already imported (same import key) are skipped, so CMS edits
 * are never overwritten and the command is safe to repeat. Back up the database first.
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

$opts = getopt('', ['dry-run', 'file:', 'help']);
if (isset($opts['help'])) {
    fwrite(STDOUT, "Usage: php tools/cms-import-content.php [--dry-run] [--file=website-content.json]\n");
    exit(0);
}
if (!cms_schema_ready()) {
    fwrite(STDERR, "The CMS tables are missing or the database is not configured. Run the migration first.\n");
    exit(1);
}
$path = (string) ($opts['file'] ?? cms_import_bundle_path());
if (!is_file($path)) {
    fwrite(STDERR, "Content file not found: {$path}\n");
    exit(1);
}
[$bundle, $err] = cms_import_parse((string) file_get_contents($path));
if ($err) {
    fwrite(STDERR, $err . "\n");
    exit(1);
}
$dry = isset($opts['dry-run']);
$r = cms_import_run($bundle, $dry, 'command line');

foreach (content_types() as $type => $t) {
    foreach ($r['created'][$type] ?? [] as [$title, $status]) {
        fwrite(STDOUT, sprintf("  + %-12s %s%s\n", $t['label'], $title, $status === 'published' ? '' : ' (as ' . $status . ')'));
    }
    foreach ($r['skipped'][$type] ?? [] as [$title, $why]) {
        fwrite(STDOUT, sprintf("  = %-12s %s: %s\n", $t['label'], $title, $why));
    }
}
foreach ($r['categories'] as $c) {
    fwrite(STDOUT, "  + {$c}\n");
}
foreach ($r['settings'] as $s) {
    fwrite(STDOUT, "  + setting {$s}\n");
}
foreach ($r['media']['missing'] as $m) {
    fwrite(STDOUT, "  ! media file not found: {$m}\n");
}
foreach ($r['warnings'] as $w) {
    fwrite(STDOUT, "  ! {$w}\n");
}
fwrite(STDOUT, cms_import_summary($r) . ($r['media']['existing'] ? ' ' . $r['media']['existing'] . ' media files were already registered.' : '') . "\n");
if ($dry) {
    fwrite(STDOUT, "Nothing was changed. Run without --dry-run to import.\n");
}

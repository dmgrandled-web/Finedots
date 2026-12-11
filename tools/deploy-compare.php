<?php
/**
 * Compares an extracted deployment package with the files on the server. Read-only.
 *
 *   php tools/deploy-compare.php --package=DIR [--live=DIR] [--all]
 *
 *   --package  folder where the package zip was extracted (contains _deploy/SHA256SUMS.txt),
 *              e.g. ~/domains/finedots.in/_staging
 *   --live     the live folder to compare with; default: the folder that contains tools/
 *              (~/domains/finedots.in when run from the server)
 *   --all      list every changed and new file instead of the first 200 of each
 *
 * Reports, without changing anything:
 *   - files that are new, changed or identical compared with the live server
 *   - lines in the live .htaccess files that the packaged versions do not have
 *     (production-only rules to carry over before extracting the package)
 *   - files in public_html/wms/ that exist only on the server (left from an older WMS build)
 * Also works on Windows against a downloaded copy of the live folder.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$opts = getopt('', ['package:', 'live:', 'all']);
$pkg = rtrim(str_replace('\\', '/', (string) ($opts['package'] ?? '')), '/');
$live = rtrim(str_replace('\\', '/', (string) ($opts['live'] ?? dirname(__DIR__))), '/');
if ($pkg === '' || !is_file("$pkg/_deploy/SHA256SUMS.txt")) {
    fwrite(STDERR, "Usage: php tools/deploy-compare.php --package=<folder with the extracted zip> [--live=<live folder>]\n");
    exit(1);
}
if (!is_dir("$live/public_html")) {
    fwrite(STDERR, "$live/public_html not found: pass --live=<folder that contains public_html>\n");
    exit(1);
}
$limit = isset($opts['all']) ? PHP_INT_MAX : 200;

$new = $changed = $same = $bad = [];
foreach (file("$pkg/_deploy/SHA256SUMS.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    if (!preg_match('/^([0-9a-f]{64})  (.+)$/', $line, $m)) {
        continue;
    }
    [, $sum, $rel] = $m;
    if (!is_file("$pkg/$rel") || hash_file('sha256', "$pkg/$rel") !== $sum) {
        $bad[] = $rel;
    }
    if (str_starts_with($rel, '_deploy/')) {
        continue;
    }
    if (!is_file("$live/$rel")) {
        $new[] = $rel;
    } elseif (hash_file('sha256', "$live/$rel") === $sum) {
        $same[] = $rel;
    } else {
        $changed[] = $rel;
    }
}
$show = static function (string $title, array $items) use ($limit): void {
    echo "\n== $title (" . count($items) . ")\n";
    foreach (array_slice($items, 0, $limit) as $i) {
        echo "  $i\n";
    }
    if (count($items) > $limit) {
        echo '  ... ' . (count($items) - $limit) . " more (use --all)\n";
    }
};
echo "Package: $pkg\nLive:    $live\n";
if ($bad) {
    $show('PACKAGE DAMAGED: missing or checksum differs — extract the zip again', $bad);
} else {
    echo "Package checksums: all files match _deploy/SHA256SUMS.txt\n";
}
$show('Changed (will be replaced)', $changed);
$show('New (will be added)', $new);
echo "\n== Identical (" . count($same) . ")\n";

// Production-only .htaccess lines.
foreach (['public_html/.htaccess', 'public_html/wms/.htaccess', 'public_html/uploads/cms/.htaccess'] as $h) {
    if (!is_file("$live/$h")) {
        continue;
    }
    $norm = static fn(string $f) => array_map(static fn($l) => preg_replace('/\s+/', ' ', trim($l)), file($f, FILE_IGNORE_NEW_LINES));
    $ours = array_flip(array_filter($norm("$pkg/$h"), 'strlen'));
    $only = [];
    foreach ($norm("$live/$h") as $n => $l) {
        if ($l !== '' && $l[0] !== '#' && !isset($ours[$l])) {
            $only[] = sprintf('line %d: %s', $n + 1, $l);
        }
    }
    $show("Rules only in the live $h (copy any you still need into the packaged file before extracting)", $only);
}

// Leftovers from an older WMS build.
$liveOnly = [];
$pkgSet = [];
foreach (file("$pkg/_deploy/SHA256SUMS.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
    $pkgSet[substr($line, 66)] = true;
}
if (is_dir("$live/public_html/wms")) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator("$live/public_html/wms", FilesystemIterator::SKIP_DOTS));
    foreach ($it as $f) {
        $rel = 'public_html/wms/' . str_replace('\\', '/', substr($f->getPathname(), strlen("$live/public_html/wms/")));
        if ($f->isFile() && !isset($pkgSet[$rel]) && !preg_match('#/(error_log|\.user\.ini|php\.ini)$#', $rel)) {
            $liveOnly[] = $rel;
        }
    }
}
sort($liveOnly);
$show('Only on the server in public_html/wms/ (from an older build; remove after verification)', $liveOnly);
echo "\nNothing was changed.\n";
exit($bad ? 1 : 0);

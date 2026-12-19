<?php
/**
 * Builds the WMS deployment package for Hostinger from Git.
 *
 *   php tools/wms-build-deploy-package.php [--out=DIR]
 *
 * Works the same in Windows PowerShell, macOS and Linux (needs PHP's zip extension and git on
 * PATH). Git is run without a shell and file contents are read as raw bytes, so images and fonts
 * are packaged exactly as committed, whatever the local line-ending settings.
 *
 * The zip mirrors /home/u809267209/domains/finedots.in/ on Hostinger, where the subdomain
 * wms.finedots.in has the document root public_html/wms/:
 *   finedots.in/public_html/wms/                 the complete WMS (wms/ in the repository)
 *   finedots.in/public_html/cms-cache-purge.php  website endpoint for page-cache purges
 *   finedots.in/tools/                           wms-deploy-check.php and the CMS command-line tools
 *   finedots.in/migrations/cms/                  SQL migrations and the content bundle
 *   finedots.in/private/finedots-cms.WMS-KEYS.example.php   keys to add (template, no values)
 *   finedots.in/htaccess-additions.txt           rules to add to public_html/.htaccess
 *   DEPLOYMENT.md, FILES.txt, SHA256SUMS.txt
 * Secrets, databases, backups, local tools and docs are never included. Built from HEAD:
 * commit first. After writing, the zip is reopened and every file is compared with Git.
 */

if (PHP_SAPI !== 'cli') {
    exit;
}
if (!class_exists('ZipArchive')) {
    fwrite(STDERR, "PHP's zip extension is not enabled. In php.ini, enable the line 'extension=zip' and try again.\n");
    exit(1);
}
$opts = getopt('', ['out:']);
$repo = dirname(__DIR__);
$out = rtrim(str_replace('\\', '/', $opts['out'] ?? $repo), '/');
chdir($repo);

$git = static function (array $args) use ($repo): ?string {
    $gitExe = PHP_OS_FAMILY === 'Windows'
        ? 'C:/Program Files/Git/cmd/git.exe'
        : 'git';

    $p = proc_open(
        array_merge([$gitExe], $args),
        [1 => ['pipe', 'wb'], 2 => ['pipe', 'wb']],
        $pipes,
        $repo
    );

    if (!is_resource($p)) {
        return null;
    }

    $data = stream_get_contents($pipes[1]);
    stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);

    return proc_close($p) === 0 ? (string) $data : null;
};

$head = trim((string) $git(['rev-parse', '--short', 'HEAD']));
if ($head === '') {
    fwrite(STDERR, "Not a Git checkout, or git is not on PATH.\n");
    exit(1);
}
if (trim((string) $git(['status', '--porcelain', '--untracked-files=no'])) !== '') {
    fwrite(STDERR, "Commit your changes first: the package is built from HEAD.\n");
    exit(1);
}
$ls = static function (string $dir) use ($git): array {
    return array_values(array_filter(explode("\n", str_replace("\r", '', (string) $git(['ls-tree', '-r', '--name-only', 'HEAD', $dir]))), 'strlen'));
};

$secret = '#(^|/)(finedots-cms\.php|finedots-secrets\.php|google-places\.php|gbp-oauth\.json|ga4-oauth\.(json|key)|ga4-service-account[^/]*\.json|\.env[^/]*|[^/]*\.(pem|key|sql\.gz|sqlite|db|bak|zip))$#i';
$map = [];
foreach ($ls('wms') as $p) {
    if (!preg_match($secret, $p)) {
        $map['finedots.in/public_html/wms/' . substr($p, 4)] = $p;
    }
}
if (!isset($map['finedots.in/public_html/wms/.htaccess'], $map['finedots.in/public_html/wms/includes/bootstrap.php'])) {
    fwrite(STDERR, "wms/.htaccess or wms/includes/bootstrap.php is missing from Git.\n");
    exit(1);
}
$map['finedots.in/public_html/cms-cache-purge.php'] = 'public_html/cms-cache-purge.php';
foreach (['wms-deploy-check.php', 'cms-create-admin.php', 'cms-import-content.php', 'cms-migrate-zoho-blogs.php'] as $t) {
    $map['finedots.in/tools/' . $t] = 'tools/' . $t;
}
foreach ($ls('migrations/cms') as $p) {
    $map['finedots.in/' . $p] = $p;
}
$map['finedots.in/private/finedots-cms.WMS-KEYS.example.php'] = 'docs/cms/wms-private-config.example.php';
$map['DEPLOYMENT.md'] = 'docs/cms/WMS-DEPLOYMENT.md';

$htaccess = <<<'TXT'
# Additions for /home/u809267209/domains/finedots.in/public_html/.htaccess (www.finedots.in)
# Paste each part directly BELOW this existing line:
#   RewriteRule ^quote(/.*)?$ - [END]
# Do not replace the whole file: keep everything else exactly as it is on the server.

# ---- PART 1: add when uploading the WMS (step 4 of DEPLOYMENT.md) -------------------
# ----------------------------------------------------------------------
# 0c. WMS portal. public_html/wms/ is the document root of the subdomain
#     wms.finedots.in and is served only there: /wms on any other host
#     answers 404. Requests to wms.finedots.in never get this site's
#     redirects (www, trailing slash, .php) — public_html/wms/.htaccess has
#     its own rules; the second rule is a safety net in case these rules
#     are ever evaluated for the subdomain.
# ----------------------------------------------------------------------
RewriteCond %{HTTP_HOST} !^wms\.finedots\.in(:443)?$ [NC]
RewriteRule ^wms(/.*)?$ - [R=404,L]
RewriteCond %{HTTP_HOST} ^wms\.finedots\.in(:443)?$ [NC]
RewriteRule ^ - [L]

# ---- PART 2: add ONLY after https://wms.finedots.in/ is verified (step 8) -----------
# ----------------------------------------------------------------------
# 0a. Retired CMS location. The management portal is now FineDots WMS at
#     https://wms.finedots.in/ — every old /website-manager URL is sent to the
#     WMS sign-in page with a 301 (no old file there is ever run or served).
# ----------------------------------------------------------------------
RewriteRule ^website-manager(/.*)?$ https://wms.finedots.in/ [R=301,L]

TXT;

ksort($map);
$files = [];
foreach ($map as $dest => $src) {
    $data = $git(['show', 'HEAD:' . $src]);
    if ($data === null) {
        fwrite(STDERR, "Cannot read $src from Git.\n");
        exit(1);
    }
    $files[$dest] = $data;
}
$files['finedots.in/htaccess-additions.txt'] = str_replace("\r\n", "\n", $htaccess);

// Sanity checks before writing: nothing empty, binaries look like what they claim to be.
$magic = ['png' => "\x89PNG\r\n\x1a\n", 'woff2' => 'wOF2', 'ico' => "\x00\x00\x01\x00", 'webp' => 'RIFF', 'jpg' => "\xFF\xD8\xFF", 'gif' => 'GIF8'];
$problems = [];
foreach ($files as $dest => $data) {
    $name = basename($dest);
    if ($data === '' && $name !== '.gitkeep') {
        $problems[] = "$dest is empty";
    }
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    if (isset($magic[$ext]) && !str_starts_with($data, $magic[$ext])) {
        $problems[] = "$dest does not look like a .$ext file";
    }
    if (str_ends_with($name, '.php') && !str_starts_with(ltrim($data, "\xEF\xBB\xBF"), '<?php')) {
        $problems[] = "$dest does not start with <?php";
    }
}
if ($problems) {
    fwrite(STDERR, "Package not written:\n  " . implode("\n  ", $problems) . "\n");
    exit(1);
}

$sums = '';
$list = "FineDots WMS deployment package $head\n"
    . "Upload the contents of finedots.in/ into /home/u809267209/domains/finedots.in/ as described in DEPLOYMENT.md.\n\n";
foreach ($files as $dest => $data) {
    $sums .= hash('sha256', $data) . '  ' . $dest . "\n";
    $list .= sprintf("%10s  %s\n", number_format(strlen($data)), $dest);
}
$files['FILES.txt'] = $list;
$files['SHA256SUMS.txt'] = $sums;

if (!is_dir($out) && !mkdir($out, 0775, true)) {
    fwrite(STDERR, "Cannot create $out\n");
    exit(1);
}
$zipPath = "$out/finedots-wms-deploy-$head.zip";
if (is_file($zipPath)) {
    unlink($zipPath);
}
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
    fwrite(STDERR, "Cannot write $zipPath\n");
    exit(1);
}
foreach ($files as $dest => $data) {
    $zip->addFromString($dest, $data);
}
$zip->close();

// Verify: reopen and compare every entry byte for byte.
$check = new ZipArchive();
if ($check->open($zipPath) !== true || $check->numFiles !== count($files)) {
    fwrite(STDERR, "Verification failed: $zipPath could not be reopened or has the wrong number of files.\n");
    exit(1);
}
foreach ($files as $dest => $data) {
    if ($check->getFromName($dest) !== $data) {
        fwrite(STDERR, "Verification failed for $dest\n");
        exit(1);
    }
}
$check->close();

$wmsCount = count(array_filter(array_keys($files), static fn($d) => str_starts_with($d, 'finedots.in/public_html/wms/')));
printf("Wrote %s\n%d files (%d WMS files), %s bytes; every file verified against Git.\n", $zipPath, count($files), $wmsCount, number_format(filesize($zipPath)));

<?php
/**
 * Builds the WMS (wms.finedots.in) deployment package from Git.
 *
 *   php tools/wms-build-deploy-package.php [--out=DIR]
 *
 * The zip mirrors the Hostinger folders under /home/<account>/domains/:
 *   wms.finedots.in/public_html/   the complete WMS application (wms/ in the repository)
 *   wms.finedots.in/tools/         wms-deploy-check.php (read-only) and the CMS command-line tools
 *   wms.finedots.in/migrations/    CMS migrations and content bundle (only if not yet run)
 *   wms.finedots.in/private/       finedots-cms.example.php (template; the real file is never packaged)
 *   finedots.in/public_html/       cms-cache-purge.php (the only new website file)
 *   finedots.in/htaccess-retire-website-manager.txt   rule to add after verification
 * Secrets, local tools and docs are never included. Built from HEAD; commit first.
 */

if (PHP_SAPI !== 'cli') {
    exit;
}
$opts = getopt('', ['out:']);
$out = rtrim($opts['out'] ?? sys_get_temp_dir(), '/');
chdir(dirname(__DIR__));
$git = static fn(string $args): string => (string) shell_exec('git ' . $args .  (PHP_OS_FAMILY === 'Windows' ? ' 2>NUL' : ' 2>/dev/null'));
$head = trim($git('rev-parse --short HEAD'));
if ($head === '') {
    fwrite(STDERR, "Not a Git checkout.\n");
    exit(1);
}
if (trim($git('status --porcelain --untracked-files=no')) !== '') {
    fwrite(STDERR, "Commit your changes first: the package is built from HEAD.\n");
    exit(1);
}

$map = [];
foreach (array_filter(explode("\n", $git('ls-tree -r --name-only HEAD wms/'))) as $p) {
    if (preg_match('#(^|/)(finedots-cms\.php|finedots-secrets\.php|\.env[^/]*)$#', $p)) {
        continue;
    }
    $map['wms.finedots.in/public_html/' . substr($p, 4)] = $p;
}
foreach (['wms-deploy-check.php', 'cms-create-admin.php', 'cms-import-content.php', 'cms-migrate-zoho-blogs.php'] as $t) {
    $map['wms.finedots.in/tools/' . $t] = 'tools/' . $t;
}
foreach (array_filter(explode("\n", $git('ls-tree -r --name-only HEAD migrations/cms/'))) as $p) {
    $map['wms.finedots.in/' . $p] = $p;
}
$map['wms.finedots.in/private/finedots-cms.example.php'] = 'docs/cms/wms-private-config.example.php';
$map['finedots.in/public_html/cms-cache-purge.php'] = 'public_html/cms-cache-purge.php';
$map['finedots.in/private/finedots-cms.example.php'] = 'docs/cms/finedots-cms.example.php';
$map['DEPLOYMENT.md'] = 'docs/cms/WMS-DEPLOYMENT.md';

$retire = "# Add these lines to public_html/.htaccess on www.finedots.in, directly below the line\n"
    . "#   RewriteRule ^quote(/.*)?$ - [END]\n"
    . "# ONLY after https://wms.finedots.in/ has been verified (DEPLOYMENT.md, step 7).\n\n"
    . "# 0a. Retired CMS location: the portal moved to https://wms.finedots.in/\n"
    . "RewriteRule ^website-manager(/.*)?$ - [G,L]\n";

$name = "finedots-wms-deploy-$head";
$zipPath = "$out/$name.zip";
@unlink($zipPath);
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
    fwrite(STDERR, "Cannot write $zipPath\n");
    exit(1);
}
$list = "FineDots WMS deployment package $head\n\n";
ksort($map);
foreach ($map as $dest => $src) {
    $data = $git('show ' . escapeshellarg('HEAD:' . $src));
    $zip->addFromString($dest, $data);
    $list .= sprintf("%-10s %s\n", number_format(strlen($data)), $dest);
}
$zip->addFromString('finedots.in/htaccess-retire-website-manager.txt', $retire);
$list .= sprintf("%-10s %s\n", number_format(strlen($retire)), 'finedots.in/htaccess-retire-website-manager.txt');
$zip->addFromString('FILES.txt', $list);
$zip->close();
echo "Wrote $zipPath (" . (count($map) + 1) . " files)\n";

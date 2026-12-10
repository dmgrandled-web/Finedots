<?php
/**
 * Builds the FineDots CMS deployment package from Git (Phase 6).
 *
 *   php tools/cms-build-deploy-package.php [--base=origin/main] [--out=DIR]
 *
 * Collects every file changed between --base (what is on the live site) and HEAD that belongs
 * on the server, keeps the server folder layout (public_html/, migrations/, tools/), and writes
 * tools/deploy-manifest.json with SHA-256 hashes before and after, used by
 * tools/cms-deploy-check.php. Docs, local development tools and secrets are never included.
 */

if (PHP_SAPI !== 'cli') {
    exit;
}
$opts = getopt('', ['base:', 'out:']);
$base = $opts['base'] ?? 'origin/main';
$out = rtrim($opts['out'] ?? sys_get_temp_dir(), '/');
$repo = dirname(__DIR__);
chdir($repo);

$git = static function (string $args) {
    $res = shell_exec('git ' . $args . (PHP_OS_FAMILY === 'Windows' ? ' 2>NUL' : ' 2>/dev/null'));
    return $res === null ? '' : $res;
};
$head = trim($git('rev-parse --short HEAD'));
$baseSha = trim($git('rev-parse --short ' . escapeshellarg($base)));
if ($head === '' || $baseSha === '') {
    fwrite(STDERR, "Not a Git checkout, or base '$base' not found.\n");
    exit(1);
}
if (trim($git('status --porcelain --untracked-files=no')) !== '') {
    fwrite(STDERR, "Commit your changes first: the package is built from HEAD.\n");
    exit(1);
}

// CLI tools that load the CMS travel in the WMS package (tools/wms-build-deploy-package.php).
$serverTools = ['tools/cms-deploy-check.php'];
$deployable = static function (string $p) use ($serverTools): bool {
    if (in_array($p, $serverTools, true) || str_starts_with($p, 'migrations/cms/')) {
        return true;
    }
    if (!str_starts_with($p, 'public_html/')) {
        return false;
    }
    // never ship secrets, examples or Git housekeeping
    return !preg_match('#(^|/)(\.gitignore|\.env[^/]*|finedots-secrets\.php|finedots-cms\.php|[^/]*\.example(\.php)?)$#', $p);
};

$files = [];
$deleted = [];
foreach (array_filter(explode("\n", $git('diff --name-status --no-renames ' . escapeshellarg($base) . ' HEAD'))) as $line) {
    [$status, $path] = explode("\t", $line, 2);
    if (!$deployable($path)) {
        continue;
    }
    if ($status === 'D') {
        $deleted[] = $path;
        continue;
    }
    $before = $status === 'A' ? null : hash('sha256', (string) $git('show ' . escapeshellarg($base . ':' . $path)));
    $files[] = ['path' => $path, 'action' => $status === 'A' ? 'add' : 'replace', 'before' => $before, 'after' => hash('sha256', (string) $git('show ' . escapeshellarg('HEAD:' . $path)))];
}
// the checker and its manifest always travel with the package
foreach ($serverTools as $t) {
    if (!in_array($t, array_column($files, 'path'), true) && is_file($t)) {
        $files[] = ['path' => $t, 'action' => 'add', 'before' => null, 'after' => hash('sha256', (string) $git('show ' . escapeshellarg('HEAD:' . $t)))];
    }
}
usort($files, static fn($a, $b) => strcmp($a['path'], $b['path']));

$manifest = ['package' => 'finedots-cms', 'base' => $base . ' @ ' . $baseSha, 'head' => $head, 'built_at' => date('c'), 'files' => $files, 'deleted_in_git' => $deleted];
$name = "finedots-cms-deploy-$head";
$zipPath = "$out/$name.zip";
@unlink($zipPath);
$zip = new ZipArchive();
if ($zip->open($zipPath, ZipArchive::CREATE) !== true) {
    fwrite(STDERR, "Cannot write $zipPath\n");
    exit(1);
}
foreach ($files as $f) {
    $zip->addFromString($f['path'], (string) $git('show ' . escapeshellarg('HEAD:' . $f['path'])));
}
$zip->addFromString('tools/deploy-manifest.json', json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES));
$list = "FineDots CMS deployment package $head (changes since $base @ $baseSha)\n\n";
foreach ($files as $f) {
    $list .= str_pad(strtoupper($f['action']), 8) . $f['path'] . "\n";
}
$zip->addFromString('FILES.txt', $list);
$zip->close();

echo "Wrote $zipPath\n";
printf("%d files (%d new, %d replaced)%s\n", count($files), count(array_filter($files, static fn($f) => $f['action'] === 'add')), count(array_filter($files, static fn($f) => $f['action'] === 'replace')), $deleted ? ', ' . count($deleted) . ' deleted in Git (not removed on the server): ' . implode(', ', $deleted) : '');

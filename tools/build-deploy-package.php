<?php
/**
 * Builds the complete FineDots production deployment package (website + WMS) from Git.
 *
 *   php tools/build-deploy-package.php [--out=DIR] [--split-mb=N] [--no-lint]
 *
 * Works the same in Windows PowerShell, macOS and Linux. Needs PHP 8.1+ with the zip extension
 * and git on PATH. Git is run without a shell and every file is read from the HEAD commit as raw
 * bytes, so images, fonts and PDFs are packaged exactly as committed whatever the local
 * line-ending settings, and uncommitted or untracked local files never get in.
 *
 * The zip mirrors /home/u809267209/domains/finedots.in/ on Hostinger, so it is extracted there:
 *   public_html/          the official website (www.finedots.in)
 *   public_html/wms/      the WMS (document root of wms.finedots.in), from wms/ in the repository
 *   private/finedots-cms.TEMPLATE.php   configuration template only (no values, never read by PHP)
 *   migrations/cms/, migrations/portal/ SQL migrations (all non-destructive) and the content bundle
 *   tools/                deployment check, live comparison and CMS command-line tools
 *   _deploy/              README-FIRST.md, MANIFEST.md, FILES.txt, SHA256SUMS.txt,
 *                         check-migrations.sql, htaccess-retire-website-manager.txt
 *
 * Never included: .git, node_modules, development sources and editor settings, package files,
 * Markdown notes, SQL dumps, ZIP files, installers, logs, uploaded media, private configuration,
 * credentials and keys. The /website-manager retirement rule is taken out of the website
 * .htaccess (it is added later, after the new portal is verified).
 *
 * --split-mb=N  also write the same files as several smaller zips (each at most about N MB,
 *               each extracted in the same place) for upload limits.
 * --no-lint     skip the PHP syntax check of every packaged .php file.
 *
 * After writing, every zip is reopened and every entry compared byte for byte with Git.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
if (!class_exists('ZipArchive')) {
    fwrite(STDERR, "PHP's zip extension is not enabled. In php.ini, enable the line 'extension=zip' and try again.\n");
    exit(1);
}
$opts = getopt('', ['out:', 'split-mb:', 'no-lint']);
$repo = dirname(__DIR__);
$out = rtrim(str_replace('\\', '/', $opts['out'] ?? $repo), '/');
$splitMb = isset($opts['split-mb']) ? max(20, (int) $opts['split-mb']) : 0;
chdir($repo);
$fail = static function (string $msg): never {
    fwrite(STDERR, $msg . "\n");
    exit(1);
};
$step = static fn(string $msg) => print("- $msg\n");

/** Run a program without a shell; returns stdout as raw bytes, or null on failure. */
$run = static function (array $cmd, ?string $stdin = null) use ($repo): ?string {
    $spec = [1 => ['pipe', 'wb'], 2 => ['pipe', 'wb']];
    if ($stdin !== null) {
        $spec[0] = ['pipe', 'rb'];
    }
    $p = proc_open($cmd, $spec, $pipes, $repo);
    if (!is_resource($p)) {
        return null;
    }
    if ($stdin !== null) {
        fwrite($pipes[0], $stdin);
        fclose($pipes[0]);
    }
    $data = stream_get_contents($pipes[1]);
    stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    return proc_close($p) === 0 ? (string) $data : null;
};
$git = static fn(array $args) => $run(array_merge(['git'], $args));

/* ------------------------------------------------------------ Git state -- */
$head = trim((string) $git(['rev-parse', '--short=7', 'HEAD']));
if ($head === '') {
    $fail('Not a Git checkout, or git is not on PATH.');
}
$headFull = trim((string) $git(['rev-parse', 'HEAD']));
$headDate = trim((string) $git(['log', '-1', '--format=%cI', 'HEAD']));
$branch = trim((string) $git(['rev-parse', '--abbrev-ref', 'HEAD']));
if (trim((string) $git(['status', '--porcelain', '--untracked-files=no'])) !== '') {
    $fail('Commit your changes first: the package is built from the HEAD commit only.');
}
// One listing with modes and sizes: "<mode> blob <sha> <size>\t<path>".
$tree = [];
foreach (explode("\0", (string) $git(['ls-tree', '-r', '-l', '-z', 'HEAD'])) as $line) {
    if (preg_match('/^(\d+) (\w+) ([0-9a-f]+)\s+(\S+)\t(.+)$/s', $line, $m) && $m[2] === 'blob') {
        $tree[$m[5]] = ['mode' => $m[1], 'size' => (int) $m[4]];
    }
}
if (!$tree) {
    $fail('Cannot list the files of HEAD.');
}

/* ------------------------------------------------------ What goes where -- */
// Never packaged anywhere: secrets, credentials, databases, archives, installers, logs.
$secret = '#(^|/)(finedots-cms\.php|finedots-secrets\.php|google-places\.php|gbp-oauth\.json|ga4-oauth\.json|ga4-service-account[^/]*\.json|[^/]*\.env(\.[^/]*)?|\.env[^/]*|makehash\.php|[^/]*\.(pem|key|p12|pfx|sql|sql\.gz|sqlite|sqlite3|db|bak|zip|7z|rar|tar|gz|exe|msi|log))$#i';
// Not deployed from public_html (development sources, editor settings, notes, old copies).
// Paths are relative to public_html/; each reason appears in the manifest.
$siteExclude = [
    '#^\.vscode/#' => 'editor settings',
    '#^kpi/#' => 'KPI app source code (the live /kpi build is left as it is)',
    '#^my-project/#' => 'React project source code (not part of the website)',
    '#^scripts/#' => 'build scripts (their output is already in assets/ and includes/)',
    '#^oldcode/#' => 'old page copies (text files)',
    '#^php/#' => 'old PHP copies',
    '#^public_html/#' => 'stray nested public_html folder',
    '#(^|/)node_modules/#' => 'node_modules',
    '#^wms/#' => 'the WMS comes from wms/ in the repository',
    '#^website-manager/#' => 'old CMS location',
    '#^uploads/(?!cms/\.htaccess$)#' => 'uploaded media is never overwritten',
    '#^portal/data/(?!\.htaccess$)#' => 'employee portal data is never overwritten',
    '#^quote/cpq/grandled/config\.js$#' => 'CPQ client configuration (the live copy is kept)',
    '#(^|/)\.gitignore$#' => 'Git file',
    '#(^|/)\.gitattributes$#' => 'Git file',
    '#(^|/)package(-lock)?\.json$#' => 'npm file',
    '#(^|/)tailwind\.config\.js$#' => 'build configuration',
    '#\.md$#i' => 'notes',
];
$map = [];          // zip path => repository path
$excluded = [];     // repository path => reason
foreach ($tree as $p => $info) {
    if ($info['mode'] === '120000' || $info['mode'] === '160000') {
        $excluded[$p] = 'symbolic link or submodule';
        continue;
    }
    if (preg_match($secret, $p)) {
        $excluded[$p] = preg_match('/\\.(sql|exe|msi|zip|7z|rar|tar|gz|log)$/i', $p) ? 'SQL file, installer, archive or log' : 'secret or credential file';
        continue;
    }
    if (str_starts_with($p, 'public_html/')) {
        $rel = substr($p, 12);
        foreach ($siteExclude as $re => $why) {
            if (preg_match($re, $rel)) {
                $excluded[$p] = $why;
                continue 2;
            }
        }
        $map['public_html/' . $rel] = $p;
    } elseif (str_starts_with($p, 'wms/')) {
        $map['public_html/wms/' . substr($p, 4)] = $p;
    } elseif (str_starts_with($p, 'migrations/')) {
        $map[$p] = $p;
    }
}
// Non-destructive portal migrations (the .sql files are excluded from public_html above).
foreach ($tree as $p => $_) {
    if (preg_match('#^public_html/portal/api/migrations/([^/]+\.mysql\.sql)$#', $p, $m)) {
        $map['migrations/portal/' . $m[1]] = $p;
        unset($excluded[$p]);
    }
}
// SQL migrations in migrations/ are wanted even though *.sql is excluded elsewhere.
foreach ($tree as $p => $_) {
    if (preg_match('#^migrations/.+\.sql$#', $p)) {
        $map[$p] = $p;
        unset($excluded[$p]);
    }
}
$serverTools = ['wms-deploy-check.php', 'deploy-compare.php', 'cms-create-admin.php', 'cms-import-content.php', 'cms-migrate-zoho-blogs.php'];
foreach ($serverTools as $t) {
    $map['tools/' . $t] = 'tools/' . $t;
}
$map['private/finedots-cms.TEMPLATE.php'] = 'docs/cms/finedots-cms.production-template.php';
$map['_deploy/README-FIRST.md'] = 'docs/cms/HOSTINGER-REDEPLOY.md';
foreach ($map as $dest => $src) {
    if (!isset($tree[$src])) {
        $fail("$src is missing from the HEAD commit.");
    }
}
foreach (['public_html/.htaccess', 'public_html/index.php', 'public_html/includes/cms.php', 'public_html/cms-cache-purge.php', 'public_html/uploads/cms/.htaccess',
          'public_html/wms/.htaccess', 'public_html/wms/includes/bootstrap.php', 'public_html/wms/includes/.htaccess', 'public_html/wms/robots.txt'] as $must) {
    isset($map[$must]) || $fail("Required file $must is not in the package.");
}
$step(sprintf('%d files selected from %s (%s), %d left out', count($map), $head, $branch, count($excluded)));

/* --------------------------------------------------------------- Read -- */
// Files are staged on disk (not kept in memory), so the default PHP memory_limit is enough.
$stage = rtrim(str_replace('\\', '/', sys_get_temp_dir()), '/') . '/fd-deploy-' . $head . '-' . bin2hex(random_bytes(4));
$rmTree = static function (string $dir) use (&$rmTree): void {
    foreach (is_dir($dir) ? (scandir($dir) ?: []) : [] as $e) {
        if ($e !== '.' && $e !== '..') {
            is_dir("$dir/$e") ? $rmTree("$dir/$e") : @unlink("$dir/$e");
        }
    }
    @rmdir($dir);
};
register_shutdown_function(static fn() => $rmTree($stage));
$files = []; // zip path => staged file
$put = static function (string $dest, string $data) use (&$files, $stage, $fail): void {
    $path = "$stage/$dest";
    if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0775, true) || file_put_contents($path, $data) !== strlen($data)) {
        $fail("Cannot write the staging file $path");
    }
    $files[$dest] = $path;
};
$get = static function (string $dest) use (&$files): string {
    return (string) file_get_contents($files[$dest]);
};
foreach ($map as $dest => $src) {
    $path = "$stage/$dest";
    if (!is_dir(dirname($path)) && !mkdir(dirname($path), 0775, true)) {
        $fail("Cannot create the staging folder for $dest");
    }
    $p = proc_open(['git', 'cat-file', 'blob', 'HEAD:' . $src], [1 => ['file', $path, 'wb'], 2 => ['pipe', 'wb']], $pipes, $repo);
    $ok = is_resource($p);
    if ($ok) {
        stream_get_contents($pipes[2]);
        fclose($pipes[2]);
        $ok = proc_close($p) === 0;
    }
    clearstatcache(true, $path);
    if (!$ok || !is_file($path) || filesize($path) !== $tree[$src]['size']) {
        $fail("Cannot read $src from Git (or its size differs from the commit).");
    }
    $files[$dest] = $path;
}

/* ------------------------------------------- Website .htaccess for now -- */
$ht = $get('public_html/.htaccess');
$retireRe = '/# -{20,}\r?\n# 0a\. Retired CMS location\..*?RewriteRule \^website-manager\(\/\.\*\)\?\$ (- \[G,L\]|https:\/\/wms\.finedots\.in\/ \[R=301,L\])\r?\n/s';
if (preg_match($retireRe, $ht, $m)) {
    $note = "# ----------------------------------------------------------------------\n"
        . "# 0a. (Not active yet.) The old /website-manager keeps working until the\n"
        . "#     new portal at https://wms.finedots.in/ is verified. Then add the rule\n"
        . "#     from _deploy/htaccess-retire-website-manager.txt here.\n"
        . "# ----------------------------------------------------------------------\n";
    $ht = str_replace($m[0], str_contains($ht, "\r\n") ? str_replace("\n", "\r\n", $note) : $note, $ht);
}
if (str_contains($ht, 'website-manager(/.*)?$ - [G') || str_contains($ht, 'website-manager(/.*)?$ https://wms.finedots.in/ [R=301')) {
    $fail('Could not take the /website-manager retirement rule out of public_html/.htaccess.');
}
foreach (['RewriteRule ^quote(/.*)?$ - [END]' => '0b /quote rule', 'RewriteCond %{HTTP_HOST} !^wms\.finedots\.in(:443)?$ [NC]' => '0c WMS host rule', 'RewriteRule ^wms(/.*)?$ - [R=404,L]' => '0c /wms 404 rule', 'RewriteRule ^portal(?:/.*)?$ - [END]' => 'employee portal rule'] as $needle => $what) {
    str_contains($ht, $needle) || $fail("public_html/.htaccess lacks the $what.");
}
$put('public_html/.htaccess', $ht);
$wmsHt = $get('public_html/wms/.htaccess');
str_contains($wmsHt, 'RewriteCond %{HTTP_HOST} !^wms\.finedots\.in(:443)?$ [NC]') || $fail('public_html/wms/.htaccess lacks the host lock.');
$step('website .htaccess: 0b /quote, 0c WMS host lock and portal rules present; /website-manager retirement held back');

$put('_deploy/htaccess-retire-website-manager.txt', <<<'TXT'
# Add ONLY after https://wms.finedots.in/ has been verified (README-FIRST.md, step 9).
# File: /home/u809267209/domains/finedots.in/public_html/.htaccess
# Replace the "0a. (Not active yet.)" comment block with these lines. Every old
# /website-manager URL is then sent to the WMS sign-in page with a 301, even if old files
# are still on the server (they are never run or served).

# ----------------------------------------------------------------------
# 0a. Retired CMS location. The management portal is now FineDots WMS at
#     https://wms.finedots.in/ — every old /website-manager URL (login,
#     admin pages, API endpoints, assets) is sent to the WMS sign-in page.
# ----------------------------------------------------------------------
RewriteRule ^website-manager(/.*)?$ https://wms.finedots.in/ [R=301,L]

TXT);

/* ----------------------------------------------------------- Migrations -- */
$migrations = []; // file => [tables]
foreach ($files as $dest => $path) {
    if (preg_match('#^migrations/.+\.sql$#', $dest)) {
        $data = $get($dest);
        $code = preg_replace(['#/\*.*?\*/#s', '/^\s*--.*$/m', '/^\s*#.*$/m'], '', $data); // statements only
        preg_match_all('/^\s*CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?([A-Za-z0-9_]+)`?/im', $code, $mm);
        $migrations[$dest] = array_values(array_unique($mm[1]));
        if (preg_match('/^\s*(DROP|TRUNCATE|DELETE|UPDATE|ALTER|RENAME|REPLACE)\b/im', $code, $bad)) {
            $fail("$dest contains a {$bad[1]} statement: migrations in the package must be non-destructive.");
        }
        if (preg_match('/^\s*CREATE\s+TABLE\s+(?!IF\s+NOT\s+EXISTS)/im', $code)) {
            $fail("$dest has a CREATE TABLE without IF NOT EXISTS.");
        }
        if (preg_match('/^\s*INSERT\s+(?!IGNORE)/im', $code)) {
            $fail("$dest has an INSERT that is not INSERT IGNORE.");
        }
    }
}
ksort($migrations);
$sel = [];
foreach ($migrations as $f => $tables) {
    foreach ($tables as $t) {
        $sel[] = sprintf("  SELECT '%s' AS table_name, '%s' AS run_file", $t, $f);
    }
}
$put('_deploy/check-migrations.sql', "-- FineDots: which migrations still need to run? READ-ONLY (it changes nothing).\n"
    . "-- phpMyAdmin: select the database u809267209_FineDots, open the SQL tab, paste everything\n"
    . "-- below and click Go. Every row returned is a missing table, with the file that creates it.\n"
    . "-- No rows = all migrations are already applied: run nothing.\n\n"
    . "SELECT e.table_name AS missing_table, e.run_file\nFROM (\n" . implode("\n  UNION ALL\n", $sel) . "\n) AS e\n"
    . "LEFT JOIN information_schema.tables t\n  ON t.table_schema = DATABASE() AND t.table_name = e.table_name\n"
    . "WHERE t.table_name IS NULL\nORDER BY e.run_file, e.table_name;\n");
$step(sprintf('%d migration files checked: all CREATE TABLE IF NOT EXISTS / INSERT IGNORE only', count($migrations)));

/* --------------------------------------------------------- Verification -- */
$magic = [
    'png' => ["\x89PNG\r\n\x1a\n"], 'jpg' => ["\xFF\xD8\xFF"], 'jpeg' => ["\xFF\xD8\xFF"], 'gif' => ['GIF87a', 'GIF89a'],
    'webp' => ['RIFF'], 'avif' => [], 'ico' => ["\x00\x00\x01\x00"], 'woff2' => ['wOF2'], 'woff' => ['wOFF'],
    'pdf' => ['%PDF-'], 'mp4' => [], 'ttf' => ["\x00\x01\x00\x00", 'true', 'OTTO'], 'otf' => ['OTTO'],
];
$problems = [];
$binary = 0;
foreach ($files as $dest => $path) {
    $name = basename($dest);
    $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
    $data = (string) file_get_contents($path, false, null, 0, 4096); // the start is enough here
    if ($data === '' && !in_array($name, ['.gitkeep', 'index.html'], true)) {
        $problems[] = "$dest is empty";
    }
    if (isset($magic[$ext])) {
        $binary++;
        $ok = $magic[$ext] === [];
        foreach ($magic[$ext] as $sig) {
            $ok = $ok || str_starts_with($data, $sig);
        }
        if ($ext === 'webp' && substr($data, 8, 4) !== 'WEBP') {
            $ok = false;
        }
        if (in_array($ext, ['avif', 'mp4'], true) && substr($data, 4, 4) !== 'ftyp') {
            $ok = false;
        }
        if (!$ok) {
            $problems[] = "$dest does not look like a .$ext file";
        }
    }
    if ($ext === 'svg' && !preg_match('/<svg[\s>]/i', substr($data, 0, 4096))) {
        $problems[] = "$dest does not look like an SVG file";
    }
    if (preg_match('/^(\.git|node_modules)$/', $name) || preg_match('#(^|/)(\.git|node_modules)/#', $dest)) {
        $problems[] = "$dest must not be packaged";
    }
}
// Credential patterns in text files (values, not key names).
$leak = '/(define\(\s*[\'"]DB_PASS(?:WORD)?[\'"]\s*,\s*[\'"][^\'"\s]{4,}[\'"]|[\'"](?:db_pass|DB_PASS|password|client_secret|api_key)[\'"]\s*=>\s*[\'"][^\'"\s]{6,}[\'"]|\$(?:db_?pass|password)\s*=\s*[\'"][^\'"\s]{6,}[\'"]|-----BEGIN [A-Z ]*PRIVATE KEY-----|AKIA[0-9A-Z]{16}|sk_live_[0-9A-Za-z]{10,}|xox[bap]-[0-9A-Za-z-]{10,}|"private_key"\s*:\s*"-----)/';
foreach ($files as $dest => $path) {
    if (!isset($magic[strtolower(pathinfo($dest, PATHINFO_EXTENSION))]) && filesize($path) < 8388608 && preg_match($leak, (string) file_get_contents($path), $m)) {
        $problems[] = "$dest looks like it contains a credential (" . substr($m[0], 0, 18) . '...)';
    }
}
if ($problems) {
    $fail("Package not written:\n  " . implode("\n  ", $problems));
}
$step("$binary binary files match their file signatures; no empty files; no credentials found");

$linted = 0;
if (!isset($opts['no-lint'])) {
    foreach ($files as $dest => $path) {
        if (str_ends_with($dest, '.php')) {
            $r = $run([PHP_BINARY, '-n', '-l', $path]);
            if ($r === null) {
                $fail("PHP syntax error in $dest (run: php -l on the file in the repository)");
            }
            $linted++;
        }
    }
    $step("$linted PHP files pass php -l");
}

/* ----------------------------------------------------------- Manifests -- */
$hidden = array_values(array_filter(array_keys($files), static fn($d) => str_starts_with(basename($d), '.')));
sort($hidden);
$bytes = array_sum(array_map('filesize', $files));
$group = static function (string $dest): string {
    return match (true) {
        str_starts_with($dest, 'public_html/wms/') => 'WMS (public_html/wms/)',
        str_starts_with($dest, 'public_html/') => 'Website (public_html/)',
        str_starts_with($dest, 'migrations/') => 'Migrations (migrations/)',
        str_starts_with($dest, 'tools/') => 'Tools (tools/)',
        str_starts_with($dest, 'private/') => 'Private template (private/)',
        default => 'Deployment notes (_deploy/)',
    };
};
$groups = [];
foreach ($files as $dest => $path) {
    $g = $group($dest);
    $groups[$g] ??= [0, 0];
    $groups[$g][0]++;
    $groups[$g][1] += filesize($path);
}
$mb = static fn(int $b) => number_format($b / 1048576, 1) . ' MB';
$topDirs = [];
foreach (array_keys($files) as $dest) {
    if (preg_match('#^public_html/([^/]+)/#', $dest, $m) && $m[1] !== 'wms') {
        $topDirs[$m[1]] = true;
    }
}
$topDirs = array_keys($topDirs);
sort($topDirs);
$topFiles = array_values(array_filter(array_map(static fn($d) => preg_match('#^public_html/([^/]+)$#', $d, $m) ? $m[1] : null, array_keys($files))));
sort($topFiles);
$excludedSummary = [];
foreach ($excluded as $p => $why) {
    $key = (preg_match('#^public_html/([^/]+/)#', $p, $m) ? 'public_html/' . $m[1] : $p) . "\0" . $why;
    $excludedSummary[$key] ??= [$why, 0, $p];
    $excludedSummary[$key][1]++;
}
ksort($excludedSummary);
$migLines = '';
foreach ($migrations as $f => $tables) {
    $migLines .= "- `$f` creates: " . ($tables ? implode(', ', $tables) : '(no tables; settings only)') . "\n";
}
$groupLines = '';
foreach ($groups as $g => [$n, $b]) {
    $groupLines .= '| ' . $g . ' | ' . $n . ' | ' . $mb($b) . " |\n";
}
$fileCount = count($files) + 2; // + FILES.txt and SHA256SUMS.txt
$bytesMb = $mb($bytes);
$topFilesTxt = implode(', ', array_map(static fn($f) => "`$f`", $topFiles));
$topDirsTxt = implode(', ', array_map(static fn($f) => "`$f/`", $topDirs));
$hiddenTxt = implode("\n", array_map(static fn($h) => "- `$h`", $hidden));
$lintTxt = $linted ? "$linted PHP files pass `php -l`" : 'PHP lint skipped';
$exLines = '';
foreach ($excludedSummary as $k => [$why, $n, $first]) {
    $exLines .= '| `' . ($n === 1 ? $first : strstr($k, "\0", true)) . "` | $n | $why |\n";
}

$manifest = <<<MD
# FineDots production deployment manifest

Package `finedots-deploy-$head.zip`, built from commit `$headFull` ($headDate, branch `$branch`).
$bytesMb uncompressed, $fileCount files. Extract it in `/home/u809267209/domains/finedots.in/`.
Step-by-step instructions: `_deploy/README-FIRST.md`.

## 1. Files to upload

The whole zip, extracted in `/home/u809267209/domains/finedots.in/`. Every file is listed with its size in
`_deploy/FILES.txt` and its SHA-256 checksum in `_deploy/SHA256SUMS.txt`.

| Part | Files | Size |
|---|---:|---:|
$groupLines

Website top-level files: $topFilesTxt

Website folders: $topDirsTxt

Hidden files in the package (File Manager hides some of them; they must be present after extracting):
$hiddenTxt

## 2. Files to preserve (not in the package, never overwritten or deleted)

- `private/finedots-cms.php`, `private/finedots-secrets.php`, `private/google-places.php`, `private/gbp-oauth.json`,
  `private/ga4-service-account*.json`, `private/cms-cache/` and every other file in `private/`
  (database, newsletter, Google, Zoho settings and existing administrator credentials)
- `public_html/uploads/` and everything under it (CMS media, blog images, brochures, documents), except
  `public_html/uploads/cms/.htaccess`, which blocks scripts in that folder and is refreshed
- `public_html/portal/data/` (employee portal data), except its `.htaccess`
- `public_html/quote/cpq/grandled/config.js` (CPQ client configuration)
- `public_html/kpi/` (live KPI app build), `public_html/website-manager/` (old CMS, until step 9)
- Any other file on the server that is not in the package: extracting a zip adds and replaces files but never deletes any
- The database `u809267209_FineDots`: no table is dropped, emptied or recreated; administrator accounts and passwords are reused as they are

## 3. Files to replace

Every package file that already exists on the server is replaced by the packaged version. That is the website
code (PHP pages, `includes/`, `assets/`, product and solution pages and images, `portal/`, `quote/` except
`config.js`), the website `.htaccess`, and the whole WMS in `public_html/wms/` (including the older build that
currently answers "not available yet").

Left out of the package on purpose:

| Repository path | Files | Reason |
|---|---:|---|
$exLines

To see exactly which files are new, changed or identical on the server, and which `.htaccess` lines exist only
on the server, upload the package to a staging folder and run `php tools/deploy-compare.php` over SSH (optional,
README-FIRST.md step 3).

## 4. Obsolete files that can be removed after verification

Only after the website and the WMS have both been verified (README-FIRST.md step 9), and after a backup:
- `public_html/website-manager/` (old CMS; first add the redirect rule from `_deploy/htaccess-retire-website-manager.txt`)
- Development leftovers, if they are on the server: `public_html/oldcode/`, `public_html/php/`,
  `public_html/public_html/`, `public_html/scripts/`, `public_html/my-project/`, `public_html/.vscode/`,
  `public_html/winstall-PHP_PHP_8_2.exe`, `public_html/package.json`, `public_html/package-lock.json`,
  `public_html/tailwind.config.js`, `public_html/*.md`, `public_html/quote/cpq/grandled/*.sql`,
  `public_html/portal/api/migrations/*.sql` (copies are in `migrations/portal/`)
- Files that `tools/deploy-compare.php` reports as "only on the server" inside `public_html/wms/` (left from an older WMS build)
- `_deploy/` and the uploaded zip itself
Keep `public_html/kpi/` unless you are sure https://www.finedots.in/kpi is no longer used.

## 5. Required production configuration

File `/home/u809267209/domains/finedots.in/private/finedots-cms.php` (permissions 600), shared by the website,
the WMS and the old CMS. Template: `private/finedots-cms.TEMPLATE.php` (never read by PHP). Keys:

| Key | Value | Why |
|---|---|---|
| `enabled` | `true` | Opens the WMS. Missing or false = "The FineDots management portal is not available yet." (HTTP 503) |
| `wms_base_url` | `'https://wms.finedots.in'` | The only host the WMS answers on; used in email and Google links |
| `public_site_url` | `'https://www.finedots.in'` | Website links, previews and media URLs |
| `cache_purge_secret` | 64 random letters and digits | Lets the WMS refresh the website's page cache after each change |
| `public_enabled` | keep the current value | `true` = the website shows CMS content |
| database | nothing to add | Read from `private/finedots-secrets.php` (DB_*), or from `db_*` keys already in the file |

When the WMS answers 503, the PHP error log (hPanel → Advanced → PHP error logs, or `public_html/wms/error_log`)
says whether the file was not found or `'enabled' => true` is missing, with the exact path it looked at.

## 6. Required SQL migrations

All migrations are non-destructive and safe to re-run (CREATE TABLE IF NOT EXISTS, INSERT IGNORE; no DROP,
ALTER, UPDATE or DELETE; checked by the package builder):
$migLines
Run `_deploy/check-migrations.sql` in phpMyAdmin first. It is read-only and lists only the tables that are missing,
with the file to run. No rows returned = nothing to run. If the CMS already works on the old `/website-manager`, the
first file is already applied; the blog file is needed only if `cms_blog_authors` / `cms_blog_tags` are missing.
Never run anything that resets or recreates the database.

## 7. Exact Hostinger upload locations

| Package path | Server path |
|---|---|
| `public_html/` | `/home/u809267209/domains/finedots.in/public_html/` (www.finedots.in) |
| `public_html/wms/` | `/home/u809267209/domains/finedots.in/public_html/wms/` (document root of wms.finedots.in) |
| `private/finedots-cms.TEMPLATE.php` | `/home/u809267209/domains/finedots.in/private/` |
| `migrations/` | `/home/u809267209/domains/finedots.in/migrations/` |
| `tools/` | `/home/u809267209/domains/finedots.in/tools/` |
| `_deploy/` | `/home/u809267209/domains/finedots.in/_deploy/` (notes; delete after deployment) |

The zip is uploaded to `/home/u809267209/domains/finedots.in/` and extracted in that same folder.

## 8. Backup and rollback

Before: in hPanel create a full backup (Websites → Backups → generate), download a zip of `public_html/` from
File Manager (or at least of `public_html/.htaccess`, `public_html/wms/` and `public_html/includes/`), download
`private/finedots-cms.php`, and export the database in phpMyAdmin (Export → Quick → SQL).
Rollback: restore the downloaded `public_html` zip (extract over `public_html/`) or the hPanel backup; restore the
old `.htaccess`; set `'enabled' => false` to close the WMS at once. The database needs no rollback: the migrations
only add missing tables. Details: README-FIRST.md, "If something goes wrong".

## 9. Security verification

- https://www.finedots.in/wms/ and https://finedots.in/wms/ → 404 (both in `.htaccess` and in PHP)
- http://wms.finedots.in/ → redirects to https://wms.finedots.in/
- https://wms.finedots.in/includes/bootstrap.php, `/.htaccess`, `/storage/` → 403 or 404
- https://www.finedots.in/includes/cms.php, `/uploads/cms/test.php` → 403 or 404; `https://wms.finedots.in/robots.txt` → `Disallow: /`
- Signing in sets only a host-only cookie `__Host-FDWMS` (Secure, HttpOnly, SameSite=Strict); no cookie for `.finedots.in`
- No `Access-Control-Allow-Origin` header on WMS responses
- `private/finedots-cms.php` is not inside `public_html`, has permissions 600; no `finedots-cms.php` or `finedots-secrets.php` in `public_html/` or `public_html/wms/`
- Optional over SSH: `php tools/wms-deploy-check.php` (read-only) reports PASS/WARN/FAIL for all of the above, the configuration and the database

## 10. Website and WMS testing

Website: home page, products, a product page, solutions, a solution page, blogs and one article, downloads (a
brochure opens), contact form, newsletter sign-up, `/quote`, `/portal`, Zoho SalesIQ chat button, and the same pages
on a phone. Everything must look exactly as before.
WMS: sign in at https://wms.finedots.in/ with an existing administrator account; open Dashboard, Products, Solutions,
Blogs, Downloads, Reviews, Media, Users, Settings; edit a product title as a draft and preview it, publish, check the
website, then change it back; upload an image in Media and see it at https://www.finedots.in/uploads/cms/...; sign out.
Full checklist: README-FIRST.md steps 7 and 8.

## Integrity

- Every file read from Git commit `$head` as raw bytes; sizes match the commit
- $binary images, fonts and PDFs match their file signatures; $lintTxt
- No `.git`, `node_modules`, secrets, credentials, SQL dumps, ZIP files or installers; credential patterns scanned
- After writing, the zip was reopened and every entry compared byte for byte; `_deploy/SHA256SUMS.txt` lists every file
  (check on Windows: `Get-FileHash -Algorithm SHA256 <file>`; on Linux: `sha256sum -c _deploy/SHA256SUMS.txt`)

MD;
$put('_deploy/MANIFEST.md', $manifest);

ksort($files);
$sums = '';
$list = "FineDots production deployment package $head ($headDate)\n"
    . "Extract in /home/u809267209/domains/finedots.in/ as described in _deploy/README-FIRST.md.\n\n";
$sha = [];
foreach ($files as $dest => $path) {
    $sha[$dest] = hash_file('sha256', $path);
    $sums .= $sha[$dest] . '  ' . $dest . "\n";
    $list .= sprintf("%12s  %s\n", number_format(filesize($path)), $dest);
}
$put('_deploy/FILES.txt', $list . sprintf("%12s  _deploy/FILES.txt\n%12s  _deploy/SHA256SUMS.txt\n", '-', '-'));
$put('_deploy/SHA256SUMS.txt', $sums);
$sha['_deploy/FILES.txt'] = hash_file('sha256', $files['_deploy/FILES.txt']);
$sha['_deploy/SHA256SUMS.txt'] = hash_file('sha256', $files['_deploy/SHA256SUMS.txt']);
ksort($files);

/* --------------------------------------------------------------- Write -- */
if (!is_dir($out) && !mkdir($out, 0775, true)) {
    $fail("Cannot create $out");
}
$noCompress = '/\.(png|jpe?g|gif|webp|avif|woff2?|pdf|mp4|webm|zip|gz|ico)$/i';
$writeZip = static function (string $path, array $entries) use ($files, $sha, $noCompress, $fail): void {
    if (is_file($path)) {
        unlink($path);
    }
    $zip = new ZipArchive();
    if ($zip->open($path, ZipArchive::CREATE | ZipArchive::EXCL) !== true) {
        $fail("Cannot write $path");
    }
    $time = time();
    foreach ($entries as $dest) {
        $zip->addFile($files[$dest], $dest);
        if (preg_match($noCompress, $dest)) {
            $zip->setCompressionName($dest, ZipArchive::CM_STORE);
        }
        $zip->setMtimeName($dest, $time);
        // Unix permissions in the zip: 644 for files (Hostinger's default).
        $zip->setExternalAttributesName($dest, ZipArchive::OPSYS_UNIX, 0100644 << 16);
    }
    if (!$zip->close()) {
        $fail("Writing $path failed: " . $zip->getStatusString());
    }
    // Verify: reopen (with a consistency check) and compare the SHA-256 of every entry with the source.
    $check = new ZipArchive();
    if ($check->open($path, ZipArchive::CHECKCONS) !== true || $check->numFiles !== count($entries)) {
        $fail("Verification failed: $path could not be reopened or has the wrong number of entries.");
    }
    foreach ($entries as $dest) {
        $st = $check->statName($dest);
        $in = $st === false ? false : $check->getStream($dest);
        if ($in === false || $st['size'] !== filesize($files[$dest])) {
            $fail("Verification failed for $dest in $path");
        }
        $h = hash_init('sha256');
        while (!feof($in)) {
            hash_update($h, (string) fread($in, 1048576));
        }
        fclose($in);
        if (hash_final($h) !== $sha[$dest]) {
            $fail("Verification failed for $dest in $path (content differs)");
        }
    }
    $check->close();
};

$zipPath = "$out/finedots-deploy-$head.zip";
$writeZip($zipPath, array_keys($files));
file_put_contents("$out/finedots-deploy-$head.MANIFEST.md", $manifest);
$zipSum = hash_file('sha256', $zipPath);
file_put_contents("$zipPath.sha256", "$zipSum  " . basename($zipPath) . "\n");
$step(sprintf('wrote %s (%s, %d files), reopened and verified every entry', $zipPath, $mb((int) filesize($zipPath)), count($files)));

if ($splitMb) {
    $limit = $splitMb * 1048576;
    $parts = [[]];
    $size = 0;
    $order = array_keys($files);
    // _deploy/ first so part 1 always carries the instructions and checksums.
    usort($order, static fn($a, $b) => [!str_starts_with($a, '_deploy/'), $a] <=> [!str_starts_with($b, '_deploy/'), $b]);
    foreach ($order as $dest) {
        $len = filesize($files[$dest]);
        if ($size > 0 && $size + $len > $limit) {
            $parts[] = [];
            $size = 0;
        }
        $parts[count($parts) - 1][] = $dest;
        $size += $len;
    }
    $n = count($parts);
    foreach ($parts as $i => $entries) {
        $p = sprintf('%s/finedots-deploy-%s-part%dof%d.zip', $out, $head, $i + 1, $n);
        $writeZip($p, $entries);
        file_put_contents("$p.sha256", hash_file('sha256', $p) . '  ' . basename($p) . "\n");
        $step(sprintf('wrote %s (%s, %d files), verified', basename($p), $mb((int) filesize($p)), count($entries)));
    }
}

printf("\nPackage: %s\nSHA-256: %s\nManifest: %s\nNext: follow _deploy/README-FIRST.md inside the zip.\n", $zipPath, $zipSum, "$out/finedots-deploy-$head.MANIFEST.md");

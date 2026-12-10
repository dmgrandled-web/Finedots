<?php
/**
 * FineDots CMS deployment check (Phase 6). Read-only: it never writes to the database or
 * changes a file. Run it over SSH on the server from the domain folder that contains
 * public_html/ and private/, for example:
 *
 *   cd ~/domains/finedots.in
 *   php tools/cms-deploy-check.php --stage=before   # before uploading anything
 *   php tools/cms-deploy-check.php --stage=after    # after uploading and running the migration
 *
 * --stage=before  checks the server and compares every file the upload will replace with the
 *                 version on GitHub main: a difference means someone changed the live file
 *                 directly, so back it up and compare before overwriting it.
 * --stage=after   checks that every uploaded file arrived intact, the CMS tables exist and the
 *                 folders are writable.
 * --manifest=PATH defaults to tools/deploy-manifest.json from the deployment package.
 *
 * It prints only names, states and counts. It never prints a password, secret or key.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$opts = getopt('', ['stage:', 'manifest:', 'root:']);
$stage = $opts['stage'] ?? 'before';
if (!in_array($stage, ['before', 'after'], true)) {
    fwrite(STDERR, "Use --stage=before or --stage=after\n");
    exit(2);
}
$root = rtrim($opts['root'] ?? dirname(__DIR__), '/');
$manifestPath = $opts['manifest'] ?? __DIR__ . '/deploy-manifest.json';

$counts = ['PASS' => 0, 'WARN' => 0, 'FAIL' => 0];
$say = static function (string $level, string $msg) use (&$counts): void {
    $counts[$level]++;
    echo str_pad($level, 5) . ' ' . $msg . "\n";
};
$section = static fn(string $t) => print("\n== $t\n");

/* ------------------------------------------------------------- PHP -- */
$section('PHP');
version_compare(PHP_VERSION, '8.1.0', '>=') ? $say('PASS', 'PHP ' . PHP_VERSION) : $say('FAIL', 'PHP ' . PHP_VERSION . ' (8.1 or newer needed)');
foreach (['pdo_mysql' => 'database', 'mbstring' => 'text handling', 'json' => 'content', 'fileinfo' => 'upload type checks', 'curl' => 'Google and Zoho integrations', 'openssl' => 'Google Analytics sign-in', 'gd' => 'WebP conversion (optional)', 'simplexml' => 'Zoho feed'] as $ext => $why) {
    extension_loaded($ext) ? $say('PASS', "extension $ext") : $say($ext === 'gd' ? 'WARN' : 'FAIL', "extension $ext missing ($why)");
}

/* ----------------------------------------------------------- Folders -- */
$section('Folders');
$pub = $root . '/public_html';
$priv = $root . '/private';
is_dir($pub) ? $say('PASS', 'public_html found') : $say('FAIL', "public_html not found under $root (run from the domain folder or pass --root=)");
is_dir($priv) ? $say('PASS', 'private folder found (outside public_html)') : $say('FAIL', 'private folder not found next to public_html');
foreach (['finedots-cms.php' => 'CMS config', 'finedots-secrets.php' => 'existing website config'] as $f => $label) {
    $p = "$priv/$f";
    if (!is_file($p)) {
        $say($f === 'finedots-cms.php' && $stage === 'before' ? 'WARN' : ($f === 'finedots-cms.php' ? 'FAIL' : 'WARN'), "$label private/$f not found");
        continue;
    }
    $mode = fileperms($p) & 0777;
    ($mode & 0007) ? $say('WARN', sprintf('%s private/%s is readable by everyone (mode %o); set 600 or 640', $label, $f, $mode)) : $say('PASS', sprintf('%s private/%s (mode %o)', $label, $f, $mode));
}
if (is_dir($pub)) {
    foreach (['finedots-cms.php', 'finedots-secrets.php', 'ga4-service-account.json', 'gbp-oauth.json'] as $f) {
        if (is_file("$pub/$f")) {
            $say('FAIL', "public_html/$f exists: secrets must not be inside public_html");
        }
    }
    $up = "$pub/uploads/cms";
    if ($stage === 'after') {
        is_dir($up) && is_writable($up) ? $say('PASS', 'public_html/uploads/cms is writable') : $say('FAIL', 'public_html/uploads/cms is missing or not writable by PHP');
        is_file("$up/.htaccess") ? $say('PASS', 'uploads/cms/.htaccess (blocks scripts) present') : $say('FAIL', 'uploads/cms/.htaccess missing: uploaded files could run as code');
    }
}
$cache = "$priv/cms-cache";
if (is_dir($cache)) {
    is_writable($cache) ? $say('PASS', 'private/cms-cache is writable') : $say('WARN', 'private/cms-cache is not writable (the CMS falls back to the temp folder)');
} else {
    is_writable($priv) ? $say('PASS', 'private/ is writable, so PHP can create cms-cache/') : $say('WARN', 'private/ is not writable by PHP: create private/cms-cache/ (mode 700) by hand');
}

/* ------------------------------------------------------------ Config -- */
$section('CMS configuration (names only, never values)');
$cfg = [];
if (is_readable("$priv/finedots-cms.php")) {
    try {
        $cfg = require "$priv/finedots-cms.php";
    } catch (Throwable $e) {
        $say('FAIL', 'private/finedots-cms.php does not load: ' . get_class($e));
    }
    $cfg = is_array($cfg) ? $cfg : [];
}
$portal = [];
if (is_readable("$priv/finedots-secrets.php")) {
    try {
        $portal = require "$priv/finedots-secrets.php";
    } catch (Throwable $e) {
        $say('WARN', 'private/finedots-secrets.php does not load: ' . get_class($e));
    }
    $portal = is_array($portal) ? $portal : [];
}
$has = static fn(string $k): bool => isset($cfg[$k]) && $cfg[$k] !== '' && $cfg[$k] !== null;
if ($cfg) {
    $say('PASS', "portal 'enabled' = " . (($cfg['enabled'] ?? false) === true ? 'true (portal open)' : 'false (portal answers 503)'));
    $say('PASS', "'public_enabled' = " . (($cfg['public_enabled'] ?? false) === true ? 'true (website reads the CMS)' : 'false (website shows its written pages)'));
    if ($has('setup_token')) {
        $say('WARN', "'setup_token' is set: remove it once the first Super Admin exists");
    }
    $say('PASS', 'GA4: ' . ($has('ga4_property_id') && $has('ga4_service_account_json') ? 'configured' : 'not configured'));
    $say('PASS', 'Google Business Profile client: ' . ($has('gbp_client_id') && $has('gbp_client_secret') ? 'configured' : 'not configured'));
    if ($has('ga4_service_account_json')) {
        $k = (string) $cfg['ga4_service_account_json'];
        $real = realpath($k);
        if ($real === false || !is_readable($real)) {
            $say('FAIL', 'GA4 key file not found or not readable');
        } elseif (is_dir($pub) && str_starts_with($real, realpath($pub) . '/')) {
            $say('FAIL', 'GA4 key file is inside public_html: move it to private/');
        } else {
            $say('PASS', 'GA4 key file is outside public_html');
        }
    }
}
$dbVal = static function (string $env, string $cmsKey, string $portalKey, string $def = '') use ($cfg, $portal): string {
    $v = getenv($env);
    if ($v !== false && $v !== '') {
        return $v;
    }
    if (isset($cfg[$cmsKey]) && (string) $cfg[$cmsKey] !== '') {
        return (string) $cfg[$cmsKey];
    }
    if (isset($portal[$portalKey]) && (string) $portal[$portalKey] !== '') {
        return (string) $portal[$portalKey];
    }
    return $def;
};
$source = isset($cfg['db_name']) && $cfg['db_name'] !== '' ? 'private CMS config' : (isset($portal['DB_NAME']) ? 'existing private/finedots-secrets.php' : 'not found');
$say($source === 'not found' ? 'FAIL' : 'PASS', 'database settings from: ' . $source);

/* ---------------------------------------------------------- Database -- */
$section('Database (read-only)');
$pdo = null;
try {
    $pdo = new PDO(sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $dbVal('FD_DB_HOST', 'db_host', 'DB_HOST', 'localhost'), (int) $dbVal('FD_DB_PORT', 'db_port', 'DB_PORT', '3306'), $dbVal('FD_DB_NAME', 'db_name', 'DB_NAME')),
        $dbVal('FD_DB_USER', 'db_user', 'DB_USER'), $dbVal('FD_DB_PASS', 'db_pass', 'DB_PASS'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    $say('PASS', 'connected to database ' . $pdo->query('SELECT DATABASE()')->fetchColumn() . ' (' . $pdo->query('SELECT VERSION()')->fetchColumn() . ')');
} catch (Throwable $e) {
    $say('FAIL', 'cannot connect to the database (error code ' . $e->getCode() . ')');
}
if ($pdo) {
    $tables = $pdo->query('SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE()')->fetchAll(PDO::FETCH_COLUMN);
    $cms = array_values(array_filter($tables, static fn($t) => str_starts_with($t, 'cms_')));
    $other = array_values(array_diff($tables, $cms));
    $say('PASS', count($other) . ' existing website tables (left untouched by the migration): ' . implode(', ', $other));
    $expected = [];
    $sql = @file_get_contents($root . '/migrations/cms/20261209_01_cms_schema.mysql.sql');
    $sql = $sql === false ? false : $sql . "\n" . (string) @file_get_contents($root . '/migrations/cms/20261210_01_blog_native.mysql.sql');
    if ($sql !== false && preg_match_all('/^\s*CREATE TABLE IF NOT EXISTS\s+`?(\w+)`?/im', $sql, $m)) {
        $expected = $m[1];
    }
    $missing = array_values(array_diff($expected, $tables));
    if ($stage === 'before') {
        $say('PASS', $cms ? count($cms) . ' cms_* tables already exist (the migration skips them)' : 'no cms_* tables yet (the migration will create ' . count($expected) . ')');
        $clash = array_values(array_intersect(array_diff($expected, $cms), $other));
        $clash ? $say('FAIL', 'name clash with existing tables: ' . implode(', ', $clash)) : null;
    } else {
        if (!$expected) {
            $say('WARN', 'migration file not found under migrations/cms/, cannot compare tables');
        } else {
            $missing ? $say('FAIL', 'missing CMS tables (run the migration): ' . implode(', ', $missing)) : $say('PASS', 'all ' . count($expected) . ' CMS tables exist');
        }
        if (in_array('cms_users', $tables, true)) {
            $n = (int) $pdo->query("SELECT COUNT(*) FROM cms_users WHERE role_id = 1 AND status = 'active'")->fetchColumn();
            $n ? $say('PASS', "$n active Super Admin(s)") : $say('WARN', 'no active Super Admin yet (create one with tools/cms-create-admin.php or setup.php)');
        }
        if (in_array('cms_products', $tables, true)) {
            $n = (int) $pdo->query('SELECT COUNT(*) FROM cms_products WHERE import_key IS NOT NULL')->fetchColumn();
            $say($n ? 'PASS' : 'WARN', $n ? "website content imported ($n products)" : 'website content not imported yet (Settings -> Backup & recovery, or tools/cms-import-content.php)');
        }
    }
}

/* ------------------------------------------------------------- Files -- */
$section('Files in the deployment package');
$manifest = is_file($manifestPath) ? json_decode((string) file_get_contents($manifestPath), true) : null;
if (!is_array($manifest) || !isset($manifest['files'])) {
    $say('WARN', 'deploy-manifest.json not found next to this script; file comparison skipped');
} else {
    $changedLive = [];
    $badUpload = [];
    $okCount = 0;
    foreach ($manifest['files'] as $f) {
        $path = $root . '/' . $f['path'];
        $live = is_file($path) ? hash_file('sha256', $path) : null;
        if ($stage === 'before') {
            if ($f['action'] === 'replace' && $live !== null && $live !== $f['before']) {
                $changedLive[] = $f['path'];
            } elseif ($f['action'] === 'add' && $live !== null && $live !== $f['after']) {
                $changedLive[] = $f['path'] . ' (already exists on the server)';
            } else {
                $okCount++;
            }
            if ($f['action'] === 'replace' && $live === null) {
                $say('WARN', $f['path'] . ' is not on the server yet (it will be added)');
            }
        } else {
            $live === $f['after'] ? $okCount++ : $badUpload[] = $f['path'] . ($live === null ? ' (missing)' : ' (different)');
        }
    }
    $say('PASS', "$okCount of " . count($manifest['files']) . ' files ' . ($stage === 'before' ? 'match GitHub main (or are new)' : 'match the package'));
    foreach ($changedLive as $p) {
        $say('WARN', "live file differs from GitHub main: $p — download it before overwriting and compare");
    }
    foreach ($badUpload as $p) {
        $say('FAIL', "uploaded file does not match the package: $p");
    }
    if ($stage === 'after' && is_file("$pub/.htaccess")) {
        str_contains((string) file_get_contents("$pub/.htaccess"), 'cms-page.php') ? $say('PASS', '.htaccess has the CMS page rules') : $say('FAIL', '.htaccess lacks the CMS page rules (section 5b)');
    }
}

echo "\nResult: {$counts['PASS']} passed, {$counts['WARN']} warnings, {$counts['FAIL']} failed.\n";
exit($counts['FAIL'] ? 1 : 0);

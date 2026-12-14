<?php
/**
 * FineDots WMS deployment check. Read-only: it never writes to the database or changes a file.
 * Run it over SSH on Hostinger from the domain folder:
 *
 *   cd ~/domains/finedots.in
 *   php tools/wms-deploy-check.php
 *
 * The layout is detected from the folder that contains tools/ (or --root=PATH):
 *   Hostinger   public_html/wms/ (WMS) + public_html/ (website) + private/
 *   local       wms/ + public_html/ + private/        (also selected by --local)
 *   separate    public_html/ (WMS) + private/          (a WMS site with its own folder)
 *
 * It prints only names, states and counts. It never prints a password, secret or key.
 */

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}
$opts = getopt('', ['root:', 'local']);
$root = rtrim($opts['root'] ?? dirname(__DIR__), '/');
if (isset($opts['local']) || is_file("$root/wms/includes/bootstrap.php")) {
    $layout = 'local';
    $app = "$root/wms";
} elseif (is_file("$root/public_html/wms/includes/bootstrap.php")) {
    $layout = 'hostinger';
    $app = "$root/public_html/wms";
} else {
    $layout = 'separate';
    $app = "$root/public_html";
}
$local = $layout === 'local';
$priv = "$root/private";
echo "Layout: $layout (WMS in $app, private folder $priv)\n";

$counts = ['PASS' => 0, 'WARN' => 0, 'FAIL' => 0];
$say = static function (string $level, string $msg) use (&$counts): void {
    $counts[$level]++;
    echo str_pad($level, 5) . ' ' . $msg . "\n";
};
$section = static fn(string $t) => print("\n== $t\n");

/* ----------------------------------------------------------------- PHP -- */
$section('PHP');
version_compare(PHP_VERSION, '8.1.0', '>=') ? $say('PASS', 'PHP ' . PHP_VERSION) : $say('FAIL', 'PHP ' . PHP_VERSION . ' (8.1 or newer needed)');
foreach (['pdo_mysql' => 'database', 'mbstring' => 'text', 'fileinfo' => 'upload checks', 'curl' => 'integrations and cache purge', 'openssl' => 'Google sign-in', 'gd' => 'WebP conversion (optional)', 'dom' => 'rich text cleaning'] as $ext => $why) {
    extension_loaded($ext) ? $say('PASS', "extension $ext") : $say($ext === 'gd' ? 'WARN' : 'FAIL', "extension $ext missing ($why)");
}
$ob = (string) ini_get('open_basedir');
$say('PASS', 'open_basedir: ' . ($ob === '' ? 'not set' : $ob));
extension_loaded('zip') ? null : $say('WARN', 'extension zip missing (only needed to build packages, not on the server)');

/* ------------------------------------------------------------- Folders -- */
$section('WMS folders');
is_file("$app/includes/bootstrap.php") ? $say('PASS', "WMS application found in $app") : $say('FAIL', "WMS files not found in $app (extract the package in the domain folder)");
$ht = (string) @file_get_contents("$app/.htaccess");
if ($ht !== '') {
    str_contains($ht, '!^wms\\.finedots\\.in') ? $say('PASS', 'WMS .htaccess allows only the wms.finedots.in host') : $say('FAIL', 'WMS .htaccess has no host lock: upload the version from the package');
}
is_file("$app/.htaccess") ? $say('PASS', '.htaccess present (HTTPS, blocked folders, clean URLs)') : $say('FAIL', '.htaccess missing in the WMS document root: hidden files are often skipped by uploads');
is_file("$app/robots.txt") ? $say('PASS', 'robots.txt present (Disallow: /)') : $say('WARN', 'robots.txt missing');
is_dir($priv) ? $say('PASS', 'private folder found outside public_html') : $say('FAIL', "private folder not found: create $priv");
foreach (['finedots-cms.php', 'finedots-secrets.php', 'ga4-service-account.json', 'gbp-oauth.json', 'ga4-oauth.json', 'ga4-oauth.key'] as $f) {
    foreach (array_unique([$app, "$root/public_html"]) as $docRoot) {
        if (is_file("$docRoot/$f")) {
            $say('FAIL', "$docRoot/$f exists: secrets must not be inside a document root");
        }
    }
}
if (is_dir("$app/private") || is_dir("$root/public_html/private")) {
    $say('WARN', 'a private/ folder exists inside public_html: private files belong in ' . $priv);
}

/* -------------------------------------------------------------- Config -- */
$section('WMS private configuration (names only)');
$cfgFile = "$priv/finedots-cms.php";
$cfg = [];
if (!is_file($cfgFile)) {
    $say('FAIL', 'private/finedots-cms.php not found (template: docs/cms/wms-private-config.example.php)');
} else {
    $mode = fileperms($cfgFile) & 0777;
    ($mode & 0007) ? $say('WARN', sprintf('private/finedots-cms.php is readable by everyone (mode %o): set 600', $mode)) : $say('PASS', sprintf('private/finedots-cms.php (mode %o)', $mode));
    try {
        $cfg = require $cfgFile;
    } catch (Throwable $e) {
        $say('FAIL', 'private/finedots-cms.php does not load: ' . get_class($e));
    }
    $cfg = is_array($cfg) ? $cfg : [];
}
$val = static function (string $key, string $env) use ($cfg): string {
    $v = getenv($env);
    return $v !== false && $v !== '' ? $v : (isset($cfg[$key]) && is_scalar($cfg[$key]) ? trim((string) $cfg[$key]) : '');
};
$say(($cfg['enabled'] ?? false) === true ? 'PASS' : 'WARN', "'enabled' = " . (($cfg['enabled'] ?? false) === true ? 'true (portal open)' : 'false (portal answers 503)'));
$wmsUrl = $val('wms_base_url', 'FD_WMS_BASE_URL');
$siteUrl = $val('public_site_url', 'FD_PUBLIC_SITE_URL');
$local || $wmsUrl === 'https://wms.finedots.in' ? $say('PASS', "wms_base_url = " . ($wmsUrl ?: '(default)')) : $say('WARN', "wms_base_url = '$wmsUrl' (expected https://wms.finedots.in)");
$local || $siteUrl === 'https://www.finedots.in' ? $say('PASS', "public_site_url = " . ($siteUrl ?: '(default)')) : $say('WARN', "public_site_url = '$siteUrl' (expected https://www.finedots.in)");
if (!empty($cfg['setup_token'])) {
    $say('WARN', "'setup_token' is set: remove it once the first Super Admin exists");
}

/* ------------------------------------------------------- Public website -- */
$section('Public website folder (PUBLIC_SITE_ROOT_PATH)');
$siteRoot = $val('public_site_root', 'FD_PUBLIC_SITE_ROOT');
if ($siteRoot === '') {
    foreach ([dirname($app) . '/public_html', dirname($app), dirname($root) . '/finedots.in/public_html'] as $try) {
        if (is_file("$try/includes/cms.php") && realpath($try) !== realpath($app)) {
            $siteRoot = $try;
            break;
        }
    }
    $say($siteRoot === '' ? 'FAIL' : ($layout === 'separate' ? 'WARN' : 'PASS'), $siteRoot === '' ? "public_site_root not set and not found automatically" : "public_site_root not set; using $siteRoot (found automatically)");
}
$siteReal = $siteRoot !== '' ? realpath($siteRoot) : false;
if ($siteReal === false) {
    $say('FAIL', "public website folder not reachable: $siteRoot" . ($ob !== '' ? ' (check open_basedir above)' : ''));
} else {
    $say('PASS', "public website folder: $siteReal");
    is_file("$siteReal/includes/cms.php") ? $say('PASS', 'includes/cms.php readable (content cache, shared helpers)') : $say('FAIL', 'includes/cms.php not found in the public website folder');
    is_file("$siteReal/includes/zoho-blogs.php") ? $say('PASS', 'includes/zoho-blogs.php readable') : $say('FAIL', 'includes/zoho-blogs.php not found');
    is_file("$siteReal/cms-cache-purge.php") ? $say('PASS', 'cms-cache-purge.php present on the website') : $say('WARN', 'cms-cache-purge.php not uploaded to the website yet (page cache refreshes only when it expires)');
    $up = "$siteReal/uploads/cms";
    is_dir($up) && is_writable($up) ? $say('PASS', 'MEDIA_STORAGE_PATH uploads/cms is writable') : $say('FAIL', 'uploads/cms is missing or not writable by PHP');
    is_file("$up/.htaccess") ? $say('PASS', 'uploads/cms/.htaccess (blocks scripts) present') : $say('FAIL', 'uploads/cms/.htaccess missing: uploaded files could run as code');
    $sitePriv = dirname($siteReal) . '/private';
    $cache = "$sitePriv/cms-cache";
    is_dir($cache) && is_writable($cache) ? $say('PASS', "website content cache writable ($cache)") : $say('WARN', "website content cache $cache missing or not writable: changes show after up to the cache lifetime");
    if (is_file("$sitePriv/finedots-cms.php")) {
        $siteCfg = [];
        try {
            $siteCfg = require "$sitePriv/finedots-cms.php";
        } catch (Throwable $e) {
        }
        $siteCfg = is_array($siteCfg) ? $siteCfg : [];
        $say(($siteCfg['public_enabled'] ?? false) === true ? 'PASS' : 'WARN', "website 'public_enabled' = " . (($siteCfg['public_enabled'] ?? false) === true ? 'true' : 'false (the website shows its written pages, not CMS content)'));
        $a = (string) ($cfg['cache_purge_secret'] ?? '');
        $b = (string) ($siteCfg['cache_purge_secret'] ?? '');
        if ($a === '' && $b === '') {
            $say('WARN', 'cache_purge_secret not set on either side: LiteSpeed page cache is not purged on publish');
        } elseif (strlen($a) < 32 || !hash_equals($a, $b)) {
            $say('FAIL', 'cache_purge_secret differs between the WMS and website private configs, or is shorter than 32 characters');
        } else {
            $say('PASS', 'cache_purge_secret matches on both sides');
        }
    } else {
        $say('WARN', "website private config $sitePriv/finedots-cms.php not readable from here");
    }
    if (is_dir("$siteReal/website-manager")) {
        $say('WARN', 'old public_html/website-manager/ still exists: back it up and remove it once the WMS is verified (README-FIRST.md, step 9)');
    } else {
        $say('PASS', 'old public_html/website-manager/ removed');
    }
    $ht = (string) @file_get_contents("$siteReal/.htaccess");
    str_contains($ht, 'RewriteRule ^wms(/.*)?$ - [R=404') ? $say('PASS', 'website .htaccess answers 404 for /wms on www.finedots.in and finedots.in') : $say($layout === 'hostinger' ? 'FAIL' : 'WARN', 'website .htaccess lacks the 0c WMS host rules (upload public_html/.htaccess from the package)');
    str_contains($ht, 'website-manager(/.*)?$ - [G') ? $say('PASS', 'website .htaccess retires /website-manager (410)') : $say('WARN', 'website .htaccess does not retire /website-manager yet (_deploy/htaccess-retire-website-manager.txt, only after the WMS is verified)');
}

/* ------------------------------------------------------------ Database -- */
$section('Database (read-only)');
$db = static function (string $k, string $env, string $def = '') use ($val): string {
    $v = $val($k, $env);
    return $v !== '' ? $v : $def;
};
try {
    $pdo = new PDO(sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $db('db_host', 'FD_DB_HOST', 'localhost'), (int) $db('db_port', 'FD_DB_PORT', '3306'), $db('db_name', 'FD_DB_NAME')),
        $db('db_user', 'FD_DB_USER'), $db('db_pass', 'FD_DB_PASS'), [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_TIMEOUT => 5]);
    $say('PASS', 'connected to database ' . $pdo->query('SELECT DATABASE()')->fetchColumn());
    $tables = $pdo->query('SELECT table_name FROM information_schema.tables WHERE table_schema = DATABASE()')->fetchAll(PDO::FETCH_COLUMN);
    // Migration status: every table (and column) the migration files create must exist.
    $migFiles = [];
    foreach (array_merge(glob("$root/migrations/*/*.sql") ?: [], glob("$root/public_html/portal/api/migrations/*.sql") ?: []) as $mf) {
        $migFiles[basename($mf)] ??= $mf; // the copy in migrations/ wins over an old one in public_html
    }
    $missingBy = [];
    foreach ($migFiles as $mf) {
        $sql = preg_replace(['#/\*.*?\*/#s', '/^\s*--.*$/m'], '', (string) file_get_contents($mf));
        $relMf = ltrim(str_replace($root, '', $mf), '/');
        preg_match_all('/CREATE\s+TABLE\s+(?:IF\s+NOT\s+EXISTS\s+)?`?(\w+)`?\s*\((.*?)\)\s*ENGINE/is', $sql, $mm, PREG_SET_ORDER);
        foreach ($mm as [, $t, $body]) {
            if (!in_array($t, $tables, true)) {
                $missingBy[$relMf][] = $t;
                continue;
            }
            preg_match_all('/^\s*`?([a-z_][a-z0-9_]*)`?\s+(?:INT|BIGINT|TINYINT|SMALLINT|MEDIUMINT|VARCHAR|CHAR|TEXT|MEDIUMTEXT|LONGTEXT|DATETIME|DATE|TIMESTAMP|ENUM|JSON|DECIMAL|BOOLEAN|BOOL|BLOB|LONGBLOB|DOUBLE|FLOAT|VARBINARY|BINARY)\b/im', $body, $cols);
            $have = $pdo->prepare('SELECT column_name FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ?');
            $have->execute([$t]);
            $have = array_map('strtolower', $have->fetchAll(PDO::FETCH_COLUMN));
            $lack = array_diff(array_map('strtolower', $cols[1]), $have);
            if ($lack) {
                $say('WARN', "table $t exists but lacks column(s) " . implode(', ', $lack) . " defined in $relMf (do not drop the table; ask for an ALTER migration)");
            }
        }
    }
    if (!$migFiles) {
        $say('WARN', "no migration files found in $root/migrations/");
    } elseif (!$missingBy) {
        $say('PASS', count($migFiles) . ' migration file(s): every table already exists, nothing to run');
    } else {
        foreach ($missingBy as $mf => $ts) {
            $say('FAIL', "run $mf (non-destructive) — missing table(s): " . implode(', ', $ts));
        }
    }
    if (in_array('cms_users', $tables, true)) {
        $n = (int) $pdo->query("SELECT COUNT(*) FROM cms_users WHERE status = 'active'")->fetchColumn();
        $say($n ? 'PASS' : 'FAIL', "$n active CMS user(s) (existing accounts and password hashes are reused)");
    }
    foreach (['cms_products' => 'products', 'cms_blogs' => 'blogs', 'cms_media' => 'media files'] as $t => $label) {
        if (in_array($t, $tables, true)) {
            $say('PASS', (int) $pdo->query("SELECT COUNT(*) FROM $t")->fetchColumn() . " $label");
        }
    }
} catch (Throwable $e) {
    $say('FAIL', 'cannot connect to the database (error code ' . $e->getCode() . ')');
}

echo "\nResult: {$counts['PASS']} passed, {$counts['WARN']} warnings, {$counts['FAIL']} failed.\n";
exit($counts['FAIL'] ? 1 : 0);

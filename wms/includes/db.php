<?php
/**
 * Database access. Credentials are never stored in this repository.
 *
 * Resolution order for each value:
 *   1. environment variable  (FD_DB_HOST, FD_DB_PORT, FD_DB_NAME, FD_DB_USER, FD_DB_PASS)
 *   2. private CMS config     private/finedots-cms.php      keys db_host, db_port, db_name, db_user, db_pass
 *   3. existing portal config private/finedots-secrets.php  keys DB_HOST, DB_PORT, DB_NAME, DB_USER, DB_PASS
 * so the CMS reuses the website's existing private configuration without copying secrets.
 */

function cms_portal_private_config(): array
{
    static $cfg = null;
    if ($cfg !== null) {
        return $cfg;
    }
    $cfg = [];
    $path = getenv('FINEDOTS_PRIVATE_CONFIG');
    if ($path === false || trim($path) === '') {
        $path = cms_private_dir() . DIRECTORY_SEPARATOR . 'finedots-secrets.php';
    }
    if (is_readable($path)) {
        try {
            $loaded = require $path;
            $cfg = is_array($loaded) ? $loaded : [];
        } catch (Throwable $e) {
            error_log('FineDots CMS: portal private configuration failed to load: ' . get_class($e));
        }
    }
    return $cfg;
}

function cms_db_setting(string $env, string $cmsKey, string $portalKey, string $default = ''): string
{
    $v = getenv($env);
    if ($v !== false && $v !== '') {
        return (string) $v;
    }
    $c = cms_private_config();
    if (isset($c[$cmsKey]) && is_scalar($c[$cmsKey]) && (string) $c[$cmsKey] !== '') {
        return (string) $c[$cmsKey];
    }
    $p = cms_portal_private_config();
    if (isset($p[$portalKey]) && is_scalar($p[$portalKey]) && (string) $p[$portalKey] !== '') {
        return (string) $p[$portalKey];
    }
    return $default;
}

function cms_db_configured(): bool
{
    return cms_db_setting('FD_DB_NAME', 'db_name', 'DB_NAME') !== '' && cms_db_setting('FD_DB_USER', 'db_user', 'DB_USER') !== '';
}

/** Returns the PDO connection, or null when the database is not configured / unreachable. */
function cms_db_try(): ?PDO
{
    static $pdo = false;
    if ($pdo !== false) {
        return $pdo;
    }
    $pdo = null;
    if (!cms_db_configured()) {
        return null;
    }
    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        cms_db_setting('FD_DB_HOST', 'db_host', 'DB_HOST', 'localhost'),
        (int) cms_db_setting('FD_DB_PORT', 'db_port', 'DB_PORT', '3306'),
        cms_db_setting('FD_DB_NAME', 'db_name', 'DB_NAME')
    );
    try {
        $pdo = new PDO($dsn, cms_db_setting('FD_DB_USER', 'db_user', 'DB_USER'), cms_db_setting('FD_DB_PASS', 'db_pass', 'DB_PASS'), [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
        $pdo->exec("SET time_zone = '+05:30'");
        $pdo->exec("SET sql_mode = 'STRICT_TRANS_TABLES,NO_ENGINE_SUBSTITUTION'");
    } catch (Throwable $e) {
        error_log('FineDots CMS: database connection failed: ' . get_class($e) . ' ' . $e->getCode());
        $pdo = null;
    }
    return $pdo;
}

/** Returns the connection or renders a friendly error page (never the exception). */
function cms_db(): PDO
{
    $pdo = cms_db_try();
    if ($pdo) {
        return $pdo;
    }
    cms_fatal(
        cms_db_configured() ? 'The database is not reachable' : 'The database is not configured',
        cms_db_configured()
            ? 'The management portal could not connect to its database. Please try again in a few minutes. If it continues, check the database settings in the private configuration file.'
            : 'Add the database settings to the private configuration file outside public_html (see docs/cms/DEPLOYMENT.md).'
    );
}

function cms_schema_ready(): bool
{
    static $ready = null;
    if ($ready !== null) {
        return $ready;
    }
    $pdo = cms_db_try();
    if (!$pdo) {
        return $ready = false;
    }
    try {
        $pdo->query('SELECT 1 FROM cms_users LIMIT 1');
        return $ready = true;
    } catch (Throwable $e) {
        return $ready = false;
    }
}

function db_all(string $sql, array $params = []): array
{
    $st = cms_db()->prepare($sql);
    $st->execute($params);
    return $st->fetchAll();
}

function db_one(string $sql, array $params = []): ?array
{
    $st = cms_db()->prepare($sql);
    $st->execute($params);
    $row = $st->fetch();
    return $row === false ? null : $row;
}

function db_val(string $sql, array $params = [])
{
    $st = cms_db()->prepare($sql);
    $st->execute($params);
    $v = $st->fetchColumn();
    return $v === false ? null : $v;
}

function db_exec(string $sql, array $params = []): int
{
    $st = cms_db()->prepare($sql);
    $st->execute($params);
    return $st->rowCount();
}

function db_tx(callable $fn)
{
    $pdo = cms_db();
    if ($pdo->inTransaction()) {
        return $fn($pdo); // nested: the outer transaction commits or rolls back
    }
    $pdo->beginTransaction();
    try {
        $result = $fn($pdo);
        $pdo->commit();
        return $result;
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
}

function cms_table_exists(string $table): bool
{
    static $cache = [];
    if (!isset($cache[$table])) {
        $cache[$table] = (int) db_val('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?', [$table]) > 0;
    }
    return $cache[$table];
}

function cms_setting(string $key, string $default = ''): string
{
    static $all = null;
    if ($all === null) {
        $all = [];
        if (cms_schema_ready()) {
            foreach (db_all('SELECT setting_key, setting_value FROM cms_settings') as $r) {
                $all[$r['setting_key']] = $r['setting_value'];
            }
        }
    }
    return $all[$key] ?? $default;
}

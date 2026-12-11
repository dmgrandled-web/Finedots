<?php
/**
 * Create a FineDots CMS Super Admin from the command line (SSH on Hostinger).
 *
 *   php tools/cms-create-admin.php "Full Name" email@example.com
 *
 * The password is typed interactively (not echoed, never passed as an argument,
 * so it does not end up in shell history). Refuses to run from a web server.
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

[$script, $name, $email] = array_pad($argv, 3, '');
$name = trim((string) $name);
$email = mb_strtolower(trim((string) $email));
if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Usage: php tools/cms-create-admin.php \"Full Name\" email@example.com\n");
    exit(2);
}
if (!cms_schema_ready()) {
    fwrite(STDERR, "The CMS tables are missing or the database is not configured. Run the migration first.\n");
    exit(1);
}
if (db_val('SELECT id FROM cms_users WHERE LOWER(email) = ?', [$email])) {
    fwrite(STDERR, "A CMS user with that email already exists. Use the password reset link in User Management instead.\n");
    exit(1);
}

function cms_cli_prompt_hidden(string $label): string
{
    fwrite(STDOUT, $label);
    $tty = DIRECTORY_SEPARATOR === '/' && function_exists('posix_isatty') && posix_isatty(STDIN);
    if ($tty) {
        shell_exec('stty -echo');
    }
    $v = rtrim((string) fgets(STDIN), "\r\n");
    if ($tty) {
        shell_exec('stty echo');
    }
    fwrite(STDOUT, "\n");
    return $v;
}

$pw = cms_cli_prompt_hidden('Password (at least 12 characters): ');
if (($msg = cms_password_policy($pw)) !== null) {
    fwrite(STDERR, $msg . "\n");
    exit(1);
}
if (cms_cli_prompt_hidden('Confirm password: ') !== $pw) {
    fwrite(STDERR, "The passwords do not match.\n");
    exit(1);
}
db_exec("INSERT INTO cms_users (name, email, password_hash, role_id, status, password_changed_at) VALUES (?, ?, ?, ?, 'active', NOW())",
    [$name, $email, cms_hash_password($pw), CMS_SUPER_ADMIN_ROLE]);
$id = (int) cms_db()->lastInsertId();
activity_log('user', 'user', $id, 'Created Super Admin from the command line', $id, $name);
fwrite(STDOUT, "Super Admin created for {$email}. Sign in at " . WMS_BASE_URL . "/login.php.\n");

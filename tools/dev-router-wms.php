<?php
/**
 * Router for the PHP development server that mimics wms/.htaccess for the WMS portal
 * (blocked internal folders and file types, extensionless URLs).
 *
 *   php -S 127.0.0.1:8001 -t wms tools/dev-router-wms.php
 *
 * Development only; production (wms.finedots.in) uses wms/.htaccess.
 */
$root = $_SERVER['DOCUMENT_ROOT'];
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
header('X-Robots-Tag: noindex, nofollow, noarchive');
if (str_contains($path, "\0") || str_contains($path, '..')
    || preg_match('#^/(includes|storage|tools|private|migrations|docs)(/|$)#', $path)
    || preg_match('#(^|/)\.#', $path)
    || preg_match('#\.(sql|md|log|bak|ini|json|lock|dist|example|zip|gz)$#i', $path)
    || (str_starts_with($path, '/assets/') && preg_match('#\.(phar|phtml|php\d?|pl|py|cgi|sh)$#i', $path))) {
    http_response_code(403);
    echo 'Forbidden';
    return true;
}
if ($path === '/' || is_dir($root . $path)) {
    $index = rtrim($path, '/') . '/index.php';
    if (is_file($root . $index)) {
        $_SERVER['SCRIPT_NAME'] = $index;
        chdir(dirname($root . $index));
        require $root . $index;
        return true;
    }
}
if (is_file($root . $path)) {
    return false; // static file or a .php file requested directly
}
$php = rtrim($path, '/') . '.php';
if (is_file($root . $php)) {
    $_SERVER['SCRIPT_NAME'] = $php;
    chdir(dirname($root . $php));
    require $root . $php;
    return true;
}
http_response_code(404);
echo 'Not found';
return true;

<?php
/**
 * Router for the PHP development server that mimics the parts of public_html/.htaccess the
 * CMS relies on (extensionless URLs, /products|solutions|blogs/<slug> fallback, sitemap).
 *
 *   cd public_html && php -S 127.0.0.1:8000 ../tools/dev-router.php
 *
 * Development only; production uses the .htaccess rules.
 */
$root = $_SERVER['DOCUMENT_ROOT'];
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if (preg_match('#^/(includes|oldcode|php)(/|$)#', $path)) {
    http_response_code(403);
    return true;
}
if ($path === '/sitemap.xml') {
    $_SERVER['SCRIPT_NAME'] = '/sitemap.php';
    require $root . '/sitemap.php';
    return true;
}
if ($path !== '/' && is_file($root . $path)) {
    return false; // static file or a .php file requested directly
}
if (str_starts_with($path, '/website-manager')) {
    return false;
}
$php = rtrim($path, '/') === '' ? '/index.php' : rtrim($path, '/') . '.php';
if (is_file($root . $php)) {
    $_SERVER['SCRIPT_NAME'] = $php;
    chdir(dirname($root . $php));
    require $root . $php;
    return true;
}
if (preg_match('#^/(products|solutions|blogs)/([A-Za-z0-9-]+)$#', $path, $m)) {
    $_GET['fdc_dir'] = $m[1];
    $_GET['fdc_slug'] = $m[2];
    $_SERVER['SCRIPT_NAME'] = '/cms-page.php';
    chdir($root);
    require $root . '/cms-page.php';
    return true;
}
http_response_code(404);
echo 'Not found';
return true;

<?php
/** Upload one file to the Media Library. POST with CSRF token; returns JSON. */
require dirname(__DIR__) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$fail = static function (int $code, string $error): void {
    http_response_code($code);
    echo json_encode(['ok' => false, 'error' => $error]);
    exit;
};
if (!is_post()) {
    $fail(405, 'Use POST.');
}
if (!cms_schema_ready() || !cms_user()) {
    $fail(401, 'Please sign in again.');
}
if (!csrf_valid()) {
    $fail(400, 'Your session expired. Reload the page and try again.');
}
if (!can('media', 'create')) {
    $fail(403, 'You do not have permission to upload files.');
}
if (empty($_FILES['file']) || is_array($_FILES['file']['name'])) {
    $fail(400, 'Choose one file to upload.');
}
$category = clean_text((string) ($_POST['category'] ?? 'General'), 40);
try {
    $r = media_store_upload($_FILES['file'], $category);
} catch (Throwable $e) {
    error_log('FineDots CMS: upload failed: ' . $e->getMessage());
    $fail(500, 'The upload could not be saved.');
}
if (!$r['ok']) {
    $fail(422, $r['error']);
}
echo json_encode([
    'ok' => true,
    'id' => $r['id'],
    'path' => $r['path'],
    'url' => media_src($r['path']),
    'title' => pathinfo($r['path'], PATHINFO_FILENAME),
    'image' => media_kind($r['mime']) === 'image',
    'size' => human_size((int) $r['size']),
    'width' => $r['width'] ?? null,
    'height' => $r['height'] ?? null,
], JSON_UNESCAPED_SLASHES);

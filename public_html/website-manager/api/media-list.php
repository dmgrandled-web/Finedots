<?php
/** JSON list of Media Library files for the picker. GET, signed-in users with media view permission. */
require dirname(__DIR__) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
if (!cms_schema_ready() || !cms_user()) {
    http_response_code(401);
    echo json_encode(['ok' => false, 'error' => 'Please sign in again.']);
    exit;
}
if (!can('media', 'view')) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'You do not have access to the Media Library.']);
    exit;
}
$items = [];
foreach (media_list() as $m) {
    $items[] = [
        'id' => (int) $m['id'],
        'path' => $m['path'],
        'url' => media_src($m['path']),
        'title' => $m['title'] !== '' ? $m['title'] : $m['original_name'],
        'alt' => $m['alt_text'],
        'image' => media_kind($m['mime']) === 'image',
        'mime' => $m['mime'],
        'category' => $m['category'],
    ];
}
echo json_encode(['ok' => true, 'items' => $items], JSON_UNESCAPED_SLASHES);

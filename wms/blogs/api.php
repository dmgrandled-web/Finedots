<?php
/**
 * JSON endpoint for the blog editor: autosave, slug check, and adding a category or author
 * without leaving the editor. POST with the CSRF token; permissions are checked per action.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

$out = static function (int $code, array $body): void {
    http_response_code($code);
    echo json_encode($body, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
};
if (!is_post()) {
    $out(405, ['ok' => false, 'error' => 'Use POST.']);
}
if (!cms_schema_ready() || !cms_user()) {
    $out(401, ['ok' => false, 'error' => 'You were signed out. Sign in again in another tab, then try again; this page keeps your text.']);
}
if (!csrf_valid()) {
    $out(400, ['ok' => false, 'error' => 'Your session expired. Copy your text, reload the page and try again.']);
}

$do = (string) ($_POST['do'] ?? '');
$id = (int) ($_POST['id'] ?? 0);

switch ($do) {
    case 'autosave':
        if (!can('blogs', $id > 0 ? 'edit' : 'create')) {
            $out(403, ['ok' => false, 'error' => 'Your role cannot save this article.']);
        }
        try {
            $r = blog_autosave($id, $_POST);
        } catch (PDOException $e) {
            error_log('FineDots CMS blog autosave failed: ' . $e->getCode());
            $out(500, ['ok' => false, 'error' => 'The database did not accept the save. Try again in a moment.']);
        }
        $out($r['ok'] ? 200 : 422, $r + ['saved_at' => date('c')]);

    case 'check_slug':
        require_can('blogs', 'view');
        $slug = slugify((string) ($_POST['slug'] ?? ''));
        if ($slug === '') {
            $out(200, ['ok' => true, 'free' => true, 'slug' => '']);
        }
        $clash = db_one('SELECT id, title, status FROM cms_blogs WHERE slug = ? AND id <> ?', [$slug, $id])
            ?: db_one("SELECT id, title, status FROM cms_blogs WHERE id <> ? AND draft_data IS NOT NULL AND JSON_UNQUOTE(JSON_EXTRACT(draft_data, '$.slug')) = ?", [$id, $slug]);
        $redirect = db_one('SELECT http_code FROM cms_redirects WHERE from_path = ?', ['/blogs/' . $slug]);
        if ($clash) {
            $out(200, ['ok' => true, 'free' => false, 'slug' => $slug, 'message' => 'Already used by “' . $clash['title'] . '”' . ($clash['status'] === 'deleted' ? ' (in the Recycle Bin)' : '') . '. Choose another address.']);
        }
        if ($redirect && (int) $redirect['http_code'] === 410) {
            $out(200, ['ok' => true, 'free' => true, 'slug' => $slug, 'message' => 'This address belonged to a permanently deleted article; it will be reused.']);
        }
        $out(200, ['ok' => true, 'free' => true, 'slug' => $slug]);

    case 'add_category':
        if (!can('blogs', 'edit')) {
            $out(403, ['ok' => false, 'error' => 'Your role cannot add categories.']);
        }
        [$cid, $err] = blog_category_create((string) ($_POST['name'] ?? ''));
        if ($err !== '') {
            $out(422, ['ok' => false, 'error' => $err]);
        }
        $out(200, ['ok' => true, 'id' => $cid, 'name' => (string) db_val('SELECT name FROM cms_blog_categories WHERE id = ?', [$cid])]);

    case 'add_author':
        if (!can('blogs', 'edit')) {
            $out(403, ['ok' => false, 'error' => 'Your role cannot add authors.']);
        }
        if (!blog_tables_ready()) {
            $out(500, ['ok' => false, 'error' => 'Run the blog database migration (20261210_01_blog_native.mysql.sql) first.']);
        }
        [$aid, $errors] = blog_author_save(0, $_POST);
        if ($errors) {
            $out(422, ['ok' => false, 'error' => implode(' ', $errors)]);
        }
        $a = blog_author($aid);
        $out(200, ['ok' => true, 'author' => ['id' => (int) $a['id'], 'name' => $a['name'], 'designation' => $a['designation'], 'image' => $a['image'] !== '' ? media_src($a['image']) : '']]);

    default:
        $out(400, ['ok' => false, 'error' => 'Unknown action.']);
}

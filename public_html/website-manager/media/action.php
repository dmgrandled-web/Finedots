<?php
/** Media Library changes: details, replace, delete. POST + CSRF + permission checks. */
require dirname(__DIR__) . '/includes/bootstrap.php';
cms_require_login();
require_post_csrf();

$do = (string) ($_POST['do'] ?? '');
$id = (int) ($_POST['id'] ?? 0);
$back = url('media/index');
$m = $id > 0 ? db_one('SELECT * FROM cms_media WHERE id = ?', [$id]) : null;
if (!$m) {
    flash('That file no longer exists.', 'error');
    redirect($back);
}

switch ($do) {
    case 'details':
        require_can('media', 'edit');
        $category = (string) ($_POST['category'] ?? $m['category']);
        db_exec('UPDATE cms_media SET title = ?, alt_text = ?, category = ? WHERE id = ?', [
            clean_text((string) ($_POST['title'] ?? ''), 255),
            clean_text((string) ($_POST['alt_text'] ?? ''), 500),
            in_array($category, CMS_MEDIA_CATEGORIES, true) ? $category : 'General',
            $id,
        ]);
        activity_log('media', 'media', $id, 'Updated details of ' . $m['path']);
        flash('File details saved.');
        break;
    case 'replace':
        require_can('media', 'edit');
        $r = empty($_FILES['file']) ? ['ok' => false, 'error' => 'Choose a file.'] : media_replace($id, $_FILES['file']);
        flash($r['ok'] ? 'File replaced. Every page that uses it now shows the new version.' : $r['error'], $r['ok'] ? 'ok' : 'error');
        break;
    case 'delete':
        require_can('media', 'delete');
        $r = media_delete($id);
        flash($r['ok'] ? 'File deleted.' : $r['error'], $r['ok'] ? 'ok' : 'error');
        break;
    default:
        flash('Unknown action.', 'error');
}
redirect($back);

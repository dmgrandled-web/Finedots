<?php
/**
 * Media uploads. Files are stored in the public website's uploads/cms/YYYY/MM/ folder
 * (MEDIA_STORAGE_PATH, served at PUBLIC_MEDIA_URL) with random, safe names, so they appear
 * on www.finedots.in at once and keep their existing URLs. That folder's .htaccess stops
 * anything in it from running as code. It is not part of any code deployment.
 */

const CMS_UPLOAD_DIR = 'uploads/cms';
const CMS_UPLOAD_TYPES = [
    // extension => [allowed MIME types (from file contents), kind]
    'webp' => [['image/webp'], 'image'],
    'jpg' => [['image/jpeg'], 'image'],
    'jpeg' => [['image/jpeg'], 'image'],
    'png' => [['image/png'], 'image'],
    'gif' => [['image/gif'], 'image'],
    'pdf' => [['application/pdf'], 'pdf'],
    'mp4' => [['video/mp4'], 'video'],
    'zip' => [['application/zip', 'application/x-zip-compressed'], 'archive'],
];
const CMS_MEDIA_CATEGORIES = ['Products', 'Solutions', 'Blogs', 'Downloads', 'Brochures', 'Reviews', 'Banners', 'General'];

function media_root(): string
{
    return MEDIA_STORAGE_PATH;
}

function media_max_bytes(): int
{
    return max(1, min(64, (int) cms_setting('max_upload_mb', '25'))) * 1024 * 1024;
}

function media_allowed_extensions(): array
{
    $configured = array_filter(array_map('trim', explode(',', strtolower(cms_setting('upload_types', implode(',', array_keys(CMS_UPLOAD_TYPES)))))));
    return array_values(array_intersect($configured ?: array_keys(CMS_UPLOAD_TYPES), array_keys(CMS_UPLOAD_TYPES)));
}

function media_upload_error_text(int $code): string
{
    return match ($code) {
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'The file is larger than the server allows.',
        UPLOAD_ERR_PARTIAL => 'The upload was interrupted. Please try again.',
        UPLOAD_ERR_NO_FILE => 'Choose a file to upload.',
        default => 'The server could not accept this upload.',
    };
}

/**
 * Validate an uploaded file ($_FILES entry) without storing it.
 * @return array{ok:bool, error?:string, tmp?:string, ext?:string, mime?:string, kind?:string, size?:int, width?:?int, height?:?int, original?:string}
 */
function media_validate_upload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => media_upload_error_text((int) ($file['error'] ?? UPLOAD_ERR_NO_FILE))];
    }
    $tmp = (string) $file['tmp_name'];
    if (!is_uploaded_file($tmp) && PHP_SAPI !== 'cli') {
        return ['ok' => false, 'error' => 'Invalid upload.'];
    }
    $size = (int) filesize($tmp);
    if ($size <= 0 || $size > media_max_bytes()) {
        return ['ok' => false, 'error' => 'Files must be smaller than ' . (media_max_bytes() / 1048576) . ' MB.'];
    }
    $original = clean_text(basename((string) $file['name']), 200);
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!in_array($ext, media_allowed_extensions(), true)) {
        return ['ok' => false, 'error' => 'This file type is not allowed. Allowed: ' . implode(', ', media_allowed_extensions()) . '.'];
    }
    // Reject double extensions such as photo.php.jpg outright.
    if (preg_match('/\.(php\d?|phtml|phar|pl|py|cgi|sh|exe|js|html?|svg|htaccess)\./i', $original . '.')) {
        return ['ok' => false, 'error' => 'This file name is not allowed.'];
    }
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($tmp) ?: '';
    [$allowedMimes, $kind] = CMS_UPLOAD_TYPES[$ext];
    if (!in_array($mime, $allowedMimes, true)) {
        return ['ok' => false, 'error' => 'The file contents do not match its extension.'];
    }
    $head = (string) file_get_contents($tmp, false, null, 0, 4096);
    if (preg_match('/<\?php|<script/i', $head) && $kind !== 'archive') {
        return ['ok' => false, 'error' => 'The file contains code and was rejected.'];
    }
    $width = $height = null;
    if ($kind === 'image') {
        $info = @getimagesize($tmp);
        if (!$info) {
            return ['ok' => false, 'error' => 'The image could not be read.'];
        }
        [$width, $height] = $info;
    }
    return ['ok' => true, 'tmp' => $tmp, 'ext' => $ext, 'mime' => $mime, 'kind' => $kind, 'size' => $size, 'width' => $width, 'height' => $height, 'original' => $original];
}

/** Write a validated JPG/PNG to $target as WebP (quality 90). Returns false if GD cannot. */
function media_write_webp(string $tmp, string $ext, string $target): bool
{
    if (!function_exists('imagewebp')) {
        return false;
    }
    $img = $ext === 'png' ? @imagecreatefrompng($tmp) : @imagecreatefromjpeg($tmp);
    if (!$img) {
        return false;
    }
    if ($ext === 'png') {
        imagepalettetotruecolor($img);
        imagealphablending($img, true);
        imagesavealpha($img, true);
    }
    $ok = imagewebp($img, $target, 90) && filesize($target) > 0;
    imagedestroy($img);
    return $ok;
}

function media_move(string $tmp, string $target): bool
{
    return PHP_SAPI === 'cli' ? copy($tmp, $target) : move_uploaded_file($tmp, $target);
}

/**
 * Validate and store one uploaded file ($_FILES entry). Registers it in cms_media.
 * @return array{ok:bool, error?:string, path?:string, id?:int, mime?:string, size?:int}
 */
function media_store_upload(array $file, string $category = 'General', string $title = ''): array
{
    $v = media_validate_upload($file);
    if (!$v['ok']) {
        return $v;
    }
    ['tmp' => $tmp, 'ext' => $ext, 'mime' => $mime, 'size' => $size, 'original' => $original] = $v;
    $sub = date('Y/m');
    $dir = media_root() . '/' . $sub;
    if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
        return ['ok' => false, 'error' => 'The upload folder is not writable.'];
    }
    $base = slugify(pathinfo($original, PATHINFO_FILENAME), 60) ?: 'file';
    $name = $base . '-' . bin2hex(random_bytes(4));

    // Optional WebP conversion for JPG/PNG; keeps dimensions, high quality, only if it is smaller.
    $finalExt = $ext === 'jpeg' ? 'jpg' : $ext;
    $converted = false;
    if (in_array($ext, ['jpg', 'jpeg', 'png'], true) && cms_setting('convert_webp', '1') === '1') {
        $target = $dir . '/' . $name . '.webp';
        if (media_write_webp($tmp, $ext, $target) && filesize($target) < $size) {
            $converted = true;
            $finalExt = 'webp';
            $mime = 'image/webp';
            $size = (int) filesize($target);
        } elseif (is_file($target)) {
            unlink($target);
        }
    }
    $target = $dir . '/' . $name . '.' . $finalExt;
    if (!$converted && !media_move($tmp, $target)) {
        return ['ok' => false, 'error' => 'The file could not be saved.'];
    }
    @chmod($target, 0644);
    $path = CMS_UPLOAD_DIR . '/' . $sub . '/' . $name . '.' . $finalExt;
    $category = in_array($category, CMS_MEDIA_CATEGORIES, true) ? $category : 'General';
    $u = cms_user();
    db_exec('INSERT INTO cms_media (path, path_hash, original_name, title, mime, size_bytes, width, height, category, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [$path, hash('sha256', $path), $original, $title !== '' ? $title : pathinfo($original, PATHINFO_FILENAME), $mime, $size, $v['width'], $v['height'], $category, $u['id'] ?? null]);
    $id = (int) cms_db()->lastInsertId();
    if ($category === 'Blogs' && $v['kind'] === 'image') {
        media_make_variants($target); // smaller WebP copies for responsive article images
    }
    activity_log('uploaded', 'media', $id, 'Uploaded ' . $original . ($converted ? ' (converted to WebP)' : ''));
    return ['ok' => true, 'path' => $path, 'id' => $id, 'mime' => $mime, 'size' => $size, 'width' => $v['width'], 'height' => $v['height']];
}

/**
 * Replace the file behind an existing CMS upload, keeping its URL so every page that uses it updates.
 * The new file must be the same type (a JPG/PNG may replace a WebP; it is converted).
 */
function media_replace(int $id, array $file): array
{
    $m = db_one('SELECT * FROM cms_media WHERE id = ?', [$id]);
    if (!$m) {
        return ['ok' => false, 'error' => 'File not found.'];
    }
    if (!str_starts_with($m['path'], CMS_UPLOAD_DIR . '/')) {
        return ['ok' => false, 'error' => 'Only files uploaded through the CMS can be replaced here.'];
    }
    $v = media_validate_upload($file);
    if (!$v['ok']) {
        return $v;
    }
    $current = strtolower(pathinfo($m['path'], PATHINFO_EXTENSION));
    $new = $v['ext'] === 'jpeg' ? 'jpg' : $v['ext'];
    $target = PUBLIC_SITE_ROOT_PATH . '/' . $m['path'];
    $root = realpath(media_root());
    $dirReal = realpath(dirname($target));
    if (!$root || !$dirReal || !str_starts_with($dirReal . '/', $root . '/')) {
        return ['ok' => false, 'error' => 'The file location is not valid.'];
    }
    if ($current === 'webp' && in_array($new, ['jpg', 'png'], true)) {
        if (!media_write_webp($v['tmp'], $v['ext'], $target)) {
            return ['ok' => false, 'error' => 'The image could not be converted to WebP.'];
        }
        $mime = 'image/webp';
    } elseif ($current === $new) {
        if (!media_move($v['tmp'], $target)) {
            return ['ok' => false, 'error' => 'The file could not be saved.'];
        }
        $mime = $v['mime'];
    } else {
        return ['ok' => false, 'error' => 'Upload a .' . $current . ' file to replace this one, so existing links keep working.'];
    }
    clearstatcache();
    $dim = $v['kind'] === 'image' ? @getimagesize($target) : false;
    if ($dim && media_variant_paths($target) !== []) {
        media_make_variants($target); // keep the responsive copies in step with the new file
    }
    db_exec('UPDATE cms_media SET mime = ?, size_bytes = ?, width = ?, height = ?, original_name = ? WHERE id = ?',
        [$mime, (int) filesize($target), $dim[0] ?? null, $dim[1] ?? null, $v['original'], $id]);
    activity_log('replaced', 'media', $id, 'Replaced media file ' . $m['path'] . ' with ' . $v['original']);
    return ['ok' => true];
}

/** Where a media path is referenced (content JSON in any state, incl. Recycle Bin). */
function media_usage(string $path): array
{
    $needle = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], ltrim($path, '/')) . '%';
    $uses = [];
    foreach (content_types() as $key => $t) {
        foreach (db_all("SELECT id, title, status FROM {$t['table']} WHERE live_data LIKE ? OR draft_data LIKE ?", [$needle, $needle]) as $r) {
            $uses[] = ['type' => $key, 'label' => $t['label'], 'id' => (int) $r['id'], 'title' => $r['title'], 'status' => $r['status']];
        }
    }
    return $uses;
}

function media_usage_counts(): array
{
    // One pass per table, used by the Media Library grid.
    $paths = array_column(db_all('SELECT path FROM cms_media'), 'path');
    $counts = array_fill_keys($paths, 0);
    if (!$paths) {
        return $counts;
    }
    foreach (content_types() as $t) {
        foreach (db_all("SELECT CONCAT(COALESCE(live_data,''), COALESCE(draft_data,'')) AS content_blob FROM {$t['table']}") as $r) {
            foreach ($paths as $p) {
                if (str_contains($r['content_blob'], $p)) {
                    $counts[$p]++;
                }
            }
        }
    }
    return $counts;
}

/** @return array{ok:bool, error?:string} */
function media_delete(int $id): array
{
    $m = db_one('SELECT * FROM cms_media WHERE id = ?', [$id]);
    if (!$m) {
        return ['ok' => false, 'error' => 'File not found.'];
    }
    $uses = media_usage($m['path']);
    if ($uses) {
        return ['ok' => false, 'error' => 'This file is still used by ' . count($uses) . ' item(s), including “' . $uses[0]['title'] . '”. Remove it there first.'];
    }
    // Only files the CMS uploaded are removed from disk; existing website assets are left in place.
    if (str_starts_with($m['path'], CMS_UPLOAD_DIR . '/')) {
        $file = realpath(PUBLIC_SITE_ROOT_PATH . '/' . $m['path']);
        $root = realpath(media_root());
        if ($file && $root && str_starts_with($file, $root . DIRECTORY_SEPARATOR) && is_file($file)) {
            foreach (media_variant_paths($file) as $variant) {
                @unlink($variant);
            }
            unlink($file);
        }
    }
    db_exec('DELETE FROM cms_media WHERE id = ?', [$id]);
    activity_log('deleted', 'media', $id, 'Deleted media file ' . $m['original_name']);
    return ['ok' => true];
}

const CMS_IMAGE_VARIANT_WIDTHS = [480, 800, 1200];

/** Existing responsive copies of an image file: name-480w.webp, name-800w.webp, name-1200w.webp. */
function media_variant_paths(string $absPath): array
{
    $base = preg_replace('/\.[a-z0-9]+$/i', '', $absPath);
    return array_values(array_filter(array_map(static fn($w) => $base . '-' . $w . 'w.webp', CMS_IMAGE_VARIANT_WIDTHS), 'is_file'));
}

/**
 * Write smaller WebP copies of an uploaded image (only widths below the original). The website
 * lists them in srcset so phones download a small file. Quality 85 keeps photos sharp.
 */
function media_make_variants(string $absPath): int
{
    if (!function_exists('imagewebp') || !is_file($absPath)) {
        return 0;
    }
    $info = @getimagesize($absPath);
    if (!$info || $info[0] <= CMS_IMAGE_VARIANT_WIDTHS[0]) {
        return 0;
    }
    $src = match ($info[2]) {
        IMAGETYPE_JPEG => @imagecreatefromjpeg($absPath),
        IMAGETYPE_PNG => @imagecreatefrompng($absPath),
        IMAGETYPE_WEBP => @imagecreatefromwebp($absPath),
        IMAGETYPE_GIF => @imagecreatefromgif($absPath),
        default => false,
    };
    if (!$src) {
        return 0;
    }
    $base = preg_replace('/\.[a-z0-9]+$/i', '', $absPath);
    $n = 0;
    foreach (CMS_IMAGE_VARIANT_WIDTHS as $w) {
        if ($w >= $info[0]) {
            break;
        }
        $h = (int) max(1, round($info[1] * $w / $info[0]));
        $dst = imagecreatetruecolor($w, $h);
        imagealphablending($dst, false);
        imagesavealpha($dst, true);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $w, $h, $info[0], $info[1]);
        if (imagewebp($dst, $base . '-' . $w . 'w.webp', 85)) {
            @chmod($base . '-' . $w . 'w.webp', 0644);
            $n++;
        }
        imagedestroy($dst);
    }
    imagedestroy($src);
    return $n;
}

function media_list(): array
{
    return db_all('SELECT m.*, u.name AS uploaded_by_name FROM cms_media m LEFT JOIN cms_users u ON u.id = m.uploaded_by ORDER BY m.created_at DESC, m.id DESC');
}

function human_size(int $bytes): string
{
    if ($bytes <= 0) {
        return '—';
    }
    $u = ['B', 'KB', 'MB', 'GB'];
    $i = min(3, (int) floor(log($bytes, 1024)));
    return round($bytes / (1024 ** $i), $i ? 1 : 0) . ' ' . $u[$i];
}

function media_kind(string $mime): string
{
    return str_starts_with($mime, 'image/') ? 'image' : ($mime === 'application/pdf' ? 'pdf' : (str_starts_with($mime, 'video/') ? 'video' : 'file'));
}

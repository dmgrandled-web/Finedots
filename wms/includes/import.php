<?php
/**
 * Imports the existing website content into the CMS.
 *
 * The content comes from migrations/cms/content/website-content.json, which
 * tools/cms-extract-content.php builds from the site's PHP pages. The import:
 *   - only inserts into cms_* tables; it never changes the site's own tables or files
 *   - skips any item whose import_key already exists, so it never overwrites CMS edits
 *     and running it twice is safe
 *   - skips an item whose slug is already used by another item (reported as a warning)
 *   - registers the site's existing images and files in the Media Library in place
 *   - fills a setting only while it is empty
 * A dry run performs the same work inside a transaction and rolls it back.
 */

const CMS_IMPORT_FORMAT = 'finedots-cms-import';

function cms_import_bundle_path(): string
{
    // Local project: <project>/migrations next to wms/. Server: the migrations/ folder uploaded
    // next to the WMS (or the website) document root.
    foreach ([dirname(CMS_ROOT), dirname(PUBLIC_SITE_ROOT_PATH)] as $base) {
        $f = $base . '/migrations/cms/content/website-content.json';
        if (is_file($f)) {
            return $f;
        }
    }
    return dirname(CMS_ROOT) . '/migrations/cms/content/website-content.json';
}

/** Parse and check an import file. Returns [bundle, error]. */
function cms_import_parse(string $json): array
{
    $b = json_decode($json, true);
    if (!is_array($b) || ($b['format'] ?? '') !== CMS_IMPORT_FORMAT || (int) ($b['version'] ?? 0) !== 1) {
        return [null, 'This is not a FineDots website content file (format ' . CMS_IMPORT_FORMAT . ', version 1).'];
    }
    foreach (['items', 'media', 'settings', 'categories'] as $k) {
        if (!is_array($b[$k] ?? null)) {
            return [null, "The content file has no '{$k}' section."];
        }
    }
    return [$b, null];
}

/** Clean one item's data with the same rules as the editor, keeping only known fields. */
function cms_import_normalize(string $type, array $in): array
{
    $t = content_type($type);
    $out = [];
    foreach ($t['fields'] as $key => $def) {
        $raw = $in[$key] ?? null;
        switch ($def[0]) {
            case 'text':
                $out[$key] = clean_text((string) $raw, $def[1] ?? 500);
                break;
            case 'textarea':
                $out[$key] = clean_multiline((string) $raw, $def[1] ?? 5000);
                break;
            case 'html':
                $out[$key] = clean_rich_html((string) $raw);
                break;
            case 'url':
                $out[$key] = clean_url((string) $raw);
                break;
            case 'media':
                $out[$key] = clean_media_path((string) $raw);
                break;
            case 'bool':
                $out[$key] = !empty($raw);
                break;
            case 'date':
                $out[$key] = is_string($raw) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw) ? $raw : '';
                break;
            case 'int':
                $out[$key] = max($def[1] ?? PHP_INT_MIN, min($def[2] ?? PHP_INT_MAX, (int) $raw));
                break;
            case 'select':
                $out[$key] = in_array($raw, $def[1], true) ? $raw : $def[1][0];
                break;
            case 'category':
                $out[$key] = null; // resolved from category_slug
                break;
            case 'gallery':
                $out[$key] = array_values(array_filter(array_map('clean_media_path', is_array($raw) ? $raw : []), static fn($v) => $v !== ''));
                break;
            case 'idlist':
                $out[$key] = [];
                break;
            case 'list':
                $cols = $def[1];
                $rows = [];
                foreach (is_array($raw) ? $raw : [] as $r) {
                    if (count($cols) === 1) {
                        $v = clean_text(is_array($r) ? (string) ($r[$cols[0]] ?? '') : (string) $r, 1000);
                        if ($v !== '') {
                            $rows[] = $v;
                        }
                        continue;
                    }
                    $row = [];
                    foreach ($cols as $c) {
                        $v = is_array($r) ? (string) ($r[$c] ?? '') : ($c === $cols[0] ? (string) $r : '');
                        $row[$c] = $c === 'url' ? clean_url($v) : clean_text($v, 1000);
                    }
                    if (implode('', $row) !== '') {
                        $rows[] = $row;
                    }
                }
                $out[$key] = $rows;
                break;
        }
    }
    $out['slug'] = slugify((string) ($in['slug'] ?? '') !== '' ? (string) $in['slug'] : (string) ($out['title'] ?? ''));
    return $out;
}

/** Media path → absolute file inside the public website folder, or '' when missing or outside it. */
function cms_import_media_file(string $path): string
{
    $site = realpath(PUBLIC_SITE_ROOT_PATH);
    $file = $site !== false ? realpath($site . '/' . $path) : false;
    if ($file === false || !is_file($file) || !str_starts_with($file, $site . DIRECTORY_SEPARATOR)) {
        return '';
    }
    return $file;
}

/**
 * Run the import. Returns a report:
 *   created/skipped: [type => [[title, reason?], ...]]
 *   categories, media (added, existing, missing), settings, warnings, dry_run
 */
function cms_import_run(array $bundle, bool $dryRun, string $by = ''): array
{
    $report = ['dry_run' => $dryRun, 'created' => [], 'skipped' => [], 'categories' => [], 'media' => ['added' => 0, 'existing' => 0, 'missing' => []], 'settings' => [], 'warnings' => []];
    $pdo = cms_db();
    if ($pdo->inTransaction()) {
        throw new RuntimeException('The import must start outside a transaction.');
    }
    $pdo->beginTransaction();
    try {
        cms_import_apply($bundle, $report);
        if ($dryRun) {
            $pdo->rollBack();
        } else {
            $made = array_sum(array_map('count', $report['created']));
            if ($made || $report['media']['added'] || $report['categories'] || $report['settings']) activity_log('imported', null, null, 'Imported website content: ' . $made . ' items, ' . $report['media']['added'] . ' media files'
                . ($report['categories'] ? ', ' . count($report['categories']) . ' categories' : '') . ($by !== '' ? ' (' . $by . ')' : ''));
            $pdo->commit();
        }
    } catch (Throwable $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        throw $e;
    }
    return $report;
}

function cms_import_apply(array $bundle, array &$report): void
{
    $types = content_types();
    $u = cms_user();
    $uid = $u['id'] ?? null;

    // 1. Categories named by the content file (solution filters) and any category an item needs.
    $needed = [];
    foreach ($bundle['categories'] as $type => $cats) {
        foreach ((array) $cats as $c) {
            $needed[$type][(string) $c['slug']] = (string) ($c['name'] ?? $c['slug']);
        }
    }
    foreach ($bundle['items'] as $type => $items) {
        foreach ((array) $items as $it) {
            $slug = (string) ($it['category_slug'] ?? '');
            if ($slug !== '' && !isset($needed[$type][$slug])) {
                $needed[$type][$slug] = ucwords(str_replace('-', ' ', $slug));
            }
        }
    }
    $catIds = [];
    foreach ($needed as $type => $cats) {
        $table = $types[$type]['cat_table'] ?? null;
        if (!$table) {
            continue;
        }
        foreach ($cats as $slug => $name) {
            $slug = slugify($slug);
            $id = db_val("SELECT id FROM {$table} WHERE slug = ?", [$slug]);
            if (!$id) {
                $order = 1 + (int) db_val("SELECT COALESCE(MAX(display_order), 0) FROM {$table}");
                db_exec("INSERT INTO {$table} (name, slug, display_order) VALUES (?, ?, ?)", [clean_text($name, 120), $slug, $order]);
                $id = cms_db()->lastInsertId();
                $report['categories'][] = $types[$type]['label'] . ' category “' . $name . '”';
            }
            $catIds[$type][$slug] = (int) $id;
        }
    }

    // 2. Media: register existing files in place.
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    foreach ($bundle['media'] as $m) {
        $path = clean_media_path((string) ($m['path'] ?? ''));
        $file = $path !== '' ? cms_import_media_file($path) : '';
        if ($file === '') {
            $report['media']['missing'][] = (string) ($m['path'] ?? '');
            continue;
        }
        if (db_val('SELECT id FROM cms_media WHERE path_hash = ?', [hash('sha256', $path)])) {
            $report['media']['existing']++;
            continue;
        }
        $mime = (string) $finfo->file($file);
        $size = @getimagesize($file) ?: [null, null];
        $category = in_array($m['category'] ?? '', CMS_MEDIA_CATEGORIES, true) ? $m['category'] : 'General';
        db_exec('INSERT INTO cms_media (path, path_hash, original_name, title, alt_text, mime, size_bytes, width, height, category, uploaded_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$path, hash('sha256', $path), basename($path), pathinfo($path, PATHINFO_FILENAME), clean_text((string) ($m['alt'] ?? ''), 500),
                $mime, (int) filesize($file), $size[0] ?: null, $size[1] ?: null, $category, $uid]);
        $report['media']['added']++;
    }

    // 3. Content items, published as they are on the live site today.
    foreach ($types as $type => $t) {
        $items = $bundle['items'][$type] ?? [];
        usort($items, static fn($a, $b) => ((int) ($a['order'] ?? 0)) <=> ((int) ($b['order'] ?? 0)));
        foreach ($items as $it) {
            $key = clean_text((string) ($it['import_key'] ?? ''), 190);
            $data = cms_import_normalize($type, (array) ($it['data'] ?? []));
            $title = (string) ($data['title'] ?? '');
            if ($key === '' || $title === '' || $data['slug'] === '') {
                $report['warnings'][] = $t['label'] . ' without an import key, title or slug was skipped.';
                continue;
            }
            if ($existing = db_one("SELECT id, title FROM {$t['table']} WHERE import_key = ?", [$key])) {
                $report['skipped'][$type][] = [$title, 'already imported'];
                continue;
            }
            $clash = db_val("SELECT id FROM {$t['table']} WHERE slug = ?", [$data['slug']])
                ?: db_val("SELECT id FROM {$t['table']} WHERE draft_data IS NOT NULL AND JSON_UNQUOTE(JSON_EXTRACT(draft_data, '$.slug')) = ?", [$data['slug']]);
            if ($clash) {
                $report['skipped'][$type][] = [$title, 'the URL slug “' . $data['slug'] . '” is already used by another ' . strtolower($t['label'])];
                $report['warnings'][] = $t['label'] . ' “' . $title . '” was not imported because its URL slug is already in use.';
                continue;
            }
            $catSlug = (string) ($it['category_slug'] ?? '');
            if (array_key_exists('category_id', $data)) {
                $data['category_id'] = $catSlug !== '' ? ($catIds[$type][slugify($catSlug)] ?? null) : null;
            }
            $status = ($it['status'] ?? 'published') === 'published' ? 'published' : 'draft';
            if ($status === 'published' && ($errors = content_publish_errors($type, $data))) {
                $status = 'draft';
                $report['warnings'][] = $t['label'] . ' “' . $title . '” was imported as a draft: ' . implode(' ', $errors);
            }
            $order = 1 + (int) db_val("SELECT COALESCE(MAX(display_order), 0) FROM {$t['table']}");
            $json = content_encode($data);
            $isBlog = $type === 'blog';
            db_exec("INSERT INTO {$t['table']} (title, slug, category_id, status, display_order, live_data, draft_data, import_key, published_at, created_by, updated_by"
                . ($isBlog ? ', publish_date' : '') . ') VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?' . ($isBlog ? ', ?' : '') . ')',
                array_merge([$title, $data['slug'], $data['category_id'] ?? null, $status, $order,
                    $status === 'published' ? $json : null, $status === 'published' ? null : $json, $key,
                    $status === 'published' ? date('Y-m-d H:i:s') : null, $uid, $uid],
                    $isBlog ? [($data['publish_date'] ?? '') !== '' ? $data['publish_date'] : null] : []));
            $id = (int) cms_db()->lastInsertId();
            content_add_revision($type, $id, $data, $status, 'Imported from website (' . clean_text((string) ($it['source'] ?? 'site'), 180) . ')');
            $report['created'][$type][] = [$title, $status];
        }
    }

    // 4. Settings, only while empty.
    foreach ((array) $bundle['settings'] as $k => $v) {
        if (!in_array($k, ['public_phone', 'public_email'], true) || !is_string($v) || $v === '') {
            continue;
        }
        if ($k === 'public_email' && !filter_var($v, FILTER_VALIDATE_EMAIL)) {
            continue;
        }
        $current = (string) db_val('SELECT setting_value FROM cms_settings WHERE setting_key = ?', [$k]);
        if ($current !== '') {
            continue;
        }
        db_exec('INSERT INTO cms_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$k, clean_text($v, 120)]);
        $report['settings'][] = $k;
    }
    foreach ((array) ($bundle['warnings'] ?? []) as $w) {
        $report['warnings'][] = 'From the content file: ' . clean_text((string) $w, 300);
    }
}

/** One-line summary of a report, for flashes and the command line. */
function cms_import_summary(array $r): string
{
    $made = array_sum(array_map('count', $r['created']));
    $skipped = array_sum(array_map('count', $r['skipped']));
    return ($r['dry_run'] ? 'Preview: would import ' : 'Imported ') . $made . ' item' . ($made === 1 ? '' : 's')
        . ', ' . ($r['dry_run'] ? 'would register ' : 'registered ') . $r['media']['added'] . ' media file' . ($r['media']['added'] === 1 ? '' : 's')
        . ($skipped ? '; ' . $skipped . ' already present' : '')
        . (count($r['media']['missing']) ? '; ' . count($r['media']['missing']) . ' media files not found' : '') . '.';
}

<?php
/**
 * Content types and their lifecycle (draft → published → hidden → deleted).
 *
 * Each content row keeps:
 *   live_data   what the public website shows (only when status = published)
 *   draft_data  unpublished edits; saving a published item never touches live_data
 * Publishing copies draft_data into live_data inside one transaction and stores a revision.
 */

const CMS_SEO_FIELDS = [
    'seo_title' => ['text', 70],
    'meta_description' => ['textarea', 300],
    'canonical' => ['url'],
    'og_title' => ['text', 120],
    'og_description' => ['textarea', 300],
    'og_image' => ['media'],
];

function content_types(): array
{
    return [
        'product' => [
            'table' => 'cms_products', 'module' => 'products', 'label' => 'Product', 'plural' => 'Products',
            'cat_table' => 'cms_product_categories', 'prefix' => '/products/', 'title_label' => 'Product name',
            'required' => ['title' => 'Product name', 'heading' => 'Main heading', 'cta_text' => 'CTA button text', 'cta_url' => 'CTA destination URL'],
            'fields' => [
                'title' => ['text', 200], 'category_id' => ['category'], 'heading' => ['text', 200], 'subheading' => ['text', 200],
                'series' => ['text', 120], 'tagline' => ['text', 150],
                'short_description' => ['textarea', 600], 'detailed_description' => ['html'], 'brochure' => ['media'],
                'hero_image' => ['media'], 'hero_alt' => ['text', 250], 'gallery' => ['gallery'],
                'videos' => ['list', ['url', 'title']],
                'pixel_pitch' => ['text', 200], 'brightness' => ['text', 100], 'refresh_rate' => ['text', 100], 'viewing_distance' => ['text', 100],
                'dimensions' => ['text', 200], 'resolution' => ['text', 200], 'ip_rating' => ['text', 60],
                'specs' => ['list', ['label', 'value']], 'features' => ['list', ['title', 'text']],
                'benefits' => ['list', ['text']], 'applications' => ['list', ['text']],
                'cta_text' => ['text', 60], 'cta_url' => ['url'],
            ] + CMS_SEO_FIELDS,
            'appears' => ['Products page', 'Product detail page', 'Homepage Product Systems carousel', 'Navbar Products dropdown', 'Footer Products links', 'Related products sections'],
        ],
        'solution' => [
            'table' => 'cms_solutions', 'module' => 'solutions', 'label' => 'Solution', 'plural' => 'Solutions',
            'cat_table' => 'cms_solution_categories', 'prefix' => '/solutions/', 'title_label' => 'Solution name',
            'required' => ['title' => 'Solution name', 'heading' => 'Page heading', 'cta_text' => 'CTA text', 'cta_url' => 'CTA link'],
            'fields' => [
                'title' => ['text', 200], 'category_id' => ['category'], 'heading' => ['text', 200], 'subheading' => ['text', 200],
                'short_description' => ['textarea', 600], 'detailed_description' => ['html'],
                'hero_image' => ['media'], 'background_image' => ['media'], 'installation_images' => ['gallery'], 'gallery' => ['gallery'],
                'applications' => ['list', ['text']], 'benefits' => ['list', ['title', 'text']], 'features' => ['list', ['text']],
                'case_studies' => ['list', ['title', 'location', 'url']], 'related_products' => ['idlist'],
                'cta_text' => ['text', 60], 'cta_url' => ['url'],
            ] + CMS_SEO_FIELDS,
            'appears' => ['Solutions page', 'Solution detail page', 'Navbar Solutions dropdown', 'Footer Solutions links', 'Homepage solution sections', 'XML sitemap'],
        ],
        'blog' => [
            'table' => 'cms_blogs', 'module' => 'blogs', 'label' => 'Blog', 'plural' => 'Blogs',
            'cat_table' => 'cms_blog_categories', 'prefix' => '/blogs/', 'title_label' => 'Blog title',
            'required' => ['title' => 'Blog title', 'content' => 'Article content', 'author_name' => 'Author name'],
            'fields' => [
                'title' => ['text', 250], 'excerpt' => ['textarea', 600], 'content' => ['html'], 'featured_image' => ['media'],
                'featured_alt' => ['text', 250], 'featured_caption' => ['text', 300], 'author_id' => ['int', 0, 2147483647],
                'author_name' => ['text', 120], 'author_image' => ['media'], 'category_id' => ['category'], 'tags' => ['text', 600],
                'publish_date' => ['date'], 'focus_keyword' => ['text', 100],
            ] + CMS_SEO_FIELDS,
            'appears' => ['Blogs page', 'Article page', 'XML sitemap'],
        ],
        'download' => [
            'table' => 'cms_downloads', 'module' => 'downloads', 'label' => 'Download', 'plural' => 'Downloads',
            'cat_table' => 'cms_download_categories', 'prefix' => '', 'title_label' => 'Download title',
            'required' => ['title' => 'Download title', 'category_id' => 'Category'],
            'fields' => [
                'title' => ['text', 200], 'category_id' => ['category'], 'description' => ['textarea', 1000],
                'file_type' => ['select', ['PDF', 'WEBP', 'JPG', 'PNG', 'ZIP', 'MP4', 'Link']], 'version' => ['text', 40],
                'icon' => ['select', ['auto', 'document', 'image', 'software', 'link']], 'file_path' => ['media'], 'external_url' => ['url'],
                'thumbnail' => ['media'], 'file_size' => ['text', 30], 'download_name' => ['text', 150],
            ],
            'appears' => ['Downloads page'],
        ],
        'review' => [
            'table' => 'cms_reviews', 'module' => 'reviews', 'label' => 'Testimonial', 'plural' => 'Testimonials',
            'cat_table' => null, 'prefix' => '', 'title_label' => 'Customer name',
            'required' => ['title' => 'Customer name', 'text' => 'Review content', 'rating' => 'Star rating'],
            'fields' => [
                'title' => ['text', 120], 'subtitle' => ['text', 120], 'company' => ['text', 150], 'designation' => ['text', 120],
                'profile_image' => ['media'], 'rating' => ['int', 1, 5], 'review_date' => ['date'], 'text' => ['html'], 'genuine' => ['bool'],
            ],
            'appears' => ['Homepage · CLIENT TRUST section'],
        ],
    ];
}

function content_type(string $type): array
{
    $t = content_types()[$type] ?? null;
    if (!$t) {
        http_response_code(404);
        exit('Unknown content type');
    }
    $t['key'] = $type;
    return $t;
}

function content_type_by_module(string $module): ?string
{
    foreach (content_types() as $k => $t) {
        if ($t['module'] === $module) {
            return $k;
        }
    }
    return null;
}

/* --------------------------------------------------------------- Reading -- */

function content_decode(?string $json): array
{
    if ($json === null || $json === '') {
        return [];
    }
    $d = json_decode($json, true);
    return is_array($d) ? $d : [];
}

function content_encode(array $data): string
{
    return json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE);
}

/** The version an editor should see: pending draft, otherwise live. */
function content_working_data(array $row): array
{
    $d = $row['draft_data'] !== null ? content_decode($row['draft_data']) : content_decode($row['live_data']);
    $d['title'] = $d['title'] ?? $row['title'];
    $d['slug'] = $d['slug'] ?? $row['slug'];
    $d['category_id'] = $d['category_id'] ?? $row['category_id'];
    return $d;
}

function content_get(string $type, int $id): ?array
{
    $t = content_type($type);
    $row = db_one("SELECT c.*, cu.name AS created_by_name, uu.name AS updated_by_name, du.name AS deleted_by_name
                   FROM {$t['table']} c
                   LEFT JOIN cms_users cu ON cu.id = c.created_by
                   LEFT JOIN cms_users uu ON uu.id = c.updated_by
                   LEFT JOIN cms_users du ON du.id = c.deleted_by
                   WHERE c.id = ?", [$id]);
    return $row;
}

/** Listing rows (excludes deleted). $status filters by status; 'changes' = has unpublished edits. */
function content_list(string $type, string $status = '', string $sort = 'order'): array
{
    $t = content_type($type);
    $where = "c.status <> 'deleted'";
    $params = [];
    if (in_array($status, ['draft', 'published', 'hidden'], true)) {
        $where .= ' AND c.status = ?';
        $params[] = $status;
    } elseif ($status === 'changes') {
        $where .= ' AND c.draft_data IS NOT NULL';
    }
    $catJoin = $t['cat_table'] ? "LEFT JOIN {$t['cat_table']} cat ON cat.id = c.category_id" : '';
    $catCol = $t['cat_table'] ? 'cat.name AS category_name' : "'' AS category_name";
    $order = $sort === 'updated' ? 'c.updated_at DESC' : 'c.display_order ASC, c.id ASC';
    return db_all("SELECT c.id, c.title, c.slug, c.import_key, c.category_id, c.status, c.display_order, c.updated_at, c.published_at, c.version,
                          c.draft_data IS NOT NULL AS has_changes, c.live_data IS NOT NULL AS was_published,
                          c.draft_data, c.live_data, uu.name AS updated_by_name, {$catCol}
                   FROM {$t['table']} c {$catJoin} LEFT JOIN cms_users uu ON uu.id = c.updated_by
                   WHERE {$where} ORDER BY {$order}", $params);
}

function content_counts(string $type): array
{
    $t = content_type($type);
    $c = ['all' => 0, 'draft' => 0, 'published' => 0, 'hidden' => 0, 'deleted' => 0, 'changes' => 0];
    foreach (db_all("SELECT status, COUNT(*) n, SUM(draft_data IS NOT NULL) ch FROM {$t['table']} GROUP BY status") as $r) {
        $c[$r['status']] = (int) $r['n'];
        if ($r['status'] !== 'deleted') {
            $c['all'] += (int) $r['n'];
            $c['changes'] += (int) $r['ch'];
        }
    }
    return $c;
}

function content_categories(string $type): array
{
    $t = content_type($type);
    return $t['cat_table'] ? db_all("SELECT id, name, slug, display_order FROM {$t['cat_table']} ORDER BY display_order, name") : [];
}

function content_revisions(string $type, int $id, int $limit = 50): array
{
    return db_all('SELECT r.id, r.version, r.status, r.note, r.created_at, u.name AS by_name FROM cms_revisions r LEFT JOIN cms_users u ON u.id = r.created_by
                   WHERE r.content_type = ? AND r.content_id = ? ORDER BY r.version DESC LIMIT ' . (int) $limit, [$type, $id]);
}

function content_public_url(string $type, string $slug, ?string $importKey = null): string
{
    $t = content_type($type);
    if ($type === 'blog') {
        return blog_public_path($slug, $importKey); // migrated Zoho articles keep /blogs/post?slug=
    }
    return $t['prefix'] !== '' && $slug !== '' ? $t['prefix'] . $slug : '';
}

/* ------------------------------------------------------- Parsing a form -- */

/** Build a clean data array from $_POST according to the type's field definitions. */
function content_parse_post(string $type, array $post): array
{
    $t = content_type($type);
    $data = [];
    foreach ($t['fields'] as $key => $def) {
        $kind = $def[0];
        $raw = $post[$key] ?? null;
        switch ($kind) {
            case 'text':
                $data[$key] = clean_text($raw, $def[1] ?? 500);
                break;
            case 'textarea':
                $data[$key] = clean_multiline($raw, $def[1] ?? 5000);
                break;
            case 'html':
                $data[$key] = clean_rich_html($raw);
                break;
            case 'url':
                $data[$key] = clean_url($raw);
                break;
            case 'media':
                $data[$key] = clean_media_path($raw);
                break;
            case 'bool':
                $data[$key] = !empty($raw);
                break;
            case 'date':
                $data[$key] = (is_string($raw) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $raw)) ? $raw : '';
                break;
            case 'int':
                $n = (int) $raw;
                $data[$key] = max($def[1] ?? PHP_INT_MIN, min($def[2] ?? PHP_INT_MAX, $n));
                break;
            case 'select':
                $data[$key] = in_array($raw, $def[1], true) ? $raw : $def[1][0];
                break;
            case 'category':
                $data[$key] = ctype_digit((string) $raw) && (int) $raw > 0 ? (int) $raw : null;
                break;
            case 'gallery':
                $data[$key] = array_values(array_filter(array_map('clean_media_path', is_array($raw) ? $raw : []), static fn($v) => $v !== ''));
                break;
            case 'idlist':
                $data[$key] = array_values(array_unique(array_filter(array_map('intval', is_array($raw) ? $raw : []), static fn($v) => $v > 0)));
                break;
            case 'list':
                $cols = $def[1];
                $rows = [];
                $first = is_array($raw[$cols[0]] ?? null) ? $raw[$cols[0]] : [];
                foreach (array_keys($first) as $i) {
                    $row = [];
                    $empty = true;
                    foreach ($cols as $c) {
                        $v = $raw[$c][$i] ?? '';
                        $v = ($c === 'url') ? clean_url($v) : clean_text($v, 1000);
                        $row[$c] = $v;
                        if ($v !== '') {
                            $empty = false;
                        }
                    }
                    if (!$empty) {
                        $rows[] = count($cols) === 1 ? $row[$cols[0]] : $row;
                    }
                }
                $data[$key] = $rows;
                break;
        }
    }
    $data['slug'] = slugify((string) ($post['slug'] ?? '') !== '' ? (string) $post['slug'] : (string) ($data['title'] ?? ''));
    if ($type === 'review') {
        // Review content now comes from the rich-text editor (sanitised by clean_rich_html above).
        // Reviews saved before, or copied from Google, have no text_format and stay plain text.
        $data['text_format'] = 'html';
    }
    return $data;
}

/** Errors that block saving at all. */
function content_save_errors(string $type, array $data, int $id): array
{
    $t = content_type($type);
    $errors = [];
    if (($data['title'] ?? '') === '') {
        $errors['title'] = $t['title_label'] . ' is required.';
    }
    if ($data['slug'] === '') {
        $errors['slug'] = 'URL slug is required.';
    } else {
        $clash = db_val("SELECT id FROM {$t['table']} WHERE slug = ? AND id <> ?", [$data['slug'], $id]);
        if (!$clash) {
            $clash = db_val("SELECT id FROM {$t['table']} WHERE id <> ? AND draft_data IS NOT NULL AND JSON_UNQUOTE(JSON_EXTRACT(draft_data, '$.slug')) = ?", [$id, $data['slug']]);
        }
        if ($clash) {
            $errors['slug'] = 'Another ' . strtolower($t['label']) . ' already uses this URL slug (it may be in the Recycle Bin).';
        }
    }
    if ($type === 'download' && ($data['file_path'] ?? '') === '' && ($data['external_url'] ?? '') === '' && empty($_FILES['upload']['name'])) {
        // allowed as draft; checked again on publish
    }
    if (isset($t['fields']['category_id']) && ($data['category_id'] ?? null) !== null && $t['cat_table']) {
        if (!db_val("SELECT id FROM {$t['cat_table']} WHERE id = ?", [$data['category_id']])) {
            $errors['category_id'] = 'Choose a valid category.';
        }
    }
    return $errors;
}

/** Additional checks before a version can go live. */
function content_publish_errors(string $type, array $data): array
{
    $t = content_type($type);
    $errors = [];
    foreach ($t['required'] as $key => $label) {
        $v = $data[$key] ?? '';
        if ($v === '' || $v === null || $v === []) {
            $errors[$key] = $label . ' is required before publishing.';
        }
    }
    if ($type === 'review' && empty($data['genuine'])) {
        $errors['genuine'] = 'Confirm that this is a genuine customer review before publishing.';
    }
    if ($type === 'download' && ($data['file_path'] ?? '') === '' && ($data['external_url'] ?? '') === '') {
        $errors['file_path'] = 'Upload a file or enter an external download URL before publishing.';
    }
    return $errors;
}

/* ----------------------------------------------------------- Lifecycle -- */

function content_next_version(string $type, int $id): int
{
    return 1 + (int) db_val('SELECT COALESCE(MAX(version), 0) FROM cms_revisions WHERE content_type = ? AND content_id = ?', [$type, $id]);
}

function content_add_revision(string $type, int $id, array $data, string $status, string $note): int
{
    $v = content_next_version($type, $id);
    $u = cms_user();
    db_exec('INSERT INTO cms_revisions (content_type, content_id, version, status, data, note, created_by) VALUES (?, ?, ?, ?, ?, ?, ?)',
        [$type, $id, $v, $status, content_encode($data), mb_substr($note, 0, 255), $u['id'] ?? null]);
    db_exec('UPDATE ' . content_type($type)['table'] . ' SET version = ? WHERE id = ?', [$v, $id]);
    return $v;
}

/** Create a new item as a draft. Returns the new id. */
function content_create(string $type, array $data, string $note = 'Created'): int
{
    $t = content_type($type);
    $u = cms_user();
    return db_tx(function () use ($t, $type, $data, $u, $note) {
        $order = 1 + (int) db_val("SELECT COALESCE(MAX(display_order), 0) FROM {$t['table']}");
        db_exec("INSERT INTO {$t['table']} (title, slug, category_id, status, display_order, draft_data, created_by, updated_by) VALUES (?, ?, ?, 'draft', ?, ?, ?, ?)",
            [$data['title'], $data['slug'], $data['category_id'] ?? null, $order, content_encode($data), $u['id'] ?? null, $u['id'] ?? null]);
        $id = (int) cms_db()->lastInsertId();
        content_add_revision($type, $id, $data, 'draft', $note);
        return $id;
    });
}

/** Save edits as a draft. Live content is untouched while the item is published or hidden. */
function content_save_draft(string $type, int $id, array $data, string $note = 'Saved draft'): void
{
    $t = content_type($type);
    $u = cms_user();
    $row = content_get($type, $id);
    db_tx(function () use ($t, $type, $id, $data, $u, $row, $note) {
        if ($row['live_data'] === null) {
            // Never published: the row columns follow the draft.
            db_exec("UPDATE {$t['table']} SET title = ?, slug = ?, category_id = ?, draft_data = ?, updated_by = ? WHERE id = ?",
                [$data['title'], $data['slug'], $data['category_id'] ?? null, content_encode($data), $u['id'] ?? null, $id]);
        } else {
            db_exec("UPDATE {$t['table']} SET draft_data = ?, updated_by = ? WHERE id = ?", [content_encode($data), $u['id'] ?? null, $id]);
        }
        content_add_revision($type, $id, $data, 'draft', $note);
    });
}

/** Publish the working version. Returns errors (empty on success). */
function content_publish(string $type, int $id): array
{
    $t = content_type($type);
    $row = content_get($type, $id);
    if (!$row || $row['status'] === 'deleted') {
        return ['_' => 'This item no longer exists.'];
    }
    $data = content_working_data($row);
    $errors = content_publish_errors($type, $data);
    if ($errors) {
        return $errors;
    }
    $u = cms_user();
    db_tx(function () use ($t, $type, $id, $data, $row, $u) {
        $oldSlug = $row['live_data'] !== null ? $row['slug'] : '';
        db_exec("UPDATE {$t['table']} SET title = ?, slug = ?, category_id = ?, live_data = ?, draft_data = NULL, status = 'published',
                 prev_status = NULL, published_at = NOW(), updated_by = ?" . ($type === 'blog' ? ', publish_date = ?' : '') . ' WHERE id = ?',
            array_merge([$data['title'], $data['slug'], $data['category_id'] ?? null, content_encode($data), $u['id'] ?? null],
                $type === 'blog' ? [($data['publish_date'] ?? '') !== '' ? $data['publish_date'] : date('Y-m-d')] : [], [$id]));
        if ($oldSlug !== '' && $oldSlug !== $data['slug'] && $t['prefix'] !== '') {
            // Keep old links working: 301 from the previous URL to the new one.
            db_exec('INSERT INTO cms_redirects (from_path, to_path, http_code, created_by) VALUES (?, ?, 301, ?)
                     ON DUPLICATE KEY UPDATE to_path = VALUES(to_path), http_code = 301',
                [$t['prefix'] . $oldSlug, $t['prefix'] . $data['slug'], $u['id'] ?? null]);
            db_exec('DELETE FROM cms_redirects WHERE from_path = ?', [$t['prefix'] . $data['slug']]);
        }
        content_add_revision($type, $id, $data, 'published', 'Published');
    });
    activity_log('published', $type, $id, 'Published ' . strtolower($t['label']) . ' “' . $data['title'] . '”');
    return [];
}

function content_set_hidden(string $type, int $id): bool
{
    $t = content_type($type);
    $u = cms_user();
    $n = db_exec("UPDATE {$t['table']} SET status = 'hidden', updated_by = ? WHERE id = ? AND status IN ('published','draft')", [$u['id'] ?? null, $id]);
    if ($n) {
        activity_log('hidden', $type, $id, 'Hid ' . strtolower($t['label']) . ' “' . content_title($type, $id) . '”');
    }
    return $n > 0;
}

function content_soft_delete(string $type, int $id): bool
{
    $t = content_type($type);
    $u = cms_user();
    $n = db_exec("UPDATE {$t['table']} SET prev_status = status, status = 'deleted', deleted_at = NOW(), deleted_by = ? WHERE id = ? AND status <> 'deleted'", [$u['id'] ?? null, $id]);
    if ($n) {
        activity_log('deleted', $type, $id, 'Moved ' . strtolower($t['label']) . ' “' . content_title($type, $id) . '” to the Recycle Bin');
    }
    return $n > 0;
}

/** Restored items stay off the website until someone publishes them. */
function content_restore(string $type, int $id): bool
{
    $t = content_type($type);
    $u = cms_user();
    $n = db_exec("UPDATE {$t['table']} SET status = IF(live_data IS NULL, 'draft', 'hidden'), prev_status = NULL, deleted_at = NULL, deleted_by = NULL, updated_by = ?
                  WHERE id = ? AND status = 'deleted'", [$u['id'] ?? null, $id]);
    if ($n) {
        activity_log('restored', $type, $id, 'Restored ' . strtolower($t['label']) . ' “' . content_title($type, $id) . '” from the Recycle Bin (unpublished)');
    }
    return $n > 0;
}

/** Things that still point at this item and would break if it were removed for good. */
function content_dependencies(string $type, int $id): array
{
    $deps = [];
    if ($type === 'blog' && cms_table_exists('blog_comments')) {
        $slug = (string) db_val('SELECT slug FROM cms_blogs WHERE id = ?', [$id]);
        $n = (int) db_val('SELECT COUNT(*) FROM blog_comments WHERE article_slug = ?', [$slug]);
        if ($n > 0) {
            $deps[] = $n . ' visitor comment' . ($n === 1 ? '' : 's') . ' and replies belong to this article. Delete them under Blogs → Comments first, or keep the article in the Recycle Bin';
        }
    }
    if ($type === 'product') {
        foreach (db_all("SELECT id, title, live_data, draft_data FROM cms_solutions WHERE status <> 'deleted'") as $s) {
            foreach (['live_data', 'draft_data'] as $col) {
                if (in_array($id, content_decode($s[$col])['related_products'] ?? [], true)) {
                    $deps[] = 'Solution “' . $s['title'] . '” lists it as a related product';
                    break;
                }
            }
        }
    }
    return $deps;
}

function content_purge(string $type, int $id): array
{
    $t = content_type($type);
    $row = content_get($type, $id);
    if (!$row || $row['status'] !== 'deleted') {
        return ['Only items in the Recycle Bin can be permanently deleted.'];
    }
    $deps = content_dependencies($type, $id);
    if ($deps) {
        return $deps;
    }
    db_tx(function () use ($t, $type, $id, $row) {
        if ($row['live_data'] !== null && $t['prefix'] !== '') {
            // The old public URL answers 410 Gone instead of a broken page (Phase 4 router).
            db_exec('INSERT INTO cms_redirects (from_path, to_path, http_code) VALUES (?, NULL, 410) ON DUPLICATE KEY UPDATE to_path = NULL, http_code = 410', [$t['prefix'] . $row['slug']]);
        }
        db_exec('DELETE FROM cms_revisions WHERE content_type = ? AND content_id = ?', [$type, $id]);
        db_exec("DELETE FROM {$t['table']} WHERE id = ?", [$id]);
    });
    activity_log('purged', $type, $id, 'Permanently deleted ' . strtolower($t['label']) . ' “' . $row['title'] . '”');
    return [];
}

function content_duplicate(string $type, int $id): int
{
    $t = content_type($type);
    $row = content_get($type, $id);
    $data = content_working_data($row);
    $data['title'] = 'Copy of ' . $data['title'];
    unset($data['legacy']); // the copy is a new article, not the migrated original
    $base = slugify($data['slug'] . '-copy');
    $slug = $base;
    for ($i = 2; db_val("SELECT id FROM {$t['table']} WHERE slug = ?", [$slug]); $i++) {
        $slug = $base . '-' . $i;
    }
    $data['slug'] = $slug;
    $newId = content_create($type, $data, 'Duplicated from #' . $id);
    activity_log('created', $type, $newId, 'Duplicated ' . strtolower($t['label']) . ' “' . $row['title'] . '”');
    return $newId;
}

function content_reorder(string $type, array $ids): void
{
    $t = content_type($type);
    db_tx(function () use ($t, $ids) {
        foreach (array_values($ids) as $i => $id) {
            db_exec("UPDATE {$t['table']} SET display_order = ? WHERE id = ?", [$i + 1, (int) $id]);
        }
    });
    activity_log('reordered', $type, null, 'Changed the display order of ' . strtolower($t['plural']));
}

function content_restore_revision(string $type, int $id, int $revisionId): bool
{
    $rev = db_one('SELECT version, data FROM cms_revisions WHERE id = ? AND content_type = ? AND content_id = ?', [$revisionId, $type, $id]);
    if (!$rev) {
        return false;
    }
    $data = content_decode($rev['data']);
    $errors = content_save_errors($type, $data, $id);
    if (isset($errors['slug'])) {
        $data['slug'] = content_get($type, $id)['slug'];
    }
    content_save_draft($type, $id, $data, 'Restored from v' . $rev['version']);
    activity_log('restored', $type, $id, 'Restored version ' . $rev['version'] . ' of “' . $data['title'] . '” as a draft');
    return true;
}

function content_title(string $type, int $id): string
{
    return (string) db_val('SELECT title FROM ' . content_type($type)['table'] . ' WHERE id = ?', [$id]);
}

/** Every deleted item across types, for the Recycle Bin. */
function content_trash(): array
{
    $rows = [];
    foreach (content_types() as $key => $t) {
        foreach (db_all("SELECT c.id, c.title, c.prev_status, c.deleted_at, u.name AS by_name FROM {$t['table']} c LEFT JOIN cms_users u ON u.id = c.deleted_by WHERE c.status = 'deleted'") as $r) {
            $r['type'] = $key;
            $r['type_label'] = $t['label'];
            $rows[] = $r;
        }
    }
    usort($rows, static fn($a, $b) => strcmp((string) $b['deleted_at'], (string) $a['deleted_at']));
    return $rows;
}

/* ------------------------------------------------------ Review content -- */

/** True when a review's text was written in the rich-text editor (sanitised HTML). */
function review_is_html(array $d): bool
{
    return ($d['text_format'] ?? '') === 'html';
}

/**
 * Review content as editor HTML. Plain-text reviews (saved before the rich-text editor, or
 * copied from Google) become escaped paragraphs, so their wording is kept exactly.
 */
function review_text_html(array $d): string
{
    $text = (string) ($d['text'] ?? '');
    if (review_is_html($d) || $text === '') {
        return $text;
    }
    $paras = preg_split('/\n\s*\n/', str_replace(["\r\n", "\r"], "\n", trim($text))) ?: [];
    $out = '';
    foreach ($paras as $p) {
        if (trim($p) !== '') {
            $out .= '<p>' . nl2br(e(trim($p)), false) . '</p>';
        }
    }
    return $out;
}

/** Review content as plain text (for lists and search), whatever its format. */
function review_text_plain(array $d): string
{
    $text = (string) ($d['text'] ?? '');
    if (!review_is_html($d)) {
        return $text;
    }
    $text = preg_replace('#<(br|/p|/h[2-4]|/li|/blockquote|/tr|hr)\b[^>]*>#i', '$0 ', $text) ?? $text;
    return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($text), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
}

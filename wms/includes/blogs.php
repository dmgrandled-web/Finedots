<?php
/**
 * Native blog publishing: authors, tags, dashboard queries, autosave and helpers.
 * Articles themselves use the shared content lifecycle in content.php (type 'blog').
 */

const BLOG_WORDS_PER_MINUTE = 200;
const BLOG_RECOMMENDED_IMAGE = '1600 × 900 px (16:9), at least 1200 × 675 px';
const BLOG_SOURCES = ['zoho' => 'Zoho Sites feed + FineDots WMS', 'cms' => 'FineDots WMS only'];
/** Keys kept from the stored article when the editor form is saved (not edited in the form). */
const BLOG_PRESERVED_KEYS = ['legacy'];

function blog_tables_ready(): bool
{
    return cms_table_exists('cms_blog_authors') && cms_table_exists('cms_blog_tags');
}

/** Where the public Blogs page reads from: 'zoho' (feed + CMS posts) or 'cms' (CMS only). */
function blog_source(): string
{
    $forced = cms_private_config()['blog_source'] ?? null;
    if ($forced === 'cms' || $forced === 'zoho') {
        return $forced;
    }
    $v = cms_setting('blog_source', 'zoho');
    return isset(BLOG_SOURCES[$v]) ? $v : 'zoho';
}

/* --------------------------------------------------------------- Text stats -- */

/** Words in HTML or text, counting Tamil and other scripts (not just Latin). */
function blog_word_count(string $html): int
{
    $text = trim(html_entity_decode(strip_tags(str_replace(['<br>', '</p>', '</li>', '</h2>', '</h3>', '</h4>', '</td>'], ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
    if ($text === '') {
        return 0;
    }
    return count(preg_split('/[\s\x{00A0}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: []);
}

function blog_read_minutes(string $html): int
{
    return max(1, (int) ceil(blog_word_count($html) / BLOG_WORDS_PER_MINUTE));
}

/** A plain-text summary of HTML, cut at a word boundary. */
function blog_summary(string $html, int $max = 160): string
{
    $text = trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(preg_replace('#<(br|/p|/li|/h[1-6]|/td|/th|/blockquote|/figcaption|/div)\b[^>]*>#i', '$0 ', $html) ?? $html), ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?? '');
    if (mb_strlen($text) <= $max) {
        return $text;
    }
    $cut = mb_substr($text, 0, $max - 1);
    $sp = mb_strrpos($cut, ' ');
    return rtrim($sp !== false && $sp > $max * 0.6 ? mb_substr($cut, 0, $sp) : $cut, " ,.;:-") . '…';
}

/* ------------------------------------------------------------------ Authors -- */

function blog_authors(bool $activeOnly = false): array
{
    if (!blog_tables_ready()) {
        return [];
    }
    return db_all('SELECT * FROM cms_blog_authors' . ($activeOnly ? " WHERE status = 'active'" : '') . ' ORDER BY display_order, name');
}

function blog_author(int $id): ?array
{
    return $id > 0 && blog_tables_ready() ? db_one('SELECT * FROM cms_blog_authors WHERE id = ?', [$id]) : null;
}

/** Number of articles (any state, Recycle Bin included) that use the author. */
function blog_author_usage(int $id): int
{
    $n = 0;
    foreach (db_all('SELECT live_data, draft_data FROM cms_blogs') as $r) {
        foreach (['live_data', 'draft_data'] as $c) {
            if ((int) (content_decode($r[$c])['author_id'] ?? 0) === $id) {
                $n++;
                break;
            }
        }
    }
    return $n;
}

function blog_unique_slug(string $table, string $base, int $exceptId = 0): string
{
    $base = $base !== '' ? $base : 'item';
    $slug = $base;
    for ($i = 2; db_val("SELECT id FROM {$table} WHERE slug = ? AND id <> ?", [$slug, $exceptId]); $i++) {
        $slug = $base . '-' . $i;
    }
    return $slug;
}

/** Create or update an author. Returns [id, errors]. */
function blog_author_save(int $id, array $in): array
{
    $name = clean_text($in['name'] ?? '', 120);
    $errors = [];
    if ($name === '') {
        $errors['name'] = 'Author name is required.';
    }
    $data = [
        'name' => $name,
        'designation' => clean_text($in['designation'] ?? '', 150),
        'bio' => clean_multiline($in['bio'] ?? '', 1500),
        'image' => clean_media_path($in['image'] ?? ''),
        'status' => ($in['status'] ?? 'active') === 'hidden' ? 'hidden' : 'active',
    ];
    if ($errors) {
        return [0, $errors];
    }
    $u = cms_user();
    $slug = blog_unique_slug('cms_blog_authors', slugify($name) ?: 'author', $id);
    if ($id > 0) {
        db_exec('UPDATE cms_blog_authors SET name = ?, slug = ?, designation = ?, bio = ?, image = ?, status = ?, updated_by = ? WHERE id = ?',
            [$data['name'], $slug, $data['designation'], $data['bio'], $data['image'], $data['status'], $u['id'] ?? null, $id]);
        blog_author_refresh_snapshots($id);
        activity_log('edited', 'blog', null, 'Updated blog author “' . $name . '”');
    } else {
        $order = 1 + (int) db_val('SELECT COALESCE(MAX(display_order), 0) FROM cms_blog_authors');
        db_exec('INSERT INTO cms_blog_authors (name, slug, designation, bio, image, status, display_order, created_by, updated_by) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)',
            [$data['name'], $slug, $data['designation'], $data['bio'], $data['image'], $data['status'], $order, $u['id'] ?? null, $u['id'] ?? null]);
        $id = (int) cms_db()->lastInsertId();
        activity_log('created', 'blog', null, 'Added blog author “' . $name . '”');
    }
    return [$id, []];
}

/**
 * Articles keep a copy of the author's name and photo (shown on the website). When an author
 * profile changes, update that copy in the live and draft versions so the website follows.
 */
function blog_author_refresh_snapshots(int $authorId): void
{
    $a = blog_author($authorId);
    if (!$a) {
        return;
    }
    db_tx(function () use ($a, $authorId) {
        foreach (db_all('SELECT id, live_data, draft_data FROM cms_blogs') as $r) {
            $set = [];
            foreach (['live_data', 'draft_data'] as $c) {
                $d = content_decode($r[$c]);
                if ($r[$c] !== null && (int) ($d['author_id'] ?? 0) === $authorId) {
                    $d['author_name'] = $a['name'];
                    $d['author_image'] = $a['image'];
                    $d['author_designation'] = $a['designation'];
                    $d['author_bio'] = (string) $a['bio'];
                    $set[$c] = content_encode($d);
                }
            }
            if ($set) {
                $sql = implode(', ', array_map(static fn($c) => "{$c} = ?", array_keys($set)));
                db_exec("UPDATE cms_blogs SET {$sql} WHERE id = ?", array_merge(array_values($set), [(int) $r['id']]));
            }
        }
    });
}

function blog_author_options(?int $current = null): array
{
    $opts = ['' => '— Select author —'];
    foreach (blog_authors() as $a) {
        if ($a['status'] === 'active' || (int) $a['id'] === (int) $current) {
            $opts[(string) $a['id']] = $a['name'] . ($a['designation'] !== '' ? ' · ' . $a['designation'] : '') . ($a['status'] === 'hidden' ? ' (hidden)' : '');
        }
    }
    return $opts;
}

/** Find an author by name or create one (used by the Zoho migration). */
function blog_author_find_or_create(string $name, string $image = '', string $importKey = ''): int
{
    $name = clean_text($name, 120);
    if ($name === '' || !blog_tables_ready()) {
        return 0;
    }
    $id = (int) db_val('SELECT id FROM cms_blog_authors WHERE name = ? ORDER BY id LIMIT 1', [$name]);
    if ($id) {
        if ($image !== '') {
            db_exec("UPDATE cms_blog_authors SET image = ? WHERE id = ? AND image = ''", [$image, $id]);
        }
        return $id;
    }
    $order = 1 + (int) db_val('SELECT COALESCE(MAX(display_order), 0) FROM cms_blog_authors');
    db_exec('INSERT INTO cms_blog_authors (name, slug, image, display_order, import_key) VALUES (?, ?, ?, ?, ?)',
        [$name, blog_unique_slug('cms_blog_authors', slugify($name) ?: 'author'), $image, $order, $importKey !== '' ? $importKey : null]);
    return (int) cms_db()->lastInsertId();
}

/* --------------------------------------------------------------------- Tags -- */

/** Split a comma separated tag string into clean, unique names (case-insensitive). */
function blog_tag_names(string $tags): array
{
    $out = [];
    foreach (explode(',', $tags) as $t) {
        $t = clean_text($t, 80);
        if ($t !== '' && !isset($out[mb_strtolower($t)])) {
            $out[mb_strtolower($t)] = $t;
        }
    }
    return array_values($out);
}

function blog_tag_slug(string $name): string
{
    return slugify($name, 100) ?: 'tag-' . substr(hash('sha256', mb_strtolower($name)), 0, 10);
}

/** Make sure every tag name exists in the managed list. */
function blog_tags_sync(array $names): void
{
    if (!blog_tables_ready()) {
        return;
    }
    foreach ($names as $n) {
        db_exec('INSERT IGNORE INTO cms_blog_tags (name, slug) VALUES (?, ?)', [$n, blog_tag_slug($n)]);
    }
}

/** All tags with the number of articles (not deleted) that use them. */
function blog_tags_with_counts(): array
{
    if (!blog_tables_ready()) {
        return [];
    }
    $counts = [];
    foreach (db_all("SELECT live_data, draft_data FROM cms_blogs WHERE status <> 'deleted'") as $r) {
        $names = [];
        foreach (['live_data', 'draft_data'] as $c) {
            foreach (blog_tag_names((string) (content_decode($r[$c])['tags'] ?? '')) as $n) {
                $names[blog_tag_slug($n)] = true;
            }
        }
        foreach (array_keys($names) as $s) {
            $counts[$s] = ($counts[$s] ?? 0) + 1;
        }
    }
    $rows = db_all('SELECT id, name, slug FROM cms_blog_tags ORDER BY name');
    foreach ($rows as &$r) {
        $r['count'] = $counts[$r['slug']] ?? 0;
    }
    return $rows;
}

/** Rename ($to = new name) or remove ($to = '') a tag in every article version. Returns articles changed. */
function blog_tag_rewrite(string $from, string $to): int
{
    $fromSlug = blog_tag_slug($from);
    $changed = 0;
    db_tx(function () use ($fromSlug, $to, &$changed) {
        foreach (db_all('SELECT id, live_data, draft_data FROM cms_blogs') as $r) {
            $set = [];
            foreach (['live_data', 'draft_data'] as $c) {
                if ($r[$c] === null) {
                    continue;
                }
                $d = content_decode($r[$c]);
                $names = blog_tag_names((string) ($d['tags'] ?? ''));
                $new = [];
                $hit = false;
                foreach ($names as $n) {
                    if (blog_tag_slug($n) === $fromSlug) {
                        $hit = true;
                        if ($to !== '') {
                            $new[] = $to;
                        }
                    } else {
                        $new[] = $n;
                    }
                }
                if ($hit) {
                    $d['tags'] = implode(', ', blog_tag_names(implode(',', $new)));
                    $set[$c] = content_encode($d);
                }
            }
            if ($set) {
                $sql = implode(', ', array_map(static fn($c) => "{$c} = ?", array_keys($set)));
                db_exec("UPDATE cms_blogs SET {$sql} WHERE id = ?", array_merge(array_values($set), [(int) $r['id']]));
                $changed++;
            }
        }
    });
    return $changed;
}

/* ---------------------------------------------------------------- Categories -- */

/** Categories with article counts: total (any state) and published. */
function blog_categories_with_counts(): array
{
    $rows = content_categories('blog');
    $counts = [];
    foreach (db_all('SELECT category_id, status, COUNT(*) n FROM cms_blogs GROUP BY category_id, status') as $r) {
        $cid = (int) $r['category_id'];
        $counts[$cid]['all'] = ($counts[$cid]['all'] ?? 0) + (int) $r['n'];
        if ($r['status'] === 'published') {
            $counts[$cid]['published'] = ($counts[$cid]['published'] ?? 0) + (int) $r['n'];
        }
    }
    foreach ($rows as &$r) {
        $r['count'] = $counts[(int) $r['id']]['all'] ?? 0;
        $r['published'] = $counts[(int) $r['id']]['published'] ?? 0;
    }
    return $rows;
}

/** Category used by an article in any version (the row column follows only the live version). */
function blog_category_in_use(int $catId): int
{
    $n = 0;
    foreach (db_all('SELECT category_id, live_data, draft_data FROM cms_blogs') as $r) {
        if ((int) $r['category_id'] === $catId || (int) (content_decode($r['live_data'])['category_id'] ?? 0) === $catId || (int) (content_decode($r['draft_data'])['category_id'] ?? 0) === $catId) {
            $n++;
        }
    }
    return $n;
}

/** Move every article (and version) from one category to another (or none) before deleting it. */
function blog_category_reassign(int $from, ?int $to): void
{
    db_tx(function () use ($from, $to) {
        foreach (db_all('SELECT id, category_id, live_data, draft_data FROM cms_blogs') as $r) {
            $params = [];
            $sql = [];
            if ((int) $r['category_id'] === $from) {
                $sql[] = 'category_id = ?';
                $params[] = $to;
            }
            foreach (['live_data', 'draft_data'] as $c) {
                $d = content_decode($r[$c]);
                if ($r[$c] !== null && (int) ($d['category_id'] ?? 0) === $from) {
                    $d['category_id'] = $to;
                    $sql[] = "{$c} = ?";
                    $params[] = content_encode($d);
                }
            }
            if ($sql) {
                $params[] = (int) $r['id'];
                db_exec('UPDATE cms_blogs SET ' . implode(', ', $sql) . ' WHERE id = ?', $params);
            }
        }
    });
}

function blog_category_create(string $name): array
{
    $name = clean_text($name, 120);
    if ($name === '') {
        return [0, 'Enter a category name.'];
    }
    $slug = slugify($name) ?: 'category-' . substr(hash('sha256', $name), 0, 8);
    $existing = db_one('SELECT id, name FROM cms_blog_categories WHERE slug = ? OR name = ?', [$slug, $name]);
    if ($existing) {
        return [(int) $existing['id'], ''];
    }
    $order = 1 + (int) db_val('SELECT COALESCE(MAX(display_order), 0) FROM cms_blog_categories');
    db_exec('INSERT INTO cms_blog_categories (name, slug, display_order) VALUES (?, ?, ?)', [$name, $slug, $order]);
    $id = (int) cms_db()->lastInsertId();
    activity_log('created', 'blog', null, 'Added blog category “' . $name . '”');
    return [$id, ''];
}

/* -------------------------------------------------------------- Editor data -- */

/**
 * Finish the data parsed from the editor form: slug fallback (Tamil titles have no Latin
 * letters to make a slug from), author snapshot from the chosen author, cleaned tags,
 * and keys that the form does not edit (e.g. Zoho migration details).
 */
/** Drop the empty paragraphs browsers leave behind (between blocks and at the start or end). */
function blog_tidy_html(string $html): string
{
    $empty = '<p>(?:\s|&nbsp;|<br\s*/?>)*</p>';
    $html = preg_replace('#<p>\s*</p>#u', '', $html) ?? $html;
    $html = preg_replace('#^(?:\s*' . $empty . ')+|(?:' . $empty . '\s*)+$#u', '', $html) ?? $html;
    return trim($html);
}

function blog_after_parse(array $data, ?array $row): array
{
    if (isset($data['content'])) {
        $data['content'] = blog_tidy_html((string) $data['content']);
    }
    if ($data['slug'] === '' && ($data['title'] ?? '') !== '') {
        $data['slug'] = $row ? (string) (content_working_data($row)['slug'] ?? $row['slug']) : '';
        if ($data['slug'] === '') {
            $data['slug'] = blog_unique_slug('cms_blogs', 'blog-' . date('Ymd-His'));
        }
    }
    $data['tags'] = implode(', ', blog_tag_names((string) ($data['tags'] ?? '')));
    $author = blog_author((int) ($data['author_id'] ?? 0));
    if ($author) {
        $data['author_name'] = $author['name'];
        $data['author_image'] = $author['image'];
        $data['author_designation'] = $author['designation'];
        $data['author_bio'] = (string) $author['bio'];
    } else {
        $data['author_id'] = 0;
        $data['author_designation'] = $data['author_designation'] ?? '';
        $data['author_bio'] = $data['author_bio'] ?? '';
        if ($row) {
            // Older articles (e.g. imported pages) keep the author typed before profiles existed.
            $old = content_working_data($row);
            if (($data['author_name'] ?? '') === '' && ($old['author_name'] ?? '') !== '') {
                $data['author_name'] = $old['author_name'];
                $data['author_image'] = $old['author_image'] ?? '';
            }
        }
    }
    if ($row) {
        $old = content_working_data($row);
        foreach (BLOG_PRESERVED_KEYS as $k) {
            if (array_key_exists($k, $old) && !array_key_exists($k, $data)) {
                $data[$k] = $old[$k];
            }
        }
    }
    return $data;
}

/** Public path of an article: migrated Zoho articles keep their original /blogs/post?slug= URL. */
function blog_public_path(string $slug, ?string $importKey): string
{
    if ($slug === '') {
        return '';
    }
    return str_starts_with((string) $importKey, 'zoho:') ? '/blogs/post?slug=' . rawurlencode($slug) : '/blogs/' . $slug;
}

/**
 * Autosave: store the editor's current values as the draft without creating a revision and
 * without touching the published version. Creates the draft on first autosave of a new post.
 * Returns ['ok' => bool, 'id' => int, 'error' => string].
 */
function blog_autosave(int $id, array $post): array
{
    $row = $id > 0 ? content_get('blog', $id) : null;
    if ($id > 0 && (!$row || $row['status'] === 'deleted')) {
        return ['ok' => false, 'id' => $id, 'error' => 'This article no longer exists or is in the Recycle Bin.'];
    }
    $data = blog_after_parse(content_parse_post('blog', $post), $row);
    if (($data['title'] ?? '') === '') {
        return ['ok' => false, 'id' => $id, 'error' => 'Add a title to start autosaving.'];
    }
    $errors = content_save_errors('blog', $data, $id);
    if (isset($errors['slug'])) {
        // Keep autosaving with a free slug; the editor shows the clash when saving manually.
        $data['slug'] = blog_unique_slug('cms_blogs', $data['slug'], $id);
        $errors = content_save_errors('blog', $data, $id);
    }
    if ($errors) {
        return ['ok' => false, 'id' => $id, 'error' => implode(' ', $errors)];
    }
    $u = cms_user();
    if ($id === 0) {
        $id = content_create('blog', $data, 'Created (autosave)');
        activity_log('created', 'blog', $id, 'Created blog “' . $data['title'] . '” (autosave)');
    } elseif ($row['live_data'] === null) {
        db_exec('UPDATE cms_blogs SET title = ?, slug = ?, category_id = ?, draft_data = ?, updated_by = ? WHERE id = ?',
            [$data['title'], $data['slug'], $data['category_id'] ?? null, content_encode($data), $u['id'] ?? null, $id]);
    } else {
        db_exec('UPDATE cms_blogs SET draft_data = ?, updated_by = ? WHERE id = ?', [content_encode($data), $u['id'] ?? null, $id]);
    }
    blog_tags_sync(blog_tag_names($data['tags']));
    return ['ok' => true, 'id' => $id, 'slug' => $data['slug'], 'error' => ''];
}

/* --------------------------------------------------------------- Dashboard -- */

/** Status counts for the summary cards. 'hidden' is shown as “Unpublished”. */
function blog_counts(): array
{
    $c = content_counts('blog');
    return ['total' => $c['all'], 'published' => $c['published'], 'draft' => $c['draft'], 'hidden' => $c['hidden'], 'deleted' => $c['deleted'], 'changes' => $c['changes']];
}

/**
 * Articles for the dashboard table with server-side filters, sort and pagination.
 * $f: q, author, category, status, from, to, sort, dir, page, per
 * @return array{rows: array, total: int, page: int, pages: int}
 */
function blog_dashboard_rows(array $f): array
{
    $where = ["b.status <> 'deleted'"];
    $params = [];
    if (in_array($f['status'] ?? '', ['draft', 'published', 'hidden'], true)) {
        $where[] = 'b.status = ?';
        $params[] = $f['status'];
    } elseif (($f['status'] ?? '') === 'changes') {
        $where[] = 'b.draft_data IS NOT NULL AND b.live_data IS NOT NULL';
    }
    if (($f['category'] ?? '') !== '') {
        $where[] = 'b.category_id = ?';
        $params[] = (int) $f['category'];
    }
    $rows = db_all('SELECT b.id, b.title, b.slug, b.category_id, b.status, b.import_key, b.publish_date, b.published_at, b.created_at, b.updated_at,
                           b.draft_data, b.live_data, b.draft_data IS NOT NULL AS has_changes, cat.name AS category_name, uu.name AS updated_by_name
                    FROM cms_blogs b LEFT JOIN cms_blog_categories cat ON cat.id = b.category_id LEFT JOIN cms_users uu ON uu.id = b.updated_by
                    WHERE ' . implode(' AND ', $where), $params);
    $q = mb_strtolower(trim((string) ($f['q'] ?? '')));
    $author = (string) ($f['author'] ?? '');
    $from = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($f['from'] ?? '')) ? $f['from'] : '';
    $to = preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($f['to'] ?? '')) ? $f['to'] : '';
    $out = [];
    foreach ($rows as $r) {
        $d = content_working_data($r);
        $r['d'] = $d;
        $r['display_title'] = (string) ($d['title'] ?? $r['title']);
        $r['author_label'] = (string) ($d['author_name'] ?? '');
        $r['author_key'] = (int) ($d['author_id'] ?? 0) > 0 ? 'id:' . (int) $d['author_id'] : 'name:' . mb_strtolower($r['author_label']);
        $r['date'] = (string) ($r['publish_date'] ?? '') !== '' ? (string) $r['publish_date'] : (string) ($d['publish_date'] ?? '');
        if ($q !== '' && !str_contains(mb_strtolower($r['display_title']), $q) && !str_contains($r['slug'], $q)) {
            continue;
        }
        if ($author !== '' && $r['author_key'] !== $author) {
            continue;
        }
        $dateForFilter = $r['date'] !== '' ? $r['date'] : substr((string) $r['updated_at'], 0, 10);
        if (($from !== '' && $dateForFilter < $from) || ($to !== '' && $dateForFilter > $to)) {
            continue;
        }
        $out[] = $r;
    }
    $sort = in_array($f['sort'] ?? '', ['title', 'author', 'category', 'date', 'updated', 'status'], true) ? $f['sort'] : 'updated';
    $dir = ($f['dir'] ?? '') === 'asc' ? 1 : -1;
    usort($out, static function ($a, $b) use ($sort, $dir) {
        $va = match ($sort) {
            'title' => mb_strtolower($a['display_title']), 'author' => mb_strtolower($a['author_label']), 'category' => mb_strtolower((string) $a['category_name']),
            'date' => $a['date'], 'status' => $a['status'], default => (string) $a['updated_at'],
        };
        $vb = match ($sort) {
            'title' => mb_strtolower($b['display_title']), 'author' => mb_strtolower($b['author_label']), 'category' => mb_strtolower((string) $b['category_name']),
            'date' => $b['date'], 'status' => $b['status'], default => (string) $b['updated_at'],
        };
        return ($va <=> $vb) * $dir ?: ($b['id'] <=> $a['id']);
    });
    $per = max(5, min(100, (int) ($f['per'] ?? 20)));
    $total = count($out);
    $pages = max(1, (int) ceil($total / $per));
    $page = max(1, min($pages, (int) ($f['page'] ?? 1)));
    return ['rows' => array_slice($out, ($page - 1) * $per, $per), 'total' => $total, 'page' => $page, 'pages' => $pages, 'per' => $per];
}

/** Authors that appear on articles (profiles plus names typed on older articles), for the filter. */
function blog_author_filter_options(): array
{
    $opts = [];
    foreach (blog_authors() as $a) {
        $opts['id:' . $a['id']] = $a['name'];
    }
    foreach (db_all("SELECT draft_data, live_data, title, slug, category_id FROM cms_blogs WHERE status <> 'deleted'") as $r) {
        $d = content_working_data($r);
        if ((int) ($d['author_id'] ?? 0) === 0 && trim((string) ($d['author_name'] ?? '')) !== '') {
            $opts['name:' . mb_strtolower(trim($d['author_name']))] = trim($d['author_name']);
        }
    }
    asort($opts, SORT_NATURAL | SORT_FLAG_CASE);
    return $opts;
}

/** Comment counts per article slug: [slug => [total, pending]]. */
function blog_comment_counts(): array
{
    $out = [];
    if (cms_table_exists('blog_comments')) {
        foreach (db_all("SELECT article_slug, COUNT(*) n, SUM(status = 'pending') p FROM blog_comments WHERE parent_id IS NULL GROUP BY article_slug") as $c) {
            $out[$c['article_slug']] = [(int) $c['n'], (int) $c['p']];
        }
    }
    return $out;
}

/** Featured image thumbnail for the dashboard table. */
function blog_thumb(string $path): string
{
    if ($path === '' || !is_image_path($path)) {
        return '<span class="blog-thumb blog-thumb-empty">' . icon('image') . '</span>';
    }
    return '<img class="blog-thumb" src="' . e(media_src($path)) . '" alt="" loading="lazy" width="72" height="48">';
}

/**
 * The blog editor: a dependency-free contenteditable editor (assets/js/blog-editor.js, loaded
 * only on the pages that use it). Whatever the browser produces is sanitised again on the server.
 * $html must already be sanitised (it comes from clean_rich_html on save).
 *
 * Also used for the Review content of website testimonials (reviews/edit.php). $opt:
 *   highlight      bool    add the Text highlight colour menu after Text colour (default false)
 *   upload_folder  string  Media Library folder for images uploaded from the toolbar (default Blogs)
 *   label          string  accessible name of the writing area (default Article content)
 *   error          string  message under the editor when $invalid (default: the blog message)
 *   help           string  help line under the editor (default: the blog paste tip)
 *   class          string  extra class on the editor wrapper
 *   readonly       bool    show the content without letting it be edited
 * With no $opt the output is exactly the Blog Content editor.
 */
function blog_rich_editor(string $name, string $html, bool $invalid = false, array $opt = []): string
{
    $b = static fn(string $cmd, string $label, string $inner, string $extra = '') => '<button type="button" data-bcmd="' . e($cmd) . '" title="' . e($label) . '" aria-label="' . e($label) . '"' . $extra . '>' . $inner . '</button>';
    $sep = '<span class="sep" aria-hidden="true"></span>';
    $swatches = '';
    foreach (['#be0509' => 'FineDots red', '#111111' => 'Black', '#7a7b84' => 'FineDots grey', '#157f3d' => 'Green', '#1d5fad' => 'Blue', '#a15c00' => 'Amber'] as $hex => $label) {
        $swatches .= '<button type="button" class="swatch" style="background:' . $hex . '" data-color="' . $hex . '" title="' . e($label) . '" aria-label="' . e($label) . '"></button>';
    }
    $hilite = '';
    if (!empty($opt['highlight'])) {
        $marks = '';
        foreach (['#fff3a3' => 'Yellow highlight', '#c8f2d0' => 'Green highlight', '#cfe4ff' => 'Blue highlight', '#ffd6e0' => 'Pink highlight', '#ffe0b8' => 'Orange highlight', '#e6e6ea' => 'Grey highlight'] as $hex => $label) {
            $marks .= '<button type="button" class="swatch" style="background:' . $hex . '" data-hilite="' . $hex . '" title="' . e($label) . '" aria-label="' . e($label) . '"></button>';
        }
        $hilite = '<span class="bte-pop"><button type="button" data-bcmd="color-menu" title="Text highlight colour" aria-label="Text highlight colour" aria-haspopup="true"><span class="bte-hilite">ab</span></button><span class="bte-pop-menu" hidden>' . $marks
            . '<label class="swatch swatch-custom" title="Custom highlight">+<input type="color" value="#fff3a3" data-hilite-custom aria-label="Custom highlight colour"></label><button type="button" class="bte-pop-reset" data-hilite="">No highlight</button></span></span>';
    }
    $tb = '<div class="rte-toolbar bte-toolbar" role="toolbar" aria-label="Formatting">'
        . '<select data-bcmd="block" aria-label="Text style"><option value="p">Paragraph</option><option value="h2">Heading 2</option><option value="h3">Heading 3</option><option value="h4">Heading 4</option></select>' . $sep
        . $b('bold', 'Bold (Ctrl+B)', '<b>B</b>') . $b('italic', 'Italic (Ctrl+I)', '<i>I</i>') . $b('underline', 'Underline (Ctrl+U)', '<u>U</u>') . $b('strike', 'Strikethrough', '<s>S</s>')
        . '<span class="bte-pop"><button type="button" data-bcmd="color-menu" title="Text colour" aria-label="Text colour" aria-haspopup="true"><span class="bte-color">A</span></button><span class="bte-pop-menu" hidden>' . $swatches
        . '<label class="swatch swatch-custom" title="Custom colour">+<input type="color" value="#be0509" data-color-custom aria-label="Custom colour"></label><button type="button" class="bte-pop-reset" data-color="">Default colour</button></span></span>' . $hilite . $sep
        . $b('justifyLeft', 'Align left', icon('align-left')) . $b('justifyCenter', 'Align centre', icon('align-center')) . $b('justifyRight', 'Align right', icon('align-right')) . $b('justifyFull', 'Justify', '<span class="bte-txt">≡</span>') . $sep
        . $b('insertUnorderedList', 'Bullet list', icon('list')) . $b('insertOrderedList', 'Numbered list', icon('list-ordered')) . $b('outdent', 'Decrease indent', '<span class="bte-txt">⇤</span>') . $b('indent', 'Increase indent', '<span class="bte-txt">⇥</span>') . $sep
        . $b('quote', 'Block quote', icon('quote')) . $b('hr', 'Horizontal divider', '<span class="bte-txt">—</span>') . $sep
        . $b('link', 'Insert or edit link (Ctrl+K)', icon('link')) . $b('unlink', 'Remove link', '<span class="bte-txt bte-unlink">⛓</span>') . $sep
        . $b('image', 'Insert image from Media Library', icon('image')) . (can('media', 'create') ? '<label class="bte-upload" title="Upload image" aria-label="Upload image">' . icon('upload') . '<input type="file" class="sr-only" accept="image/jpeg,image/png,image/webp,image/gif" multiple data-bte-upload></label>' : '')
        . $b('table', 'Insert table', icon('table')) . $b('video', 'Embed YouTube video', icon('video')) . $b('cta', 'Add call-to-action button', icon('zap')) . $sep
        . $b('undo', 'Undo (Ctrl+Z)', '<span class="bte-txt">↶</span>') . $b('redo', 'Redo (Ctrl+Y)', '<span class="bte-txt">↷</span>') . $b('clear', 'Clear formatting', '<span class="bte-txt">T<sub>x</sub></span>')
        . '<span class="grow"></span>' . $b('fullscreen', 'Full-screen writing', icon('monitor'), ' aria-pressed="false"')
        . '</div>';
    $ctx = '<div class="bte-context" data-img-tools hidden role="toolbar" aria-label="Image options">'
        . '<span class="bte-ctx-label">Image</span>'
        . $b('img-left', 'Float left', icon('align-left')) . $b('img-center', 'Centre', icon('align-center')) . $b('img-right', 'Float right', icon('align-right')) . $b('img-full', 'Full width', '<span class="bte-txt">⬌</span>')
        . '<span class="sep"></span><select data-bcmd="img-width" aria-label="Image width"><option value="">Width: auto</option><option value="25">25%</option><option value="33">33%</option><option value="50">50%</option><option value="75">75%</option><option value="100">100%</option></select>'
        . '<span class="sep"></span>' . $b('img-alt', 'Alternative text', '<span class="bte-txt">Alt</span>') . $b('img-caption', 'Add or remove caption', '<span class="bte-txt">Caption</span>') . $b('img-remove', 'Remove image', icon('trash'))
        . '</div>'
        . '<div class="bte-context" data-table-tools hidden role="toolbar" aria-label="Table options"><span class="bte-ctx-label">Table</span>'
        . $b('row-add', 'Add row below', '<span class="bte-txt">+ Row</span>') . $b('col-add', 'Add column right', '<span class="bte-txt">+ Column</span>')
        . $b('row-del', 'Delete row', '<span class="bte-txt">− Row</span>') . $b('col-del', 'Delete column', '<span class="bte-txt">− Column</span>') . $b('table-del', 'Delete table', icon('trash')) . '</div>';
    $status = '<div class="bte-status"><span data-bte-words>0 words</span><span data-bte-read>0 min read</span><span class="grow"></span><span data-bte-dirty class="bte-dirty" hidden>Unsaved changes</span></div>';
    $folder = (string) ($opt['upload_folder'] ?? '');
    $ro = !empty($opt['readonly']);
    return '<div class="rte bte' . ($invalid ? ' is-invalid' : '') . (!empty($opt['class']) ? ' ' . e((string) $opt['class']) : '') . '" data-bte'
        . ($folder !== '' ? ' data-upload-folder="' . e($folder) . '"' : '') . ($ro ? ' data-readonly' : '') . '>' . $tb . $ctx
        . '<div class="rte-body bte-body editorial-preview" contenteditable="' . ($ro ? 'false' : 'true') . '" spellcheck="true" dir="auto" data-rte-name="' . e($name) . '" aria-label="' . e((string) ($opt['label'] ?? 'Article content')) . '" aria-multiline="true" role="textbox">' . wms_html_for_editor($html) . '</div>' . $status . '</div>'
        . '<textarea name="' . e($name) . '" hidden data-rte-store>' . e($html) . '</textarea>'
        . ($invalid ? '<small class="field-error">' . e(form_errors()[$name] ?? (string) ($opt['error'] ?? 'Article content is required before publishing.')) . '</small>' : '')
        . '<small class="help">' . e((string) ($opt['help'] ?? 'Tip: paste directly from ChatGPT, Word or Google Docs. Headings, lists, tables and links are kept; fonts, colours from other apps and unsafe code are removed, and everything is checked again on the server.')) . '</small>';
}

/**
 * The dialogs the rich-text editor's toolbar opens: hyperlink, call-to-action button, table and
 * video. Output once on every page that shows blog_rich_editor().
 */
function blog_rich_editor_modals(): string
{
    ob_start();
    ?>
<div class="modal" id="modal-link" role="dialog" aria-modal="true" aria-labelledby="link-title" hidden><div class="modal-box modal-sm">
  <div class="modal-head"><h2 id="link-title">Hyperlink</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid">
    <?= field('Link address', 'link_url', '', ['wide' => true, 'placeholder' => 'https://… or /products/indoor-video-walls', 'attrs' => ' data-link-url']) ?>
    <?= field('Text to show', 'link_text', '', ['wide' => true, 'attrs' => ' data-link-text']) ?>
    <label class="check-row field-wide"><input type="checkbox" class="check" data-link-blank> Open in a new tab</label>
  </div>
  <div class="modal-actions"><?= btn('Remove link', ['variant' => 'danger-ghost', 'attrs' => 'data-link-remove']) ?><span class="grow"></span><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Apply', ['variant' => 'primary', 'attrs' => 'data-link-apply']) ?></div>
</div></div>

<div class="modal" id="modal-cta" role="dialog" aria-modal="true" aria-labelledby="cta-title" hidden><div class="modal-box modal-sm">
  <div class="modal-head"><h2 id="cta-title">Call-to-action button</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid">
    <?= field('Button text', 'cta_label', 'Get a Free Quote', ['wide' => true, 'max' => 60, 'attrs' => ' data-cta-label dir="auto"']) ?>
    <?= field('Button link', 'cta_href', '/contact', ['wide' => true, 'attrs' => ' data-cta-href', 'placeholder' => '/contact or https://…']) ?>
  </div>
  <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Insert button', ['variant' => 'primary', 'attrs' => 'data-cta-insert']) ?></div>
</div></div>

<div class="modal" id="modal-table" role="dialog" aria-modal="true" aria-labelledby="table-title" hidden><div class="modal-box modal-sm">
  <div class="modal-head"><h2 id="table-title">Insert table</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid">
    <?= field('Rows', 'table_rows', '3', ['type' => 'number', 'attrs' => ' min="1" max="30" data-table-rows']) ?>
    <?= field('Columns', 'table_cols', '3', ['type' => 'number', 'attrs' => ' min="1" max="8" data-table-cols']) ?>
    <label class="check-row field-wide"><input type="checkbox" class="check" checked data-table-head> First row is a heading</label>
  </div>
  <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Insert table', ['variant' => 'primary', 'attrs' => 'data-table-insert']) ?></div>
</div></div>

<div class="modal" id="modal-video" role="dialog" aria-modal="true" aria-labelledby="video-title" hidden><div class="modal-box modal-sm">
  <div class="modal-head"><h2 id="video-title">Embed YouTube video</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
  <div class="form-grid"><?= field('YouTube link', 'video_url', '', ['wide' => true, 'placeholder' => 'https://www.youtube.com/watch?v=…', 'attrs' => ' data-video-url', 'help' => 'Only YouTube (and Vimeo) videos can be embedded. They load in privacy-enhanced mode.']) ?></div>
  <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Embed video', ['variant' => 'primary', 'attrs' => 'data-video-insert']) ?></div>
</div></div>
<?php
    return (string) ob_get_clean();
}

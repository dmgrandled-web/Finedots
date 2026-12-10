<?php
/** Reusable UI components for the management portal. All output is escaped. */

const CMS_STATUSES = [
    'published' => 'Published',
    'draft' => 'Draft',
    'hidden' => 'Hidden',
    'deleted' => 'Deleted',
    'pending' => 'Pending',
    'approved' => 'Approved',
    'rejected' => 'Hidden',
    'archived' => 'Archived',
    'active' => 'Active',
    'disabled' => 'Disabled',
    'invited' => 'Invited',
];

function status_badge(string $status, bool $hasChanges = false): string
{
    $label = CMS_STATUSES[$status] ?? ucfirst($status);
    $out = '<span class="badge badge-' . e($status) . '"><span class="dot"></span>' . e($label) . '</span>';
    if ($hasChanges) {
        $out .= ' <span class="badge badge-draft" title="Saved edits that are not live yet"><span class="dot"></span>Unpublished changes</span>';
    }
    return $out;
}

function source_badge(string $source): string
{
    return $source === 'zoho'
        ? '<span class="chip chip-ext">Zoho Sites</span>'
        : '<span class="chip">FineDots CMS</span>';
}

function note_box(string $text, string $strong = ''): string
{
    return '<div class="note-box" role="note">' . icon('info') . '<span>' . ($strong !== '' ? '<strong>' . e($strong) . '</strong> ' : '') . e($text) . '</span></div>';
}

function flash_messages(): string
{
    $out = '';
    foreach (take_flashes() as [$type, $msg]) {
        $cls = $type === 'error' ? 'alert-error' : ($type === 'info' ? 'alert-info' : 'alert-ok');
        $ico = $type === 'error' ? 'alert' : ($type === 'info' ? 'info' : 'check');
        $out .= '<div class="alert ' . $cls . ' flash" role="' . ($type === 'error' ? 'alert' : 'status') . '">' . icon($ico) . '<span>' . nl2br(e($msg)) . '</span></div>';
    }
    return $out;
}

function page_head(string $title, string $subtitle = '', string $actions = ''): string
{
    $out = '<div class="page-head"><div><h1>' . e($title) . '</h1>';
    if ($subtitle !== '') {
        $out .= '<p>' . e($subtitle) . '</p>';
    }
    $out .= '</div>';
    if ($actions !== '') {
        $out .= '<div class="page-actions">' . $actions . '</div>';
    }
    return $out . '</div>' . flash_messages();
}

/** Button/link. $opts: variant, icon, href, attrs, size, type, class, title, external */
function btn(string $label, array $opts = []): string
{
    $variant = $opts['variant'] ?? 'secondary';
    $cls = 'btn btn-' . $variant . (isset($opts['size']) ? ' btn-' . $opts['size'] : '') . (isset($opts['class']) ? ' ' . $opts['class'] : '');
    $inner = (isset($opts['icon']) ? icon($opts['icon']) : '') . ($label !== '' ? '<span>' . e($label) . '</span>' : '');
    $attrs = $opts['attrs'] ?? '';
    if ($label === '' && isset($opts['title'])) {
        $attrs .= ' aria-label="' . e($opts['title']) . '" title="' . e($opts['title']) . '"';
        $cls .= ' btn-icon';
    }
    if (isset($opts['href'])) {
        $target = !empty($opts['external']) ? ' target="_blank" rel="noopener"' : '';
        return '<a class="' . $cls . '" href="' . e($opts['href']) . '"' . $target . ' ' . $attrs . '>' . $inner . '</a>';
    }
    return '<button type="' . ($opts['type'] ?? 'button') . '" class="' . $cls . '" ' . $attrs . '>' . $inner . '</button>';
}

/** Attributes for a button that POSTs an action through the shared action form. */
function post_attr(array $fields, string $confirm = '', string $title = '', string $body = '', string $ok = ''): string
{
    $a = 'data-post="' . e(json_encode($fields)) . '"';
    if ($confirm !== '') {
        $a .= ' data-confirm="' . e($confirm) . '"';
        if ($title !== '') {
            $a .= ' data-confirm-title="' . e($title) . '"';
        }
        if ($body !== '') {
            $a .= ' data-confirm-body="' . e($body) . '"';
        }
        if ($ok !== '') {
            $a .= ' data-confirm-ok="' . e($ok) . '"';
        }
    }
    return $a;
}

/** Absolute (http) URLs stay as they are; site paths become absolute URLs on the public website. */
function media_src(string $path): string
{
    return preg_match('#^https?://#i', $path) ? $path : site_url(ltrim($path, '/'));
}

function is_image_path(string $path): bool
{
    return (bool) preg_match('/\.(webp|jpe?g|png|gif|avif)$/i', $path);
}

function thumb(string $path, string $alt = ''): string
{
    if ($path === '' || !is_image_path($path)) {
        return '<span class="thumb thumb-empty">' . icon($path === '' ? 'image' : 'file-text') . '</span>';
    }
    return '<img class="thumb" src="' . e(media_src($path)) . '" alt="' . e($alt) . '" loading="lazy" width="48" height="36">';
}

function fmt_date(?string $dt): string
{
    if ($dt === null || $dt === '') {
        return '—';
    }
    $ts = strtotime($dt);
    return $ts ? date(str_contains($dt, ':') ? 'd M Y, H:i' : 'd M Y', $ts) : e($dt);
}

function table_toolbar(string $tableId, array $filters = [], string $placeholder = 'Search…'): string
{
    $out = '<div class="toolbar"><label class="search-field">' . icon('search') . '<input type="search" placeholder="' . e($placeholder) . '" data-filter-table="' . e($tableId) . '" aria-label="Search table"></label>';
    foreach ($filters as $col => [$label, $options]) {
        $out .= '<select class="select select-sm" data-filter-col="' . e($col) . '" data-filter-target="' . e($tableId) . '" aria-label="' . e($label) . '"><option value="">' . e($label) . '</option>';
        foreach ($options as $o) {
            $out .= '<option value="' . e(mb_strtolower($o)) . '">' . e($o) . '</option>';
        }
        $out .= '</select>';
    }
    return $out . '</div>';
}

/** Bulk bar: $actions = [label => do] for the given content type. */
function bulk_bar(string $tableId, string $type, array $actions): string
{
    if (!$actions) {
        return '';
    }
    $out = '<div class="bulk-bar" data-bulk-for="' . e($tableId) . '" hidden><span><strong data-bulk-count>0</strong> selected</span>';
    foreach ($actions as $label => $do) {
        $danger = in_array($do, ['delete', 'purge'], true);
        $confirm = $do === 'purge' ? 'permanent' : ($do === 'delete' ? 'delete' : '');
        $out .= btn($label, ['size' => 'sm', 'variant' => $danger ? 'danger-ghost' : 'secondary', 'attrs' => 'data-bulk="' . e($do) . '" data-bulk-type="' . e($type) . '"' . ($confirm ? ' data-confirm="' . $confirm . '" data-confirm-title="' . e($label) . ' for the selected items?"' : '')]);
    }
    return $out . '</div>';
}

/** Slice $rows for the current ?page= and return [rows, pagerHtml]. */
function paginate(array $rows, int $perPage = 25): array
{
    $total = count($rows);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = max(1, min($pages, (int) q('page', '1')));
    $slice = array_slice($rows, ($page - 1) * $perPage, $perPage);
    $link = static function (int $p): string {
        $qs = $_GET;
        $qs['page'] = $p;
        return '?' . http_build_query($qs);
    };
    $html = '<div class="pager"><span>Showing ' . ($total ? (($page - 1) * $perPage + 1) . '–' . (($page - 1) * $perPage + count($slice)) : 0) . ' of ' . $total . '</span><div class="pager-btns">';
    $html .= $page > 1 ? btn('', ['size' => 'sm', 'icon' => 'chevron-left', 'title' => 'Previous page', 'href' => $link($page - 1)]) : btn('', ['size' => 'sm', 'icon' => 'chevron-left', 'title' => 'Previous page', 'attrs' => 'disabled']);
    $html .= '<span class="pager-num is-current">' . $page . '</span><span class="muted small">of ' . $pages . '</span>';
    $html .= $page < $pages ? btn('', ['size' => 'sm', 'icon' => 'chevron-right', 'title' => 'Next page', 'href' => $link($page + 1)]) : btn('', ['size' => 'sm', 'icon' => 'chevron-right', 'title' => 'Next page', 'attrs' => 'disabled']);
    return [$slice, $html . '</div></div>'];
}

function row_menu(array $items): string
{
    $out = '<div class="dropdown"><button type="button" class="btn btn-ghost btn-sm btn-icon" data-dropdown aria-haspopup="true" aria-expanded="false" aria-label="More actions">' . icon('more') . '</button><div class="dropdown-menu" role="menu">';
    foreach ($items as $item) {
        if ($item === '-') {
            $out .= '<hr>';
            continue;
        }
        [$label, $ico, $attr] = $item + [2 => ''];
        $danger = str_contains($attr, 'data-confirm="delete"') || str_contains($attr, 'data-confirm="permanent"') ? ' is-danger' : '';
        if (str_starts_with($attr, 'href=')) {
            $out .= '<a role="menuitem" class="dropdown-item' . $danger . '" ' . $attr . '>' . icon($ico) . e($label) . '</a>';
        } else {
            $out .= '<button type="button" role="menuitem" class="dropdown-item' . $danger . '" ' . $attr . '>' . icon($ico) . e($label) . '</button>';
        }
    }
    return $out . '</div></div>';
}

/** Row actions for a content item, filtered by the user's permissions. */
function content_row_menu(string $type, array $row): string
{
    $t = content_type($type);
    $m = $t['module'];
    $id = (int) $row['id'];
    $items = [];
    $edit = url($m . '/edit', ['id' => $id]);
    $items[] = [can($m, 'edit') ? 'Edit' : 'View', can($m, 'edit') ? 'edit' : 'eye', 'href="' . e($edit) . '"'];
    $public = content_public_url($type, (string) $row['slug'], $row['import_key'] ?? null);
    if ($public !== '' && $row['status'] === 'published') {
        $items[] = ['View on website', 'external', 'href="' . e(CMS_LIVE_SITE . $public) . '" target="_blank" rel="noopener"'];
    }
    if (can($m, 'create')) {
        $items[] = ['Duplicate', 'copy', post_attr(['do' => 'duplicate', 'type' => $type, 'id' => $id])];
    }
    if (can($m, 'publish')) {
        if ($row['status'] !== 'published' || !empty($row['has_changes'])) {
            $items[] = [!empty($row['has_changes']) && $row['status'] === 'published' ? 'Publish changes' : 'Publish', 'send', post_attr(['do' => 'publish_one', 'type' => $type, 'id' => $id])];
        }
        if ($row['status'] === 'published') {
            $items[] = ['Hide from website', 'eye-off', post_attr(['do' => 'hide', 'type' => $type, 'id' => $id])];
        }
    }
    if (can($m, 'delete')) {
        $items[] = '-';
        $items[] = ['Move to Recycle Bin', 'trash', post_attr(['do' => 'delete', 'type' => $type, 'id' => $id], 'delete', 'Move “' . $row['title'] . '” to the Recycle Bin?')];
    }
    return row_menu($items);
}

/* ---------------------------------------------------------------- Forms -- */

function form_errors(): array
{
    static $errors = null;
    if ($errors === null) {
        $errors = $_SESSION['cms_form_errors'] ?? [];
        unset($_SESSION['cms_form_errors']);
    }
    return $errors;
}

function field(string $label, string $name, string $value = '', array $o = []): string
{
    $id = 'f-' . preg_replace('/[^a-z0-9]+/i', '-', $name);
    $req = !empty($o['required']) ? ' <span class="req" aria-hidden="true">*</span>' : '';
    $help = isset($o['help']) ? '<small class="help">' . e($o['help']) . '</small>' : '';
    $err = form_errors()[$o['error_key'] ?? $name] ?? '';
    $type = $o['type'] ?? 'text';
    $attrs = ($o['attrs'] ?? '') . (!empty($o['required']) ? ' required' : '') . (isset($o['placeholder']) ? ' placeholder="' . e($o['placeholder']) . '"' : '') . (isset($o['max']) ? ' maxlength="' . (int) $o['max'] . '"' : '');
    $invalid = $err !== '' ? ' is-invalid' : '';
    $wide = !empty($o['wide']) ? ' field-wide' : '';
    if ($type === 'textarea') {
        $input = '<textarea class="input' . $invalid . '" id="' . $id . '" name="' . e($name) . '" rows="' . ($o['rows'] ?? 3) . '"' . $attrs . '>' . e($value) . '</textarea>';
    } elseif ($type === 'select') {
        $input = '<select class="select' . $invalid . '" id="' . $id . '" name="' . e($name) . '"' . $attrs . '>';
        foreach ($o['options'] ?? [] as $optValue => $optLabel) {
            if (is_int($optValue) && empty($o['keyed'])) {
                $optValue = $optLabel;
            }
            $input .= '<option value="' . e((string) $optValue) . '"' . ((string) $optValue === $value ? ' selected' : '') . '>' . e((string) $optLabel) . '</option>';
        }
        $input .= '</select>';
    } else {
        $input = '<input class="input' . $invalid . '" type="' . e($type) . '" id="' . $id . '" name="' . e($name) . '" value="' . e($value) . '"' . $attrs . '>';
    }
    if (isset($o['prefix'])) {
        $input = '<div class="input-group"><span class="input-prefix">' . e($o['prefix']) . '</span>' . $input . '</div>';
    }
    if (isset($o['counter'])) {
        $help .= '<small class="counter" data-counter-for="' . $id . '" data-max="' . (int) $o['counter'] . '"></small>';
    }
    if ($err !== '') {
        $help = '<small class="field-error">' . e($err) . '</small>' . $help;
    }
    return '<div class="field' . $wide . '"><label for="' . $id . '">' . e($label) . $req . '</label>' . $input . $help . '</div>';
}

function media_field(string $label, string $name, string $path = '', string $help = 'Choose from the Media Library or upload a new file.', string $accept = 'image/*', string $category = 'General'): string
{
    $preview = $path !== '' && is_image_path($path) ? '<img src="' . e(media_src($path)) . '" alt="" loading="lazy">' : ($path !== '' ? icon('file-text') : icon('image'));
    $err = form_errors()[$name] ?? '';
    return '<div class="field field-wide" data-media-field><label>' . e($label) . '</label><div class="media-field">'
        . '<input type="hidden" name="' . e($name) . '" value="' . e($path) . '" data-media-input>'
        . '<div class="media-field-preview" data-media-preview>' . $preview . '</div><div class="media-field-body"><code data-media-path>' . e($path !== '' ? (preg_match('#^https?://#', $path) ? $path : '/' . ltrim($path, '/')) : 'No file selected') . '</code><div class="media-field-actions">'
        . btn('Choose from library', ['size' => 'sm', 'icon' => 'image', 'attrs' => 'data-media-pick'])
        . (can('media', 'create') ? '<label class="btn btn-secondary btn-sm">' . icon('upload') . '<span>Upload</span><input type="file" class="sr-only" accept="' . e($accept) . '" data-media-upload data-category="' . e($category) . '"></label>' : '')
        . btn('', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'x', 'title' => 'Remove', 'attrs' => 'data-media-clear'])
        . '</div>' . ($err !== '' ? '<small class="field-error">' . e($err) . '</small>' : '') . '<small class="help">' . e($help) . '</small></div></div></div>';
}

/**
 * Repeatable rows. Inputs are named key[col][] so the server can rebuild the rows.
 * $columns: [[col, label, placeholder], ...]; $rows: list of [col => value] or strings for one column.
 */
function repeater(string $key, string $label, array $columns, array $rows, string $addLabel = 'Add field'): string
{
    $id = 'rep-' . $key;
    $rowHtml = static function ($values) use ($columns, $key): string {
        $h = '<div class="rep-row" draggable="true"><span class="rep-grip" title="Drag to reorder">' . icon('grip') . '</span>';
        foreach ($columns as [$col, $colLabel, $ph]) {
            $v = is_array($values) ? ($values[$col] ?? '') : (string) $values;
            $h .= '<input class="input" name="' . e($key) . '[' . e($col) . '][]" value="' . e((string) $v) . '" placeholder="' . e($ph) . '" aria-label="' . e($colLabel) . '">';
        }
        return $h . '<button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-remove aria-label="Remove row" title="Remove row">' . icon('x') . '</button></div>';
    };
    if (!$rows) {
        $rows = [count($columns) === 1 ? '' : []];
    }
    $out = '<div class="field field-wide"><label>' . e($label) . '</label><div class="repeater" id="' . e($id) . '" style="--rep-cols:' . count($columns) . '">';
    $out .= '<div class="rep-head"><span></span>';
    foreach ($columns as [, $colLabel]) {
        $out .= '<span>' . e($colLabel) . '</span>';
    }
    $out .= '<span></span></div><div class="rep-rows">';
    foreach ($rows as $r) {
        $out .= $rowHtml($r);
    }
    $out .= '</div><template>' . $rowHtml(count($columns) === 1 ? '' : []) . '</template>';
    $out .= btn($addLabel, ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'plus', 'attrs' => 'data-rep-add="' . e($id) . '"']);
    return $out . '</div></div>';
}

function gallery_field(string $label, string $key, array $paths): string
{
    $out = '<div class="field field-wide"><label>' . e($label) . '</label><div class="gallery-field" data-gallery="' . e($key) . '">';
    foreach ($paths as $p) {
        $out .= '<figure draggable="true"><img src="' . e(media_src($p)) . '" alt="" loading="lazy"><input type="hidden" name="' . e($key) . '[]" value="' . e($p) . '"><button type="button" class="gallery-remove" data-rep-remove aria-label="Remove image">' . icon('x') . '</button></figure>';
    }
    $out .= '<button type="button" class="gallery-add" data-gallery-add="' . e($key) . '">' . icon('plus') . '<span>Add images</span></button></div><small class="help">Drag images to change their order.</small></div>';
    return $out;
}

function section_card(string $title, string $body, string $desc = '', string $id = ''): string
{
    return '<section class="card form-section"' . ($id !== '' ? ' id="' . e($id) . '"' : '') . '><header class="card-h"><div><h2>' . e($title) . '</h2>' . ($desc !== '' ? '<p>' . e($desc) . '</p>' : '') . '</div></header><div class="card-b form-grid">' . $body . '</div></section>';
}

function seo_section(array $d, string $prefix): string
{
    $title = (string) ($d['seo_title'] ?? '');
    $desc = (string) ($d['meta_description'] ?? '');
    $slug = (string) ($d['slug'] ?? '');
    $body = field('SEO title', 'seo_title', $title, ['counter' => 60, 'wide' => true, 'max' => 70, 'placeholder' => 'Defaults to the page title'])
        . field('Meta description', 'meta_description', $desc, ['type' => 'textarea', 'rows' => 2, 'counter' => 160, 'wide' => true])
        . field('URL slug', 'slug', $slug, ['prefix' => $prefix, 'help' => 'Lowercase letters, numbers and hyphens. Changing a published slug adds a 301 redirect from the old URL.', 'attrs' => ' data-slug pattern="[a-z0-9-]+"'])
        . field('Canonical URL', 'canonical', (string) ($d['canonical'] ?? ''), ['placeholder' => 'Leave blank to use the page URL'])
        . field('Open Graph title', 'og_title', (string) ($d['og_title'] ?? ''), ['placeholder' => 'Defaults to the SEO title'])
        . field('Open Graph description', 'og_description', (string) ($d['og_description'] ?? ''), ['placeholder' => 'Defaults to the meta description'])
        . media_field('Social sharing image', 'og_image', (string) ($d['og_image'] ?? ''), 'Recommended 1200 × 630 px.')
        . '<div class="serp field-wide" aria-label="Search result preview"><span class="serp-url">finedots.in' . e($prefix) . e($slug) . '</span><span class="serp-title">' . e($title !== '' ? $title : (string) ($d['title'] ?? '')) . '</span><span class="serp-desc">' . e($desc) . '</span></div>';
    return section_card('SEO & sharing', $body, 'Controls how this page appears in search engines and social shares.', 'sec-seo');
}

/** Publish panel, version history, where it appears, and danger zone. */
function editor_sidebar(string $type, ?array $row): string
{
    $t = content_type($type);
    $m = $t['module'];
    $isNew = $row === null;
    $status = $row['status'] ?? 'draft';
    $hasChanges = !$isNew && $row['draft_data'] !== null && $row['live_data'] !== null;
    $public = $isNew ? '' : content_public_url($type, (string) $row['slug'], $row['import_key'] ?? null);
    $out = '<aside class="editor-aside"><div class="card"><div class="card-h"><h2>Publish</h2></div><div class="card-b stack">';
    $out .= '<div class="kv"><span>Status</span><span>' . status_badge($status) . '</span></div>';
    if ($hasChanges) {
        $out .= '<div class="kv"><span>Pending</span>' . status_badge('draft') . '</div><p class="muted small">You have saved changes that are not on the website yet.</p>';
    }
    if (!$isNew) {
        $out .= '<div class="kv"><span>Version</span><strong>v' . (int) $row['version'] . '</strong></div>';
        $out .= '<div class="kv"><span>Last updated</span><strong>' . e(fmt_date($row['updated_at'])) . '</strong></div>';
        $out .= '<div class="kv"><span>Updated by</span><strong>' . e($row['updated_by_name'] ?? '—') . '</strong></div>';
        if ($row['published_at']) {
            $out .= '<div class="kv"><span>Last published</span><strong>' . e(fmt_date($row['published_at'])) . '</strong></div>';
        }
    }
    if ($status === 'published') {
        $out .= '<p class="muted small">Saving creates a draft. The website keeps the current version until you click <strong>Publish changes</strong>.</p>';
    }
    $canEdit = can($m, $isNew ? 'create' : 'edit');
    $out .= '<div class="stack-btns">';
    if ($canEdit) {
        $out .= btn('Save draft', ['icon' => 'save', 'type' => 'submit', 'attrs' => 'name="do" value="save"']);
    }
    if (!$isNew && $status !== 'deleted') {
        $out .= btn($hasChanges || $status !== 'published' ? 'Preview changes' : 'Preview', ['icon' => 'eye', 'href' => url('preview', ['type' => $type, 'id' => (int) $row['id']])]);
    }
    if ($public !== '' && $status === 'published') {
        $out .= btn('View live', ['icon' => 'external', 'href' => CMS_LIVE_SITE . $public, 'external' => true]);
    }
    if ($canEdit && can($m, 'publish')) {
        $out .= btn($status === 'published' ? 'Publish changes' : 'Publish', ['variant' => 'primary', 'icon' => 'send', 'type' => 'submit', 'attrs' => 'name="do" value="publish" data-validate-publish']);
    } elseif ($canEdit) {
        $out .= btn('Submit for approval', ['variant' => 'primary', 'icon' => 'send', 'type' => 'submit', 'attrs' => 'name="do" value="submit"']);
    }
    $out .= '</div>';
    if (!$isNew && $status === 'published' && can($m, 'publish')) {
        $out .= btn('Hide from website', ['variant' => 'ghost', 'icon' => 'eye-off', 'size' => 'sm', 'attrs' => post_attr(['do' => 'hide', 'type' => $type, 'id' => (int) $row['id']], 'delete', 'Hide this from the website?', 'It is removed from all listings, menus and the sitemap but stays in the CMS. You can publish it again at any time.', 'Hide')]);
    }
    $out .= '</div></div>';
    if (!$isNew) {
        $revs = content_revisions($type, (int) $row['id'], 4);
        $out .= '<div class="card"><div class="card-h"><h2>Version history</h2>' . btn('View all', ['size' => 'sm', 'variant' => 'ghost', 'attrs' => 'data-modal-open="modal-history"']) . '</div><ul class="timeline">';
        foreach ($revs as $r) {
            $out .= '<li><span class="tl-dot tl-' . e($r['status']) . '"></span><div><strong>v' . (int) $r['version'] . '</strong> · ' . e($r['note']) . '<small>' . e($r['by_name'] ?? '—') . ' · ' . e(fmt_date($r['created_at'])) . '</small></div></li>';
        }
        if (!$revs) {
            $out .= '<li class="muted small">No versions yet.</li>';
        }
        $out .= '</ul></div>';
    }
    $out .= '<div class="card"><div class="card-h"><h2>Appears on</h2></div><ul class="list">';
    foreach ($t['appears'] as $place) {
        $out .= '<li>' . icon('link') . '<span class="grow">' . e($place) . '</span></li>';
    }
    $out .= '</ul><div class="card-f small muted">Connected to the live website in Phase 4. Publishing, hiding or deleting will then update all of these together.</div></div>';
    if (!$isNew && can($m, 'delete')) {
        $out .= '<div class="card card-danger"><div class="card-b">' . btn('Move to Recycle Bin', ['variant' => 'danger-ghost', 'icon' => 'trash', 'class' => 'btn-block', 'attrs' => post_attr(['do' => 'delete', 'type' => $type, 'id' => (int) $row['id']], 'delete', 'Move this item to the Recycle Bin?')]) . '</div></div>';
    }
    return $out . '</aside>';
}

function history_modal(string $type, ?array $row): string
{
    if ($row === null) {
        return '';
    }
    $m = content_type($type)['module'];
    $out = '<div class="modal" id="modal-history" role="dialog" aria-modal="true" aria-labelledby="history-title" hidden><div class="modal-box"><div class="modal-head"><h2 id="history-title">Version history</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close">' . icon('x') . '</button></div>';
    $out .= '<div class="table-wrap"><table class="table"><thead><tr><th>Version</th><th>Type</th><th>Edited by</th><th>Date</th><th>Note</th><th></th></tr></thead><tbody>';
    foreach (content_revisions($type, (int) $row['id']) as $r) {
        $out .= '<tr><td><strong>v' . (int) $r['version'] . '</strong></td><td>' . status_badge($r['status']) . '</td><td>' . e($r['by_name'] ?? '—') . '</td><td class="nowrap">' . e(fmt_date($r['created_at'])) . '</td><td>' . e($r['note']) . '</td><td class="t-right">'
            . (can($m, 'edit') && (int) $r['version'] !== (int) $row['version'] ? btn('Restore', ['size' => 'sm', 'icon' => 'restore', 'attrs' => post_attr(['do' => 'restore_revision', 'type' => $type, 'id' => (int) $row['id'], 'revision' => (int) $r['id']], 'delete', 'Restore version ' . (int) $r['version'] . ' as a draft?', 'The selected version becomes a new draft. The website is not changed until you publish.', 'Restore as draft')]) : '')
            . '</td></tr>';
    }
    return $out . '</tbody></table></div><p class="muted small">Restoring a version creates a new draft; it never changes the website until it is published.</p></div></div>';
}

function section_nav(array $sections): string
{
    $out = '<nav class="section-nav" aria-label="Form sections">';
    foreach ($sections as $id => $label) {
        $out .= '<a href="#' . e($id) . '">' . e($label) . '</a>';
    }
    return $out . '</nav>';
}

/** $html must already be sanitised (it comes from clean_rich_html on save). */
function rich_editor(string $name, string $html): string
{
    $b = static fn(string $cmd, string $label, string $inner, string $arg = '') => '<button type="button" data-cmd="' . $cmd . '"' . ($arg !== '' ? ' data-arg="' . e($arg) . '"' : '') . ' title="' . e($label) . '" aria-label="' . e($label) . '">' . $inner . '</button>';
    $tb = '<div class="rte-toolbar" role="toolbar" aria-label="Formatting">'
        . '<select data-cmd="formatBlock" aria-label="Text style"><option value="p">Paragraph</option><option value="h2">Heading 2</option><option value="h3">Heading 3</option><option value="h4">Heading 4</option></select><span class="sep"></span>'
        . $b('bold', 'Bold', '<b>B</b>') . $b('italic', 'Italic', '<i>I</i>') . $b('underline', 'Underline', '<u>U</u>') . '<span class="sep"></span>'
        . $b('insertUnorderedList', 'Bullet list', icon('list')) . $b('insertOrderedList', 'Numbered list', icon('list-ordered')) . $b('formatBlock', 'Quote', icon('quote'), 'blockquote') . '<span class="sep"></span>'
        . $b('justifyLeft', 'Align left', icon('align-left')) . $b('justifyCenter', 'Align centre', icon('align-center')) . $b('justifyRight', 'Align right', icon('align-right')) . '<span class="sep"></span>'
        . $b('createLink', 'Insert link', icon('link')) . $b('insertImage', 'Insert image', icon('image')) . $b('insertVideo', 'Embed video', icon('video')) . $b('insertTable', 'Insert table', icon('table'))
        . '</div>';
    $err = form_errors()[$name] ?? '';
    return '<div class="rte' . ($err !== '' ? ' is-invalid' : '') . '">' . $tb . '<div class="rte-body" contenteditable="true" data-rte-name="' . e($name) . '">' . wms_html_for_editor($html) . '</div></div><textarea name="' . e($name) . '" hidden data-rte-store>' . e($html) . '</textarea>'
        . ($err !== '' ? '<small class="field-error">' . e($err) . '</small>' : '') . '<small class="help">Content is sanitised on the server: scripts, styles and unsafe links are removed.</small>';
}

function category_options(string $type, bool $withEmpty = true): array
{
    $opts = $withEmpty ? ['' => '— Select —'] : [];
    foreach (content_categories($type) as $c) {
        $opts[(string) $c['id']] = $c['name'];
    }
    return $opts;
}

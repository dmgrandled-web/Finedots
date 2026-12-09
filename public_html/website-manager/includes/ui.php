<?php
/** Reusable UI components for the management portal. All output is escaped. */

const CMS_STATUSES = [
    'published' => 'Published',
    'draft' => 'Draft',
    'hidden' => 'Hidden',
    'deleted' => 'Deleted',
    'pending' => 'Pending',
    'approved' => 'Approved',
    'archived' => 'Archived',
    'active' => 'Active',
    'disabled' => 'Disabled',
];

function status_badge(string $status): string
{
    $label = CMS_STATUSES[$status] ?? ucfirst($status);
    return '<span class="badge badge-' . e($status) . '"><span class="dot"></span>' . e($label) . '</span>';
}

function source_badge(string $source): string
{
    return $source === 'zoho'
        ? '<span class="chip chip-ext">Zoho Sites</span>'
        : '<span class="chip">FineDots CMS</span>';
}

function demo_note(string $text = 'Demonstration data. Nothing on this screen is read from or saved to the website yet.'): string
{
    return '<div class="demo-note" role="note">' . icon('info') . '<span><strong>Phase 1 preview.</strong> ' . e($text) . '</span></div>';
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
    return $out . '</div>';
}

/** Button/link. $opts: variant, icon, href, attrs, size */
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

/** Buttons that would change data show an honest demo message instead. */
function demo_attr(string $action): string
{
    return 'data-demo="' . e($action) . '"';
}

function thumb(string $path, string $alt = ''): string
{
    if ($path === '') {
        return '<span class="thumb thumb-empty">' . icon('image') . '</span>';
    }
    return '<img class="thumb" src="' . e(site_url($path)) . '" alt="' . e($alt) . '" loading="lazy" width="48" height="36">';
}

function fmt_date(string $dt): string
{
    if ($dt === '') {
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
            $out .= '<option value="' . e(strtolower($o)) . '">' . e($o) . '</option>';
        }
        $out .= '</select>';
    }
    return $out . '</div>';
}

function bulk_bar(string $tableId, array $actions = ['Publish', 'Hide', 'Move to Recycle Bin']): string
{
    $out = '<div class="bulk-bar" data-bulk-for="' . e($tableId) . '" hidden><span><strong data-bulk-count>0</strong> selected</span>';
    foreach ($actions as $a) {
        $danger = str_contains($a, 'Recycle') || str_contains($a, 'Delete');
        $out .= btn($a, ['size' => 'sm', 'variant' => $danger ? 'danger-ghost' : 'secondary', 'attrs' => $danger ? 'data-confirm="delete" data-confirm-title="Move selected items to the Recycle Bin?"' : demo_attr('Bulk ' . strtolower($a))]);
    }
    return $out . '</div>';
}

function pagination(int $shown, int $total): string
{
    return '<div class="pager"><span>Showing ' . $shown . ' of ' . $total . '</span><div class="pager-btns">'
        . btn('', ['size' => 'sm', 'icon' => 'chevron-left', 'title' => 'Previous page', 'attrs' => 'disabled'])
        . '<span class="pager-num is-current">1</span>'
        . btn('', ['size' => 'sm', 'icon' => 'chevron-right', 'title' => 'Next page', 'attrs' => 'disabled'])
        . '</div></div>';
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
        $danger = str_contains($attr, 'data-confirm') ? ' is-danger' : '';
        if (str_starts_with($attr, 'href=')) {
            $out .= '<a role="menuitem" class="dropdown-item' . $danger . '" ' . $attr . '>' . icon($ico) . e($label) . '</a>';
        } else {
            $out .= '<button type="button" role="menuitem" class="dropdown-item' . $danger . '" ' . $attr . '>' . icon($ico) . e($label) . '</button>';
        }
    }
    return $out . '</div></div>';
}

/** Standard row actions for content with the full status lifecycle. */
function content_row_menu(string $editUrl, string $publicUrl, string $status, string $name): string
{
    $items = [['Edit', 'edit', 'href="' . e($editUrl) . '"']];
    if ($publicUrl !== '') {
        $items[] = ['Preview', 'eye', 'href="' . e(url('preview', ['page' => $publicUrl, 'title' => $name])) . '"'];
    }
    $items[] = ['Duplicate', 'copy', demo_attr('Duplicate')];
    $items[] = $status === 'published' ? ['Hide', 'eye-off', demo_attr('Hide')] : ['Publish', 'send', demo_attr('Publish')];
    $items[] = ['Version history', 'history', 'data-modal-open="modal-history"'];
    $items[] = '-';
    $items[] = ['Move to Recycle Bin', 'trash', 'data-confirm="delete" data-confirm-title="Move “' . e($name) . '” to the Recycle Bin?"'];
    return row_menu($items);
}

/* ---------------------------------------------------------------- Forms -- */

function field(string $label, string $name, string $value = '', array $o = []): string
{
    $id = 'f-' . preg_replace('/[^a-z0-9]+/i', '-', $name);
    $req = !empty($o['required']) ? ' <span class="req" aria-hidden="true">*</span>' : '';
    $help = isset($o['help']) ? '<small class="help">' . e($o['help']) . '</small>' : '';
    $type = $o['type'] ?? 'text';
    $attrs = ($o['attrs'] ?? '') . (!empty($o['required']) ? ' required' : '') . (isset($o['placeholder']) ? ' placeholder="' . e($o['placeholder']) . '"' : '');
    $wide = !empty($o['wide']) ? ' field-wide' : '';
    if ($type === 'textarea') {
        $input = '<textarea class="input" id="' . $id . '" name="' . e($name) . '" rows="' . ($o['rows'] ?? 3) . '"' . $attrs . '>' . e($value) . '</textarea>';
    } elseif ($type === 'select') {
        $input = '<select class="select" id="' . $id . '" name="' . e($name) . '"' . $attrs . '>';
        foreach ($o['options'] ?? [] as $opt) {
            $input .= '<option' . ($opt === $value ? ' selected' : '') . '>' . e($opt) . '</option>';
        }
        $input .= '</select>';
    } else {
        $input = '<input class="input" type="' . e($type) . '" id="' . $id . '" name="' . e($name) . '" value="' . e($value) . '"' . $attrs . '>';
    }
    if (isset($o['prefix'])) {
        $input = '<div class="input-group"><span class="input-prefix">' . e($o['prefix']) . '</span>' . $input . '</div>';
    }
    if (isset($o['counter'])) {
        $help .= '<small class="counter" data-counter-for="' . $id . '" data-max="' . (int) $o['counter'] . '"></small>';
    }
    return '<div class="field' . $wide . '"><label for="' . $id . '">' . e($label) . $req . '</label>' . $input . $help . '</div>';
}

function media_field(string $label, string $path = '', string $help = 'Choose from the Media Library or upload a new file.'): string
{
    $preview = $path !== '' ? '<img src="' . e(site_url($path)) . '" alt="" loading="lazy">' : icon('image');
    return '<div class="field field-wide"><label>' . e($label) . '</label><div class="media-field"><div class="media-field-preview">' . $preview . '</div><div class="media-field-body"><code>' . e($path !== '' ? '/' . $path : 'No file selected') . '</code><div class="media-field-actions">'
        . btn('Choose from library', ['size' => 'sm', 'icon' => 'image', 'attrs' => 'data-modal-open="modal-media-picker"'])
        . btn('Upload', ['size' => 'sm', 'icon' => 'upload', 'attrs' => demo_attr('Upload')])
        . ($path !== '' ? btn('', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'x', 'title' => 'Remove image', 'attrs' => demo_attr('Remove image')]) : '')
        . '</div><small class="help">' . e($help) . '</small></div></div></div>';
}

/**
 * Repeatable rows. $columns: [[name, label, placeholder], ...]; $rows: list of value arrays.
 */
function repeater(string $id, string $label, array $columns, array $rows, string $addLabel = 'Add field'): string
{
    $rowHtml = static function (array $values) use ($columns): string {
        $h = '<div class="rep-row" draggable="true"><span class="rep-grip" title="Drag to reorder">' . icon('grip') . '</span>';
        foreach ($columns as $i => [$name, $colLabel, $ph]) {
            $h .= '<input class="input" name="' . e($name) . '[]" value="' . e($values[$i] ?? '') . '" placeholder="' . e($ph) . '" aria-label="' . e($colLabel) . '">';
        }
        return $h . '<button type="button" class="btn btn-ghost btn-sm btn-icon" data-rep-remove aria-label="Remove field" title="Remove field">' . icon('x') . '</button></div>';
    };
    $out = '<div class="field field-wide"><label>' . e($label) . '</label><div class="repeater" id="' . e($id) . '" style="--rep-cols:' . count($columns) . '">';
    $out .= '<div class="rep-head"><span></span>';
    foreach ($columns as [, $colLabel]) {
        $out .= '<span>' . e($colLabel) . '</span>';
    }
    $out .= '<span></span></div><div class="rep-rows">';
    foreach ($rows as $r) {
        $out .= $rowHtml((array) $r);
    }
    $out .= '</div><template>' . $rowHtml([]) . '</template>';
    $out .= btn($addLabel, ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'plus', 'attrs' => 'data-rep-add="' . e($id) . '"']);
    return $out . '</div></div>';
}

function gallery_field(string $label, array $paths): string
{
    $out = '<div class="field field-wide"><label>' . e($label) . '</label><div class="gallery-field">';
    foreach ($paths as $p) {
        $out .= '<figure draggable="true"><img src="' . e(site_url($p)) . '" alt="" loading="lazy"><button type="button" class="gallery-remove" data-rep-remove aria-label="Remove image">' . icon('x') . '</button></figure>';
    }
    $out .= '<button type="button" class="gallery-add" data-modal-open="modal-media-picker">' . icon('plus') . '<span>Add images</span></button></div><small class="help">Drag images to change their order.</small></div>';
    return $out;
}

function section_card(string $title, string $body, string $desc = '', string $id = ''): string
{
    return '<section class="card form-section"' . ($id !== '' ? ' id="' . e($id) . '"' : '') . '><header class="card-h"><div><h2>' . e($title) . '</h2>' . ($desc !== '' ? '<p>' . e($desc) . '</p>' : '') . '</div></header><div class="card-b form-grid">' . $body . '</div></section>';
}

function seo_section(string $title, string $desc, string $slug, string $prefix): string
{
    $body = field('SEO title', 'seo_title', $title, ['counter' => 60, 'wide' => true])
        . field('Meta description', 'meta_description', $desc, ['type' => 'textarea', 'rows' => 2, 'counter' => 160, 'wide' => true])
        . field('URL slug', 'slug', $slug, ['prefix' => $prefix, 'help' => 'Changing a published slug creates a 301 redirect from the old URL.', 'attrs' => ' data-slug'])
        . field('Canonical URL', 'canonical', '', ['placeholder' => 'Leave blank to use the page URL'])
        . field('Open Graph title', 'og_title', '', ['placeholder' => 'Defaults to the SEO title'])
        . field('Open Graph description', 'og_description', '', ['placeholder' => 'Defaults to the meta description'])
        . media_field('Social sharing image', '', 'Recommended 1200 × 630 px.')
        . '<div class="serp field-wide" aria-label="Search result preview"><span class="serp-url">finedots.in' . e($prefix) . e($slug) . '</span><span class="serp-title">' . e($title) . '</span><span class="serp-desc">' . e($desc) . '</span></div>';
    return section_card('SEO & sharing', $body, 'Controls how this page appears in search engines and social shares.', 'sec-seo');
}

function editor_sidebar(string $status, string $publicPath, string $updated, string $by, array $appearsOn = []): string
{
    $out = '<aside class="editor-aside"><div class="card"><div class="card-h"><h2>Publish</h2></div><div class="card-b stack">';
    $out .= '<div class="kv"><span>Status</span>' . status_badge($status) . '</div>';
    $out .= '<div class="kv"><span>Last updated</span><strong>' . e(fmt_date($updated)) . '</strong></div>';
    $out .= '<div class="kv"><span>Updated by</span><strong>' . e($by) . '</strong></div>';
    if ($status === 'published') {
        $out .= '<p class="muted small">Saving creates a draft revision. The live page keeps the current version until you click <strong>Publish changes</strong>.</p>';
    }
    $out .= field('Visibility', 'status', CMS_STATUSES[$status] ?? 'Draft', ['type' => 'select', 'options' => ['Published', 'Draft', 'Hidden']]);
    $out .= '<div class="stack-btns">'
        . btn('Save draft', ['icon' => 'save', 'attrs' => demo_attr('Save draft')])
        . ($publicPath !== '' ? btn('Preview', ['icon' => 'eye', 'href' => url('preview', ['page' => $publicPath])]) : btn('Preview', ['icon' => 'eye', 'attrs' => demo_attr('Preview')]))
        . btn('Publish changes', ['variant' => 'primary', 'icon' => 'send', 'attrs' => 'data-validate-publish'])
        . '</div>';
    $out .= '</div></div>';
    $out .= '<div class="card"><div class="card-h"><h2>Version history</h2>' . btn('View all', ['size' => 'sm', 'variant' => 'ghost', 'attrs' => 'data-modal-open="modal-history"']) . '</div><ul class="timeline">';
    foreach (array_slice(demo_revisions(), 0, 3) as $r) {
        $out .= '<li><span class="tl-dot tl-' . e($r['status']) . '"></span><div><strong>v' . (int) $r['v'] . '</strong> · ' . e($r['note']) . '<small>' . e($r['by']) . ' · ' . e(fmt_date($r['date'])) . '</small></div></li>';
    }
    $out .= '</ul></div>';
    if ($appearsOn) {
        $out .= '<div class="card"><div class="card-h"><h2>Appears on</h2></div><ul class="list">';
        foreach ($appearsOn as $place) {
            $out .= '<li>' . icon('link') . '<span class="grow">' . e($place) . '</span></li>';
        }
        $out .= '</ul><div class="card-f small muted">Publishing, hiding or deleting updates all of these together.</div></div>';
    }
    $out .= '<div class="card card-danger"><div class="card-b">' . btn('Move to Recycle Bin', ['variant' => 'danger-ghost', 'icon' => 'trash', 'class' => 'btn-block', 'attrs' => 'data-confirm="delete" data-confirm-title="Move this item to the Recycle Bin?"']) . '</div></div>';
    return $out . '</aside>';
}

function section_nav(array $sections): string
{
    $out = '<nav class="section-nav" aria-label="Form sections">';
    foreach ($sections as $id => $label) {
        $out .= '<a href="#' . e($id) . '">' . e($label) . '</a>';
    }
    return $out . '</nav>';
}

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
    return '<div class="rte">' . $tb . '<div class="rte-body" contenteditable="true" data-rte-name="' . e($name) . '">' . $html . '</div></div><small class="help">Content is sanitised on the server before it is saved (Phase 2).</small>';
}

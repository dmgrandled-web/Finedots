<?php
/** Shared editor page frame for content types. Each module's edit.php supplies its own sections. */

/** Load the row being edited (or a blank one) and the values to show. @return array{0:array,1:?array,2:array,3:bool} */
function editor_load(string $type): array
{
    $t = content_type($type);
    cms_require_login();
    require_can($t['module'], 'view');
    $id = (int) q('id', '0');
    $row = $id > 0 ? content_get($type, $id) : null;
    if ($id > 0 && !$row) {
        flash('That ' . strtolower($t['label']) . ' no longer exists.', 'error');
        redirect(url($t['module'] . '/index'));
    }
    if ($row && $row['status'] === 'deleted') {
        flash('“' . $row['title'] . '” is in the Recycle Bin. Restore it to edit it.', 'info');
        redirect(url('trash/index', ['type' => $type]));
    }
    if (!$row) {
        require_can($t['module'], 'create');
    }
    $data = $row ? content_working_data($row) : [];
    $key = $type . ':' . ($row ? (int) $row['id'] : 0);
    if (isset($_SESSION['cms_old'][$key])) {
        // Values from a submission that failed validation, so nothing typed is lost.
        $data = $_SESSION['cms_old'][$key] + $data;
        unset($_SESSION['cms_old'][$key]);
    }
    $readonly = !can($t['module'], $row ? 'edit' : 'create');
    return [$t, $row, $data, $readonly];
}

/** String value from the data array. */
function dv(array $d, string $key, string $default = ''): string
{
    $v = $d[$key] ?? $default;
    return is_scalar($v) ? (string) $v : $default;
}

/** $page: extra cms_header() settings for this editor, e.g. ['scripts' => ['js/blog-editor.js']]. */
function editor_open(string $type, ?array $row, array $data, bool $readonly, array $sections, string $subtitle = '', array $page = []): void
{
    $t = content_type($type);
    $m = $t['module'];
    $isNew = $row === null;
    $name = $isNew ? 'New ' . strtolower($t['label']) : (string) ($data['title'] ?? $row['title']);
    cms_header(['title' => $isNew ? 'Add ' . strtolower($t['label']) : 'Edit ' . strtolower($t['label']), 'section' => $m, 'crumbs' => [[$t['plural'], url($m . '/index')], [$name, null]]] + $page);
    $actions = '';
    if (!$isNew && can($m, 'create')) {
        $actions .= btn('Duplicate', ['icon' => 'copy', 'attrs' => post_attr(['do' => 'duplicate', 'type' => $type, 'id' => (int) $row['id']])]);
    }
    echo page_head($isNew ? 'Add ' . strtolower($t['label']) : $name, $subtitle !== '' ? $subtitle : ($isNew ? 'New items are saved as drafts until you publish them.' : ''), $actions);
    if ($readonly) {
        echo note_box('You can view this item but your role cannot change it.', 'Read only.');
    }
    if (count($sections) > 2) {
        echo section_nav($sections);
    }
    echo '<form class="editor editor-form" method="post" action="' . e(url('action')) . '" enctype="multipart/form-data" novalidate>'
        . csrf_field()
        . '<input type="hidden" name="type" value="' . e($type) . '">'
        . '<input type="hidden" name="id" value="' . ($isNew ? 0 : (int) $row['id']) . '">'
        . '<input type="hidden" name="back" value="' . e($_SERVER['REQUEST_URI'] ?? '') . '">'
        . '<fieldset class="editor-main plain"' . ($readonly ? ' disabled' : '') . '>';
}

/** $after: HTML printed after the form (e.g. dialogs that must not be inside it). */
function editor_close(string $type, ?array $row, string $after = ''): void
{
    echo '</fieldset>' . editor_sidebar($type, $row) . '</form>' . history_modal($type, $row) . $after;
    cms_footer();
}

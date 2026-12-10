<?php
/**
 * Single POST endpoint for every content change. Each branch checks the CSRF
 * token, the user's permission for the module, and validates input on the server.
 */
require __DIR__ . '/includes/bootstrap.php';
cms_require_login();
require_post_csrf();

$do = (string) ($_POST['do'] ?? '');
$type = (string) ($_POST['type'] ?? '');
$id = (int) ($_POST['id'] ?? 0);
$back = (string) ($_POST['back'] ?? '');
$back = cms_safe_next($back);

if (!isset(content_types()[$type])) {
    flash('Unknown content type.', 'error');
    redirect($back);
}
$t = content_type($type);
$m = $t['module'];
$label = strtolower($t['label']);

function editor_url(string $module, int $id): string
{
    return $id > 0 ? url($module . '/edit', ['id' => $id]) : url($module . '/edit', ['new' => 1]);
}

function existing_or_fail(string $type, int $id, string $back): array
{
    $row = $id > 0 ? content_get($type, $id) : null;
    if (!$row) {
        flash('That item no longer exists.', 'error');
        redirect($back);
    }
    return $row;
}

switch ($do) {
    /* ------------------------------------------------ Editor submissions -- */
    case 'save':
    case 'publish':
    case 'submit':
        require_can($m, $id > 0 ? 'edit' : 'create');
        if ($do === 'publish') {
            require_can($m, 'publish');
        }
        $row = $id > 0 ? existing_or_fail($type, $id, url($m . '/index')) : null;
        if ($row && $row['status'] === 'deleted') {
            flash('Restore this item from the Recycle Bin before editing it.', 'error');
            redirect(url('trash/index'));
        }
        $data = content_parse_post($type, $_POST);
        if ($type === 'blog') {
            $data = blog_after_parse($data, $row); // slug fallback, author profile, tags, kept keys
        }

        // Downloads: a file chosen in the form is uploaded and becomes the download file.
        if ($type === 'download' && !empty($_FILES['upload']['name']) && can('media', 'create')) {
            $up = media_store_upload($_FILES['upload'], in_array($data['file_type'] ?? '', ['PDF'], true) ? 'Brochures' : 'Downloads', $data['title'] ?? '');
            if (!$up['ok']) {
                $_SESSION['cms_old'][$type . ':' . $id] = $data;
                $_SESSION['cms_form_errors'] = ['file_path' => $up['error']];
                flash($up['error'], 'error');
                redirect(editor_url($m, $id));
            }
            $data['file_path'] = $up['path'];
            $data['file_size'] = human_size((int) $up['size']);
            $data['file_type'] = strtoupper(pathinfo($up['path'], PATHINFO_EXTENSION));
        }

        $errors = content_save_errors($type, $data, $id);
        if ($errors) {
            $_SESSION['cms_old'][$type . ':' . $id] = $data;
            $_SESSION['cms_form_errors'] = $errors;
            flash("Please fix the highlighted fields:\n• " . implode("\n• ", $errors), 'error');
            redirect(editor_url($m, $id));
        }
        try {
            if ($id === 0) {
                $id = content_create($type, $data);
                activity_log('created', $type, $id, 'Created ' . $label . ' “' . $data['title'] . '”');
            } else {
                content_save_draft($type, $id, $data, $do === 'submit' ? 'Submitted for approval' : 'Saved draft');
                activity_log('edited', $type, $id, 'Saved draft of ' . $label . ' “' . $data['title'] . '”');
            }
        } catch (PDOException $e) {
            error_log('FineDots CMS save failed: ' . $e->getCode());
            $_SESSION['cms_old'][$type . ':' . $id] = $data;
            flash('The changes could not be saved. Please try again.', 'error');
            redirect(editor_url($m, $id));
        }
        if ($type === 'blog') {
            blog_tags_sync(blog_tag_names((string) ($data['tags'] ?? '')));
        }
        if ($do === 'publish') {
            $wasLive = $row && $row['status'] === 'published';
            $pubErrors = content_publish($type, $id);
            if ($pubErrors) {
                $_SESSION['cms_form_errors'] = $pubErrors;
                flash("Saved as a draft, but not published yet:\n• " . implode("\n• ", $pubErrors), 'error');
            } elseif ($type === 'blog') {
                // The editor shows the confirmation with a “View Live Article” button.
                redirect(url('blogs/edit', ['id' => $id, 'published' => 1] + ($wasLive ? ['updated' => 1] : [])));
            } else {
                flash(ucfirst($label) . ' published.');
            }
        } elseif ($do === 'submit') {
            activity_log('submitted', $type, $id, 'Submitted ' . $label . ' “' . $data['title'] . '” for approval');
            flash('Saved and submitted for approval. An administrator can now publish it.');
        } else {
            flash('Draft saved.' . ($row && $row['live_data'] !== null ? ' The website still shows the published version.' : ''));
        }
        redirect(editor_url($m, $id));

    /* ---------------------------------------------------- Single actions -- */
    case 'publish_one':
    case 'hide':
        require_can($m, 'publish');
        existing_or_fail($type, $id, $back);
        if ($do === 'hide') {
            content_set_hidden($type, $id) ? flash(ucfirst($label) . ($type === 'blog' ? ' unpublished. It is no longer on the website; publish it again at any time.' : ' hidden from the website.')) : flash('Nothing changed.', 'info');
        } else {
            $errs = content_publish($type, $id);
            $errs ? flash("Not published:\n• " . implode("\n• ", $errs), 'error') : flash(ucfirst($label) . ' published.');
        }
        redirect($back);

    case 'duplicate':
        require_can($m, 'create');
        existing_or_fail($type, $id, $back);
        $newId = content_duplicate($type, $id);
        flash(ucfirst($label) . ' duplicated as a draft.');
        redirect(editor_url($m, $newId));

    case 'delete':
        require_can($m, 'delete');
        existing_or_fail($type, $id, $back);
        content_soft_delete($type, $id);
        flash(ucfirst($label) . ' moved to the Recycle Bin.');
        redirect(str_contains($back, '/edit') ? url($m . '/index') : $back);

    case 'restore':
        require_can($m, 'delete');
        existing_or_fail($type, $id, $back);
        content_restore($type, $id);
        flash(ucfirst($label) . ' restored. It stays unpublished until you publish it.');
        redirect($back);

    case 'purge':
        if (!can('trash', 'purge')) {
            cms_forbidden();
        }
        if (($_POST['confirm'] ?? '') !== 'DELETE') {
            flash('Type DELETE to confirm a permanent delete.', 'error');
            redirect($back);
        }
        existing_or_fail($type, $id, $back);
        $errs = content_purge($type, $id);
        $errs ? flash("Not deleted:\n• " . implode("\n• ", $errs), 'error') : flash(ucfirst($label) . ' permanently deleted.');
        redirect($back);

    case 'restore_revision':
        require_can($m, 'edit');
        existing_or_fail($type, $id, $back);
        content_restore_revision($type, $id, (int) ($_POST['revision'] ?? 0))
            ? flash('Version restored as a draft. Publish it to update the website.')
            : flash('That version could not be found.', 'error');
        redirect(editor_url($m, $id));

    case 'reorder':
        require_can($m, 'edit');
        $ids = array_map('intval', (array) ($_POST['ids'] ?? []));
        if ($ids) {
            content_reorder($type, $ids);
        }
        if (($_SERVER['HTTP_ACCEPT'] ?? '') === 'application/json') {
            header('Content-Type: application/json');
            echo json_encode(['ok' => true]);
            exit;
        }
        flash('Order saved.');
        redirect($back);

    case 'bulk':
        $action = (string) ($_POST['bulk'] ?? '');
        $ids = array_map('intval', (array) ($_POST['ids'] ?? []));
        $map = ['publish' => [$m, 'publish'], 'hide' => [$m, 'publish'], 'delete' => [$m, 'delete'], 'restore' => [$m, 'delete'], 'purge' => ['trash', 'purge']];
        if (!isset($map[$action]) || !$ids) {
            flash('Choose items and an action.', 'error');
            redirect($back);
        }
        if (!can(...$map[$action])) {
            cms_forbidden();
        }
        if ($action === 'purge' && ($_POST['confirm'] ?? '') !== 'DELETE') {
            flash('Type DELETE to confirm a permanent delete.', 'error');
            redirect($back);
        }
        $ok = 0;
        $fail = [];
        foreach ($ids as $one) {
            $row = content_get($type, $one);
            if (!$row) {
                continue;
            }
            $res = match ($action) {
                'publish' => content_publish($type, $one),
                'hide' => content_set_hidden($type, $one) ? [] : ['not published'],
                'delete' => content_soft_delete($type, $one) ? [] : ['already deleted'],
                'restore' => content_restore($type, $one) ? [] : ['not in Recycle Bin'],
                'purge' => content_purge($type, $one),
            };
            $res ? $fail[] = $row['title'] . ': ' . implode('; ', $res) : $ok++;
        }
        if ($ok) {
            flash($ok . ' item' . ($ok === 1 ? '' : 's') . ' updated.');
        }
        if ($fail) {
            flash("Not changed:\n• " . implode("\n• ", $fail), 'error');
        }
        redirect($back);

    case 'categories':
        require_can($m, 'edit');
        if (!$t['cat_table']) {
            redirect($back);
        }
        $names = (array) ($_POST['category']['name'] ?? []);
        $ids = (array) ($_POST['category']['id'] ?? []);
        $keep = [];
        db_tx(function () use ($t, $names, $ids, &$keep) {
            foreach ($names as $i => $name) {
                $name = clean_text($name, 120);
                if ($name === '') {
                    continue;
                }
                $cid = (int) ($ids[$i] ?? 0);
                $slug = slugify($name);
                if ($cid > 0) {
                    db_exec("UPDATE {$t['cat_table']} SET name = ?, slug = ?, display_order = ? WHERE id = ?", [$name, $slug, $i + 1, $cid]);
                } else {
                    db_exec("INSERT INTO {$t['cat_table']} (name, slug, display_order) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE name = VALUES(name), display_order = VALUES(display_order)", [$name, $slug, $i + 1]);
                    $cid = (int) (cms_db()->lastInsertId() ?: db_val("SELECT id FROM {$t['cat_table']} WHERE slug = ?", [$slug]));
                }
                $keep[] = $cid;
            }
        });
        $blocked = [];
        foreach (db_all("SELECT id, name FROM {$t['cat_table']}") as $c) {
            if (!in_array((int) $c['id'], $keep, true)) {
                if ((int) db_val("SELECT COUNT(*) FROM {$t['table']} WHERE category_id = ?", [$c['id']]) > 0) {
                    $blocked[] = $c['name'];
                } else {
                    db_exec("DELETE FROM {$t['cat_table']} WHERE id = ?", [$c['id']]);
                }
            }
        }
        activity_log('edited', $type, null, 'Updated ' . strtolower($t['label']) . ' categories');
        flash('Categories saved.' . ($blocked ? ' Kept because they are still in use: ' . implode(', ', $blocked) . '.' : ''));
        redirect($back);

    default:
        flash('Unknown action.', 'error');
        redirect($back);
}

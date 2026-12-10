<?php
/** Settings save and CMS content export. Super Admin only. */
require dirname(__DIR__) . '/includes/bootstrap.php';
cms_require_login();

if (q('export') === 'json') {
    require_can('settings', 'view');
    $out = ['format' => 'finedots-cms-export', 'version' => 1, 'exported_at' => date('c'), 'content' => [], 'categories' => [], 'media' => [], 'settings' => [], 'redirects' => []];
    foreach (content_types() as $key => $t) {
        $out['content'][$key] = db_all("SELECT id, title, slug, category_id, status, prev_status, display_order, live_data, draft_data, version, published_at, created_at, updated_at, deleted_at FROM {$t['table']} ORDER BY id");
        foreach ($out['content'][$key] as &$r) {
            $r['live_data'] = content_decode($r['live_data']) ?: null;
            $r['draft_data'] = content_decode($r['draft_data']) ?: null;
        }
        unset($r);
        if ($t['cat_table']) {
            $out['categories'][$key] = db_all("SELECT id, name, slug, display_order FROM {$t['cat_table']} ORDER BY display_order");
        }
    }
    $out['media'] = db_all('SELECT id, path, original_name, title, alt_text, mime, size_bytes, width, height, category, created_at FROM cms_media ORDER BY id');
    $out['settings'] = db_all('SELECT setting_key, setting_value FROM cms_settings ORDER BY setting_key');
    $out['redirects'] = db_all('SELECT from_path, to_path, http_code, created_at FROM cms_redirects ORDER BY id');
    activity_log('settings', null, null, 'Exported CMS content (JSON)');
    header('Content-Type: application/json; charset=utf-8');
    header('Content-Disposition: attachment; filename="finedots-cms-export-' . date('Ymd-His') . '.json"');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($out, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);
    exit;
}

require_post_csrf();
require_can('settings', 'edit');
$section = (string) ($_POST['section'] ?? '');
if ($section === 'import') {
    // Import the existing website content. Super Admin only; preview first, then apply.
    if (!cms_is_super_admin()) {
        http_response_code(403);
        exit('Only a Super Admin can import website content.');
    }
    $mode = (string) ($_POST['mode'] ?? 'preview');
    $json = '';
    $source = '';
    if (!empty($_FILES['import_file']['name'])) {
        $f = $_FILES['import_file'];
        if (($f['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK || $f['size'] > 5 * 1024 * 1024 || !is_uploaded_file($f['tmp_name'])) {
            flash('The content file could not be read. Choose the website-content.json file (up to 5 MB).', 'error');
            redirect(url('settings/index') . '#backup');
        }
        $json = (string) file_get_contents($f['tmp_name']);
        $source = 'uploaded file';
    } elseif ($mode === 'apply' && isset($_SESSION['cms_import_json'])) {
        $json = (string) $_SESSION['cms_import_json'];
        $source = 'uploaded file';
    } elseif (is_file(cms_import_bundle_path())) {
        $json = (string) file_get_contents(cms_import_bundle_path());
        $source = 'bundled file';
    }
    if ($json === '') {
        flash('No content file found. Upload migrations/cms/content/website-content.json from the repository.', 'error');
        redirect(url('settings/index') . '#backup');
    }
    [$bundle, $err] = cms_import_parse($json);
    if ($err) {
        flash($err, 'error');
        redirect(url('settings/index') . '#backup');
    }
    $hash = hash('sha256', $json);
    if ($mode === 'apply') {
        if (($_SESSION['cms_import_preview']['hash'] ?? '') !== $hash) {
            flash('Preview the import again before applying it; the content file has changed.', 'error');
            redirect(url('settings/index') . '#backup');
        }
        $u = cms_user();
        $report = cms_import_run($bundle, false, 'by ' . ($u['name'] ?? 'Super Admin'));
        unset($_SESSION['cms_import_json']);
        $_SESSION['cms_import_preview'] = ['hash' => '', 'source' => $source, 'report' => $report];
        flash(cms_import_summary($report));
    } else {
        $report = cms_import_run($bundle, true);
        if ($source === 'uploaded file') {
            $_SESSION['cms_import_json'] = $json;
        } else {
            unset($_SESSION['cms_import_json']);
        }
        $_SESSION['cms_import_preview'] = ['hash' => $hash, 'source' => $source, 'generated_at' => (string) ($bundle['generated_at'] ?? ''), 'report' => $report];
    }
    redirect(url('settings/index') . '#backup');
}
$values = [];
$errors = [];
if ($section === 'website') {
    $site = rtrim(trim((string) ($_POST['site_url'] ?? '')), '/');
    if (!preg_match('#^https://[a-z0-9.\-]+$#i', $site)) {
        $errors[] = 'The website URL must start with https:// and contain only the domain.';
    }
    $email = trim((string) ($_POST['public_email'] ?? ''));
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Enter a valid public email address.';
    }
    $values = [
        'site_url' => $site,
        'portal_name' => clean_text((string) ($_POST['portal_name'] ?? ''), 80) ?: 'FineDots CMS',
        'company_name' => clean_text((string) ($_POST['company_name'] ?? ''), 160),
        'company_logo' => clean_media_path((string) ($_POST['company_logo'] ?? '')),
        'public_phone' => clean_text((string) ($_POST['public_phone'] ?? ''), 40),
        'public_email' => $email,
        'address' => clean_multiline((string) ($_POST['address'] ?? ''), 500),
    ];
} elseif ($section === 'system') {
    $types = array_values(array_intersect(array_map('trim', explode(',', strtolower((string) ($_POST['upload_types'] ?? '')))), array_keys(CMS_UPLOAD_TYPES)));
    if (!$types) {
        $errors[] = 'Allow at least one upload type.';
    }
    $values = [
        'session_timeout_minutes' => (string) max(5, min(480, (int) ($_POST['session_timeout_minutes'] ?? 30))),
        'max_upload_mb' => (string) max(1, min(64, (int) ($_POST['max_upload_mb'] ?? 25))),
        'upload_types' => implode(',', $types),
        'convert_webp' => !empty($_POST['convert_webp']) ? '1' : '0',
    ];
} else {
    $errors[] = 'Unknown settings section.';
}
if ($errors) {
    flash("Not saved:\n• " . implode("\n• ", $errors), 'error');
    redirect(url('settings/index') . '#' . $section);
}
db_tx(static function () use ($values) {
    foreach ($values as $k => $v) {
        db_exec('INSERT INTO cms_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', [$k, $v]);
    }
});
activity_log('settings', null, null, 'Updated ' . $section . ' settings (' . implode(', ', array_keys($values)) . ')');
flash('Settings saved.');
redirect(url('settings/index') . '#' . $section);

<?php
require __DIR__ . '/includes/bootstrap.php';
cms_require_login();
$type = q('type');
$note = 'This shows the current page from this server.';
if ($type !== '' && isset(content_types()[$type])) {
    // Preview one item: the real page renders its unpublished draft through a short-lived token.
    $t = content_type($type);
    require_can($t['module'], 'view');
    $row = content_get($type, (int) q('id'));
    if (!$row || $row['status'] === 'deleted') {
        flash('That item no longer exists.', 'error');
        redirect(url('dashboard'));
    }
    $token = bin2hex(random_bytes(32));
    db_exec('DELETE FROM cms_preview_tokens WHERE expires_at < NOW()');
    db_exec('INSERT INTO cms_preview_tokens (token_hash, content_type, content_id, created_by, expires_at) VALUES (?, ?, ?, ?, DATE_ADD(NOW(), INTERVAL 30 MINUTE))',
        [hash('sha256', $token), $type, (int) $row['id'], cms_user()['id'] ?? null]);
    $page = $type === 'blog' ? blog_public_path((string) $row['slug'], $row['import_key'])
        : ($t['prefix'] !== '' ? $t['prefix'] . $row['slug'] : ($type === 'download' ? '/downloads' : '/'));
    $title = (string) (content_working_data($row)['title'] ?? 'Page');
    $src = site_url(ltrim($page, '/')) . (str_contains($page, '?') ? '&' : '?') . 'cms_preview=' . $token;
    $note = 'Shows the latest saved version, including changes that are not published yet. Save your draft first to see your newest edits. The preview link works for 30 minutes and is never shown to search engines.';
} else {
    $page = q('page', '/');
    // Only allow internal site paths.
    if (!preg_match('#^/[a-z0-9/_-]*$#i', $page)) {
        $page = '/';
    }
    $title = q('title', 'Page');
    $src = site_url(ltrim($page, '/'));
}
$editUrl = ($type !== '' && isset($t) && !empty($row)) ? url($t['module'] . '/edit', ['id' => (int) $row['id']]) : '';
cms_header(['title' => 'Preview', 'section' => $type === 'blog' ? 'blogs' : '', 'crumbs' => [['Preview', null], [$title, null]]]);
?>
<div class="preview-bar">
  <span class="draft-flag"><?= icon('eye') ?>Page preview · not visible to the public</span>
  <code><?= e($page) ?></code>
  <span class="grow"></span>
  <div class="seg" role="group" aria-label="Device">
    <button type="button" class="is-active" data-device="desktop"><?= icon('monitor') ?>Desktop</button>
    <button type="button" data-device="tablet"><?= icon('tablet') ?>Tablet</button>
    <button type="button" data-device="mobile"><?= icon('phone') ?>Mobile</button>
  </div>
  <?php if ($editUrl !== ''): ?><?= btn('Back to editor', ['icon' => 'edit', 'href' => $editUrl]) ?><?php endif; ?>
  <?php if (empty($row) || $row['status'] === 'published'): ?><?= btn('View published page', ['icon' => 'external', 'href' => CMS_LIVE_SITE . $page, 'external' => true]) ?><?php endif; ?>
</div>
<?= note_box($note) ?>
<div class="preview-stage" data-device="desktop">
  <iframe class="preview-frame" src="<?= e($src) ?>" title="Page preview" loading="lazy"></iframe>
</div>
<?php cms_footer();

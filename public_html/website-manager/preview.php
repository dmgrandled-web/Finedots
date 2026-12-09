<?php
require __DIR__ . '/includes/bootstrap.php';
cms_require_login();
$page = q('page', '/');
// Only allow internal site paths.
if (!preg_match('#^/[a-z0-9/_-]*$#i', $page)) {
    $page = '/';
}
$title = q('title', 'Page');
$src = PHP_SAPI === 'cli-server' ? site_url(ltrim($page, '/') . ($page === '/' ? '' : '.php')) : site_url(ltrim($page, '/'));
cms_header(['title' => 'Preview', 'section' => '', 'crumbs' => [['Preview', null], [$title, null]]]);
?>
<div class="preview-bar">
  <span class="draft-flag"><?= icon('eye') ?>Draft preview · not visible to the public</span>
  <code><?= e($page) ?></code>
  <span class="grow"></span>
  <div class="seg" role="group" aria-label="Device">
    <button type="button" class="is-active" data-device="desktop"><?= icon('monitor') ?>Desktop</button>
    <button type="button" data-device="tablet"><?= icon('tablet') ?>Tablet</button>
    <button type="button" data-device="mobile"><?= icon('phone') ?>Mobile</button>
  </div>
  <?= btn('View published page', ['icon' => 'external', 'href' => CMS_LIVE_SITE . $page, 'external' => true]) ?>
  <?= btn('Publish changes', ['variant' => 'primary', 'icon' => 'send', 'attrs' => demo_attr('Publish changes')]) ?>
</div>
<?= demo_note('Phase 1 shows the current page from this server. From Phase 4 the same templates render your unsaved draft content here, behind your login and marked noindex.') ?>
<div class="preview-stage" data-device="desktop">
  <iframe class="preview-frame" src="<?= e($src) ?>" title="Page preview" loading="lazy"></iframe>
</div>
<?php cms_footer();

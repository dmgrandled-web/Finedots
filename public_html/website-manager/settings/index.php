<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
cms_header(['title' => 'Settings', 'section' => 'settings', 'crumbs' => [['Administration', null], ['Settings', null]]]);
echo page_head('Settings', 'Configuration for the website and the management portal. Only Super Admins can change these.');
echo demo_note('Demo settings. Secrets are never displayed: from Phase 2 they live in a private file outside public_html and only a masked hint is shown here.');
$sections = ['website' => ['Website', 'globe'], 'integrations' => ['Integrations', 'link'], 'system' => ['System', 'database'], 'security' => ['Security', 'shield'], 'backup' => ['Backup & recovery', 'save']];
?>
<div class="settings-layout">
  <nav class="settings-nav" data-tabs="settings-panels" data-hash role="tablist">
    <?php $i = 0; foreach ($sections as $id => [$label, $ico]): ?>
      <button type="button" role="tab" data-tab="<?= e($id) ?>" class="<?= $i++ === 0 ? 'is-active' : '' ?>"><?= icon($ico) ?><?= e($label) ?></button>
    <?php endforeach; ?>
  </nav>
  <div id="settings-panels">
    <form class="tab-panel is-active card" id="website" data-demo-form="Save website settings">
      <?= csrf_field() ?>
      <header class="card-h"><h2>Website settings</h2></header>
      <div class="card-b form-grid">
        <?= field('Official website URL', 'site_url', CMS_LIVE_SITE, ['type' => 'url', 'required' => true]) ?>
        <?= field('Management portal name', 'portal_name', CMS_NAME, ['required' => true]) ?>
        <?= field('Company name', 'company', CMS_COMPANY, ['wide' => true]) ?>
        <?= media_field('Company logo', 'assets/images/Logos/FineDots Logo.png') ?>
        <?= field('Public phone', 'phone', '', ['placeholder' => 'Imported from the Contact page in Phase 3']) ?>
        <?= field('Public email', 'public_email', '', ['type' => 'email', 'placeholder' => 'Imported from the Contact page in Phase 3']) ?>
        <?= field('Address', 'address', '', ['type' => 'textarea', 'rows' => 2, 'wide' => true]) ?>
      </div>
      <div class="card-f row"><span class="grow"></span><?= btn('Save changes', ['variant' => 'primary', 'type' => 'submit']) ?></div>
    </form>

    <section class="tab-panel card" id="integrations">
      <header class="card-h"><div><h2>Integrations</h2><p>Statuses are real checks from Phase 2; nothing is shown as connected until it is.</p></div></header>
      <?php foreach ([
          ['GA', 'Google Analytics 4', 'Reports via the official Data API. Website tag ' . CMS_GA4_MEASUREMENT_ID . ' already installed.', 'Property ID and service-account JSON stored server-side'],
          ['G', 'Google Business Profile', 'View reviews and manage owner replies once API access is approved.', 'OAuth authorisation by the profile owner'],
          ['Z', 'Zoho Sites blogs', 'Read-only feed from finedots.zohosites.in. Zoho posts are edited in Zoho.', 'Public RSS feed, no credentials'],
          ['FD', 'Website content connection', 'Public pages read published CMS content with a safe fallback.', 'Enabled in Phase 4'],
      ] as [$logo, $name, $desc, $how]): ?>
        <div class="integration">
          <span class="logo-tile"><?= e($logo) ?></span>
          <div class="grow"><strong><?= e($name) ?></strong><small><?= e($desc) ?></small><br><small class="muted"><?= icon('lock', 'i-sm') ?> <?= e($how) ?></small></div>
          <span class="conn conn-off">Not connected</span>
          <?= btn('Configure', ['size' => 'sm', 'attrs' => 'data-modal-open="modal-integration"']) ?>
        </div>
      <?php endforeach; ?>
    </section>

    <form class="tab-panel card" id="system" data-demo-form="Save system settings">
      <header class="card-h"><h2>System</h2></header>
      <div class="status-list">
        <div><span class="row"><?= icon('database') ?>Database connection</span><span class="conn conn-off">Not connected · Phase 2</span></div>
        <div><span class="row"><?= icon('zap') ?>PHP version</span><strong><?= e(PHP_VERSION) ?></strong></div>
        <div><span class="row"><?= icon('clock') ?>Website timezone</span><strong>Asia/Kolkata</strong></div>
      </div>
      <div class="card-b form-grid" style="border-top:1px solid var(--line-2)">
        <?= field('Session timeout (minutes)', 'session_timeout', '30', ['type' => 'number', 'attrs' => ' min="5" max="480"']) ?>
        <?= field('Maximum upload size (MB)', 'max_upload', '25', ['type' => 'number', 'attrs' => ' min="1" max="64"']) ?>
        <?= field('Allowed upload types', 'upload_types', 'webp, jpg, jpeg, png, pdf, mp4, zip', ['wide' => true, 'help' => 'PHP, scripts, HTML and executables are always blocked, whatever is entered here.']) ?>
        <div class="field"><label>Convert uploaded images to WebP</label><label class="switch"><input type="checkbox" checked><span class="track"></span>Enabled</label></div>
        <div class="field"><label>Published content cache</label><div class="row"><?= btn('Clear website cache', ['size' => 'sm', 'icon' => 'refresh', 'attrs' => demo_attr('Clear cache')]) ?></div></div>
      </div>
      <div class="card-f row"><span class="grow"></span><?= btn('Save changes', ['variant' => 'primary', 'type' => 'submit']) ?></div>
    </form>

    <section class="tab-panel card" id="security">
      <header class="card-h"><h2>Security</h2></header>
      <div class="status-list">
        <div><span class="row"><?= icon('lock') ?>Database password</span><span class="masked">••••••••</span></div>
        <div><span class="row"><?= icon('key') ?>Application secret</span><span class="masked">••••••••</span></div>
        <div><span class="row"><?= icon('shield') ?>Login rate limit</span><strong>5 attempts / 15 min per account and IP</strong></div>
        <div><span class="row"><?= icon('eye-off') ?>Search engine indexing of portal</span><strong>Blocked (noindex header)</strong></div>
      </div>
      <div class="card-f small muted">Credentials are edited only in the private configuration file on the server, never in this screen.</div>
    </section>

    <section class="tab-panel card" id="backup">
      <header class="card-h"><div><h2>Backup & recovery</h2><p>Covers CMS content tables and media metadata. Full database and file backups stay in Hostinger.</p></div></header>
      <div class="card-b stack">
        <div class="row"><?= btn('Export CMS content (JSON)', ['icon' => 'download', 'attrs' => demo_attr('Export CMS content')]) ?><?= btn('Create backup now', ['icon' => 'save', 'attrs' => demo_attr('Create backup')]) ?></div>
        <label class="dropzone"><?= icon('restore') ?><strong>Restore from a CMS backup file</strong><span class="small">A preview of what will change is shown before anything is restored.</span><input type="file" accept=".json" class="sr-only"></label>
      </div>
    </section>
  </div>
</div>
<div class="modal" id="modal-integration" role="dialog" aria-modal="true" aria-labelledby="int-title" hidden>
  <div class="modal-box">
    <div class="modal-head"><h2 id="int-title">Configure integration</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <p class="muted">Integration setup arrives in Phase 5. Credentials will be stored in the private server configuration and only a masked hint is shown afterwards.</p>
    <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Close</button></div>
  </div>
</div>
<?php cms_footer();

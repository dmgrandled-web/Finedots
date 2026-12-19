<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('settings', 'view');
$canEdit = can('settings', 'edit');
$s = static fn(string $k, string $d = '') => cms_setting($k, $d);
$dbVersion = (string) db_val('SELECT VERSION()');
$dbName = (string) db_val('SELECT DATABASE()');
$pending = [];
foreach (['cms_users', 'cms_products', 'cms_media', 'cms_redirects'] as $tbl) {
    if (!cms_table_exists($tbl)) {
        $pending[] = $tbl;
    }
}
// Where secrets come from. Only presence is shown, never a value or a hint of one.
$secretSource = static function (string $env, string $cmsKey, string $portalKey): string {
    if (getenv($env) !== false && getenv($env) !== '') {
        return 'Set (server environment)';
    }
    if (!empty(cms_private_config()[$cmsKey])) {
        return 'Set (private configuration file)';
    }
    if (!empty(cms_portal_private_config()[$portalKey])) {
        return 'Set (existing private website config)';
    }
    return 'Not set';
};
$mailFrom = (string) (cms_private_config()['mail_from'] ?? '');
cms_header(['title' => 'Settings', 'section' => 'settings', 'crumbs' => [['Administration', null], ['Settings', null]]]);
echo page_head('Settings', 'Configuration for the website and the management portal. Only Super Admins can change these.');
$sections = ['website' => ['Website', 'globe'], 'integrations' => ['Integrations', 'link'], 'system' => ['System', 'database'], 'security' => ['Security', 'shield'], 'backup' => ['Backup & recovery', 'save']];
$dis = $canEdit ? '' : ' disabled';
?>
<div class="settings-layout">
  <nav class="settings-nav" data-tabs="settings-panels" data-hash role="tablist">
    <?php $i = 0; foreach ($sections as $id => [$label, $ico]): ?>
      <button type="button" role="tab" data-tab="<?= e($id) ?>" class="<?= $i++ === 0 ? 'is-active' : '' ?>"><?= icon($ico) ?><?= e($label) ?></button>
    <?php endforeach; ?>
  </nav>
  <div id="settings-panels">
    <form class="tab-panel is-active card" id="website" method="post" action="<?= e(url('settings/action')) ?>">
      <?= csrf_field() ?><input type="hidden" name="section" value="website">
      <header class="card-h"><h2>Website settings</h2></header>
      <fieldset class="card-b form-grid plain"<?= $dis ?>>
        <?= field('Official website URL', 'site_url', $s('site_url', CMS_LIVE_SITE), ['type' => 'url', 'required' => true, 'help' => 'Reference only. Invitation and password reset links use the portal address (WMS_BASE_URL in the private configuration).']) ?>
        <?= field('Management portal name', 'portal_name', ($s('portal_name', CMS_NAME) === 'FineDots CMS' ? CMS_NAME : $s('portal_name', CMS_NAME)), ['required' => true, 'max' => 80]) ?>
        <?= field('Company name', 'company_name', $s('company_name', CMS_COMPANY), ['wide' => true, 'max' => 160]) ?>
        <?= media_field('Company logo', 'company_logo', $s('company_logo', 'assets/images/Logos/FineDots Logo.png'), 'Used by website templates from Phase 4.', 'image/*', 'General') ?>
        <?= field('Public phone', 'public_phone', $s('public_phone'), ['placeholder' => 'Imported from the Contact page in Phase 3', 'max' => 40]) ?>
        <?= field('Public email', 'public_email', $s('public_email'), ['type' => 'email', 'placeholder' => 'Imported from the Contact page in Phase 3']) ?>
        <?= field('Address', 'address', $s('address'), ['type' => 'textarea', 'rows' => 2, 'wide' => true]) ?>
      </fieldset>
      <?php if ($canEdit): ?><div class="card-f row"><span class="grow"></span><?= btn('Save changes', ['variant' => 'primary', 'type' => 'submit']) ?></div><?php endif; ?>
    </form>

    <section class="tab-panel card" id="integrations">
      <header class="card-h"><div><h2>Integrations</h2><p>Nothing is shown as connected until a real request has succeeded. Credentials live only in the private configuration outside public_html and are never displayed.</p></div></header>
      <?php
      $intForm = static fn(string $do, string $service, string $label, string $variant = 'secondary', string $extra = ''): string => '<form method="post" action="' . e(url('integrations/action')) . '" class="inline-form">' . csrf_field()
          . '<input type="hidden" name="do" value="' . e($do) . '"><input type="hidden" name="service" value="' . e($service) . '"><input type="hidden" name="back" value="' . e(url('settings/index') . '#integrations') . '">'
          . '<button type="submit" class="btn btn-' . $variant . ' btn-sm"' . $extra . '><span>' . e($label) . '</span></button></form>';
      $ga4Problem = cms_ga4_problem();
      $ga4Mode = cms_ga4_auth_mode();
      $ga4Rec = $ga4Mode === 'oauth' ? cms_ga4_oauth_current() : [];
      $ga4Reconnect = !empty(cms_ga4_config()['reconnect']);
      // GA4 property picker: shown to Super Admins once a Google account is connected.
      $ga4Picker = '';
      if (cms_is_super_admin() && $ga4Mode === 'oauth' && cms_ga4_oauth_refresh_token() !== '') {
          $props = [];
          $propsError = '';
          try {
              $props = cms_ga4_properties();
          } catch (CmsIntegrationError $e) {
              $propsError = $e->getMessage();
          }
          $current = (string) ($ga4Rec['property'] ?? '');
          $opts = '<option value="">Choose a property…</option>';
          foreach ($props as $p) {
              $opts .= '<option value="' . e($p['id']) . '"' . ($p['id'] === $current ? ' selected' : '') . '>' . e(($p['account'] !== '' ? $p['account'] . ' › ' : '') . $p['name'] . ' (' . $p['id'] . ')') . '</option>';
          }
          $ga4Picker = '<form method="post" action="' . e(url('integrations/action')) . '" class="row ga4-picker" style="margin-top:10px">' . csrf_field()
              . '<input type="hidden" name="do" value="ga4_property"><input type="hidden" name="service" value="ga4"><input type="hidden" name="back" value="' . e(url('settings/index') . '#integrations') . '">'
              . '<label class="small" for="ga4-property"><strong>GA4 property</strong></label>'
              . ($props ? '<select class="select select-sm" id="ga4-property" name="property">' . $opts . '</select>' : '')
              . '<input class="input select-sm" style="width:12em" type="text" inputmode="numeric" pattern="[0-9]{4,20}" name="property_manual" aria-label="GA4 property ID" placeholder="' . ($props ? 'or type the ID' : 'Property ID, e.g. 412345678') . '"' . (!$props && $current !== '' ? ' value="' . e($current) . '"' : '') . '>'
              . '<button type="submit" class="btn btn-secondary btn-sm"><span>Save property</span></button></form>'
              . '<small class="muted">' . ($propsError !== '' ? e($propsError) . ' ' : '') . 'The numeric property ID is under GA4 Admin → Property details (not the ' . e(CMS_GA4_MEASUREMENT_ID) . ' measurement ID).</small>'
              . ($props || $propsError !== '' ? $intForm('ga4_properties', 'ga4', 'Reload property list', 'ghost') : '');
      }
      $gbpProblem = cms_gbp_problem();
      $rows = [
          ['GA', 'Google Analytics 4', 'Reports via the official Data API (read-only, analytics.readonly). Website tag ' . CMS_GA4_MEASUREMENT_ID . ' is already installed on the site and is not changed.',
              $ga4Mode === 'oauth'
                  ? "Signed in with a Google account (OAuth 2.0). Private config: 'ga4_oauth_client_id' and 'ga4_oauth_client_secret' (Google Cloud OAuth web client). Authorised redirect URI: " . cms_ga4_oauth_redirect_uri()
                  : "Service account (alternative method). Private config: 'ga4_property_id' and 'ga4_service_account_json' (path to the key file in the private folder). To sign in with a Google account instead, add 'ga4_oauth_client_id' and 'ga4_oauth_client_secret' and press Connect Google Analytics.",
              cms_ga4_chip(),
              (cms_is_super_admin() && cms_ga4_oauth_client()
                  ? $intForm('ga4_connect', 'ga4', $ga4Rec === [] ? 'Connect Google Analytics' : 'Reconnect', $ga4Rec === [] || $ga4Reconnect ? 'primary' : 'secondary') : '')
              . (cms_is_super_admin() && $ga4Problem === '' ? $intForm('test', 'ga4', 'Test connection') : '')
              . (cms_is_super_admin() && $ga4Rec !== [] ? $intForm('ga4_disconnect', 'ga4', 'Disconnect', 'ghost', ' data-confirm="soft" data-confirm-title="Disconnect Google Analytics?" data-confirm-body="The stored Google authorisation is revoked and deleted. Website Analytics shows no data until it is connected again' . (trim((string) (cms_private_config()['ga4_service_account_json'] ?? '')) !== '' ? ' or the service account takes over' : '') . '. The website tag keeps collecting data." data-confirm-ok="Disconnect"') : ''),
              $ga4Picker],
          ['G', 'Google Business Profile', 'Read reviews, reply as owner and copy reviews into website testimonials.',
              "Private config: 'gbp_client_id' and 'gbp_client_secret' (Google Cloud OAuth web client with the Business Profile APIs enabled and approved). Authorised redirect URI: " . cms_gbp_redirect_uri(),
              cms_int_chip('gbp', $gbpProblem),
              (cms_is_super_admin() && cms_gbp_client() ? $intForm('gbp_connect', 'gbp', cms_gbp_refresh_token() === '' ? 'Authorise with Google' : 'Authorise again', cms_gbp_refresh_token() === '' ? 'primary' : 'secondary') : '')
              . ($canEdit && $gbpProblem === '' ? $intForm('test', 'gbp', 'Test connection') : '')
              . (cms_is_super_admin() && cms_gbp_refresh_token() !== '' && empty(cms_private_config()['gbp_refresh_token']) ? $intForm('gbp_disconnect', 'gbp', 'Disconnect', 'ghost', ' data-confirm="soft" data-confirm-title="Disconnect Google Business Profile?" data-confirm-body="The stored authorisation is revoked and deleted. Reviews stay on Google; testimonials already copied stay in the WMS." data-confirm-ok="Disconnect"') : '')],
          ['Z', 'Zoho Sites blogs', 'Read-only feed from finedots.zohosites.in, listed under Blogs. Zoho posts are edited in Zoho.',
              'Public RSS feed ' . ZOHO_BLOG_FEED_URL . ', no credentials.',
              cms_int_chip('zoho', ''), $canEdit ? $intForm('test', 'zoho', 'Test connection') : ''],
          ['FD', 'Website content connection', 'Public pages read published WMS content, with a safe fallback to the written pages.',
              "Private config: 'public_enabled' => true.",
              fdc_enabled() ? ['conn-ok', 'On', 'The public website shows published WMS content.'] : ['conn-off', 'Off', 'Every page renders exactly as written.'], ''],
      ];
      foreach ($rows as $row): [$logo, $name, $desc, $how, [$cls, $state, $detail], $actions] = $row; $extra = $row[6] ?? ''; ?>
        <div class="integration">
          <span class="logo-tile"><?= e($logo) ?></span>
          <div class="grow"><strong><?= e($name) ?></strong><small><?= e($desc) ?></small><br><small class="muted"><?= icon('lock', 'i-sm') ?> <?= e($how) ?></small>
            <?php if ($detail !== ''): ?><br><small class="<?= $cls === 'conn-warn' ? '' : 'muted' ?>"><?= e($detail) ?></small><?php endif; ?>
            <?php if ($actions !== ''): ?><div class="integration-actions"><?= $actions ?></div><?php endif; ?>
            <?= $extra ?>
          </div>
          <span class="conn <?= e($cls) ?>"><?= e($state) ?></span>
        </div>
      <?php endforeach; ?>
    </section>

    <form class="tab-panel card" id="system" method="post" action="<?= e(url('settings/action')) ?>">
      <?= csrf_field() ?><input type="hidden" name="section" value="system">
      <header class="card-h"><h2>System</h2></header>
      <div class="status-list">
        <div><span class="row"><?= icon('database') ?>Database connection</span><span class="conn conn-ok">Connected · <?= e($dbName) ?></span></div>
        <div><span class="row"><?= icon('database') ?>Database server</span><strong><?= e($dbVersion) ?></strong></div>
        <div><span class="row"><?= icon('layers') ?>WMS tables</span><?= $pending ? '<span class="conn conn-off">Missing: ' . e(implode(', ', $pending)) . '</span>' : '<strong>Installed</strong>' ?></div>
        <div><span class="row"><?= icon('zap') ?>PHP version</span><strong><?= e(PHP_VERSION) ?></strong></div>
        <div><span class="row"><?= icon('image') ?>WebP conversion (GD)</span><strong><?= function_exists('imagewebp') ? 'Available' : 'Not available on this server' ?></strong></div>
        <div><span class="row"><?= icon('globe') ?>Public website reads the WMS</span><strong><?= fdc_enabled() ? 'On' : "Off (set 'public_enabled' => true in the private config)" ?></strong></div>
        <div><span class="row"><?= icon('upload') ?>Upload folder</span><strong><?= is_dir(media_root()) && is_writable(media_root()) ? 'Writable' : 'Not writable' ?></strong></div>
        <div><span class="row"><?= icon('clock') ?>Timezone</span><strong><?= e(date_default_timezone_get()) ?></strong></div>
      </div>
      <fieldset class="card-b form-grid plain" style="border-top:1px solid var(--line-2)"<?= $dis ?>>
        <?= field('Session timeout (minutes)', 'session_timeout_minutes', $s('session_timeout_minutes', '30'), ['type' => 'number', 'attrs' => ' min="5" max="480"', 'help' => 'Signed-in users are signed out after this much inactivity.']) ?>
        <?= field('Maximum upload size (MB)', 'max_upload_mb', $s('max_upload_mb', '25'), ['type' => 'number', 'attrs' => ' min="1" max="64"', 'help' => 'Server limit: ' . ini_get('upload_max_filesize') . ' per file.']) ?>
        <?= field('Allowed upload types', 'upload_types', implode(', ', media_allowed_extensions()), ['wide' => true, 'help' => 'Choose from: ' . implode(', ', array_keys(CMS_UPLOAD_TYPES)) . '. PHP, scripts, HTML, SVG and executables are always blocked.']) ?>
        <div class="field"><label>Convert uploaded images to WebP</label><label class="switch"><input type="checkbox" name="convert_webp" value="1"<?= $s('convert_webp', '1') === '1' ? ' checked' : '' ?>><span class="track"></span>Enabled</label></div>
      </fieldset>
      <?php if ($canEdit): ?><div class="card-f row"><span class="grow"></span><?= btn('Save changes', ['variant' => 'primary', 'type' => 'submit']) ?></div><?php endif; ?>
    </form>

    <section class="tab-panel card" id="security">
      <header class="card-h"><h2>Security</h2></header>
      <div class="status-list">
        <div><span class="row"><?= icon('lock') ?>Database password</span><span class="masked"><?= e($secretSource('FD_DB_PASS', 'db_pass', 'DB_PASS')) ?></span></div>
        <div><span class="row"><?= icon('key') ?>Application secret</span><span class="masked"><?= e($secretSource('FD_APP_SECRET', 'app_secret', 'APP_SECRET')) ?></span></div>
        <div><span class="row"><?= icon('message') ?>Outgoing email for invitations</span><strong><?= $mailFrom !== '' ? 'Configured' : 'Not configured (links are shown to the admin instead)' ?></strong></div>
        <div><span class="row"><?= icon('shield') ?>Login rate limit</span><strong><?= CMS_LOGIN_MAX_PER_ACCOUNT ?> failed attempts per account, <?= CMS_LOGIN_MAX_PER_IP ?> per IP, per <?= CMS_LOGIN_WINDOW_MIN ?> min</strong></div>
        <div><span class="row"><?= icon('eye-off') ?>Search engine indexing of portal</span><strong>Blocked (noindex)</strong></div>
        <div><span class="row"><?= icon('lock') ?>Connection</span><strong><?= (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'HTTPS' : 'Not HTTPS (allowed only for local development)' ?></strong></div>
      </div>
      <div class="card-f small muted">Credentials are edited only in the private configuration file outside public_html, never in this screen. Values are never displayed.</div>
    </section>

    <section class="tab-panel card" id="backup">
      <header class="card-h"><div><h2>Backup & recovery</h2><p>Exports WMS content, categories, media details, settings and redirects. Full database and file backups stay in Hostinger.</p></div></header>
      <div class="card-b stack">
        <div class="row"><?= btn('Export WMS content (JSON)', ['icon' => 'download', 'href' => url('settings/action', ['export' => 'json'])]) ?></div>
        <p class="muted small">To roll back, restore a Hostinger database backup. Take one before importing content or running migrations.</p>
      </div>
      <?php if (cms_is_super_admin()): ?>
      <div class="card-b stack" id="import">
        <h3>Import existing website content</h3>
        <p class="muted small">Copies the products, solutions, blogs, downloads and testimonials that are on the website today into the WMS, and registers their images and files in the Media Library without moving them. Items that were already imported are skipped, so edits made in the WMS are never overwritten. The public website does not change.</p>
        <?php
        $imported = [];
        foreach (content_types() as $key => $t) {
            $imported[$t['plural']] = (int) db_val("SELECT COUNT(*) FROM {$t['table']} WHERE import_key IS NOT NULL");
        }
        $bundled = is_file(cms_import_bundle_path());
        $pv = $_SESSION['cms_import_preview'] ?? null;
        ?>
        <div class="status-list">
          <?php foreach ($imported as $label => $n): ?>
          <div><span class="row"><?= e($label) ?></span><strong><?= $n ? $n . ' imported' : 'Not imported yet' ?></strong></div>
          <?php endforeach; ?>
        </div>
        <?php if ($pv): $r = $pv['report']; ?>
        <div class="note-box" role="status"><?= icon('info') ?><div>
          <strong><?= e(cms_import_summary($r)) ?></strong>
          <?php if ($r['dry_run']): ?><br><span class="small">Source: <?= e($pv['source']) ?><?= !empty($pv['generated_at']) ? ', extracted ' . e(substr($pv['generated_at'], 0, 10)) : '' ?>. Nothing has been changed yet.</span><?php endif; ?>
        </div></div>
        <table class="table">
          <thead><tr><th>Module</th><th><?= $r['dry_run'] ? 'Will be added' : 'Added' ?></th><th>Already in the WMS</th></tr></thead>
          <tbody>
          <?php foreach (content_types() as $key => $t): ?>
            <tr><td><?= e($t['plural']) ?></td>
              <td><?= e(implode(', ', array_map(static fn($x) => $x[0] . ($x[1] !== 'published' ? ' (as draft)' : ''), $r['created'][$key] ?? []))) ?: '<span class="muted">None</span>' ?></td>
              <td><?= count($r['skipped'][$key] ?? []) ?></td></tr>
          <?php endforeach; ?>
            <tr><td>Media Library</td><td><?= (int) $r['media']['added'] ?> files</td><td><?= (int) $r['media']['existing'] ?></td></tr>
            <?php if ($r['categories'] || $r['settings']): ?>
            <tr><td>Categories and settings</td><td><?= e(implode(', ', array_merge($r['categories'], array_map(static fn($k) => 'setting ' . $k, $r['settings'])))) ?></td><td></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
        <?php if ($r['media']['missing'] || $r['warnings']): ?>
        <ul class="small">
          <?php foreach ($r['warnings'] as $w): ?><li><?= e($w) ?></li><?php endforeach; ?>
          <?php foreach ($r['media']['missing'] as $m): ?><li>Media file not found on the server: <?= e($m) ?></li><?php endforeach; ?>
        </ul>
        <?php endif; ?>
        <?php endif; ?>
        <form method="post" action="<?= e(url('settings/action')) ?>" enctype="multipart/form-data" class="stack">
          <?= csrf_field() ?>
          <input type="hidden" name="section" value="import">
          <?php if (!$bundled): ?>
          <?= field('Content file', 'import_file', '', ['type' => 'file', 'attrs' => ' accept=".json,application/json"', 'help' => 'The website-content.json file from migrations/cms/content in the repository. It was not found on the server.']) ?>
          <?php endif; ?>
          <div class="row">
            <button type="submit" name="mode" value="preview" class="btn btn-secondary"><?= icon('eye') ?><span>Preview import</span></button>
            <?php if ($pv && $pv['report']['dry_run'] && array_sum(array_map('count', $pv['report']['created'])) + $pv['report']['media']['added'] > 0): ?>
            <button type="submit" name="mode" value="apply" class="btn btn-primary"><?= icon('download') ?><span>Import now</span></button>
            <?php endif; ?>
          </div>
        </form>
      </div>
      <?php endif; ?>
    </section>
  </div>
</div>
<?php cms_footer();

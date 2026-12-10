<?php
/**
 * Zoho Sites → CMS blog migration and the website's blog source switch (Super Admin only).
 * Nothing on Zoho Sites is changed. Switching back to Zoho is the rollback.
 */
require __DIR__ . '/../includes/bootstrap.php';
require_once CMS_ROOT . '/includes/blog-migration.php';
cms_require_login();
if (!cms_is_super_admin()) {
    cms_forbidden();
}

if (is_post()) {
    require_post_csrf();
    $do = (string) ($_POST['do'] ?? '');
    if ($do === 'run' || $do === 'dry') {
        @set_time_limit(900);
        try {
            $rep = blog_migration_run([
                'dry' => $do === 'dry',
                'images' => empty($_POST['no_images']),
                'update' => !empty($_POST['update']),
                'allow_incomplete' => !empty($_POST['allow_incomplete']),
            ]);
            $s = $rep['summary'];
            flash(($do === 'dry' ? 'Dry run finished, nothing was changed. ' : 'Migration finished. ')
                . sprintf('%d %s, %d updated, %d skipped, %d incomplete, %d failed. See the report below.', $s['imported'], $do === 'dry' ? 'would be imported' : 'imported', $s['updated'], $s['skipped'], $s['incomplete'], $s['failed']),
                $s['failed'] || $s['incomplete'] ? 'error' : 'success');
        } catch (Throwable $e) {
            flash($e->getMessage(), 'error');
        }
        redirect(url('blogs/migration'));
    }
    if ($do === 'source') {
        $to = (string) ($_POST['source'] ?? '');
        if (!isset(BLOG_SOURCES[$to])) {
            redirect(url('blogs/migration'));
        }
        if ($to === 'cms') {
            $published = (int) db_val("SELECT COUNT(*) FROM cms_blogs WHERE status = 'published'");
            if ($published === 0) {
                flash('There are no published articles in the CMS yet. Migrate the Zoho articles first.', 'error');
                redirect(url('blogs/migration'));
            }
            if (($_POST['confirm'] ?? '') !== 'SWITCH') {
                flash('Type SWITCH to confirm.', 'error');
                redirect(url('blogs/migration'));
            }
        }
        db_exec('INSERT INTO cms_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)', ['blog_source', $to]);
        activity_log('edited', 'blog', null, $to === 'cms' ? 'Switched the website blog to the CMS articles' : 'Switched the website blog back to Zoho Sites (rollback)');
        flash($to === 'cms'
            ? 'The website blog now shows the CMS articles. Zoho Sites is untouched; switch back here at any time.'
            : 'The website blog shows the Zoho Sites feed again, as before. CMS articles are kept.');
        redirect(url('blogs/migration'));
    }
    redirect(url('blogs/migration'));
}

$source = blog_source();
$forced = cms_private_config()['blog_source'] ?? null;
$report = blog_migration_last_report();
$zohoCount = blog_tables_ready() ? (int) db_val("SELECT COUNT(*) FROM cms_blogs WHERE import_key LIKE 'zoho:%' AND status <> 'deleted'") : 0;
$publishedCount = (int) db_val("SELECT COUNT(*) FROM cms_blogs WHERE status = 'published'");

cms_header(['title' => 'Zoho blog migration', 'section' => 'blogs', 'crumbs' => [['Blogs', url('blogs/index')], ['Zoho migration', null]]]);
echo page_head('Zoho Sites migration', 'Copy the Zoho Sites articles into the CMS, check the report, then switch the website blog to the CMS. Zoho Sites itself is never changed.',
    btn('All blogs', ['icon' => 'chevron-left', 'href' => url('blogs/index')]));
if (!blog_tables_ready()) {
    echo '<div class="alert alert-error" role="alert">' . icon('alert') . '<span>The blog tables are missing. Run <code>migrations/cms/20261210_01_blog_native.mysql.sql</code> first.</span></div>';
    cms_footer();
    exit;
}
$statusBadge = static fn(string $s): string => '<span class="badge ' . e([
    'imported' => 'badge-published', 'updated' => 'badge-published', 'would import' => 'badge-draft', 'skipped' => 'badge-archived', 'incomplete' => 'badge-pending', 'failed' => 'badge-deleted',
][$s] ?? 'badge-archived') . '">' . e(ucfirst($s)) . '</span>';
?>
<div class="grid grid-2" style="gap:16px;margin-bottom:16px;align-items:start">
<section class="card">
  <header class="card-h"><div><h2>1. Migrate articles</h2><p>Reads the Zoho Sites blog feed, each article page and the listing pages. Articles already migrated are skipped, so this can be run again safely.</p></div></header>
  <form method="post" action="<?= e(url('blogs/migration')) ?>" class="card-b stack">
    <?= csrf_field() ?>
    <label class="check-row"><input type="checkbox" class="check" name="no_images" value="1"> Do not download images (keep Zoho image addresses)</label>
    <label class="check-row"><input type="checkbox" class="check" name="update" value="1"> Refresh migrated articles that nobody has edited in the CMS</label>
    <label class="check-row"><input type="checkbox" class="check" name="allow_incomplete" value="1"> Also save incomplete articles, as drafts (never published)</label>
    <p class="muted small">Back up the database before the first real run. <?= $zohoCount ?> migrated article<?= $zohoCount === 1 ? '' : 's' ?> in the CMS now.</p>
    <div class="row" style="gap:8px">
      <?= btn('Dry run', ['icon' => 'search', 'type' => 'submit', 'attrs' => ' name="do" value="dry"']) ?>
      <?= btn('Migrate now', ['variant' => 'primary', 'icon' => 'download', 'type' => 'submit', 'attrs' => ' name="do" value="run" data-confirm="publish" data-confirm-title="Migrate the Zoho articles?" data-confirm-body="Complete articles are saved as published CMS articles with their Zoho slugs. The website keeps using Zoho until you switch the source." data-confirm-ok="Migrate"']) ?>
    </div>
  </form>
</section>
<section class="card">
  <header class="card-h"><div><h2>2. Website blog source</h2><p>Now: <strong><?= e(BLOG_SOURCES[$source]) ?></strong><?= $forced ? ' (fixed in the private configuration file)' : '' ?>.</p></div></header>
  <div class="card-b stack">
    <?php if ($source === 'zoho'): ?>
      <p>After the report shows every article as migrated and you have checked them in Preview, switch the website to the CMS. Old article addresses keep working.</p>
      <form method="post" action="<?= e(url('blogs/migration')) ?>" class="row" style="gap:8px;align-items:flex-end">
        <?= csrf_field() ?><input type="hidden" name="do" value="source"><input type="hidden" name="source" value="cms">
        <label class="field" style="margin:0"><span class="label">Type SWITCH to confirm</span><input class="input" name="confirm" autocomplete="off" pattern="SWITCH" required <?= $forced || !$publishedCount ? 'disabled' : '' ?>></label>
        <?= btn('Use CMS articles', ['variant' => 'primary', 'icon' => 'check', 'type' => 'submit', 'attrs' => $forced || !$publishedCount ? ' disabled' : '']) ?>
      </form>
      <?php if (!$publishedCount): ?><p class="muted small">No published CMS articles yet.</p><?php endif; ?>
    <?php else: ?>
      <p>The website shows the CMS articles. Switching back (rollback) shows the Zoho Sites feed again, exactly as before. CMS articles are kept.</p>
      <form method="post" action="<?= e(url('blogs/migration')) ?>">
        <?= csrf_field() ?><input type="hidden" name="do" value="source"><input type="hidden" name="source" value="zoho">
        <?= btn('Switch back to Zoho Sites', ['icon' => 'restore', 'type' => 'submit', 'attrs' => ($forced ? ' disabled' : '') . ' data-confirm="hide" data-confirm-title="Switch back to Zoho Sites?" data-confirm-body="The website blog will show the Zoho Sites feed again. Articles written only in the CMS will not be shown." data-confirm-ok="Switch back"']) ?>
      </form>
    <?php endif; ?>
  </div>
</section>
</div>

<section class="card">
  <header class="card-h"><div><h2>Last report</h2><p><?= $report ? e(($report['dry_run'] ? 'Dry run' : 'Migration') . ' on ' . date('j M Y, H:i', strtotime($report['started_at']))) : 'No migration has been run yet.' ?></p></div></header>
  <?php if ($report): $s = $report['summary']; ?>
  <div class="card-b">
    <p>Feed: <?= (int) $s['feed'] ?> article<?= $s['feed'] == 1 ? '' : 's' ?>. Listing pages: <?= (int) $s['listing'] ?> link<?= $s['listing'] == 1 ? '' : 's' ?>.
      <?= $s['not_in_feed'] ? 'Not in the feed: ' . e(implode(', ', $s['not_in_feed'])) . '.' : '' ?>
      Imported <?= (int) $s['imported'] ?>, updated <?= (int) $s['updated'] ?>, skipped <?= (int) $s['skipped'] ?>, incomplete <?= (int) $s['incomplete'] ?>, failed <?= (int) $s['failed'] ?>.
      Images saved locally <?= (int) $s['images_local'] ?>, not saved <?= (int) $s['images_failed'] ?>. Comments <?= (int) $s['comments'] ?>, replies <?= (int) $s['replies'] ?>.</p>
    <?php if (!empty($s['orphan_comment_slugs'])): ?>
      <div class="alert alert-info" role="alert"><?= icon('alert') ?><span>Comments exist for articles that are not in the CMS: <?= e(implode(', ', array_map(static fn($k, $v) => $k . ' (' . $v . ')', array_keys($s['orphan_comment_slugs']), $s['orphan_comment_slugs']))) ?>. They stay in the database but will not be shown after the switch.</span></div>
    <?php endif; ?>
    <?php foreach ($report['errors'] ?? [] as $err): ?><div class="alert alert-error"><?= icon('alert') ?><span><?= e($err) ?></span></div><?php endforeach; ?>
  </div>
  <div class="table-wrap"><table class="table migr-table">
    <thead><tr><th>Article</th><th>Status</th><th>Words (Zoho → CMS)</th><th>Images</th><th>Comments</th><th>Missing / notes</th></tr></thead>
    <tbody>
    <?php foreach ($report['posts'] as $p): $okImgs = count(array_filter($p['images'], static fn($i) => $i['ok'])); ?>
      <tr>
        <td><strong><?= e($p['title'] ?: '(no title)') ?></strong><small class="muted" style="display:block"><?= e($p['slug']) ?></small>
          <?php if ($p['cms_id']): ?><a class="small" href="<?= e(url('blogs/edit', ['id' => $p['cms_id']])) ?>">Open in editor</a><?php endif; ?></td>
        <td data-label="Status"><?= $statusBadge((string) $p['status']) ?></td>
        <td data-label="Words"><?= (int) $p['words_source'] ?> → <?= (int) $p['words_cms'] ?></td>
        <td data-label="Images"><?= $okImgs ?>/<?= count($p['images']) ?></td>
        <td data-label="Comments"><?= (int) $p['comments'] ?><?= $p['replies'] ? ' + ' . (int) $p['replies'] . ' replies' : '' ?></td>
        <td data-label="Notes" class="small">
          <?php foreach ($p['missing'] as $m): ?><div style="color:var(--danger,#b42318)"><strong>Missing:</strong> <?= e($m) ?></div><?php endforeach; ?>
          <?php foreach ($p['notes'] as $n): ?><div><?= e($n) ?></div><?php endforeach; ?>
          <?php foreach ($p['images'] as $i): if (!$i['ok']): ?><div class="muted">Image not saved: <?= e($i['src']) ?> (<?= e($i['note']) ?>)</div><?php endif; endforeach; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php endif; ?>
</section>
<?php
cms_footer();

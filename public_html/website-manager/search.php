<?php
require __DIR__ . '/includes/bootstrap.php';
cms_require_login();
$q = trim(q('q'));
$results = [];
if (mb_strlen($q) >= 2) {
    $like = '%' . str_replace(['\\', '%', '_'], ['\\\\', '\\%', '\\_'], $q) . '%';
    foreach (content_types() as $key => $t) {
        if (!can($t['module'], 'view')) {
            continue;
        }
        foreach (db_all("SELECT id, title, status FROM {$t['table']} WHERE status <> 'deleted' AND (title LIKE ? OR slug LIKE ? OR draft_data LIKE ?) ORDER BY updated_at DESC LIMIT 25", [$like, $like, $like]) as $r) {
            $results[] = [$t['label'], $r['title'], url($t['module'] . '/edit', ['id' => $r['id']]), $r['status']];
        }
    }
    if (can('media', 'view')) {
        foreach (db_all('SELECT title, original_name, path FROM cms_media WHERE title LIKE ? OR original_name LIKE ? OR path LIKE ? LIMIT 25', [$like, $like, $like]) as $r) {
            $results[] = ['Media', $r['title'] ?: $r['original_name'], url('media/index'), ''];
        }
    }
}
cms_header(['title' => 'Search', 'section' => '', 'crumbs' => [['Search', null]]]);
echo page_head($q === '' ? 'Search' : 'Results for “' . $q . '”', $q === '' ? 'Search products, solutions, blogs, downloads, testimonials and media.' : count($results) . ' item(s) found across all modules.');
?>
<section class="card">
  <?php if (!$results): ?><div class="card-b muted"><?= mb_strlen($q) < 2 ? 'Type at least two characters.' : 'No content matches your search.' ?></div><?php endif; ?>
  <ul class="list">
    <?php foreach ($results as [$type, $name, $href, $status]): ?>
      <li><span class="chip"><?= e($type) ?></span><a class="grow" href="<?= e($href) ?>"><strong><?= e($name) ?></strong></a><?= $status !== '' ? status_badge($status) : '' ?></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php cms_footer();

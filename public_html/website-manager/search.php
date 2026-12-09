<?php
require __DIR__ . '/includes/bootstrap.php';
cms_require_login();
$q = trim(q('q'));
$results = [];
if ($q !== '') {
    $needle = mb_strtolower($q);
    $add = static function (string $type, string $name, string $href, string $status) use (&$results, $needle): void {
        if (str_contains(mb_strtolower($name), $needle)) {
            $results[] = [$type, $name, $href, $status];
        }
    };
    foreach (demo_products() as $r) { $add('Product', $r['name'], url('products/edit', ['id' => $r['id']]), $r['status']); }
    foreach (demo_solutions() as $r) { $add('Solution', $r['name'], url('solutions/edit', ['id' => $r['id']]), $r['status']); }
    foreach (demo_blogs() as $r) { $add('Blog', $r['title'], $r['source'] === 'local' ? url('blogs/edit', ['id' => $r['id']]) : $r['url'], $r['status']); }
    foreach (demo_downloads() as $r) { $add('Download', $r['title'], url('downloads/edit', ['id' => $r['id']]), $r['status']); }
    foreach (demo_testimonials() as $r) { $add('Testimonial', $r['name'], url('reviews/edit', ['id' => $r['id']]), $r['status']); }
    foreach (demo_media() as $r) { $add('Media', $r['name'], url('media/index'), 'published'); }
}
cms_header(['title' => 'Search', 'section' => '', 'crumbs' => [['Search', null]]]);
echo page_head($q === '' ? 'Search' : 'Results for “' . $q . '”', count($results) . ' item(s) found across all modules.');
?>
<section class="card">
  <?php if (!$results): ?><div class="card-b muted">No content matches your search.</div><?php endif; ?>
  <ul class="list">
    <?php foreach ($results as [$type, $name, $href, $status]): ?>
      <li><span class="chip"><?= e($type) ?></span><a class="grow" href="<?= e($href) ?>"><strong><?= e($name) ?></strong></a><?= status_badge($status) ?></li>
    <?php endforeach; ?>
  </ul>
</section>
<?php cms_footer();

<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('blogs', 'view');
$commentCounts = [];
if (cms_table_exists('blog_comments')) {
    foreach (db_all("SELECT article_slug, COUNT(*) n, SUM(status = 'pending') p FROM blog_comments WHERE parent_id IS NULL GROUP BY article_slug") as $c) {
        $commentCounts[$c['article_slug']] = [(int) $c['n'], (int) $c['p']];
    }
}
cms_header(['title' => 'Blogs', 'section' => 'blogs', 'crumbs' => [['Website content', null], ['Blogs', null]]]);
echo page_head('Blogs Management', 'Articles on the Blogs page. FineDots CMS posts are edited here; Zoho Sites posts are edited in Zoho and only listed here.',
    btn('Comments', ['icon' => 'message', 'href' => url('blogs/comments')])
    . btn('Open Zoho Sites', ['icon' => 'external', 'href' => 'https://finedots.zohosites.in/blogs', 'external' => true])
    . (can('blogs', 'edit') ? btn('Manage categories', ['icon' => 'tag', 'attrs' => 'data-modal-open="modal-categories"']) : '')
    . (can('blogs', 'create') ? btn('Create blog', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('blogs/edit')]) : ''));
content_listing('blog', [
    'Author' => static fn($r, $d) => e(dv($d, 'author_name')) ?: '<span class="muted">—</span>',
    'Publish date' => static fn($r, $d) => dv($d, 'publish_date') !== '' ? e(fmt_date(dv($d, 'publish_date'))) : '<span class="muted">On publish</span>',
    'Comments' => static function ($r, $d) use ($commentCounts) {
        [$n, $p] = $commentCounts[$r['slug']] ?? [0, 0];
        return $n ? '<a href="' . e(url('blogs/comments', ['article' => $r['slug']])) . '">' . $n . ($p ? ' <span class="badge badge-pending"><span class="dot"></span>' . $p . ' pending</span>' : '') . '</a>' : '<span class="muted">0</span>';
    },
]);
$zoho = cms_zoho_feed();
?>
<section class="card" style="margin-top:16px" id="zoho">
  <header class="card-h"><div><h2>Zoho Sites posts <?= source_badge('zoho') ?></h2><p>Read from the public Zoho feed, exactly as the Blogs page shows them. Edit or remove these posts in Zoho Sites; they are never changed from the CMS.</p></div>
    <form method="post" action="<?= e(url('integrations/action')) ?>" class="inline-form"><?= csrf_field() ?><input type="hidden" name="do" value="refresh"><input type="hidden" name="service" value="zoho"><input type="hidden" name="back" value="<?= e(url('blogs/index') . '#zoho') ?>"><?= btn('Refresh feed', ['size' => 'sm', 'icon' => 'restore', 'type' => 'submit']) ?></form>
  </header>
  <?php if (!$zoho['ok']): ?>
    <div class="card-b"><div class="alert alert-error" role="alert"><?= icon('alert') ?><span><?= e($zoho['error']) ?><?= $zoho['stale'] ? ' Showing the posts from the last successful read.' : '' ?></span></div></div>
  <?php endif; ?>
  <?php if ($zoho['posts']): ?>
  <div class="table-wrap"><table class="table table-cards">
    <thead><tr><th>Post</th><th>Author</th><th>Published</th><th>Comments</th><th class="col-actions"><span class="sr-only">Links</span></th></tr></thead>
    <tbody>
    <?php foreach ($zoho['posts'] as $p): [$n, $pend] = $commentCounts[$p['slug']] ?? [0, 0]; ?>
      <tr>
        <td><span class="cell-main"><?= preg_match('#^https://#', (string) $p['image']) ? '<img class="thumb" src="' . e($p['image']) . '" alt="" loading="lazy" width="48" height="36" referrerpolicy="no-referrer">' : thumb('') ?><span><strong><?= e($p['title']) ?></strong><small class="nowrap">blogs/post.php?slug=<?= e($p['slug']) ?></small></span></span></td>
        <td data-label="Author"><?= e($p['author']) ?: '<span class="muted">—</span>' ?></td>
        <td data-label="Published" class="nowrap"><?= $p['timestamp'] ? e(fmt_date(date('Y-m-d H:i:s', (int) $p['timestamp']))) : '<span class="muted">—</span>' ?></td>
        <td data-label="Comments"><?= $n ? '<a href="' . e(url('blogs/comments', ['article' => $p['slug']])) . '">' . $n . ($pend ? ' <span class="badge badge-pending"><span class="dot"></span>' . $pend . ' pending</span>' : '') . '</a>' : '<span class="muted">0</span>' ?></td>
        <td class="col-actions nowrap">
          <?= btn('View', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'eye', 'href' => site_url('blogs/post.php?slug=' . rawurlencode($p['slug'])), 'external' => true]) ?>
          <?php if (preg_match('#^https://#', (string) $p['link'])): ?><?= btn('Open in Zoho', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'external', 'href' => $p['link'], 'external' => true]) ?><?php endif; ?>
        </td>
      </tr>
    <?php endforeach; ?>
    </tbody>
  </table></div>
  <?php elseif ($zoho['ok']): ?>
    <div class="empty"><?= icon('file') ?><strong>No posts in the Zoho feed</strong><p class="muted">The feed answered but lists no posts.</p></div>
  <?php endif; ?>
  <div class="card-f small muted">Feed: <?= e(ZOHO_BLOG_FEED_URL) ?> · checked <?= e(fmt_date(date('Y-m-d H:i:s', (int) $zoho['at']))) ?>. The list is kept for 10 minutes.</div>
</section>
<?php
echo category_modal('blog');
cms_footer();

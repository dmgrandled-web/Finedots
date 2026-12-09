<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$isNew = q('new') === '1';
$id = (int) q('id', '1');
$blog = null;
foreach (demo_blogs() as $b) {
    if ($b['id'] === $id && $b['source'] === 'local') {
        $blog = $b;
    }
}
if ($isNew || !$blog) {
    $blog = ['id' => 0, 'title' => '', 'author' => cms_user()['name'], 'category' => 'Industry Insights', 'tags' => [], 'published' => '', 'updated' => '', 'status' => 'draft', 'cover' => '', 'url' => ''];
    $isNew = true;
}
$slug = $blog['url'] !== '' ? basename($blog['url']) : '';
cms_header(['title' => $isNew ? 'Create blog' : 'Edit blog', 'section' => 'blogs', 'crumbs' => [['Blogs', url('blogs/index')], [$isNew ? 'New blog' : 'Edit', null]]]);
echo page_head($isNew ? 'Create blog' : 'Edit blog', $isNew ? 'Drafts stay private until you publish.' : $blog['title']);
echo demo_note('Demo editor. Article content is imported from the existing blog pages in Phase 3. Nothing is saved.');
$body = $isNew ? '<p></p>' : '<h2>' . e($blog['title']) . '</h2><p>Article body is imported from the existing page in Phase 3. This paragraph is demo text so you can try the editor: headings, lists, links, images, tables, quotes and alignment.</p><blockquote>Quotes are styled with the FineDots red accent.</blockquote>';
?>
<form class="editor editor-form" method="post" action="#" novalidate>
  <?= csrf_field() ?>
  <div class="editor-main">
    <section class="card"><div class="card-b form-grid">
      <?= field('Blog title', 'title', $blog['title'], ['required' => true, 'wide' => true, 'attrs' => ' data-slug-source']) ?>
      <?= field('Short excerpt', 'excerpt', '', ['type' => 'textarea', 'rows' => 2, 'wide' => true, 'counter' => 220, 'help' => 'Shown on the Blogs page card.']) ?>
    </div></section>
    <section class="card">
      <header class="card-h"><h2>Article</h2></header>
      <div class="card-b"><?= rich_editor('content', $body) ?></div>
    </section>
    <?= section_card('Details',
        media_field('Featured image', $blog['cover'])
        . field('Author name', 'author', $blog['author'], ['required' => true])
        . field('Publication date', 'published_at', $blog['published'], ['type' => 'date'])
        . media_field('Author image', '')
        . field('Category', 'category', $blog['category'], ['type' => 'select', 'options' => ['Industry Insights', 'Applications', 'Buying Guides', 'Company News']])
        . field('Tags', 'tags', implode(', ', $blog['tags']), ['placeholder' => 'Comma separated, e.g. LED video walls, Retail'])
    ) ?>
    <?= seo_section($blog['title'] !== '' ? $blog['title'] . ' | FineDots Blog' : '', '', $slug, '/blogs/') ?>
  </div>
  <?= editor_sidebar($blog['status'], $isNew ? '' : $blog['url'], $blog['updated'], $blog['author'], ['Blogs page', 'Article page', 'XML sitemap']) ?>
</form>
<?php cms_footer();

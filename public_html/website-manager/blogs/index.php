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
echo note_box('Zoho Sites posts are read from the Zoho feed in Phase 5 and will appear in this list as read-only rows. They are never edited or deleted from the CMS.', 'Zoho posts:');
content_listing('blog', [
    'Author' => static fn($r, $d) => e(dv($d, 'author_name')) ?: '<span class="muted">—</span>',
    'Publish date' => static fn($r, $d) => dv($d, 'publish_date') !== '' ? e(fmt_date(dv($d, 'publish_date'))) : '<span class="muted">On publish</span>',
    'Comments' => static function ($r, $d) use ($commentCounts) {
        [$n, $p] = $commentCounts[$r['slug']] ?? [0, 0];
        return $n ? '<a href="' . e(url('blogs/comments', ['article' => $r['slug']])) . '">' . $n . ($p ? ' <span class="badge badge-pending"><span class="dot"></span>' . $p . ' pending</span>' : '') . '</a>' : '<span class="muted">0</span>';
    },
]);
echo category_modal('blog');
cms_footer();

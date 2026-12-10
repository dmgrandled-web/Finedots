<?php
/**
 * Moderation for the existing blog_comments table (shared with the public comment form).
 * The table's structure is never changed here; only rows are moderated.
 * Statuses: pending, approved, rejected (shown as “Hidden”). Times are stored in milliseconds.
 */
require __DIR__ . '/../includes/bootstrap.php';
$user = cms_require_login();
require_can('blogs', 'view');
$canModerate = can('blogs', 'edit');
$hasTable = cms_table_exists('blog_comments');

if (is_post()) {
    require_post_csrf();
    if (!$canModerate) {
        cms_forbidden();
    }
    $id = (int) ($_POST['id'] ?? 0);
    $do = (string) ($_POST['do'] ?? '');
    $back = cms_safe_next((string) ($_POST['back'] ?? ''));
    $c = $hasTable && $id > 0 ? db_one('SELECT id, article_slug, visitor_name, parent_id FROM blog_comments WHERE id = ?', [$id]) : null;
    if (!$c) {
        flash('That comment no longer exists.', 'error');
        redirect($back);
    }
    $now = (int) floor(microtime(true) * 1000);
    switch ($do) {
        case 'approve':
        case 'hide':
            $status = $do === 'approve' ? 'approved' : 'rejected';
            db_exec("UPDATE blog_comments SET status = ?, published_at = CASE WHEN ? = 'approved' THEN COALESCE(published_at, ?) ELSE NULL END, updated_at = ? WHERE id = ? AND parent_id IS NULL",
                [$status, $status, $now, $now, $id]);
            activity_log('comment', 'blog', null, ($do === 'approve' ? 'Approved' : 'Hid') . ' a comment by ' . $c['visitor_name'] . ' on /blogs/' . $c['article_slug']);
            flash($do === 'approve' ? 'Comment approved and visible on the article.' : 'Comment hidden from the article.');
            break;
        case 'reply':
            $text = clean_multiline((string) ($_POST['reply'] ?? ''), 5000);
            if ($text === '' || $c['parent_id'] !== null) {
                flash('Write a reply first.', 'error');
                break;
            }
            db_exec("INSERT INTO blog_comments (article_slug, visitor_name, visitor_email, comment_text, created_at, published_at, status, parent_id, admin_id)
                     VALUES (?, 'FineDots', NULL, ?, ?, ?, 'approved', ?, ?)", [$c['article_slug'], $text, $now, $now, $id, 'cms:' . $user['id']]);
            activity_log('comment', 'blog', null, 'Replied to a comment by ' . $c['visitor_name'] . ' on /blogs/' . $c['article_slug']);
            flash('Reply published.');
            break;
        case 'delete':
            db_tx(static function () use ($id) {
                db_exec('DELETE FROM blog_comments WHERE parent_id = ?', [$id]);
                db_exec('DELETE FROM blog_comments WHERE id = ?', [$id]);
            });
            activity_log('comment', 'blog', null, 'Deleted a comment by ' . $c['visitor_name'] . ' on /blogs/' . $c['article_slug']);
            flash('Comment deleted.');
            break;
        default:
            flash('Unknown action.', 'error');
    }
    redirect($back);
}

$filter = q('status');
$article = q('article');
$counts = ['' => 0, 'pending' => 0, 'approved' => 0, 'rejected' => 0];
$comments = $replies = $articles = [];
if ($hasTable) {
    foreach (db_all('SELECT status, COUNT(*) n FROM blog_comments WHERE parent_id IS NULL GROUP BY status') as $r) {
        $counts[$r['status']] = (int) $r['n'];
        $counts[''] += (int) $r['n'];
    }
    $articles = array_column(db_all('SELECT DISTINCT article_slug FROM blog_comments WHERE parent_id IS NULL ORDER BY article_slug'), 'article_slug');
    $where = ['parent_id IS NULL'];
    $params = [];
    if (in_array($filter, ['pending', 'approved', 'rejected'], true)) {
        $where[] = 'status = ?';
        $params[] = $filter;
    }
    if ($article !== '') {
        $where[] = 'article_slug = ?';
        $params[] = $article;
    }
    $comments = db_all('SELECT id, article_slug, visitor_name, visitor_email, comment_text, created_at, status FROM blog_comments WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC LIMIT 500', $params);
    if ($comments) {
        $ids = array_column($comments, 'id');
        foreach (db_all('SELECT id, parent_id, comment_text, created_at, admin_id FROM blog_comments WHERE parent_id IN (' . implode(',', array_map('intval', $ids)) . ') ORDER BY created_at', []) as $r) {
            $replies[$r['parent_id']][] = $r;
        }
    }
}
$titles = [];
foreach (db_all('SELECT slug, title FROM cms_blogs') as $b) {
    $titles[$b['slug']] = $b['title'];
}
$ms = static fn($v) => $v ? date('Y-m-d H:i', (int) floor(((int) $v) / 1000)) : '';

cms_header(['title' => 'Blog comments', 'section' => 'blogs', 'crumbs' => [['Blogs', url('blogs/index')], ['Comments', null]]]);
echo page_head('Blog comments', 'Moderate comments on FineDots CMS blog posts. Visitor email addresses are visible to administrators only and never shown publicly.');
if (!$hasTable) {
    echo note_box('The comments table has not been created on this database yet. It is created by the website the first time a visitor comment is posted.', 'No comments table.');
}
?>
<div class="tabs">
  <?php foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Hidden'] as $k => $l): ?>
    <a href="<?= e(url('blogs/comments', array_filter(['status' => $k, 'article' => $article]))) ?>" class="<?= $filter === $k ? 'is-active' : '' ?>"><?= e($l) ?> <span class="count"><?= (int) $counts[$k] ?></span></a>
  <?php endforeach; ?>
</div>
<section class="card">
  <form class="toolbar" method="get" action="<?= e(url('blogs/comments')) ?>">
    <?php if ($filter !== ''): ?><input type="hidden" name="status" value="<?= e($filter) ?>"><?php endif; ?>
    <select class="select select-sm" name="article" aria-label="Filter by article" data-autosubmit>
      <option value="">All articles</option>
      <?php foreach ($articles as $a): ?><option value="<?= e($a) ?>"<?= $a === $article ? ' selected' : '' ?>><?= e($titles[$a] ?? $a) ?></option><?php endforeach; ?>
    </select>
  </form>
  <?php foreach ($comments as $c): $id = (int) $c['id']; ?>
    <article class="comment">
      <span class="avatar"><?= e(mb_strtoupper(mb_substr($c['visitor_name'], 0, 1))) ?></span>
      <div class="grow">
        <div class="comment-head"><strong><?= e($c['visitor_name']) ?></strong><?= status_badge($c['status']) ?><small><?= e(fmt_date($ms($c['created_at']))) ?> · on <a href="<?= e(CMS_LIVE_SITE . '/blogs/' . $c['article_slug']) ?>" target="_blank" rel="noopener"><?= e($titles[$c['article_slug']] ?? $c['article_slug']) ?></a></small></div>
        <?php if (($c['visitor_email'] ?? '') !== '' && $canModerate): ?><small class="muted"><?= icon('lock', 'i-sm') ?> <?= e($c['visitor_email']) ?> (private)</small><?php endif; ?>
        <p><?= nl2br(e($c['comment_text'])) ?></p>
        <?php foreach ($replies[$id] ?? [] as $r): ?><div class="comment-reply"><strong>FineDots (admin reply)</strong> <small class="muted"><?= e(fmt_date($ms($r['created_at']))) ?></small><br><?= nl2br(e($r['comment_text'])) ?></div><?php endforeach; ?>
        <?php if ($canModerate): ?>
        <div class="row">
          <?php if ($c['status'] !== 'approved'): ?><?= btn('Approve', ['size' => 'sm', 'icon' => 'check', 'attrs' => 'data-comment="approve" data-id="' . $id . '"']) ?><?php endif; ?>
          <?php if ($c['status'] !== 'rejected'): ?><?= btn('Hide', ['size' => 'sm', 'icon' => 'eye-off', 'attrs' => 'data-comment="hide" data-id="' . $id . '"']) ?><?php endif; ?>
          <?= btn('Reply', ['size' => 'sm', 'icon' => 'reply', 'attrs' => 'data-modal-open="modal-reply-' . $id . '"']) ?>
          <?= btn('Delete', ['size' => 'sm', 'variant' => 'danger-ghost', 'icon' => 'trash', 'attrs' => 'data-comment="delete" data-id="' . $id . '" data-confirm="delete" data-confirm-title="Delete this comment?" data-confirm-body="The comment and any replies are removed from the article permanently. Use Hide if you may want it back." data-confirm-ok="Delete comment"']) ?>
        </div>
        <?php endif; ?>
      </div>
    </article>
    <?php if ($canModerate): ?>
    <div class="modal" id="modal-reply-<?= $id ?>" role="dialog" aria-modal="true" aria-labelledby="reply-title-<?= $id ?>" hidden>
      <form class="modal-box" method="post" action="<?= e(url('blogs/comments')) ?>">
        <?= csrf_field() ?><input type="hidden" name="do" value="reply"><input type="hidden" name="id" value="<?= $id ?>"><input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>">
        <div class="modal-head"><h2 id="reply-title-<?= $id ?>">Reply to <?= e($c['visitor_name']) ?></h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
        <p class="muted small" style="margin-bottom:10px">Replies are published immediately as <strong>FineDots</strong>.</p>
        <textarea class="input" name="reply" rows="4" maxlength="5000" required aria-label="Reply"></textarea>
        <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Post reply', ['variant' => 'primary', 'icon' => 'send', 'type' => 'submit']) ?></div>
      </form>
    </div>
    <?php endif; ?>
  <?php endforeach; ?>
  <?php if (!$comments): ?><div class="empty"><?= icon('message') ?><strong>No comments in this view</strong></div><?php endif; ?>
</section>
<form method="post" action="<?= e(url('blogs/comments')) ?>" id="comment-form" hidden><?= csrf_field() ?><input type="hidden" name="do"><input type="hidden" name="id"><input type="hidden" name="back" value="<?= e($_SERVER['REQUEST_URI'] ?? '') ?>"></form>
<?php cms_footer();

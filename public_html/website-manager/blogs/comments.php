<?php
require __DIR__ . '/../includes/bootstrap.php';
$user = cms_require_login();
$filter = q('status');
$comments = demo_comments();
$all = $comments;
if ($filter !== '') {
    $comments = array_values(array_filter($comments, static fn($c) => $c['status'] === $filter));
}
cms_header(['title' => 'Blog comments', 'section' => 'blogs', 'crumbs' => [['Blogs', url('blogs/index')], ['Comments', null]]]);
echo page_head('Blog comments', 'Moderate comments on FineDots CMS blog posts. Visitor email addresses are visible to administrators only and never shown publicly.');
echo demo_note('Demo comments. Phase 2 connects this screen to the existing blog_comments table without changing how the public comment form works.');
?>
<div class="tabs">
  <?php foreach (['' => 'All', 'pending' => 'Pending', 'approved' => 'Approved', 'hidden' => 'Hidden'] as $k => $l): ?>
    <a href="<?= e(url('blogs/comments', $k ? ['status' => $k] : [])) ?>" class="<?= $filter === $k ? 'is-active' : '' ?>"><?= e($l) ?> <span class="count"><?= $k === '' ? count($all) : count(array_filter($all, static fn($c) => $c['status'] === $k)) ?></span></a>
  <?php endforeach; ?>
</div>
<section class="card">
  <div class="toolbar">
    <select class="select select-sm" aria-label="Filter by article"><option>All articles</option><?php foreach (array_unique(array_column($all, 'blog')) as $b): ?><option><?= e($b) ?></option><?php endforeach; ?></select>
  </div>
  <?php foreach ($comments as $c): ?>
    <article class="comment">
      <span class="avatar"><?= e(mb_substr($c['name'], 0, 1)) ?></span>
      <div class="grow">
        <div class="comment-head"><strong><?= e($c['name']) ?></strong><?= status_badge($c['status']) ?><small><?= e(fmt_date($c['date'])) ?> · on <?= e($c['blog']) ?></small></div>
        <?php if ($c['email'] !== ''): ?><small class="muted"><?= icon('lock', 'i-sm') ?> <?= e($c['email']) ?> (private)</small><?php endif; ?>
        <p><?= e($c['text']) ?></p>
        <?php if (!empty($c['reply'])): ?><div class="comment-reply"><strong>FineDots (admin reply)</strong><br><?= e($c['reply']) ?></div><?php endif; ?>
        <div class="row">
          <?php if ($c['status'] !== 'approved'): ?><?= btn('Approve', ['size' => 'sm', 'icon' => 'check', 'attrs' => demo_attr('Approve comment')]) ?><?php endif; ?>
          <?php if ($c['status'] !== 'hidden'): ?><?= btn('Hide', ['size' => 'sm', 'icon' => 'eye-off', 'attrs' => demo_attr('Hide comment')]) ?><?php endif; ?>
          <?= btn('Reply', ['size' => 'sm', 'icon' => 'reply', 'attrs' => 'data-modal-open="modal-reply"']) ?>
          <?= btn('Delete', ['size' => 'sm', 'variant' => 'danger-ghost', 'icon' => 'trash', 'attrs' => 'data-confirm="delete" data-confirm-title="Delete this comment?" data-confirm-body="The comment is hidden from the article and kept in the Recycle Bin for 30 days." data-confirm-ok="Delete comment"']) ?>
        </div>
      </div>
    </article>
  <?php endforeach; ?>
  <?php if (!$comments): ?><div class="card-b muted">No comments in this view.</div><?php endif; ?>
</section>
<div class="modal" id="modal-reply" role="dialog" aria-modal="true" aria-labelledby="reply-title" hidden>
  <div class="modal-box">
    <div class="modal-head"><h2 id="reply-title">Reply as administrator</h2><button type="button" class="btn btn-ghost btn-icon" data-modal-close aria-label="Close"><?= icon('x') ?></button></div>
    <p class="muted small" style="margin-bottom:10px">Your reply is published under your admin profile: <strong><?= e($user['name']) ?></strong>.</p>
    <textarea class="input" rows="4" aria-label="Reply"></textarea>
    <div class="modal-actions"><button type="button" class="btn btn-secondary" data-modal-close>Cancel</button><?= btn('Post reply', ['variant' => 'primary', 'icon' => 'send', 'attrs' => demo_attr('Post reply')]) ?></div>
  </div>
</div>
<?php cms_footer();

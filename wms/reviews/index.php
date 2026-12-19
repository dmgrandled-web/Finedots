<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('reviews', 'view');
$stars = static function (int $n): string {
    $o = '<span class="stars" aria-label="' . $n . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        $o .= icon('star-fill', $i <= $n ? '' : 'off');
    }
    return $o . '</span>';
};
$counts = content_counts('review');
cms_header(['title' => 'Google Reviews', 'section' => 'reviews', 'crumbs' => [['Website content', null], ['Reviews', null]]]);
echo page_head('Reviews & Testimonials', 'Website testimonials shown in the CLIENT TRUST section, and your Google Business Profile reviews.',
    btn('Open Google Business Profile', ['icon' => 'external', 'href' => 'https://business.google.com/', 'external' => true])
    . (can('reviews', 'create') ? btn('Add testimonial', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('reviews/edit')]) : ''));
?>
<div class="tabs" data-tabs data-hash role="tablist">
  <button type="button" role="tab" class="is-active" data-tab="tab-testimonials" aria-selected="true">Website testimonials <span class="count"><?= (int) $counts['all'] ?></span></button>
  <button type="button" role="tab" data-tab="tab-google" aria-selected="false">Google Business Profile</button>
</div>

<div class="tab-panel is-active" id="tab-testimonials">
  <?= note_box('Only add genuine customer testimonials. They are shown as website testimonials, never labelled as verified Google reviews.') ?>
  <?php content_listing('review', [
      'Rating' => static fn($r, $d) => $stars((int) ($d['rating'] ?? 5)),
      'Review' => static fn($r, $d) => '<span class="review-text">' . e(review_text_plain($d)) . '</span>',
  ], false); ?>
</div>

<div class="tab-panel" id="tab-google">
<?php
$gbpProblem = cms_gbp_problem();
$gbp = null;
$gbpError = '';
if ($gbpProblem === '') {
    try {
        $gbp = cms_gbp_reviews();
    } catch (CmsIntegrationError $e) {
        $gbpError = $e->getMessage();
    }
}
$backGoogle = url('reviews/index') . '#tab-google';
$hidden = static fn(string $do, string $review = ''): string => csrf_field() . '<input type="hidden" name="do" value="' . e($do) . '"><input type="hidden" name="back" value="' . e($backGoogle) . '">' . ($review !== '' ? '<input type="hidden" name="review" value="' . e($review) . '">' : '');
?>
<?php if (!$gbp): ?>
  <div class="not-connected">
    <span class="stat-ico"><?= icon($gbpError !== '' ? 'alert' : 'star') ?></span>
    <div class="grow"><strong><?= $gbpError !== '' ? 'Google reviews could not be read' : 'Google Business Profile is not connected' ?></strong><p><?= e($gbpError !== '' ? $gbpError : $gbpProblem) ?> Original customer reviews can never be edited or deleted from the WMS.</p></div>
    <?= btn('Connection settings', ['icon' => 'settings', 'href' => url('settings/index') . '#integrations']) ?>
    <?= btn('Open Google Business Profile', ['variant' => 'primary', 'icon' => 'external', 'href' => 'https://business.google.com/', 'external' => true]) ?>
  </div>
  <section class="card">
    <header class="card-h"><div><h2>What becomes available when connected</h2><p>The earlier Google Places integration was reverted and is not restored here.</p></div></header>
    <div class="card-b grid grid-3">
      <div class="role-card"><strong><?= icon('eye') ?>View reviews</strong><p>Customer name, star rating, review text and date, read directly from Google.</p></div>
      <div class="role-card"><strong><?= icon('reply') ?>Reply as owner</strong><p>Post, edit or remove the business-owner reply on a review.</p></div>
      <div class="role-card"><strong><?= icon('shield') ?>Read-only originals</strong><p>The customer's review itself cannot be changed or removed from here.</p></div>
    </div>
    <div class="card-f small muted">The CLIENT TRUST section on the homepage keeps working from website testimonials whether or not Google is connected.</div>
  </section>
<?php else:
    $copied = [];
    foreach (db_all("SELECT id, import_key FROM cms_reviews WHERE import_key LIKE 'gbp:%'") as $c) {
        $copied[substr($c['import_key'], 4)] = (int) $c['id'];
    } ?>
  <section class="card">
    <header class="card-h">
      <div><h2><?= e($gbp['location']['title'] !== '' ? $gbp['location']['title'] : 'Google Business Profile') ?></h2>
        <p><?= $gbp['average'] !== null ? e(number_format($gbp['average'], 1)) . ' average from ' : '' ?><?= (int) $gbp['total'] ?> Google review<?= $gbp['total'] === 1 ? '' : 's' ?><?= count($gbp['reviews']) < $gbp['total'] ? ' · newest ' . count($gbp['reviews']) . ' shown' : '' ?></p></div>
      <form method="post" action="<?= e(url('integrations/action')) ?>" class="inline-form"><?= $hidden('refresh') ?><input type="hidden" name="service" value="gbp"><?= btn('Refresh', ['size' => 'sm', 'icon' => 'restore', 'type' => 'submit']) ?></form>
    </header>
    <?php if (!$gbp['reviews']): ?>
      <div class="empty"><?= icon('star') ?><strong>No reviews yet</strong><p class="muted">Google has no reviews for this profile.</p></div>
    <?php endif; ?>
    <?php foreach ($gbp['reviews'] as $r): $text = cms_gbp_original_text($r['comment']); ?>
      <article class="gbp-review">
        <div class="gbp-review-head">
          <strong><?= e($r['reviewer']) ?></strong><?= $r['rating'] ? $stars($r['rating']) : '' ?>
          <span class="muted small"><?= e(fmt_date(date('Y-m-d H:i:s', (int) strtotime($r['created'])))) ?><?= $r['updated'] !== '' && substr($r['updated'], 0, 10) !== substr($r['created'], 0, 10) ? ' · edited' : '' ?></span>
          <span class="spacer"></span>
          <?php if (isset($copied[$r['id']])): ?>
            <?= btn('Website testimonial', ['size' => 'sm', 'variant' => 'ghost', 'icon' => 'check', 'href' => url('reviews/edit', ['id' => $copied[$r['id']]])]) ?>
          <?php elseif ($text !== '' && $r['rating'] > 0 && can('reviews', 'create')): ?>
            <form method="post" action="<?= e(url('integrations/action')) ?>" class="inline-form"><?= $hidden('gbp_import', $r['name']) ?><?= btn('Copy to website testimonials', ['size' => 'sm', 'icon' => 'plus', 'type' => 'submit']) ?></form>
          <?php endif; ?>
        </div>
        <?php if ($r['comment'] !== ''): ?><div class="gbp-review-text"><?= e($r['comment']) ?></div><?php else: ?><div class="muted small">Rating only, no written review.</div><?php endif; ?>
        <?php if ($r['reply']): ?><div class="gbp-reply"><strong class="small">Your reply</strong> <span class="muted small"><?= $r['reply']['updated'] !== '' ? e(fmt_date(date('Y-m-d H:i:s', (int) strtotime($r['reply']['updated'])))) : '' ?></span><br><?= e($r['reply']['comment']) ?></div><?php endif; ?>
        <?php if (can('reviews', 'edit')): ?>
          <details>
            <summary><?= $r['reply'] ? 'Edit reply' : 'Reply as owner' ?></summary>
            <form method="post" action="<?= e(url('integrations/action')) ?>">
              <?= $hidden('gbp_reply', $r['name']) ?>
              <textarea class="input" name="reply" rows="3" maxlength="4096" required aria-label="Reply to <?= e($r['reviewer']) ?>"><?= e($r['reply']['comment'] ?? '') ?></textarea>
              <div class="row">
                <?= btn($r['reply'] ? 'Update reply on Google' : 'Publish reply on Google', ['variant' => 'primary', 'size' => 'sm', 'type' => 'submit']) ?>
                <span class="muted small">Replies are public on Google Search and Maps.</span>
              </div>
            </form>
            <?php if ($r['reply']): ?>
            <form method="post" action="<?= e(url('integrations/action')) ?>"><?= $hidden('gbp_reply_delete', $r['name']) ?>
              <div class="row"><button type="submit" class="btn btn-ghost btn-sm" data-confirm="soft" data-confirm-title="Remove your reply?" data-confirm-body="Your public reply is removed from Google. The customer's review stays." data-confirm-ok="Remove reply"><?= icon('trash') ?><span>Remove reply</span></button></div>
            </form>
            <?php endif; ?>
          </details>
        <?php endif; ?>
      </article>
    <?php endforeach; ?>
    <div class="card-f small muted">Read from Google <?= e(fmt_date(date('Y-m-d H:i:s', (int) $gbp['fetched_at']))) ?>. Customer reviews cannot be edited or deleted here. “Copy to website testimonials” creates a draft that you check and publish yourself.</div>
  </section>
<?php endif; ?>
</div>
<?php cms_footer();

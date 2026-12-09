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
      'Review' => static fn($r, $d) => '<span class="review-text">' . e(dv($d, 'text')) . '</span>',
  ], false); ?>
</div>

<div class="tab-panel" id="tab-google">
  <div class="not-connected">
    <span class="stat-ico"><?= icon('star') ?></span>
    <div class="grow"><strong>Google Business Profile is not connected</strong><p>Reviews and owner replies appear here once the official Business Profile API access is approved and authorised (Phase 5). Original customer reviews can never be edited or deleted from the CMS.</p></div>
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
</div>
<?php cms_footer();

<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$rows = demo_testimonials();
$stars = static function (int $n): string {
    $o = '<span class="stars" aria-label="' . $n . ' out of 5 stars">';
    for ($i = 1; $i <= 5; $i++) {
        $o .= icon('star-fill', $i <= $n ? '' : 'off');
    }
    return $o . '</span>';
};
cms_header(['title' => 'Google Reviews', 'section' => 'reviews', 'crumbs' => [['Website content', null], ['Reviews', null]]]);
echo page_head('Reviews & Testimonials', 'Website testimonials shown in the CLIENT TRUST section, and your Google Business Profile reviews.',
    btn('Open Google Business Profile', ['icon' => 'external', 'href' => 'https://business.google.com/', 'external' => true]) . btn('Add testimonial', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('reviews/edit', ['new' => 1])]));
?>
<div class="tabs" data-tabs data-hash role="tablist">
  <button type="button" role="tab" class="is-active" data-tab="tab-testimonials" aria-selected="true">Website testimonials <span class="count"><?= count($rows) ?></span></button>
  <button type="button" role="tab" data-tab="tab-google" aria-selected="false">Google Business Profile</button>
</div>

<div class="tab-panel is-active" id="tab-testimonials">
  <?= demo_note('Names and review text are copied from the testimonials currently on the homepage. Only genuine customer testimonials should be added here; they are not labelled as verified Google reviews.') ?>
  <section class="card">
    <?= table_toolbar('rev-table', ['status' => ['Any status', ['Published', 'Draft', 'Hidden']]], 'Search testimonials…') ?>
    <?= bulk_bar('rev-table') ?>
    <div class="table-wrap">
      <table class="table table-cards" id="rev-table" data-selectable data-reorder>
        <thead><tr><th class="col-grip"></th><th class="col-check"><input type="checkbox" class="check" aria-label="Select all"></th><th>Customer</th><th>Rating</th><th>Review</th><th class="sortable">Status</th><th class="sortable">Order</th><th class="col-actions"></th></tr></thead>
        <tbody>
        <?php foreach ($rows as $r): $edit = url('reviews/edit', ['id' => $r['id']]); ?>
          <tr>
            <td class="col-grip"><?= icon('grip') ?></td>
            <td class="col-check"><input type="checkbox" class="check" aria-label="Select"></td>
            <td><a class="cell-main" href="<?= e($edit) ?>"><span class="avatar"><?= e(mb_strtoupper(mb_substr($r['name'], 0, 1))) ?></span><span><strong><?= e($r['name']) ?></strong><small><?= e($r['subtitle']) ?></small></span></a></td>
            <td data-label="Rating"><?= $stars($r['rating']) ?></td>
            <td data-label="Review"><span class="review-text"><?= e($r['text']) ?></span></td>
            <td data-label="Status" data-col="status" data-value="<?= e($r['status']) ?>"><?= status_badge($r['status']) ?></td>
            <td data-label="Order" data-col="order"><?= (int) $r['order'] ?></td>
            <td class="col-actions"><?= row_menu([['Edit', 'edit', 'href="' . e($edit) . '"'], ['Hide', 'eye-off', demo_attr('Hide')], '-', ['Move to Recycle Bin', 'trash', 'data-confirm="delete"']]) ?></td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <?= pagination(count($rows), count($rows)) ?>
  </section>
</div>

<div class="tab-panel" id="tab-google">
  <div class="not-connected">
    <span class="stat-ico"><?= icon('star') ?></span>
    <div class="grow"><strong>Google Business Profile is not connected</strong><p>Reviews and owner replies appear here once the official Business Profile API access is approved and authorised in Settings. Original customer reviews can never be edited or deleted from the CMS.</p></div>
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

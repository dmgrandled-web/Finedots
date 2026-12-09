<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
$isNew = q('new') === '1';
$id = (int) q('id', '1');
$t = null;
foreach (demo_testimonials() as $row) {
    if ($row['id'] === $id) {
        $t = $row;
    }
}
if ($isNew || !$t) {
    $t = ['id' => 0, 'name' => '', 'subtitle' => '', 'company' => '', 'designation' => '', 'rating' => 5, 'text' => '', 'date' => '', 'order' => count(demo_testimonials()) + 1, 'status' => 'draft'];
    $isNew = true;
}
cms_header(['title' => $isNew ? 'Add testimonial' : 'Edit testimonial', 'section' => 'reviews', 'crumbs' => [['Reviews', url('reviews/index')], [$isNew ? 'New testimonial' : $t['name'], null]]]);
echo page_head($isNew ? 'Add testimonial' : $t['name'], 'Shown in the CLIENT TRUST section on the homepage.');
echo demo_note('Demo form. Nothing is saved in Phase 1.');
?>
<form class="editor editor-form" method="post" action="#" novalidate>
  <?= csrf_field() ?>
  <div class="editor-main">
    <?= section_card('Customer',
        field('Customer name', 'name', $t['name'], ['required' => true])
        . field('Label under name', 'subtitle', $t['subtitle'], ['placeholder' => 'e.g. Local Guide · 9 reviews'])
        . field('Company name', 'company', $t['company'])
        . field('Designation', 'designation', $t['designation'])
        . media_field('Profile image', '', 'Optional. Initials are shown when no image is set.')
    ) ?>
    <?= section_card('Review',
        field('Star rating', 'rating', $t['rating'] . ' stars', ['type' => 'select', 'options' => ['5 stars', '4 stars', '3 stars', '2 stars', '1 star'], 'required' => true])
        . field('Review date', 'review_date', $t['date'], ['type' => 'date'])
        . field('Review content', 'text', $t['text'], ['type' => 'textarea', 'rows' => 5, 'wide' => true, 'required' => true])
        . field('Display order', 'display_order', (string) $t['order'], ['type' => 'number'])
        . '<div class="field field-wide"><label class="switch"><input type="checkbox" checked><span class="track"></span>I confirm this is a genuine review from this customer</label></div>'
    ) ?>
  </div>
  <?= editor_sidebar($t['status'], $isNew ? '' : '/', '', 'Demo Marketing Admin', ['Homepage · CLIENT TRUST section']) ?>
</form>
<?php cms_footer();

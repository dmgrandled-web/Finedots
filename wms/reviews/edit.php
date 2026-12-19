<?php
require __DIR__ . '/../includes/bootstrap.php';
[$t, $row, $d, $ro] = editor_load('review');
editor_open('review', $row, $d, $ro, [], '', ['scripts' => ['js/blog-editor.js']]);
echo section_card('Customer',
    field('Customer name', 'title', dv($d, 'title'), ['required' => true, 'max' => 120])
    . field('Label under name', 'subtitle', dv($d, 'subtitle'), ['placeholder' => 'e.g. Local Guide · 9 reviews', 'max' => 120])
    . field('Company name', 'company', dv($d, 'company'), ['max' => 150])
    . field('Designation', 'designation', dv($d, 'designation'), ['max' => 120])
    . media_field('Profile image', 'profile_image', dv($d, 'profile_image'), 'Optional. Initials are shown when no image is set.', 'image/*', 'Reviews')
);
// Review content: the Blog Content rich-text editor (same toolbar, dialogs, upload checks and
// server-side sanitising), plus the text highlight menu.
$textError = form_errors()['text'] ?? '';
echo section_card('Review',
    field('Star rating', 'rating', dv($d, 'rating', '5'), ['type' => 'select', 'options' => ['5' => '5 stars', '4' => '4 stars', '3' => '3 stars', '2' => '2 stars', '1' => '1 star'], 'keyed' => true, 'required' => true])
    . field('Review date', 'review_date', dv($d, 'review_date'), ['type' => 'date'])
    . '<div class="field field-wide review-content-field"><label id="f-text-label">Review content <span class="req" aria-hidden="true">*</span></label>'
    . blog_rich_editor('text', review_text_html($d), $textError !== '', [
        'highlight' => true,
        'upload_folder' => 'Reviews',
        'label' => 'Review content',
        'error' => 'Review content is required before publishing.',
        'class' => 'bte-review',
        'readonly' => $ro,
        'help' => 'Keep the customer’s own words. Formatting may emphasise them but must not change what the customer said. Images, videos, tables and buttons you add are shown on the website under “Added by FineDots”, separate from the customer’s review.',
    ])
    . '</div>'
    . '<div class="field field-wide"><label class="switch"><input type="checkbox" name="genuine" value="1" required' . (!empty($d['genuine']) ? ' checked' : '') . '><span class="track"></span>I confirm this is a genuine review from this customer</label><small class="help">Required before publishing.</small></div>'
);
editor_close('review', $row, blog_rich_editor_modals());

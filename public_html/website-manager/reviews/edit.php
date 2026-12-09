<?php
require __DIR__ . '/../includes/bootstrap.php';
[$t, $row, $d, $ro] = editor_load('review');
editor_open('review', $row, $d, $ro, []);
echo section_card('Customer',
    field('Customer name', 'title', dv($d, 'title'), ['required' => true, 'max' => 120])
    . field('Label under name', 'subtitle', dv($d, 'subtitle'), ['placeholder' => 'e.g. Local Guide · 9 reviews', 'max' => 120])
    . field('Company name', 'company', dv($d, 'company'), ['max' => 150])
    . field('Designation', 'designation', dv($d, 'designation'), ['max' => 120])
    . media_field('Profile image', 'profile_image', dv($d, 'profile_image'), 'Optional. Initials are shown when no image is set.', 'image/*', 'Reviews')
);
echo section_card('Review',
    field('Star rating', 'rating', dv($d, 'rating', '5'), ['type' => 'select', 'options' => ['5' => '5 stars', '4' => '4 stars', '3' => '3 stars', '2' => '2 stars', '1' => '1 star'], 'keyed' => true, 'required' => true])
    . field('Review date', 'review_date', dv($d, 'review_date'), ['type' => 'date'])
    . field('Review content', 'text', dv($d, 'text'), ['type' => 'textarea', 'rows' => 5, 'wide' => true, 'required' => true])
    . '<div class="field field-wide"><label class="switch"><input type="checkbox" name="genuine" value="1" required' . (!empty($d['genuine']) ? ' checked' : '') . '><span class="track"></span>I confirm this is a genuine review from this customer</label><small class="help">Required before publishing.</small></div>'
);
editor_close('review', $row);

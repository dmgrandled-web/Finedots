<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/listing.php';
cms_require_login();
$cats = array_values(array_unique(array_column(demo_solutions(), 'category')));
cms_header(['title' => 'Solutions', 'section' => 'solutions', 'crumbs' => [['Website content', null], ['Solutions', null]]]);
echo page_head('Solutions Management', 'Industry solution pages shown on the Solutions page, navbar dropdown, footer and homepage sections.',
    btn('Add solution', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('solutions/edit', ['new' => 1])]));
echo demo_note('Solution names, URLs and images come from the current website. Categories, statuses, dates and editors are demonstration values.');
content_listing('solutions', 'Solution', demo_solutions(), $cats);
cms_footer();

<?php
require __DIR__ . '/../includes/bootstrap.php';
cms_require_login();
require_can('solutions', 'view');
cms_header(['title' => 'Solutions', 'section' => 'solutions', 'crumbs' => [['Website content', null], ['Solutions', null]]]);
echo page_head('Solutions Management', 'Industry solution pages shown on the Solutions page, navbar dropdown, footer and homepage.',
    (can('solutions', 'edit') ? btn('Manage categories', ['icon' => 'tag', 'attrs' => 'data-modal-open="modal-categories"']) : '')
    . (can('solutions', 'create') ? btn('Add solution', ['variant' => 'primary', 'icon' => 'plus', 'href' => url('solutions/edit')]) : ''));
content_listing('solution');
echo category_modal('solution');
cms_footer();

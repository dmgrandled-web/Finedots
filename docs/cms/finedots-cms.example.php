<?php
/**
 * FineDots CMS private configuration — TEMPLATE.
 *
 * Copy to the private folder OUTSIDE public_html on Hostinger:
 *     /home/<account>/domains/finedots.in/private/finedots-cms.php
 * (the same "private" folder the employee portal already uses), then
 * set permissions to 600. Never commit the real file.
 *
 * Phase 1 only reads 'ui_preview'. Later phases add the keys below.
 */
return [
    // Phase 1: set true ONLY while reviewing the demo UI on the live server,
    // then set back to false. When false, /website-manager returns HTTP 503.
    'ui_preview' => false,

    // Phase 2+ (leave empty until then; reuse the existing DB user or a
    // restricted CMS user — do not paste values into chat or Git)
    // 'db_host' => 'localhost',
    // 'db_name' => '',
    // 'db_user' => '',
    // 'db_pass' => '',

    // Phase 5
    // 'ga4_property_id' => '',
    // 'ga4_service_account_json' => '/home/<account>/domains/finedots.in/private/ga4-service-account.json',
];

<?php
/**
 * FineDots CMS private configuration — TEMPLATE. Never commit the real file.
 *
 * Copy to the private folder OUTSIDE public_html on Hostinger, next to the
 * employee portal's finedots-secrets.php:
 *     /home/<account>/domains/finedots.in/private/finedots-cms.php
 * and set permissions to 600 (owner read/write only).
 */
return [
    // The portal answers HTTP 503 until this is true.
    'enabled' => false,

    // Phase 4: the public website shows published CMS content only when this is true.
    // While false (or if the database is unreachable) every page renders exactly as written.
    // The page cache lives in private/cms-cache/ next to this file and is cleared on publish.
    'public_enabled' => false,

    // Database: leave these out to reuse DB_HOST / DB_NAME / DB_USER / DB_PASS from the
    // existing private/finedots-secrets.php (nothing is copied). Set them only if the CMS
    // should use a different, restricted MySQL user. Do not paste real values into chat or Git.
    // 'db_host' => 'localhost',
    // 'db_name' => '',
    // 'db_user' => '',
    // 'db_pass' => '',

    // One-time browser setup of the first Super Admin (setup.php). Use a random value of at
    // least 32 characters, for example the output of:  php -r "echo bin2hex(random_bytes(24));"
    // Remove this line again as soon as the first admin exists.
    // 'setup_token' => '',

    // Optional: sender address for invitation and password reset emails (PHP mail()).
    // Without it, the portal shows one-time links to the Super Admin instead of emailing them.
    // 'mail_from' => 'no-reply@finedots.in',

    // Phase 5
    // 'ga4_property_id' => '',
    // 'ga4_service_account_json' => '/home/<account>/domains/finedots.in/private/ga4-service-account.json',
];

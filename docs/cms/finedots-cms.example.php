<?php
/**
 * FineDots private configuration for the PUBLIC WEBSITE (www.finedots.in) — TEMPLATE.
 * Never commit the real file.
 *
 * Lives in the private folder OUTSIDE public_html on Hostinger, next to the employee
 * portal's finedots-secrets.php:
 *     /home/<account>/domains/finedots.in/private/finedots-cms.php
 * Permissions 600 (owner read/write only).
 *
 * The management portal (WMS) has its own private file on its own site:
 *     /home/<account>/domains/wms.finedots.in/private/finedots-cms.php
 * see docs/cms/wms-private-config.example.php.
 *
 * Locally both applications read <project>/private/finedots-cms.php, so one local file can
 * hold the keys of both templates.
 */
return [
    // Only read by the old /website-manager copy. The WMS has its own 'enabled' switch.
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

    // Phase 5: Google Analytics 4 reports (read-only). The numeric property ID from
    // GA4 Admin -> Property details (not the G- measurement ID), and the path to a Google Cloud
    // service-account JSON key stored in this private folder (chmod 600). The key file is refused
    // if it is inside public_html. Add the service account's email as a Viewer on the property.
    // 'ga4_property_id' => '',
    // 'ga4_service_account_json' => '/home/<account>/domains/finedots.in/private/ga4-service-account.json',

    // Phase 5: Google Business Profile reviews and owner replies. A Google Cloud OAuth client
    // (type "Web application") in a project with Business Profile API access approved.
    // After these are set, a Super Admin clicks "Authorise with Google" in Settings -> Integrations;
    // the resulting token is stored as private/gbp-oauth.json (never in the database).
    // 'gbp_client_id' => '',
    // 'gbp_client_secret' => '',
    // Only if the Google account manages more than one location, e.g. 'accounts/123/locations/456':
    // 'gbp_location' => '',
    // Only if the redirect URI shown in Settings is not the one registered on the OAuth client:
    // 'gbp_redirect_uri' => 'https://wms.finedots.in/settings/google-auth.php',

    // Lets the WMS empty this website's LiteSpeed page cache after every change
    // (public_html/cms-cache-purge.php). Same random value as 'cache_purge_secret' in the WMS
    // private config, at least 32 characters:  php -r "echo bin2hex(random_bytes(32));"
    // 'cache_purge_secret' => '',

    // The Zoho Sites blog feed needs no settings: it is the public RSS feed the Blogs page already reads.

    // Native blog management: normally switched in Blogs -> Zoho migration (Super Admin).
    // Set this only to force the website blog source regardless of the CMS setting, e.g. as an
    // emergency rollback without logging in: 'zoho' (previous behaviour) or 'cms'.
    // 'blog_source' => 'zoho',
];

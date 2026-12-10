<?php
/**
 * FineDots WMS (wms.finedots.in) private configuration — TEMPLATE. Never commit the real file.
 *
 * Copy to the WMS site's private folder, OUTSIDE its document root:
 *     /home/<account>/domains/wms.finedots.in/private/finedots-cms.php
 * and set permissions to 600 (owner read/write only).
 *
 * Start from a copy of the website's existing private/finedots-cms.php (it already holds the
 * database and integration settings), then add the WMS keys below.
 */
return [
    // The portal answers HTTP 503 until this is true.
    'enabled' => false,

    // ---- Addresses and folders (central configuration) -------------------------------
    // WMS_BASE_URL: where the portal is served. Invitation, password-reset and Google
    // sign-in links are built from it (never from the request's Host header).
    'wms_base_url' => 'https://wms.finedots.in',
    // PUBLIC_SITE_URL: the official website. "View live" links, previews and media URLs.
    'public_site_url' => 'https://www.finedots.in',
    // PUBLIC_SITE_ROOT_PATH: the website's document root on this server. The WMS reads the
    // website's shared code from it (includes/cms.php, includes/zoho-blogs.php) and stores
    // media in its uploads/cms folder (MEDIA_STORAGE_PATH, served at PUBLIC_SITE_URL/uploads/cms).
    // If left out, the WMS looks for ../../finedots.in/public_html next to its own folder.
    'public_site_root' => '/home/<account>/domains/finedots.in/public_html',

    // Lets the WMS empty the website's LiteSpeed page cache after every change, so edits show
    // on www.finedots.in at once. Same value as 'cache_purge_secret' in the website's private
    // config. At least 32 random characters:  php -r "echo bin2hex(random_bytes(32));"
    // 'cache_purge_secret' => '',

    // Database: the same central database as the website (u809267209_FineDots). Copy the
    // values from the website's private/finedots-cms.php or finedots-secrets.php. This WMS
    // site does not read the website's private folder. Never paste real values into chat or Git.
    'db_host' => 'localhost',
    'db_name' => '',
    'db_user' => '',
    'db_pass' => '',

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
    // if it is inside either document root. Add the service account's email as a Viewer on the property.
    // 'ga4_property_id' => '',
    // 'ga4_service_account_json' => '/home/<account>/domains/wms.finedots.in/private/ga4-service-account.json',

    // Phase 5: Google Business Profile reviews and owner replies. A Google Cloud OAuth client
    // (type "Web application") in a project with Business Profile API access approved.
    // After these are set, a Super Admin clicks "Authorise with Google" in Settings -> Integrations;
    // the resulting token is stored as private/gbp-oauth.json in this WMS private folder (never in the database).
    // 'gbp_client_id' => '',
    // 'gbp_client_secret' => '',
    // Only if the Google account manages more than one location, e.g. 'accounts/123/locations/456':
    // 'gbp_location' => '',
    // Register https://wms.finedots.in/settings/google-auth.php on the OAuth client. Only if it differs:
    // 'gbp_redirect_uri' => 'https://wms.finedots.in/settings/google-auth.php',

    // The Zoho Sites blog feed needs no settings: it is the public RSS feed the Blogs page already reads.

    // Native blog management: normally switched in Blogs -> Zoho migration (Super Admin).
    // Set this only to force the website blog source regardless of the CMS setting, e.g. as an
    // emergency rollback without logging in: 'zoho' (previous behaviour) or 'cms'.
    // 'blog_source' => 'zoho',
];

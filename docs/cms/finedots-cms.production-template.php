<?php
/**
 * FineDots production private configuration — TEMPLATE, no real values.
 *
 * The deployment package puts this file at
 *     /home/u809267209/domains/finedots.in/private/finedots-cms.TEMPLATE.php
 * It is never read by the website or the WMS: only a file named exactly finedots-cms.php is.
 *
 * The real file is
 *     /home/u809267209/domains/finedots.in/private/finedots-cms.php      (permissions 600)
 * and it is shared by the website (www.finedots.in), the WMS (wms.finedots.in, folder
 * public_html/wms/) and the old /website-manager while it still exists.
 *
 *  - If that file ALREADY EXISTS: keep it. Open it in File Manager and add only the keys
 *    marked "ADD" below that it does not have yet. Do not remove or change the other keys
 *    (database, Google, Zoho, newsletter settings): they are live settings.
 *  - If it does NOT exist: copy this template to finedots-cms.php in the same folder, fill in
 *    the values, and set permissions to 600.
 *
 * The database settings normally come from finedots-secrets.php next to it (DB_HOST, DB_NAME,
 * DB_USER, DB_PASS), which the employee portal already uses. Nothing has to be copied.
 * Never paste real values into chat, email, GitHub or a file inside public_html.
 */
return [
    // ADD / CHANGE: opens the WMS. While false (or missing) https://wms.finedots.in shows
    // "The FineDots management portal is not available yet." (HTTP 503).
    'enabled' => true,

    // The public website shows published CMS content only when this is true. If the existing
    // file says false, leave it false until the WMS is verified, then set it to true.
    'public_enabled' => false,

    // ADD: the only address the WMS answers on. Requests through any other host name
    // (www.finedots.in/wms/, finedots.in/wms/, the server IP) get 404. Invitation,
    // password-reset and Google sign-in links are built from it.
    'wms_base_url' => 'https://wms.finedots.in',

    // ADD: the official website, used for "View live" links, previews and media URLs.
    'public_site_url' => 'https://www.finedots.in',

    // ADD: lets the WMS empty the website's LiteSpeed page cache after every change.
    // public_html/cms-cache-purge.php checks the same value from this same file.
    // At least 32 random characters. Create one, for example, with a password manager's
    // generator (letters and digits, 64 characters). Without it, pages refresh when the
    // cache expires (up to one hour) instead of immediately.
    'cache_purge_secret' => '',

    // Optional: the website's document root. Found automatically (the folder that contains
    // public_html/wms/). Media goes to its uploads/cms folder, so existing media URLs stay the same.
    // 'public_site_root' => '/home/u809267209/domains/finedots.in/public_html',

    // Database: leave these out to reuse DB_* from private/finedots-secrets.php.
    // 'db_host' => 'localhost',
    // 'db_name' => 'u809267209_FineDots',
    // 'db_user' => '',
    // 'db_pass' => '',

    // Optional: sender address for invitation and password reset emails.
    // 'mail_from' => 'no-reply@finedots.in',

    // Google Analytics 4 reports (read-only), if already configured: keep the existing values.
    // 'ga4_property_id' => '',
    // 'ga4_service_account_json' => '/home/u809267209/domains/finedots.in/private/ga4-service-account.json',

    // Google Business Profile reviews, if already configured: keep the existing values and add
    // https://wms.finedots.in/settings/google-auth.php as an authorised redirect URI on the
    // OAuth client in Google Cloud.
    // 'gbp_client_id' => '',
    // 'gbp_client_secret' => '',
    // 'gbp_location' => '',
    // 'gbp_redirect_uri' => 'https://wms.finedots.in/settings/google-auth.php',

    // Emergency blog source override ('zoho' or 'cms'); normally switched inside the WMS.
    // 'blog_source' => 'zoho',

    // Only for creating the very first Super Admin in the browser. Not needed when
    // administrator accounts already exist (they are reused as they are).
    // 'setup_token' => '',
];

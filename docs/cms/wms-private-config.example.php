<?php
/**
 * FineDots WMS (wms.finedots.in) — keys to ADD to the existing private configuration.
 * TEMPLATE ONLY: no real values. Never commit or upload the real file anywhere public.
 *
 * On Hostinger the WMS folder is /home/u809267209/domains/finedots.in/public_html/wms/ and it
 * reads the same private file as the website and the old CMS:
 *     /home/u809267209/domains/finedots.in/private/finedots-cms.php   (permissions 600)
 * That file already holds the database settings ('db_*' or the DB_* values in
 * finedots-secrets.php next to it), 'enabled', 'public_enabled' and the Google/Zoho settings,
 * so nothing is copied. Open it in File Manager and add the keys below inside "return [ ... ];".
 * Adding them does not change how the website or the old /website-manager behave.
 *
 * Locally the same keys go in <project>/private/finedots-cms.php with the local values shown.
 */
return [
    // Already present in the existing file (leave as it is): the portal answers HTTP 503 until true.
    // 'enabled' => true,

    // WMS_BASE_URL: the only address the portal answers on. Requests through any other host
    // name (www.finedots.in/wms/, finedots.in/wms/, the server IP) get 404. Invitation,
    // password-reset and Google sign-in links are built from it.
    // Local: 'http://127.0.0.1:8001'
    'wms_base_url' => 'https://wms.finedots.in',

    // PUBLIC_SITE_URL: the official website, for "View live" links, previews and media URLs.
    // Local: 'http://127.0.0.1:8000'
    'public_site_url' => 'https://www.finedots.in',

    // PUBLIC_SITE_ROOT_PATH: the website's document root. Optional: found automatically as the
    // folder that contains the WMS (public_html/) on Hostinger, or public_html/ next to wms/
    // locally. Media goes to its uploads/cms folder (MEDIA_STORAGE_PATH, served at
    // PUBLIC_SITE_URL/uploads/cms), so existing media URLs never change.
    // 'public_site_root' => '/home/u809267209/domains/finedots.in/public_html',

    // Lets the WMS empty the website's LiteSpeed page cache after every change
    // (public_html/cms-cache-purge.php checks the same value from this same file).
    // At least 32 random characters:  php -r "echo bin2hex(random_bytes(32));"
    'cache_purge_secret' => '',

    // Google Analytics (Website Analytics), signed in with a Google account (OAuth 2.0, read-only).
    // From Google Cloud → APIs & Services → Credentials → OAuth client ID (type "Web application")
    // in project modern-door-516511-p9. Authorised redirect URI, exactly:
    //     https://wms.finedots.in/settings/ga4-oauth.php
    // Then a Super Admin presses "Connect Google Analytics" (Settings → Integrations or Website
    // Analytics). The refresh token is stored encrypted in private/ga4-oauth.json (0600); never
    // paste a token here. Setup steps: docs/cms/GA4-OAUTH-SETUP.md
    'ga4_oauth_client_id' => '',      // ends in .apps.googleusercontent.com
    'ga4_oauth_client_secret' => '',  // starts with GOCSPX-
    // Optional: pre-select the Google account on the consent screen.
    // 'ga4_oauth_login_hint' => 'you@gmail.com',
    // Optional: 'auto' (default: a connected Google account wins, the service account below is
    // the fallback), 'oauth' or 'service_account'.
    // 'ga4_auth_mode' => 'auto',
    // Optional alternative (unchanged): service account. The property ID is also used by OAuth
    // until a property is chosen on the Settings page.
    // 'ga4_property_id' => '123456789',
    // 'ga4_service_account_json' => '/home/u809267209/domains/finedots.in/private/ga4-service-account.json',

    // Google Business Profile: register https://wms.finedots.in/settings/google-auth.php as an
    // authorised redirect URI on the OAuth client. Only if a different URI must be used:
    // 'gbp_redirect_uri' => 'https://wms.finedots.in/settings/google-auth.php',
];

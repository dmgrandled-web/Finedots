<?php
/**
 * Google Business Profile authorisation: Google sends the owner back here with a one-time code.
 * Register this page's full URL as an "Authorised redirect URI" on the OAuth client.
 */
define('CMS_OAUTH_CALLBACK', true); // never create a session here (see includes/bootstrap.php)
require dirname(__DIR__) . '/includes/bootstrap.php';

$code = q('code');
$state = q('state');
$error = q('error');

// The session cookie is SameSite=Lax, so it normally arrives with Google's redirect. If a browser
// omits it, reload once from this page (same-site) so the browser includes it.
if (cms_user() === null && q('hop') === '') {
    $self = url('settings/google-auth', array_filter(['code' => $code, 'state' => $state, 'error' => $error, 'hop' => '1']));
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><meta http-equiv="refresh" content="0;url=' . e($self) . '">'
        . '<title>Connecting…</title><p style="font-family:sans-serif;padding:2rem">Finishing the Google connection… <a href="' . e($self) . '">Continue</a></p>';
    exit;
}

cms_require_login();
if (!cms_is_super_admin()) {
    cms_forbidden();
}
$expected = (string) ($_SESSION['cms_gbp_state'] ?? '');
unset($_SESSION['cms_gbp_state']);
$back = url('settings/index') . '#integrations';
if ($expected === '' || !hash_equals($expected, $state)) {
    flash('The Google authorisation could not be verified (it expired or was started elsewhere). Start it again from this page.', 'error');
    redirect($back);
}
if ($error !== '' || $code === '') {
    flash($error === 'access_denied' ? 'Google authorisation was cancelled.' : 'Google did not complete the authorisation' . ($error !== '' ? ' (' . clean_text($error, 60) . ')' : '') . '.', 'error');
    redirect($back);
}
try {
    cms_gbp_store_authorisation($code);
    activity_log('settings', null, null, 'Connected Google Business Profile');
    try {
        $r = cms_gbp_reviews(true);
        flash('Google Business Profile connected. ' . $r['total'] . ' reviews found' . ($r['location']['title'] !== '' ? ' for ' . $r['location']['title'] : '') . '.');
    } catch (CmsIntegrationError $e) {
        flash('Google Business Profile authorised, but reviews could not be read yet: ' . $e->getMessage(), 'error');
    }
} catch (CmsIntegrationError $e) {
    flash('Google Business Profile was not connected: ' . $e->getMessage(), 'error');
}
redirect($back);

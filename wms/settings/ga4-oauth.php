<?php
/**
 * Google Analytics authorisation: Google sends the Super Admin back here with a one-time code.
 * Register this page's full URL (https://wms.finedots.in/settings/ga4-oauth.php) as an
 * "Authorised redirect URI" on the OAuth web client.
 *
 * Checks: signed-in Super Admin, the same user who pressed Connect, a one-time state that matches
 * (CSRF protection), at most 10 minutes old, and PKCE (the code is useless without the verifier
 * kept in this session). The code and tokens are never logged or shown.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';

$code = q('code');
$state = q('state');
$error = q('error');

// The portal's session cookie is SameSite=Strict, so it is not sent on the first request that
// comes from accounts.google.com. Reload once from this page so the browser includes it.
if (cms_user() === null && q('hop') === '') {
    $self = url('settings/ga4-oauth', array_filter(['code' => $code, 'state' => $state, 'error' => $error, 'hop' => '1']));
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><meta name="referrer" content="no-referrer"><meta http-equiv="refresh" content="0;url=' . e($self) . '">'
        . '<title>Connecting…</title><p style="font-family:sans-serif;padding:2rem">Finishing the Google Analytics connection… <a href="' . e($self) . '">Continue</a></p>';
    exit;
}

cms_require_login();
if (!cms_is_super_admin()) {
    cms_forbidden();
}
$pending = $_SESSION['cms_ga4_oauth'] ?? null;
unset($_SESSION['cms_ga4_oauth']); // one-time: a second use of the same state always fails
$back = is_array($pending) ? cms_safe_next((string) ($pending['back'] ?? '')) : '';
if ($back === '' || $back === url('dashboard')) {
    $back = url('settings/index') . '#integrations';
}
$valid = is_array($pending)
    && is_string($pending['state'] ?? null) && $pending['state'] !== '' && $state !== ''
    && hash_equals($pending['state'], $state)
    && (int) ($pending['uid'] ?? 0) === (int) (cms_user()['id'] ?? -1)
    && (int) ($pending['at'] ?? 0) > time() - CMS_GA4_OAUTH_STATE_TTL;
if (!$valid) {
    flash('The Google authorisation could not be verified (it expired or was started elsewhere). Press Connect Google Analytics again.', 'error');
    redirect($back);
}
if ($error !== '' || $code === '') {
    flash($error === 'access_denied' ? 'Google Analytics authorisation was cancelled.' : 'Google did not complete the authorisation' . ($error !== '' ? ' (' . clean_text($error, 60) . ')' : '') . '.', 'error');
    redirect($back);
}
try {
    cms_ga4_oauth_complete($code, (string) $pending['verifier']);
    activity_log('settings', null, null, 'Connected Google Analytics with a Google account (read-only)');
    $msg = 'Google Analytics connected (read-only).';
    // Pick the property automatically when the account can see exactly one.
    if (cms_ga4_problem() !== '') {
        try {
            $props = cms_ga4_properties(true);
            if (count($props) === 1) {
                cms_ga4_set_property($props[0]['id'], $props[0]['name']);
            } elseif (!$props) {
                $msg .= ' This Google account cannot see any GA4 property yet. Add it as a Viewer on the property, or enter the property ID in Settings.';
            } else {
                $msg .= ' Now choose the GA4 property in Settings → Integrations.';
            }
        } catch (CmsIntegrationError $e) {
            $msg .= ' Properties could not be listed (' . $e->getMessage() . ') Enter the property ID in Settings → Integrations.';
        }
    }
    if (cms_ga4_problem() === '') {
        try {
            $msg .= ' ' . cms_ga4_test();
        } catch (CmsIntegrationError $e) {
            flash('Google Analytics authorised, but the report could not be read yet: ' . $e->getMessage(), 'error');
            redirect($back);
        }
    }
    flash($msg);
} catch (CmsIntegrationError $e) {
    flash('Google Analytics was not connected: ' . $e->getMessage(), 'error');
}
redirect($back);

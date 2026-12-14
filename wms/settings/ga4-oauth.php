<?php
/**
 * Google Analytics authorisation: Google sends the Super Admin back here with a one-time code.
 * Register this page's full URL (https://wms.finedots.in/settings/ga4-oauth.php) as an
 * "Authorised redirect URI" on the OAuth web client.
 *
 * Checks: signed-in Super Admin, the same user who pressed Connect, a one-time state that matches
 * (CSRF protection), at most 10 minutes old, and PKCE (the code is useless without the verifier
 * kept in this session). The code and tokens are never logged or shown.
 *
 * The session cookie is SameSite=Lax, so the browser sends it on Google's redirect. This page
 * never creates a session of its own (CMS_OAUTH_CALLBACK): a new one would replace the signed-in
 * session and lose the pending state. A browser that still omits the cookie gets one same-site
 * reload, which carries it.
 */
define('CMS_OAUTH_CALLBACK', true);
require dirname(__DIR__) . '/includes/bootstrap.php';

$code = q('code');
$state = q('state');
$error = q('error');
$hop = q('hop') === '1';

if (!CMS_SESSION_COOKIE_SENT) {
    if (!$hop) {
        cms_oauth_diag('ga4', 'callback_reload', ['reason' => 'no_session_cookie_on_redirect', 'state_param' => $state !== '']);
        $self = url('settings/ga4-oauth', array_filter(['code' => $code, 'state' => $state, 'error' => $error, 'hop' => '1']));
        header('Referrer-Policy: no-referrer');
        echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><meta name="referrer" content="no-referrer"><meta http-equiv="refresh" content="0;url=' . e($self) . '">'
            . '<title>Connecting…</title><p style="font-family:sans-serif;padding:2rem">Finishing the Google Analytics connection… <a href="' . e($self) . '">Continue</a></p>';
        exit;
    }
    // Still no cookie after a same-site reload: the browser blocks the portal's cookie here.
    cms_oauth_diag('ga4', 'callback_rejected', ['reason' => 'no_session_cookie_after_reload', 'state_param' => $state !== '']);
    http_response_code(400);
    echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><meta name="referrer" content="no-referrer"><title>Sign in again</title>'
        . '<p style="font-family:sans-serif;padding:2rem;max-width:40rem">Your browser did not send the FineDots WMS sign-in cookie back from Google, so the connection could not be verified. '
        . 'Allow cookies for wms.finedots.in, <a href="' . e(url('analytics/index')) . '">open Website Analytics</a>, sign in if asked, and press Connect Google Analytics again.</p>';
    exit;
}

$user = cms_user();
if ($user === null) {
    // The session expired (timeout) or the user signed out in another tab while at Google.
    cms_oauth_diag('ga4', 'callback_rejected', ['reason' => 'not_signed_in', 'pending_state' => is_array($_SESSION['cms_ga4_oauth'] ?? null), 'session' => cms_session_fp()]);
    unset($_SESSION['cms_ga4_oauth']);
    $_SESSION['flash_login'] = 'Your session ended while you were at Google. Sign in and press Connect Google Analytics again.';
    redirect(url('login', ['next' => url('analytics/index')]));
}
if (!cms_is_super_admin()) {
    cms_oauth_diag('ga4', 'callback_rejected', ['reason' => 'not_super_admin', 'uid' => $user['id']]);
    unset($_SESSION['cms_ga4_oauth']);
    cms_forbidden();
}

$pending = $_SESSION['cms_ga4_oauth'] ?? null;
unset($_SESSION['cms_ga4_oauth']); // one-time: a second use of the same state always fails
$back = is_array($pending) ? cms_safe_next((string) ($pending['back'] ?? '')) : '';
if ($back === '' || $back === url('dashboard')) {
    $back = url('settings/index') . '#integrations';
}

// Validate the state and say exactly why it failed in the diagnostics (never the values).
$reason = '';
if (!is_array($pending) || !is_string($pending['state'] ?? null) || $pending['state'] === '') {
    $reason = 'pending_state_missing';
} elseif ($state === '') {
    $reason = 'state_param_missing';
} elseif (!hash_equals($pending['state'], $state)) {
    $reason = 'state_mismatch';
} elseif ((int) ($pending['uid'] ?? 0) !== (int) $user['id']) {
    $reason = 'different_user';
} elseif ((int) ($pending['at'] ?? 0) <= time() - CMS_GA4_OAUTH_STATE_TTL) {
    $reason = 'state_expired';
}
$diag = [
    'uid' => $user['id'], 'hop' => $hop, 'session' => cms_session_fp(),
    'session_changed' => is_array($pending) && isset($pending['sid']) ? $pending['sid'] !== cms_session_fp() : 'unknown',
    'age_s' => is_array($pending) ? time() - (int) ($pending['at'] ?? 0) : 'n/a',
];
if ($reason !== '') {
    cms_oauth_diag('ga4', 'callback_rejected', ['reason' => $reason] + $diag);
    flash('The Google authorisation could not be verified (' . str_replace('_', ' ', $reason) . '). Press Connect Google Analytics again.', 'error');
    redirect($back);
}
if ($error !== '' || $code === '') {
    cms_oauth_diag('ga4', 'callback_google_error', ['error' => $error !== '' ? $error : 'no_code'] + $diag);
    flash($error === 'access_denied' ? 'Google Analytics authorisation was cancelled.' : 'Google did not complete the authorisation' . ($error !== '' ? ' (' . clean_text($error, 60) . ')' : '') . '.', 'error');
    redirect($back);
}
try {
    cms_ga4_oauth_complete($code, (string) $pending['verifier']);
    cms_oauth_diag('ga4', 'callback_connected', $diag);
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
    cms_oauth_diag('ga4', 'callback_token_exchange_failed', ['google' => $e->getMessage()] + $diag);
    flash('Google Analytics was not connected: ' . $e->getMessage(), 'error');
}
redirect($back);

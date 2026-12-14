<?php
/**
 * Integration actions (Phase 5): refresh cached data, test a connection, connect or disconnect
 * Google Analytics and Google Business Profile, choose the GA4 property, reply to a Google
 * review, copy a review into website testimonials.
 * Every action is POST + CSRF and checked against the user's permissions.
 */
require dirname(__DIR__) . '/includes/bootstrap.php';
cms_require_login();
require_post_csrf();

$do = (string) ($_POST['do'] ?? '');
$service = (string) ($_POST['service'] ?? '');
$back = cms_safe_next((string) ($_POST['back'] ?? ''));
$fail = static function (string $msg) use ($back): void {
    flash($msg, 'error');
    redirect($back);
};
$superOnly = static function (): void {
    if (!cms_is_super_admin()) {
        cms_forbidden();
    }
};

try {
    switch ($do) {
        case 'refresh':
            // Re-read live data now instead of waiting for the cache to expire.
            if ($service === 'ga4') {
                require_can('analytics', 'view');
                [$a, $b] = cms_ga4_dates((string) ($_POST['range'] ?? '30d'), (string) ($_POST['from'] ?? ''), (string) ($_POST['to'] ?? ''));
                cms_ga4_report($a, $b, (string) ($_POST['grain'] ?? 'daily'), true);
                flash('Analytics refreshed from Google Analytics.');
            } elseif ($service === 'zoho') {
                require_can('blogs', 'view');
                $r = cms_zoho_feed(true);
                $r['ok'] ? flash('Zoho Sites feed refreshed: ' . count($r['posts']) . ' posts.') : $fail($r['error']);
            } elseif ($service === 'gbp') {
                require_can('reviews', 'view');
                $r = cms_gbp_reviews(true);
                flash('Google reviews refreshed: ' . count($r['reviews']) . ' loaded.');
            } else {
                $fail('Unknown service.');
            }
            redirect($back);

        case 'test':
            require_can('settings', 'edit');
            if ($service === 'ga4') {
                $superOnly();
                $msg = cms_ga4_test();
            } elseif ($service === 'zoho') {
                $r = cms_zoho_feed(true);
                if (!$r['ok']) {
                    $fail($r['error']);
                }
                $msg = 'Zoho Sites feed answered with ' . count($r['posts']) . ' posts.';
            } elseif ($service === 'gbp') {
                $r = cms_gbp_reviews(true);
                $msg = 'Google Business Profile answered: ' . $r['total'] . ' reviews' . ($r['location']['title'] !== '' ? ' for ' . $r['location']['title'] : '') . '.';
            } else {
                $fail('Unknown service.');
            }
            activity_log('settings', null, null, 'Tested the ' . strtoupper($service) . ' connection (success)');
            flash($msg);
            redirect($back);

        case 'ga4_connect':
            // Connect and Reconnect: send the Super Admin to Google's consent screen.
            $superOnly();
            if (!cms_ga4_oauth_client()) {
                $fail('Add ga4_oauth_client_id and ga4_oauth_client_secret to the private configuration first (see Settings → Integrations).');
            }
            header('Location: ' . cms_ga4_oauth_begin($back), true, 303);
            exit;

        case 'ga4_disconnect':
            $superOnly();
            cms_ga4_oauth_disconnect();
            activity_log('settings', null, null, 'Disconnected Google Analytics (Google account)');
            flash('Google Analytics disconnected. The stored authorisation was revoked at Google and deleted.'
                . (cms_ga4_auth_mode() === 'service_account' ? ' Reports now use the service account.' : ''));
            redirect($back);

        case 'ga4_property':
            $superOnly();
            $id = trim((string) ($_POST['property_manual'] ?? '')) ?: (string) ($_POST['property'] ?? '');
            $name = '';
            try {
                foreach (cms_ga4_properties() as $p) {
                    if ($p['id'] === preg_replace('#^properties/#', '', $id)) {
                        $name = $p['name'];
                    }
                }
            } catch (CmsIntegrationError $e) {
                // Listing is optional (needs the Admin API); a typed ID is checked by the test below.
            }
            cms_ga4_set_property($id, $name);
            activity_log('settings', null, null, 'Selected GA4 property ' . preg_replace('/\D/', '', $id) . ' for Website Analytics');
            try {
                flash('GA4 property saved. ' . cms_ga4_test());
            } catch (CmsIntegrationError $e) {
                $fail('GA4 property saved, but it could not be read: ' . $e->getMessage());
            }
            redirect($back);

        case 'ga4_properties':
            $superOnly();
            $n = count(cms_ga4_properties(true));
            flash($n . ' GA4 propert' . ($n === 1 ? 'y' : 'ies') . ' found for the connected Google account.');
            redirect($back);

        case 'gbp_connect':
            $superOnly();
            if (!cms_gbp_client()) {
                $fail(cms_gbp_problem());
            }
            $_SESSION['cms_gbp_state'] = bin2hex(random_bytes(24));
            header('Location: ' . CMS_GOOGLE_AUTH_URL . '?' . http_build_query([
                'client_id' => cms_gbp_client()['id'], 'redirect_uri' => cms_gbp_redirect_uri(), 'response_type' => 'code',
                'scope' => CMS_GBP_SCOPE, 'access_type' => 'offline', 'prompt' => 'consent', 'include_granted_scopes' => 'false',
                'state' => $_SESSION['cms_gbp_state'],
            ]), true, 303);
            exit;

        case 'gbp_disconnect':
            $superOnly();
            cms_gbp_disconnect();
            activity_log('settings', null, null, 'Disconnected Google Business Profile');
            flash('Google Business Profile disconnected. The stored authorisation was revoked and deleted.');
            redirect($back);

        case 'gbp_reply':
        case 'gbp_reply_delete':
            require_can('reviews', 'edit');
            $name = (string) ($_POST['review'] ?? '');
            $review = preg_match('#^accounts/\d+/locations/\d+/reviews/[A-Za-z0-9_\-]+$#', $name) ? cms_gbp_find_review($name) : null;
            if (!$review) {
                $fail('That review was not found on Google. Refresh the list and try again.');
            }
            if ($do === 'gbp_reply') {
                $text = clean_multiline((string) ($_POST['reply'] ?? ''), 4096);
                if ($text === '') {
                    $fail('Write a reply first.');
                }
                cms_gbp_reply($name, $text);
                activity_log('edited', null, null, ($review['reply'] ? 'Updated' : 'Posted') . ' the owner reply to the Google review by ' . $review['reviewer']);
                flash('Reply published on Google. It can take a few minutes to appear on Google Maps and Search.');
            } else {
                cms_gbp_delete_reply($name);
                activity_log('deleted', null, null, 'Removed the owner reply to the Google review by ' . $review['reviewer']);
                flash('Reply removed from Google.');
            }
            redirect($back);

        case 'gbp_import':
            require_can('reviews', 'create');
            $name = (string) ($_POST['review'] ?? '');
            $review = preg_match('#^accounts/\d+/locations/\d+/reviews/[A-Za-z0-9_\-]+$#', $name) ? cms_gbp_find_review($name) : null;
            if (!$review) {
                $fail('That review was not found on Google. Refresh the list and try again.');
            }
            $existed = (bool) db_val('SELECT id FROM cms_reviews WHERE import_key = ?', ['gbp:' . $review['id']]);
            $id = cms_gbp_import_review($review);
            if (!$existed) {
                activity_log('created', 'review', $id, 'Copied the Google review by ' . $review['reviewer'] . ' into website testimonials (draft)');
                flash('Copied as a draft testimonial. Check it and publish it when ready.');
            } else {
                flash('This review is already a website testimonial.', 'info');
            }
            redirect(url('reviews/edit', ['id' => $id]));

        default:
            $fail('Unknown action.');
    }
} catch (CmsIntegrationError $e) {
    $fail($e->getMessage());
}

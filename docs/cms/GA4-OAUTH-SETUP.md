# Website Analytics: sign in with Google (OAuth 2.0)

The WMS Website Analytics page reads Google Analytics 4 through the official **Google Analytics
Data API**. It can now be authorised by signing in with a Google account (for example the account
that owns the GA4 property) instead of a service account. The service account still works as an
optional alternative.

| Item | Value |
| --- | --- |
| Google Cloud project | `modern-door-516511-p9` |
| OAuth client type | Web application |
| **Authorised redirect URI** | `https://wms.finedots.in/settings/ga4-oauth.php` |
| Authorised JavaScript origins | none needed (the flow runs on the server) |
| Scope | `https://www.googleapis.com/auth/analytics.readonly` (only this one) |
| Offline access | yes (`access_type=offline`, `prompt=consent`) for a refresh token |
| PKCE | S256, plus a one-time `state` bound to the signed-in Super Admin |
| APIs to enable | Google Analytics Data API, Google Analytics Admin API (property list) |
| Website tag | `G-T6S8KZQ256`, unchanged |
| Private config | `/home/u809267209/domains/finedots.in/private/finedots-cms.php` |
| Stored authorisation | `/home/u809267209/domains/finedots.in/private/ga4-oauth.json` (0600, refresh token AES-256-GCM encrypted) |

## 1. Google Cloud setup (about 10 minutes)

Sign in to <https://console.cloud.google.com/> with the account that manages the project, and
select project **modern-door-516511-p9** at the top.

1. **Enable the APIs.** APIs & Services → Library. Search and enable:
   * **Google Analytics Data API**
   * **Google Analytics Admin API** (lets the WMS list your GA4 properties; without it you type the
     property ID by hand)
2. **Branding.** Google Auth Platform (APIs & Services → OAuth consent screen) → Branding:
   * App name: `FineDots WMS`
   * User support email: your Gmail address
   * App home page: `https://www.finedots.in/`
   * Privacy policy: `https://www.finedots.in/privacy-policy.php`
   * Authorised domains: `finedots.in`
   * Developer contact email: your Gmail address
   * Save. Every required field must be filled, otherwise "Publish app" stays greyed out.
3. **Audience.** Google Auth Platform → Audience:
   * User type: **External** (a personal Gmail account cannot use "Internal").
   * Publishing status: press **Publish app** and confirm, so the status is **In production**.
     This removes the 7-day limit: in "Testing", Google expires refresh tokens 7 days after
     consent and the WMS would ask you to reconnect every week.
4. **Data access.** Google Auth Platform → Data Access → Add or remove scopes → tick
   `.../auth/analytics.readonly` ("See and download your Google Analytics data") → Update → Save.
   Do not add any other scope.
5. **Create the OAuth client.** Google Auth Platform → Clients → **Create client**:
   * Application type: **Web application**
   * Name: `FineDots WMS Analytics`
   * Authorised JavaScript origins: leave empty
   * Authorised redirect URIs → Add URI: `https://wms.finedots.in/settings/ga4-oauth.php`
     (exactly this, https, no trailing slash, `.php` included)
   * Create. Copy the **Client ID** and **Client secret** (or download the JSON). Google shows the
     secret only once; keep it somewhere private, never in GitHub, email or chat.

### About verification

`analytics.readonly` is a sensitive scope. An app that is **In production** but not verified
still works: on the consent screen Google shows "Google hasn't verified this app". Press
**Advanced → Go to FineDots WMS (unsafe)** and continue. That warning is expected for a private
tool used by one account. An unverified app can be authorised by at most 100 Google accounts over
its lifetime, which does not matter here.

You only need Google's verification (privacy policy, domain ownership in Search Console, a short
demo video, a few days of review) if you want to remove that warning. It is optional and does not
affect refresh-token lifetime.

## 2. GA4 access

The Google account you sign in with must have at least **Viewer** access to the GA4 property
(GA4 → Admin → Property access management). The owner of the property already has it.

The numeric property ID is under GA4 → Admin → Property details (a number such as `412345678`).
It is not the `G-T6S8KZQ256` measurement ID.

## 3. Private configuration on Hostinger

hPanel → File Manager → `domains/finedots.in/private/finedots-cms.php`. Inside `return [ ... ];`
add the two lines below with your values, then save. Leave the rest of the file unchanged.

```php
    'ga4_oauth_client_id' => 'xxxxxxxx.apps.googleusercontent.com',
    'ga4_oauth_client_secret' => 'GOCSPX-xxxxxxxx',
```

Optional keys:

```php
    'ga4_oauth_login_hint' => 'you@gmail.com',  // pre-selects this account on Google's screen
    'ga4_auth_mode' => 'auto',                  // auto | oauth | service_account
```

Existing service-account keys (`ga4_property_id`, `ga4_service_account_json`) can stay. With
`'auto'` a connected Google account is used first; after **Disconnect** the service account takes
over again if it is configured.

## 4. Upload the update

Upload the incremental ZIP (`finedots-wms-ga4-oauth-<commit>.zip`) to
`/home/u809267209/domains/finedots.in/` in File Manager and **Extract** there. Its folders mirror
the server, so only these files are replaced (see FILES.txt in the ZIP):

* `public_html/wms/includes/integrations.php`
* `public_html/wms/analytics/index.php`
* `public_html/wms/settings/index.php`
* `public_html/wms/settings/ga4-oauth.php` (new: the redirect URI page)
* `public_html/wms/integrations/action.php`
* `public_html/wms/dashboard.php`
* `tools/wms-deploy-check.php`
* `private/finedots-cms.GA4-OAUTH-KEYS.example.php` (template only, no values)

Nothing else changes: no database migration, no website file, no tracking tag.

## 5. Connect

1. Sign in to <https://wms.finedots.in/> as a **Super Admin**.
2. Website Analytics → **Connect Google Analytics** (or Settings → Integrations).
3. Choose the Google account, allow "See and download your Google Analytics data".
4. Back in the WMS: if the account sees one GA4 property it is selected automatically; otherwise
   choose it under Settings → Integrations → **GA4 property** → Save property.
5. **Test connection** confirms a real report was read. The dashboard chips and the Integrations
   row show the real status: Connected, Error, Not connected or Reconnect needed.

Buttons (Super Admin only): Connect, Reconnect, Disconnect (revokes the token at Google and
deletes it), Test connection, Save property, Reload property list.

## 6. Security notes

* Client ID and secret live only in the private configuration outside public_html (or the
  server environment variables `FD_GA4_OAUTH_CLIENT_ID` / `FD_GA4_OAUTH_CLIENT_SECRET`).
* The refresh token is encrypted with AES-256-GCM (key derived from the application secret, or a
  random key in `private/ga4-oauth.key`) and saved with permissions 600. Access tokens are cached
  for under an hour in the private cache folder. Nothing is written to logs, the database or the
  page source.
* Connect is a POST with the portal's CSRF token. The callback accepts a code only with the
  matching one-time `state` from the same signed-in Super Admin, within 10 minutes, and the code
  is exchanged with a PKCE verifier that never leaves the server.
* If Google rejects the refresh token (revoked in the Google account, unused for 6 months, or the
  app was left in Testing), the token is deleted, reports stop, and the WMS shows
  **Reconnect needed**. Press Reconnect.
* To remove access from the Google side: Google Account → Security → Your connections to
  third-party apps & services → FineDots WMS → Delete all connections.

## 7. Troubleshooting the callback

**"The Google authorisation could not be verified"** was caused by the WMS session cookie being
`SameSite=Strict`: the browser left it off Google's redirect back to
`settings/ga4-oauth.php`, PHP started a new empty session and its cookie replaced the signed-in
one, so the pending state and PKCE verifier were lost. Since this fix:

* The session cookie is `SameSite=Lax` (still `Secure`, `HttpOnly`, host-only `__Host-FDWMS`,
  same timeout). Lax sends it on top-level GET navigations such as Google's redirect, and still
  withholds it from cross-site POSTs, frames and background requests; every state-changing WMS
  request is POST + CSRF token. Signed-in users get the new cookie automatically on their next page.
* The OAuth callback pages never create a session. If a browser still omits the cookie, the page
  reloads itself once (same-site), which carries the existing cookie.
* The error message now names the reason, for example `(state mismatch)`.

Diagnostics are written to `/home/u809267209/domains/finedots.in/private/wms-oauth-diagnostics.log`
(permissions 600, outside public_html). Each line has the event and only safe facts, for example:

```
2026-12-14T12:24:36+05:30 [ga4] connect_started uid=1 session=9ac8dce6c2 samesite=Lax redirect_uri=https://wms.finedots.in/settings/ga4-oauth.php
2026-12-14T12:24:36+05:30 [ga4] callback_connected uid=1 hop=no session=9ac8dce6c2 session_changed=no age_s=14
```

`session` is a one-way fingerprint, not the session ID. Codes, states, tokens and secrets are
never written. Rejection reasons:

| reason | meaning |
| --- | --- |
| `pending_state_missing` | no Connect is pending in this session (started in another browser, already used, or the session was replaced) |
| `state_mismatch` | the state from Google does not match the pending one |
| `different_user` | another WMS user pressed Connect |
| `state_expired` | more than 10 minutes between Connect and Google's return |
| `not_signed_in` | the WMS session timed out while at Google |
| `no_session_cookie_after_reload` | the browser blocks the WMS cookie (check cookie settings for wms.finedots.in) |
| `callback_token_exchange_failed` | Google rejected the code exchange (its message is included, e.g. redirect URI mismatch) |

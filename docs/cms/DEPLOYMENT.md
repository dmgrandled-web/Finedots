# Deploying the FineDots CMS

> **The portal has moved to https://wms.finedots.in/** (source in `wms/`). For its deployment
> follow [WMS-DEPLOYMENT.md](WMS-DEPLOYMENT.md). This file remains the background for the
> database, import and integrations; where it says `public_html/website-manager/` or
> `finedots.in/website-manager`, use the WMS site instead.

Steps 1–7 install the CMS (Phase 2–3), step 8 connects the public website (Phase 4) and step 9
connects Google Analytics, Google Business Profile and the Zoho feed (Phase 5). The public website
keeps working exactly as before until step 8.

For the go-live itself, follow the short ordered checklist in
[PRODUCTION-RUNBOOK.md](PRODUCTION-RUNBOOK.md); it uses the deployment package from
`php tools/cms-build-deploy-package.php` and the read-only server check `tools/cms-deploy-check.php`. These steps are for when you decide
to install it on Hostinger; nothing here has been run on the live server.

## What the migration does and does not do

`migrations/cms/20261209_01_cms_schema.mysql.sql`

* Creates only tables whose names start with `cms_` (`CREATE TABLE IF NOT EXISTS`), and seeds
  roles, default permissions, categories and settings with `INSERT IGNORE`.
* Never drops, alters, truncates or writes to existing tables (newsletter, employees, managers,
  users, OTP, sessions, portal settings, `blog_comments`, ...).
* Safe to run twice; the second run changes nothing.

## 1. Back up first

In hPanel → Databases → phpMyAdmin, select `u809267209_FineDots` → **Export** → Quick → SQL →
Go, and keep the file. (hPanel → Backups also offers a database backup.)

## 2. Run the migration

phpMyAdmin → select `u809267209_FineDots` → **Import** → choose
`migrations/cms/20261209_01_cms_schema.mysql.sql` → Go. Check that the `cms_*` tables appear.

## 3. Upload the files

Upload `public_html/website-manager/` and `public_html/uploads/cms/` (with its `.htaccess` and
`.gitignore`) to the same paths under `public_html` on the server. The root `.htaccess` does
not need to change. Make sure `public_html/uploads/cms/` is writable by PHP (755).

## 4. Private configuration (outside public_html)

Copy `docs/cms/finedots-cms.example.php` to
`/home/<account>/domains/finedots.in/private/finedots-cms.php` (the folder that already holds
`finedots-secrets.php`), `chmod 600`, and set:

* `'enabled' => true`
* `'setup_token' => '<random 48 characters>'` only if you will use browser setup (step 5).
* `'mail_from'` if invitation and reset emails should be sent.

Database credentials are **not** needed in this file: the CMS reads `DB_HOST`, `DB_NAME`,
`DB_USER` and `DB_PASS` from the existing `finedots-secrets.php`. When you rotate the database
password, update it in that one file and the CMS follows. The CMS does not use `APP_SECRET`.

## 5. Create the first Super Admin

Either:

* **SSH**: `php tools/cms-create-admin.php "Your Name" you@finedots.in` (upload `tools/` outside
  `public_html`, for example next to `private/`). The password is typed interactively.
* **Browser**: open `https://finedots.in/website-manager/setup.php`, enter the setup token,
  your name, email and password. The page works only while no CMS user exists. Then remove
  `setup_token` from the private config.

Invite everyone else from **User Management**; each person sets their own password from a
one-time link.

## 6. Import the existing website content

Make sure the backup from step 1 is recent, then either:

* over SSH, from the repository folder (outside `public_html`):
  `php tools/cms-import-content.php --dry-run`, check the list, then
  `php tools/cms-import-content.php`; or
* signed in as the Super Admin: Settings → Backup & recovery → **Preview import**, check the
  list, then **Import now**. If the repository's `migrations/` folder is not on the server, the
  screen asks for `migrations/cms/content/website-content.json` to be uploaded instead.

The import only adds rows to `cms_*` tables, skips anything already imported and changes nothing
on the public site. Running it again is safe. The mapping is described in
[CONTENT-MAPPING.md](CONTENT-MAPPING.md).

## 7. Check

* `https://finedots.in/website-manager/` → sign-in page; responses carry `X-Robots-Tag: noindex`.
* `https://finedots.in/website-manager/includes/db.php` → 403.
* Upload an image in the Media Library; open its URL; it should display.
* Products, Solutions, Blogs, Downloads and Testimonials list the imported items as Published.
* Settings → System shows the database as connected and the upload folder as writable.

## 8. Connect the public website (Phase 4)

1. Upload the changed public files: `public_html/.htaccess`, `public_html/includes/cms.php`,
   `public_html/includes/cms-templates/`, `public_html/cms-page.php`, `public_html/sitemap.php`,
   and the updated pages (`index.php`, `products.php`, `solutions.php`, `blogs.php`,
   `downloads.php`, `case-studies.php`, `includes/navbar.php`, `includes/footer.php`,
   `products/*.php`, `solutions/*.php`, `blogs/*.php`). With `public_enabled` still false they
   render exactly as before, so this step is safe on its own.
2. Run the migration file again (it only adds the new `cms_preview_tokens` table; everything
   else is `IF NOT EXISTS` / `INSERT IGNORE`).
3. Make sure PHP can create `private/cms-cache/` next to `finedots-cms.php` (the folder outside
   `public_html`). If it cannot, the cache falls back to the server's temp folder.
4. Set `'public_enabled' => true` in `private/finedots-cms.php`.
5. Check: the home, products, solutions, downloads and blog pages look the same as before;
   `https://www.finedots.in/sitemap.xml` lists the product, solution and blog pages; editing a
   product heading in the CMS and publishing it shows on the product page at once; "Preview"
   shows a draft without publishing it; Settings → System says the public website reads the CMS.

## 9. Connect Google Analytics, Google Business Profile and the Zoho feed (Phase 5)

Phase 5 changes only files inside `public_html/website-manager/` and adds no database tables. The
server needs PHP's `curl` and `openssl` extensions (standard on Hostinger). Credentials go only in
`private/finedots-cms.php` or files next to it, never in `public_html`, Git or chat.

**Zoho Sites blogs.** Nothing to set up. Blogs shows the Zoho posts read-only and Settings →
Integrations shows whether the feed answered.

**Google Analytics 4 (read-only reports).**
1. In Google Cloud Console, pick or create a project and enable the **Google Analytics Data API**.
2. IAM & Admin → Service accounts → create one (no roles needed) → Keys → Add key → JSON. Upload
   the file to the private folder, for example `private/ga4-service-account.json`, permissions 600.
3. In Google Analytics: Admin → Property access management → add the service account's email
   (`…@….iam.gserviceaccount.com`) with the **Viewer** role.
4. Admin → Property details: copy the numeric **Property ID**.
5. In `private/finedots-cms.php` set `'ga4_property_id'` and `'ga4_service_account_json'` (full
   path to the key file). The portal refuses a key file inside `public_html`.
6. Settings → Integrations → Google Analytics 4 → **Test connection**. Website Analytics then
   shows the reports.

**Google Business Profile (reviews and owner replies).**
1. Google gives Business Profile API access per Cloud project on request (the "Business Profile
   API" access form; until it is approved the quota is 0 and the CMS shows Google's error).
2. In the same project enable the **My Business Account Management API**, **My Business Business
   Information API** and **Google My Business API** (reviews).
3. OAuth consent screen: External, add the scope `https://www.googleapis.com/auth/business.manage`,
   and publish the app ("In production"). In "Testing" mode Google expires the authorisation after
   7 days.
4. Credentials → Create OAuth client ID → Web application. Authorised redirect URI: the address
   shown under Google Business Profile in Settings → Integrations, normally
   `https://finedots.in/website-manager/settings/google-auth.php` (use the host name you sign in on).
5. Set `'gbp_client_id'` and `'gbp_client_secret'` in the private config.
6. Signed in as Super Admin: Settings → Integrations → **Authorise with Google**, and sign in with
   the Google account that owns or manages the Business Profile. The long-lived token is saved as
   `private/gbp-oauth.json` (permissions 600). If that account manages several locations, set
   `'gbp_location'` as the message on screen explains.
7. Reviews → Google Business Profile shows the reviews. Replies posted there are public on Google.

**Undo.** Remove the `ga4_*` lines to stop reading Analytics. "Disconnect" under Google Business
Profile revokes the Google authorisation and deletes `private/gbp-oauth.json` (access can also be
removed in the Google account under Security → third-party connections). Testimonials already
copied from Google stay as normal testimonials.

## Rollback

* To stop the website reading the CMS at once: set `'public_enabled' => false`. Every page
  renders its written content again (the files are unchanged otherwise).
* To take the portal offline at once: set `'enabled' => false` (HTTP 503) or delete the
  `website-manager` folder.
* The `cms_*` tables can stay; nothing else uses them. To remove them completely, restore the
  backup from step 1 or drop only the `cms_*` tables in phpMyAdmin.

## Notes

* If the database is unreachable, public pages show their written content and log the error;
  they never show an error page because of the CMS.
* Pages created in the CMS, renamed pages and the sitemap rely on the rules added to
  `public_html/.htaccess` (section 5b).

# FineDots WMS: move to wms.finedots.in and deploy

The management portal (CMS) moves from `https://www.finedots.in/website-manager/` to its own
website, `https://wms.finedots.in/`. Nothing about its screens, data, users or permissions
changes. Both sites keep using the central MySQL database `u809267209_FineDots`, and media keeps
living in the website's `uploads/cms/` folder, so every existing image and document URL stays the
same and publishing still needs no GitHub commit or redeployment.

```
Project (GitHub dmgrandled-web/Finedots, VS Code)      Hostinger  /home/u809267209/domains/
├── public_html/   official website                    ├── finedots.in/
├── wms/           WMS portal (was public_html/         │   ├── public_html/   website (+ uploads/cms media)
│                  website-manager/)                    │   └── private/       website config, content cache
├── private/       local config (git-ignored)           └── wms.finedots.in/
├── migrations/                                             ├── public_html/   = wms/ from the project
├── tools/                                                  ├── private/       WMS config (DB, keys)
└── docs/                                                   ├── tools/         checks, admin CLI
                                                            └── migrations/
```

`u809267209` is the account name taken from the database prefix. Use the path hPanel's File
Manager shows if it differs.

## 1. WMS source folder

`wms/` at the project root. It is the complete application (all PHP files and assets), moved with
`git mv` so `git log --follow wms/<file>` still shows each file's history.

## 2. Hostinger document root (do this first)

A subdomain added under **Domains → Subdomains** gets a folder *inside* the main site
(`domains/finedots.in/public_html/wms`), which is what hPanel shows now. That does not separate
the WMS from the website, so it does not meet the requirement. Hostinger's own help recommends
the other method, adding the subdomain as **its own website**, which gives it an independent
document root `domains/wms.finedots.in/public_html` with its own settings
([Hostinger: create a subdomain](https://www.hostinger.com/support/1583405-how-to-create-and-delete-subdomains/)).

Plan check: this needs a plan that allows more than one website (Premium, Business or Cloud).
In hPanel, **Websites → Add website** is available only when the plan has a free website slot.
If it is not offered, the plan does not support it: upgrade, or see "If the plan allows one
website only" below.

Steps in hPanel:

1. **Websites → finedots.in → Manage → Domains → Subdomains**: delete the `wms` subdomain that
   points to `/public_html/wms`. (Deleting the subdomain does not delete the database or the main
   site. If the `public_html/wms` folder was created and is empty, delete it in File Manager.)
2. **Websites → Add website** → choose to use an existing domain → enter `wms.finedots.in` →
   choose an empty PHP/HTML website (skip any website builder or WordPress installer).
3. File Manager now shows `domains/wms.finedots.in/public_html`. Create
   `domains/wms.finedots.in/private` next to it (permissions 700).
4. DNS: the A record `wms → 89.116.133.211` already exists. In the new website's dashboard,
   check that the website IP shown by hPanel is the same. If hPanel shows a different IP, update
   the A record to that IP.
5. **Security → SSL**: install the free SSL certificate for `wms.finedots.in` (section 8).

Cross-site file access: the WMS reads `domains/finedots.in/public_html/includes/cms.php` and
writes media to `domains/finedots.in/public_html/uploads/cms`. Both websites run as the same
account user, so this works unless PHP's `open_basedir` restricts each website to its own
folder. `tools/wms-deploy-check.php` prints `open_basedir` and fails clearly if the website
folder is not reachable. If that happens, ask Hostinger support to allow the WMS website to
access `/home/u809267209/domains/finedots.in` (or to set `open_basedir` to `/home/u809267209`).

If the plan allows one website only: the WMS still works with the nested folder
(`public_html/wms`), but it is then inside the website's document root, which is what this move is
meant to avoid. Not recommended; tell me before choosing this so I can add the extra host
rules it needs.

## 3. Files to upload to wms.finedots.in

Build the package (from the project root, after pulling this branch):

```
php tools/wms-build-deploy-package.php --out=.
```

It writes `finedots-wms-deploy-<commit>.zip` whose folders match Hostinger exactly:

| In the zip | Upload to | What |
|---|---|---|
| `wms.finedots.in/public_html/` | `domains/wms.finedots.in/public_html/` | the whole WMS, including `.htaccess` and `robots.txt` |
| `wms.finedots.in/tools/` | `domains/wms.finedots.in/tools/` | `wms-deploy-check.php` (read-only check), `cms-create-admin.php`, `cms-import-content.php`, `cms-migrate-zoho-blogs.php` |
| `wms.finedots.in/migrations/` | `domains/wms.finedots.in/migrations/` | SQL migrations and the content bundle (Settings → Backup & recovery) |
| `wms.finedots.in/private/finedots-cms.example.php` | template only | copy into `finedots-cms.php` (section 5), then delete the example |

`FILES.txt` in the zip lists every file with its size. Upload the zip to
`domains/wms.finedots.in/` in File Manager and use **Extract**, then move the folders into
place; that keeps hidden files like `.htaccess`, which drag-and-drop uploads sometimes skip.

The complete WMS file list is everything under `wms/` in the repository:
`.htaccess`, `robots.txt`, `index.php`, `login.php`, `logout.php`, `dashboard.php`, `action.php`,
`preview.php`, `search.php`, `setup.php`, `forgot-password.php`, `set-password.php`, and the
folders `account/`, `activity/`, `analytics/`, `api/`, `assets/` (css, js, fonts, images),
`blogs/`, `downloads/`, `includes/`, `integrations/`, `media/`, `products/`, `reviews/`,
`settings/`, `solutions/`, `trash/`, `users/`.

## 4. Files for the official website (www.finedots.in)

| File | When | Change |
|---|---|---|
| `public_html/cms-cache-purge.php` | with the WMS upload | **new**. Signed endpoint that lets the WMS empty the website's LiteSpeed page cache after a change (POST only, HMAC-signed, 404 until a secret is configured). |
| `public_html/.htaccess` | **only after step 7** | one rule added near the top: `RewriteRule ^website-manager(/.*)?$ - [G,L]` (410 Gone). Add the rule by hand (text in `finedots.in/htaccess-retire-website-manager.txt` in the zip) rather than uploading the whole file, so other live `.htaccess` changes are kept. |
| `domains/finedots.in/private/finedots-cms.php` | with the WMS upload | add `cache_purge_secret` (section 5). |

No other website file changes. Homepage, animations, carousel, navbar, footer, Instagram grid,
CPQ, SalesIQ, forms, comments, analytics, SEO and PageSpeed work are untouched.

Order with the open pull requests: this branch is built on PR 7 (native blogs) and must merge
after it. If PR 7's website files and its migration are not live yet, deploy PR 7 first
(its migration `20261210_01_blog_native.mysql.sql` only creates tables if they are missing).

## 5. Private configuration

`domains/wms.finedots.in/private/finedots-cms.php`, permissions 600. Start from a copy of the
website's existing `domains/finedots.in/private/finedots-cms.php` (it already holds the database
and integration settings), then add or change these keys. Template:
[wms-private-config.example.php](wms-private-config.example.php).

```php
'enabled'          => true,
'wms_base_url'     => 'https://wms.finedots.in',     // WMS_BASE_URL
'public_site_url'  => 'https://www.finedots.in',     // PUBLIC_SITE_URL
'public_site_root' => '/home/u809267209/domains/finedots.in/public_html', // PUBLIC_SITE_ROOT_PATH
'cache_purge_secret' => '<64 random hex characters>',
'db_host' => 'localhost', 'db_name' => 'u809267209_FineDots', 'db_user' => '…', 'db_pass' => '…',
```

Derived automatically: `WMS_ROOT_PATH` (the WMS folder), `MEDIA_STORAGE_PATH`
(`public_site_root/uploads/cms`) and `PUBLIC_MEDIA_URL` (`public_site_url/uploads/cms`). Media
paths are stored in the database relative to the website root, so these follow the website.

Generate the purge secret once (`php -r "echo bin2hex(random_bytes(32));"`) and put the same
value in both private files (`cache_purge_secret` in the website's `finedots-cms.php` too).

Also move these from `domains/finedots.in/private/` to `domains/wms.finedots.in/private/` if
they exist, and update their paths in the WMS config: the GA4 service-account key
(`ga4_service_account_json`), `gbp-oauth.json`, `blog-migration-report.json`. The website does
not use them.

Google Business Profile: add `https://wms.finedots.in/settings/google-auth.php` as an
**Authorised redirect URI** on the OAuth client in Google Cloud Console. If reviews stop syncing,
click **Authorise with Google** again in Settings → Integrations.

Remove `'setup_token'` if it is still present. Nothing in these files is ever committed: the root
`.gitignore` excludes `private/`, `finedots-cms.php`, `finedots-secrets.php` and key files.

## 6. Database

Same database, `u809267209_FineDots`. No new database, no new tables, no data changes: the move
needs **no SQL migration**. Existing administrators and their password hashes work unchanged
(everyone signs in once more, because the session cookie is new).

Restricted permissions: neither the website nor the WMS creates, alters or drops tables at run
time. In hPanel → Databases → the database → **Change** next to Access, set the user to
**Read and write** (SELECT, INSERT, UPDATE, DELETE) instead of Full access
([Hostinger: change database user permissions](https://www.hostinger.com/support/4564363-how-to-change-permissions-for-a-database-user-in-hostinger/)).
Switch it back to Full access only while running a future migration. A read-only user is not
possible for the website, because it writes blog comments and newsletter sign-ups.

## 7. Media storage and permissions

- Media stays in `domains/finedots.in/public_html/uploads/cms/YYYY/MM/`. Existing URLs such as
  `https://www.finedots.in/uploads/cms/2026/12/…webp` do not change. Product, solution, blog,
  author, testimonial images and PDFs/brochures all use this folder.
- `uploads/cms/.htaccess` blocks scripts, HTML and SVG from running. Keep it.
- Folders 755, files 644. `domains/*/private` 700, config files 600.
- The WMS writes only to `uploads/cms/` and the website's `private/cms-cache/`. Both sites run
  as the same Hostinger user, so this is enforced by the application, not by file permissions;
  no extra write permission is needed anywhere.
- Code deployments never touch `uploads/cms/`: it is not in Git (only its `.htaccess` and
  `.gitignore` are), neither package contains it, and the website package never deletes
  files. Never delete or replace `public_html/uploads/` when uploading code.

## 8. SSL verification

After installing the certificate (section 2, step 5), wait a few minutes, then check:

- `https://wms.finedots.in/login.php` shows the padlock and the sign-in page.
- `http://wms.finedots.in/` redirects to `https://` (the WMS `.htaccess` forces HTTPS).
- Browser dev tools → Application → Cookies: after signing in, the cookie is `__Host-FDWMS`,
  host `wms.finedots.in` (no leading dot), Secure, HttpOnly, SameSite Strict.
- Response headers on any page include `Strict-Transport-Security`, `X-Robots-Tag: noindex`,
  and no `Access-Control-Allow-Origin`.
- Optionally, run [SSL Labs](https://www.ssllabs.com/ssltest/) for `wms.finedots.in`.

## 9. Deployment order (production)

Nothing below is done yet; each step waits for your go-ahead.

1. **Backup** (section 13).
2. Create the WMS website and SSL (section 2).
3. Upload the WMS package (section 3) and the website's `cms-cache-purge.php` (section 4).
4. Create both private config entries (section 5).
5. Over SSH: `cd ~/domains/wms.finedots.in && php tools/wms-deploy-check.php` → no FAIL lines.
   Without SSH, open `https://wms.finedots.in/login.php` and continue.
6. Verify: sign in at `https://wms.finedots.in/login.php`; open `https://wms.finedots.in/`
   (dashboard when signed in, sign-in page when not); open each module; edit a product title
   and publish, confirm it on www.finedots.in, then change it back; upload an image in the Media
   Library and open its URL; preview a draft blog; sign out.
7. **Retire the old location** after step 6 passes: add the 410 rule to the website's
   `.htaccess` (section 4), then move `public_html/website-manager/` out of the web root (it is
   already in the backup) and delete it. Check that
   `https://www.finedots.in/website-manager/login.php`, `/website-manager/api/media-upload.php`
   and `/website-manager/includes/db.php` all answer **410**.
8. Run `php tools/wms-deploy-check.php` again: it reports the old folder as removed and the 410
   rule as present.

Shared website files that stay: `public_html/includes/cms.php`, `includes/zoho-blogs.php`,
`includes/blog-native.php`, `includes/blog-author.php`, `includes/cms-templates/`,
`cms-page.php`, `sitemap.php` and `uploads/cms/`. The website needs them to show CMS content.

## 10. Localhost startup commands

Windows, PowerShell, PHP 8.2, from the project folder (`Finedots Website file`). Both apps read
`private\finedots-cms.php` (already ignored by Git). Make sure it points to the local
database only and contains:

```php
<?php
return [
    'enabled' => true,
    'public_enabled' => true,
    'db_host' => '127.0.0.1', 'db_name' => 'fd_cms_dev', 'db_user' => 'root', 'db_pass' => '',
    'wms_base_url' => 'http://127.0.0.1:8001',
    'public_site_url' => 'http://127.0.0.1:8000',
];
```

(Keep your existing local `db_user`/`db_pass`. If you used `$env:FD_DB_*` variables before,
they still work and take priority; set them in both terminals.)

Terminal 1, public website:

```powershell
cd "C:\path\to\Finedots Website file"
php -S 127.0.0.1:8000 -t public_html tools/dev-router.php
```

Terminal 2, WMS:

```powershell
cd "C:\path\to\Finedots Website file"
php -S 127.0.0.1:8001 -t wms tools/dev-router-wms.php
```

Open `http://127.0.0.1:8001/login.php` and sign in with your existing local administrator.
Publish a change and reload `http://127.0.0.1:8000/` to see it. Locally the cache purge call is
optional; add the same `cache_purge_secret` to test it. Optional server-style check:
`php tools/wms-deploy-check.php --local`.

## 11. Production login URL

`https://wms.finedots.in/login.php` (and `https://wms.finedots.in/` redirects there when signed
out). Invitation and password-reset emails now link to `https://wms.finedots.in/...`.

## 12. What changed in the code

- `wms/includes/bootstrap.php`: central configuration (section 5), host-only `__Host-FDWMS`
  session cookie, HSTS, CSP allowing the website origin for previews and images, refuses
  `//host` redirects in `?next=`, clear 503 if the website folder is missing.
- `wms/includes/public-site.php` (new): signed cache purge call to the website; image paths in
  rich text are shown as public URLs in the editors and saved root-relative (`/uploads/cms/...`)
  exactly as before.
- Media, import, Zoho migration and integrations use `PUBLIC_SITE_ROOT_PATH`/`MEDIA_STORAGE_PATH`
  instead of "the folder above the CMS". Key files must be outside both document roots.
- Email and Google OAuth links use `WMS_BASE_URL`, never the request's Host header.
- Logos, favicon and font are bundled in `wms/assets/`, so the portal loads nothing from the
  website except media previews.
- `wms/.htaccess`: HTTPS only, no directory listing, internal folders and data files blocked,
  no scripts under `assets/`, noindex, HSTS, no CORS. `wms/robots.txt`: `Disallow: /`.
- Website: `cms-cache-purge.php` (new), 410 rule for `/website-manager` in `.htaccess`.
- Local: `tools/dev-router-wms.php` (new); `tools/dev-router.php` answers 410 for
  `/website-manager`.
- Tools: `wms-deploy-check.php`, `wms-build-deploy-package.php` (new); the admin, import, seed
  and Zoho tools find the WMS in the project and in the server layout.

Unchanged: all screens, modules, roles and permissions, CSRF protection, login rate limiting,
prepared SQL statements, HTML sanitising, upload validation, draft preview tokens, activity log,
recycle bin and version history.

## 13. Backup and rollback

Before step 3:

1. hPanel → **Files → Backups**: generate a full backup (files and database).
2. phpMyAdmin → `u809267209_FineDots` → **Export** (quick, SQL) and keep the file on your PC.
3. File Manager: compress `domains/finedots.in/public_html/website-manager` to a zip, then move
   the zip to `domains/finedots.in/backups/` (create it; it is outside `public_html`, so it can
   not be downloaded from the web). Download a copy to your PC as well.
4. Download `domains/finedots.in/public_html/.htaccess` and `domains/finedots.in/private/finedots-cms.php`.

Rollback (no data is lost in any case; content lives in the database):

- **WMS problem before step 7:** the old `/website-manager/` is still running; keep using it and
  set `'enabled' => false` in the WMS private config (the WMS then answers 503).
- **Problem after step 7:** remove the `website-manager` 410 rule from the website's
  `.htaccess`, extract the backup zip back to `public_html/website-manager/`, and sign in there.
- **Cache purge errors:** remove `cache_purge_secret` from both private files; pages then refresh
  when the page cache expires.
- **Remove the WMS completely:** delete the `wms.finedots.in` website in hPanel (the database
  and the main website are not affected).

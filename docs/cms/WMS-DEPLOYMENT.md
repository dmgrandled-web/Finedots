# FineDots WMS: deploy to wms.finedots.in on Hostinger

> For a complete redeployment of the website **and** the WMS in one package, use
> [HOSTINGER-REDEPLOY.md](HOSTINGER-REDEPLOY.md) and `php tools/build-deploy-package.php`.
> This page stays as the reference for the WMS-only package and the hosting structure.

The management portal (WMS) runs at **https://wms.finedots.in/** and the official website stays
at **https://www.finedots.in/**. Both use the central MySQL database `u809267209_FineDots`, and
media stays in the website's `uploads/cms/` folder, so every existing image and document URL is
unchanged and publishing needs no GitHub commit or redeployment.

## 1. Hosting structure

Hostinger support confirmed that the Premium plan cannot give `wms.finedots.in` its own website
folder. The subdomain's document root is:

```
/home/u809267209/domains/finedots.in/public_html/wms/
```

The repository keeps its own layout; only the server layout differs:

```
Project (GitHub / VS Code)               Hostinger  /home/u809267209/domains/finedots.in/
├── public_html/   website                ├── public_html/          website (www.finedots.in)
├── wms/           WMS source    ──────►  │   ├── wms/              WMS = document root of wms.finedots.in
├── private/       local config           │   ├── uploads/cms/      media (shared, never deployed over)
├── migrations/                           │   └── website-manager/  old CMS (removed in step 8)
├── tools/                                ├── private/              config + secrets for both (outside public_html)
└── docs/                                 ├── tools/                server check, admin CLI
                                          └── migrations/
```

How the WMS stays separate even though its folder is inside `public_html`:

- **Host lock, three layers.** `public_html/wms/.htaccess` answers 404 to any host name other
  than `wms.finedots.in`; the website's `public_html/.htaccess` answers 404 for `/wms` on every
  other host; and the WMS's PHP code answers 404 before starting a session, setting a cookie or
  touching the database when the request's host is not `wms.finedots.in`. So
  `https://www.finedots.in/wms/`, `https://finedots.in/wms/`, the server IP and any other name
  get **404**.
- **Parent `.htaccess`.** Apache/LiteSpeed also read `public_html/.htaccess` for requests to the
  subdomain. Its rewrite rules (force www, remove trailing slash, strip `.php`) do not apply
  inside `wms/`, because `wms/.htaccess` has its own `RewriteEngine On`, and section 0c adds a
  stop rule for the subdomain as a second safeguard. `wms/.htaccess` also switches off the
  website's LiteSpeed page cache for the portal. (Tested on an Apache copy of this layout; see
  section 15.)
- **Secrets stay outside `public_html`.** The WMS reads
  `/home/u809267209/domains/finedots.in/private/finedots-cms.php`, the private file the website
  and the old CMS already use. Nothing secret is placed in `public_html/wms/`.
- **Session cookie.** `__Host-FDWMS`, host-only for `wms.finedots.in` (never sent to
  www.finedots.in), Secure, HttpOnly, SameSite=Strict. CSRF protection, login rate limiting,
  roles and permissions are unchanged.

## 2. Backup first (nothing is overwritten before this)

1. hPanel → **Websites → finedots.in → Files → Backups**: generate a new backup (files and
   database) and wait until it is listed.
2. hPanel → **Databases → phpMyAdmin** → `u809267209_FineDots` → **Export** (Quick, SQL). Save
   the file on your PC.
3. **File Manager**, in `/home/u809267209/domains/finedots.in/`:
   - create the folder `backups` (next to `public_html`, so it cannot be opened from the web);
   - right-click `public_html/website-manager` → **Compress** → zip, then move the zip into
     `backups/`;
   - download `public_html/.htaccess` and `private/finedots-cms.php` to your PC.
4. Open `public_html/wms/` and note what is in it. Hostinger may have put a placeholder there
   (for example `default.php`); move any such file into `backups/`.

## 3. Build the deployment package (Windows PowerShell)

In VS Code, open a PowerShell terminal in the project folder and pull the latest `main`:

```powershell
cd "C:\path\to\Finedots Website file"
git pull
php tools/wms-build-deploy-package.php
```

It writes `finedots-wms-deploy-<commit>.zip` in the project folder (Git ignores it). It needs
PHP's zip extension: if PHP says it is missing, enable the line `extension=zip` in `php.ini`
(`php --ini` shows where that file is) and run it again. The generator reads every file
directly from Git as raw bytes, checks that nothing is empty and that images and fonts have
valid signatures, writes `SHA256SUMS.txt`, and reopens the zip to compare every entry with Git.
It never includes credentials, `private/` contents, databases or backups.

## 4. Upload locations

The zip's top folder `finedots.in/` mirrors `/home/u809267209/domains/finedots.in/`:

| In the zip | On Hostinger | What |
|---|---|---|
| `finedots.in/public_html/wms/` | `/home/u809267209/domains/finedots.in/public_html/wms/` | the complete WMS: PHP, CSS, JS, fonts, images, `.htaccess`, `robots.txt`, `includes/.htaccess` |
| `finedots.in/public_html/cms-cache-purge.php` | `/home/u809267209/domains/finedots.in/public_html/` | new website file: page-cache purge endpoint |
| `finedots.in/tools/` | `/home/u809267209/domains/finedots.in/tools/` | `wms-deploy-check.php` (read-only check) and the admin, import and Zoho CLI tools |
| `finedots.in/migrations/cms/` | `/home/u809267209/domains/finedots.in/migrations/cms/` | SQL files and content bundle (same as already on the server; nothing to run) |
| `finedots.in/private/finedots-cms.WMS-KEYS.example.php` | do not upload | the keys to add in section 5 |
| `finedots.in/htaccess-additions.txt` | do not upload | the lines to add in section 6 |

How to upload with File Manager: upload the zip to `/home/u809267209/domains/finedots.in/`,
right-click → **Extract** into a new folder `deploy-tmp`, then move
`deploy-tmp/finedots.in/public_html/wms/*` into `public_html/wms/`,
`deploy-tmp/finedots.in/public_html/cms-cache-purge.php` into `public_html/`, and the contents of
`deploy-tmp/finedots.in/tools/` and `.../migrations/` into the existing `tools/` and
`migrations/`. Extracting keeps hidden files such as `.htaccess`, which drag-and-drop uploads
sometimes skip. Delete `deploy-tmp` and the zip afterwards. Do not touch `public_html/uploads/`.

`FILES.txt` in the zip lists every file and its size.

## 5. Private configuration

File: `/home/u809267209/domains/finedots.in/private/finedots-cms.php` (permissions 600). It
already holds `enabled`, `public_enabled`, the database settings and the Google/Zoho settings.
Open it in File Manager (**Edit**) and add these lines inside `return [ ... ];`:

```php
    'wms_base_url'       => 'https://wms.finedots.in',   // WMS_BASE_URL: the only host the portal answers on
    'public_site_url'    => 'https://www.finedots.in',   // PUBLIC_SITE_URL: website links, previews, media URLs
    'cache_purge_secret' => '<64 random characters>',     // see section 9
```

Optional (found automatically on this layout): `'public_site_root' =>
'/home/u809267209/domains/finedots.in/public_html'` (PUBLIC_SITE_ROOT_PATH). Derived
automatically: `WMS_ROOT_PATH` = `public_html/wms`, `MEDIA_STORAGE_PATH` =
`public_html/uploads/cms`, `PUBLIC_MEDIA_URL` = `https://www.finedots.in/uploads/cms`.

Adding these keys does not change the website or the old `/website-manager`. Keep `'enabled' =>
true` (it lets the portal run), and remove `'setup_token'` if it is still there.

Google Business Profile: in Google Cloud Console → the OAuth client → **Authorised redirect
URIs**, add `https://wms.finedots.in/settings/google-auth.php` (keep the old one until step 8).

## 6. `.htaccess` changes

- `public_html/wms/.htaccess` comes with the package: host lock, HTTPS only, no directory
  listing, internal folders and data files blocked, no scripts under `assets/`, noindex, HSTS,
  no CORS, LiteSpeed page cache off.
- `public_html/.htaccess` (website): **add lines, do not replace the file.** Open it in File
  Manager and paste the lines from `htaccess-additions.txt` directly below the existing line
  `RewriteRule ^quote(/.*)?$ - [END]`:
  - **Part 1 (step 4):** section 0c. `/wms` answers 404 on www.finedots.in and finedots.in, and
    the subdomain is kept away from the website's redirects.
  - **Part 2 (step 8 only, after verification):** section 0a. `/website-manager` answers 410 Gone.

## 7. Database

Same database, `u809267209_FineDots`. No new database, no table changes, no data changes, **no
SQL migration**. Administrators and their password hashes are reused (everyone signs in once
more, because the session cookie is new). The connection settings are the existing ones in
`private/finedots-cms.php` (or `private/finedots-secrets.php` next to it); nothing is copied.

Optional hardening: neither application creates or alters tables at run time, so in hPanel →
Databases → the database → **Change** next to Access you can set the user to **Read and write**
instead of Full access ([Hostinger guide](https://www.hostinger.com/support/4564363-how-to-change-permissions-for-a-database-user-in-hostinger/)).
Switch back to Full access only while running a future migration.

## 8. Media storage

- New uploads go to `public_html/uploads/cms/YYYY/MM/` (MEDIA_STORAGE_PATH) and are served at
  `https://www.finedots.in/uploads/cms/...` (PUBLIC_MEDIA_URL), exactly like the old CMS.
  Product, solution, blog, author and testimonial images and PDF brochures all use this folder.
- `uploads/cms/.htaccess` stops anything in it from running as code. Keep it.
- Permissions: folders 755, files 644; `private/` 700; `private/finedots-cms.php` 600.
- The WMS writes only to `uploads/cms/` and `private/cms-cache/`. The package never includes
  `uploads/cms/`, so uploaded files are never overwritten or deleted by a deployment.

## 9. Cache purge

Publishing clears the website's content cache (`private/cms-cache/`) directly. The website's
LiteSpeed page cache is emptied through `https://www.finedots.in/cms-cache-purge`, which accepts
only a POST signed with `cache_purge_secret` (HMAC-SHA256, valid 5 minutes) and answers 404 until
the secret is set. Create the secret once, in PowerShell or an SSH session:

```
php -r "echo bin2hex(random_bytes(32));"
```

and paste the 64 characters as `cache_purge_secret` (section 5). The WMS and the website read the
same private file, so there is nothing to keep in sync.

## 10. Step-by-step deployment

Each step waits for the previous one; the old CMS keeps working until step 8.

1. **Backup** (section 2).
2. **SSL:** hPanel → **Security → SSL**: make sure `wms.finedots.in` has an active certificate
   (install the free one if not). Do not change DNS or the subdomain.
3. **Upload** the package (section 4).
4. **Website `.htaccess` part 1** (section 6) and **private keys** (section 5).
5. **Server check** (if SSH is enabled under hPanel → Advanced → SSH Access):
   ```
   cd ~/domains/finedots.in
   php tools/wms-deploy-check.php
   ```
   Expect `Layout: hostinger` and no FAIL lines (one WARN about the old `website-manager` folder
   is expected until step 8). Without SSH, continue with step 6.
6. **Security verification** (section 11).
7. **Functional verification:** sign in at `https://wms.finedots.in/login.php`; open
   `https://wms.finedots.in/` (dashboard when signed in, sign-in page when signed out); open each
   module; edit a product title, publish, check www.finedots.in, change it back; upload an image in
   the Media Library and open its URL; preview a draft blog; sign out.
8. **Retire the old CMS** (only after 6 and 7 pass): add **part 2** to the website `.htaccess`,
   check that `https://www.finedots.in/website-manager/login.php` answers 410, then delete
   `public_html/website-manager/` (its zip is in `backups/`). Run the server check again: it
   reports the old folder as removed.

## 11. Security verification

| Open | Expected |
|---|---|
| `https://wms.finedots.in/login.php` | sign-in page, padlock shown |
| `http://wms.finedots.in/login.php` | redirects to `https://wms.finedots.in/login.php` |
| `https://wms.finedots.in/` | redirects to the sign-in page (dashboard when signed in) |
| `https://www.finedots.in/wms/login.php` | 404 |
| `https://finedots.in/wms/login.php` | 404 |
| `https://wms.finedots.in/includes/db.php` | 403 |
| `https://wms.finedots.in/assets/` | 403 (no listing) |
| `https://wms.finedots.in/robots.txt` | `Disallow: /` |
| `https://www.finedots.in/cms-cache-purge` | 405 (GET refused) |
| `https://www.finedots.in/website-manager/login.php` | old CMS until step 8, then 410 |

In the browser's developer tools after signing in: cookie `__Host-FDWMS` for host
`wms.finedots.in` (no leading dot), Secure, HttpOnly, SameSite Strict; responses carry
`Strict-Transport-Security` and `X-Robots-Tag: noindex` and no `Access-Control-Allow-Origin`.

## 12. Localhost testing (unchanged)

Windows, PowerShell, PHP 8.2, local database `fd_cms_dev` only. `private\finedots-cms.php`
in the project needs `'enabled' => true`, `'public_enabled' => true`, your local `db_*` values,
`'wms_base_url' => 'http://127.0.0.1:8001'` and `'public_site_url' => 'http://127.0.0.1:8000'`.

```powershell
# Terminal 1: website
cd "C:\path\to\Finedots Website file"
php -S 127.0.0.1:8000 -t public_html tools/dev-router.php

# Terminal 2: WMS
cd "C:\path\to\Finedots Website file"
php -S 127.0.0.1:8001 -t wms tools/dev-router-wms.php
```

Open `http://127.0.0.1:8001/login.php` with your local administrator. Changes published there
show on `http://127.0.0.1:8000/`. `http://127.0.0.1:8000/wms/` answers 404 like production. The
host lock is off on the PHP development server (set `$env:FD_WMS_ENFORCE_HOST="1"` before
starting terminal 2 to try it). Optional check: `php tools/wms-deploy-check.php --local`.

## 13. Backup and rollback

No step changes database content, so a rollback never loses content edits.

- **WMS misbehaves before step 8:** keep using the old `/website-manager/`. To take the WMS
  offline, move the contents of `public_html/wms/` into `backups/` (the subdomain then shows
  nothing). Do not set `'enabled' => false` for this: the old CMS reads the same switch.
- **Website `.htaccess` problem:** remove the lines you added, or upload the copy you downloaded
  in section 2.
- **After step 8:** remove part 2 from the website `.htaccess`, extract the
  `backups/website-manager` zip back to `public_html/website-manager/`, and sign in there.
- **Cache purge errors** (logged as "website cache purge failed"): remove `cache_purge_secret`;
  pages then refresh when the 10-minute page cache expires.
- **Full restore:** hPanel → Backups → restore the backup from section 2.

## 14. Files changed for this hosting layout

- `wms/includes/bootstrap.php`: private folder outside public_html for the nested layout,
  website folder detection, PHP host lock, and the website's responsive-image filter switched
  off for portal pages (it added `/assets/r/` image URLs that only exist on www.finedots.in).
- `wms/.htaccess`: host lock; resets what the website's `.htaccess` would pass down.
- `public_html/.htaccess`: section 0c; `wms` excluded from the page cache.
- `tools/wms-build-deploy-package.php`: new layout, Windows-safe, verified output.
- `tools/wms-deploy-check.php`: detects the Hostinger layout and checks the host rules.
- `tools/cms-create-admin.php`, `tools/cms-import-content.php`, `tools/cms-migrate-zoho-blogs.php`,
  `tools/cms-dev-seed.php`: find the WMS in `public_html/wms`.
- `tools/dev-router.php`: `/wms` answers 404 locally, like production.
- `docs/cms/wms-private-config.example.php`, `docs/cms/finedots-cms.example.php`,
  `private/README.md`, this guide.
- `.gitignore`: repaired after a merge (it had started ignoring `*.sql` migration files).

No WMS screen, website page, database table or media file changed.

## 15. How this was tested

- Local: both apps on ports 8000 and 8001 against a MariaDB copy of the schema with imported
  content; all 24 WMS screens, media upload, blog with inline image, product edit, preview,
  sign-out, anonymous and CSRF checks.
- Hostinger copy: the package from section 3 extracted into
  `domains/finedots.in/{public_html,public_html/wms,private,tools}` and served by Apache 2.4 with
  HTTPS for `www.finedots.in`, `finedots.in` and `wms.finedots.in` (document root
  `public_html/wms`), using the repository's `.htaccess` files. Every screen loaded on
  `wms.finedots.in`; publishing and media showed on `www.finedots.in`; the purge endpoint
  answered 204 to the WMS's signed requests; `/wms` on www and the bare domain, another host name
  pointed at the folder, and the PHP lock alone each gave 404; `/website-manager` gave 410; the
  server check passed.
- Not tested: Hostinger itself (no access from here). LiteSpeed follows the same `.htaccess`
  rules as Apache, but section 11 on the live site is the real confirmation.

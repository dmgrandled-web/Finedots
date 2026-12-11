# FineDots — clean redeployment of the website and the WMS (Hostinger File Manager)

This guide comes with the package `finedots-deploy-<commit>.zip`, built by
`php tools/build-deploy-package.php`. Inside the zip it is `_deploy/README-FIRST.md`.
`_deploy/MANIFEST.md` lists exactly what is uploaded, kept, replaced and removed later.

| What | Where on Hostinger |
|---|---|
| Domain folder | `/home/u809267209/domains/finedots.in/` |
| Website (www.finedots.in) | `domains/finedots.in/public_html/` |
| WMS (wms.finedots.in) | `domains/finedots.in/public_html/wms/` (the subdomain's document root) |
| Private configuration | `domains/finedots.in/private/finedots-cms.php` |
| Database | `u809267209_FineDots` (kept as it is) |

What the package does **not** touch: uploaded media (`public_html/uploads/`), brochures and documents,
everything in `private/` (database, newsletter, Google and Zoho settings, administrator accounts),
employee portal data, the CPQ `config.js`, the `/kpi` app and the old `/website-manager`. Extracting a zip
only adds and replaces files; it never deletes anything. No database table is reset or recreated.

Budget about one hour. Do it at a quiet time of day.

---

## Step 0 — Build the package (on your PC, once)

In PowerShell, in your project folder (the one with `public_html`, `wms`, `tools`):

```powershell
git pull
php tools/build-deploy-package.php
```

It needs PHP's zip extension: if PHP says it is missing, enable the line `extension=zip` in `php.ini`
(`php --ini` shows where that file is) and run it again. It prints each check and ends with `Package: ...\finedots-deploy-<commit>.zip` and its SHA-256.
If your upload limit is smaller than the zip, use `php tools/build-deploy-package.php --split-mb=200`:
it also writes `...-part1of3.zip` and so on, which are uploaded and extracted the same way, one after the other.
The zip is ignored by Git and is never committed.

## Step 1 — Back up (do not skip)

1. hPanel → **Websites → finedots.in → Backups**: generate a new backup and wait until it is listed.
2. hPanel → **Databases → phpMyAdmin** → select `u809267209_FineDots` → **Export** → Quick → SQL → **Export**.
   Keep the downloaded `.sql` file on your PC.
3. **File Manager** → open `domains/finedots.in/`:
   - right-click `public_html` → **Compress** → zip → name it `public_html-before-redeploy.zip`, then download it;
   - open `private/`, download `finedots-cms.php` (and `finedots-secrets.php`) to your PC. Do not email them.
4. In `public_html/`, also download `.htaccess` on its own (turn on **Show hidden files** in File Manager settings).

## Step 2 — Upload

1. File Manager → `domains/finedots.in/` (the folder that contains `public_html` and `private`, not inside them).
2. **Upload** → choose `finedots-deploy-<commit>.zip`. Wait for 100 %.
3. Optional check: the size shown matches the file on your PC.

## Step 3 — Optional: compare with the live site first (needs SSH)

If you have SSH (hPanel → Advanced → SSH Access), you can see exactly what will change before anything does:

```bash
cd ~/domains/finedots.in
mkdir _staging && cd _staging && unzip -q ../finedots-deploy-*.zip && cd ..
php _staging/tools/deploy-compare.php --package=_staging --live=.
```

It lists changed, new and identical files and any `.htaccess` rule that exists only on the live server.
Most of those are older versions of rules the package has updated (for example caching or compression lines);
only a rule you do not recognise at all, such as one added by Hostinger support, needs copying.
If it shows a live-only rule you still need (for example one added by Hostinger support), add that line to
`_staging/public_html/.htaccess` and use `_staging` for step 4 instead of the zip. Remove `_staging` afterwards.
Without SSH, open the downloaded live `.htaccess` and the package's `public_html/.htaccess` side by side
(for example in VS Code: right-click → Compare) and look for lines that are only in the live one.

## Step 4 — Extract

1. File Manager → `domains/finedots.in/` → right-click the zip → **Extract**.
2. Extract into the **current folder** `domains/finedots.in/` — not into a new folder named after the zip.
   If File Manager asks about existing files, choose **Replace / Overwrite**.
3. Check the result:
   - `public_html/wms/index.php`, `public_html/wms/.htaccess` and `public_html/wms/includes/.htaccess` exist
     (hidden files on);
   - `public_html/.htaccess` contains the line `RewriteRule ^wms(/.*)?$ - [R=404,L]`;
   - `public_html/uploads/` still contains your images and documents;
   - `private/` contains your existing `finedots-cms.php` **and** the new `finedots-cms.TEMPLATE.php`.

The website now runs the new code. Quickly open https://www.finedots.in/ to confirm it loads.

## Step 5 — Configure and enable the WMS

This is what fixes "The FineDots management portal is not available yet.": the WMS stays closed until the
private configuration says `'enabled' => true`.

1. File Manager → `domains/finedots.in/private/` → right-click `finedots-cms.php` → **Edit**.
   - If the file does not exist: copy `finedots-cms.TEMPLATE.php` to `finedots-cms.php` and edit that copy.
2. Inside `return [ ... ];` make sure these lines exist (add the missing ones; do not change the
   database, Google, Zoho or newsletter lines that are already there):

   ```php
   'enabled' => true,
   'wms_base_url' => 'https://wms.finedots.in',
   'public_site_url' => 'https://www.finedots.in',
   'cache_purge_secret' => 'PASTE-64-RANDOM-LETTERS-AND-DIGITS-HERE',
   ```

   For `cache_purge_secret`, create a random value on your PC in PowerShell with
   `php -r "echo bin2hex(random_bytes(32));"` (64 characters) and paste it. It stays only in this file.
   Keep `'public_enabled'` as it is for now.
3. **Save**. Right-click the file → **Permissions** → `600`.
4. Open https://wms.finedots.in/ — the sign-in page appears.
   If it still says "not available yet": hPanel → **Advanced → PHP error logs** (or the file
   `public_html/wms/error_log`) has a line starting `FineDots WMS: portal closed because ...` that names the
   exact file it read and what is missing.

## Step 6 — Database migrations (only if something is missing)

1. phpMyAdmin → select `u809267209_FineDots` → **SQL** tab.
2. Open `_deploy/check-migrations.sql` from the package (File Manager → Edit, copy everything), paste, **Go**.
   It only reads.
3. **No rows** → all migrations are applied; run nothing.
   Rows → for each `run_file` listed, open that file from `domains/finedots.in/migrations/` in File Manager,
   copy its contents into the SQL tab and click **Go**. They only create missing tables and add missing default
   settings (CREATE TABLE IF NOT EXISTS, INSERT IGNORE); existing data and administrator accounts are untouched.
   Run them in the order listed. Then run the check again: no rows.

## Step 7 — Test the WMS

1. https://wms.finedots.in/ → sign in with your **existing** administrator email and password.
2. Open each menu: Dashboard, Products, Solutions, Blogs, Downloads, Reviews, Media, Users, Activity, Settings.
3. Products → open one → change the title slightly → **Save draft** → **Preview** (the website preview opens) →
   **Publish** → open the product on https://www.finedots.in/ (the new title shows) → change it back and publish.
4. Media → upload a small image → open its URL; it is under `https://www.finedots.in/uploads/cms/...`.
5. Blogs → open an article → Preview. Sign out.

If anything fails, set `'enabled' => false` again (the WMS closes, the website is unaffected) and see
"If something goes wrong".

## Step 8 — Test the website and security

Website (on a computer and a phone): home, Products and a product page, Solutions and a solution page,
Blogs and one article, Downloads (open a brochure), About, Contact (send a test message), newsletter sign-up,
`/quote`, `/portal`, Zoho SalesIQ chat button. Everything must look and behave exactly as before.

Security (open each in a private window):

| Address | Expected |
|---|---|
| https://www.finedots.in/wms/ | 404 |
| https://finedots.in/wms/ | 404 (or redirect to www, then 404) |
| http://wms.finedots.in/ | redirects to https://wms.finedots.in/ |
| https://wms.finedots.in/includes/bootstrap.php | 403 or 404 |
| https://wms.finedots.in/.htaccess | 403 or 404 |
| https://www.finedots.in/includes/cms.php | 403 or 404 |
| https://wms.finedots.in/robots.txt | `Disallow: /` |
| https://www.finedots.in/website-manager/ | still the old CMS (retired in step 9) |

After signing in to the WMS, browser developer tools → Application → Cookies should show only `__Host-FDWMS`
for `wms.finedots.in`, marked Secure and HttpOnly, and no WMS cookie for `.finedots.in`.

With SSH, `php tools/wms-deploy-check.php` from `domains/finedots.in` checks all of this read-only and
prints PASS / WARN / FAIL (WARN about the old `/website-manager` is expected until step 9).

## Step 9 — After a few days of normal use: retire the old CMS and tidy up

Only when everything above has worked:

1. Back up `public_html/website-manager/` (Compress → download).
2. Edit `public_html/.htaccess`: replace the comment block `0a. (Not active yet.)` with the lines in
   `_deploy/htaccess-retire-website-manager.txt`. https://www.finedots.in/website-manager/ now answers 410 Gone.
3. Delete `public_html/website-manager/`.
4. Optionally delete the development leftovers listed in `_deploy/MANIFEST.md`, section 4, if they exist on the server.
5. Delete `_deploy/` and the uploaded zip from `domains/finedots.in/`. Keep `migrations/` and `tools/` (outside the
   website, not reachable from a browser).
6. If you want the website to show CMS content, set `'public_enabled' => true` in `private/finedots-cms.php`.

## If something goes wrong

| Problem | Fix |
|---|---|
| WMS shows "not available yet" | Step 5; read the `FineDots WMS: portal closed because ...` line in the PHP error log |
| WMS shows 404 on wms.finedots.in | `wms_base_url` must be exactly `https://wms.finedots.in`; `public_html/wms/.htaccess` must exist |
| WMS shows 500 | PHP error log; PHP version 8.1 or newer in hPanel → Advanced → PHP Configuration |
| Images do not upload | `public_html/uploads/cms/` must exist and be writable (permissions 755) |
| Website changes appear late | `cache_purge_secret` missing; pages then refresh within one hour |
| Website looks wrong after extracting | Extract `public_html-before-redeploy.zip` over `public_html/` and restore the old `.htaccess` |
| Everything | hPanel → Backups → restore the backup from step 1 (files), and import the `.sql` export only if data was damaged |

To close the WMS at once at any time: `'enabled' => false` in `private/finedots-cms.php`.
The migrations only add tables, so a database rollback is never needed for this deployment.

No step in this guide deletes media, private files or database data. Deleting the old CMS (step 9) is the only
removal, and it happens only after verification and a backup.

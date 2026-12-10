# FineDots CMS: production runbook (Phase 6)

> **Superseded for the portal location:** the CMS now runs at https://wms.finedots.in/ from
> `wms/`. Use [WMS-DEPLOYMENT.md](WMS-DEPLOYMENT.md). This runbook is kept for history.

The exact order for putting the CMS on finedots.in (Hostinger). Each stage can be stopped and
undone on its own, and the public website looks the same until stage C. Plan about an hour.
`DEPLOYMENT.md` has the background for each step.

**What you need:** hPanel access, phpMyAdmin, the deployment package
`finedots-cms-deploy-<version>.zip` (built with `php tools/cms-build-deploy-package.php`), and
optionally SSH (Hostinger Premium/Business plans) for the automatic checks.

The package mirrors the domain folder (`/home/<account>/domains/finedots.in/`):

| In the zip | What it is |
|---|---|
| `public_html/website-manager/` | the CMS (54 files, new) |
| `public_html/...` other files | 27 changed website files and 9 new ones (reader, templates, sitemap) |
| `migrations/cms/` | the database migration and the content to import (outside public_html) |
| `tools/` | create-admin, import and the deployment check, plus `deploy-manifest.json` |
| `FILES.txt` | the list of every file and whether it is new or replaces one |

It contains no passwords, keys or private config.

## A. Before you start

1. **Rotate the credentials that were in the public Git history.** The repository is public and
   earlier commits contained the database password and `APP_SECRET`. Dependencies checked:
   * `APP_SECRET` is only checked for length by the employee portal (`portal/api/config.php`,
     `db.php`, `index.php`); nothing is signed or encrypted with it, so replacing it logs nobody
     out and breaks nothing. Put a new random value of 48+ characters in
     `private/finedots-secrets.php`.
   * The database password is read from `private/finedots-secrets.php` by the employee portal,
     and the CMS reuses it from there. Change it in hPanel → Databases → the database user →
     Change password, then immediately update `DB_PASS` in `private/finedots-secrets.php`. The
     employee portal is unavailable only for the seconds in between.
   * Never paste either value into chat, GitHub or a document.
2. **Back up the database:** hPanel → Databases → phpMyAdmin → select `u809267209_FineDots` →
   Export → Quick → SQL → Go. Keep the file.
3. **Back up the website files:** hPanel → File Manager → right-click `public_html` → Compress →
   Zip, then download the zip.
4. **Check the server (SSH, optional but recommended).** Upload `tools/cms-deploy-check.php` and
   `tools/deploy-manifest.json` from the package into `tools/` in the domain folder, then:
   ```bash
   cd ~/domains/finedots.in && php tools/cms-deploy-check.php --stage=before
   ```
   It is read-only. A line "live file differs from GitHub main" means someone edited that page
   directly on the server; stop and send that file for comparison before uploading, or the
   upload would overwrite the edit. Without SSH, compare the 27 "REPLACE" files in `FILES.txt`
   by hand only if pages were edited on the server outside GitHub.

## B. Install the CMS (the website does not change)

5. **Upload:** File Manager → open the domain folder (the one that contains `public_html`) →
   Upload the zip → right-click → Extract → into this same folder, overwrite. The pages look the
   same because the CMS reader is off until stage C; `/website-manager` answers 503 for now.
6. **Private config:** in `private/` (next to `finedots-secrets.php`) create `finedots-cms.php`
   from the template `finedots-cms.example.php` (in `docs/cms/` on GitHub; it holds no secrets) with `'enabled' => false` and
   `'public_enabled' => false`. Leave the `db_*` lines out (it reuses the existing database
   settings). Set permissions to 600.
7. **Database migration:** phpMyAdmin → `u809267209_FineDots` → Import → choose
   `migrations/cms/20261209_01_cms_schema.mysql.sql` from the unzipped package on your computer →
   Go. It only creates `cms_*` tables and fills their defaults; it never changes, drops or
   writes to existing tables, and running it twice is harmless.
8. **First Super Admin:** with SSH:
   `php tools/cms-create-admin.php "Your Name" you@finedots.in` (it asks for the password).
   Without SSH: add `'setup_token' => '<random 32+ characters>'` to the private config, set
   `'enabled' => true`, open `https://finedots.in/website-manager/setup.php`, and remove the
   token line afterwards.
9. **Open the portal:** set `'enabled' => true`, sign in at
   `https://finedots.in/website-manager`, and invite the other users from User Management.
10. **Import the website content:** Settings → Backup & recovery → Preview import → Import now
    (6 products, 9 solutions, 2 blogs, 8 downloads, 7 testimonials). Nothing on the website changes.
11. **Check:** Settings → System shows the database connected and the CMS tables installed. With
    SSH: `php tools/cms-deploy-check.php --stage=after` should end with 0 failed.

## C. Switch the website to read the CMS

12. Set `'public_enabled' => true` in `private/finedots-cms.php`.
13. Check in a private browser window: home page (testimonials, product cube), Products and two
    product pages, Solutions and one solution page, Downloads, Blogs and one article, the menu and
    footer, and `https://finedots.in/sitemap.xml`. They should look exactly as before.
14. Publish test: change a product's subtitle in the CMS, Publish, reload the product page (it
    changes at once), then restore the previous version from the item's history and publish again.

## D. Integrations (any time later)

Google Analytics 4, Google Business Profile and the Zoho feed: `DEPLOYMENT.md` step 9. Google's
Business Profile API approval can take about 10 business days, so request it early.

## E. Undo

| Problem | Do this |
|---|---|
| A page looks wrong after stage C | Set `'public_enabled' => false`: every page shows its written content again at once. |
| The portal must go offline | Set `'enabled' => false` (HTTP 503) or delete `public_html/website-manager`. |
| The uploaded pages must go back | Extract the `public_html` backup zip from step 3 over the folder. |
| The CMS tables must go | Drop only the `cms_*` tables in phpMyAdmin, or import the step 2 backup. |

## F. Afterwards

* Merge pull request 5 into `main`, so GitHub matches what runs on the site.
* Delete the uploaded zip from the File Manager.
* Keep the step 2 and 3 backups until the site has run well for a few weeks.

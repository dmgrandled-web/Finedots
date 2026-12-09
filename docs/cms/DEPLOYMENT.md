# Deploying the FineDots CMS (Phase 2)

Phase 2 adds the CMS database tables and real sign-in. The public website keeps working exactly
as before: it does not read the CMS tables until Phase 4. These steps are for when you decide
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

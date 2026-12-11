# FineDots CMS (WMS, Website Management System)

Management portal for finedots.in. The source is in `wms/` at the project root (outside the
website's `public_html/`). On Hostinger it is uploaded to `public_html/wms/`, the document root of
the subdomain, and answers only at `https://wms.finedots.in/`.
It shares the central database and the website's `uploads/cms/` media folder with
www.finedots.in. Moving it from `public_html/website-manager/` and deploying it are described in
[WMS-DEPLOYMENT.md](WMS-DEPLOYMENT.md). Where older sections below say `website-manager/`, read `wms/`.

## Status: Phase 5 — Google Analytics, Zoho blogs and Google reviews

**Native blog management.** Blogs are now written, previewed and published in the CMS, with
authors, categories and tags, a rich editor, autosave, revisions, comment moderation and a
repeatable Zoho Sites migration. The website switches from the Zoho feed to the CMS with a
Super Admin setting that also serves as the rollback. See [BLOGS.md](BLOGS.md).

**Phase 5 (integrations).** Nothing is shown as connected until a real request has succeeded,
and no number is ever estimated: without a working connection the screens say why.

* **Website Analytics** reads GA4 through the official Data API with a read-only service account
  (signed with PHP's OpenSSL, no SDK). Totals, users and sessions over time (daily, weekly or
  monthly, with hover details and a table view), channels, top pages, devices, countries and the
  conversion events GA4 actually recorded. Reports are cached for 15 minutes; the dashboard shows
  real 30-day visitors. The website itself currently sends only GA4's automatic events, so the
  quote/contact/newsletter conversions show "Not recorded" until the site sends such events.
* **Zoho Sites posts** are no longer listed under Blogs: they are migrated into the CMS instead
  (Blogs → Zoho migration, see [BLOGS.md](BLOGS.md)).
* **Google Business Profile**: once a Super Admin authorises with the profile owner's Google
  account, the Reviews screen shows the real reviews, lets editors post, edit or remove the
  owner reply, and copies a review into website testimonials as a draft to check and publish.
  Customer reviews themselves cannot be changed. This needs Google to approve Business Profile
  API access for the Cloud project first.
* **Settings → Integrations** and the dashboard show each connection's real state (Connected,
  Error with Google's reason, Not connected with what is missing) and a "Test connection" button.
* Credentials stay in the private config (and `private/gbp-oauth.json`), are never shown, logged
  or stored in the database. Code: `includes/integrations.php`, `integrations/action.php`,
  `settings/google-auth.php`. Setup steps: [DEPLOYMENT.md](DEPLOYMENT.md#9-connect-google-analytics-google-business-profile-and-the-zoho-feed-phase-5).
* Tests use `tools/dev-mock-apis.php`, a local stand-in for the Google and Zoho endpoints; the
  portal only talks to it when `FD_API_MOCK_BASE` is set under PHP's built-in server.

### Phase 4: the website reads published CMS content

**Phase 4 (live site integration).** Public pages read published content from the CMS once the
private config sets `'public_enabled' => true`. Until then, or whenever the database cannot be
reached, every page renders exactly as written.

* The written pages keep their design. A CMS field replaces the page's own text only after it is
  changed and published, so the site looks identical right after the import (checked by rendering
  every connected page with and without the CMS and comparing the HTML).
* What each page takes from the CMS is listed in [CONTENT-MAPPING.md](CONTENT-MAPPING.md):
  headings, hero images, SEO and sharing tags, product specifications, blog articles, the
  Products page cards, downloads, homepage testimonials, and the product and solution links in
  the menus and footer.
* Products, solutions and blog posts created in the CMS get their own page at
  `/products|solutions|blogs/<slug>` from shared templates built from the existing designs
  (`public_html/includes/cms-templates/`), and are added to listings, menus and the sitemap.
* Hidden or deleted pages answer 404, permanently deleted ones 410, and a changed slug 301 to the
  new URL (a written page keeps its own design at the new URL).
* **Preview:** "Preview" in the editor opens the real page with the saved draft, through a link
  that works for 30 minutes, is marked noindex and is never cached.
* `/sitemap.xml` is built from published content (it also fixes three wrong URLs in the old
  file). The public reader caches content in `private/cms-cache/` for up to 5 minutes and every
  change in the CMS clears it, so a publish shows immediately.
* Public code: `public_html/includes/cms.php` (read-only, prepared statements, no session),
  `public_html/cms-page.php`, `public_html/sitemap.php` and two rules in `public_html/.htaccess`.
  Locally, `php -S 127.0.0.1:8000 ../tools/dev-router.php` from `public_html` mimics those rules.

**Phase 3 (content migration).** The site's current content is extracted into
`migrations/cms/content/website-content.json` (6 products, 9 solutions, 2 local blogs,
8 downloads, 7 testimonials, 281 image and file references) and imported into the CMS as
published items. What came from where, and the decisions to confirm, are in
[CONTENT-MAPPING.md](CONTENT-MAPPING.md).

* `php tools/cms-extract-content.php` rebuilds the JSON and the mapping document from the PHP
  pages. Run it after changing the pages, and review the JSON diff in the pull request.
* `php tools/cms-import-content.php --dry-run` previews the import; without `--dry-run` it
  imports. A Super Admin can do the same from Settings → Backup & recovery (Preview import,
  then Import now).
* The import only inserts into `cms_*` tables. Each item has an import key, so an item that is
  already in the CMS is skipped and CMS edits are never overwritten; it is safe to run twice.
  Existing images and files are registered in the Media Library where they are; nothing is
  copied, converted or deleted (the Media Library only deletes files under `uploads/cms/`).

**Phase 2 (sign-in, roles and editing):**

* Real sign-in with `password_hash()`, rate limiting (5 failed attempts per account, 20 per IP,
  per 15 minutes), idle timeout, "sign out everywhere", invitations and reset links.
  No public registration and no default password: the first Super Admin is created once with
  `setup.php` (token from the private config) or `tools/cms-create-admin.php` over SSH.
* Roles: Super Admin, Marketing Admin, Content Editor, Viewer. Permissions are checked on the
  server for every page and action; the permission matrix is editable by Super Admins.
* Content lifecycle for products, solutions, blogs, downloads and testimonials: draft → publish →
  hide → Recycle Bin → restore (stays unpublished) → permanent delete (Super Admin, typed
  confirmation, dependency check, old URL recorded as 410). Edits to published items are saved as
  drafts and never touch the live version until **Publish**. Every save is a revision that can be
  restored as a draft. A changed slug records a 301 redirect for Phase 4.
* Rich text is sanitised on the server with an allowlist (no scripts, event handlers,
  `javascript:` links or iframes other than YouTube/Vimeo embeds).
* Media Library: server-side type and content checks, double-extension block, random file names,
  optional WebP conversion, usage check before delete, replace-in-place. Files go to
  `public_html/uploads/cms/YYYY/MM/`, whose `.htaccess` stops anything there running as code.
* Blog comments are moderated in the existing `blog_comments` table (rows only; its structure is
  not changed). Visitor emails are shown to moderators only.
* Activity log with filters and CSV export; settings saved to `cms_settings`; JSON export of all
  CMS content. Integrations (GA4, Google Business Profile, Zoho) honestly show "Not connected".
* The portal still answers HTTP 503 on the server until the private config sets `'enabled' => true`.

Deployment steps: [DEPLOYMENT.md](DEPLOYMENT.md).

### Screens

| Area | File |
|---|---|
| Sign in, forgot password, sign out | `login.php`, `forgot-password.php`, `logout.php` |
| Dashboard | `dashboard.php` |
| Products list / add / edit | `products/index.php`, `products/edit.php` |
| Solutions list / add / edit | `solutions/index.php`, `solutions/edit.php` |
| Blogs list / editor / comments | `blogs/index.php`, `blogs/edit.php`, `blogs/comments.php` |
| Downloads list / upload / replace | `downloads/index.php`, `downloads/edit.php` |
| Testimonials + Google Business Profile | `reviews/index.php`, `reviews/edit.php` |
| Website analytics (GA4) | `analytics/index.php` |
| Media library | `media/index.php` |
| Recycle Bin | `trash/index.php` |
| Users, roles, permission matrix | `users/index.php` |
| Activity log | `activity/index.php` |
| Settings | `settings/index.php` |
| Draft preview (desktop/tablet/mobile) | `preview.php` |
| Global search, change password | `search.php`, `account/password.php` |

Shared code lives in `includes/` (blocked from the web by `.htaccess`):
`bootstrap.php` (security headers, session, CSRF, URL helpers), `db.php` (PDO, credentials
lookup), `auth.php` (sign-in, sessions, permissions), `content.php` (content types and
lifecycle), `media.php` (uploads), `sanitize.php` (input cleaning, HTML allowlist),
`activity.php`, `layout.php`, `ui.php`, `listing.php`, `editor.php`, `icons.php`, `import.php`,
`integrations.php` (GA4, Zoho feed, Google Business Profile).

All state changes go through POST with a CSRF token: `action.php` (content), `media/action.php`,
`users/action.php`, `settings/action.php`, `integrations/action.php`, `blogs/comments.php`, and the JSON endpoints
`api/media-list.php` and `api/media-upload.php`. First-run and account pages: `setup.php`,
`set-password.php`.

Styles: edit `assets/css/cms.css`, then run `php tools/build-cms-assets.php` from the repository
root to regenerate `cms.min.css`. JavaScript is one dependency-free file, `assets/js/cms.js`.
Nothing from the portal is loaded by the public website.

## Run locally with a development database

Two separate PHP development servers, exactly like production: the website on port 8000 and the
WMS on port 8001. Both read `<project>/private/finedots-cms.php` (git-ignored). Never point this
at the production database. Windows/PowerShell commands are in
[WMS-DEPLOYMENT.md](WMS-DEPLOYMENT.md#10-localhost-startup-commands).

```bash
mysql -u root -e "CREATE DATABASE fd_cms_dev CHARACTER SET utf8mb4"
mysql -u root fd_cms_dev < migrations/cms/20261209_01_cms_schema.mysql.sql
mysql -u root fd_cms_dev < migrations/cms/20261210_01_blog_native.mysql.sql
# private/finedots-cms.php: db_* keys for fd_cms_dev, 'enabled' => true, 'public_enabled' => true

php -S 127.0.0.1:8000 -t public_html tools/dev-router.php      # website
php -S 127.0.0.1:8001 -t wms tools/dev-router-wms.php          # WMS (second terminal)
```

Open http://127.0.0.1:8001/login.php. Without existing users, create an admin with
`php tools/cms-create-admin.php "Your Name" you@example.com`, then import the real content with
`php tools/cms-import-content.php`. Sample data: `FD_CMS_ENV=development FD_SEED_PASSWORD=... php tools/cms-dev-seed.php`.

## Findings from the repository inspection

* The real document root is `public_html/`. `public_html/public_html/index.php` is an empty,
  stray file (left untouched; can be deleted separately).
* Products are 6 hardcoded pages in `public_html/products/`, each a product line with several
  pixel-pitch series. Solutions are 9 pages in `public_html/solutions/` (older copies also exist in
  `public_html/php/solutions/`). Navbar and footer links are hardcoded in `includes/navbar.php`
  and `includes/footer.php`.
* Blogs: two local article pages in `public_html/blogs/` plus a live, read-only Zoho Sites RSS
  feed (`includes/zoho-blogs.php`). The CMS lists Zoho posts but edits them in Zoho only.
* Downloads: 3 brochures (PDFs in `public_html/blogs/`), 3 media images, 2 external software
  links, in three tabs on `downloads.php`.
* Testimonials: 7 hardcoded reviews in the CLIENT TRUST section of `index.php` (duplicated for
  the infinite scroll).
* Google Analytics: GA4 tag `G-T6S8KZQ256` is already in the site header; the CMS will reuse it.
* The employee portal (`public_html/portal/`) already loads secrets from a private file outside
  the document root; the CMS follows the same pattern with its own file.

## Next phases

3. Content migration (done): see above and [CONTENT-MAPPING.md](CONTENT-MAPPING.md).
4. Live integration (done): see above.
5. Integrations (done): see above.
6. Production deployment: [PRODUCTION-RUNBOOK.md](PRODUCTION-RUNBOOK.md), the package builder
   `tools/cms-build-deploy-package.php` and the read-only server check `tools/cms-deploy-check.php`.

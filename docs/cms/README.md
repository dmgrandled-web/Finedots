# FineDots CMS (website manager)

Management portal for finedots.in, served from `public_html/website-manager/`
and reached at `https://finedots.in/website-manager`.

## Status: Phase 1 — UI preview

Phase 1 delivers the complete management interface with **clearly labelled demonstration data**.

* No database connection and no writes. Every "save", "publish", "delete" or "upload" shows a
  "Demo mode … not saved" message.
* No public website file was changed. The portal only reads existing images/PDFs for thumbnails.
* Sign-in is a UI only: any email + password opens a demo session (CSRF-protected, separate
  session cookie). Real authentication arrives in Phase 2.
* The portal refuses to run (HTTP 503) on the live server unless `ui_preview` is enabled in the
  private config, so uploading this folder cannot expose an open admin panel.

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
`bootstrap.php` (security headers, session, CSRF, URL helpers), `layout.php` (sidebar, top bar,
dialogs), `ui.php` (components), `icons.php` (inline SVG icons), `demo-data.php` (Phase 1 data).

Styles: edit `assets/css/cms.css`, then run `php tools/build-cms-assets.php` from the repository
root to regenerate `cms.min.css`. JavaScript is one dependency-free file, `assets/js/cms.js`.
Nothing from the portal is loaded by the public website.

## Preview locally (VS Code)

```bash
git pull
git checkout claude/project-thread-71emnx
cd public_html
php -S 127.0.0.1:8000
```

Open http://127.0.0.1:8000/website-manager/login.php and sign in with any email and password.

## Preview on Hostinger (optional)

1. Upload `public_html/website-manager/` to `public_html/website-manager/` on the server.
2. Copy `docs/cms/finedots-cms.example.php` to the private folder **outside** `public_html`
   as `private/finedots-cms.php` and set `'ui_preview' => true`.
3. Review, then set it back to `false` (the portal returns 503 again).

The folder's own `.htaccess` forces HTTPS, sends `noindex`, blocks `includes/`, and serves clean
URLs. The root `.htaccess` does not need to change.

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

2. Authentication and database: `cms_*` migrations, password hashing, rate limiting, roles,
   CRUD APIs, revisions, activity log; tested against a development database.
3. Content migration: import every product, solution, download, testimonial and local blog into
   the CMS tables, plus a content mapping document.
4. Live integration: public templates read published content (with safe fallback), navigation
   sync, sitemap, redirects/410, cache invalidation, real draft preview.
5. Integrations: GA4 Data API, Zoho feed status, Google Business Profile (if API access is granted).
6. Production deployment with backups, migrations and verification.

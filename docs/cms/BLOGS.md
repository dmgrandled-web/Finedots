# Native blog management

Marketing staff write, preview and publish FineDots blog articles in the CMS
(`/website-manager/blogs`). Published articles appear on finedots.in straight from the CMS
database: no Zoho Sites, GitHub push or file upload is needed. The existing Blogs page and
article layouts are kept; only where their data comes from changes.

## How it fits together

| Part | Files |
| --- | --- |
| Database (adds two tables, one setting) | `migrations/cms/20261210_01_blog_native.mysql.sql` (`cms_blog_authors`, `cms_blog_tags`, setting `blog_source`) |
| Blog logic (authors, tags, categories, autosave, dashboard queries) | `website-manager/includes/blogs.php` |
| Dashboard | `website-manager/blogs/index.php` |
| Editor | `website-manager/blogs/edit.php`, `website-manager/assets/js/blog-editor.js`, JSON endpoint `website-manager/blogs/api.php` |
| Authors / categories and tags | `website-manager/blogs/authors.php`, `website-manager/blogs/taxonomy.php` |
| Comment moderation (existing table `blog_comments`) | `website-manager/blogs/comments.php` |
| Zoho migration | `website-manager/includes/blog-migration.php`, screen `website-manager/blogs/migration.php`, CLI `tools/cms-migrate-zoho-blogs.php` |
| Public website | `includes/blog-native.php`, `blogs.php`, `blogs/post.php`, `cms-page.php`, `sitemap.php`, `includes/blog-author.php`, `assets/css/blog-content.css` |

Articles are rows of the existing `cms_blogs` table and follow the CMS lifecycle already used by
products and solutions: draft → published → unpublished (hidden) → Recycle Bin → permanent delete
(Super Admin only). Editing a published article writes a draft copy (`draft_data`); the website
keeps the live copy (`live_data`) until **Update Published Blog**. Every save and publish adds a
revision that can be restored. Autosave (every 30 s and when the tab is hidden) only ever writes
the draft copy and never adds a revision or publishes.

### Addresses

* Articles written in the CMS: `/blogs/<slug>`.
* Articles migrated from Zoho keep their current address `/blogs/post?slug=<slug>` (so search
  rankings, shared links and their comments, which are stored by slug, are unchanged).
  `/blogs/<slug>` 301-redirects to it.
* Changing a slug after publishing stores a 301 from the old address. Permanent delete answers 410.
* Drafts, unpublished and deleted articles answer 404. Preview links are signed, expire after
  30 minutes and are `noindex`.

### Blog source switch (rollback)

`blog_source` decides what the public Blogs page shows:

* `zoho` (default after deployment): exactly the previous behaviour, the Zoho Sites RSS feed
  plus any CMS articles, as before this change.
* `cms`: only published CMS articles. Zoho is not contacted.

Super Admins switch it in **Blogs → Zoho migration**. Switching back to Zoho is the rollback and
takes effect immediately (the public cache is flushed). For an emergency without logging in, set
`'blog_source' => 'zoho'` in the private `finedots-cms.php`. If the CMS database is unreachable
the website falls back to Zoho automatically.

### Content safety

The editor is dependency-free (no third-party editor, nothing loaded on the public site). All
article HTML is cleaned on the server (`includes/sanitize.php`) with an allow-list of tags,
classes and a few style properties (text alignment, indent, colour, image width). Scripts, event
handlers, `javascript:` links, forms and frames are removed; only YouTube (privacy-enhanced
`youtube-nocookie.com`) and Vimeo embeds are kept. The CMS sends a CSP with `script-src 'self'`.
Pasted content from ChatGPT, Word and Google Docs is cleaned in the browser first and again on
the server.

### Images

Uploads in the Blogs category are converted to WebP when smaller and get 480/800/1200 px WebP
variants; the public article uses them through `srcset`. Files live in `public_html/uploads/cms/`,
which deployments must not overwrite. Deleting an article never deletes its images.

### Permissions

Uses the existing CMS roles: Super Admin and Marketing Admin can publish; Content Editor saves
drafts and submits for approval; Viewer reads only. Only Super Admins see the Zoho migration and
can delete permanently. A published article with comments cannot be permanently deleted until its
comments are removed.

## Zoho Sites migration

The migration reads the public Zoho Sites blog feed (full article HTML), each article page
(SEO title, meta description, sharing image, author, dates, keywords) and the listing pages (to
find articles missing from the feed). It never changes or deletes anything on Zoho Sites, and it
never invents content: anything it cannot find is listed in the report as **Missing**, and
incomplete articles are not published (with "save incomplete as drafts" they are saved as drafts).

For each article it keeps: title, slug and address, full content with formatting, images (downloaded
into `uploads/cms/zoho/` and registered in the Media Library, alt text kept), links between
articles (rewritten to the finedots.in address), author (an author profile is created, with photo),
publication date, first category (created when missing) and the others as tags, keywords as tags,
the Zoho SEO title and meta description, and a `legacy` record of the original URL and dates.
Comments need no copying: they are already in `blog_comments` by slug, and migrated articles keep
their slugs. The report counts comments and replies per article and lists comments whose article
is not in the CMS.

Running it again skips migrated articles. `--update` (or the checkbox) refreshes only migrated
articles that nobody has edited in the CMS since.

```
php tools/cms-migrate-zoho-blogs.php --dry-run     # report only
php tools/cms-migrate-zoho-blogs.php               # migrate
php tools/cms-migrate-zoho-blogs.php --update      # refresh unedited migrated articles
php tools/cms-migrate-zoho-blogs.php --feed-file=saved-feed.xml   # use a saved copy of the feed
```

The same actions are on **Blogs → Zoho migration**. The last report is saved to the private
folder (`blog-migration-report.json`).

## Deploying to Hostinger (only after approval)

1. **Back up** the database (hPanel → Databases → phpMyAdmin → Export, or `mysqldump`) and
   `public_html` (hPanel → Files → Backups). Keep both until the new blog has been checked.
2. **Database:** run `migrations/cms/20261210_01_blog_native.mysql.sql` in phpMyAdmin. It only
   creates two new tables and inserts one setting if missing; it is safe to run twice.
3. **Files:** upload the changed files listed in the pull request (or build the package with
   `php tools/cms-build-deploy-package.php`). Do not upload or overwrite `public_html/uploads/`,
   private configuration files or anything outside the list.
4. **Check** that the Blogs page and the articles still look and behave as before (the source is
   still `zoho`). Log in to the CMS and open Blogs, a blog in the editor, Authors and Categories.
5. **Migrate:** Blogs → Zoho migration → Dry run; read the report; then Migrate now (or the CLI
   over SSH). Open a few migrated articles in Preview and compare them with Zoho.
6. **Switch:** when everything matches, type SWITCH and choose **Use CMS articles**. Check the
   Blogs page, a few old article addresses, the sitemap and comments.
7. **Keep Zoho as the rollback** for a few weeks: do not delete the Zoho articles. To roll back,
   choose **Switch back to Zoho Sites**, or set `'blog_source' => 'zoho'` in the private config.
   Restoring the step 1 backup undoes everything else.

## Local testing

```
mysql … < migrations/cms/20261210_01_blog_native.mysql.sql
echo zoho-migration > /tmp/fd-mock/mode.txt
MOCK_STATE_DIR=/tmp/fd-mock php -S 127.0.0.1:8091 tools/dev-mock-apis.php
FD_API_MOCK_BASE=http://127.0.0.1:8091 php tools/cms-migrate-zoho-blogs.php --dry-run
(cd public_html && FD_API_MOCK_BASE=http://127.0.0.1:8091 php -S 127.0.0.1:8000 ../tools/dev-router.php)
```

The `zoho-migration` mock mode serves a sample feed (English and Tamil articles, images, an
article only on the listing pages) so the migration can be tested without reaching Zoho.

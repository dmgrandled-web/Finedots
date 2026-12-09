# FineDots blog comments — Hostinger deployment

The comment feature uses the existing portal API, MySQL database, and administrator login session. It does not create another database, modify newsletter subscriptions, or require commenter accounts.

## 1. Back up the current site and database

In Hostinger hPanel, create a current website backup and export the MySQL database used by the FineDots employee portal. Do not create a new database for comments.

## 2. Create the comments table

1. In hPanel, open **Databases → phpMyAdmin** and select the database configured for the portal (`FD_DB_NAME` in the existing private server configuration).
2. Select the **SQL** tab.
3. Run the contents of `portal/api/migrations/20261203_create_blog_comments.mysql.sql`.
4. Confirm that `blog_comments` appears in the selected database.

The migration uses `CREATE TABLE IF NOT EXISTS` and does not drop or rewrite existing tables. The API also includes the same non-destructive table definition in its existing schema setup.

## 3. Upload the application files

Upload these files to the same paths under the existing `public_html` directory, keeping the current portal configuration and database credentials unchanged:

- `portal/api/blog-comments.php`
- `portal/api/db.php`
- `portal/api/index.php`
- `portal/api/migrations/20261203_create_blog_comments.mysql.sql`
- `portal/index.html`
- `includes/blog-comments.php`
- `assets/css/blog-comments.css`
- `assets/js/blog-comments.js`
- `blogs/post.php`
- `blogs/transforming-spaces-with-led-video-walls-the-future-of-visual-communication.php`
- `blogs/how-led-video-walls-are-revolutionizing-retail-worship-advertising-spaces.php`
- `BLOG_COMMENTS_HOSTINGER_DEPLOYMENT.md` (optional to keep on the server)

Do not replace the existing private portal configuration, database settings, session cookie settings, or other portal files.

## 4. Verify public submissions

1. Open a blog article in a private browser window and scroll to **Join the Conversation**.
2. Submit a comment with a name and comment. Email may be left blank.
3. Confirm the exact success message: “Thank you for your comment! It will be published after admin approval.”
4. Confirm that the new comment is **not** shown publicly yet.
5. In phpMyAdmin, verify a row exists in `blog_comments` with the correct `article_slug`, `visitor_name`, `comment_text`, a `pending` status, and the saved timestamp. Optional email is stored privately in `visitor_email`; the public API never returns it.
6. Submit a second comment with an invalid optional email and verify the form reports “Please enter a valid email address.” without storing a row.

## 5. Verify moderation and replies

1. Sign in to the existing portal using the existing administrator account.
2. Open **Blog Comments**, choose the matching article if desired, and confirm the pending count and new comment.
3. Approve the comment, then reload the public article. The comment should appear with its name and published date.
4. While still signed in as the administrator, open that article and use **Reply** beneath the comment. Publish a reply and confirm it appears as **FineDots** with an **Admin** badge.
5. In **Blog Comments**, edit and delete the reply to confirm both actions persist. Also test rejecting and deleting a test visitor comment.
6. Sign out and reload the article. The administrator reply controls and input must not appear. A direct unauthenticated request to the admin comment API must return an authorization error.

The portal's existing session cookie and CSRF token authorize reply and management requests. All visitor comments remain pending until an administrator approves them.

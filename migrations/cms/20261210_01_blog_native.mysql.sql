-- ===========================================================================
-- FineDots CMS — native blog publishing (authors, tags, blog source switch)
--
-- Run AFTER 20261209_01_cms_schema.mysql.sql, and AFTER taking a backup.
--
-- Non-destructive and repeatable:
--   * creates two new tables (cms_blog_authors, cms_blog_tags) with CREATE TABLE IF NOT EXISTS
--   * adds settings with INSERT IGNORE (an existing value is never overwritten)
--   * never drops, alters or rewrites existing tables or rows
--     (blog articles stay in cms_blogs; comments stay in the existing blog_comments table)
--
-- Blog data model (unchanged table cms_blogs, JSON in live_data / draft_data):
--   title, slug, excerpt, content (sanitised HTML), featured_image, featured_alt, featured_caption,
--   author_id (→ cms_blog_authors.id) plus author_name / author_image as a snapshot,
--   category_id (→ cms_blog_categories.id), tags (comma separated names, → cms_blog_tags),
--   publish_date, seo_title, meta_description, focus_keyword, canonical, og_title,
--   og_description, og_image, legacy (Zoho source details for migrated articles).
--   import_key 'zoho:<slug>' maps a migrated article to its Zoho Sites original.
--   live_data = the published version; draft_data = unpublished edits; cms_revisions = history.
--
-- Requires MySQL 5.7+ or MariaDB 10.3+ (InnoDB, utf8mb4).
-- ===========================================================================

SET NAMES utf8mb4;

-- Reusable author profiles, chosen in the blog editor.
CREATE TABLE IF NOT EXISTS cms_blog_authors (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name           VARCHAR(120) NOT NULL,
  slug           VARCHAR(140) NOT NULL,
  designation    VARCHAR(150) NOT NULL DEFAULT '',
  bio            TEXT NULL,
  image          VARCHAR(500) NOT NULL DEFAULT '',
  status         ENUM('active','hidden') NOT NULL DEFAULT 'active',
  display_order  INT NOT NULL DEFAULT 0,
  import_key     VARCHAR(190) NULL,
  created_by     INT UNSIGNED NULL,
  updated_by     INT UNSIGNED NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_blog_authors_slug (slug),
  UNIQUE KEY uq_cms_blog_authors_import (import_key),
  KEY ix_cms_blog_authors_status (status, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Managed tag vocabulary. Articles keep their tag names in their JSON (tags),
-- so this table is only the list editors pick from, rename and remove.
CREATE TABLE IF NOT EXISTS cms_blog_tags (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name        VARCHAR(80)  NOT NULL,
  slug        VARCHAR(100) NOT NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_blog_tags_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Where the public Blogs page reads articles from:
--   zoho = current behaviour (Zoho Sites feed + articles created in the CMS)
--   cms  = FineDots CMS only (set from Blogs → Zoho migration after the migration is verified)
-- Switching back to 'zoho' is the rollback. INSERT IGNORE keeps any value already chosen.
INSERT IGNORE INTO cms_settings (setting_key, setting_value) VALUES ('blog_source', 'zoho');

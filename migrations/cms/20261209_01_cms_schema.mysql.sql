-- ===========================================================================
-- FineDots CMS — schema (Phase 2)
--
-- Non-destructive and repeatable:
--   * creates only tables whose names start with cms_
--   * every statement is CREATE TABLE IF NOT EXISTS or INSERT IGNORE
--   * never drops, alters or writes to existing website / portal tables
--     (newsletter, employees, managers, users, otp, sessions, portal settings,
--      blog_comments, ...). The CMS only reads and moderates blog_comments
--     through its existing columns.
--
-- Run in phpMyAdmin on database u809267209_FineDots AFTER taking a backup.
-- Requires MySQL 5.7+ or MariaDB 10.3+ (InnoDB, utf8mb4).
-- ===========================================================================

SET NAMES utf8mb4;

-- ---------------------------------------------------------------- Access --
CREATE TABLE IF NOT EXISTS cms_roles (
  id            SMALLINT UNSIGNED NOT NULL AUTO_INCREMENT,
  name          VARCHAR(60)  NOT NULL,
  description   VARCHAR(255) NOT NULL DEFAULT '',
  is_system     TINYINT(1)   NOT NULL DEFAULT 0,
  created_at    DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_roles_name (name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_permissions (
  role_id   SMALLINT UNSIGNED NOT NULL,
  module    VARCHAR(40) NOT NULL,
  action    VARCHAR(20) NOT NULL,
  PRIMARY KEY (role_id, module, action),
  CONSTRAINT fk_cms_permissions_role FOREIGN KEY (role_id) REFERENCES cms_roles(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_users (
  id                   INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name                 VARCHAR(120) NOT NULL,
  email                VARCHAR(254) NOT NULL,
  username             VARCHAR(60)  NULL,
  password_hash        VARCHAR(255) NULL,
  role_id              SMALLINT UNSIGNED NOT NULL,
  status               ENUM('active','disabled','invited') NOT NULL DEFAULT 'invited',
  session_version      INT UNSIGNED NOT NULL DEFAULT 1,
  last_login_at        DATETIME NULL,
  last_login_ip        VARCHAR(45) NULL,
  password_changed_at  DATETIME NULL,
  created_by           INT UNSIGNED NULL,
  created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_users_email (email),
  UNIQUE KEY uq_cms_users_username (username),
  KEY ix_cms_users_role (role_id),
  CONSTRAINT fk_cms_users_role FOREIGN KEY (role_id) REFERENCES cms_roles(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- One-time tokens for invitations and password resets (only a SHA-256 hash is stored).
CREATE TABLE IF NOT EXISTS cms_user_tokens (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id     INT UNSIGNED NOT NULL,
  purpose     ENUM('reset','invite') NOT NULL,
  token_hash  CHAR(64) NOT NULL,
  expires_at  DATETIME NOT NULL,
  used_at     DATETIME NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_user_tokens_hash (token_hash),
  KEY ix_cms_user_tokens_user (user_id),
  CONSTRAINT fk_cms_user_tokens_user FOREIGN KEY (user_id) REFERENCES cms_users(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_login_attempts (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  login_hash    CHAR(64) NOT NULL,
  ip            VARCHAR(45) NOT NULL,
  success       TINYINT(1) NOT NULL DEFAULT 0,
  attempted_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_cms_login_attempts_login (login_hash, attempted_at),
  KEY ix_cms_login_attempts_ip (ip, attempted_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------ Categories --
CREATE TABLE IF NOT EXISTS cms_product_categories (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name           VARCHAR(120) NOT NULL,
  slug           VARCHAR(140) NOT NULL,
  display_order  INT NOT NULL DEFAULT 0,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_product_categories_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_solution_categories LIKE cms_product_categories;
CREATE TABLE IF NOT EXISTS cms_blog_categories     LIKE cms_product_categories;
CREATE TABLE IF NOT EXISTS cms_download_categories LIKE cms_product_categories;

-- --------------------------------------------------------------- Content --
-- Every content table has the same lifecycle columns:
--   live_data   JSON of the version shown on the website (NULL = never published)
--   draft_data  JSON of unpublished edits (NULL = no pending changes)
--   status      draft | published | hidden | deleted  (only 'published' is public)
-- Repeatable fields (specifications, features, gallery, ...) live inside the JSON.
CREATE TABLE IF NOT EXISTS cms_products (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title            VARCHAR(255) NOT NULL,
  slug             VARCHAR(190) NOT NULL,
  category_id      INT UNSIGNED NULL,
  status           ENUM('draft','published','hidden','deleted') NOT NULL DEFAULT 'draft',
  prev_status      ENUM('draft','published','hidden') NULL,
  display_order    INT NOT NULL DEFAULT 0,
  live_data        LONGTEXT NULL,
  draft_data       LONGTEXT NULL,
  version          INT UNSIGNED NOT NULL DEFAULT 0,
  import_key       VARCHAR(190) NULL,
  published_at     DATETIME NULL,
  created_by       INT UNSIGNED NULL,
  updated_by       INT UNSIGNED NULL,
  deleted_by       INT UNSIGNED NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at       DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_products_slug (slug),
  UNIQUE KEY uq_cms_products_import (import_key),
  KEY ix_cms_products_status_order (status, display_order),
  KEY ix_cms_products_category (category_id),
  CONSTRAINT fk_cms_products_category FOREIGN KEY (category_id) REFERENCES cms_product_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_solutions (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title            VARCHAR(255) NOT NULL,
  slug             VARCHAR(190) NOT NULL,
  category_id      INT UNSIGNED NULL,
  status           ENUM('draft','published','hidden','deleted') NOT NULL DEFAULT 'draft',
  prev_status      ENUM('draft','published','hidden') NULL,
  display_order    INT NOT NULL DEFAULT 0,
  live_data        LONGTEXT NULL,
  draft_data       LONGTEXT NULL,
  version          INT UNSIGNED NOT NULL DEFAULT 0,
  import_key       VARCHAR(190) NULL,
  published_at     DATETIME NULL,
  created_by       INT UNSIGNED NULL,
  updated_by       INT UNSIGNED NULL,
  deleted_by       INT UNSIGNED NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at       DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_solutions_slug (slug),
  UNIQUE KEY uq_cms_solutions_import (import_key),
  KEY ix_cms_solutions_status_order (status, display_order),
  KEY ix_cms_solutions_category (category_id),
  CONSTRAINT fk_cms_solutions_category FOREIGN KEY (category_id) REFERENCES cms_solution_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_blogs (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title            VARCHAR(255) NOT NULL,
  slug             VARCHAR(190) NOT NULL,
  category_id      INT UNSIGNED NULL,
  status           ENUM('draft','published','hidden','deleted') NOT NULL DEFAULT 'draft',
  prev_status      ENUM('draft','published','hidden') NULL,
  display_order    INT NOT NULL DEFAULT 0,
  live_data        LONGTEXT NULL,
  draft_data       LONGTEXT NULL,
  version          INT UNSIGNED NOT NULL DEFAULT 0,
  import_key       VARCHAR(190) NULL,
  publish_date     DATE NULL,
  published_at     DATETIME NULL,
  created_by       INT UNSIGNED NULL,
  updated_by       INT UNSIGNED NULL,
  deleted_by       INT UNSIGNED NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at       DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_blogs_slug (slug),
  UNIQUE KEY uq_cms_blogs_import (import_key),
  KEY ix_cms_blogs_status_date (status, publish_date),
  KEY ix_cms_blogs_category (category_id),
  CONSTRAINT fk_cms_blogs_category FOREIGN KEY (category_id) REFERENCES cms_blog_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_downloads (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title            VARCHAR(255) NOT NULL,
  slug             VARCHAR(190) NOT NULL,
  category_id      INT UNSIGNED NULL,
  status           ENUM('draft','published','hidden','deleted') NOT NULL DEFAULT 'draft',
  prev_status      ENUM('draft','published','hidden') NULL,
  display_order    INT NOT NULL DEFAULT 0,
  live_data        LONGTEXT NULL,
  draft_data       LONGTEXT NULL,
  version          INT UNSIGNED NOT NULL DEFAULT 0,
  import_key       VARCHAR(190) NULL,
  published_at     DATETIME NULL,
  created_by       INT UNSIGNED NULL,
  updated_by       INT UNSIGNED NULL,
  deleted_by       INT UNSIGNED NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at       DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_downloads_slug (slug),
  UNIQUE KEY uq_cms_downloads_import (import_key),
  KEY ix_cms_downloads_status_order (status, display_order),
  KEY ix_cms_downloads_category (category_id),
  CONSTRAINT fk_cms_downloads_category FOREIGN KEY (category_id) REFERENCES cms_download_categories(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Website testimonials (CLIENT TRUST). Google reviews are never stored here.
CREATE TABLE IF NOT EXISTS cms_reviews (
  id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title            VARCHAR(255) NOT NULL,
  slug             VARCHAR(190) NOT NULL,
  category_id      INT UNSIGNED NULL,
  status           ENUM('draft','published','hidden','deleted') NOT NULL DEFAULT 'draft',
  prev_status      ENUM('draft','published','hidden') NULL,
  display_order    INT NOT NULL DEFAULT 0,
  live_data        LONGTEXT NULL,
  draft_data       LONGTEXT NULL,
  version          INT UNSIGNED NOT NULL DEFAULT 0,
  import_key       VARCHAR(190) NULL,
  published_at     DATETIME NULL,
  created_by       INT UNSIGNED NULL,
  updated_by       INT UNSIGNED NULL,
  deleted_by       INT UNSIGNED NULL,
  created_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  deleted_at       DATETIME NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_reviews_slug (slug),
  UNIQUE KEY uq_cms_reviews_import (import_key),
  KEY ix_cms_reviews_status_order (status, display_order)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------- Revisions & log --
CREATE TABLE IF NOT EXISTS cms_revisions (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  content_type  VARCHAR(20)  NOT NULL,
  content_id    INT UNSIGNED NOT NULL,
  version       INT UNSIGNED NOT NULL,
  status        ENUM('draft','published') NOT NULL,
  data          LONGTEXT NOT NULL,
  note          VARCHAR(255) NOT NULL DEFAULT '',
  created_by    INT UNSIGNED NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_revisions_version (content_type, content_id, version),
  KEY ix_cms_revisions_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cms_activity_log (
  id            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id       INT UNSIGNED NULL,
  user_name     VARCHAR(120) NOT NULL DEFAULT '',
  action        VARCHAR(30)  NOT NULL,
  content_type  VARCHAR(20)  NULL,
  content_id    INT UNSIGNED NULL,
  summary       VARCHAR(500) NOT NULL DEFAULT '',
  ip            VARCHAR(45)  NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY ix_cms_activity_created (created_at),
  KEY ix_cms_activity_user (user_id, created_at),
  KEY ix_cms_activity_action (action, created_at),
  KEY ix_cms_activity_content (content_type, content_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------------ Media --
CREATE TABLE IF NOT EXISTS cms_media (
  id             INT UNSIGNED NOT NULL AUTO_INCREMENT,
  path           VARCHAR(500) NOT NULL,
  path_hash      CHAR(64) NOT NULL,
  original_name  VARCHAR(255) NOT NULL DEFAULT '',
  title          VARCHAR(255) NOT NULL DEFAULT '',
  alt_text       VARCHAR(500) NOT NULL DEFAULT '',
  mime           VARCHAR(100) NOT NULL,
  size_bytes     BIGINT UNSIGNED NOT NULL DEFAULT 0,
  width          INT UNSIGNED NULL,
  height         INT UNSIGNED NULL,
  category       VARCHAR(40) NOT NULL DEFAULT 'General',
  is_external    TINYINT(1) NOT NULL DEFAULT 0,
  uploaded_by    INT UNSIGNED NULL,
  created_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_media_path (path_hash),
  KEY ix_cms_media_category (category, created_at),
  KEY ix_cms_media_mime (mime)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- -------------------------------------------------- Settings & redirects --
CREATE TABLE IF NOT EXISTS cms_settings (
  setting_key    VARCHAR(80) NOT NULL,
  setting_value  TEXT NOT NULL,
  updated_by     INT UNSIGNED NULL,
  updated_at     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Used from Phase 4 when a published slug changes or a page is deleted.
CREATE TABLE IF NOT EXISTS cms_redirects (
  id          INT UNSIGNED NOT NULL AUTO_INCREMENT,
  from_path   VARCHAR(255) NOT NULL,
  to_path     VARCHAR(255) NULL,
  http_code   SMALLINT UNSIGNED NOT NULL DEFAULT 301,
  created_by  INT UNSIGNED NULL,
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_redirects_from (from_path)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Short-lived links that let a signed-in CMS user see unpublished changes on the real page.
CREATE TABLE IF NOT EXISTS cms_preview_tokens (
  id            INT UNSIGNED NOT NULL AUTO_INCREMENT,
  token_hash    CHAR(64) NOT NULL,
  content_type  VARCHAR(20) NOT NULL,
  content_id    INT UNSIGNED NOT NULL,
  created_by    INT UNSIGNED NULL,
  expires_at    DATETIME NOT NULL,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_cms_preview_token (token_hash),
  KEY ix_cms_preview_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------- Seed data --
INSERT IGNORE INTO cms_roles (id, name, description, is_system) VALUES
  (1, 'Super Admin',     'Full access, users, permissions, settings and permanent deletion.', 1),
  (2, 'Marketing Admin', 'Manage and publish all website content, upload media, view analytics.', 1),
  (3, 'Content Editor',  'Create and edit content, save drafts, preview and submit for approval.', 1),
  (4, 'Viewer',          'Read-only access to the dashboard, content and permitted analytics.', 1);

-- Super Admin permissions are implicit in code and cannot be removed.
INSERT IGNORE INTO cms_permissions (role_id, module, action) VALUES
  (2,'dashboard','view'),
  (2,'products','view'),(2,'products','create'),(2,'products','edit'),(2,'products','publish'),(2,'products','delete'),
  (2,'solutions','view'),(2,'solutions','create'),(2,'solutions','edit'),(2,'solutions','publish'),(2,'solutions','delete'),
  (2,'blogs','view'),(2,'blogs','create'),(2,'blogs','edit'),(2,'blogs','publish'),(2,'blogs','delete'),
  (2,'downloads','view'),(2,'downloads','create'),(2,'downloads','edit'),(2,'downloads','publish'),(2,'downloads','delete'),
  (2,'reviews','view'),(2,'reviews','create'),(2,'reviews','edit'),(2,'reviews','publish'),(2,'reviews','delete'),
  (2,'media','view'),(2,'media','create'),(2,'media','edit'),(2,'media','delete'),
  (2,'analytics','view'),(2,'trash','view'),(2,'trash','delete'),(2,'activity','view'),
  (3,'dashboard','view'),
  (3,'products','view'),(3,'products','create'),(3,'products','edit'),
  (3,'solutions','view'),(3,'solutions','create'),(3,'solutions','edit'),
  (3,'blogs','view'),(3,'blogs','create'),(3,'blogs','edit'),
  (3,'downloads','view'),(3,'downloads','create'),(3,'downloads','edit'),
  (3,'reviews','view'),(3,'reviews','create'),(3,'reviews','edit'),
  (3,'media','view'),(3,'media','create'),(3,'media','edit'),
  (4,'dashboard','view'),(4,'products','view'),(4,'solutions','view'),(4,'blogs','view'),
  (4,'downloads','view'),(4,'reviews','view'),(4,'media','view'),(4,'analytics','view');

INSERT IGNORE INTO cms_product_categories (name, slug, display_order) VALUES
  ('Indoor Video Walls','indoor-video-walls',1),
  ('Outdoor Video Walls','outdoor-video-walls',2),
  ('Creative Displays','creative-displays',3),
  ('Vehicle Advertising Displays','vehicle-advertising-displays',4),
  ('3D Video Walls','3d-video-walls',5),
  ('Industrial Displays','industrial-displays',6);

INSERT IGNORE INTO cms_download_categories (name, slug, display_order) VALUES
  ('Brochures & Specs','brochures-specs',1),
  ('Media Assets','media-assets',2),
  ('Manuals & Software','manuals-software',3);

INSERT IGNORE INTO cms_solution_categories (name, slug, display_order) VALUES
  -- Same filters as the Solutions page on the website.
  ('Advertising','advertising',1),('Education','education',2),('Entertainment','entertainment',3),
  ('Healthcare','healthcare',4),('Hospitality','hospitality',5),('Retail','retail',6),
  ('Specialty','specialty',7),('Transit','transit',8),('Worship','worship',9);

INSERT IGNORE INTO cms_blog_categories (name, slug, display_order) VALUES
  ('Industry Insights','industry-insights',1),('Applications','applications',2),
  ('Buying Guides','buying-guides',3),('Company News','company-news',4);

INSERT IGNORE INTO cms_settings (setting_key, setting_value) VALUES
  ('site_url','https://finedots.in'),
  ('portal_name','FineDots CMS'),
  ('company_name','FineDots Visual Technology Private Limited'),
  ('session_timeout_minutes','30'),
  ('max_upload_mb','25'),
  ('convert_webp','1'),
  ('timezone','Asia/Kolkata');

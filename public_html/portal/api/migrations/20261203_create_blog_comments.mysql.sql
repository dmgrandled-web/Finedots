CREATE TABLE IF NOT EXISTS blog_comments (
  id BIGINT NOT NULL AUTO_INCREMENT,
  article_slug VARCHAR(191) NOT NULL,
  visitor_name VARCHAR(100) NOT NULL,
  visitor_email VARCHAR(254) NULL,
  comment_text TEXT NOT NULL,
  created_at BIGINT NOT NULL,
  published_at BIGINT NULL,
  updated_at BIGINT NULL,
  status VARCHAR(16) NOT NULL DEFAULT 'pending',
  parent_id BIGINT NULL,
  admin_id VARCHAR(64) NULL,
  PRIMARY KEY (id),
  KEY ix_blog_comments_article_status (article_slug, status, parent_id, created_at),
  KEY ix_blog_comments_parent (parent_id),
  CONSTRAINT fk_blog_comments_parent
    FOREIGN KEY (parent_id) REFERENCES blog_comments(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

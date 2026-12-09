CREATE TABLE IF NOT EXISTS newsletter_subscribers (
  id BIGINT NOT NULL AUTO_INCREMENT,
  email VARCHAR(254) NOT NULL,
  email_hash CHAR(64) NOT NULL,
  subscribed_at BIGINT NOT NULL,
  consent TINYINT NOT NULL DEFAULT 0,
  consent_at BIGINT NULL,
  status VARCHAR(16) NOT NULL DEFAULT 'subscribed',
  unsubscribed_at BIGINT NULL,
  unsubscribe_token_hash CHAR(64) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_newsletter_email_hash (email_hash),
  UNIQUE KEY uq_newsletter_unsubscribe_token (unsubscribe_token_hash),
  KEY ix_newsletter_status_subscribed (status, subscribed_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

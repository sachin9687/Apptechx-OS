-- ============================================================
-- Migration 0011: domains
-- Custom domain configuration per website.
-- ============================================================

CREATE TABLE IF NOT EXISTS `domains` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`       CHAR(36)        NOT NULL,
    `website_id`      BIGINT UNSIGNED NOT NULL,
    `domain`          VARCHAR(255)    NOT NULL UNIQUE COMMENT 'e.g. www.acme.com',
    `type`            ENUM('primary','alias','redirect') NOT NULL DEFAULT 'primary',
    `is_verified`     TINYINT(1)      NOT NULL DEFAULT 0,
    `verified_at`     TIMESTAMP       NULL,
    `verification_token` VARCHAR(100) NULL      COMMENT 'DNS TXT record value for ownership proof',
    `ssl_status`      ENUM(
                          'pending',
                          'provisioning',
                          'active',
                          'failed',
                          'expired'
                      ) NOT NULL DEFAULT 'pending',
    `ssl_issued_at`   TIMESTAMP       NULL,
    `ssl_expires_at`  TIMESTAMP       NULL,
    `redirect_to`     VARCHAR(500)    NULL      COMMENT 'Target URL for redirect type domains',
    `created_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_domains_tenant_id`  (`tenant_id`),
    INDEX `idx_domains_website_id` (`website_id`),
    INDEX `idx_domains_ssl_status` (`ssl_status`),

    CONSTRAINT `fk_domains_tenant_id`
        FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_domains_website_id`
        FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Custom domain and SSL management per website';

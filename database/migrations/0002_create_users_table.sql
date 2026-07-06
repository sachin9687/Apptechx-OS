-- ============================================================
-- Migration 0002: users
-- Platform users. A user always belongs to a tenant (except
-- super-admins where tenant_id IS NULL).
-- ============================================================

CREATE TABLE IF NOT EXISTS `users` (
    `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`           CHAR(36)        NULL      COMMENT 'NULL = super-admin / platform staff',
    `name`                VARCHAR(255)    NOT NULL,
    `email`               VARCHAR(255)    NOT NULL,
    `email_verified_at`   TIMESTAMP       NULL,
    `password`            VARCHAR(255)    NOT NULL  COMMENT 'Argon2id hash',
    `avatar_url`          VARCHAR(500)    NULL,
    `phone`               VARCHAR(30)     NULL,
    `timezone`            VARCHAR(100)    NOT NULL DEFAULT 'UTC',
    `locale`              VARCHAR(10)     NOT NULL DEFAULT 'en',
    `two_factor_secret`   VARCHAR(255)    NULL,
    `two_factor_enabled`  TINYINT(1)      NOT NULL DEFAULT 0,
    `two_factor_recovery` JSON            NULL      COMMENT 'Encrypted recovery codes',
    `remember_token`      VARCHAR(100)    NULL,
    `last_login_at`       TIMESTAMP       NULL,
    `last_login_ip`       VARCHAR(45)     NULL      COMMENT 'IPv4 or IPv6',
    `status`              ENUM(
                              'active',
                              'invited',
                              'suspended',
                              'banned'
                          ) NOT NULL DEFAULT 'active',
    `preferences`         JSON            NULL      COMMENT 'UI preferences (dark mode, language, etc.)',
    `created_at`          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`          TIMESTAMP       NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_users_email_tenant`   (`email`, `tenant_id`),
    INDEX      `idx_users_tenant_id`     (`tenant_id`),
    INDEX      `idx_users_status`        (`status`),
    INDEX      `idx_users_email`         (`email`),

    CONSTRAINT `fk_users_tenant_id`
        FOREIGN KEY (`tenant_id`)
        REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Platform users scoped to a tenant';

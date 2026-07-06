-- ============================================================
-- Migration 0001: tenants
-- Core multi-tenant anchor table. Every tenant is an isolated
-- workspace (organisation / company) on the platform.
-- ============================================================

CREATE TABLE IF NOT EXISTS `tenants` (
    `id`               CHAR(36)      NOT NULL COMMENT 'UUID v4',
    `name`             VARCHAR(255)  NOT NULL COMMENT 'Organisation display name',
    `slug`             VARCHAR(100)  NOT NULL COMMENT 'URL-safe unique identifier',
    `domain`           VARCHAR(255)  NOT NULL COMMENT 'Subdomain on the platform (e.g. acme.apptechx.com)',
    `custom_domain`    VARCHAR(255)  NULL      COMMENT 'Verified custom CNAME (e.g. builder.acme.com)',
    `owner_email`      VARCHAR(255)  NOT NULL COMMENT 'Primary billing/admin email',
    `logo_url`         VARCHAR(500)  NULL,
    `timezone`         VARCHAR(100)  NOT NULL DEFAULT 'UTC',
    `locale`           VARCHAR(10)   NOT NULL DEFAULT 'en',
    `country_code`     CHAR(2)       NULL      COMMENT 'ISO 3166-1 alpha-2',
    `currency`         CHAR(3)       NOT NULL DEFAULT 'USD' COMMENT 'ISO 4217',
    `status`           ENUM(
                           'trialing',
                           'active',
                           'past_due',
                           'suspended',
                           'cancelled',
                           'deleted'
                       ) NOT NULL DEFAULT 'trialing',
    `trial_ends_at`    TIMESTAMP     NULL,
    `metadata`         JSON          NULL      COMMENT 'Arbitrary tenant-level key-value store',
    `created_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`       TIMESTAMP     NULL      COMMENT 'Soft delete timestamp',

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_tenants_slug`          (`slug`),
    UNIQUE KEY `uq_tenants_domain`        (`domain`),
    UNIQUE KEY `uq_tenants_custom_domain` (`custom_domain`),
    INDEX      `idx_tenants_status`       (`status`),
    INDEX      `idx_tenants_owner_email`  (`owner_email`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Root tenant (workspace) registry for multi-tenancy';

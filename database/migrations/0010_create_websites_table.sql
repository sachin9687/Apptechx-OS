-- ============================================================
-- Migration 0010: websites
-- A tenant can own multiple websites. Each website is an
-- independently published AI-built site.
-- ============================================================

CREATE TABLE IF NOT EXISTS `websites` (
    `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`           CHAR(36)        NOT NULL,
    `created_by`          BIGINT UNSIGNED NULL      COMMENT 'User who created the site',
    `name`                VARCHAR(255)    NOT NULL,
    `slug`                VARCHAR(150)    NOT NULL  COMMENT 'Platform subdomain slug',
    `description`         TEXT            NULL,
    `thumbnail_url`       VARCHAR(500)    NULL,
    `favicon_url`         VARCHAR(500)    NULL,
    `language`            VARCHAR(10)     NOT NULL DEFAULT 'en',
    `timezone`            VARCHAR(100)    NOT NULL DEFAULT 'UTC',
    `status`              ENUM(
                              'draft',
                              'published',
                              'unpublished',
                              'archived'
                          ) NOT NULL DEFAULT 'draft',
    `published_at`        TIMESTAMP       NULL,
    `last_published_at`   TIMESTAMP       NULL,
    `is_password_protected` TINYINT(1)   NOT NULL DEFAULT 0,
    `password_hash`       VARCHAR(255)    NULL,
    `maintenance_mode`    TINYINT(1)      NOT NULL DEFAULT 0,

    -- AI generation context
    `ai_generated`        TINYINT(1)      NOT NULL DEFAULT 0,
    `ai_prompt`           TEXT            NULL      COMMENT 'Original prompt used to build the site',
    `ai_industry`         VARCHAR(100)    NULL,
    `ai_style`            VARCHAR(100)    NULL,

    -- Global design tokens (override template)
    `primary_color`       VARCHAR(7)      NULL      COMMENT 'Hex colour',
    `secondary_color`     VARCHAR(7)      NULL,
    `accent_color`        VARCHAR(7)      NULL,
    `font_heading`        VARCHAR(100)    NULL,
    `font_body`           VARCHAR(100)    NULL,

    -- Analytics
    `google_analytics_id` VARCHAR(50)    NULL,
    `facebook_pixel_id`   VARCHAR(50)    NULL,
    `custom_scripts`      JSON           NULL       COMMENT 'Array of {position, code} objects',

    `settings`            JSON           NULL       COMMENT 'Miscellaneous site settings',
    `created_at`          TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`          TIMESTAMP      NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`          TIMESTAMP      NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_websites_slug_tenant` (`slug`, `tenant_id`),
    INDEX `idx_websites_tenant_id`  (`tenant_id`),
    INDEX `idx_websites_status`     (`status`),
    INDEX `idx_websites_created_by` (`created_by`),

    CONSTRAINT `fk_websites_tenant_id`
        FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_websites_created_by`
        FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Websites owned and managed by tenants';

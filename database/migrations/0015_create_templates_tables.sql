-- ============================================================
-- Migration 0015: template_categories & templates
-- Reusable starting-point templates for websites and pages.
-- ============================================================

-- ── template_categories ───────────────────────────────────
CREATE TABLE IF NOT EXISTS `template_categories` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `parent_id`  BIGINT UNSIGNED NULL,
    `name`       VARCHAR(100)    NOT NULL,
    `slug`       VARCHAR(100)    NOT NULL UNIQUE,
    `icon`       VARCHAR(100)    NULL,
    `sort_order` SMALLINT        NOT NULL DEFAULT 0,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_tc_parent_id` (`parent_id`),

    CONSTRAINT `fk_tc_parent_id`
        FOREIGN KEY (`parent_id`) REFERENCES `template_categories` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Hierarchical categories for website/page templates';

-- ── templates ─────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `templates` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `category_id`     BIGINT UNSIGNED NULL,
    `created_by`      BIGINT UNSIGNED NULL      COMMENT 'NULL = platform-created',
    `tenant_id`       CHAR(36)        NULL       COMMENT 'NULL = public/shared template',
    `name`            VARCHAR(255)    NOT NULL,
    `slug`            VARCHAR(150)    NOT NULL UNIQUE,
    `description`     TEXT            NULL,
    `type`            ENUM('website','page','section') NOT NULL DEFAULT 'website',
    `preview_url`     VARCHAR(500)    NULL,
    `thumbnail_url`   VARCHAR(500)    NULL,
    `industry`        VARCHAR(100)    NULL,
    `tags`            JSON            NULL       COMMENT 'Array of tag strings',

    -- Design defaults bundled into the template
    `primary_color`   VARCHAR(7)      NULL,
    `secondary_color` VARCHAR(7)      NULL,
    `font_heading`    VARCHAR(100)    NULL,
    `font_body`       VARCHAR(100)    NULL,

    `content`         LONGTEXT        NOT NULL   COMMENT 'Full serialised page/site JSON structure',
    `is_premium`      TINYINT(1)      NOT NULL DEFAULT 0,
    `is_ai_generated` TINYINT(1)      NOT NULL DEFAULT 0,
    `is_active`       TINYINT(1)      NOT NULL DEFAULT 1,
    `usage_count`     INT UNSIGNED    NOT NULL DEFAULT 0,
    `sort_order`      SMALLINT        NOT NULL DEFAULT 0,
    `created_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_templates_category_id` (`category_id`),
    INDEX `idx_templates_type`        (`type`),
    INDEX `idx_templates_is_active`   (`is_active`),
    INDEX `idx_templates_industry`    (`industry`),
    FULLTEXT INDEX `ft_templates_name_desc` (`name`, `description`),

    CONSTRAINT `fk_templates_category_id`
        FOREIGN KEY (`category_id`) REFERENCES `template_categories` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Reusable website/page/section templates with full content JSON';

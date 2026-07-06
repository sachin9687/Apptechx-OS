-- ============================================================
-- Migration 0013: sections & components
-- A page is built from ordered sections. Each section holds
-- an ordered list of component instances.
-- ============================================================

-- ── sections ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `sections` (
    `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_id`      BIGINT UNSIGNED NOT NULL,
    `tenant_id`    CHAR(36)        NOT NULL,
    `name`         VARCHAR(255)    NULL      COMMENT 'Internal label for the editor',
    `type`         VARCHAR(100)    NOT NULL  COMMENT 'hero, features, cta, testimonials, footer …',
    `layout`       VARCHAR(100)    NULL      COMMENT 'Layout variant slug',
    `sort_order`   SMALLINT        NOT NULL DEFAULT 0,
    `is_hidden`    TINYINT(1)      NOT NULL DEFAULT 0,
    `is_locked`    TINYINT(1)      NOT NULL DEFAULT 0 COMMENT 'Locked sections cannot be edited by non-admins',
    `bg_color`     VARCHAR(7)      NULL,
    `bg_image_url` VARCHAR(500)    NULL,
    `padding`      JSON            NULL      COMMENT '{top, right, bottom, left} in px',
    `settings`     JSON            NULL      COMMENT 'Section-specific settings blob',
    `created_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_sections_page_id`   (`page_id`),
    INDEX `idx_sections_tenant_id` (`tenant_id`),
    INDEX `idx_sections_type`      (`type`),

    CONSTRAINT `fk_sections_page_id`
        FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Ordered page sections (rows/blocks) within a page';

-- ── component_library ──────────────────────────────────────
-- Platform-level reusable component definitions.
CREATE TABLE IF NOT EXISTS `component_library` (
    `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`         VARCHAR(255)    NOT NULL,
    `slug`         VARCHAR(150)    NOT NULL UNIQUE,
    `category`     VARCHAR(100)    NOT NULL COMMENT 'text, image, button, form, map, video …',
    `description`  TEXT            NULL,
    `icon`         VARCHAR(100)    NULL,
    `preview_url`  VARCHAR(500)    NULL,
    `default_props` JSON           NOT NULL COMMENT 'Default property schema / values',
    `prop_schema`  JSON            NOT NULL COMMENT 'JSON Schema for property validation',
    `is_premium`   TINYINT(1)      NOT NULL DEFAULT 0,
    `is_active`    TINYINT(1)      NOT NULL DEFAULT 1,
    `sort_order`   SMALLINT        NOT NULL DEFAULT 0,
    `created_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_cl_category`  (`category`),
    INDEX `idx_cl_is_active` (`is_active`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='System-wide library of draggable UI components';

-- ── components ─────────────────────────────────────────────
-- Instances of library components placed inside sections.
CREATE TABLE IF NOT EXISTS `components` (
    `id`                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `section_id`           BIGINT UNSIGNED NOT NULL,
    `page_id`              BIGINT UNSIGNED NOT NULL,
    `tenant_id`            CHAR(36)        NOT NULL,
    `component_library_id` BIGINT UNSIGNED NOT NULL,
    `sort_order`           SMALLINT        NOT NULL DEFAULT 0,
    `props`                JSON            NOT NULL COMMENT 'Instance property values',
    `styles`               JSON            NULL      COMMENT 'Inline style overrides per breakpoint',
    `is_hidden`            TINYINT(1)      NOT NULL DEFAULT 0,
    `is_locked`            TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at`           TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`           TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_components_section_id` (`section_id`),
    INDEX `idx_components_page_id`    (`page_id`),
    INDEX `idx_components_library_id` (`component_library_id`),

    CONSTRAINT `fk_components_section_id`
        FOREIGN KEY (`section_id`) REFERENCES `sections` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_components_library_id`
        FOREIGN KEY (`component_library_id`) REFERENCES `component_library` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Component instances placed inside page sections';

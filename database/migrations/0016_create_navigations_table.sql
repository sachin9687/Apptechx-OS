-- ============================================================
-- Migration 0016: navigations & navigation_items
-- Site navigation menus (header, footer, sidebar, custom).
-- ============================================================

CREATE TABLE IF NOT EXISTS `navigations` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `website_id` BIGINT UNSIGNED NOT NULL,
    `tenant_id`  CHAR(36)        NOT NULL,
    `name`       VARCHAR(100)    NOT NULL  COMMENT 'Internal label',
    `location`   VARCHAR(50)     NOT NULL  COMMENT 'header, footer, sidebar, custom',
    `is_active`  TINYINT(1)      NOT NULL DEFAULT 1,
    `settings`   JSON            NULL,
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_nav_website_id` (`website_id`),

    CONSTRAINT `fk_nav_website_id`
        FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Navigation menu containers per website';

-- ── navigation_items ──────────────────────────────────────
-- Self-referencing for unlimited depth (recommended ≤ 3 levels).
CREATE TABLE IF NOT EXISTS `navigation_items` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `navigation_id` BIGINT UNSIGNED NOT NULL,
    `parent_id`     BIGINT UNSIGNED NULL      COMMENT 'Self-reference for nested dropdowns',
    `page_id`       BIGINT UNSIGNED NULL      COMMENT 'Internal page link',
    `label`         VARCHAR(255)    NOT NULL,
    `url`           VARCHAR(500)    NULL       COMMENT 'External URL override',
    `target`        ENUM('_self','_blank') NOT NULL DEFAULT '_self',
    `icon`          VARCHAR(100)    NULL,
    `is_hidden`     TINYINT(1)      NOT NULL DEFAULT 0,
    `sort_order`    SMALLINT        NOT NULL DEFAULT 0,
    `css_classes`   VARCHAR(255)    NULL,
    `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_ni_navigation_id` (`navigation_id`),
    INDEX `idx_ni_parent_id`     (`parent_id`),
    INDEX `idx_ni_page_id`       (`page_id`),

    CONSTRAINT `fk_ni_navigation_id`
        FOREIGN KEY (`navigation_id`) REFERENCES `navigations` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_ni_parent_id`
        FOREIGN KEY (`parent_id`) REFERENCES `navigation_items` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_ni_page_id`
        FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Self-referencing navigation menu items (unlimited depth)';

-- ============================================================
-- Migration 0012: pages
-- Individual pages within a website.
-- ============================================================

CREATE TABLE IF NOT EXISTS `pages` (
    `id`                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `website_id`           BIGINT UNSIGNED NOT NULL,
    `tenant_id`            CHAR(36)        NOT NULL,
    `parent_id`            BIGINT UNSIGNED NULL      COMMENT 'For hierarchical pages / sub-pages',
    `template_id`          BIGINT UNSIGNED NULL      COMMENT 'Starting template used',
    `title`                VARCHAR(255)    NOT NULL,
    `slug`                 VARCHAR(255)    NOT NULL  COMMENT 'URL path segment e.g. about-us',
    `full_path`            VARCHAR(500)    NOT NULL  COMMENT 'Full URL path e.g. /services/web-design',
    `type`                 ENUM(
                               'page',
                               'landing',
                               'blog_post',
                               'product',
                               'category',
                               'legal',
                               'error_404',
                               'error_500'
                           ) NOT NULL DEFAULT 'page',
    `status`               ENUM(
                               'draft',
                               'published',
                               'scheduled',
                               'archived'
                           ) NOT NULL DEFAULT 'draft',
    `is_homepage`          TINYINT(1)      NOT NULL DEFAULT 0,
    `show_in_nav`          TINYINT(1)      NOT NULL DEFAULT 1,
    `password_protected`   TINYINT(1)      NOT NULL DEFAULT 0,
    `sort_order`           SMALLINT        NOT NULL DEFAULT 0,
    `published_at`         TIMESTAMP       NULL,
    `scheduled_at`         TIMESTAMP       NULL,

    -- SEO (top-level quick access; detail in seo_metadata)
    `seo_title`            VARCHAR(255)    NULL,
    `seo_description`      VARCHAR(500)    NULL,
    `og_image_url`         VARCHAR(500)    NULL,

    -- AI context
    `ai_generated`         TINYINT(1)      NOT NULL DEFAULT 0,
    `ai_prompt`            TEXT            NULL,

    `created_by`           BIGINT UNSIGNED NULL,
    `updated_by`           BIGINT UNSIGNED NULL,
    `created_at`           TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`           TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`           TIMESTAMP       NULL,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_pages_path_website`   (`full_path`, `website_id`),
    INDEX `idx_pages_website_id`         (`website_id`),
    INDEX `idx_pages_tenant_id`          (`tenant_id`),
    INDEX `idx_pages_parent_id`          (`parent_id`),
    INDEX `idx_pages_status`             (`status`),
    INDEX `idx_pages_type`               (`type`),

    CONSTRAINT `fk_pages_website_id`
        FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_pages_parent_id`
        FOREIGN KEY (`parent_id`) REFERENCES `pages` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Website pages with hierarchy, scheduling, and AI context';

-- ── page_versions ──────────────────────────────────────────
-- Stores full snapshots of a page for history and rollback.
CREATE TABLE IF NOT EXISTS `page_versions` (
    `id`            BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_id`       BIGINT UNSIGNED NOT NULL,
    `version`       SMALLINT UNSIGNED NOT NULL DEFAULT 1,
    `label`         VARCHAR(255)    NULL      COMMENT 'Optional user label e.g. "Before redesign"',
    `content`       LONGTEXT        NOT NULL  COMMENT 'Full serialised page JSON snapshot',
    `created_by`    BIGINT UNSIGNED NULL,
    `is_published`  TINYINT(1)      NOT NULL DEFAULT 0,
    `created_at`    TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_page_versions` (`page_id`, `version`),
    INDEX `idx_pv_page_id` (`page_id`),

    CONSTRAINT `fk_pv_page_id`
        FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Full snapshots of page content for version history and rollback';

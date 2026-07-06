-- ============================================================
-- Migration 0017: seo_metadata
-- Extended SEO and Open Graph metadata per page.
-- ============================================================

CREATE TABLE IF NOT EXISTS `seo_metadata` (
    `id`                   BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_id`              BIGINT UNSIGNED NOT NULL,
    `website_id`           BIGINT UNSIGNED NOT NULL,
    `tenant_id`            CHAR(36)        NOT NULL,

    -- Core meta tags
    `meta_title`           VARCHAR(255)    NULL,
    `meta_description`     VARCHAR(500)    NULL,
    `meta_keywords`        VARCHAR(500)    NULL,
    `canonical_url`        VARCHAR(500)    NULL,
    `robots`               VARCHAR(100)    NOT NULL DEFAULT 'index, follow',

    -- Open Graph
    `og_title`             VARCHAR(255)    NULL,
    `og_description`       VARCHAR(500)    NULL,
    `og_image_url`         VARCHAR(500)    NULL,
    `og_image_alt`         VARCHAR(255)    NULL,
    `og_type`              VARCHAR(50)     NOT NULL DEFAULT 'website',

    -- Twitter Card
    `twitter_card`         ENUM('summary','summary_large_image','app','player') NOT NULL DEFAULT 'summary_large_image',
    `twitter_title`        VARCHAR(255)    NULL,
    `twitter_description`  VARCHAR(500)    NULL,
    `twitter_image_url`    VARCHAR(500)    NULL,
    `twitter_creator`      VARCHAR(100)    NULL,
    `twitter_site`         VARCHAR(100)    NULL,

    -- Schema.org / Structured Data
    `schema_type`          VARCHAR(50)     NULL COMMENT 'Organization, Article, Product, …',
    `schema_json`          JSON            NULL COMMENT 'Full JSON-LD blob',

    -- Sitemap
    `sitemap_priority`     DECIMAL(2,1)    NOT NULL DEFAULT 0.5,
    `sitemap_change_freq`  ENUM('always','hourly','daily','weekly','monthly','yearly','never') NOT NULL DEFAULT 'monthly',
    `sitemap_include`      TINYINT(1)      NOT NULL DEFAULT 1,

    `created_at`           TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`           TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_seo_page_id`    (`page_id`),
    INDEX `idx_seo_website_id`     (`website_id`),
    INDEX `idx_seo_tenant_id`      (`tenant_id`),

    CONSTRAINT `fk_seo_page_id`
        FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_seo_website_id`
        FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Extended SEO, Open Graph, Twitter Card, and Schema.org metadata per page';

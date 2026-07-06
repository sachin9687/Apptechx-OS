-- ============================================================
-- Migration 0020: website_analytics
-- Aggregated traffic and performance metrics per website/page.
-- Raw events should be in a separate append-only event store or
-- a data warehouse; this table holds pre-aggregated daily rows.
-- ============================================================

-- ── website_analytics (daily aggregates) ──────────────────
CREATE TABLE IF NOT EXISTS `website_analytics` (
    `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `website_id`          BIGINT UNSIGNED NOT NULL,
    `tenant_id`           CHAR(36)        NOT NULL,
    `date`                DATE            NOT NULL,

    -- Traffic
    `page_views`          INT UNSIGNED    NOT NULL DEFAULT 0,
    `unique_visitors`     INT UNSIGNED    NOT NULL DEFAULT 0,
    `sessions`            INT UNSIGNED    NOT NULL DEFAULT 0,
    `bounce_rate`         DECIMAL(5,2)    NULL      COMMENT 'Percentage 0-100',
    `avg_session_duration` INT UNSIGNED   NULL      COMMENT 'Seconds',

    -- Acquisition
    `traffic_organic`     INT UNSIGNED    NOT NULL DEFAULT 0,
    `traffic_direct`      INT UNSIGNED    NOT NULL DEFAULT 0,
    `traffic_referral`    INT UNSIGNED    NOT NULL DEFAULT 0,
    `traffic_social`      INT UNSIGNED    NOT NULL DEFAULT 0,
    `traffic_email`       INT UNSIGNED    NOT NULL DEFAULT 0,
    `traffic_paid`        INT UNSIGNED    NOT NULL DEFAULT 0,

    -- Performance
    `lcp_avg_ms`          INT UNSIGNED    NULL      COMMENT 'Largest Contentful Paint avg (ms)',
    `fid_avg_ms`          INT UNSIGNED    NULL      COMMENT 'First Input Delay avg (ms)',
    `cls_avg`             DECIMAL(6,4)    NULL      COMMENT 'Cumulative Layout Shift avg score',

    -- Conversions
    `form_views`          INT UNSIGNED    NOT NULL DEFAULT 0,
    `form_submissions`    INT UNSIGNED    NOT NULL DEFAULT 0,
    `conversion_rate`     DECIMAL(5,2)    NULL      COMMENT 'Percentage',

    `created_at`          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_analytics_website_date` (`website_id`, `date`),
    INDEX `idx_analytics_tenant_id`  (`tenant_id`),
    INDEX `idx_analytics_date`       (`date`),

    CONSTRAINT `fk_analytics_website_id`
        FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Daily aggregated website analytics including traffic, CWVs, and conversions';

-- ── page_analytics (daily per-page views) ─────────────────
CREATE TABLE IF NOT EXISTS `page_analytics` (
    `id`              BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `page_id`         BIGINT UNSIGNED NOT NULL,
    `website_id`      BIGINT UNSIGNED NOT NULL,
    `tenant_id`       CHAR(36)        NOT NULL,
    `date`            DATE            NOT NULL,
    `page_views`      INT UNSIGNED    NOT NULL DEFAULT 0,
    `unique_visitors` INT UNSIGNED    NOT NULL DEFAULT 0,
    `avg_time_on_page` INT UNSIGNED   NULL      COMMENT 'Seconds',
    `exits`           INT UNSIGNED    NOT NULL DEFAULT 0,
    `created_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`      TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_page_analytics_page_date` (`page_id`, `date`),
    INDEX `idx_pa_website_id` (`website_id`),
    INDEX `idx_pa_tenant_id`  (`tenant_id`),
    INDEX `idx_pa_date`       (`date`),

    CONSTRAINT `fk_pa_page_id`
        FOREIGN KEY (`page_id`) REFERENCES `pages` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Daily page-level analytics (views, exits, dwell time)';

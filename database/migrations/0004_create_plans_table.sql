-- ============================================================
-- Migration 0004: plans
-- Subscription plans available on the platform.
-- ============================================================

CREATE TABLE IF NOT EXISTS `plans` (
    `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `name`                VARCHAR(100)    NOT NULL,
    `slug`                VARCHAR(100)    NOT NULL UNIQUE,
    `description`         TEXT            NULL,
    `price_monthly`       DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `price_yearly`        DECIMAL(10,2)   NOT NULL DEFAULT 0.00,
    `currency`            CHAR(3)         NOT NULL DEFAULT 'USD',
    `trial_days`          SMALLINT        NOT NULL DEFAULT 14,

    -- Limits (NULL = unlimited)
    `max_websites`        SMALLINT UNSIGNED NULL    COMMENT 'Max websites per tenant',
    `max_pages_per_site`  SMALLINT UNSIGNED NULL    COMMENT 'Max pages per website',
    `max_team_members`    SMALLINT UNSIGNED NULL,
    `max_ai_credits`      INT UNSIGNED    NULL      COMMENT 'Monthly AI token credits',
    `storage_gb`          DECIMAL(6,2)    NOT NULL DEFAULT 1.00,
    `bandwidth_gb`        DECIMAL(8,2)    NULL      COMMENT 'Monthly CDN bandwidth; NULL = unlimited',
    `custom_domain`       TINYINT(1)      NOT NULL DEFAULT 0,
    `remove_branding`     TINYINT(1)      NOT NULL DEFAULT 0,
    `priority_support`    TINYINT(1)      NOT NULL DEFAULT 0,
    `analytics`           TINYINT(1)      NOT NULL DEFAULT 0,
    `ecommerce`           TINYINT(1)      NOT NULL DEFAULT 0,
    `api_access`          TINYINT(1)      NOT NULL DEFAULT 0,

    -- Stripe / payment gateway
    `stripe_product_id`       VARCHAR(255) NULL,
    `stripe_price_monthly_id` VARCHAR(255) NULL,
    `stripe_price_yearly_id`  VARCHAR(255) NULL,

    `is_active`           TINYINT(1)      NOT NULL DEFAULT 1,
    `is_public`           TINYINT(1)      NOT NULL DEFAULT 1 COMMENT '0 = hidden / enterprise-only',
    `sort_order`          SMALLINT        NOT NULL DEFAULT 0,
    `created_at`          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_plans_is_active` (`is_active`),
    INDEX `idx_plans_sort_order` (`sort_order`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Subscription plan catalogue with per-plan limits and Stripe IDs';

-- ============================================================
-- Migration 0005: subscriptions
-- Links a tenant to a plan for a billing period.
-- ============================================================

CREATE TABLE IF NOT EXISTS `subscriptions` (
    `id`                       BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`                CHAR(36)        NOT NULL,
    `plan_id`                  BIGINT UNSIGNED NOT NULL,
    `billing_interval`         ENUM('monthly','yearly') NOT NULL DEFAULT 'monthly',
    `status`                   ENUM(
                                   'trialing',
                                   'active',
                                   'past_due',
                                   'cancelled',
                                   'expired',
                                   'paused'
                               ) NOT NULL DEFAULT 'trialing',

    -- Gateway references
    `stripe_subscription_id`   VARCHAR(255)    NULL UNIQUE,
    `stripe_customer_id`       VARCHAR(255)    NULL,

    -- Period tracking
    `current_period_start`     TIMESTAMP       NULL,
    `current_period_end`       TIMESTAMP       NULL,
    `trial_start`              TIMESTAMP       NULL,
    `trial_end`                TIMESTAMP       NULL,
    `cancelled_at`             TIMESTAMP       NULL,
    `cancel_at_period_end`     TINYINT(1)      NOT NULL DEFAULT 0,
    `paused_at`                TIMESTAMP       NULL,
    `resumed_at`               TIMESTAMP       NULL,

    -- Seat billing
    `quantity`                 SMALLINT UNSIGNED NOT NULL DEFAULT 1 COMMENT 'Seat count for per-seat plans',

    -- Overrides applied by admin/coupon
    `discount_percent`         DECIMAL(5,2)    NOT NULL DEFAULT 0.00,
    `discount_expires_at`      TIMESTAMP       NULL,
    `notes`                    TEXT            NULL,

    `created_at`               TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`               TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_subscriptions_tenant_id`  (`tenant_id`),
    INDEX `idx_subscriptions_plan_id`    (`plan_id`),
    INDEX `idx_subscriptions_status`     (`status`),
    INDEX `idx_subscriptions_period_end` (`current_period_end`),

    CONSTRAINT `fk_subscriptions_tenant_id`
        FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_subscriptions_plan_id`
        FOREIGN KEY (`plan_id`) REFERENCES `plans` (`id`)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Active and historical plan subscriptions per tenant';

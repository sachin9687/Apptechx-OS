-- ============================================================
-- Migration 0006: invoices
-- One invoice per billing cycle per tenant.
-- ============================================================

CREATE TABLE IF NOT EXISTS `invoices` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`        CHAR(36)        NOT NULL,
    `subscription_id`  BIGINT UNSIGNED NULL      COMMENT 'NULL for one-time charges',
    `invoice_number`   VARCHAR(50)     NOT NULL UNIQUE COMMENT 'Human-readable e.g. INV-2026-00042',
    `status`           ENUM(
                           'draft',
                           'open',
                           'paid',
                           'void',
                           'uncollectible'
                       ) NOT NULL DEFAULT 'draft',

    -- Amounts (all in smallest currency unit or as DECIMAL)
    `subtotal`         DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `tax_rate`         DECIMAL(6,4)    NOT NULL DEFAULT 0.0000,
    `tax_amount`       DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `discount_amount`  DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `total`            DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `amount_paid`      DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `amount_remaining` DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `currency`         CHAR(3)         NOT NULL DEFAULT 'USD',

    -- Billing address (snapshot at invoice time)
    `billing_name`     VARCHAR(255)    NULL,
    `billing_email`    VARCHAR(255)    NULL,
    `billing_address`  JSON            NULL,

    -- Dates
    `due_date`         DATE            NULL,
    `paid_at`          TIMESTAMP       NULL,
    `period_start`     DATE            NULL,
    `period_end`       DATE            NULL,

    -- Gateway
    `stripe_invoice_id` VARCHAR(255)   NULL UNIQUE,
    `stripe_payment_intent_id` VARCHAR(255) NULL,
    `payment_method_type` VARCHAR(50)  NULL COMMENT 'card, bank_transfer, etc.',

    `notes`            TEXT            NULL,
    `pdf_url`          VARCHAR(500)    NULL,
    `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_invoices_tenant_id`       (`tenant_id`),
    INDEX `idx_invoices_subscription_id` (`subscription_id`),
    INDEX `idx_invoices_status`          (`status`),
    INDEX `idx_invoices_due_date`        (`due_date`),

    CONSTRAINT `fk_invoices_tenant_id`
        FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_invoices_subscription_id`
        FOREIGN KEY (`subscription_id`) REFERENCES `subscriptions` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Billing invoices per tenant with full amount breakdown';

-- ── invoice_items ──────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `invoice_items` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `invoice_id`  BIGINT UNSIGNED NOT NULL,
    `description` VARCHAR(500)    NOT NULL,
    `quantity`    DECIMAL(10,2)   NOT NULL DEFAULT 1.00,
    `unit_price`  DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `amount`      DECIMAL(12,2)   NOT NULL DEFAULT 0.00,
    `sort_order`  SMALLINT        NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_invoice_items_invoice_id` (`invoice_id`),

    CONSTRAINT `fk_invoice_items_invoice_id`
        FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Line items for each invoice';

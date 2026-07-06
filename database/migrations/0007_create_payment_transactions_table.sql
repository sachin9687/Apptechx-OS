-- ============================================================
-- Migration 0007: payment_transactions
-- Full payment ledger — every charge / refund / dispute event.
-- ============================================================

CREATE TABLE IF NOT EXISTS `payment_transactions` (
    `id`                BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`         CHAR(36)        NOT NULL,
    `invoice_id`        BIGINT UNSIGNED NULL,
    `type`              ENUM(
                            'charge',
                            'refund',
                            'dispute',
                            'dispute_won',
                            'dispute_lost',
                            'credit',
                            'adjustment'
                        ) NOT NULL,
    `status`            ENUM(
                            'pending',
                            'succeeded',
                            'failed',
                            'cancelled',
                            'disputed',
                            'refunded'
                        ) NOT NULL DEFAULT 'pending',
    `amount`            DECIMAL(12,2)   NOT NULL,
    `currency`          CHAR(3)         NOT NULL DEFAULT 'USD',
    `payment_method`    VARCHAR(50)     NULL COMMENT 'card, paypal, wire, etc.',
    `card_brand`        VARCHAR(20)     NULL COMMENT 'visa, mastercard, amex …',
    `card_last4`        CHAR(4)         NULL,
    `gateway`           VARCHAR(50)     NOT NULL DEFAULT 'stripe',
    `gateway_txn_id`    VARCHAR(255)    NULL UNIQUE COMMENT 'Stripe charge ID or equivalent',
    `gateway_response`  JSON            NULL      COMMENT 'Raw gateway payload for debugging',
    `failure_code`      VARCHAR(100)    NULL,
    `failure_message`   TEXT            NULL,
    `ip_address`        VARCHAR(45)     NULL,
    `description`       VARCHAR(500)    NULL,
    `processed_at`      TIMESTAMP       NULL,
    `created_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_payment_txn_tenant_id`  (`tenant_id`),
    INDEX `idx_payment_txn_invoice_id` (`invoice_id`),
    INDEX `idx_payment_txn_status`     (`status`),
    INDEX `idx_payment_txn_type`       (`type`),

    CONSTRAINT `fk_payment_txn_tenant_id`
        FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_payment_txn_invoice_id`
        FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Full payment ledger: charges, refunds, disputes';

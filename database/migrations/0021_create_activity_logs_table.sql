-- ============================================================
-- Migration 0021: activity_logs
-- Immutable audit trail for every significant action taken
-- on the platform. Never update or delete rows from this table.
-- ============================================================

CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`      CHAR(36)        NULL      COMMENT 'NULL = platform-level event',
    `user_id`        BIGINT UNSIGNED NULL      COMMENT 'NULL = system/automated action',
    `user_email`     VARCHAR(255)    NULL      COMMENT 'Snapshot at time of action',
    `user_name`      VARCHAR(255)    NULL,

    -- Subject (the thing being acted upon)
    `subject_type`   VARCHAR(100)    NOT NULL  COMMENT 'Model class e.g. Website, Page, User',
    `subject_id`     BIGINT UNSIGNED NULL,
    `subject_label`  VARCHAR(255)    NULL      COMMENT 'Human-readable identifier snapshot',

    -- Action
    `action`         VARCHAR(100)    NOT NULL  COMMENT 'created, updated, deleted, published, …',
    `description`    TEXT            NULL,

    -- Change tracking
    `old_values`     JSON            NULL      COMMENT 'State before the action',
    `new_values`     JSON            NULL      COMMENT 'State after the action',
    `properties`     JSON            NULL      COMMENT 'Any additional context',

    -- Request context
    `ip_address`     VARCHAR(45)     NULL,
    `user_agent`     VARCHAR(500)    NULL,
    `request_url`    VARCHAR(500)    NULL,
    `request_method` VARCHAR(10)     NULL,

    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_al_tenant_id`    (`tenant_id`),
    INDEX `idx_al_user_id`      (`user_id`),
    INDEX `idx_al_subject`      (`subject_type`, `subject_id`),
    INDEX `idx_al_action`       (`action`),
    INDEX `idx_al_created_at`   (`created_at`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Immutable audit trail — never UPDATE or DELETE rows';

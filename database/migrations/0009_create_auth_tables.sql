-- ============================================================
-- Migration 0009: sessions & auth tokens
-- ============================================================

-- ── sessions ──────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `sessions` (
    `id`            VARCHAR(255)    NOT NULL,
    `user_id`       BIGINT UNSIGNED NULL,
    `tenant_id`     CHAR(36)        NULL,
    `ip_address`    VARCHAR(45)     NULL,
    `user_agent`    TEXT            NULL,
    `payload`       LONGTEXT        NOT NULL,
    `last_activity` INT UNSIGNED    NOT NULL,

    PRIMARY KEY (`id`),
    INDEX `idx_sessions_user_id`       (`user_id`),
    INDEX `idx_sessions_last_activity` (`last_activity`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Server-side session store';

-- ── password_resets ────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `password_resets` (
    `id`         BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `email`      VARCHAR(255)    NOT NULL,
    `token`      VARCHAR(255)    NOT NULL COMMENT 'Hashed token',
    `created_at` TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `expires_at` TIMESTAMP       NOT NULL,
    `used_at`    TIMESTAMP       NULL,

    PRIMARY KEY (`id`),
    INDEX `idx_password_resets_email`      (`email`),
    INDEX `idx_password_resets_token`      (`token`(64)),
    INDEX `idx_password_resets_expires_at` (`expires_at`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Password reset tokens with expiry';

-- ── personal_access_tokens ────────────────────────────────
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tokenable_type` VARCHAR(255)    NOT NULL COMMENT 'Polymorphic model class',
    `tokenable_id`   BIGINT UNSIGNED NOT NULL,
    `tenant_id`      CHAR(36)        NULL,
    `name`           VARCHAR(255)    NOT NULL COMMENT 'User-facing token label',
    `token`          VARCHAR(64)     NOT NULL UNIQUE COMMENT 'SHA256 of the plain token',
    `abilities`      JSON            NULL              COMMENT 'Array of permission slugs',
    `last_used_at`   TIMESTAMP       NULL,
    `expires_at`     TIMESTAMP       NULL,
    `revoked_at`     TIMESTAMP       NULL,
    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_pat_tokenable` (`tokenable_type`, `tokenable_id`),
    INDEX `idx_pat_token`     (`token`)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='API personal access tokens (Sanctum-style)';

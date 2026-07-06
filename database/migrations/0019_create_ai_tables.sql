-- ============================================================
-- Migration 0019: AI generation jobs & usage logs
-- Tracks every AI request made through the website builder.
-- ============================================================

-- ── ai_generation_jobs ────────────────────────────────────
CREATE TABLE IF NOT EXISTS `ai_generation_jobs` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`        CHAR(36)        NOT NULL,
    `user_id`          BIGINT UNSIGNED NULL,
    `website_id`       BIGINT UNSIGNED NULL,
    `page_id`          BIGINT UNSIGNED NULL,

    -- Job classification
    `job_type`         ENUM(
                           'generate_website',
                           'generate_page',
                           'generate_section',
                           'generate_copy',
                           'generate_image',
                           'rewrite_copy',
                           'seo_optimize',
                           'translate',
                           'suggest_layout',
                           'generate_form',
                           'chat'
                       ) NOT NULL,
    `status`           ENUM(
                           'queued',
                           'processing',
                           'completed',
                           'failed',
                           'cancelled'
                       ) NOT NULL DEFAULT 'queued',

    -- Input / Output
    `prompt`           TEXT            NOT NULL,
    `context`          JSON            NULL       COMMENT 'Extra context sent to the AI (site info, industry…)',
    `ai_model`         VARCHAR(100)    NOT NULL   COMMENT 'e.g. gpt-4o, claude-3-5-sonnet',
    `ai_provider`      VARCHAR(50)     NOT NULL   COMMENT 'openai, anthropic, gemini, custom',
    `result`           LONGTEXT        NULL       COMMENT 'Raw AI response (JSON or text)',
    `result_applied`   TINYINT(1)      NOT NULL DEFAULT 0 COMMENT '1 = result was accepted by the user',

    -- Token accounting
    `prompt_tokens`    INT UNSIGNED    NOT NULL DEFAULT 0,
    `completion_tokens` INT UNSIGNED   NOT NULL DEFAULT 0,
    `total_tokens`     INT UNSIGNED    NOT NULL DEFAULT 0,
    `cost_usd`         DECIMAL(10,6)   NOT NULL DEFAULT 0.000000 COMMENT 'Estimated USD cost',

    -- Timing
    `queued_at`        TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `started_at`       TIMESTAMP       NULL,
    `completed_at`     TIMESTAMP       NULL,
    `duration_ms`      INT UNSIGNED    NULL       COMMENT 'Processing time in milliseconds',

    `error_code`       VARCHAR(100)    NULL,
    `error_message`    TEXT            NULL,
    `retry_count`      TINYINT         NOT NULL DEFAULT 0,
    `ip_address`       VARCHAR(45)     NULL,
    `created_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_aij_tenant_id`   (`tenant_id`),
    INDEX `idx_aij_user_id`     (`user_id`),
    INDEX `idx_aij_website_id`  (`website_id`),
    INDEX `idx_aij_status`      (`status`),
    INDEX `idx_aij_job_type`    (`job_type`),
    INDEX `idx_aij_created_at`  (`created_at`),

    CONSTRAINT `fk_aij_tenant_id`
        FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_aij_user_id`
        FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL,

    CONSTRAINT `fk_aij_website_id`
        FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='AI generation job queue with full token accounting and timing';

-- ── ai_usage_logs ─────────────────────────────────────────
-- Monthly rollup of AI usage per tenant for billing and quotas.
CREATE TABLE IF NOT EXISTS `ai_usage_logs` (
    `id`               BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`        CHAR(36)        NOT NULL,
    `year`             SMALLINT        NOT NULL,
    `month`            TINYINT         NOT NULL COMMENT '1-12',
    `total_jobs`       INT UNSIGNED    NOT NULL DEFAULT 0,
    `total_tokens`     BIGINT UNSIGNED NOT NULL DEFAULT 0,
    `total_cost_usd`   DECIMAL(12,6)   NOT NULL DEFAULT 0.000000,
    `tokens_remaining` INT             NULL     COMMENT 'NULL = unlimited',
    `updated_at`       TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_ai_usage_tenant_period` (`tenant_id`, `year`, `month`),
    INDEX `idx_ai_usage_tenant_id` (`tenant_id`),

    CONSTRAINT `fk_ai_usage_tenant_id`
        FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Monthly AI token usage rollup per tenant for quota enforcement';

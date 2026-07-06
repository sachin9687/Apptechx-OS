-- ============================================================
-- Migration 0018: forms, form_fields, form_submissions
-- Drag-and-drop forms embedded in website pages.
-- ============================================================

-- ── forms ─────────────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `forms` (
    `id`                  BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `website_id`          BIGINT UNSIGNED NOT NULL,
    `tenant_id`           CHAR(36)        NOT NULL,
    `name`                VARCHAR(255)    NOT NULL,
    `slug`                VARCHAR(150)    NOT NULL,
    `description`         TEXT            NULL,
    `submit_label`        VARCHAR(100)    NOT NULL DEFAULT 'Submit',
    `success_message`     TEXT            NULL,
    `redirect_url`        VARCHAR(500)    NULL,
    `notify_emails`       JSON            NULL      COMMENT 'Array of email addresses to notify on submit',
    `notify_subject`      VARCHAR(255)    NULL,
    `store_submissions`   TINYINT(1)      NOT NULL DEFAULT 1,
    `honeypot_enabled`    TINYINT(1)      NOT NULL DEFAULT 1,
    `recaptcha_enabled`   TINYINT(1)      NOT NULL DEFAULT 0,
    `is_active`           TINYINT(1)      NOT NULL DEFAULT 1,
    `submission_count`    INT UNSIGNED    NOT NULL DEFAULT 0,
    `settings`            JSON            NULL,
    `created_at`          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`          TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_forms_slug_website` (`slug`, `website_id`),
    INDEX `idx_forms_website_id` (`website_id`),
    INDEX `idx_forms_tenant_id`  (`tenant_id`),

    CONSTRAINT `fk_forms_website_id`
        FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Contact/lead forms embedded in website pages';

-- ── form_fields ───────────────────────────────────────────
CREATE TABLE IF NOT EXISTS `form_fields` (
    `id`           BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `form_id`      BIGINT UNSIGNED NOT NULL,
    `label`        VARCHAR(255)    NOT NULL,
    `name`         VARCHAR(100)    NOT NULL  COMMENT 'HTML input name attribute',
    `type`         ENUM(
                       'text','email','tel','number','url',
                       'textarea','select','radio','checkbox',
                       'file','date','time','hidden','divider'
                   ) NOT NULL DEFAULT 'text',
    `placeholder`  VARCHAR(255)    NULL,
    `default_value' VARCHAR(255)   NULL,
    `options`      JSON            NULL      COMMENT 'For select/radio/checkbox: [{label, value}]',
    `is_required`  TINYINT(1)      NOT NULL DEFAULT 0,
    `validation`   JSON            NULL      COMMENT 'Custom validation rules',
    `width`        ENUM('full','half','third') NOT NULL DEFAULT 'full',
    `sort_order`   SMALLINT        NOT NULL DEFAULT 0,
    `css_classes`  VARCHAR(255)    NULL,
    `created_at`   TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_ff_form_id` (`form_id`),

    CONSTRAINT `fk_ff_form_id`
        FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Field definitions for each form';

-- ── form_submissions ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS `form_submissions` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `form_id`     BIGINT UNSIGNED NOT NULL,
    `website_id`  BIGINT UNSIGNED NOT NULL,
    `tenant_id`   CHAR(36)        NOT NULL,
    `data`        JSON            NOT NULL  COMMENT 'Full key-value submission payload',
    `ip_address`  VARCHAR(45)     NULL,
    `user_agent`  VARCHAR(500)    NULL,
    `referrer`    VARCHAR(500)    NULL,
    `is_spam`     TINYINT(1)      NOT NULL DEFAULT 0,
    `is_read`     TINYINT(1)      NOT NULL DEFAULT 0,
    `read_at`     TIMESTAMP       NULL,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    INDEX `idx_fs_form_id`    (`form_id`),
    INDEX `idx_fs_website_id` (`website_id`),
    INDEX `idx_fs_tenant_id`  (`tenant_id`),
    INDEX `idx_fs_is_spam`    (`is_spam`),
    INDEX `idx_fs_is_read`    (`is_read`),

    CONSTRAINT `fk_fs_form_id`
        FOREIGN KEY (`form_id`) REFERENCES `forms` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Raw form submission data per form';

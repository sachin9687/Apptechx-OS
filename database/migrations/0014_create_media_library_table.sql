-- ============================================================
-- Migration 0014: media_library
-- Per-tenant media assets (images, videos, documents).
-- ============================================================

CREATE TABLE IF NOT EXISTS `media_library` (
    `id`             BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`      CHAR(36)        NOT NULL,
    `uploaded_by`    BIGINT UNSIGNED NULL,
    `website_id`     BIGINT UNSIGNED NULL      COMMENT 'NULL = tenant-wide asset',
    `folder`         VARCHAR(255)    NOT NULL DEFAULT '/' COMMENT 'Virtual folder path',
    `name`           VARCHAR(255)    NOT NULL  COMMENT 'Original filename',
    `slug`           VARCHAR(255)    NOT NULL,
    `alt_text`       VARCHAR(500)    NULL,
    `caption`        TEXT            NULL,
    `mime_type`      VARCHAR(100)    NOT NULL,
    `extension`      VARCHAR(10)     NOT NULL,
    `file_size`      BIGINT UNSIGNED NOT NULL  COMMENT 'Bytes',
    `width`          SMALLINT UNSIGNED NULL    COMMENT 'Pixels (images)',
    `height`         SMALLINT UNSIGNED NULL,
    `duration`       DECIMAL(10,2)   NULL      COMMENT 'Seconds (video/audio)',
    `disk`           VARCHAR(50)     NOT NULL DEFAULT 'local' COMMENT 'local, s3, gcs',
    `path`           VARCHAR(1000)   NOT NULL  COMMENT 'Storage path or S3 key',
    `url`            VARCHAR(1000)   NOT NULL  COMMENT 'Public CDN URL',
    `thumbnail_url`  VARCHAR(1000)   NULL,
    `blurhash`       VARCHAR(100)    NULL      COMMENT 'BlurHash placeholder string',
    `metadata`       JSON            NULL,
    `created_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`     TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at`     TIMESTAMP       NULL,

    PRIMARY KEY (`id`),
    INDEX `idx_media_tenant_id`   (`tenant_id`),
    INDEX `idx_media_website_id`  (`website_id`),
    INDEX `idx_media_mime_type`   (`mime_type`),
    INDEX `idx_media_folder`      (`folder`(191)),
    INDEX `idx_media_uploaded_by` (`uploaded_by`),

    CONSTRAINT `fk_media_tenant_id`
        FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE ON DELETE CASCADE,

    CONSTRAINT `fk_media_website_id`
        FOREIGN KEY (`website_id`) REFERENCES `websites` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL,

    CONSTRAINT `fk_media_uploaded_by`
        FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`)
        ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='Tenant media asset library with CDN metadata and BlurHash';

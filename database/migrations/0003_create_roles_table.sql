-- ============================================================
-- Migration 0003: roles
-- RBAC roles. System roles (tenant_id NULL) are platform-wide.
-- Tenant roles are scoped to a specific tenant workspace.
-- ============================================================

CREATE TABLE IF NOT EXISTS `roles` (
    `id`          BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    `tenant_id`   CHAR(36)        NULL      COMMENT 'NULL = system-wide role',
    `name`        VARCHAR(100)    NOT NULL,
    `slug`        VARCHAR(100)    NOT NULL  COMMENT 'Machine-readable identifier (e.g. tenant-admin)',
    `description` VARCHAR(500)    NULL,
    `is_system`   TINYINT(1)      NOT NULL DEFAULT 0 COMMENT '1 = cannot be deleted by tenant',
    `is_default`  TINYINT(1)      NOT NULL DEFAULT 0 COMMENT '1 = assigned to new members automatically',
    `sort_order`  SMALLINT        NOT NULL DEFAULT 0,
    `created_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `updated_at`  TIMESTAMP       NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    PRIMARY KEY (`id`),
    UNIQUE KEY `uq_roles_slug_tenant` (`slug`, `tenant_id`),
    INDEX      `idx_roles_tenant_id`  (`tenant_id`),

    CONSTRAINT `fk_roles_tenant_id`
        FOREIGN KEY (`tenant_id`)
        REFERENCES `tenants` (`id`)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci
  COMMENT='RBAC role definitions (system-wide and per-tenant)';

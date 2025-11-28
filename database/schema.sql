-- ============================================
-- Sci-Bono Training Management System
-- Database Schema - Core Tables
-- ============================================
-- Version: 1.0
-- Created: 2025-11-28
-- Description: Core database schema with 8 tables for user management,
--              roles, permissions, sessions, and activity logging
-- ============================================

-- Set charset and collation
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- ============================================
-- Table: organizations
-- Description: Client organizations and schools
-- ============================================
CREATE TABLE IF NOT EXISTS `organizations` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `code` VARCHAR(20) UNIQUE NOT NULL COMMENT 'Unique organization code',
    `name` VARCHAR(255) NOT NULL COMMENT 'Organization name',
    `type` ENUM('internal', 'school', 'corporate', 'ngo', 'government') NOT NULL COMMENT 'Organization type',
    `logo` VARCHAR(255) DEFAULT NULL COMMENT 'Path to logo file',
    `address` TEXT DEFAULT NULL,
    `city` VARCHAR(100) DEFAULT NULL,
    `province` VARCHAR(100) DEFAULT NULL,
    `postal_code` VARCHAR(10) DEFAULT NULL,
    `country` VARCHAR(100) DEFAULT 'South Africa',
    `contact_person` VARCHAR(255) DEFAULT NULL,
    `contact_email` VARCHAR(255) DEFAULT NULL,
    `contact_phone` VARCHAR(20) DEFAULT NULL,
    `website` VARCHAR(255) DEFAULT NULL,
    `status` ENUM('active', 'inactive', 'suspended') DEFAULT 'active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Soft delete timestamp',

    INDEX `idx_status` (`status`),
    INDEX `idx_type` (`type`),
    INDEX `idx_code` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Client organizations and schools';

-- ============================================
-- Table: users
-- Description: All system users (learners, trainers, admins)
-- ============================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `organization_id` INT UNSIGNED DEFAULT NULL COMMENT 'Associated organization',
    `email` VARCHAR(255) UNIQUE NOT NULL COMMENT 'User email (login)',
    `password` VARCHAR(255) NOT NULL COMMENT 'Bcrypt hashed password',
    `first_name` VARCHAR(100) NOT NULL,
    `last_name` VARCHAR(100) NOT NULL,
    `phone` VARCHAR(20) DEFAULT NULL,
    `profile_photo` VARCHAR(255) DEFAULT NULL COMMENT 'Path to profile photo',
    `address` TEXT DEFAULT NULL,
    `city` VARCHAR(100) DEFAULT NULL,
    `province` VARCHAR(100) DEFAULT NULL,
    `postal_code` VARCHAR(10) DEFAULT NULL,
    `id_number` VARCHAR(20) DEFAULT NULL COMMENT 'National ID number',
    `date_of_birth` DATE DEFAULT NULL,
    `gender` ENUM('male', 'female', 'other', 'prefer_not_to_say') DEFAULT NULL,
    `status` ENUM('active', 'inactive', 'suspended', 'pending') DEFAULT 'pending' COMMENT 'Account status',
    `email_verified_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Email verification timestamp',
    `email_verification_token` VARCHAR(64) DEFAULT NULL COMMENT 'Token for email verification',
    `password_reset_token` VARCHAR(64) DEFAULT NULL COMMENT 'Token for password reset',
    `password_reset_expires_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Password reset token expiry',
    `last_login_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Last successful login',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    `deleted_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Soft delete timestamp',

    FOREIGN KEY (`organization_id`) REFERENCES `organizations`(`id`) ON DELETE SET NULL,
    INDEX `idx_email` (`email`),
    INDEX `idx_status` (`status`),
    INDEX `idx_organization` (`organization_id`),
    INDEX `idx_email_verification` (`email_verification_token`),
    INDEX `idx_password_reset` (`password_reset_token`),
    FULLTEXT INDEX `idx_name` (`first_name`, `last_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='System users';

-- ============================================
-- Table: roles
-- Description: RBAC roles
-- ============================================
CREATE TABLE IF NOT EXISTS `roles` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(50) UNIQUE NOT NULL COMMENT 'Role identifier (slug)',
    `display_name` VARCHAR(100) NOT NULL COMMENT 'Human-readable role name',
    `description` TEXT DEFAULT NULL COMMENT 'Role description',
    `is_system` BOOLEAN DEFAULT FALSE COMMENT 'System role (cannot be deleted)',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='User roles for RBAC';

-- ============================================
-- Table: permissions
-- Description: Granular permissions
-- ============================================
CREATE TABLE IF NOT EXISTS `permissions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) UNIQUE NOT NULL COMMENT 'Permission identifier (e.g., users.create)',
    `display_name` VARCHAR(150) NOT NULL COMMENT 'Human-readable permission name',
    `description` TEXT DEFAULT NULL COMMENT 'Permission description',
    `module` VARCHAR(50) NOT NULL COMMENT 'Module grouping (users, courses, etc.)',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    INDEX `idx_module` (`module`),
    INDEX `idx_name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Granular permissions';

-- ============================================
-- Table: role_permissions
-- Description: Many-to-many relationship (roles <-> permissions)
-- ============================================
CREATE TABLE IF NOT EXISTS `role_permissions` (
    `role_id` INT UNSIGNED NOT NULL,
    `permission_id` INT UNSIGNED NOT NULL,

    PRIMARY KEY (`role_id`, `permission_id`),
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`permission_id`) REFERENCES `permissions`(`id`) ON DELETE CASCADE,
    INDEX `idx_role` (`role_id`),
    INDEX `idx_permission` (`permission_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Role-Permission assignments';

-- ============================================
-- Table: user_roles
-- Description: User role assignments with organization scoping
-- ============================================
CREATE TABLE IF NOT EXISTS `user_roles` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED NOT NULL,
    `role_id` INT UNSIGNED NOT NULL,
    `organization_id` INT UNSIGNED DEFAULT NULL COMMENT 'Organization scope (null = global)',
    `assigned_by` INT UNSIGNED DEFAULT NULL COMMENT 'User who assigned this role',
    `assigned_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `expires_at` TIMESTAMP NULL DEFAULT NULL COMMENT 'Role expiration (null = never)',

    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`role_id`) REFERENCES `roles`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`organization_id`) REFERENCES `organizations`(`id`) ON DELETE SET NULL,
    FOREIGN KEY (`assigned_by`) REFERENCES `users`(`id`) ON DELETE SET NULL,

    INDEX `idx_user` (`user_id`),
    INDEX `idx_role` (`role_id`),
    INDEX `idx_organization` (`organization_id`),
    INDEX `idx_assigned_by` (`assigned_by`),
    INDEX `idx_expires` (`expires_at`),
    UNIQUE KEY `unique_user_role_org` (`user_id`, `role_id`, `organization_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='User role assignments';

-- ============================================
-- Table: sessions
-- Description: PHP session storage (database-based sessions)
-- ============================================
CREATE TABLE IF NOT EXISTS `sessions` (
    `id` VARCHAR(128) PRIMARY KEY COMMENT 'Session ID',
    `user_id` INT UNSIGNED DEFAULT NULL COMMENT 'Authenticated user ID',
    `ip_address` VARCHAR(45) DEFAULT NULL COMMENT 'Client IP address',
    `user_agent` TEXT DEFAULT NULL COMMENT 'Client user agent string',
    `payload` LONGTEXT NOT NULL COMMENT 'Serialized session data',
    `last_activity` INT UNSIGNED NOT NULL COMMENT 'Unix timestamp of last activity',

    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_last_activity` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Session storage';

-- ============================================
-- Table: activity_logs
-- Description: System activity audit trail
-- ============================================
CREATE TABLE IF NOT EXISTS `activity_logs` (
    `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT UNSIGNED DEFAULT NULL COMMENT 'User who performed the action',
    `action` VARCHAR(100) NOT NULL COMMENT 'Action performed (e.g., created, updated, deleted)',
    `entity_type` VARCHAR(50) DEFAULT NULL COMMENT 'Entity type (e.g., user, course, enrollment)',
    `entity_id` INT UNSIGNED DEFAULT NULL COMMENT 'Entity ID',
    `description` TEXT DEFAULT NULL COMMENT 'Human-readable description',
    `ip_address` VARCHAR(45) DEFAULT NULL COMMENT 'Client IP address',
    `user_agent` TEXT DEFAULT NULL COMMENT 'Client user agent',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE SET NULL,
    INDEX `idx_user` (`user_id`),
    INDEX `idx_action` (`action`),
    INDEX `idx_entity` (`entity_type`, `entity_id`),
    INDEX `idx_created` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='Activity audit log';

-- ============================================
-- Re-enable foreign key checks
-- ============================================
SET FOREIGN_KEY_CHECKS = 1;

-- ============================================
-- Schema Complete
-- ============================================

-- ============================================
-- Seed Data: Default Super Admin User
-- ============================================
-- Description: Create default super administrator account for initial system access
-- ============================================

-- ============================================
-- Insert Default Super Admin User
-- ============================================
-- Email: admin@sci-bono.co.za
-- Password: Admin@123
-- Password Hash: Generated with bcrypt cost 12
-- Note: Change this password immediately after first login in production!
-- ============================================

INSERT INTO `users` (
    `organization_id`,
    `email`,
    `password`,
    `first_name`,
    `last_name`,
    `phone`,
    `status`,
    `email_verified_at`,
    `last_login_at`,
    `created_at`,
    `updated_at`
) VALUES (
    NULL, -- No organization (system user)
    'admin@sci-bono.co.za',
    '$2y$12$LQv3c1yqBWVHxkd0LHAkCOYz6TtxMQJqhN8/LewY5GyYpRFZfHi8S', -- Admin@123
    'System',
    'Administrator',
    '+27 11 403 8400',
    'active',
    NOW(),
    NULL,
    NOW(),
    NOW()
);

-- ============================================
-- Assign Super Admin Role
-- ============================================
INSERT INTO `user_roles` (
    `user_id`,
    `role_id`,
    `organization_id`,
    `assigned_by`,
    `assigned_at`,
    `expires_at`
)
SELECT
    u.id,
    r.id,
    NULL, -- Global scope (not organization-specific)
    NULL, -- Self-assigned (system initialization)
    NOW(),
    NULL -- Never expires
FROM `users` u
CROSS JOIN `roles` r
WHERE u.email = 'admin@sci-bono.co.za'
  AND r.name = 'super_admin';

-- ============================================
-- Log Activity
-- ============================================
INSERT INTO `activity_logs` (
    `user_id`,
    `action`,
    `entity_type`,
    `entity_id`,
    `description`,
    `ip_address`,
    `user_agent`,
    `created_at`
)
SELECT
    u.id,
    'created',
    'user',
    u.id,
    'System administrator account created during database seeding',
    '127.0.0.1',
    'System/Seeder',
    NOW()
FROM `users` u
WHERE u.email = 'admin@sci-bono.co.za';

-- ============================================
-- Seed Complete
-- ============================================
-- Default Credentials:
-- Email: admin@sci-bono.co.za
-- Password: Admin@123
--
-- IMPORTANT: Change the default password after first login!
-- ============================================

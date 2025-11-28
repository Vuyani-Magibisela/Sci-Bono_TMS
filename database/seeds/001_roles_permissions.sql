-- ============================================
-- Seed Data: Roles and Permissions
-- ============================================
-- Description: Insert default roles and permissions for RBAC system
-- ============================================

-- ============================================
-- Insert Roles
-- ============================================
INSERT INTO `roles` (`name`, `display_name`, `description`, `is_system`) VALUES
('super_admin', 'Super Administrator', 'Full system access with all permissions. Can manage system settings and all organizations.', TRUE),
('admin', 'Administrator', 'Sci-Bono staff member. Can manage all organizations, users, and courses but cannot modify system settings.', TRUE),
('program_manager', 'Program Manager', 'Manages training programs and courses. Can create and edit courses, manage enrollments, and view reports.', TRUE),
('organization_admin', 'Organization Administrator', 'Manages a specific organization. Can add/remove users within their organization and enroll learners in courses.', TRUE),
('trainer', 'Trainer', 'Delivers courses and grades assessments. Can view course content, manage sessions, and grade learner submissions.', TRUE),
('learner', 'Learner', 'End user who accesses courses. Can enroll in courses, complete assessments, and view their progress.', TRUE);

-- ============================================
-- Insert Permissions (grouped by module)
-- ============================================

-- User Management Permissions
INSERT INTO `permissions` (`name`, `display_name`, `description`, `module`) VALUES
('users.create', 'Create Users', 'Create new user accounts', 'users'),
('users.view', 'View Users', 'View user profiles and listings', 'users'),
('users.edit', 'Edit Users', 'Modify user account details', 'users'),
('users.delete', 'Delete Users', 'Delete or deactivate user accounts', 'users');

-- Organization Management Permissions
INSERT INTO `permissions` (`name`, `display_name`, `description`, `module`) VALUES
('organizations.create', 'Create Organizations', 'Create new organizations', 'organizations'),
('organizations.view', 'View Organizations', 'View organization details', 'organizations'),
('organizations.edit', 'Edit Organizations', 'Modify organization details', 'organizations'),
('organizations.delete', 'Delete Organizations', 'Delete organizations', 'organizations');

-- Course Management Permissions
INSERT INTO `permissions` (`name`, `display_name`, `description`, `module`) VALUES
('courses.create', 'Create Courses', 'Create new training courses', 'courses'),
('courses.view', 'View Courses', 'View course content and details', 'courses'),
('courses.edit', 'Edit Courses', 'Modify course content and settings', 'courses'),
('courses.delete', 'Delete Courses', 'Delete courses', 'courses'),
('courses.publish', 'Publish Courses', 'Publish or unpublish courses', 'courses');

-- Enrollment Management Permissions
INSERT INTO `permissions` (`name`, `display_name`, `description`, `module`) VALUES
('enrollments.create', 'Create Enrollments', 'Enroll users in courses', 'enrollments'),
('enrollments.view', 'View Enrollments', 'View enrollment records', 'enrollments'),
('enrollments.delete', 'Delete Enrollments', 'Remove user enrollments', 'enrollments');

-- Assessment Management Permissions
INSERT INTO `permissions` (`name`, `display_name`, `description`, `module`) VALUES
('assessments.create', 'Create Assessments', 'Create quizzes and exams', 'assessments'),
('assessments.view', 'View Assessments', 'View assessment questions and submissions', 'assessments'),
('assessments.edit', 'Edit Assessments', 'Modify assessment questions', 'assessments'),
('assessments.grade', 'Grade Assessments', 'Grade learner submissions', 'assessments');

-- Reporting Permissions
INSERT INTO `permissions` (`name`, `display_name`, `description`, `module`) VALUES
('reports.view', 'View Reports', 'Access system reports and analytics', 'reports'),
('reports.export', 'Export Reports', 'Export reports to Excel/PDF', 'reports');

-- System Management Permissions
INSERT INTO `permissions` (`name`, `display_name`, `description`, `module`) VALUES
('system.settings', 'System Settings', 'Modify system configuration and settings', 'system'),
('system.logs', 'View System Logs', 'Access system activity logs', 'system');

-- ============================================
-- Assign Permissions to Roles
-- ============================================

-- Super Admin: ALL PERMISSIONS
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id
FROM `roles` r
CROSS JOIN `permissions` p
WHERE r.name = 'super_admin';

-- Admin: All permissions EXCEPT system.settings
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id
FROM `roles` r
CROSS JOIN `permissions` p
WHERE r.name = 'admin'
  AND p.name != 'system.settings';

-- Program Manager: Course, enrollment, assessment, and report management
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id
FROM `roles` r
CROSS JOIN `permissions` p
WHERE r.name = 'program_manager'
  AND (
    p.module IN ('courses', 'enrollments', 'assessments', 'reports')
  );

-- Organization Admin: User management (scoped), enrollments, view reports
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id
FROM `roles` r
CROSS JOIN `permissions` p
WHERE r.name = 'organization_admin'
  AND (
    p.module = 'users'
    OR p.module = 'enrollments'
    OR p.name = 'reports.view'
  );

-- Trainer: View courses, manage assessments, view enrollments
INSERT INTO `role_permissions` (`role_id`, `permission_id`)
SELECT r.id, p.id
FROM `roles` r
CROSS JOIN `permissions` p
WHERE r.name = 'trainer'
  AND (
    p.name = 'courses.view'
    OR p.module = 'assessments'
    OR p.name = 'enrollments.view'
  );

-- Learner: No administrative permissions (access controlled via enrollments)
-- Learners don't need explicit permissions as their access is managed through course enrollments

-- ============================================
-- Seed Complete
-- ============================================

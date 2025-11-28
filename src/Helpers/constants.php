<?php

/**
 * Application Constants
 *
 * Define constants used throughout the application
 */

// ============================================
// User Statuses
// ============================================
define('USER_STATUS_ACTIVE', 'active');
define('USER_STATUS_INACTIVE', 'inactive');
define('USER_STATUS_SUSPENDED', 'suspended');
define('USER_STATUS_PENDING', 'pending');

// ============================================
// Organization Statuses
// ============================================
define('ORG_STATUS_ACTIVE', 'active');
define('ORG_STATUS_INACTIVE', 'inactive');
define('ORG_STATUS_SUSPENDED', 'suspended');

// ============================================
// Organization Types
// ============================================
define('ORG_TYPE_INTERNAL', 'internal');
define('ORG_TYPE_SCHOOL', 'school');
define('ORG_TYPE_CORPORATE', 'corporate');
define('ORG_TYPE_NGO', 'ngo');
define('ORG_TYPE_GOVERNMENT', 'government');

// ============================================
// Role Names
// ============================================
define('ROLE_SUPER_ADMIN', 'super_admin');
define('ROLE_ADMIN', 'admin');
define('ROLE_PROGRAM_MANAGER', 'program_manager');
define('ROLE_ORGANIZATION_ADMIN', 'organization_admin');
define('ROLE_TRAINER', 'trainer');
define('ROLE_LEARNER', 'learner');

// ============================================
// Permission Modules
// ============================================
define('PERMISSION_MODULE_USERS', 'users');
define('PERMISSION_MODULE_ORGANIZATIONS', 'organizations');
define('PERMISSION_MODULE_COURSES', 'courses');
define('PERMISSION_MODULE_ENROLLMENTS', 'enrollments');
define('PERMISSION_MODULE_ASSESSMENTS', 'assessments');
define('PERMISSION_MODULE_REPORTS', 'reports');
define('PERMISSION_MODULE_SYSTEM', 'system');

// ============================================
// Date/Time Formats
// ============================================
define('DATE_FORMAT', 'd/m/Y'); // DD/MM/YYYY (South African standard)
define('TIME_FORMAT', 'H:i'); // 24-hour format
define('DATETIME_FORMAT', 'd/m/Y H:i'); // DD/MM/YYYY HH:MM
define('DATETIME_FULL_FORMAT', 'd/m/Y H:i:s'); // DD/MM/YYYY HH:MM:SS
define('DB_DATE_FORMAT', 'Y-m-d'); // Database date format
define('DB_DATETIME_FORMAT', 'Y-m-d H:i:s'); // Database datetime format

// ============================================
// File Upload Limits
// ============================================
define('MAX_UPLOAD_SIZE', 104857600); // 100MB in bytes
define('MAX_AVATAR_SIZE', 2097152); // 2MB in bytes
define('MAX_DOCUMENT_SIZE', 52428800); // 50MB in bytes
define('MAX_VIDEO_SIZE', 524288000); // 500MB in bytes

// ============================================
// Allowed File Types
// ============================================
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif', 'webp']);
define('ALLOWED_DOCUMENT_TYPES', ['pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt']);
define('ALLOWED_VIDEO_TYPES', ['mp4', 'webm', 'avi', 'mov']);
define('ALLOWED_ARCHIVE_TYPES', ['zip', 'rar', '7z']);

// ============================================
// Pagination
// ============================================
define('PAGINATION_PER_PAGE', 20);
define('PAGINATION_MAX_PER_PAGE', 100);

// ============================================
// Session Configuration
// ============================================
define('SESSION_LIFETIME', 1800); // 30 minutes in seconds
define('SESSION_REGENERATE_AFTER', 300); // Regenerate session ID after 5 minutes

// ============================================
// Password Requirements
// ============================================
define('PASSWORD_MIN_LENGTH', 8);
define('PASSWORD_REQUIRE_UPPERCASE', true);
define('PASSWORD_REQUIRE_LOWERCASE', true);
define('PASSWORD_REQUIRE_NUMBER', true);
define('PASSWORD_REQUIRE_SPECIAL', true);

// ============================================
// Email Verification
// ============================================
define('EMAIL_VERIFICATION_EXPIRES', 3600); // 1 hour in seconds
define('PASSWORD_RESET_EXPIRES', 3600); // 1 hour in seconds

// ============================================
// Rate Limiting
// ============================================
define('RATE_LIMIT_LOGIN_ATTEMPTS', 5);
define('RATE_LIMIT_LOGIN_WINDOW', 900); // 15 minutes in seconds
define('RATE_LIMIT_API_REQUESTS', 60);
define('RATE_LIMIT_API_WINDOW', 60); // 1 minute in seconds

// ============================================
// Cache TTL
// ============================================
define('CACHE_TTL_SHORT', 300); // 5 minutes
define('CACHE_TTL_MEDIUM', 1800); // 30 minutes
define('CACHE_TTL_LONG', 3600); // 1 hour
define('CACHE_TTL_DAY', 86400); // 24 hours

// ============================================
// HTTP Status Codes
// ============================================
define('HTTP_OK', 200);
define('HTTP_CREATED', 201);
define('HTTP_NO_CONTENT', 204);
define('HTTP_BAD_REQUEST', 400);
define('HTTP_UNAUTHORIZED', 401);
define('HTTP_FORBIDDEN', 403);
define('HTTP_NOT_FOUND', 404);
define('HTTP_METHOD_NOT_ALLOWED', 405);
define('HTTP_UNPROCESSABLE_ENTITY', 422);
define('HTTP_INTERNAL_SERVER_ERROR', 500);

// ============================================
// Error Codes
// ============================================
define('ERROR_VALIDATION', 'VALIDATION_ERROR');
define('ERROR_AUTHENTICATION', 'AUTHENTICATION_ERROR');
define('ERROR_AUTHORIZATION', 'AUTHORIZATION_ERROR');
define('ERROR_NOT_FOUND', 'NOT_FOUND');
define('ERROR_SERVER', 'SERVER_ERROR');
define('ERROR_DATABASE', 'DATABASE_ERROR');

// ============================================
// Timezone
// ============================================
define('APP_TIMEZONE', 'Africa/Johannesburg');

// ============================================
// Application Version
// ============================================
define('APP_VERSION', '1.0.0');
define('APP_BUILD', '2025.11.28');

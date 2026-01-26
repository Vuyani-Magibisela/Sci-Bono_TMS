<?php

/**
 * Route Definitions
 *
 * Define application routes grouped by authentication requirements
 *
 * Route format: 'METHOD:PATH' => 'Controller@method'
 * Example: 'GET:/users/{id}' => 'UserController@show'
 *
 * Available placeholders:
 * - {id} - Numeric ID
 * - {slug} - Alphanumeric slug (lowercase, hyphens)
 * - {any} - Any character except slash
 *
 * Rate Limiting:
 * Routes that should have rate limiting applied are listed in 'rate_limited' section
 * Types: auth, api, submission, upload, password_reset
 */

return [
    // Rate-limited routes (apply RateLimitMiddleware)
    'rate_limited' => [
        // Authentication endpoints (5 requests per 5 minutes)
        'auth' => [
            '/auth/login',
            '/auth/register',
        ],
        // Password reset (3 requests per 10 minutes)
        'password_reset' => [
            '/auth/forgot-password',
        ],
        // Assessment submission endpoints (30 requests per minute)
        'submission' => [
            '/submissions/{id}/save',
            '/submissions/{id}/save-answer',
            '/submissions/{id}/submit',
        ],
        // File upload endpoints (10 requests per minute)
        'upload' => [
            '/submissions/{id}/upload-file',
            '/blocks/upload',
            '/resources',
        ],
        // API endpoints (60 requests per minute)
        'api' => [
            '/api/progress/mark-complete',
            '/api/progress/update-time',
            '/api/enrollments/enroll',
        ],
    ],
    // Public routes (no authentication required)
    'public' => [
        'GET' => [
            '/' => 'HomeController@index',
            '/test-db' => 'HomeController@testDatabase',
            '/auth/login' => 'AuthController@showLoginForm',
            '/auth/register' => 'AuthController@showRegisterForm',
            '/auth/forgot-password' => 'AuthController@showForgotPasswordForm',
            '/auth/reset-password' => 'AuthController@showResetPasswordForm',
            '/auth/verify-email' => 'AuthController@verifyEmail',
        ],
        'POST' => [
            '/auth/login' => 'AuthController@login',
            '/auth/register' => 'AuthController@register',
            '/auth/forgot-password' => 'AuthController@forgotPassword',
            '/auth/reset-password' => 'AuthController@resetPassword',
        ],
    ],

    // Authenticated routes (requires login)
    'auth' => [
        'GET' => [
            '/auth/logout' => 'AuthController@logout',
            '/dashboard' => 'DashboardController@index',

            // Course Management
            '/courses' => 'CourseController@index',
            '/courses/create' => 'CourseController@create',
            '/courses/{id}/edit' => 'CourseController@edit',
            '/courses/{id}/delete' => 'CourseController@destroy', // DELETE via _method or POST
            '/courses/{id}/builder' => 'CourseController@builder',
            '/courses/{id}' => 'CourseController@show', // Must come last to avoid matching static routes

            // Resources
            '/courses/{id}/resources' => 'ResourceController@coursePage',
            '/resources/{id}/download' => 'ResourceController@download',
            '/api/courses/{id}/resources' => 'ResourceController@courseResources',

            // Enrollments
            '/enrollments/my-courses' => 'EnrollmentController@myEnrollments',
            '/enrollments/course-roster/{id}' => 'EnrollmentController@courseRoster',
            '/enrollments/bulk-enroll/{id}' => 'EnrollmentController@bulkEnrollForm',
            '/enrollments/csv-template' => 'EnrollmentController@csvTemplate',

            // Enrollment API
            '/api/enrollments/my' => 'EnrollmentController@apiMyEnrollments',
            '/api/enrollments/roster/{id}' => 'EnrollmentController@apiCourseRoster',
            '/api/enrollments/check/{id}' => 'EnrollmentController@apiCheckEnrollment',
            '/api/enrollments/{id}/progress' => 'EnrollmentController@apiGetProgress',

            // Sessions (Sprint 7)
            '/sessions' => 'SessionController@index',
            '/sessions/calendar' => 'SessionController@calendar',
            '/sessions/create/{id}' => 'SessionController@createForm',
            '/sessions/{id}/edit' => 'SessionController@editForm',
            '/sessions/{id}/attendance' => 'SessionController@attendance',
            '/sessions/{id}/roster' => 'SessionController@viewRoster',
            '/sessions/{id}/ical' => 'SessionController@downloadIcal',

            // Lessons
            '/lessons/{id}/edit' => 'LessonController@edit',
            '/sessions/{id}' => 'SessionController@show',

            // Session API
            '/api/sessions/calendar' => 'SessionController@apiCalendarEvents',
            '/api/sessions/{id}' => 'SessionController@apiShow',

            // Progress Tracking
            '/progress/report/{id}' => 'ProgressController@viewReport',
            '/api/progress/{id}' => 'ProgressController@apiGetProgress',
            '/api/progress/next-lesson/{id}' => 'ProgressController@apiGetNextLesson',
            '/api/progress/report/{id}' => 'ProgressController@apiGetCompletionReport',

            // Learning Interface
            '/learn/course/{id}' => 'LearnController@course',
            '/learn/lesson/{id}' => 'LearnController@lesson',
            '/learn/overview/{id}' => 'LearnController@overview',

            // Assessments
            '/courses/{id}/assessments' => 'AssessmentController@index',
            '/courses/{id}/assessments/create' => 'AssessmentController@create',

            // Questions (AJAX)
            '/questions/{id}/edit' => 'QuestionController@edit',
            '/assessments/{id}/edit' => 'AssessmentController@edit',
            '/assessments/{id}/builder' => 'AssessmentController@builder',
            '/assessments/{id}/instructions' => 'AssessmentController@instructions',
            '/assessments/{id}/statistics' => 'AssessmentController@statistics',

            // Submissions (Quiz Taking)
            '/submissions/{id}/take' => 'SubmissionController@take',
            '/submissions/{id}/review' => 'SubmissionController@review',
            '/submissions/{id}/history' => 'SubmissionController@history',

            // Grading
            '/grading' => 'GradingController@index',
            '/assessments/{id}/grading' => 'GradingController@index',
            '/submissions/{id}/grade' => 'GradingController@gradeView',

            // Gradebook
            '/courses/{id}/gradebook' => 'GradebookController@courseGradebook',
            '/assessments/{id}/gradebook' => 'GradebookController@assessmentGradebook',
            '/gradebook/student/{id}' => 'GradebookController@studentGradebook',
            '/gradebook/export/{id}' => 'GradebookController@export',

            // Question Bank
            '/courses/{id}/question-bank' => 'QuestionBankController@index',
            '/question-bank/{id}' => 'QuestionBankController@show',
            '/question-bank/{id}/edit' => 'QuestionBankController@edit',
        ],
        'POST' => [
            '/auth/logout' => 'AuthController@logout',
            
            // Course Management
            '/courses' => 'CourseController@store',
            '/courses/{id}' => 'CourseController@update', // PUT via _method
            '/courses/{id}/publish' => 'CourseController@publish',
            '/courses/{id}/delete' => 'CourseController@destroy', // DELETE via _method or POST

            // Modules (AJAX)
            '/modules' => 'ModuleController@store',
            '/modules/reorder' => 'ModuleController@reorder',
            '/modules/{id}' => 'ModuleController@update', // PUT via _method
            '/modules/{id}/delete' => 'ModuleController@destroy', // DELETE via _method

            // Lessons (AJAX)
            '/lessons' => 'LessonController@store',
            '/lessons/reorder' => 'LessonController@reorder',
            '/lessons/{id}' => 'LessonController@update', // PUT via _method
            '/lessons/{id}/delete' => 'LessonController@destroy', // DELETE via _method

            // Content Blocks (AJAX)
            '/blocks' => 'ContentBlockController@store',
            '/blocks/upload' => 'ContentBlockController@upload', // File Upload
            '/blocks/reorder' => 'ContentBlockController@reorder',
            '/blocks/{id}' => 'ContentBlockController@update', // PUT via _method
            '/blocks/{id}/delete' => 'ContentBlockController@destroy', // DELETE via _method

            // Resources (AJAX)
            '/resources' => 'ResourceController@store',
            '/resources/{id}/delete' => 'ResourceController@destroy',

            // Enrollments
            '/enrollments/enroll' => 'EnrollmentController@enroll',
            '/enrollments/unenroll' => 'EnrollmentController@unenroll',
            '/enrollments/bulk-enroll' => 'EnrollmentController@bulkEnroll',

            // Enrollment API
            '/api/enrollments/enroll' => 'EnrollmentController@apiEnroll',
            '/api/enrollments/{id}/delete' => 'EnrollmentController@apiDeleteEnrollment',

            // Sessions (Sprint 7)
            '/sessions' => 'SessionController@store',
            '/sessions/{id}/update' => 'SessionController@update',
            '/sessions/{id}/cancel' => 'SessionController@cancel',
            '/sessions/{id}/delete' => 'SessionController@delete',
            '/sessions/{id}/attendance/save' => 'SessionController@saveAttendance',
            '/sessions/{id}/attendance/mark-all-present' => 'SessionController@markAllPresent',

            // Progress Tracking (Form-based)
            '/progress/save-notes' => 'ProgressController@saveNotes',

            // Progress Tracking API
            '/api/progress/mark-complete' => 'ProgressController@apiMarkComplete',
            '/api/progress/mark-incomplete' => 'ProgressController@apiMarkIncomplete',
            '/api/progress/track-access' => 'ProgressController@apiTrackAccess',
            '/api/progress/update-time' => 'ProgressController@apiUpdateTime',
            '/api/progress/save-notes' => 'ProgressController@apiSaveNotes',
            '/api/progress/initialize' => 'ProgressController@apiInitializeProgress',
            '/api/progress/bulk-complete' => 'ProgressController@apiBulkMarkComplete',
            '/api/progress/reset' => 'ProgressController@apiResetProgress',

            // Assessment Management
            '/courses/{id}/assessments' => 'AssessmentController@store',
            '/assessments/{id}' => 'AssessmentController@update',
            '/assessments/{id}/delete' => 'AssessmentController@destroy',
            '/assessments/{id}/publish' => 'AssessmentController@publish',
            '/assessments/{id}/archive' => 'AssessmentController@archive',
            '/assessments/{id}/duplicate' => 'AssessmentController@duplicate',

            // Questions (AJAX)
            '/assessments/{id}/questions' => 'QuestionController@store',
            '/questions/{id}' => 'QuestionController@update',
            '/questions/{id}/delete' => 'QuestionController@destroy',
            '/questions/reorder' => 'QuestionController@reorder',
            '/questions/{id}/clone' => 'QuestionController@clone',
            '/questions/{id}/export-to-bank' => 'QuestionController@exportToBank',
            '/assessments/{id}/import-from-bank' => 'QuestionBankController@importToAssessment',

            // Submissions (Quiz Taking)
            '/assessments/{id}/start' => 'SubmissionController@startAttempt',
            '/submissions/{id}/save' => 'SubmissionController@saveProgress',
            '/submissions/{id}/save-answer' => 'SubmissionController@saveAnswer',
            '/submissions/{id}/submit' => 'SubmissionController@submit',
            '/submissions/{id}/upload-file' => 'SubmissionController@uploadFile',

            // Grading
            '/submissions/{id}/grade' => 'GradingController@saveGrades',
            '/answers/{id}/grade' => 'GradingController@gradeAnswer',
            '/assessments/{id}/release-grades' => 'GradingController@releaseGrades',
            '/submissions/{id}/release-grade' => 'GradingController@releaseGrade',

            // Question Bank
            '/courses/{id}/question-bank' => 'QuestionBankController@store',
            '/question-bank/{id}' => 'QuestionBankController@update',
            '/question-bank/{id}/delete' => 'QuestionBankController@destroy',
            '/question-bank/{id}/duplicate' => 'QuestionBankController@duplicate',
        ],
        'PUT' => [
            // Course Management
            '/courses/{id}' => 'CourseController@update',

            // Modules
            '/modules/{id}' => 'ModuleController@update',

            // Lessons
            '/lessons/{id}' => 'LessonController@update',

            // Content Blocks
            '/blocks/{id}' => 'ContentBlockController@update',

            // Resources
            '/resources/{id}' => 'ResourceController@update',

            // Assessments
            '/assessments/{id}' => 'AssessmentController@update',
            '/questions/{id}' => 'QuestionController@update',

            // Question Bank
            '/question-bank/{id}' => 'QuestionBankController@update',
        ],
        'DELETE' => [
            // Course Management
            '/courses/{id}/delete' => 'CourseController@destroy',

            // Modules
            '/modules/{id}/delete' => 'ModuleController@destroy',

            // Lessons
            '/lessons/{id}/delete' => 'LessonController@destroy',

            // Content Blocks
            '/blocks/{id}/delete' => 'ContentBlockController@destroy',

            // Resources
            '/resources/{id}' => 'ResourceController@destroy',

            // Assessments
            '/assessments/{id}' => 'AssessmentController@destroy',
            '/questions/{id}' => 'QuestionController@destroy',

            // Question Bank
            '/question-bank/{id}/delete' => 'QuestionBankController@destroy',
        ],
    ],

    // Admin routes (requires admin role)
    'admin' => [
        'GET' => [
            '/admin/dev-status' => 'AdminController@devStatus',
            '/admin/dev_status' => 'AdminController@devStatus',

            // User Management
            '/admin/users' => 'UserManagementController@index',
            '/admin/users/create' => 'UserManagementController@create',
            '/admin/users/{id}/edit' => 'UserManagementController@edit',
            '/admin/users/{id}' => 'UserManagementController@show',
            '/admin/users/bulk-import' => 'UserManagementController@bulkImportForm',
            '/admin/users/export' => 'UserManagementController@export',

            // Organization Management
            '/admin/organizations' => 'OrganizationManagementController@index',
            '/admin/organizations/create' => 'OrganizationManagementController@create',
            '/admin/organizations/{id}/edit' => 'OrganizationManagementController@edit',
            '/admin/organizations/{id}' => 'OrganizationManagementController@show',

            // System Health Monitoring
            '/admin/system-health' => 'SystemHealthController@index',
            '/admin/system-health/api' => 'SystemHealthController@apiStatus',

            // Reports & Analytics
            '/admin/reports' => 'ReportsController@index',
            '/admin/reports/user-activity' => 'ReportsController@userActivity',
            '/admin/reports/course-performance' => 'ReportsController@coursePerformance',
            '/admin/reports/enrollment-trends' => 'ReportsController@enrollmentTrends',
            '/admin/reports/assessment-analytics' => 'ReportsController@assessmentAnalytics',
            '/admin/reports/organization-report' => 'ReportsController@organizationReport',
            '/admin/reports/export' => 'ReportsController@export',
        ],
        'POST' => [
            // User Management
            '/admin/users' => 'UserManagementController@store',
            '/admin/users/{id}' => 'UserManagementController@update',
            '/admin/users/{id}/delete' => 'UserManagementController@destroy',
            '/admin/users/{id}/activate' => 'UserManagementController@activate',
            '/admin/users/{id}/deactivate' => 'UserManagementController@deactivate',
            '/admin/users/bulk-import' => 'UserManagementController@bulkImport',
            '/admin/users/bulk-action' => 'UserManagementController@bulkAction',

            // Organization Management
            '/admin/organizations' => 'OrganizationManagementController@store',
            '/admin/organizations/{id}' => 'OrganizationManagementController@update',
            '/admin/organizations/{id}/delete' => 'OrganizationManagementController@destroy',
        ],
    ],
];

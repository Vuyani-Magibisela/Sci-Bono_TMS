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
 */

return [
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
            '/courses/{id}/delete' => 'CourseController@destroy', // DELETE via _method or POST

            // Modules (AJAX)
            '/modules' => 'ModuleController@store',
            '/modules/reorder' => 'ModuleController@reorder',
            '/modules/{id}' => 'ModuleController@update', // PUT via _method
            '/modules/{id}/delete' => 'ModuleController@destroy', // DELETE via _method

            // Lessons (AJAX)
            '/lessons' => 'LessonController@store',
            '/lessons/{id}/edit' => 'LessonController@edit', // View Editor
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
            '/assessments/{id}/import-from-bank' => 'QuestionController@importFromBank',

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
    ],

    // Admin routes (requires admin role)
    'admin' => [
        'GET' => [
            '/admin/dev-status' => 'AdminController@devStatus',
            '/admin/dev_status' => 'AdminController@devStatus',
        ],
        'POST' => [
            // Will be populated in future sprints
        ],
    ],
];

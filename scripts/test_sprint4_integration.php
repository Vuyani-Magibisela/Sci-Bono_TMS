<?php

/**
 * Sprint 4 Integration Testing
 *
 * Tests enrollment, progress tracking, and learning interface functionality
 */

require_once __DIR__ . '/../vendor/autoload.php';

// Define ROOT_PATH
define('ROOT_PATH', dirname(__DIR__));

// Load configuration
$dbConfig = require ROOT_PATH . '/src/Config/database.php';

// Connect to database
try {
    $dsn = sprintf(
        "%s:host=%s;port=%d;dbname=%s;charset=%s",
        $dbConfig['connection'],
        $dbConfig['host'],
        $dbConfig['port'],
        $dbConfig['database'],
        $dbConfig['charset']
    );

    $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);
    echo "✓ Database connected\n\n";
} catch (PDOException $e) {
    die("✗ Database connection failed: " . $e->getMessage() . "\n");
}

// Test configuration
$testResults = [
    'passed' => 0,
    'failed' => 0,
    'tests' => []
];

/**
 * Run a test and record result
 */
function runTest(string $name, callable $test): bool
{
    global $testResults;

    echo "Testing: $name...\n";

    try {
        $result = $test();
        if ($result) {
            echo "  ✓ PASSED\n\n";
            $testResults['passed']++;
            $testResults['tests'][$name] = 'PASSED';
            return true;
        } else {
            echo "  ✗ FAILED\n\n";
            $testResults['failed']++;
            $testResults['tests'][$name] = 'FAILED';
            return false;
        }
    } catch (Exception $e) {
        echo "  ✗ ERROR: " . $e->getMessage() . "\n\n";
        $testResults['failed']++;
        $testResults['tests'][$name] = 'ERROR: ' . $e->getMessage();
        return false;
    }
}

echo "============================================\n";
echo "  Sprint 4 Integration Testing\n";
echo "============================================\n\n";

// Test 1: Check required tables exist
runTest('Database Schema - Required tables exist', function() use ($pdo) {
    $requiredTables = ['users', 'courses', 'modules', 'lessons', 'enrollments', 'progress', 'resources', 'content_blocks'];

    $stmt = $pdo->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);

    foreach ($requiredTables as $table) {
        if (!in_array($table, $tables)) {
            echo "  Missing table: $table\n";
            return false;
        }
    }

    echo "  All required tables present\n";
    return true;
});

// Test 2: Check test data exists
runTest('Test Data - Users, courses, and lessons exist', function() use ($pdo) {
    $userCount = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
    $courseCount = $pdo->query("SELECT COUNT(*) FROM courses")->fetchColumn();
    $moduleCount = $pdo->query("SELECT COUNT(*) FROM modules")->fetchColumn();
    $lessonCount = $pdo->query("SELECT COUNT(*) FROM lessons")->fetchColumn();

    echo "  Users: $userCount\n";
    echo "  Courses: $courseCount\n";
    echo "  Modules: $moduleCount\n";
    echo "  Lessons: $lessonCount\n";

    return $userCount > 0 && $courseCount > 0 && $moduleCount > 0 && $lessonCount > 0;
});

// Test 3: Create test enrollment
$testEnrollmentId = null;
$testUserId = null;
$testCourseId = null;

runTest('Enrollment - Create new enrollment', function() use ($pdo, &$testEnrollmentId, &$testUserId, &$testCourseId) {
    // Get a test user (any active user will do for testing)
    $stmt = $pdo->query("SELECT id FROM users WHERE status = 'active' LIMIT 1");
    $testUserId = $stmt->fetchColumn();

    if (!$testUserId) {
        // Create a test learner if none exists
        $pdo->exec("INSERT INTO users (first_name, last_name, email, password, status, created_at)
                    VALUES ('Test', 'Learner', 'test.learner@example.com', '" . password_hash('password', PASSWORD_DEFAULT) . "', 'active', NOW())");
        $testUserId = $pdo->lastInsertId();

        // Assign learner role
        $learnerRoleId = $pdo->query("SELECT id FROM roles WHERE name = 'learner' LIMIT 1")->fetchColumn();
        if ($learnerRoleId) {
            $pdo->exec("INSERT INTO user_roles (user_id, role_id, created_at) VALUES ($testUserId, $learnerRoleId, NOW())");
        }
    }

    // Get a test course
    $stmt = $pdo->query("SELECT id FROM courses WHERE status = 'published' LIMIT 1");
    $testCourseId = $stmt->fetchColumn();

    if (!$testCourseId) {
        echo "  No published courses available for testing\n";
        return false;
    }

    // Check if enrollment already exists
    $stmt = $pdo->prepare("SELECT id FROM enrollments WHERE user_id = ? AND course_id = ?");
    $stmt->execute([$testUserId, $testCourseId]);
    $existingEnrollment = $stmt->fetchColumn();

    if ($existingEnrollment) {
        $testEnrollmentId = $existingEnrollment;
        echo "  Using existing enrollment ID: $testEnrollmentId\n";
        return true;
    }

    // Create enrollment
    $stmt = $pdo->prepare("INSERT INTO enrollments (user_id, course_id, status, progress_percentage, enrolled_at, created_at)
                          VALUES (?, ?, 'active', 0.00, NOW(), NOW())");
    $stmt->execute([$testUserId, $testCourseId]);
    $testEnrollmentId = $pdo->lastInsertId();

    echo "  Created enrollment ID: $testEnrollmentId\n";
    echo "  User ID: $testUserId\n";
    echo "  Course ID: $testCourseId\n";

    return $testEnrollmentId > 0;
});

// Test 4: Initialize progress tracking
runTest('Progress - Initialize progress for enrollment', function() use ($pdo, $testEnrollmentId, $testCourseId) {
    if (!$testEnrollmentId) {
        echo "  No test enrollment available\n";
        return false;
    }

    // Get lessons for the course
    $stmt = $pdo->prepare("
        SELECT l.id
        FROM lessons l
        INNER JOIN modules m ON l.module_id = m.id
        WHERE m.course_id = ?
        ORDER BY m.order_index ASC, l.order_index ASC
    ");
    $stmt->execute([$testCourseId]);
    $lessons = $stmt->fetchAll(PDO::FETCH_COLUMN);

    if (empty($lessons)) {
        echo "  No lessons found for course\n";
        return false;
    }

    echo "  Found " . count($lessons) . " lessons\n";

    // Initialize progress for each lesson
    $initialized = 0;
    foreach ($lessons as $lessonId) {
        // Check if progress already exists
        $stmt = $pdo->prepare("SELECT id FROM progress WHERE enrollment_id = ? AND lesson_id = ?");
        $stmt->execute([$testEnrollmentId, $lessonId]);

        if (!$stmt->fetchColumn()) {
            $stmt = $pdo->prepare("INSERT INTO progress (enrollment_id, lesson_id, completed, time_spent, created_at)
                                  VALUES (?, ?, 0, 0, NOW())");
            $stmt->execute([$testEnrollmentId, $lessonId]);
            $initialized++;
        }
    }

    echo "  Initialized $initialized new progress records\n";
    return true;
});

// Test 5: Mark lessons as complete
runTest('Progress - Mark lesson as complete', function() use ($pdo, $testEnrollmentId, $testCourseId) {
    if (!$testEnrollmentId) {
        echo "  No test enrollment available\n";
        return false;
    }

    // Get first lesson
    $stmt = $pdo->prepare("
        SELECT l.id
        FROM lessons l
        INNER JOIN modules m ON l.module_id = m.id
        WHERE m.course_id = ?
        ORDER BY m.order_index ASC, l.order_index ASC
        LIMIT 1
    ");
    $stmt->execute([$testCourseId]);
    $lessonId = $stmt->fetchColumn();

    if (!$lessonId) {
        echo "  No lessons found\n";
        return false;
    }

    // Mark as complete
    $stmt = $pdo->prepare("
        UPDATE progress
        SET completed = 1, completed_at = NOW(), updated_at = NOW()
        WHERE enrollment_id = ? AND lesson_id = ?
    ");
    $stmt->execute([$testEnrollmentId, $lessonId]);

    echo "  Marked lesson $lessonId as complete\n";

    // Verify
    $stmt = $pdo->prepare("SELECT completed FROM progress WHERE enrollment_id = ? AND lesson_id = ?");
    $stmt->execute([$testEnrollmentId, $lessonId]);
    $completed = $stmt->fetchColumn();

    return $completed == 1;
});

// Test 6: Calculate enrollment progress
runTest('Progress - Calculate completion percentage', function() use ($pdo, $testEnrollmentId) {
    if (!$testEnrollmentId) {
        echo "  No test enrollment available\n";
        return false;
    }

    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) as total_lessons,
            SUM(CASE WHEN completed = 1 THEN 1 ELSE 0 END) as completed_lessons
        FROM progress
        WHERE enrollment_id = ?
    ");
    $stmt->execute([$testEnrollmentId]);
    $stats = $stmt->fetch();

    $percentage = $stats['total_lessons'] > 0
        ? round(($stats['completed_lessons'] / $stats['total_lessons']) * 100, 2)
        : 0;

    echo "  Total lessons: {$stats['total_lessons']}\n";
    echo "  Completed: {$stats['completed_lessons']}\n";
    echo "  Progress: {$percentage}%\n";

    // Update enrollment progress
    $stmt = $pdo->prepare("UPDATE enrollments SET progress_percentage = ?, updated_at = NOW() WHERE id = ?");
    $stmt->execute([$percentage, $testEnrollmentId]);

    return true;
});

// Test 7: Get next lesson
runTest('Progress - Get next incomplete lesson', function() use ($pdo, $testEnrollmentId, $testCourseId) {
    if (!$testEnrollmentId) {
        echo "  No test enrollment available\n";
        return false;
    }

    $stmt = $pdo->prepare("
        SELECT l.id, l.title, m.title as module_title
        FROM lessons l
        INNER JOIN modules m ON l.module_id = m.id
        LEFT JOIN progress p ON p.lesson_id = l.id AND p.enrollment_id = ?
        WHERE m.course_id = ? AND (p.completed IS NULL OR p.completed = 0)
        ORDER BY m.order_index ASC, l.order_index ASC
        LIMIT 1
    ");
    $stmt->execute([$testEnrollmentId, $testCourseId]);
    $nextLesson = $stmt->fetch();

    if ($nextLesson) {
        echo "  Next lesson: {$nextLesson['title']}\n";
        echo "  Module: {$nextLesson['module_title']}\n";
        return true;
    } else {
        echo "  All lessons completed!\n";
        return true;
    }
});

// Test 8: Track time spent
runTest('Progress - Track time spent on lesson', function() use ($pdo, $testEnrollmentId, $testCourseId) {
    if (!$testEnrollmentId) {
        echo "  No test enrollment available\n";
        return false;
    }

    // Get first lesson
    $stmt = $pdo->prepare("
        SELECT l.id
        FROM lessons l
        INNER JOIN modules m ON l.module_id = m.id
        WHERE m.course_id = ?
        ORDER BY m.order_index ASC, l.order_index ASC
        LIMIT 1
    ");
    $stmt->execute([$testCourseId]);
    $lessonId = $stmt->fetchColumn();

    if (!$lessonId) {
        return false;
    }

    // Add 120 seconds
    $stmt = $pdo->prepare("
        UPDATE progress
        SET time_spent = time_spent + 120, updated_at = NOW()
        WHERE enrollment_id = ? AND lesson_id = ?
    ");
    $stmt->execute([$testEnrollmentId, $lessonId]);

    // Verify
    $stmt = $pdo->prepare("SELECT time_spent FROM progress WHERE enrollment_id = ? AND lesson_id = ?");
    $stmt->execute([$testEnrollmentId, $lessonId]);
    $timeSpent = $stmt->fetchColumn();

    echo "  Time spent: {$timeSpent} seconds\n";
    return $timeSpent >= 120;
});

// Test 9: Save lesson notes
runTest('Progress - Save lesson notes', function() use ($pdo, $testEnrollmentId, $testCourseId) {
    if (!$testEnrollmentId) {
        echo "  No test enrollment available\n";
        return false;
    }

    // Get first lesson
    $stmt = $pdo->prepare("
        SELECT l.id
        FROM lessons l
        INNER JOIN modules m ON l.module_id = m.id
        WHERE m.course_id = ?
        ORDER BY m.order_index ASC, l.order_index ASC
        LIMIT 1
    ");
    $stmt->execute([$testCourseId]);
    $lessonId = $stmt->fetchColumn();

    if (!$lessonId) {
        return false;
    }

    $testNotes = "These are my test notes for this lesson.";

    // Save notes
    $stmt = $pdo->prepare("
        UPDATE progress
        SET notes = ?, updated_at = NOW()
        WHERE enrollment_id = ? AND lesson_id = ?
    ");
    $stmt->execute([$testNotes, $testEnrollmentId, $lessonId]);

    // Verify
    $stmt = $pdo->prepare("SELECT notes FROM progress WHERE enrollment_id = ? AND lesson_id = ?");
    $stmt->execute([$testEnrollmentId, $lessonId]);
    $savedNotes = $stmt->fetchColumn();

    echo "  Notes saved successfully\n";
    return $savedNotes === $testNotes;
});

// Test 10: Get completion report
runTest('Progress - Generate completion report', function() use ($pdo, $testEnrollmentId) {
    if (!$testEnrollmentId) {
        echo "  No test enrollment available\n";
        return false;
    }

    $stmt = $pdo->prepare("
        SELECT
            m.id as module_id,
            m.title as module_title,
            m.order_index as module_order,
            COUNT(l.id) as total_lessons,
            SUM(CASE WHEN p.completed = 1 THEN 1 ELSE 0 END) as completed_lessons
        FROM modules m
        INNER JOIN lessons l ON l.module_id = m.id
        INNER JOIN enrollments e ON m.course_id = e.course_id
        LEFT JOIN progress p ON p.lesson_id = l.id AND p.enrollment_id = e.id
        WHERE e.id = ?
        GROUP BY m.id, m.title, m.order_index
        ORDER BY m.order_index ASC
    ");
    $stmt->execute([$testEnrollmentId]);
    $modules = $stmt->fetchAll();

    echo "  Modules in report: " . count($modules) . "\n";

    foreach ($modules as $module) {
        $percentage = $module['total_lessons'] > 0
            ? round(($module['completed_lessons'] / $module['total_lessons']) * 100, 0)
            : 0;
        echo "    - {$module['module_title']}: {$percentage}% ({$module['completed_lessons']}/{$module['total_lessons']})\n";
    }

    return count($modules) > 0;
});

// Test 11: Check LearnController exists
runTest('Controllers - LearnController exists', function() {
    $controllerPath = ROOT_PATH . '/src/Controllers/LearnController.php';

    if (!file_exists($controllerPath)) {
        echo "  LearnController not found\n";
        return false;
    }

    echo "  LearnController exists\n";
    return true;
});

// Test 12: Check learning views exist
runTest('Views - Learning interface views exist', function() {
    $views = [
        'learn/lesson.php',
        'learn/overview.php',
        'learn/complete.php',
        'progress/report.php'
    ];

    foreach ($views as $view) {
        $viewPath = ROOT_PATH . '/src/Views/' . $view;
        if (!file_exists($viewPath)) {
            echo "  Missing view: $view\n";
            return false;
        }
    }

    echo "  All learning views present\n";
    return true;
});

// Test 13: Check CSS and JavaScript assets exist
runTest('Assets - Learning interface assets exist', function() {
    $assets = [
        'public/assets/css/learn.css',
        'public/assets/js/learn.js'
    ];

    foreach ($assets as $asset) {
        $assetPath = ROOT_PATH . '/' . $asset;
        if (!file_exists($assetPath)) {
            echo "  Missing asset: $asset\n";
            return false;
        }
    }

    echo "  All learning assets present\n";
    return true;
});

// Test 14: Check routes are defined
runTest('Routes - Learning interface routes defined', function() {
    $routesPath = ROOT_PATH . '/src/Config/routes.php';
    $routesContent = file_get_contents($routesPath);

    $requiredRoutes = [
        'LearnController@course',
        'LearnController@lesson',
        'LearnController@overview'
    ];

    foreach ($requiredRoutes as $route) {
        if (strpos($routesContent, $route) === false) {
            echo "  Missing route: $route\n";
            return false;
        }
    }

    echo "  All learning routes defined\n";
    return true;
});

// Test 15: Check repositories exist
runTest('Repositories - All required repositories exist', function() {
    $repositories = [
        'EnrollmentRepository.php',
        'ProgressRepository.php',
        'CourseRepository.php',
        'ModuleRepository.php',
        'LessonRepository.php',
        'ContentBlockRepository.php',
        'ResourceRepository.php'
    ];

    foreach ($repositories as $repo) {
        $repoPath = ROOT_PATH . '/src/Repositories/' . $repo;
        if (!file_exists($repoPath)) {
            echo "  Missing repository: $repo\n";
            return false;
        }
    }

    echo "  All repositories present\n";
    return true;
});

// Summary
echo "\n============================================\n";
echo "  Test Summary\n";
echo "============================================\n\n";
echo "Total Tests: " . ($testResults['passed'] + $testResults['failed']) . "\n";
echo "✓ Passed: {$testResults['passed']}\n";
echo "✗ Failed: {$testResults['failed']}\n\n";

if ($testResults['failed'] > 0) {
    echo "Failed Tests:\n";
    foreach ($testResults['tests'] as $name => $status) {
        if ($status !== 'PASSED') {
            echo "  - $name: $status\n";
        }
    }
    echo "\n";
    exit(1);
} else {
    echo "============================================\n";
    echo "  🎉 All tests passed!\n";
    echo "============================================\n";
    exit(0);
}

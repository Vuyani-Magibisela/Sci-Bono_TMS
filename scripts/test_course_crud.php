<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Repositories\CourseRepository;
use App\Models\Course;

// Load configuration
$config = require __DIR__ . '/../src/Config/config.php';

try {
    // Initialize Database
    $db = new Database($config['database']);
    $repo = new CourseRepository($db);

    echo "Testing Course CRUD Operations...\n";

    // 1. Create
    $courseData = [
        'title' => 'Test Course ' . time(),
        'slug' => 'test-course-' . time(),
        'code' => 'TEST' . rand(100, 999),
        'description' => 'This is a test course.',
        'category_id' => 1, // Assuming category 1 exists or will fail if FK check is on and table empty
        'visibility' => 'private',
        'status' => 'draft',
        'created_by' => 1 // Assuming user 1 exists (admin)
    ];

    // Ensure a category exists first
    $db->exec("INSERT IGNORE INTO course_categories (id, name) VALUES (1, 'Development')");

    $courseId = $repo->create($courseData);
    echo "✅ Created course with ID: $courseId\n";

    // 2. Read
    $course = $repo->findById($courseId);
    if ($course && $course['title'] === $courseData['title']) {
        echo "✅ Read course successfully.\n";
    } else {
        echo "❌ Failed to read course.\n";
    }

    // 3. Update
    $updateData = ['title' => 'Updated Test Course'];
    $repo->update($courseId, $updateData);
    $updatedCourse = $repo->findById($courseId);
    if ($updatedCourse['title'] === 'Updated Test Course') {
        echo "✅ Updated course successfully.\n";
    } else {
        echo "❌ Failed to update course.\n";
    }

    // 4. Delete (Soft)
    $repo->delete($courseId);
    $deletedCourse = $repo->findById($courseId);
    if ($deletedCourse === null) {
        echo "✅ Deleted course successfully (Soft delete).\n";
    } else {
        echo "❌ Failed to delete course.\n";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

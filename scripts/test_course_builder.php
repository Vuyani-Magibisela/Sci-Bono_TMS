<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Repositories\ModuleRepository;
use App\Repositories\LessonRepository;

// Load configuration
$config = require __DIR__ . '/../src/Config/config.php';

try {
    // Initialize Database
    $db = new Database($config['database']);
    $moduleRepo = new ModuleRepository($db);
    $lessonRepo = new LessonRepository($db);

    echo "Testing Course Builder (Modules & Lessons)...\n";

    // Assume Course ID 1 exists (created in previous test)
    $courseId = 1;

    // 1. Create Modules
    $moduleId1 = $moduleRepo->create(['course_id' => $courseId, 'title' => 'Module 1: Introduction']);
    $moduleId2 = $moduleRepo->create(['course_id' => $courseId, 'title' => 'Module 2: Basics']);
    echo "✅ Created modules: $moduleId1, $moduleId2\n";

    // 2. Create Lessons
    $lessonId1 = $lessonRepo->create(['module_id' => $moduleId1, 'title' => 'Lesson 1.1', 'slug' => 'lesson-1-1', 'type' => 'text']);
    $lessonId2 = $lessonRepo->create(['module_id' => $moduleId1, 'title' => 'Lesson 1.2', 'slug' => 'lesson-1-2', 'type' => 'video']);
    echo "✅ Created lessons in Module 1: $lessonId1, $lessonId2\n";

    // 3. Reorder Modules
    $moduleRepo->reorder($courseId, [$moduleId2, $moduleId1]); // Swap order
    $modules = $moduleRepo->findByCourseId($courseId);
    if ($modules[0]['id'] == $moduleId2) {
        echo "✅ Reordered modules successfully.\n";
    } else {
        echo "❌ Failed to reorder modules.\n";
    }

    // 4. Reorder Lessons
    $lessonRepo->reorder($moduleId1, [$lessonId2, $lessonId1]); // Swap order
    $lessons = $lessonRepo->findByModuleId($moduleId1);
    if ($lessons[0]['id'] == $lessonId2) {
        echo "✅ Reordered lessons successfully.\n";
    } else {
        echo "❌ Failed to reorder lessons.\n";
    }

    // 5. Clean up (Optional, but good for repeatability if we delete course)
    // $moduleRepo->delete($moduleId1);
    // $moduleRepo->delete($moduleId2);

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

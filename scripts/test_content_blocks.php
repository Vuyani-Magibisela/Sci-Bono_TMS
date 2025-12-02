<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;
use App\Repositories\ContentBlockRepository;

// Load configuration
$config = require __DIR__ . '/../src/Config/config.php';

try {
    // Initialize Database
    $db = new Database($config['database']);
    $repo = new ContentBlockRepository($db);

    echo "Testing Content Block System...\n";

    // Assume Lesson ID 1 exists (created in previous test)
    $lessonId = 1;

    // 1. Create Blocks
    $blockId1 = $repo->create([
        'lesson_id' => $lessonId,
        'type' => 'text',
        'content' => '<p>Hello World</p>'
    ]);
    echo "✅ Created text block: $blockId1\n";

    $blockId2 = $repo->create([
        'lesson_id' => $lessonId,
        'type' => 'video',
        'content' => json_encode(['url' => 'https://youtube.com/embed/xyz'])
    ]);
    echo "✅ Created video block: $blockId2\n";

    // 2. Read Blocks
    $blocks = $repo->findByLessonId($lessonId);
    if (count($blocks) >= 2) {
        echo "✅ Read blocks successfully.\n";
    } else {
        echo "❌ Failed to read blocks.\n";
    }

    // 3. Update Block
    $repo->update($blockId1, ['content' => '<p>Updated Content</p>']);
    $updatedBlock = $repo->findById($blockId1);
    if ($updatedBlock['content'] === '<p>Updated Content</p>') {
        echo "✅ Updated block successfully.\n";
    } else {
        echo "❌ Failed to update block.\n";
    }

    // 4. Reorder Blocks
    $repo->reorder($lessonId, [$blockId2, $blockId1]);
    $blocks = $repo->findByLessonId($lessonId);
    if ($blocks[0]['id'] == $blockId2) {
        echo "✅ Reordered blocks successfully.\n";
    } else {
        echo "❌ Failed to reorder blocks.\n";
    }

    // 5. Delete Block
    $repo->delete($blockId1);
    $deletedBlock = $repo->findById($blockId1);
    if ($deletedBlock === null) {
        echo "✅ Deleted block successfully.\n";
    } else {
        echo "❌ Failed to delete block.\n";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

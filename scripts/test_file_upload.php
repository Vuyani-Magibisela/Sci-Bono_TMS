<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Services\FileService;

// Mock $_FILES
$_FILES = [
    'file' => [
        'name' => 'test_image.jpg',
        'type' => 'image/jpeg',
        'tmp_name' => sys_get_temp_dir() . '/test_image.jpg',
        'error' => 0,
        'size' => 1024
    ]
];

// Create dummy file
file_put_contents($_FILES['file']['tmp_name'], 'dummy content');

try {
    echo "Testing File Upload System...\n";

    $service = new FileService();
    $result = $service->upload($_FILES['file'], 'tests');

    if ($result['success']) {
        echo "✅ File uploaded successfully: " . $result['path'] . "\n";
        
        // Clean up
        if ($service->delete($result['path'])) {
            echo "✅ File deleted successfully.\n";
        } else {
            echo "❌ Failed to delete file.\n";
        }
    } else {
        echo "❌ File upload failed: " . $result['message'] . "\n";
    }

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
} finally {
    @unlink($_FILES['file']['tmp_name']);
}

<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

// Load configuration
$config = require __DIR__ . '/../src/Config/config.php';

try {
    // Initialize Database
    $db = new Database($config['database']);

    echo "Applying database migration...\n";

    // Read migration file
    $sql = file_get_contents(__DIR__ . '/../scripts/002_create_course_tables.sql');

    // Execute migration
    // Split by semicolon to execute multiple statements if needed, 
    // but Database::exec might handle it depending on driver.
    // For safety, let's split.
    
    // Remove comments
    $sql = preg_replace('/--.*$/m', '', $sql);
    
    $statements = array_filter(array_map('trim', explode(';', $sql)));

    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $db->exec($statement);
        }
    }

    echo "✅ Migration applied successfully.\n";

} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
    exit(1);
}

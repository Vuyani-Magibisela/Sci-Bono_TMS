<?php

require_once __DIR__ . '/../vendor/autoload.php';

use App\Core\Database;

// Load configuration
$config = require __DIR__ . '/../src/Config/config.php';

try {
    // Initialize Database
    $db = new Database($config['database']);

    $email = 'admin@sci-bono.co.za';
    $password = 'Admin@123';
    
    // Generate new hash
    $newHash = password_hash($password, PASSWORD_DEFAULT);

    echo "Resetting password for: $email\n";

    // Update password
    $sql = "UPDATE users SET password = ? WHERE email = ?";
    $stmt = $db->query($sql, [$newHash, $email]);

    echo "✅ Password updated successfully.\n";
    echo "New Hash: " . $newHash . "\n";

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

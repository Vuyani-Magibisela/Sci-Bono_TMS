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

    echo "Testing login for: $email\n";

    // 1. Check if user exists
    $stmt = $db->query("SELECT * FROM users WHERE email = ?", [$email]);
    $user = $stmt->fetch();

    if (!$user) {
        echo "❌ User not found in database.\n";
        exit(1);
    }

    echo "✅ User found: " . $user['first_name'] . " " . $user['last_name'] . " (ID: " . $user['id'] . ")\n";
    echo "Stored Hash: " . $user['password'] . "\n";

    // 2. Verify password
    if (password_verify($password, $user['password'])) {
        echo "✅ Password verification SUCCESSFUL.\n";
    } else {
        echo "❌ Password verification FAILED.\n";
        
        // Attempt to generate a new hash to see what it should look like
        $newHash = password_hash($password, PASSWORD_DEFAULT);
        echo "Expected Hash (example): " . $newHash . "\n";
    }

} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

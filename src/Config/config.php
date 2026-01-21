<?php

/**
 * Main Configuration File
 *
 * Loads environment variables from .env file and returns
 * configuration array for the application
 */

use Dotenv\Dotenv;

// Load environment variables
$dotenv = Dotenv::createImmutable(dirname(__DIR__, 2));
$dotenv->load();

// Return configuration array
return [
    'app' => [
        'name' => $_ENV['APP_NAME'] ?? getenv('APP_NAME') ?: 'Sci-Bono TMS',
        'env' => $_ENV['APP_ENV'] ?? getenv('APP_ENV') ?: 'production',
        'debug' => filter_var($_ENV['APP_DEBUG'] ?? getenv('APP_DEBUG') ?: false, FILTER_VALIDATE_BOOLEAN),
        'url' => $_ENV['APP_URL'] ?? getenv('APP_URL') ?: 'http://localhost',
        'timezone' => $_ENV['APP_TIMEZONE'] ?? getenv('APP_TIMEZONE') ?: 'Africa/Johannesburg',
    ],

    'database' => [
        'connection' => $_ENV['DB_CONNECTION'] ?? getenv('DB_CONNECTION') ?: 'mysql',
        'host' => $_ENV['DB_HOST'] ?? getenv('DB_HOST') ?: 'localhost',
        'port' => $_ENV['DB_PORT'] ?? getenv('DB_PORT') ?: 3306,
        'database' => $_ENV['DB_DATABASE'] ?? getenv('DB_DATABASE') ?: 'sci_bono_tms',
        'username' => $_ENV['DB_USERNAME'] ?? getenv('DB_USERNAME') ?: 'vuksDev',
        'password' => $_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD') ?: 'Vu13#k*s3D3V',
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'prefix' => '',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ],
    ],

    'session' => [
        'lifetime' => (int)($_ENV['SESSION_LIFETIME'] ?? getenv('SESSION_LIFETIME') ?: 1800),
        'path' => $_ENV['SESSION_SAVE_PATH'] ?? getenv('SESSION_SAVE_PATH') ?: 'storage/sessions',
        'domain' => $_ENV['SESSION_DOMAIN'] ?? getenv('SESSION_DOMAIN') ?: null,
        'secure' => filter_var($_ENV['SESSION_SECURE'] ?? getenv('SESSION_SECURE') ?: false, FILTER_VALIDATE_BOOLEAN),
        'http_only' => filter_var($_ENV['SESSION_HTTP_ONLY'] ?? getenv('SESSION_HTTP_ONLY') ?: true, FILTER_VALIDATE_BOOLEAN),
        'same_site' => $_ENV['SESSION_SAME_SITE'] ?? getenv('SESSION_SAME_SITE') ?: 'Lax',
    ],

    'security' => [
        'hash_cost' => (int)($_ENV['HASH_COST'] ?? getenv('HASH_COST') ?: 12),
    ],

    'upload' => [
        'max_size' => (int)($_ENV['MAX_UPLOAD_SIZE'] ?? getenv('MAX_UPLOAD_SIZE') ?: 104857600), // 100MB
        'allowed_images' => explode(',', $_ENV['ALLOWED_IMAGE_TYPES'] ?? getenv('ALLOWED_IMAGE_TYPES') ?: 'jpg,jpeg,png,gif,webp'),
        'allowed_documents' => explode(',', $_ENV['ALLOWED_DOCUMENT_TYPES'] ?? getenv('ALLOWED_DOCUMENT_TYPES') ?: 'pdf,doc,docx,xls,xlsx,ppt,pptx'),
        'allowed_videos' => explode(',', $_ENV['ALLOWED_VIDEO_TYPES'] ?? getenv('ALLOWED_VIDEO_TYPES') ?: 'mp4,webm,avi,mov'),
    ],

    'mail' => [
        'driver' => $_ENV['MAIL_DRIVER'] ?? getenv('MAIL_DRIVER') ?: 'smtp',
        'host' => $_ENV['MAIL_HOST'] ?? getenv('MAIL_HOST') ?: 'localhost',
        'port' => (int)($_ENV['MAIL_PORT'] ?? getenv('MAIL_PORT') ?: 587),
        'username' => $_ENV['MAIL_USERNAME'] ?? getenv('MAIL_USERNAME') ?: '',
        'password' => $_ENV['MAIL_PASSWORD'] ?? getenv('MAIL_PASSWORD') ?: '',
        'encryption' => $_ENV['MAIL_ENCRYPTION'] ?? getenv('MAIL_ENCRYPTION') ?: 'tls',
        'from' => [
            'address' => $_ENV['MAIL_FROM_ADDRESS'] ?? getenv('MAIL_FROM_ADDRESS') ?: 'noreply@sci-bono.co.za',
            'name' => $_ENV['MAIL_FROM_NAME'] ?? getenv('MAIL_FROM_NAME') ?: ($_ENV['APP_NAME'] ?? getenv('APP_NAME') ?: 'Sci-Bono TMS'),
        ],
    ],

    'pagination' => [
        'per_page' => (int)($_ENV['PAGINATION_PER_PAGE'] ?? getenv('PAGINATION_PER_PAGE') ?: 20),
    ],

    'logging' => [
        'level' => $_ENV['LOG_LEVEL'] ?? getenv('LOG_LEVEL') ?: 'debug',
        'file' => $_ENV['LOG_FILE'] ?? getenv('LOG_FILE') ?: 'storage/logs/app.log',
    ],
];

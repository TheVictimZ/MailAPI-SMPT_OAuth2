<?php
/**
 * Main Configuration File
 * Mail Service Application
 */

// Load environment variables
$envFile = dirname(__DIR__, 2) . '/.env';
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        if (strpos($line, '#') === 0) continue;
        if (strpos($line, '=') === false) continue;
        
        list($key, $value) = explode('=', $line, 2);
        $key = trim($key);
        $value = trim($value, '"\'');
        
        if (!empty($key)) {
            $_ENV[$key] = $value;
            putenv("$key=$value");
        }
    }
}

// Helper function to get env variables
function env($key, $default = null) {
    return $_ENV[$key] ?? getenv($key) ?: $default;
}

// Application Configuration
define('APP_NAME', env('APP_NAME', 'Mail Service'));
define('APP_URL', env('APP_URL', 'http://localhost/mail/public'));
define('APP_DEBUG', env('APP_DEBUG', false) === 'true');
define('APP_TIMEZONE', env('APP_TIMEZONE', 'Asia/Jakarta'));
define('APP_KEY', env('APP_KEY', 'change-this-to-a-random-32-char'));

// Set timezone
date_default_timezone_set(APP_TIMEZONE);

// Database Configuration
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_PORT', env('DB_PORT', 3306));
define('DB_DATABASE', env('DB_DATABASE', 'mail_service'));
define('DB_USERNAME', env('DB_USERNAME', 'root'));
define('DB_PASSWORD', env('DB_PASSWORD', ''));

// Session Configuration
define('SESSION_LIFETIME', (int)env('SESSION_LIFETIME', 120));
define('SESSION_NAME', 'mail_service_session');

// Google OAuth2
define('GOOGLE_CLIENT_ID', env('GOOGLE_CLIENT_ID', ''));
define('GOOGLE_CLIENT_SECRET', env('GOOGLE_CLIENT_SECRET', ''));
define('GOOGLE_REDIRECT_URI', env('GOOGLE_REDIRECT_URI', APP_URL . '/auth/google/callback'));

// Microsoft OAuth2
define('MICROSOFT_CLIENT_ID', env('MICROSOFT_CLIENT_ID', ''));
define('MICROSOFT_CLIENT_SECRET', env('MICROSOFT_CLIENT_SECRET', ''));
define('MICROSOFT_TENANT_ID', env('MICROSOFT_TENANT_ID', 'common'));
define('MICROSOFT_REDIRECT_URI', env('MICROSOFT_REDIRECT_URI', APP_URL . '/auth/microsoft/callback'));

// Mail Settings
define('MAIL_HOST', env('MAIL_HOST', 'smtp.gmail.com'));
define('MAIL_PORT', (int)env('MAIL_PORT', 587));
define('MAIL_ENCRYPTION', env('MAIL_ENCRYPTION', 'tls'));

// Path Constants
define('BASE_PATH', dirname(__DIR__, 2));
define('APP_PATH', BASE_PATH . '/app');
define('PUBLIC_PATH', BASE_PATH . '/public');
define('STORAGE_PATH', BASE_PATH . '/storage');
define('VIEWS_PATH', BASE_PATH . '/resources/views');

// Load Composer autoload
$composerAutoload = BASE_PATH . '/vendor/autoload.php';
if (file_exists($composerAutoload)) {
    require_once $composerAutoload;
}

// Error handling
if (APP_DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_name(SESSION_NAME);
    session_start();
}

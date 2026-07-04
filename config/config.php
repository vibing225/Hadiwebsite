<?php
/**
 * Centralized Configuration System
 * 
 * This file automatically detects the environment (local vs production)
 * and loads the appropriate configuration settings.
 * 
 * ENVIRONMENT DETECTION:
 * - Local: Detected by hostname 'localhost' or server name containing 'localhost'
 * - Production: Any other hostname
 * 
 * SECURITY NOTES:
 * - Never commit .env file to version control
 * - .env.example is safe to commit (contains placeholder values)
 * - Production credentials should only be in .env file on the server
 */

// Prevent direct access
if (!defined('APP_CONFIG_LOADED')) {
    define('APP_CONFIG_LOADED', true);
}

/**
 * Detect current environment
 * Returns: 'local' or 'production'
 */
function detectEnvironment() {
    $hostname = gethostname();
    $serverName = $_SERVER['SERVER_NAME'] ?? '';
    
    // Check if running locally
    if ($hostname === 'localhost' || 
        strpos($serverName, 'localhost') !== false ||
        strpos($serverName, '127.0.0.1') !== false ||
        $_SERVER['HTTP_HOST'] === 'localhost') {
        return 'local';
    }
    
    return 'production';
}

/**
 * Load environment variables from .env file
 * .env file should be in the project root
 */
function loadEnvFile() {
    $envFile = __DIR__ . '/../.env';
    
    if (!file_exists($envFile)) {
        return;
    }
    
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    
    foreach ($lines as $line) {
        // Skip comments
        if (strpos(trim($line), '#') === 0) {
            continue;
        }
        
        // Parse KEY=VALUE format
        if (strpos($line, '=') !== false) {
            list($key, $value) = explode('=', $line, 2);
            $key = trim($key);
            $value = trim($value);
            
            // Remove quotes if present
            $value = trim($value, '"\'');
            
            // Set as environment variable
            if (!array_key_exists($key, $_SERVER) && !array_key_exists($key, $_ENV)) {
                putenv("$key=$value");
                $_ENV[$key] = $value;
                $_SERVER[$key] = $value;
            }
        }
    }
}

// Load .env file if it exists
loadEnvFile();

/**
 * Get environment variable with fallback
 */
function env($key, $default = null) {
    $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    return $value !== false ? $value : $default;
}

// Detect environment
$environment = detectEnvironment();

/**
 * Database Configuration
 */
define('DB_HOST', env('DB_HOST', 'localhost'));
define('DB_NAME', env('DB_NAME', 'hadiatou_kaba'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));

/**
 * Application URLs
 * 
 * BASE_URL: The base URL of the application (e.g., http://localhost/Miss or https://yourdomain.com)
 * ADMIN_PATH: The path to the admin panel (e.g., /admin or /Miss/admin)
 * API_PATH: The path to the API folder (e.g., /api or /Miss/api)
 */
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'];
$scriptPath = dirname($_SERVER['SCRIPT_NAME']);

// Auto-detect base URL from current request
$baseUrl = $protocol . '://' . $host;

// Add subdirectory if not at root
if (dirname($scriptPath) !== '/' && dirname($scriptPath) !== '\\') {
    $baseUrl .= dirname($scriptPath);
}

// Allow override via .env
define('BASE_URL', env('BASE_URL', $baseUrl));

// Determine admin and API paths based on environment
if ($environment === 'local') {
    // Local development with /Miss subdirectory
    define('ADMIN_PATH', env('ADMIN_PATH', '/Miss/admin'));
    define('API_PATH', env('API_PATH', '/Miss/api'));
    define('UPLOADS_PATH', env('UPLOADS_PATH', 'uploads/'));
} else {
    // Production - typically at root
    define('ADMIN_PATH', env('ADMIN_PATH', '/admin'));
    define('API_PATH', env('API_PATH', '/api'));
    define('UPLOADS_PATH', env('UPLOADS_PATH', 'uploads/'));
}

/**
 * Application Settings
 */
define('APP_ENV', $environment);
define('APP_DEBUG', $environment === 'local');

/**
 * File Upload Settings
 */
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp']);

/**
 * Security Settings
 */
define('SESSION_TIMEOUT', 7200); // 2 hours in seconds

/**
 * Get configuration value
 */
function config($key, $default = null) {
    $config = [
        'db_host' => DB_HOST,
        'db_name' => DB_NAME,
        'db_user' => DB_USER,
        'db_pass' => DB_PASS,
        'base_url' => BASE_URL,
        'admin_path' => ADMIN_PATH,
        'api_path' => API_PATH,
        'uploads_path' => UPLOADS_PATH,
        'app_env' => APP_ENV,
        'app_debug' => APP_DEBUG,
    ];
    
    return $config[$key] ?? $default;
}
?>

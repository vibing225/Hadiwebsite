<?php
/**
 * Dynamic JavaScript Configuration Generator
 * 
 * This PHP file generates JavaScript configuration dynamically based on the current environment.
 * Include it in your HTML like this:
 * <script src="js/config.php"></script>
 */

// Load centralized configuration
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/javascript; charset=utf-8');

// Output JavaScript configuration
echo "const APP_CONFIG = {\n";
echo "  baseUrl: '" . BASE_URL . "',\n";
echo "  apiPath: '" . API_PATH . "',\n";
echo "  adminPath: '" . ADMIN_PATH . "',\n";
echo "  uploadsPath: '" . UPLOADS_PATH . "',\n";
echo "  env: '" . APP_ENV . "',\n";
echo "  debug: " . (APP_DEBUG ? 'true' : 'false') . "\n";
echo "};\n";

echo "function getApiUrl(endpoint) {\n";
echo "  return APP_CONFIG.baseUrl + APP_CONFIG.apiPath + '/' + endpoint;\n";
echo "}\n";

echo "function getUploadUrl(path) {\n";
echo "  return APP_CONFIG.baseUrl + '/' + APP_CONFIG.uploadsPath + path;\n";
echo "}\n";

echo "console.log('APP_CONFIG loaded:', APP_CONFIG);\n";
?>

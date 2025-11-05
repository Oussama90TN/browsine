<?php
/**
 * Seven Heaven Spa - Configuration File
 * 
 * INSTRUCTIONS:
 * 1. Rename this file from config-sample.php to config.php
 * 2. Update the values below with your actual database credentials
 * 3. Make sure config.php is in the same folder as api.php
 */

// Database Configuration
define('DB_HOST', 'localhost');           // Usually 'localhost'
define('DB_NAME', 'sevenheaven_spa');     // Your database name
define('DB_USER', 'your_username_here');  // Your database username
define('DB_PASS', 'your_password_here');  // Your database password

// Application Settings
define('APP_URL', 'https://yourdomain.com/spa');  // Your app URL (no trailing slash)
define('API_URL', APP_URL . '/api.php');          // API endpoint

// Security Settings (change these!)
define('JWT_SECRET', 'change_this_to_random_string_xyz123');  // Random secret key

// Timezone
date_default_timezone_set('Asia/Qatar');

// Error Reporting (set to 0 in production)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
} else {
    error_reporting(0);
    ini_set('display_errors', 0);
}
?>

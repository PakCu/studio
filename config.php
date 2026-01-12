<?php
/**
 * Database Configuration File
 * Copy this to config.php and update your credentials
 * Then include this file in all PHP files instead of repeating connection code
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'studio_booking');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_CHARSET', 'utf8mb4');

// Billplz Configuration
define('BILLPLZ_API_KEY', 'YOUR_BILLPLZ_API_KEY');
define('BILLPLZ_COLLECTION_ID', 'YOUR_COLLECTION_ID');
define('BILLPLZ_X_SIGNATURE', 'YOUR_X_SIGNATURE_KEY');
define('BILLPLZ_SANDBOX', true); // Set to false for production

// Billplz URLs
define('BILLPLZ_URL', BILLPLZ_SANDBOX ? 
    'https://www.billplz-sandbox.com/api/v3/bills' : 
    'https://www.billplz.com/api/v3/bills'
);

// Site Configuration
define('SITE_URL', 'http://localhost/studio-booking');
define('ADMIN_URL', SITE_URL . '/admin');

// Callback URL for Billplz
define('CALLBACK_URL', SITE_URL . '/callback.php');

// Email Configuration (optional - untuk future enhancement)
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', 'your-email@gmail.com');
define('SMTP_PASS', 'your-email-password');
define('SMTP_FROM', 'noreply@studiobooking.com');
define('SMTP_FROM_NAME', 'Studio Booking System');

// Time Zone
date_default_timezone_set('Asia/Kuala_Lumpur');

// Error Reporting (Set to 0 for production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Session Configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

/**
 * Get Database Connection
 * @return PDO
 */
function getDBConnection() {
    static $pdo = null;
    
    if ($pdo === null) {
        try {
            $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=" . DB_CHARSET;
            $options = [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ];
            
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
        } catch (PDOException $e) {
            // Log error instead of displaying in production
            error_log("Database Connection Error: " . $e->getMessage());
            die("Database connection failed. Please contact administrator.");
        }
    }
    
    return $pdo;
}

/**
 * Sanitize Input
 * @param string $data
 * @return string
 */
function sanitize($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data, ENT_QUOTES, 'UTF-8');
    return $data;
}

/**
 * Redirect Function
 * @param string $url
 */
function redirect($url) {
    header("Location: " . $url);
    exit;
}

/**
 * Check if Admin is Logged In
 * @return bool
 */
function isAdminLoggedIn() {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

/**
 * Require Admin Login
 */
function requireAdminLogin() {
    if (!isAdminLoggedIn()) {
        redirect(ADMIN_URL . '/login.php');
    }
}

/**
 * Format Currency
 * @param float $amount
 * @return string
 */
function formatCurrency($amount) {
    return 'RM ' . number_format($amount, 2);
}

/**
 * Format Date
 * @param string $date
 * @param string $format
 * @return string
 */
function formatDate($date, $format = 'd/m/Y') {
    return date($format, strtotime($date));
}

/**
 * Format DateTime
 * @param string $datetime
 * @param string $format
 * @return string
 */
function formatDateTime($datetime, $format = 'd/m/Y h:i A') {
    return date($format, strtotime($datetime));
}

/**
 * Generate Booking ID
 * @return string
 */
function generateBookingID() {
    return 'BK' . time() . rand(1000, 9999);
}

/**
 * Send Email (placeholder for future implementation)
 * @param string $to
 * @param string $subject
 * @param string $message
 * @return bool
 */
function sendEmail($to, $subject, $message) {
    // Implement email sending using PHPMailer or similar
    // For now, just return true
    return true;
}

/**
 * Log Activity
 * @param string $message
 * @param string $type
 */
function logActivity($message, $type = 'info') {
    $logFile = __DIR__ . '/logs/activity.log';
    $logDir = dirname($logFile);
    
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $logMessage = "[$timestamp] [$type] $message" . PHP_EOL;
    
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

/**
 * Get Status Badge Color
 * @param string $status
 * @return string
 */
function getStatusBadgeColor($status) {
    $colors = [
        'pending' => 'warning',
        'confirmed' => 'success',
        'cancelled' => 'danger',
        'completed' => 'info',
        'paid' => 'success',
        'failed' => 'danger',
        'active' => 'success',
        'inactive' => 'secondary'
    ];
    
    return $colors[$status] ?? 'secondary';
}

// Example usage in your files:
/*

// At the top of each PHP file, replace the database connection code with:

require_once 'config.php';
$pdo = getDBConnection();

// Then use normally:
$stmt = $pdo->prepare("SELECT * FROM studios");
$stmt->execute();

*/
<?php
/**
 * Premium AI Talking Head Generator - Database Configuration
 * Enhanced configuration with security and performance optimizations
 */

// Environment configuration
$environment = $_ENV['APP_ENV'] ?? 'development';
$isProduction = $environment === 'production';


// Database configuration with environment-specific settings
$config = [
    'development' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'dbname' => $_ENV['DB_NAME'] ?? 'dostond1_premium_ai',
        'username' => $_ENV['DB_USER'] ?? 'dostond1_davlatov',
        'password' => $_ENV['DB_PASS'] ?? 'Doston_Davlatov_2006',
        'charset' => 'utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci"
        ]
    ],
    'production' => [
        'host' => $_ENV['DB_HOST'] ?? 'localhost',
        'dbname' => $_ENV['DB_NAME'] ?? 'dostond1_premium_ai',
        'username' => $_ENV['DB_USER'] ?? 'dostond1_davlatov',
        'password' => $_ENV['DB_PASS'] ?? 'Doston_Davlatov_2006',
        'charset' => 'utf8mb4',
        'options' => [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
            PDO::ATTR_PERSISTENT => true,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci",
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false
        ]
    ]
];

$dbConfig = $config[$environment];

// Initialize database connection with retry logic
$maxRetries = 3;
$retryCount = 0;
$pdo = null;

while ($retryCount < $maxRetries && !$pdo) {
    try {
        $dsn = "mysql:host={$dbConfig['host']};dbname={$dbConfig['dbname']};charset={$dbConfig['charset']}";
        $pdo = new PDO($dsn, $dbConfig['username'], $dbConfig['password'], $dbConfig['options']);
        
        // Test connection
        $pdo->query('SELECT 1');
        
    } catch(PDOException $e) {
        $retryCount++;
        error_log("Database connection attempt {$retryCount} failed: " . $e->getMessage());
        
        if ($retryCount >= $maxRetries) {
            if ($isProduction) {
                die(json_encode(['error' => 'Database service temporarily unavailable']));
            } else {
                die("Database connection failed: " . $e->getMessage());
            }
        }
        
        // Wait before retry
        sleep(1);
    }
}

// Application constants
define('APP_NAME', 'Premium AI Talking Head Generator');
define('APP_VERSION', '2.0.0');
define('APP_ENV', $environment);

// File handling constants
define('MAX_IMAGE_SIZE', 25 * 1024 * 1024); // 25MB
define('MAX_VIDEO_SIZE', 100 * 1024 * 1024); // 100MB
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('OUTPUT_DIR', __DIR__ . '/../outputs/');
define('TEMP_DIR', __DIR__ . '/../temp/');

// Allowed file types
define('ALLOWED_IMAGE_TYPES', [
    'image/jpeg', 
    'image/jpg', 
    'image/png', 
    'image/webp'
]);

define('ALLOWED_VIDEO_TYPES', [
    'video/mp4', 
    'video/mov', 
    'video/avi', 
    'video/quicktime',
    'video/x-msvideo'
]);

// AI API Configuration
define('AI_API_URL', $_ENV['AI_API_URL'] ?? 'http://localhost:5000/api');
define('AI_API_TIMEOUT', 300); // 5 minutes
define('AI_API_KEY', $_ENV['AI_API_KEY'] ?? '');

// Security settings
define('UPLOAD_TOKEN_EXPIRY', 3600); // 1 hour
define('MAX_UPLOADS_PER_HOUR', 10);
define('MAX_UPLOADS_PER_DAY', 50);

// Quality settings
define('SUPPORTED_QUALITIES', ['720p', '1080p', '4k']);
define('SUPPORTED_FPS', ['24', '30', '60']);
define('SUPPORTED_EMOTIONS', [
    'neutral', 'happy', 'sad', 'angry', 
    'surprised', 'confident'
]);

// Create required directories
$directories = [UPLOAD_DIR, OUTPUT_DIR, TEMP_DIR];
foreach ($directories as $dir) {
    if (!file_exists($dir)) {
        if (!mkdir($dir, 0755, true)) {
            error_log("Failed to create directory: {$dir}");
        }
    }
    
    // Ensure directory is writable
    if (!is_writable($dir)) {
        error_log("Directory not writable: {$dir}");
    }
}

// Security headers function
function setSecurityHeaders() {
    // CORS headers
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
    header('Access-Control-Max-Age: 86400');
    
    // Security headers
    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('X-XSS-Protection: 1; mode=block');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    
    // Content type
    header('Content-Type: application/json; charset=utf-8');
}

// Logging function
function logActivity($level, $message, $context = []) {
    $timestamp = date('Y-m-d H:i:s');
    $contextStr = !empty($context) ? json_encode($context) : '';
    $logMessage = "[{$timestamp}] {$level}: {$message} {$contextStr}" . PHP_EOL;
    
    $logFile = __DIR__ . '/../logs/app.log';
    $logDir = dirname($logFile);
    
    if (!file_exists($logDir)) {
        mkdir($logDir, 0755, true);
    }
    
    error_log($logMessage, 3, $logFile);
}

// Rate limiting function
function checkRateLimit($identifier, $maxRequests = 60, $timeWindow = 3600) {
    global $pdo;
    
    try {
        // Clean old entries
        $stmt = $pdo->prepare("DELETE FROM rate_limits WHERE created_at < DATE_SUB(NOW(), INTERVAL ? SECOND)");
        $stmt->execute([$timeWindow]);
        
        // Count current requests
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM rate_limits WHERE identifier = ? AND created_at > DATE_SUB(NOW(), INTERVAL ? SECOND)");
        $stmt->execute([$identifier, $timeWindow]);
        $count = $stmt->fetchColumn();
        
        if ($count >= $maxRequests) {
            return false;
        }
        
        // Record this request
        $stmt = $pdo->prepare("INSERT INTO rate_limits (identifier, created_at) VALUES (?, NOW())");
        $stmt->execute([$identifier]);
        
        return true;
        
    } catch (PDOException $e) {
        logActivity('ERROR', 'Rate limit check failed', ['error' => $e->getMessage()]);
        return true; // Allow request if rate limiting fails
    }
}

// Input validation and sanitization
function validateAndSanitizeInput($input, $type = 'string', $maxLength = null) {
    switch ($type) {
        case 'email':
            return filter_var($input, FILTER_VALIDATE_EMAIL);
            
        case 'int':
            return filter_var($input, FILTER_VALIDATE_INT);
            
        case 'float':
            return filter_var($input, FILTER_VALIDATE_FLOAT);
            
        case 'url':
            return filter_var($input, FILTER_VALIDATE_URL);
            
        case 'string':
        default:
            $sanitized = htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
            if ($maxLength && strlen($sanitized) > $maxLength) {
                return substr($sanitized, 0, $maxLength);
            }
            return $sanitized;
    }
}

// File upload security check
function isSecureUpload($file) {
    // Check for null bytes
    if (strpos($file['name'], "\0") !== false) {
        return false;
    }
    
    // Check file extension
    $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp', 'mp4', 'mov', 'avi'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    
    if (!in_array($extension, $allowedExtensions)) {
        return false;
    }
    
    // Check MIME type
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    
    $allowedMimes = array_merge(ALLOWED_IMAGE_TYPES, ALLOWED_VIDEO_TYPES);
    if (!in_array($mimeType, $allowedMimes)) {
        return false;
    }
    
    return true;
}

// Generate secure filename
function generateSecureFilename($originalName, $prefix = '') {
    $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
    $timestamp = time();
    $random = bin2hex(random_bytes(8));
    
    return $prefix . $timestamp . '_' . $random . '.' . $extension;
}

// Database health check
function checkDatabaseHealth() {
    global $pdo;
    
    try {
        $stmt = $pdo->query('SELECT 1');
        return $stmt !== false;
    } catch (PDOException $e) {
        logActivity('ERROR', 'Database health check failed', ['error' => $e->getMessage()]);
        return false;
    }
}

// Initialize error reporting based on environment
if ($isProduction) {
    error_reporting(0);
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '/../logs/php_errors.log');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
}

// Set timezone
date_default_timezone_set($_ENV['APP_TIMEZONE'] ?? 'UTC');

// Log application start
logActivity('INFO', 'Application initialized', [
    'environment' => $environment,
    'version' => APP_VERSION,
    'php_version' => PHP_VERSION
]);

?>
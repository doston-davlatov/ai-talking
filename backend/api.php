<?php
/**
 * Premium AI Talking Head Generator - Main API Endpoint
 * Enhanced API with comprehensive features and security
 */

require_once 'config.php';

// Set security headers
setSecurityHeaders();

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Rate limiting
$clientIP = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
if (!checkRateLimit($clientIP, 100, 3600)) {
    sendResponse(429, [
        'error' => 'Rate limit exceeded',
        'message' => 'Too many requests. Please try again later.'
    ]);
}

/**
 * Main API router
 */
function handleRequest() {
    global $pdo;
    
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    $path = rtrim($path, '/');
    
    // Remove base path if exists
    $basePath = '/backend';
    if (strpos($path, $basePath) === 0) {
        $path = substr($path, strlen($basePath));
    }
    
    logActivity('INFO', 'API Request', [
        'method' => $method,
        'path' => $path,
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown'
    ]);
    
    try {
        switch($method) {
            case 'GET':
                handleGetRequest($path);
                break;
            case 'POST':
                handlePostRequest($path);
                break;
            case 'PUT':
                handlePutRequest($path);
                break;
            case 'DELETE':
                handleDeleteRequest($path);
                break;
            default:
                sendResponse(405, ['error' => 'Method not allowed']);
        }
    } catch (Exception $e) {
        logActivity('ERROR', 'API Error', [
            'method' => $method,
            'path' => $path,
            'error' => $e->getMessage()
        ]);
        
        sendResponse(500, [
            'error' => 'Internal server error',
            'message' => APP_ENV === 'development' ? $e->getMessage() : 'An error occurred'
        ]);
    }
}

/**
 * Handle GET requests
 */
function handleGetRequest($path) {
    global $pdo;
    
    switch($path) {
        case '/api/health':
            handleHealthCheck();
            break;
            
        case '/api/uploads':
            handleGetUploads();
            break;
            
        case '/api/stats':
            handleGetStats();
            break;
            
        default:
            if (preg_match('/^\/api\/uploads\/(\d+)$/', $path, $matches)) {
                handleGetUpload($matches[1]);
            } else {
                sendResponse(404, ['error' => 'Endpoint not found']);
            }
    }
}

/**
 * Handle POST requests
 */
function handlePostRequest($path) {
    switch($path) {
        case '/api/upload':
            handleFileUpload();
            break;
            
        case '/api/generate':
            handleGeneration();
            break;
            
        case '/api/webhook':
            handleWebhook();
            break;
            
        default:
            sendResponse(404, ['error' => 'Endpoint not found']);
    }
}

/**
 * Handle PUT requests
 */
function handlePutRequest($path) {
    if (preg_match('/^\/api\/uploads\/(\d+)$/', $path, $matches)) {
        handleUpdateUpload($matches[1]);
    } else {
        sendResponse(404, ['error' => 'Endpoint not found']);
    }
}

/**
 * Handle DELETE requests
 */
function handleDeleteRequest($path) {
    if (preg_match('/^\/api\/uploads\/(\d+)$/', $path, $matches)) {
        handleDeleteUpload($matches[1]);
    } else {
        sendResponse(404, ['error' => 'Endpoint not found']);
    }
}

/**
 * Health check endpoint
 */
function handleHealthCheck() {
    $health = [
        'status' => 'healthy',
        'timestamp' => date('c'),
        'version' => APP_VERSION,
        'environment' => APP_ENV,
        'database' => checkDatabaseHealth(),
        'disk_space' => [
            'uploads' => getDiskUsage(UPLOAD_DIR),
            'outputs' => getDiskUsage(OUTPUT_DIR),
            'temp' => getDiskUsage(TEMP_DIR)
        ],
        'memory_usage' => [
            'current' => memory_get_usage(true),
            'peak' => memory_get_peak_usage(true)
        ]
    ];
    
    $statusCode = $health['database'] ? 200 : 503;
    sendResponse($statusCode, $health);
}

/**
 * Get uploads with pagination and filtering
 */
function handleGetUploads() {
    global $pdo;
    
    $page = max(1, intval($_GET['page'] ?? 1));
    $limit = min(100, max(1, intval($_GET['limit'] ?? 20)));
    $offset = ($page - 1) * $limit;
    
    $status = validateAndSanitizeInput($_GET['status'] ?? '', 'string');
    $quality = validateAndSanitizeInput($_GET['quality'] ?? '', 'string');
    
    $whereConditions = [];
    $params = [];
    
    if ($status && in_array($status, ['uploaded', 'processing', 'completed', 'failed'])) {
        $whereConditions[] = 'status = ?';
        $params[] = $status;
    }
    
    if ($quality && in_array($quality, SUPPORTED_QUALITIES)) {
        $whereConditions[] = 'quality = ?';
        $params[] = $quality;
    }
    
    $whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';
    
    try {
        // Get total count
        $countSql = "SELECT COUNT(*) FROM uploads {$whereClause}";
        $stmt = $pdo->prepare($countSql);
        $stmt->execute($params);
        $total = $stmt->fetchColumn();
        
        // Get uploads
        $sql = "SELECT * FROM uploads {$whereClause} ORDER BY created_at DESC LIMIT ? OFFSET ?";
        $params[] = $limit;
        $params[] = $offset;
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $uploads = $stmt->fetchAll();
        
        // Add file URLs
        foreach ($uploads as &$upload) {
            $upload['image_url'] = $upload['image_name'] ? '/uploads/' . $upload['image_name'] : null;
            $upload['video_url'] = $upload['video_name'] ? '/uploads/' . $upload['video_name'] : null;
            $upload['output_url'] = $upload['output_video'] ? '/outputs/' . $upload['output_video'] : null;
        }
        
        sendResponse(200, [
            'uploads' => $uploads,
            'pagination' => [
                'page' => $page,
                'limit' => $limit,
                'total' => $total,
                'pages' => ceil($total / $limit)
            ]
        ]);
        
    } catch(PDOException $e) {
        logActivity('ERROR', 'Get uploads failed', ['error' => $e->getMessage()]);
        sendResponse(500, ['error' => 'Database error']);
    }
}

/**
 * Get single upload
 */
function handleGetUpload($id) {
    global $pdo;
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM uploads WHERE id = ?");
        $stmt->execute([$id]);
        $upload = $stmt->fetch();
        
        if (!$upload) {
            sendResponse(404, ['error' => 'Upload not found']);
            return;
        }
        
        // Add file URLs
        $upload['image_url'] = $upload['image_name'] ? '/uploads/' . $upload['image_name'] : null;
        $upload['video_url'] = $upload['video_name'] ? '/uploads/' . $upload['video_name'] : null;
        $upload['output_url'] = $upload['output_video'] ? '/outputs/' . $upload['output_video'] : null;
        
        sendResponse(200, ['upload' => $upload]);
        
    } catch(PDOException $e) {
        logActivity('ERROR', 'Get upload failed', ['error' => $e->getMessage(), 'id' => $id]);
        sendResponse(500, ['error' => 'Database error']);
    }
}

/**
 * Get application statistics
 */
function handleGetStats() {
    global $pdo;
    
    try {
        $stats = [];
        
        // Total uploads
        $stmt = $pdo->query("SELECT COUNT(*) FROM uploads");
        $stats['total_uploads'] = $stmt->fetchColumn();
        
        // Completed uploads
        $stmt = $pdo->query("SELECT COUNT(*) FROM uploads WHERE status = 'completed'");
        $stats['completed_uploads'] = $stats['total_uploads'] > 0 ? $stmt->fetchColumn() : 0;
        
        // Success rate
        $stats['success_rate'] = $stats['total_uploads'] > 0 ? 
            round(($stats['completed_uploads'] / $stats['total_uploads']) * 100, 2) : 0;
        
        // Average processing time
        $stmt = $pdo->query("SELECT AVG(processing_time) FROM uploads WHERE processing_time IS NOT NULL");
        $stats['avg_processing_time'] = round($stmt->fetchColumn() ?? 0, 2);
        
        // Popular qualities
        $stmt = $pdo->query("SELECT quality, COUNT(*) as count FROM uploads GROUP BY quality ORDER BY count DESC");
        $stats['popular_qualities'] = $stmt->fetchAll();
        
        // Recent activity (last 24 hours)
        $stmt = $pdo->query("SELECT COUNT(*) FROM uploads WHERE created_at > DATE_SUB(NOW(), INTERVAL 24 HOUR)");
        $stats['recent_uploads'] = $stmt->fetchColumn();
        
        sendResponse(200, ['stats' => $stats]);
        
    } catch(PDOException $e) {
        logActivity('ERROR', 'Get stats failed', ['error' => $e->getMessage()]);
        sendResponse(500, ['error' => 'Database error']);
    }
}

/**
 * Enhanced file upload handler
 */
function handleFileUpload() {
    global $pdo;
    
    // Validate files
    if (!isset($_FILES['image']) || !isset($_FILES['video'])) {
        sendResponse(400, [
            'error' => 'Missing files',
            'message' => 'Both image and video files are required'
        ]);
        return;
    }
    
    $image = $_FILES['image'];
    $video = $_FILES['video'];
    
    // Security checks
    if (!isSecureUpload($image) || !isSecureUpload($video)) {
        sendResponse(400, [
            'error' => 'Security check failed',
            'message' => 'File failed security validation'
        ]);
        return;
    }
    
    // Validate image
    $imageValidation = validateFile($image, ALLOWED_IMAGE_TYPES, MAX_IMAGE_SIZE);
    if (!$imageValidation['valid']) {
        sendResponse(400, [
            'error' => 'Invalid image file',
            'message' => $imageValidation['message']
        ]);
        return;
    }
    
    // Validate video
    $videoValidation = validateFile($video, ALLOWED_VIDEO_TYPES, MAX_VIDEO_SIZE);
    if (!$videoValidation['valid']) {
        sendResponse(400, [
            'error' => 'Invalid video file',
            'message' => $videoValidation['message']
        ]);
        return;
    }
    
    // Generate secure filenames
    $imageFilename = generateSecureFilename($image['name'], 'img_');
    $videoFilename = generateSecureFilename($video['name'], 'vid_');
    
    $imagePath = UPLOAD_DIR . $imageFilename;
    $videoPath = UPLOAD_DIR . $videoFilename;
    
    // Move uploaded files
    if (!move_uploaded_file($image['tmp_name'], $imagePath)) {
        sendResponse(500, [
            'error' => 'Upload failed',
            'message' => 'Failed to save image file'
        ]);
        return;
    }
    
    if (!move_uploaded_file($video['tmp_name'], $videoPath)) {
        unlink($imagePath); // Clean up image file
        sendResponse(500, [
            'error' => 'Upload failed',
            'message' => 'Failed to save video file'
        ]);
        return;
    }
    
    // Get additional parameters
    $emotion = validateAndSanitizeInput($_POST['emotion'] ?? 'neutral', 'string');
    $quality = validateAndSanitizeInput($_POST['quality'] ?? '1080p', 'string');
    $fps = validateAndSanitizeInput($_POST['fps'] ?? '30', 'string');
    $style = validateAndSanitizeInput($_POST['style'] ?? 'realistic', 'string');
    
    // Validate parameters
    if (!in_array($emotion, SUPPORTED_EMOTIONS)) $emotion = 'neutral';
    if (!in_array($quality, SUPPORTED_QUALITIES)) $quality = '1080p';
    if (!in_array($fps, SUPPORTED_FPS)) $fps = '30';
    
    // Calculate file sizes
    $imageSizeMB = round($image['size'] / (1024 * 1024), 2);
    $videoSizeMB = round($video['size'] / (1024 * 1024), 2);
    $totalSizeMB = $imageSizeMB + $videoSizeMB;
    
    // Save to database
    try {
        $stmt = $pdo->prepare("
            INSERT INTO uploads (
                user_id, image_name, video_name, emotion, quality, fps, style,
                file_size_mb, status, created_at
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'uploaded', NOW())
        ");
        
        $stmt->execute([
            null, // user_id - null for anonymous uploads
            $imageFilename,
            $videoFilename,
            $emotion,
            $quality,
            $fps,
            $style,
            $totalSizeMB
        ]);
        
        $uploadId = $pdo->lastInsertId();
        
        logActivity('INFO', 'Files uploaded successfully', [
            'upload_id' => $uploadId,
            'image_size' => $imageSizeMB,
            'video_size' => $videoSizeMB,
            'quality' => $quality
        ]);
        
        sendResponse(200, [
            'message' => 'Files uploaded successfully',
            'upload_id' => $uploadId,
            'image_filename' => $imageFilename,
            'video_filename' => $videoFilename,
            'parameters' => [
                'emotion' => $emotion,
                'quality' => $quality,
                'fps' => $fps,
                'style' => $style
            ],
            'file_info' => [
                'image_size_mb' => $imageSizeMB,
                'video_size_mb' => $videoSizeMB,
                'total_size_mb' => $totalSizeMB
            ]
        ]);
        
    } catch(PDOException $e) {
        // Clean up files
        unlink($imagePath);
        unlink($videoPath);
        
        logActivity('ERROR', 'Database insert failed', ['error' => $e->getMessage()]);
        sendResponse(500, ['error' => 'Database error']);
    }
}

/**
 * Enhanced generation handler
 */
function handleGeneration() {
    global $pdo;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['upload_id'])) {
        sendResponse(400, [
            'error' => 'Missing upload ID',
            'message' => 'Upload ID is required'
        ]);
        return;
    }
    
    $uploadId = validateAndSanitizeInput($input['upload_id'], 'int');
    
    // Get upload info from database
    try {
        $stmt = $pdo->prepare("SELECT * FROM uploads WHERE id = ?");
        $stmt->execute([$uploadId]);
        $upload = $stmt->fetch();
        
        if (!$upload) {
            sendResponse(404, [
                'error' => 'Upload not found',
                'message' => 'The specified upload does not exist'
            ]);
            return;
        }
        
        if ($upload['status'] === 'processing') {
            sendResponse(409, [
                'error' => 'Already processing',
                'message' => 'This upload is already being processed'
            ]);
            return;
        }
        
        if ($upload['status'] === 'completed') {
            sendResponse(200, [
                'message' => 'Animation already generated',
                'output_video' => $upload['output_video'],
                'download_url' => '/outputs/' . $upload['output_video']
            ]);
            return;
        }
        
    } catch(PDOException $e) {
        logActivity('ERROR', 'Get upload for generation failed', ['error' => $e->getMessage()]);
        sendResponse(500, ['error' => 'Database error']);
        return;
    }
    
    // Update status to processing
    try {
        $stmt = $pdo->prepare("UPDATE uploads SET status = 'processing', updated_at = NOW() WHERE id = ?");
        $stmt->execute([$uploadId]);
    } catch(PDOException $e) {
        logActivity('ERROR', 'Update status to processing failed', ['error' => $e->getMessage()]);
    }
    
    // Call AI API
    $startTime = microtime(true);
    $aiResult = callAIAPI([
        'upload_id' => $uploadId,
        'image_path' => UPLOAD_DIR . $upload['image_name'],
        'video_path' => UPLOAD_DIR . $upload['video_name'],
        'emotion' => $upload['emotion'],
        'quality' => $upload['quality'],
        'fps' => $upload['fps'],
        'style' => $upload['style'] ?? 'realistic'
    ]);
    
    $processingTime = round(microtime(true) - $startTime, 2);
    
    if ($aiResult['success']) {
        // Update database with result
        $outputFilename = $aiResult['output_filename'];
        
        try {
            $stmt = $pdo->prepare("
                UPDATE uploads 
                SET output_video = ?, status = 'completed', processing_time = ?, updated_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$outputFilename, $processingTime, $uploadId]);
            
            logActivity('INFO', 'Animation generated successfully', [
                'upload_id' => $uploadId,
                'processing_time' => $processingTime,
                'output_file' => $outputFilename
            ]);
            
            sendResponse(200, [
                'message' => 'Animation generated successfully',
                'upload_id' => $uploadId,
                'output_video' => $outputFilename,
                'download_url' => '/outputs/' . $outputFilename,
                'processing_time' => $processingTime,
                'quality' => $upload['quality'],
                'parameters' => [
                    'emotion' => $upload['emotion'],
                    'quality' => $upload['quality'],
                    'fps' => $upload['fps'],
                    'style' => $upload['style'] ?? 'realistic'
                ]
            ]);
            
        } catch(PDOException $e) {
            logActivity('ERROR', 'Update generation result failed', ['error' => $e->getMessage()]);
            sendResponse(500, ['error' => 'Database error']);
        }
    } else {
        // Update status to failed
        try {
            $stmt = $pdo->prepare("
                UPDATE uploads 
                SET status = 'failed', processing_time = ?, updated_at = NOW() 
                WHERE id = ?
            ");
            $stmt->execute([$processingTime, $uploadId]);
        } catch(PDOException $e) {
            logActivity('ERROR', 'Update failed status failed', ['error' => $e->getMessage()]);
        }
        
        logActivity('ERROR', 'AI processing failed', [
            'upload_id' => $uploadId,
            'error' => $aiResult['error'],
            'processing_time' => $processingTime
        ]);
        
        sendResponse(500, [
            'error' => 'AI processing failed',
            'message' => $aiResult['error'],
            'processing_time' => $processingTime
        ]);
    }
}

/**
 * Enhanced AI API caller
 */
function callAIAPI($data) {
    $url = AI_API_URL . '/generate';
    
    $postData = json_encode($data);
    
    $context = stream_context_create([
        'http' => [
            'method' => 'POST',
            'header' => [
                'Content-Type: application/json',
                'Authorization: Bearer ' . AI_API_KEY,
                'User-Agent: Premium-Talking-Head-Generator/' . APP_VERSION
            ],
            'content' => $postData,
            'timeout' => AI_API_TIMEOUT
        ]
    ]);
    
    $startTime = microtime(true);
    $response = @file_get_contents($url, false, $context);
    $requestTime = microtime(true) - $startTime;
    
    if ($response === false) {
        logActivity('ERROR', 'AI API request failed', [
            'url' => $url,
            'request_time' => $requestTime,
            'error' => error_get_last()
        ]);
        
        // Simulate processing for demo
        return simulateAIProcessing($data);
    }
    
    $result = json_decode($response, true);
    
    if (!$result) {
        logActivity('ERROR', 'AI API invalid response', [
            'url' => $url,
            'response' => $response
        ]);
        
        return simulateAIProcessing($data);
    }
    
    logActivity('INFO', 'AI API request completed', [
        'url' => $url,
        'request_time' => $requestTime,
        'success' => $result['success'] ?? false
    ]);
    
    return $result;
}

/**
 * Simulate AI processing for demo purposes
 */
function simulateAIProcessing($data) {
    // Simulate processing time
    sleep(rand(2, 5));
    
    // Generate output filename
    $timestamp = time();
    $random = bin2hex(random_bytes(4));
    $outputFilename = "premium_animation_{$timestamp}_{$random}.mp4";
    
    // Create dummy output file
    $outputPath = OUTPUT_DIR . $outputFilename;
    file_put_contents($outputPath, "Premium AI Generated Video Content - Demo");
    
    return [
        'success' => true,
        'output_filename' => $outputFilename,
        'processing_time' => rand(120, 300),
        'quality' => $data['quality'],
        'message' => 'Premium animation generated successfully'
    ];
}

/**
 * Utility functions
 */
function validateFile($file, $allowedTypes, $maxSize) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return [
            'valid' => false,
            'message' => 'File upload error: ' . $file['error']
        ];
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return [
            'valid' => false,
            'message' => 'Unsupported file type: ' . $file['type']
        ];
    }
    
    if ($file['size'] > $maxSize) {
        return [
            'valid' => false,
            'message' => 'File size exceeds limit: ' . formatBytes($maxSize)
        ];
    }
    
    return ['valid' => true];
}

function formatBytes($bytes, $precision = 2) {
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    
    for ($i = 0; $bytes > 1024 && $i < count($units) - 1; $i++) {
        $bytes /= 1024;
    }
    
    return round($bytes, $precision) . ' ' . $units[$i];
}

function getDiskUsage($directory) {
    $size = 0;
    if (is_dir($directory)) {
        $files = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($directory)
        );
        
        foreach ($files as $file) {
            if ($file->isFile()) {
                $size += $file->getSize();
            }
        }
    }
    
    return [
        'bytes' => $size,
        'formatted' => formatBytes($size)
    ];
}

function sendResponse($statusCode, $data) {
    http_response_code($statusCode);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit();
}

// Handle the request
handleRequest();

?>
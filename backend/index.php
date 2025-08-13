<?php
require_once 'config.php';

// Enable CORS
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

/**
 * API endpoint handler
 */
function handleRequest() {
    global $pdo;
    
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    
    switch($method) {
        case 'GET':
            handleGet($path);
            break;
        case 'POST':
            handlePost($path);
            break;
        default:
            sendResponse(405, ['error' => 'Method not allowed']);
    }
}

/**
 * Handle GET requests
 */
function handleGet($path) {
    global $pdo;
    
    if ($path === '/api/uploads') {
        try {
            $stmt = $pdo->query("SELECT * FROM uploads ORDER BY created_at DESC LIMIT 50");
            $uploads = $stmt->fetchAll(PDO::FETCH_ASSOC);
            sendResponse(200, ['uploads' => $uploads]);
        } catch(PDOException $e) {
            sendResponse(500, ['error' => 'Database error']);
        }
    } else {
        sendResponse(404, ['error' => 'Endpoint not found']);
    }
}

/**
 * Handle POST requests
 */
function handlePost($path) {
    if ($path === '/api/upload') {
        handleFileUpload();
    } elseif ($path === '/api/generate') {
        handleGeneration();
    } else {
        sendResponse(404, ['error' => 'Endpoint not found']);
    }
}

/**
 * Handle file upload
 */
function handleFileUpload() {
    global $pdo;
    
    // Validate files
    if (!isset($_FILES['image']) || !isset($_FILES['video'])) {
        sendResponse(400, ['error' => 'Both image and video files are required']);
        return;
    }
    
    $image = $_FILES['image'];
    $video = $_FILES['video'];
    
    // Validate image
    if (!validateFile($image, ALLOWED_IMAGE_TYPES, MAX_IMAGE_SIZE)) {
        sendResponse(400, ['error' => 'Invalid image file']);
        return;
    }
    
    // Validate video
    if (!validateFile($video, ALLOWED_VIDEO_TYPES, MAX_VIDEO_SIZE)) {
        sendResponse(400, ['error' => 'Invalid video file']);
        return;
    }
    
    // Generate unique filenames
    $imageExtension = pathinfo($image['name'], PATHINFO_EXTENSION);
    $videoExtension = pathinfo($video['name'], PATHINFO_EXTENSION);
    
    $imageFilename = generateUniqueFilename('img', $imageExtension);
    $videoFilename = generateUniqueFilename('vid', $videoExtension);
    
    $imagePath = UPLOAD_DIR . $imageFilename;
    $videoPath = UPLOAD_DIR . $videoFilename;
    
    // Move uploaded files
    if (!move_uploaded_file($image['tmp_name'], $imagePath)) {
        sendResponse(500, ['error' => 'Failed to save image file']);
        return;
    }
    
    if (!move_uploaded_file($video['tmp_name'], $videoPath)) {
        unlink($imagePath); // Clean up image file
        sendResponse(500, ['error' => 'Failed to save video file']);
        return;
    }
    
    // Save to database
    try {
        $stmt = $pdo->prepare("INSERT INTO uploads (user_id, image_name, video_name, created_at) VALUES (?, ?, ?, NOW())");
        $stmt->execute([null, $imageFilename, $videoFilename]);
        $uploadId = $pdo->lastInsertId();
        
        sendResponse(200, [
            'message' => 'Files uploaded successfully',
            'upload_id' => $uploadId,
            'image_filename' => $imageFilename,
            'video_filename' => $videoFilename
        ]);
        
    } catch(PDOException $e) {
        // Clean up files
        unlink($imagePath);
        unlink($videoPath);
        sendResponse(500, ['error' => 'Database error']);
    }
}

/**
 * Handle generation request
 */
function handleGeneration() {
    global $pdo;
    
    $input = json_decode(file_get_contents('php://input'), true);
    
    if (!isset($input['upload_id'])) {
        sendResponse(400, ['error' => 'Upload ID is required']);
        return;
    }
    
    $uploadId = $input['upload_id'];
    $emotion = $input['emotion'] ?? 'neutral';
    $quality = $input['quality'] ?? '720p';
    $fps = $input['fps'] ?? '30';
    
    // Get upload info from database
    try {
        $stmt = $pdo->prepare("SELECT * FROM uploads WHERE id = ?");
        $stmt->execute([$uploadId]);
        $upload = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$upload) {
            sendResponse(404, ['error' => 'Upload not found']);
            return;
        }
        
    } catch(PDOException $e) {
        sendResponse(500, ['error' => 'Database error']);
        return;
    }
    
    // Call AI API
    $aiResult = callAIAPI([
        'image_path' => UPLOAD_DIR . $upload['image_name'],
        'video_path' => UPLOAD_DIR . $upload['video_name'],
        'emotion' => $emotion,
        'quality' => $quality,
        'fps' => $fps
    ]);
    
    if ($aiResult['success']) {
        // Update database with result
        $outputFilename = $aiResult['output_filename'];
        
        try {
            $stmt = $pdo->prepare("UPDATE uploads SET output_video = ? WHERE id = ?");
            $stmt->execute([$outputFilename, $uploadId]);
            
            sendResponse(200, [
                'message' => 'Animation generated successfully',
                'output_video' => $outputFilename,
                'download_url' => '/outputs/' . $outputFilename
            ]);
            
        } catch(PDOException $e) {
            sendResponse(500, ['error' => 'Database error']);
        }
    } else {
        sendResponse(500, ['error' => 'AI processing failed: ' . $aiResult['error']]);
    }
}

/**
 * Call AI API (Python service)
 */
function callAIAPI($data) {
    // In a real implementation, this would call the Python AI service
    // For now, we'll simulate the API call
    
    sleep(2); // Simulate processing time
    
    // Generate output filename
    $outputFilename = generateUniqueFilename('output', 'mp4');
    
    // In real implementation:
    // - Make HTTP request to Python AI service
    // - Handle the response
    // - Return success/failure status
    
    return [
        'success' => true,
        'output_filename' => $outputFilename,
        'processing_time' => '45 seconds'
    ];
}

/**
 * Validate uploaded file
 */
function validateFile($file, $allowedTypes, $maxSize) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return false;
    }
    
    if (!in_array($file['type'], $allowedTypes)) {
        return false;
    }
    
    if ($file['size'] > $maxSize) {
        return false;
    }
    
    return true;
}

/**
 * Generate unique filename
 */
function generateUniqueFilename($prefix, $extension) {
    return $prefix . '_' . uniqid() . '_' . time() . '.' . $extension;
}

/**
 * Send JSON response
 */
function sendResponse($statusCode, $data) {
    http_response_code($statusCode);
    echo json_encode($data);
    exit();
}

// Handle the request
handleRequest();
?>

-- Premium AI Talking Head Generator - Enhanced Database Schema
-- Comprehensive database structure with advanced features

-- Create database
CREATE DATABASE IF NOT EXISTS talking_head_ai_premium 
CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE talking_head_ai_premium;

-- Main uploads table with enhanced features
CREATE TABLE IF NOT EXISTS uploads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    
    -- File information
    image_name VARCHAR(255) NOT NULL,
    video_name VARCHAR(255) NOT NULL,
    output_video VARCHAR(255) NULL,
    
    -- Processing parameters
    emotion ENUM('neutral', 'happy', 'sad', 'angry', 'surprised', 'confident') DEFAULT 'neutral',
    quality ENUM('720p', '1080p', '4k') DEFAULT '1080p',
    fps ENUM('24', '30', '60') DEFAULT '30',
    style ENUM('realistic', 'enhanced', 'artistic') DEFAULT 'realistic',
    
    -- Advanced settings
    lip_sync_accuracy TINYINT DEFAULT 8,
    face_stabilization TINYINT DEFAULT 5,
    audio_sensitivity TINYINT DEFAULT 7,
    
    -- Status and processing
    status ENUM('uploaded', 'processing', 'completed', 'failed') DEFAULT 'uploaded',
    processing_time DECIMAL(8,2) NULL COMMENT 'Processing time in seconds',
    error_message TEXT NULL,
    
    -- File metadata
    file_size_mb DECIMAL(10,2) NULL,
    image_dimensions VARCHAR(20) NULL COMMENT 'WxH format',
    video_duration DECIMAL(8,2) NULL COMMENT 'Duration in seconds',
    video_resolution VARCHAR(20) NULL,
    
    -- Quality metrics
    accuracy_score DECIMAL(5,2) NULL COMMENT 'AI accuracy percentage',
    quality_score ENUM('poor', 'fair', 'good', 'excellent', 'premium') DEFAULT 'good',
    
    -- Timestamps
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    completed_at DATETIME NULL,
    
    -- Indexes for performance
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at),
    INDEX idx_quality (quality),
    INDEX idx_emotion (emotion),
    INDEX idx_processing_time (processing_time),
    INDEX idx_composite_status_created (status, created_at)
);

-- Users table for future authentication
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    
    -- Profile information
    first_name VARCHAR(50) NULL,
    last_name VARCHAR(50) NULL,
    avatar_url VARCHAR(255) NULL,
    
    -- Subscription and limits
    subscription_type ENUM('free', 'premium', 'enterprise') DEFAULT 'free',
    monthly_uploads_used INT DEFAULT 0,
    monthly_upload_limit INT DEFAULT 10,
    total_uploads INT DEFAULT 0,
    
    -- Preferences
    preferred_language ENUM('uz', 'ru', 'en') DEFAULT 'uz',
    preferred_quality ENUM('720p', '1080p', '4k') DEFAULT '1080p',
    email_notifications BOOLEAN DEFAULT TRUE,
    
    -- Account status
    is_active BOOLEAN DEFAULT TRUE,
    is_verified BOOLEAN DEFAULT FALSE,
    last_login DATETIME NULL,
    
    -- Timestamps
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    -- Indexes
    INDEX idx_email (email),
    INDEX idx_username (username),
    INDEX idx_subscription (subscription_type),
    INDEX idx_active (is_active)
);

-- Rate limiting table
CREATE TABLE IF NOT EXISTS rate_limits (
    id INT PRIMARY KEY AUTO_INCREMENT,
    identifier VARCHAR(100) NOT NULL COMMENT 'IP address or user ID',
    endpoint VARCHAR(100) DEFAULT 'general',
    requests_count INT DEFAULT 1,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    INDEX idx_identifier_endpoint (identifier, endpoint),
    INDEX idx_created_at (created_at)
);

-- Processing queue for background jobs
CREATE TABLE IF NOT EXISTS processing_queue (
    id INT PRIMARY KEY AUTO_INCREMENT,
    upload_id INT NOT NULL,
    priority TINYINT DEFAULT 5 COMMENT '1=highest, 10=lowest',
    status ENUM('pending', 'processing', 'completed', 'failed') DEFAULT 'pending',
    attempts INT DEFAULT 0,
    max_attempts INT DEFAULT 3,
    
    -- Processing details
    worker_id VARCHAR(50) NULL,
    started_at DATETIME NULL,
    completed_at DATETIME NULL,
    error_message TEXT NULL,
    
    -- Timestamps
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (upload_id) REFERENCES uploads(id) ON DELETE CASCADE,
    
    INDEX idx_status_priority (status, priority),
    INDEX idx_upload_id (upload_id),
    INDEX idx_created_at (created_at)
);

-- Analytics and statistics
CREATE TABLE IF NOT EXISTS analytics (
    id INT PRIMARY KEY AUTO_INCREMENT,
    upload_id INT NULL,
    user_id INT NULL,
    
    -- Event tracking
    event_type ENUM('upload', 'generation_start', 'generation_complete', 'download', 'share') NOT NULL,
    event_data JSON NULL,
    
    -- User agent and location
    user_agent TEXT NULL,
    ip_address VARCHAR(45) NULL,
    country_code VARCHAR(2) NULL,
    
    -- Performance metrics
    response_time DECIMAL(8,3) NULL COMMENT 'Response time in seconds',
    file_size_mb DECIMAL(10,2) NULL,
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (upload_id) REFERENCES uploads(id) ON DELETE SET NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_event_type (event_type),
    INDEX idx_created_at (created_at),
    INDEX idx_user_id (user_id),
    INDEX idx_upload_id (upload_id)
);

-- System settings and configuration
CREATE TABLE IF NOT EXISTS system_settings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    setting_key VARCHAR(100) UNIQUE NOT NULL,
    setting_value TEXT NOT NULL,
    setting_type ENUM('string', 'integer', 'float', 'boolean', 'json') DEFAULT 'string',
    description TEXT NULL,
    is_public BOOLEAN DEFAULT FALSE COMMENT 'Can be accessed via API',
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_setting_key (setting_key),
    INDEX idx_is_public (is_public)
);

-- Feedback and ratings
CREATE TABLE IF NOT EXISTS feedback (
    id INT PRIMARY KEY AUTO_INCREMENT,
    upload_id INT NOT NULL,
    user_id INT NULL,
    
    -- Rating and feedback
    rating TINYINT CHECK (rating >= 1 AND rating <= 5),
    feedback_text TEXT NULL,
    quality_rating TINYINT CHECK (quality_rating >= 1 AND quality_rating <= 5),
    speed_rating TINYINT CHECK (speed_rating >= 1 AND speed_rating <= 5),
    
    -- Metadata
    user_agent TEXT NULL,
    ip_address VARCHAR(45) NULL,
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    
    FOREIGN KEY (upload_id) REFERENCES uploads(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    
    INDEX idx_upload_id (upload_id),
    INDEX idx_rating (rating),
    INDEX idx_created_at (created_at)
);

-- API keys for external integrations
CREATE TABLE IF NOT EXISTS api_keys (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    key_name VARCHAR(100) NOT NULL,
    api_key VARCHAR(64) UNIQUE NOT NULL,
    
    -- Permissions and limits
    permissions JSON NULL COMMENT 'Array of allowed endpoints',
    rate_limit_per_hour INT DEFAULT 100,
    rate_limit_per_day INT DEFAULT 1000,
    
    -- Status
    is_active BOOLEAN DEFAULT TRUE,
    last_used DATETIME NULL,
    usage_count INT DEFAULT 0,
    
    -- Expiration
    expires_at DATETIME NULL,
    
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    
    INDEX idx_api_key (api_key),
    INDEX idx_user_id (user_id),
    INDEX idx_is_active (is_active)
);

-- Add foreign key constraint for uploads
ALTER TABLE uploads 
ADD CONSTRAINT fk_uploads_user_id 
FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- Insert default system settings
INSERT INTO system_settings (setting_key, setting_value, setting_type, description, is_public) VALUES
('app_name', 'Premium AI Talking Head Generator', 'string', 'Application name', true),
('app_version', '2.0.0', 'string', 'Current application version', true),
('max_file_size_mb', '100', 'integer', 'Maximum file size in MB', true),
('supported_qualities', '["720p", "1080p", "4k"]', 'json', 'Supported video qualities', true),
('supported_emotions', '["neutral", "happy", "sad", "angry", "surprised", "confident"]', 'json', 'Supported emotions', true),
('default_quality', '1080p', 'string', 'Default video quality', true),
('default_fps', '30', 'string', 'Default FPS setting', true),
('processing_timeout', '300', 'integer', 'Processing timeout in seconds', false),
('maintenance_mode', 'false', 'boolean', 'Maintenance mode status', true),
('api_rate_limit', '100', 'integer', 'API rate limit per hour', false);

-- Insert sample data for testing
INSERT INTO users (username, email, password_hash, subscription_type, preferred_language) VALUES
('demo_user', 'demo@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'premium', 'uz'),
('test_user', 'test@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'free', 'en');

INSERT INTO uploads (user_id, image_name, video_name, output_video, emotion, quality, fps, status, file_size_mb, accuracy_score, quality_score) VALUES
(1, 'demo_image_001.jpg', 'demo_video_001.mp4', 'premium_output_001.mp4', 'happy', '1080p', '30', 'completed', 15.5, 98.5, 'premium'),
(1, 'demo_image_002.png', 'demo_video_002.mp4', 'premium_output_002.mp4', 'neutral', '4k', '60', 'completed', 45.2, 97.8, 'excellent'),
(2, 'test_image_001.jpg', 'test_video_001.mp4', NULL, 'sad', '720p', '30', 'processing', 8.3, NULL, NULL);

-- Create views for common queries
CREATE VIEW upload_stats AS
SELECT 
    DATE(created_at) as date,
    COUNT(*) as total_uploads,
    SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed_uploads,
    SUM(CASE WHEN status = 'failed' THEN 1 ELSE 0 END) as failed_uploads,
    AVG(processing_time) as avg_processing_time,
    SUM(file_size_mb) as total_file_size_mb
FROM uploads 
GROUP BY DATE(created_at)
ORDER BY date DESC;

CREATE VIEW user_statistics AS
SELECT 
    u.id,
    u.username,
    u.subscription_type,
    COUNT(up.id) as total_uploads,
    SUM(CASE WHEN up.status = 'completed' THEN 1 ELSE 0 END) as completed_uploads,
    AVG(up.processing_time) as avg_processing_time,
    SUM(up.file_size_mb) as total_file_size_mb,
    MAX(up.created_at) as last_upload
FROM users u
LEFT JOIN uploads up ON u.id = up.user_id
GROUP BY u.id, u.username, u.subscription_type;

-- Create stored procedures for common operations
DELIMITER //

CREATE PROCEDURE GetUploadsByStatus(IN status_filter VARCHAR(20))
BEGIN
    SELECT * FROM uploads 
    WHERE status = status_filter 
    ORDER BY created_at DESC;
END //

CREATE PROCEDURE UpdateProcessingStatus(
    IN upload_id INT, 
    IN new_status VARCHAR(20), 
    IN processing_time_seconds DECIMAL(8,2)
)
BEGIN
    UPDATE uploads 
    SET status = new_status, 
        processing_time = processing_time_seconds,
        completed_at = CASE WHEN new_status = 'completed' THEN NOW() ELSE NULL END,
        updated_at = NOW()
    WHERE id = upload_id;
END //

CREATE PROCEDURE CleanupOldFiles(IN days_old INT)
BEGIN
    -- Mark old uploads for cleanup
    UPDATE uploads 
    SET status = 'expired' 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL days_old DAY)
    AND status IN ('completed', 'failed');
    
    -- Clean up rate limiting records
    DELETE FROM rate_limits 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL 24 HOUR);
    
    -- Clean up old analytics data (keep 90 days)
    DELETE FROM analytics 
    WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
END //

DELIMITER ;

-- Create triggers for automatic updates
DELIMITER //

CREATE TRIGGER update_user_upload_count 
AFTER INSERT ON uploads 
FOR EACH ROW
BEGIN
    IF NEW.user_id IS NOT NULL THEN
        UPDATE users 
        SET total_uploads = total_uploads + 1,
            monthly_uploads_used = monthly_uploads_used + 1
        WHERE id = NEW.user_id;
    END IF;
END //

CREATE TRIGGER log_upload_analytics 
AFTER INSERT ON uploads 
FOR EACH ROW
BEGIN
    INSERT INTO analytics (upload_id, user_id, event_type, event_data)
    VALUES (NEW.id, NEW.user_id, 'upload', JSON_OBJECT(
        'quality', NEW.quality,
        'emotion', NEW.emotion,
        'file_size_mb', NEW.file_size_mb
    ));
END //

CREATE TRIGGER log_completion_analytics 
AFTER UPDATE ON uploads 
FOR EACH ROW
BEGIN
    IF OLD.status != 'completed' AND NEW.status = 'completed' THEN
        INSERT INTO analytics (upload_id, user_id, event_type, event_data)
        VALUES (NEW.id, NEW.user_id, 'generation_complete', JSON_OBJECT(
            'processing_time', NEW.processing_time,
            'accuracy_score', NEW.accuracy_score,
            'quality_score', NEW.quality_score
        ));
    END IF;
END //

DELIMITER ;

-- Grant appropriate permissions (adjust as needed)
-- CREATE USER 'talking_head_user'@'localhost' IDENTIFIED BY 'secure_password';
-- GRANT SELECT, INSERT, UPDATE, DELETE ON talking_head_ai_premium.* TO 'talking_head_user'@'localhost';
-- FLUSH PRIVILEGES;

-- Final optimizations
OPTIMIZE TABLE uploads;
OPTIMIZE TABLE users;
OPTIMIZE TABLE analytics;

-- Show table information
SHOW TABLES;
SELECT 'Database setup completed successfully!' as status;
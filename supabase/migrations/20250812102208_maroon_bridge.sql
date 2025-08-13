/*
  # AI Talking Head Generator Database Schema
  
  1. Tables
    - `uploads` - Stores information about uploaded files and generated videos
    
  2. Features
    - Tracks user uploads (image and video)
    - Stores processing parameters and results
    - Maintains creation timestamps
    - Supports user identification (nullable for anonymous usage)
    
  3. Security
    - Uses AUTO_INCREMENT primary keys
    - Supports NULL user_id for anonymous uploads
    - Includes created_at timestamp for audit trail
*/

CREATE DATABASE IF NOT EXISTS talking_head_ai;
USE talking_head_ai;

-- Main uploads table
CREATE TABLE IF NOT EXISTS uploads (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NULL,
    image_name VARCHAR(255) NOT NULL,
    video_name VARCHAR(255) NOT NULL,
    output_video VARCHAR(255) NULL,
    emotion ENUM('neutral', 'happy', 'sad', 'angry') DEFAULT 'neutral',
    quality ENUM('720p', '1080p') DEFAULT '720p',
    fps ENUM('30', '60') DEFAULT '30',
    status ENUM('uploaded', 'processing', 'completed', 'failed') DEFAULT 'uploaded',
    processing_time INT NULL, -- in seconds
    file_size_mb DECIMAL(8,2) NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_created_at (created_at)
);

-- Optional: Users table for future authentication
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
    is_active BOOLEAN DEFAULT TRUE,
    
    INDEX idx_email (email),
    INDEX idx_username (username)
);

-- Optional: Add foreign key constraint
-- ALTER TABLE uploads ADD CONSTRAINT fk_uploads_user_id FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL;

-- Sample data for testing
INSERT INTO uploads (user_id, image_name, video_name, output_video, emotion, quality, fps, status) VALUES
(NULL, 'img_sample_001.jpg', 'vid_sample_001.mp4', 'output_sample_001.mp4', 'happy', '1080p', '30', 'completed'),
(NULL, 'img_sample_002.png', 'vid_sample_002.mp4', NULL, 'neutral', '720p', '60', 'processing'),
(NULL, 'img_sample_003.jpg', 'vid_sample_003.mp4', 'output_sample_003.mp4', 'sad', '1080p', '30', 'completed');
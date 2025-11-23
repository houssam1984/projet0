-- YouTube Clone Database Setup Script
-- Run this script in MySQL to create the database and all required tables

-- Create database
CREATE DATABASE IF NOT EXISTS `youtube_clone` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Use the database
USE `youtube_clone`;

-- Users table
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) UNIQUE NOT NULL,
    `email` VARCHAR(100) UNIQUE NOT NULL,
    `password` VARCHAR(255) NOT NULL,
    `profile_picture` VARCHAR(255) DEFAULT 'default-avatar.png',
    `subscribers` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_username` (`username`),
    INDEX `idx_email` (`email`)
) ENGINE=InnoDB;

-- Videos table
CREATE TABLE IF NOT EXISTS `videos` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(255) NOT NULL,
    `description` TEXT,
    `video_path` VARCHAR(255) NOT NULL,
    `thumbnail_path` VARCHAR(255) NOT NULL,
    `duration` INT DEFAULT 0,
    `views` INT DEFAULT 0,
    `likes` INT DEFAULT 0,
    `dislikes` INT DEFAULT 0,
    `tags` VARCHAR(500),
    `category` VARCHAR(50) DEFAULT 'other',
    `user_id` INT NOT NULL,
    `processing_status` ENUM('pending', 'processing', 'completed', 'failed') DEFAULT 'pending',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    INDEX `idx_title` (`title`),
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_processing_status` (`processing_status`),
    FULLTEXT KEY `ft_search` (`title`, `description`, `tags`)
) ENGINE=InnoDB;

-- Video qualities table
CREATE TABLE IF NOT EXISTS `video_qualities` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `video_id` INT NOT NULL,
    `quality` ENUM('360p', '480p', '720p', '1080p') NOT NULL,
    `file_path` VARCHAR(255) NOT NULL,
    `file_size` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_video_quality` (`video_id`, `quality`),
    INDEX `idx_video_id` (`video_id`)
) ENGINE=InnoDB;

-- Comments table
CREATE TABLE IF NOT EXISTS `comments` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `text` TEXT NOT NULL,
    `user_id` INT NOT NULL,
    `video_id` INT NOT NULL,
    `parent_id` INT DEFAULT NULL,
    `likes` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`parent_id`) REFERENCES `comments`(`id`) ON DELETE CASCADE,
    INDEX `idx_video_id` (`video_id`),
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_parent_id` (`parent_id`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB;

-- Video likes table
CREATE TABLE IF NOT EXISTS `video_likes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `video_id` INT NOT NULL,
    `like_type` ENUM('like', 'dislike') NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_user_video` (`user_id`, `video_id`),
    INDEX `idx_video_id` (`video_id`),
    INDEX `idx_user_id` (`user_id`)
) ENGINE=InnoDB;

-- Subscriptions table
CREATE TABLE IF NOT EXISTS `subscriptions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `subscriber_id` INT NOT NULL,
    `channel_id` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (`subscriber_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`channel_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    UNIQUE KEY `unique_subscription` (`subscriber_id`, `channel_id`),
    INDEX `idx_channel_id` (`channel_id`),
    INDEX `idx_subscriber_id` (`subscriber_id`)
) ENGINE=InnoDB;

-- Watch history table
CREATE TABLE IF NOT EXISTS `watch_history` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `video_id` INT NOT NULL,
    `watched_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `progress_seconds` INT DEFAULT 0,
    FOREIGN KEY (`user_id`) REFERENCES `users`(`id`) ON DELETE CASCADE,
    FOREIGN KEY (`video_id`) REFERENCES `videos`(`id`) ON DELETE CASCADE,
    INDEX `idx_user_id` (`user_id`),
    INDEX `idx_video_id` (`video_id`),
    INDEX `idx_watched_at` (`watched_at`)
) ENGINE=InnoDB;

-- Insert sample data (optional)

-- Sample users
INSERT INTO `users` (`username`, `email`, `password`) VALUES
('admin', 'admin@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'), -- password: password
('user1', 'user1@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('user2', 'user2@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Sample videos
INSERT INTO `videos` (`title`, `description`, `video_path`, `thumbnail_path`, `duration`, `user_id`, `processing_status`) VALUES
('Welcome to YouTube Clone', 'This is a sample video demonstrating the YouTube Clone platform.', 'uploads/videos/sample1.mp4', 'uploads/thumbnails/sample1.jpg', 120, 1, 'completed'),
('How to Use This Platform', 'Learn how to upload videos and interact with the community.', 'uploads/videos/sample2.mp4', 'uploads/thumbnails/sample2.jpg', 180, 1, 'completed'),
('Sample Gaming Video', 'Check out this amazing gaming content!', 'uploads/videos/sample3.mp4', 'uploads/thumbnails/sample3.jpg', 300, 2, 'completed'),
('Music Video Sample', 'Enjoy this sample music video.', 'uploads/videos/sample4.mp4', 'uploads/thumbnails/sample4.jpg', 240, 3, 'completed');

-- Sample comments
INSERT INTO `comments` (`text`, `user_id`, `video_id`) VALUES
('Great video! Thanks for sharing!', 2, 1),
('This platform looks amazing!', 3, 1),
('Can\'t wait to upload my own videos!', 2, 2),
('Love the dark theme design!', 3, 2),
('When will the mobile app be available?', 1, 3);

-- Sample subscriptions
INSERT INTO `subscriptions` (`subscriber_id`, `channel_id`) VALUES
(2, 1),
(3, 1),
(1, 2),
(3, 2);

-- Create views for common queries

-- View for videos with user information
CREATE OR REPLACE VIEW `videos_with_users` AS
SELECT 
    v.*,
    u.username,
    u.profile_picture as user_avatar
FROM `videos` v
JOIN `users` u ON v.user_id = u.id
WHERE v.processing_status = 'completed';

-- View for comments with user information
CREATE OR REPLACE VIEW `comments_with_users` AS
SELECT 
    c.*,
    u.username,
    u.profile_picture as user_avatar
FROM `comments` c
JOIN `users` u ON c.user_id = u.id;

-- View for user subscription counts
CREATE OR REPLACE VIEW `user_stats` AS
SELECT 
    u.id,
    u.username,
    u.email,
    u.profile_picture,
    u.subscribers,
    COUNT(DISTINCT v.id) as video_count,
    SUM(v.views) as total_views,
    u.created_at
FROM `users` u
LEFT JOIN `videos` v ON u.id = v.user_id AND v.processing_status = 'completed'
GROUP BY u.id, u.username, u.email, u.profile_picture, u.subscribers, u.created_at;

-- Stored procedures for common operations

DELIMITER //

-- Procedure to increment video views
CREATE PROCEDURE IF NOT EXISTS `increment_video_views`(IN video_id_param INT)
BEGIN
    UPDATE `videos` 
    SET views = views + 1 
    WHERE id = video_id_param;
END//

-- Procedure to like/unlike a video
CREATE PROCEDURE IF NOT EXISTS `toggle_video_like`(IN user_id_param INT, IN video_id_param INT, IN like_type_param ENUM('like', 'dislike'))
BEGIN
    DECLARE existing_type ENUM('like', 'dislike');
    DECLARE video_likes_count INT;
    DECLARE video_dislikes_count INT;
    
    -- Get existing like type
    SELECT like_type INTO existing_type
    FROM `video_likes`
    WHERE user_id = user_id_param AND video_id = video_id_param;
    
    -- Get current counts
    SELECT likes, dislikes INTO video_likes_count, video_dislikes_count
    FROM `videos`
    WHERE id = video_id_param;
    
    IF existing_type IS NULL THEN
        -- Add new like/dislike
        INSERT INTO `video_likes` (user_id, video_id, like_type)
        VALUES (user_id_param, video_id_param, like_type_param);
        
        IF like_type_param = 'like' THEN
            UPDATE `videos` SET likes = video_likes_count + 1 WHERE id = video_id_param;
        ELSE
            UPDATE `videos` SET dislikes = video_dislikes_count + 1 WHERE id = video_id_param;
        END IF;
        
    ELSEIF existing_type = like_type_param THEN
        -- Remove existing like/dislike
        DELETE FROM `video_likes`
        WHERE user_id = user_id_param AND video_id = video_id_param;
        
        IF like_type_param = 'like' THEN
            UPDATE `videos` SET likes = video_likes_count - 1 WHERE id = video_id_param;
        ELSE
            UPDATE `videos` SET dislikes = video_dislikes_count - 1 WHERE id = video_id_param;
        END IF;
        
    ELSE
        -- Change from like to dislike or vice versa
        UPDATE `video_likes`
        SET like_type = like_type_param
        WHERE user_id = user_id_param AND video_id = video_id_param;
        
        IF like_type_param = 'like' THEN
            UPDATE `videos` SET likes = video_likes_count + 1, dislikes = video_dislikes_count - 1 WHERE id = video_id_param;
        ELSE
            UPDATE `videos` SET likes = video_likes_count - 1, dislikes = video_dislikes_count + 1 WHERE id = video_id_param;
        END IF;
    END IF;
END//

-- Procedure to subscribe/unsubscribe
CREATE PROCEDURE IF NOT EXISTS `toggle_subscription`(IN subscriber_id_param INT, IN channel_id_param INT)
BEGIN
    DECLARE is_subscribed BOOLEAN;
    DECLARE subscriber_count INT;
    
    -- Check if already subscribed
    SELECT COUNT(*) > 0 INTO is_subscribed
    FROM `subscriptions`
    WHERE subscriber_id = subscriber_id_param AND channel_id = channel_id_param;
    
    -- Get current subscriber count
    SELECT subscribers INTO subscriber_count
    FROM `users`
    WHERE id = channel_id_param;
    
    IF is_subscribed THEN
        -- Unsubscribe
        DELETE FROM `subscriptions`
        WHERE subscriber_id = subscriber_id_param AND channel_id = channel_id_param;
        
        UPDATE `users`
        SET subscribers = subscriber_count - 1
        WHERE id = channel_id_param;
        
        SELECT FALSE as subscribed;
    ELSE
        -- Subscribe
        INSERT INTO `subscriptions` (subscriber_id, channel_id)
        VALUES (subscriber_id_param, channel_id_param);
        
        UPDATE `users`
        SET subscribers = subscriber_count + 1
        WHERE id = channel_id_param;
        
        SELECT TRUE as subscribed;
    END IF;
END//

DELIMITER ;

-- Triggers for maintaining data integrity

-- Trigger to update subscriber count when subscription changes
DELIMITER //
CREATE TRIGGER IF NOT EXISTS `increment_subscribers_on_subscribe`
AFTER INSERT ON `subscriptions`
FOR EACH ROW
BEGIN
    UPDATE `users`
    SET subscribers = subscribers + 1
    WHERE id = NEW.channel_id;
END//

CREATE TRIGGER IF NOT EXISTS `decrement_subscribers_on_unsubscribe`
AFTER DELETE ON `subscriptions`
FOR EACH ROW
BEGIN
    UPDATE `users`
    SET subscribers = subscribers - 1
    WHERE id = OLD.channel_id;
END//
DELIMITER ;

-- Show database setup completion
SELECT 'YouTube Clone Database setup completed successfully!' as message;

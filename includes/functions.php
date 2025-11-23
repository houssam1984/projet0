<?php
require_once 'config.php';

// User functions
function createUser($pdo, $username, $email, $password) {
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    
    $stmt = $pdo->prepare("
        INSERT INTO users (username, email, password) 
        VALUES (?, ?, ?)
    ");
    
    return $stmt->execute([$username, $email, $hashedPassword]);
}

function authenticateUser($pdo, $email, $password) {
    $stmt = $pdo->prepare("
        SELECT id, username, email, password 
        FROM users 
        WHERE email = ?
    ");
    
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    
    if ($user && password_verify($password, $user['password'])) {
        return $user;
    }
    
    return false;
}

function getUserById($pdo, $userId) {
    $stmt = $pdo->prepare("
        SELECT id, username, email, profile_picture, subscribers, created_at 
        FROM users 
        WHERE id = ?
    ");
    
    $stmt->execute([$userId]);
    return $stmt->fetch();
}

// Video functions
function createVideo($pdo, $title, $description, $videoPath, $thumbnailPath, $duration, $userId, $tags = '', $category = 'other') {
    $stmt = $pdo->prepare("
        INSERT INTO videos (title, description, video_path, thumbnail_path, duration, user_id, tags, category) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)
    ");
    
    return $stmt->execute([$title, $description, $videoPath, $thumbnailPath, $duration, $userId, $tags, $category]);
}

function getVideos($pdo, $limit = 20, $offset = 0) {
    $stmt = $pdo->prepare("
        SELECT v.*, u.username 
        FROM videos v 
        JOIN users u ON v.user_id = u.id 
        WHERE v.processing_status = 'completed' 
        ORDER BY v.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    
    $stmt->execute([$limit, $offset]);
    return $stmt->fetchAll();
}

function getVideoById($pdo, $videoId) {
    $stmt = $pdo->prepare("
        SELECT v.*, u.username, u.profile_picture 
        FROM videos v 
        JOIN users u ON v.user_id = u.id 
        WHERE v.id = ? AND v.processing_status = 'completed'
    ");
    
    $stmt->execute([$videoId]);
    return $stmt->fetch();
}

function searchVideos($pdo, $query, $limit = 20, $offset = 0) {
    $stmt = $pdo->prepare("
        SELECT v.*, u.username 
        FROM videos v 
        JOIN users u ON v.user_id = u.id 
        WHERE v.processing_status = 'completed' 
        AND (v.title LIKE ? OR v.description LIKE ? OR v.tags LIKE ?)
        ORDER BY v.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    
    $searchTerm = "%$query%";
    $stmt->execute([$searchTerm, $searchTerm, $searchTerm, $limit, $offset]);
    return $stmt->fetchAll();
}

function getVideosByUser($pdo, $userId, $limit = 20, $offset = 0) {
    $stmt = $pdo->prepare("
        SELECT v.*, u.username 
        FROM videos v 
        JOIN users u ON v.user_id = u.id 
        WHERE v.user_id = ? AND v.processing_status = 'completed' 
        ORDER BY v.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    
    $stmt->execute([$userId, $limit, $offset]);
    return $stmt->fetchAll();
}

function incrementViews($pdo, $videoId) {
    $stmt = $pdo->prepare("
        UPDATE videos 
        SET views = views + 1 
        WHERE id = ?
    ");
    
    return $stmt->execute([$videoId]);
}

function likeVideo($pdo, $userId, $videoId) {
    $pdo->beginTransaction();
    
    try {
        // Check if user already liked/disliked
        $stmt = $pdo->prepare("
            SELECT like_type FROM video_likes 
            WHERE user_id = ? AND video_id = ?
        ");
        $stmt->execute([$userId, $videoId]);
        $existingLike = $stmt->fetch();
        
        if ($existingLike) {
            if ($existingLike['like_type'] === 'like') {
                // Remove like
                $stmt = $pdo->prepare("
                    DELETE FROM video_likes 
                    WHERE user_id = ? AND video_id = ?
                ");
                $stmt->execute([$userId, $videoId]);
                
                $stmt = $pdo->prepare("
                    UPDATE videos 
                    SET likes = likes - 1 
                    WHERE id = ?
                ");
                $stmt->execute([$videoId]);
                
                $result = ['action' => 'unliked'];
            } else {
                // Change dislike to like
                $stmt = $pdo->prepare("
                    UPDATE video_likes 
                    SET like_type = 'like' 
                    WHERE user_id = ? AND video_id = ?
                ");
                $stmt->execute([$userId, $videoId]);
                
                $stmt = $pdo->prepare("
                    UPDATE videos 
                    SET likes = likes + 1, dislikes = dislikes - 1 
                    WHERE id = ?
                ");
                $stmt->execute([$videoId]);
                
                $result = ['action' => 'liked'];
            }
        } else {
            // Add new like
            $stmt = $pdo->prepare("
                INSERT INTO video_likes (user_id, video_id, like_type) 
                VALUES (?, ?, 'like')
            ");
            $stmt->execute([$userId, $videoId]);
            
            $stmt = $pdo->prepare("
                UPDATE videos 
                SET likes = likes + 1 
                WHERE id = ?
            ");
            $stmt->execute([$videoId]);
            
            $result = ['action' => 'liked'];
        }
        
        $pdo->commit();
        return $result;
        
    } catch (Exception $e) {
        $pdo->rollback();
        throw $e;
    }
}

function dislikeVideo($pdo, $userId, $videoId) {
    $pdo->beginTransaction();
    
    try {
        // Check if user already liked/disliked
        $stmt = $pdo->prepare("
            SELECT like_type FROM video_likes 
            WHERE user_id = ? AND video_id = ?
        ");
        $stmt->execute([$userId, $videoId]);
        $existingLike = $stmt->fetch();
        
        if ($existingLike) {
            if ($existingLike['like_type'] === 'dislike') {
                // Remove dislike
                $stmt = $pdo->prepare("
                    DELETE FROM video_likes 
                    WHERE user_id = ? AND video_id = ?
                ");
                $stmt->execute([$userId, $videoId]);
                
                $stmt = $pdo->prepare("
                    UPDATE videos 
                    SET dislikes = dislikes - 1 
                    WHERE id = ?
                ");
                $stmt->execute([$videoId]);
                
                $result = ['action' => 'undisliked'];
            } else {
                // Change like to dislike
                $stmt = $pdo->prepare("
                    UPDATE video_likes 
                    SET like_type = 'dislike' 
                    WHERE user_id = ? AND video_id = ?
                ");
                $stmt->execute([$userId, $videoId]);
                
                $stmt = $pdo->prepare("
                    UPDATE videos 
                    SET likes = likes - 1, dislikes = dislikes + 1 
                    WHERE id = ?
                ");
                $stmt->execute([$videoId]);
                
                $result = ['action' => 'disliked'];
            }
        } else {
            // Add new dislike
            $stmt = $pdo->prepare("
                INSERT INTO video_likes (user_id, video_id, like_type) 
                VALUES (?, ?, 'dislike')
            ");
            $stmt->execute([$userId, $videoId]);
            
            $stmt = $pdo->prepare("
                UPDATE videos 
                SET dislikes = dislikes + 1 
                WHERE id = ?
            ");
            $stmt->execute([$videoId]);
            
            $result = ['action' => 'disliked'];
        }
        
        $pdo->commit();
        return $result;
        
    } catch (Exception $e) {
        $pdo->rollback();
        throw $e;
    }
}

// Comment functions
function addComment($pdo, $userId, $videoId, $text, $parentId = null) {
    $stmt = $pdo->prepare("
        INSERT INTO comments (text, user_id, video_id, parent_id) 
        VALUES (?, ?, ?, ?)
    ");
    
    return $stmt->execute([$text, $userId, $videoId, $parentId]);
}

function getComments($pdo, $videoId, $limit = 50, $offset = 0) {
    $stmt = $pdo->prepare("
        SELECT c.*, u.username, u.profile_picture 
        FROM comments c 
        JOIN users u ON c.user_id = u.id 
        WHERE c.video_id = ? AND c.parent_id IS NULL 
        ORDER BY c.created_at DESC 
        LIMIT ? OFFSET ?
    ");
    
    $stmt->execute([$videoId, $limit, $offset]);
    return $stmt->fetchAll();
}

// Subscription functions
function subscribe($pdo, $subscriberId, $channelId) {
    $pdo->beginTransaction();
    
    try {
        // Check if already subscribed
        $stmt = $pdo->prepare("
            SELECT id FROM subscriptions 
            WHERE subscriber_id = ? AND channel_id = ?
        ");
        $stmt->execute([$subscriberId, $channelId]);
        $existing = $stmt->fetch();
        
        if ($existing) {
            // Unsubscribe
            $stmt = $pdo->prepare("
                DELETE FROM subscriptions 
                WHERE subscriber_id = ? AND channel_id = ?
            ");
            $stmt->execute([$subscriberId, $channelId]);
            
            $stmt = $pdo->prepare("
                UPDATE users 
                SET subscribers = subscribers - 1 
                WHERE id = ?
            ");
            $stmt->execute([$channelId]);
            
            $result = ['subscribed' => false];
        } else {
            // Subscribe
            $stmt = $pdo->prepare("
                INSERT INTO subscriptions (subscriber_id, channel_id) 
                VALUES (?, ?)
            ");
            $stmt->execute([$subscriberId, $channelId]);
            
            $stmt = $pdo->prepare("
                UPDATE users 
                SET subscribers = subscribers + 1 
                WHERE id = ?
            ");
            $stmt->execute([$channelId]);
            
            $result = ['subscribed' => true];
        }
        
        $pdo->commit();
        return $result;
        
    } catch (Exception $e) {
        $pdo->rollback();
        throw $e;
    }
}

function isSubscribed($pdo, $subscriberId, $channelId) {
    $stmt = $pdo->prepare("
        SELECT id FROM subscriptions 
        WHERE subscriber_id = ? AND channel_id = ?
    ");
    
    $stmt->execute([$subscriberId, $channelId]);
    return $stmt->fetch() !== false;
}

// Utility functions
function formatDuration($seconds) {
    $hours = floor($seconds / 3600);
    $minutes = floor(($seconds % 3600) / 60);
    $secs = $seconds % 60;
    
    if ($hours > 0) {
        return sprintf('%d:%02d:%02d', $hours, $minutes, $secs);
    }
    return sprintf('%d:%02d', $minutes, $secs);
}

function formatViews($views) {
    if ($views >= 1000000) {
        return number_format($views / 1000000, 1) . 'M views';
    } elseif ($views >= 1000) {
        return number_format($views / 1000, 1) . 'K views';
    }
    return $views . ' views';
}

function timeAgo($datetime) {
    $time = strtotime($datetime);
    $now = time();
    $diff = $now - $time;
    
    if ($diff < 60) {
        return 'just now';
    } elseif ($diff < 3600) {
        return floor($diff / 60) . ' minutes ago';
    } elseif ($diff < 86400) {
        return floor($diff / 3600) . ' hours ago';
    } elseif ($diff < 2592000) {
        return floor($diff / 86400) . ' days ago';
    } elseif ($diff < 31536000) {
        return floor($diff / 2592000) . ' months ago';
    } else {
        return floor($diff / 31536000) . ' years ago';
    }
}

function uploadFile($file, $destinationDir, $allowedTypes = []) {
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new RuntimeException('Invalid file parameters');
    }
    
    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new RuntimeException('File size too large');
        default:
            throw new RuntimeException('Unknown upload error');
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        throw new RuntimeException('File size exceeds maximum limit');
    }
    
    if (!empty($allowedTypes) && !in_array($file['type'], $allowedTypes)) {
        throw new RuntimeException('Invalid file type');
    }
    
    if (!is_dir($destinationDir)) {
        mkdir($destinationDir, 0755, true);
    }
    
    $filename = uniqid() . '_' . basename($file['name']);
    $destination = $destinationDir . '/' . $filename;
    
    if (!move_uploaded_file($file['tmp_name'], $destination)) {
        throw new RuntimeException('Failed to move uploaded file');
    }
    
    return $filename;
}

function generateThumbnail($videoPath, $thumbnailPath, $time = 1) {
    $command = FFMPEG_PATH . " -i " . escapeshellarg($videoPath) . 
               " -ss " . $time . 
               " -vframes 1 " . escapeshellarg($thumbnailPath) . 
               " 2>&1";
    
    exec($command, $output, $returnCode);
    
    if ($returnCode !== 0) {
        throw new RuntimeException('Failed to generate thumbnail');
    }
    
    return true;
}

function getVideoDuration($videoPath) {
    $command = FFMPEG_PATH . " -i " . escapeshellarg($videoPath) . " 2>&1";
    
    exec($command, $output);
    
    foreach ($output as $line) {
        if (preg_match('/Duration: (\d+):(\d+):(\d+\.\d+)/', $line, $matches)) {
            $hours = (int)$matches[1];
            $minutes = (int)$matches[2];
            $seconds = (float)$matches[3];
            return $hours * 3600 + $minutes * 60 + $seconds;
        }
    }
    
    return 0;
}

function processVideo($videoPath, $outputDir, $videoId) {
    $qualities = json_decode(VIDEO_QUALITIES, true);
    
    foreach ($qualities as $quality) {
        $outputFile = $outputDir . '/' . $videoId . '_' . $quality['quality'] . '.mp4';
        
        $command = FFMPEG_PATH . " -i " . escapeshellarg($videoPath) . 
                   " -vf scale=" . $quality['width'] . ":" . $quality['height'] . 
                   " -c:v libx264 -c:a aac -b:a 128k " . escapeshellarg($outputFile) . 
                   " 2>&1";
        
        exec($command, $output, $returnCode);
        
        if ($returnCode === 0) {
            // Save quality info to database
            global $pdo;
            $stmt = $pdo->prepare("
                INSERT INTO video_qualities (video_id, quality, file_path, file_size) 
                VALUES (?, ?, ?, ?)
            ");
            $stmt->execute([$videoId, $quality['quality'], $outputFile, filesize($outputFile)]);
        }
    }
    
    // Update video status to completed
    global $pdo;
    $stmt = $pdo->prepare("
        UPDATE videos 
        SET processing_status = 'completed' 
        WHERE id = ?
    ");
    $stmt->execute([$videoId]);
}
?>

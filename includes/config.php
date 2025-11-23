<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_NAME', 'youtube_clone');
define('DB_USER', 'root');
define('DB_PASS', '');

// Site configuration
define('SITE_URL', 'http://localhost/youtube-clone-php');
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 100 * 1024 * 1024); // 100MB

// Video processing settings
define('FFMPEG_PATH', 'ffmpeg'); // Path to FFmpeg executable
define('VIDEO_QUALITIES', json_encode([
    ['quality' => '360p', 'width' => 640, 'height' => 360],
    ['quality' => '480p', 'width' => 854, 'height' => 480],
    ['quality' => '720p', 'width' => 1280, 'height' => 720],
    ['quality' => '1080p', 'width' => 1920, 'height' => 1080]
]));

// Session configuration
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Set to 1 if using HTTPS

// Error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Timezone
date_default_timezone_set('UTC');
?>

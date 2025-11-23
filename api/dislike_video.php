<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

// Get POST data
$data = json_decode(file_get_contents('php://input'), true);
$videoId = $data['video_id'] ?? 0;

if (!$videoId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Video ID required']);
    exit;
}

try {
    $result = dislikeVideo($pdo, $_SESSION['user_id'], $videoId);
    
    // Get updated counts
    $video = getVideoById($pdo, $videoId);
    
    echo json_encode([
        'success' => true,
        'action' => $result['action'],
        'likes' => $video['likes'],
        'dislikes' => $video['dislikes'],
        'user_liked' => false,
        'user_disliked' => $result['action'] === 'disliked' || $result['action'] === 'undisliked'
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>

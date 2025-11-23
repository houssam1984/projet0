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
$text = trim($data['text'] ?? '');

if (!$videoId || empty($text)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Video ID and comment text required']);
    exit;
}

try {
    // Add comment
    if (addComment($pdo, $_SESSION['user_id'], $videoId, $text)) {
        // Get the comment with user info
        $stmt = $pdo->prepare("
            SELECT c.*, u.username, u.profile_picture 
            FROM comments c 
            JOIN users u ON c.user_id = u.id 
            WHERE c.video_id = ? AND c.user_id = ? 
            ORDER BY c.created_at DESC 
            LIMIT 1
        ");
        $stmt->execute([$videoId, $_SESSION['user_id']]);
        $comment = $stmt->fetch();
        
        echo json_encode([
            'success' => true,
            'comment' => [
                'id' => $comment['id'],
                'text' => $comment['text'],
                'username' => $comment['username'],
                'user_avatar' => $comment['profile_picture'],
                'created_at' => $comment['created_at'],
                'likes' => $comment['likes']
            ]
        ]);
    } else {
        throw new Exception('Failed to add comment');
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>

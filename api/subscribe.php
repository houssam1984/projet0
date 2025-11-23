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
$channelId = $data['user_id'] ?? 0;

if (!$channelId) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Channel ID required']);
    exit;
}

// Prevent self-subscription
if ($channelId == $_SESSION['user_id']) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Cannot subscribe to yourself']);
    exit;
}

try {
    $result = subscribe($pdo, $_SESSION['user_id'], $channelId);
    
    // Get updated subscriber count
    $user = getUserById($pdo, $channelId);
    
    echo json_encode([
        'success' => true,
        'is_subscribed' => $result['subscribed'],
        'subscribers' => $user['subscribers']
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error']);
}
?>

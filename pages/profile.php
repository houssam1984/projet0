<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_GET['id'] ?? $_SESSION['user_id'];
$user = getUserById($pdo, $userId);
$videos = getVideosByUser($pdo, $userId);
$isSubscribed = false;

if ($user && $userId != $_SESSION['user_id']) {
    $isSubscribed = isSubscribed($pdo, $_SESSION['user_id'], $userId);
}

if (!$user) {
    header('Location: ../index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($user['username']); ?> - YouTube Clone</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <div class="nav-left">
                <div class="logo">
                    <i class="fab fa-youtube"></i>
                    <span>YouTube</span>
                </div>
            </div>
            
            <div class="nav-center">
                <div class="search-bar">
                    <input type="text" placeholder="Search">
                    <button>
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            
            <div class="nav-right">
                <div class="user-menu">
                    <img src="../assets/images/default-avatar.png" alt="User" class="user-avatar">
                    <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <div class="dropdown">
                        <a href="upload.php">Upload</a>
                        <a href="profile.php">My Channel</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <main class="content-full">
            <div class="profile-page">
                <!-- Channel Header -->
                <div class="channel-header">
                    <div class="channel-banner">
                        <img src="../assets/images/default-banner.png" alt="Channel Banner">
                    </div>
                    
                    <div class="channel-info">
                        <div class="channel-avatar-large">
                            <img src="../assets/images/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Channel">
                        </div>
                        
                        <div class="channel-details">
                            <h1 class="channel-name"><?php echo htmlspecialchars($user['username']); ?></h1>
                            <p class="channel-stats">
                                <span id="subscribers-<?php echo $user['id']; ?>"><?php echo number_format($user['subscribers']); ?></span> subscribers • 
                                <?php echo count($videos); ?> videos
                            </p>
                            <p class="channel-joined">Joined <?php echo date('F j, Y', strtotime($user['created_at'])); ?></p>
                        </div>
                        
                        <?php if ($userId != $_SESSION['user_id']): ?>
                            <button class="btn-subscribe" id="subscribe-<?php echo $user['id']; ?>" 
                                    onclick="subscribe(<?php echo $user['id']; ?>)"
                                    class="<?php echo $isSubscribed ? 'subscribed' : ''; ?>">
                                <?php echo $isSubscribed ? 'Subscribed' : 'Subscribe'; ?>
                            </button>
                        <?php else: ?>
                            <button class="btn-edit-profile">
                                <i class="fas fa-edit"></i>
                                Customize Channel
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Channel Navigation -->
                <div class="channel-nav">
                    <a href="#" class="nav-item active">Home</a>
                    <a href="#" class="nav-item">Videos</a>
                    <a href="#" class="nav-item">Playlists</a>
                    <a href="#" class="nav-item">Community</a>
                    <a href="#" class="nav-item">Channels</a>
                    <a href="#" class="nav-item">About</a>
                </div>
                
                <!-- Channel Content -->
                <div class="channel-content">
                    <div class="content-header">
                        <h2><?php echo $userId == $_SESSION['user_id'] ? 'Your' : htmlspecialchars($user['username']) . "'s"; ?> Videos</h2>
                    </div>
                    
                    <?php if (empty($videos)): ?>
                        <div class="no-videos-message">
                            <h3>No videos yet</h3>
                            <p><?php echo $userId == $_SESSION['user_id'] ? 'Upload your first video to get started!' : 'This channel hasn\'t uploaded any videos yet.'; ?></p>
                            <?php if ($userId == $_SESSION['user_id']): ?>
                                <a href="upload.php" class="btn-primary">
                                    <i class="fas fa-upload"></i>
                                    Upload Video
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="video-grid">
                            <?php foreach ($videos as $video): ?>
                                <div class="video-card" onclick="watchVideo(<?php echo $video['id']; ?>)">
                                    <div class="video-thumbnail">
                                        <img src="<?php echo htmlspecialchars($video['thumbnail_path']); ?>" alt="<?php echo htmlspecialchars($video['title']); ?>">
                                        <span class="video-duration"><?php echo formatDuration($video['duration']); ?></span>
                                    </div>
                                    <div class="video-info">
                                        <div class="channel-avatar">
                                            <img src="../assets/images/<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Channel">
                                        </div>
                                        <div class="video-details">
                                            <h3 class="video-title"><?php echo htmlspecialchars($video['title']); ?></h3>
                                            <p class="video-stats">
                                                <?php echo formatViews($video['views']); ?> views • 
                                                <?php echo timeAgo($video['created_at']); ?>
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    
    <style>
        .content-full {
            margin-left: 0;
            padding: 0;
        }
        
        .channel-header {
            background-color: #0f0f0f;
        }
        
        .channel-banner {
            width: 100%;
            height: 200px;
            overflow: hidden;
        }
        
        .channel-banner img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .channel-info {
            display: flex;
            align-items: center;
            gap: 24px;
            padding: 24px;
            background-color: #181818;
        }
        
        .channel-avatar-large {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            overflow: hidden;
            flex-shrink: 0;
            border: 4px solid #0f0f0f;
        }
        
        .channel-avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .channel-details {
            flex: 1;
        }
        
        .channel-name {
            color: #f1f1f1;
            font-size: 24px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        
        .channel-stats {
            color: #aaaaaa;
            font-size: 14px;
            margin-bottom: 4px;
        }
        
        .channel-joined {
            color: #aaaaaa;
            font-size: 14px;
        }
        
        .btn-subscribe {
            padding: 10px 24px;
            background-color: #ff0000;
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .btn-subscribe:hover {
            background-color: #cc0000;
        }
        
        .btn-subscribe.subscribed {
            background-color: transparent;
            border: 1px solid #666;
            color: #f1f1f1;
        }
        
        .btn-subscribe.subscribed:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .btn-edit-profile {
            padding: 10px 24px;
            background-color: transparent;
            color: #f1f1f1;
            border: 1px solid #666;
            border-radius: 20px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s;
        }
        
        .btn-edit-profile:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .channel-nav {
            display: flex;
            align-items: center;
            padding: 0 24px;
            background-color: #181818;
            border-bottom: 1px solid #303030;
        }
        
        .nav-item {
            padding: 12px 16px;
            color: #f1f1f1;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            position: relative;
            transition: color 0.2s;
        }
        
        .nav-item:hover {
            color: #aaa;
        }
        
        .nav-item.active {
            color: #f1f1f1;
        }
        
        .nav-item.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 2px;
            background-color: #f1f1f1;
        }
        
        .channel-content {
            padding: 24px;
        }
        
        .content-header {
            margin-bottom: 24px;
        }
        
        .content-header h2 {
            color: #f1f1f1;
            font-size: 20px;
        }
        
        .no-videos-message {
            text-align: center;
            padding: 60px 20px;
            color: #aaaaaa;
        }
        
        .no-videos-message h3 {
            font-size: 24px;
            margin-bottom: 12px;
            color: #f1f1f1;
        }
        
        .no-videos-message p {
            font-size: 16px;
            margin-bottom: 24px;
        }
        
        .btn-primary {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background-color: #3ea6ff;
            color: white;
            text-decoration: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 500;
            transition: background-color 0.2s;
        }
        
        .btn-primary:hover {
            background-color: #2980b9;
        }
        
        @media (max-width: 768px) {
            .channel-info {
                flex-direction: column;
                text-align: center;
                gap: 16px;
            }
            
            .channel-nav {
                overflow-x: auto;
                white-space: nowrap;
            }
            
            .channel-content {
                padding: 16px;
            }
        }
    </style>
</body>
</html>

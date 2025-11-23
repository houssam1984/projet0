<?php
session_start();
require_once '../includes/config.php';
require_once '../includes/database.php';
require_once '../includes/functions.php';

$videoId = $_GET['id'] ?? 0;
$video = null;
$comments = [];

if ($videoId) {
    $video = getVideoById($pdo, $videoId);
    if ($video) {
        // Increment views
        incrementViews($pdo, $videoId);
        
        // Get comments
        $comments = getComments($pdo, $videoId);
    }
}

if (!$video) {
    header('Location: ../index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($video['title']); ?> - YouTube Clone</title>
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
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <img src="../assets/images/default-avatar.png" alt="User" class="user-avatar">
                        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <div class="dropdown">
                            <a href="upload.php">Upload</a>
                            <a href="profile.php">My Channel</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <button onclick="window.location.href='login.php'" class="btn-login">Sign In</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <main class="content-full">
            <div class="video-page">
                <div class="video-player-section">
                    <div class="video-player-container">
                        <video id="videoPlayer" controls class="video-player" poster="<?php echo htmlspecialchars($video['thumbnail_path']); ?>">
                            <source src="<?php echo htmlspecialchars($video['video_path']); ?>" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                    </div>
                    
                    <div class="video-info">
                        <h1 class="video-title"><?php echo htmlspecialchars($video['title']); ?></h1>
                        
                        <div class="video-stats">
                            <span class="views"><?php echo formatViews($video['views']); ?></span>
                            <span class="upload-date"><?php echo timeAgo($video['created_at']); ?></span>
                        </div>
                        
                        <div class="video-actions">
                            <div class="like-dislike-buttons">
                                <button class="btn-like" id="like-<?php echo $video['id']; ?>" onclick="likeVideo(<?php echo $video['id']; ?>)">
                                    <i class="fas fa-thumbs-up"></i>
                                    <span id="like-count-<?php echo $video['id']; ?>"><?php echo $video['likes']; ?></span>
                                </button>
                                <button class="btn-dislike" id="dislike-<?php echo $video['id']; ?>" onclick="dislikeVideo(<?php echo $video['id']; ?>)">
                                    <i class="fas fa-thumbs-down"></i>
                                    <span id="dislike-count-<?php echo $video['id']; ?>"><?php echo $video['dislikes']; ?></span>
                                </button>
                            </div>
                            
                            <button class="btn-share">
                                <i class="fas fa-share"></i>
                                Share
                            </button>
                            
                            <button class="btn-save">
                                <i class="fas fa-bookmark"></i>
                                Save
                            </button>
                        </div>
                        
                        <div class="video-description">
                            <p><?php echo nl2br(htmlspecialchars($video['description'])); ?></p>
                            
                            <?php if ($video['tags']): ?>
                                <div class="video-tags">
                                    <?php foreach (explode(',', $video['tags']) as $tag): ?>
                                        <span class="tag"><?php echo htmlspecialchars(trim($tag)); ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="comments-section">
                    <h3><?php echo count($comments); ?> Comments</h3>
                    
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <div class="comment-form">
                            <img src="../assets/images/default-avatar.png" alt="User" class="user-avatar">
                            <div class="comment-input-container">
                                <textarea id="commentInput" placeholder="Add a comment..." rows="1"></textarea>
                                <button onclick="addComment(<?php echo $video['id']; ?>)" class="btn-comment">Comment</button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="comment-login-prompt">
                            <p>Sign in to add comments</p>
                            <button onclick="window.location.href='login.php'" class="btn-login">Sign In</button>
                        </div>
                    <?php endif; ?>
                    
                    <div class="comments-list">
                        <?php foreach ($comments as $comment): ?>
                            <div class="comment">
                                <img src="../assets/images/default-avatar.png" alt="User" class="comment-avatar">
                                <div class="comment-content">
                                    <div class="comment-header">
                                        <span class="comment-username"><?php echo htmlspecialchars($comment['username']); ?></span>
                                        <span class="comment-time"><?php echo timeAgo($comment['created_at']); ?></span>
                                    </div>
                                    <div class="comment-text"><?php echo htmlspecialchars($comment['text']); ?></div>
                                    <div class="comment-actions">
                                        <button class="comment-like-btn" onclick="likeComment(<?php echo $comment['id']; ?>)">
                                            <i class="fas fa-thumbs-up"></i> <?php echo $comment['likes']; ?>
                                        </button>
                                        <button class="comment-reply-btn">Reply</button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
                
                <div class="related-videos">
                    <h3>Related Videos</h3>
                    <div class="related-video-list">
                        <?php
                        // Get related videos (simplified - just get recent videos)
                        $relatedVideos = getVideos($pdo, 10);
                        foreach ($relatedVideos as $relatedVideo):
                            if ($relatedVideo['id'] != $video['id']):
                        ?>
                            <div class="related-video-card" onclick="window.location.href='watch.php?id=<?php echo $relatedVideo['id']; ?>'">
                                <div class="related-thumbnail">
                                    <img src="<?php echo htmlspecialchars($relatedVideo['thumbnail_path']); ?>" alt="<?php echo htmlspecialchars($relatedVideo['title']); ?>">
                                    <span class="video-duration"><?php echo formatDuration($relatedVideo['duration']); ?></span>
                                </div>
                                <div class="related-info">
                                    <h4 class="related-title"><?php echo htmlspecialchars($relatedVideo['title']); ?></h4>
                                    <p class="related-channel"><?php echo htmlspecialchars($relatedVideo['username']); ?></p>
                                    <p class="related-stats"><?php echo formatViews($relatedVideo['views']); ?> • <?php echo timeAgo($relatedVideo['created_at']); ?></p>
                                </div>
                            </div>
                        <?php 
                            endif;
                        endforeach; 
                        ?>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="../assets/js/main.js"></script>
    
    <style>
        .content-full {
            margin-left: 0;
            padding: 20px;
        }
        
        .video-page {
            display: grid;
            grid-template-columns: 1fr 400px;
            gap: 24px;
        }
        
        .video-player-section {
            margin-bottom: 24px;
        }
        
        .video-player-container {
            position: relative;
            width: 100%;
            padding-bottom: 56.25%;
            background-color: #000;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 16px;
        }
        
        .video-player {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border-radius: 12px;
        }
        
        .video-title {
            color: #f1f1f1;
            font-size: 20px;
            font-weight: 500;
            margin-bottom: 8px;
            line-height: 1.4;
        }
        
        .video-stats {
            color: #aaaaaa;
            font-size: 14px;
            margin-bottom: 12px;
        }
        
        .video-actions {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid #303030;
        }
        
        .like-dislike-buttons {
            display: flex;
            align-items: center;
            border: 1px solid #303030;
            border-radius: 18px;
            overflow: hidden;
        }
        
        .btn-like, .btn-dislike {
            padding: 8px 16px;
            background: none;
            border: none;
            color: #f1f1f1;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background-color 0.2s;
        }
        
        .btn-like:hover, .btn-dislike:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .btn-like.active {
            color: #3ea6ff;
        }
        
        .btn-dislike.active {
            color: #ff0000;
        }
        
        .btn-share, .btn-save {
            padding: 8px 16px;
            background: none;
            border: 1px solid #303030;
            border-radius: 18px;
            color: #f1f1f1;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s;
        }
        
        .btn-share:hover, .btn-save:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .video-description {
            background-color: #272727;
            padding: 16px;
            border-radius: 12px;
            margin-top: 16px;
        }
        
        .video-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 12px;
        }
        
        .tag {
            background-color: #383838;
            color: #f1f1f1;
            padding: 4px 12px;
            border-radius: 16px;
            font-size: 12px;
        }
        
        .comments-section {
            margin-top: 24px;
        }
        
        .comments-section h3 {
            color: #f1f1f1;
            margin-bottom: 16px;
        }
        
        .comment-form {
            display: flex;
            gap: 12px;
            margin-bottom: 24px;
        }
        
        .comment-input-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .comment-input-container textarea {
            background-color: transparent;
            border: none;
            border-bottom: 1px solid #303030;
            color: #f1f1f1;
            padding: 8px 0;
            resize: none;
            outline: none;
            font-family: inherit;
            font-size: 14px;
        }
        
        .comment-input-container textarea:focus {
            border-bottom-color: #3ea6ff;
        }
        
        .btn-comment {
            align-self: flex-end;
            padding: 6px 16px;
            background-color: #3ea6ff;
            color: white;
            border: none;
            border-radius: 18px;
            cursor: pointer;
            font-size: 14px;
            transition: background-color 0.2s;
        }
        
        .btn-comment:hover {
            background-color: #2980b9;
        }
        
        .comment-login-prompt {
            text-align: center;
            padding: 20px;
            background-color: #272727;
            border-radius: 12px;
            margin-bottom: 24px;
        }
        
        .comments-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }
        
        .comment {
            display: flex;
            gap: 12px;
        }
        
        .comment-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            flex-shrink: 0;
        }
        
        .comment-content {
            flex: 1;
        }
        
        .comment-header {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }
        
        .comment-username {
            color: #f1f1f1;
            font-weight: 500;
            font-size: 13px;
        }
        
        .comment-time {
            color: #aaaaaa;
            font-size: 12px;
        }
        
        .comment-text {
            color: #f1f1f1;
            font-size: 14px;
            line-height: 1.6;
            margin-bottom: 8px;
        }
        
        .comment-actions {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .comment-like-btn, .comment-reply-btn {
            background: none;
            border: none;
            color: #aaaaaa;
            cursor: pointer;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 4px;
            transition: color 0.2s;
        }
        
        .comment-like-btn:hover, .comment-reply-btn:hover {
            color: #f1f1f1;
        }
        
        .related-videos {
            position: sticky;
            top: 80px;
        }
        
        .related-videos h3 {
            color: #f1f1f1;
            margin-bottom: 16px;
        }
        
        .related-video-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        
        .related-video-card {
            display: flex;
            gap: 8px;
            cursor: pointer;
            padding: 4px;
            border-radius: 4px;
            transition: background-color 0.2s;
        }
        
        .related-video-card:hover {
            background-color: rgba(255, 255, 255, 0.05);
        }
        
        .related-thumbnail {
            position: relative;
            width: 168px;
            height: 94px;
            flex-shrink: 0;
            border-radius: 8px;
            overflow: hidden;
        }
        
        .related-thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        
        .related-thumbnail .video-duration {
            position: absolute;
            bottom: 4px;
            right: 4px;
            background-color: rgba(0, 0, 0, 0.8);
            color: white;
            padding: 1px 4px;
            border-radius: 2px;
            font-size: 11px;
            font-weight: 500;
        }
        
        .related-info {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        
        .related-title {
            color: #f1f1f1;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            text-overflow: ellipsis;
            line-height: 1.3;
        }
        
        .related-channel {
            color: #aaaaaa;
            font-size: 12px;
            margin-bottom: 2px;
        }
        
        .related-stats {
            color: #aaaaaa;
            font-size: 12px;
        }
        
        @media (max-width: 1024px) {
            .video-page {
                grid-template-columns: 1fr;
            }
            
            .related-videos {
                position: static;
            }
            
            .related-video-list {
                display: grid;
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
                gap: 16px;
            }
            
            .related-video-card {
                flex-direction: column;
            }
            
            .related-thumbnail {
                width: 100%;
                height: auto;
                aspect-ratio: 16/9;
            }
        }
    </style>
</body>
</html>

<?php
session_start();
require_once 'includes/config.php';
require_once 'includes/functions.php';
require_once 'includes/database.php';

// Get videos from database
$videos = getVideos($pdo);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>YouTube Clone</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <!-- Navigation -->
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
                    <input type="text" id="searchInput" placeholder="Search">
                    <button onclick="performSearch()">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
            
            <div class="nav-right">
                <?php if (isset($_SESSION['user_id'])): ?>
                    <div class="user-menu">
                        <img src="assets/images/default-avatar.png" alt="User" class="user-avatar">
                        <span><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                        <div class="dropdown">
                            <a href="upload.php">Upload</a>
                            <a href="profile.php">My Channel</a>
                            <a href="logout.php">Logout</a>
                        </div>
                    </div>
                <?php else: ?>
                    <button onclick="showLoginModal()" class="btn-login">Sign In</button>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="main-container">
        <aside class="sidebar">
            <div class="sidebar-section">
                <a href="index.php" class="sidebar-item active">
                    <i class="fas fa-home"></i>
                    <span>Home</span>
                </a>
                <a href="#" class="sidebar-item">
                    <i class="fas fa-fire"></i>
                    <span>Trending</span>
                </a>
                <a href="#" class="sidebar-item">
                    <i class="fas fa-play-circle"></i>
                    <span>Subscriptions</span>
                </a>
            </div>
            
            <div class="sidebar-section">
                <h3>LIBRARY</h3>
                <a href="#" class="sidebar-item">
                    <i class="fas fa-history"></i>
                    <span>History</span>
                </a>
                <a href="#" class="sidebar-item">
                    <i class="fas fa-clock"></i>
                    <span>Watch later</span>
                </a>
                <a href="#" class="sidebar-item">
                    <i class="fas fa-thumbs-up"></i>
                    <span>Liked videos</span>
                </a>
            </div>
        </aside>

        <main class="content">
            <div class="video-grid">
                <?php if (empty($videos)): ?>
                    <div class="no-videos">
                        <h2>No videos found</h2>
                        <p>Be the first to upload a video!</p>
                        <?php if (isset($_SESSION['user_id'])): ?>
                            <a href="upload.php" class="btn-primary">Upload Video</a>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <?php foreach ($videos as $video): ?>
                        <div class="video-card" onclick="watchVideo(<?php echo $video['id']; ?>)">
                            <div class="video-thumbnail">
                                <img src="<?php echo htmlspecialchars($video['thumbnail_path']); ?>" alt="<?php echo htmlspecialchars($video['title']); ?>">
                                <span class="video-duration"><?php echo formatDuration($video['duration']); ?></span>
                            </div>
                            <div class="video-info">
                                <div class="channel-avatar">
                                    <img src="assets/images/default-avatar.png" alt="Channel">
                                </div>
                                <div class="video-details">
                                    <h3 class="video-title"><?php echo htmlspecialchars($video['title']); ?></h3>
                                    <p class="channel-name"><?php echo htmlspecialchars($video['username']); ?></p>
                                    <p class="video-stats">
                                        <?php echo formatViews($video['views']); ?> views • 
                                        <?php echo timeAgo($video['created_at']); ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <!-- Login Modal -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeLoginModal()">&times;</span>
            <h2>Sign In</h2>
            <form id="loginForm" action="login.php" method="POST">
                <input type="email" name="email" placeholder="Email" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit" class="btn-primary">Sign In</button>
            </form>
            <p>Don't have an account? <a href="register.php">Sign Up</a></p>
        </div>
    </div>

    <script src="assets/js/main.js"></script>
</body>
</html>

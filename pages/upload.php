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

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $tags = trim($_POST['tags'] ?? '');
    $category = $_POST['category'] ?? 'other';
    
    if (empty($title) || empty($description)) {
        $error = 'Title and description are required';
    } elseif (!isset($_FILES['video']) || $_FILES['video']['error'] !== UPLOAD_ERR_OK) {
        $error = 'Please select a video file';
    } else {
        try {
            // Upload video file
            $videoFile = $_FILES['video'];
            $allowedTypes = ['video/mp4', 'video/avi', 'video/mov', 'video/wmv', 'video/flv'];
            $videoFilename = uploadFile($videoFile, UPLOAD_PATH . 'videos', $allowedTypes);
            $videoPath = UPLOAD_PATH . 'videos/' . $videoFilename;
            
            // Generate thumbnail
            $thumbnailFilename = uniqid() . '_thumb.jpg';
            $thumbnailPath = UPLOAD_PATH . 'thumbnails/' . $thumbnailFilename;
            
            // Create thumbnails directory if it doesn't exist
            if (!is_dir(UPLOAD_PATH . 'thumbnails')) {
                mkdir(UPLOAD_PATH . 'thumbnails', 0755, true);
            }
            
            generateThumbnail($videoPath, $thumbnailPath);
            
            // Get video duration
            $duration = getVideoDuration($videoPath);
            
            // Create video record
            $videoId = createVideo(
                $pdo, 
                $title, 
                $description, 
                'uploads/videos/' . $videoFilename,
                'uploads/thumbnails/' . $thumbnailFilename,
                $duration,
                $_SESSION['user_id'],
                $tags,
                $category
            );
            
            if ($videoId) {
                // Start video processing in background
                $outputDir = UPLOAD_PATH . 'processed/' . $videoId;
                if (!is_dir($outputDir)) {
                    mkdir($outputDir, 0755, true);
                }
                
                // For now, we'll process synchronously (in production, use background jobs)
                processVideo($videoPath, $outputDir, $videoId);
                
                $success = 'Video uploaded successfully!';
            } else {
                $error = 'Failed to save video information';
            }
            
        } catch (Exception $e) {
            $error = 'Upload failed: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Video - YouTube Clone</title>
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
                        <a href="../index.php">Home</a>
                        <a href="profile.php">My Channel</a>
                        <a href="logout.php">Logout</a>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <div class="main-container">
        <aside class="sidebar">
            <div class="sidebar-section">
                <a href="../index.php" class="sidebar-item">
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
            <div class="upload-container">
                <h1>Upload Video</h1>
                
                <?php if ($error): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success): ?>
                    <div class="success-message">
                        <?php echo htmlspecialchars($success); ?>
                        <br><br>
                        <a href="../index.php" class="btn-primary">Go to Home</a>
                    </div>
                <?php else: ?>
                    <form method="POST" enctype="multipart/form-data" class="upload-form">
                        <div class="upload-area" id="uploadArea">
                            <div class="upload-content">
                                <i class="fas fa-cloud-upload-alt"></i>
                                <h3>Drag and drop video file here</h3>
                                <p>or click to select file</p>
                                <p class="upload-hint">Supported formats: MP4, AVI, MOV, WMV, FLV</p>
                                <p class="upload-hint">Maximum file size: 100MB</p>
                            </div>
                            <input type="file" name="video" id="videoFile" accept="video/*" required>
                        </div>
                        
                        <div class="video-details">
                            <h3>Video Details</h3>
                            
                            <div class="form-group">
                                <label for="title">Title (required)</label>
                                <input type="text" id="title" name="title" required maxlength="100" 
                                       placeholder="Enter video title">
                            </div>
                            
                            <div class="form-group">
                                <label for="description">Description (required)</label>
                                <textarea id="description" name="description" required maxlength="5000" 
                                          placeholder="Tell viewers about your video" rows="6"></textarea>
                            </div>
                            
                            <div class="form-group">
                                <label for="tags">Tags</label>
                                <input type="text" id="tags" name="tags" 
                                       placeholder="Enter tags separated by commas">
                                <small>Enter tags separated by commas (e.g., music, gaming, tutorial)</small>
                            </div>
                            
                            <div class="form-group">
                                <label for="category">Category</label>
                                <select id="category" name="category">
                                    <option value="music">Music</option>
                                    <option value="gaming">Gaming</option>
                                    <option value="education">Education</option>
                                    <option value="entertainment">Entertainment</option>
                                    <option value="sports">Sports</option>
                                    <option value="news">News</option>
                                    <option value="technology">Technology</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            
                            <button type="submit" class="btn-primary upload-btn">
                                <i class="fas fa-upload"></i>
                                Upload Video
                            </button>
                        </div>
                    </form>
                <?php endif; ?>
            </div>
        </main>
    </div>

    <script>
        // Drag and drop functionality
        const uploadArea = document.getElementById('uploadArea');
        const videoFile = document.getElementById('videoFile');
        
        uploadArea.addEventListener('click', () => {
            videoFile.click();
        });
        
        uploadArea.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadArea.classList.add('dragover');
        });
        
        uploadArea.addEventListener('dragleave', () => {
            uploadArea.classList.remove('dragover');
        });
        
        uploadArea.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadArea.classList.remove('dragover');
            
            const files = e.dataTransfer.files;
            if (files.length > 0) {
                videoFile.files = files;
                updateUploadArea(files[0]);
            }
        });
        
        videoFile.addEventListener('change', (e) => {
            if (e.target.files.length > 0) {
                updateUploadArea(e.target.files[0]);
            }
        });
        
        function updateUploadArea(file) {
            const uploadContent = uploadArea.querySelector('.upload-content');
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            
            uploadContent.innerHTML = `
                <i class="fas fa-video"></i>
                <h3>${file.name}</h3>
                <p>File size: ${fileSize} MB</p>
                <p>Click to change file</p>
            `;
        }
    </script>
    
    <style>
        .upload-container {
            max-width: 800px;
            margin: 0 auto;
        }
        
        .upload-container h1 {
            color: #f1f1f1;
            margin-bottom: 30px;
        }
        
        .upload-area {
            border: 2px dashed #666;
            border-radius: 12px;
            padding: 60px 20px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 30px;
            position: relative;
        }
        
        .upload-area:hover,
        .upload-area.dragover {
            border-color: #3ea6ff;
            background-color: rgba(62, 166, 255, 0.05);
        }
        
        .upload-content i {
            font-size: 48px;
            color: #666;
            margin-bottom: 20px;
        }
        
        .upload-content h3 {
            color: #f1f1f1;
            margin-bottom: 10px;
        }
        
        .upload-content p {
            color: #aaaaaa;
            margin-bottom: 5px;
        }
        
        .upload-hint {
            font-size: 12px !important;
            color: #666 !important;
        }
        
        #videoFile {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
        }
        
        .video-details {
            background-color: #272727;
            padding: 30px;
            border-radius: 12px;
        }
        
        .video-details h3 {
            color: #f1f1f1;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            color: #f1f1f1;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #303030;
            background-color: #121212;
            color: #f1f1f1;
            border-radius: 4px;
            font-size: 16px;
            transition: border-color 0.2s;
        }
        
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3ea6ff;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 120px;
        }
        
        .form-group small {
            display: block;
            margin-top: 5px;
            color: #666;
            font-size: 12px;
        }
        
        .upload-btn {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 12px 24px;
            background-color: #3ea6ff;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: background-color 0.2s;
        }
        
        .upload-btn:hover {
            background-color: #2980b9;
        }
        
        .error-message {
            background-color: #ff4444;
            color: white;
            padding: 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success-message {
            background-color: #4caf50;
            color: white;
            padding: 16px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
        
        .success-message a {
            color: white;
            text-decoration: none;
            font-weight: bold;
        }
        
        .success-message a:hover {
            text-decoration: underline;
        }
    </style>
</body>
</html>

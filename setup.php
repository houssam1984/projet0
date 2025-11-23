<?php
require_once 'includes/config.php';
require_once 'includes/database.php';

echo "<h1>YouTube Clone Database Setup</h1>";

try {
    // Initialize database tables
    initializeDatabase($pdo);
    
    echo "<p style='color: green;'>✓ Database tables created successfully!</p>";
    
    // Create default directories
    $directories = [
        'uploads/videos',
        'uploads/thumbnails',
        'uploads/processed',
        'assets/images'
    ];
    
    foreach ($directories as $dir) {
        if (!is_dir($dir)) {
            mkdir($dir, 0755, true);
            echo "<p style='color: green;'>✓ Created directory: $dir</p>";
        } else {
            echo "<p style='color: blue;'>ℹ Directory already exists: $dir</p>";
        }
    }
    
    // Create default images
    $defaultAvatar = 'assets/images/default-avatar.png';
    $defaultBanner = 'assets/images/default-banner.png';
    
    if (!file_exists($defaultAvatar)) {
        // Create a simple placeholder image
        $img = imagecreatetruecolor(100, 100);
        $bg = imagecolorallocate($img, 200, 200, 200);
        imagefill($img, 0, 0, $bg);
        imagepng($img, $defaultAvatar);
        imagedestroy($img);
        echo "<p style='color: green;'>✓ Created default avatar image</p>";
    }
    
    if (!file_exists($defaultBanner)) {
        // Create a simple banner image
        $img = imagecreatetruecolor(1200, 200);
        $bg = imagecolorallocate($img, 50, 50, 50);
        imagefill($img, 0, 0, $bg);
        imagepng($img, $defaultBanner);
        imagedestroy($img);
        echo "<p style='color: green;'>✓ Created default banner image</p>";
    }
    
    echo "<h2>Setup Complete!</h2>";
    echo "<p><a href='index.php'>Go to YouTube Clone</a></p>";
    
} catch (Exception $e) {
    echo "<p style='color: red;'>✗ Error: " . $e->getMessage() . "</p>";
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    max-width: 800px;
    margin: 50px auto;
    padding: 20px;
    background-color: #f5f5f5;
}
h1 {
    color: #333;
}
h2 {
    color: #333;
    margin-top: 30px;
}
p {
    margin: 10px 0;
    padding: 10px;
    border-radius: 4px;
}
a {
    color: #007bff;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
</style>

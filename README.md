# YouTube Clone - PHP/HTML/CSS/MySQL Version

A YouTube clone built with PHP, HTML, CSS, JavaScript, and MySQL. This version is simpler to set up and doesn't require Node.js or complex build tools.

## Features

- ✅ User Authentication (Register/Login)
- ✅ Video Upload with Progress Tracking
- ✅ Video Processing with Multiple Qualities (360p, 480p, 720p, 1080p)
- ✅ Video Streaming with Adaptive Quality
- ✅ Video Thumbnails Generation
- ✅ Like/Dislike Videos
- ✅ Comments System
- ✅ User Subscriptions
- ✅ Search Functionality
- ✅ User Profiles
- ✅ YouTube-like Dark Theme UI
- ✅ Responsive Design

## Tech Stack

- **Backend**: PHP 7.4+
- **Database**: MySQL/MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (Vanilla)
- **Video Processing**: FFmpeg
- **Styling**: Custom CSS with YouTube-like design
- **Icons**: Font Awesome

## Requirements

- PHP 7.4 or higher
- MySQL/MariaDB
- Apache/Nginx web server
- FFmpeg (for video processing)
- GD extension (for image generation)

## Installation

### 1. Database Setup

Create a MySQL database named `youtube_clone`:

```sql
CREATE DATABASE youtube_clone;
```

### 2. Configuration

Edit `includes/config.php` and update your database credentials:

```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'youtube_clone');
define('DB_USER', 'your_db_username');
define('DB_PASS', 'your_db_password');
```

### 3. File Permissions

Make sure the following directories are writable:

```
uploads/
uploads/videos/
uploads/thumbnails/
uploads/processed/
```

### 4. FFmpeg Installation

#### Windows:
1. Download FFmpeg from https://ffmpeg.org/download.html
2. Extract to `C:\ffmpeg`
3. Add `C:\ffmpeg\bin` to your system PATH
4. Update `FFMPEG_PATH` in `includes/config.php` to `'C:\\ffmpeg\\bin\\ffmpeg.exe'`

#### Linux (Ubuntu/Debian):
```bash
sudo apt update
sudo apt install ffmpeg
```

#### macOS:
```bash
brew install ffmpeg
```

### 5. Web Server Setup

#### Apache:
Place the files in your web root (e.g., `/var/www/html/youtube-clone/`)

#### Nginx:
Configure your server to point to the project directory

### 6. Run Setup Script

Visit `http://localhost/youtube-clone/setup.php` in your browser to:
- Create database tables
- Set up required directories
- Generate default images

## Usage

### Start the Application

1. Navigate to `http://localhost/youtube-clone/`
2. Register a new account or login
3. Upload videos, watch content, and interact with the community

### Main Features

1. **Home Page**: Browse all videos
2. **Upload**: Upload videos with titles, descriptions, and tags
3. **Watch Page**: Watch videos with comments and recommendations
4. **Search**: Find videos by title, description, or tags
5. **Profile**: View user channels and subscriptions
6. **Authentication**: Secure login system with session management

## File Structure

```
youtube-clone-php/
├── assets/
│   ├── css/
│   │   └── style.css              # Main stylesheet
│   ├── js/
│   │   └── main.js                # JavaScript functionality
│   └── images/
│       ├── default-avatar.png     # Default user avatar
│       └── default-banner.png     # Default channel banner
├── includes/
│   ├── config.php                 # Configuration settings
│   ├── database.php               # Database connection and setup
│   └── functions.php               # Helper functions
├── pages/
│   ├── login.php                  # Login page
│   ├── register.php               # Registration page
│   ├── upload.php                 # Video upload page
│   ├── watch.php                  # Video watch page
│   ├── profile.php                # User profile page
│   ├── search.php                 # Search results page
│   └── logout.php                 # Logout handler
├── api/
│   ├── like_video.php             # Like video API
│   ├── dislike_video.php          # Dislike video API
│   ├── add_comment.php            # Add comment API
│   └── subscribe.php              # Subscribe API
├── uploads/
│   ├── videos/                    # Uploaded video files
│   ├── thumbnails/                # Generated thumbnails
│   └── processed/                 # Processed video qualities
├── index.php                      # Home page
├── setup.php                      # Database setup script
└── README.md                      # This file
```

## Database Schema

The application creates the following tables:

- `users` - User accounts and profiles
- `videos` - Video metadata and information
- `video_qualities` - Different quality versions of videos
- `comments` - Video comments and replies
- `video_likes` - User likes/dislikes
- `subscriptions` - Channel subscriptions
- `watch_history` - User viewing history

## Video Processing

When a video is uploaded:

1. Original video is saved to `uploads/videos/`
2. Thumbnail is generated from the first frame
3. Video duration is calculated
4. Multiple quality versions are created (360p, 480p, 720p, 1080p)
5. Processed videos are stored in `uploads/processed/{video_id}/`

## Security Features

- Password hashing with PHP's `password_hash()`
- SQL injection prevention with prepared statements
- XSS protection with output escaping
- File upload validation
- Session-based authentication

## Performance Considerations

- Video processing runs synchronously (for simplicity)
- Consider implementing background job processing for production
- Database indexes on video titles and search fields
- Optimized video streaming with HTTP range requests

## Troubleshooting

### Common Issues

1. **FFmpeg not found**: Ensure FFmpeg is installed and the path is correct in `config.php`
2. **Upload fails**: Check directory permissions for `uploads/` folder
3. **Database connection error**: Verify database credentials in `config.php`
4. **Videos don't play**: Check file paths and ensure web server can access video files

### Error Logging

Enable PHP error logging in `config.php`:

```php
error_reporting(E_ALL);
ini_set('display_errors', 1);
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Test thoroughly
5. Submit a pull request

## License

This project is open source and available under the MIT License.

## Support

If you encounter any issues or have questions, feel free to open an issue on the repository.

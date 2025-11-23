// Modal functions
function showLoginModal() {
    document.getElementById('loginModal').style.display = 'block';
}

function closeLoginModal() {
    document.getElementById('loginModal').style.display = 'none';
}

// Close modal when clicking outside
window.onclick = function(event) {
    const modal = document.getElementById('loginModal');
    if (event.target == modal) {
        modal.style.display = 'none';
    }
}

// Search functionality
function performSearch() {
    const searchInput = document.getElementById('searchInput');
    const query = searchInput.value.trim();
    
    if (query) {
        window.location.href = `search.php?q=${encodeURIComponent(query)}`;
    }
}

// Handle Enter key in search
document.getElementById('searchInput').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') {
        performSearch();
    }
});

// Watch video
function watchVideo(videoId) {
    window.location.href = `watch.php?id=${videoId}`;
}

// Like/Dislike functionality
function likeVideo(videoId) {
    fetch('api/like_video.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ video_id: videoId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateLikeButtons(videoId, data.likes, data.dislikes, data.user_liked, data.user_disliked);
        }
    })
    .catch(error => console.error('Error:', error));
}

function dislikeVideo(videoId) {
    fetch('api/dislike_video.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ video_id: videoId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateLikeButtons(videoId, data.likes, data.dislikes, data.user_liked, data.user_disliked);
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateLikeButtons(videoId, likes, dislikes, userLiked, userDisliked) {
    const likeBtn = document.querySelector(`#like-${videoId}`);
    const dislikeBtn = document.querySelector(`#dislike-${videoId}`);
    const likeCount = document.querySelector(`#like-count-${videoId}`);
    const dislikeCount = document.querySelector(`#dislike-count-${videoId}`);
    
    if (likeBtn) {
        likeBtn.classList.toggle('active', userLiked);
        if (likeCount) likeCount.textContent = likes;
    }
    
    if (dislikeBtn) {
        dislikeBtn.classList.toggle('active', userDisliked);
        if (dislikeCount) dislikeCount.textContent = dislikes;
    }
}

// Comment functionality
function addComment(videoId) {
    const commentText = document.getElementById('comment-input').value.trim();
    
    if (!commentText) return;
    
    fetch('api/add_comment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ 
            video_id: videoId, 
            text: commentText 
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Add comment to the list
            const commentsList = document.querySelector('.comments-list');
            if (commentsList) {
                const commentHtml = createCommentHtml(data.comment);
                commentsList.insertAdjacentHTML('afterbegin', commentHtml);
            }
            // Clear input
            document.getElementById('comment-input').value = '';
        }
    })
    .catch(error => console.error('Error:', error));
}

function createCommentHtml(comment) {
    return `
        <div class="comment">
            <div class="comment-avatar">
                <img src="${comment.user_avatar || 'assets/images/default-avatar.png'}" alt="${comment.username}">
            </div>
            <div class="comment-content">
                <div class="comment-header">
                    <span class="comment-username">${comment.username}</span>
                    <span class="comment-time">${timeAgo(comment.created_at)}</span>
                </div>
                <div class="comment-text">${comment.text}</div>
                <div class="comment-actions">
                    <button class="comment-like-btn" onclick="likeComment(${comment.id})">
                        <i class="fas fa-thumbs-up"></i> ${comment.likes || 0}
                    </button>
                    <button class="comment-reply-btn" onclick="replyToComment(${comment.id})">
                        Reply
                    </button>
                </div>
            </div>
        </div>
    `;
}

// Subscribe functionality
function subscribe(userId) {
    fetch('api/subscribe.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ user_id: userId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            updateSubscribeButton(userId, data.is_subscribed, data.subscribers);
        }
    })
    .catch(error => console.error('Error:', error));
}

function updateSubscribeButton(userId, isSubscribed, subscribers) {
    const subscribeBtn = document.querySelector(`#subscribe-${userId}`);
    const subscriberCount = document.querySelector(`#subscribers-${userId}`);
    
    if (subscribeBtn) {
        subscribeBtn.textContent = isSubscribed ? 'Subscribed' : 'Subscribe';
        subscribeBtn.classList.toggle('subscribed', isSubscribed);
    }
    
    if (subscriberCount) {
        subscriberCount.textContent = formatSubscribers(subscribers);
    }
}

// Video quality detection
function detectConnectionSpeed() {
    if (navigator.connection) {
        const connection = navigator.connection;
        const effectiveType = connection.effectiveType;
        
        // Return recommended quality based on connection speed
        switch(effectiveType) {
            case 'slow-2g':
            case '2g':
                return '360p';
            case '3g':
                return '480p';
            case '4g':
                return '720p';
            default:
                return '1080p';
        }
    }
    
    // Fallback: check if user is on mobile
    if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
        return '480p';
    }
    
    return '1080p';
}

// Video player with adaptive quality
function initVideoPlayer(videoId, videoSources) {
    const video = document.getElementById('video-player');
    if (!video) return;
    
    const recommendedQuality = detectConnectionSpeed();
    
    // Set video source based on connection speed
    const source = videoSources.find(s => s.quality === recommendedQuality) || 
                   videoSources.find(s => s.quality === '480p') || 
                   videoSources[0];
    
    video.src = source.url;
    video.load();
}

// Time formatting functions
function timeAgo(dateString) {
    const date = new Date(dateString);
    const now = new Date();
    const seconds = Math.floor((now - date) / 1000);
    
    let interval = Math.floor(seconds / 31536000);
    if (interval > 1) return interval + " years ago";
    
    interval = Math.floor(seconds / 2592000);
    if (interval > 1) return interval + " months ago";
    
    interval = Math.floor(seconds / 86400);
    if (interval > 1) return interval + " days ago";
    
    interval = Math.floor(seconds / 3600);
    if (interval > 1) return interval + " hours ago";
    
    interval = Math.floor(seconds / 60);
    if (interval > 1) return interval + " minutes ago";
    
    return "just now";
}

function formatDuration(seconds) {
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    const secs = seconds % 60;
    
    if (hours > 0) {
        return `${hours}:${minutes.toString().padStart(2, '0')}:${secs.toString().padStart(2, '0')}`;
    }
    return `${minutes}:${secs.toString().padStart(2, '0')}`;
}

function formatViews(views) {
    if (views >= 1000000) {
        return (views / 1000000).toFixed(1) + 'M';
    } else if (views >= 1000) {
        return (views / 1000).toFixed(1) + 'K';
    }
    return views.toString();
}

function formatSubscribers(count) {
    if (count >= 1000000) {
        return (count / 1000000).toFixed(1) + 'M';
    } else if (count >= 1000) {
        return (count / 1000).toFixed(1) + 'K';
    }
    return count.toString();
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide modals on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            closeLoginModal();
        }
    });
    
    // Initialize video players if any
    const videoPlayers = document.querySelectorAll('.video-player');
    videoPlayers.forEach(player => {
        const videoId = player.dataset.videoId;
        const videoSources = JSON.parse(player.dataset.sources || '[]');
        initVideoPlayer(videoId, videoSources);
    });
});

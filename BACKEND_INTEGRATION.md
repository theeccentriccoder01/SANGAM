# SAA Connect - Backend Integration Guide

## Overview
This document outlines how the frontend is structured to easily integrate with backend APIs.

## Data Structures

### Posts Data Structure
Located in: `app/Data/DummyPosts.php`

```php
[
    'id' => 1,                    // Unique post identifier
    'user' => [
        'id' => 1,                // User ID
        'name' => 'User Name',    // Display name
        'headline' => 'Title',    // User headline/position
        'avatar' => '/path/img'   // Avatar image path
    ],
    'content' => 'Post text',     // Post content
    'image' => '/path/img',       // Optional post image
    'timestamp' => '2h',          // Human readable time
    'likes' => 24,                // Like count
    'comments' => 8,              // Comment count
    'shares' => 3,                // Share count
    'type' => 'image_post',       // Post type: 'image_post', 'text_post'
    'link_preview' => [           // Optional link preview
        'title' => 'Link Title',
        'description' => 'Link Description'
    ]
]
```

### User Suggestions Data Structure
Located in: `app/Data/DummySuggestions.php`

```php
[
    'id' => 21,                   // User ID
    'name' => 'User Name',        // Display name
    'title' => 'User Title',      // User title/position
    'avatar' => '/path/img',      // Avatar image path
    'mutual_connections' => 5     // Count of mutual connections
]
```

## Frontend JavaScript Integration Points

### Post Interactions
- **Double-tap like**: `handleDoubleTapLike()` - Gets post ID from `data-post-id`
- **Like button**: `handleLikeAction()` - Ready for API integration via `updateLikeStatus()`
- **Comment button**: `handleCommentAction()` - Post ID available
- **Share button**: `handleShareAction()` - Post ID available

### User Interactions
- **Connect button**: `handleConnectAction()` - Gets user ID from `data-user-id`
- **Profile preview**: User ID available from avatar `data-user-id`

### API Integration Methods (Ready to Implement)

```javascript
// Like/Unlike post
updateLikeStatus(postId, isLiked) {
    fetch(`/api/posts/${postId}/like`, {
        method: isLiked ? 'POST' : 'DELETE',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ post_id: postId })
    });
}

// Send connection request
sendConnectionRequest(userId) {
    fetch('/api/connections/request', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ user_id: userId })
    });
}

// Load user profile
loadProfileData(userId, modal) {
    fetch(`/api/users/${userId}/profile`)
        .then(response => response.json())
        .then(data => this.updateProfileModal(modal, data));
}

// Load feed posts
loadFeed() {
    fetch('/api/posts/feed')
        .then(response => response.json())
        .then(data => this.renderPosts(data));
}
```

## Required Backend APIs

### Posts API
- `GET /api/posts/feed` - Get user's feed posts
- `POST /api/posts` - Create new post
- `POST /api/posts/{id}/like` - Like a post
- `DELETE /api/posts/{id}/like` - Unlike a post
- `POST /api/posts/{id}/comment` - Add comment
- `POST /api/posts/{id}/share` - Share a post

### Users API
- `GET /api/users/{id}/profile` - Get user profile
- `GET /api/users/suggestions` - Get connection suggestions
- `POST /api/connections/request` - Send connection request
- `GET /api/connections` - Get user connections

### Real-time Features
- Consider WebSocket integration for:
  - Real-time notifications
  - Live comment updates
  - Connection status changes
  - Online status indicators

## Image Management

### Current Structure
- Avatars: `/public/images/avatars/`
- Post images: `/public/images/posts/`
- SVG format for scalability and fast loading

### Recommended Backend Integration
- Use cloud storage (AWS S3, Cloudinary, etc.)
- Implement image upload endpoints
- Add image optimization and resizing
- Consider CDN for better performance

## Authentication Integration

Currently uses dummy data. To integrate:

1. Replace dummy user data in views with actual user session data
2. Update routes to require authentication
3. Pass user context to frontend JavaScript
4. Implement logout functionality

## Performance Considerations

- Implement infinite scroll for posts feed
- Add image lazy loading (already implemented)
- Use pagination for large datasets
- Consider caching strategies for frequently accessed data
- Implement optimistic UI updates for better user experience

## Security Considerations

- Validate all user inputs
- Implement rate limiting for API endpoints
- Add CSRF protection
- Sanitize user-generated content
- Implement proper access controls

## Next Steps for Backend Integration

1. Create Laravel models for Users, Posts, Connections, etc.
2. Set up database migrations
3. Create API controllers with proper validation
4. Implement authentication middleware
5. Add real-time features with WebSockets or Server-Sent Events
6. Set up image upload and storage
7. Add comprehensive error handling
8. Implement proper logging and monitoring

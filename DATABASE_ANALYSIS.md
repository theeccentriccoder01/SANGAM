# SAA Connect - Database Analysis & Implementation Plan

## 🗄️ CURRENT DATABASE STATUS

### ✅ **READY TABLES**
1. **`users`** - ✅ Fully Enhanced
2. **`events`** - ✅ Ready

### ❌ **MISSING TABLES** (Critical for Social Features)
1. **`posts`** - Main content table
2. **`comments`** - Post comments
3. **`likes`** - Post/comment likes
4. **`follows`** - User connections
5. **`stories`** - Story features
6. **`notifications`** - User notifications
7. **`chats`** / **`messages`** - Messaging system
8. **`post_media`** - Media attachments

---

## 📊 CURRENT USER TABLE ANALYSIS

### ✅ **Available User Fields:**
- Basic: `id`, `name`, `email`, `profile_picture`, `bio`
- Academic: `course`, `year_of_graduation`, `degree`, `department`
- Professional: `company_name`, `job_title`, `industry_field`
- Social: `linkedin_url`, `github_url`, `twitter_url`
- Location: `location`, `current_city`, `address`
- Preferences: `willing_to_mentor`, `open_to_networking`, `looking_for_internships`

### ❌ **Missing Social Media Fields:**
- `cover_photo` - Profile cover image
- `followers_count` - Follower statistics  
- `following_count` - Following statistics
- `posts_count` - User posts count

---

## 🚨 CRITICAL MISSING TABLES

### 1. **POSTS Table**
```sql
CREATE TABLE posts (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    content TEXT,
    media_url VARCHAR(255) NULL,
    media_type ENUM('image', 'video', 'document') NULL,
    post_type ENUM('text', 'image', 'video', 'poll') DEFAULT 'text',
    likes_count INT UNSIGNED DEFAULT 0,
    comments_count INT UNSIGNED DEFAULT 0,
    shares_count INT UNSIGNED DEFAULT 0,
    is_pinned BOOLEAN DEFAULT FALSE,
    visibility ENUM('public', 'friends', 'private') DEFAULT 'public',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 2. **LIKES Table**
```sql
CREATE TABLE likes (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    likeable_id BIGINT UNSIGNED NOT NULL,
    likeable_type ENUM('post', 'comment') NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_like (user_id, likeable_id, likeable_type)
);
```

### 3. **COMMENTS Table**
```sql
CREATE TABLE comments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    post_id BIGINT UNSIGNED NOT NULL,
    parent_id BIGINT UNSIGNED NULL,
    content TEXT NOT NULL,
    likes_count INT UNSIGNED DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (post_id) REFERENCES posts(id) ON DELETE CASCADE,
    FOREIGN KEY (parent_id) REFERENCES comments(id) ON DELETE CASCADE
);
```

### 4. **FOLLOWS Table**
```sql
CREATE TABLE follows (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    follower_id BIGINT UNSIGNED NOT NULL,
    following_id BIGINT UNSIGNED NOT NULL,
    status ENUM('pending', 'accepted', 'blocked') DEFAULT 'accepted',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (follower_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (following_id) REFERENCES users(id) ON DELETE CASCADE,
    UNIQUE KEY unique_follow (follower_id, following_id)
);
```

### 5. **STORIES Table**
```sql
CREATE TABLE stories (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    media_url VARCHAR(255) NOT NULL,
    media_type ENUM('image', 'video') DEFAULT 'image',
    caption TEXT NULL,
    views_count INT UNSIGNED DEFAULT 0,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 6. **NOTIFICATIONS Table**
```sql
CREATE TABLE notifications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    type ENUM('like', 'comment', 'follow', 'mention', 'story_view') NOT NULL,
    notifiable_id BIGINT UNSIGNED NULL,
    notifiable_type VARCHAR(255) NULL,
    data JSON NULL,
    read_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

### 7. **MESSAGES Table**
```sql
CREATE TABLE messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    sender_id BIGINT UNSIGNED NOT NULL,
    receiver_id BIGINT UNSIGNED NOT NULL,
    message TEXT NOT NULL,
    media_url VARCHAR(255) NULL,
    is_read BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sender_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (receiver_id) REFERENCES users(id) ON DELETE CASCADE
);
```

---

## 💾 POST FEATURE IMPLEMENTATION WITH LARAVEL STORAGE

### Step 1: Create Missing Migrations
```bash
php artisan make:migration create_social_media_tables
```

### Step 2: Create Models
```bash
php artisan make:model Post
php artisan make:model Comment  
php artisan make:model Like
php artisan make:model Follow
php artisan make:model Story
php artisan make:model Notification
php artisan make:model Message
```

### Step 3: Post Controller Implementation
```php
<?php
namespace App\Http\Controllers;

class PostController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'content' => 'required_without:media|max:1000',
            'media' => 'nullable|file|mimes:jpg,jpeg,png,gif,mp4,mov|max:10240',
            'visibility' => 'in:public,friends,private'
        ]);

        $post = new Post();
        $post->user_id = auth()->id();
        $post->content = $request->content;
        $post->visibility = $request->visibility ?? 'public';

        // Handle media upload with Laravel Storage
        if ($request->hasFile('media')) {
            $file = $request->file('media');
            $path = $file->store('posts/media', 'public');
            $post->media_url = $path;
            $post->media_type = $file->getClientMimeType();
            $post->post_type = str_contains($file->getClientMimeType(), 'image') ? 'image' : 'video';
        }

        $post->save();

        return response()->json([
            'success' => true,
            'post' => $post->load('user')
        ]);
    }

    public function index()
    {
        $posts = Post::with(['user', 'comments.user', 'likes'])
            ->where('visibility', 'public')
            ->orWhere(function($query) {
                $query->where('user_id', auth()->id())
                      ->orWhereIn('user_id', auth()->user()->following()->pluck('following_id'));
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return response()->json($posts);
    }
}
```

### Step 4: Storage Configuration
In `config/filesystems.php`, ensure public disk is configured:
```php
'public' => [
    'driver' => 'local',
    'root' => storage_path('app/public'),
    'url' => env('APP_URL').'/storage',
    'visibility' => 'public',
],
```

### Step 5: Create Storage Link
```bash
php artisan storage:link
```

### Step 6: Frontend Integration
```javascript
// Post Creation Handler
async function createPost(formData) {
    try {
        const response = await fetch('/api/posts', {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        if (data.success) {
            // Add post to feed dynamically
            addPostToFeed(data.post);
        }
    } catch (error) {
        console.error('Error creating post:', error);
    }
}

// Like Handler
async function toggleLike(postId) {
    try {
        const response = await fetch(`/api/posts/${postId}/like`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            }
        });
        
        const data = await response.json();
        updateLikeUI(postId, data);
    } catch (error) {
        console.error('Error toggling like:', error);
    }
}
```

---

## 🚀 IMPLEMENTATION PRIORITIES

### Phase 1: Core Social Features (Week 1)
1. ✅ Create missing database tables
2. ✅ Implement Post model and controller
3. ✅ Basic post creation with media upload
4. ✅ Post feed with pagination

### Phase 2: Interactions (Week 2)  
1. ✅ Like system
2. ✅ Comment system
3. ✅ Follow/Connection system
4. ✅ Basic notifications

### Phase 3: Advanced Features (Week 3)
1. ✅ Story system
2. ✅ Real-time messaging
3. ✅ Advanced notifications
4. ✅ Search functionality

---

## 📝 NEXT STEPS

1. **Run the user enhancement migration** (already exists)
2. **Create comprehensive social media migration**
3. **Set up Laravel storage for media**
4. **Implement API routes for AJAX interactions**
5. **Connect frontend JavaScript to backend APIs**

The database foundation is partially ready, but needs critical social media tables to make your dashboard fully functional.

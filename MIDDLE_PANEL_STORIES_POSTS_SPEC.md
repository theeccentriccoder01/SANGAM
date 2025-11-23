# Middle Panel: Stories + Posts — Complete Design & Behavior Spec

This document captures the exact structure, styles, behaviors, and data contracts of the middle panel on the college dashboard, covering Stories and Posts. It is intended to be used as a prompt or blueprint to recreate an identical look and interaction model.

## Scope
- Stories strip (including the Create card)
- Feed posts (header, content, media, actions, comments preview)
- DOM hooks required by CSS and JavaScript
- Data mapping from backend

---

## 1) Stories Strip

### Layout
- Container: `.stories-container`
  - Horizontal scroller: `.stories-scroll`
  - Optional nav buttons (CSS present): `.stories-nav.prev`, `.stories-nav.next`
- First item is a Create card with flip interaction: `.story-create-card`
- Subsequent items are story cards: `.story-card`

### DOM Structure
```html
<div class="stories-container">
  <div class="stories-scroll">
    <!-- Create card -->
    <div class="story-create-card" aria-label="Create">
      <div class="flip-inner">
        <div class="flip-face flip-front">
          <div class="create-front-content">
            <div class="create-avatar-wrap">
              <img src="{{ auth()->user()->profile_picture_url ?? asset('images/avatar5.png') }}" class="create-avatar" onerror="this.onerror=null;this.src='{{ asset('images/avatar5.png') }}'">
              <span class="create-plus">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
              </span>
            </div>
            <div class="create-label">Create</div>
          </div>
        </div>
        <div class="flip-face flip-back">
          <div class="create-actions">
            <button type="button" class="story-create-btn btn-create-story">Create Story</button>
            <button type="button" class="story-create-btn btn-create-post">Create Post</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Story card -->
    <div class="story-card">
      <div class="story-background">
        <img src="STORY_BG_URL" alt="Story image" class="story-bg-image">
      </div>
      <div class="story-profile-pic unviewed|viewed">
        <img src="USER_AVATAR_URL" alt="Name" class="story-profile-avatar" onerror="this.onerror=null;this.src='{{ asset('images/avatar5.png') }}'">
      </div>
      <div class="story-text">User Name</div>
    </div>
  </div>
</div>
```

### Key CSS Contracts (from `public/css/social/college-dashboard.css`)
- `.stories-container` provides outer spacing.
- `.stories-scroll` uses horizontal scrolling with custom scrollbar hidden; has grabbing cursor states.
- `.story-card` is a rectangular tile with background image, slight hover raise, and active press feedback.
- `.story-profile-pic` shows ring state:
  - `.unviewed` red gradient ring
  - `.viewed` subtle grey ring
- `.story-create-card` flips on hover with `.flip-inner` preserving 3D context; back face exposes two primary actions.
- `.story-create-btn` red gradient pill buttons.
- Story viewer modal styles are present (`.story-viewer-modal`, `.story-viewer-overlay`, `.story-viewer-container`, header, close, reply input and button), ready for integration.

### JS Behavior Hooks (from `public/js/social/college-dashboard.js`)
- Scrolling and drag interactions: `setupStoriesScroll()`
- Story viewer: `setupStoryViewer()`
- Create actions: Buttons `.btn-create-story` and `.btn-create-post` are present; wire to your creation flows.
- State ring: Add or remove `.unviewed`/`.viewed` on `.story-profile-pic` as needed.

### Data Mapping
- For dynamic stories, loop over `$stories` if provided. Minimal fields per story card:
  - background_url, author_avatar_url, author_name, viewed_state

---

## 2) Feed Posts

### Layout
- Each post is a `.post-card.hover-lift` article.
- Sections: header, content, optional media, actions bar, comments preview, and optional input row.

### DOM Structure
```html
<article class="post-card hover-lift" id="post-{{ $post->id }}" data-post-id="{{ $post->id }}">
  <!-- Header -->
  <header class="post-header" style="position: relative;">
    <img src="{{ $post->user->profile_picture_url ?? asset('images/avatar5.png') }}" onerror="this.onerror=null;this.src='{{ asset('images/avatar5.png') }}'" alt="{{ $post->user->name }}" class="post-author-avatar" data-user-id="{{ $post->user->id }}">
    <div class="post-author-info">
      <div class="post-author-line">
        <a href="#" class="post-author-name">{{ $post->user->name }}</a>
        @php($ut = $post->user->user_type ?? null)
        @php($dept = $post->user->department ?? null)
        @if($ut)<span class="post-author-sep" aria-hidden="true"></span><span class="post-author-meta">{{ ucfirst($ut) }}</span>@endif
        @if($dept)<span class="post-author-sep" aria-hidden="true"></span><span class="post-author-meta">{{ $dept }}</span>@endif
      </div>
    </div>
    <span class="post-timestamp">{{ $post->created_at->diffForHumans() }}</span>

    <!-- Owner-only overflow menu -->
    @if(auth()->id() === $post->user->id)
      <button class="post-menu" aria-haspopup="true" aria-expanded="false">
        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <circle cx="12" cy="12" r="1"/><circle cx="19" cy="12" r="1"/><circle cx="5" cy="12" r="1"/>
        </svg>
      </button>
      <div class="post-menu-dropdown" data-menu-for="{{ $post->id }}" style="display:none; position:absolute; right:8px; top:36px; background:#fff; border:1px solid #e5e7eb; border-radius:8px; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1),0 4px 6px -4px rgba(0,0,0,0.1); z-index:50; min-width:160px;">
        <button class="post-delete-action" data-post-id="{{ $post->id }}" style="display:block; width:100%; text-align:left; padding:10px 12px; background:#fff; border:none; cursor:pointer; color:#b91c1c;">Delete Post</button>
      </div>
    @endif
  </header>

  <!-- Content -->
  <div class="post-content" data-post-id="{{ $post->id }}" style="position: relative;">
    @if(!empty($post->title))
      <h3 class="post-title">{{ $post->title }}</h3>
    @endif
    @php($body = (string) $post->content)
    @php($isLong = str($body)->length() > 220)
    @if($body !== '')
      <div class="post-text {{ $isLong ? 'clamped' : '' }}">{!! $body !!}</div>
      @if($isLong)
        <button class="post-readmore" data-action="expand">Show more</button>
      @endif
    @endif

    @if($post->media_url)
      <div class="post-media">
        <div class="post-media-container zoomable-image">
          @if($post->media_type === 'image')
            <img src="{{ $post->media_url }}" alt="Post image" class="post-image">
          @elseif($post->media_type === 'video')
            <video class="post-image" controls>
              <source src="{{ $post->media_url }}" type="video/mp4">
            </video>
          @endif
        </div>
      </div>
    @endif
  </div>

  <!-- Actions -->
  <div class="post-actions-bar">
    <div class="post-actions">
      <button class="post-action action-pill like-button {{ $post->isLikedBy(auth()->user()) ? 'active' : '' }}" data-action="like-server" data-liked="{{ $post->isLikedBy(auth()->user()) ? 'true' : 'false' }}" data-post-id="{{ $post->id }}">
        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"/></svg>
        <span class="pill-text">Like</span>
        <span class="like-count" data-count="{{ $post->likes_count }}"><span class="like-number">{{ $post->likes_count }}</span></span>
      </button>
      <button class="post-action action-pill" data-action="comment-focus" data-post-id="{{ $post->id }}">
        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
        <span class="pill-text">Comment</span>
        <span class="comment-count" data-count="{{ $post->comments_count }}">{{ $post->comments_count }}</span>
      </button>
      <button class="post-action action-pill" data-action="share" data-post-id="{{ $post->id }}">
        <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12v7a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-7"/><path d="M16 6l-4-4-4 4"/><path d="M12 2v14"/></svg>
        <span class="pill-text">Share</span>
      </button>
    </div>
  </div>

  <!-- Comments preview (up to 3) -->
  <div class="comments-section" data-post-id="{{ $post->id }}" style="margin: 8px 16px 12px;">
    @php($allComments = $post->comments->sortBy('created_at'))
    @php($visibleComments = $allComments->take(3))
    @php($hasMore = $allComments->count() > 3)

    <div class="comments-list">
      @foreach($visibleComments as $comment)
      <div class="comment-item" data-comment-id="{{ $comment->id }}" style="display:flex; gap:8px; margin:6px 0;">
        <strong>{{ $comment->user->name }}:</strong>
        <span>{{ $comment->content }}</span>
      </div>
      @endforeach

      @if($hasMore)
        @foreach($allComments->slice(3) as $comment)
          <div class="comment-item extra" data-comment-id="{{ $comment->id }}" style="display:none; gap:8px; margin:6px 0;">
            <strong>{{ $comment->user->name }}:</strong>
            <span>{{ $comment->content }}</span>
          </div>
        @endforeach
      @endif
    </div>

    @if($hasMore)
      <button class="comments-toggle" data-state="collapsed" style="background:none; border:none; color:#2563eb; cursor:pointer; padding:0; margin-top:6px;">See all comments</button>
    @endif

    <!-- Inline comment input (shown when comment-focus pressed) -->
    <div class="comment-input-row" style="display:none; gap:8px; align-items:center; margin-top:8px;">
      <input type="text" class="comment-input" placeholder="Write a comment..." style="flex:1; padding:8px 10px; border:1px solid #e5e7eb; border-radius:20px;">
      <button class="comment-send" data-post-id="{{ $post->id }}" style="background: var(--accent-red); color:#fff; border:none; border-radius:16px; padding:6px 10px; cursor:pointer;">Send</button>
    </div>
  </div>
</article>
```

### Key CSS Contracts
- `.post-card` provides card styling and hover lift.
- `.post-header` aligns avatar, author info, time, and optional menu.
- `.post-author-avatar` is a circular image; `.post-author-name` hover changes color.
- `.post-text` supports `.clamped` with a “Show more” button.
- `.post-media .post-media-container` holds image or video, with `.zoomable-image` affordance.
- `.post-actions-bar` contains `.post-actions` with `.action-pill` buttons:
  - `.like-button.active` styles the active like state.
  - `.like-count` and `.comment-count` are small counters inside pills.
- Comments list shows up to 3; `.comments-toggle` reveals hidden `.comment-item.extra`.

### JS Behavior Hooks
- Likes, comments, share, comment input focus handled in `public/js/social/college-dashboard.js`:
  - Server-like button: `.post-action.like-button[data-action="like-server"]` (server endpoints should update counts and state; local script avoids conflicts if this is present).
  - `setupPostInteractions()` wires click handlers for `.post-action[data-action]` when server variants aren’t present.
  - Read-more button `[data-action="expand"]` expected to expand clamped text (implement small handler if needed).
  - Comments toggle button `.comments-toggle` should expand hidden `.comment-item.extra` items (implement small handler if needed).

### Data Mapping
- post.id (used in IDs/data attributes)
- post.user: name, id, profile_picture_url, user_type, department
- post.created_at (human readable via `diffForHumans()`)
- post.title (optional)
- post.content (HTML allowed)
- post.media_url (optional), post.media_type in {image, video}
- likes_count, comments_count
- post.isLikedBy(auth()->user()) for active state
- comments relation for preview

---

## 3) Required Assets & Scripts
- CSS: `public/css/social/college-dashboard.css`
- JS: `public/js/social/college-dashboard.js` (initializes stories and post interactions)
- Lucide icons UMD script included at the page level and `lucide.createIcons()` called.

---

## 4) Visual Style Summary
- Stories: horizontal strip of rectangular cards; subtle shadow, hover lift, profile ring state, small name label; a flip Create card with red gradient action pills.
- Posts: clean LinkedIn-style card with author line, small separators, subtle metadata; readable content with clamped long text; media section with contained image/video; action pills (Like/Comment/Share) with counts; comment preview and inline input.

---

## 5) Interaction Summary
- Stories
  - Drag to scroll, click a story to open modal viewer; create card flips on hover; Create Story/Create Post buttons trigger respective flows.
- Posts
  - Like toggles active state and updates count; comment focuses input and optionally reveals input row; share shows a lightweight modal; read more expands text; comments toggle reveals extra items.

---

## 6) Accessibility & Responsiveness
- Touch-friendly targets; drag-scrolling has grabbing cursor and disables text selection while dragging.
- Avatars have alt text; buttons include aria-labels where needed.
- Responsive rules in CSS: story and post cards adapt spacing on smaller screens.

---

## 7) Minimal Integration Contract
- Include the shared header and ensure Lucide is available (`window.lucide`).
- Render the middle column with the stories block followed by posts.
- Provide the data fields listed above; backend endpoints for likes/comments are optional in the initial static build.

End of spec.

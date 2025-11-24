<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAA Connect - Student Alumni Association</title>
    <meta name="description" content="Connect with fellow students and alumni at our college social platform">

    <!-- Preload critical resources -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- CSS Files -->
    <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">

    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>

    <!-- CSRF for AJAX -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Meta tags for social sharing -->
    <meta property="og:title" content="SAA Connect - Student Alumni Association">
    <meta property="og:description" content="Connect with fellow students and alumni">
    <meta property="og:type" content="website">
    <meta name="twitter:card" content="summary_large_image">
</head>
<body>
    <!-- Dashboard Container -->
    <div class="dashboard-container">

    @include('components.social.header')

        <!-- Main Layout - 3 Column Structure (250px + 600px + 300px) -->
    <main class="main-layout">
            <!-- Left Sidebar -->
            <aside class="left-sidebar">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-cover">
                        <img class="profile-cover-image" src="{{ asset('images/shoolini-university-solan-248102.jpg') }}" alt="Campus Cover" />
                    </div>
                    <div class="profile-avatar-wrapper">
                        <img class="profile-card-avatar" src="{{ auth()->user()->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ auth()->user()->name ?? 'Profile' }}" data-fallback="{{ asset('images/avatar5.png') }}" onerror="this.onerror=null;this.src=this.dataset.fallback" />
                    </div>
                    <div class="profile-info">
                        <a href="{{ route('profile.show') }}" class="profile-card-name-link">
                            <div class="profile-card-name">
                                <span>{{ auth()->user()->name ?? 'Your Name' }}</span>
                                <!-- Optional verified badge icon -->
                                <svg class="verified-badge" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 6L9 17l-5-5"/></svg>
                            </div>
                        </a>
                        @php
                            $u = auth()->user();
                            $userType = $u->user_type ?? null;
                            $dept = $u->department ?? null;
                            $course = $u->current_course ?? $u->course ?? null;
                            $year = $u->year ?? null;
                            $location = $u->location ?? null;
                            $university = 'Shoolini University';
                        @endphp
                        <div class="profile-card-title">
                            {{ $userType ? ucfirst($userType) : 'Member' }}
                            @if($dept)
                                · <span class="profile-dept">{{ $dept }}</span>
                            @endif
                        </div>
                        @if($course || $year)
                        <div class="profile-extra-line">
                            {{ $course ?? '' }} @if($course && $year) · @endif {{ $year ?? '' }}
                        </div>
                        @endif
                        <div class="profile-card-location">{{ $location ?? 'Solan, Himachal Pradesh' }}</div>
                        <div class="profile-card-university">{{ $university }}</div>

                        @php
                            $dbPostsCount = method_exists($u ?? null, 'posts') ? ($u->posts()->count() ?? 0) : 0;
                            $dbFollowersCount = method_exists($u ?? null, 'followers') ? ($u->followers()->count() ?? 0) : 0;
                            $dbFollowingCount = method_exists($u ?? null, 'following') ? ($u->following()->count() ?? 0) : 0;
                        @endphp
                        <div class="profile-line2">
                            <a href="{{ route('profile.show') }}#friends" class="pf-stat" style="text-decoration:none; color:inherit;">
                                <div class="pf-number">{{ $dbFollowersCount }}</div>
                                <div class="pf-label">Followers</div>
                            </a>
                            <a href="{{ route('profile.show') }}#following" class="pf-stat" style="text-decoration:none; color:inherit;">
                                <div class="pf-number">{{ $dbFollowingCount }}</div>
                                <div class="pf-label">Following</div>
                            </a>
                            <a href="{{ route('profile.show') }}#tab-posts" class="pf-stat" style="text-decoration:none; color:inherit;">
                                <div class="pf-number">{{ $dbPostsCount }}</div>
                                <div class="pf-label">Posts</div>
                            </a>
                        </div>


                    </div>
                </div>

                <!-- Mentor / Mentees Card (conditional by role) -->
                @php $role = strtolower((string)($userTypeLower ?? ($userType ?? ''))); @endphp
                @if($role === 'student')
                    <div class="mentor-card">
                        <div class="mentor-title">Your Mentor</div>
                        <div class="mentor-info">
                            <img class="mentor-avatar" src="{{ $mentorCard['avatar'] ?? asset('images/person2.webp') }}" alt="Mentor" />
                            <div class="mentor-details">
                                <div class="mentor-name">{{ $mentorCard['name'] ?? ($u->mentor_name ?? 'Assigned Mentor') }}</div>
                                <div class="mentor-role">{{ $mentorCard['role'] ?? ($u->mentor_role ?? 'Faculty Advisor') }}</div>
                                <div class="mentor-status">
                                    <span class="status-indicator active"></span>
                                    <span class="status-text">Available</span>
                                </div>
                            </div>
                        </div>

                        <div class="mentorship-goals">
                            <div class="goals-title">Goals</div>
                            <ul class="goals-list">
                                <li class="goal-item completed">Finalize resume</li>
                                <li class="goal-item active">Prepare portfolio case study</li>
                                <li class="goal-item pending">Mock interview</li>
                            </ul>
                        </div>

                        <div class="mentor-actions">
                            <a href="{{ route('chat.ui') }}" class="mentor-btn primary">Message</a>
                            <a href="{{ route('mentorship') }}" class="mentor-btn secondary">Book Meeting</a>
                        </div>
                    </div>
                @else
                    @php $sugg = isset($menteesList) && $menteesList->count() ? $menteesList->toArray() : (include(app_path('Data/DummySuggestions.php')) ?: []); @endphp
                    <div class="mentor-card">
                        <div class="mentor-title">Your Mentees & Projects</div>
                        <div class="mentorship-goals" style="margin-top:8px;">
                            <div class="goals-title">Assigned Students</div>
                            <ul class="goals-list">
                                @forelse(array_slice($sugg,0,3) as $p)
                                    <li class="goal-item active" style="display:flex;align-items:center;gap:8px;">
                                        <img src="{{ $p['avatar'] ?? asset('images/avatar5.png') }}" alt="{{ $p['name'] ?? 'Mentee' }}" style="width:24px;height:24px;border-radius:50%;object-fit:cover;">
                                        <span style="flex:1;">{{ $p['name'] ?? 'Student' }}</span>
                                        <span class="status-text" style="opacity:.7;">Mentee</span>
                                    </li>
                                @empty
                                    <li class="goal-item pending">No mentees assigned yet</li>
                                @endforelse
                            </ul>
                        </div>
                        <div class="mentor-actions">
                            <a href="{{ route('mentorship') }}" class="mentor-btn primary">Manage Mentorship</a>
                            <a href="{{ route('social.dashboard') }}#projects" class="mentor-btn secondary">View Projects</a>
                        </div>
                    </div>
                @endif


            </aside>

            <!-- Center Feed -->
            <section class="center-feed">

                <!-- Stories Section -->
                <div class="stories-container">
                    <!-- Optional scroll nav buttons -->
                    <button class="stories-nav prev" type="button" aria-label="Scroll previous" title="Previous stories">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
                    </button>
                    <button class="stories-nav next" type="button" aria-label="Scroll next" title="Next stories">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
                    </button>
                    <div class="stories-scroll">
                        <!-- Create Actions Flip Card -->
                        <div class="story-create-card" aria-label="Create">
                            <div class="flip-inner">
                                <div class="flip-face flip-front">
                                    <div class="create-front-content">
                                        <div class="create-avatar-wrap">
                                            <img src="{{ auth()->user()->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ auth()->user()->name }}" class="create-avatar">
                                            <span class="create-plus" aria-hidden="true">
                                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                                            </span>
                                        </div>
                                        <div class="create-label">Create</div>
                                    </div>
                                </div>
                                <div class="flip-face flip-back">
                                    <div class="create-actions">
                                        <button type="button" class="story-create-btn btn-create-story" aria-label="Create Story">Create Story</button>
                                        <button type="button" class="story-create-btn btn-create-post" aria-label="Create Post">Create Post</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Real Stories from Database -->
                        @if(isset($stories) && $stories->count() > 0)
                            @foreach($stories as $story)
                                @php
                                    $sid = $story->id ?? null;
                                    $bg = $story->media_url ?? '';
                                    $name = optional($story->user)->name ?? 'User';
                                    $avatar = optional($story->user)->profile_picture_url ?? asset('images/avatar5.png');
                                @endphp
                                <div class="story-card" data-story-id="{{ $sid ?? 's-' . md5($bg . $name) }}" data-author-id="{{ optional($story->user)->id }}" data-media-type="{{ $story->media_type ?? 'image' }}" data-media-src="{{ $bg }}" role="button" tabindex="0" aria-label="View story by {{ $name }}">
                                    <div class="story-background">
                                        @if(($story->media_type ?? 'image') === 'video')
                                            <img src="{{ asset('images/avatar5.png') }}" alt="Video story" class="story-bg-image" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/avatar5.png') }}'">
                                            <span class="story-video-indicator" aria-hidden="true" style="position:absolute;right:6px;bottom:6px;background:rgba(0,0,0,0.5);color:#fff;border-radius:50%;width:20px;height:20px;display:flex;align-items:center;justify-content:center;font-size:12px;">▶</span>
                                        @else
                                            <img src="{{ $bg }}" alt="Story image" class="story-bg-image" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/avatar5.png') }}'">
                                        @endif
                                    </div>
                                    <div class="story-profile-pic unviewed">
                                        <img src="{{ $avatar }}" alt="{{ $name }}" class="story-profile-avatar" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/avatar5.png') }}'">
                                    </div>
                                    <div class="story-text">{{ $name }}</div>
                                </div>
                            @endforeach
                        @else
                        <div class="story-empty" style="display:flex;align-items:center;gap:10px;color:var(--text-secondary);padding:0 8px;">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12" y2="16"/></svg>
                            <span>No stories yet. Create one!</span>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Posts Anchor: all posts appear below this -->
                <div id="posts-anchor"></div>

                <!-- Post Creation Box removed: posting happens via the Create Posts modal -->

                <!-- Feed Posts - Real Database Data -->
                @if(isset($posts) && $posts->count() > 0)
                    @foreach($posts as $post)
                    <article class="post-card hover-lift" id="post-{{ $post->id }}" data-post-id="{{ $post->id }}">
                        <header class="post-header" style="position: relative;">
                       <img src="{{ $post->user->profile_picture_url }}"
                           alt="{{ $post->user->name }}"
                           class="post-author-avatar"
                           data-user-id="{{ $post->user->id }}">

                            <div class="post-author-info">
                                <div class="post-author-line">
                                    <a href="#" class="post-author-name">{{ $post->user->name }}</a>
                                    @php
                                        $ut = $post->user->user_type ?? null;
                                        $dept = $post->user->department ?? null;
                                    @endphp
                                    @if($ut)
                                        <span class="post-author-sep" aria-hidden="true"></span>
                                        <span class="post-author-meta">{{ ucfirst($ut) }}</span>
                                    @endif
                                    @if($dept)
                                        <span class="post-author-sep" aria-hidden="true"></span>
                                        <span class="post-author-meta">{{ $dept }}</span>
                                    @endif
                                </div>
                            </div>

                            <span class="post-timestamp">{{ $post->created_at->diffForHumans() }}</span>

                            <button class="post-menu" aria-haspopup="true" aria-expanded="false">
                                <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <circle cx="12" cy="12" r="1"/>
                                    <circle cx="19" cy="12" r="1"/>
                                    <circle cx="5" cy="12" r="1"/>
                                </svg>
                            </button>
                            @if(auth()->id() === $post->user->id)
                            <div class="post-menu-dropdown" data-menu-for="{{ $post->id }}" style="display:none; position:absolute; right:8px; top:36px; background:#fff; border:1px solid #e5e7eb; border-radius:8px; box-shadow:0 10px 15px -3px rgba(0,0,0,0.1),0 4px 6px -4px rgba(0,0,0,0.1); z-index:50; min-width:160px;">
                                <button class="post-delete-action" data-post-id="{{ $post->id }}" style="display:block; width:100%; text-align:left; padding:10px 12px; background:#fff; border:none; cursor:pointer; color:#b91c1c;">
                                    Delete Post
                                </button>
                            </div>
                            @endif
                        </header>

                        <div class="post-content" data-post-id="{{ $post->id }}" style="position: relative;">
                            @if(!empty($post->title))
                            <h3 class="post-title">{{ $post->title }}</h3>
                            @endif
                            @php
                                $body = (string) $post->content;
                                $isLong = str($body)->length() > 220;
                            @endphp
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
                                        <img src="{{ $post->media_url }}"
                                             alt="Post image"
                                             class="post-image">
                                    @elseif($post->media_type === 'video')
                                        <video class="post-image" controls>
                                            <source src="{{ $post->media_url }}" type="video/mp4">
                                        </video>
                                    @endif
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="post-actions-bar">
                            <button class="action-pill like-button {{ $post->isLikedBy(auth()->user()) ? 'active' : '' }}" data-action="like-server" data-liked="{{ $post->isLikedBy(auth()->user()) ? 'true' : 'false' }}" data-post-id="{{ $post->id }}" aria-pressed="{{ $post->isLikedBy(auth()->user()) ? 'true' : 'false' }}" aria-label="Like ({{ $post->likes_count }})">
                                <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78L12 21.23l8.84-8.84a5.5 5.5 0 0 0 0-7.78z"/></svg>
                                <span class="like-count" data-count="{{ $post->likes_count }}"><span class="like-number">{{ $post->likes_count }}</span></span>
                            </button>
                            <button class="action-pill" data-action="comment-focus" data-post-id="{{ $post->id }}" aria-label="Comments ({{ $post->comments_count }})">
                                <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                                <span class="comment-count" data-count="{{ $post->comments_count }}">{{ $post->comments_count }}</span>
                            </button>
                            <button class="action-pill" data-action="share" data-post-id="{{ $post->id }}" aria-label="Share ({{ $post->shares_count ?? 0 }})">
                                <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><polyline points="16,6 12,2 8,6"/><line x1="12" y1="2" x2="12" y2="15"/></svg>
                                <span class="pill-text">Share</span>
                                <span class="shares-count" data-count="{{ $post->shares_count ?? 0 }}">{{ $post->shares_count ?? 0 }}</span>
                            </button>
                        </div>

                        <!-- Comments List (show up to 3 by default) -->
                        <div class="comments-section" data-post-id="{{ $post->id }}" style="margin: 8px 16px 12px;">
                            @php
                                $allComments = $post->comments->sortBy('created_at');
                                $visibleComments = $allComments->take(3);
                                $hasMore = $allComments->count() > 3;
                            @endphp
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
                                @php $moreCount = max(0, $allComments->count() - 3); @endphp
                                <button class="comments-toggle" data-state="collapsed" data-more-count="{{ $moreCount }}" style="background:none; border:none; color:#2563eb; cursor:pointer; padding:0; margin-top:6px;">See all comments ({{ $moreCount }})</button>
                            @endif
                            <div class="comment-input-row" style="display:none; gap:8px; align-items:center; margin-top:8px;">
                                <input type="text" class="comment-input" placeholder="Write a comment..." style="flex:1; padding:8px 10px; border:1px solid #e5e7eb; border-radius:20px;">
                                <button class="comment-send" data-post-id="{{ $post->id }}" style="background: var(--accent-red); color:#fff; border:none; border-radius:16px; padding:6px 10px; cursor:pointer;">Send</button>
                            </div>
                        </div>
                    </article>
                    @endforeach
                @endif

                <!-- No posts message -->
                @if(!isset($posts) || $posts->count() === 0)
                <div id="no-posts-card" class="post-card" style="text-align: center; padding: 40px;">
                    <h3 style="color: var(--text-secondary);">No posts to show</h3>
                </div>
                @else
                <div id="no-posts-card" class="post-card" style="display:none;"></div>
                @endif

            </section>

            <!-- Right Sidebar - 300px width -->
            <aside class="right-sidebar">

                <!-- Upcoming College Events -->
                <div class="events-card">
                    <div class="events-header">
                        <h3 class="events-title">Upcoming Events</h3>
                        <a href="{{ route('calendar') }}" class="view-all-btn">View all>></a>
                    </div>

                    @php
                        $eventsList = isset($upcomingEvents) ? $upcomingEvents : collect();
                    @endphp

                    @if($eventsList->count() > 0)
                        @foreach($eventsList as $e)
                            @php
                                // Format date
                                $dateObj = $e->date instanceof \Carbon\Carbon ? $e->date : \Carbon\Carbon::parse($e->date);
                                $day = $dateObj->format('d');
                                $month = $dateObj->format('M');
                            @endphp
                            <div class="event-item">
                                <div class="event-date">
                                    <div class="event-day">{{ $day }}</div>
                                    <div class="event-month">{{ $month }}</div>
                                </div>
                                <div class="event-details">
                                    <h4 class="event-title">{{ $e->title }}</h4>
                                    <p class="event-location">{{ $e->location ?? 'Online' }}</p>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="event-item">
                            <div class="event-date">
                                <div class="event-day">—</div>
                                <div class="event-month">—</div>
                            </div>
                            <div class="event-details">
                                <h4 class="event-title">No upcoming events</h4>
                                <p class="event-location">Check back soon</p>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- People You May Know -->
                <div class="suggestions-card" id="suggestionsCard">
                    <div class="suggestions-header" style="display:flex;align-items:center;justify-content:space-between;gap:.5rem;">
                        <h3 class="suggestions-title" style="margin:0;">People You May Know</h3>
                        <button class="widget-close-btn" onclick="dismissSuggestions()" aria-label="Close people suggestions">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                                <line x1="18" y1="6" x2="6" y2="18"></line>
                                <line x1="6" y1="6" x2="18" y2="18"></line>
                            </svg>
                        </button>
                    </div>

                    <!-- Dynamic list (populated via JS). Fallback below stays visible until dynamic succeeds. -->
                    <div id="dashPeopleList" class="dash-people-list dash-collapsed" aria-live="polite" aria-busy="false"></div>
                    <div id="dashPeopleFooter" class="dash-people-footer"></div>

                    <!-- Fallback SSR list (kept for robustness) -->
                    <div id="dashPeopleFallback">
                        @php
                            $suggestions = include(app_path('Data/DummySuggestions.php'));
                            if (!is_array($suggestions)) {
                                $suggestions = [];
                            }
                        @endphp

                        @forelse($suggestions as $suggestion)
                        <div class="suggestion-item stagger-item">
                            <img src="{{ $suggestion['avatar'] }}"
                                 alt="{{ $suggestion['name'] }}"
                                 class="suggestion-avatar"
                                 data-user-id="{{ $suggestion['id'] }}">
                            <div class="suggestion-info">
                                <a href="#" class="suggestion-name">{{ $suggestion['name'] }}</a>
                                <p class="suggestion-title">{{ $suggestion['title'] }}</p>
                            </div>
                            <button class="connect-btn scale-on-hover" data-user-id="{{ $suggestion['id'] }}">Connect</button>
                        </div>
                        @empty
                        <p style="text-align: center; color: var(--text-secondary);">No suggestions available</p>
                        @endforelse
                    </div>
                </div>

                <!-- Recent Chats Section -->
                <div class="chats-card" id="recentChatsCard">
                    <div class="chats-header">
                        <h3 class="chats-title">Recent Chats</h3>
                        @php $rc = isset($recentChats) ? collect($recentChats) : collect(); @endphp
                        <a href="{{ route('chat.ui') }}" class="view-all-btn">Open Messages</a>
                    </div>

                    @if($rc->count() > 0)
                        <div id="rcList" class="rc-list @if($rc->count()>4) rc-collapsed @endif">
                        @foreach($rc as $index => $c)
                        <a class="chat-item" href="{{ route('chat.ui') }}?user={{ $c['id'] }}" data-user-id="{{ $c['id'] }}">
                            <img src="{{ $c['photo'] ?? asset('images/avatar5.png') }}"
                                 alt="{{ $c['name'] }}"
                                 class="chat-avatar"
                                 onerror="this.onerror=null;this.src='{{ asset('images/avatar5.png') }}'">
                            <div class="chat-info">
                                <div class="chat-name">
                                    <span class="status-dot {{ $c['online_status'] ?? 'offline' }}" title="{{ ucfirst($c['online_status'] ?? 'offline') }}"></span>
                                    {{ $c['name'] }}
                                </div>
                                <div class="chat-message" title="{{ $c['last_message'] }}">{{ \Illuminate\Support\Str::limit($c['last_message'] ?? '', 70) }}</div>
                            </div>
                            <div class="chat-meta">
                                @if(!empty($c['last_time']))
                                    <span class="chat-time">{{ \Carbon\Carbon::parse($c['last_time'])->diffForHumans() }}</span>
                                @endif
                                @if(!empty($c['unread_count']))
                                    <span class="chat-unread">{{ $c['unread_count'] }}</span>
                                @endif
                            </div>
                        </a>
                        @endforeach
                        </div>
                    @else
                        <div class="chat-item">
                            <img src="{{ asset('images/avatar5.png') }}" alt="No chats" class="chat-avatar">
                            <div class="chat-info">
                                <div class="chat-name">No recent chats</div>
                                <div class="chat-message">Start a conversation from Messages</div>
                            </div>
                        </div>
                    @endif
                    @if($rc->count() > 4)
                    <div class="view-all-chats" id="rcFooter">
                        <button type="button" class="view-all-link" id="rcExpandBtn" aria-expanded="false">View all messages</button>
                    </div>
                    @endif
                </div>

            </aside>

        </main>

    </div>

    <!-- JavaScript -->
    <script src="{{ asset('js/social/college-dashboard.js') }}"></script>
            <script>
            // Provide a handler to close the People You May Know widget
            function dismissSuggestions(){
                var el = document.getElementById('suggestionsCard');
                if(el){ el.remove(); }
            }
            </script>
            <script>
            (function(){
                // Enhance Recent Chats card: expand/collapse with inner scroll and status dots
                const card = document.getElementById('recentChatsCard');
                if(!card) return;
                        const btn = document.getElementById('rcExpandBtn');
                        const list = document.getElementById('rcList');
                        if(btn && list){
                            btn.addEventListener('click', function(){
                                const expanded = list.classList.toggle('rc-expanded');
                                if(expanded){
                                    list.classList.remove('rc-collapsed');
                                    btn.textContent = 'Collapse';
                                    btn.setAttribute('aria-expanded','true');
                                } else {
                                    list.classList.add('rc-collapsed');
                                    btn.textContent = 'View all messages';
                                    btn.setAttribute('aria-expanded','false');
                                }
                            });
                        }
            })();
            </script>
            <style>
                /* Status dots (online/away/offline) */
                .chats-card .status-dot{display:inline-block;width:8px;height:8px;border-radius:50%;margin-right:6px;vertical-align:middle}
                .chats-card .status-dot.online{background:#22c55e}
                .chats-card .status-dot.away{background:#f59e0b}
                .chats-card .status-dot.offline{background:#9ca3af}
                /* Collapsible list with scroll when expanded */
                    .chats-card .rc-list{display:block; padding-right:4px; overflow-x:hidden;}
                    .chats-card .rc-list.rc-collapsed>.chat-item:nth-child(n+5){display:none}
                    .chats-card .rc-list.rc-expanded{max-height:280px;overflow-y:auto;overflow-x:hidden;border-top:1px solid rgba(0,0,0,0.06);border-bottom:1px solid rgba(0,0,0,0.06)}
                    .chats-card .chat-item{display:flex;align-items:center;gap:10px;padding:8px 6px;box-sizing:border-box;text-decoration:none;color:inherit;border-radius:8px}
                    .chats-card .chat-item:hover{background:rgba(0,0,0,0.03)}
                    .chats-card .chat-item .chat-avatar{width:40px;height:40px;border-radius:50%;object-fit:cover;flex-shrink:0}
                    .chats-card .chat-item .chat-info{min-width:0;flex:1}
                    .chats-card .chat-item .chat-name{font-weight:600;display:flex;align-items:center;gap:6px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
                    .chats-card .chat-item .chat-message{font-size:.88rem;color:var(--text-secondary);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}
                    .chats-card .chat-item .chat-meta{margin-left:auto;display:flex;align-items:center;gap:8px;color:var(--text-muted);font-size:.8rem;flex-shrink:0}
                    .chats-card .chat-unread{background:#ef4444;color:#fff;border-radius:10px;padding:0 6px;font-size:.75rem;line-height:18px;height:18px;display:inline-flex;align-items:center}
                    .chats-card .view-all-btn{background:none;border:none;color:var(--accent-red);cursor:pointer}
                    .chats-card #rcFooter{display:flex;justify-content:center;padding-top:6px}
                    .chats-card #rcExpandBtn.view-all-link{background:none;border:none;color:var(--accent-red);cursor:pointer;padding:4px 8px;border-radius:6px}
                    .chats-card #rcExpandBtn.view-all-link:hover{text-decoration:underline}
                /* People suggestions styles */
                #suggestionsCard .connected-badge{display:inline-flex;align-items:center;gap:6px;background:#e8f5e9;color:#166534;padding:6px 10px;border-radius:999px;font-size:.8rem;font-weight:600}
                #suggestionsCard .connected-badge::before{content:'';width:8px;height:8px;border-radius:50%;background:#22c55e;display:inline-block}
                #suggestionsCard .dash-people-list{display:flex;flex-direction:column;gap:8px;margin-top:8px}
                #suggestionsCard .dash-people-footer{display:flex;justify-content:center;margin-top:6px}
                #suggestionsCard .dash-skeleton{display:flex;gap:10px;align-items:center;padding:8px 6px}
                #suggestionsCard .sk-avatar{width:36px;height:36px;border-radius:50%;background:linear-gradient(90deg,#eee,#f7f7f7,#eee);}
                #suggestionsCard .sk-line{height:10px;border-radius:6px;background:linear-gradient(90deg,#eee,#f7f7f7,#eee);}
                #suggestionsCard .sk-line.long{width:140px;margin-bottom:6px}
                #suggestionsCard .sk-line.short{width:100px}
                #suggestionsCard #dashShowMore{background:#fff;border:1px solid #e5e7eb;border-radius:8px;padding:6px 10px;color:#111827;cursor:pointer}
                #suggestionsCard #dashShowMore:hover{background:var(--primary);color:#fff}
                /* Collapse to 5 items initially, expand to scroll */
                #suggestionsCard .dash-people-list{display:block}
                #suggestionsCard .dash-people-list.dash-collapsed > .suggestion-item:nth-child(n+6){display:none}
                #suggestionsCard .dash-people-list.dash-expanded{max-height:280px;overflow-y:auto;overflow-x:hidden;border-top:1px solid rgba(0,0,0,0.06);border-bottom:1px solid rgba(0,0,0,0.06);padding-right:4px}
                #suggestionsCard .dash-people-footer{display:flex;justify-content:center;margin-top:6px}
                #suggestionsCard .dash-people-footer.hidden{display:none}
            </style>
            <script>
            // Dashboard People You May Know - dynamic enhancements
            (function(){
                const listEl = document.getElementById('dashPeopleList');
                const footerEl = document.getElementById('dashPeopleFooter');
                const fallbackEl = document.getElementById('dashPeopleFallback');
                if(!listEl || !footerEl) return;

                let people = [];
                let page = 1; let hasMore = false; const seen = new Set();
                let isLoading = false; let hideConnected = true; // Dashboard always hides connected
                const connectionState = {}; // id -> true when connected
                const pendingState = {}; // id -> true when a pending follow request is sent by me

                function csrf(){ return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''; }
                function responseLooksLikeHtml(resp){ try{ const ct = resp.headers.get('content-type') || ''; return ct.indexOf('text/html') !== -1; }catch(e){ return false; } }
                function safeSrc(src){ return src || '{{ asset('images/profile-pic.png') }}'; }
                function truncate(s, n){ s = String(s||''); return s.length>n ? s.slice(0, n-1) + '…' : s; }

                function renderSkeleton(count=3){
                    listEl.setAttribute('aria-busy','true');
                    listEl.innerHTML='';
                    for(let i=0;i<count;i++){
                        const div=document.createElement('div'); div.className='dash-skeleton';
                        div.innerHTML = `<div class="sk-avatar sk-shimmer"></div><div><div class="sk-line long sk-shimmer"></div><div class="sk-line short sk-shimmer"></div></div>`;
                        listEl.appendChild(div);
                    }
                }

                function render(){
                    listEl.setAttribute('aria-busy', isLoading ? 'true' : 'false');
                    listEl.innerHTML='';
                    let data = hideConnected ? people.filter(p=>!connectionState[p.id]) : people.slice();
                    const collapsed = listEl.classList.contains('dash-collapsed');
                    if(collapsed && data.length > 5){
                        data = data.slice(0,5);
                    }
                    if(data.length===0 && !isLoading){
                        const empty=document.createElement('div'); empty.className='empty'; empty.innerHTML='<div class="empty-icon">🔍</div><h4>No suggestions right now</h4><p>Follow a few people and check back soon.</p>';
                        listEl.appendChild(empty);
                    }
                    data.forEach(u=>{
                        const row=document.createElement('div'); row.className='suggestion-item stagger-item'; row.setAttribute('data-id', String(u.id));
                        row.innerHTML = `
                          <img class="suggestion-avatar" src="${safeSrc(u.photo)}" alt="${u.name}" loading="lazy" onerror="this.onerror=null;this.src='{{ asset('images/profile-pic.png') }}'" />
                          <div class="suggestion-info">
                            <a href="/users/${u.id}" class="suggestion-name">${truncate(u.name, 22)}</a>
                            ${u.subtitle ? `<p class="suggestion-title">${truncate(u.subtitle, 36)}</p>` : ''}
                          </div>`;
                        const action = document.createElement('div');
                        const connected = !!connectionState[u.id];
                        if(connected){
                            const badge = document.createElement('span'); badge.className='connected-badge'; badge.textContent='Connected'; badge.title='Connected'; badge.setAttribute('aria-label', `Connected with ${u.name}`); action.appendChild(badge);
                        } else if (pendingState[u.id]) {
                            const w=document.createElement('button'); w.className='withdraw-btn scale-on-hover'; w.type='button'; w.setAttribute('data-user-id', String(u.id)); w.textContent='Withdraw'; w.setAttribute('aria-label', `Withdraw request to ${u.name}`); action.appendChild(w);
                        } else {
                            const btn=document.createElement('button'); btn.className='connect-btn scale-on-hover'; btn.type='button'; btn.setAttribute('data-user-id', String(u.id)); btn.textContent='Connect'; btn.setAttribute('aria-label', `Connect with ${u.name}`); action.appendChild(btn);
                        }
                        row.appendChild(action);
                        listEl.appendChild(row);
                    });

                    // Footer show more: in collapsed state, always show if data length > 5 or more pages exist
                    footerEl.innerHTML='';
                    const listIsCollapsed = listEl.classList.contains('dash-collapsed');
                    const dataLength = (hideConnected ? people.filter(p=>!connectionState[p.id]) : people).length;
                    if(listIsCollapsed && (dataLength > 5 || hasMore)){
                        const btn=document.createElement('button'); btn.id='dashShowMore'; btn.textContent='Show more';
                        btn.addEventListener('click', function(){
                            listEl.classList.remove('dash-collapsed');
                            listEl.classList.add('dash-expanded');
                            footerEl.classList.add('hidden');
                        });
                        footerEl.appendChild(btn);
                    }
                }

                async function loadContacts(){
                    try{
                        const resp = await fetch('/api/chats', { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
                        if(!resp.ok || responseLooksLikeHtml(resp)) return;
                        const payload = await resp.json();
                        if(payload && Array.isArray(payload.data)){
                            Object.keys(connectionState).forEach(k=>{ delete connectionState[k]; });
                            payload.data.forEach(c=>{ if(c && c.id) connectionState[c.id] = true; });
                        }
                    }catch(e){ /* ignore */ }
                }

                async function loadPending(){
                    try{
                        const resp = await fetch('/api/follow-requests/sent', { credentials:'same-origin', headers:{ 'Accept':'application/json','X-Requested-With':'XMLHttpRequest' } });
                        if(!resp.ok || responseLooksLikeHtml(resp)) return;
                        const payload = await resp.json();
                        if(payload && Array.isArray(payload.data)){
                            Object.keys(pendingState).forEach(k=>{ delete pendingState[k]; });
                            payload.data.forEach(u=>{ if(u && u.id){ pendingState[u.id] = true; } });
                        }
                    }catch(_){ }
                }

                async function load(opts){
                    const options = opts || {};
                    try{
                        isLoading = true;
                        if(!options.append){ renderSkeleton(3); if(fallbackEl) fallbackEl.style.display='none'; page = 1; seen.clear(); }
                        else { page = page + 1; }
                        const url = `/api/people/suggestions?per_page=6&page=${page}`;
                        const resp = await fetch(url, { credentials:'same-origin', headers:{ 'Accept':'application/json' } });
                        if(!resp.ok || responseLooksLikeHtml(resp)) throw new Error('bad');
                        const payload = await resp.json();
                        const mapped = (payload?.data||[]).map(u=>{
                            const mc = (typeof u.mutual_count === 'number') ? u.mutual_count : 0;
                            const dept = u.department || '';
                            const mLabel = mc>0 ? `${mc} mutual` : '';
                            const subtitle = (mLabel && dept) ? `${mLabel} · ${dept}` : (mLabel || dept || '');
                            return { id:u.id, name:u.name, photo:u.photo || '{{ asset('images/profile-pic.png') }}', subtitle };
                        });
                        if(options.append){ mapped.forEach(it=>{ if(!seen.has(String(it.id))){ seen.add(String(it.id)); people.push(it); } }); }
                        else { people = []; mapped.forEach(it=>{ if(!seen.has(String(it.id))){ seen.add(String(it.id)); people.push(it); } }); }
                        hasMore = !!(payload && payload.pagination && payload.pagination.has_more);
                        if(fallbackEl) fallbackEl.style.display='none';
                    }catch(err){
                        // On error: hide dynamic area and show fallback SSR list
                        if(fallbackEl) fallbackEl.style.display='block';
                        listEl.innerHTML='';
                        hasMore = false;
                    } finally { isLoading = false; render(); }
                }

                async function followUser(id){
                    // Primary attempt: JSON-style POST with CSRF header
                    let resp;
                    try{
                        resp = await fetch(`/users/${id}/follow`, {
                            method:'POST',
                            credentials:'same-origin',
                            headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest' }
                        });
                    }catch(_){ resp = undefined; }
                    // If failed or 419/403/302-like, attempt form fallback with _token
                    if(!resp || (!resp.ok && resp.status !== 401)){
                        try{
                            const form = new URLSearchParams(); form.set('_token', csrf());
                            const alt = await fetch(`/users/${id}/follow`, {
                                method:'POST',
                                credentials:'same-origin',
                                headers:{ 'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8', 'Accept':'application/json', 'X-Requested-With':'XMLHttpRequest' },
                                body: form.toString()
                            });
                            return alt;
                        }catch(_){ /* fall through */ }
                    }
                    return resp;
                }

                async function withdrawRequest(id){
                    // Withdraw only works for pending requests
                    let resp;
                    try{
                        resp = await fetch(`/api/follow-requests/${id}/withdraw`, { method:'POST', credentials:'same-origin', headers:{ 'X-CSRF-TOKEN': csrf(), 'Accept':'application/json','X-Requested-With':'XMLHttpRequest' } });
                    }catch(_){ resp = undefined; }
                    if(!resp || (!resp.ok && resp.status !== 401)){
                        try{
                            const form = new URLSearchParams(); form.set('_token', csrf());
                            const alt = await fetch(`/api/follow-requests/${id}/withdraw`, { method:'POST', credentials:'same-origin', headers:{ 'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8','Accept':'application/json','X-Requested-With':'XMLHttpRequest' }, body: form.toString() });
                            return alt;
                        }catch(_){ }
                    }
                    return resp;
                }

                // events
                listEl.addEventListener('click', async function(e){
                    const connectBtn = e.target.closest('.connect-btn');
                    const withdrawBtn = e.target.closest('.withdraw-btn');
                    if(connectBtn){
                        const id = Number(connectBtn.getAttribute('data-user-id'))||0; if(!id) return;
                        connectBtn.disabled = true; const orig = connectBtn.textContent; connectBtn.textContent='Connecting…';
                        try{
                            const resp = await followUser(id);
                            if(resp.status === 401){ connectBtn.textContent=orig; connectBtn.disabled=false; return; }
                            if(!resp.ok){ connectBtn.textContent='Try again'; connectBtn.disabled=false; return; }
                            const j = await resp.json().catch(()=>({}));
                            if(j.status === 'accepted' || j.message === 'You are now following' || j.message === 'Now following'){
                                connectionState[id] = true; // will be hidden due to hideConnected
                            } else if(j.status === 'pending' || j.message === 'Follow request sent'){
                                pendingState[id] = true; // show Withdraw
                            } else if(j.message === 'Unfollowed'){
                                delete connectionState[id]; delete pendingState[id];
                            } else {
                                connectBtn.textContent='Try again'; connectBtn.disabled=false;
                            }
                        }catch(_){ }
                        finally { render(); }
                        return;
                    }
                    if(withdrawBtn){
                        const id = Number(withdrawBtn.getAttribute('data-user-id'))||0; if(!id) return;
                        withdrawBtn.disabled = true; const orig = withdrawBtn.textContent; withdrawBtn.textContent='Withdrawing…';
                        try{
                            const resp = await withdrawRequest(id);
                            if(resp && resp.ok){ delete pendingState[id]; }
                            else { withdrawBtn.textContent='Try again'; withdrawBtn.disabled=false; return; }
                        }catch(_){ withdrawBtn.textContent=orig; withdrawBtn.disabled=false; return; }
                        finally { render(); }
                    }
                });

                // Hook fallback connect buttons too, if visible
                if(fallbackEl){
                    fallbackEl.addEventListener('click', async function(e){
                        const fb = e.target.closest('.connect-btn'); if(!fb) return; const id = Number(fb.getAttribute('data-user-id'))||0; if(!id) return;
                        fb.disabled = true; const orig=fb.textContent; fb.textContent='Connecting…';
                        try{ const resp = await followUser(id); if(resp.ok){ fb.textContent='Connected'; } else { fb.textContent=orig; fb.disabled=false; } }catch(_){ fb.textContent=orig; fb.disabled=false; }
                    });
                }

                // Toggle removed for dashboard; connected contacts are always hidden.

                // Infinite scroll when expanded: near-bottom loads next page
                listEl.addEventListener('scroll', async function(){
                    if(!listEl.classList.contains('dash-expanded')) return;
                    if(isLoading || !hasMore) return;
                    const threshold = 80; // px from bottom
                    if(listEl.scrollTop + listEl.clientHeight >= listEl.scrollHeight - threshold){
                        await load({append:true});
                    }
                });

                // init
                (async ()=>{ try{ renderSkeleton(3); await loadContacts(); await loadPending(); await load(); } catch(_){/* ignore */} })();

                // Passive re-sync when user returns to tab/page to reflect changes from other pages (e.g., Messages)
                async function resync(){ try{ await loadPending(); await loadContacts(); render(); } catch(_){ } }
                window.addEventListener('focus', resync, { passive:true });
                window.addEventListener('pageshow', resync, { passive:true });
                document.addEventListener('visibilitychange', function(){ if(!document.hidden){ resync(); } }, { passive:true });
            })();
            </script>

</body>
</html>

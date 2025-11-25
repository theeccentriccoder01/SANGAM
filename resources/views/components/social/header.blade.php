@once
    <meta name="csrf-token" content="{{ csrf_token() }}">
@endonce
<a class="sr-only" href="#mainContent">Skip to main content</a>
<header class="header-nav" role="banner">
    <div class="header-content">
        <!-- Logo Section -->
        <a href="{{ route('social.dashboard') }}" class="logo-section" aria-label="Go to dashboard home">
            <img src="{{ asset('images/shoolini-logo-white.webp') }}" alt="Shoolini University" class="logo-image">
        </a>

        <!-- Search Section -->
        <div class="search-section">
            <form action="{{ route('users.search') }}" method="GET" style="display:flex; align-items:center; gap:8px; width:100%;">
                <label for="header-search" class="sr-only">Search people</label>
                <input id="header-search" name="q" type="text" class="search-input" placeholder="Search people by name..." value="{{ request('q') }}">
                <svg class="search-icon lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/>
                    <path d="m21 21-4.35-4.35"/>
                </svg>
            </form>
        </div>

        <!-- Navigation: left quick icons + right glass pill -->
        @php
            $headerUnreadCount = auth()->check() ? \App\Models\Notification::where('user_id', auth()->id())->whereNull('read_at')->count() : 0;
            $headerUnreadMessages = auth()->check() ? \App\Models\Message::where('receiver_id', auth()->id())->where('is_read', false)->count() : 0;
        @endphp
        <nav class="nav-icons" role="navigation" aria-label="Primary">
            <a href="{{ route('social.dashboard') }}" class="nav-icon" data-action="home" title="Home" aria-label="Home">
                <svg class="lucide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12l9-9 9 9"/><path d="M9 21V9h6v12"/></svg>
            </a>
            <!-- Communities icon -->
            <a href="{{ route('clubs.index') }}" class="nav-icon" data-action="communities" title="Communities" aria-label="Communities">
                <svg class="lucide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="8" r="3"/>
                    <circle cx="5" cy="13" r="2.5"/>
                    <circle cx="19" cy="13" r="2.5"/>
                    <path d="M7 21c.5-2 2.5-4 5-4s4.5 2 5 4"/>
                    <path d="M2 21c.4-1.6 2-3 3.8-3"/>
                    <path d="M22 21c-.4-1.6-2-3-3.8-3"/>
                </svg>
            </a>
            <a href="{{ route('mentorship') }}" class="nav-icon" data-action="mentorship" title="Mentorship" aria-label="Mentorship">
                <!-- Inline SVG matching attached mentorship icon (person + two checks) -->
                <svg class="lucide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <!-- Upper person -->
                    <circle cx="12" cy="5.5" r="2.4" />
                    <path d="M8.2 11.2c.6-1.2 2-2 3.8-2s3.2.8 3.8 2" />
                    <!-- Lower person (simplified) -->
                    <circle cx="12" cy="15.5" r="1.8" />
                    <path d="M9.5 18.5c.5-.9 1.6-1.5 2.5-1.5s2 .6 2.5 1.5" />
                    <!-- Left check -->
                    <path d="M4.5 12.5l2 2.2L8.8 11" />
                    <!-- Right check -->
                    <path d="M19 9l1.8 2.2L23 8.5" />
                </svg>
            </a>

            <a href="{{ route('chat.ui') }}" class="nav-icon" data-action="messaging" title="Messages" aria-label="Messages{{ $headerUnreadMessages ? ' ('.$headerUnreadMessages.' unread)' : '' }}">
                <svg class="lucide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                <span class="nav-badge" data-unread-initial="{{ $headerUnreadMessages }}" style="{{ $headerUnreadMessages > 0 ? '' : 'display:none' }}">{{ $headerUnreadMessages ?: '' }}</span>
            </a>
            <a href="#" class="nav-icon" data-action="notifications" title="Notifications" aria-label="Notifications{{ $headerUnreadCount ? ' ('.$headerUnreadCount.' unread)' : '' }}" onclick="toggleNotifications(event)" role="button" aria-controls="notificationDropdown" aria-expanded="false">
                <svg class="lucide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                <span class="nav-badge" data-unread-initial="{{ $headerUnreadCount }}" style="{{ $headerUnreadCount > 0 ? '' : 'display:none' }}">{{ $headerUnreadCount ?: '' }}</span>
            </a>
            <!-- Index / info icon (right side) - replaced with info-bubble style to match attached image/theme -->
            @if (!Request::is('about_us'))
            <a href="{{ url('/about_us') }}" class="nav-icon" data-action="about" title="About us" aria-label="About us">
                <!-- Refined info-bubble SVG (stroke style, speech-tail on lower-left, central 'i') -->
                <svg class="lucide" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                    <!-- main bubble -->
                    <circle cx="12" cy="9.8" r="7.2" />
                    <!-- tail (lower-left) -->
                    <path d="M8.2 16.6c-.6.9-1 1.8-1 2.6 0 0 2.6-.9 3.6-1.2" />
                    <!-- 'i' stem -->
                    <path d="M12 8.5v3.2" />
                    <!-- 'i' dot -->
                    <circle cx="12" cy="6.6" r="0.6" fill="currentColor" />
                </svg>
            </a>
            @endif
            <a href="{{ route('profile.show') }}" class="nav-icon" data-action="profile" title="Your profile" aria-label="Your profile">
                <img src="{{ optional(Auth::user())->profile_picture_url ?? asset('images/avatar5.png') }}" alt="Your profile" class="profile-avatar" data-user-id="{{ Auth::id() }}">
            </a>
        </nav>
    </div>
</header>

<!-- Notification Dropdown (same structure as dashboard) -->
<div class="notification-dropdown" id="notificationDropdown" style="display: none;" role="region" aria-label="Notifications">
    <div class="notification-header">
        <h3 class="notification-title">Recent Activity</h3>
        <button class="notification-close" onclick="toggleNotifications(event)">
            <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="m18 6-12 12"/>
                <path d="m6 6 12 12"/>
            </svg>
        </button>
    </div>
    <div class="notification-content" role="list" aria-live="polite" aria-relevant="additions" aria-busy="false"></div>
    <style>
        .notification-skeleton{display:flex;align-items:center;gap:10px;padding:10px 12px}
        .ns-avatar{width:28px;height:28px;border-radius:50%;background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 37%,#f3f4f6 63%);background-size:400% 100%;animation:ns-shimmer 1.4s ease infinite}
        .ns-lines{flex:1;display:flex;flex-direction:column;gap:6px}
        .ns-line{height:8px;border-radius:6px;background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 37%,#f3f4f6 63%);background-size:400% 100%;animation:ns-shimmer 1.4s ease infinite}
        .ns-w-60{width:60%}.ns-w-40{width:40%}.ns-w-80{width:80%}
        @keyframes ns-shimmer{0%{background-position:100% 0}100%{background-position:-100% 0}}
    </style>
    <div class="notification-footer">
        <a href="{{ route('notifications.list') }}" class="notification-link">View all notifications</a>
    </div>
</div>

<!-- Live region for announcements (e.g., unread count updates) -->
<span id="unread-announcer" class="sr-only" aria-live="polite"></span>

<style>
/* Minimal tweaks: keep profile dropdown styling, rely on main CSS for header */
.profile-nav{position:relative}
.profile-dropdown{position:absolute; right:0; top:42px; width:200px; background:#ffffff; border:1px solid #e5e7eb; border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.12); padding:6px; z-index:60}
.profile-dropdown .pm-item{width:100%; text-align:left; background:#fff; border:none; border-radius:8px; padding:10px 12px; color:#111827; cursor:pointer; font:inherit}
.profile-dropdown .pm-item:hover{background:#f9fafb}
.profile-dropdown .pm-item[disabled]{opacity:.6; cursor:not-allowed}
.profile-dropdown .pm-item.logout{color:#b91c1c}
</style>

<script src="{{ asset('js/components/header.js') }}"></script>
<script src="{{ asset('js/utils/toast.js') }}"></script>
<script src="{{ asset('js/utils/modal.js') }}"></script>

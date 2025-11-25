@php
    $current = \Illuminate\Support\Facades\Route::currentRouteName();
@endphp

<style>
    /* Scoped styles for the left vertical navigation */
    .left-sidebar .nav-card { background:#fff; border:1px solid #e5e7eb; border-radius:12px; padding:8px; }
    .left-sidebar .vertical-nav { display:flex; flex-direction:column; gap:6px; }
    .left-sidebar .vertical-nav .nav-item {
        display:flex; align-items:center; gap:10px; padding:10px 12px; border-radius:10px;
        color:#374151; text-decoration:none; transition:transform .12s ease, background-color .12s ease, box-shadow .12s ease;
        border:1px solid transparent;
    }
    .left-sidebar .vertical-nav .nav-item:hover { background:#f9fafb; transform:translateY(-1px); box-shadow:0 1px 2px rgba(0,0,0,0.04); }
    .left-sidebar .vertical-nav .nav-item.active { background:#fef2f2; color:#b91c1c; border-color:#fee2e2; }
    .left-sidebar .vertical-nav .nav-item.disabled { opacity:.6; cursor:not-allowed; }
    .left-sidebar .vertical-nav .nav-item svg { width:18px; height:18px; color:currentColor; }
    .left-sidebar .vertical-nav .label { font-weight:500; }
    .left-sidebar .vertical-nav .badge { margin-left:auto; font-size:11px; color:#b91c1c; background:#fee2e2; border:1px solid #fecaca; border-radius:9999px; padding:2px 6px; }
</style>

<div class="nav-card hover-lift">
    <nav class="vertical-nav" role="navigation" aria-label="Primary">
        <a href="{{ route('dashboard') }}" class="nav-item {{ $current === 'dashboard' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="m3 9 9-7 9 7"/>
                <path d="M9 22V12h6v10"/>
            </svg>
            <span class="label">Feed</span>
        </a>

    <a href="{{ route('chat.ui') }}" class="nav-item {{ $current === 'chat.ui' ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
            </svg>
            <span class="label">Messages</span>
        </a>

        <a href="#" class="nav-item disabled" aria-disabled="true" onclick="event.preventDefault();">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <rect x="3" y="4" width="18" height="18" rx="2"/>
                <path d="M16 2v4"/>
                <path d="M8 2v4"/>
                <path d="M3 10h18"/>
            </svg>
            <span class="label">Events</span>
            <span class="badge">Soon</span>
        </a>

        <a href="{{ route('clubs.index') }}" class="nav-item {{ str_starts_with($current, 'clubs.') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                <circle cx="9" cy="7" r="4"/>
                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            </svg>
            <span class="label">Clubs</span>
        </a>

        <a href="#" class="nav-item disabled" aria-disabled="true" onclick="event.preventDefault();">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <polygon points="12 2 2 7 12 12 22 7 12 2"/>
                <polyline points="2 17 12 22 22 17"/>
                <polyline points="2 12 12 17 22 12"/>
            </svg>
            <span class="label">Communities</span>
            <span class="badge">Soon</span>
        </a>

                <a href="{{ route('profile.show') }}" class="nav-item {{ str_starts_with($current, 'profile.') ? 'active' : '' }}">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M20 21a8 8 0 1 0-16 0"/>
                <circle cx="12" cy="7" r="4"/>
            </svg>
            <span class="label">Your Profile</span>
        </a>
    </nav>
</div>

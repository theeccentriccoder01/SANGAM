@extends('layouts.admin')

@section('content')
<div class="admin-head">
    <h1>Admin Dashboard</h1>
    <form method="POST" action="{{ route('admin.logout') }}" class="logout-form">@csrf<button type="submit"><i class="fas fa-sign-out-alt"></i> Logout</button></form>
</div>

@if(session('success'))
    <div class="flash"><strong>{{ session('success') }}</strong></div>
@endif

<div class="flash"><strong>Welcome, {{ Auth::user()->name }}!</strong> You are logged in as an administrator.</div>

<div class="admin-grid">
    <div class="admin-card">
        <h3><i class="fas fa-handshake"></i> Mentorship</h3>
        <p>Review and approve mentorship programs submitted by faculty and alumni.</p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <a class="btn" href="{{ route('admin.mentorship.index') }}"><i class="fas fa-inbox"></i> Review Programs</a>
            <span style="font-size:12px; color:#94a3b8;">Pending: {{ \App\Models\MentorshipProgram::where('status','pending')->count() }}</span>
        </div>
    </div>
    <div class="admin-card">
        <h3><i class="fas fa-shield-alt"></i> Moderation</h3>
        <p>Review posts awaiting moderation and approve or remove them.</p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <a class="btn" href="{{ route('admin.moderation.posts') }}"><i class="fas fa-clipboard-check"></i> Review Posts</a>
            <span style="font-size:12px; color:#94a3b8;">Pending: {{ \App\Models\Post::where('is_hidden', true)->where('moderation_status','flagged')->count() }}</span>
        </div>
    </div>
    <div class="admin-card">
        <h3><i class="fas fa-users"></i> Clubs</h3>
                <p>Review club applications and manage clubs.</p>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    <a class="btn" href="{{ route('admin.clubs.applications.index') }}"><i class="fas fa-inbox"></i> Review Applications</a>
                    <a class="btn" href="{{ route('admin.clubs.index') }}" style="background:#374151;"><i class="fas fa-cog"></i> Manage Clubs</a>
                </div>
    </div>
    <div class="admin-card">
        <h3><i class="fas fa-layer-group"></i> Communities</h3>
        <p>Review and approve user-created communities.</p>
        <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
            <a class="btn" href="{{ route('admin.communities.index') }}"><i class="fas fa-inbox"></i> Review Communities</a>
            <span style="font-size:12px; color:#94a3b8;">Pending: {{ \App\Models\Community::where('status','pending')->count() }}</span>
        </div>
    </div>
    <div class="admin-card">
        <h3><i class="fas fa-calendar-alt"></i> Events</h3>
        <p>Create, edit and manage all platform events.</p>
        <a class="btn" href="{{ route('admin.events.index') }}"><i class="fas fa-arrow-right"></i> Manage Events</a>
    </div>
    <div class="admin-card">
        <h3><i class="fas fa-users-cog"></i> Users</h3>
        <p>View, add, ban/unban or remove user accounts.</p>
        <a class="btn" href="{{ route('admin.users') }}"><i class="fas fa-arrow-right"></i> Manage Users</a>
    </div>
    <!-- Placeholder for future cards -->
    <div class="admin-card">
        <h3><i class="fas fa-bell"></i> Notifications</h3>
        <p>Configure and review system generated alerts. (Coming soon)</p>
        <a class="btn" href="#" onclick="return false;" style="opacity:.55;cursor:not-allowed;">Pending</a>
    </div>
    <div class="admin-card">
        <h3><i class="fas fa-chart-line"></i> Analytics</h3>
        <p>Usage metrics & growth trends. (Coming soon)</p>
        <a class="btn" href="#" onclick="return false;" style="opacity:.55;cursor:not-allowed;">Pending</a>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('content')
<div class="admin-user-view">
    <!-- Hero Header -->
    <div class="hero">
        <div class="hero-left">
            <img class="avatar" src="{{ $user->profile_picture_url }}" alt="{{ $user->name }} avatar">
            <div class="title">
                <h1>{{ $user->name }}</h1>
                <div class="meta-line">
                    <span class="badge type">{{ ucfirst($overview['user_type'] ?? 'user') }}</span>
                    @if($overview['banned'])
                        <span class="badge danger">Banned</span>
                    @else
                        <span class="badge success">Active</span>
                    @endif
                    @if($overview['is_verified'])
                        <span class="badge neutral">Verified</span>
                    @else
                        <span class="badge warn">Unverified</span>
                    @endif
                    <span class="muted">ID: {{ $user->id }}</span>
                </div>
                <div class="muted small">
                    Last login: {{ $overview['last_login_at'] ? $overview['last_login_at']->diffForHumans() : '—' }} • Logins: {{ $overview['login_count'] ?? 0 }}
                </div>
            </div>
        </div>
        <div class="hero-actions">
            <a href="{{ route('admin.users') }}" class="btn ghost">Back</a>
            @if(!$overview['banned'])
                <form method="POST" action="{{ route('admin.users.ban', $user->id) }}" onsubmit="return confirm('Ban this user?')">@csrf @method('PUT')
                    <button type="submit" class="btn danger">Ban</button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.users.unban', $user->id) }}" onsubmit="return confirm('Unban this user?')">@csrf @method('PUT')
                    <button type="submit" class="btn success">Unban</button>
                </form>
            @endif
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="cards-grid">
        <div class="card stat">
            <div class="card-title">Email</div>
            <div class="card-value">{{ $overview['email'] }}</div>
        </div>
        <div class="card stat">
            <div class="card-title">Department</div>
            <div class="card-value">{{ $overview['department'] ?? '—' }}</div>
        </div>
        <div class="card stat">
            <div class="card-title">Course</div>
            <div class="card-value">{{ $overview['current_course'] ?? '—' }}</div>
        </div>
        <div class="card stat">
            <div class="card-title">Onboarding</div>
            <div class="card-value">
                @if($overview['onboarding_completed'])
                    <span class="badge success">Complete</span>
                @else
                    <span class="badge warn">Incomplete</span>
                @endif
            </div>
        </div>
        <div class="card stat">
            <div class="card-title">Profile completion</div>
            <div class="progress">
                <div class="bar" style="width: {{ (int)($overview['profile_completion_percentage'] ?? 0) }}%"></div>
            </div>
            <div class="muted small">{{ (int)($overview['profile_completion_percentage'] ?? 0) }}%</div>
        </div>
    </div>

    <!-- Two-column content -->
    <div class="two-col">
        <div class="card panel">
            <div class="panel-head">
                <h2>Recent Posts</h2>
            </div>
            <ul class="list cards-flow">
                @forelse($posts as $p)
                    <li class="item">
                        <div class="row">
                            <div class="strong">#{{ $p->id }}</div>
                            <div class="muted small">{{ $p->created_at->toDayDateTimeString() }}</div>
                        </div>
                        @if(($p->is_hidden ?? false))
                            <span class="badge danger" title="Hidden at {{ $p->hidden_at }}">Hidden</span>
                        @elseif(($p->moderation_status ?? null) === 'flagged')
                            <span class="badge warn" title="{{ $p->flagged_reason ?? 'Flagged' }}">Flagged</span>
                        @endif
                        @if($p->media_type === 'image' && $p->media_url)
                            <div class="media-thumb"><img src="{{ $p->media_url }}" alt="post image"></div>
                        @endif
                        <div class="content">{{ \Illuminate\Support\Str::limit($p->content, 160) }}</div>
                        <div class="muted tiny">{{ $p->likes_count }} likes • {{ $p->comments_count }} comments</div>
                        <div class="actions-inline">
                            @if(!($p->is_hidden ?? false))
                                <form method="POST" action="{{ route('admin.posts.hide', $p->id) }}" class="inline">@csrf
                                    <input type="hidden" name="reason" value="Hidden by admin from user detail view">
                                    <button type="submit" class="btn danger">Hide</button>
                                </form>
                                @if(($p->moderation_status ?? null) === 'flagged')
                                    <form method="POST" action="{{ route('admin.posts.unflag', $p->id) }}" class="inline">@csrf
                                        <button type="submit" class="btn ghost">Unflag</button>
                                    </form>
                                @else
                                    <form method="POST" action="{{ route('admin.posts.flag', $p->id) }}" class="inline">@csrf
                                        <input type="hidden" name="reason" value="Inappropriate content">
                                        <button type="submit" class="btn warn">Flag</button>
                                    </form>
                                @endif
                            @else
                                <form method="POST" action="{{ route('admin.posts.unhide', $p->id) }}" class="inline">@csrf
                                    <button type="submit" class="btn success">Unhide</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="empty">No posts</li>
                @endforelse
            </ul>
        </div>
        <div class="card panel">
            <div class="panel-head">
                <h2>Recent Comments</h2>
            </div>
            <ul class="list cards-flow">
                @forelse($comments as $c)
                    <li class="item">
                        <div class="row">
                            <div class="strong">#{{ $c->id }}</div>
                            <div class="muted small">{{ $c->created_at->toDayDateTimeString() }}</div>
                        </div>
                        <div class="content">{{ \Illuminate\Support\Str::limit($c->content, 160) }}</div>
                        <div class="actions-inline">
                            @if(!($c->is_hidden ?? false))
                                <form method="POST" action="{{ route('admin.comments.hide', $c->id) }}" class="inline">@csrf
                                    <input type="hidden" name="reason" value="Inappropriate comment">
                                    <button type="submit" class="btn danger">Hide</button>
                                </form>
                            @else
                                <form method="POST" action="{{ route('admin.comments.unhide', $c->id) }}" class="inline">@csrf
                                    <button type="submit" class="btn success">Unhide</button>
                                </form>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="empty">No comments</li>
                @endforelse
            </ul>
        </div>
    </div>

    <!-- Security panel -->
    <div class="card panel">
        <div class="panel-head">
            <h2>Security</h2>
            <div class="muted small">Administrative actions affecting this user</div>
        </div>
        <div class="action-row">
            <form method="POST" action="#" onsubmit="alert('Wire reset password endpoint next'); return false;">@csrf
                <button type="submit" class="btn">Reset Password</button>
            </form>
            <form method="POST" action="{{ route('admin.users.force-logout', $user->id) }}" onsubmit="return confirm('Force logout this user from all devices?')">@csrf
                <button type="submit" class="btn warn">Force Logout</button>
            </form>
            <form method="POST" action="#" onsubmit="alert('Wire toggle onboarding endpoint next'); return false;">@csrf
                <button type="submit" class="btn ghost">Toggle Onboarding</button>
            </form>
            <form method="POST" action="#" onsubmit="alert('Wire verify/resend endpoint next'); return false;">@csrf
                <button type="submit" class="btn ghost">Verify/Resend Email</button>
            </form>
        </div>
    </div>
</div>

<style>
/* Layout */
.admin-user-view { display:flex; flex-direction:column; gap:24px; }
.hero { display:flex; align-items:center; justify-content:space-between; gap:18px; background:#12161c; border:1px solid #232a35; border-radius:16px; padding:18px 20px; box-shadow:0 8px 30px -12px rgba(0,0,0,.6); }
.hero-left { display:flex; align-items:center; gap:14px; }
.avatar { width:64px; height:64px; border-radius:50%; object-fit:cover; border:2px solid #2a3342; }
.title h1 { margin:0 0 6px; font-size:22px; font-weight:700; letter-spacing:.4px; }
.meta-line { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
.muted { color:#9aa4b2; }
.muted.small { font-size:12px; }
.muted.tiny { font-size:11px; }
.hero-actions { display:flex; align-items:center; gap:10px; }

/* Badges */
.badge { display:inline-flex; align-items:center; gap:6px; padding:4px 10px; border-radius:999px; font-size:11px; font-weight:700; letter-spacing:.3px; border:1px solid transparent; }
.badge.success { background:rgba(16,185,129,.12); color:#10b981; border-color:rgba(16,185,129,.35); }
.badge.danger { background:rgba(239,68,68,.12); color:#ef4444; border-color:rgba(239,68,68,.35); }
.badge.warn { background:rgba(245,158,11,.12); color:#f59e0b; border-color:rgba(245,158,11,.35); }
.badge.neutral { background:rgba(148,163,184,.12); color:#cbd5e1; border-color:rgba(148,163,184,.35); }
.badge.type { background:rgba(99,102,241,.12); color:#a5b4fc; border-color:rgba(99,102,241,.35); }

/* Buttons */
.btn { background:#334155; color:#e5e7eb; border:1px solid #475569; padding:8px 14px; border-radius:10px; font-size:13px; font-weight:700; letter-spacing:.3px; cursor:pointer; transition:.2s ease; text-decoration:none; display:inline-flex; align-items:center; }
.btn:hover { background:#3b475a; border-color:#64748b; transform:translateY(-1px); }
.btn.ghost { background:transparent; border-color:#334155; }
.btn.success { background:#14532d; border-color:#166534; }
.btn.success:hover { background:#166534; }
.btn.danger { background:#7f1d1d; border-color:#991b1b; }
.btn.danger:hover { background:#991b1b; }
.btn.warn { background:#7e5400; border-color:#a16207; }
.btn.warn:hover { background:#a16207; }

/* Cards & panels */
.cards-grid { display:grid; grid-template-columns:repeat(auto-fit, minmax(180px,1fr)); gap:14px; }
.card { background:#1b1f27; border:1px solid #2a3140; border-radius:14px; padding:16px 16px 18px; box-shadow:0 10px 28px -14px rgba(0,0,0,.6); }
.card.stat .card-title { color:#9aa4b2; font-size:12px; text-transform:uppercase; letter-spacing:.4px; margin:0 0 6px; }
.card.stat .card-value { font-size:14px; font-weight:600; }
.progress { width:100%; height:8px; background:#0f1320; border:1px solid #273144; border-radius:999px; overflow:hidden; }
.progress .bar { height:100%; background:linear-gradient(90deg, #dc2626, #ef4444); }

.two-col { display:grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap:16px; }
.panel-head { display:flex; align-items:flex-end; justify-content:space-between; margin:-4px 0 10px; }
.panel h2 { margin:0; font-size:16px; font-weight:700; }
.list { list-style:none; padding:0; margin:0; display:flex; flex-direction:column; gap:12px; }
.list.cards-flow { display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:12px; }
.item { background:#12161c; border:1px solid #232a35; border-radius:12px; padding:12px 12px 10px; }
.item .row { display:flex; align-items:center; justify-content:space-between; }
.item .strong { font-weight:700; }
.item .content { margin:8px 0 2px; color:#e5e7eb; }
.empty { color:#9aa4b2; font-size:13px; }

.action-row { display:flex; gap:10px; flex-wrap:wrap; }
.actions-inline { display:flex; gap:8px; margin-top:8px; flex-wrap:wrap; }
.actions-inline .btn { padding:6px 10px; border-radius:8px; font-size:12px; }
.media-thumb { margin:8px 0 6px; }
.media-thumb img { max-width:100%; height:auto; display:block; border-radius:10px; border:1px solid #232a35; }

/* Responsive */
@media (max-width: 860px) {
  .two-col { grid-template-columns: 1fr; }
  .hero { align-items:flex-start; flex-direction:column; }
  .hero-actions { align-self:flex-end; }
}
</style>
@endsection

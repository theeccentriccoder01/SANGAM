<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Search People</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link href="{{ asset('css/social/college-dashboard.css') }}" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="{{ asset('js/components/header.js') }}"></script>
</head>
<body>
@include('components.social.header')

<main class="main-layout" style="margin-top: 60px;">
    <!-- Left: Filters -->
    <aside class="left-sidebar">
        <form method="GET" action="{{ route('users.search') }}" class="filter-card">
            <h3 class="filter-title">Filters</h3>
            <div class="filter-group">
                <label for="q">Name</label>
                <input id="q" name="q" type="text" class="input" value="{{ $query }}" placeholder="Type a name" />
            </div>
            <div class="filter-group">
                <label for="type">User Type</label>
                <select id="type" name="type" class="input">
                    <option value="">All</option>
                    <option value="student" {{ $userType === 'student' ? 'selected' : '' }}>Student</option>
                    <option value="alumni" {{ $userType === 'alumni' ? 'selected' : '' }}>Alumni</option>
                    <option value="faculty" {{ $userType === 'faculty' ? 'selected' : '' }}>Faculty</option>
                </select>
            </div>
            <div class="filter-group">
                <label for="location">Location</label>
                <input id="location" name="location" type="text" class="input" value="{{ $location }}" placeholder="City, state, country" />
            </div>
            <div class="filter-row">
                <div class="filter-group">
                    <label for="graduation_year">Grad Year</label>
                    <input id="graduation_year" name="graduation_year" type="text" class="input" value="{{ $graduationYear ?? '' }}" placeholder="2022" />
                </div>
                <div class="filter-group">
                    <label for="field_of_study">Field</label>
                    <input id="field_of_study" name="field_of_study" type="text" class="input" value="{{ $fieldOfStudy ?? '' }}" placeholder="Course/Dept" />
                </div>
            </div>
            <div class="filter-row">
                <div class="filter-group">
                    <label for="current_company">Company</label>
                    <input id="current_company" name="current_company" type="text" class="input" value="{{ $currentCompany ?? '' }}" placeholder="Company" />
                </div>
                <div class="filter-group">
                    <label for="industry">Industry</label>
                    <input id="industry" name="industry" type="text" class="input" value="{{ $industry ?? '' }}" placeholder="e.g., Software" />
                </div>
            </div>
            <div class="filter-row">
                <label class="checkbox">
                    <input type="checkbox" id="looking_for_job" name="looking_for_job" value="1" {{ !empty($lookingForJob) ? 'checked' : '' }}>
                    <span>Looking for job</span>
                </label>
            </div>
            <div class="filter-row">
                <label class="checkbox">
                    <input type="checkbox" id="open_to_mentor" name="open_to_mentor" value="1" {{ !empty($openToMentor) ? 'checked' : '' }}>
                    <span>Open to mentor</span>
                </label>
            </div>
            <div class="filter-actions">
                <button type="submit" class="btn btn-primary-small">Apply</button>
                <a href="{{ route('users.search') }}" class="btn btn-secondary-small">Reset</a>
            </div>
        </form>
    </aside>

    <!-- Center: Results -->
    <section class="center-feed loading" id="results">
        <!-- Skeleton while loading -->
        <div class="skeleton-list" aria-hidden="true">
            @for($i=0; $i<6; $i++)
            <div class="skeleton-item">
                <div class="skeleton-avatar"></div>
                <div class="skeleton-lines">
                    <div class="skeleton-line w-60"></div>
                    <div class="skeleton-sub">
                        <div class="skeleton-pill"></div>
                        <div class="skeleton-dot"></div>
                        <div class="skeleton-line w-30"></div>
                        <div class="skeleton-dot"></div>
                        <div class="skeleton-line w-20"></div>
                    </div>
                    <div class="skeleton-line w-80"></div>
                </div>
                <div class="skeleton-actions">
                    <div class="skeleton-btn"></div>
                    <div class="skeleton-btn"></div>
                </div>
            </div>
            @endfor
        </div>
        <div class="results-head">
            <div class="results-count">{{ $users->total() }} {{ Str::plural('result', $users->total()) }}</div>
            @if($users->total() > 0)
                <div class="results-meta">Showing {{ $users->firstItem() }}–{{ $users->lastItem() }}</div>
            @endif
        </div>

        @if($users->total() > 0)
            <div class="user-list">
                @foreach($users as $user)
                    <div class="user-item">
                        <a class="avatar" href="{{ route('users.show', $user) }}">
                            <img src="{{ $user->profile_picture_url }}" alt="{{ $user->name }}">
                            @if($user->is_online)
                                <span class="dot"></span>
                            @endif
                        </a>
                        <div class="user-info">
                            <a class="name" href="{{ route('users.show', $user) }}">{{ $user->name }}</a>
                            <div class="sub">
                                <span class="pill type-{{ $user->user_type }}">{{ ucfirst($user->user_type) }}</span>
                                @if($user->location || $user->current_city)
                                    <span class="sep">•</span>
                                    <span class="muted">{{ $user->location ?? $user->current_city }}</span>
                                @endif
                                @if($user->company_name || $user->current_company)
                                    <span class="sep">•</span>
                                    <span class="muted">{{ $user->company_name ?? $user->current_company }}</span>
                                @endif
                            </div>
                            @if($user->bio)
                                <div class="bio">{{ Str::limit($user->bio, 90) }}</div>
                            @endif
                        </div>
                        <div class="user-actions">
                            <a class="btn btn-light-small" href="{{ route('users.show', $user) }}">View</a>
                            @auth
                                @if(Auth::id() !== $user->id)
                                    @php $isFollowing = Auth::user()->following()->where('users.id', $user->id)->exists(); @endphp
                                    <form method="POST" action="{{ route('users.follow', $user) }}">
                                        @csrf
                                        <button type="submit" class="btn {{ $isFollowing ? 'btn-secondary-small' : 'btn-primary-small' }}">
                                            {{ $isFollowing ? 'Unfollow' : 'Follow' }}
                                        </button>
                                    </form>
                                @endif
                            @endauth
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="pagination-row">
                {{ $users->appends(request()->query())->links('pagination::bootstrap-4') }}
            </div>
        @else
            <div class="empty">
                <div class="icon"><i class="fas fa-search"></i></div>
                <div class="title">No people found</div>
                <div class="text">
                    @if($query || $userType || $location || ($filtersApplied ?? false))
                        Try adjusting your filters or clear them to broaden your search.
                    @else
                        Start by entering a name in the header search or use filters on the left.
                    @endif
                </div>
            </div>

            @if(($filtersApplied ?? false) && isset($fallbackUsers) && $fallbackUsers->count() > 0)
                <div class="results-head" style="margin-top: 16px;">
                    <div class="results-count">Similar name matches</div>
                </div>
                <div class="user-list">
                    @foreach($fallbackUsers as $user)
                        <div class="user-item">
                            <a class="avatar" href="{{ route('users.show', $user) }}">
                                <img src="{{ $user->profile_picture_url }}" alt="{{ $user->name }}">
                            </a>
                            <div class="user-info">
                                <a class="name" href="{{ route('users.show', $user) }}">{{ $user->name }}</a>
                                <div class="sub">
                                    <span class="pill type-{{ $user->user_type }}">{{ ucfirst($user->user_type) }}</span>
                                </div>
                            </div>
                            <div class="user-actions">
                                <a class="btn btn-light-small" href="{{ route('users.show', $user) }}">View</a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        @endif
    </section>
</main>

<style>
/* Two panel layout aligning with dashboard */
.filter-card{background:var(--surface,#fff);border:1px solid var(--border,#e5e7eb);border-radius:12px;padding:14px;position:sticky;top:84px}
.filter-title{font-size:14px;color:var(--text,#111827);margin:4px 0 8px;font-weight:600}
.filter-group{display:flex;flex-direction:column;margin-bottom:10px;min-width:0}
.filter-row{display:flex;gap:10px;margin-bottom:8px}
.input{border:1px solid var(--border,#e5e7eb);border-radius:8px;padding:8px 10px;font-size:13px;background:var(--surface,#fff);color:var(--text,#111827);width:100%;box-sizing:border-box}
.checkbox{display:flex;gap:8px;align-items:center;color:var(--text-secondary,#6b7280);font-size:13px}
.filter-actions{display:flex;gap:8px;margin-top:8px}
.left-sidebar{overflow:visible}

.results-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:10px}
.results-count{font-weight:600;color:var(--text,#111827)}
.results-meta{color:var(--text-secondary,#6b7280);font-size:12px}

.user-list{display:flex;flex-direction:column;gap:10px}
.user-item{display:grid;grid-template-columns:48px 1fr auto;gap:12px;align-items:center;background:var(--surface,#fff);border:1px solid var(--border,#e5e7eb);border-radius:12px;padding:10px}
.avatar{position:relative;display:block;width:48px;height:48px}
.avatar img{width:48px;height:48px;border-radius:50%;object-fit:cover;border:1px solid var(--border,#e5e7eb)}
.avatar .dot{position:absolute;right:-2px;bottom:-2px;width:12px;height:12px;background:#10b981;border:2px solid #fff;border-radius:50%}
.user-info .name{font-weight:600;color:var(--text,#111827);text-decoration:none}
.user-info .sub{margin-top:2px;font-size:12px;color:var(--text-secondary,#6b7280);display:flex;align-items:center;gap:6px;flex-wrap:wrap}
.user-info .bio{margin-top:6px;font-size:12px;color:var(--text-secondary,#6b7280)}
.sep{color:var(--border,#e5e7eb)}
.pill{font-size:11px;padding:2px 6px;border-radius:999px;border:1px solid var(--border,#e5e7eb);background:var(--muted,#f9fafb);color:var(--text-secondary,#6b7280)}
.pill.type-student{border-color:#bfdbfe;color:#1d4ed8}
.pill.type-alumni{border-color:#fde68a;color:#b45309}
.pill.type-faculty{border-color:#99f6e4;color:#0f766e}
.user-actions{display:flex;align-items:center;gap:8px}
.btn{border:1px solid var(--border,#e5e7eb);border-radius:8px;padding:6px 10px;font-size:12px;cursor:pointer;text-decoration:none}
.btn-primary-small{background:var(--primary,#2563eb);border-color:var(--primary,#2563eb);color:#fff}
.btn-secondary-small{background:#fff;color:var(--text,#111827)}
.btn-light-small{background:#fff;color:var(--text,#111827)}
.pagination-row{display:flex;justify-content:center;margin-top:12px}

.empty{background:var(--surface,#fff);border:1px solid var(--border,#e5e7eb);border-radius:12px;padding:24px;text-align:center;color:var(--text-secondary,#6b7280)}
.empty .icon{font-size:28px;margin-bottom:8px}
.empty .title{font-weight:600;color:var(--text,#111827);margin-bottom:4px}
.empty .text{font-size:13px}

@media (max-width: 900px){
  .filter-row{flex-direction:column}
}

/* Skeleton loading styles */
.center-feed.loading .user-list,
.center-feed.loading .empty,
.center-feed.loading .pagination-row{display:none}
.skeleton-list{display:none}
.center-feed.loading .skeleton-list{display:flex;flex-direction:column;gap:10px}
.skeleton-item{display:grid;grid-template-columns:48px 1fr auto;gap:12px;align-items:center;background:var(--surface,#fff);border:1px solid var(--border,#e5e7eb);border-radius:12px;padding:10px}
.skeleton-avatar{width:48px;height:48px;border-radius:50%;background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 37%,#f3f4f6 63%);background-size:400% 100%;animation:shimmer 1.4s ease infinite}
.skeleton-lines{display:flex;flex-direction:column;gap:8px}
.skeleton-line{height:10px;border-radius:6px;background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 37%,#f3f4f6 63%);background-size:400% 100%;animation:shimmer 1.4s ease infinite}
.skeleton-sub{display:flex;align-items:center;gap:8px}
.skeleton-pill{height:16px;width:64px;border-radius:999px;background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 37%,#f3f4f6 63%);background-size:400% 100%;animation:shimmer 1.4s ease infinite}
.skeleton-dot{width:6px;height:6px;border-radius:50%;background:#e5e7eb}
.skeleton-actions{display:flex;align-items:center;gap:8px}
.skeleton-btn{height:28px;width:70px;border-radius:8px;background:linear-gradient(90deg,#f3f4f6 25%,#e5e7eb 37%,#f3f4f6 63%);background-size:400% 100%;animation:shimmer 1.4s ease infinite}
.w-20{width:20%}.w-30{width:30%}.w-40{width:40%}.w-60{width:60%}.w-80{width:80%}
@keyframes shimmer{0%{background-position:100% 0}100%{background-position:-100% 0}}
</style>

<script>
// Toggle skeleton during navigation and filter submits
document.addEventListener('DOMContentLoaded', function(){
    var resultsEl = document.getElementById('results');
    if(resultsEl){ resultsEl.classList.remove('loading'); }

    var forms = document.querySelectorAll('form[action*="/users/search"]');
    forms.forEach(function(f){
        f.addEventListener('submit', function(){
            if(resultsEl){ resultsEl.classList.add('loading'); }
        });
    });

    var pagelinks = document.querySelectorAll('.pagination-row a');
    pagelinks.forEach(function(a){
        a.addEventListener('click', function(){
            if(resultsEl){ resultsEl.classList.add('loading'); }
        });
    });
});
</script>

</body>
</html>

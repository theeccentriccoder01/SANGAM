<div class="profile-spa">
    <div class="post-card hover-lift" style="padding:0; overflow:hidden;">
        <div style="display:flex; align-items:center; justify-content:space-between; padding:12px 16px; border-bottom:1px solid var(--border-light); background:#fff;">
            <div style="display:flex; align-items:center; gap:12px;">
                <button type="button" class="action-pill" id="spa-back-to-feed" style="display:flex; align-items:center; gap:6px;">
                    <svg class="lucide" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/><line x1="9" y1="12" x2="21" y2="12"/></svg>
                    <span>Back to feed</span>
                </button>
                <h3 style="margin:0; font-family: var(--font-ui, 'Sansation', ui-sans-serif);">Profile</h3>
            </div>
            @if(Auth::id() === $user->id)
                <a href="{{ route('profile.edit') }}" class="action-pill" style="text-decoration:none;">Edit</a>
            @endif
        </div>

        <div style="display:grid; grid-template-columns: 96px 1fr auto; gap:16px; padding:16px; align-items:start;">
            <div>
                <img src="{{ $user->profile_picture_url ?? asset('images/avatar5.png') }}" alt="{{ $user->name }}" onerror="this.onerror=null;this.src='{{ asset('images/avatar5.png') }}'" style="width:96px; height:96px; border-radius:12px; object-fit:cover; border:1px solid var(--border-light);">
            </div>
            <div>
                <div style="font-size:18px; font-weight:600; color:var(--text-primary); font-family: var(--font-ui, 'Sansation');">{{ $user->name ?: '—' }}</div>
                <div style="margin-top:4px; color:var(--text-secondary);">{{ $user->bio ?: '—' }}</div>
                <div style="display:flex; gap:8px; margin-top:12px; flex-wrap:wrap;">
                    @php
                        $postsCount = method_exists($user, 'posts') ? $user->posts()->count() : 0;
                        $followersCount = method_exists($user,'followers') ? $user->followers()->count() : 0;
                        $followingCount = method_exists($user,'following') ? $user->following()->count() : 0;
                    @endphp
                    <span class="chip">{{ $postsCount }} {{ Str::plural('Post', $postsCount) }}</span>
                    <span class="chip">{{ $followersCount }} Followers</span>
                    <span class="chip">{{ $followingCount }} Following</span>
                </div>
            </div>
            <div style="display:flex; gap:8px; align-items:center;">
                @if(Auth::id() === $user->id)
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="action-pill" style="color:#b91c1c; text-decoration:none;">Logout</button>
                    </form>
                @else
                    @php $isFollowing = Auth::check() ? Auth::user()->following()->where('users.id', $user->id)->exists() : false; @endphp
                    <form method="POST" action="{{ route('users.follow', $user) }}">
                        @csrf
                        <button type="submit" class="action-pill">{{ $isFollowing ? 'Unfollow' : 'Follow' }}</button>
                    </form>
                @endif
            </div>
        </div>

        @php
            $loc = $user->location ?? $user->current_city ?? $user->hometown;
            $dob = $user->date_of_birth instanceof \Carbon\Carbon ? $user->date_of_birth : ( $user->date_of_birth ? \Carbon\Carbon::parse($user->date_of_birth) : null );
            $dobFormatted = $dob ? $dob->format('d M Y') : null;
            $role = $user->user_type;
        @endphp

        <div style="padding:0 16px 16px;">
            <div class="post-card" style="margin:0;">
                <div style="display:grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap:12px;">
                    <div>
                        <div class="label">Email</div>
                        <div class="field">{{ $user->email ?: '—' }}</div>
                    </div>
                    <div>
                        <div class="label">Phone</div>
                        <div class="field">{{ $user->phone_number ?: '—' }}</div>
                    </div>
                    <div>
                        <div class="label">Location</div>
                        <div class="field">{{ $loc ?: '—' }}</div>
                    </div>
                    <div>
                        <div class="label">Date of birth</div>
                        <div class="field">{{ $dobFormatted ?: '—' }}</div>
                    </div>

                    @if($user->department)
                    <div>
                        <div class="label">Department</div>
                        <div class="field">{{ $user->department }}</div>
                    </div>
                    @endif
                    @if($user->degree)
                    <div>
                        <div class="label">Degree</div>
                        <div class="field">{{ $user->degree }}</div>
                    </div>
                    @endif
                    @if($user->field_of_study)
                    <div>
                        <div class="label">Field of Study</div>
                        <div class="field">{{ $user->field_of_study }}</div>
                    </div>
                    @endif
                    @if($user->graduation_year)
                    <div>
                        <div class="label">Graduation Year</div>
                        <div class="field">{{ $user->graduation_year }}</div>
                    </div>
                    @endif

                    @if($role === 'student')
                        @if($user->current_course)
                        <div>
                            <div class="label">Course</div>
                            <div class="field">{{ $user->current_course }}</div>
                        </div>
                        @endif
                        @if($user->year_of_study)
                        <div>
                            <div class="label">Year</div>
                            <div class="field">{{ $user->year_of_study }}</div>
                        </div>
                        @endif
                        @if($user->cgpa)
                        <div>
                            <div class="label">CGPA</div>
                            <div class="field">{{ $user->cgpa }}</div>
                        </div>
                        @endif
                        @if($user->specialization)
                        <div>
                            <div class="label">Specialization</div>
                            <div class="field">{{ $user->specialization }}</div>
                        </div>
                        @endif
+                    @endif
+
+                    @if($role === 'faculty')
+                        @if($user->subjects_teaching)
+                        <div>
+                            <div class="label">Subjects</div>
+                            <div class="field">{{ $user->subjects_teaching }}</div>
+                        </div>
+                        @endif
+                        @if($user->research_areas)
+                        <div>
+                            <div class="label">Research</div>
+                            <div class="field">{{ $user->research_areas }}</div>
+                        </div>
+                        @endif
+                        @if($user->publications)
+                        <div>
+                            <div class="label">Publications</div>
+                            <div class="field">{{ $user->publications }}</div>
+                        </div>
+                        @endif
+                        @if($user->administrative_roles)
+                        <div>
+                            <div class="label">Roles</div>
+                            <div class="field">{{ $user->administrative_roles }}</div>
+                        </div>
+                        @endif
+                    @endif
+
+                    @if($role === 'alumni')
+                        @if($user->current_job_title)
+                        <div>
+                            <div class="label">Job Title</div>
+                            <div class="field">{{ $user->current_job_title }}</div>
+                        </div>
+                        @endif
+                        @if($user->current_company)
+                        <div>
+                            <div class="label">Company</div>
+                            <div class="field">{{ $user->current_company }}</div>
+                        </div>
+                        @endif
+                    @endif
+                </div>
+            </div>
+        </div>
+
+        <div style="padding:16px;">
+            <h4 style="margin:0 0 12px; font-family: var(--font-ui, 'Sansation');">Posts</h4>
+            <div class="posts-grid">
+                @forelse($posts as $post)
+                    <a href="#" class="grid-item" data-post-id="{{ $post->id }}" style="text-decoration:none;">
+                        @if($post->media_url && $post->media_type === 'image')
+                            <img src="{{ $post->media_url }}" alt="Post image" class="grid-thumb">
+                        @else
+                            <div class="grid-thumb" style="display:flex; align-items:center; justify-content:center; background:#f3f4f6; color:#6b7280; font-size:12px;">{{ Str::limit($post->content, 50) }}</div>
+                        @endif
+                        <div class="grid-meta">
+                            <span><span class="like-number">{{ $post->likes_count }}</span> Likes</span>
+                            <span>{{ $post->comments_count }} {{ Str::plural('comment', $post->comments_count) }}</span>
+                        </div>
+                    </a>
+                @empty
+                    <p class="text-muted">No posts yet.</p>
+                @endforelse
+            </div>
+            <div style="margin-top:12px;">{{ $posts->links() }}</div>
+        </div>
+    </div>
+</div>
+
+<style>
+/* Scoped to SPA container */
+.profile-spa .label { font-size: 12px; color: var(--text-secondary); }
+.profile-spa .field { font-size: 14px; color: var(--text-primary); margin-top: 2px; }
+.profile-spa .chip { background:#f9fafb; border:1px solid #e5e7eb; color:#374151; border-radius:9999px; padding:2px 8px; font-size:12px; }
+.profile-spa .posts-grid { display:grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap:8px; }
+.profile-spa .grid-item { position:relative; border:1px solid #e5e7eb; border-radius:8px; overflow:hidden; background:#fff; }
+.profile-spa .grid-thumb { width:100%; height:120px; object-fit:cover; display:block; }
+.profile-spa .grid-meta { position:absolute; left:0; right:0; bottom:0; background:linear-gradient(transparent, rgba(0,0,0,.45)); color:#fff; padding:6px 8px; display:flex; justify-content:space-between; font-size:12px; }
+@media (max-width: 768px) {
+  .profile-spa .posts-grid { grid-template-columns: repeat(2, minmax(0,1fr)); }
+}
+</style>

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\OnboardingController;
use App\Http\Controllers\ClubController;
use App\Http\Controllers\ClubApplicationController;
use App\Http\Controllers\ClubApplicationAdminController;
use App\Http\Controllers\AdminModerationController;
use App\Http\Controllers\CommunityController;
use App\Http\Controllers\AdminCommunityController;

// ==========================================
// PUBLIC ROUTES (No Authentication Required)
// ==========================================

// Landing page route: redirect root to globe
Route::get('/', function(){
    return redirect('/globe');
})->name('landing_page');

// Legacy path redirect to canonical about page
Route::get('/about_us', function(){ return redirect('/aboutus', 301); });

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->middleware('guest')->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1')->name('login.submit');

// Onboarding Routes (Protected - only for logged in users)
Route::middleware(['auth'])->group(function () {
    // New single-page onboarding UI
    Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding.show');

    // JSON endpoints used by the SPA-like onboarding page
    Route::post('/onboarding/password', [OnboardingController::class, 'setPassword'])
        ->middleware('throttle:20,1')
        ->name('onboarding.password');
    Route::post('/onboarding/profile', [OnboardingController::class, 'saveProfile'])
        ->middleware('throttle:30,1')
        ->name('onboarding.profile');
    Route::post('/onboarding/profile-picture', [OnboardingController::class, 'uploadProfilePicture'])
        ->middleware('throttle:10,1')
        ->name('onboarding.profile_picture');
    Route::post('/onboarding/complete', [OnboardingController::class, 'complete'])
        ->middleware('throttle:20,1')
        ->name('onboarding.complete');
});

// Static Public Pages
Route::get('/aboutus', function () {
    return view('aboutus');
});

// Globe visualization (public for non-admins only)
Route::get('/globe', function () {
    return view('globe');
})->middleware('nonadmin');

Route::get('/gallery', function () {
    return view('gallary');
});

Route::get('/placement-news', function () {
    return view('placement_news');
});

Route::get('/alumni-assist', function () {
    return view('alumni_assist');
});

// Calendar page (public) - clean path; keep legacy typo as redirect
Route::get('/calendar', function () { return view('calendar'); })->name('calendar');
Route::get('/calander', function(){ return redirect()->route('calendar'); });

// Alumni Assist Public Routes
Route::view('/alumni-assist/objective', 'Alumni-Assist-SUBS.objective_index')->name('alumni.objective');
Route::view('/alumni-assist/committees', 'Alumni-Assist-SUBS.committees_index')->name('alumni.committees');
Route::view('/alumni-assist/BeAMember', 'Alumni-Assist-SUBS.BeAMember_index')->name('alumni.BeAMember');
Route::view('/alumni-assist/campusvisit', 'Alumni-Assist-SUBS.campusvisit_index')->name('alumni.campusvisit');
Route::view('/alumni-assist/mentorship', 'Alumni-Assist-SUBS.mentorship_index')->name('alumni.mentorship');
Route::view('/alumni-assist/volunteer', 'Alumni-Assist-SUBS.volunteer_index')->name('alumni.volunteer');
Route::view('/alumni-assist/Contact', 'Alumni-Assist-SUBS.Contact_index')->name('alumni.Contact');
Route::view('/alumni-assist/sponsorship', 'Alumni-Assist-SUBS.sponsorship_index')->name('alumni.sponsorship');

// Display events on landing page (public)
Route::get('/events', [EventController::class, 'index'])->name('events.index');

// Registration Route (Public)
Route::get('/register', [AuthController::class, 'showRegistrationForm'])->middleware('guest')->name('register');
Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:6,1')->name('register.submit');

// ==========================================
// ADMIN ROUTES (Admin Authentication Required)
// ==========================================

// Admin login now unified with normal login (identifier can be admin email/name)

// Protected Admin Routes
Route::middleware(['auth', 'admin'])->group(function () {
    // Admin Dashboard
    Route::get('/admin/dashboard', [AdminAuthController::class, 'dashboard'])->name('admin.dashboard');

    // Admin Logout (POST-only + modest throttle)
    Route::post('/admin-logout', [AdminAuthController::class, 'logout'])
        ->middleware('throttle:30,1')
        ->name('admin.logout');

    // Event Management
    Route::get('/admin/events', [EventController::class, 'adminIndex'])->name('admin.events.index');
    Route::get('/admin/events/create', [EventController::class, 'create'])->name('admin.events.create');

    // Club applications review
    Route::get('/admin/club-applications', [ClubApplicationAdminController::class,'index'])->name('admin.clubs.applications.index');
    Route::post('/admin/club-applications/{application}/approve', [ClubApplicationAdminController::class,'approve'])->name('admin.clubs.applications.approve');
    Route::post('/admin/club-applications/{application}/reject', [ClubApplicationAdminController::class,'reject'])->name('admin.clubs.applications.reject');

    // Clubs CRUD (Admin)
    Route::get('/admin/clubs', [\App\Http\Controllers\AdminClubController::class, 'index'])->name('admin.clubs.index');
    Route::get('/admin/clubs/create', [\App\Http\Controllers\AdminClubController::class, 'create'])->name('admin.clubs.create');
    Route::post('/admin/clubs', [\App\Http\Controllers\AdminClubController::class, 'store'])->name('admin.clubs.store');
    Route::get('/admin/clubs/{club}/edit', [\App\Http\Controllers\AdminClubController::class, 'edit'])->name('admin.clubs.edit');
    Route::put('/admin/clubs/{club}', [\App\Http\Controllers\AdminClubController::class, 'update'])->name('admin.clubs.update');
    Route::delete('/admin/clubs/{club}', [\App\Http\Controllers\AdminClubController::class, 'destroy'])->name('admin.clubs.destroy');
    Route::post('/admin/events', [EventController::class, 'store'])->name('admin.events.store');
    Route::get('/admin/events/{event}/edit', [EventController::class, 'edit'])->name('admin.events.edit');
    Route::put('/admin/events/{event}', [EventController::class, 'update'])->name('admin.events.update');
    Route::delete('/admin/events/{event}', [EventController::class, 'destroy'])->name('admin.events.destroy');

    // User Management
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin.users');
    // Admin User Detail
    Route::get('/admin/users/{user}', [AdminUserController::class, 'show'])->name('admin.users.show');
    Route::post('/admin/users/store', [AdminUserController::class, 'store'])->name('admin.users.store');
    Route::post('/admin/users/import', [AdminUserController::class, 'import'])->name('admin.users.import');
    Route::delete('/admin/users/{id}', [AdminUserController::class, 'destroy'])->name('admin.users.destroy');
    Route::put('/admin/users/ban/{id}', [AdminUserController::class, 'ban'])->name('admin.users.ban');
    Route::put('/admin/users/unban/{id}', [AdminUserController::class, 'unban'])->name('admin.users.unban');
    Route::post('/admin/users/{id}/force-logout', [AdminUserController::class, 'forceLogout'])->name('admin.users.force-logout');

    // Communities moderation (Admin)
    Route::get('/admin/communities', [AdminCommunityController::class, 'index'])->name('admin.communities.index');
    Route::post('/admin/communities/{community}/approve', [AdminCommunityController::class, 'approve'])->name('admin.communities.approve');
    Route::post('/admin/communities/{community}/reject', [AdminCommunityController::class, 'reject'])->name('admin.communities.reject');

    // Moderation routes
    $moderationThrottle = app()->environment('production') ? '30,1' : '240,1';
    Route::get('/admin/moderation/posts', function () { return view('admin.moderation.posts'); })->name('admin.moderation.posts');
    Route::post('/admin/posts/{post}/hide', [AdminModerationController::class, 'hidePost'])->middleware("throttle:$moderationThrottle")->name('admin.posts.hide');
    Route::post('/admin/posts/{post}/unhide', [AdminModerationController::class, 'unhidePost'])->middleware("throttle:$moderationThrottle")->name('admin.posts.unhide');
    Route::post('/admin/posts/{post}/flag', [AdminModerationController::class, 'flagPost'])->middleware("throttle:$moderationThrottle")->name('admin.posts.flag');
    Route::post('/admin/posts/{post}/unflag', [AdminModerationController::class, 'unflagPost'])->middleware("throttle:$moderationThrottle")->name('admin.posts.unflag');
    Route::post('/admin/comments/{comment}/hide', [AdminModerationController::class, 'hideComment'])->middleware("throttle:$moderationThrottle")->name('admin.comments.hide');
    Route::post('/admin/comments/{comment}/unhide', [AdminModerationController::class, 'unhideComment'])->middleware("throttle:$moderationThrottle")->name('admin.comments.unhide');
});

// ==========================================
// USER ROUTES (User Authentication Required)
// ==========================================

Route::middleware(['auth'])->group(function () {
    // User Logout
    Route::post('/logout', [AuthController::class, 'logout'])->middleware('throttle:60,1')->name('logout');

    // Social Media Platform Routes - College Dashboard
    Route::get('/dashboard', function () {
        // For testing, let's use a default user or handle unauthenticated case
        $user = Auth::user();

        if (!$user) {
            // For demo purposes, let's get the first user
            $user = \App\Models\User::first();
            if (!$user) {
                return redirect('/login')->with('error', 'Please log in to access the dashboard');
            }
        }

        // Get real data from database with proper security
        // Feed: show ONLY posts from users you follow (accepted). If following no one, show none.
        $followingIds = \App\Models\Follow::where('follower_id', $user->id)
            ->where('status', 'accepted')
            ->pluck('following_id');

        $posts = \App\Models\Post::with(['user:id,name,user_type,department,profile_picture', 'comments.user:id,name,profile_picture'])
            ->withCount(['likes', 'comments'])
            ->notHidden()
            ->where(function($q) use ($followingIds, $user){
                // Show your own posts (including private)
                $q->where('user_id', $user->id)
                  // Or posts from people you follow, but only if public or friends
                  ->orWhere(function($q2) use ($followingIds) {
                      $q2->whereIn('user_id', $followingIds)
                         ->whereIn('visibility', ['public', 'friends']);
                  });
            })
            ->latest()
            ->limit(15)
            ->get();

        $stories = \App\Models\Story::with('user:id,name,profile_picture')
            ->where('expires_at', '>', now())
            ->where('user_id', '!=', 0) // Basic validation
            ->latest()
            ->limit(10)
            ->get();

        // Get user stats (using safe methods with proper filtering)
        $userStats = [
            'connectionsCount' => \App\Models\Follow::where('follower_id', $user->id)
                ->where('status', 'accepted')
                ->count() + \App\Models\Follow::where('following_id', $user->id)
                ->where('status', 'accepted')
                ->count(),
            'postsCount' => \App\Models\Post::where('user_id', $user->id)->count(),
            'profileViewsCount' => rand(50, 300), // Mock for now
        ];

        // Get recent activity counts with proper validation
        $recentActivity = [
            'pendingConnectionsCount' => \App\Models\Follow::where('following_id', $user->id)
                ->where('status', 'pending')
                ->count(),
            'unreadMessagesCount' => \App\Models\Message::where('receiver_id', $user->id)
                ->where('is_read', false)
                ->count(),
            'unreadNotificationsCount' => \App\Models\Notification::where('user_id', $user->id)
                ->whereNull('read_at')
                ->count(),
        ];

        // Mentorship widgets data
        $mentorCard = null;
        $menteesList = collect();
        $userTypeLower = strtolower((string)($user->user_type ?? ''));
        if ($userTypeLower === 'student') {
            // Find accepted mentorship for this student
            $accepted = \App\Models\MentorshipRequest::with(['program.mentor:id,name,department,profile_picture'])
                ->where('student_id', $user->id)
                ->where('status','accepted')
                ->latest()->first();
            if ($accepted && $accepted->program && $accepted->program->mentor) {
                $m = $accepted->program->mentor;
                $mentorCard = [
                    'name' => $m->name,
                    'role' => $m->department ?? 'Mentor',
                    'avatar' => $m->profile_picture_url ?? asset('images/avatar5.png'),
                ];
            }
        } elseif (in_array($userTypeLower, ['faculty','alumni'], true)) {
            // List mentees for programs mentored by this user where request accepted
            $menteesList = \App\Models\MentorshipRequest::with(['student:id,name,profile_picture'])
                ->whereHas('program', fn($q) => $q->where('mentor_id', $user->id))
                ->where('status','accepted')
                ->latest()
                ->limit(5)
                ->get()
                ->map(function($r){
                    return [
                        'name' => optional($r->student)->name,
                        'avatar' => optional($r->student)->profile_picture_url ?? asset('images/avatar5.png'),
                    ];
                });
        }

        // Upcoming events (limit 3)
        $upcomingEvents = \App\Models\Event::active()->upcoming()
            ->orderBy('date')
            ->orderBy('time')
            ->limit(3)
            ->get();

        // Recent Chats: most recent conversations with mutual connections
        $followingIds = \App\Models\Follow::where('follower_id', $user->id)
            ->where('status', 'accepted')
            ->pluck('following_id')
            ->toArray();

        $mutualIds = \App\Models\Follow::whereIn('follower_id', $followingIds)
            ->where('following_id', $user->id)
            ->where('status', 'accepted')
            ->pluck('follower_id')
            ->toArray();

        $contacts = \App\Models\User::whereIn('id', $mutualIds)
            ->where('banned', false)
            ->get(['id','name','profile_picture','online_status']);

        $recentChats = $contacts->map(function ($u) use ($user) {
                $last = \App\Models\Message::conversation($user->id, $u->id)
                    ->latest('created_at')
                    ->first();
                if (! $last) {
                    return null; // skip contacts without messages for "Recent"
                }
                $unread = \App\Models\Message::where('sender_id', $u->id)
                    ->where('receiver_id', $user->id)
                    ->where('is_read', false)
                    ->count();

                return [
                    'id' => $u->id,
                    'name' => $u->name,
                    'photo' => $u->profile_picture_url ?? asset('images/avatar5.png'),
                    'last_message' => $last->message,
                    'last_time' => $last->created_at, // Carbon
                    'unread_count' => $unread,
                    'online_status' => $u->online_status ?? 'offline',
                ];
            })
            ->filter()
            ->sortByDesc(fn($c) => $c['last_time'])
            ->values();

        return view('social.college-dashboard', compact('posts', 'stories', 'userStats', 'recentActivity','mentorCard','menteesList','userTypeLower','upcomingEvents','recentChats'));
    })->name('dashboard')->middleware(['onboarded','nonadmin']);

    // CSRF-protected social media routes with environment-aware rate limiting
    $postsThrottle    = app()->environment('production') ? '15,1'  : '120,1'; // posts per minute
    $likesThrottle    = app()->environment('production') ? '120,1' : '600,1'; // likes per minute
    $commentsThrottle = app()->environment('production') ? '30,1'  : '300,1'; // comments per minute
    $deletesThrottle  = app()->environment('production') ? '10,1'  : '100,1'; // deletions per minute

    Route::post('/posts', [App\Http\Controllers\PostController::class, 'store'])
        ->middleware("throttle:$postsThrottle")
        ->middleware('nonadmin')
        ->name('posts.store');
    Route::post('/posts/{post}/like', [App\Http\Controllers\PostController::class, 'toggleLike'])
        ->middleware("throttle:$likesThrottle")
        ->middleware('nonadmin')
        ->name('posts.like');
    Route::post('/posts/{post}/comment', [App\Http\Controllers\PostController::class, 'addComment'])
        ->middleware("throttle:$commentsThrottle")
        ->middleware('nonadmin')
        ->name('posts.comment');
    // Share a post (session-auth friendly, CSRF protected)
    $sharesThrottle = app()->environment('production') ? '30,1' : '300,1';
    Route::post('/posts/{post}/share', [App\Http\Controllers\PostController::class, 'sharePost'])
        ->middleware("throttle:$sharesThrottle")
        ->middleware('nonadmin')
        ->name('posts.share');
    Route::delete('/posts/{post}', [App\Http\Controllers\PostController::class, 'destroy'])
        ->middleware("throttle:$deletesThrottle")
        ->middleware('nonadmin')
        ->name('posts.destroy');    // Social Platform Routes (will be implemented later)
    // Notifications
    Route::get('/notifications', [App\Http\Controllers\NotificationController::class, 'index'])->middleware('nonadmin')->name('notifications.index');
    Route::post('/notifications/{notification}/read', [App\Http\Controllers\NotificationController::class, 'markRead'])->middleware('nonadmin')->name('notifications.read');
    Route::get('/notifications/list', [App\Http\Controllers\NotificationController::class, 'list'])->middleware('nonadmin')->name('notifications.list');
    Route::post('/notifications/read-all', [App\Http\Controllers\NotificationController::class, 'readAll'])->middleware('nonadmin')->name('notifications.readAll');
    Route::get('/social/dashboard', function () {
        return redirect()->route('dashboard');
    })->middleware('nonadmin')->name('social.dashboard');

    // Stories endpoints
    $storiesThrottle = app()->environment('production') ? '20,1' : '120,1'; // create per minute
    $viewsThrottle   = app()->environment('production') ? '120,1' : '600,1'; // view marks per minute
    Route::post('/stories', [\App\Http\Controllers\StoryController::class, 'store'])
        ->middleware("throttle:$storiesThrottle")
        ->middleware('nonadmin')
        ->name('stories.store');
    Route::post('/stories/{story}/view', [\App\Http\Controllers\StoryController::class, 'markViewed'])
        ->middleware("throttle:$viewsThrottle")
        ->middleware('nonadmin')
        ->name('stories.view');

    // Chat UI route (loads resources/views/chat_ui.blade.php)
    Route::get('/messages', function () {
        return view('chat_ui');
    })->middleware('nonadmin')->name('chat.ui');

    // API people suggestions for chat (session-auth fallback)
    // Some deployments don't load routes/api.php into the routing table in the expected way,
    // so expose this endpoint under the web routes so the frontend can call /api/people/suggestions
    // using the existing session cookie (credentials: 'same-origin').
    Route::get('/api/people/suggestions', [\App\Http\Controllers\PeopleSuggestionController::class, 'suggestions'])
        ->name('api.people.suggestions');

    // Communities (JSON) - session-auth friendly endpoints for Messages page
    $commIndexThrottle = app()->environment('production') ? '120,1' : '600,1'; // list per minute
    $commMutateThrottle = app()->environment('production') ? '30,1' : '300,1'; // create/join/leave per minute
    Route::get('/api/communities', [CommunityController::class, 'apiIndex'])
        ->middleware('throttle:' . $commIndexThrottle)
        ->name('api.communities.index');
    Route::post('/api/communities', [CommunityController::class, 'apiStore'])
        ->middleware('throttle:' . $commMutateThrottle)
        ->name('api.communities.store');
    Route::post('/api/communities/{community:slug}/join', [CommunityController::class, 'apiJoin'])
        ->middleware('throttle:' . $commMutateThrottle)
        ->name('api.communities.join');
    Route::delete('/api/communities/{community:slug}/leave', [CommunityController::class, 'apiLeave'])
        ->middleware('throttle:' . $commMutateThrottle)
        ->name('api.communities.leave');

    // Calendar events range endpoint (session-auth friendly; public also available below)
    Route::get('/api/calendar/events', [\App\Http\Controllers\CalendarApiController::class, 'range'])
        ->name('api.calendar.events');

    // Chat AJAX endpoints (session-auth)
    Route::middleware('auth')->group(function () {
        // Environment-aware throttles for chat endpoints
        $chatListThrottle     = app()->environment('production') ? '60,1'  : '240,1'; // list contacts
        $chatMessagesThrottle = app()->environment('production') ? '120,1' : '600,1'; // fetch messages pages
        $chatSendThrottle     = app()->environment('production') ? '30,1'  : '300,1'; // send messages

        Route::get('/api/chats', [\App\Http\Controllers\ChatController::class, 'index'])
            ->middleware('throttle:' . $chatListThrottle)
            ->name('api.chats.index');
        Route::get('/api/chats/{user}/messages', [\App\Http\Controllers\ChatController::class, 'messages'])
            ->middleware('throttle:' . $chatMessagesThrottle)
            ->name('api.chats.messages');
        Route::post('/api/chats/{user}/messages', [\App\Http\Controllers\ChatController::class, 'store'])
            ->middleware('throttle:' . $chatSendThrottle)
            ->name('api.chats.store');
        Route::post('/api/chats/{user}/read', [\App\Http\Controllers\ChatController::class, 'markRead'])
            ->middleware('throttle:' . $chatMessagesThrottle)
            ->name('api.chats.read');

        // Community group chat endpoints
        $groupChatThrottle = app()->environment('production') ? '120,1' : '600,1';
        $groupSendThrottle = app()->environment('production') ? '30,1'  : '300,1';
        Route::get('/api/communities/{community:slug}/messages', [\App\Http\Controllers\CommunityChatController::class, 'messages'])
            ->middleware('throttle:' . $groupChatThrottle)
            ->name('api.communities.messages');
        Route::post('/api/communities/{community:slug}/messages', [\App\Http\Controllers\CommunityChatController::class, 'store'])
            ->middleware('throttle:' . $groupSendThrottle)
            ->name('api.communities.messages.store');

        // Follow requests (incoming) - list and respond
        Route::get('/api/follow-requests', [\App\Http\Controllers\UserProfileController::class, 'followRequests'])->name('api.follow.requests');
        Route::post('/api/follow-requests/{user}/accept', [\App\Http\Controllers\UserProfileController::class, 'acceptFollow'])->name('api.follow.accept');
        Route::post('/api/follow-requests/{user}/reject', [\App\Http\Controllers\UserProfileController::class, 'rejectFollow'])->name('api.follow.reject');
    // Sent requests list and withdraw action
    Route::get('/api/follow-requests/sent', [\App\Http\Controllers\UserProfileController::class, 'sentFollowRequests'])->name('api.follow.sent');
    Route::post('/api/follow-requests/{user}/withdraw', [\App\Http\Controllers\UserProfileController::class, 'withdrawFollowRequest'])->name('api.follow.withdraw');
    });

    // Mentorship page (authenticated users)
    Route::get('/mentorship', function () {
        $u = Auth::user();
        if ($u && in_array(strtolower((string)$u->user_type), ['faculty','alumni'], true)) {
            return app(\App\Http\Controllers\MentorshipController::class)->mentorIndex();
        }
        return app(\App\Http\Controllers\MentorshipController::class)->listPrograms();
    })->middleware('nonadmin')->name('mentorship');

    // Explicit mentor console route alias
    Route::get('/mentorship/mentor', [\App\Http\Controllers\MentorshipController::class, 'mentorIndex'])
        ->middleware('nonadmin')
        ->name('mentorship.mentor');

    // Mentorship mentor actions
    Route::post('/mentorship/programs', [\App\Http\Controllers\MentorshipController::class, 'storeProgram'])->middleware('auth')->name('mentorship.programs.store');
    // Manage programs (mentor only)
    Route::get('/mentorship/programs/{program}/edit', [\App\Http\Controllers\MentorshipController::class, 'editProgram'])->middleware(['auth','nonadmin'])->name('mentorship.programs.edit');
    Route::put('/mentorship/programs/{program}', [\App\Http\Controllers\MentorshipController::class, 'updateProgram'])->middleware(['auth','nonadmin'])->name('mentorship.programs.update');
    Route::get('/mentorship/programs/{program}/students', [\App\Http\Controllers\MentorshipController::class, 'programStudents'])->middleware(['auth','nonadmin'])->name('mentorship.programs.students');
    Route::get('/mentorship/programs/{program}', [\App\Http\Controllers\MentorshipController::class, 'programShow'])->middleware(['auth','nonadmin'])->name('mentorship.programs.show');
    Route::post('/mentorship/programs/{program}/close', [\App\Http\Controllers\MentorshipController::class, 'closeProgram'])->middleware(['auth','nonadmin'])->name('mentorship.programs.close');
    Route::delete('/mentorship/programs/{program}', [\App\Http\Controllers\MentorshipController::class, 'destroyProgram'])->middleware(['auth','nonadmin'])->name('mentorship.programs.destroy');
    Route::get('/mentorship/students/{student}/mini', [\App\Http\Controllers\MentorshipController::class, 'studentMiniProfile'])->middleware(['auth','nonadmin'])->name('mentorship.students.mini');
    Route::post('/mentorship/requests/{requestModel}/respond', [\App\Http\Controllers\MentorshipController::class, 'respondRequest'])
        ->whereNumber('requestModel')
        ->middleware('auth')
        ->name('mentorship.requests.respond');

    // Mentorship student actions
    Route::post('/mentorship/programs/{program}/request', [\App\Http\Controllers\MentorshipController::class, 'requestProgram'])->middleware('auth')->name('mentorship.programs.request');
    // Student program details (only if accepted)
    Route::get('/mentorship/my-programs/{program}', [\App\Http\Controllers\MentorshipController::class, 'studentProgramShow'])->middleware(['auth','nonadmin'])->name('mentorship.student.programs.show');

    // Admin mentorship approvals
    Route::middleware(['auth','admin'])->group(function(){
        Route::get('/admin/mentorship', [\App\Http\Controllers\AdminMentorshipController::class, 'index'])->name('admin.mentorship.index');
        Route::post('/admin/mentorship/{program}/approve', [\App\Http\Controllers\AdminMentorshipController::class, 'approve'])->name('admin.mentorship.approve');
        Route::post('/admin/mentorship/{program}/reject', [\App\Http\Controllers\AdminMentorshipController::class, 'reject'])->name('admin.mentorship.reject');
        Route::post('/admin/mentorship/{program}/close', [\App\Http\Controllers\AdminMentorshipController::class, 'close'])->name('admin.mentorship.close');
        Route::delete('/admin/mentorship/{program}', [\App\Http\Controllers\AdminMentorshipController::class, 'destroy'])->name('admin.mentorship.destroy');
    });

    // User Profile Management
    Route::get('/profile', [UserProfileController::class, 'show'])->middleware('nonadmin')->name('profile.show');
    Route::get('/profile/edit', [UserProfileController::class, 'edit'])->middleware('nonadmin')->name('profile.edit');
    Route::put('/profile', [UserProfileController::class, 'update'])->middleware('nonadmin')->name('profile.update');
    Route::put('/profile/inline', [UserProfileController::class, 'inlineUpdate'])->middleware('nonadmin')->name('profile.inline');
    Route::put('/profile/password', [UserProfileController::class, 'updatePassword'])->middleware('nonadmin')->name('profile.password.update');
    Route::delete('/profile', [UserProfileController::class, 'destroy'])->middleware('nonadmin')->name('profile.destroy');

    // User Search and Discovery
    Route::get('/users/search', [UserProfileController::class, 'search'])->middleware('nonadmin')->name('users.search');
    Route::post('/users/{user}/follow', [UserProfileController::class, 'toggleFollow'])->middleware('nonadmin')->name('users.follow');
    Route::get('/users/{user}', [UserProfileController::class, 'show'])->middleware('nonadmin')->name('users.show');

    // Clubs (Part 1 - listing & placeholder detail)
    Route::get('/clubs', [ClubController::class, 'index'])->middleware('nonadmin')->name('clubs.index');
    // Singular alias for convenience
    Route::get('/club', function(){ return redirect()->route('clubs.index'); })->middleware('nonadmin');
    Route::get('/clubs/memberships', [ClubController::class, 'memberships'])->middleware('nonadmin')->name('clubs.memberships');
    Route::get('/clubs/{slug}', [ClubController::class, 'show'])->middleware('nonadmin')->name('clubs.show');
    Route::post('/clubs/{slug}/apply', [ClubApplicationController::class, 'store'])->middleware('nonadmin')->name('clubs.apply');
    Route::post('/club-applications/{application}/withdraw', [ClubApplicationController::class, 'withdraw'])->middleware('nonadmin')->name('clubs.applications.withdraw');
    // New: withdraw by slug (no application id required) for instant toggle UX
    Route::post('/clubs/{slug}/withdraw', [ClubApplicationController::class, 'withdrawBySlug'])->middleware('nonadmin')->name('clubs.withdrawBySlug');
    // Status endpoint for client polling
    Route::get('/clubs/status', [ClubController::class, 'status'])->middleware('nonadmin')->name('clubs.status');
});

// Block GET logout to enforce CSRF-protected POST-only logout
Route::get('/logout', function(){
    abort(405, 'Method Not Allowed: Logout must be performed via POST.');
})->name('logout.get');

// Auth::routes(); // Disabled - using custom authentication system

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Public calendar events endpoint (no auth)
Route::get('/calendar/events', [\App\Http\Controllers\CalendarApiController::class, 'range'])->name('public.calendar.events');

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rules\Password;
use App\Models\User;
use App\Models\Post;
use App\Models\Notification;
use App\Services\ActivityService;

class UserProfileController extends Controller
{
    /**
     * Show user profile
     */
    public function show(User $user = null)
    {
        // If no user provided, show current user's profile
        if (!$user) {
            $user = Auth::user();
            if (!$user) {
                return redirect()->route('login')->with('error', 'Please log in to view your profile.');
            }
        }

        // Check if user can view this profile
        if (!$this->canViewProfile($user)) {
            abort(403, 'You do not have permission to view this profile.');
        }

        // Eager-load profile data (exclude hidden posts/comments)
        $posts = Post::with([
                'user:id,name,user_type,department,profile_picture',
                'comments' => function ($q) {
                    $q->notHidden()->with('user:id,name,profile_picture');
                }
            ])
            ->notHidden()
            ->withCount([
                'likes',
                'comments as comments_count' => function ($q) { $q->notHidden(); }
            ])
            ->where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(10);

        // Followers and following (accepted only)
        $followerIds = DB::table('follows')
            ->where('following_id', $user->id)
            ->where('status', 'accepted')
            ->pluck('follower_id');
        $followers = User::whereIn('id', $followerIds)
            ->orderBy('name')
            ->paginate(10, ['*'], 'followers_page');

        $followingIds = DB::table('follows')
            ->where('follower_id', $user->id)
            ->where('status', 'accepted')
            ->pluck('following_id');
        $following = User::whereIn('id', $followingIds)
            ->orderBy('name')
            ->paginate(10, ['*'], 'following_page');

        // SSR fallback: include a small slice of recent activity for progressive enhancement
        try {
            /** @var ActivityService $activityService */
            $activityService = app(ActivityService::class);
            $activity = $activityService->getRecentActivity($user, 8);
        } catch (\Throwable $e) {
            $activity = collect();
        }

        return view('profile.show', compact('user', 'posts', 'followers', 'following', 'activity'));
    }

    /**
     * Inline update of profile fields (AJAX)
     */
    public function inlineUpdate(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

    $field = $request->input('field');
    $value = $request->input('value');

        $rules = [
            'name' => ['string','min:2','max:255','regex:/^[a-zA-Z\s\.\-\']+$/'],
            'bio' => ['nullable','string','max:500'],
            'location' => ['nullable','string','max:255'],
            'current_city' => ['nullable','string','max:255'],
            'website' => ['nullable','url','max:255'],
            'linkedin_url' => ['nullable','url','max:255','regex:/^https?:\/\/(www\.)?linkedin\.com\/.*/'],
            'github_url' => ['nullable','url','max:255','regex:/^https?:\/\/(www\.)?github\.com\/.*/'],
            'twitter_url' => ['nullable','url','max:255','regex:/^https?:\/\/(www\.)?(twitter\.com|x\.com)\/.*/'],
            // Academic/Professional - support new canonical columns
            'field_of_study' => ['nullable','string','max:255'],
            'graduation_year' => ['nullable','integer','min:1990','max:' . (date('Y') + 10)],
            'current_company' => ['nullable','string','max:255'],
            'current_position' => ['nullable','string','max:255'],
            // Legacy aliases still accepted; will be mapped to canonical
            'course' => ['nullable','string','max:255'],
            'year_of_graduation' => ['nullable','integer','min:1990','max:' . (date('Y') + 10)],
            'company_name' => ['nullable','string','max:255'],
            'job_title' => ['nullable','string','max:255'],
            'department' => ['nullable','string','max:255'],
            'skills' => ['nullable','string','max:1000'],
        ];

        if (!array_key_exists($field, $rules)) {
            return response()->json(['success' => false, 'message' => 'Field not allowed'], 422);
        }

        $request->validate([
            'field' => ['required','string'],
            'value' => $rules[$field]
        ]);

        // Map legacy aliases to canonical columns
        $fieldMap = [
            'course' => 'field_of_study',
            'year_of_graduation' => 'graduation_year',
            'company_name' => 'current_company',
            'job_title' => 'current_position',
        ];
        $column = $fieldMap[$field] ?? $field;

        // Persist using concrete model to satisfy static analysis
        $authUser = Auth::user();
        $model = User::findOrFail($authUser->id);
        $model->update([$column => $value]);

        return response()->json([
            'success' => true,
            'field' => $column,
            'value' => $model->{$column},
            'message' => 'Saved'
        ]);
    }

    /**
     * Show edit profile form
     */
    public function edit()
    {
        $user = Auth::user();
        return view('profile.edit', compact('user'));
    }

    /**
     * Update user profile
     */
    public function update(Request $request)
    {
        try {
            // Use concrete Eloquent model instance to avoid IDE/type issues with Auth interface
            $authUser = Auth::user();
            $user = User::findOrFail($authUser->id);

            $validatedData = $request->validate([
                'name' => [
                    'required',
                    'string',
                    'min:2',
                    'max:255',
                    'regex:/^[a-zA-Z\s\.\-\']+$/'
                ],
                'email' => [
                    'required',
                    'email:rfc,dns',
                    'unique:users,email,' . $user->id,
                    'max:255'
                ],
                'bio' => [
                    'nullable',
                    'string',
                    'max:500'
                ],
                'date_of_birth' => [
                    'nullable',
                    'date',
                    'before:' . now()->subYears(13)->format('Y-m-d') // Must be at least 13 years old
                ],
                'gender' => [
                    'nullable',
                    'in:male,female,other,prefer_not_to_say'
                ],
                'location' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'website' => [
                    'nullable',
                    'url',
                    'max:255'
                ],
                'linkedin_url' => [
                    'nullable',
                    'url',
                    'max:255',
                    'regex:/^https?:\/\/(www\.)?linkedin\.com\/.*/'
                ],
                'github_url' => [
                    'nullable',
                    'url',
                    'max:255',
                    'regex:/^https?:\/\/(www\.)?github\.com\/.*/'
                ],
                'twitter_url' => [
                    'nullable',
                    'url',
                    'max:255',
                    'regex:/^https?:\/\/(www\.)?(twitter\.com|x\.com)\/.*/'
                ],
                'phone_number' => [
                    'nullable',
                    'string',
                    'max:20',
                    'regex:/^[\+]?[1-9][\d]{0,15}$/'
                ],
                'current_city' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'profile_visibility' => [
                    'required',
                    'in:public,friends,private'
                ],
                'email_notifications' => [
                    'boolean'
                ],
                'push_notifications' => [
                    'boolean'
                ],
                // User type specific fields
                'course' => [
                    'nullable',
                    'required_if:user_type,student',
                    'string',
                    'max:255'
                ],
                'field_of_study' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'year_of_graduation' => [
                    'nullable',
                    'integer',
                    'min:1990',
                    'max:' . (date('Y') + 10)
                ],
                'graduation_year' => [
                    'nullable',
                    'integer',
                    'min:1990',
                    'max:' . (date('Y') + 10)
                ],
                'degree' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'department' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'research_interests' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'subjects_taught' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'teaching_experience' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'company_name' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'job_title' => [
                    'nullable',
                    'string',
                    'max:255'
                ],
                'skills' => [
                    'nullable',
                    'string',
                    'max:1000'
                ]
            ], [
                // Custom error messages
                'name.required' => 'Full name is required.',
                'name.regex' => 'Name can only contain letters, spaces, dots, hyphens, and apostrophes.',
                'email.email' => 'Please provide a valid email address.',
                'email.unique' => 'This email address is already taken.',
                'bio.max' => 'Bio cannot exceed 500 characters.',
                'date_of_birth.before' => 'You must be at least 13 years old.',
                'linkedin_url.regex' => 'Please provide a valid LinkedIn URL.',
                'github_url.regex' => 'Please provide a valid GitHub URL.',
                'twitter_url.regex' => 'Please provide a valid Twitter/X URL.',
                'phone_number.regex' => 'Please provide a valid phone number.',
                'course.required_if' => 'Course is required for students.',
            ]);

            // Handle profile picture upload
            if ($request->hasFile('profile_picture')) {
                $profilePicture = $this->handleProfilePictureUpload($request->file('profile_picture'));
                if ($profilePicture) {
                    $validatedData['profile_picture'] = $profilePicture;
                }
            }

            // Normalize checkbox booleans
            $validatedData['email_notifications'] = $request->boolean('email_notifications');
            $validatedData['push_notifications'] = $request->boolean('push_notifications');

            // Map legacy / alias fields to canonical columns where appropriate
            if (!empty($validatedData['job_title']) && empty($validatedData['current_position'])) {
                $validatedData['current_position'] = $validatedData['job_title'];
            }
            if (!empty($validatedData['company_name']) && empty($validatedData['current_company'])) {
                $validatedData['current_company'] = $validatedData['company_name'];
            }
            // Provide backward compatibility: if cgpa provided but gpa column exists and empty, mirror
            if (isset($validatedData['cgpa']) && !isset($validatedData['gpa']) && Schema::hasColumn('users','gpa')) {
                $validatedData['gpa'] = $validatedData['cgpa'];
            }
            // If publications is string (user typed text), attempt to extract first integer
            if (array_key_exists('publications', $validatedData) && !is_null($validatedData['publications'])) {
                if (!is_int($validatedData['publications'])) {
                    $num = (int) preg_replace('/[^0-9]/','', (string) $validatedData['publications']);
                    $validatedData['publications'] = $num;
                }
            }

            // If 'location' column doesn't exist on users, map to 'current_city'
            try {
                if (isset($validatedData['location']) && !Schema::hasColumn('users', 'location')) {
                    // Preserve explicit current_city if provided; else mirror from location
                    if (!isset($validatedData['current_city'])) {
                        $validatedData['current_city'] = $validatedData['location'];
                    }
                    unset($validatedData['location']);
                }
            } catch (\Throwable $e) {
                // In case schema lookup fails, do nothing; better to attempt filtered update below
            }

            // Only update columns that actually exist in the users table
            $columns = [];
            try { $columns = Schema::getColumnListing('users'); } catch (\Throwable $e) {}
            if (!empty($columns)) {
                $validatedData = array_intersect_key($validatedData, array_flip($columns));
            }

            // Force include academic fields explicitly if they exist in schema but were filtered out (safety)
            $academicFields = ['graduation_year','year_of_study','current_course','cgpa','specialization'];
            foreach ($academicFields as $af) {
                if (in_array($af, $columns, true)) {
                    // Use request value (can be null) to allow updates/clears
                    if ($request->has($af)) {
                        $validatedData[$af] = $request->input($af) === '' ? null : $request->input($af);
                    }
                }
            }
            // Mirror cgpa to gpa if column exists and gpa empty
            if (isset($validatedData['cgpa']) && in_array('gpa',$columns,true)) {
                if (empty($validatedData['gpa'])) {
                    $validatedData['gpa'] = $validatedData['cgpa'];
                }
            }

            // Update using Eloquent model instance
            if (!empty($validatedData)) {
                $user->update($validatedData);
            }

            return redirect()->route('profile.show')
                ->with('success', 'Profile updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            Log::error('Profile update failed: ' . $e->getMessage());
            return back()->withErrors(['general' => 'Failed to update profile. Please try again.'])->withInput();
        }
    }

    /**
     * Update password
     */
    public function updatePassword(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'current_password' => [
                    'required',
                    'current_password'
                ],
                'password' => [
                    'required',
                    'confirmed',
                    Password::min(8)
                        ->letters()
                        ->mixedCase()
                        ->numbers()
                        ->symbols()
                ]
            ], [
                'current_password.current_password' => 'The current password is incorrect.',
                'password.confirmed' => 'Password confirmation does not match.',
            ]);

            // Update password using query builder to avoid method calls on Auth interface
            User::where('id', Auth::id())->update([
                'password' => Hash::make($validatedData['password'])
            ]);

            return back()->with('success', 'Password updated successfully!');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Password update failed: ' . $e->getMessage());
            return back()->withErrors(['password_error' => 'Failed to update password. Please try again.']);
        }
    }

    /**
     * Delete user account
     */
    public function destroy(Request $request)
    {
        try {
            $request->validate([
                'password' => ['required', 'current_password']
            ]);

            $user = Auth::user();

            // Prevent admin deletion
            if ($user->is_admin) {
                return back()->withErrors(['delete_error' => 'Admin accounts cannot be deleted.']);
            }

            // Delete profile picture if exists
            if ($user->profile_picture) {
                $ppPath = rtrim(config('app_settings.uploads.profile_pictures.path'), '/');
                Storage::disk('public')->delete($ppPath . '/' . $user->profile_picture);
            }

            // Logout user
            Auth::logout();

            // Delete user via query builder to avoid method calls on Auth interface
            User::where('id', $user->id)->delete();

            return redirect('/')->with('success', 'Your account has been deleted successfully.');

        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors());
        } catch (\Exception $e) {
            Log::error('Account deletion failed: ' . $e->getMessage());
            return back()->withErrors(['delete_error' => 'Failed to delete account. Please try again.']);
        }
    }

    /**
     * Handle profile picture upload
     */
    private function handleProfilePictureUpload($file)
    {
        try {
            // Validate file
            if (!$file->isValid()) {
                return null;
            }

            // Check file type and size
            $allowedTypes = config('app_settings.uploads.profile_pictures.allowed_types', ['jpeg','jpg','png','gif','webp']);
            $extension = $file->getClientOriginalExtension();

            if (!in_array(strtolower($extension), $allowedTypes)) {
                return null;
            }

            if ($file->getSize() > 5 * 1024 * 1024) { // 5MB limit
                return null;
            }

            // Delete old profile picture
            $user = Auth::user();
            if ($user->profile_picture) {
                $ppPath = rtrim(config('app_settings.uploads.profile_pictures.path'), '/');
                Storage::disk('public')->delete($ppPath . '/' . $user->profile_picture);
            }

            // Generate unique filename
            $filename = 'profile_' . $user->id . '_' . time() . '.' . $extension;

            // Store file using configured path
            $ppPath = rtrim(config('app_settings.uploads.profile_pictures.path'), '/');
            $path = $file->storeAs($ppPath, $filename, 'public');

            return $filename;

        } catch (\Exception $e) {
            Log::error('Profile picture upload failed: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Check if user can view profile
     */
    private function canViewProfile(User $user)
    {
        $currentUser = Auth::user();

        // Own profile
        if ($currentUser && $currentUser->id === $user->id) {
            return true;
        }

        // Admin can view all profiles
        if ($currentUser && $currentUser->is_admin) {
            return true;
        }

        // Check profile visibility
        switch ($user->profile_visibility) {
            case 'public':
                return true;
            case 'private':
                return false;
            case 'friends':
                // TODO: Implement friend system
                return false;
            default:
                return false;
        }
    }

    /**
     * Search users
     */
    public function search(Request $request)
    {
        $query = trim((string) $request->get('q'));
        $userType = $request->get('type');
        $location = $request->get('location');

        // Additional filters (only applied if corresponding columns exist)
        $graduationYear = $request->get('graduation_year');
        $fieldOfStudy = $request->get('field_of_study');
        $currentCompany = $request->get('current_company');
        $industry = $request->get('industry');
        $lookingForJob = $request->boolean('looking_for_job');
        $openToMentor = $request->boolean('open_to_mentor') || $request->boolean('willing_to_mentor');

        $base = User::query()
            ->active()
            ->publicProfile()
            ->whereNotNull('last_login_at')
            ->when(Auth::check(), function ($q) { $q->where('id', '!=', Auth::id()); });

        // Name-only search (no email)
        if ($query !== '') {
            $base->where('name', 'like', "%{$query}%");
        }

        // Collect applied filters flag
        $filtersApplied = false;

        if (!empty($userType)) { $filtersApplied = true; $base->where('user_type', $userType); }

        if (!empty($location)) {
            $filtersApplied = true;
            $base->where(function ($q) use ($location) {
                $q->where('location', 'like', "%{$location}%")
                  ->orWhere('current_city', 'like', "%{$location}%");
            });
        }

        if (!empty($graduationYear) && is_numeric($graduationYear)) {
            $filtersApplied = true;
            $base->where(function ($q) use ($graduationYear) {
                // Support canonical and legacy columns
                $q->where('graduation_year', $graduationYear)
                  ->orWhere('year_of_graduation', $graduationYear);
            });
        }

        if (!empty($fieldOfStudy)) {
            $filtersApplied = true;
            $base->where(function ($q) use ($fieldOfStudy) {
                $q->where('field_of_study', 'like', "%{$fieldOfStudy}%")
                  ->orWhere('course', 'like', "%{$fieldOfStudy}%")
                  ->orWhere('department', 'like', "%{$fieldOfStudy}%");
            });
        }

        if (!empty($currentCompany)) {
            $filtersApplied = true;
            $base->where(function ($q) use ($currentCompany) {
                $q->where('current_company', 'like', "%{$currentCompany}%")
                  ->orWhere('company_name', 'like', "%{$currentCompany}%");
            });
        }

        if (!empty($industry)) {
            $filtersApplied = true;
            $base->where(function ($q) use ($industry) {
                $q->where('industry', 'like', "%{$industry}%")
                  ->orWhere('industry_field', 'like', "%{$industry}%");
            });
        }

        if ($lookingForJob) {
            $filtersApplied = true;
            $base->where('looking_for_job', true);
        }

        if ($openToMentor) {
            $filtersApplied = true;
            $base->where(function ($q) {
                $q->where('open_to_mentor', true)
                  ->orWhere('willing_to_mentor', true)
                  ->orWhere('available_to_mentor', true);
            });
        }

        $users = $base->orderBy('name')->paginate(20)->appends($request->query());

        // Fallback: if filters applied and no exact matches, show similar names ignoring filters (but still must have logged in once)
        $fallbackUsers = collect();
        if ($filtersApplied && $users->total() === 0 && $query !== '') {
            $fallbackUsers = User::query()
                ->active()
                ->publicProfile()
                ->whereNotNull('last_login_at')
                ->when(Auth::check(), function ($q) { $q->where('id', '!=', Auth::id()); })
                ->where('name', 'like', "%{$query}%")
                ->orderBy('name')
                ->limit(12)
                ->get();
        }

        return view('profile.search', [
            'users' => $users,
            'query' => $query,
            'userType' => $userType,
            'location' => $location,
            'graduationYear' => $graduationYear,
            'fieldOfStudy' => $fieldOfStudy,
            'currentCompany' => $currentCompany,
            'industry' => $industry,
            'lookingForJob' => $lookingForJob,
            'openToMentor' => $openToMentor,
            'filtersApplied' => $filtersApplied,
            'fallbackUsers' => $fallbackUsers,
        ]);
    }

    /**
     * Follow/Unfollow toggle for a user
     */
    public function toggleFollow(User $user, Request $request)
    {
        $authUser = Auth::user();
        if (!$authUser) {
            if ($request->wantsJson() || $request->header('Accept') === 'application/json') {
                return response()->json(['message' => 'Unauthenticated'], 401);
            }
            return redirect()->route('login');
        }

        if ($authUser->id === $user->id) {
            return back()->with('error', 'You cannot follow yourself.');
        }

        // Use concrete Eloquent model instances
        $me = User::findOrFail($authUser->id);
        $target = User::findOrFail($user->id);

        // Check any existing follow (regardless of status) to avoid unique constraint issues
    $existing = DB::table('follows')
            ->where('follower_id', $me->id)
            ->where('following_id', $target->id)
            ->first();

        if ($existing) {
            if ($existing->status === 'accepted' || $existing->status === null) {
                // Unfollow (delete row)
        DB::table('follows')
                    ->where('follower_id', $me->id)
                    ->where('following_id', $target->id)
                    ->delete();
                if ($request->wantsJson() || $request->header('Accept') === 'application/json') {
                    return response()->json(['message' => 'Unfollowed', 'target' => $target->id]);
                }
                return back()->with('success', 'Unfollowed ' . $target->name . '.');
            } elseif ($existing->status === 'pending') {
                // Accept immediately (convert to accepted)
        DB::table('follows')
                    ->where('follower_id', $me->id)
                    ->where('following_id', $target->id)
                    ->update(['status' => 'accepted', 'updated_at' => now()]);
                if ($request->wantsJson() || $request->header('Accept') === 'application/json') {
                    return response()->json(['message' => 'Now following', 'target' => $target->id]);
                }
                return back()->with('success', 'You are now following ' . $target->name . '.');
            } elseif ($existing->status === 'blocked') {
                if ($request->wantsJson() || $request->header('Accept') === 'application/json') {
                    return response()->json(['message' => 'Unable to follow'], 403);
                }
                return back()->with('error', 'Unable to follow this user.');
            }
        }

        // Create new follow
        // Behavior is configurable via USER_AUTO_ACCEPT_FOLLOW env flag. Default is false (requests are pending).
        $autoAccept = env('USER_AUTO_ACCEPT_FOLLOW', false);
        $status = $autoAccept ? 'accepted' : 'pending';
        DB::table('follows')->insert([
            'follower_id' => $me->id,
            'following_id' => $target->id,
            'status' => $status,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Notify the target user that they were followed (or received a follow request)
        try {
            if ($target->id !== $me->id) {
                Notification::create([
                    'user_id' => $target->id,
                    'type' => 'user.followed_you',
                    'title' => $me->name . ' ' . ($status === 'accepted' ? 'followed you' : 'sent you a follow request'),
                    'message' => null,
                    'data' => ['follower_id' => $me->id],
                    'action_url' => route('users.show', $me->id),
                ]);
            }
        } catch (\Throwable $e) {
            // Silently ignore notification failure
        }

        if ($request->wantsJson() || $request->header('Accept') === 'application/json') {
            return response()->json(['message' => $status === 'accepted' ? 'You are now following' : 'Follow request sent', 'target' => $target->id, 'status' => $status]);
        }

        return back()->with('success', $status === 'accepted' ? ('You are now following ' . $target->name . '.') : ('Follow request sent to ' . $target->name . '.'));
    }

    /**
     * List incoming follow requests (where current user is the target / following_id and status = pending)
     */
    public function followRequests(Request $request)
    {
        $me = Auth::user();
        if (! $me) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $rows = DB::table('follows')
            ->where('following_id', $me->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $userIds = $rows->pluck('follower_id')->unique()->toArray();
        $users = User::whereIn('id', $userIds)->get(['id','name','profile_picture']);

        // map users to include request metadata
        $data = $users->map(function($u) use ($rows){
            $r = $rows->firstWhere('follower_id', $u->id);
            return [
                'id' => $u->id,
                'name' => $u->name,
                'photo' => $u->profile_picture ?? null,
                'requested_at' => $r ? $r->created_at : null,
            ];
        })->values();

        return response()->json(['data' => $data]);
    }

    /**
     * List follow requests sent by the authenticated user (status = pending)
     */
    public function sentFollowRequests(Request $request)
    {
        $me = Auth::user();
        if (! $me) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $rows = DB::table('follows')
            ->where('follower_id', $me->id)
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $userIds = $rows->pluck('following_id')->unique()->toArray();
        $users = User::whereIn('id', $userIds)->get(['id','name','profile_picture']);

        $data = $users->map(function($u) use ($rows){
            $r = $rows->firstWhere('following_id', $u->id);
            return [
                'id' => $u->id,
                'name' => $u->name,
                'photo' => $u->profile_picture ?? null,
                'requested_at' => $r ? $r->created_at : null,
            ];
        })->values();

        return response()->json(['data' => $data]);
    }

    /**
     * Withdraw a sent follow request (delete pending row where follower = me and following = user)
     */
    public function withdrawFollowRequest(User $user, Request $request)
    {
        $me = Auth::user();
        if (! $me) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $existing = DB::table('follows')
            ->where('follower_id', $me->id)
            ->where('following_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if (! $existing) {
            return response()->json(['message' => 'No pending request found'], 404);
        }

        DB::table('follows')
            ->where('follower_id', $me->id)
            ->where('following_id', $user->id)
            ->where('status', 'pending')
            ->delete();

        return response()->json(['message' => 'Request withdrawn', 'to' => $user->id]);
    }

    /**
     * Accept an incoming follow request (convert pending -> accepted)
     */
    public function acceptFollow(User $user, Request $request)
    {
        $me = Auth::user();
        if (! $me) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        // Ensure there is a pending request where follower_id = $user->id and following_id = $me->id
        $existing = DB::table('follows')
            ->where('follower_id', $user->id)
            ->where('following_id', $me->id)
            ->where('status', 'pending')
            ->first();

        if (! $existing) {
            return response()->json(['message' => 'No pending request found'], 404);
        }

        DB::table('follows')
            ->where('follower_id', $user->id)
            ->where('following_id', $me->id)
            ->update(['status' => 'accepted', 'updated_at' => now()]);

        // Ensure reciprocal follow exists and is accepted so both users can message each other.
        $recip = DB::table('follows')
            ->where('follower_id', $me->id)
            ->where('following_id', $user->id)
            ->first();
        if ($recip) {
            // If reciprocal exists but is pending, mark accepted; if accepted already, leave it.
            if ($recip->status !== 'accepted') {
                DB::table('follows')
                    ->where('follower_id', $me->id)
                    ->where('following_id', $user->id)
                    ->update(['status' => 'accepted', 'updated_at' => now()]);
            }
        } else {
            // Create reciprocal accepted follow row so users are mutually connected
            DB::table('follows')->insert([
                'follower_id' => $me->id,
                'following_id' => $user->id,
                'status' => 'accepted',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // Notify the original follower that their request was accepted
        try {
            if ($user->id !== $me->id) {
                Notification::create([
                    'user_id' => $user->id,
                    'type' => 'follow.accepted',
                    'title' => $me->name . ' accepted your follow request',
                    'message' => null,
                    'data' => ['accepted_by' => $me->id],
                    'action_url' => route('users.show', $me->id),
                ]);
            }
        } catch (\Throwable $e) {
            // Silently ignore notification failure
        }

        return response()->json(['message' => 'Request accepted', 'from' => $user->id]);
    }

    /**
     * Reject (delete) an incoming follow request
     */
    public function rejectFollow(User $user, Request $request)
    {
        $me = Auth::user();
        if (! $me) {
            return response()->json(['message' => 'Unauthenticated'], 401);
        }

        $existing = DB::table('follows')
            ->where('follower_id', $user->id)
            ->where('following_id', $me->id)
            ->where('status', 'pending')
            ->first();

        if (! $existing) {
            return response()->json(['message' => 'No pending request found'], 404);
        }

        DB::table('follows')
            ->where('follower_id', $user->id)
            ->where('following_id', $me->id)
            ->where('status', 'pending')
            ->delete();

        return response()->json(['message' => 'Request rejected', 'from' => $user->id]);
    }

    /**
     * API: Get recent activity for a user (JSON)
     */
    public function activity(User $user, Request $request)
    {
        $limit = (int) $request->query('limit', 10);
        if ($limit < 1) { $limit = 1; }
        if ($limit > 50) { $limit = 50; }

        try {
            /** @var ActivityService $activityService */
            $activityService = app(ActivityService::class);
            $items = $activityService->getRecentActivity($user, $limit)->map(function($it){
                // Normalize created_at to ISO8601 string for the client
                $created = $it['created_at'] ?? null;
                if ($created instanceof \Carbon\CarbonInterface) {
                    $created = $created->toIso8601String();
                } elseif ($created instanceof \DateTimeInterface) {
                    $created = $created->format(DATE_ATOM);
                } else {
                    $created = $created ? (string) $created : null;
                }
                return [
                    'id' => (string) ($it['id'] ?? ''),
                    'type' => (string) ($it['type'] ?? ''),
                    'title' => (string) ($it['title'] ?? ''),
                    'url' => (string) ($it['url'] ?? '#'),
                    'icon' => (string) ($it['icon'] ?? ''),
                    'created_at' => $created,
                ];
            })->values();

            return response()->json(['data' => $items]);
        } catch (\Throwable $e) {
            return response()->json(['data' => []]);
        }
    }
}

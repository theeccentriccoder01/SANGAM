<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Carbon\Carbon;
use Illuminate\Support\Str;

/**
 * Class User
 *
 * Common attributes exposed via Eloquent (columns, casts, and accessors) declared for IDEs.
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $password
 * @property string|null $user_type
 * @property string|null $registration_number
 * @property string|null $profile_picture
 * @property string|null $bio
 * @property \Illuminate\Support\Carbon|null $date_of_birth
 * @property string|null $gender
 * @property string|null $location
 * @property string|null $current_city
 * @property string|null $phone_number
 * @property string|null $department
 * @property string|null $course
 * @property string|null $current_course
 * @property int|null $year_of_graduation
 * @property int|null $graduation_year
 * @property string|null $degree
 * @property string|null $job_title
 * @property string|null $current_position
 * @property string|null $current_company
 * @property bool $is_admin
 * @property bool $banned
 * @property bool $is_verified
 * @property bool $onboarding_completed
 * @property array|null $onboarding_steps
 * @property int|null $profile_completion_percentage
 * @property \Illuminate\Support\Carbon|null $last_login_at
 * @property int|null $login_count
 * @property-read string $profile_picture_url
 * @property-read bool $is_active
 * @property-read bool $is_online
 *
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Post[] $posts
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Comment[] $comments
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Notification[] $notifications
 */
class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    // Allowlist only safe, user-editable fields
    protected $fillable = [
        'name', 'email', 'password', 'user_type', 'registration_number',
        'profile_picture', 'bio', 'date_of_birth', 'gender', 'location', 'website',
        'linkedin_url', 'github_url', 'twitter_url',
        'course', 'year_of_graduation', 'degree', 'department', 'company_name', 'job_title',
        'industry_field', 'years_of_experience', 'skills',
        'field_of_study', 'graduation_year', 'current_company', 'current_position',
        'current_city', 'hometown', 'cover_photo', 'instagram_url', 'website_url',
        'looking_for_internships', 'open_to_networking', 'open_to_job_referrals',
        'willing_to_mentor', 'open_to_startups', 'interested_in_webinars',
        'hobbies', 'address', 'phone_number',
        'has_social_profiles', 'has_research_papers', 'has_professional_profiles',
        'profile_visibility', 'email_notifications', 'push_notifications',
        'gpa','student_id','university','work_experience','interests','languages_spoken',
        'relationship_status','looking_for_job','open_to_mentor','available_to_mentor','last_activity_at',
        'current_course','year_of_study','cgpa','specialization',
        'subjects_teaching','research_areas','publications','current_job_title','industry','administrative_roles',
        'mentorship_profile','onboarding_meta'
    ];

    // Explicitly protect sensitive/admin/system fields from mass assignment
    protected $guarded = [
        'is_admin', 'banned', 'is_verified', 'verified_at', 'last_login_at', 'login_count', 'posts_count', 'is_online',
        'onboarding_completed', 'onboarding_steps', 'profile_completion_percentage',
        'two_factor_enabled', 'two_factor_secret', 'security_question_1', 'security_answer_1', 'backup_email',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'is_admin' => 'boolean',
            'banned' => 'boolean',
            'is_verified' => 'boolean',
            'looking_for_internships' => 'boolean',
            'open_to_networking' => 'boolean',
            'open_to_job_referrals' => 'boolean',
            'willing_to_mentor' => 'boolean',
            'open_to_startups' => 'boolean',
            'interested_in_webinars' => 'boolean',
            'has_social_profiles' => 'boolean',
            'has_research_papers' => 'boolean',
            'has_professional_profiles' => 'boolean',
            'email_notifications' => 'boolean',
            'push_notifications' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'onboarding_completed' => 'boolean',
            'onboarding_steps' => 'array',
            'mentorship_profile' => 'array',
            'onboarding_meta' => 'array',
        ];
    }

    /**
     * Relationships
     */

    /**
     * Events created by this user
     */
    public function createdEvents()
    {
        return $this->hasMany(Event::class, 'created_by');
    }

    /**
     * Posts created by this user
     */
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    /**
     * Comments made by this user
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * Likes made by this user
     */
    public function likes()
    {
        return $this->hasMany(Like::class);
    }

    /**
     * Stories created by this user
     */
    public function stories()
    {
        return $this->hasMany(Story::class);
    }

    /**
     * Users this user is following
     */
    public function following()
    {
        return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id')
                    ->withTimestamps()
                    ->where('status', 'accepted');
    }

    /**
     * Users following this user
     */
    public function followers()
    {
        return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id')
                    ->withTimestamps()
                    ->where('status', 'accepted');
    }

    // Club memberships
    public function clubMemberships()
    {
        return $this->hasMany(\App\Models\ClubMembership::class, 'user_id');
    }

    // Club applications
    public function clubApplications()
    {
        return $this->hasMany(\App\Models\ClubApplication::class, 'user_id');
    }

    /**
     * Messages sent by this user
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Messages received by this user
     */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'receiver_id');
    }

    /**
     * Notifications for this user
     */
    public function notifications()
    {
        return $this->hasMany(Notification::class)->orderBy('created_at', 'desc');
    }

    /**
     * Scopes for common queries
     */
    public function scopeAdmins($query)
    {
        return $query->where('is_admin', true);
    }

    public function scopeActive($query)
    {
        return $query->where('banned', false);
    }

    public function scopeVerified($query)
    {
        return $query->where('is_verified', true);
    }

    public function scopeByUserType($query, $type)
    {
        return $query->where('user_type', $type);
    }

    public function scopePublicProfile($query)
    {
        return $query->where('profile_visibility', 'public');
    }

    public function scopeRecentlyActive($query, $days = 30)
    {
        return $query->where('last_login_at', '>=', now()->subDays($days));
    }

    public function scopeWithLocation($query)
    {
        return $query->whereNotNull('location');
    }

    /**
     * Accessors & Mutators
     */
    public function getFullNameAttribute()
    {
        return $this->name;
    }

    public function getIsActiveAttribute()
    {
        return !$this->banned;
    }

    public function getProfilePictureUrlAttribute()
    {
    $pp = $this->profile_picture ?? null;
    if ($pp) {

            // If already an absolute URL or data URI, return as-is
            if (Str::startsWith($pp, ['http://', 'https://', 'data:'])) {
                return $pp;
            }

            // If already a storage path, normalize to relative URL
            if (Str::startsWith($pp, ['/storage/', 'storage/'])) {
                return '/' . ltrim($pp, '/');
            }

            // If contains a slash, it's likely a path on a disk. For the public disk,
            // stored paths look like 'profile_pictures/abc.jpg' and should be served from '/storage/...'
            if (Str::contains($pp, '/')) {
                // If it's not already a storage URL, prefix with '/storage/' for public disk
                if (!Str::startsWith($pp, ['/storage/', 'storage/'])) {
                    return '/storage/' . ltrim($pp, '/');
                }
                return '/' . ltrim($pp, '/');
            }

            // Otherwise treat as filename stored under configured profile pictures path
            return '/storage/' . trim(config('app_settings.uploads.profile_pictures.path'), '/') . '/' . $pp;
        }

        // Generate default avatar based on name initials
        $initials = strtoupper(substr($this->name, 0, 1));
        if (strpos($this->name, ' ') !== false) {
            $names = explode(' ', $this->name);
            $initials = strtoupper(substr($names[0], 0, 1) . substr(end($names), 0, 1));
        }

        $avatarConfig = config('app_settings.services.avatar_service');
        $baseUrl = $avatarConfig['base_url'];
        $size = $avatarConfig['default_size'];
        $background = $avatarConfig['fallback_background'];
        $color = $avatarConfig['fallback_color'];

    return "{$baseUrl}?name={$initials}&background={$background}&color={$color}&size={$size}";
    }

    public function getIsOnlineAttribute()
    {
        $timeoutMinutes = config('app_settings.users.online_timeout_minutes', 5);
        return $this->last_login_at && $this->last_login_at->gt(now()->subMinutes($timeoutMinutes));
    }

    public function getCanReceiveMessagesAttribute()
    {
        return $this->is_active && $this->profile_visibility !== 'private';
    }
    public static $importRules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'user_type' => 'required|in:student,alumni,faculty',
        'registration_number' => 'nullable|string|max:50',
        // Add rules for other fields as needed
        'course' => 'nullable|string|max:255',
        'year_of_graduation' => 'nullable|integer',
        'degree' => 'nullable|string|max:255',
        'department' => 'nullable|string|max:255',
        'subjects_taught' => 'nullable|string|max:255',
        'research_interests' => 'nullable|string|max:255',
        'teaching_experience' => 'nullable|string|max:255',
        'company_name' => 'nullable|string|max:255',
        'job_title' => 'nullable|string|max:255',
        'industry_field' => 'nullable|string|max:255',
        'years_of_experience' => 'nullable|integer',
        'skills' => 'nullable|string|max:255',
        'looking_for_internships' => 'nullable|boolean',
        'open_to_networking' => 'nullable|boolean',
        'open_to_job_referrals' => 'nullable|boolean',
        'willing_to_mentor' => 'nullable|boolean',
        'open_to_startups' => 'nullable|boolean',
        'interested_in_webinars' => 'nullable|boolean',
        'current_city' => 'nullable|string|max:255',
        'hobbies' => 'nullable|string|max:255',
        'has_social_profiles' => 'nullable|boolean',
        'has_research_papers' => 'nullable|boolean',
        'has_professional_profiles' => 'nullable|boolean',
        'address' => 'nullable|string|max:255',
        'phone_number' => 'nullable|string|max:20',
        'is_admin' => 'nullable|boolean',
        'banned' => 'nullable|boolean',
        'auth' => 'nullable|string|max:255',
        'is_verified' => 'nullable|boolean',
        'is_verified_at' => 'nullable|date',
        'email_verified_at' => 'nullable|date',
        'remember_token' => 'nullable|string|max:100',
        'created_at' => 'nullable|date',
        'updated_at' => 'nullable|date',
    ];

    // ===========================================
    // NEW METHODS FOR ENHANCED SOCIAL PLATFORM
    // ===========================================

    /**
     * User preferences relationship
     */
    public function preferences()
    {
        return $this->hasOne(UserPreference::class);
    }

    /**
     * Check if user is following another user
     */
    public function isFollowing(User $user)
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    /**
     * Check if user is followed by another user
     */
    public function isFollowedBy(User $user)
    {
        return $this->followers()->where('follower_id', $user->id)->exists();
    }

    /**
     * Follow another user
     */
    public function follow(User $user)
    {
        if (!$this->isFollowing($user) && $this->id !== $user->id) {
            $status = ($user->preferences && $user->preferences->profile_visibility === 'private') ? 'pending' : 'accepted';
            $this->following()->attach($user->id, ['status' => $status]);
            return true;
        }
        return false;
    }

    /**
     * Unfollow another user
     */
    public function unfollow(User $user)
    {
        return $this->following()->detach($user->id);
    }

    /**
     * Get follower count
     */
    public function getFollowersCountAttribute()
    {
        return $this->followers()->wherePivot('status', 'accepted')->count();
    }

    /**
     * Get following count
     */
    public function getFollowingCountAttribute()
    {
        return $this->following()->wherePivot('status', 'accepted')->count();
    }

    /**
     * Calculate profile completion percentage
     */
    public function calculateProfileCompletion()
    {
        $fields = [
            'profile_picture', 'bio', 'date_of_birth', 'location', 'phone_number',
            'linkedin_url', 'university', 'degree', 'graduation_year'
        ];

        $completed = 0;
        foreach ($fields as $field) {
            if (!empty($this->$field)) {
                $completed++;
            }
        }

        return round(($completed / count($fields)) * 100);
    }

    /**
     * Get suggested users to follow
     */
    public function suggestedUsers($limit = 10)
    {
        $followingIds = $this->following()->pluck('users.id')->toArray();
        $followingIds[] = $this->id; // Exclude self

        return User::whereNotIn('id', $followingIds)
                   ->where('user_type', $this->user_type) // Same user type
                   ->inRandomOrder()
                   ->limit($limit)
                   ->get();
    }

    /**
     * Boot method to create user preferences on user creation
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            // Create default preferences for new users
            $user->preferences()->create([
                'profile_visibility' => 'public',
                'email_notifications' => true,
                'push_notifications' => true,
                'notify_on_follow' => true,
                'notify_on_like' => true,
                'notify_on_comment' => true,
            ]);
        });
    }
}

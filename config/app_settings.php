<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Application Branding & Styling
    |--------------------------------------------------------------------------
    */
    'brand' => [
        'primary_color' => env('BRAND_PRIMARY_COLOR', '#E93434'),
        'secondary_color' => env('BRAND_SECONDARY_COLOR', '#d62c2c'),
        'accent_color' => env('BRAND_ACCENT_COLOR', '#667eea'),
        'gradient_start' => env('BRAND_GRADIENT_START', '#667eea'),
        'gradient_end' => env('BRAND_GRADIENT_END', '#764ba2'),
    ],

    /*
    |--------------------------------------------------------------------------
    | External Services Configuration
    |--------------------------------------------------------------------------
    */
    'services' => [
        'avatar_service' => [
            'provider' => env('AVATAR_SERVICE_PROVIDER', 'ui-avatars'),
            'base_url' => env('AVATAR_SERVICE_URL', 'https://ui-avatars.com/api/'),
            'default_size' => env('AVATAR_DEFAULT_SIZE', 200),
            'fallback_background' => env('AVATAR_FALLBACK_BG', 'E93434'),
            'fallback_color' => env('AVATAR_FALLBACK_COLOR', 'fff'),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Configuration
    |--------------------------------------------------------------------------
    */
    'admin' => [
        'default_email' => env('ADMIN_DEFAULT_EMAIL', 'admin@sangam.edu'),
        'default_name' => env('ADMIN_DEFAULT_NAME', 'System Administrator'),
        'allow_default_login' => env('ADMIN_ALLOW_DEFAULT_LOGIN', false), // NEVER true in production
        'require_secure_passwords' => env('ADMIN_REQUIRE_SECURE_PASSWORDS', true),
        'session_timeout' => env('ADMIN_SESSION_TIMEOUT', 60), // minutes
    ],

    /*
    |--------------------------------------------------------------------------
    | User Settings
    |--------------------------------------------------------------------------
    */
    'users' => [
        'default_profile_visibility' => env('USER_DEFAULT_VISIBILITY', 'public'),
        'allow_registration' => env('USER_ALLOW_REGISTRATION', true),
        'require_email_verification' => env('USER_REQUIRE_EMAIL_VERIFICATION', false),
        'auto_approve_registrations' => env('USER_AUTO_APPROVE', true),
        'min_password_length' => env('USER_MIN_PASSWORD_LENGTH', 8),
        'online_timeout_minutes' => env('USER_ONLINE_TIMEOUT', 5),
    ],

    /*
    |--------------------------------------------------------------------------
    | File Upload Configuration
    |--------------------------------------------------------------------------
    */
    'uploads' => [
        'profile_pictures' => [
            'max_size' => env('UPLOAD_PROFILE_MAX_SIZE', 2048), // KB
            'allowed_types' => ['jpeg', 'jpg', 'png', 'gif', 'webp'],
            'path' => 'profile-pictures',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Security Settings
    |--------------------------------------------------------------------------
    */
    'security' => [
        'show_debug_info' => env('SECURITY_SHOW_DEBUG', false),
        'login_rate_limit' => env('SECURITY_LOGIN_RATE_LIMIT', 5),
        'session_regenerate_on_login' => env('SECURITY_REGENERATE_SESSION', true),
        'force_https' => env('SECURITY_FORCE_HTTPS', false),
    ],

    /*
    |--------------------------------------------------------------------------
    | Application Features
    |--------------------------------------------------------------------------
    */
    'features' => [
        'social_media_enabled' => env('FEATURE_SOCIAL_MEDIA', true),
        'events_enabled' => env('FEATURE_EVENTS', true),
        'user_search_enabled' => env('FEATURE_USER_SEARCH', true),
        'file_uploads_enabled' => env('FEATURE_FILE_UPLOADS', true),
        'profile_editing_enabled' => env('FEATURE_PROFILE_EDITING', true),
        // Dev-only helper: when true AND environment is local/development, broadcast event notifications
        // (event.updated and event.reminder) to all active users to simplify manual verification.
        'events_dev_notify_all' => env('FEATURE_EVENTS_NOTIFY_ALL_LOCAL', false),
    ],
];

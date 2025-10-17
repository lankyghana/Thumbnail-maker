<?php

return [
    /*
    |--------------------------------------------------------------------------
    | thumbnail maker Configuration
    |--------------------------------------------------------------------------
    |
    | Friendly configuration settings for the thumbnail maker application.
    | Tweak these values to control credits, generation limits, image sizes,
    | and AI provider options.
    */

    // Free credits given to new users (supports new and legacy env names)
    'free_credits' => env('THUMBNAIL_MAKER_FREE_CREDITS', env('THUMBLAB_FREE_CREDITS', 5)),

    // Credit costs for different operations
    'credit_costs' => [
        'basic_generation' => 1,
        'premium_generation' => 2,
        'hd_generation' => 3,
        'bulk_generation' => 5,
    ],

    // Generation limits
    'generation_limits' => [
        'free_user_daily' => 3,
        'free_user_monthly' => 10,
        'basic_user_monthly' => 100,
        'pro_user_monthly' => 500,
    ],

    // Image settings
    'image_settings' => [
        'max_file_size' => 10 * 1024 * 1024, // 10MB
        'allowed_formats' => ['jpg', 'jpeg', 'png', 'webp'],
        'thumbnail_sizes' => [
            'youtube' => [1280, 720],
            'instagram' => [1080, 1080],
            'facebook' => [1200, 630],
            'twitter' => [1200, 675],
            'linkedin' => [1200, 627],
        ],
    ],

    // AI Provider settings
    'ai_providers' => [
        'openai' => [
            'enabled' => env('OPENAI_ENABLED', true),
            'api_key' => env('OPENAI_API_KEY'),
            'model' => 'dall-e-3',
            'max_retries' => 3,
        ],
        'stability' => [
            'enabled' => env('STABILITY_ENABLED', false),
            'api_key' => env('STABILITY_API_KEY'),
            'model' => 'stable-diffusion-xl-1024-v1-0',
            'max_retries' => 3,
        ],
    ],

    // Queue settings
    'queue_settings' => [
        'generation_queue' => 'generations',
        'notification_queue' => 'notifications',
        'cleanup_queue' => 'cleanup',
    ],

    // Content safety
    'content_safety' => [
        'enabled' => env('CONTENT_SAFETY_ENABLED', true),
        'blocked_keywords' => [
            'adult', 'nsfw', 'explicit', 'violence', 'hate'
        ],
    ],
];
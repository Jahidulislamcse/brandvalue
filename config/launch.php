<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Launch Countdown Configuration
    |--------------------------------------------------------------------------
    |
    | Set a specific target datetime (e.g. '2026-11-12 13:00:00') in .env using
    | LAUNCH_DATE, or specify LAUNCH_DAYS (default 10) for a dynamic target.
    |
    */
    'launch_date' => env('LAUNCH_DATE', null),
    'countdown_days' => (int) env('LAUNCH_DAYS', 10),

    /*
    |--------------------------------------------------------------------------
    | Brand & Info
    |--------------------------------------------------------------------------
    */
    'tagline' => env('LAUNCH_TAGLINE', 'Crafting something extraordinary'),
    'headline' => env('LAUNCH_HEADLINE', 'Our New Platform Is Almost Here'),
    'description' => env('LAUNCH_DESCRIPTION', 'We are working hard behind the scenes to deliver an unprecedented experience. Subscribe now to get early access and an exclusive launch day perk.'),
    'contact_email' => env('LAUNCH_CONTACT_EMAIL', 'info@bogura.com'),

    /*
    |--------------------------------------------------------------------------
    | Social Links
    |--------------------------------------------------------------------------
    */
    'socials' => [
        'twitter' => env('SOCIAL_TWITTER', '#'),
        'facebook' => env('SOCIAL_FACEBOOK', '#'),
        'linkedin' => env('SOCIAL_LINKEDIN', '#'),
        'github' => env('SOCIAL_GITHUB', '#'),
        'instagram' => env('SOCIAL_INSTAGRAM', '#'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Highlighted Features
    |--------------------------------------------------------------------------
    */
    'features' => [
        [
            'icon' => 'bolt',
            'title' => 'Blazing Fast Performance',
            'description' => 'Engineered from the ground up with next-gen speed, optimized caching, and instant responsiveness.'
        ],
        [
            'icon' => 'shield-check',
            'title' => 'Enterprise Grade Security',
            'description' => 'Multi-layer defense, automated protection, and industry-standard encryption for complete peace of mind.'
        ],
        [
            'icon' => 'sparkles',
            'title' => 'Intelligent Experience',
            'description' => 'Modern, intuitive UI designed to elevate workflows and bring effortless simplicity to every interaction.'
        ],
        [
            'icon' => 'life-buoy',
            'title' => 'Dedicated 24/7 Support',
            'description' => 'Round-the-clock priority assistance and comprehensive resources to empower you at every step.'
        ],
    ],
];

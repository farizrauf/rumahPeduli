<?php

return [
    /*
    |--------------------------------------------------------------------------
    | SEO Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for search engine optimization
    |
    */
    
    'default' => [
        'title' => 'Rumah Peduli - Platform Donasi Panti Asuhan',
        'description' => 'Platform donasi terpercaya untuk panti asuhan di Indonesia. Donasi mudah, transparan, dan berdampak langsung.',
        'keywords' => 'donasi, panti asuhan, yayasan, anak yatim, sedekah, zakat, sosial, Indonesia',
        'og_image' => '/images/og-image.jpg',
        'og_type' => 'website',
        'twitter_card' => 'summary_large_image',
    ],
    
    // Pages configuration
    'pages' => [
        'home' => [
            'title' => 'Rumah Peduli - Platform Donasi Panti Asuhan',
            'description' => 'Platform donasi terpercaya untuk panti asuhan di Indonesia. Donasi mudah, transparan, dan berdampak langsung.',
        ],
        'about' => [
            'title' => 'Tentang Kami - Rumah Peduli',
            'description' => 'Kenali lebih dalam tentang platform donasi Rumah Peduli dan visi misi kami.',
        ],
        'contact' => [
            'title' => 'Kontak - Rumah Peduli',
            'description' => 'Hubungi tim Rumah Peduli untuk informasi dan kerjasama.',
        ],
    ],
    
    // Social media
    'social' => [
        'facebook_app_id' => null,
        'twitter_site' => '@rumahpeduli',
    ],
    
    // Analytics
    'analytics' => [
        'google_analytics_id' => env('GOOGLE_ANALYTICS_ID', null),
        'google_tag_manager_id' => env('GOOGLE_TAG_MANAGER_ID', null),
    ],
    
    // Structured data
    'structured_data' => [
        'organization' => [
            'name' => 'Rumah Peduli',
            'url' => env('APP_URL'),
            'logo' => env('APP_URL') . '/images/logo.png',
            'description' => 'Platform donasi untuk panti asuhan di Indonesia',
        ],
    ],
];
<?php

return [
    'database_connection' => env('DB_CONNECTION_SHOWCASE', 'showcase'),
    /*
    |--------------------------------------------------------------------------
    | Showcase Route Prefix
    |--------------------------------------------------------------------------
    |
    | URL prefix untuk showcase demo websites
    | Contoh: /demo/perusahaan, /demo/sekolah
    |
    */
    'route_prefix' => 'demo',

    /*
    |--------------------------------------------------------------------------
    | Default Theme
    |--------------------------------------------------------------------------
    |
    | Theme default jika tidak ada active_theme di setting
    |
    */
    'default_theme' => 'default',

    /*
    |--------------------------------------------------------------------------
    | Enable Theme Override via URL
    |--------------------------------------------------------------------------
    |
    | Izinkan override theme via query parameter: ?theme=xxx
    | Contoh: /demo/perusahaan?theme=sge
    |
    */
    'enable_theme_override' => true,

    /*
    |--------------------------------------------------------------------------
    | Theme Fallback Priority
    |--------------------------------------------------------------------------
    |
    | Urutan pencarian theme:
    | 1. query parameter (?theme=xxx)
    | 2. setting->active_theme
    | 3. config default_theme
    | 4. 'default'
    |
    */
    'theme_priority' => [
        'query',
        'setting',
        'config',
        'default',
    ],

    /*
    |--------------------------------------------------------------------------
    | Themes Path
    |--------------------------------------------------------------------------
    |
    | Lokasi folder themes di frontend
    |
    */
    'themes_path' => 'frontend',

    /*
    |--------------------------------------------------------------------------
    | Use Random Content
    |--------------------------------------------------------------------------
    |
    | Jika true, gunakan random posts/pages untuk showcase
    | Jika false, gunakan semua content
    |
    */
    'use_random_content' => true,

    /*
    |--------------------------------------------------------------------------
    | Random Content Limit
    |--------------------------------------------------------------------------
    |
    | Jumlah posts/pages yang ditampilkan jika use_random_content true
    |
    */
    'random_content_limit' => 10,

    /*
    |--------------------------------------------------------------------------
    | Enable Lorem Ipsum Fallback
    |--------------------------------------------------------------------------
    |
    | Gunakan lorem ipsum jika tidak ada content
    |
    */
    'lorem_ipsum_fallback' => true,

    /*
    |--------------------------------------------------------------------------
    | Grid Display Config
    |--------------------------------------------------------------------------
    |
    | Config untuk grid showcase di frontend
    |
    */
    'grid' => [
        'per_page' => 6,
        'columns' => 3,
        'show_theme' => true,
        'show_preview_image' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Cache setting dan theme list
    |
    */
    'cache' => [
        'enabled' => true,
        'ttl' => 3600, // 1 hour
        'prefix' => 'showcase_',
    ],

    'cache_default' => false,
];

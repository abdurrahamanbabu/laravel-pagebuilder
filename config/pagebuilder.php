<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Enable Page Builder
    |--------------------------------------------------------------------------
    */
    'enabled' => env('PAGEBUILDER_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Route Configuration
    |--------------------------------------------------------------------------
    */
    'route' => [
        'prefix'      => env('PAGEBUILDER_ROUTE_PREFIX', 'admin/pagebuilder'),
        'middleware'  => ['web', 'auth'],
        'name_prefix' => 'pagebuilder.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Frontend Rendering
    |--------------------------------------------------------------------------
    |
    | The page builder NEVER creates or replaces the host application's
    | master layout. It only renders content into the configured section.
    |
    */
    'frontend' => [
        'layout'  => env('PAGEBUILDER_LAYOUT', 'layouts.master'),
        'section' => env('PAGEBUILDER_SECTION', 'content'),
        'route'   => env('PAGEBUILDER_FRONTEND_ROUTE', true),
    ],

    /*
    |--------------------------------------------------------------------------
    | Editor Settings
    |--------------------------------------------------------------------------
    */
    'editor' => [
        'enabled'     => true,
        'responsive'  => true,
        'history'     => true,
        'max_nesting' => 20,
        'autosave'    => 30, // seconds
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage
    |--------------------------------------------------------------------------
    */
    'storage' => [
        'disk' => env('PAGEBUILDER_DISK', 'public'),
        'path' => env('PAGEBUILDER_PATH', 'pagebuilder'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache
    |--------------------------------------------------------------------------
    */
    'cache' => [
        'enabled' => env('PAGEBUILDER_CACHE', true),
        'ttl'     => env('PAGEBUILDER_CACHE_TTL', 3600),
        'key'     => 'pagebuilder.page.{id}',
    ],

    /*
    |--------------------------------------------------------------------------
    | Security
    |--------------------------------------------------------------------------
    */
    'security' => [
        'html_purifier'     => true,
        'allowed_html_tags' => [
            'p', 'br', 'strong', 'em', 'u', 's', 'a', 'ul', 'ol', 'li',
            'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'blockquote', 'code', 'pre',
            'img', 'figure', 'figcaption', 'span', 'div', 'table', 'thead',
            'tbody', 'tr', 'th', 'td',
        ],
        'max_upload_size' => 5120, // KB
        'allowed_mimes'   => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
            'image/svg+xml',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Widgets
    |--------------------------------------------------------------------------
    |
    | You can disable specific built-in widgets by listing their names here.
    |
    */
    'widgets' => [
        'disabled' => [
            // 'google-map',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Pagination
    |--------------------------------------------------------------------------
    */
    'pagination' => [
        'per_page' => 15,
    ],


    /*
    |--------------------------------------------------------------------------
    | JSON API (optional headless)
    |--------------------------------------------------------------------------
    */
    'api' => [
        'enabled'    => env('PAGEBUILDER_API', false),
        'prefix'     => env('PAGEBUILDER_API_PREFIX', 'api/pagebuilder'),
        'middleware' => ['api'],
    ],

];

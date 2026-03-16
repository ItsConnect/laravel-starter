<?php

/*
|--------------------------------------------------------------------------
| SEO Configuration — ITS Connect Laravel Starter
|--------------------------------------------------------------------------
|
| Default meta tags, Open Graph settings, and sitemap configuration
| for institutional websites. Override per-page using Blade @section.
|
*/

return [

    /*
    |----------------------------------------------------------------------
    | Default Meta Tags
    |----------------------------------------------------------------------
    |
    | Fallback values used when a page does not define its own meta tags.
    |
    */
    'defaults' => [
        'title'       => env('SEO_TITLE', 'ITS Connect — Tecnologia & Hospedagem'),
        'description' => env('SEO_DESCRIPTION', 'Solucoes em tecnologia, hospedagem de sites e desenvolvimento web com infraestrutura moderna e suporte dedicado.'),
        'keywords'    => env('SEO_KEYWORDS', 'hospedagem de sites, desenvolvimento web, tecnologia, cloud, Laravel, TailwindCSS'),
    ],

    /*
    |----------------------------------------------------------------------
    | Open Graph Defaults
    |----------------------------------------------------------------------
    |
    | Used for social media sharing previews (Facebook, LinkedIn, etc.).
    |
    */
    'og' => [
        'default_image' => env('OG_IMAGE', '/images/og-default.png'),
        'type'          => 'website',
        'locale'        => 'pt_BR',
    ],

    /*
    |----------------------------------------------------------------------
    | Twitter Card
    |----------------------------------------------------------------------
    */
    'twitter' => [
        'card'    => 'summary_large_image',
        'site'    => env('TWITTER_HANDLE', ''),
        'creator' => env('TWITTER_HANDLE', ''),
    ],

    /*
    |----------------------------------------------------------------------
    | Sitemap Settings
    |----------------------------------------------------------------------
    |
    | Configuration for automatic sitemap generation.
    | Requires a sitemap package (e.g., spatie/laravel-sitemap).
    |
    */
    'sitemap' => [
        'enabled'    => env('SITEMAP_ENABLED', true),
        'path'       => '/sitemap.xml',
        'cache_ttl'  => 60 * 24, // minutes (24 hours)
        'exclusions' => [
            '/admin*',
            '/api*',
            '/login',
            '/register',
        ],
    ],

    /*
    |----------------------------------------------------------------------
    | Robots
    |----------------------------------------------------------------------
    */
    'robots' => [
        'index'  => env('ROBOTS_INDEX', true),
        'follow' => env('ROBOTS_FOLLOW', true),
    ],

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Mave Configuration
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials and settings for Mave.
    | These settings can be set via environment variables or directly here.
    |
    */

    'key'    => env('MAVE_KEY', ''),
    'sub'    => env('MAVE_SUB', ''),
    'theme'  => env('MAVE_THEME', ''),
    'upload' => filter_var(env('MAVE_UPLOAD', false), FILTER_VALIDATE_BOOLEAN),
    'api_endpoint' => env('MAVE_API_ENDPOINT', 'https://api.mave.io/api/v1'),
    'cdn_endpoint' => env('MAVE_CDN_ENDPOINT', 'https://space-${this.spaceId}.video-dns.com'),
    'components_src' => env('MAVE_COMPONENTS_SRC', 'https://cdn.video-dns.com/npm/@maveio/components/+esm'),

];

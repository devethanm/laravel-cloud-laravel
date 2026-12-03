<?php

return [
    'key_prefix' => env('DEMO_KEY_PREFIX', 'laravel:'),
    'environment' => env('LARAVEL_CLOUD_ENV_NAME', 'local'),
    'commit' => env('LARAVEL_CLOUD_COMMIT_SHA', 'local'),

    // Laravel Cloud injects these when a database or cache is attached to the environment.
    'database_attached' => env('DB_HOST') !== null || env('DB_URL') !== null,
    'cache_attached' => env('REDIS_HOST') !== null || env('REDIS_URL') !== null,
];

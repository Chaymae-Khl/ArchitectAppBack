<?php

return [

    'paths' => [
        'api/*',
        'sanctum/csrf-cookie',
        'documents/*',
        'storage/*',
        'public/*',
    ],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        // Production
        'https://www.archiboards.com',
        'https://archiboards.com',
        'https://api.archiboards.com',

        // Staging
        'https://www.test.archiboards.com',
        'https://test.archiboards.com',
         'https://api-test.archiboards.com',
    //    Local development
        'http://localhost:4200',
        'http://127.0.0.1:8000',
        'http://localhost:8000',
    ],

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => true,

];
<?php

return [

    // Allow CORS on all routes
    'paths' => ['*', 'sanctum/csrf-cookie'],

    // Allow all HTTP methods (GET, POST, PUT, DELETE, etc.)
    'allowed_methods' => ['*'],

    // Allow requests from any origin (you can restrict this later)
   'allowed_origins' => ['*'],

    // Allow all headers
    'allowed_headers' => ['*'],

    // No headers need to be exposed
    'exposed_headers' => [],

    // No caching of preflight response
    'max_age' => 0,

    // Whether or not to allow credentials (e.g. cookies)
    'supports_credentials' => true,

];

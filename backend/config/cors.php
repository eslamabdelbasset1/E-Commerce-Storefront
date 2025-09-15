<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'login', 'register', 'logout', 'user'],

    'allowed_methods' => ['*'],

    // leave empty, use patterns instead
    'allowed_origins' => ['*'],

    // allow ANY domain
    'allowed_origins_patterns' => ['.*'],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,
];

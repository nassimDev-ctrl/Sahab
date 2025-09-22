<?php
return [

    'paths' => ['api/*', 'sanctum/csrf-cookie', 'admin/*'], 

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173', 
        'http://localhost:3000',
        'http://localhost:8000',
        'http://localhost:8080',
        'http://localhost:4000',
        'http://localhost:5000',
        'http://localhost:4200',
        'http://localhost:3001',
        'http://localhost:8001',
        'http://localhost:9000',
        'http://127.0.0.1:5173',
        'http://127.0.0.1:3000',
        'http://127.0.0.1:8000',
        'http://127.0.0.1:8080',
        'http://127.0.0.1:4000',
        'http://127.0.0.1:5000',
        'http://127.0.0.1:4200',
        'http://127.0.0.1:3001',
        'http://127.0.0.1:8001',
        'http://127.0.0.1:9000',
        'https://sahab-ybs5.vercel.app',
        'https://sahab-web.ghinashop.net'
    ], 

    'allowed_origins_patterns' => [],

    'allowed_headers' => ['*'],

    'exposed_headers' => [],

    'max_age' => 0,

    'supports_credentials' => false,

];

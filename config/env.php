<?php

return [
    'db' => [
        'host' => '127.0.0.1',
        'name' => 'apiphp',
        'charset' => 'utf8mb4',
        'user' => 'root',
        'pass' => ''
    ],
    'app' => [
        'env' => 'local',
        'debug' => true,
        'base_url' => 'http://localhost/api_php_native_joakim/public',
        'jwt_secret' => 'GROW_A_GARDEN_AND_STEAL_A_BRAINS>=32_chars',
        'allowed_origins' => ['http://localhost:300', 'http://localhost']
    ]
];
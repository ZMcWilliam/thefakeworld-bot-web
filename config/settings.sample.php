<?php
return [
    'discord' => [
        'client_secret' => '',
    ],

    // Internal bot web API
    'bot_api' => [
        'base_url' => 'http://127.0.0.1:8000',
        'token' => '',
    ],

    'database' => [
        // Bot database (low-privilege user for reads)
        'bot' => [
            'host' => '',
            'user' => '',
            'password' => '',
            'database' => 'thefakeworld',
        ],
        // Bot database (high-privilege user for writes)
        'bot_high' => [
            'host' => '',
            'user' => '',
            'password' => '',
            'database' => 'thefakeworld',
        ],
    ],
];

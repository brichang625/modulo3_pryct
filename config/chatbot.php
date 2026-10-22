<?php

return [
    'prolog' => [
        'url' => env('PROLOG_API_URL', 'http://127.0.0.1:8081'),
        'api_key' => env('PROLOG_API_KEY', ''),
        'timeout' => (float) env('PROLOG_TIMEOUT', 5.0),
        'connect_timeout' => (float) env('PROLOG_CONNECT_TIMEOUT', 1.0),
        'intentos' => (int) env('PROLOG_INTENTOS', 2),
    ],
];

<?php

return [
    'groq' => [
        'api_key' => env('GROQ_API_KEY', ''),
    ],

    'gemini' => [
        'api_key' => env('GEMINI_API_KEY', ''),
    ],

    'timeout' => (int) env('AI_TIMEOUT', 30),
];

<?php

return [
    /*
    |--------------------------------------------------------------------------
    | AI Record Assistant
    |--------------------------------------------------------------------------
    |
    | Purchase-bill photos are sent straight to Gemini Vision. No OCR binary is
    | needed on the computer or server. Gemini returns a structured draft only;
    | the user reviews it and the existing CreatePurchase action saves it.
    |
    */

    'enabled' => env('ASSISTANT_ENABLED', true),

    'upload' => [
        'max_files' => (int) env('ASSISTANT_MAX_FILES', 4),
        'max_kb' => (int) env('ASSISTANT_MAX_UPLOAD_KB', 3072),

        'mimes' => [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/heic',
            'image/heif',
        ],
    ],

    'ai' => [
        'timeout' => (int) env('AI_TIMEOUT', 60),

        'primary' => [
            'provider' => 'gemini',
            'model' => env('GEMINI_MODEL', 'gemini-3.5-flash-lite'),
            'key' => env('GEMINI_API_KEY'),
        ],
    ],
];

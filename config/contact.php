<?php

return [
    'owner_email' => env('CONTACT_OWNER_EMAIL', env('MAIL_FROM_ADDRESS', 'hello@example.com')),

    'rate_limit' => [
        'max_attempts' => (int) env('CONTACT_RATE_LIMIT_MAX_ATTEMPTS', 5),
        'decay_seconds' => (int) env('CONTACT_RATE_LIMIT_DECAY_SECONDS', 60),
    ],

    'deepseek' => [
        'api_key' => env('DEEPSEEK_API_KEY'),
        'base_url' => rtrim((string) env('DEEPSEEK_BASE_URL', 'https://api.deepseek.com'), '/'),
        'model' => env('DEEPSEEK_MODEL', 'deepseek-v4-flash'),
        'timeout' => (int) env('DEEPSEEK_TIMEOUT', 12),
        'thinking' => env('DEEPSEEK_THINKING', true),
        'reasoning_effort' => env('DEEPSEEK_REASONING_EFFORT', 'high'),
    ],
];

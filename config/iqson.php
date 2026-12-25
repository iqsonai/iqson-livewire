<?php

return [

    // Your IQ Son API key. Create one at https://iqson.ai/developer
    'api_key' => env('IQSON_API_KEY'),

    'base_url' => env('IQSON_API_BASE', 'https://iqson.ai/api/v1'),

    // Default model. Empty: the first model your key can use.
    'model' => env('IQSON_MODEL'),

    // Seconds to wait for one answer.
    'timeout' => (int) env('IQSON_TIMEOUT', 180),

    'chat' => [

        // Instructions for the assistant. A component can set its own with the `system` attribute.
        'system' => env('IQSON_CHAT_SYSTEM'),

        // How many of the latest messages are sent with each question.
        'max_messages' => 30,

        // Longest message, in characters.
        'max_chars' => 4000,

        // Answers per minute for one visitor (signed-in user, else IP address). 0 turns the limit off.
        'rate_limit' => 20,

        // Extra chat fields sent with every question, such as ['temperature' => 0.3, 'max_tokens' => 800].
        'options' => [],

    ],

];

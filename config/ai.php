<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Driver padrão de IA
    |--------------------------------------------------------------------------
    | Valores aceitos: openai | anthropic | gemini | deepseek
    */
    'driver' => env('AI_DRIVER', 'openai'),

    /*
    |--------------------------------------------------------------------------
    | Configuração dos drivers disponíveis
    |--------------------------------------------------------------------------
    */
    'drivers' => [

        'openai' => [
            'api_key' => env('AI_API_KEY'),
            'model' => env('AI_MODEL', 'gpt-4o-mini'),
            'base_url' => 'https://api.openai.com/v1',
            'max_tokens' => (int) env('AI_MAX_TOKENS', 1024),
            'temperature' => (float) env('AI_TEMPERATURE', 0.4),
        ],

        'anthropic' => [
            'api_key' => env('AI_API_KEY'),
            'model' => env('AI_MODEL', 'claude-sonnet-4-6'),
            'base_url' => 'https://api.anthropic.com/v1',
            'max_tokens' => (int) env('AI_MAX_TOKENS', 1024),
            'temperature' => (float) env('AI_TEMPERATURE', 0.4),
            'version' => '2023-06-01',
        ],

        'gemini' => [
            'api_key' => env('AI_API_KEY'),
            'model' => env('AI_MODEL', 'gemini-2.0-flash'),
            'base_url' => 'https://generativelanguage.googleapis.com/v1beta',
            'max_tokens' => (int) env('AI_MAX_TOKENS', 1024),
            'temperature' => (float) env('AI_TEMPERATURE', 0.4),
        ],

        'deepseek' => [
            'api_key' => env('DEEPSEEK_API_KEY', env('AI_API_KEY')),
            'model' => env('DEEPSEEK_MODEL', env('AI_MODEL', 'deepseek-chat')),
            'base_url' => 'https://api.deepseek.com/v1',
            'max_tokens' => (int) env('AI_MAX_TOKENS', 1024),
            'temperature' => (float) env('AI_TEMPERATURE', 0.4),
        ],

    ],

];

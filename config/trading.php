<?php

return [
    'exchange' => [
        'base_url' => env('MB_BASE_URL', 'https://api.mercadobitcoin.net/api/v4'),
        'api_key' => env('MB_API_KEY'),
        'api_secret' => env('MB_API_SECRET'),
        'timeout' => (int) env('MB_TIMEOUT', 10),
        'trading_fee_percent' => (float) env('MB_TRADING_FEE_PERCENT', 0.2),
    ],

    'simulation' => [
        'fee_percent' => (float) env(
            'TRADING_SIMULATION_FEE_PERCENT',
            env('MB_TRADING_FEE_PERCENT', 0.2)
        ),
    ],

    'ai_strategy' => [
        'enabled' => (bool) env('AI_STRATEGY_ENABLED', true),
        'min_confidence' => (float) env('AI_STRATEGY_MIN_CONFIDENCE', 0.65),
        'min_quantity_gain_percent' => (float) env('AI_STRATEGY_MIN_QUANTITY_GAIN_PERCENT', 3),
        'max_loss_percent' => (float) env('AI_STRATEGY_MAX_LOSS_PERCENT', 4),
        'lookback_decisions' => (int) env('AI_STRATEGY_LOOKBACK_DECISIONS', 20),
        'max_cryptocurrencies_per_run' => (int) env('AI_STRATEGY_MAX_CRYPTOS_PER_RUN', 10),
    ],

    'package_margins' => [
        ['percent' => 1, 'weight' => 20],
        ['percent' => 2, 'weight' => 30],
        ['percent' => 3, 'weight' => 30],
        ['percent' => 5, 'weight' => 20],
    ],
];

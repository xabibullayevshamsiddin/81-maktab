<?php

return [
    'base_url' => rtrim((string) env('DAVRA_GAMES_BASE_URL', 'https://davrabooks.uz'), '/'),
    'api_key' => trim((string) env('DAVRA_GAMES_API_KEY', '')),
    'client_id' => trim((string) env('DAVRA_GAMES_CLIENT_ID', '')),
    'webhook_secret' => trim((string) env('DAVRA_GAMES_WEBHOOK_SECRET', '')),
    'cache_ttl' => max(30, (int) env('DAVRA_GAMES_CACHE_TTL', 300)),
    'timeout' => max(3, min(30, (int) env('DAVRA_GAMES_TIMEOUT', 12))),
    'webhook_tolerance_seconds' => 300,
    'create_cost_coins' => 30,
];

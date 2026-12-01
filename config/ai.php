<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Conversation History Store
    |--------------------------------------------------------------------------
    |
    | Session bloat'ni oldini olish uchun AI suhbat history'ni alohida cache
    | store'da saqlaymiz. Production uchun Redis tavsiya etiladi.
    |
    */
    'history_store' => env('AI_HISTORY_CACHE_STORE', env('CACHE_LIMITER_STORE', env('CACHE_DRIVER', 'file'))),
    'history_ttl_minutes' => (int) env('AI_HISTORY_TTL_MINUTES', 180),
    'history_max_items' => (int) env('AI_HISTORY_MAX_ITEMS', 10),

    /*
    |--------------------------------------------------------------------------
    | Queue & Cache knobs
    |--------------------------------------------------------------------------
    */
    'response_cache_ttl_minutes' => (int) env('AI_RESPONSE_CACHE_TTL_MINUTES', 5),

    /*
    |--------------------------------------------------------------------------
    | Translation
    |--------------------------------------------------------------------------
    |
    | AI tarjima so'rovlarini Google Cloud Translation orqali bajaradi.
    | GOOGLE_TRANSLATE_API_KEY bo'sh bo'lsa, Gemini fallback ishlaydi.
    |
    */
    'translation_cache_ttl_minutes' => (int) env('AI_TRANSLATION_CACHE_TTL_MINUTES', 1440),
    'translation_timeout_seconds' => (int) env('AI_TRANSLATION_TIMEOUT_SECONDS', 8),

];

<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Telegram Bot Configuration
    |--------------------------------------------------------------------------
    |
    | TELEGRAM_BOT_TOKEN — BotFather dan olingan token
    | TELEGRAM_BOT_USERNAME — Bot username (@ belgisisiz)
    | TELEGRAM_WEBHOOK_SECRET — Webhookni himoya qilish uchun tasodifiy satr
    |
    */

    'bot_token' => env('TELEGRAM_BOT_TOKEN', ''),
    'bot_username' => ltrim((string) env('TELEGRAM_BOT_USERNAME', ''), '@'),
    'webhook_secret' => env('TELEGRAM_WEBHOOK_SECRET', ''),
    // MTProto (my.telegram.org → API development tools): 20 MB dan katta kanal videolarini yuklab olish uchun.
    'api_id' => (int) env('TELEGRAM_API_ID', 0),
    'api_hash' => (string) env('TELEGRAM_API_HASH', ''),
    'admin_chat_id' => (string) env('TELEGRAM_ADMIN_CHAT_ID', ''),
    // Xatolik ogohlantirishlari va baza zaxirasi faqat PRODUCTION serverdan (va faqat super adminga) yuboriladi.
    // Lokal/test muhitda avtomatik o'chiq. Majburan yoqish/o'chirish: TELEGRAM_ADMIN_NOTIFICATIONS=true|false
    'admin_notifications_enabled' => filter_var(
        env('TELEGRAM_ADMIN_NOTIFICATIONS', env('APP_ENV') === 'production'),
        FILTER_VALIDATE_BOOLEAN
    ),
    'backup_enabled' => filter_var(env('TELEGRAM_BACKUP_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    'backup_time' => (string) env('TELEGRAM_BACKUP_TIME', '04:00'),
    'error_alerts_enabled' => filter_var(env('TELEGRAM_ERROR_ALERTS_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    'cron_secret' => (string) env('TELEGRAM_CRON_SECRET', env('TELEGRAM_WEBHOOK_SECRET', '')),

    /*
    |--------------------------------------------------------------------------
    | API base URL
    |--------------------------------------------------------------------------
    */
    'api_base' => 'https://api.telegram.org',

    /*
    |--------------------------------------------------------------------------
    | Verification settings
    |--------------------------------------------------------------------------
    |
    | token_length — Tasodifiy token uzunligi
    | expires_minutes — Verifikatsiya muddati (daqiqa)
    | cleanup_interval — Eskirgan yozuvlarni tozalash intervali
    |
    */

    'token_length' => 40,
    'expires_minutes' => env('TELEGRAM_VERIFY_EXPIRES_MINUTES', 30),
    'cleanup_interval' => 60, // daqiqa

];

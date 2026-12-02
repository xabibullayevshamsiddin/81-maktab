<?php

return [
    // Receipt contents are encrypted in the database and never published to public storage.
    'receipt_max_kb' => 5120,
    'quote_hours' => 24,
    'ai_key' => env('DONATION_RECEIPT_AI_KEY', env('GEMINI_API_KEY')),
    'ai_model' => env('DONATION_RECEIPT_AI_MODEL', env('GEMINI_MODEL', 'gemini-3-flash-preview')),
];

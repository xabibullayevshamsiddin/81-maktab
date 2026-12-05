<?php

use App\Http\Controllers\CronController;
use App\Http\Controllers\TelegramWebhookController;
use Illuminate\Support\Facades\Route;

Route::post('telegram/webhook/{secret}', [TelegramWebhookController::class, 'handle'])
    ->name('telegram.webhook');

Route::match(['get', 'post'], 'cron/backup/{secret}', [CronController::class, 'backup'])
    ->name('cron.backup');

Route::match(['get', 'post'], 'cron/tick/{secret}', [CronController::class, 'tick'])
    ->name('cron.tick');

Route::match(['get', 'post'], 'cron/large-videos/{secret}', [CronController::class, 'largeVideos'])
    ->name('cron.large-videos');

Route::post('cron/migrate/{secret}', [CronController::class, 'migrate'])
    ->name('cron.migrate');

Route::get('telegram/status/{token}', [TelegramWebhookController::class, 'status'])
    ->name('telegram.status')
    ->middleware('throttle:30,1');

Route::get('telegram/complete/{token}', [TelegramWebhookController::class, 'complete'])
    ->name('telegram.complete');

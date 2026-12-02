<?php

use App\Http\Controllers\Api\DavraGamesWebhookController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Davra Books real-time o'yinlar webhook qabul qiluvchisi (HMAC-SHA256)
Route::post('/davrabooks/webhook', [DavraGamesWebhookController::class, 'handle'])
    ->middleware('throttle:120,1')
    ->name('api.davrabooks.webhook');

<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\DavraGame;
use App\Services\DavraGamesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DavraGamesWebhookController extends Controller
{
    public function handle(Request $request, DavraGamesService $games): JsonResponse
    {
        if ($games->webhookSecret() === '') {
            return response()->json([
                'ok' => false,
                'error' => 'webhook_not_configured',
            ], 503);
        }

        $timestamp = (string) $request->header('X-Davra-Timestamp', '');
        $signature = (string) $request->header('X-Davra-Signature', '');
        $rawBody = $request->getContent();

        if (!$games->verifyWebhookSignature($timestamp, $signature, $rawBody)) {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_signature',
            ], 401);
        }

        $event = (string) $request->header('X-Davra-Event', (string) $request->input('event', ''));
        $gamePayload = $request->input('game');

        if ($event === 'game.test') {
            return response()->json([
                'ok' => true,
                'event' => 'game.test',
                'received_at' => now()->toIso8601String(),
            ]);
        }

        if (!DavraGame::schemaReady()) {
            return response()->json([
                'ok' => false,
                'error' => 'table_not_migrated',
            ], 503);
        }

        if (!is_array($gamePayload)) {
            return response()->json([
                'ok' => false,
                'error' => 'missing_game_payload',
            ], 422);
        }

        if ($event === 'game.deleted') {
            $davraId = (int) ($gamePayload['davra_id'] ?? $gamePayload['id'] ?? 0);
            $slug = trim((string) ($gamePayload['slug'] ?? ''));

            if ($davraId > 0) {
                DavraGame::where('davra_id', $davraId)->delete();
            } elseif ($slug !== '') {
                DavraGame::where('slug', $slug)->delete();
            }

            $games->bumpCacheVersion();

            return response()->json(['ok' => true, 'event' => $event, 'action' => 'deleted']);
        }

        $saved = $games->upsertFromPayload($gamePayload);
        if (!$saved) {
            return response()->json([
                'ok' => false,
                'error' => 'invalid_game_payload',
            ], 422);
        }

        $games->bumpCacheVersion();

        return response()->json([
            'ok' => true,
            'event' => $event,
            'action' => 'upserted',
            'davra_id' => $saved->davra_id,
            'slug' => $saved->slug,
        ]);
    }
}

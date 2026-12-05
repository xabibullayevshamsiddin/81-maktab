<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Services\DatabaseBackupService;
use App\Services\SchoolClassLifecycleService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class CronController extends Controller
{
    /**
     * Kunlik 04:00 zaxira (EliteHost jadvali). Qo'shimcha/majburiy zaxira yo'q:
     * kuniga 1 marta, faqat 04:00 dan keyin, faqat super adminga (DatabaseBackupService qoidalari).
     */
    public function backup(Request $request, string $secret, DatabaseBackupService $backupService): JsonResponse
    {
        if (! $this->isValidSecret($secret)) {
            return response()->json(['ok' => false, 'error' => 'Forbidden'], 403);
        }

        $result = $backupService->sendBackupToTelegram(null, 'cron');

        if (! empty($result['skipped'])) {
            return response()->json([
                'ok' => true,
                'skipped' => true,
                'message' => $result['message'],
                'last_backup_at' => SiteSetting::get('last_telegram_backup_at'),
            ]);
        }

        $status = $result['ok'] ? 200 : (! empty($result['outside_window']) ? 422 : 500);

        return response()->json([
            'ok' => $result['ok'],
            'message' => $result['message'],
            'filename' => $result['meta']['filename'] ?? null,
            'size' => isset($result['meta']['compressed_bytes'])
                ? DatabaseBackupService::formatBytes((int) $result['meta']['compressed_bytes'])
                : null,
        ], $status);
    }

    /** Katta kanal videolarini yuklash (qo'lda yoki tashqi cron). Javob darhol qaytadi, ish javobdan keyin bajariladi. */
    public function largeVideos(string $secret, \App\Services\TelegramChannel\LargeVideoDownloader $downloader): JsonResponse
    {
        if (! $this->isValidSecret($secret)) {
            return response()->json(['ok' => false, 'error' => 'Forbidden'], 403);
        }

        app()->terminating(static function (): void {
            ignore_user_abort(true);
            if ((int) ini_get('max_execution_time') !== 0) {
                @set_time_limit(900);
            }
            try {
                Artisan::call('telegram:fetch-large-videos');
                $output = trim(Artisan::output());
            } catch (\Throwable $e) {
                $output = 'XATO: '.$e->getMessage();
            }
            Cache::put('telegram:large-videos:last-run', ['at' => now()->toDateTimeString(), 'output' => $output], now()->addDay());
        });

        return response()->json([
            'ok' => true,
            'configured' => $downloader->configured(),
            'proc_open' => function_exists('proc_open'),
            'set_time_limit' => function_exists('set_time_limit'),
            'last_run' => Cache::get('telegram:large-videos:last-run'),
        ]);
    }

    public function tick(Request $request, string $secret): JsonResponse
    {
        if (! $this->isValidSecret($secret)) {
            return response()->json(['ok' => false, 'error' => 'Forbidden'], 403);
        }

        $now = now('Asia/Tashkent');
        $today = $now->toDateString();
        $ran = [];

        // 1. Muddati tugagan donorlar va vaqtinchalik bloklarni tozalash
        try {
            Artisan::call('donations:expire');
            $ran[] = 'donations:expire';
        } catch (\Throwable) {
        }

        try {
            Artisan::call('users:unblock-expired');
            $ran[] = 'users:unblock-expired';
        } catch (\Throwable) {
        }

        try {
            Artisan::call('telegram:clean-expired');
            $ran[] = 'telegram:clean-expired';
        } catch (\Throwable) {
        }

        // 2. Kunlik statistika hisoboti (soat 08:00 dan keyin, kuniga 1 marta)
        // Eslatma: baza zaxirasi bu yerda olinmaydi — u faqat 04:00 jadvalida (cron/backup) olinadi.
        if ($now->format('H:i') >= '08:00' && SiteSetting::get('last_daily_stats_report_date') !== $today) {
            try {
                Artisan::call('stats:send-report', ['--period' => 'daily']);
                SiteSetting::set('last_daily_stats_report_date', $today);
                $ran[] = 'stats:send-report';
            } catch (\Throwable) {
            }
        }

        // 3. Yangi o'quv yili (1-sentabr): o'quvchilarni keyingi sinfga o'tkazish, 11-sinflar ota-ona rejimiga.
        try {
            if ((int) ini_get('max_execution_time') !== 0) {
                @set_time_limit(300);
            }
            $promotion = app(SchoolClassLifecycleService::class)->runAutomaticPromotionIfDue($now);
            if ($promotion !== null) {
                $ran[] = 'grades:promote';
                Log::notice('grades.auto_promotion.done', $promotion);
            }
        } catch (\Throwable $e) {
            Log::error('grades.auto_promotion.failed', ['error' => $e->getMessage()]);
        }
        return response()->json([
            'ok' => true,
            'time_tashkent' => $now->format('Y-m-d H:i:s'),
            'ran' => $ran,
        ]);
    }

    public function migrate(Request $request, string $secret): JsonResponse
    {
        if (! $this->isValidSecret($secret)) {
            return response()->json(['ok' => false, 'error' => 'Forbidden'], 403);
        }

        Artisan::call('migrate', ['--force' => true]);
        $migrateOutput = trim(Artisan::output());

        $syncOutput = null;
        if ($request->boolean('sync_games')) {
            Artisan::call('davra:sync-games');
            $syncOutput = trim(Artisan::output());
        }

        Artisan::call('optimize:clear');
        $clearOutput = trim(Artisan::output());

        return response()->json([
            'ok' => true,
            'migrate' => $migrateOutput,
            'sync_games' => $syncOutput,
            'optimize_clear' => $clearOutput,
        ]);
    }

    private function isValidSecret(string $secret): bool
    {
        $expected = trim((string) config('telegram.cron_secret', ''));
        if ($expected === '') {
            $expected = trim((string) config('telegram.webhook_secret', ''));
        }

        return $expected !== '' && hash_equals($expected, $secret);
    }
}

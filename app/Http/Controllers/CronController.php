<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use App\Services\DatabaseBackupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;

class CronController extends Controller
{
    public function backup(Request $request, string $secret, DatabaseBackupService $backupService): JsonResponse
    {
        if (! $this->isValidSecret($secret)) {
            return response()->json(['ok' => false, 'error' => 'Forbidden'], 403);
        }

        $today = now('Asia/Tashkent')->toDateString();
        $force = $request->boolean('force');

        if (! $force && SiteSetting::get('last_telegram_backup_date') === $today) {
            return response()->json([
                'ok' => true,
                'skipped' => true,
                'message' => 'Bugungi zaxira allaqachon yuborilgan.',
                'last_backup_at' => SiteSetting::get('last_telegram_backup_at'),
            ]);
        }

        $result = $backupService->sendBackupToTelegram(null, 'cron');

        return response()->json([
            'ok' => $result['ok'],
            'message' => $result['message'],
            'filename' => $result['meta']['filename'] ?? null,
            'size' => isset($result['meta']['compressed_bytes'])
                ? DatabaseBackupService::formatBytes((int) $result['meta']['compressed_bytes'])
                : null,
        ], $result['ok'] ? 200 : 500);
    }

    public function tick(Request $request, string $secret, DatabaseBackupService $backupService): JsonResponse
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

        // 2. Kunlik baza zaxirasi (soat 04:00 dan keyin, kuniga 1 marta)
        $enabledSetting = SiteSetting::get('telegram_backup_enabled', null);
        $backupEnabled = $enabledSetting !== null
            ? $enabledSetting === '1'
            : (bool) config('telegram.backup_enabled', true);

        $backupTime = trim((string) (SiteSetting::get('telegram_backup_time', '') ?: config('telegram.backup_time', '04:00')));
        if (! preg_match('/^\d{2}:\d{2}$/', $backupTime)) {
            $backupTime = '04:00';
        }

        $backupResult = null;
        if (
            $backupEnabled
            && $now->format('H:i') >= $backupTime
            && SiteSetting::get('last_telegram_backup_date') !== $today
            && Cache::add('tg_backup_daily_lock_'.$today, 1, 300)
        ) {
            $backupResult = $backupService->sendBackupToTelegram(null, 'scheduled');
            $ran[] = 'db:backup-telegram';
        }

        // 3. Kunlik statistika hisoboti (soat 08:00 dan keyin, kuniga 1 marta)
        if ($now->format('H:i') >= '08:00' && SiteSetting::get('last_daily_stats_report_date') !== $today) {
            try {
                Artisan::call('stats:send-report', ['--period' => 'daily']);
                SiteSetting::set('last_daily_stats_report_date', $today);
                $ran[] = 'stats:send-report';
            } catch (\Throwable) {
            }
        }

        return response()->json([
            'ok' => true,
            'time_tashkent' => $now->format('Y-m-d H:i:s'),
            'ran' => $ran,
            'backup' => $backupResult ? ['ok' => $backupResult['ok'], 'message' => $backupResult['message']] : null,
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

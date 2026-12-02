<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use App\Services\DatabaseBackupService;
use App\Services\TelegramService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

/**
 * Self-healing daily 04:00 (Asia/Tashkent) Telegram backup safeguard.
 * Runs asynchronously in `app()->terminating()` only when the scheduled time
 * has passed and today's backup has not yet been delivered.
 */
class RunScheduledTelegramBackup
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (app()->runningUnitTests() || app()->environment('testing')) {
            return $response;
        }

        if ($request->ajax() || $request->wantsJson() || $request->is('cron/*', 'telegram/*')) {
            return $response;
        }

        try {
            $now = now('Asia/Tashkent');
            $today = $now->toDateString();

            // Fast path: check at most once per minute across all requests
            if (! Cache::add('tg_backup_probe_'.$today.'_'.$now->format('H_i'), 1, 55)) {
                return $response;
            }

            $enabledSetting = SiteSetting::get('telegram_backup_enabled', null);
            $enabled = $enabledSetting !== null
                ? $enabledSetting === '1'
                : (bool) config('telegram.backup_enabled', true);

            if (! $enabled) {
                return $response;
            }

            $backupTime = trim((string) (SiteSetting::get('telegram_backup_time', '') ?: config('telegram.backup_time', '04:00')));
            if (! preg_match('/^\d{2}:\d{2}$/', $backupTime)) {
                $backupTime = '04:00';
            }

            if ($now->format('H:i') < $backupTime) {
                return $response;
            }

            if (SiteSetting::get('last_telegram_backup_date') === $today) {
                return $response;
            }

            if (app(TelegramService::class)->resolveAdminChatId() === null) {
                return $response;
            }

            if (! Cache::add('tg_backup_daily_lock_'.$today, 1, 300)) {
                return $response;
            }

            app()->terminating(function (): void {
                try {
                    app(DatabaseBackupService::class)->sendBackupToTelegram(null, 'scheduled');
                } catch (\Throwable) {
                    // Errors are already logged & reported inside DatabaseBackupService
                }
            });
        } catch (\Throwable) {
            // Never affect visitor responses
        }

        return $response;
    }
}

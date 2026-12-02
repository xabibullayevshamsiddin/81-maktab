<?php

namespace App\Console\Commands;

use App\Models\ContactMessage;
use App\Models\CourseEnrollment;
use App\Models\Result;
use App\Models\User;
use App\Models\UserActivity;
use App\Services\TelegramService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendAdminStatsReport extends Command
{
    protected $signature = 'stats:send-report {--period=daily : daily yoki weekly}';

    protected $description = 'Kunlik yoki haftalik statistika hisobotini faqat super adminga Telegram orqali yuborish';

    public function handle(TelegramService $telegram): int
    {
        if (! $telegram->adminNotificationsEnabled()) {
            $this->info('Telegram admin bildirishnomalari lokal/test muhitda o\'chirilgan.');

            return self::SUCCESS;
        }

        $targetChatId = $telegram->resolveAdminChatId();
        if ($targetChatId === null) {
            $this->warn('TELEGRAM_ADMIN_CHAT_ID sozlanmagan — hisobot yuborilmadi.');

            return self::SUCCESS;
        }

        $period = $this->option('period');
        $since = $period === 'weekly' ? now()->subWeek() : now()->subDay();

        $periodLabel = $period === 'weekly' ? 'Haftalik' : 'Kunlik';
        $dateRange = $since->format('d.m.Y') . ' — ' . now()->format('d.m.Y');

        // ── Statistikani yig'ish ──

        // Yangi ro'yxatdan o'tganlar
        $newUsers = User::where('created_at', '>=', $since)->count();

        // Faol foydalanuvchilar (UserActivity orqali)
        $activeUsers = UserActivity::where('occurred_at', '>=', $since)
            ->distinct('user_id')
            ->count('user_id');

        // Yangi kurslarga yozilishlar
        $newEnrollments = CourseEnrollment::where('created_at', '>=', $since)->count();

        // Yangi imtihon topshirishlar
        $newExamSubmissions = Result::where('submitted_at', '>=', $since)
            ->where('status', 'submitted')
            ->count();

        // Yangi aloqa xabarlari
        $newContactMessages = ContactMessage::where('created_at', '>=', $since)->count();

        // ── Matnni yaratish ──

        $text = "📊 <b>{$periodLabel} hisobot</b>\n"
            . "━━━━━━━━━━━━━━━━━━━━\n\n"
            . "📅 <b>Sanalar:</b> {$dateRange}\n\n"
            . "👤 Yangi foydalanuvchilar: <b>{$newUsers}</b>\n"
            . "⚡ Faol foydalanuvchilar: <b>{$activeUsers}</b>\n"
            . "📚 Yangi kursga yozilishlar: <b>{$newEnrollments}</b>\n"
            . "📝 Yangi imtihon topshirishlar: <b>{$newExamSubmissions}</b>\n"
            . "📬 Yangi aloqa xabarlari: <b>{$newContactMessages}</b>\n\n"
            . "━━━━━━━━━━━━━━━━━━━━";

        // ── Faqat super admin (TELEGRAM_ADMIN_CHAT_ID) ga yuborish ──
        $sentCount = 0;

        try {
            if ($telegram->sendMessage($targetChatId, $text) !== null) {
                $sentCount++;
            }
        } catch (\Throwable $e) {
            Log::error('Telegram super admin stats report failed', [
                'chat_id' => $targetChatId,
                'period' => $period,
                'error' => $e->getMessage(),
            ]);
        }

        $this->info("{$periodLabel} hisobot super adminga yuborildi ({$sentCount}).");

        return self::SUCCESS;
    }
}

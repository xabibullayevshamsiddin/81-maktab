<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\DailySiteVisit;
use App\Models\Exam;
use App\Models\Post;
use App\Models\Result;
use App\Models\SiteSetting;
use App\Models\Teacher;
use App\Models\TeacherComment;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

/**
 * Super Admin Telegram monitoring, commands, and critical error alerting.
 */
class TelegramAdminToolkit
{
    public function __construct(
        private TelegramService $telegram,
        private DatabaseBackupService $backupService,
    ) {}

    public function adminMenuMarkup(): array
    {
        return [
            'inline_keyboard' => [
                [
                    ['text' => '🖥 Server holati', 'callback_data' => 'admin_cmd:server'],
                ],
                [
                    ['text' => '📊 Jonli statistika', 'callback_data' => 'admin_cmd:stats'],
                    ['text' => '📋 Oxirgi xatolar', 'callback_data' => 'admin_cmd:errors'],
                ],
                [
                    ['text' => '🧹 Keshni tozalash', 'callback_data' => 'admin_cmd:clearcache'],
                    ['text' => '⏳ Donorlarni tekshirish', 'callback_data' => 'admin_cmd:expiredonors'],
                ],
            ],
        ];
    }

    public function sendAdminMenu(int $chatId): void
    {
        if (! $this->telegram->isAdminChat($chatId)) {
            $this->telegram->sendMessage($chatId, "⛔ Bu buyruq faqat super admin uchun.");

            return;
        }

        $backupTime = DatabaseBackupService::BACKUP_TIME;
        $lastBackup = SiteSetting::get('last_telegram_backup_at', 'Hali olinmagan') ?: 'Hali olinmagan';

        $text = "🛡 <b>81-IDUM — Super Admin Boshqaruv Paneli</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."⏰ Avtomatik baza zaxirasi: <b>faqat har kuni {$backupTime}</b> (Toshkent) — faqat sizga yuboriladi\n"
            ."💾 Oxirgi zaxira: <b>".htmlspecialchars((string) $lastBackup)."</b>\n\n"
            ."<b>Tezkor buyruqlar:</b>\n"
            ."• /server — Server, baza va navbatlar holati\n"
            ."• /stats — Bugungi va umumiy statistika\n"
            ."• /errors — Oxirgi server xatolari\n"
            ."• /clearcache — Sayt keshini tozalash\n"
            ."• /expiredonors — Muddati tugagan donorlarni tozalash\n\n"
            ."👇 Yoki pastdagi tugmalardan foydalaning:";

        $this->telegram->sendMessage($chatId, $text, $this->adminMenuMarkup());
    }

    /**
     * Qo'lda zaxira olish o'chirilgan: zaxira faqat har kuni 04:00 da avtomatik olinadi.
     */
    public function handleBackupCommand(int $chatId): void
    {
        if (! $this->telegram->isAdminChat($chatId)) {
            $this->telegram->sendMessage($chatId, "⛔ Bu buyruq faqat super admin uchun.");

            return;
        }

        $this->telegram->sendMessage(
            $chatId,
            "ℹ️ Baza zaxirasi qo'lda olinmaydi.\n\n"
            .'⏰ Zaxira faqat har kuni <b>'.DatabaseBackupService::BACKUP_TIME.'</b> (Toshkent) da avtomatik olinadi va faqat sizga yuboriladi.',
            $this->adminMenuMarkup()
        );
    }

    public function handleServerStatusCommand(int $chatId): void
    {
        if (! $this->telegram->isAdminChat($chatId)) {
            $this->telegram->sendMessage($chatId, "⛔ Bu buyruq faqat super admin uchun.");

            return;
        }

        $dbStart = microtime(true);
        $dbStatus = '🟢 Ulangan';
        try {
            DB::select('SELECT 1');
            $dbMs = round((microtime(true) - $dbStart) * 1000, 1);
            $dbStatus .= " ({$dbMs} ms)";
        } catch (Throwable $e) {
            $dbStatus = '🔴 Xato: '.mb_substr($e->getMessage(), 0, 80);
        }

        $freeSpace = @disk_free_space(base_path());
        $totalSpace = @disk_total_space(base_path());
        $diskLine = ($freeSpace !== false && $totalSpace !== false && $totalSpace > 0)
            ? DatabaseBackupService::formatBytes((int) $freeSpace).' / '.DatabaseBackupService::formatBytes((int) $totalSpace)
            : 'Noma\'lum';

        $unreadContacts = ContactMessage::query()->where('is_read', false)->count();
        $pendingCourseOpens = User::query()->where('course_open_request_pending', true)->count();
        $pendingEnrollments = CourseEnrollment::query()->where('status', CourseEnrollment::STATUS_PENDING)->count();
        $pendingComments = Comment::query()->where('is_approved', false)->count()
            + TeacherComment::query()->where('is_approved', false)->count();
        $activeDonors = User::query()->activeDonors()->count();
        $blockedUsers = User::query()->where('is_blocked', true)->count();

        $lastBackupAt = SiteSetting::get('last_telegram_backup_at', 'Hali yo\'q') ?: 'Hali yo\'q';
        $lastBackupSize = SiteSetting::get('last_telegram_backup_size', '') ?: '';
        $lastBackupInfo = $lastBackupSize !== '' ? "{$lastBackupAt} ({$lastBackupSize})" : (string) $lastBackupAt;
        $logErrors24h = $this->countRecentErrors();

        $text = "🖥 <b>Server va Sayt Holati</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n"
            ."🕒 Vaqt: <b>".now('Asia/Tashkent')->format('d.m.Y H:i:s')."</b>\n"
            ."🗄 Baza: {$dbStatus}\n"
            ."🐘 PHP: <b>".PHP_VERSION."</b> | Xotira: <b>".ini_get('memory_limit')."</b>\n"
            ."💿 Disk bo'sh joyi: <b>{$diskLine}</b>\n"
            ."💾 Oxirgi backup: <b>".htmlspecialchars($lastBackupInfo)."</b>\n"
            ."🚨 Oxirgi log xatolari: <b>{$logErrors24h}</b>\n\n"
            ."📌 <b>Ko'rib chiqishni kutayotganlar:</b>\n"
            ."• 📬 O'qilmagan aloqa xabarlari: <b>{$unreadContacts}</b>\n"
            ."• 🎓 Kurs ochish so'rovlari: <b>{$pendingCourseOpens}</b>\n"
            ."• 📝 Kursga yozilish arizalari: <b>{$pendingEnrollments}</b>\n"
            ."• 💬 Moderatsiyadagi izohlar: <b>{$pendingComments}</b>\n\n"
            ."⭐ Faol donorlar: <b>{$activeDonors}</b> | 🚫 Bloklanganlar: <b>{$blockedUsers}</b>";

        $this->telegram->sendMessage($chatId, $text, $this->adminMenuMarkup());
    }

    public function handleStatsCommand(int $chatId): void
    {
        if (! $this->telegram->isAdminChat($chatId)) {
            $this->telegram->sendMessage($chatId, "⛔ Bu buyruq faqat super admin uchun.");

            return;
        }

        $today = now('Asia/Tashkent')->toDateString();
        $todayVisit = DailySiteVisit::query()->where('date', $today)->first();
        $pageViews = (int) ($todayVisit?->page_views ?? 0);
        $uniqueVisitors = (int) ($todayVisit?->unique_visitors ?? 0);

        $totalUsers = User::count();
        $newUsersToday = User::where('created_at', '>=', now('Asia/Tashkent')->startOfDay())->count();
        $newUsersWeek = User::where('created_at', '>=', now('Asia/Tashkent')->subDays(7))->count();
        $active24h = UserActivity::where('occurred_at', '>=', now()->subDay())->distinct('user_id')->count('user_id');

        $teachers = Teacher::count();
        $posts = Post::count();
        $courses = Course::count();
        $exams = Exam::count();
        $examResults = Result::where('status', 'submitted')->count();
        $activeDonors = User::query()->activeDonors()->count();

        $text = "📊 <b>81-IDUM — Jonli Statistika</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n"
            ."📅 Bugun (".now('Asia/Tashkent')->format('d.m.Y')."):\n"
            ."• 👁 Sahifa ko'rishlar: <b>".number_format($pageViews, 0, '.', ' ')."</b>\n"
            ."• 🧭 Noyob tashriflar: <b>".number_format($uniqueVisitors, 0, '.', ' ')."</b>\n"
            ."• 🆕 Yangi foydalanuvchilar: <b>{$newUsersToday}</b> (7 kunda: <b>{$newUsersWeek}</b>)\n"
            ."• ⚡ 24 soatda faol: <b>{$active24h}</b>\n\n"
            ."🏫 <b>Umumiy ma'lumotlar:</b>\n"
            ."• 👥 Jami foydalanuvchilar: <b>{$totalUsers}</b>\n"
            ."• ⭐ Faol donorlar: <b>{$activeDonors}</b>\n"
            ."• 👨‍🏫 Ustozlar: <b>{$teachers}</b>\n"
            ."• 📰 Yangiliklar: <b>{$posts}</b>\n"
            ."• 📚 Kurslar: <b>{$courses}</b>\n"
            ."• 📝 Imtihonlar: <b>{$exams}</b> (Topshirilgan: <b>{$examResults}</b>)";

        $this->telegram->sendMessage($chatId, $text, $this->adminMenuMarkup());
    }

    public function handleClearCacheCommand(int $chatId): void
    {
        if (! $this->telegram->isAdminChat($chatId)) {
            $this->telegram->sendMessage($chatId, "⛔ Bu buyruq faqat super admin uchun.");

            return;
        }

        try {
            Artisan::call('cache:clear');
            Artisan::call('view:clear');
            SiteSetting::clearRuntimeCache();

            $this->telegram->sendMessage(
                $chatId,
                "🧹 <b>Kesh muvaffaqiyatli tozalandi!</b>\n\n"
                ."✅ Application cache\n"
                ."✅ Blade view cache\n"
                ."✅ SiteSetting & AI indeks keshi",
                $this->adminMenuMarkup()
            );
        } catch (Throwable $e) {
            $this->telegram->sendMessage(
                $chatId,
                '❌ Keshni tozalashda xatolik: <code>'.htmlspecialchars(mb_substr($e->getMessage(), 0, 250)).'</code>'
            );
        }
    }

    public function handleExpireDonorsCommand(int $chatId): void
    {
        if (! $this->telegram->isAdminChat($chatId)) {
            $this->telegram->sendMessage($chatId, "⛔ Bu buyruq faqat super admin uchun.");

            return;
        }

        try {
            Artisan::call('donations:expire');
            $output = trim(Artisan::output()) ?: 'Tekshiruv bajarildi.';

            $this->telegram->sendMessage(
                $chatId,
                "⏳ <b>Donorlar muddati tekshirildi</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n"
                .'<pre>'.htmlspecialchars(mb_substr($output, 0, 1500)).'</pre>',
                $this->adminMenuMarkup()
            );
        } catch (Throwable $e) {
            $this->telegram->sendMessage(
                $chatId,
                '❌ Xatolik: <code>'.htmlspecialchars(mb_substr($e->getMessage(), 0, 250)).'</code>'
            );
        }
    }

    public function handleErrorsCommand(int $chatId): void
    {
        if (! $this->telegram->isAdminChat($chatId)) {
            $this->telegram->sendMessage($chatId, "⛔ Bu buyruq faqat super admin uchun.");

            return;
        }

        $errors = $this->readRecentErrors(5);
        if ($errors === []) {
            $this->telegram->sendMessage(
                $chatId,
                "✅ <b>Oxirgi server loglarida xatolik topilmadi!</b>",
                $this->adminMenuMarkup()
            );

            return;
        }

        $lines = ["📋 <b>Oxirgi ".count($errors)." ta server xatosi:</b>", "━━━━━━━━━━━━━━━━━━━━"];
        foreach ($errors as $idx => $entry) {
            $num = $idx + 1;
            $lines[] = "\n<b>{$num})</b> <code>".htmlspecialchars(mb_substr($entry, 0, 420)).'</code>';
        }

        $this->telegram->sendMessage($chatId, implode("\n", $lines), $this->adminMenuMarkup());
    }

    /**
     * Handle inline button callbacks (`admin_cmd:...`).
     */
    public function handleAdminCallback(string $action, int $chatId, string $callbackId): void
    {
        if (! $this->telegram->isAdminChat($chatId)) {
            $this->telegram->answerCallbackQuery($callbackId, "Ruxsat yo'q.");

            return;
        }

        $this->telegram->answerCallbackQuery($callbackId, 'Bajarilmoqda...');

        match ($action) {
            'backup' => $this->handleBackupCommand($chatId),
            'server' => $this->handleServerStatusCommand($chatId),
            'stats' => $this->handleStatsCommand($chatId),
            'clearcache' => $this->handleClearCacheCommand($chatId),
            'expiredonors' => $this->handleExpireDonorsCommand($chatId),
            'errors' => $this->handleErrorsCommand($chatId),
            default => $this->sendAdminMenu($chatId),
        };
    }

    /**
     * Send a throttled critical exception alert to the admin Telegram chat.
     */
    public function notifyCriticalException(Throwable $e): void
    {
        if (app()->runningUnitTests() || app()->environment('testing')) {
            return;
        }

        // Faqat production serverdagi xatolar yuboriladi (lokal/test muhit "shovqin" qilmasin)
        if (! $this->telegram->adminNotificationsEnabled()) {
            return;
        }

        $enabled = SiteSetting::get('telegram_error_alerts_enabled', null);
        $isEnabled = $enabled !== null
            ? $enabled === '1'
            : (bool) config('telegram.error_alerts_enabled', true);

        if (! $isEnabled) {
            return;
        }

        // Xatolik ogohlantirishi FAQAT super admin chatiga (TELEGRAM_ADMIN_CHAT_ID) yuboriladi
        $chatId = $this->telegram->resolveAdminChatId();
        if ($chatId === null) {
            return;
        }

        $fingerprint = 'tg_err_alert_'.md5($e::class.'|'.$e->getFile().'|'.$e->getLine());
        if (! Cache::add($fingerprint, 1, 900)) {
            return;
        }

        $req = app()->runningInConsole() ? null : request();
        $url = $req ? mb_substr($req->fullUrl(), 0, 220) : 'CLI';
        $method = $req ? $req->method() : 'CLI';
        $userLabel = $req && $req->user()
            ? $req->user()->name.' (#'.$req->user()->id.')'
            : 'Mehmon / CLI';

        $shortFile = str_replace(base_path().DIRECTORY_SEPARATOR, '', $e->getFile());

        $text = "🚨 <b>Saytda kritik xatolik (500)</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n"
            .'🕒 Vaqt: <b>'.now('Asia/Tashkent')->format('d.m.Y H:i:s')."</b>\n"
            .'🌐 So\'rov: <code>'.htmlspecialchars($method.' '.$url)."</code>\n"
            .'👤 Foydalanuvchi: <b>'.htmlspecialchars($userLabel)."</b>\n"
            .'🧩 Xato: <code>'.htmlspecialchars(class_basename($e))."</code>\n"
            .'📍 Fayl: <code>'.htmlspecialchars($shortFile.':'.$e->getLine())."</code>\n\n"
            .'💬 <code>'.htmlspecialchars(mb_substr($e->getMessage(), 0, 500)).'</code>';

        try {
            $this->telegram->sendMessage($chatId, $text);
        } catch (Throwable) {
            // Never cascade exceptions from error reporting
        }
    }

    /**
     * @return list<string>
     */
    private function readRecentErrors(int $limit = 5): array
    {
        $logPath = storage_path('logs/laravel.log');
        if (! is_file($logPath) || ! is_readable($logPath)) {
            return [];
        }

        $size = (int) (@filesize($logPath) ?: 0);
        if ($size <= 0) {
            return [];
        }

        $readBytes = min($size, 131072); // last 128 KB
        $fh = @fopen($logPath, 'rb');
        if ($fh === false) {
            return [];
        }

        try {
            if ($size > $readBytes) {
                fseek($fh, -$readBytes, SEEK_END);
            }
            $content = (string) fread($fh, $readBytes);
        } finally {
            fclose($fh);
        }

        $matches = [];
        preg_match_all('/^\[(\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2})\] [a-zA-Z0-9_-]+\.(?:ERROR|CRITICAL|EMERGENCY|ALERT): .+/m', $content, $matches);
        $entries = $matches[0] ?? [];

        return array_slice(array_reverse($entries), 0, $limit);
    }

    private function countRecentErrors(): int
    {
        return count($this->readRecentErrors(50));
    }
}

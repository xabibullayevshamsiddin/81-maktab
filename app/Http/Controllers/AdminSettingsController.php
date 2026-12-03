<?php

namespace App\Http\Controllers;

use App\Jobs\SendTelegramBroadcast;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\DatabaseBackupService;
use App\Services\TelegramAdminToolkit;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminSettingsController extends Controller
{
    private const KEYS = [
        'school_name',
        'school_phone',
        'school_email',
        'school_address',
        'social_telegram',
        'social_instagram',
        'social_facebook',
        'social_youtube',
        'global_chat_enabled',
        'global_chat_disabled_message',
        'ai_chat_enabled',
        'ai_chat_disabled_message',
        'groq_api_key',
        'groq_model',
        'gemini_api_key',
        'telegram_admin_chat_id',
        'telegram_backup_enabled',
        'telegram_backup_time',
        'telegram_error_alerts_enabled',
    ];

    private const LOCKABLE_PAGES = [
        'post'             => 'Yangiliklar',
        'teacher'          => 'O\'qituvchilar',
        'courses'          => 'Kurslar',
        'calendar'         => 'Taqvim',
        'guides'           => "Qo'llanmalar",
        'contact'          => 'Aloqa',
        'about'            => 'Biz haqimizda',
        'search'           => 'Qidiruv',
        'feature-requests' => 'Takliflar',
        'profile'          => 'Profil',
        'exam'             => 'Imtihonlar',
    ];

    public function index()
    {
        $defaults = [
            'global_chat_enabled' => '1',
            'ai_chat_enabled' => '1',
            'telegram_admin_chat_id' => (string) config('telegram.admin_chat_id', ''),
            'telegram_backup_enabled' => config('telegram.backup_enabled', true) ? '1' : '0',
            'telegram_backup_time' => DatabaseBackupService::BACKUP_TIME,
            'telegram_error_alerts_enabled' => config('telegram.error_alerts_enabled', true) ? '1' : '0',
        ];
        $settings = [];
        foreach (self::KEYS as $key) {
            $value = SiteSetting::get($key, null);
            $settings[$key] = ($value !== null && $value !== '') ? $value : ($defaults[$key] ?? '');
        }
        $settings['telegram_backup_time'] = DatabaseBackupService::BACKUP_TIME;

        $backupStatus = [
            'last_at' => SiteSetting::get('last_telegram_backup_at'),
            'last_status' => SiteSetting::get('last_telegram_backup_status'),
            'last_file' => SiteSetting::get('last_telegram_backup_file'),
            'last_size' => SiteSetting::get('last_telegram_backup_size'),
            'last_error' => SiteSetting::get('last_telegram_backup_error'),
            'resolved_chat_id' => app(TelegramService::class)->resolveAdminChatId(),
        ];

        $pendingMigrations = app(\App\Services\DatabaseMigrationService::class)->pending();

        return view('admin.settings.index', compact('settings', 'backupStatus', 'pendingMigrations'));
    }

    public function pageLocks()
    {
        $raw = SiteSetting::get('page_locks');
        $locks = $raw ? json_decode($raw, true) : [];

        return view('admin.settings.page-locks', [
            'pages' => self::LOCKABLE_PAGES,
            'locks' => $locks,
        ]);
    }

    public function lockPage(Request $request)
    {
        $validated = $request->validate([
            'page'     => ['required', 'string', 'in:' . implode(',', array_keys(self::LOCKABLE_PAGES))],
            'duration' => ['required', 'integer', 'min:1', 'max:10080'],
            'reason'   => ['nullable', 'string', 'max:300'],
        ]);

        $raw = SiteSetting::get('page_locks');
        $locks = $raw ? json_decode($raw, true) : [];

        $locks[$validated['page']] = [
            'locked_until' => now()->addMinutes((int) $validated['duration'])->toIso8601String(),
            'reason'       => $validated['reason'] ?? null,
            'page_name'    => self::LOCKABLE_PAGES[$validated['page']],
            'locked_by_name' => auth()->user()->name,
        ];

        SiteSetting::set('page_locks', json_encode($locks));

        return redirect()
            ->route('admin.settings.page-locks')
            ->with('success', self::LOCKABLE_PAGES[$validated['page']] . ' sahifasi ' . $validated['duration'] . ' daqiqaga bloklandi.');
    }

    public function unlockPage(Request $request)
    {
        $validated = $request->validate([
            'page' => ['required', 'string', 'in:' . implode(',', array_keys(self::LOCKABLE_PAGES))],
        ]);

        $raw = SiteSetting::get('page_locks');
        $locks = $raw ? json_decode($raw, true) : [];
        unset($locks[$validated['page']]);
        SiteSetting::set('page_locks', $locks ? json_encode($locks) : null);

        return redirect()
            ->route('admin.settings.page-locks')
            ->with('success', self::LOCKABLE_PAGES[$validated['page']] . ' sahifasi blokdan chiqarildi.');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'school_name' => ['nullable', 'string', 'max:255'],
            'school_phone' => ['nullable', 'string', 'max:60'],
            'school_email' => ['nullable', 'email', 'max:255'],
            'school_address' => ['nullable', 'string', 'max:500'],
            'social_telegram' => ['nullable', 'url', 'max:500'],
            'social_instagram' => ['nullable', 'url', 'max:500'],
            'social_facebook' => ['nullable', 'url', 'max:500'],
            'social_youtube' => ['nullable', 'url', 'max:500'],
            'global_chat_enabled' => ['nullable', 'string', 'in:1,0'],
            'global_chat_disabled_message' => ['nullable', 'string', 'max:1000'],
            'ai_chat_enabled' => ['nullable', 'string', 'in:1,0'],
            'ai_chat_disabled_message' => ['nullable', 'string', 'max:1000'],
            'groq_api_key' => ['nullable', 'string', 'max:255'],
            'groq_model' => ['nullable', 'string', 'max:120'],
            'gemini_api_key' => ['nullable', 'string', 'max:255'],
            'telegram_admin_chat_id' => ['nullable', 'regex:/^-?\d{5,20}$/'],
            'telegram_backup_enabled' => ['nullable', 'string', 'in:1,0'],
            'telegram_backup_time' => ['nullable', 'regex:/^([01]\d|2[0-3]):[0-5]\d$/'],
            'telegram_error_alerts_enabled' => ['nullable', 'string', 'in:1,0'],
        ]);

        $toggleKeys = [
            'global_chat_enabled',
            'ai_chat_enabled',
            'telegram_backup_enabled',
            'telegram_error_alerts_enabled',
        ];

        foreach (self::KEYS as $key) {
            if ($key === 'telegram_backup_time') {
                SiteSetting::set($key, DatabaseBackupService::BACKUP_TIME);

                continue;
            }

            if (in_array($key, $toggleKeys, true)) {
                $v = $request->input($key);
                SiteSetting::set($key, ((string) $v) === '1' ? '1' : '0');

                continue;
            }

            SiteSetting::set($key, $validated[$key] ?? null);
        }

        return redirect()
            ->route('admin.settings.index')
            ->with('success', 'Sozlamalar saqlandi.');
    }

    /**
     * Telegram orqali auditoriyaga e'lon yuborish.
     */
    public function broadcastTelegram(Request $request)
    {
        $sendTelegram = $request->boolean('send_telegram');
        $alsoSite     = $request->boolean('also_site');

        // Kamida bittasi tanlangan bo'lishi kerak
        if (! $sendTelegram && ! $alsoSite) {
            return back()->with('error', 'Kamida bitta kanal tanlang: Telegram yoki Sayt.');
        }

        $validated = $request->validate([
            'message'    => ['required', 'string', 'min:1', 'max:4000'],
            'audience'   => [$sendTelegram ? 'required' : 'nullable', 'string', 'in:all,teachers,donors,students'],
            'site_style' => ['nullable', 'string', 'in:info,warning,urgent'],
            'link_url'   => ['nullable', 'url', 'max:500'],
            'link_label' => ['nullable', 'string', 'max:100'],
        ], [
            'message.required'  => 'Xabar matni kiritilishi shart.',
            'message.min'       => 'Xabar matni kamida 1 ta belgi bo\'lishi kerak.',
            'message.max'       => 'Xabar matni 4000 ta belgidan oshmasligi kerak.',
            'audience.required' => 'Telegram uchun auditoriyani tanlash shart.',
            'audience.in'       => 'Noto\'g\'ri auditoriya tanlandi.',
        ]);

        $message = $validated['message'];
        $messages = [];

        // === TELEGRAM YUBORISH ===
        if ($sendTelegram) {
            $audience = $validated['audience'];

            $query = User::whereNotNull('telegram_chat_id')
                ->where('telegram_chat_id', '>', 0);

            $query = match ($audience) {
                'teachers' => $query->whereHas('roleRelation', fn($q) => $q->where('name', 'teacher')),
                'donors'   => $query->activeDonors(),
                'students' => $query->whereHas('roleRelation', fn($q) => $q->where('name', 'student')),
                default    => $query,
            };

            $userCount = $query->count();

            if ($userCount > 0) {
                $broadcastId = DB::table('telegram_broadcasts')->insertGetId([
                    'admin_id'         => auth()->id(),
                    'message'          => $message,
                    'audience'         => $audience,
                    'total_recipients' => $userCount,
                    'status'           => 'pending',
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);

                SendTelegramBroadcast::dispatch($message, $audience, $broadcastId);

                $audienceLabel = match ($audience) {
                    'teachers' => 'o\'qituvchilar',
                    'donors'   => 'donorlar',
                    'students' => 'o\'quvchilar',
                    default    => 'hamma',
                };
                $messages[] = "Telegram: {$audienceLabel} ({$userCount} ta)";
            } else {
                $messages[] = 'Telegram: ulangan foydalanuvchilar topilmadi.';
            }
        }

        // === SAYT BANNER ===
        if ($alsoSite) {
            \App\Models\SiteAnnouncement::deactivateAll();
            \App\Models\SiteAnnouncement::create([
                'admin_id'   => auth()->id(),
                'message'    => $message,
                'style'      => $validated['site_style'] ?? 'info',
                'link_url'   => $validated['link_url'] ?? null,
                'link_label' => $validated['link_label'] ?? null,
                'is_active'  => true,
            ]);
            $messages[] = 'Sayt banneri faollashtirildi.';
        }

        return back()->with('success', 'Elon: ' . implode(' | ', $messages));
    }

    /**
     * Telegram e'lonlar tarixini ko'rish.
     */
    public function broadcastHistory()
    {
        $broadcasts = DB::table('telegram_broadcasts')
            ->join('users', 'users.id', '=', 'telegram_broadcasts.admin_id')
            ->select('telegram_broadcasts.*', 'users.name as admin_name')
            ->orderByDesc('telegram_broadcasts.created_at')
            ->limit(50)
            ->get();

        $activeAnnouncement = \App\Models\SiteAnnouncement::getActive();

        return view('admin.settings.broadcast-history', compact('broadcasts', 'activeAnnouncement'));
    }

    /**
     * Sayt e'lonini o'chirish (deactivate).
     */
    public function deactivateAnnouncement()
    {
        \App\Models\SiteAnnouncement::deactivateAll();
        return back()->with('success', 'Sayt e\'loni o\'chirildi.');
    }

    /**
     * Hozirning o'zida ma'lumotlar bazasi zaxirasini Telegram admin chatiga yuborish.
     */
    public function telegramBackupNow(DatabaseBackupService $backupService)
    {
        $result = $backupService->sendBackupToTelegram(null, 'admin_panel');

        return redirect()
            ->route('admin.settings.index')
            ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    /**
     * Admin Telegram chatiga boshqaruv menyusi bilan test xabar yuborish.
     */
    public function telegramTestAdmin(TelegramService $telegram, TelegramAdminToolkit $toolkit)
    {
        $chatId = $telegram->resolveAdminChatId();
        if ($chatId === null) {
            return redirect()
                ->route('admin.settings.index')
                ->with('error', 'TELEGRAM_ADMIN_CHAT_ID kiritilmagan.');
        }

        $sent = $telegram->sendMessage(
            $chatId,
            "✅ <b>Super Admin Telegram ulanishi muvaffaqiyatli!</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n"
            .'🕒 Vaqt: <b>'.now('Asia/Tashkent')->format('d.m.Y H:i:s')."</b> (Toshkent)\n"
            ."🆔 Chat ID: <code>{$chatId}</code>\n\n"
            .'Har kuni soat <b>'.DatabaseBackupService::BACKUP_TIME."</b> da baza zaxirasi faqat shu super admin chatiga avtomatik yuboriladi.\n"
            ."Boshqaruv uchun /admin buyrug'ini bosing.",
            $toolkit->adminMenuMarkup()
        );

        return redirect()
            ->route('admin.settings.index')
            ->with($sent !== null ? 'success' : 'error', $sent !== null
                ? "Test xabar super admin Telegramiga ({$chatId}) yuborildi."
                : 'Telegramga yuborib bo\'lmadi. Botga avval /start bosilganini tekshiring.');
    }
}

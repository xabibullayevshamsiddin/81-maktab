<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\DatabaseBackupService;
use App\Services\TelegramAdminToolkit;
use App\Services\TelegramService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Tests\TestCase;

class TelegramAdminBackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::create(2026, 12, 2, 4, 5, 0, 'Asia/Tashkent'));

        Role::query()->firstOrCreate(
            ['name' => Role::NAME_SUPER_ADMIN],
            ['label' => 'Super Admin', 'level' => User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN], 'is_system' => true]
        );
        Role::query()->firstOrCreate(
            ['name' => Role::NAME_ADMIN],
            ['label' => 'Admin', 'level' => User::ROLE_HIERARCHY[User::ROLE_ADMIN], 'is_system' => true]
        );
        Role::query()->firstOrCreate(
            ['name' => Role::NAME_USER],
            ['label' => 'Foydalanuvchi', 'level' => User::ROLE_HIERARCHY[User::ROLE_USER], 'is_system' => true]
        );

        config([
            'telegram.bot_token' => 'test-bot-token-123',
            'telegram.webhook_secret' => 'test-secret-xyz',
            'telegram.cron_secret' => 'test-secret-xyz',
            'telegram.admin_chat_id' => '8374049357',
            'telegram.admin_notifications_enabled' => true,
            'telegram.backup_enabled' => true,
            'telegram.backup_time' => '04:00',
            'telegram.error_alerts_enabled' => true,
        ]);

        SiteSetting::clearRuntimeCache();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_database_backup_creates_valid_gzipped_sql_and_sends_only_to_super_admin_at_04_00(): void
    {
        User::factory()->create(['name' => 'Backup Test User']);

        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendDocument' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 999],
            ], 200),
        ]);

        $service = app(DatabaseBackupService::class);
        // Even if another chatId is passed, backup MUST ignore it and send strictly to TELEGRAM_ADMIN_CHAT_ID
        $result = $service->sendBackupToTelegram(555555555, 'scheduled');

        $this->assertTrue($result['ok']);
        $this->assertFileExists($result['meta']['path']);
        $this->assertGreaterThan(0, $result['meta']['tables']);
        $this->assertGreaterThan(0, $result['meta']['rows']);

        $decompressed = gzdecode((string) file_get_contents($result['meta']['path']));
        $this->assertIsString($decompressed);
        $this->assertStringContainsString('81-IDUM Database Backup', $decompressed);
        $this->assertStringContainsString('Backup Test User', $decompressed);

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendDocument')
                && str_contains($request->body(), '8374049357')
                && ! str_contains($request->body(), '555555555');
        });

        $this->assertSame('ok', SiteSetting::get('last_telegram_backup_status'));
        $this->assertSame('2026-12-02', SiteSetting::get('last_telegram_backup_date'));

        @unlink($result['meta']['path']);
    }

    public function test_database_backup_is_blocked_outside_04_00_window_on_manual_triggers_and_in_local_env(): void
    {
        Http::fake();
        $service = app(DatabaseBackupService::class);

        // 03:59 — too early
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 3, 59, 0, 'Asia/Tashkent'));
        $early = $service->sendBackupToTelegram(null, 'scheduled');
        $this->assertFalse($early['ok']);

        // 05:00 — past 04:00 window
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 5, 0, 0, 'Asia/Tashkent'));
        $late = $service->sendBackupToTelegram(null, 'cron');
        $this->assertFalse($late['ok']);

        // 20:38 — evening (previously leaked local SQLite backups!)
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 20, 38, 50, 'Asia/Tashkent'));
        $evening = $service->sendBackupToTelegram(null, 'scheduled');
        $this->assertFalse($evening['ok']);

        // Back inside 04:00 window, manual triggers MUST be rejected
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 4, 5, 0, 'Asia/Tashkent'));
        foreach (['manual', 'telegram', 'admin_panel', 'before_migrate'] as $disallowedTrigger) {
            $res = $service->sendBackupToTelegram(null, $disallowedTrigger);
            $this->assertFalse($res['ok'], "Trigger {$disallowedTrigger} should be rejected");
        }

        // Local/dev env (admin_notifications_enabled = false) MUST be blocked even at 04:05
        config(['telegram.admin_notifications_enabled' => false]);
        $local = $service->sendBackupToTelegram(null, 'scheduled');
        $this->assertFalse($local['ok']);

        Http::assertNothingSent();
    }

    public function test_artisan_db_backup_telegram_command_succeeds_at_04_00(): void
    {
        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendDocument' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1001],
            ], 200),
        ]);

        $this->artisan('db:backup-telegram --trigger=scheduled')
            ->assertExitCode(0);

        Http::assertSentCount(1);
        Http::assertSent(fn ($req) => str_contains($req->url(), '/sendDocument') && str_contains($req->body(), '8374049357'));
    }

    public function test_cron_backup_endpoint_enforces_secret_time_window_and_single_daily_run(): void
    {
        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendDocument' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1002],
            ], 200),
        ]);

        $this->getJson(route('cron.backup', ['secret' => 'wrong-secret']))
            ->assertForbidden();

        // Outside 04:00 window -> 422, nothing sent
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 14, 0, 0, 'Asia/Tashkent'));
        $this->getJson(route('cron.backup', ['secret' => 'test-secret-xyz']))
            ->assertStatus(422)
            ->assertJson(['ok' => false]);
        Http::assertNothingSent();

        // Inside 04:00 window -> runs once
        Carbon::setTestNow(Carbon::create(2026, 12, 2, 4, 2, 0, 'Asia/Tashkent'));
        $this->getJson(route('cron.backup', ['secret' => 'test-secret-xyz']))
            ->assertOk()
            ->assertJson(['ok' => true]);

        // Second call same day — even with ?force=1 — skips duplicate upload
        $this->getJson(route('cron.backup', ['secret' => 'test-secret-xyz']).'?force=1')
            ->assertOk()
            ->assertJson(['ok' => true, 'skipped' => true]);

        Http::assertSentCount(1);
    }

    public function test_telegram_admin_commands_allow_super_admin_and_block_ordinary_admins_and_strangers(): void
    {
        $adminRole = Role::where('name', Role::NAME_ADMIN)->firstOrFail();
        $superAdminRole = Role::where('name', Role::NAME_SUPER_ADMIN)->firstOrFail();

        User::factory()->create([
            'role_id' => $adminRole->id,
            'telegram_chat_id' => 555555555,
            'is_active' => true,
        ]);
        User::factory()->create([
            'role_id' => $superAdminRole->id,
            'telegram_chat_id' => 777777777,
            'is_active' => true,
        ]);

        $telegram = app(TelegramService::class);
        $this->assertTrue($telegram->isAdminChat(8374049357));
        $this->assertTrue($telegram->isAdminChat(777777777));
        $this->assertFalse($telegram->isAdminChat(555555555));
        $this->assertFalse($telegram->isAdminChat(111111111));

        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1003],
            ], 200),
        ]);

        // Authorized super admin chat -> /admin
        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 1,
            'message' => [
                'chat' => ['id' => 8374049357],
                'text' => '/admin',
            ],
        ])->assertOk();

        // Authorized super admin chat -> /backup (manual backup disabled)
        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 2,
            'message' => [
                'chat' => ['id' => 8374049357],
                'text' => '/backup',
            ],
        ])->assertOk();

        // Ordinary admin chat -> /admin MUST be blocked
        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 3,
            'message' => [
                'chat' => ['id' => 555555555],
                'text' => '/admin',
            ],
        ])->assertOk();

        // Stranger chat -> /server MUST be blocked
        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 4,
            'message' => [
                'chat' => ['id' => 111111111],
                'text' => '/server',
            ],
        ])->assertOk();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 8374049357
                && str_contains((string) ($request['text'] ?? ''), 'Super Admin Boshqaruv Paneli')
                && ! str_contains(json_encode($request['reply_markup'] ?? []), 'admin_cmd:backup');
        });

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 8374049357
                && str_contains((string) ($request['text'] ?? ''), '04:00');
        });

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 555555555
                && str_contains((string) ($request['text'] ?? ''), 'faqat super admin uchun');
        });

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 111111111
                && str_contains((string) ($request['text'] ?? ''), 'faqat super admin uchun');
        });

        Http::assertNotSent(fn ($req) => str_contains($req->url(), '/sendDocument'));
    }

    public function test_telegram_admin_inline_callback_executes_for_super_admin_and_blocks_ordinary_admin(): void
    {
        $adminRole = Role::where('name', Role::NAME_ADMIN)->firstOrFail();
        User::factory()->create([
            'role_id' => $adminRole->id,
            'telegram_chat_id' => 555555555,
            'is_active' => true,
        ]);

        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/*' => Http::response([
                'ok' => true,
                'result' => true,
            ], 200),
        ]);

        // Super admin callback -> allowed
        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 5,
            'callback_query' => [
                'id' => 'cb-123',
                'data' => 'admin_cmd:stats',
                'message' => [
                    'chat' => ['id' => 8374049357],
                    'message_id' => 55,
                ],
            ],
        ])->assertOk();

        // Ordinary admin callback -> denied
        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 6,
            'callback_query' => [
                'id' => 'cb-456',
                'data' => 'admin_cmd:stats',
                'message' => [
                    'chat' => ['id' => 555555555],
                    'message_id' => 56,
                ],
            ],
        ])->assertOk();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 8374049357
                && str_contains((string) ($request['text'] ?? ''), 'Jonli Statistika');
        });

        Http::assertNotSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 555555555;
        });
    }

    public function test_critical_exception_alert_goes_only_to_super_admin_and_never_in_local_env(): void
    {
        $adminRole = Role::where('name', Role::NAME_ADMIN)->firstOrFail();
        User::factory()->create([
            'role_id' => $adminRole->id,
            'telegram_chat_id' => 555555555,
            'is_active' => true,
        ]);

        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendMessage' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1006],
            ], 200),
        ]);

        $toolkit = app(TelegramAdminToolkit::class);

        // Local/dev env -> must NOT send anything
        config(['telegram.admin_notifications_enabled' => false]);
        $toolkit->notifyCriticalException(new RuntimeException('Local dev error should be silent'));
        Http::assertNothingSent();

        // Production env -> sends ONLY to TELEGRAM_ADMIN_CHAT_ID (8374049357), never ordinary admin (555555555)
        config(['telegram.admin_notifications_enabled' => true]);
        $toolkit->notifyCriticalException(new RuntimeException('Production 500 error'));

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 8374049357
                && str_contains((string) ($request['text'] ?? ''), 'Saytda kritik xatolik (500)');
        });
        Http::assertNotSent(fn ($req) => (int) ($req['chat_id'] ?? 0) === 555555555);
    }

    public function test_super_admin_panel_settings_pins_04_00_and_blocks_manual_backup(): void
    {
        $superAdminRole = Role::where('name', Role::NAME_SUPER_ADMIN)->firstOrFail();
        $superAdmin = User::factory()->create([
            'role_id' => $superAdminRole->id,
            'is_active' => true,
        ]);

        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1004],
            ], 200),
        ]);

        $this->actingAs($superAdmin)
            ->put(route('admin.settings.update'), [
                'global_chat_enabled' => '1',
                'ai_chat_enabled' => '1',
                'telegram_admin_chat_id' => '8374049357',
                'telegram_backup_enabled' => '1',
                'telegram_backup_time' => '15:30',
                'telegram_error_alerts_enabled' => '1',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertSame('8374049357', SiteSetting::get('telegram_admin_chat_id'));
        // Always pinned to 04:00 regardless of form value
        $this->assertSame('04:00', SiteSetting::get('telegram_backup_time'));

        // Manual backup endpoint MUST refuse and send NO document
        $this->actingAs($superAdmin)
            ->post(route('admin.settings.telegram-backup-now'))
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('error');

        $this->actingAs($superAdmin)
            ->post(route('admin.settings.telegram-test-admin'))
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('success');

        Http::assertNotSent(fn ($req) => str_contains($req->url(), '/sendDocument'));
    }

    public function test_stats_report_command_delivers_only_to_super_admin_not_ordinary_admins(): void
    {
        $adminRole = Role::where('name', Role::NAME_ADMIN)->firstOrFail();
        User::factory()->create([
            'role_id' => $adminRole->id,
            'telegram_chat_id' => 555555555,
            'is_active' => true,
        ]);

        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendMessage' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1005],
            ], 200),
        ]);

        $this->artisan('stats:send-report --period=daily')
            ->assertExitCode(0);

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 8374049357
                && str_contains((string) ($request['text'] ?? ''), 'Kunlik hisobot');
        });
        Http::assertNotSent(fn ($req) => (int) ($req['chat_id'] ?? 0) === 555555555);
    }
}

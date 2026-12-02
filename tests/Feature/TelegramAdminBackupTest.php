<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\DatabaseBackupService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramAdminBackupTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate(
            ['name' => Role::NAME_SUPER_ADMIN],
            ['label' => 'Super Admin', 'level' => User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN], 'is_system' => true]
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
            'telegram.backup_enabled' => true,
            'telegram.backup_time' => '04:00',
        ]);

        SiteSetting::clearRuntimeCache();
    }

    public function test_database_backup_creates_valid_gzipped_sql_and_sends_to_telegram(): void
    {
        User::factory()->create(['name' => 'Backup Test User']);

        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendDocument' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 999],
            ], 200),
        ]);

        $service = app(DatabaseBackupService::class);
        $result = $service->sendBackupToTelegram(null, 'scheduled');

        $this->assertTrue($result['ok']);
        $this->assertFileExists($result['meta']['path']);
        $this->assertGreaterThan(0, $result['meta']['tables']);
        $this->assertGreaterThan(0, $result['meta']['rows']);

        $decompressed = gzdecode((string) file_get_contents($result['meta']['path']));
        $this->assertIsString($decompressed);
        $this->assertStringContainsString('81-IDUM Database Backup', $decompressed);
        $this->assertStringContainsString('Backup Test User', $decompressed);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendDocument')
                && str_contains($request->body(), '8374049357');
        });

        $this->assertSame('ok', SiteSetting::get('last_telegram_backup_status'));
        $this->assertSame(now('Asia/Tashkent')->toDateString(), SiteSetting::get('last_telegram_backup_date'));

        @unlink($result['meta']['path']);
    }

    public function test_artisan_db_backup_telegram_command_succeeds(): void
    {
        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendDocument' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1001],
            ], 200),
        ]);

        $this->artisan('db:backup-telegram --trigger=scheduled')
            ->assertExitCode(0);

        Http::assertSent(fn ($req) => str_contains($req->url(), '/sendDocument'));
    }

    public function test_cron_backup_endpoint_enforces_secret_and_avoids_duplicate_same_day_runs(): void
    {
        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendDocument' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1002],
            ], 200),
        ]);

        $this->getJson(route('cron.backup', ['secret' => 'wrong-secret']))
            ->assertForbidden();

        $first = $this->getJson(route('cron.backup', ['secret' => 'test-secret-xyz']));
        $first->assertOk()->assertJson(['ok' => true]);

        // Second call same day without force skips duplicate upload
        $second = $this->getJson(route('cron.backup', ['secret' => 'test-secret-xyz']));
        $second->assertOk()->assertJson(['ok' => true, 'skipped' => true]);

        Http::assertSentCount(1);
    }

    public function test_telegram_admin_commands_allow_configured_admin_and_block_others(): void
    {
        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/*' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1003],
            ], 200),
        ]);

        // Authorized admin chat
        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 1,
            'message' => [
                'chat' => ['id' => 8374049357],
                'text' => '/admin',
            ],
        ])->assertOk();

        // Unauthorized stranger chat
        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 2,
            'message' => [
                'chat' => ['id' => 111111111],
                'text' => '/backup',
            ],
        ])->assertOk();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 8374049357
                && str_contains((string) ($request['text'] ?? ''), 'Admin Boshqaruv Paneli');
        });

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 111111111
                && str_contains((string) ($request['text'] ?? ''), 'faqat sayt administratori');
        });

        Http::assertNotSent(fn ($req) => str_contains($req->url(), '/sendDocument'));
    }

    public function test_telegram_admin_inline_callback_executes_stats_command(): void
    {
        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/*' => Http::response([
                'ok' => true,
                'result' => true,
            ], 200),
        ]);

        $this->postJson(route('telegram.webhook', ['secret' => 'test-secret-xyz']), [
            'update_id' => 3,
            'callback_query' => [
                'id' => 'cb-123',
                'data' => 'admin_cmd:stats',
                'message' => [
                    'chat' => ['id' => 8374049357],
                    'message_id' => 55,
                ],
            ],
        ])->assertOk();

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 8374049357
                && str_contains((string) ($request['text'] ?? ''), 'Jonli Statistika');
        });
    }

    public function test_super_admin_panel_settings_and_manual_backup_work(): void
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
                'telegram_backup_time' => '04:00',
                'telegram_error_alerts_enabled' => '1',
            ])
            ->assertRedirect(route('admin.settings.index'));

        $this->assertSame('8374049357', SiteSetting::get('telegram_admin_chat_id'));
        $this->assertSame('04:00', SiteSetting::get('telegram_backup_time'));

        $this->actingAs($superAdmin)
            ->post(route('admin.settings.telegram-backup-now'))
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('success');

        $this->actingAs($superAdmin)
            ->post(route('admin.settings.telegram-test-admin'))
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('success');

        Http::assertSent(fn ($req) => str_contains($req->url(), '/sendDocument'));
    }

    public function test_stats_report_command_delivers_to_configured_admin_chat_id(): void
    {
        Http::fake([
            'https://api.telegram.org/bottest-bot-token-123/sendMessage' => Http::response([
                'ok' => true,
                'result' => ['message_id' => 1005],
            ], 200),
        ]);

        $this->artisan('stats:send-report --period=daily')
            ->assertExitCode(0);

        Http::assertSent(function ($request) {
            return str_contains($request->url(), '/sendMessage')
                && (int) ($request['chat_id'] ?? 0) === 8374049357
                && str_contains((string) ($request['text'] ?? ''), 'Kunlik hisobot');
        });
    }
}

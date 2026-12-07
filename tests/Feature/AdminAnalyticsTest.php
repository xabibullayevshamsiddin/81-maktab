<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SystemErrorLog;
use App\Models\User;
use App\Services\SystemErrorTracker;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use RuntimeException;
use Tests\TestCase;

class AdminAnalyticsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        SystemErrorLog::flushSchemaCache();

        foreach ([
            Role::NAME_SUPER_ADMIN => ['Super Admin', User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN]],
            Role::NAME_ADMIN => ['Admin', User::ROLE_HIERARCHY[User::ROLE_ADMIN]],
            Role::NAME_EDITOR => ['Muharrir', User::ROLE_HIERARCHY[User::ROLE_EDITOR]],
            Role::NAME_MODERATOR => ['Moderator', User::ROLE_HIERARCHY[User::ROLE_MODERATOR]],
            Role::NAME_USER => ['Foydalanuvchi', User::ROLE_HIERARCHY[User::ROLE_USER]],
        ] as $name => [$label, $level]) {
            Role::query()->firstOrCreate(
                ['name' => $name],
                ['label' => $label, 'level' => $level, 'is_system' => true]
            );
        }

        cache()->flush();
    }

    private function makeUser(string $role, array $attrs = []): User
    {
        $roleModel = Role::query()->where('name', $role)->firstOrFail();

        return User::factory()->create(array_merge([
            'role_id' => $roleModel->id,
            'is_active' => true,
            'is_blocked' => false,
        ], $attrs));
    }

    public function test_unhandled_500_error_for_user_is_recorded_and_deduplicated_in_analytics(): void
    {
        Route::middleware('web')->get('/__test-boom-analytics', function () {
            throw new RuntimeException('Baza bilan kutilmagan xato');
        });

        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Azizbek Talaba']);

        // 1-marta xato chiqadi
        $this->actingAs($student)->get('/__test-boom-analytics')->assertStatus(500);

        $this->assertDatabaseCount('system_error_logs', 1);
        $log = SystemErrorLog::query()->firstOrFail();
        $this->assertSame(500, $log->status_code);
        $this->assertSame(SystemErrorLog::LEVEL_CRITICAL, $log->level);
        $this->assertSame(RuntimeException::class, $log->exception_class);
        $this->assertSame('Baza bilan kutilmagan xato', $log->message);
        $this->assertSame($student->id, $log->user_id);
        $this->assertSame(1, $log->occurrences_count);
        $this->assertFalse($log->is_resolved);
        $this->assertNotEmpty($log->trace_excerpt);

        // Xato hal qilingan deb belgilansa ham, yana takrorlansa qayta ochiladi va soni oshadi
        $log->update(['is_resolved' => true, 'resolved_at' => now()]);
        $this->actingAs($student)->get('/__test-boom-analytics')->assertStatus(500);

        $this->assertDatabaseCount('system_error_logs', 1);
        $log->refresh();
        $this->assertSame(2, $log->occurrences_count);
        $this->assertFalse($log->is_resolved);
    }

    public function test_real_404_is_logged_as_warning_while_bot_probes_are_ignored(): void
    {
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Madina']);

        // Bot skanerlari -> yozilmaydi
        $this->get('/wp-login.php')->assertStatus(404);
        $this->get('/package.json')->assertStatus(404);
        $this->get('/config.json')->assertStatus(404);
        $this->get('/administrator')->assertStatus(404);
        $this->get('/eskirgan-crawler-sahifa', [
            'User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
        ])->assertStatus(404);
        $this->get('/post/demo-yangilik/like')->assertRedirect(route('post.show', 'demo-yangilik'));
        $this->assertDatabaseCount('system_error_logs', 0);

        // Haqiqiy sahifa 404 -> warning sifatida yoziladi
        $this->actingAs($student)
            ->withHeaders(['User-Agent' => 'Mozilla/5.0'])
            ->get('/mavjud-bolmagan-sahifa-123')
            ->assertStatus(404);
        $this->assertDatabaseCount('system_error_logs', 1);

        $log = SystemErrorLog::query()->firstOrFail();
        $this->assertSame(404, $log->status_code);
        $this->assertSame(SystemErrorLog::LEVEL_WARNING, $log->level);
        $this->assertSame($student->id, $log->user_id);
    }

    public function test_admin_and_super_admin_can_view_and_manage_analytics_while_editor_and_moderator_cannot(): void
    {
        $superAdmin = $this->makeUser(Role::NAME_SUPER_ADMIN, ['name' => 'Super Admin']);
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Admin']);
        $editor = $this->makeUser(Role::NAME_EDITOR, ['name' => 'Editor']);
        $moderator = $this->makeUser(Role::NAME_MODERATOR, ['name' => 'Moderator']);
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Jasur Oquvchi']);

        // Tracker orqali xatolik yaratamiz
        $log = SystemErrorLog::create([
            'fingerprint' => sha1('demo-error'),
            'level' => SystemErrorLog::LEVEL_CRITICAL,
            'status_code' => 500,
            'exception_class' => RuntimeException::class,
            'message' => 'Imtihon yuklashda tizim xatosi',
            'file' => 'app/Http/Controllers/ExamController.php',
            'line' => 88,
            'method' => 'GET',
            'url' => 'https://81-school.uz/exams/1',
            'user_id' => $student->id,
            'ip_address' => '127.0.0.1',
            'device_type' => 'mobile',
            'occurrences_count' => 3,
            'first_seen_at' => now()->subHour(),
            'last_seen_at' => now(),
            'is_resolved' => false,
        ]);

        // Editor va Moderator kira olmaydi
        $this->actingAs($editor)->get(route('admin.analytics.index'))->assertForbidden();
        $this->actingAs($moderator)->get(route('admin.analytics.index'))->assertForbidden();

        // Admin ko'ra oladi va foydalanuvchi + xato ko'rinadi
        $adminRes = $this->actingAs($admin)->get(route('admin.analytics.index'));
        $adminRes->assertOk();
        $adminRes->assertSee('Analitika va Xatoliklar Markazi');
        $adminRes->assertSee('Imtihon yuklashda tizim xatosi');
        $adminRes->assertSee('Jasur Oquvchi');

        // Dashboardda ham oxirgi xato ko'rinadi (admin uchun), moderatorga esa yo'q
        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Oxirgi Tizim Xatoliklari')
            ->assertSee('Imtihon yuklashda tizim xatosi');

        $this->actingAs($moderator)->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('Oxirgi Tizim Xatoliklari');

        // Super admin xatoni hal qilindi deb belgilaydi va tozalaydi
        $this->actingAs($superAdmin)
            ->patch(route('admin.analytics.errors.resolve', $log))
            ->assertRedirect();

        $log->refresh();
        $this->assertTrue($log->is_resolved);
        $this->assertSame($superAdmin->id, $log->resolved_by);

        $this->actingAs($superAdmin)
            ->delete(route('admin.analytics.errors.clear-resolved'))
            ->assertRedirect();

        $this->assertDatabaseMissing('system_error_logs', ['id' => $log->id]);
    }
}

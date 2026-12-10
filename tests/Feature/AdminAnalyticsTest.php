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
        $desktopHeaders = ['User-Agent' => 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 Chrome/125.0.0.0 Safari/537.36'];

        // Bot/skaner va mehmonlarning to'g'ridan-to'g'ri (Referer'siz) 404 so'rovlari -> yozilmaydi
        $this->get('/wp-login.php', $desktopHeaders)->assertStatus(404);
        $this->get('/package.json', $desktopHeaders)->assertStatus(404);
        $this->get('/config.json', $desktopHeaders)->assertStatus(404);
        $this->get('/firebase-credentials.json', $desktopHeaders)->assertStatus(404);
        $this->get('/terraform.tfstate.backup', $desktopHeaders)->assertStatus(404);
        $this->get('/config.development.json', $desktopHeaders)->assertStatus(404);
        $this->get('/config.production.json', $desktopHeaders)->assertStatus(404);
        $this->get('/administrator', $desktopHeaders)->assertStatus(404);
        $this->get('/tasodifiy-tashqi-skaner-yoli', $desktopHeaders)->assertStatus(404);
        $this->get('/eskirgan-crawler-sahifa', [
            'User-Agent' => 'Mozilla/5.0 (compatible; Googlebot/2.1; +http://www.google.com/bot.html)',
        ])->assertStatus(404);
        $this->get('/post/demo-yangilik/like', $desktopHeaders)->assertRedirect(route('post.show', 'demo-yangilik'));
        $this->assertDatabaseCount('system_error_logs', 0);

        // Mehmon saytimiz ichidagi singan havolani bossa (same-site Referer bilan) -> yoziladi
        $this->get('/sayt-ichidagi-singan-havola', array_merge($desktopHeaders, [
            'Referer' => url('/post'),
        ]))->assertStatus(404);
        $this->assertDatabaseCount('system_error_logs', 1);

        // Tizimga kirgan foydalanuvchi duch kelgan real 404 -> warning sifatida yoziladi
        $this->actingAs($student)
            ->get('/mavjud-bolmagan-sahifa-123', $desktopHeaders)
            ->assertStatus(404);
        $this->assertDatabaseCount('system_error_logs', 2);

        $log = SystemErrorLog::query()->where('user_id', $student->id)->firstOrFail();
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

    public function test_admin_can_clear_only_404_logs_while_keeping_500_errors(): void
    {
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Admin']);
        $editor = $this->makeUser(Role::NAME_EDITOR, ['name' => 'Editor']);

        $log404 = SystemErrorLog::create([
            'fingerprint' => sha1('scanner-404'),
            'level' => SystemErrorLog::LEVEL_WARNING,
            'status_code' => 404,
            'exception_class' => 'Symfony\\Component\\HttpKernel\\Exception\\NotFoundHttpException',
            'message' => 'NotFoundHttpException',
            'file' => 'vendor/laravel/framework/src/Illuminate/Foundation/Application.php',
            'line' => 1274,
            'method' => 'GET',
            'url' => 'https://81-school.uz/firebase-credentials.json',
            'ip_address' => '195.178.110.242',
            'device_type' => 'desktop',
            'occurrences_count' => 2,
            'first_seen_at' => now()->subHour(),
            'last_seen_at' => now(),
            'is_resolved' => false,
        ]);

        $log500 = SystemErrorLog::create([
            'fingerprint' => sha1('real-500'),
            'level' => SystemErrorLog::LEVEL_CRITICAL,
            'status_code' => 500,
            'exception_class' => RuntimeException::class,
            'message' => 'Muhim server xatosi',
            'file' => 'app/Http/Controllers/HomeController.php',
            'line' => 42,
            'method' => 'GET',
            'url' => 'https://81-school.uz/',
            'ip_address' => '127.0.0.1',
            'device_type' => 'desktop',
            'occurrences_count' => 1,
            'first_seen_at' => now()->subHour(),
            'last_seen_at' => now(),
            'is_resolved' => false,
        ]);

        // Muharrir tozalay olmaydi
        $this->actingAs($editor)
            ->delete(route('admin.analytics.errors.clear-404'))
            ->assertForbidden();

        // Admin sahifada 404 tozalash tugmasini ko'radi va faqat 404 yozuvlarini tozalaydi
        $this->actingAs($admin)
            ->get(route('admin.analytics.index'))
            ->assertOk()
            ->assertSee('404 larni tozalash (1)');

        $this->actingAs($admin)
            ->delete(route('admin.analytics.errors.clear-404'))
            ->assertRedirect();

        $this->assertDatabaseMissing('system_error_logs', ['id' => $log404->id]);
        $this->assertDatabaseHas('system_error_logs', ['id' => $log500->id]);
    }
}

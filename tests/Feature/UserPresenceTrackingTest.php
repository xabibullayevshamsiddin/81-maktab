<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserPresenceTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        User::flushLastSeenSchemaCache();

        foreach ([
            Role::NAME_SUPER_ADMIN => ['Super Admin', User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN]],
            Role::NAME_ADMIN => ['Admin', User::ROLE_HIERARCHY[User::ROLE_ADMIN]],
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

    public function test_authenticated_web_request_updates_last_seen_at_and_marks_user_online(): void
    {
        $student = $this->makeUser(Role::NAME_USER, [
            'name' => 'Kamola Oquvchi',
            'last_seen_at' => null,
        ]);

        $this->assertFalse($student->isOnlineNow());

        $this->actingAs($student)->get(route('home'))->assertOk();

        $student->refresh();
        $this->assertNotNull($student->last_seen_at);
        $this->assertTrue($student->isOnlineNow());

        // 20 soniya avvalgi qiymat 45s throttle ichida qayta yozilmaydi
        $twentySecondsAgo = now()->subSeconds(20);
        User::query()->whereKey($student->id)->update(['last_seen_at' => $twentySecondsAgo]);
        $student->refresh();

        $this->actingAs($student)->get(route('home'))->assertOk();
        $student->refresh();
        $this->assertSame($twentySecondsAgo->timestamp, $student->last_seen_at->timestamp);

        // 2 daqiqa avvalgi qiymat esa darhol yangilanadi
        $twoMinutesAgo = now()->subMinutes(2);
        User::query()->whereKey($student->id)->update(['last_seen_at' => $twoMinutesAgo]);
        $student->refresh();

        $this->actingAs($student)->get(route('home'))->assertOk();
        $student->refresh();
        $this->assertGreaterThan($twoMinutesAgo->timestamp, $student->last_seen_at->timestamp);
    }

    public function test_admin_users_page_and_details_show_online_and_last_seen_filters(): void
    {
        $admin = $this->makeUser(Role::NAME_ADMIN, [
            'name' => 'Shamsiddin Admin',
            'last_seen_at' => now(),
        ]);

        $onlineStudent = $this->makeUser(Role::NAME_USER, [
            'name' => 'Azizbek Onlayn',
            'last_seen_at' => now()->subMinute(),
        ]);

        $offlineStudent = $this->makeUser(Role::NAME_USER, [
            'name' => 'Madina Oflayn',
            'last_seen_at' => now()->subHours(2),
        ]);

        $neverStudent = $this->makeUser(Role::NAME_USER, [
            'name' => 'Botir Kirmagan',
            'last_seen_at' => null,
        ]);

        // Barcha foydalanuvchilar jadvali
        $allRes = $this->actingAs($admin)->get(route('user'));
        $allRes->assertOk()
            ->assertSee('Hozir onlayn: 2')
            ->assertSee('Azizbek Onlayn')
            ->assertSee('Madina Oflayn')
            ->assertSee('Botir Kirmagan')
            ->assertSee('Hali kirmagan');

        // Faqat onlaynlar filtri
        $onlineRes = $this->actingAs($admin)->get(route('user', ['presence' => 'online', 'sort' => 'last_seen']));
        $onlineRes->assertOk()
            ->assertSee('Azizbek Onlayn')
            ->assertDontSee('Madina Oflayn')
            ->assertDontSee('Botir Kirmagan');

        // Hali kirmaganlar filtri
        $neverRes = $this->actingAs($admin)->get(route('user', ['presence' => 'never']));
        $neverRes->assertOk()
            ->assertSee('Botir Kirmagan')
            ->assertDontSee('Azizbek Onlayn')
            ->assertDontSee('Madina Oflayn');

        // User details modali ham onlayn / oxirgi kirgan vaqtni ko'rsatadi
        $this->actingAs($admin)->get(route('user.details', $onlineStudent))
            ->assertOk()
            ->assertSee('Onlayn holati')
            ->assertSee('Hozir onlayn');

        $this->actingAs($admin)->get(route('user.details', $offlineStudent))
            ->assertOk()
            ->assertSee('Oxirgi kirgan vaqti')
            ->assertSee($offlineStudent->last_seen_at->timezone('Asia/Tashkent')->format('d.m.Y H:i'));

        // Dashboardda onlayn foydalanuvchilar soni ko'rinadi
        $this->actingAs($admin)->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Onlayn:');
    }
}

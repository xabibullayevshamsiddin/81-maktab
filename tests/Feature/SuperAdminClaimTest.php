<?php

namespace Tests\Feature;

use App\Http\Controllers\SuperAdminClaimController;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminClaimTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $token = str_repeat('a', 32);
        SiteSetting::set(SuperAdminClaimController::SETTING_KEY, hash('sha256', $token));

        $response = $this->get(route('super-admin.claim', ['token' => $token]));

        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_claim_super_admin_once_and_token_is_consumed(): void
    {
        $token = 'valid-super-admin-claim-token-123456';
        SiteSetting::set(SuperAdminClaimController::SETTING_KEY, hash('sha256', $token));

        $user = User::factory()->create();
        $secondUser = User::factory()->create();

        $this->actingAs($user)
            ->get(route('super-admin.claim', ['token' => $token]))
            ->assertRedirect(route('dashboard'));

        $user->refresh();
        $this->assertTrue($user->isSuperAdmin());
        $this->assertNull(SiteSetting::query()->where('key', SuperAdminClaimController::SETTING_KEY)->first());

        // Second attempt fails with 404
        $this->actingAs($secondUser)
            ->get(route('super-admin.claim', ['token' => $token]))
            ->assertNotFound();

        $secondUser->refresh();
        $this->assertFalse($secondUser->isSuperAdmin());
    }

    public function test_invalid_token_returns_404(): void
    {
        $token = 'valid-super-admin-claim-token-123456';
        SiteSetting::set(SuperAdminClaimController::SETTING_KEY, hash('sha256', $token));

        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('super-admin.claim', ['token' => 'wrong-token-12345678901234567890']))
            ->assertNotFound();

        $user->refresh();
        $this->assertFalse($user->isSuperAdmin());
    }

    public function test_claim_fails_when_super_admin_already_exists(): void
    {
        $token = 'valid-super-admin-claim-token-123456';
        SiteSetting::set(SuperAdminClaimController::SETTING_KEY, hash('sha256', $token));

        $superAdminRoleId = Role::idByName(Role::NAME_SUPER_ADMIN);
        $existingSuper = User::factory()->create(['role_id' => $superAdminRoleId]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('super-admin.claim', ['token' => $token]))
            ->assertNotFound();

        $this->assertTrue($existingSuper->fresh()->isSuperAdmin());
        $this->assertFalse($user->fresh()->isSuperAdmin());
    }
}

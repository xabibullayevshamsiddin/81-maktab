<?php

namespace Tests\Feature;

use App\Models\ChatMessage;
use App\Models\Donation;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DonorExpirationPerksTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate(
            ['name' => Role::NAME_USER],
            ['label' => 'Foydalanuvchi', 'level' => User::ROLE_HIERARCHY[User::ROLE_USER], 'is_system' => true]
        );
        Role::query()->firstOrCreate(
            ['name' => Role::NAME_SUPER_ADMIN],
            ['label' => 'Super Admin', 'level' => User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN], 'is_system' => true]
        );
    }

    private function createUserWithAllDonorPerks(string $roleName, bool $expired): User
    {
        $role = Role::where('name', $roleName)->firstOrFail();

        return User::factory()->create([
            'role_id' => $role->id,
            'is_active' => true,
            'donation_rank' => Donation::RANK_VIP,
            'donation_rank_expires_at' => $expired ? now()->subMinute() : now()->addDays(10),
            'profile_theme' => Donation::RANK_VIP,
            'username_color' => '#f59e0b',
            'badge_style' => 'pill',
            'comment_style' => 'filled',
            'chat_style' => 'show',
            'show_expiry_badge' => '1',
            'name_font_weight' => '800',
            'name_font_family' => 'bungee',
            'donor_cursor_animation' => true,
            'donor_cursor_type' => 'orbit',
            'profile_bg_style' => 'mesh',
            'badge_position' => 'before',
            'banner_animation' => 'pulse',
            'status_emoji' => '💎',
            'donor_text_selection' => 'gold',
            'banner_image' => 'banners/test-banner.jpg',
        ]);
    }

    public function test_expired_regular_user_loses_every_donor_perk_immediately(): void
    {
        $user = $this->createUserWithAllDonorPerks(Role::NAME_USER, true);

        $this->assertFalse($user->isDonor());
        $this->assertTrue($user->isDonationExpired());
        $this->assertNull($user->donorRankLabel());
        $this->assertNull($user->effectiveTheme());
        $this->assertSame('', $user->donorThemeClass());
        $this->assertSame('', $user->donorBadgeHtml());
        $this->assertNull($user->donorUsernameColor());
        $this->assertNull($user->donorCommentColor());
        $this->assertNull($user->donorBannerUrl());
        $this->assertFalse($user->donorCursorAnimation());
        $this->assertNull($user->donorCursorType());
        $this->assertNull($user->donorStatusEmoji());
        $this->assertSame('after', $user->donorBadgePosition());
        $this->assertSame('700', $user->donorNameFontWeight());
        $this->assertNull($user->donorNameFontFamily());
        $this->assertSame('plain', $user->donorProfileBgStyle());
        $this->assertSame('none', $user->donorBannerAnimation());
        $this->assertSame('off', $user->donorTextSelection());
        $this->assertNull($user->donorCommentStyle());
        $this->assertNull($user->donorChatStyle());
        $this->assertFalse($user->donorCanEmoji());
        $this->assertSame(0, $user->donorPriority());
        $this->assertSame(0, $user->getBanReductionPercent());
    }

    public function test_expired_super_admin_loses_all_donor_visual_perks_immediately(): void
    {
        $admin = $this->createUserWithAllDonorPerks(Role::NAME_SUPER_ADMIN, true);

        $this->assertTrue($admin->isSuperAdmin());
        $this->assertFalse($admin->isDonor());
        $this->assertNull($admin->effectiveTheme());
        $this->assertSame('', $admin->donorThemeClass());
        $this->assertSame('', $admin->donorBadgeHtml());
        $this->assertNull($admin->donorUsernameColor());
        $this->assertNull($admin->donorCommentColor());
        $this->assertNull($admin->donorBannerUrl());
        $this->assertFalse($admin->donorCursorAnimation());
        $this->assertNull($admin->donorCursorType());
        $this->assertNull($admin->donorStatusEmoji());
        $this->assertSame('after', $admin->donorBadgePosition());
        $this->assertSame('700', $admin->donorNameFontWeight());
        $this->assertNull($admin->donorNameFontFamily());
        $this->assertSame('plain', $admin->donorProfileBgStyle());
        $this->assertSame('none', $admin->donorBannerAnimation());
        $this->assertSame('off', $admin->donorTextSelection());
        $this->assertNull($admin->donorCommentStyle());
        $this->assertNull($admin->donorChatStyle());
        $this->assertFalse($admin->donorCanEmoji());
        // Admin temalari (Gold/Royal/Phoenix) adminlar uchun donatsiz ham ochiq qoladi,
        // lekin pullik donor temalari (VIP/Premium/Supporter) qulflanadi.
        $this->assertTrue(Donation::themeAllowedForUser('admin-gold', $admin));
        $this->assertTrue(Donation::themeAllowedForUser('admin-royal', $admin));
        $this->assertTrue(Donation::themeAllowedForUser('admin-phoenix', $admin));
        $this->assertFalse(Donation::themeAllowedForUser(Donation::RANK_VIP, $admin));
        $this->assertFalse(Donation::themeAllowedForUser(Donation::RANK_PREMIUM, $admin));
        $this->assertFalse(Donation::themeAllowedForUser(Donation::RANK_SUPPORTER, $admin));
    }

    public function test_non_donor_admin_and_super_admin_can_use_admin_themes_and_survive_expire_sweep(): void
    {
        Role::query()->firstOrCreate(
            ['name' => Role::NAME_ADMIN],
            ['label' => 'Admin', 'level' => User::ROLE_HIERARCHY[User::ROLE_ADMIN], 'is_system' => true]
        );

        $superAdmin = User::factory()->create([
            'role_id' => Role::where('name', Role::NAME_SUPER_ADMIN)->firstOrFail()->id,
            'is_active' => true,
            'donation_rank' => null,
        ]);
        $admin = User::factory()->create([
            'role_id' => Role::where('name', Role::NAME_ADMIN)->firstOrFail()->id,
            'is_active' => true,
            'donation_rank' => null,
        ]);
        $normalUser = User::factory()->create([
            'role_id' => Role::where('name', Role::NAME_USER)->firstOrFail()->id,
            'is_active' => true,
            'donation_rank' => null,
        ]);

        // Admin & Super Admin get admin themes without donation; paid donor themes remain locked
        foreach ([$superAdmin, $admin] as $staff) {
            $this->assertTrue(Donation::themeAllowedForUser('admin-gold', $staff));
            $this->assertTrue(Donation::themeAllowedForUser('admin-royal', $staff));
            $this->assertTrue(Donation::themeAllowedForUser('admin-phoenix', $staff));
            $this->assertFalse(Donation::themeAllowedForUser(Donation::RANK_SUPPORTER, $staff));
            $this->assertFalse(Donation::themeAllowedForUser(Donation::RANK_VIP, $staff));
        }

        // Normal user cannot access admin themes
        $this->assertFalse(Donation::themeAllowedForUser('admin-gold', $normalUser));

        // Super admin selects admin-gold + aurora background and saves via profile appearance endpoint
        $this->actingAs($superAdmin)
            ->put(route('profile.update-appearance'), [
                'donor_theme' => 'admin-gold',
                'profile_bg_style' => 'aurora',
                'badge_style' => 'pill',
                'name_font_weight' => '800',
            ])
            ->assertRedirect(route('profile.show', ['panel' => 'appearance']))
            ->assertSessionHas('success');

        $superAdmin->refresh();
        $this->assertSame('admin-gold', $superAdmin->effectiveTheme());
        $this->assertSame('profile-theme-admin-gold', $superAdmin->donorThemeClass());
        $this->assertSame('aurora', $superAdmin->donorProfileBgStyle());
        $this->assertStringContainsString('donor-badge--admin-gold', $superAdmin->donorBadgeHtml());

        // Daily donations:expire sweep MUST NOT wipe the admin's chosen admin-gold theme
        $this->artisan('donations:expire')->assertExitCode(0);

        $superAdmin->refresh();
        $this->assertSame('admin-gold', $superAdmin->profile_theme);
        $this->assertSame('aurora', $superAdmin->profile_bg_style);
    }

    public function test_active_donor_retains_all_donor_visual_perks(): void
    {
        $user = $this->createUserWithAllDonorPerks(Role::NAME_SUPER_ADMIN, false);

        $this->assertTrue($user->isDonor());
        $this->assertSame(Donation::RANK_VIP, $user->effectiveTheme());
        $this->assertSame('profile-theme-vip', $user->donorThemeClass());
        $this->assertNotSame('', $user->donorBadgeHtml());
        $this->assertSame('#f59e0b', $user->donorUsernameColor());
        $this->assertTrue($user->donorCursorAnimation());
        $this->assertSame('orbit', $user->donorCursorType());
        $this->assertSame('💎', $user->donorStatusEmoji());
        $this->assertSame('before', $user->donorBadgePosition());
        $this->assertSame('800', $user->donorNameFontWeight());
        $this->assertSame('bungee', $user->donorNameFontFamily());
        $this->assertSame('mesh', $user->donorProfileBgStyle());
        $this->assertSame('pulse', $user->donorBannerAnimation());
        $this->assertSame('gold', $user->donorTextSelection());
        $this->assertSame('filled', $user->donorCommentStyle());
        $this->assertSame('show', $user->donorChatStyle());
        $this->assertTrue($user->donorCanEmoji());
        $this->assertTrue(Donation::themeAllowedForUser('admin-gold', $user));
    }

    public function test_chat_messages_and_user_preview_strip_expired_donor_perks_even_for_super_admin(): void
    {
        $expiredAdmin = $this->createUserWithAllDonorPerks(Role::NAME_SUPER_ADMIN, true);
        $viewer = $this->createUserWithAllDonorPerks(Role::NAME_USER, false);

        ChatMessage::query()->create([
            'user_id' => $expiredAdmin->id,
            'body' => 'Salom hammaga',
        ]);

        // Test before middleware sweep runs by locking the background sweep cache key
        Cache::put('donations_lazy_expire_lock', 1, 60);

        $messagesResponse = $this->actingAs($viewer)->getJson(route('chat.messages'));
        $messagesResponse->assertOk();

        $msg = collect($messagesResponse->json('messages'))->firstWhere('user_id', $expiredAdmin->id);
        $this->assertNotNull($msg);
        $this->assertNull($msg['donor_rank']);
        $this->assertSame('', $msg['donor_theme']);
        $this->assertSame('', $msg['donor_badge']);
        $this->assertSame('', $msg['donor_color']);
        $this->assertSame('700', $msg['name_font_weight']);
        $this->assertSame('', $msg['name_font_family']);
        $this->assertSame('', $msg['status_emoji']);

        $previewResponse = $this->actingAs($viewer)->getJson(route('chat.user.preview', $expiredAdmin));
        $previewResponse->assertOk();
        $this->assertNull($previewResponse->json('donor_rank'));
        $this->assertSame('', $previewResponse->json('donor_theme'));
        $this->assertSame('', $previewResponse->json('donor_badge'));
        $this->assertSame('', $previewResponse->json('donor_color'));
        $this->assertSame('700', $previewResponse->json('name_font_weight'));
        $this->assertSame('', $previewResponse->json('name_font_family'));
        $this->assertSame('', $previewResponse->json('status_emoji'));
    }

    public function test_middleware_automatically_wipes_expired_donor_columns_in_database(): void
    {
        $expiredAdmin = $this->createUserWithAllDonorPerks(Role::NAME_SUPER_ADMIN, true);
        $activeDonor = $this->createUserWithAllDonorPerks(Role::NAME_USER, false);

        Cache::forget('donations_lazy_expire_lock');

        $this->actingAs($expiredAdmin)->get(route('home'))->assertOk();

        $expiredAdmin->refresh();
        $this->assertNull($expiredAdmin->donation_rank);
        $this->assertNull($expiredAdmin->donation_rank_expires_at);
        $this->assertNull($expiredAdmin->profile_theme);
        $this->assertNull($expiredAdmin->username_color);
        $this->assertNull($expiredAdmin->name_font_family);
        $this->assertNull($expiredAdmin->status_emoji);
        $this->assertSame('plain', $expiredAdmin->profile_bg_style);
        $this->assertSame('none', $expiredAdmin->banner_animation);
        $this->assertSame('off', $expiredAdmin->donor_text_selection);
        $this->assertFalse((bool) $expiredAdmin->donor_cursor_animation);
        $this->assertNull($expiredAdmin->donor_cursor_type);

        // Active donor stays completely intact
        $activeDonor->refresh();
        $this->assertSame(Donation::RANK_VIP, $activeDonor->donation_rank);
        $this->assertSame('bungee', $activeDonor->name_font_family);
        $this->assertSame('💎', $activeDonor->status_emoji);
    }

    public function test_expired_regular_user_cannot_update_donor_appearance_and_expired_admin_cannot_keep_paid_vip_theme(): void
    {
        $expiredUser = $this->createUserWithAllDonorPerks(Role::NAME_USER, true);

        $response = $this->actingAs($expiredUser)->put(route('profile.update-appearance'), [
            'donor_theme' => Donation::RANK_VIP,
            'name_font_family' => 'bungee',
            'status_emoji' => '🔥',
            'profile_bg_style' => 'aurora',
        ]);

        $response->assertRedirect(route('profile.show', ['panel' => 'appearance']));
        $response->assertSessionHas('error');

        $expiredUser->refresh();
        $this->assertNull($expiredUser->name_font_family);
        $this->assertNull($expiredUser->status_emoji);
        $this->assertSame('plain', $expiredUser->profile_bg_style);

        // Expired super admin trying to submit paid 'vip' theme is ignored (stays null/plain)
        $expiredAdmin = $this->createUserWithAllDonorPerks(Role::NAME_SUPER_ADMIN, true);
        $this->actingAs($expiredAdmin)->put(route('profile.update-appearance'), [
            'donor_theme' => Donation::RANK_VIP,
        ])->assertRedirect(route('profile.show', ['panel' => 'appearance']));

        $expiredAdmin->refresh();
        $this->assertNull($expiredAdmin->effectiveTheme());
    }

    public function test_active_donors_scope_excludes_expired_donors(): void
    {
        $expiredUser = $this->createUserWithAllDonorPerks(Role::NAME_USER, true);
        $activeUser = $this->createUserWithAllDonorPerks(Role::NAME_USER, false);

        $activeIds = User::query()->activeDonors()->pluck('id')->all();

        $this->assertContains($activeUser->id, $activeIds);
        $this->assertNotContains($expiredUser->id, $activeIds);
    }

    public function test_donations_expire_command_cleans_expired_and_stale_donor_customizations(): void
    {
        $expiredUser = $this->createUserWithAllDonorPerks(Role::NAME_USER, true);

        // Non-donor with leftover stale donor columns
        $staleUser = User::factory()->create([
            'donation_rank' => null,
            'donation_rank_expires_at' => null,
            'name_font_family' => 'press-start',
            'status_emoji' => '👑',
            'profile_bg_style' => 'aurora',
            'donor_text_selection' => 'purple',
        ]);

        $this->artisan('donations:expire')->assertExitCode(0);

        $expiredUser->refresh();
        $this->assertNull($expiredUser->donation_rank);
        $this->assertNull($expiredUser->name_font_family);
        $this->assertNull($expiredUser->status_emoji);

        $staleUser->refresh();
        $this->assertNull($staleUser->name_font_family);
        $this->assertNull($staleUser->status_emoji);
        $this->assertSame('plain', $staleUser->profile_bg_style);
        $this->assertSame('off', $staleUser->donor_text_selection);
    }

    public function test_repurchasing_lower_rank_after_vip_expiration_sets_new_rank(): void
    {
        $expiredVip = $this->createUserWithAllDonorPerks(Role::NAME_USER, true);

        $expiredVip->activateDonationRank(Donation::RANK_SUPPORTER, 15000, 'manual', null, 30);
        $expiredVip->refresh();

        $this->assertTrue($expiredVip->isDonor());
        $this->assertSame(Donation::RANK_SUPPORTER, $expiredVip->donation_rank);
        $this->assertSame(Donation::RANK_SUPPORTER, $expiredVip->profile_theme);
    }
}

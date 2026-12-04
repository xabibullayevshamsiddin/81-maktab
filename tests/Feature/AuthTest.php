<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\TelegramVerification;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'telegram.bot_username' => 'test_bot',
            'telegram.bot_token' => 'test-bot-token',
        ]);

        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        foreach (Role::DEFAULT_ROLES as $role) {
            if (! Role::query()->where('name', $role['name'])->exists()) {
                Role::query()->create($role);
            }
        }
    }

    public function test_registration_redirects_to_telegram_verification(): void
    {
        $response = $this->post(route('register.store'), $this->registrationPayload());

        $response->assertRedirect();
        $this->assertStringContainsString('telegram-verify/', $response->getTargetUrl());

        $this->assertDatabaseMissing('users', [
            'email' => 'ali@example.com',
        ]);

        $this->assertDatabaseHas('telegram_verifications', [
            'purpose' => TelegramVerification::PURPOSE_REGISTER,
            'status' => TelegramVerification::STATUS_PENDING,
        ]);
    }

    public function test_login_without_telegram_chat_id_authenticates_directly(): void
    {
        $user = $this->createUser([
            'phone' => '+998901234567',
            'password' => 'password123',
            'telegram_chat_id' => null,
        ]);

        $response = $this->post(route('authenticate'), [
            'phone' => '+998 90 123 45 67',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $this->assertDatabaseMissing('telegram_verifications', [
            'purpose' => TelegramVerification::PURPOSE_LOGIN,
        ]);
    }

    public function test_login_with_telegram_chat_id_requires_2fa_code(): void
    {
        $this->mock(TelegramService::class, function ($mock): void {
            $mock->shouldReceive('sendMessage')->once()->andReturn(['ok' => true]);
        });

        $user = $this->createUser([
            'phone' => '+998901234567',
            'password' => 'password123',
            'telegram_chat_id' => 123456789,
        ]);

        $response = $this->post(route('authenticate'), [
            'phone' => '+998901234567',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('login.verify.form'));
        $this->assertGuest();
        $this->assertSame($user->id, session('login_verification.user_id'));
        // Kod sessiyada ochiq emas, faqat HMAC-xesh holida saqlanadi.
        $this->assertNull(session('login_verification.code'));
        $this->assertMatchesRegularExpression('/^[a-f0-9]{64}$/', (string) session('login_verification.code_hash'));
        $this->assertSame('telegram', session('login_verification.method'));
        $this->assertGreaterThan(now()->timestamp, (int) session('login_verification.expires_at'));
    }

    public function test_login_verification_accepts_only_the_session_code(): void
    {
        $user = $this->createUser([
            'phone' => '+998901234567',
            'password' => 'password123',
            'telegram_chat_id' => 123456789,
        ]);

        $this->withSession(['login_verification' => [
            'user_id' => $user->id,
            'method' => 'telegram',
            'code_hash' => hash_hmac('sha256', $user->id.'|424242', (string) config('app.key')),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(5)->timestamp,
        ]]);

        $this->from(route('login.verify.form'))
            ->post(route('login.verify.check'), ['code' => '111111'])
            ->assertRedirect(route('login.verify.form'))
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        $this->post(route('login.verify.check'), ['code' => '424242'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertNull(session('login_verification'));
    }

    public function test_login_rejects_invalid_phone(): void
    {
        $this->createUser([
            'phone' => '+998901234567',
            'password' => 'password123',
        ]);

        $this->post(route('authenticate'), [
            'phone' => '+998999999999',
            'password' => 'password123',
        ])->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_login_rejects_invalid_password(): void
    {
        $this->createUser([
            'phone' => '+998901234567',
            'password' => 'password123',
        ]);

        $this->post(route('authenticate'), [
            'phone' => '+998901234567',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('phone');

        $this->assertGuest();
    }

    public function test_registration_rejects_invalid_payload(): void
    {
        $this->post(route('register.store'), [
            'first_name' => 'Ali',
            'last_name' => 'Valiyev',
            'email' => 'not-an-email',
            'phone' => '+998901234567',
            'grade' => '5-A',
            'password' => 'short',
            'password_confirmation' => 'short',
        ])->assertSessionHasErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_telegram_verification_status_returns_pending(): void
    {
        $verification = TelegramVerification::create([
            'token' => 'test-token-123',
            'purpose' => TelegramVerification::PURPOSE_REGISTER,
            'email' => 'test@example.com',
            'phone' => '+998901234567',
            'status' => TelegramVerification::STATUS_PENDING,
            'expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->get(route('telegram.status', ['token' => $verification->token]));

        $response->assertJson(['status' => 'pending']);
    }

    public function test_telegram_verification_status_returns_expired(): void
    {
        $verification = TelegramVerification::create([
            'token' => 'test-token-expired',
            'purpose' => TelegramVerification::PURPOSE_REGISTER,
            'email' => 'test@example.com',
            'phone' => '+998901234567',
            'status' => TelegramVerification::STATUS_PENDING,
            'expires_at' => now()->subMinute(),
        ]);

        $response = $this->get(route('telegram.status', ['token' => $verification->token]));

        $response->assertJson(['status' => 'expired']);
    }

    public function test_telegram_verification_status_returns_verified(): void
    {
        $verification = TelegramVerification::create([
            'token' => 'test-token-verified',
            'purpose' => TelegramVerification::PURPOSE_REGISTER,
            'email' => 'test@example.com',
            'phone' => '+998901234567',
            'status' => TelegramVerification::STATUS_VERIFIED,
            'expires_at' => now()->addMinutes(10),
            'verified_at' => now(),
            'telegram_chat_id' => 123456789,
        ]);

        $response = $this->get(route('telegram.status', ['token' => $verification->token]));

        $response->assertJson(['status' => 'verified']);
    }

    private function registrationPayload(): array
    {
        return [
            'first_name' => 'Ali',
            'last_name' => 'Valiyev',
            'email' => 'ali@example.com',
            'phone' => '+998 90 123 45 67',
            'grade' => '5-A',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];
    }

    private function createUser(array $overrides = []): User
    {
        return User::query()->create(array_merge([
            'name' => 'Test User',
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '+998901234567',
            'grade' => '5-A',
            'password' => 'password123',
            'role_id' => Role::defaultUserRoleId(),
            'is_active' => true,
            'is_parent' => false,
        ], $overrides));
    }
}

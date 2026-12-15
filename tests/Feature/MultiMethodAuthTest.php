<?php

namespace Tests\Feature;

use App\Models\OneTimeCode;
use App\Models\Role;
use App\Models\TelegramVerification;
use App\Models\User;
use App\Services\TelegramService;
use App\Services\TelegramUpdateHandler;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class MultiMethodAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'telegram.bot_token' => 'test-bot-token',
            'telegram.bot_username' => 'maktab81_verify_bot',
            'telegram.webhook_secret' => 'secret-123',
            'mail.enabled' => true,
            'mail.code_delivery_enabled' => true,
            'mail.default' => 'array',
        ]);

        $this->withoutMiddleware(\Illuminate\Routing\Middleware\ThrottleRequests::class);

        foreach (Role::DEFAULT_ROLES as $role) {
            if (! Role::query()->where('name', $role['name'])->exists()) {
                Role::query()->create($role);
            }
        }
    }

    public function test_login_page_displays_all_auth_methods(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertSee('name="login"', false);
        $response->assertSee(route('auth.google.redirect'), false);
        $response->assertSee(route('login.email-code.form'), false);
        $response->assertSee(route('login.telegram.start'), false);
    }

    public function test_register_uses_one_contact_field_for_phone_and_email(): void
    {
        Mail::fake();

        $this->get(route('register'))
            ->assertOk()
            ->assertSee('name="contact"', false)
            ->assertDontSee('name="phone"', false)
            ->assertDontSee('name="email"', false)
            ->assertDontSee('name="grade"', false)
            ->assertDontSee('name="is_parent"', false)
            ->assertDontSee('data-reg-method=', false);

        $details = [
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $phoneResponse = $this->post(route('register.store'), array_merge($details, [
            'first_name' => 'Sardor',
            'last_name' => 'Aliyev',
            'contact' => '90 222 33 44',
        ]));
        $this->assertStringContainsString('telegram-verify/', $phoneResponse->getTargetUrl());
        $this->assertDatabaseHas('telegram_verifications', [
            'phone' => '+998902223344',
            'email' => '',
        ]);

        $this->post(route('register.store'), array_merge($details, [
            'first_name' => 'Dilnoza',
            'last_name' => 'Nazarova',
            'contact' => 'Dilnoza@Gmail.com',
        ]))->assertRedirect(route('register.verify-email.form'));
        $this->assertDatabaseHas('one_time_codes', ['email' => 'dilnoza@gmail.com']);
    }

    public function test_email_code_option_is_hidden_when_mail_delivery_is_disabled(): void
    {
        config([
            'mail.enabled' => false,
            'mail.code_delivery_enabled' => false,
        ]);

        $loginResp = $this->get(route('login'));
        $loginResp->assertOk();
        $loginResp->assertSee(route('auth.google.redirect'), false);
        $loginResp->assertSee(route('login.telegram.start'), false);
        $loginResp->assertDontSee(route('login.email-code.form'), false);

        $registerResp = $this->get(route('register'));
        $registerResp->assertOk();
        $registerResp->assertDontSee('data-reg-method="email"', false);

        $this->get(route('login.email-code.form'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
    }

    public function test_user_can_login_with_email_and_password(): void
    {
        $user = $this->createUser([
            'email' => 'student@gmail.com',
            'phone' => null,
            'password' => 'secret1234',
        ]);

        $this->post(route('authenticate'), [
            'login' => 'STUDENT@gmail.com',
            'password' => 'secret1234',
            'remember' => '1',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_login_with_phone_via_login_field(): void
    {
        $user = $this->createUser([
            'email' => null,
            'phone' => '+998901112233',
            'password' => 'secret1234',
        ]);

        $this->post(route('authenticate'), [
            'login' => '90 111 22 33',
            'password' => 'secret1234',
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_google_redirect_fails_gracefully_when_not_configured(): void
    {
        config([
            'services.google.client_id' => null,
            'services.google.client_secret' => null,
        ]);

        $this->get(route('auth.google.redirect'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('error');
    }

    public function test_google_oauth_logs_in_existing_user_and_links_google_id(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
            'services.google.redirect' => 'https://81-school.uz/auth/google/callback',
        ]);

        $user = $this->createUser([
            'email' => 'existing@gmail.com',
            'google_id' => null,
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response([
                'access_token' => 'fake-google-token',
            ], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'sub' => 'google-sub-999',
                'email' => 'existing@gmail.com',
                'email_verified' => true,
                'given_name' => 'Ali',
                'family_name' => 'Valiyev',
            ], 200),
        ]);

        $redirect = $this->get(route('auth.google.redirect'));
        $redirect->assertRedirect();
        $this->assertStringContainsString('accounts.google.com/o/oauth2/v2/auth', $redirect->getTargetUrl());

        $state = session('google_oauth_state');
        $this->assertNotEmpty($state);

        $callback = $this->get(route('auth.google.callback', [
            'state' => $state,
            'code' => 'auth-code-123',
        ]));

        $callback->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user->fresh());
        $this->assertSame('google-sub-999', $user->fresh()->google_id);
    }

    public function test_google_oauth_new_user_completes_profile_without_phone(): void
    {
        config([
            'services.google.client_id' => 'google-client-id',
            'services.google.client_secret' => 'google-client-secret',
        ]);

        Http::fake([
            'https://oauth2.googleapis.com/token' => Http::response(['access_token' => 'tok'], 200),
            'https://www.googleapis.com/oauth2/v3/userinfo' => Http::response([
                'sub' => 'google-new-123',
                'email' => 'newstudent@gmail.com',
                'email_verified' => true,
                'given_name' => 'Madina',
                'family_name' => 'Karimova',
            ], 200),
        ]);

        $this->get(route('auth.google.redirect'));
        $state = session('google_oauth_state');

        $this->get(route('auth.google.callback', [
            'state' => $state,
            'code' => 'new-code',
        ]))->assertRedirect(route('auth.complete-profile.form'));

        $this->get(route('auth.complete-profile.form'))->assertOk();

        $this->post(route('auth.complete-profile.store'), [
            'first_name' => 'Madina',
            'last_name' => 'Karimova',
            'grade' => '7-A',
        ])->assertRedirect(route('home'));

        $created = User::query()->where('email', 'newstudent@gmail.com')->first();
        $this->assertNotNull($created);
        $this->assertSame('google-new-123', $created->google_id);
        $this->assertNull($created->phone);
        $this->assertSame('7-A', $created->grade);
        $this->assertAuthenticatedAs($created);
    }

    public function test_email_otp_logs_in_existing_user(): void
    {
        Mail::fake();

        $user = $this->createUser([
            'email' => 'otpuser@gmail.com',
            'phone' => null,
        ]);

        $this->post(route('login.email-code.send'), [
            'email' => 'otpuser@gmail.com',
        ])->assertRedirect(route('login.email-code.verify.form'));

        $otp = OneTimeCode::query()
            ->where('email', 'otpuser@gmail.com')
            ->where('purpose', OneTimeCode::PURPOSE_LOGIN)
            ->first();
        $this->assertNotNull($otp);

        // Replace hash with a known code so we can test both invalid and valid submissions
        $otp->update(['code_hash' => Hash::make('654321')]);

        $this->from(route('login.email-code.verify.form'))
            ->post(route('login.email-code.verify'), ['code' => '000000'])
            ->assertRedirect(route('login.email-code.verify.form'))
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        $this->post(route('login.email-code.verify'), ['code' => '654321'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_email_otp_new_user_onboards_cleanly(): void
    {
        Mail::fake();

        $this->post(route('login.email-code.send'), [
            'email' => 'brandnew@gmail.com',
        ])->assertRedirect(route('login.email-code.verify.form'));

        $otp = OneTimeCode::query()
            ->where('email', 'brandnew@gmail.com')
            ->where('purpose', OneTimeCode::PURPOSE_LOGIN)
            ->first();
        $this->assertNotNull($otp);
        $otp->update(['code_hash' => Hash::make('112233')]);

        $this->post(route('login.email-code.verify'), ['code' => '112233'])
            ->assertRedirect(route('auth.complete-profile.form'));

        $this->post(route('auth.complete-profile.store'), [
            'first_name' => 'Aziz',
            'last_name' => 'Toshmatov',
            'is_parent' => '1',
        ])->assertRedirect(route('home'));

        $user = User::query()->where('email', 'brandnew@gmail.com')->first();
        $this->assertNotNull($user);
        $this->assertTrue((bool) $user->is_parent);
        $this->assertNull($user->grade);
        $this->assertAuthenticatedAs($user);
    }

    public function test_direct_telegram_login_authenticates_linked_user_in_one_tap(): void
    {
        $this->mock(TelegramService::class, function ($mock): void {
            $mock->shouldReceive('sendMessage')->twice()->andReturn(['ok' => true]);
            $mock->shouldReceive('answerCallbackQuery')->once()->andReturn(['ok' => true]);
        });

        $user = $this->createUser([
            'email' => null,
            'phone' => '+998905556677',
            'telegram_chat_id' => 777888999,
        ]);

        $resp = $this->post(route('login.telegram.start'));
        $resp->assertRedirect();

        $verification = TelegramVerification::query()->latest('id')->first();
        $this->assertNotNull($verification);
        $this->assertSame('direct_telegram_login', $verification->session_payload['mode'] ?? null);

        $handler = app(TelegramUpdateHandler::class);
        $handler->handleStart(777888999, $verification->token);
        $handler->handleCallbackQuery([
            'id' => 'cb-1',
            'data' => 'confirm_telegram_login:'.$verification->token,
            'message' => ['chat' => ['id' => 777888999]],
        ]);

        $this->assertSame(TelegramVerification::STATUS_VERIFIED, $verification->fresh()->status);

        $this->get(route('telegram.complete', ['token' => $verification->token]))
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_direct_telegram_login_new_user_shares_contact_and_registers_without_email(): void
    {
        $this->mock(TelegramService::class, function ($mock): void {
            $mock->shouldReceive('requestContact')->once()->andReturn(['ok' => true]);
            $mock->shouldReceive('sendMessage')->once()->andReturn(['ok' => true]);
        });

        $this->post(route('login.telegram.start'))->assertRedirect();
        $verification = TelegramVerification::query()->latest('id')->first();

        $handler = app(TelegramUpdateHandler::class);
        $handler->handleStart(555444333, $verification->token);
        $handler->handleContact([
            'chat' => ['id' => 555444333],
            'from' => ['id' => 555444333, 'first_name' => 'Jasur', 'last_name' => 'Raximov'],
            'contact' => [
                'user_id' => 555444333,
                'phone_number' => '+998907778899',
                'first_name' => 'Jasur',
                'last_name' => 'Raximov',
            ],
        ]);

        $this->assertSame(TelegramVerification::STATUS_VERIFIED, $verification->fresh()->status);

        $this->get(route('telegram.complete', ['token' => $verification->token]))
            ->assertRedirect(route('auth.complete-profile.form'));

        $this->post(route('auth.complete-profile.store'), [
            'first_name' => 'Jasur',
            'last_name' => 'Raximov',
            'grade' => '9-A',
        ])->assertRedirect(route('home'));

        $user = User::query()->where('phone', '+998907778899')->first();
        $this->assertNotNull($user);
        $this->assertNull($user->email);
        $this->assertSame(555444333, (int) $user->telegram_chat_id);
        $this->assertAuthenticatedAs($user);
    }

    public function test_phone_only_registration_and_email_only_registration_both_work(): void
    {
        Mail::fake();

        // 1. Phone-only registration (email empty)
        $phoneResp = $this->post(route('register.store'), [
            'auth_method' => 'phone',
            'first_name' => 'Sardor',
            'last_name' => 'Aliyev',
            'phone' => '+998 90 222 33 44',
            'grade' => '8-A',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);
        $phoneResp->assertRedirect();
        $this->assertStringContainsString('telegram-verify/', $phoneResp->getTargetUrl());

        // 2. Email-only registration (phone empty)
        $this->post(route('register.store'), [
            'auth_method' => 'email',
            'first_name' => 'Dilnoza',
            'last_name' => 'Nazarova',
            'email' => 'dilnoza@gmail.com',
            'grade' => '8-B',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('register.verify-email.form'));

        $otp = OneTimeCode::query()
            ->where('email', 'dilnoza@gmail.com')
            ->where('purpose', OneTimeCode::PURPOSE_REGISTER)
            ->first();
        $this->assertNotNull($otp);
        $otp->update(['code_hash' => Hash::make('987654')]);

        $this->post(route('register.verify-email.check'), ['code' => '987654'])
            ->assertRedirect(route('home'));

        $created = User::query()->where('email', 'dilnoza@gmail.com')->first();
        $this->assertNotNull($created);
        $this->assertNull($created->phone);
        $this->assertAuthenticatedAs($created);
    }

    public function test_simplified_register_redirects_to_onboarding_for_grade_or_parent_choice(): void
    {
        Mail::fake();

        // 1. Register with email WITHOUT grade or is_parent (simplified register flow)
        $this->post(route('register.store'), [
            'first_name' => 'Kamola',
            'last_name' => 'Rustamova',
            'contact' => 'kamola@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('register.verify-email.form'));

        $otp = OneTimeCode::query()
            ->where('email', 'kamola@gmail.com')
            ->where('purpose', OneTimeCode::PURPOSE_REGISTER)
            ->firstOrFail();
        $otp->update(['code_hash' => Hash::make('554433')]);

        $this->post(route('register.verify-email.check'), ['code' => '554433'])
            ->assertRedirect(route('onboarding.show'));

        $student = User::query()->where('email', 'kamola@gmail.com')->firstOrFail();
        $this->assertAuthenticatedAs($student);
        $this->assertTrue((bool) $student->grade_needs_selection);
        $this->assertNull($student->grade);
        $this->assertFalse((bool) $student->is_parent);

        // Middleware blocks browsing other pages until onboarding is completed
        $this->get(route('home'))->assertRedirect(route('onboarding.show'));
        $this->get(route('onboarding.show'))
            ->assertOk()
            ->assertSee('name="grade"', false)
            ->assertSee('name="is_parent"', false);

        // Empty submission requires either grade or is_parent
        $this->from(route('onboarding.show'))
            ->post(route('onboarding.store'), [])
            ->assertRedirect(route('onboarding.show'))
            ->assertSessionHasErrors('grade');

        // Choosing a valid grade finishes onboarding and allows normal access
        $this->post(route('onboarding.store'), ['grade' => '8-A'])
            ->assertRedirect(route('home'));

        $student->refresh();
        $this->assertSame('8-A', $student->grade);
        $this->assertFalse((bool) $student->is_parent);
        $this->assertFalse((bool) $student->grade_needs_selection);
        $this->get(route('home'))->assertOk();

        // 2. Parent path on onboarding via Telegram register
        $this->post('/logout');
        $this->post(route('register.store'), [
            'first_name' => 'Otabek',
            'last_name' => 'Shokirov',
            'contact' => '90 444 55 66',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect();

        $tgVerification = TelegramVerification::query()->latest('id')->firstOrFail();
        $tgVerification->update([
            'status' => TelegramVerification::STATUS_VERIFIED,
            'telegram_chat_id' => 99887766,
            'verified_at' => now(),
        ]);

        $this->get(route('telegram.complete', ['token' => $tgVerification->token]))
            ->assertRedirect(route('onboarding.show'));

        $parent = User::query()->where('phone', '+998904445566')->firstOrFail();
        $this->assertTrue((bool) $parent->grade_needs_selection);

        $this->post(route('onboarding.store'), ['is_parent' => '1'])
            ->assertRedirect(route('home'))
            ->assertSessionHas('show_parent_welcome', true);

        $parent->refresh();
        $this->assertTrue((bool) $parent->is_parent);
        $this->assertNull($parent->grade);
        $this->assertFalse((bool) $parent->grade_needs_selection);
    }

    public function test_forgot_and_reset_password_via_email_code(): void
    {
        Mail::fake();

        $user = $this->createUser([
            'email' => 'resetme@gmail.com',
            'phone' => null,
            'password' => 'oldpass123',
        ]);

        $this->post(route('password.forgot.send'), [
            'identifier' => 'resetme@gmail.com',
        ])->assertRedirect(route('password.reset.form', ['email' => 'resetme@gmail.com']));

        $otp = OneTimeCode::query()
            ->where('email', 'resetme@gmail.com')
            ->where('purpose', OneTimeCode::PURPOSE_PASSWORD_RESET)
            ->first();
        $this->assertNotNull($otp);
        $otp->update(['code_hash' => Hash::make('246810')]);

        $this->post(route('password.reset'), [
            'email' => 'resetme@gmail.com',
            'code' => '246810',
            'password' => 'newpass1234',
            'password_confirmation' => 'newpass1234',
        ])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('newpass1234', $user->fresh()->password));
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

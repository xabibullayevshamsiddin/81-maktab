<?php

namespace Tests\Feature;

use App\Models\OneTimeCode;
use App\Models\Role;
use App\Models\User;
use App\Services\Security\SecurityCodeService;
use App\Services\Security\TwoFactorService;
use App\Services\TelegramService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/**
 * Ikki bosqichli himoya (2FA), ishonchli qurilmalar va emailni kod bilan o'zgartirish.
 */
class TwoFactorSecurityTest extends TestCase
{
    use RefreshDatabase;

    /** @var list<array{chat: int, text: string}> */
    private array $telegramMessages = [];

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'telegram.bot_token' => 'test-bot-token',
            'telegram.bot_username' => 'test_bot',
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

        $this->telegramMessages = [];
        $this->mock(TelegramService::class, function ($mock): void {
            $mock->shouldReceive('sendMessage')->andReturnUsing(function ($chat, $text) {
                $this->telegramMessages[] = ['chat' => (int) $chat, 'text' => (string) $text];

                return ['ok' => true];
            });
        });
    }

    // ─────────────────────────────────────────── login + 2FA

    public function test_email_two_factor_login_sends_code_to_email_and_remembers_device(): void
    {
        $user = $this->createUser([
            'two_factor_enabled' => true,
            'two_factor_method' => TwoFactorService::METHOD_EMAIL,
            'email_verified_at' => now(),
        ]);

        $this->post(route('authenticate'), ['phone' => '+998901234567', 'password' => 'password123'])
            ->assertRedirect(route('login.verify.form'));
        $this->assertGuest();
        $this->assertSame('email', session('login_verification.method'));
        $this->assertCount(1, $this->sentMails());
        $this->assertSame([], $this->telegramMessages);

        $this->get(route('login.verify.form'))->assertOk()->assertSee('te••@example.com', false);

        $this->setEmailCode('test@example.com', SecurityCodeService::PURPOSE_TWO_FACTOR, '135790');

        $this->from(route('login.verify.form'))
            ->post(route('login.verify.check'), ['code' => '000000'])
            ->assertSessionHasErrors('code');
        $this->assertGuest();

        $response = $this->post(route('login.verify.check'), ['code' => '135790', 'remember_device' => '1']);
        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        $cookie = $response->getCookie(TwoFactorService::DEVICE_COOKIE, false);
        $this->assertNotNull($cookie, 'Ishonchli qurilma cookie qo‘yilishi kerak.');

        // Shu qurilmadan qayta kirilsa, kod so'ralmaydi.
        auth()->logout();
        $this->flushSession();
        $this->withUnencryptedCookie(TwoFactorService::DEVICE_COOKIE, $cookie->getValue())
            ->post(route('authenticate'), ['phone' => '+998901234567', 'password' => 'password123'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertCount(1, $this->sentMails());
    }

    public function test_trusted_device_cookie_is_revoked_by_password_change(): void
    {
        $user = $this->createUser(['telegram_chat_id' => 555]);
        $service = app(TwoFactorService::class);

        $service->trustDevice($user);
        $cookie = collect(\Illuminate\Support\Facades\Cookie::getQueuedCookies())->first();
        $this->assertNotNull($cookie);

        $request = \Illuminate\Http\Request::create('/', 'GET', [], [TwoFactorService::DEVICE_COOKIE => $cookie->getValue()]);
        $this->assertTrue($service->isTrustedDevice($request, $user->fresh()));

        $user->fresh()->update(['password' => 'new-password-123']);
        $this->assertFalse($service->isTrustedDevice($request, $user->fresh()));

        // Boshqa foydalanuvchiga cookie yaramaydi.
        $other = $this->createUser(['email' => 'other@example.com', 'phone' => '+998907777777']);
        $this->assertFalse($service->isTrustedDevice($request, $other));
    }

    public function test_telegram_code_is_locked_after_five_wrong_attempts(): void
    {
        $user = $this->createUser(['telegram_chat_id' => 777]);

        $this->post(route('authenticate'), ['phone' => '+998901234567', 'password' => 'password123'])
            ->assertRedirect(route('login.verify.form'));
        $this->assertCount(1, $this->telegramMessages);
        $this->assertStringContainsString('IP:', $this->telegramMessages[0]['text']);

        for ($i = 1; $i <= TwoFactorService::MAX_ATTEMPTS; $i++) {
            $this->from(route('login.verify.form'))
                ->post(route('login.verify.check'), ['code' => '000000'])
                ->assertRedirect(route('login.verify.form'));
        }

        // To'g'ri kod bo'lsa ham endi qabul qilinmaydi — qaytadan kirish kerak.
        $code = $this->codeFromTelegram();
        $this->post(route('login.verify.check'), ['code' => $code])->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNull(session('login_verification'));
    }

    public function test_email_code_login_asks_telegram_second_factor_but_not_email_again(): void
    {
        $user = $this->createUser(['email_verified_at' => now(), 'telegram_chat_id' => 888]);

        // Usul: Telegram (standart) — email kodi bilan kirsa, Telegram kodi so'raladi.
        $this->loginWithEmailCode('test@example.com')->assertRedirect(route('login.verify.form'));
        $this->assertGuest();
        $this->assertSame('telegram', session('login_verification.method'));
        $this->post(route('login.verify.check'), ['code' => $this->codeFromTelegram()])->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);

        // Usul: Email — email kodi bilan kirgan bo'lsa, qayta email kodi so'ralmaydi.
        auth()->logout();
        $this->flushSession();
        $user->forceFill(['two_factor_enabled' => true, 'two_factor_method' => 'email'])->save();
        $this->travel(2)->minutes(); // login kodini qayta yuborish oralig‘i (60 s) o‘tsin
        $this->loginWithEmailCode('test@example.com')->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_without_two_factor_logs_in_directly(): void
    {
        $user = $this->createUser(['telegram_chat_id' => 999, 'two_factor_enabled' => false, 'two_factor_method' => 'none']);

        $this->post(route('authenticate'), ['phone' => '+998901234567', 'password' => 'password123'])
            ->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
        $this->assertSame([], $this->telegramMessages);
    }

    // ─────────────────────────────────────────── email o'zgartirish

    public function test_profile_form_cannot_change_email(): void
    {
        $user = $this->createUser(['email_verified_at' => now()]);

        $this->actingAs($user)->put(route('profile.update'), [
            'first_name' => 'Yangi',
            'last_name' => 'Ism',
            'email' => 'hacker@example.com',
        ]);

        $this->assertSame('test@example.com', $user->fresh()->email);
    }

    public function test_email_change_requires_password_and_code_sent_to_new_address(): void
    {
        $user = $this->createUser(['email_verified_at' => now()]);

        // Noto'g'ri parol — kod yuborilmaydi.
        $this->actingAs($user)
            ->put(route('profile.email.update'), ['email' => 'new@example.com', 'current_password' => 'wrong-pass'])
            ->assertSessionHasErrorsIn('emailChange', 'current_password');
        $this->assertCount(0, $this->sentMails());

        $this->put(route('profile.email.update'), ['email' => 'New@Example.com', 'current_password' => 'password123'])
            ->assertRedirect(route('profile.show', ['panel' => 'security']).'#security')
            ->assertSessionHasNoErrors();
        $this->assertSame('test@example.com', $user->fresh()->email, 'Kod tasdiqlanmaguncha email o‘zgarmaydi.');
        $this->assertCount(1, $this->sentMails());
        $this->assertSame('new@example.com', $this->sentMails()[0]->getEnvelope()->getRecipients()[0]->getAddress());

        $this->setEmailCode('new@example.com', SecurityCodeService::PURPOSE_EMAIL_CHANGE, '246810');

        $this->post(route('profile.email.confirm'), ['code' => '111111'])
            ->assertSessionHasErrorsIn('emailChange', 'email_code');
        $this->assertSame('test@example.com', $user->fresh()->email);

        $this->post(route('profile.email.confirm'), ['code' => '246810'])->assertSessionHasNoErrors();

        $fresh = $user->fresh();
        $this->assertSame('new@example.com', $fresh->email);
        $this->assertNotNull($fresh->email_verified_at);

        // Eski manzilga ogohlantirish ketadi.
        $last = collect($this->sentMails())->last();
        $this->assertSame('test@example.com', $last->getEnvelope()->getRecipients()[0]->getAddress());
    }

    public function test_email_change_rejects_address_used_by_another_account(): void
    {
        $user = $this->createUser();
        $this->createUser(['email' => 'taken@example.com', 'phone' => '+998905555555']);

        $this->actingAs($user)
            ->put(route('profile.email.update'), ['email' => 'taken@example.com', 'current_password' => 'password123'])
            ->assertSessionHasErrorsIn('emailChange', 'email');
        $this->assertCount(0, $this->sentMails());
    }

    // ─────────────────────────────────────────── 2FA sozlash

    public function test_user_enables_email_two_factor_with_code(): void
    {
        $user = $this->createUser(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->post(route('profile.two-factor.start'), ['method' => 'email', 'current_password' => 'password123'])
            ->assertSessionHasNoErrors();
        $this->assertFalse((bool) $user->fresh()->two_factor_enabled);

        $this->setEmailCode('test@example.com', SecurityCodeService::PURPOSE_TWO_FACTOR_SETUP, '112358');
        $this->post(route('profile.two-factor.confirm'), ['code' => '112358'])->assertSessionHasNoErrors();

        $fresh = $user->fresh();
        $this->assertTrue((bool) $fresh->two_factor_enabled);
        $this->assertSame('email', $fresh->two_factor_method);
        $this->assertTrue(app(TwoFactorService::class)->isEnabled($fresh));
    }

    public function test_user_enables_telegram_two_factor_and_can_disable_it(): void
    {
        $user = $this->createUser(['telegram_chat_id' => 4242, 'two_factor_method' => 'none']);

        $this->actingAs($user)
            ->post(route('profile.two-factor.start'), ['method' => 'telegram', 'current_password' => 'password123'])
            ->assertSessionHasNoErrors();

        $this->post(route('profile.two-factor.confirm'), ['code' => '000000'])
            ->assertSessionHasErrorsIn('twoFactor', 'two_factor_code');

        $this->post(route('profile.two-factor.confirm'), ['code' => $this->codeFromTelegram()])->assertSessionHasNoErrors();
        $this->assertSame('telegram', $user->fresh()->two_factor_method);
        $this->assertTrue((bool) $user->fresh()->two_factor_enabled);

        $this->post(route('profile.two-factor.disable'), ['current_password' => 'wrong'])
            ->assertSessionHasErrorsIn('twoFactor', 'current_password');
        $this->assertTrue((bool) $user->fresh()->two_factor_enabled);

        $this->post(route('profile.two-factor.disable'), ['current_password' => 'password123'])->assertSessionHasNoErrors();
        $this->assertFalse(app(TwoFactorService::class)->isEnabled($user->fresh()));
    }

    public function test_email_two_factor_requires_verified_email(): void
    {
        $user = $this->createUser(['email_verified_at' => null]);

        $this->actingAs($user)
            ->post(route('profile.two-factor.start'), ['method' => 'email', 'current_password' => 'password123'])
            ->assertSessionHasErrorsIn('twoFactor', 'two_factor');
        $this->assertCount(0, $this->sentMails());
    }

    public function test_admin_cannot_disable_two_factor(): void
    {
        $admin = $this->createUser([
            'role_id' => Role::query()->where('name', Role::NAME_ADMIN)->value('id'),
            'telegram_chat_id' => 1010,
            'two_factor_enabled' => true,
            'two_factor_method' => 'telegram',
        ]);

        $this->actingAs($admin)
            ->post(route('profile.two-factor.disable'), ['current_password' => 'password123'])
            ->assertSessionHasErrorsIn('twoFactor', 'two_factor');
        $this->assertTrue(app(TwoFactorService::class)->isEnabled($admin->fresh()));
    }

    public function test_security_panel_renders_email_and_two_factor_cards(): void
    {
        $user = $this->createUser(['email_verified_at' => now(), 'telegram_chat_id' => 321]);

        $this->actingAs($user)
            ->get(route('profile.show', ['panel' => 'security']))
            ->assertOk()
            ->assertSee('profile-security-email-card', false)
            ->assertSee('profile-two-factor-card', false)
            ->assertSee(route('profile.two-factor.start'), false)
            ->assertSee(route('profile.email.update'), false);
    }

    // ─────────────────────────────────────────── yordamchilar

    private function createUser(array $overrides = []): User
    {
        // email_verified_at va two_factor_* $fillable da yo‘q — test uchun to‘g‘ridan-to‘g‘ri yozamiz.
        return User::unguarded(fn () => User::query()->create(array_merge([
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
        ], $overrides)));
    }

    private function loginWithEmailCode(string $email)
    {
        $this->post(route('login.email-code.send'), ['email' => $email])
            ->assertRedirect(route('login.email-code.verify.form'));
        $this->setEmailCode($email, OneTimeCode::PURPOSE_LOGIN, '654321');

        return $this->post(route('login.email-code.verify'), ['code' => '654321']);
    }

    private function setEmailCode(string $email, string $purpose, string $code): void
    {
        $updated = OneTimeCode::query()->where('email', $email)->where('purpose', $purpose)->update(['code_hash' => Hash::make($code)]);
        $this->assertSame(1, $updated, "{$purpose} kodi {$email} uchun yaratilmagan.");
    }

    private function codeFromTelegram(): string
    {
        $last = end($this->telegramMessages);
        $this->assertNotFalse($last, 'Telegramga xabar yuborilmagan.');
        $this->assertMatchesRegularExpression('/<code>(\d{6})<\/code>/', $last['text']);
        preg_match('/<code>(\d{6})<\/code>/', $last['text'], $m);

        return $m[1];
    }

    /** @return list<\Symfony\Component\Mailer\SentMessage> */
    private function sentMails(): array
    {
        return array_values(Mail::mailer('array')->getSymfonyTransport()->messages()->all());
    }
}

<?php

namespace Tests\Feature;

use App\Http\Middleware\VerifyCsrfToken;
use App\Models\TelegramVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use ReflectionClass;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_security_headers_include_csp_and_permissions_policy(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy');
        $response->assertHeader('Content-Security-Policy');
        $this->assertStringContainsString("object-src 'none'", (string) $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString("frame-ancestors 'self'", (string) $response->headers->get('Content-Security-Policy'));
        $this->assertStringContainsString('microphone=(self)', (string) $response->headers->get('Permissions-Policy'));
    }

    public function test_login_verify_routes_are_not_excluded_from_csrf(): void
    {
        $ref = new ReflectionClass(VerifyCsrfToken::class);
        $prop = $ref->getProperty('except');
        $prop->setAccessible(true);
        $except = $prop->getValue($ref->newInstanceWithoutConstructor());

        $this->assertNotContains('login/verify', $except);
        $this->assertNotContains('login/verify/*', $except);
    }

    public function test_sensitive_profile_and_telegram_routes_have_rate_limiting(): void
    {
        $routeNames = [
            'profile.phone.request',
            'profile.phone.verify',
            'profile.phone.resend',
            'profile.password.confirm',
            'profile.password.update',
            'profile.family.generate-code',
            'profile.family.link',
            'telegram.complete',
            'telegram.webhook',
            'cron.backup',
            'cron.tick',
            'cron.migrate',
        ];

        foreach ($routeNames as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, "Route {$name} must exist");
            $middlewares = $route->gatherMiddleware();
            $hasThrottle = collect($middlewares)->contains(fn (string $m) => str_starts_with($m, 'throttle:'));
            $this->assertTrue($hasThrottle, "Route {$name} must enforce throttle middleware");
        }
    }

    public function test_expired_telegram_verification_cannot_complete_login(): void
    {
        $user = User::factory()->create();

        $verification = TelegramVerification::create([
            'token' => str_repeat('a', 48),
            'purpose' => TelegramVerification::PURPOSE_LOGIN,
            'status' => TelegramVerification::STATUS_VERIFIED,
            'user_id' => $user->id,
            'email' => $user->email,
            'phone' => $user->phone ?: '+998901234567',
            'telegram_chat_id' => 123456789,
            'expires_at' => now()->subMinute(),
        ]);

        $response = $this->get(route('telegram.complete', $verification->token));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertSame(TelegramVerification::STATUS_EXPIRED, $verification->fresh()->status);
    }
}

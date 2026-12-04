<?php

namespace App\Services\Security;

use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

/**
 * Ikki bosqichli himoya (2FA).
 *
 * Usullar: Telegram (bot orqali kod) yoki Email (Resend orqali kod).
 * Sozlamaga hech tegmagan foydalanuvchi (two_factor_method = null) Telegrami ulangan bo'lsa,
 * 2FA Telegram orqali yoqiq hisoblanadi — saytdagi avvalgi xatti-harakat saqlanadi.
 *
 * Ikkinchi bosqich birinchi bosqichdan boshqa kanal bo'lsagina so'raladi:
 * masalan, email kodi bilan kirgan va 2FA usuli email bo'lgan foydalanuvchidan qayta email kodi so'ralmaydi.
 */
class TwoFactorService
{
    public const METHOD_TELEGRAM = 'telegram';
    public const METHOD_EMAIL = 'email';
    public const METHOD_NONE = 'none';

    public const SESSION_KEY = 'login_verification';
    public const DEVICE_COOKIE = 'tfa_device';
    public const DEVICE_DAYS = 30;
    public const CODE_MINUTES = 5;
    public const MAX_ATTEMPTS = 5;
    public const RESEND_SECONDS = 60;

    public function __construct(
        private readonly SecurityCodeService $codes,
        private readonly TelegramService $telegram,
    ) {
    }

    public function isEnabled(User $user): bool
    {
        $method = $user->two_factor_method;

        if ($method === null || $method === '') {
            return (bool) $user->telegram_chat_id;
        }

        return (bool) $user->two_factor_enabled && in_array($method, [self::METHOD_TELEGRAM, self::METHOD_EMAIL], true);
    }

    public function configuredMethod(User $user): ?string
    {
        if (! $this->isEnabled($user)) {
            return null;
        }

        return $user->two_factor_method ?: self::METHOD_TELEGRAM;
    }

    public function channelAvailable(User $user, string $method): bool
    {
        return match ($method) {
            self::METHOD_TELEGRAM => (bool) $user->telegram_chat_id && trim((string) config('telegram.bot_token', '')) !== '',
            self::METHOD_EMAIL => filled($user->email) && $user->email_verified_at !== null && $this->codes->mailReady(),
            default => false,
        };
    }

    /** Sozlangan usul ishlamasa (masalan, Telegram uzilgan) — ikkinchisiga o'tadi; ikkalasi ham bo'lmasa null. */
    public function effectiveMethod(User $user): ?string
    {
        $method = $this->configuredMethod($user);
        if ($method === null) {
            return null;
        }

        if ($this->channelAvailable($user, $method)) {
            return $method;
        }

        $fallback = $method === self::METHOD_TELEGRAM ? self::METHOD_EMAIL : self::METHOD_TELEGRAM;

        return $this->channelAvailable($user, $fallback) ? $fallback : null;
    }

    /**
     * @param  string  $primary  birinchi bosqich: password | google | email | telegram
     */
    public function needsChallenge(Request $request, User $user, string $primary): bool
    {
        $method = $this->effectiveMethod($user);

        return $method !== null && $method !== $primary && ! $this->isTrustedDevice($request, $user);
    }

    /**
     * Ikkinchi bosqich kodini yuboradi va sessiyaga yozadi.
     *
     * @return array{ok: bool, message: string}
     */
    public function startChallenge(Request $request, User $user, bool $remember): array
    {
        $method = $this->effectiveMethod($user) ?? self::METHOD_TELEGRAM;

        $request->session()->put(self::SESSION_KEY, [
            'user_id' => $user->id,
            'method' => $method,
            'remember' => $remember,
            'expires_at' => now()->addMinutes(self::CODE_MINUTES)->timestamp,
            'attempts' => 0,
            'sent_at' => 0,
        ]);

        return $this->sendCode($request, $user);
    }

    /** @return array{ok: bool, message: string} */
    public function sendCode(Request $request, User $user): array
    {
        $state = (array) $request->session()->get(self::SESSION_KEY, []);
        $method = (string) ($state['method'] ?? self::METHOD_TELEGRAM);

        if ($method === self::METHOD_EMAIL) {
            $result = $this->codes->send((string) $user->email, SecurityCodeService::PURPOSE_TWO_FACTOR, ['user_id' => $user->id]);
            if ($result['ok']) {
                $state['expires_at'] = now()->addMinutes(SecurityCodeService::TTL_MINUTES)->timestamp;
                $state['sent_at'] = now()->timestamp;
                $state['attempts'] = 0;
                $request->session()->put(self::SESSION_KEY, $state);
            }

            return $result;
        }

        $wait = self::RESEND_SECONDS - (now()->timestamp - (int) ($state['sent_at'] ?? 0));
        if ($wait > 0) {
            return ['ok' => false, 'message' => "Kod yaqinda yuborilgan. {$wait} soniyadan keyin qayta urinib ko‘ring."];
        }

        $code = (string) random_int(100000, 999999);
        $state['code_hash'] = $this->hashCode($code, (int) $user->id);
        $state['expires_at'] = now()->addMinutes(self::CODE_MINUTES)->timestamp;
        $state['sent_at'] = now()->timestamp;
        $state['attempts'] = 0;
        $request->session()->put(self::SESSION_KEY, $state);

        $text = "🔐 <b>Tizimga kirish tasdiqlash kodi</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            .'👤 <b>Foydalanuvchi:</b> '.htmlspecialchars((string) $user->name)."\n"
            .'⏰ <b>Sana:</b> '.now('Asia/Tashkent')->format('d.m.Y H:i')."\n"
            .'🌐 <b>IP:</b> '.htmlspecialchars((string) $request->ip())."\n\n"
            ."🔑 <b>Tasdiqlash kodi:</b>\n<code>{$code}</code>\n\n"
            ."━━━━━━━━━━━━━━━━━━━━\n"
            .'⚠️ Kod '.self::CODE_MINUTES." daqiqa amal qiladi. Kodni hech kimga bermang.\n"
            .'Agar bu siz bo‘lmasangiz — darhol parolingizni almashtiring.';

        $this->telegram->sendMessage((int) $user->telegram_chat_id, $text);

        return ['ok' => true, 'message' => 'Telegramga tasdiqlash kodi yuborildi.'];
    }

    /**
     * @return array{ok: bool, message: string, user: ?User, remember: bool, expired: bool}
     */
    public function verify(Request $request, string $code): array
    {
        $state = (array) $request->session()->get(self::SESSION_KEY, []);
        $user = isset($state['user_id']) ? User::query()->find($state['user_id']) : null;
        $fail = fn (string $message, bool $expired = false) => ['ok' => false, 'message' => $message, 'user' => null, 'remember' => false, 'expired' => $expired];

        if (! $user) {
            $request->session()->forget(self::SESSION_KEY);

            return $fail('Sessiya muddati tugagan. Qayta kiring.', true);
        }

        if (now()->timestamp > (int) ($state['expires_at'] ?? 0)) {
            $request->session()->forget(self::SESSION_KEY);

            return $fail('Tasdiqlash kodi muddati tugagan. Qayta kiring.', true);
        }

        if (($state['method'] ?? null) === self::METHOD_EMAIL) {
            $result = $this->codes->verify((string) $user->email, SecurityCodeService::PURPOSE_TWO_FACTOR, $code);
            if (! $result['ok']) {
                return $fail($result['message']);
            }
        } else {
            $attempts = (int) ($state['attempts'] ?? 0);
            if ($attempts >= self::MAX_ATTEMPTS) {
                $request->session()->forget(self::SESSION_KEY);

                return $fail('Juda ko‘p noto‘g‘ri urinish. Qaytadan kiring.', true);
            }

            if (! hash_equals((string) ($state['code_hash'] ?? ''), $this->hashCode($code, (int) $user->id))) {
                $state['attempts'] = $attempts + 1;
                $request->session()->put(self::SESSION_KEY, $state);
                $left = self::MAX_ATTEMPTS - $state['attempts'];

                return $fail("Kod noto‘g‘ri. Yana {$left} ta urinish qoldi.");
            }
        }

        $request->session()->forget(self::SESSION_KEY);

        return ['ok' => true, 'message' => 'Tasdiqlandi.', 'user' => $user, 'remember' => (bool) ($state['remember'] ?? true), 'expired' => false];
    }

    /** @return array{method: ?string, destination: ?string} sahifada ko'rsatish uchun */
    public function pendingInfo(Request $request): array
    {
        $state = (array) $request->session()->get(self::SESSION_KEY, []);
        $user = isset($state['user_id']) ? User::query()->find($state['user_id']) : null;
        $method = $state['method'] ?? null;

        return [
            'method' => $method,
            'destination' => $user && $method === self::METHOD_EMAIL ? SecurityCodeService::maskEmail((string) $user->email) : null,
        ];
    }

    // ───────────────────────────────────── ishonchli qurilmalar

    public function isTrustedDevice(Request $request, User $user): bool
    {
        $value = (string) $request->cookie(self::DEVICE_COOKIE, '');
        $parts = explode('|', $value);
        if (count($parts) !== 3 || (int) $parts[0] !== (int) $user->id || (int) $parts[1] < now()->timestamp || ! $user->two_factor_trust_token) {
            return false;
        }

        return hash_equals($this->deviceSignature((int) $parts[0], (int) $parts[1], (string) $user->two_factor_trust_token), $parts[2]);
    }

    public function trustDevice(User $user): void
    {
        if (! $user->two_factor_trust_token) {
            $user->forceFill(['two_factor_trust_token' => Str::random(40)])->save();
        }

        $expires = now()->addDays(self::DEVICE_DAYS)->timestamp;
        $value = $user->id.'|'.$expires.'|'.$this->deviceSignature((int) $user->id, $expires, (string) $user->two_factor_trust_token);

        Cookie::queue(Cookie::make(self::DEVICE_COOKIE, $value, self::DEVICE_DAYS * 24 * 60, null, null, null, true, false, 'lax'));
    }

    /** Barcha eslab qolingan qurilmalarni bekor qiladi (parol yoki 2FA o'zgarganda ham chaqiriladi). */
    public function forgetDevices(User $user): void
    {
        $user->forceFill(['two_factor_trust_token' => Str::random(40)])->save();
    }

    // ───────────────────────────────────── sozlash

    public function enable(User $user, string $method): void
    {
        $user->forceFill([
            'two_factor_enabled' => true,
            'two_factor_method' => $method,
            'two_factor_enabled_at' => now(),
        ])->save();
        $this->forgetDevices($user);
    }

    public function disable(User $user): void
    {
        $user->forceFill([
            'two_factor_enabled' => false,
            'two_factor_method' => self::METHOD_NONE,
            'two_factor_enabled_at' => null,
        ])->save();
        $this->forgetDevices($user);
    }

    /** Admin va super admin uchun 2FA o'chirib bo'lmaydi. */
    public function canDisable(User $user): bool
    {
        return ! $user->isAdmin();
    }

    private function hashCode(string $code, int $userId): string
    {
        return hash_hmac('sha256', $userId.'|'.$code, (string) config('app.key'));
    }

    private function deviceSignature(int $userId, int $expires, string $token): string
    {
        return hash_hmac('sha256', $userId.'|'.$expires.'|'.$token, (string) config('app.key'));
    }
}

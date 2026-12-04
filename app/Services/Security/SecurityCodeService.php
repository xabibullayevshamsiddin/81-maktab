<?php

namespace App\Services\Security;

use App\Models\OneTimeCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

/**
 * Emailga yuboriladigan 6 xonali xavfsizlik kodlari (email o'zgartirish, 2FA).
 *
 * - Kod bazada faqat xesh holida saqlanadi, 10 daqiqa amal qiladi.
 * - Qayta yuborish: 60 soniyada bir marta.
 * - Tekshirish: 10 daqiqada ko'pi bilan 5 ta noto'g'ri urinish, keyin vaqtincha bloklanadi.
 */
class SecurityCodeService
{
    public const PURPOSE_EMAIL_CHANGE = OneTimeCode::PURPOSE_EMAIL_CHANGE;
    public const PURPOSE_TWO_FACTOR = 'two_factor';
    public const PURPOSE_TWO_FACTOR_SETUP = 'two_factor_setup';

    public const TTL_MINUTES = 10;
    public const RESEND_SECONDS = 60;
    public const MAX_ATTEMPTS = 5;

    public function mailReady(): bool
    {
        if (! (bool) config('mail.enabled', true) || ! (bool) config('mail.code_delivery_enabled', false)) {
            return false;
        }

        return match ((string) config('mail.default', 'smtp')) {
            'resend' => str_starts_with(trim((string) (config('resend.api_key') ?? config('services.resend.key') ?? '')), 're_'),
            'smtp' => filled(config('mail.mailers.smtp.host')),
            'log', 'array' => app()->environment(['local', 'testing']),
            default => true,
        };
    }

    public function secondsUntilResend(string $email, string $purpose): int
    {
        return RateLimiter::tooManyAttempts($this->sendKey($email, $purpose), 1)
            ? RateLimiter::availableIn($this->sendKey($email, $purpose))
            : 0;
    }

    /**
     * Kod yaratib emailga yuboradi.
     *
     * @return array{ok: bool, message: string}
     */
    public function send(string $email, string $purpose, array $meta = []): array
    {
        $email = strtolower(trim($email));

        if (! $this->mailReady()) {
            return ['ok' => false, 'message' => 'Email yuborish hozircha sozlanmagan. Keyinroq urinib ko‘ring.'];
        }

        if (($wait = $this->secondsUntilResend($email, $purpose)) > 0) {
            return ['ok' => false, 'message' => "Kod yaqinda yuborilgan. {$wait} soniyadan keyin qayta urinib ko‘ring."];
        }

        $code = (string) random_int(100000, 999999);

        OneTimeCode::query()->where('email', $email)->where('purpose', $purpose)->delete();
        OneTimeCode::query()->create([
            'email' => $email,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(self::TTL_MINUTES),
            'meta' => $meta,
        ]);

        [$subject, $title, $description] = $this->copy($purpose);

        try {
            Mail::html($this->codeHtml($title, $description, $code), static function ($message) use ($email, $subject): void {
                $message->to($email)->subject($subject);
            });
        } catch (\Throwable $e) {
            OneTimeCode::query()->where('email', $email)->where('purpose', $purpose)->delete();
            Log::error('security_code.send_failed', ['purpose' => $purpose, 'error' => $e->getMessage()]);

            return ['ok' => false, 'message' => 'Emailga kod yuborib bo‘lmadi. Birozdan keyin qayta urinib ko‘ring.'];
        }

        RateLimiter::hit($this->sendKey($email, $purpose), self::RESEND_SECONDS);
        RateLimiter::clear($this->verifyKey($email, $purpose));

        return ['ok' => true, 'message' => 'Tasdiqlash kodi '.self::maskEmail($email).' manziliga yuborildi.'];
    }

    /**
     * @return array{ok: bool, message: string, meta: array<string, mixed>}
     */
    public function verify(string $email, string $purpose, string $code): array
    {
        $email = strtolower(trim($email));
        $verifyKey = $this->verifyKey($email, $purpose);

        if (RateLimiter::tooManyAttempts($verifyKey, self::MAX_ATTEMPTS)) {
            $minutes = (int) ceil(RateLimiter::availableIn($verifyKey) / 60);

            return ['ok' => false, 'message' => "Juda ko‘p noto‘g‘ri urinish. {$minutes} daqiqadan keyin yangi kod so‘rang.", 'meta' => []];
        }

        $record = OneTimeCode::query()->where('email', $email)->where('purpose', $purpose)->latest('id')->first();

        if (! $record || ! $record->expires_at || now()->greaterThan($record->expires_at)) {
            return ['ok' => false, 'message' => 'Kod muddati tugagan. Yangi kod so‘rang.', 'meta' => []];
        }

        if (! preg_match('/^\d{6}$/', $code) || ! Hash::check($code, $record->code_hash)) {
            RateLimiter::hit($verifyKey, self::TTL_MINUTES * 60);

            return ['ok' => false, 'message' => 'Kod noto‘g‘ri.', 'meta' => []];
        }

        $meta = (array) ($record->meta ?? []);
        $record->delete();
        RateLimiter::clear($verifyKey);

        return ['ok' => true, 'message' => 'Tasdiqlandi.', 'meta' => $meta];
    }

    /** Xavfsizlik ogohlantirishi (kod emas): email o'zgardi, 2FA o'chirildi va h.k. */
    public function notice(string $email, string $subject, string $title, string $body): void
    {
        if (! $this->mailReady() || ! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return;
        }

        try {
            Mail::html($this->noticeHtml($title, $body), static function ($message) use ($email, $subject): void {
                $message->to($email)->subject($subject);
            });
        } catch (\Throwable $e) {
            Log::warning('security_code.notice_failed', ['error' => $e->getMessage()]);
        }
    }

    public static function maskEmail(string $email): string
    {
        [$local, $domain] = array_pad(explode('@', $email, 2), 2, '');
        $visible = mb_substr($local, 0, min(2, mb_strlen($local)));

        return $visible.str_repeat('•', max(1, mb_strlen($local) - mb_strlen($visible))).'@'.$domain;
    }

    /** @return array{0: string, 1: string, 2: string} */
    private function copy(string $purpose): array
    {
        return match ($purpose) {
            self::PURPOSE_EMAIL_CHANGE => [
                '81-IDUM — Yangi email manzilini tasdiqlang',
                'Email manzilini tasdiqlang',
                'Profilingizga shu email manzilini ulash uchun quyidagi 6 xonali kodni kiriting.',
            ],
            self::PURPOSE_TWO_FACTOR_SETUP => [
                '81-IDUM — Ikki bosqichli himoyani yoqish',
                'Ikki bosqichli himoyani yoqish',
                'Kirishda emailga kod yuborilishini yoqish uchun quyidagi 6 xonali kodni kiriting.',
            ],
            default => [
                '81-IDUM — Kirish tasdiqlash kodi',
                'Tizimga kirishni tasdiqlang',
                'Akkauntingizga kirish uchun ikkinchi bosqich: quyidagi 6 xonali kodni kiriting.',
            ],
        };
    }

    private function layout(string $title, string $inner): string
    {
        return '
            <div style="background:#f3f6fb;padding:24px 12px;font-family:Arial,sans-serif;">
              <div style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;">
                <div style="background:linear-gradient(135deg,#0ea5e9,#2563eb);padding:18px 20px;color:#fff;">
                  <h1 style="margin:0;font-size:20px;line-height:1.3;">81-IDUM</h1>
                  <p style="margin:6px 0 0;font-size:13px;opacity:.95;">Akkaunt xavfsizligi</p>
                </div>
                <div style="padding:22px 20px;color:#111827;">
                  <h2 style="margin:0 0 10px;font-size:18px;">'.e($title).'</h2>
                  '.$inner.'
                  <p style="margin:18px 0 0;color:#6b7280;font-size:12px;line-height:1.6;">
                    Agar bu amalni siz bajarmagan bo‘lsangiz, darhol parolingizni o‘zgartiring va '.e(route('contact')).' orqali bizga yozing.
                  </p>
                </div>
              </div>
            </div>';
    }

    private function codeHtml(string $title, string $description, string $code): string
    {
        return $this->layout($title, '
            <p style="margin:0 0 16px;color:#4b5563;font-size:14px;line-height:1.6;">'.e($description).'</p>
            <div style="text-align:center;margin:18px 0 16px;">
              <span style="display:inline-block;letter-spacing:6px;font-weight:700;font-size:30px;padding:12px 18px;border-radius:10px;background:#eef2ff;color:#1d4ed8;">'.e($code).'</span>
            </div>
            <p style="margin:12px 0 0;color:#dc2626;font-size:13px;font-weight:600;">Kod '.self::TTL_MINUTES.' daqiqa amal qiladi. Uni hech kimga bermang.</p>');
    }

    private function noticeHtml(string $title, string $body): string
    {
        return $this->layout($title, '<p style="margin:0;color:#374151;font-size:14px;line-height:1.7;">'.nl2br(e($body)).'</p>');
    }

    private function sendKey(string $email, string $purpose): string
    {
        return 'security-code:send:'.$purpose.':'.sha1($email);
    }

    private function verifyKey(string $email, string $purpose): string
    {
        return 'security-code:verify:'.$purpose.':'.sha1($email);
    }
}

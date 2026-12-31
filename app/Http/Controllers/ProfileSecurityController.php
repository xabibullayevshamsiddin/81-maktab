<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserActivity;
use App\Services\Security\SecurityCodeService;
use App\Services\Security\TwoFactorService;
use App\Services\TelegramService;
use App\Services\UserActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Profil → Xavfsizlik: email manzilini tasdiq bilan o'zgartirish va ikki bosqichli himoya (2FA).
 *
 * Email faqat shu yerdan o'zgaradi: joriy parol + yangi manzilga yuborilgan kod.
 * O'zgargach eski manzilga va Telegramga ogohlantirish yuboriladi.
 */
class ProfileSecurityController extends Controller
{
    private const EMAIL_SESSION = 'security_email_change';
    private const SETUP_SESSION = 'security_two_factor_setup';

    public function __construct(
        private readonly SecurityCodeService $codes,
        private readonly TwoFactorService $twoFactor,
        private readonly TelegramService $telegram,
    ) {
    }

    // ─────────────────────────────────────────────── email

    public function requestEmailChange(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validateWithBag('emailChange', [
            'email' => ['required', 'email:rfc', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['bail', 'required', 'string', 'current_password'],
        ], [
            'email.required' => 'Yangi email manzilini kiriting.',
            'email.email' => 'To‘g‘ri email manzil kiriting.',
            'email.unique' => 'Bu email boshqa akkauntga ulangan.',
            'current_password.required' => 'Joriy parolingizni kiriting.',
            'current_password.current_password' => 'Joriy parol noto‘g‘ri.',
        ]);

        $email = strtolower(trim($validated['email']));
        if ($email === strtolower((string) $user->email)) {
            return $this->back()->withErrors(['email' => 'Yangi email joriy manzildan farq qilishi kerak.'], 'emailChange');
        }

        $result = $this->codes->send($email, SecurityCodeService::PURPOSE_EMAIL_CHANGE, ['user_id' => $user->id]);
        if (! $result['ok']) {
            return $this->back()->withErrors(['email' => $result['message']], 'emailChange')->withInput($request->only('email'));
        }

        $request->session()->put(self::EMAIL_SESSION, ['email' => $email, 'expires_at' => now()->addMinutes(SecurityCodeService::TTL_MINUTES)->timestamp]);

        return $this->back()->with('success', $result['message']);
    }

    public function confirmEmailChange(Request $request): RedirectResponse
    {
        $request->validateWithBag('emailChange', ['code' => ['required', 'digits:6']], ['code.required' => 'Kodni kiriting.', 'code.digits' => 'Kod 6 xonali bo‘lishi kerak.']);

        $user = $request->user();
        $pending = $request->session()->get(self::EMAIL_SESSION);
        if (! $pending || now()->timestamp > (int) ($pending['expires_at'] ?? 0)) {
            $request->session()->forget(self::EMAIL_SESSION);

            return $this->back()->withErrors(['email' => 'So‘rov muddati tugagan. Qaytadan boshlang.'], 'emailChange');
        }

        $result = $this->codes->verify($pending['email'], SecurityCodeService::PURPOSE_EMAIL_CHANGE, (string) $request->input('code'));
        if (! $result['ok'] || (int) ($result['meta']['user_id'] ?? 0) !== (int) $user->id) {
            return $this->back()->withErrors(['email_code' => $result['ok'] ? 'Kod bu akkauntga tegishli emas.' : $result['message']], 'emailChange');
        }

        if (User::query()->whereKeyNot($user->id)->whereRaw('LOWER(email) = ?', [$pending['email']])->exists()) {
            $request->session()->forget(self::EMAIL_SESSION);

            return $this->back()->withErrors(['email' => 'Bu email boshqa akkauntga ulangan.'], 'emailChange');
        }

        $oldEmail = (string) $user->email;
        $user->forceFill(['email' => $pending['email'], 'email_verified_at' => now()])->save();
        $request->session()->forget(self::EMAIL_SESSION);

        UserActivityLogger::log($user, UserActivity::TYPE_EMAIL_CHANGED, 'Email manzili o‘zgartirildi (kod bilan tasdiqlandi)', ['old_email' => $oldEmail], ['new_email' => $pending['email']]);

        if ($oldEmail !== '') {
            $this->codes->notice(
                $oldEmail,
                '81-IDUM — Email manzilingiz o‘zgartirildi',
                'Email manzili o‘zgartirildi',
                "Akkauntingiz emaili {$oldEmail} dan ".SecurityCodeService::maskEmail($pending['email'])." ga o‘zgartirildi.\nVaqt: ".now('Asia/Tashkent')->format('d.m.Y H:i').', IP: '.$request->ip()
            );
        }
        $this->telegramNotice($user, "📧 <b>Email manzilingiz o‘zgartirildi</b>\nYangi manzil: ".e(SecurityCodeService::maskEmail($pending['email'])));

        return $this->back()->with('success', 'Email manzili tasdiqlandi va yangilandi.');
    }

    public function cancelEmailChange(Request $request): RedirectResponse
    {
        $request->session()->forget(self::EMAIL_SESSION);

        return $this->back()->with('success', 'Email o‘zgartirish bekor qilindi.');
    }

    // ─────────────────────────────────────────────── 2FA

    public function startTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validateWithBag('twoFactor', [
            'method' => ['required', Rule::in([TwoFactorService::METHOD_TELEGRAM, TwoFactorService::METHOD_EMAIL])],
            'current_password' => ['bail', 'required', 'string', 'current_password'],
        ], [
            'current_password.required' => 'Joriy parolingizni kiriting.',
            'current_password.current_password' => 'Joriy parol noto‘g‘ri.',
        ]);

        $method = $validated['method'];
        if (! $this->twoFactor->channelAvailable($user, $method)) {
            return $this->back()->withErrors(['two_factor' => $method === TwoFactorService::METHOD_EMAIL
                ? 'Avval email manzilingizni qo‘shing va tasdiqlang.'
                : 'Avval Telegram akkauntingizni ulang.'], 'twoFactor');
        }

        if ($method === TwoFactorService::METHOD_EMAIL) {
            $result = $this->codes->send((string) $user->email, SecurityCodeService::PURPOSE_TWO_FACTOR_SETUP, ['user_id' => $user->id]);
            if (! $result['ok']) {
                return $this->back()->withErrors(['two_factor' => $result['message']], 'twoFactor');
            }
            $request->session()->put(self::SETUP_SESSION, ['method' => $method, 'expires_at' => now()->addMinutes(SecurityCodeService::TTL_MINUTES)->timestamp]);

            return $this->back()->with('success', $result['message']);
        }

        $code = (string) random_int(100000, 999999);
        $request->session()->put(self::SETUP_SESSION, [
            'method' => $method,
            'code_hash' => hash_hmac('sha256', $user->id.'|'.$code, (string) config('app.key')),
            'attempts' => 0,
            'expires_at' => now()->addMinutes(SecurityCodeService::TTL_MINUTES)->timestamp,
        ]);
        $this->telegram->sendMessage((int) $user->telegram_chat_id, "🛡 <b>Ikki bosqichli himoyani yoqish</b>\n\nTasdiqlash kodi: <code>{$code}</code>\n\nKod ".SecurityCodeService::TTL_MINUTES.' daqiqa amal qiladi. Uni hech kimga bermang.');

        return $this->back()->with('success', 'Telegramga tasdiqlash kodi yuborildi.');
    }

    public function confirmTwoFactor(Request $request): RedirectResponse
    {
        $request->validateWithBag('twoFactor', ['code' => ['required', 'digits:6']], ['code.required' => 'Kodni kiriting.', 'code.digits' => 'Kod 6 xonali bo‘lishi kerak.']);

        $user = $request->user();
        $setup = $request->session()->get(self::SETUP_SESSION);
        if (! $setup || now()->timestamp > (int) ($setup['expires_at'] ?? 0)) {
            $request->session()->forget(self::SETUP_SESSION);

            return $this->back()->withErrors(['two_factor' => 'So‘rov muddati tugagan. Qaytadan boshlang.'], 'twoFactor');
        }

        $code = (string) $request->input('code');
        if ($setup['method'] === TwoFactorService::METHOD_EMAIL) {
            $result = $this->codes->verify((string) $user->email, SecurityCodeService::PURPOSE_TWO_FACTOR_SETUP, $code);
            if (! $result['ok']) {
                return $this->back()->withErrors(['two_factor_code' => $result['message']], 'twoFactor');
            }
        } else {
            $attempts = (int) ($setup['attempts'] ?? 0);
            if ($attempts >= TwoFactorService::MAX_ATTEMPTS) {
                $request->session()->forget(self::SETUP_SESSION);

                return $this->back()->withErrors(['two_factor' => 'Juda ko‘p noto‘g‘ri urinish. Qaytadan boshlang.'], 'twoFactor');
            }
            if (! hash_equals((string) $setup['code_hash'], hash_hmac('sha256', $user->id.'|'.$code, (string) config('app.key')))) {
                $setup['attempts'] = $attempts + 1;
                $request->session()->put(self::SETUP_SESSION, $setup);

                return $this->back()->withErrors(['two_factor_code' => 'Kod noto‘g‘ri.'], 'twoFactor');
            }
        }

        $request->session()->forget(self::SETUP_SESSION);
        $this->twoFactor->enable($user, $setup['method']);

        $label = $setup['method'] === TwoFactorService::METHOD_EMAIL ? 'email' : 'Telegram';
        $this->securityNotice($user, $request, 'Ikki bosqichli himoya yoqildi', "Endi tizimga kirishda {$label} orqali tasdiqlash kodi so‘raladi.");

        return $this->back()->with('success', "Ikki bosqichli himoya yoqildi ({$label}).");
    }

    public function cancelTwoFactorSetup(Request $request): RedirectResponse
    {
        $request->session()->forget(self::SETUP_SESSION);

        return $this->back();
    }

    public function disableTwoFactor(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validateWithBag('twoFactor', ['current_password' => ['bail', 'required', 'string', 'current_password']], [
            'current_password.required' => 'Joriy parolingizni kiriting.',
            'current_password.current_password' => 'Joriy parol noto‘g‘ri.',
        ]);

        if (! $this->twoFactor->canDisable($user)) {
            return $this->back()->withErrors(['two_factor' => 'Adminlar uchun ikki bosqichli himoya majburiy — uni o‘chirib bo‘lmaydi.'], 'twoFactor');
        }

        $this->twoFactor->disable($user);
        $this->securityNotice($user, $request, 'Ikki bosqichli himoya o‘chirildi', 'Endi tizimga faqat parol bilan kiriladi. Agar buni siz qilmagan bo‘lsangiz, darhol parolingizni o‘zgartiring.');

        return $this->back()->with('success', 'Ikki bosqichli himoya o‘chirildi.');
    }

    public function forgetDevices(Request $request): RedirectResponse
    {
        $this->twoFactor->forgetDevices($request->user());

        return $this->back()->with('success', 'Barcha eslab qolingan qurilmalar unutildi. Keyingi kirishda kod so‘raladi.');
    }

    // ─────────────────────────────────────────────── yordamchilar

    private function back(): RedirectResponse
    {
        return redirect()->route('profile.show', ['panel' => 'security'])->withFragment('security');
    }

    private function securityNotice(User $user, Request $request, string $title, string $body): void
    {
        $details = $body."\nVaqt: ".now('Asia/Tashkent')->format('d.m.Y H:i').', IP: '.$request->ip();

        if ($user->email && $user->email_verified_at) {
            $this->codes->notice((string) $user->email, '81-IDUM — '.$title, $title, $details);
        }
        $this->telegramNotice($user, '🛡 <b>'.e($title)."</b>\n".e($body));
    }

    private function telegramNotice(User $user, string $html): void
    {
        if ($user->telegram_chat_id && trim((string) config('telegram.bot_token', '')) !== '') {
            try {
                $this->telegram->sendMessage((int) $user->telegram_chat_id, $html);
            } catch (\Throwable) {
                // Ogohlantirish yuborilmasa ham amal bajarilgan bo'ladi.
            }
        }
    }
}

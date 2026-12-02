<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\OneTimeCode;
use App\Models\SchoolClass;
use App\Models\TelegramVerification;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * AuthController — Tizimga kirish, ro'yxatdan o'tish, parolni tiklash.
 *
 * Qo'llab-quvvatlanadigan usullar:
 * 1. Telefon raqami yoki Email + Parol
 * 2. Google OAuth 2.0
 * 3. Email (Gmail) 6 xonali bir martalik kod (OTP)
 * 4. Telegram bot orqali bir bosishda kirish / ro'yxatdan o'tish
 */
class AuthController extends Controller
{
    private const OTP_VERIFY_MAX_ATTEMPTS = 5;

    private const OTP_VERIFY_DECAY_SECONDS = 600;

    private const OTP_RESEND_COOLDOWN_SECONDS = 60;

    private const ONBOARDING_TTL_SECONDS = 1800; // 30 daqiqa

    public function login()
    {
        return view('login.login', [
            'googleConfigured' => $this->googleOAuthConfigured(),
            'emailOtpConfigured' => $this->mailDeliveryEnabled(),
            'telegramConfigured' => $this->telegramAuthConfigured(),
        ]);
    }

    public function showForgotPassword(Request $request)
    {
        $identifier = trim((string) ($request->query('identifier') ?? $request->query('email') ?? $request->query('phone') ?? ''));

        return view('login.forgot-password', [
            'phone' => $identifier,
            'identifier' => $identifier,
        ]);
    }

    public function authenticate(LoginRequest $request)
    {
        $credentials = $request->validated();
        $errorKey = $request->has('login') ? 'login' : 'phone';
        $identifier = trim((string) ($credentials['login'] ?? $credentials['phone'] ?? ''));
        $remember = $request->has('remember') ? $request->boolean('remember') : true;

        $user = $this->findUserByLoginIdentifier($identifier);

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()
                ->withErrors([
                    $errorKey => "Telefon raqami, email yoki parol noto'g'ri.",
                ])
                ->onlyInput($errorKey);
        }

        // Telegram chat_id bor — 2FA: Telegramga 6 xonali kod yuborish
        if ($user->telegram_chat_id) {
            $loginCode = (string) random_int(100000, 999999);

            $request->session()->put('login_verification', [
                'user_id' => $user->id,
                'code' => $loginCode,
                'remember' => $remember,
                'expires_at' => now()->addMinutes(5)->timestamp,
            ]);

            $telegram = app(TelegramService::class);
            $text = "🔐 <b>Tizimga kirish tasdiqlash kodi</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."👤 <b>Foydalanuvchi:</b> ".htmlspecialchars($user->name)."\n"
                ."⏰ <b>Sana:</b> ".now()->format('d.m.Y H:i')."\n\n"
                ."🔑 <b>Tasdiqlash kodi:</b>\n"
                ."<code>{$loginCode}</code>\n\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."⚠️ <b>Muhim!</b>\n"
                ."• Kod 5 daqiqa amal qiladi\n"
                ."• Kodni hech kimga bermang\n"
                ."• Agar siz bu so'rovni yubormagan bo'lsangiz, e'tiborsiz qoldiring";

            $telegram->sendMessage((int) $user->telegram_chat_id, $text);

            return redirect()->route('login.verify.form')
                ->with('success', 'Telegramga tasdiqlash kodi yuborildi.')
                ->with('toast_type', 'success');
        }

        // Telegram chat_id yo'q — to'g'ridan-to'g'ri kirishga ruxsat berish
        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('success', 'Tizimga muvaffaqiyatli kirdingiz.')
            ->with('toast_type', 'success');
    }

    /**
     * Login uchun 2FA tasdiqlash sahifasini ko'rsatish.
     */
    public function showLoginVerifyForm(Request $request)
    {
        $verification = $request->session()->get('login_verification');

        if (! $verification || ! isset($verification['user_id'])) {
            return redirect()->route('login')
                ->withErrors(['phone' => 'Sessiya muddati tugagan. Qayta kiring.'])
                ->with('toast_type', 'error');
        }

        if (now()->timestamp > ($verification['expires_at'] ?? 0)) {
            $request->session()->forget('login_verification');

            return redirect()->route('login')
                ->withErrors(['phone' => 'Tasdiqlash kodi muddati tugagan. Qayta kiring.'])
                ->with('toast_type', 'error');
        }

        return view('login.login-verify-code');
    }

    /**
     * Login uchun 2FA kodini tekshirish.
     */
    public function verifyLoginCode(Request $request)
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => 'Tasdiqlash kodini kiriting.',
            'code.digits' => 'Kod 6 xonali bo\'lishi kerak.',
        ]);

        $verification = $request->session()->get('login_verification');

        if (! $verification || ! isset($verification['user_id'])) {
            return redirect()->route('login')
                ->withErrors(['phone' => 'Sessiya muddati tugagan. Qayta kiring.'])
                ->with('toast_type', 'error');
        }

        if (now()->timestamp > ($verification['expires_at'] ?? 0)) {
            $request->session()->forget('login_verification');

            return redirect()->route('login')
                ->withErrors(['phone' => 'Tasdiqlash kodi muddati tugagan. Qayta kiring.'])
                ->with('toast_type', 'error');
        }

        if ($validated['code'] !== $verification['code']) {
            return back()
                ->withErrors(['code' => 'Kod noto\'g\'ri.'])
                ->onlyInput('code');
        }

        $user = User::find($verification['user_id']);
        if (! $user) {
            $request->session()->forget('login_verification');

            return redirect()->route('login')
                ->withErrors(['phone' => 'Foydalanuvchi topilmadi.'])
                ->with('toast_type', 'error');
        }

        $remember = (bool) ($verification['remember'] ?? true);
        $request->session()->forget('login_verification');

        Auth::login($user, $remember);
        $request->session()->regenerate();

        return redirect()->intended(route('home'))
            ->with('success', 'Tizimga muvaffaqiyatli kirdingiz.')
            ->with('toast_type', 'success');
    }

    /**
     * Login uchun 2FA kodini qayta yuborish.
     */
    public function resendLoginCode(Request $request)
    {
        $verification = $request->session()->get('login_verification');

        if (! $verification || ! isset($verification['user_id'])) {
            return redirect()->route('login')
                ->withErrors(['phone' => 'Sessiya muddati tugagan. Qayta kiring.'])
                ->with('toast_type', 'error');
        }

        $user = User::find($verification['user_id']);
        if (! $user || ! $user->telegram_chat_id) {
            return redirect()->route('login')
                ->withErrors(['phone' => 'Foydalanuvchi topilmadi.'])
                ->with('toast_type', 'error');
        }

        $loginCode = (string) random_int(100000, 999999);

        $request->session()->put('login_verification', [
            'user_id' => $user->id,
            'code' => $loginCode,
            'remember' => (bool) ($verification['remember'] ?? true),
            'expires_at' => now()->addMinutes(5)->timestamp,
        ]);

        $telegram = app(TelegramService::class);
        $text = "🔐 <b>Tizimga kirish tasdiqlash kodi (yangi)</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."👤 <b>Foydalanuvchi:</b> ".htmlspecialchars($user->name)."\n"
            ."⏰ <b>Sana:</b> ".now()->format('d.m.Y H:i')."\n\n"
            ."🔑 <b>Tasdiqlash kodi:</b>\n"
            ."<code>{$loginCode}</code>\n\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."⚠️ <b>Muhim!</b>\n"
            ."• Kod 5 daqiqa amal qiladi\n"
            ."• Kodni hech kimga bermang\n"
            ."• Agar siz bu so'rovni yubormagan bo'lsangiz, e'tiborsiz qoldiring";

        $telegram->sendMessage((int) $user->telegram_chat_id, $text);

        return back()
            ->with('success', 'Telegramga yangi tasdiqlash kodi yuborildi.')
            ->with('toast_type', 'success');
    }

    // =========================================================================
    // Google OAuth 2.0 orqali kirish / ro'yxatdan o'tish
    // =========================================================================

    public function redirectToGoogle(Request $request): RedirectResponse
    {
        if (! $this->googleOAuthConfigured()) {
            return redirect()->route('login')
                ->with('error', "Google orqali kirish hozircha yoqilmagan. Boshqa usuldan foydalaning.")
                ->with('toast_type', 'warning');
        }

        $state = Str::random(40);
        $request->session()->put('google_oauth_state', $state);

        $query = http_build_query([
            'client_id' => config('services.google.client_id'),
            'redirect_uri' => $this->googleRedirectUri(),
            'response_type' => 'code',
            'scope' => 'openid email profile',
            'state' => $state,
            'prompt' => 'select_account',
            'access_type' => 'online',
        ]);

        return redirect()->away('https://accounts.google.com/o/oauth2/v2/auth?'.$query);
    }

    public function handleGoogleCallback(Request $request): RedirectResponse
    {
        if (! $this->googleOAuthConfigured()) {
            return redirect()->route('login')
                ->with('error', "Google orqali kirish hozircha yoqilmagan.")
                ->with('toast_type', 'warning');
        }

        if ($request->filled('error')) {
            return redirect()->route('login')
                ->with('error', 'Google orqali kirish bekor qilindi.')
                ->with('toast_type', 'warning');
        }

        $expectedState = (string) $request->session()->pull('google_oauth_state', '');
        $providedState = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if ($expectedState === '' || $providedState === '' || ! hash_equals($expectedState, $providedState) || $code === '') {
            return redirect()->route('login')
                ->with('error', 'Google tasdiqlash sessiyasi yaroqsiz. Qayta urinib ko\'ring.')
                ->with('toast_type', 'error');
        }

        try {
            $tokenResponse = Http::asForm()
                ->timeout(15)
                ->post('https://oauth2.googleapis.com/token', [
                    'code' => $code,
                    'client_id' => config('services.google.client_id'),
                    'client_secret' => config('services.google.client_secret'),
                    'redirect_uri' => $this->googleRedirectUri(),
                    'grant_type' => 'authorization_code',
                ]);

            if (! $tokenResponse->successful()) {
                Log::warning('Google OAuth token exchange failed', [
                    'status' => $tokenResponse->status(),
                    'body' => $tokenResponse->body(),
                ]);

                return redirect()->route('login')
                    ->with('error', 'Google bilan bog\'lanishda xatolik yuz berdi. Qayta urinib ko\'ring.')
                    ->with('toast_type', 'error');
            }

            $accessToken = (string) ($tokenResponse->json('access_token') ?? '');
            if ($accessToken === '') {
                return redirect()->route('login')
                    ->with('error', 'Google token olinmadi. Qayta urinib ko\'ring.')
                    ->with('toast_type', 'error');
            }

            $userInfoResponse = Http::withToken($accessToken)
                ->timeout(15)
                ->get('https://www.googleapis.com/oauth2/v3/userinfo');

            if (! $userInfoResponse->successful()) {
                Log::warning('Google OAuth userinfo failed', [
                    'status' => $userInfoResponse->status(),
                ]);

                return redirect()->route('login')
                    ->with('error', 'Google profil ma\'lumotlarini olishda xatolik yuz berdi.')
                    ->with('toast_type', 'error');
            }

            $googleUser = (array) $userInfoResponse->json();
        } catch (\Throwable $e) {
            Log::error('Google OAuth exception', [
                'error' => $e->getMessage(),
                'exception' => $e::class,
            ]);

            return redirect()->route('login')
                ->with('error', 'Google serveri bilan ulanishda xatolik yuz berdi.')
                ->with('toast_type', 'error');
        }

        $googleId = trim((string) ($googleUser['sub'] ?? ''));
        $email = $this->normalizeEmail((string) ($googleUser['email'] ?? ''));
        $emailVerified = (bool) ($googleUser['email_verified'] ?? true);

        if ($googleId === '' || $email === '' || ! $emailVerified) {
            return redirect()->route('login')
                ->with('error', 'Tasdiqlangan Google email manzili topilmadi.')
                ->with('toast_type', 'error');
        }

        $user = User::query()->where('google_id', $googleId)->first();
        if (! $user) {
            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
        }

        if ($user) {
            $updates = [];
            if (! $user->google_id) {
                $updates['google_id'] = $googleId;
            }
            if (! $user->email_verified_at) {
                $updates['email_verified_at'] = now();
            }
            if ($updates !== []) {
                $user->forceFill($updates)->save();
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->intended(route('home'))
                ->with('success', 'Google orqali tizimga muvaffaqiyatli kirdingiz.')
                ->with('toast_type', 'success');
        }

        // Yangi foydalanuvchi — 1 bosqichda ism/familiya va sinf tanlash
        [$firstName, $lastName] = $this->extractSafeNameParts(
            (string) ($googleUser['given_name'] ?? ''),
            (string) ($googleUser['family_name'] ?? ''),
            (string) ($googleUser['name'] ?? '')
        );

        $request->session()->put('social_onboarding', [
            'provider' => 'google',
            'google_id' => $googleId,
            'email' => $email,
            'phone' => null,
            'telegram_chat_id' => null,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'created_at' => now()->timestamp,
        ]);

        return redirect()->route('auth.complete-profile.form')
            ->with('success', 'Google hisobingiz tasdiqlandi! Davom etish uchun ma\'lumotlarni yakunlang.')
            ->with('toast_type', 'success');
    }

    // =========================================================================
    // Email (Gmail) 6 xonali kod orqali kirish / ro'yxatdan o'tish
    // =========================================================================

    public function showEmailCodeForm(Request $request)
    {
        if (! $this->mailDeliveryEnabled()) {
            return redirect()->route('login')
                ->with('error', $this->mailDeliveryDisabledMessage())
                ->with('toast_type', 'warning');
        }

        return view('login.email-code', [
            'email' => (string) $request->query('email', ''),
            'mailReady' => true,
        ]);
    }

    public function sendEmailLoginCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email:rfc', 'max:255'],
        ], [
            'email.required' => 'Email manzilini kiriting.',
            'email.email' => "To'g'ri email manzil kiriting (masalan: ism@gmail.com).",
        ]);

        $email = $this->normalizeEmail($validated['email']);

        if (! $this->mailDeliveryEnabled()) {
            return back()
                ->withErrors(['email' => $this->mailDeliveryDisabledMessage()])
                ->onlyInput('email');
        }

        if (! $this->canSendOtpNow($email, OneTimeCode::PURPOSE_LOGIN)) {
            $seconds = $this->otpResendCooldownSecondsLeft($email, OneTimeCode::PURPOSE_LOGIN);

            return back()
                ->withErrors(['email' => "Iltimos, {$seconds} soniyadan keyin qayta urinib ko'ring."])
                ->onlyInput('email');
        }

        try {
            $this->issueAndSendOtp($email, OneTimeCode::PURPOSE_LOGIN);
        } catch (\Throwable $e) {
            $this->logOtpSendFailure('Email login OTP send failed', $e, ['email' => $email]);

            return back()
                ->withErrors(['email' => 'Emailga kod yuborishda xatolik yuz berdi. Keyinroq qayta urinib ko\'ring.'])
                ->onlyInput('email');
        }

        $request->session()->put('email_login_otp', [
            'email' => $email,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        return redirect()->route('login.email-code.verify.form')
            ->with('success', "{$email} manziliga 6 xonali tasdiqlash kodi yuborildi.")
            ->with('toast_type', 'success');
    }

    public function showEmailCodeVerifyForm(Request $request)
    {
        $pending = $request->session()->get('email_login_otp');

        if (! is_array($pending) || empty($pending['email'])) {
            return redirect()->route('login.email-code.form')
                ->withErrors(['email' => 'Sessiya muddati tugagan. Email manzilini qayta kiriting.']);
        }

        if (now()->timestamp > (int) ($pending['expires_at'] ?? 0)) {
            $request->session()->forget('email_login_otp');

            return redirect()->route('login.email-code.form')
                ->withErrors(['email' => 'Tasdiqlash kodi muddati tugagan. Yangi kod oling.']);
        }

        return view('login.email-code-verify', [
            'email' => (string) $pending['email'],
            'mode' => 'login',
            'verifyRoute' => route('login.email-code.verify'),
            'resendRoute' => route('login.email-code.resend'),
            'backRoute' => route('login.email-code.form', ['email' => $pending['email']]),
            'cooldownSeconds' => $this->otpResendCooldownSecondsLeft((string) $pending['email'], OneTimeCode::PURPOSE_LOGIN),
        ]);
    }

    public function verifyEmailLoginCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => '6 xonali tasdiqlash kodini kiriting.',
            'code.digits' => 'Kod 6 ta raqamdan iborat bo\'lishi kerak.',
        ]);

        $pending = $request->session()->get('email_login_otp');
        if (! is_array($pending) || empty($pending['email'])) {
            return redirect()->route('login.email-code.form')
                ->withErrors(['email' => 'Sessiya muddati tugagan. Qayta urinib ko\'ring.']);
        }

        $email = $this->normalizeEmail((string) $pending['email']);
        $verifyKey = $this->otpVerifyLimiterKey($email, OneTimeCode::PURPOSE_LOGIN);

        if (RateLimiter::tooManyAttempts($verifyKey, self::OTP_VERIFY_MAX_ATTEMPTS)) {
            $seconds = $this->otpVerifySecondsLeft($email, OneTimeCode::PURPOSE_LOGIN);

            return back()->withErrors([
                'code' => "Juda ko'p noto'g'ri urinish. {$seconds} soniyadan keyin qayta urinib ko'ring.",
            ]);
        }

        $otp = OneTimeCode::query()
            ->where('email', $email)
            ->where('purpose', OneTimeCode::PURPOSE_LOGIN)
            ->latest('id')
            ->first();

        if (! $this->isValidOtp($otp, $validated['code'])) {
            RateLimiter::hit($verifyKey, self::OTP_VERIFY_DECAY_SECONDS);

            return back()->withErrors(['code' => 'Kod noto\'g\'ri yoki muddati tugagan.']);
        }

        RateLimiter::clear($verifyKey);
        OneTimeCode::query()
            ->where('email', $email)
            ->where('purpose', OneTimeCode::PURPOSE_LOGIN)
            ->delete();
        $request->session()->forget('email_login_otp');

        $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
        if ($user) {
            if (! $user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }

            Auth::login($user, true);
            $request->session()->regenerate();

            return redirect()->intended(route('home'))
                ->with('success', 'Email orqali tizimga muvaffaqiyatli kirdingiz.')
                ->with('toast_type', 'success');
        }

        // Yangi foydalanuvchi — profil ma'lumotlarini yakunlash
        $request->session()->put('social_onboarding', [
            'provider' => 'email',
            'google_id' => null,
            'email' => $email,
            'phone' => null,
            'telegram_chat_id' => null,
            'first_name' => '',
            'last_name' => '',
            'created_at' => now()->timestamp,
        ]);

        return redirect()->route('auth.complete-profile.form')
            ->with('success', 'Email tasdiqlandi! Hisob yaratishni yakunlash uchun ism, familiya va sinfingizni kiriting.')
            ->with('toast_type', 'success');
    }

    public function resendEmailLoginCode(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('email_login_otp');
        if (! is_array($pending) || empty($pending['email'])) {
            return redirect()->route('login.email-code.form')
                ->withErrors(['email' => 'Sessiya muddati tugagan. Emailni qayta kiriting.']);
        }

        $email = $this->normalizeEmail((string) $pending['email']);

        if (! $this->mailDeliveryEnabled()) {
            return back()->withErrors(['code' => $this->mailDeliveryDisabledMessage()]);
        }

        if (! $this->canSendOtpNow($email, OneTimeCode::PURPOSE_LOGIN)) {
            $seconds = $this->otpResendCooldownSecondsLeft($email, OneTimeCode::PURPOSE_LOGIN);

            return back()->withErrors(['code' => "Iltimos, {$seconds} soniyadan keyin qayta yuboring."]);
        }

        try {
            $this->issueAndSendOtp($email, OneTimeCode::PURPOSE_LOGIN);
        } catch (\Throwable $e) {
            $this->logOtpSendFailure('Email login OTP resend failed', $e, ['email' => $email]);

            return back()->withErrors(['code' => 'Yangi kod yuborishda xatolik yuz berdi.']);
        }

        $request->session()->put('email_login_otp', [
            'email' => $email,
            'expires_at' => now()->addMinutes(10)->timestamp,
        ]);

        return back()
            ->with('success', "{$email} manziliga yangi 6 xonali kod yuborildi.")
            ->with('toast_type', 'success');
    }

    // =========================================================================
    // Telegram orqali bir bosishda kirish / ro'yxatdan o'tish
    // =========================================================================

    public function startTelegramLogin(Request $request): RedirectResponse
    {
        if (! $this->telegramAuthConfigured()) {
            return redirect()->route('login')
                ->with('error', "Telegram orqali kirish hozircha sozlanmagan.")
                ->with('toast_type', 'warning');
        }

        $token = $this->createTelegramVerification(
            TelegramVerification::PURPOSE_LOGIN,
            '',
            '',
            ['mode' => 'direct_telegram_login']
        );

        return redirect()->route('telegram.verify', ['token' => $token]);
    }

    // =========================================================================
    // Yangi Google / Email / Telegram foydalanuvchisi uchun 1-bosqichli profil yakunlash
    // =========================================================================

    public function showCompleteProfileForm(Request $request)
    {
        $onboarding = $this->getActiveOnboarding($request);
        if (! $onboarding) {
            return redirect()->route('login')
                ->with('error', 'Ro\'yxatdan o\'tish sessiyasi muddati tugagan. Qayta urinib ko\'ring.')
                ->with('toast_type', 'warning');
        }

        return view('login.complete-profile', [
            'onboarding' => $onboarding,
        ]);
    }

    public function storeCompleteProfile(Request $request): RedirectResponse
    {
        $onboarding = $this->getActiveOnboarding($request);
        if (! $onboarding) {
            return redirect()->route('login')
                ->with('error', 'Ro\'yxatdan o\'tish sessiyasi muddati tugagan. Qayta urinib ko\'ring.')
                ->with('toast_type', 'warning');
        }

        $provider = (string) ($onboarding['provider'] ?? '');
        $phoneRaw = trim((string) $request->input('phone', ''));
        $emailRaw = trim((string) $request->input('email', ''));

        $request->merge([
            'grade' => $request->boolean('is_parent') ? null : normalize_school_grade($request->input('grade')),
            'phone' => $phoneRaw === '' ? null : (uz_phone_normalize($phoneRaw) ?? $phoneRaw),
            'email' => $emailRaw === '' ? null : strtolower($emailRaw),
        ]);

        $phoneRules = array_values(array_filter(
            uz_phone_rules(),
            static fn ($rule) => $rule !== 'required'
        ));
        array_unshift($phoneRules, 'nullable');
        $phoneRules[] = function ($attribute, $value, $fail): void {
            if ($value === null || trim((string) $value) === '') {
                return;
            }
            $normalized = uz_phone_format($value);
            if ($normalized && User::query()->where('phone', $normalized)->exists()) {
                $fail('Bu telefon raqami allaqachon ro\'yxatdan o\'tgan.');
            }
        };

        $rules = [
            'first_name' => User::nameValidationRules(),
            'last_name' => User::nameValidationRules(),
            'is_parent' => ['nullable', 'in:1'],
            'grade' => ['required_unless:is_parent,1', 'nullable', 'string', Rule::in(school_student_grade_options())],
        ];

        if ($provider === 'telegram') {
            $rules['email'] = ['nullable', 'email:rfc', 'max:255', 'unique:users,email'];
        } else {
            $rules['phone'] = $phoneRules;
        }

        $validated = $request->validate($rules, [
            'first_name.required' => 'Ism kiritilishi shart.',
            'first_name.regex' => User::nameValidationMessage(),
            'last_name.required' => 'Familiya kiritilishi shart.',
            'last_name.regex' => User::nameValidationMessage(),
            'grade.required_unless' => 'Sinfni tanlash shart.',
            'grade.in' => school_grade_validation_message(),
            'phone.regex' => uz_phone_validation_message(),
            'email.email' => "To'g'ri email manzil kiriting.",
            'email.unique' => "Bu email allaqachon ro'yxatdan o'tgan.",
        ]);

        if (User::isFullNameTaken($validated['first_name'], $validated['last_name'])) {
            return back()
                ->withErrors(['last_name' => 'Bu ism va familiya bilan foydalanuvchi allaqachon ro‘yxatdan o‘tgan.'])
                ->withInput();
        }

        $isParent = ! empty($validated['is_parent']);
        $grade = $isParent ? null : ($validated['grade'] ?? null);

        if ($grade && preg_match('/^(\d{1,2})-(.+)$/u', $grade, $m) === 1) {
            $schoolClass = SchoolClass::query()
                ->active()
                ->where('grade_number', (int) $m[1])
                ->where('section', SchoolClass::normalizeSection($m[2]))
                ->first();

            if ($schoolClass && $schoolClass->isFull()) {
                return back()
                    ->withErrors(['grade' => "{$schoolClass->display_name} sinfi to'liq ({$schoolClass->max_students} ta limit). Boshqa sinf tanlang."])
                    ->withInput();
            }
        }

        $finalEmail = $provider === 'telegram'
            ? ($validated['email'] ?? null)
            : ($onboarding['email'] ?? null);

        $finalPhone = $provider === 'telegram'
            ? ($onboarding['phone'] ?? null)
            : (! empty($validated['phone']) ? uz_phone_format($validated['phone']) : null);

        // Race-condition himoyasi: agar shu orada hisob yaratilib qolgan bo'lsa
        if ($finalEmail && User::query()->whereRaw('LOWER(email) = ?', [strtolower($finalEmail)])->exists()) {
            $request->session()->forget('social_onboarding');

            return redirect()->route('login')
                ->with('error', 'Bu email bilan hisob allaqachon mavjud. Tizimga kiring.')
                ->with('toast_type', 'warning');
        }

        if ($finalPhone && User::query()->where('phone', $finalPhone)->exists()) {
            $request->session()->forget('social_onboarding');

            return redirect()->route('login')
                ->with('error', 'Bu telefon raqami bilan hisob allaqachon mavjud. Tizimga kiring.')
                ->with('toast_type', 'warning');
        }

        $fullName = trim($validated['first_name'].' '.$validated['last_name']);

        $user = User::create([
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $fullName,
            'email' => $finalEmail,
            'phone' => $finalPhone,
            'grade' => $grade,
            'is_parent' => $isParent,
            'password' => Hash::make(Str::random(32)),
            'google_id' => $onboarding['google_id'] ?? null,
            'telegram_chat_id' => $onboarding['telegram_chat_id'] ?? null,
            'email_verified_at' => in_array($provider, ['google', 'email'], true) ? now() : null,
        ]);

        $request->session()->forget('social_onboarding');

        Auth::login($user, true);
        $request->session()->regenerate();

        $redirect = redirect()->route('home')
            ->with('success', "Ro'yxatdan o'tish muvaffaqiyatli yakunlandi!")
            ->with('toast_type', 'success');

        if ($isParent) {
            $redirect->with('show_parent_welcome', true);
        }

        return $redirect;
    }

    // =========================================================================
    // Ro'yxatdan o'tish (Telefon + Telegram YOKI Email + Gmail kod)
    // =========================================================================

    public function register()
    {
        return view('login.register', [
            'googleConfigured' => $this->googleOAuthConfigured(),
            'emailOtpConfigured' => $this->mailDeliveryEnabled(),
            'telegramConfigured' => $this->telegramAuthConfigured(),
        ]);
    }

    public function registerStore(RegisterRequest $request)
    {
        $validated = $request->validated();
        $authMethod = $request->resolvedAuthMethod();
        $phone = ! empty($validated['phone']) ? uz_phone_format($validated['phone']) : null;
        $email = ! empty($validated['email']) ? $this->normalizeEmail($validated['email']) : null;

        $fullName = trim(($validated['first_name'] ?? '').' '.($validated['last_name'] ?? ''));
        $isParent = ! empty($validated['is_parent']);

        // Faqat localhost (development) uchun — tasdiqlashsiz to'g'ridan-to'g'ri ro'yxatdan o'tkazamiz.
        if (app()->environment('local')) {
            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'name' => $fullName,
                'email' => $email,
                'phone' => $phone,
                'grade' => $isParent ? null : ($validated['grade'] ?? null),
                'is_parent' => $isParent,
                'password' => Hash::make($validated['password']),
                'telegram_chat_id' => null,
                'email_verified_at' => $email ? now() : null,
            ]);

            Auth::login($user, true);
            $request->session()->regenerate();

            $redirect = redirect()->route('home')
                ->with('success', "Ro'yxatdan o'tish yakunlandi (local rejim).")
                ->with('toast_type', 'success');

            if ($isParent) {
                $redirect->with('show_parent_welcome', true);
            }

            return $redirect;
        }

        $pendingPayload = [
            'first_name' => $validated['first_name'],
            'last_name' => $validated['last_name'],
            'name' => $fullName,
            'email' => $email,
            'phone' => $phone,
            'grade' => $isParent ? null : ($validated['grade'] ?? null),
            'is_parent' => $isParent,
            'password' => Hash::make($validated['password']),
        ];

        // Email (Gmail) kod orqali ro'yxatdan o'tish
        if ($authMethod === 'email') {
            if (! $this->mailDeliveryEnabled()) {
                return back()
                    ->withErrors(['email' => $this->mailDeliveryDisabledMessage()])
                    ->withInput($request->except(['password', 'password_confirmation']));
            }

            try {
                $this->issueAndSendOtp((string) $email, OneTimeCode::PURPOSE_REGISTER, $pendingPayload);
            } catch (\Throwable $e) {
                $this->logOtpSendFailure('Register email OTP send failed', $e, ['email' => $email]);

                return back()
                    ->withErrors(['email' => 'Emailga tasdiqlash kodi yuborishda xatolik yuz berdi.'])
                    ->withInput($request->except(['password', 'password_confirmation']));
            }

            $request->session()->put('register_email_verification', [
                'email' => $email,
                'payload' => $pendingPayload,
                'expires_at' => now()->addMinutes(10)->timestamp,
            ]);

            return redirect()->route('register.verify-email.form')
                ->with('success', "{$email} manziliga 6 xonali tasdiqlash kodi yuborildi.")
                ->with('toast_type', 'success');
        }

        // Telefon + Telegram orqali tasdiqlash (standart oqim)
        $token = $this->createTelegramVerification(
            TelegramVerification::PURPOSE_REGISTER,
            (string) ($email ?? ''),
            (string) ($phone ?? ''),
            $pendingPayload
        );

        return redirect()->route('telegram.verify', ['token' => $token])
            ->with('success', 'Telegram orqali tasdiqlang.')
            ->with('toast_type', 'success');
    }

    public function showRegisterEmailVerifyForm(Request $request)
    {
        $pending = $request->session()->get('register_email_verification');
        if (! is_array($pending) || empty($pending['email']) || empty($pending['payload'])) {
            return redirect()->route('register')
                ->withErrors(['email' => "Ro'yxatdan o'tish sessiyasi muddati tugagan. Qayta urinib ko'ring."]);
        }

        if (now()->timestamp > (int) ($pending['expires_at'] ?? 0)) {
            $request->session()->forget('register_email_verification');

            return redirect()->route('register')
                ->withErrors(['email' => 'Tasdiqlash kodi muddati tugagan. Qayta ro\'yxatdan o\'ting.']);
        }

        return view('login.email-code-verify', [
            'email' => (string) $pending['email'],
            'mode' => 'register',
            'verifyRoute' => route('register.verify-email.check'),
            'resendRoute' => route('register.verify-email.resend'),
            'backRoute' => route('register'),
            'cooldownSeconds' => $this->otpResendCooldownSecondsLeft((string) $pending['email'], OneTimeCode::PURPOSE_REGISTER),
        ]);
    }

    public function verifyRegisterEmailCode(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ], [
            'code.required' => '6 xonali tasdiqlash kodini kiriting.',
            'code.digits' => 'Kod 6 ta raqamdan iborat bo\'lishi kerak.',
        ]);

        $pending = $request->session()->get('register_email_verification');
        if (! is_array($pending) || empty($pending['email']) || empty($pending['payload'])) {
            return redirect()->route('register')
                ->withErrors(['email' => "Ro'yxatdan o'tish sessiyasi muddati tugagan."]);
        }

        $email = $this->normalizeEmail((string) $pending['email']);
        $verifyKey = $this->otpVerifyLimiterKey($email, OneTimeCode::PURPOSE_REGISTER);

        if (RateLimiter::tooManyAttempts($verifyKey, self::OTP_VERIFY_MAX_ATTEMPTS)) {
            $seconds = $this->otpVerifySecondsLeft($email, OneTimeCode::PURPOSE_REGISTER);

            return back()->withErrors([
                'code' => "Juda ko'p noto'g'ri urinish. {$seconds} soniyadan keyin qayta urinib ko'ring.",
            ]);
        }

        $otp = OneTimeCode::query()
            ->where('email', $email)
            ->where('purpose', OneTimeCode::PURPOSE_REGISTER)
            ->latest('id')
            ->first();

        if (! $this->isValidOtp($otp, $validated['code'])) {
            RateLimiter::hit($verifyKey, self::OTP_VERIFY_DECAY_SECONDS);

            return back()->withErrors(['code' => 'Kod noto\'g\'ri yoki muddati tugagan.']);
        }

        RateLimiter::clear($verifyKey);
        OneTimeCode::query()
            ->where('email', $email)
            ->where('purpose', OneTimeCode::PURPOSE_REGISTER)
            ->delete();

        $meta = (array) $pending['payload'];
        $request->session()->forget('register_email_verification');

        if (User::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return redirect()->route('login')
                ->with('success', 'Bu email bilan hisob allaqachon mavjud. Tizimga kiring.')
                ->with('toast_type', 'warning');
        }

        $phone = ! empty($meta['phone']) ? uz_phone_format((string) $meta['phone']) : null;
        if ($phone && User::query()->where('phone', $phone)->exists()) {
            return redirect()->route('register')
                ->withErrors(['phone' => 'Bu telefon raqami allaqachon ro\'yxatdan o\'tgan.']);
        }

        if (User::isFullNameTaken((string) ($meta['first_name'] ?? ''), (string) ($meta['last_name'] ?? ''))) {
            return redirect()->route('register')
                ->withErrors(['email' => 'Bu ism va familiya bilan hisob allaqachon mavjud.']);
        }

        $isParent = ! empty($meta['is_parent']);
        $user = User::create([
            'first_name' => $meta['first_name'] ?? '',
            'last_name' => $meta['last_name'] ?? '',
            'name' => $meta['name'] ?? trim(($meta['first_name'] ?? '').' '.($meta['last_name'] ?? '')),
            'email' => $email,
            'phone' => $phone,
            'grade' => $isParent ? null : ($meta['grade'] ?? null),
            'is_parent' => $isParent,
            'password' => $meta['password'],
            'telegram_chat_id' => null,
            'email_verified_at' => now(),
        ]);

        Auth::login($user, true);
        $request->session()->regenerate();

        $redirect = redirect()->route('home')
            ->with('success', "Ro'yxatdan o'tish muvaffaqiyatli yakunlandi!")
            ->with('toast_type', 'success');

        if ($isParent) {
            $redirect->with('show_parent_welcome', true);
        }

        return $redirect;
    }

    public function resendRegisterEmailCode(Request $request): RedirectResponse
    {
        $pending = $request->session()->get('register_email_verification');
        if (! is_array($pending) || empty($pending['email']) || empty($pending['payload'])) {
            return redirect()->route('register')
                ->withErrors(['email' => "Ro'yxatdan o'tish sessiyasi muddati tugagan."]);
        }

        $email = $this->normalizeEmail((string) $pending['email']);

        if (! $this->mailDeliveryEnabled()) {
            return back()->withErrors(['code' => $this->mailDeliveryDisabledMessage()]);
        }

        if (! $this->canSendOtpNow($email, OneTimeCode::PURPOSE_REGISTER)) {
            $seconds = $this->otpResendCooldownSecondsLeft($email, OneTimeCode::PURPOSE_REGISTER);

            return back()->withErrors(['code' => "Iltimos, {$seconds} soniyadan keyin qayta yuboring."]);
        }

        try {
            $this->issueAndSendOtp($email, OneTimeCode::PURPOSE_REGISTER, (array) $pending['payload']);
        } catch (\Throwable $e) {
            $this->logOtpSendFailure('Register email OTP resend failed', $e, ['email' => $email]);

            return back()->withErrors(['code' => 'Yangi kod yuborishda xatolik yuz berdi.']);
        }

        $pending['expires_at'] = now()->addMinutes(10)->timestamp;
        $request->session()->put('register_email_verification', $pending);

        return back()
            ->with('success', "{$email} manziliga yangi tasdiqlash kodi yuborildi.")
            ->with('toast_type', 'success');
    }

    // =========================================================================
    // Telegram tasdiqlash sahifasi va yakunlash (register + login)
    // =========================================================================

    public function showTelegramVerify(Request $request, string $token)
    {
        $verification = TelegramVerification::query()
            ->where('token', $token)
            ->first();

        if (! $verification) {
            return redirect()->route('login')
                ->withErrors(['login' => 'Tasdiqlash havolasi topilmadi.'])
                ->with('toast_type', 'error');
        }

        if ($verification->isExpired() && $verification->status === TelegramVerification::STATUS_PENDING) {
            $verification->update(['status' => TelegramVerification::STATUS_EXPIRED]);

            return redirect()->route($verification->purpose === 'register' ? 'register' : 'login')
                ->withErrors(['login' => 'Tasdiqlash havolasi muddati tugagan. Qayta urinib ko\'ring.'])
                ->with('toast_type', 'error');
        }

        if ($verification->isVerified()) {
            return $this->completeVerifiedTelegram($verification);
        }

        return view('login.verify-code', [
            'mode' => $verification->purpose,
            'token' => $token,
            'bot_username' => config('telegram.bot_username', ''),
            'isDirectLogin' => ($verification->session_payload['mode'] ?? null) === 'direct_telegram_login',
        ]);
    }

    /**
     * Telegram tasdiqlanganidan keyin oqimni yakunlash (AuthController va TelegramWebhookController uchun umumiy).
     */
    public function completeVerifiedTelegram(TelegramVerification $verification): RedirectResponse
    {
        return match ($verification->purpose) {
            TelegramVerification::PURPOSE_REGISTER => $this->completeRegister($verification),
            TelegramVerification::PURPOSE_LOGIN => $this->completeLogin($verification),
            TelegramVerification::PURPOSE_PASSWORD_RESET => redirect()->route('password.reset.form', ['phone' => $verification->phone ?? '']),
            default => redirect()->route('login'),
        };
    }

    private function completeRegister(TelegramVerification $verification): RedirectResponse
    {
        $meta = $verification->session_payload ?? [];
        $phone = ! empty($meta['phone']) ? uz_phone_format((string) $meta['phone']) : ($verification->phone ?: null);
        $email = ! empty($meta['email']) ? $this->normalizeEmail((string) $meta['email']) : null;

        if (empty($meta['password']) || (! $phone && ! $email)) {
            return redirect()->route('register')
                ->withErrors(['phone' => "Ro'yxatdan o'tish ma'lumotlari topilmadi."]);
        }

        if ($email && User::query()->whereRaw('LOWER(email) = ?', [$email])->exists()) {
            return redirect()->route('login')
                ->with('success', 'Bu email bilan hisob allaqachon mavjud. Tizimga kiring.')
                ->with('toast_type', 'warning');
        }

        if ($phone && User::query()->where('phone', $phone)->exists()) {
            return redirect()->route('register')
                ->withErrors(['phone' => 'Bu telefon raqami allaqachon ro\'yxatdan o\'tgan.'])
                ->with('toast_type', 'warning');
        }

        $metaFirst = (string) ($meta['first_name'] ?? '');
        $metaLast = (string) ($meta['last_name'] ?? '');
        if (User::isFullNameTaken($metaFirst, $metaLast)) {
            return redirect()->route('register')
                ->withErrors(['phone' => 'Bu ism va familiya bilan hisob allaqachon mavjud. Ro\'yxatdan o\'tishni boshidan qayta boshlang.'])
                ->with('toast_type', 'warning');
        }

        $isParent = ! empty($meta['is_parent']);

        $user = User::create([
            'first_name' => $metaFirst,
            'last_name' => $metaLast,
            'name' => $meta['name'] ?? trim($metaFirst.' '.$metaLast),
            'email' => $email,
            'phone' => $phone,
            'grade' => $isParent ? null : ($meta['grade'] ?? null),
            'is_parent' => $isParent,
            'password' => $meta['password'],
            'telegram_chat_id' => $verification->telegram_chat_id,
            'email_verified_at' => $email ? now() : null,
        ]);

        $verification->update(['status' => TelegramVerification::STATUS_COMPLETED]);

        Auth::login($user, true);
        session()->regenerate();

        $redirect = redirect()->route('home')
            ->with('success', "Ro'yxatdan o'tish muvaffaqiyatli yakunlandi.")
            ->with('toast_type', 'success');

        if ($isParent) {
            $redirect->with('show_parent_welcome', true);
        }

        return $redirect;
    }

    private function completeLogin(TelegramVerification $verification): RedirectResponse
    {
        $meta = $verification->session_payload ?? [];
        $userId = (int) ($verification->user_id ?: ($meta['user_id'] ?? 0));
        $chatId = $verification->telegram_chat_id ? (int) $verification->telegram_chat_id : null;
        $phone = $verification->phone ? $this->normalizePhone((string) $verification->phone) : null;

        $user = null;
        if ($userId > 0) {
            $user = User::query()->find($userId);
        }
        if (! $user && $chatId) {
            $user = User::query()->where('telegram_chat_id', $chatId)->first();
        }
        if (! $user && $phone) {
            $user = User::query()->where('phone', $phone)->first();
        }

        if ($user) {
            if (! $user->telegram_chat_id && $chatId) {
                $user->update(['telegram_chat_id' => $chatId]);
            }

            $verification->update(['status' => TelegramVerification::STATUS_COMPLETED]);

            Auth::login($user, true);
            session()->regenerate();

            return redirect()->intended(route('home'))
                ->with('success', 'Telegram orqali tizimga muvaffaqiyatli kirdingiz.')
                ->with('toast_type', 'success');
        }

        // Direct Telegram login orqali kelgan yangi foydalanuvchi -> 1-bosqichli profil yakunlash
        if (($meta['mode'] ?? null) === 'direct_telegram_login' && ($phone || $chatId)) {
            [$firstName, $lastName] = $this->extractSafeNameParts(
                (string) ($meta['telegram_first_name'] ?? ''),
                (string) ($meta['telegram_last_name'] ?? ''),
                ''
            );

            $verification->update(['status' => TelegramVerification::STATUS_COMPLETED]);

            session()->put('social_onboarding', [
                'provider' => 'telegram',
                'google_id' => null,
                'email' => null,
                'phone' => $phone,
                'telegram_chat_id' => $chatId,
                'first_name' => $firstName,
                'last_name' => $lastName,
                'created_at' => now()->timestamp,
            ]);

            return redirect()->route('auth.complete-profile.form')
                ->with('success', 'Telegram tasdiqlandi! Hisob yaratishni yakunlash uchun ma\'lumotlarni to\'ldiring.')
                ->with('toast_type', 'success');
        }

        $verification->update(['status' => TelegramVerification::STATUS_COMPLETED]);

        return redirect()->route('login')
            ->withErrors(['login' => 'Foydalanuvchi topilmadi.']);
    }

    // =========================================================================
    // Parolni tiklash — Telefon (Telegram) YOKI Email (Gmail kod)
    // =========================================================================

    public function sendPasswordResetCode(Request $request)
    {
        $field = $request->has('identifier') ? 'identifier' : 'phone';
        $validated = $request->validate([
            $field => ['required', 'string', 'max:255'],
        ], [
            "{$field}.required" => 'Telefon raqami yoki email manzilini kiriting.',
        ]);

        $raw = trim((string) $validated[$field]);

        // Email orqali parolni tiklash
        if (str_contains($raw, '@')) {
            if (! filter_var($raw, FILTER_VALIDATE_EMAIL)) {
                return back()
                    ->withErrors([$field => "To'g'ri email manzil kiriting."])
                    ->onlyInput($field);
            }

            if (! $this->mailDeliveryEnabled()) {
                return back()
                    ->withErrors([$field => $this->mailDeliveryDisabledMessage()])
                    ->onlyInput($field);
            }

            $email = $this->normalizeEmail($raw);
            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();

            if ($user) {
                if (! $this->canSendOtpNow($email, OneTimeCode::PURPOSE_PASSWORD_RESET)) {
                    $seconds = $this->otpResendCooldownSecondsLeft($email, OneTimeCode::PURPOSE_PASSWORD_RESET);

                    return back()
                        ->withErrors([$field => "Iltimos, {$seconds} soniyadan keyin qayta urinib ko'ring."])
                        ->onlyInput($field);
                }

                try {
                    $this->issuePasswordResetOtp($user);
                } catch (\Throwable $e) {
                    $this->logOtpSendFailure('Password reset email OTP send failed', $e, ['email' => $email]);
                }
            }

            return redirect()->route('password.reset.form', ['email' => $email])
                ->with('success', "Agar shu email bilan hisob mavjud bo'lsa, 6 xonali tasdiqlash kodi yuborildi.")
                ->with('toast_type', 'success');
        }

        // Telefon raqami (Telegram) orqali parolni tiklash
        $phone = $this->normalizePhone($raw);
        $user = User::query()->where('phone', $phone)->first();

        if (! $user) {
            return back()
                ->with('success', "Agar shu raqam bilan hisob mavjud bo'lsa, tasdiqlash kodi yuborildi.")
                ->onlyInput($field);
        }

        if ($user->telegram_chat_id) {
            $token = $this->createTelegramVerification(
                TelegramVerification::PURPOSE_PASSWORD_RESET,
                (string) ($user->email ?? ''),
                $user->phone ?? '',
                ['user_id' => $user->id, 'phone' => $user->phone]
            );

            TelegramWebhookController::sendPasswordResetRequest(
                (int) $user->telegram_chat_id,
                $token
            );

            return redirect()->route('password.reset.form', ['phone' => $phone])
                ->with('success', "Agar shu raqam bilan hisob mavjud bo'lsa, tasdiqlash kodi yuborildi.")
                ->with('toast_type', 'success');
        }

        // Agar telefon foydalanuvchisining Telegram'i ulanmagan bo'lsa, lekin emaili bor va mail yoqilgan bo'lsa:
        if ($user->email && $this->mailDeliveryEnabled()) {
            try {
                $this->issuePasswordResetOtp($user);

                return redirect()->route('password.reset.form', ['email' => $user->email])
                    ->with('success', "Tasdiqlash kodi hisobingizdagi emailga yuborildi.")
                    ->with('toast_type', 'success');
            } catch (\Throwable $e) {
                $this->logOtpSendFailure('Fallback email password reset OTP failed', $e, ['user_id' => $user->id]);
            }
        }

        return back()
            ->with('success', "Agar shu raqam bilan hisob mavjud bo'lsa, tasdiqlash kodi yuborildi.")
            ->onlyInput($field);
    }

    public function showPasswordResetForm(Request $request)
    {
        $email = trim((string) $request->query('email', ''));
        $phone = trim((string) $request->query('phone', ''));

        if ($email !== '') {
            return view('login.reset-password', [
                'channel' => 'email',
                'email' => $this->normalizeEmail($email),
                'phone' => '',
            ]);
        }

        if ($phone === '') {
            return redirect()->route('password.forgot.form');
        }

        return view('login.reset-password', [
            'channel' => 'phone',
            'phone' => $this->normalizePhone($phone),
            'email' => '',
        ]);
    }

    public function resetPassword(Request $request)
    {
        $isEmailChannel = $request->filled('email') && ! $request->filled('phone');

        if ($isEmailChannel) {
            $validated = $request->validate([
                'email' => ['required', 'email:rfc', 'max:255'],
                'code' => ['required', 'digits:6'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ], [
                'email.required' => 'Email manzilini kiriting.',
                'code.required' => 'Tasdiqlash kodini kiriting.',
                'code.digits' => 'Kod 6 xonali bo\'lishi kerak.',
                'password.required' => 'Yangi parolni kiriting.',
                'password.min' => 'Yangi parol kamida 8 belgidan iborat bo\'lishi kerak.',
                'password.confirmed' => 'Yangi parol tasdiqlanmadi.',
            ]);

            $email = $this->normalizeEmail($validated['email']);
            $verifyKey = $this->otpVerifyLimiterKey($email, OneTimeCode::PURPOSE_PASSWORD_RESET);

            if (RateLimiter::tooManyAttempts($verifyKey, self::OTP_VERIFY_MAX_ATTEMPTS)) {
                $seconds = $this->otpVerifySecondsLeft($email, OneTimeCode::PURPOSE_PASSWORD_RESET);

                return back()
                    ->withErrors(['code' => "Juda ko'p xato urinish. {$seconds} soniyadan keyin qayta urinib ko'ring."])
                    ->withInput($request->except(['password', 'password_confirmation']));
            }

            $otp = OneTimeCode::query()
                ->where('email', $email)
                ->where('purpose', OneTimeCode::PURPOSE_PASSWORD_RESET)
                ->latest('id')
                ->first();

            if (! $this->isValidOtp($otp, $validated['code'])) {
                RateLimiter::hit($verifyKey, self::OTP_VERIFY_DECAY_SECONDS);

                return back()
                    ->withErrors(['code' => 'Kod noto\'g\'ri yoki muddati tugagan.'])
                    ->withInput($request->except(['password', 'password_confirmation']));
            }

            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
            if (! $user) {
                return back()
                    ->withErrors(['email' => 'Foydalanuvchi topilmadi.'])
                    ->withInput($request->except(['password', 'password_confirmation']));
            }

            $user->forceFill([
                'password' => Hash::make($validated['password']),
                'remember_token' => Str::random(60),
            ])->save();

            RateLimiter::clear($verifyKey);
            OneTimeCode::query()
                ->where('email', $email)
                ->where('purpose', OneTimeCode::PURPOSE_PASSWORD_RESET)
                ->delete();

            return redirect()
                ->route('login')
                ->with('success', 'Parol yangilandi. Endi yangi parol bilan tizimga kiring.')
                ->with('toast_type', 'success');
        }

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'phone.required' => 'Telefon raqamni kiriting.',
            'code.required' => 'Tasdiqlash kodini kiriting.',
            'code.digits' => 'Kod 6 xonali bo\'lishi kerak.',
            'password.required' => 'Yangi parolni kiriting.',
            'password.min' => 'Yangi parol kamida 8 belgidan iborat bo\'lishi kerak.',
            'password.confirmed' => 'Yangi parol tasdiqlanmadi.',
        ]);

        $phone = $this->normalizePhone($validated['phone']);
        $code = $validated['code'];

        $verification = TelegramVerification::query()
            ->where('phone', $phone)
            ->where('purpose', TelegramVerification::PURPOSE_PASSWORD_RESET)
            ->where('verification_code', $code)
            ->where('status', TelegramVerification::STATUS_PENDING)
            ->latest('id')
            ->first();

        if (! $verification) {
            return back()
                ->withErrors(['code' => 'Kod noto\'g\'ri yoki muddati tugagan.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        if ($verification->isExpired()) {
            $verification->update(['status' => TelegramVerification::STATUS_EXPIRED]);

            return back()
                ->withErrors(['code' => 'Kod muddati tugagan. Yangi kod oling.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        $meta = $verification->session_payload ?? [];
        $userId = (int) ($meta['user_id'] ?? 0);

        $user = User::query()->find($userId);
        if (! $user) {
            return back()
                ->withErrors(['phone' => 'Foydalanuvchi topilmadi.'])
                ->withInput($request->except(['password', 'password_confirmation']));
        }

        $user->forceFill([
            'password' => Hash::make($validated['password']),
            'remember_token' => Str::random(60),
        ])->save();

        $verification->update(['status' => TelegramVerification::STATUS_COMPLETED]);

        return redirect()
            ->route('login')
            ->with('success', 'Parol yangilandi. Endi yangi parol bilan tizimga kiring.')
            ->with('toast_type', 'success');
    }

    public function resendPasswordResetCode(Request $request)
    {
        if ($request->filled('email') && ! $request->filled('phone')) {
            $validated = $request->validate([
                'email' => ['required', 'email:rfc', 'max:255'],
            ]);

            $email = $this->normalizeEmail($validated['email']);
            if (! $this->mailDeliveryEnabled()) {
                return back()->withErrors(['code' => $this->mailDeliveryDisabledMessage()]);
            }

            if (! $this->canSendOtpNow($email, OneTimeCode::PURPOSE_PASSWORD_RESET)) {
                $seconds = $this->otpResendCooldownSecondsLeft($email, OneTimeCode::PURPOSE_PASSWORD_RESET);

                return back()->withErrors(['code' => "Iltimos, {$seconds} soniyadan keyin qayta yuboring."]);
            }

            $user = User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
            if ($user) {
                try {
                    $this->issuePasswordResetOtp($user);
                } catch (\Throwable $e) {
                    $this->logOtpSendFailure('Password reset email OTP resend failed', $e, ['email' => $email]);
                }
            }

            return back()
                ->with('success', "Agar shu email bilan hisob mavjud bo'lsa, yangi tasdiqlash kodi yuborildi.")
                ->with('toast_type', 'success');
        }

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $phone = $this->normalizePhone($validated['phone']);
        $user = User::query()->where('phone', $phone)->first();

        if (! $user) {
            return redirect()
                ->route('password.forgot.form', ['phone' => $phone])
                ->with('success', "Agar shu raqam bilan hisob mavjud bo'lsa, yangi tasdiqlash kodi yuborildi.");
        }

        if ($user->telegram_chat_id) {
            $token = $this->createTelegramVerification(
                TelegramVerification::PURPOSE_PASSWORD_RESET,
                (string) ($user->email ?? ''),
                $user->phone ?? '',
                ['user_id' => $user->id, 'phone' => $user->phone]
            );

            TelegramWebhookController::sendPasswordResetRequest(
                (int) $user->telegram_chat_id,
                $token
            );

            return back()
                ->with('success', "Agar shu raqam bilan hisob mavjud bo'lsa, yangi tasdiqlash kodi yuborildi.")
                ->with('toast_type', 'success');
        }

        return back()
            ->with('success', "Agar shu raqam bilan hisob mavjud bo'lsa, yangi tasdiqlash kodi yuborildi.");
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('error', 'Siz tizimdan chiqdingiz.')
            ->with('toast_type', 'error');
    }

    public function adminSendPasswordReset(Request $request, User $user)
    {
        $admin = $request->user();

        if (! $admin || ! $admin->canManage($user)) {
            return redirect()
                ->route('user')
                ->with('error', 'Siz bu foydalanuvchi uchun parol reset kodini yubora olmaysiz.')
                ->with('toast_type', 'error');
        }

        if ($user->telegram_chat_id) {
            $token = $this->createTelegramVerification(
                TelegramVerification::PURPOSE_PASSWORD_RESET,
                (string) ($user->email ?? ''),
                $user->phone ?? '',
                ['user_id' => $user->id, 'phone' => $user->phone, 'issued_by_admin_id' => (int) $admin->id]
            );

            TelegramWebhookController::sendPasswordResetRequest(
                (int) $user->telegram_chat_id,
                $token
            );

            return redirect()
                ->route('user')
                ->with('success', "{$user->name} uchun parolni tiklash kodi Telegram ga yuborildi.")
                ->with('toast_type', 'success');
        }

        if ($user->email && $this->mailDeliveryEnabled()) {
            try {
                $this->issuePasswordResetOtp($user, ['issued_by_admin_id' => (int) $admin->id]);

                return redirect()
                    ->route('user')
                    ->with('success', "{$user->name} uchun parolni tiklash kodi Email ga yuborildi.")
                    ->with('toast_type', 'success');
            } catch (\Throwable $e) {
                $this->logOtpSendFailure('Admin email password reset OTP failed', $e, ['user_id' => $user->id]);
            }
        }

        return redirect()
            ->route('user')
            ->with('error', "{$user->name} Telegram bilan bog'lanmagan. Avval Telegram tasdiqlashini so'rang.")
            ->with('toast_type', 'warning');
    }

    public function adminGenerateTempPassword(Request $request, User $user)
    {
        $admin = $request->user();

        if (! $admin || ! $admin->canManage($user)) {
            return redirect()
                ->route('user')
                ->with('error', 'Siz bu foydalanuvchi uchun vaqtincha parol yarata olmaysiz.')
                ->with('toast_type', 'error');
        }

        if (! $user->telegram_chat_id) {
            return redirect()
                ->route('user')
                ->with('error', "{$user->name} Telegram bilan bog'lanmagan. Avval Telegram tasdiqlashini so'rang.")
                ->with('toast_type', 'warning');
        }

        $tempPassword = strtoupper(Str::random(2)).Str::random(4).rand(10, 99);

        $user->forceFill([
            'password' => Hash::make($tempPassword),
            'remember_token' => Str::random(60),
        ])->save();

        $sessionPath = storage_path('framework/sessions');
        if (is_dir($sessionPath)) {
            $files = glob($sessionPath.'/*');
            foreach ($files as $file) {
                $content = file_get_contents($file);
                if (is_string($content) && preg_match('/login_web_[a-f0-9]+";i:'.$user->id.';/', $content)) {
                    unlink($file);
                }
            }
        }

        $telegram = app(TelegramService::class);
        $adminName = htmlspecialchars($admin->buildNameFromParts() ?: $admin->name);
        $userName = htmlspecialchars($user->buildNameFromParts() ?: $user->name);

        $text = "🔐 <b>Himoya paroli yaratildi</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."👤 <b>Foydalanuvchi:</b> {$userName}\n"
            ."👨‍💼 <b>Admin:</b> {$adminName}\n"
            ."⏰ <b>Sana:</b> ".now()->format('d.m.Y H:i')."\n\n"
            ."🔑 <b>Sizning yangi parolingiz:</b>\n"
            ."<tg-spoiler>{$tempPassword}</tg-spoiler>\n\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."⚠️ <b>Muhim!</b>\n"
            ."• Kirgandan keyin parolni o'zgartiring\n"
            ."• Parolni hech kimga bermang\n"
            ."• Faqat o'zingiz ishlating";

        $telegram->sendMessage((int) $user->telegram_chat_id, $text);

        return redirect()
            ->route('user')
            ->with('success', "{$user->name} uchun vaqtincha parol yaratildi va Telegram ga yuborildi.")
            ->with('toast_type', 'success');
    }

    // =========================================================================
    // Yordamchi metodlar
    // =========================================================================

    private function findUserByLoginIdentifier(string $identifier): ?User
    {
        $identifier = trim($identifier);
        if ($identifier === '') {
            return null;
        }

        if (str_contains($identifier, '@')) {
            $email = $this->normalizeEmail($identifier);

            return User::query()->whereRaw('LOWER(email) = ?', [$email])->first();
        }

        $phone = $this->normalizePhone($identifier);

        return User::query()->where('phone', $phone)->first();
    }

    private function getActiveOnboarding(Request $request): ?array
    {
        $data = $request->session()->get('social_onboarding');
        if (! is_array($data) || empty($data['provider'])) {
            return null;
        }

        $createdAt = (int) ($data['created_at'] ?? 0);
        if ($createdAt > 0 && (now()->timestamp - $createdAt) > self::ONBOARDING_TTL_SECONDS) {
            $request->session()->forget('social_onboarding');

            return null;
        }

        return $data;
    }

    /**
     * Google yoki Telegram ismini User::nameValidationRules() formatiga mos tozalash.
     *
     * @return array{0: string, 1: string}
     */
    private function extractSafeNameParts(string $given, string $family, string $full): array
    {
        $clean = static function (string $value): string {
            $value = preg_replace('/[^\p{L}\s\'\-\.]/u', '', trim($value)) ?? '';
            $value = preg_replace('/\s+/', ' ', trim($value)) ?? '';

            return mb_substr($value, 0, 120);
        };

        $first = $clean($given);
        $last = $clean($family);

        if ($first === '' && $full !== '') {
            $parts = preg_split('/\s+/', $clean($full)) ?: [];
            $first = $parts[0] ?? '';
            if ($last === '' && count($parts) > 1) {
                $last = implode(' ', array_slice($parts, 1));
            }
        }

        return [$first, $last];
    }

    private function googleOAuthConfigured(): bool
    {
        return filled(config('services.google.client_id'))
            && filled(config('services.google.client_secret'));
    }

    private function telegramAuthConfigured(): bool
    {
        return filled(config('telegram.bot_token'))
            && filled(config('telegram.bot_username'));
    }

    private function googleRedirectUri(): string
    {
        $configured = trim((string) config('services.google.redirect', ''));
        if ($configured !== '' && (! app()->environment('production') || ! str_contains($configured, 'localhost'))) {
            return $configured;
        }

        return route('auth.google.callback');
    }

    private function createTelegramVerification(string $purpose, string $email, string $phone, array $payload = []): string
    {
        if ($email !== '') {
            TelegramVerification::query()
                ->where('email', $email)
                ->where('purpose', $purpose)
                ->where('status', TelegramVerification::STATUS_PENDING)
                ->update(['status' => TelegramVerification::STATUS_EXPIRED]);
        }

        $token = Str::random(config('telegram.token_length', 40));

        $verificationCode = null;
        if ($purpose === TelegramVerification::PURPOSE_PASSWORD_RESET) {
            $verificationCode = (string) random_int(100000, 999999);
        }

        TelegramVerification::create([
            'token' => $token,
            'verification_code' => $verificationCode,
            'purpose' => $purpose,
            'email' => $email,
            'phone' => $phone,
            'session_payload' => $payload,
            'status' => TelegramVerification::STATUS_PENDING,
            'expires_at' => now()->addMinutes(config('telegram.expires_minutes', 15)),
        ]);

        return $token;
    }

    // =========================================================================
    // Email OTP (Kirish, Ro'yxatdan o'tish va Parolni tiklash)
    // =========================================================================

    private function issueAndSendOtp(string $email, string $purpose, array $meta = []): void
    {
        if (! $this->mailDeliveryEnabled()) {
            throw new \RuntimeException('Mail delivery is disabled.');
        }

        $code = (string) random_int(100000, 999999);

        OneTimeCode::query()
            ->where('email', $email)
            ->where('purpose', $purpose)
            ->delete();

        OneTimeCode::create([
            'email' => $email,
            'purpose' => $purpose,
            'code_hash' => Hash::make($code),
            'expires_at' => now()->addMinutes(10),
            'meta' => $meta,
        ]);

        [$subject, $title, $description, $actionHtml] = match ($purpose) {
            OneTimeCode::PURPOSE_LOGIN => [
                '81-IDUM — Tizimga kirish kodi',
                'Tizimga kirishni tasdiqlang',
                '81-IDUM platformasiga kirish uchun quyidagi 6 xonali tasdiqlash kodini kiriting.',
                '',
            ],
            OneTimeCode::PURPOSE_REGISTER => [
                "81-IDUM — Ro'yxatdan o'tish kodi",
                'Email manzilingizni tasdiqlang',
                "81-IDUM platformasida ro'yxatdan o'tishni yakunlash uchun quyidagi 6 xonali kodni kiriting.",
                '',
            ],
            default => [
                '81-IDUM — Parolni tiklash kodi',
                'Parolni yangilang',
                "Parolni yangilash uchun quyidagi 6 xonali kodni kiriting. Agar kodni admin yuborgan bo'lsa ham, shu kod ishlaydi.",
                '
                    <p style="margin:16px 0 0;text-align:center;">
                      <a href="'.e(route('password.reset.form', ['email' => $email])).'" style="display:inline-block;padding:10px 18px;border-radius:10px;background:#2563eb;color:#ffffff;text-decoration:none;font-weight:700;">
                        Parolni yangilash oynasini ochish
                      </a>
                    </p>
                ',
            ],
        };

        $html = '
            <div style="background:#f3f6fb;padding:24px 12px;font-family:Arial,sans-serif;">
              <div style="max-width:520px;margin:0 auto;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e5e7eb;">
                <div style="background:linear-gradient(135deg,#0ea5e9,#2563eb);padding:18px 20px;color:#fff;">
                  <h1 style="margin:0;font-size:20px;line-height:1.3;">81-IDUM</h1>
                  <p style="margin:6px 0 0;font-size:13px;opacity:.95;">Xavfsizlik tasdiqlash xabari</p>
                </div>
                <div style="padding:22px 20px;color:#111827;">
                  <h2 style="margin:0 0 10px;font-size:18px;">'.$title.'</h2>
                  <p style="margin:0 0 16px;color:#4b5563;font-size:14px;line-height:1.6;">
                    '.$description.'
                  </p>
                  <div style="text-align:center;margin:18px 0 16px;">
                    <span style="display:inline-block;letter-spacing:6px;font-weight:700;font-size:30px;padding:12px 18px;border-radius:10px;background:#eef2ff;color:#1d4ed8;">'.$code.'</span>
                  </div>
                  '.$actionHtml.'
                  <p style="margin:12px 0 0;color:#dc2626;font-size:13px;font-weight:600;">Kod 10 daqiqa amal qiladi.</p>
                  <p style="margin:14px 0 0;color:#6b7280;font-size:12px;line-height:1.6;">
                    Agar bu amalni siz bajarmagan bo\'lsangiz, ushbu xabarni e\'tiborsiz qoldiring.
                  </p>
                </div>
              </div>
            </div>
        ';

        Mail::html((string) $html, static function ($message) use ($email, $subject) {
            $message->to($email)->subject($subject);
        });

        RateLimiter::hit($this->otpResendLimiterKey($email, $purpose), self::OTP_RESEND_COOLDOWN_SECONDS);
    }

    private function isValidOtp(?OneTimeCode $otp, string $code): bool
    {
        if (! $otp) {
            return false;
        }

        if (! $otp->expires_at || now()->greaterThan($otp->expires_at)) {
            return false;
        }

        return Hash::check($code, $otp->code_hash);
    }

    private function canSendOtpNow(string $email, string $purpose): bool
    {
        return ! RateLimiter::tooManyAttempts($this->otpResendLimiterKey($email, $purpose), 1);
    }

    private function otpResendCooldownSecondsLeft(string $email, string $purpose): int
    {
        return RateLimiter::availableIn($this->otpResendLimiterKey($email, $purpose));
    }

    private function otpVerifySecondsLeft(string $email, string $purpose): int
    {
        return RateLimiter::availableIn($this->otpVerifyLimiterKey($email, $purpose));
    }

    private function otpResendLimiterKey(string $email, string $purpose): string
    {
        return 'otp-send:'.$purpose.':'.strtolower($email);
    }

    private function otpVerifyLimiterKey(string $email, string $purpose): string
    {
        return 'otp-verify:'.$purpose.':'.strtolower($email);
    }

    private function issuePasswordResetOtp(User $user, array $extraMeta = []): void
    {
        $this->issueAndSendOtp((string) $user->email, OneTimeCode::PURPOSE_PASSWORD_RESET, array_merge([
            'user_id' => (int) $user->id,
        ], $extraMeta));
    }

    private function mailDeliveryEnabled(): bool
    {
        return (bool) config('mail.enabled', true)
            && (bool) config('mail.code_delivery_enabled', false)
            && $this->mailConfigurationReady();
    }

    private function mailDeliveryDisabledMessage(): string
    {
        return 'Emailga kod yuborish hozircha yoqilmagan. Telefon raqami yoki Telegram orqali kiring.';
    }

    private function logOtpSendFailure(string $message, \Throwable $e, array $context = []): void
    {
        Log::error($message, array_merge($context, [
            'error' => $e->getMessage(),
            'exception' => $e::class,
            'mail' => $this->mailDebugContext(),
        ]));
    }

    private function mailDebugContext(): array
    {
        $defaultMailer = (string) config('mail.default', 'smtp');
        $mailerConfig = (array) config("mail.mailers.{$defaultMailer}", []);

        return [
            'default' => $defaultMailer,
            'host' => $mailerConfig['host'] ?? null,
            'port' => $mailerConfig['port'] ?? null,
            'encryption' => $mailerConfig['encryption'] ?? null,
            'timeout' => $mailerConfig['timeout'] ?? null,
            'local_domain' => $mailerConfig['local_domain'] ?? null,
            'from_address' => config('mail.from.address'),
            'from_name' => config('mail.from.name'),
            'resend_api_key_configured' => $this->hasConfiguredResendApiKey(),
            'username_configured' => filled($mailerConfig['username'] ?? null),
            'password_configured' => filled($mailerConfig['password'] ?? null),
        ];
    }

    private function mailConfigurationReady(): bool
    {
        $defaultMailer = (string) config('mail.default', 'smtp');

        return match ($defaultMailer) {
            'resend' => $this->hasConfiguredResendApiKey(),
            'smtp' => filled(config('mail.mailers.smtp.host'))
                && (app()->environment(['local', 'testing'])
                    || (filled(config('mail.mailers.smtp.username')) && filled(config('mail.mailers.smtp.password')))),
            'log', 'array' => app()->environment(['local', 'testing']),
            default => true,
        };
    }

    private function hasConfiguredResendApiKey(): bool
    {
        $apiKey = trim((string) (config('resend.api_key') ?? config('services.resend.key') ?? ''));

        if ($apiKey === '' || ! str_starts_with($apiKey, 're_')) {
            return false;
        }

        $normalizedKey = strtolower($apiKey);

        return ! str_contains($normalizedKey, 'sizning_kalitingiz')
            && ! str_contains($normalizedKey, 'your_key')
            && ! str_contains($normalizedKey, 'your-api-key');
    }

    private function normalizeEmail(string $email): string
    {
        return strtolower(trim($email));
    }

    private function normalizePhone(string $phone): string
    {
        $phone = preg_replace('/[\s\-\(\)\.]/', '', $phone);

        if (! str_starts_with($phone, '+')) {
            if (str_starts_with($phone, '998')) {
                $phone = '+'.$phone;
            } elseif (str_starts_with($phone, '8') && strlen($phone) === 9) {
                $phone = '+998'.substr($phone, 1);
            } elseif (strlen($phone) === 9 && preg_match('/^\d{9}$/', $phone)) {
                $phone = '+998'.$phone;
            }
        }

        return $phone;
    }
}

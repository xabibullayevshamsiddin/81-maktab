<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthController::class, 'login'])->name('login');
    Route::post('authenticate', [AuthController::class, 'authenticate'])->middleware('throttle:10,1')->name('authenticate');

    // Login 2FA — Telegramga 6 xonali kod orqali kirish
    Route::get('login/verify', [AuthController::class, 'showLoginVerifyForm'])->name('login.verify.form');
    Route::post('login/verify', [AuthController::class, 'verifyLoginCode'])->middleware('throttle:10,1')->name('login.verify.check');
    Route::post('login/verify/resend', [AuthController::class, 'resendLoginCode'])->middleware('throttle:6,1')->name('login.verify.resend');

    // Google OAuth orqali kirish / ro'yxatdan o'tish
    Route::get('auth/google', [AuthController::class, 'redirectToGoogle'])->name('auth.google.redirect');
    Route::get('auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');

    // Email (Gmail) 6 xonali kod orqali kirish / ro'yxatdan o'tish
    Route::get('login/email-code', [AuthController::class, 'showEmailCodeForm'])->name('login.email-code.form');
    Route::post('login/email-code/send', [AuthController::class, 'sendEmailLoginCode'])->middleware('throttle:6,1')->name('login.email-code.send');
    Route::get('login/email-code/verify', [AuthController::class, 'showEmailCodeVerifyForm'])->name('login.email-code.verify.form');
    Route::post('login/email-code/verify', [AuthController::class, 'verifyEmailLoginCode'])->middleware('throttle:10,1')->name('login.email-code.verify');
    Route::post('login/email-code/resend', [AuthController::class, 'resendEmailLoginCode'])->middleware('throttle:6,1')->name('login.email-code.resend');

    // Telegram orqali bir bosishda kirish / ro'yxatdan o'tish
    Route::post('login/telegram', [AuthController::class, 'startTelegramLogin'])->middleware('throttle:10,1')->name('login.telegram.start');

    // Yangi Google / Email / Telegram foydalanuvchisi uchun tezkor profil yakunlash
    Route::get('auth/complete-profile', [AuthController::class, 'showCompleteProfileForm'])->name('auth.complete-profile.form');
    Route::post('auth/complete-profile', [AuthController::class, 'storeCompleteProfile'])->middleware('throttle:10,1')->name('auth.complete-profile.store');

    // Telegram tasdiqlash — login va register uchun umumiy
    Route::get('telegram-verify/{token}', [AuthController::class, 'showTelegramVerify'])->name('telegram.verify');

    Route::get('register', [AuthController::class, 'register'])->name('register');
    Route::post('register', [AuthController::class, 'registerStore'])->middleware('throttle:6,1')->name('register.store');

    // Email orqali ro'yxatdan o'tish tasdiqlash kodi
    Route::get('register/verify-email', [AuthController::class, 'showRegisterEmailVerifyForm'])->name('register.verify-email.form');
    Route::post('register/verify-email', [AuthController::class, 'verifyRegisterEmailCode'])->middleware('throttle:10,1')->name('register.verify-email.check');
    Route::post('register/verify-email/resend', [AuthController::class, 'resendRegisterEmailCode'])->middleware('throttle:6,1')->name('register.verify-email.resend');

    Route::get('forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot.form');
    Route::post('forgot-password', [AuthController::class, 'sendPasswordResetCode'])->middleware('throttle:6,1')->name('password.forgot.send');
    Route::get('reset-password', [AuthController::class, 'showPasswordResetForm'])->name('password.reset.form');
    Route::post('reset-password', [AuthController::class, 'resetPassword'])->middleware('throttle:15,1')->name('password.reset');
    Route::post('reset-password/resend', [AuthController::class, 'resendPasswordResetCode'])->middleware('throttle:6,1')->name('password.reset.resend');
});

Route::post('logout', [AuthController::class, 'logout'])->name('logout');

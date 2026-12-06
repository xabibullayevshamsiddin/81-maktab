<?php

use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DailyTaskController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\ExamImportController;
use App\Http\Controllers\FamilyLinkController;
use App\Http\Controllers\FeatureRequestController;
use App\Http\Controllers\GradeSelectionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ResultController;
use App\Http\Controllers\SuperAdminClaimController;
use App\Http\Controllers\TeacherEnrollmentController;
use App\Http\Controllers\TeacherExamController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::get('super-admin/claim/{token}', SuperAdminClaimController::class)
        ->middleware('throttle:10,1')
        ->name('super-admin.claim');

    Route::get('chat/status', [ChatController::class, 'status'])
        ->name('chat.status');
    Route::get('chat/messages', [ChatController::class, 'messages'])
        ->name('chat.messages');
    Route::get('chat/user/{user}/preview', [ChatController::class, 'userPreview'])
        ->middleware('throttle:60,1')
        ->name('chat.user.preview');
    Route::post('chat/user/{user}/deactivate', [ChatController::class, 'superAdminDeactivateUser'])
        ->middleware('active')
        ->middleware('throttle:30,1')
        ->name('chat.user.deactivate');
    Route::post('chat/user/{user}/activate', [ChatController::class, 'superAdminActivateUser'])
        ->middleware('active')
        ->middleware('throttle:30,1')
        ->name('chat.user.activate');
    Route::post('chat/send', [ChatController::class, 'send'])->middleware(['throttle:chat-send', 'active'])->name('chat.send');
    Route::delete('chat/{chatMessage}', [ChatController::class, 'destroy'])->middleware(['active'])->name('chat.destroy');
    Route::delete('chat', [ChatController::class, 'clearAll'])->middleware(['active'])->name('chat.clear');
    Route::post('chat/block/{user}', [ChatController::class, 'blockUser'])->middleware(['active'])->name('chat.block');

    Route::middleware('page.lock')->group(function () {
        Route::get('profile', [ProfileController::class, 'show'])->name('profile.show');
        Route::get('profile/sinfni-tanlash', [GradeSelectionController::class, 'show'])->name('profile.grade-selection.show');
        Route::put('profile/sinfni-tanlash', [GradeSelectionController::class, 'update'])->name('profile.grade-selection.update');
        Route::get('profile/bookmarks', [BookmarkController::class, 'index'])->name('profile.bookmarks.index');
        Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('profile/appearance', [ProfileController::class, 'updateAppearance'])->name('profile.update-appearance');
        Route::get('profile/natijalar', [ProfileController::class, 'resultsIndex'])->name('profile.results.index');
        Route::get('profile/results', [ProfileController::class, 'resultsIndex']);
        Route::get('profile/natijalar/export', [ProfileController::class, 'exportResults'])->name('profile.results.export');
        Route::get('profile/results/export', [ProfileController::class, 'exportResults']);
        Route::get('profile/natijalar/{result}/export', [ProfileController::class, 'exportSingleResult'])
            ->whereNumber('result')
            ->name('profile.results.single.export');
        Route::get('profile/results/{result}/export', [ProfileController::class, 'exportSingleResult'])
            ->whereNumber('result');
        // Xavfsizlik: email faqat parol + yangi manzilga yuborilgan kod bilan o'zgaradi; 2FA sozlamasi.
        Route::middleware('active')->controller(\App\Http\Controllers\ProfileSecurityController::class)->group(function (): void {
            Route::put('profile/email', 'requestEmailChange')->middleware('throttle:6,1')->name('profile.email.update');
            Route::post('profile/email/confirm', 'confirmEmailChange')->middleware('throttle:10,1')->name('profile.email.confirm');
            Route::post('profile/email/cancel', 'cancelEmailChange')->name('profile.email.cancel');
            Route::post('profile/two-factor/start', 'startTwoFactor')->middleware('throttle:6,1')->name('profile.two-factor.start');
            Route::post('profile/two-factor/confirm', 'confirmTwoFactor')->middleware('throttle:10,1')->name('profile.two-factor.confirm');
            Route::post('profile/two-factor/cancel', 'cancelTwoFactorSetup')->name('profile.two-factor.cancel');
            Route::post('profile/two-factor/disable', 'disableTwoFactor')->middleware('throttle:6,1')->name('profile.two-factor.disable');
            Route::post('profile/two-factor/forget-devices', 'forgetDevices')->name('profile.two-factor.forget-devices');
        });
        Route::post('profile/phone/request', [ProfileController::class, 'requestPhoneChange'])->middleware('active')->name('profile.phone.request');
        Route::post('profile/phone/verify', [ProfileController::class, 'verifyPhoneChange'])->middleware('active')->name('profile.phone.verify');
        Route::post('profile/phone/resend', [ProfileController::class, 'resendPhoneChange'])->middleware('active')->name('profile.phone.resend');
        Route::post('profile/phone/cancel', [ProfileController::class, 'cancelPhoneChange'])->middleware('active')->name('profile.phone.cancel');
        Route::post('profile/password/confirm', [ProfileController::class, 'confirmPasswordChange'])->middleware('active')->name('profile.password.confirm');
        Route::post('profile/password/update', [ProfileController::class, 'updatePassword'])->middleware('active')->name('profile.password.update');

        // Ota-ona ↔ Farzand bog'lash
        Route::post('profile/family/generate-code', [FamilyLinkController::class, 'generateCode'])->middleware('active')->name('profile.family.generate-code');
        Route::post('profile/family/link', [FamilyLinkController::class, 'linkByCode'])->middleware('active')->name('profile.family.link');
        Route::delete('profile/family/{linkUserId}', [FamilyLinkController::class, 'unlink'])->middleware('active')->name('profile.family.unlink');

        // Ota-ona xush kelish modalini yopish
        Route::post('profile/dismiss-parent-welcome', function (\Illuminate\Http\Request $request) {
            $request->session()->forget('show_parent_welcome');
            return response()->json(['ok' => true]);
        })->middleware('active')->name('profile.dismiss-parent-welcome');

        Route::post('feature-requests', [FeatureRequestController::class, 'store'])->middleware('active')->name('feature-requests.store');
        Route::post('feature-requests/{featureRequest}/vote', [FeatureRequestController::class, 'vote'])->middleware('active')->name('feature-requests.vote');
        Route::post('feature-requests/{featureRequest}/replies', [FeatureRequestController::class, 'storeReply'])
            ->middleware(['active', 'role:super_admin,admin,moderator'])
            ->name('feature-requests.replies.store');
        Route::delete('feature-request-replies/{reply}', [FeatureRequestController::class, 'destroyReply'])
            ->middleware('active')
            ->name('feature-requests.replies.destroy');
        Route::delete('feature-requests/{featureRequest}', [FeatureRequestController::class, 'destroy'])->middleware('active')->name('feature-requests.destroy');
    }); // end profile + feature-requests page.lock group

    Route::get('profile/exams/results/{result}', [TeacherExamController::class, 'showResult'])
        ->whereNumber('result')
        ->name('profile.exams.results.show');
    Route::get('profile/exams/results/export', [TeacherExamController::class, 'exportResults'])->middleware('active')->name('profile.exams.results.export');
    Route::get('profile/exams/result/export', [TeacherExamController::class, 'exportResults'])->middleware('active');

    Route::middleware(['active', 'role:super_admin,admin,editor,moderator,teacher', 'page.lock'])->group(function () {
        Route::get('profile/exams', [TeacherExamController::class, 'index'])->name('profile.exams.index');
        Route::get('profile/exams/create', [TeacherExamController::class, 'create'])->name('profile.exams.create');
        Route::post('profile/exams', [TeacherExamController::class, 'store'])->name('profile.exams.store');
        Route::get('profile/exams/{exam}/edit', [TeacherExamController::class, 'edit'])->name('profile.exams.edit');
        Route::put('profile/exams/{exam}', [TeacherExamController::class, 'update'])->name('profile.exams.update');
        Route::delete('profile/exams/{exam}', [TeacherExamController::class, 'destroy'])->name('profile.exams.destroy');

        Route::get('profile/exams/{exam}/questions', [TeacherExamController::class, 'questionsIndex'])->name('profile.exams.questions.index');
        Route::get('profile/exams/{exam}/questions/create', [TeacherExamController::class, 'questionCreate'])->name('profile.exams.questions.create');
        Route::post('profile/exams/{exam}/questions', [TeacherExamController::class, 'questionStore'])->name('profile.exams.questions.store');
        Route::get('profile/exams/{exam}/questions/{question}/edit', [TeacherExamController::class, 'questionEdit'])->name('profile.exams.questions.edit');
        Route::put('profile/exams/{exam}/questions/{question}', [TeacherExamController::class, 'questionUpdate'])->name('profile.exams.questions.update');
        Route::delete('profile/exams/{exam}/questions/{question}', [TeacherExamController::class, 'questionDestroy'])->name('profile.exams.questions.destroy');

        // Fayldan savol importi (PDF/DOCX/TXT/rasm) -> preview -> saqlash
        Route::get('profile/exams/{exam}/import', [ExamImportController::class, 'create'])->name('profile.exams.import.create');
        Route::post('profile/exams/{exam}/import', [ExamImportController::class, 'store'])->middleware('throttle:20,10')->name('profile.exams.import.store');
        Route::get('profile/exams/{exam}/import/{import}', [ExamImportController::class, 'show'])->whereNumber('import')->name('profile.exams.import.show');
        Route::put('profile/exams/{exam}/import/{import}', [ExamImportController::class, 'update'])->whereNumber('import')->name('profile.exams.import.update');
        Route::delete('profile/exams/{exam}/import/{import}', [ExamImportController::class, 'destroy'])->whereNumber('import')->name('profile.exams.import.destroy');
        Route::get('profile/exams/{exam}/import/{import}/images/{key}', [ExamImportController::class, 'image'])->whereNumber('import')->where('key', 'q[0-9]+')->name('profile.exams.import.image');

        Route::get('profile/exams/results', [TeacherExamController::class, 'results'])->name('profile.exams.results');
        Route::post('profile/exams/results/{result}/grade/{answer}', [TeacherExamController::class, 'gradeTextAnswer'])
            ->whereNumber('result')
            ->whereNumber('answer')
            ->name('profile.exams.grade');
    });

    Route::post('kunlik-vazifalar/{dailyTask}/step', [DailyTaskController::class, 'step'])
        ->middleware(['active', 'throttle:60,1'])
        ->whereNumber('dailyTask')
        ->name('daily-tasks.step');
    Route::post('kunlik-vazifalar/{dailyTask}/tick', [DailyTaskController::class, 'tick'])
        ->middleware(['active', 'throttle:120,1'])
        ->whereNumber('dailyTask')
        ->name('daily-tasks.tick');
    Route::post('kunlik-vazifalar/{dailyTask}/claim', [DailyTaskController::class, 'claim'])
        ->middleware(['active', 'throttle:30,1'])
        ->whereNumber('dailyTask')
        ->name('daily-tasks.claim');

    Route::get('profile/kurs-arizalari', [TeacherEnrollmentController::class, 'index'])->middleware('active')->name('teacher.enrollments.index');
    Route::post('profile/kurs-arizalari/{enrollment}/tasdiqlash', [TeacherEnrollmentController::class, 'approve'])->middleware('active')->name('teacher.enrollments.approve');
    Route::post('profile/kurs-arizalari/{enrollment}/rad-etish', [TeacherEnrollmentController::class, 'reject'])->middleware('active')->name('teacher.enrollments.reject');
    Route::delete('profile/kurs-arizalari/{enrollment}', [TeacherEnrollmentController::class, 'destroy'])->middleware('active')->name('teacher.enrollments.destroy');

    Route::middleware('page.lock')->group(function () {
        Route::get('exams', [ExamController::class, 'index'])->name('exam.index');
        Route::get('exams/{exam}', [ExamController::class, 'startPage'])->name('exam.start.page');
        Route::post('exams/{exam}/start', [ExamController::class, 'start'])->name('exam.start');
        Route::get('exam-session/{result}', [ExamController::class, 'session'])->name('exam.session');
        Route::post('exam-session/{result}/answer', [ExamController::class, 'answer'])->name('exam.answer');
        Route::post('exam-session/{result}/violation', [ExamController::class, 'reportViolation'])
            ->middleware(['throttle:90,1'])
            ->name('exam.violation');
        Route::post('exam-session/{result}/submit', [ExamController::class, 'submit'])->name('exam.submit');
        Route::get('exam-results/{result}', [ResultController::class, 'show'])->name('exam.result.show');
    });
});

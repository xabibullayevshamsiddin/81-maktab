<?php

use App\Http\Controllers\AdminAiReviewController;
use App\Http\Controllers\AdminAnalyticsController;
use App\Http\Controllers\AdminAuditLogController;
use App\Http\Controllers\AdminCalendarEventController;
use App\Http\Controllers\AdminCommentController;
use App\Http\Controllers\AdminTelegramChannelController;
use App\Http\Controllers\AdminContactMessageController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminCourseController;
use App\Http\Controllers\AdminCourseEnrollmentController;
use App\Http\Controllers\AdminDailyTaskController;
use App\Http\Controllers\AdminExamController;
use App\Http\Controllers\AdminMaintenanceController;
use App\Http\Controllers\AdminQuestionController;
use App\Http\Controllers\AdminSchoolClassController;
use App\Http\Controllers\AdminSettingsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ExamImportController;
use App\Http\Controllers\FeatureRequestController;
use App\Http\Controllers\AdminGuideCategoryController;
use App\Http\Controllers\AdminGuideController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\TeacherCourseController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth', 'active', 'role:super_admin,admin,editor,moderator'])->group(function () {
    Route::get('dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
});

Route::prefix('admin')->middleware(['auth', 'active', 'role:super_admin,admin'])->group(function () {
    Route::get('user', [AdminController::class, 'user'])->name('user');
    Route::put('user/{user}', [AdminController::class, 'updateUser'])->name('user.update');
    Route::delete('user/{user}', [AdminController::class, 'destroyUser'])->name('user.destroy');
    Route::get('user/{user}/details', [AdminController::class, 'userDetails'])->name('user.details');
    Route::post('user/{user}/password-reset', [AuthController::class, 'adminSendPasswordReset'])->name('user.password-reset.send');
    Route::post('user/{user}/temp-password', [AuthController::class, 'adminGenerateTempPassword'])->name('user.temp-password.generate');
    Route::post('user/{user}/send-telegram', [AdminController::class, 'sendTelegramMessage'])->name('user.send-telegram');
    Route::post('user/{user}/block', [AdminController::class, 'blockUser'])->name('user.block');
    Route::post('user/{user}/unblock', [AdminController::class, 'unblockUser'])->name('user.unblock');
    Route::post('user/{user}/course-open/approve', [AdminController::class, 'approveCourseOpenRequest'])->name('user.course-open.approve');
    Route::post('user/{user}/course-open/reject', [AdminController::class, 'rejectCourseOpenRequest'])->name('user.course-open.reject');
});

Route::middleware(['auth', 'active', 'role:super_admin,admin'])->group(function () {
    Route::post('feature-requests/{featureRequest}/status', [FeatureRequestController::class, 'updateStatus'])->name('feature-requests.status');
    Route::get('admin/school-classes', [AdminSchoolClassController::class, 'index'])->name('admin.school-classes.index');
    Route::post('admin/school-classes', [AdminSchoolClassController::class, 'store'])->name('admin.school-classes.store');
    Route::delete('admin/school-classes/{schoolClass}', [AdminSchoolClassController::class, 'destroy'])->name('admin.school-classes.destroy');
    Route::post('admin/school-classes/promote', [AdminSchoolClassController::class, 'promote'])->name('admin.school-classes.promote');
    Route::patch('admin/school-classes/{schoolClass}/capacity', [AdminSchoolClassController::class, 'updateCapacity'])->name('admin.school-classes.update-capacity');
    Route::patch('admin/school-classes/{schoolClass}/activate', [AdminSchoolClassController::class, 'activate'])->name('admin.school-classes.activate');
});

Route::prefix('admin')->middleware(['auth', 'active', 'role:super_admin,admin,editor,moderator'])->group(function () {
    Route::middleware('role:super_admin,admin,editor')->group(function () {
        Route::resource('posts', PostController::class);
        Route::resource('categories', CategoryController::class)->except('show');
        Route::resource('calendar-events', AdminCalendarEventController::class)->except(['show']);

        // Video qo'llanmalar
        Route::resource('guides', AdminGuideController::class)->except(['show'])->names('admin.guides');
        Route::patch('guides/{guide}/publish', [AdminGuideController::class, 'togglePublish'])->name('admin.guides.publish');
        Route::post('guide-categories', [AdminGuideCategoryController::class, 'store'])->name('admin.guide-categories.store');
        Route::put('guide-categories/{guideCategory}', [AdminGuideCategoryController::class, 'update'])->name('admin.guide-categories.update');
        Route::delete('guide-categories/{guideCategory}', [AdminGuideCategoryController::class, 'destroy'])->name('admin.guide-categories.destroy');
    });

    Route::middleware('role:super_admin,admin,moderator')->group(function () {
        Route::get('contact-messages', [AdminContactMessageController::class, 'index'])->name('admin.contact-messages.index');
        Route::get('contact-messages/{contactMessage}', [AdminContactMessageController::class, 'show'])->name('admin.contact-messages.show');
        Route::post('contact-messages/{contactMessage}/read', [AdminContactMessageController::class, 'markRead'])->name('admin.contact-messages.read');
        Route::post('contact-messages/{contactMessage}/block', [AdminContactMessageController::class, 'block'])->name('admin.contact-messages.block');
        Route::post('contact-messages/{contactMessage}/unblock', [AdminContactMessageController::class, 'unblock'])->name('admin.contact-messages.unblock');
        Route::delete('contact-messages/{contactMessage}', [AdminContactMessageController::class, 'destroy'])->name('admin.contact-messages.destroy');

        Route::get('ai-reviews', [AdminAiReviewController::class, 'index'])->name('admin.ai-reviews.index');
        Route::delete('ai-reviews/{interaction}', [AdminAiReviewController::class, 'destroy'])->name('admin.ai-reviews.destroy');
        Route::delete('ai-reviews', [AdminAiReviewController::class, 'destroyUnhelpful'])->name('admin.ai-reviews.destroy-unhelpful');
    });

    Route::middleware('role:super_admin,admin,moderator')->group(function () {
        Route::get('comments', [AdminCommentController::class, 'index'])->name('admin.comments.index');
        Route::get('comments/{type}/{id}/edit', [AdminCommentController::class, 'edit'])
            ->where(['type' => 'post|teacher', 'id' => '[0-9]+'])
            ->name('admin.comments.edit');
        Route::put('comments/{type}/{id}', [AdminCommentController::class, 'update'])
            ->where(['type' => 'post|teacher', 'id' => '[0-9]+'])
            ->name('admin.comments.update');
        Route::delete('comments/{type}/{id}', [AdminCommentController::class, 'destroy'])
            ->where(['type' => 'post|teacher', 'id' => '[0-9]+'])
            ->name('admin.comments.destroy');
    });

    Route::middleware('role:super_admin,admin')->group(function () {
        Route::post('comments/users/{user}/block', [AdminCommentController::class, 'blockUser'])->name('admin.comments.block-user');
    });

    Route::middleware('role:super_admin,admin,editor')->group(function () {
        Route::resource('teachers', TeacherController::class);
    });

    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('exams', [AdminExamController::class, 'index'])->name('admin.exams.index');
        Route::get('exams/create', [AdminExamController::class, 'create'])->name('admin.exams.create');
        Route::post('exams', [AdminExamController::class, 'store'])->name('admin.exams.store');
        Route::get('exams/{exam}/edit', [AdminExamController::class, 'edit'])->name('admin.exams.edit');
        Route::put('exams/{exam}', [AdminExamController::class, 'update'])->name('admin.exams.update');
        Route::delete('exams/{exam}', [AdminExamController::class, 'destroy'])->name('admin.exams.destroy');

        Route::get('exams/{exam}/questions', [AdminQuestionController::class, 'index'])->name('admin.exams.questions.index');
        Route::get('exams/{exam}/questions/create', [AdminQuestionController::class, 'create'])->name('admin.exams.questions.create');
        Route::post('exams/{exam}/questions', [AdminQuestionController::class, 'store'])->name('admin.exams.questions.store');
        Route::get('exams/{exam}/questions/{question}/edit', [AdminQuestionController::class, 'edit'])->name('admin.exams.questions.edit');
        Route::put('exams/{exam}/questions/{question}', [AdminQuestionController::class, 'update'])->name('admin.exams.questions.update');
        Route::delete('exams/{exam}/questions/{question}', [AdminQuestionController::class, 'destroy'])->name('admin.exams.questions.destroy');
        Route::get('exams/{exam}/import', [ExamImportController::class, 'create'])->name('admin.exams.import.create');
        Route::post('exams/{exam}/import', [ExamImportController::class, 'store'])->middleware('throttle:20,10')->name('admin.exams.import.store');
        Route::get('exams/{exam}/import/{import}', [ExamImportController::class, 'show'])->whereNumber('import')->name('admin.exams.import.show');
        Route::put('exams/{exam}/import/{import}', [ExamImportController::class, 'update'])->whereNumber('import')->name('admin.exams.import.update');
        Route::delete('exams/{exam}/import/{import}', [ExamImportController::class, 'destroy'])->whereNumber('import')->name('admin.exams.import.destroy');
        Route::get('exams/{exam}/import/{import}/images/{key}', [ExamImportController::class, 'image'])->whereNumber('import')->where('key', 'q[0-9]+')->name('admin.exams.import.image');
        Route::get('exam-results', [AdminExamController::class, 'results'])->name('admin.exams.results');
        Route::get('exam-results/export', [AdminExamController::class, 'exportResults'])->name('admin.exams.results.export');
        Route::get('exams/results/export', [AdminExamController::class, 'exportResults']);
        Route::get('exam-results/{result}', [AdminExamController::class, 'showResult'])
            ->whereNumber('result')
            ->name('admin.exams.results.show');
        Route::post('exam-results/{result}/grade/{answer}', [AdminExamController::class, 'gradeTextAnswer'])
            ->whereNumber('result')
            ->whereNumber('answer')
            ->name('admin.exams.results.grade');
        Route::delete('exam-results/{result}', [AdminExamController::class, 'destroyResult'])
            ->whereNumber('result')
            ->name('admin.exams.results.destroy');

        Route::prefix('daily-tasks')->name('admin.daily-tasks.')->group(function () {
            Route::get('/', [AdminDailyTaskController::class, 'index'])->name('index');
            Route::get('create', [AdminDailyTaskController::class, 'create'])->name('create');
            Route::post('/', [AdminDailyTaskController::class, 'store'])->name('store');
            Route::get('{dailyTask}/edit', [AdminDailyTaskController::class, 'edit'])->whereNumber('dailyTask')->name('edit');
            Route::put('{dailyTask}', [AdminDailyTaskController::class, 'update'])->whereNumber('dailyTask')->name('update');
            Route::patch('{dailyTask}/toggle', [AdminDailyTaskController::class, 'toggle'])->whereNumber('dailyTask')->name('toggle');
            Route::delete('{dailyTask}', [AdminDailyTaskController::class, 'destroy'])->whereNumber('dailyTask')->name('destroy');
        });
    });

    Route::middleware('role:super_admin,admin')->prefix('telegram-channel')->name('admin.telegram-channel.')->group(function () {
        Route::get('/', [AdminTelegramChannelController::class, 'index'])->name('index');
        Route::put('/', [AdminTelegramChannelController::class, 'update'])->name('update');
        Route::post('link', [AdminTelegramChannelController::class, 'link'])->middleware('throttle:10,1')->name('link');
        Route::post('accept-pending', [AdminTelegramChannelController::class, 'acceptPending'])->name('accept-pending');
        Route::delete('link', [AdminTelegramChannelController::class, 'unlink'])->name('unlink');
        Route::post('webhook', [AdminTelegramChannelController::class, 'refreshWebhook'])->middleware('throttle:5,1')->name('webhook');
        Route::post('records/{record}/reimport', [AdminTelegramChannelController::class, 'reimport'])->middleware('throttle:30,1')->name('reimport');
        Route::delete('records/{record}', [AdminTelegramChannelController::class, 'remove'])->name('remove');
    });

    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('course-requests', [AdminCourseController::class, 'requests'])->name('admin.courses.requests');
        Route::get('courses', [AdminCourseController::class, 'index'])->name('admin.courses.index');
        Route::put('courses/{course}/status', [AdminCourseController::class, 'updateStatus'])->name('admin.courses.status');
        Route::get('courses/{course}/edit', [TeacherCourseController::class, 'edit'])->name('admin.courses.edit');
        Route::put('courses/{course}', [TeacherCourseController::class, 'update'])->name('admin.courses.update');
        Route::delete('courses/{course}', [TeacherCourseController::class, 'destroy'])->name('admin.courses.destroy');
        Route::get('courses/{course}/enrollments', [AdminCourseEnrollmentController::class, 'index'])->name('admin.courses.enrollments');
        Route::post('courses/{course}/enrollments/{enrollment}/approve', [AdminCourseEnrollmentController::class, 'approve'])->name('admin.courses.enrollments.approve');
        Route::post('courses/{course}/enrollments/{enrollment}/reject', [AdminCourseEnrollmentController::class, 'reject'])->name('admin.courses.enrollments.reject');
        Route::delete('courses/{course}/enrollments/{enrollment}', [AdminCourseEnrollmentController::class, 'destroy'])->name('admin.courses.enrollments.destroy');
    });

    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('course-enrollments', [AdminCourseEnrollmentController::class, 'indexAll'])->name('admin.course-enrollments.index');
    });

    Route::middleware('role:super_admin,admin')->prefix('analytics')->name('admin.analytics.')->group(function () {
        Route::get('/', [AdminAnalyticsController::class, 'index'])->name('index');
        Route::patch('errors/{errorLog}/resolve', [AdminAnalyticsController::class, 'toggleResolve'])->whereNumber('errorLog')->name('errors.resolve');
        Route::delete('errors/clear-resolved', [AdminAnalyticsController::class, 'clearResolved'])->name('errors.clear-resolved');
        Route::delete('errors/{errorLog}', [AdminAnalyticsController::class, 'destroyError'])->whereNumber('errorLog')->name('errors.destroy');
    });

    Route::middleware('role:super_admin')->group(function () {
        Route::get('audit-logs', [AdminAuditLogController::class, 'index'])->name('admin.audit-logs.index');
        Route::delete('audit-logs/prune', [AdminAuditLogController::class, 'prune'])->name('admin.audit-logs.prune');
        Route::get('settings', [AdminSettingsController::class, 'index'])->name('admin.settings.index');
        Route::put('settings', [AdminSettingsController::class, 'update'])->name('admin.settings.update');
        Route::post('settings/migrate', [AdminMaintenanceController::class, 'migrate'])->middleware('throttle:5,10')->name('admin.settings.migrate');
        Route::post('settings/telegram-backup-now', [AdminSettingsController::class, 'telegramBackupNow'])->name('admin.settings.telegram-backup-now');
        Route::post('settings/telegram-test-admin', [AdminSettingsController::class, 'telegramTestAdmin'])->name('admin.settings.telegram-test-admin');
        Route::post('settings/broadcast-telegram', [AdminSettingsController::class, 'broadcastTelegram'])->name('admin.settings.broadcast-telegram');
        Route::get('settings/broadcast-history', [AdminSettingsController::class, 'broadcastHistory'])->name('admin.settings.broadcast-history');
        Route::post('settings/announcement/deactivate', [AdminSettingsController::class, 'deactivateAnnouncement'])->name('admin.settings.announcement.deactivate');
        Route::get('settings/page-locks', [AdminSettingsController::class, 'pageLocks'])->name('admin.settings.page-locks');
        Route::post('settings/page-locks/lock', [AdminSettingsController::class, 'lockPage'])->name('admin.settings.page-locks.lock');
        Route::post('settings/page-locks/unlock', [AdminSettingsController::class, 'unlockPage'])->name('admin.settings.page-locks.unlock');
    });
});

// Eski /user havolalari yangi admin manziliga yo'naltiriladi
Route::redirect('user', '/admin/user');

// Eski /user/{id}/... sub-havolalari (block, unblock, temp-password, details, send-telegram, ...)
// yangi /admin/user/{id}/... manziliga o'tkaziladi. 307 — metod va so'rov tanasi saqlanadi.
Route::any('user/{path}', function (string $path) {
    $target = '/admin/user/' . $path;
    $query = request()->getQueryString();

    return redirect($query ? $target . '?' . $query : $target, 307);
})->where('path', '.*');

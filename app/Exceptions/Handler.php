<?php

namespace App\Exceptions;

use App\Services\SystemErrorTracker;
use App\Services\TelegramAdminToolkit;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\PostTooLargeException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * The list of the inputs that are never flashed to the session on validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register(): void
    {
        $this->reportable(function (Throwable $e) {
            if (
                $e instanceof ValidationException
                || $e instanceof AuthenticationException
                || $e instanceof AuthorizationException
                || $e instanceof ModelNotFoundException
                || $e instanceof TokenMismatchException
                || $e instanceof ExamAccessDeniedException
                || $e instanceof ExamResourceMismatchException
                || $e instanceof ExamStateException
                || ($e instanceof HttpExceptionInterface && $e->getStatusCode() < 500)
            ) {
                return;
            }

            try {
                app(SystemErrorTracker::class)->record($e);
            } catch (Throwable) {
                // Never cascade errors from analytics tracking
            }

            try {
                app(TelegramAdminToolkit::class)->notifyCriticalException($e);
            } catch (Throwable) {
                // Never cascade errors from Telegram alerting
            }
        });

        $this->reportable(function (ExamAccessDeniedException $exception): void {
            $request = request();

            Log::warning('exam.access_denied', [
                'message' => $exception->getMessage(),
                'url' => $request?->fullUrl(),
                'method' => $request?->method(),
                'user_id' => $request?->user()?->id,
            ]);
        });

        $this->reportable(function (ExamResourceMismatchException $exception): void {
            $request = request();

            Log::notice('exam.resource_mismatch', [
                'message' => $exception->getMessage(),
                'url' => $request?->fullUrl(),
                'method' => $request?->method(),
                'user_id' => $request?->user()?->id,
            ]);
        });

        $this->reportable(function (ExamStateException $exception): void {
            $request = request();

            Log::info('exam.invalid_state', [
                'message' => $exception->getMessage(),
                'url' => $request?->fullUrl(),
                'method' => $request?->method(),
                'user_id' => $request?->user()?->id,
            ]);
        });
    }

    public function render($request, Throwable $e)
    {
        if (
            $e instanceof AuthorizationException
            || $e instanceof ModelNotFoundException
            || $e instanceof TokenMismatchException
            || $e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException
            || ($e instanceof HttpExceptionInterface && in_array($e->getStatusCode(), [403, 404, 419, 429], true))
        ) {
            try {
                app(SystemErrorTracker::class)->record($e, $request);
            } catch (Throwable) {
                // Never cascade errors from analytics tracking
            }
        }

        if ($e instanceof \Illuminate\Http\Exceptions\ThrottleRequestsException && $request->is('ai-chat', 'ai-chat/*')) {
            if ($request->is('ai-chat/feedback')) {
                return response()->json([
                    'success' => false,
                    'message' => "Fikringizni hozir qabul qila olmadim — birozdan so'ng qayta yuboring.",
                ], 429);
            }

            return response()->json([
                'success' => false,
                'error' => "Bir zumda juda ko'p savol keldi. Iltimos, bir daqiqadan so'ng yana yozing.",
            ], 429);
        }

        if ($e instanceof \Illuminate\Session\TokenMismatchException) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Sessiya vaqti tugadi (419). Qayta urinib ko‘ring.'], 419);
            }

            if ($request->is('login/verify*')) {
                return redirect()->route('login')
                    ->withErrors(['phone' => 'Sessiya vaqti tugadi. Qayta kiring.'])
                    ->with('toast_type', 'error');
            }

            return redirect()->back()
                ->withInput($request->except(['_token', 'password', 'code']))
                ->withErrors(['error' => 'Sessiya vaqti tugadi (419). Qayta urinib ko‘ring.']);
        }

        if ($e instanceof PostTooLargeException && $request->is('admin/guides*')) {
            $maxMb = \App\Support\GuideVideoLimit::maxMb();

            return redirect()->back()->with(
                'error',
                "Qo'llanma saqlanmadi: video {$maxMb} MB dan katta (hosting cheklovi). "
                    ."Videoni YouTube'ga (Unlisted) yoki maktab Telegram kanaliga joylab, «Havola» usulini tanlang."
            );
        }

        if ($e instanceof PostTooLargeException) {
            $hint = 'OSPanel: «PHP» → loyiha uchun PHP versiyasi → «Sozlamalar» (yoki php.ini): '
                .'upload_max_filesize va post_max_size ni oshiring (masalan 512M). '
                .'post_max_size yuklanadigan fayldan katta bo‘lishi kerak (video + forma maydonlari).';

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'So‘rov hajmi juda katta. '.$hint,
                ], 413);
            }

            return redirect()->back()
                ->withInput($request->except(['image', 'video_file']))
                ->with(
                    'error',
                    'Post saqlanmadi: so‘rov hajmi juda katta. '.$hint
                        .' Katta videoni YouTube ga yuklab, shu yerga havola qoldirish yengilroq.'
                );
        }

        return parent::render($request, $e);
    }
}

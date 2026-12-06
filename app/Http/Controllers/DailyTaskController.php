<?php

namespace App\Http\Controllers;

use App\Models\DailyTask;
use App\Services\DailyTaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DailyTaskController extends Controller
{
    public function __construct(
        private readonly DailyTaskService $service,
    ) {}

    public function index(Request $request)
    {
        $user = $request->user();
        $today = $this->service->today();
        $selectedDate = $this->service->parseDate($request->query('date'));
        $isToday = $selectedDate->toDateString() === $today->toDateString();
        $isFuture = $selectedDate->gt($today);

        $snapshot = $this->service->daySnapshot($user, $selectedDate);
        $weekDays = $this->service->weeklyStrip($user, $selectedDate);
        $userStat = ($user && DailyTask::schemaReady())
            ? $this->service->getOrCreateUserStat($user)
            : null;
        $leaderboard = $this->service->leaderboard(10);

        return view('daily-tasks.index', [
            'user' => $user,
            'today' => $today,
            'selectedDate' => $selectedDate,
            'isToday' => $isToday,
            'isFuture' => $isFuture,
            'snapshot' => $snapshot,
            'weekDays' => $weekDays,
            'userStat' => $userStat,
            'leaderboard' => $leaderboard,
            'schemaReady' => DailyTask::schemaReady(),
        ]);
    }

    public function step(Request $request, DailyTask $dailyTask): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        abort_unless($dailyTask->is_active && $dailyTask->appliesToUser($user), 403);

        $validated = $request->validate([
            'delta' => ['nullable', 'integer', 'min:1', 'max:50'],
            'proof_note' => ['nullable', 'string', 'max:1000'],
        ]);

        if ($dailyTask->requires_proof && ! filled($validated['proof_note'] ?? null)) {
            $msg = 'Ushbu vazifa uchun qisqacha xulosa yoki hisobot yozing.';
            if ($request->expectsJson()) {
                return response()->json(['ok' => false, 'message' => $msg], 422);
            }

            return back()->with('error', $msg);
        }

        $progress = $this->service->stepProgress(
            $user,
            $dailyTask,
            (int) ($validated['delta'] ?? 1),
            $validated['proof_note'] ?? null
        );

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'status' => $progress->status,
                'current_count' => $progress->current_count,
                'target_count' => $progress->target_count,
                'percent' => $progress->percent($dailyTask),
                'is_done' => $progress->isDone(),
                'is_claimed' => $progress->isClaimed(),
            ]);
        }

        return back()->with('success', $progress->isDone()
            ? 'Vazifa bajarildi! Endi ⭐ mukofotni oling.'
            : 'Vazifa jarayoni saqlandi.');
    }

    public function tick(Request $request, DailyTask $dailyTask): JsonResponse
    {
        $user = $request->user();
        abort_unless($dailyTask->is_active && $dailyTask->appliesToUser($user), 403);

        $validated = $request->validate([
            'seconds' => ['required', 'integer', 'min:1', 'max:35'],
            'proof_note' => ['nullable', 'string', 'max:1000'],
        ]);

        $progress = $this->service->tickTimer(
            $user,
            $dailyTask,
            (int) $validated['seconds'],
            $validated['proof_note'] ?? null
        );

        return response()->json([
            'ok' => true,
            'status' => $progress->status,
            'elapsed_seconds' => $progress->elapsed_seconds,
            'target_seconds' => $dailyTask->targetDurationSeconds(),
            'percent' => $progress->percent($dailyTask),
            'is_done' => $progress->isDone(),
            'is_claimed' => $progress->isClaimed(),
        ]);
    }

    public function claim(Request $request, DailyTask $dailyTask): JsonResponse|RedirectResponse
    {
        $user = $request->user();
        abort_unless($dailyTask->appliesToUser($user), 403);

        $date = $this->service->parseDate($request->input('date'));
        $result = $this->service->claimReward($user, $dailyTask, $date);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => $result['ok'],
                'message' => $result['message'],
                'stars_earned' => $result['stars_earned'],
                'total_stars' => $result['stat']->total_stars,
                'current_streak' => $result['stat']->current_streak,
                'status' => $result['progress']->status,
            ], $result['ok'] ? 200 : 422);
        }

        return back()->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}

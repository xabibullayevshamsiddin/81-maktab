<?php

namespace App\Services;

use App\Models\DailyTask;
use App\Models\DailyTaskProgress;
use App\Models\DailyTaskUserStat;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\UserNotification;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class DailyTaskService
{
    public const TZ = 'Asia/Tashkent';

    public function today(): Carbon
    {
        return Carbon::now(self::TZ)->startOfDay();
    }

    public function parseDate(?string $raw): Carbon
    {
        if (filled($raw)) {
            try {
                return Carbon::createFromFormat('Y-m-d', trim($raw), self::TZ)->startOfDay();
            } catch (\Throwable) {
                // fallback to today
            }
        }

        return $this->today();
    }

    /**
     * Berilgan kun uchun foydalanuvchiga tegishli faol vazifalar ro'yxati.
     *
     * @return Collection<int, DailyTask>
     */
    public function tasksForDate(?User $user, Carbon $date): Collection
    {
        if (! DailyTask::schemaReady()) {
            return collect();
        }

        return DailyTask::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->filter(fn (DailyTask $task) => $task->appliesToDate($date) && $task->appliesToUser($user))
            ->values();
    }

    /**
     * Berilgan kun uchun vazifalar + foydalanuvchining bajarish holati.
     *
     * @return array{
     *   items: Collection<int, array<string, mixed>>,
     *   total_tasks: int,
     *   completed_tasks: int,
     *   claimed_tasks: int,
     *   total_possible_stars: int,
     *   earned_stars_today: int,
     *   overall_percent: int
     * }
     */
    public function daySnapshot(?User $user, Carbon $date): array
    {
        $tasks = $this->tasksForDate($user, $date);
        $dayStr = $date->toDateString();

        $progressMap = collect();
        if ($user && $tasks->isNotEmpty()) {
            $progressMap = DailyTaskProgress::query()
                ->where('user_id', $user->id)
                ->whereDate('task_date', $dayStr)
                ->whereIn('daily_task_id', $tasks->pluck('id'))
                ->get()
                ->keyBy('daily_task_id');
        }

        $items = $tasks->map(function (DailyTask $task) use ($progressMap) {
            /** @var DailyTaskProgress|null $progress */
            $progress = $progressMap->get($task->id);
            $percent = $progress ? $progress->percent($task) : 0;
            $status = $progress?->status ?? DailyTaskProgress::STATUS_IN_PROGRESS;

            return [
                'task' => $task,
                'progress' => $progress,
                'status' => $status,
                'percent' => $percent,
                'current_count' => (int) ($progress?->current_count ?? 0),
                'target_count' => max(1, (int) ($progress?->target_count ?? $task->target_count)),
                'elapsed_seconds' => (int) ($progress?->elapsed_seconds ?? 0),
                'target_seconds' => $task->targetDurationSeconds(),
                'proof_note' => $progress?->proof_note,
                'is_done' => in_array($status, [DailyTaskProgress::STATUS_COMPLETED, DailyTaskProgress::STATUS_CLAIMED], true),
                'is_claimed' => $status === DailyTaskProgress::STATUS_CLAIMED,
            ];
        });

        $totalTasks = $items->count();
        $completedTasks = $items->where('is_done', true)->count();
        $claimedTasks = $items->where('is_claimed', true)->count();
        $totalPossibleStars = (int) $tasks->sum('reward_points');
        $earnedStarsToday = (int) $items->sum(fn ($it) => (int) ($it['progress']?->reward_points_earned ?? 0));

        $overallPercent = $totalTasks > 0
            ? (int) round($items->avg('percent'))
            : 0;

        return [
            'items' => $items,
            'total_tasks' => $totalTasks,
            'completed_tasks' => $completedTasks,
            'claimed_tasks' => $claimedTasks,
            'total_possible_stars' => $totalPossibleStars,
            'earned_stars_today' => $earnedStarsToday,
            'overall_percent' => $overallPercent,
        ];
    }

    /**
     * Dushanbadan Yakshanbagacha 7 kunlik haftalik kalendar chizig'i (doiraviy progress bilan).
     *
     * @return array<int, array<string, mixed>>
     */
    public function weeklyStrip(?User $user, Carbon $selectedDate): array
    {
        $today = $this->today();
        $weekStart = $selectedDate->copy()->startOfWeek(Carbon::MONDAY);
        $dayLetters = [1 => 'Du', 2 => 'Se', 3 => 'Ch', 4 => 'Pa', 5 => 'Ju', 6 => 'Sh', 7 => 'Ya'];

        $allActiveTasks = DailyTask::schemaReady()
            ? DailyTask::query()->where('is_active', true)->get()->filter(fn (DailyTask $t) => $t->appliesToUser($user))->values()
            : collect();

        $weekEnd = $weekStart->copy()->addDays(6);
        $progressByDate = collect();
        if ($user && DailyTask::schemaReady()) {
            $progressByDate = DailyTaskProgress::query()
                ->where('user_id', $user->id)
                ->whereBetween('task_date', [$weekStart->toDateString(), $weekEnd->toDateString()])
                ->get()
                ->groupBy(fn (DailyTaskProgress $p) => $p->task_date->toDateString());
        }

        $days = [];
        for ($i = 0; $i < 7; $i++) {
            $d = $weekStart->copy()->addDays($i);
            $dStr = $d->toDateString();
            $dayTasks = $allActiveTasks->filter(fn (DailyTask $t) => $t->appliesToDate($d));
            $total = $dayTasks->count();
            $dayProgress = ($progressByDate->get($dStr) ?? collect())->keyBy('daily_task_id');

            $sumPct = 0;
            $doneCount = 0;
            foreach ($dayTasks as $task) {
                /** @var DailyTaskProgress|null $p */
                $p = $dayProgress->get($task->id);
                $pct = $p ? $p->percent($task) : 0;
                $sumPct += $pct;
                if ($p && $p->isDone()) {
                    $doneCount++;
                }
            }

            $percent = $total > 0 ? (int) round($sumPct / $total) : 0;

            $days[] = [
                'date' => $dStr,
                'day_num' => $d->day,
                'label' => $dayLetters[(int) $d->dayOfWeekIso] ?? '',
                'is_today' => $dStr === $today->toDateString(),
                'is_selected' => $dStr === $selectedDate->toDateString(),
                'is_future' => $d->gt($today),
                'total' => $total,
                'done' => $doneCount,
                'percent' => $percent,
            ];
        }

        return $days;
    }

    /**
     * O'yin o'ynalganda, test topshirilganda, video dars ko'rilganda yoki yangilik o'qilganda
     * tegishli bugungi vazifalarning progressini avtomatik oshiradi.
     */
    public function recordAutoProgress(
        ?User $user,
        string $taskType,
        ?int $targetId = null,
        ?string $targetSlug = null,
        int $delta = 1
    ): void {
        if (! $user || ! DailyTask::schemaReady() || $delta <= 0) {
            return;
        }

        try {
            $today = $this->today();
            $dayStr = $today->toDateString();

            $tasks = $this->tasksForDate($user, $today)
                ->where('task_type', $taskType)
                ->filter(function (DailyTask $task) use ($targetId, $targetSlug) {
                    if ($task->target_id !== null && $targetId !== null && (int) $task->target_id !== (int) $targetId) {
                        return false;
                    }
                    if ($task->target_id !== null && $targetId === null) {
                        return false;
                    }
                    if (filled($task->target_slug) && filled($targetSlug) && $task->target_slug !== $targetSlug) {
                        return false;
                    }
                    if (filled($task->target_slug) && ! filled($targetSlug)) {
                        return false;
                    }

                    return true;
                });

            foreach ($tasks as $task) {
                // Agar vazifa faqat taymerga bog'langan bo'lsa, avtomatik "1 marta ochish" bilan darhol yopib yubormaymiz
                if ($task->hasTimer()) {
                    $this->ensureProgressRow($user, $task, $dayStr);

                    continue;
                }

                $progress = $this->ensureProgressRow($user, $task, $dayStr);
                if ($progress->isDone()) {
                    continue;
                }

                $newCount = min($progress->target_count, $progress->current_count + $delta);
                $updates = ['current_count' => $newCount];

                if ($newCount >= $progress->target_count && ! $task->requires_proof) {
                    $updates['status'] = DailyTaskProgress::STATUS_COMPLETED;
                    $updates['completed_at'] = now();
                }

                $progress->update($updates);
            }
        } catch (\Throwable) {
            // Avtomatik kuzatuv asosiy sahifani hech qachon buzmasin
        }
    }

    /**
     * Fokus / Mutolaa / O'yin taymeri uchun soniyalarni xavfsiz yozib borish.
     */
    public function tickTimer(User $user, DailyTask $task, int $secondsDelta, ?string $proofNote = null): DailyTaskProgress
    {
        $today = $this->today();
        $dayStr = $today->toDateString();

        $progress = $this->ensureProgressRow($user, $task, $dayStr);

        if ($progress->isClaimed()) {
            return $progress;
        }

        // Cheatingga qarshi: bitta so'rovda ko'pi bilan 35 soniya qo'shish mumkin
        $safeDelta = max(0, min(35, $secondsDelta));
        $neededSeconds = $task->targetDurationSeconds();
        $newElapsed = $neededSeconds > 0
            ? min($neededSeconds, $progress->elapsed_seconds + $safeDelta)
            : ($progress->elapsed_seconds + $safeDelta);

        $updates = [
            'elapsed_seconds' => $newElapsed,
        ];

        if ($proofNote !== null && trim($proofNote) !== '') {
            $updates['proof_note'] = mb_substr(trim($proofNote), 0, 1000);
        }

        $effectiveProof = $updates['proof_note'] ?? $progress->proof_note;
        $proofSatisfied = ! $task->requires_proof || filled($effectiveProof);

        if ($neededSeconds > 0 && $newElapsed >= $neededSeconds && $proofSatisfied && ! $progress->isDone()) {
            $updates['current_count'] = $progress->target_count;
            $updates['status'] = DailyTaskProgress::STATUS_COMPLETED;
            $updates['completed_at'] = now();
        }

        $progress->update($updates);

        return $progress->fresh();
    }

    /**
     * Qadamma-qadam (+1) yoki xulosa/isbot bilan bajarishni belgilash.
     */
    public function stepProgress(User $user, DailyTask $task, int $delta = 1, ?string $proofNote = null): DailyTaskProgress
    {
        $today = $this->today();
        $dayStr = $today->toDateString();

        $progress = $this->ensureProgressRow($user, $task, $dayStr);

        if ($progress->isClaimed()) {
            return $progress;
        }

        $updates = [];
        if ($proofNote !== null && trim($proofNote) !== '') {
            $updates['proof_note'] = mb_substr(trim($proofNote), 0, 1000);
        }

        $effectiveProof = $updates['proof_note'] ?? $progress->proof_note;
        $proofSatisfied = ! $task->requires_proof || filled($effectiveProof);

        if ($task->hasTimer()) {
            $neededSeconds = $task->targetDurationSeconds();
            if ($progress->elapsed_seconds >= $neededSeconds && $proofSatisfied) {
                $updates['current_count'] = $progress->target_count;
                $updates['status'] = DailyTaskProgress::STATUS_COMPLETED;
                $updates['completed_at'] = now();
            }
        } else {
            $newCount = min($progress->target_count, $progress->current_count + max(1, $delta));
            $updates['current_count'] = $newCount;

            if ($newCount >= $progress->target_count && $proofSatisfied) {
                $updates['status'] = DailyTaskProgress::STATUS_COMPLETED;
                $updates['completed_at'] = now();
            }
        }

        if ($updates !== []) {
            $progress->update($updates);
        }

        return $progress->fresh();
    }

    /**
     * Bajarilgan vazifa mukofotini (yulduzcha + sovrin + streak) olish.
     *
     * @return array{ok: bool, message: string, stars_earned: int, stat: DailyTaskUserStat, progress: DailyTaskProgress}
     */
    public function claimReward(User $user, DailyTask $task, ?Carbon $date = null): array
    {
        $day = ($date ?? $this->today())->copy()->startOfDay();
        $dayStr = $day->toDateString();

        return DB::transaction(function () use ($user, $task, $day, $dayStr) {
            $progress = DailyTaskProgress::query()
                ->where('daily_task_id', $task->id)
                ->where('user_id', $user->id)
                ->whereDate('task_date', $dayStr)
                ->lockForUpdate()
                ->first();

            $stat = $this->getOrCreateUserStat($user, true);

            if (! $progress || ! $progress->isDone()) {
                return [
                    'ok' => false,
                    'message' => 'Avval vazifani 100% bajaring, so‘ng mukofotni oling.',
                    'stars_earned' => 0,
                    'stat' => $stat,
                    'progress' => $progress ?? $this->ensureProgressRow($user, $task, $dayStr),
                ];
            }

            if ($progress->isClaimed()) {
                return [
                    'ok' => false,
                    'message' => 'Bu vazifaning mukofoti allaqachon olingan.',
                    'stars_earned' => 0,
                    'stat' => $stat,
                    'progress' => $progress,
                ];
            }

            $stars = max(0, (int) $task->reward_points);
            $progress->update([
                'status' => DailyTaskProgress::STATUS_CLAIMED,
                'reward_points_earned' => $stars,
                'claimed_at' => now(),
            ]);

            // Streak hisoblash
            $lastDate = $stat->last_completed_date?->toDateString();
            $yesterdayStr = $day->copy()->subDay()->toDateString();

            if ($lastDate === null) {
                $newStreak = 1;
            } elseif ($lastDate === $dayStr) {
                $newStreak = max(1, $stat->current_streak);
            } elseif ($lastDate === $yesterdayStr) {
                $newStreak = $stat->current_streak + 1;
            } else {
                $newStreak = 1;
            }

            $weekStartStr = $this->today()->startOfWeek(Carbon::MONDAY)->toDateString();
            $weeklyStars = (int) DailyTaskProgress::query()
                ->where('user_id', $user->id)
                ->where('status', DailyTaskProgress::STATUS_CLAIMED)
                ->whereDate('task_date', '>=', $weekStartStr)
                ->sum('reward_points_earned');

            $stat->update([
                'total_stars' => $stat->total_stars + $stars,
                'weekly_stars' => $weeklyStars,
                'current_streak' => $newStreak,
                'longest_streak' => max($stat->longest_streak, $newStreak),
                'tasks_completed_count' => $stat->tasks_completed_count + 1,
                'last_completed_date' => $dayStr,
            ]);

            // Foydalanuvchi faoliyat tarixiga yozamiz
            try {
                UserActivity::query()->create([
                    'user_id' => $user->id,
                    'type' => 'daily_task_claimed',
                    'description' => "Kunlik vazifa bajarildi: {$task->title} (+{$stars} ⭐)",
                    'occurred_at' => now(),
                ]);
            } catch (\Throwable) {
            }

            // Agar maxsus sovrin bo'lsa, bildirishnoma ham qoldiramiz
            if (filled($task->reward_prize)) {
                try {
                    UserNotification::query()->create([
                        'user_id' => $user->id,
                        'type' => 'daily_task_prize',
                        'title' => "🎉 Kunlik vazifa sovrini: {$task->title}",
                        'body' => "Tabriklaymiz! +{$stars} ⭐ ball va sovrin qo‘lga kiritdingiz: {$task->reward_prize}",
                        'link' => route('daily-tasks.index'),
                    ]);
                } catch (\Throwable) {
                }
            }

            $msg = filled($task->reward_prize)
                ? "Tabriklaymiz! +{$stars} ⭐ va sovrin ({$task->reward_prize}) qo‘lga kiritildi!"
                : "Ajoyib! +{$stars} ⭐ yulduzcha hisobingizga qo‘shildi!";

            return [
                'ok' => true,
                'message' => $msg,
                'stars_earned' => $stars,
                'stat' => $stat->fresh(),
                'progress' => $progress->fresh(),
            ];
        });
    }

    public function getOrCreateUserStat(User $user, bool $lock = false): DailyTaskUserStat
    {
        $query = DailyTaskUserStat::query()->where('user_id', $user->id);
        if ($lock) {
            $query->lockForUpdate();
        }

        $stat = $query->first();
        if (! $stat) {
            $stat = DailyTaskUserStat::query()->create([
                'user_id' => $user->id,
                'total_stars' => 0,
                'weekly_stars' => 0,
                'current_streak' => 0,
                'longest_streak' => 0,
                'tasks_completed_count' => 0,
            ]);
        }

        return $stat;
    }

    /**
     * @return Collection<int, DailyTaskUserStat>
     */
    public function leaderboard(int $limit = 10): Collection
    {
        if (! DailyTask::schemaReady()) {
            return collect();
        }

        return DailyTaskUserStat::query()
            ->where('total_stars', '>', 0)
            ->with('user:id,name,first_name,last_name,grade,avatar')
            ->orderByDesc('total_stars')
            ->orderByDesc('current_streak')
            ->limit($limit)
            ->get();
    }

    private function ensureProgressRow(User $user, DailyTask $task, string $dayStr): DailyTaskProgress
    {
        $existing = DailyTaskProgress::query()
            ->where('daily_task_id', $task->id)
            ->where('user_id', $user->id)
            ->whereDate('task_date', $dayStr)
            ->first();

        if ($existing) {
            return $existing;
        }

        return DailyTaskProgress::query()->create([
            'daily_task_id' => $task->id,
            'user_id' => $user->id,
            'task_date' => $dayStr,
            'current_count' => 0,
            'target_count' => max(1, (int) $task->target_count),
            'elapsed_seconds' => 0,
            'status' => DailyTaskProgress::STATUS_IN_PROGRESS,
            'started_at' => now(),
        ]);
    }
}

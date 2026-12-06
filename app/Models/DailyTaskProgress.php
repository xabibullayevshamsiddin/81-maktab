<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyTaskProgress extends Model
{
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CLAIMED = 'claimed';

    protected $table = 'daily_task_progress';

    protected $fillable = [
        'daily_task_id',
        'user_id',
        'task_date',
        'current_count',
        'target_count',
        'elapsed_seconds',
        'status',
        'proof_note',
        'reward_points_earned',
        'started_at',
        'completed_at',
        'claimed_at',
    ];

    protected $casts = [
        'task_date' => 'date',
        'current_count' => 'integer',
        'target_count' => 'integer',
        'elapsed_seconds' => 'integer',
        'reward_points_earned' => 'integer',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
        'claimed_at' => 'datetime',
    ];

    public function task(): BelongsTo
    {
        return $this->belongsTo(DailyTask::class, 'daily_task_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function percent(DailyTask $task): int
    {
        if (in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CLAIMED], true)) {
            return 100;
        }

        if ($task->hasTimer()) {
            $needed = max(1, $task->targetDurationSeconds());

            return (int) min(100, round(($this->elapsed_seconds / $needed) * 100));
        }

        $target = max(1, $this->target_count ?: $task->target_count);

        return (int) min(100, round(($this->current_count / $target) * 100));
    }

    public function isDone(): bool
    {
        return in_array($this->status, [self::STATUS_COMPLETED, self::STATUS_CLAIMED], true);
    }

    public function isClaimed(): bool
    {
        return $this->status === self::STATUS_CLAIMED;
    }
}

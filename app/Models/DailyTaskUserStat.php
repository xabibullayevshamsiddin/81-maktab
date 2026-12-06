<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyTaskUserStat extends Model
{
    protected $table = 'daily_task_user_stats';

    protected $fillable = [
        'user_id',
        'total_stars',
        'weekly_stars',
        'current_streak',
        'longest_streak',
        'tasks_completed_count',
        'last_completed_date',
    ];

    protected $casts = [
        'total_stars' => 'integer',
        'weekly_stars' => 'integer',
        'current_streak' => 'integer',
        'longest_streak' => 'integer',
        'tasks_completed_count' => 'integer',
        'last_completed_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

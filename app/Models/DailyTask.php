<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

class DailyTask extends Model
{
    public const TYPE_PLAY_GAME = 'play_game';
    public const TYPE_TAKE_EXAM = 'take_exam';
    public const TYPE_WATCH_GUIDE = 'watch_guide';
    public const TYPE_READ_BOOK = 'read_book';
    public const TYPE_READ_NEWS = 'read_news';
    public const TYPE_CUSTOM = 'custom';

    public const SCHEDULE_DAILY = 'daily';
    public const SCHEDULE_SINGLE_DATE = 'single_date';
    public const SCHEDULE_DATE_RANGE = 'date_range';
    public const SCHEDULE_WEEKDAYS = 'weekdays';

    public const CATEGORIES = [
        'homework' => ['label' => 'Asosiy vazifa', 'icon' => 'fa-solid fa-book-bookmark', 'color' => '#f59e0b'],
        'reading' => ['label' => 'Mutolaa / Kitob', 'icon' => 'fa-solid fa-book-open-reader', 'color' => '#10b981'],
        'game' => ['label' => 'O‘yin topshirig‘i', 'icon' => 'fa-solid fa-gamepad', 'color' => '#8b5cf6'],
        'exam' => ['label' => 'Test / Imtihon', 'icon' => 'fa-solid fa-file-signature', 'color' => '#3b82f6'],
        'guide' => ['label' => 'Video dars', 'icon' => 'fa-solid fa-circle-play', 'color' => '#ec4899'],
        'extra' => ['label' => 'Qo‘shimcha vazifa', 'icon' => 'fa-solid fa-bolt', 'color' => '#0ea5e9'],
        'fun' => ['label' => 'Fun Box / Qiziqarli', 'icon' => 'fa-solid fa-gift', 'color' => '#22c55e'],
    ];

    public const TASK_TYPES = [
        self::TYPE_PLAY_GAME => 'O‘yin o‘ynash (avtomatik / taymer)',
        self::TYPE_TAKE_EXAM => 'Imtihon / Test topshirish (avtomatik)',
        self::TYPE_READ_BOOK => 'Kitob o‘qish / Mutolaa (taymer + xulosa)',
        self::TYPE_WATCH_GUIDE => 'Video qo‘llanma ko‘rish (avtomatik)',
        self::TYPE_READ_NEWS => 'Yangilik / Maqola o‘qish (avtomatik)',
        self::TYPE_CUSTOM => 'Erkin / Qo‘shimcha topshiriq',
    ];

    public const SCHEDULES = [
        self::SCHEDULE_DAILY => 'Har kuni (doimiy)',
        self::SCHEDULE_SINGLE_DATE => 'Aniq bitta kun uchun',
        self::SCHEDULE_DATE_RANGE => 'Ma’lum muddat (sana oralig‘i)',
        self::SCHEDULE_WEEKDAYS => 'Haftaning tanlangan kunlari',
    ];

    protected $fillable = [
        'title',
        'description',
        'category',
        'task_type',
        'target_type',
        'target_id',
        'target_slug',
        'target_url',
        'target_count',
        'target_unit',
        'duration_minutes',
        'reward_points',
        'reward_prize',
        'schedule_type',
        'task_date',
        'starts_at',
        'ends_at',
        'weekdays_json',
        'allowed_grades',
        'icon',
        'accent_color',
        'requires_proof',
        'is_active',
        'sort_order',
        'created_by',
    ];

    protected $casts = [
        'target_id' => 'integer',
        'target_count' => 'integer',
        'duration_minutes' => 'integer',
        'reward_points' => 'integer',
        'task_date' => 'date',
        'starts_at' => 'date',
        'ends_at' => 'date',
        'weekdays_json' => 'array',
        'allowed_grades' => 'array',
        'requires_proof' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    private static ?bool $schemaReady = null;

    public static function schemaReady(): bool
    {
        if (self::$schemaReady !== null) {
            return self::$schemaReady;
        }

        try {
            return self::$schemaReady = Schema::hasTable('daily_tasks')
                && Schema::hasTable('daily_task_progress')
                && Schema::hasTable('daily_task_user_stats');
        } catch (\Throwable) {
            return false;
        }
    }

    public static function flushSchemaCache(): void
    {
        self::$schemaReady = null;
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function progresses(): HasMany
    {
        return $this->hasMany(DailyTaskProgress::class);
    }

    public function categoryMeta(): array
    {
        return self::CATEGORIES[$this->category]
            ?? ['label' => 'Vazifa', 'icon' => $this->icon ?: 'fa-solid fa-star', 'color' => $this->accent_color ?: '#4f46e5'];
    }

    public function appliesToDate(Carbon $date): bool
    {
        $day = $date->toDateString();

        return match ($this->schedule_type) {
            self::SCHEDULE_SINGLE_DATE => $this->task_date !== null && $this->task_date->toDateString() === $day,
            self::SCHEDULE_DATE_RANGE => ($this->starts_at === null || $day >= $this->starts_at->toDateString())
                && ($this->ends_at === null || $day <= $this->ends_at->toDateString()),
            self::SCHEDULE_WEEKDAYS => in_array((int) $date->dayOfWeekIso, array_map('intval', (array) $this->weekdays_json), true)
                && ($this->starts_at === null || $day >= $this->starts_at->toDateString())
                && ($this->ends_at === null || $day <= $this->ends_at->toDateString()),
            default => ($this->starts_at === null || $day >= $this->starts_at->toDateString())
                && ($this->ends_at === null || $day <= $this->ends_at->toDateString()),
        };
    }

    public function appliesToUser(?User $user): bool
    {
        $grades = array_values(array_filter((array) $this->allowed_grades));
        if ($grades === []) {
            return true;
        }

        if (! $user || $user->isAdmin()) {
            return true;
        }

        return filled($user->grade) && in_array($user->grade, $grades, true);
    }

    public function hasTimer(): bool
    {
        return (int) ($this->duration_minutes ?? 0) > 0;
    }

    public function targetDurationSeconds(): int
    {
        return max(0, (int) ($this->duration_minutes ?? 0) * 60);
    }

    public function resolveActionUrl(): ?string
    {
        if (filled($this->target_url)) {
            return $this->target_url;
        }

        return match ($this->task_type) {
            self::TYPE_PLAY_GAME => filled($this->target_slug)
                ? route('games.show', $this->target_slug)
                : route('games.index'),
            self::TYPE_TAKE_EXAM => $this->target_id
                ? route('exam.show', $this->target_id)
                : route('exam.index'),
            self::TYPE_WATCH_GUIDE => filled($this->target_slug)
                ? route('guides.show', $this->target_slug)
                : route('guides.index'),
            self::TYPE_READ_NEWS => route('post'),
            default => null,
        };
    }

    public function resolveActionLabel(): string
    {
        return match ($this->task_type) {
            self::TYPE_PLAY_GAME => 'O‘yinga o‘tish',
            self::TYPE_TAKE_EXAM => 'Testni ochish',
            self::TYPE_WATCH_GUIDE => 'Video darsni ko‘rish',
            self::TYPE_READ_NEWS => 'Yangiliklarni o‘qish',
            self::TYPE_READ_BOOK => filled($this->target_url) ? 'Kitobni ochish' : 'Mutolaani boshlash',
            default => filled($this->target_url) ? 'Vazifani ochish' : 'Bajarish',
        };
    }
}

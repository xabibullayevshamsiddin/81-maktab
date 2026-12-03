<?php

namespace App\Models;

use App\Support\GuideChapters;
use App\Support\VideoEmbed;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class Guide extends Model
{
    public const SOURCE_FILE = 'file';

    public const SOURCE_URL = 'url';

    public const AUDIENCE_STUDENT = 'student';

    public const AUDIENCE_TEACHER = 'teacher';

    public const AUDIENCE_PARENT = 'parent';

    public const AUDIENCE_STAFF = 'staff';

    public const AUDIENCES = [
        self::AUDIENCE_STUDENT,
        self::AUDIENCE_TEACHER,
        self::AUDIENCE_PARENT,
        self::AUDIENCE_STAFF,
    ];

    protected $fillable = [
        'guide_category_id',
        'title',
        'slug',
        'summary',
        'body',
        'audiences',
        'video_source',
        'video_path',
        'video_url',
        'duration_seconds',
        'chapters',
        'cover_image',
        'sort_order',
        'is_published',
        'published_at',
        'created_by',
    ];

    protected $casts = [
        'audiences' => 'array',
        'chapters' => 'array',
        'is_published' => 'boolean',
        'published_at' => 'datetime',
        'sort_order' => 'integer',
        'views' => 'integer',
        'helpful_yes' => 'integer',
        'helpful_no' => 'integer',
        'duration_seconds' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(GuideCategory::class, 'guide_category_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function progress(): HasMany
    {
        return $this->hasMany(GuideProgress::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(GuideFeedback::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Ommaviy tartib: bo'limlar tartibi, so'ng qo'llanma tartibi. Bo'limsizlar oxirida.
     *
     * @return Collection<int, Guide>
     */
    public static function publishedInOrder(): Collection
    {
        return static::query()
            ->published()
            ->with('category')
            ->get()
            ->sortBy(fn (Guide $g) => [
                $g->category ? 0 : 1,
                (int) ($g->category?->sort_order ?? 0),
                (int) ($g->guide_category_id ?? 0),
                $g->sort_order,
                $g->id,
            ])
            ->values();
    }

    public static function makeUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug(Str::ascii($title)) ?: 'qollanma';
        $base = Str::limit($base, 180, '');
        $slug = $base;
        $i = 2;

        while (static::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    /** @return array<int, string> */
    public function audienceList(): array
    {
        return array_values(array_intersect(self::AUDIENCES, (array) ($this->audiences ?? [])));
    }

    public function isForEveryone(): bool
    {
        return $this->audienceList() === [];
    }

    public function isForAudience(?string $audience): bool
    {
        if ($audience === null || $audience === '' || $this->isForEveryone()) {
            return true;
        }

        return in_array($audience, $this->audienceList(), true);
    }

    public static function audienceForUser(?User $user): ?string
    {
        if (! $user) {
            return null;
        }

        if ($user->isTeacher()) {
            return self::AUDIENCE_TEACHER;
        }

        if ($user->isParentOnly()) {
            return self::AUDIENCE_PARENT;
        }

        if ($user->canAccessDashboard()) {
            return self::AUDIENCE_STAFF;
        }

        return self::AUDIENCE_STUDENT;
    }

    public function hasVideo(): bool
    {
        return $this->video() !== null;
    }

    /**
     * Pleyer uchun video ma'lumoti.
     *
     * @return array{type: string, src: string, id: string|null, mime?: string}|null
     */
    public function video(): ?array
    {
        if ($this->video_source === self::SOURCE_FILE && filled($this->video_path)) {
            $ext = strtolower(pathinfo((string) $this->video_path, PATHINFO_EXTENSION));

            return [
                'type' => 'file',
                'src' => (string) app_storage_asset($this->video_path),
                'id' => null,
                'mime' => $ext === 'webm' ? 'video/webm' : 'video/mp4',
            ];
        }

        if ($this->video_source === self::SOURCE_URL && filled($this->video_url)) {
            $parsed = VideoEmbed::parse($this->video_url) ?? VideoEmbed::parseTelegram($this->video_url);

            return $parsed ?? [
                'type' => 'link',
                'src' => (string) $this->video_url,
                'id' => null,
            ];
        }

        return null;
    }

    public function coverUrl(): ?string
    {
        if (filled($this->cover_image)) {
            return app_storage_asset($this->cover_image);
        }

        $video = $this->video();
        if ($video && $video['type'] === 'youtube' && $video['id']) {
            return 'https://i.ytimg.com/vi/'.$video['id'].'/hqdefault.jpg';
        }

        return null;
    }

    public function durationLabel(): ?string
    {
        return $this->duration_seconds ? GuideChapters::formatTime((int) $this->duration_seconds) : null;
    }

    /** @return array<int, array{t: int, label: string, time: string}> */
    public function chapterList(): array
    {
        return collect($this->chapters ?? [])
            ->filter(fn ($c) => is_array($c) && isset($c['t'], $c['label']))
            ->map(fn ($c) => [
                't' => (int) $c['t'],
                'label' => (string) $c['label'],
                'time' => GuideChapters::formatTime((int) $c['t']),
            ])
            ->values()
            ->all();
    }

    public function helpfulPercent(): ?int
    {
        $total = $this->helpful_yes + $this->helpful_no;

        return $total > 0 ? (int) round($this->helpful_yes * 100 / $total) : null;
    }
}

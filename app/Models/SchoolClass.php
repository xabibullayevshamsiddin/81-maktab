<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SchoolClass extends Model
{
    use HasFactory;

    protected $attributes = [
        'is_active' => true,
    ];

    protected $fillable = [
        'grade',
        'grade_number',
        'section',
        'name',
        'is_active',
        'sort_order',
        'max_students',
    ];

    protected static function booted(): void
    {
        static::saving(function (SchoolClass $schoolClass) {
            if (empty($schoolClass->grade_number) && !empty($schoolClass->name)) {
                if (preg_match('/^(\d+)[-_\s]*(.+)?$/u', trim($schoolClass->name), $matches)) {
                    $schoolClass->grade_number = (int) $matches[1];
                    if (empty($schoolClass->section) && !empty($matches[2])) {
                        $schoolClass->section = self::normalizeSection($matches[2]);
                    }
                }
            }
            if (empty($schoolClass->section)) {
                $schoolClass->section = 'A';
            }
        });
    }

    public function setGradeAttribute($value): void
    {
        $this->attributes['grade_number'] = (int) $value;
    }

    protected $casts = [
        'grade_number'  => 'integer',
        'is_active'     => 'boolean',
        'sort_order'    => 'integer',
        'max_students'  => 'integer',
    ];

    /**
     * Current enrolled student count for this class.
     * Counts non-parent users with role USER whose grade matches this class's display_name.
     */
    public function currentStudentCount(): int
    {
        return \App\Models\User::query()
            ->where('grade', $this->display_name)
            ->where('is_parent', false)
            ->whereHas('roleRelation', fn ($q) => $q->where('name', \App\Models\User::ROLE_USER))
            ->count();
    }

    /** Returns true when the class has a capacity limit and it is reached or exceeded. */
    public function isFull(): bool
    {
        if ($this->max_students === null || $this->max_students <= 0) {
            return false;
        }

        return $this->currentStudentCount() >= $this->max_students;
    }

    /** Remaining free slots, or null if unlimited. */
    public function availableSlots(): ?int
    {
        if ($this->max_students === null || $this->max_students <= 0) {
            return null;
        }

        return max(0, $this->max_students - $this->currentStudentCount());
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getDisplayNameAttribute(): string
    {
        return self::buildName((int) $this->grade_number, (string) $this->section);
    }

    public static function normalizeSection(string $section): string
    {
        $section = mb_strtoupper(trim($section), 'UTF-8');
        $section = preg_replace('/\s+/u', ' ', $section) ?? '';
        $section = preg_replace('/[^\p{L}\p{N} \/]/u', '', $section) ?? '';
        $section = trim($section);

        return mb_substr($section, 0, 10, 'UTF-8');
    }

    public static function buildName(int $gradeNumber, string $section): string
    {
        return $gradeNumber.'-'.self::normalizeSection($section);
    }

    public static function activeMap(): array
    {
        return self::query()
            ->active()
            ->orderBy('grade_number')
            ->orderBy('sort_order')
            ->orderBy('section')
            ->get(['grade_number', 'section'])
            ->groupBy('grade_number')
            ->map(fn ($classes) => $classes->pluck('section')->values()->all())
            ->all();
    }

    public static function activeNames(): array
    {
        return self::query()
            ->active()
            ->orderBy('grade_number')
            ->orderBy('sort_order')
            ->orderBy('section')
            ->get(['grade_number', 'section'])
            ->map(fn (SchoolClass $schoolClass): string => $schoolClass->display_name)
            ->values()
            ->all();
    }
}

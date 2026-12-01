<?php

namespace App\Models;

use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

class Exam extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'title',
        'duration_minutes',
        'required_questions',
        'total_points',
        'passing_points',
        'allowed_grades',
        'is_active',
        'available_from',
        'created_by',
        'security_enabled',
        'max_participants',
    ];

    protected $casts = [
        'allowed_grades' => 'array',
        'is_active' => 'boolean',
        'security_enabled' => 'boolean',
        'available_from' => 'datetime',
        'max_participants' => 'integer',
    ];

    protected static function booted(): void
    {
        static::deleting(function (Exam $exam): void {
            PublicStorage::deleteMany(
                $exam->questions()
                    ->whereNotNull('image_path')
                    ->pluck('image_path')
                    ->all()
            );
        });
    }

    /**
     * Reja sanasi/vaqti berilgan bo‘lsa, faqat shu vaqtdan keyin boshlash mumkin (ilova vaqti — odatda Asia/Tashkent).
     * null = vaqt cheklovi yo‘q.
     */
    public function isOpenForStarting(?User $user = null): bool
    {
        if ($user?->isAdmin()) {
            return true;
        }

        if ($this->available_from === null) {
            return true;
        }

        $from = $this->available_from instanceof Carbon
            ? $this->available_from->copy()
            : Carbon::parse($this->available_from);

        return now()->greaterThanOrEqualTo($from);
    }

    /**
     * O‘zbekiston (ilova timezone) bo‘yicha ko‘rinish: sana + soat:daqiqa.
     */
    public function availableFromLabel(): ?string
    {
        if ($this->available_from === null) {
            return null;
        }

        return $this->available_from->timezone(config('app.timezone'))->format('d.m.Y H:i');
    }

    public function allowedGradeItems(): array
    {
        return normalize_school_grade_list($this->allowed_grades ?? []);
    }

    public function hasGradeRestrictions(): bool
    {
        return $this->allowedGradeItems() !== [];
    }

    public function allowedGradesLabel(string $fallback = User::UNIVERSAL_GRADE_LABEL): string
    {
        $grades = $this->allowedGradeItems();

        if ($grades === []) {
            return $fallback;
        }

        $allOptions = school_grade_options();

        if (count($grades) === count($allOptions)) {
            return 'Barcha sinflar va o\'qituvchilar';
        }

        // Uzun ro'yxat chiqmasligi uchun: ruxsat berilmagan sinflar kam bo'lsa,
        // ularni sanab, «3-A, 4-B dan tashqari barcha sinflar» ko'rinishida ko'rsatamiz.
        $excluded = array_values(array_diff($allOptions, $grades));

        if ($excluded !== [] && count($excluded) < count($grades)) {
            $teacherExcluded = in_array('TEACHER', $excluded, true);
            $excludedClasses = array_values(array_diff($excluded, ['TEACHER']));
            $base = in_array('TEACHER', $grades, true)
                ? 'barcha sinflar va o\'qituvchilar'
                : 'barcha sinflar';

            $excludedLabel = implode(', ', $excludedClasses);

            if ($teacherExcluded) {
                $excludedLabel = $excludedLabel === ''
                    ? "O'qituvchilardan"
                    : $excludedLabel." va o'qituvchilardan";

                return $excludedLabel.' tashqari '.$base;
            }

            return $excludedLabel.' dan tashqari '.$base;
        }

        $mapped = array_map(function($g) {
            return $g === 'TEACHER' ? "O'qituvchilar" : $g;
        }, $grades);

        return implode(', ', $mapped);
    }

    public function allowsUser(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->isAdmin()) {
            return true;
        }

        // Teachers need the explicit TEACHER flag, even when student grades are unrestricted.
        if ($user->isTeacher()) {
            return in_array('TEACHER', $this->allowedGradeItems(), true);
        }

        // For students:
        if (! $this->hasGradeRestrictions()) {
            return true;
        }

        if (method_exists($user, 'hasUniversalGrade') && $user->hasUniversalGrade()) {
            return true;
        }

        $userGrade = normalize_school_grade($user->grade);

        return $userGrade !== null && in_array($userGrade, $this->allowedGradeItems(), true);
    }

    public function sumQuestionPoints(): int
    {
        return (int) $this->questions()->sum('points');
    }

    /**
     * Reja bo‘yicha savollar soni to‘liq va har bir savol bali berilgan, yig‘indi umumiy ballga teng bo‘lsa faol.
     */
    public function syncActiveFromQuestions(): void
    {
        $count = $this->questions()->count();
        $sumPoints = $this->sumQuestionPoints();
        $total = (int) $this->total_points;

        $complete = $this->required_questions > 0
            && $count >= $this->required_questions
            && $sumPoints === $total;

        // Model atributi emas, bazadagi haqiqiy qiymat bilan solishtiramiz —
        // aks holda yangi yaratilgan imtihonda (DB default true) holat yangilanmay qoladi.
        $current = (bool) static::query()->whereKey($this->getKey())->value('is_active');

        if ($current !== $complete) {
            $this->forceFill(['is_active' => $complete])->save();
        }
    }

    public function isQuestionQuotaFilled(): bool
    {
        return $this->questions()->count() >= $this->required_questions;
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function ownsExam(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($user->isAdmin() || $user->isSuperAdmin()) {
            return true;
        }

        return (int) $this->created_by === (int) $user->id;
    }

    public function isOwnedByTeacher(): bool
    {
        return $this->created_by !== null;
    }

    /**
     * Maksimal ishtirokchilar soni belgilanganmi?
     */
    public function hasParticipantLimit(): bool
    {
        return $this->max_participants !== null && $this->max_participants > 0;
    }

    /**
     * Imtihonni topshirgan (submitted/started) ishtirokchilar soni
     * Agar withCount bilan yuklangan bo'lsa, cached attribute ishlatiladi
     */
    public function currentParticipantCount(): int
    {
        if (isset($this->active_participants_count)) {
            return (int) $this->active_participants_count;
        }

        return (int) Result::query()
            ->where('exam_id', $this->id)
            ->whereIn('status', ['started', 'submitted', 'expired'])
            ->distinct('user_id')
            ->count('user_id');
    }

    /**
     * Ishtirokchilar limiti to'lganmi?
     */
    public function isParticipantLimitReached(): bool
    {
        if (! $this->hasParticipantLimit()) {
            return false;
        }

        return $this->currentParticipantCount() >= $this->max_participants;
    }

    /**
     * Qolgan joylar soni (null = cheksiz)
     */
    public function remainingSlots(): ?int
    {
        if (! $this->hasParticipantLimit()) {
            return null;
        }

        return max(0, $this->max_participants - $this->currentParticipantCount());
    }

    /**
     * Ishtirokchi limiti matni
     */
    public function participantLimitLabel(): string
    {
        if (! $this->hasParticipantLimit()) {
            return 'Cheksiz';
        }

        $current = $this->currentParticipantCount();
        $max = $this->max_participants;

        return "{$current}/{$max} ishtirokchi";
    }
}

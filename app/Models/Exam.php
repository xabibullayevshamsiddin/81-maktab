<?php

namespace App\Models;

use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Schema;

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
        'shuffle_questions',
        'shuffle_options',
    ];

    protected $casts = [
        'allowed_grades' => 'array',
        'is_active' => 'boolean',
        'security_enabled' => 'boolean',
        'available_from' => 'datetime',
        'max_participants' => 'integer',
        'shuffle_questions' => 'boolean',
        'shuffle_options' => 'boolean',
    ];

    private static ?bool $variantSchemaReady = null;

    /**
     * Variant/aralashtirish ustunlari bazada bormi (2026_12_02_140000 migratsiyasi ishlaganmi)?
     * Kod yangilanib, migratsiya hali ishga tushmagan serverda sahifalar 500 bermasligi uchun.
     */
    public static function variantSchemaReady(): bool
    {
        if (self::$variantSchemaReady === null) {
            try {
                self::$variantSchemaReady = Schema::hasColumn('questions', 'variant')
                    && Schema::hasColumn('results', 'variant')
                    && Schema::hasColumn('results', 'option_order_json')
                    && Schema::hasColumn('exams', 'shuffle_options');
            } catch (\Throwable) {
                self::$variantSchemaReady = false;
            }
        }

        return self::$variantSchemaReady;
    }

    public static function forgetVariantSchemaState(): void
    {
        self::$variantSchemaReady = null;
    }

    protected static function booted(): void
    {
        // Migratsiya ishlamagan bo'lsa, yangi ustunlarni yozishga urinmaymiz.
        static::saving(function (Exam $exam): void {
            if (! self::variantSchemaReady()) {
                $exam->offsetUnset('shuffle_questions');
                $exam->offsetUnset('shuffle_options');
            }
        });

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
            return __('cabinet.exam_labels.all_grades_teachers');
        }

        // Uzun ro'yxat chiqmasligi uchun: ruxsat berilmagan sinflar kam bo'lsa,
        // ularni sanab, «3-A, 4-B dan tashqari barcha sinflar» ko'rinishida ko'rsatamiz.
        $excluded = array_values(array_diff($allOptions, $grades));

        if ($excluded !== [] && count($excluded) < count($grades)) {
            $teacherExcluded = in_array('TEACHER', $excluded, true);
            $excludedClasses = array_values(array_diff($excluded, ['TEACHER']));
            $baseAll = in_array('TEACHER', $grades, true)
                ? __('cabinet.exam_labels.base_all_grades_teachers')
                : __('cabinet.exam_labels.base_all_grades');

            $excludedLabel = implode(', ', $excludedClasses);

            if ($teacherExcluded) {
                return $excludedLabel === ''
                    ? __('cabinet.exam_labels.except_teachers', ['base' => $baseAll])
                    : __('cabinet.exam_labels.except_and_teachers', ['excluded' => $excludedLabel, 'base' => $baseAll]);
            }

            return __('cabinet.exam_labels.except', ['excluded' => $excludedLabel, 'base' => $baseAll]);
        }

        $mapped = array_map(function($g) {
            return $g === 'TEACHER' ? __('cabinet.exam_labels.teachers') : $g;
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

    /**
     * Bitta o'quvchiga tushadigan savollar ballari yig'indisi.
     * Variantli imtihonda — eng katta yig'indili variant bo'yicha (har bir variant alohida reja).
     */
    public function sumQuestionPoints(): int
    {
        $stats = $this->variantStats();

        return $stats === [] ? 0 : max(array_column($stats, 'points'));
    }

    /**
     * Variant raqamlari (o'sish tartibida). Bo'sh massiv = imtihon variantsiz.
     *
     * @return list<int>
     */
    public function variantNumbers(): array
    {
        if (! self::variantSchemaReady()) {
            return [];
        }

        return $this->questions()
            ->whereNotNull('variant')
            ->distinct()
            ->orderBy('variant')
            ->pluck('variant')
            ->map(static fn ($variant): int => (int) $variant)
            ->values()
            ->all();
    }

    public function hasVariants(): bool
    {
        return self::variantSchemaReady() && $this->questions()->whereNotNull('variant')->exists();
    }

    /**
     * Berilgan variant o'quvchisi ko'radigan savollar: umumiy (variant = null) + shu variant savollari.
     * null berilsa (variantsiz imtihon) — barcha savollar.
     */
    public function questionsForVariant(?int $variant): HasMany
    {
        $query = $this->questions();

        if ($variant === null || ! self::variantSchemaReady()) {
            return $query;
        }

        return $query->where(static function ($builder) use ($variant): void {
            $builder->whereNull('variant')->orWhere('variant', $variant);
        });
    }

    /**
     * Har bir variant bo'yicha savollar soni va ballar yig'indisi (umumiy savollar har bir variantga qo'shiladi).
     * Variantsiz imtihonda bitta element qaytadi: ['variant' => null, ...].
     *
     * @return list<array{variant: int|null, count: int, points: int}>
     */
    public function variantStats(): array
    {
        if (! self::variantSchemaReady()) {
            return [[
                'variant' => null,
                'count' => (int) $this->questions()->count(),
                'points' => (int) $this->questions()->sum('points'),
            ]];
        }

        $rows = $this->questions()
            ->toBase()
            ->selectRaw('variant, COUNT(*) as aggregate_count, COALESCE(SUM(points), 0) as aggregate_points')
            ->groupBy('variant')
            ->get();

        $shared = ['count' => 0, 'points' => 0];
        $perVariant = [];

        foreach ($rows as $row) {
            $item = ['count' => (int) $row->aggregate_count, 'points' => (int) $row->aggregate_points];

            if ($row->variant === null) {
                $shared = $item;
            } else {
                $perVariant[(int) $row->variant] = $item;
            }
        }

        if ($perVariant === []) {
            return [['variant' => null, 'count' => $shared['count'], 'points' => $shared['points']]];
        }

        ksort($perVariant);
        $stats = [];
        foreach ($perVariant as $variant => $item) {
            $stats[] = [
                'variant' => $variant,
                'count' => $item['count'] + $shared['count'],
                'points' => $item['points'] + $shared['points'],
            ];
        }

        return $stats;
    }

    /**
     * Savollar ro'yxati sahifasi va kartalar uchun qisqa holat: "15 / 15" yoki "15 / 15 · 7 variant".
     */
    public function questionsProgressLabel(): string
    {
        $stats = $this->variantStats();
        $min = $stats === [] ? 0 : min(array_column($stats, 'count'));
        $label = $min.' / '.(int) $this->required_questions;

        $variantCount = count(array_filter($stats, static fn (array $item): bool => $item['variant'] !== null));
        if ($variantCount > 0) {
            $label .= ' · '.$variantCount.__('cabinet.exam_labels.variant_suffix');
        }

        return $label;
    }

    /**
     * Reja bo‘yicha savollar soni to‘liq va har bir savol bali berilgan, yig‘indi umumiy ballga teng bo‘lsa faol.
     * Variantli imtihonda bu shart HAR BIR variant uchun bajarilishi kerak.
     */
    public function syncActiveFromQuestions(): void
    {
        $total = (int) $this->total_points;
        $required = (int) $this->required_questions;
        $stats = $this->variantStats();

        $complete = $required > 0
            && $stats !== []
            && collect($stats)->every(
                static fn (array $item): bool => $item['count'] >= $required && $item['points'] === $total
            );

        // Model atributi emas, bazadagi haqiqiy qiymat bilan solishtiramiz —
        // aks holda yangi yaratilgan imtihonda (DB default true) holat yangilanmay qoladi.
        $current = (bool) static::query()->whereKey($this->getKey())->value('is_active');

        if ($current !== $complete) {
            $this->forceFill(['is_active' => $complete])->save();
        }
    }

    /**
     * Hech bir variantga yangi savol qo'shib bo'lmaydimi (hammasi rejadagi songa yetganmi)?
     */
    public function isQuestionQuotaFilled(): bool
    {
        $required = (int) $this->required_questions;

        return collect($this->variantStats())->every(
            static fn (array $item): bool => $item['count'] >= $required
        );
    }

    /**
     * Berilgan variantga (null = umumiy savol, barcha variantlarga qo'shiladi) yana savol sig'adimi?
     */
    public function canAddQuestionTo(?int $variant): bool
    {
        $required = (int) $this->required_questions;
        $stats = collect($this->variantStats());

        if ($variant === null || $stats->every(static fn (array $item): bool => $item['variant'] === null)) {
            return $stats->every(static fn (array $item): bool => $item['count'] < $required);
        }

        $target = $stats->firstWhere('variant', $variant);

        // Yangi variant ochilmoqda: unda hozircha faqat umumiy savollar bor.
        $count = $target['count'] ?? (int) $this->questions()->whereNull('variant')->count();

        return $count < $required;
    }

    /**
     * Savol balini qo'shganda (yoki o'zgartirganda) qaysidir variantning ballar yig'indisi umumiy baldan oshadimi?
     * Oshsa ['sum' => yangi yig'indi, 'over' => oshgan ball, 'variant' => variant] qaytaradi, aks holda null.
     *
     * @return array{sum: int, over: int, variant: int|null}|null
     */
    public function questionPointsOverflow(int $points, ?int $variant, ?int $exceptQuestionId = null): ?array
    {
        $total = (int) $this->total_points;
        $variants = $variant === null ? $this->variantNumbers() : [$variant];
        if ($variants === []) {
            $variants = [null];
        }

        $worst = null;
        foreach ($variants as $number) {
            $query = $this->questionsForVariant($number);
            if ($exceptQuestionId !== null) {
                $query->where('id', '!=', $exceptQuestionId);
            }

            $sum = (int) $query->sum('points') + $points;
            if ($sum > $total && ($worst === null || $sum > $worst['sum'])) {
                $worst = ['sum' => $sum, 'over' => $sum - $total, 'variant' => $number];
            }
        }

        return $worst;
    }

    public function imports(): HasMany
    {
        return $this->hasMany(ExamImport::class);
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
            return __('cabinet.exam_labels.unlimited');
        }

        $current = $this->currentParticipantCount();
        $max = $this->max_participants;

        return __('cabinet.exam_labels.participants', ['current' => $current, 'max' => $max]);
    }
}

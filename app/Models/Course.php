<?php

namespace App\Models;

use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Course extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_PENDING_VERIFICATION = 'pending_verification';
    public const STATUS_PUBLISHED = 'published';

    protected $fillable = [
        'teacher_id',
        'created_by',
        'title',
        'title_en',
        'price',
        'price_en',
        'duration',
        'duration_en',
        'description',
        'description_en',
        'image',
        'start_date',
        'max_enrollments',
        'status',
        'rejection_reason',
        'publish_code',
        'publish_code_expires_at',
    ];

    protected $casts = [
        'start_date' => 'date',
        'publish_code_expires_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::updating(function (Course $course): void {
            if ($course->isDirty('image')) {
                PublicStorage::delete($course->getOriginal('image'));
            }
        });

        static::deleted(function (Course $course): void {
            PublicStorage::delete($course->image);

            Bookmark::query()
                ->where('bookmarkable_type', self::class)
                ->where('bookmarkable_id', $course->id)
                ->delete();
        });
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function bookmarks(): MorphMany
    {
        return $this->morphMany(Bookmark::class, 'bookmarkable');
    }

    public function instructorName(): string
    {
        $teacherName = trim((string) $this->teacher?->full_name);
        if ($teacherName !== '') {
            return $teacherName;
        }

        $creatorName = trim((string) ($this->creator?->name ?: $this->creator?->buildNameFromParts()));

        return $creatorName !== '' ? $creatorName : 'Kurs muallifi';
    }

    public function instructorSubject(): string
    {
        if ($this->teacher) {
            $subject = trim((string) localized_model_value($this->teacher, 'subject'));
            if ($subject !== '') {
                return $subject;
            }
        }

        return $this->creator?->localizedRoleLabel() ?: "O'qituvchi";
    }

    public function instructorImageUrl(): string
    {
        if ($this->teacher?->image) {
            return app_storage_asset($this->teacher->image) ?? app_public_asset('temp/img/course-placeholder.webp');
        }

        return $this->creator?->avatar_url ?? app_public_asset('temp/img/course-placeholder.webp');
    }

    public function instructorBio(int $limit = 260): string
    {
        if ($this->teacher) {
            return $this->teacher->shortBio($limit);
        }

        return "Bu kurs {$this->instructorName()} tomonidan ochilgan. Batafsil ma'lumot va aloqa kursga yozilish arizasi orqali olib boriladi.";
    }

    public function instructorExperienceLabel(): string
    {
        if ($this->teacher) {
            return __('public.courses_show.years_experience', ['years' => (int) ($this->teacher->experience_years ?? 0)]);
        }

        return __('public.courses_show.teacher_account');
    }

    public function instructorGradesLabel(): string
    {
        if ($this->teacher) {
            return $this->teacher->grades ?: __('public.common.all_grades');
        }

        return $this->creator?->displayGrade(__('public.common.all_grades')) ?: __('public.common.all_grades');
    }

    public function instructorAchievements(): array
    {
        return $this->teacher?->achievementItems(null, app()->getLocale()) ?? [];
    }

    /**
     * Narx yorlig'i: 0 kiritilgan kurslar "Bepul" deb ko'rsatiladi.
     */
    public function priceLabel(): string
    {
        $price = trim(localized_model_value($this, 'price'));

        if ($price !== '' && ! $this->isZeroPrice($price)) {
            return $price;
        }

        return __('public.courses.free');
    }

    /**
     * Narxda faqat 0 raqamlari borligini aniqlaydi (0, 0 so'm, 000 ...).
     */
    public function isZeroPrice(?string $price = null): bool
    {
        $price = trim((string) ($price ?? localized_model_value($this, 'price')));
        $digits = preg_replace('/\D+/', '', $price);

        return $digits !== '' && (int) $digits === 0;
    }

    /**
     * Show the course image when available, or the default course artwork.
     */
    public function coverImageUrl(): string
    {
        if (! empty($this->image)) {
            return app_storage_asset($this->image) ?? app_public_asset('temp/img/course-placeholder.webp');
        }

        return app_public_asset('temp/img/course-placeholder.webp');
    }

    /**
     * Tasdiqlangan yozilishlar soni.
     */
    public function approvedEnrollmentCount(): int
    {
        return $this->enrollments()
            ->where('status', CourseEnrollment::STATUS_APPROVED)
            ->count();
    }

    /**
     * Jami pending + approved yozilishlar soni.
     */
    public function totalEnrollmentCount(): int
    {
        return $this->enrollments()
            ->whereIn('status', [CourseEnrollment::STATUS_PENDING, CourseEnrollment::STATUS_APPROVED])
            ->count();
    }

    /**
     * Limit to'lganmi?
     */
    public function isEnrollmentLimitReached(): bool
    {
        if (! $this->max_enrollments) {
            return false;
        }

        return $this->approvedEnrollmentCount() >= $this->max_enrollments;
    }

    /**
     * Limit haqida matn.
     */
    public function enrollmentLimitText(): ?string
    {
        if (! $this->max_enrollments) {
            return null;
        }

        $approved = $this->approvedEnrollmentCount();
        return "{$approved} / {$this->max_enrollments} o'quvchi";
    }
}

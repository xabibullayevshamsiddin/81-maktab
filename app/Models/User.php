<?php

namespace App\Models;

use App\Models\Concerns\HasNameValidation;
use App\Models\Concerns\HasPermissions;
use App\Models\Concerns\HasRoles;
use App\Models\Concerns\HasUserRelationships;
use App\Models\Concerns\ManagesCourses;
use App\Models\Concerns\HasDonationRank;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\UserNotification;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;
    
    // Custom traits for better organization
    use HasRoles;
    use HasPermissions;
    use HasNameValidation;
    use ManagesCourses;
    use HasUserRelationships;
    use HasDonationRank;
    use \App\Models\Concerns\HasFamilyLinks;

    protected static ?bool $legacyRoleColumnExists = null;

    protected static ?bool $lastSeenColumnExists = null;

    public const ONLINE_WINDOW_MINUTES = 5;

    public const UNIVERSAL_GRADE_LABEL = 'Barcha sinflar';

    // Role name constants (mirrored from Role model for convenience)
    public const ROLE_SUPER_ADMIN = Role::NAME_SUPER_ADMIN;
    public const ROLE_ADMIN       = Role::NAME_ADMIN;
    public const ROLE_EDITOR      = Role::NAME_EDITOR;
    public const ROLE_MODERATOR   = Role::NAME_MODERATOR;
    public const ROLE_TEACHER     = Role::NAME_TEACHER;
    public const ROLE_USER        = Role::NAME_USER;

    public const ROLE_HIERARCHY = [
        self::ROLE_SUPER_ADMIN => 5,
        self::ROLE_ADMIN       => 4,
        self::ROLE_EDITOR      => 3,
        self::ROLE_MODERATOR   => 2,
        self::ROLE_TEACHER     => 2,
        self::ROLE_USER        => 1,
    ];

    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Admin',
        self::ROLE_ADMIN       => 'Admin',
        self::ROLE_EDITOR      => 'Editor',
        self::ROLE_MODERATOR   => 'Moderator',
        self::ROLE_TEACHER     => 'O\'qituvchi',
        self::ROLE_USER        => 'Foydalanuvchi',
    ];

    public const ROLE_LABELS = [
        'uz' => [
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN       => 'Admin',
            self::ROLE_EDITOR      => 'Editor',
            self::ROLE_MODERATOR   => 'Moderator',
            self::ROLE_TEACHER     => 'O\'qituvchi',
            self::ROLE_USER        => 'Foydalanuvchi',
        ],
        'en' => [
            self::ROLE_SUPER_ADMIN => 'Super Admin',
            self::ROLE_ADMIN       => 'Admin',
            self::ROLE_EDITOR      => 'Editor',
            self::ROLE_MODERATOR   => 'Moderator',
            self::ROLE_TEACHER     => 'Teacher',
            self::ROLE_USER        => 'User',
        ],
        'ru' => [
            self::ROLE_SUPER_ADMIN => 'Супер админ',
            self::ROLE_ADMIN       => 'Админ',
            self::ROLE_EDITOR      => 'Редактор',
            self::ROLE_MODERATOR   => 'Модератор',
            self::ROLE_TEACHER     => 'Учитель',
            self::ROLE_USER        => 'Пользователь',
        ],
    ];

    protected $fillable = [
        'role_id',
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'grade',
        'grade_needs_selection',
        'grade_selection_reason',
        'avatar',
        'google_id',
        'password',
        'is_active',
        'is_parent',
        'family_link_code',
        'donation_rank',
        'donation_rank_expires_at',
        'total_donated',
        'banner_image',
        'username_color',
        'profile_theme',
        'profile_border_style',
        'profile_glow',
        'comment_style',
        'chat_style',
        'badge_style',
        'name_font_weight',
        'name_font_family',
        'show_expiry_badge',
        'custom_css',
        'telegram_chat_id',
        'donor_cursor_animation',
        'donor_cursor_type',
        'profile_bg_style',
        'badge_position',
        'banner_animation',
        'status_emoji',
        'donor_text_selection',
        'course_open_approved',
        'course_open_request_pending',
        'course_open_requested_at',
        'course_open_request_reason',
        'course_open_approved_at',
        'force_password_change',
        'is_blocked',
        'blocked_until',
        'blocked_reason',
        'blocked_by',
        'block_count',
        'last_seen_at',
    ];

    public static function nameValidationRules(bool $required = true): array
    {
        $base = ['string', 'max:120', 'regex:/^[\p{L}\s\'\-\.]+$/u'];

        return $required ? array_merge(['required'], $base) : array_merge(['nullable'], $base);
    }

    public static function nameValidationMessage(): string
    {
        return 'Faqat harflar, probel, apostrof va defis ishlatilishi mumkin.';
    }

    public function buildNameFromParts(): string
    {
        return trim(($this->first_name ?? '').' '.($this->last_name ?? ''));
    }

    /**
     * Bir xil ism + familiya kombinatsiyasi allaqachon mavjudmi (registr bo‘yicha farqsiz).
     * Alohida ism yoki alohida familiya takrori ruxsat etiladi.
     */
    public static function isFullNameTaken(string $firstName, string $lastName): bool
    {
        $fn = mb_strtolower(trim($firstName));
        $ln = mb_strtolower(trim($lastName));
        if ($fn === '' || $ln === '') {
            return false;
        }

        return static::query()
            ->whereRaw('LOWER(TRIM(first_name)) = ?', [$fn])
            ->whereRaw('LOWER(TRIM(last_name)) = ?', [$ln])
            ->exists();
    }

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_trust_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'is_parent' => 'boolean',
        'donation_rank_expires_at' => 'datetime',
        'total_donated' => 'integer',
        'grade_needs_selection' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'two_factor_enabled_at' => 'datetime',
        'course_open_approved' => 'boolean',
        'course_open_request_pending' => 'boolean',
        'course_open_requested_at' => 'datetime',
        'course_open_approved_at' => 'datetime',
        'donor_cursor_animation' => 'boolean',
        'telegram_chat_id' => 'integer',
        'force_password_change' => 'boolean',
        'is_blocked' => 'boolean',
        'blocked_until' => 'datetime',
        'block_count' => 'integer',
        'last_seen_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        // Parol qayerda o'zgarmasin (profil, tiklash, admin bergan vaqtinchalik parol) —
        // 2FA "eslab qolingan qurilmalar" bekor bo'ladi.
        static::updating(function (User $user): void {
            if ($user->isDirty('password') && \Illuminate\Support\Facades\Schema::hasColumn('users', 'two_factor_trust_token')) {
                $user->two_factor_trust_token = \Illuminate\Support\Str::random(40);
            }
        });

        static::creating(function (User $user): void {
            if ($user->role_id) {
                return;
            }

            $defaultRoleId = Role::defaultUserRoleId();
            if ($defaultRoleId) {
                $user->role_id = $defaultRoleId;
            }
        });

        static::created(function (User $user): void {
            $user->syncRolePivot();
        });

        static::updated(function (User $user): void {
            if ($user->wasChanged('role_id')) {
                $user->syncRolePivot();
            }
        });
    }

    public function scopeByRole(Builder $query, string $role): Builder
    {
        return $query->whereHas('roleRelation', function (Builder $builder) use ($role) {
            $builder->where('name', $role);
        });
    }

    public function scopeAdmins(Builder $query): Builder
    {
        return $query->whereHas('roleRelation', function (Builder $builder) {
            $builder->where('level', '>=', self::ROLE_HIERARCHY[self::ROLE_ADMIN]);
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function roleRelation(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'role_id');
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(Role::class, 'roles_user')
            ->withTimestamps();
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(PostLike::class);
    }

    public function teacherLikes(): HasMany
    {
        return $this->hasMany(TeacherLike::class);
    }

    public function teacherProfile(): HasOne
    {
        return $this->hasOne(Teacher::class);
    }

    public function createdCourses(): HasMany
    {
        return $this->hasMany(Course::class, 'created_by');
    }

    public function courseEnrollments(): HasMany
    {
        return $this->hasMany(CourseEnrollment::class);
    }

    public function roleLevel(): int
    {
        return (int) (self::ROLE_HIERARCHY[$this->resolvedRoleName()] ?? self::ROLE_HIERARCHY[self::ROLE_USER]);
    }

    public function hasRole(array|string $roleNames): bool
    {
        $currentRoleName = $this->resolvedRoleName();

        $roleNames = array_values(array_filter(array_map(
            static fn ($roleName) => trim((string) $roleName),
            is_array($roleNames) ? $roleNames : [$roleNames]
        )));

        return in_array($currentRoleName, $roleNames, true);
    }

    public function hasAnyRole(array|string $roleNames): bool
    {
        return $this->hasRole($roleNames);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(self::ROLE_SUPER_ADMIN);
    }

    public function isAdmin(): bool
    {
        return $this->isSuperAdmin() || $this->hasRole(self::ROLE_ADMIN);
    }

    /**
     * Foydalanuvchi hozir bloklanganmi tekshirish.
     */
    public function isCurrentlyBlocked(): bool
    {
        if (! $this->is_blocked) {
            return false;
        }

        // Agar blocked_until yo'q — doimiy bloklangan
        if (! $this->blocked_until) {
            return true;
        }

        // Vaqt o'tgan — blok yechiladi
        if ($this->blocked_until->isPast()) {
            $wasBlocked = true;
            $this->update(['is_blocked' => false, 'is_active' => true, 'blocked_until' => null, 'blocked_reason' => null]);

            // Telegram'ga xabar yuborish
            $this->sendUnblockNotification();

            return false;
        }

        return true;
    }

    /**
     * Blok ochilganda Telegram'ga xabar yuborish.
     */
    private function sendUnblockNotification(): void
    {
        if (! $this->telegram_chat_id) {
            return;
        }

        try {
            $telegram = app(\App\Services\TelegramService::class);
            $text = "✅ <b>Hisobingiz blokdan ochildi!</b>"
                ."\n\n"
                ."Hurmatli {$this->name}, sizning vaqtincha bloklangan hisobingiz muddati tugadi va avtomatik ravishda ochildi."
                ."\n\n"
                ."🌐 Endi saytdan to'liq foydalanishingiz mumkin."
                ."\n\n"
                ."⏰ ochilgan vaqt: ".now()->format('d.m.Y H:i');

            $telegram->sendMessage((int) $this->telegram_chat_id, $text);
        } catch (\Throwable $e) {
            // Xatolik yuz bersa ham blok ochilishi kerak
            \Illuminate\Support\Facades\Log::error('Telegram unblock notification failed', [
                'user_id' => $this->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function isEditor(): bool
    {
        return $this->isAdmin() || $this->hasRole(self::ROLE_EDITOR);
    }

    public function isModerator(): bool
    {
        return $this->isEditor() || $this->hasRole(self::ROLE_MODERATOR);
    }

    /**
     * Faqat moderator roli (admin/editor emas) — cheklangan admin menyusi uchun.
     */
    public function isOnlyModerator(): bool
    {
        return $this->hasRole(self::ROLE_MODERATOR) && ! $this->isAdmin() && ! $this->hasRole(self::ROLE_EDITOR);
    }

    /**
     * Faqat moderator uchun: super_admin/admin yozgan izohlarni boshqarish mumkin emas.
     */
    public function canModerateCommentAuthor(?User $author): bool
    {
        if (! $this->isOnlyModerator()) {
            return true;
        }

        if (! $author) {
            return true;
        }

        return ! $author->isAdmin();
    }

    /**
     * Post yoki ustozlar sahifasidagi izohni tahrirlash/o‘chirish (controller va view bilan bir xil).
     */
    public function canManageCommentAsStaff(?User $commentAuthor, int|string|null $commentUserId): bool
    {
        if ((int) ($commentUserId ?? 0) === (int) $this->id) {
            return true;
        }

        if ($this->isAdmin()) {
            return true;
        }

        if (! $this->hasRole(self::ROLE_MODERATOR)) {
            return false;
        }

        return $this->canModerateCommentAuthor($commentAuthor);
    }

    /**
     * Foydalanuvchi va uning ota-onasiga bloklash to'g'risida to'liq stikerli va ma'muriyat havolali Telegram xabarnoma yuborish.
     */
    public function sendBlockNotification(User $blockedBy, string $durationText, ?\Carbon\CarbonInterface $blockedUntil, string $reason): void
    {
        if (! $this->telegram_chat_id && (! method_exists($this, 'linkedParents') || $this->linkedParents->isEmpty())) {
            return;
        }

        $adminName = htmlspecialchars($blockedBy->buildNameFromParts() ?: $blockedBy->name);
        $userName = htmlspecialchars($this->buildNameFromParts() ?: $this->name);
        $unblockTime = $blockedUntil ? $blockedUntil->format('d.m.Y H:i') : 'Cheksiz (Butun umr)';
        $contactUrl = route('contact');

        $text = "🚫 <b>Hisobingiz bloklandi</b>\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."👤 <b>Foydalanuvchi:</b> {$userName}\n"
            ."👨‍💼 <b>Bloklagan:</b> {$adminName}\n"
            ."⏰ <b>Muddat:</b> {$durationText}\n"
            ."📅 <b>Qachon gacha:</b> {$unblockTime}\n\n"
            ."📝 <b>Sabab:</b>\n"
            .htmlspecialchars($reason)."\n\n"
            ."━━━━━━━━━━━━━━━━━━━━\n\n"
            ."⚠️ <i>Blok muddati tugagandan so'ng hisobingiz avtomatik faollashadi.</i>\n\n"
            ."📩 <b>Noto‘g‘ri bloklandimi?</b>\n"
            ."Agar bloklash nohaq yoki xatolik deb hisoblasangiz, quyidagi havola orqali maktab ma'muriyatiga murojaat qoldirishingiz mumkin:\n"
            ."🔗 <a href=\"{$contactUrl}\">Ma'muriyatga murojaat qilish</a>";

        $replyMarkup = [
            'inline_keyboard' => [
                [
                    [
                        'text' => '📩 Ma\'muriyatga murojaat qilish',
                        'url' => $contactUrl,
                    ],
                ],
            ],
        ];

        $telegram = app(\App\Services\TelegramService::class);

        if ($this->telegram_chat_id) {
            $telegram->sendMessage((int) $this->telegram_chat_id, $text, $replyMarkup);
        }

        if (method_exists($this, 'notifyLinkedParents')) {
            $this->notifyLinkedParents($text);
        }
    }

    public function isTeacher(): bool
    {
        return $this->hasRole(self::ROLE_TEACHER);
    }

    public function canAccessDashboard(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN,
            self::ROLE_EDITOR,
            self::ROLE_MODERATOR,
        ]);
    }

    public function canManageContent(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN,
            self::ROLE_EDITOR,
        ]);
    }

    /**
     * Izohlar va aloqa xabarlari — faqat super admin, admin va moderator.
     * Editor faqat yangiliklar/taqvim/kategoriyalar (canManageContent) bilan cheklanadi.
     */
    public function canManageInbox(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN,
            self::ROLE_MODERATOR,
        ]);
    }

    public function canManageEducation(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN,
            self::ROLE_TEACHER,
        ]);
    }

    public function hasLinkedActiveTeacherProfile(): bool
    {
        if (array_key_exists('active_teacher_profile_count', $this->attributes)) {
            return (int) $this->attributes['active_teacher_profile_count'] > 0;
        }

        return $this->teacherProfile()
            ->where('is_active', true)
            ->exists();
    }

    public function hasCreatedCourse(): bool
    {
        if (array_key_exists('created_courses_count', $this->attributes)) {
            return (int) $this->attributes['created_courses_count'] > 0;
        }

        return $this->createdCourses()->exists();
    }

    /**
     * Teacher kurs ochish limitiga yetganmi?
     * Donor rank ga qarab limit farqlanadi:
     * - Oddiy: 1 ta
     * - Supporter: 2 ta
     * - Premium: 3 ta
     * - VIP: 3 ta
     */
    public function hasReachedCourseOpenLimit(): bool
    {
        $limit = 1;
        if ($this->isAdmin()) {
            $limit = 3; // Adminlar uchun VIP darajasida
        } elseif ($this->isDonor()) {
            $limit = match ($this->donation_rank) {
                'supporter' => 2,
                'premium'   => 3,
                'vip'       => 3,
                default     => 1,
            };
        }

        if (array_key_exists('created_courses_count', $this->attributes)) {
            return (int) $this->attributes['created_courses_count'] >= $limit;
        }

        return $this->createdCourses()->count() >= $limit;
    }

    public function hasCourseOpenApproval(): bool
    {
        return (bool) ($this->course_open_approved ?? false);
    }

    /** Admin javobini kutayotgan so'rov (ruxsat berilmagan). */
    public function hasPendingCourseOpenRequest(): bool
    {
        return (bool) ($this->course_open_request_pending ?? false)
            && ! $this->hasCourseOpenApproval();
    }

    public function canManageExams(): bool
    {
        return $this->isAdmin() || $this->isTeacher();
    }

    public function canManageTeachers(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN,
            self::ROLE_EDITOR,
        ]);
    }

    public function canManageSystem(): bool
    {
        return $this->hasAnyRole([
            self::ROLE_SUPER_ADMIN,
            self::ROLE_ADMIN,
        ]);
    }

    /**
     * Kursni ushbu foydalanuvchi yaratganmi (o‘qituvchi paneli uchun).
     */
    public function ownsCourse(Course $course): bool
    {
        return (int) $course->created_by === (int) $this->id;
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active;
    }

    public function canManage(User $user): bool
    {
        return $this->roleLevel() > $user->roleLevel();
    }

    public function canAssignRole(Role $role): bool
    {
        if ($role->name === self::ROLE_SUPER_ADMIN) {
            return $this->isSuperAdmin();
        }

        return $this->roleLevel() > (int) $role->level;
    }

    public function getRoleAttribute(): string
    {
        return $this->resolvedRoleName();
    }

    public function getRoleLabelAttribute(): string
    {
        $resolvedRoleName = $this->resolvedRoleName();

        return $this->localizedRoleLabel($resolvedRoleName);
    }

    public function getAdminRoleBadgeClassAttribute(): string
    {
        return match ($this->role) {
            self::ROLE_SUPER_ADMIN => 'bg-dark',
            self::ROLE_ADMIN => 'bg-danger',
            self::ROLE_EDITOR => 'bg-warning',
            self::ROLE_MODERATOR => 'bg-info',
            default => 'bg-secondary',
        };
    }

    public function isParent(): bool
    {
        return (bool) $this->is_parent;
    }

    /**
     * Faqat ota-ona bo'lib, hech qanday katta rol (teacher/admin) ga ega bo'lmagan.
     * Teacher yoki admin rolidagi ota-onalar imtihon/kursdan foydalana oladi.
     */
    public function isParentOnly(): bool
    {
        if (! $this->is_parent) {
            return false;
        }
        // Teacher yoki undan yuqori rolidagi ota-onalar cheklovdan mustasno
        return ! ($this->isTeacher() || $this->isAdmin());
    }

    public function canTakeExams(): bool
    {
        // Ota-ona bo'lsa ham teacher/admin rollarda bo'lsa imtihon topshira oladi
        return ! $this->isParentOnly();
    }

    /** O‘quvchi sinfi faqat oddiy foydalanuvchilar uchun; xodimlar — «Barcha sinflar» (role_id.level asosida). */
    public function hasUniversalGrade(): bool
    {
        if ($this->is_parent) {
            return true;
        }

        $this->loadMissing('roleRelation');

        $relationLevel = (int) ($this->roleRelation?->level ?? 0);
        if ($relationLevel > self::ROLE_HIERARCHY[self::ROLE_USER]) {
            return true;
        }

        return $this->resolvedRoleName() !== self::ROLE_USER;
    }

    public function displayGrade(string $emptyLabel = 'Kiritilmagan'): string
    {
        if ($this->is_parent) {
            return 'Ota-ona';
        }

        if ($this->hasUniversalGrade()) {
            return self::UNIVERSAL_GRADE_LABEL;
        }

        $grade = trim((string) ($this->grade ?? ''));

        return $grade !== '' ? $grade : $emptyLabel;
    }

    public function getGradeLabelAttribute(): string
    {
        return $this->displayGrade();
    }

    public function needsGradeSelection(): bool
    {
        if ($this->is_parent || $this->hasUniversalGrade()) {
            return false;
        }

        $grade = normalize_school_grade((string) ($this->grade ?? ''));

        if ((bool) ($this->grade_needs_selection ?? false)) {
            return true;
        }

        return $grade !== null && ! in_array($grade, school_student_grade_options(), true);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(UserNotification::class);
    }

    public function avatarUrl(): ?string
    {
        if (empty($this->avatar)) {
            return null;
        }

        return app_storage_asset($this->avatar);
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return $this->avatarUrl();
    }

    public function getAvatarInitialAttribute(): string
    {
        $name = trim((string) ($this->name ?? 'U'));

        return Str::upper(Str::substr($name !== '' ? $name : 'U', 0, 1));
    }

    public function localizedRoleLabel(?string $roleName = null, ?string $locale = null): string
    {
        $resolvedRoleName = $roleName ?: $this->resolvedRoleName();
        $locale = trim((string) ($locale ?: app()->getLocale() ?: 'uz'));

        if (isset(self::ROLE_LABELS[$locale][$resolvedRoleName])) {
            return self::ROLE_LABELS[$locale][$resolvedRoleName];
        }

        if (isset(self::ROLE_LABELS['uz'][$resolvedRoleName])) {
            return self::ROLE_LABELS['uz'][$resolvedRoleName];
        }

        return self::ROLES[$resolvedRoleName] ?? $resolvedRoleName;
    }

    protected static function hasLegacyRoleColumn(): bool
    {
        if (self::$legacyRoleColumnExists !== null) {
            return self::$legacyRoleColumnExists;
        }

        self::$legacyRoleColumnExists = Schema::hasTable('users') && Schema::hasColumn('users', 'role');

        return self::$legacyRoleColumnExists;
    }

    protected function legacyRoleName(): string
    {
        if (! self::hasLegacyRoleColumn()) {
            return '';
        }

        $legacyRoleName = trim((string) ($this->getRawOriginal('role') ?? $this->attributes['role'] ?? ''));

        return array_key_exists($legacyRoleName, self::ROLE_HIERARCHY) ? $legacyRoleName : '';
    }

    protected function relationRoleName(): string
    {
        $this->loadMissing('roleRelation');

        $relationRoleName = trim((string) ($this->roleRelation?->name ?? ''));

        return array_key_exists($relationRoleName, self::ROLE_HIERARCHY) ? $relationRoleName : '';
    }

    protected function resolvedRoleName(): string
    {
        $relationRoleName = $this->relationRoleName();
        $legacyRoleName = $this->legacyRoleName();

        if ($relationRoleName === '') {
            return $legacyRoleName !== '' ? $legacyRoleName : self::ROLE_USER;
        }

        if ($legacyRoleName === '') {
            return $relationRoleName;
        }

        return self::ROLE_HIERARCHY[$legacyRoleName] > self::ROLE_HIERARCHY[$relationRoleName]
            ? $legacyRoleName
            : $relationRoleName;
    }

    public function syncRolePivot(): void
    {
        if (! Schema::hasTable('roles_user')) {
            return;
        }

        if (! $this->role_id) {
            $this->roles()->detach();

            return;
        }

        $this->roles()->sync([$this->role_id]);
    }

    public static function lastSeenSchemaReady(): bool
    {
        if (self::$lastSeenColumnExists !== null) {
            return self::$lastSeenColumnExists;
        }

        try {
            return self::$lastSeenColumnExists = Schema::hasTable('users') && Schema::hasColumn('users', 'last_seen_at');
        } catch (\Throwable) {
            return false;
        }
    }

    public static function flushLastSeenSchemaCache(): void
    {
        self::$lastSeenColumnExists = null;
    }

    public function isOnlineNow(int $minutes = self::ONLINE_WINDOW_MINUTES): bool
    {
        return $this->last_seen_at !== null
            && $this->last_seen_at->greaterThanOrEqualTo(now()->subMinutes($minutes));
    }

    public function lastSeenHuman(string $fallback = 'Hali kirmagan'): string
    {
        if ($this->isOnlineNow()) {
            return 'Hozir onlayn';
        }

        if ($this->last_seen_at) {
            return $this->last_seen_at->timezone('Asia/Tashkent')->diffForHumans();
        }

        return $fallback;
    }

    /**
     * @param  Builder<User>  $query
     * @return Builder<User>
     */
    public function scopeOnlineNow(Builder $query, int $minutes = self::ONLINE_WINDOW_MINUTES): Builder
    {
        return $query
            ->whereNotNull('last_seen_at')
            ->where('last_seen_at', '>=', now()->subMinutes($minutes));
    }
}

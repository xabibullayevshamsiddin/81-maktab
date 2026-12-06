<?php

namespace App\Models\Concerns;

use App\Models\Donation;
use App\Services\UserActivityLogger;
use App\Support\PublicStorage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Trait HasDonationRank
 *
 * @property-read string|null $donation_rank
 * @property-read string|null $donation_rank_expires_at
 * @property-read string|null $banner_image
 * @property-read string|null $profile_theme
 * @property-read string|null $badge_style
 * @property-read string|null $comment_style
 * @property-read string|null $chat_style
 * @property-read string|null $show_expiry_badge
 * @property-read string|null $name_font_weight
 * @property-read string|null $username_color
 * @property-read int $total_donated
 */
trait HasDonationRank
{
    /** @var array<string,mixed>|null Cached list of valid donor columns present in DB */
    protected static ?array $userDonorColumns = null;

    /** @var array<string,mixed> instance-level memoize cache */
    private array $_donorCache = [];

    public static function bootHasDonationRank(): void
    {
        static::saved(function ($model): void {
            $model->_donorCache = [];
        });
    }

    public static function donorCustomizationDefaults(): array
    {
        return [
            'profile_theme' => null,
            'badge_style' => null,
            'comment_style' => null,
            'chat_style' => null,
            'name_font_weight' => '700',
            'name_font_family' => null,
            'username_color' => null,
            'donor_cursor_animation' => false,
            'donor_cursor_type' => null,
            'profile_bg_style' => 'plain',
            'badge_position' => 'after',
            'banner_animation' => 'none',
            'status_emoji' => null,
            'donor_text_selection' => 'off',
            'banner_image' => null,
            'show_expiry_badge' => '1',
            'custom_css' => null,
            'profile_border_style' => null,
            'profile_glow' => null,
        ];
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function completedDonations(): HasMany
    {
        return $this->hasMany(Donation::class)->where("status", Donation::STATUS_COMPLETED);
    }

    public function scopeActiveDonors(Builder $query): Builder
    {
        return $query
            ->whereNotNull('donation_rank')
            ->where(function (Builder $q) {
                $q->whereNull('donation_rank_expires_at')
                    ->orWhere('donation_rank_expires_at', '>', now());
            });
    }

    public function isDonor(): bool
    {
        if (!array_key_exists('isDonor', $this->_donorCache)) {
            $this->_donorCache['isDonor'] = $this->donation_rank !== null && !$this->isDonationExpired();
        }
        return $this->_donorCache['isDonor'];
    }

    /**
     * Profil ko'rinishi (tema, fon, badge, shrift, kursor) ni sozlash huquqi:
     * faol donorlar hamda admin/super adminlar.
     */
    public function canCustomizeAppearance(): bool
    {
        return $this->isDonor() || (method_exists($this, 'isAdmin') && $this->isAdmin());
    }

    /**
     * Vizual ko'rinish effektlari (fon, kursor, shrift, badge, chat/izoh uslubi) faolmi?
     * Faol donorlar yoki o'ziga ruxsat etilgan Admin temasini (Gold/Royal/Phoenix) tanlagan adminlar uchun.
     */
    public function hasVisualAppearance(): bool
    {
        return $this->isDonor() || (method_exists($this, 'isAdmin') && $this->isAdmin() && $this->effectiveTheme() !== null);
    }

    public function isDonationExpired(): bool
    {
        if (!array_key_exists('isDonationExpired', $this->_donorCache)) {
            if ($this->donation_rank === null) {
                $this->_donorCache['isDonationExpired'] = true;
            } else {
                $this->_donorCache['isDonationExpired'] = $this->donation_rank_expires_at !== null
                    && $this->donation_rank_expires_at->isPast();
            }
        }
        return $this->_donorCache['isDonationExpired'];
    }

    public function donorRankLabel(): ?string
    {
        if (!$this->isDonor()) {
            return null;
        }
        $config = Donation::configForRank($this->donation_rank);
        return $config["label"] ?? $this->donation_rank;
    }

    /**
     * Foydalanuvchining donor imtiyozi bo'yicha blok (ban) muddati qisqarish foizi.
     * Foiz Donation::RANK_CONFIG dagi ban_reduction_percent dan; oddiy foydalanuvchi: 0%.
     */
    public function getBanReductionPercent(): int
    {
        if (! $this->isDonor()) {
            return 0;
        }

        return Donation::banReductionPercent($this->donation_rank);
    }

    /**
     * Berilgan blok muddati kodi (1h, 1d, 1w, 1m, forever) bo'yicha donor chegirmasini
     * hisobga olgan holda tugash vaqti ($blockedUntil) va matnini ($durationText) hisoblash.
     *
     * @return array{blocked_until: ?\Carbon\Carbon, duration_text: string, discount_percent: int}
     */
    public function calculateBlockDuration(string $durationCode): array
    {
        $baseSeconds = match ($durationCode) {
            '1h'      => 3600,
            '1d'      => 86400,
            '1w'      => 7 * 86400,
            '1m'      => 30 * 86400,
            'forever' => null,
            default   => 86400,
        };

        $baseText = match ($durationCode) {
            '1h'      => '1 soat',
            '1d'      => '1 kun',
            '1w'      => '1 hafta',
            '1m'      => '1 oy',
            'forever' => 'Butun umr',
            default   => '1 kun',
        };

        if ($baseSeconds === null || $durationCode === 'forever') {
            return [
                'blocked_until'    => null,
                'duration_text'    => $baseText,
                'discount_percent' => 0,
            ];
        }

        $discountPercent = $this->getBanReductionPercent();

        if ($discountPercent <= 0) {
            return [
                'blocked_until'    => now()->addSeconds($baseSeconds),
                'duration_text'    => $baseText,
                'discount_percent' => 0,
            ];
        }

        $reducedSeconds = (int) round($baseSeconds * (100 - $discountPercent) / 100);
        $blockedUntil = now()->addSeconds($reducedSeconds);
        $rankLabel = $this->donorRankLabel() ?? 'Donor';
        $durationText = "{$baseText} (-{$discountPercent}% {$rankLabel} imtiyozi)";

        return [
            'blocked_until'    => $blockedUntil,
            'duration_text'    => $durationText,
            'discount_percent' => $discountPercent,
        ];
    }

    /**
     * Foydalanuvchining joriy haqiqiy temasini qaytaradi.
     *
     * 1. Avval profile_theme (foydalanuvchi tanlagan) ni tekshiradi.
     * 2. Agar u ruxsat etilmasa (masalan, VIP donor eski 'premium' qiymatida qolgan) —
     *    donor rankiga qaytadi.
     * 3. Hech narsa ruxsat etilmasa — null (faqat plain ko'rinishi mumkin).
     *
     * Bu yagona manba — badge, ism rangi, comment rangi, theme klassi hammasi shu yerdan oladi.
     * Natijada "faqat o'z ranki" qoidasi saqlanadi, lekin eski/inconsist ma'lumotlar ham mos tushadi.
     */
    public function effectiveTheme(): ?string
    {
        if (!array_key_exists('effectiveTheme', $this->_donorCache)) {
            $selected = $this->profile_theme;
            if ($selected === 'plain') {
                $this->_donorCache['effectiveTheme'] = null;
                return $this->_donorCache['effectiveTheme'];
            }

            if ($selected && Donation::themeAllowedForUser($selected, $this)) {
                $this->_donorCache['effectiveTheme'] = $selected;
                return $this->_donorCache['effectiveTheme'];
            }

            if ($this->isDonor()) {
                $rank = $this->donation_rank;
                if ($rank && Donation::themeAllowedForUser($rank, $this)) {
                    $this->_donorCache['effectiveTheme'] = $rank;
                    return $this->_donorCache['effectiveTheme'];
                }
            }

            $this->_donorCache['effectiveTheme'] = null;
        }
        return $this->_donorCache['effectiveTheme'];
    }

    /**
     * Donor / Admin tema badge HTML
     */
    public function donorBadgeHtml(bool $locked = false): string
    {
        $cacheKey = 'donorBadgeHtml_' . ($locked ? '1' : '0');
        if (array_key_exists($cacheKey, $this->_donorCache)) {
            return $this->_donorCache[$cacheKey];
        }

        $theme = $this->effectiveTheme() ?? ($this->isDonor() ? $this->donation_rank : null);
        if (!$locked && !$this->isDonor() && !$theme) {
            return $this->_donorCache[$cacheKey] = "";
        }

        $config = Donation::themeConfig($theme) ?? Donation::configForRank($this->donation_rank);
        if (!$config) {
            return $this->_donorCache[$cacheKey] = "";
        }

        $label = $config["label"];
        $icon = $config["badge_icon"];
        $badgeStyle = $this->badge_style ?? "default";
        $styleClass = "donor-badge--" . $badgeStyle;
        $themeAllowed = $theme ? Donation::themeAllowedForUser($theme, $this) : false;

        if ($locked || !$themeAllowed) {
            $title = e("Sotib olish uchun Donat boling!");
            return $this->_donorCache[$cacheKey] = "<span class=\"donor-badge donor-badge--locked {$styleClass}\" title=\"{$title}\">"
                . "<i class=\"fa-solid fa-lock\"></i>"
                . ($badgeStyle !== "icon" ? " {$label}</span>" : "</span>");
        }

        $themeType = $config["type"] ?? "donor";
        $showExpiry = ($this->show_expiry_badge ?? "1") === "1";
        $daysLeft = 0;
        if ($showExpiry && $themeType === "donor" && $this->donation_rank_expires_at) {
            $diff = (int) $this->donation_rank_expires_at->diffInDays(now(), false);
            $daysLeft = $diff > 0 ? $diff : 0;
        }
        $expiryTitle = $daysLeft > 0 ? " title=\"" . e($this->formatRemainingTime()) . "\"" : "";
        $expirySuffix = $daysLeft > 0 && $badgeStyle !== "icon"
            ? " <span class=\"donor-badge-days\">{$daysLeft}k</span>" : "";
        $badgeKey = $theme ?? $this->donation_rank;

        return $this->_donorCache[$cacheKey] = "<span class=\"donor-badge donor-badge--{$badgeKey} {$styleClass}\"{$expiryTitle}>"
            . "<i class=\"{$icon}\"></i>"
            . ($badgeStyle !== "icon" ? " {$label}" : "")
            . $expirySuffix
            . "</span>";
    }

    public function donorCommentColor(): ?string
    {
        if (!array_key_exists('donorCommentColor', $this->_donorCache)) {
            $theme = $this->effectiveTheme();
            if (!$theme) {
                $this->_donorCache['donorCommentColor'] = null;
            } else {
                $cfg = Donation::themeConfig($theme);
                $this->_donorCache['donorCommentColor'] = $cfg
                    ? ($cfg["badge_color"] ?? null)
                    : (Donation::configForRank($this->donation_rank)["comment_color"] ?? null);
            }
        }
        return $this->_donorCache['donorCommentColor'];
    }

    public function donorMaxAvatarSize(): int
    {
        if ($this->isAdmin()) {
            return 51200; // 50 MB — adminlar uchun (VIP darajasida)
        }
        if (!$this->isDonor()) {
            return 4096; // 4 MB — oddiy foydalanuvchilar uchun
        }
        return Donation::configForRank($this->donation_rank)["max_avatar_size_kb"] ?? 4096;
    }

    public function donorAiChatLimit(): int
    {
        if ($this->isAdmin()) {
            return PHP_INT_MAX; // Cheksiz — adminlar uchun (VIP darajasida)
        }
        if (!$this->isDonor()) {
            return 30; // Kunlik
        }
        $limit = Donation::configForRank($this->donation_rank)["ai_chat_limit"] ?? 30;
        return $limit === -1 ? PHP_INT_MAX : $limit;
    }

    public function donorPriority(): int
    {
        if (!$this->isDonor()) {
            return 0;
        }
        return Donation::configForRank($this->donation_rank)["priority"] ?? 0;
    }

    public function donorBannerUrl(): ?string
    {
        if (!$this->isDonor()) {
            return null;
        }
        return $this->banner_image ? app_storage_asset($this->banner_image) : null;
    }

    public function donorUsernameColor(): ?string
    {
        if (!array_key_exists('donorUsernameColor', $this->_donorCache)) {
            $theme = $this->effectiveTheme();
            if (!$theme) {
                $this->_donorCache['donorUsernameColor'] = null;
            } else {
                $cfg = Donation::themeConfig($theme) ?? Donation::configForRank($theme);
                $this->_donorCache['donorUsernameColor'] = $cfg["badge_color"] ?? null;
            }
        }
        return $this->_donorCache['donorUsernameColor'];
    }

    public function donorThemeClass(): string
    {
        if (!array_key_exists('donorThemeClass', $this->_donorCache)) {
            $theme = $this->effectiveTheme();
            $this->_donorCache['donorThemeClass'] = $theme ? "profile-theme-" . $theme : "";
        }
        return $this->_donorCache['donorThemeClass'];
    }

    public function donorCanExport(): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        return $this->isDonor();
    }

    public function donorCanEmoji(): bool
    {
        return $this->isDonor() && in_array($this->donation_rank, [Donation::RANK_VIP], true);
    }

    /**
     * Donor muddati o'tgan bo'lsa, darhol rank va barcha donor sozlamalarini bazadan tozalash.
     */
    public function expireDonationIfPast(bool $logActivity = true): bool
    {
        if ($this->donation_rank === null || ! $this->isDonationExpired()) {
            return false;
        }

        $oldRank = $this->donation_rank;
        $oldBanner = $this->banner_image;

        $this->donation_rank = null;
        $this->donation_rank_expires_at = null;
        $this->clearDonorCustomizations(true);

        if (is_string($oldBanner) && $oldBanner !== '') {
            try {
                PublicStorage::delete($oldBanner);
            } catch (\Throwable) {
                // ignore storage cleanup failure
            }
        }

        if ($logActivity) {
            try {
                UserActivityLogger::log(
                    $this,
                    'donation_expired',
                    "Donor muddati tugadi: {$oldRank}",
                    ['old_rank' => $oldRank],
                    ['old_rank' => $oldRank, 'expired_at' => now()->toDateTimeString()]
                );
            } catch (\Throwable) {
                // ignore activity log failure
            }
        }

        return true;
    }

    /**
     * Donor customizatsiyalarini standart holatga qaytarish (revoke yoki expire bo'lganda).
     */
    public function clearDonorCustomizations(bool $save = false): void
    {
        if (static::$userDonorColumns === null) {
            try {
                $tableColumns = \Illuminate\Support\Facades\Schema::getColumnListing($this->getTable());
                static::$userDonorColumns = array_intersect_key(
                    static::donorCustomizationDefaults(),
                    array_flip($tableColumns)
                );
            } catch (\Throwable) {
                static::$userDonorColumns = static::donorCustomizationDefaults();
            }
        }

        $this->forceFill(static::$userDonorColumns);
        $this->_donorCache = [];

        if ($save) {
            $this->save();
        }
    }

    public function donorCursorAnimation(): bool
    {
        if (! $this->hasVisualAppearance()) {
            return false;
        }

        return (bool) ($this->donor_cursor_animation ?? false);
    }

    public function donorCursorType(): ?string
    {
        if (! $this->hasVisualAppearance()) {
            return null;
        }

        return $this->donor_cursor_type;
    }

    public function donorStatusEmoji(): ?string
    {
        if (! $this->hasVisualAppearance()) {
            return null;
        }

        return $this->status_emoji;
    }

    public function donorBadgePosition(): string
    {
        if (! $this->hasVisualAppearance()) {
            return 'after';
        }

        return $this->badge_position ?? 'after';
    }

    public function donorNameFontWeight(): string
    {
        if (! $this->hasVisualAppearance()) {
            return '700';
        }

        return $this->name_font_weight ?? '700';
    }

    public function donorNameFontFamily(): ?string
    {
        if (! $this->hasVisualAppearance()) {
            return null;
        }

        return $this->name_font_family;
    }

    public function donorProfileBgStyle(): string
    {
        if (! $this->hasVisualAppearance()) {
            return 'plain';
        }

        return $this->profile_bg_style ?? 'plain';
    }

    public function donorBannerAnimation(): string
    {
        if (! $this->hasVisualAppearance()) {
            return 'none';
        }

        return $this->banner_animation ?? 'none';
    }

    public function donorTextSelection(): string
    {
        if (! $this->hasVisualAppearance()) {
            return 'off';
        }

        return $this->donor_text_selection ?? 'off';
    }

    public function donorCommentStyle(): ?string
    {
        if (! $this->hasVisualAppearance()) {
            return null;
        }

        return $this->comment_style;
    }

    public function donorChatStyle(): ?string
    {
        if (! $this->hasVisualAppearance()) {
            return null;
        }

        return $this->chat_style;
    }

    public function activateDonationRank(string $rank, int $amount = 0, string $paymentSystem = "manual", ?string $paymentId = null, int $durationDays = 30, bool $notifyTelegram = true, bool $extendCurrent = true): Donation
    {
        $config = Donation::configForRank($rank);

        // Qolgan muddatni hisoblash: agar joriy obuna hali tugamagan bo'lsa, yangi muddat qo'shiladi
        $baseDate = ($extendCurrent && $this->donation_rank_expires_at && $this->donation_rank_expires_at->isFuture())
            ? $this->donation_rank_expires_at
            : now();
        $expiresAt = $baseDate->copy()->addDays($durationDays);

        $donation = $this->donations()->create([
            "rank" => $rank,
            "amount" => $amount,
            "payment_system" => $paymentSystem,
            "payment_id" => $paymentId,
            "status" => Donation::STATUS_COMPLETED,
            "paid_at" => now(),
            "expires_at" => $expiresAt,
        ]);

        // Joriy rankni saqlab qolish logikasi:
        // Faqat joriy obuna HALI FAOL bo'lsa va yangi rankdan yuqori bo'lsa, uni saqlab qolamiz
        $currentRank = $this->isDonor() ? $this->donation_rank : null;
        $currentRankConfig = $currentRank ? Donation::configForRank($currentRank) : null;
        $newRankConfig = Donation::configForRank($rank);
        
        $shouldUpgrade = true;
        if ($currentRank && $currentRankConfig && $newRankConfig) {
            // Agar joriy rank yangi rankdan yuqori priorityga ega bo'lsa, upgrade qilmaymiz
            if (($currentRankConfig["priority"] ?? 0) > ($newRankConfig["priority"] ?? 0)) {
                $shouldUpgrade = false;
                // Faqat expiration ni uzaytiramiz (agar yangi muddat uzunroq bo'lsa)
                if ($this->donation_rank_expires_at && $expiresAt->isAfter($this->donation_rank_expires_at)) {
                    $this->forceFill([
                        "donation_rank_expires_at" => $expiresAt,
                        "total_donated" => ($this->total_donated ?? 0) + $amount,
                    ])->save();
                } else {
                    $this->forceFill([
                        "total_donated" => ($this->total_donated ?? 0) + $amount,
                    ])->save();
                }
            }
        }
        
        if ($shouldUpgrade) {
            $this->forceFill([
                "donation_rank" => $rank,
                "donation_rank_expires_at" => $expiresAt,
                "total_donated" => ($this->total_donated ?? 0) + $amount,
                "username_color" => $config["badge_color"],
                "profile_theme" => $rank,
            ])->save();
        }

        $this->_donorCache = [];

        UserActivityLogger::log(
            $this,
            \App\Models\UserActivity::TYPE_DONATION_PURCHASED,
            'Donat sotib olindi: ' . $config["label"] . ' (' . number_format($amount) . ' so\'m)',
            ["rank" => $rank, "amount" => 0],
            ["rank" => $rank, "amount" => $amount, "expires_at" => $expiresAt->toDateTimeString()]
        );

        // Telegram tabrik xabari
        if ($notifyTelegram && $this->telegram_chat_id) {
            $this->sendDonorActivationTelegram($rank, $expiresAt, $amount);
        }

        return $donation;
    }

    /**
     * Qolgan vaqtni kun/soat/daqiqa formatida qaytarish.
     * Misol: "12 kun 5 soat 30 daqiqa"
     */
    public function formatRemainingTime(): string
    {
        if (! $this->donation_rank_expires_at) {
            return '';
        }

        $now = now();
        if ($this->donation_rank_expires_at->isPast()) {
            return 'Muddati tugagan';
        }

        $diff = $now->diff($this->donation_rank_expires_at);
        $parts = [];

        if ($diff->days > 0) {
            $parts[] = $diff->days . ' kun';
        }
        if ($diff->h > 0) {
            $parts[] = $diff->h . ' soat';
        }
        if ($diff->i > 0 && empty($parts)) {
            // Faqat daqiqa qoldi
            $parts[] = $diff->i . ' daqiqa';
        }

        return implode(' ', $parts) ?: 'Kamroq 1 daqiqa';
    }

    private function sendDonorActivationTelegram(string $rank, \Illuminate\Support\Carbon $expiresAt, int $amount): void
    {
        try {
            $config = \App\Models\Donation::configForRank($rank);
            $label = $config["label"] ?? ucfirst($rank);
            $userName = htmlspecialchars($this->buildNameFromParts() ?: $this->name);
            $date = $expiresAt->format('d.m.Y');
            $formattedAmount = number_format($amount);

            $text = "🎉 <b>Tabriklaymiz!</b>\n"
                ."━━━━━━━━━━━━━━━━━━━━\n\n"
                ."Salom, <b>{$userName}</b>!\n\n"
                ."Siz <b>{$label}</b> donoriga aylandingiz! 🏆\n\n"
                ."💰 To'lov: <b>{$formattedAmount} so'm</b>\n"
                ."📅 Muddat: <b>{$date}</b> gacha\n\n"
                ."✨ Endi barcha imtiyozlardan foydalanishingiz mumkin!\n"
                ."━━━━━━━━━━━━━━━━━━━━";

            $telegram = app(\App\Services\TelegramService::class);
            $telegram->sendMessage((int) $this->telegram_chat_id, $text);
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error('Telegram donor activation notification failed', [
                'user_id' => $this->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}

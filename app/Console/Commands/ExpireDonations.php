<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\TelegramService;
use App\Services\UserActivityLogger;
use App\Support\PublicStorage;
use Illuminate\Console\Command;

class ExpireDonations extends Command
{
    protected $signature = 'donations:expire';
    protected $description = 'Muddati tugagan donorlarni oddiy foydalanuvchiga tushirish';

    public function handle(): int
    {
        $expiredUsers = User::query()
            ->whereNotNull('donation_rank')
            ->whereNotNull('donation_rank_expires_at')
            ->where('donation_rank_expires_at', '<=', now())
            ->get();

        $count = 0;

        foreach ($expiredUsers as $user) {
            $oldRank = $user->donation_rank;
            $oldBanner = $user->banner_image;

            $user->donation_rank = null;
            $user->donation_rank_expires_at = null;
            $user->clearDonorCustomizations();
            $user->save();

            if (is_string($oldBanner) && $oldBanner !== '') {
                try {
                    PublicStorage::delete($oldBanner);
                } catch (\Throwable) {
                    // ignore
                }
            }

            UserActivityLogger::log(
                $user,
                'donation_expired',
                "Donor muddati tugadi: {$oldRank}",
                ['old_rank' => $oldRank],
                ['old_rank' => $oldRank, 'expired_at' => now()->toDateTimeString()]
            );

            // Telegram xabar yuborish
            if ($user->telegram_chat_id) {
                try {
                    $config = \App\Models\Donation::configForRank($oldRank);
                    $label = $config["label"] ?? ucfirst($oldRank);
                    $userName = htmlspecialchars($user->buildNameFromParts() ?: $user->name);
                    $text = "⏰ <b>Donor muddati tugadi</b>\n"
                        ."━━━━━━━━━━━━━━━━━━━━\n\n"
                        ."Salom, <b>{$userName}</b>!\n\n"
                        ."Sizning <b>{$label}</b> obunangiz muddati tugadi.\n\n"
                        ."🔐 Imtiyozlar vaqtincha cheklandi.\n"
                        ."💎 Yangi obuna sotib olish uchun saytga kiring.\n\n"
                        ."━━━━━━━━━━━━━━━━━━━━";
                    $telegram = app(TelegramService::class);
                    $telegram->sendMessage((int) $user->telegram_chat_id, $text);
                } catch (\Throwable $e) {
                    // ignore
                }
            }

            $count++;
            $this->line("  - {$user->name} ({$user->email}): {$oldRank} → oddiy foydalanuvchi");
        }

        // Donor emas, lekin eski donor sozlamalari qolib ketgan foydalanuvchilarni ham tozalash
        // (Admin va Super Adminlarning o'z Admin temalari — Gold/Royal/Phoenix — saqlab qolinadi)
        $staleUsers = User::query()
            ->whereNull('donation_rank')
            ->whereDoesntHave('roleRelation', fn ($q) => $q->whereIn('name', [User::ROLE_ADMIN, User::ROLE_SUPER_ADMIN]))
            ->where(function ($q) {
                $q->whereNotNull('profile_theme')
                    ->orWhereNotNull('username_color')
                    ->orWhereNotNull('name_font_family')
                    ->orWhereNotNull('status_emoji')
                    ->orWhereNotNull('banner_image')
                    ->orWhereNotNull('donor_cursor_type')
                    ->orWhere('donor_cursor_animation', true)
                    ->orWhere(function ($q2) {
                        $q2->whereNotNull('donor_text_selection')
                            ->where('donor_text_selection', '!=', 'off');
                    })
                    ->orWhere(function ($q2) {
                        $q2->whereNotNull('profile_bg_style')
                            ->where('profile_bg_style', '!=', 'plain');
                    })
                    ->orWhere(function ($q2) {
                        $q2->whereNotNull('banner_animation')
                            ->where('banner_animation', '!=', 'none');
                    });
            })
            ->get();

        $cleanedStale = 0;
        foreach ($staleUsers as $staleUser) {
            $oldBanner = $staleUser->banner_image;
            $staleUser->clearDonorCustomizations(true);
            if (is_string($oldBanner) && $oldBanner !== '') {
                try {
                    PublicStorage::delete($oldBanner);
                } catch (\Throwable) {
                    // ignore
                }
            }
            $cleanedStale++;
        }

        if ($count === 0 && $cleanedStale === 0) {
            $this->info('Muddati tugagan donor yo\'q.');
            return self::SUCCESS;
        }

        $this->info("Jami {$count} ta donor tushirildi, {$cleanedStale} ta eski donor sozlamalari tozalandi.");

        return self::SUCCESS;
    }
}

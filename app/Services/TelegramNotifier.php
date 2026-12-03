<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

/**
 * Saytdagi hodisalar uchun Telegram bildirishnomalari.
 *
 * - Xabar sahifa javobi yuborilgandan KEYIN jo'natiladi (foydalanuvchi Telegram'ni kutmaydi).
 * - Telegram xatosi saytni hech qachon yiqitmaydi — faqat logga yoziladi.
 * - Adminlar rol bo'yicha topiladi: Telegrami ulangan, faol foydalanuvchilar
 *   + .env dagi TELEGRAM_ADMIN_CHAT_ID (super admin chati).
 *
 * Matnlar HTML formatida: foydalanuvchi kiritgan har qanday qiymatni self::e() bilan o'rang.
 */
class TelegramNotifier
{
    /** Donat, kurs va foydalanuvchilar bo'yicha qaror qiluvchilar. */
    public const ADMINS = [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN];

    /** Aloqa xabarlari va izohlar bilan ishlaydiganlar. */
    public const INBOX = [User::ROLE_SUPER_ADMIN, User::ROLE_ADMIN, User::ROLE_MODERATOR];

    public function __construct(private readonly TelegramService $telegram)
    {
    }

    public static function e(?string $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function money(int $amount): string
    {
        return number_format($amount, 0, '.', ' ')." so'm";
    }

    /**
     * Bitta foydalanuvchiga (Telegrami ulangan bo'lsa).
     *
     * @param  array<string, string>  $buttons  ['Tugma matni' => 'https://...']
     */
    public function user(?User $user, string $text, array $buttons = []): void
    {
        if (! $user || ! $user->telegram_chat_id) {
            return;
        }

        $this->send([(int) $user->telegram_chat_id], $text, $buttons);
    }

    /**
     * Berilgan rollardagi barcha xodimlarga.
     *
     * @param  list<string>  $roles
     * @param  array<string, string>  $buttons
     */
    public function staff(array $roles, string $text, array $buttons = [], ?int $exceptUserId = null): void
    {
        $this->send($this->staffChatIds($roles, $exceptUserId), $text, $buttons);
    }

    public function admins(string $text, array $buttons = [], ?int $exceptUserId = null): void
    {
        $this->staff(self::ADMINS, $text, $buttons, $exceptUserId);
    }

    /**
     * @param  list<string>  $roles
     * @return list<int>
     */
    public function staffChatIds(array $roles, ?int $exceptUserId = null): array
    {
        $ids = User::query()
            ->whereNotNull('telegram_chat_id')
            ->where('is_active', true)
            ->when($exceptUserId, fn ($query) => $query->whereKeyNot($exceptUserId))
            ->whereHas('roleRelation', fn ($query) => $query->whereIn('name', $roles))
            ->pluck('telegram_chat_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        // Super admin chati (.env / sozlamalar) — boshqa xodim o'zi bo'lsa ham takrorlanmaydi.
        $configured = $this->telegram->resolveAdminChatId();
        if ($configured !== null && in_array(User::ROLE_SUPER_ADMIN, $roles, true)) {
            $except = $exceptUserId ? User::query()->whereKey($exceptUserId)->value('telegram_chat_id') : null;
            if ((int) $except !== $configured) {
                $ids[] = $configured;
            }
        }

        return array_values(array_unique(array_filter($ids)));
    }

    /**
     * @param  list<int>  $chatIds
     * @param  array<string, string>  $buttons
     */
    private function send(array $chatIds, string $text, array $buttons): void
    {
        if ($chatIds === [] || trim((string) config('telegram.bot_token', '')) === '') {
            return;
        }

        $markup = $this->buttons($buttons);
        $telegram = $this->telegram;

        app()->terminating(static function () use ($chatIds, $text, $markup, $telegram): void {
            foreach ($chatIds as $chatId) {
                try {
                    $telegram->sendMessage($chatId, $text, $markup);
                } catch (\Throwable $e) {
                    Log::warning('telegram.notify_failed', ['chat_id' => $chatId, 'error' => $e->getMessage()]);
                }
            }
        });
    }

    /**
     * Telegram faqat ochiq https havolalarni tugma sifatida qabul qiladi (localhost'ni emas).
     *
     * @param  array<string, string>  $buttons
     */
    private function buttons(array $buttons): ?array
    {
        $rows = [];
        foreach ($buttons as $label => $url) {
            if (is_string($url) && str_starts_with($url, 'https://') && ! str_contains($url, '://localhost')) {
                $rows[] = [['text' => (string) $label, 'url' => $url]];
            }
        }

        return $rows === [] ? null : ['inline_keyboard' => $rows];
    }
}

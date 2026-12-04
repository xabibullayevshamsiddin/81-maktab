<?php

namespace App\Services\TelegramChannel;

use App\Models\SiteSetting;

/**
 * Telegram kanal integratsiyasi sozlamalari (site_settings jadvalida saqlanadi).
 */
class ChannelSettings
{
    public const CHAT_ID = 'tg_channel_chat_id';
    public const TITLE = 'tg_channel_title';
    public const USERNAME = 'tg_channel_username';
    public const ENABLED = 'tg_channel_import_enabled';
    public const CATEGORY_ID = 'tg_channel_category_id';
    public const DETECT_CALENDAR = 'tg_channel_detect_calendar';
    public const PENDING_CHAT_ID = 'tg_channel_pending_chat_id';
    public const PENDING_TITLE = 'tg_channel_pending_title';
    public const PENDING_USERNAME = 'tg_channel_pending_username';

    public function linkedChatId(): ?int
    {
        $raw = trim((string) SiteSetting::get(self::CHAT_ID, ''));

        return preg_match('/^-?\d+$/', $raw) && (int) $raw !== 0 ? (int) $raw : null;
    }

    public function isLinked(int $chatId): bool
    {
        return $this->linkedChatId() === $chatId;
    }

    public function enabled(): bool
    {
        return SiteSetting::get(self::ENABLED, '1') === '1';
    }

    public function detectCalendar(): bool
    {
        return SiteSetting::get(self::DETECT_CALENDAR, '1') === '1';
    }

    public function categoryId(): ?int
    {
        $raw = (string) SiteSetting::get(self::CATEGORY_ID, '');

        return ctype_digit($raw) && (int) $raw > 0 ? (int) $raw : null;
    }

    public function title(): ?string
    {
        return SiteSetting::get(self::TITLE) ?: null;
    }

    public function username(): ?string
    {
        $username = ltrim((string) SiteSetting::get(self::USERNAME, ''), '@');

        return $username !== '' ? $username : null;
    }

    public function link(int $chatId, ?string $title, ?string $username): void
    {
        SiteSetting::set(self::CHAT_ID, (string) $chatId);
        SiteSetting::set(self::TITLE, $title);
        SiteSetting::set(self::USERNAME, $username ? ltrim($username, '@') : null);
        $this->clearPending();
    }

    public function unlink(): void
    {
        SiteSetting::set(self::CHAT_ID, null);
        SiteSetting::set(self::TITLE, null);
        SiteSetting::set(self::USERNAME, null);
    }

    /** Kanal ma'lumoti o'zgarsa (nomi, @username) — yangilab boramiz. */
    public function refreshInfo(?string $title, ?string $username): void
    {
        if ($title !== null && $title !== $this->title()) {
            SiteSetting::set(self::TITLE, $title);
        }
        $username = $username ? ltrim($username, '@') : null;
        if ($username !== $this->username()) {
            SiteSetting::set(self::USERNAME, $username);
        }
    }

    /** @return array{chat_id: int, title: ?string, username: ?string}|null */
    public function pending(): ?array
    {
        $raw = trim((string) SiteSetting::get(self::PENDING_CHAT_ID, ''));
        if (! preg_match('/^-?\d+$/', $raw) || (int) $raw === 0) {
            return null;
        }

        return [
            'chat_id' => (int) $raw,
            'title' => SiteSetting::get(self::PENDING_TITLE) ?: null,
            'username' => SiteSetting::get(self::PENDING_USERNAME) ?: null,
        ];
    }

    public function setPending(int $chatId, ?string $title, ?string $username): void
    {
        SiteSetting::set(self::PENDING_CHAT_ID, (string) $chatId);
        SiteSetting::set(self::PENDING_TITLE, $title);
        SiteSetting::set(self::PENDING_USERNAME, $username ? ltrim($username, '@') : null);
    }

    public function clearPending(): void
    {
        SiteSetting::set(self::PENDING_CHAT_ID, null);
        SiteSetting::set(self::PENDING_TITLE, null);
        SiteSetting::set(self::PENDING_USERNAME, null);
    }
}

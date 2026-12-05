<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Telegram kanaldan kelgan har bir xabar (bitta xabar — bitta yozuv).
 * Albomdagi har bir rasm alohida xabar bo'lib keladi; ular media_group_id orqali bitta postga bog'lanadi.
 */
class TelegramChannelPost extends Model
{
    public const KIND_NEWS = 'news';
    public const KIND_CALENDAR = 'calendar';
    public const KIND_SKIP = 'skip';

    public const STATUS_AWAITING_LINK = 'awaiting_link';
    public const STATUS_AWAITING_APPROVAL = 'awaiting_approval';
    public const STATUS_IMPORTED = 'imported';
    public const STATUS_SKIPPED = 'skipped';
    public const STATUS_FAILED = 'failed';

    protected $guarded = ['id'];

    protected $casts = [
        'chat_id' => 'integer',
        'message_id' => 'integer',
        'message' => 'array',
        'posted_at' => 'datetime',
        'edited_at' => 'datetime',
    ];

    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    public function calendarEvent(): BelongsTo
    {
        return $this->belongsTo(CalendarEvent::class);
    }

    public function telegramUrl(?string $channelUsername): ?string
    {
        $username = ltrim((string) $channelUsername, '@');

        if ($username !== '') {
            return "https://t.me/{$username}/{$this->message_id}";
        }

        // Yopiq kanal: t.me/c/<id>/<post> — faqat a'zolar ochadi.
        $internalId = preg_replace('/^-100/', '', (string) $this->chat_id);

        return "https://t.me/c/{$internalId}/{$this->message_id}";
    }
}

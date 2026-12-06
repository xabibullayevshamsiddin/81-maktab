<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class TeacherChatMessage extends Model
{
    protected $fillable = [
        'user_id',
        'reply_to_id',
        'body',
        'voice_path',
        'voice_mime',
        'voice_duration',
        'voice_size',
    ];

    protected $casts = [
        'voice_duration' => 'integer',
        'voice_size' => 'integer',
    ];

    private static ?bool $schemaReady = null;

    protected static function booted(): void
    {
        static::deleted(function (self $message): void {
            if ($message->voice_path && Storage::disk('local')->exists($message->voice_path)) {
                try {
                    Storage::disk('local')->delete($message->voice_path);
                } catch (\Throwable) {
                    // Best-effort cleanup
                }
            }
        });
    }

    public static function schemaReady(): bool
    {
        if (self::$schemaReady !== null) {
            return self::$schemaReady;
        }

        try {
            return self::$schemaReady = Schema::hasTable('teacher_chat_messages');
        } catch (\Throwable) {
            return false;
        }
    }

    public static function flushSchemaCache(): void
    {
        self::$schemaReady = null;
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function replyTo(): BelongsTo
    {
        return $this->belongsTo(self::class, 'reply_to_id');
    }

    public function hasVoice(): bool
    {
        return filled($this->voice_path);
    }
}

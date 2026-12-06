<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class SystemErrorLog extends Model
{
    public const LEVEL_CRITICAL = 'critical';
    public const LEVEL_ERROR = 'error';
    public const LEVEL_WARNING = 'warning';

    protected $fillable = [
        'fingerprint',
        'level',
        'status_code',
        'exception_class',
        'message',
        'file',
        'line',
        'trace_excerpt',
        'method',
        'url',
        'route_name',
        'user_id',
        'ip_address',
        'device_type',
        'user_agent',
        'occurrences_count',
        'first_seen_at',
        'last_seen_at',
        'is_resolved',
        'resolved_by',
        'resolved_at',
    ];

    protected $casts = [
        'status_code' => 'integer',
        'line' => 'integer',
        'occurrences_count' => 'integer',
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'is_resolved' => 'boolean',
        'resolved_at' => 'datetime',
    ];

    private static ?bool $schemaReady = null;

    public static function schemaReady(): bool
    {
        if (self::$schemaReady !== null) {
            return self::$schemaReady;
        }

        try {
            return self::$schemaReady = Schema::hasTable('system_error_logs');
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

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function scopeUnresolved(Builder $query): Builder
    {
        return $query->where('is_resolved', false);
    }

    public function scopeServerErrors(Builder $query): Builder
    {
        return $query->where('status_code', '>=', 500);
    }

    public function shortClass(): string
    {
        return class_basename($this->exception_class);
    }

    public function shortFile(): string
    {
        if (! $this->file) {
            return '—';
        }

        return $this->line ? "{$this->file}:{$this->line}" : $this->file;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Schema;

class AdminAuditLog extends Model
{
    public const SEVERITY_INFO = 'info';
    public const SEVERITY_WARNING = 'warning';
    public const SEVERITY_DANGER = 'danger';

    public const CATEGORIES = [
        'users' => ['label' => 'Foydalanuvchilar & Rollar', 'icon' => 'mdi-account-cog-outline', 'color' => '#6366f1'],
        'donations' => ['label' => 'Donat & Cheklar', 'icon' => 'mdi-receipt', 'color' => '#eab308'],
        'exams' => ['label' => 'Imtihonlar & Natijalar', 'icon' => 'mdi-file-document-edit-outline', 'color' => '#3b82f6'],
        'courses' => ['label' => 'Kurslar & Arizalar', 'icon' => 'mdi-book-open-page-variant-outline', 'color' => '#f59e0b'],
        'content' => ['label' => 'Yangiliklar, Taqvim, Qo‘llanmalar', 'icon' => 'mdi-newspaper-variant-outline', 'color' => '#10b981'],
        'teachers' => ['label' => 'Ustozlar', 'icon' => 'mdi-school-outline', 'color' => '#06b6d4'],
        'moderation' => ['label' => 'Izohlar, Aloqa & AI Review', 'icon' => 'mdi-shield-check-outline', 'color' => '#8b5cf6'],
        'chat' => ['label' => 'Global Chat', 'icon' => 'mdi-forum-outline', 'color' => '#f43f5e'],
        'classes' => ['label' => 'Maktab Sinflari', 'icon' => 'mdi-google-classroom', 'color' => '#0ea5e9'],
        'telegram' => ['label' => 'Telegram Kanal', 'icon' => 'mdi-send-circle-outline', 'color' => '#0284c7'],
        'system' => ['label' => 'Tizim & Sozlamalar', 'icon' => 'mdi-cog-outline', 'color' => '#4f46e5'],
        'analytics' => ['label' => 'Analitika & Xatoliklar', 'icon' => 'mdi-chart-box-outline', 'color' => '#ef4444'],
    ];

    protected $fillable = [
        'actor_id',
        'actor_name',
        'actor_role',
        'category',
        'action',
        'severity',
        'summary',
        'target_type',
        'target_id',
        'target_label',
        'method',
        'url',
        'status_code',
        'details',
        'ip_address',
        'device_type',
        'user_agent',
    ];

    protected $casts = [
        'target_id' => 'integer',
        'status_code' => 'integer',
        'details' => 'array',
    ];

    private static ?bool $schemaReady = null;

    public static function schemaReady(): bool
    {
        if (self::$schemaReady !== null) {
            return self::$schemaReady;
        }

        try {
            return self::$schemaReady = Schema::hasTable('admin_audit_logs');
        } catch (\Throwable) {
            return false;
        }
    }

    public static function flushSchemaCache(): void
    {
        self::$schemaReady = null;
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_id');
    }

    public function categoryMeta(): array
    {
        return self::CATEGORIES[$this->category]
            ?? ['label' => ucfirst($this->category), 'icon' => 'mdi-clipboard-text-outline', 'color' => '#64748b'];
    }
}

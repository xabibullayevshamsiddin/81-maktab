<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DonationRequest extends Model
{
    public const PENDING = 'pending';
    public const APPROVED = 'approved';
    public const REJECTED = 'rejected';

    protected $guarded = ['id'];

    protected $hidden = ['receipt_content', 'receipt_hash', 'ai_result', 'verified_reference'];

    protected $casts = [
        'destination' => 'array',
        'receipt_content' => 'encrypted',
        'ai_result' => 'encrypted:array',
        'risk_reasons' => 'array',
        'verified_reference' => 'encrypted',
        'ai_consent' => 'boolean',
        'ai_consented_at' => 'datetime',
        'ai_started_at' => 'datetime',
        'ai_analyzed_at' => 'datetime',
        'reviewed_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class);
    }

    public function scopeSummary($query)
    {
        return $query->select([
            'id', 'user_id', 'rank', 'duration', 'duration_days', 'amount', 'status',
            'ai_status', 'risk_score', 'created_at', 'reviewed_at', 'reviewed_by',
        ]);
    }

    public static function referenceHash(?string $reference): ?string
    {
        $normalized = preg_replace('/[^\pL\pN]/u', '', mb_strtoupper(trim($reference ?? '')));

        return $normalized !== '' ? hash('sha256', $normalized) : null;
    }
}

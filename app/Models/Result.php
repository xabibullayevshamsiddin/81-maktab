<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Result extends Model
{
    /** Shu miqdorga yetsa qoidabuzarlik: avtomatik 0 ball, yiqildi. */
    public const RULE_VIOLATION_DISQUALIFY_THRESHOLD = 5;

    protected $fillable = [
        'exam_id',
        'user_id',
        'user_grade',
        'variant',
        'question_order_json',
        'option_order_json',
        'score',
        'points_earned',
        'points_max',
        'passed',
        'total_questions',
        'started_at',
        'expires_at',
        'submitted_at',
        'status',
        'rule_violation_count',
    ];

    protected $casts = [
        'question_order_json' => 'array',
        'option_order_json' => 'array',
        'variant' => 'integer',
        'started_at' => 'datetime',
        'expires_at' => 'datetime',
        'submitted_at' => 'datetime',
        'passed' => 'boolean',
    ];

    protected static function booted(): void
    {
        // Variant migratsiyasi ishlamagan serverda yangi ustunlarni yozmaymiz.
        static::saving(function (self $model): void {
            if (! Exam::variantSchemaReady()) {
                $model->offsetUnset('variant');
                $model->offsetUnset('option_order_json');
            }
        });
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class)->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(Answer::class);
    }
}


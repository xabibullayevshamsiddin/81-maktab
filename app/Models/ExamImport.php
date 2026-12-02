<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Fayldan import qilingan savollar qoralamasi.
 *
 * payload tuzilmasi:
 * {
 *   "title": string|null,
 *   "variants": [
 *     {"number": int|null, "questions": [
 *        {"key": string, "number": int|null, "type": "multiple_choice"|"text", "body": html,
 *         "options": [{"label": "A", "body": html, "is_correct": bool}],
 *         "correct_label": "A"|null, "correct_source": "key"|"marked"|"ai"|null,
 *         "suggested_label": "A"|null, "source_points": float|null, "level": string|null,
 *         "points": int, "model_answer": string|null, "duplicate_of": string|null, "warnings": [string]}
 *     ]}
 *   ]
 * }
 */
class ExamImport extends Model
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_SAVED = 'saved';

    protected $fillable = [
        'exam_id',
        'user_id',
        'source_name',
        'source_type',
        'source_size',
        'source_hash',
        'status',
        'parser',
        'payload',
        'warnings',
        'meta',
        'saved_at',
    ];

    protected $casts = [
        'payload' => 'array',
        'warnings' => 'array',
        'meta' => 'array',
        'saved_at' => 'datetime',
    ];

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function isDraft(): bool
    {
        return $this->status === self::STATUS_DRAFT;
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function variants(): array
    {
        return array_values((array) ($this->payload['variants'] ?? []));
    }

    public function questionCount(): int
    {
        return array_sum(array_map(
            static fn (array $variant): int => count((array) ($variant['questions'] ?? [])),
            $this->variants()
        ));
    }
}

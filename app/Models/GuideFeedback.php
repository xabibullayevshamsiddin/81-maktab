<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GuideFeedback extends Model
{
    protected $table = 'guide_feedback';

    protected $fillable = [
        'guide_id',
        'user_id',
        'voter_key',
        'helpful',
    ];

    protected $casts = [
        'helpful' => 'boolean',
    ];

    public function guide(): BelongsTo
    {
        return $this->belongsTo(Guide::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Bazada saqlanadigan media fayl (Vercel kabi read-only fayl tizimi uchun).
 */
class MediaFile extends Model
{
    protected $table = 'media_files';

    protected $fillable = [
        'path',
        'mime',
        'size',
        'data',
    ];
}

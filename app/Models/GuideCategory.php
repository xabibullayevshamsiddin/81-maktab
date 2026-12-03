<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GuideCategory extends Model
{
    protected $fillable = [
        'name',
        'name_en',
        'name_ru',
        'icon',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    public function guides(): HasMany
    {
        return $this->hasMany(Guide::class);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function localizedName(?string $locale = null): string
    {
        $locale = $locale ?: app()->getLocale();

        $value = match ($locale) {
            'en' => $this->name_en,
            'ru' => $this->name_ru,
            default => null,
        };

        return filled($value) ? (string) $value : (string) $this->name;
    }

    /** Font Awesome ikonka klassi (faqat xavfsiz belgilar). */
    public function iconClass(): string
    {
        $icon = trim((string) $this->icon);

        if ($icon === '' || ! preg_match('/^[a-z0-9 -]{3,60}$/', $icon)) {
            return 'fa-solid fa-circle-play';
        }

        return str_contains($icon, 'fa-') ? $icon : 'fa-solid fa-'.$icon;
    }
}

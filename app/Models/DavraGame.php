<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class DavraGame extends Model
{
    public const STATUS_APPROVED = 'approved';

    protected $table = 'davra_games';

    protected $fillable = [
        'davra_id',
        'slug',
        'title',
        'description',
        'template',
        'template_name',
        'category_slug',
        'category_name',
        'category_icon',
        'category_color',
        'cover_url',
        'embed_url',
        'site_url',
        'author_name',
        'item_count',
        'plays_count',
        'status',
        'published_at',
        'synced_at',
    ];

    protected $casts = [
        'davra_id' => 'integer',
        'item_count' => 'integer',
        'plays_count' => 'integer',
        'published_at' => 'datetime',
        'synced_at' => 'datetime',
    ];

    private static ?bool $schemaReady = null;

    public static function schemaReady(): bool
    {
        if (self::$schemaReady !== null) {
            return self::$schemaReady;
        }

        try {
            return self::$schemaReady = Schema::hasTable('davra_games');
        } catch (\Throwable) {
            return false;
        }
    }

    public static function flushSchemaCache(): void
    {
        self::$schemaReady = null;
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    /**
     * @return array<string, mixed>
     */
    public function toCatalogItem(): array
    {
        return [
            'id' => (int) $this->davra_id,
            'slug' => $this->slug,
            'title' => $this->title,
            'description' => $this->description,
            'template' => $this->template,
            'template_name' => $this->template_name ?: ucfirst($this->template),
            'category' => $this->category_slug ? [
                'slug' => $this->category_slug,
                'name' => $this->category_name ?: ucfirst($this->category_slug),
                'icon' => $this->category_icon,
                'color' => $this->category_color ?: 'blue',
            ] : null,
            'item_count' => (int) $this->item_count,
            'plays_count' => (int) $this->plays_count,
            'cover_url' => $this->cover_url,
            'embed_url' => $this->embed_url,
            'static_embed_url' => $this->embed_url,
            'site_url' => $this->site_url,
            'author' => $this->author_name ? ['name' => $this->author_name] : null,
            'status' => $this->status,
            'published_at' => $this->published_at?->toIso8601String(),
        ];
    }
}

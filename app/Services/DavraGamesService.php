<?php

namespace App\Services;

use App\Models\DavraGame;
use App\Models\User;
use App\Support\DavraGameVisuals;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DavraGamesService
{
    public const CACHE_VERSION_KEY = 'davra_games:cache_version';

    public function baseUrl(): string
    {
        return rtrim((string) config('davra_games.base_url', 'https://davrabooks.uz'), '/');
    }

    public function apiKey(): string
    {
        return trim((string) config('davra_games.api_key', ''));
    }

    public function clientId(): string
    {
        return trim((string) config('davra_games.client_id', ''));
    }

    public function webhookSecret(): string
    {
        return trim((string) config('davra_games.webhook_secret', ''));
    }

    public function isConfigured(): bool
    {
        return $this->apiKey() !== '' || $this->clientId() !== '';
    }

    public function hasApiKey(): bool
    {
        return $this->apiKey() !== '';
    }

    public function createGameUrl(?string $returnUrl = null, bool $ai = false): string
    {
        $query = array_filter([
            'client' => $this->clientId() ?: null,
            'return_url' => $returnUrl ?: route('games.index'),
            'ai' => $ai ? '1' : null,
        ]);

        return $this->baseUrl() . '/oyinlar/tashqi-yaratish' . ($query !== [] ? '?' . http_build_query($query) : '');
    }

    public function teamJoinUrl(?string $pin = null): string
    {
        $cleanPin = preg_replace('/\D+/', '', (string) $pin) ?? '';
        $url = $this->baseUrl() . '/oyinlar/jonli';

        return strlen($cleanPin) === 6 ? $url . '?pin=' . $cleanPin : $url;
    }

    public function teamHostUrl(string $slug): string
    {
        return $this->baseUrl() . '/oyinlar/' . rawurlencode($slug) . '#team-room';
    }

    public function teamGamesCount(): int
    {
        if (! DavraGame::schemaReady()) {
            return 0;
        }

        return (int) Cache::remember($this->cacheKey('team_count'), now()->addSeconds($this->cacheTtl()), function (): int {
            return DavraGame::approved()
                ->whereIn('template', DavraGameVisuals::TEAM_TEMPLATES)
                ->count();
        });
    }

    public function staticEmbedUrl(string $slug, string $lang = 'uz', ?string $theme = null, ?User $user = null): string
    {
        $params = array_filter([
            'client' => $this->clientId() ?: null,
            'lang' => $this->normalizeLang($lang),
            'theme' => in_array($theme, ['dark', 'light'], true) ? $theme : null,
            'player_ref' => $user ? $this->playerRef($user) : null,
            'player_name' => $user ? $this->playerName($user) : null,
        ]);

        return $this->baseUrl() . '/embed/oyinlar/' . rawurlencode($slug)
            . ($params !== [] ? '?' . http_build_query($params) : '');
    }

    public function staticCatalogEmbedUrl(string $lang = 'uz', ?string $category = null, ?string $theme = null): string
    {
        $params = array_filter([
            'client' => $this->clientId() ?: null,
            'lang' => $this->normalizeLang($lang),
            'category' => $category ?: null,
            'theme' => in_array($theme, ['dark', 'light'], true) ? $theme : null,
        ]);

        return $this->baseUrl() . '/embed/oyinlar'
            . ($params !== [] ? '?' . http_build_query($params) : '');
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function categories(string $lang = 'uz'): array
    {
        $lang = $this->normalizeLang($lang);
        $cacheKey = $this->cacheKey("categories:{$lang}");

        return Cache::remember($cacheKey, now()->addSeconds($this->cacheTtl() * 2), function () use ($lang): array {
            if ($this->hasApiKey()) {
                try {
                    $res = $this->http()->get($this->baseUrl() . '/api/v1/games/categories', ['lang' => $lang]);
                    if ($res->successful() && is_array($res->json('data'))) {
                        return array_values($res->json('data'));
                    }
                } catch (\Throwable $e) {
                    Log::warning('Davra Games categories fetch failed', ['error' => $e->getMessage()]);
                }
            }

            if (DavraGame::schemaReady()) {
                return DavraGame::approved()
                    ->whereNotNull('category_slug')
                    ->selectRaw('category_slug as slug, MAX(category_name) as name, MAX(category_icon) as icon, MAX(category_color) as color, COUNT(*) as games_count')
                    ->groupBy('category_slug')
                    ->orderByDesc('games_count')
                    ->get()
                    ->map(fn ($row) => [
                        'slug' => (string) $row->slug,
                        'name' => (string) ($row->name ?: ucfirst((string) $row->slug)),
                        'icon' => $row->icon,
                        'color' => $row->color ?: 'blue',
                        'games_count' => (int) $row->games_count,
                    ])
                    ->values()
                    ->all();
            }

            return [];
        });
    }

    /**
     * @param  array{q?: string, category?: string, sort?: string, page?: int, per_page?: int, team?: bool}  $filters
     * @return array{items: list<array<string, mixed>>, meta: array{current_page: int, per_page: int, total: int, last_page: int}, source: string, error: ?string}
     */
    public function listGames(array $filters = [], string $lang = 'uz'): array
    {
        $lang = $this->normalizeLang($lang);
        $q = trim((string) ($filters['q'] ?? ''));
        $category = trim((string) ($filters['category'] ?? ''));
        $teamOnly = ! empty($filters['team']);
        $sort = in_array($filters['sort'] ?? 'popular', ['popular', 'new'], true)
            ? (string) $filters['sort']
            : 'popular';
        $page = max(1, (int) ($filters['page'] ?? 1));
        $perPage = max(1, min(36, (int) ($filters['per_page'] ?? 12)));

        $cacheKey = $this->cacheKey('list:' . md5(json_encode([$lang, $q, $category, $teamOnly, $sort, $page, $perPage])));

        return Cache::remember($cacheKey, now()->addSeconds($this->cacheTtl()), function () use ($lang, $q, $category, $teamOnly, $sort, $page, $perPage): array {
            // Jamoaviy filtr tanlanganda sinxronlangan mahalliy jadvaldan aniq filtrlaymiz
            if ($teamOnly && DavraGame::schemaReady() && DavraGame::approved()->exists()) {
                return $this->queryLocalGames($q, $category, true, $sort, $page, $perPage);
            }

            if ($this->hasApiKey()) {
                $params = array_filter([
                    'lang' => $lang,
                    'q' => $q !== '' ? $q : null,
                    'category' => $category !== '' ? $category : null,
                    'sort' => $sort,
                    'page' => $page,
                    'per_page' => $teamOnly ? 36 : $perPage,
                ], fn ($v) => $v !== null);

                try {
                    $res = $this->http()->get($this->baseUrl() . '/api/v1/games', $params);
                    if ($res->successful() && is_array($res->json('data'))) {
                        $items = array_values($res->json('data'));
                        $meta = is_array($res->json('meta')) ? $res->json('meta') : [
                            'current_page' => $page,
                            'per_page' => $perPage,
                            'total' => count($items),
                            'last_page' => 1,
                        ];

                        // Mahalliy kesh-jadval tayyor bo'lsa, olingan o'yinlarni sokin saqlab boramiz
                        if (DavraGame::schemaReady() && $items !== []) {
                            foreach ($items as $item) {
                                $this->upsertFromPayload($item);
                            }
                        }

                        if ($teamOnly) {
                            $items = array_values(array_filter(
                                $items,
                                static fn (array $item): bool => DavraGameVisuals::supportsTeam($item['template'] ?? null)
                            ));

                            return [
                                'items' => array_slice($items, 0, $perPage),
                                'meta' => [
                                    'current_page' => 1,
                                    'per_page' => $perPage,
                                    'total' => count($items),
                                    'last_page' => 1,
                                ],
                                'source' => 'api',
                                'error' => null,
                            ];
                        }

                        return [
                            'items' => $items,
                            'meta' => [
                                'current_page' => (int) ($meta['current_page'] ?? $page),
                                'per_page' => (int) ($meta['per_page'] ?? $perPage),
                                'total' => (int) ($meta['total'] ?? count($items)),
                                'last_page' => max(1, (int) ($meta['last_page'] ?? 1)),
                            ],
                            'source' => 'api',
                            'error' => null,
                        ];
                    }
                } catch (\Throwable $e) {
                    Log::warning('Davra Games list fetch failed, trying local fallback', ['error' => $e->getMessage()]);
                }
            }

            // Lokal jadvaldan zaxira o'qish (webhook yoki sync orqali saqlangan o'yinlar)
            if (DavraGame::schemaReady()) {
                $localResult = $this->queryLocalGames($q, $category, $teamOnly, $sort, $page, $perPage);
                if ($localResult['meta']['total'] > 0 || ! $this->hasApiKey()) {
                    return $localResult;
                }
            }

            return [
                'items' => [],
                'meta' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => 0,
                    'last_page' => 1,
                ],
                'source' => 'unavailable',
                'error' => __('public.games.unavailable'),
            ];
        });
    }

    /**
     * @return array{items: list<array<string, mixed>>, meta: array{current_page: int, per_page: int, total: int, last_page: int}, source: string, error: ?string}
     */
    private function queryLocalGames(string $q, string $category, bool $teamOnly, string $sort, int $page, int $perPage): array
    {
        $query = DavraGame::approved()
            ->when($teamOnly, fn ($qb) => $qb->whereIn('template', DavraGameVisuals::TEAM_TEMPLATES))
            ->when($category !== '', fn ($qb) => $qb->where('category_slug', $category))
            ->when($q !== '', function ($qb) use ($q) {
                $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $q) . '%';
                $qb->where(function ($sub) use ($like) {
                    $sub->where('title', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('category_name', 'like', $like);
                });
            });

        if ($sort === 'new') {
            $query->orderByDesc('published_at')->orderByDesc('id');
        } else {
            $query->orderByDesc('plays_count')->orderByDesc('published_at');
        }

        $paginator = $query->paginate($perPage, ['*'], 'page', $page);

        return [
            'items' => collect($paginator->items())->map(fn (DavraGame $g) => $g->toCatalogItem())->values()->all(),
            'meta' => [
                'current_page' => $paginator->currentPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
                'last_page' => max(1, $paginator->lastPage()),
            ],
            'source' => 'local',
            'error' => null,
        ];
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getGame(string $slug, string $lang = 'uz'): ?array
    {
        $slug = trim($slug);
        if ($slug === '' || !preg_match('/^[a-z0-9-]+$/i', $slug)) {
            return null;
        }

        $lang = $this->normalizeLang($lang);
        $cacheKey = $this->cacheKey("game:{$lang}:{$slug}");

        return Cache::remember($cacheKey, now()->addSeconds($this->cacheTtl()), function () use ($slug, $lang): ?array {
            if ($this->hasApiKey()) {
                try {
                    $res = $this->http()->get($this->baseUrl() . '/api/v1/games/' . rawurlencode($slug), ['lang' => $lang]);
                    if ($res->successful() && is_array($res->json('data'))) {
                        $data = $res->json('data');
                        if (DavraGame::schemaReady()) {
                            $this->upsertFromPayload($data);
                        }

                        return $data;
                    }
                    if ($res->status() === 404) {
                        return null;
                    }
                } catch (\Throwable $e) {
                    Log::warning('Davra Games single game fetch failed', ['slug' => $slug, 'error' => $e->getMessage()]);
                }
            }

            if (DavraGame::schemaReady()) {
                $local = DavraGame::approved()->where('slug', $slug)->first();

                return $local?->toCatalogItem();
            }

            return null;
        });
    }

    /**
     * Imzolangan embed URL olish (login qilgan foydalanuvchi nomi bilan), aks holda statik client URLga tushish.
     */
    public function resolveEmbedUrl(string $slug, ?User $user = null, string $lang = 'uz', ?string $theme = null, ?string $mode = null): string
    {
        $lang = $this->normalizeLang($lang);

        if ($this->hasApiKey()) {
            try {
                $payload = array_filter([
                    'mode' => $mode ?: null,
                    'lang' => $lang,
                    'theme' => in_array($theme, ['dark', 'light'], true) ? $theme : null,
                    'player_ref' => $user ? $this->playerRef($user) : null,
                    'player_name' => $user ? $this->playerName($user) : null,
                    'ttl_minutes' => 180,
                ], fn ($v) => $v !== null);

                $res = $this->http()->post($this->baseUrl() . '/api/v1/games/' . rawurlencode($slug) . '/embed', $payload);
                if ($res->successful() && is_string($res->json('embed_url')) && $res->json('embed_url') !== '') {
                    return (string) $res->json('embed_url');
                }
            } catch (\Throwable $e) {
                Log::warning('Davra Games signed embed failed, falling back to static client embed', [
                    'slug' => $slug,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $this->staticEmbedUrl($slug, $lang, $theme, $user);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function upsertFromPayload(array $data): ?DavraGame
    {
        if (!DavraGame::schemaReady()) {
            return null;
        }

        $davraId = (int) ($data['davra_id'] ?? $data['id'] ?? 0);
        $slug = trim((string) ($data['slug'] ?? ''));
        $title = trim((string) ($data['title'] ?? ''));

        if ($davraId <= 0 || $slug === '' || $title === '') {
            return null;
        }

        $category = is_array($data['category'] ?? null) ? $data['category'] : [];
        $author = is_array($data['author'] ?? null) ? $data['author'] : [];
        $publishedAt = null;
        if (!empty($data['published_at'])) {
            try {
                $publishedAt = Carbon::parse((string) $data['published_at']);
            } catch (\Throwable) {
                $publishedAt = null;
            }
        }

        $embedUrl = (string) ($data['static_embed_url'] ?? $data['embed_url'] ?? '');
        if ($embedUrl === '') {
            $embedUrl = $this->staticEmbedUrl($slug);
        }

        return DavraGame::updateOrCreate(
            ['davra_id' => $davraId],
            [
                'slug' => mb_substr($slug, 0, 190),
                'title' => mb_substr($title, 0, 255),
                'description' => isset($data['description']) ? (string) $data['description'] : null,
                'template' => mb_substr((string) ($data['template'] ?? 'quiz'), 0, 64),
                'template_name' => isset($data['template_name']) ? mb_substr((string) $data['template_name'], 0, 120) : null,
                'category_slug' => isset($category['slug']) ? mb_substr((string) $category['slug'], 0, 80) : null,
                'category_name' => isset($category['name']) ? mb_substr((string) $category['name'], 0, 120) : null,
                'category_icon' => isset($category['icon']) ? mb_substr((string) $category['icon'], 0, 32) : null,
                'category_color' => isset($category['color']) ? mb_substr((string) $category['color'], 0, 32) : null,
                'cover_url' => isset($data['cover_url']) ? mb_substr((string) $data['cover_url'], 0, 500) : null,
                'embed_url' => mb_substr($embedUrl, 0, 500),
                'site_url' => isset($data['site_url']) ? mb_substr((string) $data['site_url'], 0, 500) : null,
                'author_name' => isset($author['name']) ? mb_substr((string) $author['name'], 0, 120) : null,
                'item_count' => max(0, (int) ($data['item_count'] ?? 0)),
                'plays_count' => max(0, (int) ($data['plays_count'] ?? 0)),
                'status' => mb_substr((string) ($data['status'] ?? DavraGame::STATUS_APPROVED), 0, 32),
                'published_at' => $publishedAt,
                'synced_at' => now(),
            ]
        );
    }

    /**
     * Barcha ochiq o'yinlarni Davra Books API dan mahalliy davra_games jadvaliga sinxronlash.
     *
     * @return array{ok: bool, synced: int, deleted: int, pages: int, error: ?string}
     */
    public function syncAll(int $maxPages = 20): array
    {
        if (!$this->hasApiKey()) {
            return ['ok' => false, 'synced' => 0, 'deleted' => 0, 'pages' => 0, 'error' => 'DAVRA_GAMES_API_KEY sozlanmagan.'];
        }

        if (!DavraGame::schemaReady()) {
            return ['ok' => false, 'synced' => 0, 'deleted' => 0, 'pages' => 0, 'error' => 'davra_games jadvali hali yaratilmagan (php artisan migrate).'];
        }

        $seenIds = [];
        $synced = 0;
        $page = 1;
        $lastPage = 1;

        try {
            do {
                $res = $this->http()->get($this->baseUrl() . '/api/v1/games', [
                    'lang' => 'uz',
                    'per_page' => 50,
                    'page' => $page,
                ]);

                if (!$res->successful() || !is_array($res->json('data'))) {
                    return [
                        'ok' => false,
                        'synced' => $synced,
                        'deleted' => 0,
                        'pages' => $page - 1,
                        'error' => 'API javobi muvaffaqiyatsiz: HTTP ' . $res->status(),
                    ];
                }

                $items = $res->json('data');
                foreach ($items as $item) {
                    $saved = $this->upsertFromPayload($item);
                    if ($saved) {
                        $seenIds[] = $saved->davra_id;
                        $synced++;
                    }
                }

                $lastPage = max(1, (int) ($res->json('meta.last_page') ?? 1));
                $page++;
            } while ($page <= $lastPage && $page <= $maxPages);

            $deleted = 0;
            if ($page > $lastPage) {
                $deleted = $seenIds !== []
                    ? DavraGame::whereNotIn('davra_id', $seenIds)->delete()
                    : DavraGame::query()->delete();
            }

            $this->bumpCacheVersion();

            return [
                'ok' => true,
                'synced' => $synced,
                'deleted' => $deleted,
                'pages' => min($lastPage, $maxPages),
                'error' => null,
            ];
        } catch (\Throwable $e) {
            return [
                'ok' => false,
                'synced' => $synced,
                'deleted' => 0,
                'pages' => max(0, $page - 1),
                'error' => $e->getMessage(),
            ];
        }
    }

    public function verifyWebhookSignature(string $timestamp, string $signature, string $rawBody): bool
    {
        $secret = $this->webhookSecret();
        if ($secret === '' || $timestamp === '' || $signature === '') {
            return false;
        }

        if (!ctype_digit($timestamp)) {
            return false;
        }

        $tolerance = max(60, (int) config('davra_games.webhook_tolerance_seconds', 300));
        if (abs(time() - (int) $timestamp) > $tolerance) {
            return false;
        }

        $expected = 'sha256=' . hash_hmac('sha256', $timestamp . '.' . $rawBody, $secret);

        return hash_equals($expected, $signature);
    }

    public function bumpCacheVersion(): void
    {
        $next = (int) Cache::get(self::CACHE_VERSION_KEY, 1) + 1;
        Cache::forever(self::CACHE_VERSION_KEY, $next);
    }

    private function cacheKey(string $suffix): string
    {
        $ver = (int) Cache::get(self::CACHE_VERSION_KEY, 1);

        return "davra_games:v{$ver}:{$suffix}";
    }

    private function cacheTtl(): int
    {
        return max(30, (int) config('davra_games.cache_ttl', 300));
    }

    private function normalizeLang(string $lang): string
    {
        return in_array($lang, ['uz', 'ru', 'en'], true) ? $lang : 'uz';
    }

    private function playerRef(User $user): string
    {
        return 'school81_' . $user->id;
    }

    private function playerName(User $user): string
    {
        $name = trim((string) ($user->first_name ?: $user->name));

        return mb_substr($name !== '' ? $name : ('User #' . $user->id), 0, 80);
    }

    private function http(): PendingRequest
    {
        $timeout = max(3, min(30, (int) config('davra_games.timeout', 12)));

        return Http::timeout($timeout)
            ->connectTimeout(min(5, $timeout))
            ->acceptJson()
            ->withHeaders([
                'X-API-Key' => $this->apiKey(),
                'User-Agent' => '81-School-GamesClient/1.0',
            ]);
    }
}

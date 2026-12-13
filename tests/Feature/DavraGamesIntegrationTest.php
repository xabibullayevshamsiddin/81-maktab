<?php

namespace Tests\Feature;

use App\Models\DavraGame;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class DavraGamesIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::flush();
        DavraGame::flushSchemaCache();

        config([
            'davra_games.base_url' => 'https://davrabooks.uz',
            'davra_games.api_key' => 'dbk_live_test_secret_key_1234567890',
            'davra_games.client_id' => 'dbp_testclient123',
            'davra_games.webhook_secret' => 'whsec_test_webhook_secret_123456',
            'davra_games.cache_ttl' => 300,
        ]);
    }

    public function test_games_catalog_page_renders_from_davra_api_and_persists_locally(): void
    {
        Http::fake([
            'https://davrabooks.uz/api/v1/games/categories*' => Http::response([
                'data' => [
                    ['id' => 1, 'slug' => 'matematika', 'name' => 'Matematika', 'icon' => 'calculator', 'color' => 'blue', 'games_count' => 4],
                    ['id' => 2, 'slug' => 'biologiya', 'name' => 'Biologiya', 'icon' => 'leaf', 'color' => 'emerald', 'games_count' => 2],
                ],
            ]),
            'https://davrabooks.uz/api/v1/games*' => Http::response([
                'data' => [
                    [
                        'id' => 101,
                        'slug' => 'algebra-viktorina',
                        'title' => 'Algebra tezkor viktorina',
                        'description' => '8-sinf tenglamalar bo‘yicha mashq',
                        'template' => 'quiz',
                        'template_name' => 'Viktorina',
                        'category' => ['id' => 1, 'slug' => 'matematika', 'name' => 'Matematika', 'icon' => 'calculator', 'color' => 'blue'],
                        'item_count' => 12,
                        'plays_count' => 54,
                        'cover_url' => null,
                        'static_embed_url' => 'https://davrabooks.uz/embed/oyinlar/algebra-viktorina?client=dbp_testclient123',
                        'site_url' => 'https://davrabooks.uz/oyinlar/algebra-viktorina',
                        'author' => ['name' => 'Ustoz Ali'],
                    ],
                ],
                'meta' => [
                    'current_page' => 1,
                    'per_page' => 12,
                    'total' => 1,
                    'last_page' => 1,
                ],
            ]),
        ]);

        $response = $this->get('/oyinlar?category=matematika');

        $response->assertOk();
        $response->assertSee('Algebra tezkor viktorina');
        $response->assertSee('Matematika');
        $response->assertSee('Biologiya');
        $response->assertSee('https://davrabooks.uz/oyinlar/tashqi-yaratish');
        $response->assertSee('id="games-subjects-bar"', false);
        $response->assertSee('id="games-subjects-all"', false);
        $response->assertSee('id="games-subjects-panel"', false);
        $response->assertSee('Hammasini ko‘rish (2)', false);

        $this->assertDatabaseHas('davra_games', [
            'davra_id' => 101,
            'slug' => 'algebra-viktorina',
            'category_slug' => 'matematika',
            'item_count' => 12,
        ]);

        $this->get('/games')->assertRedirect('/oyinlar');
    }

    public function test_game_show_page_uses_signed_embed_url_with_authenticated_player(): void
    {
        $user = User::factory()->create([
            'name' => 'Dilshod Karimov',
        ]);

        Http::fake([
            'https://davrabooks.uz/api/v1/games/biologiya-hujayra/embed' => Http::response([
                'embed_url' => 'https://davrabooks.uz/embed/oyinlar/biologiya-hujayra?embed_token=signed_tok_999',
            ]),
            'https://davrabooks.uz/api/v1/games/biologiya-hujayra*' => Http::response([
                'data' => [
                    'id' => 202,
                    'slug' => 'biologiya-hujayra',
                    'title' => 'Hujayra tuzilishi',
                    'description' => 'Biologiya fanidan interaktiv test',
                    'template' => 'quiz',
                    'template_name' => 'Viktorina',
                    'modes' => [
                        ['key' => 'quiz', 'name' => 'Viktorina'],
                        ['key' => 'flashcards', 'name' => 'Kartochkalar'],
                    ],
                    'category' => ['id' => 2, 'slug' => 'biologiya', 'name' => 'Biologiya'],
                    'item_count' => 10,
                    'plays_count' => 21,
                    'site_url' => 'https://davrabooks.uz/oyinlar/biologiya-hujayra',
                    'author' => ['name' => 'Nilufar'],
                ],
            ]),
            'https://davrabooks.uz/api/v1/games?*' => Http::response([
                'data' => [],
                'meta' => ['current_page' => 1, 'per_page' => 5, 'total' => 0, 'last_page' => 1],
            ]),
        ]);

        $response = $this->actingAs($user)->get('/oyinlar/biologiya-hujayra');

        $response->assertOk();
        $response->assertSee('Hujayra tuzilishi');
        $response->assertSee('https://davrabooks.uz/embed/oyinlar/biologiya-hujayra?embed_token=signed_tok_999', false);

        Http::assertSent(function ($request) use ($user) {
            return str_contains($request->url(), '/api/v1/games/biologiya-hujayra/embed')
                && $request->hasHeader('X-API-Key', 'dbk_live_test_secret_key_1234567890')
                && $request['player_ref'] === 'school81_' . $user->id;
        });
    }

    public function test_catalog_falls_back_to_local_db_when_remote_api_fails(): void
    {
        DavraGame::create([
            'davra_id' => 303,
            'slug' => 'fizika-qonunlari',
            'title' => 'Nyuton qonunlari',
            'description' => 'Fizika 9-sinf',
            'template' => 'quiz',
            'template_name' => 'Viktorina',
            'category_slug' => 'fizika',
            'category_name' => 'Fizika',
            'item_count' => 15,
            'plays_count' => 40,
            'status' => DavraGame::STATUS_APPROVED,
        ]);

        Http::fake([
            'https://davrabooks.uz/*' => Http::response(['message' => 'Server error'], 500),
        ]);

        $response = $this->get('/oyinlar?category=fizika');

        $response->assertOk();
        $response->assertSee('Nyuton qonunlari');
        $response->assertSee('Fizika');
    }

    public function test_signed_webhook_verifies_hmac_and_syncs_published_updated_and_deleted_games(): void
    {
        $secret = 'whsec_test_webhook_secret_123456';

        // 1. Noto'g'ri imzo -> 401
        $badBody = json_encode(['event' => 'game.test']);
        $this->call('POST', '/api/davrabooks/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_DAVRA_EVENT' => 'game.test',
            'HTTP_X_DAVRA_TIMESTAMP' => (string) time(),
            'HTTP_X_DAVRA_SIGNATURE' => 'sha256=invalid',
        ], $badBody)->assertStatus(401);

        // 2. Test ping -> 200
        $ts = (string) time();
        $testBody = json_encode(['event' => 'game.test', 'game' => null]);
        $testSig = 'sha256=' . hash_hmac('sha256', $ts . '.' . $testBody, $secret);
        $this->call('POST', '/api/davrabooks/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_DAVRA_EVENT' => 'game.test',
            'HTTP_X_DAVRA_TIMESTAMP' => $ts,
            'HTTP_X_DAVRA_SIGNATURE' => $testSig,
        ], $testBody)->assertOk()->assertJson(['ok' => true, 'event' => 'game.test']);

        // 3. game.published -> insert
        $publishBody = json_encode([
            'event' => 'game.published',
            'game' => [
                'davra_id' => 505,
                'slug' => 'tarix-temuriylar',
                'title' => 'Temuriylar davri',
                'description' => 'Tarix o‘yini',
                'template' => 'quiz',
                'template_name' => 'Viktorina',
                'status' => 'approved',
                'category' => ['slug' => 'tarix', 'name' => 'Tarix'],
                'item_count' => 14,
                'plays_count' => 3,
                'embed_url' => 'https://davrabooks.uz/embed/oyinlar/tarix-temuriylar?client=dbp_testclient123',
            ],
        ]);
        $publishSig = 'sha256=' . hash_hmac('sha256', $ts . '.' . $publishBody, $secret);

        $this->call('POST', '/api/davrabooks/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_DAVRA_EVENT' => 'game.published',
            'HTTP_X_DAVRA_TIMESTAMP' => $ts,
            'HTTP_X_DAVRA_SIGNATURE' => $publishSig,
        ], $publishBody)->assertOk()->assertJson(['ok' => true, 'action' => 'upserted']);

        $this->assertDatabaseHas('davra_games', [
            'davra_id' => 505,
            'slug' => 'tarix-temuriylar',
            'title' => 'Temuriylar davri',
            'category_slug' => 'tarix',
        ]);

        // 4. game.deleted -> delete
        $deleteBody = json_encode([
            'event' => 'game.deleted',
            'game' => ['davra_id' => 505, 'slug' => 'tarix-temuriylar'],
        ]);
        $deleteSig = 'sha256=' . hash_hmac('sha256', $ts . '.' . $deleteBody, $secret);

        $this->call('POST', '/api/davrabooks/webhook', [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_DAVRA_EVENT' => 'game.deleted',
            'HTTP_X_DAVRA_TIMESTAMP' => $ts,
            'HTTP_X_DAVRA_SIGNATURE' => $deleteSig,
        ], $deleteBody)->assertOk()->assertJson(['ok' => true, 'action' => 'deleted']);

        $this->assertDatabaseMissing('davra_games', ['davra_id' => 505]);
    }

    public function test_sync_artisan_command_populates_and_prunes_local_games(): void
    {
        DavraGame::create([
            'davra_id' => 999,
            'slug' => 'eski-oyin',
            'title' => 'Eski o‘yin',
            'template' => 'quiz',
            'status' => 'approved',
        ]);

        Http::fake([
            'https://davrabooks.uz/api/v1/games*' => Http::response([
                'data' => [
                    [
                        'id' => 701,
                        'slug' => 'kimyo-jadval',
                        'title' => 'Mendeleyev jadvali',
                        'template' => 'match',
                        'template_name' => 'Juftlashtirish',
                        'category' => ['slug' => 'kimyo', 'name' => 'Kimyo'],
                        'item_count' => 18,
                        'plays_count' => 99,
                    ],
                ],
                'meta' => ['current_page' => 1, 'per_page' => 50, 'total' => 1, 'last_page' => 1],
            ]),
        ]);

        $this->artisan('davra:sync-games')->assertExitCode(0);

        $this->assertDatabaseHas('davra_games', ['davra_id' => 701, 'slug' => 'kimyo-jadval']);
        $this->assertDatabaseMissing('davra_games', ['davra_id' => 999]);
    }

    public function test_team_filter_and_team_room_controls_render_cleanly(): void
    {
        DavraGame::create([
            'davra_id' => 801,
            'slug' => 'bilim-jangi-team',
            'title' => 'Geografiya Jamoaviy Jang',
            'template' => 'boss_battle',
            'template_name' => 'Bilim jangi',
            'category_slug' => 'geografiya',
            'category_name' => 'Geografiya',
            'status' => DavraGame::STATUS_APPROVED,
        ]);

        DavraGame::create([
            'davra_id' => 802,
            'slug' => 'soz-qidiruv-solo',
            'title' => 'Faqat Yakka Soz Qidiruv',
            'template' => 'word_search',
            'template_name' => 'So‘z qidiruv',
            'category_slug' => 'geografiya',
            'category_name' => 'Geografiya',
            'status' => DavraGame::STATUS_APPROVED,
        ]);

        Http::fake([
            'https://davrabooks.uz/api/v1/games/categories*' => Http::response(['data' => []]),
            'https://davrabooks.uz/api/v1/games/bilim-jangi-team/embed' => Http::response([
                'embed_url' => 'https://davrabooks.uz/embed/oyinlar/bilim-jangi-team?embed_token=tok1',
            ]),
            'https://davrabooks.uz/api/v1/games/bilim-jangi-team*' => Http::response([
                'data' => [
                    'id' => 801,
                    'slug' => 'bilim-jangi-team',
                    'title' => 'Geografiya Jamoaviy Jang',
                    'template' => 'boss_battle',
                    'template_name' => 'Bilim jangi',
                    'category' => ['slug' => 'geografiya', 'name' => 'Geografiya'],
                ],
            ]),
            'https://davrabooks.uz/api/v1/games?*' => Http::response(['data' => [], 'meta' => ['total' => 0]]),
        ]);

        // ?team=1 must return ONLY team-compatible games and show the live PIN entry form
        $index = $this->get('/oyinlar?team=1');
        $index->assertOk();
        $index->assertSee('Geografiya Jamoaviy Jang');
        $index->assertDontSee('Faqat Yakka Soz Qidiruv');
        $index->assertSee('https://davrabooks.uz/oyinlar/jonli', false);
        $index->assertSee('id="games-subjects-bar"', false);
        $index->assertSee('Jamoaviy o‘yinlar', false);

        // /oyinlar/{slug} must render the #team-room host & PIN join section
        $show = $this->get('/oyinlar/bilim-jangi-team');
        $show->assertOk();
        $show->assertSee('id="team-room"', false);
        $show->assertSee('https://davrabooks.uz/oyinlar/bilim-jangi-team#team-room', false);
        $show->assertSee('https://davrabooks.uz/oyinlar/jonli', false);
    }
}

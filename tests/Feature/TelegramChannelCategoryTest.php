<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Services\TelegramChannel\ChannelCategoryResolver;
use App\Services\TelegramChannel\ChannelSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class TelegramChannelCategoryTest extends TestCase
{
    use RefreshDatabase;

    private const CHANNEL = -1001234567890;
    private int $nextUpdate = 1;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::clearRuntimeCache();
        Storage::fake('public');
        config(['telegram.bot_token' => 'test-bot-token', 'telegram.webhook_secret' => 'test-secret', 'telegram.admin_chat_id' => '']);
        Http::fake(['*' => Http::response(['ok' => true, 'result' => ['message_id' => 1]])]);
        app(ChannelSettings::class)->link(self::CHANNEL, 'Maktab kanali', 'maktab81kanal');
        SiteSetting::clearRuntimeCache();
    }

    private function channelPost(int $messageId, string $text): Post
    {
        $this->postJson('/telegram/webhook/test-secret', [
            'update_id' => $this->nextUpdate++,
            'channel_post' => [
                'message_id' => $messageId,
                'date' => now()->timestamp,
                'chat' => ['id' => self::CHANNEL, 'type' => 'channel', 'title' => 'Maktab kanali', 'username' => 'maktab81kanal'],
                'text' => $text,
            ],
        ])->assertOk();

        return Post::query()->latest('id')->firstOrFail();
    }

    /** @return array<string, array{0: string, 1: ?string}> */
    public static function topics(): array
    {
        return [
            'sport' => ["Futbol musobaqasida g'alaba\nJamoamiz turnirda chempion bo'ldi", 'sport'],
            'olimpiada' => ["Viloyat olimpiadasi natijalari\nO'quvchimiz 1-o'rinni egalladi, diplom bilan taqdirlandi", 'achievements'],
            'tadbir' => ["Navro'z bayrami\nMaktabda bayram konserti tashkil etildi", 'events'],
            'e\'lon' => ["Diqqat, hurmatli ota-onalar!\nQishki ta'til jadvali e'lon qilindi", 'announcements'],
            'rus' => ["Победители олимпиады\nНаши ученики стали призёрами", 'achievements'],
            'mavzusiz' => ["Bugun ob-havo yaxshi\nHammaga xayrli kun", null],
        ];
    }

    #[DataProvider('topics')]
    public function test_detects_topic_from_keywords(string $text, ?string $expected): void
    {
        $this->assertSame($expected, app(ChannelCategoryResolver::class)->detectTopic($text));
    }

    public function test_missing_topic_category_is_created_once_and_reused(): void
    {
        $this->assertSame(0, Category::query()->where('name', 'Sport')->count());

        $first = $this->channelPost(1, "Futbol musobaqasi\nJamoamiz g'alaba qozondi");
        $second = $this->channelPost(2, "Basketbol turniri\nYana bir sport yangiligi");

        $sport = Category::query()->where('name', 'Sport')->sole();
        $this->assertSame('Sports', $sport->name_en);
        $this->assertSame($sport->id, $first->category_id);
        $this->assertSame($sport->id, $second->category_id);
    }

    public function test_existing_similar_category_is_used_instead_of_creating_a_new_one(): void
    {
        $existing = Category::query()->create(['name' => 'Sport yangiliklari']);

        $post = $this->channelPost(3, "Shaxmat turniri\nO'quvchilarimiz musobaqada qatnashdi");

        $this->assertSame($existing->id, $post->category_id);
        $this->assertSame(0, Category::query()->where('name', 'Sport')->count());
    }

    public function test_hashtag_becomes_category_when_no_topic_matches(): void
    {
        $post = $this->channelPost(4, "Yangi laboratoriya ochildi\nZamonaviy uskunalar bilan #robototexnika #maktab81");

        $this->assertSame('Robototexnika', $post->category->name);
    }

    public function test_brand_and_control_hashtags_are_not_used_as_categories(): void
    {
        $post = $this->channelPost(5, "Xayrli tong\nHammaga omad #81maktab #maktab81 #yangilik");

        $this->assertSame(ChannelCategoryResolver::DEFAULT_NAME, $post->category->name);
        $this->assertSame(0, Category::query()->whereIn('name', ['81maktab', 'Maktab81', 'Yangilik'])->count());
    }

    public function test_general_post_uses_existing_general_category(): void
    {
        $general = Category::query()->create(['name' => 'Umumiy']);

        $post = $this->channelPost(6, "Xayrli kun\nHammaga yaxshi kayfiyat tilaymiz");

        $this->assertSame($general->id, $post->category_id);
    }

    public function test_admin_selected_category_overrides_automatic_choice(): void
    {
        $fixed = Category::query()->create(['name' => 'Kanal yangiliklari']);
        SiteSetting::set(ChannelSettings::CATEGORY_ID, (string) $fixed->id);

        $post = $this->channelPost(7, "Futbol musobaqasi\nChempionlik kubogi");

        $this->assertSame($fixed->id, $post->category_id);
        $this->assertSame(0, Category::query()->where('name', 'Sport')->count());
    }
}

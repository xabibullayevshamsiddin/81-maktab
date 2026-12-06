<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Post;
use App\Models\Role;
use App\Models\SiteSetting;
use App\Models\TelegramChannelPost;
use App\Models\User;
use App\Services\TelegramChannel\ChannelSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request as HttpRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TelegramChannelImportTest extends TestCase
{
    use RefreshDatabase;

    private const CHANNEL = -1001234567890;
    private const ADMIN_CHAT = 900;
    private int $nextUpdate = 1;
    private int $postedAt;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::clearRuntimeCache();
        Storage::fake('public');
        $this->postedAt = now()->timestamp;

        config([
            'telegram.bot_token' => 'test-bot-token',
            'telegram.webhook_secret' => 'test-secret',
            'telegram.admin_chat_id' => (string) self::ADMIN_CHAT,
        ]);

        $jpeg = $this->jpegBytes();
        Http::fake(function (HttpRequest $request) use ($jpeg) {
            $url = $request->url();

            if (str_contains($url, '/file/bot')) {
                return Http::response($jpeg, 200, ['Content-Type' => 'image/jpeg']);
            }
            if (str_ends_with($url, '/getFile')) {
                $id = (string) $request['file_id'];
                $size = str_starts_with($id, 'big') ? 50 * 1024 * 1024 : 2048;

                return Http::response(['ok' => true, 'result' => ['file_id' => $id, 'file_path' => 'photos/'.$id.'.jpg', 'file_size' => $size]]);
            }
            if (str_ends_with($url, '/getChat')) {
                return Http::response(['ok' => true, 'result' => ['id' => self::CHANNEL, 'type' => 'channel', 'title' => 'Maktab kanali', 'username' => 'maktab81kanal']]);
            }
            if (str_ends_with($url, '/getMe')) {
                return Http::response(['ok' => true, 'result' => ['id' => 777, 'is_bot' => true]]);
            }
            if (str_ends_with($url, '/getChatMember')) {
                return Http::response(['ok' => true, 'result' => ['status' => 'administrator']]);
            }

            return Http::response(['ok' => true, 'result' => ['message_id' => 1]]);
        });
    }

    private function jpegBytes(): string
    {
        $image = imagecreatetruecolor(40, 30);
        imagefill($image, 0, 0, imagecolorallocate($image, 30, 120, 200));
        ob_start();
        imagejpeg($image);
        imagedestroy($image);

        return (string) ob_get_clean();
    }

    private function link(?string $username = 'maktab81kanal'): void
    {
        app(ChannelSettings::class)->link(self::CHANNEL, 'Maktab kanali', $username);
        SiteSetting::clearRuntimeCache();
    }

    private function channelPost(int $messageId, array $fields, bool $edited = false, int $chatId = self::CHANNEL): void
    {
        $message = array_merge([
            'message_id' => $messageId,
            'date' => $this->postedAt,
            'chat' => ['id' => $chatId, 'type' => 'channel', 'title' => 'Maktab kanali', 'username' => 'maktab81kanal'],
        ], $fields);

        $this->postJson('/telegram/webhook/test-secret', [
            'update_id' => $this->nextUpdate++,
            $edited ? 'edited_channel_post' : 'channel_post' => $message,
        ])->assertOk();

        SiteSetting::clearRuntimeCache();

        if ($this->autoApprove) { // eski testlar: super admin har bir postni darhol tasdiqlaydi
            foreach (TelegramChannelPost::query()->where('status', TelegramChannelPost::STATUS_AWAITING_APPROVAL)->pluck('id') as $id) {
                $this->approvalClick('tgch_ok:'.$id);
            }
        }
    }

    private bool $autoApprove = true;

    private function approvalClick(string $data, int $fromChat = self::ADMIN_CHAT): void
    {
        $this->postJson('/telegram/webhook/test-secret', [
            'update_id' => $this->nextUpdate++,
            'callback_query' => ['id' => 'cb'.$this->nextUpdate, 'data' => $data, 'message' => ['message_id' => 70, 'chat' => ['id' => $fromChat]]],
        ])->assertOk();
        SiteSetting::clearRuntimeCache();
    }

    public function test_new_post_waits_for_super_admin_approval(): void
    {
        $this->autoApprove = false;
        $this->link();
        $this->channelPost(30, ['text' => "Sport musobaqasi\nO'quvchilarimiz g'olib bo'lishdi"]);

        $record = TelegramChannelPost::query()->sole();
        $this->assertSame(TelegramChannelPost::STATUS_AWAITING_APPROVAL, $record->status);
        $this->assertSame(0, Post::query()->count());
        $ask = collect($this->sentMessages())->firstWhere('chat_id', self::ADMIN_CHAT);
        $this->assertStringContainsString('Sport musobaqasi', $ask['text']);
        $this->assertStringContainsString('tgch_ok:'.$record->id, json_encode($ask['reply_markup']));

        $this->approvalClick('tgch_ok:'.$record->id, 12345); // begona odam
        $this->assertSame(0, Post::query()->count());

        $this->approvalClick('tgch_ok:'.$record->id);
        $this->assertSame('Sport musobaqasi', Post::query()->sole()->title);
        $this->assertSame(TelegramChannelPost::STATUS_IMPORTED, $record->fresh()->status);

        $this->approvalClick('tgch_ok:'.$record->id); // qayta bosish — ikkinchi post yaratilmaydi
        $this->assertSame(1, Post::query()->count());
    }

    public function test_rejected_post_stays_off_the_site(): void
    {
        $this->autoApprove = false;
        $this->link();
        $this->channelPost(31, ['text' => "Keraksiz post\nMatn"]);
        $record = TelegramChannelPost::query()->sole();

        $this->approvalClick('tgch_no:'.$record->id);

        $this->assertSame(0, Post::query()->count());
        $this->assertSame(TelegramChannelPost::STATUS_SKIPPED, $record->fresh()->status);
    }

    public function test_album_asks_approval_once_and_imports_all_photos(): void
    {
        $this->autoApprove = false;
        $this->link();
        $this->channelPost(40, ['media_group_id' => 'grp9', 'photo' => $this->photo('b1'), 'caption' => "Bayram\nLavhalar"]);
        $this->channelPost(41, ['media_group_id' => 'grp9', 'photo' => $this->photo('b2')]);

        $asks = collect($this->sentMessages())->filter(fn ($m) => str_contains(json_encode($m['reply_markup']), 'tgch_ok:'));
        $this->assertCount(1, $asks);

        $this->approvalClick('tgch_ok:'.TelegramChannelPost::query()->where('message_id', 40)->value('id'));
        $this->channelPost(42, ['media_group_id' => 'grp9', 'photo' => $this->photo('b3')]); // tasdiqdan keyin kelgan rasm

        $post = Post::query()->sole();
        $this->assertSame('Bayram', $post->title);
        $this->assertCount(2, $post->gallery);
    }

    private function photo(string $id): array
    {
        return [
            ['file_id' => $id.'-small', 'width' => 90, 'height' => 60, 'file_size' => 900],
            ['file_id' => $id, 'width' => 1280, 'height' => 853, 'file_size' => 2048],
        ];
    }

    /** @return list<array{chat_id: int, text: string, reply_markup: mixed}> */
    private function sentMessages(): array
    {
        return Http::recorded()
            ->filter(fn ($pair) => str_ends_with($pair[0]->url(), '/sendMessage'))
            ->map(fn ($pair) => ['chat_id' => (int) $pair[0]['chat_id'], 'text' => (string) $pair[0]['text'], 'reply_markup' => $pair[0]['reply_markup'] ?? null])
            ->values()
            ->all();
    }

    public function test_unlinked_channel_asks_super_admin_and_imports_waiting_posts_after_link(): void
    {
        $this->channelPost(10, ['text' => "Birinchi yangilik\nMatn"]);

        $this->assertSame(0, Post::query()->count());
        $this->assertSame(TelegramChannelPost::STATUS_AWAITING_LINK, TelegramChannelPost::query()->value('status'));
        $this->assertSame(self::CHANNEL, app(ChannelSettings::class)->pending()['chat_id']);

        $offer = collect($this->sentMessages())->firstWhere('chat_id', self::ADMIN_CHAT);
        $this->assertNotNull($offer, 'Super adminga ulash taklifi yuborilishi kerak');
        $this->assertStringContainsString('Maktab kanali', $offer['text']);
        $this->assertSame('tgch_link:'.self::CHANNEL, $offer['reply_markup']['inline_keyboard'][0][0]['callback_data']);

        // Super admin "Ulash" ni bosadi.
        $this->postJson('/telegram/webhook/test-secret', [
            'update_id' => $this->nextUpdate++,
            'callback_query' => [
                'id' => 'cb1',
                'data' => 'tgch_link:'.self::CHANNEL,
                'message' => ['message_id' => 55, 'chat' => ['id' => self::ADMIN_CHAT]],
            ],
        ])->assertOk();
        SiteSetting::clearRuntimeCache();

        $this->assertSame(self::CHANNEL, app(ChannelSettings::class)->linkedChatId());
        $post = Post::query()->sole();
        $this->assertSame('Birinchi yangilik', $post->title);
        $this->assertSame('https://t.me/maktab81kanal/10', $post->source_url);
    }

    public function test_only_super_admin_can_link_a_channel(): void
    {
        $this->channelPost(10, ['text' => 'Salom']);

        $this->postJson('/telegram/webhook/test-secret', [
            'update_id' => $this->nextUpdate++,
            'callback_query' => ['id' => 'cb2', 'data' => 'tgch_link:'.self::CHANNEL, 'message' => ['message_id' => 5, 'chat' => ['id' => 12345]]],
        ])->assertOk();
        SiteSetting::clearRuntimeCache();

        $this->assertNull(app(ChannelSettings::class)->linkedChatId());
        $this->assertSame(0, Post::query()->count());
    }

    public function test_photo_post_becomes_news_with_uploaded_image(): void
    {
        $this->link();
        $category = Category::query()->create(['name' => 'Kanal yangiliklari']);
        SiteSetting::set(ChannelSettings::CATEGORY_ID, (string) $category->id);

        $this->channelPost(11, [
            'photo' => $this->photo('ph1'),
            'caption' => "🏆 Olimpiada g'oliblari!\nO'quvchilarimiz 1-o'rinni egalladi. #maktab81",
        ]);

        $post = Post::query()->sole();
        $this->assertSame("Olimpiada g'oliblari!", $post->title);
        $this->assertStringContainsString("1-o'rinni egalladi", $post->content);
        $this->assertSame($category->id, $post->category_id);
        $this->assertSame('general', $post->post_kind);
        Storage::disk('public')->assertExists($post->image);

        // Eng katta o'lchamdagi rasm yuklangan.
        Http::assertSent(fn (HttpRequest $r) => str_ends_with($r->url(), '/getFile') && $r['file_id'] === 'ph1');
    }

    public function test_text_only_post_stays_without_image_and_renders_text_card(): void
    {
        $this->link();
        $this->channelPost(12, ['text' => "Dars jadvali o'zgardi\nErtadan yangi jadval amal qiladi."]);

        $post = Post::query()->sole();
        $this->assertNull($post->image);
        $this->assertFalse($post->hasImage());

        $this->get(route('post'))
            ->assertOk()
            ->assertSee('post-card--text-only', false)
            ->assertSee("Dars jadvali o'zgardi");

        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertSee('post-card--text-only', false)
            ->assertDontSee('class="post-detail-media"', false);
    }

    public function test_event_post_goes_to_calendar_not_news(): void
    {
        $this->link();
        $this->channelPost(13, ['text' => "Ota-onalar yig'ilishi\n20-dekabr soat 18:00 da maktab majlislar zalida yig'ilish bo'lib o'tadi. #taqvim"]);

        $this->assertSame(0, Post::query()->count());
        $event = CalendarEvent::query()->sole();
        $this->assertSame("Ota-onalar yig'ilishi", $event->title);
        $this->assertSame('18:00', $event->time_note);
        $this->assertSame(12, $event->event_date->month);
        $this->assertSame(20, $event->event_date->day);
        $this->assertStringContainsString('https://t.me/maktab81kanal/13', $event->body);
        $this->assertStringNotContainsString('#taqvim', $event->body);
    }

    public function test_skip_hashtag_keeps_post_off_the_site(): void
    {
        $this->link();
        $this->channelPost(14, ['text' => "O'qituvchilar uchun ichki xabar #saytga_emas"]);

        $this->assertSame(0, Post::query()->count());
        $this->assertSame(TelegramChannelPost::STATUS_SKIPPED, TelegramChannelPost::query()->value('status'));
    }

    public function test_album_becomes_one_post_with_gallery(): void
    {
        $this->link();
        $this->channelPost(20, ['media_group_id' => 'grp1', 'photo' => $this->photo('a1'), 'caption' => "Bayram suratlari\nYangi yil kechasidan lavhalar"]);
        $this->channelPost(21, ['media_group_id' => 'grp1', 'photo' => $this->photo('a2')]);
        $this->channelPost(22, ['media_group_id' => 'grp1', 'photo' => $this->photo('a3')]);

        $post = Post::query()->sole();
        $this->assertSame('Bayram suratlari', $post->title);
        $this->assertCount(2, $post->gallery);
        foreach ($post->gallery as $path) {
            Storage::disk('public')->assertExists($path);
        }
        $this->assertSame(3, TelegramChannelPost::query()->where('post_id', $post->id)->count());
    }

    public function test_album_caption_arriving_on_later_photo_is_applied(): void
    {
        $this->link();
        $this->channelPost(30, ['media_group_id' => 'grp2', 'photo' => $this->photo('b1')]);
        $this->channelPost(31, ['media_group_id' => 'grp2', 'photo' => $this->photo('b2'), 'caption' => "Sport musobaqasi\nG'oliblarni tabriklaymiz"]);

        $this->assertSame('Sport musobaqasi', Post::query()->sole()->title);
    }

    public function test_editing_in_channel_updates_site_and_skip_tag_removes_it(): void
    {
        $this->link();
        $this->channelPost(40, ['text' => "Eski sarlavha\nmatn"]);
        $this->channelPost(40, ['text' => "Yangi sarlavha\nyangi matn"], true);

        $post = Post::query()->sole();
        $this->assertSame('Yangi sarlavha', $post->title);
        $this->assertSame('yangi matn', $post->content);

        $this->channelPost(40, ['text' => "Yangi sarlavha #saytga_emas"], true);
        $this->assertSame(0, Post::query()->count());
        $this->assertSame(TelegramChannelPost::STATUS_SKIPPED, TelegramChannelPost::query()->value('status'));
    }

    public function test_duplicate_webhook_delivery_does_not_duplicate_post(): void
    {
        $this->link();
        $this->channelPost(50, ['text' => 'Bir xil post']);
        $this->channelPost(50, ['text' => 'Bir xil post']);

        $this->assertSame(1, Post::query()->count());
    }

    public function test_posts_from_another_channel_are_ignored_once_linked(): void
    {
        $this->link();
        $this->channelPost(60, ['text' => 'Begona kanal reklamasi'], false, -1009999999999);

        $this->assertSame(0, Post::query()->count());
        $this->assertSame(0, TelegramChannelPost::query()->count());
    }

    public function test_small_video_is_uploaded_and_large_video_uses_telegram_player(): void
    {
        $this->link();
        $this->channelPost(70, ['video' => ['file_id' => 'vid1', 'file_size' => 4096, 'mime_type' => 'video/mp4', 'thumbnail' => ['file_id' => 'thumb1']], 'caption' => 'Kichik video']);
        $this->channelPost(71, ['video' => ['file_id' => 'bigvid', 'file_size' => 60 * 1024 * 1024, 'mime_type' => 'video/mp4'], 'caption' => 'Katta video']);

        $small = Post::query()->where('title', 'Kichik video')->sole();
        $this->assertNotNull($small->video_path);
        Storage::disk('public')->assertExists($small->video_path);
        $this->assertSame('video_news', $small->post_kind);

        $big = Post::query()->where('title', 'Katta video')->sole();
        $this->assertNull($big->video_path);
        $this->assertSame('https://t.me/maktab81kanal/71', $big->video_url);
        $this->assertStringContainsString('20 MB', (string) TelegramChannelPost::query()->where('message_id', 71)->value('error'));

        // Sahifada havola tugmasi emas, Telegram pleyeri chiqadi.
        $this->get(route('post.show', $big))
            ->assertOk()
            ->assertSee('https://t.me/maktab81kanal/71?embed=1&amp;mode=tme', false);
    }

    public function test_large_video_is_later_downloaded_to_the_site_via_mtproto(): void
    {
        $this->link();
        $this->channelPost(72, ['video' => ['file_id' => 'bigvid', 'file_size' => 60 * 1024 * 1024, 'mime_type' => 'video/mp4'], 'caption' => 'Katta video']);
        $this->channelPost(73, ['video' => ['file_id' => 'bigvid3', 'file_size' => 70 * 1024 * 1024, 'mime_type' => 'video/mp4'], 'caption' => 'O‘chirilgan video']);

        config(['telegram.api_id' => 12345, 'telegram.api_hash' => 'hash']);
        $calls = [];
        $this->app->instance(\App\Services\TelegramChannel\LargeVideoDownloader::class, new class($calls) extends \App\Services\TelegramChannel\LargeVideoDownloader {
            public function __construct(private array &$calls) {}

            public function download(string $channelUsername, int $messageId, string $absolutePath): void
            {
                $this->calls[] = $channelUsername.'/'.$messageId;
                if ($messageId === 73) {
                    throw new \RuntimeException('Xabar topilmadi');
                }
                file_put_contents($absolutePath, str_repeat('v', 1024));
            }
        });

        for ($i = 0; $i < 4; $i++) {
            $this->artisan('telegram:fetch-large-videos')->assertSuccessful();
        }

        $post = Post::query()->where('title', 'Katta video')->sole();
        $this->assertNull($post->video_url);
        $this->assertNotNull($post->video_path);
        Storage::disk('public')->assertExists($post->video_path);
        $this->assertNull(TelegramChannelPost::query()->where('message_id', 72)->value('error'));

        // Muvaffaqiyatli yuklangani qayta yuklanmaydi; doim xato beradigani 3 urinishdan keyin to'xtatiladi.
        $this->assertSame(['maktab81kanal/72', 'maktab81kanal/73', 'maktab81kanal/73', 'maktab81kanal/73'], $calls);
        $this->assertSame('https://t.me/maktab81kanal/73', Post::query()->where('title', 'O‘chirilgan video')->value('video_url'));
    }

    public function test_webhook_downloads_large_video_right_after_import(): void
    {
        // Hostingda CLI jadval yo'q: video shu webhook so'rovining o'zida (javobdan keyin) yuklanadi.
        $this->link();
        config(['telegram.api_id' => 12345, 'telegram.api_hash' => 'hash']);
        $this->app->instance(\App\Services\TelegramChannel\LargeVideoDownloader::class, new class extends \App\Services\TelegramChannel\LargeVideoDownloader {
            public function download(string $channelUsername, int $messageId, string $absolutePath): void
            {
                file_put_contents($absolutePath, str_repeat('v', 2048));
            }
        });

        $this->channelPost(74, ['video' => ['file_id' => 'bigvid4', 'file_size' => 80 * 1024 * 1024, 'mime_type' => 'video/mp4'], 'caption' => 'Darhol yuklanadigan video']);

        $post = Post::query()->where('title', 'Darhol yuklanadigan video')->sole();
        $this->assertNull($post->video_url);
        Storage::disk('public')->assertExists($post->video_path);
    }

    public function test_site_visit_retries_a_large_video_left_undownloaded(): void
    {
        $this->link();
        $this->channelPost(75, ['video' => ['file_id' => 'bigvid5', 'file_size' => 80 * 1024 * 1024, 'mime_type' => 'video/mp4'], 'caption' => 'Keyin yuklangan video']);
        $post = Post::query()->where('title', 'Keyin yuklangan video')->sole();
        $this->assertNotNull($post->video_url); // MTProto sozlanmagan — video hali yuklanmagan

        config(['telegram.api_id' => 12345, 'telegram.api_hash' => 'hash']);
        $this->app->instance(\App\Services\TelegramChannel\LargeVideoDownloader::class, new class extends \App\Services\TelegramChannel\LargeVideoDownloader {
            public function download(string $channelUsername, int $messageId, string $absolutePath): void
            {
                file_put_contents($absolutePath, str_repeat('v', 2048));
            }
        });

        // Testda oldingi so'rovlarning "javobdan keyin" ishlari qayta ishlaydi — faqat tashrifning o'zini tekshiramiz.
        (fn () => $this->terminatingCallbacks = [])->call($this->app);
        $this->get('/')->assertOk();

        $post->refresh();
        $this->assertNull($post->video_url);
        Storage::disk('public')->assertExists($post->video_path);
    }

    public function test_cron_url_requires_secret_and_reports_status(): void
    {
        config(['telegram.cron_secret' => 'cron-secret']);
        $this->get('/cron/large-videos/wrong')->assertForbidden();
        $this->get('/cron/large-videos/cron-secret')->assertOk()->assertJson(['ok' => true, 'configured' => false]);
    }

    public function test_large_video_inside_album_uses_telegram_player(): void
    {
        $this->link();
        $this->channelPost(80, ['media_group_id' => 'grp3', 'photo' => $this->photo('c1'), 'caption' => "Konsert\nLavhalar"]);
        $this->channelPost(81, ['media_group_id' => 'grp3', 'video' => ['file_id' => 'bigvid2', 'file_size' => 90 * 1024 * 1024, 'mime_type' => 'video/mp4']]);

        $post = Post::query()->sole();
        $this->assertSame('https://t.me/maktab81kanal/81', $post->video_url);
        $this->assertSame('video_news', $post->post_kind);
    }

    public function test_disabled_import_keeps_post_in_log_only(): void
    {
        $this->link();
        SiteSetting::set(ChannelSettings::ENABLED, '0');
        $this->channelPost(80, ['text' => 'Import o\'chiq']);

        $this->assertSame(0, Post::query()->count());
        $this->assertSame(TelegramChannelPost::STATUS_SKIPPED, TelegramChannelPost::query()->value('status'));
    }

    private function admin(): User
    {
        $role = Role::query()->firstOrCreate(['name' => User::ROLE_SUPER_ADMIN], ['label' => 'Super admin', 'level' => 5]);

        return User::factory()->create(['role_id' => $role->id, 'is_active' => true]);
    }

    public function test_admin_page_links_channel_by_username_and_can_move_post_to_calendar(): void
    {
        $admin = $this->admin();

        $this->actingAs($admin)->get(route('admin.telegram-channel.index'))->assertOk()->assertSee('Telegram kanal');

        $this->actingAs($admin)->post(route('admin.telegram-channel.link'), ['channel' => 'https://t.me/maktab81kanal'])
            ->assertSessionHas('success');
        SiteSetting::clearRuntimeCache();
        $this->assertSame(self::CHANNEL, app(ChannelSettings::class)->linkedChatId());

        // Sanasiz oddiy post — avtomatik yangilik bo'ladi.
        $this->channelPost(90, ['text' => "Qishki ta'til jadvali e'lon qilindi\nBatafsil ma'lumot quyida"]);
        $record = TelegramChannelPost::query()->sole();
        $this->assertSame('news', $record->kind);
        $this->assertSame(1, Post::query()->count());

        // Admin uni taqvimga ko'chiradi: yangilik o'chadi, tadbir post sanasi bilan yaratiladi.
        $this->actingAs($admin)->post(route('admin.telegram-channel.reimport', $record), ['kind' => 'calendar'])->assertSessionHas('success');

        $this->assertSame(0, Post::query()->count());
        $event = CalendarEvent::query()->sole();
        $this->assertSame("Qishki ta'til jadvali e'lon qilindi", $event->title);
        $this->assertSame(now('Asia/Tashkent')->toDateString(), $event->event_date->toDateString());
        $this->assertSame('calendar', $record->fresh()->kind);

        // Va yana yangilikka qaytaradi.
        $this->actingAs($admin)->post(route('admin.telegram-channel.reimport', $record), ['kind' => 'news'])->assertSessionHas('success');
        $this->assertSame(0, CalendarEvent::query()->count());
        $this->assertSame(1, Post::query()->count());

        $this->actingAs($admin)->get(route('admin.telegram-channel.index'))->assertOk()->assertSee("Qishki ta'til");
    }

    public function test_webhook_button_subscribes_to_channel_posts(): void
    {
        config(['app.url' => 'https://81-school.uz']);

        $this->actingAs($this->admin())->post(route('admin.telegram-channel.webhook'))->assertSessionHas('success');

        Http::assertSent(fn (HttpRequest $r) => str_ends_with($r->url(), '/setWebhook')
            && in_array('channel_post', (array) $r['allowed_updates'], true)
            && in_array('edited_channel_post', (array) $r['allowed_updates'], true)
            && $r['url'] === 'https://81-school.uz/telegram/webhook/test-secret');
    }

    public function test_editor_cannot_open_channel_settings(): void
    {
        $role = Role::query()->firstOrCreate(['name' => User::ROLE_EDITOR], ['label' => 'Editor', 'level' => 3]);
        $editor = User::factory()->create(['role_id' => $role->id, 'is_active' => true]);

        $this->actingAs($editor)->get(route('admin.telegram-channel.index'))->assertForbidden();
    }

    public function test_post_page_shows_gallery_and_telegram_link(): void
    {
        $this->link();
        $this->channelPost(100, ['media_group_id' => 'g3', 'photo' => $this->photo('c1'), 'caption' => "Ekskursiya\nMuzeyga sayohat"]);
        $this->channelPost(101, ['media_group_id' => 'g3', 'photo' => $this->photo('c2')]);

        $post = Post::query()->sole();
        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertSee('post-gallery', false)
            ->assertSee('https://t.me/maktab81kanal/100', false);
    }
}

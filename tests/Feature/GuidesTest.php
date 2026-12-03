<?php

namespace Tests\Feature;

use App\Models\Guide;
use App\Models\GuideCategory;
use App\Models\GuideFeedback;
use App\Models\GuideProgress;
use App\Models\Role;
use App\Models\User;
use App\Services\Ai\SiteContextIndexer;
use App\Support\GuideChapters;
use App\Support\GuideText;
use App\Support\VideoEmbed;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuidesTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $role, array $attributes = []): User
    {
        return User::factory()->create(array_merge([
            'role_id' => Role::query()->where('name', $role)->value('id'),
            'is_active' => true,
        ], $attributes));
    }

    private function makeGuide(array $attributes = []): Guide
    {
        $title = $attributes['title'] ?? 'Qo‘llanma '.uniqid();

        return Guide::create(array_merge([
            'title' => $title,
            'slug' => Guide::makeUniqueSlug($title),
            'summary' => 'Qisqa tavsif',
            'is_published' => true,
            'published_at' => now(),
            'video_source' => Guide::SOURCE_URL,
            'video_url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
        ], $attributes));
    }

    // ---------- Admin ----------

    public function test_editor_can_create_guide_with_youtube_link(): void
    {
        $editor = $this->userWithRole(Role::NAME_EDITOR);
        $category = GuideCategory::create(['name' => 'Ro‘yxatdan o‘tish', 'sort_order' => 1]);

        $response = $this->actingAs($editor)->post(route('admin.guides.store'), [
            'title' => 'Saytda qanday ro‘yxatdan o‘tiladi',
            'summary' => 'Telefon raqam orqali ro‘yxatdan o‘tish.',
            'body' => "1. Tugmani bosing\n2. Raqamni kiriting",
            'guide_category_id' => $category->id,
            'audiences' => ['student', 'parent'],
            'video_source' => 'url',
            'video_url' => 'youtu.be/dQw4w9WgXcQ',
            'duration' => '3:45',
            'chapters_text' => "0:00 Kirish\n1:05 Forma\nnoto'g'ri qator",
            'sort_order' => 5,
            'is_published' => '1',
        ]);

        $response->assertRedirect(route('admin.guides.index'));

        $guide = Guide::query()->firstOrFail();
        $this->assertSame('saytda-qanday-royxatdan-otiladi', $guide->slug);
        $this->assertSame('https://youtu.be/dQw4w9WgXcQ', $guide->video_url);
        $this->assertSame(225, $guide->duration_seconds);
        $this->assertSame([['t' => 0, 'label' => 'Kirish'], ['t' => 65, 'label' => 'Forma']], $guide->chapters);
        $this->assertSame(['student', 'parent'], $guide->audiences);
        $this->assertTrue($guide->is_published);
        $this->assertNotNull($guide->published_at);
        $this->assertSame($editor->id, $guide->created_by);
        $this->assertSame('youtube', $guide->video()['type']);
    }

    public function test_admin_can_upload_video_file_and_cover(): void
    {
        Storage::fake('public');
        $admin = $this->userWithRole(Role::NAME_ADMIN);

        $this->actingAs($admin)->post(route('admin.guides.store'), [
            'title' => 'Imtihon topshirish',
            'summary' => 'Onlayn imtihon.',
            'video_source' => 'file',
            'video_file' => UploadedFile::fake()->create('demo.mp4', 1024, 'video/mp4'),
            'cover_image' => UploadedFile::fake()->image('cover.jpg', 800, 600),
            'is_published' => '1',
        ])->assertRedirect(route('admin.guides.index'))->assertSessionHasNoErrors();

        $guide = Guide::query()->firstOrFail();
        $this->assertSame(Guide::SOURCE_FILE, $guide->video_source);
        Storage::disk('public')->assertExists($guide->video_path);
        Storage::disk('public')->assertExists($guide->cover_image);
        $this->assertStringStartsWith('guides/videos/', $guide->video_path);

        // Havolaga o'tkazilganda eski fayl o'chadi
        $oldPath = $guide->video_path;
        $this->actingAs($admin)->put(route('admin.guides.update', $guide), [
            'title' => 'Imtihon topshirish',
            'summary' => 'Onlayn imtihon.',
            'video_source' => 'url',
            'video_url' => 'https://t.me/maktab81/42',
            'is_published' => '1',
        ])->assertRedirect(route('admin.guides.index'));

        $guide->refresh();
        Storage::disk('public')->assertMissing($oldPath);
        $this->assertNull($guide->video_path);
        $this->assertSame('telegram', $guide->video()['type']);
    }

    public function test_video_larger_than_hosting_limit_is_rejected_with_link_hint(): void
    {
        Storage::fake('public');
        config(['guides.max_video_mb' => 1]);
        $admin = $this->userWithRole(Role::NAME_ADMIN);

        $response = $this->actingAs($admin)->post(route('admin.guides.store'), [
            'title' => 'Katta video',
            'summary' => 'Tavsif',
            'video_source' => 'file',
            'video_file' => UploadedFile::fake()->create('big.mp4', 2048, 'video/mp4'),
        ]);

        $response->assertSessionHasErrors('video_file');
        $this->assertStringContainsString('YouTube', session('errors')->first('video_file'));
        $this->assertSame(0, Guide::query()->count());
    }

    public function test_non_video_file_is_rejected(): void
    {
        Storage::fake('public');
        $admin = $this->userWithRole(Role::NAME_ADMIN);

        $this->actingAs($admin)->post(route('admin.guides.store'), [
            'title' => 'Noto‘g‘ri fayl',
            'summary' => 'Tavsif',
            'video_source' => 'file',
            'video_file' => UploadedFile::fake()->create('script.php', 10, 'text/x-php'),
        ])->assertSessionHasErrors('video_file');

        $this->actingAs($admin)->post(route('admin.guides.store'), [
            'title' => 'Faylsiz',
            'summary' => 'Tavsif',
            'video_source' => 'file',
        ])->assertSessionHasErrors('video_file');

        $this->assertSame(0, Guide::query()->count());
    }

    public function test_admin_pages_render_and_delete_removes_files(): void
    {
        Storage::fake('public');
        $admin = $this->userWithRole(Role::NAME_ADMIN);
        GuideCategory::create(['name' => 'Imtihonlar']);
        $guide = $this->makeGuide([
            'title' => 'Fayl video',
            'video_source' => Guide::SOURCE_FILE,
            'video_url' => null,
            'video_path' => UploadedFile::fake()->create('a.mp4', 10, 'video/mp4')->store('guides/videos', 'public'),
        ]);

        $this->actingAs($admin)->get(route('admin.guides.index'))->assertOk()->assertSee('Fayl video')->assertSee('Imtihonlar');
        $this->actingAs($admin)->get(route('admin.guides.create'))->assertOk()->assertSee('MB');
        $this->actingAs($admin)->get(route('admin.guides.edit', $guide))->assertOk()->assertSee('Fayl video');

        $this->actingAs($admin)->patch(route('admin.guides.publish', $guide))->assertRedirect();
        $this->assertFalse($guide->fresh()->is_published);

        $path = $guide->video_path;
        $this->actingAs($admin)->delete(route('admin.guides.destroy', $guide))->assertRedirect(route('admin.guides.index'));
        $this->assertModelMissing($guide);
        Storage::disk('public')->assertMissing($path);
    }

    public function test_regular_user_and_moderator_cannot_manage_guides(): void
    {
        $user = $this->userWithRole(Role::NAME_USER);
        $moderator = $this->userWithRole(Role::NAME_MODERATOR);

        $this->actingAs($user)->get(route('admin.guides.index'))->assertForbidden();
        $this->actingAs($moderator)->get(route('admin.guides.index'))->assertForbidden();
        $this->actingAs($user)->post(route('admin.guides.store'), ['title' => 'x'])->assertForbidden();

        auth()->logout();
        $this->get(route('admin.guides.index'))->assertRedirect(route('login'));
    }

    public function test_category_crud_keeps_guides_when_deleted(): void
    {
        $admin = $this->userWithRole(Role::NAME_ADMIN);

        $this->actingAs($admin)->post(route('admin.guide-categories.store'), [
            'name' => 'Kurslar',
            'name_en' => 'Courses',
            'icon' => 'book-open',
        ])->assertRedirect(route('admin.guides.index'));

        $category = GuideCategory::query()->firstOrFail();
        $this->assertSame(1, $category->sort_order);
        $this->assertSame('fa-solid fa-book-open', $category->iconClass());

        $this->actingAs($admin)->put(route('admin.guide-categories.update', $category), [
            'name' => 'Kurslar va to‘garaklar',
            'sort_order' => 3,
        ])->assertRedirect();
        $this->assertSame(3, $category->fresh()->sort_order);

        $this->actingAs($admin)->post(route('admin.guide-categories.store'), [
            'name' => 'Yomon',
            'icon' => '"><script>',
        ])->assertSessionHasErrors('icon');

        $guide = $this->makeGuide(['guide_category_id' => $category->id]);
        $this->actingAs($admin)->delete(route('admin.guide-categories.destroy', $category))->assertRedirect();

        $this->assertModelMissing($category);
        $this->assertNull($guide->fresh()->guide_category_id);
    }

    // ---------- Ommaviy sahifalar ----------

    public function test_public_index_groups_by_category_and_hides_drafts(): void
    {
        $first = GuideCategory::create(['name' => 'Boshlash', 'name_en' => 'Getting started', 'sort_order' => 1]);
        $second = GuideCategory::create(['name' => 'Imtihonlar', 'sort_order' => 2]);

        $this->makeGuide(['title' => 'Ro‘yxatdan o‘tish', 'guide_category_id' => $first->id]);
        $this->makeGuide(['title' => 'Imtihon topshirish', 'guide_category_id' => $second->id]);
        $this->makeGuide(['title' => 'Yashirin qoralama', 'is_published' => false]);

        $this->get(route('guides.index'))
            ->assertOk()
            ->assertSeeInOrder(['Boshlash', 'Ro‘yxatdan o‘tish', 'Imtihonlar', 'Imtihon topshirish'])
            ->assertDontSee('Yashirin qoralama')
            ->assertSee(route('guides.index'), false);

        $this->withSession(['locale' => 'en'])->get(route('guides.index'))->assertOk();
    }

    public function test_public_index_search_and_audience_filter(): void
    {
        $this->makeGuide(['title' => 'Kursga yozilish', 'body' => 'Kurslar sahifasini oching', 'audiences' => ['student']]);
        $this->makeGuide(['title' => 'Baho qo‘yish', 'summary' => 'O‘qituvchi uchun', 'audiences' => ['teacher']]);
        $this->makeGuide(['title' => 'Umumiy qoidalar']);

        $this->get(route('guides.index', ['q' => 'sahifasini']))
            ->assertOk()
            ->assertSee('Kursga yozilish')
            ->assertDontSee('Baho qo‘yish');

        $this->get(route('guides.index', ['for' => 'teacher']))
            ->assertOk()
            ->assertSee('Baho qo‘yish')
            ->assertSee('Umumiy qoidalar')
            ->assertDontSee('Kursga yozilish');

        $this->get(route('guides.index', ['q' => 'mavjud-emas-xyz']))
            ->assertOk()
            ->assertSee(__('public.guides.empty_search'));
    }

    public function test_show_page_renders_player_steps_chapters_and_neighbours(): void
    {
        $cat = GuideCategory::create(['name' => 'Asosiy', 'sort_order' => 1]);
        $a = $this->makeGuide(['title' => 'Birinchi', 'guide_category_id' => $cat->id, 'sort_order' => 1]);
        $b = $this->makeGuide([
            'title' => 'Ikkinchi',
            'guide_category_id' => $cat->id,
            'sort_order' => 2,
            'body' => "1. Birinchi qadam\n2. <b>Ikkinchi</b> qadam",
            'chapters' => [['t' => 0, 'label' => 'Kirish'], ['t' => 75, 'label' => 'Forma']],
        ]);
        $c = $this->makeGuide(['title' => 'Uchinchi', 'guide_category_id' => $cat->id, 'sort_order' => 3]);

        $this->get(route('guides.show', $b))
            ->assertOk()
            ->assertSee('https://www.youtube.com/embed/dQw4w9WgXcQ', false)
            ->assertSee('<ol class="guide-steps">', false)
            ->assertSee('&lt;b&gt;Ikkinchi&lt;/b&gt;', false)
            ->assertSee('data-time="75"', false)
            ->assertSee('1:15')
            ->assertSee(route('guides.show', $a), false)
            ->assertSee(route('guides.show', $c), false);
    }

    public function test_views_are_counted_once_per_session(): void
    {
        $guide = $this->makeGuide();

        $this->get(route('guides.show', $guide))->assertOk();
        $this->get(route('guides.show', $guide))->assertOk();

        $this->assertSame(1, $guide->fresh()->views);
    }

    public function test_draft_is_404_for_public_but_previewable_by_editor(): void
    {
        $draft = $this->makeGuide(['title' => 'Qoralama', 'is_published' => false]);

        $this->get(route('guides.show', $draft))->assertNotFound();
        $this->actingAs($this->userWithRole(Role::NAME_USER))->get(route('guides.show', $draft))->assertNotFound();

        $this->actingAs($this->userWithRole(Role::NAME_EDITOR))
            ->get(route('guides.show', $draft))
            ->assertOk()
            ->assertSee(__('public.guides.draft_notice'));

        $this->assertSame(0, $draft->fresh()->views);
    }

    public function test_missing_guide_redirects_to_list(): void
    {
        $this->get('/qollanmalar/mavjud-emas')->assertRedirect(route('guides.index'));
    }

    public function test_user_can_mark_guide_as_watched_and_see_progress(): void
    {
        $user = $this->userWithRole(Role::NAME_USER);
        $one = $this->makeGuide(['title' => 'Bir']);
        $two = $this->makeGuide(['title' => 'Ikki']);

        $this->actingAs($user)
            ->postJson(route('guides.watched', $one))
            ->assertOk()
            ->assertJson(['watched' => true]);

        $this->assertNotNull(GuideProgress::query()->where('user_id', $user->id)->where('guide_id', $one->id)->value('completed_at'));

        $this->actingAs($user)->get(route('guides.index'))
            ->assertOk()
            ->assertSee(__('public.guides.progress_text', ['done' => 1, 'total' => 2]))
            ->assertSee(route('guides.show', $two), false);

        // Avtomatik (video tugadi) so'rov belgini olib tashlamaydi
        $this->actingAs($user)->postJson(route('guides.watched', $one), ['watched' => 0, 'auto' => 1])
            ->assertJson(['watched' => true]);

        // Qo'lda bosish — olib tashlaydi
        $this->actingAs($user)->postJson(route('guides.watched', $one))->assertJson(['watched' => false]);
        $this->assertNull(GuideProgress::query()->where('guide_id', $one->id)->value('completed_at'));
    }

    public function test_guest_cannot_mark_watched(): void
    {
        $guide = $this->makeGuide();

        $this->post(route('guides.watched', $guide))->assertRedirect(route('login'));
        $this->assertSame(0, GuideProgress::query()->count());
    }

    public function test_helpful_vote_is_counted_once_and_can_be_changed(): void
    {
        $guide = $this->makeGuide();
        $user = $this->userWithRole(Role::NAME_USER);

        $this->actingAs($user)->postJson(route('guides.feedback', $guide), ['helpful' => 1])
            ->assertOk()
            ->assertJson(['vote' => true, 'helpful_yes' => 1, 'helpful_no' => 0, 'percent' => 100]);

        $this->actingAs($user)->postJson(route('guides.feedback', $guide), ['helpful' => 1])
            ->assertJson(['helpful_yes' => 1, 'helpful_no' => 0]);

        $this->actingAs($user)->postJson(route('guides.feedback', $guide), ['helpful' => 0])
            ->assertJson(['vote' => false, 'helpful_yes' => 0, 'helpful_no' => 1, 'percent' => 0]);

        $this->assertSame(1, GuideFeedback::query()->count());

        auth()->logout();
        $this->postJson(route('guides.feedback', $guide), ['helpful' => 1])
            ->assertJson(['helpful_yes' => 1, 'helpful_no' => 1]);

        $this->postJson(route('guides.feedback', $guide), ['helpful' => 'x'])->assertStatus(422);
    }

    public function test_feedback_and_watched_are_404_for_drafts(): void
    {
        $draft = $this->makeGuide(['is_published' => false]);
        $user = $this->userWithRole(Role::NAME_USER);

        $this->actingAs($user)->postJson(route('guides.feedback', $draft), ['helpful' => 1])->assertNotFound();
        $this->actingAs($user)->postJson(route('guides.watched', $draft))->assertNotFound();
    }

    public function test_navigation_and_sitemap_include_guides(): void
    {
        $published = $this->makeGuide(['title' => 'Sitemap qo‘llanma']);
        $draft = $this->makeGuide(['title' => 'Sitemap qoralama', 'is_published' => false]);

        $this->get(route('home'))->assertOk()->assertSee(route('guides.index'), false);

        $this->get(route('sitemap'))
            ->assertOk()
            ->assertSee(route('guides.index'), false)
            ->assertSee(route('guides.show', $published->slug), false)
            ->assertDontSee(route('guides.show', $draft->slug), false);
    }

    public function test_ai_context_knows_published_guides(): void
    {
        $this->makeGuide([
            'title' => 'Parolni tiklash',
            'summary' => 'Telegram bot orqali parolni tiklash.',
            'body' => '1. Kirish sahifasida «Parolni unutdim» ni bosing',
        ]);
        $this->makeGuide(['title' => 'Yashirin AI qoralama', 'is_published' => false]);

        $context = app(SiteContextIndexer::class)->buildContext('parolni qanday tiklayman');

        $this->assertStringContainsString('Parolni tiklash', $context);
        $this->assertStringContainsString("VIDEO QO'LLANMA", $context);
        $this->assertStringContainsString('/qollanmalar', $context);
        $this->assertStringNotContainsString('Yashirin AI qoralama', $context);
    }

    // ---------- Yordamchi sinflar ----------

    public function test_helpers_parse_chapters_text_and_telegram_links(): void
    {
        $this->assertSame(
            [['t' => 5, 'label' => 'A'], ['t' => 3723, 'label' => 'B']],
            GuideChapters::parse("1:02:03 - B\n0:05 A\n0:99 Noto'g'ri")
        );
        $this->assertSame(225, GuideChapters::parseDuration('3:45'));
        $this->assertNull(GuideChapters::parseDuration('abc'));
        $this->assertSame('1:02:03', GuideChapters::formatTime(3723));

        $html = GuideText::toHtml("Salom <script>x</script>\n\n- bir\n- ikki\n\nhttps://example.com/a.");
        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringContainsString('<ul><li>bir</li><li>ikki</li></ul>', $html);
        $this->assertStringContainsString('<a href="https://example.com/a" target="_blank" rel="noopener noreferrer nofollow">', $html);

        $this->assertSame('https://t.me/maktab81/15?embed=1&mode=tme', VideoEmbed::parseTelegram('https://t.me/maktab81/15')['src']);
        $this->assertSame('maktab81/15', VideoEmbed::parseTelegram('t.me/s/maktab81/15?single')['id']);
        $this->assertNull(VideoEmbed::parseTelegram('https://t.me/c/123456/15'));
        $this->assertNull(VideoEmbed::parseTelegram('https://example.com/maktab81/15'));
    }
}

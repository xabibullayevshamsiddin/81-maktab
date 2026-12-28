<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\Post;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_php_redirects_permanently_to_root(): void
    {
        $response = $this->call('GET', '/index.php', [], [], [], ['REQUEST_URI' => '/index.php']);
        $response->assertStatus(301);
        $this->assertStringEndsWith('/', (string) $response->headers->get('Location'));
    }

    public function test_post_pagination_out_of_range_returns_404(): void
    {
        $this->get('/post?page=99')->assertNotFound();
    }

    public function test_viewing_post_increments_views_without_changing_updated_at(): void
    {
        $category = Category::query()->create(['name' => 'Yangiliklar']);
        $fixedTime = now()->subDays(5)->startOfSecond();

        $post = new Post([
            'category_id' => $category->id,
            'title' => 'Test yangilik sarlavhasi',
            'slug' => 'test-yangilik-sarlavhasi',
            'short_content' => 'Qisqa tavsif matni.',
            'content' => 'Asosiy maqola matni.',
            'views' => 10,
        ]);
        $post->created_at = $fixedTime;
        $post->updated_at = $fixedTime;
        $post->saveQuietly();

        $response = $this->get(route('post.show', $post));
        $response->assertOk();
        $response->assertSee('property="og:type" content="article"', false);

        $fresh = $post->fresh();
        $this->assertSame(11, (int) $fresh->views);
        $this->assertSame($fixedTime->toIso8601String(), $fresh->updated_at->toIso8601String());
    }

    public function test_teacher_and_course_pages_include_unique_schema_and_description(): void
    {
        $teacher = Teacher::query()->create([
            'full_name' => 'Karimov Jasur',
            'slug' => 'karimov-jasur',
            'subject' => 'Matematika',
            'lavozim' => 'Oliy toifali ustoz',
            'experience_years' => 14,
            'is_active' => true,
        ]);

        $tResp = $this->get(route('teacher.show', $teacher));
        $tResp->assertOk();
        $tResp->assertSee('"@type":"Person"', false);
        $tResp->assertSee('"@type":"BreadcrumbList"', false);
        $tResp->assertSee('Karimov Jasur', false);

        $owner = User::factory()->create();
        $course = Course::query()->create([
            'created_by' => $owner->id,
            'title' => 'Olimpiada Matematikasi',
            'description' => 'Respublika olimpiadasiga tayyorlov kursi.',
            'price' => 'Bepul',
            'duration' => '3 oy',
            'start_date' => now()->addWeek()->toDateString(),
            'teacher_id' => $teacher->id,
            'status' => Course::STATUS_PUBLISHED,
        ]);

        $cResp = $this->get(route('courses.show', $course));
        $cResp->assertOk();
        $cResp->assertSee('"@type":"Course"', false);
        $cResp->assertSee('"@type":"BreadcrumbList"', false);
        $cResp->assertSee('Respublika olimpiadasiga tayyorlov kursi.', false);
    }

    public function test_auth_and_search_pages_emit_noindex_and_contact_form_is_open_to_guests(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('noindex, follow', false);
        $this->get(route('register'))->assertOk()->assertSee('noindex, follow', false);
        $this->get(route('search'))->assertOk()->assertSee('noindex, follow', false);

        $contact = $this->get(route('contact'));
        $contact->assertOk();
        $contact->assertSee('name="email"', false);
        $contact->assertSee('name="phone"', false);
    }

    public function test_pwa_assets_security_txt_and_sitemap_games_exist(): void
    {
        $this->assertFileExists(public_path('temp/img/favicon-192.png'));
        $this->assertFileExists(public_path('temp/img/logo-96.webp'));
        $this->assertFileExists(public_path('.well-known/security.txt'));

        $manifest = json_decode((string) file_get_contents(public_path('manifest.json')), true);
        $this->assertSame('/', $manifest['id'] ?? null);
        $shortcutUrls = array_column($manifest['shortcuts'] ?? [], 'url');
        $this->assertContains('/exams', $shortcutUrls);
        $this->assertNotContains('/exam', $shortcutUrls);

        $sitemap = $this->get(route('sitemap'));
        $sitemap->assertOk();
        $sitemap->assertSee('/oyinlar', false);
        $sitemap->assertSee('/oyinlar/kimyo-laboratoriya', false);
        $sitemap->assertSee('/privacy-policy', false);
        $sitemap->assertSee('/terms', false);
    }
}

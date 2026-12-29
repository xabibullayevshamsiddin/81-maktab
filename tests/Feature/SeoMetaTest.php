<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeoMetaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::clearRuntimeCache();
        config(['app.school_email' => 'info@81-school.uz']);
    }

    /** @return list<array<string, mixed>> */
    private function jsonLd(string $html): array
    {
        preg_match_all('#<script type="application/ld\+json">(.*?)</script>#s', $html, $matches);

        return array_map(fn ($json) => json_decode($json, true, 512, JSON_THROW_ON_ERROR), $matches[1]);
    }

    /**
     * Har bir sahifa alohida testda: productionda ham har bir so'rov yangi jarayonda ishlaydi,
     * SEO paketining holati so'rovlar orasida o'tmaydi.
     *
     * @return array<string, array{0: string, 1: string, 2: string}> route, sarlavhada bo'lishi kerak matn, tavsif kaliti
     */
    public static function pages(): array
    {
        return [
            'home' => ['home', '81-sonli maktab', 'home_description'],
            'about' => ['about', 'Maktab haqida', 'about'],
            'courses' => ['courses', 'Kurslar', 'courses'],
            'teachers' => ['teacher', 'Ustozlar', 'teachers'],
            'contact' => ['contact', 'Aloqa', 'contact'],
            'posts' => ['post', 'Yangiliklar', 'posts'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('pages')]
    public function test_page_has_one_title_and_its_own_description(string $route, string $titleText, string $descriptionKey): void
    {
        $html = $this->get(route($route))->assertOk()->getContent();

        $this->assertSame(1, preg_match_all('#<title\b#', $html), "{$route}: <title> bitta bo'lishi kerak");
        preg_match('#<title>(.*?)</title>#s', $html, $title);
        $this->assertStringContainsString($titleText, html_entity_decode($title[1]), "{$route} sarlavhasi");

        $this->assertSame(1, preg_match('#<meta name="description" content="([^"]+)"#', $html, $description), "{$route}: tavsif yo'q");
        $this->assertSame(__('public.seo.'.$descriptionKey), html_entity_decode($description[1], ENT_QUOTES), "{$route} tavsifi");
        $this->assertStringContainsString('property="og:title"', $html);
        $this->assertStringContainsString('property="og:description"', $html);
    }
    public function test_share_image_and_twitter_cards_are_present(): void
    {
        $html = $this->get(route('about'))->assertOk()->getContent();

        $this->assertSame(1, preg_match('#property="og:image" content="([^"]+)"#', $html, $og), 'og:image yo\'q');
        $this->assertStringStartsWith('http', $og[1], 'og:image to\'liq (absolyut) URL bo\'lishi shart');
        $this->assertStringEndsWith('og-image.jpg', $og[1]);
        $this->assertStringContainsString('name="twitter:card" content="summary_large_image"', $html);
        $this->assertStringContainsString('name="twitter:image" content="'.$og[1].'"', $html);

        // Tavsif ikki marta ekranlanmasligi kerak (&amp;#039; bo'lmasin).
        preg_match('#<meta name="description" content="([^"]+)"#', $html, $description);
        $this->assertStringContainsString('name="twitter:description" content="'.$description[1].'"', $html);
        $this->assertStringNotContainsString('&amp;#039;', $html);
        $this->assertFileExists(public_path('temp/img/og-image.jpg'));
        $this->assertSame([1200, 630], array_slice(getimagesize(public_path('temp/img/og-image.jpg')), 0, 2));
    }

    public function test_home_page_describes_the_school_for_google(): void
    {
        $html = $this->get(route('home'))->assertOk()->getContent();
        $blocks = $this->jsonLd($html);

        $this->assertNotEmpty($blocks, 'Bosh sahifada JSON-LD bo\'lishi kerak');
        $graph = collect($blocks[0]['@graph'])->keyBy('@type');

        $this->assertSame('School', $graph['School']['@type']);
        $this->assertStringStartsWith('http', $graph['School']['logo']['url']);
        $this->assertStringStartsWith('http', $graph['School']['image']);
        $this->assertContains('81-maktab', $graph['School']['alternateName']);
        $this->assertSame('UZ', $graph['School']['address']['addressCountry']);
        $this->assertSame('info@81-school.uz', $graph['School']['email']);
        $this->assertNotEmpty($graph['School']['sameAs']);
        $this->assertStringContainsString('{search_term_string}', $graph['WebSite']['potentialAction']['target']['urlTemplate']);
    }

    public function test_inner_pages_do_not_repeat_the_organization_markup(): void
    {
        $this->assertSame([], $this->jsonLd($this->get(route('about'))->assertOk()->getContent()));
    }

    public function test_news_article_gets_article_and_breadcrumb_markup(): void
    {
        $category = Category::query()->create(['name' => 'Yangiliklar '.uniqid()]);
        $post = Post::query()->create([
            'title' => 'Maktabda </script> bayram',
            'slug' => 'maktabda-bayram',
            'category_id' => $category->id,
            'short_content' => 'Qisqa mazmun',
            'content' => 'To\'liq mazmun',
            'image' => 'posts/test.jpg',
        ]);

        $html = $this->get(route('post.show', $post))->assertOk()->getContent();
        $blocks = $this->jsonLd($html);

        $this->assertNotEmpty($blocks);
        $types = collect($blocks[0]['@graph'])->pluck('@type')->all();
        $this->assertSame(['NewsArticle', 'BreadcrumbList'], $types);
        $this->assertSame('Maktabda </script> bayram', $blocks[0]['@graph'][0]['headline']);
        $this->assertStringStartsWith('http', $blocks[0]['@graph'][0]['image'][0]);
        $this->assertSame(1, preg_match('#property="og:image" content="([^"]+)"#', $html, $og));
        $this->assertStringStartsWith('http', $og[1]);
        $this->assertStringContainsString('posts/test.jpg', $og[1]);
        $this->assertSame(1, preg_match_all('#<title\b#', $html));
    }

    public function test_robots_blocks_private_and_utility_paths_and_lists_sitemap(): void
    {
        $robots = $this->get(route('robots'))->assertOk()->getContent();

        foreach (['Disallow: /admin', 'Disallow: /lang/', 'Disallow: /cron/', 'Disallow: /telegram/'] as $line) {
            $this->assertStringContainsString($line, $robots);
        }
        // Qidiruv sahifasi noindex bilan yopilgan; robot uni o'qiy olishi kerak.
        $this->assertStringNotContainsString('Disallow: /search', $robots);
        $this->assertStringContainsString('Sitemap: ', $robots);
        $this->assertStringContainsString('Allow: /', $robots);
    }
}

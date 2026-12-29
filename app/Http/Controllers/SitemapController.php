<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Guide;
use App\Models\Post;
use App\Models\Teacher;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    /**
     * Butun saytning sitemap.xml faylini generatsiya qiladi.
     * Qidiruv tizimlari (Google, Yandex) shu yo'l orqali barcha
     * ommaviy sahifalarni topadi va indekslaydi.
     */
    public function index(): Response
    {
        $urls = Cache::remember('sitemap_urls', now()->addHours(6), function () {
            $urls = [];

            // Statik ommaviy sahifalar
            $staticRoutes = [
                ['route' => 'home', 'priority' => '1.0', 'freq' => 'daily'],
                ['route' => 'about', 'priority' => '0.7', 'freq' => 'monthly'],
                ['route' => 'school.tour', 'priority' => '0.6', 'freq' => 'monthly'],
                ['route' => 'courses', 'priority' => '0.9', 'freq' => 'weekly'],
                ['route' => 'games.index', 'priority' => '0.8', 'freq' => 'daily'],
                ['route' => 'post', 'priority' => '0.9', 'freq' => 'daily'],
                ['route' => 'teacher', 'priority' => '0.8', 'freq' => 'weekly'],
                ['route' => 'calendar', 'priority' => '0.6', 'freq' => 'weekly'],
                ['route' => 'guides.index', 'priority' => '0.7', 'freq' => 'weekly'],
                ['route' => 'contact', 'priority' => '0.5', 'freq' => 'monthly'],
                ['route' => 'privacy-policy', 'priority' => '0.3', 'freq' => 'yearly'],
                ['route' => 'terms', 'priority' => '0.3', 'freq' => 'yearly'],
            ];

            foreach ($staticRoutes as $item) {
                $urls[] = [
                    'loc' => route($item['route']),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => $item['freq'],
                    'priority' => $item['priority'],
                ];
            }

            // Ichki interaktiv kimyo o'yinlari
            foreach (['kimyo-laboratoriya', 'kimyo-davriy-jadval', 'kimyo-tenglama-ustasi', 'kimyo-molekula-yiguvchi'] as $chemSlug) {
                $urls[] = [
                    'loc' => route('games.show', $chemSlug),
                    'lastmod' => now()->toAtomString(),
                    'changefreq' => 'monthly',
                    'priority' => '0.7',
                ];
            }

            // Maqolalar (posts)
            Post::query()
                ->select(['slug', 'updated_at'])
                ->whereNotNull('slug')
                ->latest('updated_at')
                ->limit(2000)
                ->get()
                ->each(function (Post $post) use (&$urls) {
                    $urls[] = [
                        'loc' => route('post.show', $post->slug),
                        'lastmod' => optional($post->updated_at)->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.7',
                    ];
                });

            // Ustozlar (teachers)
            Teacher::query()
                ->select(['slug', 'updated_at'])
                ->where('is_active', true)
                ->whereNotNull('slug')
                ->get()
                ->each(function (Teacher $teacher) use (&$urls) {
                    $urls[] = [
                        'loc' => route('teacher.show', $teacher->slug),
                        'lastmod' => optional($teacher->updated_at)->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.6',
                    ];
                });

            // Kurslar (faqat ommaviy/published)
            Course::query()
                ->select(['id', 'updated_at'])
                ->where('status', Course::STATUS_PUBLISHED)
                ->get()
                ->each(function (Course $course) use (&$urls) {
                    $urls[] = [
                        'loc' => route('courses.show', $course->id),
                        'lastmod' => optional($course->updated_at)->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'weekly',
                        'priority' => '0.6',
                    ];
                });

            // Video qo'llanmalar (faqat nashr qilingan)
            Guide::query()
                ->select(['slug', 'updated_at'])
                ->where('is_published', true)
                ->get()
                ->each(function (Guide $guide) use (&$urls) {
                    $urls[] = [
                        'loc' => route('guides.show', $guide->slug),
                        'lastmod' => optional($guide->updated_at)->toAtomString() ?? now()->toAtomString(),
                        'changefreq' => 'monthly',
                        'priority' => '0.6',
                    ];
                });

            return $urls;
        });

        $content = view('sitemap', compact('urls'))->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    /**
     * robots.txt — qidiruv tizimlariga sitemap manzilini ko'rsatadi
     * va admin/profil sahifalarini indekslashdan chiqaradi.
     */
    public function robots(): Response
    {
        $lines = [
            'User-agent: *',
            'Allow: /',
            'Disallow: /admin',
            'Disallow: /dashboard',
            'Disallow: /profile',
            'Disallow: /login',
            'Disallow: /register',
            'Disallow: /exam-session',
            'Disallow: /lang/',
            'Disallow: /cron/',
            'Disallow: /telegram/',
            '',
            'Sitemap: '.url('sitemap.xml'),
            '',
        ];

        return response(implode("\n", $lines), 200)
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }
}

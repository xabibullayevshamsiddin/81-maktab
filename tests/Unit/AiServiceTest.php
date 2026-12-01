<?php

namespace Tests\Unit;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Post;
use App\Models\Result;
use App\Models\SiteAnnouncement;
use App\Models\Teacher;
use App\Models\User;
use App\Services\Ai\AiService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AiServiceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.groq.key' => 'test-groq-key',
            'services.groq.model' => 'llama-3.3-70b-versatile',
            'services.gemini.key' => '',
            'services.gemini.model' => 'gemini-2.0-flash',
        ]);
    }

    public function test_ai_knowledges_table_is_dropped_and_not_present(): void
    {
        $this->assertFalse(Schema::hasTable('ai_knowledges'));
    }

    public function test_newly_created_post_is_immediately_indexed_into_external_ai_prompt(): void
    {
        $capturedPrompts = [];

        Http::fake(function (Request $request) use (&$capturedPrompts) {
            $capturedPrompts[] = (string) data_get($request->data(), 'messages.0.content', '');

            return Http::response([
                'choices' => [
                    ['message' => ['content' => '**Yangi yangilik** joylandi!']],
                ],
            ], 200);
        });

        $service = new AiService();
        $user = User::factory()->create(['grade' => '9-A']);

        $fingerprintBefore = $service->siteFingerprint($user);

        $category = Category::query()->create(['name' => 'Olimpiada']);
        Post::query()->create([
            'title' => 'Robototexnika olimpiadasi g\'oliblari aniqlandi',
            'slug' => 'robototexnika-olimpiadasi-goliblari',
            'category_id' => $category->id,
            'short_content' => 'Maktabimiz jamoasi shahar bosqichida g\'olib bo\'ldi.',
            'content' => '<p>9-A sinf o\'quvchilari 1-o\'rinni egallab oltin medal oldi.</p>',
            'image' => 'posts/test.jpg',
        ]);

        $fingerprintAfter = $service->siteFingerprint($user);
        $this->assertNotSame($fingerprintBefore, $fingerprintAfter);

        $response = $service->generateResponse('Saytga qanaqa yangilik qo\'shildi?', $user);

        $this->assertTrue($response['success']);
        $this->assertSame('groq', $response['source']);
        $this->assertNotEmpty($capturedPrompts);
        $this->assertStringContainsString('Robototexnika olimpiadasi g\'oliblari aniqlandi', $capturedPrompts[0]);
        $this->assertStringContainsString('/post/robototexnika-olimpiadasi-goliblari', $capturedPrompts[0]);
        $this->assertStringContainsString('9-A sinf o\'quvchilari 1-o\'rinni egallab oltin medal oldi.', $capturedPrompts[0]);
    }

    public function test_deep_search_indexes_full_body_of_older_matching_posts(): void
    {
        $capturedPrompt = '';

        Http::fake(function (Request $request) use (&$capturedPrompt) {
            $capturedPrompt = (string) data_get($request->data(), 'messages.0.content', '');

            return Http::response([
                'choices' => [
                    ['message' => ['content' => '7-B sinf chempion bo\'lgan.']],
                ],
            ], 200);
        });

        $category = Category::query()->create(['name' => 'Sport']);

        Post::query()->create([
            'title' => 'Bahorgi shaxmat turniri yakunlari',
            'slug' => 'bahorgi-shaxmat-turniri',
            'category_id' => $category->id,
            'short_content' => 'Maktab shaxmat musobaqasi.',
            'content' => 'Final bahsida 7-B sinf jamoasi mutlaq chempionlikni qo\'lga kiritdi.',
            'image' => 'posts/chess.jpg',
            'created_at' => now()->subMonths(3),
        ]);

        for ($i = 1; $i <= 16; $i++) {
            Post::query()->create([
                'title' => "Keyingi xabar #{$i}",
                'slug' => "keyingi-xabar-{$i}",
                'category_id' => $category->id,
                'short_content' => 'Oddiy kundalik xabar',
                'content' => 'Tafsilotlar matni',
                'image' => 'posts/news.jpg',
                'created_at' => now()->subMinutes(20 - $i),
            ]);
        }

        $service = new AiService();
        $result = $service->generateResponse('Shaxmat turnirida qaysi sinf chempion bo\'lgan?');

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('MAXSUS TOPILMA', $capturedPrompt);
        $this->assertStringContainsString('Final bahsida 7-B sinf jamoasi mutlaq chempionlikni qo\'lga kiritdi.', $capturedPrompt);
    }

    public function test_teachers_courses_exams_calendar_announcements_and_user_results_are_indexed(): void
    {
        $capturedPrompt = '';

        Http::fake(function (Request $request) use (&$capturedPrompt) {
            $capturedPrompt = (string) data_get($request->data(), 'messages.0.content', '');

            return Http::response([
                'choices' => [
                    ['message' => ['content' => 'Ma\'lumotlar tayyor.']],
                ],
            ], 200);
        });

        $user = User::factory()->create([
            'name' => 'Azizbek Karimov',
            'grade' => '10-B',
        ]);

        $teacher = Teacher::query()->create([
            'full_name' => 'Ergasheva Malika',
            'slug' => 'ergasheva-malika',
            'subject' => 'Fizika',
            'toifa' => 'Oliy toifa',
            'experience_years' => 14,
            'is_active' => true,
        ]);

        Course::query()->create([
            'teacher_id' => $teacher->id,
            'created_by' => $user->id,
            'title' => 'Olimpiada Fizika Kursi',
            'price' => '200 000 so\'m',
            'duration' => '3 oy',
            'description' => 'Chuqurlashtirilgan masala yechish darslari',
            'start_date' => now()->addDays(7)->toDateString(),
            'status' => Course::STATUS_PUBLISHED,
        ]);

        $exam = Exam::query()->create([
            'title' => 'Fizika choraklik test',
            'duration_minutes' => 45,
            'total_points' => 100,
            'passing_points' => 60,
            'is_active' => true,
            'created_by' => $user->id,
        ]);

        Result::query()->create([
            'exam_id' => $exam->id,
            'user_id' => $user->id,
            'user_grade' => '10-B',
            'points_earned' => 88,
            'points_max' => 100,
            'passed' => true,
            'total_questions' => 20,
            'started_at' => now()->subHour(),
            'submitted_at' => now()->subMinutes(20),
            'status' => 'submitted',
        ]);

        CalendarEvent::query()->create([
            'title' => 'Ochiq eshiklar kuni',
            'body' => 'Barcha ota-onalar taklif etiladi',
            'event_date' => now()->addDays(3)->toDateString(),
            'time_note' => '10:00',
        ]);

        SiteAnnouncement::query()->create([
            'admin_id' => $user->id,
            'message' => 'Shanba kuni maktabda fan olimpiadasi bo\'lib o\'tadi!',
            'is_active' => true,
        ]);

        $service = new AiService();
        $result = $service->generateResponse('Maktabdagi kurslar, tadbirlar va mening imtihon natijam haqida ayt', $user);

        $this->assertTrue($result['success']);
        $this->assertStringContainsString('Ergasheva Malika', $capturedPrompt);
        $this->assertStringContainsString('Olimpiada Fizika Kursi', $capturedPrompt);
        $this->assertStringContainsString('Fizika choraklik test', $capturedPrompt);
        $this->assertStringContainsString('88 / 100 ball', $capturedPrompt);
        $this->assertStringContainsString('Ochiq eshiklar kuni', $capturedPrompt);
        $this->assertStringContainsString('Shanba kuni maktabda fan olimpiadasi bo\'lib o\'tadi!', $capturedPrompt);
    }

    public function test_groq_rate_limit_automatically_falls_back_to_secondary_groq_model(): void
    {
        Http::fake([
            'api.groq.com/*' => Http::sequence()
                ->push(['error' => ['message' => 'Rate limit reached']], 429)
                ->push([
                    'choices' => [
                        ['message' => ['content' => 'Zaxira model orqali javob berildi.']],
                    ],
                ], 200),
        ]);

        $service = new AiService();
        $result = $service->generateResponse('Maktab manzili qayerda?');

        $this->assertTrue($result['success']);
        $this->assertSame('groq_fallback', $result['source']);
        $this->assertSame('Zaxira model orqali javob berildi.', $result['text']);
    }

    public function test_gemini_fallback_is_used_when_groq_is_unconfigured_or_down(): void
    {
        config([
            'services.groq.key' => '',
            'services.gemini.key' => 'test-gemini-key',
        ]);

        Http::fake([
            'generativelanguage.googleapis.com/*' => Http::response([
                'candidates' => [
                    [
                        'content' => [
                            'parts' => [
                                ['text' => 'Gemini orqali aniq javob.'],
                            ],
                        ],
                    ],
                ],
            ], 200),
        ]);

        $service = new AiService();
        $result = $service->generateResponse('81-maktab direktori kim?');

        $this->assertTrue($result['success']);
        $this->assertSame('gemini', $result['source']);
        $this->assertSame('Gemini orqali aniq javob.', $result['text']);
    }

    public function test_returns_error_and_never_uses_local_ai_when_external_providers_fail(): void
    {
        config([
            'services.groq.key' => '',
            'services.gemini.key' => '',
        ]);

        $service = new AiService();
        $result = $service->generateResponse('Maktab direktori kim?');

        $this->assertFalse($result['success']);
        $this->assertArrayHasKey('error', $result);
    }
}

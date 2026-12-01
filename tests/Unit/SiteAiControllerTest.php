<?php

namespace Tests\Unit;

use App\Http\Controllers\SiteAiController;
use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\Ai\AiService;
use App\Services\Ai\ConversationHistoryStore;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SiteAiControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_support_wizard_interrupts_for_new_question_during_issue_type_step(): void
    {
        $controller = new SiteAiController(new AiService(), new ConversationHistoryStore());

        $result = $this->invokePrivate($controller, 'shouldInterruptSupportWizard', [
            'Bugun qanday darslar bor?',
            ['step' => 'issue_type'],
        ]);

        $this->assertTrue($result);
    }

    public function test_support_wizard_keeps_valid_issue_type_answer(): void
    {
        $controller = new SiteAiController(new AiService(), new ConversationHistoryStore());

        $result = $this->invokePrivate($controller, 'shouldInterruptSupportWizard', [
            'Texnik xato',
            ['step' => 'issue_type'],
        ]);

        $this->assertFalse($result);
    }

    public function test_support_wizard_interrupts_for_general_question_during_details_step(): void
    {
        $controller = new SiteAiController(new AiService(), new ConversationHistoryStore());

        $result = $this->invokePrivate($controller, 'shouldInterruptSupportWizard', [
            'Natijamni qayerdan ko\'raman?',
            ['step' => 'details'],
        ]);

        $this->assertTrue($result);
    }

    public function test_decorate_ai_text_preserves_markdown_links_and_wraps_bare_urls(): void
    {
        $controller = new SiteAiController(new AiService(), new ConversationHistoryStore());

        $formatted = $this->invokePrivate($controller, 'decorateAiText', [
            "Yangilik: [Batafsil o'qish](https://81-school.elitemc.uz/post/navroz) va kurslar: https://81-school.elitemc.uz/courses.",
            'Yangiliklar bormi?',
        ]);

        $this->assertSame(
            "Yangilik: [Batafsil o'qish](https://81-school.elitemc.uz/post/navroz) va kurslar: [https://81-school.elitemc.uz/courses](https://81-school.elitemc.uz/courses).",
            $formatted
        );
    }

    public function test_cached_ai_answer_is_invalidated_immediately_when_new_post_is_published(): void
    {
        SiteSetting::set('ai_chat_enabled', '1');
        config([
            'services.groq.key' => 'test-groq-key',
            'services.groq.model' => 'llama-3.3-70b-versatile',
        ]);

        Http::fake([
            'api.groq.com/*' => Http::sequence()
                ->push([
                    'choices' => [
                        ['message' => ['content' => 'Hozircha saytda yangiliklar yo\'q.']],
                    ],
                ], 200)
                ->push([
                    'choices' => [
                        ['message' => ['content' => 'Yangi post: **Navro\'z bayrami** qo\'shildi!']],
                    ],
                ], 200),
        ]);

        $user = User::factory()->create(['is_active' => true]);

        $first = $this->actingAs($user)->postJson(route('ai.chat'), [
            'message' => 'Oxirgi yangilik nima?',
        ]);
        $first->assertOk()->assertJsonPath('text', 'Hozircha saytda yangiliklar yo\'q.');

        // Immediately add a news post — cache must auto-invalidate without manual clearing!
        $category = Category::query()->create(['name' => 'Tadbirlar']);
        Post::query()->create([
            'title' => 'Navro\'z bayrami',
            'slug' => 'navroz-bayrami',
            'category_id' => $category->id,
            'short_content' => 'Bayram tadbiri bo\'lib o\'tdi.',
            'content' => 'Barcha sinflar faol ishtirok etdi.',
            'image' => 'posts/navroz.jpg',
        ]);

        $second = $this->actingAs($user)->postJson(route('ai.chat'), [
            'message' => 'Oxirgi yangilik nima?',
        ]);
        $second->assertOk()->assertJsonPath('text', 'Yangi post: **Navro\'z bayrami** qo\'shildi!');
    }

    private function invokePrivate(SiteAiController $controller, string $method, array $arguments = []): mixed
    {
        $caller = \Closure::bind(
            fn (string $targetMethod, array $targetArguments) => $this->{$targetMethod}(...$targetArguments),
            $controller,
            SiteAiController::class
        );

        return $caller($method, $arguments);
    }
}

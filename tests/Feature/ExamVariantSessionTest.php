<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Option;
use App\Models\Question;
use App\Models\Result;
use App\Models\Role;
use App\Models\User;
use App\Services\Exams\ExamAttemptPlanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExamVariantSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_get_balanced_variants_and_shuffled_options_and_grading_stays_correct(): void
    {
        $exam = $this->examWithVariants([1, 2], questionsPerVariant: 3, points: 2);
        $this->assertTrue($exam->fresh()->is_active);

        $first = $this->student();
        $second = $this->student();

        $this->actingAs($first)->post(route('exam.start', $exam))->assertRedirect();
        $this->actingAs($second)->post(route('exam.start', $exam))->assertRedirect();

        $resultA = Result::query()->where('user_id', $first->id)->firstOrFail();
        $resultB = Result::query()->where('user_id', $second->id)->firstOrFail();

        // Ikki o'quvchiga ikki xil variant tushadi (teng taqsimlash).
        $this->assertEqualsCanonicalizing([1, 2], [$resultA->variant, $resultB->variant]);

        foreach ([$resultA, $resultB] as $result) {
            $questionIds = $result->question_order_json;
            $this->assertCount(3, $questionIds);
            $expected = $exam->questions()->where('variant', $result->variant)->pluck('id')->all();
            $this->assertEqualsCanonicalizing($expected, $questionIds, 'Faqat o‘z variantidagi savollar');

            foreach ($questionIds as $questionId) {
                $order = $result->option_order_json[(string) $questionId];
                $this->assertEqualsCanonicalizing(
                    Option::query()->where('question_id', $questionId)->pluck('id')->all(),
                    $order
                );
            }
        }

        // Sessiya sahifasi: javoblar saqlangan tartibda, harflar pozitsiya bo'yicha (A, B, C, D).
        $questionId = $resultA->question_order_json[0];
        $orderedIds = $resultA->option_order_json[(string) $questionId];
        $bodies = Option::query()->whereIn('id', $orderedIds)->pluck('body', 'id');
        $response = $this->actingAs($first)->get(route('exam.session', $resultA))->assertOk();
        $response->assertSeeInOrder(array_map(fn ($id) => $bodies[$id], $orderedIds));

        // To'g'ri javoblar (option_id bo'yicha) — aralashtirilgan bo'lsa ham to'liq ball.
        foreach ($resultA->question_order_json as $id) {
            $correct = Option::query()->where('question_id', $id)->where('is_correct', true)->value('id');
            $this->actingAs($first)->postJson(route('exam.answer', $resultA), ['question_id' => $id, 'option_id' => $correct])->assertOk();
        }
        $this->actingAs($first)->post(route('exam.submit', $resultA));

        $resultA->refresh();
        $this->assertSame(3, (int) $resultA->score);
        $this->assertSame(6, (int) $resultA->points_earned);
        $this->assertTrue((bool) $resultA->passed);

        // Boshqa variant savoliga javob berib bo'lmaydi.
        $foreign = $exam->questions()->where('variant', $resultA->variant)->value('id');
        $this->actingAs($second)->postJson(route('exam.answer', $resultB), [
            'question_id' => $foreign,
            'option_id' => Option::query()->where('question_id', $foreign)->value('id'),
        ])->assertForbidden();

        // Noto'g'ri javoblar — 0 ball.
        foreach ($resultB->question_order_json as $id) {
            $wrong = Option::query()->where('question_id', $id)->where('is_correct', false)->value('id');
            $this->actingAs($second)->postJson(route('exam.answer', $resultB), ['question_id' => $id, 'option_id' => $wrong])->assertOk();
        }
        $this->actingAs($second)->post(route('exam.submit', $resultB));
        $this->assertSame(0, (int) $resultB->fresh()->points_earned);
    }

    public function test_shared_questions_go_to_every_variant(): void
    {
        $exam = $this->examWithVariants([1, 2], questionsPerVariant: 2, points: 2, required: 3);
        $shared = $this->question($exam, null, 2, 'Umumiy savol');
        $exam->syncActiveFromQuestions();
        $this->assertTrue($exam->fresh()->is_active);

        $plan = app(ExamAttemptPlanner::class)->plan($exam->fresh());
        $this->assertContains($shared->id, $plan['question_ids']);
        $this->assertCount(3, $plan['question_ids']);
    }

    public function test_exam_is_inactive_until_every_variant_is_complete(): void
    {
        $exam = $this->examWithVariants([1], questionsPerVariant: 3, points: 2);
        $this->assertTrue($exam->fresh()->is_active);

        // 2-variant yarim — imtihon faol emas.
        $this->question($exam, 2, 2, 'Yarim variant');
        $exam->syncActiveFromQuestions();
        $this->assertFalse($exam->fresh()->is_active);
        $this->assertSame('1 / 3 · 2 variant', $exam->fresh()->questionsProgressLabel());
    }

    public function test_without_shuffle_options_keep_label_order_and_exam_without_variants_works(): void
    {
        $owner = $this->teacher();
        $exam = Exam::query()->create([
            'title' => 'Oddiy test', 'duration_minutes' => 30, 'required_questions' => 2, 'total_points' => 2,
            'passing_points' => 1, 'allowed_grades' => [], 'is_active' => false, 'created_by' => $owner->id,
            'shuffle_options' => false, 'shuffle_questions' => false,
        ]);
        $q1 = $this->question($exam, null, 1, 'Birinchi');
        $q2 = $this->question($exam, null, 1, 'Ikkinchi');
        $exam->syncActiveFromQuestions();

        $plan = app(ExamAttemptPlanner::class)->plan($exam->fresh());
        $this->assertNull($plan['variant']);
        $this->assertSame([$q1->id, $q2->id], $plan['question_ids']);
        $this->assertSame($q1->options()->orderBy('label')->pluck('id')->all(), $plan['option_order'][(string) $q1->id]);
    }

    public function test_manual_question_budget_is_checked_per_variant(): void
    {
        $exam = $this->examWithVariants([1, 2], questionsPerVariant: 2, points: 3, required: 3, total: 9);
        $teacher = User::query()->findOrFail($exam->created_by);

        $payload = [
            'question_type' => 'multiple_choice',
            'body' => 'Yangi savol',
            'points' => 3,
            'correct_label' => 'A',
            'options' => ['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd'],
        ];

        // 1-variantga 3 ball — sig'adi (6 + 3 = 9).
        $this->actingAs($teacher)->post(route('profile.exams.questions.store', $exam), $payload + ['variant' => 1])
            ->assertSessionHasNoErrors();
        $this->assertSame(3, $exam->questions()->where('variant', 1)->count());

        // 1-variant to'ldi — yana qo'shib bo'lmaydi.
        $this->actingAs($teacher)->post(route('profile.exams.questions.store', $exam), $payload + ['variant' => 1])
            ->assertSessionHasErrors('variant');

        // Umumiy savol 1-variantni oshirib yuboradi.
        $this->actingAs($teacher)->post(route('profile.exams.questions.store', $exam), $payload)
            ->assertSessionHasErrors('variant');

        $this->actingAs($teacher)->post(route('profile.exams.questions.store', $exam), $payload + ['variant' => 2])
            ->assertSessionHasNoErrors();
        $this->assertTrue($exam->fresh()->is_active);
    }

    private function examWithVariants(array $variants, int $questionsPerVariant, int $points, ?int $required = null, ?int $total = null): Exam
    {
        $owner = $this->teacher();
        $exam = Exam::query()->create([
            'title' => 'CHSB variantli',
            'duration_minutes' => 30,
            'required_questions' => $required ?? $questionsPerVariant,
            'total_points' => $total ?? ($questionsPerVariant * $points + ($required !== null ? ($required - $questionsPerVariant) * $points : 0)),
            'passing_points' => 1,
            'allowed_grades' => [],
            'is_active' => false,
            'created_by' => $owner->id,
            'shuffle_questions' => true,
            'shuffle_options' => true,
            'security_enabled' => false,
        ]);

        foreach ($variants as $variant) {
            for ($i = 1; $i <= $questionsPerVariant; $i++) {
                $this->question($exam, $variant, $points, "V{$variant} savol {$i}");
            }
        }
        $exam->syncActiveFromQuestions();

        return $exam;
    }

    private function question(Exam $exam, ?int $variant, int $points, string $body): Question
    {
        $question = Question::query()->create([
            'exam_id' => $exam->id,
            'variant' => $variant,
            'body' => $body,
            'sort_order' => (int) $exam->questions()->max('sort_order') + 1,
            'points' => $points,
            'question_type' => Question::TYPE_MCQ,
        ]);
        foreach (['A', 'B', 'C', 'D'] as $index => $label) {
            Option::query()->create([
                'question_id' => $question->id,
                'label' => $label,
                'body' => "{$body} — javob {$label}",
                'is_correct' => $index === 2,
            ]);
        }

        return $question;
    }

    private function student(): User
    {
        return User::factory()->create(['role_id' => $this->role(User::ROLE_USER), 'grade' => '9-A']);
    }

    private function teacher(): User
    {
        return User::factory()->create(['role_id' => $this->role(User::ROLE_TEACHER)]);
    }

    private function role(string $name): int
    {
        return Role::query()->firstOrCreate(
            ['name' => $name],
            ['label' => User::ROLES[$name] ?? $name, 'level' => User::ROLE_HIERARCHY[$name] ?? 1, 'is_system' => true]
        )->id;
    }
}

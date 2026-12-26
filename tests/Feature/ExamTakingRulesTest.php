<?php

namespace Tests\Feature;

use App\Models\Answer;
use App\Models\Exam;
use App\Models\Option;
use App\Models\Question;
use App\Models\Result;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class ExamTakingRulesTest extends TestCase
{
    use MakesUsers;
    use RefreshDatabase;

    public function test_only_allowed_students_can_start(): void
    {
        $exam = $this->exam(['allowed_grades' => ['9-A']]);

        $this->get(route('exam.start.page', $exam))->assertRedirect(route('login'));

        $this->assertCannotStart($exam, $this->student('8-A'));
        $this->assertCannotStart($exam, $this->student('9-A', ['is_parent' => true]));

        $student = $this->student('9-A');
        $this->actingAs($student)->get(route('exam.start.page', $exam))->assertOk();
        $result = $this->start($exam, $student);
        $this->assertSame('started', $result->status);

        // Qayta "Boshlash" yangi urinish ochmaydi.
        $this->actingAs($student)->post(route('exam.start', $exam))->assertRedirect(route('exam.session', $result));
        $this->assertSame(1, Result::query()->count());
    }

    public function test_exam_cannot_start_when_inactive_early_or_full(): void
    {
        $student = $this->student();

        $inactive = $this->exam();
        $inactive->forceFill(['is_active' => false])->saveQuietly();
        $this->actingAs($student)->post(route('exam.start', $inactive))->assertNotFound();

        $this->assertCannotStart($this->exam(['available_from' => now()->addDay()]), $student);

        $full = $this->exam(['max_participants' => 1]);
        $this->start($full, $this->student());
        $this->assertCannotStart($full, $student);
    }

    public function test_time_limit_keeps_saved_answers_and_refuses_new_ones(): void
    {
        $exam = $this->exam(['duration_minutes' => 30]);
        $student = $this->student();
        $result = $this->start($exam, $student);
        [$first, $second] = $exam->questions()->orderBy('id')->get()->all();

        $this->answer($student, $result, $first, true)->assertOk();
        $this->travel(31)->minutes();
        $this->answer($student, $result, $second, true)->assertStatus(422);

        $result->refresh();
        $this->assertSame('expired', $result->status);
        $this->assertSame(5, (int) $result->points_earned);
        $this->assertSame(1, $result->answers()->count());
    }

    public function test_answer_can_be_changed_until_submit_but_not_after(): void
    {
        $exam = $this->exam();
        $student = $this->student();
        $result = $this->start($exam, $student);
        [$first, $second] = $exam->questions()->orderBy('id')->get()->all();

        $this->answer($student, $result, $first, true)->assertOk();
        $this->answer($student, $result, $first, false)->assertOk();
        $this->answer($student, $result, $second, true)->assertOk();
        $this->actingAs($student)->post(route('exam.submit', $result))->assertRedirect(route('exam.result.show', $result));

        $result->refresh();
        $this->assertSame(1, (int) $result->score);
        $this->assertSame(5, (int) $result->points_earned);
        $this->assertFalse($result->passed);

        $this->answer($student, $result, $first, true)->assertStatus(422);
        $this->assertSame(5, (int) $result->fresh()->points_earned);

        // Boshqa savolning javob variantini yuborib bo'lmaydi.
        $other = $this->start($exam, $another = $this->student());
        $this->actingAs($another)->postJson(route('exam.answer', $other), [
            'question_id' => $first->id,
            'option_id' => $second->options()->value('id'),
        ])->assertNotFound();
    }

    public function test_fifth_violation_disqualifies_and_grading_cannot_restore_points(): void
    {
        $exam = $this->exam();
        $essay = $this->essay($exam);
        $student = $this->student();
        $result = $this->start($exam, $student);
        $this->answer($student, $result, $exam->questions()->orderBy('id')->first(), true)->assertOk();
        $this->write($student, $result, $essay)->assertOk();

        for ($i = 1; $i <= 4; $i++) {
            $this->actingAs($student)->postJson(route('exam.violation', $result))->assertJson(['disqualified' => false, 'count' => $i]);
        }
        $this->actingAs($student)->postJson(route('exam.violation', $result))->assertJson(['disqualified' => true, 'count' => 5]);
        $this->assertDisqualified($result);

        $this->actingAs(User::query()->findOrFail($exam->created_by))
            ->post(route('profile.exams.grade', [$result, $result->answers()->where('question_id', $essay->id)->first()]), ['is_correct' => 1]);
        $this->assertDisqualified($result);
    }

    public function test_written_answer_waits_for_the_teacher_and_only_the_owner_can_grade(): void
    {
        $exam = $this->exam();
        $essay = $this->essay($exam);
        $student = $this->student();
        $result = $this->start($exam, $student);
        $this->answer($student, $result, $exam->questions()->orderBy('id')->first(), true)->assertOk();
        $this->write($student, $result, $essay)->assertOk();
        $this->actingAs($student)->post(route('exam.submit', $result));

        $this->assertNull($result->refresh()->passed);
        $this->actingAs($student)->get(route('exam.result.show', $result))->assertOk();

        $answer = Answer::query()->where('question_id', $essay->id)->firstOrFail();
        $grade = route('profile.exams.grade', [$result, $answer]);

        $this->actingAs($student)->post($grade, ['is_correct' => 1])->assertForbidden();
        $this->actingAs($this->userAs(User::ROLE_TEACHER))->post($grade, ['is_correct' => 1])->assertForbidden();
        $this->assertNull($answer->fresh()->is_correct_override);

        $this->actingAs(User::query()->findOrFail($exam->created_by))->post($grade, ['is_correct' => 1])->assertSessionHas('success');
        $result->refresh();
        $this->assertSame(10, (int) $result->points_earned);
        $this->assertTrue($result->passed);
    }

    public function test_result_is_private_to_the_student_and_the_exam_owner(): void
    {
        $exam = $this->exam();
        $student = $this->student();
        $result = $this->start($exam, $student);

        $stranger = $this->student();
        $this->actingAs($stranger)->get(route('exam.session', $result))->assertForbidden();
        $this->actingAs($stranger)->post(route('exam.submit', $result))->assertForbidden();
        $this->actingAs($stranger)->postJson(route('exam.violation', $result))->assertForbidden();
        $this->assertSame('started', $result->fresh()->status);

        $this->actingAs($student)->post(route('exam.submit', $result));
        $this->actingAs($stranger)->get(route('exam.result.show', $result))->assertForbidden();
        $this->actingAs($this->userAs(User::ROLE_TEACHER))->get(route('profile.exams.results.show', $result))->assertForbidden();
        $this->actingAs(User::query()->findOrFail($exam->created_by))->get(route('profile.exams.results.show', $result))->assertOk();
    }

    public function test_teacher_manages_only_own_exams(): void
    {
        $exam = $this->exam();
        $question = $exam->questions()->first();
        $owner = User::query()->findOrFail($exam->created_by);
        $payload = [
            'title' => 'Yangi nom', 'duration_minutes' => 20, 'required_questions' => 2, 'total_points' => 10,
            'passing_points' => 10, 'allowed_grades' => [school_student_grade_options()[0]],
        ];

        $this->actingAs($this->userAs(User::ROLE_TEACHER));
        $this->get(route('profile.exams.edit', $exam))->assertForbidden();
        $this->put(route('profile.exams.update', $exam), $payload)->assertForbidden();
        $this->delete(route('profile.exams.questions.destroy', [$exam, $question]))->assertForbidden();
        $this->delete(route('profile.exams.destroy', $exam))->assertForbidden();
        $this->get(route('profile.exams.results'))->assertOk()->assertDontSee($exam->title);

        $this->actingAs($owner);
        $this->put(route('profile.exams.update', $exam), $payload)->assertRedirect(route('profile.exams.index'));
        $this->assertSame('Yangi nom', $exam->fresh()->title);
        $this->put(route('profile.exams.update', $exam), ['total_points' => 9, 'passing_points' => 9] + $payload)->assertSessionHasErrors('total_points');

        // Savol kamaysa imtihon o'zi yopiladi.
        $this->delete(route('profile.exams.questions.destroy', [$exam, $question]))->assertSessionHas('success');
        $this->assertFalse($exam->fresh()->is_active);
        $this->delete(route('profile.exams.destroy', $exam))->assertSessionHas('success');
        $this->assertSoftDeleted($exam);
    }

    public function test_admin_sees_exports_and_deletes_results(): void
    {
        $student = $this->student('9-A', ['name' => 'Natija Egasi']);
        $result = $this->start($this->exam(), $student);
        $this->actingAs($student)->post(route('exam.submit', $result));

        $this->actingAs($this->userAs(User::ROLE_ADMIN));
        $this->get(route('admin.exams.results'))->assertOk()->assertSee('Natija Egasi');
        $this->get(route('admin.exams.results.show', $result))->assertOk();
        $this->get(route('admin.exams.results.export'))->assertOk()->assertSee('Natija Egasi')
            ->assertHeader('Content-Type', 'application/vnd.ms-excel; charset=UTF-8');
        $this->delete(route('admin.exams.results.destroy', $result))->assertSessionHas('success');
        $this->assertModelMissing($result);
    }

    private function assertCannotStart(Exam $exam, User $student): void
    {
        $this->actingAs($student)->post(route('exam.start', $exam))
            ->assertRedirect(route('exam.index'))->assertSessionHas('error');
        $this->assertDatabaseMissing('results', ['exam_id' => $exam->id, 'user_id' => $student->id]);
    }

    private function assertDisqualified(Result $result): void
    {
        $result->refresh();
        $this->assertSame(['submitted', 0, false], [$result->status, (int) $result->points_earned, $result->passed]);
    }

    private function start(Exam $exam, User $student): Result
    {
        $this->actingAs($student)->post(route('exam.start', $exam));

        return Result::query()->where('exam_id', $exam->id)->where('user_id', $student->id)->firstOrFail();
    }

    private function answer(User $student, Result $result, Question $question, bool $correct)
    {
        return $this->actingAs($student)->postJson(route('exam.answer', $result), [
            'question_id' => $question->id,
            'option_id' => $question->options()->where('is_correct', $correct)->value('id'),
        ]);
    }

    private function write(User $student, Result $result, Question $essay)
    {
        return $this->actingAs($student)->postJson(route('exam.answer', $result), [
            'question_id' => $essay->id, 'text_answer' => 'Mening yozma javobim',
        ]);
    }

    /** 2 ta test savoli, har biri 5 ball, o'tish uchun 10 ball. */
    private function exam(array $attributes = []): Exam
    {
        $exam = Exam::query()->create($attributes + [
            'title' => 'Matematika nazorati', 'duration_minutes' => 30, 'required_questions' => 2, 'total_points' => 10,
            'passing_points' => 10, 'allowed_grades' => [], 'created_by' => $this->userAs(User::ROLE_TEACHER)->id,
        ]);
        foreach ([1, 2] as $order) {
            $question = $this->question($exam, Question::TYPE_MCQ, $order);
            foreach (['A', 'B', 'C', 'D'] as $label) {
                Option::query()->create([
                    'question_id' => $question->id, 'label' => $label, 'body' => "Javob {$label}", 'is_correct' => $label === 'B',
                ]);
            }
        }
        $exam->forceFill(['is_active' => true])->saveQuietly();

        return $exam;
    }

    /** Test savollaridan birini yozma savolga almashtiradi. */
    private function essay(Exam $exam): Question
    {
        $exam->questions()->orderByDesc('id')->first()->delete();

        return $this->question($exam, Question::TYPE_TEXT, 2);
    }

    private function question(Exam $exam, string $type, int $order): Question
    {
        return Question::query()->create([
            'exam_id' => $exam->id, 'body' => "Savol {$order}", 'sort_order' => $order, 'points' => 5, 'question_type' => $type,
        ]);
    }

    private function student(string $grade = '9-A', array $attributes = []): User
    {
        return $this->userAs(User::ROLE_USER, $attributes + ['grade' => $grade]);
    }
}

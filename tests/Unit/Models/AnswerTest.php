<?php

namespace Tests\Unit\Models;

use App\Models\Answer;
use App\Models\Exam;
use App\Models\Question;
use App\Models\Result;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AnswerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (Role::DEFAULT_ROLES as $role) {
            if (!Role::query()->where("name", $role["name"])->exists()) {
                Role::query()->create($role);
            }
        }
    }

    private function createUser(string $prefix): User
    {
        return User::query()->create([
            "name" => "U",
            "email" => $prefix . "-" . uniqid() . "@test.com",
            "password" => bcrypt("pw"),
            "role_id" => Role::idByName(Role::NAME_USER),
            "is_active" => true,
        ]);
    }

    private function createExam(): Exam
    {
        return Exam::query()->create([
            "title" => "Test Exam",
            "duration_minutes" => 60,
            "required_questions" => 1,
            "total_points" => 10,
            "passing_points" => 5,
        ]);
    }

    public function test_can_be_created(): void
    {
        $user = $this->createUser("ans");
        $exam = $this->createExam();

        $question = $exam->questions()->create([
            "body" => "Q?",
            "points" => 10,
            "question_type" => Question::TYPE_MCQ,
        ]);

        $option = $question->options()->create([
            "label" => "A",
            "body" => "Variant A",
            "is_correct" => true,
        ]);

        $result = Result::query()->create([
            "exam_id" => $exam->id,
            "user_id" => $user->id,
        ]);

        Answer::query()->create([
            "result_id" => $result->id,
            "question_id" => $question->id,
            "option_id" => $option->id,
        ]);

        $this->assertDatabaseHas("answers", ["result_id" => $result->id]);
    }

    public function test_belongs_to_result_and_question(): void
    {
        $user = $this->createUser("a2");
        $exam = $this->createExam();
        $question = $exam->questions()->create([
            "body" => "Q2?",
            "points" => 5,
            "question_type" => Question::TYPE_MCQ,
        ]);
        $result = Result::query()->create(["exam_id" => $exam->id, "user_id" => $user->id]);

        $answer = Answer::query()->create([
            "result_id" => $result->id,
            "question_id" => $question->id,
        ]);

        $this->assertInstanceOf(Result::class, $answer->result);
        $this->assertInstanceOf(Question::class, $answer->question);
    }

    public function test_text_answer(): void
    {
        $user = $this->createUser("a3");
        $exam = $this->createExam();
        $question = $exam->questions()->create([
            "body" => "Essay?",
            "points" => 20,
            "question_type" => Question::TYPE_TEXT,
        ]);
        $result = Result::query()->create(["exam_id" => $exam->id, "user_id" => $user->id]);

        $answer = Answer::query()->create([
            "result_id" => $result->id,
            "question_id" => $question->id,
            "text_answer" => "This is my essay answer.",
        ]);

        $this->assertSame("This is my essay answer.", $answer->text_answer);
    }
}

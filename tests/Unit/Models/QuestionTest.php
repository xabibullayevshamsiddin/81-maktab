<?php

namespace Tests\Unit\Models;

use App\Models\Exam;
use App\Models\Question;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QuestionTest extends TestCase
{
    use RefreshDatabase;

    private function createExam(string $title): Exam
    {
        return Exam::query()->create([
            "title" => $title,
            "duration_minutes" => 45,
            "required_questions" => 1,
            "total_points" => 10,
            "passing_points" => 5,
        ]);
    }

    public function test_can_be_created(): void
    {
        $exam = $this->createExam("Q Exam");
        $exam->questions()->create([
            "body" => "What is 2+2?",
            "points" => 5,
            "question_type" => Question::TYPE_MCQ,
        ]);

        $this->assertDatabaseHas("questions", ["body" => "What is 2+2?"]);
    }

    public function test_belongs_to_exam(): void
    {
        $exam = $this->createExam("Parent");
        $question = $exam->questions()->create([
            "body" => "Q?",
            "points" => 10,
            "question_type" => Question::TYPE_MCQ,
        ]);

        $this->assertInstanceOf(Exam::class, $question->exam);
    }

    public function test_has_options(): void
    {
        $exam = $this->createExam("Options Test");
        $question = $exam->questions()->create([
            "body" => "Choose?",
            "points" => 5,
            "question_type" => Question::TYPE_MCQ,
        ]);

        $question->options()->createMany([
            ["label" => "A", "body" => "Variant A", "is_correct" => true],
            ["label" => "B", "body" => "Variant B", "is_correct" => false],
            ["label" => "C", "body" => "Variant C", "is_correct" => false],
        ]);

        $this->assertCount(3, $question->fresh()->options);
    }

    public function test_option_fields(): void
    {
        $exam = $this->createExam("Opt");
        $question = $exam->questions()->create([
            "body" => "Pick",
            "points" => 1,
            "question_type" => Question::TYPE_MCQ,
        ]);

        $option = $question->options()->create([
            "label" => "A",
            "body" => "Correct Answer",
            "is_correct" => true,
        ]);

        $this->assertTrue($option->is_correct);
        $this->assertSame("Correct Answer", $option->body);
        $this->assertSame("A", $option->label);
    }

    public function test_image_path(): void
    {
        $exam = $this->createExam("Img");
        $question = $exam->questions()->create([
            "body" => "See image",
            "points" => 2,
            "question_type" => Question::TYPE_MCQ,
            "image_path" => "questions/diagram.png",
        ]);

        $this->assertSame("questions/diagram.png", $question->image_path);
    }

    public function test_text_type_detection(): void
    {
        $exam = $this->createExam("Text type");
        $question = $exam->questions()->create([
            "body" => "Write an essay",
            "points" => 20,
            "question_type" => Question::TYPE_TEXT,
        ]);

        $this->assertTrue($question->isTextType());
        $this->assertFalse($question->isMultipleChoice());
    }
}

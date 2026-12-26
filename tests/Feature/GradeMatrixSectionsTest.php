<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\SchoolClass;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GradeMatrixSectionsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        SchoolClass::query()->firstOrCreate(
            ['grade_number' => 5, 'section' => 'V UT/ДО'],
            ['name' => '5-V UT/ДО', 'is_active' => true, 'sort_order' => 599]
        );
        forget_school_grade_cache();
    }

    public function test_grade_matrix_renders_checkbox_for_multi_word_sections(): void
    {
        $this->assertContains('V UT/ДО', school_grade_sections());

        $html = view('partials.school-grade-matrix', ['selected' => []])->render();

        $this->assertStringContainsString('value="5-V UT/ДО"', $html);
    }

    public function test_selecting_every_student_grade_is_labelled_without_exclusions(): void
    {
        $exam = new Exam(['allowed_grades' => school_grade_options()]);

        $this->assertContains('5-V UT/ДО', $exam->allowedGradeItems());
        $this->assertSame(__('cabinet.exam_labels.all_grades_teachers'), $exam->allowedGradesLabel());
    }
}

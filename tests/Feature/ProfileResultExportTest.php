<?php

namespace Tests\Feature;

use App\Models\Donation;
use App\Models\Exam;
use App\Models\Result;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileResultExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Role::query()->firstOrCreate(
            ['name' => Role::NAME_USER],
            ['label' => 'Foydalanuvchi', 'level' => User::ROLE_HIERARCHY[User::ROLE_USER], 'is_system' => true]
        );
    }

    public function test_user_can_export_only_one_own_result_as_csv(): void
    {
        $user = User::factory()->create([
            'name' => 'Ali Valiyev',
            'donation_rank' => Donation::RANK_SUPPORTER,
        ]);

        $exam = Exam::query()->create([
            'title' => 'Algebra testi',
            'duration_minutes' => 45,
            'required_questions' => 20,
            'total_points' => 50,
            'passing_points' => 30,
            'is_active' => true,
            'available_from' => now()->subDay(),
            'created_by' => $user->id,
        ]);

        $result = Result::query()->create([
            'exam_id' => $exam->id,
            'user_id' => $user->id,
            'user_grade' => '8-A',
            'score' => 18,
            'points_earned' => 45,
            'points_max' => 50,
            'passed' => true,
            'total_questions' => 20,
            'started_at' => now()->subHour(),
            'submitted_at' => now(),
            'status' => 'submitted',
        ]);

        $response = $this->actingAs($user)->get(route('profile.results.single.export', $result));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();

        $this->assertStringContainsString('Algebra testi', $content);
        $this->assertStringContainsString("O'tdi", $content);
        $this->assertStringContainsString('45', $content);
        $this->assertStringStartsWith("\xEF\xBB\xBF№;Imtihon;", $content);
        $this->assertStringNotContainsString('sep=', $content);
        $this->assertStringContainsString(';90%;', $content);
    }

    public function test_formula_like_exam_titles_are_neutralised(): void
    {
        $user = User::factory()->create(['donation_rank' => Donation::RANK_SUPPORTER]);
        $exam = Exam::query()->create([
            'title' => '=HYPERLINK("http://x","y")',
            'duration_minutes' => 10,
            'required_questions' => 1,
            'total_points' => 10,
            'passing_points' => 5,
            'is_active' => true,
            'available_from' => now()->subDay(),
            'created_by' => $user->id,
        ]);
        Result::query()->create([
            'exam_id' => $exam->id, 'user_id' => $user->id, 'score' => 1, 'points_earned' => 10,
            'points_max' => 10, 'passed' => true, 'total_questions' => 1,
            'started_at' => now()->subHour(), 'submitted_at' => now(), 'status' => 'submitted',
        ]);

        $content = $this->actingAs($user)->get(route('profile.results.export'))->streamedContent();

        $this->assertStringContainsString(';"\'=HYPERLINK(', $content);
    }

    public function test_user_cannot_export_another_users_single_result(): void
    {
        $owner = User::factory()->create([
            'donation_rank' => Donation::RANK_SUPPORTER,
        ]);
        $otherUser = User::factory()->create([
            'donation_rank' => Donation::RANK_SUPPORTER,
        ]);

        $exam = Exam::query()->create([
            'title' => 'Geometriya testi',
            'duration_minutes' => 30,
            'required_questions' => 10,
            'total_points' => 20,
            'passing_points' => 10,
            'is_active' => true,
            'available_from' => now()->subDay(),
            'created_by' => $owner->id,
        ]);

        $result = Result::query()->create([
            'exam_id' => $exam->id,
            'user_id' => $owner->id,
            'user_grade' => '7-B',
            'score' => 6,
            'points_earned' => 9,
            'points_max' => 20,
            'passed' => false,
            'total_questions' => 10,
            'started_at' => now()->subHour(),
            'submitted_at' => now(),
            'status' => 'submitted',
        ]);

        $this->actingAs($otherUser)
            ->get(route('profile.results.single.export', $result))
            ->assertNotFound();
    }
}

<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TelegramApprovalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (Role::defaultRoles() as $role) {
            Role::query()->firstOrCreate(['name' => $role['name']], $role);
        }

        config(['telegram.webhook_secret' => 'test-secret', 'telegram.bot_token' => 'test-bot-token']);

        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true, 'result' => true]),
        ]);
    }

    private function webhook(array $callbackQuery)
    {
        return $this->postJson('/telegram/webhook/test-secret', [
            'update_id' => 1,
            'callback_query' => $callbackQuery,
        ]);
    }

    public function test_teacher_can_approve_enrollment_from_telegram(): void
    {
        $teacherUser = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_TEACHER),
            'telegram_chat_id' => 111111,
        ]);
        $teacher = Teacher::query()->create([
            'full_name' => $teacherUser->name,
            'slug' => 'test-teacher',
            'is_active' => true,
        ]);
        $course = Course::query()->create([
            'teacher_id' => $teacher->id,
            'created_by' => $teacherUser->id,
            'title' => 'Matematika',
            'price' => '100 000',
            'duration' => '1 oy',
            'description' => 'Test kursi',
            'start_date' => now()->addWeek()->toDateString(),
            'status' => Course::STATUS_PUBLISHED,
        ]);
        $student = User::factory()->create(['role_id' => Role::idByName(Role::NAME_USER)]);
        $enrollment = CourseEnrollment::query()->create([
            'course_id' => $course->id,
            'user_id' => $student->id,
            'status' => CourseEnrollment::STATUS_PENDING,
            'contact_phone' => '+998901112233',
            'grade' => '9',
            'subject_level' => 'orta',
        ]);

        $this->webhook([
            'id' => 'cb-1',
            'data' => 'approve_enrollment:'.$enrollment->id,
            'message' => ['message_id' => 55, 'chat' => ['id' => 111111]],
        ])->assertOk();

        $this->assertSame(CourseEnrollment::STATUS_APPROVED, $enrollment->fresh()->status);
        $this->assertSame($teacherUser->id, $enrollment->fresh()->reviewed_by);

        Http::assertSent(fn ($request) => str_contains($request->url(), 'answerCallbackQuery'));
        Http::assertSent(fn ($request) => str_contains($request->url(), 'editMessageText'));
    }

    public function test_stranger_cannot_approve_enrollment_from_telegram(): void
    {
        $teacherUser = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_TEACHER),
            'telegram_chat_id' => 111111,
        ]);
        $teacher = Teacher::query()->create([
            'full_name' => $teacherUser->name,
            'slug' => 'test-teacher-2',
            'is_active' => true,
        ]);
        $course = Course::query()->create([
            'teacher_id' => $teacher->id,
            'created_by' => $teacherUser->id,
            'title' => 'Fizika',
            'price' => '100 000',
            'duration' => '1 oy',
            'description' => 'Test kursi',
            'start_date' => now()->addWeek()->toDateString(),
            'status' => Course::STATUS_PUBLISHED,
        ]);
        $student = User::factory()->create(['role_id' => Role::idByName(Role::NAME_USER)]);
        $stranger = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_USER),
            'telegram_chat_id' => 999999,
        ]);
        $enrollment = CourseEnrollment::query()->create([
            'course_id' => $course->id,
            'user_id' => $student->id,
            'status' => CourseEnrollment::STATUS_PENDING,
        ]);

        $this->webhook([
            'id' => 'cb-2',
            'data' => 'approve_enrollment:'.$enrollment->id,
            'message' => ['message_id' => 56, 'chat' => ['id' => $stranger->telegram_chat_id]],
        ])->assertOk();

        $this->assertSame(CourseEnrollment::STATUS_PENDING, $enrollment->fresh()->status);
    }

    public function test_unknown_callback_data_is_answered(): void
    {
        $this->webhook([
            'id' => 'cb-unknown',
            'data' => 'something_else:1',
            'message' => ['message_id' => 58, 'chat' => ['id' => 123123]],
        ])->assertOk();

        Http::assertSent(fn ($request) => str_contains($request->url(), 'answerCallbackQuery'));
    }

    public function test_admin_can_approve_course_open_request_from_telegram(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_ADMIN),
            'telegram_chat_id' => 222222,
        ]);
        $teacherUser = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_TEACHER),
            'course_open_request_pending' => true,
        ]);

        $this->webhook([
            'id' => 'cb-3',
            'data' => 'approve_course_open:'.$teacherUser->id,
            'message' => ['message_id' => 57, 'chat' => ['id' => $admin->telegram_chat_id]],
        ])->assertOk();

        $teacherUser->refresh();
        $this->assertTrue((bool) $teacherUser->course_open_approved);
        $this->assertFalse((bool) $teacherUser->course_open_request_pending);
    }
}

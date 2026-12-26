<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class CourseEnrollmentFlowTest extends TestCase
{
    use MakesUsers;
    use RefreshDatabase;

    private const FORM = ['subject_level' => 'Boshlang‘ich'];

    protected function setUp(): void
    {
        parent::setUp();
        config(['telegram.bot_token' => 'test-bot-token']);
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true, 'result' => ['message_id' => 1]])]);
    }

    public function test_who_can_apply(): void
    {
        $course = $this->course();
        $student = $this->student();
        $this->post(route('courses.enroll', $course), self::FORM)->assertRedirect(route('login'));

        foreach ([$this->student(['is_parent' => true]), $this->student(['phone' => null]), $course->creator] as $refused) {
            $this->actingAs($refused)->post(route('courses.enroll', $course), self::FORM)->assertSessionHas('error');
        }
        $this->actingAs($student)->post(route('courses.enroll', $this->course(['status' => Course::STATUS_DRAFT])), self::FORM)->assertNotFound();
        $this->assertSame(0, CourseEnrollment::query()->count());

        $this->actingAs($student)->post(route('courses.enroll', $course), self::FORM)->assertSessionHas('success');
        $this->post(route('courses.enroll', $course), self::FORM)->assertSessionHas('error');
        $enrollment = CourseEnrollment::query()->sole();
        $this->assertTrue($enrollment->isPending());

        // Rad etilgan o'quvchi qayta ariza bera oladi, lekin yozuv bitta qoladi.
        $enrollment->update(['status' => CourseEnrollment::STATUS_REJECTED]);
        $this->post(route('courses.enroll', $course), self::FORM)->assertSessionHas('success');
        $this->assertTrue(CourseEnrollment::query()->sole()->isPending());
    }

    public function test_only_the_course_owner_decides_and_the_student_gets_a_valid_telegram_message(): void
    {
        $course = $this->course(['title' => 'C++ <boshlovchilar> & algoritm']);
        $student = $this->student(['telegram_chat_id' => 5551]);
        $enrollment = $this->enroll($course, $student);

        $stranger = $this->course()->creator;
        $this->actingAs($stranger)->post(route('teacher.enrollments.approve', $enrollment))->assertForbidden();
        $this->actingAs($stranger)->delete(route('teacher.enrollments.destroy', $enrollment))->assertForbidden();

        $this->actingAs($course->creator)->get(route('teacher.enrollments.index'))->assertOk()->assertSee($student->name);
        $this->post(route('teacher.enrollments.approve', $enrollment))->assertRedirect();
        $this->assertTrue($enrollment->fresh()->isApproved());
        $this->post(route('teacher.enrollments.reject', $enrollment))->assertStatus(422);
        $this->assertCourseTitleEscaped(1);

        $admin = $this->userAs(User::ROLE_ADMIN);
        $second = $this->enroll($course, $this->student(['telegram_chat_id' => 5552]));
        $this->actingAs($admin)->post(route('admin.courses.enrollments.reject', [$course, $second]))->assertSessionHas('success');
        $this->assertTrue($second->fresh()->isRejected());
        $this->actingAs($admin)->post(route('admin.courses.enrollments.approve', [$this->course(), $second]))->assertNotFound();
        $this->assertCourseTitleEscaped(2);
    }

    /** Telegram HTML rejimida «<» belgisi bor xabar umuman yetib bormaydi. */
    private function assertCourseTitleEscaped(int $messages): void
    {
        $texts = Http::recorded()->map(fn ($pair) => (string) ($pair[0]['text'] ?? ''))->filter(fn ($text) => str_contains($text, 'Kursga yozilish'));
        $this->assertCount($messages, $texts);
        $texts->each(fn ($text) => $this->assertStringContainsString('C++ &lt;boshlovchilar&gt; &amp; algoritm', $text));
    }

    private function course(array $attributes = []): Course
    {
        return Course::query()->create($attributes + [
            'created_by' => $this->userAs(User::ROLE_TEACHER, ['phone' => '+99890'.random_int(1000000, 9999999), 'grade' => '9-A'])->id,
            'title' => 'Fizika kursi', 'price' => '100000', 'duration' => '3 oy', 'description' => 'Tavsif',
            'start_date' => now()->addWeek(), 'status' => Course::STATUS_PUBLISHED,
        ]);
    }

    private function enroll(Course $course, User $student): CourseEnrollment
    {
        return CourseEnrollment::query()->create([
            'course_id' => $course->id, 'user_id' => $student->id, 'status' => CourseEnrollment::STATUS_PENDING,
            'contact_phone' => $student->phone, 'grade' => '9-A', 'subject_level' => 'O‘rta',
        ]);
    }

    private function student(array $attributes = []): User
    {
        return $this->userAs(User::ROLE_USER, $attributes + ['phone' => '+99891'.random_int(1000000, 9999999), 'grade' => '9-A']);
    }
}

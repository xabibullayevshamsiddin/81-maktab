<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Role;
use App\Models\User;
use App\Services\TelegramService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseEnrollmentCancelNotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cancel_notification_shows_updated_enrollment_and_free_slots(): void
    {
        foreach (Role::DEFAULT_ROLES as $role) {
            Role::query()->firstOrCreate(['name' => $role['name']], $role);
        }

        $owner = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_TEACHER),
            'telegram_chat_id' => 222222,
        ]);

        $course = Course::query()->create([
            'created_by' => $owner->id,
            'title' => 'Limitli kurs',
            'price' => '0',
            'duration' => '1 oy',
            'description' => 'Test kursi',
            'start_date' => now()->addWeek()->toDateString(),
            'max_enrollments' => 5,
            'status' => Course::STATUS_PUBLISHED,
        ]);

        $students = collect([1, 2])->map(fn () => User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_USER),
        ]));

        foreach ($students as $student) {
            CourseEnrollment::query()->create([
                'course_id' => $course->id,
                'user_id' => $student->id,
                'status' => CourseEnrollment::STATUS_APPROVED,
                'contact_phone' => '+998901112233',
                'grade' => '9',
                'subject_level' => 'orta',
            ]);
        }

        $sentMessages = [];
        $this->mock(TelegramService::class, function ($mock) use (&$sentMessages) {
            $mock->shouldReceive('sendMessage')->andReturnUsing(function ($chatId, $text) use (&$sentMessages) {
                $sentMessages[] = $text;

                return [];
            });
        });

        $this->actingAs($students->first())
            ->delete(route('courses.enroll.cancel', $course))
            ->assertRedirect(route('courses'));

        $this->assertDatabaseMissing('course_enrollments', [
            'course_id' => $course->id,
            'user_id' => $students->first()->id,
        ]);

        $this->assertCount(1, $sentMessages);
        $this->assertStringContainsString('Yozilganlar:</b> 1 / 5 ta', $sentMessages[0]);
        $this->assertStringContainsString("Bo'sh joy:</b> 4 ta", $sentMessages[0]);
        $this->assertStringNotContainsString('Yozilganlar:</b> 2 / 5 ta', $sentMessages[0]);
    }
}

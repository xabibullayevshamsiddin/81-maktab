<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CourseTelegramAnnouncementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (Role::defaultRoles() as $role) {
            Role::query()->firstOrCreate(['name' => $role['name']], $role);
        }

        config(['telegram.bot_token' => '123456:test-token']);

        Http::fake([
            'api.telegram.org/*' => Http::response(['ok' => true, 'result' => true]),
        ]);
    }

    public function test_new_course_announces_to_all_telegram_users_except_author(): void
    {
        $teacher = User::factory()->create([
            'name' => 'Aliyev Vali',
            'role_id' => Role::idByName(Role::NAME_TEACHER),
            'telegram_chat_id' => 111111,
            'course_open_approved' => true,
        ]);
        $student = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_USER),
            'telegram_chat_id' => 222222,
        ]);
        $parent = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_USER),
            'telegram_chat_id' => 333333,
        ]);

        $this->actingAs($teacher->fresh())
            ->post(route('teacher.courses.store'), [
                'title' => 'Matematikadan qo\'shimcha kurs',
                'description' => 'Haftada 3 marta.',
                'price' => '450 000 so\'m',
                'duration' => '2 oy',
                'start_date' => now()->addWeek()->toDateString(),
            ])
            ->assertRedirect(route('courses'));

        $this->assertSame(Course::STATUS_PUBLISHED, Course::query()->firstOrFail()->status);

        Http::assertSent(fn ($request) => (int) $request['chat_id'] === (int) $student->telegram_chat_id
            && str_contains($request['text'], 'Yangi kurs ochildi')
            && str_contains($request['text'], 'Aliyev Vali')
            && str_contains($request['text'], 'Matematikadan'));

        Http::assertSent(fn ($request) => (int) $request['chat_id'] === (int) $parent->telegram_chat_id);

        // Muallifning o'ziga yuborilmaydi
        Http::assertNotSent(fn ($request) => (int) $request['chat_id'] === (int) $teacher->telegram_chat_id);

        $this->assertSame(2, Http::recorded()->count());
    }

    public function test_admin_publishing_draft_course_announces_once(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_ADMIN),
            'telegram_chat_id' => 444444,
        ]);
        $student = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_USER),
            'telegram_chat_id' => 555555,
        ]);
        $course = Course::query()->create([
            'created_by' => $admin->id,
            'title' => 'Fizika kursi',
            'price' => '300 000',
            'duration' => '2 oy',
            'description' => 'Test kursi',
            'start_date' => now()->addWeek()->toDateString(),
            'status' => Course::STATUS_DRAFT,
        ]);

        $this->actingAs($admin->fresh())
            ->put(route('admin.courses.status', $course), ['status' => Course::STATUS_PUBLISHED])
            ->assertRedirect();

        $this->assertSame(Course::STATUS_PUBLISHED, $course->fresh()->status);
        Http::assertSent(fn ($request) => (int) $request['chat_id'] === (int) $student->telegram_chat_id);
        $this->assertSame(1, Http::recorded()->count());
    }

    public function test_republishing_already_published_course_does_not_announce_again(): void
    {
        $admin = User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_ADMIN),
            'telegram_chat_id' => 444444,
        ]);
        User::factory()->create([
            'role_id' => Role::idByName(Role::NAME_USER),
            'telegram_chat_id' => 555555,
        ]);
        $course = Course::query()->create([
            'created_by' => $admin->id,
            'title' => 'Kimyo kursi',
            'price' => '200 000',
            'duration' => '1 oy',
            'description' => 'Test kursi',
            'start_date' => now()->addWeek()->toDateString(),
            'status' => Course::STATUS_PUBLISHED,
        ]);

        $this->actingAs($admin->fresh())
            ->put(route('admin.courses.status', $course), ['status' => Course::STATUS_PUBLISHED])
            ->assertRedirect();

        $this->assertSame(0, Http::recorded()->count());
    }
}

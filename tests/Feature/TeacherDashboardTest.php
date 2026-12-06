<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseEnrollment;
use App\Models\Exam;
use App\Models\Result;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class TeacherDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake();

        foreach ([
            Role::NAME_SUPER_ADMIN => ['Super Admin', User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN]],
            Role::NAME_ADMIN => ['Admin', User::ROLE_HIERARCHY[User::ROLE_ADMIN]],
            Role::NAME_EDITOR => ['Muharrir', User::ROLE_HIERARCHY[User::ROLE_EDITOR]],
            Role::NAME_MODERATOR => ['Moderator', User::ROLE_HIERARCHY[User::ROLE_MODERATOR]],
            Role::NAME_TEACHER => ['O‘qituvchi', User::ROLE_HIERARCHY[User::ROLE_TEACHER]],
            Role::NAME_USER => ['Foydalanuvchi', User::ROLE_HIERARCHY[User::ROLE_USER]],
        ] as $name => [$label, $level]) {
            Role::query()->firstOrCreate(
                ['name' => $name],
                ['label' => $label, 'level' => $level, 'is_system' => true]
            );
        }

        cache()->flush();
    }

    private function makeUser(string $role, array $attrs = []): User
    {
        $roleModel = Role::query()->where('name', $role)->firstOrFail();

        return User::factory()->create(array_merge([
            'role_id' => $roleModel->id,
            'is_active' => true,
            'is_blocked' => false,
        ], $attrs));
    }

    public function test_teacher_sees_all_own_teaching_tools_on_dedicated_dashboard_isolated_from_other_teachers(): void
    {
        $teacher1 = $this->makeUser(Role::NAME_TEACHER, ['name' => 'Dilnoza Ustoz']);
        $teacher2 = $this->makeUser(Role::NAME_TEACHER, ['name' => 'Rustam Ustoz']);
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Akmal Oquvchi', 'grade' => '9-A']);

        $myExam = Exam::query()->create([
            'title' => 'Fizika 9-sinf Testi',
            'duration_minutes' => 45,
            'required_questions' => 10,
            'total_points' => 100,
            'passing_points' => 60,
            'allowed_grades' => ['9-A'],
            'is_active' => true,
            'created_by' => $teacher1->id,
        ]);

        $otherExam = Exam::query()->create([
            'title' => 'Boshqa Ustoz Imtihoni',
            'duration_minutes' => 30,
            'required_questions' => 5,
            'total_points' => 50,
            'passing_points' => 30,
            'allowed_grades' => ['9-A'],
            'is_active' => true,
            'created_by' => $teacher2->id,
        ]);

        Result::query()->create([
            'exam_id' => $myExam->id,
            'user_id' => $student->id,
            'user_grade' => '9-A',
            'score' => 8,
            'points_earned' => 80,
            'points_max' => 100,
            'passed' => true,
            'total_questions' => 10,
            'started_at' => now()->subMinutes(30),
            'submitted_at' => now()->subMinutes(5),
            'status' => 'submitted',
        ]);

        $myCourse = Course::query()->create([
            'created_by' => $teacher1->id,
            'title' => 'Olimpiada Fizika Kursi',
            'price' => 'Bepul',
            'duration' => '3 oy',
            'description' => 'Chuqurlashtirilgan fizika darslari',
            'start_date' => now()->addWeek()->toDateString(),
            'status' => Course::STATUS_PUBLISHED,
        ]);

        $otherCourse = Course::query()->create([
            'created_by' => $teacher2->id,
            'title' => 'Begona Ustoz Kursi',
            'price' => '100 000 so‘m',
            'duration' => '2 oy',
            'description' => 'Boshqa kurs',
            'start_date' => now()->addWeek()->toDateString(),
            'status' => Course::STATUS_PUBLISHED,
        ]);

        CourseEnrollment::query()->create([
            'course_id' => $myCourse->id,
            'user_id' => $student->id,
            'status' => CourseEnrollment::STATUS_PENDING,
            'contact_phone' => '+998901234567',
            'note' => 'Fizika kursiga yozilmoqchiman',
        ]);

        $response = $this->actingAs($teacher1)->get(route('teacher.dashboard'));

        $response->assertOk()
            ->assertSee('Ustoz Ishchi Paneli')
            ->assertSee('Dilnoza Ustoz')
            ->assertSee('Fizika 9-sinf Testi')
            ->assertSee('Olimpiada Fizika Kursi')
            ->assertSee('Akmal Oquvchi')
            ->assertSee('Fizika kursiga yozilmoqchiman')
            ->assertSee('80/100 ball')
            ->assertDontSee('Boshqa Ustoz Imtihoni')
            ->assertDontSee('Begona Ustoz Kursi');
    }

    public function test_teacher_profile_is_decluttered_and_links_to_teacher_dashboard(): void
    {
        $teacher = $this->makeUser(Role::NAME_TEACHER, ['name' => 'Malika Ustoz']);

        Course::query()->create([
            'created_by' => $teacher->id,
            'title' => 'Ingliz Tili Kursi',
            'price' => 'Bepul',
            'duration' => '3 oy',
            'description' => 'IELTS tayyorlov',
            'start_date' => now()->addWeek()->toDateString(),
            'status' => Course::STATUS_PUBLISHED,
        ]);

        $res = $this->actingAs($teacher)->get(route('profile.show', ['panel' => 'activity']));

        $res->assertOk()
            ->assertSee('Ustoz Dashboardi')
            ->assertSee(route('teacher.dashboard'))
            ->assertDontSee('id="course-open-request"', false)
            ->assertDontSee('id="profile-created-courses"', false);
    }

    public function test_only_teachers_and_admins_can_access_teacher_dashboard(): void
    {
        $superAdmin = $this->makeUser(Role::NAME_SUPER_ADMIN);
        $admin = $this->makeUser(Role::NAME_ADMIN);
        $teacher = $this->makeUser(Role::NAME_TEACHER);
        $editor = $this->makeUser(Role::NAME_EDITOR);
        $moderator = $this->makeUser(Role::NAME_MODERATOR);
        $student = $this->makeUser(Role::NAME_USER);

        $this->get(route('teacher.dashboard'))->assertRedirect(route('login'));

        foreach ([$editor, $moderator, $student] as $blocked) {
            $this->actingAs($blocked)->get(route('teacher.dashboard'))->assertForbidden();
        }

        foreach ([$teacher, $admin, $superAdmin] as $allowed) {
            $this->actingAs($allowed)->get(route('teacher.dashboard'))->assertOk();
        }
    }
}

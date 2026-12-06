<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DailyTask;
use App\Models\DailyTaskProgress;
use App\Models\DailyTaskUserStat;
use App\Models\Post;
use App\Models\Role;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DailyTaskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        DailyTask::flushSchemaCache();

        foreach ([
            Role::NAME_SUPER_ADMIN => ['Super Admin', User::ROLE_HIERARCHY[User::ROLE_SUPER_ADMIN]],
            Role::NAME_ADMIN => ['Admin', User::ROLE_HIERARCHY[User::ROLE_ADMIN]],
            Role::NAME_EDITOR => ['Muharrir', User::ROLE_HIERARCHY[User::ROLE_EDITOR]],
            Role::NAME_MODERATOR => ['Moderator', User::ROLE_HIERARCHY[User::ROLE_MODERATOR]],
            Role::NAME_USER => ['Foydalanuvchi', User::ROLE_HIERARCHY[User::ROLE_USER]],
        ] as $name => [$label, $level]) {
            Role::query()->firstOrCreate(
                ['name' => $name],
                ['label' => $label, 'level' => $level, 'is_system' => true]
            );
        }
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

    public function test_admin_can_crud_daily_tasks_while_non_admins_are_forbidden(): void
    {
        $admin = $this->makeUser(Role::NAME_ADMIN, ['name' => 'Admin']);
        $editor = $this->makeUser(Role::NAME_EDITOR);
        $student = $this->makeUser(Role::NAME_USER);

        $this->actingAs($editor)->get(route('admin.daily-tasks.index'))->assertForbidden();
        $this->actingAs($student)->get(route('admin.daily-tasks.index'))->assertForbidden();

        $this->actingAs($admin)
            ->post(route('admin.daily-tasks.store'), [
                'title' => '15 daqiqa badiiy kitob mutolaa qiling',
                'description' => 'Sevimli kitobingizdan 15 daqiqa o‘qing va 1 jumla xulosa yozing',
                'category' => 'reading',
                'task_type' => DailyTask::TYPE_READ_BOOK,
                'target_count' => 1,
                'target_unit' => 'qism',
                'duration_minutes' => 15,
                'reward_points' => 30,
                'reward_prize' => 'Hafta g‘olibiga badiiy kitob',
                'schedule_type' => DailyTask::SCHEDULE_DAILY,
                'requires_proof' => '1',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.daily-tasks.index'));

        $task = DailyTask::query()->firstOrFail();
        $this->assertSame('15 daqiqa badiiy kitob mutolaa qiling', $task->title);
        $this->assertSame(15, $task->duration_minutes);
        $this->assertSame(30, $task->reward_points);
        $this->assertTrue($task->requires_proof);

        $this->actingAs($admin)->get(route('admin.daily-tasks.index'))
            ->assertOk()
            ->assertSee('15 daqiqa badiiy kitob mutolaa qiling')
            ->assertSee('Hafta g‘olibiga badiiy kitob');

        $this->actingAs($admin)->patch(route('admin.daily-tasks.toggle', $task))->assertRedirect();
        $this->assertFalse($task->fresh()->is_active);
    }

    public function test_student_completes_timed_and_auto_tracked_tasks_and_claims_stars_and_prize(): void
    {
        $student = $this->makeUser(Role::NAME_USER, ['name' => 'Aziza Oquvchi', 'grade' => '9-A']);
        $otherGradeStudent = $this->makeUser(Role::NAME_USER, ['name' => 'Boshqa Sinf', 'grade' => '5-A']);

        // 1. Avtomatik kuzatiladigan yangilik o'qish vazifasi (faqat 9-A uchun)
        $newsTask = DailyTask::query()->create([
            'title' => 'Bugun 1 ta maktab yangiligini o‘qing',
            'category' => 'homework',
            'task_type' => DailyTask::TYPE_READ_NEWS,
            'target_count' => 1,
            'target_unit' => 'yangilik',
            'reward_points' => 25,
            'reward_prize' => 'Faxriy yorliq',
            'schedule_type' => DailyTask::SCHEDULE_DAILY,
            'allowed_grades' => ['9-A'],
            'is_active' => true,
        ]);

        // 2. 1 daqiqalik taymerli mutolaa vazifasi (xulosa shart)
        $timerTask = DailyTask::query()->create([
            'title' => '1 daqiqa diqqat bilan mutolaa qiling',
            'category' => 'reading',
            'task_type' => DailyTask::TYPE_READ_BOOK,
            'target_count' => 1,
            'target_unit' => 'qism',
            'duration_minutes' => 1,
            'reward_points' => 20,
            'schedule_type' => DailyTask::SCHEDULE_DAILY,
            'requires_proof' => true,
            'is_active' => true,
        ]);

        // 5-A o'quvchisi 9-A vazifasini ko'rmaydi, faqat umumiy vazifani ko'radi
        $this->actingAs($otherGradeStudent)
            ->get(route('daily-tasks.index'))
            ->assertOk()
            ->assertDontSee('Bugun 1 ta maktab yangiligini o‘qing')
            ->assertSee('1 daqiqa diqqat bilan mutolaa qiling');

        // 9-A o'quvchisi sahifada ikkala vazifani ham ko'radi
        $this->actingAs($student)
            ->get(route('daily-tasks.index'))
            ->assertOk()
            ->assertSee('Bugun')
            ->assertSee('Bugungi vazifalar')
            ->assertSee('Bugun 1 ta maktab yangiligini o‘qing')
            ->assertSee('Faxriy yorliq');

        // Yangilik o'qilganda avtomatik 100% bajariladi
        $cat = Category::query()->create(['name' => 'Yangiliklar', 'slug' => 'yangiliklar']);
        $post = Post::query()->create([
            'title' => 'Maktab olimpiada natijalari',
            'slug' => 'maktab-olimpiada-natijalari',
            'category_id' => $cat->id,
            'short_content' => 'Qisqa matn',
            'content' => 'To‘liq matn',
        ]);

        $this->actingAs($student)->get(route('post.show', $post))->assertOk();

        $newsProgress = DailyTaskProgress::query()
            ->where('daily_task_id', $newsTask->id)
            ->where('user_id', $student->id)
            ->firstOrFail();
        $this->assertSame(DailyTaskProgress::STATUS_COMPLETED, $newsProgress->status);

        // Mukofotni olish (claim) -> ⭐ 25 ball + 🔥 1 kun streak + sovrin bildirishnomasi
        $this->actingAs($student)
            ->postJson(route('daily-tasks.claim', $newsTask))
            ->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('stars_earned', 25)
            ->assertJsonPath('total_stars', 25)
            ->assertJsonPath('current_streak', 1);

        // Ikkinchi marta olib bo'lmaydi (double-claim himoyasi)
        $this->actingAs($student)
            ->postJson(route('daily-tasks.claim', $newsTask))
            ->assertUnprocessable();

        $this->assertDatabaseHas('user_notifications', [
            'user_id' => $student->id,
            'type' => 'daily_task_prize',
        ]);

        // Taymerli vazifa: 30s + 30s = 60s, lekin xulosa yozilmaguncha completed bo'lmaydi
        $this->actingAs($student)
            ->postJson(route('daily-tasks.tick', $timerTask), ['seconds' => 30])
            ->assertOk()
            ->assertJsonPath('percent', 50)
            ->assertJsonPath('is_done', false);

        $this->actingAs($student)
            ->postJson(route('daily-tasks.tick', $timerTask), [
                'seconds' => 30,
                'proof_note' => 'Bugun O‘tkir Hoshimov asaridan juda chiroyli bob o‘qidim.',
            ])
            ->assertOk()
            ->assertJsonPath('percent', 100)
            ->assertJsonPath('is_done', true);

        $this->actingAs($student)
            ->postJson(route('daily-tasks.claim', $timerTask))
            ->assertOk()
            ->assertJsonPath('total_stars', 45);

        $stat = DailyTaskUserStat::query()->where('user_id', $student->id)->firstOrFail();
        $this->assertSame(45, $stat->total_stars);
        $this->assertSame(2, $stat->tasks_completed_count);
    }
}

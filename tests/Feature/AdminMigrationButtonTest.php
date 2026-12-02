<?php

namespace Tests\Feature;

use App\Models\Exam;
use App\Models\Question;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AdminMigrationButtonTest extends TestCase
{
    use RefreshDatabase;

    private ?string $tempMigrations = null;

    protected function tearDown(): void
    {
        Exam::forgetVariantSchemaState();
        if ($this->tempMigrations !== null) {
            array_map('unlink', glob($this->tempMigrations.'/*') ?: []);
            @rmdir($this->tempMigrations);
        }
        parent::tearDown();
    }

    public function test_super_admin_sees_pending_migrations_and_runs_them_with_one_button(): void
    {
        $this->tempMigrations = sys_get_temp_dir().'/mig_'.uniqid();
        mkdir($this->tempMigrations);
        file_put_contents($this->tempMigrations.'/2099_01_01_000000_create_button_probe_table.php', <<<'PHP'
<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::create('button_probe', fn (Blueprint $t) => $t->id()); }
    public function down(): void { Schema::dropIfExists('button_probe'); }
};
PHP);
        $this->app['migrator']->path($this->tempMigrations);

        $admin = $this->user(User::ROLE_SUPER_ADMIN);

        $this->actingAs($admin)->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('1 ta migratsiya ishga tushirilmagan')
            ->assertSee('2099_01_01_000000_create_button_probe_table')
            ->assertSee('Migratsiyalarni ishga tushirish');

        $this->actingAs($admin)->post(route('admin.settings.migrate'))
            ->assertRedirect(route('admin.settings.index'))
            ->assertSessionHas('success');

        $this->assertTrue(Schema::hasTable('button_probe'));

        $this->actingAs($admin)->get(route('admin.settings.index'))
            ->assertOk()
            ->assertSee('barcha migratsiyalar bajarilgan');
    }

    public function test_plain_admin_and_teacher_cannot_run_migrations(): void
    {
        foreach ([User::ROLE_ADMIN, User::ROLE_TEACHER] as $role) {
            $response = $this->actingAs($this->user($role))->post(route('admin.settings.migrate'));
            $this->assertTrue(in_array($response->status(), [302, 403], true));
            $response->assertSessionMissing('migrate_result');
        }
    }

    public function test_pages_keep_working_before_variant_migration_is_applied(): void
    {
        // Yangi kod yuklangan, lekin migratsiya ishlamagan serverni taqlid qilamiz.
        DB::statement('DROP INDEX IF EXISTS questions_exam_id_variant_index');
        DB::statement('ALTER TABLE questions DROP COLUMN variant');
        Exam::forgetVariantSchemaState();
        $this->assertFalse(Exam::variantSchemaReady());

        $teacher = $this->user(User::ROLE_TEACHER);
        $exam = Exam::query()->create([
            'title' => 'Eski baza', 'duration_minutes' => 30, 'required_questions' => 1, 'total_points' => 1,
            'passing_points' => 1, 'allowed_grades' => [], 'is_active' => false, 'created_by' => $teacher->id,
        ]);
        Question::query()->create([
            'exam_id' => $exam->id, 'variant' => 3, 'body' => 'Savol', 'sort_order' => 1, 'points' => 1,
            'question_type' => Question::TYPE_TEXT,
        ]);

        $this->assertSame('1 / 1', $exam->questionsProgressLabel());

        $this->actingAs($teacher)->get(route('profile.show', ['panel' => 'activity']))->assertOk();
        $this->actingAs($teacher)->get(route('profile.exams.index'))->assertOk();
        $this->actingAs($teacher)->get(route('profile.exams.questions.index', $exam))->assertOk();
        $this->actingAs($teacher)->get(route('profile.exams.import.create', $exam))
            ->assertRedirect(route('profile.exams.questions.index', $exam))
            ->assertSessionHas('error');
    }

    private function user(string $role): User
    {
        $roleModel = Role::query()->firstOrCreate(
            ['name' => $role],
            ['label' => User::ROLES[$role] ?? $role, 'level' => User::ROLE_HIERARCHY[$role] ?? 1, 'is_system' => true]
        );

        return User::factory()->create(['role_id' => $roleModel->id]);
    }
}

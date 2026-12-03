<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSchoolClassPageTest extends TestCase
{
    use RefreshDatabase;

    private function userWithRole(string $roleName, array $attributes = []): User
    {
        $role = Role::query()->firstOrCreate(
            ['name' => $roleName],
            ['label' => ucfirst($roleName), 'level' => collect(Role::DEFAULT_ROLES)->firstWhere('name', $roleName)['level'] ?? 1]
        );

        return User::query()->create(array_merge([
            'name' => 'Test '.$roleName,
            'email' => $roleName.'-'.uniqid().'@example.test',
            'password' => bcrypt('password'),
            'role_id' => $role->id,
            'is_active' => true,
        ], $attributes));
    }

    private function admin(): User
    {
        return $this->userWithRole(Role::NAME_ADMIN);
    }

    public function test_page_shows_stats_and_classes(): void
    {
        $class = SchoolClass::query()->firstOrCreate(
            ['grade_number' => 5, 'section' => 'A'],
            ['name' => '5-A', 'is_active' => true, 'sort_order' => 500]
        );
        $class->update(['max_students' => 1]);
        $this->userWithRole(Role::NAME_USER, ['grade' => '5-A']);

        $this->actingAs($this->admin())
            ->get(route('admin.school-classes.index'))
            ->assertOk()
            ->assertSee("To'lgan sinflar", false)
            ->assertSee('5-A')
            ->assertSee('sc-class--full', false);
    }

    public function test_non_admin_roles_cannot_open_page(): void
    {
        $this->actingAs($this->userWithRole(Role::NAME_EDITOR))
            ->get(route('admin.school-classes.index'))
            ->assertForbidden();

        $this->actingAs($this->userWithRole(Role::NAME_USER))
            ->get(route('admin.school-classes.index'))
            ->assertForbidden();
    }

    public function test_admin_can_add_class_with_multi_word_section(): void
    {
        $this->actingAs($this->admin())
            ->post(route('admin.school-classes.store'), ['grade_number' => 6, 'section' => 'v ut/до', 'max_students' => 25])
            ->assertRedirect(route('admin.school-classes.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('school_classes', ['grade_number' => 6, 'section' => 'V UT/ДО', 'max_students' => 25, 'is_active' => true]);
    }

    public function test_invalid_section_is_rejected_with_message(): void
    {
        $this->actingAs($this->admin())
            ->from(route('admin.school-classes.index'))
            ->post(route('admin.school-classes.store'), ['grade_number' => 6, 'section' => '<b>'])
            ->assertSessionHasErrors('section');
    }

    public function test_capacity_can_be_set_and_cleared(): void
    {
        $class = SchoolClass::query()->firstOrCreate(
            ['grade_number' => 7, 'section' => 'B'],
            ['name' => '7-B', 'is_active' => true, 'sort_order' => 700]
        );
        $admin = $this->admin();

        $this->actingAs($admin)->patch(route('admin.school-classes.update-capacity', $class), ['max_students' => 30]);
        $this->assertSame(30, $class->fresh()->max_students);

        $this->actingAs($admin)->patch(route('admin.school-classes.update-capacity', $class), ['max_students' => '']);
        $this->assertNull($class->fresh()->max_students);

        $this->actingAs($admin)
            ->patch(route('admin.school-classes.update-capacity', $class), ['max_students' => 0])
            ->assertSessionHasErrors('max_students');
    }

    public function test_disbanded_class_can_be_reactivated_with_one_click(): void
    {
        $class = SchoolClass::query()->firstOrCreate(
            ['grade_number' => 8, 'section' => 'D'],
            ['name' => '8-D', 'is_active' => true, 'sort_order' => 800]
        );
        $student = $this->userWithRole(Role::NAME_USER, ['grade' => '8-D']);
        $admin = $this->admin();

        $this->actingAs($admin)->delete(route('admin.school-classes.destroy', $class))->assertSessionHas('success');
        $this->assertFalse((bool) $class->fresh()->is_active);
        $this->assertTrue((bool) $student->fresh()->grade_needs_selection);

        $this->actingAs($admin)->get(route('admin.school-classes.index'))->assertSee('Faollashtirish');

        $this->actingAs($admin)->patch(route('admin.school-classes.activate', $class))->assertSessionHas('success');
        $this->assertTrue((bool) $class->fresh()->is_active);
    }

    public function test_promotion_dry_run_changes_nothing_and_shows_summary(): void
    {
        SchoolClass::query()->firstOrCreate(
            ['grade_number' => 9, 'section' => 'A'],
            ['name' => '9-A', 'is_active' => true, 'sort_order' => 900]
        );
        $student = $this->userWithRole(Role::NAME_USER, ['grade' => '9-A']);

        $this->actingAs($this->admin())
            ->post(route('admin.school-classes.promote'), ['from_year' => 2026, 'to_year' => 2027, 'dry_run' => '1'])
            ->assertSessionHas('promotion_summary');

        $this->assertSame('9-A', $student->fresh()->grade);
    }
}

<?php

namespace Tests\Feature;

use App\Models\AcademicYearPromotion;
use App\Models\Role;
use App\Models\SchoolClass;
use App\Models\SiteSetting;
use App\Models\User;
use App\Services\SchoolClassLifecycleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AcademicYearAutoPromotionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::clearRuntimeCache();
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        SiteSetting::clearRuntimeCache();
        parent::tearDown();
    }

    private function role(string $name): Role
    {
        return Role::query()->firstOrCreate(
            ['name' => $name],
            ['label' => ucfirst($name), 'level' => collect(Role::DEFAULT_ROLES)->firstWhere('name', $name)['level'] ?? 1]
        );
    }

    private function person(string $role, ?string $grade, bool $isParent = false): User
    {
        return User::query()->create([
            'name' => $role.' '.($grade ?? '-'),
            'email' => uniqid($role).'@example.test',
            'password' => bcrypt('x'),
            'role_id' => $this->role($role)->id,
            'grade' => $grade,
            'is_parent' => $isParent,
            'is_active' => true,
        ]);
    }

    private function onlyClasses(array $names): void
    {
        SchoolClass::query()->update(['is_active' => false]);
        foreach ($names as $name) {
            [$grade, $section] = explode('-', $name, 2);
            $class = SchoolClass::query()->firstOrNew(['grade_number' => (int) $grade, 'section' => $section]);
            $class->fill(['name' => $name, 'sort_order' => (int) $grade * 100])->forceFill(['is_active' => true])->save();
        }
        forget_school_grade_cache();
    }

    private function service(): SchoolClassLifecycleService
    {
        return app(SchoolClassLifecycleService::class);
    }

    public function test_yearly_promotion_moves_students_up_graduates_to_parents_and_opens_first_grades(): void
    {
        $this->onlyClasses(['1-A', '1-B', '2-A', '5-V UT/ДО', '10-B', '11-B', '11-A UT/ДО']);

        $second = $this->person(User::ROLE_USER, '2-A');
        $fifth = $this->person(User::ROLE_USER, '5-V UT/ДО');
        $tenth = $this->person(User::ROLE_USER, '10-B');
        $graduate = $this->person(User::ROLE_USER, '11-B');
        $teacher = $this->person(User::ROLE_TEACHER, '7-A');
        $parent = $this->person(User::ROLE_USER, '4-A', true);

        $summary = $this->service()->promoteAcademicYear(2027, 2028);

        $this->assertSame('3-A', $second->fresh()->grade);
        $this->assertSame('6-V UT/ДО', $fifth->fresh()->grade);
        $this->assertSame('11-B', $tenth->fresh()->grade);

        $graduate->refresh();
        $this->assertNull($graduate->grade);
        $this->assertTrue((bool) $graduate->is_parent);

        // O'quvchi bo'lmaganlar tegilmaydi.
        $this->assertSame('7-A', $teacher->fresh()->grade);
        $this->assertSame('4-A', $parent->fresh()->grade);

        $active = SchoolClass::activeNames();
        foreach (['1-A', '1-B', '2-A', '2-B', '3-A', '6-V UT/ДО', '11-B'] as $name) {
            $this->assertContains($name, $active, "{$name} faol bo'lishi kerak");
        }
        // Faqat yuqori sinflarda bor guruh uchun 1-sinf ochilmaydi; bitirgan 11-A UT/ДО yopiladi.
        $this->assertNotContains('1-V UT/ДО', $active);
        $this->assertNotContains('1-A UT/ДО', $active);
        $this->assertNotContains('11-A UT/ДО', $active);
        $this->assertNotContains('5-V UT/ДО', $active);

        $this->assertSame(2, $summary['new_first_grade_classes']);
        $this->assertSame(1, $summary['graduated_students']);
    }

    public function test_student_is_asked_to_choose_when_next_class_does_not_exist(): void
    {
        $this->onlyClasses(['3-A']);
        $orphan = $this->person(User::ROLE_USER, '6-Q'); // 6-Q sinfi saytda yo'q

        $this->service()->promoteAcademicYear(2027, 2028);

        $orphan->refresh();
        $this->assertNull($orphan->grade);
        $this->assertTrue((bool) $orphan->grade_needs_selection);
    }

    public function test_promotion_cannot_run_twice_for_same_year(): void
    {
        $this->onlyClasses(['2-A']);
        $student = $this->person(User::ROLE_USER, '2-A');

        $this->service()->promoteAcademicYear(2027, 2028);

        $this->expectException(\LogicException::class);
        try {
            $this->service()->promoteAcademicYear(2027, 2028);
        } finally {
            $this->assertSame('3-A', $student->fresh()->grade);
        }
    }

    public function test_automatic_promotion_runs_only_on_first_of_september_from_2027(): void
    {
        $this->onlyClasses(['2-A']);
        $student = $this->person(User::ROLE_USER, '2-A');
        $tz = 'Asia/Tashkent';

        // Bu yil (2026) — ishga tushmaydi.
        $this->assertNull($this->service()->runAutomaticPromotionIfDue(Carbon::create(2026, 9, 1, 8, 0, 0, $tz)));
        // 1-sentabrdan boshqa kunlarda — ishga tushmaydi.
        $this->assertNull($this->service()->runAutomaticPromotionIfDue(Carbon::create(2027, 8, 31, 23, 0, 0, $tz)));
        $this->assertNull($this->service()->runAutomaticPromotionIfDue(Carbon::create(2027, 9, 2, 0, 5, 0, $tz)));
        $this->assertSame('2-A', $student->fresh()->grade);

        // 2027-yil 1-sentabr — ishga tushadi, faqat bir marta.
        $this->assertNotNull($this->service()->runAutomaticPromotionIfDue(Carbon::create(2027, 9, 1, 0, 10, 0, $tz)));
        $this->assertNull($this->service()->runAutomaticPromotionIfDue(Carbon::create(2027, 9, 1, 12, 0, 0, $tz)));

        $this->assertSame('3-A', $student->fresh()->grade);
        $this->assertSame(1, AcademicYearPromotion::query()->where(['from_year' => 2027, 'to_year' => 2028])->count());
    }

    public function test_automatic_promotion_can_be_switched_off(): void
    {
        $this->onlyClasses(['2-A']);
        $student = $this->person(User::ROLE_USER, '2-A');
        SiteSetting::set(SchoolClassLifecycleService::AUTO_PROMOTION_SETTING, '0');

        $this->assertNull($this->service()->runAutomaticPromotionIfDue(Carbon::create(2027, 9, 1, 8, 0, 0, 'Asia/Tashkent')));
        $this->assertSame('2-A', $student->fresh()->grade);
    }

    public function test_cron_tick_promotes_on_first_of_september(): void
    {
        config(['telegram.cron_secret' => 'test-cron-secret']);
        $this->onlyClasses(['2-A']);
        $student = $this->person(User::ROLE_USER, '2-A');

        Carbon::setTestNow(Carbon::create(2027, 9, 1, 0, 30, 0, 'Asia/Tashkent'));

        $this->get('/cron/tick/test-cron-secret')
            ->assertOk()
            ->assertJsonFragment(['ok' => true]);

        $this->assertSame('3-A', $student->fresh()->grade);
    }

    public function test_cron_tick_does_nothing_on_other_days(): void
    {
        config(['telegram.cron_secret' => 'test-cron-secret']);
        $this->onlyClasses(['2-A']);
        $student = $this->person(User::ROLE_USER, '2-A');

        Carbon::setTestNow(Carbon::create(2026, 12, 3, 10, 0, 0, 'Asia/Tashkent'));

        $this->get('/cron/tick/test-cron-secret')->assertOk();

        $this->assertSame('2-A', $student->fresh()->grade);
    }
}

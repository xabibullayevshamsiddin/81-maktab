<?php

namespace Tests\Feature;

use App\Jobs\SendTelegramBroadcast;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Option;
use App\Models\Question;
use App\Models\Teacher;
use App\Models\User;
use App\Models\UserNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

/** 2026-12-31 tekshiruvida topilgan xatolar qaytib kelmasligi uchun. */
class FoundBugsTest extends TestCase
{
    use MakesUsers;
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        config(['telegram.bot_token' => 'test-bot-token']);
        Http::fake(['api.telegram.org/*' => Http::response(['ok' => true, 'result' => ['message_id' => 1]])]);
    }

    public function test_teacher_can_open_and_save_a_question(): void
    {
        $teacher = $this->userAs(User::ROLE_TEACHER);
        $exam = Exam::query()->create([
            'title' => 'Nazorat', 'duration_minutes' => 20, 'required_questions' => 1, 'total_points' => 5,
            'passing_points' => 5, 'allowed_grades' => [], 'created_by' => $teacher->id,
        ]);
        $question = Question::query()->create(['exam_id' => $exam->id, 'variant' => 2, 'body' => 'Eski savol', 'sort_order' => 1, 'points' => 5, 'question_type' => 'multiple_choice']);
        foreach (['A', 'B', 'C', 'D'] as $label) {
            Option::query()->create(['question_id' => $question->id, 'label' => $label, 'body' => $label, 'is_correct' => $label === 'A']);
        }

        $this->actingAs($teacher);
        $this->get(route('profile.exams.questions.edit', [$exam, $question]))->assertOk()->assertSee('name="variant"', false)->assertSee('value="2"', false);
        $this->put(route('profile.exams.questions.update', [$exam, $question]), [
            'question_type' => 'multiple_choice', 'body' => 'Yangi savol', 'points' => 5, 'variant' => 2, 'correct_label' => 'C',
            'options' => ['A' => 'a', 'B' => 'b', 'C' => 'c', 'D' => 'd'],
        ])->assertSessionHasNoErrors();
        $this->assertSame('Yangi savol', $question->fresh()->body);
        $this->assertSame(['C'], $question->options()->where('is_correct', true)->pluck('label')->all());
    }

    public function test_parent_results_page_opens_with_and_without_children(): void
    {
        $parent = $this->userAs(User::ROLE_USER, ['is_parent' => true]);
        $this->actingAs($parent)->get(route('profile.results.index'))->assertOk();

        $child = $this->userAs(User::ROLE_USER, ['grade' => '5-A', 'name' => 'Farzand Ismi']);
        $parent->linkedStudents()->attach($child->id, ['linked_at' => now()]);
        $this->actingAs($parent->fresh())->get(route('profile.results.index'))->assertOk()->assertSee('Farzand Ismi');
    }

    public function test_admin_edit_keeps_or_changes_the_course_teacher(): void
    {
        [$first, $second] = collect(['Birinchi', 'Ikkinchi'])->map(fn ($name) => Teacher::query()->create(['full_name' => $name, 'slug' => $name, 'is_active' => true]))->all();
        $course = Course::query()->create([
            'title' => 'Kurs', 'price' => '1000', 'duration' => '1 oy', 'description' => 'Tavsif', 'start_date' => now()->addWeek(),
            'status' => Course::STATUS_PUBLISHED, 'teacher_id' => $first->id, 'created_by' => $this->userAs(User::ROLE_TEACHER)->id,
        ]);
        $form = ['title' => 'Kurs 2', 'price' => '1000', 'duration' => '2 oy', 'description' => 'Tavsif', 'start_date' => now()->addWeek()->toDateString()];

        $this->actingAs($this->userAs(User::ROLE_ADMIN));
        $this->put(route('admin.courses.update', $course), $form)->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($first->id, (int) $course->fresh()->teacher_id);
        $this->put(route('admin.courses.update', $course->fresh()), $form + ['teacher_id' => $second->id])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertSame($second->id, (int) $course->fresh()->teacher_id);
        // Ustun majburiy: bo'sh yoki juda uzun qiymat 500 emas, tushunarli xabar berishi kerak.
        $this->put(route('admin.courses.update', $course->fresh()), ['duration' => '', 'price' => str_repeat('1', 101)] + $form)->assertSessionHasErrors(['duration', 'price']);
    }

    public function test_broadcast_to_students_reaches_students_only(): void
    {
        $this->userAs(User::ROLE_USER, ['telegram_chat_id' => 101, 'grade' => '7-A']);
        $this->userAs(User::ROLE_USER, ['telegram_chat_id' => 102, 'is_parent' => true]);
        $this->userAs(User::ROLE_TEACHER, ['telegram_chat_id' => 103]);

        (new SendTelegramBroadcast('Salom', 'students'))->handle();
        $this->assertSame([101], $this->chats());

        $this->actingAs($this->userAs(User::ROLE_SUPER_ADMIN))
            ->post(route('admin.settings.broadcast-telegram'), ['send_telegram' => 1, 'audience' => 'students', 'message' => 'Salom']);
        $this->assertDatabaseHas('telegram_broadcasts', ['audience' => 'students', 'total_recipients' => 1]);
    }

    public function test_donor_is_warned_once_before_the_rank_ends(): void
    {
        $donor = $this->userAs(User::ROLE_USER, [
            'name' => 'Ali <b>', 'telegram_chat_id' => 201, 'donation_rank' => 'vip', 'donation_rank_expires_at' => now()->startOfDay()->addDays(3)->addHours(5),
        ]);

        $this->artisan('donors:warn-expiring')->assertSuccessful();
        $this->artisan('donors:warn-expiring')->assertSuccessful();

        $this->assertSame([201], $this->chats());
        $this->assertStringContainsString('Ali &lt;b&gt;', (string) Http::recorded()->first()[0]['text']);
        $this->assertSame(route('donation.index'), UserNotification::query()->where('user_id', $donor->id)->sole()->link);
    }

    public function test_array_values_in_the_address_do_not_crash_pages(): void
    {
        foreach (['home', 'search', 'courses', 'games.index', 'guides.index', 'post', 'teacher', 'contact', 'login', 'password.forgot.form'] as $name) {
            $this->get(route($name).'?q[]=x&name[a][b]=y&email[]=z&page[]=2')->assertSuccessful();
        }
        $this->get(route('search', ['q' => 'oddiy']))->assertOk()->assertSee('oddiy');
    }

    public function test_dates_are_latin_and_teacher_sees_no_raw_tags(): void
    {
        $this->actingAs($this->userAs(User::ROLE_TEACHER))->get(route('profile.exams.create'))->assertOk()->assertDontSee('&lt;strong&gt;', false);
        $this->assertSame('3 soat avval', now()->subHours(3)->diffForHumans());
    }

    public function test_every_text_key_and_route_name_used_in_code_exists(): void
    {
        $missing = [];
        foreach ([resource_path('views'), app_path()] as $folder) {
            foreach (new \RecursiveIteratorIterator(new \RecursiveDirectoryIterator($folder, \FilesystemIterator::SKIP_DOTS)) as $file) {
                if (! str_ends_with((string) $file, '.php') || str_ends_with(str_replace('\\', '/', (string) $file), 'courses/verify.blade.php')) {
                    continue;
                }
                $code = file_get_contents((string) $file);
                preg_match_all('/(?:\b__|\btrans|\btrans_choice|@lang)\(\s*[\'"]([a-z_]+\.[a-zA-Z0-9_.-]*[a-zA-Z0-9])[\'"]\s*[,)]/', $code, $keys);
                foreach ($keys[1] as $key) {
                    foreach (['uz', 'ru', 'en'] as $locale) {
                        if (! trans()->has($key, $locale, false)) {
                            $missing[] = "{$key} [{$locale}] ".basename((string) $file);
                        }
                    }
                }
                preg_match_all('/(?<![>\w])route\(\s*[\'"]([a-zA-Z0-9_.-]+)[\'"]\s*[,)]/', $code, $names);
                foreach ($names[1] as $name) {
                    if (! Route::has($name)) {
                        $missing[] = "route {$name} ".basename((string) $file);
                    }
                }
            }
        }
        $this->assertSame([], array_values(array_unique($missing)));
    }

    /** @return list<int> */
    private function chats(): array
    {
        return Http::recorded()->map(fn ($pair) => (int) ($pair[0]['chat_id'] ?? 0))->filter()->values()->all();
    }
}

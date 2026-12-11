<?php

namespace Tests\Feature;

use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class HomeTeacherStatsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
    }

    public function test_home_teacher_stats_are_computed_dynamically_from_active_teachers(): void
    {
        Teacher::create([
            'full_name' => 'Aliyeva Malika',
            'slug' => 'aliyeva-malika',
            'subject' => 'Matematika',
            'toifa' => 'Oliy toifa',
            'experience_years' => 20,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Teacher::create([
            'full_name' => 'Karimov Sardor',
            'slug' => 'karimov-sardor',
            'subject' => 'matematika ', // same subject normalized -> should not double count
            'toifa' => '1-toifa',
            'experience_years' => 10,
            'is_active' => true,
            'sort_order' => 2,
        ]);

        Teacher::create([
            'full_name' => 'Toshmatova Dilnoza',
            'slug' => 'toshmatova-dilnoza',
            'subject' => 'Fizika',
            'toifa' => 'Mutaxassis', // not a qualification category
            'experience_years' => 6,
            'is_active' => true,
            'sort_order' => 3,
        ]);

        // Inactive teacher MUST be excluded from all counts
        Teacher::create([
            'full_name' => 'Nofaol Ustoz',
            'slug' => 'nofaol-ustoz',
            'subject' => 'Kimyo',
            'toifa' => 'Oliy toifa',
            'experience_years' => 40,
            'is_active' => false,
            'sort_order' => 4,
        ]);

        // Active teachers = 3, unique subjects = 2 (Matematika, Fizika),
        // avg experience = round((20+10+6)/3) = 12 yil, categorized = 2 (Oliy toifa, 1-toifa)
        $response = $this->get('/');
        $response->assertOk();
        $response->assertViewHas('teacherStats', [
            'total_teachers' => 3,
            'subject_count' => 2,
            'avg_experience' => 12,
            'categorized_teachers' => 2,
        ]);

        $response->assertSee('Faol Ustozlar');
        $response->assertSee("Fan Yo'nalishlari");
        $response->assertSee('12 yil');
        $response->assertSee('Toifali Ustozlar');
        $response->assertDontSee('Sertifikatli Pedagog');
        $response->assertSee('autoplay muted loop playsinline', false);
        $response->assertSee('type="video/mp4"', false);

        // Adding another active teacher and clearing teacher cache updates stats immediately
        Teacher::create([
            'full_name' => 'Yangi Ustoz',
            'slug' => 'yangi-ustoz',
            'subject' => 'Ingliz tili',
            'toifa' => '2-toifa',
            'experience_years' => 16,
            'is_active' => true,
            'sort_order' => 5,
        ]);

        forget_public_teacher_caches();

        $updated = $this->get('/');
        $updated->assertOk();
        $updated->assertViewHas('teacherStats', [
            'total_teachers' => 4,
            'subject_count' => 3,
            'avg_experience' => 13,
            'categorized_teachers' => 3,
        ]);
    }
}

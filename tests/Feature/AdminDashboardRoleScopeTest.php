<?php

namespace Tests\Feature;

use App\Models\AiInteraction;
use App\Models\Answer;
use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Exam;
use App\Models\Guide;
use App\Models\Post;
use App\Models\Question;
use App\Models\Result;
use App\Models\Role;
use App\Models\Teacher;
use App\Models\User;
use App\Models\UserActivity;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardRoleScopeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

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

        cache()->flush();
    }

    private function createUserWithRole(string $roleName, array $attrs = []): User
    {
        $role = Role::query()->where('name', $roleName)->firstOrFail();

        return User::factory()->create(array_merge([
            'role_id' => $role->id,
            'is_active' => true,
            'is_blocked' => false,
        ], $attrs));
    }

    private function seedSampleData(User $author): void
    {
        $cat = Category::create(['name' => 'Maktab hayoti']);
        Post::create([
            'title' => 'Yangi oquv yili yangiliklari',
            'slug' => 'yangi-oquv-yili-yangiliklari',
            'category_id' => $cat->id,
            'short_content' => 'Qisqa matn',
            'content' => 'Toliq matn',
            'image' => 'posts/test.jpg',
            'views' => 42,
        ]);

        CalendarEvent::create([
            'title' => 'Fan olimpiadasi kuni',
            'body' => 'Olimpiada tadbiri',
            'event_date' => now()->addDays(2)->toDateString(),
            'time_note' => '09:00',
        ]);

        Guide::create([
            'title' => 'Platformadan foydalanish qollanmasi',
            'slug' => 'platforma-qollanma',
            'summary' => 'Qisqa izoh',
            'is_published' => true,
            'created_by' => $author->id,
        ]);

        $post = Post::firstOrFail();
        Comment::create([
            'post_id' => $post->id,
            'user_id' => $author->id,
            'author_name' => $author->name,
            'body' => 'Juda foydali xabar ekan',
            'is_approved' => false,
        ]);

        ContactMessage::create([
            'name' => 'Olimjon',
            'email' => 'olim@example.com',
            'phone' => '+998901112233',
            'message' => 'Qabul vaqti qachon?',
        ]);

        AiInteraction::create([
            'user_id' => $author->id,
            'question' => 'Dars jadvali qayerda?',
            'normalized_question' => 'dars jadvali qayerda',
            'response_text' => 'Taqvimda',
            'is_helpful' => false,
            'is_unanswered' => false,
        ]);

        ChatMessage::create([
            'user_id' => $author->id,
            'body' => 'Salom chat foydalanuvchilari',
        ]);

        $teacher = Teacher::create([
            'full_name' => 'Dilnoza Karimova',
            'slug' => 'dilnoza-karimova',
            'subject' => 'Matematika',
            'experience_years' => 5,
            'is_active' => true,
        ]);

        Course::create([
            'teacher_id' => $teacher->id,
            'created_by' => $author->id,
            'title' => 'Algebra chuqurlashtirilgan',
            'price' => 'Bepul',
            'duration' => '3 oy',
            'description' => 'Kurs tavsifi',
            'start_date' => now()->addDays(5)->toDateString(),
            'status' => Course::STATUS_PUBLISHED,
        ]);

        $exam = Exam::create([
            'created_by' => $author->id,
            'title' => 'Choraklik imtihon',
            'duration_minutes' => 30,
            'required_questions' => 10,
            'total_points' => 10,
            'passing_points' => 6,
            'is_active' => true,
        ]);

        $question = Question::create([
            'exam_id' => $exam->id,
            'body' => 'Ozbeksiton poytaxti?',
            'points' => 2,
            'question_type' => Question::TYPE_TEXT,
            'sort_order' => 1,
        ]);

        $result = Result::create([
            'exam_id' => $exam->id,
            'user_id' => $author->id,
            'score' => 80,
            'points_earned' => 8,
            'points_max' => 10,
            'passed' => true,
            'total_questions' => 1,
            'status' => 'submitted',
            'submitted_at' => now(),
        ]);

        Answer::create([
            'result_id' => $result->id,
            'question_id' => $question->id,
            'text_answer' => 'Toshkent',
            'answered_at' => now(),
        ]);

        UserActivity::create([
            'user_id' => $author->id,
            'type' => UserActivity::TYPE_LOGIN,
            'description' => 'Tizimga muvaffaqiyatli kirdi',
            'occurred_at' => now(),
        ]);
    }

    public function test_moderator_sees_only_own_profile_and_moderation_sections_without_news_or_system(): void
    {
        $moderator = $this->createUserWithRole(Role::NAME_MODERATOR, ['name' => 'Moderator Ali']);
        $this->seedSampleData($moderator);

        $response = $this->actingAs($moderator)->get(route('dashboard'));
        $response->assertOk();

        // O'z profili va moderatsiya bo'limlari ko'rinadi
        $response->assertSee('Salom, Moderator Ali!');
        $response->assertSee('Oxirgi shaxsiy faolliklarim');
        $response->assertSee('Izohlar (Post');
        $response->assertSee('Aloqa Xabarlari');
        $response->assertSee('AI Yordamchi Baholari');
        $response->assertSee('Global Chat Xabarlari');
        $response->assertSee('Haftalik Moderatsiya Oqimi');
        $response->assertSee('Juda foydali xabar ekan');
        $response->assertSee('Qabul vaqti qachon?');
        $response->assertSee('Dars jadvali qayerda?');
        $response->assertSee('Salom chat foydalanuvchilari');

        // Yangiliklar, kontent, ta'lim, foydalanuvchilar, donat va tizim ko'rsatilmasligi SHART
        $response->assertDontSee('So‘nggi Yangiliklar');
        $response->assertDontSee('Yangiliklar &amp; Kontent', false);
        $response->assertDontSee('Yangi yangilik');
        $response->assertDontSee(route('posts.index'));
        $response->assertDontSee(route('posts.create'));
        $response->assertDontSee('Platformadan foydalanish qollanmasi');
        $response->assertDontSee('Fan olimpiadasi kuni');
        $response->assertDontSee('Foydalanuvchilar &amp; Sinflar', false);
        $response->assertDontSee('Yangi Foydalanuvchilar');
        $response->assertDontSee('Ustozlar &amp; Kurslar', false);
        $response->assertDontSee('So‘nggi Imtihon Natijalari');
        $response->assertDontSee('Tizim &amp; Ekosistema', false);
        $response->assertDontSee('Kunlik Baza Zaxirasi');
        $response->assertDontSee(route('admin.settings.index'));

        // Controller faqat kerakli ma'lumotlarni uzatgan bo'lishi kerak
        $this->assertTrue($response->viewData('recentPosts')->isEmpty());
        $this->assertTrue($response->viewData('recentUsers')->isEmpty());
        $this->assertTrue($response->viewData('recentResults')->isEmpty());
    }

    public function test_editor_sees_only_own_profile_and_content_sections(): void
    {
        $editor = $this->createUserWithRole(Role::NAME_EDITOR, ['name' => 'Muharrir Vali']);
        $this->seedSampleData($editor);

        $response = $this->actingAs($editor)->get(route('dashboard'));
        $response->assertOk();

        // O'z profili va kontent bo'limlari ko'rinadi
        $response->assertSee('Salom, Muharrir Vali!');
        $response->assertSee('Oxirgi shaxsiy faolliklarim');
        $response->assertSee('Yangi oquv yili yangiliklari');
        $response->assertSee('Fan olimpiadasi kuni');
        $response->assertSee('Platformadan foydalanish qollanmasi');
        $response->assertSee('Haftalik Kontent Nashri Dinamikasi');
        $response->assertSee('Eng Ko‘p Ko‘rilgan TOP Yangiliklar');
        $response->assertSee('Kategoriyalar Kesimi');

        // Inbox, Foydalanuvchilar, Ta'lim, Donat va Tizim ko'rsatilmasligi SHART
        $response->assertDontSee('Yangi Aloqa Xabarlari');
        $response->assertDontSee('Qabul vaqti qachon?');
        $response->assertDontSee('Oxirgi Global Chat Xabarlari');
        $response->assertDontSee('Yangi Foydalanuvchilar');
        $response->assertDontSee('Ustozlar &amp; Kurslar', false);
        $response->assertDontSee('So‘nggi Imtihon Natijalari');
        $response->assertDontSee('Tizim &amp; Ekosistema', false);
        $response->assertDontSee(route('user'));
        $response->assertDontSee(route('admin.contact-messages.index'));

        $this->assertTrue($response->viewData('recentMessages')->isEmpty());
        $this->assertTrue($response->viewData('recentComments')->isEmpty());
        $this->assertTrue($response->viewData('recentUsers')->isEmpty());
    }

    public function test_admin_sees_platform_sections_without_super_admin_only_settings(): void
    {
        $admin = $this->createUserWithRole(Role::NAME_ADMIN, ['name' => 'Admin Jasur']);
        $this->seedSampleData($admin);

        $response = $this->actingAs($admin)->get(route('dashboard'));
        $response->assertOk();

        $response->assertSee('Salom, Admin Jasur!');
        $response->assertSee('Foydalanuvchilar &amp; Sinflar', false);
        $response->assertSee('Yangiliklar &amp; Kontent', false);
        $response->assertSee('Qo‘llanmalar &amp; Taqvim', false);
        $response->assertSee('Ustozlar &amp; Kurslar', false);
        $response->assertSee('Imtihonlar &amp; O‘yinlar', false);
        $response->assertSee('Muloqot &amp; Global Chat', false);
        $response->assertSee('AI, Telegram &amp; Takliflar', false);
        $response->assertSee('Donat Cheklari &amp; Xavfsizlik', false);
        $response->assertSee('Sayt Haftalik Tashriflari &amp; Faollik', false);
        $response->assertSee('Foydalanuvchilar Tarkibi (Rollar)');
        $response->assertSee('Tizim &amp; Ekosistema', false);

        // Oddiy admin Super Admin sozlamalarini ko'rmaydi
        $response->assertDontSee('Donorlar &amp; Tushum', false);
        $response->assertDontSee('Kunlik Baza Zaxirasi (04:00 Super Admin)');
        $response->assertDontSee(route('admin.settings.index'));
    }

    public function test_super_admin_sees_complete_dashboard_including_donors_and_system_settings(): void
    {
        $superAdmin = $this->createUserWithRole(Role::NAME_SUPER_ADMIN, ['name' => 'Super Admin']);
        $this->seedSampleData($superAdmin);

        $response = $this->actingAs($superAdmin)->get(route('dashboard'));
        $response->assertOk();

        $response->assertSee('Salom, Super Admin!');
        $response->assertSee('Donorlar &amp; Tushum', false);
        $response->assertSee('Kunlik Baza Zaxirasi (04:00 Super Admin)');
        $response->assertSee('Kutilayotgan ma’lumotlar bazasi migratsiyalari');
        $response->assertSee(route('admin.settings.index'));
        $response->assertSee(route('admin.donors.index'));
    }
}

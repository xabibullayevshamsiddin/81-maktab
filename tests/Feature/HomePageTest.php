<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use App\Models\SiteSetting;
use App\Models\Teacher;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $response = $this->get(route("home"));

        $response->assertOk();
    }

    public function test_home_page_shows_featured_teacher_bio(): void
    {
        Teacher::query()->create([
            'full_name' => 'Dilnoza Karimova',
            'subject' => 'Matematika',
            'bio' => 'Matematika fanini amaliy misollar bilan o‘rgatadi.',
            'is_active' => true,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSeeText('Matematika fanini amaliy misollar bilan o‘rgatadi.');
    }

    public function test_contact_page_uses_configured_school_details(): void
    {
        SiteSetting::set('school_phone', '+998 90 555 22 11');
        SiteSetting::set('school_email', 'office@example.uz');
        SiteSetting::set('school_address', 'Uchtepa tumani, 3-uy');
        SiteSetting::set('social_telegram', 'https://t.me/school_official');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSeeText('Uchtepa tumani, 3-uy')
            ->assertSee('tel:+998905552211', false)
            ->assertSee('office@example.uz')
            ->assertSee('https://t.me/school_official', false)
            ->assertDontSee('info@school81.uz');
    }

    public function test_about_page_loads(): void
    {
        $response = $this->get(route("about"));

        $response->assertOk();
    }

    public function test_contact_page_loads(): void
    {
        $response = $this->get(route("contact"));

        $response->assertOk();
    }

    public function test_courses_page_loads(): void
    {
        $response = $this->get(route("courses"));

        $response->assertOk();
    }

    public function test_teacher_page_loads(): void
    {
        $response = $this->get(route("teacher"));

        $response->assertOk();
    }

    public function test_post_page_loads(): void
    {
        $response = $this->get(route("post"));

        $response->assertOk();
    }

    public function test_calendar_page_loads(): void
    {
        $response = $this->get(route("calendar"));

        $response->assertOk();
    }

    public function test_feature_requests_page_loads(): void
    {
        $response = $this->get(route("feature-requests.index"));

        $response->assertOk();
    }

    public function test_privacy_policy_page(): void
    {
        $response = $this->get(route("privacy-policy"));

        $response->assertOk();
    }

    public function test_terms_page(): void
    {
        $response = $this->get(route("terms"));

        $response->assertOk();
    }

    public function test_search_returns_json(): void
    {
        $response = $this->getJson(route("search", ["q" => "matematika"]));

        $response->assertOk();
        $response->assertJsonStructure(["results"]);
    }

    public function test_sitemap_loads(): void
    {
        $response = $this->get(route("sitemap"));

        $response->assertOk();
    }

    public function test_robots_loads(): void
    {
        $response = $this->get(route("robots"));

        $response->assertOk();
    }

    public function test_contact_store(): void
    {
        $response = $this->post(route("contact.store"), [
            "name" => "Ali",
            "email" => "ali@example.com",
            "phone" => "+998901234567",
            "message" => "Test message.",
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas("contact_messages", ["email" => "ali@example.com"]);
    }

    public function test_contact_validation(): void
    {
        $response = $this->post(route("contact.store"), [
            "name" => "",
            "email" => "invalid",
            "message" => "",
        ]);

        $response->assertSessionHasErrors(["name", "email", "message"]);
    }
}

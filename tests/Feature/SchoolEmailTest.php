<?php

namespace Tests\Feature;

use App\Models\SiteSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SchoolEmailTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        SiteSetting::clearRuntimeCache();
    }

    public function test_default_school_email_is_shown_on_contact_page_and_footer(): void
    {
        config(['app.school_email' => 'info@81-school.uz']);

        $this->assertSame('info@81-school.uz', school_email());

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('info@81-school.uz');
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('mailto:info@81-school.uz', false);
    }

    public function test_admin_setting_overrides_default(): void
    {
        config(['app.school_email' => 'info@81-school.uz']);
        SiteSetting::set('school_email', 'direktor@81-school.uz');
        SiteSetting::clearRuntimeCache();

        $this->assertSame('direktor@81-school.uz', school_email());
        $this->get(route('contact'))->assertSee('direktor@81-school.uz');
    }

    public function test_invalid_value_hides_the_email_instead_of_breaking_the_page(): void
    {
        config(['app.school_email' => 'not-an-email']);

        $this->assertSame('', school_email());
        $this->get(route('contact'))->assertOk();
    }
}

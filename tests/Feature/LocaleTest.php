<?php

namespace Tests\Feature;

use Tests\TestCase;

class LocaleTest extends TestCase
{
    use \Illuminate\Foundation\Testing\RefreshDatabase;

    public function test_locale_switch_to_russian(): void
    {
        $response = $this->get(route("locale.switch", "ru"));

        $response->assertRedirect();
        $this->assertSame("ru", session("locale"));
        $this->get(route("home"))->assertSee("ВЫСОКИЙ РЕЗУЛЬТАТ", false);
    }

    public function test_locale_switch_to_english(): void
    {
        $response = $this->get(route("locale.switch", "en"));

        $response->assertRedirect();
        $this->assertSame("en", session("locale"));
        $this->get(route("home"))->assertSee("HIGH RESULTS", false);
    }

    public function test_locale_switch_to_uzbek(): void
    {
        $response = $this->get(route("locale.switch", "uz"));

        $response->assertRedirect();
        $this->assertSame("uz", session("locale"));
        $this->get(route("home"))->assertSee("Yuqori natija", false);
    }

    public function test_invalid_locale_is_ignored(): void
    {
        $response = $this->get(route("locale.switch", "fr"));

        $response->assertRedirect();
        $this->assertNull(session("locale"));
        $this->get(route("home"))->assertSee("Yuqori natija", false);
    }
}
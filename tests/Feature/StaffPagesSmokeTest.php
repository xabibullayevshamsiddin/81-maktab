<?php

namespace Tests\Feature;

use App\Models\CalendarEvent;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;
use Tests\Concerns\MakesUsers;
use Tests\TestCase;

class StaffPagesSmokeTest extends TestCase
{
    use MakesUsers;
    use RefreshDatabase;

    private const REDIRECTS = ['/admin/activation-keys'];

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake();
    }

    /** Yangi qo'shilgan xodimlar sahifasi ham o'zi shu ro'yxatga tushadi. */
    public function test_every_staff_page_opens_for_super_admin_and_is_closed_to_students(): void
    {
        $uris = collect(Route::getRoutes())
            ->filter(fn ($route) => in_array('GET', $route->methods(), true) && ! str_contains($route->uri(), '{')
                && collect($route->gatherMiddleware())->contains(fn ($m) => is_string($m) && str_starts_with($m, 'role:')))
            ->map(fn ($route) => '/'.$route->uri())->values();
        $this->assertGreaterThan(30, $uris->count());

        $super = $this->userAs(User::ROLE_SUPER_ADMIN);
        $student = $this->userAs(User::ROLE_USER, ['grade' => '9-A']);
        $problems = [];
        foreach ($uris as $uri) {
            $status = $this->actingAs($super)->get($uri)->status();
            // Eski manzillar yangisiga yo'naltiradi.
            if ($status !== 200 && ! in_array($uri, self::REDIRECTS, true)) {
                $problems[] = "super admin {$uri} -> {$status}";
            }
            $status = $this->actingAs($student)->get($uri)->status();
            if ($status !== 403) {
                $problems[] = "o'quvchi {$uri} -> {$status}";
            }
        }
        $this->assertSame([], $problems);
    }

    public function test_editor_manages_categories_and_calendar(): void
    {
        $this->actingAs($this->userAs(User::ROLE_EDITOR));

        $this->post(route('categories.store'), [])->assertSessionHasErrors('name');
        $this->post(route('categories.store'), ['name' => 'Sport'])->assertRedirect(route('categories.index'));
        $category = Category::query()->where('name', 'Sport')->firstOrFail();
        $this->get(route('categories.edit', $category))->assertOk();
        $this->put(route('categories.update', $category), ['name' => 'Musobaqa'])->assertRedirect(route('categories.index'));
        $this->assertSame('Musobaqa', $category->fresh()->name);
        $this->delete(route('categories.destroy', $category))->assertRedirect(route('categories.index'));
        $this->assertModelMissing($category);

        $date = now()->toDateString();
        $this->get(route('calendar'))->assertOk()->assertDontSee('Ochiq eshiklar kuni');
        $this->post(route('calendar-events.store'), ['title' => 'Ochiq eshiklar kuni', 'event_date' => $date])->assertRedirect(route('calendar-events.index'));
        $event = CalendarEvent::query()->firstOrFail();
        $this->get(route('calendar'))->assertOk()->assertSee('Ochiq eshiklar kuni');
        $this->get(route('calendar-events.edit', $event))->assertOk();
        $this->put(route('calendar-events.update', $event), ['title' => 'Bayram', 'event_date' => $date])->assertRedirect(route('calendar-events.index'));
        $this->get(route('calendar'))->assertSee('Bayram')->assertDontSee('Ochiq eshiklar kuni');
        $this->delete(route('calendar-events.destroy', $event))->assertRedirect(route('calendar-events.index'));
        $this->assertModelMissing($event);
    }

    public function test_page_lock_closes_a_page_for_visitors_and_expires(): void
    {
        $lock = ['page' => 'calendar', 'duration' => 30, 'reason' => 'Yangilanmoqda'];
        $this->actingAs($this->userAs(User::ROLE_ADMIN))->post(route('admin.settings.page-locks.lock'), $lock)->assertForbidden();

        $super = $this->userAs(User::ROLE_SUPER_ADMIN);
        $this->actingAs($super)->post(route('admin.settings.page-locks.lock'), $lock)->assertRedirect();
        $this->get(route('calendar'))->assertOk();

        $student = $this->userAs(User::ROLE_USER, ['grade' => '9-A']);
        $this->actingAs($student)->get(route('calendar'))->assertStatus(503)->assertSee('Yangilanmoqda');
        $this->travel(31)->minutes();
        $this->get(route('calendar'))->assertOk();

        $this->actingAs($super)->post(route('admin.settings.page-locks.lock'), $lock);
        $this->actingAs($super)->post(route('admin.settings.page-locks.unlock'), $lock);
        $this->actingAs($student)->get(route('calendar'))->assertOk();
    }
}

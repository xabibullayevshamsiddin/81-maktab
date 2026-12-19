<?php

namespace Tests\Feature;

use App\Support\ChemistryGamesCatalog;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ChemistryGamesTest extends TestCase
{
    use RefreshDatabase;

    public function test_games_catalog_displays_chemistry_showcase_on_all_and_kimyo_category(): void
    {
        $this->get(route('games.index'))
            ->assertOk()
            ->assertSee('Interaktiv Kimyo o‘yinlari')
            ->assertSee('Virtual Kimyo Laboratoriyasi')
            ->assertSee('Mendeleyev Ovchisi')
            ->assertSee('Tenglama Balans Ustasi')
            ->assertSee('Molekula Yig‘uvchi');

        $this->get(route('games.index', ['category' => 'kimyo']))
            ->assertOk()
            ->assertSee('Virtual Kimyo Laboratoriyasi')
            ->assertSee('Molekula Yig‘uvchi');
    }

    public function test_games_catalog_hides_chemistry_showcase_for_unrelated_category_and_filters_by_query(): void
    {
        $this->get(route('games.index', ['category' => 'tarix']))
            ->assertOk()
            ->assertDontSee('Interaktiv Kimyo o‘yinlari');

        $this->get(route('games.index', ['q' => 'mendeleyev']))
            ->assertOk()
            ->assertSee('Mendeleyev Ovchisi')
            ->assertDontSee('Molekula Yig‘uvchi');
    }

    public function test_all_four_chemistry_game_pages_render_interactive_stage(): void
    {
        foreach (ChemistryGamesCatalog::all() as $game) {
            $this->get(route('games.show', $game['slug']))
                ->assertOk()
                ->assertSee($game['title'])
                ->assertSee('data-game-slug="' . $game['slug'] . '"', false)
                ->assertSee('temp/js/chemistry-games.js', false);
        }
    }
}

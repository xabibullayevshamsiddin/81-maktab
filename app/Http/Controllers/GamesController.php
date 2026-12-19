<?php

namespace App\Http\Controllers;

use App\Services\DavraGamesService;
use App\Support\ChemistryGamesCatalog;
use App\Support\DavraGameVisuals;
use Artesaos\SEOTools\Facades\OpenGraph;
use Artesaos\SEOTools\Facades\SEOMeta;
use Illuminate\Http\Request;

class GamesController extends Controller
{
    public function __construct(
        private DavraGamesService $games,
    ) {
    }

    public function index(Request $request)
    {
        $lang = current_locale();
        $q = trim(mb_substr((string) $request->query('q', ''), 0, 80));
        $selectedCategory = trim((string) $request->query('category', ''));
        $teamOnly = $request->boolean('team');
        $sort = in_array($request->query('sort'), ['popular', 'new'], true)
            ? (string) $request->query('sort')
            : 'popular';
        $page = max(1, (int) $request->query('page', 1));

        SEOMeta::setTitle(__('public.games.page_title'));
        SEOMeta::setDescription(__('public.games.hero_text'));
        OpenGraph::setTitle(__('public.games.page_title'));
        OpenGraph::setDescription(__('public.games.hero_text'));

        $categories = $this->games->categories($lang);
        $catalog = $this->games->listGames([
            'q' => $q,
            'category' => $selectedCategory,
            'team' => $teamOnly,
            'sort' => $sort,
            'page' => $page,
            'per_page' => 12,
        ], $lang);

        $activeCategoryObj = collect($categories)->firstWhere('slug', $selectedCategory);
        $chemistryGames = ChemistryGamesCatalog::forCatalog($selectedCategory, $q, $teamOnly);

        return view('games.index', [
            'categories' => $categories,
            'chemistryGames' => $chemistryGames,
            'games' => $catalog['items'],
            'meta' => $catalog['meta'],
            'source' => $catalog['source'],
            'errorMessage' => $catalog['error'],
            'q' => $q,
            'selectedCategory' => $selectedCategory,
            'teamOnly' => $teamOnly,
            'teamGamesCount' => $this->games->teamGamesCount(),
            'teamJoinUrl' => $this->games->teamJoinUrl(),
            'activeCategoryObj' => $activeCategoryObj,
            'sort' => $sort,
            'isConfigured' => $this->games->isConfigured(),
            'createGameUrl' => $this->games->createGameUrl(route('games.index')),
            'createAiGameUrl' => $this->games->createGameUrl(route('games.index'), true),
            'fallbackCatalogEmbedUrl' => $this->games->clientId() !== ''
                ? $this->games->staticCatalogEmbedUrl($lang, $selectedCategory ?: null)
                : null,
        ]);
    }

    public function show(Request $request, string $slug)
    {
        $lang = current_locale();

        if ($chemGame = ChemistryGamesCatalog::find($slug)) {
            $title = (string) $chemGame['title'];
            $desc = (string) $chemGame['description'];

            SEOMeta::setTitle($title . ' — ' . __('public.layout.nav.games'));
            SEOMeta::setDescription(mb_substr($desc, 0, 160));
            OpenGraph::setTitle($title);
            OpenGraph::setDescription(mb_substr($desc, 0, 160));

            return view('games.chemistry-play', [
                'game' => $chemGame,
                'allChemistryGames' => ChemistryGamesCatalog::all(),
                'otherChemistryGames' => array_values(array_filter(
                    ChemistryGamesCatalog::all(),
                    fn (array $item) => $item['slug'] !== $chemGame['slug']
                )),
            ]);
        }

        $game = $this->games->getGame($slug, $lang);

        if (!$game) {
            return redirect()
                ->route('games.index')
                ->with('error', __('public.games.not_found'))
                ->with('toast_type', 'warning');
        }

        $title = (string) ($game['title'] ?? __('public.games.page_title'));
        $desc = trim((string) ($game['description'] ?? ''));

        SEOMeta::setTitle($title . ' — ' . __('public.layout.nav.games'));
        if ($desc !== '') {
            SEOMeta::setDescription(mb_substr(strip_tags($desc), 0, 160));
            OpenGraph::setDescription(mb_substr(strip_tags($desc), 0, 160));
        }
        OpenGraph::setTitle($title);

        $mode = trim((string) $request->query('mode', ''));
        $embedUrl = $this->games->resolveEmbedUrl(
            slug: (string) $game['slug'],
            user: $request->user(),
            lang: $lang,
            theme: null,
            mode: $mode !== '' ? $mode : null,
        );

        $related = [];
        $categorySlug = (string) ($game['category']['slug'] ?? '');
        if ($categorySlug !== '') {
            $relResult = $this->games->listGames([
                'category' => $categorySlug,
                'sort' => 'popular',
                'page' => 1,
                'per_page' => 5,
            ], $lang);

            $related = collect($relResult['items'])
                ->filter(fn (array $item) => ($item['slug'] ?? '') !== ($game['slug'] ?? ''))
                ->take(4)
                ->values()
                ->all();
        }

        return view('games.show', [
            'game' => $game,
            'embedUrl' => $embedUrl,
            'activeMode' => $mode !== '' ? $mode : (string) ($game['template'] ?? ''),
            'relatedGames' => $related,
            'davraOrigin' => $this->games->baseUrl(),
            'createGameUrl' => $this->games->createGameUrl(route('games.index')),
            'supportsTeam' => DavraGameVisuals::supportsTeam($game['template'] ?? null),
            'teamHostUrl' => $this->games->teamHostUrl((string) $game['slug']),
            'teamJoinUrl' => $this->games->teamJoinUrl(),
        ]);
    }
}

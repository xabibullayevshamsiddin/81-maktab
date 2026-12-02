<x-layouts.main title="{{ __('public.games.page_title') }}">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/games-public.css') }}?v={{ app_asset_version('temp/css/games-public.css') }}" />
  @endpush

  <div class="bomba-mesh"></div>

  <section class="news-hero news-hero-v2" id="games-hero">
    <div class="container">
      <div class="news-hero-grid prime-reveal">
        <div class="news-hero-text">
          <span class="badge"><i class="fa-solid fa-gamepad"></i> {{ __('public.games.badge') }}</span>
          <h1 class="js-split-text">{{ __('public.games.hero_title') }}</h1>
          <p>{{ __('public.games.hero_text') }}</p>
          <div class="games-hero-actions">
            <a href="{{ $createGameUrl }}" target="_blank" rel="noopener noreferrer" class="games-create-btn">
              <i class="fa-solid fa-wand-magic-sparkles"></i>
              <span>{{ __('public.games.create_button') }}</span>
            </a>
            <a href="{{ $createAiGameUrl }}" target="_blank" rel="noopener noreferrer" class="games-create-btn games-create-btn--secondary">
              <i class="fa-solid fa-robot"></i>
              <span>{{ __('public.games.create_ai_button') }}</span>
            </a>
          </div>
          <p class="games-create-note">
            <i class="fa-solid fa-circle-info"></i>
            {{ __('public.games.create_note') }}
          </p>
        </div>
        <div class="news-hero-visual" aria-hidden="true">
          <div class="news-hero-3d-scene">
            <svg viewBox="0 0 350 280" fill="none" xmlns="http://www.w3.org/2000/svg">
              <ellipse cx="175" cy="245" rx="125" ry="15" fill="url(#gameGlow)" opacity="0.5"/>
              <rect x="65" y="75" width="220" height="135" rx="34" fill="url(#padGrad)" stroke="rgba(96,165,250,0.45)" stroke-width="2"/>
              <rect x="108" y="128" width="44" height="14" rx="5" fill="rgba(255,255,255,0.85)"/>
              <rect x="123" y="113" width="14" height="44" rx="5" fill="rgba(255,255,255,0.85)"/>
              <circle cx="222" cy="122" r="10" fill="#38bdf8"/>
              <circle cx="244" cy="142" r="10" fill="#a855f7"/>
              <circle cx="222" cy="162" r="10" fill="#34d399"/>
              <circle cx="200" cy="142" r="10" fill="#fbbf24"/>
              <circle cx="90" cy="45" r="3" fill="#38bdf8"><animate attributeName="cy" values="45;30;45" dur="3s" repeatCount="indefinite"/></circle>
              <circle cx="275" cy="52" r="3.5" fill="#a855f7"><animate attributeName="cy" values="52;36;52" dur="3.6s" repeatCount="indefinite"/></circle>
              <defs>
                <linearGradient id="padGrad" x1="65" y1="75" x2="285" y2="210">
                  <stop offset="0%" stop-color="rgba(29,78,216,0.92)"/>
                  <stop offset="100%" stop-color="rgba(15,23,42,0.96)"/>
                </linearGradient>
                <radialGradient id="gameGlow" cx="0.5" cy="0.5" r="0.5">
                  <stop offset="0%" stop-color="rgba(56,189,248,0.45)"/>
                  <stop offset="100%" stop-color="rgba(56,189,248,0)"/>
                </radialGradient>
              </defs>
            </svg>
            <div class="news-hero-glow"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <main class="games-page" id="site-content">
    <section class="container">
      {{-- Fanlar (Kategoriyalar) bo'yicha tezkor filtr --}}
      @if(!empty($categories))
        <div class="games-subjects-wrap">
          <div class="games-subjects-bar" role="navigation" aria-label="{{ __('public.games.all_subjects') }}">
            <a href="{{ route('games.index', array_filter(['q' => $q ?: null, 'sort' => $sort !== 'popular' ? $sort : null])) }}"
               class="games-subject-chip {{ $selectedCategory === '' ? 'is-active' : '' }}">
              <i class="fa-solid fa-layer-group"></i>
              <span>{{ __('public.games.all_subjects') }}</span>
            </a>
            @foreach($categories as $cat)
              @php
                $catSlug = (string) ($cat['slug'] ?? '');
                $catName = (string) ($cat['name'] ?? $catSlug);
                $catCount = (int) ($cat['games_count'] ?? 0);
              @endphp
              @if($catSlug !== '')
                <a href="{{ route('games.index', array_filter(['category' => $catSlug, 'q' => $q ?: null, 'sort' => $sort !== 'popular' ? $sort : null])) }}"
                   class="games-subject-chip {{ $selectedCategory === $catSlug ? 'is-active' : '' }}">
                  <span>{{ $catName }}</span>
                  @if($catCount > 0)
                    <span class="games-subject-count">{{ $catCount }}</span>
                  @endif
                </a>
              @endif
            @endforeach
          </div>
        </div>
      @endif

      {{-- Qidiruv va saralash paneli --}}
      <div class="games-toolbar">
        <form method="GET" action="{{ route('games.index') }}" class="games-search-form">
          @if($selectedCategory !== '')
            <input type="hidden" name="category" value="{{ $selectedCategory }}">
          @endif
          <div class="games-search-input-wrap">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input
              type="search"
              name="q"
              value="{{ $q }}"
              placeholder="{{ __('public.games.search_placeholder') }}"
              class="games-search-input"
              autocomplete="off"
            />
          </div>
          <select name="sort" class="games-sort-select" onchange="this.form.submit()">
            <option value="popular" @selected($sort === 'popular')>{{ __('public.games.sort_popular') }}</option>
            <option value="new" @selected($sort === 'new')>{{ __('public.games.sort_new') }}</option>
          </select>
          <button type="submit" class="games-search-btn">
            {{ __('public.games.search_button') }}
          </button>
        </form>

        <div class="games-toolbar-meta">
          <span>{{ __('public.games.total_count', ['count' => (int) ($meta['total'] ?? count($games))]) }}</span>
          @if($q !== '' || $selectedCategory !== '')
            <a href="{{ route('games.index') }}" class="games-reset-link">
              <i class="fa-solid fa-rotate-left"></i>
              {{ __('public.common.clear_filters') }}
            </a>
          @endif
        </div>
      </div>

      {{-- O'yinlar kartalari yoki zaxira Embed katalog --}}
      @if(!empty($games))
        <div class="games-grid">
          @foreach($games as $game)
            @php
              $gSlug = (string) ($game['slug'] ?? '');
              $gTitle = (string) ($game['title'] ?? '');
              $gDesc = trim(strip_tags((string) ($game['description'] ?? '')));
              $gCat = $game['category']['name'] ?? null;
              $gTpl = (string) ($game['template_name'] ?? $game['template'] ?? '');
              $gItems = (int) ($game['item_count'] ?? 0);
              $gPlays = (int) ($game['plays_count'] ?? 0);
              $gCover = $game['cover_url'] ?? null;
            @endphp
            <article class="game-card">
              <a href="{{ route('games.show', ['slug' => $gSlug]) }}" class="game-card-cover">
                @if(!empty($gCover))
                  <img src="{{ $gCover }}" alt="{{ $gTitle }}" loading="lazy" />
                @else
                  <div class="game-card-cover-fallback">
                    <i class="fa-solid fa-puzzle-piece"></i>
                    <span>{{ $gCat ?: $gTpl }}</span>
                  </div>
                @endif
                <div class="game-card-badges">
                  @if($gCat)
                    <span class="game-pill">{{ $gCat }}</span>
                  @endif
                  @if($gTpl !== '')
                    <span class="game-pill">{{ $gTpl }}</span>
                  @endif
                </div>
              </a>
              <div class="game-card-body">
                <h3 class="game-card-title">
                  <a href="{{ route('games.show', ['slug' => $gSlug]) }}">{{ $gTitle }}</a>
                </h3>
                <p class="game-card-desc">
                  {{ $gDesc !== '' ? \Illuminate\Support\Str::limit($gDesc, 130) : ($gCat ? $gCat . ' — ' . $gTpl : $gTpl) }}
                </p>
                <div class="game-card-stats">
                  @if($gItems > 0)
                    <span><i class="fa-solid fa-list-check"></i> {{ __('public.games.items_count', ['count' => $gItems]) }}</span>
                  @endif
                  <span><i class="fa-solid fa-play"></i> {{ __('public.games.plays_count', ['count' => number_format($gPlays)]) }}</span>
                </div>
                <a href="{{ route('games.show', ['slug' => $gSlug]) }}" class="game-card-play">
                  <i class="fa-solid fa-play"></i>
                  <span>{{ __('public.games.play_button') }}</span>
                </a>
              </div>
            </article>
          @endforeach
        </div>

        @if(($meta['last_page'] ?? 1) > 1)
          @php
            $curPage = (int) ($meta['current_page'] ?? 1);
            $lastPage = (int) ($meta['last_page'] ?? 1);
            $baseQuery = array_filter([
              'category' => $selectedCategory ?: null,
              'q' => $q ?: null,
              'sort' => $sort !== 'popular' ? $sort : null,
            ]);
          @endphp
          <nav class="games-pagination" aria-label="Pagination">
            @if($curPage > 1)
              <a href="{{ route('games.index', array_merge($baseQuery, ['page' => $curPage - 1])) }}" class="games-page-btn">
                <i class="fa-solid fa-arrow-left"></i> {{ __('public.games.prev_page') }}
              </a>
            @endif
            <span class="games-page-info">
              {{ __('public.games.page_of', ['current' => $curPage, 'last' => $lastPage]) }}
            </span>
            @if($curPage < $lastPage)
              <a href="{{ route('games.index', array_merge($baseQuery, ['page' => $curPage + 1])) }}" class="games-page-btn">
                {{ __('public.games.next_page') }} <i class="fa-solid fa-arrow-right"></i>
              </a>
            @endif
          </nav>
        @endif
      @elseif($errorMessage && $fallbackCatalogEmbedUrl)
        <div class="game-player-shell">
          <iframe
            src="{{ $fallbackCatalogEmbedUrl }}"
            title="{{ __('public.games.page_title') }}"
            class="game-player-frame"
            allow="fullscreen; autoplay"
            allowfullscreen
            loading="lazy"
          ></iframe>
        </div>
      @else
        <div class="games-empty">
          <i class="fa-solid fa-gamepad"></i>
          <h3>{{ $errorMessage ?: __('public.games.empty_title') }}</h3>
          <p>{{ __('public.games.empty_text') }}</p>
          <a href="{{ $createGameUrl }}" target="_blank" rel="noopener noreferrer" class="games-create-btn">
            <i class="fa-solid fa-plus"></i> {{ __('public.games.create_button') }}
          </a>
        </div>
      @endif

      <p class="games-powered">
        {{ __('public.games.powered_by') }} —
        <a href="https://davrabooks.uz/oyinlar" target="_blank" rel="noopener noreferrer">davrabooks.uz</a>
      </p>
    </section>
  </main>
</x-layouts.main>

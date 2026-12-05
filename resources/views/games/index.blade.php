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
        <div class="news-hero-visual">
          <form method="GET" action="{{ $teamJoinUrl }}" target="_blank" rel="noopener noreferrer" class="gm-entry-ticket">
            <div class="gm-entry-tiles" aria-hidden="true">
              <span>A</span><span>B</span><span>C</span><span>D</span>
            </div>
            <span class="gm-live-badge"><i aria-hidden="true"></i>{{ __('public.games.live_badge') }}</span>
            <label for="game-pin" class="gm-entry-label">{{ __('public.games.pin_title') }}</label>
            <p id="game-pin-hint" class="gm-entry-hint">{{ __('public.games.pin_hint') }}</p>
            <div class="gm-entry-action">
              <input
                id="game-pin"
                name="pin"
                type="text"
                inputmode="numeric"
                pattern="[0-9]{6}"
                maxlength="6"
                minlength="6"
                required
                autocomplete="off"
                placeholder="••••••"
                aria-describedby="game-pin-hint"
                oninput="this.value=this.value.replace(/\D/g,'').slice(0,6)"
              />
              <button type="submit">
                <span>{{ __('public.games.pin_submit') }}</span>
                <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
              </button>
            </div>
            <p class="gm-entry-host">
              {{ __('public.games.pin_host_prompt') }}
              <a href="{{ route('games.index', ['team' => 1]) }}">
                {{ __('public.games.team_filter_label') }}
                <span aria-hidden="true">→</span>
              </a>
            </p>
          </form>
        </div>
      </div>
    </div>
  </section>

  <main class="games-page" id="site-content">
    <section class="container">
      {{-- Fanlar (Kategoriyalar) va Jamoaviy rejim bo'yicha tezkor filtr --}}
      @if(!empty($categories) || ($teamGamesCount ?? 0) > 0)
        <div class="games-subjects-wrap">
          <div class="games-subjects-bar" role="navigation" aria-label="{{ __('public.games.all_subjects') }}">
            <a href="{{ route('games.index', array_filter(['q' => $q ?: null, 'sort' => $sort !== 'popular' ? $sort : null, 'team' => !empty($teamOnly) ? 1 : null])) }}"
               class="games-subject-chip {{ $selectedCategory === '' && empty($teamOnly) ? 'is-active' : '' }}">
              <i class="fa-solid fa-layer-group"></i>
              <span>{{ __('public.games.all_subjects') }}</span>
            </a>
            <a href="{{ route('games.index', array_filter(['category' => $selectedCategory ?: null, 'q' => $q ?: null, 'sort' => $sort !== 'popular' ? $sort : null, 'team' => empty($teamOnly) ? 1 : null])) }}"
               class="games-subject-chip games-team-chip {{ !empty($teamOnly) ? 'is-active' : '' }}">
              <i class="fa-solid fa-users"></i>
              <span>{{ __('public.games.team_filter_label') }}</span>
              @if(($teamGamesCount ?? 0) > 0)
                <span class="games-subject-count">{{ $teamGamesCount }}</span>
              @endif
            </a>
            @foreach($categories as $cat)
              @php
                $catSlug = (string) ($cat['slug'] ?? '');
                $catName = (string) ($cat['name'] ?? $catSlug);
                $catCount = (int) ($cat['games_count'] ?? 0);
              @endphp
              @if($catSlug !== '')
                <a href="{{ route('games.index', array_filter(['category' => $catSlug, 'q' => $q ?: null, 'sort' => $sort !== 'popular' ? $sort : null, 'team' => !empty($teamOnly) ? 1 : null])) }}"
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
          @if(!empty($teamOnly))
            <input type="hidden" name="team" value="1">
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
          @if($q !== '' || $selectedCategory !== '' || !empty($teamOnly))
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
            @include('games.partials.game-card', [
              'game' => $game,
              'showDescription' => true,
              'index' => $loop->index,
            ])
          @endforeach
        </div>

        @if(($meta['last_page'] ?? 1) > 1)
          @php
            $curPage = (int) ($meta['current_page'] ?? 1);
            $lastPage = (int) ($meta['last_page'] ?? 1);
            $baseQuery = array_filter([
              'category' => $selectedCategory ?: null,
              'team' => !empty($teamOnly) ? 1 : null,
              'q' => $q ?: null,
              'sort' => $sort !== 'popular' ? $sort : null,
            ]);
          @endphp
          <nav class="games-pagination" aria-label="{{ __('public.common.pagination') }}">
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

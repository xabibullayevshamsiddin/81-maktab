<x-layouts.main title="{{ __('public.games.page_title') }}">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/games-public.css') }}?v={{ app_asset_version('temp/css/games-public.css') }}" />
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/chemistry-games.css') }}?v={{ app_asset_version('temp/css/chemistry-games.css') }}" />
  @endpush

  <section class="news-hero news-hero-v2 games-hero" id="games-hero">
    <div class="container">
      <div class="news-hero-grid">
        <div class="news-hero-text">
          <span class="badge"><i class="fa-solid fa-gamepad"></i> {{ __('public.games.badge') }}</span>
          <h1>{{ __('public.games.hero_title') }}</h1>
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
        @php
          $categoriesCount = count($categories ?? []);
        @endphp
        <div class="games-subjects-wrap" id="games-subjects-wrap">
          <div class="games-subjects-head">
            <div class="games-subjects-title-group">
              <span class="games-subjects-label">{{ __('public.games.subjects_by_label') }}</span>
              <span class="games-subjects-hint">{{ __('public.games.subjects_hint') }}</span>
            </div>
            @if($categoriesCount > 0)
              <div class="games-subjects-controls">
                <button type="button" class="games-subjects-nav" data-subjects-prev aria-label="{{ __('public.games.prev_page') }}" disabled>
                  <i class="fa-solid fa-chevron-left"></i>
                </button>
                <button type="button" class="games-subjects-nav" data-subjects-next aria-label="{{ __('public.games.next_page') }}">
                  <i class="fa-solid fa-chevron-right"></i>
                </button>
                <button type="button" class="games-subjects-all" id="games-subjects-all" aria-expanded="false" aria-controls="games-subjects-panel">
                  <span>{{ __('public.games.view_all_subjects') }} ({{ $categoriesCount }})</span>
                  <i class="fa-solid fa-chevron-down"></i>
                </button>
              </div>
            @endif
            <div class="games-subjects-panel" id="games-subjects-panel" hidden></div>
          </div>

          <div class="games-subjects-bar" id="games-subjects-bar" role="navigation" aria-label="{{ __('public.games.all_subjects') }}">
            <a href="{{ route('games.index', array_filter(['q' => $q ?: null, 'sort' => $sort !== 'popular' ? $sort : null, 'team' => !empty($teamOnly) ? 1 : null])) }}"
               class="games-subject-chip {{ $selectedCategory === '' && empty($teamOnly) ? 'is-active' : '' }}"
               draggable="false">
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
                <a href="{{ route('games.index', array_filter(['category' => $catSlug, 'q' => $q ?: null, 'sort' => $sort !== 'popular' ? $sort : null, 'team' => !empty($teamOnly) ? 1 : null])) }}"
                   class="games-subject-chip {{ $selectedCategory === $catSlug ? 'is-active' : '' }}"
                   draggable="false">
                  <span>{{ $catName }}</span>
                  @if($catCount > 0)
                    <span class="games-subject-count">{{ $catCount }}</span>
                  @endif
                </a>
              @endif
            @endforeach
          </div>

          @if(($teamGamesCount ?? 0) > 0 || !empty($teamOnly))
            <div class="games-subjects-subrow">
              <a href="{{ route('games.index', array_filter(['category' => $selectedCategory ?: null, 'q' => $q ?: null, 'sort' => $sort !== 'popular' ? $sort : null, 'team' => empty($teamOnly) ? 1 : null])) }}"
                 class="games-subject-chip games-team-chip {{ !empty($teamOnly) ? 'is-active' : '' }}">
                <i class="fa-solid fa-users"></i>
                <span>{{ __('public.games.team_filter_label') }}</span>
                @if(($teamGamesCount ?? 0) > 0)
                  <span class="games-subject-count">{{ $teamGamesCount }}</span>
                @endif
              </a>
            </div>
          @endif
        </div>
        <script>
          (function () {
            var bar = document.getElementById('games-subjects-bar');
            var panel = document.getElementById('games-subjects-panel');
            var toggle = document.getElementById('games-subjects-all');
            var wrap = document.getElementById('games-subjects-wrap');
            if (!bar || !wrap) return;
            var prev = wrap.querySelector('[data-subjects-prev]');
            var next = wrap.querySelector('[data-subjects-next]');

            // Faol chipni ko'rinadigan qilish
            var active = bar.querySelector('.is-active');
            if (active) bar.scrollLeft = Math.max(0, active.offsetLeft - 60);

            function syncArrows() {
              if (!prev || !next) return;
              var max = bar.scrollWidth - bar.clientWidth - 2;
              prev.disabled = bar.scrollLeft <= 2;
              next.disabled = max <= 2 || bar.scrollLeft >= max;
            }
            if (prev) prev.addEventListener('click', function () { bar.scrollBy({ left: -Math.max(240, bar.clientWidth * 0.75), behavior: 'smooth' }); });
            if (next) next.addEventListener('click', function () { bar.scrollBy({ left: Math.max(240, bar.clientWidth * 0.75), behavior: 'smooth' }); });
            bar.addEventListener('scroll', syncArrows, { passive: true });
            window.addEventListener('resize', syncArrows);
            syncArrows();

            // Sichqoncha bilan ushlab tortib surish (drag-to-scroll) va g'ildirak bilan surish
            var isDown = false;
            var startX = 0;
            var startScrollLeft = 0;
            var hasDragged = false;
            var suppressClick = false;

            bar.addEventListener('dragstart', function (e) { e.preventDefault(); });
            bar.addEventListener('mousedown', function (e) {
              if (e.button !== 0) return;
              isDown = true;
              hasDragged = false;
              startX = e.clientX;
              startScrollLeft = bar.scrollLeft;
            });
            window.addEventListener('mousemove', function (e) {
              if (!isDown) return;
              var dx = e.clientX - startX;
              if (!hasDragged && Math.abs(dx) > 5) {
                hasDragged = true;
                bar.classList.add('is-dragging');
              }
              if (hasDragged) {
                bar.scrollLeft = startScrollLeft - dx;
              }
            });
            function endDrag() {
              if (!isDown) return;
              isDown = false;
              bar.classList.remove('is-dragging');
              if (hasDragged) {
                suppressClick = true;
                window.setTimeout(function () { suppressClick = false; }, 60);
              }
              hasDragged = false;
            }
            window.addEventListener('mouseup', endDrag);
            window.addEventListener('blur', endDrag);

            // Drag tugaganda tasodifiy havola ochilib ketmasligi va loader chiqmasligi uchun
            bar.addEventListener('click', function (e) {
              if (suppressClick) {
                e.preventDefault();
                e.stopPropagation();
                suppressClick = false;
              }
            }, true);

            // Sichqoncha g'ildiragi (vertical wheel -> horizontal scroll)
            bar.addEventListener('wheel', function (e) {
              if (bar.scrollWidth <= bar.clientWidth) return;
              if (Math.abs(e.deltaY) > Math.abs(e.deltaX) && e.deltaY !== 0) {
                e.preventDefault();
                bar.scrollLeft += e.deltaY;
              }
            }, { passive: false });

            // "Hammasini ko'rish" paneli
            if (panel && toggle) {
              Array.prototype.forEach.call(bar.children, function (chip) {
                panel.appendChild(chip.cloneNode(true));
              });
              function setOpen(open) {
                panel.hidden = !open;
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
              }
              toggle.addEventListener('click', function (e) { e.stopPropagation(); setOpen(panel.hidden); });
              document.addEventListener('click', function (e) { if (!panel.hidden && !panel.contains(e.target)) setOpen(false); });
              document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setOpen(false); });
            }
          })();
        </script>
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

      {{-- 81-IDUM Interaktiv Kimyo O'yinlari (Lokal, tezkor, laboratoriyali) --}}
      @if(!empty($chemistryGames))
        <section class="chem-showcase-wrap" aria-labelledby="chem-showcase-heading">
          <div class="chem-section-head">
            <div>
              <span class="chem-section-kicker">
                <i class="fa-solid fa-flask-vial" aria-hidden="true"></i>
                81-IDUM Kimyo Laboratoriyasi · Yangi
              </span>
              <h2 id="chem-showcase-heading">Interaktiv Kimyo o‘yinlari</h2>
            </div>
            <a href="{{ route('games.show', 'kimyo-laboratoriya') }}" class="chem-section-link">
              Laboratoriyani ochish <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
          </div>

          <div class="chem-cards-grid">
            @foreach($chemistryGames as $chemGame)
              <a
                href="{{ route('games.show', $chemGame['slug']) }}"
                class="chem-showcase-card chem-accent--{{ $chemGame['accent'] }}"
                data-chem-card-slug="{{ $chemGame['slug'] }}"
              >
                <div class="chem-card-top">
                  <span class="chem-card-icon" aria-hidden="true">
                    <i class="fa-solid {{ $chemGame['icon'] }}"></i>
                  </span>
                  <div class="chem-card-meta-pills">
                    <span class="chem-card-grade">{{ $chemGame['grade'] }}</span>
                    <span class="chem-card-best" data-chem-best-badge="{{ $chemGame['slug'] }}" hidden></span>
                  </div>
                </div>
                <h3 class="chem-card-title">{{ $chemGame['title'] }}</h3>
                <p class="chem-card-desc">{{ $chemGame['description'] }}</p>
                <div class="chem-card-foot">
                  <span class="chem-card-badge">{{ $chemGame['badge'] }}</span>
                  <span class="chem-card-play">O‘ynash <i class="fa-solid fa-play" aria-hidden="true"></i></span>
                </div>
              </a>
            @endforeach
          </div>
          <script>
            (function () {
              try {
                document.querySelectorAll('[data-chem-best-badge]').forEach(function (el) {
                  var slug = el.getAttribute('data-chem-best-badge');
                  var raw = localStorage.getItem('chem_best_' + slug);
                  var val = raw ? parseInt(raw, 10) : 0;
                  if (val > 0) {
                    el.textContent = 'Rekord: ' + val;
                    el.hidden = false;
                  }
                });
              } catch (e) {}
            })();
          </script>
        </section>
      @endif

      {{-- O'yinlar kartalari yoki zaxira Embed katalog --}}
      @if(!empty($games))
        <div class="games-grid">
          @foreach($games as $game)
            @include('games.partials.game-card', [
              'game' => $game,
              'showDescription' => true,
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

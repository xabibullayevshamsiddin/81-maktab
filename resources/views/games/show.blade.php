<x-layouts.main title="{{ ($game['title'] ?? __('public.layout.nav.games')) . ' — ' . __('public.layout.school_name') }}">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/games-public.css') }}?v={{ app_asset_version('temp/css/games-public.css') }}" />
  @endpush

  <div class="bomba-mesh"></div>

  <main class="game-play-page" id="site-content">
    <div class="container">
      <div class="game-play-header">
        <div>
          <a href="{{ route('games.index', array_filter(['category' => $game['category']['slug'] ?? null])) }}" class="game-play-crumb">
            <i class="fa-solid fa-arrow-left"></i>
            <span>{{ __('public.games.back_to_catalog') }}</span>
            @if(!empty($game['category']['name']))
              <span>/ {{ $game['category']['name'] }}</span>
            @endif
          </a>
          <h1 class="game-play-title">{{ $game['title'] ?? '' }}</h1>
        </div>

        <div class="game-play-actions">
          <button type="button" class="game-play-btn" id="js-game-fullscreen">
            <i class="fa-solid fa-expand"></i>
            <span>{{ __('public.games.fullscreen') }}</span>
          </button>
          <a href="{{ $createGameUrl }}" target="_blank" rel="noopener noreferrer" class="game-play-btn">
            <i class="fa-solid fa-wand-magic-sparkles"></i>
            <span>{{ __('public.games.create_button') }}</span>
          </a>
          @if(!empty($game['site_url']))
            <a href="{{ $game['site_url'] }}" target="_blank" rel="noopener noreferrer" class="game-play-btn">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
              <span>{{ __('public.games.open_original') }}</span>
            </a>
          @endif
        </div>
      </div>

      {{-- Bir nechta o'yin rejimlari bo'lsa, tez almashtirish --}}
      @if(!empty($game['modes']) && count($game['modes']) > 1)
        <div class="game-modes-bar" role="navigation" aria-label="{{ __('public.games.mode_label') }}">
          @foreach($game['modes'] as $modeItem)
            @php
              $mKey = (string) ($modeItem['key'] ?? '');
              $mName = (string) ($modeItem['name'] ?? $mKey);
            @endphp
            @if($mKey !== '')
              <a href="{{ route('games.show', ['slug' => $game['slug'], 'mode' => $mKey]) }}"
                 class="games-subject-chip {{ $activeMode === $mKey ? 'is-active' : '' }}">
                {{ $mName }}
              </a>
            @endif
          @endforeach
        </div>
      @endif

      {{-- Asosiy interaktiv o'yinchi (Davra Books Embed) --}}
      <div class="game-player-shell" id="js-game-player-shell">
        <iframe
          id="js-davra-game-frame"
          src="{{ $embedUrl }}"
          title="{{ $game['title'] ?? __('public.layout.nav.games') }}"
          class="game-player-frame"
          allow="fullscreen; autoplay"
          allowfullscreen
        ></iframe>
      </div>

      {{-- O'yin haqida qisqacha ma'lumot --}}
      <section class="game-info-card">
        <p class="game-info-desc">
          {{ !empty($game['description']) ? strip_tags((string) $game['description']) : __('public.games.hero_text') }}
        </p>
        <div class="game-info-meta">
          @if(!empty($game['template_name']))
            <span><i class="fa-solid fa-shapes"></i> {{ __('public.games.mode_label') }}: <strong>{{ $game['template_name'] }}</strong></span>
          @endif
          @if((int) ($game['item_count'] ?? 0) > 0)
            <span><i class="fa-solid fa-list-check"></i> {{ __('public.games.items_count', ['count' => (int) $game['item_count']]) }}</span>
          @endif
          <span><i class="fa-solid fa-play"></i> {{ __('public.games.plays_count', ['count' => number_format((int) ($game['plays_count'] ?? 0))]) }}</span>
          @if(!empty($game['author']['name']))
            <span><i class="fa-solid fa-user-pen"></i> {{ __('public.games.author_label') }}: <strong>{{ $game['author']['name'] }}</strong></span>
          @endif
        </div>
      </section>

      {{-- Shu fandagi boshqa o'yinlar --}}
      @if(!empty($relatedGames))
        <section class="game-related-section">
          <h2>{{ __('public.games.related_title') }}</h2>
          <div class="games-grid">
            @foreach($relatedGames as $rel)
              <article class="game-card">
                <a href="{{ route('games.show', ['slug' => $rel['slug']]) }}" class="game-card-cover">
                  @if(!empty($rel['cover_url']))
                    <img src="{{ $rel['cover_url'] }}" alt="{{ $rel['title'] }}" loading="lazy" />
                  @else
                    <div class="game-card-cover-fallback">
                      <i class="fa-solid fa-puzzle-piece"></i>
                      <span>{{ $rel['category']['name'] ?? $rel['template_name'] ?? '' }}</span>
                    </div>
                  @endif
                </a>
                <div class="game-card-body">
                  <h3 class="game-card-title">
                    <a href="{{ route('games.show', ['slug' => $rel['slug']]) }}">{{ $rel['title'] }}</a>
                  </h3>
                  <div class="game-card-stats">
                    @if((int) ($rel['item_count'] ?? 0) > 0)
                      <span><i class="fa-solid fa-list-check"></i> {{ __('public.games.items_count', ['count' => (int) $rel['item_count']]) }}</span>
                    @endif
                    <span><i class="fa-solid fa-play"></i> {{ __('public.games.plays_count', ['count' => number_format((int) ($rel['plays_count'] ?? 0))]) }}</span>
                  </div>
                  <a href="{{ route('games.show', ['slug' => $rel['slug']]) }}" class="game-card-play">
                    <i class="fa-solid fa-play"></i> {{ __('public.games.play_button') }}
                  </a>
                </div>
              </article>
            @endforeach
          </div>
        </section>
      @endif
    </div>
  </main>

  <script>
    (function () {
      var fsBtn = document.getElementById('js-game-fullscreen');
      var shell = document.getElementById('js-game-player-shell');
      if (fsBtn && shell) {
        fsBtn.addEventListener('click', function () {
          if (document.fullscreenElement) {
            document.exitFullscreen();
          } else if (shell.requestFullscreen) {
            shell.requestFullscreen();
          }
        });
      }

      // Davra Books iframe o'yin hodisalarini xavfsiz kuzatish
      var expectedOrigin = @json($davraOrigin);
      window.addEventListener('message', function (event) {
        if (event.origin !== expectedOrigin) return;
        var data = event.data;
        if (!data || data.source !== 'davrabooks-games') return;
        if (data.event === 'game.finished') {
          window.dispatchEvent(new CustomEvent('school81:davra-game-finished', { detail: data }));
        }
      });
    })();
  </script>
</x-layouts.main>

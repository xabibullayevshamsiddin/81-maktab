<x-layouts.main title="{{ $game['title'] . ' — ' . __('public.layout.nav.games') }}">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/games-public.css') }}?v={{ app_asset_version('temp/css/games-public.css') }}" />
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/chemistry-games.css') }}?v={{ app_asset_version('temp/css/chemistry-games.css') }}" />
  @endpush

  <main class="game-play-page chem-play-page" id="site-content">
    <div class="container">
      {{-- Yuqori navigatsiya va tezkor boshqaruv --}}
      <div class="game-play-header chem-play-header">
        <div>
          <a href="{{ route('games.index', ['category' => 'kimyo']) }}" class="game-play-crumb">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i>
            <span>{{ __('public.games.back_to_catalog') }}</span>
            <span>/ Kimyo</span>
          </a>
          <div class="chem-title-row">
            <span class="chem-title-icon chem-accent--{{ $game['accent'] }}" aria-hidden="true">
              <i class="fa-solid {{ $game['icon'] }}"></i>
            </span>
            <div>
              <h1 class="game-play-title">{{ $game['title'] }}</h1>
              <p class="chem-play-subtitle">{{ $game['tagline'] }} · {{ $game['grade'] }}</p>
            </div>
          </div>
        </div>

        <div class="game-play-actions">
          <button type="button" class="game-play-btn chem-sound-btn" id="chem-sound-toggle" aria-pressed="true">
            <i class="fa-solid fa-volume-high" aria-hidden="true"></i>
            <span>Ovoz yoqilgan</span>
          </button>
          <button type="button" class="game-play-btn" id="chem-fullscreen-btn">
            <i class="fa-solid fa-expand" aria-hidden="true"></i>
            <span>{{ __('public.games.fullscreen') }}</span>
          </button>
        </div>
      </div>

      {{-- 4 ta Kimyo o'yini orasida 1 bosishda almashish --}}
      <nav class="chem-switcher" aria-label="Kimyo o‘yinlari">
        @foreach($allChemistryGames as $item)
          <a
            href="{{ route('games.show', $item['slug']) }}"
            class="chem-switch-pill chem-accent--{{ $item['accent'] }} {{ $item['slug'] === $game['slug'] ? 'is-active' : '' }}"
            @if($item['slug'] === $game['slug']) aria-current="page" @endif
          >
            <i class="fa-solid {{ $item['icon'] }}" aria-hidden="true"></i>
            <span>{{ $item['short_title'] }}</span>
          </a>
        @endforeach
      </nav>

      {{-- Interaktiv o'yin sahnasi --}}
      <section
        class="chem-stage-shell chem-accent--{{ $game['accent'] }}"
        id="chem-stage-shell"
        data-game-slug="{{ $game['slug'] }}"
        aria-label="{{ $game['title'] }}"
      >
        <div id="chem-game-root" class="chem-game-root">
          <div class="chem-loading-state">
            <i class="fa-solid fa-flask fa-spin" aria-hidden="true"></i>
            <span>Kimyo laboratoriyasi tayyorlanmoqda...</span>
          </div>
        </div>
      </section>

      {{-- Qanday o'ynaladi va maslahatlar --}}
      @if(!empty($game['tips']))
        <section class="chem-guide-card" aria-labelledby="chem-guide-heading">
          <div class="chem-guide-head">
            <i class="fa-solid fa-circle-info" aria-hidden="true"></i>
            <h2 id="chem-guide-heading">Qanday o‘ynaladi?</h2>
          </div>
          <ul class="chem-guide-list">
            @foreach($game['tips'] as $tip)
              <li>{{ $tip }}</li>
            @endforeach
          </ul>
        </section>
      @endif

      {{-- Boshqa Kimyo o'yinlari --}}
      @if(!empty($otherChemistryGames))
        <section class="chem-related-section" aria-labelledby="chem-related-heading">
          <div class="chem-section-head">
            <h2 id="chem-related-heading">Boshqa interaktiv Kimyo o‘yinlari</h2>
            <a href="{{ route('games.index', ['category' => 'kimyo']) }}" class="chem-section-link">
              Barcha Kimyo o‘yinlari <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
            </a>
          </div>
          <div class="chem-cards-grid chem-cards-grid--3">
            @foreach($otherChemistryGames as $other)
              <a href="{{ route('games.show', $other['slug']) }}" class="chem-showcase-card chem-accent--{{ $other['accent'] }}" data-chem-card-slug="{{ $other['slug'] }}">
                <div class="chem-card-top">
                  <span class="chem-card-icon" aria-hidden="true">
                    <i class="fa-solid {{ $other['icon'] }}"></i>
                  </span>
                  <span class="chem-card-grade">{{ $other['grade'] }}</span>
                </div>
                <h3 class="chem-card-title">{{ $other['title'] }}</h3>
                <p class="chem-card-desc">{{ $other['description'] }}</p>
                <div class="chem-card-foot">
                  <span class="chem-card-badge">{{ $other['badge'] }}</span>
                  <span class="chem-card-play">O‘ynash <i class="fa-solid fa-play" aria-hidden="true"></i></span>
                </div>
              </a>
            @endforeach
          </div>
        </section>
      @endif
    </div>
  </main>

  @push('page_scripts')
    <script src="{{ app_public_asset('temp/js/chemistry-games.js') }}?v={{ app_asset_version('temp/js/chemistry-games.js') }}"></script>
  @endpush
</x-layouts.main>

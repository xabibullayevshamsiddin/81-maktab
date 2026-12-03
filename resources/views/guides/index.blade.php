<x-layouts.main title="{{ __('public.guides.page_title') }}" :description="__('public.seo.guides')">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/guides-public.css') }}?v={{ app_asset_version('temp/css/guides-public.css') }}" />
  @endpush

  @php
    $audienceFilters = ['' => __('public.guides.filter_all')];
    foreach (\App\Models\Guide::AUDIENCES as $aud) {
      $audienceFilters[$aud] = __('public.guides.audiences.'.$aud);
    }
    $filterUrl = fn (string $aud) => route('guides.index', array_filter(['for' => $aud, 'q' => $q]));
    $isFiltering = $q !== '' || $audience !== '';
  @endphp

  <section class="news-hero news-hero-v2 gd-hero" id="guides-hero">
    <div class="container">
      <div class="news-hero-grid gd-hero__grid prime-reveal">
        <div class="news-hero-text">
          <span class="badge"><i class="fa-solid fa-circle-play"></i> {{ __('public.guides.badge') }}</span>
          <h1>{{ __('public.guides.hero_title') }}</h1>
          <p>{{ __('public.guides.hero_text') }}</p>

          <form method="GET" action="{{ route('guides.index') }}" class="gd-search" role="search">
            @if ($audience !== '')
              <input type="hidden" name="for" value="{{ $audience }}">
            @endif
            <label class="gd-sr-only" for="gd-search-input">{{ __('public.guides.search_placeholder') }}</label>
            <i class="fa-solid fa-magnifying-glass gd-search__icon" aria-hidden="true"></i>
            <input id="gd-search-input" type="search" name="q" value="{{ $q }}" maxlength="100" placeholder="{{ __('public.guides.search_placeholder') }}" autocomplete="off">
            <button type="submit">{{ __('public.guides.search_button') }}</button>
          </form>
        </div>

        <div class="gd-hero__aside {{ auth()->check() ? '' : 'gd-hero__aside--guest' }}">
          <div class="gd-progress-card">
            @auth
              @if ($progress)
                <p class="gd-progress-card__label">{{ __('public.guides.progress_title') }}</p>
                <div class="gd-ring" role="img" aria-label="{{ $progress['percent'] }}%">
                  <svg viewBox="0 0 120 120" aria-hidden="true">
                    <circle class="gd-ring__track" cx="60" cy="60" r="52" pathLength="100"></circle>
                    <circle class="gd-ring__value" cx="60" cy="60" r="52" pathLength="100" stroke-dasharray="{{ $progress['percent'] }} 100"></circle>
                  </svg>
                  <span>{{ $progress['percent'] }}%</span>
                </div>
                <p class="gd-progress-card__text">{{ __('public.guides.progress_text', ['done' => $progress['done'], 'total' => $progress['total']]) }}</p>
                @if ($progress['next'])
                  <a href="{{ route('guides.show', $progress['next']) }}" class="gd-btn gd-btn--primary">
                    <i class="fa-solid fa-play" aria-hidden="true"></i>
                    {{ __('public.guides.continue') }}: {{ \Illuminate\Support\Str::limit($progress['next']->title, 36) }}
                  </a>
                @else
                  <p class="gd-progress-card__done"><i class="fa-solid fa-trophy" aria-hidden="true"></i> {{ __('public.guides.progress_done') }}</p>
                @endif
              @else
                <i class="fa-solid fa-clapperboard gd-progress-card__icon" aria-hidden="true"></i>
                <p class="gd-progress-card__text">{{ __('public.guides.total_count', ['count' => $total]) }}</p>
              @endif
            @else
              <i class="fa-solid fa-list-check gd-progress-card__icon" aria-hidden="true"></i>
              <p class="gd-progress-card__label">{{ __('public.guides.total_count', ['count' => $total]) }}</p>
              <p class="gd-progress-card__text">{{ __('public.guides.login_for_progress') }}</p>
              <a href="{{ route('login') }}" class="gd-btn gd-btn--primary">{{ __('public.common.login') }}</a>
            @endauth
          </div>
        </div>
      </div>
    </div>
  </section>

  <main class="gd-main" id="guides">
    <div class="container">
      <nav class="gd-chips" aria-label="{{ __('public.guides.filter_label') }}">
        @foreach ($audienceFilters as $key => $label)
          <a href="{{ $filterUrl($key) }}"
             class="gd-chip {{ $audience === $key ? 'is-active' : '' }}"
             @if ($audience === $key) aria-current="true" @endif>
            {{ $label }}
            @if ($key !== '' && $key === $userAudience)
              <span class="gd-chip__tag">{{ __('public.guides.for_you') }}</span>
            @endif
          </a>
        @endforeach
      </nav>

      @if ($isFiltering)
        <div class="gd-result-bar">
          <span>{{ __('public.guides.found', ['count' => $found]) }}</span>
          <a href="{{ route('guides.index') }}" class="gd-link"><i class="fa-solid fa-xmark" aria-hidden="true"></i> {{ __('public.guides.clear') }}</a>
        </div>
      @endif

      @if ($groups->count() > 1)
        <nav class="gd-toc" aria-label="{{ __('public.guides.page_title') }}">
          @foreach ($groups as $group)
            @php $cat = $group['category']; @endphp
            <a href="#gd-cat-{{ $cat?->id ?? 'other' }}" class="gd-toc__item">
              <i class="{{ $cat ? $cat->iconClass() : 'fa-solid fa-layer-group' }}" aria-hidden="true"></i>
              {{ $cat ? $cat->localizedName() : __('public.guides.uncategorized') }}
              <span>{{ $group['guides']->count() }}</span>
            </a>
          @endforeach
        </nav>
      @endif

      @forelse ($groups as $group)
        @php $cat = $group['category']; @endphp
        <section class="gd-group" id="gd-cat-{{ $cat?->id ?? 'other' }}" aria-labelledby="gd-cat-title-{{ $cat?->id ?? 'other' }}">
          <header class="gd-group__head">
            <span class="gd-group__icon"><i class="{{ $cat ? $cat->iconClass() : 'fa-solid fa-layer-group' }}" aria-hidden="true"></i></span>
            <h2 id="gd-cat-title-{{ $cat?->id ?? 'other' }}">{{ $cat ? $cat->localizedName() : __('public.guides.uncategorized') }}</h2>
            <span class="gd-group__count">{{ __('public.guides.total_count', ['count' => $group['guides']->count()]) }}</span>
          </header>

          <div class="gd-grid">
            @foreach ($group['guides'] as $item)
              @include('guides.partials.card', ['guide' => $item, 'watched' => in_array($item->id, $watchedIds, true)])
            @endforeach
          </div>
        </section>
      @empty
        <div class="gd-empty">
          <i class="fa-solid {{ $isFiltering ? 'fa-magnifying-glass' : 'fa-film' }}" aria-hidden="true"></i>
          @if ($isFiltering)
            <p>{{ __('public.guides.empty_search') }}</p>
            <a href="{{ route('guides.index') }}" class="gd-btn">{{ __('public.guides.clear') }}</a>
          @else
            <h2>{{ __('public.guides.empty_title') }}</h2>
            <p>{{ __('public.guides.empty_text') }}</p>
          @endif
        </div>
      @endforelse

      @if ($total > 0)
        <p class="gd-ai-hint"><i class="fa-solid fa-robot" aria-hidden="true"></i> {{ __('public.guides.ask_ai_hint') }}</p>
      @endif
    </div>
  </main>
</x-layouts.main>

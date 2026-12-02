@php
  $gSlug = (string) ($game['slug'] ?? '');
  $gTitle = (string) ($game['title'] ?? '');
  $gDesc = trim(strip_tags((string) ($game['description'] ?? '')));
  $gCat = $game['category']['name'] ?? null;
  $gCatColor = \App\Support\DavraGameVisuals::normalizeTone($game['category']['color'] ?? null);
  $gCatIconClass = \App\Support\DavraGameVisuals::subjectIconClass($game['category']['icon'] ?? null);
  $gTplKey = (string) ($game['template'] ?? 'quiz');
  $gTpl = (string) ($game['template_name'] ?? $gTplKey);
  $gItems = (int) ($game['item_count'] ?? 0);
  $gPlays = (int) ($game['plays_count'] ?? 0);
  $gCover = $game['cover_url'] ?? null;
  $gAuthor = $game['author']['name'] ?? null;
  $gSupportsTeam = \App\Support\DavraGameVisuals::supportsTeam($gTplKey);
  $visual = \App\Support\DavraGameVisuals::forTemplate($gTplKey, $game['theme'] ?? null);
  $cardIndex = isset($index) ? (int) $index : 0;
@endphp

<article class="game-card gm-theme-{{ $visual['theme'] }} gm-anim-{{ $visual['anim'] }}" style="--card-i: {{ $cardIndex }};">
  <a href="{{ route('games.show', ['slug' => $gSlug]) }}" class="game-card-cover" aria-label="{{ $gTitle }}">
    @if(!empty($gCover))
      <img src="{{ $gCover }}" alt="{{ $gTitle }}" loading="lazy" />
    @else
      <span class="gm-cover-orb gm-cover-orb--1" aria-hidden="true"></span>
      <span class="gm-cover-orb gm-cover-orb--2" aria-hidden="true"></span>
      <span class="gm-cover-spark gm-cover-spark--1" aria-hidden="true"></span>
      <span class="gm-cover-spark gm-cover-spark--2" aria-hidden="true"></span>
      <span class="gm-cover-spark gm-cover-spark--3" aria-hidden="true"></span>
      <span class="gm-cover-icon" aria-hidden="true">{!! $visual['svg'] !!}</span>
    @endif

    <div class="game-card-badges">
      @if($gTpl !== '')
        <span class="game-pill game-pill--tpl">
          <span class="game-pill-svg" aria-hidden="true">{!! $visual['badge_svg'] !!}</span>
          <span>{{ $gTpl }}</span>
        </span>
      @endif
      <span class="game-pill game-pill--plays" title="{{ __('public.games.plays_count', ['count' => number_format($gPlays)]) }}">
        <i class="fa-solid fa-play"></i>
        <span>{{ number_format($gPlays) }}</span>
      </span>
    </div>
  </a>

  <div class="game-card-body">
    <h3 class="game-card-title">
      <a href="{{ route('games.show', ['slug' => $gSlug]) }}">{{ $gTitle }}</a>
    </h3>

    @if(!empty($showDescription))
      <p class="game-card-desc">
        {{ $gDesc !== '' ? \Illuminate\Support\Str::limit($gDesc, 130) : ($gCat ? $gCat . ' — ' . $gTpl : $gTpl) }}
      </p>
    @endif

    <div class="game-card-tags">
      @if($gCat)
        <span class="gm-tag gm-tone-{{ $gCatColor }}">
          <i class="{{ $gCatIconClass }}" aria-hidden="true"></i>
          <span>{{ $gCat }}</span>
        </span>
      @endif
      @if($gSupportsTeam)
        <span class="gm-tag gm-tag--team" title="{{ __('public.games.team_filter_label') }}">
          <i class="fa-solid fa-users" aria-hidden="true"></i>
          <span>{{ __('public.games.team_badge') }}</span>
        </span>
      @endif
      @if($gItems > 0)
        <span class="game-card-meta-chip">
          <i class="fa-solid fa-list-check" aria-hidden="true"></i>
          <span>{{ __('public.games.items_count', ['count' => $gItems]) }}</span>
        </span>
      @endif
      @if($gAuthor)
        <span class="game-card-author" title="{{ $gAuthor }}">
          <i class="fa-regular fa-circle-user" aria-hidden="true"></i>
          <span>{{ \Illuminate\Support\Str::limit($gAuthor, 18) }}</span>
        </span>
      @endif
    </div>

    <a href="{{ route('games.show', ['slug' => $gSlug]) }}" class="game-card-play">
      <i class="fa-solid fa-play"></i>
      <span>{{ __('public.games.play_button') }}</span>
      <i class="fa-solid fa-arrow-right game-card-play-arrow" aria-hidden="true"></i>
    </a>
  </div>
</article>

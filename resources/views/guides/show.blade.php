<x-layouts.main :title="$guide->title.' — '.__('public.guides.page_title')" :description="$guide->summary">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/guides-public.css') }}?v={{ app_asset_version('temp/css/guides-public.css') }}" />
  @endpush

  @php
    $video = $guide->video();
    $cover = $guide->coverUrl();
    $chapters = $guide->chapterList();
    $bodyHtml = \App\Support\GuideText::toHtml($guide->body);
    $percent = $guide->helpfulPercent();
    $canEdit = auth()->check() && auth()->user()->canManageContent();
    $seekable = $video && in_array($video['type'], ['file', 'youtube'], true);
  @endphp

  <main class="gd-main gd-show" id="guide"
        data-watched-url="{{ route('guides.watched', $guide) }}"
        data-is-auth="{{ auth()->check() ? '1' : '0' }}">
    <div class="container">
      <nav class="gd-breadcrumb" aria-label="breadcrumb">
        <a href="{{ route('guides.index') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ __('public.guides.back_to_list') }}</a>
        @if ($guide->category)
          <span aria-hidden="true">/</span>
          <a href="{{ route('guides.index') }}#gd-cat-{{ $guide->category->id }}">{{ $guide->category->localizedName() }}</a>
        @endif
      </nav>

      @if (! $guide->is_published)
        <p class="gd-notice"><i class="fa-solid fa-eye-slash" aria-hidden="true"></i> {{ __('public.guides.draft_notice') }}</p>
      @endif

      <div class="gd-show__grid">
        <article class="gd-show__main">
          <div class="gd-player {{ $video ? 'gd-player--'.$video['type'] : 'gd-player--none' }}">
            @if (! $video)
              <div class="gd-player__empty">
                <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
                <p>{{ __('public.guides.no_video') }}</p>
              </div>
            @elseif ($video['type'] === 'file')
              <video class="gd-player__video" id="gd-video" controls playsinline preload="metadata"
                     @if ($cover) poster="{{ $cover }}" @endif>
                <source src="{{ $video['src'] }}" type="{{ $video['mime'] }}">
                {{ __('public.guides.browser_no_video') }}
              </video>
            @elseif ($video['type'] === 'link')
              <div class="gd-player__empty">
                <i class="fa-solid fa-film" aria-hidden="true"></i>
                <a class="gd-btn gd-btn--primary" href="{{ $video['src'] }}" target="_blank" rel="noopener noreferrer">
                  <i class="fa-solid fa-up-right-from-square" aria-hidden="true"></i> {{ __('public.guides.open_video') }}
                </a>
              </div>
            @else
              <div class="gd-player__frame">
                <a id="gd-video-launch" class="gd-player__launch" href="{{ $guide->video_url }}" target="_blank" rel="noopener noreferrer">
                  @if ($cover)
                    <img src="{{ $cover }}" alt="" decoding="async" loading="lazy">
                  @endif
                  <span class="gd-btn gd-btn--primary">
                    <i class="fa-solid fa-play" aria-hidden="true"></i> {{ __('public.guides.open_video') }}
                  </span>
                </a>
                <template id="gd-iframe-template">
                  <iframe id="gd-iframe"
                          data-base-src="{{ $video['src'] }}"
                          data-provider="{{ $video['type'] }}"
                          title="{{ $guide->title }}"
                          allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                          allowfullscreen
                          referrerpolicy="strict-origin-when-cross-origin"></iframe>
                </template>
              </div>
            @endif
          </div>
          @if ($video && $video['type'] === 'telegram')
            <p class="gd-player__note">
              <i class="fa-brands fa-telegram" aria-hidden="true"></i> {{ __('public.guides.telegram_note') }}
              <a href="{{ $guide->video_url }}" target="_blank" rel="noopener noreferrer">{{ __('public.guides.open_video') }}</a>
            </p>
          @endif

          <header class="gd-show__head">
            <h1>{{ $guide->title }}</h1>
            <div class="gd-show__meta">
              @if ($guide->category)
                <span><i class="{{ $guide->category->iconClass() }}" aria-hidden="true"></i> {{ $guide->category->localizedName() }}</span>
              @endif
              @if ($guide->durationLabel())
                <span><i class="fa-regular fa-clock" aria-hidden="true"></i> {{ $guide->durationLabel() }}</span>
              @endif
              <span><i class="fa-regular fa-eye" aria-hidden="true"></i> {{ __('public.guides.views', ['count' => $guide->views]) }}</span>
              @if ($position)
                <span><i class="fa-solid fa-list-ol" aria-hidden="true"></i> {{ __('public.guides.position', ['current' => $position, 'total' => $totalCount]) }}</span>
              @endif
            </div>
            <div class="gd-show__tags">
              @if ($guide->isForEveryone())
                <span class="gd-tag">{{ __('public.guides.everyone') }}</span>
              @else
                @foreach ($guide->audienceList() as $aud)
                  <span class="gd-tag">{{ __('public.guides.audiences.'.$aud) }}</span>
                @endforeach
              @endif
            </div>
          </header>

          <p class="gd-show__lead">{{ $guide->summary }}</p>

          <div class="gd-show__actions">
            @auth
              @if ($guide->is_published)
                <form method="POST" action="{{ route('guides.watched', $guide) }}" class="js-gd-watched" data-ajax="1">
                  @csrf
                  <button type="submit" class="gd-btn {{ $isWatched ? 'gd-btn--done' : 'gd-btn--primary' }}"
                          aria-pressed="{{ $isWatched ? 'true' : 'false' }}"
                          data-label-on="{{ __('public.guides.watched') }}"
                          data-label-off="{{ __('public.guides.mark_watched') }}">
                    <i class="fa-solid {{ $isWatched ? 'fa-circle-check' : 'fa-check' }}" aria-hidden="true"></i>
                    <span>{{ $isWatched ? __('public.guides.watched') : __('public.guides.mark_watched') }}</span>
                  </button>
                </form>
              @endif
            @else
              <a href="{{ route('login') }}" class="gd-link"><i class="fa-solid fa-right-to-bracket" aria-hidden="true"></i> {{ __('public.guides.login_for_progress') }}</a>
            @endauth
            @if ($canEdit)
              <a href="{{ route('admin.guides.edit', $guide) }}" class="gd-btn"><i class="fa-solid fa-pen" aria-hidden="true"></i> {{ __('public.guides.edit') }}</a>
            @endif
          </div>

          @if ($bodyHtml !== '')
            <section class="gd-card-box gd-body" aria-labelledby="gd-steps-title">
              <h2 id="gd-steps-title">{{ __('public.guides.steps_title') }}</h2>
              <div class="gd-body__content">{!! $bodyHtml !!}</div>
            </section>
          @endif

          @if ($guide->is_published)
            <section class="gd-card-box gd-feedback js-gd-feedback" aria-live="polite">
              <p class="gd-feedback__q">{{ __('public.guides.helpful_question') }}</p>
              <div class="gd-feedback__btns">
                @foreach ([1 => ['helpful_yes', 'fa-thumbs-up'], 0 => ['helpful_no', 'fa-thumbs-down']] as $value => [$labelKey, $icon])
                  <form method="POST" action="{{ route('guides.feedback', $guide) }}" data-ajax="1">
                    @csrf
                    <input type="hidden" name="helpful" value="{{ $value }}">
                    <button type="submit" class="gd-btn {{ $vote !== null && $vote === (bool) $value ? 'is-selected' : '' }}"
                            aria-pressed="{{ $vote !== null && $vote === (bool) $value ? 'true' : 'false' }}"
                            data-vote="{{ $value }}">
                      <i class="fa-regular {{ $icon }}" aria-hidden="true"></i> {{ __('public.guides.'.$labelKey) }}
                    </button>
                  </form>
                @endforeach
              </div>
              <p class="gd-feedback__stats" data-template="{{ __('public.guides.helpful_stats', ['percent' => '__P__']) }}" @if ($percent === null) hidden @endif>
                {{ $percent !== null ? __('public.guides.helpful_stats', ['percent' => $percent]) : '' }}
              </p>
            </section>
          @endif

          <nav class="gd-pager" aria-label="{{ __('public.guides.prev') }} / {{ __('public.guides.next') }}">
            @if ($prev)
              <a href="{{ route('guides.show', $prev) }}" class="gd-pager__link gd-pager__link--prev" rel="prev">
                <span class="gd-pager__dir"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ __('public.guides.prev') }}</span>
                <span class="gd-pager__title">{{ $prev->title }}</span>
              </a>
            @else
              <span></span>
            @endif
            @if ($next)
              <a href="{{ route('guides.show', $next) }}" class="gd-pager__link gd-pager__link--next" rel="next">
                <span class="gd-pager__dir">{{ __('public.guides.next') }} <i class="fa-solid fa-arrow-right" aria-hidden="true"></i></span>
                <span class="gd-pager__title">{{ $next->title }}</span>
              </a>
            @endif
          </nav>
        </article>

        <aside class="gd-show__side">
          @if ($chapters !== [])
            <section class="gd-card-box gd-chapters" aria-labelledby="gd-chapters-title">
              <h2 id="gd-chapters-title"><i class="fa-solid fa-list" aria-hidden="true"></i> {{ __('public.guides.chapters') }}</h2>
              @if ($seekable)
                <p class="gd-chapters__hint">{{ __('public.guides.chapters_hint') }}</p>
              @endif
              <ol>
                @foreach ($chapters as $chapter)
                  <li>
                    @if ($seekable)
                      <button type="button" class="gd-chapter js-gd-chapter" data-time="{{ $chapter['t'] }}">
                        <span class="gd-chapter__time">{{ $chapter['time'] }}</span>
                        <span>{{ $chapter['label'] }}</span>
                      </button>
                    @else
                      <span class="gd-chapter">
                        <span class="gd-chapter__time">{{ $chapter['time'] }}</span>
                        <span>{{ $chapter['label'] }}</span>
                      </span>
                    @endif
                  </li>
                @endforeach
              </ol>
            </section>
          @endif

          @if ($related->isNotEmpty())
            <section class="gd-card-box gd-related" aria-labelledby="gd-related-title">
              <h2 id="gd-related-title">{{ __('public.guides.related') }}</h2>
              <ul>
                @foreach ($related as $item)
                  <li>
                    <a href="{{ route('guides.show', $item) }}" class="gd-related__item">
                      <span class="gd-related__icon {{ in_array($item->id, $watchedIds, true) ? 'is-watched' : '' }}">
                        <i class="fa-solid {{ in_array($item->id, $watchedIds, true) ? 'fa-check' : 'fa-play' }}" aria-hidden="true"></i>
                      </span>
                      <span>
                        <span class="gd-related__title">{{ $item->title }}</span>
                        @if ($item->durationLabel())
                          <span class="gd-related__meta">{{ $item->durationLabel() }}</span>
                        @endif
                      </span>
                    </a>
                  </li>
                @endforeach
              </ul>
            </section>
          @endif

          <p class="gd-ai-hint"><i class="fa-solid fa-robot" aria-hidden="true"></i> {{ __('public.guides.ask_ai_hint') }}</p>
        </aside>
      </div>
    </div>
  </main>

  @push('page_scripts')
    <script src="{{ app_public_asset('temp/js/guides-public.js') }}?v={{ app_asset_version('temp/js/guides-public.js') }}" defer></script>
  @endpush
</x-layouts.main>

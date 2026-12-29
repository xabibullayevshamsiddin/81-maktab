<figure class="school-campus" data-campus data-state="poster"
        data-play-label="{{ __('public.about.campus_play') }}"
        data-pause-label="{{ __('public.about.campus_pause') }}">
  <div class="campus-viewport" data-campus-viewport role="group" aria-label="{{ __('public.about.campus_alt') }}">
    <img class="campus-poster"
         src="{{ app_public_asset('temp/img/about-campus.png') }}?v={{ app_asset_version('temp/img/about-campus.png') }}"
         width="960" height="800" alt="" decoding="async" fetchpriority="high" />
  </div>
  <figcaption class="campus-caption">
    <div class="campus-caption-text">
      <strong>81-IDUM</strong>
      <span>{{ __('public.about.campus_caption') }}</span>
    </div>
    <a class="campus-enter" href="{{ route('school.tour') }}">{{ __('public.tour.enter') }}</a>
    <div class="campus-controls" data-campus-controls hidden role="group" aria-label="{{ __('public.about.campus_controls') }}">
      <button type="button" data-campus-turn="-1" aria-label="{{ __('public.about.campus_left') }}" title="{{ __('public.about.campus_left') }}"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i></button>
      <button type="button" data-campus-motion aria-pressed="false" aria-label="{{ __('public.about.campus_play') }}" title="{{ __('public.about.campus_play') }}"><i class="fa-solid fa-play" aria-hidden="true"></i></button>
      <button type="button" data-campus-turn="1" aria-label="{{ __('public.about.campus_right') }}" title="{{ __('public.about.campus_right') }}"><i class="fa-solid fa-arrow-right" aria-hidden="true"></i></button>
      <button type="button" data-campus-reset aria-label="{{ __('public.about.campus_reset') }}" title="{{ __('public.about.campus_reset') }}"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i></button>
    </div>
  </figcaption>
  <span class="campus-help" id="campus-help">{{ __('public.about.campus_help') }}</span>
</figure>

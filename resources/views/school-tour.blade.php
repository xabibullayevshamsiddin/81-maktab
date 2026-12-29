@php
  $asset = fn (string $path) => app_public_asset($path).'?v='.app_asset_version($path);
  $places = ['sky', 'yard', 'foyer', 'corridor', 'classroom', 'gym', 'hall', 'canteen'];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
  <title>{{ __('public.tour.page_title') }}</title>
  <meta name="description" content="{{ __('public.tour.description') }}" />
  <meta name="theme-color" content="#10273a" />
  <link rel="canonical" href="{{ route('school.tour') }}" />
  <meta property="og:title" content="{{ __('public.tour.page_title') }}" />
  <meta property="og:description" content="{{ __('public.tour.description') }}" />
  <meta property="og:type" content="website" />
  <meta property="og:url" content="{{ route('school.tour') }}" />
  <meta property="og:image" content="{{ url('temp/img/tour/preview.jpg') }}" />
  <link rel="icon" type="image/png" sizes="32x32" href="{{ $asset('temp/img/favicon-32.png') }}" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  {{-- A slow font server must not hold up the scene. --}}
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700&display=swap" media="print" onload="this.media='all'" />
  <link rel="stylesheet" href="{{ $asset('temp/css/school-tour.css') }}" />
</head>
<body>
  <main class="tour" data-tour data-state="loading" data-place="sky"
        data-photos="{{ app_public_asset('temp/img/tour') }}"
        data-version="{{ app_asset_version('temp/js/school-tour.js') }}">
    <canvas role="img" aria-label="{{ __('public.tour.canvas') }}"></canvas>

    <header class="tour-head">
      <a class="tour-back" href="{{ route('about') }}">
        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M15 5l-7 7 7 7" /></svg>
        <span>{{ __('public.tour.back') }}</span>
      </a>
      <h1>{{ __('public.tour.title') }}</h1>
    </header>

    <nav class="tour-places" aria-label="{{ __('public.tour.places_label') }}">
      @foreach ($places as $place)
        <button type="button" data-place="{{ $place }}" aria-pressed="{{ $place === 'sky' ? 'true' : 'false' }}">{{ __('public.tour.places.'.$place) }}</button>
      @endforeach
    </nav>

    <div class="tour-tools">
      <div class="tour-times" role="group" aria-label="{{ __('public.tour.time_label') }}">
        <button type="button" data-time="day" aria-pressed="false" aria-label="{{ __('public.tour.times.day') }}" title="{{ __('public.tour.times.day') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4.2" /><path d="M12 2.5v2.6M12 18.9v2.6M2.5 12h2.6M18.9 12h2.6M5.3 5.3l1.8 1.8M16.9 16.9l1.8 1.8M5.3 18.7l1.8-1.8M16.9 7.1l1.8-1.8" /></svg></button>
        <button type="button" data-time="dusk" aria-pressed="false" aria-label="{{ __('public.tour.times.dusk') }}" title="{{ __('public.tour.times.dusk') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 16a5 5 0 0 1 10 0M2.5 16h19M6 20h12M12 4v4M4.8 8.8l1.7 1.7M19.2 8.8l-1.7 1.7" /></svg></button>
        <button type="button" data-time="night" aria-pressed="false" aria-label="{{ __('public.tour.times.night') }}" title="{{ __('public.tour.times.night') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19.5 14.2A8 8 0 0 1 9.8 4.5a8 8 0 1 0 9.7 9.7z" /></svg></button>
      </div>
      <button type="button" class="tour-full" data-full aria-label="{{ __('public.tour.fullscreen') }}" title="{{ __('public.tour.fullscreen') }}"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 9V4h5M20 9V4h-5M4 15v5h5M20 15v5h-5" /></svg></button>
    </div>

    <div class="tour-stick" data-stick aria-hidden="true"><i></i></div>

    <p class="tour-hint tour-hint-sky">{{ __('public.tour.hint_sky') }}</p>
    <p class="tour-hint tour-hint-walk"><span class="for-mouse">{{ __('public.tour.hint_walk') }}</span><span class="for-touch">{{ __('public.tour.hint_walk_touch') }}</span></p>

    <div class="tour-cover" role="status">
      <p class="tour-cover-name">{{ __('public.tour.title') }}</p>
      <p class="tour-cover-load">{{ __('public.tour.loading') }}</p>
      <div class="tour-cover-fail">
        <p>{{ __('public.tour.failed') }}</p>
        <a href="{{ route('about') }}">{{ __('public.tour.back') }}</a>
      </div>
    </div>
  </main>
  <script type="module" src="{{ $asset('temp/js/school-tour.js') }}"></script>
  <noscript><style>.tour{display:none}</style><p>{{ __('public.tour.failed') }} <a href="{{ route('about') }}">{{ __('public.tour.back') }}</a></p></noscript>
</body>
</html>

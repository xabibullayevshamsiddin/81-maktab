@php
  $cover = $guide->coverUrl();
  $video = $guide->video();
  $duration = $guide->durationLabel();
@endphp
<a href="{{ route('guides.show', $guide) }}" class="gd-card {{ $watched ? 'is-watched' : '' }}">
  <span class="gd-card__media">
    @if ($cover)
      <img src="{{ $cover }}" alt="" loading="lazy" decoding="async">
    @else
      <span class="gd-card__placeholder"><i class="{{ $guide->category?->iconClass() ?? 'fa-solid fa-circle-play' }}" aria-hidden="true"></i></span>
    @endif
    @if ($video)
      <span class="gd-card__play" aria-hidden="true"><i class="fa-solid fa-play"></i></span>
    @endif
    @if ($duration)
      <span class="gd-card__duration">{{ $duration }}</span>
    @endif
    @if ($watched)
      <span class="gd-card__watched"><i class="fa-solid fa-check" aria-hidden="true"></i> {{ __('public.guides.watched') }}</span>
    @endif
  </span>
  <span class="gd-card__body">
    <span class="gd-card__title">{{ $guide->title }}</span>
    <span class="gd-card__summary">{{ $guide->summary }}</span>
    <span class="gd-card__meta">
      @if ($guide->isForEveryone())
        <span class="gd-tag">{{ __('public.guides.everyone') }}</span>
      @else
        @foreach ($guide->audienceList() as $aud)
          <span class="gd-tag">{{ __('public.guides.audiences.'.$aud) }}</span>
        @endforeach
      @endif
      <span class="gd-card__views"><i class="fa-regular fa-eye" aria-hidden="true"></i> {{ $guide->views }}</span>
    </span>
  </span>
</a>

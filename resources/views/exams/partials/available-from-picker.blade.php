@php
  $availableFromValue = old('available_from', isset($exam) && $exam->available_from ? $exam->available_from->format('Y-m-d H:i') : '');
  $wdShort = __('public.calendar.weekdays_short');
  $fpWeekdaysShorthand = [
    $wdShort[6] ?? 'Ya',
    $wdShort[0] ?? 'Du',
    $wdShort[1] ?? 'Se',
    $wdShort[2] ?? 'Ch',
    $wdShort[3] ?? 'Pa',
    $wdShort[4] ?? 'Ju',
    $wdShort[5] ?? 'Sha',
  ];
  $fpMonthsLong = array_values(__('public.calendar.month_names'));
  $flatpickrLocale = [
    'firstDayOfWeek' => 1,
    'weekdays' => [
      'shorthand' => $fpWeekdaysShorthand,
      'longhand' => array_values(__('public.calendar.weekdays_long')),
    ],
    'months' => [
      'longhand' => $fpMonthsLong,
      'shorthand' => array_map(static fn ($m) => mb_substr($m, 0, 3), $fpMonthsLong),
    ],
  ];
@endphp

<div class="exam-field exam-field--date exam-field--schedule-calendar {{ $wrapperClass ?? '' }}">
  <label for="exam-available-from">{{ $label ?? __('cabinet.schedule.label') }}</label>
  <p class="exam-form-hint exam-form-hint--schedule-calendar">
    @isset($hintTop)
      {!! $hintTop !!}
    @else
      {{ __('cabinet.schedule.hint_before') }} <strong>{{ __('cabinet.schedule.hint_clock') }}</strong> {{ __('cabinet.schedule.hint_middle') }} <strong>{{ __('cabinet.schedule.hint_zone') }}</strong> {{ __('cabinet.schedule.hint_after') }}<code class="exam-tz-code">Asia/Tashkent</code>).
    @endisset
  </p>
  <div
    class="exam-inline-calendar-wrap"
    id="exam-available-from-wrap"
    data-default="{{ $availableFromValue }}"
    data-locale='@json($flatpickrLocale)'
  >
    <div class="exam-calendar-actions">
      <button type="button" class="btn btn-sm btn-outline exam-clear-date" id="exam-clear-available-from">
        {{ __('cabinet.schedule.clear') }}
      </button>
    </div>
    <input
      id="exam-available-from"
      type="text"
      name="available_from"
      value="{{ $availableFromValue }}"
      autocomplete="off"
      readonly
      placeholder="{{ __('cabinet.schedule.placeholder') }}"
    >
  </div>
  <p class="exam-form-hint exam-form-hint--compact">
    <strong>{{ __('cabinet.schedule.optional') }}</strong> {{ __('cabinet.schedule.optional_hint') }}
  </p>
  @error('available_from')
    <p class="exam-form-error">{{ $message }}</p>
  @enderror
</div>

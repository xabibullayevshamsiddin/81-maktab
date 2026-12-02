<x-layouts.main :title="__('public.exam.start_page_title', ['title' => $exam->title])">
  <main class="news exam-page exam-start-page">
    <div class="exam-page-inner" style="max-width: 560px;">
      <header class="exam-hero">
        <span class="exam-hero-badge">
          <i class="fa-solid fa-play"></i>
          {{ __('public.exam.prep_badge') }}
        </span>
        <h1 class="exam-title">{{ $exam->title }}</h1>
        <p class="exam-hero-lead">
          {!! __('public.exam.duration_line', ['minutes' => $exam->duration_minutes]) !!} ·
          {!! __('public.exam.points_line', ['points' => $exam->total_points ?? '-']) !!} ·
          {!! __('public.exam.questions_line', ['count' => $exam->required_questions ?? '-']) !!}
        </p>
        <p class="exam-hero-lead exam-hero-hint u-mt-8" style="font-size:0.95rem;">
          <i class="fa-solid fa-users"></i>
          {{ __('public.exam.allowed_grades', ['grades' => $exam->allowedGradesLabel()]) }}
        </p>
        @if($exam->hasParticipantLimit())
          <p class="exam-hero-lead exam-hero-hint" style="font-size:0.9rem;margin-top:6px;{{ $exam->isParticipantLimitReached() ? 'color:var(--red-600);' : '' }}">
            <i class="fa-solid fa-user-group"></i>
            Ishtirokchilar: {{ $exam->participantLimitLabel() }}
            @if($exam->remainingSlots() !== null && $exam->remainingSlots() > 0 && ! $exam->isParticipantLimitReached())
              <span style="opacity:0.7;">(qolgan: {{ $exam->remainingSlots() }} ta o'rin)</span>
            @endif
          </p>
        @endif
      </header>

      <article class="exam-card u-text-center">
        @if($existing && ($existing->status === 'submitted' || $existing->status === 'expired'))
          <p class="u-text-muted" style="margin:0 0 16px;">{{ __('public.exam.already_submitted') }}</p>
          <a href="{{ route('exam.result.show', $existing) }}" class="btn">
            {{ __('public.exam.view_result') }}
            <i class="fa-solid fa-chart-simple"></i>
          </a>
        @elseif($existing)
          <p class="u-text-muted" style="margin:0 0 16px;">{{ __('public.exam.in_progress') }}</p>
          <a href="{{ route('exam.session', $existing) }}" class="btn">
            {{ __('public.exam.continue') }}
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        @elseif(!($canStartNow ?? true))
          <p class="u-fs-15 u-text-body u-lh-normal" style="margin:0 0 12px;">
            <i class="fa-regular fa-calendar-days u-mr-6" style="opacity:0.85;"></i>
            {!! __('public.exam.scheduled_start', ['date' => $exam->availableFromLabel()]) !!}
          </p>
          <p class="u-m-0 u-fs-14 u-text-muted">{{ __('public.exam.scheduled_wait') }}</p>
        @else
          <form action="{{ route('exam.start', $exam) }}" method="POST">
            @csrf
            <button type="submit" class="btn u-w-full u-justify-center">
              {{ __('public.exam.start_button') }}
              <i class="fa-solid fa-bolt"></i>
            </button>
          </form>
          <p class="u-fs-12 u-text-muted u-lh-normal" style="margin:16px 0 0;">
            {{ __('public.exam.start_notice') }}
          </p>
        @endif

        <div style="margin-top:22px;">
          <a href="{{ route('exam.index') }}" class="btn btn-outline">&larr; {{ __('public.exam.back_to_list') }}</a>
        </div>
      </article>
    </div>
  </main>
</x-loyouts.main>

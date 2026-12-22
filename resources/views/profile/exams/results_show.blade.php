<x-layouts.main :title="__('public.profile_results.detail_page_title')">
@push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/profile-results.css') }}?v={{ app_asset_version('temp/css/profile-results.css') }}">
@endpush

@php
    $isTeacherViewer = auth()->user()->canManageExams() && $exam->ownsExam(auth()->user());
    $isOwnerViewer = (int) auth()->id() === (int) $result->user_id;
    $backLink = $isTeacherViewer ? route('profile.exams.results', ['exam_id' => $exam->id]) : route('profile.results.index');
    $backLabel = $isTeacherViewer ? __('public.profile_results.back_exams') : __('public.profile_results.back_results');
@endphp

<div class="container exam-public-container">
    <div class="results-header">
        <div class="results-breadcrumb">
            <a href="{{ $backLink }}">{{ $backLabel }}</a>
            <i class="fa-solid fa-chevron-right" style="font-size: 10px; opacity: 0.5; align-self: center;"></i>
            <span>{{ __('public.profile_results.detail_breadcrumb') }}</span>
        </div>
        <h1 class="results-title">
            {{ $result->user->name }} — {{ $exam->title }}
            @if($exam?->trashed())
                <span class="badge bg-danger ms-2" style="font-size: 12px; vertical-align: middle;">{{ __('public.profile_results.deleted_exam') }}</span>
            @endif
        </h1>
        <p class="text-muted">{!! __('public.profile_results.detail_intro', ['grade' => $result->user_grade ?? $result->user->grade ?? '—']) !!}</p>
    </div>

    @if($isOwnerViewer)
        <div class="profile-results-actions" style="margin-bottom: 18px;">
            <a href="{{ route('profile.results.single.export', $result) }}" class="btn btn-sm btn-outline">
                <i class="fa-solid fa-file-csv"></i> {{ __('public.profile_results.export_single_detail') }}
            </a>
        </div>
    @endif

    <!-- Bento Stats Grid -->
    <div class="bento-grid">
        <div class="bento-card">
            <i class="fa-solid fa-calendar-check"></i>
            <span class="bento-label">{{ __('public.profile_results.started_at') }}</span>
            <span class="bento-value">{{ $result->started_at?->format('d.m.Y H:i') }}</span>
        </div>
        <div class="bento-card">
            <i class="fa-solid fa-clock-rotate-left"></i>
            <span class="bento-label">{{ __('public.profile_results.finished_at') }}</span>
            <span class="bento-value">{{ $result->submitted_at?->format('d.m.Y H:i') ?? __('public.profile_results.not_finished') }}</span>
        </div>
        <div class="bento-card">
            <i class="fa-solid fa-graduation-cap"></i>
            <span class="bento-label">{{ __('cabinet.result_show.grade') }}</span>
            <span class="bento-value">{{ $result->user_grade ?? $result->user->grade ?? '—' }}@if($result->variant) · {{ __('cabinet.questions.variant_n', ['n' => $result->variant]) }} @endif</span>
        </div>
        <div class="bento-card">
            <i class="fa-solid fa-circle-info"></i>
            <span class="bento-label">{{ __('cabinet.result_show.status') }}</span>
            <span class="bento-value">
                @php
                    $statusLabel = match($result->status) {
                        'submitted' => __('cabinet.results.status_submitted'),
                        'expired' => __('cabinet.results.status_expired'),
                        'started' => __('cabinet.results.status_started'),
                        default => $result->status
                    };
                @endphp
                {{ $statusLabel }}
            </span>
        </div>
        <div class="bento-card">
            <i class="fa-solid fa-award"></i>
            <span class="bento-label">{{ __('cabinet.result_show.collected') }}</span>
            <span class="bento-value">{{ $result->points_earned }} / {{ $result->points_max ?? ($exam?->total_points ?? 0) }}</span>
        </div>
        <div class="bento-card">
            <i class="fa-solid fa-shield-virus"></i>
            <span class="bento-label">{{ __('cabinet.result_show.violations') }}</span>
            <span class="bento-value">{{ __('cabinet.result_show.violations_count', ['count' => $result->rule_violation_count]) }}</span>
        </div>
        <div class="bento-card">
            <i class="fa-solid fa-check-double"></i>
            <span class="bento-label">{{ __('cabinet.result_show.final') }}</span>
            <span class="bento-value">
                @if($result->passed === null)
                    <span class="tag-pending">{{ __('cabinet.result_show.pending') }}</span>
                @elseif($result->passed)
                    <span class="tag-pass">{{ __('cabinet.result_show.passed') }}</span>
                @else
                    <span class="tag-fail">{{ __('cabinet.result_show.failed') }}</span>
                @endif
            </span>
        </div>
    </div>

    <!-- Exam Result Chart -->
    <div class="card border-0 shadow-sm mb-4 prime-reveal" style="border-radius: 16px; overflow: hidden; background: var(--surface);">
        <div class="card-body p-4 d-flex flex-column flex-md-row align-items-center justify-content-center gap-4">
            <div style="width: 200px; height: 200px; position: relative;">
                <canvas id="examResultChart"></canvas>
                <div style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); text-align: center; line-height: 1.2;">
                    @php $pct = $result->points_max > 0 ? round($result->points_earned / $result->points_max * 100) : 0; @endphp
                    <span style="font-size: 24px; font-weight: 800; color: var(--text);">{{ $pct }}%</span><br>
                    <span style="font-size: 11px; color: var(--text-muted); text-transform: uppercase;">{{ __('cabinet.result_show.result') }}</span>
                </div>
            </div>
            <div class="text-md-start text-center">
                <h3 class="fw-bold mb-2" style="color: var(--text);">{{ __('public.profile_results.stats_title') }}</h3>
                <p class="text-muted mb-3">{{ __('cabinet.result_show.stats_text') }}</p>
                <div class="d-flex flex-column gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span style="display:inline-block; width:12px; height:12px; border-radius:50%; background:#10b981;"></span>
                        <span class="fw-medium text-muted">{{ __('cabinet.result_show.correct_answers') }}</span>
                        <strong style="color: var(--text);">{{ __('cabinet.result_show.points_value', ['count' => $result->points_earned]) }}</strong>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span style="display:inline-block; width:12px; height:12px; border-radius:50%; background:#ef4444;"></span>
                        <span class="fw-medium text-muted">{{ __('cabinet.result_show.lost_points') }}</span>
                        <strong style="color: var(--text);">{{ __('cabinet.result_show.points_value', ['count' => max(0, ($result->points_max ?? 0) - $result->points_earned)]) }}</strong>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('page_scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const ctx = document.getElementById('examResultChart').getContext('2d');
            const earned = {{ $result->points_earned ?? 0 }};
            const lost = {{ max(0, ($result->points_max ?? 0) - ($result->points_earned ?? 0)) }};
            
            new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: @json([__('cabinet.result_show.collected'), __('cabinet.result_show.lost_points')]),
                    datasets: [{
                        data: [earned, lost],
                        backgroundColor: ['#10b981', '#ef4444'],
                        borderWidth: 0,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return ' ' + context.label + ': ' + context.raw + ' {{ __('cabinet.common.ball') }}';
                                }
                            }
                        }
                    }
                }
            });
        });
    </script>
    @endpush

    <div class="mb-4 d-flex justify-content-between align-items-center">
        <h4 class="mb-0 fw-bold" style="color: var(--primary);">{{ __('public.profile_results.answers_title') }}</h4>
        <a href="{{ $backLink }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> {{ __('cabinet.common.back') }}
        </a>
    </div>

    @foreach($result->answers as $index => $answer)
        @php
            $question = $answer->question;
            $isCorrect = $answer->isCorrectAnswer();
            $borderClass = $isCorrect ? 'border-success' : 'border-danger';
            if ($question->isTextType() && $answer->is_correct_override === null) {
                $borderClass = 'border-warning';
            }
        @endphp
        
        <div class="q-preview-card border-top border-4 {{ $borderClass }}">
            <div class="q-header">
                <div class="d-flex align-items-center gap-3">
                    <span class="q-number-badge">{{ $index + 1 }}</span>
                    <span class="text-uppercase fw-bold small text-muted">{{ __('cabinet.result_show.question') }}</span>
                </div>
                <div class="badge {{ $isCorrect ? 'bg-success' : 'bg-danger' }} bg-opacity-10 {{ $isCorrect ? 'text-success' : 'text-danger' }}">
                    {{ __('cabinet.result_show.points_value', ['count' => ($isCorrect ? $question->points : 0) . ' / ' . $question->points]) }}
                </div>
            </div>

            <div class="q-body">
                {!! \App\Support\ExamRichText::render($question->body) !!}
            </div>

            @if($question->isTextType())
                <div class="answer-comparison">
                    <div class="answer-box box-student">
                        <span class="answer-box-label">{{ __('cabinet.result_show.student_answer') }}</span>
                        <p class="mb-0" style="white-space: pre-wrap;">{{ $answer->text_answer ?? __('cabinet.result_show.no_answer') }}</p>
                    </div>
                    @if($question->model_answer)
                        <div class="answer-box box-correct">
                            <span class="answer-box-label">{{ __('cabinet.result_show.model_answer') }}</span>
                            <p class="mb-0" style="white-space: pre-wrap;">{{ $question->model_answer }}</p>
                        </div>
                    @endif
                </div>

                <div class="mt-4 pt-3 border-top">
                    @php
                        $isGraded = $answer->is_correct_override !== null;
                        $gradedAt = $answer->updated_at;
                        $lockMinutes = 10;
                        $isLocked = $isGraded && $gradedAt && $gradedAt->addMinutes($lockMinutes)->isPast();
                    @endphp

                    @if(auth()->user()->canManageExams() && $exam->ownsExam(auth()->user()))
                        <form action="{{ route('profile.exams.grade', [$result, $answer]) }}" method="POST">
                            @csrf
                            <div class="d-flex flex-wrap align-items-center gap-4">
                                <div>
                                    <label class="fw-bold text-muted small text-uppercase mb-2 d-block">{{ __('cabinet.result_show.grading') }}</label>
                                    <div class="grading-options">
                                        <label class="grading-radio-label {{ $isLocked ? 'disabled' : '' }}">
                                            <input type="radio" name="is_correct" value="1" 
                                                {{ $answer->is_correct_override === true ? 'checked' : '' }} 
                                                {{ $isLocked ? 'disabled' : '' }} required>
                                            <div class="grading-radio-card card-correct">
                                                <i class="fa-solid fa-check"></i> {{ __('cabinet.result_show.correct') }}
                                            </div>
                                        </label>
                                        <label class="grading-radio-label {{ $isLocked ? 'disabled' : '' }}">
                                            <input type="radio" name="is_correct" value="0" 
                                                {{ $answer->is_correct_override === false ? 'checked' : '' }} 
                                                {{ $isLocked ? 'disabled' : '' }} required>
                                            <div class="grading-radio-card card-incorrect">
                                                <i class="fa-solid fa-xmark"></i> {{ __('cabinet.result_show.incorrect') }}
                                            </div>
                                        </label>
                                    </div>
                                </div>

                                <div class="align-self-end">
                                    @if(!$isLocked)
                                        <button type="submit" class="btn btn-primary btn-sm px-4 py-2">
                                            <i class="fa-solid fa-floppy-disk me-2"></i> {{ $isGraded ? __('cabinet.result_show.update') : __('cabinet.common.save') }}
                                        </button>
                                    @else
                                        <div class="radio-lock-info text-danger fw-bold">
                                            <i class="fa-solid fa-lock"></i> 
                                            {{ __('cabinet.result_show.lock_info', ['minutes' => $lockMinutes]) }}
                                        </div>
                                    @endif
                                </div>
                            </div>

                            @if($isGraded && !$isLocked)
                                <div class="radio-lock-info mt-2">
                                    <i class="fa-solid fa-clock"></i> 
                                    {{ __('cabinet.result_show.lock_remaining', ['minutes' => max(0, 10 - (int) floor($gradedAt->diffInMinutes(now(), true)))]) }}
                                </div>
                            @endif
                        </form>
                    @else
                        @if($isGraded)
                            <div class="d-flex align-items-center gap-2">
                                <span class="fw-bold text-muted small text-uppercase">{{ __('cabinet.result_show.teacher_grade') }}</span>
                                @if($answer->is_correct_override)
                                    <span class="badge bg-success"><i class="fa-solid fa-check"></i> {{ __('cabinet.result_show.correct') }}</span>
                                @else
                                    <span class="badge bg-danger"><i class="fa-solid fa-xmark"></i> {{ __('cabinet.result_show.incorrect') }}</span>
                                @endif
                            </div>
                        @else
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-warning text-dark"><i class="fa-solid fa-clock"></i> {{ __('cabinet.result_show.checking') }}</span>
                                <span class="small text-muted">{{ __('cabinet.result_show.checking_hint') }}</span>
                            </div>
                        @endif
                    @endif
                </div>
            @else
                <div class="answer-box box-student">
                    <span class="answer-box-label">{{ __('cabinet.result_show.selected_option') }}</span>
                    <div class="d-flex align-items-center gap-2">
                        @php
                            // O'quvchi javoblarni aralashtirilgan tartibda ko'rgan: o'sha paytdagi harfni ko'rsatamiz.
                            $shownLabel = \App\Services\Exams\ExamAttemptPlanner::displayLabelFor(
                                $result,
                                (int) $answer->question_id,
                                $answer->option_id ? (int) $answer->option_id : null,
                                $answer->question?->options ?? collect()
                            );
                        @endphp
                        <span class="fw-bold">{{ $shownLabel ?? $answer->option?->label ?? '-' }}.</span>
                        <span>{!! \App\Support\ExamRichText::render($answer->option?->body ?? '') !!}</span>
                        @if($isCorrect)
                            <i class="fa-solid fa-circle-check text-success ms-auto"></i>
                        @else
                            <i class="fa-solid fa-circle-xmark text-danger ms-auto"></i>
                        @endif
                    </div>
                </div>
                @if(!$isCorrect)
                    <p class="mt-2 text-danger small fw-bold">
                        <i class="fa-solid fa-circle-exclamation me-1"></i> Noto'g'ri javob berilgan.
                    </p>
                @endif
            @endif
        </div>
    @endforeach

    <div class="mb-5"></div>
</div>
</x-loyouts.main>

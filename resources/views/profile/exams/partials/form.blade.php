@php
  $selectedAllowedGrades = normalize_school_grade_list(old('allowed_grades', isset($exam) ? $exam->allowedGradeItems() : []));
@endphp

<div class="exam-form-section">
  <h6 class="exam-form-section-title">{{ __('cabinet.form.main_plan') }}</h6>
  <div class="exam-field">
    <label for="exam-title">{{ __('cabinet.form.title_label') }}</label>
    <input id="exam-title" type="text" name="title" value="{{ old('title', $exam->title ?? '') }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-required-q">{{ __('cabinet.form.required_q') }}</label>
    <input id="exam-required-q" type="number" min="1" max="500" name="required_questions" value="{{ old('required_questions', $exam->required_questions ?? 10) }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-total-pts">{{ __('cabinet.form.total_points') }}</label>
    <input id="exam-total-pts" type="number" min="1" max="10000" name="total_points" value="{{ old('total_points', $exam->total_points ?? 100) }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-pass-pts">{{ __('cabinet.form.passing_min') }}</label>
    <input id="exam-pass-pts" type="number" min="1" max="10000" name="passing_points" value="{{ old('passing_points', isset($exam) ? ($exam->passing_points ?? max(1, (int) floor($exam->total_points / 2))) : max(1, (int) floor((int) old('total_points', 100) / 2))) }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-duration">{{ __('cabinet.form.duration') }}</label>
    <input id="exam-duration" type="number" min="1" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes ?? 60) }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-max-participants">{{ __('cabinet.form.max_participants') }}</label>
    <input id="exam-max-participants" type="number" min="0" max="100000" name="max_participants" value="{{ old('max_participants', $exam->max_participants ?? '') }}" placeholder="{{ __('cabinet.form.max_participants_ph') }}">
    <p class="exam-form-hint" style="margin-top:4px; margin-bottom:0; font-size:12px; color:var(--muted);">
      {{ __('cabinet.form.max_participants_hint') }}
    </p>
    @if ($errors->has('max_participants'))
      <p class="exam-form-error">{{ $errors->first('max_participants') }}</p>
    @endif
  </div>
</div>

<div class="exam-form-section exam-form-section--schedule">
  <div class="exam-schedule-head">
    <span class="exam-schedule-icon" aria-hidden="true"><i class="fa-regular fa-calendar-days"></i></span>
    <div>
      <h6 class="exam-form-section-title exam-form-section-title--schedule">{{ __('cabinet.form.schedule_title') }}</h6>
      <p class="exam-form-hint">{{ __('cabinet.form.schedule_hint') }}</p>
    </div>
  </div>
  @include('exams.partials.available-from-picker', ['exam' => $exam ?? null])
</div>

<div class="exam-form-section exam-grade-field">
  <h6 class="exam-form-section-title">{{ __('cabinet.form.grades_title') }}</h6>
  <p class="exam-form-hint exam-grade-help">
    {{ __('cabinet.form.grades_hint') }}
  </p>
  @include('partials.school-grade-matrix', ['selected' => $selectedAllowedGrades])
  @if ($errors->has('allowed_grades') || $errors->has('allowed_grades.*'))
    <p class="exam-form-error">{{ $errors->first('allowed_grades') ?: $errors->first('allowed_grades.*') }}</p>
  @endif
</div>

<div class="exam-form-section" style="margin-top: 1.5rem;">
  <h6 class="exam-form-section-title" style="display:flex;align-items:center;gap:8px;">
    <i class="fa-solid fa-chalkboard-user" style="color: var(--primary);"></i>
    {{ __('cabinet.form.teachers_title') }}
  </h6>
  <p class="exam-form-hint" style="margin-bottom:1rem;">
    {{ __('cabinet.form.teachers_hint') }}
  </p>
  <label class="cursor-pointer" style="display:flex;align-items:flex-start;gap:12px;user-select:none;padding:1rem;border-radius:10px;border:1.5px solid var(--border);background:var(--surface);width:100%;box-sizing:border-box;">
    <input
      type="checkbox"
      name="allowed_grades[]"
      value="TEACHER"
      {{ in_array('TEACHER', $selectedAllowedGrades, true) ? 'checked' : '' }}
      style="width:1.3rem;height:1.3rem;cursor:pointer;accent-color:var(--primary);flex-shrink:0;margin-top:2px;"
    >
    <span style="flex:1;min-width:0;">
      <strong style="color:var(--text);display:block;margin-bottom:4px;">{{ __('cabinet.form.teachers_check') }}</strong>
      <span style="color:var(--muted);font-size:0.85rem;line-height:1.5;display:block;">
        {{ __('cabinet.form.teachers_check_hint') }}
      </span>
    </span>
  </label>
</div>

<div class="exam-form-section" style="margin-top: 1.5rem;">
  <h6 class="exam-form-section-title" style="display:flex;align-items:center;gap:8px;">
    <i class="fa-solid fa-shield-halved" style="color: var(--primary);"></i>
    {{ __('cabinet.form.security_title') }}
  </h6>
  <p class="exam-form-hint" style="margin-bottom:1rem;">
    {{ __('cabinet.form.security_hint') }}
  </p>
  <label class="cursor-pointer" style="display:flex;align-items:flex-start;gap:12px;user-select:none;padding:1rem;border-radius:10px;border:1.5px solid var(--border);background:var(--surface);width:100%;box-sizing:border-box;">
    <input
      type="checkbox"
      name="security_enabled"
      value="1"
      id="exam-security-enabled"
      {{ old('security_enabled', isset($exam) ? ($exam->security_enabled ?? true) : true) ? 'checked' : '' }}
      style="width:1.3rem;height:1.3rem;cursor:pointer;accent-color:var(--primary);flex-shrink:0;margin-top:2px;"
    >
    <span style="flex:1;min-width:0;">
      <strong style="color:var(--text);display:block;margin-bottom:4px;">{{ __('cabinet.form.security_check') }}</strong>
      <span style="color:var(--muted);font-size:0.85rem;line-height:1.5;display:block;">
        {{ __('cabinet.form.security_check_hint') }}
      </span>
    </span>
  </label>
</div>


@include('exam-import.exam-options', ['exam' => $exam ?? null])

@if(isset($exam))
  <p class="exam-form-hint mb-20">
    {{ __('cabinet.form.status_questions') }} <strong>{{ $exam->questionsProgressLabel() }}</strong> -
    @if($exam->is_active)
      <span style="color:#16a34a;font-weight:600;">{{ __('cabinet.form.status_active') }}</span>
    @else
      <span style="color:#ca8a04;font-weight:600;">{{ __('cabinet.form.status_preparing') }}</span>
    @endif
    <br>
    {{ __('cabinet.form.status_grades') }} <strong>{{ $exam->allowedGradesLabel() }}</strong>
    <br>
    {{ __('cabinet.form.status_start') }} <strong>{{ $exam->availableFromLabel() ?? __('cabinet.form.status_no_limit') }}</strong>
    @if($exam->hasParticipantLimit())
      <br>
      {{ __('cabinet.form.status_participants') }} <strong>{{ $exam->participantLimitLabel() }}</strong>
      @if($exam->isParticipantLimitReached())
        <span style="color:#dc2626;font-weight:600;">{{ __('cabinet.form.status_limit_full') }}</span>
      @endif
    @endif
  </p>
@else
  <p class="exam-form-hint mb-20">
    {!! __('cabinet.form.step1_hint') !!}
  </p>
@endif

<button type="submit" class="btn btn-primary">{{ __('cabinet.common.save') }}</button>

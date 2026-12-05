{{--
  Imtihon formasidagi qo'shimcha bo'lim: aralashtirish sozlamalari va (yangi imtihonda) fayldan import.
  $exam — tahrirlashda Exam, yaratishda null.
--}}
@php
  $shuffleQuestions = old('shuffle_questions', isset($exam) ? (int) ($exam->shuffle_questions ?? true) : 1);
  $shuffleOptions = old('shuffle_options', isset($exam) ? (int) ($exam->shuffle_options ?? true) : 1);
@endphp

<div class="exam-form-section ei-exam-options">
  <h6 class="exam-form-section-title">{{ __('cabinet.options.title') }}</h6>
  <p class="exam-form-hint">
    {{ __('cabinet.options.intro') }}
  </p>
  <div class="ei-grid">
    <label class="ei-check">
      <input type="hidden" name="shuffle_questions" value="0">
      <input type="checkbox" name="shuffle_questions" value="1" {{ (int) $shuffleQuestions ? 'checked' : '' }}>
      <span>
        <strong>{{ __('cabinet.options.shuffle_questions') }}</strong>
        <span class="ei-muted">{{ __('cabinet.options.shuffle_questions_hint') }}</span>
      </span>
    </label>
    <label class="ei-check">
      <input type="hidden" name="shuffle_options" value="0">
      <input type="checkbox" name="shuffle_options" value="1" {{ (int) $shuffleOptions ? 'checked' : '' }}>
      <span>
        <strong>{{ __('cabinet.options.shuffle_options') }}</strong>
        <span class="ei-muted">{{ __('cabinet.options.shuffle_options_hint') }}</span>
      </span>
    </label>
  </div>
</div>

@if (! isset($exam))
  <div class="exam-form-section ei-exam-options">
    <h6 class="exam-form-section-title">{{ __('cabinet.options.file_title') }}</h6>
    <p class="exam-form-hint">
      {{ __('cabinet.options.file_hint') }}
    </p>
    <input type="file" name="import_files[]" multiple
           accept=".pdf,.docx,.txt,.jpg,.jpeg,.png,.webp">
    @if ($errors->has('import_files') || $errors->has('import_files.*'))
      <p class="exam-form-error">{{ $errors->first('import_files') ?: $errors->first('import_files.*') }}</p>
    @endif
  </div>
@endif

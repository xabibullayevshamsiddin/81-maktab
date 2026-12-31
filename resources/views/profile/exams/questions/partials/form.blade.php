@php
  $currentOptions = isset($question)
    ? $question->options->keyBy('label')
    : collect();
  $currentCorrect = isset($question)
    ? optional($question->options->firstWhere('is_correct', true))->label
    : 'A';
  $currentImageUrl = old('existing_question_image', $question->image_url ?? null);
  $currentType = old('question_type', $question->question_type ?? 'multiple_choice');
  // Importdan kelgan savollarda E/F javoblar bo'lishi mumkin — ular ham tahrirlanadi.
  $optionLabels = collect(['A', 'B', 'C', 'D'])->merge($currentOptions->keys())->unique()->sort()->values()->all();
  $currentVariant = old('variant', $question->variant ?? null);
  $examVariants = isset($exam) ? $exam->variantNumbers() : [];
@endphp

@if ($errors->any())
  <div class="alert alert-danger mb-20" style="background:#fee2e2;color:#991b1b;padding:14px 16px;border-radius:12px;margin-bottom:18px;">
    <strong>{{ __('cabinet.question_form.form_errors') }}</strong>
    <ul style="margin:10px 0 0 18px;">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

<div class="">
  <label>{{ __('cabinet.question_form.type_label') }}</label>
  <div class="select-position">
    <select name="question_type" data-question-type-select>
      <option value="multiple_choice" {{ $currentType === 'multiple_choice' ? 'selected' : '' }}>{{ __('cabinet.question_form.type_test') }}</option>
      <option value="text" {{ $currentType === 'text' ? 'selected' : '' }}>{{ __('cabinet.question_form.type_open') }}</option>
    </select>
  </div>
  @error('question_type')
    <p class="text-danger" style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</p>
  @enderror
</div>

<div class="">
  <label>{{ __('cabinet.question_form.body_label') }}</label>
  <div class="exam-builder-toolbar" data-exam-toolbar>
    <button type="button" class="btn btn-info  btn-sm js-exam-wrap" data-before="<strong>" data-after="</strong>">{{ __('cabinet.question_form.bold') }}</button>
    <button type="button" class="btn btn-info  btn-sm js-exam-wrap" data-before="<sup>" data-after="</sup>">{{ __('cabinet.question_form.sup') }}</button>
    <button type="button" class="btn btn-info  btn-sm js-exam-wrap" data-before="<sub>" data-after="</sub>">{{ __('cabinet.question_form.sub') }}</button>
    <button type="button" class="btn btn-info  btn-sm js-exam-insert" data-insert="<br>">{{ __('cabinet.question_form.line_break') }}</button>
  </div>
  <textarea name="body" rows="6" class="js-exam-rich-input" required>{{ old('body', $question->body ?? '') }}</textarea>
  @error('body')
    <p class="text-danger" style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</p>
  @enderror
  <p class="exam-builder-note">
    {{ __('cabinet.question_form.note') }}
  </p>
  <ol class="exam-builder-steps">
    <li>{{ __('cabinet.question_form.step1') }}</li>
    <li>{{ __('cabinet.question_form.step2') }}</li>
    <li>{{ __('cabinet.question_form.step3') }}</li>
  </ol>
</div>

<div class="">
  <label>{{ __('cabinet.question_form.image_label') }}</label>
  <input type="file" name="question_image" accept=".jpg,.jpeg,.png,.webp">
  @error('question_image')
    <p class="text-danger" style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</p>
  @enderror
  <p class="exam-builder-note">
    {{ __('cabinet.question_form.image_note') }}
  </p>
  @if($currentImageUrl)
    <div class="exam-image-preview">
      <img src="{{ $currentImageUrl }}" alt="{{ __('cabinet.common.image_alt') }}" loading="lazy">
      <label class="exam-image-remove">
        <input type="checkbox" name="remove_question_image" value="1">
        {{ __('cabinet.question_form.remove_image') }}
      </label>
    </div>
  @endif
</div>

@if($examVariants !== [] || $currentVariant)
<div class="">
  <label>{{ __('cabinet.question_form.variant_label') }}</label>
  <input type="number" name="variant" min="1" max="99" value="{{ $currentVariant }}" placeholder="{{ __('cabinet.question_form.variant_ph') }}">
  <p class="exam-builder-note">
    {{ __('cabinet.question_form.variant_note', ['variants' => implode(', ', array_map(fn ($v) => $v.'-variant', $examVariants))]) }}
  </p>
  @error('variant')
    <p class="text-danger">{{ $message }}</p>
  @enderror
</div>
@endif
<div class="">
  <label>{{ __('cabinet.question_form.points_label') }}</label>
  <input type="number" name="points" min="1" max="1000" value="{{ old('points', $question->points ?? 1) }}" required>
  @error('points')
    <p class="text-danger" style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</p>
  @enderror
</div>

<div id="text_fields" data-question-text-fields style="{{ $currentType === 'text' ? 'display:block;' : 'display:none;' }}">
  <div class="">
    <label>{{ __('cabinet.question_form.model_answer') }}</label>
    <textarea name="model_answer" rows="4" class="form-control">{{ old('model_answer', $question->model_answer ?? '') }}</textarea>
    @error('model_answer')
      <p class="text-danger" style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</p>
    @enderror
  </div>
</div>

<div id="mcq_fields" data-question-mcq-fields style="{{ $currentType === 'text' ? 'display:none;' : 'display:block;' }}">
  <div class="">
    <label>{{ __('cabinet.question_form.options_label') }}</label>
    <p class="exam-builder-note" style="margin-top:-4px;margin-bottom:10px;">
      {{ __('cabinet.question_form.options_note') }}
    </p>
  </div>

<div id="option-box">
  @foreach($optionLabels as $label)
    <div class=" option-row" data-label="{{ $label }}">
      <label>{{ __('cabinet.question_form.option_label', ['label' => $label]) }}</label>
      <textarea name="options[{{ $label }}]" rows="2" class="js-exam-rich-input" @if(in_array($label, ['E', 'F'], true)) placeholder="{{ __('cabinet.question_form.option_ph') }}" @endif>{{ old('options.'.$label, $currentOptions[$label]->body ?? '') }}</textarea>
      @error('options.'.$label)
        <p class="text-danger" style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</p>
      @enderror
    </div>
  @endforeach
</div>

<div class="select-style-1">
  <label>{{ __('cabinet.question_form.correct_label') }}</label>
  <div class="select-position">
    <select name="correct_label">
      @foreach($optionLabels as $label)
        <option value="{{ $label }}" {{ old('correct_label', $currentCorrect) === $label ? 'selected' : '' }}>{{ $label }}</option>
      @endforeach
    </select>
  </div>
  @error('correct_label')
    <p class="text-danger" style="color:#b91c1c;font-size:13px;margin-top:6px;">{{ $message }}</p>
  @enderror
</div>
</div>

<button
  type="button"
  id="shuffle-options"
  class="btn btn-info btn-sm mb-20"
  style="{{ $currentType === 'text' ? 'display:none;' : '' }}"
>
  {{ __('cabinet.question_form.shuffle_options') }}
</button>

<br>
<button type="submit" class="btn btn-primary">{{ __('cabinet.common.save') }}</button>


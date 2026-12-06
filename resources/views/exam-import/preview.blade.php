{{--
  Fayldan import — tahrirlanadigan preview (o'qituvchi va admin uchun umumiy).
  Kerakli o'zgaruvchilar: $exam, $import, $routes, $existingStats, $hasResults
--}}
@php
  $variants = $import->variants();
  $numbered = collect($variants)->contains(fn ($v) => $v['number'] !== null);
  $questionTotal = $import->questionCount();
  $parserLabels = [
      'ai' => [__('cabinet.preview.parser_ai'), 'ei-chip--primary'],
      'ai_vision' => [__('cabinet.preview.parser_ai_vision'), 'ei-chip--primary'],
      'mixed' => [__('cabinet.preview.parser_mixed'), 'ei-chip--primary'],
      'text_ai' => [__('cabinet.preview.parser_text_ai'), 'ei-chip--primary'],
      'text' => [__('cabinet.preview.parser_text'), ''],
  ];
  [$parserLabel, $parserClass] = $parserLabels[$import->parser] ?? $parserLabels['text'];
  $withKey = collect($variants)->flatMap(fn ($v) => $v['questions'])->whereNotNull('correct_label')->count();
  $withSuggestion = collect($variants)->flatMap(fn ($v) => $v['questions'])->whereNotNull('suggested_label')->count();
  $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
  $existingQuestionCount = (int) ($exam->questions_count ?? 0);
  $defaultUpdatePlan = old('update_plan', $existingQuestionCount === 0 ? '1' : '');
  $defaultMode = old('mode', 'append');
  $i18n = [
      'missing_answer' => __('cabinet.preview.js_missing_answer'),
      'points_unequal' => __('cabinet.preview.js_points_unequal'),
      'plan_note' => __('cabinet.preview.js_plan_note'),
      'suggestions_applied' => __('cabinet.preview.js_suggestions_applied'),
      'row_meta' => __('cabinet.preview.js_row_meta'),
  ];
@endphp

<div class="exam-import" data-exam-import-preview
     data-required="{{ (int) $exam->required_questions }}"
     data-total="{{ (int) $exam->total_points }}"
     data-existing='@json($existingStats)'
     data-i18n='@json($i18n)'>

  <div class="exam-import__head">
    <div>
      <h1 class="exam-import__title">{{ __('cabinet.preview.title') }}</h1>
      <p class="exam-import__lead">
        <strong>{{ $exam->title }}</strong> · {{ __('cabinet.preview.file') }} {{ $import->source_name }}
      </p>
      <div class="ei-formats">
        <span class="ei-chip {{ $parserClass }}"><i class="fa-solid fa-microchip" aria-hidden="true"></i> {{ $parserLabel }}</span>
        <span class="ei-chip">{{ __('cabinet.preview.chip_questions', ['count' => $questionTotal]) }}</span>
        @if ($numbered)
          <span class="ei-chip">{{ __('cabinet.preview.chip_variants', ['count' => count($variants)]) }}</span>
        @endif
        @if ($withKey > 0)
          <span class="ei-chip ei-chip--success"><i class="fa-solid fa-key" aria-hidden="true"></i> {{ __('cabinet.preview.chip_key', ['count' => $withKey]) }}</span>
        @endif
        @if ($withSuggestion > 0)
          <span class="ei-chip ei-chip--primary"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i> {{ __('cabinet.preview.chip_ai', ['count' => $withSuggestion]) }}</span>
        @endif
      </div>
    </div>
    <div class="exam-import__actions">
      <a href="{{ route($routes['create'], $exam) }}" class="btn btn-outline btn-sm">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ __('cabinet.preview.other_file') }}
      </a>
      <form method="POST" action="{{ route($routes['destroy'], [$exam, $import]) }}" data-confirm="{{ __('cabinet.preview.discard_confirm') }}" data-confirm-variant="danger" data-confirm-ok="{{ __('cabinet.common.delete') }}">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">{{ __('cabinet.preview.cancel') }}</button>
      </form>
    </div>
  </div>

  @if ($errors->any())
    <div class="ei-alert ei-alert--danger" role="alert">
      <strong>{{ __('cabinet.preview.save_failed') }}</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if (! empty($import->warnings))
    <div class="ei-alert ei-alert--warning">
      <strong>{{ __('cabinet.preview.warnings') }}</strong>
      <ul>
        @foreach ($import->warnings as $warning)
          <li>{{ $warning }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if ($questionTotal === 0)
    <div class="ei-card">
      <p>{{ __('cabinet.preview.no_questions') }}</p>
    </div>
  @else
  <form method="POST" action="{{ route($routes['update'], [$exam, $import]) }}" enctype="multipart/form-data" data-ei-preview-form>
    @csrf
    @method('PUT')
    <input type="hidden" name="form_json" value="" data-ei-form-json>

    <div class="ei-layout">
      <div>
        @foreach ($variants as $variantIndex => $variant)
          <section class="ei-variant" data-ei-variant data-variant-index="{{ $variantIndex }}">
            <div class="ei-variant__head">
              <h2 class="ei-variant__title">
                @if ($variant['number'] !== null)
                  {{ __('cabinet.preview.variant_n', ['n' => $variant['number']]) }}
                @elseif ($numbered)
                  {{ __('cabinet.preview.all_variants') }}
                @else
                  {{ __('cabinet.preview.questions') }}
                @endif
                <span class="ei-muted">· {{ count($variant['questions']) }} {{ __('cabinet.common.ta') }}</span>
              </h2>
              @if ($numbered)
                <label class="ei-inline ei-muted">
                  {{ __('cabinet.preview.variant_number') }}
                  <input type="number" min="1" max="99" name="variants[{{ $variantIndex }}][number]" value="{{ $variant['number'] }}" data-ei-variant-number placeholder="{{ __('cabinet.preview.variant_number_ph') }}">
                </label>
              @endif
            </div>

            @foreach ($variant['questions'] as $index => $question)
              @php
                $key = $question['key'];
                $include = $question['include'] ?? ($question['duplicate_of'] === null);
                $isText = $question['type'] === \App\Models\Question::TYPE_TEXT;
                $options = $question['options'];
                if (count($options) < 4 && ! $isText) {
                    for ($i = count($options); $i < 4; $i++) {
                        $options[] = ['label' => $letters[$i], 'body' => ''];
                    }
                }
                $fieldPrefix = 'questions['.$key.']';
              @endphp
              <article class="ei-question {{ $include ? '' : 'is-excluded' }}" data-ei-question data-key="{{ $key }}" data-suggested="{{ $question['suggested_label'] ?? '' }}" data-source-points="{{ $question['source_points'] ?? '' }}">
                <div class="ei-question__head">
                  <span class="ei-question__number">{{ $index + 1 }}</span>
                  <label class="ei-inline">
                    <input type="checkbox" name="{{ $fieldPrefix }}[include]" value="1" {{ $include ? 'checked' : '' }} data-ei-include>
                    {{ __('cabinet.preview.include') }}
                  </label>
                  @if ($question['level'] || $question['source_points'])
                    <span class="ei-chip" title="{{ __('cabinet.preview.source_points_title') }}">
                      {{ $question['level'] ? $question['level'].' · ' : '' }}{{ $question['source_points'] !== null ? rtrim(rtrim(number_format((float) $question['source_points'], 2, ',', ''), '0'), ',') . ' ' . __('cabinet.preview.points_suffix') : '' }}
                    </span>
                  @endif
                  @if ($question['duplicate_of'])
                    <span class="ei-chip ei-chip--danger"><i class="fa-solid fa-clone" aria-hidden="true"></i> {{ __('cabinet.preview.duplicate') }}</span>
                  @endif
                  @if ($question['correct_source'] === 'key')
                    <span class="ei-chip ei-chip--success">{{ __('cabinet.preview.from_key') }}</span>
                  @elseif ($question['correct_source'] === 'marked')
                    <span class="ei-chip ei-chip--success">{{ __('cabinet.preview.marked') }}</span>
                  @endif
                  <span class="ei-question__spacer"></span>
                  <select name="{{ $fieldPrefix }}[type]" data-ei-type aria-label="{{ __('cabinet.preview.type_label') }}">
                    <option value="multiple_choice" {{ $isText ? '' : 'selected' }}>{{ __('cabinet.preview.type_test') }}</option>
                    <option value="text" {{ $isText ? 'selected' : '' }}>{{ __('cabinet.preview.type_open') }}</option>
                  </select>
                </div>

                @if (! empty($question['warnings']))
                  <ul class="ei-question__warnings">
                    @foreach ($question['warnings'] as $warning)
                      <li>{{ $warning }}</li>
                    @endforeach
                  </ul>
                @endif

                <div class="ei-editor-toolbar" data-ei-toolbar>
                  <button type="button" data-cmd="bold" title="{{ __('cabinet.preview.bold') }}"><b>B</b></button>
                  <button type="button" data-cmd="italic" title="{{ __('cabinet.preview.italic') }}"><i>I</i></button>
                  <button type="button" data-cmd="underline" title="{{ __('cabinet.preview.underline') }}"><u>U</u></button>
                  <button type="button" data-cmd="superscript" title="{{ __('cabinet.preview.superscript') }}">x<sup>2</sup></button>
                  <button type="button" data-cmd="subscript" title="{{ __('cabinet.preview.subscript') }}">x<sub>2</sub></button>
                </div>
                <div class="ei-editor exam-rich-text" contenteditable="true" data-ei-editor data-target="body" aria-label="{{ __('cabinet.preview.question_text') }}">{!! \App\Support\ExamRichText::render($question['body']) !!}</div>
                <input type="hidden" name="{{ $fieldPrefix }}[body]" value="{{ $question['body'] }}" data-ei-field="body">

                <div class="ei-options" data-ei-options @if($isText) hidden @endif>
                  @foreach ($options as $optionIndex => $option)
                    @php $letter = $letters[$optionIndex]; @endphp
                    <div class="ei-option {{ ($question['correct_label'] ?? null) === $letter ? 'is-correct' : '' }}" data-ei-option data-letter="{{ $letter }}">
                      <input type="radio" class="ei-option__radio" name="{{ $fieldPrefix }}[correct]" value="{{ $letter }}" {{ ($question['correct_label'] ?? null) === $letter ? 'checked' : '' }} aria-label="{{ __('cabinet.preview.correct_answer_aria', ['letter' => $letter]) }}" data-ei-correct>
                      <span class="ei-option__letter">{{ $letter }})</span>
                      <div>
                        <div class="ei-editor ei-editor--option" contenteditable="true" data-ei-editor data-target="option" aria-label="{{ __('cabinet.preview.option_aria', ['letter' => $letter]) }}">{!! \App\Support\ExamRichText::render($option['body']) !!}</div>
                        <input type="hidden" name="{{ $fieldPrefix }}[options][{{ $letter }}]" value="{{ $option['body'] }}" data-ei-field="option">
                        @if (($question['suggested_label'] ?? null) === $letter)
                          <span class="ei-chip ei-chip--primary ei-suggest ei-mt-4"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i> {{ __('cabinet.preview.ai_suggestion') }}</span>
                        @endif
                      </div>
                      <button type="button" class="ei-option__remove" data-ei-remove-option title="{{ __('cabinet.preview.remove_answer_title') }}" aria-label="{{ __('cabinet.preview.remove_answer_aria', ['letter' => $letter]) }}">&times;</button>
                    </div>
                  @endforeach
                </div>
                <div data-ei-mcq-tools @if($isText) hidden @endif>
                  <button type="button" class="btn btn-outline btn-sm" data-ei-add-option>
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> {{ __('cabinet.preview.add_answer') }}
                  </button>
                </div>

                <div class="ei-field ei-mt-12" data-ei-text-tools @if(! $isText) hidden @endif>
                  <label>{{ __('cabinet.preview.model_answer') }}</label>
                  <textarea name="{{ $fieldPrefix }}[model_answer]" rows="3" data-ei-model-answer>{{ strip_tags((string) ($question['model_answer'] ?? '')) }}</textarea>
                </div>

                <div class="ei-question__footer">
                  <label class="ei-inline">
                    {{ __('cabinet.preview.points') }}
                    <input type="number" min="1" max="1000" name="{{ $fieldPrefix }}[points]" value="{{ (int) $question['points'] }}" required data-ei-points>
                  </label>
                  <div class="ei-image">
                    @if (! empty($question['image']))
                      <img src="{{ route($routes['image'], [$exam, $import, $key]) }}" alt="{{ __('cabinet.common.image_alt') }}" loading="lazy">
                      <label class="ei-inline ei-muted">
                        <input type="checkbox" name="{{ $fieldPrefix }}[remove_image]" value="1" data-ei-remove-image> {{ __('cabinet.preview.remove_image') }}
                      </label>
                    @endif
                    <label class="ei-file-button">
                      <i class="fa-regular fa-image" aria-hidden="true"></i>
                      <span data-ei-file-label>{{ empty($question['image']) ? __('cabinet.preview.add_image') : __('cabinet.preview.replace_image') }}</span>
                      <input type="file" name="question_images[{{ $key }}]" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-ei-image-input>
                    </label>
                  </div>
                </div>
              </article>
            @endforeach
          </section>
        @endforeach
      </div>

      <aside class="ei-sidebar">
        <div class="ei-card">
          <h2 class="ei-card__title">{{ __('cabinet.preview.status') }}</h2>
          <ul class="ei-stats" data-ei-stats></ul>
          <p class="ei-muted" data-ei-missing></p>

          <div class="ei-tools">
            <button type="button" class="btn btn-outline btn-sm" data-ei-apply-suggestions @if($withSuggestion === 0) hidden @endif>
              <i class="fa-solid fa-lightbulb" aria-hidden="true"></i> {{ __('cabinet.preview.apply_suggestions') }}
            </button>
            <button type="button" class="btn btn-outline btn-sm" data-ei-filter-missing>
              <i class="fa-solid fa-filter" aria-hidden="true"></i> {{ __('cabinet.preview.filter_missing') }}
            </button>
          </div>

          <h3 class="ei-card__title">{{ __('cabinet.preview.points_title') }}</h3>
          <div class="ei-tools">
            <div class="ei-inline">
              <input type="number" min="1" max="1000" value="1" data-ei-bulk-points aria-label="{{ __('cabinet.preview.points_title') }}">
              <button type="button" class="btn btn-outline btn-sm" data-ei-apply-points>{{ __('cabinet.preview.all_points') }}</button>
            </div>
            <button type="button" class="btn btn-outline btn-sm" data-ei-source-points>{{ __('cabinet.preview.apply_source_points') }}</button>
            <div class="ei-inline">
              <input type="number" min="1" max="10000" value="{{ (int) $exam->total_points }}" data-ei-distribute-total aria-label="{{ __('cabinet.preview.points_title') }}">
              <button type="button" class="btn btn-outline btn-sm" data-ei-distribute>{{ __('cabinet.preview.distribute') }}</button>
            </div>
          </div>

          <h3 class="ei-card__title">{{ __('cabinet.preview.save_settings') }}</h3>
          <label class="ei-check ei-mt-4">
            <input type="checkbox" name="update_plan" value="1" {{ $defaultUpdatePlan ? 'checked' : '' }} data-ei-update-plan>
            <span>
              <strong>{{ __('cabinet.preview.adapt_plan') }}</strong>
              <span class="ei-muted">{{ __('cabinet.preview.adapt_plan_hint', ['questions' => (int) $exam->required_questions, 'points' => (int) $exam->total_points]) }}</span>
            </span>
          </label>
          <div class="ei-field ei-mt-12">
            <label for="ei-passing">{{ __('cabinet.preview.passing') }}</label>
            <input id="ei-passing" type="number" min="1" max="10000" name="passing_points" value="{{ old('passing_points', (int) $exam->passing_points) }}">
          </div>
          @if ($existingQuestionCount > 0)
            <div class="ei-field">
              <label for="ei-mode">{{ __('cabinet.preview.existing_questions', ['count' => $existingQuestionCount]) }}</label>
              <select id="ei-mode" name="mode" data-ei-mode>
                <option value="append" {{ $defaultMode === 'append' ? 'selected' : '' }}>{{ __('cabinet.preview.mode_append') }}</option>
                <option value="replace" {{ $defaultMode === 'replace' ? 'selected' : '' }} @if($hasResults) disabled @endif>{{ __('cabinet.preview.mode_replace') }}{{ $hasResults ? __('cabinet.preview.has_results') : '' }}</option>
              </select>
            </div>
          @endif
          <label class="ei-check ei-mt-4">
            <input type="checkbox" name="shuffle_questions" value="1" {{ old('shuffle_questions', $exam->shuffle_questions ?? true) ? 'checked' : '' }}>
            <span><strong>{{ __('cabinet.preview.shuffle_questions') }}</strong></span>
          </label>
          <label class="ei-check ei-mt-4">
            <input type="checkbox" name="shuffle_options" value="1" {{ old('shuffle_options', $exam->shuffle_options ?? true) ? 'checked' : '' }}>
            <span>
              <strong>{{ __('cabinet.preview.shuffle_options') }}</strong>
              <span class="ei-muted">{{ __('cabinet.preview.shuffle_options_hint') }}</span>
            </span>
          </label>
        </div>
      </aside>
    </div>

    <div class="ei-sticky-actions">
      <button type="submit" name="action" value="draft" class="btn btn-outline" data-ei-submit>{{ __('cabinet.preview.save_draft') }}</button>
      <button type="submit" name="action" value="save" class="btn btn-primary" data-ei-submit>
        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> {{ __('cabinet.preview.save_exam') }}
      </button>
    </div>
  </form>
  @endif
</div>

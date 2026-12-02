{{--
  Fayldan import — tahrirlanadigan preview (o'qituvchi va admin uchun umumiy).
  Kerakli o'zgaruvchilar: $exam, $import, $routes, $existingStats, $hasResults
--}}
@php
  $variants = $import->variants();
  $numbered = collect($variants)->contains(fn ($v) => $v['number'] !== null);
  $questionTotal = $import->questionCount();
  $parserLabels = [
      'ai' => ['AI tahlili', 'ei-chip--primary'],
      'ai_vision' => ['AI (rasm/skan)', 'ei-chip--primary'],
      'mixed' => ['AI + oddiy tahlil', 'ei-chip--primary'],
      'text_ai' => ['Matn tahlili + AI javob takliflari', 'ei-chip--primary'],
      'text' => ['Oddiy matn tahlili', ''],
  ];
  [$parserLabel, $parserClass] = $parserLabels[$import->parser] ?? $parserLabels['text'];
  $withKey = collect($variants)->flatMap(fn ($v) => $v['questions'])->whereNotNull('correct_label')->count();
  $withSuggestion = collect($variants)->flatMap(fn ($v) => $v['questions'])->whereNotNull('suggested_label')->count();
  $letters = ['A', 'B', 'C', 'D', 'E', 'F'];
  $existingQuestionCount = (int) ($exam->questions_count ?? 0);
  $defaultUpdatePlan = old('update_plan', $existingQuestionCount === 0 ? '1' : '');
  $defaultMode = old('mode', 'append');
@endphp

<div class="exam-import" data-exam-import-preview
     data-required="{{ (int) $exam->required_questions }}"
     data-total="{{ (int) $exam->total_points }}"
     data-existing='@json($existingStats)'>

  <div class="exam-import__head">
    <div>
      <h1 class="exam-import__title">Import natijasi — tekshirib saqlang</h1>
      <p class="exam-import__lead">
        <strong>{{ $exam->title }}</strong> · fayl: {{ $import->source_name }}
      </p>
      <div class="ei-formats">
        <span class="ei-chip {{ $parserClass }}"><i class="fa-solid fa-microchip" aria-hidden="true"></i> {{ $parserLabel }}</span>
        <span class="ei-chip">{{ $questionTotal }} ta savol</span>
        @if ($numbered)
          <span class="ei-chip">{{ count($variants) }} ta variant</span>
        @endif
        @if ($withKey > 0)
          <span class="ei-chip ei-chip--success"><i class="fa-solid fa-key" aria-hidden="true"></i> {{ $withKey }} ta javob fayldan topildi</span>
        @endif
        @if ($withSuggestion > 0)
          <span class="ei-chip ei-chip--primary"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i> {{ $withSuggestion }} ta AI taklifi</span>
        @endif
      </div>
    </div>
    <div class="exam-import__actions">
      <a href="{{ route($routes['create'], $exam) }}" class="btn btn-outline btn-sm">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Boshqa fayl
      </a>
      <form method="POST" action="{{ route($routes['destroy'], [$exam, $import]) }}" data-confirm="Import qoralamasini o‘chirasizmi? Imtihondagi savollarga ta’sir qilmaydi." data-confirm-variant="danger" data-confirm-ok="O‘chirish">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn btn-danger btn-sm">Bekor qilish</button>
      </form>
    </div>
  </div>

  @if ($errors->any())
    <div class="ei-alert ei-alert--danger" role="alert">
      <strong>Saqlab bo‘lmadi:</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if (! empty($import->warnings))
    <div class="ei-alert ei-alert--warning">
      <strong>Ogohlantirishlar:</strong>
      <ul>
        @foreach ($import->warnings as $warning)
          <li>{{ $warning }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if ($questionTotal === 0)
    <div class="ei-card">
      <p>Fayldan savol topilmadi. Boshqa fayl yuklang yoki savollarni qo‘lda qo‘shing.</p>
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
                  {{ $variant['number'] }}-variant
                @elseif ($numbered)
                  Barcha variantlar uchun umumiy savollar
                @else
                  Savollar
                @endif
                <span class="ei-muted">· {{ count($variant['questions']) }} ta</span>
              </h2>
              @if ($numbered)
                <label class="ei-inline ei-muted">
                  Variant raqami
                  <input type="number" min="1" max="99" name="variants[{{ $variantIndex }}][number]" value="{{ $variant['number'] }}" data-ei-variant-number placeholder="umumiy">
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
                    Imtihonga qo‘shish
                  </label>
                  @if ($question['level'] || $question['source_points'])
                    <span class="ei-chip" title="Fayldagi ball belgisi">
                      {{ $question['level'] ? $question['level'].' · ' : '' }}{{ $question['source_points'] !== null ? rtrim(rtrim(number_format((float) $question['source_points'], 2, ',', ''), '0'), ',') . ' ball' : '' }}
                    </span>
                  @endif
                  @if ($question['duplicate_of'])
                    <span class="ei-chip ei-chip--danger"><i class="fa-solid fa-clone" aria-hidden="true"></i> Takroriy</span>
                  @endif
                  @if ($question['correct_source'] === 'key')
                    <span class="ei-chip ei-chip--success">Javob kalitdan</span>
                  @elseif ($question['correct_source'] === 'marked')
                    <span class="ei-chip ei-chip--success">Javob faylda belgilangan</span>
                  @endif
                  <span class="ei-question__spacer"></span>
                  <select name="{{ $fieldPrefix }}[type]" data-ei-type aria-label="Savol turi">
                    <option value="multiple_choice" {{ $isText ? '' : 'selected' }}>Test</option>
                    <option value="text" {{ $isText ? 'selected' : '' }}>Ochiq savol</option>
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
                  <button type="button" data-cmd="bold" title="Qalin"><b>B</b></button>
                  <button type="button" data-cmd="italic" title="Kursiv"><i>I</i></button>
                  <button type="button" data-cmd="underline" title="Tagiga chizish"><u>U</u></button>
                  <button type="button" data-cmd="superscript" title="Daraja">x<sup>2</sup></button>
                  <button type="button" data-cmd="subscript" title="Indeks">x<sub>2</sub></button>
                </div>
                <div class="ei-editor exam-rich-text" contenteditable="true" data-ei-editor data-target="body" aria-label="Savol matni">{!! \App\Support\ExamRichText::render($question['body']) !!}</div>
                <input type="hidden" name="{{ $fieldPrefix }}[body]" value="{{ $question['body'] }}" data-ei-field="body">

                <div class="ei-options" data-ei-options @if($isText) hidden @endif>
                  @foreach ($options as $optionIndex => $option)
                    @php $letter = $letters[$optionIndex]; @endphp
                    <div class="ei-option {{ ($question['correct_label'] ?? null) === $letter ? 'is-correct' : '' }}" data-ei-option data-letter="{{ $letter }}">
                      <input type="radio" class="ei-option__radio" name="{{ $fieldPrefix }}[correct]" value="{{ $letter }}" {{ ($question['correct_label'] ?? null) === $letter ? 'checked' : '' }} aria-label="{{ $letter }} — to‘g‘ri javob" data-ei-correct>
                      <span class="ei-option__letter">{{ $letter }})</span>
                      <div>
                        <div class="ei-editor ei-editor--option" contenteditable="true" data-ei-editor data-target="option" aria-label="{{ $letter }} javob">{!! \App\Support\ExamRichText::render($option['body']) !!}</div>
                        <input type="hidden" name="{{ $fieldPrefix }}[options][{{ $letter }}]" value="{{ $option['body'] }}" data-ei-field="option">
                        @if (($question['suggested_label'] ?? null) === $letter)
                          <span class="ei-chip ei-chip--primary ei-suggest ei-mt-4"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i> AI taklifi</span>
                        @endif
                      </div>
                      <button type="button" class="ei-option__remove" data-ei-remove-option title="Javobni olib tashlash" aria-label="{{ $letter }} javobni olib tashlash">&times;</button>
                    </div>
                  @endforeach
                </div>
                <div data-ei-mcq-tools @if($isText) hidden @endif>
                  <button type="button" class="btn btn-outline btn-sm" data-ei-add-option>
                    <i class="fa-solid fa-plus" aria-hidden="true"></i> Javob qo‘shish
                  </button>
                </div>

                <div class="ei-field ei-mt-12" data-ei-text-tools @if(! $isText) hidden @endif>
                  <label>Namunaviy javob (faqat tekshiruvchiga ko‘rinadi)</label>
                  <textarea name="{{ $fieldPrefix }}[model_answer]" rows="3" data-ei-model-answer>{{ strip_tags((string) ($question['model_answer'] ?? '')) }}</textarea>
                </div>

                <div class="ei-question__footer">
                  <label class="ei-inline">
                    Ball
                    <input type="number" min="1" max="1000" name="{{ $fieldPrefix }}[points]" value="{{ (int) $question['points'] }}" required data-ei-points>
                  </label>
                  <div class="ei-image">
                    @if (! empty($question['image']))
                      <img src="{{ route($routes['image'], [$exam, $import, $key]) }}" alt="Savol rasmi" loading="lazy">
                      <label class="ei-inline ei-muted">
                        <input type="checkbox" name="{{ $fieldPrefix }}[remove_image]" value="1" data-ei-remove-image> Rasmni olib tashlash
                      </label>
                    @endif
                    <label class="ei-file-button">
                      <i class="fa-regular fa-image" aria-hidden="true"></i>
                      <span data-ei-file-label>{{ empty($question['image']) ? 'Rasm qo‘shish' : 'Rasmni almashtirish' }}</span>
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
          <h2 class="ei-card__title">Holat</h2>
          <ul class="ei-stats" data-ei-stats></ul>
          <p class="ei-muted" data-ei-missing></p>

          <div class="ei-tools">
            <button type="button" class="btn btn-outline btn-sm" data-ei-apply-suggestions @if($withSuggestion === 0) hidden @endif>
              <i class="fa-solid fa-lightbulb" aria-hidden="true"></i> AI takliflarini belgilash
            </button>
            <button type="button" class="btn btn-outline btn-sm" data-ei-filter-missing>
              <i class="fa-solid fa-filter" aria-hidden="true"></i> Faqat javobi belgilanmaganlar
            </button>
          </div>

          <h3 class="ei-card__title">Ballar</h3>
          <div class="ei-tools">
            <div class="ei-inline">
              <input type="number" min="1" max="1000" value="1" data-ei-bulk-points aria-label="Har bir savolga ball">
              <button type="button" class="btn btn-outline btn-sm" data-ei-apply-points>Hammasiga</button>
            </div>
            <button type="button" class="btn btn-outline btn-sm" data-ei-source-points>Fayldagi ballarni qo‘yish</button>
            <div class="ei-inline">
              <input type="number" min="1" max="10000" value="{{ (int) $exam->total_points }}" data-ei-distribute-total aria-label="Umumiy ball">
              <button type="button" class="btn btn-outline btn-sm" data-ei-distribute>Teng taqsimlash</button>
            </div>
          </div>

          <h3 class="ei-card__title">Saqlash sozlamalari</h3>
          <label class="ei-check ei-mt-4">
            <input type="checkbox" name="update_plan" value="1" {{ $defaultUpdatePlan ? 'checked' : '' }} data-ei-update-plan>
            <span>
              <strong>Imtihon rejasini moslash</strong>
              <span class="ei-muted">Savollar soni va umumiy ball shu importga qarab yangilanadi (hozir: {{ (int) $exam->required_questions }} ta / {{ (int) $exam->total_points }} ball).</span>
            </span>
          </label>
          <div class="ei-field ei-mt-12">
            <label for="ei-passing">O‘tish bali</label>
            <input id="ei-passing" type="number" min="1" max="10000" name="passing_points" value="{{ old('passing_points', (int) $exam->passing_points) }}">
          </div>
          @if ($existingQuestionCount > 0)
            <div class="ei-field">
              <label for="ei-mode">Imtihonda {{ $existingQuestionCount }} ta savol bor</label>
              <select id="ei-mode" name="mode" data-ei-mode>
                <option value="append" {{ $defaultMode === 'append' ? 'selected' : '' }}>Ularga qo‘shish</option>
                <option value="replace" {{ $defaultMode === 'replace' ? 'selected' : '' }} @if($hasResults) disabled @endif>Ularni almashtirish{{ $hasResults ? ' (natijalar bor)' : '' }}</option>
              </select>
            </div>
          @endif
          <label class="ei-check ei-mt-4">
            <input type="checkbox" name="shuffle_questions" value="1" {{ old('shuffle_questions', $exam->shuffle_questions ?? true) ? 'checked' : '' }}>
            <span><strong>Savollar tartibini aralashtirish</strong></span>
          </label>
          <label class="ei-check ei-mt-4">
            <input type="checkbox" name="shuffle_options" value="1" {{ old('shuffle_options', $exam->shuffle_options ?? true) ? 'checked' : '' }}>
            <span>
              <strong>Javob variantlarini aralashtirish</strong>
              <span class="ei-muted">Har bir o‘quvchiga A–D tartibi boshqacha ko‘rinadi; baholash to‘g‘ri ishlaydi.</span>
            </span>
          </label>
        </div>
      </aside>
    </div>

    <div class="ei-sticky-actions">
      <button type="submit" name="action" value="draft" class="btn btn-outline" data-ei-submit>Qoralamani saqlash</button>
      <button type="submit" name="action" value="save" class="btn btn-primary" data-ei-submit>
        <i class="fa-solid fa-floppy-disk" aria-hidden="true"></i> Imtihonga saqlash
      </button>
    </div>
  </form>
  @endif
</div>

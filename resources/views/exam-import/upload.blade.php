{{--
  Fayldan savol import qilish — yuklash formasi (o'qituvchi va admin uchun umumiy).
  Kerakli o'zgaruvchilar: $exam, $drafts, $routes, $aiAvailable, $visionAvailable
--}}
@php
  $maxMb = (int) round((int) config('exam_import.max_kb', 15360) / 1024);
  $maxFiles = (int) config('exam_import.max_files', 10);
@endphp

<div class="exam-import" data-exam-import-upload>
  <div class="exam-import__head">
    <div>
      <h1 class="exam-import__title">{{ __('cabinet.import.title') }}</h1>
      <p class="exam-import__lead">
        <strong>{{ $exam->title }}</strong> — {{ __('cabinet.import.lead') }}
      </p>
    </div>
    <div class="exam-import__actions">
      <a href="{{ route($routes['questions'], $exam) }}" class="btn btn-outline btn-sm">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ __('cabinet.import.back_questions') }}
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div class="ei-alert ei-alert--danger" role="alert">
      <strong>{{ __('cabinet.import.file_rejected') }}</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="ei-card">
    <form method="POST" action="{{ route($routes['store'], $exam) }}" enctype="multipart/form-data" data-ei-upload-form>
      @csrf

      <label class="ei-dropzone" data-ei-dropzone>
        <span class="ei-dropzone__icon" aria-hidden="true"><i class="fa-solid fa-file-arrow-up"></i></span>
        <span class="ei-dropzone__title">{{ __('cabinet.import.dropzone') }}</span>
        <span class="ei-muted">{{ __('cabinet.import.formats_hint', ['mb' => $maxMb, 'files' => $maxFiles]) }}</span>
        <input type="file" name="files[]" multiple required
               accept=".pdf,.docx,.txt,.jpg,.jpeg,.png,.webp,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/plain,image/jpeg,image/png,image/webp"
               data-ei-file-input>
      </label>
      <ul class="ei-file-list" data-ei-file-list hidden></ul>

      <ul class="ei-formats" aria-label="{{ __('cabinet.import.formats_label') }}">
        <li class="ei-chip"><i class="fa-solid fa-table" aria-hidden="true"></i> {{ __('cabinet.import.chip_tables') }}</li>
        <li class="ei-chip"><i class="fa-solid fa-square-root-variable" aria-hidden="true"></i> {{ __('cabinet.import.chip_formulas') }}</li>
        <li class="ei-chip"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> {{ __('cabinet.import.chip_variants') }}</li>
        <li class="ei-chip"><i class="fa-solid fa-key" aria-hidden="true"></i> {{ __('cabinet.import.chip_key') }}</li>
        <li class="ei-chip"><i class="fa-solid fa-clone" aria-hidden="true"></i> {{ __('cabinet.import.chip_dupes') }}</li>
      </ul>

      <div class="ei-grid ei-mt-16">
        <label class="ei-check">
          <input type="checkbox" name="use_ai" value="1" {{ $aiAvailable ? 'checked' : 'disabled' }}>
          <span>
            <strong>{{ __('cabinet.import.ai_title') }}</strong>
            <span class="ei-muted">
              @if ($aiAvailable)
                {{ __('cabinet.import.ai_hint_on') }}
              @else
                {{ __('cabinet.import.ai_hint_off') }}
              @endif
            </span>
          </span>
        </label>
        <div class="ei-check">
          <i class="fa-solid fa-shield-halved ei-mt-4" aria-hidden="true"></i>
          <span>
            <strong>{{ __('cabinet.import.privacy_title') }}</strong>
            <span class="ei-muted">
              {{ __('cabinet.import.privacy_hint') }}
              @if ($visionAvailable)
                {{ __('cabinet.import.privacy_vision') }}
              @endif
              {{ __('cabinet.import.privacy_no_store') }}
            </span>
          </span>
        </div>
      </div>

      <p class="ei-muted ei-mt-12">
        {{ __('cabinet.import.multiple_before') }} <em>{{ __('cabinet.import.multiple_example') }}</em>{{ __('cabinet.import.multiple_after') }}
      </p>

      <div class="exam-import__actions ei-mt-16">
        <button type="submit" class="btn btn-primary" data-ei-submit>
          <i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i> {{ __('cabinet.import.analyze') }}
        </button>
      </div>
      <div class="ei-loading" data-ei-loading role="status" aria-live="polite">
        <span class="ei-spinner" aria-hidden="true"></span>
        {{ __('cabinet.import.loading') }}
      </div>
    </form>
  </div>

  @if ($drafts->isNotEmpty())
    <div class="ei-card">
      <h2 class="ei-card__title">{{ __('cabinet.import.drafts_title') }}</h2>
      <ul class="ei-drafts">
        @foreach ($drafts as $draft)
          <li>
            <span>
              <strong>{{ $draft->source_name }}</strong>
              <span class="ei-muted"> · {{ __('cabinet.import.draft_meta', ['count' => $draft->questionCount()]) }} · {{ $draft->created_at?->timezone(config('app.timezone'))->format('d.m.Y H:i') }}</span>
            </span>
            <span class="exam-import__actions">
              <a href="{{ route($routes['show'], [$exam, $draft]) }}" class="btn btn-sm btn-primary">{{ __('cabinet.import.resume') }}</a>
              <form method="POST" action="{{ route($routes['destroy'], [$exam, $draft]) }}" data-confirm="{{ __('cabinet.import.delete_confirm') }}" data-confirm-variant="danger" data-confirm-ok="{{ __('cabinet.common.delete') }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">{{ __('cabinet.common.delete') }}</button>
              </form>
            </span>
          </li>
        @endforeach
      </ul>
    </div>
  @endif
</div>

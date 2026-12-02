<x-layouts.main :title="__('public.course_create.page_title')">
  @php
    $teacherPreviewCollection = (($isAdmin ?? false) === true ? $teachers : collect([$selectedTeacher]))
      ->filter()
      ->values();

    $teacherPreviewData = $teacherPreviewCollection
      ->map(fn ($teacher) => [
        'id' => (string) $teacher->id,
        'name' => $teacher->full_name,
        'subject' => $teacher->subject ?: __('public.course_create.subject_missing'),
        'experience_label' => __('public.course_create.experience_years', ['years' => (int) $teacher->experience_years]),
        'grades' => $teacher->grades ?: __('profile.all_grades'),
        'image' => $teacher->imageUrl(),
      ])
      ->values()
      ->all();

    $initialTeacherId = (string) old('teacher_id', $selectedTeacher?->id ?? '');
    $initialTeacher = collect($teacherPreviewData)->firstWhere('id', $initialTeacherId);
    $requiresEmailVerification = (bool) ($courseEmailVerificationEnabled ?? false);
    $courseOwner = $courseOwner ?? auth()->user();
    $courseOwnerName = trim((string) ($courseOwner?->name ?: $courseOwner?->buildNameFromParts())) ?: __('public.course_create.default_author');
    $courseOwnerRole = $courseOwner?->localizedRoleLabel() ?: __('public.course_create.default_role');
    $courseOwnerImage = $courseOwner?->avatar_url ?: app_public_asset('temp/img/teacher-default.webp');
    $isAdminEditor = ($isAdmin ?? false) === true;
  @endphp

  <section class="news-hero" id="home">
    <div class="container">
      <div class="news-hero-content prime-reveal">
        <h1>{{ __('public.course_create.hero_title') }}</h1>
        <p>
          @if($requiresEmailVerification)
            {{ __('public.course_create.hero_verify') }}
          @else
            {{ __('public.course_create.hero_instant') }}
          @endif
        </p>
      </div>
    </div>
  </section>

  <main class="news">
    <section class="container news reveal glass-section">
      <div class="course-create-shell">
        <div class="course-create-info-grid">
          <article class="course-create-guide">
            <span class="course-create-eyebrow">{{ __('public.course_create.guide_eyebrow') }}</span>
            <h2>{{ __('public.course_create.guide_title') }}</h2>
            <ul class="course-create-guide-list">
              <li><i class="fa-solid fa-check"></i> {{ __('public.course_create.guide_item_1') }}</li>
              <li><i class="fa-solid fa-check"></i> {{ __('public.course_create.guide_item_2') }}</li>
              <li><i class="fa-solid fa-check"></i> {{ __('public.course_create.guide_item_3') }}</li>
            </ul>
          </article>

          @if($isAdminEditor)
            <aside
              class="course-create-teacher-card"
              data-course-teacher-preview
              data-course-preview='@json($teacherPreviewData)'
              data-course-preview-fallback="{{ app_public_asset('temp/img/teacher-default.webp') }}"
              data-course-initial-teacher-id="{{ $initialTeacherId }}"
            >
              <div class="course-create-teacher-media">
                <img
                  src="{{ $initialTeacher['image'] ?? app_public_asset('temp/img/teacher-default.webp') }}"
                  alt="{{ __('public.course_create.teacher_image_alt') }}"
                  width="64"
                  height="64"
                  data-preview-image
                >
                <div>
                  <span class="course-create-eyebrow">{{ __('public.course_create.public_teacher_card') }}</span>
                  <h3 data-preview-name>{{ $initialTeacher['name'] ?? __('public.course_create.teacher_not_selected') }}</h3>
                  <p data-preview-subject>{{ $initialTeacher['subject'] ?? __('public.course_create.select_teacher_first') }}</p>
                </div>
              </div>

              <div class="course-create-teacher-stats">
                <div class="course-create-teacher-stat">
                  <strong data-preview-experience>{{ $initialTeacher['experience_label'] ?? '-' }}</strong>
                  <span>{{ __('public.course_create.experience') }}</span>
                </div>
                <div class="course-create-teacher-stat">
                  <strong data-preview-grades>{{ $initialTeacher['grades'] ?? '-' }}</strong>
                  <span>{{ __('public.course_create.grades') }}</span>
                </div>
              </div>
            </aside>
          @else
            <aside class="course-create-teacher-card">
              <div class="course-create-teacher-media">
                <img src="{{ $courseOwnerImage }}" alt="{{ $courseOwnerName }}" width="64" height="64">
                <div>
                  <span class="course-create-eyebrow">{{ __('public.course_create.course_author') }}</span>
                  <h3>{{ $courseOwnerName }}</h3>
                  <p>{{ $courseOwnerRole }}</p>
                </div>
              </div>
            </aside>
          @endif
        </div>

        @if(($courseOpenState ?? 'approved') !== 'approved')
          <div class="course-create-request" id="course-open-request-card">
            <h3><i class="fa-solid fa-book-open"></i> {{ __('profile.course_open.title') }}</h3>

            @if($courseOpenState === 'pending')
              <p class="comment-hint"><i class="fa-solid fa-clock"></i> {{ __('profile.course_open.pending') }}</p>
              @if(filled(auth()->user()->course_open_request_reason))
                <p class="comment-hint">{{ __('profile.course_open.reason_sent', ['reason' => auth()->user()->course_open_request_reason]) }}</p>
              @endif
            @elseif($courseOpenState === 'limit')
              <p class="comment-hint">{{ __('profile.course_open.limit_reached') }}</p>
            @else
              <p class="comment-hint">{!! __('profile.course_open.intro') !!}</p>
              <form method="POST" action="{{ route('teacher.courses.request') }}" id="course-open-request-form">
                @csrf
                <button type="submit" class="btn" id="course-open-request-btn">
                  <i class="fa-solid fa-paper-plane"></i> {{ __('profile.course_open.request_button') }}
                </button>
              </form>
            @endif
          </div>
        @else
        <form action="{{ route('teacher.courses.store') }}" method="POST" enctype="multipart/form-data" class="comment-form course-create-form">
          @csrf

          @if($isAdminEditor)
            <select name="teacher_id" class="form-control" required aria-label="{{ __('public.course_create.select_teacher') }}" data-course-teacher-select>
              <option value="">{{ __('public.course_create.select_teacher') }}</option>
              @foreach($teachers as $teacher)
                <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                  {{ $teacher->full_name }}{{ filled($teacher->subject) ? ' - '.$teacher->subject : '' }}
                </option>
              @endforeach
            </select>
          @else
            <p class="course-create-note">
              <i class="fa-solid fa-user-check"></i>
              <span>{!! __('public.course_create.account_note') !!}</span>
              <span class="course-create-note-author">{{ __('public.course_create.author_line', ['name' => $courseOwnerName, 'role' => $courseOwnerRole]) }}</span>
            </p>
          @endif

          <input type="text" name="title" class="comment-input" placeholder="{{ __('public.course_create.title_placeholder') }}" value="{{ old('title') }}" required>

          <div class="course-create-row">
            <input type="text" name="price" class="comment-input" placeholder="{{ __('public.course_create.price_placeholder') }}" value="{{ old('price') }}" required>
            <input type="text" name="duration" class="comment-input" placeholder="{{ __('public.course_create.duration_placeholder') }}" value="{{ old('duration') }}" required>
          </div>

          <label class="comment-label" for="course-start-date">{{ __('public.course_create.start_date') }}</label>
          @include('partials.flatpickr-inline-date-field', [
            'name' => 'start_date',
            'id' => 'course-start-date',
            'value' => old('start_date'),
            'required' => true,
          ])
          @error('start_date')
            <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
          @enderror

          <label class="comment-label" for="course-max-enrollments">{{ __('public.course_create.max_enrollments') }}</label>
          <input type="number" id="course-max-enrollments" name="max_enrollments" class="comment-input" placeholder="{{ __('public.course_create.max_enrollments_placeholder') }}" value="{{ old('max_enrollments') }}" min="1" max="10000">
          @error('max_enrollments')
            <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
          @enderror

          <textarea name="description" rows="5" class="comment-input" placeholder="{{ __('public.course_create.description_placeholder') }}" required>{{ old('description') }}</textarea>

          <label for="course-image" class="comment-label">{{ __('public.course_create.image_label') }}</label>
          <input type="file" id="course-image" name="image" class="comment-input" accept="image/jpeg,image/png,image/webp">
          @error('image')
            <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
          @enderror

          <button class="btn" type="submit">
            @if($requiresEmailVerification)
              <i class="fa-solid fa-paper-plane"></i> {{ __('public.course_create.submit_verify') }}
            @else
              <i class="fa-solid fa-check"></i> {{ __('public.course_create.submit_publish') }}
            @endif
          </button>
        </form>
        @endif
      </div>
    </section>
  </main>

  @push('page_scripts')
    <script src="{{ app_public_asset('temp/js/course-create-page.js') }}?v={{ app_asset_version('temp/js/course-create-page.js') }}"></script>
  @endpush
</x-layouts.main>

@php
  $teacherSubject = localized_model_value($teacher, 'subject');
  $teacherLavozim = localized_model_value($teacher, 'lavozim');
  $teacherToifa = localized_model_value($teacher, 'toifa');
  $teacherAchievements = localized_model_value($teacher, 'achievements');
  $teacherBioPlain = trim(strip_tags((string) localized_model_value($teacher, 'bio')));
  $teacherMetaParts = array_filter([
      $teacher->full_name,
      $teacherLavozim ?: null,
      $teacherSubject ? $teacherSubject.' fani o‘qituvchisi' : null,
      $teacher->experience_years ? $teacher->experience_years.' yillik tajriba' : null,
      $teacherToifa ?: null,
      '81-sonli IDUM, Toshkent',
  ]);
  $teacherSeoDescription = \Illuminate\Support\Str::limit(
      $teacherBioPlain !== '' ? ($teacher->full_name.' — '.$teacherBioPlain) : implode('. ', $teacherMetaParts).'.',
      160
  );
  $teacherCanonicalUrl = route('teacher.show', $teacher);
  $teacherImageUrl = $teacher->image ? seo_absolute_url(app_storage_asset($teacher->image)) : seo_absolute_url('temp/img/teacher-default.webp');
  $teacherSchemaJson = json_encode([
      '@context' => 'https://schema.org',
      '@graph' => [
          array_filter([
              '@type' => 'Person',
              '@id' => $teacherCanonicalUrl.'#person',
              'name' => $teacher->full_name,
              'jobTitle' => $teacherLavozim ?: ($teacherSubject ? $teacherSubject.' o‘qituvchisi' : 'O‘qituvchi'),
              'description' => $teacherSeoDescription,
              'image' => $teacherImageUrl,
              'url' => $teacherCanonicalUrl,
              'worksFor' => ['@type' => 'School', 'name' => '81-sonli IDUM', 'url' => url('/')],
              'knowsAbout' => $teacherSubject ?: null,
          ], fn ($v) => $v !== null && $v !== ''),
          [
              '@type' => 'BreadcrumbList',
              'itemListElement' => [
                  ['@type' => 'ListItem', 'position' => 1, 'name' => '81-IDUM', 'item' => url('/')],
                  ['@type' => 'ListItem', 'position' => 2, 'name' => __('public.layout.nav.teachers'), 'item' => route('teacher')],
                  ['@type' => 'ListItem', 'position' => 3, 'name' => $teacher->full_name, 'item' => $teacherCanonicalUrl],
              ],
          ],
      ],
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP);
@endphp
<x-layouts.main title="{{ $teacher->full_name }} | 81-IDUM" :description="$teacherSeoDescription">
  @push('seo')
    <script type="application/ld+json">{!! $teacherSchemaJson !!}</script>
  @endpush
  <section class="news-hero" id="home">
    <div class="overlay"></div>
    <div class="container">
      <div class="news-hero-content prime-reveal">
        <span class="badge">{{ __('public.teachers.badge') }}</span>
        <h1 class="js-split-text">{{ __('public.teachers.detail_title', ['name' => $teacher->full_name]) }}</h1>
        <p>{{ __('public.teachers.detail_text') }}</p>
        <a href="#teachers-detail" class="btn" style="display: inline-flex; align-items: center;">
          {{ __('public.teachers.detail_jump') }}
          <i class="fa-solid fa-arrow-down" style="margin-left: 6px"></i>
        </a>
      </div>
    </div>
  </section>

  <main>
    <section class="container teachers-detail" id="teachers-detail" data-teacher-stats-url="{{ route('teacher.stats', $teacher) }}">
      <div class="detail-grid">
        <div class="detail-content reveal">
          <span class="eyebrow">{{ __('public.teachers.detail_badge') }}</span>
          <h2 class="js-split-text">{{ $teacher->full_name }}</h2>
          @php
            $teacherRoleLabel = array_filter([$teacherLavozim, $teacherSubject ? $teacherSubject . ' fani' : null]);
            $teacherBioText = localized_model_value($teacher, 'bio');
          @endphp
          @if($teacherRoleLabel !== [])
            <p class="teacher-detail-lavozim" style="font-size: 1.15rem; font-weight: 600; color: var(--primary); margin-top: 4px; margin-bottom: 16px;">
              {{ implode(' · ', $teacherRoleLabel) }}
            </p>
          @endif

          @if(filled($teacherBioText))
            <p class="teacher-detail-summary" style="margin-bottom: 20px; line-height: 1.6; color: var(--muted);">
              {!! nl2br(linkify_text(e($teacherBioText))) !!}
            </p>
          @endif

          <ul class="detail-list">
            @if($teacher->experience_years)
              <li><i class="fa-solid fa-check"></i> {{ __('public.common.years_experience', ['count' => $teacher->experience_years]) }}</li>
            @endif
            @if(filled($teacherToifa))
              <li><i class="fa-solid fa-check"></i> {{ __('public.teachers.detail_toifa') }}: {{ $teacherToifa }}</li>
            @endif
            @if(filled($teacherSubject))
              <li><i class="fa-solid fa-check"></i> {{ __('public.teachers.detail_subject') }}: {{ $teacherSubject }}</li>
            @endif
            <li><i class="fa-solid fa-check"></i> {{ __('public.teachers.detail_grades') }}: {{ $teacher->grades ?: __('public.common.all_grades') }}</li>
          </ul>
          @if(filled($teacherAchievements))
            <div class="teacher-achievements-block">
              <h3 class="teacher-achievements-title"><i class="fa-solid fa-trophy"></i> {{ __('public.teachers.achievements') }}</h3>
              <ul class="detail-list teacher-achievements-list">
                @foreach(preg_split("/\r\n|\r|\n/", $teacherAchievements) as $line)
                  @php $line = trim($line); @endphp
                  @if($line !== '')
                    <li><i class="fa-solid fa-award"></i> {!! linkify_text(e($line)) !!}</li>
                  @endif
                @endforeach
              </ul>
            </div>
          @endif
          <div class="teacher-detail-like-bookmark" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:12px;">
            @auth
              <form action="{{ route('teacher.like', $teacher) }}" method="POST" class="js-like-form">
                @csrf
                <button class="like-btn {{ ($liked ?? false) ? 'liked' : '' }}" type="submit" aria-label="{{ __('public.posts.like_aria') }}">
                  <i class="{{ ($liked ?? false) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                  <span class="like-count">{{ $teacher->likes_count ?? 0 }}</span>
                </button>
              </form>
            @endauth
            @include('posts.partials.bookmark-button', [
              'toggleUrl' => auth()->check() ? route('teacher.bookmark.toggle', $teacher) : null,
              'isSaved' => ($bookmarkedTeacherIds ?? collect())->contains($teacher->id),
              'ariaLabel' => __('public.bookmark.aria_teacher'),
            ])
          </div>
          <div class="teacher-detail-actions">
            <a href="{{ route('teacher') }}" class="btn">{{ __('public.teachers.back_to_teachers') }}</a>
            <button
              type="button"
              class="btn btn-outline share-btn js-share-trigger"
              data-share-url="{{ route('teacher.show', $teacher) }}"
              data-share-title="{{ $teacher->full_name }}"
              data-share-text="{{ __('public.teachers.share_text') }}"
              data-share-success="{{ __('public.teachers.share_success') }}"
            >
              <i class="fa-solid fa-share-nodes"></i> {{ __('public.common.share') }}
            </button>
          </div>
        </div>

        <article class="detail-image-card reveal">
          <img
            src="{{ $teacher->image ? app_storage_asset($teacher->image) : app_public_asset('temp/img/teacher-default.webp') }}"
            alt="{{ $teacher->full_name }} rasmi"
            width="1200"
            height="900"
            loading="lazy"
            decoding="async"
          />
          <div class="image-caption">
            <h3>{{ $teacher->full_name }}</h3>
            <p>{{ $teacherLavozim ?: ($teacherSubject ?: '—') }}</p>
          </div>
        </article>
      </div>
    </section>

    @php
      $teacherCommentLikeUrlTemplate = str_replace(
          '/0/like',
          '/__COMMENT_ID__/like',
          route('teacher.comments.like', ['comment' => 0])
      );
      $teacherCommentConfig = [
        'currentUserId' => auth()->check() ? auth()->id() : null,
        'currentUserIsAdmin' => auth()->check() && auth()->user()->isAdmin(),
        'currentUserIsModerator' => auth()->check() && auth()->user()->isModerator(),
        'currentUserIsOnlyModerator' => auth()->check() && auth()->user()->isOnlyModerator(),
        'updateUrlTemplate' => route('teacher.comments.update', '__COMMENT_ID__'),
        'destroyUrlTemplate' => route('teacher.comments.destroy', '__COMMENT_ID__'),
        'commentLikeUrlTemplate' => $teacherCommentLikeUrlTemplate,
        'storeUrl' => route('teacher.comments.store', $teacher),
        'csrfToken' => csrf_token(),
      ];
    @endphp
    <section
      class="container comments-section"
      id="post-detail"
      data-comment-config='@json($teacherCommentConfig)'
    >

      <div class="section-head">
        <h2 class="js-split-text">{{ __('public.teachers.comments_title') }}</h2>
        <p>{{ __('public.teachers.comments_text') }}</p>
      </div>



      <div class="comments-wrapper">
        <div class="comments-list">
          @if ($comments->isEmpty())
            <p class="comment-empty">{{ __('public.posts.comments_empty') }}</p>
          @else
            @foreach($comments as $comment)
              @include('teacher.partials.comment-item', ['comment' => $comment, 'teacher' => $teacher, 'showReplyForm' => true, 'likedCommentIds' => $likedCommentIds])
            @endforeach
          @endif
        </div>

        <div class="comment-form-box reveal">
          <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px;">
            <h3 style="margin:0;"><i class="fa-solid fa-pen-to-square"></i> {{ __('public.posts.leave_comment') }}</h3>
            <x-site-rule-items area="comment" />
          </div>
          @auth
            <form class="comment-form js-comment-form" action="{{ route('teacher.comments.store', $teacher) }}" method="POST">
              @csrf
              <textarea
                rows="4"
                class="comment-input"
                name="body"
                placeholder="{{ __('public.posts.comment_placeholder') }}"
                maxlength="100"
                required
              >{{ old('body') }}</textarea>

              <button type="submit" class="btn">
                <i class="fa-solid fa-paper-plane"></i> {{ __('public.posts.submit_comment') }}
              </button>
            </form>
          @else
            <p class="comment-hint" style="margin-bottom: 10px;">
              <i class="fa-solid fa-lock"></i> {{ __('public.comments.login_required') }}
            </p>
            <div style="display:flex;gap:10px;flex-wrap:wrap;">
              <a href="{{ route('login') }}" class="btn btn-outline">{{ __('public.common.login') }}</a>
              <a href="{{ route('register') }}" class="btn">{{ __('public.common.register') }}</a>
            </div>
          @endauth
          <p class="comment-hint">
            <i class="fa-solid fa-info-circle"></i> {{ __('public.posts.comment_hint') }}
          </p>
        </div>
      </div>
    </section>

    @if(isset($relatedTeachers) && $relatedTeachers->isNotEmpty())
      <section class="related-teachers-section container reveal" aria-labelledby="related-teachers-heading">
        <h2 id="related-teachers-heading" class="js-split-text related-section-title">
          {{ __('public.teachers.related_title') }}
        </h2>
        @include('teacher.partials.related-grid', [
          'relatedTeachers' => $relatedTeachers,
          'likedTeacherIds' => $likedTeacherIds ?? collect(),
          'bookmarkedTeacherIds' => $bookmarkedTeacherIds ?? collect(),
        ])
      </section>
    @endif
  </main>
</x-loyouts.main>

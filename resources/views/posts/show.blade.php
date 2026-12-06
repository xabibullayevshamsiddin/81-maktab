@php
  $postTitle = localized_model_value($post, 'title');
  $postShort = localized_model_value($post, 'short_content');
  $postContent = localized_model_value($post, 'content');
  $postCategory = localized_model_value($post->category, 'name');
@endphp
<x-layouts.main title="81-IDUM | {{ $postTitle }}">
  @push('seo')
    @php
      $articleUrl = route('post.show', $post);
      $articleImage = $post->image ? seo_absolute_url(app_storage_asset($post->image)) : seo_absolute_url('temp/img/og-image.jpg');
      $articleSchema = [
          '@context' => 'https://schema.org',
          '@graph' => [
              array_filter([
                  '@type' => 'NewsArticle',
                  'headline' => \Illuminate\Support\Str::limit($postTitle, 110, ''),
                  'description' => \Illuminate\Support\Str::limit(strip_tags($postShort), 200),
                  'image' => [$articleImage],
                  'datePublished' => optional($post->created_at)->toIso8601String(),
                  'dateModified' => optional($post->updated_at)->toIso8601String(),
                  'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $articleUrl],
                  'articleSection' => $postCategory ?: null,
                  'inLanguage' => app()->getLocale(),
                  'author' => ['@type' => 'Organization', 'name' => '81-IDUM', 'url' => url('/')],
                  'publisher' => [
                      '@type' => 'Organization',
                      'name' => '81-IDUM',
                      'logo' => ['@type' => 'ImageObject', 'url' => seo_absolute_url('temp/img/photo_2026-02-06_11-05-24-2.jpg')],
                  ],
              ], fn ($value) => $value !== null && $value !== ''),
              [
                  '@type' => 'BreadcrumbList',
                  'itemListElement' => [
                      ['@type' => 'ListItem', 'position' => 1, 'name' => '81-IDUM', 'item' => url('/')],
                      ['@type' => 'ListItem', 'position' => 2, 'name' => __('public.posts.page_title'), 'item' => route('post')],
                      ['@type' => 'ListItem', 'position' => 3, 'name' => $postTitle, 'item' => $articleUrl],
                  ],
              ],
          ],
      ];
    @endphp
    <script type="application/ld+json">{!! json_encode($articleSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
  @endpush
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/post-embed.css') }}?v={{ app_asset_version('temp/css/post-embed.css') }}" />
  @endpush

  <section class="news-hero" id="home">
    <div class="container">
      <div class="news-hero-content prime-reveal">
        <h1 class="js-split-text">{{ $postTitle }}</h1>
        @if($post->category)
          <p>{{ $postCategory }}</p>
        @endif
        <a href="{{ route('post') }}" class="btn" style="margin-top: 16px; display: inline-flex; align-items: center;">
          <i class="fa-solid fa-arrow-left" style="margin-right: 8px"></i> {{ __('public.posts.show_back') }}
        </a>
      </div>
    </div>
  </section>

  @php
    $commentLikeUrlTemplate = str_replace(
        '/comments/0/',
        '/comments/__COMMENT_ID__/',
        route('post.comments.like', ['post' => $post, 'comment' => 0])
    );
    $postCommentConfig = [
      'currentUserId' => auth()->check() ? auth()->id() : null,
      'currentUserIsAdmin' => auth()->check() && auth()->user()->isAdmin(),
      'currentUserIsModerator' => auth()->check() && auth()->user()->isModerator(),
      'currentUserIsOnlyModerator' => auth()->check() && auth()->user()->isOnlyModerator(),
      'updateUrlTemplate' => route('post.comments.update', [$post, '__COMMENT_ID__']),
      'destroyUrlTemplate' => route('post.comments.destroy', [$post, '__COMMENT_ID__']),
      'commentLikeUrlTemplate' => $commentLikeUrlTemplate,
      'storeUrl' => route('post.comments.store', $post),
      'csrfToken' => csrf_token(),
    ];
  @endphp
  <main class="news">
    <section
      class="container news reveal glass-section"
      id="post-detail"
      data-comment-config='@json($postCommentConfig)'
      data-post-stats-url="{{ route('post.stats', $post) }}"
    >
      @if (session('success'))
        <p style="margin: 0 0 12px; color: #0f766e; font-weight: 700;">
          {{ session('success') }}
        </p>
      @endif

      @php
        // Telegram kanaldan kelgan 20 MB+ video saytga yuklanmaydi — Telegramning o'z pleyeri ko'rsatiladi.
        $videoData = \App\Support\VideoEmbed::parse($post->video_url) ?? \App\Support\VideoEmbed::parseTelegram($post->video_url);
        $videoExt = filled($post->video_path) ? strtolower(pathinfo($post->video_path, PATHINFO_EXTENSION)) : '';
      @endphp
      <article class="news-card post-detail-card {{ (! $post->hasVideo() && ! $post->hasImage()) ? 'post-card--text-only' : '' }}">
        @if($post->hasVideo() || $post->hasImage())
        <div class="post-detail-media">
          @if($post->hasVideo())
            @if(filled($post->video_path))
              <video class="post-detail-video-native" controls playsinline preload="metadata" title="{{ $postTitle }}">
                <source
                  src="{{ app_storage_asset($post->video_path) }}"
                  type="{{ $videoExt === 'webm' ? 'video/webm' : 'video/mp4' }}"
                />
                {{ __('public.posts.browser_no_video') }}
              </video>
            @elseif($videoData)
              <div class="post-video-embed post-video-embed--{{ $videoData['type'] }}">
                <div class="post-video-embed-inner">
                  <iframe
                    src="{{ $videoData['src'] }}"
                    title="Video: {{ $postTitle }}"
                    loading="lazy"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    allowfullscreen
                    referrerpolicy="strict-origin-when-cross-origin"
                    style="border:none; border-radius:12px;"
                  ></iframe>
                </div>
              </div>
            @elseif(filled($post->video_url))
              <div class="post-detail-video-external">
                <a class="btn" href="{{ $post->video_url }}" target="_blank" rel="noopener noreferrer">
                  <i class="fa-solid fa-up-right-from-square"></i> {{ __('public.posts.open_video') }}
                </a>
              </div>
            @endif
          @elseif($post->hasImage())
            <img
              src="{{ app_storage_asset($post->image) }}"
              alt="{{ $postTitle }}"
              class="js-image-zoom-trigger zoomable-image"
              data-zoom-src="{{ app_storage_asset($post->image) }}"
              onerror="this.onerror=null; this.closest('.post-detail-media')?.remove();"
              loading="lazy"
              decoding="async"
              width="1200"
              height="900"
              role="button"
              tabindex="0"
            />
          @endif
        </div>
        @endif

        @if($post->category)
          <div style="padding: 12px 16px 0;">
            <span class="badge">
              {{ $postCategory }}
            </span>
          </div>
        @endif

        <div class="icon-links" style="padding-top: 8px;">
          <div class="icon-link">
            <span class="meta"><i class="fa-regular fa-eye"></i> <span class="js-post-views-count">{{ $post->views }}</span></span>
            <span class="meta"><i class="fa-regular fa-comment"></i> <span class="comment-count js-post-comments-count">{{ $post->comments_count }}</span></span>

            @php
              $postLikedByMe = isset($likedPostIds) && $likedPostIds->contains($post->id);
              $bookmarkedPostIds = $bookmarkedPostIds ?? collect();
            @endphp
            <form action="{{ route('post.like', $post) }}" method="POST" class="js-like-form">
              @csrf
              <button class="like-btn {{ $postLikedByMe ? 'liked' : '' }}" type="submit" aria-label="{{ __('public.posts.like_aria') }}">
                <i class="{{ $postLikedByMe ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
                <span class="like-count">{{ $post->likes_count }}</span>
              </button>
            </form>
            @include('posts.partials.bookmark-button', [
              'toggleUrl' => route('post.bookmark.toggle', $post),
              'isSaved' => ($bookmarkedPostIds ?? collect())->contains($post->id),
              'ariaLabel' => __('public.bookmark.aria_post'),
            ])
          </div>
          <div class="icon-link-actions">
            <button
              type="button"
              class="btn btn-sm btn-outline share-btn js-share-trigger"
              data-share-url="{{ route('post.show', $post) }}"
              data-share-title="{{ $postTitle }}"
              data-share-text="{{ __('public.posts.share_text') }}"
              data-share-success="{{ __('public.posts.share_success') }}"
            >
              <i class="fa-solid fa-share-nodes"></i> {{ __('public.common.share') }}
            </button>
          </div>
        </div>

        <h3>{{ $postTitle }}</h3>
        <p>{!! highlight_entities(linkify_text(e($postShort))) !!}</p>

        <div class="post-content">
          {!! nl2br(highlight_entities(linkify_text(e($postContent)))) !!}
        </div>

        @php $postGallery = array_values(array_filter((array) ($post->gallery ?? []))); @endphp
        @if($postGallery !== [])
          <div class="post-gallery" aria-label="{{ __('public.posts.gallery_label') }}">
            @foreach($postGallery as $galleryImage)
              <img
                src="{{ app_storage_asset($galleryImage) }}"
                alt="{{ $postTitle }} — {{ $loop->iteration + 1 }}"
                class="js-image-zoom-trigger zoomable-image"
                data-zoom-src="{{ app_storage_asset($galleryImage) }}"
                loading="lazy"
                decoding="async"
                width="600"
                height="450"
                role="button"
                tabindex="0"
              />
            @endforeach
          </div>
        @endif

        @if(filled($post->source_url))
          <p class="post-source">
            <a href="{{ $post->source_url }}" target="_blank" rel="noopener noreferrer">
              <i class="fa-brands fa-telegram"></i> {{ __('public.posts.view_on_telegram') }}
            </a>
          </p>
        @endif

        @php
          $canEdit = auth()->check() && auth()->user()->canAccessDashboard();
        @endphp

        @if($canEdit)
          <div class="post-admin-actions">
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm post-admin-btn post-admin-btn-edit">{{ __('site.misc.edit') }}</a>
            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" data-confirm="{{ __('site.misc.delete_post_confirm') }}" data-confirm-title="{{ __('site.misc.delete_post_title') }}" data-confirm-variant="danger" data-confirm-ok="{{ __('site.misc.delete') }}">
              @csrf
              @method('DELETE')
              <input type="hidden" name="return_to" value="public">
              <button type="submit" class="btn btn-sm post-admin-btn post-admin-btn-delete">{{ __('site.misc.delete') }}</button>
            </form>
          </div>
        @endif
      </article>

      <div class="comments-wrapper" style="display:grid;">
        <div class="comments-list">
          @if ($comments->isEmpty())
            <p class="comment-empty">{{ __('public.posts.comments_empty') }}</p>
          @else
            @foreach($comments as $comment)
              @include('posts.partials.comment-item', ['comment' => $comment, 'post' => $post, 'showReplyForm' => true, 'likedCommentIds' => $likedCommentIds])
            @endforeach
          @endif
        </div>

        <div class="comment-form-box reveal">
          <div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px;">
            <h3 style="margin:0;"><i class="fa-solid fa-pen-to-square"></i> {{ __('public.posts.leave_comment') }}</h3>
            <x-site-rule-items area="comment" />
          </div>

          @auth
            <form class="comment-form js-comment-form" action="{{ route('post.comments.store', $post) }}" method="POST">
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

      @if(isset($relatedPosts) && $relatedPosts->isNotEmpty())
        <section class="related-posts-section reveal" aria-labelledby="related-posts-heading">
          <h2 id="related-posts-heading" class="js-split-text related-section-title">
            {{ __('public.posts.related_title') }}
          </h2>
          @include('posts.partials.related-grid', ['relatedPosts' => $relatedPosts, 'likedPostIds' => $likedPostIds, 'bookmarkedPostIds' => $bookmarkedPostIds ?? collect()])
          <p class="related-section-more">
            <a href="{{ route('post') }}" class="btn btn-outline btn-sm">{{ __('public.posts.related_all') }}</a>
          </p>
        </section>
      @endif
    </section>
  </main>
</x-loyouts.main>

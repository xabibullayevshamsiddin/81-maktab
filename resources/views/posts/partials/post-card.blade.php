@php
  $likedPostIds = $likedPostIds ?? collect();
  $bookmarkedPostIds = $bookmarkedPostIds ?? collect();
  $postTitle = localized_model_value($post, 'title');
  $postShort = localized_model_value($post, 'short_content');
  $postFullContent = trim(strip_tags((string) localized_model_value($post, 'content')));
  $hasPostImage = $post->hasImage();
  $cardExcerpt = $hasPostImage
      ? $postShort
      : \Illuminate\Support\Str::limit($postFullContent !== '' ? $postFullContent : $postShort, 360);
  $postCategory = localized_model_value($post->category, 'name');
  $kindLabel = localized_post_kind_label($post->post_kind ?? 'general');
  $detailsBtnClass = $detailsBtnClass ?? 'btn btn-sm btn-prime';
  $detailsBtnStyle = $detailsBtnStyle ?? 'margin: 0 16px 16px;';
  $shareTextFinal = $shareText ?? __('public.posts.share_text');
  $shareSuccessFinal = $shareSuccess ?? __('public.posts.share_success');
@endphp
<article class="news-card post-card {{ $hasPostImage ? '' : 'post-card--text-only' }} prime-glow-hover">
  @if($hasPostImage)
    <img
      src="{{ app_storage_asset($post->image) }}"
      alt="{{ $postTitle }}"
      class="js-image-zoom-trigger zoomable-image"
      data-zoom-src="{{ app_storage_asset($post->image) }}"
      onerror="this.onerror=null; this.remove();"
      loading="lazy"
      decoding="async"
      width="1200"
      height="900"
      role="button"
      tabindex="0"
    />
  @endif

  @if($post->category || $post->hasVideo() || $kindLabel || ! $hasPostImage)
    <div class="post-card-badges" style="padding: 0 16px; margin-top: {{ $hasPostImage ? '10px' : '22px' }}; display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
      @if($post->category)
        <span class="badge" style="margin-bottom: 0;">{{ $postCategory }}</span>
      @endif
      @if($kindLabel)
        <span class="badge" style="margin-bottom: 0; background: rgba(21, 101, 192, 0.1); color: var(--primary-2);">{{ $kindLabel }}</span>
      @endif
      @if($post->hasVideo())
        <span class="badge" style="margin-bottom: 0; background: rgba(220, 38, 38, 0.12); color: #b91c1c;">{{ __('public.common.video') }}</span>
      @endif
      @if(! $hasPostImage && $post->created_at)
        <span class="post-card-text-date">{{ $post->created_at->format('d.m.Y') }}</span>
      @endif
    </div>
  @endif

  <h3>{{ $postTitle }}</h3>
  <p>{!! highlight_entities(linkify_text(e($cardExcerpt))) !!}</p>

  <div class="icon-links">
    <div class="icon-link">
      <span class="meta"><i class="fa-regular fa-eye"></i> {{ $post->views }}</span>
      <span class="meta"><i class="fa-regular fa-comment"></i> <span class="comment-count">{{ $post->comments_count }}</span></span>

      <form action="{{ route('post.like', $post) }}" method="POST" class="js-like-form">
        @csrf
        <button class="like-btn {{ $likedPostIds->contains($post->id) ? 'liked' : '' }}" type="submit" aria-label="{{ __('public.posts.like_aria') }}">
          <i class="{{ $likedPostIds->contains($post->id) ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
          <span class="like-count">{{ $post->likes_count }}</span>
        </button>
      </form>


    </div>
    <div class="icon-link-actions">
      <button
        type="button"
        class="btn btn-sm btn-outline share-btn js-share-trigger"
        data-share-url="{{ route('post.show', $post) }}"
        data-share-title="{{ $postTitle }}"
        data-share-text="{{ $shareTextFinal }}"
        data-share-success="{{ $shareSuccessFinal }}"
      >
        <i class="fa-solid fa-share-nodes"></i> {{ __('public.common.share') }}
      </button>
    </div>
  </div>

  <a href="{{ route('post.show', $post) }}" class="{{ $detailsBtnClass }}" style="{{ $detailsBtnStyle }}">{{ __('public.common.details') }}</a>
</article>

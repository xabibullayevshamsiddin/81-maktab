@php
  $showReplyForm = $showReplyForm ?? true;
  $likedCommentIds = $likedCommentIds ?? collect();
  $teacher = $teacher ?? $comment->teacher;
  $commentIsLiked = auth()->check() && $likedCommentIds->contains($comment->id);
  $authUser = auth()->user();
  $canManageComment = $authUser && $authUser->canManageCommentAsStaff($comment->user, $comment->user_id);

  $avatarAccent = (isset($comment->id) && ((int) $comment->id % 2) === 0);
  $avatarUrl = $comment->user?->avatar_url;
  $avatarInitial = \Illuminate\Support\Str::upper(
    \Illuminate\Support\Str::substr(trim((string) ($comment->author_name ?: 'M')), 0, 1)
  );
  $roleKey = $comment->user?->role ?? 'guest';
  $roleLabel = $comment->user?->role_label ?? __('public.comments.guest');
  $commentBodyMax = $comment->parent_id ? 50 : 100;
  $userTheme = $comment->user?->effectiveTheme();
  $donorBadge = $comment->user?->donorBadgeHtml() ?? '';
  $effectThemeType = $userTheme ? (\App\Models\Donation::themeConfig($userTheme)["type"] ?? null) : null;
  $commentStyleClass = $userTheme ? ("comment-style--" . ($comment->user?->donorCommentStyle() ?? "border")) : "";
  $roleCardClass = '';
  $themeOverlayClass = '';
  if ($userTheme && $effectThemeType === 'donor') {
    $themeOverlayClass = 'comment-card--donor comment-card--donor-' . $userTheme;
  } elseif ($userTheme && $effectThemeType === 'admin') {
    $themeOverlayClass = 'comment-card--theme comment-card--theme-' . $userTheme;
  }
@endphp

<article class="comment-card reveal {{ $showReplyForm ? '' : 'comment-item-reply' }} {{ $roleCardClass }} {{ $commentStyleClass }} {{ $themeOverlayClass }}" data-comment-id="{{ $comment->id }}">
  @php
    $replyCount = $comment->replies->count();
    $canReplyMore = $replyCount < 4;
  @endphp
  @if(auth()->check() && $comment->user_id)
    <button type="button" class="comment-avatar comment-avatar--btn {{ $avatarAccent ? 'accent' : '' }} {{ $avatarUrl ? 'comment-avatar--image' : '' }}" data-user-preview-id="{{ $comment->user_id }}" title="{{ __('public.comments.profile_title') }}" aria-label="{{ __('public.comments.profile_aria') }}">
      @if($avatarUrl)
        <img class="comment-avatar-image" src="{{ $avatarUrl }}" alt="" loading="lazy" decoding="async">
      @else
        <span>{{ $avatarInitial }}</span>
      @endif
    </button>
  @else
    <div class="comment-avatar {{ $avatarAccent ? 'accent' : '' }} {{ $avatarUrl ? 'comment-avatar--image' : '' }}">
      @if($avatarUrl)
        <img class="comment-avatar-image" src="{{ $avatarUrl }}" alt="{{ $comment->author_name ?? __('public.comments.guest') }}" loading="lazy" decoding="async">
      @else
        <span>{{ $avatarInitial }}</span>
      @endif
    </div>
  @endif

  <div class="comment-body">
    <div class="comment-meta">
      @php
        $authorStyle = '';
        if ($userTheme && $comment->user) {
          $c = $comment->user->donorUsernameColor();
          $w = $comment->user->donorNameFontWeight();
          if ($c) { $authorStyle .= 'color:' . $c . ';'; }
          $authorStyle .= 'font-weight:' . $w . ';';
        }
        $badgePos    = $comment->user?->donorBadgePosition() ?? 'after';
        $statusEmoji = $comment->user?->donorStatusEmoji() ?? '';
      @endphp
      @if($donorBadge && $badgePos === 'before'){!! $donorBadge !!} @endif
      <strong style="{{ $authorStyle }}">{{ $comment->author_name ?? __('public.comments.guest') }}{{ $statusEmoji ? ' '.$statusEmoji : '' }}</strong>
      @if($donorBadge && $badgePos !== 'before') {!! $donorBadge !!}@endif
      <span class="comment-role-badge role-{{ $roleKey }}">{{ $roleLabel }}</span>
      <span class="comment-date">
        <i class="fa-regular fa-clock"></i>
        {{ $comment->created_at ? $comment->created_at->diffForHumans() : '' }}
      </span>
    </div>

    <p>{!! nl2br(linkify_text(e($comment->body))) !!}</p>

    <div class="comment-actions">
      <form action="{{ route('teacher.comments.like', $comment) }}" method="POST" class="js-like-form">
        @csrf
        <button type="submit" class="like-btn comment-like {{ $commentIsLiked ? 'liked' : '' }}" aria-label="{{ __('public.comments.like') }}">
          <i class="{{ $commentIsLiked ? 'fa-solid' : 'fa-regular' }} fa-heart"></i>
          <span class="like-count">{{ $comment->likes_count ?? 0 }}</span>
        </button>
      </form>

	      @if ($showReplyForm && auth()->check() && $canReplyMore)
	        <button
          type="button"
          class="comment-reply js-comment-reply-toggle"
          aria-label="{{ __('site.misc.reply') }}"
          data-reply-parent-id="{{ $comment->id }}"
        >
          <i class="fa-regular fa-comment"></i>
          {{ __('site.misc.reply') }}
        </button>

        <div class="js-comment-reply-form-wrapper comment-reply-form-wrapper" hidden>
          <form
            class="comment-form comment-form-inline js-comment-form js-comment-reply-form"
            action="{{ route('teacher.comments.store', $teacher) }}"
            method="POST"
          >
            @csrf
            <input type="hidden" name="parent_id" value="{{ $comment->id }}" />
              <input
                type="text"
                class="comment-input"
                name="body"
                placeholder="{{ __('public.comments.reply_placeholder') }}"
                maxlength="50"
                required
              />
            <button class="btn btn-sm" type="submit">{{ __('public.comments.reply_submit') }}</button>
          </form>
	        </div>
	      @endif

        <a
          href="{{ route('contact', ['note' => 'Izoh bo\'yicha murojaat', 'message' => 'Ustoz izohi ID: '.$comment->id.' | Ustoz: '.($teacher?->slug ?? $teacher?->id).' | Muammo: ']) }}"
          class="comment-reply"
        >
          <i class="fa-regular fa-flag"></i>
          Shikoyat
        </a>

	      @if ($canManageComment)
        <details class="comment-action-box">
          <summary><i class="fa-solid fa-pen" style="margin-right: 6px;"></i> {{ __('site.misc.edit') }}</summary>
          <form
            class="comment-form comment-form-inline js-comment-form js-comment-edit-form"
            action="{{ route('teacher.comments.update', $comment) }}"
            method="POST"
            data-comment-id="{{ $comment->id }}"
          >
            @csrf
            @method('PUT')
              <input
                type="text"
                class="comment-input"
                name="body"
                value="{{ $comment->body }}"
                maxlength="{{ $commentBodyMax }}"
                required
              />
            <button class="btn btn-sm" type="submit">{{ __('public.comments.save') }}</button>
          </form>
        </details>

        <form
          class="js-comment-form js-comment-delete-form"
          action="{{ route('teacher.comments.destroy', $comment) }}"
          method="POST"
          data-comment-id="{{ $comment->id }}"
          data-confirm="{{ __('public.comments.delete_confirm') }}" data-confirm-title="{{ __('public.comments.delete_title') }}" data-confirm-variant="danger" data-confirm-ok="{{ __('public.comments.delete_ok') }}"
        >
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm comment-delete-btn">
            <i class="fa-solid fa-trash" style="margin-right: 8px;"></i> O'chirish
          </button>
        </form>
      @endif

      @php
        $canBlockCommentAuthor = $authUser && $comment->user && ($authUser->isAdmin() || $authUser->isModerator()) && (int) $comment->user->id !== (int) $authUser->id && !$comment->user->isAdmin();
      @endphp

      @if($canBlockCommentAuthor)
        <button
          type="button"
          class="btn btn-sm comment-block-btn"
          style="background: rgba(239, 68, 68, 0.1); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.25); border-radius: 8px; font-weight: 600; padding: 4px 10px; display: inline-flex; align-items: center; gap: 5px; cursor: pointer; transition: all 0.2s;"
          title="{{ __('site.misc.block_user') }}"
          onclick="openCommentUserBlockModal({{ $comment->user->id }}, '{{ addslashes($comment->user->name) }}', {{ (int) $comment->user->block_count }})"
        >
          <i class="fa-solid fa-ban"></i> Bloklash
        </button>
      @endif
    </div>
  </div>

  @if ($comment->replies->isNotEmpty())
    <details class="comment-replies-toggle">
      <summary>{{ __('public.comments.read_replies', ['count' => $replyCount]) }}</summary>
      <div class="comment-list comment-replies">
        @foreach($comment->replies as $reply)
          @include('teacher.partials.comment-item', ['comment' => $reply, 'teacher' => $teacher, 'showReplyForm' => false, 'likedCommentIds' => $likedCommentIds])
        @endforeach
      </div>
    </details>
  @endif
</article>

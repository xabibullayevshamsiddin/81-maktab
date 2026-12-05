@props(['area' => 'comment'])
@php
  $presets = [
    'comment' => [
      'button' => __('public.comments.rules_button'),
      'button_icon' => 'fa-solid fa-list-check',
      'kicker' => __('public.comments.rules_kicker'),
      'title' => __('public.comments.rules_title'),
      'description' => __('public.comments.rules_description'),
      'items' => [
        [
          'icon' => 'fa-solid fa-handshake-angle',
          'title' => __('public.comments.rule_1_title'),
          'body' => __('public.comments.rule_1_body'),
        ],
        [
          'icon' => 'fa-solid fa-lightbulb',
          'title' => __('public.comments.rule_2_title'),
          'body' => __('public.comments.rule_2_body'),
        ],
        [
          'icon' => 'fa-solid fa-ban',
          'title' => __('public.comments.rule_3_title'),
          'body' => __('public.comments.rule_3_body'),
        ],
        [
          'icon' => 'fa-solid fa-user-shield',
          'title' => __('public.comments.rule_4_title'),
          'body' => __('public.comments.rule_4_body'),
        ],
        [
          'icon' => 'fa-solid fa-scale-balanced',
          'title' => __('public.comments.rule_5_title'),
          'body' => __('public.comments.rule_5_body'),
        ],
      ],
    ],
    'contact' => [
      'button' => __('public.comments.contact_rules_button'),
      'button_icon' => 'fa-solid fa-envelope-open-text',
      'kicker' => __('public.comments.contact_rules_kicker'),
      'title' => __('public.comments.contact_rules_title'),
      'description' => __('public.comments.contact_rules_description'),
      'items' => [
        [
          'icon' => 'fa-solid fa-id-card',
          'title' => __('public.comments.contact_rule_1_title'),
          'body' => __('public.comments.contact_rule_1_body'),
        ],
        [
          'icon' => 'fa-solid fa-pen-ruler',
          'title' => __('public.comments.contact_rule_2_title'),
          'body' => __('public.comments.contact_rule_2_body'),
        ],
        [
          'icon' => 'fa-solid fa-clock-rotate-left',
          'title' => __('public.comments.contact_rule_3_title'),
          'body' => __('public.comments.contact_rule_3_body'),
        ],
        [
          'icon' => 'fa-solid fa-comments',
          'title' => __('public.comments.contact_rule_4_title'),
          'body' => __('public.comments.contact_rule_4_body'),
        ],
        [
          'icon' => 'fa-solid fa-triangle-exclamation',
          'title' => __('public.comments.contact_rule_5_title'),
          'body' => __('public.comments.contact_rule_5_body'),
        ],
      ],
    ],
  ];
  $config = $presets[$area] ?? $presets['comment'];
  $list = collect($config['items']);
@endphp
@if($list->isNotEmpty())
  <button
    type="button"
    class="btn btn-outline btn-sm site-rules-open site-rules-main-btn"
    data-dialog="rules-all-{{ $area }}"
    data-area="{{ $area }}"
  >
    <i class="{{ $config['button_icon'] ?? 'fa-solid fa-circle-info' }}"></i>
    <span>{{ $config['button'] }}</span>
  </button>
  <dialog
    id="rules-all-{{ $area }}"
    class="site-rules-dialog"
    data-area="{{ $area }}"
    aria-labelledby="site-rules-title-{{ $area }}"
    aria-describedby="site-rules-desc-{{ $area }}"
  >
    <div class="site-rules-dialog-shell">
      <div class="site-rules-dialog-inner">
        <div class="site-rules-dialog-head">
          <div class="site-rules-dialog-head-copy">
            <span class="site-rules-dialog-kicker">{{ $config['kicker'] }}</span>
            <strong id="site-rules-title-{{ $area }}">{{ $config['title'] }}</strong>
            <p id="site-rules-desc-{{ $area }}">
              {{ $config['description'] }}
            </p>
          </div>
          <button type="button" class="site-rules-close" aria-label="{{ __('public.layout.close') }}">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
        <div class="site-rules-dialog-body site-rules-dialog-body--stack">
          @foreach($list as $item)
            @php
              $icon = data_get($item, 'icon');
              $title = data_get($item, 'title');
              $body = data_get($item, 'body');
            @endphp
            <section class="site-rule-block">
              <span class="site-rule-block-index">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
              <div class="site-rule-block-content">
                <p class="site-rule-block-title">
                  <span class="site-rule-block-icon" aria-hidden="true">
                    @if(filled($icon))
                      <i class="{{ $icon }}"></i>
                    @else
                      <i class="fa-solid fa-circle-info"></i>
                    @endif
                  </span>
                  <span>{{ $title }}</span>
                </p>
                <div class="site-rule-block-text">{!! nl2br(e($body)) !!}</div>
              </div>
            </section>
          @endforeach
        </div>
        <div class="site-rules-dialog-foot">
          <button type="button" class="btn btn-sm site-rules-close site-rules-close-btn">{{ __('public.comments.rules_ok') }}</button>
        </div>
      </div>
    </div>
  </dialog>
@endif

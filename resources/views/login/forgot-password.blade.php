<x-layouts.main :title="__('auth_pages.forgot.page_title')">
  @push('page_styles')
    <style>
      .smart-id-wrap {
        display: flex;
        align-items: stretch;
        border: 1.5px solid var(--border, var(--gray-200));
        border-radius: 14px;
        overflow: hidden;
        background: var(--surface, #fff);
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
        min-height: 52px;
        width: 100%;
        box-sizing: border-box;
      }
      .smart-id-wrap:focus-within {
        border-color: var(--primary, var(--brand-500));
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.14);
      }
      .smart-id-prefix {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 0 12px;
        font-size: 14px;
        font-weight: 800;
        color: var(--primary, var(--brand-600));
        background: rgba(59, 130, 246, 0.08);
        border-right: 1px solid var(--border, var(--gray-200));
        user-select: none;
        white-space: nowrap;
        min-height: 52px;
        box-sizing: border-box;
      }
      .smart-id-wrap.is-email .smart-id-code {
        display: none;
      }
      .smart-id-wrap .smart-id-input {
        flex: 1;
        border: none !important;
        outline: none !important;
        background: transparent !important;
        border-radius: 0 !important;
        padding: 14px 16px !important;
        box-shadow: none !important;
        color: var(--text, var(--gray-800));
        min-width: 0;
        font-size: 15px;
        min-height: 52px;
        box-sizing: border-box;
      }
      :root[data-theme='dark'] .smart-id-wrap {
        background: rgba(15, 23, 42, 0.65);
        border-color: rgba(148, 163, 184, 0.22);
      }
      :root[data-theme='dark'] .smart-id-prefix {
        background: rgba(56, 189, 248, 0.1);
        border-right-color: rgba(148, 163, 184, 0.18);
        color: var(--gray-200);
      }
      :root[data-theme='dark'] .smart-id-wrap .smart-id-input {
        color: var(--gray-50);
      }
    </style>
  @endpush

  <section class="signin-hero">
    <div class="container">
      <h1>{{ __('auth_pages.forgot.hero_title') }}</h1>
      <p>{{ __('auth_pages.forgot.hero_text') }}</p>
    </div>
  </section>

  <main class="signin-section">
    <div class="container">
      <div class="signin-card">
        <div class="signin-card-icon">
          <i class="fa-solid fa-unlock-keyhole"></i>
        </div>
        <h2>{{ __('auth_pages.forgot.card_title') }}</h2>
        <p class="signin-subtitle">{{ __('auth_pages.forgot.subtitle') }}</p>

        <div class="signin-helper-box">
          <strong>{{ __('auth_pages.forgot.helper_title') }}</strong>
          <p>{{ __('auth_pages.forgot.helper_text') }}</p>
        </div>

        <form action="{{ route('password.forgot.send') }}" method="POST" class="signin-form">
          @csrf
          <label for="forgot-identifier">{{ __('auth_pages.login.identifier') }}</label>
          <div class="smart-id-wrap" id="forgot-id-wrap">
            <span class="smart-id-prefix" aria-hidden="true">
              <i class="fa-solid fa-phone" id="forgot-id-icon"></i>
              <span class="smart-id-code">+998</span>
            </span>
            <input
              type="text"
              id="forgot-identifier"
              name="identifier"
              value="{{ old('identifier', old('phone', $identifier ?? ($phone ?? ''))) }}"
              placeholder="{{ __('auth_pages.login.identifier_placeholder') }}"
              required
              autocomplete="username"
              class="smart-id-input"
            />
          </div>
          @error('identifier')
            <p class="form-message" style="color:var(--red-600);">{{ $message }}</p>
          @enderror
          @error('phone')
            <p class="form-message" style="color:var(--red-600);">{{ $message }}</p>
          @enderror

          <button class="btn" type="submit">{{ __('auth_pages.forgot.submit') }}</button>
        </form>

        <div class="signin-divider">
          <span>{{ __('auth_pages.common.or') }}</span>
        </div>

        <p class="signin-register">
          {{ __('auth_pages.forgot.login_text') }} <a href="{{ route('login') }}">{{ __('auth_pages.forgot.login_link') }}</a>
        </p>
      </div>
    </div>
  </main>

  <script>
    (function() {
      var input = document.getElementById('forgot-identifier');
      var wrap = document.getElementById('forgot-id-wrap');
      var icon = document.getElementById('forgot-id-icon');
      if (!input || !wrap) return;

      function syncMode() {
        var val = input.value.trim();
        var isEmailLike = /[a-zA-Z@]/.test(val);
        if (isEmailLike) {
          wrap.classList.add('is-email');
          if (icon) icon.className = 'fa-regular fa-envelope';
        } else {
          wrap.classList.remove('is-email');
          if (icon) icon.className = 'fa-solid fa-phone';
          if (/^\+?998/.test(val)) {
            input.value = val.replace(/^\+?998\s*/, '');
          }
        }
      }

      input.addEventListener('input', syncMode);
      syncMode();

      if (input.form) {
        input.form.addEventListener('submit', function() {
          var val = input.value.trim();
          if (!/[a-zA-Z@]/.test(val)) {
            var digits = val.replace(/[^\d]/g, '');
            if (digits.length === 9 && !digits.startsWith('998')) {
              input.value = '+998' + digits;
            }
          }
        });
      }
    })();
  </script>
</x-layouts.main>

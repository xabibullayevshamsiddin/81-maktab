<x-layouts.main :title="__('auth_pages.login.page_title')">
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
                margin: 0;
                font-size: 14px;
                font-weight: 800;
                color: var(--primary, var(--brand-600));
                background: rgba(59, 130, 246, 0.08);
                border-right: 1px solid var(--border, var(--gray-200));
                user-select: none;
                white-space: nowrap;
                min-height: 52px;
                box-sizing: border-box;
                transition: all 0.2s ease;
            }
            .smart-id-prefix i {
                font-size: 14px;
                opacity: 0.9;
            }
            .smart-id-wrap.is-email .smart-id-prefix {
                color: var(--sky-600);
                background: rgba(14, 165, 233, 0.1);
                padding: 0 14px;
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
            .smart-id-wrap .smart-id-input::placeholder {
                color: var(--muted, var(--gray-400));
                opacity: 0.72;
            }
            :root[data-theme='dark'] .smart-id-wrap {
                background: rgba(15, 23, 42, 0.65);
                border-color: rgba(148, 163, 184, 0.22);
            }
            :root[data-theme='dark'] .smart-id-wrap:focus-within {
                border-color: var(--sky-400);
                box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
            }
            :root[data-theme='dark'] .smart-id-prefix {
                background: rgba(56, 189, 248, 0.1);
                border-right-color: rgba(148, 163, 184, 0.18);
                color: var(--gray-200);
            }
            :root[data-theme='dark'] .smart-id-wrap.is-email .smart-id-prefix {
                color: var(--sky-400);
            }
            :root[data-theme='dark'] .smart-id-wrap .smart-id-input {
                color: var(--gray-50);
            }

            .signin-label-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 10px;
                margin-bottom: -8px;
            }
            .signin-forgot-inline {
                font-size: 13px;
                font-weight: 700;
                color: var(--brand-600);
                text-decoration: none;
                transition: opacity 0.2s ease;
            }
            .signin-forgot-inline:hover {
                text-decoration: underline;
            }
            :root[data-theme='dark'] .signin-forgot-inline {
                color: var(--sky-400);
            }

            .signin-remember-row {
                display: flex;
                align-items: center;
                gap: 10px;
                margin: -4px 0 2px;
                cursor: pointer;
                user-select: none;
                font-size: 14px;
                font-weight: 500;
                color: var(--muted, var(--gray-500));
            }
            .signin-remember-row input[type='checkbox'] {
                width: 18px !important;
                height: 18px !important;
                min-height: 18px !important;
                padding: 0 !important;
                margin: 0;
                border-radius: 5px !important;
                accent-color: var(--sky-500);
                cursor: pointer;
                flex-shrink: 0;
            }

            .signin-submit-btn {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
            }

            .signin-alert {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                margin: 0 0 16px;
                padding: 12px 14px;
                border-radius: 12px;
                border: 1px solid rgba(220, 38, 38, 0.18);
                background: rgba(254, 242, 242, 0.95);
                color: var(--red-800);
                font-size: 14px;
                line-height: 1.5;
            }
            :root[data-theme='dark'] .signin-alert {
                border-color: rgba(248, 113, 113, 0.35);
                background: rgba(127, 29, 29, 0.28);
                color: var(--red-200);
            }

            .signin-divider {
                display: flex;
                align-items: center;
                gap: 14px;
                margin: 22px 0 18px;
                color: var(--muted, var(--gray-400));
                font-size: 13px;
                font-weight: 600;
            }
            .signin-divider::before,
            .signin-divider::after {
                content: '';
                flex: 1;
                height: 1px;
                background: var(--border, rgba(148, 163, 184, 0.25));
            }

            .auth-providers-stack {
                display: flex;
                flex-direction: column;
                gap: 11px;
            }
            .auth-provider-form {
                margin: 0;
                width: 100%;
            }
            .auth-provider-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 11px;
                width: 100%;
                min-height: 49px;
                padding: 11px 16px;
                border-radius: 12px;
                border: 1px solid rgba(148, 163, 184, 0.32);
                background: var(--surface, #ffffff);
                color: var(--text, var(--gray-900));
                font-size: 14.5px;
                font-weight: 600;
                text-decoration: none;
                cursor: pointer;
                transition: transform 0.18s ease, border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
                box-sizing: border-box;
            }
            .auth-provider-btn:hover {
                transform: translateY(-1px);
                border-color: rgba(59, 130, 246, 0.55);
                background: rgba(59, 130, 246, 0.05);
                box-shadow: 0 6px 18px rgba(15, 23, 42, 0.08);
            }
            .auth-provider-btn:active {
                transform: translateY(0);
            }
            .auth-provider-icon {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 22px;
                height: 22px;
                flex-shrink: 0;
                font-size: 17px;
            }
            .auth-provider-icon--email {
                color: var(--sky-600);
            }
            .auth-provider-icon--telegram {
                color: #229ED9;
                font-size: 19px;
            }
            :root[data-theme='dark'] .auth-provider-btn {
                background: rgba(15, 23, 42, 0.55);
                border-color: rgba(148, 163, 184, 0.22);
                color: var(--gray-100);
            }
            :root[data-theme='dark'] .auth-provider-btn:hover {
                background: rgba(30, 41, 59, 0.85);
                border-color: rgba(56, 189, 248, 0.5);
                box-shadow: 0 8px 22px rgba(0, 0, 0, 0.28);
            }
            :root[data-theme='dark'] .auth-provider-icon--email {
                color: var(--sky-400);
            }
            :root[data-theme='dark'] .auth-provider-icon--telegram {
                color: var(--sky-400);
            }
            @media (max-width: 420px) {
                .smart-id-prefix {
                    padding: 0 9px;
                    font-size: 13px;
                }
                .smart-id-wrap .smart-id-input {
                    padding: 13px 12px !important;
                    font-size: 14px;
                }
                .auth-provider-btn {
                    font-size: 13.5px;
                    padding: 10px 12px;
                }
            }
        </style>
    @endpush

    <section class="signin-hero">
        <div class="container">
            <h1>{{ __('auth_pages.login.hero_title') }}</h1>
            <p>{{ __('auth_pages.login.hero_text') }}</p>
        </div>
    </section>

    <main class="signin-section">
        <div class="container">
            <div class="signin-card">
                <div class="signin-card-icon">
                    <i class="fa-solid fa-user-graduate"></i>
                </div>
                <h2>{{ __('auth_pages.login.card_title') }}</h2>
                <p class="signin-subtitle">{{ __('auth_pages.login.subtitle') }}</p>

                @if (session('error'))
                    <div class="signin-alert" role="alert">
                        <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <form action="{{ route('authenticate') }}" method="POST" class="signin-form" id="signin-form-server">
                    @csrf

                    <label for="signin-login">{{ __('auth_pages.login.identifier') }}</label>
                    <div class="smart-id-wrap" id="signin-id-wrap">
                        <span class="smart-id-prefix" id="signin-id-prefix" aria-hidden="true">
                            <i class="fa-solid fa-phone" id="signin-id-icon"></i>
                            <span class="smart-id-code">+998</span>
                        </span>
                        <input
                            type="text"
                            id="signin-login"
                            name="login"
                            value="{{ old('login', old('phone')) }}"
                            placeholder="{{ __('auth_pages.login.identifier_placeholder') }}"
                            required
                            autocomplete="username"
                            class="smart-id-input"
                        />
                    </div>

                    <div class="signin-label-row">
                        <label for="signin-password">{{ __('auth_pages.login.password') }}</label>
                        <a href="{{ route('password.forgot.form') }}" class="signin-forgot-inline">
                            {{ __('auth_pages.login.forgot') }}
                        </a>
                    </div>
                    <div class="pw-wrap">
                        <input
                            type="password"
                            id="signin-password"
                            name="password"
                            placeholder="{{ __('auth_pages.login.password_placeholder') }}"
                            required
                            autocomplete="current-password"
                        />
                        <button type="button" class="pw-toggle" aria-label="{{ __('auth_pages.common.show_password') }}" data-target="signin-password">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>

                    @error('login')
                        <p class="form-message" style="color:var(--red-600);">{{ $message }}</p>
                    @enderror
                    @error('phone')
                        <p class="form-message" style="color:var(--red-600);">{{ $message }}</p>
                    @enderror

                    <label class="signin-remember-row" for="signin-remember">
                        <input type="checkbox" id="signin-remember" name="remember" value="1" {{ old('remember', '1') ? 'checked' : '' }} />
                        <span>{{ __('auth_pages.login.remember') }}</span>
                    </label>

                    <button class="btn signin-submit-btn" type="submit">
                        <span>{{ __('auth_pages.login.submit') }}</span>
                        <i class="fa-solid fa-arrow-right"></i>
                    </button>
                </form>

                @include('login.partials.social-auth-buttons')

                <p class="signin-register" style="margin-top:20px;">
                    {{ __('auth_pages.login.register_text') }} <a href="{{ route('register') }}">{{ __('auth_pages.login.register_link') }}</a>
                </p>
            </div>
        </div>
    </main>

    <script>
        (function() {
            var input = document.getElementById('signin-login');
            var wrap = document.getElementById('signin-id-wrap');
            var icon = document.getElementById('signin-id-icon');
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

            var form = input.closest('form');
            if (form) {
                form.addEventListener('submit', function() {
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

<x-layouts.main :title="__('auth_pages.email_code.page_title')">
    @push('page_styles')
        <style>
            .email-otp-info {
                margin: 0 0 18px;
                padding: 13px 15px;
                border-radius: 12px;
                background: rgba(14, 165, 233, 0.08);
                border: 1px solid rgba(14, 165, 233, 0.22);
                color: var(--muted, var(--gray-600));
                font-size: 13.5px;
                line-height: 1.55;
                text-align: left;
            }
            :root[data-theme='dark'] .email-otp-info {
                background: rgba(14, 165, 233, 0.14);
                border-color: rgba(56, 189, 248, 0.28);
                color: var(--gray-300);
            }
            .email-otp-back {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                margin-top: 18px;
                color: var(--muted);
                font-size: 14px;
                font-weight: 600;
                text-decoration: none;
            }
            .email-otp-back:hover {
                color: var(--text);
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
        </style>
    @endpush

    <section class="signin-hero">
        <div class="container">
            <h1>{{ __('auth_pages.email_code.hero_title') }}</h1>
            <p>{{ __('auth_pages.email_code.hero_text') }}</p>
        </div>
    </section>

    <main class="signin-section">
        <div class="container">
            <div class="signin-card">
                <div class="signin-card-icon">
                    <i class="fa-regular fa-envelope"></i>
                </div>
                <h2>{{ __('auth_pages.email_code.card_title') }}</h2>
                <p class="signin-subtitle">{{ __('auth_pages.email_code.subtitle') }}</p>

                @if (session('error'))
                    <div class="signin-alert" role="alert">
                        <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                <div class="email-otp-info">
                    <i class="fa-solid fa-circle-info" style="color:var(--sky-600);margin-right:6px;"></i>
                    {{ __('auth_pages.email_code.hint') }}
                </div>

                <form action="{{ route('login.email-code.send') }}" method="POST" class="signin-form">
                    @csrf
                    <label for="email-otp-address">{{ __('auth_pages.email_code.email_label') }}</label>
                    <input
                        type="email"
                        id="email-otp-address"
                        name="email"
                        value="{{ old('email', $email ?? '') }}"
                        placeholder="ism@gmail.com"
                        required
                        autocomplete="email"
                        autofocus
                    />
                    @error('email')
                        <p class="form-message" style="color:var(--red-600);">{{ $message }}</p>
                    @enderror

                    <button class="btn" type="submit" style="display:inline-flex;align-items:center;justify-content:center;gap:8px;">
                        <i class="fa-solid fa-paper-plane"></i>
                        <span>{{ __('auth_pages.email_code.submit') }}</span>
                    </button>
                </form>

                <div style="text-align:center;">
                    <a href="{{ route('login') }}" class="email-otp-back">
                        <i class="fa-solid fa-arrow-left"></i>
                        {{ __('auth_pages.email_code.back_to_login') }}
                    </a>
                </div>
            </div>
        </div>
    </main>
</x-layouts.main>

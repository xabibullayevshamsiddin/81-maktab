<x-layouts.main :title="__('auth_pages.email_code.verify_page_title')">
    @push('page_styles')
        <style>
            .verify-hero {
                text-align: center;
                padding: 130px 1rem 48px;
                background: linear-gradient(135deg, var(--brand-950) 0%, #14559b 50%, #1a6bb5 100%);
                color: #fff;
            }
            .verify-hero h1 { font-size: clamp(26px, 4vw, 36px); font-weight: 700; color: #fff; margin-bottom: 8px; }
            .verify-hero p { color: #d8e7ff; font-size: 1rem; max-width: 520px; margin: 0 auto; }
            .verify-card {
                max-width: 440px;
                margin: 2rem auto 4rem;
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: 1.25rem;
                padding: 2.25rem 1.75rem;
                text-align: center;
            }
            .verify-card-icon {
                width: 68px;
                height: 68px;
                border-radius: 50%;
                background: linear-gradient(135deg, var(--sky-500), var(--brand-600));
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.2rem;
                font-size: 1.85rem;
                color: #fff;
                box-shadow: 0 8px 24px rgba(14, 165, 233, 0.28);
            }
            .verify-email-pill {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 14px;
                border-radius: 999px;
                background: rgba(14, 165, 233, 0.1);
                border: 1px solid rgba(14, 165, 233, 0.25);
                color: var(--text);
                font-size: 13.5px;
                font-weight: 700;
                margin-bottom: 1.25rem;
                word-break: break-all;
            }
            .code-input-group {
                display: flex;
                gap: 8px;
                justify-content: center;
                margin-bottom: 1.25rem;
            }
            .code-input {
                width: 48px;
                height: 58px;
                text-align: center;
                font-size: 1.45rem;
                font-weight: 700;
                border: 2px solid var(--border);
                border-radius: 12px;
                background: var(--bg);
                color: var(--text);
                outline: none;
                transition: all 0.2s ease;
                padding: 0 !important;
            }
            .code-input:focus {
                border-color: var(--sky-500);
                box-shadow: 0 0 0 3px rgba(14, 165, 233, 0.2);
            }
            .verify-btn {
                display: flex;
                align-items: center;
                justify-content: center;
                gap: 8px;
                width: 100%;
                padding: 14px 20px;
                border-radius: 12px;
                background: linear-gradient(135deg, var(--sky-500), var(--brand-600));
                color: #fff;
                font-size: 1rem;
                font-weight: 700;
                cursor: pointer;
                border: none;
                margin-bottom: 1rem;
                box-shadow: 0 6px 20px rgba(14, 165, 233, 0.3);
            }
            .resend-btn {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 10px 16px;
                border-radius: 999px;
                background: rgba(14, 165, 233, 0.1);
                color: var(--sky-600);
                font-size: 0.9rem;
                font-weight: 600;
                border: 1px solid rgba(14, 165, 233, 0.25);
                cursor: pointer;
            }
            :root[data-theme='dark'] .resend-btn {
                color: var(--sky-400);
            }
            .verify-back {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                margin-top: 1rem;
                color: var(--muted);
                font-size: 0.85rem;
                text-decoration: none;
                font-weight: 600;
            }
            .verify-alert-success {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                margin: 0 0 14px;
                padding: 11px 13px;
                border-radius: 12px;
                border: 1px solid rgba(22, 163, 74, 0.25);
                background: rgba(22, 163, 74, 0.1);
                color: var(--green-700);
                font-size: 13.5px;
                text-align: left;
            }
            :root[data-theme='dark'] .verify-alert-success {
                color: var(--green-400);
            }
            @media (max-width: 400px) {
                .code-input { width: 42px; height: 52px; font-size: 1.25rem; }
                .code-input-group { gap: 6px; }
                .verify-card { padding: 1.75rem 1.1rem; }
            }
        </style>
    @endpush

    <section class="verify-hero">
        <div class="container">
            <h1>{{ __('auth_pages.email_code.verify_hero_title') }}</h1>
            <p>{{ __('auth_pages.email_code.verify_hero_text') }}</p>
        </div>
    </section>

    <main class="signin-section">
        <div class="container">
            <div class="verify-card">
                <div class="verify-card-icon">
                    <i class="fa-solid fa-envelope-open-text"></i>
                </div>
                <h2 style="font-size:1.35rem;font-weight:700;color:var(--text);margin-bottom:0.5rem;">
                    {{ __('auth_pages.email_code.verify_card_title') }}
                </h2>
                <p style="color:var(--muted);font-size:0.9rem;margin-bottom:1rem;">
                    {{ __('auth_pages.email_code.verify_subtitle') }}
                </p>

                <div class="verify-email-pill">
                    <i class="fa-regular fa-envelope" style="color:var(--sky-500);"></i>
                    <span>{{ $email }}</span>
                </div>

                @if (session('success'))
                    <div class="verify-alert-success">
                        <i class="fa-solid fa-circle-check" style="margin-top:2px;"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ $verifyRoute }}" method="POST" id="email-otp-form">
                    @csrf
                    <input type="hidden" name="code" id="email-real-code-input" value="">
                    <div class="code-input-group">
                        <input type="text" class="code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" autofocus>
                        <input type="text" class="code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off">
                        <input type="text" class="code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off">
                        <input type="text" class="code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off">
                        <input type="text" class="code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off">
                        <input type="text" class="code-input" maxlength="1" inputmode="numeric" pattern="[0-9]*" autocomplete="off">
                    </div>

                    @error('code')
                        <p class="form-message" style="color:var(--red-600);margin-bottom:1rem;">{{ $message }}</p>
                    @enderror

                    <button class="verify-btn" type="submit">
                        <i class="fa-solid fa-check"></i>
                        <span>{{ __('auth_pages.email_code.verify_submit') }}</span>
                    </button>
                </form>

                <form action="{{ $resendRoute }}" method="POST" style="margin-bottom:0.75rem;">
                    @csrf
                    <button type="submit" class="resend-btn" id="email-resend-btn">
                        <i class="fa-solid fa-rotate"></i>
                        <span id="email-resend-text">{{ __('auth_pages.email_code.resend') }}</span>
                    </button>
                </form>
                <div id="email-resend-countdown" style="font-size:0.82rem;color:var(--muted);margin-bottom:0.5rem;"></div>

                <a href="{{ $backRoute }}" class="verify-back">
                    <i class="fa-solid fa-arrow-left"></i>
                    {{ __('auth_pages.email_code.change_email') }}
                </a>
            </div>
        </div>
    </main>

    <script>
        (function() {
            var inputs = document.querySelectorAll('#email-otp-form .code-input');
            var hiddenInput = document.getElementById('email-real-code-input');
            var form = document.getElementById('email-otp-form');

            function syncCode() {
                var val = '';
                inputs.forEach(function(el) { val += (el.value || ''); });
                if (hiddenInput) hiddenInput.value = val;
                return val;
            }

            inputs.forEach(function(input, idx) {
                input.addEventListener('input', function() {
                    var digits = this.value.replace(/\D/g, '');
                    if (digits.length > 1) {
                        for (var i = 0; i < inputs.length && i < digits.length; i++) {
                            inputs[i].value = digits[i];
                        }
                        var nextFocus = Math.min(digits.length, inputs.length - 1);
                        inputs[nextFocus].focus();
                    } else {
                        this.value = digits;
                        if (digits && idx < inputs.length - 1) {
                            inputs[idx + 1].focus();
                        }
                    }
                    syncCode();
                });

                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && !this.value && idx > 0) {
                        inputs[idx - 1].focus();
                    }
                });

                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    var pasted = (e.clipboardData || window.clipboardData).getData('text').replace(/\D/g, '').slice(0, 6);
                    for (var i = 0; i < inputs.length; i++) {
                        inputs[i].value = pasted[i] || '';
                    }
                    syncCode();
                    if (pasted.length === 6 && form) {
                        form.submit();
                    }
                });
            });

            if (form) {
                form.addEventListener('submit', function() { syncCode(); });
            }

            var btn = document.getElementById('email-resend-btn');
            var cd = document.getElementById('email-resend-countdown');
            var remaining = {{ (int) ($cooldownSeconds ?? 60) }};

            function tick() {
                if (!btn) return;
                if (remaining <= 0) {
                    btn.disabled = false;
                    btn.style.opacity = '1';
                    btn.style.cursor = 'pointer';
                    if (cd) cd.textContent = '';
                    return;
                }
                btn.disabled = true;
                btn.style.opacity = '0.5';
                btn.style.cursor = 'not-allowed';
                if (cd) cd.textContent = remaining + ' soniyadan keyin qayta yuborish mumkin';
                remaining--;
                setTimeout(tick, 1000);
            }
            tick();
        })();
    </script>
</x-layouts.main>

<x-layouts.main :title="__('site.login_verify.page_title')">
    @push('page_styles')
        <style>
            .verify-hero {
                text-align: center;
                padding: 130px 1rem 48px;
                background: linear-gradient(135deg, #0a2f5e 0%, #14559b 50%, #1a6bb5 100%);
                color: #fff;
            }
            .verify-hero h1 {
                font-size: clamp(28px, 4vw, 36px);
                font-weight: 700;
                color: #fff;
                margin-bottom: 8px;
            }
            .verify-hero p {
                color: #d8e7ff;
                font-size: 1rem;
                max-width: 500px;
                margin: 0 auto;
            }
            .verify-card {
                max-width: 420px;
                margin: 2rem auto 4rem;
                background: var(--surface);
                border: 1px solid var(--border);
                border-radius: 1.25rem;
                padding: 2.5rem 2rem;
                text-align: center;
            }
            .verify-card-icon {
                width: 72px;
                height: 72px;
                border-radius: 50%;
                background: linear-gradient(135deg, #6366f1, #4f46e5);
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 1.25rem;
                font-size: 2rem;
                color: #fff;
                box-shadow: 0 8px 24px rgba(99, 102, 241, 0.25);
            }
            .verify-card h2 {
                font-size: 1.35rem;
                font-weight: 700;
                color: var(--text);
                margin-bottom: 0.5rem;
            }
            .verify-card .verify-subtitle {
                color: var(--muted);
                font-size: 0.9rem;
                margin-bottom: 1.5rem;
                line-height: 1.6;
            }
            .code-input-group {
                display: flex;
                gap: 8px;
                justify-content: center;
                margin-bottom: 1.5rem;
            }
            .code-input {
                width: 50px;
                height: 60px;
                text-align: center;
                font-size: 1.5rem;
                font-weight: 700;
                border: 2px solid var(--border);
                border-radius: 12px;
                background: var(--bg);
                color: var(--text);
                outline: none;
                transition: all 0.2s ease;
            }
            .code-input:focus {
                border-color: #6366f1;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
            }
            .verify-btn {
                display: block;
                width: 100%;
                padding: 14px 24px;
                border-radius: 999px;
                background: linear-gradient(135deg, #6366f1, #4f46e5);
                color: #fff;
                font-size: 1rem;
                font-weight: 700;
                text-decoration: none;
                cursor: pointer;
                transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
                box-shadow: 0 6px 20px rgba(99, 102, 241, 0.35);
                border: none;
                margin-bottom: 1rem;
            }
            .verify-btn:hover {
                transform: translateY(-3px) scale(1.02);
                box-shadow: 0 10px 28px rgba(99, 102, 241, 0.45);
            }
            .verify-btn:active {
                transform: translateY(-1px) scale(0.98);
            }
            .verify-remember {
                display: flex;
                align-items: flex-start;
                gap: 8px;
                margin: 0 0 14px;
                font-size: 0.85rem;
                color: var(--muted);
                text-align: left;
                cursor: pointer;
            }
            .verify-remember input { margin-top: 3px; }
            .resend-btn {
                display: inline-flex;
                align-items: center;
                gap: 6px;
                padding: 10px 16px;
                border-radius: 999px;
                background: rgba(99, 102, 241, 0.1);
                color: #6366f1;
                font-size: 0.9rem;
                font-weight: 600;
                text-decoration: none;
                border: 1px solid rgba(99, 102, 241, 0.2);
                transition: all 0.2s ease;
            }
            .resend-btn:hover {
                background: rgba(99, 102, 241, 0.2);
                border-color: rgba(99, 102, 241, 0.4);
            }
            .verify-info {
                margin-top: 1.5rem;
                padding: 1rem;
                border-radius: 12px;
                background: rgba(59, 130, 246, 0.08);
                border: 1px solid rgba(59, 130, 246, 0.2);
                text-align: left;
            }
            .verify-info p {
                margin: 0;
                font-size: 0.85rem;
                color: var(--muted);
                line-height: 1.6;
            }
            .verify-info strong {
                color: var(--text);
            }
            .verify-back {
                display: inline-flex;
                align-items: center;
                gap: 0.4rem;
                margin-top: 1.25rem;
                color: var(--muted);
                font-size: 0.85rem;
                text-decoration: none;
                font-weight: 600;
            }
            .verify-back:hover {
                color: var(--text);
            }
            .verify-alert-success {
                display: flex;
                align-items: flex-start;
                gap: 10px;
                margin: 0 0 16px;
                padding: 12px 14px;
                border-radius: 12px;
                border: 1px solid rgba(22, 163, 74, 0.25);
                background: rgba(22, 163, 74, 0.1);
                color: #15803d;
                font-size: 14px;
                line-height: 1.5;
                text-align: left;
            }
            .verify-alert-success i {
                margin-top: 2px;
                color: #16a34a;
                flex-shrink: 0;
            }
            :root[data-theme='dark'] .verify-info {
                background: rgba(59, 130, 246, 0.15);
                border-color: rgba(59, 130, 246, 0.3);
            }
            :root[data-theme='dark'] .verify-alert-success {
                background: rgba(22, 163, 74, 0.18);
                border-color: rgba(22, 163, 74, 0.35);
                color: #4ade80;
            }
            :root[data-theme='dark'] .verify-alert-success i {
                color: #4ade80;
            }
        </style>
    @endpush

    <section class="verify-hero">
        <div class="container">
            <h1>{{ __('site.login_verify.heading') }}</h1>
            @php $viaEmail = ($method ?? null) === 'email'; @endphp
            <p>{{ $viaEmail ? __('site.login_verify.subtitle_email') : __('site.login_verify.subtitle_telegram') }}</p>
        </div>
    </section>

    <main class="signin-section">
        <div class="container">
            <div class="verify-card">
                <div class="verify-card-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h2>{{ __('site.login_verify.security_title') }}</h2>
                <p class="verify-subtitle">
                    @if($viaEmail)
                        {!! __('site.login_verify.intro_email', ['destination' => '']) !!}
                    @else
                        {{ __('site.login_verify.intro_telegram') }}
                    @endif
                </p>

                @if (session('error'))
                    <div class="signin-alert" role="alert">
                        <i class="fa-solid fa-circle-exclamation" style="margin-top:2px;"></i>
                        <span>{{ session('error') }}</span>
                    </div>
                @endif

                @if (session('success'))
                    <div class="verify-alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ session('success') }}</span>
                    </div>
                @endif

                <form action="{{ route('login.verify.check') }}" method="POST" class="signin-form" id="otp-form">
                    @csrf
                    <input type="hidden" name="code" id="real-code-input" value="">
                    <div class="code-input-group">
                        <input type="text" class="code-input" inputmode="numeric" pattern="[0-9]*" autocomplete="one-time-code" autocorrect="off" autocapitalize="off" spellcheck="false" autofocus>
                        <input type="text" class="code-input" inputmode="numeric" pattern="[0-9]*" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                        <input type="text" class="code-input" inputmode="numeric" pattern="[0-9]*" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                        <input type="text" class="code-input" inputmode="numeric" pattern="[0-9]*" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                        <input type="text" class="code-input" inputmode="numeric" pattern="[0-9]*" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                        <input type="text" class="code-input" inputmode="numeric" pattern="[0-9]*" autocomplete="off" autocorrect="off" autocapitalize="off" spellcheck="false">
                    </div>
                    @error('code')
                        <p class="form-message" style="color:#b91c1c;margin-bottom:1rem;">{{ $message }}</p>
                    @enderror
                    <label class="verify-remember">
                        <input type="checkbox" name="remember_device" value="1">
                        <span>{{ __('site.login_verify.remember') }}</span>
                    </label>
                    <button class="verify-btn" type="submit">
                        <i class="fa-solid fa-check"></i> {{ __('site.login_verify.submit') }}
                    </button>
                </form>

                <form action="{{ route('login.verify.resend') }}" method="POST" style="margin-bottom:1rem;">
                    @csrf
                    <button type="submit" class="resend-btn" id="login-resend-btn" disabled style="opacity:0.5;cursor:not-allowed;">
                        <i class="fa-solid fa-rotate"></i> <span id="login-resend-text">{{ __('site.login_verify.resend') }}</span>
                    </button>
                </form>
                <div id="login-resend-countdown" style="font-size:0.8rem;color:var(--muted);margin-bottom:1rem;"></div>

                <div class="verify-info">
                    <p>
                        <strong>{{ __('site.login_verify.how_title') }}</strong><br>
                        {{ $viaEmail ? __('site.login_verify.how_1_email') : __('site.login_verify.how_1_telegram') }}<br>
                        {{ __('site.login_verify.how_2') }}<br>
                        {{ __('site.login_verify.how_3') }}
                    </p>
                </div>

                <a href="{{ route('login') }}" class="verify-back">
                    <i class="fa-solid fa-arrow-left"></i> Orqaga qaytish
                </a>
            </div>
        </div>
    </main>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const inputs = document.querySelectorAll('.code-input');
        const hiddenInput = document.getElementById('real-code-input');
        const form = document.getElementById('otp-form');

        function syncCode() {
            let code = '';
            inputs.forEach(input => {
                code += input.value;
            });
            if (hiddenInput) hiddenInput.value = code;
            return code;
        }

        // Distribute a string of digits across all inputs starting from index 0
        function distributeDigits(str, startIndex) {
            const digits = str.replace(/[^0-9]/g, '').slice(0, 6).split('');
            digits.forEach((digit, i) => {
                if (inputs[startIndex + i]) {
                    inputs[startIndex + i].value = digit;
                }
            });
            // Clear any inputs beyond what was pasted
            for (let j = startIndex + digits.length; j < inputs.length; j++) {
                inputs[j].value = '';
            }
            const focusIdx = Math.min(startIndex + digits.length, inputs.length - 1);
            inputs[focusIdx].focus();
            const code = syncCode();
            if (code.length === 6 && form) {
                setTimeout(() => form.submit(), 120);
            }
        }

        inputs.forEach((input, index) => {
            input.addEventListener('focus', function () {
                this.select();
            });

            // MOBILE FIX: beforeinput fires BEFORE the value is changed,
            // so we can intercept paste BEFORE maxlength (or mobile browser)
            // truncates the pasted text.
            input.addEventListener('beforeinput', function (e) {
                if (e.inputType === 'insertFromPaste' ||
                    e.inputType === 'insertFromPasteAsQuotation') {
                    const data = e.data || '';
                    if (data.replace(/[^0-9]/g, '').length > 1) {
                        e.preventDefault();
                        distributeDigits(data, 0);
                    }
                }
            });

            input.addEventListener('input', function (e) {
                // Strip non-digits from whatever landed in this box
                const val = this.value.replace(/[^0-9]/g, '');

                if (val.length > 1) {
                    // Multiple digits — distribute across boxes (mobile paste bypass)
                    this.value = '';          // clear first to avoid showing multi-digit
                    distributeDigits(val, 0); // always start from box 0
                } else {
                    this.value = val;         // keep the single digit
                    if (val && index < inputs.length - 1) {
                        inputs[index + 1].focus();
                    }
                    syncCode();
                    const code = syncCode();
                    if (code.length === 6 && form) {
                        setTimeout(() => form.submit(), 120);
                    }
                }
            });

            input.addEventListener('keydown', function (e) {
                if (e.key === 'Backspace') {
                    if (!this.value && index > 0) {
                        inputs[index - 1].focus();
                        inputs[index - 1].value = '';
                        syncCode();
                    }
                } else if (e.key === 'ArrowLeft' && index > 0) {
                    inputs[index - 1].focus();
                } else if (e.key === 'ArrowRight' && index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            });

            // Desktop paste fallback (also works on mobile as secondary)
            input.addEventListener('paste', function (e) {
                e.preventDefault();
                const clipData = e.clipboardData || window.clipboardData;
                const pastedText = clipData ? clipData.getData('text') : '';
                if (pastedText) {
                    distributeDigits(pastedText, 0);
                } else if (navigator.clipboard && navigator.clipboard.readText) {
                    // Async fallback (mobile Chrome)
                    navigator.clipboard.readText().then(text => {
                        if (text) distributeDigits(text, 0);
                    }).catch(() => {});
                }
            });
        });

        if (form) {
            form.addEventListener('submit', function (e) {
                const code = syncCode();
                if (code.length < 6) e.preventDefault();
            });
        }

        // ========== RESEND COOLDOWN (60 soniya) ==========
        var resendBtn = document.getElementById('login-resend-btn');
        var resendText = document.getElementById('login-resend-text');
        var resendCountdown = document.getElementById('login-resend-countdown');
        var COOLDOWN = 60;
        var remaining = COOLDOWN;

        function tickResend() {
            if (remaining <= 0) {
                resendBtn.disabled = false;
                resendBtn.style.opacity = '1';
                resendBtn.style.cursor = 'pointer';
                resendText.textContent = 'Kodni qayta yuborish';
                resendCountdown.textContent = '';
                return;
            }
            resendBtn.disabled = true;
            resendBtn.style.opacity = '0.5';
            resendBtn.style.cursor = 'not-allowed';
            resendText.textContent = 'Kodni qayta yuborish';
            resendCountdown.textContent = remaining + ' soniyadan keyin qayta yuborishingiz mumkin';
            remaining--;
            setTimeout(tickResend, 1000);
        }
        tickResend();
    });
    </script>
</x-layouts.main>

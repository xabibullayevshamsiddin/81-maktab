<x-layouts.main :title="__('auth_pages.complete_profile.page_title')">
    @push('page_styles')
        <style>
            .onboarding-badge {
                display: inline-flex;
                align-items: center;
                gap: 8px;
                padding: 8px 14px;
                border-radius: 999px;
                background: rgba(22, 163, 74, 0.1);
                border: 1px solid rgba(22, 163, 74, 0.28);
                color: #15803d;
                font-size: 13px;
                font-weight: 700;
                margin-bottom: 18px;
                word-break: break-all;
            }
            :root[data-theme='dark'] .onboarding-badge {
                background: rgba(22, 163, 74, 0.18);
                color: #4ade80;
            }
            .phone-input-wrap {
                display: flex;
                align-items: stretch;
                border: 1.5px solid var(--border, #e2e8f0);
                border-radius: 12px;
                overflow: hidden;
                background: var(--surface, #fff);
                min-height: 52px;
                width: 100%;
                box-sizing: border-box;
            }
            .phone-prefix {
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 0 12px;
                font-size: 14px;
                font-weight: 800;
                color: var(--primary, #3b82f6);
                background: rgba(59, 130, 246, 0.08);
                user-select: none;
            }
            .phone-input-wrap .phone-input {
                flex: 1;
                border: none !important;
                outline: none !important;
                background: transparent !important;
                padding: 14px !important;
                box-shadow: none !important;
                color: var(--text, #1e293b);
                min-width: 0;
                font-size: 15px;
            }
            :root[data-theme='dark'] .phone-input-wrap {
                background: rgba(30, 41, 59, 0.6);
                border-color: rgba(99, 102, 241, 0.25);
            }
            :root[data-theme='dark'] .phone-prefix {
                background: rgba(99, 102, 241, 0.15);
                color: #a5b4fc;
            }
            :root[data-theme='dark'] .phone-input-wrap .phone-input {
                color: #f1f5f9;
            }
        </style>
    @endpush

    @php
        $provider = (string) ($onboarding['provider'] ?? 'email');
        $verifiedValue = $provider === 'telegram'
            ? ($onboarding['phone'] ?? 'Telegram')
            : ($onboarding['email'] ?? '');
        $providerLabel = match ($provider) {
            'google' => 'Google',
            'telegram' => 'Telegram',
            default => 'Email',
        };
    @endphp

    <section class="register-hero">
        <div class="container">
            <h1>{{ __('auth_pages.complete_profile.hero_title') }}</h1>
            <p>{{ __('auth_pages.complete_profile.hero_text') }}</p>
        </div>
    </section>

    <main class="register-section">
        <div class="container">
            <div class="register-card">
                <div class="register-card-icon">
                    <i class="fa-solid fa-user-check"></i>
                </div>
                <h2>{{ __('auth_pages.complete_profile.card_title') }}</h2>
                <p class="register-subtitle">{{ __('auth_pages.complete_profile.subtitle') }}</p>

                <div style="text-align:center;">
                    <span class="onboarding-badge">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>{{ $providerLabel }} tasdiqlandi: {{ $verifiedValue }}</span>
                    </span>
                </div>

                @if ($errors->any())
                    <div class="register-alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('auth.complete-profile.store') }}" method="POST" class="register-form">
                    @csrf

                    <div class="register-field-grid">
                        <div class="register-field">
                            <label for="cp-first-name">{{ __('auth_pages.register.first_name') }}</label>
                            <input
                                type="text"
                                id="cp-first-name"
                                name="first_name"
                                value="{{ old('first_name', $onboarding['first_name'] ?? '') }}"
                                placeholder="{{ __('auth_pages.register.first_name_placeholder') }}"
                                required
                                autocomplete="given-name"
                            />
                            @error('first_name')
                                <p class="form-message" style="color:#dc2626;">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="register-field">
                            <label for="cp-last-name">{{ __('auth_pages.register.last_name') }}</label>
                            <input
                                type="text"
                                id="cp-last-name"
                                name="last_name"
                                value="{{ old('last_name', $onboarding['last_name'] ?? '') }}"
                                placeholder="{{ __('auth_pages.register.last_name_placeholder') }}"
                                required
                                autocomplete="family-name"
                            />
                            @error('last_name')
                                <p class="form-message" style="color:#dc2626;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="register-field" id="cp-grade-field">
                        <label>{{ __('auth_pages.register.grade') }}</label>
                        <input type="hidden" id="cp-grade" name="grade" value="{{ old('grade', '') }}" {{ old('is_parent') ? '' : 'required' }}>
                        <div class="reg-custom-select" id="cp-grade-custom" role="combobox" aria-haspopup="listbox" aria-expanded="false" tabindex="0">
                            <div class="reg-cs-trigger" id="cp-cs-trigger">
                                <i class="fa-solid fa-graduation-cap reg-cs-icon"></i>
                                <span class="reg-cs-value" id="cp-cs-value">{{ __('auth_pages.register.grade_placeholder') }}</span>
                                <i class="fa-solid fa-chevron-down reg-cs-arrow"></i>
                            </div>
                            <div class="reg-cs-dropdown" id="cp-cs-dropdown" role="listbox">
                                @php $fullGrades = full_school_grade_names(); @endphp
                                @foreach (school_grade_grouped_options() as $groupLabel => $options)
                                    @php
                                        $localizedGroupLabel = app()->getLocale() === 'en'
                                            ? str_replace('-sinf', __('auth_pages.register.grade_group_suffix'), $groupLabel)
                                            : $groupLabel;
                                    @endphp
                                    <div class="reg-cs-group">
                                        <div class="reg-cs-group-label">{{ $localizedGroupLabel }}</div>
                                        @foreach ($options as $value => $label)
                                            @php $isFull = in_array($value, $fullGrades, true); @endphp
                                            <div class="reg-cs-option {{ old('grade') === $value ? 'is-selected' : '' }} {{ $isFull ? 'is-full' : '' }}"
                                                 role="option"
                                                 data-value="{{ $value }}"
                                                 data-is-full="{{ $isFull ? '1' : '0' }}"
                                                 aria-disabled="{{ $isFull ? 'true' : 'false' }}"
                                                 aria-selected="{{ old('grade') === $value ? 'true' : 'false' }}">
                                                <span class="reg-cs-option-label">{{ $label }}</span>
                                                @if ($isFull)
                                                    <span class="reg-cs-full-badge"><i class="fa-solid fa-lock"></i> {{ __('To\'liq') }}</span>
                                                @endif
                                            </div>
                                        @endforeach
                                    </div>
                                @endforeach
                            </div>
                        </div>
                        @error('grade')
                            <p class="form-message" style="color:#dc2626;">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="register-parent-wrap">
                        <label class="register-parent-toggle" for="cp-is-parent">
                            <input type="checkbox" id="cp-is-parent" name="is_parent" value="1" {{ old('is_parent') ? 'checked' : '' }}>
                            <span class="register-parent-switch"></span>
                            <span class="register-parent-label">
                                <i class="fa-solid fa-user-shield"></i>
                                {{ __('site.auth.parent_toggle') }}
                            </span>
                        </label>
                        <p class="register-field-note">{{ __('site.auth.parent_note') }}</p>
                    </div>

                    @if ($provider === 'telegram')
                        <div class="register-field">
                            <label for="cp-email">{{ __('auth_pages.register.email') }} <span style="opacity:0.65;font-weight:500;">({{ __('auth_pages.common.optional') }})</span></label>
                            <input
                                type="email"
                                id="cp-email"
                                name="email"
                                value="{{ old('email') }}"
                                placeholder="ism@gmail.com"
                                autocomplete="email"
                            />
                            @error('email')
                                <p class="form-message" style="color:#dc2626;">{{ $message }}</p>
                            @enderror
                        </div>
                    @else
                        <div class="register-field">
                            <label for="cp-phone">{{ __('auth_pages.register.phone') }} <span style="opacity:0.65;font-weight:500;">({{ __('auth_pages.common.optional') }})</span></label>
                            <div class="phone-input-wrap">
                                <span class="phone-prefix">+998</span>
                                <input
                                    type="tel"
                                    id="cp-phone"
                                    name="phone"
                                    value="{{ old('phone') }}"
                                    placeholder="90 123 45 67"
                                    autocomplete="tel"
                                    inputmode="tel"
                                    maxlength="17"
                                    class="phone-input"
                                    oninput="this.value=this.value.replace(/^\+?998/,'').replace(/[^\d\s\-]/g,'').trim()"
                                />
                            </div>
                            @error('phone')
                                <p class="form-message" style="color:#dc2626;">{{ $message }}</p>
                            @enderror
                        </div>
                    @endif

                    <button class="btn" type="submit">{{ __('auth_pages.complete_profile.submit') }}</button>
                </form>
            </div>
        </div>
    </main>

    <script>
        (function() {
            var cb = document.getElementById('cp-is-parent');
            var gradeField = document.getElementById('cp-grade-field');
            var gradeHidden = document.getElementById('cp-grade');
            var cs = document.getElementById('cp-grade-custom');
            var trigger = document.getElementById('cp-cs-trigger');
            var valueEl = document.getElementById('cp-cs-value');
            var allOpts = cs ? cs.querySelectorAll('.reg-cs-option') : [];
            var isOpen = false;

            var pre = gradeHidden ? gradeHidden.value : '';
            if (pre) {
                allOpts.forEach(function(o) {
                    if (o.dataset.value === pre) {
                        o.classList.add('is-selected');
                        var lbl = o.querySelector('.reg-cs-option-label');
                        valueEl.textContent = lbl ? lbl.textContent.trim() : o.textContent.trim();
                        valueEl.classList.remove('is-placeholder');
                    }
                });
            } else if (valueEl) {
                valueEl.classList.add('is-placeholder');
            }

            function closeDD() { if (cs) { isOpen = false; cs.setAttribute('aria-expanded', 'false'); } }
            function openDD()  { if (cs) { isOpen = true; cs.setAttribute('aria-expanded', 'true'); } }
            function selectOption(el) {
                if (el.dataset.isFull === '1') return;
                allOpts.forEach(function(o) { o.classList.remove('is-selected'); o.setAttribute('aria-selected', 'false'); });
                el.classList.add('is-selected');
                el.setAttribute('aria-selected', 'true');
                var lbl = el.querySelector('.reg-cs-option-label');
                valueEl.textContent = lbl ? lbl.textContent.trim() : el.textContent.trim();
                valueEl.classList.remove('is-placeholder');
                if (gradeHidden) gradeHidden.value = el.dataset.value;
                closeDD();
            }

            if (trigger) trigger.addEventListener('click', function(e) { e.stopPropagation(); isOpen ? closeDD() : openDD(); });
            allOpts.forEach(function(opt) { opt.addEventListener('click', function() { selectOption(opt); }); });
            document.addEventListener('click', function(e) { if (cs && !cs.contains(e.target)) closeDD(); });

            function toggleParent() {
                if (!cb) return;
                if (cb.checked) {
                    gradeField.style.display = 'none';
                    if (gradeHidden) { gradeHidden.removeAttribute('required'); gradeHidden.value = ''; }
                    closeDD();
                } else {
                    gradeField.style.display = '';
                    if (gradeHidden) gradeHidden.setAttribute('required', '');
                }
            }
            if (cb) { cb.addEventListener('change', toggleParent); toggleParent(); }

            var phoneInput = document.getElementById('cp-phone');
            if (phoneInput && phoneInput.form) {
                phoneInput.form.addEventListener('submit', function() {
                    var v = phoneInput.value.replace(/[^\d]/g, '');
                    if (v.length === 9 && !v.startsWith('998')) {
                        phoneInput.value = '+998' + v;
                    }
                });
            }
        })();
    </script>
</x-layouts.main>

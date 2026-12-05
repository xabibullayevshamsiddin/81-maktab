<x-layouts.main :title="__('auth_pages.register.page_title')">
    @push('page_styles')
      <style>
        .register-contact-wrap {
          display: flex;
          align-items: stretch;
          border: 1.5px solid var(--border, #e2e8f0);
          border-radius: 14px;
          overflow: hidden;
          background: var(--surface, #fff);
          transition: border-color 0.2s ease, box-shadow 0.2s ease;
          min-height: 52px;
          width: 100%;
          box-sizing: border-box;
        }
        .register-contact-wrap:focus-within {
          border-color: var(--primary, #3b82f6);
          box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.14);
        }
        .register-contact-prefix {
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 6px;
          padding: 0 12px;
          margin: 0;
          font-size: 14px;
          font-weight: 800;
          color: var(--primary, #3b82f6);
          background: rgba(59, 130, 246, 0.08);
          border-right: 1px solid var(--border, #e2e8f0);
          user-select: none;
          white-space: nowrap;
          min-height: 52px;
          box-sizing: border-box;
        }
        .register-contact-wrap.is-email .register-contact-prefix {
          color: #0284c7;
          background: rgba(14, 165, 233, 0.1);
        }
        .register-contact-wrap.is-email .register-contact-code {
          display: none;
        }
        .register-contact-wrap .register-contact-input {
          flex: 1;
          border: none !important;
          outline: none !important;
          background: transparent !important;
          border-radius: 0 !important;
          padding: 14px 16px !important;
          box-shadow: none !important;
          color: var(--text, #1e293b);
          min-width: 0;
          font-size: 15px;
          min-height: 52px;
          box-sizing: border-box;
        }
        .register-contact-wrap .register-contact-input::placeholder {
          color: var(--muted, #94a3b8);
          opacity: 0.72;
        }
        :root[data-theme='dark'] .register-contact-wrap {
          background: rgba(15, 23, 42, 0.65);
          border-color: rgba(148, 163, 184, 0.22);
        }
        :root[data-theme='dark'] .register-contact-wrap:focus-within {
          border-color: #38bdf8;
          box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
        }
        :root[data-theme='dark'] .register-contact-prefix {
          color: #e2e8f0;
          border-right-color: rgba(148, 163, 184, 0.18);
        }
        :root[data-theme='dark'] .register-contact-wrap.is-email .register-contact-prefix {
          color: #38bdf8;
        }
        :root[data-theme='dark'] .register-contact-input {
          color: #f8fafc;
        }
        .signin-divider {
          display: flex;
          align-items: center;
          gap: 14px;
          margin: 22px 0 18px;
          color: var(--muted, #94a3b8);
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
          color: var(--text, #0f172a);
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
        .auth-provider-icon {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          width: 22px;
          height: 22px;
          flex-shrink: 0;
          font-size: 17px;
        }
        .auth-provider-icon--email { color: #0284c7; }
        .auth-provider-icon--telegram { color: #229ED9; font-size: 19px; }
        :root[data-theme='dark'] .auth-provider-btn {
          background: rgba(15, 23, 42, 0.55);
          border-color: rgba(148, 163, 184, 0.22);
          color: #f1f5f9;
        }
        :root[data-theme='dark'] .auth-provider-btn:hover {
          background: rgba(30, 41, 59, 0.85);
          border-color: rgba(56, 189, 248, 0.5);
        }
        :root[data-theme='dark'] .auth-provider-icon--email,
        :root[data-theme='dark'] .auth-provider-icon--telegram {
          color: #38bdf8;
        }
      </style>
    @endpush

    <section class="register-hero">
      <div class="container">
        <h1>{{ __('auth_pages.register.hero_title') }}</h1>
        <p>{{ __('auth_pages.register.hero_text') }}</p>
      </div>
    </section>

    <main class="register-section">
      <div class="container">
        <div class="register-card">
          <span class="register-card-badge">{{ __('auth_pages.register.badge') }}</span>
          <div class="register-card-icon">
            <i class="fa-solid fa-user-plus"></i>
          </div>
          <h2>{{ __('auth_pages.register.card_title') }}</h2>
          <p class="register-subtitle">{{ __('auth_pages.register.subtitle') }}</p>
          <div class="register-chip-list" aria-hidden="true">
            <span class="register-chip"><i class="fa-solid fa-id-card"></i> {{ __('auth_pages.register.chip_1') }}</span>
            <span class="register-chip"><i class="fa-solid fa-graduation-cap"></i> {{ __('auth_pages.register.chip_2') }}</span>
            <span class="register-chip"><i class="fa-solid fa-shield-halved"></i> {{ __('auth_pages.register.chip_3') }}</span>
          </div>

          @if (session('error'))
            <div class="register-alert" role="alert">
              <i class="fa-solid fa-circle-exclamation"></i>
              <span>{{ session('error') }}</span>
            </div>
          @endif

          <form action="{{ route('register.store') }}" method="POST" class="register-form" id="register-form-server">
            @csrf

            @if ($errors->any())
              <div class="register-alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
              </div>
            @endif
            <div class="register-field-grid">
              <div class="register-field">
                <label for="reg-first-name">{{ __('auth_pages.register.first_name') }}</label>
                <input
                  type="text"
                  id="reg-first-name"
                  name="first_name"
                  value="{{ old('first_name') }}"
                  placeholder="{{ __('auth_pages.register.first_name_placeholder') }}"
                  required
                  autocomplete="given-name"
                />
                @error('first_name')
                  <p class="form-message" style="color:#b91c1c;">{{ $message }}</p>
                @enderror
              </div>
              <div class="register-field">
                <label for="reg-last-name">{{ __('auth_pages.register.last_name') }}</label>
                <input
                  type="text"
                  id="reg-last-name"
                  name="last_name"
                  value="{{ old('last_name') }}"
                  placeholder="{{ __('auth_pages.register.last_name_placeholder') }}"
                  required
                  autocomplete="family-name"
                />
                @error('last_name')
                  <p class="form-message" style="color:#b91c1c;">{{ $message }}</p>
                @enderror
              </div>
            </div>
            <div class="register-field">
              <label for="reg-contact">{{ __('auth_pages.register.contact') }}</label>
              <div class="register-contact-wrap" id="reg-contact-wrap">
                <span class="register-contact-prefix" aria-hidden="true">
                  <i class="fa-solid fa-phone" id="reg-contact-icon"></i>
                  <span class="register-contact-code">+998</span>
                </span>
                <input
                  type="text"
                  id="reg-contact"
                  name="contact"
                  value="{{ old('contact', old('email', old('phone'))) }}"
                  placeholder="{{ __('auth_pages.register.contact_placeholder') }}"
                  required
                  autocomplete="username"
                  class="register-contact-input"
                />
              </div>
            </div>
            <div class="register-field-grid">
              <div class="register-field" id="reg-grade-field">
                <label>{{ __('auth_pages.register.grade') }}</label>
                {{-- Hidden input for form submission --}}
                <input type="hidden" id="reg-grade" name="grade" value="{{ old('grade', '') }}" {{ old('is_parent') ? '' : 'required' }}>
                {{-- Custom dropdown --}}
                <div class="reg-custom-select" id="reg-grade-custom" role="combobox" aria-haspopup="listbox" aria-expanded="false" tabindex="0">
                  <div class="reg-cs-trigger" id="reg-cs-trigger">
                    <i class="fa-solid fa-graduation-cap reg-cs-icon"></i>
                    <span class="reg-cs-value" id="reg-cs-value">{{ __('auth_pages.register.grade_placeholder') }}</span>
                    <i class="fa-solid fa-chevron-down reg-cs-arrow"></i>
                  </div>
                  <div class="reg-cs-dropdown" id="reg-cs-dropdown" role="listbox">
                    @php
                      $fullGrades = full_school_grade_names();
                    @endphp
                    @foreach (school_grade_grouped_options() as $groupLabel => $options)
                      @php
                        $localizedGroupLabel = app()->getLocale() === 'en'
                          ? str_replace('-sinf', __('auth_pages.register.grade_group_suffix'), $groupLabel)
                          : $groupLabel;
                      @endphp
                      <div class="reg-cs-group">
                        <div class="reg-cs-group-label">{{ $localizedGroupLabel }}</div>
                        @foreach ($options as $value => $label)
                          @php
                            $isFull = in_array($value, $fullGrades, true);
                          @endphp
                          <div class="reg-cs-option {{ old('grade') === $value ? 'is-selected' : '' }} {{ $isFull ? 'is-full' : '' }}"
                               role="option"
                               data-value="{{ $value }}"
                               data-is-full="{{ $isFull ? '1' : '0' }}"
                               aria-disabled="{{ $isFull ? 'true' : 'false' }}"
                               aria-selected="{{ old('grade') === $value ? 'true' : 'false' }}">
                            <span class="reg-cs-option-label">{{ $label }}</span>
                            @if ($isFull)
                              <span class="reg-cs-full-badge" title="{{ __('site.auth.grade_full') }}">
                                <i class="fa-solid fa-lock"></i> {{ __('To\'liq') }}
                              </span>
                            @endif
                          </div>
                        @endforeach
                      </div>
                    @endforeach
                  </div>
                </div>
                @error('grade')
                  <p class="form-message" style="color:#b91c1c;">{{ $message }}</p>
                @enderror
              </div>
            </div>
            <div class="register-parent-wrap">
              <label class="register-parent-toggle" for="reg-is-parent">
                <input type="checkbox" id="reg-is-parent" name="is_parent" value="1" {{ old('is_parent') ? 'checked' : '' }}>
                <span class="register-parent-switch"></span>
                <span class="register-parent-label">
                  <i class="fa-solid fa-user-shield"></i>
                  {{ __('site.auth.parent_toggle') }}
                </span>
              </label>
              <p class="register-field-note">{{ __('site.auth.parent_note') }}</p>
            </div>
            <script>
              (function() {
                var cb        = document.getElementById('reg-is-parent');
                var gradeField = document.getElementById('reg-grade-field');
                var gradeHidden = document.getElementById('reg-grade');
                var cs        = document.getElementById('reg-grade-custom');
                var trigger   = document.getElementById('reg-cs-trigger');
                var valueEl   = document.getElementById('reg-cs-value');
                var dropdown  = document.getElementById('reg-cs-dropdown');
                var allOpts   = cs ? cs.querySelectorAll('.reg-cs-option') : [];
                var isOpen    = false;

                /* ---- Init preselected ---- */
                var pre = gradeHidden ? gradeHidden.value : '';
                if (pre) {
                  allOpts.forEach(function(o) {
                    if (o.dataset.value === pre) {
                      o.classList.add('is-selected');
                      valueEl.textContent = o.querySelector('.reg-cs-option-label') ? o.querySelector('.reg-cs-option-label').textContent.trim() : o.textContent.trim();
                      valueEl.classList.remove('is-placeholder');
                    }
                  });
                } else {
                  if (valueEl) valueEl.classList.add('is-placeholder');
                }

                function selectOption(el) {
                  if (el.dataset.isFull === '1') return; // Locked / full class
                  allOpts.forEach(function(o) { o.classList.remove('is-selected'); o.setAttribute('aria-selected','false'); });
                  el.classList.add('is-selected');
                  el.setAttribute('aria-selected','true');
                  var labelText = el.querySelector('.reg-cs-option-label') ? el.querySelector('.reg-cs-option-label').textContent.trim() : el.textContent.trim();
                  valueEl.textContent = labelText;
                  valueEl.classList.remove('is-placeholder');
                  if (gradeHidden) gradeHidden.value = el.dataset.value;
                  closeDD();
                }
                function openDD()  { if (!cs) return; isOpen=true;  cs.setAttribute('aria-expanded','true'); }
                function closeDD() { if (!cs) return; isOpen=false; cs.setAttribute('aria-expanded','false'); }
                function toggleDD() { isOpen ? closeDD() : openDD(); }

                if (trigger) trigger.addEventListener('click', function(e){ e.stopPropagation(); toggleDD(); });
                if (cs) cs.addEventListener('keydown', function(e) {
                  if (e.key==='Enter'||e.key===' '){ e.preventDefault(); toggleDD(); }
                  if (e.key==='Escape'){ e.preventDefault(); closeDD(); }
                  if ((e.key==='ArrowDown'||e.key==='ArrowUp') && isOpen) {
                    e.preventDefault();
                    var opts = Array.from(allOpts);
                    var focused = dropdown.querySelector('.is-focused');
                    var idx = focused ? opts.indexOf(focused) : -1;
                    if (focused) focused.classList.remove('is-focused');
                    idx = e.key==='ArrowDown' ? Math.min(idx+1,opts.length-1) : Math.max(idx-1,0);
                    opts[idx].classList.add('is-focused');
                    opts[idx].scrollIntoView({block:'nearest'});
                  }
                  if (e.key==='Enter' && isOpen) {
                    var focused = dropdown.querySelector('.is-focused');
                    if (focused) selectOption(focused);
                  }
                });
                allOpts.forEach(function(opt) {
                  opt.addEventListener('click', function(){ selectOption(opt); });
                  opt.addEventListener('mouseenter', function(){
                    allOpts.forEach(function(o){ o.classList.remove('is-focused'); });
                    opt.classList.add('is-focused');
                  });
                });
                document.addEventListener('click', function(e){ if(cs && !cs.contains(e.target)) closeDD(); });

                /* ---- Parent toggle ---- */
                function toggle() {
                  if (!cb) return;
                  if (cb.checked) {
                    gradeField.style.display = 'none';
                    if (gradeHidden) { gradeHidden.removeAttribute('required'); gradeHidden.value = ''; }
                    if (valueEl) { valueEl.textContent = '{{ __("auth_pages.register.grade_placeholder") }}'; valueEl.classList.add('is-placeholder'); }
                    closeDD();
                  } else {
                    gradeField.style.display = '';
                    if (gradeHidden) gradeHidden.setAttribute('required', '');
                  }
                }
                if (cb) { cb.addEventListener('change', toggle); toggle(); }
              })();
            </script>
            <p class="register-field-note">{{ __('auth_pages.register.grade_note') }}</p>
            <div class="register-field">
              <label for="reg-password">{{ __('auth_pages.register.password') }}</label>
              <div class="pw-wrap">
                <input
                  type="password"
                  id="reg-password"
                  name="password"
                  placeholder="{{ __('auth_pages.register.password_placeholder') }}"
                  required
                  autocomplete="new-password"
                  minlength="8"
                  maxlength="32"
                />
                <button
                  type="button"
                  class="pw-toggle"
                  aria-label="{{ __('auth_pages.common.show_password') }}"
                  data-target="reg-password"
                >
                  <i class="fa-regular fa-eye"></i>
                </button>
              </div>
              @error('password')
                <p class="form-message" style="color:#b91c1c;">{{ $message }}</p>
              @enderror
            </div>
            <div class="register-field">
              <label for="reg-password-confirm">{{ __('auth_pages.register.password_confirm') }}</label>
              <div class="pw-wrap">
                <input
                  type="password"
                  id="reg-password-confirm"
                  name="password_confirmation"
                  placeholder="{{ __('auth_pages.register.password_confirm_placeholder') }}"
                  required
                  autocomplete="new-password"
                  minlength="8"
                  maxlength="32"
                />
                <button
                  type="button"
                  class="pw-toggle"
                  aria-label="{{ __('auth_pages.common.show_password') }}"
                  data-target="reg-password-confirm"
                >
                  <i class="fa-regular fa-eye"></i>
                </button>
              </div>
            </div>
            <button class="btn" type="submit">{{ __('auth_pages.register.submit') }}</button>
            <p class="register-submit-note">{{ __('auth_pages.register.submit_note') }}</p>
            <p
              id="register-message"
              class="form-message register-global-message"
              aria-live="polite"
            ></p>
          </form>

          @include('login.partials.social-auth-buttons')

          <p class="register-signin" style="margin-top:20px;">
            {{ __('auth_pages.register.login_text') }} <a href="{{ route('login') }}">{{ __('auth_pages.register.login_link') }}</a>
          </p>
        </div>
      </div>
    </main>

    <script>
      (function() {
        var input = document.getElementById('reg-contact');
        var wrap = document.getElementById('reg-contact-wrap');
        var icon = document.getElementById('reg-contact-icon');
        if (!input || !wrap) return;

        function syncMode() {
          var value = input.value.trim();
          var isEmail = /[a-zA-Z@]/.test(value);
          wrap.classList.toggle('is-email', isEmail);
          icon.className = isEmail ? 'fa-regular fa-envelope' : 'fa-solid fa-phone';
          if (!isEmail && /^\+?998/.test(value)) {
            input.value = value.replace(/^\+?998\s*/, '');
          }
        }

        input.addEventListener('input', syncMode);
        syncMode();

        input.closest('form').addEventListener('submit', function() {
          var value = input.value.trim();
          if (!/[a-zA-Z@]/.test(value)) {
            var digits = value.replace(/[^\d]/g, '');
            if (digits.length === 9) input.value = '+998' + digits;
          }
        });
      })();
    </script>

</x-layouts.main>

<x-layouts.main :title="__('auth_pages.register.page_title')">
    @push('page_styles')
      <style>
        .phone-input-wrap {
          display: flex;
          align-items: stretch;
          border: 1.5px solid var(--border, var(--gray-200));
          border-radius: 12px;
          overflow: hidden;
          background: var(--surface, #fff);
          transition: border-color 0.2s ease, box-shadow 0.2s ease;
          min-height: 52px;
          height: auto;
          width: 100%;
          box-sizing: border-box;
        }
        .phone-input-wrap:focus-within {
          border-color: var(--primary, var(--brand-500));
          box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.12);
        }
        .phone-prefix {
          display: flex;
          align-items: center;
          justify-content: center;
          padding: 0 10px 0 12px;
          margin: 0;
          font-size: 14px;
          font-weight: 800;
          color: var(--primary, var(--brand-500));
          background: rgba(59, 130, 246, 0.08);
          user-select: none;
          white-space: nowrap;
          letter-spacing: 0.3px;
          min-height: 52px;
          box-sizing: border-box;
        }
        :root[data-theme='dark'] .phone-prefix {
          background: rgba(99, 102, 241, 0.15);
          color: var(--brand-300);
        }
        .phone-input-wrap .phone-input {
          flex: 1;
          border: none !important;
          outline: none !important;
          background: transparent !important;
          border-radius: 0 !important;
          padding: 14px !important;
          box-shadow: none !important;
          color: var(--text, var(--gray-800));
          min-width: 0;
          height: 100%;
          font-size: 15px;
          min-height: 52px;
          box-sizing: border-box;
        }
        .phone-input-wrap .phone-input::placeholder {
          color: var(--muted, var(--gray-400));
          opacity: 0.6;
        }
        .phone-input-wrap .phone-prefix {
          border-radius: 0 !important;
          border: none !important;
          box-shadow: none !important;
        }
        :root[data-theme='dark'] .phone-input-wrap {
          background: rgba(30, 41, 59, 0.6);
          border-color: rgba(99, 102, 241, 0.25);
        }
        :root[data-theme='dark'] .phone-input-wrap:focus-within {
          border-color: var(--brand-500);
          box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.2);
        }
        :root[data-theme='dark'] .phone-input {
          color: var(--gray-100);
        }
        .reg-method-tabs {
          display: grid;
          grid-template-columns: 1fr 1fr;
          gap: 8px;
          padding: 5px;
          border-radius: 14px;
          background: rgba(148, 163, 184, 0.14);
          border: 1px solid var(--border, rgba(148, 163, 184, 0.25));
          margin-bottom: 18px;
        }
        .reg-method-tab {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          gap: 7px;
          padding: 10px 12px;
          border-radius: 10px;
          border: none;
          background: transparent;
          color: var(--muted, var(--gray-500));
          font-size: 13.5px;
          font-weight: 700;
          cursor: pointer;
          transition: all 0.2s ease;
        }
        .reg-method-tab.is-active {
          background: var(--surface, #ffffff);
          color: var(--primary, var(--brand-600));
          box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }
        :root[data-theme='dark'] .reg-method-tabs {
          background: rgba(15, 23, 42, 0.55);
          border-color: rgba(148, 163, 184, 0.2);
        }
        :root[data-theme='dark'] .reg-method-tab.is-active {
          background: rgba(37, 99, 235, 0.24);
          color: var(--brand-300);
        }
        .reg-optional-tag {
          font-size: 12px;
          font-weight: 500;
          color: var(--muted, var(--gray-400));
          margin-left: 4px;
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
        .auth-provider-icon {
          display: inline-flex;
          align-items: center;
          justify-content: center;
          width: 22px;
          height: 22px;
          flex-shrink: 0;
          font-size: 17px;
        }
        .auth-provider-icon--email { color: var(--sky-600); }
        .auth-provider-icon--telegram { color: #229ED9; font-size: 19px; }
        :root[data-theme='dark'] .auth-provider-btn {
          background: rgba(15, 23, 42, 0.55);
          border-color: rgba(148, 163, 184, 0.22);
          color: var(--gray-100);
        }
        :root[data-theme='dark'] .auth-provider-btn:hover {
          background: rgba(30, 41, 59, 0.85);
          border-color: rgba(56, 189, 248, 0.5);
        }
        :root[data-theme='dark'] .auth-provider-icon--email,
        :root[data-theme='dark'] .auth-provider-icon--telegram {
          color: var(--sky-400);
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
            @php
              $canUseEmailRegister = !empty($emailOtpConfigured);
              $initialAuthMethod = $canUseEmailRegister ? old('auth_method', 'phone') : 'phone';
              if (!in_array($initialAuthMethod, ['phone', 'email'], true)) {
                $initialAuthMethod = 'phone';
              }
            @endphp
            <input type="hidden" name="auth_method" id="reg-auth-method" value="{{ $initialAuthMethod }}">

            @if ($canUseEmailRegister)
              <div class="reg-method-tabs" role="tablist" aria-label="{{ __('auth_pages.register.method_label') }}">
                <button type="button" class="reg-method-tab {{ $initialAuthMethod === 'phone' ? 'is-active' : '' }}" data-reg-method="phone" role="tab" aria-selected="{{ $initialAuthMethod === 'phone' ? 'true' : 'false' }}">
                  <i class="fa-solid fa-phone"></i>
                  <span>{{ __('auth_pages.register.method_phone') }}</span>
                </button>
                <button type="button" class="reg-method-tab {{ $initialAuthMethod === 'email' ? 'is-active' : '' }}" data-reg-method="email" role="tab" aria-selected="{{ $initialAuthMethod === 'email' ? 'true' : 'false' }}">
                  <i class="fa-regular fa-envelope"></i>
                  <span>{{ __('auth_pages.register.method_email') }}</span>
                </button>
              </div>
            @endif

            @if ($errors->any())
              <div class="register-alert">
                <i class="fa-solid fa-circle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
              </div>
            @endif
            <div class="register-field-grid">
              <div class="register-field">
                <label for="reg-first-name">Ism</label>
                <input
                  type="text"
                  id="reg-first-name"
                  name="first_name"
                  value="{{ old('first_name') }}"
                  placeholder="Ismingiz"
                  required
                  autocomplete="given-name"
                />
                @error('first_name')
                  <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
                @enderror
              </div>
              <div class="register-field">
                <label for="reg-last-name">Familiya</label>
                <input
                  type="text"
                  id="reg-last-name"
                  name="last_name"
                  value="{{ old('last_name') }}"
                  placeholder="Familiyangiz"
                  required
                  autocomplete="family-name"
                />
                @error('last_name')
                  <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
                @enderror
              </div>
            </div>
            <div class="register-field" id="reg-email-field">
              <label for="reg-email">
                {{ __('auth_pages.register.email') }}
                <span class="reg-optional-tag" id="reg-email-optional" style="{{ $initialAuthMethod === 'email' ? 'display:none;' : '' }}">({{ __('auth_pages.common.optional') }})</span>
              </label>
              <input
                type="email"
                id="reg-email"
                name="email"
                value="{{ old('email') }}"
                placeholder="{{ __('auth_pages.register.email_placeholder') }}"
                {{ $initialAuthMethod === 'email' ? 'required' : '' }}
                autocomplete="email"
              />
              @error('email')
                <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
              @enderror
            </div>
            <div class="register-field-grid">
              <div class="register-field" id="reg-phone-field">
                <label for="reg-phone">
                  {{ __('auth_pages.register.phone') }}
                  <span class="reg-optional-tag" id="reg-phone-optional" style="{{ $initialAuthMethod === 'phone' ? 'display:none;' : '' }}">({{ __('auth_pages.common.optional') }})</span>
                </label>
                <div class="phone-input-wrap">
                  <span class="phone-prefix">+998</span>
                  <input
                    type="tel"
                    id="reg-phone"
                    name="phone"
                    value="{{ old('phone') }}"
                    placeholder="90 123 45 67"
                    {{ $initialAuthMethod === 'phone' ? 'required' : '' }}
                    autocomplete="tel"
                    inputmode="tel"
                    maxlength="17"
                    class="phone-input"
                    oninput="this.value=this.value.replace(/^\+?998/,'').replace(/[^\d\s\-]/g,'').trim()"
                  />
                </div>
                <script>
                  (function() {
                    var phoneInput = document.getElementById('reg-phone');
                    var emailInput = document.getElementById('reg-email');
                    var methodHidden = document.getElementById('reg-auth-method');
                    var emailOpt = document.getElementById('reg-email-optional');
                    var phoneOpt = document.getElementById('reg-phone-optional');
                    var tabs = document.querySelectorAll('[data-reg-method]');

                    function applyMethod(method) {
                      if (methodHidden) methodHidden.value = method;
                      tabs.forEach(function(btn) {
                        var active = btn.dataset.regMethod === method;
                        btn.classList.toggle('is-active', active);
                        btn.setAttribute('aria-selected', active ? 'true' : 'false');
                      });
                      if (method === 'email') {
                        if (emailInput) emailInput.setAttribute('required', '');
                        if (phoneInput) phoneInput.removeAttribute('required');
                        if (emailOpt) emailOpt.style.display = 'none';
                        if (phoneOpt) phoneOpt.style.display = '';
                      } else {
                        if (phoneInput) phoneInput.setAttribute('required', '');
                        if (emailInput) emailInput.removeAttribute('required');
                        if (phoneOpt) phoneOpt.style.display = 'none';
                        if (emailOpt) emailOpt.style.display = '';
                      }
                    }

                    tabs.forEach(function(btn) {
                      btn.addEventListener('click', function() { applyMethod(btn.dataset.regMethod); });
                    });
                    if (methodHidden) applyMethod(methodHidden.value || 'phone');

                    if (!phoneInput) return;
                    var form = phoneInput.closest('form');
                    if (form) {
                      form.addEventListener('submit', function() {
                        var v = phoneInput.value.replace(/[^\d]/g, '');
                        if (v.length === 9 && !v.startsWith('998')) {
                          phoneInput.value = '+998' + v;
                        }
                      });
                    }
                  })();
                </script>
                @error('phone')
                  <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
                @enderror
              </div>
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
                              <span class="reg-cs-full-badge" title="Sinf to'liq (limitga yetgan)">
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
                  <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
                @enderror
              </div>
            </div>
            <div class="register-parent-wrap">
              <label class="register-parent-toggle" for="reg-is-parent">
                <input type="checkbox" id="reg-is-parent" name="is_parent" value="1" {{ old('is_parent') ? 'checked' : '' }}>
                <span class="register-parent-switch"></span>
                <span class="register-parent-label">
                  <i class="fa-solid fa-user-shield"></i>
                  Men ota-onaman
                </span>
              </label>
              <p class="register-field-note">Agar siz ota-ona bo'lsangiz, sinf tanlash shart emas.</p>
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
                <p class="form-message" style="color:var(--red-700);">{{ $message }}</p>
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

</x-layouts.main>

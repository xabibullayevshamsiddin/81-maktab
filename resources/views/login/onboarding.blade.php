<x-layouts.main :title="__('auth_pages.onboarding.page_title')">
  @push('page_styles')
    <style>
      .onboarding-role-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 18px;
      }
      @media (max-width: 520px) {
        .onboarding-role-grid {
          grid-template-columns: 1fr;
        }
      }
      .onboarding-role-card {
        display: flex;
        align-items: center;
        gap: 12px;
        width: 100%;
        padding: 14px 16px;
        border-radius: 14px;
        border: 1.5px solid var(--border, #e2e8f0);
        background: var(--surface, #fff);
        color: var(--text, #1e293b);
        text-align: left;
        cursor: pointer;
        transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
      }
      .onboarding-role-card:hover {
        border-color: rgba(59, 130, 246, 0.55);
      }
      .onboarding-role-card.is-selected {
        border-color: var(--primary, #3b82f6);
        background: rgba(59, 130, 246, 0.08);
        box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.14);
      }
      :root[data-theme='dark'] .onboarding-role-card {
        background: rgba(15, 23, 42, 0.65);
        border-color: rgba(148, 163, 184, 0.22);
        color: #f1f5f9;
      }
      :root[data-theme='dark'] .onboarding-role-card.is-selected {
        border-color: #38bdf8;
        background: rgba(56, 189, 248, 0.14);
        box-shadow: 0 0 0 3px rgba(56, 189, 248, 0.18);
      }
      .onboarding-role-icon {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 40px;
        height: 40px;
        border-radius: 11px;
        flex-shrink: 0;
        background: rgba(59, 130, 246, 0.12);
        color: var(--primary, #3b82f6);
        font-size: 17px;
      }
      :root[data-theme='dark'] .onboarding-role-icon {
        background: rgba(56, 189, 248, 0.16);
        color: #38bdf8;
      }
      .onboarding-role-copy strong {
        display: block;
        font-size: 14.5px;
        font-weight: 700;
        line-height: 1.25;
      }
      .onboarding-role-copy span {
        display: block;
        font-size: 12.5px;
        color: var(--muted, #64748b);
        margin-top: 2px;
      }
      .onboarding-parent-info {
        padding: 14px 16px;
        border-radius: 12px;
        border: 1px solid rgba(59, 130, 246, 0.25);
        background: rgba(59, 130, 246, 0.08);
        color: var(--text, #1e293b);
        font-size: 13.5px;
        line-height: 1.5;
        margin-bottom: 16px;
      }
      :root[data-theme='dark'] .onboarding-parent-info {
        color: #e2e8f0;
        background: rgba(56, 189, 248, 0.1);
        border-color: rgba(56, 189, 248, 0.26);
      }
      .onboarding-logout-form {
        margin-top: 16px;
        text-align: center;
      }
      .onboarding-logout-btn {
        background: none;
        border: none;
        padding: 4px 8px;
        font: inherit;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--muted, #64748b);
        cursor: pointer;
        text-decoration: underline;
      }
      .onboarding-logout-btn:hover {
        color: var(--primary, #3b82f6);
      }
    </style>
  @endpush

  <section class="register-hero">
    <div class="container">
      <h1>{{ __('auth_pages.onboarding.hero_title') }}</h1>
      <p>{{ __('auth_pages.onboarding.hero_text') }}</p>
    </div>
  </section>

  <main class="register-section">
    <div class="container">
      <div class="register-card">
        <span class="register-card-badge">
          {{ __('auth_pages.onboarding.badge', ['name' => $user->first_name ?: $user->name]) }}
        </span>
        <div class="register-card-icon">
          <i class="fa-solid fa-graduation-cap"></i>
        </div>
        <h2>{{ __('auth_pages.onboarding.card_title') }}</h2>
        <p class="register-subtitle">{{ __('auth_pages.onboarding.subtitle') }}</p>

        @if (session('error'))
          <div class="register-alert" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
          </div>
        @endif

        @if ($errors->any())
          <div class="register-alert" role="alert">
            <i class="fa-solid fa-circle-exclamation"></i>
            <span>{{ $errors->first() }}</span>
          </div>
        @endif

        <form action="{{ route('onboarding.store') }}" method="POST" class="register-form" id="onboarding-form">
          @csrf

          @php
            $isParentOld = (bool) old('is_parent', false);
          @endphp

          <input type="hidden" id="ob-is-parent" name="is_parent" value="{{ $isParentOld ? '1' : '' }}">

          <div class="onboarding-role-grid" role="radiogroup" aria-label="{{ __('auth_pages.onboarding.card_title') }}">
            <button
              type="button"
              class="onboarding-role-card {{ $isParentOld ? '' : 'is-selected' }}"
              id="ob-role-student"
              role="radio"
              aria-checked="{{ $isParentOld ? 'false' : 'true' }}"
            >
              <span class="onboarding-role-icon"><i class="fa-solid fa-user-graduate"></i></span>
              <span class="onboarding-role-copy">
                <strong>{{ __('auth_pages.onboarding.student_role') }}</strong>
                <span>{{ __('auth_pages.onboarding.student_desc') }}</span>
              </span>
            </button>

            <button
              type="button"
              class="onboarding-role-card {{ $isParentOld ? 'is-selected' : '' }}"
              id="ob-role-parent"
              role="radio"
              aria-checked="{{ $isParentOld ? 'true' : 'false' }}"
            >
              <span class="onboarding-role-icon"><i class="fa-solid fa-user-shield"></i></span>
              <span class="onboarding-role-copy">
                <strong>{{ __('auth_pages.onboarding.parent_role') }}</strong>
                <span>{{ __('auth_pages.onboarding.parent_desc') }}</span>
              </span>
            </button>
          </div>

          <div class="register-field" id="ob-grade-field" @if($isParentOld) style="display:none;" @endif>
            <label>{{ __('auth_pages.register.grade') }}</label>
            <input type="hidden" id="ob-grade" name="grade" value="{{ old('grade', '') }}" {{ $isParentOld ? '' : 'required' }}>
            <div class="reg-custom-select" id="ob-grade-custom" role="combobox" aria-haspopup="listbox" aria-expanded="false" tabindex="0">
              <div class="reg-cs-trigger" id="ob-cs-trigger">
                <i class="fa-solid fa-graduation-cap reg-cs-icon"></i>
                <span class="reg-cs-value" id="ob-cs-value">{{ __('auth_pages.register.grade_placeholder') }}</span>
                <i class="fa-solid fa-chevron-down reg-cs-arrow"></i>
              </div>
              <div class="reg-cs-dropdown" id="ob-cs-dropdown" role="listbox">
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
            <p class="register-field-note">{{ __('auth_pages.register.grade_note') }}</p>
          </div>

          <div class="onboarding-parent-info" id="ob-parent-info" @if(!$isParentOld) style="display:none;" @endif>
            <i class="fa-solid fa-circle-info me-1"></i>
            {{ __('site.auth.parent_note') }}
          </div>

          <button class="btn" type="submit">{{ __('auth_pages.onboarding.submit') }}</button>
        </form>

        <form action="{{ route('logout') }}" method="POST" class="onboarding-logout-form">
          @csrf
          <button type="submit" class="onboarding-logout-btn">{{ __('auth_pages.onboarding.switch_account') }}</button>
        </form>
      </div>
    </div>
  </main>

  <script>
    (function() {
      var studentBtn  = document.getElementById('ob-role-student');
      var parentBtn   = document.getElementById('ob-role-parent');
      var isParentInp = document.getElementById('ob-is-parent');
      var gradeField  = document.getElementById('ob-grade-field');
      var parentInfo  = document.getElementById('ob-parent-info');
      var gradeHidden = document.getElementById('ob-grade');
      var cs          = document.getElementById('ob-grade-custom');
      var trigger     = document.getElementById('ob-cs-trigger');
      var valueEl     = document.getElementById('ob-cs-value');
      var dropdown    = document.getElementById('ob-cs-dropdown');
      var allOpts     = cs ? cs.querySelectorAll('.reg-cs-option') : [];
      var isOpen      = false;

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

      function openDD()  { if (!cs) return; isOpen = true; cs.setAttribute('aria-expanded', 'true'); }
      function closeDD() { if (!cs) return; isOpen = false; cs.setAttribute('aria-expanded', 'false'); }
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
      if (cs) cs.addEventListener('keydown', function(e) {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); isOpen ? closeDD() : openDD(); }
        if (e.key === 'Escape') { e.preventDefault(); closeDD(); }
        if ((e.key === 'ArrowDown' || e.key === 'ArrowUp') && isOpen) {
          e.preventDefault();
          var opts = Array.from(allOpts);
          var focused = dropdown.querySelector('.is-focused');
          var idx = focused ? opts.indexOf(focused) : -1;
          if (focused) focused.classList.remove('is-focused');
          idx = e.key === 'ArrowDown' ? Math.min(idx + 1, opts.length - 1) : Math.max(idx - 1, 0);
          opts[idx].classList.add('is-focused');
          opts[idx].scrollIntoView({ block: 'nearest' });
        }
        if (e.key === 'Enter' && isOpen) {
          var focused = dropdown.querySelector('.is-focused');
          if (focused) selectOption(focused);
        }
      });
      allOpts.forEach(function(opt) {
        opt.addEventListener('click', function() { selectOption(opt); });
        opt.addEventListener('mouseenter', function() {
          allOpts.forEach(function(o) { o.classList.remove('is-focused'); });
          opt.classList.add('is-focused');
        });
      });
      document.addEventListener('click', function(e) { if (cs && !cs.contains(e.target)) closeDD(); });

      function setParentMode(isParent) {
        isParentInp.value = isParent ? '1' : '';
        studentBtn.classList.toggle('is-selected', !isParent);
        parentBtn.classList.toggle('is-selected', isParent);
        studentBtn.setAttribute('aria-checked', isParent ? 'false' : 'true');
        parentBtn.setAttribute('aria-checked', isParent ? 'true' : 'false');

        if (isParent) {
          gradeField.style.display = 'none';
          parentInfo.style.display = '';
          if (gradeHidden) { gradeHidden.removeAttribute('required'); gradeHidden.value = ''; }
          if (valueEl) { valueEl.textContent = '{{ __("auth_pages.register.grade_placeholder") }}'; valueEl.classList.add('is-placeholder'); }
          closeDD();
        } else {
          gradeField.style.display = '';
          parentInfo.style.display = 'none';
          if (gradeHidden) gradeHidden.setAttribute('required', '');
        }
      }

      if (studentBtn) studentBtn.addEventListener('click', function() { setParentMode(false); });
      if (parentBtn) parentBtn.addEventListener('click', function() { setParentMode(true); });
    })();
  </script>
</x-layouts.main>

@php
  $twoFactor = app(\App\Services\Security\TwoFactorService::class);
  $tfEnabled = $twoFactor->isEnabled($user);
  $tfMethod = $twoFactor->configuredMethod($user);
  $tfTelegram = $twoFactor->channelAvailable($user, 'telegram');
  $tfEmail = $twoFactor->channelAvailable($user, 'email');
  $tfSetup = session('security_two_factor_setup');
  $tfSetupMethod = is_array($tfSetup) && now()->timestamp <= (int) ($tfSetup['expires_at'] ?? 0) ? $tfSetup['method'] : null;
  $tfCanDisable = $twoFactor->canDisable($user);
@endphp
<div class="signin-card profile-card" id="profile-two-factor-card">
  <div class="profile-card-head">
    <span class="profile-card-kicker"><i class="fa-solid fa-shield-halved"></i> 2FA</span>
    <h2>{{ __('profile.security.tf_title') }}</h2>
    <p class="signin-subtitle">{{ __('profile.security.tf_subtitle') }}</p>
  </div>

  <p class="profile-alert">
    <i class="fa-solid {{ $tfEnabled ? 'fa-lock' : 'fa-lock-open' }}"></i>
    <span class="profile-alert-copy">
      <span class="profile-alert-label">{{ __('profile.security.tf_status') }}</span>
      <strong>
        @if($tfEnabled)
          {{ __('profile.security.tf_on', ['method' => $tfMethod === 'email' ? 'Email' : 'Telegram']) }}
        @else
          {{ __('profile.security.tf_off') }}
        @endif
      </strong>
      <span class="security-badge {{ $tfEnabled ? 'is-ok' : 'is-warn' }}">{{ $tfEnabled ? __('profile.security.tf_protected') : __('profile.security.tf_recommended') }}</span>
    </span>
  </p>

  @error('two_factor', 'twoFactor') <p class="form-message profile-form-error">{{ $message }}</p> @enderror

  @if($tfSetupMethod)
    <form action="{{ route('profile.two-factor.confirm') }}" method="POST" class="signin-form comment-form profile-form-stack">
      @csrf
      <div class="profile-field">
        <label for="tf-code">{{ __('profile.security.code_label') }}</label>
        <span class="profile-field-hint">{{ $tfSetupMethod === 'email' ? __('profile.security.tf_code_email') : __('profile.security.tf_code_telegram') }}</span>
        <input type="text" id="tf-code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required placeholder="••••••" />
        @error('two_factor_code', 'twoFactor') <p class="form-message profile-form-error">{{ $message }}</p> @enderror
      </div>
      <div class="profile-form-actions">
        <button class="btn" type="submit"><i class="fa-solid fa-check"></i> {{ __('profile.security.tf_enable') }}</button>
      </div>
    </form>
    <form action="{{ route('profile.two-factor.cancel') }}" method="POST" class="profile-inline-form">
      @csrf
      <button class="btn btn-outline btn-sm" type="submit">{{ __('profile.security.cancel') }}</button>
    </form>
  @else
    <form action="{{ route('profile.two-factor.start') }}" method="POST" class="signin-form comment-form profile-form-stack">
      @csrf
      <div class="profile-field">
        <label>{{ $tfEnabled ? __('profile.security.tf_change_method') : __('profile.security.tf_choose_method') }}</label>
        <label class="security-option {{ $tfTelegram ? '' : 'is-disabled' }}">
          <input type="radio" name="method" value="telegram" @checked(($tfMethod ?? ($tfTelegram ? 'telegram' : 'email')) === 'telegram') @disabled(! $tfTelegram)>
          <span><strong><i class="fa-brands fa-telegram"></i> Telegram</strong><br><small>{{ $tfTelegram ? __('profile.security.tf_telegram_hint') : __('profile.security.tf_telegram_missing') }}</small></span>
        </label>
        <label class="security-option {{ $tfEmail ? '' : 'is-disabled' }}">
          <input type="radio" name="method" value="email" @checked($tfMethod === 'email' || (! $tfTelegram && $tfEmail)) @disabled(! $tfEmail)>
          <span><strong><i class="fa-solid fa-envelope"></i> Email</strong><br><small>{{ $tfEmail ? __('profile.security.tf_email_hint') : __('profile.security.tf_email_missing') }}</small></span>
        </label>
      </div>
      <div class="profile-field">
        <label for="tf-password">{{ __('profile.security.current_password') }}</label>
        <input type="password" id="tf-password" name="current_password" required autocomplete="current-password" />
        @error('current_password', 'twoFactor') <p class="form-message profile-form-error">{{ $message }}</p> @enderror
      </div>
      <div class="profile-form-actions">
        <button class="btn" type="submit" @disabled(! $tfTelegram && ! $tfEmail)>
          <i class="fa-solid fa-paper-plane"></i> {{ $tfEnabled ? __('profile.security.tf_save_method') : __('profile.security.tf_enable') }}
        </button>
      </div>
    </form>

    @if($tfEnabled)
      <div class="security-extra">
        <form action="{{ route('profile.two-factor.forget-devices') }}" method="POST" class="profile-inline-form">
          @csrf
          <button class="btn btn-outline btn-sm" type="submit"><i class="fa-solid fa-laptop"></i> {{ __('profile.security.tf_forget_devices') }}</button>
        </form>

        @if($tfCanDisable)
          <details class="security-danger">
            <summary>{{ __('profile.security.tf_disable') }}</summary>
            <form action="{{ route('profile.two-factor.disable') }}" method="POST" class="profile-form-stack">
              @csrf
              <p class="profile-field-hint">{{ __('profile.security.tf_disable_warning') }}</p>
              <input type="password" name="current_password" required autocomplete="current-password" placeholder="{{ __('profile.security.current_password') }}" />
              <button class="btn btn-danger btn-sm" type="submit">{{ __('profile.security.tf_disable') }}</button>
            </form>
          </details>
        @else
          <p class="profile-field-hint"><i class="fa-solid fa-user-shield"></i> {{ __('profile.security.tf_admin_required') }}</p>
        @endif
      </div>
    @endif
  @endif
</div>

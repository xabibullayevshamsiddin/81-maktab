@php
  $emailChange = session('security_email_change');
  $emailPending = is_array($emailChange) && now()->timestamp <= (int) ($emailChange['expires_at'] ?? 0) ? $emailChange['email'] : null;
  $mailReady = app(\App\Services\Security\SecurityCodeService::class)->mailReady();
@endphp
<div class="signin-card profile-card" id="profile-security-email-card">
  <div class="profile-card-head">
    <span class="profile-card-kicker"><i class="fa-solid fa-envelope-circle-check"></i> {{ __('profile.security.kicker') }}</span>
    <h2>{{ __('profile.security.email_title') }}</h2>
    <p class="signin-subtitle">{{ __('profile.security.email_subtitle') }}</p>
  </div>

  <p class="profile-alert">
    <i class="fa-solid fa-envelope"></i>
    <span class="profile-alert-copy">
      <span class="profile-alert-label">{{ __('profile.security.current_email') }}</span>
      <strong class="profile-break-text">{{ $user->email ?: __('public.common.not_entered') }}</strong>
      @if($user->email)
        <span class="security-badge {{ $user->email_verified_at ? 'is-ok' : 'is-warn' }}">
          {{ $user->email_verified_at ? __('profile.security.verified') : __('profile.security.not_verified') }}
        </span>
      @endif
    </span>
  </p>

  @unless($mailReady)
    <p class="profile-pending-email"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('profile.security.mail_unavailable') }}</p>
  @endunless

  @if($emailPending)
    <form action="{{ route('profile.email.confirm') }}" method="POST" class="signin-form comment-form profile-form-stack">
      @csrf
      <div class="profile-field">
        <label for="security-email-code">{{ __('profile.security.code_label') }}</label>
        <span class="profile-field-hint">{{ __('profile.security.code_sent_to', ['email' => \App\Services\Security\SecurityCodeService::maskEmail($emailPending)]) }}</span>
        <input type="text" id="security-email-code" name="code" inputmode="numeric" pattern="[0-9]{6}" maxlength="6" autocomplete="one-time-code" required placeholder="••••••" />
        @error('email_code', 'emailChange') <p class="form-message profile-form-error">{{ $message }}</p> @enderror
      </div>
      <div class="profile-form-actions">
        <button class="btn" type="submit"><i class="fa-solid fa-check"></i> {{ __('profile.security.confirm') }}</button>
      </div>
    </form>
    <form action="{{ route('profile.email.cancel') }}" method="POST" class="profile-inline-form">
      @csrf
      <button class="btn btn-outline btn-sm" type="submit">{{ __('profile.security.cancel') }}</button>
    </form>
  @else
    <form action="{{ route('profile.email.update') }}" method="POST" class="signin-form comment-form profile-form-stack">
      @csrf
      @method('PUT')
      <div class="profile-field">
        <label for="security-new-email">{{ $user->email ? __('profile.security.new_email') : __('profile.security.add_email') }}</label>
        <input type="email" id="security-new-email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="ism@gmail.com" />
        @error('email', 'emailChange') <p class="form-message profile-form-error">{{ $message }}</p> @enderror
      </div>
      <div class="profile-field">
        <label for="security-email-password">{{ __('profile.security.current_password') }}</label>
        <input type="password" id="security-email-password" name="current_password" required autocomplete="current-password" />
        @error('current_password', 'emailChange') <p class="form-message profile-form-error">{{ $message }}</p> @enderror
      </div>
      <div class="profile-form-actions">
        <button class="btn" type="submit" @disabled(! $mailReady)><i class="fa-solid fa-paper-plane"></i> {{ __('profile.security.send_code') }}</button>
      </div>
    </form>
  @endif
</div>

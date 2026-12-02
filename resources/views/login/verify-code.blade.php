<x-layouts.main :title="__('auth_pages.verify.page_title')">
  @push('page_styles')
    <style>
      .tg-verify-hero { text-align: center; padding: 130px 1rem 48px; background: linear-gradient(135deg, var(--brand-950) 0%, #14559b 50%, #1a6bb5 100%); color: #fff; }
      .tg-verify-hero h1 { font-size: clamp(28px, 4vw, 36px); font-weight: 700; color: #fff; margin-bottom: 8px; }
      .tg-verify-hero p { color: #d8e7ff; font-size: 1rem; max-width: 500px; margin: 0 auto; }
      .tg-verify-card {
        max-width: 420px; margin: 2rem auto 4rem;
        background: var(--surface); border: 1px solid var(--border);
        border-radius: 1.25rem; padding: 2.5rem 2rem; text-align: center;
      }
      .tg-verify-card-icon {
        width: 72px; height: 72px; border-radius: 50%;
        background: linear-gradient(135deg, #2AABEE, #229ED9);
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 1.25rem; font-size: 2rem; color: #fff;
        box-shadow: 0 8px 24px rgba(42, 171, 238, 0.25);
      }
      .tg-verify-card h2 { font-size: 1.35rem; font-weight: 700; color: var(--text); margin-bottom: 0.5rem; }
      .tg-verify-card .tg-subtitle { color: var(--muted); font-size: 0.9rem; margin-bottom: 1.5rem; line-height: 1.6; }

      /* Telegram ochish tugmasi */
      .tg-open-btn {
        display: inline-flex !important;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 14px 24px;
        border-radius: 999px;
        background: linear-gradient(135deg, #2AABEE, #229ED9);
        color: #fff !important;
        font-size: 1rem;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
        box-shadow: 0 6px 20px rgba(42, 171, 238, 0.35);
        border: none;
      }
      .tg-open-btn:hover {
        transform: translateY(-3px) scale(1.02);
        box-shadow: 0 10px 28px rgba(42, 171, 238, 0.45);
        color: #fff;
      }
      .tg-open-btn:active { transform: translateY(-1px) scale(0.98); }
      .tg-open-btn i { font-size: 1.15em; }

      /* QR kod — mobil qurilmalarda yashirin */
      .tg-qr-section { margin-top: 1.25rem; }
      .tg-qr-wrap {
        display: inline-flex; justify-content: center;
        background: #fff; border-radius: 12px; padding: 16px;
        border: 1px solid var(--border);
      }
      .tg-qr-note {
        margin-top: 0.75rem; font-size: 0.75rem;
        color: var(--muted); line-height: 1.5;
      }
      .tg-qr-note i { color: #229ED9; }

      .tg-status {
        margin-top: 1.5rem; padding: 0.85rem 1rem;
        border-radius: 10px; font-size: 0.9rem; font-weight: 600;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
      }
      .tg-status.waiting { background: rgba(59,130,246,0.08); color: var(--brand-600); border: 1px solid rgba(59,130,246,0.2); }
      :root[data-theme='dark'] .tg-status.waiting { background: rgba(59,130,246,0.15); color: var(--brand-400); border-color: rgba(59,130,246,0.3); }
      .tg-status.verified { background: rgba(22,163,74,0.08); color: var(--green-600); border: 1px solid rgba(22,163,74,0.2); }
      :root[data-theme='dark'] .tg-status.verified { background: rgba(22,163,74,0.15); color: var(--green-400); border-color: rgba(22,163,74,0.3); }
      .tg-status.expired { background: rgba(220,38,38,0.08); color: var(--red-600); border: 1px solid rgba(220,38,38,0.2); }
      :root[data-theme='dark'] .tg-status.expired { background: rgba(220,38,38,0.15); color: var(--red-400); border-color: rgba(220,38,38,0.3); }

      .tg-steps { margin-top: 1.5rem; text-align: left; }
      .tg-steps li {
        display: flex; align-items: flex-start; gap: 0.6rem;
        padding: 0.5rem 0; font-size: 0.85rem; color: var(--muted); line-height: 1.5;
      }
      .tg-steps li .step-num {
        min-width: 24px; height: 24px; border-radius: 50%;
        background: rgba(42,171,238,0.1); color: #229ED9;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.75rem; font-weight: 700; flex-shrink: 0; margin-top: 1px;
      }
      .tg-steps li strong { color: var(--text); }

      .tg-verify-back {
        display: inline-flex; align-items: center; gap: 0.4rem;
        margin-top: 1.25rem; color: var(--muted); font-size: 0.85rem;
        text-decoration: none; font-weight: 600;
      }
      .tg-verify-back:hover { color: var(--text); }

      .spinner-dots { display: inline-flex; gap: 4px; vertical-align: middle; }
      .spinner-dots span {
        width: 5px; height: 5px; border-radius: 50%; background: currentColor;
        animation: dotPulse 1.4s infinite ease-in-out;
      }
      .spinner-dots span:nth-child(2) { animation-delay: 0.2s; }
      .spinner-dots span:nth-child(3) { animation-delay: 0.4s; }
      @keyframes dotPulse {
        0%, 80%, 100% { opacity: 0.3; transform: scale(0.8); }
        40% { opacity: 1; transform: scale(1); }
      }

      /* Mobil: tugma birinchi, QR yashirin. Kompyuter: QR ko'rinadi */
      @media (max-width: 768px) {
        .tg-qr-section { display: none; }
      }
    </style>
  @endpush

  <section class="tg-verify-hero">
    <div class="container">
      <h1>{{ !empty($isDirectLogin) ? 'Telegram orqali kirish' : 'Telegram orqali tasdiqlash' }}</h1>
      <p>{{ !empty($isDirectLogin) ? 'Telegram botimiz orqali hisobingizga bir bosishda kiring yoki yangi hisob oching' : 'Telefon raqamingizni Telegram bot orqali tasdiqlang' }}</p>
    </div>
  </section>

  <main class="signin-section">
    <div class="container">
      <div class="tg-verify-card">
        <div class="tg-verify-card-icon">
          <i class="fa-brands fa-telegram"></i>
        </div>
        <h2>{{ !empty($isDirectLogin) ? 'Telegram bilan tasdiqlang' : 'Tasdiqlash kerak' }}</h2>
        <p class="tg-subtitle">Quyidagi tugmani bosib, Telegram'da tasdiqlang</p>

        @php
          $cleanBotUsername = ltrim((string) ($bot_username ?: config('telegram.bot_username', 'maktab81_verify_bot')), '@');
          $deepLink = "https://t.me/{$cleanBotUsername}?start={$token}";
        @endphp

        {{-- Telegram ochish tugmasi --}}
        <a href="{{ $deepLink }}" target="_blank" rel="noopener noreferrer" class="tg-open-btn" id="tg-open-btn">
          <i class="fa-brands fa-telegram"></i> Telegram'da ochish
        </a>

        {{-- QR kod — faqat kompyuterda ko'rinadi --}}
        <div class="tg-qr-section">
          <div class="tg-qr-wrap" id="tg-qr"></div>
          <div class="tg-qr-note">
            <i class="fa-solid fa-circle-info"></i>
            Telegram ilovasidagi <strong>Menu → Skaner</strong> bilan skanerlang
          </div>
        </div>

        {{-- Status --}}
        <div class="tg-status waiting" id="tg-status">
          <span class="spinner-dots"><span></span><span></span><span></span></span>
          Kutilmoqda...
        </div>

        {{-- Qo'llanma --}}
        @if (!empty($isDirectLogin))
          <ol class="tg-steps">
            <li><span class="step-num">1</span><span>Telegram'da ochish tugmasini bosing (yoki QR skanerlang)</span></li>
            <li><span class="step-num">2</span><span>Botga <strong>/start</strong> yuboring</span></li>
            <li><span class="step-num">3</span><span>Hisobingiz ulangan bo'lsa <strong>"✅ Ha, saytga kirish"</strong> tugmasini, aks holda <strong>"📱 Telefon raqamni ulashish"</strong> tugmasini bosing</span></li>
          </ol>
        @else
          <ol class="tg-steps">
            <li><span class="step-num">1</span><span>Telegram'da ochish tugmasini bosing</span></li>
            <li><span class="step-num">2</span><span>Botga <strong>/start</strong> yuboring</span></li>
            <li><span class="step-num">3</span><span><strong>"📱 Telefon raqamni ulashish"</strong> tugmasini bosing</span></li>
            <li><span class="step-num">4</span><span>Raqamingizni ulang</span></li>
          </ol>
        @endif

        <a href="{{ route($mode === 'login' ? 'login' : 'register') }}" class="tg-verify-back">
          <i class="fa-solid fa-arrow-left"></i> Orqaga qaytish
        </a>
      </div>
    </div>
  </main>

  <script src="https://cdn.jsdelivr.net/npm/qrcodejs@1.0.0/qrcode.min.js"></script>
  <script>
    (function() {
      var token = '{{ $token }}';
      var botUsername = '{{ $cleanBotUsername }}';
      var statusUrl = '{{ route("telegram.status", ["token" => $token]) }}';
      var completeUrl = '{{ route("telegram.complete", ["token" => $token]) }}';
      var deepLink = 'https://t.me/' + botUsername + '?start=' + token;

      // ========== TELEGRAM OCHISH TUGMASI ==========
      var openBtn = document.getElementById('tg-open-btn');
      if (openBtn) {
        openBtn.href = deepLink;
      }

      // ========== QR KOD (faqat kompyuterda) ==========
      var qrContainer = document.getElementById('tg-qr');
      if (qrContainer) {
        qrContainer.innerHTML = '';
      }
      if (qrContainer && typeof QRCode !== 'undefined') {
        new QRCode(qrContainer, {
          text: deepLink,
          width: 180,
          height: 180,
          colorDark: '#1a1a2e',
          colorLight: '#ffffff',
          correctLevel: QRCode.CorrectLevel.M
        });
      }

      // ========== POLLING ==========
      var statusEl = document.getElementById('tg-status');
      var pollCount = 0;
      var maxPolls = 150;

      function checkStatus() {
        fetch(statusUrl)
          .then(function(r) { return r.json(); })
          .then(function(data) {
            if (data.status === 'verified') {
              clearInterval(pollInterval);
              statusEl.className = 'tg-status verified';
              statusEl.innerHTML = '<i class="fa-solid fa-circle-check"></i> Tasdiqlandi!';
              setTimeout(function() { window.location.href = completeUrl; }, 1000);
            } else if (data.status === 'expired') {
              clearInterval(pollInterval);
              statusEl.className = 'tg-status expired';
              statusEl.innerHTML = '<i class="fa-solid fa-circle-xmark"></i> Havola eskirdi.';
            } else {
              pollCount++;
              if (pollCount >= maxPolls) {
                clearInterval(pollInterval);
                statusEl.className = 'tg-status expired';
                statusEl.innerHTML = '<i class="fa-solid fa-clock"></i> Vaqt tugadi.';
              }
            }
          })
          .catch(function() {});
      }

      var pollInterval = setInterval(checkStatus, 2000);
      checkStatus();
    })();
  </script>
</x-layouts.main>

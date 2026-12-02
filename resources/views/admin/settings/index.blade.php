@extends('admin.layouts.main')

@section('title', 'Sozlamalar | Admin Panel')

@section('content')
<div class="row">
  <div class="col-lg-8">
    <div class="card-style mb-30">
      <h6 class="mb-10">Sayt sozlamalari</h6>
      <p class="text-sm" style="color: var(--muted); margin-bottom:20px;">Maktab ma'lumotlari va ijtimoiy tarmoq havolalari.</p>

      @if(session('success'))
        <div class="alert-box success-alert mb-20">
          <div class="alert">
            <p>{{ session('success') }}</p>
          </div>
        </div>
      @endif

      @if(session('error'))
        <div class="alert-box danger-alert mb-20">
          <div class="alert">
            <p>{{ session('error') }}</p>
          </div>
        </div>
      @endif

      <form action="{{ route('admin.settings.update') }}" method="POST">
        @csrf
        @method('PUT')

        <hr style="margin:28px 0;border-color:#e2e8f0;">

        <h6 class="mb-10" style="font-size:14px;margin-top:20px;">Global chat va AI (sayt vidjetlari)</h6>
        <p class="text-sm" style="color: var(--muted); margin-bottom:16px;">O‘chirilganida foydalanuvchilar xabar yozolmaydi; ochilganda faqat siz yozgan matn ko‘rinadi.</p>

        <div class="input-style-1 mb-20">
          <label>Global chat</label>
          <div style="display:flex;gap:16px;align-items:center;margin-top:6px;">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="global_chat_enabled" value="1" {{ old('global_chat_enabled', $settings['global_chat_enabled'] ?? '1') === '1' ? 'checked' : '' }} />
              <span style="font-size:14px;">Yoqilgan</span>
            </label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="global_chat_enabled" value="0" {{ old('global_chat_enabled', $settings['global_chat_enabled'] ?? '1') !== '1' ? 'checked' : '' }} />
              <span style="font-size:14px;">O‘chirilgan (xabar yozish mumkin emas)</span>
            </label>
          </div>
        </div>
        <div class="input-style-1 mb-20">
          <label>Global chat o‘chiq bo‘lganda matn</label>
          <textarea name="global_chat_disabled_message" rows="3" maxlength="1000" class="form-control" style="padding:10px 12px;border-radius:8px;width:100%;" placeholder="Masalan: Texnik ishlar olib borilmoqda.">{{ old('global_chat_disabled_message', $settings['global_chat_disabled_message'] ?? '') }}</textarea>
          @error('global_chat_disabled_message') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>AI yordamchi</label>
          <div style="display:flex;gap:16px;align-items:center;margin-top:6px;">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="ai_chat_enabled" value="1" {{ old('ai_chat_enabled', $settings['ai_chat_enabled'] ?? '1') === '1' ? 'checked' : '' }} />
              <span style="font-size:14px;">Yoqilgan</span>
            </label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="ai_chat_enabled" value="0" {{ old('ai_chat_enabled', $settings['ai_chat_enabled'] ?? '1') !== '1' ? 'checked' : '' }} />
              <span style="font-size:14px;">O‘chirilgan (savol yozish mumkin emas)</span>
            </label>
          </div>
        </div>
        <div class="input-style-1 mb-20">
          <label>AI o‘chiq bo‘lganda matn</label>
          <textarea name="ai_chat_disabled_message" rows="3" maxlength="1000" class="form-control" style="padding:10px 12px;border-radius:8px;width:100%;" placeholder="Masalan: AI vaqtincha texnik ishlar uchun yopiq.">{{ old('ai_chat_disabled_message', $settings['ai_chat_disabled_message'] ?? '') }}</textarea>
          @error('ai_chat_disabled_message') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Tashqi AI — Groq API Key (asosiy)</label>
          <input type="password" name="groq_api_key" autocomplete="new-password" value="{{ old('groq_api_key', $settings['groq_api_key'] ?? '') }}" placeholder="gsk_... (bo'sh qoldirilsa .env dagi GROQ_API_KEY ishlatiladi)" />
          @error('groq_api_key') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Groq modeli</label>
          <input type="text" name="groq_model" value="{{ old('groq_model', $settings['groq_model'] ?? '') }}" placeholder="openai/gpt-oss-120b" />
          @error('groq_model') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Tashqi AI — Google Gemini API Key (ixtiyoriy zaxira)</label>
          <input type="password" name="gemini_api_key" autocomplete="new-password" value="{{ old('gemini_api_key', $settings['gemini_api_key'] ?? '') }}" placeholder="AIza... (bo'sh qoldirilsa .env dagi GEMINI_API_KEY ishlatiladi)" />
          @error('gemini_api_key') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <hr style="margin:28px 0;border-color:#e2e8f0;">

        <h6 class="mb-10" style="font-size:14px;margin-top:20px;">Telegram Admin Zaxirasi va Bildirishnomalar</h6>
        <p class="text-sm" style="color: var(--muted); margin-bottom:16px;">Ma'lumotlar bazasi har kuni belgilangan vaqtda (Toshkent vaqti) siqilgan <code>.sql.gz</code> fayl sifatida admin Telegramiga yuboriladi.</p>

        <div class="input-style-1 mb-20">
          <label>Admin Telegram Chat ID (<code>TELEGRAM_ADMIN_CHAT_ID</code>)</label>
          <input type="text" name="telegram_admin_chat_id" value="{{ old('telegram_admin_chat_id', $settings['telegram_admin_chat_id'] ?? '') }}" placeholder="8374049357" />
          @error('telegram_admin_chat_id') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Kunlik avtomatik baza zaxirasi</label>
          <div style="display:flex;gap:16px;align-items:center;margin-top:6px;">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="telegram_backup_enabled" value="1" {{ old('telegram_backup_enabled', $settings['telegram_backup_enabled'] ?? '1') === '1' ? 'checked' : '' }} />
              <span style="font-size:14px;">Yoqilgan</span>
            </label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="telegram_backup_enabled" value="0" {{ old('telegram_backup_enabled', $settings['telegram_backup_enabled'] ?? '1') !== '1' ? 'checked' : '' }} />
              <span style="font-size:14px;">O‘chirilgan</span>
            </label>
          </div>
        </div>

        <div class="input-style-1 mb-20">
          <label>Avtomatik zaxira vaqti (Toshkent, HH:MM)</label>
          <input type="text" name="telegram_backup_time" value="{{ old('telegram_backup_time', $settings['telegram_backup_time'] ?? '04:00') }}" placeholder="04:00" />
          @error('telegram_backup_time') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Kritik server xatoliklari (500) haqida Telegram ogohlantirish</label>
          <div style="display:flex;gap:16px;align-items:center;margin-top:6px;">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="telegram_error_alerts_enabled" value="1" {{ old('telegram_error_alerts_enabled', $settings['telegram_error_alerts_enabled'] ?? '1') === '1' ? 'checked' : '' }} />
              <span style="font-size:14px;">Yoqilgan</span>
            </label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="telegram_error_alerts_enabled" value="0" {{ old('telegram_error_alerts_enabled', $settings['telegram_error_alerts_enabled'] ?? '1') !== '1' ? 'checked' : '' }} />
              <span style="font-size:14px;">O‘chirilgan</span>
            </label>
          </div>
        </div>

        <hr style="margin:28px 0;border-color:#e2e8f0;">

        <h6 class="mb-10" style="font-size:14px;margin-top:20px;">Maktab ma'lumotlari</h6>

        <div class="input-style-1 mb-20">
          <label>Maktab nomi</label>
          <input type="text" name="school_name" value="{{ old('school_name', $settings['school_name']) }}" placeholder="81-IDUM" />
          @error('school_name') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Telefon</label>
          <input type="text" name="school_phone" value="{{ old('school_phone', $settings['school_phone']) }}" placeholder="+998 ..." />
          @error('school_phone') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Email</label>
          <input type="email" name="school_email" value="{{ old('school_email', $settings['school_email']) }}" placeholder="info@school81.uz" />
          @error('school_email') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Manzil</label>
          <input type="text" name="school_address" value="{{ old('school_address', $settings['school_address']) }}" placeholder="Maktab manzili" />
          @error('school_address') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <h6 class="mb-10" style="font-size:14px;margin-top:28px;">Ijtimoiy tarmoqlar</h6>

        <div class="input-style-1 mb-20">
          <label>Telegram</label>
          <input type="url" name="social_telegram" value="{{ old('social_telegram', $settings['social_telegram']) }}" placeholder="https://t.me/..." />
          @error('social_telegram') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Instagram</label>
          <input type="url" name="social_instagram" value="{{ old('social_instagram', $settings['social_instagram']) }}" placeholder="https://www.instagram.com/..." />
          @error('social_instagram') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>Facebook</label>
          <input type="url" name="social_facebook" value="{{ old('social_facebook', $settings['social_facebook']) }}" placeholder="https://www.facebook.com/..." />
          @error('social_facebook') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <div class="input-style-1 mb-20">
          <label>YouTube</label>
          <input type="url" name="social_youtube" value="{{ old('social_youtube', $settings['social_youtube']) }}" placeholder="https://www.youtube.com/..." />
          @error('social_youtube') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="main-btn primary-btn btn-hover">Saqlash</button>
      </form>
    </div>
  </div>

  {{-- Telegram backup & admin tools + broadcast section --}}
  <div class="col-lg-4">
    @include('admin.settings.partials.migrations', ['pendingMigrations' => $pendingMigrations ?? []])

    <div class="card-style mb-30">
      <h6 class="mb-10" style="display:flex;align-items:center;gap:8px;">
        <i class="mdi mdi-database-export-outline" style="font-size:18px;color:#10b981;"></i>
        Baza zaxirasi (Telegram)
      </h6>
      <p class="text-sm" style="color: var(--muted); margin-bottom:14px;">
        Har kuni soat <strong>{{ $settings['telegram_backup_time'] ?? '04:00' }}</strong> da (Toshkent) bazaning <code>.sql.gz</code> zaxirasi adminga yuboriladi.
      </p>

      <div style="background: var(--badge-bg); border:1px solid var(--border); border-radius:8px; padding:12px 14px; margin-bottom:16px; font-size:13px;">
        <div style="margin-bottom:6px;">
          <strong>Admin Chat ID:</strong>
          <code>{{ $backupStatus['resolved_chat_id'] ?? 'Kiritilmagan' }}</code>
        </div>
        <div style="margin-bottom:6px;">
          <strong>Oxirgi zaxira:</strong>
          {{ $backupStatus['last_at'] ?: 'Hali olinmagan' }}
          @if(!empty($backupStatus['last_size']))
            ({{ $backupStatus['last_size'] }})
          @endif
        </div>
        @if(!empty($backupStatus['last_status']))
          <div>
            <strong>Holat:</strong>
            @if($backupStatus['last_status'] === 'ok')
              <span style="color:#10b981;font-weight:600;">Muvaffaqiyatli</span>
            @else
              <span style="color:#ef4444;font-weight:600;">{{ $backupStatus['last_status'] }}</span>
            @endif
          </div>
        @endif
      </div>

      <div style="display:flex;flex-direction:column;gap:10px;">
        <form action="{{ route('admin.settings.telegram-backup-now') }}" method="POST">
          @csrf
          <button type="submit" class="main-btn primary-btn btn-hover" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;background:#10b981;border-color:#10b981;">
            <i class="mdi mdi-cloud-upload-outline" style="font-size:17px;"></i>
            Hozir Telegramga zaxira yuborish
          </button>
        </form>

        <form action="{{ route('admin.settings.telegram-test-admin') }}" method="POST">
          @csrf
          <button type="submit" class="main-btn light-btn btn-hover" style="width:100%;display:flex;align-items:center;justify-content:center;gap:8px;">
            <i class="mdi mdi-bell-check-outline" style="font-size:17px;"></i>
            Test xabar &amp; /admin menyu yuborish
          </button>
        </form>
      </div>

      <div style="margin-top:14px;padding-top:12px;border-top:1px solid var(--border);font-size:12px;color:var(--muted);">
        Telegram bot buyruqlari: <code>/admin</code>, <code>/backup</code>, <code>/server</code>, <code>/stats</code>, <code>/errors</code>, <code>/clearcache</code>, <code>/expiredonors</code>
      </div>
    </div>

    <div class="card-style mb-30">
      <h6 class="mb-10" style="display:flex;align-items:center;gap:8px;">
        <i class="mdi mdi-send-outline" style="font-size:18px;color:#0088cc;"></i>
        Telegram elon yuborish
      </h6>
      <p class="text-sm" style="color: var(--muted); margin-bottom:20px;">
        Barcha Telegram botiga ulangan foydalanuvchilarga xabar yuboring.
      </p>

      @php
        $tgUserCount = \App\Models\User::whereNotNull('telegram_chat_id')
            ->where('telegram_chat_id', '>', 0)
            ->count();
      @endphp

      <div style="background: var(--badge-bg); border:1px solid var(--primary); border-radius:8px; padding:12px 16px; margin-bottom:20px;">
        <div style="display:flex;align-items:center;gap:8px;">
          <i class="mdi mdi-account-multiple-outline" style="font-size:16px; color: var(--primary);"></i>
          <span style="font-size:13px; color: var(--primary); font-weight:500;">{{ $tgUserCount }} ta foydalanuvchi ulangan</span>
        </div>
      </div>

      <form action="{{ route('admin.settings.broadcast-telegram') }}" method="POST"
            onsubmit="return confirm('Elon yuborilsinmi?');">
        @csrf

        <div style="background:var(--badge-bg);border-radius:8px;padding:14px 16px;margin-bottom:20px;">
          <label style="font-size:13px;font-weight:600;margin-bottom:10px;display:block;">📤 Qayerga yuborish:</label>
          <div style="display:flex;flex-direction:column;gap:8px;">
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="checkbox" name="send_telegram" value="1" id="send_telegram_cb"
                     {{ old('send_telegram', '1') ? 'checked' : '' }}
                     style="width:18px;height:18px;accent-color:#0088cc;" />
              <span style="font-size:14px;">📱 Telegramga yuborish</span>
            </label>
            <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
              <input type="checkbox" name="also_site" value="1" id="also_site_checkbox"
                     {{ old('also_site') ? 'checked' : '' }}
                     style="width:18px;height:18px;accent-color:var(--primary);" />
              <span style="font-size:14px;">🌐 Saytda ko'rsatish</span>
            </label>
          </div>
        </div>

        <div id="telegram-options" style="margin-bottom:20px;">
          <div class="input-style-1 mb-20">
            <label>Auditoriya (Telegram uchun)</label>
            <select name="audience" class="form-control" style="padding:10px 12px;border-radius:8px;width:100%;">
              <option value="all">🌐 Hammaga</option>
              <option value="teachers">👨‍🏫 Faqat o'qituvchilarga</option>
              <option value="donors">⭐ Faqat donorlarga</option>
              <option value="students">🎓 Faqat o'quvchilarga</option>
            </select>
            @error('audience') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
          </div>
        </div>

        <div class="input-style-1 mb-20">
          <label>Xabar matni</label>
          <textarea
            name="message"
            rows="5"
            maxlength="4000"
            required
            class="form-control"
            style="padding:10px 12px;border-radius:8px;width:100%;resize:vertical;"
            placeholder="Elon matnini yozing..."
          >{{ old('message') }}</textarea>
          @error('message') <p class="text-danger" style="font-size:13px;">{{ $message }}</p> @enderror
        </div>
n        <div id="site-style-options" style="display:none;margin-bottom:20px;">
          <hr style="margin:0 0 16px 0;border-color:#e2e8f0;">
          <label style="font-size:13px;font-weight:600;margin-bottom:10px;display:block;">🎨 Banner uslubi (sayt uchun):</label>
          <div style="display:flex;gap:16px;flex-wrap:wrap;margin-bottom:16px;">
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="site_style" value="info" {{ old('site_style', 'info') === 'info' ? 'checked' : '' }} />
              <span style="font-size:13px;">🔵 Oddiy</span>
            </label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="site_style" value="warning" {{ old('site_style') === 'warning' ? 'checked' : '' }} />
              <span style="font-size:13px;">🟡 Ogohlantirish</span>
            </label>
            <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
              <input type="radio" name="site_style" value="urgent" {{ old('site_style') === 'urgent' ? 'checked' : '' }} />
              <span style="font-size:13px;">🔴 Shoshilinch</span>
            </label>
          </div>
          <div class="input-style-1 mb-12">
            <label style="font-size:12px;">Havola URL (ixtiyoriy)</label>
            <input type="url" name="link_url" value="{{ old('link_url') }}" placeholder="https://..."
                   style="padding:8px 12px;border-radius:8px;width:100%;" />
          </div>
          <div class="input-style-1 mb-0">
            <label style="font-size:12px;">Havola matni (ixtiyoriy)</label>
            <input type="text" name="link_label" value="{{ old('link_label') }}" placeholder="Batafsil"
                   style="padding:8px 12px;border-radius:8px;width:100%;" />
          </div>
        </div>

        <script>
          document.addEventListener('DOMContentLoaded', function() {
            var tgCb = document.getElementById('send_telegram_cb');
            var siteCb = document.getElementById('also_site_checkbox');
            var tgOpts = document.getElementById('telegram-options');
            var siteOpts = document.getElementById('site-style-options');
            function toggleAll() {
              tgOpts.style.display = tgCb && tgCb.checked ? 'block' : 'none';
              siteOpts.style.display = siteCb && siteCb.checked ? 'block' : 'none';
            }
            if (tgCb) tgCb.addEventListener('change', toggleAll);
            if (siteCb) siteCb.addEventListener('change', toggleAll);
            toggleAll();
          });
        </script>

        <button type="submit" class="main-btn primary-btn btn-hover" style="background: var(--primary); border-color: var(--primary); width:100%; display:flex; align-items:center; justify-content:center; gap:8px;">
          <i class="mdi mdi-send" style="font-size:16px;"></i>
          Yuborish
        </button>
      </form>

      <div style="margin-top:16px; padding-top:16px; border-top:1px solid var(--border);">
        <a href="{{ route('admin.settings.broadcast-history') }}" style="display:flex;align-items:center;gap:6px;font-size:13px;color:var(--primary);text-decoration:none;">
          <i class="mdi mdi-history" style="font-size:15px;"></i>
          E'lonlar tarixi
        </a>
      </div>
    </div>
  </div>
</div>
@endsection

@extends('admin.layouts.main')

@section('title', 'Telegram kanal | Admin Panel')

@push('admin_styles')
  <link rel="stylesheet" href="{{ app_public_asset('temp/css/admin-telegram-channel.css') }}?v={{ app_asset_version('temp/css/admin-telegram-channel.css') }}" />
@endpush

@section('content')
<section class="table-components tgc-page">
  <div class="container-fluid">
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="title"><h2>Telegram kanal</h2></div>
        </div>
        <div class="col-md-6">
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Telegram kanal</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    @foreach (['success' => 'success-alert', 'error' => 'danger-alert'] as $key => $class)
      @if (session($key))
        <div class="alert-box {{ $class }} mb-20"><div class="alert">{{ session($key) }}</div></div>
      @endif
    @endforeach
    @if ($errors->any())
      <div class="alert-box danger-alert mb-20"><div class="alert">@foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach</div></div>
    @endif

    @unless ($ready)
      <div class="alert-box danger-alert mb-20">
        <div class="alert">Bazani yangilash kerak: Admin panel → Sozlamalar → «Migratsiyalarni ishga tushirish».</div>
      </div>
    @endunless

    @unless ($botConfigured)
      <div class="alert-box danger-alert mb-20">
        <div class="alert">Bot tokeni sozlanmagan (TELEGRAM_BOT_TOKEN). Kanal integratsiyasi ishlamaydi.</div>
      </div>
    @endunless

    <div class="row">
      <div class="col-xl-5">
        {{-- Kanal holati --}}
        <div class="card-style mb-30">
          <h6 class="mb-15">Kanal</h6>

          @if ($linkedChatId)
            <div class="tgc-channel">
              <div class="tgc-channel__icon"><i class="lni lni-telegram-original"></i></div>
              <div>
                <strong>{{ $channelTitle ?? 'Nomsiz kanal' }}</strong>
                <div class="tgc-muted">
                  @if ($channelUsername)
                    <a href="https://t.me/{{ $channelUsername }}" target="_blank" rel="noopener">{{ "@".$channelUsername }}</a> · ochiq kanal
                  @else
                    Yopiq kanal · ID {{ $linkedChatId }}
                  @endif
                </div>
              </div>
              <span class="tgc-badge tgc-badge--ok">Ulangan</span>
            </div>

            @unless ($channelUsername)
              <p class="tgc-note">Yopiq kanalda 20 MB dan katta videolarni saytda ko'rsatib bo'lmaydi — ular uchun kanalni ochiq qilish yoki videoni kichikroq yuborish kerak.</p>
            @endunless

            <form action="{{ route('admin.telegram-channel.unlink') }}" method="POST" class="mt-15"
                  data-confirm="Kanalni saytdan uzasizmi? Yangi postlar saytga tushmaydi, mavjud yangiliklar qoladi."
                  data-confirm-title="Kanalni uzish" data-confirm-variant="danger" data-confirm-ok="Uzish">
              @csrf
              @method('DELETE')
              <button type="submit" class="tgc-link-btn tgc-link-btn--danger">Kanalni uzish</button>
            </form>
          @else
            @if ($pending)
              <div class="tgc-pending">
                <p class="mb-10"><strong>{{ $pending['title'] ?? 'Kanal' }}</strong>
                  @if ($pending['username']) ({{ "@".$pending['username'] }}) @endif
                  kanali botni admin qilgan va ulanishni kutyapti.</p>
                <form action="{{ route('admin.telegram-channel.accept-pending') }}" method="POST">
                  @csrf
                  <button type="submit" class="main-btn primary-btn btn-hover btn-sm">Shu kanalni ulash</button>
                </form>
              </div>
            @endif

            <form action="{{ route('admin.telegram-channel.link') }}" method="POST" class="tgc-form">
              @csrf
              <label class="form-label" for="tgc-channel">Kanal manzili</label>
              <div class="tgc-inline">
                <input id="tgc-channel" type="text" name="channel" class="form-control" placeholder="@kanal_nomi yoki https://t.me/kanal_nomi" value="{{ old('channel') }}" required>
                <button type="submit" class="main-btn primary-btn btn-hover">Ulash</button>
              </div>
              <p class="tgc-note">Avval botni kanalga <strong>admin</strong> qilib qo'shing. Yopiq kanalni bot kanalga qo'shilganda Telegram'dagi «Ulash» tugmasi orqali ulang.</p>
            </form>
          @endif
        </div>

        {{-- Webhook --}}
        <div class="card-style mb-30">
          <h6 class="mb-10">Bot ulanishi (webhook)</h6>
          @if ($webhook === null)
            <p class="tgc-muted mb-15">Webhook holatini olib bo'lmadi.</p>
          @elseif (! $webhook['ok'])
            <p class="tgc-warn mb-15">Webhook o'rnatilmagan — bot saytga xabar yubormaydi.</p>
          @elseif (! $webhook['channel_updates'])
            <p class="tgc-warn mb-15">Webhook eski sozlamada: <strong>kanal postlarini qabul qilmayapti</strong>. Pastdagi tugmani bir marta bosing.</p>
          @else
            <p class="tgc-ok mb-15"><i class="lni lni-checkmark-circle"></i> Bot kanal postlarini qabul qiladi.</p>
          @endif
          @if ($webhook && $webhook['error'])
            <p class="tgc-note">Telegram'dagi oxirgi xato: {{ $webhook['error'] }}</p>
          @endif
          <form action="{{ route('admin.telegram-channel.webhook') }}" method="POST">
            @csrf
            <button type="submit" class="main-btn light-btn btn-hover btn-sm">Webhookni yangilash</button>
          </form>
        </div>

        {{-- Sozlamalar --}}
        <div class="card-style mb-30">
          <h6 class="mb-15">Sozlamalar</h6>
          <form action="{{ route('admin.telegram-channel.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="enabled" value="0">
            <label class="tgc-check">
              <input type="checkbox" name="enabled" value="1" @checked($enabled)>
              <span><strong>Avtomatik import yoqilgan</strong><br><span class="tgc-muted">O'chirilsa, kanal postlari saytga tushmaydi (jurnalda qoladi).</span></span>
            </label>
            <input type="hidden" name="detect_calendar" value="0">
            <label class="tgc-check">
              <input type="checkbox" name="detect_calendar" value="1" @checked($detectCalendar)>
              <span><strong>Tadbirlarni taqvimga avtomatik ajratish</strong><br><span class="tgc-muted">Postda tadbir so'zi va kelajakdagi sana bo'lsa — taqvimga tushadi.</span></span>
            </label>
            <label class="form-label" for="tgc-category">Yangiliklar kategoriyasi</label>
            <select id="tgc-category" name="category_id" class="form-select">
              <option value="">🤖 Avtomatik — mavzuga qarab</option>
              @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected($categoryId === $category->id)>{{ $category->name }}</option>
              @endforeach
            </select>
            <p class="tgc-note mb-20">Avtomatik rejimda post mavzusi (sport, olimpiada, tadbir, e'lon, ta'lim...) yoki hashtagi bo'yicha mos kategoriya tanlanadi. Mosi bo'lmasa — yangi kategoriya yaratiladi. Aniq kategoriya tanlansa, barcha postlar o'shanga tushadi.</p>
            <button type="submit" class="main-btn primary-btn btn-hover w-100">Saqlash</button>
          </form>
        </div>

        {{-- Qo'llanma --}}
        <div class="card-style mb-30">
          <h6 class="mb-10">Kanalda qanday yozish kerak</h6>
          <ul class="tgc-help">
            <li><strong>Oddiy post</strong> → saytda yangilik bo'ladi. Birinchi qator — sarlavha.</li>
            <li><strong>Rasm, albom, video</strong> → yangilikka biriktiriladi (albom — bitta yangilik).</li>
            <li><code>#taqvim</code> yoki <code>#tadbir</code> → taqvimga tushadi. Sana yozing: <em>15-dekabr soat 10:00</em>.</li>
            <li>Hashtagsiz ham: tadbir so'zi + kelajakdagi sana bo'lsa (<em>"20-dekabr kuni ota-onalar yig'ilishi bo'lib o'tadi"</em>) — taqvimga.</li>
            <li><code>#yangilik</code> → har doim yangilik.</li>
            <li><code>#saytga_emas</code> → saytga chiqmaydi.</li>
            <li>Kanalda postni tahrirlasangiz — saytda ham yangilanadi.</li>
          </ul>
        </div>
      </div>

      {{-- Jurnal --}}
      <div class="col-xl-7">
        <div class="card-style mb-30">
          <div class="tgc-log-head">
            <h6>Import jurnali</h6>
            <div class="tgc-filters">
              @foreach (['' => 'Hammasi', 'imported' => 'Qo‘shilgan', 'skipped' => 'O‘tkazilgan', 'failed' => 'Xato', 'awaiting_link' => 'Kutmoqda', 'awaiting_approval' => 'Tasdiq kutmoqda'] as $value => $label)
                <a href="{{ route('admin.telegram-channel.index', array_filter(['status' => $value])) }}" class="tgc-chip {{ $filter === $value ? 'is-active' : '' }}">
                  {{ $label }}@if ($value !== '' && ($counts[$value] ?? 0) > 0) <span>{{ $counts[$value] }}</span>@endif
                </a>
              @endforeach
            </div>
          </div>

          @if (! $records || $records->isEmpty())
            <p class="tgc-muted">Hali kanal postlari kelmagan. Kanalga post qo'ying — u shu yerda paydo bo'ladi.</p>
          @else
            <div class="tgc-log">
              @foreach ($records as $record)
                <div class="tgc-row tgc-row--{{ $record->status }}">
                  <div class="tgc-row__main">
                    <div class="tgc-row__meta">
                      <span class="tgc-badge tgc-badge--{{ $record->status }}">
                        {{ ['imported' => 'Qo‘shildi', 'skipped' => 'O‘tkazildi', 'failed' => 'Xato', 'awaiting_link' => 'Ulanishni kutmoqda', 'awaiting_approval' => 'Tasdiq kutmoqda'][$record->status] ?? $record->status }}
                      </span>
                      @if ($record->kind === 'calendar') <span class="tgc-kind"><i class="lni lni-calendar"></i> Taqvim</span>
                      @elseif ($record->kind === 'news') <span class="tgc-kind"><i class="lni lni-files"></i> Yangilik</span> @endif
                      @if ($record->media_group_id) <span class="tgc-kind"><i class="lni lni-gallery"></i> Albom</span> @endif
                      <span class="tgc-muted">#{{ $record->message_id }} · {{ $record->posted_at?->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span>
                    </div>
                    <div class="tgc-row__text">{{ \Illuminate\Support\Str::limit($record->text ?: '(matnsiz media)', 160) }}</div>
                    @if ($record->post)
                      <a href="{{ route('post.show', $record->post) }}" target="_blank" class="tgc-target">→ {{ $record->post->title }}</a>
                      @if ($record->post->category)
                        <span class="tgc-category"><i class="lni lni-tag"></i> {{ $record->post->category->name }}</span>
                      @endif
                    @elseif ($record->calendarEvent)
                      <a href="{{ route('calendar-events.edit', $record->calendarEvent) }}" class="tgc-target">→ Taqvim: {{ $record->calendarEvent->title }} ({{ $record->calendarEvent->event_date?->format('d.m.Y') }})</a>
                    @endif
                    @if ($record->error)
                      <div class="tgc-row__error">{{ $record->error }}</div>
                    @endif
                  </div>

                  @if ($linkedChatId === $record->chat_id && $record->status !== 'awaiting_link')
                    <div class="tgc-row__actions">
                      @if ($record->kind !== 'news' || $record->status !== 'imported')
                        <form action="{{ route('admin.telegram-channel.reimport', $record) }}" method="POST">@csrf<input type="hidden" name="kind" value="news"><button class="tgc-link-btn" type="submit">Yangilik qilish</button></form>
                      @endif
                      @if ($record->kind !== 'calendar' || $record->status !== 'imported')
                        <form action="{{ route('admin.telegram-channel.reimport', $record) }}" method="POST">@csrf<input type="hidden" name="kind" value="calendar"><button class="tgc-link-btn" type="submit">Taqvimga</button></form>
                      @endif
                      @if ($record->status === 'imported')
                        <form action="{{ route('admin.telegram-channel.remove', $record) }}" method="POST"
                              data-confirm="Bu post saytdan olib tashlansinmi? Telegram kanalda qoladi." data-confirm-title="Saytdan olish" data-confirm-variant="danger" data-confirm-ok="Olib tashlash">
                          @csrf @method('DELETE')<button class="tgc-link-btn tgc-link-btn--danger" type="submit">Saytdan olish</button>
                        </form>
                      @endif
                    </div>
                  @endif
                </div>
              @endforeach
            </div>
            <div class="mt-20">{{ $records->links() }}</div>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

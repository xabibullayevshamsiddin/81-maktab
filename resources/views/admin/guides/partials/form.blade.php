@php
  $audienceLabels = ['student' => "O'quvchi", 'teacher' => "O'qituvchi", 'parent' => 'Ota-ona', 'staff' => 'Xodimlar (admin, muharrir)'];
  $currentSource = old('video_source', $guide->video_source ?: ($guide->exists ? 'none' : 'url'));
  $selectedAudiences = (array) old('audiences', $guide->audiences ?? []);
  $maxBytes = $maxVideoMb * 1024 * 1024;
@endphp

@if ($errors->any())
  <div class="alert-box danger-alert mb-20">
    <div class="alert">
      <ul class="mb-0 ps-3">
        @foreach ($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  </div>
@endif

@if (session('error'))
  <div class="alert-box danger-alert mb-20"><div class="alert">{{ session('error') }}</div></div>
@endif

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" class="ga-form" id="guide-form" data-max-bytes="{{ $maxBytes }}" data-max-mb="{{ $maxVideoMb }}">
  @csrf
  @if ($guide->exists)
    @method('PUT')
  @endif

  <div class="row">
    <div class="col-xl-8">
      <div class="card-style mb-30">
        <div class="mb-3">
          <label class="form-label" for="g-title">Sarlavha <span class="text-danger">*</span></label>
          <input type="text" id="g-title" name="title" class="form-control" value="{{ old('title', $guide->title) }}" maxlength="200" required placeholder="Masalan: Saytda qanday ro'yxatdan o'tiladi">
        </div>

        <div class="mb-3">
          <label class="form-label" for="g-summary">Qisqa tavsif <span class="text-danger">*</span></label>
          <textarea id="g-summary" name="summary" class="form-control" rows="2" maxlength="500" required placeholder="1–2 jumla: bu videoda nimani o'rganadi?">{{ old('summary', $guide->summary) }}</textarea>
        </div>

        <div class="mb-3">
          <label class="form-label" for="g-body">Matnli izoh yoki qadamlar</label>
          <textarea id="g-body" name="body" class="form-control ga-mono" rows="9" maxlength="20000" placeholder="1. Yuqoridagi «Ro'yxatdan o'tish» tugmasini bosing&#10;2. Telefon raqamingizni kiriting&#10;3. Telegram botdan kelgan kodni yozing&#10;&#10;- ro'yxat uchun chiziqcha&#10;**qalin matn**">{{ old('body', $guide->body) }}</textarea>
          <small class="text-muted">«1.» bilan boshlangan qatorlar — raqamli qadamlar, «-» — ro'yxat, bo'sh qator — yangi xatboshi, **qalin**. Havolalar avtomatik bosiladigan bo'ladi.</small>
        </div>
      </div>

      <div class="card-style mb-30">
        <h6 class="mb-3">Video</h6>

        <div class="ga-source" role="radiogroup" aria-label="Video manbai">
          <label class="ga-source__opt">
            <input type="radio" name="video_source" value="url" @checked($currentSource === 'url')>
            <span><i class="fa-brands fa-youtube"></i> Havola <small>YouTube / Telegram</small></span>
          </label>
          <label class="ga-source__opt">
            <input type="radio" name="video_source" value="file" @checked($currentSource === 'file')>
            <span><i class="fa-solid fa-upload"></i> Fayl yuklash <small>MP4 / WebM, {{ $maxVideoMb }} MB gacha</small></span>
          </label>
          <label class="ga-source__opt">
            <input type="radio" name="video_source" value="none" @checked($currentSource === 'none')>
            <span><i class="fa-regular fa-file-lines"></i> Videosiz <small>faqat matn</small></span>
          </label>
        </div>

        <div class="ga-source__panel" data-source-panel="url">
          <label class="form-label" for="g-url">Video havolasi</label>
          <input type="text" id="g-url" name="video_url" class="form-control" value="{{ old('video_url', $guide->video_url) }}" maxlength="500" placeholder="https://www.youtube.com/watch?v=...  yoki  https://t.me/kanal/123">
          <small class="text-muted">YouTube (oddiy, Shorts), ommaviy Telegram kanal posti, Instagram yoki TikTok havolasi saytning o'zida ijro etiladi. Boshqa havolalar «Videoni ochish» tugmasi bo'lib chiqadi.</small>
        </div>

        <div class="ga-source__panel" data-source-panel="file">
          @if ($guide->video_source === 'file' && filled($guide->video_path))
            <div class="ga-current-file">
              <i class="fa-solid fa-film"></i>
              <a href="{{ app_storage_asset($guide->video_path) }}" target="_blank" rel="noopener">{{ basename($guide->video_path) }}</a>
              <label class="ms-auto"><input type="checkbox" name="remove_video_file" value="1"> O'chirish</label>
            </div>
          @endif
          <label class="form-label" for="g-file">{{ $guide->video_path ? 'Yangi video fayl (almashtirish uchun)' : 'Video fayl' }}</label>
          <input type="file" id="g-file" name="video_file" class="form-control" accept="video/mp4,video/webm">
          <p class="ga-file-error" id="g-file-error" hidden></p>
          <small class="text-muted">
            Maksimal hajm: <strong>{{ $maxVideoMb }} MB</strong> (hosting cheklovi). Undan katta videoni YouTube'ga (ro'yxatsiz — «Unlisted» rejimida) yoki maktab Telegram kanaliga joylab, «Havola» usulini tanlang.
          </small>
        </div>

        <div class="row mt-3">
          <div class="col-md-4 mb-3">
            <label class="form-label" for="g-duration">Davomiyligi</label>
            <input type="text" id="g-duration" name="duration" class="form-control" value="{{ old('duration', $guide->duration_seconds ? \App\Support\GuideChapters::formatTime($guide->duration_seconds) : '') }}" maxlength="12" placeholder="3:45">
          </div>
          <div class="col-md-8 mb-3">
            <label class="form-label" for="g-chapters">Video boblari (vaqt belgilari)</label>
            <textarea id="g-chapters" name="chapters_text" class="form-control ga-mono" rows="4" maxlength="4000" placeholder="0:00 Kirish&#10;0:35 Ro'yxatdan o'tish formasi&#10;1:40 Kodni tasdiqlash">{{ old('chapters_text', \App\Support\GuideChapters::toText($guide->chapters)) }}</textarea>
            <small class="text-muted">Har qatorda: vaqt va nomi. Saytda bobni bosganda video shu joydan boshlanadi (fayl va YouTube uchun).</small>
          </div>
        </div>
      </div>
    </div>

    <div class="col-xl-4">
      <div class="card-style mb-30">
        <h6 class="mb-3">Nashr</h6>
        <div class="form-check form-switch mb-3">
          <input type="hidden" name="is_published" value="0">
          <input class="form-check-input" type="checkbox" role="switch" id="g-published" name="is_published" value="1" @checked(old('is_published', $guide->is_published))>
          <label class="form-check-label" for="g-published">Saytda ko'rsatish (nashr qilingan)</label>
        </div>
        <p class="ga-meta">O'chirilgan bo'lsa — qoralama: faqat adminlar oldindan ko'ra oladi.</p>

        <div class="mb-3">
          <label class="form-label" for="g-order">Tartib raqami</label>
          <input type="number" id="g-order" name="sort_order" class="form-control" value="{{ old('sort_order', $guide->sort_order) }}" min="0" max="100000">
          <small class="text-muted">Bo'lim ichida kichik raqam yuqorida turadi.</small>
        </div>

        <div class="d-flex flex-wrap gap-2">
          <button type="submit" class="main-btn primary-btn btn-hover" id="guide-submit">
            <i class="lni lni-save me-1"></i> Saqlash
          </button>
          <a href="{{ route('admin.guides.index') }}" class="main-btn light-btn btn-hover">Bekor qilish</a>
        </div>
        <p class="ga-upload-note" id="guide-upload-note" hidden>Video yuklanmoqda — sahifani yopmang…</p>
      </div>

      <div class="card-style mb-30">
        <h6 class="mb-3">Bo'lim va auditoriya</h6>
        <div class="mb-3">
          <label class="form-label" for="g-category">Bo'lim</label>
          <select id="g-category" name="guide_category_id" class="form-select">
            <option value="">— Bo'limsiz —</option>
            @foreach ($categories as $cat)
              <option value="{{ $cat->id }}" @selected((string) old('guide_category_id', $guide->guide_category_id) === (string) $cat->id)>{{ $cat->name }}</option>
            @endforeach
          </select>
          @if ($categories->isEmpty())
            <small class="text-muted">Bo'limlarni <a href="{{ route('admin.guides.index') }}">qo'llanmalar ro'yxati</a> sahifasida qo'shing.</small>
          @endif
        </div>

        <label class="form-label d-block">Kim uchun</label>
        @foreach ($audienceLabels as $key => $label)
          <div class="form-check">
            <input class="form-check-input" type="checkbox" name="audiences[]" value="{{ $key }}" id="g-aud-{{ $key }}" @checked(in_array($key, $selectedAudiences, true))>
            <label class="form-check-label" for="g-aud-{{ $key }}">{{ $label }}</label>
          </div>
        @endforeach
        <small class="text-muted">Hech biri belgilanmasa — hamma uchun.</small>
      </div>

      <div class="card-style mb-30">
        <h6 class="mb-3">Muqova rasmi</h6>
        @if ($guide->cover_image)
          <img src="{{ app_storage_asset($guide->cover_image) }}" alt="" class="ga-cover-preview">
          <label class="d-block mb-2"><input type="checkbox" name="remove_cover" value="1"> Rasmni o'chirish</label>
        @endif
        <input type="file" name="cover_image" class="form-control" accept="image/jpeg,image/png,image/webp">
        <small class="text-muted">Ixtiyoriy. 4:3 (1200×900) ga avtomatik moslanadi, 5 MB gacha. Bo'lmasa YouTube videosining rasmi ishlatiladi.</small>
      </div>
    </div>
  </div>
</form>

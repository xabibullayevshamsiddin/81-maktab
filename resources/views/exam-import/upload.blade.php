{{--
  Fayldan savol import qilish — yuklash formasi (o'qituvchi va admin uchun umumiy).
  Kerakli o'zgaruvchilar: $exam, $drafts, $routes, $aiAvailable, $visionAvailable
--}}
@php
  $maxMb = (int) round((int) config('exam_import.max_kb', 15360) / 1024);
  $maxFiles = (int) config('exam_import.max_files', 10);
@endphp

<div class="exam-import" data-exam-import-upload>
  <div class="exam-import__head">
    <div>
      <h1 class="exam-import__title">Fayldan savollarni import qilish</h1>
      <p class="exam-import__lead">
        <strong>{{ $exam->title }}</strong> — test faylini yuklang. Sayt savollar va javob variantlarini o‘zi ajratadi,
        jadvallar va formulalarni saqlaydi. Siz faqat to‘g‘ri javoblarni belgilaysiz, kerak bo‘lsa rasm va ballarni qo‘yasiz.
      </p>
    </div>
    <div class="exam-import__actions">
      <a href="{{ route($routes['questions'], $exam) }}" class="btn btn-outline btn-sm">
        <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Savollar ro‘yxatiga
      </a>
    </div>
  </div>

  @if ($errors->any())
    <div class="ei-alert ei-alert--danger" role="alert">
      <strong>Fayl qabul qilinmadi:</strong>
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="ei-card">
    <form method="POST" action="{{ route($routes['store'], $exam) }}" enctype="multipart/form-data" data-ei-upload-form>
      @csrf

      <label class="ei-dropzone" data-ei-dropzone>
        <span class="ei-dropzone__icon" aria-hidden="true"><i class="fa-solid fa-file-arrow-up"></i></span>
        <span class="ei-dropzone__title">Faylni shu yerga tashlang yoki tanlang</span>
        <span class="ei-muted">
          PDF, Word (DOCX), TXT yoki rasm/skan (JPG, PNG, WEBP). Har biri {{ $maxMb }} MB gacha, bir martada {{ $maxFiles }} tagacha.
        </span>
        <input type="file" name="files[]" multiple required
               accept=".pdf,.docx,.txt,.jpg,.jpeg,.png,.webp,application/pdf,application/vnd.openxmlformats-officedocument.wordprocessingml.document,text/plain,image/jpeg,image/png,image/webp"
               data-ei-file-input>
      </label>
      <ul class="ei-file-list" data-ei-file-list hidden></ul>

      <ul class="ei-formats" aria-label="Imkoniyatlar">
        <li class="ei-chip"><i class="fa-solid fa-table" aria-hidden="true"></i> Jadvallar jadval bo‘lib qoladi</li>
        <li class="ei-chip"><i class="fa-solid fa-square-root-variable" aria-hidden="true"></i> Formulalar va kursiv saqlanadi</li>
        <li class="ei-chip"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> 1–7-variantlar alohida</li>
        <li class="ei-chip"><i class="fa-solid fa-key" aria-hidden="true"></i> Javoblar kaliti avtomatik topiladi</li>
        <li class="ei-chip"><i class="fa-solid fa-clone" aria-hidden="true"></i> Takroriy savollar aniqlanadi</li>
      </ul>

      <div class="ei-grid ei-mt-16">
        <label class="ei-check">
          <input type="checkbox" name="use_ai" value="1" {{ $aiAvailable ? 'checked' : 'disabled' }}>
          <span>
            <strong>AI yordamida tahlil qilish</strong>
            <span class="ei-muted">
              @if ($aiAvailable)
                Murakkab jadvallar, formulalar va skanlar aniqroq ajratiladi; AI har bir savolga javob taklifini ham beradi.
                AI ishlamasa, oddiy tahlil avtomatik ishlaydi.
              @else
                AI kaliti sozlanmagan — oddiy matn tahlili ishlatiladi (matnli PDF, DOCX, TXT uchun).
              @endif
            </span>
          </span>
        </label>
        <div class="ei-check">
          <i class="fa-solid fa-shield-halved ei-mt-4" aria-hidden="true"></i>
          <span>
            <strong>Maxfiylik</strong>
            <span class="ei-muted">
              AI’ga faqat fayl mazmuni yuboriladi: email, telefon va uzun ID raqamlar olib tashlanadi, sizning ma’lumotlaringiz yuborilmaydi.
              @if ($visionAvailable)
                Skan va rasmlar o‘qilishi uchun faylning o‘zi yuboriladi.
              @endif
              Asl fayl saytda saqlanmaydi.
            </span>
          </span>
        </div>
      </div>

      <p class="ei-muted ei-mt-12">
        Bir nechta fayl tanlasangiz (masalan, <em>1-variant.pdf … 7-variant.pdf</em>), har biri alohida variant bo‘ladi.
        Imtihonni boshlagan har bir o‘quvchiga variantlardan biri tushadi, javoblar esa aralashtirib ko‘rsatiladi.
      </p>

      <div class="exam-import__actions ei-mt-16">
        <button type="submit" class="btn btn-primary" data-ei-submit>
          <i class="fa-solid fa-wand-magic-sparkles" aria-hidden="true"></i> Tahlil qilish
        </button>
      </div>
      <div class="ei-loading" data-ei-loading role="status" aria-live="polite">
        <span class="ei-spinner" aria-hidden="true"></span>
        Fayl tahlil qilinmoqda — bu bir daqiqagacha davom etishi mumkin. Sahifani yopmang.
      </div>
    </form>
  </div>

  @if ($drafts->isNotEmpty())
    <div class="ei-card">
      <h2 class="ei-card__title">Tugallanmagan importlar</h2>
      <ul class="ei-drafts">
        @foreach ($drafts as $draft)
          <li>
            <span>
              <strong>{{ $draft->source_name }}</strong>
              <span class="ei-muted"> · {{ $draft->questionCount() }} ta savol · {{ $draft->created_at?->timezone(config('app.timezone'))->format('d.m.Y H:i') }}</span>
            </span>
            <span class="exam-import__actions">
              <a href="{{ route($routes['show'], [$exam, $draft]) }}" class="btn btn-sm btn-primary">Davom ettirish</a>
              <form method="POST" action="{{ route($routes['destroy'], [$exam, $draft]) }}" data-confirm="Import qoralamasini o‘chirasizmi?" data-confirm-variant="danger" data-confirm-ok="O‘chirish">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-danger">O‘chirish</button>
              </form>
            </span>
          </li>
        @endforeach
      </ul>
    </div>
  @endif
</div>

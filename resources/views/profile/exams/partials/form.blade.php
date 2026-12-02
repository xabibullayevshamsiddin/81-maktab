@php
  $selectedAllowedGrades = normalize_school_grade_list(old('allowed_grades', isset($exam) ? $exam->allowedGradeItems() : []));
@endphp

<div class="exam-form-section">
  <h6 class="exam-form-section-title">Asosiy reja</h6>
  <div class="exam-field">
    <label for="exam-title">Nomi</label>
    <input id="exam-title" type="text" name="title" value="{{ old('title', $exam->title ?? '') }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-required-q">Reja: jami savollar soni (2-bosqichda shuncha savol qo'shiladi)</label>
    <input id="exam-required-q" type="number" min="1" max="500" name="required_questions" value="{{ old('required_questions', $exam->required_questions ?? 10) }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-total-pts">Umumiy ball (maksimal - savollar ballari yig'indisi shu songa teng bo'lishi kerak)</label>
    <input id="exam-total-pts" type="number" min="1" max="10000" name="total_points" value="{{ old('total_points', $exam->total_points ?? 100) }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-pass-pts">O'tish uchun minimal ball</label>
    <input id="exam-pass-pts" type="number" min="1" max="10000" name="passing_points" value="{{ old('passing_points', isset($exam) ? ($exam->passing_points ?? max(1, (int) floor($exam->total_points / 2))) : max(1, (int) floor((int) old('total_points', 100) / 2))) }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-duration">Davomiyligi (daqiqa)</label>
    <input id="exam-duration" type="number" min="1" name="duration_minutes" value="{{ old('duration_minutes', $exam->duration_minutes ?? 60) }}" required>
  </div>

  <div class="exam-field">
    <label for="exam-max-participants">Maksimal ishtirokchilar soni</label>
    <input id="exam-max-participants" type="number" min="0" max="100000" name="max_participants" value="{{ old('max_participants', $exam->max_participants ?? '') }}" placeholder="0 yoki bo'sh = cheksiz">
    <p class="exam-form-hint u-mt-4 u-mb-0 u-fs-12 u-text-muted">
      Belgilangan son topshirilgandan keyin imtihon boshqa ishtirokchilar uchun yopiladi. 0 yoki bo'sh qoldirsangiz — cheksiz.
    </p>
    @if ($errors->has('max_participants'))
      <p class="exam-form-error">{{ $errors->first('max_participants') }}</p>
    @endif
  </div>
</div>

<div class="exam-form-section exam-form-section--schedule">
  <div class="exam-schedule-head">
    <span class="exam-schedule-icon" aria-hidden="true"><i class="fa-regular fa-calendar-days"></i></span>
    <div>
      <h6 class="exam-form-section-title exam-form-section-title--schedule">Boshlash sanasi va vaqti (reja)</h6>
      <p class="exam-form-hint">Qachon va qaysi vaqtdan boshlab o'quvchilar imtihonni boshlashi mumkinligi. Tanlangan vaqtdan boshlab ruxsat beriladi.</p>
    </div>
  </div>
  @include('exams.partials.available-from-picker', ['exam' => $exam ?? null])
</div>

<div class="exam-form-section exam-grade-field">
  <h6 class="exam-form-section-title">Ruxsat etilgan sinflar</h6>
  <p class="exam-form-hint exam-grade-help">
    Faqat tanlangan sinflar topshira oladi. Hech narsa tanlanmasa, imtihon barcha sinflar uchun ochiq bo'ladi.
  </p>
  @include('partials.school-grade-matrix', ['selected' => $selectedAllowedGrades])
  @if ($errors->has('allowed_grades') || $errors->has('allowed_grades.*'))
    <p class="exam-form-error">{{ $errors->first('allowed_grades') ?: $errors->first('allowed_grades.*') }}</p>
  @endif
</div>

<div class="exam-form-section u-mt-24">
  <h6 class="exam-form-section-title u-items-center u-gap-8" style="display:flex;">
    <i class="fa-solid fa-chalkboard-user u-text-primary"></i>
    O'qituvchilar uchun ruxsat
  </h6>
  <p class="exam-form-hint u-mb-16">
    Agar belgilansa, maktab o'qituvchilari (shu jumladan siz ham) bu imtihonni topshirish imkoniyatiga ega bo'ladilar.
  </p>
  <label class="cursor-pointer u-items-start u-gap-12 u-w-full" style="display:flex; user-select:none; padding:1rem; border-radius:10px; border:1.5px solid var(--border); background:var(--surface); box-sizing:border-box;">
    <input class="u-pointer u-shrink-0"
      type="checkbox"
      name="allowed_grades[]"
      value="TEACHER"
      {{ in_array('TEACHER', $selectedAllowedGrades, true) ? 'checked' : '' }}
      style="width:1.3rem; height:1.3rem; accent-color:var(--primary); margin-top:2px;"
    >
    <span class="u-flex-1" style="min-width:0;">
      <strong class="u-text-body u-mb-4" style="display:block;">O'qituvchilar ham imtihonni topshirishi mumkin</strong>
      <span class="u-text-muted u-lh-normal" style="font-size:0.85rem; display:block;">
        O'qituvchi akkauntlari orqali imtihon boshlash va topshirishga ruxsat beriladi
      </span>
    </span>
  </label>
</div>

<div class="exam-form-section u-mt-24">
  <h6 class="exam-form-section-title u-items-center u-gap-8" style="display:flex;">
    <i class="fa-solid fa-shield-halved u-text-primary"></i>
    Xavfsizlik rejimi
  </h6>
  <p class="exam-form-hint u-mb-16">
    Yoqilsa — o'quvchi imtihon boshlagan zahoti to'liq ekran (fullscreen) rejimi yonadi, sahifadan chiqsa yoki skrinshot olsa ogohlantirish keladi va qoidabuzarlik hisoblanadi. O'chirilsa — hech qanday cheklov bo'lmaydi, imtihon oddiy rejimda o'tadi.
  </p>
  <label class="cursor-pointer u-items-start u-gap-12 u-w-full" style="display:flex; user-select:none; padding:1rem; border-radius:10px; border:1.5px solid var(--border); background:var(--surface); box-sizing:border-box;">
    <input
      type="checkbox"
      name="security_enabled"
      value="1"
      id="exam-security-enabled"
      {{ old('security_enabled', isset($exam) ? ($exam->security_enabled ?? true) : true) ? 'checked' : '' }}
      style="width:1.3rem;height:1.3rem;cursor:pointer;accent-color:var(--primary);flex-shrink:0;margin-top:2px;"
    >
    <span class="u-flex-1" style="min-width:0;">
      <strong class="u-text-body u-mb-4" style="display:block;">Xavfsizlik himoyasini yoqish</strong>
      <span class="u-text-muted u-lh-normal" style="font-size:0.85rem; display:block;">
        Fullscreen, tab o'zgartirish va skrinshot ogohlantirishlari faollashtiriladi
      </span>
    </span>
  </label>
</div>


@if(isset($exam))
  <p class="exam-form-hint mb-20">
    Savollar: <strong>{{ $exam->questions_count }}</strong> / {{ $exam->required_questions }} -
    @if($exam->is_active)
      <span class="u-text-success u-fw-600">Faol (foydalanuvchilar ko'ra oladi)</span>
    @else
      <span class="u-fw-600" style="color:var(--amber-600);">Tayyorlanmoqda (savollar to'liq emas)</span>
    @endif
    <br>
    Ruxsat etilgan sinflar: <strong>{{ $exam->allowedGradesLabel() }}</strong>
    <br>
    Boshlash (reja): <strong>{{ $exam->availableFromLabel() ?? 'cheklov yo\'q' }}</strong>
    @if($exam->hasParticipantLimit())
      <br>
      Ishtirokchilar: <strong>{{ $exam->participantLimitLabel() }}</strong>
      @if($exam->isParticipantLimitReached())
        <span class="u-text-danger u-fw-600">(limit to'ldi!)</span>
      @endif
    @endif
  </p>
@else
  <p class="exam-form-hint mb-20">
    1-bosqich: reja saqlangach avtomatik savollar sahifasiga o'tadi. Barcha savollar qo'shilguncha imtihon <strong>faol bo'lmaydi</strong>.
  </p>
@endif

<button type="submit" class="btn btn-primary">Saqlash</button>

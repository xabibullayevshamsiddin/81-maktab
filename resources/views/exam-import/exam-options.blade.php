{{--
  Imtihon formasidagi qo'shimcha bo'lim: aralashtirish sozlamalari va (yangi imtihonda) fayldan import.
  $exam — tahrirlashda Exam, yaratishda null.
--}}
@php
  $shuffleQuestions = old('shuffle_questions', isset($exam) ? (int) ($exam->shuffle_questions ?? true) : 1);
  $shuffleOptions = old('shuffle_options', isset($exam) ? (int) ($exam->shuffle_options ?? true) : 1);
@endphp

<div class="exam-form-section ei-exam-options">
  <h6 class="exam-form-section-title">Variantlar va aralashtirish</h6>
  <p class="exam-form-hint">
    Imtihonda bir nechta variant bo‘lsa (masalan, CHSB 1–7-variantlar), har bir o‘quvchiga ulardan biri teng taqsimlab beriladi.
  </p>
  <div class="ei-grid">
    <label class="ei-check">
      <input type="hidden" name="shuffle_questions" value="0">
      <input type="checkbox" name="shuffle_questions" value="1" {{ (int) $shuffleQuestions ? 'checked' : '' }}>
      <span>
        <strong>Savollar tartibini aralashtirish</strong>
        <span class="ei-muted">Matnga bog‘liq ketma-ket savollar bo‘lsa, o‘chirib qo‘ying.</span>
      </span>
    </label>
    <label class="ei-check">
      <input type="hidden" name="shuffle_options" value="0">
      <input type="checkbox" name="shuffle_options" value="1" {{ (int) $shuffleOptions ? 'checked' : '' }}>
      <span>
        <strong>Javob variantlarini aralashtirish</strong>
        <span class="ei-muted">Har bir o‘quvchiga A–D tartibi boshqacha ko‘rinadi; baholash to‘g‘ri ishlaydi.</span>
      </span>
    </label>
  </div>
</div>

@if (! isset($exam))
  <div class="exam-form-section ei-exam-options">
    <h6 class="exam-form-section-title">Savollarni fayldan olish (ixtiyoriy)</h6>
    <p class="exam-form-hint">
      Test faylini (PDF, Word, TXT yoki rasm) shu yerda tanlasangiz, saqlagandan keyin savollar avtomatik ajratiladi va
      tekshirish sahifasi ochiladi. Bir nechta fayl — bir nechta variant.
    </p>
    <input type="file" name="import_files[]" multiple
           accept=".pdf,.docx,.txt,.jpg,.jpeg,.png,.webp">
    @if ($errors->has('import_files') || $errors->has('import_files.*'))
      <p class="exam-form-error">{{ $errors->first('import_files') ?: $errors->first('import_files.*') }}</p>
    @endif
  </div>
@endif

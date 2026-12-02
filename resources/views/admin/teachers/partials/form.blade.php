<div class="table-responsive teacher-admin-main-grid mb-25">
  <table class="table table-bordered align-middle">
    <thead>
      <tr>
        <th><h6 class="mb-0">F.I.Sh</h6></th>
        <th><h6 class="mb-0">Lavozim</h6></th>
        <th style="min-width:110px;"><h6 class="mb-0">Staj (yil)</h6></th>
        <th><h6 class="mb-0">Toifa</h6></th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td class="min-width">
          <div class="input-style-1 mb-0">
            <input type="text" name="full_name" value="{{ old('full_name', $teacher?->full_name) }}" required aria-label="F.I.Sh" placeholder="Familiya Ism Sharif" class="@error('full_name') is-invalid @enderror">
            @error('full_name') <small class="text-danger">{{ $message }}</small> @enderror
          </div>
        </td>
        <td>
          <div class="input-style-1 mb-0">
            <input type="text" name="lavozim" value="{{ old('lavozim', $teacher?->lavozim) }}" aria-label="Lavozim" placeholder="Masalan: O'qituvchi" class="@error('lavozim') is-invalid @enderror">
            @error('lavozim') <small class="text-danger">{{ $message }}</small> @enderror
          </div>
        </td>
        <td>
          <div class="input-style-1 mb-0">
            <input type="number" min="0" max="60" name="experience_years" value="{{ old('experience_years', $teacher?->experience_years ?? 0) }}" required aria-label="Staj, yil" class="@error('experience_years') is-invalid @enderror">
            @error('experience_years') <small class="text-danger">{{ $message }}</small> @enderror
          </div>
        </td>
        <td>
          <div class="input-style-1 mb-0">
            <input type="text" name="toifa" value="{{ old('toifa', $teacher?->toifa) }}" aria-label="Toifa" placeholder="Masalan: Oliy toifa" class="@error('toifa') is-invalid @enderror">
            @error('toifa') <small class="text-danger">{{ $message }}</small> @enderror
          </div>
        </td>
      </tr>
    </tbody>
  </table>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="input-style-1">
      <label>Lavozim (EN, ixtiyoriy)</label>
      <input type="text" name="lavozim_en" value="{{ old('lavozim_en', $teacher?->lavozim_en) }}" class="@error('lavozim_en') is-invalid @enderror">
      @error('lavozim_en') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>
  <div class="col-md-6">
    <div class="input-style-1">
      <label>Toifa (EN, ixtiyoriy)</label>
      <input type="text" name="toifa_en" value="{{ old('toifa_en', $teacher?->toifa_en) }}" class="@error('toifa_en') is-invalid @enderror">
      @error('toifa_en') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
  </div>
</div>

<div class="input-style-1">
  <label>Fan yo'nalishi <span class="text-muted" style="font-weight:400;">- ixtiyoriy</span></label>
  <input type="text" name="subject" value="{{ old('subject', $teacher?->subject) }}" placeholder="Masalan: Matematika" autocomplete="off" class="@error('subject') is-invalid @enderror">
  @error('subject') <small class="text-danger">{{ $message }}</small> @enderror
  <small style="color:var(--gray-500);display:block;margin-top:6px;">Bo'sh qoldirsangiz, saytda fan nomi boshqa maydonlar orqali ko'rsatiladi yoki umuman ko'rsatilmaydi.</small>
</div>

<div class="input-style-1">
  <label>Fan yo'nalishi (EN, ixtiyoriy)</label>
  <input type="text" name="subject_en" value="{{ old('subject_en', $teacher?->subject_en) }}" class="@error('subject_en') is-invalid @enderror">
  @error('subject_en') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="input-style-1">
  <label>Sinflar <span class="text-muted" style="font-weight:400;">- ixtiyoriy</span></label>
  <input type="text" name="grades" value="{{ old('grades', $teacher?->grades) }}" placeholder="Masalan: 7-11-sinflar" autocomplete="off" class="@error('grades') is-invalid @enderror">
  <small style="color:var(--gray-500);display:block;margin-top:6px;">Bo'sh qoldirsangiz, saytda "barcha sinflar" deb ko'rinadi.</small>
  @error('grades') <small class="text-danger">{{ $message }}</small> @enderror
</div>

<div class="admin-teacher-achievements-wrap">
  <p class="admin-teacher-achievements-hint mb-15">
    <i class="fa-solid fa-trophy" style="color:var(--amber-600);"></i>
    Yutuqlar va mukofotlar - <strong>majburiy emas</strong>. Qo'shsangiz, saytda alohida ajralib turadigan blokda ko'rinadi.
  </p>
  <div class="input-style-1 mb-0">
    <label>Yutuqlar va mukofotlar</label>
    <textarea name="achievements" rows="4" placeholder="Har bir qatorga bitta yutuq yozing" class="@error('achievements') is-invalid @enderror">{{ old('achievements', $teacher?->achievements) }}</textarea>
    @error('achievements') <small class="text-danger">{{ $message }}</small> @enderror
  </div>
  <div class="input-style-1 mb-0">
    <label>Yutuqlar va mukofotlar (EN, ixtiyoriy)</label>
    <textarea name="achievements_en" rows="4" class="@error('achievements_en') is-invalid @enderror">{{ old('achievements_en', $teacher?->achievements_en) }}</textarea>
    @error('achievements_en') <small class="text-danger">{{ $message }}</small> @enderror
  </div>
</div>

<div class="input-style-1">
  <label>Rasm <span class="text-muted" style="font-weight:400;">- ixtiyoriy</span></label>
  <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="@error('image') is-invalid @enderror">
  @error('image') <small class="text-danger">{{ $message }}</small> @enderror
  <small style="color:var(--gray-500);display:block;margin-top:6px;">Istalgan o'lchamdagi rasm yuklasangiz, sayt uni avtomatik 4:3 (1200×900) standart o'lchamga buzilmasdan keltiradi. Rasm qo'yilmasa, standart rasm ishlatiladi.</small>
  @if($teacher?->image)
    <div style="margin-top:10px;">
      <img src="{{ app_storage_asset($teacher->image) }}" alt="{{ $teacher->full_name }}" style="width:160px;aspect-ratio:4/3;object-fit:cover;border-radius:10px;">
    </div>
  @endif
</div>

<div class="form-check checkbox-style mb-20">
  <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $teacher?->is_active ?? true) ? 'checked' : '' }}>
  <label class="form-check-label" for="is_active">Faol</label>
</div>

<button type="submit" class="main-btn primary-btn btn-hover">
  {{ $teacher ? 'Saqlash' : "Qo'shish" }}
</button>

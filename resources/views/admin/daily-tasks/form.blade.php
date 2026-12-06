@extends('admin.layouts.main')

@section('title', ($task->exists ? 'Vazifani tahrirlash' : 'Yangi kunlik vazifa') . ' | Admin Panel')

@section('content')
@php
  $selectedWeekdays = old('weekdays_json', $task->weekdays_json ?? [1,2,3,4,5]);
  $selectedGrades = old('allowed_grades', $task->allowed_grades ?? []);
  $currentTaskType = old('task_type', $task->task_type ?? 'play_game');
  $currentSchedule = old('schedule_type', $task->schedule_type ?? 'daily');
@endphp

<section style="padding: 20px 0 60px;">
  <div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
      <div>
        <h2 class="fw-bold mb-1">{{ $task->exists ? 'Kunlik vazifani tahrirlash' : 'Yangi kunlik vazifa yaratish' }}</h2>
        <p class="text-muted mb-0">O‘yin, kitob mutolaasi, test, video dars yoki maxsus sovrinli topshiriq belgilang.</p>
      </div>
      <a href="{{ route('admin.daily-tasks.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="mdi mdi-arrow-left me-1"></i> Ro‘yxatga qaytish
      </a>
    </div>

    @if($errors->any())
      <div class="alert alert-danger">
        <ul class="mb-0">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="card border-0 shadow-sm" style="border-radius:18px;">
      <div class="card-body p-4">
        <form method="POST" action="{{ $task->exists ? route('admin.daily-tasks.update', $task) : route('admin.daily-tasks.store') }}">
          @csrf
          @if($task->exists) @method('PUT') @endif

          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label fw-bold">Vazifa sarlavhasi *</label>
              <input type="text" name="title" class="form-control" required maxlength="180"
                value="{{ old('title', $task->title) }}"
                placeholder="Masalan: Matematika o‘yinini 10 daqiqa o‘ynang yoki 15 bet kitob o‘qing">
            </div>

            <div class="col-md-4">
              <label class="form-label fw-bold">Kategoriya (ko‘rinish) *</label>
              <select name="category" class="form-select" required>
                @foreach($categories as $key => $meta)
                  <option value="{{ $key }}" {{ old('category', $task->category) === $key ? 'selected' : '' }}>
                    {{ $meta['label'] }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-12">
              <label class="form-label fw-bold">Batafsil izoh / Yo‘riqnoma (ixtiyoriy)</label>
              <textarea name="description" rows="2" class="form-control" maxlength="2000"
                placeholder="O‘quvchi nimani bajarishi kerakligini qisqacha tushuntiring...">{{ old('description', $task->description) }}</textarea>
            </div>

            {{-- Task Type & Dynamic Target --}}
            <div class="col-md-6">
              <label class="form-label fw-bold">Topshiriq turi *</label>
              <select name="task_type" id="dt-task-type" class="form-select" required>
                @foreach($taskTypes as $key => $label)
                  <option value="{{ $key }}" {{ $currentTaskType === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6 dt-target-block" data-for="play_game">
              <label class="form-label fw-bold">Qaysi o‘yin? (bo‘sh = istalgan o‘yin)</label>
              <select name="game_slug" class="form-select">
                <option value="">Istalgan o‘yin</option>
                @foreach($games as $g)
                  <option value="{{ $g->slug }}" {{ old('game_slug', $task->target_type === 'game' ? $task->target_slug : '') === $g->slug ? 'selected' : '' }}>
                    {{ $g->title }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6 dt-target-block" data-for="take_exam">
              <label class="form-label fw-bold">Qaysi imtihon/test? (bo‘sh = istalgan test)</label>
              <select name="exam_id" class="form-select">
                <option value="">Istalgan imtihon / test</option>
                @foreach($exams as $ex)
                  <option value="{{ $ex->id }}" {{ (string) old('exam_id', $task->target_type === 'exam' ? $task->target_id : '') === (string) $ex->id ? 'selected' : '' }}>
                    {{ $ex->title }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6 dt-target-block" data-for="watch_guide">
              <label class="form-label fw-bold">Qaysi video qo‘llanma? (bo‘sh = istalgan dars)</label>
              <select name="guide_slug" class="form-select">
                <option value="">Istalgan video qo‘llanma</option>
                @foreach($guides as $gd)
                  <option value="{{ $gd->slug }}" {{ old('guide_slug', $task->target_type === 'guide' ? $task->target_slug : '') === $gd->slug ? 'selected' : '' }}>
                    {{ $gd->title }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-6 dt-target-block" data-for="read_book,custom,read_news">
              <label class="form-label fw-bold">Qo‘shimcha havola (kitob, maqola yoki sayt URL, ixtiyoriy)</label>
              <input type="url" name="target_url" class="form-control" value="{{ old('target_url', $task->target_url) }}" placeholder="https://...">
            </div>

            {{-- Progress Goal & Timer --}}
            <div class="col-md-3">
              <label class="form-label fw-bold">Maqsad soni *</label>
              <input type="number" name="target_count" class="form-control" min="1" max="500" required value="{{ old('target_count', $task->target_count ?: 1) }}">
              <small class="text-muted">Masalan: 1, 2, 3 yoki 15</small>
            </div>

            <div class="col-md-3">
              <label class="form-label fw-bold">O‘lchov birligi *</label>
              <input type="text" name="target_unit" class="form-control" maxlength="32" required value="{{ old('target_unit', $task->target_unit ?: 'qism') }}" placeholder="qism / o‘yin / test / bet">
            </div>

            <div class="col-md-6">
              <label class="form-label fw-bold">Vaqt davomiyligi — Taymer (daqiqa, ixtiyoriy)</label>
              <input type="number" name="duration_minutes" class="form-control" min="1" max="360"
                value="{{ old('duration_minutes', $task->duration_minutes) }}"
                placeholder="Masalan: 10 (yozsangiz, jonli taymer yoqiladi)">
              <small class="text-muted">Masalan: “15 daqiqa kitob o‘qing” yoki “10 daqiqa o‘yin o‘ynang” uchun daqiqa kiriting.</small>
            </div>

            {{-- Rewards --}}
            <div class="col-md-4">
              <label class="form-label fw-bold">⭐ Yulduzcha (ball) mukofoti *</label>
              <input type="number" name="reward_points" class="form-control" min="1" max="10000" required value="{{ old('reward_points', $task->reward_points ?: 20) }}">
            </div>

            <div class="col-md-8">
              <label class="form-label fw-bold">🎁 Maxsus sovrin (priz matni, ixtiyoriy)</label>
              <input type="text" name="reward_prize" class="form-control" maxlength="255"
                value="{{ old('reward_prize', $task->reward_prize) }}"
                placeholder="Masalan: Hafta g‘olibiga badiiy kitob / Faxriy yorliq / Reytingda maxsus nishon">
            </div>

            {{-- Schedule --}}
            <div class="col-md-4">
              <label class="form-label fw-bold">Qaysi kunlari chiqadi? *</label>
              <select name="schedule_type" id="dt-schedule-type" class="form-select" required>
                @foreach($schedules as $key => $label)
                  <option value="{{ $key }}" {{ $currentSchedule === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4 dt-sched-block" data-sched="single_date">
              <label class="form-label fw-bold">Aniq sana *</label>
              <input type="date" name="task_date" class="form-control" value="{{ old('task_date', $task->task_date?->format('Y-m-d')) }}">
            </div>

            <div class="col-md-4 dt-sched-block" data-sched="date_range,daily,weekdays">
              <label class="form-label fw-bold">Boshlanish sanasi (ixtiyoriy)</label>
              <input type="date" name="starts_at" class="form-control" value="{{ old('starts_at', $task->starts_at?->format('Y-m-d')) }}">
            </div>

            <div class="col-md-4 dt-sched-block" data-sched="date_range,daily,weekdays">
              <label class="form-label fw-bold">Tugash sanasi (ixtiyoriy)</label>
              <input type="date" name="ends_at" class="form-control" value="{{ old('ends_at', $task->ends_at?->format('Y-m-d')) }}">
            </div>

            <div class="col-12 dt-sched-block" data-sched="weekdays">
              <label class="form-label fw-bold d-block">Hafta kunlarini tanlang</label>
              <div class="d-flex flex-wrap gap-3">
                @foreach([1 => 'Dushanba', 2 => 'Seshanba', 3 => 'Chorshanba', 4 => 'Payshanba', 5 => 'Juma', 6 => 'Shanba', 7 => 'Yakshanba'] as $num => $dayName)
                  <label class="form-check-label">
                    <input type="checkbox" name="weekdays_json[]" value="{{ $num }}" class="form-check-input me-1"
                      {{ in_array($num, array_map('intval', (array) $selectedWeekdays), true) ? 'checked' : '' }}>
                    {{ $dayName }}
                  </label>
                @endforeach
              </div>
            </div>

            {{-- Grades & Options --}}
            <div class="col-md-8">
              <label class="form-label fw-bold">Sinflar (bo‘sh qoldirsangiz — barcha o‘quvchilarga ko‘rinadi)</label>
              <select name="allowed_grades[]" class="form-select" multiple size="4">
                @foreach($grades as $gr)
                  <option value="{{ $gr }}" {{ in_array($gr, (array) $selectedGrades, true) ? 'selected' : '' }}>{{ $gr }}</option>
                @endforeach
              </select>
              <small class="text-muted">Bir nechta sinfni tanlash uchun Ctrl tugmasini bosib turing.</small>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-bold">Tartib raqami & Rang</label>
              <div class="d-flex gap-2 mb-3">
                <input type="number" name="sort_order" class="form-control" min="0" max="999" value="{{ old('sort_order', $task->sort_order ?? 0) }}" placeholder="0">
                <input type="color" name="accent_color" class="form-control form-control-color" value="{{ old('accent_color', $task->accent_color ?: '#f59e0b') }}" title="Kartochka rangi">
              </div>

              <div class="form-check mb-2">
                <input type="checkbox" name="requires_proof" value="1" id="dt-proof" class="form-check-input" {{ old('requires_proof', $task->requires_proof) ? 'checked' : '' }}>
                <label class="form-check-label" for="dt-proof">O‘quvchidan qisqa xulosa / hisobot talab qilish</label>
              </div>

              <div class="form-check">
                <input type="checkbox" name="is_active" value="1" id="dt-active" class="form-check-input" {{ old('is_active', $task->exists ? $task->is_active : true) ? 'checked' : '' }}>
                <label class="form-check-label" for="dt-active">Faol (saytda ko‘rinadi)</label>
              </div>
            </div>
          </div>

          <hr class="my-4">
          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary px-4">
              <i class="mdi mdi-content-save-outline me-1"></i> {{ $task->exists ? 'Saqlash' : 'Vazifani qo‘shish' }}
            </button>
            <a href="{{ route('admin.daily-tasks.index') }}" class="btn btn-outline-secondary">Bekor qilish</a>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

<script>
(function () {
  var typeSel = document.getElementById('dt-task-type');
  var schedSel = document.getElementById('dt-schedule-type');

  function syncBlocks() {
    var t = typeSel ? typeSel.value : '';
    document.querySelectorAll('.dt-target-block').forEach(function (el) {
      var list = (el.getAttribute('data-for') || '').split(',');
      el.style.display = list.indexOf(t) !== -1 ? '' : 'none';
    });

    var s = schedSel ? schedSel.value : '';
    document.querySelectorAll('.dt-sched-block').forEach(function (el) {
      var list = (el.getAttribute('data-sched') || '').split(',');
      el.style.display = list.indexOf(s) !== -1 ? '' : 'none';
    });
  }

  if (typeSel) typeSel.addEventListener('change', syncBlocks);
  if (schedSel) schedSel.addEventListener('change', syncBlocks);
  syncBlocks();
})();
</script>
@endsection

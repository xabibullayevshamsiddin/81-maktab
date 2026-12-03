@extends('admin.layouts.main')

@section('title', 'Sinflar boshqaruvi | Admin Panel')

@push('admin_styles')
  <link rel="stylesheet" href="{{ app_public_asset('temp/css/admin-school-classes.css') }}?v={{ app_asset_version('temp/css/admin-school-classes.css') }}" />
@endpush

@section('content')
<section class="table-components sc-page">
  <div class="container-fluid">
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="title">
            <h2>Sinflar boshqaruvi</h2>
          </div>
        </div>
        <div class="col-md-6">
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Sinflar</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    @if (session('success'))
      <div class="alert-box success-alert mb-20"><div class="alert">{{ session('success') }}</div></div>
    @endif
    @if (session('error'))
      <div class="alert-box danger-alert mb-20"><div class="alert">{{ session('error') }}</div></div>
    @endif
    @if ($errors->any())
      <div class="alert-box danger-alert mb-20">
        <div class="alert">
          @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
          @endforeach
        </div>
      </div>
    @endif

    {{-- Umumiy ko'rsatkichlar --}}
    <div class="sc-stats mb-30">
      <div class="sc-stat">
        <span class="sc-stat__label">Faol sinflar</span>
        <strong class="sc-stat__value">{{ $stats['active_classes'] }}</strong>
      </div>
      <div class="sc-stat">
        <span class="sc-stat__label">Sinflardagi o'quvchilar</span>
        <strong class="sc-stat__value">{{ $stats['students'] }}</strong>
      </div>
      <div class="sc-stat {{ $stats['full_classes'] > 0 ? 'sc-stat--danger' : '' }}">
        <span class="sc-stat__label">To'lgan sinflar</span>
        <strong class="sc-stat__value">{{ $stats['full_classes'] }}</strong>
      </div>
      <div class="sc-stat">
        <span class="sc-stat__label">O'quvchisiz sinflar</span>
        <strong class="sc-stat__value">{{ $stats['empty_classes'] }}</strong>
      </div>
      <div class="sc-stat {{ $stats['needs_selection'] > 0 ? 'sc-stat--warning' : '' }}">
        <span class="sc-stat__label">Sinf tanlashi kerak</span>
        <strong class="sc-stat__value">{{ $stats['needs_selection'] }}</strong>
      </div>
    </div>

    <div class="row">
      {{-- Sinflar xaritasi --}}
      <div class="col-xl-8">
        <div class="card-style mb-30">
          <div class="sc-board-head">
            <div>
              <h6 class="mb-5">Faol sinflar</h6>
              <p class="text-sm text-muted mb-0">
                Har bir katakda: o'quvchilar soni / limit. Limitni o'zgartirib <kbd>Enter</kbd> bosing, bo'sh qoldirsangiz — cheksiz.
              </p>
            </div>
            <div class="sc-legend" aria-hidden="true">
              <span><i class="sc-dot sc-dot--ok"></i> bo'sh joy bor</span>
              <span><i class="sc-dot sc-dot--warn"></i> 80%+</span>
              <span><i class="sc-dot sc-dot--full"></i> to'lgan</span>
            </div>
          </div>

          <div class="sc-board">
            @foreach ($grades as $gradeNumber => $gradeClasses)
              <div class="sc-row">
                <div class="sc-row__grade">
                  <strong>{{ $gradeNumber }}</strong>
                  <span>sinf</span>
                </div>
                <div class="sc-row__classes">
                  @forelse ($gradeClasses as $schoolClass)
                    @php
                      $limit = $schoolClass->max_students;
                      $state = $schoolClass->is_full ? 'full' : (($schoolClass->fill_percent ?? 0) >= 80 ? 'warn' : 'ok');
                    @endphp
                    <div class="sc-class sc-class--{{ $state }}">
                      <div class="sc-class__top">
                        <span class="sc-class__name" title="{{ $schoolClass->display_name }}">{{ $schoolClass->display_name }}</span>
                        <form action="{{ route('admin.school-classes.destroy', $schoolClass) }}" method="POST"
                              data-confirm="{{ $schoolClass->display_name }} sinfini o'chirasizmi? Undagi {{ $schoolClass->student_count }} ta o'quvchi qayta sinf tanlashga majbur bo'ladi."
                              data-confirm-title="Sinfni o'chirish" data-confirm-variant="danger" data-confirm-ok="O'chirish">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="sc-icon-btn sc-icon-btn--danger" title="Sinfni o'chirish" aria-label="{{ $schoolClass->display_name }} sinfini o'chirish">
                            <i class="lni lni-trash-can"></i>
                          </button>
                        </form>
                      </div>

                      <form action="{{ route('admin.school-classes.update-capacity', $schoolClass) }}" method="POST" class="sc-limit" title="O'quvchilar soni / limit (bo'sh = cheksiz)">
                        @csrf
                        @method('PATCH')
                        <strong class="sc-class__count">{{ $schoolClass->student_count }}</strong>
                        <span class="sc-class__slash">/</span>
                        <label class="visually-hidden" for="limit-{{ $schoolClass->id }}">{{ $schoolClass->display_name }} limiti</label>
                        <input id="limit-{{ $schoolClass->id }}" type="number" name="max_students" value="{{ $limit }}" min="1" max="9999" placeholder="∞">
                        <button type="submit" class="sc-icon-btn" title="Limitni saqlash" aria-label="{{ $schoolClass->display_name }} limitini saqlash">
                          <i class="lni lni-checkmark"></i>
                        </button>
                      </form>

                      <div class="sc-meter" role="progressbar" aria-label="To'lganlik" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $schoolClass->fill_percent ?? 0 }}">
                        <span style="width: {{ $schoolClass->fill_percent ?? 0 }}%"></span>
                      </div>
                    </div>
                  @empty
                    <p class="sc-row__empty">Bu raqamda faol sinf yo'q</p>
                  @endforelse
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>

      <div class="col-xl-4">
        {{-- Yangi sinf --}}
        <div class="card-style mb-30">
          <h6 class="mb-10">Yangi sinf qo'shish</h6>
          <p class="text-sm text-muted mb-20">Masalan: <code>5</code> + <code>A</code> yoki <code>5</code> + <code>V UT/ДО</code>. O'chirilgan sinf qayta kiritilsa, u yana faollashadi.</p>

          <form action="{{ route('admin.school-classes.store') }}" method="POST" class="sc-form">
            @csrf
            <div class="sc-form__grid">
              <div>
                <label class="form-label" for="sc-grade">Sinf raqami</label>
                <select id="sc-grade" name="grade_number" class="form-select @error('grade_number') is-invalid @enderror" required>
                  @for ($grade = 1; $grade <= 11; $grade++)
                    <option value="{{ $grade }}" @selected((int) old('grade_number', 1) === $grade)>{{ $grade }}</option>
                  @endfor
                </select>
              </div>
              <div>
                <label class="form-label" for="sc-section">Harf / guruh</label>
                <input id="sc-section" type="text" name="section" value="{{ old('section') }}" class="form-control @error('section') is-invalid @enderror" maxlength="10" placeholder="A" required>
              </div>
              <div>
                <label class="form-label" for="sc-limit">Limit</label>
                <input id="sc-limit" type="number" name="max_students" value="{{ old('max_students') }}" class="form-control @error('max_students') is-invalid @enderror" min="1" max="9999" placeholder="∞">
              </div>
            </div>
            <button type="submit" class="main-btn primary-btn btn-hover w-100">Sinfni saqlash</button>
          </form>
        </div>

        {{-- O'chirilgan sinflar --}}
        <div class="card-style mb-30">
          <h6 class="mb-10">O'chirilgan sinflar <span class="text-muted text-sm">({{ $inactiveClasses->count() }})</span></h6>
          @forelse ($inactiveClasses as $schoolClass)
            <div class="sc-inactive">
              <span>{{ $schoolClass->display_name }}</span>
              <form action="{{ route('admin.school-classes.activate', $schoolClass) }}" method="POST">
                @csrf
                @method('PATCH')
                <button type="submit" class="sc-link-btn">Faollashtirish</button>
              </form>
            </div>
          @empty
            <p class="text-sm text-muted mb-0">O'chirilgan sinf yo'q.</p>
          @endforelse
        </div>

        {{-- O'quv yilini ko'tarish --}}
        <div class="card-style mb-30 sc-promote">
          <h6 class="mb-10">O'quv yilini ko'tarish</h6>
          <p class="text-sm text-muted mb-20">
            Barcha sinflar bir raqamga ko'tariladi (5-A → 6-A), 11-sinflar bitiruvchi bo'ladi.
            Avval <strong>sinov rejimida</strong> ishga tushirib natijani ko'ring.
          </p>

          <p class="sc-auto mb-20">
            @if ($autoPromotion['enabled'])
              <i class="lni lni-calendar"></i>
              Avtomatik: har yili <strong>1-sentabr</strong> kuni. Keyingisi: <strong>{{ $autoPromotion['next_date'] }}</strong>
            @else
              <i class="lni lni-pause"></i> Avtomatik ko'tarish o'chirilgan — faqat qo'lda.
            @endif
          </p>

          @if (session('promotion_summary'))
            @php $ps = session('promotion_summary'); @endphp
            <div class="sc-summary mb-20">
              <div><span>Ko'tarilgan sinflar</span><strong>{{ $ps['promoted_classes'] }}</strong></div>
              <div><span>Ko'tarilgan o'quvchilar</span><strong>{{ $ps['promoted_students'] }}</strong></div>
              <div><span>Bitiruvchi sinflar</span><strong>{{ $ps['graduated_classes'] }}</strong></div>
              <div><span>Bitiruvchi o'quvchilar</span><strong>{{ $ps['graduated_students'] }}</strong></div>
              <div><span>Sinf tanlashi kerak</span><strong>{{ $ps['selection_required'] }}</strong></div>
            </div>
          @endif

          <form action="{{ route('admin.school-classes.promote') }}" method="POST"
                data-confirm="O'quv yilini ko'tarish jarayonini ishga tushirasizmi?" data-confirm-title="O'quv yilini ko'tarish"
                data-confirm-variant="warning" data-confirm-ok="Ishga tushirish">
            @csrf
            <div class="sc-form__grid sc-form__grid--two">
              <div>
                <label class="form-label" for="sc-from">Joriy yil</label>
                <input id="sc-from" type="number" name="from_year" value="{{ old('from_year', now()->year) }}" min="2020" max="2100" class="form-control" required>
              </div>
              <div>
                <label class="form-label" for="sc-to">Keyingi yil</label>
                <input id="sc-to" type="number" name="to_year" value="{{ old('to_year', now()->year + 1) }}" min="2021" max="2101" class="form-control" required>
              </div>
            </div>

            <input type="hidden" name="dry_run" value="0">
            <label class="sc-check">
              <input type="checkbox" name="dry_run" value="1" @checked(old('dry_run', '1') === '1')>
              <span>Sinov rejimi — faqat hisoblab ko'rsatadi, hech narsa o'zgarmaydi</span>
            </label>

            <details class="sc-advanced">
              <summary>Qo'shimcha sozlama</summary>
              <label class="sc-check sc-check--danger">
                <input type="checkbox" name="force" value="1">
                <span>Majburiy qayta ishga tushirish — shu yil uchun ko'tarish oldin bajarilgan bo'lsa ham</span>
              </label>
            </details>

            <button type="submit" class="main-btn primary-btn btn-hover w-100">Ishga tushirish</button>
          </form>

          @if ($latestPromotion)
            <p class="text-sm text-muted mt-20 mb-0">
              Oxirgi haqiqiy ko'tarish:
              <strong>{{ $latestPromotion->from_year }}–{{ $latestPromotion->to_year }}</strong>,
              {{ $latestPromotion->executed_at?->format('d.m.Y H:i') }}
            </p>
          @endif
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

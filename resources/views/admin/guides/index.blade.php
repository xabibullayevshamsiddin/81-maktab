@extends('admin.layouts.main')

@section('title', "Video qo'llanmalar | Admin Panel")

@push('admin_styles')
  @include('admin.guides.partials.styles')
@endpush

@php
  $audienceLabels = ['student' => "O'quvchi", 'teacher' => "O'qituvchi", 'parent' => 'Ota-ona', 'staff' => 'Xodimlar'];
  $videoLabels = ['file' => 'Fayl', 'youtube' => 'YouTube', 'telegram' => 'Telegram', 'instagram' => 'Instagram', 'tiktok' => 'TikTok', 'link' => 'Havola'];
  $helpfulTotal = $stats['helpful_yes'] + $stats['helpful_no'];
@endphp

@section('content')
<section class="table-components ga-page">
  <div class="container-fluid">
    <div class="title-wrapper pt-30">
      <div class="row align-items-center">
        <div class="col-md-6">
          <div class="title"><h2>Video qo'llanmalar</h2></div>
        </div>
        <div class="col-md-6">
          <div class="breadcrumb-wrapper">
            <nav aria-label="breadcrumb">
              <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Qo'llanmalar</li>
              </ol>
            </nav>
          </div>
        </div>
      </div>
    </div>

    @if (session('success'))
      <div class="alert-box success-alert mb-20"><div class="alert">{{ session('success') }}</div></div>
    @endif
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

    <div class="ga-stats mb-30">
      <div class="ga-stat">
        <span class="ga-stat__label">Jami qo'llanmalar</span>
        <strong class="ga-stat__value">{{ $stats['total'] }}</strong>
      </div>
      <div class="ga-stat">
        <span class="ga-stat__label">Nashr qilingan</span>
        <strong class="ga-stat__value">{{ $stats['published'] }}</strong>
        <span class="ga-stat__hint">Qoralama: {{ $stats['total'] - $stats['published'] }}</span>
      </div>
      <div class="ga-stat">
        <span class="ga-stat__label">Ko'rishlar</span>
        <strong class="ga-stat__value">{{ number_format($stats['views'], 0, '.', ' ') }}</strong>
      </div>
      <div class="ga-stat">
        <span class="ga-stat__label">Foydali deb topildi</span>
        <strong class="ga-stat__value">{{ $helpfulTotal > 0 ? round($stats['helpful_yes'] * 100 / $helpfulTotal).'%' : '—' }}</strong>
        <span class="ga-stat__hint">{{ $stats['helpful_yes'] }} ha · {{ $stats['helpful_no'] }} yo'q</span>
      </div>
    </div>

    <div class="row">
      <div class="col-xxl-9">
        <div class="card-style mb-30">
          <div class="ga-head">
            <h6 class="mb-0">Barcha qo'llanmalar</h6>
            <div class="ga-head__actions">
              <a href="{{ route('guides.index') }}" target="_blank" rel="noopener" class="main-btn light-btn btn-hover btn-sm"><i class="lni lni-eye me-1"></i> Saytda ko'rish</a>
              <a href="{{ route('admin.guides.create') }}" class="main-btn primary-btn btn-hover btn-sm"><i class="lni lni-plus me-1"></i> Qo'llanma qo'shish</a>
            </div>
          </div>

          <form method="get" action="{{ route('admin.guides.index') }}" class="ga-filters">
            <input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Sarlavha yoki tavsif bo'yicha..." autocomplete="off">
            <select name="status" class="form-select">
              <option value="">Barcha holatlar</option>
              <option value="published" @selected($status === 'published')>Nashr qilingan</option>
              <option value="draft" @selected($status === 'draft')>Qoralama</option>
            </select>
            <select name="category" class="form-select">
              <option value="">Barcha bo'limlar</option>
              @foreach ($categories as $cat)
                <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->name }}</option>
              @endforeach
              <option value="none" @selected($categoryId === 'none')>Bo'limsiz</option>
            </select>
            <button type="submit" class="main-btn primary-btn btn-hover btn-sm">Filtrlash</button>
            @if ($q !== '' || $status !== '' || filled($categoryId))
              <a href="{{ route('admin.guides.index') }}" class="main-btn dark-btn btn-hover btn-sm">Tozalash</a>
            @endif
          </form>

          <div class="table-wrapper table-responsive">
            <table class="table ga-table">
              <thead>
                <tr>
                  <th><h6>Tartib</h6></th>
                  <th><h6>Qo'llanma</h6></th>
                  <th><h6>Video</h6></th>
                  <th><h6>Statistika</h6></th>
                  <th><h6>Holat</h6></th>
                  <th><h6>Amallar</h6></th>
                </tr>
              </thead>
              <tbody>
                @forelse ($guides as $guide)
                  @php
                    $video = $guide->video();
                    $cover = $guide->coverUrl();
                    $percent = $guide->helpfulPercent();
                  @endphp
                  <tr>
                    <td><p class="ga-order">{{ $guide->sort_order }}</p></td>
                    <td class="ga-cell-main">
                      <div class="ga-item">
                        @if ($cover)
                          <img src="{{ $cover }}" alt="" class="ga-thumb" loading="lazy">
                        @else
                          <span class="ga-thumb ga-thumb--empty"><i class="lni lni-video"></i></span>
                        @endif
                        <div>
                          <p class="ga-title">{{ $guide->title }}</p>
                          <p class="ga-meta">
                            {{ $guide->category?->name ?? "Bo'limsiz" }}
                            ·
                            @if ($guide->isForEveryone())
                              Hamma uchun
                            @else
                              {{ collect($guide->audienceList())->map(fn ($a) => $audienceLabels[$a] ?? $a)->implode(', ') }}
                            @endif
                          </p>
                        </div>
                      </div>
                    </td>
                    <td>
                      @if ($video)
                        <span class="ga-badge ga-badge--video">{{ $videoLabels[$video['type']] ?? 'Video' }}</span>
                        @if ($guide->durationLabel())
                          <p class="ga-meta">{{ $guide->durationLabel() }}</p>
                        @endif
                      @else
                        <span class="ga-meta">Videosiz</span>
                      @endif
                    </td>
                    <td>
                      <p class="ga-meta"><i class="lni lni-eye"></i> {{ $guide->views }}</p>
                      <p class="ga-meta"><i class="lni lni-checkmark-circle"></i> {{ $guide->watched_count }} ko'rdi</p>
                      <p class="ga-meta"><i class="lni lni-thumbs-up"></i> {{ $percent !== null ? $percent.'%' : '—' }}</p>
                    </td>
                    <td>
                      <form action="{{ route('admin.guides.publish', $guide) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="ga-badge {{ $guide->is_published ? 'ga-badge--on' : 'ga-badge--off' }}" title="Holatni almashtirish">
                          {{ $guide->is_published ? 'Nashr qilingan' : 'Qoralama' }}
                        </button>
                      </form>
                    </td>
                    <td>
                      <div class="action">
                        <a href="{{ route('guides.show', $guide) }}" target="_blank" rel="noopener" class="text-primary me-2" title="Ko'rish"><i class="lni lni-eye"></i></a>
                        <a href="{{ route('admin.guides.edit', $guide) }}" class="text-warning me-2" title="Tahrirlash"><i class="lni lni-pencil-alt"></i></a>
                        <form action="{{ route('admin.guides.destroy', $guide) }}" method="POST" class="d-inline" data-confirm="Qo'llanma va unga yuklangan video o'chirilsinmi?" data-confirm-title="Qo'llanmani o'chirish" data-confirm-variant="danger" data-confirm-ok="O'chirish">
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="text-danger ga-icon-btn" title="O'chirish"><i class="lni lni-trash-can"></i></button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="6">
                      <p class="text-center text-muted py-3">
                        Hozircha qo'llanma yo'q. <a href="{{ route('admin.guides.create') }}">Birinchisini qo'shing</a>.
                      </p>
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
          @if ($guides->hasPages())
            <div class="mt-3">{{ $guides->links() }}</div>
          @endif
        </div>
      </div>

      <div class="col-xxl-3">
        <div class="card-style mb-30">
          <h6 class="mb-1">Bo'limlar</h6>
          <p class="ga-meta mb-3">Qo'llanmalar saytda shu bo'limlar bo'yicha guruhlanadi. Tartib raqami kichigi yuqorida.</p>

          <ul class="ga-cats">
            @forelse ($categories as $cat)
              <li class="ga-cat">
                <details>
                  <summary>
                    <span class="ga-cat__icon"><i class="{{ $cat->iconClass() }}"></i></span>
                    <span class="ga-cat__name">{{ $cat->name }}</span>
                    <span class="ga-cat__count">{{ $cat->guides_count }}</span>
                  </summary>
                  <form action="{{ route('admin.guide-categories.update', $cat) }}" method="POST" class="ga-cat__form">
                    @csrf
                    @method('PUT')
                    <input type="text" name="name" value="{{ $cat->name }}" class="form-control" placeholder="Nomi (UZ)" required maxlength="120">
                    <input type="text" name="name_en" value="{{ $cat->name_en }}" class="form-control" placeholder="Name (EN)" maxlength="120">
                    <input type="text" name="name_ru" value="{{ $cat->name_ru }}" class="form-control" placeholder="Название (RU)" maxlength="120">
                    <div class="ga-cat__row">
                      <input type="text" name="icon" value="{{ $cat->icon }}" class="form-control" placeholder="Ikonka: user-graduate" maxlength="60">
                      <input type="number" name="sort_order" value="{{ $cat->sort_order }}" class="form-control" min="0" max="100000" title="Tartib">
                    </div>
                    <button type="submit" class="main-btn primary-btn btn-hover btn-sm">Saqlash</button>
                  </form>
                  <form action="{{ route('admin.guide-categories.destroy', $cat) }}" method="POST" data-confirm="Bo'lim o'chirilsinmi? Undagi qo'llanmalar o'chmaydi, bo'limsiz qoladi." data-confirm-title="Bo'limni o'chirish" data-confirm-variant="danger" data-confirm-ok="O'chirish">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="ga-link-danger">Bo'limni o'chirish</button>
                  </form>
                </details>
              </li>
            @empty
              <li class="ga-meta">Hali bo'lim yo'q.</li>
            @endforelse
          </ul>

          <hr>
          <h6 class="mb-2">Yangi bo'lim</h6>
          <form action="{{ route('admin.guide-categories.store') }}" method="POST" class="ga-cat__form">
            @csrf
            <input type="text" name="name" class="form-control" placeholder="Masalan: Ro'yxatdan o'tish" required maxlength="120">
            <input type="text" name="name_en" class="form-control" placeholder="Name (EN, ixtiyoriy)" maxlength="120">
            <input type="text" name="name_ru" class="form-control" placeholder="Название (RU, ixtiyoriy)" maxlength="120">
            <input type="text" name="icon" class="form-control" placeholder="Font Awesome ikonka: user-graduate" maxlength="60">
            <button type="submit" class="main-btn primary-btn btn-hover btn-sm">Bo'lim qo'shish</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection

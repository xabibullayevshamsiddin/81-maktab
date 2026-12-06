@extends('admin.layouts.main')

@section('title', 'Kunlik Vazifalar | Admin Panel')

@section('content')
<style>
  .dt-adm-wrap { padding: 20px 0 56px; }
  .dt-adm-head { display:flex; justify-content:space-between; align-items:flex-end; gap:14px; flex-wrap:wrap; margin-bottom:22px; }
  .dt-adm-head h2 { font-size:1.75rem; font-weight:800; color:var(--admin-text-main); margin:0 0 4px; }
  .dt-adm-head p { color:var(--admin-text-muted); font-size:0.9rem; margin:0; }

  .dt-kpi-grid { display:grid; grid-template-columns:repeat(4, minmax(0, 1fr)); gap:16px; margin-bottom:22px; }
  @media (max-width: 1100px) { .dt-kpi-grid { grid-template-columns:repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 576px) { .dt-kpi-grid { grid-template-columns:1fr; } }

  .dt-kpi {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 16px;
    padding: 18px 20px;
    position: relative;
    overflow: hidden;
  }
  .dt-kpi::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; }
  .dt-kpi--indigo::before { background: linear-gradient(90deg, #6366f1, #818cf8); }
  .dt-kpi--emerald::before { background: linear-gradient(90deg, #10b981, #34d399); }
  .dt-kpi--amber::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
  .dt-kpi--sky::before { background: linear-gradient(90deg, #0ea5e9, #38bdf8); }
  .dt-kpi-val { font-size:1.7rem; font-weight:800; color:var(--admin-text-main); line-height:1.1; }
  .dt-kpi-lbl { font-size:0.82rem; color:var(--admin-text-muted); margin-top:4px; font-weight:600; }

  .dt-card {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 18px;
    padding: 20px;
    margin-bottom: 20px;
  }
  .dt-badge {
    display:inline-flex; align-items:center; gap:5px;
    padding:3px 10px; border-radius:999px; font-size:0.74rem; font-weight:700; white-space:nowrap;
  }
  .dt-badge--star { background: rgba(245, 158, 11, 0.16); color: #b45309; }
  .dt-badge--prize { background: rgba(16, 185, 129, 0.14); color: #059669; }
  .dt-badge--off { background: rgba(148, 163, 184, 0.2); color: #64748b; }
</style>

<section class="dt-adm-wrap">
  <div class="container-fluid">
    <div class="dt-adm-head">
      <div>
        <h2><i class="mdi mdi-star-circle-outline text-warning me-1"></i> Kunlik Vazifalar (Zadaniyalar)</h2>
        <p>O‘quvchilar uchun kunlik o‘yin, mutolaa, test, video dars va sovrinli topshiriqlarni boshqaring.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        <a href="{{ route('daily-tasks.index') }}" target="_blank" class="btn btn-sm btn-outline-primary">
          <i class="mdi mdi-open-in-new me-1"></i> Saytda ko‘rish
        </a>
        <a href="{{ route('admin.daily-tasks.create') }}" class="btn btn-sm btn-primary">
          <i class="mdi mdi-plus me-1"></i> Yangi vazifa qo‘shish
        </a>
      </div>
    </div>

    @if(! $schemaReady)
      <div class="alert alert-warning">
        <strong>Diqqat:</strong> <code>daily_tasks</code> jadvallari hali migratsiya qilinmagan.
      </div>
    @endif

    <div class="dt-kpi-grid">
      <div class="dt-kpi dt-kpi--indigo">
        <div class="dt-kpi-val">{{ number_format($summary['active_tasks']) }}</div>
        <div class="dt-kpi-lbl">Faol vazifalar</div>
      </div>
      <div class="dt-kpi dt-kpi--emerald">
        <div class="dt-kpi-val">{{ number_format($summary['today_completed']) }}</div>
        <div class="dt-kpi-lbl">Bugungi bajarishlar</div>
      </div>
      <div class="dt-kpi dt-kpi--amber">
        <div class="dt-kpi-val">{{ number_format($summary['total_stars']) }} ⭐</div>
        <div class="dt-kpi-lbl">Jami berilgan yulduzchalar</div>
      </div>
      <div class="dt-kpi dt-kpi--sky">
        <div class="dt-kpi-val">{{ number_format($summary['active_users']) }}</div>
        <div class="dt-kpi-lbl">Ishtirok etgan o‘quvchilar</div>
      </div>
    </div>

    {{-- Filter --}}
    <div class="dt-card">
      <form method="GET" action="{{ route('admin.daily-tasks.index') }}" class="row g-2 align-items-end">
        <div class="col-md-5">
          <label class="form-label small fw-bold mb-1">Qidiruv</label>
          <input type="text" name="q" value="{{ $filters['q'] }}" class="form-control form-control-sm" placeholder="Sarlavha, tavsif yoki sovrin bo‘yicha...">
        </div>
        <div class="col-md-4">
          <label class="form-label small fw-bold mb-1">Kategoriya</label>
          <select name="category" class="form-select form-select-sm">
            <option value="">Barcha kategoriyalar</option>
            @foreach($categories as $k => $meta)
              <option value="{{ $k }}" {{ $filters['category'] === $k ? 'selected' : '' }}>{{ $meta['label'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
          <button type="submit" class="btn btn-sm btn-primary flex-grow-1">Filtrlash</button>
          <a href="{{ route('admin.daily-tasks.index') }}" class="btn btn-sm btn-outline-secondary">Tozalash</a>
        </div>
      </form>
    </div>

    {{-- Tasks List --}}
    <div class="dt-card">
      <h5 class="fw-bold mb-3">Barcha vazifalar</h5>
      @if($tasks instanceof \Illuminate\Pagination\LengthAwarePaginator && $tasks->isNotEmpty())
        <div class="table-responsive">
          <table class="table align-middle mb-0">
            <thead>
              <tr>
                <th>Vazifa</th>
                <th>Turi & Shart</th>
                <th>Jadval</th>
                <th>Mukofot / Sovrin</th>
                <th>Bajarishlar</th>
                <th>Holat</th>
                <th class="text-end">Amallar</th>
              </tr>
            </thead>
            <tbody>
              @foreach($tasks as $t)
                @php $cat = $t->categoryMeta(); @endphp
                <tr>
                  <td>
                    <div class="d-flex align-items-center gap-2">
                      <span style="width:36px;height:36px;border-radius:10px;background:{{ $t->accent_color }}22;color:{{ $t->accent_color }};display:inline-flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="mdi mdi-star-outline"></i>
                      </span>
                      <div>
                        <div class="fw-bold">{{ $t->title }}</div>
                        <small class="text-muted">{{ $cat['label'] }}@if($t->allowed_grades) · Sinflar: {{ implode(', ', $t->allowed_grades) }}@endif</small>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="small fw-semibold">{{ \App\Models\DailyTask::TASK_TYPES[$t->task_type] ?? $t->task_type }}</div>
                    <small class="text-muted">
                      @if($t->hasTimer())
                        ⏱ {{ $t->duration_minutes }} daqiqa
                      @else
                        🎯 {{ $t->target_count }} {{ $t->target_unit }}
                      @endif
                      @if($t->requires_proof) · 📝 Xulosa shart @endif
                    </small>
                  </td>
                  <td>
                    <div class="small fw-semibold">{{ \App\Models\DailyTask::SCHEDULES[$t->schedule_type] ?? $t->schedule_type }}</div>
                    @if($t->schedule_type === 'single_date' && $t->task_date)
                      <small class="text-muted">{{ $t->task_date->format('d.m.Y') }}</small>
                    @elseif($t->starts_at || $t->ends_at)
                      <small class="text-muted">{{ $t->starts_at?->format('d.m.Y') ?? '∞' }} — {{ $t->ends_at?->format('d.m.Y') ?? '∞' }}</small>
                    @endif
                  </td>
                  <td>
                    <span class="dt-badge dt-badge--star">⭐ +{{ $t->reward_points }}</span>
                    @if($t->reward_prize)
                      <div class="mt-1"><span class="dt-badge dt-badge--prize">🎁 {{ \Illuminate\Support\Str::limit($t->reward_prize, 36) }}</span></div>
                    @endif
                  </td>
                  <td>
                    <div class="fw-bold">{{ $t->today_completed_count }} <small class="text-muted fw-normal">bugun</small></div>
                    <small class="text-muted">Jami: {{ $t->completed_count }}</small>
                  </td>
                  <td>
                    @if($t->is_active)
                      <span class="badge bg-success">Faol</span>
                    @else
                      <span class="dt-badge dt-badge--off">To‘xtatilgan</span>
                    @endif
                  </td>
                  <td class="text-end text-nowrap">
                    <form action="{{ route('admin.daily-tasks.toggle', $t) }}" method="POST" class="d-inline">
                      @csrf @method('PATCH')
                      <button type="submit" class="btn btn-sm btn-outline-secondary" title="Yoqish / O‘chirish">
                        <i class="mdi {{ $t->is_active ? 'mdi-pause' : 'mdi-play' }}"></i>
                      </button>
                    </form>
                    <a href="{{ route('admin.daily-tasks.edit', $t) }}" class="btn btn-sm btn-outline-primary">
                      <i class="mdi mdi-pencil-outline"></i>
                    </a>
                    <form action="{{ route('admin.daily-tasks.destroy', $t) }}" method="POST" class="d-inline" onsubmit="return confirm('Vazifa o‘chirilsinmi?');">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="mdi mdi-delete-outline"></i>
                      </button>
                    </form>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="mt-3">{{ $tasks->links() }}</div>
      @else
        <div class="text-center py-4 text-muted">
          Hozircha birorta kunlik vazifa qo‘shilmagan. <strong>“Yangi vazifa qo‘shish”</strong> tugmasi orqali birinchi topshiriqni yarating!
        </div>
      @endif
    </div>

    {{-- Recent Completions & Reading Proofs --}}
    <div class="dt-card">
      <h5 class="fw-bold mb-3"><i class="mdi mdi-check-decagram text-success me-1"></i> Oxirgi bajarilgan vazifalar va o‘quvchi xulosalari</h5>
      @if($recentCompletions->isNotEmpty())
        <div class="table-responsive">
          <table class="table table-sm align-middle mb-0">
            <thead>
              <tr>
                <th>O‘quvchi</th>
                <th>Vazifa</th>
                <th>Xulosa / Hisobot</th>
                <th>Mukofot</th>
                <th>Vaqt</th>
              </tr>
            </thead>
            <tbody>
              @foreach($recentCompletions as $p)
                <tr>
                  <td>
                    <div class="fw-bold">{{ $p->user?->name ?? '—' }}</div>
                    @if($p->user?->grade) <small class="text-muted">{{ $p->user->grade }}</small> @endif
                  </td>
                  <td>{{ $p->task?->title ?? '—' }}</td>
                  <td style="max-width:300px;">
                    @if($p->proof_note)
                      <span class="small">{{ \Illuminate\Support\Str::limit($p->proof_note, 140) }}</span>
                    @elseif($p->elapsed_seconds > 0)
                      <small class="text-muted">⏱ {{ floor($p->elapsed_seconds / 60) }} daq {{ $p->elapsed_seconds % 60 }} son</small>
                    @else
                      <small class="text-muted">—</small>
                    @endif
                  </td>
                  <td>
                    @if($p->isClaimed())
                      <span class="dt-badge dt-badge--star">⭐ +{{ $p->reward_points_earned }}</span>
                    @else
                      <span class="badge bg-info text-dark">Olish kutilmoqda</span>
                    @endif
                  </td>
                  <td><small class="text-muted">{{ $p->completed_at?->diffForHumans() }}</small></td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <p class="text-muted small mb-0">Hozircha bajarilgan vazifalar yo‘q.</p>
      @endif
    </div>
  </div>
</section>
@endsection

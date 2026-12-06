@extends('admin.layouts.main')

@section('title', 'Admin Harakatlari (Audit) | Super Admin')

@section('content')
<style>
  .au-section { padding: 20px 0 60px; }
  .au-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
  }
  .au-header h2 {
    font-size: 1.85rem;
    font-weight: 800;
    color: var(--admin-text-main);
    margin-bottom: 4px;
  }
  .au-header p { color: var(--admin-text-muted); font-size: 0.9rem; margin: 0; }

  .au-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
  }
  @media (max-width: 1200px) { .au-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 576px) { .au-kpi-grid { grid-template-columns: 1fr; } }

  .au-kpi {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 16px;
    padding: 18px 20px;
    position: relative;
    overflow: hidden;
  }
  .au-kpi::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; }
  .au-kpi--indigo::before { background: linear-gradient(90deg, #6366f1, #818cf8); }
  .au-kpi--danger::before { background: linear-gradient(90deg, #ef4444, #f97316); }
  .au-kpi--amber::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
  .au-kpi--emerald::before { background: linear-gradient(90deg, #10b981, #34d399); }
  .au-kpi-val { font-size: 1.75rem; font-weight: 800; color: var(--admin-text-main); line-height: 1.1; }
  .au-kpi-lbl { font-size: 0.84rem; font-weight: 600; color: var(--admin-text-muted); margin-top: 4px; }

  .au-card {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 24px;
  }
  .au-card h5 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--admin-text-main);
    margin: 0 0 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }
  .au-two-col {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
  }
  @media (max-width: 992px) { .au-two-col { grid-template-columns: 1fr; } }

  .au-log-item {
    border: 1px solid var(--admin-glass-border);
    background: var(--admin-bg);
    border-radius: 14px;
    padding: 14px 16px;
    margin-bottom: 10px;
  }
  .au-log-item--danger { border-left: 4px solid #ef4444; }
  .au-log-item--warning { border-left: 4px solid #f59e0b; }
  .au-log-item--info { border-left: 4px solid #6366f1; }

  .au-log-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    flex-wrap: wrap;
  }
  .au-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
  }
  .au-badge--danger { background: rgba(239,68,68,0.14); color: #dc2626; }
  .au-badge--warning { background: rgba(245,158,11,0.14); color: #d97706; }
  .au-badge--info { background: rgba(99,102,241,0.12); color: #4f46e5; }
  .au-badge--role { background: rgba(15,23,42,0.08); color: var(--admin-text-main); }

  .au-summary {
    font-size: 0.93rem;
    font-weight: 700;
    color: var(--admin-text-main);
    margin: 7px 0;
  }
  .au-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px 16px;
    font-size: 0.77rem;
    color: var(--admin-text-muted);
  }
  .au-meta strong { color: var(--admin-text-main); }
  .au-json {
    margin: 8px 0 0;
    padding: 10px 12px;
    border-radius: 10px;
    background: #0f172a;
    color: #e2e8f0;
    font-size: 0.74rem;
    overflow-x: auto;
    white-space: pre-wrap;
    word-break: break-word;
  }
  .au-staff-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 8px 10px;
    border-radius: 10px;
    font-size: 0.84rem;
  }
  .au-staff-row:hover { background: var(--admin-bg); }
</style>

<section class="au-section">
  <div class="container-fluid">

    <div class="au-header">
      <div>
        <h2><i class="mdi mdi-shield-account-outline text-primary me-1"></i> Admin Xatti-Harakatlari (Audit Jurnali)</h2>
        <p>Faqat Super Admin ko‘rishi mumkin: barcha admin, muharrir va moderatorlarning bloklash, donat tasdiqlash/bekor qilish, rol berish, imtihon/yangilik qo‘shish va boshqa barcha amallari.</p>
      </div>
      <div class="d-flex gap-2 flex-wrap">
        @if($schemaReady)
        <form method="POST" action="{{ route('admin.audit-logs.prune') }}" onsubmit="return confirm('90 kundan eski audit yozuvlari o‘chirilsinmi?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="btn btn-sm btn-outline-secondary">
            <i class="mdi mdi-broom me-1"></i> 90 kundan eskisini tozalash
          </button>
        </form>
        @endif
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-primary">
          <i class="mdi mdi-arrow-left me-1"></i> Dashboard
        </a>
      </div>
    </div>

    @if(! $schemaReady)
      <div class="alert alert-warning mb-4">
        <strong>Diqqat:</strong> <code>admin_audit_logs</code> jadvali hali yaratilmagan. Migratsiyani ishga tushiring.
      </div>
    @endif

    {{-- Top Summary --}}
    <div class="au-kpi-grid">
      <div class="au-kpi au-kpi--indigo">
        <div class="au-kpi-val">{{ number_format($summary['today_total']) }}</div>
        <div class="au-kpi-lbl">Bugungi admin amallari</div>
      </div>
      <div class="au-kpi au-kpi--emerald">
        <div class="au-kpi-val">{{ number_format($summary['week_total']) }}</div>
        <div class="au-kpi-lbl">Oxirgi 7 kundagi barcha amallar</div>
      </div>
      <div class="au-kpi au-kpi--danger">
        <div class="au-kpi-val" style="color:#dc2626;">{{ number_format($summary['week_danger']) }}</div>
        <div class="au-kpi-lbl">Muhim / Xavfli amallar (7 kun)</div>
      </div>
      <div class="au-kpi au-kpi--amber">
        <div class="au-kpi-val">{{ number_format($summary['all_total']) }}</div>
        <div class="au-kpi-lbl">Jami qayd etilgan tarix</div>
      </div>
    </div>

    {{-- Top Active Staff & Categories (7d) --}}
    @if($topActors->isNotEmpty() || $categoryStats->isNotEmpty())
    <div class="au-two-col">
      <div class="au-card">
        <h5><span><i class="mdi mdi-account-tie-outline text-primary me-1"></i> Eng Faol Xodimlar (7 kun)</span></h5>
        @forelse($topActors as $act)
          <a href="{{ route('admin.audit-logs.index', ['actor_id' => $act->actor_id]) }}" class="au-staff-row text-decoration-none">
            <div>
              <strong style="color:var(--admin-text-main);">{{ $act->actor_name }}</strong>
              <span class="au-badge au-badge--role ms-1">{{ $act->actor_role }}</span>
            </div>
            <span class="au-badge au-badge--info">{{ number_format($act->actions_count) }} amal</span>
          </a>
        @empty
          <p class="text-muted small mb-0">Hozircha ma’lumot yo‘q.</p>
        @endforelse
      </div>

      <div class="au-card">
        <h5><span><i class="mdi mdi-shape-outline text-success me-1"></i> Bo‘limlar Kesimida (7 kun)</span></h5>
        @forelse($categoryStats as $cs)
          @php $meta = $categories[$cs->category] ?? ['label' => $cs->category, 'icon' => 'mdi-circle-small', 'color' => '#64748b']; @endphp
          <a href="{{ route('admin.audit-logs.index', ['category' => $cs->category]) }}" class="au-staff-row text-decoration-none">
            <span style="color:var(--admin-text-main); font-weight:600;">
              <i class="mdi {{ $meta['icon'] }} me-1" style="color:{{ $meta['color'] }};"></i>{{ $meta['label'] }}
            </span>
            <span class="au-badge au-badge--role">{{ number_format($cs->total) }}</span>
          </a>
        @empty
          <p class="text-muted small mb-0">Hozircha ma’lumot yo‘q.</p>
        @endforelse
      </div>
    </div>
    @endif

    {{-- Main Audit Feed --}}
    <div class="au-card">
      <h5>
        <span><i class="mdi mdi-format-list-bulleted-type text-primary me-1"></i> Barcha Xatti-Harakatlar Jurnali</span>
      </h5>

      <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="row g-2 mb-3">
        <div class="col-md-3">
          <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm"
                 placeholder="Qidiruv (ism, amal, sabab, IP)...">
        </div>
        <div class="col-6 col-md-2">
          <select name="actor_id" class="form-select form-select-sm">
            <option value="">Barcha xodimlar</option>
            @foreach($staffUsers as $su)
              <option value="{{ $su->id }}" {{ $actorId === $su->id ? 'selected' : '' }}>
                {{ $su->name }} ({{ $su->roleRelation?->label ?? $su->role }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-6 col-md-2">
          <select name="category" class="form-select form-select-sm">
            <option value="">Barcha bo‘limlar</option>
            @foreach($categories as $key => $meta)
              <option value="{{ $key }}" {{ $category === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-6 col-md-2">
          <select name="severity" class="form-select form-select-sm">
            <option value="">Barcha darajalar</option>
            <option value="danger" {{ $severity === 'danger' ? 'selected' : '' }}>Muhim / Xavfli</option>
            <option value="warning" {{ $severity === 'warning' ? 'selected' : '' }}>Ogohlantirish</option>
            <option value="info" {{ $severity === 'info' ? 'selected' : '' }}>Oddiy</option>
          </select>
        </div>
        <div class="col-6 col-md-2">
          <input type="date" name="date_from" value="{{ $dateFrom }}" class="form-control form-control-sm" title="Sanadan">
        </div>
        <div class="col-12 col-md-1 d-flex gap-1">
          <button type="submit" class="btn btn-sm btn-primary flex-grow-1">OK</button>
          @if($q !== '' || $actorId > 0 || $category !== '' || $severity !== '' || $dateFrom !== '' || $dateTo !== '')
            <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-sm btn-light" title="Tozalash">×</a>
          @endif
        </div>
      </form>

      @if($logs && $logs->isNotEmpty())
        @foreach($logs as $log)
          @php
            $catMeta = $log->categoryMeta();
            $sevClass = match ($log->severity) {
              'danger' => 'au-log-item--danger',
              'warning' => 'au-log-item--warning',
              default => 'au-log-item--info',
            };
            $sevBadge = match ($log->severity) {
              'danger' => ['au-badge--danger', 'Muhim'],
              'warning' => ['au-badge--warning', 'O‘zgarish'],
              default => ['au-badge--info', 'Amal'],
            };
          @endphp
          <div class="au-log-item {{ $sevClass }}">
            <div class="au-log-top">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="au-badge {{ $sevBadge[0] }}">{{ $sevBadge[1] }}</span>
                <span class="au-badge" style="background:{{ $catMeta['color'] }}18; color:{{ $catMeta['color'] }};">
                  <i class="mdi {{ $catMeta['icon'] }}"></i> {{ $catMeta['label'] }}
                </span>
                <strong style="font-size:0.86rem; color:var(--admin-text-main);">
                  {{ $log->actor_name }}
                </strong>
                <span class="au-badge au-badge--role">{{ $log->actor?->roleRelation?->label ?? $log->actor_role }}</span>
              </div>
              <div style="font-size:0.76rem; color:var(--admin-text-muted); white-space:nowrap;">
                <strong>{{ $log->created_at?->format('d.m.Y H:i:s') }}</strong> ({{ $log->created_at?->diffForHumans() }})
              </div>
            </div>

            <div class="au-summary">{{ $log->summary }}</div>

            <div class="au-meta">
              <span><i class="mdi mdi-web"></i> <strong>{{ $log->method }}</strong> {{ \Illuminate\Support\Str::limit($log->url, 80) }}</span>
              @if($log->target_type)
                <span><i class="mdi mdi-target"></i> {{ $log->target_type }}{{ $log->target_id ? ' #'.$log->target_id : '' }}</span>
              @endif
              @if($log->ip_address)
                <span><i class="mdi mdi-ip-network-outline"></i> {{ $log->ip_address }} ({{ $log->device_type ?: 'desktop' }})</span>
              @endif
              <span><i class="mdi mdi-code-tags"></i> {{ $log->action }}</span>
            </div>

            @if(! empty($log->details))
              <details class="mt-2">
                <summary style="cursor:pointer; font-size:0.76rem; font-weight:600; color:#6366f1;">Batafsil yuborilgan ma’lumotlar</summary>
                <pre class="au-json">{{ json_encode($log->details, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
              </details>
            @endif
          </div>
        @endforeach

        <div class="mt-3">
          {{ $logs->links() }}
        </div>
      @else
        <div class="text-center py-5 text-muted">
          <i class="mdi mdi-shield-check-outline" style="font-size:2.4rem; color:#6366f1;"></i>
          <p class="mt-2 mb-0 fw-semibold">Hozircha bu filtr bo‘yicha admin harakatlari qayd etilmagan.</p>
        </div>
      @endif
    </div>

  </div>
</section>
@endsection

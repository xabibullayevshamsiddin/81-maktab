@extends('admin.layouts.main')

@section('title', 'Analitika va Xatoliklar | Admin Panel')

@section('content')
<style>
  .an-section { padding: 20px 0 60px; }
  .an-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 24px;
  }
  .an-header h2 {
    font-size: 1.85rem;
    font-weight: 800;
    color: var(--admin-text-main);
    margin-bottom: 4px;
  }
  .an-header p { color: var(--admin-text-muted); font-size: 0.9rem; margin: 0; }

  .an-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 24px;
  }
  @media (max-width: 1200px) { .an-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 576px) { .an-kpi-grid { grid-template-columns: 1fr; } }

  .an-kpi-card {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 16px;
    padding: 20px;
    position: relative;
    overflow: hidden;
  }
  .an-kpi-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 3px;
  }
  .an-kpi-card--danger::before { background: linear-gradient(90deg, #ef4444, #f97316); }
  .an-kpi-card--indigo::before { background: linear-gradient(90deg, #6366f1, #818cf8); }
  .an-kpi-card--emerald::before { background: linear-gradient(90deg, #10b981, #34d399); }
  .an-kpi-card--amber::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
  .an-kpi-val { font-size: 1.8rem; font-weight: 800; color: var(--admin-text-main); line-height: 1.1; }
  .an-kpi-lbl { font-size: 0.85rem; font-weight: 600; color: var(--admin-text-muted); margin: 4px 0 10px; }
  .an-kpi-meta {
    font-size: 0.77rem;
    color: var(--admin-text-muted);
    padding-top: 10px;
    border-top: 1px solid var(--admin-border-subtle);
    line-height: 1.5;
  }
  .an-kpi-meta strong { color: var(--admin-text-main); }

  .an-card {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 24px;
  }
  .an-card-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }
  .an-card-head h5 {
    font-size: 1rem;
    font-weight: 700;
    color: var(--admin-text-main);
    margin: 0;
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .an-charts-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.8fr) minmax(0, 1fr);
    gap: 20px;
  }
  @media (max-width: 992px) { .an-charts-grid { grid-template-columns: 1fr; } }

  .an-two-col {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
  }
  @media (max-width: 992px) { .an-two-col { grid-template-columns: 1fr; } }

  .an-err-item {
    border: 1px solid var(--admin-glass-border);
    background: var(--admin-bg);
    border-radius: 14px;
    padding: 16px;
    margin-bottom: 12px;
    transition: border-color 0.2s ease;
  }
  .an-err-item--critical { border-left: 4px solid #ef4444; }
  .an-err-item--warning { border-left: 4px solid #f59e0b; }
  .an-err-item--resolved { opacity: 0.72; border-left: 4px solid #10b981; }

  .an-err-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-wrap: wrap;
  }
  .an-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 9px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
  }
  .an-badge--500 { background: rgba(239,68,68,0.14); color: #dc2626; }
  .an-badge--warn { background: rgba(245,158,11,0.14); color: #d97706; }
  .an-badge--ok { background: rgba(16,185,129,0.14); color: #059669; }
  .an-badge--info { background: rgba(99,102,241,0.12); color: #4f46e5; }
  .an-badge--count { background: rgba(15,23,42,0.09); color: var(--admin-text-main); }

  .an-err-msg {
    font-family: ui-monospace, SFMono-Regular, Menlo, Consolas, monospace;
    font-size: 0.82rem;
    color: var(--admin-text-main);
    margin: 8px 0;
    word-break: break-word;
  }
  .an-err-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 10px 16px;
    font-size: 0.77rem;
    color: var(--admin-text-muted);
  }
  .an-err-meta strong { color: var(--admin-text-main); }
  .an-trace-pre {
    margin: 10px 0 0;
    padding: 12px;
    border-radius: 10px;
    background: #0f172a;
    color: #e2e8f0;
    font-size: 0.74rem;
    line-height: 1.5;
    overflow-x: auto;
    white-space: pre-wrap;
    word-break: break-word;
  }
  .an-mini-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    padding: 9px 10px;
    border-radius: 10px;
    font-size: 0.83rem;
  }
  .an-mini-row:hover { background: var(--admin-bg); }
  .an-mini-title {
    font-weight: 600;
    color: var(--admin-text-main);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    min-width: 0;
  }
  .an-mini-sub {
    font-size: 0.75rem;
    color: var(--admin-text-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
</style>

<section class="an-section">
  <div class="container-fluid">

    {{-- Header + Period Switcher --}}
    <div class="an-header">
      <div>
        <h2><i class="mdi mdi-chart-box-outline text-primary me-1"></i> Analitika va Xatoliklar Markazi</h2>
        <p>Tizim xatoliklari, qaysi foydalanuvchida qanday muammo chiqqani, tashriflar, qurilmalar va jonli harakatlar tahlili.</p>
      </div>
      <div class="d-flex align-items-center gap-2 flex-wrap">
        <div class="btn-group btn-group-sm" role="group" aria-label="Davr">
          @foreach([7 => '7 kun', 14 => '14 kun', 30 => '30 kun'] as $d => $label)
            <a href="{{ route('admin.analytics.index', array_merge(request()->query(), ['days' => $d])) }}"
               class="btn {{ $periodDays === $d ? 'btn-primary' : 'btn-outline-primary' }}"
               style="font-weight:600;">{{ $label }}</a>
          @endforeach
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-secondary">
          <i class="mdi mdi-arrow-left me-1"></i> Dashboard
        </a>
      </div>
    </div>

    @if(! $errorSchemaReady)
      <div class="alert alert-warning mb-4">
        <strong>Diqqat:</strong> <code>system_error_logs</code> jadvali hali yaratilmagan. Migratsiyani ishga tushiring (Sozlamalar → Bazani yangilash).
      </div>
    @endif

    {{-- Top 4 KPI Cards --}}
    <div class="an-kpi-grid">
      <div class="an-kpi-card an-kpi-card--danger">
        <div class="an-kpi-val" style="color: {{ $errorSummary['unresolved_critical'] > 0 ? '#dc2626' : '#059669' }};">
          {{ number_format($errorSummary['unresolved_total']) }}
        </div>
        <div class="an-kpi-lbl">Hal qilinmagan xatoliklar</div>
        <div class="an-kpi-meta">
          Kritik (500): <strong>{{ $errorSummary['unresolved_critical'] }}</strong> • Ogohlantirish (4xx): <strong>{{ $errorSummary['unresolved_warning'] }}</strong><br>
          Oxirgi 24 soatda: <strong>{{ number_format($errorSummary['last_24h_occurrences']) }}</strong> marta • Foydalanuvchilar (7k): <strong>{{ $errorSummary['affected_users_7d'] }}</strong>
        </div>
      </div>

      <div class="an-kpi-card an-kpi-card--indigo">
        <div class="an-kpi-val">{{ number_format($engagement['period_views']) }}</div>
        <div class="an-kpi-lbl">Tashriflar ({{ $periodDays }} kun)</div>
        <div class="an-kpi-meta">
          Noyob mehmonlar: <strong>{{ number_format($engagement['period_uniques']) }}</strong><br>
          Yangi a'zolar: <strong>+{{ number_format($engagement['period_new_users']) }}</strong> • 24s faol a'zo: <strong>{{ number_format($engagement['active_users_24h']) }}</strong>
        </div>
      </div>

      <div class="an-kpi-card an-kpi-card--emerald">
        @php
          $totalDevices = max(1, $devices['mobile'] + $devices['desktop'] + $devices['tablet']);
          $mobilePct = (int) round(($devices['mobile'] / $totalDevices) * 100);
          $desktopPct = (int) round(($devices['desktop'] / $totalDevices) * 100);
          $tabletPct = (int) round(($devices['tablet'] / $totalDevices) * 100);
        @endphp
        <div class="an-kpi-val">{{ $mobilePct }}% <span style="font-size:0.95rem; font-weight:600; color:var(--admin-text-muted);">mobil</span></div>
        <div class="an-kpi-lbl">Qurilmalar ulushi ({{ $periodDays }} kun)</div>
        <div class="an-kpi-meta">
          Telefon: <strong>{{ number_format($devices['mobile']) }}</strong> ({{ $mobilePct }}%)<br>
          Kompyuter: <strong>{{ number_format($devices['desktop']) }}</strong> ({{ $desktopPct }}%) • Planshet: <strong>{{ $devices['tablet'] }}</strong> ({{ $tabletPct }}%)
        </div>
      </div>

      <div class="an-kpi-card an-kpi-card--amber">
        <div class="an-kpi-val">{{ number_format($engagement['period_exam_submissions'] + $engagement['period_chat_messages'] + $engagement['period_comments']) }}</div>
        <div class="an-kpi-lbl">Platforma faolligi ({{ $periodDays }} kun)</div>
        <div class="an-kpi-meta">
          Imtihonlar: <strong>{{ number_format($engagement['period_exam_submissions']) }}</strong> • Izohlar: <strong>{{ number_format($engagement['period_comments']) }}</strong><br>
          Global Chat: <strong>{{ number_format($engagement['period_chat_messages']) }}</strong> • AI savollar: <strong>{{ number_format($engagement['period_ai_questions']) }}</strong>
        </div>
      </div>
    </div>

    {{-- Charts Row --}}
    <div class="an-charts-grid">
      <div class="an-card">
        <div class="an-card-head">
          <h5><i class="mdi mdi-chart-line text-primary"></i> Tashriflar va Xatoliklar Dinamikasi ({{ $periodDays }} kun)</h5>
          <span class="an-badge {{ $engagement['period_errors'] > 0 ? 'an-badge--500' : 'an-badge--ok' }}">
            {{ $periodDays }} kunda xatolar: {{ number_format($engagement['period_errors']) }}
          </span>
        </div>
        <div style="position:relative; height:260px;">
          <canvas id="analytics-timeline-chart"></canvas>
        </div>
      </div>

      <div class="an-card">
        <div class="an-card-head">
          <h5><i class="mdi mdi-devices text-success"></i> Qurilmalar va Harakat Turlari</h5>
        </div>
        <div style="position:relative; height:170px; margin-bottom:14px;">
          <canvas id="analytics-devices-chart"></canvas>
        </div>
        <div style="display:flex; flex-wrap:wrap; gap:6px;">
          @foreach($activityByType->take(6) as $actType)
            <span class="an-badge an-badge--info">{{ $actType['label'] }}: {{ $actType['total'] }}</span>
          @endforeach
        </div>
      </div>
    </div>

    {{-- Tizim Xatoliklari Jurnali --}}
    <div class="an-card" id="error-logs">
      <div class="an-card-head">
        <h5>
          <i class="mdi mdi-alert-octagon-outline text-danger"></i>
          Oxirgi Tizim Xatoliklari (Avtomatik yoziladi)
        </h5>
        @if($errorSchemaReady && ($errorSummary['total_404'] > 0 || $errorSummary['resolved_total'] > 0))
          <div class="d-flex align-items-center gap-2 flex-wrap">
            @if($errorSummary['total_404'] > 0)
              <form method="POST" action="{{ route('admin.analytics.errors.clear-404') }}" onsubmit="return confirm('Barcha 404 yozuvlari tozalansinmi? (500 va boshqa muhim xatolar saqlanib qoladi)');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-warning text-dark">
                  <i class="mdi mdi-filter-remove-outline me-1"></i> 404 larni tozalash ({{ $errorSummary['total_404'] }})
                </button>
              </form>
            @endif
            @if($errorSummary['resolved_total'] > 0)
              <form method="POST" action="{{ route('admin.analytics.errors.clear-resolved') }}" onsubmit="return confirm('Barcha hal qilingan xatolik yozuvlari o‘chirilsinmi?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-sm btn-outline-danger">
                  <i class="mdi mdi-broom me-1"></i> Hal qilinganlarni tozalash ({{ $errorSummary['resolved_total'] }})
                </button>
              </form>
            @endif
          </div>
        @endif
      </div>

      {{-- Filters --}}
      <form method="GET" action="{{ route('admin.analytics.index') }}" class="row g-2 mb-3">
        <input type="hidden" name="days" value="{{ $periodDays }}">
        <div class="col-md-5">
          <input type="text" name="q" value="{{ $errorQuery }}" class="form-control form-control-sm"
                 placeholder="Xato matni, URL, fayl, IP yoki foydalanuvchi bo‘yicha qidirish...">
        </div>
        <div class="col-6 col-md-2">
          <select name="level" class="form-select form-select-sm">
            <option value="all" {{ $errorLevel === 'all' ? 'selected' : '' }}>Barcha darajalar</option>
            <option value="critical" {{ $errorLevel === 'critical' ? 'selected' : '' }}>Kritik (500+)</option>
            <option value="warning" {{ $errorLevel === 'warning' ? 'selected' : '' }}>Ogohlantirish (4xx)</option>
          </select>
        </div>
        <div class="col-6 col-md-3">
          <select name="status" class="form-select form-select-sm">
            <option value="unresolved" {{ $errorStatus === 'unresolved' ? 'selected' : '' }}>Hal qilinmaganlar ({{ $errorSummary['unresolved_total'] }})</option>
            <option value="resolved" {{ $errorStatus === 'resolved' ? 'selected' : '' }}>Hal qilinganlar ({{ $errorSummary['resolved_total'] }})</option>
            <option value="all" {{ $errorStatus === 'all' ? 'selected' : '' }}>Barchasi</option>
          </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
          <button type="submit" class="btn btn-sm btn-primary flex-grow-1">Filtrlash</button>
          @if($errorQuery !== '' || $errorLevel !== 'all' || $errorStatus !== 'unresolved')
            <a href="{{ route('admin.analytics.index', ['days' => $periodDays]) }}" class="btn btn-sm btn-light" title="Tozalash">×</a>
          @endif
        </div>
      </form>

      @if($errorLogs && $errorLogs->isNotEmpty())
        @foreach($errorLogs as $err)
          @php
            $is500 = $err->status_code >= 500;
            $itemClass = $err->is_resolved
              ? 'an-err-item--resolved'
              : ($is500 ? 'an-err-item--critical' : 'an-err-item--warning');
          @endphp
          <div class="an-err-item {{ $itemClass }}">
            <div class="an-err-top">
              <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="an-badge {{ $is500 ? 'an-badge--500' : 'an-badge--warn' }}">
                  HTTP {{ $err->status_code }}
                </span>
                <strong style="font-size:0.9rem; color:var(--admin-text-main);">{{ $err->shortClass() }}</strong>
                <span class="an-badge an-badge--count">×{{ number_format($err->occurrences_count) }} marta</span>
                @if($err->is_resolved)
                  <span class="an-badge an-badge--ok"><i class="mdi mdi-check"></i> Hal qilindi</span>
                @endif
              </div>

              <div class="d-flex align-items-center gap-1">
                <form method="POST" action="{{ route('admin.analytics.errors.resolve', $err) }}">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn btn-sm {{ $err->is_resolved ? 'btn-outline-secondary' : 'btn-outline-success' }}" style="font-size:0.74rem; padding:3px 9px;">
                    <i class="mdi {{ $err->is_resolved ? 'mdi-restore' : 'mdi-check-circle-outline' }}"></i>
                    {{ $err->is_resolved ? 'Qayta ochish' : 'Hal qilindi' }}
                  </button>
                </form>
                <form method="POST" action="{{ route('admin.analytics.errors.destroy', $err) }}" onsubmit="return confirm('Bu xatolik yozuvi o‘chirilsinmi?');">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-sm btn-outline-danger" style="font-size:0.74rem; padding:3px 8px;" title="O‘chirish">
                    <i class="mdi mdi-delete-outline"></i>
                  </button>
                </form>
              </div>
            </div>

            <div class="an-err-msg">{{ $err->message }}</div>

            <div class="an-err-meta">
              <span>
                <i class="mdi mdi-account-outline"></i>
                <strong>
                  @if($err->user)
                    {{ $err->user->name }} (#{{ $err->user->id }}{{ $err->user->roleRelation?->label ? ' · '.$err->user->roleRelation->label : '' }})
                  @else
                    Mehmon / CLI
                  @endif
                </strong>
              </span>
              <span>
                <i class="mdi mdi-web"></i>
                <strong>{{ $err->method ?: 'GET' }}</strong> {{ \Illuminate\Support\Str::limit((string) $err->url, 85) }}
              </span>
              <span><i class="mdi mdi-file-code-outline"></i> {{ $err->shortFile() }}</span>
              @if($err->ip_address)
                <span><i class="mdi mdi-ip-network-outline"></i> {{ $err->ip_address }} ({{ $err->device_type ?: 'unknown' }})</span>
              @endif
              <span><i class="mdi mdi-clock-outline"></i> Oxirgi: <strong>{{ $err->last_seen_at?->diffForHumans() }}</strong> ({{ $err->last_seen_at?->format('d.m.Y H:i') }})</span>
              @if($err->is_resolved && $err->resolver)
                <span><i class="mdi mdi-check-decagram text-success"></i> {{ $err->resolver->name }} ({{ $err->resolved_at?->format('d.m H:i') }})</span>
              @endif
            </div>

            @if(! empty($err->trace_excerpt))
              <details class="mt-2">
                <summary style="cursor:pointer; font-size:0.78rem; font-weight:600; color:#6366f1;">Texnik tafsilot (Stack Trace)</summary>
                <pre class="an-trace-pre">{{ $err->trace_excerpt }}</pre>
              </details>
            @endif
          </div>
        @endforeach

        <div class="mt-3">
          {{ $errorLogs->links() }}
        </div>
      @else
        <div class="text-center py-5 text-muted">
          <i class="mdi mdi-check-decagram-outline" style="font-size:2.4rem; color:#10b981;"></i>
          <p class="mt-2 mb-0 fw-semibold">Bu filtr bo‘yicha xatolik topilmadi — tizim barqaror ishlamoqda!</p>
        </div>
      @endif
    </div>

    {{-- Bottom Analytics Tables --}}
    <div class="an-two-col">
      {{-- Live User Activity Stream --}}
      <div class="an-card">
        <div class="an-card-head">
          <h5><i class="mdi mdi-pulse text-primary"></i> Oxirgi Foydalanuvchi Harakatlari (Jonli oqim)</h5>
        </div>
        @forelse($recentActivities as $act)
          <div class="an-mini-row">
            <div style="min-width:0; flex:1;">
              <div class="an-mini-title">
                {{ $act->user?->name ?? 'Foydalanuvchi' }}
                @if($act->user?->roleRelation?->label)
                  <span style="font-size:0.72rem; font-weight:600; color:#6366f1;">({{ $act->user->roleRelation->label }})</span>
                @endif
              </div>
              <div class="an-mini-sub">{{ $act->description ?: (App\Models\UserActivity::TYPES[$act->type]['label'] ?? $act->type) }}</div>
            </div>
            <div class="text-end" style="white-space:nowrap;">
              <span class="an-badge an-badge--count">{{ $act->device_type ?: 'desktop' }}</span>
              <div style="font-size:0.72rem; color:var(--admin-text-muted); margin-top:2px;">{{ $act->occurred_at?->diffForHumans() }}</div>
            </div>
          </div>
        @empty
          <p class="text-muted text-center py-4 mb-0">Hozircha faollik qaydlari yo‘q.</p>
        @endforelse
      </div>

      {{-- Top Error URLs & Top Content --}}
      <div>
        @if($topErrorUrls->isNotEmpty())
        <div class="an-card">
          <div class="an-card-head">
            <h5><i class="mdi mdi-link-variant-off text-danger"></i> Eng Ko‘p Xato Chiqqan Sahifalar</h5>
          </div>
          @foreach($topErrorUrls as $u)
            <div class="an-mini-row">
              <div style="min-width:0; flex:1;">
                <div class="an-mini-title">{{ \Illuminate\Support\Str::limit((string) $u->url, 55) }}</div>
                <div class="an-mini-sub">HTTP {{ $u->status_code }} • {{ $u->groups_count }} xil xato</div>
              </div>
              <span class="an-badge {{ $u->status_code >= 500 ? 'an-badge--500' : 'an-badge--warn' }}">×{{ $u->hits }}</span>
            </div>
          @endforeach
        </div>
        @endif

        <div class="an-card">
          <div class="an-card-head">
            <h5><i class="mdi mdi-trophy-outline text-warning"></i> Eng Mashhur Kontent &amp; Imtihonlar</h5>
          </div>

          <div style="font-size:0.75rem; font-weight:700; color:var(--admin-text-muted); text-transform:uppercase; margin-bottom:6px;">TOP Yangiliklar</div>
          @foreach($topPosts as $p)
            <div class="an-mini-row">
              <div class="an-mini-title">{{ \Illuminate\Support\Str::limit($p->title, 50) }}</div>
              <span class="an-badge an-badge--info">{{ number_format($p->views ?? 0) }} ko‘rish</span>
            </div>
          @endforeach

          @if($topExams->isNotEmpty())
          <div style="font-size:0.75rem; font-weight:700; color:var(--admin-text-muted); text-transform:uppercase; margin:14px 0 6px;">TOP Imtihonlar</div>
          @foreach($topExams as $ex)
            <div class="an-mini-row">
              <div class="an-mini-title">{{ \Illuminate\Support\Str::limit($ex->title, 50) }}</div>
              <span class="an-badge an-badge--ok">{{ number_format($ex->results_count) }} natija</span>
            </div>
          @endforeach
          @endif

          @if($topGames->isNotEmpty())
          <div style="font-size:0.75rem; font-weight:700; color:var(--admin-text-muted); text-transform:uppercase; margin:14px 0 6px;">TOP Ta’limiy O‘yinlar</div>
          @foreach($topGames as $g)
            <div class="an-mini-row">
              <div class="an-mini-title">{{ \Illuminate\Support\Str::limit($g->title, 50) }}</div>
              <span class="an-badge an-badge--count">{{ number_format($g->plays_count) }} o‘yin</span>
            </div>
          @endforeach
          @endif
        </div>
      </div>
    </div>

  </div>
</section>
@endsection

@section('page_scripts')
<script src="{{ app_public_asset('panel-assets/js/Chart.min.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (typeof Chart === 'undefined') return;

  var timeline = @json($timeline);
  var tCanvas = document.getElementById('analytics-timeline-chart');
  if (tCanvas) {
    new Chart(tCanvas.getContext('2d'), {
      type: 'line',
      data: {
        labels: timeline.map(function (r) { return r.label; }),
        datasets: [
          {
            label: "Ko'rishlar",
            data: timeline.map(function (r) { return r.views; }),
            borderColor: '#6366f1',
            backgroundColor: 'rgba(99, 102, 241, 0.12)',
            borderWidth: 2.5,
            fill: true,
            tension: 0.35,
          },
          {
            label: "Noyob mehmonlar",
            data: timeline.map(function (r) { return r.uniques; }),
            borderColor: '#10b981',
            borderDash: [4, 4],
            borderWidth: 2,
            fill: false,
            tension: 0.35,
          },
          {
            label: "Tizim xatoliklari",
            data: timeline.map(function (r) { return r.errors; }),
            borderColor: '#ef4444',
            backgroundColor: 'rgba(239, 68, 68, 0.16)',
            borderWidth: 2.2,
            fill: true,
            tension: 0.25,
          }
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'top', align: 'end' } },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#94a3b8' } },
          y: { beginAtZero: true, grid: { color: 'rgba(148,163,184,0.12)' }, ticks: { color: '#94a3b8', precision: 0 } },
        },
        interaction: { intersect: false, mode: 'index' },
      },
    });
  }

  var dCanvas = document.getElementById('analytics-devices-chart');
  if (dCanvas) {
    var devices = @json($devices);
    new Chart(dCanvas.getContext('2d'), {
      type: 'doughnut',
      data: {
        labels: ['Mobil', 'Kompyuter', 'Planshet'],
        datasets: [{
          data: [devices.mobile || 0, devices.desktop || 0, devices.tablet || 0],
          backgroundColor: ['#10b981', '#6366f1', '#f59e0b'],
          borderWidth: 0,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { position: 'right' } },
        cutout: '65%',
      },
    });
  }
});
</script>
@endsection

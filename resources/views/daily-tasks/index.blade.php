@php
  $uzMonths = [
    1 => 'yanvar', 2 => 'fevral', 3 => 'mart', 4 => 'aprel', 5 => 'may', 6 => 'iyun',
    7 => 'iyul', 8 => 'avgust', 9 => 'sentabr', 10 => 'oktabr', 11 => 'noyabr', 12 => 'dekabr',
  ];
  $dateHeading = $isToday
      ? 'Bugun'
      : ($selectedDate->day . '-' . ($uzMonths[$selectedDate->month] ?? ''));
  $subDateLabel = $selectedDate->day . '-' . ($uzMonths[$selectedDate->month] ?? '') . ', ' . $selectedDate->year;
@endphp

<x-layouts.main title="Kunlik Vazifalar">
@push('page_styles')
<style>
  .dq-page {
    padding: 120px 0 80px;
    min-height: 85vh;
  }
  @media (max-width: 991px) {
    .dq-page { padding-top: 94px; }
  }

  .dq-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 330px;
    gap: 24px;
    align-items: start;
  }
  @media (max-width: 1024px) {
    .dq-layout { grid-template-columns: 1fr; }
  }

  /* Main Board Container */
  .dq-board {
    background: var(--surface, rgba(255, 255, 255, 0.94));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.22));
    border-radius: 26px;
    padding: 24px;
    box-shadow: 0 18px 45px rgba(15, 23, 42, 0.08);
  }
  [data-theme="dark"] .dq-board {
    background: rgba(15, 23, 42, 0.72);
    border-color: rgba(148, 163, 184, 0.16);
  }

  /* Top Bar (Today + Star Counter + Streak) */
  .dq-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }
  .dq-title-wrap { display:flex; align-items:baseline; gap:10px; flex-wrap:wrap; }
  .dq-title {
    font-size: 2rem;
    font-weight: 900;
    margin: 0;
    letter-spacing: -0.02em;
    color: var(--text, #0f172a);
  }
  .dq-date-sub {
    font-size: 0.86rem;
    font-weight: 600;
    color: var(--muted, #64748b);
  }
  .dq-top-pills {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
  }
  .dq-star-summary {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px 6px 8px;
    border-radius: 999px;
    background: rgba(245, 158, 11, 0.14);
    border: 1px solid rgba(245, 158, 11, 0.32);
    font-weight: 800;
    font-size: 0.95rem;
    color: var(--text, #0f172a);
  }
  .dq-star-orb {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #fff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 0.88rem;
    box-shadow: 0 4px 12px rgba(245, 158, 11, 0.4);
  }
  .dq-streak-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 13px;
    border-radius: 999px;
    background: rgba(249, 115, 22, 0.14);
    border: 1px solid rgba(249, 115, 22, 0.3);
    color: #ea580c;
    font-weight: 800;
    font-size: 0.86rem;
  }
  [data-theme="dark"] .dq-streak-pill { color: #fb923c; }

  /* 7-Day Calendar Strip with Circular Progress Rings */
  .dq-week {
    display: grid;
    grid-template-columns: repeat(7, minmax(0, 1fr));
    gap: 8px;
    margin-bottom: 24px;
    padding-bottom: 18px;
    border-bottom: 1px solid var(--border, rgba(148, 163, 184, 0.16));
  }
  .dq-day {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 7px;
    text-decoration: none;
    color: inherit;
    transition: transform 0.18s ease;
  }
  .dq-day:hover { transform: translateY(-2px); }
  .dq-day-lbl {
    font-size: 0.74rem;
    font-weight: 700;
    color: var(--muted, #64748b);
    text-transform: uppercase;
  }
  .dq-ring-wrap {
    position: relative;
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .dq-ring-svg {
    position: absolute;
    inset: 0;
    transform: rotate(-90deg);
  }
  .dq-ring-bg {
    fill: none;
    stroke: rgba(148, 163, 184, 0.25);
    stroke-width: 3.5;
  }
  .dq-ring-fg {
    fill: none;
    stroke-width: 3.5;
    stroke-linecap: round;
    transition: stroke-dashoffset 0.4s ease;
  }
  .dq-day-num {
    position: relative;
    z-index: 2;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.92rem;
    color: var(--text, #0f172a);
  }
  .dq-day.is-selected .dq-day-num {
    background: linear-gradient(135deg, #0ea5e9, #2563eb);
    color: #fff;
    box-shadow: 0 6px 14px rgba(37, 99, 235, 0.35);
  }

  /* Today's Tasks Progress Row */
  .dq-prog-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
  }
  .dq-prog-head h2 {
    font-size: 1.15rem;
    font-weight: 800;
    margin: 0;
    color: var(--text, #0f172a);
  }
  .dq-prog-count {
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--muted, #64748b);
  }
  .dq-master-bar-row {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 24px;
  }
  .dq-master-track {
    position: relative;
    flex: 1;
    height: 12px;
    border-radius: 999px;
    background: rgba(148, 163, 184, 0.22);
    overflow: visible;
  }
  .dq-master-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #38bdf8, #3b82f6, #6366f1);
    transition: width 0.4s ease;
  }
  .dq-flame-node {
    position: absolute;
    top: 50%;
    left: 75%;
    transform: translate(-50%, -50%);
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, #fb7185, #f97316);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 0.82rem;
    box-shadow: 0 4px 12px rgba(249, 115, 22, 0.45);
    border: 2px solid var(--surface, #fff);
  }
  .dq-master-pct {
    font-weight: 800;
    font-size: 0.9rem;
    color: var(--text, #0f172a);
    min-width: 38px;
    text-align: right;
  }

  /* Task Cards */
  .dq-task-list {
    display: flex;
    flex-direction: column;
    gap: 16px;
  }
  .dq-task-card {
    background: var(--surface, #fff);
    border: 1px solid var(--border, rgba(148, 163, 184, 0.22));
    border-radius: 22px;
    padding: 18px;
    box-shadow: 0 8px 24px rgba(15, 23, 42, 0.05);
    transition: transform 0.2s ease, border-color 0.2s ease;
  }
  [data-theme="dark"] .dq-task-card {
    background: rgba(30, 41, 59, 0.65);
    border-color: rgba(148, 163, 184, 0.18);
  }
  .dq-task-card:hover { transform: translateY(-2px); border-color: rgba(99, 102, 241, 0.4); }
  .dq-task-card.is-claimed { opacity: 0.88; border-color: rgba(34, 197, 94, 0.4); }

  .dq-task-top {
    display: flex;
    align-items: flex-start;
    gap: 15px;
  }
  .dq-task-tile {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.6rem;
    color: #fff;
    flex-shrink: 0;
    box-shadow: 0 10px 22px rgba(15, 23, 42, 0.14);
  }
  @media (max-width: 576px) {
    .dq-task-tile { width: 52px; height: 52px; border-radius: 15px; font-size: 1.3rem; }
  }
  .dq-task-main { flex: 1; min-width: 0; }
  .dq-task-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 10px;
    margin-bottom: 4px;
  }
  .dq-task-name {
    font-size: 1.06rem;
    font-weight: 800;
    margin: 0;
    color: var(--text, #0f172a);
    line-height: 1.3;
  }
  .dq-reward-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 11px;
    border-radius: 10px;
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    color: #fff;
    font-weight: 800;
    font-size: 0.82rem;
    flex-shrink: 0;
    box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
  }
  .dq-task-sub {
    font-size: 0.85rem;
    color: var(--muted, #64748b);
    margin: 0 0 8px;
  }
  .dq-prize-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 10px;
    background: rgba(16, 185, 129, 0.12);
    border: 1px solid rgba(16, 185, 129, 0.28);
    color: #059669;
    font-size: 0.78rem;
    font-weight: 700;
    margin-bottom: 10px;
  }
  [data-theme="dark"] .dq-prize-tag { color: #34d399; }

  .dq-bar-row {
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .dq-bar-track {
    flex: 1;
    height: 10px;
    border-radius: 999px;
    background: rgba(148, 163, 184, 0.22);
    overflow: hidden;
  }
  .dq-bar-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, #16a34a, #22c55e, #4ade80);
    transition: width 0.35s ease;
  }
  .dq-bar-pct {
    font-size: 0.82rem;
    font-weight: 800;
    color: var(--text, #0f172a);
    min-width: 36px;
    text-align: right;
  }

  /* Task Actions & Built-in Timer */
  .dq-task-actions {
    margin-top: 14px;
    padding-top: 12px;
    border-top: 1px dashed var(--border, rgba(148, 163, 184, 0.2));
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .dq-btn-row { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
  .dq-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 12px;
    font-size: 0.82rem;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid var(--border, rgba(148, 163, 184, 0.3));
    background: transparent;
    color: var(--text, #0f172a);
    cursor: pointer;
    transition: all 0.18s ease;
  }
  .dq-btn:hover { border-color: #6366f1; color: #4f46e5; }
  [data-theme="dark"] .dq-btn:hover { color: #a5b4fc; }
  .dq-btn--primary {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    border-color: transparent;
    color: #fff !important;
  }
  .dq-btn--timer {
    background: linear-gradient(135deg, #0ea5e9, #2563eb);
    border-color: transparent;
    color: #fff !important;
  }
  .dq-btn--timer.is-running {
    background: linear-gradient(135deg, #f97316, #ef4444);
  }
  .dq-btn--claim {
    background: linear-gradient(135deg, #f59e0b, #ea580c);
    border-color: transparent;
    color: #fff !important;
    box-shadow: 0 6px 18px rgba(245, 158, 11, 0.38);
    animation: dqGlow 1.8s infinite;
  }
  @keyframes dqGlow {
    0%, 100% { transform: scale(1); }
    50% { transform: scale(1.03); }
  }
  .dq-claimed-chip {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 12px;
    border-radius: 12px;
    background: rgba(34, 197, 94, 0.14);
    color: #16a34a;
    font-weight: 800;
    font-size: 0.82rem;
  }
  [data-theme="dark"] .dq-claimed-chip { color: #4ade80; }

  .dq-proof-input {
    width: 100%;
    margin-top: 10px;
    padding: 8px 12px;
    border-radius: 12px;
    border: 1px solid var(--border, rgba(148, 163, 184, 0.32));
    background: rgba(148, 163, 184, 0.06);
    color: var(--text, #0f172a);
    font-size: 0.84rem;
  }

  /* Sidebar: My Stats + Leaderboard */
  .dq-side-card {
    background: var(--surface, rgba(255, 255, 255, 0.94));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.22));
    border-radius: 22px;
    padding: 20px;
    margin-bottom: 18px;
  }
  [data-theme="dark"] .dq-side-card {
    background: rgba(15, 23, 42, 0.72);
    border-color: rgba(148, 163, 184, 0.16);
  }
  .dq-side-title {
    font-size: 0.98rem;
    font-weight: 800;
    margin: 0 0 14px;
    color: var(--text, #0f172a);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .dq-stat-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 10px;
  }
  .dq-mini-stat {
    padding: 12px;
    border-radius: 14px;
    background: rgba(148, 163, 184, 0.08);
    text-align: center;
  }
  .dq-mini-val { font-size: 1.25rem; font-weight: 900; color: var(--text, #0f172a); }
  .dq-mini-lbl { font-size: 0.72rem; font-weight: 700; color: var(--muted, #64748b); margin-top: 2px; }

  .dq-lb-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 8px 10px;
    border-radius: 12px;
    margin-bottom: 6px;
    background: rgba(148, 163, 184, 0.06);
  }
  .dq-lb-rank {
    width: 26px;
    height: 26px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 0.76rem;
    background: rgba(99, 102, 241, 0.14);
    color: #4f46e5;
    flex-shrink: 0;
  }
  .dq-lb-rank--1 { background: linear-gradient(135deg, #fbbf24, #f59e0b); color: #fff; }
  .dq-lb-rank--2 { background: linear-gradient(135deg, #cbd5e1, #94a3b8); color: #fff; }
  .dq-lb-rank--3 { background: linear-gradient(135deg, #fdba74, #ea580c); color: #fff; }
  .dq-lb-name { font-size: 0.84rem; font-weight: 700; color: var(--text, #0f172a); flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .dq-lb-stars { font-size: 0.82rem; font-weight: 800; color: #f59e0b; white-space: nowrap; }
</style>
@endpush

<section class="dq-page" data-csrf="{{ csrf_token() }}" data-date="{{ $selectedDate->toDateString() }}">
  <div class="container">
    <div class="dq-layout">

      {{-- LEFT: MAIN DAILY TASKS BOARD --}}
      <div class="dq-board">
        <div class="dq-topbar">
          <div class="dq-title-wrap">
            <h1 class="dq-title">{{ $dateHeading }}</h1>
            <span class="dq-date-sub">{{ $subDateLabel }}</span>
            @if(! $isToday)
              <a href="{{ route('daily-tasks.index') }}" class="dq-btn" style="padding:4px 10px;font-size:0.74rem;">Bugunga qaytish</a>
            @endif
          </div>

          <div class="dq-top-pills">
            @if($userStat)
              <span class="dq-streak-pill" title="Ketma-ket kunlar">
                <i class="fa-solid fa-fire"></i>
                <span id="dq-streak-val">{{ $userStat->current_streak }}</span> kun
              </span>
            @endif
            <span class="dq-star-summary" title="Bugungi yulduzchalar">
              <span class="dq-star-orb"><i class="fa-solid fa-star"></i></span>
              <span><span id="dq-today-stars">{{ $snapshot['earned_stars_today'] }}</span>/{{ $snapshot['total_possible_stars'] }}</span>
            </span>
          </div>
        </div>

        {{-- 7-DAY CALENDAR STRIP --}}
        <div class="dq-week" role="navigation" aria-label="Haftalik kalendar">
          @php $circumference = 2 * 3.14159 * 21; @endphp
          @foreach($weekDays as $wd)
            @php
              $offset = $circumference * (1 - ($wd['percent'] / 100));
              $ringColor = $wd['percent'] >= 100
                  ? '#22c55e'
                  : ($wd['percent'] > 0 ? '#f97316' : 'transparent');
            @endphp
            <a href="{{ route('daily-tasks.index', ['date' => $wd['date']]) }}"
               class="dq-day {{ $wd['is_selected'] ? 'is-selected' : '' }}">
              <span class="dq-day-lbl">{{ $wd['label'] }}</span>
              <span class="dq-ring-wrap">
                <svg class="dq-ring-svg" viewBox="0 0 48 48" width="48" height="48">
                  <circle class="dq-ring-bg" cx="24" cy="24" r="21"></circle>
                  @if($wd['percent'] > 0)
                    <circle class="dq-ring-fg" cx="24" cy="24" r="21"
                      stroke="{{ $ringColor }}"
                      stroke-dasharray="{{ number_format($circumference, 2, '.', '') }}"
                      stroke-dashoffset="{{ number_format($offset, 2, '.', '') }}"></circle>
                  @endif
                </svg>
                <span class="dq-day-num">{{ $wd['day_num'] }}</span>
              </span>
            </a>
          @endforeach
        </div>

        {{-- TODAY'S TASKS HEADER + PROGRESS BAR --}}
        <div class="dq-prog-head">
          <h2>{{ $isToday ? 'Bugungi vazifalar' : $subDateLabel . ' vazifalari' }}</h2>
          <span class="dq-prog-count">{{ $snapshot['completed_tasks'] }}/{{ $snapshot['total_tasks'] }} vazifa</span>
        </div>

        <div class="dq-master-bar-row">
          <div class="dq-master-track">
            <div class="dq-master-fill" style="width: {{ $snapshot['overall_percent'] }}%;"></div>
            <span class="dq-flame-node" title="Kunlik marra">
              <i class="fa-solid fa-fire"></i>
            </span>
          </div>
          <span class="dq-master-pct">{{ $snapshot['overall_percent'] }}%</span>
        </div>

        @guest
          <div style="padding:14px 16px;border-radius:16px;background:rgba(79,70,229,0.1);border:1px solid rgba(79,70,229,0.28);margin-bottom:18px;display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
            <span style="font-size:0.88rem;font-weight:600;">Vazifalarni bajarib ⭐ yulduzcha va sovrinlar yig‘ish uchun tizimga kiring!</span>
            <a href="{{ route('login') }}" class="dq-btn dq-btn--primary">Kirish</a>
          </div>
        @endguest

        {{-- TASK CARDS --}}
        @if($snapshot['items']->isNotEmpty())
          <div class="dq-task-list">
            @foreach($snapshot['items'] as $item)
              @php
                /** @var \App\Models\DailyTask $t */
                $t = $item['task'];
                $cat = $t->categoryMeta();
                $tileColor = $t->accent_color ?: $cat['color'];
                $tileIcon = $t->icon ?: $cat['icon'];
                $actionUrl = $t->resolveActionUrl();
                $actionLabel = $t->resolveActionLabel();
                $elapsedMin = floor($item['elapsed_seconds'] / 60);
                $elapsedSec = $item['elapsed_seconds'] % 60;
              @endphp
              <article class="dq-task-card {{ $item['is_claimed'] ? 'is-claimed' : '' }}"
                data-task-id="{{ $t->id }}"
                data-has-timer="{{ $t->hasTimer() ? '1' : '0' }}"
                data-target-seconds="{{ $item['target_seconds'] }}"
                data-elapsed-seconds="{{ $item['elapsed_seconds'] }}"
                data-requires-proof="{{ $t->requires_proof ? '1' : '0' }}"
                data-tick-url="{{ route('daily-tasks.tick', $t) }}"
                data-step-url="{{ route('daily-tasks.step', $t) }}"
                data-claim-url="{{ route('daily-tasks.claim', $t) }}">
                <div class="dq-task-top">
                  <div class="dq-task-tile" style="background: linear-gradient(135deg, {{ $tileColor }}, {{ $tileColor }}cc);">
                    <i class="{{ $tileIcon }}"></i>
                  </div>

                  <div class="dq-task-main">
                    <div class="dq-task-head">
                      <h3 class="dq-task-name">{{ $t->title }}</h3>
                      <span class="dq-reward-pill">
                        <i class="fa-solid fa-star"></i> +{{ $t->reward_points }}
                      </span>
                    </div>

                    <p class="dq-task-sub">
                      @if($t->hasTimer())
                        <span class="js-task-status-text">
                          ⏱ {{ sprintf('%02d:%02d', $elapsedMin, $elapsedSec) }} / {{ $t->duration_minutes }}:00 daqiqa
                        </span>
                      @else
                        <span class="js-task-status-text">
                          Bajarildi: {{ $item['current_count'] }} / {{ $item['target_count'] }} {{ $t->target_unit }}
                        </span>
                      @endif
                      @if($t->description)
                        · {{ $t->description }}
                      @endif
                    </p>

                    @if($t->reward_prize)
                      <div class="dq-prize-tag">
                        <i class="fa-solid fa-gift"></i> Sovrin: {{ $t->reward_prize }}
                      </div>
                    @endif

                    <div class="dq-bar-row">
                      <div class="dq-bar-track">
                        <div class="dq-bar-fill js-task-bar" style="width: {{ $item['percent'] }}%;"></div>
                      </div>
                      <span class="dq-bar-pct js-task-pct">{{ $item['percent'] }}%</span>
                    </div>
                  </div>
                </div>

                @auth
                  @if($isToday)
                    @if($t->requires_proof && ! $item['is_claimed'])
                      <input type="text" class="dq-proof-input js-proof-input"
                        value="{{ $item['proof_note'] }}"
                        placeholder="Qisqacha xulosa / hisobot yozing (masalan: bugun o‘qigan bo‘limingiz haqida 1 jumla)...">
                    @endif

                    <div class="dq-task-actions">
                      <div class="dq-btn-row">
                        @if($actionUrl)
                          <a href="{{ $actionUrl }}" target="{{ $t->target_url ? '_blank' : '_self' }}" class="dq-btn">
                            <i class="fa-solid fa-arrow-up-right-from-square"></i> {{ $actionLabel }}
                          </a>
                        @endif

                        @if($t->hasTimer() && ! $item['is_done'])
                          <button type="button" class="dq-btn dq-btn--timer js-timer-btn">
                            <i class="fa-solid fa-play"></i> <span>Taymerni boshlash</span>
                          </button>
                        @elseif(! $t->hasTimer() && ! $item['is_done'] && in_array($t->task_type, [\App\Models\DailyTask::TYPE_READ_BOOK, \App\Models\DailyTask::TYPE_CUSTOM], true))
                          <button type="button" class="dq-btn dq-btn--primary js-step-btn">
                            <i class="fa-solid fa-check"></i>
                            {{ $item['target_count'] > 1 ? '+1 ' . $t->target_unit . ' bajarildi' : 'Bajarildi deb belgilash' }}
                          </button>
                        @elseif(! $t->hasTimer() && ! $item['is_done'] && $t->requires_proof && $item['current_count'] >= $item['target_count'])
                          <button type="button" class="dq-btn dq-btn--primary js-step-btn">
                            <i class="fa-solid fa-paper-plane"></i> Xulosani yuborish
                          </button>
                        @endif
                      </div>

                      <div class="dq-btn-row js-claim-slot">
                        @if($item['is_claimed'])
                          <span class="dq-claimed-chip">
                            <i class="fa-solid fa-circle-check"></i> Mukofot olindi (+{{ $t->reward_points }} ⭐)
                          </span>
                        @elseif($item['is_done'])
                          <button type="button" class="dq-btn dq-btn--claim js-claim-btn">
                            <i class="fa-solid fa-gift"></i> Sovrinni olish (+{{ $t->reward_points }} ⭐)
                          </button>
                        @else
                          <span style="font-size:0.76rem;color:var(--muted);font-weight:600;">
                            @if(in_array($t->task_type, [\App\Models\DailyTask::TYPE_PLAY_GAME, \App\Models\DailyTask::TYPE_TAKE_EXAM, \App\Models\DailyTask::TYPE_WATCH_GUIDE, \App\Models\DailyTask::TYPE_READ_NEWS], true) && ! $t->hasTimer())
                              <i class="fa-solid fa-wand-magic-sparkles"></i> Avtomatik hisoblanadi
                            @elseif($t->hasTimer())
                              <i class="fa-regular fa-clock"></i> Taymer orqali bajariladi
                            @endif
                          </span>
                        @endif
                      </div>
                    </div>
                  @endif
                @endauth
              </article>
            @endforeach
          </div>
        @else
          <div style="text-align:center;padding:42px 16px;color:var(--muted);">
            <i class="fa-regular fa-calendar-check" style="font-size:2.4rem;margin-bottom:10px;display:block;opacity:0.65;"></i>
            <p style="margin:0;font-weight:700;">Bu kun uchun hali vazifa belgilanmagan.</p>
          </div>
        @endif
      </div>

      {{-- RIGHT SIDEBAR: MY PROGRESS + LEADERBOARD --}}
      <aside>
        @if($userStat)
          <div class="dq-side-card">
            <h3 class="dq-side-title"><i class="fa-solid fa-trophy" style="color:#f59e0b;"></i> Mening natijam</h3>
            <div class="dq-stat-grid">
              <div class="dq-mini-stat">
                <div class="dq-mini-val" id="dq-total-stars">{{ number_format($userStat->total_stars) }} ⭐</div>
                <div class="dq-mini-lbl">Jami yulduzchalar</div>
              </div>
              <div class="dq-mini-stat">
                <div class="dq-mini-val">{{ $userStat->current_streak }} 🔥</div>
                <div class="dq-mini-lbl">Joriy streak</div>
              </div>
              <div class="dq-mini-stat">
                <div class="dq-mini-val">{{ $userStat->longest_streak }} 🏆</div>
                <div class="dq-mini-lbl">Rekord streak</div>
              </div>
              <div class="dq-mini-stat">
                <div class="dq-mini-val">{{ number_format($userStat->tasks_completed_count) }}</div>
                <div class="dq-mini-lbl">Bajarilgan vazifalar</div>
              </div>
            </div>
          </div>
        @endif

        <div class="dq-side-card">
          <h3 class="dq-side-title"><i class="fa-solid fa-crown" style="color:#eab308;"></i> Eng Faol O‘quvchilar (Top 10)</h3>
          @forelse($leaderboard as $idx => $row)
            @php $pos = $idx + 1; @endphp
            <div class="dq-lb-row">
              <span class="dq-lb-rank {{ $pos <= 3 ? 'dq-lb-rank--'.$pos : '' }}">{{ $pos }}</span>
              <span class="dq-lb-name">
                {{ $row->user?->name ?: 'O‘quvchi' }}
                @if($row->user?->grade)
                  <small style="color:var(--muted);font-weight:600;">({{ $row->user->grade }})</small>
                @endif
              </span>
              <span class="dq-lb-stars">{{ number_format($row->total_stars) }} ⭐</span>
            </div>
          @empty
            <p style="font-size:0.84rem;color:var(--muted);margin:0;">Hali reyting shakllanmagan — birinchi bo‘lib ⭐ yulduzcha yig‘ing!</p>
          @endforelse
        </div>

        @if($user && $user->canManageSystem())
          <div class="dq-side-card" style="text-align:center;">
            <a href="{{ route('admin.daily-tasks.index') }}" class="dq-btn dq-btn--primary" style="width:100%;justify-content:center;">
              <i class="fa-solid fa-sliders"></i> Admin: Vazifalarni boshqarish
            </a>
          </div>
        @endif
      </aside>
    </div>
  </div>
</section>

@auth
<script>
(function () {
  var page = document.querySelector('.dq-page');
  if (!page) return;
  var csrf = page.getAttribute('data-csrf');
  var activeDate = page.getAttribute('data-date');

  var activeTimer = null;

  function fmtMinSec(sec) {
    sec = Math.max(0, parseInt(sec || 0, 10));
    var m = Math.floor(sec / 60);
    var s = sec % 60;
    return (m < 10 ? '0' + m : m) + ':' + (s < 10 ? '0' + s : s);
  }

  function postJson(url, payload) {
    return fetch(url, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: JSON.stringify(payload || {})
    }).then(function (r) {
      return r.json().then(function (d) { return { ok: r.ok, data: d }; });
    });
  }

  function bindClaim(card) {
    var btn = card.querySelector('.js-claim-btn');
    if (!btn || btn.dataset.bound) return;
    btn.dataset.bound = '1';

    btn.addEventListener('click', function () {
      btn.disabled = true;
      postJson(card.getAttribute('data-claim-url'), { date: activeDate })
        .then(function (res) {
          if (!res.ok || !res.data.ok) {
            alert((res.data && res.data.message) || 'Mukofotni olishda xatolik.');
            btn.disabled = false;
            return;
          }
          window.location.reload();
        })
        .catch(function () { btn.disabled = false; });
    });
  }

  document.querySelectorAll('.dq-task-card').forEach(function (card) {
    bindClaim(card);

    var stepBtn = card.querySelector('.js-step-btn');
    if (stepBtn) {
      stepBtn.addEventListener('click', function () {
        var proofEl = card.querySelector('.js-proof-input');
        var proofVal = proofEl ? proofEl.value.trim() : '';
        if (card.getAttribute('data-requires-proof') === '1' && !proofVal) {
          alert('Iltimos, avval qisqacha xulosa yoki hisobot yozing.');
          if (proofEl) proofEl.focus();
          return;
        }
        stepBtn.disabled = true;
        postJson(card.getAttribute('data-step-url'), { delta: 1, proof_note: proofVal })
          .then(function (res) {
            if (!res.ok || !res.data.ok) {
              alert((res.data && res.data.message) || 'Saqlashda xatolik.');
              stepBtn.disabled = false;
              return;
            }
            window.location.reload();
          })
          .catch(function () { stepBtn.disabled = false; });
      });
    }

    var timerBtn = card.querySelector('.js-timer-btn');
    if (timerBtn) {
      timerBtn.addEventListener('click', function () {
        if (activeTimer && activeTimer.card === card) {
          stopActiveTimer(true);
          return;
        }
        if (activeTimer) stopActiveTimer(true);
        startTimer(card, timerBtn);
      });
    }
  });

  function stopActiveTimer(flush) {
    if (!activeTimer) return;
    var t = activeTimer;
    activeTimer = null;
    clearInterval(t.interval);
    t.btn.classList.remove('is-running');
    t.btn.innerHTML = '<i class="fa-solid fa-play"></i> <span>Davom ettirish</span>';
    if (flush && t.unsaved > 0) {
      flushTimer(t.card, t.unsaved);
    }
  }

  function flushTimer(card, secs) {
    if (secs <= 0) return;
    var proofEl = card.querySelector('.js-proof-input');
    var proofVal = proofEl ? proofEl.value.trim() : '';
    postJson(card.getAttribute('data-tick-url'), { seconds: Math.min(35, secs), proof_note: proofVal })
      .then(function (res) {
        if (res.ok && res.data && res.data.is_done) {
          stopActiveTimer(false);
          window.location.reload();
        }
      })
      .catch(function () {});
  }

  function startTimer(card, btn) {
    var targetSec = parseInt(card.getAttribute('data-target-seconds') || '0', 10);
    var elapsedSec = parseInt(card.getAttribute('data-elapsed-seconds') || '0', 10);
    var statusText = card.querySelector('.js-task-status-text');
    var barFill = card.querySelector('.js-task-bar');
    var pctEl = card.querySelector('.js-task-pct');

    btn.classList.add('is-running');
    btn.innerHTML = '<i class="fa-solid fa-pause"></i> <span>Pauza</span>';

    var state = { card: card, btn: btn, unsaved: 0, interval: null };
    state.interval = setInterval(function () {
      if (document.visibilityState !== 'visible') return;
      elapsedSec++;
      state.unsaved++;
      card.setAttribute('data-elapsed-seconds', String(elapsedSec));

      var pct = targetSec > 0 ? Math.min(100, Math.round((elapsedSec / targetSec) * 100)) : 0;
      if (statusText) {
        statusText.textContent = '⏱ ' + fmtMinSec(elapsedSec) + ' / ' + Math.round(targetSec / 60) + ':00 daqiqa';
      }
      if (barFill) barFill.style.width = pct + '%';
      if (pctEl) pctEl.textContent = pct + '%';

      if (state.unsaved >= 10 || (targetSec > 0 && elapsedSec >= targetSec)) {
        var toSend = state.unsaved;
        state.unsaved = 0;
        flushTimer(card, toSend);
      }
    }, 1000);

    activeTimer = state;
  }

  window.addEventListener('beforeunload', function () {
    if (activeTimer && activeTimer.unsaved > 0) {
      stopActiveTimer(true);
    }
  });
})();
</script>
@endauth
</x-layouts.main>

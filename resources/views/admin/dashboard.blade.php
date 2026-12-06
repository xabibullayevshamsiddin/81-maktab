@extends('admin.layouts.main')

@section('title', 'Dashboard | Admin Panel')

@section('content')
@php
  $dashboardUser = auth()->user();
  $canManageContent = $dashboardUser->canManageContent();
  $canManageInbox = $dashboardUser->canManageInbox();
  $canManageEducation = $dashboardUser->canManageEducation();
  $canManageTeachers = $dashboardUser->canManageTeachers();
  $canManageSystem = $dashboardUser->canManageSystem();
  $isSuperAdmin = $dashboardUser->isSuperAdmin();
  $isOnlyEditor = $canManageContent && ! $canManageSystem && ! $canManageInbox;
  $isOnlyModerator = $canManageInbox && ! $canManageSystem && ! $canManageContent;
@endphp

<style>
  .dashboard-section {
    padding: 20px 0 60px;
  }
  .dashboard-header {
    margin-bottom: 24px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;
    gap: 16px;
    flex-wrap: wrap;
  }
  .dashboard-welcome h2 {
    font-size: 1.9rem;
    font-weight: 800;
    color: var(--admin-text-main);
    margin-bottom: 4px;
  }
  .dashboard-welcome p {
    color: var(--admin-text-muted);
    font-size: 0.9rem;
    margin: 0;
  }
  .dashboard-role-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 700;
    background: rgba(99, 102, 241, 0.12);
    color: #4f46e5;
    border: 1px solid rgba(99, 102, 241, 0.25);
  }

  /* Personal Profile Overview Card */
  .self-profile-card {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 16px;
    padding: 20px 24px;
    margin-bottom: 22px;
    display: grid;
    grid-template-columns: minmax(0, 1.35fr) minmax(0, 1fr);
    gap: 20px;
    align-items: center;
    position: relative;
    overflow: hidden;
  }
  .self-profile-card::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    background: linear-gradient(180deg, #6366f1, #8b5cf6);
  }
  @media (max-width: 992px) {
    .self-profile-card { grid-template-columns: 1fr; }
  }
  .self-profile-main {
    display: flex;
    align-items: flex-start;
    gap: 16px;
  }
  .self-avatar {
    width: 56px;
    height: 56px;
    border-radius: 14px;
    object-fit: cover;
    flex-shrink: 0;
    border: 2px solid rgba(99, 102, 241, 0.25);
    background: rgba(99, 102, 241, 0.08);
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 800;
    font-size: 1.25rem;
    color: #4f46e5;
  }
  .self-meta-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 10px;
  }
  .self-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 600;
    background: var(--admin-bg);
    border: 1px solid var(--admin-glass-border);
    color: var(--admin-text-main);
  }
  .self-chip--ok {
    background: rgba(16, 185, 129, 0.1);
    border-color: rgba(16, 185, 129, 0.28);
    color: #059669;
  }
  .self-chip--warn {
    background: rgba(245, 158, 11, 0.1);
    border-color: rgba(245, 158, 11, 0.28);
    color: #d97706;
  }
  .self-activity-box {
    background: var(--admin-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 12px;
    padding: 12px 14px;
  }
  .self-activity-title {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--admin-text-muted);
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
  }
  .self-activity-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 8px;
    font-size: 0.8rem;
    padding: 4px 0;
    color: var(--admin-text-main);
  }
  .self-activity-item span:last-child {
    font-size: 0.72rem;
    color: var(--admin-text-muted);
    white-space: nowrap;
  }

  /* Quick Actions */
  .quick-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-bottom: 24px;
  }
  .quick-action-btn {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 9px 14px;
    border-radius: 10px;
    font-size: 0.83rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.2s ease;
    border: 1px solid var(--admin-glass-border);
    background: var(--admin-card-bg);
    color: var(--admin-text-main);
  }
  .quick-action-btn:hover {
    background: var(--admin-bg);
    transform: translateY(-1px);
    color: #4f46e5;
  }
  .quick-action-btn i {
    font-size: 16px;
  }

  /* Stat Cards */
  .bento-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 18px;
    margin-bottom: 26px;
  }
  @media (max-width: 1280px) {
    .bento-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 576px) {
    .bento-grid { grid-template-columns: 1fr; }
  }

  .stat-card {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 16px;
    padding: 20px;
    transition: all 0.3s cubic-bezier(0.23, 1, 0.32, 1);
    position: relative;
    overflow: hidden;
    display: flex;
    flex-direction: column;
  }
  .stat-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
  }
  .stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    border-radius: 16px 16px 0 0;
  }
  .stat-card--indigo::before { background: linear-gradient(90deg, #6366f1, #818cf8); }
  .stat-card--emerald::before { background: linear-gradient(90deg, #10b981, #34d399); }
  .stat-card--amber::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
  .stat-card--violet::before { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }
  .stat-card--cyan::before { background: linear-gradient(90deg, #06b6d4, #22d3ee); }
  .stat-card--rose::before { background: linear-gradient(90deg, #f43f5e, #fb7185); }
  .stat-card--blue::before { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
  .stat-card--gold::before { background: linear-gradient(90deg, #eab308, #facc15); }

  .stat-card-top {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 12px;
  }
  .stat-card .icon-box {
    width: 46px;
    height: 46px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
  }
  .stat-card-link {
    font-size: 0.74rem;
    font-weight: 700;
    text-decoration: none;
    color: var(--admin-text-muted);
  }
  .stat-card-link:hover { color: #4f46e5; }
  .stat-card .value {
    font-size: 1.85rem;
    font-weight: 800;
    color: var(--admin-text-main);
    line-height: 1.05;
    margin-bottom: 4px;
  }
  .stat-card .label {
    color: var(--admin-text-muted);
    font-weight: 600;
    font-size: 0.88rem;
    margin-bottom: 12px;
  }
  .stat-card .meta {
    margin-top: auto;
    font-size: 0.78rem;
    color: var(--admin-text-muted);
    padding-top: 10px;
    border-top: 1px solid var(--admin-border-subtle);
    line-height: 1.5;
  }
  .stat-card .meta strong {
    color: var(--admin-text-main);
  }

  /* KPI Card */
  .kpi-card, .chart-card, .list-card {
    background: var(--admin-card-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 16px;
    padding: 22px;
    margin-bottom: 24px;
  }
  .kpi-card h5, .list-card h5 {
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
  }
  .kpi-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 12px 14px;
    border-radius: 12px;
    transition: all 0.2s ease;
    border: 1px solid transparent;
    text-decoration: none;
  }
  .kpi-row:hover {
    background: var(--admin-bg);
    border-color: var(--admin-glass-border);
  }
  .kpi-row .kpi-label {
    font-weight: 600;
    font-size: 0.88rem;
    color: var(--admin-text-main);
  }
  .kpi-row .kpi-desc {
    font-size: 0.78rem;
    color: var(--admin-text-muted);
  }
  .kpi-badge {
    padding: 4px 12px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 700;
    white-space: nowrap;
  }
  .kpi-badge--success { background: rgba(16, 185, 129, 0.12); color: #059669; }
  .kpi-badge--warning { background: rgba(245, 158, 11, 0.12); color: #d97706; }
  .kpi-badge--info { background: rgba(99, 102, 241, 0.12); color: #4f46e5; }
  .kpi-badge--danger { background: rgba(239, 68, 68, 0.12); color: #dc2626; }

  .chart-card canvas { max-width: 100%; }

  /* List Items */
  .list-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 12px;
    border-radius: 12px;
    transition: all 0.2s ease;
    margin-bottom: 4px;
    text-decoration: none;
  }
  .list-item:hover {
    background: var(--admin-bg);
  }
  .list-item-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 18px;
    flex-shrink: 0;
  }
  .list-item-content {
    flex: 1;
    min-width: 0;
  }
  .list-item-title {
    font-weight: 600;
    font-size: 0.88rem;
    color: var(--admin-text-main);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .list-item-meta {
    font-size: 0.78rem;
    color: var(--admin-text-muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .list-item-time {
    font-size: 0.74rem;
    color: var(--admin-text-muted);
    white-space: nowrap;
    text-align: right;
  }

  /* Role Breakdown Bars */
  .role-dist-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
  }
  @media (max-width: 576px) {
    .role-dist-grid { grid-template-columns: 1fr; }
  }
  .role-dist-item {
    background: var(--admin-bg);
    border: 1px solid var(--admin-glass-border);
    border-radius: 12px;
    padding: 12px 14px;
  }
  .role-dist-bar {
    height: 6px;
    border-radius: 999px;
    background: rgba(148, 163, 184, 0.2);
    margin-top: 8px;
    overflow: hidden;
  }
  .role-dist-fill {
    height: 100%;
    border-radius: 999px;
  }

  /* System Info Card */
  .system-card {
    background: linear-gradient(135deg, #4f46e5, #7c3aed);
    border-radius: 16px;
    padding: 22px;
    color: white;
    margin-bottom: 24px;
  }
  .system-card h5 {
    font-weight: 700;
    font-size: 1rem;
    margin-bottom: 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }
  .system-info-row {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 9px 0;
  }
  .system-info-row:not(:last-child) {
    border-bottom: 1px solid rgba(255,255,255,0.15);
  }
  .system-info-icon {
    width: 34px;
    height: 34px;
    border-radius: 10px;
    background: rgba(255,255,255,0.15);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    flex-shrink: 0;
  }
  .system-info-label { font-size: 0.76rem; opacity: 0.82; }
  .system-info-value { font-weight: 600; font-size: 0.86rem; }

  /* Grid Layout */
  .dashboard-grid {
    display: grid;
    grid-template-columns: minmax(0, 1.85fr) minmax(0, 1.15fr);
    gap: 24px;
  }
  .dashboard-left, .dashboard-right { min-width: 0; }
  @media (max-width: 992px) {
    .dashboard-grid { grid-template-columns: minmax(0, 1fr); }
  }

  .empty-state {
    text-align: center;
    padding: 28px 16px;
    color: var(--admin-text-muted);
  }
  .empty-state i {
    font-size: 1.8rem;
    margin-bottom: 8px;
    opacity: 0.5;
  }
</style>

<section class="dashboard-section">
  <div class="container-fluid">

    {{-- Header --}}
    <div class="dashboard-header dashboard-card-item">
      <div class="dashboard-welcome">
        <h2>Salom, {{ $myProfile['name'] }}!</h2>
        <p>Bugun: {{ now()->translatedFormat('j-F, l') }} | {{ now()->format('H:i') }} • {{ $myProfile['scope_text'] }}</p>
      </div>
      <div class="dashboard-actions">
        <span class="dashboard-role-pill">
          <i class="mdi mdi-shield-account-outline"></i>
          {{ $myProfile['role_label'] }}
        </span>
      </div>
    </div>

    {{-- Shaxsiy Profil & O'z Faolligi (Hamma rollar uchun o'zi haqidagi ma'lumot) --}}
    <div class="self-profile-card dashboard-card-item" style="animation-delay: 0.03s">
      <div class="self-profile-main">
        @if(!empty($myProfile['avatar_url']))
          <img src="{{ $myProfile['avatar_url'] }}" alt="{{ $myProfile['name'] }}" class="self-avatar">
        @else
          <div class="self-avatar">{{ mb_strtoupper(mb_substr(trim((string) $myProfile['name']), 0, 1)) }}</div>
        @endif
        <div style="min-width: 0; flex: 1;">
          <div style="display:flex; flex-wrap:wrap; align-items:center; gap:8px;">
            <strong style="font-size:1.05rem; color:var(--admin-text-main);">{{ $myProfile['name'] }}</strong>
            <span class="kpi-badge kpi-badge--info" style="font-size:0.72rem; padding:2px 9px;">{{ $myProfile['role_label'] }}</span>
            @if(!empty($myProfile['joined_at']))
              <span style="font-size:0.75rem; color:var(--admin-text-muted);">A'zo: {{ $myProfile['joined_at'] }}</span>
            @endif
          </div>
          <div style="font-size:0.8rem; color:var(--admin-text-muted); margin-top:3px;">
            {{ $myProfile['email'] ?: 'Email kiritilmagan' }}
            @if(!empty($myProfile['phone']))
              • {{ $myProfile['phone'] }}
            @endif
          </div>
          <div class="self-meta-chips">
            <span class="self-chip {{ $myProfile['telegram_linked'] ? 'self-chip--ok' : 'self-chip--warn' }}">
              <i class="mdi mdi-send-circle-outline"></i>
              Telegram: {{ $myProfile['telegram_linked'] ? 'Ulangan' : 'Ulanmagan' }}
            </span>
            <span class="self-chip {{ $myProfile['two_factor_enabled'] ? 'self-chip--ok' : 'self-chip--warn' }}">
              <i class="mdi mdi-two-factor-authentication"></i>
              2FA: {{ $myProfile['two_factor_enabled'] ? 'Yoqilgan (' . strtoupper((string) ($myProfile['two_factor_method'] ?? 'tg')) . ')' : 'O‘chirilgan' }}
            </span>
            @if($canManageContent)
              <span class="self-chip">
                <i class="mdi mdi-play-box-outline"></i>
                Qo‘llanmalarim: {{ $myProfile['my_guides_count'] }}
              </span>
            @endif
            @if($canManageSystem)
              <span class="self-chip">
                <i class="mdi mdi-receipt"></i>
                Tekshirgan cheklarim: {{ $myProfile['my_reviewed_donations'] }}
              </span>
            @endif
            <span class="self-chip">
              <i class="mdi mdi-comment-outline"></i>
              Izohlarim: {{ $myProfile['my_comments_count'] }}
            </span>
          </div>
          <div style="display:flex; gap:8px; flex-wrap:wrap; margin-top:12px;">
            <a href="{{ route('profile.show') }}" class="btn btn-sm btn-outline-primary rounded-pill" style="font-size:0.75rem;">
              <i class="mdi mdi-account-outline me-1"></i> Profilim
            </a>
            <a href="{{ route('profile.show', ['panel' => 'security']) }}" class="btn btn-sm btn-outline-secondary rounded-pill" style="font-size:0.75rem;">
              <i class="mdi mdi-shield-key-outline me-1"></i> Xavfsizlik &amp; 2FA
            </a>
          </div>
        </div>
      </div>

      <div class="self-activity-box">
        <div class="self-activity-title">
          <span><i class="mdi mdi-history me-1"></i> Oxirgi shaxsiy faolliklarim</span>
          <a href="{{ route('profile.show', ['panel' => 'activity']) }}" style="font-size:0.72rem; text-decoration:none;">Barchasi</a>
        </div>
        @forelse($myProfile['my_activities'] as $act)
          <div class="self-activity-item">
            <span style="overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">{{ $act->description ?: $act->type }}</span>
            <span>{{ $act->occurred_at?->diffForHumans() }}</span>
          </div>
        @empty
          <div style="font-size:0.8rem; color:var(--admin-text-muted); padding:6px 0;">Hozircha shaxsiy faollik qaydlari yo'q.</div>
        @endforelse
      </div>
    </div>

    {{-- Quick Actions (Faqat ruxsat etilgan bo'limlar) --}}
    <div class="quick-actions dashboard-card-item" style="animation-delay: 0.05s">
      @if($canManageContent)
        <a href="{{ route('posts.create') }}" class="quick-action-btn">
          <i class="mdi mdi-plus-circle-outline" style="color:#10b981;"></i> Yangi yangilik
        </a>
        <a href="{{ route('posts.index') }}" class="quick-action-btn">
          <i class="mdi mdi-newspaper-variant-outline" style="color:#10b981;"></i> Yangiliklar
        </a>
        <a href="{{ route('categories.index') }}" class="quick-action-btn">
          <i class="mdi mdi-shape-outline" style="color:#06b6d4;"></i> Kategoriyalar
        </a>
        <a href="{{ route('calendar-events.create') }}" class="quick-action-btn">
          <i class="mdi mdi-calendar-plus" style="color:#3b82f6;"></i> Yangi tadbir
        </a>
        <a href="{{ route('admin.guides.index') }}" class="quick-action-btn">
          <i class="mdi mdi-play-box-multiple-outline" style="color:#f59e0b;"></i> Qo‘llanmalar
        </a>
      @endif

      @if($canManageInbox)
        <a href="{{ route('admin.comments.index') }}" class="quick-action-btn">
          <i class="mdi mdi-comment-text-multiple-outline" style="color:#8b5cf6;"></i> Izohlar
          @if(($stats['pending_comments'] ?? 0) > 0)
            <span class="badge rounded-pill bg-warning text-dark">{{ $stats['pending_comments'] }}</span>
          @endif
        </a>
        <a href="{{ route('admin.contact-messages.index') }}" class="quick-action-btn">
          <i class="mdi mdi-email-outline" style="color:#6366f1;"></i> Aloqa xabarlari
          @if(($stats['unread_messages'] ?? 0) > 0)
            <span class="badge rounded-pill bg-danger">{{ $stats['unread_messages'] }}</span>
          @endif
        </a>
        <a href="{{ route('admin.ai-reviews.index') }}" class="quick-action-btn">
          <i class="mdi mdi-robot-outline" style="color:#06b6d4;"></i> AI Review
        </a>
      @endif

      @if($canManageTeachers)
        <a href="{{ route('teachers.index') }}" class="quick-action-btn">
          <i class="mdi mdi-school-outline" style="color:#10b981;"></i> Ustozlar
        </a>
      @endif

      @if($canManageEducation)
        <a href="{{ route('admin.courses.index') }}" class="quick-action-btn">
          <i class="mdi mdi-book-open-page-variant-outline" style="color:#f59e0b;"></i> Kurslar
        </a>
        <a href="{{ route('admin.exams.index') }}" class="quick-action-btn">
          <i class="mdi mdi-file-document-edit-outline" style="color:#3b82f6;"></i> Imtihonlar
        </a>
      @endif

      @if($canManageSystem)
        <a href="{{ route('admin.analytics.index') }}" class="quick-action-btn">
          <i class="mdi mdi-chart-box-outline" style="color:#ef4444;"></i> Analitika &amp; Xatoliklar
          @if(($stats['unresolved_critical_errors'] ?? 0) > 0)
            <span class="badge rounded-pill bg-danger">{{ $stats['unresolved_critical_errors'] }}</span>
          @endif
        </a>
        <a href="{{ route('admin.daily-tasks.index') }}" class="quick-action-btn">
          <i class="mdi mdi-star-circle-outline" style="color:#f59e0b;"></i> Kunlik vazifalar
        </a>
        <a href="{{ route('user') }}" class="quick-action-btn">
          <i class="mdi mdi-account-group-outline" style="color:#6366f1;"></i> Foydalanuvchilar
        </a>
        <a href="{{ route('admin.school-classes.index') }}" class="quick-action-btn">
          <i class="mdi mdi-google-classroom" style="color:#0ea5e9;"></i> Sinflar
        </a>
        <a href="{{ route('admin.telegram-channel.index') }}" class="quick-action-btn">
          <i class="mdi mdi-send-circle-outline" style="color:#0ea5e9;"></i> Telegram kanal
        </a>
        <a href="{{ route('admin.donation-requests.index') }}" class="quick-action-btn">
          <i class="mdi mdi-receipt" style="color:#eab308;"></i> Donat cheklari
          @if(($stats['pending_donation_requests'] ?? 0) > 0)
            <span class="badge rounded-pill bg-danger">{{ $stats['pending_donation_requests'] }}</span>
          @endif
        </a>
      @endif

      @if($isSuperAdmin)
        <a href="{{ route('admin.audit-logs.index') }}" class="quick-action-btn">
          <i class="mdi mdi-shield-account-outline" style="color:#4f46e5;"></i> Admin harakatlari
        </a>
        <a href="{{ route('admin.settings.index') }}" class="quick-action-btn">
          <i class="mdi mdi-cog-outline" style="color:#4f46e5;"></i> Sozlamalar
        </a>
        <a href="{{ route('admin.settings.page-locks') }}" class="quick-action-btn">
          <i class="mdi mdi-lock-outline" style="color:#f43f5e;"></i> Sahifalar boshqaruvi
        </a>
        <a href="{{ route('admin.donors.index') }}" class="quick-action-btn">
          <i class="mdi mdi-hand-heart-outline" style="color:#eab308;"></i> Donorlar
        </a>
      @endif
    </div>

    {{-- ================= BENTO GRID ================= --}}
    <div class="bento-grid">

      {{-- 1. ADMIN & SUPER ADMIN TO'LIQ KARTALARI --}}
      @if($canManageSystem)
        <div class="stat-card stat-card--indigo dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#6366f1; background:rgba(99,102,241,0.12);"><i class="mdi mdi-account-group-outline"></i></div>
            <a href="{{ route('user') }}" class="stat-card-link">Barchasi →</a>
          </div>
          <div class="value">{{ number_format($stats['users'] ?? 0) }}</div>
          <div class="label">Foydalanuvchilar &amp; Sinflar</div>
          <div class="meta">
            Faol: <strong>{{ number_format($stats['active_users'] ?? 0) }}</strong> • Blok: <strong>{{ number_format($stats['blocked_users'] ?? 0) }}</strong><br>
            Bugun: <strong>+{{ $stats['new_users_today'] ?? 0 }}</strong> • Bu oy: <strong>+{{ $monthlyStats['new_users_this_month'] ?? 0 }}</strong><br>
            Sinflar: <strong>{{ $stats['active_classes'] ?? 0 }}/{{ $stats['school_classes'] ?? 0 }}</strong> ta faol
          </div>
        </div>

        <div class="stat-card stat-card--emerald dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#10b981; background:rgba(16,185,129,0.12);"><i class="mdi mdi-newspaper-variant-outline"></i></div>
            <a href="{{ route('posts.index') }}" class="stat-card-link">Yangiliklar →</a>
          </div>
          <div class="value">{{ number_format($stats['posts'] ?? 0) }}</div>
          <div class="label">Yangiliklar &amp; Kontent</div>
          <div class="meta">
            Bu oy: <strong>+{{ $stats['new_posts_this_month'] ?? 0 }}</strong> • Kategoriyalar: <strong>{{ $stats['categories'] ?? 0 }}</strong><br>
            Jami ko‘rishlar: <strong>{{ number_format($stats['post_views_total'] ?? 0) }}</strong><br>
            Videoli: <strong>{{ $stats['video_posts'] ?? 0 }}</strong> • Like: <strong>{{ number_format($stats['post_likes_total'] ?? 0) }}</strong>
          </div>
        </div>

        <div class="stat-card stat-card--cyan dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#06b6d4; background:rgba(6,182,212,0.12);"><i class="mdi mdi-play-box-multiple-outline"></i></div>
            <a href="{{ route('admin.guides.index') }}" class="stat-card-link">Qo‘llanmalar →</a>
          </div>
          <div class="value">{{ number_format($stats['guides'] ?? 0) }}</div>
          <div class="label">Qo‘llanmalar &amp; Taqvim</div>
          <div class="meta">
            Nashrda: <strong>{{ $stats['published_guides'] ?? 0 }}</strong> • Qoralama: <strong>{{ $stats['draft_guides'] ?? 0 }}</strong><br>
            Ko‘rishlar: <strong>{{ number_format($stats['guide_views_total'] ?? 0) }}</strong> • Foydali: <strong>{{ $stats['guide_helpful_yes'] ?? 0 }}</strong><br>
            Taqvim: <strong>{{ $stats['upcoming_events'] ?? 0 }}</strong> yaqin / <strong>{{ $stats['calendar_events'] ?? 0 }}</strong> jami
          </div>
        </div>

        <div class="stat-card stat-card--amber dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#f59e0b; background:rgba(245,158,11,0.12);"><i class="mdi mdi-book-open-page-variant-outline"></i></div>
            <a href="{{ route('admin.courses.index') }}" class="stat-card-link">Kurslar →</a>
          </div>
          <div class="value">{{ number_format($stats['courses'] ?? 0) }}</div>
          <div class="label">Ustozlar &amp; Kurslar</div>
          <div class="meta">
            Ustozlar: <strong>{{ number_format($stats['teachers'] ?? 0) }}</strong> • Nashrda: <strong>{{ $stats['published_courses'] ?? 0 }}</strong><br>
            Kurs so‘rovi: <strong>{{ $stats['pending_courses'] ?? 0 }}</strong> • Ochish so‘rovi: <strong>{{ $stats['pending_course_open_requests'] ?? 0 }}</strong><br>
            Yozilishlar: <strong>{{ $stats['approved_enrollments'] ?? 0 }}</strong> tasdiq / <strong>{{ $stats['pending_enrollments'] ?? 0 }}</strong> kutmoqda
          </div>
        </div>

        <div class="stat-card stat-card--blue dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#3b82f6; background:rgba(59,130,246,0.12);"><i class="mdi mdi-file-document-edit-outline"></i></div>
            <a href="{{ route('admin.exams.index') }}" class="stat-card-link">Imtihonlar →</a>
          </div>
          <div class="value">{{ number_format($stats['exams'] ?? 0) }}</div>
          <div class="label">Imtihonlar &amp; O‘yinlar</div>
          <div class="meta">
            Faol test: <strong>{{ $stats['active_exams'] ?? 0 }}</strong> • Natijalar: <strong>{{ number_format($stats['exam_results'] ?? 0) }}</strong> (o‘tdi: <strong>{{ $stats['passed_results'] ?? 0 }}</strong>)<br>
            O‘rtacha ball: <strong>{{ $stats['avg_exam_score'] !== null ? $stats['avg_exam_score'].'%' : '—' }}</strong> • Tekshirilmagan: <strong>{{ $stats['ungraded_text_answers'] ?? 0 }}</strong><br>
            Davra o‘yinlari: <strong>{{ $stats['games_count'] ?? 0 }}</strong> ({{ number_format($stats['games_plays'] ?? 0) }} o‘yin)
          </div>
        </div>

        <div class="stat-card stat-card--violet dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#8b5cf6; background:rgba(139,92,246,0.12);"><i class="mdi mdi-comment-text-multiple-outline"></i></div>
            <a href="{{ route('admin.comments.index') }}" class="stat-card-link">Moderatsiya →</a>
          </div>
          <div class="value">{{ number_format(($stats['comments'] ?? 0) + ($stats['contact_messages'] ?? 0)) }}</div>
          <div class="label">Muloqot &amp; Global Chat</div>
          <div class="meta">
            Izohlar: <strong>{{ number_format($stats['comments'] ?? 0) }}</strong> (kutilmoqda: <strong>{{ $stats['pending_comments'] ?? 0 }}</strong>)<br>
            Aloqa: <strong>{{ number_format($stats['contact_messages'] ?? 0) }}</strong> (o‘qilmagan: <strong>{{ $stats['unread_messages'] ?? 0 }}</strong>)<br>
            Global Chat: <strong>{{ number_format($stats['chat_messages'] ?? 0) }}</strong> (bugun: <strong>+{{ $stats['today_chat_messages'] ?? 0 }}</strong>)
          </div>
        </div>

        <div class="stat-card stat-card--rose dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#f43f5e; background:rgba(244,63,94,0.12);"><i class="mdi mdi-robot-outline"></i></div>
            <a href="{{ route('admin.ai-reviews.index') }}" class="stat-card-link">AI Review →</a>
          </div>
          <div class="value">{{ number_format($stats['ai_interactions'] ?? 0) }}</div>
          <div class="label">AI, Telegram &amp; Takliflar</div>
          <div class="meta">
            AI foydali: <strong>{{ $stats['ai_helpful'] ?? 0 }}</strong> • Foydasiz: <strong>{{ $stats['ai_unhelpful'] ?? 0 }}</strong><br>
            Takliflar: <strong>{{ $stats['feature_requests'] ?? 0 }}</strong> (kutilmoqda: <strong>{{ $stats['pending_feature_requests'] ?? 0 }}</strong>)<br>
            Telegram kanal: <strong>{{ ($stats['channel_linked'] ?? false) ? 'Ulangan' : 'Ulanmagan' }}</strong> ({{ $stats['channel_imported_posts'] ?? 0 }} post)
          </div>
        </div>

        @if($isSuperAdmin)
        <div class="stat-card stat-card--gold dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#eab308; background:rgba(234,179,8,0.14);"><i class="mdi mdi-crown-outline"></i></div>
            <a href="{{ route('admin.donors.index') }}" class="stat-card-link">Donorlar →</a>
          </div>
          <div class="value">{{ number_format($stats['active_donors'] ?? 0) }}</div>
          <div class="label">Donorlar &amp; Tushum</div>
          <div class="meta">
            Kutilayotgan chek: <strong>{{ $stats['pending_donation_requests'] ?? 0 }}</strong> / {{ $stats['total_donation_requests'] ?? 0 }}<br>
            Bu oy: <strong>{{ number_format($stats['month_donated_sum'] ?? 0, 0, '.', ' ') }} so‘m</strong><br>
            Jami: <strong>{{ number_format($stats['total_donated_sum'] ?? 0, 0, '.', ' ') }} so‘m</strong>
          </div>
        </div>
        @else
        <div class="stat-card stat-card--gold dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#eab308; background:rgba(234,179,8,0.14);"><i class="mdi mdi-receipt"></i></div>
            <a href="{{ route('admin.donation-requests.index') }}" class="stat-card-link">Cheklar →</a>
          </div>
          <div class="value">{{ number_format($stats['pending_donation_requests'] ?? 0) }}</div>
          <div class="label">Donat Cheklari &amp; Xavfsizlik</div>
          <div class="meta">
            Jami chek so‘rovlari: <strong>{{ number_format($stats['total_donation_requests'] ?? 0) }}</strong><br>
            Telegram ulangan: <strong>{{ number_format($stats['telegram_linked_users'] ?? 0) }}</strong> ta<br>
            2FA faol foydalanuvchi: <strong>{{ number_format($stats['two_factor_users'] ?? 0) }}</strong> ta
          </div>
        </div>
        @endif

      {{-- 2. EDITOR KARTALARI (FAQAT KONTENT) --}}
      @elseif($isOnlyEditor)
        <div class="stat-card stat-card--emerald dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#10b981; background:rgba(16,185,129,0.12);"><i class="mdi mdi-newspaper-variant-outline"></i></div>
            <a href="{{ route('posts.index') }}" class="stat-card-link">Ro‘yxat →</a>
          </div>
          <div class="value">{{ number_format($stats['posts'] ?? 0) }}</div>
          <div class="label">Yangiliklar</div>
          <div class="meta">
            Bu hafta: <strong>+{{ $stats['new_posts_this_week'] ?? 0 }}</strong> • Bu oy: <strong>+{{ $stats['new_posts_this_month'] ?? 0 }}</strong><br>
            Umumiy ko‘rishlar: <strong>{{ number_format($stats['post_views_total'] ?? 0) }}</strong>
          </div>
        </div>

        <div class="stat-card stat-card--cyan dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#06b6d4; background:rgba(6,182,212,0.12);"><i class="mdi mdi-shape-outline"></i></div>
            <a href="{{ route('categories.index') }}" class="stat-card-link">Kategoriyalar →</a>
          </div>
          <div class="value">{{ number_format($stats['categories'] ?? 0) }}</div>
          <div class="label">Kategoriyalar &amp; Reaksiyalar</div>
          <div class="meta">
            Yoqtirishlar (Like): <strong>{{ number_format($stats['post_likes_total'] ?? 0) }}</strong><br>
            Saqlangan: <strong>{{ number_format($stats['post_bookmarks_total'] ?? 0) }}</strong> • Videoli: <strong>{{ $stats['video_posts'] ?? 0 }}</strong>
          </div>
        </div>

        <div class="stat-card stat-card--amber dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#f59e0b; background:rgba(245,158,11,0.12);"><i class="mdi mdi-play-box-multiple-outline"></i></div>
            <a href="{{ route('admin.guides.index') }}" class="stat-card-link">Qo‘llanmalar →</a>
          </div>
          <div class="value">{{ number_format($stats['guides'] ?? 0) }}</div>
          <div class="label">Video Qo‘llanmalar</div>
          <div class="meta">
            Nashrda: <strong>{{ $stats['published_guides'] ?? 0 }}</strong> • Qoralama: <strong>{{ $stats['draft_guides'] ?? 0 }}</strong><br>
            Ko‘rishlar: <strong>{{ number_format($stats['guide_views_total'] ?? 0) }}</strong> • Foydali: <strong>{{ $stats['guide_helpful_yes'] ?? 0 }}</strong>
          </div>
        </div>

        <div class="stat-card stat-card--blue dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#3b82f6; background:rgba(59,130,246,0.12);"><i class="mdi mdi-calendar-month-outline"></i></div>
            <a href="{{ route('calendar-events.index') }}" class="stat-card-link">Taqvim →</a>
          </div>
          <div class="value">{{ number_format($stats['calendar_events'] ?? 0) }}</div>
          <div class="label">Taqvim Tadbirlari</div>
          <div class="meta">
            Yaqinlashayotgan: <strong>{{ $stats['upcoming_events'] ?? 0 }}</strong><br>
            Keyingi 7 kunda: <strong>{{ $stats['week_events'] ?? 0 }}</strong> ta tadbir
          </div>
        </div>

      {{-- 3. MODERATOR KARTALARI (FAQAT IZOHLAR, INBOX, AI REVIEW, GLOBAL CHAT — YANGILIKLAR VA TIZIM YO'Q) --}}
      @elseif($isOnlyModerator)
        <div class="stat-card stat-card--violet dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#8b5cf6; background:rgba(139,92,246,0.12);"><i class="mdi mdi-comment-text-multiple-outline"></i></div>
            <a href="{{ route('admin.comments.index') }}" class="stat-card-link">Izohlar →</a>
          </div>
          <div class="value">{{ number_format($stats['comments'] ?? 0) }}</div>
          <div class="label">Izohlar (Post &amp; Ustoz)</div>
          <div class="meta">
            Kutilmoqda: <strong>{{ $stats['pending_comments'] ?? 0 }}</strong> • Bugun: <strong>+{{ $stats['today_comments'] ?? 0 }}</strong><br>
            Post: <strong>{{ $stats['post_comments'] ?? 0 }}</strong> • Ustoz: <strong>{{ $stats['teacher_comments'] ?? 0 }}</strong>
          </div>
        </div>

        <div class="stat-card stat-card--indigo dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#6366f1; background:rgba(99,102,241,0.12);"><i class="mdi mdi-email-outline"></i></div>
            <a href="{{ route('admin.contact-messages.index') }}" class="stat-card-link">Inbox →</a>
          </div>
          <div class="value">{{ number_format($stats['contact_messages'] ?? 0) }}</div>
          <div class="label">Aloqa Xabarlari</div>
          <div class="meta">
            O‘qilmagan: <strong>{{ $stats['unread_messages'] ?? 0 }}</strong> • Bugun: <strong>+{{ $stats['today_messages'] ?? 0 }}</strong><br>
            Bloklangan murojaatlar: <strong>{{ $stats['blocked_contact_messages'] ?? 0 }}</strong>
          </div>
        </div>

        <div class="stat-card stat-card--cyan dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#06b6d4; background:rgba(6,182,212,0.12);"><i class="mdi mdi-robot-outline"></i></div>
            <a href="{{ route('admin.ai-reviews.index') }}" class="stat-card-link">AI Review →</a>
          </div>
          <div class="value">{{ number_format($stats['ai_interactions'] ?? 0) }}</div>
          <div class="label">AI Yordamchi Baholari</div>
          <div class="meta">
            Foydali: <strong>{{ $stats['ai_helpful'] ?? 0 }}</strong> • Foydasiz: <strong>{{ $stats['ai_unhelpful'] ?? 0 }}</strong><br>
            Javobsiz qolganlar: <strong>{{ $stats['ai_unanswered'] ?? 0 }}</strong>
          </div>
        </div>

        <div class="stat-card stat-card--rose dashboard-card-item">
          <div class="stat-card-top">
            <div class="icon-box" style="color:#f43f5e; background:rgba(244,63,94,0.12);"><i class="mdi mdi-forum-outline"></i></div>
            <a href="{{ route('home') }}" target="_blank" class="stat-card-link">Saytda chat →</a>
          </div>
          <div class="value">{{ number_format($stats['chat_messages'] ?? 0) }}</div>
          <div class="label">Global Chat Xabarlari</div>
          <div class="meta">
            Bugungi xabarlar: <strong>+{{ $stats['today_chat_messages'] ?? 0 }}</strong><br>
            Oxirgi 7 kun: <strong>{{ number_format($stats['week_chat_messages'] ?? 0) }}</strong> ta xabar
          </div>
        </div>
      @endif

    </div>

    {{-- ================= MAIN 2-COLUMN GRID ================= --}}
    <div class="dashboard-grid">

      {{-- LEFT COLUMN --}}
      <div class="dashboard-left">

        {{-- Tezkor Nazorat / Diqqat talab qiluvchi vazifalar --}}
        <div class="kpi-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-lightning-bolt" style="color:#f59e0b;"></i> Tezkor Nazorat (Vazifalar)</span>
          </h5>

          @if($canManageInbox)
            <a href="{{ route('admin.comments.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Moderatsiya kutayotgan izohlar</div>
                <div class="kpi-desc">Bugun: {{ $stats['today_comments'] ?? 0 }} ta yangi izoh qo‘shilgan</div>
              </div>
              <span class="kpi-badge {{ ($stats['pending_comments'] ?? 0) > 0 ? 'kpi-badge--warning' : 'kpi-badge--success' }}">
                {{ $stats['pending_comments'] ?? 0 }}
              </span>
            </a>

            <a href="{{ route('admin.contact-messages.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">O‘qilmagan aloqa xabarlari</div>
                <div class="kpi-desc">Bugun kelgan: {{ $stats['today_messages'] ?? 0 }} ta murojaat</div>
              </div>
              <span class="kpi-badge {{ ($stats['unread_messages'] ?? 0) > 0 ? 'kpi-badge--danger' : 'kpi-badge--success' }}">
                {{ $stats['unread_messages'] ?? 0 }}
              </span>
            </a>

            <a href="{{ route('admin.ai-reviews.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">AI Review: foydasiz / javobsiz savollar</div>
                <div class="kpi-desc">Foydasiz: {{ $stats['ai_unhelpful'] ?? 0 }} • Javobsiz: {{ $stats['ai_unanswered'] ?? 0 }}</div>
              </div>
              <span class="kpi-badge {{ (($stats['ai_unhelpful'] ?? 0) + ($stats['ai_unanswered'] ?? 0)) > 0 ? 'kpi-badge--warning' : 'kpi-badge--success' }}">
                {{ ($stats['ai_unhelpful'] ?? 0) + ($stats['ai_unanswered'] ?? 0) }}
              </span>
            </a>
          @endif

          @if($canManageContent)
            <a href="{{ route('admin.guides.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Qoralama holatidagi video qo‘llanmalar</div>
                <div class="kpi-desc">Jami {{ $stats['guides'] ?? 0 }} ta qo‘llanmadan nashr kutayotganlari</div>
              </div>
              <span class="kpi-badge {{ ($stats['draft_guides'] ?? 0) > 0 ? 'kpi-badge--info' : 'kpi-badge--success' }}">
                {{ $stats['draft_guides'] ?? 0 }}
              </span>
            </a>

            <a href="{{ route('calendar-events.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Keyingi 7 kundagi taqvim tadbirlari</div>
                <div class="kpi-desc">Jami yaqinlashayotgan: {{ $stats['upcoming_events'] ?? 0 }} ta tadbir</div>
              </div>
              <span class="kpi-badge kpi-badge--info">{{ $stats['week_events'] ?? 0 }}</span>
            </a>
          @endif

          @if($canManageEducation)
            <a href="{{ route('admin.courses.requests') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Kurs ochish va tasdiqlash so‘rovlari</div>
                <div class="kpi-desc">Kurslar: {{ $stats['pending_courses'] ?? 0 }} • Ustoz ruxsati: {{ $stats['pending_course_open_requests'] ?? 0 }}</div>
              </div>
              @php $courseReqs = ($stats['pending_courses'] ?? 0) + ($stats['pending_course_open_requests'] ?? 0); @endphp
              <span class="kpi-badge {{ $courseReqs > 0 ? 'kpi-badge--warning' : 'kpi-badge--success' }}">
                {{ $courseReqs }}
              </span>
            </a>

            <a href="{{ route('admin.course-enrollments.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Kursga yozilish arizalari</div>
                <div class="kpi-desc">Tasdiq kutayotgan o‘quvchilar arizalari</div>
              </div>
              <span class="kpi-badge {{ ($stats['pending_enrollments'] ?? 0) > 0 ? 'kpi-badge--warning' : 'kpi-badge--success' }}">
                {{ $stats['pending_enrollments'] ?? 0 }}
              </span>
            </a>

            <a href="{{ route('admin.exams.results') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Tekshirilmagan yozma imtihon javoblari</div>
                <div class="kpi-desc">Faol imtihonlar: {{ $stats['active_exams'] ?? 0 }} / {{ $stats['exams'] ?? 0 }}</div>
              </div>
              <span class="kpi-badge {{ ($stats['ungraded_text_answers'] ?? 0) > 0 ? 'kpi-badge--warning' : 'kpi-badge--info' }}">
                {{ $stats['ungraded_text_answers'] ?? 0 }}
              </span>
            </a>
          @endif

          @if($canManageSystem)
            <a href="{{ route('admin.analytics.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Hal qilinmagan tizim xatoliklari (Analitika)</div>
                <div class="kpi-desc">Kritik (500): {{ $stats['unresolved_critical_errors'] ?? 0 }} • Oxirgi 24 soat: {{ $stats['errors_last_24h'] ?? 0 }} marta</div>
              </div>
              <span class="kpi-badge {{ ($stats['unresolved_critical_errors'] ?? 0) > 0 ? 'kpi-badge--danger' : (($stats['unresolved_errors'] ?? 0) > 0 ? 'kpi-badge--warning' : 'kpi-badge--success') }}">
                {{ $stats['unresolved_errors'] ?? 0 }}
              </span>
            </a>

            <a href="{{ route('admin.donation-requests.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Tekshiruv kutayotgan donat cheklari</div>
                <div class="kpi-desc">Jami kelib tushgan cheklar: {{ $stats['total_donation_requests'] ?? 0 }}</div>
              </div>
              <span class="kpi-badge {{ ($stats['pending_donation_requests'] ?? 0) > 0 ? 'kpi-badge--danger' : 'kpi-badge--success' }}">
                {{ $stats['pending_donation_requests'] ?? 0 }}
              </span>
            </a>

            <a href="{{ route('feature-requests.index') }}" target="_blank" class="kpi-row">
              <div>
                <div class="kpi-label">Ko‘rib chiqilmagan takliflar (Feature Requests)</div>
                <div class="kpi-desc">Bajarilgan: {{ $stats['done_feature_requests'] ?? 0 }} / Jami: {{ $stats['feature_requests'] ?? 0 }}</div>
              </div>
              <span class="kpi-badge {{ ($stats['pending_feature_requests'] ?? 0) > 0 ? 'kpi-badge--info' : 'kpi-badge--success' }}">
                {{ $stats['pending_feature_requests'] ?? 0 }}
              </span>
            </a>
          @endif

          @if($isSuperAdmin)
            <a href="{{ route('admin.settings.index') }}" class="kpi-row">
              <div>
                <div class="kpi-label">Kutilayotgan ma’lumotlar bazasi migratsiyalari</div>
                <div class="kpi-desc">Oxirgi zaxira: {{ $stats['backup_last_at'] ?: 'Hali olinmagan' }}</div>
              </div>
              <span class="kpi-badge {{ ($stats['pending_migrations_count'] ?? 0) > 0 ? 'kpi-badge--danger' : 'kpi-badge--success' }}">
                {{ ($stats['pending_migrations_count'] ?? 0) > 0 ? $stats['pending_migrations_count'] . ' ta' : 'Hammasi joyida' }}
              </span>
            </a>
          @endif
        </div>

        {{-- Chart: Admin/SuperAdmin uchun sayt trafigi; Editor uchun Kontent dinamikasi; Moderator uchun Moderatsiya dinamikasi --}}
        @if($canManageSystem)
        <div class="chart-card dashboard-card-item">
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
              <h5 class="mb-1" style="font-size:1.05rem; font-weight:700; color:var(--admin-text-main);">
                <i class="mdi mdi-chart-timeline-variant text-primary me-1"></i> Sayt Haftalik Tashriflari &amp; Faollik
              </h5>
              <p class="text-muted small mb-0">Oxirgi 7 kunlik real tashriflar va noyob mehmonlar dinamikasi</p>
            </div>
            <div class="btn-group btn-group-sm" role="group" id="chart-dataset-toggle">
              <button type="button" class="btn btn-primary active" data-view="both" style="font-size:0.78rem; font-weight:600;">Barchasi</button>
              <button type="button" class="btn btn-outline-primary" data-view="views" style="font-size:0.78rem; font-weight:600;">Ko‘rishlar</button>
              <button type="button" class="btn btn-outline-primary" data-view="uniques" style="font-size:0.78rem; font-weight:600;">Noyob</button>
            </div>
          </div>

          <div class="row g-2 mb-3">
            <div class="col-6 col-md-3">
              <div style="background:var(--admin-bg); border:1px solid var(--admin-border-subtle); border-radius:12px; padding:10px 12px;">
                <div style="font-size:0.74rem; color:var(--admin-text-muted); font-weight:600;">Bugungi tashriflar</div>
                <div style="font-size:1.1rem; font-weight:800; color:#6366f1;">{{ $weeklyStats['today_views'] ?? 0 }} <span style="font-size:0.72rem; color:var(--admin-text-muted);">/ {{ $weeklyStats['today_uniques'] ?? 0 }} noyob</span></div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div style="background:var(--admin-bg); border:1px solid var(--admin-border-subtle); border-radius:12px; padding:10px 12px;">
                <div style="font-size:0.74rem; color:var(--admin-text-muted); font-weight:600;">Haftalik jami</div>
                <div style="font-size:1.1rem; font-weight:800; color:#10b981;">{{ $weeklyStats['total_views'] ?? 0 }} <span style="font-size:0.72rem; color:var(--admin-text-muted);">ko‘rish</span></div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div style="background:var(--admin-bg); border:1px solid var(--admin-border-subtle); border-radius:12px; padding:10px 12px;">
                <div style="font-size:0.74rem; color:var(--admin-text-muted); font-weight:600;">O‘rtacha kunlik</div>
                <div style="font-size:1.1rem; font-weight:800; color:#f59e0b;">{{ $weeklyStats['avg_daily'] ?? 0 }} <span style="font-size:0.72rem; color:var(--admin-text-muted);">/kun</span></div>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div style="background:var(--admin-bg); border:1px solid var(--admin-border-subtle); border-radius:12px; padding:10px 12px;">
                <div style="font-size:0.74rem; color:var(--admin-text-muted); font-weight:600;">Eng faol kun</div>
                <div style="font-size:0.9rem; font-weight:800; color:#8b5cf6; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $weeklyStats['peak_day'] ?? '—' }}</div>
              </div>
            </div>
          </div>

          <div style="position:relative; height:250px;">
            <canvas id="dashboard-weekly-activity-chart" aria-label="Haftalik faollik grafigi"></canvas>
          </div>
        </div>
        @elseif($isOnlyEditor && !empty($contentWeeklyStats['days']))
        <div class="chart-card dashboard-card-item">
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
              <h5 class="mb-1" style="font-size:1.05rem; font-weight:700; color:var(--admin-text-main);">
                <i class="mdi mdi-chart-areaspline text-success me-1"></i> Haftalik Kontent Nashri Dinamikasi
              </h5>
              <p class="text-muted small mb-0">Oxirgi 7 kunda qo‘shilgan yangiliklar va qo‘llanma/tadbirlar</p>
            </div>
            <span class="kpi-badge kpi-badge--success">
              7 kunda: {{ ($contentWeeklyStats['total_posts'] ?? 0) + ($contentWeeklyStats['total_secondary'] ?? 0) }} ta nashr
            </span>
          </div>
          <div style="position:relative; height:240px;">
            <canvas id="dashboard-role-chart" aria-label="Kontent dinamikasi grafigi"></canvas>
          </div>
        </div>
        @elseif($isOnlyModerator && !empty($moderationWeeklyStats['days']))
        <div class="chart-card dashboard-card-item">
          <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
            <div>
              <h5 class="mb-1" style="font-size:1.05rem; font-weight:700; color:var(--admin-text-main);">
                <i class="mdi mdi-shield-search text-primary me-1"></i> Haftalik Moderatsiya Oqimi
              </h5>
              <p class="text-muted small mb-0">Oxirgi 7 kunlik izohlar, aloqa murojaatlari va Global Chat faolligi</p>
            </div>
            <span class="kpi-badge kpi-badge--info">
              7 kunda: {{ ($moderationWeeklyStats['total_primary'] ?? 0) + ($moderationWeeklyStats['total_secondary'] ?? 0) }} ta yozuv
            </span>
          </div>
          <div style="position:relative; height:240px;">
            <canvas id="dashboard-role-chart" aria-label="Moderatsiya dinamikasi grafigi"></canvas>
          </div>
        </div>
        @endif

        {{-- Rollar Taqsimoti (Admin & Super Admin uchun) --}}
        @if($canManageSystem && count($roleBreakdown) > 0)
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-account-multiple-check-outline me-1" style="color:#6366f1;"></i> Foydalanuvchilar Tarkibi (Rollar)</span>
            <a href="{{ route('user') }}" class="btn btn-sm btn-light rounded-pill">Boshqarish</a>
          </h5>
          @php $maxRoleDenom = max(1, (int) ($stats['users'] ?? 1)); @endphp
          <div class="role-dist-grid">
            @foreach($roleBreakdown as $item)
              @php $pct = min(100, (int) round(($item['count'] / $maxRoleDenom) * 100)); @endphp
              <div class="role-dist-item">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                  <span style="font-size:0.83rem; font-weight:600; color:var(--admin-text-main);">
                    <i class="mdi {{ $item['icon'] }} me-1" style="color:{{ $item['color'] }};"></i>{{ $item['label'] }}
                  </span>
                  <strong style="font-size:0.9rem; color:{{ $item['color'] }};">{{ number_format($item['count']) }} <span style="font-size:0.72rem; color:var(--admin-text-muted);">({{ $pct }}%)</span></strong>
                </div>
                <div class="role-dist-bar">
                  <div class="role-dist-fill" style="width:{{ $pct }}%; background:{{ $item['color'] }};"></div>
                </div>
              </div>
            @endforeach
          </div>
        </div>
        @endif

        {{-- KONTENT RO'YXATLARI (FAQAT canManageContent: Admin, Super Admin, Editor) --}}
        @if($canManageContent)
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-newspaper-variant-outline me-1" style="color:#10b981;"></i> So‘nggi Yangiliklar</span>
            <a href="{{ route('posts.index') }}" class="btn btn-sm btn-light rounded-pill">Barchasi</a>
          </h5>
          @forelse($recentPosts as $post)
          <a href="{{ route('posts.edit', $post) }}" class="list-item">
            <div class="list-item-icon" style="color:#10b981; background:rgba(16,185,129,0.1);">
              <i class="mdi mdi-text-box-outline"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ \Illuminate\Support\Str::limit($post->title, 65) }}</div>
              <div class="list-item-meta">{{ $post->category?->name ?? 'Kategoriyasiz' }} • {{ number_format($post->views ?? 0) }} ko‘rish</div>
            </div>
            <div class="list-item-time">{{ $post->created_at?->diffForHumans() }}</div>
          </a>
          @empty
          <div class="empty-state"><i class="mdi mdi-text-box-outline"></i><p>Hozircha yangiliklar yo‘q</p></div>
          @endforelse
        </div>

        @if($isOnlyEditor && $topPosts->isNotEmpty())
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-fire me-1" style="color:#f59e0b;"></i> Eng Ko‘p Ko‘rilgan TOP Yangiliklar</span>
          </h5>
          @foreach($topPosts as $idx => $topPost)
          <a href="{{ route('posts.edit', $topPost) }}" class="list-item">
            <div class="list-item-icon" style="color:#f59e0b; background:rgba(245,158,11,0.1); font-weight:800; font-size:0.9rem;">
              #{{ $idx + 1 }}
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ \Illuminate\Support\Str::limit($topPost->title, 65) }}</div>
              <div class="list-item-meta">{{ $topPost->category?->name ?? 'Kategoriyasiz' }}</div>
            </div>
            <div class="list-item-time"><strong style="color:var(--admin-text-main);">{{ number_format($topPost->views ?? 0) }}</strong> ko‘rish</div>
          </a>
          @endforeach
        </div>
        @endif
        @endif

        {{-- MODERATSIYA RO'YXATLARI (Moderator uchun chap ustunda ham asosiy oqim sifatida) --}}
        @if($canManageInbox)
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-comment-processing-outline me-1" style="color:#8b5cf6;"></i> Oxirgi Izohlar (Post &amp; Ustoz)</span>
            <a href="{{ route('admin.comments.index') }}" class="btn btn-sm btn-light rounded-pill">Barchasi</a>
          </h5>
          @forelse($recentComments as $cmt)
          <a href="{{ route('admin.comments.index') }}" class="list-item">
            <div class="list-item-icon" style="color:{{ $cmt['is_approved'] ? '#10b981' : '#f59e0b' }}; background:{{ $cmt['is_approved'] ? 'rgba(16,185,129,0.1)' : 'rgba(245,158,11,0.12)' }};">
              <i class="mdi {{ $cmt['type'] === 'teacher' ? 'mdi-school-outline' : 'mdi-comment-text-outline' }}"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $cmt['author'] }} → {{ \Illuminate\Support\Str::limit($cmt['target'], 36) }}</div>
              <div class="list-item-meta">{{ \Illuminate\Support\Str::limit($cmt['body'], 65) }}</div>
            </div>
            <div class="list-item-time">
              <span class="kpi-badge {{ $cmt['is_approved'] ? 'kpi-badge--success' : 'kpi-badge--warning' }}" style="font-size:0.68rem; padding:2px 7px;">
                {{ $cmt['is_approved'] ? 'Tasdiq' : 'Kutilmoqda' }}
              </span>
              <div style="margin-top:2px;">{{ $cmt['created_at']?->diffForHumans() }}</div>
            </div>
          </a>
          @empty
          <div class="empty-state"><i class="mdi mdi-comment-outline"></i><p>Hozircha izohlar yo‘q</p></div>
          @endforelse
        </div>
        @endif

        {{-- TA'LIM RO'YXATLARI (FAQAT canManageEducation: Admin & Super Admin) --}}
        @if($canManageEducation)
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-certificate-outline me-1" style="color:#3b82f6;"></i> So‘nggi Imtihon Natijalari</span>
            <a href="{{ route('admin.exams.results') }}" class="btn btn-sm btn-light rounded-pill">Natijalar</a>
          </h5>
          @forelse($recentResults as $res)
          <a href="{{ route('admin.exams.results.show', $res) }}" class="list-item">
            <div class="list-item-icon" style="color:{{ $res->passed ? '#10b981' : '#ef4444' }}; background:{{ $res->passed ? 'rgba(16,185,129,0.1)' : 'rgba(239,68,68,0.1)' }};">
              <i class="mdi {{ $res->passed ? 'mdi-check-circle-outline' : 'mdi-close-circle-outline' }}"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $res->user?->name ?? 'O‘quvchi' }} — {{ \Illuminate\Support\Str::limit($res->exam?->title ?? 'Imtihon', 40) }}</div>
              <div class="list-item-meta">Natija: <strong>{{ $res->score ?? 0 }}%</strong> • Holat: {{ $res->passed ? 'O‘tdi' : 'O‘tmadi' }}</div>
            </div>
            <div class="list-item-time">{{ $res->created_at?->diffForHumans() }}</div>
          </a>
          @empty
          <div class="empty-state"><i class="mdi mdi-file-document-outline"></i><p>Imtihon natijalari yo‘q</p></div>
          @endforelse
        </div>

        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-clipboard-check-outline me-1" style="color:#f59e0b;"></i> So‘nggi Kurs Yozilishlari</span>
            <a href="{{ route('admin.course-enrollments.index') }}" class="btn btn-sm btn-light rounded-pill">Barchasi</a>
          </h5>
          @forelse($recentEnrollments as $enr)
          <a href="{{ route('admin.course-enrollments.index') }}" class="list-item">
            <div class="list-item-icon" style="color:#f59e0b; background:rgba(245,158,11,0.1);">
              <i class="mdi mdi-book-account-outline"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $enr->user?->name ?? 'Foydalanuvchi' }} → {{ \Illuminate\Support\Str::limit($enr->course?->title ?? 'Kurs', 40) }}</div>
              <div class="list-item-meta">Holat: {{ ucfirst((string) $enr->status) }}</div>
            </div>
            <div class="list-item-time">{{ $enr->created_at?->diffForHumans() }}</div>
          </a>
          @empty
          <div class="empty-state"><i class="mdi mdi-book-outline"></i><p>Kurs yozilishlari yo‘q</p></div>
          @endforelse
        </div>
        @endif

      </div>

      {{-- RIGHT COLUMN --}}
      <div class="dashboard-right">

        {{-- Yangi Aloqa Xabarlari (canManageInbox) --}}
        @if($canManageInbox)
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-email-outline me-1" style="color:#6366f1;"></i> Yangi Aloqa Xabarlari</span>
            <a href="{{ route('admin.contact-messages.index') }}" class="btn btn-sm btn-primary rounded-pill">Inbox</a>
          </h5>
          @forelse($recentMessages as $msg)
          <a href="{{ route('admin.contact-messages.show', $msg) }}" class="list-item">
            <div class="list-item-icon" style="color:{{ $msg->read_at ? '#64748b' : '#6366f1' }}; background:{{ $msg->read_at ? 'rgba(100,116,139,0.1)' : 'rgba(99,102,241,0.12)' }};">
              <i class="mdi {{ $msg->read_at ? 'mdi-email-open-outline' : 'mdi-email-mark-as-unread' }}"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $msg->name }}</div>
              <div class="list-item-meta">{{ \Illuminate\Support\Str::limit($msg->message, 50) }}</div>
            </div>
            <div class="list-item-time">
              @if(!$msg->read_at)
                <span class="kpi-badge kpi-badge--danger" style="font-size:0.65rem; padding:2px 6px;">Yangi</span>
              @endif
              <div style="margin-top:2px;">{{ $msg->created_at?->diffForHumans() }}</div>
            </div>
          </a>
          @empty
          <div class="empty-state"><i class="mdi mdi-email-outline"></i><p>Xabarlar yo‘q</p></div>
          @endforelse
        </div>

        {{-- AI Review & Global Chat (Moderator va Adminlar uchun) --}}
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-robot-outline me-1" style="color:#06b6d4;"></i> AI Review (Tekshiruv)</span>
            <a href="{{ route('admin.ai-reviews.index') }}" class="btn btn-sm btn-light rounded-pill">Barchasi</a>
          </h5>
          @forelse($recentAiIssues as $ai)
          <a href="{{ route('admin.ai-reviews.index') }}" class="list-item">
            <div class="list-item-icon" style="color:{{ $ai->is_helpful === false ? '#ef4444' : '#06b6d4' }}; background:{{ $ai->is_helpful === false ? 'rgba(239,68,68,0.1)' : 'rgba(6,182,212,0.1)' }};">
              <i class="mdi {{ $ai->is_helpful === false ? 'mdi-thumb-down-outline' : 'mdi-help-circle-outline' }}"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ \Illuminate\Support\Str::limit($ai->question, 48) }}</div>
              <div class="list-item-meta">
                {{ $ai->user?->name ?? 'Mehmon' }} •
                @if($ai->is_helpful === false) Foydasiz deb baholangan
                @elseif($ai->is_unanswered) Javobsiz qolgan
                @else {{ $ai->response_source ?? 'AI' }}
                @endif
              </div>
            </div>
            <div class="list-item-time">{{ $ai->created_at?->diffForHumans() }}</div>
          </a>
          @empty
          <div class="empty-state"><i class="mdi mdi-robot-happy-outline"></i><p>AI muammolari qayd etilmagan</p></div>
          @endforelse
        </div>

        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-forum-outline me-1" style="color:#f43f5e;"></i> Oxirgi Global Chat Xabarlari</span>
          </h5>
          @forelse($recentChatMessages as $chatMsg)
          <div class="list-item">
            <div class="list-item-icon" style="color:#f43f5e; background:rgba(244,63,94,0.1);">
              <i class="mdi mdi-message-text-outline"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $chatMsg->user?->name ?? 'Foydalanuvchi' }}</div>
              <div class="list-item-meta">{{ \Illuminate\Support\Str::limit($chatMsg->body ?: '[Stiker]', 55) }}</div>
            </div>
            <div class="list-item-time">{{ $chatMsg->created_at?->diffForHumans() }}</div>
          </div>
          @empty
          <div class="empty-state"><i class="mdi mdi-forum-outline"></i><p>Chat xabarlari yo‘q</p></div>
          @endforelse
        </div>
        @endif

        {{-- KONTENT O'NG USTUN (Admin + Editor uchun: Taqvim, Qo'llanmalar, Kategoriyalar) --}}
        @if($canManageContent)
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-calendar-clock me-1" style="color:#3b82f6;"></i> Yaqinlashayotgan Tadbirlar</span>
            <a href="{{ route('calendar-events.index') }}" class="btn btn-sm btn-light rounded-pill">Taqvim</a>
          </h5>
          @forelse($upcomingEvents as $ev)
          <a href="{{ route('calendar-events.edit', $ev) }}" class="list-item">
            <div class="list-item-icon" style="color:#3b82f6; background:rgba(59,130,246,0.1); flex-direction:column; font-size:0.7rem; font-weight:800; line-height:1.1;">
              <span>{{ $ev->event_date?->format('d') }}</span>
              <span style="text-transform:uppercase;">{{ $ev->event_date?->translatedFormat('M') }}</span>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ \Illuminate\Support\Str::limit($ev->title, 50) }}</div>
              <div class="list-item-meta">{{ $ev->time_note ?: 'Kun davomida' }}</div>
            </div>
            <div class="list-item-time">{{ $ev->event_date?->diffForHumans() }}</div>
          </a>
          @empty
          <div class="empty-state"><i class="mdi mdi-calendar-blank-outline"></i><p>Yaqin tadbirlar kiritilmagan</p></div>
          @endforelse
        </div>

        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-play-box-outline me-1" style="color:#f59e0b;"></i> Oxirgi Video Qo‘llanmalar</span>
            <a href="{{ route('admin.guides.index') }}" class="btn btn-sm btn-light rounded-pill">Barchasi</a>
          </h5>
          @forelse($recentGuides as $guide)
          <a href="{{ route('admin.guides.edit', $guide) }}" class="list-item">
            <div class="list-item-icon" style="color:{{ $guide->is_published ? '#10b981' : '#f59e0b' }}; background:{{ $guide->is_published ? 'rgba(16,185,129,0.1)' : 'rgba(245,158,11,0.1)' }};">
              <i class="mdi mdi-play-circle-outline"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ \Illuminate\Support\Str::limit($guide->title, 48) }}</div>
              <div class="list-item-meta">{{ $guide->category?->name ?? 'Toifasiz' }} • {{ number_format($guide->views ?? 0) }} ko‘rish</div>
            </div>
            <div class="list-item-time">
              <span class="kpi-badge {{ $guide->is_published ? 'kpi-badge--success' : 'kpi-badge--warning' }}" style="font-size:0.65rem; padding:2px 6px;">
                {{ $guide->is_published ? 'Nashrda' : 'Qoralama' }}
              </span>
            </div>
          </a>
          @empty
          <div class="empty-state"><i class="mdi mdi-play-box-outline"></i><p>Qo‘llanmalar yo‘q</p></div>
          @endforelse
        </div>

        @if($isOnlyEditor && $categoriesBreakdown->isNotEmpty())
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-shape-outline me-1" style="color:#06b6d4;"></i> Kategoriyalar Kesimi</span>
            <a href="{{ route('categories.index') }}" class="btn btn-sm btn-light rounded-pill">Barchasi</a>
          </h5>
          @foreach($categoriesBreakdown as $cat)
          <div class="list-item">
            <div class="list-item-icon" style="color:#06b6d4; background:rgba(6,182,212,0.1);">
              <i class="mdi mdi-folder-outline"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $cat->name }}</div>
            </div>
            <div class="list-item-time"><strong>{{ $cat->posts_count }}</strong> yangilik</div>
          </div>
          @endforeach
        </div>
        @endif
        @endif

        {{-- TIZIM & FOYDALANUVCHILAR (FAQAT canManageSystem: Admin & Super Admin) --}}
        @if($canManageSystem)
        @if($isSuperAdmin)
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-shield-account-outline me-1" style="color:#4f46e5;"></i> Oxirgi Admin Harakatlari</span>
            <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-sm btn-outline-primary rounded-pill">Barchasi</a>
          </h5>
          @forelse($recentAuditLogs as $alog)
          <a href="{{ route('admin.audit-logs.index', ['actor_id' => $alog->actor_id]) }}" class="list-item">
            <div class="list-item-icon" style="color:{{ $alog->severity === 'danger' ? '#ef4444' : ($alog->severity === 'warning' ? '#f59e0b' : '#4f46e5') }}; background:{{ $alog->severity === 'danger' ? 'rgba(239,68,68,0.12)' : ($alog->severity === 'warning' ? 'rgba(245,158,11,0.12)' : 'rgba(79,70,229,0.12)') }};">
              <i class="mdi {{ $alog->categoryMeta()['icon'] }}"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $alog->actor_name }} ({{ $alog->actor_role }})</div>
              <div class="list-item-meta">{{ \Illuminate\Support\Str::limit($alog->summary, 62) }}</div>
            </div>
            <div class="list-item-time">{{ $alog->created_at?->diffForHumans() }}</div>
          </a>
          @empty
          <div class="empty-state" style="padding:18px 12px;">
            <i class="mdi mdi-shield-check-outline" style="opacity:0.7;"></i>
            <p class="mb-0">Hozircha qayd etilgan admin harakatlari yo‘q</p>
          </div>
          @endforelse
        </div>
        @endif

        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-alert-octagon-outline me-1" style="color:#ef4444;"></i> Oxirgi Tizim Xatoliklari</span>
            <a href="{{ route('admin.analytics.index') }}" class="btn btn-sm btn-outline-danger rounded-pill">Analitika</a>
          </h5>
          @forelse($recentSystemErrors as $sysErr)
          <a href="{{ route('admin.analytics.index', ['q' => $sysErr->shortClass()]) }}" class="list-item">
            <div class="list-item-icon" style="color:{{ $sysErr->status_code >= 500 ? '#ef4444' : '#f59e0b' }}; background:{{ $sysErr->status_code >= 500 ? 'rgba(239,68,68,0.12)' : 'rgba(245,158,11,0.12)' }}; font-size:0.75rem; font-weight:800;">
              {{ $sysErr->status_code }}
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $sysErr->shortClass() }}: {{ \Illuminate\Support\Str::limit($sysErr->message, 44) }}</div>
              <div class="list-item-meta">
                {{ $sysErr->user?->name ?? 'Mehmon / CLI' }} • ×{{ $sysErr->occurrences_count }} • {{ $sysErr->shortFile() }}
              </div>
            </div>
            <div class="list-item-time">{{ $sysErr->last_seen_at?->diffForHumans() }}</div>
          </a>
          @empty
          <div class="empty-state" style="padding:18px 12px;">
            <i class="mdi mdi-check-circle-outline" style="color:#10b981; opacity:0.85;"></i>
            <p class="mb-0">Hal qilinmagan xatoliklar yo‘q</p>
          </div>
          @endforelse
        </div>

        <div class="system-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-server-security me-1"></i> Tizim &amp; Ekosistema</span>
            @if($isSuperAdmin)
              <a href="{{ route('admin.settings.index') }}" style="color:#fff; font-size:0.76rem; opacity:0.9; text-decoration:none;">Sozlamalar →</a>
            @endif
          </h5>

          @if($isSuperAdmin)
          <div class="system-info-row">
            <div class="system-info-icon"><i class="mdi mdi-database-outline"></i></div>
            <div>
              <div class="system-info-label">Kunlik Baza Zaxirasi (04:00 Super Admin)</div>
              <div class="system-info-value">
                {{ $stats['backup_last_at'] ?: 'Hali olinmagan' }}
                @if(!empty($stats['backup_last_size'])) ({{ $stats['backup_last_size'] }}) @endif
              </div>
            </div>
          </div>
          <div class="system-info-row">
            <div class="system-info-icon"><i class="mdi mdi-lock-alert-outline"></i></div>
            <div>
              <div class="system-info-label">Sahifa qulflari &amp; Migratsiyalar</div>
              <div class="system-info-value">Qulflangan: {{ $stats['locked_pages_count'] ?? 0 }} • Migratsiya: {{ $stats['pending_migrations_count'] ?? 0 }}</div>
            </div>
          </div>
          @endif

          <div class="system-info-row">
            <div class="system-info-icon"><i class="mdi mdi-send-circle-outline"></i></div>
            <div>
              <div class="system-info-label">Telegram Kanal Avto-Import</div>
              <div class="system-info-value">
                @if($stats['channel_linked'] ?? false)
                  {{ $stats['channel_title'] ?: '@'.$stats['channel_username'] }} ({{ $stats['channel_imported_posts'] ?? 0 }} post)
                @else
                  Ulanmagan
                @endif
              </div>
            </div>
          </div>

          <div class="system-info-row">
            <div class="system-info-icon"><i class="mdi mdi-shield-check-outline"></i></div>
            <div>
              <div class="system-info-label">Telegram &amp; 2FA Qamrovi</div>
              <div class="system-info-value">TG: {{ number_format($stats['telegram_linked_users'] ?? 0) }} • 2FA: {{ number_format($stats['two_factor_users'] ?? 0) }} foydalanuvchi</div>
            </div>
          </div>

          <div class="system-info-row">
            <div class="system-info-icon"><i class="mdi mdi-clock-outline"></i></div>
            <div>
              <div class="system-info-label">Platforma (PHP {{ PHP_VERSION }} / Laravel {{ app()->version() }})</div>
              <div class="system-info-value">Uptime: {{ $monthlyStats['server_uptime'] ?: 'Faol' }}</div>
            </div>
          </div>
        </div>

        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-account-plus-outline me-1" style="color:#8b5cf6;"></i> Yangi Foydalanuvchilar</span>
            <a href="{{ route('user') }}" class="btn btn-sm btn-light rounded-pill">Barchasi</a>
          </h5>
          @forelse($recentUsers as $user)
          <div class="list-item">
            <div class="list-item-icon" style="color:#8b5cf6; background:rgba(139,92,246,0.1);">
              <i class="mdi mdi-account-outline"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ $user->name }}</div>
              <div class="list-item-meta">
                {{ $user->roleRelation?->label ?? 'Foydalanuvchi' }}
                @if($user->grade) • {{ $user->grade }} @endif
                @if($user->telegram_chat_id) • TG ✓ @endif
              </div>
            </div>
            <div class="list-item-time">{{ $user->created_at?->diffForHumans() }}</div>
          </div>
          @empty
          <div class="empty-state"><i class="mdi mdi-account-outline"></i><p>Foydalanuvchilar yo‘q</p></div>
          @endforelse
        </div>

        @if($recentFeatureRequests->isNotEmpty())
        <div class="list-card dashboard-card-item">
          <h5>
            <span><i class="mdi mdi-lightbulb-on-outline me-1" style="color:#eab308;"></i> Oxirgi Takliflar</span>
            <a href="{{ route('feature-requests.index') }}" target="_blank" class="btn btn-sm btn-light rounded-pill">Saytda</a>
          </h5>
          @foreach($recentFeatureRequests as $fr)
          <div class="list-item">
            <div class="list-item-icon" style="color:#eab308; background:rgba(234,179,8,0.1);">
              <i class="mdi mdi-lightbulb-outline"></i>
            </div>
            <div class="list-item-content">
              <div class="list-item-title">{{ \Illuminate\Support\Str::limit($fr->title, 48) }}</div>
              <div class="list-item-meta">{{ $fr->user?->name ?? 'Foydalanuvchi' }} • {{ $fr->status }}</div>
            </div>
            <div class="list-item-time">{{ $fr->created_at?->diffForHumans() }}</div>
          </div>
          @endforeach
        </div>
        @endif
        @endif

      </div>

    </div>

  </div>
</section>
@endsection

@section('page_scripts')
<script src="{{ app_public_asset('panel-assets/js/Chart.min.js') }}" defer></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
  if (typeof Chart === 'undefined') {
    return;
  }

  // 1. Admin / Super Admin uchun Sayt Haftalik Tashriflari Grafigi
  var mainCanvas = document.getElementById('dashboard-weekly-activity-chart');
  if (mainCanvas) {
    var daysData = @json($weeklyActivity);
    var labels = daysData.map(function(d) { return d.label + ' (' + d.full_date + ')'; });
    var viewsValues = daysData.map(function(d) { return d.views || d.count || 0; });
    var uniquesValues = daysData.map(function(d) { return d.uniques || 0; });

    var ctx = mainCanvas.getContext('2d');
    var gradientViews = ctx.createLinearGradient(0, 0, 0, 250);
    gradientViews.addColorStop(0, 'rgba(99, 102, 241, 0.28)');
    gradientViews.addColorStop(1, 'rgba(99, 102, 241, 0.00)');

    var gradientUniques = ctx.createLinearGradient(0, 0, 0, 250);
    gradientUniques.addColorStop(0, 'rgba(16, 185, 129, 0.28)');
    gradientUniques.addColorStop(1, 'rgba(16, 185, 129, 0.00)');

    var chart = new Chart(ctx, {
      type: 'line',
      data: {
        labels: labels,
        datasets: [
          {
            label: "Umumiy ko'rishlar (Pageviews)",
            data: viewsValues,
            borderColor: '#6366f1',
            backgroundColor: gradientViews,
            borderWidth: 2.8,
            pointRadius: 4,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#6366f1',
            pointBorderWidth: 2,
            fill: true,
            tension: 0.38,
          },
          {
            label: "Noyob mehmonlar (Unique)",
            data: uniquesValues,
            borderColor: '#10b981',
            backgroundColor: gradientUniques,
            borderWidth: 2.4,
            borderDash: [4, 4],
            pointRadius: 3.5,
            pointBackgroundColor: '#fff',
            pointBorderColor: '#10b981',
            pointBorderWidth: 2,
            fill: true,
            tension: 0.38,
          }
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: true, position: 'top', align: 'end' },
        },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#94a3b8', font: { size: 11.5 } } },
          y: { beginAtZero: true, grid: { color: 'rgba(148, 163, 184, 0.12)' }, ticks: { color: '#94a3b8', precision: 0 } },
        },
        interaction: { intersect: false, mode: 'index' },
      },
    });

    var toggleGroup = document.getElementById('chart-dataset-toggle');
    if (toggleGroup) {
      var buttons = toggleGroup.querySelectorAll('button');
      buttons.forEach(function(btn) {
        btn.addEventListener('click', function() {
          buttons.forEach(function(b) {
            b.classList.remove('btn-primary', 'active');
            b.classList.add('btn-outline-primary');
          });
          btn.classList.remove('btn-outline-primary');
          btn.classList.add('btn-primary', 'active');

          var viewMode = btn.getAttribute('data-view');
          chart.data.datasets[0].hidden = (viewMode === 'uniques');
          chart.data.datasets[1].hidden = (viewMode === 'views');
          chart.update();
        });
      });
    }
  }

  // 2. Editor / Moderator uchun Rolga Mos 7 Kunlik Grafik
  var roleCanvas = document.getElementById('dashboard-role-chart');
  if (roleCanvas) {
    var isEditor = @json($isOnlyEditor);
    var roleData = @json($isOnlyEditor ? ($contentWeeklyStats['days'] ?? []) : ($moderationWeeklyStats['days'] ?? []));
    var roleLabels = roleData.map(function(d) { return d.label + ' (' + d.full_date + ')'; });
    var primaryVals = roleData.map(function(d) { return d.primary || 0; });
    var secondaryVals = roleData.map(function(d) { return d.secondary || 0; });

    new Chart(roleCanvas.getContext('2d'), {
      type: 'bar',
      data: {
        labels: roleLabels,
        datasets: [
          {
            label: isEditor ? "Yangiliklar" : "Izohlar va Murojaatlar",
            data: primaryVals,
            backgroundColor: isEditor ? 'rgba(16, 185, 129, 0.78)' : 'rgba(139, 92, 246, 0.78)',
            borderRadius: 6,
          },
          {
            label: isEditor ? "Qo‘llanmalar va Tadbirlar" : "Global Chat xabarlari",
            data: secondaryVals,
            backgroundColor: isEditor ? 'rgba(59, 130, 246, 0.72)' : 'rgba(244, 63, 94, 0.72)',
            borderRadius: 6,
          }
        ],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: true, position: 'top', align: 'end' } },
        scales: {
          x: { grid: { display: false }, ticks: { color: '#94a3b8' } },
          y: { beginAtZero: true, grid: { color: 'rgba(148, 163, 184, 0.12)' }, ticks: { color: '#94a3b8', precision: 0 } },
        },
      },
    });
  }
});
</script>
@endsection

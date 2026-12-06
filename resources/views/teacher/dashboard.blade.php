@php
  $teacherName = $user->buildNameFromParts() ?: $user->name;
  $teacherInitial = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim((string) $teacherName), 0, 1) ?: 'U');
  $teacherAvatar = $user->avatar_url;
  $canCreateCourseNow = $courseOpenState === 'admin' || $courseOpenState === 'approved';
@endphp

<x-layouts.main title="Ustoz Dashboardi">
@push('page_styles')
<style>
  .td-wrap {
    padding: 124px 0 80px;
    min-height: 85vh;
  }
  @media (max-width: 991px) {
    .td-wrap { padding-top: 96px; }
  }

  /* Hero */
  .td-hero {
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.14), rgba(14, 165, 233, 0.10));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.22));
    border-radius: 24px;
    padding: 26px 28px;
    margin-bottom: 22px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
  }
  .td-hero-left {
    display: flex;
    align-items: center;
    gap: 16px;
    min-width: 0;
  }
  .td-avatar {
    width: 64px;
    height: 64px;
    border-radius: 18px;
    background: linear-gradient(135deg, #4f46e5, #0ea5e9);
    color: #fff;
    font-size: 1.5rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    flex-shrink: 0;
    box-shadow: 0 10px 24px rgba(79, 70, 229, 0.28);
  }
  .td-avatar img { width: 100%; height: 100%; object-fit: cover; }
  .td-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.72rem;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    color: #4f46e5;
    background: rgba(79, 70, 229, 0.12);
    padding: 4px 10px;
    border-radius: 999px;
    margin-bottom: 6px;
  }
  [data-theme="dark"] .td-kicker { color: #a5b4fc; background: rgba(99, 102, 241, 0.2); }
  .td-hero h1 {
    font-size: 1.65rem;
    font-weight: 800;
    margin: 0 0 4px;
    line-height: 1.2;
    color: var(--text, #0f172a);
  }
  .td-hero-sub {
    margin: 0;
    font-size: 0.9rem;
    color: var(--muted, #64748b);
  }
  .td-hero-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: center;
  }

  /* Quick section nav pills */
  .td-subnav {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 22px;
  }
  .td-subnav a {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 8px 14px;
    border-radius: 12px;
    font-size: 0.84rem;
    font-weight: 700;
    text-decoration: none;
    color: var(--text, #1e293b);
    background: var(--surface, rgba(255, 255, 255, 0.85));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.22));
    transition: all 0.2s ease;
  }
  .td-subnav a:hover {
    border-color: #6366f1;
    color: #4f46e5;
    transform: translateY(-1px);
  }
  [data-theme="dark"] .td-subnav a:hover { color: #a5b4fc; }
  .td-pill-count {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 800;
    background: rgba(99, 102, 241, 0.14);
    color: #4f46e5;
  }
  [data-theme="dark"] .td-pill-count { color: #c7d2fe; background: rgba(99, 102, 241, 0.25); }
  .td-pill-count--alert {
    background: rgba(239, 68, 68, 0.16);
    color: #dc2626;
  }
  [data-theme="dark"] .td-pill-count--alert { color: #fca5a5; }

  /* KPI Grid */
  .td-kpi-grid {
    display: grid;
    grid-template-columns: repeat(6, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 26px;
  }
  @media (max-width: 1200px) { .td-kpi-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
  @media (max-width: 640px) { .td-kpi-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }

  .td-kpi {
    background: var(--surface, rgba(255, 255, 255, 0.9));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.2));
    border-radius: 18px;
    padding: 16px 18px;
    position: relative;
    overflow: hidden;
    text-decoration: none;
    color: inherit;
    display: block;
    transition: transform 0.2s ease, border-color 0.2s ease;
  }
  .td-kpi:hover { transform: translateY(-2px); border-color: rgba(99, 102, 241, 0.45); }
  .td-kpi::before { content:''; position:absolute; top:0; left:0; right:0; height:3px; }
  .td-kpi--indigo::before { background: linear-gradient(90deg, #6366f1, #818cf8); }
  .td-kpi--sky::before { background: linear-gradient(90deg, #0ea5e9, #38bdf8); }
  .td-kpi--amber::before { background: linear-gradient(90deg, #f59e0b, #fbbf24); }
  .td-kpi--emerald::before { background: linear-gradient(90deg, #10b981, #34d399); }
  .td-kpi--rose::before { background: linear-gradient(90deg, #ef4444, #f97316); }
  .td-kpi--violet::before { background: linear-gradient(90deg, #8b5cf6, #a78bfa); }

  .td-kpi-val {
    font-size: 1.65rem;
    font-weight: 800;
    line-height: 1.1;
    color: var(--text, #0f172a);
    margin-bottom: 4px;
  }
  .td-kpi-lbl {
    font-size: 0.78rem;
    font-weight: 700;
    color: var(--muted, #64748b);
  }
  .td-kpi-sub {
    font-size: 0.72rem;
    color: var(--muted, #64748b);
    margin-top: 4px;
    opacity: 0.85;
  }

  /* Two-column layout */
  .td-grid-2 {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
    margin-bottom: 22px;
  }
  @media (max-width: 991px) { .td-grid-2 { grid-template-columns: 1fr; } }

  /* Section Card */
  .td-card {
    background: var(--surface, rgba(255, 255, 255, 0.92));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.2));
    border-radius: 20px;
    padding: 22px;
    margin-bottom: 22px;
  }
  .td-grid-2 .td-card { margin-bottom: 0; }
  .td-card-head {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
    padding-bottom: 12px;
    border-bottom: 1px solid var(--border, rgba(148, 163, 184, 0.16));
  }
  .td-card-title {
    font-size: 1.05rem;
    font-weight: 800;
    margin: 0 0 2px;
    color: var(--text, #0f172a);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .td-card-sub {
    font-size: 0.82rem;
    color: var(--muted, #64748b);
    margin: 0;
  }

  /* Badges */
  .td-badge {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 0.72rem;
    font-weight: 700;
    white-space: nowrap;
  }
  .td-badge--success { background: rgba(16, 185, 129, 0.14); color: #059669; }
  .td-badge--warning { background: rgba(245, 158, 11, 0.16); color: #b45309; }
  .td-badge--danger { background: rgba(239, 68, 68, 0.14); color: #dc2626; }
  .td-badge--info { background: rgba(99, 102, 241, 0.14); color: #4f46e5; }
  .td-badge--muted { background: rgba(148, 163, 184, 0.18); color: var(--muted, #475569); }
  [data-theme="dark"] .td-badge--success { color: #34d399; }
  [data-theme="dark"] .td-badge--warning { color: #fbbf24; }
  [data-theme="dark"] .td-badge--danger { color: #f87171; }
  [data-theme="dark"] .td-badge--info { color: #a5b4fc; }

  /* Rows & Lists */
  .td-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .td-item {
    border: 1px solid var(--border, rgba(148, 163, 184, 0.18));
    border-radius: 14px;
    padding: 13px 15px;
    background: rgba(148, 163, 184, 0.04);
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
  }
  .td-item-main { min-width: 0; flex: 1 1 220px; }
  .td-item-title {
    font-weight: 700;
    font-size: 0.92rem;
    color: var(--text, #0f172a);
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .td-item-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    font-size: 0.78rem;
    color: var(--muted, #64748b);
  }
  .td-item-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }

  /* Course open request box */
  .td-open-box {
    border-radius: 16px;
    padding: 16px 18px;
    border: 1px dashed rgba(99, 102, 241, 0.4);
    background: rgba(99, 102, 241, 0.05);
  }
  .td-textarea {
    width: 100%;
    padding: 10px 13px;
    border-radius: 12px;
    border: 1px solid var(--border, rgba(148, 163, 184, 0.35));
    background: var(--surface, #fff);
    color: var(--text, #0f172a);
    font-size: 0.88rem;
    resize: vertical;
    margin-bottom: 10px;
  }
  .td-empty {
    text-align: center;
    padding: 26px 14px;
    color: var(--muted, #64748b);
    font-size: 0.88rem;
  }
  .td-empty i { font-size: 1.6rem; display: block; margin-bottom: 8px; opacity: 0.65; }
  .td-btn-xs {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 6px 11px;
    border-radius: 10px;
    font-size: 0.78rem;
    font-weight: 700;
    text-decoration: none;
    border: 1px solid var(--border, rgba(148, 163, 184, 0.3));
    background: transparent;
    color: var(--text, #0f172a);
    cursor: pointer;
    transition: all 0.18s ease;
  }
  .td-btn-xs:hover { border-color: #6366f1; color: #4f46e5; }
  [data-theme="dark"] .td-btn-xs:hover { color: #a5b4fc; }
  .td-btn-xs--primary {
    background: #4f46e5;
    border-color: #4f46e5;
    color: #fff !important;
  }
  .td-btn-xs--primary:hover { background: #4338ca; }
  .td-btn-xs--success {
    background: #059669;
    border-color: #059669;
    color: #fff !important;
  }
  .td-btn-xs--success:hover { background: #047857; }
  .td-btn-xs--danger {
    border-color: rgba(239, 68, 68, 0.45);
    color: #dc2626 !important;
  }
  .td-btn-xs--danger:hover { background: rgba(239, 68, 68, 0.1); }
</style>
@endpush

<section class="td-wrap">
  <div class="container">

    {{-- HERO --}}
    <div class="td-hero">
      <div class="td-hero-left">
        <div class="td-avatar">
          @if($teacherAvatar)
            <img src="{{ $teacherAvatar }}" alt="{{ $teacherName }}">
          @else
            {{ $teacherInitial }}
          @endif
        </div>
        <div>
          <span class="td-kicker">
            <i class="fa-solid fa-chalkboard-user"></i>
            Ustoz Ishchi Paneli
          </span>
          <h1>Salom, {{ $teacherName }}!</h1>
          <p class="td-hero-sub">
            Imtihonlar, kurs ochish so‘rovlari, kursga yozilgan o‘quvchilar va natijalarni shu yerdan tartibli boshqaring.
            @if($linkedTeacherProfile)
              · <a href="{{ route('teacher.show', $linkedTeacherProfile) }}" style="color:#4f46e5;font-weight:700;text-decoration:none;">Ommaviy ustoz sahifam ({{ $linkedTeacherCommentsCount }} izoh) →</a>
            @endif
          </p>
        </div>
      </div>

      <div class="td-hero-actions">
        <a href="{{ route('teacher.chat.index') }}" class="btn btn-sm" style="background:linear-gradient(135deg,#0ea5e9,#4f46e5);border:none;">
          <i class="fa-solid fa-comments"></i> Ustozlar chati
        </a>
        <a href="{{ route('profile.exams.create') }}" class="btn btn-sm">
          <i class="fa-solid fa-plus"></i> Yangi imtihon
        </a>
        @if($canCreateCourseNow)
          <a href="{{ route('teacher.courses.create') }}" class="btn btn-outline btn-sm">
            <i class="fa-solid fa-book-open"></i> Yangi kurs ochish
          </a>
        @elseif($courseOpenState === 'request')
          <a href="#course-open-request" class="btn btn-outline btn-sm">
            <i class="fa-solid fa-paper-plane"></i> Kurs ochishga ruxsat so‘rash
          </a>
        @endif
        <a href="{{ route('profile.exams.results') }}" class="btn btn-outline btn-sm">
          <i class="fa-solid fa-chart-column"></i> Natijalar
        </a>
        <a href="{{ route('profile.show') }}" class="btn btn-outline btn-sm">
          <i class="fa-solid fa-user"></i> Shaxsiy profil
        </a>
      </div>
    </div>

    {{-- QUICK JUMP NAV --}}
    <nav class="td-subnav" aria-label="Ustoz dashboard bo‘limlari">
      <a href="{{ route('teacher.chat.index') }}" style="border-color:rgba(79,70,229,0.45);background:rgba(79,70,229,0.08);">
        <i class="fa-solid fa-comments" style="color:#4f46e5;"></i> Ustozlar chati
        <span class="td-pill-count">{{ $teacherChatCount ?? 0 }}</span>
      </a>
      <a href="#td-enrollments">
        <i class="fa-solid fa-user-check"></i> Kurs arizalari
        <span class="td-pill-count {{ $enrollmentStats['pending'] > 0 ? 'td-pill-count--alert' : '' }}">{{ $enrollmentStats['pending'] }}</span>
      </a>
      <a href="#td-exams">
        <i class="fa-solid fa-file-signature"></i> Mening imtihonlarim
        <span class="td-pill-count">{{ $examStats['total'] }}</span>
      </a>
      <a href="#td-courses">
        <i class="fa-solid fa-book-open"></i> Mening kurslarim
        <span class="td-pill-count">{{ $courseStats['total'] }}</span>
      </a>
      <a href="#course-open-request">
        <i class="fa-solid fa-key"></i> Kurs ochish ruxsati
      </a>
      <a href="#td-results">
        <i class="fa-solid fa-award"></i> Oxirgi natijalar
        <span class="td-pill-count {{ $examStats['pending_grading'] > 0 ? 'td-pill-count--alert' : '' }}">{{ $examStats['submissions'] }}</span>
      </a>
    </nav>

    {{-- 6 KPI CARDS --}}
    <div class="td-kpi-grid">
      <a href="#td-exams" class="td-kpi td-kpi--indigo">
        <div class="td-kpi-val">{{ number_format($examStats['total']) }}</div>
        <div class="td-kpi-lbl">Mening imtihonlarim</div>
        <div class="td-kpi-sub">{{ $examStats['active'] }} faol · {{ $examStats['draft'] }} qoralama</div>
      </a>

      <a href="{{ route('profile.exams.results') }}" class="td-kpi td-kpi--sky">
        <div class="td-kpi-val">{{ number_format($examStats['submissions']) }}</div>
        <div class="td-kpi-lbl">Imtihon topshirganlar</div>
        <div class="td-kpi-sub">O‘tish ko‘rsatkichi: {{ $examStats['pass_rate'] }}%</div>
      </a>

      <a href="{{ route('profile.exams.results') }}" class="td-kpi td-kpi--rose">
        <div class="td-kpi-val" style="{{ $examStats['pending_grading'] > 0 ? 'color:#dc2626;' : '' }}">{{ number_format($examStats['pending_grading']) }}</div>
        <div class="td-kpi-lbl">Baholash kutilmoqda</div>
        <div class="td-kpi-sub">Yozma (ochiq) javoblar</div>
      </a>

      <a href="#td-courses" class="td-kpi td-kpi--violet">
        <div class="td-kpi-val">{{ number_format($courseStats['total']) }}</div>
        <div class="td-kpi-lbl">Mening kurslarim</div>
        <div class="td-kpi-sub">
          {{ $courseStats['published'] }} faol
          @if($courseStats['limit'] !== null)
            · limit: {{ $courseStats['total'] }}/{{ $courseStats['limit'] }}
          @endif
        </div>
      </a>

      <a href="#td-enrollments" class="td-kpi td-kpi--amber">
        <div class="td-kpi-val" style="{{ $enrollmentStats['pending'] > 0 ? 'color:#d97706;' : '' }}">{{ number_format($enrollmentStats['pending']) }}</div>
        <div class="td-kpi-lbl">Kutilayotgan arizalar</div>
        <div class="td-kpi-sub">Tasdiq kutilayotgan o‘quvchilar</div>
      </a>

      <a href="#td-enrollments" class="td-kpi td-kpi--emerald">
        <div class="td-kpi-val">{{ number_format($enrollmentStats['approved']) }}</div>
        <div class="td-kpi-lbl">Qabul qilinganlar</div>
        <div class="td-kpi-sub">Jami arizalar: {{ $enrollmentStats['total'] }}</div>
      </a>
    </div>

    {{-- ROW 1: KURS OCHISH RUXSATI + KUTILAYOTGAN ARIZALAR --}}
    <div class="td-grid-2">
      {{-- Kurs ochish ruxsati --}}
      <section class="td-card" id="course-open-request">
        <div class="td-card-head">
          <div>
            <h2 class="td-card-title"><i class="fa-solid fa-key" style="color:#6366f1;"></i> Kurs ochish ruxsati va holati</h2>
            <p class="td-card-sub">Yangi kurs yaratish uchun ruxsat olish va limit holati</p>
          </div>
          @if($courseOpenState === 'approved' || $courseOpenState === 'admin')
            <span class="td-badge td-badge--success"><i class="fa-solid fa-circle-check"></i> Ruxsat ochiq</span>
          @elseif($courseOpenState === 'pending')
            <span class="td-badge td-badge--warning"><i class="fa-solid fa-clock"></i> Ko‘rib chiqilmoqda</span>
          @elseif($courseOpenState === 'limit')
            <span class="td-badge td-badge--muted"><i class="fa-solid fa-lock"></i> Limit to‘lgan</span>
          @else
            <span class="td-badge td-badge--info"><i class="fa-solid fa-paper-plane"></i> So‘rov yuborish mumkin</span>
          @endif
        </div>

        <div class="td-open-box">
          @if($user->isDonor() && $user->isTeacher())
            <p style="font-size:0.82rem;margin:0 0 10px;color:var(--muted);">
              <i class="fa-solid fa-gem" style="color:{{ $user->donorUsernameColor() ?? '#6366f1' }};"></i>
              Donor imtiyozi (<strong>{{ $user->donorRankLabel() }}</strong>): jami <strong>{{ $user->donorCourseLimit() }}</strong> ta kurs ochish mumkin (ochilgan: {{ $courseStats['total'] }}).
            </p>
          @endif

          @if($courseOpenState === 'admin')
            <p style="margin:0 0 12px;font-size:0.88rem;">Admin huquqi bilan istalgancha kurs ochishingiz mumkin.</p>
            <a href="{{ route('teacher.courses.create') }}" class="btn btn-sm">
              <i class="fa-solid fa-plus"></i> Yangi kurs yaratish
            </a>
          @elseif($courseOpenState === 'limit')
            <p style="margin:0;font-size:0.88rem;color:var(--muted);">
              @if($user->isDonor())
                Siz donor imtiyozingiz bo‘yicha ruxsat etilgan barcha ({{ $user->donorCourseLimit() }} ta) kursni ochdingiz.
              @else
                Bitta o‘qituvchi akkaunti 1 ta kurs ocha oladi. Mavjud kursingizni quyida tahrirlashingiz mumkin.
              @endif
            </p>
          @elseif($courseOpenState === 'approved')
            <p style="margin:0 0 12px;font-size:0.88rem;color:#059669;font-weight:600;">
              <i class="fa-solid fa-check-circle"></i> Admin sizning so‘rovingizni tasdiqladi! Endi kurs yaratishingiz mumkin.
            </p>
            <a href="{{ route('teacher.courses.create') }}" class="btn btn-sm">
              <i class="fa-solid fa-book-open"></i> Kurs yaratish sahifasiga o‘tish
            </a>
          @elseif($courseOpenState === 'pending')
            <p style="margin:0 0 8px;font-size:0.88rem;font-weight:600;">
              <i class="fa-solid fa-hourglass-half" style="color:#f59e0b;"></i> Kurs ochish so‘rovingiz adminga yuborilgan, tasdiq kutilmoqda.
            </p>
            @if($user->course_open_request_reason)
              <p style="margin:0;font-size:0.82rem;color:var(--muted);padding:8px 10px;border-radius:10px;background:rgba(148,163,184,0.1);">
                <strong>Yuborilgan izoh:</strong> {{ $user->course_open_request_reason }}
              </p>
            @endif
          @else
            <form method="POST" action="{{ route('teacher.courses.request') }}">
              @csrf
              <label for="td-course-reason" style="display:block;font-size:0.82rem;font-weight:700;margin-bottom:6px;">
                Qaysi fandan va qanday kurs ochmoqchisiz? (qisqacha izoh)
              </label>
              <textarea id="td-course-reason" name="reason" rows="3" maxlength="1000" required minlength="10"
                class="td-textarea" placeholder="Masalan: 9-11-sinflar uchun Matematika (DTM tayyorlov) kursi ochmoqchiman...">{{ old('reason') }}</textarea>
              <button type="submit" class="btn btn-sm">
                <i class="fa-solid fa-paper-plane"></i> Admin tasdig‘iga so‘rov yuborish
              </button>
            </form>
          @endif
        </div>
      </section>

      {{-- Kutilayotgan kursga yozilish arizalari --}}
      <section class="td-card" id="td-enrollments">
        <div class="td-card-head">
          <div>
            <h2 class="td-card-title">
              <i class="fa-solid fa-clipboard-check" style="color:#f59e0b;"></i>
              Kursga yozilish arizalari
              @if($enrollmentStats['pending'] > 0)
                <span class="td-badge td-badge--warning">{{ $enrollmentStats['pending'] }} yangi</span>
              @endif
            </h2>
            <p class="td-card-sub">O‘quvchilarning kurslaringizga yuborgan so‘rovlarini tasdiqlang yoki rad eting</p>
          </div>
          @if($courses->isNotEmpty())
            <a href="{{ route('teacher.enrollments.index') }}" class="td-btn-xs">
              Barchasi ({{ $enrollmentStats['total'] }}) →
            </a>
          @endif
        </div>

        @if($pendingEnrollments->isNotEmpty())
          <div class="td-list">
            @foreach($pendingEnrollments as $pen)
              <div class="td-item">
                <div class="td-item-main">
                  <div class="td-item-title">
                    <span>{{ $pen->user?->name ?: 'O‘quvchi' }}</span>
                    @if($pen->user?->grade)
                      <span class="td-badge td-badge--info">{{ $pen->user->grade }}</span>
                    @endif
                  </div>
                  <div class="td-item-meta">
                    <span><i class="fa-solid fa-book-open"></i> {{ $pen->course ? localized_model_value($pen->course, 'title') : '—' }}</span>
                    @if($pen->contact_phone)
                      <span><i class="fa-solid fa-phone"></i> {{ $pen->contact_phone }}</span>
                    @endif
                    <span><i class="fa-regular fa-clock"></i> {{ $pen->created_at?->diffForHumans() }}</span>
                  </div>
                  @if($pen->note)
                    <div style="font-size:0.78rem;color:var(--muted);margin-top:5px;">“{{ \Illuminate\Support\Str::limit($pen->note, 140) }}”</div>
                  @endif
                </div>
                <div class="td-item-actions">
                  <form action="{{ route('teacher.enrollments.approve', $pen) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="td-btn-xs td-btn-xs--success">
                      <i class="fa-solid fa-check"></i> Tasdiqlash
                    </button>
                  </form>
                  <form action="{{ route('teacher.enrollments.reject', $pen) }}" method="POST" style="display:inline;" onsubmit="return confirm('Ushbu arizani rad etasizmi?');">
                    @csrf
                    <button type="submit" class="td-btn-xs td-btn-xs--danger">
                      <i class="fa-solid fa-xmark"></i> Rad etish
                    </button>
                  </form>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="td-empty">
            <i class="fa-solid fa-circle-check" style="color:#10b981;"></i>
            Hozircha tasdiq kutilayotgan kurs arizalari yo‘q.
          </div>
        @endif
      </section>
    </div>

    {{-- ROW 2: MENING IMTIHONLARIM --}}
    <section class="td-card" id="td-exams">
      <div class="td-card-head">
        <div>
          <h2 class="td-card-title"><i class="fa-solid fa-file-signature" style="color:#4f46e5;"></i> Mening imtihonlarim</h2>
          <p class="td-card-sub">Imtihon ochish, savollar qo‘shish, fayldan import qilish va natijalarni boshqarish</p>
        </div>
        <div class="td-item-actions">
          <a href="{{ route('profile.exams.create') }}" class="td-btn-xs td-btn-xs--primary">
            <i class="fa-solid fa-plus"></i> Yangi imtihon
          </a>
          <a href="{{ route('profile.exams.index') }}" class="td-btn-xs">
            <i class="fa-solid fa-sliders"></i> Barcha imtihonlar
          </a>
          <a href="{{ route('profile.exams.results') }}" class="td-btn-xs">
            <i class="fa-solid fa-chart-column"></i> Natijalar & Baholash
          </a>
          @if($examStats['submissions'] > 0)
            <a href="{{ route('profile.exams.results.export') }}" class="td-btn-xs">
              <i class="fa-solid fa-file-csv"></i> CSV
            </a>
          @endif
        </div>
      </div>

      @if($exams->isNotEmpty())
        <div class="td-list">
          @foreach($exams as $exam)
            <div class="td-item">
              <div class="td-item-main">
                <div class="td-item-title">
                  <span>{{ $exam->title }}</span>
                  @if($exam->is_active)
                    <span class="td-badge td-badge--success">Faol</span>
                  @else
                    <span class="td-badge td-badge--warning">Qoralama ({{ $exam->questionsProgressLabel() }} savol)</span>
                  @endif
                </div>
                <div class="td-item-meta">
                  <span><i class="fa-solid fa-list-check"></i> Savollar: {{ $exam->questions_count }}/{{ $exam->required_questions }}</span>
                  <span><i class="fa-solid fa-users"></i> Topshirganlar: {{ $exam->submitted_results_count }}</span>
                  <span><i class="fa-regular fa-clock"></i> {{ $exam->duration_minutes }} daqiqa</span>
                  <span><i class="fa-regular fa-calendar"></i> {{ $exam->created_at?->format('d.m.Y') }}</span>
                </div>
              </div>
              <div class="td-item-actions">
                <a href="{{ route('profile.exams.questions.index', $exam) }}" class="td-btn-xs td-btn-xs--primary">
                  <i class="fa-solid fa-list-ol"></i> Savollar
                </a>
                <a href="{{ route('profile.exams.import.create', $exam) }}" class="td-btn-xs">
                  <i class="fa-solid fa-file-import"></i> Import
                </a>
                <a href="{{ route('profile.exams.edit', $exam) }}" class="td-btn-xs">
                  <i class="fa-solid fa-pen"></i> Tahrirlash
                </a>
              </div>
            </div>
          @endforeach
        </div>
      @else
        <div class="td-empty">
          <i class="fa-solid fa-file-circle-plus"></i>
          Hali birorta imtihon yaratmagansiz. Yuqoridagi <strong>“Yangi imtihon”</strong> tugmasi orqali birinchi imtihoningizni oching.
        </div>
      @endif
    </section>

    {{-- ROW 3: MENING KURSLARIM + OXIRGI NATIJALAR --}}
    <div class="td-grid-2">
      {{-- Mening kurslarim --}}
      <section class="td-card" id="td-courses">
        <div class="td-card-head">
          <div>
            <h2 class="td-card-title"><i class="fa-solid fa-book-open" style="color:#8b5cf6;"></i> Mening kurslarim</h2>
            <p class="td-card-sub">Yaratgan kurslaringiz holati va o‘quvchilar soni</p>
          </div>
          @if($canCreateCourseNow)
            <a href="{{ route('teacher.courses.create') }}" class="td-btn-xs td-btn-xs--primary">
              <i class="fa-solid fa-plus"></i> Kurs ochish
            </a>
          @endif
        </div>

        @if($courses->isNotEmpty())
          <div class="td-list">
            @foreach($courses as $course)
              @php
                $courseStatusBadge = match ($course->status) {
                  \App\Models\Course::STATUS_PUBLISHED => ['Nashr qilingan', 'td-badge--success'],
                  \App\Models\Course::STATUS_PENDING_VERIFICATION => ['Tekshiruvda', 'td-badge--warning'],
                  default => ['Qoralama', 'td-badge--muted'],
                };
              @endphp
              <div class="td-item">
                <div class="td-item-main">
                  <div class="td-item-title">
                    <span>{{ localized_model_value($course, 'title') }}</span>
                    <span class="td-badge {{ $courseStatusBadge[1] }}">{{ $courseStatusBadge[0] }}</span>
                  </div>
                  <div class="td-item-meta">
                    <span><i class="fa-solid fa-users"></i> Tasdiqlangan: {{ $course->approved_enrollments_count }}</span>
                    @if($course->pending_enrollments_count > 0)
                      <span style="color:#d97706;font-weight:700;"><i class="fa-solid fa-clock"></i> Kutilmoqda: {{ $course->pending_enrollments_count }}</span>
                    @endif
                    @if($course->start_date)
                      <span><i class="fa-regular fa-calendar"></i> {{ $course->start_date->format('d.m.Y') }}</span>
                    @endif
                  </div>
                  @if($course->status === \App\Models\Course::STATUS_DRAFT && $course->rejection_reason)
                    <div style="margin-top:6px;padding:6px 10px;border-radius:8px;background:rgba(239,68,68,0.1);color:#dc2626;font-size:0.78rem;">
                      <strong>Rad etish sababi:</strong> {{ $course->rejection_reason }}
                    </div>
                  @endif
                </div>
                <div class="td-item-actions">
                  <a href="{{ route('teacher.courses.edit', $course) }}" class="td-btn-xs">
                    <i class="fa-solid fa-pen"></i> Tahrirlash
                  </a>
                  <a href="{{ route('courses.show', $course) }}" class="td-btn-xs">
                    <i class="fa-solid fa-eye"></i> Ko‘rish
                  </a>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="td-empty">
            <i class="fa-solid fa-book-open"></i>
            Hali birorta kurs yaratmagansiz.
          </div>
        @endif
      </section>

      {{-- Oxirgi imtihon natijalari --}}
      <section class="td-card" id="td-results">
        <div class="td-card-head">
          <div>
            <h2 class="td-card-title"><i class="fa-solid fa-award" style="color:#0ea5e9;"></i> Oxirgi imtihon natijalari</h2>
            <p class="td-card-sub">Imtihonlaringizni topshirgan oxirgi o‘quvchilar</p>
          </div>
          <a href="{{ route('profile.exams.results') }}" class="td-btn-xs">Barchasi →</a>
        </div>

        @if($recentResults->isNotEmpty())
          <div class="td-list">
            @foreach($recentResults as $res)
              <div class="td-item">
                <div class="td-item-main">
                  <div class="td-item-title">
                    <span>{{ $res->user?->name ?: 'O‘quvchi' }}</span>
                    @if($res->passed)
                      <span class="td-badge td-badge--success">O‘tdi</span>
                    @else
                      <span class="td-badge td-badge--danger">O‘tmadi</span>
                    @endif
                  </div>
                  <div class="td-item-meta">
                    <span><i class="fa-solid fa-file-signature"></i> {{ $res->exam?->title ?: 'Imtihon' }}</span>
                    <span><i class="fa-solid fa-star"></i> {{ $res->points_earned }}/{{ $res->points_max }} ball</span>
                    <span><i class="fa-regular fa-clock"></i> {{ $res->submitted_at?->diffForHumans() }}</span>
                  </div>
                </div>
                <div class="td-item-actions">
                  <a href="{{ route('profile.exams.results.show', $res) }}" class="td-btn-xs">
                    <i class="fa-solid fa-magnifying-glass"></i> Tekshirish
                  </a>
                </div>
              </div>
            @endforeach
          </div>
        @else
          <div class="td-empty">
            <i class="fa-solid fa-chart-line"></i>
            Hozircha imtihonlaringiz bo‘yicha natijalar yo‘q.
          </div>
        @endif
      </section>
    </div>

  </div>
</section>
</x-layouts.main>

<x-layouts.main title="Ustozlar Chati">
@push('page_styles')
<style>
  .tchat-page {
    padding: 120px 0 70px;
    min-height: 85vh;
  }
  @media (max-width: 991px) {
    .tchat-page { padding-top: 94px; }
  }
  .tchat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }
  .tchat-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 16px;
    border-radius: 12px;
    font-size: 0.86rem;
    font-weight: 700;
    text-decoration: none;
    color: var(--text, #0f172a);
    background: var(--surface, rgba(255, 255, 255, 0.9));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.25));
    transition: all 0.2s ease;
  }
  .tchat-back:hover {
    border-color: #6366f1;
    color: #4f46e5;
    transform: translateX(-2px);
  }
  [data-theme="dark"] .tchat-back:hover { color: #a5b4fc; }

  .tchat-layout {
    display: grid;
    grid-template-columns: minmax(0, 1fr) 290px;
    gap: 20px;
    align-items: start;
  }
  @media (max-width: 991px) {
    .tchat-layout { grid-template-columns: minmax(0, 1fr); }
  }

  /* Dedicated chat page gets a taller, roomier message viewport */
  .tchat-layout .tc-messages {
    height: min(62vh, 540px);
    min-height: 380px;
  }

  .tchat-roster {
    background: var(--surface, rgba(255, 255, 255, 0.94));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.22));
    border-radius: 20px;
    padding: 18px;
  }
  .tchat-roster-title {
    font-size: 0.92rem;
    font-weight: 800;
    margin: 0 0 12px;
    padding-bottom: 10px;
    border-bottom: 1px solid var(--border, rgba(148, 163, 184, 0.16));
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: var(--text, #0f172a);
  }
  .tchat-roster-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    max-height: 520px;
    overflow-y: auto;
  }
  .tchat-member {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 7px 9px;
    border-radius: 12px;
    background: rgba(148, 163, 184, 0.05);
  }
  .tchat-member-av {
    width: 32px;
    height: 32px;
    border-radius: 10px;
    background: linear-gradient(135deg, #4f46e5, #0ea5e9);
    color: #fff;
    font-size: 0.78rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
  }
  .tchat-member-av img { width: 100%; height: 100%; object-fit: cover; }
  .tchat-member-info { min-width: 0; }
  .tchat-member-name {
    font-size: 0.82rem;
    font-weight: 700;
    color: var(--text, #0f172a);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }
  .tchat-member-role {
    font-size: 0.7rem;
    color: var(--muted, #64748b);
  }
</style>
@endpush

<section class="tchat-page">
  <div class="container">
    <div class="tchat-top">
      <a href="{{ route('teacher.dashboard') }}" class="tchat-back">
        <i class="fa-solid fa-arrow-left"></i> Ustoz Dashboardiga qaytish
      </a>
      <div style="display:flex;gap:8px;flex-wrap:wrap;">
        <a href="{{ route('profile.exams.index') }}" class="tchat-back">
          <i class="fa-solid fa-file-signature"></i> Imtihonlarim
        </a>
        <a href="{{ route('profile.show') }}" class="tchat-back">
          <i class="fa-solid fa-user"></i> Shaxsiy profil
        </a>
      </div>
    </div>

    <div class="tchat-layout">
      <div>
        @include('teacher.partials.chat-box')
      </div>

      <aside class="tchat-roster">
        <h3 class="tchat-roster-title">
          <span><i class="fa-solid fa-users" style="color:#4f46e5;"></i> A’zolar</span>
          <span style="font-size:0.76rem;color:var(--muted);">{{ $teacherColleaguesCount }}</span>
        </h3>
        <div class="tchat-roster-list">
          @forelse($colleagues as $col)
            @php
              $cName = $col->buildNameFromParts() ?: $col->name;
              $cInit = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr(trim((string) $cName), 0, 1) ?: 'U');
              $cRole = $col->roleRelation?->name ?? 'teacher';
            @endphp
            <div class="tchat-member">
              <div class="tchat-member-av">
                @if($col->avatar)
                  <img src="{{ app_storage_asset($col->avatar) }}" alt="{{ $cName }}">
                @else
                  {{ $cInit }}
                @endif
              </div>
              <div class="tchat-member-info">
                <div class="tchat-member-name">
                  {{ $cName }}
                  @if((int) $col->id === (int) $user->id)
                    <span style="color:#4f46e5;font-size:0.7rem;">(Siz)</span>
                  @endif
                </div>
                <div class="tchat-member-role">{{ $col->localizedRoleLabel($cRole) }}</div>
              </div>
            </div>
          @empty
            <p style="font-size:0.82rem;color:var(--muted);margin:0;">Hozircha a’zolar yo‘q.</p>
          @endforelse
        </div>
      </aside>
    </div>
  </div>
</section>
</x-layouts.main>

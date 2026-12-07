@php
    $isBlocked = $user->isCurrentlyBlocked();
    $avatarUrl = $user->avatar_url;
    $avatarInitial = $user->avatar_initial;

    $infoRows = [
        'ID' => (string) $user->id,
        "To'liq ism" => $user->name ?: '—',
        'Familiya' => $user->last_name ?: '—',
        'Ism' => $user->first_name ?: '—',
        'Email' => $user->email ?: '—',
        'Email tasdiqlangan' => $user->email_verified_at ? 'Ha — '.$user->email_verified_at->format('d.m.Y H:i') : "Yo'q",
        'Telefon' => $user->phone ?: '—',
        'Sinf' => $user->displayGrade('Kiritilmagan'),
        'Rol' => $user->role_label,
        'Holat' => $isBlocked ? 'Bloklangan' : 'Faol',
        'Onlayn holati' => $user->isOnlineNow() ? '🟢 Hozir onlayn' : 'Oflayn',
        'Oxirgi kirgan vaqti' => $user->last_seen_at
            ? $user->last_seen_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') . ' (' . $user->last_seen_at->timezone('Asia/Tashkent')->diffForHumans() . ')'
            : 'Hali kirmagan',
        "Ota-ona hisobi" => $user->is_parent ? 'Ha' : "Yo'q",
        'Telegram' => $user->telegram_chat_id ? "Bog'langan" : "Bog'lanmagan",
        'Google hisob' => $user->google_id ? "Bog'langan" : "Bog'lanmagan",
        "Parol almashtirish talabi" => $user->force_password_change ? 'Ha' : "Yo'q",
        'Oila kodi' => $user->family_link_code ?: '—',
        "Ro'yxatdan o'tgan" => $user->created_at ? $user->created_at->format('d.m.Y H:i') : '—',
        'Oxirgi yangilanish' => $user->updated_at ? $user->updated_at->format('d.m.Y H:i') : '—',
    ];

    if ((int) $user->total_donated > 0) {
        $infoRows['Donat darajasi'] = $user->donation_rank ?: '—';
        $infoRows['Jami donat'] = number_format((int) $user->total_donated, 0, '.', ' ')." so'm";
    }

    $blockRows = [
        'Holat' => $isBlocked ? 'Bloklangan' : 'Bloklanmagan',
        'Jazo soni' => (string) (int) $user->block_count,
        'Sabab' => $user->blocked_reason ?: '—',
        'Muddat' => $user->blocked_until ? $user->blocked_until->format('d.m.Y H:i') : 'Butun umr',
        'Kim bloklagan' => $blockedBy?->name ?: '—',
    ];

    $isTeacherAccount = $user->teacherProfile !== null || $user->hasRole(\App\Models\User::ROLE_TEACHER);

    $teacherRows = [
        "O'qituvchi profili" => $user->teacherProfile ? ('Mavjud'.($user->teacherProfile->is_active ? ' (faol)' : ' (nofaol)')) : "Yo'q",
        'Kurs ochish ruxsati' => $user->course_open_approved ? 'Berilgan' : 'Berilmagan',
        "Kutilayotgan so'rov" => $user->course_open_request_pending ? 'Ha' : "Yo'q",
        "So'rov sababi" => $user->course_open_request_reason ?: '—',
        "So'ralgan sana" => $user->course_open_requested_at ? $user->course_open_requested_at->format('d.m.Y H:i') : '—',
    ];

    $statCards = [
        'Izohlar' => $stats['comments'],
        'Layklar' => $stats['likes'],
        'Saqlanganlar' => $stats['bookmarks'],
        'Yaratgan kurslari' => $stats['createdCourses'],
        'Kursga yozilishlari' => $stats['enrollments'],
        'Imtihon natijalari' => $stats['examResults'],
        "O'tgan imtihonlar" => $stats['passedExams'],
        "O'rtacha ball" => $stats['averageScore'],
        "Bog'langan o'quvchilar" => $stats['linkedStudents'],
        "Bog'langan ota-onalar" => $stats['linkedParents'],
    ];

    $enrollmentStatusLabels = [
        'pending' => 'Kutilmoqda',
        'approved' => 'Tasdiqlangan',
        'rejected' => 'Rad etilgan',
    ];
@endphp

<div style="background:linear-gradient(135deg,#0f2557,#1d4ed8);color:#fff;padding:20px 24px;">
  <div style="display:flex;align-items:center;gap:16px;flex-wrap:wrap;">
    <div style="width:64px;height:64px;border-radius:50%;overflow:hidden;flex:0 0 64px;background:rgba(255,255,255,.16);display:flex;align-items:center;justify-content:center;font-size:1.6rem;font-weight:800;">
      @if ($avatarUrl)
        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" style="width:100%;height:100%;object-fit:cover;">
      @else
        {{ $avatarInitial }}
      @endif
    </div>
    <div style="min-width:0;flex:1 1 240px;">
      <div style="font-size:1.2rem;font-weight:800;line-height:1.2;">{{ $user->name }}</div>
      <div style="font-size:.82rem;opacity:.85;margin-top:2px;word-break:break-word;">{{ $user->email }}</div>
      <div style="display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;font-size:.75rem;font-weight:700;">
        <span style="background:rgba(255,255,255,.18);padding:3px 10px;border-radius:999px;">ID: {{ $user->id }}</span>
        <span style="background:rgba(255,255,255,.18);padding:3px 10px;border-radius:999px;">{{ $user->role_label }}</span>
        <span style="background:{{ $isBlocked ? '#dc2626' : '#16a34a' }};padding:3px 10px;border-radius:999px;">{{ $isBlocked ? 'Bloklangan' : 'Faol' }}</span>
        @if ($user->isOnlineNow())
          <span style="background:#10b981;padding:3px 10px;border-radius:999px;">Hozir onlayn</span>
        @elseif ($user->last_seen_at)
          <span style="background:rgba(255,255,255,.18);padding:3px 10px;border-radius:999px;">Oxirgi faollik: {{ $user->last_seen_at->timezone('Asia/Tashkent')->diffForHumans() }}</span>
        @else
          <span style="background:rgba(255,255,255,.18);padding:3px 10px;border-radius:999px;">Hali kirmagan</span>
        @endif
        <span style="background:rgba(255,255,255,.18);padding:3px 10px;border-radius:999px;">{{ $user->displayGrade('Sinf kiritilmagan') }}</span>
        @if ($user->is_parent)
          <span style="background:rgba(255,255,255,.18);padding:3px 10px;border-radius:999px;">Ota-ona</span>
        @endif
      </div>
    </div>
  </div>
</div>

<div style="padding:18px 24px 24px;background:#f8fafc;">
  <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;margin-bottom:14px;">
    <h6 style="margin:0 0 12px;font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#475569;">Asosiy ma'lumotlar</h6>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px 22px;">
      @foreach ($infoRows as $label => $value)
        <div>
          <div style="font-size:.68rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#94a3b8;">{{ $label }}</div>
          <div style="font-size:.9rem;font-weight:600;color:#0f172a;word-break:break-word;">{{ $value }}</div>
        </div>
      @endforeach
    </div>
  </div>

  @if ($isBlocked || (int) $user->block_count > 0 || $user->blocked_reason)
    <div style="background:#fff;border:1px solid #fecaca;border-radius:14px;padding:16px 18px;margin-bottom:14px;">
      <h6 style="margin:0 0 12px;font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#b91c1c;">Bloklash ma'lumotlari</h6>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px 22px;">
        @foreach ($blockRows as $label => $value)
          <div>
            <div style="font-size:.68rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#94a3b8;">{{ $label }}</div>
            <div style="font-size:.9rem;font-weight:600;color:#0f172a;word-break:break-word;">{{ $value }}</div>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  @if ($isTeacherAccount)
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;margin-bottom:14px;">
      <h6 style="margin:0 0 12px;font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#475569;">O'qituvchi / kurs ochish</h6>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px 22px;">
        @foreach ($teacherRows as $label => $value)
          <div>
            <div style="font-size:.68rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#94a3b8;">{{ $label }}</div>
            <div style="font-size:.9rem;font-weight:600;color:#0f172a;word-break:break-word;">{{ $value }}</div>
          </div>
        @endforeach
      </div>
    </div>
  @endif

  <h6 style="margin:0 0 10px;font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#475569;">Faollik</h6>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(130px,1fr));gap:10px;margin-bottom:14px;">
    @foreach ($statCards as $label => $value)
      <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:12px 14px;text-align:center;">
        <div style="font-size:1.3rem;font-weight:800;color:#1d4ed8;line-height:1.1;">{{ $value }}</div>
        <div style="font-size:.72rem;font-weight:600;color:#64748b;margin-top:2px;">{{ $label }}</div>
      </div>
    @endforeach
  </div>

  @if ($recentEnrollments->isNotEmpty())
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:14px 16px;margin-bottom:14px;">
      <h6 style="margin:0 0 10px;font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#475569;">So'nggi kursga yozilishlari</h6>
      <div class="table-responsive">
        <table class="table" style="margin:0;font-size:.85rem;">
          <thead>
            <tr>
              <th>Kurs</th>
              <th>Holat</th>
              <th>Sana</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($recentEnrollments as $enrollment)
              <tr>
                <td>{{ $enrollment->course?->title ?: '—' }}</td>
                <td>{{ $enrollmentStatusLabels[$enrollment->status] ?? ($enrollment->status ?: '—') }}</td>
                <td>{{ $enrollment->created_at ? $enrollment->created_at->format('d.m.Y H:i') : '—' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  @if ($recentResults->isNotEmpty())
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:14px 16px;margin-bottom:14px;">
      <h6 style="margin:0 0 10px;font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#475569;">So'nggi imtihon natijalari</h6>
      <div class="table-responsive">
        <table class="table" style="margin:0;font-size:.85rem;">
          <thead>
            <tr>
              <th>Imtihon</th>
              <th>Ball</th>
              <th>Natija</th>
              <th>Topshirilgan</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($recentResults as $result)
              <tr>
                <td>{{ $result->exam?->title ?: '—' }}</td>
                <td>{{ $result->score !== null ? $result->score : '—' }}</td>
                <td>
                  @if ($result->passed)
                    <span class="badge bg-success">O'tdi</span>
                  @else
                    <span class="badge bg-secondary">O'tmadi</span>
                  @endif
                </td>
                <td>{{ $result->submitted_at ? $result->submitted_at->format('d.m.Y H:i') : '—' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  @endif

  @if ($familyStudents->isNotEmpty() || $familyParents->isNotEmpty())
    <div style="background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:16px 18px;">
      <h6 style="margin:0 0 10px;font-size:.78rem;font-weight:800;letter-spacing:.06em;text-transform:uppercase;color:#475569;">Oila bog'lanishlari</h6>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(210px,1fr));gap:12px 22px;">
        <div>
          <div style="font-size:.68rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#94a3b8;">Bog'langan o'quvchilar</div>
          <div style="font-size:.9rem;font-weight:600;color:#0f172a;">{{ $familyStudents->isNotEmpty() ? $familyStudents->implode(', ') : '—' }}</div>
        </div>
        <div>
          <div style="font-size:.68rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;color:#94a3b8;">Bog'langan ota-onalar</div>
          <div style="font-size:.9rem;font-weight:600;color:#0f172a;">{{ $familyParents->isNotEmpty() ? $familyParents->implode(', ') : '—' }}</div>
        </div>
      </div>
    </div>
  @endif
</div>

{{--
  Bazani yangilash (migratsiyalar) — yangi kod hostingga yuklangach bir tugma bilan ishga tushiriladi.
  $pendingMigrations — hali bajarilmagan migratsiyalar nomlari.
--}}
@php
  $migrateResult = session('migrate_result');
  $pendingCount = count($pendingMigrations);
@endphp

<div class="card-style mb-30 admin-migrations">
  <h6 class="mb-10 admin-migrations__title">
    <i class="mdi mdi-database-sync-outline" aria-hidden="true"></i>
    Bazani yangilash (migratsiya)
  </h6>

  @if ($pendingCount > 0)
    <p class="text-sm admin-migrations__lead admin-migrations__lead--warning">
      <strong>{{ $pendingCount }} ta migratsiya ishga tushirilmagan.</strong>
      Yangi kod yuklangan, lekin baza eski bo‘lsa, ayrim sahifalar 500 xatolik beradi.
    </p>
    <ul class="admin-migrations__list">
      @foreach (array_slice($pendingMigrations, 0, 8) as $name)
        <li><code>{{ $name }}</code></li>
      @endforeach
      @if ($pendingCount > 8)
        <li>va yana {{ $pendingCount - 8 }} ta…</li>
      @endif
    </ul>

    <form action="{{ route('admin.settings.migrate') }}" method="POST"
          data-confirm="Bazaga {{ $pendingCount }} ta migratsiya qo‘llanadi. Bu amalni ortga qaytarib bo‘lmaydi. Davom etasizmi?"
          data-confirm-title="Bazani yangilash" data-confirm-variant="primary" data-confirm-ok="Ha, yangilash">
      @csrf
      <label class="admin-migrations__check">
        <input type="checkbox" name="backup_first" value="1" checked>
        Avval bazaning zaxirasini Telegramga yuborish
      </label>
      <button type="submit" class="main-btn primary-btn btn-hover admin-migrations__button">
        <i class="mdi mdi-play-circle-outline" aria-hidden="true"></i>
        Migratsiyalarni ishga tushirish
      </button>
    </form>
  @else
    <p class="text-sm admin-migrations__lead admin-migrations__lead--ok">
      <i class="mdi mdi-check-circle-outline" aria-hidden="true"></i>
      Baza yangi — barcha migratsiyalar bajarilgan.
    </p>
  @endif

  @if (is_array($migrateResult) && ($migrateResult['output'] ?? '') !== '')
    <details class="admin-migrations__output" {{ ($migrateResult['ok'] ?? false) ? '' : 'open' }}>
      <summary>Oxirgi natija</summary>
      <pre>{{ $migrateResult['output'] }}</pre>
    </details>
  @endif
</div>

@once
  @push('admin_styles')
    <style>
      .admin-migrations__title { display: flex; align-items: center; gap: 8px; }
      .admin-migrations__lead { margin-bottom: 12px; color: var(--muted); line-height: 1.5; }
      .admin-migrations__lead--warning strong { color: var(--warning, var(--admin-prime)); }
      .admin-migrations__lead--ok { color: var(--success, var(--admin-accent)); }
      .admin-migrations__list { margin: 0 0 14px; padding-left: 18px; font-size: 12px; max-height: 160px; overflow: auto; }
      .admin-migrations__check { display: flex; gap: 8px; align-items: center; font-size: 13px; margin-bottom: 10px; cursor: pointer; }
      .admin-migrations__button { width: 100%; display: flex; align-items: center; justify-content: center; gap: 8px; }
      .admin-migrations__output { margin-top: 14px; font-size: 12px; }
      .admin-migrations__output pre { white-space: pre-wrap; max-height: 220px; overflow: auto; margin: 8px 0 0; padding: 10px; border-radius: 8px; border: 1px solid var(--border, var(--admin-border-subtle)); }
    </style>
  @endpush
@endonce

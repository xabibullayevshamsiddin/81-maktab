@extends('admin.layouts.main')

@section('title', 'Donat arizalari | Admin Panel')
@section('content')
@include('admin.donation-requests.assets')
<main class="dr-admin">
    <div class="dr-topline"><span class="dr-eyebrow">DONAT BOSHQARUVI</span>@if(auth()->user()->isSuperAdmin())<a class="dr-text-link" href="{{ route('admin.donation-settings') }}">To‘lov sozlamalari →</a>@endif</div>
    <header class="dr-heading"><h1>Donat cheklari</h1><p>{{ $pendingCount }} ta ariza tekshirishni kutmoqda. Chek, AI xulosasi va bank tushumini solishtirib qaror bering.</p></header>
    @include('donation.partials.messages')
    <nav class="dr-tabs" aria-label="Ariza holati">
        @foreach(['pending' => 'Kutilmoqda', 'approved' => 'Tasdiqlangan', 'rejected' => 'Rad etilgan', 'all' => 'Barchasi'] as $key => $label)
            <a href="{{ route('admin.donation-requests.index', ['status' => $key]) }}" @if($status === $key) aria-current="page" @endif>{{ $label }}</a>
        @endforeach
    </nav>
    <div class="dr-panel dr-table-wrap">
        <table class="dr-table">
            <thead><tr><th>Ariza / sana (UTC+5)</th><th>Foydalanuvchi</th><th>Tarif / summa</th><th>Holat</th><th>AI xavf ko‘rsatkichi</th><th></th></tr></thead>
            <tbody>
                @forelse($submissions as $submission)
                    <tr>
                        <td>#{{ $submission->id }}<br><span class="dr-small dr-muted">{{ $submission->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span></td>
                        <td>{{ $submission->user?->name ?? 'O‘chirilgan foydalanuvchi' }}</td>
                        <td><strong>{{ \App\Models\Donation::configForRank($submission->rank)['label'] }}</strong> · {{ $submission->duration_days }} kun<br>{{ number_format($submission->amount, 0, '.', ' ') }} UZS</td>
                        <td><span class="dr-status dr-status-{{ $submission->status }}">{{ __('donations.'.$submission->status) }}</span></td>
                        <td>{{ $submission->ai_status === 'completed' ? $submission->risk_score.' / 100' : '—' }}<br><span class="dr-small dr-muted">{{ ['not_requested' => 'Tahlil kutilmoqda', 'ready' => 'Tahlil kutilmoqda', 'analyzing' => 'Tahlil ketmoqda', 'completed' => 'Tahlil tayyor', 'failed' => 'Qayta tahlil kerak'][$submission->ai_status] ?? '' }}</span></td>
                        <td><a class="dr-text-link" href="{{ route('admin.donation-requests.show', $submission) }}" aria-label="#{{ $submission->id }} arizani ko‘rib chiqish">Ko‘rib chiqish →</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="dr-empty">Bu holatda arizalar yo‘q.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    {{ $submissions->links() }}
</main>
@endsection

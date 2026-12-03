<x-layouts.main :title="__('donations.request', ['id' => $submission->id]).' — 81-IDUM'">
    @include('donation.partials.assets')
    <main class="dr-page">
        <div class="dr-topline"><a class="dr-text-link" href="{{ route('donation.requests.index') }}">← {{ __('donations.history') }}</a><a class="dr-text-link" href="{{ route('donation.index') }}">{{ __('donations.back') }}</a></div>
        <header class="dr-heading"><span class="dr-eyebrow">{{ __('donations.request', ['id' => $submission->id]) }}</span><h1>{{ __('donations.'.$submission->status) }}</h1><p>{{ __('donations.'.$submission->status.'_text') }}</p></header>
        @include('donation.partials.messages')
        <div class="dr-checkout-grid">
            <section class="dr-panel">
                <span class="dr-status dr-status-{{ $submission->status }}">{{ __('donations.'.$submission->status) }}</span>
                <h2 class="dr-spaced">{{ \App\Models\Donation::configForRank($submission->rank)['label'] }}</h2>
                <dl class="dr-facts">
                    <div><dt>{{ __('donations.duration') }}</dt><dd>{{ __('donations.'.$submission->duration) }}</dd></div>
                    <div><dt>{{ __('donations.amount') }}</dt><dd>{{ number_format($submission->amount, 0, '.', ' ') }} UZS</dd></div>
                    <div><dt>{{ __('donations.recipient') }}</dt><dd>{{ $submission->destination['holder'] }} · •••• {{ $submission->destination['last4'] }}</dd></div>
                    <div><dt>{{ __('donations.created') }}</dt><dd>{{ $submission->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }} (UTC+5)</dd></div>
                    @if($submission->reviewed_at)<div><dt>{{ __('donations.reviewed') }}</dt><dd>{{ $submission->reviewed_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }} (UTC+5)</dd></div>@endif
                    @if($submission->donation)<div><dt>{{ __('donations.expires') }}</dt><dd>{{ $submission->donation->expires_at?->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</dd></div>@endif
                </dl>
                @if($submission->review_note)<div class="dr-notice"><strong>{{ __('donations.note') }}</strong><p class="dr-preserve">{{ $submission->review_note }}</p></div>@endif
                <p class="dr-muted dr-small">{{ $submission->ai_status === 'completed' ? __('donations.ai_completed') : ($submission->ai_status === 'failed' ? __('donations.ai_failed') : __('donations.ai_ready')) }}</p>
                @if($submission->status === 'pending')
                    <a href="{{ route('donation.requests.show', $submission) }}" class="dr-button dr-button-secondary">{{ __('donations.refresh') }}</a>
                @elseif($submission->status === 'rejected')
                    <a href="{{ route('donation.checkout', ['rank' => $submission->rank, 'duration' => $submission->duration]) }}" class="dr-button">{{ __('donations.new_request') }}</a>
                @endif
            </section>
            <section class="dr-panel">
                <h2>{{ __('donations.receipt') }}</h2>
                <p class="dr-private"><i class="fa-solid fa-lock" aria-hidden="true"></i>{{ __('donations.private_receipt') }}</p>
                @if($submission->receipt_mime !== 'application/pdf')
                    <img class="dr-receipt-image" src="{{ route('donation.requests.receipt', $submission) }}" alt="{{ __('donations.receipt') }}">
                @else
                    <div class="dr-empty"><i class="fa-regular fa-file-pdf" aria-hidden="true"></i><p>PDF · {{ number_format($submission->receipt_size / 1024, 0) }} KB</p></div>
                @endif
                <a href="{{ route('donation.requests.receipt', ['submission' => $submission, 'download' => 1]) }}" class="dr-button dr-button-secondary">{{ __('donations.download') }}</a>
            </section>
        </div>
    </main>
</x-layouts.main>

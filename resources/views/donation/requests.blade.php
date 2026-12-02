<x-layouts.main :title="__('donations.history').' — 81-IDUM'">
    @include('donation.partials.assets')
    <main class="dr-page">
        <div class="dr-topline"><a class="dr-text-link" href="{{ route('donation.index') }}">← {{ __('donations.back') }}</a></div>
        <header class="dr-heading"><span class="dr-eyebrow">{{ __('donations.title') }}</span><h1>{{ __('donations.history') }}</h1><p>{{ __('donations.review_process') }}</p></header>
        @include('donation.partials.messages')
        <div class="dr-stack">
            @forelse($submissions as $submission)
                <article class="dr-panel dr-request-row">
                    <div><span class="dr-muted">#{{ $submission->id }} · {{ $submission->created_at->timezone('Asia/Tashkent')->format('d.m.Y H:i') }}</span><h2>{{ \App\Models\Donation::configForRank($submission->rank)['label'] }} <small>{{ __('donations.'.$submission->duration) }}</small></h2></div>
                    <strong>{{ number_format($submission->amount, 0, '.', ' ') }} UZS</strong>
                    <span class="dr-status dr-status-{{ $submission->status }}">{{ __('donations.'.$submission->status) }}</span>
                    <a class="dr-text-link" href="{{ route('donation.requests.show', $submission) }}" aria-label="{{ __('donations.request', ['id' => $submission->id]) }}: {{ __('donations.details') }}">{{ __('donations.details') }} →</a>
                </article>
            @empty
                <div class="dr-panel dr-empty"><i class="fa-regular fa-file-lines" aria-hidden="true"></i><h2>{{ __('donations.empty') }}</h2><a class="dr-button" href="{{ route('donation.index') }}">{{ __('donations.choose') }}</a></div>
            @endforelse
        </div>
        {{ $submissions->links() }}
    </main>
</x-layouts.main>

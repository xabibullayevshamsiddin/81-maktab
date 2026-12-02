<x-layouts.main :title="__('donations.checkout').' — 81-IDUM'">
    @include('donation.partials.assets')
    <main class="dr-page">
        <div class="dr-topline"><a class="dr-text-link" href="{{ route('donation.index') }}">← {{ __('donations.back') }}</a><a class="dr-text-link" href="{{ route('donation.requests.index') }}">{{ __('donations.history') }}</a></div>
        <header class="dr-heading"><span class="dr-eyebrow">{{ __('donations.title') }}</span><h1>{{ __('donations.checkout') }}</h1><p>{{ __('donations.review_process') }}</p></header>
        @include('donation.partials.messages')
        <div class="dr-checkout-grid">
            <aside class="dr-panel dr-summary">
                <span class="dr-eyebrow">{{ __('donations.summary') }}</span>
                <h2><i class="{{ $config['badge_icon'] }}" aria-hidden="true"></i> {{ $config['label'] }}</h2>
                <p class="dr-muted">{{ __('donations.'.$duration) }}</p>
                <div class="dr-total"><span>{{ __('donations.amount') }}</span><strong>{{ number_format($totalPrice, 0, '.', ' ') }} <small>UZS</small></strong></div>
                <p class="dr-muted">{{ __('donations.renewal') }}</p>
                <a class="dr-text-link" href="{{ route('donation.index') }}">{{ __('donations.back') }}</a>
            </aside>
            <div class="dr-stack">
                @if($destination)
                    <section class="dr-panel" aria-labelledby="pay-title">
                        <div class="dr-section-heading"><span class="dr-step-number">01</span><h2 id="pay-title">{{ __('donations.step_pay') }}</h2></div>
                        <label class="dr-label" for="donation-card">{{ __('donations.card') }}</label>
                        <div class="dr-copy-row">
                            <input class="dr-input dr-card-number" id="donation-card" value="{{ trim(chunk_split($destination['card'], 4, ' ')) }}" readonly aria-label="{{ __('donations.card') }}">
                            <button type="button" class="dr-button dr-button-secondary" data-copy-card data-copied="{{ __('donations.copied') }}" data-failed="{{ __('donations.copy_failed') }}">{{ __('donations.copy') }}</button>
                        </div>
                        <dl class="dr-facts"><div><dt>{{ __('donations.recipient') }}</dt><dd>{{ $destination['holder'] }}</dd></div><div><dt>{{ __('donations.bank') }}</dt><dd>{{ $destination['bank'] }}</dd></div></dl>
                        <p class="dr-notice">{{ __('donations.payment_hint') }}</p>
                        <p class="dr-muted dr-small">{{ __('donations.quote_hint', ['hours' => config('donations.quote_hours')]) }}</p>
                    </section>
                    <section class="dr-panel" aria-labelledby="upload-title">
                        <div class="dr-section-heading"><span class="dr-step-number">02</span><h2 id="upload-title">{{ __('donations.upload') }}</h2></div>
                        <form action="{{ route('donation.requests.store') }}" method="POST" enctype="multipart/form-data" data-receipt-form data-sending="{{ __('donations.sending') }}">
                            @csrf
                            <input type="hidden" name="quote" value="{{ $quote }}">
                            <div class="dr-upload">
                                <i class="fa-regular fa-file-lines" aria-hidden="true"></i>
                                <label for="receipt">{{ __('donations.upload') }}</label>
                                <p id="receipt-format" class="dr-muted">{{ __('donations.formats', ['size' => config('donations.receipt_max_kb') / 1024]) }}</p>
                                <input id="receipt" type="file" name="receipt" required accept="image/jpeg,image/png,image/webp,application/pdf" aria-describedby="receipt-format receipt-help" data-receipt-input data-max-size="{{ config('donations.receipt_max_kb') * 1024 }}" data-size-error="{{ __('donations.file_too_large', ['size' => config('donations.receipt_max_kb') / 1024]) }}">
                                <p data-file-name aria-live="polite" class="dr-file-name"></p>
                                <img data-receipt-preview class="dr-receipt-preview" alt="{{ __('donations.receipt_preview') }}" hidden>
                            </div>
                            <p id="receipt-help" class="dr-muted dr-small">{{ __('donations.file_help') }}</p>
                            <p class="dr-private"><i class="fa-solid fa-lock" aria-hidden="true"></i>{{ __('donations.private_receipt') }}</p>
                            @if($aiEnabled)
                                <label class="dr-checkbox"><input type="checkbox" name="ai_consent" value="1" @checked(old('ai_consent'))><span>{{ __('donations.consent') }}</span></label>
                                <p class="dr-muted dr-small">{{ __('donations.ai_hint') }}</p>
                            @else
                                <p class="dr-muted dr-small">{{ __('donations.manual') }}</p>
                            @endif
                            <button type="submit" class="dr-button dr-submit">{{ __('donations.submit') }} <span aria-hidden="true">→</span></button>
                        </form>
                    </section>
                @else
                    <section class="dr-panel dr-empty"><i class="fa-regular fa-clock" aria-hidden="true"></i><h2>{{ __('donations.unavailable') }}</h2><p class="dr-muted">{{ __('donations.unavailable_text') }}</p></section>
                @endif
            </div>
        </div>
    </main>
</x-layouts.main>

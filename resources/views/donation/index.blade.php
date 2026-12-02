<x-layouts.main :title="__('donations.title').' — 81-IDUM'">
    @include('donation.partials.assets')
    <main class="dr-page">
        <div class="dr-topline"><span class="dr-eyebrow">{{ __('donations.eyebrow') }}</span><a class="dr-text-link" href="{{ route('donation.requests.index') }}">{{ __('donations.history') }} <span aria-hidden="true">↗</span></a></div>
        <header class="dr-hero">
            <h1>{{ __('donations.hero') }}</h1>
            <p>{{ __('donations.intro') }}</p>
            <a class="dr-text-link" href="{{ route('donation.themes') }}"><i class="fa-solid fa-palette" aria-hidden="true"></i> {{ __('donations.themes') }}</a>
        </header>
        @include('donation.partials.messages')
        <ol class="dr-steps">
            @foreach(['pay', 'upload', 'review'] as $step)
                <li><span class="dr-step-number">0{{ $loop->iteration }}</span><div><h2>{{ __('donations.step_'.$step) }}</h2><p>{{ __('donations.step_'.$step.'_text') }}</p></div></li>
            @endforeach
        </ol>
        <section aria-labelledby="plans-title">
            <h2 id="plans-title" class="dr-section-title">{{ __('donations.choose') }}</h2>
            <div class="dr-plans">
                @foreach($ranks as $key => $config)
                    <article class="dr-plan dr-plan-{{ $key }}">
                        <div class="dr-plan-heading"><span class="dr-plan-icon"><i class="{{ $config['badge_icon'] }}" aria-hidden="true"></i></span><h3>{{ $config['label'] }}</h3></div>
                        <p class="dr-price"><strong data-plan-price="{{ $key }}">{{ number_format($config['price'], 0, '.', ' ') }}</strong> <span>UZS</span></p>
                        <form action="{{ route('donation.checkout', $key) }}" method="GET">
                            <label class="dr-label" for="duration-{{ $key }}">{{ __('donations.duration') }}</label>
                            <select id="duration-{{ $key }}" name="duration" class="dr-input" data-plan-select="{{ $key }}">
                                @foreach(\App\Models\Donation::DURATIONS() as $duration => $durationConfig)
                                    <option value="{{ $duration }}" data-price="{{ number_format(\App\Models\Donation::priceForDuration($key, $duration), 0, '.', ' ') }}">{{ __('donations.'.$duration) }} — {{ number_format(\App\Models\Donation::priceForDuration($key, $duration), 0, '.', ' ') }} UZS</option>
                                @endforeach
                            </select>
                            <ul class="dr-perks">
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('donations.profile_perk') }}</li>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ $config['ai_chat_limit'] < 0 ? __('donations.ai_unlimited') : __('donations.ai_limit', ['count' => $config['ai_chat_limit']]) }}</li>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('donations.avatar', ['size' => $config['max_avatar_size_kb'] / 1024]) }}</li>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('donations.children', ['count' => $config['priority'] + 2]) }}</li>
                            </ul>
                            <button class="dr-button" type="submit">{{ __('donations.continue') }} <span aria-hidden="true">→</span></button>
                        </form>
                    </article>
                @endforeach
            </div>
            <p class="dr-muted dr-footnote">{{ __('donations.renewal') }}</p>
        </section>
        <section class="dr-donors" aria-labelledby="donors-title">
            <h2 id="donors-title" class="dr-section-title">{{ __('donations.donors') }}</h2>
            @forelse($topDonors as $donor)
                <div class="dr-donor-row">
                    <span class="dr-muted">{{ $topDonors->firstItem() + $loop->index }}</span>
                    <strong>{{ $donor->name ?: $donor->buildNameFromParts() }}</strong>
                    <span>{{ \App\Models\Donation::configForRank($donor->donation_rank)['label'] ?? '' }}</span>
                    <span>{{ number_format($donor->calculated_donated ?? 0, 0, '.', ' ') }} UZS</span>
                </div>
            @empty
                <p class="dr-muted">{{ __('donations.no_donors') }}</p>
            @endforelse
            {{ $topDonors->links() }}
        </section>
    </main>
</x-layouts.main>

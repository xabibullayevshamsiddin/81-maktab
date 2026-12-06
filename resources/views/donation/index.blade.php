<x-layouts.main :title="__('donations.title').' — 81-IDUM'">
    @include('donation.partials.assets')
    <main class="dr-page dr-landing">
        <div class="dr-topline"><span class="dr-eyebrow">{{ __('donations.eyebrow') }}</span><a class="dr-text-link" href="{{ route('donation.requests.index') }}">{{ __('donations.history') }} <span aria-hidden="true">↗</span></a></div>
        <header class="dr-hero">
            <div class="dr-hero-text">
                <h1>{{ __('donations.hero') }}</h1>
                <p>{{ __('donations.intro') }}</p>
                <div class="dr-hero-actions">
                    <a class="dr-button" href="#plans-title">{{ __('donations.see_plans') }} <span aria-hidden="true">↓</span></a>
                    <a class="dr-button dr-button-secondary" href="{{ route('donation.themes') }}"><i class="fa-solid fa-palette" aria-hidden="true"></i> {{ __('donations.themes') }}</a>
                </div>
                @if($topDonors->total() > 0)
                    <p class="dr-hero-stat"><i class="fa-solid fa-heart" aria-hidden="true"></i> <strong>{{ $topDonors->total() }}</strong> {{ __('donations.active_donors') }}</p>
                @endif
            </div>
            <aside class="dr-why" aria-labelledby="why-title">
                <h2 id="why-title">{{ __('donations.why_title') }}</h2>
                <ul>
                    @foreach(['server' => 'fa-server', 'ai' => 'fa-robot', 'new' => 'fa-rocket'] as $why => $icon)
                        <li><span class="dr-why-icon"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span><div><h3>{{ __('donations.why_'.$why) }}</h3><p>{{ __('donations.why_'.$why.'_text') }}</p></div></li>
                    @endforeach
                </ul>
            </aside>
        </header>
        @include('donation.partials.messages')
        <section aria-labelledby="how-title">
            <h2 id="how-title" class="dr-section-title">{{ __('donations.how') }}</h2>
            <ol class="dr-steps">
                @foreach(['pay' => 'fa-credit-card', 'upload' => 'fa-receipt', 'review' => 'fa-circle-check'] as $step => $icon)
                    <li><span class="dr-step-number"><i class="fa-solid {{ $icon }}" aria-hidden="true"></i></span><div><span class="dr-step-index">0{{ $loop->iteration }}</span><h3>{{ __('donations.step_'.$step) }}</h3><p>{{ __('donations.step_'.$step.'_text') }}</p></div></li>
                @endforeach
            </ol>
        </section>
        <section aria-labelledby="plans-title">
            <h2 id="plans-title" class="dr-section-title">{{ __('donations.choose') }}</h2>
            <div class="dr-all-perks">
                <strong>{{ __('donations.all_perks') }}:</strong>
                <ul>
                    @foreach(['badge' => 'fa-id-badge', 'appearance' => 'fa-wand-magic-sparkles', 'stickers' => 'fa-face-smile', 'export' => 'fa-file-csv'] as $perk => $icon)
                        <li><i class="fa-solid {{ $icon }}" aria-hidden="true"></i> {{ __('donations.all_'.$perk) }}</li>
                    @endforeach
                    {{-- Same for every rank: avatars are stored at 320px, so a bigger upload limit adds nothing. --}}
                    <li><i class="fa-solid fa-image" aria-hidden="true"></i> {{ __('donations.avatar', ['size' => $ranks[\App\Models\Donation::RANK_SUPPORTER]['max_avatar_size_kb'] / 1024]) }}</li>
                </ul>
            </div>
            <div class="dr-plans">
                @foreach($ranks as $key => $config)
                    <article class="dr-plan dr-plan-{{ $key }}" style="--rank: {{ $config['badge_color'] }}">
                        @if($key === \App\Models\Donation::RANK_PREMIUM)<span class="dr-plan-badge">{{ __('donations.recommended') }}</span>@endif
                        <div class="dr-plan-heading"><span class="dr-plan-icon"><i class="{{ $config['badge_icon'] }}" aria-hidden="true"></i></span><h3>{{ $config['label'] }}</h3></div>
                        @php($maxDiscount = max(array_map(fn ($d) => \App\Models\Donation::discountForDuration($key, $d), array_keys(\App\Models\Donation::DURATIONS()))))
                        <p class="dr-price"><strong data-plan-price="{{ $key }}">{{ number_format($config['price'], 0, '.', ' ') }}</strong> <span>UZS</span></p>
                        <p class="dr-saving" data-plan-saving="{{ $key }}" hidden></p>
                        @if($maxDiscount > 0)<p class="dr-max-discount"><i class="fa-solid fa-tag" aria-hidden="true"></i> {{ __('donations.max_discount', ['percent' => $maxDiscount]) }}</p>@endif
                        <form action="{{ route('donation.checkout', $key) }}" method="GET">
                            <label class="dr-label" for="duration-{{ $key }}">{{ __('donations.duration') }}</label>
                            <select id="duration-{{ $key }}" name="duration" class="dr-input" data-plan-select="{{ $key }}">
                                @foreach(\App\Models\Donation::DURATIONS() as $duration => $durationConfig)
                                    @php($durationPrice = \App\Models\Donation::priceForDuration($key, $duration))
                                    @php($discount = \App\Models\Donation::discountForDuration($key, $duration))
                                    @php($saving = $config['price'] * $durationConfig['months'] - $durationPrice)
                                    <option value="{{ $duration }}" data-price="{{ number_format($durationPrice, 0, '.', ' ') }}" data-saving="{{ $discount > 0 ? __('donations.saving', ['percent' => $discount, 'amount' => number_format($saving, 0, '.', ' ')]) : '' }}">{{ __('donations.'.$duration) }} — {{ number_format($durationPrice, 0, '.', ' ') }} UZS{{ $discount > 0 ? ' (−'.$discount.'%)' : '' }}</option>
                                @endforeach
                            </select>
                            <ul class="dr-perks">
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ $config['ai_chat_limit'] < 0 ? __('donations.ai_unlimited') : __('donations.ai_limit', ['count' => $config['ai_chat_limit']]) }}</li>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('donations.themes_perk', ['count' => $config['priority']]) }}</li>
                                {{-- 2 + priority: same rule as User::familyLinkLimit() --}}
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('donations.children', ['count' => $config['priority'] + 2]) }}</li>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('donations.courses', ['count' => $config['course_limit']]) }}</li>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('donations.contact', ['size' => $config['contact_image_kb'] / 1024]) }}</li>
                                <li><i class="fa-solid fa-check" aria-hidden="true"></i>{{ __('donations.ban', ['percent' => $config['ban_reduction_percent']]) }}</li>
                            </ul>
                            <button class="dr-button" type="submit">{{ __('donations.continue') }} <span aria-hidden="true">→</span></button>
                        </form>
                    </article>
                @endforeach
            </div>
            <p class="dr-muted dr-footnote"><i class="fa-solid fa-user" aria-hidden="true"></i> {{ __('donations.free_note') }}</p>
            <p class="dr-muted dr-footnote"><i class="fa-solid fa-circle-info" aria-hidden="true"></i> {{ __('donations.renewal') }}</p>
        </section>
        <section class="dr-donors" aria-labelledby="donors-title">
            <h2 id="donors-title" class="dr-section-title">{{ __('donations.donors') }}</h2>
            @forelse($topDonors as $donor)
                @php($place = $topDonors->firstItem() + $loop->index)
                @php($rank = \App\Models\Donation::configForRank($donor->donation_rank))
                @php($donorName = $donor->name ?: $donor->buildNameFromParts())
                <div class="dr-donor-row {{ $place <= 3 ? 'dr-donor-top dr-donor-top-'.$place : '' }}">
                    <span class="dr-donor-place">{{ $place }}</span>
                    <span class="dr-donor-who">
                        @if($donor->avatarUrl())
                            <img class="dr-donor-avatar" src="{{ $donor->avatarUrl() }}" alt="" loading="lazy" width="40" height="40">
                        @else
                            <span class="dr-donor-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($donorName, 0, 1)) }}</span>
                        @endif
                        <strong>{{ $donorName }}</strong>
                    </span>
                    <span class="dr-donor-rank" style="--rank: {{ $rank['badge_color'] ?? '#64748b' }}">@if(!empty($rank['badge_icon']))<i class="{{ $rank['badge_icon'] }}" aria-hidden="true"></i> @endif{{ $rank['label'] ?? '' }}</span>
                    <span>{{ number_format($donor->calculated_donated ?? 0, 0, '.', ' ') }} UZS</span>
                </div>
            @empty
                <div class="dr-empty-donors"><i class="fa-solid fa-hand-holding-heart" aria-hidden="true"></i><p class="dr-muted">{{ __('donations.no_donors') }}</p></div>
            @endforelse
            {{ $topDonors->links() }}
        </section>
    </main>
</x-layouts.main>

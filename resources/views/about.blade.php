<x-layouts.main :title="__('public.about.page_title')" :description="__('public.seo.about')">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/about-campus.css') }}?v={{ app_asset_version('temp/css/about-campus.css') }}" />
  @endpush
  @push('page_scripts')
    <script type="module">
      const campus = document.querySelector('[data-campus]');
      const loadCampus = () => {
        import(@json(app_public_asset('temp/js/about-campus.js').'?v='.app_asset_version('temp/js/about-campus.js')))
          .catch(() => { campus.dataset.state = 'fallback'; });
      };
      const scheduleCampus = () => {
        if (window.requestIdleCallback) window.requestIdleCallback(loadCampus, { timeout: 500 });
        else window.requestAnimationFrame(() => window.setTimeout(loadCampus, 0));
      };

      if (campus && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver(([entry]) => {
          if (!entry.isIntersecting) return;
          observer.disconnect();
          scheduleCampus();
        }, { rootMargin: '120px' });
        observer.observe(campus);
      } else if (campus) {
        scheduleCampus();
      }
    </script>
  @endpush
  @php
    $passportFacts = trans('public.about.passport_facts');
    $educationFacts = trans('public.about.education_process_facts');
    $staffFacts = trans('public.about.staffing_facts');
    $resultFacts = trans('public.about.results_facts');
    $facilityFacts = trans('public.about.facilities');
    $facilityDomestic = trans('public.about.facility_domestic');
    $siteCreditsMembers = trans('public.about.site_credits_members');
    $siteCreditsContributors = trans('public.about.site_credits_contributors');
    $quickFacts = trans('public.about.quick_facts');
    $stats = trans('public.about.stats');
  @endphp

  <section class="about-hero-v2" id="home">
    <div class="container">
      <div class="about-hero-grid">
        <div class="about-hero-text">
          <span class="about-hero-badge">{{ __('public.about.badge') }}</span>
          <h1>{!! __('public.about.hero_title') !!}</h1>
          <p>{{ __('public.about.hero_text') }}</p>
          <a href="#overview" class="about-hero-cta">
            {{ __('public.about.jump') }}
            <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
          </a>
        </div>
        <x-school-campus />
      </div>
    </div>
  </section>

  <main>
    <section class="container about-overview prime-reveal" id="overview">
      <div class="section-head">
        <h2 class="js-split-text">{{ __('public.about.overview_title') }}</h2>
        <p>{{ __('public.about.overview_text') }}</p>
      </div>

      <div class="about-grid prime-stagger">
        <article class="about-card prime-glow-hover">
          <h3>{{ __('public.about.cards.location_title') }}</h3>
          <p>{{ __('public.about.cards.location_text') }}</p>
        </article>

        <article class="about-card prime-glow-hover">
          <h3>{{ __('public.about.cards.education_title') }}</h3>
          <p>{{ __('public.about.cards.education_text') }}</p>
        </article>

        <article class="about-card prime-glow-hover">
          <h3>{{ __('public.about.cards.staff_title') }}</h3>
          <p>{{ __('public.about.cards.staff_text') }}</p>
        </article>
      </div>

      <div class="glass-section prime-reveal" style="margin-top: 26px">
        <h3 style="margin-bottom: 12px; color: var(--primary)">
          {{ __('public.about.quick_facts_title') }}
        </h3>
        <ul class="fact-list">
          @foreach($quickFacts as $fact)
            <li><strong>{{ $fact['label'] }}:</strong> {{ $fact['value'] }}</li>
          @endforeach
        </ul>
      </div>
    </section>

    <section class="about-stats-section prime-reveal">
      <div class="container about-stats prime-stagger" id="about-stats-grid">
        @foreach($stats as $stat)
          <div class="about-stat-item">
            <strong class="num-counter js-counter" data-counter="{{ preg_replace('/[^0-9]/', '', $stat['value']) }}" data-suffix="{{ preg_replace('/[0-9,\s]/', '', $stat['value']) }}">{{ $stat['value'] }}</strong>
            <span>{{ $stat['label'] }}</span>
          </div>
        @endforeach
      </div>
    </section>

    <section class="container milestone-section">
      <div class="section-head">
        <h2 class="js-split-text">{{ __('public.about.official_title') }}</h2>
        <p>{{ __('public.about.official_text') }}</p>
      </div>

      <div class="about-grid prime-stagger">
        <article class="about-card prime-glow-hover">
          <h3>{{ __('public.about.passport_title') }}</h3>
          <ul class="fact-list">
            @foreach($passportFacts as $fact)
              <li><strong>{{ $fact['label'] }}:</strong> {{ $fact['value'] }}</li>
            @endforeach
          </ul>
        </article>

        <article class="about-card prime-glow-hover">
          <h3>{{ __('public.about.education_process_title') }}</h3>
          <ul class="fact-list">
            @foreach($educationFacts as $fact)
              <li><strong>{{ $fact['label'] }}:</strong> {{ $fact['value'] }}</li>
            @endforeach
          </ul>
        </article>

        <article class="about-card prime-glow-hover">
          <h3>{{ __('public.about.staffing_title') }}</h3>
          <ul class="fact-list">
            @foreach($staffFacts as $fact)
              <li><strong>{{ $fact['label'] }}:</strong> {{ $fact['value'] }}</li>
            @endforeach
          </ul>
        </article>
      </div>

      <div class="glass-section prime-reveal" style="margin-top: 26px">
        <h3 style="margin-bottom: 12px; color: var(--primary)">
          {{ __('public.about.results_title') }}
        </h3>
        <ul class="fact-list">
          @foreach($resultFacts as $fact)
            <li><strong>{{ $fact['label'] }}:</strong> {{ $fact['value'] }}</li>
          @endforeach
        </ul>
      </div>
    </section>

    <section class="container milestone-section" style="padding-top: 0">
      <div class="section-head">
        <h2 class="js-split-text">{{ __('public.about.facilities_title') }}</h2>
        <p>{{ __('public.about.facilities_text') }}</p>
      </div>

      <div class="about-grid prime-stagger">
        @foreach($facilityFacts as $facility)
          <article class="about-card prime-glow-hover">
            <h3>{{ $facility['title'] }}</h3>
            <ul class="fact-list">
              @foreach($facility['items'] as $item)
                <li>{{ $item }}</li>
              @endforeach
            </ul>
          </article>
        @endforeach
      </div>

      <div class="about-grid prime-stagger" style="margin-top: 26px">
        <article class="about-card prime-glow-hover about-card--wide">
          <h3>{{ $facilityDomestic['title'] }}</h3>
          <ul class="fact-list">
            @foreach($facilityDomestic['items'] as $item)
              <li>{{ $item }}</li>
            @endforeach
          </ul>
        </article>
      </div>

      <div class="glass-section site-credits-block prime-reveal" style="margin-top: 26px">
        <h3 style="margin-bottom: 10px; color: var(--primary)">{{ __('public.about.site_credits_title') }}</h3>
        <p class="site-credits-intro">{{ __('public.about.site_credits_intro') }}</p>
        <ul class="site-credits-list">
          @foreach($siteCreditsMembers as $member)
            @php
              $isLeadAuthor = str_contains($member['name'], 'Shamsiddin') || str_contains($member['name'], 'Шамсиддин');
            @endphp
            <li class="site-credits-item {{ $isLeadAuthor ? 'site-credits-item--lead' : '' }}">
              <span class="site-credits-name">
                <span class="{{ $isLeadAuthor ? 'site-credits-name--lead' : '' }}">{{ $member['name'] }}</span>
                @if($isLeadAuthor)
                  <sup class="site-credits-exponent"><i class="fa-solid fa-code"></i> Leader Developer</sup>
                @endif
              </span>
              <span class="site-credits-date">{{ $member['meta'] ?? $member['date'] ?? '' }}</span>
            </li>
          @endforeach
        </ul>
        @if(is_array($siteCreditsContributors) && count($siteCreditsContributors) > 0)
          <h4 style="margin: 18px 0 10px; color: var(--primary)">{{ __('public.about.site_credits_contributors_title') }}</h4>
          <ul class="site-credits-list">
            @foreach($siteCreditsContributors as $member)
              <li class="site-credits-item">
                <span class="site-credits-name">{{ $member['name'] }}</span>
                <span class="site-credits-date">{{ $member['meta'] ?? $member['date'] ?? '' }}</span>
              </li>
            @endforeach
          </ul>
        @endif
      </div>
    </section>

    <section class="container about-cta prime-reveal">
      <div class="glass-section about-cta-box">
        <div>
          <h2 class="js-split-text">{{ __('public.about.cta_title') }}</h2>
          <p>{{ __('public.about.cta_text') }}</p>
        </div>
        <a href="{{ route('contact') }}" class="btn btn-prime">
          {{ __('public.about.cta_button') }}
          <i class="fa-solid fa-arrow-right" style="margin-left: 6px"></i>
        </a>
      </div>
    </section>
  </main>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    // ── Premium Counter Animation ──
    (function() {
      var statsGrid = document.getElementById('about-stats-grid');
      if (!statsGrid) return;
      var counters = statsGrid.querySelectorAll('.js-counter');
      if (!counters.length) return;

      function animateCounter(el, delay) {
        var target = parseInt(el.getAttribute('data-counter'), 10) || 0;
        var suffix = el.getAttribute('data-suffix') || '';
        var duration = 2200;
        var startTime = null;

        el.style.opacity = '0';
        el.style.transform = 'translateY(12px) scale(0.8)';
        el.style.filter = 'blur(6px)';
        el.style.transition = 'none';

        setTimeout(function() {
          el.style.transition = 'opacity 0.5s ease, transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1), filter 0.5s ease';
          el.style.opacity = '1';
          el.style.transform = 'translateY(0) scale(1)';
          el.style.filter = 'blur(0)';

          function animateCount(timestamp) {
            if (!startTime) startTime = timestamp;
            var elapsed = timestamp - startTime;
            var progress = Math.min(elapsed / duration, 1);

            var value;
            if (progress < 0.6) {
              value = Math.floor(Math.random() * target * 1.2);
            } else if (progress < 0.85) {
              var ease = 1 - Math.pow(1 - (progress - 0.6) / 0.25, 3);
              value = Math.floor(ease * target + (1 - ease) * target * 0.85 * Math.random());
            } else {
              var snapEase = 1 - Math.pow(1 - (progress - 0.85) / 0.15, 4);
              value = Math.floor(target * 0.95 + snapEase * target * 0.05);
            }

            el.textContent = value.toLocaleString() + suffix;

            if (progress < 1) {
              requestAnimationFrame(animateCount);
            } else {
              el.textContent = target.toLocaleString() + suffix;
              el.style.transition = 'transform 0.3s cubic-bezier(0.34, 1.56, 0.64, 1), text-shadow 0.4s ease';
              el.style.transform = 'scale(1.15)';
              el.style.textShadow = '0 0 20px rgba(96, 165, 250, 0.8), 0 0 40px rgba(96, 165, 250, 0.4)';
              setTimeout(function() {
                el.style.transform = 'scale(1)';
                el.style.textShadow = 'none';
              }, 350);
            }
          }
          requestAnimationFrame(animateCount);
        }, delay);
      }

      var observer = new IntersectionObserver(function(entries) {
        entries.forEach(function(entry) {
          if (entry.isIntersecting) {
            counters.forEach(function(c, i) {
              animateCounter(c, i * 250);
            });
            observer.unobserve(entry.target);
          }
        });
      }, { threshold: 0.2 });

      observer.observe(statsGrid);
    })();

  });
  </script>

</x-layouts.main>

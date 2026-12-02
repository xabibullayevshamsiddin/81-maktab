<x-layouts.main :title="__('public.layout.terms').' | 81-IDUM'">
  @push('page_styles')
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/legal-pages.css') }}?v={{ app_asset_version('temp/css/legal-pages.css') }}">
  @endpush
  <section class="news-hero news-hero-v2 terms-hero-section" id="home">
    <div class="container">
      <div class="news-hero-grid prime-reveal">
        <div class="news-hero-text">
          <span class="badge">{{ __('public.legal.terms.badge') }}</span>
          <h1 class="js-split-text">{{ __('public.layout.terms') }}</h1>
          <p>{{ __('public.legal.terms.hero_text') }}</p>
        </div>
        <div class="news-hero-visual">
          <div class="news-hero-3d-scene">
            <svg viewBox="0 0 350 300" fill="none" xmlns="http://www.w3.org/2000/svg">
              <ellipse cx="175" cy="270" rx="130" ry="16" fill="url(#docGroundGlow)" opacity="0.5"/>
              <rect x="80" y="40" width="190" height="230" rx="12" fill="url(#docGrad)" stroke="rgba(120,200,255,0.3)" stroke-width="1.5"/>
              <rect x="80" y="40" width="190" height="230" rx="12" fill="url(#docGlow)" opacity="0.3"/>
              <rect x="80" y="40" width="190" height="40" rx="12" fill="url(#docHeaderGrad)"/>
              <rect x="80" y="68" width="190" height="12" rx="0" fill="url(#docHeaderGrad)"/>
              <circle cx="110" cy="60" r="8" fill="rgba(168,85,247,0.4)"/>
              <circle cx="135" cy="60" r="8" fill="rgba(56,189,248,0.3)"/>
              <circle cx="160" cy="60" r="8" fill="rgba(168,85,247,0.2)"/>
              <rect x="110" y="100" width="130" height="8" rx="4" fill="rgba(56,189,248,0.35)"/>
              <rect x="110" y="118" width="110" height="6" rx="3" fill="rgba(200,220,255,0.18)"/>
              <rect x="110" y="132" width="120" height="6" rx="3" fill="rgba(200,220,255,0.14)"/>
              <rect x="110" y="146" width="100" height="6" rx="3" fill="rgba(200,220,255,0.1)"/>
              <rect x="110" y="170" width="80" height="25" rx="6" fill="rgba(168,85,247,0.12)" stroke="rgba(168,85,247,0.2)" stroke-width="0.5"/>
              <circle cx="125" cy="182" r="5" fill="rgba(168,85,247,0.25)"/>
              <rect x="138" y="177" width="40" height="4" rx="2" fill="rgba(200,220,255,0.12)"/>
              <rect x="138" y="185" width="30" height="3" rx="1.5" fill="rgba(200,220,255,0.08)"/>
              <rect x="110" y="205" width="130" height="4" rx="2" fill="rgba(200,220,255,0.1)"/>
              <rect x="110" y="217" width="120" height="4" rx="2" fill="rgba(200,220,255,0.08)"/>
              <rect x="110" y="229" width="110" height="4" rx="2" fill="rgba(200,220,255,0.06)"/>
              <rect x="110" y="241" width="100" height="4" rx="2" fill="rgba(200,220,255,0.05)"/>
              <circle cx="80" cy="30" r="1.5" fill="rgba(56,189,248,0.6)"><animate attributeName="cy" values="30;15;30" dur="3s" repeatCount="indefinite"/></circle>
              <circle cx="280" cy="40" r="2" fill="rgba(168,85,247,0.5)"><animate attributeName="cy" values="40;20;40" dur="4s" repeatCount="indefinite"/></circle>
              <circle cx="60" cy="160" r="1" fill="rgba(56,189,248,0.4)"><animate attributeName="cy" values="160;145;160" dur="3.5s" repeatCount="indefinite"/></circle>
              <circle cx="300" cy="170" r="1.5" fill="rgba(168,85,247,0.4)"><animate attributeName="cy" values="170;150;170" dur="2.8s" repeatCount="indefinite"/></circle>
              <defs>
                <linearGradient id="docGrad" x1="80" y1="40" x2="270" y2="270">
                  <stop offset="0%" stop-color="rgba(15,40,80,0.9)"/>
                  <stop offset="100%" stop-color="rgba(10,25,55,0.95)"/>
                </linearGradient>
                <linearGradient id="docGlow" x1="175" y1="40" x2="175" y2="270">
                  <stop offset="0%" stop-color="rgba(168,85,247,0.3)"/>
                  <stop offset="100%" stop-color="rgba(56,189,248,0.1)"/>
                </linearGradient>
                <linearGradient id="docHeaderGrad" x1="80" y1="40" x2="270" y2="80">
                  <stop offset="0%" stop-color="rgba(100,60,180,0.7)"/>
                  <stop offset="100%" stop-color="rgba(60,40,120,0.8)"/>
                </linearGradient>
                <radialGradient id="docGroundGlow" cx="0.5" cy="0.5" r="0.5">
                  <stop offset="0%" stop-color="rgba(168,85,247,0.3)"/>
                  <stop offset="100%" stop-color="rgba(56,189,248,0)"/>
                </radialGradient>
              </defs>
            </svg>
            <div class="news-hero-glow"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <main class="section-pad">
    <section class="container prime-reveal">
      <div class="glass-section terms-document">
        
        <div class="document-header section-header">
          <h2 class="section-heading">{{ __('public.legal.terms.sections_title') }}</h2>
          <p class="section-lead">{{ __('public.legal.terms.updated') }}</p>
        </div>

        <div class="bento-grid prime-stagger info-grid">
          <article class="bento-item prime-glow-hover info-card">
            <div class="info-icon info-icon--sm">
              <i class="fas fa-check-circle"></i>
            </div>
            <h3 class="info-card__title">{{ __('public.legal.terms.general_title') }}</h3>
            <p class="info-card__text">
              {{ __('public.legal.terms.general_text') }}
            </p>
          </article>

          <article class="bento-item prime-glow-hover info-card">
             <div class="info-icon info-icon--sm info-icon--red">
              <i class="fas fa-shield-alt"></i>
            </div>
            <h3 class="info-card__title">{{ __('public.legal.terms.duties_title') }}</h3>
            <p class="info-card__text">
              {{ __('public.legal.terms.duties_text') }}
            </p>
          </article>

          <article class="bento-item prime-glow-hover info-card">
             <div class="info-icon info-icon--sm info-icon--green">
              <i class="fas fa-lock"></i>
            </div>
            <h3 class="info-card__title">{{ __('public.legal.terms.security_title') }}</h3>
            <p class="info-card__text">
              {{ __('public.legal.terms.security_text') }}
            </p>
          </article>

          <article class="bento-item prime-glow-hover info-card">
             <div class="info-icon info-icon--sm info-icon--amber">
              <i class="fas fa-hand-holding-heart"></i>
            </div>
            <h3 class="info-card__title">{{ __('public.legal.terms.donation_title') }}</h3>
            <p class="info-card__text">
              {{ __('public.legal.terms.donation_text') }}
            </p>
          </article>
        </div>

        <div class="document-content info-stack">
          
          <article class="bento-item prime-glow-hover info-card info-card--row">
            <div class="info-icon">
              <i class="fas fa-info-circle"></i>
            </div>
            <div>
              <h3 class="info-card__title">{{ __('public.legal.terms.extra_title') }}</h3>
              <p class="info-card__text">
                {{ __('public.legal.terms.extra_text') }}
              </p>
            </div>
          </article>

          {{-- ═══ SAYT INTIZOMIY JAZOLARI VA BLOKLASH CHORALARI ═══ --}}
          <article class="bento-item prime-glow-hover info-card">
            <div class="info-card__head info-card__head--spaced">
              <div class="info-icon info-icon--red">
                <i class="fas fa-gavel"></i>
              </div>
              <div>
                <h3 class="info-card__title">Sayt intizomiy choralari va bloklash muddatlari</h3>
                <p class="info-card__subtitle">Sayt qoidalariga muvofiq tizimli jazo choralari</p>
              </div>
            </div>

            <div class="table-scroll">
              <table class="terms-rules-table">
                <thead>
                  <tr>
                    <th style="border-radius: 10px 0 0 0;">Saytdagi qoidabuzarlik</th>
                    <th>Birinchi marta</th>
                    <th>Takrorlanganda</th>
                    <th style="border-radius: 0 10px 0 0;">Og'ir holatda</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="col-violation">💬 So'kinish, haqorat va janjal (Chat va izohlarda)</td>
                    <td><span class="badge-warn-1">1 soatlik bloklash</span></td>
                    <td><span class="badge-warn-2">1 kunlik bloklash</span></td>
                    <td><span class="badge-danger">1 haftalik bloklash</span></td>
                  </tr>
                  <tr class="row-even">
                    <td class="col-violation">🚫 Spam, reklama va noo'rin/behayo kontent yuborish</td>
                    <td><span class="badge-warn-1">1 soatlik bloklash</span> <small class="info-card__note">+ xabar o'chiriladi</small></td>
                    <td><span class="badge-warn-2">1 kunlik bloklash</span></td>
                    <td><span class="badge-danger">1 oylik bloklash</span></td>
                  </tr>
                  <tr>
                    <td class="col-violation">🗣️ Ustozlar, o'quvchilar yoki adminlarni kamsitish</td>
                    <td><span class="badge-warn-2">1 kunlik bloklash</span></td>
                    <td><span class="badge-danger">1 haftalik bloklash</span></td>
                    <td><span class="badge-danger">1 oylik bloklash</span></td>
                  </tr>
                  <tr class="row-even">
                    <td class="col-violation">📢 Saytda yolg'on ma'lumot yoki tuhmat tarqatish</td>
                    <td><span class="badge-warn-1">1 soatlik bloklash</span> <small class="info-card__note">+ kontent o'chiriladi</small></td>
                    <td><span class="badge-warn-2">1 kunlik bloklash</span></td>
                    <td><span class="badge-danger">1 haftalik bloklash</span></td>
                  </tr>
                  <tr>
                    <td class="col-violation">📝 Imtihonlarda g'irromlik, javoblarni tarqatish yoki testni buzish</td>
                    <td><span class="badge-warn-2">1 kunlik bloklash</span> <small class="info-card__note">+ natija bekor</small></td>
                    <td><span class="badge-danger">1 haftalik bloklash</span></td>
                    <td><span class="badge-danger">1 oylik bloklash</span></td>
                  </tr>
                  <tr class="row-even">
                    <td class="col-violation">🔒 Boshqa birovning akkauntiga ruxsatsiz kirish (parol o'g'irlash)</td>
                    <td><span class="badge-danger">1 haftalik bloklash</span></td>
                    <td><span class="badge-danger">1 oylik bloklash</span></td>
                    <td><span class="badge-permanent">Butun umrga bloklash</span></td>
                  </tr>
                  <tr>
                    <td class="col-violation">🛡️ Sayt xavfsizligiga hujum, fishing yoki virusli havola tarqatish</td>
                    <td><span class="badge-danger">1 oylik bloklash</span></td>
                    <td><span class="badge-permanent">Butun umrga bloklash</span></td>
                    <td><span class="badge-permanent">Butun umrga bloklash (IP)</span></td>
                  </tr>
                  <tr class="row-even">
                    <td class="col-violation">
                      🖼️ Profilga yomon yoki noo'rin rasmlar qo'yish
                      <small class="info-card__note">Nomaqbul kontentli avatar yoki profil rasmi</small>
                    </td>
                    <td><span class="badge-warn-2">1 kunlik bloklash</span></td>
                    <td><span class="badge-danger">1 haftalik bloklash</span></td>
                    <td><span class="badge-danger">1 oylik bloklash</span></td>
                  </tr>
                </tbody>
              </table>
            </div>

            <div class="terms-note-box u-mt-16 u-items-start u-gap-10" style="display: flex;">
              <span style="font-size: 1.1rem; margin-top: 1px;">⚠️</span>
              <p class="u-lh-normal u-m-0" style="font-size: 0.85rem;">
                <strong>Eslatma:</strong> Saytda bloklash muddatlari tizim imkoniyatlariga muvofiq: <strong>1 soat, 1 kun, 1 hafta, 1 oy va Butun umr</strong> etib belgilangan. Qoidabuzarlik darajasiga qarab admin yoki moderator tomonidan chora qo'llaniladi.
              </p>
            </div>
          </article>

          <article class="bento-item prime-glow-hover info-card info-card--row">
            <div class="info-icon info-icon--amber">
              <i class="fas fa-edit"></i>
            </div>
            <div>
              <h3 class="info-card__title">{{ __('public.legal.terms.changes_title') }}</h3>
              <p class="info-card__text">
                {{ __('public.legal.terms.changes_text') }}
              </p>
            </div>
          </article>

          <article class="bento-item prime-glow-hover info-card info-card--split">
            <div class="info-card__head">
              <div class="info-icon info-icon--green">
                <i class="fas fa-envelope"></i>
              </div>
              <div>
                <h3 class="info-card__title">{{ __('public.legal.terms.contact_title') }}</h3>
                <p class="info-card__text">
                  {{ __('public.legal.terms.contact_text') }}
                </p>
              </div>
            </div>
            <a href="{{ route('contact') }}" class="btn btn-primary">
              <span>{{ __('public.legal.terms.contact_button') }}</span>
              <i class="fas fa-arrow-right"></i>
            </a>
          </article>
        </div>

      </div>
    </section>
  </main>
</x-loyouts.main>

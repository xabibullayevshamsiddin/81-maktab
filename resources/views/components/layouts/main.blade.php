@props(['title' => '81-IDUM', 'description' => null])
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    {{-- Doim "light dark": Samsung Internet majburiy qoraytirishni faqat shunday e'lon qilingan sahifada to'xtatadi. JS bilan o'zgartirmang. --}}
    <meta name="color-scheme" content="light dark" />
    <meta name="supported-color-schemes" content="light dark" />
    <meta name="darkreader-lock" />
    <meta name="theme-color" content="#4f46e5" />
    <script>
      (function () {
        var key = 'site-theme';
        var saved = null;
        try { saved = localStorage.getItem(key); } catch (e) {}
        var prefersDark = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches;
        var theme = (saved === 'dark' || saved === 'light') ? saved : (prefersDark ? 'dark' : 'light');
        var sync = function (activeTheme) {
          var isDark = activeTheme === 'dark';
          var scheme = isDark ? 'only dark' : 'only light';
          if (document.body) document.body.style.colorScheme = scheme;
          var tm = document.querySelector('meta[name="theme-color"]');
          if (tm) tm.setAttribute('content', isDark ? '#07111f' : '#4f46e5');
        };
        window.syncSiteColorScheme = sync;
        document.documentElement.setAttribute('data-theme', theme);
        sync(theme);
        document.addEventListener('DOMContentLoaded', function () {
          document.body.setAttribute('data-theme', document.documentElement.getAttribute('data-theme') || theme);
          sync(document.documentElement.getAttribute('data-theme') || theme);
        }, { once: true });
      })();
    </script>
    @php
      // Bitta <title>: kontroller SEOMeta::setTitle() bergan bo'lsa o'sha, aks holda sahifa sarlavhasi.
      $seoMeta = \Artesaos\SEOTools\Facades\SEOMeta::class;
      $seoTitle = $seoMeta::getTitle() !== $seoMeta::getDefaultTitle() ? $seoMeta::getTitle() : $title;
      if (filled($description)) {
          $seoMeta::setDescription($description);
      }
      if (request()->routeIs('login', 'login.*', 'register', 'register.*', 'search', 'password.*')) {
          $seoMeta::setRobots('noindex, follow');
      }
      $seoDescription = (string) $seoMeta::getDescription();
      $seoCanonical = (string) $seoMeta::getCanonical();
      $ogHtml = \Artesaos\SEOTools\Facades\OpenGraph::generate();
      $defaultShareImage = seo_absolute_url('temp/img/og-image.jpg');
      $ogHasImage = str_contains($ogHtml, 'og:image');
      $shareImage = preg_match('/property="og:image"\s+content="([^"]+)"/', $ogHtml, $imageMatch) ? seo_absolute_url(html_entity_decode($imageMatch[1])) : $defaultShareImage;
      $ogLocale = ['uz' => 'uz_UZ', 'ru' => 'ru_RU', 'en' => 'en_US'][app()->getLocale()] ?? 'uz_UZ';
    @endphp
    <title>{{ $seoTitle }}</title>
    {!! preg_replace('#<title\b[^>]*>.*?</title>\s*#s', '', \Artesaos\SEOTools\Facades\SEOMeta::generate()) !!}
    {!! $ogHtml !!}
    @unless (str_contains($ogHtml, 'og:title'))
      <meta property="og:title" content="{{ $seoTitle }}" />
    @endunless
    @unless (str_contains($ogHtml, 'og:description'))
      <meta property="og:description" content="{!! $seoDescription !!}" />
    @endunless
    @unless (str_contains($ogHtml, 'og:url'))
      <meta property="og:url" content="{!! $seoCanonical !!}" />
    @endunless
    @unless ($ogHasImage)
      <meta property="og:image" content="{{ $defaultShareImage }}" />
      <meta property="og:image:width" content="1200" />
      <meta property="og:image:height" content="630" />
      <meta property="og:image:alt" content="{{ __('public.layout.logo_alt') }}" />
    @endunless
    <meta property="og:locale" content="{{ $ogLocale }}" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="{{ $seoTitle }}" />
    <meta name="twitter:description" content="{!! $seoDescription !!}" />
    <meta name="twitter:image" content="{{ $shareImage }}" />
    @if (request()->routeIs('home'))
      @include('partials.structured-data')
    @endif
    @stack('seo')
    <link rel="dns-prefetch" href="//cdnjs.cloudflare.com" />
    <link rel="dns-prefetch" href="//fonts.googleapis.com" />
    <link rel="dns-prefetch" href="//fonts.gstatic.com" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css"
      integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700&display=swap"
      rel="stylesheet"
    />
    @if(auth()->check() && auth()->user()->isDonor() && ($donorFont = auth()->user()->donorNameFontFamily()))
      @php
        $donorFontParams = [
          'orbitron' => 'Orbitron:wght@700;800;900',
          'caveat' => 'Caveat:wght@700',
          'press-start' => 'Press+Start+2P',
          'pacifico' => 'Pacifico',
          'righteous' => 'Righteous',
          'bungee' => 'Bungee',
          'permanent-marker' => 'Permanent+Marker',
        ];
      @endphp
      @if(isset($donorFontParams[$donorFont]))
        <link href="https://fonts.googleapis.com/css2?family={{ $donorFontParams[$donorFont] }}&display=swap" rel="stylesheet" />
      @endif
    @endif
    @if(request()->routeIs('profile.show') || request()->routeIs('profile.edit'))
      <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@700&family=Caveat:wght@700&family=Press+Start+2P&family=Pacifico&family=Righteous&family=Bungee&family=Permanent+Marker&display=swap" rel="stylesheet" media="print" onload="this.media='all'" />
    @endif
    <script src="{{ app_public_asset('temp/js/theme-init.js') }}?v={{ app_asset_version('temp/js/theme-init.js') }}"></script>
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/style.css') }}?v={{ app_asset_version('temp/css/style.css') }}&cb=12" />
    @unless(request()->routeIs('exam.session'))
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/site-boot-loader.css') }}?v={{ app_asset_version('temp/css/site-boot-loader.css') }}" />
    @endunless
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/extracted-public.css') }}?v={{ app_asset_version('temp/css/extracted-public.css') }}" />
	    <link rel="stylesheet" href="{{ app_public_asset('temp/css/mobile-public.css') }}?v={{ app_asset_version('temp/css/mobile-public.css') }}" />
	    <link rel="stylesheet" href="{{ app_public_asset('temp/css/confirm-modal.css') }}?v={{ app_asset_version('temp/css/confirm-modal.css') }}" media="print" onload="this.media='all'" />
	    <noscript><link rel="stylesheet" href="{{ app_public_asset('temp/css/confirm-modal.css') }}?v={{ app_asset_version('temp/css/confirm-modal.css') }}" /></noscript>
	    @if(request()->routeIs('calendar*') || request()->routeIs('exam.*') || request()->routeIs('profile.activities'))
	    <link rel="stylesheet" href="{{ app_public_asset('temp/css/calendar-public.css') }}?v={{ app_asset_version('temp/css/calendar-public.css') }}" />
	    @endif
	    <link rel="stylesheet" href="{{ app_public_asset('temp/css/site-refresh.css') }}?v={{ app_asset_version('temp/css/site-refresh.css') }}" />
    <link rel="stylesheet" href="{{ app_public_asset('temp/css/light-mode-fixes.css') }}?v={{ app_asset_version('temp/css/light-mode-fixes.css') }}" />
    @if(turnstile_enabled())
    <script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
    @endif
    <link rel="icon" type="image/png" sizes="32x32" href="{{ app_public_asset('temp/img/favicon-32.png') }}?v={{ app_asset_version('temp/img/favicon-32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ app_public_asset('temp/img/favicon-16.png') }}?v={{ app_asset_version('temp/img/favicon-16.png') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ app_public_asset('temp/img/favicon-180.png') }}?v={{ app_asset_version('temp/img/favicon-180.png') }}" />
    <link rel="manifest" href="{{ app_public_asset('manifest.json') }}">
    <style>
    :root {
      --user-color: {{ auth()->check() && auth()->user()->donorUsernameColor() ? auth()->user()->donorUsernameColor() : '#6366f1' }};
    }
  </style>
  @stack("page_styles")
<style>
.donor-badge { display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.8rem; font-weight: 600; padding: 0.1rem 0.5rem; border-radius: 9999px; }
.donor-badge i { font-size: 0.75rem; }
.comment-donor { border-left: 4px solid; padding-left: 0.75rem; border-radius: 4px; }
</style>
@if(auth()->check() && ($__selectionStyle = auth()->user()->donorTextSelection()) !== 'off')
@php
    /* Only text color — no background. Colors are vivid so they're visible without highlight */
    $__selMap = [
        'blue'    => ['light_tx' => '#2563eb', 'dark_tx' => '#60a5fa'],
        'purple'  => ['light_tx' => '#7c3aed', 'dark_tx' => '#a78bfa'],
        'cyan'    => ['light_tx' => '#0891b2', 'dark_tx' => '#22d3ee'],
        'gold'    => ['light_tx' => '#d97706', 'dark_tx' => '#fbbf24'],
        'rose'    => ['light_tx' => '#e11d48', 'dark_tx' => '#fb7185'],
        'emerald' => ['light_tx' => '#059669', 'dark_tx' => '#34d399'],
    ];
    $__sel = $__selMap[$__selectionStyle] ?? $__selMap['blue'];
@endphp
<style>
/* ── Donor Text Selection (text color only, no background) ── */
[data-theme="light"] ::selection,
[data-theme="light"] ::-moz-selection {
    background-color: transparent;
    color: {{ $__sel['light_tx'] }};
    text-shadow: none;
}
[data-theme="dark"] ::selection,
[data-theme="dark"] ::-moz-selection {
    background-color: transparent;
    color: {{ $__sel['dark_tx'] }};
    text-shadow: none;
}
/* Fallback */
::selection     { background-color: transparent; color: {{ $__sel['light_tx'] }}; text-shadow: none; }
::-moz-selection{ background-color: transparent; color: {{ $__sel['light_tx'] }}; text-shadow: none; }
</style>
@endif
    <script>
      // ═══════════════════════════════════════════════════════════════
      // SERVICE WORKER — PWA / Offline Mode
      // ═══════════════════════════════════════════════════════════════
      if ('serviceWorker' in navigator) {
        window.addEventListener('load', function() {
          navigator.serviceWorker.register('/sw.js?v=2.1.6')
            .then(function(registration) {
              console.log('[PWA] Service Worker registered:', registration.scope);
              
              // Yangi versiya mavjud bo'lsa, yangilash
              registration.addEventListener('updatefound', function() {
                const newWorker = registration.installing;
                newWorker.addEventListener('statechange', function() {
                  if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
                    // Foydalanuvchiga xabar berish — sahifani yangilash
                    console.log('[PWA] New version available');
                  }
                });
              });
            })
            .catch(function(error) {
              console.log('[PWA] Service Worker registration failed:', error);
            });
        });
        
        // Online/offline holatini kuzatish
        window.addEventListener('online', function() {
          console.log('[PWA] Back online');
          document.body.classList.remove('offline');
        });
        
        window.addEventListener('offline', function() {
          console.log('[PWA] Gone offline');
          document.body.classList.add('offline');
        });
      }
    </script>
  </head>
    <body
        @class([
          'site-boot-loading' => ! request()->routeIs('exam.session'),
          'page-home' => request()->routeIs('home'),
          'page-inner' => ! request()->routeIs('home')
        ])
        data-theme="light"
	        data-donor-theme="{{ auth()->check() && auth()->user()->isDonor() ? (auth()->user()->donation_rank) : '' }}"
	        data-fast-nav="{{ auth()->check() && auth()->user()->isDonor() && in_array(auth()->user()->donation_rank, ['premium','vip']) ? '1' : '0' }}"
	        data-site-success="{{ session('success') }}"
	        data-site-error="{{ session('error') }}"
	        data-site-toast-type="{{ session('toast_type') }}"
	        data-site-first-error="{{ $errors->any() ? $errors->first() : '' }}"
		        data-phone-pattern="{{ uz_phone_input_pattern() }}"
		        data-phone-title="{{ uz_phone_input_title() }}"
		        @if(auth()->check() && auth()->user()->donorCursorAnimation() && (auth()->user()->donorCursorType() ?? 'off') !== 'off')
		        data-cursor-animation="1"
		        data-cursor-type="{{ auth()->user()->donorCursorType() ?? 'orbit' }}"
		        @endif
		      >
    <a class="site-skip-link" href="#site-content">{{ __('public.layout.skip_to_content') }}</a>
    @unless(request()->routeIs('exam.session'))
    <div id="site-boot-loader" class="site-boot-loader" aria-busy="true" aria-live="polite" role="status">
      <div class="site-boot-loader__backdrop" aria-hidden="true"></div>
      <div class="site-boot-loader__content">
        <div class="site-boot-loader__visual">
          <div class="site-boot-loader__orbit" aria-hidden="true">
            <div class="site-boot-loader__ring site-boot-loader__ring--1"></div>
            <div class="site-boot-loader__ring site-boot-loader__ring--2"></div>
            <div class="site-boot-loader__ring site-boot-loader__ring--3"></div>
          </div>
          {{-- "81" brend overlay (markaziy "81 IDUM" nishon) --}}
          <div class="site-boot-loader__brand-overlay">
            <div class="site-boot-loader__brand-glass">
              <span class="site-boot-loader__num">81</span>
              <span class="site-boot-loader__name">IDUM</span>
            </div>
          </div>
        </div>
        <div class="site-boot-loader__info">
          <p class="site-boot-loader__hint" id="site-boot-loader-hint">{{ __('public.layout.boot_loading') }}</p>
          <div class="site-boot-loader__bar">
            <div class="site-boot-loader__bar-fill"></div>
          </div>
          <div class="site-boot-loader__actions" id="site-boot-loader-actions" style="display: none;">
            <button type="button" class="site-boot-loader__btn site-boot-loader__btn--reload" onclick="window.location.reload()">
              <i class="fa-solid fa-rotate-right"></i> {{ __('public.layout.boot_reload') }}
            </button>
            <a href="{{ route('home') }}" class="site-boot-loader__btn site-boot-loader__btn--home">
              <i class="fa-solid fa-house"></i> {{ __('public.layout.boot_home') }}
            </a>
          </div>
        </div>
      </div>
    </div>
    @auth
    <!-- First visit welcome overlay -->
    <div id="bomba-welcome" class="bomba-welcome" style="display: none;">
      <div class="bomba-welcome__inner">
        <div class="bomba-welcome__icon">🚀</div>
        <h2 class="bomba-welcome__title">{{ __('public.common.welcome_title', ['name' => auth()->user()->first_name ?: auth()->user()->name]) }}</h2>
        <p class="bomba-welcome__text">{{ __('public.common.welcome_subtitle') }}</p>
      </div>
    </div>
    <script>
      (function() {
        if (!localStorage.getItem('bomba_welcome_shown')) {
          window.addEventListener('load', function() {
            var welcome = document.getElementById('bomba-welcome');
            if (welcome) {
              // Wait for boot loader to fade out slightly
              setTimeout(function() {
                welcome.style.display = 'flex';
                setTimeout(function() {
                  welcome.classList.add('is-active');
                  // Auto hide after 4 seconds
                  setTimeout(function() {
                    welcome.classList.remove('is-active');
                    setTimeout(function() {
                      welcome.style.display = 'none';
                    }, 800);
                  }, 4000);
                }, 100);
              }, 1200);
              localStorage.setItem('bomba_welcome_shown', 'true');
            }
          });
        }
      })();
    </script>
    @endauth
    @endunless
		    @php
		      $authUser = auth()->user();
		      $teacherCourseCandidate = $authUser && $authUser->isTeacher();
		      $teacherAtCourseLimit = $teacherCourseCandidate && $authUser->hasReachedCourseOpenLimit();
		      $canOpenCourseForm = $authUser && (
		        $authUser->isAdmin()
		        || ($teacherCourseCandidate && ! $teacherAtCourseLimit && $authUser->hasCourseOpenApproval())
		      );
		      $teacherNeedsCourseOpenRequest = $teacherCourseCandidate && ! $teacherAtCourseLimit && ! $authUser->hasCourseOpenApproval() && ! $authUser->hasPendingCourseOpenRequest();
		      $teacherCourseOpenPending = $teacherCourseCandidate && ! $teacherAtCourseLimit && $authUser->hasPendingCourseOpenRequest();
	      $canCreateCourse = $canOpenCourseForm;
      $canAccessDashboard = $authUser && $authUser->canAccessDashboard();
      $panelShortcutUrl = $canAccessDashboard
          ? route('dashboard')
          : (($authUser && $authUser->isTeacher()) ? route('teacher.dashboard') : null);
      $panelShortcutIcon = $canAccessDashboard ? 'fa-table-columns' : 'fa-chalkboard-user';
      $panelShortcutActive = $canAccessDashboard
          ? request()->routeIs('dashboard')
          : request()->routeIs('teacher.dashboard');
      $currentLocale = current_locale();
      $supportedLocales = supported_locales();
      // SVG bayroqlar — Windows da emoji ishlamaydi, shuning uchun CDN rasmlar
      $localeFlags = [
        'uz' => '<img src="' . app_public_asset('temp/img/flags/uz.svg') . '" width="24" height="18" alt="" style="display:inline-block;vertical-align:middle;border-radius:2px;object-fit:cover;">',
        'ru' => '<img src="' . app_public_asset('temp/img/flags/ru.svg') . '" width="24" height="18" alt="" style="display:inline-block;vertical-align:middle;border-radius:2px;object-fit:cover;">',
        'en' => '<img src="' . app_public_asset('temp/img/flags/gb.svg') . '" width="24" height="18" alt="" style="display:inline-block;vertical-align:middle;border-radius:2px;object-fit:cover;">',
      ];
      $localeFlagDefault = '<img src="' . app_public_asset('temp/img/flags/un.svg') . '" width="24" height="18" alt="" style="display:inline-block;vertical-align:middle;border-radius:2px;">';
      // Dropdown ichida kod emas, til nomi ko'rsatiladi
      $localeNames = ['uz' => 'O‘zbekcha', 'en' => 'English', 'ru' => 'Русский'];
      $gradeSelectionLocked = $authUser && $authUser->needsGradeSelection() && ! request()->routeIs('onboarding.*');
      $gradeSelectionGroups = $gradeSelectionLocked ? school_grade_grouped_options() : [];
      $isExamSessionRoute = request()->routeIs('exam.session');
      $globalChatEnabled = \App\Models\SiteSetting::get('global_chat_enabled', '1') === '1';
      $activeAnnouncement = \App\Models\SiteAnnouncement::getActive();
	      $accountMenuActive = $authUser && (
	        request()->routeIs('exam.*')
	        || request()->routeIs('calendar')
	        || request()->routeIs('teacher.courses.*')
	        || request()->routeIs('teacher.chat.*')
	      );
	    @endphp
	    @unless($isExamSessionRoute)
	    <header class="page-header">
	      <div class="container">
	        <div class="header-main header-main--offset" id="navbar">
          <a class="logo" href="{{ route('home') }}" aria-label="{{ __('public.layout.nav.home') }}">
            <picture>
              <source srcset="{{ app_public_asset('temp/img/logo-96.webp') }}" type="image/webp">
              <img
                src="{{ app_public_asset('temp/img/logo-96.webp') }}"
                alt="{{ __('public.layout.logo_alt') }}"
                width="48"
                height="48"
                fetchpriority="high"
                decoding="async"
              />
            </picture>
          </a>
          <div class="mobile-header-actions">
            @if($panelShortcutUrl)
              <a class="theme-toggle mobile-panel-btn {{ $panelShortcutActive ? 'active' : '' }}" href="{{ $panelShortcutUrl }}" aria-label="{{ __('public.layout.menu.dashboard') }}" title="{{ __('public.layout.menu.dashboard') }}">
                <i class="fa-solid {{ $panelShortcutIcon }}"></i>
              </a>
            @endif
            <button class="theme-toggle mobile-search-btn" type="button" data-global-search-open aria-label="{{ __('public.common.search') }}" title="{{ __('public.common.search') }}">
              <i class="fa-solid fa-magnifying-glass"></i>
            </button>
            <div class="mobile-header-locale nav-dropdown nav-dropdown--bomba-locale">
            <details class="nav-dropdown-details js-header-dropdown">
              <summary class="nav-link nav-dropdown-toggle">
                <span class="locale-current">
                  <span class="locale-flag">{!! $localeFlags[$currentLocale] ?? $localeFlagDefault !!}</span>
                </span>
              </summary>
              <div class="nav-dropdown-menu">
                <div class="nav-dropdown-inner">
                  @foreach($supportedLocales as $localeKey => $localeLabel)
                    <a
                      href="{{ route('locale.switch', $localeKey) }}"
                      class="nav-dropdown-item {{ $currentLocale === $localeKey ? 'active' : '' }}"
                      data-locale-switch
                    >
                      @if(isset($localeFlags[$localeKey]))
                        <span class="locale-flag">{!! $localeFlags[$localeKey] !!}</span>
                      @endif
                      <span class="locale-name">{{ $localeNames[$localeKey] ?? $localeLabel }}</span>
                      @if($currentLocale === $localeKey)
                        <i class="fa-solid fa-check-circle active-indicator"></i>
                      @endif
                    </a>
                  @endforeach
                </div>
              </div>
            </details>
          </div>
          <button
            class="menu-toggle"
            id="menu-toggle"
            type="button"
            aria-label="{{ __('public.layout.mobile_menu') }}"
            aria-controls="site-nav"
            aria-expanded="false"
          >
            <span class="burger-bar"></span>
            <span class="burger-bar"></span>
            <span class="burger-bar"></span>
          </button>
          </div>
          <nav id="site-nav">
            <ul>
              <li><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" @if(request()->routeIs('home')) aria-current="page" @endif href="{{ route('home') }}">{{ __('public.layout.nav.home') }}</a></li>
              <li><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" @if(request()->routeIs('about')) aria-current="page" @endif href="{{ route('about') }}">{{ __('public.layout.nav.about') }}</a></li>
              <li><a class="nav-link {{ request()->routeIs('courses*') ? 'active' : '' }}" @if(request()->routeIs('courses*')) aria-current="page" @endif href="{{ route('courses') }}">{{ __('public.layout.nav.courses') }}</a></li>
              <li><a class="nav-link {{ request()->routeIs('games.*') ? 'active' : '' }}" @if(request()->routeIs('games.*')) aria-current="page" @endif href="{{ route('games.index') }}">{{ __('public.layout.nav.games') }}</a></li>
              <li><a class="nav-link {{ request()->routeIs('post*') ? 'active' : '' }}" @if(request()->routeIs('post*')) aria-current="page" @endif href="{{ route('post') }}">{{ __('public.layout.nav.posts') }}</a></li>
              <li><a class="nav-link {{ request()->routeIs('teacher') || request()->routeIs('teacher.show') ? 'active' : '' }}" @if(request()->routeIs('teacher') || request()->routeIs('teacher.show')) aria-current="page" @endif href="{{ route('teacher') }}">{{ __('public.layout.nav.teachers') }}</a></li>
              <li class="mobile-nav-only"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" @if(request()->routeIs('contact')) aria-current="page" @endif href="{{ route('contact') }}">{{ __('public.layout.nav.contact') }}</a></li>
              <li class="mobile-theme-toggle-wrap">
                <button class="theme-toggle js-theme-toggle" type="button" aria-label="{{ __('public.layout.dark_mode_toggle') }}" title="{{ __('public.layout.dark_mode_toggle') }}">
                  <i class="fa-solid fa-moon theme-toggle-light-icon"></i>
                  <i class="fa-solid fa-sun theme-toggle-dark-icon"></i>
                </button>
              </li>
              @auth
                <li class="mobile-ai-toggle-wrap">
                  <button
                    class="nav-link ai-header-toggle"
                    id="ai-header-toggle"
                    type="button"
                    aria-label="{{ __('public.layout.ai_assistant') }}"
                    title="{{ __('public.layout.ai_assistant') }}"
                  >
                    <i class="fa-solid fa-brain" style="background: linear-gradient(135deg, #38bdf8, #a855f7); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; margin-right:6px; vertical-align:middle;"></i>
                    <span>{{ __('public.layout.ai_assistant') }}</span>
                  </button>
                </li>
              @endauth
              @auth
	                <li class="nav-dropdown nav-dropdown--offset">
                  <details class="nav-dropdown-details js-header-dropdown">
                    <summary class="nav-link nav-dropdown-toggle prime-dd-toggle {{ $accountMenuActive ? 'active' : '' }}">
                      {{ __('public.layout.account') }}
                      <i class="fa-solid fa-chevron-down nav-dd-chevron"></i>
                    </summary>
                    <div class="nav-dropdown-menu">
                      {{-- ─── User badge card ─── --}}
                      <a href="{{ route('profile.show') }}" class="nav-dropdown-user-badge">
                        @if($authUser->avatar_url)
                          <img
                            src="{{ $authUser->avatar_url }}"
                            alt="{{ $authUser->name }}"
                            class="nav-dd-avatar"
                            onerror="this.style.display='none'; if(this.nextElementSibling) this.nextElementSibling.style.display='flex';"
                          >
                          <span class="nav-dd-avatar-fallback" style="display:none;">{{ $authUser->avatar_initial }}</span>
                        @else
                          <span class="nav-dd-avatar-fallback">{{ $authUser->avatar_initial }}</span>
                        @endif
                        <span class="nav-dd-user-info">
                          <span class="nav-dd-name">{{ $authUser->first_name ?: $authUser->name }}</span>
                          <span class="nav-dd-role">{{ $authUser->role_label }}</span>
                        </span>
                      </a>
                      <div class="nav-dropdown-divider"></div>
                      {{-- ─── Menu items ─── --}}
                      <a class="nav-dropdown-item {{ request()->routeIs('exam.*') ? 'active' : '' }}" href="{{ route('exam.index') }}">
                        <i class="fa-solid fa-graduation-cap"></i>
                        {{ __('public.layout.menu.exams') }}
                      </a>
                      <a class="nav-dropdown-item {{ request()->routeIs('calendar') ? 'active' : '' }}" @if(request()->routeIs('calendar')) aria-current="page" @endif href="{{ route('calendar') }}">
                        <i class="fa-solid fa-calendar-days" aria-hidden="true"></i>
                        {{ __('public.layout.nav.calendar') }}
                      </a>
                      <a class="nav-dropdown-item {{ request()->routeIs('guides.*') ? 'active' : '' }}" href="{{ route('guides.index') }}">
                        <i class="fa-solid fa-circle-play"></i>
                        {{ __('public.layout.nav.guides') }}
                      </a>
		                      <a class="nav-dropdown-item {{ request()->routeIs('feature-requests.*') ? 'active' : '' }}" href="{{ route('feature-requests.index') }}">
		                        <i class="fa-solid fa-lightbulb"></i>
		                        {{ __('public.layout.feature_requests') }}
	                      </a>
                      @if($authUser->isTeacher())
                        <a class="nav-dropdown-item {{ request()->routeIs('teacher.chat.*') ? 'active' : '' }}" href="{{ route('teacher.chat.index') }}">
                          <i class="fa-solid fa-comments" style="color: #0ea5e9;"></i>
                          Ustozlar chati
                        </a>
                      @elseif($canCreateCourse)
                        <a class="nav-dropdown-item {{ request()->routeIs('teacher.courses.*') ? 'active' : '' }}" href="{{ route('teacher.courses.create') }}">
                          <i class="fa-solid fa-book-open"></i>
                          {{ __('public.layout.menu.course_open') }}
                        </a>
                      @endif
                      <a class="nav-dropdown-item {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">
                        <i class="fa-solid fa-address-book"></i>
                        {{ __('public.layout.nav.contact') }}
                      </a>
                      <a class="nav-dropdown-item {{ request()->routeIs('donation*') ? 'active' : '' }}" href="{{ route('donation.index') }}">
                        <i class="fa-solid fa-hand-holding-heart" style="color: #f59e0b;"></i>
                        Donation
                      </a>
                      <form class="nav-dropdown-form nav-dropdown-form--danger" action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="nav-dropdown-item">
                          <i class="fa-solid fa-right-from-bracket"></i>
                          {{ __('public.layout.menu.logout') }}
                        </button>
                      </form>
                    </div>
                  </details>
                </li>
              @endauth
            </ul>
            <div class="mobile-nav-extras">	              @guest
	                <div class="mobile-nav-actions">
                    <a href="{{ route('search') }}" class="btn btn-outline">{{ __('public.common.search') }}</a>
	                  <a href="{{ route('login') }}" class="btn btn-outline">{{ __('public.common.login') }}</a>
	                  <a href="{{ route('register') }}" class="btn">{{ __('public.common.register') }}</a>
	                </div>
	              @else
                <div class="mobile-nav-user">
                  <span class="mobile-nav-user-name">{{ $authUser->first_name ?: $authUser->name }}</span>
                  <span class="mobile-nav-user-role">{{ $authUser->role_label }}</span>
                </div>
			                <div class="mobile-nav-actions mobile-nav-actions--auth">
			                  <a href="{{ route('exam.index') }}" class="btn btn-outline">{{ __('public.layout.menu.exams') }}</a>
			                  <a href="{{ route('calendar') }}" class="btn btn-outline">{{ __('public.layout.nav.calendar') }}</a>
			                  <a href="{{ route('profile.show') }}" class="btn btn-outline">{{ __('public.layout.menu.profile') }}</a>
			                  <a href="{{ route('guides.index') }}" class="btn btn-outline">{{ __('public.layout.nav.guides') }}</a>
	                    <a href="{{ route('feature-requests.index') }}" class="btn btn-outline">{{ __('public.layout.feature_requests') }}</a>
			                  <a href="{{ route('donation.index') }}" class="btn btn-outline">Donation</a>
			                  @if($authUser->isTeacher())
			                    <a href="{{ route('teacher.dashboard') }}" class="btn btn-outline">Ustoz Dashboardi</a>
			                    <a href="{{ route('teacher.chat.index') }}" class="btn btn-outline">Ustozlar chati</a>
			                  @elseif($canCreateCourse)
			                    <a href="{{ route('teacher.courses.create') }}" class="btn btn-outline">{{ __('public.layout.menu.course_open') }}</a>
			                  @endif
	                  @if($canAccessDashboard)
	                    <a href="{{ route('dashboard') }}" class="btn btn-outline">{{ __('public.layout.menu.dashboard') }}</a>
	                  @endif
	                  <form action="{{ route('logout') }}" method="POST" class="mobile-nav-form">
	                    @csrf
	                    <button type="submit" class="btn">{{ __('public.layout.menu.logout') }}</button>
	                  </form>
	                </div>
	              @endguest
	            </div>
          </nav>
	          <div class="login desktop-header-tools {{ auth()->guest() ? 'login--guest' : '' }}">
	            <div class="nav-dropdown nav-dropdown--bomba-locale desktop-only">
                <details class="nav-dropdown-details js-header-dropdown">
                  <summary class="nav-link nav-dropdown-toggle">
                    <span class="locale-current">
                      <span class="locale-flag">{!! $localeFlags[$currentLocale] ?? $localeFlagDefault !!}</span>
                    </span>
                    <i class="fa-solid fa-chevron-down nav-dd-chevron"></i>
                  </summary>
                  <div class="nav-dropdown-menu">
                    <div class="nav-dropdown-inner">
                      @foreach($supportedLocales as $localeKey => $localeLabel)
                        <a
                          href="{{ route('locale.switch', $localeKey) }}"
                          class="nav-dropdown-item {{ $currentLocale === $localeKey ? 'active' : '' }}"
                          data-locale-switch
                        >
                          @if(isset($localeFlags[$localeKey]))
                            <span class="locale-flag">{!! $localeFlags[$localeKey] !!}</span>
                          @endif
                          <span class="locale-name">{{ $localeNames[$localeKey] ?? $localeLabel }}</span>
                          @if($currentLocale === $localeKey)
                            <i class="fa-solid fa-check-circle active-indicator"></i>
                          @endif
                        </a>
                      @endforeach
                    </div>
                  </div>
                </details>
	            </div>
	              <div class="header-tool-cluster">
	              @if($panelShortcutUrl)
	                <a class="theme-toggle panel-btn {{ $panelShortcutActive ? 'active' : '' }}" @if($panelShortcutActive) aria-current="page" @endif href="{{ $panelShortcutUrl }}" aria-label="{{ __('public.layout.menu.dashboard') }}" title="{{ __('public.layout.menu.dashboard') }}">
	                  <i class="fa-solid {{ $panelShortcutIcon }}"></i>
	                </a>
	              @endif
	  	            <button class="theme-toggle nav-search-trigger" type="button" data-global-search-open aria-label="{{ __('public.common.search') }}" title="{{ __('public.common.search') }}">
	  	              <i class="fa-solid fa-magnifying-glass"></i>
	  	            </button>
	              </div>
	            <button class="theme-toggle js-theme-toggle" type="button" aria-label="{{ __('public.layout.dark_mode_toggle') }}" title="{{ __('public.layout.dark_mode_toggle') }}">
	              <i class="fa-solid fa-moon theme-toggle-light-icon"></i>
	              <i class="fa-solid fa-sun theme-toggle-dark-icon"></i>
            </button>
            @guest
              <a href="{{ route('login') }}" class="btn btn-outline">{{ __('public.common.login') }}</a>
              <a href="{{ route('register') }}" class="btn">{{ __('public.common.register') }}</a>
            @endguest
          </div>
	        </div>
	      </div>
    </header>
    @php
        $bannerToShow = $activeAnnouncement ? 'announcement' : (Auth::guest() ? 'register' : null);
    @endphp
    @if($bannerToShow)
      <div class="top-banner top-banner--{{ $activeAnnouncement->style ?? 'info' }}" id="top-banner"
           data-banner-id="{{ $activeAnnouncement->id ?? 'guest-register' }}">
        <div class="top-banner-inner container" role="status" aria-live="polite">
          <i class="fa-solid {{ $bannerToShow === 'announcement' ? 'fa-bullhorn' : 'fa-circle-info' }}"></i>
          <span>{{ $activeAnnouncement->message ?? __('public.layout.banner_guest_text') }}</span>
          @if($activeAnnouncement?->link_url)
            <a href="{{ $activeAnnouncement->link_url }}" class="top-banner-btn">{{ $activeAnnouncement->link_label ?? __('public.layout.banner_details') }}</a>
          @elseif($bannerToShow === 'register')
            <a href="{{ route('register') }}" class="top-banner-btn">{{ __('public.layout.banner_register_cta') }}</a>
          @endif
          <button type="button" class="top-banner-close" id="top-banner-close" aria-label="{{ __('public.layout.close') }}">
            <i class="fa-solid fa-xmark"></i>
          </button>
        </div>
      </div>
    @endif
      <style>
        .top-banner {
          position: fixed;
          top: 100px;
          left: 50%;
          transform: translateX(-50%) translateY(0);
          width: calc(100% - 32px);
          max-width: 1180px;
          z-index: 999998;
          border-radius: 18px;
          padding: 10px 18px;
          display: flex;
          backdrop-filter: blur(20px);
          -webkit-backdrop-filter: blur(20px);
          box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
          transition: transform 0.45s cubic-bezier(0.34, 1.56, 0.64, 1), opacity 0.3s ease;
          opacity: 1;
        }
        .top-banner--info {
          background: rgba(15, 23, 42, 0.85);
          border: 1px solid rgba(56, 189, 248, 0.35);
        }
        .top-banner--warning {
          background: rgba(15, 23, 42, 0.85);
          border: 1px solid rgba(245, 158, 11, 0.4);
        }
        .top-banner--urgent {
          background: rgba(15, 23, 42, 0.85);
          border: 1px solid rgba(248, 113, 113, 0.45);
        }
        :root:not([data-theme='dark']) .top-banner {
          background: rgba(255, 255, 255, 0.92);
          box-shadow: 0 8px 25px rgba(15, 23, 42, 0.1);
        }
        .top-banner-inner {
          display: flex;
          align-items: center;
          justify-content: center;
          gap: 10px;
          flex-wrap: wrap;
          width: 100%;
          color: var(--text, #1e293b);
        }
        :root[data-theme='dark'] .top-banner-inner { color: #f1f5f9; }
        .top-banner--info i:first-child { color: #38bdf8; }
        .top-banner--warning i:first-child { color: #f59e0b; }
        .top-banner--urgent i:first-child { color: #f87171; }
        .top-banner-btn {
          padding: 6px 16px;
          border-radius: 999px;
          background: var(--accent, #14b8a6);
          color: #fff;
          font-size: 13px;
          font-weight: 700;
          text-decoration: none;
          transition: transform 0.2s ease;
        }
        .top-banner-btn:hover { transform: translateY(-1px); }
        .top-banner-close {
          border: none;
          background: rgba(148, 163, 184, 0.15);
          color: inherit;
          width: 26px;
          height: 26px;
          border-radius: 50%;
          display: inline-flex;
          align-items: center;
          justify-content: center;
          cursor: pointer;
          margin-left: 4px;
          transition: background 0.2s ease;
        }
        .top-banner-close:hover { background: rgba(148, 163, 184, 0.3); }
        .top-banner.is-hiding {
          transform: translateX(-50%) translateY(-140%);
          opacity: 0;
        }
        .top-banner.is-entering {
          transform: translateX(-50%) translateY(-140%);
          opacity: 0;
          transition: none;
        }
        @media (max-width: 576px) {
          .top-banner {
            position: relative !important;
            top: auto !important;
            left: auto !important;
            right: auto !important;
            transform: none !important;
            width: calc(100% - 16px) !important;
            max-width: none !important;
            margin: 84px 8px 0 !important;
            padding: 10px 12px !important;
            border-radius: 14px !important;
            font-size: 12.5px !important;
            z-index: 999998 !important;
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.35) !important;
          }
          .top-banner.is-hiding {
            transform: none !important;
            opacity: 0 !important;
            transition: opacity 0.3s ease !important;
          }
          .top-banner.is-entering {
            transform: none !important;
            opacity: 0 !important;
          }
          .top-banner-inner {
            position: relative !important;
            padding: 0 32px 0 0 !important;
            gap: 8px !important;
            flex-wrap: wrap !important;
            align-items: center !important;
            justify-content: flex-start !important;
          }
          .top-banner-inner > i:first-child {
            flex-shrink: 0 !important;
          }
          .top-banner-inner span {
            font-size: 12.5px !important;
            line-height: 1.35 !important;
            flex: 1 1 calc(100% - 28px) !important;
            min-width: 0 !important;
            white-space: normal !important;
            overflow: visible !important;
            text-overflow: clip !important;
          }
          .top-banner-btn {
            padding: 6px 14px !important;
            font-size: 12px !important;
            flex-shrink: 0 !important;
          }
          .top-banner-close {
            position: absolute !important;
            top: 0 !important;
            right: 0 !important;
            margin-left: 0 !important;
            width: 26px !important;
            height: 26px !important;
            flex-shrink: 0 !important;
          }
        }
      </style>
    <script>
      (function () {
        var banner = document.getElementById('top-banner');
        if (!banner) return;
        banner.classList.add('is-entering');
        requestAnimationFrame(function () {
          setTimeout(function () {
            banner.classList.remove('is-entering');
          }, 400);
        });
        var closeBtn = document.getElementById('top-banner-close');
        if (closeBtn) {
          closeBtn.addEventListener('click', function () {
            banner.classList.add('is-hiding');
            setTimeout(function () { banner.remove(); }, 450);
          });
        }
      })();
    </script>
	    @endunless
	    <div class="site-shell" id="site-content" tabindex="-1" data-locale-shell>
      <div class="prime-progress-container" aria-hidden="true">
        <div class="prime-progress-bar" id="prime-scroll-bar"></div>
      </div>
	    {{ $slot }}
	    @unless($isExamSessionRoute)
    <div id="image-lightbox" class="image-lightbox" aria-hidden="true">
      <button type="button" class="image-lightbox-close" aria-label="{{ __('public.layout.image_close') }}">
        <i class="fa-solid fa-xmark"></i>
      </button>
      <div class="image-lightbox-stage">
        <img id="image-lightbox-img" class="image-lightbox-img" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="" />
        <p id="image-lightbox-caption" class="image-lightbox-caption" hidden></p>
      </div>
    </div>
    <footer class="footer prime-reveal">
      <div class="footer-container container prime-stagger">
        <!-- Column 1: Branding -->
        <div class="footer-column footer-brand">
          <a href="{{ route('home') }}" class="footer-logo">
            <picture>
              <source srcset="{{ app_public_asset('temp/img/logo-96.webp') }}" type="image/webp">
              <img src="{{ app_public_asset('temp/img/logo-96.webp') }}" alt="{{ __('public.layout.logo_alt') }}" width="48" height="48" loading="lazy" decoding="async" />
            </picture>
            <span>{{ __('public.layout.school_name') }}</span>
          </a>
          <p class="footer-desc">{{ __('public.layout.footer.description') }}</p>
          <div class="footer-socials">
            @php
              $tg = \App\Models\SiteSetting::get('social_telegram') ?: 'https://t.me/tashabbus81IDUM';
              $ig = \App\Models\SiteSetting::get('social_instagram') ?: 'https://www.instagram.com/81_idum/';
              $fb = \App\Models\SiteSetting::get('social_facebook') ?: 'https://www.facebook.com/groups/751099325082714';
              $yt = \App\Models\SiteSetting::get('social_youtube') ?: 'https://www.youtube.com/@81-idum';
              $schoolPhone = \App\Models\SiteSetting::get('school_phone') ?: '+99890-958-00-67';
              $schoolEmail = school_email();
              $schoolAddress = \App\Models\SiteSetting::get('school_address') ?: __('public.layout.address');
            @endphp
            <a href="{{ $tg }}" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Telegram" title="Telegram"><i class="fa-brands fa-telegram"></i></a>
            <a href="{{ $ig }}" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram" title="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <a href="{{ $fb }}" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Facebook" title="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <a href="{{ $yt }}" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="YouTube" title="YouTube"><i class="fa-brands fa-youtube"></i></a>
          </div>
        </div>
        <!-- Column 2: Explore -->
        <div class="footer-column">
          <h4 class="footer-title">{{ __('public.layout.footer.quick_links') }}</h4>
          <ul class="footer-links">
            <li><a href="{{ route('home') }}">{{ __('public.layout.nav.home') }}</a></li>
            <li><a href="{{ route('about') }}">{{ __('public.layout.nav.about') }}</a></li>
            <li><a href="{{ route('courses') }}">{{ __('public.layout.nav.courses') }}</a></li>
            <li><a href="{{ route('games.index') }}">{{ __('public.layout.nav.games') }}</a></li>
            <li><a href="{{ route('post') }}">{{ __('public.layout.nav.posts') }}</a></li>
          </ul>
        </div>
        <!-- Column 3: Resources -->
        <div class="footer-column">
          <h4 class="footer-title">{{ __('public.layout.resources') }}</h4>
          <ul class="footer-links">
            <li><a href="{{ route('calendar') }}">{{ __('public.layout.nav.calendar') }}</a></li>
            <li><a href="{{ route('teacher') }}">{{ __('public.layout.nav.teachers') }}</a></li>
            <li><a href="{{ route('guides.index') }}">{{ __('public.layout.nav.guides') }}</a></li>
            <li><a href="{{ route('feature-requests.index') }}">{{ __('public.layout.feature_requests') }}</a></li>
            @auth
              <li><a href="{{ route('exam.index') }}">{{ __('public.layout.menu.exams') }}</a></li>
            @else
              <li><a href="{{ route('login') }}">{{ __('public.layout.footer.exams_guest') }}</a></li>
            @endauth
            <li><a href="{{ route('contact') }}">{{ __('public.layout.nav.contact') }}</a></li>
          </ul>
        </div>
        <!-- Column 4: Contact -->
        <div class="footer-column">
          <h4 class="footer-title">{{ __('public.layout.footer.contact') }}</h4>
          <ul class="footer-contact-list">
            <li>
              <i class="fa-solid fa-location-dot"></i>
              <span>{{ $schoolAddress }}</span>
            </li>
            <li>
              <i class="fa-solid fa-phone"></i>
              <a href="tel:{{ preg_replace('/[^\d+]/', '', $schoolPhone) }}">{{ $schoolPhone }}</a>
            </li>
            @if($schoolEmail !== '')
            <li>
              <i class="fa-solid fa-envelope"></i>
              <a href="mailto:{{ $schoolEmail }}">{{ $schoolEmail }}</a>
            </li>
            @endif
          </ul>
          <div class="footer-map-action">
            <a href="https://maps.app.goo.gl/erCMfrDY42DCogHL6" target="_blank" rel="noopener" class="btn btn-sm btn-outline-footer btn-prime">
              <i class="fa-solid fa-map-location-dot"></i> <span>{{ __('public.layout.view_on_map') }}</span>
            </a>
          </div>
        </div>
      </div>
      <div class="footer-bottom">
        <div class="container footer-bottom-inner">
          <p>&copy; <span id="year"></span> {{ __('public.layout.footer.copyright') }}</p>
          <div class="footer-bottom-links">
            <a href="{{ route('privacy-policy') }}">{{ __('public.layout.privacy_policy') }}</a>
            <a href="{{ route('terms') }}">{{ __('public.layout.terms') }}</a>
          </div>
        </div>
      </div>
    </footer>
	    @endunless
	    </div>
    @auth
      @unless($isExamSessionRoute)
      @php
        $globalChatEnabled = \App\Models\SiteSetting::get('global_chat_enabled', '1') === '1';
        $globalChatDisabledMsg = trim((string) \App\Models\SiteSetting::get('global_chat_disabled_message', '')) ?: __('public.layout.chat_disabled_default');
        $chatText = [
          'global_chat' => __('public.layout.global_chat'),
          'chat_network_error' => __('public.layout.chat_network_error'),
          'chat_action_failed' => __('public.layout.chat_action_failed'),
          'chat_sending' => __('public.layout.send'),
          'chat_fullscreen_exit' => __('public.layout.chat_fullscreen_exit'),
          'chat_fullscreen_enter' => __('public.layout.chat_fullscreen_enter'),
          'chat_exit_fullscreen' => __('public.layout.exit_full_screen'),
          'global_chat_cleared' => __('public.layout.global_chat_cleared'),
          'global_chat_clear_failed' => __('public.layout.global_chat_clear_failed'),
          'global_chat_clear_confirm' => __('public.layout.global_chat_clear_confirm'),
          'global_chat_clear_confirm_title' => __('public.layout.global_chat_clear_confirm_title'),
          'global_chat_clear_ok' => __('public.layout.global_chat_clear_ok'),
        ];
      @endphp
      @php
        $chatAuthUser = auth()->user();
        $chatUserBlocked = (bool) ($chatAuthUser && $chatAuthUser->isCurrentlyBlocked());
        $chatBlockedUntilTs = ($chatUserBlocked && $chatAuthUser->blocked_until) ? $chatAuthUser->blocked_until->timestamp : 0;
      @endphp
      <div id="chat-widget" class="chat-widget"
        data-chat-status-url="{{ route('chat.status') }}"
        data-chat-messages-url="{{ route('chat.messages') }}"
        data-chat-send-url="{{ route('chat.send') }}"
        data-chat-delete-url="{{ url('chat') }}"
        data-chat-clear-url="{{ url('chat') }}"
        data-chat-block-url="{{ url('chat/block') }}"
        data-chat-user-preview-base="{{ url('chat/user') }}"
        data-csrf="{{ csrf_token() }}"
        data-user-id="{{ auth()->id() }}"
        data-chat-enabled="{{ $globalChatEnabled ? '1' : '0' }}"
        data-chat-disabled-message="{{ e($globalChatDisabledMsg) }}"
        data-chat-texts='@json($chatText)'
        data-user-blocked="{{ $chatUserBlocked ? '1' : '0' }}"
        data-blocked-until-ts="{{ $chatBlockedUntilTs }}"
      >
        <button type="button" class="chat-bubble" id="chat-bubble" aria-label="{{ __('public.layout.chat') }}">
          <i class="fa-solid fa-comments"></i>
          <span class="chat-bubble-badge" id="chat-badge" hidden>0</span>
        </button>
        <div class="chat-panel" id="chat-panel" hidden>
          <div class="chat-panel-header">
            <div class="chat-panel-title">
              <i class="fa-solid fa-comments"></i>
              <span id="chat-panel-title-label">{{ __('public.layout.global_chat') }}</span>
            </div>
            <div class="chat-panel-actions">
              @if($authUser && $authUser->isAdmin())
                <button type="button" class="chat-panel-btn" id="chat-clear-btn" aria-label="{{ __('public.layout.chat_clear') }}" title="{{ __('public.layout.chat_delete_all') }}" hidden>
                  <i class="fa-solid fa-trash"></i>
                </button>
              @endif
              <button type="button" class="chat-panel-btn" id="chat-fullscreen-btn" aria-label="{{ __('public.layout.expand') }}" title="{{ __('public.layout.full_screen') }}">
                <i class="fa-solid fa-expand"></i>
              </button>
              <button type="button" class="chat-panel-btn" id="chat-close-btn" aria-label="{{ __('public.layout.close') }}">
                <i class="fa-solid fa-xmark"></i>
              </button>
            </div>
          </div>
          <div id="chat-disabled-panel" class="chat-disabled-panel" @if($globalChatEnabled) hidden @endif>
            <div class="chat-disabled-panel-icon" aria-hidden="true"><i class="fa-solid fa-lock"></i></div>
            <p id="chat-disabled-panel-text" class="chat-disabled-panel-text"></p>
          </div>
          <div id="chat-panel-main" class="chat-panel-main" @if(!$globalChatEnabled) hidden @endif>
          <div class="chat-feed-stack">
            <div class="chat-messages" id="chat-messages" aria-live="polite"></div>
          </div>
          <div class="chat-compose-status" id="chat-compose-status" hidden>
            <span class="chat-compose-status-icon" aria-hidden="true">
              <i class="fa-solid fa-pen-nib"></i>
            </span>
            <span class="chat-compose-status-text" id="chat-compose-status-text">{{ __('public.layout.typing') }}</span>
            <span class="chat-compose-status-dots" aria-hidden="true">
              <span></span>
              <span></span>
              <span></span>
            </span>
          </div>
          <form class="chat-input-wrap" id="chat-form">
            @if(turnstile_enabled())
            <div
              id="chat-turnstile-host"
              class="cf-turnstile chat-turnstile-host"
              data-sitekey="{{ turnstile_site_key() }}"
              data-size="invisible"
            ></div>
            @endif
            @php
              $chatStickerUser = auth()->user();
              $isChatDonor = $chatStickerUser && $chatStickerUser->isDonor();
            @endphp
            <div class="chat-sticker-row chat-sticker-row--simple{{ $isChatDonor ? ' is-donor-hidden' : '' }}" id="chat-sticker-row-simple">
              <button type="button" class="chat-sticker-btn" data-chat-sticker="🔥" title="{{ __('site.layout.sticker_fire') }}">🔥</button>
              <button type="button" class="chat-sticker-btn" data-chat-sticker="👏" title="{{ __('site.layout.sticker_clap') }}">👏</button>
              <button type="button" class="chat-sticker-btn" data-chat-sticker="😄" title="{{ __('site.layout.sticker_smile') }}">😄</button>
              <button type="button" class="chat-sticker-btn" data-chat-sticker="👍" title="{{ __('site.layout.sticker_like') }}">👍</button>
              <button type="button" class="chat-sticker-btn" data-chat-sticker="🎉" title="{{ __('site.layout.sticker_party') }}">🎉</button>
              <button type="button" class="chat-sticker-btn" data-chat-sticker="❤️" title="{{ __('site.layout.sticker_love') }}">❤️</button>
              <button type="button" class="chat-sticker-btn" data-chat-sticker="😢" title="{{ __('site.layout.sticker_sad') }}">😢</button>
              <button type="button" class="chat-sticker-btn" data-chat-sticker="🙏" title="{{ __('site.layout.sticker_thanks') }}">🙏</button>
              <button type="button" class="chat-sticker-btn" data-chat-sticker="💯" title="{{ __('site.layout.sticker_score') }}">💯</button>
            </div>
            @if($isChatDonor)
            <div class="chat-sticker-panel" id="chat-sticker-panel">
              <button type="button" class="chat-sticker-toggle" id="chat-sticker-toggle" title="{{ __('site.layout.sticker_toggle') }}">
                <i class="fa-regular fa-face-smile"></i>
              </button>
              <div class="chat-sticker-popup" id="chat-sticker-popup" hidden>
                <div class="sticker-popup-tabs">
                  <button type="button" class="sticker-tab" data-tab="feelings">😊</button>
                  <button type="button" class="sticker-tab" data-tab="hands">👍</button>
                  <button type="button" class="sticker-tab" data-tab="nature">🔥</button>
                  <button type="button" class="sticker-tab" data-tab="food">🍕</button>
                  <button type="button" class="sticker-tab" data-tab="objects">💡</button>
                  <button type="button" class="sticker-tab" data-tab="school">📚</button>
                </div>
                <div class="sticker-popup-content">
                  <div class="sticker-grid" data-category="feelings">
                    <button type="button" class="sticker-item" data-sticker="😊">😊</button>
                    <button type="button" class="sticker-item" data-sticker="😂">😂</button>
                    <button type="button" class="sticker-item" data-sticker="🥺">🥺</button>
                    <button type="button" class="sticker-item" data-sticker="😍">😍</button>
                    <button type="button" class="sticker-item" data-sticker="🤔">🤔</button>
                    <button type="button" class="sticker-item" data-sticker="😎">😎</button>
                    <button type="button" class="sticker-item" data-sticker="🤩">🤩</button>
                    <button type="button" class="sticker-item" data-sticker="😴">😴</button>
                    <button type="button" class="sticker-item" data-sticker="🤗">🤗</button>
                    <button type="button" class="sticker-item" data-sticker="😇">😇</button>
                    <button type="button" class="sticker-item" data-sticker="🥳">🥳</button>
                    <button type="button" class="sticker-item" data-sticker="😏">😏</button>
                    <button type="button" class="sticker-item" data-sticker="😢">😢</button>
                    <button type="button" class="sticker-item" data-sticker="😡">😡</button>
                    <button type="button" class="sticker-item" data-sticker="🤯">🤯</button>
                    <button type="button" class="sticker-item" data-sticker="🫡">🫡</button>
                    <button type="button" class="sticker-item" data-sticker="😈">😈</button>
                    <button type="button" class="sticker-item" data-sticker="🤠">🤠</button>
                  </div>
                  <div class="sticker-grid" data-category="hands">
                    <button type="button" class="sticker-item" data-sticker="👍">👍</button>
                    <button type="button" class="sticker-item" data-sticker="👏">👏</button>
                    <button type="button" class="sticker-item" data-sticker="👋">👋</button>
                    <button type="button" class="sticker-item" data-sticker="✌️">✌️</button>
                    <button type="button" class="sticker-item" data-sticker="🤝">🤝</button>
                    <button type="button" class="sticker-item" data-sticker="💪">💪</button>
                    <button type="button" class="sticker-item" data-sticker="🙏">🙏</button>
                    <button type="button" class="sticker-item" data-sticker="👌">👌</button>
                    <button type="button" class="sticker-item" data-sticker="✊">✊</button>
                    <button type="button" class="sticker-item" data-sticker="🤟">🤟</button>
                    <button type="button" class="sticker-item" data-sticker="👆">👆</button>
                    <button type="button" class="sticker-item" data-sticker="🫶">🫶</button>
                  </div>
                  <div class="sticker-grid" data-category="nature">
                    <button type="button" class="sticker-item" data-sticker="🔥">🔥</button>
                    <button type="button" class="sticker-item" data-sticker="💎">💎</button>
                    <button type="button" class="sticker-item" data-sticker="🚀">🚀</button>
                    <button type="button" class="sticker-item" data-sticker="🌟">🌟</button>
                    <button type="button" class="sticker-item" data-sticker="⚡">⚡</button>
                    <button type="button" class="sticker-item" data-sticker="💫">💫</button>
                    <button type="button" class="sticker-item" data-sticker="🎉">🎉</button>
                    <button type="button" class="sticker-item" data-sticker="🎊">🎊</button>
                    <button type="button" class="sticker-item" data-sticker="💝">💝</button>
                    <button type="button" class="sticker-item" data-sticker="🏆">🏆</button>
                    <button type="button" class="sticker-item" data-sticker="❤️">❤️</button>
                    <button type="button" class="sticker-item" data-sticker="🧡">🧡</button>
                    <button type="button" class="sticker-item" data-sticker="🌈">🌈</button>
                    <button type="button" class="sticker-item" data-sticker="☀️">☀️</button>
                    <button type="button" class="sticker-item" data-sticker="🌙">🌙</button>
                    <button type="button" class="sticker-item" data-sticker="🍀">🍀</button>
                    <button type="button" class="sticker-item" data-sticker="🌸">🌸</button>
                    <button type="button" class="sticker-item" data-sticker="🌊">🌊</button>
                  </div>
                  <div class="sticker-grid" data-category="food">
                    <button type="button" class="sticker-item" data-sticker="🍕">🍕</button>
                    <button type="button" class="sticker-item" data-sticker="🍔">🍔</button>
                    <button type="button" class="sticker-item" data-sticker="🍟">🍟</button>
                    <button type="button" class="sticker-item" data-sticker="🌮">🌮</button>
                    <button type="button" class="sticker-item" data-sticker="🍦">🍦</button>
                    <button type="button" class="sticker-item" data-sticker="🎂">🎂</button>
                    <button type="button" class="sticker-item" data-sticker="☕">☕</button>
                    <button type="button" class="sticker-item" data-sticker="🧃">🧃</button>
                    <button type="button" class="sticker-item" data-sticker="🍰">🍰</button>
                    <button type="button" class="sticker-item" data-sticker="🍩">🍩</button>
                    <button type="button" class="sticker-item" data-sticker="🍪">🍪</button>
                    <button type="button" class="sticker-item" data-sticker="🍫">🍫</button>
                    <button type="button" class="sticker-item" data-sticker="🍭">🍭</button>
                    <button type="button" class="sticker-item" data-sticker="🧁">🧁</button>
                    <button type="button" class="sticker-item" data-sticker="🍉">🍉</button>
                    <button type="button" class="sticker-item" data-sticker="🍎">🍎</button>
                    <button type="button" class="sticker-item" data-sticker="🥑">🥑</button>
                    <button type="button" class="sticker-item" data-sticker="🌶️">🌶️</button>
                  </div>
                  <div class="sticker-grid" data-category="objects">
                    <button type="button" class="sticker-item" data-sticker="💡">💡</button>
                    <button type="button" class="sticker-item" data-sticker="📚">📚</button>
                    <button type="button" class="sticker-item" data-sticker="✏️">✏️</button>
                    <button type="button" class="sticker-item" data-sticker="🎯">🎯</button>
                    <button type="button" class="sticker-item" data-sticker="🎮">🎮</button>
                    <button type="button" class="sticker-item" data-sticker="🎵">🎵</button>
                    <button type="button" class="sticker-item" data-sticker="📱">📱</button>
                    <button type="button" class="sticker-item" data-sticker="💻">💻</button>
                    <button type="button" class="sticker-item" data-sticker="🎬">🎬</button>
                    <button type="button" class="sticker-item" data-sticker="📸">📸</button>
                    <button type="button" class="sticker-item" data-sticker="🎨">🎨</button>
                    <button type="button" class="sticker-item" data-sticker="🎪">🎪</button>
                    <button type="button" class="sticker-item" data-sticker="🔮">🔮</button>
                    <button type="button" class="sticker-item" data-sticker="🧲">🧲</button>
                    <button type="button" class="sticker-item" data-sticker="🎸">🎸</button>
                    <button type="button" class="sticker-item" data-sticker="🪘">🪘</button>
                    <button type="button" class="sticker-item" data-sticker="🎲">🎲</button>
                    <button type="button" class="sticker-item" data-sticker="🪄">🪄</button>
                  </div>
                  <div class="sticker-grid" data-category="school">
                    <button type="button" class="sticker-item" data-sticker="📚">📚</button>
                    <button type="button" class="sticker-item" data-sticker="✏️">✏️</button>
                    <button type="button" class="sticker-item" data-sticker="🎒">🎒</button>
                    <button type="button" class="sticker-item" data-sticker="🏫">🏫</button>
                    <button type="button" class="sticker-item" data-sticker="👨‍🏫">👨‍🏫</button>
                    <button type="button" class="sticker-item" data-sticker="📝">📝</button>
                    <button type="button" class="sticker-item" data-sticker="📖">📖</button>
                    <button type="button" class="sticker-item" data-sticker="🔬">🔬</button>
                    <button type="button" class="sticker-item" data-sticker="🧮">🧮</button>
                    <button type="button" class="sticker-item" data-sticker="📐">📐</button>
                    <button type="button" class="sticker-item" data-sticker="🏅">🏅</button>
                    <button type="button" class="sticker-item" data-sticker="🎓">🎓</button>
                    <button type="button" class="sticker-item" data-sticker="🧪">🧪</button>
                    <button type="button" class="sticker-item" data-sticker="🗺️">🗺️</button>
                    <button type="button" class="sticker-item" data-sticker="🗓️">🗓️</button>
                    <button type="button" class="sticker-item" data-sticker="🏆">🏆</button>
                    <button type="button" class="sticker-item" data-sticker="🖊️">🖊️</button>
                    <button type="button" class="sticker-item" data-sticker="🖍️">🖍️</button>
                  </div>
                </div>
              </div>
            </div>
            @endif
            <input type="text" id="chat-input" class="chat-input" placeholder="{{ __('public.layout.write_message') }}" maxlength="1000" autocomplete="off" />
            <button type="submit" class="chat-send-btn" id="chat-send-btn" aria-label="{{ __('public.layout.send') }}">
              <i class="fa-solid fa-paper-plane"></i>
            </button>
          </form>
          <div id="chat-user-blocked-bar" class="chat-user-blocked-bar" @if(!$chatUserBlocked) hidden @endif>
            <div class="chat-blocked-inline-content">
              <div class="chat-blocked-lock-badge">
                <i class="fa-solid fa-lock"></i>
              </div>
              <div class="chat-blocked-info">
                <div class="chat-blocked-top-row">
                  <span class="chat-blocked-label">{{ __('site.layout.chat_blocked') }}</span>
                  @if($chatAuthUser && $chatAuthUser->blocked_reason)
                    <span class="chat-blocked-dot">•</span>
                    <span class="chat-blocked-reason" title="{{ $chatAuthUser->blocked_reason }}">{{ \Illuminate\Support\Str::limit($chatAuthUser->blocked_reason, 22) }}</span>
                  @endif
                </div>
                <div class="chat-blocked-timer-row">
                  <div class="chat-blocked-timer-digits" id="chat-blocked-timer-digits">
                    <i class="fa-solid fa-clock-rotate-left chat-timer-icon"></i>
                    <span class="timer-unit-group" id="chat-timer-d-wrap"><strong class="timer-num" id="chat-timer-d">00</strong><small class="timer-lbl">k</small><span class="timer-sep">:</span></span>
                    <span class="timer-unit-group"><strong class="timer-num" id="chat-timer-h">00</strong><small class="timer-lbl">s</small><span class="timer-sep">:</span></span>
                    <span class="timer-unit-group"><strong class="timer-num" id="chat-timer-m">00</strong><small class="timer-lbl">d</small><span class="timer-sep">:</span></span>
                    <span class="timer-unit-group"><strong class="timer-num timer-num--sec" id="chat-timer-s">00</strong><small class="timer-lbl">son</small></span>
                  </div>
                  <div class="chat-blocked-permanent" id="chat-blocked-permanent" hidden>
                    <i class="fa-solid fa-infinity"></i>
                    <span>{{ __('site.layout.chat_permanent') }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
          </div>
        </div>
      </div>
      <span id="user-preview-config" hidden
        data-user-preview-base="{{ url('chat/user') }}"
        data-csrf="{{ csrf_token() }}"
        data-current-user-id="{{ auth()->id() }}"
      ></span>
      @endunless
    @endauth
    @unless($isExamSessionRoute)
    <button
      id="scroll-top"
      class="scroll-top"
      type="button"
      aria-label="{{ __('public.layout.to_top') }}"
    >
      <i class="fa-solid fa-chevron-up"></i>
    </button>
    @endunless
    @include('components.confirm-modal')
    <div id="global-modal-root"></div>
    <span id="global-search-config" hidden data-search-url="{{ route('search') }}"></span>
    <div id="global-search-modal" class="global-search-modal" hidden>
      <div class="bomba-mesh"></div>
      <div class="global-search-shell" role="dialog" aria-modal="true" aria-labelledby="global-search-label">
        <label id="global-search-label" for="global-search-input" class="global-search-label">{{ __('public.layout.global_search_label') }}</label>
        <div class="global-search-input-wrap">
          <i class="fa-solid fa-magnifying-glass" style="cursor: pointer" aria-hidden="true"></i>
          <input
            id="global-search-input"
            type="search"
            autocomplete="off"
            placeholder="{{ __('public.layout.global_search_placeholder') }}"
            maxlength="120"
          >
        </div>
        <div id="global-search-results" class="global-search-results">
          <div class="global-search-empty">
            <div class="global-search-empty-icon">
              <i class="fa-solid fa-magnifying-glass"></i>
            </div>
            <p class="global-search-empty-text">{{ __('public.layout.global_search_empty') }}</p>
            <div class="global-search-hints">
              <span class="global-search-hint-tag"><i class="fa-solid fa-newspaper"></i> {{ __('public.layout.nav.posts') }}</span>
              <span class="global-search-hint-tag"><i class="fa-solid fa-chalkboard-user"></i> {{ __('public.layout.nav.teachers') }}</span>
              <span class="global-search-hint-tag"><i class="fa-solid fa-book-open"></i> {{ __('public.layout.nav.courses') }}</span>
              <span class="global-search-hint-tag"><i class="fa-solid fa-file-lines"></i> {{ __('public.layout.menu.exams') }}</span>
            </div>
          </div>
        </div>
      </div>
    </div>
    @auth
      @unless($isExamSessionRoute)
      <dialog id="chat-user-preview-dialog" class="chat-user-preview-dialog" aria-labelledby="chat-user-preview-name">
        <div class="chat-user-preview-shell">
          <button type="button" class="chat-user-preview-close" id="chat-user-preview-close" aria-label="{{ __('public.layout.close') }}">
            <i class="fa-solid fa-xmark"></i>
          </button>
          <div class="chat-user-preview-body">
            <p class="chat-user-preview-loading" id="chat-user-preview-loading">{{ __('public.layout.loading') }}</p>
            <div class="chat-user-preview-content" id="chat-user-preview-content" hidden>
              <div class="chat-user-preview-avatar" id="chat-user-preview-avatar"></div>
              <h3 class="chat-user-preview-name" id="chat-user-preview-name"></h3>
              <p class="chat-user-preview-role" id="chat-user-preview-role"></p>
              <ul class="chat-user-preview-details" id="chat-user-preview-details"></ul>
              <div class="chat-user-preview-extra" id="chat-user-preview-extra"></div>
              <div class="chat-user-preview-admin-actions" id="chat-user-preview-admin-actions" hidden></div>
              <div class="chat-user-preview-contact" id="chat-user-preview-contact" hidden></div>
            </div>
          </div>
        </div>
      </dialog>
      @endunless
    @endauth
    @if(turnstile_enabled())
    <div
      id="comment-turnstile-host"
      class="cf-turnstile comment-turnstile-host"
      data-sitekey="{{ turnstile_site_key() }}"
      data-size="invisible"
      aria-hidden="true"
    ></div>
    @endif
    <div id="toast-container" class="toast-container" aria-live="polite" aria-atomic="true"></div>
    @auth
      @unless($isExamSessionRoute)
      {{-- Ovoz tugmasi JS orqali shu konteynerga qo‘yiladi (global chat + AI bilan bir ustunda) --}}
      <div id="prime-audio-slot" class="prime-audio-slot"></div>
      @endunless
    @endauth
<script src="{{ app_public_asset('temp/js/confirm-modal.js') }}?v={{ app_asset_version('temp/js/confirm-modal.js') }}"></script>
	    <script src="{{ app_public_asset('temp/js/public-layout.js') }}?v={{ app_asset_version('temp/js/public-layout.js') }}&cb=11"></script>
	    <script src="{{ app_public_asset('temp/js/fast-nav.js') }}?v={{ app_asset_version('temp/js/fast-nav.js') }}" defer></script>
      <script src="{{ app_public_asset('temp/js/site-refresh.js') }}?v={{ app_asset_version('temp/js/site-refresh.js') }}"></script>
	    <script>
      (function() {
        /**
         * PRIME ANIMATION ENGINE v3.0 (Pro Max Ultra)
         * - Letter-by-letter split text
         * - Scroll progress bar tracking
         * - Staggered grid/list entry
         * - Universal intersection reveals
         */
        const primeEngine = {
          initProgressBar() {
            const bar = document.getElementById('prime-scroll-bar');
            if (!bar) return;
            let scheduled = false;
            const updateBar = () => {
              scheduled = false;
              const h = document.documentElement;
              const st = h.scrollTop || document.body.scrollTop;
              const sh = h.scrollHeight || document.body.scrollHeight;
              const maxScroll = Math.max(0, sh - h.clientHeight);
              bar.style.transform = 'scaleX(' + (maxScroll ? Math.min(1, Math.max(0, st / maxScroll)) : 0) + ')';
            };
            const scheduleBar = () => {
              if (!scheduled) {
                scheduled = true;
                requestAnimationFrame(updateBar);
              }
            };
            window.addEventListener('scroll', scheduleBar, { passive: true });
            window.addEventListener('resize', scheduleBar);
            updateBar();
          },
          splitText(target) {
            if (target.dataset.animated === 'true') return;
            target.dataset.animated = 'true';
            // H1/H2 (yoki ularning ichidagi js-split-text) uchun harfma-harf animatsiyani o‘chirib,
            // oddiy ko‘rinish qoldiramiz. Bu "son sanashga o‘xshash" effektni yo‘q qiladi.
            const headingHost = target.closest('h1, h2');
            if (headingHost) {
              target.classList.add('active');
              return;
            }
            const processNode = (node, state) => {
              if (node.nodeType === 3) {
                const fragment = document.createDocumentFragment();
                const words = node.textContent.split(/(\s+)/);
                words.forEach((word) => {
                  if (word.trim() === '') {
                    fragment.appendChild(document.createTextNode(word));
                    return;
                  }
                  const wordSpan = document.createElement('span');
                  wordSpan.className = 'anim-word';
                  wordSpan.style.cssText = 'display:inline-block; white-space:nowrap; vertical-align:top;';
                  [...word].forEach((char) => {
                    const letter = document.createElement('span');
                    letter.textContent = char;
                    letter.className = 'letter';
                    const lift = 88;
                    /* Klassik: barcha harflar yuqoridan pastga (eski Prime split-text) */
                    letter.style.transform = `translate3d(0, ${-lift}px, 0)`;
                    wordSpan.appendChild(letter);
                    setTimeout(() => letter.classList.add('active'), 100 + state.delay);
                    state.delay += 25;
                  });
                  fragment.appendChild(wordSpan);
                });
                node.parentNode.replaceChild(fragment, node);
              } else if (node.nodeType === 1) {
                Array.from(node.childNodes).forEach(child => processNode(child, state));
              }
            };
            const state = { delay: 0 };
            Array.from(target.childNodes).forEach(c => processNode(c, state));
            /* Brauzer/setTimeout xatolari uchun: ba’zi harflar .active olmasa ham matn ko‘rinsin */
            const safetyMs = 100 + state.delay + 400;
            window.setTimeout(() => {
              target.querySelectorAll('.letter:not(.active)').forEach((el) => el.classList.add('active'));
            }, safetyMs);
          },
          stagger(target) {
            if (target.dataset.animated === 'true') return;
            target.dataset.animated = 'true';
            const children = target.children;
            const delayStep = 100;
            Array.from(children).forEach((child, i) => {
              setTimeout(() => {
                child.style.opacity = '1';
                child.style.transform = 'translateY(0)';
              }, i * delayStep);
            });
            target.classList.add('active');
          },
          reveal(target) {
            target.classList.add('active');
          }
        };
        const initAllAnimations = () => {
          // Delay initialization by 350ms to allow browser scroll restoration to finish
          window.setTimeout(() => {
            primeEngine.initProgressBar();
            const activatePrimeEl = (el, staggerIdx = 0) => {
              const delay = staggerIdx * 100;
              window.setTimeout(() => {
                if (el.classList.contains('js-split-text')) primeEngine.splitText(el);
                else if (el.classList.contains('prime-stagger')) primeEngine.stagger(el);
                else if (el.classList.contains('prime-reveal')) primeEngine.reveal(el);
              }, delay);
            };
            const observer = new IntersectionObserver((entries) => {
              entries.forEach(entry => {
                if (entry.isIntersecting) {
                  // No stagger needed for normal scroll reveals
                  activatePrimeEl(entry.target, 0);
                  observer.unobserve(entry.target);
                }
              });
            }, { threshold: 0, rootMargin: '120px 0px 120px 0px' });
            const nodes = document.querySelectorAll('.js-split-text, .prime-stagger, .prime-reveal');
            nodes.forEach(el => observer.observe(el));
            /* Birinchi ekrandagi bloklar uchun: staggered yuklanish */
            requestAnimationFrame(() => {
              requestAnimationFrame(() => {
                const vh = window.innerHeight || document.documentElement.clientHeight;
                let inViewCount = 0;
                nodes.forEach((el) => {
                  const r = el.getBoundingClientRect();
                  if (r.bottom > 0 && r.top < vh) {
                    activatePrimeEl(el, inViewCount);
                    observer.unobserve(el);
                    inViewCount++;
                  }
                });
              });
            });
          }, 350);
        };
        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', initAllAnimations);
        } else {
          initAllAnimations();
        }
        /* Expose to window for AJAX pages */
        window.initPrimeAnimations = initAllAnimations;
      })();
    </script>
    @unless(request()->routeIs('exam.session'))
    <script src="{{ app_public_asset('temp/js/site-boot-loader.js') }}?v={{ app_asset_version('temp/js/site-boot-loader.js') }}"></script>
    <script>
      (function() {
        var loader = document.getElementById('site-boot-loader');
        if (!loader) return;
        var isDonorUser = document.body.getAttribute('data-donor-theme') !== '';
        var slowTimer = null;

        function resetSlowState() {
          if (slowTimer) {
            clearTimeout(slowTimer);
            slowTimer = null;
          }
          var hint = document.getElementById('site-boot-loader-hint');
          var actions = document.getElementById('site-boot-loader-actions');
          if (hint) hint.innerText = @json(__('public.layout.boot_loading'));
          if (actions) actions.style.display = 'none';
        }

        function hideFullScreenLoader() {
          resetSlowState();
          loader.classList.add('site-boot-loader--done');
          document.body.classList.remove('site-boot-loading');
          loader.setAttribute('aria-busy', 'false');
          if (window.hideSiteBootLoader) {
            window.hideSiteBootLoader();
          }
        }

        function showFullScreenLoader() {
          if (isDonorUser) return;
          resetSlowState();
          loader.classList.remove('site-boot-loader--done');
          document.body.classList.add('site-boot-loading');
          loader.setAttribute('aria-busy', 'true');
          if (!loader.parentNode) {
            document.body.appendChild(loader);
          }

          // 7 soniyadan keyin agar sahifa hali yuklanmagan bo'lsa:
          // yangilash va bosh sahifaga o'tish tugmalarini ko'rsatish
          slowTimer = setTimeout(function() {
            var hint = document.getElementById('site-boot-loader-hint');
            var actions = document.getElementById('site-boot-loader-actions');
            if (hint) hint.innerText = "Yuklanish odatdagidan sekinroq kechmoqda...";
            if (actions) actions.style.display = 'flex';
          }, 7000);
        }

        window.showFullScreenLoader = showFullScreenLoader;
        window.hideFullScreenLoader = hideFullScreenLoader;

        // Hide loader when navigating via browser Back/Forward (BFCache)
        window.addEventListener('pageshow', function() {
          hideFullScreenLoader();
        });
        window.addEventListener('popstate', function() {
          hideFullScreenLoader();
        });

        document.addEventListener('click', function(e) {
          var link = e.target.closest('a[href]');
          if (!link) return;
          var href = link.getAttribute('href');
          if (!href) return;
          if (
            link.target === '_blank' ||
            link.hasAttribute('download') ||
            link.hasAttribute('data-confirm') ||
            link.hasAttribute('data-no-loader') ||
            href.startsWith('#') ||
            href.startsWith('javascript:') ||
            href.startsWith('mailto:') ||
            href.startsWith('tel:') ||
            href.match(/\.(pdf|csv|xlsx|xls|doc|docx|zip|rar|png|jpg|jpeg|gif|svg)$/i) ||
            (href.startsWith('http') && !href.startsWith(window.location.origin))
          ) return;
          try {
            var url = new URL(href, window.location.href);
            if (url.pathname === window.location.pathname && url.search === window.location.search) return;
          } catch(err) { return; }
          showFullScreenLoader();
        });
        document.addEventListener('submit', function(e) {
          var form = e.target;
          if (!form || form.method === 'dialog') return;
          // AJAX formalarni o'tkazib yuborish
          if (
            form.classList.contains('js-like-form') ||
            form.classList.contains('js-bookmark-form') ||
            form.classList.contains('js-comment-form') ||
            form.classList.contains('chat-input-wrap') ||
            form.id === 'chat-form' ||
            form.id === 'ai-chat-form' ||
            form.id === 'contact-form' ||
            form.getAttribute('data-ajax') ||
            form.getAttribute('data-no-loader')
          ) return;
          showFullScreenLoader();
        });
      })();
    </script>
    @endunless
    @auth
    @unless(request()->routeIs('exam.session'))
    @php
      $aiChatEnabled = \App\Models\SiteSetting::get('ai_chat_enabled', '1') === '1';
      $aiChatDisabledMsg = trim((string) \App\Models\SiteSetting::get('ai_chat_disabled_message', '')) ?: __('public.layout.ai_disabled_default');
    @endphp
      @php
        $aiAuthUser = auth()->user();
        $aiUserBlocked = (bool) ($aiAuthUser && $aiAuthUser->isCurrentlyBlocked());
        $aiBlockedUntilTs = ($aiUserBlocked && $aiAuthUser->blocked_until) ? $aiAuthUser->blocked_until->timestamp : 0;
      @endphp
    <div
      id="ai-widget"
      class="ai-widget"
      data-ai-url="{{ route('ai.chat') }}"
      data-ai-status-url="{{ route('ai.chat.status') }}"
      data-ai-feedback-url="{{ route('ai.chat.feedback') }}"
      data-csrf="{{ csrf_token() }}"
      data-ai-enabled="{{ $aiChatEnabled ? '1' : '0' }}"
      data-ai-disabled-message="{{ e($aiChatDisabledMsg) }}"
      data-user-blocked="{{ $aiUserBlocked ? '1' : '0' }}"
      data-blocked-until-ts="{{ $aiBlockedUntilTs }}"
      data-blocked-reason="{{ e($aiAuthUser?->blocked_reason ?? '') }}"
    >
      <button type="button" class="ai-bubble prime-3d-target" id="ai-bubble" aria-label="{{ __('public.layout.ai_assistant') }}" title="{{ __('public.layout.ai_assistant') }}">
        <i class="fa-solid fa-brain ai-icon-fa"></i>
      </button>
      <div class="chat-panel ai-panel" id="ai-panel">
        <div class="chat-panel-header">
          <div class="chat-panel-title">
            <i class="fa-solid fa-brain ai-icon-fa-panel"></i>
            <span>{{ __('public.layout.ai_assistant_brand') }}</span>
          </div>
          <div class="chat-panel-actions">
            <button type="button" class="chat-panel-btn" id="ai-close-btn" aria-label="{{ __('public.layout.close') }}">
              <i class="fa-solid fa-xmark"></i>
            </button>
          </div>
        </div>
        <div id="ai-disabled-panel" class="ai-disabled-panel chat-disabled-panel" @if($aiChatEnabled) hidden @endif>
          <div class="chat-disabled-panel-icon" aria-hidden="true"><i class="fa-solid fa-lock"></i></div>
          <p id="ai-disabled-panel-text" class="chat-disabled-panel-text"></p>
        </div>
        <div id="ai-panel-main" class="ai-panel-main" @if(!$aiChatEnabled) hidden @endif>
        <div class="chat-panel-intro">
          <div class="chat-panel-kicker">
            <span class="chat-panel-live-dot chat-panel-live-dot--ai" aria-hidden="true"></span>
            <span>{{ __('public.layout.ai_assistant') }}</span>
          </div>
          @if(__('public.layout.ai_greeting'))
          <p class="chat-panel-subtitle">{{ __('public.layout.ai_greeting') }}</p>
          @endif
        </div>
        <div class="chat-messages ai-messages" id="ai-messages" aria-live="polite">
          <div class="chat-msg is-ai reveal">
            <div class="chat-msg-content">{{ __('public.layout.ai_first_message') }}</div>
          </div>
        </div>
        <div class="chat-compose-status ai-status" id="ai-compose-status" hidden>
          <span class="chat-compose-status-icon ai-typing-indicator">
             <i class="fa-solid fa-circle-notch fa-spin"></i>
          </span>
          <span class="chat-compose-status-text">{{ __('public.layout.thinking') }}</span>
        </div>
        <div class="ai-quick-actions" id="ai-quick-actions" style="display:flex; flex-wrap:wrap; gap:8px; padding:0 12px 10px;" @if($aiUserBlocked) hidden @endif>
          @if(auth()->check() && auth()->user()->is_parent)
            <button type="button" class="ai-action-btn" data-msg="{{ __('cabinet.ai_chips.msg_link') }}" style="white-space:nowrap; padding:6px 12px; border-radius:20px; border:1px solid var(--border); background:var(--bg); color:var(--text); font-size:12px; cursor:pointer">👨‍👩‍👧 {{ __('cabinet.ai_chips.link') }}</button>
            <button type="button" class="ai-action-btn" data-msg="{{ __('cabinet.ai_chips.msg_results') }}" style="white-space:nowrap; padding:6px 12px; border-radius:20px; border:1px solid var(--border); background:var(--bg); color:var(--text); font-size:12px; cursor:pointer">📊 {{ __('cabinet.ai_chips.results') }}</button>
            <button type="button" class="ai-action-btn" data-msg="{{ __('cabinet.ai_chips.msg_limit') }}" style="white-space:nowrap; padding:6px 12px; border-radius:20px; border:1px solid var(--border); background:var(--bg); color:var(--text); font-size:12px; cursor:pointer">💳 {{ __('cabinet.ai_chips.limit') }}</button>
          @else
            <button type="button" class="ai-action-btn" data-msg="{{ __('cabinet.ai_chips.msg_courses') }}" style="white-space:nowrap; padding:6px 12px; border-radius:20px; border:1px solid var(--border); background:var(--bg); color:var(--text); font-size:12px; cursor:pointer">{{ __('public.layout.quick_courses') }}</button>
            <button type="button" class="ai-action-btn" data-msg="{{ __('cabinet.ai_chips.msg_results_query') }}" style="white-space:nowrap; padding:6px 12px; border-radius:20px; border:1px solid var(--border); background:var(--bg); color:var(--text); font-size:12px; cursor:pointer">{{ __('public.layout.quick_results') }}</button>
            <button type="button" class="ai-action-btn" data-msg="{{ __('cabinet.ai_chips.msg_contact') }}" style="white-space:nowrap; padding:6px 12px; border-radius:20px; border:1px solid var(--border); background:var(--bg); color:var(--text); font-size:12px; cursor:pointer">{{ __('public.layout.quick_contact') }}</button>
          @endif
        </div>
        <form class="chat-input-wrap" id="ai-chat-form" @if($aiUserBlocked) hidden @endif>
          <textarea
            class="chat-textarea"
            id="ai-textarea"
            placeholder="{{ __('public.layout.question_input') }}"
            rows="1"
            maxlength="5000"
            style="resize:none; padding:10px; border-radius:12px; font-family:inherit"
          ></textarea>
          <button type="submit" class="chat-send-btn" id="ai-send-btn" aria-label="{{ __('public.layout.send') }}">
            <i class="fa-solid fa-paper-plane"></i>
          </button>
        </form>
        <div id="ai-user-blocked-bar" class="chat-user-blocked-bar ai-user-blocked-bar" @if(!$aiUserBlocked) hidden @endif>
          <div class="chat-blocked-inline-content">
            <div class="chat-blocked-lock-badge">
              <i class="fa-solid fa-lock"></i>
            </div>
            <div class="chat-blocked-info">
              <div class="chat-blocked-top-row">
                <span class="chat-blocked-label">{{ __('site.layout.ai_blocked') }}</span>
                @if($aiAuthUser && $aiAuthUser->blocked_reason)
                  <span class="chat-blocked-dot">•</span>
                  <span class="chat-blocked-reason" title="{{ $aiAuthUser->blocked_reason }}">{{ \Illuminate\Support\Str::limit($aiAuthUser->blocked_reason, 22) }}</span>
                @endif
              </div>
              <div class="chat-blocked-timer-row">
                <div class="chat-blocked-timer-digits" id="ai-blocked-timer-digits">
                  <i class="fa-solid fa-clock-rotate-left chat-timer-icon"></i>
                  <span class="timer-unit-group" id="ai-timer-d-wrap"><strong class="timer-num" id="ai-timer-d">00</strong><small class="timer-lbl">k</small><span class="timer-sep">:</span></span>
                  <span class="timer-unit-group"><strong class="timer-num" id="ai-timer-h">00</strong><small class="timer-lbl">s</small><span class="timer-sep">:</span></span>
                  <span class="timer-unit-group"><strong class="timer-num" id="ai-timer-m">00</strong><small class="timer-lbl">d</small><span class="timer-sep">:</span></span>
                  <span class="timer-unit-group"><strong class="timer-num timer-num--sec" id="ai-timer-s">00</strong><small class="timer-lbl">son</small></span>
                </div>
                <div class="chat-blocked-permanent" id="ai-blocked-permanent" hidden>
                  <i class="fa-solid fa-infinity"></i>
                  <span>{{ __('site.layout.ai_no_deadline') }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        </div>
      </div>
    </div>
    @endunless
    @unless(request()->routeIs('exam.session'))
    @php
      $aiText = [
        'feedback_question' => __('public.layout.ai_feedback_question'),
        'feedback_useful' => __('public.layout.ai_feedback_useful'),
        'feedback_not_useful' => __('public.layout.ai_feedback_not_useful'),
        'feedback_preset_unclear' => __('public.layout.ai_feedback_preset_unclear'),
        'feedback_preset_wrong_direction' => __('public.layout.ai_feedback_preset_wrong_direction'),
        'feedback_preset_not_enough_info' => __('public.layout.ai_feedback_preset_not_enough_info'),
        'feedback_reason_placeholder' => __('public.layout.ai_feedback_reason_placeholder'),
        'feedback_send' => __('public.layout.send'),
        'feedback_send_without_reason' => __('public.layout.ai_feedback_send_without_reason'),
        'thinking' => __('public.layout.thinking'),
        'ai_disabled_default' => __('public.layout.ai_disabled_default'),
      ];
    @endphp
    <script>
      (function() {
        console.log('AI Script Initialized');
        var widget = document.getElementById('ai-widget');
        if (!widget) { console.log('AI Widget not found'); return; }
        var aiText = @json($aiText);
        var bubble = document.getElementById('ai-bubble');
        var panel = document.getElementById('ai-panel');
        var closeBtn = document.getElementById('ai-close-btn');
        var messagesEl = document.getElementById('ai-messages');
        var form = document.getElementById('ai-chat-form');
        var input = document.getElementById('ai-textarea');
        var sendBtn = document.getElementById('ai-send-btn');
        var statusWrap = document.getElementById('ai-compose-status');
        var statusText = statusWrap ? statusWrap.querySelector('.chat-compose-status-text') : null;
        var aiUrl = widget.getAttribute('data-ai-url');
        var aiStatusUrl = widget.getAttribute('data-ai-status-url');
        var aiFeedbackUrl = widget.getAttribute('data-ai-feedback-url');
        var csrfToken = widget.getAttribute('data-csrf');
        var headerToggle = document.getElementById('ai-header-toggle');
        var isSending = false;
        var aiDisabledPanel = document.getElementById('ai-disabled-panel');
        var aiPanelMain = document.getElementById('ai-panel-main');
        var aiDisabledText = document.getElementById('ai-disabled-panel-text');
        var aiEnabled = widget.getAttribute('data-ai-enabled') !== '0';
        var isAiUserBlocked = widget.getAttribute('data-user-blocked') === '1';
        var aiBlockedUntilTs = parseInt(widget.getAttribute('data-blocked-until-ts') || '0', 10);
        var aiUserBlockedBar = document.getElementById('ai-user-blocked-bar');
        var aiQuickActions = document.getElementById('ai-quick-actions');
        var aiBlockCountdownTimer = null;
        var prefersReducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function updateAiBlockCountdownUI(targetTs) {
          var dEl = document.getElementById('ai-timer-d');
          var dWrap = document.getElementById('ai-timer-d-wrap');
          var dSep = document.getElementById('ai-timer-d-sep');
          var hEl = document.getElementById('ai-timer-h');
          var mEl = document.getElementById('ai-timer-m');
          var sEl = document.getElementById('ai-timer-s');
          var digitsBox = document.getElementById('ai-blocked-timer-digits');
          var permBox = document.getElementById('ai-blocked-permanent');

          if (!targetTs || targetTs <= 0) {
            if (digitsBox) digitsBox.hidden = true;
            if (permBox) permBox.hidden = false;
            return true;
          }

          if (permBox) permBox.hidden = true;
          if (digitsBox) digitsBox.hidden = false;

          var nowTs = Math.floor(Date.now() / 1000);
          var diff = targetTs - nowTs;

          if (diff <= 0) {
            if (dEl) dEl.textContent = '00';
            if (hEl) hEl.textContent = '00';
            if (mEl) mEl.textContent = '00';
            if (sEl) sEl.textContent = '00';
            return false;
          }

          var days = Math.floor(diff / 86400);
          var hours = Math.floor((diff % 86400) / 3600);
          var minutes = Math.floor((diff % 3600) / 60);
          var seconds = Math.floor(diff % 60);

          if (dWrap) {
            if (days > 0) {
              dWrap.style.display = 'inline-flex';
              if (dEl) dEl.textContent = String(days).padStart(2, '0');
            } else {
              dWrap.style.display = 'none';
            }
          }

          if (hEl) hEl.textContent = String(hours).padStart(2, '0');
          if (mEl) mEl.textContent = String(minutes).padStart(2, '0');
          if (sEl) sEl.textContent = String(seconds).padStart(2, '0');

          return true;
        }

        function startAiBlockCountdown(targetTs) {
          if (aiBlockCountdownTimer) {
            clearInterval(aiBlockCountdownTimer);
            aiBlockCountdownTimer = null;
          }

          var active = updateAiBlockCountdownUI(targetTs);
          if (!active && targetTs > 0) {
            setAiUserBlockedState(false, 0);
            return;
          }

          if (targetTs > 0) {
            aiBlockCountdownTimer = setInterval(function() {
              var running = updateAiBlockCountdownUI(targetTs);
              if (!running) {
                clearInterval(aiBlockCountdownTimer);
                aiBlockCountdownTimer = null;
                setAiUserBlockedState(false, 0);
              }
            }, 1000);
          }
        }

        function setAiUserBlockedState(blocked, targetTs) {
          isAiUserBlocked = !!blocked;
          aiBlockedUntilTs = parseInt(targetTs || '0', 10);
          widget.setAttribute('data-user-blocked', isAiUserBlocked ? '1' : '0');
          widget.setAttribute('data-blocked-until-ts', String(aiBlockedUntilTs));

          if (aiUserBlockedBar) {
            aiUserBlockedBar.hidden = !isAiUserBlocked;
          }
          if (form) {
            form.hidden = isAiUserBlocked || !aiEnabled;
          }
          if (aiQuickActions) {
            aiQuickActions.hidden = isAiUserBlocked;
          }

          if (isAiUserBlocked) {
            startAiBlockCountdown(aiBlockedUntilTs);
          } else if (aiBlockCountdownTimer) {
            clearInterval(aiBlockCountdownTimer);
            aiBlockCountdownTimer = null;
          }
        }

        if (isAiUserBlocked) {
          setAiUserBlockedState(true, aiBlockedUntilTs);
        }

        /* PRIME AI Typewriter v2.0 — all keyframes live in style.css, nothing to inject */
        function setAiEnabledState(enabled, message) {
          aiEnabled = !!enabled;
          widget.setAttribute('data-ai-enabled', aiEnabled ? '1' : '0');
          if (message && aiDisabledText) {
            aiDisabledText.textContent = message;
          }
          if (aiDisabledPanel && aiPanelMain) {
            aiPanelMain.hidden = !aiEnabled;
            aiDisabledPanel.hidden = aiEnabled;
          }
          if (form) {
            form.hidden = !aiEnabled || isAiUserBlocked;
          }
          if (aiQuickActions) {
            aiQuickActions.hidden = !aiEnabled || isAiUserBlocked;
          }
        }
        function refreshAiAvailability() {
          if (!aiStatusUrl) {
            return Promise.resolve(aiEnabled);
          }
          return fetch(aiStatusUrl, {
            headers: { 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            credentials: 'same-origin',
          })
            .then(function (res) {
              if (!res.ok) return null;
              return res.json();
            })
            .then(function (data) {
              if (!data) return aiEnabled;
              if (data.user_blocked !== undefined) {
                setAiUserBlockedState(data.user_blocked, data.blocked_until_ts);
              }
              setAiEnabledState(!!data.enabled, data.disabled_message || data.error || widget.getAttribute('data-ai-disabled-message'));
              return aiEnabled;
            })
            .catch(function () {
              return aiEnabled;
            });
        }
        function syncAiDockState() {
          document.body.classList.toggle('ai-panel-open', panel.classList.contains('is-open'));
        }
        function showAiComposeStatus(text) {
          if (!statusWrap) return;
          if (statusText) {
            /* PRIME v2: Show animated bounce-dot thinking indicator */
            statusText.innerHTML = '<span class="ai-thinking-dots" aria-label="' + (text || aiText.thinking) + '"><span></span><span></span><span></span></span>';
          }
          statusWrap.style.display = 'flex';
          statusWrap.removeAttribute('hidden');
        }
        function resetAiComposeState() {
          isSending = false;
          if (sendBtn) {
            sendBtn.disabled = false;
            sendBtn.removeAttribute('aria-busy');
            sendBtn.style.pointerEvents = 'auto';
          }
          if (input) {
            input.disabled = false;
            input.removeAttribute('aria-busy');
          }
          if (actionBtns && actionBtns.forEach) {
            actionBtns.forEach(function (b) {
              b.disabled = false;
              b.style.opacity = '1';
              b.style.cursor = 'pointer';
            });
          }
          if (statusWrap) {
            statusWrap.style.display = 'none';
            statusWrap.setAttribute('hidden', '');
          }
          if (statusText) {
            statusText.innerHTML = ''; /* clear animated dots on reset */
          }
        }
        function closePanel() {
          if (!isSending) {
            resetAiComposeState();
          }
          panel.classList.remove('is-open');
          widget.classList.remove('is-open');
          syncAiDockState();
        }
        function openPanel() {
          if (typeof window.primeCloseGlobalChatPanel === 'function') {
            window.primeCloseGlobalChatPanel();
          }
          panel.classList.add('is-open');
          widget.classList.add('is-open');
          syncAiDockState();
          if (!aiEnabled && aiDisabledPanel && aiPanelMain) {
            setAiEnabledState(false, widget.getAttribute('data-ai-disabled-message') || aiText.ai_disabled_default);
            refreshAiAvailability().then(function (enabled) {
              if (!enabled) return;
              if (!isSending) {
                resetAiComposeState();
                input.focus();
              }
            });
            if (window.playPrimeSuccess) window.playPrimeSuccess();
            return;
          }
          setAiEnabledState(true);
          if (!isSending) {
            resetAiComposeState();
          }
          if (window.playPrimeSuccess) window.playPrimeSuccess();
          if (!isSending) {
            input.focus();
          }
        }
        window.primeCloseAiPanel = function() {
          if (panel.classList.contains('is-open')) closePanel();
        };
        function togglePanel(e) {
          e.preventDefault();
          e.stopPropagation();
          if (panel.classList.contains('is-open')) {
            closePanel();
          } else {
            openPanel();
          }
        }
        bubble.addEventListener('click', togglePanel);
        if (headerToggle) headerToggle.addEventListener('click', togglePanel);
        document.addEventListener('click', function (e) {
          if (panel.classList.contains('is-open') && !panel.contains(e.target) && !bubble.contains(e.target)) {
            closePanel();
          }
        });
        closeBtn.addEventListener('click', function(e) {
          e.preventDefault();
          closePanel();
        });
        function scrollToBottom(immediate) {
          if (!messagesEl) return;
          if (immediate) {
            messagesEl.scrollTop = messagesEl.scrollHeight;
            return;
          }
          messagesEl.scrollTo({ top: messagesEl.scrollHeight, behavior: 'smooth' });
        }
        function escapeAiHtml(value) {
          return String(value || '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
        }
        function formatPlainMessageHtml(text) {
          return escapeAiHtml(text).replace(/\n/g, '<br>');
        }
        function formatAiMessageHtml(text) {
          /* Toq bo'laklar — ``` ichidagi dastur kodi, bo'sh joylari saqlanadi */
          return escapeAiHtml(text).replace(/\r\n?/g, '\n').split(/```[^\n`]*\n([\s\S]*?)(?:```|$)/).map(function (part, i) {
            if (i % 2 === 0) return part.trim() ? formatAiProseHtml(part) : '';
            return '<pre style="margin:8px 0;padding:10px;border-radius:8px;background:rgba(148,163,184,.16);font-size:12px;line-height:1.5;white-space:pre-wrap;overflow-wrap:anywhere;"><code>' + part.replace(/\n$/, '') + '</code></pre>';
          }).join('');
        }
        function formatAiProseHtml(safe) {
          safe = safe.replace(/\*\*(.+?)\*\*/g, '<strong style="color:inherit;font-weight:700;">$1</strong>');
          safe = safe.replace(/\[(.+?)\]\((https?:\/\/[^\s)]+)\)/g, '<a href="$2" class="ai-response-link" target="_blank" rel="noopener noreferrer">$1</a>');
          var lines = safe.split('\n');
          var html = '';
          var listItems = [];
          function flushList() {
            if (!listItems.length) return;
            html += '<ul style="margin:8px 0 10px 18px;padding:0;">' + listItems.join('') + '</ul>';
            listItems = [];
          }
          lines.forEach(function (rawLine) {
            var line = rawLine.trim();
            if (!line) {
              flushList();
              html += '<div style="height:8px;"></div>';
              return;
            }
            if (/^(-|•)\s+/.test(line)) {
              listItems.push('<li style="margin:0 0 6px 0;">' + line.replace(/^(-|•)\s+/, '') + '</li>');
              return;
            }
            flushList();
            html += '<div style="margin:0 0 6px 0;line-height:1.6;color:inherit;">' + line + '</div>';
          });
          flushList();
          return html;
        }
        function sendAiMessage(message) {
          if (!message || isSending || !aiEnabled) return;
          input.value = message;
          form.dispatchEvent(new Event('submit'));
        }
        function buildActionNode(action) {
          if (!action || !action.label) return null;
          var commonStyle = 'display:inline-flex;align-items:center;gap:6px;padding:6px 12px;border-radius:999px;border:1px solid rgba(148,163,184,.35);background:rgba(15,23,42,.04);color:inherit;font-size:12px;text-decoration:none;cursor:pointer;';
          if (action.type === 'link' && action.url) {
            var link = document.createElement('a');
            link.href = action.url;
            link.textContent = action.label;
            link.style.cssText = commonStyle;
            return link;
          }
          if (action.type === 'reply' && action.message) {
            var btn = document.createElement('button');
            btn.type = 'button';
            btn.textContent = action.label;
            btn.style.cssText = commonStyle;
            btn.addEventListener('click', function () {
              sendAiMessage(action.message);
            });
            return btn;
          }
          return null;
        }
        function submitAiFeedback(interactionId, helpful, holder, reason) {
          if (!interactionId || !aiFeedbackUrl || !holder) return;
          var payload = { interaction_id: interactionId, helpful: helpful };
          if (typeof reason === 'string' && reason.trim()) {
            payload.reason = reason.trim();
          }
          fetch(aiFeedbackUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify(payload)
          })
          .then(function (res) {
            return res.json();
          })
          .then(function (data) {
            holder.innerHTML = '<small style="opacity:.8;">' + escapeAiHtml((data && data.message) || {{ Illuminate\Support\Js::from(__('site.layout.ai_thanks')) }}) + '</small>';
          })
          .catch(function () {
            holder.innerHTML = '<small style="opacity:.8;">' + {{ Illuminate\Support\Js::from(__('site.layout.ai_feedback_failed')) }} + '</small>';
          });
        }
        function renderUnhelpfulFeedbackPrompt(interactionId, holder) {
          if (!interactionId || !holder) return;
          holder.innerHTML = '';
          holder.style.cssText = 'display:flex;flex-direction:column;align-items:stretch;gap:8px;margin-top:10px;padding:10px;border-radius:14px;background:rgba(248,113,113,.08);border:1px solid rgba(248,113,113,.22);';
          var title = document.createElement('small');
          title.textContent = 'Nima noto\'g\'ri edi?';
          title.style.cssText = 'color:var(--text);opacity:.88;font-weight:600;';
          holder.appendChild(title);
          var presetsWrap = document.createElement('div');
          presetsWrap.style.cssText = 'display:flex;flex-wrap:wrap;gap:6px;';
          [aiText.feedback_preset_unclear, aiText.feedback_preset_wrong_direction, aiText.feedback_preset_not_enough_info].forEach(function (preset) {
            var presetBtn = document.createElement('button');
            presetBtn.type = 'button';
            presetBtn.textContent = preset;
            presetBtn.style.cssText = 'display:inline-flex;align-items:center;justify-content:center;padding:6px 10px;border-radius:999px;border:1px solid rgba(248,113,113,.35);background:rgba(248,113,113,.12);color:var(--text);font-size:12px;cursor:pointer;';
            presetBtn.addEventListener('click', function () {
              textarea.value = preset;
              textarea.focus();
            });
            presetsWrap.appendChild(presetBtn);
          });
          holder.appendChild(presetsWrap);
          var textarea = document.createElement('textarea');
          textarea.rows = 2;
          textarea.maxLength = 500;
          textarea.placeholder = aiText.feedback_reason_placeholder;
          textarea.style.cssText = 'width:100%;resize:none;padding:8px 10px;border-radius:12px;border:1px solid rgba(148,163,184,.25);background:var(--bg);color:var(--text);font:inherit;';
          holder.appendChild(textarea);
          var actionsWrap = document.createElement('div');
          actionsWrap.style.cssText = 'display:flex;gap:8px;flex-wrap:wrap;';
          var sendBtn = document.createElement('button');
          sendBtn.type = 'button';
          sendBtn.textContent = aiText.feedback_send;
          sendBtn.style.cssText = 'display:inline-flex;align-items:center;justify-content:center;padding:7px 12px;border-radius:999px;border:1px solid rgba(248,113,113,.55);background:rgba(248,113,113,.18);color:var(--text);font-size:12px;font-weight:600;cursor:pointer;';
          sendBtn.addEventListener('click', function () {
            submitAiFeedback(interactionId, false, holder, textarea.value);
          });
          actionsWrap.appendChild(sendBtn);
          var skipBtn = document.createElement('button');
          skipBtn.type = 'button';
          skipBtn.textContent = aiText.feedback_send_without_reason;
          skipBtn.style.cssText = 'display:inline-flex;align-items:center;justify-content:center;padding:7px 12px;border-radius:999px;border:1px solid rgba(148,163,184,.35);background:rgba(148,163,184,.10);color:var(--text);font-size:12px;cursor:pointer;';
          skipBtn.addEventListener('click', function () {
            submitAiFeedback(interactionId, false, holder, '');
          });
          actionsWrap.appendChild(skipBtn);
          holder.appendChild(actionsWrap);
        }
        function buildMessageElement(isAi) {
          var el = document.createElement('div');
          el.className = 'chat-msg ' + (isAi ? 'is-ai' : 'is-user');
          var aiSvgAvatar = '<svg viewBox="0 0 32 32" width="100%" height="100%" fill="none" xmlns="http://www.w3.org/2000/svg"><defs><linearGradient id="aiBrA" x1="4" y1="4" x2="28" y2="28"><stop offset="0%" stop-color="#38bdf8"/><stop offset="100%" stop-color="#a855f7"/></linearGradient></defs><circle cx="16" cy="16" r="14" fill="url(#aiBrA)" opacity="0.2"/><circle cx="16" cy="16" r="14" stroke="url(#aiBrA)" stroke-width="1.5" fill="none"/><circle cx="11" cy="12" r="2.5" fill="#38bdf8"/><circle cx="21" cy="12" r="2.5" fill="#a855f7"/><circle cx="16" cy="20" r="2.5" fill="#6366f1"/><line x1="11" y1="12" x2="21" y2="12" stroke="#38bdf8" stroke-width="0.8" opacity="0.5"/><line x1="11" y1="12" x2="16" y2="20" stroke="#6366f1" stroke-width="0.8" opacity="0.5"/><line x1="21" y1="12" x2="16" y2="20" stroke="#a855f7" stroke-width="0.8" opacity="0.5"/></svg>';
          var avatarHtml = isAi ? '<div class="ai-avatar">' + aiSvgAvatar + '</div>' : '<div class="ai-avatar"><i class="fa-solid fa-user-circle"></i></div>';
          el.innerHTML = avatarHtml + '<div class="chat-msg-content"></div>';
          messagesEl.appendChild(el);
          void el.offsetWidth;
          el.classList.add('reveal');
          el.style.opacity = '1';
          el.style.transform = 'translateY(0)';
          scrollToBottom();
          return el;
        }
        function attachAiMeta(contentEl, meta) {
          if (!contentEl || !meta) return;
          if (Array.isArray(meta.actions) && meta.actions.length) {
            var actionsWrap = document.createElement('div');
            actionsWrap.style.cssText = 'display:flex;flex-wrap:wrap;gap:8px;margin-top:10px;';
            meta.actions.forEach(function (action) {
              var node = buildActionNode(action);
              if (node) actionsWrap.appendChild(node);
            });
            if (actionsWrap.childNodes.length) {
              contentEl.appendChild(actionsWrap);
            }
          }
          if (meta.feedbackEnabled && meta.interactionId) {
            var feedbackWrap = document.createElement('div');
            feedbackWrap.style.cssText = 'display:flex;align-items:center;gap:8px;margin-top:10px;flex-wrap:wrap;padding:8px 10px;border-radius:14px;background:rgba(148,163,184,.10);border:1px solid rgba(148,163,184,.18);';
            var label = document.createElement('small');
            label.textContent = aiText.feedback_question;
            label.style.cssText = 'color:var(--text);opacity:.82;';
            feedbackWrap.appendChild(label);
            var feedbackBtnBaseStyle = 'display:inline-flex;align-items:center;justify-content:center;padding:7px 12px;border-radius:999px;color:var(--text);font-size:12px;font-weight:600;line-height:1;cursor:pointer;backdrop-filter:blur(10px);transition:transform .18s ease, box-shadow .18s ease, background .18s ease;';
            var yesBtn = document.createElement('button');
            yesBtn.type = 'button';
            yesBtn.textContent = aiText.feedback_useful;
            yesBtn.style.cssText = feedbackBtnBaseStyle + 'border:1px solid rgba(16,185,129,.55);background:rgba(16,185,129,.18);box-shadow:inset 0 1px 0 rgba(255,255,255,.08);';
            yesBtn.addEventListener('click', function () {
              submitAiFeedback(meta.interactionId, true, feedbackWrap);
            });
            feedbackWrap.appendChild(yesBtn);
            var noBtn = document.createElement('button');
            noBtn.type = 'button';
            noBtn.textContent = aiText.feedback_not_useful;
            noBtn.style.cssText = feedbackBtnBaseStyle + 'border:1px solid rgba(248,113,113,.55);background:rgba(248,113,113,.18);box-shadow:inset 0 1px 0 rgba(255,255,255,.08);';
            noBtn.addEventListener('click', function () {
              renderUnhelpfulFeedbackPrompt(meta.interactionId, feedbackWrap);
            });
            feedbackWrap.appendChild(noBtn);
            contentEl.appendChild(feedbackWrap);
          }
          scrollToBottom();
        }
        /**
         * PRIME AI TYPEWRITER v2.0 — "Holographic Spring" Engine
         *
         * Skill 1 — Physics-based per-character spring-pop reveal:
         *   Each character is wrapped in a .ai-msg-char span with a
         *   staggered animation-delay. The keyframe (aiCharSpring in CSS)
         *   shoots the char up from below with blur, overshoots (scale 1.08),
         *   then settles — simulating a spring/bounce physics feel.
         *   For long texts (>400 chars) we switch to word-level wave mode
         *   (aiWordWave) for performance — each word lands as a wave.
         *
         * Skill 2 — Holographic gradient cursor:
         *   A thin vertical bar (.ai-holo-cursor) with a cycling linear-gradient
         *   (purple → indigo → blue → emerald) that animates background-position
         *   AND box-shadow color simultaneously — creating a living holographic
         *   glow effect. Blinks independently via a second animation layer.
         *   On completion the cursor fades out and a shimmer sweep (.ai-msg-done)
         *   runs across the finished bubble once.
         */
        function animateAiMessage(contentEl, text, meta) {
          if (!contentEl) return Promise.resolve();
          var fullText = String(text || '');
          /* Reduced motion, empty, very long or with code → instant render */
          if (!fullText.trim() || prefersReducedMotion || fullText.length > 1200 || fullText.indexOf('```') !== -1) {
            contentEl.innerHTML = formatAiMessageHtml(fullText);
            attachAiMeta(contentEl, meta);
            /* Javob boshidan o'qilsin */
            messagesEl.scrollTop += contentEl.getBoundingClientRect().top - messagesEl.getBoundingClientRect().top - 12;
            return Promise.resolve();
          }
          /* Tune speed based on length */
          var isLong = fullText.length > 400;
          /* charDelay: ms between revealing each character/word */
          var charDelay = fullText.length > 1200 ? 14
                        : fullText.length > 700  ? 18
                        : fullText.length > 300  ? 22
                        : 28;
          /* --- BUILD HOLOGRAPHIC CURSOR --- */
          var cursor = document.createElement('span');
          cursor.className = 'ai-holo-cursor';
          cursor.setAttribute('aria-hidden', 'true');
          /* Helper: append cursor after current content */
          function appendCursor() {
            if (cursor.parentNode) cursor.parentNode.removeChild(cursor);
            contentEl.appendChild(cursor);
          }
          return new Promise(function (resolve) {
            if (isLong) {
              /* =========================================
                 WORD-WAVE MODE (long text)
                 Each word gets .ai-msg-word with staggered
                 animation-delay for a cascading wave effect.
                 ========================================= */
              var words = fullText.split(/(\s+)/);
              var wordIndex = 0;
              var accDelay = 0;
              function revealNextWord() {
                if (wordIndex >= words.length) {
                  /* Done — remove cursor, shimmer, attach meta */
                  if (cursor.parentNode) cursor.parentNode.removeChild(cursor);
                  contentEl.innerHTML = formatAiMessageHtml(fullText);
                  var msgBubble = contentEl.closest('.chat-msg');
                  if (msgBubble) msgBubble.classList.add('ai-msg-done');
                  attachAiMeta(contentEl, meta);
                  scrollToBottom();
                  resolve();
                  return;
                }
                var chunk = words[wordIndex];
                wordIndex++;
                /* Whitespace chunks: invisible spans, no animation */
                if (!chunk.trim()) {
                  /* Append as text node so spaces render correctly */
                  var space = document.createElement('span');
                  space.className = 'ai-msg-char--space';
                  space.textContent = chunk;
                  contentEl.appendChild(space);
                  appendCursor();
                  scrollToBottom(true);
                  revealNextWord();
                  return;
                }
                var wordSpan = document.createElement('span');
                wordSpan.className = 'ai-msg-word';
                wordSpan.style.animationDelay = '0ms'; /* immediate — delay is setTimeout-driven */
                /* Render word with bold/formatting preserved */
                wordSpan.innerHTML = formatAiMessageHtml(chunk);
                contentEl.appendChild(wordSpan);
                appendCursor();
                scrollToBottom(true);
                /* Pause with punctuation rhythm */
                var extra = 0;
                var lastChar = chunk[chunk.length - 1];
                if (/[.!?]/.test(lastChar))  extra = 90;
                else if (/[,:;]/.test(lastChar)) extra = 40;
                else if (chunk === '\n') extra = 60;
                window.setTimeout(revealNextWord, charDelay + extra);
              }
              revealNextWord();
            } else {
              /* =========================================
                 CHAR-SPRING MODE (short/medium text)
                 Each character gets .ai-msg-char with a
                 staggered delay creating a cascading spring
                 pop from bottom-blur to final position.
                 ========================================= */
              var chars = fullText.split('');
              var charIndex = 0;
              function revealNextChar() {
                if (charIndex >= chars.length) {
                  /* Done — rebuild with full formatter, add shimmer class */
                  if (cursor.parentNode) cursor.parentNode.removeChild(cursor);
                  contentEl.innerHTML = formatAiMessageHtml(fullText);
                  var msgBubble = contentEl.closest('.chat-msg');
                  if (msgBubble) msgBubble.classList.add('ai-msg-done');
                  attachAiMeta(contentEl, meta);
                  scrollToBottom();
                  resolve();
                  return;
                }
                var ch = chars[charIndex];
                charIndex++;
                if (ch === ' ' || ch === '\u00a0') {
                  var spaceSpan = document.createElement('span');
                  spaceSpan.className = 'ai-msg-char--space';
                  spaceSpan.textContent = ch;
                  contentEl.appendChild(spaceSpan);
                } else if (ch === '\n') {
                  contentEl.appendChild(document.createElement('br'));
                } else {
                  var charSpan = document.createElement('span');
                  charSpan.className = 'ai-msg-char';
                  charSpan.style.animationDelay = '0ms';
                  charSpan.textContent = ch;
                  contentEl.appendChild(charSpan);
                }
                appendCursor();
                scrollToBottom(true);
                var extra = 0;
                if (ch === '\n')          extra = 70;
                else if (/[.!?]/.test(ch))  extra = 55;
                else if (/[,:;]/.test(ch))  extra = 25;
                window.setTimeout(revealNextChar, charDelay + extra);
              }
              revealNextChar();
            }
          });
        }
        function addMessage(text, isAi, meta) {
          if (!text || !text.trim()) return Promise.resolve(null);
          var el = buildMessageElement(isAi);
          var contentEl = el.querySelector('.chat-msg-content');
          if (!contentEl) {
            return Promise.resolve(el);
          }
          if (!isAi) {
            contentEl.innerHTML = formatPlainMessageHtml(text);
            scrollToBottom();
            return Promise.resolve(el);
          }
          return animateAiMessage(contentEl, text, meta).then(function () {
            return el;
          });
        }
        form.addEventListener('submit', function (e) {
          e.preventDefault();
          if (!aiEnabled) return;
          var txt = input.value.trim();
          if (!txt || isSending) return;
          console.log('Sending message:', txt);
          isSending = true;
          addMessage(txt, false);
          input.value = '';
          sendBtn.disabled = true;
          sendBtn.setAttribute('aria-busy', 'true');
          sendBtn.style.pointerEvents = 'none';
          input.disabled = true;
          input.setAttribute('aria-busy', 'true');
          if (actionBtns && actionBtns.forEach) {
            actionBtns.forEach(function (b) {
              b.disabled = true;
              b.style.opacity = '0.5';
              b.style.cursor = 'not-allowed';
            });
          }
          showAiComposeStatus(aiText.thinking);
          scrollToBottom();
          fetch(aiUrl, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrfToken },
            body: JSON.stringify({ message: txt })
          })
          .then(function(res) {
            return res.json().then(function(data) {
              return { ok: res.ok, status: res.status, data: data };
            });
          })
          .then(function(payload) {
            var data = payload.data;
            if (payload.status === 403 && (data && (data.error === 'Account blocked' || data.user_blocked))) {
              setAiUserBlockedState(true, (data && data.blocked_until_ts) || aiBlockedUntilTs);
              resetAiComposeState();
              return;
            }
            if (data && data.disabled) {
              data.error = data.error || "Yordamchimiz hozircha mavjud emas. Birozdan so'ng qayta urinib ko'ring.";
              setAiEnabledState(false, data.error);
              showAiComposeStatus('Yozmoqda...');
              return addMessage(data.error || "Yordamchimiz hozircha mavjud emas. Birozdan so'ng qayta urinib ko'ring.", true).then(function () {
                resetAiComposeState();
              });
            }
            if (!data || !data.success) {
              var backendError = (data && (data.error || data.message))
                || (data && data.errors && Object.values(data.errors)[0] && Object.values(data.errors)[0][0])
                || "Kechirasiz, javob tayyorlay olmadim. Iltimos, qayta yuboring.";
              showAiComposeStatus('Yozmoqda...');
              return addMessage(backendError, true, null).then(function () {
                resetAiComposeState();
                if (!input.value) input.value = txt; /* uzun savolni qayta yozdirmaymiz */
              });
            }
            if (data && data.success) {
              showAiComposeStatus('Yozmoqda...');
              return addMessage(data.text, true, {
                actions: data.actions || [],
                interactionId: data.interaction_id,
                feedbackEnabled: !!data.feedback_enabled
              }).then(function () {
                resetAiComposeState();
                if (window.playPrimeResultPass) window.playPrimeResultPass();
              });
            } else if (data && data.disabled) {
              data.error = data.error || "Yordamchimiz hozircha mavjud emas. Birozdan so'ng qayta urinib ko'ring.";
              setAiEnabledState(false, data.error);
              addMessage(data.error || 'Yordamchimiz hozircha mavjud emas. Birozdan so‘ng qayta urinib ko‘ring.', true);
            } else {
              var backendError = (data && (data.error || data.message))
                || (data && data.errors && Object.values(data.errors)[0] && Object.values(data.errors)[0][0])
                || "Kechirasiz, javob tayyorlay olmadim. Iltimos, qayta yuboring.";
              addMessage(backendError, true, null);
            }
          })
          .catch(function(err) {
            console.error('AI Fetch error:', err);
            resetAiComposeState();
            if (!input.value) input.value = txt;
            addMessage("Aloqa biroz uzildi. Iltimos, xabaringizni qayta yuboring.", true, null);
          });
        });
        input.addEventListener('keydown', function (e) {
          if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            form.dispatchEvent(new Event('submit'));
          }
        });
        // Quick Action Buttons Handler
        var actionBtns = document.querySelectorAll('.ai-action-btn');
        actionBtns.forEach(function(btn) {
          btn.addEventListener('click', function() {
             if (!aiEnabled || btn.disabled || isSending) return;
             var msg = this.getAttribute('data-msg');
             sendAiMessage(msg);
          });
        });
      })();
    </script>
    @endunless
    @endauth
    @if($gradeSelectionLocked)
      <section
        class="grade-lock-modal"
        role="dialog"
        aria-modal="true"
        aria-labelledby="grade-lock-title"
        aria-describedby="grade-lock-description"
        data-grade-lock
      >
        <div class="grade-lock-modal__veil" aria-hidden="true"></div>
        <div class="grade-lock-modal__aurora grade-lock-modal__aurora--one" aria-hidden="true"></div>
        <div class="grade-lock-modal__aurora grade-lock-modal__aurora--two" aria-hidden="true"></div>

        <div class="grade-lock-modal__panel">
          <div class="grade-lock-modal__crest" aria-hidden="true">
            <span></span>
          </div>

          <div class="grade-lock-modal__copy">
            <p class="grade-lock-modal__eyebrow">{{ __('public.grade_lock.eyebrow') }}</p>
            <h2 id="grade-lock-title">{{ __('public.grade_lock.title') }}</h2>
            <p id="grade-lock-description">
              {{ $authUser->grade_selection_reason ?: __('public.grade_lock.description_default') }}
            </p>
          </div>

          @if ($errors->any())
            <div class="grade-lock-modal__error" role="alert">
              <i class="fa-solid fa-circle-exclamation"></i>
              <span>{{ $errors->first() }}</span>
            </div>
          @endif

          <form action="{{ route('profile.grade-selection.update') }}" method="POST" class="grade-lock-modal__form" data-grade-lock-form data-no-loader>
            @csrf
            @method('PUT')

            <label for="locked-grade-select">{{ __('public.grade_lock.label_new_grade') }}</label>
            <div class="grade-lock-modal__select-shell">
              <select id="locked-grade-select" name="grade" required autofocus>
                <option value="">{{ __('public.grade_lock.select_placeholder') }}</option>
                @php
                  $fullGradesModal = full_school_grade_names();
                @endphp
                @foreach ($gradeSelectionGroups as $groupLabel => $options)
                  <optgroup label="{{ $groupLabel }}">
                    @foreach ($options as $value => $label)
                      @php
                        $isFull = in_array($value, $fullGradesModal, true);
                      @endphp
                      <option value="{{ $value }}"
                              @disabled($isFull)
                              @selected(old('grade') === $value)>
                        {{ $label }} {{ $isFull ? '🔒 (To\'liq)' : '' }}
                      </option>
                    @endforeach
                  </optgroup>
                @endforeach
              </select>
              <i class="fa-solid fa-chevron-down" aria-hidden="true"></i>
            </div>

            <div class="grade-lock-modal__actions">
              <button type="submit" class="grade-lock-modal__submit">
                <span>{{ __('site.layout.grade_lock_save') }}</span>
                <i class="fa-solid fa-arrow-right"></i>
              </button>
            </div>
          </form>

          <div class="grade-lock-modal__note">
            <i class="fa-solid fa-shield-halved"></i>
            <span>{{ __('site.layout.grade_lock_note') }}</span>
          </div>
        </div>
      </section>
    @endif
    @stack('page_scripts')
    @auth
    @endauth
    @if($gradeSelectionLocked)
      <script>
        (function () {
          var lock = document.querySelector('[data-grade-lock]');
          var select = document.getElementById('locked-grade-select');
          var form = document.querySelector('[data-grade-lock-form]');

          if (!lock || !select || !form) return;

          document.documentElement.classList.add('grade-lock-active');
          document.body.classList.add('grade-lock-active');

          window.setTimeout(function () {
            select.focus({ preventScroll: true });
          }, 120);

          document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
              event.preventDefault();
              event.stopPropagation();
              select.focus({ preventScroll: true });
            }
          }, true);

          lock.addEventListener('click', function (event) {
            if (event.target === lock || event.target.classList.contains('grade-lock-modal__veil')) {
              event.preventDefault();
              select.focus({ preventScroll: true });
            }
          });

          form.addEventListener('submit', function () {
            var button = form.querySelector('button[type="submit"]');
            if (button) {
              button.classList.add('is-loading');
            }
          });
        })();
      </script>
    @endif

    <!-- Exam session body lock tozalash — BFCache yoki navigatsiya ortidan qolgan inline style'larni olib tashlaydi -->
    <script>
      (function() {
        var b = document.body;
        if (b && (b.style.position === 'fixed' || b.style.top)) {
          var savedTop = parseInt(b.style.top || '0', 10) || 0;
          b.style.position = '';
          b.style.top = '';
          b.style.width = '';
          b.style.overflow = '';
          document.documentElement.style.overflow = '';
          if (savedTop !== 0) window.scrollTo(0, Math.abs(savedTop));
        }
      })();
    </script>

    {{-- DONOR PREMIUM CURSOR --}}
    @if(auth()->check() && auth()->user()->donorCursorAnimation() && (auth()->user()->donorCursorType() ?? 'off') !== 'off')
    <div id="d-cursor-dot"></div>
    <div id="d-cursor-ring"></div>
    <script>
    (function() {
      var cursorType = document.body.getAttribute('data-cursor-type') || 'orbit';
      var dot = document.getElementById('d-cursor-dot');
      var ring = document.getElementById('d-cursor-ring');
      if (!dot || !ring) return;

      var mouseX = 0, mouseY = 0;
      var dotX = 0, dotY = 0;
      var ringX = 0, ringY = 0;
      var isHovering = false;
      var isClicking = false;

      // ═══════════════════════════════════════════════════════════════════
      // CURSOR TYPES — Har biri butunlay farqli dizayn!
      // ═══════════════════════════════════════════════════════════════════
      var cursorStyles = {
        // 🔵 ORBIT — Markaziy nuqta + aylanuvchi neon halqa
        orbit: {
          dot: 'width: 8px; height: 8px; background: #00f5ff; border-radius: 50%; box-shadow: 0 0 8px #00f5ff, 0 0 16px #00f5ff, 0 0 24px #0891b2;',
          ring: 'width: 44px; height: 44px; border: 2.5px solid transparent; border-top-color: #00f5ff; border-right-color: #0891b2; border-radius: 50%; background: transparent; box-shadow: 0 0 12px rgba(0,245,255,0.3), inset 0 0 12px rgba(0,245,255,0.1); animation: cursorOrbitSpin 2s linear infinite;',
          hoverRing: 'width: 64px; height: 64px; border-top-color: #22d3ee; border-right-color: #06b6d4; border-bottom-color: #0891b2; box-shadow: 0 0 20px rgba(0,245,255,0.5), inset 0 0 16px rgba(0,245,255,0.15);'
        },
        // 💚 PULSE — Yurak urishi — katta-kichrayuvchi halqa
        pulse: {
          dot: 'width: 6px; height: 6px; background: #00ff88; border-radius: 50%; box-shadow: 0 0 6px #00ff88, 0 0 12px #00ff88;',
          ring: 'width: 24px; height: 24px; border: 2px solid rgba(0,255,136,0.8); border-radius: 50%; background: transparent; animation: cursorPulsePulse 1s ease-in-out infinite; box-shadow: 0 0 10px rgba(0,255,136,0.4);',
          hoverRing: 'width: 36px; height: 36px; border-color: #10b981; box-shadow: 0 0 16px rgba(16,185,129,0.6);'
        },
        // 🟣 GLASS — Shisha linza — kattaroq, blur effektli
        glass: {
          dot: 'width: 4px; height: 4px; background: rgba(168,85,247,0.9); border-radius: 50%; box-shadow: 0 0 4px rgba(168,85,247,0.8);',
          ring: 'width: 52px; height: 52px; border: 2px solid rgba(168,85,247,0.4); border-radius: 50%; background: radial-gradient(circle, rgba(168,85,247,0.08) 0%, transparent 70%); backdrop-filter: blur(6px); -webkit-backdrop-filter: blur(6px); box-shadow: 0 0 20px rgba(168,85,247,0.25), inset 0 0 20px rgba(168,85,247,0.08);',
          hoverRing: 'width: 72px; height: 72px; background: radial-gradient(circle, rgba(168,85,247,0.12) 0%, transparent 70%); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); box-shadow: 0 0 30px rgba(168,85,247,0.35);'
        },
        // ✨ TRAILING — Yulduzli iz — kichik nuqtalar ketma-ketligi
        trailing: {
          dot: 'width: 10px; height: 10px; background: radial-gradient(circle, #fbbf24 30%, #f59e0b 60%, transparent 100%); border-radius: 50%; box-shadow: 0 0 12px #fbbf24, 0 0 24px rgba(245,158,11,0.6);',
          ring: 'width: 8px; height: 8px; border: none; border-radius: 50%; background: radial-gradient(circle, rgba(251,191,36,0.6) 0%, transparent 70%); box-shadow: -12px 8px 0 2px rgba(251,191,36,0.3), -20px 4px 0 1px rgba(251,191,36,0.2), -28px 12px 0 0px rgba(251,191,36,0.1);',
          hoverRing: 'box-shadow: -12px 8px 0 4px rgba(251,191,36,0.5), -24px 4px 0 2px rgba(251,191,36,0.3), -36px 12px 0 1px rgba(251,191,36,0.15);'
        },
        // 🔺 ARROW — Strelka — aylanuvchi uchburchak
        arrow: {
          dot: 'width: 0; height: 0; background: transparent; border-left: 10px solid transparent; border-right: 10px solid transparent; border-bottom: 16px solid #ff3366; border-radius: 0; filter: drop-shadow(0 0 6px #ff3366) drop-shadow(0 0 12px rgba(255,51,102,0.5)); animation: cursorArrowRotate 3s linear infinite; transform-origin: center bottom;',
          ring: 'width: 32px; height: 32px; border: 1.5px dashed rgba(255,51,102,0.4); border-radius: 50%; background: transparent; animation: cursorOrbitSpin 4s linear infinite reverse;',
          hoverRing: 'width: 44px; height: 44px; border-color: rgba(255,51,102,0.7); box-shadow: 0 0 16px rgba(255,51,102,0.4);'
        },
        // 🌈 COLOR_SHIFT — Rainbow — doimiy rang o'zgarishi
        color_shifter: {
          dot: 'width: 12px; height: 12px; background: conic-gradient(from 0deg, #ff0000, #ff8800, #ffff00, #00ff00, #0088ff, #8800ff, #ff0000); border-radius: 50%; box-shadow: 0 0 8px rgba(255,255,255,0.5); animation: cursorColorSpin 2s linear infinite;',
          ring: 'width: 48px; height: 48px; border: 3px solid transparent; border-image: conic-gradient(from 0deg, #ff0000, #ff8800, #ffff00, #00ff00, #0088ff, #8800ff, #ff0000) 1; border-radius: 50%; animation: cursorColorSpin 3s linear infinite reverse; box-shadow: 0 0 16px rgba(255,255,255,0.2);',
          hoverRing: 'width: 64px; height: 64px; box-shadow: 0 0 24px rgba(255,255,255,0.3);'
        }
      };

      var style = cursorStyles[cursorType] || cursorStyles.orbit;
      dot.style.cssText = style.dot;
      ring.style.cssText = style.ring;

      var cursorFrame = 0;
      function scheduleCursor() {
        if (!cursorFrame && !document.hidden) cursorFrame = requestAnimationFrame(animate);
      }

      document.addEventListener('mousemove', function(e) {
        mouseX = e.clientX;
        mouseY = e.clientY;
        scheduleCursor();
      });

      document.addEventListener('mousedown', function() {
        isClicking = true;
        document.body.classList.add('cursor-clicking');
      });

      document.addEventListener('mouseup', function() {
        isClicking = false;
        document.body.classList.remove('cursor-clicking');
      });

      var hoverTargets = 'a, button, input, select, textarea, [role="button"], .btn, .nav-link, label';
      document.addEventListener('mouseover', function(e) {
        if (e.target.closest(hoverTargets)) {
          isHovering = true;
          document.body.classList.add('cursor-hovering');
          ring.style.cssText = style.ring + (style.hoverRing || '');
        }
      });

      document.addEventListener('mouseout', function(e) {
        if (e.target.closest(hoverTargets)) {
          isHovering = false;
          document.body.classList.remove('cursor-hovering');
          ring.style.cssText = style.ring;
        }
      });

      // Har bir kursor turiga xos harakat tezligi
      // dotCenter: true = nuqta halqaning markazida (orbit, pulse, color_shifter)
      var cursorConfig = {
        orbit:         { speed: 0.10, dotCenter: true },   // Nuqta halqada
        pulse:         { speed: 0.12, dotCenter: true },   // Nuqta halqada
        glass:         { speed: 0.08, dotCenter: false },  // Nuqta kichik, halqa katta
        trailing:      { speed: 0.06, dotCenter: false },  // Iz qoldirish
        arrow:         { speed: 0.12, dotCenter: false },  // Strelka
        color_shifter: { speed: 0.10, dotCenter: true }    // Nuqta halqada
      };
      var config = cursorConfig[cursorType] || cursorConfig.orbit;
      var followSpeed = config.speed;
      var dotFollowRing = config.dotCenter;

      function animate() {
        cursorFrame = 0;
        if (document.hidden) return;
        // Halqa harakati
        ringX += (mouseX - ringX) * followSpeed;
        ringY += (mouseY - ringY) * followSpeed;

        // Nuqta harakati — markazda yoki mustaqil
        if (dotFollowRing) {
          // Nuqta doimo halqaning markazida
          dotX = ringX;
          dotY = ringY;
        } else {
          // Nuqta mustaqil harakatlanadi (tezroq)
          dotX += (mouseX - dotX) * (followSpeed * 2.5);
          dotY += (mouseY - dotY) * (followSpeed * 2.5);
        }

        dot.style.left = dotX + 'px';
        dot.style.top = dotY + 'px';
        ring.style.left = ringX + 'px';
        ring.style.top = ringY + 'px';

        if (Math.abs(mouseX - ringX) > 0.2 || Math.abs(mouseY - ringY) > 0.2 ||
            Math.abs(mouseX - dotX) > 0.2 || Math.abs(mouseY - dotY) > 0.2) {
          scheduleCursor();
        }
      }

      document.addEventListener('visibilitychange', function() {
        if (document.hidden && cursorFrame) {
          cancelAnimationFrame(cursorFrame);
          cursorFrame = 0;
        } else if (!document.hidden) {
          scheduleCursor();
        }
      });
      scheduleCursor();
    })();
    </script>
    @endif

  </body>
</html>

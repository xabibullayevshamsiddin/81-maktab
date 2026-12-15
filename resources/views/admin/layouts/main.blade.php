<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="color-scheme" content="only dark" />
    <meta name="supported-color-schemes" content="only dark" />
    <meta name="darkreader-lock" />
    <meta name="theme-color" content="#f8fafc" />
    <script>
      (function () {
        var sync = function () {
          var isDark = document.documentElement.getAttribute('data-theme') === 'dark';
          var scheme = isDark ? 'only dark' : 'only light';
          document.documentElement.style.colorScheme = scheme;
          if (document.body) document.body.style.colorScheme = scheme;
          var m = document.querySelector('meta[name="color-scheme"]');
          if (m) m.setAttribute('content', scheme);
          var sm = document.querySelector('meta[name="supported-color-schemes"]');
          if (sm) sm.setAttribute('content', scheme);
        };
        sync();
        document.addEventListener('DOMContentLoaded', sync, { once: true });
      })();
    </script>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ app_public_asset('temp/img/favicon-32.png') }}?v={{ app_asset_version('temp/img/favicon-32.png') }}" />
    <link rel="icon" type="image/png" sizes="16x16" href="{{ app_public_asset('temp/img/favicon-16.png') }}?v={{ app_asset_version('temp/img/favicon-16.png') }}" />
    <link rel="apple-touch-icon" sizes="180x180" href="{{ app_public_asset('temp/img/favicon-180.png') }}?v={{ app_asset_version('temp/img/favicon-180.png') }}" />
    <title>@yield('title', isset($title) ? $title.' | Admin Panel' : 'Admin Panel')</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- ========== All CSS files linkup ========= -->
    <link rel="stylesheet" href="{{ app_public_asset('panel-assets/css/bootstrap.min.css') }}" />
    <link rel="stylesheet" href="{{ app_public_asset('panel-assets/css/lineicons.css') }}" />
	    <link rel="stylesheet" href="{{ app_public_asset('panel-assets/css/materialdesignicons.min.css') }}" />
	    <link rel="stylesheet" href="{{ app_public_asset('panel-assets/css/main.css') }}" />
      <link rel="stylesheet" href="{{ app_public_asset('temp/css/extracted-admin.css') }}?v={{ app_asset_version('temp/css/extracted-admin.css') }}" />
      <link rel="stylesheet" href="{{ app_public_asset('temp/css/confirm-modal.css') }}?v={{ app_asset_version('temp/css/confirm-modal.css') }}" />
      <link rel="stylesheet" href="{{ app_public_asset('temp/css/calendar-public.css') }}?v={{ app_asset_version('temp/css/calendar-public.css') }}" />
      <link rel="stylesheet" href="{{ app_public_asset('temp/css/light-mode-fixes.css') }}?v={{ app_asset_version('temp/css/light-mode-fixes.css') }}" />
      @stack('admin_styles')
  </head>
	  <body
      data-admin-success="{{ session('success') }}"
      data-admin-error="{{ session('error') }}"
      data-admin-toast-type="{{ session('toast_type') }}"
      data-admin-errors='@json(isset($errors) ? $errors->all() : [])'
    >
    <!-- ======== Preloader =========== -->
    <div id="preloader">
      <div class="spinner"></div>
    </div>
    <!-- ======== Preloader =========== -->

        <!-- ======== sidebar-nav start =========== -->
    <aside class="sidebar-nav-wrapper">
      @php
        $sidebarUser = auth()->user();
        $canManageContent = $sidebarUser->canManageContent();
        $canManageInbox = $sidebarUser->canManageInbox();
        $canManageEducation = $sidebarUser->canManageEducation();
        $canManageTeachers = $sidebarUser->canManageTeachers();
        $canManageSystem = $sidebarUser->canManageSystem();
        $adminAvatarUrl = $sidebarUser->avatar_url;
        $examsIndexActive = request()->routeIs('admin.exams.index')
            || request()->routeIs('admin.exams.create')
            || request()->routeIs('admin.exams.edit')
            || request()->routeIs('admin.exams.questions.*');

        $pendingRequestsTotal = 0;
        if ($canManageSystem) {
            $pendingCoursesCount = \App\Models\Course::where('status', \App\Models\Course::STATUS_PENDING_VERIFICATION)->count();
            $pendingCourseOpenCount = \App\Models\User::query()
                ->whereHas('roleRelation', fn ($r) => $r->where('name', \App\Models\User::ROLE_TEACHER))
                ->where('course_open_request_pending', true)
                ->where('course_open_approved', false)
                ->count();
            $pendingRequestsTotal = $pendingCoursesCount + $pendingCourseOpenCount;
        }

        $sidebarCriticalErrors = ($canManageSystem && \App\Models\SystemErrorLog::schemaReady())
            ? \App\Models\SystemErrorLog::query()->unresolved()->serverErrors()->count()
            : 0;

        $isContentGroupActive = request()->routeIs('posts.*')
            || request()->routeIs('categories.*')
            || request()->routeIs('calendar-events.*')
            || request()->routeIs('admin.guides.*')
            || request()->routeIs('admin.telegram-channel.*')
            || request()->routeIs('admin.comments.*')
            || request()->routeIs('admin.contact-messages.*')
            || request()->routeIs('admin.ai-reviews.*');

        $isEducationGroupActive = request()->routeIs('teachers.*')
            || request()->routeIs('admin.courses.*')
            || request()->routeIs('admin.course-enrollments.*')
            || $examsIndexActive
            || request()->routeIs('admin.exams.results*')
            || request()->routeIs('teacher.enrollments.*')
            || request()->routeIs('profile.exams.*');

        $isSystemGroupActive = request()->routeIs('admin.analytics.*')
            || request()->routeIs('user')
            || request()->routeIs('admin.school-classes.*')
            || request()->routeIs('admin.audit-logs.*')
            || request()->routeIs('admin.settings.*');

        $isDonationGroupActive = request()->routeIs('admin.donation-requests.*')
            || request()->routeIs('admin.donation-settings*')
            || request()->routeIs('admin.donors*');

        // Agar foydalanuvchi kichik rolda (masalan faqat 1 ta guruh ko'rinsa) uni ochiq qoldiramiz
        $visibleGroupCount = ($canManageContent || $canManageInbox ? 1 : 0)
            + ($canManageTeachers || $canManageEducation ? 1 : 0)
            + ($canManageSystem ? 1 : 0)
            + ($canManageSystem || $sidebarUser->isSuperAdmin() ? 1 : 0);
        $autoOpenSingle = $visibleGroupCount <= 1;
      @endphp

      <div class="navbar-logo">
        <a href="{{ route('dashboard') }}">
          <img src="{{ app_public_asset('temp/img/photo_2026-02-06_11-05-24-2.jpg') }}" alt="logo" />
          <span class="sidebar-brand-meta">
            <span class="sidebar-brand-title">81-IDUM Panel</span>
            <span class="sidebar-brand-role">{{ $sidebarUser->role_label }}</span>
          </span>
        </a>
      </div>
      <nav class="sidebar-nav">
        <ul>
          <li class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <a href="{{ route('dashboard') }}">
              <span class="icon"><i class="mdi mdi-view-dashboard-outline"></i></span>
              <span class="text">Dashboard</span>
            </a>
          </li>

          @if($canManageContent || $canManageInbox)
            <li class="sidebar-group {{ ($isContentGroupActive || $autoOpenSingle) ? 'is-open' : '' }}" data-sidebar-group="kontent">
              <button type="button" class="sidebar-group-toggle" aria-expanded="{{ ($isContentGroupActive || $autoOpenSingle) ? 'true' : 'false' }}">
                <span class="group-icon"><i class="mdi mdi-newspaper-variant-outline"></i></span>
                <span>Kontent</span>
                <i class="mdi mdi-chevron-down group-chevron"></i>
              </button>
              <ul class="sidebar-group-items">
                @if($canManageContent)
                  <li class="nav-item {{ request()->routeIs('posts.*') ? 'active' : '' }}">
                    <a href="{{ route('posts.index') }}">
                      <span class="icon"><i class="mdi mdi-newspaper-variant-outline"></i></span>
                      <span class="text">Yangiliklar</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                    <a href="{{ route('categories.index') }}">
                      <span class="icon"><i class="mdi mdi-shape-outline"></i></span>
                      <span class="text">Kategoriyalar</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('calendar-events.*') ? 'active' : '' }}">
                    <a href="{{ route('calendar-events.index') }}">
                      <span class="icon"><i class="mdi mdi-calendar-month-outline"></i></span>
                      <span class="text">Taqvim</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('admin.guides.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.guides.index') }}">
                      <span class="icon"><i class="mdi mdi-play-box-multiple-outline"></i></span>
                      <span class="text">Qo'llanmalar</span>
                    </a>
                  </li>

                  @if(auth()->user()?->isAdmin())
                    <li class="nav-item {{ request()->routeIs('admin.telegram-channel.*') ? 'active' : '' }}">
                      <a href="{{ route('admin.telegram-channel.index') }}">
                        <span class="icon"><i class="mdi mdi-send-circle-outline"></i></span>
                        <span class="text">Telegram kanal</span>
                      </a>
                    </li>
                  @endif
                @endif

                @if($canManageInbox)
                  <li class="nav-item {{ request()->routeIs('admin.comments.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.comments.index') }}">
                      <span class="icon"><i class="mdi mdi-comment-text-multiple-outline"></i></span>
                      <span class="text">Izohlar</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('admin.contact-messages.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.contact-messages.index') }}">
                      <span class="icon"><i class="mdi mdi-email-outline"></i></span>
                      <span class="text">Aloqa xabarlari</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('admin.ai-reviews.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.ai-reviews.index') }}">
                      <span class="icon"><i class="mdi mdi-robot-outline"></i></span>
                      <span class="text">AI Review</span>
                    </a>
                  </li>
                @endif
              </ul>
            </li>
          @endif

          @if($canManageTeachers || $canManageEducation)
            <li class="sidebar-group {{ ($isEducationGroupActive || $autoOpenSingle) ? 'is-open' : '' }}" data-sidebar-group="talim">
              <button type="button" class="sidebar-group-toggle" aria-expanded="{{ ($isEducationGroupActive || $autoOpenSingle) ? 'true' : 'false' }}">
                <span class="group-icon"><i class="mdi mdi-school-outline"></i></span>
                <span>Ta'lim</span>
                @if($pendingRequestsTotal > 0)
                  <span class="badge bg-danger group-badge">{{ $pendingRequestsTotal }}</span>
                @endif
                <i class="mdi mdi-chevron-down group-chevron"></i>
              </button>
              <ul class="sidebar-group-items">
                @if($canManageTeachers)
                  <li class="nav-item {{ request()->routeIs('teachers.*') ? 'active' : '' }}">
                    <a href="{{ route('teachers.index') }}">
                      <span class="icon"><i class="mdi mdi-school-outline"></i></span>
                      <span class="text">Ustozlar</span>
                    </a>
                  </li>
                @endif

                @if($sidebarUser->canManageSystem())
                  <li class="nav-item {{ request()->routeIs('admin.courses.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.courses.index') }}">
                      <span class="icon"><i class="mdi mdi-book-open-page-variant-outline"></i></span>
                      <span class="text">Kurslar</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('admin.courses.requests') ? 'active' : '' }}">
                    <a href="{{ route('admin.courses.requests') }}">
                      <span class="icon"><i class="mdi mdi-book-open-outline"></i></span>
                      <span class="text">Kurs so'rovlari</span>
                      @if($pendingRequestsTotal > 0)
                        <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.65rem;">{{ $pendingRequestsTotal }}</span>
                      @endif
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('admin.course-enrollments.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.course-enrollments.index') }}">
                      <span class="icon"><i class="mdi mdi-clipboard-text-outline"></i></span>
                      <span class="text">Kurs yozilishlari</span>
                    </a>
                  </li>

                  <li class="nav-item {{ $examsIndexActive ? 'active' : '' }}">
                    <a href="{{ route('admin.exams.index') }}">
                      <span class="icon"><i class="mdi mdi-file-document-edit-outline"></i></span>
                      <span class="text">Imtihonlar</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('admin.exams.results') ? 'active' : '' }}">
                    <a href="{{ route('admin.exams.results') }}">
                      <span class="icon"><i class="mdi mdi-chart-box-outline"></i></span>
                      <span class="text">Imtihon natijalari</span>
                    </a>
                  </li>
                @elseif($sidebarUser->hasRole('teacher'))
                  <li class="nav-item {{ request()->routeIs('teacher.enrollments.*') ? 'active' : '' }}">
                    <a href="{{ route('teacher.enrollments.index') }}">
                      <span class="icon"><i class="mdi mdi-clipboard-text-outline"></i></span>
                      <span class="text">Kurs arizalari</span>
                    </a>
                  </li>
                  <li class="nav-item {{ request()->routeIs('profile.exams.*') ? 'active' : '' }}">
                    <a href="{{ route('profile.exams.index') }}">
                      <span class="icon"><i class="mdi mdi-pen"></i></span>
                      <span class="text">Mening imtihonlarim</span>
                    </a>
                  </li>
                @endif
              </ul>
            </li>
          @endif

          @if($canManageSystem)
            <li class="sidebar-group {{ ($isSystemGroupActive || $autoOpenSingle) ? 'is-open' : '' }}" data-sidebar-group="tizim">
              <button type="button" class="sidebar-group-toggle" aria-expanded="{{ ($isSystemGroupActive || $autoOpenSingle) ? 'true' : 'false' }}">
                <span class="group-icon"><i class="mdi mdi-cog-outline"></i></span>
                <span>Tizim</span>
                @if($sidebarCriticalErrors > 0)
                  <span class="badge bg-danger group-badge">{{ $sidebarCriticalErrors }}</span>
                @endif
                <i class="mdi mdi-chevron-down group-chevron"></i>
              </button>
              <ul class="sidebar-group-items">
                <li class="nav-item {{ request()->routeIs('admin.analytics.*') ? 'active' : '' }}">
                  <a href="{{ route('admin.analytics.index') }}">
                    <span class="icon"><i class="mdi mdi-chart-box-outline"></i></span>
                    <span class="text">Analitika</span>
                    @if($sidebarCriticalErrors > 0)
                      <span class="badge rounded-pill bg-danger ms-auto" style="font-size: 0.65rem;">{{ $sidebarCriticalErrors }}</span>
                    @endif
                  </a>
                </li>

                <li class="nav-item {{ request()->routeIs('user') ? 'active' : '' }}">
                  <a href="{{ route('user') }}">
                    <span class="icon"><i class="mdi mdi-account-group-outline"></i></span>
                    <span class="text">Foydalanuvchilar</span>
                  </a>
                </li>

                <li class="nav-item {{ request()->routeIs('admin.school-classes.*') ? 'active' : '' }}">
                  <a href="{{ route('admin.school-classes.index') }}">
                    <span class="icon"><i class="mdi mdi-school-outline"></i></span>
                    <span class="text">Sinflar boshqaruvi</span>
                  </a>
                </li>

                @if($sidebarUser->isSuperAdmin())
                  <li class="nav-item {{ request()->routeIs('admin.audit-logs.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.audit-logs.index') }}">
                      <span class="icon"><i class="mdi mdi-shield-account-outline"></i></span>
                      <span class="text">Admin harakatlari</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}">
                    <a href="{{ route('admin.settings.index') }}">
                      <span class="icon"><i class="mdi mdi-cog-outline"></i></span>
                      <span class="text">Sozlamalar</span>
                    </a>
                  </li>

                  <li class="nav-item {{ request()->routeIs('admin.settings.page-locks') ? 'active' : '' }}">
                    <a href="{{ route('admin.settings.page-locks') }}">
                      <span class="icon"><i class="mdi mdi-lock-outline"></i></span>
                      <span class="text">Sahifalar boshqaruvi</span>
                    </a>
                  </li>
                @endif
              </ul>
            </li>
          @endif

          @if($canManageSystem || $sidebarUser->isSuperAdmin())
            <li class="sidebar-group {{ ($isDonationGroupActive || $autoOpenSingle) ? 'is-open' : '' }}" data-sidebar-group="donation">
              <button type="button" class="sidebar-group-toggle" aria-expanded="{{ ($isDonationGroupActive || $autoOpenSingle) ? 'true' : 'false' }}">
                <span class="group-icon"><i class="mdi mdi-hand-heart-outline"></i></span>
                <span>Donation</span>
                <i class="mdi mdi-chevron-down group-chevron"></i>
              </button>
              <ul class="sidebar-group-items">
                @if($canManageSystem)
                  <li class="nav-item {{ request()->routeIs('admin.donation-requests.*') ? 'active' : '' }}">
                    <a href="{{ route('admin.donation-requests.index') }}">
                      <span class="icon"><i class="mdi mdi-receipt"></i></span>
                      <span class="text">Donat cheklari</span>
                    </a>
                  </li>
                @endif

                @if($sidebarUser->isSuperAdmin())
                  <li class="nav-item {{ request()->routeIs('admin.donation-settings*') ? 'active' : '' }}">
                    <a href="{{ route('admin.donation-settings') }}">
                      <span class="icon"><i class="mdi mdi-currency-usd"></i></span>
                      <span class="text">Donat sozlamalari</span>
                    </a>
                  </li>
                  <li class="nav-item {{ request()->routeIs('admin.donors*') ? 'active' : '' }}">
                    <a href="{{ route('admin.donors.index') }}">
                      <span class="icon"><i class="mdi mdi-hand-heart-outline"></i></span>
                      <span class="text">Donorlar</span>
                    </a>
                  </li>
                @endif
              </ul>
            </li>
          @endif

          <li class="divider section-divider"><hr></li>
          <li class="nav-item">
            <a href="{{ route('home') }}" target="_blank">
              <span class="icon"><i class="mdi mdi-open-in-new"></i></span>
              <span class="text">Saytga qaytish</span>
            </a>
          </li>
        </ul>
      </nav>

    </aside>
    <div class="overlay"></div>



    <main class="main-wrapper">

      <header class="header">
        <div class="container-fluid">
          <div class="row">
            <div class="col-lg-5 col-md-5 col-6">
              <div class="header-left d-flex align-items-center">
                <div class="menu-toggle-btn mr-15">
                  <button id="menu-toggle" class="main-btn primary-btn btn-hover">
                    <i class="lni lni-chevron-left me-2"></i> Menu
                  </button>
                </div>
               
              </div>
            </div>
            <div class="col-lg-7 col-md-7 col-6">
              <div class="header-right">


                <!-- profile start -->
                <div class="profile-box ml-15">
                  <button class="dropdown-toggle bg-transparent border-0" type="button" id="profile"
                    data-bs-toggle="dropdown" aria-expanded="false">
		                    <div class="profile-info">
		                      <div class="info">
					                        <div class="image admin-avatar-frame admin-avatar-frame--header"><img src="{{ $adminAvatarUrl ?: app_public_asset('temp/img/default-avatar.svg') }}" alt="{{ $sidebarUser->name }}" onerror="this.onerror=null;this.src='{{ app_public_asset('temp/img/default-avatar.svg') }}';" /></div>
	                        <div>
	                          <h6 class="fw-500">{{ auth()->user()->name }}</h6>
	                          <p>{{ auth()->user()->role_label }}</p>
	                        </div>
	                      </div>
	                    </div>
                  </button>
                  <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profile">                    <li>
		                      <div class="author-info flex items-center !p-1">
			                        <div class="image admin-avatar-frame"><img src="{{ $adminAvatarUrl ?: app_public_asset('temp/img/default-avatar.svg') }}" alt="{{ $sidebarUser->name }}" onerror="this.onerror=null;this.src='{{ app_public_asset('temp/img/default-avatar.svg') }}';" /></div>
                        <div class="content">
                          <h4 class="text-sm">{{ auth()->user()->name }}</h4>
                          <a href="mailto:{{ auth()->user()->email }}" title="{{ auth()->user()->email }}">{{ auth()->user()->email ?? 'admin@example.com' }}</a>
                        </div>
                      </div>
                    </li>
                    <li class="divider"></li>
                    <li>
                      <a href="{{ route('profile.show') }}"><i class="lni lni-user"></i> View Profile</a>
                    </li>
                    @if($canManageInbox)
                    <li>
                      <a href="{{ route('admin.contact-messages.index') }}"><i class="lni lni-inbox"></i> Messages</a>
                    </li>
                    @endif
                    @if($sidebarUser->isSuperAdmin())
                    <li>
                      <a href="{{ route('admin.settings.index') }}"><i class="lni lni-cog"></i> Settings</a>
                    </li>
                    @endif
                    <li class="divider"></li>
                    <li>
                      @auth
                        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
                          @csrf
                          <button type="submit" style="background:transparent;border:0;width:100%;text-align:left;padding:10px 16px;">
                            <i class="lni lni-exit"></i> Sign Out
                          </button>
                        </form>
                      @else
                        <a href="{{ route('login') }}"> <i class="lni lni-enter"></i> Sign In </a>
                      @endauth
                    </li>
                  </ul>
                </div>
                <!-- profile end -->
              </div>
            </div>
          </div>
        </div>
      </header>
      <!-- ========== header end ========== -->



    @yield('content')

    <!-- ========== footer start =========== -->
    <footer class="footer">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-6 order-last order-md-first">
            <div class="copyright text-center text-md-start">
              <p class="text-sm">
                Designed and Developed by
                <a rel="nofollow">
                  Admin
                </a>
              </p>
            </div>
          </div>
          <div class="col-md-6">
            <div class="terms d-flex justify-content-center justify-content-md-end">
              <a href="{{ route('terms') }}" target="_blank" rel="noopener" class="text-sm">Term & Conditions</a>
              <a href="{{ route('privacy-policy') }}" target="_blank" rel="noopener" class="text-sm ml-15">Privacy & Policy</a>
            </div>
          </div>
        </div>
      </div>
    </footer>
    <!-- ========== footer end =========== -->
    </main>
    <!-- ======== main-wrapper end =========== -->

    <!-- ========= All Javascript files linkup ======== -->
    <script src="{{ app_public_asset('panel-assets/js/bootstrap.bundle.min.js') }}"></script>
	    <script src="{{ app_public_asset('panel-assets/js/main.js') }}"></script>
      <script src="{{ app_public_asset('temp/js/extracted-admin.js') }}?v={{ app_asset_version('temp/js/extracted-admin.js') }}"></script>

    @stack('admin_page_scripts')
    @yield('page_scripts')

    <!-- Admin toast (session flash -> top-right toast) -->

    <div id="admin-toast-container" aria-live="polite" aria-atomic="true"></div>

    @include('components.confirm-modal')
    <script src="{{ app_public_asset('temp/js/confirm-modal.js') }}?v={{ app_asset_version('temp/js/confirm-modal.js') }}"></script>

    {{-- Foydalanuvchini bloklash modali (hamma admin sahifalarda) --}}
    <div id="blockModal" class="modal fade" tabindex="-1" role="dialog">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header" style="background: linear-gradient(135deg, #dc3545, #a71d2a); color: white;">
            <h5 class="modal-title">
              <i class="lni lni-lock me-2"></i> Foydalanuvchini bloklash
            </h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
          </div>
          <form id="blockForm" method="POST">
            @csrf
            <div class="modal-body">
              <p class="mb-3">
                <strong>Foydalanuvchi:</strong> <span id="blockRecipient" style="font-weight: 700;"></span>
              </p>

              {{-- Foydalanuvchining avvalgi qoidabuzarliklari tarixi --}}
              <div id="blockHistoryBox" class="mb-3" style="display: none;"></div>

              <div class="mb-3">
                <label for="blockDuration" class="form-label" style="font-weight: 600;">Blok muddati</label>
                <select name="duration" id="blockDuration" class="form-select" required>
                  <option value="1h">1 soat — Yengil / 1-marta</option>
                  <option value="1d">1 kun — O'rta / takrorlanganda</option>
                  <option value="1w">1 hafta — Og'ir / ko'p martalik</option>
                  <option value="1m">1 oy — Juda og'ir qoidabuzarlik</option>
                  <option value="forever">Butun umr — Xavfsizlikka tahdid</option>
                </select>
              </div>
              <div class="mb-3">
                <label for="blockReason" class="form-label" style="font-weight: 600;">Blok sababi</label>
                <textarea name="reason" id="blockReason" class="form-control" rows="3"
                  placeholder="Nima uchun bloklayapsiz? (Masalan: Chatda so'kinganligi uchun)" required maxlength="500"></textarea>
                <small class="text-muted">Bu sabab foydalanuvchi ekranida va Telegram xabarida ko'rsatiladi.</small>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Bekor qilish</button>
              <button type="submit" class="btn btn-danger" style="font-weight: 600;">
                <i class="lni lni-lock me-1"></i> Bloklash
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <script>
    function openBlockModal(userName, actionUrl, blockCount) {
      document.getElementById('blockRecipient').textContent = userName;
      document.getElementById('blockForm').action = actionUrl;
      document.getElementById('blockReason').value = '';
      
      var count = parseInt(blockCount, 10) || 0;
      var box = document.getElementById('blockHistoryBox');
      var durationSelect = document.getElementById('blockDuration');

      if (box) {
        box.style.display = 'block';
        if (count === 0) {
          box.innerHTML = '<div style="padding:10px 14px; background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; font-size:13px; color:#1e40af;">'
            + '<i class="lni lni-checkmark-circle me-1"></i> <strong>Birinchi marta:</strong> Ushbu foydalanuvchi avval bloklanmagan (1-marta qoidabuzarlik). Tavsiya: <b>1 soat</b> yoki <b>1 kun</b>.'
            + '</div>';
          if (durationSelect) durationSelect.value = '1h';
        } else if (count === 1) {
          box.innerHTML = '<div style="padding:10px 14px; background:#fef3c7; border:1px solid #fde68a; border-radius:10px; font-size:13px; color:#92400e;">'
            + '<i class="lni lni-warning me-1"></i> <strong>Takroriy qoidabuzarlik:</strong> Ushbu foydalanuvchi avval <b>1 marta</b> bloklangan! Tavsiya: <b>1 kun</b> yoki <b>1 hafta</b>.'
            + '</div>';
          if (durationSelect) durationSelect.value = '1d';
        } else {
          box.innerHTML = '<div style="padding:10px 14px; background:#fee2e2; border:1px solid #fecaca; border-radius:10px; font-size:13px; color:#991b1b;">'
            + '<i class="lni lni-cross-circle me-1"></i> <strong>Og‘ir / ko‘p martalik:</strong> Ushbu foydalanuvchi avval <b>' + count + ' marta</b> bloklangan! Tavsiya: <b>1 hafta</b>, <b>1 oy</b> yoki <b>Butun umr</b>.'
            + '</div>';
          if (durationSelect) durationSelect.value = '1w';
        }
      }

      var modal = new bootstrap.Modal(document.getElementById('blockModal'));
      modal.show();
    }

    (function () {
      var groups = document.querySelectorAll('.sidebar-group[data-sidebar-group]');
      if (!groups.length) return;

      groups.forEach(function (group) {
        var btn = group.querySelector('.sidebar-group-toggle');
        if (!btn) return;

        btn.addEventListener('click', function () {
          var willOpen = !group.classList.contains('is-open');

          // Akkordeon: yangi bo'lim ochilganda boshqalari yopiladi — menyu ekrandan chiqib ketmaydi
          if (willOpen) {
            groups.forEach(function (other) {
              if (other !== group) {
                other.classList.remove('is-open');
                var otherBtn = other.querySelector('.sidebar-group-toggle');
                if (otherBtn) otherBtn.setAttribute('aria-expanded', 'false');
              }
            });
          }

          group.classList.toggle('is-open', willOpen);
          btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
        });
      });
    })();
    </script>

  </body>
</html>

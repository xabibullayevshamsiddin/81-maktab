<x-layouts.main title="81-IDUM">
  <section class="hero" id="home">
    <video autoplay muted loop playsinline webkit-playsinline preload="auto" disablepictureinpicture disableremoteplayback
      class="bg-video" aria-hidden="true"
      poster="{{ app_public_asset('temp/img/home-hero.webp') }}?v={{ app_asset_version('temp/img/home-hero.webp') }}"
      data-src="{{ app_public_asset('temp/img/home-hero.mp4') }}?v={{ app_asset_version('temp/img/home-hero.mp4') }}">
      <source src="{{ app_public_asset('temp/img/home-hero.mp4') }}?v={{ app_asset_version('temp/img/home-hero.mp4') }}" type="video/mp4">
    </video>
    <div class="hero-overlay"></div>

    <div class="container">
      <div class="hero-grid">
        <div class="hero-content">
          <div class="hero-badge prime-reveal">
            <span class="hero-badge-pulse"></span>
            <span>{{ __('public.home.hero_badge') }}</span>
          </div>

          <h1 class="hero-title hero-title-3d" id="animated-hero">
            <em class="hero-title-top js-hero-3d-top">{{ __('public.home.hero_top') }}</em>
            <strong class="hero-title-main js-hero-3d-main">{{ __('public.home.hero_main') }}</strong>
          </h1>

          <p class="hero-description prime-reveal" style="transition-delay: 0.3s;">
            {{ __('public.home.hero_text') }}
          </p>

          <div class="hero-actions prime-reveal" style="transition-delay: 0.5s;">
            <a href="{{ route('courses') }}" class="btn-hero-primary">
              <span>{{ __('public.home.hero_courses_action') }}</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
            <a href="#news" class="btn-hero-secondary">
              <i class="fa-regular fa-newspaper"></i>
              <span>{{ __('public.home.hero_news_action') }}</span>
            </a>
          </div>
        </div>

        <div class="hero-side-card prime-reveal" style="transition-delay: 0.6s;">
          <div class="hero-glass-panel">
            <div class="hero-panel-head">
              <div class="hero-panel-icon"><i class="fa-solid fa-graduation-cap"></i></div>
              <div>
                <div class="hero-panel-title">{{ __('public.home.hero_panel_title') }}</div>
                <div class="hero-panel-sub">{{ __('public.home.hero_panel_sub') }}</div>
              </div>
            </div>

            <div class="hero-panel-stats">
              <div class="hero-mini-stat">
                <span class="stat-val js-counter" data-counter="2157" data-suffix="+">2 157+</span>
                <span class="stat-lbl">{{ __('public.home.hero_stat_students') }}</span>
              </div>
              <div class="hero-mini-stat">
                <span class="stat-val js-counter" data-counter="101" data-suffix="+">101+</span>
                <span class="stat-lbl">{{ __('public.home.hero_stat_teachers') }}</span>
              </div>
              <div class="hero-mini-stat">
                <span class="stat-val js-counter" data-counter="1963" data-plain="1">1963</span>
                <span class="stat-lbl">{{ __('public.home.hero_stat_since') }}</span>
              </div>
            </div>

            <div class="hero-social-strip">
              <span class="hero-social-lbl">{{ __('public.home.hero_social_label') }}</span>
              <div class="hero-social-links">
                <a href="{{ \App\Models\SiteSetting::get('social_instagram') ?: 'https://www.instagram.com/81_idum/' }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                <a href="{{ \App\Models\SiteSetting::get('social_facebook') ?: 'https://www.facebook.com/groups/751099325082714' }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><i class="fa-brands fa-facebook"></i></a>
                <a href="{{ \App\Models\SiteSetting::get('social_telegram') ?: 'https://t.me/tashabbus81IDUM' }}" target="_blank" rel="noopener noreferrer" aria-label="Telegram"><i class="fa-brands fa-telegram"></i></a>
                <a href="{{ \App\Models\SiteSetting::get('social_youtube') ?: 'https://www.youtube.com/@81-idum' }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script>
      (function() {
        // ── 1. Premium Counter Animation ──
        function initCounters() {
          var counters = document.querySelectorAll('.js-counter');
          if (!counters.length) return;

          function animateCounter(el, delay) {
            var target = parseInt(el.getAttribute('data-counter'), 10) || 0;
            var suffix = el.getAttribute('data-suffix') || '';
            // Yil kabi qiymatlarda mingliklar ajratgichi chiqmasligi uchun
            var plain = el.getAttribute('data-plain') === '1';
            function formatNum(n) {
              return plain ? String(n) : n.toLocaleString();
            }
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
              el.textContent = formatNum(target) + suffix;
              return;
            }

            var duration = 1400;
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
              el.textContent = '0' + suffix;

              function animateCount(timestamp) {
                if (!startTime) startTime = timestamp;
                var elapsed = timestamp - startTime;
                var progress = Math.min(elapsed / duration, 1);

                var value = Math.round(target * (1 - Math.pow(1 - progress, 3)));

                el.textContent = formatNum(value) + suffix;

                if (progress < 1) {
                  requestAnimationFrame(animateCount);
                } else {
                  // Land on final value with a satisfying pulse
                  el.textContent = formatNum(target) + suffix;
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
                var allCounters = entry.target.querySelectorAll('.js-counter');
                allCounters.forEach(function(c, i) {
                  animateCounter(c, i * 250);
                });
                observer.unobserve(entry.target);
              }
            });
          }, { threshold: 0.2 });

          var statsContainer = document.querySelector('.hero-panel-stats');
          if (statsContainer) {
            observer.observe(statsContainer);
          } else {
            counters.forEach(function(c, i) { animateCounter(c, i * 250); });
          }
        }

        // Keep hero background video playing reliably; pause only when offscreen, hidden, or reduced-motion/save-data.
        function initHeroVideo() {
          var heroSection = document.getElementById('home');
          var video = heroSection && heroSection.querySelector('.bg-video');
          if (!video) return;

          var srcUrl = video.dataset.src || video.currentSrc || (video.querySelector('source') && video.querySelector('source').getAttribute('src')) || '';
          var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
          var connection = navigator.connection;

          // Enforce muted inline loop properties so browsers always allow autoplay.
          video.defaultMuted = true;
          video.muted = true;
          video.playsInline = true;
          video.loop = true;

          function isHeroInViewport() {
            var rect = heroSection.getBoundingClientRect();
            return rect.bottom > 10 && rect.top < (window.innerHeight || document.documentElement.clientHeight);
          }

          var visible = isHeroInViewport();
          var playPending = false;
          var recoveryTimer = 0;
          var recoveryCount = 0;
          var lastObservedTime = -1;
          var frozenTicks = 0;
          var interactionBound = false;

          function shouldPlay() {
            return !reducedMotion.matches
              && !(connection && connection.saveData)
              && visible
              && !document.hidden;
          }

          function bindInteractionRetry() {
            if (interactionBound) return;
            interactionBound = true;
            var retry = function() {
              interactionBound = false;
              ['pointerdown', 'touchstart', 'keydown'].forEach(function(evt) {
                window.removeEventListener(evt, retry, true);
              });
              syncPlayback();
            };
            ['pointerdown', 'touchstart', 'keydown'].forEach(function(evt) {
              window.addEventListener(evt, retry, { capture: true, passive: true, once: true });
            });
          }

          function attemptPlay() {
            if (!shouldPlay() || playPending) return;
            video.muted = true;
            if (!video.currentSrc && !video.getAttribute('src') && srcUrl) {
              video.src = srcUrl;
              video.load();
            }
            if (!video.paused && !video.ended && video.readyState >= 2) return;

            playPending = true;
            var playback = video.play();
            if (playback && typeof playback.then === 'function') {
              playback.then(function() {
                playPending = false;
                frozenTicks = 0;
              }).catch(function() {
                playPending = false;
                if (shouldPlay()) bindInteractionRetry();
              });
            } else {
              playPending = false;
            }
          }

          function recoverVideo() {
            clearTimeout(recoveryTimer);
            recoveryTimer = 0;
            if (!shouldPlay() || recoveryCount >= 4 || !srcUrl) return;
            recoveryCount += 1;

            var resumeAt = isFinite(video.currentTime) && video.currentTime > 0 ? video.currentTime : 0;
            try {
              video.pause();
              video.src = srcUrl;
              video.load();
              if (resumeAt > 0.25) {
                var restoreTime = function() {
                  video.removeEventListener('loadedmetadata', restoreTime);
                  try {
                    if (isFinite(video.duration) && resumeAt < video.duration - 0.5) {
                      video.currentTime = resumeAt;
                    }
                  } catch (e) {}
                };
                video.addEventListener('loadedmetadata', restoreTime, { once: true });
              }
            } catch (e) {}
            attemptPlay();
          }

          function scheduleRecovery(delayMs) {
            if (!shouldPlay() || recoveryTimer) return;
            recoveryTimer = window.setTimeout(function() {
              recoveryTimer = 0;
              if (!shouldPlay()) return;
              if (video.paused || video.ended || video.readyState < 2) {
                recoverVideo();
              } else {
                attemptPlay();
              }
            }, delayMs);
          }

          function syncPlayback() {
            if (!shouldPlay()) {
              clearTimeout(recoveryTimer);
              recoveryTimer = 0;
              if (!video.paused) video.pause();
              return;
            }
            attemptPlay();
          }

          if ('IntersectionObserver' in window) {
            var observer = new IntersectionObserver(function(entries) {
              var entry = entries[0];
              visible = Boolean(entry && (entry.isIntersecting || entry.intersectionRatio >= 0.01));
              syncPlayback();
            }, { threshold: [0, 0.01] });
            observer.observe(heroSection);
          }

          video.addEventListener('loadeddata', function() {
            if (shouldPlay() && video.paused) attemptPlay();
          });
          video.addEventListener('canplay', function() {
            clearTimeout(recoveryTimer);
            recoveryTimer = 0;
            if (shouldPlay() && video.paused) attemptPlay();
          });
          video.addEventListener('playing', function() {
            clearTimeout(recoveryTimer);
            recoveryTimer = 0;
            frozenTicks = 0;
            recoveryCount = 0;
          });
          video.addEventListener('ended', function() {
            if (!shouldPlay()) return;
            try { video.currentTime = 0; } catch (e) {}
            attemptPlay();
          });
          video.addEventListener('stalled', function() { scheduleRecovery(2500); });
          video.addEventListener('waiting', function() { scheduleRecovery(4500); });
          video.addEventListener('error', function() { scheduleRecovery(2000); });

          document.addEventListener('visibilitychange', function() {
            if (!document.hidden) {
              visible = isHeroInViewport();
              frozenTicks = 0;
            }
            syncPlayback();
          });
          window.addEventListener('pageshow', function() {
            visible = isHeroInViewport();
            frozenTicks = 0;
            syncPlayback();
          });
          window.addEventListener('focus', function() {
            visible = isHeroInViewport();
            syncPlayback();
          });
          window.addEventListener('online', function() {
            recoveryCount = 0;
            syncPlayback();
          });

          // Watchdog: detect silent decoder freeze (paused === false, yet currentTime stops advancing).
          window.setInterval(function() {
            if (!shouldPlay()) {
              frozenTicks = 0;
              lastObservedTime = -1;
              return;
            }
            var nowTime = video.currentTime;
            if (video.paused || video.ended) {
              attemptPlay();
              return;
            }
            if (lastObservedTime >= 0 && Math.abs(nowTime - lastObservedTime) < 0.02) {
              frozenTicks += 1;
              if (frozenTicks === 1) {
                attemptPlay();
              } else if (frozenTicks >= 2) {
                frozenTicks = 0;
                recoverVideo();
              }
            } else {
              frozenTicks = 0;
            }
            lastObservedTime = nowTime;
          }, 4000);

          if (connection && connection.addEventListener) connection.addEventListener('change', syncPlayback);
          if (reducedMotion.addEventListener) reducedMotion.addEventListener('change', syncPlayback);
          else if (reducedMotion.addListener) reducedMotion.addListener(syncPlayback);

          syncPlayback();
        }

        // ── 2. Home Hero Scroll Parallax ──
        function initHeroParallax() {
          var heroSection = document.getElementById('home');
          if (!heroSection) return;

          var heroContent = heroSection.querySelector('.hero-content');
          var sideCard = heroSection.querySelector('.hero-side-card');
          var bgVideo = heroSection.querySelector('.bg-video');

          var staticMotion = window.matchMedia('(prefers-reduced-motion: reduce), (hover: none), (max-width: 768px), (min-width: 1800px)');
          var heroLimit = heroSection.offsetHeight + 100;
          var parallaxFrame = 0;
          window.addEventListener('resize', function() {
            heroLimit = heroSection.offsetHeight + 100;
          });
          function updateParallax() {
            parallaxFrame = 0;
            if (staticMotion.matches) return;
            var scrollY = window.pageYOffset || document.documentElement.scrollTop;
            if (scrollY < heroLimit) {
              var speedContent = scrollY * 0.18;
              var speedSideCard = scrollY * 0.28;
              if (heroContent) heroContent.style.translate = '0px ' + speedContent + 'px';
              if (sideCard) sideCard.style.translate = '0px ' + speedSideCard + 'px';
              if (bgVideo) bgVideo.style.transform = 'translateY(' + (scrollY * 0.1) + 'px) scale(1.04)';
            }
          }
          window.addEventListener('scroll', function() {
            if (!staticMotion.matches && !parallaxFrame) parallaxFrame = requestAnimationFrame(updateParallax);
          }, { passive: true });
          function refreshParallax() {
            if (staticMotion.matches) {
              heroContent.style.removeProperty('translate');
              sideCard.style.removeProperty('translate');
              bgVideo.style.removeProperty('transform');
            } else {
              updateParallax();
            }
          }
          if (staticMotion.addEventListener) staticMotion.addEventListener('change', refreshParallax);
          else staticMotion.addListener(refreshParallax);
          updateParallax();
        }

        if (document.readyState === 'loading') {
          document.addEventListener('DOMContentLoaded', function() {
            initCounters();
            initHeroVideo();
            initHeroParallax();
          });
        } else {
          initCounters();
          initHeroVideo();
          initHeroParallax();
        }
      })();
    </script>
  </section>

	  <main>
    <section class="container prime-reveal glass-section home-about-section" id="about">
      <div class="section-head">
        <h2 class="js-split-text">{{ __('public.home.welcome_title') }}</h2>
        <p>{{ __('public.home.welcome_text') }}</p>
      </div>
      <div class="about-modern prime-stagger">
        <article class="about-card">
          <h3>{{ __('public.home.students_title') }}</h3>
          <p>{{ __('public.home.students_text') }}</p>
          <a href="{{ route('about') }}" class="btn btn-sm">{{ __('public.home.students_action') }}</a>
        </article>
        <article class="about-card">
          <h3>{{ __('public.home.pedagogues_title') }}</h3>
          <p>{{ __('public.home.pedagogues_text') }}</p>
          <a href="{{ route('teacher') }}" class="btn btn-sm">{{ __('public.home.pedagogues_action') }}</a>
        </article>
        <article class="about-highlight">
          <span class="badge">{{ __('public.home.highlight_badge') }}</span>
          <h3>{{ __('public.home.highlight_title') }}</h3>
          <p>{{ __('public.home.highlight_text') }}</p>
        </article>
      </div>
    </section>

    <section class="container news prime-reveal glass-section home-news-section" id="news">
      <div class="section-head home-news-head">
        <div>
          <h2 class="js-split-text">{{ __('public.home.news_title') }}</h2>
          <p>{{ __('public.home.news_text') }}</p>
        </div>
        <a href="{{ route('post') }}" class="btn btn-sm">{{ __('public.home.news_all') }}</a>
      </div>

      <div class="news-container prime-stagger">
        @php
          $likedPostIds = $likedPostIds ?? collect();
          $bookmarkedPostIds = $bookmarkedPostIds ?? collect();
        @endphp
        @forelse($posts as $post)
          @include('posts.partials.post-card', [
            'post' => $post,
            'likedPostIds' => $likedPostIds,
            'bookmarkedPostIds' => $bookmarkedPostIds,
            'shareText' => __('public.home.news_share_text'),
            'shareSuccess' => __('public.home.news_share_success'),
          ])
        @empty
          <p>{{ __('public.home.news_empty') }}</p>
        @endforelse
      </div>
    </section>

    <section class="teachers" id="teachers">
      <div class="container teacher">
        <div class="teacher-content">
          <div class="home-teacher-eyebrow">
            <i class="fa-solid fa-award"></i> {{ __('public.home.teachers_eyebrow') }}
          </div>
          <h2 class="js-split-text">{{ __('public.home.teachers_title') }}</h2>
          <p>{{ __('public.home.teachers_text') }}</p>

          <div class="home-teacher-stats-grid">
            <div class="home-teacher-stat-card">
              <div class="stat-icon"><i class="fa-solid fa-user-graduate"></i></div>
              <div class="stat-info">
                <span class="stat-num">{{ $teacherStats['total_teachers'] ?? 0 }}</span>
                <span class="stat-lbl">{{ __('public.home.teachers_stat_1_label') }}</span>
              </div>
            </div>
            <div class="home-teacher-stat-card">
              <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
              <div class="stat-info">
                <span class="stat-num">{{ $teacherStats['subject_count'] ?? 0 }}</span>
                <span class="stat-lbl">{{ __('public.home.teachers_stat_2_label') }}</span>
              </div>
            </div>
            <div class="home-teacher-stat-card">
              <div class="stat-icon"><i class="fa-solid fa-clock"></i></div>
              <div class="stat-info">
                <span class="stat-num">{{ __('public.home.teachers_stat_3_value', ['count' => $teacherStats['avg_experience'] ?? 0]) }}</span>
                <span class="stat-lbl">{{ __('public.home.teachers_stat_3_label') }}</span>
              </div>
            </div>
            <div class="home-teacher-stat-card">
              <div class="stat-icon"><i class="fa-solid fa-award"></i></div>
              <div class="stat-info">
                <span class="stat-num">{{ $teacherStats['categorized_teachers'] ?? 0 }}</span>
                <span class="stat-lbl">{{ __('public.home.teachers_stat_4_label') }}</span>
              </div>
            </div>
          </div>

          <div class="home-teacher-cta-group">
            <a href="{{ route('teacher') }}" class="btn-island-primary">
              <span>{{ __('public.home.teachers_action') }}</span>
              <div class="btn-island-icon">
                <i class="fa-solid fa-arrow-right"></i>
              </div>
            </a>
          </div>
        </div>

        @if(isset($featuredTeacher) && $featuredTeacher)
          @php
            $featuredTeacherSubject = localized_model_value($featuredTeacher, 'subject');
            $featuredTeacherMetaLine = $featuredTeacherSubject ?: localized_model_value($featuredTeacher, 'lavozim');
          @endphp
          <article class="teacher-img">
            <img
              src="{{ $featuredTeacher->image ? app_storage_asset($featuredTeacher->image) : app_public_asset('temp/img/teacher-default.webp') }}"
              alt="{{ __('public.common.avatar_alt', ['name' => $featuredTeacher->full_name]) }}"
              width="1200"
              height="900"
              loading="lazy"
              decoding="async"
            />
            <h3>{{ $featuredTeacher->full_name }}</h3>
            @php
              $featuredTeacherBio = localized_model_value($featuredTeacher, 'bio');
            @endphp
            @if(filled($featuredTeacherBio))
              <p class="teacher-desc">
                {{ \Illuminate\Support\Str::limit(trim($featuredTeacherBio), 160) }}
              </p>
            @endif
            @if(filled($featuredTeacherMetaLine) || $featuredTeacher->experience_years)
              <p class="profile-muted home-featured-teacher-meta" style="margin-top: 6px; font-weight: 600;">
                @if(filled($featuredTeacherMetaLine))
                  {{ $featuredTeacherMetaLine }}
                @endif
                @if(filled($featuredTeacherMetaLine) && $featuredTeacher->experience_years)
                  ·
                @endif
                @if($featuredTeacher->experience_years)
                  {{ __('public.common.years_experience', ['count' => $featuredTeacher->experience_years]) }}
                @endif
              </p>
            @endif
            <div class="teacher-img-actions">
              <a href="{{ route('teacher.show', $featuredTeacher) }}" class="btn1">{{ __('public.teachers.about_button') }}</a>
              <button
                type="button"
                class="btn btn-outline btn-sm share-btn js-share-trigger"
                data-share-url="{{ route('teacher.show', $featuredTeacher) }}"
                data-share-title="{{ $featuredTeacher->full_name }}"
                data-share-text="{{ __('public.home.teacher_share_text') }}"
                data-share-success="{{ __('public.home.teacher_share_success') }}"
              >
                <i class="fa-solid fa-share-nodes"></i> {{ __('public.common.share') }}
              </button>
            </div>
          </article>
        @endif
      </div>
    </section>
  </main>

  {{-- Ota-ona ro'yxatdan o'tgandan keyin chiqadigan xush kelish modali --}}
  @if(session('show_parent_welcome'))
    <div id="parent-welcome-modal" style="position:fixed;inset:0;z-index:9999999;display:flex;align-items:center;justify-content:center;padding:16px;background:rgba(0,0,0,0.55);backdrop-filter:blur(4px);animation:pwFadeIn .3s ease;">
      <style>
        @keyframes pwFadeIn { from { opacity: 0 } to { opacity: 1 } }
        @keyframes pwSlideUp { from { opacity: 0; transform: translateY(30px) scale(0.96) } to { opacity: 1; transform: translateY(0) scale(1) } }
        .pw-modal {
          background: var(--surface, #fff);
          border-radius: 20px;
          max-width: 560px;
          width: 100%;
          max-height: 90vh;
          overflow-y: auto;
          box-shadow: 0 25px 60px rgba(0,0,0,0.25);
          animation: pwSlideUp .35s cubic-bezier(0.22,1,0.36,1);
          font-family: inherit;
          color: var(--text, #1e293b);
        }
        .pw-modal-header {
          background: linear-gradient(135deg, #6366f1, #8b5cf6);
          padding: 28px 24px 20px;
          border-radius: 20px 20px 0 0;
          text-align: center;
          color: #fff;
          position: relative;
        }
        .pw-modal-header .pw-emoji {
          font-size: 48px;
          display: block;
          margin-bottom: 8px;
        }
        .pw-modal-header h2 {
          margin: 0;
          font-size: 22px;
          font-weight: 700;
          color: #fff;
        }
        .pw-modal-header p {
          margin: 6px 0 0;
          font-size: 14px;
          opacity: 0.9;
        }
        .pw-modal-body {
          padding: 24px;
        }
        .pw-section-title {
          font-size: 15px;
          font-weight: 700;
          margin: 16px 0 10px;
          display: flex;
          align-items: center;
          gap: 8px;
        }
        .pw-section-title:first-child { margin-top: 0; }
        .pw-section-title.can { color: #059669; }
        .pw-section-title.cannot { color: #dc2626; }
        .pw-list {
          list-style: none;
          padding: 0;
          margin: 0 0 12px;
        }
        .pw-list li {
          padding: 8px 0;
          font-size: 14px;
          line-height: 1.5;
          display: flex;
          align-items: flex-start;
          gap: 10px;
          border-bottom: 1px solid var(--border, #f1f5f9);
        }
        .pw-list li:last-child { border-bottom: none; }
        .pw-list .pw-icon {
          flex-shrink: 0;
          width: 22px;
          height: 22px;
          border-radius: 50%;
          display: flex;
          align-items: center;
          justify-content: center;
          font-size: 11px;
          margin-top: 1px;
        }
        .pw-list .pw-icon.ok { background: #d1fae5; color: #059669; }
        .pw-list .pw-icon.no { background: #fee2e2; color: #dc2626; }
        .pw-modal-footer {
          padding: 0 24px 24px;
          display: flex;
          gap: 10px;
          justify-content: center;
        }
        .pw-btn {
          padding: 12px 28px;
          border-radius: 12px;
          font-size: 15px;
          font-weight: 600;
          border: none;
          cursor: pointer;
          transition: all .2s;
        }
        .pw-btn-primary {
          background: linear-gradient(135deg, #6366f1, #8b5cf6);
          color: #fff;
        }
        .pw-btn-primary:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(99,102,241,0.4); }
        .pw-btn-secondary {
          background: var(--surface-secondary, #f1f5f9);
          color: var(--text-secondary, #64748b);
        }
        :root[data-theme='dark'] .pw-btn-secondary { background: rgba(255,255,255,0.08); color: #94a3b8; }
        .pw-note {
          background: #f0f9ff;
          border: 1px solid #bae6fd;
          border-radius: 10px;
          padding: 12px 14px;
          font-size: 13px;
          color: #0369a1;
          line-height: 1.5;
          margin-top: 8px;
        }
        :root[data-theme='dark'] .pw-note { background: rgba(14,165,233,0.08); border-color: rgba(14,165,233,0.2); color: #7dd3fc; }
      </style>

      <div class="pw-modal" onclick="event.stopPropagation()">
        <div class="pw-modal-header">
          <span class="pw-emoji">👨‍👩‍👧</span>
          <h2>{{ __('site.parent_modal.title') }}</h2>
          <p>{{ __('site.parent_modal.intro') }}</p>
        </div>
        <div class="pw-modal-body">
          <div class="pw-section-title can">
            <i class="fa-solid fa-circle-check"></i> {{ __('site.parent_modal.can_title') }}
          </div>
          <ul class="pw-list">
            <li>
              <span class="pw-icon ok"><i class="fa-solid fa-check"></i></span>
              <span>{!! __('site.parent_modal.can_1') !!}</span>
            </li>
            <li>
              <span class="pw-icon ok"><i class="fa-solid fa-check"></i></span>
              <span>{!! __('site.parent_modal.can_2') !!}</span>
            </li>
            <li>
              <span class="pw-icon ok"><i class="fa-solid fa-check"></i></span>
              <span>{!! __('site.parent_modal.can_3') !!}</span>
            </li>
            <li>
              <span class="pw-icon ok"><i class="fa-solid fa-check"></i></span>
              <span>{!! __('site.parent_modal.can_4') !!}</span>
            </li>
            <li>
              <span class="pw-icon ok"><i class="fa-solid fa-check"></i></span>
              <span>{!! __('site.parent_modal.can_5') !!}</span>
            </li>
          </ul>

          <div class="pw-section-title cannot">
            <i class="fa-solid fa-circle-xmark"></i> {{ __('site.parent_modal.cannot_title') }}
          </div>
          <ul class="pw-list">
            <li>
              <span class="pw-icon no"><i class="fa-solid fa-xmark"></i></span>
              <span>{!! __('site.parent_modal.cannot_1') !!}</span>
            </li>
            <li>
              <span class="pw-icon no"><i class="fa-solid fa-xmark"></i></span>
              <span>{!! __('site.parent_modal.cannot_2') !!}</span>
            </li>
            <li>
              <span class="pw-icon no"><i class="fa-solid fa-xmark"></i></span>
              <span>{!! __('site.parent_modal.cannot_3') !!}</span>
            </li>
            <li>
              <span class="pw-icon no"><i class="fa-solid fa-xmark"></i></span>
              <span>{!! __('site.parent_modal.cannot_4') !!}</span>
            </li>
          </ul>

          <div class="pw-note">
            <i class="fa-solid fa-lightbulb"></i>
            {!! __('site.parent_modal.tip') !!}
          </div>
        </div>
        <div class="pw-modal-footer">
          <button class="pw-btn pw-btn-primary" onclick="closeParentWelcome()">{{ __('site.parent_modal.cta') }}</button>
        </div>
      </div>
    </div>
    <script>
      (function() {
        window.closeParentWelcome = function() {
          var modal = document.getElementById('parent-welcome-modal');
          if (modal) {
            modal.style.opacity = '0';
            modal.style.transition = 'opacity .25s ease';
            setTimeout(function() { modal.remove(); }, 250);
          }
          // Session'dan o'chirish uchun fetch — qayta yuklanganda ko'rinmasin
          fetch(@json(route('profile.dismiss-parent-welcome')), {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content }
          });
        };
        // Modal fonni bosganda ham yopilsin
        var overlay = document.getElementById('parent-welcome-modal');
        if (overlay) {
          overlay.addEventListener('click', function(e) {
            if (e.target === overlay) window.closeParentWelcome();
          });
        }
      })();
    </script>
  @endif

</x-loyouts.main>

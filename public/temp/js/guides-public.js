/* Video qo'llanma sahifasi: boblar bo'yicha o'tish, "ko'rildi" belgisi, "foydali bo'ldimi?" ovozi. */
(function () {
  'use strict';

  var root = document.getElementById('guide');
  if (!root) return;

  var csrfMeta = document.querySelector('meta[name="csrf-token"]');
  var csrf = csrfMeta ? csrfMeta.getAttribute('content') : '';
  var video = document.getElementById('gd-video');
  var launch = document.getElementById('gd-video-launch');
  var frameTemplate = document.getElementById('gd-iframe-template');
  var iframe;

  function openEmbed(seconds) {
    if (!iframe) iframe = frameTemplate.content.firstElementChild.cloneNode(true);
    var url = new URL(iframe.dataset.baseSrc);
    if (iframe.dataset.provider === 'youtube') {
      if (Number.isFinite(seconds)) url.searchParams.set('start', String(seconds));
      url.searchParams.set('autoplay', '1');
    }
    iframe.src = url.toString();
    if (launch.isConnected) launch.replaceWith(iframe);
  }

  if (launch && frameTemplate) {
    launch.addEventListener('click', function (event) {
      if (event.ctrlKey || event.metaKey || event.altKey || event.shiftKey) return;
      event.preventDefault();
      openEmbed();
      iframe.focus();
    });
  }

  function toast(message, type) {
    if (message && typeof window.showToast === 'function') {
      window.showToast(message, type || 'success');
    }
  }

  function postForm(form) {
    return fetch(form.action, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrf,
        'X-Requested-With': 'XMLHttpRequest',
        Accept: 'application/json'
      },
      body: new FormData(form),
      credentials: 'same-origin'
    }).then(function (res) {
      if (!res.ok) throw new Error('HTTP ' + res.status);
      return res.json();
    });
  }

  /* --- Boblar --- */
  function seekTo(seconds) {
    if (video) {
      video.currentTime = seconds;
      var playing = video.play();
      if (playing && typeof playing.catch === 'function') playing.catch(function () {});
      video.focus();
      return;
    }

    if (launch && frameTemplate) openEmbed(seconds);
  }

  root.querySelectorAll('.js-gd-chapter').forEach(function (btn) {
    btn.addEventListener('click', function () {
      root.querySelectorAll('.js-gd-chapter.is-active').forEach(function (el) {
        el.classList.remove('is-active');
      });
      btn.classList.add('is-active');
      seekTo(parseInt(btn.getAttribute('data-time') || '0', 10));
      var player = root.querySelector('.gd-player');
      if (player && player.getBoundingClientRect().top < 0) {
        player.scrollIntoView({ behavior: 'smooth', block: 'start' });
      }
    });
  });

  // Video ijro etilganda joriy bobni belgilash
  if (video) {
    var chapterBtns = Array.prototype.slice.call(root.querySelectorAll('.js-gd-chapter'));
    if (chapterBtns.length) {
      video.addEventListener('timeupdate', function () {
        var t = video.currentTime;
        var current = null;
        chapterBtns.forEach(function (btn) {
          if (parseInt(btn.getAttribute('data-time') || '0', 10) <= t + 0.5) current = btn;
        });
        chapterBtns.forEach(function (btn) {
          btn.classList.toggle('is-active', btn === current);
        });
      });
    }
  }

  /* --- "Ko'rildi" belgisi --- */
  var watchedForm = root.querySelector('.js-gd-watched');

  function setWatchedState(watched) {
    if (!watchedForm) return;
    var btn = watchedForm.querySelector('button');
    var label = btn.querySelector('span');
    var icon = btn.querySelector('i');
    btn.classList.toggle('gd-btn--done', watched);
    btn.classList.toggle('gd-btn--primary', !watched);
    btn.setAttribute('aria-pressed', watched ? 'true' : 'false');
    label.textContent = btn.getAttribute(watched ? 'data-label-on' : 'data-label-off');
    icon.className = 'fa-solid ' + (watched ? 'fa-circle-check' : 'fa-check');
  }

  if (watchedForm) {
    watchedForm.addEventListener('submit', function (event) {
      event.preventDefault();
      var btn = watchedForm.querySelector('button');
      btn.disabled = true;
      postForm(watchedForm)
        .then(function (data) {
          setWatchedState(!!data.watched);
          toast(data.message);
        })
        .catch(function () {
          watchedForm.submit();
        })
        .finally(function () {
          btn.disabled = false;
        });
    });
  }

  // Fayl video oxirigacha ko'rilsa — avtomatik "ko'rildi"
  if (video && watchedForm && root.getAttribute('data-is-auth') === '1') {
    video.addEventListener('ended', function () {
      var btn = watchedForm.querySelector('button');
      if (btn.getAttribute('aria-pressed') === 'true') return;
      var data = new FormData(watchedForm);
      data.append('watched', '1');
      data.append('auto', '1');
      fetch(watchedForm.action, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrf, 'X-Requested-With': 'XMLHttpRequest', Accept: 'application/json' },
        body: data,
        credentials: 'same-origin'
      })
        .then(function (res) { return res.ok ? res.json() : null; })
        .then(function (json) {
          if (json && json.watched) {
            setWatchedState(true);
            toast(json.message);
          }
        })
        .catch(function () {});
    });
  }

  /* --- "Foydali bo'ldimi?" --- */
  var feedback = root.querySelector('.js-gd-feedback');
  if (feedback) {
    var stats = feedback.querySelector('.gd-feedback__stats');
    feedback.querySelectorAll('form').forEach(function (form) {
      form.addEventListener('submit', function (event) {
        event.preventDefault();
        postForm(form)
          .then(function (data) {
            feedback.querySelectorAll('button[data-vote]').forEach(function (b) {
              var selected = (b.getAttribute('data-vote') === '1') === !!data.vote;
              b.classList.toggle('is-selected', selected);
              b.setAttribute('aria-pressed', selected ? 'true' : 'false');
            });
            if (stats && data.percent !== null && data.percent !== undefined) {
              stats.textContent = (stats.getAttribute('data-template') || '').replace('__P__', data.percent);
              stats.hidden = false;
            }
            toast(data.message);
          })
          .catch(function () {
            form.submit();
          });
      });
    });
  }
})();

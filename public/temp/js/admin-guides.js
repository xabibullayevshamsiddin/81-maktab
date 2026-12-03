/* Admin → Video qo'llanma formasi: video manbaini almashtirish va fayl hajmini oldindan tekshirish. */
(function () {
  'use strict';

  var form = document.getElementById('guide-form');
  if (!form) return;

  var maxBytes = parseInt(form.getAttribute('data-max-bytes') || '0', 10);
  var maxMb = form.getAttribute('data-max-mb') || '';
  var radios = form.querySelectorAll('input[name="video_source"]');
  var panels = form.querySelectorAll('[data-source-panel]');
  var fileInput = document.getElementById('g-file');
  var fileError = document.getElementById('g-file-error');
  var submitBtn = document.getElementById('guide-submit');
  var uploadNote = document.getElementById('guide-upload-note');

  function currentSource() {
    var checked = form.querySelector('input[name="video_source"]:checked');
    return checked ? checked.value : 'none';
  }

  function syncPanels() {
    var source = currentSource();
    panels.forEach(function (panel) {
      var active = panel.getAttribute('data-source-panel') === source;
      panel.hidden = !active;
      panel.querySelectorAll('input, textarea, select').forEach(function (el) {
        el.disabled = !active;
      });
    });
  }

  function formatMb(bytes) {
    return (bytes / 1048576).toFixed(1).replace('.0', '');
  }

  function validateFile() {
    if (!fileInput || !fileError) return true;
    fileError.hidden = true;
    fileError.textContent = '';

    var file = fileInput.files && fileInput.files[0];
    if (!file || currentSource() !== 'file') return true;

    var ext = (file.name.split('.').pop() || '').toLowerCase();
    if (ext !== 'mp4' && ext !== 'webm') {
      fileError.textContent = 'Video faqat MP4 yoki WebM formatida bo‘lishi kerak.';
      fileError.hidden = false;
      return false;
    }

    if (maxBytes > 0 && file.size > maxBytes) {
      fileError.textContent = 'Fayl hajmi ' + formatMb(file.size) + ' MB — ruxsat etilgani ' + maxMb +
        ' MB. Videoni YouTube (Unlisted) yoki Telegram kanalga joylab, «Havola» usulini tanlang.';
      fileError.hidden = false;
      return false;
    }

    return true;
  }

  radios.forEach(function (radio) {
    radio.addEventListener('change', function () {
      syncPanels();
      validateFile();
    });
  });

  if (fileInput) {
    fileInput.addEventListener('change', validateFile);
  }

  form.addEventListener('submit', function (event) {
    if (!validateFile()) {
      event.preventDefault();
      if (fileInput) fileInput.focus();
      return;
    }

    var hasUpload = currentSource() === 'file' && fileInput && fileInput.files && fileInput.files.length > 0;
    if (submitBtn) {
      submitBtn.disabled = true;
    }
    if (hasUpload && uploadNote) {
      uploadNote.hidden = false;
    }
  });

  syncPanels();
})();

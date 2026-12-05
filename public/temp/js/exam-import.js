/*
 * Fayldan savol importi — yuklash va preview sahifalari.
 * Preview formasi yuborilganda barcha savollar bitta JSON maydonga yig'iladi
 * (shared hostingdagi PHP max_input_vars cheklovidan qochish uchun).
 */
(function () {
  'use strict';

  var LETTERS = ['A', 'B', 'C', 'D', 'E', 'F'];

  function readI18n() {
    var host = document.querySelector('[data-exam-import-preview]');
    var raw = host ? host.getAttribute('data-i18n') : null;
    if (!raw) return {};
    try { return JSON.parse(raw); } catch (e) { return {}; }
  }

  /* ---------------- Yuklash sahifasi ---------------- */
  function initUpload(root) {
    var form = root.querySelector('[data-ei-upload-form]');
    var input = root.querySelector('[data-ei-file-input]');
    var zone = root.querySelector('[data-ei-dropzone]');
    var list = root.querySelector('[data-ei-file-list]');
    var loading = root.querySelector('[data-ei-loading]');
    if (!form || !input) return;

    function formatSize(bytes) {
      if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + ' MB';
      return Math.max(1, Math.round(bytes / 1024)) + ' KB';
    }

    function renderList() {
      list.innerHTML = '';
      var files = Array.prototype.slice.call(input.files || []);
      list.hidden = files.length === 0;
      files.forEach(function (file) {
        var li = document.createElement('li');
        var name = document.createElement('span');
        name.textContent = file.name;
        var size = document.createElement('span');
        size.className = 'ei-muted';
        size.textContent = formatSize(file.size);
        li.appendChild(name);
        li.appendChild(size);
        list.appendChild(li);
      });
    }

    input.addEventListener('change', renderList);

    ['dragenter', 'dragover'].forEach(function (type) {
      zone.addEventListener(type, function (event) {
        event.preventDefault();
        zone.classList.add('is-dragover');
      });
    });
    ['dragleave', 'drop'].forEach(function (type) {
      zone.addEventListener(type, function (event) {
        event.preventDefault();
        zone.classList.remove('is-dragover');
      });
    });
    zone.addEventListener('drop', function (event) {
      if (event.dataTransfer && event.dataTransfer.files && event.dataTransfer.files.length) {
        input.files = event.dataTransfer.files;
        renderList();
      }
    });

    form.addEventListener('submit', function () {
      if (!input.files || input.files.length === 0) return;
      loading.classList.add('is-visible');
      form.querySelectorAll('[data-ei-submit]').forEach(function (button) {
        button.disabled = true;
      });
    });
  }

  /* ---------------- Preview sahifasi ---------------- */
  function initPreview(root) {
    var form = root.querySelector('[data-ei-preview-form]');
    if (!form) return;

    var required = parseInt(root.getAttribute('data-required'), 10) || 0;
    var total = parseInt(root.getAttribute('data-total'), 10) || 0;
    var existing = [];
    try {
      existing = JSON.parse(root.getAttribute('data-existing') || '[]') || [];
    } catch (e) {
      existing = [];
    }

    var statsList = root.querySelector('[data-ei-stats]');
    var missingText = root.querySelector('[data-ei-missing]');
    var updatePlan = root.querySelector('[data-ei-update-plan]');
    var modeSelect = root.querySelector('[data-ei-mode]');
    var dirty = false;

    function questions() {
      return Array.prototype.slice.call(root.querySelectorAll('[data-ei-question]'));
    }

    function isIncluded(card) {
      var box = card.querySelector('[data-ei-include]');
      return !box || box.checked;
    }

    function isText(card) {
      return card.querySelector('[data-ei-type]').value === 'text';
    }

    function optionRows(card) {
      return Array.prototype.slice.call(card.querySelectorAll('[data-ei-option]'));
    }

    function editorHtml(editor) {
      var html = editor.innerHTML
        .replace(/<div class="exam-rich-table">/g, '')
        .replace(/<\/table><\/div>/g, '</table>')
        .replace(/&nbsp;/g, ' ')
        .trim();
      // Bo'sh muharrir (faqat <br>) — bo'sh matn.
      return editor.textContent.trim() === '' && html.indexOf('<table') === -1 ? '' : html;
    }

    function relabel(card) {
      optionRows(card).forEach(function (row, index) {
        var letter = LETTERS[index];
        row.setAttribute('data-letter', letter);
        row.querySelector('.ei-option__letter').textContent = letter + ')';
        row.querySelector('[data-ei-correct]').value = letter;
      });
      var add = card.querySelector('[data-ei-add-option]');
      if (add) add.disabled = optionRows(card).length >= LETTERS.length;
    }

    function refreshCard(card) {
      var text = isText(card);
      card.querySelector('[data-ei-options]').hidden = text;
      card.querySelector('[data-ei-mcq-tools]').hidden = text;
      card.querySelector('[data-ei-text-tools]').hidden = !text;
      card.classList.toggle('is-excluded', !isIncluded(card));

      var checked = card.querySelector('[data-ei-correct]:checked');
      optionRows(card).forEach(function (row) {
        row.classList.toggle('is-correct', row.querySelector('[data-ei-correct]') === checked);
      });
      card.classList.toggle('is-missing-answer', isIncluded(card) && !text && !checked);
    }

    function variantNumberOf(card) {
      var section = card.closest('[data-ei-variant]');
      var input = section ? section.querySelector('[data-ei-variant-number]') : null;
      if (!input || input.value === '') return null;
      return parseInt(input.value, 10) || null;
    }

    function computeStats() {
      var shared = { count: 0, points: 0 };
      var per = {};
      var mode = modeSelect ? modeSelect.value : 'append';

      if (mode === 'append') {
        existing.forEach(function (item) {
          if (item.variant === null) {
            shared.count += item.count;
            shared.points += item.points;
          } else {
            per[item.variant] = per[item.variant] || { count: 0, points: 0 };
            per[item.variant].count += item.count;
            per[item.variant].points += item.points;
          }
        });
        // Mavjud statistika umumiy savollarni har bir variantga qo'shgan holda keladi — ajratib olamiz.
        var hasVariants = existing.some(function (item) { return item.variant !== null; });
        if (hasVariants) {
          shared = { count: 0, points: 0 };
        }
      }

      var missing = 0;
      questions().forEach(function (card) {
        if (!isIncluded(card)) return;
        var points = parseInt(card.querySelector('[data-ei-points]').value, 10) || 0;
        var variant = variantNumberOf(card);
        if (variant === null) {
          shared.count += 1;
          shared.points += points;
        } else {
          per[variant] = per[variant] || { count: 0, points: 0 };
          per[variant].count += 1;
          per[variant].points += points;
        }
        if (!isText(card) && !card.querySelector('[data-ei-correct]:checked')) missing += 1;
      });

      var rows = [];
      var keys = Object.keys(per).map(Number).sort(function (a, b) { return a - b; });
      if (keys.length === 0) {
        rows.push({ label: 'Jami', count: shared.count, points: shared.points });
      } else {
        keys.forEach(function (key) {
          rows.push({ label: key + '-variant', count: per[key].count + shared.count, points: per[key].points + shared.points });
        });
      }

      return { rows: rows, missing: missing };
    }

    function renderStats() {
      var stats = computeStats();
      var planUpdate = updatePlan && updatePlan.checked;
      var pointsSet = {};
      stats.rows.forEach(function (row) { pointsSet[row.points] = true; });
      var equalPoints = Object.keys(pointsSet).length <= 1;

      statsList.innerHTML = '';
      stats.rows.forEach(function (row) {
        var li = document.createElement('li');
        var ok = planUpdate ? equalPoints : (row.count === required && row.points === total);
        li.className = ok ? 'is-ok' : 'is-bad';
        var label = document.createElement('span');
        label.textContent = row.label;
        var value = document.createElement('strong');
        var t = readI18n();
        value.textContent = t.row_meta.replace(':count', row.count).replace(':points', row.points) + (planUpdate ? '' : ' / ' + t.row_meta.replace(':count', required).replace(':points', total));
        li.appendChild(label);
        li.appendChild(value);
        statsList.appendChild(li);
      });

      var parts = [];
      var tr = readI18n();
      if (stats.missing > 0) parts.push(tr.missing_answer.replace(':count', stats.missing));
      if (planUpdate && !equalPoints) parts.push(tr.points_unequal);
      if (!planUpdate) parts.push(tr.plan_note);
      missingText.textContent = parts.join(' ');
    }

    function markDirty() {
      dirty = true;
    }

    // Muharrir tugmalari.
    root.addEventListener('mousedown', function (event) {
      var button = event.target.closest('[data-ei-toolbar] button');
      if (!button) return;
      event.preventDefault();
      document.execCommand(button.getAttribute('data-cmd'), false, null);
      markDirty();
    });

    // Joylashtirishda (paste) faqat oddiy matn — begona uslublar kirmasin.
    root.addEventListener('paste', function (event) {
      if (!event.target.closest || !event.target.closest('[data-ei-editor]')) return;
      event.preventDefault();
      var text = (event.clipboardData || window.clipboardData).getData('text/plain');
      document.execCommand('insertText', false, text);
    });

    root.addEventListener('input', function (event) {
      if (event.target.closest('[data-ei-editor]')) markDirty();
      if (event.target.matches('[data-ei-points], [data-ei-variant-number]')) {
        markDirty();
        renderStats();
      }
    });

    root.addEventListener('change', function (event) {
      if (event.target.matches('[data-ei-image-input]')) {
        var label = event.target.parentNode.querySelector('[data-ei-file-label]');
        if (label && event.target.files && event.target.files[0]) label.textContent = event.target.files[0].name;
      }
      var card = event.target.closest('[data-ei-question]');
      if (card) {
        refreshCard(card);
      }
      markDirty();
      renderStats();
    });

    root.addEventListener('click', function (event) {
      var remove = event.target.closest('[data-ei-remove-option]');
      if (remove) {
        var card = remove.closest('[data-ei-question]');
        if (optionRows(card).length <= 2) return;
        remove.closest('[data-ei-option]').remove();
        relabel(card);
        refreshCard(card);
        renderStats();
        markDirty();
        return;
      }

      var add = event.target.closest('[data-ei-add-option]');
      if (add) {
        var target = add.closest('[data-ei-question]');
        var rows = optionRows(target);
        if (rows.length >= LETTERS.length) return;
        var clone = rows[rows.length - 1].cloneNode(true);
        clone.classList.remove('is-correct');
        clone.querySelector('[data-ei-correct]').checked = false;
        clone.querySelector('[data-ei-editor]').innerHTML = '';
        clone.querySelector('[data-ei-field="option"]').value = '';
        var suggestion = clone.querySelector('.ei-suggest');
        if (suggestion) suggestion.remove();
        target.querySelector('[data-ei-options]').appendChild(clone);
        relabel(target);
        clone.querySelector('[data-ei-editor]').focus();
        markDirty();
      }
    });

    var applySuggestions = root.querySelector('[data-ei-apply-suggestions]');
    if (applySuggestions) {
      applySuggestions.addEventListener('click', function () {
        var applied = 0;
        questions().forEach(function (card) {
          var letter = card.getAttribute('data-suggested');
          if (!letter || isText(card) || card.querySelector('[data-ei-correct]:checked')) return;
          var radio = card.querySelector('[data-ei-correct][value="' + letter + '"]');
          if (radio) {
            radio.checked = true;
            refreshCard(card);
            applied += 1;
          }
        });
        renderStats();
        markDirty();
        applySuggestions.textContent = readI18n().suggestions_applied.replace(':count', applied);
      });
    }

    var filterMissing = root.querySelector('[data-ei-filter-missing]');
    var filterOn = false;
    filterMissing.addEventListener('click', function () {
      filterOn = !filterOn;
      questions().forEach(function (card) {
        card.hidden = filterOn && !card.classList.contains('is-missing-answer');
      });
      filterMissing.classList.toggle('btn-primary', filterOn);
    });

    root.querySelector('[data-ei-apply-points]').addEventListener('click', function () {
      var value = parseInt(root.querySelector('[data-ei-bulk-points]').value, 10) || 1;
      questions().forEach(function (card) {
        card.querySelector('[data-ei-points]').value = value;
      });
      renderStats();
      markDirty();
    });

    root.querySelector('[data-ei-source-points]').addEventListener('click', function () {
      questions().forEach(function (card) {
        var source = parseFloat(card.getAttribute('data-source-points'));
        if (!isNaN(source) && source > 0) {
          card.querySelector('[data-ei-points]').value = Math.max(1, Math.round(source));
        }
      });
      renderStats();
      markDirty();
    });

    root.querySelector('[data-ei-distribute]').addEventListener('click', function () {
      var target = parseInt(root.querySelector('[data-ei-distribute-total]').value, 10) || 0;
      // Har bir variant (yoki umumiy to'plam) ichida teng taqsimlanadi; qoldiq oxirgi savollarga qo'shiladi.
      var groups = {};
      questions().forEach(function (card) {
        if (!isIncluded(card)) return;
        var key = String(variantNumberOf(card));
        (groups[key] = groups[key] || []).push(card);
      });
      Object.keys(groups).forEach(function (key) {
        var cards = groups[key];
        var base = Math.max(1, Math.floor(target / cards.length));
        var remainder = Math.max(0, target - base * cards.length);
        cards.forEach(function (card, index) {
          card.querySelector('[data-ei-points]').value = base + (index >= cards.length - remainder ? 1 : 0);
        });
      });
      renderStats();
      markDirty();
    });

    form.addEventListener('submit', function () {
      var payload = { questions: {}, variants: {} };

      root.querySelectorAll('[data-ei-variant]').forEach(function (section) {
        var input = section.querySelector('[data-ei-variant-number]');
        if (input) {
          payload.variants[section.getAttribute('data-variant-index')] = { number: input.value === '' ? null : input.value };
        }
      });

      questions().forEach(function (card) {
        var key = card.getAttribute('data-key');
        var bodyEditor = card.querySelector('[data-ei-editor][data-target="body"]');
        var item = {
          include: isIncluded(card) ? 1 : 0,
          type: card.querySelector('[data-ei-type]').value,
          body: editorHtml(bodyEditor),
          points: card.querySelector('[data-ei-points]').value,
          options: {},
          correct: null,
          model_answer: card.querySelector('[data-ei-model-answer]').value,
          remove_image: card.querySelector('[data-ei-remove-image]') && card.querySelector('[data-ei-remove-image]').checked ? 1 : 0
        };
        optionRows(card).forEach(function (row) {
          var letter = row.getAttribute('data-letter');
          item.options[letter] = editorHtml(row.querySelector('[data-ei-editor]'));
          if (row.querySelector('[data-ei-correct]').checked) item.correct = letter;
        });
        payload.questions[key] = item;
      });

      root.querySelector('[data-ei-form-json]').value = JSON.stringify(payload);

      // Alohida maydonlar yuborilmaydi (max_input_vars); fayl va sozlamalar qoladi.
      form.querySelectorAll('[name^="questions["], [name^="variants["]').forEach(function (field) {
        field.disabled = true;
      });

      dirty = false;
      form.querySelectorAll('[data-ei-submit]').forEach(function (button) {
        setTimeout(function () { button.disabled = true; }, 0);
      });
    });

    window.addEventListener('beforeunload', function (event) {
      if (!dirty) return;
      event.preventDefault();
      event.returnValue = '';
    });

    questions().forEach(function (card) {
      relabel(card);
      refreshCard(card);
    });
    renderStats();
  }

  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-exam-import-upload]').forEach(initUpload);
    document.querySelectorAll('[data-exam-import-preview]').forEach(initPreview);
  });
})();

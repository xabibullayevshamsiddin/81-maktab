<style>
  .tc-card {
    background: var(--surface, rgba(255, 255, 255, 0.94));
    border: 1px solid var(--border, rgba(148, 163, 184, 0.22));
    border-radius: 20px;
    overflow: hidden;
    margin-bottom: 22px;
    display: flex;
    flex-direction: column;
  }
  .tc-head {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border, rgba(148, 163, 184, 0.16));
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
    background: linear-gradient(135deg, rgba(79, 70, 229, 0.08), rgba(14, 165, 233, 0.06));
  }
  .tc-head-title {
    margin: 0 0 2px;
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--text, #0f172a);
    display: flex;
    align-items: center;
    gap: 8px;
  }
  .tc-head-sub {
    margin: 0;
    font-size: 0.8rem;
    color: var(--muted, #64748b);
  }
  .tc-online-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    border-radius: 999px;
    font-size: 0.76rem;
    font-weight: 700;
    background: rgba(16, 185, 129, 0.14);
    color: #059669;
  }
  [data-theme="dark"] .tc-online-pill { color: #34d399; }
  .tc-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: #10b981;
    box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.25);
  }

  .tc-messages {
    height: 390px;
    overflow-y: auto;
    padding: 16px 18px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    background: rgba(148, 163, 184, 0.04);
    scroll-behavior: smooth;
  }
  .tc-msg-row {
    display: flex;
    align-items: flex-end;
    gap: 9px;
    max-width: 82%;
  }
  @media (max-width: 640px) { .tc-msg-row { max-width: 94%; } }
  .tc-msg-row.is-mine {
    margin-left: auto;
    flex-direction: row-reverse;
  }
  .tc-msg-avatar {
    width: 34px;
    height: 34px;
    border-radius: 11px;
    background: linear-gradient(135deg, #4f46e5, #0ea5e9);
    color: #fff;
    font-size: 0.8rem;
    font-weight: 800;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    overflow: hidden;
  }
  .tc-msg-avatar img { width: 100%; height: 100%; object-fit: cover; }

  .tc-bubble {
    border-radius: 16px;
    padding: 10px 13px;
    background: var(--surface, #fff);
    border: 1px solid var(--border, rgba(148, 163, 184, 0.22));
    color: var(--text, #0f172a);
    min-width: 150px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
  }
  .tc-msg-row.is-mine .tc-bubble {
    background: linear-gradient(135deg, #4f46e5, #4338ca);
    border-color: transparent;
    color: #fff;
  }
  .tc-bubble-meta {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 5px;
    font-size: 0.74rem;
  }
  .tc-author {
    font-weight: 800;
    color: #4f46e5;
  }
  [data-theme="dark"] .tc-author { color: #a5b4fc; }
  .tc-msg-row.is-mine .tc-author { color: #e0e7ff; }
  .tc-role-tag {
    font-size: 0.66rem;
    padding: 1px 6px;
    border-radius: 999px;
    background: rgba(99, 102, 241, 0.12);
    color: #4f46e5;
    font-weight: 700;
    margin-left: 4px;
  }
  [data-theme="dark"] .tc-role-tag { color: #c7d2fe; background: rgba(99, 102, 241, 0.24); }
  .tc-msg-row.is-mine .tc-role-tag { background: rgba(255, 255, 255, 0.18); color: #fff; }

  .tc-reply-quote {
    padding: 5px 9px;
    border-left: 3px solid #6366f1;
    border-radius: 6px;
    background: rgba(99, 102, 241, 0.08);
    font-size: 0.75rem;
    margin-bottom: 6px;
  }
  .tc-msg-row.is-mine .tc-reply-quote {
    border-left-color: #c7d2fe;
    background: rgba(255, 255, 255, 0.14);
  }
  .tc-reply-quote strong { display: block; font-size: 0.72rem; }

  .tc-body {
    font-size: 0.88rem;
    line-height: 1.45;
    white-space: pre-wrap;
    word-break: break-word;
  }

  .tc-voice-wrap {
    margin-top: 6px;
    display: flex;
    flex-direction: column;
    gap: 4px;
  }
  .tc-voice-label {
    font-size: 0.72rem;
    font-weight: 700;
    opacity: 0.85;
    display: inline-flex;
    align-items: center;
    gap: 5px;
  }
  .tc-voice-player {
    width: 240px;
    max-width: 100%;
    height: 36px;
    border-radius: 999px;
  }

  .tc-bubble-foot {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 8px;
    margin-top: 5px;
    font-size: 0.7rem;
    opacity: 0.75;
  }
  .tc-msg-action {
    border: none;
    background: transparent;
    color: inherit;
    padding: 2px 5px;
    border-radius: 6px;
    cursor: pointer;
    font-size: 0.72rem;
    opacity: 0.75;
  }
  .tc-msg-action:hover { opacity: 1; background: rgba(148, 163, 184, 0.18); }

  /* Reply preview & Recording bars */
  .tc-bar {
    padding: 8px 16px;
    border-top: 1px solid var(--border, rgba(148, 163, 184, 0.16));
    display: none;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    font-size: 0.82rem;
    flex-wrap: wrap;
  }
  .tc-bar.is-visible { display: flex; }
  .tc-bar--reply { background: rgba(99, 102, 241, 0.08); }
  .tc-bar--rec { background: rgba(239, 68, 68, 0.09); }
  .tc-bar--preview { background: rgba(16, 185, 129, 0.08); }

  .tc-rec-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: #ef4444;
    display: inline-block;
    animation: tcPulse 1s infinite;
  }
  @keyframes tcPulse {
    0%, 100% { opacity: 1; transform: scale(1); }
    50% { opacity: 0.4; transform: scale(0.82); }
  }

  /* Composer */
  .tc-composer {
    padding: 12px 16px;
    border-top: 1px solid var(--border, rgba(148, 163, 184, 0.18));
    display: flex;
    align-items: flex-end;
    gap: 8px;
    background: var(--surface, rgba(255, 255, 255, 0.96));
  }
  .tc-input {
    flex: 1 1 auto;
    min-height: 42px;
    max-height: 120px;
    padding: 10px 14px;
    border-radius: 14px;
    border: 1px solid var(--border, rgba(148, 163, 184, 0.32));
    background: rgba(148, 163, 184, 0.06);
    color: var(--text, #0f172a);
    font-size: 0.88rem;
    resize: none;
    line-height: 1.35;
  }
  .tc-input:focus { outline: none; border-color: #6366f1; }
  .tc-icon-btn {
    width: 42px;
    height: 42px;
    border-radius: 13px;
    border: 1px solid var(--border, rgba(148, 163, 184, 0.28));
    background: transparent;
    color: var(--text, #1e293b);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    flex-shrink: 0;
    font-size: 1rem;
    transition: all 0.18s ease;
  }
  .tc-icon-btn:hover { border-color: #6366f1; color: #4f46e5; }
  .tc-icon-btn--mic.is-recording {
    background: #ef4444;
    border-color: #ef4444;
    color: #fff;
  }
  .tc-icon-btn--send {
    background: linear-gradient(135deg, #4f46e5, #6366f1);
    border-color: transparent;
    color: #fff;
  }
  .tc-icon-btn--send:hover { color: #fff; filter: brightness(1.06); }
  .tc-icon-btn:disabled { opacity: 0.5; cursor: not-allowed; }
  .tc-status-err {
    padding: 6px 16px;
    font-size: 0.8rem;
    color: #dc2626;
    display: none;
  }
  .tc-status-err.is-visible { display: block; }
</style>

<section class="tc-card" id="td-chat"
  data-messages-url="{{ route('teacher.chat.messages') }}"
  data-store-url="{{ route('teacher.chat.store') }}"
  data-destroy-base="{{ url('teacher-dashboard/chat/messages') }}"
  data-csrf="{{ csrf_token() }}">
  <div class="tc-head">
    <div>
      <h2 class="tc-head-title">
        <i class="fa-solid fa-comments" style="color:#4f46e5;"></i>
        Ustozlar Chati (Matn va Ovozli xabar)
      </h2>
      <p class="tc-head-sub">Faqat maktab ustozlari va rahbariyat uchun yopiq muloqot xonasi — o‘quvchilarga ko‘rinmaydi.</p>
    </div>
    <span class="tc-online-pill">
      <span class="tc-dot"></span>
      <span id="tc-colleagues-count">{{ $teacherColleaguesCount ?? 0 }}</span> ustoz/xodim
    </span>
  </div>

  @if(! ($teacherChatReady ?? true))
    <div style="padding:20px;color:#b45309;font-size:0.88rem;">
      Ustozlar chati jadvali hali migratsiya qilinmagan.
    </div>
  @else
    <div class="tc-messages" id="tc-messages-box" aria-live="polite">
      <div class="td-empty" id="tc-empty-state">
        <i class="fa-regular fa-comments"></i>
        Xabarlar yuklanmoqda...
      </div>
    </div>

    {{-- Reply preview bar --}}
    <div class="tc-bar tc-bar--reply" id="tc-reply-bar">
      <div>
        <strong id="tc-reply-author"></strong>:
        <span id="tc-reply-preview" style="color:var(--muted);"></span>
      </div>
      <button type="button" class="td-btn-xs" id="tc-reply-cancel">
        <i class="fa-solid fa-xmark"></i> Bekor
      </button>
    </div>

    {{-- Active recording bar --}}
    <div class="tc-bar tc-bar--rec" id="tc-rec-bar">
      <div style="display:flex;align-items:center;gap:8px;font-weight:700;color:#dc2626;">
        <span class="tc-rec-dot"></span>
        <span>Ovoz yozilmoqda...</span>
        <span id="tc-rec-timer" style="font-variant-numeric:tabular-nums;">0:00</span>
      </div>
      <div style="display:flex;gap:6px;flex-wrap:wrap;">
        <button type="button" class="td-btn-xs td-btn-xs--danger" id="tc-rec-cancel">
          <i class="fa-solid fa-trash"></i> Bekor
        </button>
        <button type="button" class="td-btn-xs" id="tc-rec-stop">
          <i class="fa-solid fa-stop"></i> To‘xtatib eshitish
        </button>
        <button type="button" class="td-btn-xs td-btn-xs--success" id="tc-rec-send-now">
          <i class="fa-solid fa-paper-plane"></i> Darhol yuborish
        </button>
      </div>
    </div>

    {{-- Voice preview bar (before sending) --}}
    <div class="tc-bar tc-bar--preview" id="tc-preview-bar">
      <div style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;flex:1;">
        <span style="font-weight:700;color:#059669;"><i class="fa-solid fa-microphone"></i> Ovoz tayyor (<span id="tc-preview-dur">0:00</span>)</span>
        <audio id="tc-preview-audio" controls style="height:34px;max-width:230px;"></audio>
      </div>
      <div style="display:flex;gap:6px;">
        <button type="button" class="td-btn-xs td-btn-xs--danger" id="tc-preview-discard">
          <i class="fa-solid fa-trash"></i> O‘chirish
        </button>
        <button type="button" class="td-btn-xs td-btn-xs--primary" id="tc-preview-send">
          <i class="fa-solid fa-paper-plane"></i> Yuborish
        </button>
      </div>
    </div>

    <div class="tc-status-err" id="tc-error-bar"></div>

    {{-- Composer --}}
    <div class="tc-composer">
      <input type="file" id="tc-audio-file-input" accept="audio/*,.webm,.ogg,.mp3,.m4a,.wav" style="display:none;">
      <button type="button" class="tc-icon-btn tc-icon-btn--mic" id="tc-mic-btn" title="Ovozli xabar yozish">
        <i class="fa-solid fa-microphone"></i>
      </button>
      <button type="button" class="tc-icon-btn" id="tc-upload-audio-btn" title="Tayyor audio fayl yuklash">
        <i class="fa-solid fa-paperclip"></i>
      </button>
      <textarea id="tc-input" class="tc-input" rows="1" maxlength="1500"
        placeholder="Hamkasblarga xabar yozing... (Enter — yuborish, 🎤 — ovozli xabar)"></textarea>
      <button type="button" class="tc-icon-btn tc-icon-btn--send" id="tc-send-btn" title="Yuborish">
        <i class="fa-solid fa-paper-plane"></i>
      </button>
    </div>
  @endif
</section>

@if($teacherChatReady ?? true)
<script>
(function () {
  var root = document.getElementById('td-chat');
  if (!root) return;

  var messagesUrl = root.getAttribute('data-messages-url');
  var storeUrl = root.getAttribute('data-store-url');
  var destroyBase = root.getAttribute('data-destroy-base');
  var csrf = root.getAttribute('data-csrf');

  var box = document.getElementById('tc-messages-box');
  var emptyState = document.getElementById('tc-empty-state');
  var input = document.getElementById('tc-input');
  var sendBtn = document.getElementById('tc-send-btn');
  var micBtn = document.getElementById('tc-mic-btn');
  var uploadAudioBtn = document.getElementById('tc-upload-audio-btn');
  var audioFileInput = document.getElementById('tc-audio-file-input');
  var errorBar = document.getElementById('tc-error-bar');
  var colleaguesEl = document.getElementById('tc-colleagues-count');

  var replyBar = document.getElementById('tc-reply-bar');
  var replyAuthorEl = document.getElementById('tc-reply-author');
  var replyPreviewEl = document.getElementById('tc-reply-preview');
  var replyCancelBtn = document.getElementById('tc-reply-cancel');

  var recBar = document.getElementById('tc-rec-bar');
  var recTimerEl = document.getElementById('tc-rec-timer');
  var recCancelBtn = document.getElementById('tc-rec-cancel');
  var recStopBtn = document.getElementById('tc-rec-stop');
  var recSendNowBtn = document.getElementById('tc-rec-send-now');

  var previewBar = document.getElementById('tc-preview-bar');
  var previewDurEl = document.getElementById('tc-preview-dur');
  var previewAudio = document.getElementById('tc-preview-audio');
  var previewDiscardBtn = document.getElementById('tc-preview-discard');
  var previewSendBtn = document.getElementById('tc-preview-send');

  var lastId = 0;
  var renderedIds = new Set();
  var replyToId = null;
  var sending = false;

  // Voice recording state
  var mediaRecorder = null;
  var mediaStream = null;
  var recordedChunks = [];
  var recInterval = null;
  var recSeconds = 0;
  var recAutoSend = false;
  var recCancelled = false;
  var pendingVoiceBlob = null;
  var pendingVoiceDuration = 0;
  var pendingVoiceExt = 'webm';
  var previewObjectUrl = null;
  var MAX_REC_SECONDS = 120;

  function formatSec(sec) {
    sec = Math.max(0, parseInt(sec || 0, 10));
    var m = Math.floor(sec / 60);
    var s = sec % 60;
    return m + ':' + (s < 10 ? '0' + s : s);
  }

  function showError(msg) {
    if (!errorBar) return;
    if (!msg) {
      errorBar.textContent = '';
      errorBar.classList.remove('is-visible');
      return;
    }
    errorBar.textContent = msg;
    errorBar.classList.add('is-visible');
  }

  function setReply(msg) {
    replyToId = msg.id;
    replyAuthorEl.textContent = msg.user_name;
    replyPreviewEl.textContent = msg.body ? msg.body.slice(0, 70) : 'Ovozli xabar';
    replyBar.classList.add('is-visible');
    input.focus();
  }

  function clearReply() {
    replyToId = null;
    replyBar.classList.remove('is-visible');
  }

  replyCancelBtn.addEventListener('click', clearReply);

  function createMessageNode(m) {
    var row = document.createElement('div');
    row.className = 'tc-msg-row' + (m.is_mine ? ' is-mine' : '');
    row.setAttribute('data-msg-id', m.id);

    var avatar = document.createElement('div');
    avatar.className = 'tc-msg-avatar';
    if (m.avatar_url) {
      var img = document.createElement('img');
      img.src = m.avatar_url;
      img.alt = m.user_name;
      avatar.appendChild(img);
    } else {
      avatar.textContent = m.user_initial || 'U';
    }
    row.appendChild(avatar);

    var bubble = document.createElement('div');
    bubble.className = 'tc-bubble';

    var meta = document.createElement('div');
    meta.className = 'tc-bubble-meta';
    var nameWrap = document.createElement('div');
    var authorSpan = document.createElement('span');
    authorSpan.className = 'tc-author';
    authorSpan.textContent = m.user_name;
    nameWrap.appendChild(authorSpan);

    if (m.role_label) {
      var roleTag = document.createElement('span');
      roleTag.className = 'tc-role-tag';
      roleTag.textContent = m.role_label;
      nameWrap.appendChild(roleTag);
    }
    meta.appendChild(nameWrap);
    bubble.appendChild(meta);

    if (m.reply_to) {
      var quote = document.createElement('div');
      quote.className = 'tc-reply-quote';
      var qAuthor = document.createElement('strong');
      qAuthor.textContent = m.reply_to.user_name;
      var qText = document.createElement('span');
      qText.textContent = m.reply_to.preview;
      quote.appendChild(qAuthor);
      quote.appendChild(qText);
      bubble.appendChild(quote);
    }

    if (m.body) {
      var bodyEl = document.createElement('div');
      bodyEl.className = 'tc-body';
      bodyEl.textContent = m.body;
      bubble.appendChild(bodyEl);
    }

    if (m.has_voice && m.voice_url) {
      var vWrap = document.createElement('div');
      vWrap.className = 'tc-voice-wrap';

      var vLabel = document.createElement('div');
      vLabel.className = 'tc-voice-label';
      var micIcon = document.createElement('i');
      micIcon.className = 'fa-solid fa-microphone';
      vLabel.appendChild(micIcon);
      var durText = document.createTextNode(' Ovozli xabar' + (m.voice_duration ? ' (' + formatSec(m.voice_duration) + ')' : ''));
      vLabel.appendChild(durText);
      vWrap.appendChild(vLabel);

      var audio = document.createElement('audio');
      audio.className = 'tc-voice-player';
      audio.controls = true;
      audio.preload = 'metadata';
      audio.src = m.voice_url;
      vWrap.appendChild(audio);
      bubble.appendChild(vWrap);
    }

    var foot = document.createElement('div');
    foot.className = 'tc-bubble-foot';

    var replyBtn = document.createElement('button');
    replyBtn.type = 'button';
    replyBtn.className = 'tc-msg-action';
    replyBtn.title = 'Javob berish';
    replyBtn.innerHTML = '<i class="fa-solid fa-reply"></i>';
    replyBtn.addEventListener('click', function () { setReply(m); });
    foot.appendChild(replyBtn);

    if (m.can_delete) {
      var delBtn = document.createElement('button');
      delBtn.type = 'button';
      delBtn.className = 'tc-msg-action';
      delBtn.title = 'O‘chirish';
      delBtn.innerHTML = '<i class="fa-regular fa-trash-can"></i>';
      delBtn.addEventListener('click', function () { deleteMessage(m.id, row); });
      foot.appendChild(delBtn);
    }

    var timeEl = document.createElement('span');
    timeEl.textContent = (m.time || '') + (m.date ? ' · ' + m.date : '');
    foot.appendChild(timeEl);

    bubble.appendChild(foot);
    row.appendChild(bubble);
    return row;
  }

  function appendMessages(list, forceScroll) {
    if (!Array.isArray(list) || !list.length) {
      if (renderedIds.size === 0 && emptyState) {
        emptyState.innerHTML = '<i class="fa-regular fa-comments"></i> Hozircha xabar yo‘q. Hamkasblaringizga birinchi bo‘lib yozing yoki ovozli xabar qoldiring!';
      }
      return;
    }

    if (emptyState && emptyState.parentNode) {
      emptyState.parentNode.removeChild(emptyState);
    }

    var wasNearBottom = (box.scrollHeight - box.scrollTop - box.clientHeight) < 90;
    var added = 0;

    list.forEach(function (m) {
      if (renderedIds.has(m.id)) return;
      renderedIds.add(m.id);
      box.appendChild(createMessageNode(m));
      if (m.id > lastId) lastId = m.id;
      added++;
    });

    if (added > 0 && (forceScroll || wasNearBottom)) {
      box.scrollTop = box.scrollHeight;
    }
  }

  function fetchMessages(initial) {
    var url = messagesUrl + (lastId > 0 ? ('?after=' + lastId) : '');
    fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
      .then(function (r) { return r.ok ? r.json() : null; })
      .then(function (data) {
        if (!data) return;
        if (colleaguesEl && typeof data.colleagues_count === 'number') {
          colleaguesEl.textContent = data.colleagues_count;
        }
        appendMessages(data.messages || [], !!initial);
      })
      .catch(function () {});
  }

  function deleteMessage(id, rowEl) {
    if (!confirm('Xabarni o‘chirasizmi?')) return;
    fetch(destroyBase + '/' + id, {
      method: 'DELETE',
      headers: {
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      }
    }).then(function (r) {
      if (r.ok && rowEl && rowEl.parentNode) {
        rowEl.parentNode.removeChild(rowEl);
      }
    }).catch(function () {});
  }

  function sendPayload(bodyText, voiceBlob, voiceExt, voiceDuration) {
    if (sending) return;
    var cleanBody = (bodyText || '').trim();
    if (!cleanBody && !voiceBlob) return;

    sending = true;
    sendBtn.disabled = true;
    previewSendBtn.disabled = true;
    showError('');

    var fd = new FormData();
    if (cleanBody) fd.append('body', cleanBody);
    if (replyToId) fd.append('reply_to_id', String(replyToId));
    if (voiceBlob) {
      fd.append('voice', voiceBlob, 'voice.' + (voiceExt || 'webm'));
      fd.append('voice_duration', String(voiceDuration || 0));
    }

    fetch(storeUrl, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': csrf,
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest'
      },
      body: fd
    })
      .then(function (r) {
        return r.json().then(function (d) { return { ok: r.ok, data: d }; });
      })
      .then(function (res) {
        if (!res.ok) {
          var errMsg = (res.data && res.data.message) || 'Xabar yuborilmadi. Qayta urinib ko‘ring.';
          if (res.data && res.data.errors) {
            var firstKey = Object.keys(res.data.errors)[0];
            if (firstKey && res.data.errors[firstKey][0]) errMsg = res.data.errors[firstKey][0];
          }
          showError(errMsg);
          return;
        }
        input.value = '';
        clearReply();
        clearPendingVoice();
        if (res.data && res.data.message) {
          appendMessages([res.data.message], true);
        }
      })
      .catch(function () {
        showError('Aloqa xatoligi. Internetni tekshirib qayta urinib ko‘ring.');
      })
      .finally(function () {
        sending = false;
        sendBtn.disabled = false;
        previewSendBtn.disabled = false;
      });
  }

  sendBtn.addEventListener('click', function () {
    if (pendingVoiceBlob) {
      sendPayload(input.value, pendingVoiceBlob, pendingVoiceExt, pendingVoiceDuration);
    } else {
      sendPayload(input.value, null, null, 0);
    }
  });

  input.addEventListener('keydown', function (e) {
    if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      sendBtn.click();
    }
  });

  // Voice preview helpers
  function clearPendingVoice() {
    pendingVoiceBlob = null;
    pendingVoiceDuration = 0;
    previewBar.classList.remove('is-visible');
    if (previewObjectUrl) {
      URL.revokeObjectURL(previewObjectUrl);
      previewObjectUrl = null;
    }
    previewAudio.removeAttribute('src');
  }

  previewDiscardBtn.addEventListener('click', clearPendingVoice);
  previewSendBtn.addEventListener('click', function () {
    if (pendingVoiceBlob) {
      sendPayload(input.value, pendingVoiceBlob, pendingVoiceExt, pendingVoiceDuration);
    }
  });

  // Upload existing audio file fallback
  uploadAudioBtn.addEventListener('click', function () {
    audioFileInput.click();
  });

  audioFileInput.addEventListener('change', function () {
    var file = audioFileInput.files && audioFileInput.files[0];
    audioFileInput.value = '';
    if (!file) return;
    if (file.size > 5 * 1024 * 1024) {
      showError('Audio fayl hajmi 5 MB dan oshmasligi kerak.');
      return;
    }
    clearPendingVoice();
    var parts = (file.name || '').split('.');
    pendingVoiceExt = parts.length > 1 ? parts.pop().toLowerCase() : 'mp3';
    pendingVoiceBlob = file;
    pendingVoiceDuration = 0;
    previewObjectUrl = URL.createObjectURL(file);
    previewAudio.src = previewObjectUrl;
    previewDurEl.textContent = 'fayl';
    previewAudio.onloadedmetadata = function () {
      if (isFinite(previewAudio.duration)) {
        pendingVoiceDuration = Math.round(previewAudio.duration);
        previewDurEl.textContent = formatSec(pendingVoiceDuration);
      }
    };
    previewBar.classList.add('is-visible');
    showError('');
  });

  // Live MediaRecorder voice recording
  function stopStreamTracks() {
    if (mediaStream) {
      mediaStream.getTracks().forEach(function (t) { t.stop(); });
      mediaStream = null;
    }
    if (recInterval) {
      clearInterval(recInterval);
      recInterval = null;
    }
    recBar.classList.remove('is-visible');
    micBtn.classList.remove('is-recording');
  }

  function pickSupportedAudioMime() {
    if (typeof MediaRecorder === 'undefined' || !MediaRecorder.isTypeSupported) {
      return { mime: '', ext: 'webm' };
    }
    var candidates = [
      { mime: 'audio/webm;codecs=opus', ext: 'webm' },
      { mime: 'audio/webm', ext: 'webm' },
      { mime: 'audio/mp4', ext: 'm4a' },
      { mime: 'audio/ogg;codecs=opus', ext: 'ogg' },
      { mime: 'audio/ogg', ext: 'ogg' }
    ];
    for (var i = 0; i < candidates.length; i++) {
      if (MediaRecorder.isTypeSupported(candidates[i].mime)) {
        return candidates[i];
      }
    }
    return { mime: '', ext: 'webm' };
  }

  function startRecording() {
    showError('');
    if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia || typeof MediaRecorder === 'undefined') {
      showError('Brauzeringiz mikrofon orqali yozishni qo‘llab-quvvatlamaydi (yoki HTTPS kerak). Tayyor audio fayl yuklash tugmasidan foydalaning.');
      return;
    }
    clearPendingVoice();

    navigator.mediaDevices.getUserMedia({ audio: true })
      .then(function (stream) {
        mediaStream = stream;
        recordedChunks = [];
        recSeconds = 0;
        recAutoSend = false;
        recCancelled = false;

        var picked = pickSupportedAudioMime();
        pendingVoiceExt = picked.ext;
        mediaRecorder = picked.mime
          ? new MediaRecorder(stream, { mimeType: picked.mime })
          : new MediaRecorder(stream);

        mediaRecorder.ondataavailable = function (ev) {
          if (ev.data && ev.data.size > 0) recordedChunks.push(ev.data);
        };

        mediaRecorder.onstop = function () {
          var dur = recSeconds;
          var mime = (mediaRecorder && mediaRecorder.mimeType) || picked.mime || 'audio/webm';
          stopStreamTracks();

          if (recCancelled || !recordedChunks.length) {
            return;
          }

          var blob = new Blob(recordedChunks, { type: mime });
          if (recAutoSend) {
            sendPayload(input.value, blob, pendingVoiceExt, dur);
          } else {
            pendingVoiceBlob = blob;
            pendingVoiceDuration = dur;
            previewObjectUrl = URL.createObjectURL(blob);
            previewAudio.src = previewObjectUrl;
            previewDurEl.textContent = formatSec(dur);
            previewBar.classList.add('is-visible');
          }
        };

        mediaRecorder.start(250);
        micBtn.classList.add('is-recording');
        recTimerEl.textContent = '0:00';
        recBar.classList.add('is-visible');

        recInterval = setInterval(function () {
          recSeconds++;
          recTimerEl.textContent = formatSec(recSeconds);
          if (recSeconds >= MAX_REC_SECONDS && mediaRecorder && mediaRecorder.state === 'recording') {
            mediaRecorder.stop();
          }
        }, 1000);
      })
      .catch(function () {
        showError('Mikrofonga ruxsat berilmadi. Brauzer sozlamalaridan mikrofonga ruxsat bering.');
      });
  }

  micBtn.addEventListener('click', function () {
    if (mediaRecorder && mediaRecorder.state === 'recording') {
      recAutoSend = false;
      mediaRecorder.stop();
    } else {
      startRecording();
    }
  });

  recCancelBtn.addEventListener('click', function () {
    recCancelled = true;
    if (mediaRecorder && mediaRecorder.state === 'recording') {
      mediaRecorder.stop();
    } else {
      stopStreamTracks();
    }
  });

  recStopBtn.addEventListener('click', function () {
    recAutoSend = false;
    if (mediaRecorder && mediaRecorder.state === 'recording') {
      mediaRecorder.stop();
    }
  });

  recSendNowBtn.addEventListener('click', function () {
    recAutoSend = true;
    if (mediaRecorder && mediaRecorder.state === 'recording') {
      mediaRecorder.stop();
    }
  });

  // Initial load + 4-second live polling while tab is visible
  fetchMessages(true);
  setInterval(function () {
    if (document.visibilityState === 'visible') {
      fetchMessages(false);
    }
  }, 4000);
})();
</script>
@endif

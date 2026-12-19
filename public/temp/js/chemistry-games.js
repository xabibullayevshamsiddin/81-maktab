(() => {
  'use strict';

  const stageShell = document.getElementById('chem-stage-shell');
  const root = document.getElementById('chem-game-root');
  if (!stageShell || !root) return;

  const gameSlug = stageShell.getAttribute('data-game-slug') || '';

  /* ─── Sound Engine (Web Audio API, zero external files) ─── */
  const Sound = (() => {
    let enabled = true;
    try {
      const saved = localStorage.getItem('chem_sound_enabled');
      if (saved === '0') enabled = false;
    } catch (e) {}

    let ctx = null;
    function getCtx() {
      if (!enabled) return null;
      if (!ctx) {
        const AC = window.AudioContext || window.webkitAudioContext;
        if (!AC) return null;
        ctx = new AC();
      }
      if (ctx.state === 'suspended') {
        ctx.resume().catch(() => {});
      }
      return ctx;
    }

    function tone(freq, duration, type = 'sine', gainVal = 0.08, delay = 0) {
      const c = getCtx();
      if (!c) return;
      const now = c.currentTime + delay;
      const osc = c.createOscillator();
      const g = c.createGain();
      osc.type = type;
      osc.frequency.setValueAtTime(freq, now);
      g.gain.setValueAtTime(0.0001, now);
      g.gain.exponentialRampToValueAtTime(gainVal, now + 0.015);
      g.gain.exponentialRampToValueAtTime(0.0001, now + duration);
      osc.connect(g);
      g.connect(c.destination);
      osc.start(now);
      osc.stop(now + duration + 0.02);
    }

    return {
      isEnabled: () => enabled,
      toggle() {
        enabled = !enabled;
        try {
          localStorage.setItem('chem_sound_enabled', enabled ? '1' : '0');
        } catch (e) {}
        if (enabled) this.click();
        return enabled;
      },
      click() { tone(520, 0.07, 'triangle', 0.06); },
      bubble() {
        tone(320, 0.08, 'sine', 0.06, 0);
        tone(460, 0.09, 'sine', 0.06, 0.07);
        tone(640, 0.1, 'sine', 0.06, 0.14);
      },
      success() {
        tone(523.25, 0.12, 'triangle', 0.08, 0);
        tone(659.25, 0.12, 'triangle', 0.08, 0.09);
        tone(783.99, 0.2, 'triangle', 0.09, 0.18);
      },
      victory() {
        [523.25, 659.25, 783.99, 1046.5].forEach((f, i) => tone(f, 0.2, 'triangle', 0.09, i * 0.09));
      },
      error() {
        tone(210, 0.16, 'sawtooth', 0.05, 0);
        tone(165, 0.22, 'sawtooth', 0.05, 0.11);
      },
    };
  })();

  /* ─── Top Sound & Fullscreen Buttons ─── */
  const soundBtn = document.getElementById('chem-sound-toggle');
  function syncSoundBtn() {
    if (!soundBtn) return;
    const on = Sound.isEnabled();
    soundBtn.setAttribute('aria-pressed', on ? 'true' : 'false');
    soundBtn.innerHTML = on
      ? '<i class="fa-solid fa-volume-high" aria-hidden="true"></i><span>Ovoz yoqilgan</span>'
      : '<i class="fa-solid fa-volume-xmark" aria-hidden="true"></i><span>Ovoz o‘chiq</span>';
  }
  syncSoundBtn();
  if (soundBtn) {
    soundBtn.addEventListener('click', () => {
      Sound.toggle();
      syncSoundBtn();
    });
  }

  const fsBtn = document.getElementById('chem-fullscreen-btn');
  if (fsBtn) {
    fsBtn.addEventListener('click', () => {
      if (!document.fullscreenElement) {
        if (stageShell.requestFullscreen) stageShell.requestFullscreen().catch(() => {});
      } else if (document.exitFullscreen) {
        document.exitFullscreen().catch(() => {});
      }
    });
  }

  /* ─── Helpers ─── */
  function esc(str) {
    return String(str ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;');
  }

  function formatFormula(formula) {
    return esc(formula).replace(/(\d+)/g, '<sub>$1</sub>');
  }

  function getBest(slug) {
    try {
      return parseInt(localStorage.getItem('chem_best_' + slug) || '0', 10) || 0;
    } catch (e) {
      return 0;
    }
  }

  function saveBest(slug, score) {
    const prev = getBest(slug);
    if (score > prev) {
      try {
        localStorage.setItem('chem_best_' + slug, String(score));
      } catch (e) {}
      return score;
    }
    return prev;
  }

  function shuffle(arr) {
    const copy = arr.slice();
    for (let i = copy.length - 1; i > 0; i--) {
      const j = Math.floor(Math.random() * (i + 1));
      const tmp = copy[i];
      copy[i] = copy[j];
      copy[j] = tmp;
    }
    return copy;
  }

  function gcd(a, b) {
    let x = Math.abs(a);
    let y = Math.abs(b);
    while (y) {
      const t = y;
      y = x % y;
      x = t;
    }
    return x || 1;
  }

  function arrayGcd(nums) {
    return nums.reduce((acc, n) => gcd(acc, n), nums[0] || 1);
  }

  /* =========================================================================
     GAME 1: VIRTUAL KIMYO LABORATORIYASI (kimyo-laboratoriya)
     ========================================================================= */
  function initChemistryLab() {
    const REAGENTS = [
      { id: 'NaOH', formula: 'NaOH', name: 'Natriy gidroksid', color: '#bae6fd' },
      { id: 'HCl', formula: 'HCl', name: 'Xlorid kislota', color: '#e0f2fe' },
      { id: 'NaHCO3', formula: 'NaHCO3', name: 'Osh sodasi', color: '#f1f5f9' },
      { id: 'CH3COOH', formula: 'CH3COOH', name: 'Sirka kislota', color: '#fef9c3' },
      { id: 'CuSO4', formula: 'CuSO4', name: 'Mis(II) sulfat', color: '#38bdf8' },
      { id: 'PbNO3', formula: 'Pb(NO3)2', name: 'Qo‘rg‘oshin nitrat', color: '#e2e8f0' },
      { id: 'KI', formula: 'KI', name: 'Kaliy yodid', color: '#f8fafc' },
      { id: 'AgNO3', formula: 'AgNO3', name: 'Kumush nitrat', color: '#e2e8f0' },
      { id: 'NaCl', formula: 'NaCl', name: 'Osh tuzi', color: '#f1f5f9' },
      { id: 'Zn', formula: 'Zn', name: 'Rux metali', color: '#94a3b8' },
      { id: 'CaCO3', formula: 'CaCO3', name: 'Ohaktosh (bo‘r)', color: '#f8fafc' },
      { id: 'Na', formula: 'Na', name: 'Natriy metali', color: '#cbd5e1' },
      { id: 'H2O', formula: 'H2O', name: 'Suv', color: '#7dd3fc' },
      { id: 'Mg', formula: 'Mg', name: 'Magniy lentasi', color: '#d1d5db' },
      { id: 'O2', formula: 'O2', name: 'Kislorod gazi', color: '#93c5fd' },
      { id: 'H2', formula: 'H2', name: 'Vodorod gazi', color: '#dbeafe' },
      { id: 'Fe', formula: 'Fe', name: 'Temir mix', color: '#64748b' },
      { id: 'FeCl3', formula: 'FeCl3', name: 'Temir(III) xlorid', color: '#f59e0b' },
      { id: 'NH3', formula: 'NH3', name: 'Ammiak gazi', color: '#e0e7ff' },
      { id: 'BaCl2', formula: 'BaCl2', name: 'Bariy xlorid', color: '#e2e8f0' },
      { id: 'H2SO4', formula: 'H2SO4', name: 'Sulfat kislota', color: '#cbd5e1' },
      { id: 'CaO', formula: 'CaO', name: 'So‘ndirilmagan ohak', color: '#f1f5f9' },
      { id: 'H2O2', formula: 'H2O2', name: 'Vodorod peroksid', color: '#bae6fd' },
      { id: 'MnO2', formula: 'MnO2', name: 'Marganets(IV) oksid', color: '#334155' },
    ];

    const REACTIONS = [
      {
        pair: ['NaOH', 'HCl'],
        name: 'Neytrallanish reaksiyasi',
        eq: 'NaOH + HCl → NaCl + H2O',
        effect: 'heat',
        liquid: '#93c5fd',
        precip: null,
        desc: 'Kuchli ishqor va kuchli kislota reaksiyaga kirishib osh tuzi (NaCl), suv va issiqlik hosil qiladi.',
        mission: 'Osh tuzi (NaCl) va suv olish uchun neytrallanish reaksiyasini o‘tkazing.',
        hint: 'Kuchli ishqor (NaOH) + kislota (HCl).',
      },
      {
        pair: ['NaHCO3', 'CH3COOH'],
        name: 'Uy vulkani (CO₂ ajralishi)',
        eq: 'NaHCO3 + CH3COOH → CH3COONa + H2O + CO2↑',
        effect: 'gas',
        liquid: '#fde68a',
        precip: null,
        desc: 'Osh sodasiga sirka qo‘shilganda shiddatli ko‘piklanib karbonat angidrid (CO₂) gazi chiqadi.',
        mission: 'Osh sodasidan ko‘pikli «vulkan» hosil qilib CO₂ gazini ajratib oling.',
        hint: 'Osh sodasi (NaHCO₃) + sirka kislota (CH₃COOH).',
      },
      {
        pair: ['PbNO3', 'KI'],
        name: '«Oltin yomg‘ir» cho‘kmasi',
        eq: 'Pb(NO3)2 + 2KI → PbI2↓ + 2KNO3',
        effect: 'precipitate',
        liquid: '#fef08a',
        precip: '#eab308',
        desc: 'Ikkita rangsiz eritma qo‘shilishi bilan yorqin oltin-sariq qo‘rg‘oshin(II) yodid (PbI₂) kristallari cho‘kadi!',
        mission: 'Mashhur yorqin sariq «Oltin yomg‘ir» (PbI₂↓) cho‘kmasini hosil qiling.',
        hint: 'Qo‘rg‘oshin nitrat + kaliy yodid.',
      },
      {
        pair: ['CuSO4', 'NaOH'],
        name: 'Havorang jelatinasimon cho‘kma',
        eq: 'CuSO4 + 2NaOH → Cu(OH)2↓ + Na2SO4',
        effect: 'precipitate',
        liquid: '#60a5fa',
        precip: '#1d4ed8',
        desc: 'Mis(II) sulfat eritmasiga ishqor quyilganda chiroyli to‘q ko‘k Cu(OH)₂ cho‘kmasi tushadi.',
        mission: 'To‘q ko‘k mis(II) gidroksid — Cu(OH)₂↓ cho‘kmasini oling.',
        hint: 'Mis(II) sulfat + natriy gidroksid.',
      },
      {
        pair: ['AgNO3', 'NaCl'],
        name: 'Tvorogsimon oq cho‘kma (Xlorid testi)',
        eq: 'AgNO3 + NaCl → AgCl↓ + NaNO3',
        effect: 'precipitate',
        liquid: '#e2e8f0',
        precip: '#ffffff',
        desc: 'Kumush nitrat xlorid ionlarini aniqlashning sifat reaksiyasi: quyuq oq AgCl cho‘kmasi hosil bo‘ladi.',
        mission: 'Xlorid ionini aniqlab, oq kumush xlorid (AgCl↓) cho‘kmasini oling.',
        hint: 'Kumush nitrat + osh tuzi.',
      },
      {
        pair: ['Zn', 'HCl'],
        name: 'Vodorod gazi olish',
        eq: 'Zn + 2HCl → ZnCl2 + H2↑',
        effect: 'gas',
        liquid: '#cbd5e1',
        precip: null,
        desc: 'Rux metali xlorid kislotada erib, eng yengil gaz — vodorod (H₂) pufakchalarini chiqaradi.',
        mission: 'Laboratoriyada metal va kislotadan vodorod (H₂↑) gazini oling.',
        hint: 'Rux metali (Zn) + xlorid kislota (HCl).',
      },
      {
        pair: ['CaCO3', 'HCl'],
        name: 'Ohaktoshning kislotada erishi',
        eq: 'CaCO3 + 2HCl → CaCl2 + H2O + CO2↑',
        effect: 'gas',
        liquid: '#e0f2fe',
        precip: null,
        desc: 'Bo‘r yoki marmar kislota bilan ta’sirlashib jadal ravishda CO₂ gazini ajratadi.',
        mission: 'Ohaktosh (bo‘r) ustiga kislota quyib CO₂ gazini chiqaring.',
        hint: 'Ohaktosh (CaCO₃) + xlorid kislota (HCl).',
      },
      {
        pair: ['Na', 'H2O'],
        name: 'Natriyning suv bilan shiddatli reaksiyasi',
        eq: '2Na + 2H2O → 2NaOH + H2↑',
        effect: 'heat',
        liquid: '#f472b6',
        precip: null,
        desc: 'Faol ishqoriy metal natriy suv yuzasida shiddat bilan harakatlanib issiqlik va vodorod chiqaradi.',
        mission: 'Ishqoriy metalni suvga tashlab natriy gidroksid va H₂ hosil qiling.',
        hint: 'Natriy metali (Na) + suv (H₂O).',
      },
      {
        pair: ['Fe', 'CuSO4'],
        name: 'Temir mix ustida mis qoplanishi',
        eq: 'Fe + CuSO4 → FeSO4 + Cu↓',
        effect: 'precipitate',
        liquid: '#86efac',
        precip: '#c2410c',
        desc: 'Temir misdan faolroq bo‘lgani uchun uni tuzdan siqib chiqaradi: eritma yashil tusga kiradi, qizil mis cho‘kadi.',
        mission: 'O‘rin olish reaksiyasi bilan qizil mis (Cu↓) ajratib oling.',
        hint: 'Temir (Fe) + mis(II) sulfat (CuSO₄).',
      },
      {
        pair: ['FeCl3', 'NaOH'],
        name: 'Qo‘ng‘ir zangsimon cho‘kma',
        eq: 'FeCl3 + 3NaOH → Fe(OH)3↓ + 3NaCl',
        effect: 'precipitate',
        liquid: '#fed7aa',
        precip: '#9a3412',
        desc: 'Temir(III) xlorid eritmasiga ishqor qo‘shilganda qo‘ng‘ir-qizil Fe(OH)₃ cho‘kmasi tushadi.',
        mission: 'Qo‘ng‘ir rangli temir(III) gidroksid — Fe(OH)₃↓ cho‘kmasini oling.',
        hint: 'Temir(III) xlorid + natriy gidroksid.',
      },
      {
        pair: ['BaCl2', 'H2SO4'],
        name: 'Sulfat ioniga sifat reaksiya',
        eq: 'BaCl2 + H2SO4 → BaSO4↓ + 2HCl',
        effect: 'precipitate',
        liquid: '#f1f5f9',
        precip: '#ffffff',
        desc: 'Kislotalarda ham erimaydigan oppoq bariy sulfat (BaSO₄) cho‘kmasi tushadi.',
        mission: 'Sulfat ionini aniqlab, erimaydigan oq BaSO₄↓ cho‘kmasini oling.',
        hint: 'Bariy xlorid + sulfat kislota.',
      },
      {
        pair: ['H2O2', 'MnO2'],
        name: 'Katalitik kislorod favvorasi',
        eq: '2H2O2 →(MnO2) 2H2O + O2↑',
        effect: 'gas',
        liquid: '#bae6fd',
        precip: null,
        desc: 'Marganets(IV) oksid katalizator sifatida vodorod peroksidni tez parchalab sof kislorod (O₂) chiqaradi!',
        mission: 'Katalizator yordamida vodorod peroksiddan sof O₂↑ gazini oling.',
        hint: 'Vodorod peroksid (H₂O₂) + MnO₂ katalizatori.',
      },
      {
        pair: ['Mg', 'O2'],
        name: 'Ko‘zni qamashtiruvchi magniy yonishi',
        eq: '2Mg + O2 → 2MgO',
        effect: 'heat',
        liquid: '#fef9c3',
        precip: '#ffffff',
        desc: 'Magniy kislorodda ko‘zni qamashtiruvchi oq alanga bilan yonib, magniy oksid kukuniga aylanadi.',
      },
      {
        pair: ['H2', 'O2'],
        name: 'Suv sintezi',
        eq: '2H2 + O2 → 2H2O',
        effect: 'heat',
        liquid: '#38bdf8',
        precip: null,
        desc: 'Vodorod va kislorod birikib katta energiya ajratish bilan toza suv molekulalarini hosil qiladi.',
      },
      {
        pair: ['NH3', 'HCl'],
        name: '«Olovsiz tutun» reaksiyasi',
        eq: 'NH3 + HCl → NH4Cl',
        effect: 'gas',
        liquid: '#e2e8f0',
        precip: '#f8fafc',
        desc: 'Ikki rangsiz gaz uchrashganda kolba quyuq oq ammoniy xlorid (NH₄Cl) tutuniga to‘ladi!',
      },
      {
        pair: ['CaO', 'H2O'],
        name: 'Ohakni so‘ndirish (ekzotermik)',
        eq: 'CaO + H2O → Ca(OH)2',
        effect: 'heat',
        liquid: '#f8fafc',
        precip: '#e2e8f0',
        desc: 'Qurilishda ishlatiladigan ohak suv bilan qizib, so‘ndirilgan ohak — Ca(OH)₂ ga aylanadi.',
      },
      {
        pair: ['Zn', 'H2SO4'],
        name: 'Rux va sulfat kislota reaksiyasi',
        eq: 'Zn + H2SO4 → ZnSO4 + H2↑',
        effect: 'gas',
        liquid: '#bae6fd',
        precip: null,
        desc: 'Suyultirilgan sulfat kislota rux bilan ta’sirlashib rux sulfat va vodorod gazi beradi.',
      },
      {
        pair: ['Mg', 'HCl'],
        name: 'Magniyning kislotada tez erishi',
        eq: 'Mg + 2HCl → MgCl2 + H2↑',
        effect: 'gas',
        liquid: '#e0f2fe',
        precip: null,
        desc: 'Magniy faol metal bo‘lgani uchun xlorid kislotada juda tez eriydi va ko‘p H₂ pufakchalari chiqaradi.',
      },
    ];

    const MISSIONS = REACTIONS.filter((r) => Boolean(r.mission));
    let mode = 'mission'; // 'mission' | 'sandbox'
    let missionIndex = 0;
    let score = 0;
    let selected = [];
    let discovered = new Set();
    try {
      const saved = JSON.parse(localStorage.getItem('chem_lab_discovered') || '[]');
      if (Array.isArray(saved)) saved.forEach((k) => discovered.add(k));
    } catch (e) {}

    let lastFeedback = null;
    let flaskVisual = { liquid: '#cbd5e1', effect: '', precip: null, reacting: false };
    let showHint = false;

    function keyForPair(a, b) {
      return [a, b].sort().join('+');
    }

    function findReaction(a, b) {
      const key = keyForPair(a, b);
      return REACTIONS.find((r) => keyForPair(r.pair[0], r.pair[1]) === key) || null;
    }

    function saveDiscovered() {
      try {
        localStorage.setItem('chem_lab_discovered', JSON.stringify(Array.from(discovered)));
      } catch (e) {}
    }

    function toggleReagent(id) {
      Sound.click();
      const idx = selected.indexOf(id);
      if (idx >= 0) {
        selected.splice(idx, 1);
      } else {
        if (selected.length >= 2) selected.shift();
        selected.push(id);
      }
      render();
    }

    function mixReagents() {
      if (selected.length < 2) return;
      const rx = findReaction(selected[0], selected[1]);
      if (!rx) {
        Sound.error();
        flaskVisual = { liquid: '#94a3b8', effect: '', precip: null, reacting: true };
        lastFeedback = {
          type: 'error',
          title: 'Reaksiya sodir bo‘lmadi',
          eq: selected.map((id) => REAGENTS.find((x) => x.id === id)?.formula || id).join(' + ') + ' → o‘zgarishsiz',
          desc: 'Bu ikki modda oddiy sharoitda o‘zaro ta’sirlashmaydi. Boshqa juftlikni sinab ko‘ring!',
        };
        render();
        return;
      }

      const rxKey = keyForPair(rx.pair[0], rx.pair[1]);
      const isNew = !discovered.has(rxKey);
      discovered.add(rxKey);
      saveDiscovered();

      flaskVisual = { liquid: rx.liquid, effect: rx.effect, precip: rx.precip, reacting: true };

      if (mode === 'mission') {
        const target = MISSIONS[missionIndex];
        const targetKey = keyForPair(target.pair[0], target.pair[1]);
        if (rxKey === targetKey) {
          Sound.victory();
          score += showHint ? 60 : 100;
          saveBest(gameSlug, score);
          lastFeedback = {
            type: 'success',
            title: 'Missiya bajarildi! + ' + (showHint ? '60' : '100') + ' ball — ' + rx.name,
            eq: rx.eq,
            desc: rx.desc,
            missionComplete: true,
          };
          showHint = false;
        } else {
          Sound.bubble();
          score += isNew ? 25 : 0;
          saveBest(gameSlug, score);
          lastFeedback = {
            type: 'info',
            title: 'Real reaksiya kashf qilindi (' + rx.name + '), ammo bu joriy missiya emas!',
            eq: rx.eq,
            desc: rx.desc,
          };
        }
      } else {
        Sound.bubble();
        if (isNew) {
          score += 50;
          saveBest(gameSlug, score);
        }
        lastFeedback = {
          type: 'success',
          title: (isNew ? 'Yangi kashfiyot! +50 ball — ' : '') + rx.name,
          eq: rx.eq,
          desc: rx.desc,
        };
      }

      render();
    }

    function nextMission() {
      Sound.click();
      missionIndex = (missionIndex + 1) % MISSIONS.length;
      selected = [];
      showHint = false;
      lastFeedback = null;
      flaskVisual = { liquid: '#cbd5e1', effect: '', precip: null, reacting: false };
      render();
    }

    function render() {
      const target = MISSIONS[missionIndex];
      const slot1 = REAGENTS.find((r) => r.id === selected[0]);
      const slot2 = REAGENTS.find((r) => r.id === selected[1]);
      const best = getBest(gameSlug);
      const effectClass = flaskVisual.effect ? 'effect-' + flaskVisual.effect : '';
      const reactClass = flaskVisual.reacting ? 'is-reacting' : '';

      const discoveredCards = REACTIONS
        .filter((r) => discovered.has(keyForPair(r.pair[0], r.pair[1])))
        .map((r) => `<div class="chem-journal-pill"><strong>${esc(r.name)}</strong><span>${formatFormula(r.eq)}</span></div>`)
        .join('');

      root.innerHTML = `
        <div class="chem-hud">
          <div class="chem-tabs" role="tablist">
            <button type="button" class="chem-tab-btn ${mode === 'mission' ? 'is-active' : ''}" data-lab-mode="mission">
              <i class="fa-solid fa-bullseye" aria-hidden="true"></i> Missiya (${missionIndex + 1}/${MISSIONS.length})
            </button>
            <button type="button" class="chem-tab-btn ${mode === 'sandbox' ? 'is-active' : ''}" data-lab-mode="sandbox">
              <i class="fa-solid fa-flask" aria-hidden="true"></i> Erkin tajriba
            </button>
          </div>
          <div class="chem-hud-stats">
            <span class="chem-stat-pill chem-stat-pill--score"><i class="fa-solid fa-star" aria-hidden="true"></i> ${score} ball</span>
            <span class="chem-stat-pill chem-stat-pill--combo"><i class="fa-solid fa-book-open" aria-hidden="true"></i> ${discovered.size}/${REACTIONS.length} kashfiyot</span>
            <span class="chem-stat-pill chem-stat-pill--best"><i class="fa-solid fa-trophy" aria-hidden="true"></i> Rekord: ${best}</span>
          </div>
        </div>

        <div class="chem-lab-grid">
          <div class="chem-lab-bench">
            ${mode === 'mission' ? `
              <div class="chem-mission-banner">
                <div class="chem-mission-label">Missiya #${missionIndex + 1} / ${MISSIONS.length}</div>
                <p class="chem-mission-text">${esc(target.mission)}</p>
                ${showHint ? `<p class="chem-mission-hint"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i> Maslahat: ${esc(target.hint)}</p>` : ''}
              </div>
            ` : `
              <div class="chem-mission-banner">
                <div class="chem-mission-label">Erkin laboratoriya</div>
                <p class="chem-mission-text">Javondan 2 ta moddani tanlab kolbada aralashtiring va barcha ${REACTIONS.length} ta reaksiyani toping!</p>
              </div>
            `}

            <div class="chem-flask-stage ${effectClass} ${reactClass}">
              <svg class="chem-flask-svg" viewBox="0 0 200 200" aria-hidden="true">
                <defs>
                  <clipPath id="chemFlaskClip">
                    <path d="M80 30 L80 78 L36 160 Q28 176 46 176 L154 176 Q172 176 164 160 L120 78 L120 30 Z" />
                  </clipPath>
                </defs>
                <circle class="chem-glow-ring" cx="100" cy="132" r="76" fill="rgba(251, 146, 60, 0.25)" />
                <g clip-path="url(#chemFlaskClip)">
                  <rect class="chem-flask-liquid" x="20" y="${selected.length === 0 ? 180 : (selected.length === 1 ? 132 : 104)}" width="160" height="80" fill="${esc(flaskVisual.liquid)}" opacity="${selected.length === 0 && !lastFeedback ? '0.25' : '0.88'}" />
                  <ellipse class="chem-precipitate" cx="100" cy="168" rx="54" ry="12" fill="${esc(flaskVisual.precip || '#ffffff')}" />
                  <circle class="chem-bubble" cx="76" cy="138" r="6" fill="#ffffff" />
                  <circle class="chem-bubble" cx="104" cy="144" r="8" fill="#ffffff" />
                  <circle class="chem-bubble" cx="122" cy="134" r="5" fill="#ffffff" />
                </g>
                <path d="M74 26 L126 26 M80 26 L80 78 L36 160 Q28 176 46 176 L154 176 Q172 176 164 160 L120 78 L120 26" fill="none" stroke="currentColor" stroke-width="5" stroke-linecap="round" stroke-linejoin="round" opacity="0.72" />
                <line x1="60" y1="138" x2="72" y2="138" stroke="currentColor" stroke-width="3" opacity="0.45" />
                <line x1="52" y1="154" x2="66" y2="154" stroke="currentColor" stroke-width="3" opacity="0.45" />
              </svg>
            </div>

            <div class="chem-slots">
              <div class="chem-slot ${slot1 ? 'is-filled' : ''}">
                ${slot1 ? `<span>${formatFormula(slot1.formula)}</span><small>${esc(slot1.name)}</small>` : '<span>1-modda</span>'}
              </div>
              <span class="chem-slot-plus">+</span>
              <div class="chem-slot ${slot2 ? 'is-filled' : ''}">
                ${slot2 ? `<span>${formatFormula(slot2.formula)}</span><small>${esc(slot2.name)}</small>` : '<span>2-modda</span>'}
              </div>
            </div>

            <div class="chem-lab-actions">
              <button type="button" class="chem-btn chem-btn--emerald" id="chem-mix-btn" ${selected.length < 2 ? 'disabled' : ''}>
                <i class="fa-solid fa-flask-vial" aria-hidden="true"></i> Aralashtirish
              </button>
              <button type="button" class="chem-btn chem-btn--ghost" id="chem-clear-lab">
                <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Tozalash
              </button>
              ${mode === 'mission' ? `
                <button type="button" class="chem-btn chem-btn--ghost" id="chem-lab-hint">
                  <i class="fa-solid fa-lightbulb" aria-hidden="true"></i> Yordam
                </button>
              ` : ''}
            </div>

            ${lastFeedback ? `
              <div class="chem-feedback chem-feedback--${lastFeedback.type}" style="width:100%;text-align:left;">
                <strong>${esc(lastFeedback.title)}</strong>
                <p class="chem-reaction-eq" style="margin-top:6px;">${formatFormula(lastFeedback.eq)}</p>
                <p style="margin:0;">${esc(lastFeedback.desc)}</p>
                ${lastFeedback.missionComplete ? `
                  <div style="margin-top:12px;">
                    <button type="button" class="chem-btn chem-btn--primary" id="chem-next-mission">
                      Keyingi missiya <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                    </button>
                  </div>
                ` : ''}
              </div>
            ` : ''}
          </div>

          <div class="chem-shelf">
            <h3 class="chem-shelf-title">
              <span><i class="fa-solid fa-vials" aria-hidden="true"></i> Moddalar javoni (2 tasini tanlang)</span>
              <span style="font-size:0.8rem;color:var(--chem-muted);">${selected.length}/2 tanlandi</span>
            </h3>
            <div class="chem-reagent-grid">
              ${REAGENTS.map((r) => `
                <button
                  type="button"
                  class="chem-reagent-btn ${selected.includes(r.id) ? 'is-selected' : ''}"
                  data-reagent-id="${esc(r.id)}"
                >
                  <span class="chem-reagent-dot" style="background:${esc(r.color)};"></span>
                  <span class="chem-reagent-formula">${formatFormula(r.formula)}</span>
                  <span class="chem-reagent-name">${esc(r.name)}</span>
                </button>
              `).join('')}
            </div>

            ${discovered.size > 0 ? `
              <div class="chem-journal-list">
                <h4 class="chem-shelf-title" style="margin-bottom:8px;">
                  <span><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i> Kashf qilingan reaksiyalar (${discovered.size}/${REACTIONS.length})</span>
                </h4>
                <div class="chem-journal-items">${discoveredCards}</div>
              </div>
            ` : ''}
          </div>
        </div>
      `;

      flaskVisual.reacting = false;

      root.querySelectorAll('[data-lab-mode]').forEach((btn) => {
        btn.addEventListener('click', () => {
          Sound.click();
          mode = btn.getAttribute('data-lab-mode') || 'mission';
          selected = [];
          lastFeedback = null;
          showHint = false;
          flaskVisual = { liquid: '#cbd5e1', effect: '', precip: null, reacting: false };
          render();
        });
      });

      root.querySelectorAll('[data-reagent-id]').forEach((btn) => {
        btn.addEventListener('click', () => toggleReagent(btn.getAttribute('data-reagent-id')));
      });

      const mixBtn = document.getElementById('chem-mix-btn');
      if (mixBtn) mixBtn.addEventListener('click', mixReagents);

      const clearBtn = document.getElementById('chem-clear-lab');
      if (clearBtn) {
        clearBtn.addEventListener('click', () => {
          Sound.click();
          selected = [];
          lastFeedback = null;
          flaskVisual = { liquid: '#cbd5e1', effect: '', precip: null, reacting: false };
          render();
        });
      }

      const hintBtn = document.getElementById('chem-lab-hint');
      if (hintBtn) {
        hintBtn.addEventListener('click', () => {
          Sound.click();
          showHint = true;
          render();
        });
      }

      const nextBtn = document.getElementById('chem-next-mission');
      if (nextBtn) nextBtn.addEventListener('click', nextMission);
    }

    render();
  }

  /* =========================================================================
     GAME 2: MENDELEYEV OVCHISI (kimyo-davriy-jadval)
     ========================================================================= */
  function initPeriodicHunter() {
    const ELEMENTS = [
      { z: 1, sym: 'H', name: 'Vodorod', mass: '1.0', cat: 'nonmetal', tier: 1, clue: 'Koinotdagi eng ko‘p va eng yengil kimyoviy element.' },
      { z: 2, sym: 'He', name: 'Geliy', mass: '4.0', cat: 'noble', tier: 1, clue: 'Havo sharlarini uchirishda ishlatiladigan inert gaz.' },
      { z: 3, sym: 'Li', name: 'Litiy', mass: '6.9', cat: 'alkali', tier: 1, clue: 'Telefon va elektromobil batareyalarining asosiy metali.' },
      { z: 4, sym: 'Be', name: 'Berilliy', mass: '9.0', cat: 'alkaline', tier: 2, clue: 'Zumrad qimmatbaho toshining tarkibida uchraydi.' },
      { z: 5, sym: 'B', name: 'Bor', mass: '10.8', cat: 'nonmetal', tier: 2, clue: 'Issiqqa chidamli laboratoriya shishasi tayyorlashda qo‘shiladi.' },
      { z: 6, sym: 'C', name: 'Uglerod', mass: '12.0', cat: 'nonmetal', tier: 1, clue: 'Olmos va grafit shu bitta elementdan tuzilgan.' },
      { z: 7, sym: 'N', name: 'Azot', mass: '14.0', cat: 'nonmetal', tier: 1, clue: 'Yer atmosferasining 78% qismini tashkil qiladi.' },
      { z: 8, sym: 'O', name: 'Kislorod', mass: '16.0', cat: 'nonmetal', tier: 1, clue: 'Nafas olish va yonish jarayoni uchun zarur gaz.' },
      { z: 9, sym: 'F', name: 'Ftor', mass: '19.0', cat: 'halogen', tier: 1, clue: 'Tish pastalariga emalni mustahkamlash uchun qo‘shiladi.' },
      { z: 10, sym: 'Ne', name: 'Neon', mass: '20.2', cat: 'noble', tier: 1, clue: 'Tungi yorqin reklama chiroqlarida qizil-to‘q sariq nur beradi.' },
      { z: 11, sym: 'Na', name: 'Natriy', mass: '23.0', cat: 'alkali', tier: 1, clue: 'Osh tuzi (NaCl) tarkibidagi faol yumshoq metal.' },
      { z: 12, sym: 'Mg', name: 'Magniy', mass: '24.3', cat: 'alkaline', tier: 1, clue: 'O‘simliklardagi xlorofill markazida joylashgan element.' },
      { z: 13, sym: 'Al', name: 'Alyuminiy', mass: '27.0', cat: 'metal', tier: 1, clue: 'Samolyotsozlikda ishlatiladigan eng yengil keng tarqalgan metal.' },
      { z: 14, sym: 'Si', name: 'Kremniy', mass: '28.1', cat: 'nonmetal', tier: 1, clue: 'Kompyuter protsessorlari va qum (SiO₂) ning asosiy elementi.' },
      { z: 15, sym: 'P', name: 'Fosfor', mass: '31.0', cat: 'nonmetal', tier: 1, clue: 'Gugurt qutisi yonida va DNK tarkibida mavjud.' },
      { z: 16, sym: 'S', name: 'Oltingugurt', mass: '32.1', cat: 'nonmetal', tier: 1, clue: 'Vulqonlar atrofida uchraydigan sariq rangli metalmas.' },
      { z: 17, sym: 'Cl', name: 'Xlor', mass: '35.5', cat: 'halogen', tier: 1, clue: 'Ichimlik suvini dezinfeksiya qilishda ishlatiladigan sariq-yashil gaz.' },
      { z: 18, sym: 'Ar', name: 'Argon', mass: '39.9', cat: 'noble', tier: 2, clue: 'Cho‘g‘lanma lampochkalar ichiga to‘ldiriladigan inert gaz.' },
      { z: 19, sym: 'K', name: 'Kaliy', mass: '39.1', cat: 'alkali', tier: 1, clue: 'Banan va kartoshkada ko‘p bo‘ladigan, yurak uchun muhim element.' },
      { z: 20, sym: 'Ca', name: 'Kalsiy', mass: '40.1', cat: 'alkaline', tier: 1, clue: 'Suyak va tishlarning mustahkamligini ta’minlovchi metal.' },
      { z: 22, sym: 'Ti', name: 'Titan', mass: '47.9', cat: 'transition', tier: 2, clue: 'Kosmokema va tibbiy implantlarda ishlatiladigan juda pishiq yengil metal.' },
      { z: 24, sym: 'Cr', name: 'Xrom', mass: '52.0', cat: 'transition', tier: 2, clue: 'Zanglamas po‘latga yaltiroqlik va qattiqlik beradi.' },
      { z: 25, sym: 'Mn', name: 'Marganets', mass: '54.9', cat: 'transition', tier: 2, clue: '«Margansovka» (KMnO₄) eritmasining asosiy elementi.' },
      { z: 26, sym: 'Fe', name: 'Temir', mass: '55.8', cat: 'transition', tier: 1, clue: 'Qondagi gemoglobin tarkibida kislorod tashiydigan metal.' },
      { z: 28, sym: 'Ni', name: 'Nikel', mass: '58.7', cat: 'transition', tier: 2, clue: 'Tangalar va magnit qotishmalar tayyorlashda ishlatiladi.' },
      { z: 29, sym: 'Cu', name: 'Mis', mass: '63.5', cat: 'transition', tier: 1, clue: 'Elektr simlari uchun eng ko‘p ishlatiladigan qizg‘ish metal.' },
      { z: 30, sym: 'Zn', name: 'Rux', mass: '65.4', cat: 'transition', tier: 1, clue: 'Temirni zangdan himoyalash (galvanizatsiya) da qo‘llanadi.' },
      { z: 35, sym: 'Br', name: 'Brom', mass: '79.9', cat: 'halogen', tier: 2, clue: 'Xona haroratida suyuq holda bo‘ladigan yagona metalmas.' },
      { z: 47, sym: 'Ag', name: 'Kumush', mass: '107.9', cat: 'transition', tier: 1, clue: 'Elektr tokini eng yaxshi o‘tkazuvchi qimmatbaho metal.' },
      { z: 50, sym: 'Sn', name: 'Qalay', mass: '118.7', cat: 'metal', tier: 2, clue: 'Elektronika sxemalarini kavsharlashda (payka) ishlatiladi.' },
      { z: 53, sym: 'I', name: 'Yod', mass: '126.9', cat: 'halogen', tier: 1, clue: 'Qalqonsimon bez salomatligi va yaralarni zararsizlantirish uchun zarur.' },
      { z: 56, sym: 'Ba', name: 'Bariy', mass: '137.3', cat: 'alkaline', tier: 3, clue: 'Mushakbozlikda yorqin yashil rang beruvchi element.' },
      { z: 78, sym: 'Pt', name: 'Platina', mass: '195.1', cat: 'transition', tier: 3, clue: 'Avtomobil katalizatorlarida ishlatiladigan juda qimmatbaho metal.' },
      { z: 79, sym: 'Au', name: 'Oltin', mass: '197.0', cat: 'transition', tier: 1, clue: 'Zanglamaydigan, qadimdan zargarlikda qadrlanadigan sariq metal.' },
      { z: 80, sym: 'Hg', name: 'Simob', mass: '200.6', cat: 'transition', tier: 1, clue: 'Xona haroratida suyuq holda bo‘ladigan yagona metal.' },
      { z: 82, sym: 'Pb', name: 'Qo‘rg‘oshin', mass: '207.2', cat: 'metal', tier: 2, clue: 'Rentgen nurlaridan himoya va avtomobil akkumulyatorlarida qo‘llanadi.' },
    ];

    const CAT_LABELS = {
      nonmetal: 'Metalmas',
      alkali: 'Ishqoriy metal',
      alkaline: 'Ishqoriy-yer',
      transition: 'Oraliq metal',
      halogen: 'Galogen',
      noble: 'Inert gaz',
      metal: 'Boshqa metal',
    };

    let mode = 'sprint'; // 'sprint' | 'table'
    let tier = 1; // 1: 7-sinf, 2: 8-9-sinf, 3: hammasi
    let score = 0;
    let combo = 0;
    let lives = 3;
    let timeLeft = 60;
    let timerId = null;
    let running = false;
    let finished = false;
    let currentQ = null;
    let locked = false;
    let feedback = null;

    function pool() {
      return ELEMENTS.filter((e) => e.tier <= tier);
    }

    function stopTimer() {
      if (timerId) {
        clearInterval(timerId);
        timerId = null;
      }
    }

    function nextQuestion() {
      const list = pool();
      const target = list[Math.floor(Math.random() * list.length)];
      if (mode === 'table') {
        const askClue = Math.random() < 0.45;
        currentQ = {
          target,
          kind: askClue ? 'clue' : 'name',
          badge: askClue ? 'Fakt bo‘yicha jadvaldan toping' : 'Jadvaldan elementni toping',
          title: askClue ? target.clue : `${target.name} (Z = ${target.z})`,
          sub: askClue ? `Guruh: ${CAT_LABELS[target.cat]}` : `Pastdagi jadvaldan «${target.name}» katakchasini bosing`,
        };
      } else {
        const types = ['name_to_sym', 'clue_to_sym', 'z_to_name'];
        const kind = types[Math.floor(Math.random() * types.length)];
        const distractors = shuffle(list.filter((e) => e.z !== target.z)).slice(0, 3);
        const options = shuffle([target, ...distractors]);

        let badge = '';
        let title = '';
        let sub = '';
        if (kind === 'name_to_sym') {
          badge = 'Kimyoviy belgini toping';
          title = target.name;
          sub = `Tartib raqami: ${target.z} · ${CAT_LABELS[target.cat]}`;
        } else if (kind === 'clue_to_sym') {
          badge = 'Qiziqarli fakt';
          title = target.clue;
          sub = 'Bu qaysi kimyoviy element?';
        } else {
          badge = 'Tartib raqami bo‘yicha toping';
          title = `Z = ${target.z} (${target.sym})`;
          sub = `Nisbiy atom massasi: ${target.mass}`;
        }

        currentQ = { target, kind, badge, title, sub, options };
      }
      locked = false;
      render();
    }

    function startSprint() {
      stopTimer();
      score = 0;
      combo = 0;
      lives = 3;
      timeLeft = 60;
      running = true;
      finished = false;
      feedback = null;
      Sound.click();
      nextQuestion();
      if (mode === 'sprint') {
        timerId = setInterval(() => {
          timeLeft -= 1;
          if (timeLeft <= 0) {
            timeLeft = 0;
            endGame('Vaqt tugadi!');
          } else {
            const tEl = document.getElementById('chem-pt-timer');
            if (tEl) tEl.textContent = timeLeft + 's';
          }
        }, 1000);
      }
    }

    function endGame(reason) {
      stopTimer();
      running = false;
      finished = true;
      saveBest(gameSlug, score);
      Sound.victory();
      feedback = { type: 'info', text: `${reason} Yakuniy ball: ${score} (Rekord: ${getBest(gameSlug)})` };
      render();
    }

    function handleAnswer(z, btnEl) {
      if (locked || !currentQ) return;
      const correct = Number(z) === currentQ.target.z;

      if (correct) {
        locked = true;
        combo += 1;
        const mult = Math.min(4, 1 + Math.floor(combo / 3));
        const pts = 20 * mult;
        score += pts;
        saveBest(gameSlug, score);
        Sound.success();
        if (btnEl) btnEl.classList.add(mode === 'table' ? 'is-hit' : 'is-correct');
        feedback = {
          type: 'success',
          text: `To‘g‘ri! ${currentQ.target.sym} — ${currentQ.target.name} (Z=${currentQ.target.z}). +${pts} ball (${mult}x kombo)`,
        };
        setTimeout(() => {
          if (running) nextQuestion();
        }, 650);
      } else {
        combo = 0;
        lives -= 1;
        Sound.error();
        if (btnEl) btnEl.classList.add(mode === 'table' ? 'is-miss' : 'is-wrong');
        feedback = {
          type: 'error',
          text: `Xato! To‘g‘ri javob: ${currentQ.target.sym} — ${currentQ.target.name} (${CAT_LABELS[currentQ.target.cat]}).`,
        };
        if (lives <= 0) {
          endGame('Jonlar tugadi!');
          return;
        }
        locked = true;
        setTimeout(() => {
          if (running) nextQuestion();
        }, 950);
      }
      render();
    }

    function render() {
      const best = getBest(gameSlug);
      const list = pool();
      const mult = Math.min(4, 1 + Math.floor(combo / 3));

      root.innerHTML = `
        <div class="chem-hud">
          <div class="chem-tabs">
            <button type="button" class="chem-tab-btn ${mode === 'sprint' ? 'is-active' : ''}" data-pt-mode="sprint">
              <i class="fa-solid fa-bolt" aria-hidden="true"></i> 60s Sprint
            </button>
            <button type="button" class="chem-tab-btn ${mode === 'table' ? 'is-active' : ''}" data-pt-mode="table">
              <i class="fa-solid fa-table-cells" aria-hidden="true"></i> Jadvaldan top
            </button>
          </div>
          <div class="chem-tabs">
            <button type="button" class="chem-tab-btn ${tier === 1 ? 'is-active' : ''}" data-pt-tier="1">7-sinf</button>
            <button type="button" class="chem-tab-btn ${tier === 2 ? 'is-active' : ''}" data-pt-tier="2">8–9-sinf</button>
            <button type="button" class="chem-tab-btn ${tier === 3 ? 'is-active' : ''}" data-pt-tier="3">Olimpiada</button>
          </div>
          <div class="chem-hud-stats">
            <span class="chem-stat-pill chem-stat-pill--score"><i class="fa-solid fa-star" aria-hidden="true"></i> ${score}</span>
            <span class="chem-stat-pill chem-stat-pill--combo"><i class="fa-solid fa-fire" aria-hidden="true"></i> ${mult}x</span>
            <span class="chem-stat-pill chem-stat-pill--lives"><i class="fa-solid fa-heart" aria-hidden="true"></i> ${lives}</span>
            ${mode === 'sprint' ? `<span class="chem-stat-pill chem-stat-pill--timer"><i class="fa-solid fa-stopwatch" aria-hidden="true"></i> <span id="chem-pt-timer">${timeLeft}s</span></span>` : ''}
            <span class="chem-stat-pill chem-stat-pill--best"><i class="fa-solid fa-trophy" aria-hidden="true"></i> ${best}</span>
          </div>
        </div>

        <div class="chem-quiz-card">
          ${!running ? `
            <span class="chem-prompt-badge"><i class="fa-solid fa-atom" aria-hidden="true"></i> ${list.length} ta element tayyor</span>
            <h2 class="chem-prompt-title">${finished ? 'O‘yin yakunlandi!' : 'Mendeleyev Ovchisiga xush kelibsiz!'}</h2>
            <p class="chem-prompt-sub">
              ${finished
                ? `Siz ${score} ball to‘pladingiz. Eng yaxshi natijangiz: ${best} ball.`
                : (mode === 'sprint'
                  ? '60 soniya ichida imkon qadar ko‘p elementni toping va x4 kombo yig‘ing.'
                  : 'So‘ralgan kimyoviy elementni Mendeleyev jadvalidan aniq topib bosing.')}
            </p>
            <button type="button" class="chem-btn chem-btn--primary" id="chem-pt-start">
              <i class="fa-solid fa-play" aria-hidden="true"></i> ${finished ? 'Qayta boshlash' : 'Boshlash'}
            </button>
          ` : `
            <span class="chem-prompt-badge">${esc(currentQ.badge)}</span>
            <h2 class="chem-prompt-title">${esc(currentQ.title)}</h2>
            <p class="chem-prompt-sub">${esc(currentQ.sub)}</p>

            ${mode === 'sprint' ? `
              <div class="chem-options-grid">
                ${currentQ.options.map((opt) => `
                  <button type="button" class="chem-opt-btn" data-pt-ans="${opt.z}" ${locked ? 'disabled' : ''}>
                    <span class="chem-opt-symbol">${currentQ.kind === 'z_to_name' ? esc(opt.name) : esc(opt.sym)}</span>
                    <span class="chem-opt-sub">${currentQ.kind === 'z_to_name' ? `Z = ${opt.z}` : (currentQ.kind === 'clue_to_sym' ? esc(opt.name) : `Massa: ${opt.mass}`)}</span>
                  </button>
                `).join('')}
              </div>
            ` : `
              <div class="chem-pt-legend">
                <span class="chem-pt-legend-item"><span class="chem-pt-swatch chem-cat--nonmetal"></span>Metalmas</span>
                <span class="chem-pt-legend-item"><span class="chem-pt-swatch chem-cat--alkali"></span>Ishqoriy</span>
                <span class="chem-pt-legend-item"><span class="chem-pt-swatch chem-cat--alkaline"></span>Ishqoriy-yer</span>
                <span class="chem-pt-legend-item"><span class="chem-pt-swatch chem-cat--transition"></span>Oraliq metal</span>
                <span class="chem-pt-legend-item"><span class="chem-pt-swatch chem-cat--halogen"></span>Galogen</span>
                <span class="chem-pt-legend-item"><span class="chem-pt-swatch chem-cat--noble"></span>Inert gaz</span>
              </div>
              <div class="chem-pt-grid">
                ${list.map((el) => `
                  <button type="button" class="chem-pt-cell chem-cat--${el.cat}" data-pt-ans="${el.z}" title="${esc(el.sym)} (${el.z})">
                    <span class="chem-pt-num">${el.z}</span>
                    <span class="chem-pt-sym">${esc(el.sym)}</span>
                    <span class="chem-pt-mass">${esc(el.mass)}</span>
                  </button>
                `).join('')}
              </div>
            `}
          `}

          ${feedback ? `<div class="chem-feedback chem-feedback--${feedback.type}">${esc(feedback.text)}</div>` : ''}
        </div>
      `;

      root.querySelectorAll('[data-pt-mode]').forEach((btn) => {
        btn.addEventListener('click', () => {
          stopTimer();
          mode = btn.getAttribute('data-pt-mode') || 'sprint';
          running = false;
          finished = false;
          feedback = null;
          Sound.click();
          render();
        });
      });

      root.querySelectorAll('[data-pt-tier]').forEach((btn) => {
        btn.addEventListener('click', () => {
          stopTimer();
          tier = parseInt(btn.getAttribute('data-pt-tier') || '1', 10);
          running = false;
          finished = false;
          feedback = null;
          Sound.click();
          render();
        });
      });

      const startBtn = document.getElementById('chem-pt-start');
      if (startBtn) startBtn.addEventListener('click', startSprint);

      root.querySelectorAll('[data-pt-ans]').forEach((btn) => {
        btn.addEventListener('click', () => handleAnswer(btn.getAttribute('data-pt-ans'), btn));
      });
    }

    render();
  }

  /* =========================================================================
     GAME 3: TENGLAMA BALANS USTASI (kimyo-tenglama-ustasi)
     ========================================================================= */
  function initEquationBalancer() {
    const EQUATIONS = [
      { level: 'Oson', name: 'Suv hosil bo‘lishi', lhs: [{ f: 'H2', a: { H: 2 } }, { f: 'O2', a: { O: 2 } }], rhs: [{ f: 'H2O', a: { H: 2, O: 1 } }], sol: [2, 1, 2] },
      { level: 'Oson', name: 'Osh tuzi sintezi', lhs: [{ f: 'Na', a: { Na: 1 } }, { f: 'Cl2', a: { Cl: 2 } }], rhs: [{ f: 'NaCl', a: { Na: 1, Cl: 1 } }], sol: [2, 1, 2] },
      { level: 'Oson', name: 'Magniyning yonishi', lhs: [{ f: 'Mg', a: { Mg: 1 } }, { f: 'O2', a: { O: 2 } }], rhs: [{ f: 'MgO', a: { Mg: 1, O: 1 } }], sol: [2, 1, 2] },
      { level: 'Oson', name: 'Ammiak sintezi (Gaber)', lhs: [{ f: 'N2', a: { N: 2 } }, { f: 'H2', a: { H: 2 } }], rhs: [{ f: 'NH3', a: { N: 1, H: 3 } }], sol: [1, 3, 2] },
      { level: 'Oson', name: 'Rux va xlorid kislota', lhs: [{ f: 'Zn', a: { Zn: 1 } }, { f: 'HCl', a: { H: 1, Cl: 1 } }], rhs: [{ f: 'ZnCl2', a: { Zn: 1, Cl: 2 } }, { f: 'H2', a: { H: 2 } }], sol: [1, 2, 1, 1] },
      { level: 'Oson', name: 'Vodorod peroksid parchalanishi', lhs: [{ f: 'H2O2', a: { H: 2, O: 2 } }], rhs: [{ f: 'H2O', a: { H: 2, O: 1 } }, { f: 'O2', a: { O: 2 } }], sol: [2, 2, 1] },
      { level: 'O‘rta', name: 'Metanning yonishi', lhs: [{ f: 'CH4', a: { C: 1, H: 4 } }, { f: 'O2', a: { O: 2 } }], rhs: [{ f: 'CO2', a: { C: 1, O: 2 } }, { f: 'H2O', a: { H: 2, O: 1 } }], sol: [1, 2, 1, 2] },
      { level: 'O‘rta', name: 'Temirning zanglashi (oksidlanishi)', lhs: [{ f: 'Fe', a: { Fe: 1 } }, { f: 'O2', a: { O: 2 } }], rhs: [{ f: 'Fe2O3', a: { Fe: 2, O: 3 } }], sol: [4, 3, 2] },
      { level: 'O‘rta', name: 'Alyuminiy oksidi hosil bo‘lishi', lhs: [{ f: 'Al', a: { Al: 1 } }, { f: 'O2', a: { O: 2 } }], rhs: [{ f: 'Al2O3', a: { Al: 2, O: 3 } }], sol: [4, 3, 2] },
      { level: 'O‘rta', name: 'Temir(III) xlorid sintezi', lhs: [{ f: 'Fe', a: { Fe: 1 } }, { f: 'Cl2', a: { Cl: 2 } }], rhs: [{ f: 'FeCl3', a: { Fe: 1, Cl: 3 } }], sol: [2, 3, 2] },
      { level: 'O‘rta', name: 'Sulfat kislotaning neytrallanishi', lhs: [{ f: 'H2SO4', a: { H: 2, S: 1, O: 4 } }, { f: 'NaOH', a: { Na: 1, O: 1, H: 1 } }], rhs: [{ f: 'Na2SO4', a: { Na: 2, S: 1, O: 4 } }, { f: 'H2O', a: { H: 2, O: 1 } }], sol: [1, 2, 1, 2] },
      { level: 'O‘rta', name: 'Kalsiy gidroksid va HCl', lhs: [{ f: 'Ca(OH)2', a: { Ca: 1, O: 2, H: 2 } }, { f: 'HCl', a: { H: 1, Cl: 1 } }], rhs: [{ f: 'CaCl2', a: { Ca: 1, Cl: 2 } }, { f: 'H2O', a: { H: 2, O: 1 } }], sol: [1, 2, 1, 2] },
      { level: 'O‘rta', name: 'Mis(II) gidroksid cho‘kmasi', lhs: [{ f: 'NaOH', a: { Na: 1, O: 1, H: 1 } }, { f: 'CuSO4', a: { Cu: 1, S: 1, O: 4 } }], rhs: [{ f: 'Cu(OH)2', a: { Cu: 1, O: 2, H: 2 } }, { f: 'Na2SO4', a: { Na: 2, S: 1, O: 4 } }], sol: [2, 1, 1, 1] },
      { level: 'O‘rta', name: 'Fosfor(V) oksid sintezi', lhs: [{ f: 'P', a: { P: 1 } }, { f: 'O2', a: { O: 2 } }], rhs: [{ f: 'P2O5', a: { P: 2, O: 5 } }], sol: [4, 5, 2] },
      { level: 'Qiyin', name: 'Alyuminiy va xlorid kislota', lhs: [{ f: 'Al', a: { Al: 1 } }, { f: 'HCl', a: { H: 1, Cl: 1 } }], rhs: [{ f: 'AlCl3', a: { Al: 1, Cl: 3 } }, { f: 'H2', a: { H: 2 } }], sol: [2, 6, 2, 3] },
      { level: 'Qiyin', name: 'Bertolle tuzi parchalanishi', lhs: [{ f: 'KClO3', a: { K: 1, Cl: 1, O: 3 } }], rhs: [{ f: 'KCl', a: { K: 1, Cl: 1 } }, { f: 'O2', a: { O: 2 } }], sol: [2, 2, 3] },
      { level: 'Qiyin', name: 'Temir rudasidan temir olish', lhs: [{ f: 'Fe2O3', a: { Fe: 2, O: 3 } }, { f: 'CO', a: { C: 1, O: 1 } }], rhs: [{ f: 'Fe', a: { Fe: 1 } }, { f: 'CO2', a: { C: 1, O: 2 } }], sol: [1, 3, 2, 3] },
      { level: 'Qiyin', name: 'Propan gazining yonishi', lhs: [{ f: 'C3H8', a: { C: 3, H: 8 } }, { f: 'O2', a: { O: 2 } }], rhs: [{ f: 'CO2', a: { C: 1, O: 2 } }, { f: 'H2O', a: { H: 2, O: 1 } }], sol: [1, 5, 3, 4] },
      { level: 'Qiyin', name: 'Kaliy permanganat parchalanishi', lhs: [{ f: 'KMnO4', a: { K: 1, Mn: 1, O: 4 } }], rhs: [{ f: 'K2MnO4', a: { K: 2, Mn: 1, O: 4 } }, { f: 'MnO2', a: { Mn: 1, O: 2 } }, { f: 'O2', a: { O: 2 } }], sol: [2, 1, 1, 1] },
      { level: 'Qiyin', name: 'Ammiakning katalitik oksidlanishi', lhs: [{ f: 'NH3', a: { N: 1, H: 3 } }, { f: 'O2', a: { O: 2 } }], rhs: [{ f: 'NO', a: { N: 1, O: 1 } }, { f: 'H2O', a: { H: 2, O: 1 } }], sol: [4, 5, 4, 6] },
    ];

    let idx = 0;
    let score = 0;
    let streak = 0;
    let solvedSet = new Set();
    let coeffs = [];
    let feedback = null;
    let usedHint = false;

    function loadEquation(newIdx) {
      idx = (newIdx + EQUATIONS.length) % EQUATIONS.length;
      const eq = EQUATIONS[idx];
      coeffs = new Array(eq.lhs.length + eq.rhs.length).fill(1);
      feedback = null;
      usedHint = false;
      render();
    }

    function computeAtomCounts(eq) {
      const elements = new Set();
      eq.lhs.concat(eq.rhs).forEach((t) => Object.keys(t.a).forEach((el) => elements.add(el)));
      const left = {};
      const right = {};
      elements.forEach((el) => { left[el] = 0; right[el] = 0; });

      eq.lhs.forEach((t, i) => {
        Object.entries(t.a).forEach(([el, cnt]) => { left[el] += cnt * coeffs[i]; });
      });
      eq.rhs.forEach((t, j) => {
        const c = coeffs[eq.lhs.length + j];
        Object.entries(t.a).forEach(([el, cnt]) => { right[el] += cnt * c; });
      });

      return { elements: Array.from(elements), left, right };
    }

    function checkEquation() {
      const eq = EQUATIONS[idx];
      const { elements, left, right } = computeAtomCounts(eq);
      const allEqual = elements.every((el) => left[el] === right[el]);
      if (!allEqual) {
        streak = 0;
        Sound.error();
        const unbalanced = elements.filter((el) => left[el] !== right[el]).map((el) => `${el} (${left[el]} ≠ ${right[el]})`);
        feedback = {
          type: 'error',
          text: 'Hali tenglashmadi: ' + unbalanced.join(', ') + '. Koeffitsiyentlarni to‘g‘rilab ko‘ring.',
        };
        render();
        return;
      }

      if (arrayGcd(coeffs) > 1) {
        Sound.error();
        feedback = {
          type: 'info',
          text: 'Atomlar tenglashdi, lekin koeffitsiyentlarni eng kichik butun songa qisqartiring (EKUB > 1)!',
        };
        render();
        return;
      }

      streak += 1;
      const pts = usedHint ? 50 : (eq.level === 'Qiyin' ? 120 : (eq.level === 'O‘rta' ? 90 : 70));
      if (!solvedSet.has(idx)) {
        score += pts;
        solvedSet.add(idx);
        saveBest(gameSlug, score);
      }
      Sound.victory();
      feedback = {
        type: 'success',
        text: `Ajoyib! «${eq.name}» to‘liq va aniq tenglashtirildi! +${pts} ball.`,
        solved: true,
      };
      render();
    }

    function giveHint() {
      const eq = EQUATIONS[idx];
      const wrongIdx = eq.sol.findIndex((val, i) => coeffs[i] !== val);
      if (wrongIdx >= 0) {
        coeffs[wrongIdx] = eq.sol[wrongIdx];
        usedHint = true;
        Sound.click();
        feedback = { type: 'info', text: 'Bitta koeffitsiyent to‘g‘ri qiymatga qo‘yildi!' };
        render();
      }
    }

    function render() {
      const eq = EQUATIONS[idx];
      const { elements, left, right } = computeAtomCounts(eq);
      const best = getBest(gameSlug);

      const renderTerm = (term, pos) => `
        <div class="chem-eq-term">
          <div class="chem-coeff-ctrl">
            <button type="button" class="chem-coeff-btn" data-coeff-pos="${pos}" data-coeff-delta="-1" aria-label="Kamaytirish">−</button>
            <span class="chem-coeff-val">${coeffs[pos]}</span>
            <button type="button" class="chem-coeff-btn" data-coeff-pos="${pos}" data-coeff-delta="1" aria-label="Oshirish">+</button>
          </div>
          <span class="chem-eq-formula">${formatFormula(term.f)}</span>
        </div>
      `;

      const lhsHtml = eq.lhs.map((t, i) => renderTerm(t, i)).join('<span class="chem-eq-op">+</span>');
      const rhsHtml = eq.rhs.map((t, j) => renderTerm(t, eq.lhs.length + j)).join('<span class="chem-eq-op">+</span>');

      root.innerHTML = `
        <div class="chem-hud">
          <div class="chem-hud-stats">
            <span class="chem-stat-pill"><i class="fa-solid fa-layer-group" aria-hidden="true"></i> ${idx + 1}/${EQUATIONS.length} · ${esc(eq.level)}</span>
            <span class="chem-stat-pill chem-stat-pill--score"><i class="fa-solid fa-star" aria-hidden="true"></i> ${score} ball</span>
            <span class="chem-stat-pill chem-stat-pill--combo"><i class="fa-solid fa-fire" aria-hidden="true"></i> ${streak} seriya</span>
            <span class="chem-stat-pill chem-stat-pill--best"><i class="fa-solid fa-trophy" aria-hidden="true"></i> Rekord: ${best}</span>
          </div>
          <div class="chem-hud-stats">
            <button type="button" class="chem-btn chem-btn--ghost" id="chem-eq-prev" aria-label="Oldingi tenglama"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="chem-btn chem-btn--ghost" id="chem-eq-next" aria-label="Keyingi tenglama"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>

        <div class="chem-eq-board">
          <div style="text-align:center;">
            <span class="chem-prompt-badge">${esc(eq.level)} daraja</span>
            <h2 class="chem-prompt-title">${esc(eq.name)}</h2>
          </div>

          <div class="chem-eq-row">
            ${lhsHtml}
            <span class="chem-eq-op">→</span>
            ${rhsHtml}
          </div>

          <div class="chem-balance-grid">
            ${elements.map((el) => {
              const balanced = left[el] === right[el];
              return `
                <div class="chem-balance-card ${balanced ? 'is-balanced' : ''}">
                  <span class="chem-balance-el">${esc(el)}</span>
                  <span class="chem-balance-counts">
                    Chap: ${left[el]} ${balanced ? '=' : '≠'} O‘ng: ${right[el]}
                    <i class="fa-solid ${balanced ? 'fa-circle-check' : 'fa-scale-unbalanced'}" aria-hidden="true"></i>
                  </span>
                </div>
              `;
            }).join('')}
          </div>

          <div class="chem-lab-actions">
            <button type="button" class="chem-btn chem-btn--orange" id="chem-eq-check">
              <i class="fa-solid fa-check-double" aria-hidden="true"></i> Tekshirish
            </button>
            <button type="button" class="chem-btn chem-btn--ghost" id="chem-eq-hint">
              <i class="fa-solid fa-lightbulb" aria-hidden="true"></i> Yordam
            </button>
            <button type="button" class="chem-btn chem-btn--ghost" id="chem-eq-reset">
              <i class="fa-solid fa-rotate-left" aria-hidden="true"></i> 1 ga qaytarish
            </button>
          </div>

          ${feedback ? `
            <div class="chem-feedback chem-feedback--${feedback.type}">
              <div>${esc(feedback.text)}</div>
              ${feedback.solved ? `
                <div style="margin-top:10px;">
                  <button type="button" class="chem-btn chem-btn--primary" id="chem-eq-continue">
                    Keyingi tenglama <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                  </button>
                </div>
              ` : ''}
            </div>
          ` : ''}
        </div>
      `;

      root.querySelectorAll('[data-coeff-pos]').forEach((btn) => {
        btn.addEventListener('click', () => {
          const pos = parseInt(btn.getAttribute('data-coeff-pos'), 10);
          const delta = parseInt(btn.getAttribute('data-coeff-delta'), 10);
          coeffs[pos] = Math.max(1, Math.min(12, coeffs[pos] + delta));
          Sound.click();
          feedback = null;
          render();
        });
      });

      document.getElementById('chem-eq-check')?.addEventListener('click', checkEquation);
      document.getElementById('chem-eq-hint')?.addEventListener('click', giveHint);
      document.getElementById('chem-eq-reset')?.addEventListener('click', () => { Sound.click(); loadEquation(idx); });
      document.getElementById('chem-eq-prev')?.addEventListener('click', () => { Sound.click(); loadEquation(idx - 1); });
      document.getElementById('chem-eq-next')?.addEventListener('click', () => { Sound.click(); loadEquation(idx + 1); });
      document.getElementById('chem-eq-continue')?.addEventListener('click', () => { Sound.click(); loadEquation(idx + 1); });
    }

    loadEquation(0);
  }

  /* =========================================================================
     GAME 4: MOLEKULA YIG'UVCHI (kimyo-molekula-yiguvchi)
     ========================================================================= */
  function initMoleculeBuilder() {
    const ATOMS = [
      { sym: 'H', name: 'Vodorod', mass: 1 },
      { sym: 'C', name: 'Uglerod', mass: 12 },
      { sym: 'N', name: 'Azot', mass: 14 },
      { sym: 'O', name: 'Kislorod', mass: 16 },
      { sym: 'Na', name: 'Natriy', mass: 23 },
      { sym: 'Mg', name: 'Magniy', mass: 24 },
      { sym: 'Al', name: 'Alyuminiy', mass: 27 },
      { sym: 'P', name: 'Fosfor', mass: 31 },
      { sym: 'S', name: 'Oltingugurt', mass: 32 },
      { sym: 'Cl', name: 'Xlor', mass: 35.5 },
      { sym: 'K', name: 'Kaliy', mass: 39 },
      { sym: 'Ca', name: 'Kalsiy', mass: 40 },
      { sym: 'Mn', name: 'Marganets', mass: 55 },
      { sym: 'Fe', name: 'Temir', mass: 56 },
      { sym: 'Cu', name: 'Mis', mass: 64 },
    ];

    const MASS_MAP = {};
    ATOMS.forEach((a) => { MASS_MAP[a.sym] = a.mass; });

    const MOLECULES = [
      { name: 'Suv', formula: 'H2O', atoms: { H: 2, O: 1 }, clue: 'Hayot manbai — Yer yuzasining 71% ini qoplaydi.', fact: 'Suv 0°C da muzlaydi, 100°C da qaynaydi va ajoyib erituvchidir.' },
      { name: 'Karbonat angidrid', formula: 'CO2', atoms: { C: 1, O: 2 }, clue: 'Gazli ichimliklarga pufakcha beruvchi va o‘simliklar fotosintezda yutadigan gaz.', fact: 'Qattiq CO₂ «quruq muz» deb ataladi.' },
      { name: 'Osh tuzi (Natriy xlorid)', formula: 'NaCl', atoms: { Na: 1, Cl: 1 }, clue: 'Har bir oshxonada bor kundalik mineral tuz.', fact: 'Dengiz suvidagi asosiy tuz ham aynan NaCl.' },
      { name: 'Ammiak', formula: 'NH3', atoms: { N: 1, H: 3 }, clue: 'O‘tkir hidli gaz; azotli o‘g‘itlar va nashatir spirti olishda ishlatiladi.', fact: 'Ammiak suvda nihoyatda yaxshi eriydi.' },
      { name: 'Metan', formula: 'CH4', atoms: { C: 1, H: 4 }, clue: 'Uylarimizga keladigan tabiiy gazning asosiy tarkibiy qismi.', fact: 'Metan — eng sodda organik uglevodorod.' },
      { name: 'Xlorid kislota', formula: 'HCl', atoms: { H: 1, Cl: 1 }, clue: 'Inson oshqozon shirasida ovqat hazm qilishga yordam beruvchi kislota.', fact: 'Tuz kislotasi kuchli bir asosli kislotadir.' },
      { name: 'Vodorod peroksid', formula: 'H2O2', atoms: { H: 2, O: 2 }, clue: 'Dorixonada yaralarni tozalashda ishlatiladigan «perekis».', fact: 'Yorug‘likda suv va kislorodga parchalanib ketadi.' },
      { name: 'Natriy gidroksid', formula: 'NaOH', atoms: { Na: 1, O: 1, H: 1 }, clue: 'Sovun va qog‘oz ishlab chiqarishda ishlatiladigan o‘yuvchi ishqor.', fact: 'Xalq orasida «kaustik soda» deb yuritiladi.' },
      { name: 'Magniy oksidi', formula: 'MgO', atoms: { Mg: 1, O: 1 }, clue: 'Olovbardosh g‘ishtlar va sportchilar kaftiga surtadigan oq kukun.', fact: 'Magniy lentasi yonganda hosil bo‘ladi.' },
      { name: 'Sulfat kislota', formula: 'H2SO4', atoms: { H: 2, S: 1, O: 4 }, clue: '«Kimyo sanoatining noni» — avtomobil akkumulyatorlarida ishlatiladi.', fact: 'Molyar massasi 98 g/mol bo‘lgan kuchli ikki asosli kislota.' },
      { name: 'Nitrat kislota', formula: 'HNO3', atoms: { H: 1, N: 1, O: 3 }, clue: 'Azotli o‘g‘itlar va bo‘yoqlar ishlab chiqarishda asosiy kislota.', fact: 'Kuchli oksidlovchi xossaga ega.' },
      { name: 'Ohaktosh (Kalsiy karbonat)', formula: 'CaCO3', atoms: { Ca: 1, C: 1, O: 3 }, clue: 'Marmar, bo‘r va tuxum po‘stlog‘ining asosiy moddasi.', fact: 'Molyar massasi aniq 100 g/mol!' },
      { name: 'Osh sodasi (Natriy gidrokarbonat)', formula: 'NaHCO3', atoms: { Na: 1, H: 1, C: 1, O: 3 }, clue: 'Pishiriqlarni ko‘tarishda ishlatiladigan oq kukun.', fact: 'Sirka bilan aralashtirilganda CO₂ chiqarib ko‘piklanadi.' },
      { name: 'Fosfat kislota', formula: 'H3PO4', atoms: { H: 3, P: 1, O: 4 }, clue: 'Mineral o‘g‘itlar va ayrim gazli ichimliklarda uchraydigan uch asosli kislota.', fact: 'Molyar massasi 98 g/mol — sulfat kislota bilan bir xil!' },
      { name: 'Temir(III) oksidi', formula: 'Fe2O3', atoms: { Fe: 2, O: 3 }, clue: 'Mars sayyorasiga qizil rang beruvchi va temir zangining asosi.', fact: 'Gematit rudasining asosiy tarkibi.' },
      { name: 'Alyuminiy oksidi', formula: 'Al2O3', atoms: { Al: 2, O: 3 }, clue: 'Yoqut va sapfir qimmatbaho toshlarining kimyoviy asosi.', fact: 'Juda qattiq, erish harorati 2000°C dan yuqori.' },
      { name: 'Mis(II) sulfat', formula: 'CuSO4', atoms: { Cu: 1, S: 1, O: 4 }, clue: 'Bog‘dorchilikda ishlatiladigan ko‘k «mis kuporosi» tuzi.', fact: 'Suvsiz holatda oq, suv yutganda yorqin ko‘k tusga kiradi.' },
      { name: 'Kaliy permanganat', formula: 'KMnO4', atoms: { K: 1, Mn: 1, O: 4 }, clue: 'Suvni binafsha rangga bo‘yaydigan «margansovka».', fact: 'Qizdirilganda sof kislorod (O₂) ajratib chiqaradi.' },
    ];

    let idx = 0;
    let score = 0;
    let streak = 0;
    let counts = {};
    let order = [];
    let feedback = null;
    let showHint = false;
    let solvedSet = new Set();

    function loadMolecule(newIdx) {
      idx = (newIdx + MOLECULES.length) % MOLECULES.length;
      counts = {};
      order = [];
      feedback = null;
      showHint = false;
      render();
    }

    function addAtom(sym) {
      Sound.click();
      if (!counts[sym]) {
        counts[sym] = 0;
        order.push(sym);
      }
      counts[sym] += 1;
      feedback = null;
      render();
    }

    function removeAtom(sym) {
      Sound.click();
      if (!counts[sym]) return;
      counts[sym] -= 1;
      if (counts[sym] <= 0) {
        delete counts[sym];
        order = order.filter((s) => s !== sym);
      }
      feedback = null;
      render();
    }

    function currentFormulaHtml() {
      if (order.length === 0) return '<span style="opacity:0.45;">Atomlarni tanlang...</span>';
      return order.map((sym) => esc(sym) + (counts[sym] > 1 ? `<sub>${counts[sym]}</sub>` : '')).join('');
    }

    function currentMolarMass() {
      let total = 0;
      Object.entries(counts).forEach(([sym, n]) => { total += (MASS_MAP[sym] || 0) * n; });
      return Math.round(total * 10) / 10;
    }

    function checkMolecule() {
      const target = MOLECULES[idx];
      const tKeys = Object.keys(target.atoms);
      const cKeys = Object.keys(counts);
      const exact = tKeys.length === cKeys.length && tKeys.every((k) => counts[k] === target.atoms[k]);

      if (!exact) {
        streak = 0;
        Sound.error();
        feedback = {
          type: 'error',
          text: 'Atomlar tarkibi mos kelmadi. Atom sonlarini qayta tekshiring yoki «Yordam» tugmasidan foydalaning.',
        };
        render();
        return;
      }

      streak += 1;
      const pts = showHint ? 60 : 100;
      if (!solvedSet.has(idx)) {
        score += pts;
        solvedSet.add(idx);
        saveBest(gameSlug, score);
      }
      Sound.victory();
      feedback = {
        type: 'success',
        text: `To‘g‘ri! +${pts} ball — ${target.name} (${target.formula}) — ${currentMolarMass()} g/mol. ${target.fact}`,
        solved: true,
      };
      render();
    }

    function render() {
      const target = MOLECULES[idx];
      const best = getBest(gameSlug);
      const mass = currentMolarMass();

      root.innerHTML = `
        <div class="chem-hud">
          <div class="chem-hud-stats">
            <span class="chem-stat-pill"><i class="fa-solid fa-diagram-project" aria-hidden="true"></i> ${idx + 1}/${MOLECULES.length}</span>
            <span class="chem-stat-pill chem-stat-pill--score"><i class="fa-solid fa-star" aria-hidden="true"></i> ${score} ball</span>
            <span class="chem-stat-pill chem-stat-pill--combo"><i class="fa-solid fa-fire" aria-hidden="true"></i> ${streak} seriya</span>
            <span class="chem-stat-pill chem-stat-pill--best"><i class="fa-solid fa-trophy" aria-hidden="true"></i> Rekord: ${best}</span>
          </div>
          <div class="chem-hud-stats">
            <button type="button" class="chem-btn chem-btn--ghost" id="chem-mol-prev" aria-label="Oldingi modda"><i class="fa-solid fa-chevron-left"></i></button>
            <button type="button" class="chem-btn chem-btn--ghost" id="chem-mol-next" aria-label="Keyingi modda"><i class="fa-solid fa-chevron-right"></i></button>
          </div>
        </div>

        <div class="chem-mol-board">
          <div style="text-align:center;">
            <span class="chem-prompt-badge">Moddani yig‘ing</span>
            <h2 class="chem-prompt-title">${esc(target.name)}</h2>
            <p class="chem-prompt-sub">${esc(target.clue)}</p>
            ${showHint ? `<p class="chem-mission-hint"><i class="fa-solid fa-lightbulb" aria-hidden="true"></i> Tarkibidagi elementlar: <strong>${Object.keys(target.atoms).join(', ')}</strong> (jami ${Object.values(target.atoms).reduce((a, b) => a + b, 0)} ta atom)</p>` : ''}
          </div>

          <div class="chem-mol-tray">
            <div class="chem-mol-formula-big">${currentFormulaHtml()}</div>
            <div class="chem-mol-mass">Molyar massa (M): <strong>${mass} g/mol</strong></div>
            ${order.length > 0 ? `
              <div class="chem-mol-chips">
                ${order.map((sym) => `
                  <button type="button" class="chem-mol-chip" data-mol-remove="${esc(sym)}" title="1 ta ${esc(sym)} olib tashlash">
                    <span>${esc(sym)} × ${counts[sym]}</span>
                    <i class="fa-solid fa-minus" aria-hidden="true"></i>
                  </button>
                `).join('')}
              </div>
            ` : ''}
          </div>

          <div class="chem-atom-palette">
            ${ATOMS.map((a) => `
              <button type="button" class="chem-atom-tile" data-mol-add="${esc(a.sym)}" title="${esc(a.name)} (${a.mass} g/mol)">
                <span class="chem-atom-sym">${esc(a.sym)}</span>
                <span class="chem-atom-mass">${esc(a.name)}</span>
              </button>
            `).join('')}
          </div>

          <div class="chem-lab-actions">
            <button type="button" class="chem-btn chem-btn--primary" id="chem-mol-check" ${order.length === 0 ? 'disabled' : ''}>
              <i class="fa-solid fa-check" aria-hidden="true"></i> Tekshirish
            </button>
            <button type="button" class="chem-btn chem-btn--ghost" id="chem-mol-hint">
              <i class="fa-solid fa-lightbulb" aria-hidden="true"></i> Yordam
            </button>
            <button type="button" class="chem-btn chem-btn--ghost" id="chem-mol-clear">
              <i class="fa-solid fa-trash-can" aria-hidden="true"></i> Tozalash
            </button>
          </div>

          ${feedback ? `
            <div class="chem-feedback chem-feedback--${feedback.type}">
              <div>${esc(feedback.text)}</div>
              ${feedback.solved ? `
                <div style="margin-top:10px;">
                  <button type="button" class="chem-btn chem-btn--emerald" id="chem-mol-continue">
                    Keyingi molekula <i class="fa-solid fa-arrow-right" aria-hidden="true"></i>
                  </button>
                </div>
              ` : ''}
            </div>
          ` : ''}
        </div>
      `;

      root.querySelectorAll('[data-mol-add]').forEach((btn) => {
        btn.addEventListener('click', () => addAtom(btn.getAttribute('data-mol-add')));
      });
      root.querySelectorAll('[data-mol-remove]').forEach((btn) => {
        btn.addEventListener('click', () => removeAtom(btn.getAttribute('data-mol-remove')));
      });

      document.getElementById('chem-mol-check')?.addEventListener('click', checkMolecule);
      document.getElementById('chem-mol-hint')?.addEventListener('click', () => { Sound.click(); showHint = true; render(); });
      document.getElementById('chem-mol-clear')?.addEventListener('click', () => { Sound.click(); counts = {}; order = []; feedback = null; render(); });
      document.getElementById('chem-mol-prev')?.addEventListener('click', () => { Sound.click(); loadMolecule(idx - 1); });
      document.getElementById('chem-mol-next')?.addEventListener('click', () => { Sound.click(); loadMolecule(idx + 1); });
      document.getElementById('chem-mol-continue')?.addEventListener('click', () => { Sound.click(); loadMolecule(idx + 1); });
    }

    loadMolecule(0);
  }

  /* ─── Router ─── */
  switch (gameSlug) {
    case 'kimyo-laboratoriya':
      initChemistryLab();
      break;
    case 'kimyo-davriy-jadval':
      initPeriodicHunter();
      break;
    case 'kimyo-tenglama-ustasi':
      initEquationBalancer();
      break;
    case 'kimyo-molekula-yiguvchi':
      initMoleculeBuilder();
      break;
    default:
      root.innerHTML = '<div class="chem-feedback chem-feedback--error">O‘yin topilmadi.</div>';
  }
})();

/* BRIX COD: the game layer on every page. XP, levels, quest log, sounds, coins
   and the brick wall in the footer. Progress stays in this browser. */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  window.BRIX = window.BRIX || {};
  const reduce = BRIX.reduceMotion;
  const KEY = 'brixQuest.v1';
  const art = (name) => { const t = $(`template[data-art="${name}"]`); return t ? t.content.firstElementChild.cloneNode(true) : document.createElement('i'); };

  /* ---------------------------------------------------------- storage */
  const fresh = () => ({ v: 1, got: {}, sound: false, best: 0 });
  let S = fresh();
  try { const s = JSON.parse(localStorage.getItem(KEY)); if (s && s.v === 1) S = { ...fresh(), ...s }; } catch (e) { /* storage blocked: progress lasts this visit */ }
  const save = () => { try { localStorage.setItem(KEY, JSON.stringify(S)); } catch (e) { /* ignore */ } };

  /* ----------------------------------------------------------- sounds
     Square-wave blips made on the spot. Off until the visitor turns them on. */
  let ac;
  const NOTES = {
    tap: [[220, 0, 0.04]], hit: [[330, 0, 0.04]], brick: [[520, 0, 0.05], [390, 0.04, 0.04]],
    coin: [[988, 0, 0.07], [1319, 0.07, 0.16]], power: [[392, 0, 0.06], [523, 0.06, 0.06], [784, 0.12, 0.12]],
    wrong: [[160, 0, 0.12], [110, 0.1, 0.18]], win: [[523, 0, 0.09], [659, 0.09, 0.09], [784, 0.18, 0.09], [1047, 0.27, 0.24]],
    lose: [[330, 0, 0.12], [262, 0.12, 0.12], [196, 0.24, 0.26]],
  };
  BRIX.sfx = (name) => {
    if (!S.sound || !NOTES[name]) return;
    const AC = window.AudioContext || window.webkitAudioContext;
    if (!AC) return;
    ac = ac || new AC();
    if (ac.state === 'suspended') ac.resume();
    NOTES[name].forEach(([f, at, len]) => {
      const o = ac.createOscillator(); const g = ac.createGain(); const t = ac.currentTime + at;
      o.type = 'square'; o.frequency.value = f;
      g.gain.setValueAtTime(0.05, t); g.gain.setValueAtTime(0.05, t + len * 0.7); g.gain.linearRampToValueAtTime(0, t + len);
      o.connect(g).connect(ac.destination); o.start(t); o.stop(t + len + 0.02);
    });
  };
  const soundBtns = () => $$('[data-quest-sound], [data-sound-btn]');
  const paintSound = () => soundBtns().forEach((b) => {
    b.setAttribute('aria-pressed', String(S.sound));
    if (b.hasAttribute('data-quest-sound')) b.textContent = `Sound: ${S.sound ? 'on' : 'off'}`;
    else b.textContent = S.sound ? 'Sound on' : 'Sound off';
  });
  BRIX.toggleSound = () => { S.sound = !S.sound; save(); paintSound(); BRIX.sfx('coin'); };

  /* ----------------------------------------------------- levels and XP */
  const log = $('[data-quest]');
  const btn = $('[data-quest-btn]');
  const LEVELS = log ? JSON.parse(log.dataset.levels) : [['', 0]];
  const total = () => Object.values(S.got).reduce((a, b) => a + b, 0);
  const levelOf = (xp) => LEVELS.reduce((l, [, min], i) => (xp >= min ? i : l), 0);
  const countOf = (id) => Object.keys(S.got).filter((k) => k === id || k.startsWith(id + ':')).length;

  const paint = () => {
    if (!log) return;
    const xp = total(); const l = levelOf(xp); const next = LEVELS[l + 1];
    const k = next ? (xp - LEVELS[l][1]) / (next[1] - LEVELS[l][1]) : 1;
    $('[data-quest-num]', btn).textContent = l + 1;
    btn.setAttribute('aria-label', `Quest log, level ${l + 1}`);
    $$('[data-quest-bar] i', btn).forEach((b, i) => b.classList.toggle('is-on', k >= (i + 1) / 5 || (i === 0 && k > 0)));
    $('[data-quest-name]', log).textContent = LEVELS[l][0];
    $('[data-quest-xp]', log).textContent = next ? `${xp} XP. ${next[1] - xp} more to ${next[0]}.` : `${xp} XP. Top level reached.`;
    $$('[data-quest-item]', log).forEach((a) => {
      const goal = +a.dataset.goal; const n = Math.min(goal, countOf(a.dataset.questItem)); const out = $('[data-quest-count]', a);
      a.classList.toggle('is-done', n >= goal);
      if (!a.dataset.label) a.dataset.label = out.textContent;
      out.textContent = n >= goal ? 'Done' : goal > 1 ? `${n}/${goal}` : a.dataset.label;
    });
  };

  const toast = (title, sub, name = 'coin') => {
    const box = $('[data-toasts]'); if (!box) return;
    const el = document.createElement('div'); el.className = 'brix-toast';
    const text = document.createElement('div'); text.textContent = title;
    if (sub) { const s = document.createElement('small'); s.textContent = sub; text.append(s); }
    el.append(art(name), text); box.append(el);
    while (box.children.length > 3) box.firstElementChild.remove();
    setTimeout(() => { el.classList.add('is-out'); setTimeout(() => el.remove(), reduce ? 0 : 190); }, 2600);
  };

  const flyCoins = (from, n) => {
    if (reduce || !btn || !from || !Element.prototype.animate) return;
    const a = from.getBoundingClientRect(); const b = btn.getBoundingClientRect();
    const x0 = a.left + a.width / 2; const y0 = Math.min(window.innerHeight - 20, Math.max(20, a.top + a.height / 2));
    const x1 = b.left + b.width / 2; const y1 = b.top + b.height / 2;
    for (let i = 0; i < n; i++) {
      const c = document.createElement('span'); c.className = 'brix-coin'; c.append(art('coin')); c.firstElementChild.style.width = '24px';
      document.body.append(c);
      const sx = x0 + (Math.random() - 0.5) * 90; const sy = y0 - 30 - Math.random() * 50;
      c.animate([
        { transform: `translate(${x0}px, ${y0}px)`, easing: 'cubic-bezier(.2,.8,.4,1)' },
        { transform: `translate(${sx}px, ${sy}px)`, offset: 0.35, easing: 'cubic-bezier(.6,0,.9,.5)' },
        { transform: `translate(${x1}px, ${y1}px)` },
      ], { duration: 620 + i * 70, fill: 'both' }).onfinish = () => { c.remove(); btn.classList.remove('is-hit'); void btn.offsetWidth; btn.classList.add('is-hit'); };
    }
  };

  BRIX.quest = {
    /* Give XP once per id. A better score for the same id adds the difference. */
    award(id, xp, label, from) {
      const had = S.got[id];
      if (had !== undefined && xp <= had) return false;
      const before = levelOf(total());
      S.got[id] = xp; save(); paint();
      const gain = xp - (had || 0); const after = levelOf(total());
      if (gain > 0) { flyCoins(from, Math.min(6, 2 + Math.round(gain / 25))); toast(`+${gain} XP`, label); BRIX.sfx('coin'); }
      if (after > before) { toast(`Level ${after + 1}: ${LEVELS[after][0]}`, 'You levelled up', 'trophy'); BRIX.sfx('win'); }
      return true;
    },
    has: (id) => S.got[id] !== undefined,
    count: countOf,
    level: () => LEVELS[levelOf(total())][0],
    best(score) { if (score > S.best) { S.best = score; save(); } return S.best; },
    toast,
  };
  paint(); paintSound();

  /* --------------------------------------------------------- quest log */
  if (log && btn) {
    const open = (on) => {
      btn.setAttribute('aria-expanded', String(on));
      if (on) { log.hidden = false; requestAnimationFrame(() => log.classList.add('is-open')); } else { log.hidden = true; log.classList.remove('is-open'); }
    };
    btn.addEventListener('click', () => open(log.hidden));
    document.addEventListener('click', (e) => { if (!log.hidden && !log.contains(e.target) && !btn.contains(e.target)) open(false); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !log.hidden) { const inside = log.contains(document.activeElement); open(false); if (inside) btn.focus(); } });
    $$('a', log).forEach((a) => a.addEventListener('click', () => open(false)));
    const burger = $('[data-brix-burger]'); if (burger) burger.addEventListener('click', () => open(false));
    const reset = $('[data-quest-reset]', log); let armed;
    reset.addEventListener('click', () => {
      if (!armed) { reset.textContent = 'Tap again to reset'; armed = setTimeout(() => { armed = null; reset.textContent = 'Reset progress'; }, 3000); return; }
      clearTimeout(armed); armed = null; reset.textContent = 'Reset progress';
      S = { ...fresh(), sound: S.sound }; save(); paint();
      document.dispatchEvent(new CustomEvent('brix:reset'));
    });
  }
  document.addEventListener('click', (e) => { if (e.target.closest('[data-quest-sound], [data-sound-btn]')) BRIX.toggleSound(); });

  /* --------------------------------------------------- footer brick wall
     Bricks drop in and spell the name. Touch one and it is knocked out; a new
     one falls into its place. */
  const wall = $('[data-brick-wall]');
  if (wall) {
    const GLYPH = {
      B: ['####.', '#...#', '#...#', '####.', '#...#', '#...#', '####.'], R: ['####.', '#...#', '#...#', '####.', '#.#..', '#..#.', '#...#'],
      I: ['###', '.#.', '.#.', '.#.', '.#.', '.#.', '###'], X: ['#...#', '#...#', '.#.#.', '..#..', '.#.#.', '#...#', '#...#'],
      C: ['.####', '#....', '#....', '#....', '#....', '#....', '.####'], O: ['.###.', '#...#', '#...#', '#...#', '#...#', '#...#', '.###.'],
      D: ['####.', '#...#', '#...#', '#...#', '#...#', '#...#', '####.'],
    };
    const COLS = 41; const ROWS = 11; const TOP = 4;
    const bricks = []; const at = {};
    let x = 0;
    [...'BRIX COD'].forEach((ch) => {
      if (ch === ' ') { x += 2; return; }
      GLYPH[ch].forEach((row, r) => [...row].forEach((c, i) => { if (c === '#') { const b = { c: x + i, r: r + TOP, x: 0, y: 0, vx: 0, vy: 0, a: 0, va: 0, s: 'wait', t: 0 }; bricks.push(b); at[`${b.c},${b.r}`] = b; } }));
      x += GLYPH[ch][0].length + 1;
    });
    const ctx = wall.getContext('2d'); let u = 30; let raf = 0; let last = 0; let seen = false; let clock = 0;
    const size = () => {
      const w = wall.clientWidth; if (!w) return;
      const dpr = Math.min(2, window.devicePixelRatio || 1);
      u = Math.max(6, Math.round((w * dpr) / COLS)); wall.width = u * COLS; wall.height = u * ROWS; draw();
    };
    const brick = (b) => {
      const g = Math.max(1, Math.round(u * 0.07)); const w = u - g; const h = u - g;
      const px = Math.round(b.c * u + b.x * u); const py = Math.round(b.r * u + b.y * u);
      ctx.save(); ctx.translate(px + w / 2, py + h / 2); if (b.a) ctx.rotate(b.a);
      ctx.fillRect(-w / 2, -h / 2, w, h);
      const above = at[`${b.c},${b.r - 1}`];
      if (!above || above.s === 'out') { const s = Math.round(w * 0.3); const sh = Math.round(u * 0.16); ctx.fillRect(-w / 2 + Math.round(w * 0.1), -h / 2 - sh, s, sh); ctx.fillRect(w / 2 - Math.round(w * 0.1) - s, -h / 2 - sh, s, sh); }
      ctx.restore();
    };
    const draw = () => { ctx.clearRect(0, 0, wall.width, wall.height); ctx.fillStyle = '#fff'; bricks.forEach((b) => { if (b.s !== 'wait') brick(b); }); };
    const drop = (b) => { b.s = 'fall'; b.x = 0; b.a = 0; b.y = -(b.r + 1.5); b.vy = 0; };
    const tick = (t) => {
      const dt = Math.min(0.033, (t - last) / 1000 || 0.016); last = t; clock += dt; let busy = false;
      bricks.forEach((b) => {
        if (b.s === 'wait') { busy = true; if (clock >= b.t) drop(b); return; }
        if (b.s === 'fall') { busy = true; b.vy += 70 * dt; b.y += b.vy * dt; if (b.y >= 0) { b.y = 0; if (b.vy > 9) b.vy *= -0.28; else { b.vy = 0; b.s = 'rest'; } } return; }
        if (b.s === 'out') { busy = true; b.vy += 55 * dt; b.x += b.vx * dt; b.y += b.vy * dt; b.a += b.va * dt; if (b.r + b.y > ROWS + 1) { b.t -= dt; if (b.t <= 0) drop(b); } }
      });
      draw(); raf = busy ? requestAnimationFrame(tick) : 0;
    };
    const wake = () => { if (!raf) { last = performance.now(); raf = requestAnimationFrame(tick); } };
    const knock = (b, dir) => { if (!b || b.s !== 'rest') return; b.s = 'out'; b.vx = dir * (4 + Math.random() * 7); b.vy = -10 - Math.random() * 8; b.va = dir * (3 + Math.random() * 7); b.t = 0.5 + Math.random() * 0.5; BRIX.sfx('brick'); wake(); };
    const start = () => { if (seen) return; seen = true; bricks.forEach((b) => { b.t = b.c * 0.014 + (ROWS - b.r) * 0.07 + Math.random() * 0.05; }); wake(); };
    if (reduce || !('IntersectionObserver' in window)) { bricks.forEach((b) => { b.s = 'rest'; }); } else {
      new IntersectionObserver((en, io) => { if (en[0].isIntersecting) { io.disconnect(); start(); } }, { threshold: 0.3 }).observe(wall);
      let lx = 0;
      const poke = (e) => {
        const r = wall.getBoundingClientRect(); const cx = ((e.clientX - r.left) / r.width) * COLS; const cy = ((e.clientY - r.top) / r.height) * ROWS;
        knock(at[`${Math.floor(cx)},${Math.floor(cy)}`], Math.sign(e.clientX - lx) || 1); lx = e.clientX;
      };
      wall.addEventListener('pointermove', poke); wall.addEventListener('pointerdown', poke);
    }
    size();
    let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(size, 120); });
  }
})();

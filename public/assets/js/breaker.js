/* BRIX COD: "Fake Order Breaker", the game in the hero. Canvas, no libraries.
   Plays itself quietly until the visitor presses Play. */
(() => {
  'use strict';
  const root = document.querySelector('[data-breaker]');
  if (!root) return;
  const $ = (s) => root.querySelector(s);
  const reduce = BRIX.reduceMotion;
  const ART = JSON.parse(root.dataset.sprites);
  const canvas = $('[data-g-canvas]'); const ctx = canvas.getContext('2d');
  const screen = $('[data-g-screen]'); const card = $('[data-g-card]');
  const ui = { score: $('[data-g-score]'), wave: $('[data-g-wave]'), lives: $('[data-g-lives]'), msg: $('[data-g-msg]'), title: $('[data-g-title]'), text: $('[data-g-text]'), play: $('[data-g-play]'), pause: $('[data-g-pause]'), install: $('[data-g-install]') };

  /* The playfield is 240 x 200 units, drawn at the screen's own resolution. */
  const W = 240; const H = 200; const INK = '#fff'; const BG = '#000';
  let k = 2;
  const px = (v) => Math.round(v * k);
  const rect = (x, y, w, h, c = INK) => { ctx.fillStyle = c; const a = px(x); const b = px(y); ctx.fillRect(a, b, px(x + w) - a, px(y + h) - b); };
  const pics = {};
  const sprite = (name, x, y, w) => {
    const rows = ART[name]; const u = w / rows[0].length; const key = `${name}:${w}:${k}`;
    if (!pics[key]) {
      const c = document.createElement('canvas'); c.width = Math.ceil(w * k); c.height = Math.ceil(rows.length * u * k); const g = c.getContext('2d');
      rows.forEach((row, r) => [...row].forEach((ch, i) => { if (ch === '.') return; g.fillStyle = ch === '#' ? INK : BG; const a = Math.round(i * u * k); const b = Math.round(r * u * k); g.fillRect(a, b, Math.round((i + 1) * u * k) - a, Math.round((r + 1) * u * k) - b); }));
      pics[key] = c;
    }
    ctx.drawImage(pics[key], px(x), px(y));
  };

  /* ------------------------------------------------------------- waves */
  const L = {
    C: ['.####', '#....', '#....', '#....', '.####'], O: ['.###.', '#...#', '#...#', '#...#', '.###.'], D: ['####.', '#...#', '#...#', '#...#', '####.'],
    R: ['####.', '#...#', '####.', '#..#.', '#...#'], T: ['#####', '..#..', '..#..', '..#..', '..#..'],
  };
  const word = (s) => [0, 1, 2, 3, 4].map((r) => [...s].map((c) => L[c][r]).join('.'));
  const WAVES = [
    { rows: word('COD'), w: 12, h: 9, y: 24 },
    { rows: word('RTO'), w: 12, h: 9, y: 24 },
    { rows: ART.ghost.map((r) => r.replace(/o/g, '.')), w: 8, h: 6, y: 14 },
    { rows: ['#.##.##.##.##.##', '.##.##.##.##.##.', '##.##.##.##.##.#', '#.##.##.##.##.##', '.##.##.##.##.##.', '##.##.##.##.##.#'], w: 13, h: 9, y: 22 },
  ];
  const POWERS = {
    shield: 'OTP shield: your next miss is covered.',
    controls: 'Rate limit: the ball slows down.',
    coin: 'Prepaid bonus: double points.',
  };

  let mode = 'idle'; // idle (plays itself), play, pause, over
  let G;
  const reset = () => { G = { score: 0, wave: 0, lives: 3, bricks: [], drops: [], bits: [], pops: [], pad: { x: W / 2, w: 42, sq: 0 }, ball: null, shield: false, slow: 0, dbl: 0, shake: 0, t: 0, aim: W / 2, wait: 0, caught: 0 }; build(); };
  const build = () => {
    const w = WAVES[G.wave % WAVES.length]; const x0 = (W - w.rows[0].length * w.w) / 2;
    G.bricks = [];
    w.rows.forEach((row, r) => [...row].forEach((c, i) => {
      if (c !== '#') return;
      G.bricks.push({ x: x0 + i * w.w + 0.5, y: w.y + r * w.h + 0.5, w: w.w - 1.5, h: w.h - 1.5, off: reduce ? 0 : -(w.y + r * w.h + 14), vy: 0, at: G.t + i * 0.018 + (w.rows.length - r) * 0.05, stud: !(w.rows[r - 1] && w.rows[r - 1][i] === '#') });
    }));
    G.total = G.bricks.length; G.drops = []; serve(reduce ? 0.6 : 1.1);
  };
  const serve = (wait = 0.8) => { G.ball = { x: G.pad.x, y: 0, vx: 0, vy: 0, s: 6, stuck: true }; G.wait = wait; };
  const speed = () => (mode === 'idle' ? 128 : 150 + Math.min(60, G.wave * 14) + (1 - G.bricks.length / G.total) * 44) * (G.slow > 0 ? 0.62 : 1);

  const say = (t) => { ui.msg.textContent = t; };
  const hud = () => {
    ui.score.textContent = G.score; ui.wave.textContent = G.wave + 1;
    [...ui.lives.children].forEach((h, i) => h.classList.toggle('is-lost', i >= G.lives)); ui.lives.setAttribute('aria-label', `${G.lives} ${G.lives === 1 ? 'life' : 'lives'}`);
  };
  const add = (n, x, y) => { const v = n * (G.dbl > 0 ? 2 : 1); G.score += v; G.pops.push({ x, y, t: 0, s: `+${v}` }); hud(); };
  const burst = (b) => { for (let i = 0; i < 5; i++) G.bits.push({ x: b.x + Math.random() * b.w, y: b.y + b.h / 2, vx: (Math.random() - 0.5) * 120, vy: -40 - Math.random() * 80, s: 1.5 + Math.random() * 2, t: 0 }); };
  const sfx = (n) => { if (mode === 'play') BRIX.sfx(n); };

  const breakBrick = (i) => {
    const b = G.bricks[i]; G.bricks.splice(i, 1); burst(b); sfx('brick'); if (mode === 'play') add(10, b.x + b.w / 2, b.y);
    const r = Math.random();
    if (r < 0.16) G.drops.push({ kind: 'parcel', x: b.x + b.w / 2, y: b.y, w: 13 });
    else if (r < 0.28 && !G.drops.some((d) => d.kind !== 'parcel')) { const p = Object.keys(POWERS)[Math.floor(Math.random() * 3)]; G.drops.push({ kind: p, x: b.x + b.w / 2, y: b.y, w: 15 }); }
    if (!G.bricks.length) cleared();
  };
  const cleared = () => {
    if (mode === 'play') {
      add(100, W / 2, 90); BRIX.sfx('win'); say(`Wave ${G.wave + 1} cleared. Here comes the next one.`);
      BRIX.quest.award('wave', 60, 'You cleared a wave of fake orders', canvas);
    }
    G.wave++; hud(); build();
  };
  const miss = () => {
    if (mode === 'idle') { serve(0.4); return; }
    G.lives--; G.shake = 0.3; hud(); BRIX.sfx('wrong');
    if (G.lives <= 0) { over(); return; }
    say(`Missed. ${G.lives} ${G.lives === 1 ? 'life' : 'lives'} left.`); serve();
  };

  /* ------------------------------------------------------------ physics */
  const PADY = H - 16;
  const step = (dt) => {
    G.t += dt; G.slow = Math.max(0, G.slow - dt); G.dbl = Math.max(0, G.dbl - dt); G.shake = Math.max(0, G.shake - dt); G.pad.sq = Math.max(0, G.pad.sq - dt);
    const p = G.pad; const b = G.ball;
    if (mode === 'idle') { // plays itself: follows the ball, a little late
      const t = b.vy > 0 || b.stuck ? b.x + Math.sin(G.t * 1.7) * 13 : W / 2 + (b.x - W / 2) * 0.5;
      G.aim = t;
    }
    if (G.key) G.aim = p.x + G.key * 60;
    const lim = p.w / 2 + 3; const goal = Math.min(W - lim, Math.max(lim, G.aim)); const max = (mode === 'idle' ? 190 : G.key ? 250 : 900) * dt;
    p.x += Math.min(max, Math.max(-max, goal - p.x));

    G.bricks.forEach((q) => { if (q.off < 0 && G.t > q.at) { q.vy += 900 * dt; q.off += q.vy * dt; if (q.off >= 0) { if (q.vy > 120) { q.vy *= -0.22; q.off = -0.01; } else { q.off = 0; q.vy = 0; } } } });

    if (b.stuck) {
      b.x = p.x; b.y = PADY - b.s / 2; G.wait -= dt;
      if (G.wait <= 0) { b.stuck = false; const a = (Math.random() - 0.5) * 0.9; b.vx = Math.sin(a); b.vy = -Math.cos(a); }
    } else {
      const v = speed() * dt; const r = b.s / 2;
      b.x += b.vx * v; let hit = G.bricks.findIndex((q) => q.off > -1 && b.x + r > q.x && b.x - r < q.x + q.w && b.y + r > q.y && b.y - r < q.y + q.h);
      if (hit > -1) { b.x -= b.vx * v; b.vx *= -1; breakBrick(hit); if (G.ball !== b) return; }
      b.y += b.vy * v; hit = G.bricks.findIndex((q) => q.off > -1 && b.x + r > q.x && b.x - r < q.x + q.w && b.y + r > q.y && b.y - r < q.y + q.h);
      if (hit > -1) { b.y -= b.vy * v; b.vy *= -1; breakBrick(hit); if (G.ball !== b) return; }
      if (b.x < r) { b.x = r; b.vx = Math.abs(b.vx); sfx('tap'); } if (b.x > W - r) { b.x = W - r; b.vx = -Math.abs(b.vx); sfx('tap'); }
      if (b.y < r) { b.y = r; b.vy = Math.abs(b.vy); sfx('tap'); }
      if (b.vy > 0 && b.y + r >= PADY && b.y - r < PADY + 7 && Math.abs(b.x - p.x) < p.w / 2 + r) {
        let a = ((b.x - p.x) / (p.w / 2 + r)) * 1.05;
        if (G.bricks.length < 7) { const q = G.bricks.reduce((m, c) => (Math.abs(c.x - b.x) < Math.abs(m.x - b.x) ? c : m)); a += (Math.atan2(q.x + q.w / 2 - b.x, b.y - q.y) - a) * 0.6; } // help with the last few
        b.vx = Math.sin(a); b.vy = -Math.cos(a); b.y = PADY - r; p.sq = 0.12; sfx('hit');
      }
      if (G.shield && b.vy > 0 && b.y + r >= H - 4) { b.vy = -Math.abs(b.vy); G.shield = false; G.shake = 0.15; sfx('power'); if (mode === 'play') say('The OTP shield caught that one.'); }
      if (Math.abs(b.vy) < 0.18) { b.vy = b.vy < 0 ? -0.18 : 0.18; const n = Math.hypot(b.vx, b.vy); b.vx /= n; b.vy /= n; }
      if (b.y > H + 8) { miss(); if (mode === 'over') return; }
    }

    G.drops = G.drops.filter((d) => {
      d.y += 52 * dt;
      if (d.y + d.w >= PADY && d.y < PADY + 6 && Math.abs(d.x - p.x) < p.w / 2 + d.w / 2) {
        p.sq = 0.12;
        if (mode === 'play') {
          if (d.kind === 'parcel') { G.caught++; add(50, d.x, PADY - 10); BRIX.sfx('coin'); say(`Real order caught. ${G.caught} so far.`); }
          else { BRIX.sfx('power'); say(POWERS[d.kind]); if (d.kind === 'shield') G.shield = true; if (d.kind === 'controls') G.slow = 8; if (d.kind === 'coin') G.dbl = 10; }
        }
        return false;
      }
      return d.y < H + 4;
    });
    G.bits = G.bits.filter((q) => { q.t += dt; q.vy += 420 * dt; q.x += q.vx * dt; q.y += q.vy * dt; return q.y < H + 4 && q.t < 1.4; });
    G.pops = G.pops.filter((q) => { q.t += dt; return q.t < 0.6; });
  };

  /* --------------------------------------------------------------- draw */
  const draw = () => {
    ctx.setTransform(1, 0, 0, 1, 0, 0); ctx.fillStyle = BG; ctx.fillRect(0, 0, canvas.width, canvas.height);
    if (G.shake > 0 && !reduce) ctx.translate(px(Math.round((Math.random() - 0.5) * 4)), px(Math.round((Math.random() - 0.5) * 3)));
    G.bricks.forEach((b) => { const y = b.y + b.off; if (y < -10) return; rect(b.x, y, b.w, b.h); if (b.stud) { const s = b.w * 0.28; rect(b.x + b.w * 0.12, y - 1.5, s, 1.5); rect(b.x + b.w * 0.88 - s, y - 1.5, s, 1.5); } });
    if (G.shield) for (let x = 1; x < W; x += 10) rect(x, H - 3, 7, 2);
    G.drops.forEach((d) => sprite(d.kind, d.x - d.w / 2, d.y, d.w));
    // The player: a BRIX brick that keeps its eyes on the ball
    const p = G.pad; const sq = p.sq > 0 ? 1.5 : 0; const w = p.w + sq * 2; const x = p.x - w / 2; const y = PADY + sq; const h = 10 - sq;
    rect(x, y, w, h); rect(x + 5, y - 2.5, 9, 2.5); rect(x + w - 14, y - 2.5, 9, 2.5);
    const look = G.ball ? Math.max(-1, Math.min(1, (G.ball.x - p.x) / 60)) : 0;
    rect(p.x - 7 + look * 4, y + 2, 2.5, 4, BG); rect(p.x + 4.5 + look * 4, y + 2, 2.5, 4, BG);
    if (G.ball) rect(G.ball.x - G.ball.s / 2, G.ball.y - G.ball.s / 2, G.ball.s, G.ball.s);
    G.bits.forEach((q) => rect(q.x, q.y, q.s, q.s));
    ctx.fillStyle = INK; ctx.font = `${px(9)}px "Jersey 10", sans-serif`; ctx.textAlign = 'center';
    G.pops.forEach((q) => { const ty = px(q.y - 4 - Math.floor(q.t * 12) * 2); const tx = px(Math.min(W - 12, Math.max(12, q.x))); const tw = ctx.measureText(q.s).width; ctx.fillStyle = BG; ctx.fillRect(tx - tw / 2 - k, ty - px(7), tw + k * 2, px(9)); ctx.fillStyle = INK; ctx.fillText(q.s, tx, ty); });
  };

  /* --------------------------------------------------------------- loop */
  let raf = 0; let last = 0; let acc = 0; let visible = false;
  const running = () => visible && !document.hidden && (mode === 'play' || (mode === 'idle' && !reduce));
  const frame = (t) => {
    raf = 0; if (!running()) return;
    acc += Math.min(0.05, (t - last) / 1000); last = t;
    while (acc > 1 / 120) { step(1 / 120); acc -= 1 / 120; if (!running()) break; }
    draw(); if (running()) raf = requestAnimationFrame(frame);
  };
  const wake = () => { if (!raf && running()) { last = performance.now(); acc = 0; raf = requestAnimationFrame(frame); } };

  /* -------------------------------------------------------------- states */
  const setMode = (m) => { mode = m; root.dataset.mode = m; card.hidden = m === 'play'; ui.pause.hidden = m !== 'play'; screen.tabIndex = m === 'play' ? 0 : -1; wake(); };
  const play = () => {
    if (mode !== 'pause') { reset(); hud(); say('Go. Break every fake order.'); }
    setMode('play'); G.key = 0; BRIX.sfx('power'); screen.focus({ preventScroll: true });
    const r = screen.getBoundingClientRect(); if (r.bottom > window.innerHeight || r.top < 70) root.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
  };
  const pause = () => { if (mode !== 'play') return; ui.title.textContent = 'Paused'; ui.text.textContent = `Score ${G.score}. Wave ${G.wave + 1}.`; ui.play.firstElementChild.textContent = 'Keep playing'; ui.install.hidden = true; setMode('pause'); draw(); if (document.activeElement === screen || document.activeElement === document.body) ui.play.focus({ preventScroll: true }); };
  const over = () => {
    const before = BRIX.quest.best(0); const best = BRIX.quest.best(G.score);
    ui.title.textContent = 'Game over'; ui.text.textContent = `${G.score} points, ${G.caught} real ${G.caught === 1 ? 'order' : 'orders'} caught. ${G.score > before ? 'That is your best score.' : `Your best is ${best}.`}`;
    ui.play.firstElementChild.textContent = 'Play again'; ui.install.hidden = false; say('In your store, OTP and order limits do this job for you.'); BRIX.sfx('lose'); setMode('over'); draw(); ui.play.focus({ preventScroll: true });
  };
  ui.play.addEventListener('click', play); ui.pause.addEventListener('click', pause);

  const toX = (e) => { const r = canvas.getBoundingClientRect(); G.aim = ((e.clientX - r.left) / r.width) * W; G.key = 0; };
  screen.addEventListener('pointermove', (e) => { if (mode === 'play') toX(e); });
  screen.addEventListener('pointerdown', (e) => { if (mode === 'play') { toX(e); screen.setPointerCapture(e.pointerId); } });
  screen.addEventListener('keydown', (e) => {
    if (mode !== 'play') return;
    if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') { G.key = e.key === 'ArrowLeft' ? -1 : 1; e.preventDefault(); } else if (e.key === ' ' || e.key === 'Escape' || e.key === 'p') { e.preventDefault(); pause(); }
  });
  screen.addEventListener('keyup', (e) => { if ((e.key === 'ArrowLeft' && G.key < 0) || (e.key === 'ArrowRight' && G.key > 0)) { G.key = 0; G.aim = G.pad.x; } });
  screen.addEventListener('blur', () => { if (G.key) { G.key = 0; G.aim = G.pad.x; } });

  const size = () => { const w = canvas.clientWidth; if (!w) return; k = (w * Math.min(2, window.devicePixelRatio || 1)) / W; canvas.width = Math.round(W * k); canvas.height = Math.round(H * k); draw(); };
  reset(); setMode('idle'); size();
  if (document.fonts && document.fonts.load) document.fonts.load('20px "Jersey 10"');
  let rt; window.addEventListener('resize', () => { clearTimeout(rt); rt = setTimeout(size, 100); });
  document.addEventListener('visibilitychange', () => { if (document.hidden) pause(); else wake(); });
  if ('IntersectionObserver' in window) new IntersectionObserver((en) => { visible = en[0].isIntersecting; if (!visible) pause(); wake(); }, { threshold: 0.25 }).observe(screen); else { visible = true; wake(); }
})();

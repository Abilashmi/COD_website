/* BRIX COD: the home page pieces. Battle, inventory, store picker, road map and calculator. */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const reduce = BRIX.reduceMotion;
  const radio = (group, btn) => $$('[role="radio"]', group).forEach((b) => b.setAttribute('aria-checked', String(b === btn)));
  const wait = (ms) => new Promise((r) => setTimeout(r, reduce ? 0 : ms));
  const move = (el, frames, opts) => (reduce || !el.animate ? Promise.resolve() : el.animate(frames, opts).finished.catch(() => {}));

  /* ---------------------------------------------------------- battle
     Five COD problems, five powers. A wrong pick only costs a hint. */
  const battle = $('[data-battle]');
  if (battle) {
    const RULES = JSON.parse(battle.dataset.battle);
    const rows = $$('[data-foe-row]', battle); const powers = $$('[data-power]', battle);
    const foe = $('[data-foe]', battle); const hero = $('[data-hero]', battle); const shot = $('[data-shot]', battle);
    const title = $('[data-say-title]', battle); const text = $('[data-say-text]', battle); const again = $('[data-battle-again]', battle);
    const name = (i) => $('b', rows[i]).textContent;
    const verb = (who, one, many) => `${who} ${/s$/.test(who) ? many : one}`;
    const say = (a, b) => { title.textContent = a; text.textContent = b; };
    let now = 0; let busy = false;

    const bring = async (i) => {
      now = i;
      rows.forEach((r, k) => r.classList.toggle('is-now', k === i));
      $$('[data-foe-art]', foe).forEach((s) => { s.hidden = +s.dataset.foeArt !== i; });
      $('[data-foe-name]', foe).textContent = name(i);
      foe.classList.remove('is-gone');
      say(`${verb(name(i), 'blocks', 'block')} the road.`, 'Pick the BRIX COD power that stops it.');
      await move(foe, [{ transform: 'translateY(-260px)' }, { transform: 'none', offset: 0.6, easing: 'ease-out' }, { transform: 'translateY(-14px)', offset: 0.78, easing: 'ease-in' }, { transform: 'none' }], { duration: 520, easing: 'cubic-bezier(.5,0,.9,.6)' });
    };

    const strike = async (btn) => {
      if (busy || now > 4) return;
      busy = true; battle.classList.add('is-busy');
      const i = +btn.dataset.power; const win = RULES[now].beats.includes(i); const label = $('b', btn).textContent;
      const a = hero.getBoundingClientRect(); const b = foe.getBoundingClientRect(); const dx = b.left + b.width / 2 - (a.left + a.width / 2);
      shot.replaceChildren($('.brix-sprite', btn).cloneNode(true)); shot.style.left = `${hero.offsetLeft + hero.offsetWidth / 2}px`; shot.style.top = `${hero.offsetTop}px`;
      move(hero, [{ transform: 'none' }, { transform: 'translateX(-10px)' }, { transform: 'translateX(22px)' }, { transform: 'none' }], { duration: 260, easing: 'steps(6)' });
      shot.classList.add('is-on'); BRIX.sfx('tap');
      await move(shot, [{ transform: 'translate(-50%, 0)' }, { transform: `translate(calc(-50% + ${dx * 0.5}px), -70px)`, easing: 'ease-in' }, { transform: `translate(calc(-50% + ${dx}px), -10px)` }], { duration: 420, easing: 'ease-out' });
      shot.classList.remove('is-on');

      if (win) {
        BRIX.sfx('brick'); foe.classList.add('is-hit');
        await wait(260); foe.classList.remove('is-hit');
        shatter(foe);
        foe.classList.add('is-gone');
        const row = rows[now]; const out = $('[data-beaten]', row); out.textContent = `Beaten by ${label}`; out.hidden = false; row.classList.add('is-beaten'); row.classList.remove('is-now');
        say(`${verb(label, 'wins', 'win')}.`, $('small', btn).textContent);
        BRIX.quest.award(`foe:${now + 1}`, 20, `${name(now)} beaten`, foe);
        await wait(1500);
        if (now < 4) await bring(now + 1);
        else { now = 5; say('The road is clear.', 'All five problems beaten. Every one of these powers is on every plan.'); again.hidden = false; BRIX.sfx('win'); move(hero, [{ transform: 'none' }, { transform: 'translateY(-34px)' }, { transform: 'none' }], { duration: 380, iterations: 3, easing: 'steps(6)' }); }
      } else {
        BRIX.sfx('wrong'); btn.classList.remove('is-wrong'); void btn.offsetWidth; btn.classList.add('is-wrong');
        say(`${verb(label, 'bounces', 'bounce')} off.`, RULES[now].hint);
        await move(foe, [{ transform: 'none' }, { transform: 'translateX(-46px)' }, { transform: 'none' }], { duration: 300, easing: 'steps(5)' });
      }
      busy = false; battle.classList.remove('is-busy');
    };

    // The beaten character falls apart into bricks
    const shatter = (el) => {
      if (reduce) return;
      const arena = el.parentElement; const r = el.getBoundingClientRect(); const p = arena.getBoundingClientRect();
      for (let i = 0; i < 14; i++) {
        const b = document.createElement('i'); b.className = 'brix-bit'; arena.append(b);
        b.style.left = `${r.left - p.left + (i % 4) * (r.width / 4)}px`; b.style.top = `${r.top - p.top + Math.floor(i / 4) * 34}px`;
        const x = (Math.random() - 0.5) * 260; const up = 40 + Math.random() * 90;
        b.animate([{ transform: 'none', easing: 'ease-out' }, { transform: `translate(${x * 0.5}px, ${-up}px) rotate(${x}deg)`, offset: 0.35, easing: 'ease-in' }, { transform: `translate(${x}px, 420px) rotate(${x * 3}deg)` }], { duration: 900 + Math.random() * 300, fill: 'forwards' }).onfinish = () => b.remove();
      }
    };
    powers.forEach((b) => b.addEventListener('click', () => strike(b)));
    again.addEventListener('click', () => {
      rows.forEach((r) => { r.classList.remove('is-beaten'); $('[data-beaten]', r).hidden = true; }); again.hidden = true; bring(0); powers[0].focus();
    });
  }

  /* ------------------------------------------------------- inventory */
  const inv = $('[data-inv]');
  if (inv) {
    const slots = $$('[data-slot]', inv); const items = $$('[data-item]', inv); const count = $('[data-inv-count]', inv);
    const paint = () => { slots.forEach((s) => s.classList.toggle('is-got', BRIX.quest.has(`item:${s.dataset.slot}`))); count.textContent = BRIX.quest.count('item'); };
    const collect = (key, from) => { if (BRIX.quest.award(`item:${key}`, 10, `${$(`[data-slot="${key}"] span`, inv).textContent} collected`, from)) paint(); };
    const open = (slot, focus) => {
      slots.forEach((s) => { const on = s === slot; s.setAttribute('aria-selected', String(on)); s.tabIndex = on ? 0 : -1; });
      items.forEach((p) => { p.hidden = p.dataset.item !== slot.dataset.slot; });
      if (focus) slot.focus();
      collect(slot.dataset.slot, slot); BRIX.sfx('tap');
      const panel = $('.brix-inv__panel', inv);
      if (window.innerWidth <= 900 && !focus) panel.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'center' });
    };
    slots.forEach((s, i) => {
      s.addEventListener('click', () => open(s));
      s.addEventListener('keydown', (e) => {
        const cols = getComputedStyle(s.parentElement).gridTemplateColumns.split(' ').length;
        const to = { ArrowRight: i + 1, ArrowLeft: i - 1, ArrowDown: i + cols, ArrowUp: i - cols, Home: 0, End: slots.length - 1 }[e.key];
        if (to === undefined) return;
        e.preventDefault(); if (slots[to]) open(slots[to], true);
      });
    });
    items.forEach((p) => ['click', 'input'].forEach((ev) => $('.brix-item__demo', p).addEventListener(ev, () => collect(p.dataset.item, p))));
    document.addEventListener('brix:reset', paint);
    paint();
  }

  /* ----------------------------------------------------- store picker */
  const who = $('[data-who]');
  if (who) {
    const chars = $$('[data-char]', who);
    chars.forEach((c) => $('button', c).addEventListener('click', () => {
      chars.forEach((x) => {
        const on = x === c; x.classList.toggle('is-picked', on); const b = $('button', x);
        b.setAttribute('aria-pressed', String(on)); b.firstElementChild.textContent = on ? 'Your store' : 'Pick this store';
      });
      BRIX.sfx('power');
    }));
  }

  /* --------------------------------------------------------- road map */
  const map = $('[data-map]');
  if (map) {
    const stops = $$('[data-stop]', map); const van = $('[data-van]', map); const go = $('[data-map-go]');
    let at = -1; let token = 0;
    const place = () => {
      const road = van.parentElement.getBoundingClientRect(); const down = road.height > road.width;
      const p = at < 0 ? 0 : (() => { const r = $('.brix-map__place', stops[at]).getBoundingClientRect(); return down ? r.top + r.height / 2 - road.top - van.offsetHeight / 2 : r.left + r.width / 2 - road.left - van.offsetWidth / 2; })();
      van.style.transform = down ? `translate(0, ${Math.max(0, p)}px)` : `translate(${Math.max(0, p)}px, 0)`;
    };
    const drive = async (i) => {
      if (i === at) return;
      const me = ++token; const far = Math.abs(i - at);
      van.classList.toggle('is-back', i < at); at = i; BRIX.sfx('tap');
      const ms = reduce ? 0 : 500 + far * 450;
      van.style.transitionDuration = `${ms}ms`; van.classList.add('is-driving'); place();
      go.firstElementChild.textContent = i < stops.length - 1 ? `Drive to stop ${i + 2}` : 'Drive it again';
      await wait(ms); if (me !== token) return;
      van.classList.remove('is-driving', 'is-back');
      stops.forEach((s, k) => { if (k <= i) s.classList.add('is-on'); s.classList.toggle('is-here', k === i); });
      BRIX.sfx('power');
      for (let k = 0; k <= i; k++) BRIX.quest.award(`stop:${k + 1}`, 20, `Stop ${k + 1} reached`, $('.brix-map__place', stops[k]));
    };
    go.addEventListener('click', () => {
      if (at === stops.length - 1) { stops.forEach((s) => s.classList.remove('is-on', 'is-here')); at = -1; van.style.transitionDuration = '0ms'; place(); go.firstElementChild.textContent = 'Drive to stop 1'; return; }
      drive(at + 1);
    });
    $$('[data-stop-btn]', map).forEach((b) => b.addEventListener('click', () => drive(+b.dataset.stopBtn)));
    window.addEventListener('resize', () => { van.style.transitionDuration = '0ms'; place(); });
    place();
  }

  /* ------------------------------------------------------ calculator
     A wall of 100 bricks: each one is 1% of the orders. */
  const calc = $('[data-calc]');
  if (calc) {
    const form = $('[data-calc-form]', calc);
    form.addEventListener('submit', (e) => e.preventDefault());
    let currency = 'INR';
    const money = (n) => currency === 'INR' ? '₹' + Math.round(n).toLocaleString('en-IN') : '$' + Math.round(n).toLocaleString('en-US');
    const num = (k) => $(`[data-calc-num="${k}"]`, calc);
    const rng = (k) => $(`[data-calc-range="${k}"]`, calc);
    const clamp = (k, v) => { const r = rng(k); return Math.min(+r.max, Math.max(+r.min, isNaN(v) ? +r.min : v)); };
    const val = (k) => clamp(k, parseFloat(num(k).value));
    const out = (k, v) => { const el = $(`[data-out="${k}"]`, calc); if (el) el.textContent = v; };

    const wall = $$('[data-calc-wall] i', calc);

    const compute = () => {
      const orders = val('orders'); const aov = val('aov'); const fake = val('fake'); const rto = val('rto');
      const fakeN = orders * fake / 100;
      const rtoN = orders * rto / 100;
      const affected = Math.min(orders, fakeN + rtoN);
      const risk = affected * aov;
      out('fake', Math.round(fakeN).toLocaleString('en-IN'));
      out('affected', Math.round(affected).toLocaleString('en-IN'));
      out('risk', money(risk));
      out('year', `≈ ${money(risk * 12)} a year at these numbers`);
      const fp = Math.min(100, fake); const rp = Math.min(100 - fp, rto); const ok = Math.max(0, 100 - fp - rp);
      const nf = Math.round(fp); const nr = Math.min(100 - nf, Math.round(rp));
      wall.forEach((b, i) => { // the top of the wall goes first
        const s = i < nf ? 'is-fake' : i < nf + nr ? 'is-rto' : '';
        if (b.className !== s) b.className = s;
      });
      out('fakepct', fp + '%'); out('rtopct', rp + '%'); out('okpct', Math.round(ok) + '%');
    };
    ['orders', 'aov', 'fake', 'rto'].forEach((k) => {
      rng(k).addEventListener('input', () => { num(k).value = rng(k).value; compute(); });
      num(k).addEventListener('input', () => { const v = parseFloat(num(k).value); if (!isNaN(v)) { rng(k).value = clamp(k, v); if (window.BRIX) BRIX.fillRange(rng(k)); } compute(); });
      num(k).addEventListener('change', () => { num(k).value = val(k); });
    });
    $$('[data-currency]', calc).forEach((b) => b.addEventListener('click', () => {
      if (currency === b.dataset.currency) return;
      currency = b.dataset.currency; radio(b.parentElement, b);
      const r = rng('aov'); const n = num('aov');
      if (currency === 'USD') { r.min = 5; r.max = 500; r.step = 1; n.min = 5; n.max = 500; n.step = 1; r.value = n.value = 40; }
      else { r.min = 100; r.max = 10000; r.step = 50; n.min = 100; n.max = 10000; n.step = 50; r.value = n.value = 1200; }
      $$('[data-cur-sym]', calc).forEach((s) => { s.textContent = currency === 'INR' ? '₹' : '$'; });
      if (window.BRIX) BRIX.fillRange(r);
      compute();
    }));
    compute();
    form.addEventListener('input', () => BRIX.quest.award('calc', 40, 'You ran your own numbers', calc), { once: true });
  }

  /* ---------------------------------------- the wall that builds itself */
  const bricks = $('[data-wall]');
  if (bricks) {
    if (reduce || !('IntersectionObserver' in window)) bricks.classList.add('is-in');
    else new IntersectionObserver((en, io) => { if (en[0].isIntersecting) { io.disconnect(); bricks.classList.add('is-in'); } }, { threshold: 0.35 }).observe(bricks);
  }
})();

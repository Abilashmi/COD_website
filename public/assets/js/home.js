/* BRIX COD homepage: hero simulation, compare stage, product tour, COD Growth
   Challenge, journey, calculator and scroll motion. Vanilla JS + optional GSAP. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const wait = (ms) => new Promise((r) => setTimeout(r, ms));
  const inr = (n) => '₹' + Math.round(n).toLocaleString('en-IN');
  const radio = (group, btn) => $$('[role="radio"]', group).forEach((b) => b.setAttribute('aria-checked', String(b === btn)));
  const onVisible = (el, cb, threshold = 0.35) => {
    if (!('IntersectionObserver' in window)) { cb(true); return; }
    new IntersectionObserver((en) => en.forEach((e) => cb(e.isIntersecting)), { threshold }).observe(el);
  };

  /* ================================================== HERO SIMULATION */
  const sim = $('[data-sim]');
  if (sim) {
    const order = ['phone', 'otp', 'address', 'summary', 'done'];
    const screens = Object.fromEntries(order.map((k) => [k, $(`[data-screen="${k}"]`, sim)]));
    const bar = $('[data-sim-bar]', sim);
    const label = $('[data-sim-label]', sim);
    const chip = (k) => $(`[data-chip="${k}"]`, sim);
    const chipText = (k, t) => { const c = chip(k); if (c) $('[data-chip-text]', c).textContent = t; };
    const steps = $$('.brix-sim__steps i', sim);
    let idx = -1; let auto = !reduce; let visible = false; let run = 0; let timer;

    const typeInto = async (el, text, token) => {
      if (reduce) { el.textContent = text; return; }
      el.textContent = '';
      for (const ch of text) { if (token !== run) return; el.textContent += ch; await wait(70); }
    };
    const fillOtp = async (token) => {
      const boxes = $$('[data-otp] i', sim); const sms = $('[data-sms]', sim); const ok = $('[data-otp-ok]', sim);
      boxes.forEach((b) => { b.textContent = ''; b.classList.remove('is-filled'); });
      $('[data-otp]', sim).classList.remove('is-ok'); ok.classList.remove('is-in'); sms.classList.remove('is-in');
      await wait(reduce ? 0 : 350); if (token !== run) return;
      sms.classList.add('is-in');
      await wait(reduce ? 0 : 700);
      for (let i = 0; i < 6; i++) { if (token !== run) return; boxes[i].textContent = '481729'[i]; boxes[i].classList.add('is-filled'); await wait(reduce ? 0 : 160); }
      $('[data-otp]', sim).classList.add('is-ok'); ok.classList.add('is-in');
      chip('verified').classList.add('is-good'); chipText('verified', '+91 98XXX XXX10 verified');
    };

    const go = (i) => {
      run++;
      const token = run;
      idx = Math.max(0, Math.min(order.length - 1, i));
      order.forEach((k, n) => {
        const s = screens[k];
        s.classList.toggle('is-active', n === idx);
        s.classList.toggle('is-leaving', n < idx);
        s.inert = n !== idx;
      });
      bar.style.width = `${Math.min(idx + 1, 4) * 25}%`;
      label.textContent = idx < 4 ? `Step ${idx + 1} of 4` : 'Done';
      steps.forEach((s, n) => s.classList.toggle('is-on', n <= Math.min(idx, 3)));
      sim.classList.add('is-running');
      $$('.brix-sim__chip', sim).forEach((c) => c.classList.remove('is-lit'));
      const k = order[idx];
      if (k === 'phone') {
        chip('verified').classList.remove('is-good'); chipText('verified', 'Waiting for OTP');
        chip('conversion').classList.remove('is-good'); chipText('conversion', '1-popup checkout');
        typeInto($('[data-type]', sim), '98XXX XXX10', token);
      }
      if (k === 'otp') { chip('verified').classList.add('is-lit'); fillOtp(token); }
      if (k === 'address') chip('conversion').classList.add('is-lit');
      if (k === 'summary') { chip('prepaid').classList.add('is-lit'); chipText('prepaid', 'Pay Online offered · 5% off'); }
      if (k === 'done') { chip('conversion').classList.add('is-good'); chipText('conversion', 'Order placed in 1 popup'); }
      schedule();
    };
    const dwell = [2300, 3300, 2300, 2600, 4200];
    const schedule = () => {
      clearTimeout(timer);
      if (!auto || !visible) return;
      timer = setTimeout(() => go(idx >= order.length - 1 ? 0 : idx + 1), idx < 0 ? 1200 : dwell[idx]);
    };
    const takeOver = () => { auto = false; clearTimeout(timer); };

    $('[data-sim-start]', sim).addEventListener('click', () => { takeOver(); go(0); });
    $$('[data-sim-next]', sim).forEach((b) => b.addEventListener('click', () => { takeOver(); go(idx + 1); }));
    $('[data-sim-replay]', sim).addEventListener('click', () => { takeOver(); go(0); });
    onVisible(sim, (v) => { visible = v; if (v && idx < 0) go(0); else schedule(); }, 0.3);
    if (reduce) go(0);

    // Protection chip cycles through sample events.
    const guardMsgs = ['Per-IP limit on', 'Blocked: 6 orders from 1 IP', 'OTP limit on', 'Blocked: 5 orders, same phone'];
    let g = 0;
    if (!reduce) setInterval(() => { if (!visible) return; g = (g + 1) % guardMsgs.length; chipText('protection', guardMsgs[g]); chip('protection').classList.toggle('is-lit', g % 2 === 1); }, 3200);
  }

  /* ===================================================== COMPARE STAGE */
  const compare = $('[data-compare]');
  if (compare) {
    let touched = false;
    const set = (mode) => {
      compare.dataset.mode = mode;
      $$('[data-mode-set]', compare).forEach((b) => b.setAttribute('aria-selected', String(b.dataset.modeSet === mode)));
    };
    $$('[data-mode-set]', compare).forEach((b) => b.addEventListener('click', () => { touched = true; set(b.dataset.modeSet); }));
    compare.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowRight' || e.key === 'ArrowLeft') { touched = true; set(compare.dataset.mode === 'old' ? 'new' : 'old'); $(`[data-mode-set="${compare.dataset.mode}"]`, compare).focus(); }
    });
    let fired = false;
    onVisible(compare, (v) => { if (v && !fired && !reduce) { fired = true; setTimeout(() => { if (!touched) set('new'); }, 2600); } }, 0.5);
  }

  /* ======================================================= PRODUCT TOUR */
  const tour = $('[data-tour]');
  if (tour) {
    const tabs = $$('[data-tour-tab]', tour);
    const crumb = $('[data-tour-crumb]', tour);
    const ms = 7000;
    tour.style.setProperty('--tour-ms', ms + 'ms');
    let current = 0; let auto = !reduce; let hover = false; let visible = false; let t;

    const activate = (i, focus) => {
      current = (i + tabs.length) % tabs.length;
      tabs.forEach((tab, n) => {
        const on = n === current;
        tab.setAttribute('aria-selected', String(on));
        tab.tabIndex = on ? 0 : -1;
        const panel = document.getElementById(tab.getAttribute('aria-controls'));
        panel.hidden = !on;
        if (on) { panel.classList.remove('is-play'); void panel.offsetWidth; panel.classList.add('is-play'); }
      });
      const tab = tabs[current];
      crumb.textContent = $('.brix-tour__tname', tab).textContent;
      if (focus) tab.focus();
      if (window.innerWidth <= 1024) tab.scrollIntoView({ block: 'nearest', inline: 'nearest', behavior: reduce ? 'auto' : 'smooth' });
      // restart the timer bar
      const timerBar = $('.brix-tour__timer i', tab); if (timerBar) { timerBar.style.animation = 'none'; void timerBar.offsetWidth; timerBar.style.animation = ''; }
      schedule();
    };
    const schedule = () => {
      clearTimeout(t);
      tour.classList.toggle('is-auto', auto && visible);
      tour.classList.toggle('is-paused', hover);
      if (auto && visible && !hover) t = setTimeout(() => activate(current + 1), ms);
    };
    tabs.forEach((tab, i) => {
      tab.addEventListener('click', () => { auto = false; activate(i); });
      tab.addEventListener('keydown', (e) => {
        const map = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 };
        if (map[e.key]) { e.preventDefault(); auto = false; activate(current + map[e.key], true); }
        if (e.key === 'Home') { e.preventDefault(); auto = false; activate(0, true); }
        if (e.key === 'End') { e.preventDefault(); auto = false; activate(tabs.length - 1, true); }
      });
    });
    tour.addEventListener('pointerenter', () => { hover = true; schedule(); });
    tour.addEventListener('pointerleave', () => { hover = false; schedule(); });
    tour.addEventListener('focusin', () => { hover = true; schedule(); });
    tour.addEventListener('focusout', () => { hover = false; schedule(); });
    tour.addEventListener('click', (e) => { if (e.target.closest('.brix-tour__panels')) auto = false; });
    onVisible(tour, (v) => { visible = v; schedule(); }, 0.25);

    // Panel: place order toast
    const toast = $('[data-tour-toast]', tour);
    $('[data-tour-action="place"]', tour).addEventListener('click', () => { toast.classList.add('is-in'); setTimeout(() => toast.classList.remove('is-in'), 2800); });
    // Panel: otp replay
    $('[data-tour-action="otp"]', tour).addEventListener('click', () => { const p = $('[data-panel="otp"]', tour); p.classList.remove('is-play'); void p.offsetWidth; p.classList.add('is-play'); });

    // Panel: fees
    const fees = $('[data-tp-fees]', tour);
    if (fees) {
      let type = 'fixed';
      const range = $('[data-fee-range]', fees);
      const upd = () => {
        const sub = 2499;
        const cart = $('[data-cart-disc]', fees).checked ? sub * 0.05 : 0;
        const coupon = $('[data-coupon]', fees).checked ? Math.min(sub * 0.1, 100) : 0;
        const fee = type === 'fixed' ? +range.value : sub * (+range.value / 10) / 100;
        $('[data-fee-val]', fees).textContent = type === 'fixed' ? inr(+range.value) : (+range.value / 10).toFixed(1) + '%';
        $('[data-row-cart]', fees).hidden = !cart; $('[data-out-cart]', fees).textContent = '−' + inr(cart);
        $('[data-row-coupon]', fees).hidden = !coupon; $('[data-out-coupon]', fees).textContent = '−' + inr(coupon);
        $('[data-out-fee]', fees).textContent = inr(fee);
        $('[data-out-total]', fees).textContent = inr(sub - cart - coupon + fee);
        if (window.BRIX) BRIX.fillRange(range);
      };
      $$('[data-fee-type]', fees).forEach((b) => b.addEventListener('click', () => {
        type = b.dataset.feeType; radio(b.parentElement, b);
        range.value = type === 'fixed' ? 49 : 20; upd();
      }));
      range.addEventListener('input', upd);
      $$('input[type="checkbox"]', fees).forEach((c) => c.addEventListener('change', upd));
      upd();
    }

    // Panel: shipping dates + radios
    const dates = $('[data-tp-dates]', tour);
    if (dates) {
      const fmtDay = new Intl.DateTimeFormat('en-IN', { weekday: 'short' });
      for (let i = 2; i < 7; i++) {
        const d = new Date(); d.setDate(d.getDate() + i);
        const b = document.createElement('button');
        b.type = 'button'; b.setAttribute('role', 'radio'); b.setAttribute('aria-checked', String(i === 2));
        b.innerHTML = `<span>${fmtDay.format(d)}</span><b>${d.getDate()}</b>`;
        dates.append(b);
      }
    }
    $$('[data-panel] [role="radiogroup"]', tour).forEach((g) => g.addEventListener('click', (e) => {
      const b = e.target.closest('[role="radio"]'); if (b && g.contains(b)) radio(g, b);
    }));

    // Panel: prepaid
    const pp = $('[data-tp-prepaid]', tour);
    if (pp) {
      const r = $('[data-pp-range]', pp);
      const upd = () => {
        const pct = +r.value; const save = Math.min(2499 * pct / 100, 150);
        $('[data-pp-pct]', pp).textContent = pct + '%';
        $('[data-pp-tag]', pp).textContent = pct ? `${pct}% off` : 'No discount';
        $('[data-pp-price]', pp).textContent = inr(2499 - save);
        $('[data-pp-save]', pp).textContent = inr(save) + (2499 * pct / 100 > 150 ? ' (capped)' : '');
      };
      r.addEventListener('input', upd); upd();
    }

    // Panel: status webhooks
    const st = $('[data-tp-status]', tour);
    if (st) {
      const flow = { Shipped: ['Delivered', 'green'], Delivered: ['RTO', 'red'], RTO: ['Refunded', 'amber'], Cancelled: ['Refunded', 'amber'], Refunded: ['Shipped', 'blue'] };
      $('[data-tour-action="webhook"]', st).addEventListener('click', () => {
        const rows = $$('[data-order]', st);
        const row = rows.find((r) => $('.brix-pill', r).textContent === 'Shipped') || rows[Math.floor(Math.random() * rows.length)];
        const pill = $('.brix-pill', row);
        const [next, tone] = flow[pill.textContent] || ['Delivered', 'green'];
        pill.textContent = next; pill.className = 'brix-pill brix-pill--' + tone;
        row.classList.remove('is-flash'); void row.offsetWidth; row.classList.add('is-flash');
        const li = document.createElement('li');
        li.innerHTML = `<b>${row.dataset.order}</b> ${next} <small>just now</small>`;
        const feed = $('[data-feed]', st); feed.prepend(li);
        while (feed.children.length > 5) feed.lastChild.remove();
      });
    }

    // Panel: protection
    const guard = $('[data-tp-guard]', tour);
    if (guard) {
      let n = 0;
      const list = $('[data-attempts]', guard); const count = $('[data-ip-count]', guard);
      $('[data-tour-action="attempt"]', guard).addEventListener('click', () => {
        n++;
        if (n === 1) list.innerHTML = '';
        const blocked = n > 3;
        const li = document.createElement('li');
        if (blocked) li.className = 'is-blocked';
        li.innerHTML = `<span>Attempt ${n} · IP 103.x.x.21</span><span class="brix-pill ${blocked ? 'brix-pill--red' : 'brix-pill--green'}">${blocked ? 'Blocked by per-IP limit' : 'Allowed'}</span>`;
        list.prepend(li);
        while (list.children.length > 6) list.lastChild.remove();
        count.textContent = `${Math.min(n, 3)} / 3`;
        count.parentElement.classList.toggle('is-tripped', blocked);
        if (n >= 7) { n = 0; }
      });
    }

    // Panel: dashboard
    const dash = $('[data-tp-dash]', tour);
    if (dash) {
      const barsEl = $('[data-bars]', dash);
      for (let i = 0; i < 14; i++) barsEl.append(document.createElement('i'));
      const seeded = (seed) => () => { seed = (seed * 9301 + 49297) % 233280; return seed / 233280; };
      const draw = (days) => {
        const rnd = seeded(days * 7 + 3);
        $$('i', barsEl).forEach((b) => b.style.setProperty('--h', `${30 + Math.round(rnd() * 65)}%`));
        const k = days / 7;
        const set = (key, v) => { $(`[data-kpi="${key}"]`, dash).textContent = v; };
        set('orders', Math.round(184 * k).toLocaleString('en-IN'));
        set('verified', Math.round(161 * k).toLocaleString('en-IN'));
        set('prepaid', Math.round(43 * k).toLocaleString('en-IN'));
        set('delivered', Math.round(149 * k).toLocaleString('en-IN'));
        set('ship', inr(7360 * k));
        set('free', Math.round(58 * k).toLocaleString('en-IN'));
      };
      $$('[data-days]', dash).forEach((b) => b.addEventListener('click', () => draw(+b.dataset.days)));
      draw(7);
    }
  }

  /* ================================================ COD GROWTH CHALLENGE */
  const game = $('[data-game]');
  if (game) {
    const KEY = 'brixCodChallenge.v1';
    const LEVELS = JSON.parse(game.dataset.levels);
    const BADGES = { otp: 'OTP Ace', fraud: 'Fraud Spotter', margin: 'Margin Keeper', rules: 'Rule Maker', first: 'First COD Order', prepaid: 'Prepaid Promoter', speed: 'Speed Runner' };
    const TOTAL = 5;
    const stage = $('[data-stage]', game);
    const toastEl = $('[data-toast]', game);
    const fresh = (best = 0) => ({ v: 1, started: false, xp: 0, done: {}, badges: [], answers: 0, correct: 0, startedAt: null, finishedAt: null, best, prepaidPct: 5 });
    const load = () => { try { const s = JSON.parse(localStorage.getItem(KEY)); return s && s.v === 1 ? s : fresh(); } catch (e) { return fresh(); } };
    const save = () => { try { localStorage.setItem(KEY, JSON.stringify(S)); } catch (e) { /* storage blocked: progress lasts this visit */ } };
    let S = load();

    const levelOf = (xp) => { let l = 0; LEVELS.forEach(([, min], i) => { if (xp >= min) l = i; }); return l; };
    const nextOpen = () => { for (let i = 0; i < TOTAL; i++) if (!S.done[i]) return i; return TOTAL; };
    const allDone = () => nextOpen() === TOTAL;

    let toastTimer;
    const toast = (html) => {
      toastEl.innerHTML = html; toastEl.classList.add('is-in');
      clearTimeout(toastTimer); toastTimer = setTimeout(() => toastEl.classList.remove('is-in'), 2600);
    };
    const queue = []; let showing = false;
    const say = (html) => { queue.push(html); if (!showing) pump(); };
    const pump = async () => { showing = true; while (queue.length) { toast(queue.shift()); await wait(1500); } showing = false; };

    const renderHud = () => {
      const l = levelOf(S.xp);
      const [name, min] = LEVELS[l];
      const next = LEVELS[l + 1];
      $('[data-lvl-num]', game).textContent = l + 1;
      $('[data-lvl-name]', game).textContent = name;
      $('[data-xp]', game).textContent = S.xp;
      const pct = next ? Math.round(((S.xp - min) / (next[1] - min)) * 100) : 100;
      $('[data-xp-bar]', game).style.width = pct + '%';
      $('[data-xp-progress]', game).setAttribute('aria-valuenow', String(pct));
      $('[data-xp-next]', game).textContent = next ? `· ${next[1] - S.xp} XP to ${next[0]}` : '· Top level reached';
      $$('[data-pip]', game).forEach((p) => p.classList.toggle('is-on', +p.dataset.pip <= l));
      const open = nextOpen();
      $$('[data-mission-btn]', game).forEach((b) => {
        const i = +b.dataset.missionBtn;
        const done = !!S.done[i];
        b.disabled = !S.started || (!done && i !== open);
        b.classList.toggle('is-done', done);
        b.classList.toggle('is-current', S.started && i === open);
        if (done) $('[data-mission-xp]', b).textContent = `+${S.done[i].xp} XP`;
      });
      $$('[data-badge]', game).forEach((b) => {
        const have = S.badges.includes(b.dataset.badge);
        b.classList.toggle('is-earned', have);
        $('[data-badge-state]', b).textContent = have ? 'earned' : 'locked';
      });
      $('[data-badge-count]', game).textContent = `${S.badges.length} / ${Object.keys(BADGES).length}`;
    };

    const addXp = (n) => {
      if (n <= 0) return;
      const before = levelOf(S.xp);
      S.xp += n;
      say(`<b>+${n} XP</b>`);
      const after = levelOf(S.xp);
      if (after > before) {
        say(`Level up! <b>${LEVELS[after][0]}</b>`);
        const lv = $('[data-lvl-num]', game); lv.classList.remove('is-up'); void lv.offsetWidth; lv.classList.add('is-up');
      }
    };
    const badge = (key) => {
      if (S.badges.includes(key)) return;
      S.badges.push(key);
      say(`Badge unlocked: <b>${BADGES[key]}</b>`);
      const el = $(`[data-badge="${key}"]`, game);
      if (el) { el.classList.add('is-new'); setTimeout(() => el.classList.remove('is-new'), 1000); }
    };
    const answer = (ok, n = 1) => { S.answers += n; S.correct += ok === true ? n : (typeof ok === 'number' ? ok : 0); };

    const mount = (tpl) => {
      const t = $(`template[data-tpl="${tpl}"]`, game);
      stage.innerHTML = '';
      stage.append(t.content.cloneNode(true));
      if (window.BRIX && BRIX.fillRange) $$('.brix-range', stage).forEach((r) => { BRIX.fillRange(r); r.addEventListener('input', () => BRIX.fillRange(r)); });
      return stage.firstElementChild;
    };
    const feedback = (root, text, ok) => { const f = $('[data-feedback]', root); f.textContent = text; f.className = 'brix-m__feedback ' + (ok ? 'is-ok' : 'is-bad'); };
    const focusStage = () => { stage.focus({ preventScroll: true }); if (game.getBoundingClientRect().top < 0) game.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' }); };

    const complete = (i, xp, practice) => {
      if (!practice) {
        S.done[i] = { xp };
        addXp(xp);
        if (allDone()) {
          S.finishedAt = Date.now();
          if (S.finishedAt - S.startedAt < 5 * 60 * 1000) badge('speed');
          S.best = Math.max(S.best || 0, S.xp);
        } else {
          say(`Mission ${nextOpen() + 1} unlocked`);
        }
        save();
        renderHud();
      }
      setTimeout(() => { if (allDone()) showSummary(true); else showMission(nextOpen()); }, practice ? 600 : 1500);
    };

    const missions = [
      // 1. OTP
      (root, practice) => {
        const code = String(Math.floor(100000 + Math.random() * 900000));
        const boxes = $$('.brix-m-otp__box', root); const verify = $('[data-verify]', root); let mistakes = 0;
        $('[data-send]', root).addEventListener('click', (e) => {
          $('[data-code]', root).textContent = code;
          $('[data-sms]', root).hidden = false; $('[data-idle]', root).hidden = true;
          boxes.forEach((b) => { b.disabled = false; b.value = ''; });
          boxes[0].focus();
          e.currentTarget.querySelector('span').textContent = 'Resend OTP';
        });
        const ready = () => { verify.disabled = !boxes.every((b) => /^\d$/.test(b.value)); };
        boxes.forEach((b, k) => {
          b.addEventListener('input', () => { b.value = b.value.replace(/\D/g, '').slice(-1); if (b.value && boxes[k + 1]) boxes[k + 1].focus(); ready(); });
          b.addEventListener('keydown', (e) => { if (e.key === 'Backspace' && !b.value && boxes[k - 1]) boxes[k - 1].focus(); if (e.key === 'Enter' && !verify.disabled) verify.click(); });
          b.addEventListener('paste', (e) => { const d = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6); if (!d) return; e.preventDefault(); d.split('').forEach((c, j) => { if (boxes[j]) boxes[j].value = c; }); ready(); });
        });
        verify.addEventListener('click', () => {
          const entered = boxes.map((b) => b.value).join('');
          const wrap = $('.brix-m-otp__boxes', root);
          if (entered === code) {
            wrap.classList.add('is-ok'); verify.disabled = true; boxes.forEach((b) => { b.disabled = true; });
            if (!practice) answer(true);
            const xp = Math.max(40, 100 - mistakes * 20);
            feedback(root, practice ? 'Verified. (Practice run, no XP.)' : `Verified! The order can be placed. +${xp} XP`, true);
            if (!practice && mistakes === 0) badge('otp');
            complete(0, xp, practice);
          } else {
            mistakes++; if (!practice) answer(false);
            wrap.classList.remove('is-shake'); void wrap.offsetWidth; wrap.classList.add('is-shake');
            boxes.forEach((b) => { b.value = ''; }); boxes[0].focus(); ready();
            feedback(root, 'That code does not match the SMS. Check it and try again (−20 XP).', false);
          }
        });
      },
      // 2. Suspicious orders
      (root, practice) => {
        const orders = [
          { id: '#2101', who: 'Ananya R. · ₹899', sigs: [['good', 'OTP verified'], ['good', 'First order from this IP today']], bad: false, why: 'OTP verified and nothing unusual.' },
          { id: '#2102', who: 'Test Test · ₹4,999', sigs: [['warn', 'OTP not entered after 3 tries'], ['warn', 'Name looks fake']], bad: true, why: 'No OTP, no order. In India the order is placed only after the code is entered.' },
          { id: '#2103', who: 'Rahul M. · ₹1,299', sigs: [['good', 'OTP verified'], ['good', 'Returning shopper']], bad: false, why: 'Verified, returning shopper.' },
          { id: '#2104', who: 'Unknown · ₹2,499', sigs: [['good', 'OTP verified'], ['warn', '7th order from one IP in 10 min']], bad: true, why: 'The per-IP limit stops repeat orders from one connection.' },
          { id: '#2105', who: 'Sana K. · ₹749', sigs: [['warn', 'Same phone placed 5 orders today'], ['good', 'OTP verified']], bad: true, why: 'The per-phone limit caps orders from one number.' },
        ];
        const box = $('[data-orders]', root);
        orders.forEach((o) => {
          const b = document.createElement('button');
          b.type = 'button'; b.className = 'brix-m-order'; b.setAttribute('aria-pressed', 'false');
          b.innerHTML = `<span class="brix-m-order__top"><b>${o.id}</b><span class="brix-m-order__flag">⚑ <span>Flag</span></span></span><span class="brix-m-order__who">${o.who}</span>`
            + o.sigs.map(([tone, txt]) => `<span class="brix-m-order__sig is-${tone}">${tone === 'good' ? '✓' : '!'} ${txt}</span>`).join('');
          b.addEventListener('click', () => {
            const on = b.getAttribute('aria-pressed') !== 'true';
            b.setAttribute('aria-pressed', String(on)); $('.brix-m-order__flag span', b).textContent = on ? 'Flagged' : 'Flag';
          });
          box.append(b);
        });
        const btn = $('[data-review]', root); let reviewed = false;
        btn.addEventListener('click', () => {
          const cards = $$('.brix-m-order', box);
          if (reviewed) { complete(1, btn.dataset.xp ? +btn.dataset.xp : 0, practice); btn.disabled = true; return; }
          if (!cards.some((c) => c.getAttribute('aria-pressed') === 'true')) { feedback(root, 'Flag at least one order first.', false); return; }
          let good = 0; let falseFlags = 0; let right = 0;
          cards.forEach((c, k) => {
            const flagged = c.getAttribute('aria-pressed') === 'true'; const o = orders[k];
            const ok = flagged === o.bad; if (ok) right++;
            if (flagged && o.bad) good++; if (flagged && !o.bad) falseFlags++;
            const v = document.createElement('span');
            v.className = 'brix-m-order__verdict ' + (ok ? 'is-ok' : 'is-bad');
            v.textContent = (ok ? '✓ ' : '✗ ') + (o.bad ? 'Suspicious. ' : 'Looks fine. ') + o.why;
            c.append(v);
          });
          box.classList.add('is-reviewed'); reviewed = true;
          const xp = Math.max(0, good * 40 - falseFlags * 25);
          if (!practice) { answer(right, 0); S.answers += cards.length; if (good === 3 && falseFlags === 0) badge('fraud'); }
          feedback(root, `${good} of 3 suspicious orders caught${falseFlags ? `, ${falseFlags} false flag${falseFlags > 1 ? 's' : ''}` : ''}. ${practice ? '(Practice run.)' : `+${xp} XP`}`, good === 3 && !falseFlags);
          btn.dataset.xp = xp; btn.querySelector('span').textContent = 'Continue';
        });
      },
      // 3. Prepaid discount
      (root, practice) => {
        const price = 1999; let cap = null; let mistakes = 0;
        const r = $('[data-pct]', root);
        const upd = () => {
          const pct = +r.value;
          const raw = price * pct / 100;
          const off = cap === null ? raw : Math.min(raw, cap === '' ? Infinity : +cap);
          $('[data-pct-out]', root).textContent = pct + '%';
          $('[data-price]', root).textContent = inr(price - off);
          const tag = $('[data-tag]', root); tag.hidden = !pct; tag.textContent = `${pct}% off`;
          $('[data-save]', root).textContent = pct ? `You save ${inr(off)}${off < raw ? ' (capped)' : ''} · was ${inr(price)}` : `Product price ${inr(price)}`;
        };
        r.addEventListener('input', upd);
        $$('[data-cap]', root).forEach((b) => b.addEventListener('click', () => { cap = b.dataset.cap; radio(b.parentElement, b); upd(); }));
        upd();
        $('[data-save-btn]', root).addEventListener('click', (e) => {
          const pct = +r.value;
          if (cap === null) { feedback(root, 'Choose a maximum discount (cap) first.', false); return; }
          const pctOk = pct >= 5 && pct <= 10; const capOk = cap === '150';
          if (pctOk && capOk) {
            if (!practice) { answer(true); S.prepaidPct = pct; }
            const xp = Math.max(40, 100 - mistakes * 20);
            if (!practice && mistakes === 0) badge('margin');
            feedback(root, practice ? 'Saved. (Practice run.)' : `Saved: ${pct}% off for paying online, capped at ₹150. +${xp} XP`, true);
            e.currentTarget.disabled = true;
            complete(2, xp, practice);
          } else {
            mistakes++; if (!practice) answer(false);
            feedback(root, (!pctOk ? 'The brief asks for 5–10% off.' : 'The brief asks for a ₹150 cap.') + ' Adjust and save again (−20 XP).', false);
          }
        });
      },
      // 4. Shipping rules
      (root, practice) => {
        const types = ['Zone', 'PIN code', 'Weight', 'Order value'];
        const reqs = [
          ['Charge more for parcels over 2 kg', 'Weight'],
          ['A special rate for PIN codes starting 4110', 'PIN code'],
          ['Free shipping on orders over ₹999', 'Order value'],
          ['North-East states cost more to ship to', 'Zone'],
        ];
        const box = $('[data-rules]', root); const check = $('[data-check]', root);
        const picks = new Array(reqs.length).fill(null);
        reqs.forEach(([text], k) => {
          const row = document.createElement('div'); row.className = 'brix-m-rule';
          row.innerHTML = `<p class="brix-m-rule__req">${text}<small></small></p><div class="brix-m-rule__opts" role="radiogroup" aria-label="Rule type for: ${text}">${types.map((t) => `<button type="button" role="radio" aria-checked="false">${t}</button>`).join('')}</div>`;
          $$('button', row).forEach((b) => b.addEventListener('click', () => { radio(row, b); picks[k] = b.textContent; check.disabled = picks.includes(null); }));
          box.append(row);
        });
        let checked = false;
        check.addEventListener('click', () => {
          if (checked) { check.disabled = true; complete(3, +check.dataset.xp, practice); return; }
          let right = 0;
          $$('.brix-m-rule', box).forEach((row, k) => {
            const ok = picks[k] === reqs[k][1]; if (ok) right++;
            row.classList.add(ok ? 'is-ok' : 'is-bad');
            $('small', row).textContent = ok ? `✓ ${reqs[k][1]} rule` : `✗ This is a ${reqs[k][1].toLowerCase()} rule`;
            $$('button', row).forEach((b) => { b.disabled = true; });
          });
          checked = true;
          const xp = right * 30;
          if (!practice) { answer(right, 0); S.answers += reqs.length; if (right === reqs.length) badge('rules'); }
          feedback(root, `${right} of ${reqs.length} rules right. ${practice ? '(Practice run.)' : `+${xp} XP`}`, right === reqs.length);
          check.dataset.xp = xp; check.querySelector('span').textContent = 'Continue';
        });
      },
      // 5. Checkout
      (root, practice) => {
        const body = $('[data-co]', root); const stepEls = $$('.brix-m-co__steps li', root);
        const price = 1999; const pct = S.prepaidPct || 5; const online = price - Math.min(price * pct / 100, 150);
        let pin = null;
        const step = (n, html) => {
          stepEls.forEach((s, k) => s.classList.toggle('is-on', k <= n));
          body.style.animation = 'none'; void body.offsetWidth; body.style.animation = '';
          body.innerHTML = html;
        };
        const s0 = () => {
          step(0, `<div class="brix-ui-field brix-ui-field--ok"><span>Phone</span><b>+91 98XXX XXX10 ✓ verified by OTP</b></div><p class="brix-m__text">Order: Handloom cotton kurta · ${inr(price)}</p><button type="button" class="brix-btn brix-btn--dark" data-n><span>Continue</span></button>`);
          $('[data-n]', body).addEventListener('click', s1);
        };
        const s1 = () => {
          const pins = [['411001', 'Pune', 2], ['110001', 'New Delhi', 3], ['781001', 'Guwahati (North-East zone)', 5]];
          step(1, `<p class="brix-m__label">Delivery PIN code</p><div class="brix-m-caps" role="radiogroup" aria-label="Delivery PIN code">${pins.map(([p, c]) => `<button type="button" role="radio" aria-checked="false" data-pin="${p}">${p} · ${c}</button>`).join('')}</div><p class="brix-m__text" data-ship>Pick a PIN code to see shipping.</p><button type="button" class="brix-btn brix-btn--dark" data-n disabled><span>Continue</span></button>`);
          $$('[data-pin]', body).forEach((b) => b.addEventListener('click', () => {
            radio(b.parentElement, b); pin = b.dataset.pin;
            const days = pins.find((p) => p[0] === pin)[2]; const d = new Date(); d.setDate(d.getDate() + days);
            $('[data-ship]', body).innerHTML = `Shipping: <b>Free</b> (order value over ₹999 rule) · Delivery by <b>${d.toLocaleDateString('en-IN', { weekday: 'short', day: 'numeric', month: 'short' })}</b>`;
            $('[data-n]', body).disabled = false;
          }));
          $('[data-n]', body).addEventListener('click', s2);
        };
        const s2 = () => {
          step(2, `<p class="brix-m__label">How will the shopper pay?</p><div class="brix-m-co__choice"><button type="button" class="brix-m-co__opt" data-pay="online"><em>${pct}% off</em><b>Pay Online</b><small>${inr(online)} now</small></button><button type="button" class="brix-m-co__opt" data-pay="cod"><b>Cash on Delivery</b><small>${inr(price + 49)} incl. ₹49 COD fee</small></button></div>`);
          $$('[data-pay]', body).forEach((b) => b.addEventListener('click', () => s3(b.dataset.pay)));
        };
        const s3 = (pay) => {
          step(3, `<div class="brix-sim__done is-active" style="position:static;opacity:1;visibility:visible;transform:none"><svg class="brix-sim__check" viewBox="0 0 52 52" aria-hidden="true"><circle cx="26" cy="26" r="24" fill="none"/><path fill="none" d="m15 27 7 7 15-16"/></svg><b>${pay === 'online' ? 'Prepaid order placed!' : 'COD order placed!'}</b><p>#2106 created in Shopify ${pay === 'online' ? 'as a prepaid order' : 'as Cash on Delivery'}</p></div>`);
          const xp = 150 + (pay === 'online' ? 25 : 0);
          if (!practice) { badge('first'); if (pay === 'online') badge('prepaid'); }
          feedback(root, practice ? 'Done. (Practice run.)' : `Checkout complete. +${xp} XP${pay === 'online' ? ' (includes the prepaid bonus)' : ''}`, true);
          complete(4, xp, practice);
        };
        s0();
      },
    ];

    const showMission = (i) => {
      const practice = !!S.done[i];
      const root = mount('m' + i);
      if (practice) { const k = $('.brix-m__kicker', root); k.textContent = `Mission ${i + 1} of 5 · practice run (already completed, no XP)`; }
      missions[i](root, practice);
      renderHud();
      $$('[data-mission-btn]', game).forEach((b) => b.classList.toggle('is-current', +b.dataset.missionBtn === i));
      focusStage();
    };

    const fmtTime = (ms) => { const s = Math.max(0, Math.round(ms / 1000)); return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`; };
    const showSummary = (celebrate) => {
      const done = $('[data-complete]', game);
      $('[data-sum-level]', game).textContent = LEVELS[levelOf(S.xp)][0];
      $('[data-sum-xp]', game).textContent = S.xp;
      $('[data-sum-acc]', game).textContent = S.answers ? Math.round((S.correct / S.answers) * 100) + '%' : '—';
      $('[data-sum-time]', game).textContent = S.finishedAt ? fmtTime(S.finishedAt - S.startedAt) : '—';
      $('[data-sum-badges]', game).textContent = `${S.badges.length} / ${Object.keys(BADGES).length}`;
      $('[data-sum-best]', game).textContent = `Best score in this browser: ${S.best || S.xp} XP`;
      done.hidden = false;
      if (celebrate) confetti($('[data-confetti]', game));
      $('[data-game-replay]', game).focus({ preventScroll: true });
      stage.innerHTML = `<div class="brix-m brix-m--intro"><span class="brix-m__icon">🏆</span><h3 class="brix-m__title">Challenge complete</h3><p class="brix-m__text">You reached <b>${LEVELS[levelOf(S.xp)][0]}</b> with ${S.xp} XP. Replay any mission for practice, or start over for a better score.</p><button type="button" class="brix-btn brix-btn--ghost" data-show-sum><span>See my score</span></button></div>`;
      $('[data-show-sum]', stage).addEventListener('click', () => showSummary(false));
    };
    $('[data-complete]', game).addEventListener('click', (e) => { if (e.target === e.currentTarget) e.currentTarget.hidden = true; });
    game.addEventListener('keydown', (e) => { if (e.key === 'Escape') $('[data-complete]', game).hidden = true; });

    const start = () => { const best = S.best; S = fresh(best); S.started = true; S.startedAt = Date.now(); save(); $('[data-complete]', game).hidden = true; renderHud(); showMission(0); };
    const intro = () => { const root = mount('intro'); $('[data-start]', root).addEventListener('click', start); };

    $$('[data-mission-btn]', game).forEach((b) => b.addEventListener('click', () => { $('[data-complete]', game).hidden = true; showMission(+b.dataset.missionBtn); }));
    $('[data-game-replay]', game).addEventListener('click', start);
    const resetBtn = $('[data-game-reset]', game); let armed = false; let armT;
    resetBtn.addEventListener('click', () => {
      if (!armed) { armed = true; resetBtn.lastChild.textContent = ' Click again to reset'; armT = setTimeout(() => { armed = false; resetBtn.lastChild.textContent = ' Reset progress'; }, 3000); return; }
      clearTimeout(armT); armed = false; resetBtn.lastChild.textContent = ' Reset progress';
      S = fresh(S.best); save(); renderHud(); $('[data-complete]', game).hidden = true; intro();
    });

    renderHud();
    if (!S.started) intro();
    else if (allDone()) showSummary(false), $('[data-complete]', game).hidden = true;
    else showMission(nextOpen());
  }

  function confetti(canvas) {
    if (!canvas || reduce) return;
    const ctx = canvas.getContext('2d');
    const rect = canvas.getBoundingClientRect();
    const dpr = Math.min(2, window.devicePixelRatio || 1);
    canvas.width = rect.width * dpr; canvas.height = rect.height * dpr; ctx.scale(dpr, dpr);
    const colors = ['#7C3AED', '#A78BFA', '#F0ABFC', '#FBBF24', '#4ADE80', '#ffffff'];
    const parts = Array.from({ length: 150 }, () => ({
      x: rect.width / 2 + (Math.random() - 0.5) * 120, y: rect.height * 0.35,
      vx: (Math.random() - 0.5) * 12, vy: -Math.random() * 12 - 4, r: Math.random() * 6 + 4,
      c: colors[Math.floor(Math.random() * colors.length)], a: Math.random() * Math.PI, va: (Math.random() - 0.5) * 0.3,
    }));
    const t0 = performance.now();
    const frame = (t) => {
      ctx.clearRect(0, 0, rect.width, rect.height);
      parts.forEach((p) => { p.vy += 0.32; p.vx *= 0.99; p.x += p.vx; p.y += p.vy; p.a += p.va; ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.a); ctx.fillStyle = p.c; ctx.fillRect(-p.r / 2, -p.r / 4, p.r, p.r / 2); ctx.restore(); });
      if (t - t0 < 3200) requestAnimationFrame(frame); else ctx.clearRect(0, 0, rect.width, rect.height);
    };
    requestAnimationFrame(frame);
  }

  /* ============================================================ JOURNEY */
  const how = $('[data-how]');
  if (how) {
    const path = $('.brix-how__path', how);
    const stepsEls = $$('[data-how-step]', how);
    const hasGsap = window.gsap && window.ScrollTrigger && !reduce;
    if (hasGsap) {
      gsap.registerPlugin(ScrollTrigger);
      ScrollTrigger.create({
        trigger: how, start: 'top 75%', end: 'bottom 60%', scrub: 0.6,
        onUpdate: (self) => {
          path.style.setProperty('--draw', (1 - self.progress).toFixed(3));
          stepsEls.forEach((s, i) => { if (self.progress >= i / stepsEls.length + 0.02) s.classList.add('is-on'); });
        },
      });
    } else {
      path.style.setProperty('--draw', 0);
    }
    if ('IntersectionObserver' in window) {
      const io = new IntersectionObserver((en) => en.forEach((e) => { if (e.isIntersecting) { e.target.classList.add('is-on'); io.unobserve(e.target); } }), { threshold: 0.6 });
      stepsEls.forEach((s) => io.observe(s));
    } else stepsEls.forEach((s) => s.classList.add('is-on'));
  }

  /* ========================================================= CALCULATOR */
  const calc = $('[data-calc]');
  if (calc) {
    const plans = JSON.parse(calc.dataset.plans || '[]');
    const form = $('[data-calc-form]', calc);
    form.addEventListener('submit', (e) => e.preventDefault());
    let currency = 'INR';
    const money = (n) => currency === 'INR' ? '₹' + Math.round(n).toLocaleString('en-IN') : '$' + Math.round(n).toLocaleString('en-US');
    const num = (k) => $(`[data-calc-num="${k}"]`, calc);
    const rng = (k) => $(`[data-calc-range="${k}"]`, calc);
    const clamp = (k, v) => { const r = rng(k); return Math.min(+r.max, Math.max(+r.min, isNaN(v) ? +r.min : v)); };
    const val = (k) => clamp(k, parseFloat(num(k).value));
    const out = (k, v) => { const el = $(`[data-out="${k}"]`, calc); if (el) el.textContent = v; };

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
      $('[data-seg="fake"]', calc).style.width = fp + '%';
      $('[data-seg="rto"]', calc).style.width = rp + '%';
      $('[data-seg="ok"]', calc).style.width = ok + '%';
      out('fakepct', fp + '%'); out('rtopct', rp + '%'); out('okpct', Math.round(ok) + '%');
      const plan = plans.find((p) => p.limit === null || orders <= p.limit);
      const planEl = $('[data-out="plan"]', calc);
      planEl.innerHTML = '';
      if (plan) {
        planEl.append(`At ${Math.round(orders).toLocaleString('en-IN')} COD orders a month, the `);
        const b = document.createElement('b'); b.textContent = plan.name; planEl.append(b);
        planEl.append(plan.limit === null ? ' plan (no order limit) covers you. ' : ` plan (up to ${plan.limit.toLocaleString('en-IN')} a month) covers you. `);
        const a = document.createElement('a'); a.href = '/pricing'; a.textContent = 'See plans'; planEl.append(a);
      }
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
  }

  /* ======================================================= SCROLL MOTION */
  if (window.gsap && window.ScrollTrigger && !reduce && window.innerWidth > 1024) {
    gsap.registerPlugin(ScrollTrigger);
    $$('.brix-hero [data-parallax]').forEach((el) => {
      gsap.to(el, { y: +el.dataset.parallax, ease: 'none', scrollTrigger: { trigger: '.brix-hero', start: 'top top', end: 'bottom top', scrub: 0.8 } });
    });
    const tourWin = $('.brix-tour__window');
    if (tourWin) gsap.fromTo(tourWin, { rotateX: 8, y: 40, transformPerspective: 1400 }, { rotateX: 0, y: 0, ease: 'none', scrollTrigger: { trigger: tourWin, start: 'top 95%', end: 'top 45%', scrub: 0.6 } });
  }
})();

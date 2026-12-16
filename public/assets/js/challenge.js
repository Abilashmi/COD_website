/* BRIX COD: the COD Growth Challenge. Five missions on a demo store.
   Score is kept in this browser; XP goes to the site-wide level (quest.js). */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const reduce = BRIX.reduceMotion;
  const inr = (n) => '₹' + Math.round(n).toLocaleString('en-IN');
  const radio = (group, btn) => $$('[role="radio"]', group).forEach((b) => b.setAttribute('aria-checked', String(b === btn)));
  const game = $('[data-game]');
  if (!game) return;

  const KEY = 'brixCodChallenge.v1';
  const BADGES = { otp: 'OTP Ace', fraud: 'Fraud Spotter', margin: 'Margin Keeper', rules: 'Rule Maker', first: 'First COD Order', prepaid: 'Prepaid Promoter', speed: 'Speed Runner' };
  const TOTAL = 5;
  const stage = $('[data-stage]', game);
  const fresh = (best = 0) => ({ v: 1, started: false, xp: 0, done: {}, badges: [], answers: 0, correct: 0, startedAt: null, finishedAt: null, best, prepaidPct: 5 });
  const load = () => { try { const s = JSON.parse(localStorage.getItem(KEY)); return s && s.v === 1 ? s : fresh(); } catch (e) { return fresh(); } };
  const save = () => { try { localStorage.setItem(KEY, JSON.stringify(S)); } catch (e) { /* storage blocked: progress lasts this visit */ } };
  let S = load();

  const nextOpen = () => { for (let i = 0; i < TOTAL; i++) if (!S.done[i]) return i; return TOTAL; };
  const allDone = () => nextOpen() === TOTAL;

  const renderHud = () => {
    $('[data-xp]', game).textContent = S.xp;
    const open = nextOpen();
    $$('[data-mission-btn]', game).forEach((b) => {
      const i = +b.dataset.missionBtn;
      const done = !!S.done[i];
      b.disabled = !S.started || (!done && i !== open);
      b.classList.toggle('is-done', done);
      b.classList.toggle('is-current', S.started && i === open);
      const xp = $('[data-mission-xp]', b); xp.dataset.full = xp.dataset.full || xp.textContent;
      xp.textContent = done ? `+${S.done[i].xp} XP` : xp.dataset.full;
    });
    $$('[data-badge]', game).forEach((b) => {
      const have = S.badges.includes(b.dataset.badge);
      b.classList.toggle('is-earned', have);
      $('[data-badge-state]', b).textContent = have ? 'earned' : 'locked';
    });
  };

  const badge = (key) => {
    if (S.badges.includes(key)) return;
    S.badges.push(key);
    BRIX.quest.toast(BADGES[key], 'Badge unlocked', 'trophy'); BRIX.sfx('power');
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
  const feedback = (root, text, ok) => { const f = $('[data-feedback]', root); f.textContent = text; f.className = 'brix-m__feedback'; void f.offsetWidth; f.classList.add(ok ? 'is-ok' : 'is-bad'); if (!ok) BRIX.sfx('wrong'); };
  const focusStage = () => { stage.focus({ preventScroll: true }); if (game.getBoundingClientRect().top < 0) game.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' }); };

  const complete = (i, xp, practice) => {
    if (!practice) {
      S.done[i] = { xp };
      S.xp += xp;
      BRIX.quest.award(`mission:${i + 1}`, xp, `Mission ${i + 1} complete`, stage);
      if (allDone()) {
        S.finishedAt = Date.now();
        if (S.finishedAt - S.startedAt < 5 * 60 * 1000) badge('speed');
        S.best = Math.max(S.best || 0, S.xp);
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
        b.innerHTML = `<span class="brix-m-order__top"><b>${o.id}</b><span class="brix-m-order__flag"><span>Flag</span></span></span><span class="brix-m-order__who">${o.who}</span>`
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
          v.textContent = (ok ? 'Right. ' : 'Wrong. ') + (o.bad ? 'Suspicious: ' : 'Looks fine: ') + o.why;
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
        step(0, `<div class="brix-ui-field"><span>Phone</span><b>+91 98XXX XXX10, verified by OTP</b></div><p class="brix-m__text">Order: Handloom cotton kurta · ${inr(price)}</p><button type="button" class="brix-btn" data-n><span>Continue</span></button>`);
        $('[data-n]', body).addEventListener('click', s1);
      };
      const s1 = () => {
        const pins = [['411001', 'Pune', 2], ['110001', 'New Delhi', 3], ['781001', 'Guwahati (North-East zone)', 5]];
        step(1, `<p class="brix-m__label">Delivery PIN code</p><div class="brix-m-caps" role="radiogroup" aria-label="Delivery PIN code">${pins.map(([p, c]) => `<button type="button" role="radio" aria-checked="false" data-pin="${p}">${p} · ${c}</button>`).join('')}</div><p class="brix-m__text" data-ship>Pick a PIN code to see shipping.</p><button type="button" class="brix-btn" data-n disabled><span>Continue</span></button>`);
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
        step(3, `<div class="brix-m-co__done">${$('template[data-art="parcel"]').innerHTML}<b>${pay === 'online' ? 'Prepaid order placed' : 'COD order placed'}</b><p>#2106 created in Shopify ${pay === 'online' ? 'as a prepaid order' : 'as Cash on Delivery'}</p></div>`);
        const xp = 150 + (pay === 'online' ? 25 : 0);
        if (!practice) { badge('first'); if (pay === 'online') badge('prepaid'); }
        feedback(root, practice ? 'Done. (Practice run.)' : `Checkout complete. +${xp} XP${pay === 'online' ? ' (includes the prepaid bonus)' : ''}`, true);
        complete(4, xp, practice);
      };
      s0();
    },
  ];

  const showMission = (i, quiet) => {
    const practice = !!S.done[i];
    const root = mount('m' + i);
    if (practice) { const k = $('.brix-m__kicker', root); k.textContent = `Mission ${i + 1} of 5 · practice run (already completed, no XP)`; }
    missions[i](root, practice);
    renderHud();
    $$('[data-mission-btn]', game).forEach((b) => b.classList.toggle('is-current', +b.dataset.missionBtn === i));
    if (!quiet) focusStage();
  };

  const fmtTime = (ms) => { const s = Math.max(0, Math.round(ms / 1000)); return `${Math.floor(s / 60)}:${String(s % 60).padStart(2, '0')}`; };
  const showSummary = (celebrate) => {
    const done = $('[data-complete]', game);
    $('[data-sum-level]', game).textContent = BRIX.quest.level();
    $('[data-sum-xp]', game).textContent = S.xp;
    $('[data-sum-acc]', game).textContent = S.answers ? Math.round((S.correct / S.answers) * 100) + '%' : '—';
    $('[data-sum-time]', game).textContent = S.finishedAt ? fmtTime(S.finishedAt - S.startedAt) : '—';
    $('[data-sum-badges]', game).textContent = `${S.badges.length} / ${Object.keys(BADGES).length}`;
    $('[data-sum-best]', game).textContent = `Best score in this browser: ${S.best || S.xp} XP`;
    done.hidden = false;
    if (celebrate) { confetti($('[data-confetti]', game)); BRIX.sfx('win'); }
    if (celebrate) $('[data-game-replay]', game).focus({ preventScroll: true });
    stage.innerHTML = `<div class="brix-m brix-m--intro">${$('template[data-art="trophy"]').innerHTML}<h3 class="brix-h2">Challenge complete</h3><p class="brix-m__text">You finished with ${S.xp} XP. Replay any mission for practice, or start over for a better score.</p><button type="button" class="brix-btn brix-btn--ghost" data-show-sum><span>See my score</span></button></div>`;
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
    if (!armed) { armed = true; resetBtn.textContent = 'Tap again to start over'; armT = setTimeout(() => { armed = false; resetBtn.textContent = 'Start over'; }, 3000); return; }
    clearTimeout(armT); armed = false; resetBtn.textContent = 'Start over';
    S = fresh(S.best); save(); renderHud(); $('[data-complete]', game).hidden = true; intro();
  });

  document.addEventListener('brix:reset', () => { S = fresh(); save(); renderHud(); $('[data-complete]', game).hidden = true; intro(); });

  renderHud();
  if (!S.started) intro();
  else if (allDone()) { showSummary(false); $('[data-complete]', game).hidden = true; }
  else showMission(nextOpen(), true);

  function confetti(canvas) {
    if (!canvas || reduce) return;
    const ctx = canvas.getContext('2d');
    const rect = canvas.getBoundingClientRect();
    const dpr = Math.min(2, window.devicePixelRatio || 1);
    canvas.width = rect.width * dpr; canvas.height = rect.height * dpr; ctx.scale(dpr, dpr);
    const parts = Array.from({ length: 70 }, () => ({
      x: Math.random() * rect.width, y: -20 - Math.random() * rect.height * 0.8, vx: (Math.random() - 0.5) * 2, vy: Math.random() * 2,
      w: 18 + Math.random() * 16, a: (Math.random() - 0.5) * 0.8, va: (Math.random() - 0.5) * 0.12,
    }));
    const t0 = performance.now();
    const frame = (t) => {
      ctx.clearRect(0, 0, rect.width, rect.height);
      ctx.fillStyle = '#fff';
      parts.forEach((p) => { // each one is a little studded brick
        p.vy += 0.16; p.x += p.vx; p.y += p.vy; p.a += p.va; const h = p.w * 0.5;
        ctx.save(); ctx.translate(p.x, p.y); ctx.rotate(p.a); ctx.fillRect(-p.w / 2, -h / 2, p.w, h); ctx.fillRect(-p.w * 0.38, -h / 2 - 3, p.w * 0.28, 3); ctx.fillRect(p.w * 0.1, -h / 2 - 3, p.w * 0.28, 3); ctx.restore();
      });
      if (t - t0 < 3200) requestAnimationFrame(frame); else ctx.clearRect(0, 0, rect.width, rect.height);
    };
    requestAnimationFrame(frame);
  }
})();

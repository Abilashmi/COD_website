/* BRIX COD: homepage sections. Comparison, feature explorer, setup sheet, steps, calculator. */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const reduce = BRIX.reduceMotion;
  const radio = (group, btn) => $$('[role="radio"]', group).forEach((b) => b.setAttribute('aria-checked', String(b === btn)));
  const whenSeen = (els, fn, options) => {
    if (reduce || !('IntersectionObserver' in window)) { els.forEach(fn); return; }
    const io = new IntersectionObserver((entries) => entries.forEach((en) => { if (en.isIntersecting) { io.unobserve(en.target); fn(en.target); } }), options);
    els.forEach((el) => io.observe(el));
  };

  /* ------------------------------------ old way crossed out, new way in */
  const versus = $('[data-versus]');
  if (versus) whenSeen([versus, ...$$('[data-versus-row]', versus)], (el) => el.classList.add('is-in'), { rootMargin: '0px 0px -18% 0px', threshold: 0.1 });

  /* ----------------------------------------------------- feature explorer
     One open at a time. On a phone, pressing the open one closes it. */
  const explore = $('[data-explore]');
  if (explore) {
    const btns = $$('[data-explore-btn]', explore); const panels = $$('[data-explore-panel]', explore);
    const wide = window.matchMedia('(min-width: 1001px)');
    const open = (key) => {
      explore.classList.add('is-live');
      btns.forEach((b) => b.setAttribute('aria-expanded', String(b.dataset.exploreBtn === key)));
      panels.forEach((p) => { p.hidden = p.dataset.explorePanel !== key; });
    };
    btns.forEach((b) => b.addEventListener('click', () => {
      const isOpen = b.getAttribute('aria-expanded') === 'true';
      if (isOpen && wide.matches) return;
      const before = b.getBoundingClientRect().top;
      open(isOpen ? '' : b.dataset.exploreBtn);
      // Keep the pressed row where it was when a panel above it closes.
      if (!wide.matches) window.scrollBy({ top: b.getBoundingClientRect().top - before, behavior: 'instant' });
    }));
    wide.addEventListener('change', () => { if (wide.matches && panels.every((p) => p.hidden)) open(btns[0].dataset.exploreBtn); });
  }

  /* ---------------------------------------------------------- setup sheet */
  const setup = $('[data-setup]');
  if (setup) {
    const stores = $$('[data-kit]', setup); const items = $$('[data-setup-item]', setup); const count = $('[data-setup-count]', setup);
    const pick = (store, focus) => {
      const kit = JSON.parse(store.dataset.kit);
      stores.forEach((s) => { const on = s === store; s.setAttribute('aria-checked', String(on)); s.tabIndex = on ? 0 : -1; });
      let n = 0;
      items.forEach((li) => {
        const on = kit.includes(li.dataset.setupItem); const sw = $('.brix-switch', li);
        if (sw.classList.contains('is-on') !== on) setTimeout(() => sw.classList.toggle('is-on', on), reduce ? 0 : 60 * n++);
        $('[data-setup-state]', li).textContent = on ? 'on' : 'off';
      });
      count.textContent = kit.length;
      if (focus) store.focus();
    };
    stores.forEach((s, i) => {
      s.addEventListener('click', () => pick(s));
      s.addEventListener('keydown', (e) => {
        const step = { ArrowDown: 1, ArrowRight: 1, ArrowUp: -1, ArrowLeft: -1 }[e.key];
        if (!step) return;
        e.preventDefault(); pick(stores[(i + step + stores.length) % stores.length], true);
      });
    });
  }

  /* ---------------------------------------------- steps: the parcel moves
     along the line as you scroll, and switches each step on as it passes. */
  const steps = $('[data-steps]');
  if (steps) {
    const list = $$('[data-step]', steps);
    if (reduce) { list.forEach((s) => s.classList.add('is-on')); steps.style.setProperty('--p', 1); } else {
      let queued = false; let shown = 0; let raf;
      const down = () => window.innerWidth <= 760;
      const target = () => {
        const r = steps.getBoundingClientRect(); const h = window.innerHeight;
        return down() ? Math.min(1, Math.max(0, (h * 0.6 - r.top) / r.height)) : Math.min(1, Math.max(0, (h * 0.82 - r.top) / (h * 0.62)));
      };
      const glide = () => {
        const to = target(); shown += (to - shown) * 0.14;
        if (Math.abs(to - shown) < 0.001) shown = to;
        steps.style.setProperty('--p', shown.toFixed(4));
        const box = steps.getBoundingClientRect();
        list.forEach((s) => {
          const r = s.getBoundingClientRect(); const at = down() ? (r.top - box.top) / box.height : (r.left - box.left) / box.width;
          if (shown > 0.01 && shown >= at - 0.01) s.classList.add('is-on');
        });
        raf = shown === to ? 0 : requestAnimationFrame(glide);
      };
      const wake = () => { if (!raf) raf = requestAnimationFrame(glide); };
      window.addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(() => { queued = false; wake(); }); } }, { passive: true });
      window.addEventListener('resize', wake); wake();
    }
  }

  /* ----------------------------------------------------------- calculator
     100 parcels: each one is 1% of the orders. */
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
    const grid = $$('[data-calc-grid] i', calc);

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
      grid.forEach((b, i) => { // good orders first, trouble at the end
        const left = 99 - i; const s = left < nf ? 'is-fake' : left < nf + nr ? 'is-rto' : '';
        if (b.className !== s) b.className = s;
      });
      out('fakepct', fp + '%'); out('rtopct', rp + '%'); out('okpct', Math.round(ok) + '%');
    };
    ['orders', 'aov', 'fake', 'rto'].forEach((k) => {
      rng(k).addEventListener('input', () => { num(k).value = rng(k).value; compute(); });
      num(k).addEventListener('input', () => { const v = parseFloat(num(k).value); if (!isNaN(v)) { rng(k).value = clamp(k, v); BRIX.fillRange(rng(k)); } compute(); });
      num(k).addEventListener('change', () => { num(k).value = val(k); });
    });
    $$('[data-currency]', calc).forEach((b) => b.addEventListener('click', () => {
      if (currency === b.dataset.currency) return;
      currency = b.dataset.currency; radio(b.parentElement, b);
      const r = rng('aov'); const n = num('aov');
      if (currency === 'USD') { r.min = 5; r.max = 500; r.step = 1; n.min = 5; n.max = 500; n.step = 1; r.value = n.value = 40; }
      else { r.min = 100; r.max = 10000; r.step = 50; n.min = 100; n.max = 10000; n.step = 50; r.value = n.value = 1200; }
      $$('[data-cur-sym]', calc).forEach((s) => { s.textContent = currency === 'INR' ? '₹' : '$'; });
      BRIX.fillRange(r);
      compute();
    }));
    compute();
  }
})();

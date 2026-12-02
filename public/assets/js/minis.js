/* BRIX COD: interactive mini product demos (bento grid + features page). Sample data only. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const inr = (n) => '₹' + Math.round(n).toLocaleString('en-IN');
  const radio = (group, btn) => $$('[role="radio"]', group).forEach((b) => b.setAttribute('aria-checked', String(b === btn)));

  const init = {
    popup(el) {
      const views = $$('.brix-mini-popup__view', el);
      const dots = $$('.brix-mini-popup__dots i', el);
      const btn = $('[data-mini-next]', el);
      const labels = ['Continue', 'Review order', 'Place COD Order', 'Start again'];
      let i = 0;
      btn.addEventListener('click', () => {
        i = (i + 1) % views.length;
        views.forEach((v, k) => v.classList.toggle('is-active', k === i));
        dots.forEach((d, k) => d.classList.toggle('is-on', k <= i));
        btn.firstChild.textContent = labels[i] + ' ';
      });
    },

    otp(el) {
      const boxes = $$('.brix-mini-otp__box', el);
      const check = () => {
        const full = boxes.every((b) => /^\d$/.test(b.value));
        el.classList.toggle('is-ok', full);
      };
      boxes.forEach((b, i) => {
        b.addEventListener('input', () => {
          b.value = b.value.replace(/\D/g, '').slice(-1);
          b.classList.toggle('is-filled', b.value !== '');
          if (b.value && boxes[i + 1]) boxes[i + 1].focus();
          check();
        });
        b.addEventListener('keydown', (e) => {
          if (e.key === 'Backspace' && !b.value && boxes[i - 1]) boxes[i - 1].focus();
          if (e.key === 'ArrowLeft' && boxes[i - 1]) boxes[i - 1].focus();
          if (e.key === 'ArrowRight' && boxes[i + 1]) boxes[i + 1].focus();
        });
        b.addEventListener('paste', (e) => {
          const digits = (e.clipboardData.getData('text') || '').replace(/\D/g, '').slice(0, 6);
          if (!digits) return;
          e.preventDefault();
          digits.split('').forEach((d, k) => { if (boxes[k]) { boxes[k].value = d; boxes[k].classList.add('is-filled'); } });
          (boxes[digits.length] || boxes[5]).focus();
          check();
        });
      });
    },

    buttons(el) {
      $$('[data-place]', el).forEach((b) => b.addEventListener('click', () => {
        el.dataset.at = b.dataset.place;
        radio(el, b);
      }));
      const rep = $('[data-replace]', el);
      rep.addEventListener('change', () => el.classList.toggle('is-replace', rep.checked));
    },

    fees(el) {
      const order = 1299; const coupon = 100;
      const out = $('[data-fee-out]', el); const total = $('[data-fee-total]', el);
      $$('[data-fee]', el).forEach((b) => b.addEventListener('click', () => {
        radio(el, b);
        const fee = b.dataset.fee === 'fixed' ? 49 : order * 0.02;
        out.textContent = b.dataset.fee === 'fixed' ? inr(fee) : `${inr(fee)} (2%)`;
        total.textContent = inr(order + fee - coupon);
      }));
    },

    shipping(el) {
      const input = $('input', el);
      const outRule = $('[data-ship-rule]', el); const outRate = $('[data-ship-rate]', el); const outDate = $('[data-ship-date]', el);
      const box = $('.brix-mini-ship__out', el);
      const rules = [
        { test: /^4/, rule: 'PIN 4xxxxx · West zone', rate: '₹39', days: 2 },
        { test: /^1/, rule: 'PIN 1xxxxx · North zone', rate: '₹49', days: 3 },
        { test: /^(78|79)/, rule: 'North-East zone', rate: '₹99', days: 5 },
        { test: /^[56]/, rule: 'PIN 5–6xxxxx · South zone', rate: '₹45', days: 3 },
        { test: /^/, rule: 'Default zone', rate: '₹59', days: 4 },
      ];
      const run = () => {
        const pin = input.value.replace(/\D/g, '').slice(0, 6);
        input.value = pin;
        if (pin.length !== 6) { outRule.textContent = 'Enter 6 digits'; outRate.textContent = '—'; outDate.textContent = '—'; return; }
        const r = rules.find((x) => x.test.test(pin));
        const d = new Date(); d.setDate(d.getDate() + r.days);
        outRule.textContent = r.rule; outRate.textContent = r.rate;
        outDate.textContent = d.toLocaleDateString('en-IN', { weekday: 'short', day: 'numeric', month: 'short' });
        box.classList.remove('is-flash'); void box.offsetWidth; box.classList.add('is-flash');
      };
      el.addEventListener('submit', (e) => { e.preventDefault(); run(); });
      $$('.brix-mini-ship__slots [role="radio"]', el).forEach((b) => b.addEventListener('click', () => radio(b.parentElement, b)));
      run();
    },

    products(el) {
      $$('.brix-switch', el).forEach((s) => s.addEventListener('change', () => {
        const state = s.closest('label').querySelector('.brix-mini-prods__state');
        state.textContent = s.checked ? state.dataset.on : state.dataset.off;
      }));
    },

    paycards(el) {
      $$('[data-pay]', el).forEach((b) => b.addEventListener('click', () => radio(el, b)));
    },

    prepaid(el) {
      const r = $('[data-pct]', el); const out = $('[data-pct-out]', el); const save = $('[data-pct-save]', el);
      const upd = () => {
        const pct = +r.value; out.textContent = pct + '%';
        const s = Math.min(2499 * pct / 100, 100);
        save.textContent = pct ? '−' + inr(s) + (2499 * pct / 100 > 100 ? ' (capped)' : '') : '₹0';
      };
      r.addEventListener('input', upd); upd();
    },

    analytics(el) {
      const btn = $('[data-send]', el);
      const lanes = $$('.brix-mini-events__lane', el);
      btn.addEventListener('click', () => {
        el.classList.remove('is-sending'); void el.offsetWidth; el.classList.add('is-sending');
        lanes.forEach((l) => { l.classList.remove('is-done'); $('[data-lane-state]', l).textContent = 'sending…'; });
        lanes.forEach((l, i) => setTimeout(() => { l.classList.add('is-done'); $('[data-lane-state]', l).textContent = '✓ purchase'; }, 900 + i * 150));
      });
    },

    status(el) {
      const flow = [['Shipped', 'blue'], ['Delivered', 'green'], ['RTO', 'red'], ['Cancelled', 'gray'], ['Refunded', 'amber']];
      const pill = $('[data-status-pill]', el); const steps = $$('.brix-mini-status__track li', el);
      let i = 0;
      $('[data-webhook]', el).addEventListener('click', () => {
        i = (i + 1) % flow.length;
        pill.textContent = flow[i][0]; pill.className = 'brix-pill brix-pill--' + flow[i][1];
        steps.forEach((s, k) => s.classList.toggle('is-on', k <= i));
        el.classList.add('is-bump'); setTimeout(() => el.classList.remove('is-bump'), 300);
      });
    },

    dashboard(el) {
      const bars = $$('.brix-mini-dash__chart i', el);
      const sets = { 7: [[42, 58, 50, 72, 64, 86, 78], '128', '₹5.2k'], 30: [[60, 48, 70, 82, 66, 90, 74], '542', '₹21.8k'] };
      $$('[data-range]', el).forEach((b) => b.addEventListener('click', () => {
        radio(el, b);
        const [h, orders, ship] = sets[b.dataset.range];
        bars.forEach((bar, k) => bar.style.setProperty('--h', h[k] + '%'));
        $('[data-kpi="orders"]', el).textContent = orders; $('[data-kpi="ship"]', el).textContent = ship;
      }));
    },

    protection(el) {
      const log = $('.brix-mini-guard__log', el);
      const btn = $('[data-attempt]', el);
      let n = 0;
      btn.addEventListener('click', () => {
        n++;
        if (n === 1) log.innerHTML = '';
        const entry = document.createElement('div');
        const blocked = n > 2;
        entry.className = 'brix-mini-guard__entry' + (blocked ? ' is-blocked' : '');
        entry.innerHTML = `<span>Order attempt ${n} · same IP</span><span class="brix-pill ${blocked ? 'brix-pill--red' : 'brix-pill--green'}">${blocked ? 'Blocked · per-IP limit' : 'Allowed'}</span>`;
        log.prepend(entry);
        while (log.children.length > 3) log.lastChild.remove();
        if (n >= 4) { btn.textContent = 'Reset'; }
        if (n >= 5) { n = 0; log.innerHTML = '<p class="brix-mini-guard__hint">Same IP, three orders in a row:</p>'; btn.textContent = 'Place test order'; }
      });
    },
  };

  $$('[data-mini]').forEach((el) => { const fn = init[el.dataset.mini]; if (fn) fn(el); });

  // Pointer glow on bento cards
  $$('.brix-bento__card').forEach((card) => card.addEventListener('pointermove', (e) => {
    const r = card.getBoundingClientRect();
    card.style.setProperty('--mx', `${e.clientX - r.left}px`);
    card.style.setProperty('--my', `${e.clientY - r.top}px`);
  }));
})();

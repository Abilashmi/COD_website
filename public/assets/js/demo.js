/* BRIX COD: "Place a COD order". The shopper's popup on one side, the store's order on
   the other. Sample data only: nothing is sent or saved. */
(() => {
  'use strict';

  const root = document.querySelector('[data-demo]');
  if (!root) return;
  const $ = (s, r = root) => r.querySelector(s);
  const $$ = (s, r = root) => Array.from(r.querySelectorAll(s));
  const inr = (n) => '₹' + Math.round(n).toLocaleString('en-IN');
  const PRICE = 1299; const FEE = 49; const OFF = 0.05;

  const form = $('[data-pop]'); const next = $('[data-pop-next]'); const nextText = $('span', next); const back = $('[data-pop-back]');
  const stepText = $('[data-pop-step]'); const meter = $('[data-pop-meter]');
  const phone = $('[data-phone]'); const phoneHelp = $('[data-phone-help]'); const cc = $('[data-cc]');
  const otp = $('[data-otp]'); const otpHelp = $('[data-otp-help]'); const sms = $('[data-sms]');
  const pin = $('[data-pin]'); const pinHelp = $('[data-pin-help]'); const pinLabel = $('[data-pin-label]');
  const name = $('[data-name]'); const addr = $('[data-addr]');
  const state = $('[data-order-state]'); const orderNo = $('[data-order-no]'); const webhook = $('[data-webhook]'); const webhookLabel = $('[data-webhook-label]');
  const track = $$('[data-track] li'); const after = $('[data-after]');
  const idle = { phone: phoneHelp.textContent, otp: otpHelp.textContent, pin: pinHelp.textContent };

  let india = true; let pay = 'cod'; let at = 0; let order = 1043; let code = '482916'; let tries = 0; let stage = -1; let ship = 39;
  const flow = () => (india ? ['phone', 'otp', 'address', 'review', 'done'] : ['phone', 'address', 'review', 'done']);

  /* The same sample shipping rules as the Dynamic Shipping demo. */
  const RULES = [
    [/^4/, 'West zone', 39], [/^1/, 'North zone', 49], [/^(78|79)/, 'North-East zone', 99], [/^[56]/, 'South zone', 45], [/^/, 'Default zone', 59],
  ];
  const rule = () => (india ? RULES.find(([re]) => re.test(pin.value)) : [null, 'Outside India, by weight', 250]);

  const log = (key, text) => {
    const row = $(`[data-log-row="${key}"]`); const out = $('[data-log-val]', row);
    if (out.textContent === text) return;
    const span = document.createElement('span'); span.textContent = text;
    out.replaceChildren(span);
    row.classList.remove('is-new'); void row.offsetWidth; row.classList.add('is-set', 'is-new');
  };
  const unlog = () => $$('[data-log-row]').forEach((row) => { row.classList.remove('is-set', 'is-new'); $('[data-log-val]', row).textContent = 'Waiting for the shopper'; });

  const bad = (field, help, text) => { field.setAttribute('aria-invalid', 'true'); help.textContent = text; help.classList.add('is-bad'); field.focus(); return false; };
  const good = (field, help, text) => { field.removeAttribute('aria-invalid'); help.textContent = text; help.classList.remove('is-bad'); return true; };

  const sum = () => {
    const adj = pay === 'cod' ? FEE : -Math.min(PRICE * OFF, 100);
    const total = PRICE + ship + adj;
    $('[data-sum-ship]').textContent = inr(ship);
    $('[data-sum-label]').textContent = pay === 'cod' ? 'COD fee' : 'Prepaid discount';
    $('[data-sum-adj]').textContent = (adj < 0 ? '−' : '') + inr(Math.abs(adj));
    $('[data-sum-total-label]').textContent = pay === 'cod' ? 'Pay on delivery' : 'Pay now';
    $('[data-sum-total]').textContent = inr(total);
    return total;
  };

  const show = (i, dir = 1) => {
    const steps = flow(); at = i;
    const key = steps[i];
    form.classList.add('is-live'); form.classList.toggle('is-back', dir < 0);
    $$('[data-pane]').forEach((p) => { p.hidden = p.dataset.pane !== key; });
    const last = steps.length - 1;
    stepText.textContent = key === 'done' ? 'Done' : `Step ${i + 1} of ${last}`;
    meter.style.transform = `scaleX(${Math.min(1, (i + 1) / last)})`;
    back.hidden = i === 0 || key === 'done';
    nextText.textContent = { phone: india ? 'Send OTP' : 'Continue', otp: 'Verify number', address: 'Review order', review: pay === 'cod' ? 'Place COD order' : 'Pay and place order', done: 'Start again' }[key];
  };

  /* -------------------------------------------------- moving through it */
  const check = {
    phone() {
      const digits = phone.value.replace(/\D/g, '');
      if (india && !/^[6-9]\d{9}$/.test(digits)) return bad(phone, phoneHelp, 'Enter a 10-digit Indian mobile number that starts with 6, 7, 8 or 9.');
      if (!india && digits.length < 7) return bad(phone, phoneHelp, 'Enter at least 7 digits.');
      good(phone, phoneHelp, india ? idle.phone : 'OTP works for Indian numbers only, so this order skips it.');
      log('phone', `${cc.textContent} ${digits.slice(0, 2)}XXX XXX${digits.slice(-2)}, stored hashed`);
      log('otp', india ? 'Code sent by SMS' : 'Not used outside India');
      return true;
    },
    otp() {
      if (otp.value.length !== 6) return bad(otp, otpHelp, 'Enter all 6 digits from the SMS.');
      if (otp.value !== code) {
        tries++;
        if (tries >= 3) {
          code = String(100000 + Math.floor(Math.random() * 900000)); tries = 0; sms.textContent = code; otp.value = '';
          log('otp', 'Limit reached, new code sent');
          return bad(otp, otpHelp, 'Too many wrong codes. We sent a new one.');
        }
        log('otp', `Wrong code, ${tries} of 3 tries used`);
        return bad(otp, otpHelp, 'That code does not match the SMS. Try again.');
      }
      good(otp, otpHelp, idle.otp); log('otp', 'Number verified');
      return true;
    },
    address() {
      if (!name.value.trim()) { name.setAttribute('aria-invalid', 'true'); name.focus(); return false; }
      if (!addr.value.trim()) { addr.setAttribute('aria-invalid', 'true'); addr.focus(); return false; }
      if (india && !/^[1-9]\d{5}$/.test(pin.value)) return bad(pin, pinHelp, 'Enter a 6-digit PIN code.');
      good(pin, pinHelp, india ? idle.pin : 'Shipping uses your rate for this zone.');
      const [, zone, rate] = rule(); ship = rate;
      log('shipping', `${zone}, ${inr(rate)}`); sum();
      return true;
    },
    review() {
      const total = sum(); const who = name.value.trim().split(/\s+/)[0] || 'The shopper';
      log('payment', pay === 'cod' ? `Cash on Delivery, collect ${inr(total)}` : `Paid online, ${inr(total)}`);
      setTimeout(() => log('order', pay === 'cod' ? 'Created as Cash on Delivery' : 'Created as paid'), 350);
      setTimeout(() => log('events', pay === 'cod' ? 'COD order event sent to both' : 'Order event sent to both'), 750);
      $('[data-done-text]').textContent = pay === 'cod' ? `${who} pays ${inr(total)} when the parcel arrives.` : `${who} has paid ${inr(total)} online.`;
      stage = 0; moveTrack(); webhook.disabled = false; after.hidden = false;
      return true;
    },
  };
  const moveTrack = () => {
    const names = ['Placed', 'Shipped', 'Delivered'];
    track.forEach((li, i) => { li.classList.toggle('is-on', i <= stage); li.classList.toggle('is-past', i < stage); });
    state.textContent = stage < 0 ? 'Not placed yet' : names[stage]; state.classList.toggle('brix-pill--solid', stage >= 0);
    webhook.disabled = stage < 0 || stage === 2;
    webhookLabel.textContent = stage === 1 ? 'Mark as delivered' : stage === 2 ? 'Delivered' : stage === 0 ? 'Mark as shipped' : 'Send a status update';
  };
  const restart = () => {
    order++; orderNo.textContent = `#${order}`; stage = -1; tries = 0; otp.value = ''; pay = 'cod';
    $$('[data-pay]').forEach((b) => b.setAttribute('aria-checked', String(b.dataset.pay === 'cod')));
    unlog(); moveTrack(); after.hidden = true; show(0, -1); phone.focus({ preventScroll: true });
  };

  form.addEventListener('submit', (e) => {
    e.preventDefault();
    const key = flow()[at];
    if (key === 'done') { restart(); return; }
    if (!check[key]()) return;
    show(at + 1);
    const now = flow()[at];
    const focus = { otp, address: name, done: $('[data-done-title]') }[now] || next;
    focus.focus({ preventScroll: true });
  });
  back.addEventListener('click', () => { show(at - 1, -1); next.focus({ preventScroll: true }); });
  webhook.addEventListener('click', () => { if (stage >= 0 && stage < 2) { stage++; moveTrack(); } });

  form.addEventListener('input', (e) => {
    const f = e.target;
    if (f === otp || f === pin || f === phone) f.value = f.value.replace(india || f === otp ? /\D/g : /[^\d A-Za-z-]/g, '');
    f.removeAttribute('aria-invalid');
    if (f === otp) good(otp, otpHelp, idle.otp);
    if (f === pin) good(pin, pinHelp, india ? idle.pin : 'Shipping uses your rate for this zone.');
    if (f === phone) good(phone, phoneHelp, india ? idle.phone : 'OTP works for Indian numbers only, so this order skips it.');
  });

  $$('[data-country]').forEach((b) => b.addEventListener('click', () => {
    india = b.dataset.country === 'in';
    $$('[data-country]').forEach((x) => x.setAttribute('aria-checked', String(x === b)));
    cc.textContent = india ? '+91' : '+971'; phone.value = india ? '9800000010' : '500000010'; phone.maxLength = india ? 10 : 12;
    name.value = india ? 'Priya S.' : 'Sara K.'; addr.value = india ? '12, MG Road, Pune' : '8 Marina Walk, Dubai';
    pinLabel.textContent = india ? 'PIN code' : 'Postal code (optional)'; pin.value = india ? '411001' : '';
    good(phone, phoneHelp, india ? idle.phone : 'OTP works for Indian numbers only, so this order skips it.');
    good(pin, pinHelp, india ? idle.pin : 'Shipping uses your rate for this zone.');
    unlog(); show(0);
  }));
  $$('[data-pay]').forEach((b) => b.addEventListener('click', () => {
    pay = b.dataset.pay; $$('[data-pay]').forEach((x) => x.setAttribute('aria-checked', String(x === b)));
    sum(); nextText.textContent = pay === 'cod' ? 'Place COD order' : 'Pay and place order';
  }));
  sum();
})();

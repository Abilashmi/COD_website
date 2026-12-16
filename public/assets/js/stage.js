/* BRIX COD: the scene at the top of the homepage. One COD order, start to finish:
   popup, OTP, order placed, parcel out, cash collected. Needs GSAP. */
(() => {
  'use strict';

  const root = document.querySelector('[data-journey]');
  if (!root || !window.gsap) return;
  const gsap = window.gsap;
  const $ = (s) => root.querySelector(s);
  const $$ = (s) => Array.from(root.querySelectorAll(s));
  const reduce = BRIX.reduceMotion;

  const stage = $('[data-stage]'); const world = $('[data-world]');
  const phone = $('[data-phone]'); const tap = $('[data-tap]');
  const sheet = $('[data-sheet]'); const panes = $('[data-panes]');
  const digits = $$('[data-digit]'); const verified = $('[data-verified]');
  const tick = $('.brix-sheet__pane--done .brix-tick');
  const parcel = $('[data-parcel]'); const label = $('[data-label]'); const stamp = $('[data-stamp]');
  const door = $('[data-door]'); const leaf = $('[data-door] .brix-art__leaf'); const cash = $('[data-cash]');
  const paid = $('[data-paid]'); const dashes = $('[data-dashes]'); const wipe = $('[data-wipe]');
  const rail = $$('[data-go]'); const pauseBtn = $('[data-pause]'); const pauseLabel = $('[data-pause-label]');

  const STEPS = 5;
  let tl; let ends = []; let current = -1; let held = false; let seen = false;

  /* ------------------------------------------------------------ timeline */
  const build = () => {
    const all = [world, phone, tap, sheet, panes, ...digits, verified, tick, parcel, label, stamp, leaf, cash, paid, dashes, wipe, '[data-buy]', '[data-place]'];
    gsap.set(all.flatMap((x) => (typeof x === 'string' ? $$(x) : x)), { clearProps: 'all' });

    const W = stage.clientWidth;
    // Where the camera has to be for each part. Zero when the whole scene fits.
    const reach = (el) => Math.min(0, W - 16 - (el.offsetLeft + el.offsetWidth));
    const toParcel = reach(parcel); const toDoor = reach(door);
    const drive = door.offsetLeft - parcel.offsetWidth - Math.min(26, W * 0.03) - parcel.offsetLeft;
    // The label starts behind the phone's right edge, then prints out of it.
    const lx = parcel.offsetLeft + label.offsetLeft; const ly = parcel.offsetTop + label.offsetTop;
    const hide = phone.offsetLeft + phone.offsetWidth - label.offsetWidth - 14 - lx;
    const up = phone.offsetTop + phone.offsetHeight * 0.26 - ly;
    const at = (el, dy = 0) => { // middle of something on the phone, measured from the phone's middle
      const p = phone.getBoundingClientRect(); const r = el.getBoundingClientRect();
      return { x: r.left + r.width / 2 - (p.left + p.width / 2), y: r.top + r.height / 2 - (p.top + p.height / 2) + dy };
    };
    const buy = $('[data-buy]'); const place = $('[data-place]');
    const buyAt = at(buy, 12);
    // The order button sits in the second pane: read its spot as if the sheet were open there.
    gsap.set(sheet, { y: 0 }); gsap.set(panes, { xPercent: -100 / 3 });
    const placeAt = at(place, 12);
    gsap.set(panes, { xPercent: 0 });

    tl = gsap.timeline({ paused: true, defaults: { ease: 'expo.out' }, onUpdate: paint, onComplete: again });
    const press = (button, t) => tl
      .to(tap, { scale: 0.7, duration: 0.14, ease: 'power2.in' }, t)
      .to(button, { scale: 0.95, duration: 0.14, ease: 'power2.in' }, t)
      .to(tap, { scale: 1, duration: 0.4 }, t + 0.16)
      .to(button, { scale: 1, duration: 0.4 }, t + 0.16);

    tl.set(sheet, { yPercent: 102, y: 0 }, 0)
      .set(label, { x: hide, y: up, autoAlpha: 0 }, 0)
      .set(digits, { yPercent: 130 }, 0)
      .set(verified, { clipPath: 'inset(0 100% 0 0)' }, 0)
      .set(tick, { scale: 0 }, 0);

    // 1. Shopper picks COD
    tl.addLabel('s0', 0)
      .fromTo(tap, { x: buyAt.x + 60, y: buyAt.y + 130, autoAlpha: 1 }, { x: buyAt.x, y: buyAt.y, duration: 1, ease: 'power3.inOut' }, 0.25);
    press(buy, 1.35);
    tl.set(tap, { autoAlpha: 0 }, 1.75)
      .to(sheet, { yPercent: 0, duration: 0.95 }, 1.6);

    // 2. OTP checks the number
    tl.addLabel('s1', 2.7)
      .to(digits, { yPercent: 0, duration: 0.5, stagger: 0.17 }, 2.95)
      .to(verified, { clipPath: 'inset(0 0% 0 0)', duration: 0.7 }, 4.25);

    // 3. Order is placed, the COD label prints and lands on the parcel
    tl.addLabel('s2', 5.4)
      .to(panes, { xPercent: -100 / 3, duration: 0.8 }, 5.4)
      .fromTo(tap, { x: placeAt.x + 50, y: placeAt.y + 110 }, { x: placeAt.x, y: placeAt.y, duration: 0.85, ease: 'power3.inOut', immediateRender: false }, 6)
      .set(tap, { autoAlpha: 1 }, 6);
    press(place, 6.9);
    tl.set(tap, { autoAlpha: 0 }, 7.25)
      .to(panes, { xPercent: -200 / 3, duration: 0.8 }, 7.15)
      .to(tick, { scale: 1, duration: 0.7, ease: 'back.out(1.8)' }, 7.45)
      .to(world, { x: toParcel, duration: 1.2, ease: 'power3.inOut' }, 7.9)
      .set(label, { autoAlpha: 1 }, 8)
      .to(label, { x: hide + label.offsetWidth * 0.92, duration: 1.05, ease: 'power1.inOut' }, 8)
      .to(label, { x: 0, y: 0, duration: 0.95, ease: 'power3.inOut' }, 9.1)
      .fromTo(label, { rotation: 0, scale: 1 }, { rotation: -5, scale: 1.12, duration: 0.5, ease: 'power2.out', immediateRender: false }, 9.1)
      .to(label, { rotation: 0, scale: 1, duration: 0.45, ease: 'power3.in' }, 9.6)
      .to(parcel, { y: 5, duration: 0.09, ease: 'power1.in', yoyo: true, repeat: 1 }, 10.04);

    // 4. Parcel goes out
    tl.addLabel('s3', 10.7)
      .to(parcel, { x: drive, duration: 2.2, ease: 'power2.inOut' }, 10.8)
      .to(parcel, { rotation: -2.2, duration: 0.35, ease: 'power2.out' }, 10.8)
      .to(parcel, { rotation: 0, duration: 0.5, ease: 'power2.inOut' }, 12.4)
      .to(world, { x: toDoor, duration: 2.2, ease: 'power2.inOut' }, 10.9)
      .to(dashes, { backgroundPositionX: -76 * 9, duration: 2.5, ease: 'power2.inOut' }, 10.7);

    // 5. Cash is collected
    tl.addLabel('s4', 13.3)
      .to(leaf, { scaleX: 0.24, duration: 1.1, ease: 'power3.inOut' }, 13.4)
      .set(cash, { autoAlpha: 1 }, 14)
      .fromTo(cash, { x: 0, y: 24, scale: 0.6, rotation: 0 }, { x: -(door.offsetWidth * 0.86), y: -door.offsetHeight * 0.4, scale: 1, rotation: -8, duration: 1.15, immediateRender: false }, 14)
      .set(stamp, { autoAlpha: 1 }, 14.9)
      .fromTo(stamp, { scale: 2, rotation: -20 }, { scale: 1, rotation: -10, duration: 0.32, ease: 'power4.in', immediateRender: false }, 14.9)
      .to(parcel, { y: 5, duration: 0.08, yoyo: true, repeat: 1, ease: 'power1.in' }, 15.2)
      .set(paid, { autoAlpha: 1 }, 15.45)
      .fromTo(paid, { clipPath: 'inset(0 100% 0 0)', y: 14 }, { clipPath: 'inset(0 0% 0 0)', y: 0, duration: 0.8, immediateRender: false }, 15.45)
      .to({}, { duration: 2.6 }, 16.2);

    ends = [2.65, 5.35, 10.65, 13.25, tl.duration()];
  };

  /* ---------------------------------------------------------- progress bars */
  const starts = () => Array.from({ length: STEPS }, (_, i) => tl.labels[`s${i}`]);
  function paint() {
    const t = tl.time(); const from = starts(); let now = 0;
    from.forEach((s, i) => { if (t >= s - 0.001) now = i; });
    rail.forEach((b, i) => {
      const p = i < now ? 1 : i > now ? 0 : Math.min(1, (t - from[i]) / (ends[i] - from[i]));
      b.querySelector('[data-fill]').style.transform = `scaleX(${p.toFixed(3)})`;
    });
    if (now === current) return;
    current = now;
    rail.forEach((b, i) => { if (i === now) b.setAttribute('aria-current', 'step'); else b.removeAttribute('aria-current'); });
    const list = rail[0].closest('ol');
    if (list.scrollWidth > list.clientWidth + 4) {
      const li = rail[now].parentElement;
      list.scrollTo({ left: li.offsetLeft - (list.clientWidth - li.offsetWidth) / 2, behavior: reduce ? 'auto' : 'smooth' });
    }
  }

  // Cover the scene, start over, uncover it.
  function again() {
    if (held) return;
    gsap.timeline()
      .set(wipe, { transformOrigin: '0 50%' })
      .to(wipe, { scaleX: 1, duration: 0.55, ease: 'power3.inOut' })
      .add(() => { tl.pause(0); paint(); })
      .set(wipe, { transformOrigin: '100% 50%' })
      .to(wipe, { scaleX: 0, duration: 0.55, ease: 'power3.inOut' })
      .add(() => { if (!held && seen) tl.play(); });
  }

  const hold = (on) => {
    held = on;
    pauseBtn.setAttribute('aria-pressed', String(on));
    pauseLabel.textContent = on ? 'Play' : 'Pause';
    if (on) tl.pause(); else if (tl.progress() === 1) again(); else tl.play();
  };

  build();
  if (reduce) {
    const still = (i) => { tl.pause(ends[i]); paint(); };
    rail.forEach((b, i) => b.addEventListener('click', () => still(i)));
    still(STEPS - 1);
  } else {
    pauseBtn.hidden = false;
    pauseBtn.addEventListener('click', () => hold(!held));
    rail.forEach((b, i) => b.addEventListener('click', () => {
      gsap.killTweensOf(wipe); gsap.set(wipe, { scaleX: 0 });
      tl.pause(starts()[i] + 0.001); hold(false);
    }));
    new IntersectionObserver(([en]) => {
      seen = en.isIntersecting;
      if (held) return;
      if (seen) { if (tl.progress() < 1) tl.play(); else again(); } else tl.pause();
    }, { threshold: 0.2 }).observe(stage);
  }

  // Positions are measured, so measure again when the width or the fonts change.
  const rebuild = () => {
    const t = tl.time(); const playing = !tl.paused();
    tl.kill(); build(); tl.pause(Math.min(t, tl.duration() - 0.01)); paint();
    if (playing) tl.play();
  };
  let w = window.innerWidth; let timer;
  window.addEventListener('resize', () => { if (window.innerWidth === w) return; w = window.innerWidth; clearTimeout(timer); timer = setTimeout(rebuild, 150); });
  if (document.fonts && document.fonts.status !== 'loaded') document.fonts.ready.then(rebuild);
  BRIX.stage = { seek: (t) => { held = true; tl.pause(t); paint(); }, time: () => tl.time() };
})();

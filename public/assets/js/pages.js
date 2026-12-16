/* BRIX COD: what happens on the inner pages. Feature demos that add to the
   collection, the contact form that loads the bike, and XP for finishing a guide. */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const reduce = BRIX.reduceMotion;

  /* -------------------------------------------------------- features
     Same collection as the inventory on the homepage: one entry per feature. */
  const levels = $$('[data-level]');
  if (levels.length) {
    const picks = $$('[data-level-pick]'); const count = $('[data-level-count]');
    const paint = () => {
      picks.forEach((p) => p.classList.toggle('is-got', BRIX.quest.has(`item:${p.dataset.levelPick}`)));
      levels.forEach((l) => { $('[data-level-state]', l).hidden = !BRIX.quest.has(`item:${l.dataset.level}`); });
      count.textContent = BRIX.quest.count('item');
    };
    levels.forEach((l) => {
      const demo = $('[data-level-demo]', l);
      const collect = (e) => {
        if (!e.target.closest('button, input, select, label')) return;
        if (!BRIX.quest.award(`item:${l.dataset.level}`, 10, `${$('.brix-level__name', l).textContent} collected`, e.target)) return;
        paint();
        l.classList.add('is-hop'); setTimeout(() => l.classList.remove('is-hop'), 800);
      };
      demo.addEventListener('click', collect); demo.addEventListener('input', collect);
    });
    document.addEventListener('brix:reset', paint);
    paint();
  }

  /* --------------------------------------------------------- contact */
  const form = $('[data-brix-contact]');
  if (form) {
    const topic = form.elements.topic; const topics = $$('[data-topic]');
    const mark = () => topics.forEach((t) => { if (t.dataset.topic === topic.value) t.setAttribute('aria-current', 'true'); else t.removeAttribute('aria-current'); });
    topics.forEach((t) => t.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey || e.shiftKey) return;
      e.preventDefault(); topic.value = t.dataset.topic; mark(); BRIX.sfx('tap');
      const first = ['name', 'email', 'message'].map((k) => form.elements[k]).find((f) => !f.value.trim()) || form.elements.message;
      first.focus({ preventScroll: true });
      if (window.innerWidth <= 960) form.closest('.brix-contact__panel').scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' });
    }));
    topic.addEventListener('change', mark); mark();

    const load = $('[data-load]'); const text = $('[data-load-text]', load); const slots = $$('[data-load-slot]', load);
    const idle = text.textContent;
    const check = (quiet) => {
      let n = 0;
      slots.forEach((s) => {
        const f = form.elements[s.dataset.loadSlot]; const ok = f.value.trim() !== '' && f.checkValidity();
        if (ok && !s.classList.contains('is-in') && !quiet) BRIX.sfx('brick');
        s.classList.toggle('is-in', ok); if (ok) n++;
      });
      load.classList.toggle('is-full', n === slots.length);
      text.textContent = n === 0 ? idle : n === slots.length ? 'Loaded. Ready to send.' : `${slots.length - n} more to load.`;
    };
    form.addEventListener('input', () => check());
    check(true);
    // brix.js resets the form and adds is-sent once the message is saved.
    new MutationObserver(() => {
      if (!form.classList.contains('is-sent')) return;
      form.classList.remove('is-sent');
      text.textContent = 'On its way.'; BRIX.sfx('win'); mark();
      if (reduce) { check(true); return; }
      load.classList.add('is-off');
      setTimeout(() => { check(true); load.classList.remove('is-off'); load.classList.add('is-back'); setTimeout(() => load.classList.remove('is-back'), 800); }, 1900);
    }).observe(form, { attributes: true, attributeFilter: ['class'] });
  }

  /* ------------------------------------------------------------ blog
     XP for a guide read to the end, not for jumping to the bottom. */
  const end = $('[data-read-end]');
  if (end && 'IntersectionObserver' in window && !BRIX.quest.has('read')) {
    const words = ($('.brix-prose') || end).textContent.trim().split(/\s+/).length;
    const wait = Math.min(40, words / 20) * 1000; const t0 = performance.now(); let timer;
    const io = new IntersectionObserver(([en]) => {
      clearTimeout(timer);
      if (!en.isIntersecting) return;
      timer = setTimeout(() => { io.disconnect(); BRIX.quest.award('read', 40, 'You finished the guide', end); }, Math.max(0, wait - (performance.now() - t0)));
    }, { threshold: 0.5 });
    io.observe(end);
  }
})();

/* BRIX COD: global site behaviour. Vanilla JS, no dependencies. */
(() => {
  'use strict';

  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  window.BRIX = window.BRIX || {};
  BRIX.reduceMotion = reduceMotion;

  /* ------------------------------------------------ header + progress */
  const header = $('[data-brix-header]');
  const progress = $('[data-brix-progress]');
  let lastY = window.scrollY;
  let ticking = false;
  const onScroll = () => {
    const y = window.scrollY;
    if (header) {
      header.classList.toggle('is-scrolled', y > 8);
      const menuOpen = document.body.classList.contains('brix-menu-open');
      header.classList.toggle('is-hidden', !menuOpen && y > 520 && y > lastY + 4);
      if (y < lastY - 4) header.classList.remove('is-hidden');
    }
    if (progress) {
      const h = document.documentElement.scrollHeight - window.innerHeight;
      progress.style.setProperty('--p', h > 0 ? Math.min(1, y / h).toFixed(4) : 0);
    }
    lastY = y;
    ticking = false;
  };
  window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(onScroll); } }, { passive: true });
  onScroll();

  /* ------------------------------------------------------- dropdown */
  $$('[data-brix-dd]').forEach((dd) => {
    const btn = $('button', dd);
    const set = (open) => { dd.classList.toggle('is-open', open); btn.setAttribute('aria-expanded', String(open)); };
    btn.addEventListener('click', () => set(!dd.classList.contains('is-open')));
    if (window.matchMedia('(hover: hover)').matches) {
      let t;
      dd.addEventListener('mouseenter', () => { clearTimeout(t); set(true); });
      dd.addEventListener('mouseleave', () => { t = setTimeout(() => set(false), 120); });
    }
    document.addEventListener('click', (e) => { if (!dd.contains(e.target)) set(false); });
    dd.addEventListener('keydown', (e) => { if (e.key === 'Escape') { set(false); btn.focus(); } });
  });

  /* ---------------------------------------------------- mobile menu */
  const burger = $('[data-brix-burger]');
  const mobile = $('[data-brix-mobile]');
  if (burger && mobile) {
    const set = (open) => {
      burger.setAttribute('aria-expanded', String(open));
      burger.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
      mobile.hidden = !open;
      document.body.classList.toggle('brix-menu-open', open);
      if (open) { header && header.classList.add('is-scrolled'); }
    };
    burger.addEventListener('click', () => set(burger.getAttribute('aria-expanded') !== 'true'));
    $$('a', mobile).forEach((a) => a.addEventListener('click', () => set(false)));
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !mobile.hidden) { set(false); burger.focus(); } });
    window.addEventListener('resize', () => { if (window.innerWidth > 1100 && !mobile.hidden) set(false); });
  }

  /* --------------------------------------------------------- reveal */
  BRIX.observeReveal = (root = document) => {
    const els = $$('[data-reveal]:not(.is-in)', root);
    // Stagger siblings that reveal together.
    const groups = new Map();
    els.forEach((el) => {
      const p = el.parentElement;
      if (!groups.has(p)) groups.set(p, 0);
      const i = groups.get(p);
      if (!el.style.getPropertyValue('--d')) el.style.setProperty('--d', `${Math.min(i, 6) * 0.07}s`);
      groups.set(p, i + 1);
    });
    if (reduceMotion || !('IntersectionObserver' in window)) { els.forEach((el) => el.classList.add('is-in')); return; }
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { en.target.classList.add('is-in'); io.unobserve(en.target); } });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });
    els.forEach((el) => io.observe(el));
  };
  BRIX.observeReveal();

  /* -------------------------------------------------------- counters */
  const fmt = (n, d) => n.toLocaleString('en-IN', { minimumFractionDigits: d, maximumFractionDigits: d });
  BRIX.countUp = (el) => {
    const end = parseFloat(el.dataset.count || '0');
    const dec = parseInt(el.dataset.decimals || '0', 10);
    const pre = el.dataset.prefix || '';
    const suf = el.dataset.suffix || '';
    if (reduceMotion) { el.textContent = pre + fmt(end, dec) + suf; return; }
    const t0 = performance.now();
    const dur = 1400;
    const step = (t) => {
      const k = Math.min(1, (t - t0) / dur);
      const e = 1 - Math.pow(1 - k, 4);
      el.textContent = pre + fmt(end * e, dec) + suf;
      if (k < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  };
  const counters = $$('[data-count]');
  if (counters.length && 'IntersectionObserver' in window) {
    const cio = new IntersectionObserver((entries) => {
      entries.forEach((en) => { if (en.isIntersecting) { BRIX.countUp(en.target); cio.unobserve(en.target); } });
    }, { threshold: 0.4 });
    counters.forEach((c) => cio.observe(c));
  }

  /* -------------------------------------------------------- ranges */
  BRIX.fillRange = (r) => {
    const min = +r.min || 0; const max = +r.max || 100;
    r.style.setProperty('--fill', `${((+r.value - min) / (max - min)) * 100}%`);
  };
  $$('.brix-range').forEach((r) => { BRIX.fillRange(r); r.addEventListener('input', () => BRIX.fillRange(r)); });

  /* ----------------------------------------------------------- faq */
  $$('[data-brix-faq]').forEach((faq) => {
    faq.classList.add('is-enhanced');
    const items = $$('[data-faq-item]', faq);
    items.forEach((item) => {
      const btn = $('button', item);
      btn.addEventListener('click', () => {
        const open = !item.classList.contains('is-open');
        item.classList.toggle('is-open', open);
        btn.setAttribute('aria-expanded', String(open));
      });
    });
    const search = document.querySelector(`[data-faq-search="${faq.id}"]`);
    const empty = $('.brix-faq__empty', faq);
    if (search) {
      search.addEventListener('input', () => {
        const q = search.value.trim().toLowerCase();
        let shown = 0;
        items.forEach((item) => {
          const hit = !q || item.textContent.toLowerCase().includes(q);
          item.hidden = !hit;
          if (hit) shown++;
          if (q && hit && !item.classList.contains('is-open')) { item.classList.add('is-open'); $('button', item).setAttribute('aria-expanded', 'true'); }
        });
        if (empty) empty.hidden = shown > 0;
      });
    }
  });

  /* ------------------------------------------------------- pricing */
  $$('[data-brix-pricing]').forEach((root) => {
    $$('[data-billing-set]', root).forEach((b) => b.addEventListener('click', () => {
      root.dataset.billing = b.dataset.billingSet;
      $$('[data-billing-set]', root).forEach((x) => x.setAttribute('aria-checked', String(x === b)));
    }));
    const finder = $('[data-finder]', root);
    if (!finder) return;
    const steps = JSON.parse(finder.dataset.steps || '[]');
    const out = $('[data-finder-out]', root);
    const fit = $('[data-finder-fit]', root);
    const plans = $$('[data-plan]', root);
    const update = (scroll) => {
      const orders = steps[+finder.value] || 0;
      out.textContent = orders.toLocaleString('en-IN') + (+finder.value === steps.length - 1 ? '+' : '');
      let match = null;
      for (const p of plans) {
        const lim = p.dataset.limit === '' ? Infinity : +p.dataset.limit;
        if (orders <= lim) { match = p; break; }
      }
      plans.forEach((p) => p.classList.toggle('is-fit', p === match));
      if (match) {
        const lim = match.dataset.limit;
        fit.innerHTML = '';
        fit.append('The ');
        const b = document.createElement('b'); b.textContent = match.dataset.name; fit.append(b);
        fit.append(lim === '' ? ' plan has no COD order limit.' : ` plan covers up to ${(+lim).toLocaleString('en-IN')} COD orders a month.`);
        if (scroll && window.innerWidth <= 640) match.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'nearest', inline: 'center' });
      }
      BRIX.fillRange(finder);
    };
    finder.addEventListener('input', () => update(true));
    update(false);
  });

  /* --------------------------------------------------- contact form */
  $$('[data-brix-contact]').forEach((form) => {
    const status = $('[data-form-status]', form);
    const btn = $('button[type="submit"]', form);
    const clear = () => {
      $$('[aria-invalid]', form).forEach((f) => f.removeAttribute('aria-invalid'));
      $$('[data-error-for]', form).forEach((e) => { e.textContent = ''; e.hidden = true; });
      status.hidden = true;
    };
    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      clear();
      btn.classList.add('is-loading');
      const label = btn.querySelector('span');
      const old = label ? label.textContent : '';
      if (label) label.textContent = 'Sending…';
      try {
        const res = await fetch('/api/enquiries', {
          method: 'POST',
          headers: { 'X-CSRF-Token': form.elements._token.value, 'X-Requested-With': 'fetch', Accept: 'application/json' },
          body: new FormData(form),
        });
        const data = await res.json();
        if (data.ok) {
          form.reset();
          form.classList.add('is-sent');
          status.className = 'brix-alert brix-alert--ok';
          status.textContent = data.message;
          status.hidden = false;
          status.focus();
        } else {
          const errs = data.errors || {};
          Object.entries(errs).forEach(([k, msg]) => {
            const field = form.elements[k];
            const holder = $(`[data-error-for="${k}"]`, form);
            if (field && field.setAttribute) field.setAttribute('aria-invalid', 'true');
            if (holder) { holder.textContent = msg; holder.hidden = false; }
          });
          const general = errs.form || (Object.keys(errs).length ? 'Please check the highlighted fields.' : 'Something went wrong. Please try again.');
          status.className = 'brix-alert brix-alert--err';
          status.textContent = general;
          status.hidden = false;
          const firstBad = $('[aria-invalid="true"]', form);
          (firstBad || status).focus();
        }
      } catch (err) {
        status.className = 'brix-alert brix-alert--err';
        status.textContent = 'We could not send that. Check your connection and try again.';
        status.hidden = false;
      } finally {
        btn.classList.remove('is-loading');
        if (label) label.textContent = old;
      }
    });
  });

  /* ------------------------------------------- AJAX listing filters */
  const setupListing = (root, endpoint, paramsFrom) => {
    const grid = $('[data-listing-grid]', root);
    const countEl = $('[data-listing-count]', root);
    const empty = $('[data-listing-empty]', root);
    const pager = $('[data-listing-pager]', root);
    let ctrl;
    const load = async (params, push = true) => {
      if (ctrl) ctrl.abort();
      ctrl = new AbortController();
      grid.setAttribute('aria-busy', 'true');
      grid.classList.add('is-loading');
      try {
        const qs = new URLSearchParams(Object.entries(params).filter(([, v]) => v));
        const res = await fetch(`${endpoint}?${qs}`, { signal: ctrl.signal, headers: { Accept: 'application/json' } });
        const data = await res.json();
        grid.innerHTML = data.html;
        BRIX.observeReveal(grid);
        if (countEl) countEl.textContent = data.total === 1 ? '1 result' : `${data.total} results`;
        if (empty) empty.hidden = data.total > 0;
        if (pager) pager.hidden = true;
        if (push) history.pushState(params, '', root.dataset.base + (qs.toString() ? `?${qs}` : ''));
      } catch (err) {
        if (err.name !== 'AbortError') window.location.href = root.dataset.base + '?' + new URLSearchParams(params);
      } finally {
        grid.removeAttribute('aria-busy');
        grid.classList.remove('is-loading');
      }
    };
    return { load, paramsFrom };
  };

  const blogRoot = $('[data-blog-listing]');
  if (blogRoot) {
    const search = $('[data-blog-search]');
    const listing = setupListing(blogRoot, '/api/blogs');
    const hideFeatured = () => { const f = $('[data-blog-featured]'); if (f) f.hidden = true; };
    let t;
    if (search) {
      search.closest('form').addEventListener('submit', (e) => { e.preventDefault(); hideFeatured(); listing.load({ q: search.value.trim() }); });
      search.addEventListener('input', () => {
        clearTimeout(t);
        t = setTimeout(() => {
          const q = search.value.trim();
          if (q.length === 1) return;
          hideFeatured();
          $$('[data-blog-chip]', blogRoot).forEach((c) => c.removeAttribute('aria-current'));
          listing.load({ q });
          const title = $('[data-listing-title]', blogRoot);
          if (title) title.textContent = q ? `Results for “${q}”` : 'Latest articles';
        }, 280);
      });
    }
    $$('[data-blog-chip]', blogRoot).forEach((chip) => chip.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey) return;
      e.preventDefault();
      $$('[data-blog-chip]', blogRoot).forEach((c) => c.removeAttribute('aria-current'));
      chip.setAttribute('aria-current', 'true');
      hideFeatured();
      if (search) search.value = '';
      const cat = chip.dataset.blogChip;
      blogRoot.dataset.base = cat ? `/blog/category/${cat}` : '/blog';
      listing.load({ category: cat }, false);
      history.pushState({}, '', blogRoot.dataset.base);
      const title = $('[data-listing-title]', blogRoot);
      if (title) title.textContent = cat ? chip.dataset.label : 'Latest articles';
    }));
    window.addEventListener('popstate', () => window.location.reload());
  }

  const storyRoot = $('[data-story-listing]');
  if (storyRoot) {
    const listing = setupListing(storyRoot, '/api/case-studies');
    $$('[data-story-chip]', storyRoot).forEach((chip) => chip.addEventListener('click', (e) => {
      if (e.metaKey || e.ctrlKey) return;
      e.preventDefault();
      $$('[data-story-chip]', storyRoot).forEach((c) => c.removeAttribute('aria-current'));
      chip.setAttribute('aria-current', 'true');
      listing.load({ industry: chip.dataset.storyChip });
    }));
    window.addEventListener('popstate', () => window.location.reload());
  }

  /* ------------------------------------------- TOC + reading progress */
  const toc = $('[data-toc]');
  if (toc && 'IntersectionObserver' in window) {
    const links = $$('a[href^="#"]', toc);
    const map = new Map(links.map((a) => [decodeURIComponent(a.hash.slice(1)), a]));
    const heads = Array.from(map.keys()).map((id) => document.getElementById(id)).filter(Boolean);
    const sio = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) {
          links.forEach((l) => l.removeAttribute('aria-current'));
          const a = map.get(en.target.id);
          if (a) a.setAttribute('aria-current', 'true');
        }
      });
    }, { rootMargin: '-20% 0px -70% 0px' });
    heads.forEach((h) => sio.observe(h));
  }
  const reading = $('[data-read-progress]');
  const article = $('[data-article]');
  if (reading && article) {
    const upd = () => {
      const r = article.getBoundingClientRect();
      const total = r.height - window.innerHeight * 0.6;
      const k = Math.max(0, Math.min(1, -r.top / (total || 1)));
      reading.style.setProperty('--p', k.toFixed(4));
    };
    window.addEventListener('scroll', () => requestAnimationFrame(upd), { passive: true });
    upd();
  }

  /* ---------------------------------------------------- copy link */
  $$('[data-copy-link]').forEach((btn) => btn.addEventListener('click', async () => {
    const label = btn.querySelector('[data-copy-label]');
    try {
      await navigator.clipboard.writeText(btn.dataset.copyLink || window.location.href);
      if (label) { const o = label.textContent; label.textContent = 'Copied!'; setTimeout(() => { label.textContent = o; }, 1800); }
    } catch (e) {
      window.prompt('Copy this link:', btn.dataset.copyLink || window.location.href);
    }
  }));
})();

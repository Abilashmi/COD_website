/* BRIX COD: contact page. The topic links set the topic in the form. */
(() => {
  'use strict';

  const form = document.querySelector('[data-brix-contact]');
  if (!form) return;
  const topic = form.elements.topic;
  const topics = Array.from(document.querySelectorAll('[data-topic]'));
  const mark = () => topics.forEach((t) => {
    if (t.dataset.topic === topic.value) t.setAttribute('aria-current', 'true'); else t.removeAttribute('aria-current');
  });
  topics.forEach((t) => t.addEventListener('click', (e) => {
    if (e.metaKey || e.ctrlKey || e.shiftKey) return;
    e.preventDefault(); topic.value = t.dataset.topic; mark();
    const first = ['name', 'email', 'message'].map((k) => form.elements[k]).find((f) => !f.value.trim()) || form.elements.message;
    first.focus({ preventScroll: true });
    if (window.innerWidth <= 1000) form.scrollIntoView({ behavior: BRIX.reduceMotion ? 'auto' : 'smooth', block: 'start' });
  }));
  topic.addEventListener('change', mark);
  form.addEventListener('reset', () => setTimeout(mark));
  mark();
})();

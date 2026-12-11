/*
 * BRIX COD admin behaviour. Vanilla JS, no libraries, CSP-safe (no inline
 * handlers, no eval). Every feature is progressive: pages work without it.
 */
(function () {
    'use strict';

    var $ = function (sel, root) { return (root || document).querySelector(sel); };
    var $$ = function (sel, root) { return Array.prototype.slice.call((root || document).querySelectorAll(sel)); };

    function csrfToken() {
        var m = $('meta[name="csrf-token"]');
        return m ? m.getAttribute('content') : '';
    }

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    /** Mirrors slugify() in app/helpers.php. */
    function slugify(text) {
        return String(text || '').toLowerCase().trim()
            .replace(/&/g, ' and ').replace(/₹/g, ' rs ').replace(/%/g, ' percent ')
            .replace(/[^a-z0-9]+/g, '-').replace(/-+/g, '-').replace(/^-|-$/g, '');
    }

    function words(text) {
        var t = String(text || '').replace(/<[^>]*>/g, ' ').replace(/&nbsp;/g, ' ').trim();
        return t ? t.split(/\s+/).length : 0;
    }

    function fire(el, type) {
        el.dispatchEvent(new Event(type, { bubbles: true }));
    }

    function safeLink(url) {
        return /^(https?:\/\/\S+|mailto:\S+|\/(?!\/)\S*|#[\w-]+)$/i.test(url);
    }

    var SVG = function (paths) {
        return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' + paths + '</svg>';
    };
    var X_ICON = SVG('<path d="M18 6 6 18M6 6l12 12"/>');

    /* ------------------------------------------------------------ navigation */

    function initNav() {
        var toggle = $('[data-nav-toggle]');
        var scrim = $('.brix-a-scrim');
        if (!toggle) { return; }
        function setOpen(open) {
            document.body.classList.toggle('brix-a-nav-open', open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (scrim) { scrim.hidden = !open; }
            if (open) {
                var first = $('.brix-a-sidebar a, .brix-a-sidebar button');
                if (first) { first.focus(); }
            }
        }
        toggle.addEventListener('click', function () {
            setOpen(!document.body.classList.contains('brix-a-nav-open'));
        });
        $$('[data-nav-close]').forEach(function (el) {
            el.addEventListener('click', function () { setOpen(false); toggle.focus(); });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && document.body.classList.contains('brix-a-nav-open')) {
                setOpen(false);
                toggle.focus();
            }
        });
    }

    /* ------------------------------------------------------------ small helpers */

    function initDismiss() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-dismiss]');
            if (btn) {
                var box = btn.closest('.brix-a-flash, .brix-a-alert');
                if (box) { box.remove(); }
            }
        });
    }

    /** data-confirm on a form (checked on submit) or on a submit button (checked on click). */
    function initConfirm() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('button[data-confirm], a[data-confirm]');
            if (btn && !window.confirm(btn.getAttribute('data-confirm'))) {
                e.preventDefault();
                e.stopPropagation();
            }
        }, true);
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (form.hasAttribute('data-confirm') && !window.confirm(form.getAttribute('data-confirm'))) {
                e.preventDefault();
                e.stopImmediatePropagation();
            }
        }, true);
    }

    function initAutosubmit() {
        $$('select[data-autosubmit]').forEach(function (sel) {
            sel.addEventListener('change', function () {
                if (sel.form) {
                    if (sel.form.requestSubmit) { sel.form.requestSubmit(); } else { sel.form.submit(); }
                }
            });
        });
    }

    function initPasswordToggle() {
        $$('[data-password-toggle]').forEach(function (btn) {
            var input = document.getElementById(btn.getAttribute('aria-controls'));
            if (!input) { return; }
            btn.addEventListener('click', function () {
                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                btn.classList.toggle('is-on', show);
                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    }

    function initCounters() {
        $$('[data-counter]').forEach(function (el) {
            var target = parseInt(el.getAttribute('data-counter'), 10) || 0;
            var out = el.id ? $('[data-counter-for="' + el.id + '"]') : null;
            if (!out) { return; }
            function update() {
                var n = el.value.length;
                out.textContent = n + ' / ' + target;
                out.classList.toggle('is-over', n > target);
                out.classList.toggle('is-near', n <= target && n >= target * 0.9);
            }
            el.addEventListener('input', update);
            update();
        });
    }

    function initSlugs() {
        $$('[data-slug-from]').forEach(function (slug) {
            var source = document.getElementById(slug.getAttribute('data-slug-from'));
            if (!source) { return; }
            var auto = slug.getAttribute('data-slug-auto') === '1';
            source.addEventListener('input', function () {
                if (auto) {
                    slug.value = slugify(source.value).slice(0, 170);
                    fire(slug, 'slug-sync');
                }
            });
            slug.addEventListener('input', function () {
                auto = slug.value.trim() === '';
            });
            slug.addEventListener('blur', function () {
                if (slug.value.trim() !== '') { slug.value = slugify(slug.value); }
            });
        });
    }

    function initCopy() {
        document.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-copy]');
            if (!btn) { return; }
            var input = $(btn.getAttribute('data-copy'));
            if (!input) { return; }
            var label = $('[data-copy-label]', btn) || btn;
            var done = function () {
                var old = label.textContent;
                label.textContent = 'Copied';
                setTimeout(function () { label.textContent = old; }, 1800);
            };
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(input.value).then(done, function () { input.select(); });
            } else {
                input.focus();
                input.select();
                try { if (document.execCommand('copy')) { done(); } } catch (err) { /* leave it selected */ }
            }
        });
    }

    function initRowEdit() {
        document.addEventListener('click', function (e) {
            var edit = e.target.closest('[data-row-edit]');
            if (edit) {
                var row = edit.closest('tr');
                var controls = edit.getAttribute('aria-controls');
                var panel = controls ? document.getElementById(controls) : row.querySelector('[data-edit-panel]');
                if (!panel) { return; }
                var open = panel.hidden;
                panel.hidden = !open;
                var view = row.querySelector('[data-row-view]');
                if (view) { view.hidden = open; }
                edit.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) {
                    var input = panel.querySelector('input:not([type="hidden"]), textarea');
                    if (input) { input.focus(); input.select && input.select(); }
                }
                return;
            }
            var cancel = e.target.closest('[data-row-cancel]');
            if (cancel) {
                var p = cancel.closest('[data-edit-panel]');
                if (!p) { return; }
                p.hidden = true;
                var r = p.closest('tr');
                var btn = (p.id && $('[aria-controls="' + p.id + '"]')) || (r && r.querySelector('[data-row-edit]'));
                var v = r && r.querySelector('[data-row-view]');
                if (v) { v.hidden = false; }
                if (btn) { btn.setAttribute('aria-expanded', 'false'); btn.focus(); }
            }
        });
    }

    /* ------------------------------------------------------------ forms: submit, dirty, errors */

    function initForms() {
        // Sync editors before any form data is collected.
        document.addEventListener('submit', function (e) {
            Editor.all.forEach(function (ed) {
                if (e.target.contains(ed.wrap)) { ed.beforeSubmit(); }
            });
            TagInput.all.forEach(function (t) {
                if (e.target.contains(t.box)) { t.flush(); }
            });
        }, true);

        var dirtyForms = $$('form[data-dirty-check]');
        var dirty = false;
        var leaving = false;
        dirtyForms.forEach(function (form) {
            var mark = function () { dirty = true; };
            form.addEventListener('input', mark);
            form.addEventListener('change', mark);
        });
        document.addEventListener('submit', function (e) {
            if (e.defaultPrevented) { return; }
            var submitter = e.submitter;
            var newTab = submitter && (submitter.getAttribute('formtarget') === '_blank' || e.target.target === '_blank');
            if (newTab) { return; }
            leaving = true;
            if (submitter && submitter.classList.contains('brix-a-btn')) { submitter.classList.add('is-busy'); }
        });
        window.addEventListener('beforeunload', function (e) {
            if (dirty && !leaving && dirtyForms.length) {
                e.preventDefault();
                e.returnValue = '';
            }
        });
        window.addEventListener('pageshow', function (e) {
            if (e.persisted) {
                leaving = false;
                $$('.is-busy').forEach(function (b) { b.classList.remove('is-busy'); });
            }
        });

        var summary = $('[data-error-summary]');
        if (summary) {
            summary.focus({ preventScroll: true });
            summary.scrollIntoView({ block: 'center' });
            summary.addEventListener('click', function (e) {
                var a = e.target.closest('a[href^="#"]');
                if (!a) { return; }
                var target = document.getElementById(a.getAttribute('href').slice(1));
                if (!target) { return; }
                e.preventDefault();
                var ed = Editor.forSource(target);
                var focusEl = ed && !ed.sourceMode ? ed.area : target;
                focusEl.scrollIntoView({ block: 'center', behavior: 'smooth' });
                setTimeout(function () { focusEl.focus({ preventScroll: true }); }, 250);
            });
        }
    }

    /* ------------------------------------------------------------ publish panel */

    function initPublish() {
        $$('[data-publish]').forEach(function (panel) {
            var radios = $$('[data-publish-status]', panel);
            var wrap = $('[data-publish-date]', panel);
            var label = $('[data-publish-date-label]', panel);
            var hint = $('[data-publish-hint]', panel);
            var submit = $('[data-publish-submit]', panel);
            var date = wrap ? $('input', wrap) : null;
            var labels = submit ? { draft: submit.dataset.labelDraft, published: submit.dataset.labelPublished, scheduled: submit.dataset.labelScheduled } : {};

            function pad(n) { return (n < 10 ? '0' : '') + n; }
            function localValue(d) {
                return d.getFullYear() + '-' + pad(d.getMonth() + 1) + '-' + pad(d.getDate()) + 'T' + pad(d.getHours()) + ':' + pad(d.getMinutes());
            }
            function current() {
                var r = radios.filter(function (x) { return x.checked; })[0];
                return r ? r.value : 'draft';
            }
            function update(fromUser) {
                var v = current();
                if (wrap) { wrap.hidden = v === 'draft'; }
                if (label) { label.textContent = v === 'scheduled' ? 'Go live on' : 'Publish date'; }
                if (fromUser && v === 'scheduled' && date && !date.value) {
                    var t = new Date();
                    t.setDate(t.getDate() + 1);
                    t.setHours(9, 0, 0, 0);
                    date.value = localValue(t);
                }
                if (hint && date) {
                    var future = date.value && new Date(date.value) > new Date();
                    if (v === 'scheduled') {
                        hint.textContent = future ? 'Goes live at this time (site time zone).' : 'Pick a time in the future, or it publishes straight away.';
                    } else {
                        hint.textContent = future ? 'This date is in the future, so saving schedules it.' : 'Leave empty to publish now.';
                    }
                }
                if (submit && labels[v]) {
                    var future2 = date && date.value && new Date(date.value) > new Date();
                    submit.textContent = (v === 'published' && future2) ? labels.scheduled : labels[v];
                }
            }
            radios.forEach(function (r) { r.addEventListener('change', function () { update(true); }); });
            if (date) { date.addEventListener('input', function () { update(false); }); }
            update(false);
        });
    }

    /* ------------------------------------------------------------ HTML sanitising (paste + source mode) */

    var ALLOWED = {
        p: [], br: [], hr: [], h2: [], h3: [], h4: [], strong: [], b: [], em: [], i: [], u: [], s: [], mark: [], sub: [], sup: [],
        a: ['href', 'title'], ul: [], ol: ['start'], li: [], blockquote: [], code: [], pre: [],
        img: ['src', 'alt', 'width', 'height'], figure: [], figcaption: [],
        table: [], thead: [], tbody: [], tr: [], th: ['colspan', 'rowspan'], td: ['colspan', 'rowspan']
    };
    var DROP = ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'option',
        'svg', 'math', 'link', 'meta', 'base', 'head', 'title', 'noscript', 'template', 'video', 'audio', 'canvas', 'xml'];
    var RENAME = { h1: 'h2', h5: 'h4', h6: 'h4', div: 'p' };

    function rename(doc, el, tag) {
        var n = doc.createElement(tag);
        while (el.firstChild) { n.appendChild(el.firstChild); }
        el.parentNode.replaceChild(n, el);
        return n;
    }

    function cleanNode(node, doc) {
        Array.prototype.slice.call(node.childNodes).forEach(function (child) {
            if (child.nodeType === 8 || child.nodeType === 7) { child.remove(); return; }
            if (child.nodeType !== 1) { return; }
            var tag = child.tagName.toLowerCase();
            if (DROP.indexOf(tag) !== -1) { child.remove(); return; }
            var style = (child.getAttribute('style') || '').toLowerCase();
            // Google Docs wraps everything in <b style="font-weight:normal">; bold/italic come as styled spans.
            if ((tag === 'b' || tag === 'strong') && /font-weight:\s*(normal|[1-4]00)/.test(style)) {
                tag = 'span';
            } else if (tag === 'span') {
                var bold = /font-weight:\s*(bold|[6-9]00)/.test(style);
                var italic = /font-style:\s*italic/.test(style);
                if (bold || italic) {
                    child = rename(doc, child, bold ? 'strong' : 'em');
                    if (bold && italic) {
                        var em = doc.createElement('em');
                        while (child.firstChild) { em.appendChild(child.firstChild); }
                        child.appendChild(em);
                    }
                    tag = bold ? 'strong' : 'em';
                }
            }
            if (RENAME[tag]) {
                child = rename(doc, child, RENAME[tag]);
                tag = RENAME[tag];
            }
            if (!ALLOWED[tag]) {
                cleanNode(child, doc);
                while (child.firstChild) { node.insertBefore(child.firstChild, child); }
                child.remove();
                return;
            }
            Array.prototype.slice.call(child.attributes).forEach(function (attr) {
                if (ALLOWED[tag].indexOf(attr.name.toLowerCase()) === -1) { child.removeAttribute(attr.name); }
            });
            if (tag === 'a') {
                var href = (child.getAttribute('href') || '').trim();
                if (!safeLink(href)) { child.removeAttribute('href'); }
            }
            if (tag === 'img') {
                var src = (child.getAttribute('src') || '').trim();
                if (!/^(https?:\/\/|\/(?!\/))/i.test(src)) { child.remove(); return; }
                ['width', 'height'].forEach(function (d) {
                    if (child.hasAttribute(d) && !/^\d+$/.test(child.getAttribute(d))) { child.removeAttribute(d); }
                });
            }
            cleanNode(child, doc);
        });
    }

    function sanitizeHtml(html) {
        // An inert document: nothing in it runs or loads.
        var doc = document.implementation.createHTMLDocument('');
        var root = doc.createElement('div');
        root.innerHTML = String(html || '');
        cleanNode(root, doc);
        // Loose inline content at the top level goes into paragraphs.
        var out = doc.createElement('div');
        var para = null;
        Array.prototype.slice.call(root.childNodes).forEach(function (n) {
            var block = n.nodeType === 1 && /^(p|h2|h3|h4|ul|ol|blockquote|pre|hr|figure|table)$/i.test(n.tagName);
            if (block) {
                para = null;
                out.appendChild(n);
            } else if (n.nodeType === 3 && !n.textContent.trim() && !para) {
                return;
            } else {
                if (!para) { para = doc.createElement('p'); out.appendChild(para); }
                para.appendChild(n);
            }
        });
        return out.innerHTML.replace(/<p>(\s|&nbsp;|<br>)*<\/p>/gi, '').trim();
    }

    function textToHtml(text) {
        return String(text || '').replace(/\r\n?/g, '\n').split(/\n{2,}/).map(function (para) {
            para = para.trim();
            return para ? '<p>' + esc(para).replace(/\n/g, '<br>') + '</p>' : '';
        }).join('');
    }

    function prettyHtml(html) {
        return html.replace(/<\/(p|h2|h3|h4|ul|ol|li|blockquote|pre|figure|table|tr)>/gi, '</$1>\n')
            .replace(/<(ul|ol|table|tbody|thead)>/gi, '<$1>\n').replace(/<hr>/gi, '<hr>\n').replace(/\n{2,}/g, '\n').trim();
    }

    /* ------------------------------------------------------------ rich-text editor */

    var TOOLS = [
        { cmd: 'p', label: 'Paragraph', text: 'P', block: 'p' },
        { cmd: 'h2', label: 'Heading 2', text: 'H2', block: 'h2' },
        { cmd: 'h3', label: 'Heading 3', text: 'H3', block: 'h3' },
        '|',
        { cmd: 'bold', label: 'Bold', key: 'B', icon: '<path d="M7 5h6.5a3.5 3.5 0 0 1 0 7H7zM7 12h7.5a3.5 3.5 0 0 1 0 7H7z"/>', state: 'bold' },
        { cmd: 'italic', label: 'Italic', key: 'I', icon: '<path d="M19 4h-9M14 20H5M15 4 9 20"/>', state: 'italic' },
        { cmd: 'underline', label: 'Underline', key: 'U', icon: '<path d="M6 4v6a6 6 0 0 0 12 0V4M4 20h16"/>', state: 'underline' },
        { cmd: 'code', label: 'Inline code', icon: '<path d="m16 18 6-6-6-6M8 6l-6 6 6 6"/>', toggle: true },
        '|',
        { cmd: 'link', label: 'Link', key: 'K', icon: '<path d="M10 13a5 5 0 0 0 7.5.5l3-3a5 5 0 0 0-7-7l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.5-.5l-3 3a5 5 0 0 0 7 7l1.7-1.7"/>', toggle: true },
        { cmd: 'unlink', label: 'Remove link', icon: '<path d="M10 13a5 5 0 0 0 7.5.5l1.5-1.5M14 11a5 5 0 0 0-7.5-.5l-1.5 1.5M3 3l18 18"/>' },
        '|',
        { cmd: 'ul', label: 'Bulleted list', icon: '<path d="M9 6h11M9 12h11M9 18h11"/><circle cx="4.5" cy="6" r="1"/><circle cx="4.5" cy="12" r="1"/><circle cx="4.5" cy="18" r="1"/>', toggle: true },
        { cmd: 'ol', label: 'Numbered list', icon: '<path d="M10 6h10M10 12h10M10 18h10M4 4.5h1.5V9M4 9h3M4 14.5a1.5 1.5 0 1 1 2.6 1L4 19h3"/>', toggle: true },
        { cmd: 'quote', label: 'Quote', icon: '<path d="M3 21c3 0 7-1 7-8V5H3v7h4c0 3-1 5-4 5zM14 21c3 0 7-1 7-8V5h-7v7h4c0 3-1 5-4 5z"/>', toggle: true },
        { cmd: 'hr', label: 'Horizontal line', icon: '<path d="M3 12h18M8 6h8M8 18h8" />' },
        { cmd: 'image', label: 'Insert image', icon: '<rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="9" cy="9" r="2"/><path d="m21 15-3.1-3.1a2 2 0 0 0-2.8 0L6 21"/>' },
        '|',
        { cmd: 'undo', label: 'Undo', icon: '<path d="M9 14 4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 0 1 0 11H11"/>' },
        { cmd: 'redo', label: 'Redo', icon: '<path d="m15 14 5-5-5-5"/><path d="M20 9H9.5a5.5 5.5 0 0 0 0 11H13"/>' },
        { cmd: 'clear', label: 'Clear formatting', icon: '<path d="M4 7V4h16v3M5 20h6M13 4 8 20M15 15l5 5M20 15l-5 5"/>' },
        { cmd: 'html', label: 'Edit HTML source', text: 'HTML', toggle: true, html: true }
    ];

    function Editor(wrap) {
        this.wrap = wrap;
        this.source = $('textarea', wrap);
        this.sourceMode = false;
        this.range = null;
        this.buttons = [];
        this.build();
        Editor.all.push(this);
    }
    Editor.all = [];
    Editor.active = null;
    Editor.forSource = function (el) {
        return Editor.all.filter(function (ed) { return ed.source === el; })[0] || null;
    };

    Editor.prototype.build = function () {
        var self = this;
        var id = this.source.id;
        var labelId = this.wrap.getAttribute('data-rte-label');

        var bar = document.createElement('div');
        bar.className = 'brix-a-rte__toolbar';
        bar.setAttribute('role', 'toolbar');
        bar.setAttribute('aria-label', 'Formatting');
        bar.setAttribute('aria-controls', id + '-area');

        TOOLS.forEach(function (t) {
            if (t === '|') {
                var sep = document.createElement('span');
                sep.className = 'brix-a-rte__sep';
                sep.setAttribute('aria-hidden', 'true');
                bar.appendChild(sep);
                return;
            }
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'brix-a-rte__btn' + (t.text ? ' brix-a-rte__btn--text' : '') + (t.html ? ' brix-a-rte__btn--html' : '');
            b.setAttribute('aria-label', t.label);
            b.title = t.label + (t.key ? ' (Ctrl+' + t.key + ')' : '');
            b.tabIndex = self.buttons.length ? -1 : 0;
            b.innerHTML = t.text ? esc(t.text) : SVG(t.icon);
            if (t.state || t.block || t.toggle) { b.setAttribute('aria-pressed', 'false'); }
            b._tool = t;
            b.addEventListener('mousedown', function (e) { e.preventDefault(); });
            b.addEventListener('click', function () { self.run(t); });
            bar.appendChild(b);
            self.buttons.push(b);
        });
        bar.addEventListener('keydown', function (e) { self.toolbarKeys(e); });

        var area = document.createElement('div');
        area.className = 'brix-a-rte__area';
        area.id = id + '-area';
        area.contentEditable = 'true';
        area.setAttribute('role', 'textbox');
        area.setAttribute('aria-multiline', 'true');
        if (labelId) { area.setAttribute('aria-labelledby', labelId); }
        if (this.source.getAttribute('aria-describedby')) { area.setAttribute('aria-describedby', this.source.getAttribute('aria-describedby')); }
        if (this.source.getAttribute('aria-invalid')) { area.setAttribute('aria-invalid', 'true'); }
        area.spellcheck = true;
        area.innerHTML = sanitizeHtml(this.source.value) || '<p><br></p>';

        var foot = document.createElement('div');
        foot.className = 'brix-a-rte__foot';
        foot.innerHTML = '<span data-rte-count></span><span>Paste keeps headings, lists and links; styles are removed.</span>';

        this.bar = bar;
        this.area = area;
        this.count = $('[data-rte-count]', foot);
        this.wrap.insertBefore(bar, this.source);
        this.wrap.insertBefore(area, this.source);
        this.wrap.appendChild(foot);
        this.source.hidden = true;
        this.wrap.classList.add('is-enhanced');
        if ((parseInt(this.source.getAttribute('rows'), 10) || 14) < 10) { this.wrap.classList.add('brix-a-rte--short'); }

        if (labelId) {
            var label = document.getElementById(labelId);
            if (label) {
                label.addEventListener('click', function (e) {
                    if (!self.sourceMode) { e.preventDefault(); area.focus(); }
                });
            }
        }

        area.addEventListener('input', function () { self.normalise(); self.sync(); });
        area.addEventListener('focus', function () {
            Editor.active = self;
            try { document.execCommand('defaultParagraphSeparator', false, 'p'); document.execCommand('styleWithCSS', false, false); } catch (e) { /* older browsers */ }
        });
        area.addEventListener('paste', function (e) { self.paste(e); });
        area.addEventListener('drop', function (e) {
            if (e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files.length) {
                e.preventDefault(); // use the Image button so files go through the media library
            }
        });
        // Double-click an image in the article to change its alt text.
        area.addEventListener('dblclick', function (e) {
            var img = e.target && e.target.tagName === 'IMG' ? e.target : null;
            if (!img) { return; }
            e.preventDefault();
            var alt = window.prompt('Alt text for this image. Describe it for screen readers and search engines.', img.getAttribute('alt') || '');
            if (alt === null) { return; }
            img.setAttribute('alt', alt.trim().slice(0, 255));
            self.sync();
        });
        area.addEventListener('keydown', function (e) {
            if ((e.ctrlKey || e.metaKey) && !e.altKey && e.key.toLowerCase() === 'k') {
                e.preventDefault();
                self.run(TOOLS.filter(function (t) { return t.cmd === 'link'; })[0]);
            }
        });
        this.source.addEventListener('input', function () { self.updateCount(); fire(self.source, 'brix-a-editor'); });
        this.updateCount();
    };

    Editor.prototype.toolbarKeys = function (e) {
        var keys = ['ArrowLeft', 'ArrowRight', 'Home', 'End'];
        if (keys.indexOf(e.key) === -1) { return; }
        var enabled = this.buttons.filter(function (b) { return !b.disabled; });
        var i = enabled.indexOf(document.activeElement);
        if (i === -1) { return; }
        e.preventDefault();
        var next = e.key === 'Home' ? 0 : e.key === 'End' ? enabled.length - 1
            : (i + (e.key === 'ArrowRight' ? 1 : -1) + enabled.length) % enabled.length;
        this.buttons.forEach(function (b) { b.tabIndex = -1; });
        enabled[next].tabIndex = 0;
        enabled[next].focus();
    };

    Editor.prototype.saveRange = function () {
        var sel = window.getSelection();
        if (sel.rangeCount && this.area.contains(sel.getRangeAt(0).commonAncestorContainer)) {
            this.range = sel.getRangeAt(0).cloneRange();
        }
    };

    /** Focus the editor and reapply the selection: the live one if it is inside, else the last saved one. */
    Editor.prototype.restore = function () {
        var sel = window.getSelection();
        var live = this.hasSelection() ? sel.getRangeAt(0).cloneRange() : null;
        this.area.focus({ preventScroll: true });
        var range = live || this.range;
        if (range) {
            sel.removeAllRanges();
            sel.addRange(range);
            this.range = range.cloneRange();
        }
    };

    Editor.prototype.hasSelection = function () {
        var sel = window.getSelection();
        return sel.rangeCount > 0 && this.area.contains(sel.getRangeAt(0).commonAncestorContainer);
    };

    Editor.prototype.closest = function (selector) {
        var sel = window.getSelection();
        if (!sel.rangeCount) { return null; }
        var node = sel.anchorNode;
        if (node && node.nodeType === 3) { node = node.parentNode; }
        while (node && node !== this.area) {
            if (node.nodeType === 1 && node.matches(selector)) { return node; }
            node = node.parentNode;
        }
        return null;
    };

    Editor.prototype.currentBlock = function () {
        var el = this.closest('p,h2,h3,h4,blockquote,pre,li');
        if (!el) { return ''; }
        var inQuote = this.closest('blockquote');
        return inQuote && el.tagName.toLowerCase() === 'p' ? 'blockquote' : el.tagName.toLowerCase();
    };

    Editor.prototype.exec = function (cmd, value) {
        this.restore();
        document.execCommand(cmd, false, value === undefined ? null : value);
        this.saveRange();
        this.sync();
        this.updateState();
    };

    Editor.prototype.run = function (t) {
        if (t.html) { this.toggleSource(); return; }
        if (this.sourceMode) { return; }
        if (!this.hasSelection()) { this.restore(); }
        var self = this;
        var block = this.currentBlock();
        switch (t.cmd) {
            case 'p': case 'h2': case 'h3':
                if (block === 'blockquote') { this.exec('formatBlock', '<p>'); }
                this.exec('formatBlock', '<' + (block === t.cmd && t.cmd !== 'p' ? 'p' : t.cmd) + '>');
                break;
            case 'bold': case 'italic': case 'underline':
                this.exec(t.cmd);
                break;
            case 'ul':
                this.exec('insertUnorderedList');
                break;
            case 'ol':
                this.exec('insertOrderedList');
                break;
            case 'quote':
                if (this.closest('blockquote')) {
                    this.exec('formatBlock', '<p>');
                    if (this.closest('blockquote')) { this.exec('outdent'); }
                } else {
                    this.exec('formatBlock', '<blockquote>');
                }
                break;
            case 'hr':
                this.exec('insertHorizontalRule');
                break;
            case 'undo': case 'redo':
                this.exec(t.cmd);
                break;
            case 'unlink': {
                var a = this.closest('a');
                if (a && window.getSelection().isCollapsed) {
                    var r = document.createRange();
                    r.selectNodeContents(a);
                    var s = window.getSelection();
                    s.removeAllRanges();
                    s.addRange(r);
                    this.saveRange();
                }
                this.exec('unlink');
                break;
            }
            case 'clear':
                this.exec('removeFormat');
                if (block && block !== 'p' && block !== 'li') { this.exec('formatBlock', '<p>'); }
                break;
            case 'code':
                this.toggleCode();
                break;
            case 'link':
                this.link();
                break;
            case 'image':
                this.saveRange();
                var form = this.wrap.closest('form');
                Picker.open({
                    folder: (form && form.getAttribute('data-media-folder')) || 'media',
                    opener: this.buttons.filter(function (b) { return b._tool.cmd === 'image'; })[0],
                    onSelect: function (item) { self.insertImage(item); }
                });
                break;
        }
    };

    Editor.prototype.toggleCode = function () {
        var code = this.closest('code');
        if (code) {
            var text = document.createTextNode(code.textContent);
            code.parentNode.replaceChild(text, code);
            this.sync();
            this.updateState();
            return;
        }
        var sel = window.getSelection();
        if (!sel.rangeCount || sel.isCollapsed) {
            this.exec('insertHTML', '<code>code</code>&nbsp;');
            return;
        }
        this.exec('insertHTML', '<code>' + esc(sel.toString()) + '</code>');
    };

    Editor.prototype.link = function () {
        this.saveRange();
        var a = this.closest('a');
        var current = a ? a.getAttribute('href') || '' : '';
        var url = window.prompt('Link address. Use https://…, mailto:…, or a site path such as /pricing', current || 'https://');
        if (url === null) { this.restore(); return; }
        url = url.trim();
        if (url === '' || url === 'https://') {
            if (a) { this.run({ cmd: 'unlink' }); }
            else { this.restore(); }
            return;
        }
        if (!safeLink(url)) {
            window.alert('That link was not added. Links must start with https://, http://, mailto: or / (a page on this site).');
            this.restore();
            return;
        }
        this.restore();
        var sel = window.getSelection();
        if (a && sel.isCollapsed) {
            a.setAttribute('href', url);
            this.sync();
        } else if (sel.isCollapsed) {
            this.exec('insertHTML', '<a href="' + esc(url) + '">' + esc(url.replace(/^mailto:/i, '')) + '</a>&nbsp;');
        } else {
            this.exec('createLink', url);
        }
        this.updateState();
    };

    Editor.prototype.insertImage = function (item) {
        var w = parseInt(item.width, 10);
        var h = parseInt(item.height, 10);
        var html = '<img src="' + esc(item.path) + '" alt="' + esc(item.alt || '') + '"' +
            (w && h ? ' width="' + w + '" height="' + h + '"' : '') + '>';
        if (this.range) {
            this.exec('insertHTML', html);
        } else {
            this.area.insertAdjacentHTML('beforeend', '<p>' + html + '</p>');
            this.sync();
        }
        this.area.focus();
    };

    Editor.prototype.paste = function (e) {
        var cd = e.clipboardData || window.clipboardData;
        if (!cd) { return; }
        e.preventDefault();
        var html = cd.getData('text/html');
        var text = cd.getData('text/plain');
        if (html) {
            var clean = sanitizeHtml(html);
            // A single short fragment pastes inline instead of as a new paragraph.
            var m = clean.match(/^<p>([\s\S]*)<\/p>$/);
            if (m && m[1].indexOf('<p>') === -1) { clean = m[1]; }
            if (clean) { document.execCommand('insertHTML', false, clean); }
        } else if (text) {
            if (/\n\s*\n/.test(text)) {
                document.execCommand('insertHTML', false, textToHtml(text));
            } else {
                document.execCommand('insertText', false, text.replace(/\r?\n/g, ' '));
            }
        }
        this.sync();
    };

    /** Keep typed text inside paragraphs (browsers sometimes leave bare text at the top level). */
    Editor.prototype.normalise = function () {
        var area = this.area;
        if (!area.firstChild || area.innerHTML === '<br>') {
            area.innerHTML = '<p><br></p>';
            var r = document.createRange();
            r.setStart(area.firstChild, 0);
            r.collapse(true);
            var s = window.getSelection();
            s.removeAllRanges();
            s.addRange(r);
            return;
        }
        var loose = Array.prototype.some.call(area.childNodes, function (n) {
            return (n.nodeType === 3 && n.textContent.trim()) || (n.nodeType === 1 && /^(span|b|i|strong|em|a|code|u|font|br)$/i.test(n.tagName) && n.textContent.trim());
        });
        if (loose && this.hasSelection()) {
            document.execCommand('formatBlock', false, '<p>');
        }
    };

    Editor.prototype.serialize = function () {
        var area = this.area;
        if (!area.textContent.trim() && !area.querySelector('img, hr')) { return ''; }
        return area.innerHTML
            .replace(/<p><br><\/p>/gi, '')
            .replace(/&nbsp;/g, ' ')
            .replace(/<br>(<\/(p|h2|h3|h4|li|blockquote)>)/gi, '$1')
            .trim();
    };

    /** Browsers sometimes put a list or heading inside a <p>; lift block elements out of paragraphs. */
    Editor.prototype.fixNesting = function () {
        $$('p', this.area).forEach(function (p) {
            if (p.parentNode && p.querySelector('ul, ol, h2, h3, h4, blockquote, pre, table, figure, p, hr')) {
                while (p.firstChild) { p.parentNode.insertBefore(p.firstChild, p); }
                p.parentNode.removeChild(p);
            }
        });
    };

    Editor.prototype.sync = function () {
        if (this.sourceMode) { return; }
        this.fixNesting();
        this.source.value = this.serialize();
        this.updateCount();
        fire(this.source, 'brix-a-editor');
    };

    Editor.prototype.beforeSubmit = function () {
        if (!this.sourceMode) {
            this.fixNesting();
            this.source.value = this.serialize();
        }
    };

    Editor.prototype.updateCount = function () {
        var n = words(this.sourceMode ? this.source.value : this.area.innerHTML);
        this.count.textContent = n ? n + ' word' + (n === 1 ? '' : 's') + ' · about ' + Math.max(1, Math.ceil(n / 220)) + ' min read' : 'Empty';
    };

    Editor.prototype.toggleSource = function () {
        var htmlBtn = this.buttons.filter(function (b) { return b._tool.html; })[0];
        this.sourceMode = !this.sourceMode;
        if (this.sourceMode) {
            this.source.value = prettyHtml(this.serialize());
            this.area.hidden = true;
            this.source.hidden = false;
            this.source.focus();
        } else {
            this.area.innerHTML = sanitizeHtml(this.source.value) || '<p><br></p>';
            this.source.hidden = true;
            this.area.hidden = false;
            this.sourceMode = false;
            this.sync();
            this.area.focus();
        }
        var mode = this.sourceMode;
        this.buttons.forEach(function (b) {
            if (!b._tool.html) { b.disabled = mode; }
        });
        htmlBtn.setAttribute('aria-pressed', mode ? 'true' : 'false');
        htmlBtn.tabIndex = 0;
        this.updateCount();
    };

    Editor.prototype.updateState = function () {
        if (this.sourceMode || !this.hasSelection()) { return; }
        var self = this;
        var block = this.currentBlock();
        this.buttons.forEach(function (b) {
            var t = b._tool;
            var on = null;
            try {
                if (t.state) { on = document.queryCommandState(t.state); }
                else if (t.block) { on = block === t.block; }
                else if (t.cmd === 'quote') { on = !!self.closest('blockquote'); }
                else if (t.cmd === 'ul') { on = !!self.closest('ul'); }
                else if (t.cmd === 'ol') { on = !!self.closest('ol'); }
                else if (t.cmd === 'link') { on = !!self.closest('a'); }
                else if (t.cmd === 'code') { on = !!self.closest('code'); }
            } catch (e) { on = null; }
            if (on !== null) { b.setAttribute('aria-pressed', on ? 'true' : 'false'); }
        });
    };

    function initEditors() {
        $$('[data-rte]').forEach(function (wrap) { new Editor(wrap); });
        if (!Editor.all.length) { return; }
        document.addEventListener('selectionchange', function () {
            Editor.all.forEach(function (ed) {
                if (ed.hasSelection()) {
                    ed.saveRange();
                    ed.updateState();
                }
            });
        });
    }

    /* ------------------------------------------------------------ media picker */

    var Picker = {
        modal: null,
        init: function () {
            var m = $('#brix-a-media-modal');
            if (!m) { return; }
            var self = this;
            this.modal = m;
            this.panel = $('.brix-a-modal__panel', m);
            this.grid = $('[data-picker-grid]', m);
            this.q = $('[data-picker-q]', m);
            this.folder = $('[data-picker-folder]', m);
            this.status = $('[data-picker-status]', m);
            this.more = $('[data-picker-more]', m);
            this.use = $('[data-picker-use]', m);
            this.file = $('[data-picker-file]', m);
            this.body = $('[data-picker-drop]', m);
            this.selectedText = $('[data-picker-selected]', m);
            this.altWrap = $('[data-picker-alt-wrap]', m);
            this.alt = $('[data-picker-alt]', m);
            this.defaultText = this.selectedText.textContent;
            this.items = [];
            this.page = 1;
            this.pages = 1;
            this.timer = null;

            $$('[data-modal-close]', m).forEach(function (el) { el.addEventListener('click', function () { self.close(); }); });
            this.use.addEventListener('click', function () { self.choose(); });
            this.more.addEventListener('click', function () { self.page += 1; self.load(false); });
            this.q.addEventListener('input', function () {
                clearTimeout(self.timer);
                self.timer = setTimeout(function () { self.load(true); }, 280);
            });
            this.q.addEventListener('keydown', function (e) { if (e.key === 'Enter') { e.preventDefault(); } });
            this.folder.addEventListener('change', function () { self.load(true); });
            this.alt.addEventListener('keydown', function (e) {
                if (e.key === 'Enter') { e.preventDefault(); self.choose(); }
            });
            this.file.addEventListener('change', function () {
                Array.prototype.slice.call(self.file.files).forEach(function (f) { self.upload(f); });
                self.file.value = '';
            });
            ['dragenter', 'dragover'].forEach(function (type) {
                self.body.addEventListener(type, function (e) {
                    if (e.dataTransfer && Array.prototype.indexOf.call(e.dataTransfer.types, 'Files') !== -1) {
                        e.preventDefault();
                        self.body.classList.add('is-over');
                    }
                });
            });
            this.body.addEventListener('dragleave', function (e) {
                if (!self.body.contains(e.relatedTarget)) { self.body.classList.remove('is-over'); }
            });
            this.body.addEventListener('drop', function (e) {
                e.preventDefault();
                self.body.classList.remove('is-over');
                Array.prototype.slice.call(e.dataTransfer.files || []).forEach(function (f) { self.upload(f); });
            });
            m.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') { e.preventDefault(); self.close(); return; }
                if (e.key === 'Tab') { self.trap(e); }
            });
        },

        open: function (opts) {
            if (!this.modal) { return; }
            this.onSelect = opts.onSelect;
            this.opener = opts.opener || document.activeElement;
            this.uploadFolder = opts.folder || 'media';
            this.selected = null;
            this.use.disabled = true;
            this.selectedText.textContent = this.defaultText;
            this.altWrap.hidden = true;
            this.alt.value = '';
            this.modal.hidden = false;
            document.body.classList.add('is-modal-open');
            this.load(true);
            var q = this.q;
            setTimeout(function () { q.focus(); }, 30);
        },

        close: function () {
            if (!this.modal || this.modal.hidden) { return; }
            this.modal.hidden = true;
            document.body.classList.remove('is-modal-open');
            if (this.opener && this.opener.focus) { this.opener.focus(); }
        },

        trap: function (e) {
            var f = $$('button:not([disabled]), input:not([type="hidden"]), select, [tabindex="0"]', this.panel)
                .filter(function (el) { return el.offsetParent !== null; });
            if (!f.length) { return; }
            var first = f[0];
            var last = f[f.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        },

        setStatus: function (text, isError) {
            this.status.textContent = text || '';
            this.status.classList.toggle('is-error', !!isError);
        },

        load: function (reset) {
            var self = this;
            if (reset) {
                this.page = 1;
                this.items = [];
                this.grid.innerHTML = '';
            }
            this.setStatus('Loading images…');
            var url = '/admin/api/media?' + new URLSearchParams({ folder: this.folder.value, q: this.q.value.trim(), page: String(this.page) });
            var token = (this.loadToken = {});
            fetch(url, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
                .then(function (r) { return r.json().then(function (j) { return { ok: r.ok, json: j }; }); })
                .then(function (res) {
                    if (token !== self.loadToken) { return; }
                    if (!res.ok || !res.json.ok) { throw new Error(res.json.error || 'Could not load images.'); }
                    self.pages = res.json.pages;
                    res.json.items.forEach(function (item) { self.add(item, false); });
                    self.more.hidden = self.page >= self.pages;
                    self.setStatus(self.items.length ? '' : (self.q.value.trim() || self.folder.value
                        ? 'No images match. Try another search, or upload a new image.'
                        : 'No images yet. Upload one with the button above, or drop a file here.'));
                })
                .catch(function (err) {
                    if (token === self.loadToken) { self.setStatus(err.message || 'Could not load images.', true); }
                });
        },

        add: function (item, prepend) {
            var self = this;
            if (this.items.some(function (i) { return i.id === item.id; })) { return null; }
            this.items.push(item);
            var b = document.createElement('button');
            b.type = 'button';
            b.className = 'brix-a-picker__item';
            b.setAttribute('role', 'option');
            b.setAttribute('aria-selected', 'false');
            b.setAttribute('aria-label', item.name + (item.alt ? ': ' + item.alt : '') + (item.width ? ', ' + item.width + ' by ' + item.height : ''));
            b.innerHTML = '<span class="brix-a-picker__thumb"><img src="' + esc(item.path) + '" alt="" loading="lazy"></span>' +
                '<span class="brix-a-picker__name">' + esc(item.name) + '</span>';
            b.addEventListener('click', function () { self.select(item, b); });
            b.addEventListener('dblclick', function () { self.select(item, b); self.choose(); });
            if (prepend) { this.grid.insertBefore(b, this.grid.firstChild); } else { this.grid.appendChild(b); }
            return b;
        },

        select: function (item, btn) {
            $$('.brix-a-picker__item', this.grid).forEach(function (el) { el.setAttribute('aria-selected', 'false'); });
            btn.setAttribute('aria-selected', 'true');
            this.selected = item;
            this.use.disabled = false;
            this.selectedText.textContent = 'Selected: ' + item.name + (item.width ? ' (' + item.width + '×' + item.height + ')' : '');
            this.altWrap.hidden = false;
            this.alt.value = item.alt || '';
            fire(this.alt, 'input'); // refresh the character counter
        },

        choose: function () {
            if (!this.selected) { return; }
            var cb = this.onSelect;
            var item = this.selected;
            var alt = this.alt.value.trim().slice(0, 255);
            if (alt !== (item.alt || '')) {
                item.alt = alt;
                this.saveAlt(item.id, alt);
            }
            this.close();
            if (cb) { cb(item); }
        },

        /* Store the alt text on the image in the media library, so it is filled in next time. */
        saveAlt: function (id, alt) {
            var fd = new FormData();
            fd.append('alt_text', alt);
            fetch('/admin/media/' + encodeURIComponent(id), {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
                headers: { 'X-CSRF-Token': csrfToken(), Accept: 'application/json' }
            })
                .then(function (r) { return r.json(); })
                .then(function (json) { if (!json.ok) { throw new Error(json.error || 'not saved'); } })
                .catch(function (err) {
                    // The alt text is still used for this image here; only the library copy failed.
                    if (window.console) { console.warn('Alt text was not saved to the media library: ' + err.message); }
                });
        },

        upload: function (file) {
            var self = this;
            if (!/^image\/(jpeg|png|webp|gif)$/.test(file.type)) {
                this.setStatus(file.name + ': use a JPG, PNG, WebP or GIF image.', true);
                return;
            }
            this.setStatus('Uploading ' + file.name + '…');
            var fd = new FormData();
            fd.append('file', file);
            fd.append('folder', this.folder.value || this.uploadFolder);
            fetch('/admin/media/upload', {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
                headers: { 'X-CSRF-Token': csrfToken(), Accept: 'application/json' }
            })
                .then(function (r) { return r.json(); })
                .then(function (json) {
                    if (!json.ok) { throw new Error(json.error || 'Upload failed.'); }
                    var b = self.add(json.item, true);
                    if (b) { self.select(json.item, b); b.focus(); }
                    self.setStatus('Uploaded ' + json.item.name + '. Choose “Use image” to add it.');
                })
                .catch(function (err) {
                    self.setStatus(file.name + ': ' + (err.message || 'Upload failed.'), true);
                });
        }
    };

    function initMediaFields() {
        $$('[data-media-field]').forEach(function (field) {
            var input = $('[data-media-input]', field);
            var img = $('[data-media-img]', field);
            var empty = $('[data-media-empty]', field);
            var name = $('[data-media-name]', field);
            var remove = $('[data-media-remove]', field);
            var chooseLabel = $('[data-media-choose-label]', field);
            var alt = $('[data-media-alt]', field);
            var altWrap = $('[data-media-alt-wrap]', field);

            function set(item) {
                input.value = item ? item.id : '';
                if (alt) {
                    alt.value = item ? (item.alt || '') : '';
                    alt.disabled = !item; // a disabled input is not posted, so no alt is saved without an image
                    altWrap.hidden = !item;
                    fire(alt, 'input'); // refresh the character counter
                }
                if (item) {
                    img.src = item.path;
                    img.hidden = false;
                    empty.hidden = true;
                    name.textContent = item.name + (item.width ? ' · ' + item.width + '×' + item.height : '');
                } else {
                    img.removeAttribute('src');
                    img.hidden = true;
                    empty.hidden = false;
                    name.textContent = '';
                }
                remove.hidden = !item;
                field.classList.toggle('has-image', !!item);
                if (chooseLabel) { chooseLabel.textContent = item ? 'Replace' : 'Choose image'; }
                fire(input, 'change');
            }

            $$('[data-media-choose]', field).forEach(function (btn) {
                btn.addEventListener('click', function () {
                    Picker.open({ folder: field.getAttribute('data-folder'), opener: btn, onSelect: set });
                });
            });
            remove.addEventListener('click', function () {
                set(null);
                var first = $('[data-media-choose]', field);
                if (first) { first.focus(); }
            });
        });
    }

    /* ------------------------------------------------------------ tags */

    function TagInput(input) {
        var self = this;
        this.input = input;
        this.hidden = document.createElement('input');
        this.hidden.type = 'hidden';
        this.hidden.name = input.name;
        input.removeAttribute('name');
        this.box = document.createElement('div');
        this.box.className = 'brix-a-tags';
        this.list = document.createElement('span');
        this.list.style.display = 'contents';
        input.parentNode.insertBefore(this.box, input);
        this.box.appendChild(this.list);
        this.box.appendChild(input);
        this.box.parentNode.insertBefore(this.hidden, this.box.nextSibling);
        input.classList.remove('brix-a-input');
        input.classList.add('brix-a-tags__input');
        input.placeholder = 'Add a tag…';
        if (input.getAttribute('aria-invalid')) { this.box.style.borderColor = '#F19999'; }

        var dl = input.list;
        this.known = dl ? Array.prototype.map.call(dl.options, function (o) { return o.value; }) : [];
        this.tags = [];
        this.addText(input.value, true);
        input.value = '';

        this.suggest = document.createElement('div');
        this.suggest.className = 'brix-a-tags__suggest';
        this.suggest.setAttribute('aria-label', 'Suggested tags');
        this.box.parentNode.insertBefore(this.suggest, this.hidden.nextSibling);

        input.addEventListener('keydown', function (e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                self.flush();
            } else if (e.key === 'Backspace' && input.value === '' && self.tags.length) {
                self.removeAt(self.tags.length - 1);
            }
        });
        input.addEventListener('input', function (e) {
            if (input.value.indexOf(',') !== -1) { self.flush(); }
            else if ((!e.inputType || e.inputType === 'insertReplacementText') && self.known.indexOf(input.value) !== -1) {
                // Picked from the datalist suggestions (typing never lands here).
                self.flush();
            }
        });
        input.addEventListener('blur', function () { self.flush(); });
        this.box.addEventListener('click', function (e) { if (e.target === self.box) { input.focus(); } });
        this.render();
        TagInput.all.push(this);
    }
    TagInput.all = [];

    TagInput.prototype.addText = function (text, silent) {
        var self = this;
        var added = false;
        String(text || '').split(',').forEach(function (t) {
            t = t.replace(/\s+/g, ' ').trim();
            if (!t || t.length > 60 || self.tags.length >= 30) { return; }
            var exists = self.tags.some(function (x) { return x.toLowerCase() === t.toLowerCase(); });
            if (!exists) {
                var canonical = self.known.filter(function (k) { return k.toLowerCase() === t.toLowerCase(); })[0];
                self.tags.push(canonical || t);
                added = true;
            }
        });
        if (!silent && added) { this.render(); fire(this.hidden, 'change'); }
        return added;
    };

    TagInput.prototype.flush = function () {
        if (this.input.value.trim()) {
            this.addText(this.input.value);
            this.input.value = '';
            this.render();
        }
    };

    TagInput.prototype.removeAt = function (i) {
        var removed = this.tags.splice(i, 1)[0];
        this.render();
        fire(this.hidden, 'change');
        this.input.focus();
        return removed;
    };

    TagInput.prototype.render = function () {
        var self = this;
        this.list.innerHTML = '';
        this.tags.forEach(function (t, i) {
            var chip = document.createElement('span');
            chip.className = 'brix-a-tags__chip';
            chip.textContent = t;
            var x = document.createElement('button');
            x.type = 'button';
            x.setAttribute('aria-label', 'Remove tag ' + t);
            x.innerHTML = X_ICON;
            x.addEventListener('click', function () { self.removeAt(i); });
            chip.appendChild(x);
            self.list.appendChild(chip);
        });
        this.hidden.value = this.tags.join(', ');
        if (this.suggest) {
            this.suggest.innerHTML = '';
            var lower = this.tags.map(function (t) { return t.toLowerCase(); });
            this.known.filter(function (k) { return lower.indexOf(k.toLowerCase()) === -1; }).slice(0, 8).forEach(function (k) {
                var b = document.createElement('button');
                b.type = 'button';
                b.textContent = '+ ' + k;
                b.setAttribute('aria-label', 'Add tag ' + k);
                b.addEventListener('click', function () { self.addText(k); self.input.focus(); });
                self.suggest.appendChild(b);
            });
        }
    };

    function initTags() {
        $$('input[data-tags]').forEach(function (input) { new TagInput(input); });
    }

    /* ------------------------------------------------------------ SEO snippet, reading time */

    function initSnippets() {
        $$('[data-snippet]').forEach(function (sn) {
            var byId = function (id) { return id ? document.getElementById(id) : null; };
            var title = byId(sn.getAttribute('data-title'));
            var fallbacks = (sn.getAttribute('data-title-fallback') || '').split(',').map(byId).filter(Boolean);
            var desc = byId(sn.getAttribute('data-desc'));
            var descFallback = byId(sn.getAttribute('data-desc-fallback'));
            var slug = byId(sn.getAttribute('data-slug'));
            var host = sn.getAttribute('data-host') || '';
            var path = sn.getAttribute('data-path') || '';
            var suffix = sn.getAttribute('data-suffix') || '';
            var outTitle = $('[data-snippet-title]', sn);
            var outDesc = $('[data-snippet-desc]', sn);
            var outUrl = $('[data-snippet-url]', sn);
            var cut = function (s, n) { return s.length > n ? s.slice(0, n - 1).replace(/\s+\S*$/, '') + ' …' : s; };

            function update() {
                var t = (title && title.value.trim()) || fallbacks.map(function (f) { return f.value.trim(); }).filter(Boolean).join(': ') || 'Page title';
                outTitle.textContent = cut(t + suffix, 64);
                var d = (desc && desc.value.trim()) || (descFallback && descFallback.value.trim()) || 'The meta description appears here.';
                outDesc.textContent = cut(d, 160);
                var s = (slug && slug.value.trim()) || slugify(fallbacks.length ? fallbacks[0].value : '') || '…';
                outUrl.textContent = host + ' › ' + path + ' › ' + s;
            }
            [title, desc, descFallback, slug].concat(fallbacks).forEach(function (el) {
                if (el) {
                    el.addEventListener('input', update);
                    el.addEventListener('slug-sync', update);
                }
            });
            update();
        });
    }

    function initReadingEstimate() {
        $$('[data-reading-estimate]').forEach(function (out) {
            var src = document.getElementById(out.getAttribute('data-source'));
            if (!src) { return; }
            var base = out.textContent;
            function update() {
                var n = words(src.value);
                out.textContent = n
                    ? 'Estimate: about ' + Math.max(1, Math.ceil(n / 220)) + ' min (' + n + ' words at 220 a minute). Leave blank to use it.'
                    : base;
            }
            src.addEventListener('brix-a-editor', update);
            src.addEventListener('input', update);
            update();
        });
    }

    /* ------------------------------------------------------------ metrics repeater */

    function initRepeaters() {
        $$('[data-repeater]').forEach(function (rep) {
            var name = rep.getAttribute('data-repeater');
            var list = $('[data-repeater-list]', rep);
            var tpl = $('template[data-repeater-template]', rep);
            var counter = $('[data-verified-count]', rep.closest('.brix-a-card') || rep);
            var nameRe = new RegExp('^' + name + '\\[(\\d+|__i__)\\]');
            var idRe = /^([a-z]+)-(\d+|__i__)-/;

            function rows() { return $$('[data-repeater-row]', list); }
            function reindex() {
                var all = rows();
                all.forEach(function (row, i) {
                    $$('[name]', row).forEach(function (el) { el.name = el.name.replace(nameRe, name + '[' + i + ']'); });
                    $$('[id]', row).forEach(function (el) { el.id = el.id.replace(idRe, '$1-' + i + '-'); });
                    $$('label[for]', row).forEach(function (el) { el.htmlFor = el.htmlFor.replace(idRe, '$1-' + i + '-'); });
                    var up = $('[data-repeater-up]', row);
                    var down = $('[data-repeater-down]', row);
                    if (up) { up.disabled = i === 0; }
                    if (down) { down.disabled = i === all.length - 1; }
                });
                count();
            }
            function count() {
                if (!counter) { return; }
                var all = rows().filter(function (r) { var l = $('input[name$="[label]"]', r); return l && l.value.trim(); });
                var verified = all.filter(function (r) { var c = $('input[type="checkbox"]', r); return c && c.checked; });
                counter.textContent = all.length ? verified.length + ' of ' + all.length + ' verified (shown on the site)' : '';
            }
            function flash(row) {
                row.classList.add('is-moved');
                setTimeout(function () { row.classList.remove('is-moved'); }, 600);
            }

            $('[data-repeater-add]', rep).addEventListener('click', function () {
                list.appendChild(tpl.content.cloneNode(true));
                reindex();
                var last = rows()[rows().length - 1];
                var first = $('input:not([type="checkbox"])', last);
                if (first) { first.focus(); }
                fire(list, 'change');
            });

            list.addEventListener('click', function (e) {
                var btn = e.target.closest('[data-repeater-up], [data-repeater-down], [data-repeater-remove]');
                if (!btn) { return; }
                var row = btn.closest('[data-repeater-row]');
                if (btn.hasAttribute('data-repeater-up') && row.previousElementSibling) {
                    list.insertBefore(row, row.previousElementSibling);
                    flash(row);
                    btn.focus();
                } else if (btn.hasAttribute('data-repeater-down') && row.nextElementSibling) {
                    list.insertBefore(row.nextElementSibling, row);
                    flash(row);
                    btn.focus();
                } else if (btn.hasAttribute('data-repeater-remove')) {
                    var hasValue = $$('input:not([type="checkbox"])', row).some(function (i) { return i.value.trim(); });
                    if (hasValue && !window.confirm('Remove this metric?')) { return; }
                    if (rows().length === 1) {
                        $$('input', row).forEach(function (i) { if (i.type === 'checkbox') { i.checked = false; } else { i.value = ''; } });
                    } else {
                        var focusTo = row.nextElementSibling || row.previousElementSibling;
                        row.remove();
                        var f = focusTo && $('input', focusTo);
                        if (f) { f.focus(); }
                    }
                }
                reindex();
                fire(list, 'change');
            });
            list.addEventListener('input', count);
            list.addEventListener('change', count);
            reindex();
        });
    }

    /* ------------------------------------------------------------ media library uploads */

    function initUploadZone() {
        var form = $('[data-upload-zone]');
        if (!form) { return; }
        var input = $('[data-upload-input]', form);
        var drop = $('[data-upload-drop]', form);
        var list = $('[data-upload-list]', form);
        var folder = $('[data-upload-folder]', form);
        var submit = $('[data-upload-submit]', form);
        var maxMb = parseInt(form.getAttribute('data-max-mb'), 10) || 5;
        var queue = [];
        var running = 0;
        var okCount = 0;
        var failCount = 0;
        if (submit) { submit.hidden = true; }

        function row(file) {
            var li = document.createElement('li');
            li.className = 'brix-a-upload__item';
            li.innerHTML = '<strong></strong><span>Waiting…</span><progress max="100" value="0"></progress>';
            $('strong', li).textContent = file.name;
            list.appendChild(li);
            return li;
        }
        function finish(li, ok, message) {
            li.classList.add(ok ? 'is-done' : 'is-error');
            $('span', li).textContent = message;
            var p = $('progress', li);
            if (p) { p.remove(); }
            if (ok) { okCount++; } else { failCount++; }
            running--;
            next();
        }
        function next() {
            while (running < 2 && queue.length) {
                send(queue.shift());
            }
            if (!running && !queue.length && (okCount || failCount)) {
                if (okCount && !failCount) {
                    var note = document.createElement('li');
                    note.className = 'brix-a-upload__item is-done';
                    note.innerHTML = '<strong>All done</strong><span>Refreshing the library…</span>';
                    list.appendChild(note);
                    setTimeout(function () { window.location.reload(); }, 700);
                } else if (okCount) {
                    var btn = document.createElement('li');
                    btn.className = 'brix-a-upload__item';
                    btn.innerHTML = '<strong>' + okCount + ' uploaded, ' + failCount + ' failed</strong><span><a href="">Refresh the library</a></span>';
                    list.appendChild(btn);
                }
            }
        }
        function send(job) {
            running++;
            var li = job.li;
            var xhr = new XMLHttpRequest();
            var fd = new FormData();
            fd.append('file', job.file);
            fd.append('folder', folder ? folder.value : 'media');
            xhr.open('POST', form.action);
            xhr.setRequestHeader('X-CSRF-Token', csrfToken());
            xhr.setRequestHeader('Accept', 'application/json');
            $('span', li).textContent = 'Uploading…';
            xhr.upload.addEventListener('progress', function (e) {
                if (e.lengthComputable) { $('progress', li).value = Math.round(e.loaded / e.total * 100); }
            });
            xhr.addEventListener('load', function () {
                var json = null;
                try { json = JSON.parse(xhr.responseText); } catch (err) { json = null; }
                if (json && json.ok) { finish(li, true, 'Uploaded'); }
                else { finish(li, false, (json && json.error) || 'Upload failed (' + xhr.status + ').'); }
            });
            xhr.addEventListener('error', function () { finish(li, false, 'Network error. Try again.'); });
            xhr.send(fd);
        }
        function handle(files) {
            Array.prototype.slice.call(files || []).forEach(function (file) {
                var li = row(file);
                if (!/^image\/(jpeg|png|webp|gif)$/.test(file.type)) {
                    running++;
                    finish(li, false, 'Use a JPG, PNG, WebP or GIF image.');
                    return;
                }
                if (file.size > maxMb * 1024 * 1024) {
                    running++;
                    finish(li, false, 'Larger than ' + maxMb + ' MB.');
                    return;
                }
                queue.push({ file: file, li: li });
            });
            next();
        }

        input.addEventListener('change', function () {
            handle(input.files);
            input.value = '';
        });
        form.addEventListener('submit', function (e) { e.preventDefault(); });
        ['dragenter', 'dragover'].forEach(function (type) {
            drop.addEventListener(type, function (e) {
                e.preventDefault();
                drop.classList.add('is-over');
            });
        });
        drop.addEventListener('dragleave', function (e) {
            if (!drop.contains(e.relatedTarget)) { drop.classList.remove('is-over'); }
        });
        drop.addEventListener('drop', function (e) {
            e.preventDefault();
            drop.classList.remove('is-over');
            handle(e.dataTransfer.files);
        });
    }

    /* ------------------------------------------------------------ boot */

    function boot() {
        initNav();
        initDismiss();
        initConfirm();
        initAutosubmit();
        initPasswordToggle();
        initCounters();
        initSlugs();
        initCopy();
        initRowEdit();
        initEditors();
        initTags();
        Picker.init();
        initMediaFields();
        initSnippets();
        initReadingEstimate();
        initRepeaters();
        initPublish();
        initUploadZone();
        initForms();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', boot);
    } else {
        boot();
    }
}());

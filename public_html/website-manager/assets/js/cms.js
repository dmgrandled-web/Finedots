/* FineDots CMS — management portal behaviour. No external libraries. */
(() => {
  'use strict';
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const body = document.body;

  /* ---------- Toasts ---------- */
  const toast = (msg, type = 'info') => {
    const wrap = $('#toasts');
    if (!wrap) return;
    const t = document.createElement('div');
    t.className = 'toast toast-' + type;
    t.setAttribute('role', type === 'error' ? 'alert' : 'status');
    const ico = type === 'error' ? 'alert' : type === 'ok' ? 'check' : 'info';
    t.innerHTML = '<svg class="i" aria-hidden="true"><use href="#i-' + ico + '"/></svg><span></span>';
    t.querySelector('span').textContent = msg;
    wrap.appendChild(t);
    setTimeout(() => { t.classList.add('is-leaving'); setTimeout(() => t.remove(), 250); }, 4200);
  };
  window.cmsToast = toast;
  const demoMsg = (action) => `Demo mode: “${action}” is not saved. Database actions arrive in Phase 2.`;

  /* ---------- Sidebar ---------- */
  if (localStorage.getItem('cms-sb') === 'collapsed') body.classList.add('sb-collapsed');
  $$('[data-sidebar-collapse]').forEach(b => b.addEventListener('click', () => {
    body.classList.toggle('sb-collapsed');
    const c = body.classList.contains('sb-collapsed');
    localStorage.setItem('cms-sb', c ? 'collapsed' : 'open');
    b.setAttribute('aria-label', c ? 'Expand sidebar' : 'Collapse sidebar');
    b.title = b.getAttribute('aria-label');
  }));
  $$('[data-sidebar-open]').forEach(b => b.addEventListener('click', () => body.classList.add('sb-open')));
  $$('[data-sidebar-close]').forEach(b => b.addEventListener('click', () => body.classList.remove('sb-open')));

  /* ---------- Dropdowns ---------- */
  const closeDropdowns = (except) => $$('.dropdown.is-open').forEach(d => {
    if (d !== except) { d.classList.remove('is-open'); const t = $('[data-dropdown]', d); if (t) t.setAttribute('aria-expanded', 'false'); }
  });
  document.addEventListener('click', (e) => {
    const trigger = e.target.closest('[data-dropdown]');
    if (trigger) {
      const dd = trigger.closest('.dropdown');
      closeDropdowns(dd);
      const open = dd.classList.toggle('is-open');
      trigger.setAttribute('aria-expanded', String(open));
      const menu = dd.querySelector('.dropdown-menu');
      if (open && menu && dd.closest('.table-wrap')) {
        // Menus inside scrollable tables are positioned against the viewport so they are never clipped.
        menu.classList.add('is-fixed');
        const r = trigger.getBoundingClientRect();
        const mw = menu.offsetWidth, mh = menu.offsetHeight;
        menu.style.left = Math.max(8, r.right - mw) + 'px';
        menu.style.top = (r.bottom + 6 + mh > innerHeight ? Math.max(8, r.top - mh - 6) : r.bottom + 6) + 'px';
      }
      e.stopPropagation();
      return;
    }
    if (!e.target.closest('.dropdown-menu')) closeDropdowns();
    else if (e.target.closest('.dropdown-item')) closeDropdowns();
  });

  /* ---------- Modals ---------- */
  let lastFocus = null;
  const openModal = (id) => {
    const m = document.getElementById(id);
    if (!m) return;
    lastFocus = document.activeElement;
    m.hidden = false;
    const f = $('input, button:not([data-modal-close]), [href]', m);
    if (f) f.focus();
  };
  const closeModal = (m) => { m.hidden = true; if (lastFocus) lastFocus.focus(); };
  document.addEventListener('click', (e) => {
    const o = e.target.closest('[data-modal-open]');
    if (o) { e.preventDefault(); openModal(o.dataset.modalOpen); return; }
    const c = e.target.closest('[data-modal-close]');
    if (c) { closeModal(c.closest('.modal')); return; }
    if (e.target.classList.contains('modal')) closeModal(e.target);
  });
  window.addEventListener('scroll', () => closeDropdowns(), { passive: true });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const m = $$('.modal').find(x => !x.hidden);
      if (m) closeModal(m);
      closeDropdowns();
      body.classList.remove('sb-open');
    }
    if (e.key === '/' && !/INPUT|TEXTAREA|SELECT/.test(document.activeElement.tagName) && !document.activeElement.isContentEditable) {
      const s = $('.tb-search input');
      if (s && s.offsetParent) { e.preventDefault(); s.focus(); }
    }
  });

  /* ---------- Confirm dialogs ---------- */
  const confirmModal = $('#modal-confirm');
  let confirmAction = '';
  document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-confirm]');
    if (!t || !confirmModal) return;
    e.preventDefault();
    const kind = t.dataset.confirm;
    const permanent = kind === 'permanent';
    $('#confirm-title').textContent = t.dataset.confirmTitle || (permanent ? 'Permanently delete this item?' : 'Move to Recycle Bin?');
    $('#confirm-body').textContent = t.dataset.confirmBody || (permanent
      ? 'This cannot be undone. Related records and shared media are checked first; files still used elsewhere are kept. An audit entry is preserved.'
      : 'The item will be removed from the public website, navigation and sitemap. You can restore it from the Recycle Bin.');
    const typeBox = $('.confirm-type', confirmModal);
    const input = $('#confirm-input');
    const ok = $('#confirm-ok');
    typeBox.hidden = !permanent;
    input.value = '';
    ok.textContent = t.dataset.confirmOk || (permanent ? 'Delete permanently' : 'Move to Recycle Bin');
    ok.disabled = permanent;
    confirmAction = ok.textContent;
    openModal('modal-confirm');
    if (permanent) input.focus();
  });
  if (confirmModal) {
    $('#confirm-input').addEventListener('input', (e) => { $('#confirm-ok').disabled = e.target.value.trim() !== 'DELETE'; });
    $('#confirm-ok').addEventListener('click', () => { closeModal(confirmModal); toast(demoMsg(confirmAction)); });
  }

  /* ---------- Demo actions ---------- */
  document.addEventListener('click', (e) => {
    const d = e.target.closest('[data-demo]');
    if (!d) return;
    e.preventDefault();
    toast(demoMsg(d.dataset.demo));
  });

  /* ---------- Publish validation (real client-side check; server validates in Phase 2) ---------- */
  document.addEventListener('click', (e) => {
    const p = e.target.closest('[data-validate-publish]');
    if (!p) return;
    e.preventDefault();
    const form = p.closest('form') || $('form.editor-form');
    if (!form) return;
    let firstBad = null;
    $$('[required]', form).forEach(el => {
      const bad = !String(el.value || '').trim();
      el.classList.toggle('is-invalid', bad);
      if (bad && !firstBad) firstBad = el;
    });
    if (firstBad) {
      firstBad.focus();
      firstBad.scrollIntoView({ block: 'center', behavior: 'smooth' });
      toast('Fill in the required fields before publishing.', 'error');
      return;
    }
    toast(demoMsg('Publish changes'));
  });
  document.addEventListener('input', (e) => { if (e.target.classList.contains('is-invalid') && e.target.value.trim()) e.target.classList.remove('is-invalid'); });

  /* ---------- Tabs ---------- */
  $$('[data-tabs]').forEach(tabs => {
    const btns = $$('[data-tab]', tabs);
    btns.forEach(b => b.addEventListener('click', () => {
      btns.forEach(x => { x.classList.toggle('is-active', x === b); x.setAttribute('aria-selected', String(x === b)); });
      const scope = tabs.dataset.tabs ? document.getElementById(tabs.dataset.tabs) : document;
      $$('.tab-panel', scope).forEach(p => p.classList.toggle('is-active', p.id === b.dataset.tab));
      if (tabs.dataset.hash !== undefined) history.replaceState(null, '', '#' + b.dataset.tab);
    }));
    if (tabs.dataset.hash !== undefined && location.hash) {
      const b = btns.find(x => '#' + x.dataset.tab === location.hash);
      if (b) b.click();
    }
  });

  /* ---------- Table search, filter, sort, select ---------- */
  const applyFilters = (table) => {
    const q = (($(`[data-filter-table="${table.id}"]`) || {}).value || '').toLowerCase().trim();
    const cols = $$(`[data-filter-target="${table.id}"]`).filter(s => s.value);
    let shown = 0;
    $$('tbody tr:not(.empty-row)', table).forEach(tr => {
      let ok = !q || tr.textContent.toLowerCase().includes(q);
      cols.forEach(s => {
        const cell = tr.querySelector(`[data-col="${s.dataset.filterCol}"]`);
        if (cell && (cell.dataset.value || cell.textContent).toLowerCase().trim() !== s.value) ok = false;
      });
      tr.hidden = !ok;
      if (ok) shown++;
    });
    let empty = $('tbody .empty-row', table);
    if (!shown) {
      if (!empty) {
        empty = document.createElement('tr');
        empty.className = 'empty-row';
        empty.innerHTML = `<td colspan="${$$('thead th', table).length}">No items match your search.</td>`;
        $('tbody', table).appendChild(empty);
      }
      empty.hidden = false;
    } else if (empty) empty.hidden = true;
  };
  $$('[data-filter-table]').forEach(i => i.addEventListener('input', () => applyFilters(document.getElementById(i.dataset.filterTable))));
  $$('[data-filter-target]').forEach(s => s.addEventListener('change', () => applyFilters(document.getElementById(s.dataset.filterTarget))));

  $$('th.sortable').forEach(th => th.addEventListener('click', () => {
    const table = th.closest('table');
    const idx = Array.from(th.parentNode.children).indexOf(th);
    const dir = th.classList.contains('sort-asc') ? -1 : 1;
    $$('th', table).forEach(x => x.classList.remove('sort-asc', 'sort-desc'));
    th.classList.add(dir === 1 ? 'sort-asc' : 'sort-desc');
    const rows = $$('tbody tr:not(.empty-row)', table);
    const val = (tr) => { const c = tr.children[idx]; return (c.dataset.sort || c.textContent).trim().toLowerCase(); };
    rows.sort((a, b) => val(a).localeCompare(val(b), undefined, { numeric: true }) * dir);
    rows.forEach(r => $('tbody', table).appendChild(r));
  }));

  $$('table[data-selectable]').forEach(table => {
    const all = $('thead .check', table);
    const bar = $(`[data-bulk-for="${table.id}"]`);
    const update = () => {
      const n = $$('tbody .check:checked', table).length;
      if (bar) { bar.hidden = n === 0; $('[data-bulk-count]', bar).textContent = n; }
      if (all) { const total = $$('tbody .check', table).length; all.checked = n > 0 && n === total; all.indeterminate = n > 0 && n < total; }
    };
    if (all) all.addEventListener('change', () => { $$('tbody tr:not([hidden]) .check', table).forEach(c => { c.checked = all.checked; }); update(); });
    table.addEventListener('change', (e) => { if (e.target.matches('tbody .check')) update(); });
  });

  /* ---------- Drag to reorder (table rows, repeater rows, gallery) ---------- */
  const sortable = (container, itemSel, onDrop) => {
    let dragged = null;
    container.addEventListener('dragstart', (e) => {
      const it = e.target.closest(itemSel);
      if (!it || !container.contains(it)) return;
      dragged = it; it.classList.add('is-dragging');
      e.dataTransfer.effectAllowed = 'move';
      try { e.dataTransfer.setData('text/plain', ''); } catch (_) { /* noop */ }
    });
    container.addEventListener('dragover', (e) => {
      if (!dragged) return;
      e.preventDefault();
      const over = e.target.closest(itemSel);
      if (!over || over === dragged || over.parentNode !== dragged.parentNode) return;
      const r = over.getBoundingClientRect();
      const after = (r.width > r.height * 2) ? e.clientY > r.top + r.height / 2 : e.clientX > r.left + r.width / 2;
      over.parentNode.insertBefore(dragged, after ? over.nextSibling : over);
    });
    container.addEventListener('dragend', () => { if (dragged) { dragged.classList.remove('is-dragging'); dragged = null; if (onDrop) onDrop(); } });
  };
  $$('table[data-reorder] tbody').forEach(tb => {
    $$('tr', tb).forEach(tr => { tr.draggable = true; });
    sortable(tb, 'tr', () => {
      $$('tr', tb).forEach((tr, i) => { const c = tr.querySelector('[data-col="order"]'); if (c) c.textContent = i + 1; });
      toast(demoMsg('Reorder'));
    });
  });
  $$('.rep-rows').forEach(r => sortable(r, '.rep-row'));
  $$('.gallery-field').forEach(g => sortable(g, 'figure'));

  /* ---------- Repeaters ---------- */
  document.addEventListener('click', (e) => {
    const add = e.target.closest('[data-rep-add]');
    if (add) {
      const rep = document.getElementById(add.dataset.repAdd);
      const tpl = $('template', rep);
      const row = tpl.content.firstElementChild.cloneNode(true);
      $('.rep-rows', rep).appendChild(row);
      const f = $('input', row); if (f) f.focus();
      return;
    }
    const rm = e.target.closest('[data-rep-remove]');
    if (rm) { const row = rm.closest('.rep-row, figure'); if (row) row.remove(); }
  });

  /* ---------- Character counters, slugs, SERP preview ---------- */
  $$('[data-counter-for]').forEach(c => {
    const el = document.getElementById(c.dataset.counterFor);
    const max = +c.dataset.max;
    const upd = () => { const n = el.value.length; c.textContent = `${n} / ${max}`; c.classList.toggle('is-over', n > max); };
    el.addEventListener('input', upd); upd();
  });
  const slugify = (s) => s.toLowerCase().normalize('NFKD').replace(/[̀-ͯ]/g, '').replace(/&/g, ' and ').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '').slice(0, 80);
  const nameInput = $('[data-slug-source]');
  const slugInput = $('[data-slug]');
  if (nameInput && slugInput) {
    let touched = slugInput.value !== '';
    slugInput.addEventListener('input', () => { touched = true; slugInput.value = slugify(slugInput.value); });
    nameInput.addEventListener('input', () => { if (!touched) { slugInput.value = slugify(nameInput.value); slugInput.dispatchEvent(new Event('change')); } });
  }
  const serp = $('.serp');
  if (serp) {
    const t = $('#f-seo_title'), d = $('#f-meta_description');
    const pre = serp.querySelector('.serp-url').textContent.replace(/[^/]*$/, '');
    const upd = () => {
      if (t) serp.querySelector('.serp-title').textContent = t.value || 'Page title';
      if (d) serp.querySelector('.serp-desc').textContent = d.value || 'Meta description';
      if (slugInput) serp.querySelector('.serp-url').textContent = pre + slugInput.value;
    };
    [t, d, slugInput].forEach(x => x && x.addEventListener('input', upd));
    if (slugInput) slugInput.addEventListener('change', upd);
  }

  /* ---------- Section nav highlight ---------- */
  const secLinks = $$('.section-nav a');
  if (secLinks.length && 'IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(en => { if (en.isIntersecting) secLinks.forEach(a => a.classList.toggle('is-active', a.getAttribute('href') === '#' + en.target.id)); });
    }, { rootMargin: '-30% 0px -60% 0px' });
    secLinks.forEach(a => { const s = $(a.getAttribute('href')); if (s) io.observe(s); });
  }

  /* ---------- Rich text editor ---------- */
  $$('.rte').forEach(rte => {
    const ed = $('.rte-body', rte);
    rte.addEventListener('mousedown', (e) => { if (e.target.closest('.rte-toolbar button')) e.preventDefault(); });
    $$('.rte-toolbar [data-cmd]', rte).forEach(ctl => {
      const run = () => {
        ed.focus();
        const cmd = ctl.dataset.cmd;
        let arg = ctl.dataset.arg || (ctl.tagName === 'SELECT' ? ctl.value : null);
        if (cmd === 'createLink') {
          arg = prompt('Link URL (https://…)');
          if (!arg || !/^(https?:\/\/|\/|mailto:)/i.test(arg)) { if (arg) toast('Use a full https:// link or a site path starting with /.', 'error'); return; }
        } else if (cmd === 'insertImage') {
          openModal('modal-media-picker'); return;
        } else if (cmd === 'insertVideo') {
          const u = prompt('YouTube or Vimeo URL');
          if (u) toast('Video embed placeholder inserted (demo).');
          if (u) document.execCommand('insertHTML', false, '<p>[Video: ' + u.replace(/[<>"]/g, '') + ']</p>');
          return;
        } else if (cmd === 'insertTable') {
          document.execCommand('insertHTML', false, '<table><tbody><tr><th>Heading</th><th>Heading</th></tr><tr><td>Cell</td><td>Cell</td></tr></tbody></table><p></p>');
          return;
        }
        document.execCommand(cmd, false, cmd === 'formatBlock' ? '<' + arg + '>' : arg);
      };
      ctl.addEventListener(ctl.tagName === 'SELECT' ? 'change' : 'click', run);
    });
  });

  /* ---------- Password show/hide ---------- */
  $$('[data-pw-toggle]').forEach(b => b.addEventListener('click', () => {
    const i = b.parentNode.querySelector('input');
    const show = i.type === 'password';
    i.type = show ? 'text' : 'password';
    b.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    b.querySelector('use').setAttribute('href', show ? '#i-eye-off' : '#i-eye');
  }));

  /* ---------- Media: view toggle, grid filter, picker selection, copy URL, dropzone ---------- */
  $$('[data-view-set]').forEach(b => b.addEventListener('click', () => {
    body.dataset.view = b.dataset.viewSet;
    $$('[data-view-set]').forEach(x => x.classList.toggle('is-active', x === b));
    localStorage.setItem('cms-media-view', b.dataset.viewSet);
  }));
  const savedView = localStorage.getItem('cms-media-view');
  if (savedView && $('[data-view-set="' + savedView + '"]')) $('[data-view-set="' + savedView + '"]').click();

  const filterGrid = (gridId) => {
    const grid = document.getElementById(gridId);
    if (!grid) return;
    const q = (($(`[data-filter-grid="${gridId}"]`) || {}).value || '').toLowerCase();
    const sels = $$(`[data-grid-filter="${gridId}"]`).filter(s => s.value);
    $$('[data-name]', grid).forEach(card => {
      let ok = !q || card.dataset.name.includes(q);
      sels.forEach(s => { if ((card.dataset[s.dataset.key] || '') !== s.value) ok = false; });
      card.hidden = !ok;
    });
  };
  $$('[data-filter-grid]').forEach(i => i.addEventListener('input', () => filterGrid(i.dataset.filterGrid)));
  $$('[data-grid-filter]').forEach(s => s.addEventListener('change', () => filterGrid(s.dataset.gridFilter)));
  document.addEventListener('click', (e) => {
    const p = e.target.closest('[data-pick]');
    if (p) p.classList.toggle('is-selected');
    const c = e.target.closest('[data-copy]');
    if (c) {
      const text = new URL(c.dataset.copy, location.origin).href;
      (navigator.clipboard ? navigator.clipboard.writeText(text) : Promise.reject()).then(
        () => toast('File URL copied to clipboard.', 'ok'),
        () => toast(text)
      );
    }
  });
  $$('.dropzone').forEach(z => {
    ['dragenter', 'dragover'].forEach(ev => z.addEventListener(ev, (e) => { e.preventDefault(); z.classList.add('is-over'); }));
    ['dragleave', 'drop'].forEach(ev => z.addEventListener(ev, (e) => { e.preventDefault(); z.classList.remove('is-over'); }));
    z.addEventListener('drop', (e) => {
      const n = e.dataTransfer && e.dataTransfer.files ? e.dataTransfer.files.length : 0;
      toast(demoMsg(`Upload ${n} file${n === 1 ? '' : 's'}`));
    });
    const input = $('input[type=file]', z);
    if (input) input.addEventListener('change', () => { toast(demoMsg(`Upload ${input.files.length} file(s)`)); input.value = ''; });
  });

  /* ---------- Preview device switch ---------- */
  $$('[data-device]').forEach(b => {
    if (b.tagName !== 'BUTTON') return;
    b.addEventListener('click', () => {
      const stage = $('.preview-stage');
      stage.dataset.device = b.dataset.device;
      $$('button[data-device]').forEach(x => x.classList.toggle('is-active', x === b));
    });
  });

  /* ---------- Settings / generic forms: block real submission in Phase 1 ---------- */
  $$('form[data-demo-form]').forEach(f => f.addEventListener('submit', (e) => { e.preventDefault(); toast(demoMsg(f.dataset.demoForm)); }));

  /* ---------- Unsaved changes guard on editors ---------- */
  const editorForm = $('form.editor-form');
  if (editorForm) {
    let dirty = false;
    editorForm.addEventListener('input', () => { dirty = true; });
    $$('.rte-body', editorForm).forEach(r => r.addEventListener('input', () => { dirty = true; }));
    window.addEventListener('beforeunload', (e) => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
    editorForm.addEventListener('submit', (e) => { e.preventDefault(); });
  }
})();

/* Permissions role switcher */
(() => {
  const sel = document.getElementById('perm-role');
  if (!sel) return;
  sel.addEventListener('change', () => document.querySelectorAll('.perm-panel').forEach(p => { p.hidden = p.dataset.role !== sel.value; }));
})();

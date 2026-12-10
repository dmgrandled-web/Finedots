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
  window.cmsOpenModal = openModal;
  window.cmsCloseModal = (id) => { const m = document.getElementById(id); if (m) closeModal(m); };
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

  /* ---------- Server actions (shared POST form) ---------- */
  const actionForm = $('#action-form');
  const csrf = () => ($('#csrf-meta') || {}).content || '';
  const postAction = (fields) => {
    if (!actionForm) return;
    $$('input[data-dyn]', actionForm).forEach(i => i.remove());
    Object.entries(fields).forEach(([k, v]) => {
      (Array.isArray(v) ? v : [v]).forEach(val => {
        const i = document.createElement('input');
        i.type = 'hidden'; i.dataset.dyn = '1';
        i.name = Array.isArray(v) ? k + '[]' : k;
        i.value = String(val);
        actionForm.appendChild(i);
      });
    });
    const ed = $('form.editor-form'); if (ed) ed.dataset.submitting = '1';
    actionForm.submit();
  };
  const selectedIds = (type) => {
    const bar = $(`[data-bulk-type="${type}"]`);
    const table = bar ? document.getElementById(bar.closest('[data-bulk-for]').dataset.bulkFor) : null;
    return table ? $$('tbody .check:checked', table).map(c => c.closest('tr').dataset.id).filter(Boolean) : [];
  };
  const runTrigger = (t) => {
    if (t.dataset.post) { postAction(JSON.parse(t.dataset.post)); return; }
    if (t.dataset.userDo) { const f = $('#user-form'); f.elements.do.value = t.dataset.userDo; f.elements.id.value = t.dataset.id; f.submit(); return; }
    if (t.dataset.comment) { const f = $('#comment-form'); f.elements.do.value = t.dataset.comment; f.elements.id.value = t.dataset.id; f.submit(); return; }
    if (t.dataset.formPost) {
      // Generic: fill a hidden form on the page (do, id and any data-field-* values) and submit it.
      const f = document.getElementById(t.dataset.formPost);
      if (!f) return;
      Object.entries(t.dataset).forEach(([k, v]) => {
        if (k === 'do' || k === 'id' || k.startsWith('field')) {
          const name = k.startsWith('field') ? k.slice(5).replace(/^./, (c) => c.toLowerCase()) : k;
          let i = f.elements[name];
          if (!i) { i = document.createElement('input'); i.type = 'hidden'; i.name = name; f.appendChild(i); }
          i.value = v;
        }
      });
      f.submit();
      return;
    }
    if (t.dataset.mediaDelete) { const f = $('#media-delete-form'); f.elements.id.value = t.dataset.mediaDelete; f.submit(); return; }
    if (t.dataset.bulk) { postAction({ do: 'bulk', bulk: t.dataset.bulk, type: t.dataset.bulkType, ids: selectedIds(t.dataset.bulkType) }); return; }
    if (t.form) {
      if (t.name) { const h = document.createElement('input'); h.type = 'hidden'; h.name = t.name; h.value = t.value; t.form.appendChild(h); }
      syncRte(t.form);
      t.form.dataset.submitting = '1';
      t.form.submit();
    }
  };

  /* ---------- Confirm dialogs ---------- */
  const confirmModal = $('#modal-confirm');
  let pending = null;
  document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-confirm]');
    if (!t || !confirmModal) return;
    e.preventDefault();
    e.stopPropagation();
    const permanent = t.dataset.confirm === 'permanent';
    $('#confirm-title').textContent = t.dataset.confirmTitle || (permanent ? 'Permanently delete this item?' : 'Move to Recycle Bin?');
    $('#confirm-body').textContent = t.dataset.confirmBody || (permanent
      ? 'This cannot be undone. The item and its version history are removed, the old URL returns “410 Gone”, and its media files stay in the Media Library. An audit entry is kept.'
      : 'The item will be removed from the public website. You can restore it from the Recycle Bin; restored items stay unpublished until you publish them again.');
    const input = $('#confirm-input');
    const ok = $('#confirm-ok');
    $('.confirm-type', confirmModal).hidden = !permanent;
    input.value = '';
    ok.textContent = t.dataset.confirmOk || (permanent ? 'Delete permanently' : 'Move to Recycle Bin');
    ok.disabled = permanent;
    pending = t;
    openModal('modal-confirm');
    if (permanent) input.focus();
  }, true);
  if (confirmModal) {
    $('#confirm-input').addEventListener('input', (e) => { $('#confirm-ok').disabled = e.target.value.trim() !== 'DELETE'; });
    $('#confirm-ok').addEventListener('click', () => {
      const t = pending; pending = null;
      closeModal(confirmModal);
      if (!t) return;
      if (t.dataset.bulk && !selectedIds(t.dataset.bulkType).length) { toast('Select at least one item.', 'error'); return; }
      if (t.dataset.confirm === 'permanent') {
        if (t.dataset.post) postAction(Object.assign(JSON.parse(t.dataset.post), { confirm: 'DELETE' }));
        else if (t.dataset.bulk) postAction({ do: 'bulk', bulk: t.dataset.bulk, type: t.dataset.bulkType, ids: selectedIds(t.dataset.bulkType), confirm: 'DELETE' });
        return;
      }
      runTrigger(t);
    });
  }
  document.addEventListener('click', (e) => {
    const t = e.target.closest('[data-post], [data-bulk], [data-comment], [data-user-do], [data-form-post]');
    if (!t || t.dataset.confirm) return;
    e.preventDefault();
    if (t.dataset.bulk && !selectedIds(t.dataset.bulkType).length) { toast('Select at least one item.', 'error'); return; }
    runTrigger(t);
  });

  /* ---------- Editor forms: copy rich text, validate before publish ---------- */
  function syncRte(form) {
    $$('.rte', form).forEach(rte => {
      const store = rte.nextElementSibling;
      if (store && store.matches('[data-rte-store]')) store.value = $('.rte-body', rte).innerHTML;
    });
  }
  document.addEventListener('submit', (e) => {
    const form = e.target;
    syncRte(form);
    const sub = e.submitter;
    if (sub && sub.hasAttribute('data-validate-publish')) {
      let firstBad = null;
      $$('[required]', form).forEach(el => {
        const bad = !String(el.value || '').trim();
        el.classList.toggle('is-invalid', bad);
        if (bad && !firstBad) firstBad = el;
      });
      if (firstBad) {
        e.preventDefault();
        firstBad.focus();
        firstBad.scrollIntoView({ block: 'center', behavior: 'smooth' });
        toast('Fill in the required fields before publishing.', 'error');
        return;
      }
    }
    form.dataset.submitting = '1';
  });
  document.addEventListener('input', (e) => { if (e.target.classList && e.target.classList.contains('is-invalid') && String(e.target.value || '').trim()) e.target.classList.remove('is-invalid'); });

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
      const table = tb.closest('table');
      $$('tr', tb).forEach((tr, i) => { const c = tr.querySelector('[data-col="order"]'); if (c) c.textContent = i + 1; });
      const fd = new FormData();
      fd.append('_csrf', csrf()); fd.append('do', 'reorder'); fd.append('type', table.dataset.reorder);
      $$('tr[data-id]', tb).forEach(tr => fd.append('ids[]', tr.dataset.id));
      fetch(table.dataset.action, { method: 'POST', body: fd, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
        .then(r => r.json()).then(j => toast(j.ok ? 'Order saved.' : (j.error || 'Could not save the order.'), j.ok ? 'ok' : 'error'))
        .catch(() => toast('Could not save the order. Reload and try again.', 'error'));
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
    const t = $('#f-seo-title'), d = $('#f-meta-description');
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
          const sel = window.getSelection();
          const range = sel.rangeCount ? sel.getRangeAt(0) : null;
          openPicker(false, (items) => {
            const it = items[0];
            if (!it || !it.image) { if (it) toast('Choose an image file.', 'error'); return; }
            ed.focus();
            if (range) { sel.removeAllRanges(); sel.addRange(range); }
            const img = document.createElement('img'); img.src = it.url; img.alt = it.alt || '';
            document.execCommand('insertHTML', false, img.outerHTML);
          });
          return;
        } else if (cmd === 'insertVideo') {
          const u = prompt('YouTube or Vimeo URL');
          if (!u) return;
          const emb = videoEmbed(u);
          if (!emb) { toast('Only YouTube and Vimeo links can be embedded.', 'error'); return; }
          document.execCommand('insertHTML', false, '<iframe src="' + emb + '" width="560" height="315" allowfullscreen></iframe><p></p>');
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

  /* ---------- Uploads ---------- */
  const uploadFile = (file, category) => {
    const fd = new FormData();
    fd.append('_csrf', csrf()); fd.append('file', file); fd.append('category', category || 'General');
    return fetch(body.dataset.uploadUrl, { method: 'POST', body: fd, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      .then(r => r.json().catch(() => ({ ok: false, error: 'Upload failed (' + r.status + ').' })))
      .catch(() => ({ ok: false, error: 'Upload failed. Check your connection.' }));
  };
  $$('.dropzone[data-upload-zone]').forEach(z => {
    const input = $('input[type=file]', z);
    const cat = () => (($('[data-upload-category]') || {}).value || 'General');
    const send = (files) => {
      if (!files || !files.length) return;
      z.classList.add('uploading');
      let ok = 0; const errs = [];
      Array.from(files).reduce((p, f) => p.then(() => uploadFile(f, cat()).then(j => { if (j.ok) ok++; else errs.push(f.name + ': ' + (j.error || 'failed')); })), Promise.resolve())
        .then(() => {
          z.classList.remove('uploading');
          errs.forEach(m => toast(m, 'error'));
          if (ok) { toast(ok + ' file' + (ok === 1 ? '' : 's') + ' uploaded.', 'ok'); setTimeout(() => location.reload(), 700); }
        });
    };
    ['dragenter', 'dragover'].forEach(ev => z.addEventListener(ev, (e) => { e.preventDefault(); z.classList.add('is-over'); }));
    ['dragleave', 'drop'].forEach(ev => z.addEventListener(ev, (e) => { e.preventDefault(); z.classList.remove('is-over'); }));
    z.addEventListener('drop', (e) => send(e.dataTransfer ? e.dataTransfer.files : null));
    if (input) input.addEventListener('change', () => { send(input.files); input.value = ''; });
  });

  /* ---------- Media picker ---------- */
  const picker = $('#modal-media-picker');
  let pickerDone = null, pickerMulti = false, pickerLoaded = false;
  const loadPicker = () => {
    const grid = $('#picker-grid');
    if (pickerLoaded || !grid) return;
    fetch(grid.dataset.src, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      .then(r => r.json()).then(j => {
        pickerLoaded = true;
        grid.textContent = '';
        if (!j.items || !j.items.length) { grid.innerHTML = '<p class="muted small">The Media Library is empty. Upload a file first.</p>'; return; }
        j.items.forEach(it => {
          const b = document.createElement('button');
          b.type = 'button'; b.className = 'media-tile'; b.dataset.pick = '';
          b.dataset.name = ((it.title || '') + ' ' + it.path).toLowerCase();
          b.dataset.item = JSON.stringify(it);
          if (it.image) { const img = document.createElement('img'); img.src = it.url; img.alt = ''; img.loading = 'lazy'; b.appendChild(img); }
          else { const s = document.createElement('span'); s.className = 'media-tile-icon'; s.textContent = (it.path.split('.').pop() || '').toUpperCase(); b.appendChild(s); }
          const cap = document.createElement('span'); cap.className = 'media-tile-name'; cap.textContent = it.title || it.path.split('/').pop();
          b.appendChild(cap);
          grid.appendChild(b);
        });
      }).catch(() => { grid.innerHTML = '<p class="muted small">Could not load the Media Library.</p>'; });
  };
  const openPicker = (multi, done) => {
    if (!picker) return;
    pickerMulti = multi; pickerDone = done;
    $$('#picker-grid .is-selected').forEach(x => x.classList.remove('is-selected'));
    loadPicker();
    openModal('modal-media-picker');
  };
  const markDirty = () => { const f = $('form.editor-form'); if (f) f.dispatchEvent(new Event('input', { bubbles: true })); };
  const setMediaField = (wrap, it) => {
    $('[data-media-input]', wrap).value = it ? it.path : '';
    const pv = $('[data-media-preview]', wrap);
    pv.textContent = '';
    if (it && it.image) { const img = document.createElement('img'); img.src = it.url; img.alt = ''; pv.appendChild(img); }
    else pv.innerHTML = '<svg class="i" aria-hidden="true"><use href="#i-' + (it ? 'file-text' : 'image') + '"/></svg>';
    $('[data-media-path]', wrap).textContent = it ? (/^https?:/.test(it.path) ? it.path : '/' + it.path.replace(/^\//, '')) : 'No file selected';
    markDirty();
  };
  const addGalleryItem = (gal, it) => {
    const fig = document.createElement('figure'); fig.draggable = true;
    const img = document.createElement('img'); img.src = it.url; img.alt = ''; img.loading = 'lazy';
    const h = document.createElement('input'); h.type = 'hidden'; h.name = gal.dataset.gallery + '[]'; h.value = it.path;
    const rm = document.createElement('button'); rm.type = 'button'; rm.className = 'gallery-remove'; rm.dataset.repRemove = ''; rm.setAttribute('aria-label', 'Remove image');
    rm.innerHTML = '<svg class="i" aria-hidden="true"><use href="#i-x"/></svg>';
    fig.append(img, h, rm);
    gal.insertBefore(fig, $('[data-gallery-add]', gal));
    markDirty();
  };
  // Shared with page scripts (the blog editor uses the same picker, upload and media fields).
  window.cmsMedia = { pick: (multi, done) => openPicker(multi, done), upload: (file, category) => uploadFile(file, category), setField: (wrap, it) => setMediaField(wrap, it), reload: () => { pickerLoaded = false; } };
  const videoEmbed = (u) => {
    let m = u.match(/(?:youtube\.com\/(?:watch\?v=|embed\/|shorts\/)|youtu\.be\/)([\w-]{11})/);
    if (m) return 'https://www.youtube.com/embed/' + m[1];
    m = u.match(/vimeo\.com\/(?:video\/)?(\d+)/);
    return m ? 'https://player.vimeo.com/video/' + m[1] : '';
  };
  document.addEventListener('click', (e) => {
    const p = e.target.closest('[data-pick]');
    if (p) {
      if (!pickerMulti) $$('[data-pick].is-selected', p.parentNode).forEach(x => { if (x !== p) x.classList.remove('is-selected'); });
      p.classList.toggle('is-selected');
      return;
    }
    const ins = e.target.closest('[data-picker-insert]');
    if (ins && picker) {
      const items = $$('#picker-grid .is-selected').map(x => JSON.parse(x.dataset.item));
      if (!items.length) { toast('Select a file first.', 'error'); return; }
      closeModal(picker);
      if (pickerDone) pickerDone(items);
      return;
    }
    const c = e.target.closest('[data-copy]');
    if (c) {
      const text = new URL(c.dataset.copy, location.origin).href;
      (navigator.clipboard ? navigator.clipboard.writeText(text) : Promise.reject()).then(
        () => toast('File URL copied to clipboard.', 'ok'),
        () => toast(text)
      );
      return;
    }
    const pick = e.target.closest('[data-media-pick]');
    if (pick) { const w = pick.closest('[data-media-field]'); openPicker(false, (items) => setMediaField(w, items[0])); return; }
    const clr = e.target.closest('[data-media-clear]');
    if (clr) { setMediaField(clr.closest('[data-media-field]'), null); return; }
    const ga = e.target.closest('[data-gallery-add]');
    if (ga) {
      const gal = ga.closest('[data-gallery]');
      openPicker(true, (items) => items.forEach(it => { if (it.image) addGalleryItem(gal, it); else toast((it.title || it.path) + ' is not an image.', 'error'); }));
    }
  });
  document.addEventListener('change', (e) => {
    const inp = e.target.closest('[data-media-upload]');
    if (!inp || !inp.files.length) return;
    const w = inp.closest('[data-media-field]');
    w.classList.add('uploading');
    uploadFile(inp.files[0], inp.dataset.category).then(j => {
      w.classList.remove('uploading');
      inp.value = '';
      if (j.ok) { setMediaField(w, j); pickerLoaded = false; toast('Uploaded to the Media Library.', 'ok'); }
      else toast(j.error || 'Upload failed.', 'error');
    });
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

  /* ---------- Unsaved changes guard on editors ---------- */
  const editorForm = $('form.editor-form');
  if (editorForm) {
    let dirty = false;
    editorForm.addEventListener('input', () => { dirty = true; });
    editorForm.addEventListener('change', () => { dirty = true; });
    $$('.rte-body', editorForm).forEach(r => r.addEventListener('input', () => { dirty = true; }));
    window.addEventListener('beforeunload', (e) => {
      if (dirty && !editorForm.dataset.submitting) { e.preventDefault(); e.returnValue = ''; }
    });
  }

  /* ---------- Auto-submit controls and file name labels (no inline handlers: CSP) ---------- */
  document.addEventListener('change', (e) => {
    const t = e.target;
    if (t.matches && t.matches('[data-autosubmit]') && t.form) { t.form.submit(); return; }
    if (t.matches && t.matches('[data-file-label]')) {
      const s = t.closest('label') && t.closest('label').querySelector('strong');
      if (s) s.textContent = t.files.length ? 'Selected: ' + t.files[0].name + ' (uploaded when you save)' : 'Choose a file to upload';
    }
  });

  /* ---------- Analytics line chart: crosshair and tooltip ---------- */
  $$('[data-line-chart]').forEach((wrap) => {
    const svg = $('svg', wrap);
    const tip = $('.chart-tip', wrap);
    const cross = $('.crosshair', wrap);
    if (!svg || !tip || !cross) return;
    $$('.hit > title', svg).forEach((t) => t.remove());
    const hide = () => { tip.hidden = true; cross.setAttribute('visibility', 'hidden'); };
    $$('.hit', svg).forEach((r) => {
      r.addEventListener('mouseenter', () => {
        const [label, users, sessions] = (r.dataset.tip || '').split('|');
        tip.textContent = '';
        const b = document.createElement('strong');
        b.textContent = label;
        tip.appendChild(b);
        [['lg-users', 'Active users', users], ['lg-sessions', 'Sessions', sessions]].forEach(([c, l, v]) => {
          const d = document.createElement('span');
          d.className = 'lg ' + c;
          d.textContent = l + ': ' + v;
          tip.appendChild(d);
        });
        cross.setAttribute('x1', r.dataset.x);
        cross.setAttribute('x2', r.dataset.x);
        cross.setAttribute('visibility', 'visible');
        tip.hidden = false;
        const sr = svg.getBoundingClientRect();
        const wr = wrap.getBoundingClientRect();
        const px = sr.left - wr.left + parseFloat(r.dataset.x) * (sr.width / svg.viewBox.baseVal.width);
        tip.style.left = Math.max(0, Math.min(px + 12, wrap.clientWidth - tip.offsetWidth)) + 'px';
        tip.style.top = (sr.top - wr.top + 8) + 'px';
      });
    });
    svg.addEventListener('mouseleave', hide);
  });

  /* ---------- Auto-hide success messages ---------- */
  $$('.flash.alert-ok').forEach(f => setTimeout(() => { f.style.transition = 'opacity .4s'; f.style.opacity = '0'; setTimeout(() => f.remove(), 450); }, 6000));
})();

/* Permissions role switcher */
(() => {
  const sel = document.getElementById('perm-role');
  if (!sel) return;
  sel.addEventListener('change', () => document.querySelectorAll('.perm-panel').forEach(p => { p.hidden = p.dataset.role !== sel.value; }));
})();

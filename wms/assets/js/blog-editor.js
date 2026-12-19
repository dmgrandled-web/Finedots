/* FineDots CMS — blog editor (Create Blog / Edit Blog), also the Review content editor of
   website testimonials. Loaded only on blogs/edit.php and reviews/edit.php.
   Dependency-free. Everything it produces is sanitised again on the server. */
(() => {
  'use strict';
  const anyEditor = document.querySelector('form [data-bte]');
  const form = document.querySelector('form.blog-form') || (anyEditor && anyEditor.closest('form'));
  if (!form) return;
  // Blog-only features (autosave, preview, tags, authors, SEO) run only in the blog form.
  const isBlog = form.classList.contains('blog-form');
  const $ = (s, r = document) => r.querySelector(s);
  const $$ = (s, r = document) => Array.from(r.querySelectorAll(s));
  const toast = (m, t) => (window.cmsToast ? window.cmsToast(m, t) : alert(m));
  const media = () => window.cmsMedia || null;
  const api = form.dataset.api;
  const csrf = () => (form.querySelector('input[name="_csrf"]') || {}).value || '';
  const idInput = $('[data-blog-id]', form);
  const wrap = $('[data-bte]', form);
  const ed = $('.bte-body', form);
  const store = $('[data-rte-store]', form);
  const readonly = form.hasAttribute('data-readonly') || !!(wrap && wrap.hasAttribute('data-readonly'));
  const uploadFolder = (wrap && wrap.dataset.uploadFolder) || 'Blogs';
  const esc = (s) => String(s).replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

  const post = (data) => {
    const fd = data instanceof FormData ? data : new FormData();
    if (!(data instanceof FormData)) Object.entries(data).forEach(([k, v]) => fd.append(k, v));
    if (!fd.has('_csrf')) fd.append('_csrf', csrf());
    return fetch(api, { method: 'POST', body: fd, headers: { Accept: 'application/json' }, credentials: 'same-origin' })
      .then((r) => r.json().catch(() => ({ ok: false, error: 'The server answered unexpectedly (' + r.status + ').' })))
      .catch(() => ({ ok: false, error: 'No connection. Your changes are still in this page.' }));
  };

  /* ------------------------------------------------------------ Selection -- */
  let savedRange = null;
  const inEditor = (node) => node && (node === ed || ed.contains(node));
  const saveSel = () => {
    const s = window.getSelection();
    if (s.rangeCount && inEditor(s.getRangeAt(0).commonAncestorContainer)) savedRange = s.getRangeAt(0).cloneRange();
  };
  const restoreSel = () => {
    ed.focus();
    if (!savedRange) {
      const r = document.createRange(); r.selectNodeContents(ed); r.collapse(false); savedRange = r;
    }
    const s = window.getSelection(); s.removeAllRanges(); s.addRange(savedRange);
  };
  document.addEventListener('selectionchange', () => { if (document.activeElement === ed) { saveSel(); updateContext(); } });
  const exec = (cmd, arg = null) => { restoreSel(); document.execCommand(cmd, false, arg); changed(); saveSel(); };
  const insertHTML = (html) => { restoreSel(); document.execCommand('insertHTML', false, html); changed(); saveSel(); };
  const currentBlock = () => {
    let n = savedRange ? savedRange.startContainer : null;
    while (n && n !== ed) {
      if (n.nodeType === 1 && /^(P|H2|H3|H4|BLOCKQUOTE|DIV|LI|TD|TH|FIGURE)$/.test(n.tagName)) return n;
      n = n.parentNode;
    }
    return null;
  };
  const closest = (sel) => {
    const n = savedRange ? savedRange.startContainer : null;
    const el = n && (n.nodeType === 1 ? n : n.parentElement);
    const hit = el && el.closest(sel);
    return hit && inEditor(hit) ? hit : null;
  };

  /* --------------------------------------------------------------- Toolbar -- */
  if (!readonly && ed) {
    try { document.execCommand('defaultParagraphSeparator', false, 'p'); } catch (_) { /* older browsers */ }
    wrap.addEventListener('mousedown', (e) => {
      if (e.target.closest('.bte-toolbar button, .bte-context button, .swatch')) e.preventDefault();
    });
    const blockSel = $('select[data-bcmd="block"]', wrap);
    blockSel.addEventListener('change', () => { exec('formatBlock', '<' + blockSel.value + '>'); });
    $$('.bte-toolbar [data-bcmd], .bte-context [data-bcmd]', wrap).forEach((b) => {
      if (b.tagName === 'SELECT') return;
      b.addEventListener('click', () => run(b.dataset.bcmd, b));
    });
    $('select[data-bcmd="img-width"]', wrap).addEventListener('change', (e) => {
      const fig = selectedFigure; if (!fig) return;
      fig.style.width = e.target.value ? e.target.value + '%' : '';
      if (!fig.getAttribute('style')) fig.removeAttribute('style');
      changed(); positionContext();
    });
  }

  const run = (cmd, btn) => {
    switch (cmd) {
      case 'bold': case 'italic': case 'underline': case 'justifyLeft': case 'justifyCenter': case 'justifyRight': case 'justifyFull':
      case 'undo': case 'redo':
        exec(cmd); break;
      case 'insertUnorderedList': case 'insertOrderedList':
        exec(cmd); unwrapLists(); break;
      case 'strike':
        restoreSel(); document.execCommand('styleWithCSS', false, false); document.execCommand('strikeThrough'); changed(); break;
      case 'quote': {
        const b = currentBlock();
        exec('formatBlock', b && b.tagName === 'BLOCKQUOTE' ? '<p>' : '<blockquote>'); break;
      }
      case 'hr': insertHTML('<hr><p><br></p>'); break;
      case 'indent': case 'outdent': indent(cmd === 'indent'); break;
      case 'clear':
        restoreSel(); document.execCommand('removeFormat'); document.execCommand('unlink');
        { let b = currentBlock(); if (b && /^(H2|H3|H4|BLOCKQUOTE)$/.test(b.tagName)) { document.execCommand('formatBlock', false, '<p>'); saveSel(); b = currentBlock(); } // formatBlock replaces the element
          if (b) { b.style.marginLeft = ''; b.style.textAlign = ''; if (!b.getAttribute('style')) b.removeAttribute('style'); } }
        changed(); break;
      case 'color-menu': {
        const menu = btn.nextElementSibling; menu.hidden = !menu.hidden;
        // Close on an outside click. btn.contains: a click on the button's letter is a click on the button.
        // A menu already closed by a swatch drops its listener, so it can always be opened again.
        if (!menu.hidden) setTimeout(() => document.addEventListener('click', function close(e) { if (menu.hidden || (!menu.contains(e.target) && !btn.contains(e.target))) { menu.hidden = true; document.removeEventListener('click', close); } }), 0);
        break;
      }
      case 'link': openLink(); break;
      case 'unlink': { const a = closest('a'); if (a) { const r = document.createRange(); r.selectNodeContents(a); savedRange = r; } exec('unlink'); break; }
      case 'image': pickImages(); break;
      case 'table': window.cmsOpenModal('modal-table'); break;
      case 'video': $('[data-video-url]').value = ''; window.cmsOpenModal('modal-video'); break;
      case 'cta': window.cmsOpenModal('modal-cta'); break;
      case 'fullscreen': {
        const on = !wrap.classList.contains('is-fullscreen');
        wrap.classList.toggle('is-fullscreen', on); document.body.classList.toggle('bte-fs', on);
        btn.setAttribute('aria-pressed', String(on)); ed.focus(); break;
      }
      case 'img-left': case 'img-center': case 'img-right': case 'img-full': alignFigure(cmd.slice(4)); break;
      case 'img-alt': {
        const img = selectedFigure && selectedFigure.querySelector('img'); if (!img) return;
        const alt = prompt('Alternative text (describe the image):', img.getAttribute('alt') || '');
        if (alt !== null) { img.setAttribute('alt', alt.trim()); changed(); }
        break;
      }
      case 'img-caption': {
        if (!selectedFigure) return;
        let cap = selectedFigure.querySelector('figcaption');
        if (cap) cap.remove(); else { cap = document.createElement('figcaption'); cap.textContent = 'Caption'; selectedFigure.appendChild(cap); selectRange(cap); }
        changed(); positionContext(); break;
      }
      case 'img-remove': if (selectedFigure) { selectedFigure.remove(); selectFigure(null); changed(); } break;
      case 'row-add': case 'row-del': case 'col-add': case 'col-del': case 'table-del': tableOp(cmd); break;
    }
  };
  // Chrome puts a new list inside the paragraph it came from (<p><ul>…</ul></p>), which is not valid
  // HTML and saves as empty paragraphs around the list: lift such lists out of the paragraph.
  const unwrapLists = () => {
    let moved = false;
    $$('p > ul, p > ol', ed).forEach((l) => {
      const p = l.parentElement;
      if (!p || !p.parentNode) return;
      while (p.firstChild) { const n = p.firstChild; if (n.nodeType === 3 && !n.textContent.trim()) n.remove(); else p.before(n); }
      p.remove(); moved = true;
    });
    if (moved) { saveSel(); changed(); }
  };
  const selectRange = (node) => { const r = document.createRange(); r.selectNodeContents(node); const s = getSelection(); s.removeAllRanges(); s.addRange(r); savedRange = r.cloneRange(); };

  /* Text colour */
  $$('[data-color]', wrap).forEach((sw) => sw.addEventListener('click', () => {
    restoreSel();
    document.execCommand('styleWithCSS', false, true);
    if (sw.dataset.color) document.execCommand('foreColor', false, sw.dataset.color);
    else document.execCommand('removeFormat');
    document.execCommand('styleWithCSS', false, false);
    sw.closest('.bte-pop-menu').hidden = true; changed();
  }));
  const custom = $('[data-color-custom]', wrap);
  if (custom) custom.addEventListener('change', () => { restoreSel(); document.execCommand('styleWithCSS', false, true); document.execCommand('foreColor', false, custom.value); document.execCommand('styleWithCSS', false, false); custom.closest('.bte-pop-menu').hidden = true; changed(); });

  /* Text highlight (only where the editor shows the highlight menu) */
  const unHilite = () => {
    // Remove background colours from the elements inside (or around) the selection.
    const r = savedRange; if (!r) return;
    const c = r.commonAncestorContainer;
    const box = c.nodeType === 1 ? c : c.parentElement;
    const els = $$('[style*="background"]', box).filter((el) => r.intersectsNode(el));
    for (let up = box; up && up !== ed; up = up.parentElement) if (up.style && up.style.backgroundColor) els.push(up);
    els.forEach((el) => { el.style.backgroundColor = ''; if (!el.getAttribute('style')) el.removeAttribute('style'); });
  };
  const hilite = (color, menu) => {
    restoreSel();
    if (color) {
      document.execCommand('styleWithCSS', false, true);
      if (!document.execCommand('hiliteColor', false, color)) document.execCommand('backColor', false, color);
      document.execCommand('styleWithCSS', false, false);
    } else unHilite();
    if (menu) menu.hidden = true;
    changed();
  };
  $$('[data-hilite]', wrap).forEach((sw) => sw.addEventListener('click', () => hilite(sw.dataset.hilite, sw.closest('.bte-pop-menu'))));
  const hcustom = $('[data-hilite-custom]', wrap);
  if (hcustom) hcustom.addEventListener('change', () => hilite(hcustom.value, hcustom.closest('.bte-pop-menu')));

  /* Indentation: nest list items inside lists, otherwise indent the paragraph in 2em steps. */
  const indent = (more) => {
    restoreSel();
    if (closest('li')) { document.execCommand(more ? 'indent' : 'outdent'); changed(); return; }
    const b = currentBlock(); if (!b || b.tagName === 'TD' || b.tagName === 'TH') return;
    const cur = parseInt(b.style.marginLeft, 10) || 0;
    const next = Math.max(0, Math.min(16, cur + (more ? 2 : -2)));
    b.style.marginLeft = next ? next + 'em' : '';
    if (!b.getAttribute('style')) b.removeAttribute('style');
    changed();
  };

  /* ------------------------------------------------------------------ Links -- */
  let linkTarget = null;
  const openLink = () => {
    saveSel();
    linkTarget = closest('a');
    const text = linkTarget ? linkTarget.textContent : (savedRange ? savedRange.toString() : '');
    $('[data-link-url]').value = linkTarget ? linkTarget.getAttribute('href') || '' : '';
    $('[data-link-text]').value = text;
    $('[data-link-blank]').checked = linkTarget ? linkTarget.target === '_blank' : false;
    $('[data-link-remove]').hidden = !linkTarget;
    window.cmsOpenModal('modal-link');
    setTimeout(() => $('[data-link-url]').focus(), 30);
  };
  const okUrl = (u) => /^(https?:\/\/[^\s<>"]+|\/[^\s<>"]*|mailto:[^\s<>"]+|tel:[+\d\s-]+)$/i.test(u);
  const linkApply = $('[data-link-apply]');
  if (linkApply) linkApply.addEventListener('click', () => {
    let url = $('[data-link-url]').value.trim();
    if (/^www\./i.test(url)) url = 'https://' + url;
    const text = $('[data-link-text]').value.trim();
    const blank = $('[data-link-blank]').checked;
    if (!okUrl(url)) { toast('Enter a full https:// link, a site path starting with /, or mailto:.', 'error'); return; }
    window.cmsCloseModal('modal-link');
    if (linkTarget) {
      linkTarget.setAttribute('href', url);
      if (text) linkTarget.textContent = text;
      if (blank) { linkTarget.target = '_blank'; linkTarget.rel = 'noopener noreferrer'; } else { linkTarget.removeAttribute('target'); linkTarget.removeAttribute('rel'); }
      changed(); return;
    }
    const attrs = 'href="' + esc(url) + '"' + (blank ? ' target="_blank" rel="noopener noreferrer"' : '');
    if (savedRange && !savedRange.collapsed && (!text || text === savedRange.toString())) {
      restoreSel(); document.execCommand('createLink', false, url);
      const a = closest('a') || (getSelection().anchorNode && getSelection().anchorNode.parentElement.closest('a'));
      if (a && blank) { a.target = '_blank'; a.rel = 'noopener noreferrer'; }
      changed();
    } else insertHTML('<a ' + attrs + '>' + esc(text || url) + '</a>&nbsp;');
  });
  const linkRemove = $('[data-link-remove]');
  if (linkRemove) linkRemove.addEventListener('click', () => {
    window.cmsCloseModal('modal-link');
    if (linkTarget) { const t = document.createTextNode(linkTarget.textContent); linkTarget.replaceWith(t); changed(); }
  });

  /* ----------------------------------------------------------------- Images -- */
  const figureHTML = (it) => {
    const w = it.width ? ' width="' + (+it.width) + '"' : '', h = it.height ? ' height="' + (+it.height) + '"' : '';
    return '<figure class="fd-figure fd-align-center"><img src="' + esc(it.url) + '" alt="' + esc(it.alt || '') + '"' + w + h + '></figure><p><br></p>';
  };
  const pickImages = () => {
    saveSel();
    if (!media()) return;
    media().pick(true, (items) => {
      const imgs = items.filter((it) => it.image);
      if (imgs.length < items.length) toast('Only images can be inserted into the article.', 'error');
      if (imgs.length) insertHTML(imgs.map(figureHTML).join(''));
    });
  };
  const uploadImages = (files) => {
    if (!media()) return;
    const list = Array.from(files || []).filter((f) => /^image\//.test(f.type));
    if (!list.length) return;
    saveSel();
    wrap.classList.add('uploading');
    let html = '';
    list.reduce((p, f) => p.then(() => media().upload(f, uploadFolder).then((j) => {
      if (j.ok) html += figureHTML({ url: j.url, alt: '', width: j.width, height: j.height });
      else toast(f.name + ': ' + (j.error || 'upload failed'), 'error');
    })), Promise.resolve()).then(() => {
      wrap.classList.remove('uploading');
      if (html) { insertHTML(html); media().reload(); toast('Image uploaded to the Media Library and inserted.', 'ok'); }
    });
  };
  const up = $('[data-bte-upload]', wrap);
  if (up) up.addEventListener('change', () => { uploadImages(up.files); up.value = ''; });

  /* Image selection, alignment, width and caption */
  let selectedFigure = null;
  const imgTools = $('[data-img-tools]', wrap);
  const tableTools = $('[data-table-tools]', wrap);
  const selectFigure = (fig) => {
    $$('figure.is-selected', ed).forEach((f) => f.classList.remove('is-selected'));
    selectedFigure = fig;
    if (!imgTools) return;
    imgTools.hidden = !fig;
    if (fig) {
      fig.classList.add('is-selected');
      const pct = parseInt(fig.style.width, 10);
      $('select[data-bcmd="img-width"]', imgTools).value = [25, 33, 50, 75, 100].includes(pct) ? String(pct) : '';
      positionContext();
    }
  };
  const positionContext = () => {
    const box = wrap.getBoundingClientRect();
    [[imgTools, selectedFigure], [tableTools, currentTable]].forEach(([tools, el]) => {
      if (!tools || tools.hidden || !el) return;
      const r = el.getBoundingClientRect();
      tools.style.top = Math.max(44, r.top - box.top - tools.offsetHeight - 6) + 'px';
      tools.style.left = Math.max(6, Math.min(r.left - box.left, box.width - tools.offsetWidth - 6)) + 'px';
    });
  };
  if (ed) {
    ed.addEventListener('click', (e) => {
      const img = e.target.closest('img');
      if (img && inEditor(img)) {
        let fig = img.closest('figure');
        if (!fig || !inEditor(fig)) { // plain image (e.g. pasted): wrap it so it can be aligned and captioned
          fig = document.createElement('figure'); fig.className = 'fd-figure fd-align-center';
          img.replaceWith(fig); fig.appendChild(img); changed();
        }
        selectFigure(fig);
        return;
      }
      if (!e.target.closest('figcaption')) selectFigure(null);
    });
    ed.addEventListener('keydown', (e) => {
      if (selectedFigure && (e.key === 'Delete' || e.key === 'Backspace') && !e.target.closest('figcaption') && document.activeElement === ed && getSelection().isCollapsed && !closest('figcaption')) {
        const sel = getSelection();
        if (sel.anchorNode && selectedFigure.contains(sel.anchorNode)) { e.preventDefault(); selectedFigure.remove(); selectFigure(null); changed(); }
      }
    });
  }
  window.addEventListener('scroll', positionContext, { passive: true });
  window.addEventListener('resize', positionContext);
  const alignFigure = (where) => {
    if (!selectedFigure) return;
    ['left', 'center', 'right', 'full'].forEach((a) => selectedFigure.classList.remove('fd-align-' + a));
    selectedFigure.classList.add('fd-figure', 'fd-align-' + where);
    if (where === 'full') selectedFigure.style.width = '';
    if ((where === 'left' || where === 'right') && !selectedFigure.style.width) selectedFigure.style.width = '50%';
    if (!selectedFigure.getAttribute('style')) selectedFigure.removeAttribute('style');
    selectFigure(selectedFigure); changed();
  };

  /* ----------------------------------------------------------------- Tables -- */
  let currentTable = null;
  const updateContext = () => {
    const cell = closest('td, th');
    currentTable = cell ? cell.closest('table') : null;
    if (tableTools) { tableTools.hidden = !currentTable; positionContext(); }
    const b = currentBlock();
    const sel = $('select[data-bcmd="block"]', wrap);
    if (sel && b) sel.value = /^H[234]$/.test(b.tagName) ? b.tagName.toLowerCase() : 'p';
  };
  const tableOp = (op) => {
    const cell = closest('td, th'); if (!cell) return;
    const row = cell.parentElement, table = cell.closest('table');
    const idx = Array.from(row.children).indexOf(cell);
    const rows = $$('tr', table);
    if (op === 'row-add') { const n = row.cloneNode(true); $$('th, td', n).forEach((c) => { const td = document.createElement('td'); td.innerHTML = '<br>'; c.replaceWith(td); }); row.after(n); }
    if (op === 'row-del') { if (rows.length > 1) row.remove(); else table.remove(); }
    if (op === 'col-add') rows.forEach((r) => { const ref = r.children[idx]; const c = document.createElement(ref && ref.tagName === 'TH' ? 'th' : 'td'); c.innerHTML = '<br>'; if (ref) ref.after(c); else r.appendChild(c); });
    if (op === 'col-del') { if (row.children.length > 1) rows.forEach((r) => { if (r.children[idx]) r.children[idx].remove(); }); else table.remove(); }
    if (op === 'table-del') table.remove();
    changed(); updateContext();
  };
  const tableInsert = $('[data-table-insert]');
  if (tableInsert) tableInsert.addEventListener('click', () => {
    const r = Math.max(1, Math.min(30, +$('[data-table-rows]').value || 3));
    const c = Math.max(1, Math.min(8, +$('[data-table-cols]').value || 3));
    const head = $('[data-table-head]').checked;
    let h = '<table class="fd-table"><tbody>';
    for (let i = 0; i < r; i++) {
      h += '<tr>';
      for (let j = 0; j < c; j++) h += (head && i === 0) ? '<th>Heading ' + (j + 1) + '</th>' : '<td><br></td>';
      h += '</tr>';
    }
    window.cmsCloseModal('modal-table');
    insertHTML(h + '</tbody></table><p><br></p>');
  });

  /* ------------------------------------------------------------ Video, CTA -- */
  const videoInsert = $('[data-video-insert]');
  if (videoInsert) videoInsert.addEventListener('click', () => {
    const u = $('[data-video-url]').value.trim();
    let m = u.match(/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/|live\/)|youtu\.be\/)([\w-]{11})/);
    let src = m ? 'https://www.youtube-nocookie.com/embed/' + m[1] : '';
    if (!src) { m = u.match(/vimeo\.com\/(?:video\/)?(\d{5,12})/); if (m) src = 'https://player.vimeo.com/video/' + m[1]; }
    if (!src) { toast('Paste a YouTube video link (youtube.com/watch?v=… or youtu.be/…).', 'error'); return; }
    window.cmsCloseModal('modal-video');
    insertHTML('<div class="fd-embed"><iframe src="' + src + '" width="560" height="315" title="Video" loading="lazy" allowfullscreen></iframe></div><p><br></p>');
  });
  const ctaInsert = $('[data-cta-insert]');
  if (ctaInsert) ctaInsert.addEventListener('click', () => {
    const label = $('[data-cta-label]').value.trim();
    const href = $('[data-cta-href]').value.trim();
    if (!label || !okUrl(href)) { toast('Enter the button text and a link (/contact or https://…).', 'error'); return; }
    window.cmsCloseModal('modal-cta');
    insertHTML('<p class="fd-cta-wrap"><a class="fd-cta" href="' + esc(href) + '">' + esc(label) + '</a></p><p><br></p>');
    // At the end of a line the browser merges the button into that paragraph: give it its own again.
    $$('a.fd-cta', ed).forEach((a) => {
      const own = a.parentElement;
      if (own && own.matches('p.fd-cta-wrap') && own.children.length === 1 && own.textContent.trim() === a.textContent.trim()) return;
      const blk = a.closest('p, h2, h3, h4, li, blockquote');
      const w = document.createElement('p'); w.className = 'fd-cta-wrap';
      if (blk && inEditor(blk) && blk !== ed) blk.after(w); else a.before(w);
      w.appendChild(a);
      if (blk && !blk.textContent.trim() && !blk.querySelector('img, br, iframe')) blk.remove();
      changed();
    });
  });

  /* ---------------------------------------------------------- Paste & drop -- */
  const KEEP = { P: [], BR: [], H2: [], H3: [], H4: [], STRONG: [], B: [], EM: [], I: [], U: [], S: [], UL: [], OL: [], LI: [], BLOCKQUOTE: [], A: ['href'], IMG: ['src', 'alt'], TABLE: [], THEAD: [], TBODY: [], TR: [], TH: ['colspan', 'rowspan'], TD: ['colspan', 'rowspan'], HR: [], SUB: [], SUP: [], FIGURE: [], FIGCAPTION: [] };
  const RENAME = { H1: 'H2', H5: 'H4', H6: 'H4', STRIKE: 'S', DEL: 'S', DIV: 'P', SECTION: 'P', ARTICLE: 'P', PRE: 'P' };
  const cleanPasted = (html) => {
    const doc = new DOMParser().parseFromString(html, 'text/html');
    $$('script, style, meta, link, title, xml, iframe, object, embed, form, input, button, select, textarea, svg, noscript, template', doc).forEach((n) => n.remove());
    const walk = (node) => {
      Array.from(node.childNodes).forEach((ch) => {
        if (ch.nodeType === 8) { ch.remove(); return; }
        if (ch.nodeType !== 1) return;
        walk(ch);
        let tag = ch.tagName;
        // Google Docs wraps everything in <b style="font-weight:normal">; Word uses spans with mso styles.
        const st = (ch.getAttribute('style') || '').toLowerCase();
        if (tag === 'B' && /(^|;)\s*font-weight:\s*(normal|400)/.test(st)) tag = 'SPAN';
        if (tag === 'SPAN') {
          const bold = /font-weight:\s*(bold|[6-9]00)/.test(st), ital = /font-style:\s*italic/.test(st), und = /text-decoration[^;]*underline/.test(st);
          let inner = ch;
          const frag = document.createDocumentFragment();
          while (inner.firstChild) frag.appendChild(inner.firstChild);
          let out = frag;
          [[bold, 'strong'], [ital, 'em'], [und, 'u']].forEach(([on, t]) => { if (on) { const w = doc.createElement(t); w.appendChild(out); out = w; } });
          ch.replaceWith(out);
          return;
        }
        if (RENAME[tag]) {
          const n = doc.createElement(RENAME[tag]);
          while (ch.firstChild) n.appendChild(ch.firstChild);
          ch.replaceWith(n); ch = n; tag = n.tagName;
        }
        if (!KEEP[tag]) { const frag = document.createDocumentFragment(); while (ch.firstChild) frag.appendChild(ch.firstChild); ch.replaceWith(frag); return; }
        const align = /text-align:\s*(center|right|justify)/.exec(st);
        Array.from(ch.attributes).forEach((a) => { if (!KEEP[tag].includes(a.name.toLowerCase())) ch.removeAttribute(a.name); });
        if (align && /^(P|H2|H3|H4|LI)$/.test(tag)) ch.style.textAlign = align[1];
        if (tag === 'A' && !okUrl(ch.getAttribute('href') || '')) { const frag = document.createDocumentFragment(); while (ch.firstChild) frag.appendChild(ch.firstChild); ch.replaceWith(frag); return; }
        if (tag === 'IMG' && !/^(https:\/\/|\/)/i.test(ch.getAttribute('src') || '')) { ch.remove(); return; }
        if (/^(P|H2|H3|H4|LI)$/.test(tag) && !ch.textContent.trim() && !ch.querySelector('img,br')) ch.remove();
      });
    };
    walk(doc.body);
    // A <p> directly inside <li> (Word, Docs) is just text.
    $$('li > p', doc.body).forEach((p) => { const frag = document.createDocumentFragment(); while (p.firstChild) frag.appendChild(p.firstChild); p.replaceWith(frag); });
    // When the paste has paragraphs, loose text between them becomes a paragraph of its own.
    const BLOCK = /^(P|H2|H3|H4|UL|OL|BLOCKQUOTE|TABLE|HR|FIGURE)$/;
    if (Array.from(doc.body.children).some((c) => BLOCK.test(c.tagName))) {
      let run = null;
      Array.from(doc.body.childNodes).forEach((n) => {
        if (n.nodeType === 1 && BLOCK.test(n.tagName)) { run = null; return; }
        if (n.nodeType === 3 && !n.textContent.trim()) { if (!run) n.remove(); else run.appendChild(n); return; }
        if (!run) { run = doc.createElement('p'); n.before(run); }
        run.appendChild(n);
      });
    }
    return doc.body.innerHTML.replace(/(&nbsp;| ){2,}/g, ' ');
  };
  const textToHTML = (t) => {
    const blocks = t.replace(/\r\n?/g, '\n').split(/\n{2,}/).map((b) => b.trim()).filter(Boolean);
    return blocks.map((b) => {
      const lines = b.split('\n');
      if (lines.every((l) => /^\s*[-*•]\s+/.test(l))) return '<ul>' + lines.map((l) => '<li>' + esc(l.replace(/^\s*[-*•]\s+/, '')) + '</li>').join('') + '</ul>';
      if (lines.every((l) => /^\s*\d+[.)]\s+/.test(l))) return '<ol>' + lines.map((l) => '<li>' + esc(l.replace(/^\s*\d+[.)]\s+/, '')) + '</li>').join('') + '</ol>';
      const h = /^(#{1,4})\s+(.*)$/.exec(b);
      if (h && lines.length === 1) { const lvl = Math.min(4, Math.max(2, h[1].length + 1)); return '<h' + lvl + '>' + esc(h[2]) + '</h' + lvl + '>'; }
      return '<p>' + lines.map(esc).join('<br>') + '</p>';
    }).join('');
  };
  if (ed && !readonly) {
    ed.addEventListener('paste', (e) => {
      const dt = e.clipboardData; if (!dt) return;
      const files = Array.from(dt.files || []).filter((f) => /^image\//.test(f.type));
      const html = dt.getData('text/html');
      e.preventDefault();
      saveSel();
      if (files.length && !html) { uploadImages(files); return; }
      const clean = html ? cleanPasted(html) : textToHTML(dt.getData('text/plain'));
      if (clean.trim()) insertHTML(clean);
    });
    ed.addEventListener('dragover', (e) => { if (e.dataTransfer && Array.from(e.dataTransfer.types).includes('Files')) { e.preventDefault(); wrap.classList.add('is-over'); } });
    ed.addEventListener('dragleave', () => wrap.classList.remove('is-over'));
    ed.addEventListener('drop', (e) => {
      wrap.classList.remove('is-over');
      const files = e.dataTransfer && e.dataTransfer.files;
      if (files && files.length) {
        e.preventDefault();
        const r = document.caretRangeFromPoint ? document.caretRangeFromPoint(e.clientX, e.clientY) : null;
        if (r && inEditor(r.startContainer)) savedRange = r;
        uploadImages(files);
      }
    });
    ed.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); openLink(); }
    });
  }

  /* ------------------------------------------------- Word count, read time -- */
  const words = (t) => (t.trim() ? t.trim().split(/[\s ]+/u).length : 0);
  const stats = () => {
    if (!ed) return;
    const n = words(ed.innerText || '');
    const w = $('[data-bte-words]', wrap), r = $('[data-bte-read]', wrap);
    if (w) w.textContent = n.toLocaleString() + ' word' + (n === 1 ? '' : 's');
    if (r) r.textContent = Math.max(1, Math.ceil(n / 200)) + ' min read';
  };
  stats();

  /* ---------------------------------------------------- Dirty and autosave -- */
  let dirty = false, saving = false, lastSaved = null, timer = null;
  const stateEl = $('[data-save-state]');
  const dirtyEl = $('[data-bte-dirty]', wrap);
  const setState = (txt, cls) => { if (stateEl) { stateEl.textContent = txt; stateEl.className = 'save-state' + (cls ? ' is-' + cls : ''); } };
  const markDirty = () => {
    dirty = true;
    delete form.dataset.submitting; // the shared “leave page?” guard in cms.js applies again
    if (dirtyEl) dirtyEl.hidden = false;
    setState('Unsaved changes', 'dirty');
  };
  const markClean = () => {
    dirty = false;
    form.dataset.submitting = 'saved'; // nothing would be lost by leaving now
    if (dirtyEl) dirtyEl.hidden = true;
  };
  function changed() { if (store && ed) store.value = ed.innerHTML; stats(); markDirty(); }
  if (ed) ed.addEventListener('input', changed);
  form.addEventListener('input', (e) => { if (e.target !== ed && !(ed && ed.contains(e.target))) markDirty(); refreshFeatured(); seo(); });
  form.addEventListener('change', () => { markDirty(); refreshFeatured(); seo(); });

  const autosave = (force = false) => {
    if (readonly || saving || !isBlog) return Promise.resolve(false);
    if (!dirty && !force) return Promise.resolve(true);
    const title = (form.elements.title.value || '').trim();
    if (!title) { setState('Add a title to start autosaving', 'dirty'); return Promise.resolve(false); }
    if (store && ed) store.value = ed.innerHTML;
    saving = true;
    setState('Saving…', 'saving');
    const editsBefore = editCount;
    const fd = new FormData(form);
    fd.set('do', 'autosave');
    return post(fd).then((j) => {
      saving = false;
      if (!j.ok) { setState('Not saved: ' + (j.error || 'error'), 'error'); return false; }
      if (j.id && idInput.value === '0') {
        idInput.value = String(j.id);
        form.dataset.new = '0';
        const u = form.dataset.editUrl + (form.dataset.editUrl.includes('?') ? '&' : '?') + 'id=' + j.id;
        history.replaceState(null, '', u);
        const back = form.elements.back; if (back) back.value = u.replace(location.origin, '');
      }
      if (j.slug && form.elements.slug && form.elements.slug.value !== j.slug) form.elements.slug.value = j.slug;
      lastSaved = new Date();
      const t = lastSaved.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
      setState('Draft saved ' + t, 'ok');
      const ls = $('[data-last-saved]'); if (ls) ls.textContent = 'Today, ' + t + ' (autosave)';
      if (editCount === editsBefore) markClean();
      return true;
    });
  };
  let editCount = 0;
  form.addEventListener('input', () => { editCount++; });
  if (!readonly && isBlog) {
    timer = setInterval(() => { if (dirty) autosave(); }, 30000);
    document.addEventListener('visibilitychange', () => { if (document.visibilityState === 'hidden' && dirty) autosave(); });
  }
  if (!readonly) {
    document.addEventListener('keydown', (e) => {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 's') {
        e.preventDefault();
        const b = form.querySelector('button[name="do"][value="save"]'); if (b) b.click();
      }
    });
  }

  /* --------------------------------------------------------------- Preview -- */
  const pv = $('[data-blog-preview]', form);
  if (pv) pv.addEventListener('click', () => {
    const win = window.open('about:blank', '_blank');
    autosave(idInput.value === '0' || dirty).then((ok) => {
      const id = idInput.value;
      if (!ok || id === '0') { if (win) win.close(); toast('Add a title so the draft can be saved before previewing.', 'error'); return; }
      const url = form.dataset.preview + (form.dataset.preview.includes('?') ? '&' : '?') + 'id=' + id;
      if (win) win.location = url; else location.href = url;
    });
  });

  /* ---------------------------------------------------- Publish validation -- */
  form.addEventListener('submit', (e) => {
    if (store && ed) store.value = ed.innerHTML;
    const sub = e.submitter;
    if (sub && sub.hasAttribute('data-blog-publish')) {
      const empty = !ed || !(ed.innerText || '').trim() && !ed.querySelector('img, iframe, table');
      if (empty) {
        e.preventDefault(); e.stopImmediatePropagation();
        wrap.classList.add('is-invalid'); ed.focus(); ed.scrollIntoView({ block: 'center', behavior: 'smooth' });
        toast('Write the article content before publishing.', 'error');
        return;
      }
    }
    if (timer) clearInterval(timer);
  });

  /* --------------------------------------------------------- Slug checking -- */
  const slugIn = form.elements.slug, slugStatus = $('[data-slug-status]');
  let slugTimer = null;
  const checkSlug = () => {
    clearTimeout(slugTimer);
    slugTimer = setTimeout(() => {
      const s = (slugIn.value || '').trim();
      if (!s) { if (slugStatus) slugStatus.textContent = 'A slug is created automatically when you save (Tamil-only titles get a dated slug).'; return; }
      post({ do: 'check_slug', slug: s, id: idInput.value }).then((j) => {
        if (!slugStatus || !j) return;
        slugStatus.textContent = j.ok ? (j.free ? '✓ This address is available.' : '✗ ' + j.message) : '';
        slugStatus.classList.toggle('field-error', !!(j.ok && !j.free));
        slugIn.classList.toggle('is-invalid', !!(j.ok && !j.free));
      });
    }, 450);
  };
  if (slugIn && !readonly) { slugIn.addEventListener('input', checkSlug); slugIn.addEventListener('change', checkSlug); form.elements.title.addEventListener('input', checkSlug); }

  /* ---------------------------------------------------------------- Tags -- */
  const tagBox = $('[data-tag-input]', form);
  if (tagBox) {
    const hidden = $('[data-tags-value]', tagBox), chips = $('[data-tag-chips]', tagBox), typer = $('[data-tag-type]', tagBox);
    let tags = hidden.value.split(',').map((t) => t.trim()).filter(Boolean);
    const render = () => {
      chips.textContent = '';
      tags.forEach((t, i) => {
        const c = document.createElement('span'); c.className = 'tag-chip'; c.textContent = t;
        if (!readonly) {
          const x = document.createElement('button'); x.type = 'button'; x.setAttribute('aria-label', 'Remove tag ' + t); x.textContent = '×';
          x.addEventListener('click', () => { tags.splice(i, 1); sync(); });
          c.appendChild(x);
        }
        chips.appendChild(c);
      });
    };
    const sync = () => { hidden.value = tags.join(', '); render(); markDirty(); };
    const add = (raw) => {
      raw.split(',').map((t) => t.trim().slice(0, 80)).filter(Boolean).forEach((t) => { if (!tags.some((x) => x.toLowerCase() === t.toLowerCase())) tags.push(t); });
      typer.value = ''; sync();
    };
    typer.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ',') { e.preventDefault(); if (typer.value.trim()) add(typer.value); }
      else if (e.key === 'Backspace' && !typer.value && tags.length) { tags.pop(); sync(); }
    });
    typer.addEventListener('change', () => { if (typer.value.trim()) add(typer.value); });
    typer.addEventListener('blur', () => { if (typer.value.trim()) add(typer.value); });
    tagBox.addEventListener('click', (e) => { if (e.target === tagBox || e.target === chips) typer.focus(); });
    render();
  }

  /* --------------------------------------------------- Category (inline add) -- */
  const catBtn = $('[data-new-category]', form), catBox = $('[data-new-category-box]', form);
  if (catBtn && catBox) {
    catBtn.addEventListener('click', () => { catBox.hidden = !catBox.hidden; if (!catBox.hidden) $('[data-new-category-name]', catBox).focus(); });
    const saveCat = () => {
      const name = $('[data-new-category-name]', catBox).value.trim();
      if (!name) return;
      post({ do: 'add_category', name }).then((j) => {
        if (!j.ok) { toast(j.error || 'Could not add the category.', 'error'); return; }
        const sel = $('[data-category-select]', form);
        let opt = Array.from(sel.options).find((o) => o.value === String(j.id));
        if (!opt) { opt = new Option(j.name, String(j.id)); sel.add(opt); }
        sel.value = String(j.id); catBox.hidden = true; $('[data-new-category-name]', catBox).value = '';
        markDirty(); toast('Category “' + j.name + '” added.', 'ok');
      });
    };
    $('[data-new-category-save]', catBox).addEventListener('click', saveCat);
    $('[data-new-category-name]', catBox).addEventListener('keydown', (e) => { if (e.key === 'Enter') { e.preventDefault(); saveCat(); } });
  }

  /* -------------------------------------------------------------- Authors -- */
  let authors = [];
  try { authors = JSON.parse(($('#blog-authors-data') || {}).textContent || '[]'); } catch (_) { authors = []; }
  const authorSel = $('[data-author-select]', form), authorCard = $('[data-author-card]', form);
  const showAuthor = () => {
    if (!authorSel || !authorCard) return;
    const a = authors.find((x) => String(x.id) === authorSel.value);
    authorCard.hidden = !a;
    if (!a) return;
    authorCard.innerHTML = (a.image ? '<img src="' + esc(a.image) + '" alt="" width="40" height="40">' : '<span class="author-initial">' + esc(a.name.charAt(0)) + '</span>')
      + '<span><strong>' + esc(a.name) + '</strong>' + (a.designation ? '<small>' + esc(a.designation) + '</small>' : '') + '</span>';
  };
  if (authorSel) { authorSel.addEventListener('change', showAuthor); showAuthor(); }
  const authorSave = $('[data-author-save]');
  if (authorSave) authorSave.addEventListener('click', () => {
    const box = $('#modal-author');
    const name = $('#f-new-author-name', box).value.trim();
    if (!name) { $('#f-new-author-name', box).classList.add('is-invalid'); toast('Enter the author name.', 'error'); return; }
    post({ do: 'add_author', name, designation: $('#f-new-author-designation', box).value, bio: $('#f-new-author-bio', box).value, image: $('input[name="new_author_image"]', box).value }).then((j) => {
      if (!j.ok) { toast(j.error || 'Could not add the author.', 'error'); return; }
      authors.push(j.author);
      authorSel.add(new Option(j.author.name + (j.author.designation ? ' · ' + j.author.designation : ''), String(j.author.id)));
      authorSel.value = String(j.author.id); showAuthor(); markDirty();
      window.cmsCloseModal('modal-author');
      ['#f-new-author-name', '#f-new-author-designation', '#f-new-author-bio'].forEach((s) => { $(s, box).value = ''; });
      toast('Author “' + j.author.name + '” added and selected.', 'ok');
    });
  });

  /* ------------------------------------------------------- Featured image -- */
  const feat = $('[data-featured]', form);
  const dims = $('[data-featured-dims]', form);
  function refreshFeatured() {
    if (!feat) return;
    const val = $('[data-media-input]', feat).value;
    $('[data-featured-drop]', feat).classList.toggle('has-image', !!val);
    const img = $('[data-media-preview] img', feat);
    if (!dims) return;
    if (!img) { dims.textContent = ''; return; }
    const show = () => {
      const w = img.naturalWidth, h = img.naturalHeight;
      if (!w) return;
      dims.textContent = w + ' × ' + h + ' px' + (w < 1200 ? ' · smaller than the recommended 1200 px wide; it may look soft on large screens.' : '');
      dims.classList.toggle('field-error', w < 1200);
    };
    if (img.complete) show(); else img.addEventListener('load', show, { once: true });
  }
  refreshFeatured();
  if (feat && !readonly) {
    const drop = $('[data-featured-drop]', feat);
    const send = (file) => {
      if (!file || !/^image\/(jpeg|png|webp)$/.test(file.type)) { toast('Use a JPG, PNG or WebP image.', 'error'); return; }
      if (!media()) return;
      drop.classList.add('uploading');
      media().upload(file, 'Blogs').then((j) => {
        drop.classList.remove('uploading');
        if (!j.ok) { toast(j.error || 'Upload failed.', 'error'); return; }
        media().setField(feat, j); media().reload(); refreshFeatured();
        toast('Featured image uploaded.', 'ok');
      });
    };
    ['dragenter', 'dragover'].forEach((ev) => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.add('is-over'); }));
    ['dragleave', 'drop'].forEach((ev) => drop.addEventListener(ev, (e) => { e.preventDefault(); drop.classList.remove('is-over'); }));
    drop.addEventListener('drop', (e) => send(e.dataTransfer && e.dataTransfer.files[0]));
    $$('[data-featured-upload]', feat).forEach((inp) => inp.addEventListener('change', (e) => { e.stopPropagation(); send(inp.files[0]); inp.value = ''; }, true));
  }

  /* ------------------------------------------------------------------ SEO -- */
  const serp = $('[data-serp]', form);
  const fval = (n) => ((form.elements[n] || {}).value || '').trim();
  const summary = () => {
    const t = ed ? (ed.innerText || '').replace(/\s+/g, ' ').trim() : '';
    return t.length > 155 ? t.slice(0, 154).replace(/\s+\S*$/, '') + '…' : t;
  };
  function seo() {
    if (!serp) return;
    const title = fval('title');
    const seoTitle = fval('seo_title') || (title ? title + ' | FineDots Blog' : 'Blog title | FineDots Blog');
    const desc = fval('meta_description') || fval('excerpt') || summary() || 'The excerpt or the start of the article is used as the description.';
    $('[data-serp-title]', serp).textContent = seoTitle.length > 62 ? seoTitle.slice(0, 60) + '…' : seoTitle;
    $('[data-serp-desc]', serp).textContent = desc.length > 162 ? desc.slice(0, 160) + '…' : desc;
    $('[data-serp-url]', serp).textContent = ' › ' + serp.dataset.base.replace(/^finedots\.in/, '').replace(/^\//, '').replace(/\//g, ' › ') + (fval('slug') || '…');
    // Placeholders show the value used when a field is left empty.
    const ph = { seo_title: title ? title + ' | FineDots Blog' : 'Defaults to the blog title', meta_description: fval('excerpt') || 'Defaults to the excerpt', og_title: fval('seo_title') || title || 'Defaults to the SEO title', og_description: fval('meta_description') || fval('excerpt') || 'Defaults to the meta description' };
    Object.entries(ph).forEach(([k, v]) => { if (form.elements[k]) form.elements[k].placeholder = v; });
    const kw = fval('focus_keyword').toLowerCase();
    const box = $('[data-keyword-check]', form);
    if (box) {
      box.hidden = !kw;
      if (kw) {
        const checks = [
          ['in the SEO title', seoTitle.toLowerCase().includes(kw)],
          ['in the meta description', desc.toLowerCase().includes(kw)],
          ['in the URL slug', fval('slug').includes(kw.replace(/\s+/g, '-'))],
          ['in the first paragraph', ((ed && ed.querySelector('p')) ? ed.querySelector('p').innerText : '').toLowerCase().includes(kw)],
          ['in a heading', ed ? $$('h2, h3, h4', ed).some((h) => h.innerText.toLowerCase().includes(kw)) : false],
        ];
        box.innerHTML = '<span class="kw-label">Focus keyword “' + esc(kw) + '”</span>' + checks.map(([l, ok]) => '<span class="kw ' + (ok ? 'kw-ok' : 'kw-no') + '">' + (ok ? '✓' : '○') + ' ' + l + '</span>').join('');
      }
    }
  }
  seo();
  if (ed) ed.addEventListener('input', () => { clearTimeout(seo.t); seo.t = setTimeout(seo, 400); });
})();

/*
 * PlugPlay admin – vkládání obrázků.
 * Každý .pp-drop-wrap obsahuje .pp-drop (klikací/přetahovací zónu), input[type=file] a volitelně input.pp-drop-url.
 *  - data-upload="URL" na wrapu: obrázek se hned nahraje (galerie), pak se stránka obnoví.
 *  - jinak se soubor vloží do formuláře a uloží se s ním.
 * Ctrl+V kdekoli na stránce jde do naposledy aktivní zóny (myš nad ní / fokus), jinak do první.
 */
(function () {
  const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
  let active = null;
  const wraps = () => [...document.querySelectorAll('.pp-drop-wrap')];
  const target = () => (active && document.contains(active) ? active : wraps()[0]) || null;

  const status = (wrap, text, ok = true) => {
    const el = wrap.querySelector('.pp-drop-status');
    if (el) { el.textContent = text; el.className = 'pp-drop-status small mt-1 ' + (ok ? 'text-success' : 'text-danger'); }
  };
  const preview = (wrap, src) => {
    const img = wrap.querySelector('.pp-drop-preview');
    if (img) { img.src = src; img.classList.remove('d-none'); }
  };
  const named = (file) => {
    if (file.name && !/^image\.\w+$/.test(file.name)) return file;
    const ext = (file.type.split('/')[1] || 'png').replace('jpeg', 'jpg');
    return new File([file], 'vlozeny-obrazek-' + Date.now() + '.' + ext, { type: file.type });
  };

  async function upload(wrap, files, url) {
    const fd = new FormData();
    files.forEach(f => fd.append('images[]', f));
    if (url) fd.append('url', url);
    status(wrap, 'Nahrávám…');
    try {
      const res = await fetch(wrap.dataset.upload, { method: 'POST', body: fd, headers: { 'X-CSRF-TOKEN': csrf, Accept: 'application/json' } });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'Nahrání se nepovedlo.');
      status(wrap, data.message || 'Nahráno.');
      location.reload();
    } catch (e) { status(wrap, e.message, false); }
  }

  function setFiles(wrap, files) {
    files = files.map(named);
    if (wrap.dataset.upload) return upload(wrap, files);
    const input = wrap.querySelector('input[type=file]');
    const dt = new DataTransfer(); dt.items.add(files[0]); input.files = dt.files;
    preview(wrap, URL.createObjectURL(files[0]));
    const url = wrap.querySelector('.pp-drop-url'); if (url) url.value = '';
    status(wrap, 'Obrázek připraven (' + Math.max(1, Math.round(files[0].size / 1024)) + ' kB) – ulož formulář.');
  }

  function setUrl(wrap, src) {
    if (wrap.dataset.upload) return upload(wrap, [], src);
    const url = wrap.querySelector('.pp-drop-url');
    if (!url) { status(wrap, 'Sem vlož přímo obrázek, ne odkaz.', false); return; }
    url.value = src; preview(wrap, src);
    status(wrap, 'Obrázek se stáhne z adresy po uložení formuláře.');
  }

  function fromData(wrap, data) {
    const files = [...(data.files || [])].filter(f => f.type.startsWith('image/'));
    if (!files.length) [...(data.items || [])].forEach(i => { if (i.kind === 'file' && i.type.startsWith('image/')) files.push(i.getAsFile()); });
    if (files.length) { setFiles(wrap, wrap.dataset.upload ? files : files.slice(0, 1)); return true; }
    const html = data.getData && data.getData('text/html');
    const m = html && html.match(/<img[^>]+src="([^"]+)"/i);
    const text = ((data.getData && data.getData('text/plain')) || '').trim();
    const src = m ? m[1].replace(/&amp;/g, '&') : (/^https?:\/\/\S+$/i.test(text) ? text : null);
    if (src && src.startsWith('data:image/')) { fetch(src).then(r => r.blob()).then(b => setFiles(wrap, [b])); return true; }
    if (src) { setUrl(wrap, src); return true; }
    return false;
  }

  // delegated listeners – work for rows added later (steps of a guide)
  document.addEventListener('mouseover', e => { const w = e.target.closest?.('.pp-drop-wrap'); if (w) active = w; });
  document.addEventListener('focusin', e => { const w = e.target.closest?.('.pp-drop-wrap'); if (w) active = w; });
  document.addEventListener('click', e => {
    const zone = e.target.closest?.('.pp-drop'); if (!zone) return;
    zone.closest('.pp-drop-wrap').querySelector('input[type=file]').click();
  });
  document.addEventListener('keydown', e => {
    const zone = e.target.closest?.('.pp-drop');
    if (zone && (e.key === 'Enter' || e.key === ' ')) { e.preventDefault(); zone.closest('.pp-drop-wrap').querySelector('input[type=file]').click(); }
  });
  document.addEventListener('change', e => {
    if (!e.target.matches('.pp-drop-wrap input[type=file]')) return;
    const wrap = e.target.closest('.pp-drop-wrap'); const files = [...e.target.files];
    if (!files.length) return;
    if (wrap.dataset.upload) return upload(wrap, files);
    preview(wrap, URL.createObjectURL(files[0])); status(wrap, 'Obrázek připraven – ulož formulář.');
  });
  ['dragenter', 'dragover'].forEach(ev => document.addEventListener(ev, e => {
    const zone = e.target.closest?.('.pp-drop'); if (!zone) return; e.preventDefault(); zone.classList.add('border-primary');
  }));
  ['dragleave', 'drop'].forEach(ev => document.addEventListener(ev, e => { e.target.closest?.('.pp-drop')?.classList.remove('border-primary'); }));
  document.addEventListener('drop', e => {
    const zone = e.target.closest?.('.pp-drop'); if (!zone) return;
    e.preventDefault(); fromData(zone.closest('.pp-drop-wrap'), e.dataTransfer);
  });
  document.addEventListener('paste', e => {
    const wrap = target(); if (!wrap) return;
    const t = e.target;
    const typing = t.matches && t.matches('input:not([type=file]):not(.pp-drop-url), textarea, [contenteditable]');
    const hasImage = [...e.clipboardData.items].some(i => i.kind === 'file' && i.type.startsWith('image/'));
    if (typing && !hasImage) return;            // normal text paste into a field
    if (fromData(wrap, e.clipboardData)) e.preventDefault();
  });
})();

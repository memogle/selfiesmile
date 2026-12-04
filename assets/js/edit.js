// On-page edit mode: click a text or photo, change it, press "Kaydet".
(function () {
  var D = window.SS_EDIT || {};
  var F = D.fields || {};
  var bar = document.getElementById('ssBar');
  var saveBtn = document.getElementById('ssSave');
  var texts = {};   // id -> new English text
  var files = {};   // "owner|key" -> File
  var busy = false;

  document.body.classList.add('ss-editing');
  function fitBar() { document.documentElement.style.setProperty('--ss-bar-h', bar.offsetHeight + 'px'); }
  fitBar(); window.addEventListener('resize', fitBar);

  // fields the page shows but that cannot be edited here (e.g. settings) stay plain
  document.querySelectorAll('ss-ed').forEach(function (el) { if (!F[el.dataset.k]) el.replaceWith.apply(el, Array.prototype.slice.call(el.childNodes)); });

  function count() { return Object.keys(texts).length + Object.keys(files).length; }
  function refresh() {
    var n = count();
    saveBtn.disabled = n === 0 || busy;
    saveBtn.textContent = busy ? 'Kaydediliyor…' : (n ? 'Kaydet (' + n + ')' : 'Kaydet');
  }

  var toastT;
  function toast(msg, warn, ms) {
    var t = document.querySelector('.ss-toast');
    if (!t) { t = document.createElement('div'); t.setAttribute('role', 'status'); document.body.appendChild(t); }
    t.className = 'ss-toast' + (warn ? ' warn' : '');
    t.textContent = msg; t.hidden = false;
    clearTimeout(toastT); if (ms !== 0) toastT = setTimeout(function () { t.hidden = true; }, ms || 4500);
  }

  function close() { document.querySelectorAll('.ss-shade,.ss-pop').forEach(function (n) { n.remove(); }); }
  function el(tag, cls, txt) { var n = document.createElement(tag); if (cls) n.className = cls; if (txt != null) n.textContent = txt; return n; }
  function linkOf(node) { var a = node.closest('a[href]'); if (!a) return null; var h = a.getAttribute('href'); return h && h.charAt(0) !== '#' ? a : null; }

  function popup(build) {
    close();
    var shade = el('div', 'ss-shade'); shade.addEventListener('click', close);
    var pop = el('div', 'ss-pop'); pop.setAttribute('role', 'dialog'); pop.setAttribute('aria-modal', 'true');
    build(pop);
    document.body.appendChild(shade); document.body.appendChild(pop);
    return pop;
  }

  function editText(node) {
    var id = node.dataset.k, f = F[id]; if (!f) return;
    var current = id in texts ? texts[id] : f.value;
    var a = linkOf(node);
    popup(function (pop) {
      pop.appendChild(el('p', 'ss-where', f.where));
      pop.appendChild(el('h4', null, f.label));
      var ta = el('textarea'); ta.value = current; ta.id = 'ssText';
      ta.rows = f.type === 'text' ? Math.min(4, Math.max(1, Math.ceil(current.length / 45))) : Math.min(12, Math.max(4, current.split('\n').length + 1));
      pop.appendChild(ta);
      var help = f.type === 'lines' ? 'Her satır ayrı bir madde olarak görünür.' : (f.type === 'textarea' ? 'Boş bir satır yeni paragraf başlatır.' : '');
      if (/\{\w+\}/.test(current)) help += (help ? ' ' : '') + 'Süslü parantezli kelimeler ({rating} gibi) otomatik dolar, silme.';
      if (f.tr) help += (help ? ' ' : '') + 'Kaydedince Rusça ve Türkçe otomatik çevrilir.';
      if (help) pop.appendChild(el('p', 'ss-help', help));
      var row = el('div', 'ss-row');
      var ok = el('button', 'ss-ok', 'Tamam'); ok.type = 'button';
      var no = el('button', 'ss-no', 'Vazgeç'); no.type = 'button';
      row.appendChild(ok); row.appendChild(no);
      if (a) { var go = el('a', 'ss-btn ss-go', 'Bağlantıya git →'); go.href = a.href; if (a.target) go.target = a.target; row.appendChild(go); }
      pop.appendChild(row);
      no.addEventListener('click', close);
      ok.addEventListener('click', function () {
        var v = ta.value.replace(/\r\n/g, '\n');
        if (v === f.value) delete texts[id]; else texts[id] = v;
        var parts = f.type === 'lines' ? v.split(/\n/).filter(function (l) { return l.trim(); }) : (f.type === 'textarea' ? v.split(/\n\s*\n/).filter(function (l) { return l.trim(); }) : [v]);
        var spans = document.querySelectorAll('ss-ed[data-k="' + id + '"]');
        spans.forEach(function (n, i) {
          if (spans.length === 1) n.textContent = parts.join(f.type === 'lines' ? ', ' : ' ');
          else n.textContent = parts[i] || '';
          n.classList.toggle('ss-changed', id in texts);
        });
        close(); refresh();
        if (id in texts) toast('Değişiklik hazır. Bitirince yukarıdaki "Kaydet"e bas.');
      });
      ta.addEventListener('keydown', function (e) { if (e.key === 'Escape') close(); if (e.key === 'Enter' && f.type === 'text') { e.preventDefault(); ok.click(); } });
      setTimeout(function () { ta.focus(); ta.setSelectionRange(ta.value.length, ta.value.length); }, 30);
    });
  }

  function editImage(img) {
    var key = img.dataset.edImg;
    var a = linkOf(img);
    popup(function (pop) {
      pop.appendChild(el('h4', null, 'Fotoğrafı değiştir'));
      var th = el('img', 'ss-thumb'); th.src = img.currentSrc || img.src; th.alt = '';
      pop.appendChild(th);
      var row = el('div', 'ss-row');
      var lab = el('label', 'ss-btn ss-file', 'Yeni fotoğraf seç');
      var inp = el('input'); inp.type = 'file'; inp.accept = 'image/jpeg,image/png,image/webp'; inp.id = 'ssFile';
      lab.appendChild(inp);
      var no = el('button', 'ss-no', 'Vazgeç'); no.type = 'button';
      row.appendChild(lab); row.appendChild(no);
      if (a) { var go = el('a', 'ss-btn ss-go', 'Bağlantıya git →'); go.href = a.href; row.appendChild(go); }
      pop.appendChild(row);
      pop.appendChild(el('p', 'ss-help', 'JPG veya PNG. Büyük fotoğraflar otomatik küçültülür.'));
      no.addEventListener('click', close);
      inp.addEventListener('change', function () {
        var file = inp.files[0]; if (!file) return;
        files[key] = file;
        var u = URL.createObjectURL(file);
        document.querySelectorAll('[data-ed-img="' + key.replace(/"/g, '') + '"]').forEach(function (n) { n.src = u; n.removeAttribute('srcset'); n.classList.add('ss-changed'); });
        close(); refresh();
        toast('Yeni fotoğraf hazır. Bitirince yukarıdaki "Kaydet"e bas.');
      });
    });
  }

  // in a slider all photos are stacked: use the one that is showing
  function shownImg(im) {
    if (getComputedStyle(im).opacity !== '0') return im;
    var sib = Array.prototype.filter.call(im.parentNode.children, function (n) { return n.matches('[data-ed-img]') && getComputedStyle(n).opacity !== '0'; });
    return sib[0] || im;
  }

  // clicks on editable things edit instead of following links
  document.addEventListener('click', function (e) {
    if (e.target.closest('.ss-bar,.ss-pop,.ss-shade')) return;
    var t = e.target.closest('ss-ed');
    var im = !t && e.target.closest('[data-ed-img]');
    if (!im && !t) {
      // a click on a slider or card that covers an image
      var under = document.elementsFromPoint(e.clientX, e.clientY);
      for (var i = 0; i < under.length && !im; i++) if (under[i].matches && under[i].matches('[data-ed-img]') && !e.target.closest('button,a')) im = under[i];
    }
    if (!t && !im) return;
    if (im) im = shownImg(im);
    e.preventDefault(); e.stopPropagation();
    if (t) editText(t); else editImage(im);
  }, true);

  // "Change photo" tag on hover
  var tag = el('div', 'ss-imgtag', '📷 Fotoğrafı değiştir'); tag.hidden = true; document.body.appendChild(tag);
  document.addEventListener('mouseover', function (e) {
    var im = e.target.closest && e.target.closest('[data-ed-img]');
    if (!im) { tag.hidden = true; return; }
    var r = im.getBoundingClientRect();
    tag.style.left = (r.left + r.width / 2) + 'px'; tag.style.top = Math.max(r.top + 12, bar.offsetHeight + 8) + 'px'; tag.hidden = false;
  });

  saveBtn.addEventListener('click', function () {
    if (!count() || busy) return;
    var fd = new FormData();
    fd.append('csrf', D.csrf); fd.append('act', 'inline_save');
    Object.keys(texts).forEach(function (id) { var f = F[id]; fd.append('f[' + f.o + '][' + f.k + ']', texts[id]); });
    Object.keys(files).forEach(function (k) { var p = k.split('|'); fd.append('file[' + p[0] + '][' + p[1] + ']', files[k]); });
    busy = true; refresh();
    toast('Kaydediliyor, Rusça ve Türkçe çevriliyor…', false, 0);
    fetch(D.save, { method: 'POST', body: fd, credentials: 'same-origin' })
      .then(function (r) { return r.json().catch(function () { throw new Error(r.status === 400 ? 'Oturum süresi dolmuş. Sayfayı yenileyip tekrar dene.' : 'Kaydedilemedi. Tekrar giriş yapman gerekebilir.'); }); })
      .then(function (res) {
        texts = {}; files = {}; busy = false;
        if (res.warn && res.warn.length) toast(res.warn.join(' '), true, 9000); else toast('Kaydedildi.');
        setTimeout(function () { location.reload(); }, res.warn && res.warn.length ? 5000 : 1200);
      })
      .catch(function (err) { busy = false; refresh(); toast(err.message || 'Kaydedilemedi.', true, 9000); });
  });

  window.addEventListener('beforeunload', function (e) { if (count() && !busy) { e.preventDefault(); e.returnValue = ''; } });
  refresh();
})();

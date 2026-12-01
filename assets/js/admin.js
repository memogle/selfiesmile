// Warn before leaving a page with unsaved changes.
(function () {
  let dirty = false;
  document.querySelectorAll('form.card').forEach(f => {
    f.addEventListener('input', () => { dirty = true; });
    f.addEventListener('change', () => { dirty = true; });
    f.addEventListener('submit', () => { dirty = false; });
  });
  window.addEventListener('beforeunload', e => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  // Preview a chosen image before saving
  document.querySelectorAll('.upload input[type=file]').forEach(inp => {
    inp.addEventListener('change', () => {
      const f = inp.files[0]; if (!f) return;
      const box = inp.closest('.upload').querySelector('.thumb');
      const url = URL.createObjectURL(f);
      box.innerHTML = f.type.startsWith('video') ? '<video src="' + url + '" muted></video>' : '<img src="' + url + '" alt="">';
    });
  });
})();

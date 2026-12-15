document.querySelectorAll('.needs-validation').forEach(f => f.addEventListener('submit', e => {
  f.querySelectorAll('input[required]').forEach(i => { if (i.type !== 'password' && i.type !== 'file') i.value = i.value.trim(); });
  if (!f.checkValidity()) e.preventDefault();
  f.classList.add('was-validated');
}));
document.addEventListener('submit', e => { if (e.target.classList.contains('hapus') && !confirm('Hapus data ini?')) e.preventDefault(); });
const live = document.getElementById('live');
if (live) { let t; live.addEventListener('input', () => { clearTimeout(t); t = setTimeout(async () => {
  const r = await fetch(live.dataset.url + '&ajax=1&s=' + encodeURIComponent(live.value));
  document.getElementById('tbl').innerHTML = await r.text(); }, 250); }); }

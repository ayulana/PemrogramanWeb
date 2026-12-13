document.addEventListener('submit', function (e) {
  var m = e.target.getAttribute('data-confirm');
  if (m && !confirm(m)) e.preventDefault();
});
document.addEventListener('click', function (e) {
  var t = e.target.closest('[data-print]');
  if (t) window.print();
});

document.addEventListener('change', function (e) {
  var inp = e.target.closest('[data-foto]');
  if (!inp) return;
  var img = document.getElementById('foto-preview'), pesan = document.getElementById('foto-pesan');
  var kosong = 'data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7';
  pesan.textContent = ''; pesan.className = 'foto-pesan';
  var f = inp.files && inp.files[0];
  if (!f) { img.src = kosong; return; }
  function tolak(m) { pesan.textContent = m; pesan.className = 'foto-pesan salah'; inp.value = ''; img.src = kosong; }
  if (['image/jpeg', 'image/png'].indexOf(f.type) < 0) return tolak('Format harus JPG atau PNG.');
  if (f.size > 2 * 1024 * 1024) return tolak('Ukuran file maksimal 2 MB.');
  var fr = new FileReader();
  fr.onload = function () {
    var probe = new Image();
    probe.onload = function () {
      var r = probe.width / probe.height;
      if (probe.width < 225 || probe.height < 300) return tolak('Resolusi terlalu kecil (' + probe.width + 'x' + probe.height + ' px).');
      if (Math.abs(r / 0.75 - 1) > 0.15) return tolak('Proporsi foto harus mendekati 3:4 (potret). Foto Anda ' + probe.width + 'x' + probe.height + ' px.');
      img.src = fr.result; pesan.textContent = 'Foto sesuai (' + probe.width + 'x' + probe.height + ' px).'; pesan.className = 'foto-pesan benar';
    };
    probe.onerror = function () { tolak('File bukan gambar yang valid.'); };
    probe.src = fr.result;
  };
  fr.readAsDataURL(f);
});
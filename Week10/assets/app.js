// JS kecil tanpa inline-script (agar lolos Content-Security-Policy)
document.addEventListener('submit', function (e) {
  var m = e.target.getAttribute('data-confirm');
  if (m && !confirm(m)) e.preventDefault();
});
document.addEventListener('click', function (e) {
  var t = e.target.closest('[data-print]');
  if (t) window.print();
});

</main>
<footer class="text-center text-muted small py-3 no-print">LaundryCrafty &copy; <?= date('Y') ?> - Studi Kasus Pemrograman Web</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>

document.querySelectorAll('.needs-validation').forEach(f => f.addEventListener('submit', ev => {
  if (!f.checkValidity()) { ev.preventDefault(); ev.stopPropagation(); }
  f.classList.add('was-validated');
}));
</script>
<?= $extra_js ?? '' ?>
</body>
</html>
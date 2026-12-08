<?php require 'config.php'; require 'partials.php'; header_html("Beranda"); ?>
<h1>Selamat Datang di Pendaftaran Siswa Baru</h1>
<p>Aplikasi ini dibuat dengan <b>PHP Native</b> dan <b>MySQL</b>. Calon siswa dapat mendaftar lewat formulir online, sedangkan panitia (admin) dapat mengelola data pendaftar.</p>
<?php if (isset($_GET['status']) && $_GET['status'] === 'sukses'): ?>
<div class="alert alert-ok">✅ Pendaftaran berhasil! Simpan nomor pendaftaran Anda: <b>#<?= (int)($_GET['id'] ?? 0) ?></b>.
<a href="cetak.php?id=<?= (int)($_GET['id'] ?? 0) ?>&token=<?= e($_GET['token'] ?? '') ?>">Cetak bukti pendaftaran</a></div>
<?php endif; ?>
<div class="menu">
  <a class="btn btn-hijau" href="form-daftar.php">📝 Daftar Sekarang</a>
  <a class="btn" href="list-siswa.php">📋 Daftar Pendaftar (admin)</a>
</div>
<?php footer_html(); ?>

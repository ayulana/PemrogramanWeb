<?php
// Header & footer yang dipakai ulang di setiap halaman
function header_html($judul = "PPDB") { ?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($judul) ?> - Pendaftaran Siswa Baru</title>
<link rel="stylesheet" href="assets/style.css"></head><body>
<header><strong>🎓 Pendaftaran Siswa Baru</strong>
<nav><a href="index.php">Beranda</a><a href="form-daftar.php">Daftar</a>
<?php if (!empty($_SESSION['admin'])): ?>
<a href="list-siswa.php">Data Pendaftar</a><a href="logout.php">Logout (<?= e($_SESSION['admin']) ?>)</a>
<?php else: ?><a href="login.php">Login Admin</a><?php endif; ?></nav></header><main>
<?php }
function footer_html() { echo "</main></body></html>"; }

<?php
require __DIR__ . '/koneksi.php';
mulai_sesi();

if (!empty($_SESSION['username']) && isset(HALAMAN_LEVEL[$_SESSION['level'] ?? ''])) {
    header('Location: ' . HALAMAN_LEVEL[$_SESSION['level']]);
    exit;
}

$PESAN = [
    'gagal'       => ['err', 'Username atau password salah.'],
    'kosong'      => ['err', 'Username dan password wajib diisi.'],
    'belum_login' => ['err', 'Silakan login terlebih dahulu.'],
    'logout'      => ['ok',  'Anda berhasil keluar.'],
    'csrf'        => ['err', 'Sesi formulir kedaluwarsa, silakan coba lagi.'],
    'terkunci'    => ['err', 'Terlalu banyak percobaan gagal. Coba lagi dalam 5 menit.'],
];
$p = $PESAN[$_GET['pesan'] ?? ''] ?? null;
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login — PPDB SMK Nusantara</title>
<link rel="stylesheet" href="style.css">
</head>
<body class="halaman-login">
<div class="kotak login">
  <h1>🎓 PPDB SMK Nusantara</h1>
  <p class="sub">Login Multi User (Admin · Pegawai · Pengurus)</p>
  <?php if ($p): ?><div class="alert <?= $p[0] ?>"><?= h($p[1]) ?></div><?php endif; ?>
  <form action="cek_login.php" method="POST" autocomplete="off">
    <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
    <label for="username">Username</label>
    <input type="text" id="username" name="username" required autofocus>
    <label for="password">Password</label>
    <input type="password" id="password" name="password" required>
    <button type="submit">Masuk</button>
  </form>
  <p class="catatan">Contoh akun: <code>admin</code> · <code>pegawai</code> · <code>pengurus</code></p>
</div>
</body>
</html>
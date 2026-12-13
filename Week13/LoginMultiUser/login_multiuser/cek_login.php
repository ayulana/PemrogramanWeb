<?php
require __DIR__ . '/koneksi.php';
mulai_sesi();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: index.php'); exit; }
if (!csrf_valid())                        { header('Location: index.php?pesan=csrf'); exit; }

if (($_SESSION['gagal'] ?? 0) >= 5 && time() - ($_SESSION['gagal_waktu'] ?? 0) < 300) {
    header('Location: index.php?pesan=terkunci'); exit;
}

$username = trim($_POST['username'] ?? '');
$password = (string)($_POST['password'] ?? '');
if ($username === '' || $password === '') { header('Location: index.php?pesan=kosong'); exit; }

$stmt = mysqli_prepare($koneksi, "SELECT id, nama_lengkap, username, password, level FROM akun WHERE username = ? AND aktif = 1 LIMIT 1");
mysqli_stmt_bind_param($stmt, 's', $username);
mysqli_stmt_execute($stmt);
$akun = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
mysqli_stmt_close($stmt);

$hash = $akun['password'] ?? '$2y$10$usesomesillystringforsaltuQ2k8V2o0m1m4N7e3q9vZp0x6l7y1G';
if ($akun && password_verify($password, $hash) && isset(HALAMAN_LEVEL[$akun['level']])) {
    session_regenerate_id(true);
    $_SESSION = [
        'id_akun'  => (int)$akun['id'],
        'username' => $akun['username'],
        'nama'     => $akun['nama_lengkap'],
        'level'    => $akun['level'],
        'csrf'     => bin2hex(random_bytes(32)),
    ];
    header('Location: ' . HALAMAN_LEVEL[$akun['level']]);
    exit;
}

$_SESSION['gagal'] = ($_SESSION['gagal'] ?? 0) + 1;
$_SESSION['gagal_waktu'] = time();
header('Location: index.php?pesan=gagal');
exit;
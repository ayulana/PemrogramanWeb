<?php
// Memproses data dari form-daftar.php lalu menyimpan ke MySQL
require 'config.php';

if (!isset($_POST['daftar'])) { header("Location: form-daftar.php"); exit; }

$nama = trim($_POST['nama'] ?? '');
$alamat = trim($_POST['alamat'] ?? '');
$jk = $_POST['jenis_kelamin'] ?? '';
$agama = trim($_POST['agama'] ?? '');
$sekolah = trim($_POST['sekolah_asal'] ?? '');

if ($nama === '' || $alamat === '' || $sekolah === '' || !in_array($jk, ['laki-laki', 'perempuan'])) {
    header("Location: form-daftar.php?error=" . urlencode("Semua kolom wajib diisi."));
    exit;
}

// Upload dokumen (opsional) dengan validasi ekstensi & ukuran
$namaFile = null;
if (!empty($_FILES['dokumen']['name'])) {
    $ext = strtolower(pathinfo($_FILES['dokumen']['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ['pdf', 'jpg', 'jpeg', 'png']) || $_FILES['dokumen']['size'] > 2 * 1024 * 1024) {
        header("Location: form-daftar.php?error=" . urlencode("Dokumen harus PDF/JPG/PNG dan maks 2 MB."));
        exit;
    }
    $namaFile = bin2hex(random_bytes(8)) . "." . $ext;   // nama acak agar tidak bentrok
    move_uploaded_file($_FILES['dokumen']['tmp_name'], __DIR__ . "/uploads/" . $namaFile);
}

// Prepared statement -> aman dari SQL Injection
$stmt = mysqli_prepare($db, "INSERT INTO calon_siswa (nama, alamat, jenis_kelamin, agama, sekolah_asal, dokumen) VALUES (?,?,?,?,?,?)");
mysqli_stmt_bind_param($stmt, "ssssss", $nama, $alamat, $jk, $agama, $sekolah, $namaFile);

if (mysqli_stmt_execute($stmt)) {
    $id = mysqli_insert_id($db);
    $token = substr(hash('sha256', $id . $nama), 0, 10); // token sederhana untuk cetak bukti publik
    header("Location: index.php?status=sukses&id=$id&token=$token");
} else {
    header("Location: form-daftar.php?error=" . urlencode("Gagal menyimpan data."));
}

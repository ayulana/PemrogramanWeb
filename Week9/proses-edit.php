<?php
require 'config.php'; wajib_login();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header("Location: list-siswa.php"); exit; }
$stmt = mysqli_prepare($db, "UPDATE calon_siswa SET nama=?, alamat=?, jenis_kelamin=?, agama=?, sekolah_asal=? WHERE id=?");
mysqli_stmt_bind_param($stmt, "sssssi", $_POST['nama'], $_POST['alamat'], $_POST['jenis_kelamin'], $_POST['agama'], $_POST['sekolah_asal'], $_POST['id']);
mysqli_stmt_execute($stmt);
header("Location: list-siswa.php?pesan=" . urlencode("Data berhasil diubah."));

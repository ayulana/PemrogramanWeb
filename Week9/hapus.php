<?php
require 'config.php'; wajib_login();
$id = (int)($_GET['id'] ?? 0);
// hapus file dokumen dulu (jika ada)
$stmt = mysqli_prepare($db, "SELECT dokumen FROM calon_siswa WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
$row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if ($row && $row['dokumen'] && file_exists(__DIR__ . "/uploads/" . $row['dokumen'])) unlink(__DIR__ . "/uploads/" . $row['dokumen']);
$stmt = mysqli_prepare($db, "DELETE FROM calon_siswa WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
header("Location: list-siswa.php?pesan=" . urlencode("Data berhasil dihapus."));

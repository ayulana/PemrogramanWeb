<?php
// Unduh dokumen pendaftar (khusus admin)
require 'config.php'; wajib_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($db, "SELECT dokumen, nama FROM calon_siswa WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
$r = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
$path = $r ? __DIR__ . "/uploads/" . basename((string)$r['dokumen']) : '';
if (!$r || !$r['dokumen'] || !is_file($path)) die("Dokumen tidak ada.");
$ext = pathinfo($path, PATHINFO_EXTENSION);
header("Content-Type: application/octet-stream");
header('Content-Disposition: attachment; filename="dokumen-' . preg_replace('/\W+/', '-', $r['nama']) . '.' . $ext . '"');
header("Content-Length: " . filesize($path));
readfile($path);

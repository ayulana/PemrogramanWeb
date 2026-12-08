<?php
// Bukti pendaftaran. Admin: bebas. Publik: harus membawa token dari halaman sukses.
require 'config.php'; require 'partials.php';
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa WHERE id=?");
mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
$s = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$s) die("Data tidak ditemukan.");
$tokenOk = isset($_GET['token']) && hash_equals(substr(hash('sha256', $s['id'] . $s['nama']), 0, 10), $_GET['token']);
if (empty($_SESSION['admin']) && !$tokenOk) die("Akses ditolak.");
header_html("Bukti"); ?>
<h2 style="text-align:center">BUKTI PENDAFTARAN SISWA BARU</h2>
<table>
<tr><th width="30%">No. Pendaftaran</th><td>#<?= str_pad($s['id'], 4, '0', STR_PAD_LEFT) ?></td></tr>
<tr><th>Nama</th><td><?= e($s['nama']) ?></td></tr>
<tr><th>Alamat</th><td><?= e($s['alamat']) ?></td></tr>
<tr><th>Jenis Kelamin</th><td><?= e($s['jenis_kelamin']) ?></td></tr>
<tr><th>Agama</th><td><?= e($s['agama']) ?></td></tr>
<tr><th>Sekolah Asal</th><td><?= e($s['sekolah_asal']) ?></td></tr>
<tr><th>Tanggal Daftar</th><td><?= e($s['tanggal_daftar']) ?></td></tr>
</table>
<p class="no-print"><button onclick="window.print()">🖨️ Cetak</button></p>
<?php footer_html(); ?>

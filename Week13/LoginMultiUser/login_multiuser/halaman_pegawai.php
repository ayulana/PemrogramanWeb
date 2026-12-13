<?php
require __DIR__ . '/koneksi.php';
$s = wajib_level('pegawai');

$q      = trim($_GET['q'] ?? '');
$status = $_GET['status'] ?? '';
$daftarStatus = ['menunggu_pembayaran', 'terbayar', 'terverifikasi', 'ditolak', 'lulus', 'cadangan', 'tidak_lulus'];
if (!in_array($status, $daftarStatus, true)) $status = '';

$sql = "SELECT p.no_pendaftaran, p.nama, p.sekolah_asal, p.nilai_rata, p.status, j.kode
        FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id
        WHERE (p.nama LIKE ? OR p.no_pendaftaran LIKE ?) AND (? = '' OR p.status = ?)
        ORDER BY p.id DESC LIMIT 50";
$like = "%$q%";
$st = mysqli_prepare($koneksi, $sql);
mysqli_stmt_bind_param($st, 'ssss', $like, $like, $status, $status);
mysqli_stmt_execute($st);
$hasil = mysqli_stmt_get_result($st);
kepala_halaman('Halaman Pegawai', $s); ?>
<h2>Data Pendaftar</h2>
<p>Pegawai dapat melihat dan mencari data pendaftar. Pengelolaan akun hanya untuk Admin.</p>
<form method="GET" class="filter">
  <input type="text" name="q" placeholder="Cari nama / no. pendaftaran" value="<?= h($q) ?>">
  <select name="status"><option value="">Semua status</option>
  <?php foreach ($daftarStatus as $d) echo '<option value="' . h($d) . '"' . ($d === $status ? ' selected' : '') . '>' . h(ucwords(str_replace('_', ' ', $d))) . '</option>'; ?></select>
  <button type="submit">Cari</button>
</form>
<div class="wrap"><table>
<tr><th>No. Pendaftaran</th><th>Nama</th><th>Sekolah Asal</th><th>Jurusan</th><th>Nilai</th><th>Status</th></tr>
<?php $n = 0; while ($r = mysqli_fetch_assoc($hasil)): $n++; ?>
<tr><td><?= h($r['no_pendaftaran']) ?></td><td><?= h($r['nama']) ?></td><td><?= h($r['sekolah_asal']) ?></td><td><?= h($r['kode']) ?></td><td><?= h($r['nilai_rata']) ?></td><td><?= h(ucwords(str_replace('_', ' ', $r['status']))) ?></td></tr>
<?php endwhile; if (!$n) echo '<tr><td colspan="6">Tidak ada data.</td></tr>'; ?>
</table></div>
<p class="kecil-teks">Menampilkan maksimal 50 data terbaru.</p>
<?php kaki_halaman();
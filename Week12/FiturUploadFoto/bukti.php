<?php
require __DIR__ . '/includes/bootstrap.php';
$p = pendaftar_by_token($_GET['no'] ?? '', $_GET['t'] ?? '');
if (!$p || $p['status'] === 'menunggu_pembayaran') { http_response_code(404); exit('Bukti hanya tersedia setelah pembayaran.'); }
page_header('Bukti Pendaftaran'); ?>
<h2 style="text-align:center">BUKTI PENDAFTARAN PPDB <?= e(setting('tahun_ajaran')) ?><br>SMK NUSANTARA</h2>
<img class="foto-detail" alt="Pas foto <?= e($p['nama']) ?>" src="<?= e(url('foto.php?no=' . urlencode($p['no_pendaftaran']) . '&t=' . urlencode($_GET['t']))) ?>">
<table>
<tr><th width="30%">No. Pendaftaran</th><td><b><?= e($p['no_pendaftaran']) ?></b></td></tr>
<tr><th>Nama</th><td><?= e($p['nama']) ?></td></tr>
<tr><th>NIK</th><td><?= e(substr($p['nik'], 0, 6) . '******' . substr($p['nik'], -4)) ?></td></tr>
<tr><th>TTL</th><td><?= e($p['tempat_lahir'] . ', ' . $p['tgl_lahir']) ?></td></tr>
<tr><th>Sekolah Asal</th><td><?= e($p['sekolah_asal']) ?></td></tr>
<tr><th>Jurusan Pilihan</th><td><?= e($p['kode_jurusan'] . ' — ' . $p['jurusan']) ?></td></tr>
<tr><th>Gelombang</th><td><?= e($p['gelombang']) ?></td></tr>
<tr><th>Tanggal Daftar</th><td><?= e($p['created_at']) ?></td></tr>
</table>
<p class="no-print"><button data-print>🖨️ Cetak</button></p>
<?php page_footer();
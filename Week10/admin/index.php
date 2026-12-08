<?php
require __DIR__ . '/../includes/bootstrap.php';
$u = require_login();
$stat = q("SELECT status, COUNT(*) c FROM pendaftar GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$total = array_sum($stat);
$omzet = q("SELECT COALESCE(SUM(jumlah),0) s FROM pembayaran WHERE status = 'settlement'")->fetch()['s'];
$perJur = q("SELECT j.kode, j.nama, j.kuota, COUNT(p.id) jml FROM jurusan j LEFT JOIN pendaftar p ON p.jurusan_id = j.id AND p.status <> 'ditolak' GROUP BY j.id")->fetchAll();
page_header('Dashboard', true); ?>
<h2>Dashboard</h2><p>Halo, <b><?= e($u['nama']) ?></b> (<?= e($u['role']) ?>)</p>
<div class="grid">
  <div class="card"><b><?= $total ?></b>Total pendaftar</div>
  <div class="card"><b><?= (int)($stat['menunggu_pembayaran'] ?? 0) ?></b>Menunggu pembayaran</div>
  <div class="card"><b><?= (int)($stat['terbayar'] ?? 0) ?></b>Perlu verifikasi</div>
  <div class="card"><b><?= (int)($stat['terverifikasi'] ?? 0) ?></b>Terverifikasi</div>
  <?php if (in_array($u['role'], ['superadmin', 'keuangan'])): ?><div class="card"><b><?= rupiah($omzet) ?></b>Dana terkumpul</div><?php endif; ?>
</div>
<h3>Pendaftar per Jurusan</h3>
<div class="wrap"><table><tr><th>Jurusan</th><th>Kuota</th><th>Pendaftar</th><th>Rasio</th></tr>
<?php foreach ($perJur as $j): ?><tr><td><?= e($j['kode'] . ' — ' . $j['nama']) ?></td><td><?= (int)$j['kuota'] ?></td><td><?= (int)$j['jml'] ?></td><td><?= $j['kuota'] ? round($j['jml'] / $j['kuota'] * 100) : 0 ?>%</td></tr><?php endforeach; ?>
</table></div>
<p>Pengumuman hasil: <b><?= setting('pengumuman_dibuka') === '1' ? 'DIBUKA' : 'belum dibuka' ?></b></p>
<?php page_footer();

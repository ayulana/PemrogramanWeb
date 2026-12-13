<?php
require __DIR__ . '/koneksi.php';
$s = wajib_level('pengurus');

$perJurusan = mysqli_query($koneksi, "SELECT j.kode, j.nama, j.kuota, COUNT(p.id) jml, ROUND(AVG(p.nilai_rata),2) rata
    FROM jurusan j LEFT JOIN pendaftar p ON p.jurusan_id = j.id AND p.status <> 'ditolak'
    WHERE j.aktif = 1 GROUP BY j.id ORDER BY j.kode");
$perStatus  = mysqli_query($koneksi, "SELECT status, COUNT(*) c FROM pendaftar GROUP BY status ORDER BY c DESC");
$pengumuman = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT v FROM settings WHERE k = 'pengumuman_dibuka'"))['v'] ?? '0';
kepala_halaman('Halaman Pengurus', $s); ?>
<h2>Rekap PPDB untuk Pengurus</h2>
<p>Pengurus melihat ringkasan penerimaan siswa baru (hanya baca). Pengumuman hasil seleksi: <b><?= $pengumuman === '1' ? 'DIBUKA' : 'belum dibuka' ?></b>.</p>

<h3>Pendaftar per Jurusan</h3>
<div class="wrap"><table>
<tr><th>Jurusan</th><th>Kuota</th><th>Pendaftar</th><th>Keterisian</th><th>Rata-rata Nilai</th></tr>
<?php while ($j = mysqli_fetch_assoc($perJurusan)): $pct = $j['kuota'] ? round($j['jml'] / $j['kuota'] * 100) : 0; ?>
<tr><td><?= h($j['kode'] . ' — ' . $j['nama']) ?></td><td><?= (int)$j['kuota'] ?></td><td><?= (int)$j['jml'] ?></td>
<td><div class="bar"><span style="width:<?= min(100, $pct) ?>%"></span></div> <?= $pct ?>%</td><td><?= h($j['rata'] ?? '-') ?></td></tr>
<?php endwhile; ?>
</table></div>

<h3>Pendaftar per Status</h3>
<div class="wrap"><table>
<tr><th>Status</th><th>Jumlah</th></tr>
<?php $ada = false; while ($r = mysqli_fetch_assoc($perStatus)): $ada = true; ?>
<tr><td><?= h(ucwords(str_replace('_', ' ', $r['status']))) ?></td><td><?= (int)$r['c'] ?></td></tr>
<?php endwhile; if (!$ada) echo '<tr><td colspan="2">Belum ada pendaftar.</td></tr>'; ?>
</table></div>
<?php kaki_halaman();
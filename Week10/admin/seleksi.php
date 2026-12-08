<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin', 'panitia']);
$buka = setting('pengumuman_dibuka') === '1';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    if ($aksi === 'jalankan') {
        if ($buka) flash('err', 'Pengumuman sudah dibuka; tutup dulu sebelum seleksi ulang.');
        else { $h = jalankan_seleksi(); audit('seleksi', json_encode($h)); flash('ok', 'Seleksi selesai dijalankan.'); }
    } elseif ($aksi === 'pengumuman') {
        set_setting('pengumuman_dibuka', $buka ? '0' : '1');
        audit('pengumuman', $buka ? 'ditutup' : 'dibuka');
        flash('ok', $buka ? 'Pengumuman ditutup.' : 'Pengumuman dibuka untuk publik.');
    }
    redirect('admin/seleksi.php');
}
$jur = q("SELECT * FROM jurusan WHERE aktif = 1")->fetchAll();
page_header('Seleksi', true); ?>
<h2>Seleksi &amp; Pengumuman</h2>
<div class="alert alert-info">Aturan: peringkat per jurusan berdasarkan <b>nilai rata-rata</b> (seri → yang mendaftar lebih awal). Sebanyak <b>kuota</b> teratas = Lulus, <b>20% kuota</b> berikutnya = Cadangan, sisanya Tidak Lulus. Hanya pendaftar berstatus <i>Terverifikasi</i> yang ikut.</div>
<form method="POST" class="inline" data-confirm="Jalankan seleksi otomatis? Status pendaftar terverifikasi akan diperbarui."><?= csrf_field() ?><input type="hidden" name="aksi" value="jalankan"><button class="btn-hijau">▶ Jalankan Seleksi</button></form>
<form method="POST" class="inline" data-confirm="Ubah status pengumuman?"><?= csrf_field() ?><input type="hidden" name="aksi" value="pengumuman"><button class="<?= $buka ? 'btn-merah' : '' ?>"><?= $buka ? '🔒 Tutup Pengumuman' : '📢 Buka Pengumuman' ?></button></form>
<?php foreach ($jur as $j):
  $rows = q("SELECT no_pendaftaran, nama, nilai_rata, status FROM pendaftar WHERE jurusan_id = ? AND status IN ('terverifikasi','lulus','cadangan','tidak_lulus') ORDER BY nilai_rata DESC, created_at ASC, id ASC", [$j['id']])->fetchAll(); ?>
<h3><?= e($j['kode'] . ' — ' . $j['nama']) ?> <small>(kuota <?= (int)$j['kuota'] ?>, peserta <?= count($rows) ?>)</small></h3>
<div class="wrap"><table><tr><th>#</th><th>No. Daftar</th><th>Nama</th><th>Nilai</th><th>Status</th></tr>
<?php foreach ($rows as $i => $r): ?><tr><td><?= $i + 1 ?></td><td><?= e($r['no_pendaftaran']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['nilai_rata']) ?></td><td><?= status_badge($r['status']) ?></td></tr><?php endforeach; if (!$rows) echo '<tr><td colspan="5">Belum ada peserta terverifikasi.</td></tr>'; ?></table></div>
<?php endforeach; page_footer();

<?php
require __DIR__ . '/includes/bootstrap.php';
$g = gelombang_aktif();
$jurusan = q("SELECT j.*, (SELECT COUNT(*) FROM pendaftar p WHERE p.jurusan_id = j.id AND p.status <> 'ditolak') AS pendaftar FROM jurusan j WHERE aktif = 1")->fetchAll();
page_header('Beranda'); ?>
<div class="hero">
  <h1>Penerimaan Peserta Didik Baru <?= e(setting('tahun_ajaran')) ?></h1>
  <p>SMK Nusantara — daftar online, bayar secara digital, pantau status kapan saja.</p>
  <?php if ($g): ?>
    <a class="btn" href="<?= url('daftar.php') ?>">📝 Daftar Sekarang</a>
  <?php endif; ?>
  <a class="btn" href="<?= url('cek-status.php') ?>">🔎 Cek Status</a>
</div>
<?php if ($g): ?>
  <div class="alert alert-info"><b><?= e($g['nama']) ?></b> dibuka <?= e($g['tgl_mulai']) ?> s.d. <?= e($g['tgl_selesai']) ?> · Biaya pendaftaran <b><?= rupiah($g['biaya']) ?></b></div>
<?php else: ?>
  <div class="alert alert-err">Pendaftaran saat ini sedang ditutup.</div>
<?php endif; ?>
<h2>Kompetensi Keahlian</h2>
<div class="grid">
<?php foreach ($jurusan as $j): ?>
  <div class="card"><b><?= e($j['kode']) ?></b><?= e($j['nama']) ?><br><small>Kuota <?= (int)$j['kuota'] ?> · Pendaftar <?= (int)$j['pendaftar'] ?></small></div>
<?php endforeach; ?>
</div>
<h2>Alur Pendaftaran</h2>
<ol><li>Isi formulir &amp; unggah 4 dokumen.</li><li>Bayar biaya pendaftaran (payment gateway).</li><li>Panitia memverifikasi berkas.</li><li>Seleksi berdasarkan nilai rata-rata &amp; kuota.</li><li>Pengumuman hasil di halaman Cek Status.</li></ol>
<?php page_footer();

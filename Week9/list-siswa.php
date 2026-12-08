<?php
require 'config.php'; require 'partials.php'; wajib_login();
$result = mysqli_query($db, "SELECT * FROM calon_siswa ORDER BY id DESC");
header_html("Data Pendaftar"); ?>
<h2>Daftar Calon Siswa</h2>
<?php if (!empty($_GET['pesan'])): ?><div class="alert alert-ok"><?= e($_GET['pesan']) ?></div><?php endif; ?>
<table>
<tr><th>No</th><th>Nama</th><th>Alamat</th><th>JK</th><th>Agama</th><th>Sekolah Asal</th><th>Dokumen</th><th>Aksi</th></tr>
<?php $no = 1; while ($s = mysqli_fetch_assoc($result)): ?>
<tr>
  <td><?= $no++ ?></td><td><?= e($s['nama']) ?></td><td><?= e($s['alamat']) ?></td>
  <td><?= e($s['jenis_kelamin']) ?></td><td><?= e($s['agama']) ?></td><td><?= e($s['sekolah_asal']) ?></td>
  <td><?php if ($s['dokumen']): ?><a href="download.php?id=<?= $s['id'] ?>">Unduh</a><?php else: ?>-<?php endif; ?></td>
  <td>
    <a class="btn btn-abu" href="cetak.php?id=<?= $s['id'] ?>">Cetak</a>
    <a class="btn btn-hijau" href="form-edit.php?id=<?= $s['id'] ?>">Edit</a>
    <a class="btn btn-merah" href="hapus.php?id=<?= $s['id'] ?>" onclick="return confirm('Hapus data ini?')">Hapus</a>
  </td>
</tr>
<?php endwhile; ?>
</table>
<p>Total: <b><?= $no - 1 ?></b> pendaftar</p>
<?php footer_html(); ?>

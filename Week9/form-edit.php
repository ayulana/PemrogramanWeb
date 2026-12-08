<?php
require 'config.php'; require 'partials.php'; wajib_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = mysqli_prepare($db, "SELECT * FROM calon_siswa WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id); mysqli_stmt_execute($stmt);
$s = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$s) die("Data tidak ditemukan.");
header_html("Edit"); ?>
<h2>Edit Data Siswa</h2>
<form action="proses-edit.php" method="POST">
  <input type="hidden" name="id" value="<?= $s['id'] ?>">
  <label>Nama</label><input type="text" name="nama" value="<?= e($s['nama']) ?>" required>
  <label>Alamat</label><textarea name="alamat" rows="3" required><?= e($s['alamat']) ?></textarea>
  <label>Jenis Kelamin</label>
  <select name="jenis_kelamin">
    <?php foreach (['laki-laki','perempuan'] as $j): ?>
    <option value="<?= $j ?>" <?= $s['jenis_kelamin'] === $j ? 'selected' : '' ?>><?= ucfirst($j) ?></option>
    <?php endforeach; ?>
  </select>
  <label>Agama</label>
  <select name="agama">
    <?php foreach (['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a): ?>
    <option <?= $s['agama'] === $a ? 'selected' : '' ?>><?= $a ?></option>
    <?php endforeach; ?>
  </select>
  <label>Sekolah Asal</label><input type="text" name="sekolah_asal" value="<?= e($s['sekolah_asal']) ?>" required>
  <p><button>Simpan Perubahan</button> <a class="btn btn-abu" href="list-siswa.php">Batal</a></p>
</form>
<?php footer_html(); ?>

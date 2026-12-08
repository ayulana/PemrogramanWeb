<?php require 'config.php'; require 'partials.php'; header_html("Formulir"); ?>
<h2>Formulir Pendaftaran Siswa Baru</h2>
<?php if (!empty($_GET['error'])): ?><div class="alert alert-err"><?= e($_GET['error']) ?></div><?php endif; ?>
<form action="proses-pendaftaran.php" method="POST" enctype="multipart/form-data">
  <label>Nama Lengkap</label><input type="text" name="nama" required>
  <label>Alamat</label><textarea name="alamat" rows="3" required></textarea>
  <label>Jenis Kelamin</label>
  <select name="jenis_kelamin" required>
    <option value="laki-laki">Laki-laki</option><option value="perempuan">Perempuan</option>
  </select>
  <label>Agama</label>
  <select name="agama" required>
    <?php foreach (['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $a) echo "<option>$a</option>"; ?>
  </select>
  <label>Sekolah Asal</label><input type="text" name="sekolah_asal" required>
  <label>Dokumen (PDF/JPG/PNG, maks 2 MB)</label><input type="file" name="dokumen" accept=".pdf,.jpg,.jpeg,.png">
  <p><button type="submit" name="daftar">Kirim Pendaftaran</button></p>
</form>
<?php footer_html(); ?>

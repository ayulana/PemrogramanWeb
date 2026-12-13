<?php
require __DIR__ . '/includes/bootstrap.php';
$g = gelombang_aktif();
$errors = [];
$old = $_POST;

if ($g && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $errors = validasi_pendaftaran($_POST);
    if (!$errors && nik_sudah_terdaftar($_POST['nik'])) $errors[] = 'NIK ini sudah terdaftar.';

    if (!$errors) {
        $saved = [];
        $pdo = db();
        try {
            foreach (JENIS_DOKUMEN as $jenis => $_) $saved[$jenis] = simpan_upload($_FILES[$jenis] ?? [], $jenis);

            $pdo->beginTransaction();
            $no = buat_no_pendaftaran();
            $token = bin2hex(random_bytes(5));
            q("INSERT INTO pendaftar (no_pendaftaran, token_akses, nama, nik, tempat_lahir, tgl_lahir, jenis_kelamin, agama, alamat, no_hp, email, sekolah_asal, nilai_rata, jurusan_id, gelombang_id)
               VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)",
              [$no, $token, trim($_POST['nama']), $_POST['nik'], trim($_POST['tempat_lahir']), $_POST['tgl_lahir'], $_POST['jenis_kelamin'],
               $_POST['agama'], trim($_POST['alamat']), $_POST['no_hp'], $_POST['email'], trim($_POST['sekolah_asal']),
               $_POST['nilai_rata'], (int)$_POST['jurusan_id'], $g['id']]);
            $pid = (int)$pdo->lastInsertId();
            foreach ($saved as $jenis => $f) {
                q("INSERT INTO dokumen (pendaftar_id, jenis, nama_file, nama_asli, mime, ukuran) VALUES (?,?,?,?,?,?)",
                  [$pid, $jenis, $f['nama_file'], $f['nama_asli'], $f['mime'], $f['ukuran']]);
            }
            $pdo->commit();
            redirect('bayar.php?no=' . urlencode($no) . '&t=' . $token);
        } catch (RuntimeException $ex) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            foreach ($saved as $f) @unlink(UPLOAD_DIR . '/' . $f['nama_file']);
            $errors[] = $ex->getMessage();
        } catch (Throwable $t) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            foreach ($saved as $f) @unlink(UPLOAD_DIR . '/' . $f['nama_file']);
            throw $t;
        }
    }
}
$jurusan = q("SELECT * FROM jurusan WHERE aktif = 1")->fetchAll();
function v(string $k): string { global $old; return e($old[$k] ?? ''); }

page_header('Formulir Pendaftaran');
if (!$g): ?><div class="alert alert-err">Pendaftaran sedang ditutup. Tidak ada gelombang yang aktif hari ini.</div>
<?php else: ?>
<h2>Formulir Pendaftaran — <?= e($g['nama']) ?></h2>
<?php if ($errors): ?><div class="alert alert-err"><b>Periksa kembali:</b><ul><?php foreach ($errors as $m) echo '<li>' . e($m) . '</li>'; ?></ul></div><?php endif; ?>
<form method="POST" enctype="multipart/form-data" autocomplete="off">
<?= csrf_field() ?>
<div class="row2">
 <div><label>Nama Lengkap</label><input type="text" name="nama" value="<?= v('nama') ?>" required></div>
 <div><label>NIK (16 digit)</label><input type="text" name="nik" value="<?= v('nik') ?>" maxlength="16" inputmode="numeric" required></div>
 <div><label>Tempat Lahir</label><input type="text" name="tempat_lahir" value="<?= v('tempat_lahir') ?>" required></div>
 <div><label>Tanggal Lahir</label><input type="date" name="tgl_lahir" value="<?= v('tgl_lahir') ?>" required></div>
 <div><label>Jenis Kelamin</label><select name="jenis_kelamin"><option value="L" <?= ($old['jenis_kelamin'] ?? '') === 'L' ? 'selected' : '' ?>>Laki-laki</option><option value="P" <?= ($old['jenis_kelamin'] ?? '') === 'P' ? 'selected' : '' ?>>Perempuan</option></select></div>
 <div><label>Agama</label><select name="agama"><?php foreach (AGAMA as $a) echo '<option ' . (($old['agama'] ?? '') === $a ? 'selected' : '') . '>' . e($a) . '</option>'; ?></select></div>
 <div><label>No. HP (08xx / 628xx)</label><input type="text" name="no_hp" value="<?= v('no_hp') ?>" required></div>
 <div><label>Email</label><input type="email" name="email" value="<?= v('email') ?>" required></div>
 <div><label>Sekolah Asal</label><input type="text" name="sekolah_asal" value="<?= v('sekolah_asal') ?>" required></div>
 <div><label>Nilai Rata-rata Rapor (0–100)</label><input type="number" step="0.01" min="0" max="100" name="nilai_rata" value="<?= v('nilai_rata') ?>" required></div>
</div>
<label>Alamat Lengkap</label><textarea name="alamat" rows="3" required><?= v('alamat') ?></textarea>
<label>Pilihan Jurusan</label>
<select name="jurusan_id" required><option value="">— pilih —</option>
<?php foreach ($jurusan as $j) echo '<option value="' . $j['id'] . '" ' . ((int)($old['jurusan_id'] ?? 0) === (int)$j['id'] ? 'selected' : '') . '>' . e($j['kode'] . ' — ' . $j['nama']) . '</option>'; ?></select>
<h3 style="margin-top:20px">Pas Foto 3x4</h3>
<div class="foto-box">
 <img id="foto-preview" class="foto34" alt="Pratinjau pas foto 3x4" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7">
 <div>
  <label>Unggah Pas Foto (JPG/PNG)</label>
  <input type="file" name="foto" id="foto" data-foto accept=".jpg,.jpeg,.png,image/jpeg,image/png" required>
  <small>Syarat: berlatar polos, wajah terlihat jelas, posisi tegak (potret) dengan perbandingan <b>3:4</b>, minimal <?= FOTO_MIN_LEBAR ?>x<?= FOTO_MIN_TINGGI ?> px, maks 2 MB. Sistem otomatis memotong bagian tengah dan mengubah ukuran menjadi <?= FOTO_LEBAR ?>x<?= FOTO_TINGGI ?> px.</small>
  <div id="foto-pesan" class="foto-pesan"></div>
 </div>
</div>
<h3 style="margin-top:20px">Dokumen Pendukung (JPG/PNG/PDF, maks 2 MB per file)</h3>
<div class="row2">
<?php foreach (JENIS_DOKUMEN as $k => $lbl): if ($k === 'foto') continue; ?><div><label><?= e($lbl) ?></label><input type="file" name="<?= $k ?>" accept=".jpg,.jpeg,.png,.pdf" required></div><?php endforeach; ?>
</div>
<p><label><input type="checkbox" name="setuju" value="1" required> Saya menyatakan data di atas benar.</label></p>
<p>Biaya pendaftaran: <b><?= rupiah($g['biaya']) ?></b> (dibayar setelah formulir terkirim).</p>
<button type="submit">Kirim &amp; Lanjut ke Pembayaran</button>
</form>
<?php endif; page_footer();
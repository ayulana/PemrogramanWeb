<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    $kode = strtoupper(trim($_POST['kode'] ?? '')); $nama = trim($_POST['nama'] ?? ''); $kuota = (int)($_POST['kuota'] ?? 0); $aktif = isset($_POST['aktif']) ? 1 : 0;
    try {
        if ($aksi === 'hapus') {
            if (q("SELECT COUNT(*) c FROM pendaftar WHERE jurusan_id = ?", [$id])->fetch()['c'] > 0) throw new RuntimeException('Jurusan sudah punya pendaftar, nonaktifkan saja.');
            q("DELETE FROM jurusan WHERE id = ?", [$id]); audit('jurusan_hapus', (string)$id); flash('ok', 'Jurusan dihapus.');
        } else {
            if (!preg_match('/^[A-Z0-9]{2,10}$/', $kode) || $nama === '' || $kuota < 1) throw new RuntimeException('Kode (2–10 huruf/angka), nama, dan kuota (≥1) wajib valid.');
            if ($aksi === 'tambah') q("INSERT INTO jurusan (kode, nama, kuota, aktif) VALUES (?,?,?,?)", [$kode, $nama, $kuota, $aktif]);
            else q("UPDATE jurusan SET kode = ?, nama = ?, kuota = ?, aktif = ? WHERE id = ?", [$kode, $nama, $kuota, $aktif, $id]);
            audit('jurusan_' . $aksi, $kode); flash('ok', 'Tersimpan.');
        }
    } catch (RuntimeException $ex) { flash('err', $ex->getMessage()); }
    catch (PDOException $ex) { flash('err', 'Gagal menyimpan (kode mungkin sudah dipakai).'); }
    redirect('admin/jurusan.php');
}
$rows = q("SELECT * FROM jurusan ORDER BY id")->fetchAll();
page_header('Jurusan', true); ?>
<h2>Kelola Jurusan &amp; Kuota</h2>
<div class="wrap"><table><tr><th>Kode</th><th>Nama</th><th>Kuota</th><th>Aktif</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): $f = 'f' . $r['id']; ?><tr>
<td><form id="<?= $f ?>" method="POST"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"></form><input form="<?= $f ?>" type="text" name="kode" value="<?= e($r['kode']) ?>" size="6"></td>
<td><input form="<?= $f ?>" type="text" name="nama" value="<?= e($r['nama']) ?>"></td>
<td><input form="<?= $f ?>" type="number" name="kuota" value="<?= (int)$r['kuota'] ?>" min="1" style="width:80px"></td>
<td><input form="<?= $f ?>" type="checkbox" name="aktif" <?= $r['aktif'] ? 'checked' : '' ?>></td>
<td><button form="<?= $f ?>" name="aksi" value="ubah" class="btn-kecil">Simpan</button> <button form="<?= $f ?>" name="aksi" value="hapus" class="btn-kecil btn-merah" formnovalidate>Hapus</button></td></tr><?php endforeach; ?>
<tr>
<td><form id="fnew" method="POST"><?= csrf_field() ?></form><input form="fnew" type="text" name="kode" placeholder="KODE" size="6"></td>
<td><input form="fnew" type="text" name="nama" placeholder="Nama jurusan baru"></td>
<td><input form="fnew" type="number" name="kuota" value="36" min="1" style="width:80px"></td>
<td><input form="fnew" type="checkbox" name="aktif" checked></td>
<td><button form="fnew" name="aksi" value="tambah" class="btn-kecil btn-hijau">+ Tambah</button></td></tr>
</table></div>
<?php page_footer();

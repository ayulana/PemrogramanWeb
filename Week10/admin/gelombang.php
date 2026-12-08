<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    $nama = trim($_POST['nama'] ?? ''); $m = $_POST['tgl_mulai'] ?? ''; $s = $_POST['tgl_selesai'] ?? ''; $biaya = (int)($_POST['biaya'] ?? 0); $aktif = isset($_POST['aktif']) ? 1 : 0;
    try {
        if ($aksi === 'hapus') {
            if (q("SELECT COUNT(*) c FROM pendaftar WHERE gelombang_id = ?", [$id])->fetch()['c'] > 0) throw new RuntimeException('Gelombang sudah punya pendaftar, nonaktifkan saja.');
            q("DELETE FROM gelombang WHERE id = ?", [$id]); flash('ok', 'Gelombang dihapus.');
        } else {
            if ($nama === '' || !strtotime($m) || !strtotime($s) || $m > $s || $biaya < 0) throw new RuntimeException('Nama, tanggal (mulai ≤ selesai), dan biaya (≥0) wajib valid.');
            if ($aksi === 'tambah') q("INSERT INTO gelombang (nama, tgl_mulai, tgl_selesai, biaya, aktif) VALUES (?,?,?,?,?)", [$nama, $m, $s, $biaya, $aktif]);
            else q("UPDATE gelombang SET nama=?, tgl_mulai=?, tgl_selesai=?, biaya=?, aktif=? WHERE id=?", [$nama, $m, $s, $biaya, $aktif, $id]);
            flash('ok', 'Tersimpan.');
        }
        audit('gelombang_' . $aksi, $nama);
    } catch (RuntimeException $ex) { flash('err', $ex->getMessage()); }
    redirect('admin/gelombang.php');
}
$rows = q("SELECT * FROM gelombang ORDER BY tgl_mulai")->fetchAll();
page_header('Gelombang', true); ?>
<h2>Kelola Gelombang Pendaftaran</h2>
<div class="alert alert-info">Pendaftaran hanya dibuka bila gelombang <b>aktif</b> dan tanggal hari ini berada di antara tanggal mulai–selesai. Biaya diambil dari gelombang saat pendaftar mendaftar.</div>
<div class="wrap"><table><tr><th>Nama</th><th>Mulai</th><th>Selesai</th><th>Biaya (Rp)</th><th>Aktif</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): $f = 'f' . $r['id']; ?><tr>
<td><form id="<?= $f ?>" method="POST"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"></form><input form="<?= $f ?>" type="text" name="nama" value="<?= e($r['nama']) ?>"></td>
<td><input form="<?= $f ?>" type="date" name="tgl_mulai" value="<?= e($r['tgl_mulai']) ?>"></td>
<td><input form="<?= $f ?>" type="date" name="tgl_selesai" value="<?= e($r['tgl_selesai']) ?>"></td>
<td><input form="<?= $f ?>" type="number" name="biaya" value="<?= (int)$r['biaya'] ?>" min="0"></td>
<td><input form="<?= $f ?>" type="checkbox" name="aktif" <?= $r['aktif'] ? 'checked' : '' ?>></td>
<td><button form="<?= $f ?>" name="aksi" value="ubah" class="btn-kecil">Simpan</button> <button form="<?= $f ?>" name="aksi" value="hapus" class="btn-kecil btn-merah" formnovalidate>Hapus</button></td></tr><?php endforeach; ?>
<tr>
<td><form id="fnew" method="POST"><?= csrf_field() ?></form><input form="fnew" type="text" name="nama" placeholder="Gelombang 2"></td>
<td><input form="fnew" type="date" name="tgl_mulai"></td><td><input form="fnew" type="date" name="tgl_selesai"></td>
<td><input form="fnew" type="number" name="biaya" value="250000" min="0"></td><td><input form="fnew" type="checkbox" name="aktif" checked></td>
<td><button form="fnew" name="aksi" value="tambah" class="btn-kecil btn-hijau">+ Tambah</button></td></tr>
</table></div>
<?php page_footer();

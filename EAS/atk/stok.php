<?php
require 'config.php'; auth();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $id = (int)($_POST['barang_id'] ?? 0); $n = (int)($_POST['jumlah'] ?? 0); $j = $_POST['jenis'] ?? '';
  if ($n < 1 || !in_array($j, ['masuk','keluar'], true)) go('stok.php', 'Input tidak valid.');
  $d = $j === 'masuk' ? $n : -$n;
  $db->beginTransaction();
  if (!q('UPDATE barang SET stok=stok+? WHERE id=? AND stok+?>=0', [$d,$id,$d])->rowCount()) { $db->rollBack(); go('stok.php', 'Stok tidak mencukupi atau barang tidak ada.'); }
  q('INSERT INTO transaksi(barang_id,jenis,jumlah,keterangan,user) VALUES(?,?,?,?,?)', [$id,$j,$n,trim($_POST['keterangan'] ?? ''),$_SESSION['user']]);
  $db->commit(); go('stok.php', 'Transaksi disimpan.');
}
head('Stok Masuk dan Keluar'); ?>
<form method="post" class="card card-body mb-4 needs-validation" novalidate><?= csrf() ?><div class="row g-2">
<div class="col-md-4"><select name="barang_id" class="form-select" required><option value="">Pilih barang</option>
<?php foreach (q('SELECT * FROM barang ORDER BY nama') as $b) echo "<option value='{$b['id']}'>".e("{$b['nama']} (stok {$b['stok']})")."</option>"; ?></select></div>
<div class="col-md-2"><select name="jenis" class="form-select"><option value="masuk">Masuk</option><option value="keluar">Keluar</option></select></div>
<div class="col-md-2"><input type="number" name="jumlah" min="1" class="form-control" placeholder="Jumlah" required></div>
<div class="col-md-4"><input name="keterangan" maxlength="200" class="form-control" placeholder="Keterangan"></div></div>
<button class="btn btn-primary mt-3">Simpan transaksi</button></form>
<div class="table-responsive"><table class="table"><tr><th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th></tr>
<?php foreach (q('SELECT t.*, b.nama FROM transaksi t JOIN barang b ON b.id=t.barang_id ORDER BY t.id DESC LIMIT 100') as $r) {
  echo '<tr>'; foreach (['tanggal','nama','jenis','jumlah','keterangan'] as $k) echo '<td>'.e($r[$k]).'</td>'; echo '</tr>';
}
echo '</table></div>'; foot();

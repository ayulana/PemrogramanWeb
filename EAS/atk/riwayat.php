<?php
require 'config.php'; auth();
$j = $_GET['jenis'] ?? ''; $a = $_GET['dari'] ?? ''; $b = $_GET['sampai'] ?? ''; $w = ['1']; $p = [];
if (in_array($j, ['masuk','keluar'], true)) { $w[] = 't.jenis=?'; $p[] = $j; }
if (preg_match('/^\d{4}-\d\d-\d\d$/', $a)) { $w[] = 'DATE(t.tanggal)>=?'; $p[] = $a; }
if (preg_match('/^\d{4}-\d\d-\d\d$/', $b)) { $w[] = 'DATE(t.tanggal)<=?'; $p[] = $b; }
$rows = q('SELECT t.tanggal,b.kode,b.nama,t.jenis,t.jumlah,t.keterangan,t.user FROM transaksi t JOIN barang b ON b.id=t.barang_id WHERE '.implode(' AND ', $w).' ORDER BY t.id DESC LIMIT 500', $p)->fetchAll();
if (isset($_GET['csv'])) csv('riwayat.csv', ['tanggal','kode','barang','jenis','jumlah','keterangan','petugas'], $rows);
head('Riwayat Stok'); ?>
<form class="row g-2 mb-3"><div class="col-md-3"><select name="jenis" class="form-select"><option value="">Semua jenis</option><option value="masuk" <?= $j==='masuk'?'selected':'' ?>>Masuk</option><option value="keluar" <?= $j==='keluar'?'selected':'' ?>>Keluar</option></select></div>
<div class="col-md-3"><input type="date" name="dari" value="<?= e($a) ?>" class="form-control"></div><div class="col-md-3"><input type="date" name="sampai" value="<?= e($b) ?>" class="form-control"></div>
<div class="col-md-3 d-flex gap-2"><button class="btn btn-primary">Filter</button><button name="csv" value="1" class="btn btn-outline-primary">Export CSV</button></div></form>
<div class="card"><div class="table-responsive"><table class="table tbl mb-0"><tr><th>Tanggal</th><th>Kode</th><th>Barang</th><th>Jenis</th><th>Jumlah</th><th>Keterangan</th><th>Petugas</th></tr>
<?php foreach ($rows as $r) { echo '<tr>'; foreach ($r as $c) echo '<td>'.e($c).'</td>'; echo '</tr>'; }
if (!$rows) echo '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>'; ?></table></div></div>
<?php foot();

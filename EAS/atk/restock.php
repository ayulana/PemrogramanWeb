<?php
require 'config.php'; auth(); head('Rekomendasi Restock'); ?>
<p class="text-muted">Target stok = nilai terbesar antara 2x stok minimum dan pemakaian 30 hari terakhir. Saran pembelian = target dikurangi stok saat ini. Barang muncul jika stok sudah di bawah minimum atau kurang dari separuh pemakaian bulanan.</p>
<div class="card"><div class="table-responsive"><table class="table tbl mb-0"><tr><th>Kode</th><th>Barang</th><th>Supplier</th><th>Stok</th><th>Minimum</th><th>Keluar 30 hari</th><th>Saran beli</th></tr>
<?php foreach (restock() as $r) echo '<tr><td>'.e($r['kode']).'</td><td>'.e($r['nama']).'</td><td>'.e($r['sn']).'</td><td>'.$r['stok'].'</td><td>'.$r['stok_min'].'</td><td>'.$r['keluar30'].'</td><td><b>'.$r['saran'].'</b> '.e($r['satuan']).'</td></tr>';
?></table></div></div>
<?php foot();

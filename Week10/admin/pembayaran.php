<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin', 'keuangan']);
$f = $_GET['status'] ?? '';
$par = []; $w = '1=1';
if (in_array($f, ['pending', 'settlement', 'expire', 'cancel', 'deny'], true)) { $w = 'b.status = ?'; $par[] = $f; }
$rows = q("SELECT b.*, p.nama, p.no_pendaftaran FROM pembayaran b JOIN pendaftar p ON p.id = b.pendaftar_id WHERE $w ORDER BY b.id DESC LIMIT 200", $par)->fetchAll();
$sum = q("SELECT COALESCE(SUM(jumlah),0) s, COUNT(*) c FROM pembayaran WHERE status = 'settlement'")->fetch();
page_header('Pembayaran', true); ?>
<h2>Rekap Pembayaran</h2>
<div class="grid"><div class="card"><b><?= rupiah($sum['s']) ?></b>Total settlement</div><div class="card"><b><?= (int)$sum['c'] ?></b>Transaksi sukses</div></div>
<form method="GET"><label>Filter status</label><select name="status" style="max-width:200px"><option value="">Semua</option><?php foreach (['pending', 'settlement', 'expire', 'cancel', 'deny'] as $s) echo '<option ' . ($f === $s ? 'selected' : '') . '>' . $s . '</option>'; ?></select> <button>Terapkan</button></form>
<div class="wrap"><table><tr><th>Order ID</th><th>Pendaftar</th><th>Jumlah</th><th>Status</th><th>Gateway</th><th>Metode</th><th>Dibayar</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['order_id']) ?></td><td><?= e($r['nama']) ?><br><small><?= e($r['no_pendaftaran']) ?></small></td><td><?= rupiah($r['jumlah']) ?></td><td><?= e($r['status']) ?></td><td><?= e($r['gateway']) ?></td><td><?= e($r['metode']) ?></td><td><?= e($r['paid_at']) ?></td></tr><?php endforeach; ?></table></div>
<?php page_footer();

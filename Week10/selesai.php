<?php
// Halaman tujuan setelah pembayaran di gateway (finish URL). Hanya menampilkan status pembayaran.
require __DIR__ . '/includes/bootstrap.php';
$pay = q("SELECT b.status, b.order_id, p.no_pendaftaran FROM pembayaran b JOIN pendaftar p ON p.id = b.pendaftar_id WHERE b.order_id = ?",
         [$_GET['order_id'] ?? ''])->fetch();
page_header('Pembayaran Selesai'); ?>
<h2>Terima kasih</h2>
<?php if ($pay): ?>
<p>No. Pendaftaran: <b><?= e($pay['no_pendaftaran']) ?></b><br>Status pembayaran: <b><?= e(strtoupper($pay['status'])) ?></b></p>
<?php if ($pay['status'] === 'pending'): ?><div class="alert alert-info">Pembayaran sedang diproses. Status akan diperbarui otomatis setelah gateway mengirim notifikasi.</div><?php endif; ?>
<?php else: ?><p>Transaksi tidak ditemukan.</p><?php endif; ?>
<a class="btn" href="<?= url('cek-status.php') ?>">Cek Status Pendaftaran</a>
<?php page_footer();

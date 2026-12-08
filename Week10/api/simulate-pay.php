<?php
// SIMULATOR gateway (hanya aktif jika payment.mode = simulator).
// Meniru Midtrans: membuat payload notifikasi bertanda tangan lalu memprosesnya lewat fungsi yang SAMA dengan webhook asli.
require __DIR__ . '/../includes/bootstrap.php';
if ($config['payment']['mode'] !== 'simulator') { http_response_code(404); exit('Not found'); }

$orderId = (string)($_GET['order_id'] ?? $_POST['order_id'] ?? '');
$pay = q("SELECT b.*, p.nama, p.no_pendaftaran FROM pembayaran b JOIN pendaftar p ON p.id = b.pendaftar_id WHERE b.order_id = ?", [$orderId])->fetch();
if (!$pay) { http_response_code(404); exit('Order tidak ditemukan'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    $gw = new PaymentGateway($config['payment']);
    $gross = number_format((float)$pay['jumlah'], 2, '.', '');
    $n = [
        'order_id' => $orderId, 'status_code' => '200', 'gross_amount' => $gross,
        'transaction_status' => $aksi === 'bayar' ? 'settlement' : 'expire',
        'payment_type' => 'simulator', 'fraud_status' => 'accept',
    ];
    $n['signature_key'] = $gw->signature($n['order_id'], $n['status_code'], $n['gross_amount']);
    proses_notifikasi($n);
    redirect('selesai.php?order_id=' . urlencode($orderId));
}
page_header('Simulator Pembayaran'); ?>
<h2>💳 Simulator Payment Gateway</h2>
<div class="alert alert-info">Ini halaman tiruan pengganti Midtrans Snap. Tidak ada uang sungguhan yang diproses.</div>
<table>
<tr><th width="30%">Order ID</th><td><?= e($pay['order_id']) ?></td></tr>
<tr><th>Atas Nama</th><td><?= e($pay['nama']) ?> (<?= e($pay['no_pendaftaran']) ?>)</td></tr>
<tr><th>Jumlah</th><td><b><?= rupiah($pay['jumlah']) ?></b></td></tr>
<tr><th>Status saat ini</th><td><?= e(strtoupper($pay['status'])) ?></td></tr>
</table>
<?php if ($pay['status'] === 'pending'): ?>
<form method="POST" class="inline"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= e($orderId) ?>"><input type="hidden" name="aksi" value="bayar"><button class="btn-hijau">✅ Bayar (Simulasi Sukses)</button></form>
<form method="POST" class="inline"><?= csrf_field() ?><input type="hidden" name="order_id" value="<?= e($orderId) ?>"><input type="hidden" name="aksi" value="expire"><button class="btn-merah">⏱️ Simulasi Kedaluwarsa</button></form>
<?php endif; page_footer();

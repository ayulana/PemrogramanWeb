<?php
require __DIR__ . '/includes/bootstrap.php';
$p = pendaftar_by_token($_GET['no'] ?? '', $_GET['t'] ?? '');
if (!$p) { http_response_code(404); exit('Data tidak ditemukan.'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if ($p['status'] !== 'menunggu_pembayaran') redirect('cek-status.php?no=' . urlencode($p['no_pendaftaran']) . '&token=' . $p['token_akses']);
    $pay = buat_pembayaran($p);
    redirect($pay['redirect_url']);      // arahkan ke halaman pembayaran gateway
}
page_header('Pembayaran'); ?>
<h2>Pendaftaran Berhasil Dikirim ✅</h2>
<div class="alert alert-info">
  <b>Simpan data ini untuk cek status:</b><br>
  No. Pendaftaran: <b><?= e($p['no_pendaftaran']) ?></b> · Token: <b><?= e($p['token_akses']) ?></b>
</div>
<table>
<tr><th width="30%">Nama</th><td><?= e($p['nama']) ?></td></tr>
<tr><th>Jurusan</th><td><?= e($p['kode_jurusan'] . ' — ' . $p['jurusan']) ?></td></tr>
<tr><th>Biaya Pendaftaran</th><td><b><?= rupiah($p['biaya']) ?></b></td></tr>
<tr><th>Status</th><td><?= status_badge($p['status']) ?></td></tr>
</table>
<?php if ($p['status'] === 'menunggu_pembayaran'): ?>
<form method="POST"><?= csrf_field() ?><button class="btn-hijau">💳 Bayar Sekarang</button></form>
<p><small>Anda akan diarahkan ke halaman pembayaran (<?= e($config['payment']['mode']) ?>). Setelah pembayaran sukses, status berubah otomatis.</small></p>
<?php else: ?>
<a class="btn" href="<?= url('cek-status.php?no=' . urlencode($p['no_pendaftaran']) . '&token=' . $p['token_akses']) ?>">Lihat Status</a>
<?php endif; page_footer();

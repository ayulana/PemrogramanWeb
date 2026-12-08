<?php
require __DIR__ . '/includes/bootstrap.php';
$p = null; $pesan = '';
if (isset($_GET['no'])) {
    $p = pendaftar_by_token(trim($_GET['no']), trim($_GET['token'] ?? ''));
    if (!$p) $pesan = 'Nomor pendaftaran atau token salah.';
}
$buka = setting('pengumuman_dibuka') === '1';
page_header('Cek Status'); ?>
<h2>Cek Status Pendaftaran</h2>
<form method="GET" class="row2">
  <div><label>No. Pendaftaran</label><input type="text" name="no" value="<?= e($_GET['no'] ?? '') ?>" placeholder="PPDB-2027-0001" required></div>
  <div><label>Token</label><input type="text" name="token" value="<?= e($_GET['token'] ?? '') ?>" required></div>
  <div><button>Cek</button></div>
</form>
<?php if ($pesan): ?><div class="alert alert-err"><?= e($pesan) ?></div><?php endif; ?>
<?php if ($p):
  $status = $p['status'];
  $hasilFinal = in_array($status, ['lulus', 'cadangan', 'tidak_lulus'], true);
  $tampil = ($hasilFinal && !$buka) ? 'terverifikasi' : $status;   // hasil seleksi disembunyikan sampai pengumuman dibuka
  $pay = q("SELECT * FROM pembayaran WHERE pendaftar_id = ? ORDER BY id DESC LIMIT 1", [$p['id']])->fetch();
?>
<table>
<tr><th width="30%">No. Pendaftaran</th><td><?= e($p['no_pendaftaran']) ?></td></tr>
<tr><th>Nama</th><td><?= e($p['nama']) ?></td></tr>
<tr><th>Jurusan</th><td><?= e($p['kode_jurusan'] . ' — ' . $p['jurusan']) ?></td></tr>
<tr><th>Status</th><td><?= status_badge($tampil) ?><?= ($hasilFinal && !$buka) ? ' <small>(hasil seleksi belum diumumkan)</small>' : '' ?></td></tr>
<tr><th>Pembayaran</th><td><?= $pay ? e(strtoupper($pay['status'])) . ' — ' . rupiah($pay['jumlah']) : 'Belum ada tagihan' ?></td></tr>
<?php if ($p['status'] === 'ditolak' && $p['catatan']): ?><tr><th>Catatan Panitia</th><td><?= e($p['catatan']) ?></td></tr><?php endif; ?>
</table>
<?php if ($p['status'] === 'menunggu_pembayaran'): ?><a class="btn btn-hijau" href="<?= url('bayar.php?no=' . urlencode($p['no_pendaftaran']) . '&t=' . $p['token_akses']) ?>">💳 Lanjutkan Pembayaran</a><?php endif; ?>
<?php if ($p['status'] !== 'menunggu_pembayaran'): ?><a class="btn btn-abu" href="<?= url('bukti.php?no=' . urlencode($p['no_pendaftaran']) . '&t=' . $p['token_akses']) ?>">🖨️ Bukti Pendaftaran</a><?php endif; ?>
<?php if ($buka && $status === 'lulus'): ?><div class="alert alert-ok" style="margin-top:14px">🎉 Selamat! Anda dinyatakan <b>LULUS</b> seleksi PPDB.</div><?php endif; ?>
<?php if ($buka && $status === 'cadangan'): ?><div class="alert alert-info" style="margin-top:14px">Anda masuk <b>daftar cadangan</b>. Pantau terus halaman ini.</div><?php endif; ?>
<?php endif; page_footer();

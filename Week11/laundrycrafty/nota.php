<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin', 'kasir', 'pelanggan');

$id = (int)($_GET['id'] ?? 0);
$t = q($db, 'SELECT t.*, p.nama, p.no_hp, p.alamat, l.nama_layanan, l.harga_per_kg FROM transaksi t
              JOIN pelanggan p USING(id_pelanggan) JOIN layanan l USING(id_layanan) WHERE t.id_transaksi=?', [$id])
      ->get_result()->fetch_assoc();
if (!$t) { http_response_code(404); exit('Transaksi tidak ditemukan.'); }
// Pelanggan hanya boleh melihat nota miliknya sendiri
if (user()['role'] === 'pelanggan' && (int)$t['id_pelanggan'] !== (int)user()['id_pelanggan']) {
    http_response_code(403); exit('Akses ditolak.');
}

$judul = 'Nota #' . $id;
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center"><div class="col-md-6">
  <div class="card p-4">
    <div class="text-center mb-3">
      <h5 class="mb-0">🧺 LaundryCrafty</h5><div class="small text-muted">Nota Transaksi #<?= str_pad((string)$id, 5, '0', STR_PAD_LEFT) ?></div>
    </div>
    <table class="table table-sm table-borderless mb-2">
      <tr><td class="text-muted" style="width:40%">Pelanggan</td><td><?= e($t['nama']) ?> (<?= e($t['no_hp']) ?>)</td></tr>
      <tr><td class="text-muted">Layanan</td><td><?= e($t['nama_layanan']) ?> @ <?= rupiah($t['harga_per_kg']) ?>/kg</td></tr>
      <tr><td class="text-muted">Berat</td><td><?= e($t['berat']) ?> kg</td></tr>
      <tr><td class="text-muted">Tanggal Masuk</td><td><?= tgl($t['tanggal_masuk']) ?></td></tr>
      <tr><td class="text-muted">Perkiraan Selesai</td><td><?= tgl($t['tanggal_selesai']) ?></td></tr>
      <tr><td class="text-muted">Status</td><td><?= badge_status($t['status']) ?></td></tr>
    </table>
    <div class="d-flex justify-content-between border-top pt-2 fs-5"><span>Total</span><strong><?= rupiah($t['total_harga']) ?></strong></div>
    <div class="text-center small text-muted mt-3">Terima kasih. Harap bawa nota ini saat pengambilan.</div>
    <div class="mt-3 d-flex gap-2 no-print">
      <button class="btn btn-primary" onclick="window.print()">🖨 Cetak Nota</button>
      <a class="btn btn-light" href="<?= user()['role'] === 'pelanggan' ? 'portal.php' : 'transaksi.php' ?>">Kembali</a>
    </div>
  </div>
</div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/auth.php';
require_role('pelanggan');

$idp = user()['id_pelanggan'];
$p = q($db, 'SELECT * FROM pelanggan WHERE id_pelanggan=?', [(int)$idp])->get_result()->fetch_assoc();
$list = q($db, 'SELECT t.*, l.nama_layanan FROM transaksi t JOIN layanan l USING(id_layanan)
                WHERE t.id_pelanggan=? ORDER BY t.id_transaksi DESC', [(int)$idp])->get_result()->fetch_all(MYSQLI_ASSOC);

$judul = 'Cucian Saya';
require __DIR__ . '/includes/header.php';
?>
<h4 class="mb-1">Halo, <?= e($p['nama'] ?? user()['username']) ?> 👋</h4>
<p class="text-muted">Pantau status cucian dan riwayat transaksi Anda.</p>
<div class="card p-3"><div class="table-responsive">
  <table class="table align-middle mb-0">
    <thead><tr><th>#</th><th>Layanan</th><th>Berat</th><th>Masuk</th><th>Selesai</th><th>Total</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($list as $r): ?>
      <tr><td><?= $r['id_transaksi'] ?></td><td><?= e($r['nama_layanan']) ?></td><td><?= e($r['berat']) ?> kg</td>
        <td><?= tgl($r['tanggal_masuk']) ?></td><td><?= tgl($r['tanggal_selesai']) ?></td><td><?= rupiah($r['total_harga']) ?></td>
        <td><?= badge_status($r['status']) ?></td><td><a class="btn btn-sm btn-outline-secondary" href="nota.php?id=<?= $r['id_transaksi'] ?>">Nota</a></td></tr>
    <?php endforeach; ?>
    <?php if (!$list): ?><tr><td colspan="8" class="text-center text-muted">Belum ada riwayat transaksi.</td></tr><?php endif; ?>
    </tbody></table></div></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
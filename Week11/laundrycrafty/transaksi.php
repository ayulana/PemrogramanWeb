<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin', 'kasir');

const STATUS_VALID = ['Proses', 'Selesai', 'Sudah Diambil'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';
    $id   = (int)($_POST['id'] ?? 0);

    if ($aksi === 'status' && in_array($_POST['status'] ?? '', STATUS_VALID, true)) {
        q($db, 'UPDATE transaksi SET status=? WHERE id_transaksi=?', [$_POST['status'], $id]);
        flash('success', "Status transaksi #$id diperbarui.");
    } elseif ($aksi === 'hapus') {
        require_role('admin');
        q($db, 'DELETE FROM transaksi WHERE id_transaksi=?', [$id]);
        flash('success', "Transaksi #$id dihapus.");
    }
    redirect('transaksi.php?' . http_build_query(array_filter([
        'q' => $_POST['back_q'] ?? '', 'tanggal' => $_POST['back_tanggal'] ?? '', 'status' => $_POST['back_status'] ?? ''])));
}

// Pencarian: nama pelanggan / tanggal masuk / status
$cari    = trim($_GET['q'] ?? '');
$tanggal = trim($_GET['tanggal'] ?? '');
$status  = trim($_GET['status'] ?? '');

$where = []; $params = [];
if ($cari !== '')    { $where[] = 'p.nama LIKE ?';        $params[] = "%$cari%"; }
if ($tanggal !== '' && valid_date($tanggal)) { $where[] = 't.tanggal_masuk = ?'; $params[] = $tanggal; }
if (in_array($status, STATUS_VALID, true))   { $where[] = 't.status = ?';        $params[] = $status; }

$sql = 'SELECT t.*, p.nama, l.nama_layanan FROM transaksi t
        JOIN pelanggan p USING(id_pelanggan) JOIN layanan l USING(id_layanan)'
     . ($where ? ' WHERE ' . implode(' AND ', $where) : '') . ' ORDER BY t.id_transaksi DESC LIMIT 200';
$list = q($db, $sql, $params)->get_result()->fetch_all(MYSQLI_ASSOC);

$judul = 'Transaksi';
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Transaksi Laundry</h4>
  <a href="transaksi_tambah.php" class="btn btn-primary">+ Transaksi Baru</a>
</div>
<div class="card p-3">
  <form class="row g-2 mb-3" method="get">
    <div class="col-md-4"><input name="q" class="form-control" placeholder="Cari nama pelanggan..." value="<?= e($cari) ?>"></div>
    <div class="col-md-3"><input type="date" name="tanggal" class="form-control" value="<?= e($tanggal) ?>" title="Tanggal masuk"></div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">Semua status</option>
        <?php foreach (STATUS_VALID as $s): ?><option <?= $s === $status ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2 d-grid"><button class="btn btn-outline-primary">Cari</button></div>
  </form>
  <div class="table-responsive">
    <table class="table align-middle">
      <thead><tr><th>#</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Masuk</th><th>Selesai</th><th>Total</th><th>Status</th><th style="min-width:230px">Ubah Status</th></tr></thead>
      <tbody>
      <?php foreach ($list as $r): ?>
        <tr>
          <td><?= $r['id_transaksi'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['nama_layanan']) ?></td>
          <td><?= e($r['berat']) ?> kg</td><td><?= tgl($r['tanggal_masuk']) ?></td><td><?= tgl($r['tanggal_selesai']) ?></td>
          <td><?= rupiah($r['total_harga']) ?></td><td><?= badge_status($r['status']) ?></td>
          <td>
            <form method="post" class="d-flex gap-1">
              <?= csrf_field() ?><input type="hidden" name="aksi" value="status"><input type="hidden" name="id" value="<?= $r['id_transaksi'] ?>">
              <input type="hidden" name="back_q" value="<?= e($cari) ?>"><input type="hidden" name="back_tanggal" value="<?= e($tanggal) ?>"><input type="hidden" name="back_status" value="<?= e($status) ?>">
              <select name="status" class="form-select form-select-sm">
                <?php foreach (STATUS_VALID as $s): ?><option <?= $s === $r['status'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?>
              </select>
              <button class="btn btn-sm btn-success">OK</button>
              <a class="btn btn-sm btn-outline-secondary" href="nota.php?id=<?= $r['id_transaksi'] ?>" target="_blank">Nota</a>
            </form>
            <?php if (user()['role'] === 'admin'): ?>
            <form method="post" class="mt-1" onsubmit="return confirm('Hapus transaksi ini?')">
              <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_transaksi'] ?>">
              <button class="btn btn-link btn-sm text-danger p-0">Hapus</button></form>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$list): ?><tr><td colspan="9" class="text-center text-muted">Tidak ada transaksi.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
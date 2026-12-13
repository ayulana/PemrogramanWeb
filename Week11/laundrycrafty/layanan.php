<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin');

$errors = [];
$form = ['id' => 0, 'nama_layanan' => '', 'harga_per_kg' => '', 'estimasi_hari' => 3];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'hapus') {
        try {
            q($db, 'DELETE FROM layanan WHERE id_layanan = ?', [(int)$_POST['id']]);
            flash('success', 'Layanan dihapus.');
        } catch (mysqli_sql_exception $e) {
            flash('danger', 'Layanan tidak bisa dihapus karena dipakai pada transaksi.');
        }
        redirect('layanan.php');
    }

    if ($aksi === 'simpan') {
        $form = [
            'id'            => (int)($_POST['id'] ?? 0),
            'nama_layanan'  => trim($_POST['nama_layanan'] ?? ''),
            'harga_per_kg'  => (int)($_POST['harga_per_kg'] ?? 0),
            'estimasi_hari' => (int)($_POST['estimasi_hari'] ?? 0),
        ];
        if (len($form['nama_layanan']) < 3 || len($form['nama_layanan']) > 50) $errors[] = 'Nama layanan 3-50 karakter.';
        if ($form['harga_per_kg'] < 500 || $form['harga_per_kg'] > 1000000) $errors[] = 'Harga per kg harus 500 - 1.000.000.';
        if ($form['estimasi_hari'] < 1 || $form['estimasi_hari'] > 30) $errors[] = 'Estimasi hari 1-30.';

        if (!$errors) {
            try {
                if ($form['id'] > 0) {
                    q($db, 'UPDATE layanan SET nama_layanan=?, harga_per_kg=?, estimasi_hari=? WHERE id_layanan=?',
                      [$form['nama_layanan'], $form['harga_per_kg'], $form['estimasi_hari'], $form['id']]);
                } else {
                    q($db, 'INSERT INTO layanan (nama_layanan, harga_per_kg, estimasi_hari) VALUES (?,?,?)',
                      [$form['nama_layanan'], $form['harga_per_kg'], $form['estimasi_hari']]);
                }
                flash('success', 'Layanan disimpan.');
                redirect('layanan.php');
            } catch (mysqli_sql_exception $e) {
                $errors[] = 'Nama layanan sudah ada.';
            }
        }
    }
} elseif (isset($_GET['edit'])) {
    $row = q($db, 'SELECT * FROM layanan WHERE id_layanan=?', [(int)$_GET['edit']])->get_result()->fetch_assoc();
    if ($row) $form = ['id' => (int)$row['id_layanan'], 'nama_layanan' => $row['nama_layanan'],
                       'harga_per_kg' => (int)$row['harga_per_kg'], 'estimasi_hari' => (int)$row['estimasi_hari']];
}

$list = $db->query('SELECT * FROM layanan ORDER BY id_layanan')->fetch_all(MYSQLI_ASSOC);
$judul = 'Layanan';
require __DIR__ . '/includes/header.php';
?>
<h4 class="mb-3">Manajemen Layanan</h4>
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card p-3">
      <h6><?= $form['id'] ? 'Ubah Layanan' : 'Tambah Layanan' ?></h6>
      <?php foreach ($errors as $er): ?><div class="alert alert-danger py-1 small mb-2"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan"><input type="hidden" name="id" value="<?= $form['id'] ?>">
        <div class="mb-2"><label class="form-label">Nama Layanan</label>
          <input name="nama_layanan" class="form-control" required minlength="3" maxlength="50" value="<?= e($form['nama_layanan']) ?>"></div>
        <div class="mb-2"><label class="form-label">Harga per Kg (Rp)</label>
          <input type="number" name="harga_per_kg" class="form-control" required min="500" max="1000000" value="<?= e($form['harga_per_kg']) ?>"></div>
        <div class="mb-3"><label class="form-label">Estimasi Selesai (hari)</label>
          <input type="number" name="estimasi_hari" class="form-control" required min="1" max="30" value="<?= e($form['estimasi_hari']) ?>"></div>
        <button class="btn btn-primary">Simpan</button>
        <?php if ($form['id']): ?><a href="layanan.php" class="btn btn-light">Batal</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card p-3"><div class="table-responsive">
      <table class="table align-middle mb-0">
        <thead><tr><th>#</th><th>Layanan</th><th>Harga/Kg</th><th>Estimasi</th><th></th></tr></thead>
        <tbody>
        <?php foreach ($list as $r): ?>
          <tr><td><?= $r['id_layanan'] ?></td><td><?= e($r['nama_layanan']) ?></td><td><?= rupiah($r['harga_per_kg']) ?></td><td><?= $r['estimasi_hari'] ?> hari</td>
            <td class="text-nowrap">
              <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= $r['id_layanan'] ?>">Ubah</a>
              <form method="post" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_layanan'] ?>">
                <button class="btn btn-sm btn-outline-danger">Hapus</button></form>
            </td></tr>
        <?php endforeach; ?>
        </tbody>
      </table></div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
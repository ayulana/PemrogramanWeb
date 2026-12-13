<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin', 'kasir');

$errors = [];
$form = ['id' => 0, 'nama' => '', 'alamat' => '', 'no_hp' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'hapus') {
        require_role('admin');
        try {
            q($db, 'DELETE FROM pelanggan WHERE id_pelanggan = ?', [(int)$_POST['id']]);
            flash('success', 'Pelanggan dihapus.');
        } catch (mysqli_sql_exception $e) {
            flash('danger', 'Pelanggan tidak bisa dihapus karena sudah memiliki transaksi.');
        }
        redirect('pelanggan.php');
    }

    if ($aksi === 'simpan') {
        $form = [
            'id'     => (int)($_POST['id'] ?? 0),
            'nama'   => trim($_POST['nama'] ?? ''),
            'alamat' => trim($_POST['alamat'] ?? ''),
            'no_hp'  => preg_replace('/[\s\-]/', '', $_POST['no_hp'] ?? ''),
        ];
        if (len($form['nama']) < 2 || len($form['nama']) > 100) $errors[] = 'Nama harus 2-100 karakter.';
        if (len($form['alamat']) > 255) $errors[] = 'Alamat maksimal 255 karakter.';
        if (!preg_match('/^(\+62|62|0)8[0-9]{8,12}$/', $form['no_hp'])) $errors[] = 'No. HP tidak valid (contoh: 081234567890).';

        if (!$errors) {
            if ($form['id'] > 0) {
                q($db, 'UPDATE pelanggan SET nama=?, alamat=?, no_hp=? WHERE id_pelanggan=?',
                  [$form['nama'], $form['alamat'], $form['no_hp'], $form['id']]);
                flash('success', 'Data pelanggan diperbarui.');
            } else {
                q($db, 'INSERT INTO pelanggan (nama, alamat, no_hp) VALUES (?,?,?)',
                  [$form['nama'], $form['alamat'], $form['no_hp']]);
                flash('success', 'Pelanggan baru ditambahkan.');
            }
            redirect('pelanggan.php');
        }
    }
} elseif (isset($_GET['edit'])) {
    $row = q($db, 'SELECT * FROM pelanggan WHERE id_pelanggan=?', [(int)$_GET['edit']])->get_result()->fetch_assoc();
    if ($row) $form = ['id' => (int)$row['id_pelanggan'], 'nama' => $row['nama'], 'alamat' => $row['alamat'], 'no_hp' => $row['no_hp']];
}

$cari = trim($_GET['q'] ?? '');
$list = q($db, 'SELECT * FROM pelanggan WHERE nama LIKE ? OR no_hp LIKE ? ORDER BY id_pelanggan DESC',
          ["%$cari%", "%$cari%"])->get_result()->fetch_all(MYSQLI_ASSOC);

$judul = 'Pelanggan';
require __DIR__ . '/includes/header.php';
?>
<h4 class="mb-3">Manajemen Pelanggan</h4>
<div class="row g-3">
  <div class="col-lg-4">
    <div class="card p-3">
      <h6><?= $form['id'] ? 'Ubah Pelanggan' : 'Tambah Pelanggan' ?></h6>
      <?php foreach ($errors as $er): ?><div class="alert alert-danger py-1 small mb-2"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="simpan">
        <input type="hidden" name="id" value="<?= $form['id'] ?>">
        <div class="mb-2"><label class="form-label">Nama</label>
          <input name="nama" class="form-control" required minlength="2" maxlength="100" value="<?= e($form['nama']) ?>">
          <div class="invalid-feedback">Nama wajib diisi (min. 2 karakter).</div></div>
        <div class="mb-2"><label class="form-label">Alamat</label>
          <textarea name="alamat" class="form-control" rows="2" maxlength="255"><?= e($form['alamat']) ?></textarea></div>
        <div class="mb-3"><label class="form-label">No. HP</label>
          <input name="no_hp" class="form-control" required pattern="^(\+62|62|0)8[0-9\s\-]{8,16}$" value="<?= e($form['no_hp']) ?>" placeholder="081234567890">
          <div class="invalid-feedback">Masukkan nomor HP yang valid.</div></div>
        <button class="btn btn-primary">Simpan</button>
        <?php if ($form['id']): ?><a href="pelanggan.php" class="btn btn-light">Batal</a><?php endif; ?>
      </form>
    </div>
  </div>
  <div class="col-lg-8">
    <div class="card p-3">
      <form class="row g-2 mb-3" method="get">
        <div class="col"><input name="q" class="form-control" placeholder="Cari nama / no. HP..." value="<?= e($cari) ?>"></div>
        <div class="col-auto"><button class="btn btn-outline-primary">Cari</button></div>
      </form>
      <div class="table-responsive">
        <table class="table align-middle">
          <thead><tr><th>#</th><th>Nama</th><th>Alamat</th><th>No. HP</th><th></th></tr></thead>
          <tbody>
          <?php foreach ($list as $r): ?>
            <tr>
              <td><?= $r['id_pelanggan'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['alamat']) ?></td><td><?= e($r['no_hp']) ?></td>
              <td class="text-nowrap">
                <a class="btn btn-sm btn-outline-secondary" href="?edit=<?= $r['id_pelanggan'] ?>">Ubah</a>
                <?php if (user()['role'] === 'admin'): ?>
                <form method="post" class="d-inline" onsubmit="return confirm('Hapus pelanggan ini?')">
                  <?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $r['id_pelanggan'] ?>">
                  <button class="btn btn-sm btn-outline-danger">Hapus</button>
                </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (!$list): ?><tr><td colspan="5" class="text-center text-muted">Data tidak ditemukan.</td></tr><?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
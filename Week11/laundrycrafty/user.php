<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin');

$errors = [];
$old = ['username' => '', 'role' => 'kasir', 'id_pelanggan' => 0];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['aksi'] ?? '') === 'hapus') {
        $id = (int)$_POST['id'];
        if ($id === user()['id']) { flash('danger', 'Tidak bisa menghapus akun yang sedang dipakai.'); }
        else { q($db, 'DELETE FROM user WHERE id_user=?', [$id]); flash('success', 'Pengguna dihapus.'); }
        redirect('user.php');
    }
    $old = ['username' => trim($_POST['username'] ?? ''), 'role' => $_POST['role'] ?? '', 'id_pelanggan' => (int)($_POST['id_pelanggan'] ?? 0)];
    $pass = $_POST['password'] ?? '';
    if (!preg_match('/^[A-Za-z0-9_]{3,25}$/', $old['username'])) $errors[] = 'Username 3-25 karakter (huruf, angka, underscore).';
    if (strlen($pass) < 6) $errors[] = 'Password minimal 6 karakter.';
    if (!in_array($old['role'], ['admin', 'kasir', 'pelanggan'], true)) $errors[] = 'Role tidak valid.';
    if ($old['role'] === 'pelanggan' && $old['id_pelanggan'] < 1) $errors[] = 'Akun pelanggan harus dihubungkan ke data pelanggan.';
    if (!$errors) {
        try {
            q($db, 'INSERT INTO user (username,password,role,id_pelanggan) VALUES (?,?,?,?)',
              [$old['username'], password_hash($pass, PASSWORD_DEFAULT), $old['role'],
               $old['role'] === 'pelanggan' ? $old['id_pelanggan'] : null]);
            flash('success', 'Pengguna ditambahkan.');
            redirect('user.php');
        } catch (mysqli_sql_exception $e) { $errors[] = 'Username sudah dipakai.'; }
    }
}

$users = $db->query('SELECT u.*, p.nama FROM user u LEFT JOIN pelanggan p USING(id_pelanggan) ORDER BY id_user')->fetch_all(MYSQLI_ASSOC);
$pel   = $db->query('SELECT id_pelanggan, nama FROM pelanggan ORDER BY nama')->fetch_all(MYSQLI_ASSOC);
$judul = 'Pengguna';
require __DIR__ . '/includes/header.php';
?>
<h4 class="mb-3">Manajemen Pengguna</h4>
<div class="row g-3">
  <div class="col-lg-4"><div class="card p-3">
    <h6>Tambah Pengguna</h6>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger py-1 small mb-2"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" class="needs-validation" novalidate>
      <?= csrf_field() ?>
      <div class="mb-2"><label class="form-label">Username</label><input name="username" class="form-control" required pattern="[A-Za-z0-9_]{3,25}" value="<?= e($old['username']) ?>"></div>
      <div class="mb-2"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required minlength="6"></div>
      <div class="mb-2"><label class="form-label">Role</label>
        <select name="role" id="role" class="form-select"><?php foreach (['admin', 'kasir', 'pelanggan'] as $r): ?><option <?= $r === $old['role'] ? 'selected' : '' ?>><?= $r ?></option><?php endforeach; ?></select></div>
      <div class="mb-3" id="boxPel" style="display:none"><label class="form-label">Hubungkan ke pelanggan</label>
        <select name="id_pelanggan" class="form-select"><option value="0">-- pilih --</option>
          <?php foreach ($pel as $p): ?><option value="<?= $p['id_pelanggan'] ?>" <?= $p['id_pelanggan'] == $old['id_pelanggan'] ? 'selected' : '' ?>><?= e($p['nama']) ?></option><?php endforeach; ?></select></div>
      <button class="btn btn-primary">Simpan</button>
    </form>
  </div></div>
  <div class="col-lg-8"><div class="card p-3"><div class="table-responsive">
    <table class="table align-middle mb-0">
      <thead><tr><th>#</th><th>Username</th><th>Role</th><th>Pelanggan</th><th></th></tr></thead><tbody>
      <?php foreach ($users as $u): ?>
        <tr><td><?= $u['id_user'] ?></td><td><?= e($u['username']) ?></td><td><span class="badge bg-secondary"><?= e($u['role']) ?></span></td><td><?= e($u['nama'] ?? '-') ?></td>
          <td><?php if ($u['id_user'] != user()['id']): ?>
            <form method="post" onsubmit="return confirm('Hapus pengguna ini?')"><?= csrf_field() ?><input type="hidden" name="aksi" value="hapus"><input type="hidden" name="id" value="<?= $u['id_user'] ?>"><button class="btn btn-sm btn-outline-danger">Hapus</button></form>
          <?php endif; ?></td></tr>
      <?php endforeach; ?></tbody></table></div></div></div>
</div>
<?php
$extra_js = '<script>const r=document.getElementById("role"),b=document.getElementById("boxPel");
function t(){b.style.display=r.value==="pelanggan"?"block":"none"} r.addEventListener("change",t); t();</script>';
require __DIR__ . '/includes/footer.php'; ?>
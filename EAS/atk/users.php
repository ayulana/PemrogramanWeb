<?php
require 'config.php'; auth(true);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['hapus'])) {
    if ((int)$_POST['id'] === (int)$_SESSION['uid']) go('users.php', 'Tidak bisa menghapus akun sendiri.');
    q('DELETE FROM users WHERE id=?', [(int)$_POST['id']]); go('users.php', 'Pengguna dihapus.');
  }
  $u = trim($_POST['username'] ?? ''); $pw = $_POST['password'] ?? ''; $r = $_POST['role'] ?? '';
  if (!preg_match('/^\w{3,50}$/', $u) || strlen($pw) < 6 || !in_array($r, ['admin','staf'], true)) go('users.php', 'Username 3-50 huruf/angka, password minimal 6 karakter.');
  try { q('INSERT INTO users(username,password,role) VALUES(?,?,?)', [$u, password_hash($pw, PASSWORD_DEFAULT), $r]); go('users.php', 'Pengguna ditambahkan.'); }
  catch (PDOException $x) { go('users.php', 'Username sudah dipakai.'); }
}
head('Kelola Pengguna'); ?>
<form method="post" class="card card-body mb-4 needs-validation" novalidate><?= csrf() ?><div class="row g-2">
<div class="col-md-4"><input name="username" class="form-control" placeholder="Username" required></div>
<div class="col-md-3"><input type="password" name="password" minlength="6" class="form-control" placeholder="Password" required></div>
<div class="col-md-3"><select name="role" class="form-select"><option value="staf">Staf</option><option value="admin">Admin</option></select></div>
<div class="col-md-2"><button class="btn btn-primary w-100">Tambah</button></div></div></form>
<div class="card"><div class="table-responsive"><table class="table tbl mb-0"><tr><th>Username</th><th>Peran</th><th>Aksi</th></tr>
<?php foreach (q('SELECT * FROM users ORDER BY username') as $r) echo '<tr><td>'.e($r['username']).'</td><td>'.e($r['role']).'</td><td><form method="post" class="hapus">'.csrf().'<input type="hidden" name="id" value="'.$r['id'].'"><button name="hapus" class="btn btn-sm btn-danger">Hapus</button></form></td></tr>'; ?></table></div></div>
<?php foot();

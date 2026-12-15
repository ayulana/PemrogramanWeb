<?php
require 'config.php';
if (!q('SELECT COUNT(*) FROM users')->fetchColumn())
  foreach ([['admin','admin123','admin'],['staf','staf123','staf']] as [$u,$p,$r]) q('INSERT INTO users(username,password,role) VALUES(?,?,?)', [$u, password_hash($p, PASSWORD_DEFAULT), $r]);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $u = q('SELECT * FROM users WHERE username=?', [trim($_POST['username'] ?? '')])->fetch();
  if ($u && password_verify($_POST['password'] ?? '', $u['password'])) {
    session_regenerate_id(true); $_SESSION['user'] = $u['username']; $_SESSION['role'] = $u['role']; $_SESSION['uid'] = $u['id']; header('Location: index.php'); exit;
  }
  go('login.php', 'Username atau password salah.');
}
head('Login'); ?>
<form method="post" class="card card-body needs-validation" novalidate><?= csrf() ?>
<label class="form-label">Username</label><input name="username" class="form-control mb-3" required>
<label class="form-label">Password</label><input type="password" name="password" class="form-control mb-3" required>
<button class="btn btn-primary">Masuk</button></form>
<?php foot();

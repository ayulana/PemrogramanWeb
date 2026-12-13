<?php
require_once __DIR__ . '/includes/auth.php';

if (user()) {
    redirect(user()['role'] === 'pelanggan' ? 'portal.php' : 'index.php');
}

$error = '';
$username = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $error = 'Username dan password wajib diisi.';
    } else {
        $row = q($db, 'SELECT * FROM user WHERE username = ?', [$username])->get_result()->fetch_assoc();
        if ($row && password_verify($password, $row['password'])) {
            session_regenerate_id(true);
            $_SESSION['lc_user'] = [
                'id'           => (int)$row['id_user'],
                'username'     => $row['username'],
                'role'         => $row['role'],
                'id_pelanggan' => $row['id_pelanggan'] ? (int)$row['id_pelanggan'] : null,
            ];
            redirect($row['role'] === 'pelanggan' ? 'portal.php' : 'index.php');
        }
        $error = 'Username atau password salah.';
    }
}
$judul = 'Login';
require __DIR__ . '/includes/header.php';
?>
<div class="row justify-content-center">
  <div class="col-md-5 col-lg-4">
    <div class="card p-4 mt-4">
      <h4 class="mb-1 text-center">Masuk</h4>
      <p class="text-muted text-center small">Sistem Manajemen Laundry</p>
      <?php if ($error): ?><div class="alert alert-danger py-2"><?= e($error) ?></div><?php endif; ?>
      <form method="post" class="needs-validation" novalidate>
        <?= csrf_field() ?>
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" value="<?= e($username) ?>" required autofocus>
          <div class="invalid-feedback">Username wajib diisi.</div>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
          <div class="invalid-feedback">Password wajib diisi.</div>
        </div>
        <button class="btn btn-primary w-100">Login</button>
      </form>
      <div class="small text-muted mt-3">
        Demo: <code>admin / admin123</code>, <code>kasir / kasir123</code>, <code>budi / pelanggan123</code>
      </div>
    </div>
  </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
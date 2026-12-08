<?php
require 'config.php'; require 'partials.php';
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = mysqli_prepare($db, "SELECT password FROM admin WHERE username = ?");
    mysqli_stmt_bind_param($stmt, "s", $_POST['username']);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($row && password_verify($_POST['password'], $row['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $_POST['username'];
        header("Location: list-siswa.php"); exit;
    }
    $error = "Username atau password salah.";
}
header_html("Login"); ?>
<h2>Login Admin</h2>
<?php if ($error): ?><div class="alert alert-err"><?= e($error) ?></div><?php endif; ?>
<form method="POST">
  <label>Username</label><input type="text" name="username" required>
  <label>Password</label><input type="password" name="password" required>
  <p><button>Masuk</button></p>
</form>
<?php footer_html(); ?>

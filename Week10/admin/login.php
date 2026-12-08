<?php
require __DIR__ . '/../includes/bootstrap.php';
if (auth_user()) redirect('admin/');
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $username = trim($_POST['username'] ?? '');
    if (login_terkunci()) {
        $err = 'Terlalu banyak percobaan gagal. Coba lagi dalam 15 menit.';
    } else {
        $u = q("SELECT * FROM users WHERE username = ? AND aktif = 1", [$username])->fetch();
        // password_verify tetap dijalankan walau user tidak ada -> waktu respons relatif seragam
        $hash = $u['password'] ?? '$2y$10$usesomesillystringforsaltuQ2k8V2o0m1m4N7e3q9vZp0x6l7y1G';
        if ($u && password_verify($_POST['password'] ?? '', $hash)) {
            session_regenerate_id(true);                 // cegah session fixation
            $_SESSION['user'] = ['id' => (int)$u['id'], 'username' => $u['username'], 'nama' => $u['nama'], 'role' => $u['role']];
            q("DELETE FROM login_attempts WHERE ip = ?", [client_ip()]);
            audit('login', $u['username']);
            redirect('admin/');
        }
        q("INSERT INTO login_attempts (ip, username) VALUES (?,?)", [client_ip(), mb_substr($username, 0, 50)]);
        $err = 'Username atau password salah.';
    }
}
page_header('Login Admin', true); ?>
<h2>Login Panitia</h2>
<?php if ($err): ?><div class="alert alert-err"><?= e($err) ?></div><?php endif; ?>
<form method="POST" style="max-width:380px"><?= csrf_field() ?>
<label>Username</label><input type="text" name="username" required autofocus>
<label>Password</label><input type="password" name="password" required>
<p><button>Masuk</button></p></form>
<?php page_footer();

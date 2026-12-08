<?php
require __DIR__ . '/../includes/bootstrap.php';
$me = require_login(['superadmin']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $aksi = $_POST['aksi'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    try {
        if ($aksi === 'tambah') {
            $un = trim($_POST['username'] ?? ''); $pw = $_POST['password'] ?? '';
            if (!preg_match('/^[a-z0-9_]{3,30}$/', $un)) throw new RuntimeException('Username 3–30 karakter (huruf kecil, angka, _).');
            if (strlen($pw) < 8) throw new RuntimeException('Password minimal 8 karakter.');
            if (!in_array($_POST['role'] ?? '', ['superadmin', 'panitia', 'keuangan'], true)) throw new RuntimeException('Peran tidak valid.');
            q("INSERT INTO users (nama, username, password, role) VALUES (?,?,?,?)", [trim($_POST['nama']), $un, password_hash($pw, PASSWORD_DEFAULT), $_POST['role']]);
            audit('user_tambah', $un); flash('ok', 'Pengguna ditambahkan.');
        } elseif ($aksi === 'toggle') {
            if ($id === $me['id']) throw new RuntimeException('Tidak bisa menonaktifkan akun sendiri.');
            q("UPDATE users SET aktif = 1 - aktif WHERE id = ?", [$id]); audit('user_toggle', (string)$id); flash('ok', 'Status diubah.');
        } elseif ($aksi === 'reset') {
            $pw = $_POST['password'] ?? '';
            if (strlen($pw) < 8) throw new RuntimeException('Password baru minimal 8 karakter.');
            q("UPDATE users SET password = ? WHERE id = ?", [password_hash($pw, PASSWORD_DEFAULT), $id]); audit('user_reset', (string)$id); flash('ok', 'Password diganti.');
        }
    } catch (RuntimeException $ex) { flash('err', $ex->getMessage()); }
    catch (PDOException $ex) { flash('err', 'Username sudah dipakai.'); }
    redirect('admin/pengguna.php');
}
$rows = q("SELECT * FROM users ORDER BY id")->fetchAll();
page_header('Pengguna', true); ?>
<h2>Kelola Pengguna &amp; Peran</h2>
<div class="alert alert-info"><b>superadmin</b>: semua menu · <b>panitia</b>: pendaftar, verifikasi, seleksi, ekspor · <b>keuangan</b>: dashboard &amp; pembayaran.</div>
<div class="wrap"><table><tr><th>Nama</th><th>Username</th><th>Peran</th><th>Aktif</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['nama']) ?></td><td><?= e($r['username']) ?></td><td><?= e($r['role']) ?></td><td><?= $r['aktif'] ? 'ya' : 'tidak' ?></td>
<td><form method="POST" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><button name="aksi" value="toggle" class="btn-kecil btn-abu">Aktif/Nonaktif</button></form>
<form method="POST" class="inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="password" name="password" placeholder="password baru" style="width:130px"><button name="aksi" value="reset" class="btn-kecil">Reset</button></form></td></tr><?php endforeach; ?></table></div>
<h3>Tambah Pengguna</h3>
<form method="POST" class="row2"><?= csrf_field() ?><input type="hidden" name="aksi" value="tambah">
<div><label>Nama</label><input type="text" name="nama" required></div><div><label>Username</label><input type="text" name="username" required></div>
<div><label>Password (min 8)</label><input type="password" name="password" required></div>
<div><label>Peran</label><select name="role"><option>panitia</option><option>keuangan</option><option>superadmin</option></select></div>
<div><button>Tambah</button></div></form>
<?php page_footer();

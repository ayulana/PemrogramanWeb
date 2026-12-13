<?php
require __DIR__ . '/koneksi.php';
$s = wajib_level('admin');

$flash = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['aksi'] ?? '') === 'tambah_akun') {
    if (!csrf_valid()) {
        $flash = ['err', 'Token formulir tidak valid, muat ulang halaman.'];
    } else {
        $nama  = trim($_POST['nama_lengkap'] ?? '');
        $user  = trim($_POST['username'] ?? '');
        $pass  = (string)($_POST['password'] ?? '');
        $level = $_POST['level'] ?? '';
        if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100)            $flash = ['err', 'Nama lengkap harus 3–100 karakter.'];
        elseif (!preg_match('/^[A-Za-z0-9_]{3,30}$/', $user))          $flash = ['err', 'Username 3–30 karakter: huruf, angka, atau garis bawah.'];
        elseif (strlen($pass) < 8)                                     $flash = ['err', 'Password minimal 8 karakter.'];
        elseif (!isset(HALAMAN_LEVEL[$level]))                         $flash = ['err', 'Level tidak valid.'];
        else {
            try {
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $st = mysqli_prepare($koneksi, "INSERT INTO akun (nama_lengkap, username, password, level) VALUES (?,?,?,?)");
                mysqli_stmt_bind_param($st, 'ssss', $nama, $user, $hash, $level);
                mysqli_stmt_execute($st);
                $flash = ['ok', "Akun $user (" . NAMA_LEVEL[$level] . ') berhasil ditambahkan.'];
            } catch (mysqli_sql_exception $e) {
                $flash = ['err', $e->getCode() === 1062 ? 'Username sudah dipakai.' : 'Gagal menyimpan akun.'];
            }
        }
    }
}

$stat  = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) total, SUM(status='menunggu_pembayaran') menunggu, SUM(status='terbayar') terbayar, SUM(status='terverifikasi') verif FROM pendaftar"));
$akun  = mysqli_query($koneksi, "SELECT id, nama_lengkap, username, level, aktif, dibuat FROM akun ORDER BY FIELD(level,'admin','pegawai','pengurus'), id");
kepala_halaman('Halaman Admin', $s); ?>
<h2>Dashboard Admin</h2>
<p>Selamat datang, <b><?= h($s['nama']) ?></b>. Admin memiliki akses penuh: ringkasan data dan pengelolaan akun.</p>
<?php if ($flash): ?><div class="alert <?= $flash[0] ?>"><?= h($flash[1]) ?></div><?php endif; ?>

<div class="grid">
  <div class="card"><b><?= (int)$stat['total'] ?></b>Total pendaftar</div>
  <div class="card"><b><?= (int)$stat['menunggu'] ?></b>Menunggu pembayaran</div>
  <div class="card"><b><?= (int)$stat['terbayar'] ?></b>Perlu verifikasi</div>
  <div class="card"><b><?= (int)$stat['verif'] ?></b>Terverifikasi</div>
</div>

<h3>Daftar Akun</h3>
<div class="wrap"><table>
<tr><th>#</th><th>Nama Lengkap</th><th>Username</th><th>Level</th><th>Status</th><th>Dibuat</th></tr>
<?php while ($a = mysqli_fetch_assoc($akun)): ?>
<tr><td><?= (int)$a['id'] ?></td><td><?= h($a['nama_lengkap']) ?></td><td><?= h($a['username']) ?></td>
<td><em class="lv lv-<?= h($a['level']) ?>"><?= h(NAMA_LEVEL[$a['level']]) ?></em></td><td><?= $a['aktif'] ? 'Aktif' : 'Nonaktif' ?></td><td><?= h($a['dibuat']) ?></td></tr>
<?php endwhile; ?>
</table></div>

<h3>Tambah Akun Baru</h3>
<form method="POST" class="form-akun">
  <input type="hidden" name="aksi" value="tambah_akun">
  <input type="hidden" name="csrf" value="<?= h(csrf_token()) ?>">
  <div><label>Nama Lengkap</label><input type="text" name="nama_lengkap" required></div>
  <div><label>Username</label><input type="text" name="username" required pattern="[A-Za-z0-9_]{3,30}"></div>
  <div><label>Password (min. 8)</label><input type="password" name="password" required minlength="8"></div>
  <div><label>Level</label><select name="level"><?php foreach (NAMA_LEVEL as $k => $v) echo '<option value="' . h($k) . '">' . h($v) . '</option>'; ?></select></div>
  <div><button type="submit">Simpan Akun</button></div>
</form>
<?php kaki_halaman();
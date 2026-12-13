<?php
function page_header(string $title, bool $admin = false): void {
    global $config;
    $u = auth_user();
    $f = flash();
    ?><!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> — PPDB <?= e($config['sekolah']) ?></title>
<link rel="stylesheet" href="<?= url('assets/style.css') ?>"></head><body>
<header><a class="brand" href="<?= url($admin ? 'admin/' : '') ?>">🎓 PPDB <?= e($config['sekolah']) ?><?= $admin ? ' · Admin' : '' ?></a>
<nav>
<?php if ($admin && $u): $r = $u['role']; ?>
  <a href="<?= url('admin/') ?>">Dashboard</a>
  <?php if (in_array($r, ['superadmin','panitia'])): ?><a href="<?= url('admin/pendaftar.php') ?>">Pendaftar</a><a href="<?= url('admin/seleksi.php') ?>">Seleksi</a><a href="<?= url('admin/export.php') ?>">Ekspor CSV</a><a href="<?= url('admin/laporan.php') ?>">Laporan PDF</a><?php endif; ?>
  <?php if (in_array($r, ['superadmin','keuangan'])): ?><a href="<?= url('admin/pembayaran.php') ?>">Pembayaran</a><?php endif; ?>
  <?php if ($r === 'superadmin'): ?><a href="<?= url('admin/jurusan.php') ?>">Jurusan</a><a href="<?= url('admin/gelombang.php') ?>">Gelombang</a><a href="<?= url('admin/pengguna.php') ?>">Pengguna</a><a href="<?= url('admin/log.php') ?>">Log</a><?php endif; ?>
  <a href="<?= url('admin/logout.php') ?>">Keluar (<?= e($u['username']) ?>)</a>
<?php elseif (!$admin): ?>
  <a href="<?= url('') ?>">Beranda</a><a href="<?= url('daftar.php') ?>">Daftar</a><a href="<?= url('cek-status.php') ?>">Cek Status</a>
<?php endif; ?>
</nav></header><main>
<?php if ($f): ?><div class="alert alert-<?= e($f[0]) ?>"><?= e($f[1]) ?></div><?php endif;
}
function page_footer(): void { ?></main><footer>© <?= date('Y') ?> PPDB Online — dibuat untuk latihan PHP Native + MySQL</footer><script src="<?= url('assets/app.js') ?>"></script></body></html><?php }
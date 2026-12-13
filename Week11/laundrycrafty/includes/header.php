<?php
$u = user();
$cur = basename($_SERVER['PHP_SELF']);
function nav_item(string $file, string $label, string $cur): string
{
    $a = $cur === $file ? ' active' : '';
    return '<li class="nav-item"><a class="nav-link' . $a . '" href="' . $file . '">' . $label . '</a></li>';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($judul ?? 'LaundryCrafty') ?> - LaundryCrafty</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f4f6fb; }
    .navbar-brand { font-weight:700; letter-spacing:.3px; }
    .card { border:0; box-shadow:0 2px 10px rgba(30,40,90,.07); border-radius:.9rem; }
    .stat { font-size:1.9rem; font-weight:700; }
    @media print { .no-print { display:none !important; } body { background:#fff; } .card { box-shadow:none; } }
  </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary no-print">
  <div class="container">
    <a class="navbar-brand" href="index.php">🧺 LaundryCrafty</a>
    <?php if ($u): ?>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="nav">
      <ul class="navbar-nav me-auto">
        <?php if ($u['role'] === 'pelanggan'): ?>
          <?= nav_item('portal.php', 'Cucian Saya', $cur) ?>
        <?php else: ?>
          <?= nav_item('index.php', 'Dashboard', $cur) ?>
          <?= nav_item('pelanggan.php', 'Pelanggan', $cur) ?>
          <?= nav_item('transaksi.php', 'Transaksi', $cur) ?>
          <?php if ($u['role'] === 'admin'): ?>
            <?= nav_item('layanan.php', 'Layanan', $cur) ?>
            <?= nav_item('laporan.php', 'Laporan', $cur) ?>
            <?= nav_item('user.php', 'Pengguna', $cur) ?>
          <?php endif; ?>
        <?php endif; ?>
      </ul>
      <span class="navbar-text me-3 small"><?= e($u['username']) ?> <span class="badge bg-light text-primary"><?= e($u['role']) ?></span></span>
      <a class="btn btn-outline-light btn-sm" href="logout.php">Logout</a>
    </div>
    <?php endif; ?>
  </div>
</nav>
<main class="container py-4">
<?= flash_show() ?>
<?php
require 'config.php';
$in = !empty($_SESSION['user']);
$n = fn($s) => (int)q($s)->fetchColumn();
$stat = [
  ['Jenis barang', $n('SELECT COUNT(*) FROM barang'), 'bi-box-seam'],
  ['Total stok', $n('SELECT COALESCE(SUM(stok),0) FROM barang'), 'bi-stack'],
  ['Kategori', $n('SELECT COUNT(*) FROM kategori'), 'bi-tags'],
  ['Supplier', $n('SELECT COUNT(*) FROM supplier'), 'bi-truck'],
  ['Transaksi', $n('SELECT COUNT(*) FROM transaksi'), 'bi-arrow-left-right'],
];
$low = $n('SELECT COUNT(*) FROM barang WHERE stok<=stok_min');
$bar = q('SELECT nama,stok,stok_min,satuan FROM barang ORDER BY stok/GREATEST(stok_min,1) LIMIT 4')->fetchAll();
$rs = restock(3);
$rn = count(restock());
$names = array_column(q('SELECT nama FROM barang ORDER BY nama LIMIT 12')->fetchAll(), 'nama');
$warn = $bar[0] ?? null;
$cta = $in ? ['index.php', 'Buka Dashboard', 'bi-speedometer2'] : ['login.php', 'Masuk ke Sistem', 'bi-box-arrow-in-right'];
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>SIMATK - Sistem Informasi Manajemen Inventaris ATK</title>
<meta name="description" content="SIMATK memantau stok alat tulis kantor secara real time, memberi peringatan stok menipis, dan merekomendasikan restock otomatis.">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/style.css" rel="stylesheet"><link href="assets/landing.css" rel="stylesheet"></head>
<body class="lp">

<nav class="navbar navbar-expand-lg lp-nav fixed-top" id="nav"><div class="container">
  <a class="navbar-brand" href="#beranda"><span class="logo"><i class="bi bi-pencil-fill"></i></span>SIMATK</a>
  <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nv" aria-label="Menu"><i class="bi bi-list"></i></button>
  <div class="collapse navbar-collapse" id="nv">
    <ul class="navbar-nav mx-auto gap-lg-2">
      <li class="nav-item"><a class="nav-link" href="#beranda">Beranda</a></li>
      <li class="nav-item"><a class="nav-link" href="#fitur">Fitur</a></li>
      <li class="nav-item"><a class="nav-link" href="#alur">Cara Kerja</a></li>
      <li class="nav-item"><a class="nav-link" href="#kondisi">Kondisi Stok</a></li>
      <li class="nav-item"><a class="nav-link" href="#peran">Peran</a></li>
    </ul>
    <a href="<?= $cta[0] ?>" class="btn btn-peach rounded-pill px-4 fw-bold"><i class="bi <?= $cta[2] ?> me-1"></i><?= $in ? 'Dashboard' : 'Masuk' ?></a>
  </div></div></nav>

<header class="hero" id="beranda">
  <span class="blob b1"></span><span class="blob b2"></span><span class="blob b3"></span>
  <div class="container position-relative">
    <div class="row align-items-center g-5">
      <div class="col-lg-6">
        <span class="pill reveal"><i class="bi bi-stars"></i> Inventaris ATK yang lebih cerdas</span>
        <h1 class="reveal d1">Stok ATK terkendali,<br><span class="grad">tanpa tebak&#8209;tebakan.</span></h1>
        <p class="lead reveal d2">SIMATK memantau persediaan alat tulis kantor secara real time, memberi peringatan sebelum barang habis, dan menghitung rekomendasi pembelian ulang secara otomatis.</p>
        <div class="d-flex flex-wrap gap-3 reveal d3">
          <a href="<?= $cta[0] ?>" class="btn btn-peach btn-lg rounded-pill px-4 fw-bold shadow-glow"><i class="bi <?= $cta[2] ?> me-2"></i><?= $cta[1] ?></a>
          <a href="#fitur" class="btn btn-ghost btn-lg rounded-pill px-4">Jelajahi fitur <i class="bi bi-arrow-down ms-1"></i></a>
        </div>
        <div class="trust reveal d4">
          <span><i class="bi bi-shield-lock-fill"></i> Login aman</span>
          <span><i class="bi bi-bar-chart-fill"></i> Grafik real time</span>
          <span><i class="bi bi-phone-fill"></i> Responsif</span>
        </div>
      </div>

      <div class="col-lg-6 reveal d2">
        <div class="mock" id="mock">
          <div class="mock-top"><i></i><i></i><i></i><small>simatk / dashboard</small></div>
          <div class="mock-body">
            <div class="row g-2 mb-2">
              <div class="col-4"><div class="mini g"><small>Jenis Barang</small><b data-count="<?= $stat[0][1] ?>">0</b><small>jenis terdaftar</small></div></div>
              <div class="col-4"><div class="mini"><small>Total Stok</small><b data-count="<?= $stat[1][1] ?>">0</b><small>unit tersedia</small></div></div>
              <div class="col-4"><div class="mini p"><small>Menipis</small><b data-count="<?= $low ?>">0</b><small>perlu tindakan</small></div></div>
            </div>
            <div class="mini-chart">
              <div class="d-flex justify-content-between small mb-1"><b>Ringkasan stok</b><span class="text-muted">Hari ini</span></div>
              <?php foreach ($bar as $r): $pct = min(100, round($r['stok'] / max(1, $r['stok_min'] * 3) * 100)); ?>
              <div class="mc-row"><span><?= e($r['nama']) ?></span><div class="track"><div class="fill <?= $r['stok'] <= $r['stok_min'] ? 'warn' : '' ?>" data-w="<?= max(6, $pct) ?>"></div></div><em><?= (int)$r['stok'] ?></em></div>
              <?php endforeach; ?>
            </div>
          </div>
          <?php if ($warn && $warn['stok'] <= $warn['stok_min']): ?>
          <div class="float-card f1"><span class="ic danger"><i class="bi bi-exclamation-triangle-fill"></i></span><div><b>Stok menipis</b><small><?= e($warn['nama']) ?> sisa <?= (int)$warn['stok'] ?> <?= e($warn['satuan']) ?></small></div></div>
          <?php endif; ?>
          <?php if ($rs): ?>
          <div class="float-card f2"><span class="ic ok"><i class="bi bi-cart-plus-fill"></i></span><div><b>Saran restock</b><small>+<?= (int)$rs[0]['saran'] ?> <?= e($rs[0]['satuan']) ?> <?= e($rs[0]['nama']) ?></small></div></div>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
  <a href="#statistik" class="scroll-hint" aria-label="Gulir ke bawah"><i class="bi bi-chevron-double-down"></i></a>
</header>

<?php if ($names): ?>
<div class="marquee" aria-hidden="true"><div class="mq-track">
  <?php for ($k = 0; $k < 2; $k++) foreach ($names as $nm) echo '<span><i class="bi bi-pencil-fill"></i> '.e($nm).'</span>'; ?>
</div></div>
<?php endif; ?>

<section class="stats" id="statistik"><div class="container"><div class="row g-3 justify-content-center">
  <?php foreach ($stat as $i => [$l, $v, $ic]): ?>
  <div class="col-6 col-md-4 col-lg reveal d<?= $i % 4 ?>"><div class="stat-tile"><i class="bi <?= $ic ?>"></i><b data-count="<?= $v ?>">0</b><small><?= e($l) ?></small></div></div>
  <?php endforeach; ?>
</div></div></section>

<section class="sec" id="fitur"><div class="container">
  <div class="sec-head reveal"><span class="eyebrow">Fitur Unggulan</span><h2>Fitur untuk memudahkan pengelolaan<br>stok setiap barang</h2></div>
  <div class="row g-4">
    <?php foreach ([
      ['bi-box-seam','Kelola Barang','Kelola barang, kategori, dan supplier lengkap dengan validasi serta foto produk.','m'],
      ['bi-bell-fill','Peringatan Stok','Notifikasi otomatis muncul saat persediaan menyentuh batas minimum.','p'],
      ['bi-magic','Rekomendasi Restock','Dihitung berdasarkan stok minimum dan pemakaian 30 hari terakhir.','m'],
      ['bi-graph-up-arrow','Grafik Interaktif','Pantau stok, kategori, dan pergerakan barang.','p'],
      ['bi-clock-history','Riwayat Transaksi','Catatan stok masuk dan keluar dilengkapi informasi petugas dan waktu.','m'],
      ['bi-file-earmark-spreadsheet','Import &amp; Export CSV','Pemindahan data barang dan riwayat dari dan ke Excel.','p'],
    ] as $i => [$ic, $t, $d, $c]): ?>
    <div class="col-md-6 col-lg-4 reveal d<?= $i % 3 ?>"><div class="feat tilt <?= $c ?>"><span class="fi"><i class="bi <?= $ic ?>"></i></span><h3><?= $t ?></h3><p><?= $d ?></p></div></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="sec alt" id="alur"><div class="container">
  <div class="sec-head reveal"><span class="eyebrow">Cara Kerja</span><h2>Dari pencatatan sampai keputusan,<br>dalam empat langkah</h2></div>
  <div class="steps">
    <?php foreach ([
      ['Masuk','Login sebagai admin atau staf sesuai peran masing-masing.','bi-person-lock'],
      ['Catat','Input stok masuk dan keluar tanpa risiko stok minus.','bi-pencil-square'],
      ['Pantau','Lihat stok, grafik, dan peringatan secara langsung.','bi-eye'],
      ['Restock','Ikuti saran jumlah pembelian ulang dari sistem.','bi-bag-check'],
    ] as $i => [$t, $d, $ic]): ?>
    <div class="step reveal d<?= $i ?>"><span class="num"><?= $i + 1 ?></span><span class="si"><i class="bi <?= $ic ?>"></i></span><h3><?= $t ?></h3><p><?= $d ?></p></div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="sec" id="kondisi"><div class="container">
  <div class="sec-head reveal"><span class="eyebrow">Data Inventaris</span><h2>Kondisi stok saat ini</h2><p>Cuplikan data dari sistem. Masuk untuk melihat informasi selengkapnya.</p></div>
  <div class="row g-4">
    <div class="col-lg-7 reveal"><div class="card card-body glass-card h-100">
      <h3 class="h6 fw-bold mb-3"><i class="bi bi-bar-chart-steps me-2"></i>Barang dengan stok terendah<small class="d-block fw-normal text-muted mt-1">Diperbarui beberapa detik lalu</small></h3>
      <?php foreach ($bar as $r): $pct = min(100, round($r['stok'] / max(1, $r['stok_min'] * 3) * 100)); $w = $r['stok'] <= $r['stok_min']; ?>
      <div class="stock-item">
        <div class="d-flex justify-content-between"><span class="fw-semibold"><?= e($r['nama']) ?></span><span class="badge <?= $w ? 'text-bg-danger' : 'text-bg-success' ?>"><?= $w ? 'Menipis' : 'Aman' ?></span></div>
        <div class="track lg"><div class="fill <?= $w ? 'warn' : '' ?>" data-w="<?= max(4, $pct) ?>"></div></div>
        <small class="text-muted">stok <?= (int)$r['stok'] ?> <?= e($r['satuan']) ?> &middot; minimum <?= (int)$r['stok_min'] ?></small>
      </div>
      <?php endforeach; if (!$bar) echo '<p class="text-muted mb-0">Belum ada data barang.</p>'; ?>
    </div></div>
    <div class="col-lg-5 reveal d1"><div class="card card-body restock-card h-100">
      <small class="text-uppercase fw-bold opacity-75 mb-2">Rekomendasi</small>
      <h3 class="h4 fw-bold mb-2"><?= $rn ? 'Waktunya restock' : 'Stok masih aman' ?></h3>
      <?php if ($rn): ?><p class="opacity-75 mb-3"><?= $rn ?> barang perlu segera dipesan agar operasional tetap berjalan.</p><?php endif; ?>
      <?php foreach ($rs as $r): ?>
      <div class="d-flex justify-content-between align-items-center py-2 rk"><span><?= e($r['nama']) ?><br><small><?= e($r['sn']) ?></small></span><span class="badge rounded-pill text-bg-light">+<?= (int)$r['saran'] ?> <?= e($r['satuan']) ?></span></div>
      <?php endforeach; if (!$rs) echo '<p class="mb-0 opacity-75">Semua stok aman. Tidak ada yang perlu dibeli.</p>'; ?>
      <a href="<?= $cta[0] ?>" class="btn btn-peach rounded-pill fw-bold mt-auto align-self-start mt-4">Lihat rekomendasi <i class="bi bi-arrow-right"></i></a>
    </div></div>
  </div>
</div></section>

<section class="sec alt" id="peran"><div class="container">
  <div class="sec-head reveal"><span class="eyebrow">Hak Akses</span><h2>Dua peran, satu sistem yang rapi</h2><p>Setiap pengguna mendapat akses sesuai tanggung jawabnya agar data tetap aman.</p></div>
  <div class="row g-4 justify-content-center">
    <div class="col-md-6 col-lg-5 reveal"><div class="role admin"><span class="ri"><i class="bi bi-shield-fill-check"></i></span><small class="d-block text-uppercase fw-bold opacity-75">Akses sebagai</small><h3>Admin</h3>
      <ul><li>Kelola barang, kategori, dan supplier</li><li>Import CSV dan export data</li><li>Kelola pengguna</li><li>Akses seluruh fitur staf</li></ul></div></div>
    <div class="col-md-6 col-lg-5 reveal d1"><div class="role"><span class="ri"><i class="bi bi-person-badge-fill"></i></span><small class="d-block text-uppercase fw-bold opacity-75">Akses sebagai</small><h3>Staf</h3>
      <ul><li>Melihat seluruh data barang</li><li>Mencatat stok masuk dan keluar</li><li>Melihat riwayat dan restock</li><li>Memantau ringkasan dashboard</li></ul></div></div>
  </div>
  <div class="secure reveal">
    <?php foreach ([['bi-shield-check','Data terenkripsi'],['bi-shield-check','Akses berbasis peran'],['bi-shield-check','Sesi terlindungi'],['bi-shield-check','Validasi data']] as [$ic, $t]) echo "<span><i class='bi $ic'></i>$t</span>"; ?>
  </div>
</div></section>

<section class="cta-sec"><div class="container"><div class="cta-box reveal">
  <span class="blob b1"></span><span class="blob b2"></span>
  <span class="pill position-relative"><i class="bi bi-stars"></i> Mulai lebih teratur</span>
  <h2>Siap merapikan stok ATK kantor?</h2><p>Masuk sekarang dan mulai pantau seluruh persediaan dalam hitungan menit.</p>
  <a href="<?= $cta[0] ?>" class="btn btn-peach btn-lg rounded-pill px-5 fw-bold shadow-glow"><i class="bi <?= $cta[2] ?> me-2"></i><?= $cta[1] ?></a>
</div></div></section>

<footer class="lp-foot"><div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
  <span class="fw-bold"><span class="logo sm"><i class="bi bi-pencil-fill"></i></span> SIMATK</span>
  <small>Sistem Informasi Manajemen Inventaris ATK</small>
  <small>&copy; 2026 SIMATK</small>
</div></footer>

<button class="to-top" id="toTop" aria-label="Kembali ke atas"><i class="bi bi-arrow-up"></i></button>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/landing.js"></script>
</body></html>

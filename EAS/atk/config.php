<?php
session_start();
date_default_timezone_set('Asia/Jakarta');

$dbUrl = parse_url(getenv('DATABASE_URL'));

$db = new PDO(
    "mysql:host={$dbUrl['host']};port={$dbUrl['port']};dbname=" . ltrim($dbUrl['path'], '/') . ";charset=utf8mb4",
    rawurldecode($dbUrl['user']),
    rawurldecode($dbUrl['pass']),
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone='+07:00'"
    ]
);

$_SESSION['csrf'] ??= bin2hex(random_bytes(16));
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['csrf'], $_POST['csrf'] ?? '')) exit('Sesi tidak valid, muat ulang halaman.');
function q($sql, $p = []) { global $db; $s = $db->prepare($sql); $s->execute($p); return $s; }
function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES); }
function csrf() { return '<input type="hidden" name="csrf" value="'.e($_SESSION['csrf']).'">'; }
function isAdmin() { return ($_SESSION['role'] ?? '') === 'admin'; }
function go($url, $msg) { $_SESSION['msg'] = $msg; header("Location: $url"); exit; }
function auth($admin = false) {
  if (empty($_SESSION['user'])) { header('Location: login.php'); exit; }
  if ($admin && !isAdmin()) go('index.php', 'Fitur ini khusus admin.');
}
function csv($name, $head, $rows) {
  header('Content-Type: text/csv; charset=utf-8'); header("Content-Disposition: attachment; filename=$name");
  $o = fopen('php://output', 'w'); fwrite($o, "\xEF\xBB\xBF"); fputcsv($o, $head);
  foreach ($rows as $r) fputcsv($o, array_map(fn($c) => preg_match('/^[=+\-@]/', (string)$c) ? "'$c" : $c, array_values($r)));
  exit;
}
function restock($lim = 100) {
  return q('SELECT b.*, s.nama sn, COALESCE(k.n,0) keluar30, GREATEST(b.stok_min*2, COALESCE(k.n,0)) - b.stok saran
   FROM barang b JOIN supplier s ON s.id=b.supplier_id
   LEFT JOIN (SELECT barang_id, SUM(jumlah) n FROM transaksi WHERE jenis=\'keluar\' AND tanggal>=NOW()-INTERVAL 30 DAY GROUP BY barang_id) k ON k.barang_id=b.id
   WHERE b.stok<=b.stok_min OR b.stok<COALESCE(k.n,0)/2 HAVING saran>0 ORDER BY saran DESC LIMIT '.(int)$lim)->fetchAll();
}
function head($title) { $in = !empty($_SESSION['user']); ?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= e($title) ?> - SIMATK</title>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"><link href="assets/style.css" rel="stylesheet"></head>
<body class="<?= $in ? '' : 'guest' ?>">
<?php if ($in):
  $cur = basename($_SERVER['SCRIPT_NAME']); $tt = $_GET['t'] ?? 'barang';
  $m = ['index.php'=>'Dashboard','data.php?t=barang'=>'Barang','data.php?t=kategori'=>'Kategori','data.php?t=supplier'=>'Supplier','stok.php'=>'Catat Stok','riwayat.php'=>'Riwayat Stok','restock.php'=>'Rekomendasi Restock'];
  if (isAdmin()) $m['users.php'] = 'Pengguna';
  $low = q('SELECT COUNT(*) FROM barang WHERE stok<=stok_min')->fetchColumn(); ?>
<div class="app"><aside class="side" id="side"><div class="brand">SIMATK</div>
<?php foreach ($m as $u=>$l) { [$p,$qs] = array_pad(explode('?', $u), 2, ''); $on = $p === $cur && (!$qs || $qs === "t=$tt");
  echo "<a href='$u' class='".($on?'on':'')."'>$l".($p==='restock.php' && $low ? "<span class='badge text-bg-danger'>$low</span>" : '')."</a>"; } ?>
<a href="home.php" class="mt-auto border border-light border-opacity-25">&larr; Landing Page</a>
<form method="post" action="logout.php" class="mt-1"><?= csrf() ?><button class="btn btn-sm btn-outline-light w-100">Logout</button></form></aside>
<div class="content"><header class="top"><button class="btn btn-sm btn-light d-md-none" onclick="document.getElementById('side').classList.toggle('show')">Menu</button>
<h1><?= e($title) ?></h1><span class="badge rounded-pill bg-light text-dark"><?= e($_SESSION['user']) ?> (<?= e($_SESSION['role']) ?>)</span></header><main>
<?php else: echo '<main><h1 class="h2 text-white text-center mb-3 fw-bold">SIMATK</h1>'; endif;
  if (!empty($_SESSION['msg'])) { echo '<div class="alert alert-warning">'.e($_SESSION['msg']).'</div>'; unset($_SESSION['msg']); } }
function foot() { echo '</main>'.(!empty($_SESSION['user']) ? '</div></div>' : '').'<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script><script src="assets/app.js"></script></body></html>'; }

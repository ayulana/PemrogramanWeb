<?php
require 'config.php';

if (empty($_SESSION['user'])) {
    header('Location: home.php');
    exit;
}

auth();
head('Dashboard');

$n = fn($s) => (int)q($s)->fetchColumn(); $J = fn($x) => json_encode($x, JSON_HEX_TAG | JSON_HEX_AMP);
$low = $n('SELECT COUNT(*) FROM barang WHERE stok<=stok_min'); $rs = restock(5);
$bar = q('SELECT nama,stok,stok_min FROM barang ORDER BY stok-stok_min LIMIT 10')->fetchAll();
$kat = q('SELECT k.nama, COALESCE(SUM(b.stok),0) n FROM kategori k LEFT JOIN barang b ON b.kategori_id=k.id GROUP BY k.id')->fetchAll();
$hari = []; for ($i = 6; $i >= 0; $i--) $hari[date('Y-m-d', strtotime("-$i day"))] = ['masuk'=>0,'keluar'=>0];
foreach (q('SELECT DATE(tanggal) d, jenis, SUM(jumlah) n FROM transaksi WHERE tanggal>=CURDATE()-INTERVAL 6 DAY GROUP BY d,jenis') as $r) if (isset($hari[$r['d']])) $hari[$r['d']][$r['jenis']] = (int)$r['n'];
if ($low) { echo '<div class="alert alert-danger"><b>Peringatan:</b> '.$low.' barang stok menipis atau habis: '.e(implode(', ', array_column(q('SELECT nama FROM barang WHERE stok<=stok_min ORDER BY stok LIMIT 5')->fetchAll(), 'nama'))).'. <a href="restock.php">Lihat rekomendasi restock</a></div>'; }
?>
<div class="row g-3 mb-3">
<?php foreach ([['Jenis barang',$n('SELECT COUNT(*) FROM barang'),'g'],['Total stok',$n('SELECT COALESCE(SUM(stok),0) FROM barang'),''],['Stok menipis',$low,'p'],['Stok habis',$n('SELECT COUNT(*) FROM barang WHERE stok=0'),'']] as [$l,$v,$c])
  echo "<div class='col-6 col-lg-3'><div class='card stat $c'><small>$l</small><b>$v</b></div></div>"; ?>
</div><div class="row g-3 mb-3">
<div class="col-lg-8"><div class="card card-body"><h2 class="h6 fw-bold">Stok vs minimum (10 barang terendah)</h2><div class="ch"><canvas id="cBar"></canvas></div></div></div>
<div class="col-lg-4"><div class="card card-body"><h2 class="h6 fw-bold">Stok per kategori</h2><div class="ch"><canvas id="cKat"></canvas></div></div></div>
<div class="col-lg-7"><div class="card card-body"><h2 class="h6 fw-bold">Pergerakan stok 7 hari</h2><div class="ch"><canvas id="cHr"></canvas></div></div></div>
<div class="col-lg-5"><div class="card card-body"><h2 class="h6 fw-bold">Rekomendasi restock</h2>
<?php foreach ($rs as $r) echo '<div class="d-flex justify-content-between border-bottom py-2"><span>'.e($r['nama']).'<br><small class="text-muted">stok '.$r['stok'].' / min '.$r['stok_min'].'</small></span><span class="badge text-bg-warning align-self-center">+'.$r['saran'].' '.e($r['satuan']).'</span></div>';
if (!$rs) echo '<p class="text-muted mb-0">Semua stok aman.</p>'; ?></div></div>
<div class="col-12"><div class="card card-body"><h2 class="h6 fw-bold">Aktivitas terbaru</h2>
<?php foreach (q('SELECT t.*,b.nama FROM transaksi t JOIN barang b ON b.id=t.barang_id ORDER BY t.id DESC LIMIT 6') as $r)
  echo '<div class="py-1 border-bottom"><span class="badge '.($r['jenis']==='masuk'?'text-bg-success':'text-bg-danger').'">'.e($r['jenis']).'</span> '.e($r['user']).': '.e($r['nama']).' x'.$r['jumlah'].' <small class="text-muted">'.e($r['tanggal']).'</small></div>'; ?></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const $ = i => document.getElementById(i), C = ['#59171b','#985f58','#d2b6a5','#fed7b8','#633a2c','#2e0b0e'], o = {maintainAspectRatio:false};
Chart.defaults.font.family = "'Plus Jakarta Sans',sans-serif";
new Chart($('cBar'), {type:'bar', data:{labels:<?= $J(array_column($bar,'nama')) ?>, datasets:[{label:'Stok', data:<?= $J(array_map('intval',array_column($bar,'stok'))) ?>, backgroundColor:'#59171b', borderRadius:6},{label:'Minimum', data:<?= $J(array_map('intval',array_column($bar,'stok_min'))) ?>, backgroundColor:'#fed7b8', borderRadius:6}]}, options:o});
new Chart($('cKat'), {type:'doughnut', data:{labels:<?= $J(array_column($kat,'nama')) ?>, datasets:[{data:<?= $J(array_map('intval',array_column($kat,'n'))) ?>, backgroundColor:C, borderWidth:0}]}, options:o});
new Chart($('cHr'), {type:'line', data:{labels:<?= $J(array_keys($hari)) ?>, datasets:[{label:'Masuk', data:<?= $J(array_column($hari,'masuk')) ?>, borderColor:'#985f58', backgroundColor:'#fed7b877', fill:true, tension:.4},{label:'Keluar', data:<?= $J(array_column($hari,'keluar')) ?>, borderColor:'#59171b', backgroundColor:'#59171b22', fill:true, tension:.4}]}, options:o});
</script>
<?php foot();

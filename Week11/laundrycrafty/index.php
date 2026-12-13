<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin', 'kasir');

$jml_pelanggan = (int)$db->query('SELECT COUNT(*) FROM pelanggan')->fetch_row()[0];
$jml_transaksi = (int)$db->query('SELECT COUNT(*) FROM transaksi')->fetch_row()[0];
$jml_proses    = (int)$db->query("SELECT COUNT(*) FROM transaksi WHERE status='Proses'")->fetch_row()[0];
$omzet_bulan   = (int)$db->query("SELECT COALESCE(SUM(total_harga),0) FROM transaksi
                                   WHERE DATE_FORMAT(tanggal_masuk,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m')")->fetch_row()[0];

$map = [];
$res = $db->query('SELECT tanggal_masuk d, SUM(total_harga) t FROM transaksi
                   WHERE tanggal_masuk >= CURDATE() - INTERVAL 6 DAY GROUP BY tanggal_masuk');
while ($r = $res->fetch_assoc()) { $map[$r['d']] = (int)$r['t']; }
$labels = $data = [];
for ($i = 6; $i >= 0; $i--) {
    $d = date('Y-m-d', strtotime("-$i day"));
    $labels[] = date('d/m', strtotime($d));
    $data[]   = $map[$d] ?? 0;
}

// Komposisi status
$st = ['Proses' => 0, 'Selesai' => 0, 'Sudah Diambil' => 0];
$res = $db->query('SELECT status, COUNT(*) n FROM transaksi GROUP BY status');
while ($r = $res->fetch_assoc()) { $st[$r['status']] = (int)$r['n']; }

$terbaru = $db->query('SELECT t.*, p.nama, l.nama_layanan FROM transaksi t
                       JOIN pelanggan p USING(id_pelanggan) JOIN layanan l USING(id_layanan)
                       ORDER BY t.id_transaksi DESC LIMIT 5')->fetch_all(MYSQLI_ASSOC);

$judul = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>
<h4 class="mb-3">Dashboard</h4>
<div class="row g-3 mb-4">
  <div class="col-6 col-lg-3"><div class="card p-3"><div class="text-muted small">Pelanggan</div><div class="stat"><?= $jml_pelanggan ?></div></div></div>
  <div class="col-6 col-lg-3"><div class="card p-3"><div class="text-muted small">Total Transaksi</div><div class="stat"><?= $jml_transaksi ?></div></div></div>
  <div class="col-6 col-lg-3"><div class="card p-3"><div class="text-muted small">Sedang Diproses</div><div class="stat text-warning"><?= $jml_proses ?></div></div></div>
  <div class="col-6 col-lg-3"><div class="card p-3"><div class="text-muted small">Pendapatan Bulan Ini</div><div class="stat text-success fs-4"><?= rupiah($omzet_bulan) ?></div></div></div>
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-8"><div class="card p-3"><h6>Pendapatan 7 Hari Terakhir</h6><canvas id="chPendapatan" height="110"></canvas></div></div>
  <div class="col-lg-4"><div class="card p-3"><h6>Status Cucian</h6><canvas id="chStatus"></canvas></div></div>
</div>

<div class="card p-3">
  <div class="d-flex justify-content-between mb-2">
    <h6 class="mb-0">Transaksi Terbaru</h6>
    <a href="transaksi_tambah.php" class="btn btn-sm btn-primary">+ Transaksi Baru</a>
  </div>
  <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
      <thead><tr><th>#</th><th>Pelanggan</th><th>Layanan</th><th>Berat</th><th>Total</th><th>Status</th></tr></thead>
      <tbody>
      <?php foreach ($terbaru as $r): ?>
        <tr>
          <td><?= $r['id_transaksi'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['nama_layanan']) ?></td>
          <td><?= e($r['berat']) ?> kg</td><td><?= rupiah($r['total_harga']) ?></td><td><?= badge_status($r['status']) ?></td>
        </tr>
      <?php endforeach; ?>
      <?php if (!$terbaru): ?><tr><td colspan="6" class="text-center text-muted">Belum ada transaksi.</td></tr><?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?php
$extra_js = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>
new Chart(document.getElementById("chPendapatan"), {type:"bar",
  data:{labels:' . json_encode($labels) . ',datasets:[{label:"Pendapatan (Rp)",data:' . json_encode($data) . ',backgroundColor:"#0d6efd"}]},
  options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}});
new Chart(document.getElementById("chStatus"), {type:"doughnut",
  data:{labels:' . json_encode(array_keys($st)) . ',datasets:[{data:' . json_encode(array_values($st)) . ',backgroundColor:["#ffc107","#0dcaf0","#198754"]}]}});
</script>';
require __DIR__ . '/includes/footer.php';
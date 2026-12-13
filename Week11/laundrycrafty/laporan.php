<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin');

$periode = $_GET['periode'] ?? 'harian';
if (!in_array($periode, ['harian', 'mingguan', 'bulanan'], true)) $periode = 'harian';
$dari   = valid_date($_GET['dari'] ?? '')   ? $_GET['dari']   : date('Y-m-01');
$sampai = valid_date($_GET['sampai'] ?? '') ? $_GET['sampai'] : date('Y-m-d');
if ($sampai < $dari) { [$dari, $sampai] = [$sampai, $dari]; }

$grup = [
    'harian'   => ['DATE_FORMAT(tanggal_masuk,"%d/%m/%Y")', 'tanggal_masuk'],
    'mingguan' => ['CONCAT(DATE_FORMAT(MIN(tanggal_masuk),"%d/%m"), " - ", DATE_FORMAT(MAX(tanggal_masuk),"%d/%m/%Y"))', 'YEARWEEK(tanggal_masuk,1)'],
    'bulanan'  => ['DATE_FORMAT(tanggal_masuk,"%M %Y")', 'DATE_FORMAT(tanggal_masuk,"%Y-%m")'],
][$periode];

$sql = "SELECT {$grup[0]} AS label, COUNT(*) AS jumlah, SUM(berat) AS berat, SUM(total_harga) AS total
        FROM transaksi WHERE tanggal_masuk BETWEEN ? AND ?
        GROUP BY {$grup[1]} ORDER BY MIN(tanggal_masuk)";
$rows = q($db, $sql, [$dari, $sampai])->get_result()->fetch_all(MYSQLI_ASSOC);

$sum_total = array_sum(array_column($rows, 'total'));
$sum_trx   = array_sum(array_column($rows, 'jumlah'));

$judul = 'Laporan Keuangan';
require __DIR__ . '/includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Laporan Pendapatan</h4>
  <button class="btn btn-outline-secondary btn-sm no-print" onclick="window.print()">🖨 Cetak</button>
</div>
<div class="card p-3 mb-3 no-print">
  <form class="row g-2" method="get">
    <div class="col-md-3"><label class="form-label small">Periode</label>
      <select name="periode" class="form-select">
        <?php foreach (['harian', 'mingguan', 'bulanan'] as $p): ?><option value="<?= $p ?>" <?= $p === $periode ? 'selected' : '' ?>><?= ucfirst($p) ?></option><?php endforeach; ?>
      </select></div>
    <div class="col-md-3"><label class="form-label small">Dari</label><input type="date" name="dari" class="form-control" value="<?= e($dari) ?>"></div>
    <div class="col-md-3"><label class="form-label small">Sampai</label><input type="date" name="sampai" class="form-control" value="<?= e($sampai) ?>"></div>
    <div class="col-md-3 d-grid align-items-end"><button class="btn btn-primary mt-auto">Tampilkan</button></div>
  </form>
</div>

<div class="row g-3 mb-3">
  <div class="col-md-6"><div class="card p-3"><div class="text-muted small">Total Pendapatan (<?= tgl($dari) ?> - <?= tgl($sampai) ?>)</div><div class="stat text-success"><?= rupiah($sum_total) ?></div></div></div>
  <div class="col-md-6"><div class="card p-3"><div class="text-muted small">Jumlah Transaksi</div><div class="stat"><?= (int)$sum_trx ?></div></div></div>
</div>
<div class="card p-3 mb-3"><canvas id="ch" height="90"></canvas></div>
<div class="card p-3"><div class="table-responsive">
  <table class="table table-sm align-middle mb-0">
    <thead><tr><th>Periode</th><th class="text-end">Transaksi</th><th class="text-end">Berat (kg)</th><th class="text-end">Pendapatan</th></tr></thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
      <tr><td><?= e($r['label']) ?></td><td class="text-end"><?= $r['jumlah'] ?></td><td class="text-end"><?= e($r['berat']) ?></td><td class="text-end"><?= rupiah($r['total']) ?></td></tr>
    <?php endforeach; ?>
    <?php if (!$rows): ?><tr><td colspan="4" class="text-center text-muted">Tidak ada data pada rentang ini.</td></tr><?php endif; ?>
    </tbody>
    <tfoot><tr class="fw-bold"><td>Total</td><td class="text-end"><?= (int)$sum_trx ?></td><td></td><td class="text-end"><?= rupiah($sum_total) ?></td></tr></tfoot>
  </table></div></div>
<?php
$extra_js = '<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script><script>
new Chart(document.getElementById("ch"), {type:"line",
  data:{labels:' . json_encode(array_column($rows, 'label')) . ',datasets:[{label:"Pendapatan (Rp)",data:' . json_encode(array_map('intval', array_column($rows, 'total'))) . ',borderColor:"#198754",backgroundColor:"rgba(25,135,84,.15)",fill:true,tension:.3}]},
  options:{scales:{y:{beginAtZero:true}}}});
</script>';
require __DIR__ . '/includes/footer.php'; ?>
<?php
require_once __DIR__ . '/includes/auth.php';
require_role('admin', 'kasir');

$pelanggan = $db->query('SELECT id_pelanggan, nama, no_hp FROM pelanggan ORDER BY nama')->fetch_all(MYSQLI_ASSOC);
$layanan   = $db->query('SELECT * FROM layanan ORDER BY id_layanan')->fetch_all(MYSQLI_ASSOC);

$errors = [];
$old = ['id_pelanggan' => (int)($_GET['pelanggan'] ?? 0), 'id_layanan' => 0, 'berat' => '',
        'tanggal_masuk' => date('Y-m-d'), 'tanggal_selesai' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $old = [
        'id_pelanggan'    => (int)($_POST['id_pelanggan'] ?? 0),
        'id_layanan'      => (int)($_POST['id_layanan'] ?? 0),
        'berat'           => str_replace(',', '.', trim($_POST['berat'] ?? '')),
        'tanggal_masuk'   => trim($_POST['tanggal_masuk'] ?? ''),
        'tanggal_selesai' => trim($_POST['tanggal_selesai'] ?? ''),
    ];
    $p = q($db, 'SELECT id_pelanggan FROM pelanggan WHERE id_pelanggan=?', [$old['id_pelanggan']])->get_result()->fetch_assoc();
    $l = q($db, 'SELECT * FROM layanan WHERE id_layanan=?', [$old['id_layanan']])->get_result()->fetch_assoc();
    $berat = filter_var($old['berat'], FILTER_VALIDATE_FLOAT);

    if (!$p) $errors[] = 'Pilih pelanggan yang valid.';
    if (!$l) $errors[] = 'Pilih layanan yang valid.';
    if ($berat === false || $berat < 0.1 || $berat > 100) $errors[] = 'Berat harus antara 0,1 - 100 kg.';
    if (!valid_date($old['tanggal_masuk']) || !valid_date($old['tanggal_selesai'])) $errors[] = 'Format tanggal tidak valid.';
    elseif ($old['tanggal_selesai'] < $old['tanggal_masuk']) $errors[] = 'Tanggal selesai tidak boleh sebelum tanggal masuk.';

    if (!$errors) {
        $berat = round((float)$berat, 2);
        $total = (int)round($berat * $l['harga_per_kg']);   // dihitung di server (tidak percaya angka dari browser)
        $stmt = q($db, "INSERT INTO transaksi (id_pelanggan,id_layanan,tanggal_masuk,tanggal_selesai,berat,total_harga,status)
                        VALUES (?,?,?,?,?,?, 'Proses')",
                  [$old['id_pelanggan'], $old['id_layanan'], $old['tanggal_masuk'], $old['tanggal_selesai'], $berat, $total]);
        flash('success', 'Transaksi tersimpan. Total: ' . rupiah($total));
        redirect('nota.php?id=' . $stmt->insert_id);
    }
}

$judul = 'Transaksi Baru';
require __DIR__ . '/includes/header.php';
?>
<h4 class="mb-3">Transaksi Baru</h4>
<div class="row"><div class="col-lg-7">
<div class="card p-4">
  <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2 small mb-2"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post" class="needs-validation" novalidate id="fTrx">
    <?= csrf_field() ?>
    <div class="mb-3">
      <label class="form-label">Pelanggan <a class="small ms-2" href="pelanggan.php">+ pelanggan baru</a></label>
      <select name="id_pelanggan" class="form-select" required>
        <option value="">-- pilih pelanggan --</option>
        <?php foreach ($pelanggan as $p): ?>
          <option value="<?= $p['id_pelanggan'] ?>" <?= $p['id_pelanggan'] == $old['id_pelanggan'] ? 'selected' : '' ?>><?= e($p['nama']) ?> (<?= e($p['no_hp']) ?>)</option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback">Pilih pelanggan.</div>
    </div>
    <div class="mb-3">
      <label class="form-label">Jenis Layanan</label>
      <select name="id_layanan" id="layanan" class="form-select" required>
        <option value="">-- pilih layanan --</option>
        <?php foreach ($layanan as $l): ?>
          <option value="<?= $l['id_layanan'] ?>" data-harga="<?= $l['harga_per_kg'] ?>" data-hari="<?= $l['estimasi_hari'] ?>"
            <?= $l['id_layanan'] == $old['id_layanan'] ? 'selected' : '' ?>><?= e($l['nama_layanan']) ?> - <?= rupiah($l['harga_per_kg']) ?>/kg</option>
        <?php endforeach; ?>
      </select>
      <div class="invalid-feedback">Pilih layanan.</div>
    </div>
    <div class="row">
      <div class="col-md-4 mb-3"><label class="form-label">Berat (kg)</label>
        <input type="number" step="0.1" min="0.1" max="100" name="berat" id="berat" class="form-control" required value="<?= e($old['berat']) ?>">
        <div class="invalid-feedback">Isi berat 0,1 - 100 kg.</div></div>
      <div class="col-md-4 mb-3"><label class="form-label">Tanggal Masuk</label>
        <input type="date" name="tanggal_masuk" id="masuk" class="form-control" required value="<?= e($old['tanggal_masuk']) ?>"></div>
      <div class="col-md-4 mb-3"><label class="form-label">Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" id="selesai" class="form-control" required value="<?= e($old['tanggal_selesai']) ?>"></div>
    </div>
    <div class="alert alert-info d-flex justify-content-between mb-3">
      <span>Estimasi total harga</span><strong id="total">Rp 0</strong>
    </div>
    <button class="btn btn-primary">Simpan Transaksi</button>
    <a href="transaksi.php" class="btn btn-light">Batal</a>
  </form>
</div></div></div>
<?php
$extra_js = <<<'JS'
<script>
const $ = id => document.getElementById(id);
function hitung() {
  const opt = $('layanan').selectedOptions[0];
  const harga = +(opt?.dataset.harga || 0), berat = parseFloat($('berat').value) || 0;
  $('total').textContent = 'Rp ' + Math.round(harga * berat).toLocaleString('id-ID');
}
function isiSelesai() {          // tanggal selesai otomatis = tanggal masuk + estimasi hari layanan
  const opt = $('layanan').selectedOptions[0];
  if (!opt || !opt.dataset.hari || !$('masuk').value) return;
  const d = new Date($('masuk').value); d.setDate(d.getDate() + (+opt.dataset.hari));
  $('selesai').value = d.toISOString().slice(0, 10);
  $('selesai').min = $('masuk').value;
}
$('layanan').addEventListener('change', () => { isiSelesai(); hitung(); });
$('masuk').addEventListener('change', isiSelesai);
$('berat').addEventListener('input', hitung);
if (!$('selesai').value) isiSelesai();
hitung();
</script>
JS;
require __DIR__ . '/includes/footer.php'; ?>
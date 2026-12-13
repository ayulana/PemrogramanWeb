<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin', 'panitia']);
$jur = q("SELECT id, kode, nama FROM jurusan WHERE aktif = 1 ORDER BY kode")->fetchAll();
$total = (int)q("SELECT COUNT(*) c FROM pendaftar")->fetch()['c'];
page_header('Laporan PDF', true); ?>
<h2>Laporan PDF Data Pendaftar</h2>
<p>Pilih filter lalu cetak. Saat ini ada <b><?= $total ?></b> pendaftar di database.</p>
<form method="GET" action="<?= url('admin/laporan_pdf.php') ?>" target="_blank" class="row2" style="align-items:end">
 <div><label>Jurusan</label><select name="jurusan"><option value="0">Semua jurusan</option>
  <?php foreach ($jur as $j) echo '<option value="' . (int)$j['id'] . '">' . e($j['kode'] . ' — ' . $j['nama']) . '</option>'; ?></select></div>
 <div><label>Status</label><select name="status"><option value="">Semua status</option>
  <?php foreach (STATUS_LABEL as $k => $l) echo '<option value="' . e($k) . '">' . e($l) . '</option>'; ?></select></div>
 <div style="margin-top:14px">
  <button type="submit">📄 Tampilkan PDF</button>
  <button type="submit" name="unduh" value="1" class="btn-hijau">⬇️ Unduh PDF</button>
 </div>
</form>
<?php page_footer();
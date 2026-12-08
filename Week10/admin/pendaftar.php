<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin', 'panitia']);
$perPage = 15;
$page = max(1, (int)($_GET['page'] ?? 1));
$where = ['1=1']; $par = [];
if (($qs = trim($_GET['q'] ?? '')) !== '') { $where[] = '(p.nama LIKE ? OR p.no_pendaftaran LIKE ? OR p.nik LIKE ?)'; array_push($par, "%$qs%", "%$qs%", "%$qs%"); }
if (!empty($_GET['status']) && isset(STATUS_LABEL[$_GET['status']])) { $where[] = 'p.status = ?'; $par[] = $_GET['status']; }
if (!empty($_GET['jurusan'])) { $where[] = 'p.jurusan_id = ?'; $par[] = (int)$_GET['jurusan']; }
$w = implode(' AND ', $where);
$total = (int)q("SELECT COUNT(*) c FROM pendaftar p WHERE $w", $par)->fetch()['c'];
$pages = max(1, (int)ceil($total / $perPage));
$page = min($page, $pages);
$st = db()->prepare("SELECT p.*, j.kode FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id WHERE $w ORDER BY p.id DESC LIMIT $perPage OFFSET " . (($page - 1) * $perPage));
$st->execute($par);
$rows = $st->fetchAll();
$jur = q("SELECT id, kode FROM jurusan")->fetchAll();
$qsBase = http_build_query(array_filter(['q' => $qs, 'status' => $_GET['status'] ?? '', 'jurusan' => $_GET['jurusan'] ?? '']));
page_header('Data Pendaftar', true); ?>
<h2>Data Pendaftar (<?= $total ?>)</h2>
<form method="GET" class="row2" style="grid-template-columns:2fr 1fr 1fr auto;align-items:end">
 <div><label>Cari (nama / no / NIK)</label><input type="text" name="q" value="<?= e($qs) ?>"></div>
 <div><label>Status</label><select name="status"><option value="">Semua</option><?php foreach (STATUS_LABEL as $k => $l) echo '<option value="' . $k . '" ' . (($_GET['status'] ?? '') === $k ? 'selected' : '') . '>' . e($l) . '</option>'; ?></select></div>
 <div><label>Jurusan</label><select name="jurusan"><option value="">Semua</option><?php foreach ($jur as $j) echo '<option value="' . $j['id'] . '" ' . ((int)($_GET['jurusan'] ?? 0) === (int)$j['id'] ? 'selected' : '') . '>' . e($j['kode']) . '</option>'; ?></select></div>
 <div><button>Filter</button></div>
</form>
<div class="wrap"><table><tr><th>No. Daftar</th><th>Nama</th><th>Jurusan</th><th>Nilai</th><th>Status</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?>
<tr><td><?= e($r['no_pendaftaran']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['kode']) ?></td><td><?= e($r['nilai_rata']) ?></td><td><?= status_badge($r['status']) ?></td>
<td><a class="btn btn-kecil" href="<?= url('admin/detail.php?id=' . $r['id']) ?>">Detail</a></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="6">Tidak ada data.</td></tr>'; ?>
</table></div>
<div class="paging">Halaman <?= $page ?>/<?= $pages ?> —
<?php for ($i = 1; $i <= $pages; $i++): ?><a href="?<?= e($qsBase) ?>&page=<?= $i ?>"><?= $i == $page ? "<b>$i</b>" : $i ?></a><?php endfor; ?></div>
<?php page_footer();

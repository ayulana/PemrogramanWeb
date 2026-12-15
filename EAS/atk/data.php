<?php
require 'config.php'; auth();
$cfg = [
 'barang' => ['kode'=>['Kode','text'],'nama'=>['Nama barang','text'],'kategori_id'=>['Kategori','kategori'],'supplier_id'=>['Supplier','supplier'],'satuan'=>['Satuan','text'],'stok'=>['Stok','number'],'stok_min'=>['Stok minimum','number']],
 'kategori' => ['nama'=>['Nama kategori','text']],
 'supplier' => ['nama'=>['Nama supplier','text'],'telepon'=>['Telepon','tel'],'alamat'=>['Alamat','text']]];
$t = $_GET['t'] ?? 'barang'; if (!isset($cfg[$t])) $t = 'barang';
$f = $cfg[$t]; $url = "data.php?t=$t"; $adm = isAdmin(); $id = (int)($_REQUEST['id'] ?? 0);
function tabel($t, $f, $rows, $url, $adm) {
  echo '<table class="table tbl align-middle mb-0"><tr>'.($t==='barang' ? '<th>Foto</th>' : '');
  foreach ($f as [$l]) echo "<th>$l</th>";
  echo ($t==='barang' ? '<th>Status</th>' : '').($adm ? '<th>Aksi</th>' : '').'</tr>';
  foreach ($rows as $r) {
    echo '<tr>'.($t==='barang' ? '<td>'.($r['foto'] ? '<img class="thumb" src="uploads/'.e($r['foto']).'" alt="">' : '-').'</td>' : '');
    foreach ($f as $k=>$x) echo '<td>'.e($k==='kategori_id' ? $r['kn'] : ($k==='supplier_id' ? $r['sn'] : $r[$k])).'</td>';
    if ($t==='barang') echo '<td>'.($r['stok']<=$r['stok_min'] ? '<span class="badge text-bg-danger">Menipis</span>' : '<span class="badge text-bg-success">Aman</span>').'</td>';
    if ($adm) echo "<td class='text-nowrap'><a class='btn btn-sm btn-warning' href='$url&id={$r['id']}'>Edit</a> <form method='post' action='$url' class='d-inline hapus'>".csrf()."<input type='hidden' name='id' value='{$r['id']}'><button name='hapus' class='btn btn-sm btn-danger'>Hapus</button></form></td>";
    echo '</tr>';
  }
  if (!$rows) echo '<tr><td colspan="10" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>';
  echo '</table>';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (!$adm) go($url, 'Hanya admin yang boleh mengubah data.');
  try {
    $old = $t === 'barang' && $id ? q('SELECT foto FROM barang WHERE id=?', [$id])->fetchColumn() : null;
    if (isset($_POST['hapus'])) { q("DELETE FROM $t WHERE id=?", [$id]); if ($old) @unlink("uploads/$old"); go($url, 'Data dihapus.'); }
    $v = [];
    foreach ($f as $k=>[$label,$type]) {
      if ($id && $k === 'stok') continue;
      $x = trim($_POST[$k] ?? '');
      if ($x === '' || ($type === 'number' && !ctype_digit($x))) go($url, "$label tidak valid.");
      $v[$k] = $x;
    }
    if ($t === 'barang' && !empty($_FILES['foto']['name'])) {
      $fi = $_FILES['foto']; $mime = $fi['error'] === 0 ? (new finfo(FILEINFO_MIME_TYPE))->file($fi['tmp_name']) : '';
      $ext = ['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp'][$mime] ?? null;
      if (!$ext || $fi['size'] > 2000000) go($url, 'Foto harus JPG/PNG/WEBP, maksimal 2 MB.');
      is_dir('uploads') || mkdir('uploads'); $nm = bin2hex(random_bytes(8)).".$ext";
      move_uploaded_file($fi['tmp_name'], "uploads/$nm"); $v['foto'] = $nm; if ($old) @unlink("uploads/$old");
    }
    $cols = array_keys($v);
    if ($id) q("UPDATE $t SET ".implode('=?,', $cols)."=? WHERE id=?", [...array_values($v), $id]);
    else q("INSERT INTO $t(".implode(',', $cols).") VALUES(".implode(',', array_fill(0, count($v), '?')).")", array_values($v));
    go($url, 'Data disimpan.');
  } catch (PDOException $x) { go($url, 'Gagal: data duplikat atau masih dipakai data lain.'); }
}
$s = trim($_GET['s'] ?? ''); $like = "%$s%";
$rows = $t === 'barang'
 ? q('SELECT b.*, k.nama kn, s.nama sn FROM barang b JOIN kategori k ON k.id=b.kategori_id JOIN supplier s ON s.id=b.supplier_id WHERE b.nama LIKE ? OR b.kode LIKE ? OR k.nama LIKE ? ORDER BY b.kode', [$like,$like,$like])->fetchAll()
 : q("SELECT * FROM $t WHERE nama LIKE ? ORDER BY nama", [$like])->fetchAll();
if (isset($_GET['ajax'])) { tabel($t, $f, $rows, $url, $adm); exit; }
$edit = $id ? q("SELECT * FROM $t WHERE id=?", [$id])->fetch() : null; if (!$edit) $id = 0;
head('Data '.ucfirst($t));
if ($adm) { ?>
<form method="post" action="<?= $url ?>" enctype="multipart/form-data" class="card card-body mb-4 needs-validation" novalidate><?= csrf() ?>
<input type="hidden" name="id" value="<?= $id ?>"><div class="row g-3">
<?php foreach ($f as $k=>[$label,$type]) {
  if ($id && $k === 'stok') continue;
  echo "<div class='col-md-4'><label class='form-label'>$label</label>";
  if (isset($cfg[$type])) {
    echo "<select name='$k' class='form-select' required><option value=''>Pilih</option>";
    foreach (q("SELECT id,nama FROM $type ORDER BY nama") as $o) echo "<option value='{$o['id']}' ".(($edit[$k] ?? '')==$o['id']?'selected':'').">".e($o['nama'])."</option>";
    echo '</select>';
  } else echo "<input name='$k' type='$type' class='form-control' value='".e($edit[$k] ?? '')."' ".($type==='number'?"min='0' step='1'":"maxlength='".($k==='kode'||$k==='satuan'||$k==='telepon'?20:100)."'")." required>";
  echo '</div>';
}
if ($t === 'barang') echo '<div class="col-md-4"><label class="form-label">Foto (JPG/PNG/WEBP, maks 2 MB)</label><input type="file" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control"></div>'; ?>
</div><div class="mt-3"><button class="btn btn-primary"><?= $id ? 'Simpan perubahan' : 'Tambah' ?></button> <a href="<?= $url ?>" class="btn btn-light">Batal</a></div></form>
<?php }
if ($t === 'barang') { echo '<div class="d-flex flex-wrap gap-2 mb-3"><a class="btn btn-outline-primary btn-sm" href="io.php?export=barang">Export CSV</a>';
  if ($adm) echo '<form method="post" action="io.php" enctype="multipart/form-data" class="d-flex gap-2">'.csrf().'<input type="file" name="file" accept=".csv" class="form-control form-control-sm" required><button class="btn btn-sm btn-primary">Import CSV</button></form>';
  echo '</div>'; } ?>
<form class="mb-3" onsubmit="return false"><input id="live" data-url="<?= $url ?>" class="form-control" placeholder="Cari tanpa reload..." value="<?= e($s) ?>" autocomplete="off"></form>
<div class="card"><div class="table-responsive" id="tbl"><?php tabel($t, $f, $rows, $url, $adm); ?></div></div>
<?php foot();

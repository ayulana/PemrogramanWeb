<?php
require 'config.php'; auth();
if (($_GET['export'] ?? '') === 'barang')
  csv('barang.csv', ['kode','nama','kategori','supplier','satuan','stok','stok_min'],
   q('SELECT b.kode,b.nama,k.nama,s.nama,b.satuan,b.stok,b.stok_min FROM barang b JOIN kategori k ON k.id=b.kategori_id JOIN supplier s ON s.id=b.supplier_id ORDER BY b.kode')->fetchAll(PDO::FETCH_NUM));
auth(true); $u = 'data.php?t=barang'; $fl = $_FILES['file'] ?? null;
if (!$fl || $fl['error'] || !preg_match('/\.csv$/i', $fl['name']) || $fl['size'] > 1000000) go($u, 'Pilih file CSV maksimal 1 MB.');
$h = fopen($fl['tmp_name'], 'r'); fgetcsv($h); $n = 0; $db->beginTransaction();
try {
  while (($r = fgetcsv($h)) !== false) {
    if (count($r) < 7) continue; [$kd,$nm,$kt,$sp,$st,$sk,$mn] = array_map('trim', $r);
    if (!$kd || !$nm || !$kt || !$sp || !ctype_digit($sk) || !ctype_digit($mn)) continue;
    q('INSERT IGNORE INTO kategori(nama) VALUES(?)', [$kt]);
    q("INSERT INTO supplier(nama,telepon,alamat) SELECT ?,'-','-' FROM DUAL WHERE NOT EXISTS(SELECT 1 FROM supplier WHERE nama=?)", [$sp,$sp]);
    q('INSERT INTO barang(kode,nama,kategori_id,supplier_id,satuan,stok,stok_min) VALUES(?,?,(SELECT id FROM kategori WHERE nama=?),(SELECT id FROM supplier WHERE nama=? LIMIT 1),?,?,?)
       ON DUPLICATE KEY UPDATE nama=VALUES(nama),kategori_id=VALUES(kategori_id),supplier_id=VALUES(supplier_id),satuan=VALUES(satuan),stok=VALUES(stok),stok_min=VALUES(stok_min)', [$kd,$nm,$kt,$sp,$st,$sk,$mn]);
    $n++;
  }
  $db->commit(); go($u, "$n baris berhasil diimpor.");
} catch (PDOException $x) { $db->rollBack(); go($u, 'Import gagal, periksa format CSV.'); }

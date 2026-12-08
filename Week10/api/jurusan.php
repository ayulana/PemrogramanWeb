<?php
// REST API publik (read-only): GET /api/jurusan.php -> daftar jurusan + kuota
require __DIR__ . '/../includes/bootstrap.php';
header('Content-Type: application/json; charset=utf-8');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') { http_response_code(405); exit(json_encode(['error' => 'Method not allowed'])); }
$rows = q("SELECT j.kode, j.nama, j.kuota,
           (SELECT COUNT(*) FROM pendaftar p WHERE p.jurusan_id = j.id AND p.status <> 'ditolak') AS jumlah_pendaftar
           FROM jurusan j WHERE j.aktif = 1")->fetchAll();
$g = gelombang_aktif();
echo json_encode(['tahun_ajaran' => setting('tahun_ajaran'), 'gelombang_aktif' => $g ? $g['nama'] : null, 'data' => $rows], JSON_UNESCAPED_UNICODE);

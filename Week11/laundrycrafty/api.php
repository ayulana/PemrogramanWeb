<?php
require_once __DIR__ . '/includes/auth.php';
header('Content-Type: application/json; charset=utf-8');

function out(int $code, array $data)
{
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$parts  = array_values(array_filter(explode('/', trim($_GET['route'] ?? '', '/'))));
$res    = $parts[0] ?? '';
$id     = isset($parts[1]) ? (int)$parts[1] : 0;

$keyOk  = isset($_SERVER['HTTP_X_API_KEY']) && hash_equals(API_KEY, $_SERVER['HTTP_X_API_KEY']);
$sessOk = in_array(user()['role'] ?? '', ['admin', 'kasir'], true) && $method === 'GET';
if (!$keyOk && !$sessOk) out(401, ['error' => 'Unauthorized. Kirim header X-API-KEY yang benar.']);

$body = json_decode(file_get_contents('php://input') ?: '[]', true);
if (!is_array($body)) out(400, ['error' => 'Body harus JSON yang valid.']);

// --- /api/pelanggan ---
if ($res === 'pelanggan' && $method === 'GET') {
    out(200, ['data' => $db->query('SELECT id_pelanggan, nama, alamat, no_hp FROM pelanggan ORDER BY id_pelanggan')->fetch_all(MYSQLI_ASSOC)]);
}

// --- /api/transaksi ---
if ($res === 'transaksi') {
    $select = 'SELECT t.*, p.nama AS nama_pelanggan, l.nama_layanan, l.harga_per_kg FROM transaksi t
               JOIN pelanggan p USING(id_pelanggan) JOIN layanan l USING(id_layanan)';

    if ($method === 'GET' && $id > 0) {
        $t = q($db, "$select WHERE t.id_transaksi=?", [$id])->get_result()->fetch_assoc();
        $t ? out(200, ['data' => $t]) : out(404, ['error' => 'Transaksi tidak ditemukan']);
    }

    if ($method === 'POST' && $id === 0) {
        $idp = (int)($body['id_pelanggan'] ?? 0);
        $idl = (int)($body['id_layanan'] ?? 0);
        $berat = filter_var($body['berat'] ?? null, FILTER_VALIDATE_FLOAT);
        $l = q($db, 'SELECT * FROM layanan WHERE id_layanan=?', [$idl])->get_result()->fetch_assoc();
        $p = q($db, 'SELECT 1 FROM pelanggan WHERE id_pelanggan=?', [$idp])->get_result()->fetch_assoc();
        if (!$p || !$l || $berat === false || $berat < 0.1 || $berat > 100) {
            out(422, ['error' => 'id_pelanggan, id_layanan, dan berat (0.1-100) wajib valid.']);
        }
        $masuk   = valid_date($body['tanggal_masuk'] ?? '') ? $body['tanggal_masuk'] : date('Y-m-d');
        $selesai = valid_date($body['tanggal_selesai'] ?? '') ? $body['tanggal_selesai']
                 : date('Y-m-d', strtotime("$masuk +{$l['estimasi_hari']} day"));
        if ($selesai < $masuk) out(422, ['error' => 'tanggal_selesai tidak boleh sebelum tanggal_masuk.']);
        $berat = round((float)$berat, 2);
        $total = (int)round($berat * $l['harga_per_kg']);
        $st = q($db, "INSERT INTO transaksi (id_pelanggan,id_layanan,tanggal_masuk,tanggal_selesai,berat,total_harga,status)
                      VALUES (?,?,?,?,?,?,'Proses')", [$idp, $idl, $masuk, $selesai, $berat, $total]);
        $t = q($db, "$select WHERE t.id_transaksi=?", [$st->insert_id])->get_result()->fetch_assoc();
        out(201, ['message' => 'Transaksi dibuat', 'data' => $t]);
    }

    if ($method === 'PUT' && $id > 0) {
        $status = $body['status'] ?? '';
        if (!in_array($status, ['Proses', 'Selesai', 'Sudah Diambil'], true)) {
            out(422, ['error' => 'status harus: Proses | Selesai | Sudah Diambil']);
        }
        $st = q($db, 'UPDATE transaksi SET status=? WHERE id_transaksi=?', [$status, $id]);
        $t = q($db, "$select WHERE t.id_transaksi=?", [$id])->get_result()->fetch_assoc();
        $t ? out(200, ['message' => 'Status diperbarui', 'data' => $t]) : out(404, ['error' => 'Transaksi tidak ditemukan']);
    }
}

// --- /api/laporan?periode=hari|minggu|bulan ---
if ($res === 'laporan' && $method === 'GET') {
    $periode = $_GET['periode'] ?? 'bulan';
    $dari = match ($periode) {
        'hari'   => date('Y-m-d'),
        'minggu' => date('Y-m-d', strtotime('monday this week')),
        'bulan'  => date('Y-m-01'),
        default  => null,
    };
    if ($dari === null) out(422, ['error' => 'periode harus: hari | minggu | bulan']);
    $sampai = date('Y-m-d');
    $sum = q($db, 'SELECT COUNT(*) jumlah_transaksi, COALESCE(SUM(berat),0) total_berat, COALESCE(SUM(total_harga),0) total_pendapatan
                   FROM transaksi WHERE tanggal_masuk BETWEEN ? AND ?', [$dari, $sampai])->get_result()->fetch_assoc();
    $rin = q($db, 'SELECT tanggal_masuk tanggal, COUNT(*) jumlah_transaksi, SUM(total_harga) pendapatan
                   FROM transaksi WHERE tanggal_masuk BETWEEN ? AND ? GROUP BY tanggal_masuk ORDER BY tanggal_masuk',
            [$dari, $sampai])->get_result()->fetch_all(MYSQLI_ASSOC);
    out(200, ['periode' => $periode, 'dari' => $dari, 'sampai' => $sampai, 'ringkasan' => $sum, 'rincian_harian' => $rin]);
}

out(404, ['error' => 'Endpoint tidak ditemukan atau method tidak didukung.']);
<?php

const STATUS_LABEL = [
    'menunggu_pembayaran' => 'Menunggu Pembayaran',
    'terbayar'            => 'Terbayar (menunggu verifikasi)',
    'terverifikasi'       => 'Terverifikasi',
    'ditolak'             => 'Ditolak',
    'lulus'               => 'Lulus',
    'cadangan'            => 'Cadangan',
    'tidak_lulus'         => 'Tidak Lulus',
];
const JENIS_DOKUMEN = ['foto' => 'Pas Foto 3x4 (JPG/PNG)', 'kk' => 'Kartu Keluarga', 'ijazah' => 'Ijazah / SKL', 'rapor' => 'Rapor Terakhir'];
const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
const USIA_MIN = 13;
const USIA_MAX = 20;
const PERSEN_CADANGAN = 0.2;

const FOTO_LEBAR      = 354;
const FOTO_TINGGI     = 472;
const FOTO_MIN_LEBAR  = 225;
const FOTO_MIN_TINGGI = 300;
const FOTO_TOLERANSI  = 0.15;
const FOTO_MAX_PIXEL  = 25000000;

function status_badge(string $s): string {
    return '<span class="badge b-' . e($s) . '">' . e(STATUS_LABEL[$s] ?? $s) . '</span>';
}

function gelombang_aktif(): ?array {
    return q("SELECT * FROM gelombang WHERE aktif = 1 AND CURDATE() BETWEEN tgl_mulai AND tgl_selesai ORDER BY tgl_mulai LIMIT 1")->fetch() ?: null;
}

function tahun_mulai(): int { return (int)substr(setting('tahun_ajaran', date('Y') . '/'), 0, 4); }

function hitung_usia(string $tglLahir): int {
    $acuan = new DateTime(tahun_mulai() . '-07-01');
    return (new DateTime($tglLahir))->diff($acuan)->y;
}

function validasi_pendaftaran(array $in): array {
    $err = [];
    $nama = trim($in['nama'] ?? '');
    if (mb_strlen($nama) < 3 || mb_strlen($nama) > 100) $err[] = 'Nama harus 3–100 karakter.';
    if (!preg_match('/^\d{16}$/', $in['nik'] ?? '')) $err[] = 'NIK harus 16 digit angka.';
    if (trim($in['tempat_lahir'] ?? '') === '') $err[] = 'Tempat lahir wajib diisi.';
    $tgl = $in['tgl_lahir'] ?? '';
    $d = DateTime::createFromFormat('Y-m-d', $tgl);
    if (!$d || $d->format('Y-m-d') !== $tgl) {
        $err[] = 'Tanggal lahir tidak valid.';
    } else {
        $u = hitung_usia($tgl);
        if ($u < USIA_MIN || $u > USIA_MAX) $err[] = "Usia per 1 Juli " . tahun_mulai() . " harus " . USIA_MIN . "–" . USIA_MAX . " tahun (usia Anda: $u).";
    }
    if (!in_array($in['jenis_kelamin'] ?? '', ['L', 'P'], true)) $err[] = 'Jenis kelamin tidak valid.';
    if (!in_array($in['agama'] ?? '', AGAMA, true)) $err[] = 'Agama tidak valid.';
    if (mb_strlen(trim($in['alamat'] ?? '')) < 10) $err[] = 'Alamat minimal 10 karakter.';
    if (!preg_match('/^(08|628)\d{8,12}$/', $in['no_hp'] ?? '')) $err[] = 'No. HP harus diawali 08 atau 628 (10–14 digit).';
    if (!filter_var($in['email'] ?? '', FILTER_VALIDATE_EMAIL)) $err[] = 'Format email tidak valid.';
    if (trim($in['sekolah_asal'] ?? '') === '') $err[] = 'Sekolah asal wajib diisi.';
    $nilai = $in['nilai_rata'] ?? '';
    if (!is_numeric($nilai) || $nilai < 0 || $nilai > 100) $err[] = 'Nilai rata-rata harus 0–100.';
    $j = q("SELECT id FROM jurusan WHERE id = ? AND aktif = 1", [(int)($in['jurusan_id'] ?? 0)])->fetch();
    if (!$j) $err[] = 'Pilih jurusan yang tersedia.';
    if (empty($in['setuju'])) $err[] = 'Anda harus menyatakan data yang diisi benar.';
    return $err;
}

function nik_sudah_terdaftar(string $nik): bool {
    return (bool)q("SELECT id FROM pendaftar WHERE nik = ? AND status <> 'ditolak' LIMIT 1", [$nik])->fetch();
}

function buat_no_pendaftaran(): string {
    $thn = tahun_mulai();
    $r = q("SELECT COALESCE(MAX(CAST(SUBSTRING(no_pendaftaran, -4) AS UNSIGNED)), 0) + 1 AS n
            FROM pendaftar WHERE no_pendaftaran LIKE ? FOR UPDATE", ["PPDB-$thn-%"])->fetch();
    return sprintf('PPDB-%d-%04d', $thn, $r['n']);
}

function simpan_upload(array $file, string $jenis): array {
    global $config;
    if ($jenis === 'foto') return simpan_foto_3x4($file);
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) throw new RuntimeException(JENIS_DOKUMEN[$jenis] . ': file wajib diunggah.');
    if ($file['size'] > $config['upload_max_bytes']) throw new RuntimeException(JENIS_DOKUMEN[$jenis] . ': ukuran maksimal 2 MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $boleh = $jenis === 'foto' ? ['image/jpeg' => 'jpg', 'image/png' => 'png']
                               : ['image/jpeg' => 'jpg', 'image/png' => 'png', 'application/pdf' => 'pdf'];
    if (!isset($boleh[$mime])) throw new RuntimeException(JENIS_DOKUMEN[$jenis] . ': format file tidak diizinkan.');
    $nama = bin2hex(random_bytes(16)) . '.' . $boleh[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $nama)) throw new RuntimeException('Gagal menyimpan file.');
    return ['nama_file' => $nama, 'nama_asli' => mb_substr(basename($file['name']), 0, 150), 'mime' => $mime, 'ukuran' => (int)$file['size']];
}

function pesan_upload_error(int $kode): string {
    return match ($kode) {
        UPLOAD_ERR_NO_FILE                        => 'file wajib diunggah.',
        UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'ukuran file melebihi batas server.',
        UPLOAD_ERR_PARTIAL                        => 'file hanya terunggah sebagian, coba lagi.',
        UPLOAD_ERR_NO_TMP_DIR, UPLOAD_ERR_CANT_WRITE, UPLOAD_ERR_EXTENSION => 'server gagal menyimpan file (hubungi panitia).',
        default                                   => 'upload gagal (kode ' . $kode . ').',
    };
}

function simpan_foto_3x4(array $file): array {
    global $config;
    $lbl = 'Pas Foto 3x4';
    $err = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err !== UPLOAD_ERR_OK) throw new RuntimeException("$lbl: " . pesan_upload_error($err));
    if (!is_uploaded_file($file['tmp_name'])) throw new RuntimeException("$lbl: file tidak valid.");
    if ($file['size'] > $config['upload_max_bytes']) throw new RuntimeException("$lbl: ukuran maksimal 2 MB.");
    if (!function_exists('imagecreatetruecolor')) throw new RuntimeException("$lbl: ekstensi PHP GD belum aktif di server.");

    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    if (!in_array($mime, ['image/jpeg', 'image/png'], true)) throw new RuntimeException("$lbl: hanya boleh JPG atau PNG.");

    $info = @getimagesize($file['tmp_name']);
    if (!$info || $info[0] < 1 || $info[1] < 1) throw new RuntimeException("$lbl: file bukan gambar yang valid.");
    if ($info[0] * $info[1] > FOTO_MAX_PIXEL) throw new RuntimeException("$lbl: resolusi gambar terlalu besar.");
    $src = $mime === 'image/jpeg' ? @imagecreatefromjpeg($file['tmp_name']) : @imagecreatefrompng($file['tmp_name']);
    if (!$src) throw new RuntimeException("$lbl: gambar rusak atau tidak bisa dibaca.");

    if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
        $exif = @exif_read_data($file['tmp_name']);
        $sudut = [3 => 180, 6 => -90, 8 => 90][$exif['Orientation'] ?? 1] ?? 0;
        if ($sudut) { $rot = imagerotate($src, $sudut, 0); if ($rot) { imagedestroy($src); $src = $rot; } }
    }
    $w = imagesx($src); $h = imagesy($src);

    if ($w < FOTO_MIN_LEBAR || $h < FOTO_MIN_TINGGI) {
        imagedestroy($src);
        throw new RuntimeException("$lbl: resolusi terlalu kecil (minimal " . FOTO_MIN_LEBAR . "x" . FOTO_MIN_TINGGI . " px, foto Anda {$w}x{$h}).");
    }
    $rasio = $w / $h; $target = FOTO_LEBAR / FOTO_TINGGI;
    if (abs($rasio / $target - 1) > FOTO_TOLERANSI) {
        imagedestroy($src);
        throw new RuntimeException("$lbl: proporsi foto harus mendekati 3:4 (potret). Foto Anda {$w}x{$h} px.");
    }

    if ($rasio > $target) { $cw = (int)round($h * $target); $ch = $h; $sx = (int)(($w - $cw) / 2); $sy = 0; }
    else                  { $cw = $w; $ch = (int)round($w / $target); $sx = 0; $sy = (int)(($h - $ch) / 2); }
    $dst = imagecreatetruecolor(FOTO_LEBAR, FOTO_TINGGI);
    imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
    imagecopyresampled($dst, $src, 0, 0, $sx, $sy, FOTO_LEBAR, FOTO_TINGGI, $cw, $ch);
    imagedestroy($src);

    if (!is_dir(UPLOAD_DIR) && !mkdir(UPLOAD_DIR, 0750, true)) { imagedestroy($dst); throw new RuntimeException('Folder penyimpanan tidak bisa dibuat.'); }
    $nama = bin2hex(random_bytes(16)) . '.jpg';
    $ok = imagejpeg($dst, UPLOAD_DIR . '/' . $nama, 88);
    imagedestroy($dst);
    if (!$ok) throw new RuntimeException("$lbl: gagal menyimpan file.");
    return ['nama_file' => $nama, 'nama_asli' => mb_substr(basename($file['name']), 0, 150), 'mime' => 'image/jpeg', 'ukuran' => (int)filesize(UPLOAD_DIR . '/' . $nama)];
}

function pendaftar_by_token(string $no, string $token): ?array {
    $p = q("SELECT p.*, j.nama AS jurusan, j.kode AS kode_jurusan, g.nama AS gelombang, g.biaya
            FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id JOIN gelombang g ON g.id = p.gelombang_id
            WHERE p.no_pendaftaran = ?", [$no])->fetch();
    return ($p && hash_equals($p['token_akses'], $token)) ? $p : null;
}


function buat_pembayaran(array $p): array {
    global $config;
    $pending = q("SELECT * FROM pembayaran WHERE pendaftar_id = ? AND status = 'pending' ORDER BY id DESC LIMIT 1", [$p['id']])->fetch();
    if ($pending && $pending['redirect_url']) return $pending;

    $orderId = 'PPDB-' . $p['id'] . '-' . bin2hex(random_bytes(4));
    $gw = new PaymentGateway($config['payment']);
    $trx = $gw->createTransaction($orderId, (int)$p['biaya'], $p);
    q("INSERT INTO pembayaran (pendaftar_id, order_id, jumlah, gateway, snap_token, redirect_url) VALUES (?,?,?,?,?,?)",
      [$p['id'], $orderId, (int)$p['biaya'], $gw->mode(), $trx['token'], $trx['redirect_url']]);
    return q("SELECT * FROM pembayaran WHERE order_id = ?", [$orderId])->fetch();
}

function proses_notifikasi(array $n): array {
    global $config;
    $gw = new PaymentGateway($config['payment']);
    if (!$gw->verifySignature($n)) return [false, 'Signature tidak valid', 403];

    $pay = q("SELECT * FROM pembayaran WHERE order_id = ?", [$n['order_id'] ?? ''])->fetch();
    if (!$pay) return [false, 'Order tidak ditemukan', 404];
    if ((float)$n['gross_amount'] !== (float)$pay['jumlah']) return [false, 'Nominal tidak cocok', 400];

    $ts = $n['transaction_status'] ?? '';
    $fraud = $n['fraud_status'] ?? 'accept';
    $status = match (true) {
        $ts === 'settlement', $ts === 'capture' && $fraud === 'accept' => 'settlement',
        $ts === 'pending' => 'pending',
        $ts === 'expire'  => 'expire',
        $ts === 'cancel'  => 'cancel',
        default           => 'deny',
    };

    $pdo = db();
    $pdo->beginTransaction();
    try {
        $cur = q("SELECT status FROM pembayaran WHERE id = ? FOR UPDATE", [$pay['id']])->fetch();
        if ($cur['status'] === 'settlement') { $pdo->commit(); return [true, 'Sudah diproses sebelumnya', 200]; }
        q("UPDATE pembayaran SET status = ?, metode = ?, raw_notif = ?, paid_at = IF(? = 'settlement', NOW(), paid_at) WHERE id = ?",
          [$status, $n['payment_type'] ?? null, json_encode($n), $status, $pay['id']]);
        if ($status === 'settlement') {
            q("UPDATE pendaftar SET status = 'terbayar' WHERE id = ? AND status = 'menunggu_pembayaran'", [$pay['pendaftar_id']]);
        }
        $pdo->commit();
    } catch (Throwable $t) { $pdo->rollBack(); throw $t; }
    return [true, 'OK', 200];
}


function bisa_diverifikasi(int $pendaftarId): array {
    $p = q("SELECT status FROM pendaftar WHERE id = ?", [$pendaftarId])->fetch();
    if (!$p || $p['status'] !== 'terbayar') return [false, 'Pendaftar belum membayar atau statusnya bukan "Terbayar".'];
    $n = q("SELECT COUNT(*) c FROM dokumen WHERE pendaftar_id = ?", [$pendaftarId])->fetch()['c'];
    if ((int)$n < count(JENIS_DOKUMEN)) return [false, 'Dokumen belum lengkap.'];
    return [true, ''];
}

function jalankan_seleksi(): array {
    $hasil = [];
    $pdo = db();
    $pdo->beginTransaction();
    foreach (q("SELECT * FROM jurusan WHERE aktif = 1")->fetchAll() as $j) {
        $rows = q("SELECT id FROM pendaftar WHERE jurusan_id = ? AND status IN ('terverifikasi','lulus','cadangan','tidak_lulus')
                   ORDER BY nilai_rata DESC, created_at ASC, id ASC", [$j['id']])->fetchAll();
        $kuota = (int)$j['kuota'];
        $maxCad = (int)ceil($kuota * PERSEN_CADANGAN);
        $c = ['lulus' => 0, 'cadangan' => 0, 'tidak_lulus' => 0];
        foreach ($rows as $i => $r) {
            $st = $i < $kuota ? 'lulus' : ($i < $kuota + $maxCad ? 'cadangan' : 'tidak_lulus');
            q("UPDATE pendaftar SET status = ? WHERE id = ?", [$st, $r['id']]);
            $c[$st]++;
        }
        $hasil[$j['kode']] = $c;
    }
    $pdo->commit();
    return $hasil;
}
<?php
// LOGIKA BISNIS PPDB: aturan pendaftaran, nomor otomatis, upload, pembayaran, seleksi.

const STATUS_LABEL = [
    'menunggu_pembayaran' => 'Menunggu Pembayaran',
    'terbayar'            => 'Terbayar (menunggu verifikasi)',
    'terverifikasi'       => 'Terverifikasi',
    'ditolak'             => 'Ditolak',
    'lulus'               => 'Lulus',
    'cadangan'            => 'Cadangan',
    'tidak_lulus'         => 'Tidak Lulus',
];
const JENIS_DOKUMEN = ['foto' => 'Pas Foto (JPG/PNG)', 'kk' => 'Kartu Keluarga', 'ijazah' => 'Ijazah / SKL', 'rapor' => 'Rapor Terakhir'];
const AGAMA = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
const USIA_MIN = 13;
const USIA_MAX = 20;
const PERSEN_CADANGAN = 0.2;   // 20% dari kuota jadi daftar cadangan

function status_badge(string $s): string {
    return '<span class="badge b-' . e($s) . '">' . e(STATUS_LABEL[$s] ?? $s) . '</span>';
}

/** ATURAN 1: hanya gelombang yang aktif dan sedang berjalan (tanggal hari ini) yang menerima pendaftar. */
function gelombang_aktif(): ?array {
    return q("SELECT * FROM gelombang WHERE aktif = 1 AND CURDATE() BETWEEN tgl_mulai AND tgl_selesai ORDER BY tgl_mulai LIMIT 1")->fetch() ?: null;
}

function tahun_mulai(): int { return (int)substr(setting('tahun_ajaran', date('Y') . '/'), 0, 4); }

/** ATURAN 2: usia dihitung per 1 Juli tahun ajaran baru. */
function hitung_usia(string $tglLahir): int {
    $acuan = new DateTime(tahun_mulai() . '-07-01');
    return (new DateTime($tglLahir))->diff($acuan)->y;
}

/** Validasi data form. Mengembalikan array pesan error (kosong = valid). */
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

/** ATURAN 3: satu NIK hanya boleh punya satu pendaftaran aktif (yang ditolak boleh daftar ulang). */
function nik_sudah_terdaftar(string $nik): bool {
    return (bool)q("SELECT id FROM pendaftar WHERE nik = ? AND status <> 'ditolak' LIMIT 1", [$nik])->fetch();
}

/** ATURAN 4: nomor otomatis PPDB-<tahun>-0001. Panggil DI DALAM transaksi (FOR UPDATE mencegah nomor kembar). */
function buat_no_pendaftaran(): string {
    $thn = tahun_mulai();
    $r = q("SELECT COALESCE(MAX(CAST(SUBSTRING(no_pendaftaran, -4) AS UNSIGNED)), 0) + 1 AS n
            FROM pendaftar WHERE no_pendaftaran LIKE ? FOR UPDATE", ["PPDB-$thn-%"])->fetch();
    return sprintf('PPDB-%d-%04d', $thn, $r['n']);
}

/** Validasi + simpan 1 file upload. Cek ukuran, MIME ASLI (finfo, bukan ekstensi), nama acak, simpan di luar web root. */
function simpan_upload(array $file, string $jenis): array {
    global $config;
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

/** Ambil pendaftar dari no + token (dipakai halaman publik). */
function pendaftar_by_token(string $no, string $token): ?array {
    $p = q("SELECT p.*, j.nama AS jurusan, j.kode AS kode_jurusan, g.nama AS gelombang, g.biaya
            FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id JOIN gelombang g ON g.id = p.gelombang_id
            WHERE p.no_pendaftaran = ?", [$no])->fetch();
    return ($p && hash_equals($p['token_akses'], $token)) ? $p : null;
}

// ================= PEMBAYARAN =================

/** Buat (atau pakai ulang) tagihan pending untuk pendaftar. */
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

/**
 * Memproses notifikasi pembayaran (webhook Midtrans / simulator).
 * Aman: verifikasi signature, cocokkan nominal, idempotent (aman dipanggil berulang).
 * @return array [bool ok, string pesan, int httpCode]
 */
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
        if ($cur['status'] === 'settlement') { $pdo->commit(); return [true, 'Sudah diproses sebelumnya', 200]; } // idempotent
        q("UPDATE pembayaran SET status = ?, metode = ?, raw_notif = ?, paid_at = IF(? = 'settlement', NOW(), paid_at) WHERE id = ?",
          [$status, $n['payment_type'] ?? null, json_encode($n), $status, $pay['id']]);
        if ($status === 'settlement') {
            q("UPDATE pendaftar SET status = 'terbayar' WHERE id = ? AND status = 'menunggu_pembayaran'", [$pay['pendaftar_id']]);
        }
        $pdo->commit();
    } catch (Throwable $t) { $pdo->rollBack(); throw $t; }
    return [true, 'OK', 200];
}

// ================= SELEKSI =================

/** Verifikasi hanya boleh jika sudah bayar dan 4 dokumen lengkap. */
function bisa_diverifikasi(int $pendaftarId): array {
    $p = q("SELECT status FROM pendaftar WHERE id = ?", [$pendaftarId])->fetch();
    if (!$p || $p['status'] !== 'terbayar') return [false, 'Pendaftar belum membayar atau statusnya bukan "Terbayar".'];
    $n = q("SELECT COUNT(*) c FROM dokumen WHERE pendaftar_id = ?", [$pendaftarId])->fetch()['c'];
    if ((int)$n < count(JENIS_DOKUMEN)) return [false, 'Dokumen belum lengkap.'];
    return [true, ''];
}

/**
 * Seleksi otomatis per jurusan: ranking nilai_rata DESC, seri -> yang mendaftar lebih awal.
 * Top N (=kuota) => lulus; berikutnya ceil(kuota*20%) => cadangan; sisanya tidak lulus.
 */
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

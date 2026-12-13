<?php
$cfg = (require __DIR__ . '/../config/config.php')['db'];

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $koneksi = mysqli_connect($cfg['host'], $cfg['user'], $cfg['pass'], $cfg['name']);
    mysqli_set_charset($koneksi, 'utf8mb4');
} catch (mysqli_sql_exception $e) {
    error_log('[MULTIUSER] ' . $e->getMessage());
    http_response_code(500);
    exit('Koneksi database gagal. Pastikan MySQL aktif dan tabel "akun" sudah diimport (tabel_akun.sql).');
}

const HALAMAN_LEVEL = [
    'admin'    => 'halaman_admin.php',
    'pegawai'  => 'halaman_pegawai.php',
    'pengurus' => 'halaman_pengurus.php',
];

function h($s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

function mulai_sesi(): void {
    if (session_status() === PHP_SESSION_ACTIVE) return;
    session_name('MULTIUSERSESS');
    session_set_cookie_params(['lifetime' => 0, 'path' => '/', 'httponly' => true, 'samesite' => 'Lax', 'secure' => !empty($_SERVER['HTTPS'])]);
    session_start();
}

function csrf_token(): string {
    mulai_sesi();
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_valid(): bool {
    mulai_sesi();
    return hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['csrf'] ?? ''));
}

function wajib_level(string $level): array {
    mulai_sesi();
    if (empty($_SESSION['username'])) {
        header('Location: index.php?pesan=belum_login');
        exit;
    }
    if (($_SESSION['level'] ?? '') !== $level) {
        http_response_code(403);
        $tujuan = HALAMAN_LEVEL[$_SESSION['level'] ?? ''] ?? 'index.php';
        exit('<!DOCTYPE html><meta charset="UTF-8"><link rel="stylesheet" href="style.css"><div class="kotak"><h2>⛔ Akses ditolak</h2>'
           . '<p>Level akun Anda (<b>' . h($_SESSION['level'] ?? '-') . '</b>) tidak boleh membuka halaman ini.</p>'
           . '<p><a class="btn" href="' . h($tujuan) . '">Ke halaman saya</a> <a class="btn abu" href="logout.php">Keluar</a></p></div>');
    }
    header('Cache-Control: no-store');
    return $_SESSION;
}

const NAMA_LEVEL = ['admin' => 'Admin', 'pegawai' => 'Pegawai', 'pengurus' => 'Pengurus'];

function kepala_halaman(string $judul, array $s): void { ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title><?= h($judul) ?> — PPDB SMK Nusantara</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<header>
  <span class="brand">🎓 PPDB SMK Nusantara</span>
  <span class="user">👤 <?= h($s['nama']) ?> <em class="lv lv-<?= h($s['level']) ?>"><?= h(NAMA_LEVEL[$s['level']] ?? $s['level']) ?></em>
  <a class="btn kecil abu" href="logout.php">Keluar</a></span>
</header>
<main>
<?php }

function kaki_halaman(): void { ?>
</main>
<footer>© <?= date('Y') ?> PPDB Online — latihan Login Multi User Level (PHP &amp; MySQLi)</footer>
</body>
</html>
<?php }
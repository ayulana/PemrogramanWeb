<?php
require __DIR__ . '/../includes/bootstrap.php';
require_login(['superadmin', 'panitia']);
$st = $_GET['status'] ?? '';
if ($_GET['unduh'] ?? false) {
    $w = isset(STATUS_LABEL[$st]) ? 'WHERE p.status = ' . db()->quote($st) : '';
    $rows = q("SELECT p.no_pendaftaran, p.nama, p.nik, p.tgl_lahir, p.jenis_kelamin, p.sekolah_asal, p.nilai_rata, j.kode jurusan, p.status, p.created_at FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id $w ORDER BY p.id")->fetchAll();
    audit('export_csv', $st ?: 'semua');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="pendaftar-' . date('Ymd-His') . '.csv"');
    $o = fopen('php://output', 'w');
    fwrite($o, "\xEF\xBB\xBF");                       // BOM agar Excel membaca UTF-8
    fputcsv($o, ['No Pendaftaran', 'Nama', 'NIK', 'Tgl Lahir', 'JK', 'Sekolah Asal', 'Nilai', 'Jurusan', 'Status', 'Waktu Daftar']);
    foreach ($rows as $r) {
        // cegah CSV/Formula Injection: sel yang diawali = + - @ diberi tanda '
        fputcsv($o, array_map(fn($v) => (is_string($v) && preg_match('/^[=+\-@]/', $v)) ? "'" . $v : $v, array_values($r)));
    }
    exit;
}
page_header('Ekspor', true); ?>
<h2>Ekspor Data Pendaftar (CSV)</h2>
<form method="GET"><input type="hidden" name="unduh" value="1"><label>Status</label>
<select name="status" style="max-width:260px"><option value="">Semua</option><?php foreach (STATUS_LABEL as $k => $l) echo '<option value="' . $k . '">' . e($l) . '</option>'; ?></select>
<p><button>⬇ Unduh CSV</button></p></form>
<?php page_footer();

<?php
require __DIR__ . '/../includes/bootstrap.php';
require __DIR__ . '/../includes/koneksi.php';
require __DIR__ . '/../fpdf/fpdf.php';
require_login(['superadmin', 'panitia']);

// FPDF memakai Windows-1252, teks UTF-8 dari MySQL harus dikonversi
function t($s): string {
    $s = (string)$s;
    $r = function_exists('iconv') ? @iconv('UTF-8', 'windows-1252//TRANSLIT//IGNORE', $s) : false;
    return $r !== false ? $r : mb_convert_encoding($s, 'ISO-8859-1', 'UTF-8');
}

class LaporanPDF extends FPDF
{
    public $sekolah = '';
    public $tahunAjaran = '';
    public $kolom = [];

    function Header()
    {
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(0, 7, t(strtoupper($this->sekolah)), 0, 1, 'C');
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(0, 6, t('LAPORAN DATA PENDAFTAR PPDB TAHUN AJARAN ' . $this->tahunAjaran), 0, 1, 'C');
        $this->SetLineWidth(0.6);
        $this->Line(10, $this->GetY() + 1, $this->GetPageWidth() - 10, $this->GetY() + 1);
        $this->SetLineWidth(0.2);
        $this->Ln(4);
        if ($this->PageNo() === 1) return;
        $this->BarisJudulKolom();
    }

    function BarisJudulKolom()
    {
        $this->SetFont('Arial', 'B', 9);
        $this->SetFillColor(30, 90, 168);
        $this->SetTextColor(255);
        foreach ($this->kolom as $k) $this->Cell($k[1], 7, t($k[0]), 1, 0, 'C', true);
        $this->Ln();
        $this->SetTextColor(0);
    }

    function Footer()
    {
        $this->SetY(-12);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(110);
        $this->Cell(0, 5, t('Dicetak: ' . date('d-m-Y H:i') . ' WIB'), 0, 0, 'L');
        $this->SetX(10);
        $this->Cell(0, 5, t('Halaman ' . $this->PageNo() . ' dari {nb}'), 0, 0, 'R');
        $this->SetTextColor(0);
    }

    function Potong($teks, $lebar)
    {
        $maks = $lebar - 2;
        if ($this->GetStringWidth(t($teks)) <= $maks) return $teks;
        while ($teks !== '' && $this->GetStringWidth(t($teks . '...')) > $maks) $teks = mb_substr($teks, 0, -1);
        return rtrim($teks) . '...';
    }
}

$where = ['1=1']; $tipe = ''; $par = [];
$idJur  = (int)($_GET['jurusan'] ?? 0);
$status = $_GET['status'] ?? '';
$namaJurusan = 'Semua jurusan'; $namaStatus = 'Semua status';

if ($idJur > 0) {
    $st = mysqli_prepare($connect, "SELECT kode, nama FROM jurusan WHERE id = ?");
    mysqli_stmt_bind_param($st, 'i', $idJur);
    mysqli_stmt_execute($st);
    $j = mysqli_fetch_assoc(mysqli_stmt_get_result($st));
    if (!$j) { http_response_code(400); exit('Jurusan tidak ditemukan.'); }
    $namaJurusan = $j['kode'] . ' - ' . $j['nama'];
    $where[] = 'p.jurusan_id = ?'; $tipe .= 'i'; $par[] = $idJur;
}
if ($status !== '') {
    if (!isset(STATUS_LABEL[$status])) { http_response_code(400); exit('Status tidak valid.'); }
    $namaStatus = STATUS_LABEL[$status];
    $where[] = 'p.status = ?'; $tipe .= 's'; $par[] = $status;
}
$sql = "SELECT p.no_pendaftaran, p.nama, p.sekolah_asal, p.nilai_rata, p.status, p.created_at, j.kode
        FROM pendaftar p JOIN jurusan j ON j.id = p.jurusan_id
        WHERE " . implode(' AND ', $where) . " ORDER BY j.kode, p.nilai_rata DESC, p.id";
$st = mysqli_prepare($connect, $sql);
if ($par) mysqli_stmt_bind_param($st, $tipe, ...$par);
mysqli_stmt_execute($st);
$hasil = mysqli_stmt_get_result($st);

$pdf = new LaporanPDF('L', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->SetMargins(10, 10, 10);
$pdf->SetAutoPageBreak(true, 16);
$pdf->SetTitle(t('Laporan Data Pendaftar PPDB'));
$pdf->SetAuthor(t($config['sekolah']));
$pdf->sekolah = $config['sekolah'];
$pdf->tahunAjaran = setting('tahun_ajaran');
$pdf->kolom = [['No', 10], ['No. Pendaftaran', 36], ['Nama Lengkap', 62], ['Sekolah Asal', 62], ['Jurusan', 18], ['Nilai', 16], ['Status', 38], ['Tgl Daftar', 35]];
$pdf->AddPage();

$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 5, t("Jurusan: $namaJurusan    |    Status: $namaStatus"), 0, 1, 'L');
$pdf->Ln(1);
$pdf->BarisJudulKolom();

$pdf->SetFont('Arial', '', 9);
$no = 0; $rekap = [];
while ($r = mysqli_fetch_assoc($hasil)) {
    $no++;
    $rekap[$r['kode']] = ($rekap[$r['kode']] ?? 0) + 1;
    $pdf->SetFillColor(238, 242, 248);
    $z = $no % 2 === 0;
    $pdf->Cell(10, 6, $no, 1, 0, 'C', $z);
    $pdf->Cell(36, 6, t($r['no_pendaftaran']), 1, 0, 'L', $z);
    $pdf->Cell(62, 6, t($pdf->Potong($r['nama'], 62)), 1, 0, 'L', $z);
    $pdf->Cell(62, 6, t($pdf->Potong($r['sekolah_asal'], 62)), 1, 0, 'L', $z);
    $pdf->Cell(18, 6, t($r['kode']), 1, 0, 'C', $z);
    $pdf->Cell(16, 6, number_format((float)$r['nilai_rata'], 2, ',', '.'), 1, 0, 'R', $z);
    $pdf->Cell(38, 6, t($pdf->Potong(STATUS_LABEL[$r['status']] ?? $r['status'], 38)), 1, 0, 'L', $z);
    $pdf->Cell(35, 6, date('d-m-Y H:i', strtotime($r['created_at'])), 1, 1, 'C', $z);
}
if ($no === 0) {
    $pdf->SetFont('Arial', 'I', 10);
    $pdf->Cell(277, 8, t('Tidak ada data untuk filter yang dipilih.'), 1, 1, 'C');
}

$pdf->Ln(4);
if ($pdf->GetY() + 45 > $pdf->GetPageHeight() - 16) $pdf->AddPage();
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(0, 6, t("Total pendaftar: $no orang"), 0, 1, 'L');
if ($rekap) {
    $teks = [];
    foreach ($rekap as $kode => $jml) $teks[] = "$kode = $jml";
    $pdf->SetFont('Arial', '', 9);
    $pdf->Cell(0, 5, t('Rekap per jurusan: ' . implode(',  ', $teks)), 0, 1, 'L');
}
$pdf->Ln(4);
$pdf->SetX(205);
$pdf->Cell(80, 5, t('Gresik, ' . date('d-m-Y')), 0, 1, 'C');
$pdf->SetX(205);
$pdf->Cell(80, 5, t('Panitia PPDB'), 0, 1, 'C');
$pdf->Ln(16);
$pdf->SetX(205);
$pdf->SetFont('Arial', 'BU', 9);
$pdf->Cell(80, 5, t(auth_user()['nama']), 0, 1, 'C');

audit('laporan_pdf', "jurusan=$idJur status=$status baris=$no");
$pdf->Output(isset($_GET['unduh']) ? 'D' : 'I', 'laporan-pendaftar-ppdb.pdf');
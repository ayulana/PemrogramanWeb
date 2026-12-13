# Tugas 3 — Laporan PDF dari MySQL dengan FPDF (lanjutan Week10)

Tabel contoh `mahasiswa` pada tutorial diganti dengan tabel `pendaftar` milik Week10 (database sudah ada, tidak perlu membuat database "tutorial").

## File
| File | Fungsi |
|---|---|
| `fpdf/` | library FPDF (fpdf.php + font/). Boleh diganti dengan isi `fpdf181.zip` dari fpdf.org — nama file sama |
| `includes/koneksi.php` | koneksi MySQLi (`$connect`) memakai `config/config.php` |
| `admin/laporan_pdf.php` | pembuat PDF (kop, tabel, nomor halaman, rekap, tanda tangan) |
| `admin/laporan.php` | halaman pilih filter jurusan/status + tombol Tampilkan / Unduh |
| `includes/layout.php` | + menu "Laporan PDF" |

Akses: login admin Week10 sebagai `admin` atau `panitia`, lalu menu **Laporan PDF**
(atau langsung `/admin/laporan_pdf.php?jurusan=1&status=lulus`; tambahkan `&unduh=1` untuk download).

Catatan: font standar FPDF memakai Windows-1252, karena itu teks UTF-8 dari MySQL dikonversi lewat fungsi `t()`.
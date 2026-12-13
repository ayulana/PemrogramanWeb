# Tugas 3 – Membuat Laporan PDF dari Database MySQL

- Nama: Mas Ayu Lana Afiah
- NRP: 5025251064
- Kelas: Pemrograman Web B

---

## Deskripsi

Tugas ini menambahkan fitur pembuatan laporan PDF pada aplikasi PPDB Online SMK Nusantara. Data pendaftar diambil dari database MySQL, kemudian ditampilkan dalam dokumen PDF menggunakan library FPDF.

Laporan dapat difilter berdasarkan jurusan dan status pendaftaran. Pengguna admin atau panitia dapat melihat laporan terlebih dahulu atau mengunduhnya sebagai file PDF.

## Tujuan Pembelajaran

1. Memahami cara mengambil data dari database MySQL untuk kebutuhan laporan.
2. Menghubungkan PHP dengan library FPDF.
3. Membuat dokumen PDF yang berisi tabel data.
4. Menerapkan filter data berdasarkan jurusan dan status.
5. Menambahkan elemen laporan seperti kop, nomor halaman, rekap, dan tanda tangan.

## Fitur Utama

| Fitur | Keterangan |
|---|---|
| Filter jurusan | Menampilkan pendaftar berdasarkan jurusan yang dipilih. |
| Filter status | Menampilkan pendaftar berdasarkan status yang dipilih. |
| Tampilkan laporan | Membuka hasil laporan PDF di browser. |
| Unduh laporan | Mengunduh hasil laporan sebagai file PDF. |
| Kop laporan | Menampilkan identitas atau judul laporan. |
| Tabel pendaftar | Menampilkan data pendaftar sesuai filter. |
| Nomor halaman | Memberikan nomor pada setiap halaman PDF. |
| Rekap dan tanda tangan | Menambahkan bagian rekap serta area tanda tangan pada laporan. |

## Cara Kerja

1. Admin atau panitia login ke aplikasi PPDB.
2. Pengguna membuka menu **Laporan PDF** melalui halaman admin.
3. Halaman `admin/laporan.php` menampilkan pilihan filter jurusan dan status.
4. Setelah filter dipilih, sistem mengirim parameter ke `admin/laporan_pdf.php`.
5. File tersebut mengambil data pendaftar dari database menggunakan koneksi MySQLi pada `includes/koneksi.php`.
6. Data disusun menjadi laporan PDF menggunakan library FPDF.
7. Hasil laporan dapat ditampilkan di browser atau diunduh dengan menambahkan parameter `unduh=1`.

## File yang Berkaitan

| File | Fungsi |
|---|---|
| `fpdf/` | Library FPDF yang digunakan untuk membuat dokumen PDF, termasuk file font. |
| `includes/koneksi.php` | Membuat koneksi MySQLi menggunakan konfigurasi pada `config/config.php`. |
| `admin/laporan.php` | Halaman pemilihan filter jurusan dan status serta tombol Tampilkan/Unduh. |
| `admin/laporan_pdf.php` | Mengambil data dan menyusun dokumen PDF berisi kop, tabel, nomor halaman, rekap, dan tanda tangan. |
| `includes/layout.php` | Menambahkan menu **Laporan PDF** pada navigasi admin. |
| `database.sql` | Struktur dan data database PPDB yang menjadi sumber laporan. |

## Cara Menjalankan

**Syarat:** XAMPP dengan PHP 8.1 atau lebih baru, Apache dan MySQL, dan Browser.

1. Ekstrak folder project LaporanPDF.
2. Pindahkan folder tersebut ke direktori C:\xampp\htdocs\.
3. Buka XAMPP Control Panel, kemudian jalankan Apache dan MySQL.
4. Buka http://localhost/phpmyadmin melalui browser.
5. Pilih menu Import, kemudian pilih file database.sql yang terdapat di dalam folder project.
6. Klik Import atau Go untuk membuat database ppdb_smk_nusantara beserta tabel-tabel yang dibutuhkan.
7. Buka aplikasi melalui browser: http://localhost/ppdb/
8. Login menggunakan akun Superadmin atau Panitia, kemudian buka menu Laporan untuk mengakses fitur pembuatan laporan PDF.

Laporan juga dapat diakses melalui URL dengan parameter filter, misalnya:
```text
/admin/laporan_pdf.php?jurusan=1&status=lulus
```
Untuk mengunduh PDF, tambahkan parameter `unduh=1`:
```text
/admin/laporan_pdf.php?jurusan=1&status=lulus&unduh=1
```

## Akun admin awal:
Superadmin
- admin: Admin@12345

Panitia
- panitia: Panitia@12345

## Penanganan Encoding

Font standar FPDF menggunakan encoding Windows-1252, sedangkan data dari database dapat menggunakan UTF-8. Oleh karena itu, teks dikonversi terlebih dahulu melalui fungsi `t()` sebelum ditulis ke dokumen PDF.

## Struktur File Terkait

```text
Tugas3_LaporanPDF/
├── admin/
│   ├── laporan.php
│   └── laporan_pdf.php
├── fpdf/
│   ├── fpdf.php
│   └── font/
├── includes/
│   ├── koneksi.php
│   └── layout.php
├── config/
│   └── config.php
├── database.sql
└── README.md
```

## Kesimpulan

Fitur laporan PDF memudahkan admin dan panitia menyusun rekap data pendaftar berdasarkan jurusan dan status. Dengan FPDF, data dari database dapat disajikan dalam dokumen yang lebih terstruktur dan dapat ditampilkan maupun diunduh.
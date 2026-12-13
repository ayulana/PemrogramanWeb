# Back End Upload Pas Foto 3x4

- Nama: Mas Ayu Lana Afiah
- NRP: 5025251064
- Kelas: Pemrograman Web B

---

## Deskripsi

Tugas ini mengembangkan fitur upload pas foto pada formulir pendaftaran PPDB Online SMK Nusantara. Foto yang diunggah divalidasi, diperbaiki orientasinya, dipotong, dan diubah ukurannya agar sesuai dengan ketentuan pas foto 3x4.

Fitur ini melanjutkan formulir pendaftaran yang sudah dibuat di [Tugas week 10](https://github.com/ayulana/PemrogramanWeb/tree/main/Week10).

## Tujuan Pembelajaran

1. Memahami proses upload file menggunakan PHP.
2. Melakukan validasi file di sisi server berdasarkan ukuran, MIME type, dan isi file.
3. Memahami penyimpanan file upload dengan nama acak dan pembatasan akses.
4. Menampilkan pratinjau foto sebelum formulir dikirim.

## Hasil / Preview
<img width="958" height="397" alt="Screenshot 2026-12-13 195831" src="https://github.com/user-attachments/assets/ccd5b0a8-1da9-4890-9e07-47ea831c3f27" />
<img width="751" height="146" alt="Screenshot 2026-12-13 194541" src="https://github.com/user-attachments/assets/4bfb91e9-9246-4573-b908-8252818f1037" />
<img width="959" height="437" alt="Screenshot 2026-12-13 195821" src="https://github.com/user-attachments/assets/e1fcd180-79f5-4713-9076-248e9a7fddb9" />


## Fitur Utama

| Fitur | Keterangan |
|---|---|
| Upload pas foto | Pengguna dapat mengunggah foto berformat JPG atau PNG. |
| Validasi ukuran | Ukuran file maksimal 2 MB. |
| Validasi gambar | Memeriksa MIME asli dengan `finfo` dan memastikan file merupakan gambar valid menggunakan `getimagesize`. |
| Penyesuaian orientasi | Orientasi foto dari metadata EXIF diperbaiki sebelum diproses. |
| Validasi dimensi dan rasio | Minimal 225 × 300 piksel dengan rasio mendekati 3:4 (toleransi 15%). |
| Crop dan resize | Foto dipotong dari bagian tengah dan diubah menjadi 354 × 472 piksel. |
| Penyimpanan aman | Foto disimpan ulang sebagai JPEG dengan nama acak di folder penyimpanan yang tidak dapat diakses langsung. |
| Pratinjau | Foto dapat dilihat sebelum formulir dikirim. |

## Cara Kerja

1. Pengguna memilih file foto pada formulir pendaftaran di `daftar.php`.
2. JavaScript pada `assets/app.js` menampilkan pratinjau dan melakukan pemeriksaan awal di browser.
3. Saat formulir dikirim, PHP memproses foto melalui fungsi `simpan_foto_3x4()` di `includes/ppdb.php`.
4. Server memeriksa ukuran, MIME, validitas gambar, dimensi, dan rasio foto.
5. Orientasi EXIF diperbaiki jika diperlukan. Foto kemudian di-crop dari tengah dan di-resize menjadi 354 × 472 piksel.
6. Hasil diproses ulang menjadi JPEG dan disimpan menggunakan nama acak.
7. Foto ditampilkan melalui `foto.php` dengan verifikasi nomor pendaftaran dan token. Panitia juga dapat melihatnya melalui halaman detail pendaftar.

## File yang berkaitan

| File | Fungsi |
|---|---|
| `daftar.php` | Formulir pendaftaran dengan input foto, petunjuk persyaratan, dan pratinjau. |
| `includes/ppdb.php` | Fungsi `simpan_foto_3x4()`, `pesan_upload_error()`, konstanta validasi foto, dan integrasi dengan proses upload. |
| `assets/app.js` | Menampilkan pratinjau dan pemeriksaan awal foto di browser. |
| `assets/style.css` | Mengatur tampilan pratinjau foto. |
| `foto.php` | Menampilkan foto berdasarkan nomor pendaftaran dan token. |
| `bukti.php` | Menampilkan pas foto pada bukti pendaftaran. |
| `admin/detail.php` | Menampilkan pas foto pada detail pendaftar di halaman admin. |
| `storage/` | Menyimpan file upload; `.htaccess` membatasi akses langsung ke folder. |

## Cara Menjalankan

**Syarat:** XAMPP dengan PHP 8.1 atau lebih baru, Apache dan MySQL, dan Browser.

1. Ekstrak folder project FilterUploadFoto.
2. Pindahkan folder tersebut ke direktori C:\xampp\htdocs\.
3. Buka XAMPP Control Panel, kemudian jalankan Apache dan MySQL.
4. Buka http://localhost/phpmyadmin melalui browser.
5. Pilih menu Import, kemudian pilih file database.sql yang terdapat di dalam folder project.
6. Klik Import atau Go untuk membuat database ppdb_smk_nusantara beserta tabel-tabel yang dibutuhkan.
7. Buka aplikasi melalui browser: http://localhost/ppdb/

## Akun Admin Awal:

Superadmin
- admin: Admin@12345

Panitia
- panitia: Panitia@12345

Keuangan
- keuangan: Keuangan@12345

## Struktur File Terkait

```text
FiturUploadFoto/
├── admin/
│   └── detail.php
├── assets/
│   ├── app.js
│   └── style.css
├── includes/
│   └── ppdb.php
├── storage/
│   ├── .htaccess
│   └── uploads/
│       └── .htaccess
├── daftar.php
├── foto.php
├── bukti.php
├── database.sql
└── README.md
```

## Kesimpulan

Fitur upload pas foto 3x4 menambahkan proses validasi dan pengolahan gambar di sisi server. Foto yang disimpan memiliki ukuran dan rasio yang seragam, sedangkan pembatasan akses pada folder penyimpanan membantu melindungi file yang diunggah oleh pendaftar.

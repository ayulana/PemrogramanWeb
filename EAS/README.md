# SIMATK

Sistem Informasi Manajemen Inventaris Alat Tulis Kantor berbasis web. Dibuat untuk Ujian Praktik Pemrograman Web (soal No. 1, Inventory Management).

Aplikasi ini mengelola data barang, kategori, dan supplier, mencatat stok masuk dan keluar, menampilkan dashboard dengan grafik, serta memberi rekomendasi barang yang perlu dibeli lagi. Penjelasan lengkap tentang rancangan, informasi, fitur, dan desain database ada di [`perencanaan.md`](PERENCANAAN.md).

## Tim

Team Name: Nama Timnya Apa

| Nama | NIM |
|---|---|
| Sanchia Revana Koasasi | 5025251060 |
| Mas Ayu Lana Afiah | 5025251064 |

## Source Code & Deployment

[**Source Code**](atk/)
<br>
[**SIMATK Website**](https://pemrogramanweb-z87j.ethiodeploy.app/)

## Landing Page

<img width="948" height="539" alt="Screenshot 2026-12-15 224954" src="https://github.com/user-attachments/assets/30ca092c-19f3-4d41-b635-2d9a5eb73bf1" />
<img width="959" height="539" alt="Screenshot 2026-12-15 225002" src="https://github.com/user-attachments/assets/d8e6c12d-9ab8-4c92-bf64-345863cfcceb" />
<img width="959" height="539" alt="Screenshot 2026-12-15 225018" src="https://github.com/user-attachments/assets/7bb6fd90-c6bc-4a4b-8d30-e514eee8c927" />
<img width="959" height="539" alt="Screenshot 2026-12-15 225047" src="https://github.com/user-attachments/assets/644c4a34-cc56-432f-b895-906e9a4d4419" />
<img width="947" height="539" alt="Screenshot 2026-12-15 224901" src="https://github.com/user-attachments/assets/43ecd5bc-cc5e-4cde-ba56-7c791caaa493" />
<img width="947" height="539" alt="Screenshot 2026-12-15 224922" src="https://github.com/user-attachments/assets/0c3bf473-e8fc-4a98-8382-0b0324abeed1" />
<img width="946" height="539" alt="Screenshot 2026-12-15 224930" src="https://github.com/user-attachments/assets/de874108-daf4-4641-ad38-2364222e9607" />
<img width="944" height="539" alt="Screenshot 2026-12-15 224944" src="https://github.com/user-attachments/assets/97d12833-f25a-4894-b8c2-a472beef3908" />

## Teknologi

PHP 8 Native (PDO), MySQL, Bootstrap 5.3, JavaScript, dan Chart.js. Pustaka front end dimuat dari CDN, jadi komputer perlu terhubung ke internet saat aplikasi dibuka.

## Yang Dibutuhkan

- XAMPP (Apache, PHP 8 ke atas, dan MySQL/MariaDB)
- Browser
- Koneksi internet (untuk CDN Bootstrap, Chart.js, dan Google Fonts)

## Instalasi

1. **Salin project.** Letakkan folder project ke `htdocs` XAMPP dan beri nama `atk`, sehingga lokasinya `C:\xampp\htdocs\atk`.
2. **Jalankan server.** Buka XAMPP Control Panel, lalu Start **Apache** dan **MySQL**.
3. **Impor database.** Buka `http://localhost/phpmyadmin`, pilih tab **Import**, pilih file `database.sql`, lalu klik **Import**. File ini membuat database `db_atk` beserta tabel dan data contoh. Jika `db_atk` sudah ada, database lama akan dihapus dan dibuat ulang.
4. **Buka aplikasi** di `http://localhost/atk/`. Halaman pertama yang tampil adalah landing page.

> Folder `uploads/` untuk foto barang akan dibuat otomatis ketika foto pertama diunggah.

## Akun Bawaan

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Staf | `staf` | `staf123` |

## Cara Penggunaan

### Masuk dan keluar

1. Di landing page, klik **Masuk** (atau buka `login.php`).
2. Isi username dan password, lalu klik **Masuk**.
3. Untuk keluar, klik **Logout** di bagian bawah sidebar.

### Dashboard

Setelah login, dashboard menampilkan jumlah jenis barang, total stok, jumlah stok menipis dan habis, grafik stok, lima rekomendasi restock teratas, dan aktivitas terakhir. Jika ada barang yang stoknya menipis, banner peringatan merah muncul di bagian atas.

### Mengelola barang (Admin)

1. Buka menu **Barang**.
2. Isi form di bagian atas: kode, nama, kategori, supplier, satuan, stok, stok minimum, dan foto (opsional, JPG/PNG/WEBP maksimal 2 MB).
3. Klik simpan. Untuk mengubah atau menghapus, gunakan tombol di kolom **Aksi**. Penghapusan meminta konfirmasi dulu.
4. Barang yang sudah punya riwayat transaksi tidak bisa dihapus.

Staf hanya bisa melihat dan mencari data barang.

### Mengelola kategori dan supplier (Admin)

Buka menu **Kategori** atau **Supplier**, isi form singkat di atas tabel, lalu simpan. Kategori atau supplier yang masih dipakai suatu barang tidak bisa dihapus.

### Mencari data

Ketik di kolom pencarian pada halaman Barang, Kategori, atau Supplier. Hasil akan langsung muncul tanpa memuat ulang halaman. Barang bisa dicari berdasarkan kode, nama, atau kategori.

### Mencatat stok masuk dan keluar (Admin dan Staf)

1. Buka menu **Catat Stok**.
2. Pilih barang, jenis transaksi (**masuk** atau **keluar**), isi jumlah dan keterangan.
3. Klik **Simpan**. Stok barang otomatis bertambah atau berkurang.
4. Transaksi keluar ditolak jika jumlahnya melebihi stok yang ada, jadi stok tidak pernah minus.

### Melihat riwayat transaksi

Buka menu **Riwayat Stok**. Tabel bisa difilter berdasarkan jenis transaksi dan rentang tanggal, dan bisa diexport ke CSV.

### Rekomendasi restock

Buka menu **Rekomendasi Restock**. Tabel berisi barang yang perlu dibeli, lengkap dengan supplier dan saran jumlah beli. Angka di samping menu menunjukkan jumlah barang yang stoknya menipis.

Cara hitungnya:

- Barang masuk daftar jika stok sama dengan atau di bawah stok minimum, atau stok kurang dari separuh pemakaian 30 hari terakhir.
- Target stok = nilai terbesar antara 2 kali stok minimum dan total pemakaian 30 hari terakhir.
- Saran jumlah beli = target stok dikurangi stok saat ini.

### Import dan export CSV

- **Export (Admin dan Staf):** klik **Export CSV** di halaman Barang untuk mengunduh data barang. Riwayat transaksi diexport dari halaman Riwayat Stok.
- **Import (Admin):** di halaman Barang, pilih file CSV (maksimal 1 MB) lalu unggah.

Format kolom CSV untuk import:

```
kode,nama,kategori,supplier,satuan,stok,stok_min
ATK005,Spidol Hitam,Alat Tulis,CV Sumber Tulis,pcs,25,10
```

Catatan import:

- Kode barang yang sudah ada akan diperbarui, termasuk stoknya (perubahan ini tidak tercatat di riwayat).
- Kategori atau supplier yang belum ada dibuat otomatis (untuk supplier baru telepon dan alamat diisi `-`).
- Baris dengan data tidak lengkap atau stok bukan angka dilewati.

### Mengelola pengguna (Admin)

Buka menu **Pengguna** untuk menambah akun (username 3 sampai 50 huruf/angka, password minimal 6 karakter, role Admin atau Staf) atau menghapus akun.

## Hak Akses

| Fitur | Admin | Staf |
|---|---|---|
| Dashboard, lihat dan cari data | Ya | Ya |
| Catat stok masuk dan keluar, lihat riwayat | Ya | Ya |
| Export CSV dan rekomendasi restock | Ya | Ya |
| Tambah, ubah, hapus barang, kategori, supplier | Ya | Tidak |
| Import CSV | Ya | Tidak |
| Kelola pengguna | Ya | Tidak |

## Struktur Folder

```
atk/
├── config.php        # Koneksi database dan fungsi bantu
├── home.php          # Landing page
├── login.php         # Login
├── logout.php        # Logout
├── index.php         # Dashboard
├── data.php          # Barang, kategori, supplier, dan live search
├── stok.php          # Catat stok masuk dan keluar
├── riwayat.php       # Riwayat transaksi
├── restock.php       # Rekomendasi restock
├── io.php            # Import dan export CSV
├── users.php         # Kelola pengguna
├── database.sql      # Skrip database dan data contoh
├── .htaccess         # Menjadikan home.php halaman pertama
├── assets/           
│   ├── style.css
│   ├── landing.css
│   ├── app.js   
│   └── landing.js
└── uploads/          # Foto barang (dibuat otomatis)
```

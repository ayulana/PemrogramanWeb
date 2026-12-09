# Laporan Perencanaan Proyek

## Ujian Praktik Pemrograman Web Berbasis Project

**SIMATK: Sistem Informasi Manajemen Inventaris Alat Tulis Kantor Berbasis Web**

## Identitas Tim

| Keterangan | Isi |
|---|---|
| Nama tim | Nama Timnya Apa |
| Mata kuliah | Pemrograman Web |
| Pilihan soal | No. 1, Inventory Management |
| Nama aplikasi | SIMATK |

Anggota tim:

| No | Nama | NIM |
|---|---|---|
| 1 | Sanchia Revana Koasasi | 5025251060 | 
| 2 | Mas Ayu Lana Afiah | 5025251064 | 

## 1. Nama Aplikasi

Nama aplikasi: **SIMATK**

SIMATK adalah aplikasi web untuk mengelola persediaan alat tulis kantor (ATK): data barang, kategori, supplier, dan stok. Nama ini dipilih karena pendek, mudah diingat, dan langsung menggambarkan fungsi aplikasinya, yaitu menyimpan dan memantau stok barang.

## 2. Deskripsi Aplikasi

Banyak kantor dan instansi kecil, terutama yang berada di lingkungan kampus dan sekolah, masih mencatat stok ATK di buku tulis atau spreadsheet. Cara ini sering menimbulkan masalah: jumlah stok di catatan berbeda dengan stok di lemari persediaan, riwayat barang masuk dan keluar sulit ditelusuri, dan baru disadari sebuah barang habis setelah ada divisi yang membutuhkannya.

SIMATK dibuat untuk mengatasi masalah tersebut. Aplikasi ini mengelola data barang, kategori, dan supplier dalam satu tempat, mencatat setiap perubahan stok sebagai transaksi, dan menampilkan ringkasan kondisi stok lewat dashboard dan grafik. Barang yang hampir habis ditandai otomatis, dan sistem memberi daftar rekomendasi barang yang perlu dibeli lagi beserta supplier-nya.

Pengguna aplikasi terbagi menjadi dua peran. Admin (pengelola bagian umum) bisa mengelola seluruh data, termasuk menghapus data dan mengatur akun pengguna. Staf hanya bisa mencatat stok masuk dan keluar serta melihat data. Pembagian ini menjaga data tetap aman dari perubahan yang tidak disengaja.

Aplikasi berjalan di browser, dibangun dengan PHP Native dan MySQL di sisi server, serta Bootstrap 5 dan JavaScript di sisi tampilan, sehingga bisa dipakai dari komputer maupun HP.

## 3. Teknologi yang Digunakan

| Kategori | Teknologi | Kegunaan |
|---|---|---|
| Front end | HTML5 | Struktur halaman |
| | CSS3 | Penyesuaian tampilan di luar Bootstrap |
| | Bootstrap 5.3 | Layout responsive, komponen, tabel, form, badge, alert |
| | Bootstrap Icons | Ikon pada landing page |
| | JavaScript | Validasi form, live search, konfirmasi hapus, interaksi halaman |
| | Chart.js | Grafik stok di dashboard |
| Back end | PHP 8 Native (PDO) | Logika aplikasi, autentikasi, CRUD, import dan export |
| Database | MySQL | Penyimpanan data |
| Tools | VS Code, XAMPP, browser, phpMyAdmin | Pengembangan, server lokal, dan pengujian |

Seluruh pustaka front end (Bootstrap, Bootstrap Icons, dan Chart.js) serta font Plus Jakarta Sans (Google Fonts) dimuat dari CDN sehingga tidak perlu proses instalasi tambahan.

## 4. Fitur Aplikasi

### 4.1 Fitur Inti

| No | Fitur | Penjelasan |
|---|---|---|
| 1 | Login dan logout | Autentikasi pengguna. Password disimpan dengan `password_hash()` dan diperiksa dengan `password_verify()`. Sesi diregenerasi setelah login. |
| 2 | Dashboard | Menampilkan jumlah jenis barang, total stok, jumlah stok menipis, jumlah stok habis, rekomendasi restock, aktivitas terbaru, dan grafik. |
| 3 | CRUD barang | Tambah, lihat, ubah, dan hapus data barang (kode, nama, kategori, supplier, satuan, stok, stok minimum, foto). |
| 4 | CRUD kategori | Kelola kategori barang. |
| 5 | CRUD supplier | Kelola data pemasok (nama, telepon, alamat). |
| 6 | Pencarian | Cari barang berdasarkan kode, nama, atau kategori. |
| 7 | Stok masuk dan keluar | Mencatat perubahan stok. Stok otomatis bertambah atau berkurang dan tidak boleh bernilai minus. |
| 8 | Validasi form | Dilakukan tiga lapis: atribut HTML, JavaScript, dan PHP di server. |
| 9 | Tampilan responsive | Nyaman dipakai di desktop dan HP. |
| 10 | Keamanan dasar | Prepared statements (PDO), token CSRF di setiap form POST, escape output dengan `htmlspecialchars()`. |
| 11 | Landing page | Halaman awal publik sebelum login yang memperkenalkan aplikasi: hero, statistik, fitur, cara kerja, kondisi stok dari database, peran pengguna, dan tombol Masuk. |

### 4.2 Fitur Tambahan yang Direncanakan

| No | Fitur | Penjelasan |
|---|---|---|
| 1 | Peringatan stok menipis | Setiap barang punya batas stok minimum. Barang yang stoknya sama dengan atau di bawah batas itu diberi label Menipis berwarna merah di tabel barang, lencana jumlah di menu, dan muncul sebagai banner peringatan di dashboard. |
| 2 | Live search tanpa reload | Hasil pencarian muncul saat pengguna mengetik. JavaScript memanggil `data.php` dengan `fetch()` dan hanya memperbarui isi tabel, jadi halaman tidak dimuat ulang. |
| 3 | Upload foto barang | Setiap barang bisa diberi foto. File divalidasi (hanya JPG, PNG, dan WEBP, tipenya dicek dari isi file, ukuran maksimal 2 MB), diberi nama acak, lalu disimpan di folder `uploads/`. Thumbnail tampil di tabel barang. |
| 4 | Riwayat stok masuk dan keluar | Setiap perubahan stok tercatat sebagai satu baris transaksi: barang, jenis, jumlah, keterangan, waktu, dan pengguna yang mencatat. Riwayat bisa difilter berdasarkan jenis dan tanggal. |
| 5 | Role pengguna (Admin dan Staf) | Admin bisa mengelola semua data, menghapus data, dan mengelola akun pengguna. Staf hanya bisa melihat data dan mencatat stok masuk dan keluar. Pembatasan diperiksa di server, bukan hanya dengan menyembunyikan tombol. |
| 6 | Rekomendasi restock otomatis | Sistem menghitung target stok sebagai nilai terbesar antara dua kali stok minimum dan total pemakaian (transaksi keluar) 30 hari terakhir. Barang yang stoknya sama dengan atau di bawah batas minimum, atau kurang dari separuh pemakaian 30 hari, masuk daftar restock, lengkap dengan nama supplier dan saran jumlah beli (target dikurangi stok saat ini). |
| 7 | Import dan export data | Export data barang dan riwayat transaksi ke file CSV yang bisa dibuka di Excel. Import data barang dari file CSV dengan pemeriksaan format. Kode barang yang sudah ada diperbarui, dan stoknya ikut diganti (perubahan ini tidak tercatat di riwayat). |
| 8 | Grafik stok | Dashboard menampilkan grafik batang stok dibanding stok minimum (10 barang terendah), grafik donat stok per kategori, dan grafik garis transaksi masuk dan keluar 7 hari terakhir menggunakan Chart.js. |

### 4.3 Hak Akses Peran

| Fitur | Admin | Staf |
|---|---|---|
| Login, logout, dashboard | Ya | Ya |
| Melihat dan mencari barang, kategori, supplier | Ya | Ya |
| Mencatat stok masuk dan keluar | Ya | Ya |
| Melihat riwayat transaksi | Ya | Ya |
| Tambah dan ubah barang, kategori, supplier | Ya | Tidak |
| Hapus data | Ya | Tidak |
| Import data | Ya | Tidak |
| Export data dan lihat rekomendasi restock | Ya | Ya |
| Kelola akun pengguna | Ya | Tidak |

## 5. Desain UI

### 5.1 Konsep Tampilan

Tampilan dibuat bersih dan sederhana supaya mudah dipakai oleh pengguna yang tidak terbiasa dengan aplikasi rumit. Semua halaman setelah login memakai kerangka yang sama: sidebar menu di kiri, header di atas berisi judul halaman dan nama pengguna, dan konten di sebelah kanan. Rancangan dashboard terinspirasi dari tampilan admin dashboard inventaris dengan palet warna marun dan krem bergradasi.

| Elemen | Pilihan |
|---|---|
| Warna utama | Marun `#59171B` (tombol utama, judul halaman, grafik) |
| Warna aksen | Peach `#FED7B8` (menu aktif, kartu statistik, grafik) |
| Warna latar | Krem `#F7EFE9` |
| Gradasi | Sidebar memakai gradasi marun gelap `#2E0B0E`, marun `#59171B`, dan cokelat `#633A2C`. Kartu statistik utama memakai gradasi marun `#59171B`, cokelat `#633A2C`, dan rose `#985F58` |
| Warna status | Merah untuk stok menipis dan stok keluar, hijau untuk stok aman dan stok masuk |
| Font | Plus Jakarta Sans (Google Fonts), dengan font sistem sebagai cadangan |
| Komponen | Card, table-responsive, form-control, badge, alert dari Bootstrap 5 |

### 5.2 Peta Halaman

| Halaman | File | Akses |
|---|---|---|
| Landing page | `home.php` | Umum |
| Login | `login.php` | Umum |
| Logout | `logout.php` | Admin, Staf |
| Dashboard | `index.php` | Admin, Staf |
| Data barang | `data.php?t=barang` | Admin, Staf (staf hanya lihat) |
| Data kategori | `data.php?t=kategori` | Admin, Staf (staf hanya lihat) |
| Data supplier | `data.php?t=supplier` | Admin, Staf (staf hanya lihat) |
| Stok masuk dan keluar | `stok.php` | Admin, Staf |
| Riwayat transaksi | `riwayat.php` | Admin, Staf |
| Rekomendasi restock | `restock.php` | Admin, Staf |
| Import dan export | `io.php` (diakses dari halaman Barang) | Admin (import), Admin dan Staf (export) |
| Kelola pengguna | `users.php` | Admin |

### 5.3 Rancangan Tiap Halaman

**Landing page.** Halaman pertama yang dibuka saat aplikasi diakses, sebelum login. Dari atas ke bawah: (1) navbar dengan tombol Masuk, (2) hero berisi judul, penjelasan singkat, tombol Masuk, dan pratinjau dashboard, (3) deretan nama barang yang berjalan dan statistik (jenis barang, total stok, kategori, supplier, transaksi), (4) kartu fitur unggulan, (5) langkah cara kerja, (6) kondisi stok saat ini dan rekomendasi restock yang diambil langsung dari database, (7) penjelasan peran Admin dan Staf beserta fitur keamanan, (8) ajakan Masuk dan footer. Memakai palet warna dan font yang sama dengan dashboard.

**Login.** Kartu login di tengah layar dengan kolom username dan password serta tombol Masuk. Pesan kesalahan tampil sebagai alert di atas form.

**Dashboard.** Dari atas ke bawah: (1) banner peringatan merah berisi jumlah dan nama barang stok menipis (tampil jika ada), (2) empat kartu statistik berjajar (jenis barang, total stok, stok menipis, stok habis), (3) dua grafik berdampingan, yaitu batang stok dibanding minimum dan donat stok per kategori, (4) grafik garis transaksi 7 hari terakhir dan lima rekomendasi restock teratas, (5) enam aktivitas terakhir. Di layar HP semua bagian ini tersusun vertikal.

**Data barang.** Bagian atas berisi form tambah dan ubah barang (hanya tampil untuk admin), tombol Export CSV, form Import CSV (admin), dan kolom live search. Di bawahnya tabel dengan kolom foto, kode, nama, kategori, supplier, satuan, stok, stok minimum, status, dan aksi (admin). Stok yang menipis diberi badge merah. Tombol Hapus meminta konfirmasi lebih dulu.

**Kategori dan supplier.** Satu form singkat di atas (hanya tampil untuk admin) dan tabel data di bawahnya, masing-masing dengan kolom pencarian.

**Stok masuk dan keluar.** Satu baris form berisi pilihan barang (menampilkan stok saat ini), jenis transaksi, jumlah, dan keterangan, lalu tombol Simpan. Di bawahnya tabel 100 transaksi terakhir.

**Riwayat transaksi.** Tabel lengkap dengan filter jenis dan rentang tanggal, serta tombol export CSV.

**Rekomendasi restock.** Penjelasan singkat cara perhitungan di bagian atas, lalu tabel berisi barang yang perlu dibeli: kode, nama barang, supplier, stok sekarang, stok minimum, pemakaian 30 hari terakhir, dan saran jumlah beli.

**Import dan export.** Tombol Export CSV dan form unggah file CSV (admin) berada di halaman Barang. File hasil export bisa dipakai sebagai template import. Export riwayat transaksi ada di halaman Riwayat transaksi.

**Kelola pengguna.** Tabel akun dengan kolom username, role, dan aksi hapus. Form tambah akun memuat username, password (minimal 6 karakter), dan pilihan role Admin atau Staf.

### 5.4 Responsive

Layout memakai sistem grid Bootstrap (`col-6 col-lg-3` dan sejenisnya). Sidebar disembunyikan di layar kecil dan dibuka dengan tombol Menu, dan semua tabel dibungkus `table-responsive` supaya bisa digeser ke samping di HP.

## 6. Desain Tabel Database

Nama database: `db_atk`. Mesin penyimpanan InnoDB (default MySQL/MariaDB di XAMPP), dan koneksi PDO memakai karakter set utf8mb4. Terdiri dari lima tabel.

### 6.1 Tabel `users`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| username | VARCHAR(50) | Unik, wajib diisi |
| password | VARCHAR(255) | Hasil `password_hash()` |
| role | ENUM('admin','staf') | Hak akses, default 'staf' |

### 6.2 Tabel `kategori`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | Unik, wajib diisi |

### 6.3 Tabel `supplier`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| nama | VARCHAR(100) | Wajib diisi |
| telepon | VARCHAR(20) | Wajib diisi |
| alamat | VARCHAR(200) | Wajib diisi |

### 6.4 Tabel `barang`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| kode | VARCHAR(20) | Unik, contoh ATK001 |
| nama | VARCHAR(100) | Nama barang |
| kategori_id | INT | Foreign key ke `kategori.id` |
| supplier_id | INT | Foreign key ke `supplier.id` |
| satuan | VARCHAR(20) | pcs, rim, box, dan sebagainya |
| stok | INT | Jumlah stok saat ini, default 0 |
| stok_min | INT | Batas stok minimum untuk peringatan, default 5 |
| foto | VARCHAR(40) | Nama file foto, boleh kosong |

### 6.5 Tabel `transaksi`

| Kolom | Tipe | Keterangan |
|---|---|---|
| id | INT, AUTO_INCREMENT | Primary key |
| barang_id | INT | Foreign key ke `barang.id` |
| jenis | ENUM('masuk','keluar') | Jenis transaksi |
| jumlah | INT | Jumlah barang, minimal 1 (divalidasi di PHP) |
| keterangan | VARCHAR(200) | Catatan, boleh kosong |
| user | VARCHAR(50) | Username pencatat transaksi (disimpan sebagai teks, bukan foreign key) |
| tanggal | DATETIME | Default waktu sekarang |

### 6.6 Relasi Antar Tabel

| Relasi | Jenis | Penjelasan |
|---|---|---|
| kategori ke barang | 1 ke banyak | Satu kategori memiliki banyak barang |
| supplier ke barang | 1 ke banyak | Satu supplier memasok banyak barang |
| barang ke transaksi | 1 ke banyak | Satu barang punya banyak riwayat transaksi |

Barang yang sudah memiliki transaksi, serta kategori dan supplier yang masih dipakai barang, tidak bisa dihapus agar riwayat data tetap utuh. Rekomendasi restock tidak punya tabel sendiri karena dihitung langsung dari tabel `barang` dan `transaksi`. Pengguna pencatat transaksi disimpan sebagai teks username di kolom `user`, sehingga tabel `users` tidak berelasi langsung dengan `transaksi`.

```mermaid
erDiagram
    kategori ||--o{ barang : memiliki
    supplier ||--o{ barang : memasok
    barang ||--o{ transaksi : tercatat

    users {
        int id PK
        varchar username
        varchar password
        enum role
    }
    kategori {
        int id PK
        varchar nama
    }
    supplier {
        int id PK
        varchar nama
        varchar telepon
        varchar alamat
    }
    barang {
        int id PK
        varchar kode
        varchar nama
        int kategori_id FK
        int supplier_id FK
        varchar satuan
        int stok
        int stok_min
        varchar foto
    }
    transaksi {
        int id PK
        int barang_id FK
        enum jenis
        int jumlah
        varchar keterangan
        varchar user
        datetime tanggal
    }
```

## 7. Arsitektur Aplikasi

### 7.1 Front End

| Bagian | Isi |
|---|---|
| Struktur | HTML5, halaman dirender oleh PHP dengan template header dan footer yang dipakai bersama |
| Gaya | Bootstrap 5.3 dari CDN, ditambah `assets/style.css` untuk warna dan penyesuaian kecil |
| Interaksi | `assets/app.js`: validasi form, konfirmasi hapus, dan live search lewat `fetch()` |
| Landing page | `home.php` dengan `assets/landing.css` (gaya) dan `assets/landing.js` (animasi, angka berjalan, efek scroll), ikon dari Bootstrap Icons |
| Grafik | Chart.js dari CDN, data dihitung di `index.php` lalu disisipkan sebagai JSON ke skrip halaman |

### 7.2 Back End

| Bagian | Isi |
|---|---|
| Bahasa | PHP 8 Native tanpa framework |
| Koneksi database | PDO dengan prepared statements, diatur di `config.php` |
| Autentikasi | Sesi PHP, `password_hash()` dan `password_verify()`, `session_regenerate_id()` setelah login |
| Otorisasi | Fungsi pemeriksa role dipanggil di awal setiap halaman yang dibatasi |
| Keamanan form | Token CSRF pada semua form POST, escape output, validasi input di server |
| Live search | `data.php` dengan parameter `ajax=1` mengembalikan potongan tabel HTML tanpa layout |
| Upload | Validasi tipe (dicek dari isi file) dan ukuran file, nama file diacak, disimpan di `uploads/` |
| Import dan export | Baca dan tulis CSV memakai `fgetcsv()` dan `fputcsv()` |

### 7.3 Alur Pencatatan Stok

1. Pengguna memilih barang, jenis transaksi, dan jumlah di halaman Stok, lalu menekan Simpan.
2. JavaScript dan atribut HTML memeriksa form sebelum dikirim.
3. `stok.php` memeriksa token CSRF, hak akses, dan validitas input.
4. Server memulai transaksi database, memperbarui kolom `stok` hanya jika hasilnya tidak minus, lalu menambah baris di tabel `transaksi`.
5. Jika berhasil, database di-commit dan pengguna kembali ke halaman Stok dengan pesan sukses. Jika stok tidak cukup, proses dibatalkan.

### 7.4 Struktur Folder

| Lokasi | Isi |
|---|---|
| `atk/config.php` | Koneksi database, fungsi bantu, layout |
| `atk/home.php` | Landing page (halaman awal sebelum login) |
| `atk/.htaccess` | Mengatur `home.php` sebagai halaman pertama saat folder `atk/` dibuka |
| `atk/login.php`, `logout.php` | Autentikasi |
| `atk/index.php` | Dashboard |
| `atk/data.php` | CRUD barang, kategori, supplier (parameter `t`) dan live search |
| `atk/stok.php`, `riwayat.php` | Stok masuk dan keluar, riwayat transaksi |
| `atk/restock.php` | Rekomendasi restock |
| `atk/io.php` | Import dan export CSV barang |
| `atk/users.php` | Kelola pengguna (admin) |
| `atk/assets/` | `style.css`, `app.js`, `landing.css`, `landing.js` |
| `atk/uploads/` | Foto barang |
| `atk/database.sql` | Skrip pembuatan database dan data contoh |
| `atk/README.md` | Petunjuk instalasi dan penggunaan |

## 8. Design UI

### Halaman Beranda
<img width="453" height="389" alt="image" src="https://github.com/user-attachments/assets/c1680b88-5169-4b6b-a412-914afc2d17b2" />
<br>
<img width="453" height="125" alt="image" src="https://github.com/user-attachments/assets/88f4b842-35a1-4452-90db-8811679290a2" />

### Halaman Login
<img width="453" alt="Screenshot 2026-12-09 203048" src="https://github.com/user-attachments/assets/2159375c-859b-4519-9591-6aacf3563170" />

### Halaman Fitur
<img width="453" height="388" alt="image" src="https://github.com/user-attachments/assets/a86004b9-41ed-4f5f-8bfe-ec7a21a0333c" />

### Halaman Cara Kerja
<img width="453" height="235" alt="image" src="https://github.com/user-attachments/assets/627aea93-a5d1-4679-9447-36e580574a35" />

### Halaman Kondisi Stok
<img width="453" height="321" alt="image" src="https://github.com/user-attachments/assets/660eb43a-9a95-4729-bce3-ac9263bb168b" />

### Halaman Peran
<img width="453" height="275" alt="image" src="https://github.com/user-attachments/assets/0af94579-9743-445f-9714-42d385b37827" />
<br>
<img width="453" height="212" alt="image" src="https://github.com/user-attachments/assets/b962a43d-0d13-4b29-8563-04cb62cb98af" />

### Halaman Dashboard
<img width="453" alt="Screenshot 2026-12-09 203338" src="https://github.com/user-attachments/assets/ef1abcfd-5f6a-4778-9b37-c1b58da6adf2" />
<br>
<img width="453" alt="Screenshot 2026-12-09 203347" src="https://github.com/user-attachments/assets/62822372-ef01-418d-bb08-9f79e0cae74d" />

### Halaman Barang
#### Admin
<img width="453" alt="Screenshot 2026-12-09 203401" src="https://github.com/user-attachments/assets/64194ef0-a7da-4092-ac42-d5a84fff0040" />

#### Staf
<img width="453" alt="Screenshot 2026-12-09 203618" src="https://github.com/user-attachments/assets/38da9450-1464-4a62-b709-028c904c14b7" />

### Halaman Kategori
#### Admin
<img width="453" alt="Screenshot 2026-12-09 203408" src="https://github.com/user-attachments/assets/e1dd3053-753b-4364-a611-96726c228691" />

#### Staf
<img width="453" alt="Screenshot 2026-12-09 203625" src="https://github.com/user-attachments/assets/1b602b47-53c0-4bd6-bb6e-ebcf434113e5" />

### Halaman Supplier
#### Admin
<img width="453" alt="Screenshot 2026-12-09 203417" src="https://github.com/user-attachments/assets/15ca2077-4ad6-4bc9-9b69-9eb93d910e07" />

#### Staf
<img width="453" alt="Screenshot 2026-12-09 203632" src="https://github.com/user-attachments/assets/223dc347-5b14-47ca-896e-fdaa148fcbe1" />

### Halaman Catat Stok
#### Admin
<img width="453" alt="Screenshot 2026-12-09 203427" src="https://github.com/user-attachments/assets/e1900b07-35a7-4991-aca2-8b9167a524e2" />

#### Staf
<img width="453" alt="Screenshot 2026-12-09 203640" src="https://github.com/user-attachments/assets/a2960347-7fe9-4e57-b27b-30444510a0b6" />

### Halaman Riwayat Stok
#### Admin
<img width="453" alt="Screenshot 2026-12-09 203439" src="https://github.com/user-attachments/assets/e6be494c-04a2-4089-8722-52c0743b54a1" />

#### Staf
<img width="453" alt="Screenshot 2026-12-09 203650" src="https://github.com/user-attachments/assets/4314909e-479f-4762-9191-a3e807449e6e" />

### Halaman Rekomendasi Restock
#### Admin
<img width="453" alt="Screenshot 2026-12-09 203453" src="https://github.com/user-attachments/assets/a3cb777f-9578-4752-99eb-18e7cf4220f7" />

#### Staf
<img width="453" alt="Screenshot 2026-12-09 203658" src="https://github.com/user-attachments/assets/cf08bfe8-3d69-4253-a4ff-2039ae3a9ced" />

### Halaman Pengguna (Khusus Admin)
<img width="453" alt="Screenshot 2026-12-09 203504" src="https://github.com/user-attachments/assets/6cdb9570-c246-4f01-b147-619254c1b1bf" />




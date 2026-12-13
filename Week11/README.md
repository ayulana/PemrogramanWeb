# Latihan LaundryCrafty

- Nama: Mas Ayu Lana Afiah
- NRP: 5025251064
- Kelas: Pemrograman Web B

---

## Penjelasan Aplikasi
 
LaundryCrafty adalah aplikasi web untuk mengelola usaha laundry: data pelanggan, jenis layanan, transaksi, status cucian, dan laporan pendapatan. Aplikasi dibuat dengan PHP 8 (back-end), MySQL/MariaDB (database), serta Bootstrap 5 dan Chart.js (front-end). Perhitungan harga dilakukan otomatis berdasarkan berat cucian dan harga per kg layanan.

**Fitur utama:**

| Fitur | Keterangan |
|---|---|
| Autentikasi | Login/logout dengan sesi PHP; password disimpan memakai `password_hash()` |
| Role-based access | Tiga peran: Admin, Kasir, Pelanggan, masing-masing punya menu berbeda |
| Manajemen pelanggan | Tambah, ubah, hapus, dan cari pelanggan (nama / no. HP) |
| Manajemen layanan | Cuci Kering, Cuci Setrika, Express, lengkap dengan harga per kg dan estimasi hari |
| Transaksi | Input transaksi, total harga dihitung otomatis, tanggal selesai terisi otomatis |
| Status cucian | Proses, Selesai, Sudah Diambil |
| Nota | Nota transaksi yang bisa dicetak |
| Laporan | Pendapatan harian, mingguan, bulanan dengan filter tanggal dan grafik |
| Dashboard | Statistik jumlah pelanggan, transaksi, pendapatan, dan grafik (Chart.js) |
| Portal pelanggan | Pelanggan login untuk melihat status cucian dan riwayat transaksinya |
| API JSON (opsional) | Endpoint REST untuk pelanggan, transaksi, dan laporan |

## Soal (Studi Kasus)

Membuat sistem manajemen usaha laundry berbasis web yang mengotomatisasi pencatatan pelanggan, layanan, transaksi, dan laporan pendapatan menggunakan database MySQL.
 
## Cara Menjalankan
 
1. Salin folder `laundrycrafty` ke `C:\xampp\htdocs\` (Laragon: `C:\laragon\www\`).
2. Nyalakan Apache dan MySQL di XAMPP Control Panel.
3. Buka `http://localhost/phpmyadmin`, pilih tab Import, pilih file `database.sql`. Database `laundrycrafty` beserta tabel dan data contoh akan dibuat otomatis.
4. Buka `http://localhost/laundrycrafty/` lalu login.

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Kasir | `kasir` | `kasir123` |
| Pelanggan | `budi` | `pelanggan123` |

## Alur Penggunaan

1. Admin atau kasir login ke sistem.
2. Kasir menambahkan data pelanggan baru (jika belum terdaftar) di menu Pelanggan.
3. Kasir membuat transaksi baru di menu Transaksi: pilih pelanggan, layanan, dan isi berat.
4. Sistem menghitung total harga otomatis (`berat x harga per kg`) lalu menampilkan nota.
5. Kasir memperbarui status cucian: Proses, Selesai, Sudah Diambil.
6. Admin melihat laporan pendapatan di menu **Laporan** dan grafik di **Dashboard**.
 
## Struktur Database

| Tabel | Kolom |
|---|---|
| `pelanggan` | id_pelanggan (PK), nama, alamat, no_hp, created_at |
| `layanan` | id_layanan (PK), nama_layanan, harga_per_kg, estimasi_hari |
| `transaksi` | id_transaksi (PK), id_pelanggan (FK), id_layanan (FK), tanggal_masuk, tanggal_selesai, berat, total_harga, status |
| `user` | id_user (PK), username, password, role, id_pelanggan (FK, opsional) |

## Cara Kerja dan Penjelasan Kode

### 1. Koneksi dan helper (`config/koneksi.php`, `includes/auth.php`)

Semua halaman memuat `includes/auth.php`, yang memulai sesi, membuka koneksi database, dan menyediakan fungsi bantu.
 
| Kode | Fungsi |
|---|---|
| `new mysqli(...)` | Membuka koneksi ke MySQL |
| `q($db, $sql, $params)` | Menjalankan prepared statement dengan parameter, mencegah SQL injection |
| `e()` | `htmlspecialchars` untuk mencegah XSS saat menampilkan data |
| `csrf_field()` / `csrf_check()` | Token CSRF pada setiap form POST |
| `require_role('admin', 'kasir')` | Memblokir halaman jika role tidak sesuai (HTTP 403) atau belum login (diarahkan ke login) |
| `session_name('LAUNDRYCRAFTY_SID')` | Nama sesi khusus agar tidak bentrok dengan project lain di `localhost` |
| `flash()` | Pesan sukses/gagal sekali tampil setelah redirect |

### 2. Login dan logout (`login.php`, `logout.php`)

Form mengirim username dan password. Server mencari user dengan prepared statement, lalu memeriksa password dengan `password_verify()`. Jika benar, `session_regenerate_id(true)` dipanggil (mencegah session fixation) dan data user disimpan di sesi. Admin dan kasir diarahkan ke Dashboard, pelanggan ke `portal.php`. `logout.php` mengosongkan sesi dan menghapus cookie.

### 3. Dashboard (`index.php`)
 
Menampilkan empat kartu statistik (jumlah pelanggan, transaksi, transaksi yang sedang diproses, pendapatan bulan ini), grafik batang pendapatan 7 hari terakhir, grafik donat komposisi status, dan lima transaksi terbaru. Hari tanpa transaksi diisi 0 agar grafik tidak berlubang.

### 4. Pelanggan dan layanan (`pelanggan.php`, `layanan.php`)
 
Satu file menangani daftar, form tambah/ubah, dan hapus. Form tambah dan ubah memakai form yang sama. Validasi dilakukan dua kali: atribut HTML5 + Bootstrap `needs-validation` di browser, dan pengecekan ulang di PHP (panjang nama, format no. HP dengan regex, rentang harga). Penghapusan hanya untuk admin dan memakai `POST` dengan konfirmasi. Jika data masih dipakai transaksi, database menolak dan muncul pesan yang ramah. Halaman layanan hanya bisa diakses admin.

### 5. Transaksi (`transaksi_tambah.php`, `transaksi.php`)
 
| Kode | Fungsi |
|---|---|
| `JOIN pelanggan ... JOIN layanan ...` | Menampilkan nama pelanggan dan layanan, bukan id |
| `badge bg-warning / bg-info / bg-success` | Warna label status |
| `table-responsive` | Tabel bisa digeser di layar kecil |
| `d-flex gap-1` | Dropdown status dan tombol sejajar |

### 6. Nota (`nota.php`)

Menampilkan rincian transaksi dalam satu kartu. Tombol cetak memanggil `window.print()`, dan class `no-print` menyembunyikan menu serta tombol saat dicetak. Pelanggan hanya boleh membuka nota miliknya sendiri.

### 7. Laporan (`laporan.php`, khusus admin)

Admin memilih periode (harian, mingguan, bulanan) dan rentang tanggal. Query `GROUP BY` berbeda untuk tiap periode: tanggal untuk harian, `YEARWEEK(tanggal_masuk, 1)` untuk mingguan, dan `DATE_FORMAT(tanggal_masuk, '%Y-%m')` untuk bulanan. Hasilnya ditampilkan sebagai tabel dengan total, kartu ringkasan, dan grafik garis. Pendapatan dihitung berdasarkan tanggal masuk cucian.

### 8. Pengguna dan portal pelanggan (`user.php`, `portal.php`)

Admin membuat akun kasir atau pelanggan; akun pelanggan wajib dihubungkan ke data pelanggan. Password disimpan dengan `password_hash()`. Pelanggan yang login hanya melihat riwayat transaksi dan status cucian miliknya.

### 9. API (`api.php`, `.htaccess`)

`.htaccess` mengubah URL `/api/...` menjadi `api.php?route=...`. Request tulis (`POST`, `PUT`) wajib memakai header `X-API-KEY` (diatur di `config/koneksi.php`), sedangkan `GET` juga bisa memakai sesi login admin/kasir. Data input divalidasi dan respons berupa JSON dengan kode HTTP yang sesuai (200, 201, 401, 404, 422).

| Endpoint | Fungsi |
|---|---|
| `GET /api/pelanggan` | Semua data pelanggan |
| `POST /api/transaksi` | Tambah transaksi, body: `{"id_pelanggan":1,"id_layanan":2,"berat":3.5}` |
| `GET /api/transaksi/{id}` | Detail satu transaksi |
| `PUT /api/transaksi/{id}` | Ubah status, body: `{"status":"Selesai"}` |
| `GET /api/laporan?periode=hari\|minggu\|bulan` | Ringkasan dan rincian pendapatan |

Contoh:

```
curl -H "X-API-KEY: laundrycrafty-secret-key" http://localhost/laundrycrafty/api/pelanggan
curl -X PUT -H "X-API-KEY: laundrycrafty-secret-key" -d '{"status":"Selesai"}' http://localhost/laundrycrafty/api/transaksi/1
```

## Struktur File

```
laundrycrafty/
├── database.sql           # skema, relasi, dan data contoh
├── README.md              # laporan ini
├── .htaccess              # rewrite URL /api/...
├── router.php             # opsional: untuk php -S (server bawaan PHP)
├── config/
│   └── koneksi.php        # koneksi database, API key, fungsi q()
├── includes/
│   ├── auth.php           # sesi, CSRF, role, helper
│   ├── header.php         # navbar menurut role
│   └── footer.php         # script Bootstrap + validasi form
├── login.php              # halaman login
├── logout.php             # keluar
├── index.php              # dashboard statistik dan grafik
├── pelanggan.php          # CRUD pelanggan
├── layanan.php            # CRUD layanan (admin)
├── transaksi.php          # daftar, pencarian, ubah status
├── transaksi_tambah.php   # form transaksi baru
├── nota.php               # nota cetak
├── laporan.php            # laporan pendapatan (admin)
├── user.php               # manajemen pengguna (admin)
├── portal.php             # portal pelanggan
└── api.php                # API JSON
```

## Hasil 
<img width="959" height="436" alt="Screenshot 2026-12-13 123205" src="https://github.com/user-attachments/assets/85be76fd-9a27-480a-9c4c-d4e088dfc1d7" />
<img width="951" height="438" alt="Screenshot 2026-12-13 124816" src="https://github.com/user-attachments/assets/5ac4b09d-3d26-4244-b577-a160205cb23c" />
<img width="779" height="435" alt="Screenshot 2026-12-13 124829" src="https://github.com/user-attachments/assets/af2eb93e-fac6-442e-b0f8-496a93acabaf" />
<img width="959" height="472" alt="Screenshot 2026-12-13 122740" src="https://github.com/user-attachments/assets/3dde02b1-4fa1-4256-8a94-bc93cb868d97" />
<img width="959" height="452" alt="Screenshot 2026-12-13 122758" src="https://github.com/user-attachments/assets/b32d0e07-2321-4856-8cd6-b3c9290b1c6d" />
<img width="959" height="444" alt="Screenshot 2026-12-13 122805" src="https://github.com/user-attachments/assets/cdda74c7-9a96-49c4-9602-5329e404225e" />
<img width="957" height="439" alt="Screenshot 2026-12-13 122815" src="https://github.com/user-attachments/assets/381c802e-0cd8-4260-8424-356fd352720a" />
<img width="959" height="437" alt="Screenshot 2026-12-13 122824" src="https://github.com/user-attachments/assets/3b55accb-a97a-457f-b5a1-153c2b9953e6" />
<img width="956" height="427" alt="Screenshot 2026-12-13 122908" src="https://github.com/user-attachments/assets/24185ca5-cc24-448d-830b-8da5c43ab2a8" />
<img width="959" height="437" alt="Screenshot 2026-12-13 122925" src="https://github.com/user-attachments/assets/f6c90416-6842-441b-b407-5e75958688d2" />
<img width="958" height="441" alt="Screenshot 2026-12-13 122935" src="https://github.com/user-attachments/assets/7ed0d43d-95b2-49c4-a153-355288e50614" />
<img width="959" height="437" alt="Screenshot 2026-12-13 123008" src="https://github.com/user-attachments/assets/870a8669-e54a-40c1-8096-8e365bebe40d" />
<img width="959" height="439" alt="Screenshot 2026-12-13 123028" src="https://github.com/user-attachments/assets/45d65c60-0352-4aa0-8da3-26b2224e6ed2" />

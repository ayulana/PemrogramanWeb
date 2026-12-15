# Login Multi User Level

- Nama: Mas Ayu Lana Afiah
- NRP: 5025251064
- Kelas: Pemrograman Web B

---

## Deskripsi

Tugas ini menambahkan fitur autentikasi multi-user level pada proyek PPDB Online SMK Nusantara. Pengguna dapat masuk menggunakan akun dengan level berbeda, yaitu Admin, Pegawai, dan Pengurus. Setiap level memiliki halaman dan hak akses masing-masing.

Fitur login multi-user dibuat pada folder `login_multiuser/` dan menggunakan database PPDB yang sama, dengan tabel `akun` untuk menyimpan akun pengguna.

## Tujuan Pembelajaran

1. Memahami proses autentikasi pengguna menggunakan PHP dan MySQLi.
2. Menerapkan sistem login dengan beberapa level pengguna.
3. Mengatur hak akses berdasarkan level akun.
4. Menggunakan session untuk mempertahankan status login.
5. Menerapkan keamanan dasar seperti password hashing, prepared statement, dan CSRF token.

## Fitur Utama

| Fitur | Keterangan |
|---|---|
| Login multi-user | Pengguna masuk menggunakan username dan password. |
| Admin | Melihat ringkasan dan mengelola akun pengguna. |
| Pegawai | Mencari dan melihat data pendaftar. |
| Pengurus | Melihat rekap penerimaan secara read-only. |
| Pembatasan akses | Setiap halaman memeriksa apakah pengguna sudah login dan memiliki level yang sesuai. |
| Logout | Mengakhiri session pengguna. |

## Hak Akses Pengguna

| Level | Username | Password | Hak akses |
|---|---|---|---|
| Admin | `admin` | `Admin@123` | Melihat ringkasan dan mengelola akun. |
| Pegawai | `pegawai` | `Pegawai@123` | Mencari dan melihat data pendaftar. |
| Pengurus | `pengurus` | `Pengurus@123` | Melihat rekap penerimaan tanpa mengubah data. |

## Hasil/Preview
<img width="956" height="438" alt="Screenshot 2026-12-13 200939" src="https://github.com/user-attachments/assets/60200b42-896e-4de8-a8dd-9c6e695f934a" />

## Cara Kerja

1. Pengguna membuka `login_multiuser/index.php` dan mengisi username serta password.
2. Form login mengirim data ke `cek_login.php`.
3. Sistem mencari akun menggunakan prepared statement MySQLi dan memverifikasi password dengan `password_verify()`.
4. Jika autentikasi berhasil, informasi pengguna dan level disimpan ke session. Session ID diperbarui menggunakan `session_regenerate_id()`.
5. Pengguna diarahkan ke halaman sesuai level:
   - Admin: `halaman_admin.php`
   - Pegawai: `halaman_pegawai.php`
   - Pengurus: `halaman_pengurus.php`
6. Setiap halaman memanggil pemeriksaan level melalui fungsi `wajib_level()` pada `koneksi.php`. Pengguna yang belum login diarahkan kembali ke halaman login, sedangkan level yang tidak sesuai ditolak dengan HTTP 403.
7. Pengguna dapat mengakhiri sesi melalui `logout.php`.

## File yang Berkaitan

| File | Fungsi |
|---|---|
| `login_multiuser/index.php` | Form login. |
| `login_multiuser/cek_login.php` | Memproses autentikasi pengguna. |
| `login_multiuser/halaman_admin.php` | Halaman khusus Admin untuk ringkasan dan pengelolaan akun. |
| `login_multiuser/halaman_pegawai.php` | Halaman Pegawai untuk mencari dan melihat data pendaftar. |
| `login_multiuser/halaman_pengurus.php` | Halaman Pengurus untuk melihat rekap penerimaan. |
| `login_multiuser/koneksi.php` | Koneksi MySQLi dan fungsi pemeriksaan level `wajib_level()`. |
| `login_multiuser/logout.php` | Mengakhiri session. |
| `login_multiuser/style.css` | Mengatur tampilan halaman login dan dashboard. |
| `login_multiuser/tabel_akun.sql` | Membuat tabel `akun` dan tiga akun contoh. |

## Keamanan

| Mekanisme | Fungsi |
|---|---|
| Prepared statement MySQLi | Mengurangi risiko SQL Injection. |
| `password_hash()` dan `password_verify()` | Menyimpan dan memeriksa password dalam bentuk hash. |
| `session_regenerate_id()` | Mengganti session ID setelah login berhasil. |
| CSRF token | Memvalidasi permintaan yang mengubah data. |
| Pembatasan percobaan login | Mengurangi risiko percobaan login berulang. |
| `wajib_level()` | Membatasi halaman berdasarkan level pengguna. |
| Escape output | Mengurangi risiko XSS saat menampilkan data. |

## Cara Menjalankan

**Syarat:** XAMPP dengan PHP 8.1 atau lebih baru, Apache dan MySQL, dan Browser.

1. Ekstrak folder project LoginMultiUser.
2. Pindahkan folder tersebut ke direktori C:\xampp\htdocs\.
3. Buka XAMPP Control Panel, kemudian jalankan Apache dan MySQL.
4. Buka http://localhost/phpmyadmin melalui browser.
5. Pilih menu Import, kemudian pilih file database.sql yang terdapat di dalam folder project.
6. Setelah itu, import file login_multiuser/tabel_akun.sql untuk membuat tabel akun beserta data akun awal.
7. Buka fitur Login Multi User melalui browser: http://localhost/ppdb/login_multiuser/

## Struktur File Terkait

```text
Tugas2_LoginMultiUser/
├── login_multiuser/
│   ├── index.php
│   ├── cek_login.php
│   ├── halaman_admin.php
│   ├── halaman_pegawai.php
│   ├── halaman_pengurus.php
│   ├── koneksi.php
│   ├── logout.php
│   ├── style.css
│   └── tabel_akun.sql
├── config/
│   └── config.php
├── database.sql
└── README.md
```

## Kesimpulan

Login multi-user memungkinkan satu aplikasi digunakan oleh beberapa jenis pengguna dengan hak akses berbeda. Pemeriksaan level pada setiap halaman memastikan pengguna hanya dapat membuka fitur yang sesuai dengan perannya.

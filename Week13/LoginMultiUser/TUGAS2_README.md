# Tugas 2 — Login Multi User Level (PHP + MySQLi), lanjutan Week10

Semua file ada di folder `login_multiuser/` (database yang dipakai sama dengan Week10: `ppdb_smk_nusantara`).

## Langkah
1. Import `database.sql` Week10 (bila belum), lalu import `login_multiuser/tabel_akun.sql` (membuat tabel `akun` + 3 akun contoh).
2. Buka `http://localhost/ppdb-v2/login_multiuser/`.

| Level | Username | Password | Halaman |
|---|---|---|---|
| Admin | `admin` | `Admin@123` | `halaman_admin.php` — ringkasan + kelola akun |
| Pegawai | `pegawai` | `Pegawai@123` | `halaman_pegawai.php` — cari/lihat data pendaftar |
| Pengurus | `pengurus` | `Pengurus@123` | `halaman_pengurus.php` — rekap penerimaan (hanya baca) |

## File
`index.php` (form login) · `cek_login.php` (proses login) · `halaman_admin.php` · `halaman_pegawai.php` · `halaman_pengurus.php` ·
`koneksi.php` (MySQLi + fungsi `wajib_level()`) · `logout.php` · `style.css` · `tabel_akun.sql`

## Keamanan
Prepared statement MySQLi · password di-hash (`password_hash`/`password_verify`) · `session_regenerate_id` saat login ·
CSRF token · pembatasan percobaan gagal · penjaga level di tiap halaman (level salah = 403, belum login = kembali ke login) · output di-escape.
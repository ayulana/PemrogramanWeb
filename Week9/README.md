# Soal 1 — Aplikasi Pendaftaran Siswa Baru (v1)

**PHP Native + MySQL (mysqli)** — latihan dari materi *PHP: Hypertext Preprocessor* dan tutorial *PHP & MySQL* (petanikode).

Referensi materi:
- https://fajarbaskoro.blogspot.com/2017/04/php-hypertext-prepocessor.html
- https://www.petanikode.com/tutorial-php-mysql/

---

## 1. Materi yang Dibahas

### A. Dasar PHP
| Topik | Penjelasan singkat | Dipakai di file |
|---|---|---|
| Apa itu PHP | Bahasa *server-side*: kode dijalankan di server, browser hanya menerima HTML | semua `.php` |
| Tag & sintaks | `<?php ... ?>`, `echo`, akhir baris dengan `;` | semua |
| Variabel & tipe data | `$nama = "Budi";` (string, int, array, bool) | `config.php` |
| Operator & kondisi | `if / else`, `===`, `&&`, `??` | `login.php` |
| Perulangan | `foreach`, `while` | `list-siswa.php`, `form-daftar.php` |
| Fungsi | `function e($str) {...}` agar kode bisa dipakai ulang | `config.php`, `partials.php` |
| `include` / `require` | Memecah kode jadi bagian-bagian (header, config) | semua halaman |
| Form & superglobal | `$_POST`, `$_GET`, `$_FILES`, `$_SESSION` | form & proses |
| Session | Menyimpan status login admin | `login.php`, `config.php` |
| Upload file | `move_uploaded_file()` | `proses-pendaftaran.php` |

### B. PHP + MySQL
1. **Koneksi**: `mysqli_connect()` di `config.php`.
2. **CRUD**:
   - **C**reate → `INSERT` (`proses-pendaftaran.php`)
   - **R**ead → `SELECT` (`list-siswa.php`, `cetak.php`)
   - **U**pdate → `UPDATE` (`form-edit.php` + `proses-edit.php`)
   - **D**elete → `DELETE` (`hapus.php`)
3. **Prepared statement** (`mysqli_prepare` + `bind_param`) → mencegah **SQL Injection**.
4. **`htmlspecialchars()`** (fungsi `e()`) → mencegah **XSS**.
5. **`password_hash()` / `password_verify()`** → password admin tidak disimpan polos.

---

## 2. Struktur File

```
soal-1-pendaftaran-siswa-v1/
├── database.sql             # skema DB + akun admin awal
├── config.php               # koneksi DB, session, helper e() & wajib_login()
├── partials.php             # header & footer HTML (dipakai ulang)
├── index.php                # beranda
├── form-daftar.php          # formulir pendaftaran (publik)
├── proses-pendaftaran.php   # simpan data + upload dokumen
├── login.php / logout.php   # autentikasi admin
├── list-siswa.php           # tabel pendaftar (admin)
├── form-edit.php            # form ubah data (admin)
├── proses-edit.php          # UPDATE data (admin)
├── hapus.php                # DELETE data + file dokumen (admin)
├── download.php             # unduh dokumen pendaftar (admin)
├── cetak.php                # bukti pendaftaran (admin / token publik)
├── assets/style.css         # tampilan
└── uploads/                 # penyimpanan dokumen (.htaccess memblokir eksekusi PHP)
```

---

## 3. Fitur Website
**Publik**
- Mengisi formulir pendaftaran (nama, alamat, JK, agama, sekolah asal, upload dokumen).
- Setelah sukses, mendapat halaman konfirmasi + tautan **cetak bukti pendaftaran**.

**Admin** (login)
- Melihat daftar semua pendaftar.
- Mengubah dan menghapus data.
- Mengunduh dokumen yang diunggah.
- Mencetak bukti pendaftaran.

## 4. Cara Kerja

```
Calon siswa ──► form-daftar.php ──POST──► proses-pendaftaran.php ──INSERT──► MySQL
                                                │
                                                └─► redirect index.php?status=sukses  ─► cetak.php?token=…

Admin ──► login.php ──(password_verify)──► $_SESSION['admin']
      ──► list-siswa.php (SELECT) ──► form-edit.php ─► proses-edit.php (UPDATE)
                                  ──► hapus.php (DELETE)
                                  ──► download.php / cetak.php
```
Halaman admin memanggil `wajib_login()`; jika session kosong, pengguna dialihkan ke `login.php`.

## 5. Cara Menjalankan
1. Pasang **XAMPP / Laragon** (Apache + MySQL + PHP 8+).
2. Salin folder ini ke `htdocs/pendaftaran-siswa/`.
3. Buka phpMyAdmin → tab **Import** → pilih `database.sql`.
4. Sesuaikan kredensial di `config.php` bila perlu.
5. Buka `http://localhost/pendaftaran-siswa/`.
6. Login admin: **admin / admin123** (ganti segera untuk penggunaan nyata).

## 6. Catatan Keamanan di v1
- SQL Injection dicegah dengan prepared statement.
- XSS dicegah dengan `e()`.
- Upload dibatasi ekstensi & ukuran, nama file diacak, folder upload tidak boleh mengeksekusi PHP.
- **Keterbatasan** (diperbaiki di Soal 2): belum ada CSRF token, belum ada pembatasan percobaan login, validasi upload hanya berdasar ekstensi, aksi hapus lewat GET, belum ada role/hak akses berbeda.

## 7. Ide Pengembangan
Pencarian & pagination, validasi lebih ketat, kuota, pembayaran, dan seleksi otomatis → lihat **Soal 2 (PPDB v2)**.

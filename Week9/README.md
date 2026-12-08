# Aplikasi Pendaftaran Siswa Baru

**PHP Native + MySQL (mysqli)** 

- Nama: Mas Ayu Lana Afiah
- NRP: 5025251064
- Kelas: Pemrograman Web B

---

## 1. Materi yang Dibahas

### A. Dasar PHP
| Topik | Penjelasan singkat | File yang dipakai |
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
pendaftaran-siswa/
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

## 6. Hasil
<img width="778" height="436" alt="Screenshot 2026-12-08 222818" src="https://github.com/user-attachments/assets/2ea3fe2a-744a-4a6d-9e4e-39b7b08102ea" />

<img width="959" height="438" alt="Screenshot 2026-12-08 222628" src="https://github.com/user-attachments/assets/e38429ba-02f6-405c-b604-9e6cb96fd8ff" />

<img width="475" height="470" alt="Screenshot 2026-12-08 222709" src="https://github.com/user-attachments/assets/41e37002-cbc4-4f2f-9d3b-98fbf96113eb" />

<img width="478" height="438" alt="Screenshot 2026-12-08 222728" src="https://github.com/user-attachments/assets/574ede0c-5224-4b09-b2bb-6e73952a108f" />

<img width="959" height="467" alt="Screenshot 2026-12-08 222755" src="https://github.com/user-attachments/assets/79f2f226-057b-4009-98e9-1e28543791bd" />

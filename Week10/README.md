# PPDB Online SMK Nusantara 

- Nama: Mas Ayu Lana Afiah
- NRP: 5025251064
- Kelas: Pemrograman Web B

> Spesifikasi (Nama, deskripsi, tujuan, Fitur, dan rencana implementasi): **[SPESIFIKASI.md](SPESIFIKASI.md)**

---

## 1. Struktur File

```
PemrogramanWeb/Week10/
├── README.md / SPESIFIKASI.md
├── database.sql              # 9 tabel dan data awal (jurusan, gelombang, 3 akun)
├── config/config.php         # DB, URL, mode dan key pembayaran 
├── includes/
│   ├── bootstrap.php         # session, header keamanan, PDO, CSRF, auth/RBAC, audit
│   ├── ppdb.php              # logika bisnis: validasi, nomor, upload, pembayaran, seleksi
│   ├── PaymentGateway.php    # kelas gateway (Midtrans Snap dan simulator, signature)
│   └── layout.php            # header/footer HTML (menu menyesuaikan peran)
├── index.php                 # beranda publik
├── daftar.php                # formulir pendaftaran dan upload 4 dokumen
├── bayar.php                 # ringkasan tagihan lalu tombol bayar
├── selesai.php               # finish URL setelah bayar
├── cek-status.php            # cek status (no pendaftaran dan token)
├── bukti.php                 # bukti pendaftaran (cetak)
├── admin/
│   ├── login.php, logout.php
│   ├── index.php             # dashboard
│   ├── pendaftar.php         # daftar dan mencari/filter/pagination
│   ├── detail.php            # detail dan verifikasi / tolak
│   ├── dokumen.php           # menyajikan file upload (hanya panitia)
│   ├── seleksi.php           # menjalankan seleksi dan buka/tutup pengumuman
│   ├── pembayaran.php        # rekap pembayaran (keuangan)
│   ├── jurusan.php, gelombang.php, pengguna.php   # master data (superadmin)
│   ├── export.php            # ekspor CSV
│   └── log.php               # audit log
├── api/
│   ├── jurusan.php           # daftar jurusan dan kuota
│   ├── status.php            # status pendaftar
│   ├── midtrans-notify.php
│   └── simulate-pay.php      # mode simulator
└── assets/style.css, app.js
```

---

## 2. Fitur

**Calon siswa**
1. Buka beranda → lihat gelombang, biaya, jurusan dan kuota.
2. Isi formulir dan upload 4 dokumen → Mendapat No. Pendaftaran dan Token.
3. Klik Bayar Sekarang → diarahkan ke gateway.
4. Pantau status di Cek Status, cetak bukti, bisa melihat hasil seleksi setelah pengumuman dibuka.

**Panitia**: cari dan lihat pendaftar → buka dokumen → verifikasi/tolak → jalankan seleksi → buka pengumuman; ekspor CSV.

**Keuangan**: dashboard dan rekap pembayaran.

**Superadmin**: semua di atas dan kelola jurusan/kuota, gelombang/biaya, pengguna/peran, dan melihat log.

---

## 3. Fitur Keamanan 
| Fitur | Lokasi |
|---|---|
| Prepared statement PDO | `bootstrap.php` → `q()` |
| Escape output `e()` dan CSP dan header keamanan | `bootstrap.php` |
| CSRF token | `csrf_field()` / `csrf_check()` |
| Hash password dan `session_regenerate_id` | `admin/login.php` |
| Lockout login | `login_terkunci()` |
| RBAC | `require_login(['superadmin',...])` |
| Upload aman (MIME asli, nama acak, di luar web root) | `simpan_upload()`, `admin/dokumen.php` |
| Verifikasi signature webhook | `PaymentGateway::verifySignature()` |
| CSV injection guard | `admin/export.php` |
| Audit log | `audit()` |
| Error detail tidak tampil ke user | `set_exception_handler` |

---

## 4. Cara Menjalankan

**Syarat**: PHP 8.1dan dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `curl` (semua ada di XAMPP/Laragon), MySQL/MariaDB.

1. Salin folder ke `htdocs/ppdb-v2/` (nama folder harus sama dengan `base_url` di `config/config.php`, atau ubah nilainya).
2. Import `database.sql` lewat phpMyAdmin (membuat DB `ppdb_smk_nusantara`).
3. Cek kredensial DB di `config/config.php` (default `root` tanpa password).
4. Buka `http://localhost/ppdb-v2/`.

**Alternatif cepat tanpa Apache** (dari dalam folder proyek):
```bash
PPDB_BASE='' PPDB_APP_URL='http://127.0.0.1:8080' php -S 127.0.0.1:8080
```

**Akun awal** 
| Peran | Username | Password |
|---|---|---|
| Superadmin | `admin` | `Admin@12345` |
| Panitia | `panitia` | `Panitia@12345` |
| Keuangan | `keuangan` | `Keuangan@12345` |

> Berlaku mulai 7 hari s.d. 60 hari ke depan sejak `database.sql` diimport.

---


## 5. Hasil
<img width="776" height="409" alt="Screenshot 2026-12-08 225137" src="https://github.com/user-attachments/assets/cdddd320-cedb-4f6a-a604-9b6a073f57ab" />

<img width="959" height="439" alt="Screenshot 2026-12-08 225246" src="https://github.com/user-attachments/assets/7426f604-e284-466c-9499-82114b18e885" />

<img width="959" height="440" alt="Screenshot 2026-12-08 225528" src="https://github.com/user-attachments/assets/375445c9-b562-47e8-8c6d-e09252c84181" />

<img width="959" height="440" alt="Screenshot 2026-12-08 225651" src="https://github.com/user-attachments/assets/e4e9838e-ac6f-4e94-aeea-9b474f2beeb2" />

---

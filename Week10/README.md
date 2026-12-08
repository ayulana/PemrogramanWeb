# PPDB Online SMK Nusantara (v2)

- Nama: Mas Ayu Lana Afiah
- NRP: 5025251064
- Kelas: Pemrograman Web B

> 📄 Dokumen spesifikasi proyek lengkap (Nama, Deskripsi, Tujuan, Fitur, Rencana Implementasi): **[SPESIFIKASI.md](SPESIFIKASI.md)**

---

## 1. Materi yang Dibahas 

| Ruang lingkup | Yang dipelajari | Lokasi kode |
|---|---|---|
| **Pengelolaan data** | Relasi tabel (FK), CRUD master data, pencarian/filter/pagination, transaksi DB, ekspor CSV | `database.sql`, `admin/jurusan.php`, `admin/gelombang.php`, `admin/pendaftar.php`, `admin/export.php` |
| **Logika bisnis** | Validasi aturan (usia, NIK unik), nomor otomatis, alur status, kuota, algoritma seleksi | `includes/ppdb.php` |
| **Autentikasi & security** | `password_hash`, session aman, RBAC, CSRF, prepared statement PDO, XSS, upload aman, anti brute-force, audit log, CSP | `includes/bootstrap.php`, `admin/login.php` |
| **API / Payment gateway** | Memanggil API pihak ketiga (cURL), webhook, verifikasi signature, idempotensi; membuat REST API sendiri | `includes/PaymentGateway.php`, `api/*.php` |

---

## 2. Struktur File

```
soal-2-ppdb-v2/
├── README.md / SPESIFIKASI.md
├── database.sql              # 9 tabel + data awal (jurusan, gelombang, 3 akun)
├── config/config.php         # DB, URL, mode & key pembayaran (bisa lewat env var)
├── includes/
│   ├── bootstrap.php         # session, header keamanan, PDO, CSRF, auth/RBAC, audit
│   ├── ppdb.php              # LOGIKA BISNIS: validasi, nomor, upload, pembayaran, seleksi
│   ├── PaymentGateway.php    # kelas gateway (Midtrans Snap + simulator, signature)
│   └── layout.php            # header/footer HTML (menu menyesuaikan peran)
├── index.php                 # beranda publik
├── daftar.php                # formulir pendaftaran + upload 4 dokumen
├── bayar.php                 # ringkasan tagihan → tombol bayar
├── selesai.php               # finish URL setelah bayar
├── cek-status.php            # cek status (no pendaftaran + token)
├── bukti.php                 # bukti pendaftaran (cetak)
├── admin/
│   ├── login.php, logout.php
│   ├── index.php             # dashboard
│   ├── pendaftar.php         # daftar + cari/filter/pagination
│   ├── detail.php            # detail + verifikasi / tolak
│   ├── dokumen.php           # menyajikan file upload (hanya panitia)
│   ├── seleksi.php           # jalankan seleksi + buka/tutup pengumuman
│   ├── pembayaran.php        # rekap pembayaran (keuangan)
│   ├── jurusan.php, gelombang.php, pengguna.php   # master data (superadmin)
│   ├── export.php            # ekspor CSV
│   └── log.php               # audit log
├── api/
│   ├── jurusan.php           # REST: daftar jurusan & kuota
│   ├── status.php            # REST: status pendaftar
│   ├── midtrans-notify.php   # WEBHOOK Midtrans
│   └── simulate-pay.php      # gateway tiruan (mode simulator)
├── assets/style.css, app.js
└── storage/uploads/          # file upload (diblok dari akses web langsung)
```

---

## 3. Fitur

**Calon siswa**
1. Buka beranda → lihat gelombang, biaya, jurusan & kuota.
2. Isi formulir + upload 4 dokumen → dapat **No. Pendaftaran** & **Token**.
3. Klik **Bayar Sekarang** → diarahkan ke gateway.
4. Pantau status di **Cek Status**; cetak bukti; lihat hasil seleksi setelah pengumuman dibuka.

**Panitia**: lihat & cari pendaftar → buka dokumen → **verifikasi/tolak** → jalankan **seleksi** → **buka pengumuman**; ekspor CSV.

**Keuangan**: lihat dashboard & rekap pembayaran.

**Superadmin**: semua di atas + kelola jurusan/kuota, gelombang/biaya, pengguna/peran, dan lihat log.

---

## 4. Cara Kerja

### 4.1 Alur status pendaftar
```
daftar ──► menunggu_pembayaran ──(webhook: settlement)──► terbayar ──(panitia verifikasi)──► terverifikasi
                 │                                            │                                   │
                 └────────────(panitia tolak)─────────────────┴──► ditolak                            ▼
                                                                                  seleksi: lulus / cadangan / tidak_lulus
```

### 4.2 Alur pembayaran
```
bayar.php ──POST──► buat_pembayaran()  ──► PaymentGateway::createTransaction()
                                              ├─ mode midtrans  : cURL ke Snap API → token + redirect_url
                                              └─ mode simulator : redirect ke api/simulate-pay.php
Pelanggan bayar di halaman gateway
Gateway ──POST JSON──► api/midtrans-notify.php ──► proses_notifikasi():
     1. hitung SHA512(order_id + status_code + gross_amount + server_key) → cocokkan signature_key
     2. cari order di DB, cocokkan nominal
     3. (transaksi DB, FOR UPDATE) update pembayaran; jika settlement → pendaftar = terbayar
     4. aman dipanggil berulang (idempoten)
```
Mode simulator memakai fungsi `proses_notifikasi()` yang **sama**, jadi logika webhook ikut teruji tanpa akun Midtrans.


---

## 5. Fitur Keamanan 
| Fitur | Lokasi |
|---|---|
| Prepared statement PDO | `bootstrap.php` → `q()` |
| Escape output `e()` + CSP + header keamanan | `bootstrap.php` |
| CSRF token | `csrf_field()` / `csrf_check()` |
| Hash password + `session_regenerate_id` | `admin/login.php` |
| Lockout login | `login_terkunci()` |
| RBAC | `require_login(['superadmin',...])` |
| Upload aman (MIME asli, nama acak, di luar web root) | `simpan_upload()`, `admin/dokumen.php` |
| Verifikasi signature webhook | `PaymentGateway::verifySignature()` |
| CSV injection guard | `admin/export.php` |
| Audit log | `audit()` |
| Error detail tidak tampil ke user | `set_exception_handler` |

---

## 6. Cara Menjalankan

**Prasyarat**: PHP 8.1+ dengan ekstensi `pdo_mysql`, `mbstring`, `fileinfo`, `curl` (semua ada di XAMPP/Laragon), MySQL/MariaDB.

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

> Gelombang contoh dibuat otomatis berlaku mulai 7 hari lalu s.d. 60 hari ke depan sejak `database.sql` diimport.

---


## 7. Hasil
<img width="776" height="409" alt="Screenshot 2026-12-08 225137" src="https://github.com/user-attachments/assets/cdddd320-cedb-4f6a-a604-9b6a073f57ab" />

<img width="959" height="439" alt="Screenshot 2026-12-08 225246" src="https://github.com/user-attachments/assets/7426f604-e284-466c-9499-82114b18e885" />

<img width="959" height="440" alt="Screenshot 2026-12-08 225528" src="https://github.com/user-attachments/assets/375445c9-b562-47e8-8c6d-e09252c84181" />

<img width="959" height="440" alt="Screenshot 2026-12-08 225651" src="https://github.com/user-attachments/assets/e4e9838e-ac6f-4e94-aeea-9b474f2beeb2" />

---

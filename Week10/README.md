# Soal 2 — PPDB Online SMK Nusantara (v2)

Backend & spesifikasi PPDB online, **lanjutan dari Soal 1**. Tetap **PHP Native + MySQL** dan tampilan CSS sederhana, tetapi ditambah pengelolaan data, logika bisnis, keamanan, dan **integrasi API payment gateway (Midtrans)**.

> 📄 Dokumen spesifikasi proyek lengkap (Nama, Deskripsi, Tujuan, Fitur, Rencana Implementasi): **[SPESIFIKASI.md](SPESIFIKASI.md)**

Referensi: tutorial petanikode (`tutorial-php-mysql`), repo `fatiyaa/CURD-PendaftaranSiswa`, dan dokumentasi Midtrans Snap.

---

## 1. Materi yang Dibahas (ruang lingkup)

| Ruang lingkup | Yang dipelajari | Lokasi kode |
|---|---|---|
| **Pengelolaan data** | Relasi tabel (FK), CRUD master data, pencarian/filter/pagination, transaksi DB, ekspor CSV | `database.sql`, `admin/jurusan.php`, `admin/gelombang.php`, `admin/pendaftar.php`, `admin/export.php` |
| **Logika bisnis** | Validasi aturan (usia, NIK unik), nomor otomatis, alur status, kuota, algoritma seleksi | `includes/ppdb.php` |
| **Autentikasi & security** | `password_hash`, session aman, RBAC, CSRF, prepared statement PDO, XSS, upload aman, anti brute-force, audit log, CSP | `includes/bootstrap.php`, `admin/login.php` |
| **API / Payment gateway** | Memanggil API pihak ketiga (cURL), webhook, verifikasi signature, idempotensi; membuat REST API sendiri | `includes/PaymentGateway.php`, `api/*.php` |

### Perbandingan dengan v1
| Aspek | v1 (Soal 1) | v2 (Soal 2) |
|---|---|---|
| Driver DB | mysqli | **PDO** (prepared statement) |
| Peran | 1 admin | **3 peran** (superadmin, panitia, keuangan) |
| CSRF | – | ✅ semua form POST |
| Pembatasan login | – | ✅ 5 gagal/15 menit/IP |
| Upload | cek ekstensi | cek **MIME asli**, simpan **di luar web root** |
| Gelombang & biaya | – | ✅ |
| Jurusan & kuota | – | ✅ |
| Pembayaran | – | ✅ Midtrans / simulator + webhook |
| Seleksi | – | ✅ otomatis + cadangan + pengumuman |
| Audit log | – | ✅ |
| Cek status publik | – | ✅ (no + token) |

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

## 3. Website Ini Ngapain Aja?

**Calon siswa**
1. Buka beranda → lihat gelombang, biaya, jurusan & kuota.
2. Isi formulir + upload 4 dokumen → dapat **No. Pendaftaran** & **Token**.
3. Klik **Bayar Sekarang** → diarahkan ke gateway.
4. Pantau status di **Cek Status**; cetak bukti; lihat hasil seleksi setelah pengumuman dibuka.

**Panitia**: lihat & cari pendaftar → buka dokumen → **verifikasi/tolak** → jalankan **seleksi** → **buka pengumuman**; ekspor CSV.

**Keuangan**: lihat dashboard & rekap pembayaran.

**Superadmin**: semua di atas + kelola jurusan/kuota, gelombang/biaya, pengguna/peran, dan lihat log.

---

## 4. Cara Kerjanya

### 4.1 Alur status pendaftar
```
daftar ──► menunggu_pembayaran ──(webhook: settlement)──► terbayar ──(panitia verifikasi)──► terverifikasi
                 │                                            │                                   │
                 └────────────(panitia tolak)─────────────────┴──► ditolak                       ▼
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

### 4.3 Algoritma seleksi (`jalankan_seleksi()`)
Per jurusan, urutkan peserta *terverifikasi* berdasarkan `nilai_rata DESC, created_at ASC`. Urutan `1..kuota` → **lulus**, `kuota+1 .. kuota+⌈20%×kuota⌉` → **cadangan**, sisanya **tidak_lulus**. Dijalankan dalam satu transaksi DB. Hasil disembunyikan dari publik sampai pengumuman dibuka.

### 4.4 Aturan bisnis ringkas
Gelombang aktif & dalam rentang tanggal · usia 13–20 th per 1 Juli · NIK unik · nomor `PPDB-2027-0001` otomatis · 4 dokumen wajib ≤ 2 MB · verifikasi butuh status *terbayar* + dokumen lengkap · jurusan/gelombang berpendaftar tak bisa dihapus. (Tabel lengkap di SPESIFIKASI.md §6.3.)

---

## 5. Fitur Keamanan (dan di file mana)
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

**Akun awal** (ganti sebelum produksi!)
| Peran | Username | Password |
|---|---|---|
| Superadmin | `admin` | `Admin@12345` |
| Panitia | `panitia` | `Panitia@12345` |
| Keuangan | `keuangan` | `Keuangan@12345` |

> Gelombang contoh dibuat otomatis berlaku mulai 7 hari lalu s.d. 60 hari ke depan sejak `database.sql` diimport. Atur di menu **Gelombang** jika perlu.

---

## 7. Memakai Midtrans Sandbox (opsional)
1. Daftar di <https://dashboard.sandbox.midtrans.com>, ambil **Server Key** (Settings → Access Keys).
2. Set environment variable (jangan tulis key ke Git):
   ```
   PPDB_PAY_MODE=midtrans
   MIDTRANS_SERVER_KEY=SB-Mid-server-xxxxxxxx
   PPDB_APP_URL=https://<domain-publik-anda>/ppdb-v2
   ```
3. Di Dashboard → Settings → Payment → **Payment Notification URL** isi `https://<domain-publik>/ppdb-v2/api/midtrans-notify.php`. Saat development pakai tunnel (mis. `ngrok http 80`) karena Midtrans harus bisa menjangkau URL tersebut.
4. Coba bayar dengan metode simulasi sandbox Midtrans. Setelah notifikasi diterima, status pendaftar otomatis menjadi *Terbayar*.

---

## 8. Contoh Pemakaian API
```bash
curl http://localhost/ppdb-v2/api/jurusan.php
# {"tahun_ajaran":"2027/2028","gelombang_aktif":"Gelombang 1","data":[{"kode":"RPL","nama":"Rekayasa Perangkat Lunak","kuota":72,"jumlah_pendaftar":3}, ...]}

curl "http://localhost/ppdb-v2/api/status.php?no=PPDB-2027-0001&token=1844df9c3f"
# {"no_pendaftaran":"PPDB-2027-0001","nama":"Budi","status":"terverifikasi","label":"Terverifikasi"}
```

---

## 9. Skenario Uji (sudah diuji otomatis saat pembuatan)
- Validasi form (NIK salah, usia di luar batas), CSRF salah → HTTP 419
- NIK ganda ditolak; file palsu (teks berekstensi `.png`) ditolak
- Daftar → bayar (simulator) → status `terbayar`
- Webhook dengan signature salah → HTTP 403
- Panitia membuka halaman superadmin/keuangan → HTTP 403
- Verifikasi → seleksi → status publik tetap *terverifikasi* sebelum pengumuman, berubah *lulus* sesudahnya
- 6× login salah → akun/IP terkunci
- Ekspor CSV, dokumen hanya bisa dibuka panitia

## 10. Checklist Sebelum Produksi
- [ ] Ganti semua password akun awal, hapus akun yang tak dipakai
- [ ] Pakai **HTTPS** (cookie otomatis `Secure`)
- [ ] Simpan server key hanya di environment variable
- [ ] Arahkan *document root* ke folder proyek dan pastikan `storage/`, `config/`, `includes/` tidak dapat diakses (sudah ada `.htaccess`; di Nginx tambahkan aturan `deny`)
- [ ] Backup database berkala; set `display_errors=Off`
- [ ] Tambahkan *rate limit* untuk `cek-status.php` (misalnya lewat Cloudflare/WAF)

## 11. Pengembangan Lanjutan
Notifikasi email/WhatsApp, 2FA admin, upload ulang dokumen yang ditolak, laporan PDF, verifikasi status transaksi ke Midtrans Status API sebagai lapis kedua.

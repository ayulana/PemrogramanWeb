# Spesifikasi Proyek Website — PPDB Online SMK Nusantara (v2)

## 1. Nama Proyek
**PPDB Online SMK Nusantara v2** — Sistem Penerimaan Peserta Didik Baru berbasis web (Front End + Back End).

## 2. Deskripsi
Pengembangan dari *Aplikasi Pendaftaran Siswa Baru v1* (PHP Native + MySQL; formulir publik, login admin, daftar/ubah/hapus pendaftar, cetak bukti, unduh dokumen). Versi 2 mempertahankan fondasi tersebut lalu menambahkan fitur agar layak dipakai pada penerimaan siswa sungguhan: manajemen kuota & gelombang, aturan bisnis otomatis, pembayaran lewat *payment gateway*, seleksi otomatis, peran pengguna berbeda, serta pengamanan berlapis.

## 3. Tujuan
1. Mengganti pendaftaran manual/kertas dengan proses online end-to-end.
2. Menjamin **keadilan & akurasi**: aturan usia, NIK unik, kuota, dan peringkat dihitung sistem, bukan manual.
3. Mengotomatiskan **pembayaran biaya pendaftaran** dan pencatatannya (rekonsiliasi lewat webhook).
4. Melindungi **data pribadi** calon siswa (NIK, dokumen) dengan praktik keamanan yang baik.
5. Memberi transparansi: calon siswa dapat memantau status sendiri; panitia punya jejak audit.

## 4. Ruang Lingkup
| Ruang lingkup | Cakupan di proyek ini |
|---|---|
| **Pengelolaan Data** | CRUD jurusan, gelombang, pengguna; data pendaftar + dokumen; pencarian, filter, pagination; ekspor CSV; kuota |
| **Logika Bisnis** | Gelombang berjalan, validasi usia & NIK unik, nomor pendaftaran otomatis, alur status, syarat verifikasi, seleksi per kuota + cadangan, kontrol pengumuman |
| **Autentikasi & Security** | Login hash bcrypt, session aman, RBAC 3 peran, CSRF, prepared statement, validasi upload (MIME asli), pembatasan percobaan login, header keamanan, audit log |
| **API (Payment Gateway)** | Midtrans Snap (create transaction + webhook ber-signature) dengan mode simulator; REST API publik read-only (`jurusan`, `status`) |

Di luar cakupan: notifikasi email/WhatsApp, pembayaran dengan banyak cicilan, integrasi Dapodik, tes tertulis online.

## 5. Aktor
| Aktor | Hak akses |
|---|---|
| Calon siswa/orang tua (publik) | Daftar, bayar, cek status, cetak bukti |
| Panitia | Lihat pendaftar, verifikasi/tolak, seleksi, pengumuman, ekspor |
| Keuangan | Dashboard, rekap pembayaran |
| Superadmin | Semua + kelola jurusan, gelombang, pengguna, log |
| Payment gateway | Mengirim notifikasi pembayaran (webhook) |

## 6. Fitur

### 6.1 Front End (publik)
- **Beranda**: info gelombang aktif, biaya, daftar jurusan + kuota + jumlah pendaftar, alur pendaftaran.
- **Formulir pendaftaran**: validasi sisi server (data tetap terisi saat error), 4 upload dokumen.
- **Halaman pembayaran**: ringkasan tagihan, tombol bayar → gateway.
- **Cek status**: lewat No. Pendaftaran + Token; hasil seleksi tersembunyi sampai pengumuman dibuka.
- **Bukti pendaftaran** siap cetak (NIK disamarkan).
- Responsif (CSS grid) dan memiliki *print stylesheet*.

### 6.2 Back End (admin)
- Dashboard statistik (per status, per jurusan vs kuota, dana terkumpul).
- Data pendaftar (cari/filter/pagination) + detail + pratinjau dokumen aman.
- Verifikasi / tolak dengan alasan.
- Seleksi otomatis & tombol buka/tutup pengumuman.
- Master data: jurusan & kuota, gelombang & biaya, pengguna & peran.
- Rekap pembayaran, ekspor CSV, log aktivitas.

### 6.3 Aturan Bisnis
| # | Aturan |
|---|---|
| B1 | Pendaftaran hanya jika ada gelombang **aktif** dan tanggal hari ini ∈ [mulai, selesai] |
| B2 | Usia per 1 Juli tahun ajaran harus 13–20 tahun |
| B3 | Satu NIK = satu pendaftaran aktif (yang *ditolak* boleh daftar ulang) |
| B4 | Nomor otomatis `PPDB-<tahun>-<0001>` (dibuat dalam transaksi DB, anti kembar) |
| B5 | 4 dokumen wajib: pas foto, KK, ijazah/SKL, rapor; ≤ 2 MB; hanya JPG/PNG/PDF (foto: JPG/PNG) |
| B6 | Alur status: `menunggu_pembayaran → terbayar → terverifikasi → (lulus / cadangan / tidak_lulus)`; cabang `ditolak` |
| B7 | Verifikasi hanya jika status `terbayar` **dan** dokumen lengkap |
| B8 | Seleksi per jurusan: nilai rata-rata ↓, seri → pendaftar lebih awal. Top *kuota* = lulus, 20% kuota berikutnya = cadangan, sisanya tidak lulus |
| B9 | Hasil seleksi baru terlihat publik setelah panitia membuka pengumuman; seleksi ulang diblok saat pengumuman terbuka |
| B10 | Jurusan/gelombang yang sudah punya pendaftar tidak boleh dihapus (nonaktifkan saja) |

### 6.4 Keamanan
| Ancaman | Mitigasi |
|---|---|
| SQL Injection | PDO prepared statement (`ATTR_EMULATE_PREPARES=false`) |
| XSS | `e()` pada semua output + Content-Security-Policy tanpa inline script |
| CSRF | Token per sesi di semua form POST |
| Brute force | Maks. 5 login gagal / IP / 15 menit |
| Session hijack/fixation | Cookie HttpOnly + SameSite, `session_regenerate_id` saat login |
| Password bocor | `password_hash` (bcrypt) |
| Upload berbahaya | Cek MIME asli (finfo), nama acak, simpan di luar web root, disajikan lewat skrip berotorisasi |
| Akses tanpa hak | RBAC `require_login([...roles])` di tiap halaman |
| Webhook palsu | Verifikasi signature SHA512 + cocokkan nominal + idempoten |
| CSV injection | Sel berawalan `= + - @` diberi tanda `'` |
| Clickjacking / sniffing | `X-Frame-Options`, `X-Content-Type-Options` |
| Penyangkalan | Audit log (login, verifikasi, seleksi, perubahan master, ekspor) |

### 6.5 Spesifikasi API
| Endpoint | Metode | Auth | Keterangan |
|---|---|---|---|
| `/api/jurusan.php` | GET | publik | Daftar jurusan, kuota, jumlah pendaftar, gelombang aktif |
| `/api/status.php?no=&token=` | GET | no+token | Status pendaftar (data minimal) |
| `/api/midtrans-notify.php` | POST JSON | signature | Webhook Midtrans |
| `/api/simulate-pay.php?order_id=` | GET/POST | CSRF | Gateway tiruan (hanya mode simulator) |
| *Midtrans Snap* `POST /snap/v1/transactions` | keluar | Basic Auth server key | Membuat transaksi → `token` + `redirect_url` |

## 7. Arsitektur & Teknologi
- **Backend**: PHP 8+ Native, PDO MySQL/MariaDB, cURL. **Frontend**: HTML + CSS (tanpa framework), JS minimal.
- Pola: *page controller* sederhana + `includes/` (bootstrap, logika bisnis, gateway, layout).
- Basis data: 9 tabel (`users, settings, jurusan, gelombang, pendaftar, dokumen, pembayaran, login_attempts, audit_log`).

```
Browser ─► PHP (halaman) ─► PDO ─► MySQL
              │  └─► PaymentGateway ──cURL──► Midtrans Snap
              └◄── /api/midtrans-notify.php ◄──webhook── Midtrans
```

## 8. Rencana Implementasi
| Fase | Durasi | Pekerjaan | Hasil |
|---|---|---|---|
| 1. Analisis & desain | Minggu 1 | Kumpulkan kebutuhan, aturan bisnis, ERD, wireframe | Dokumen spesifikasi ini |
| 2. Fondasi | Minggu 2 | Skema DB, bootstrap (session, PDO, CSRF, header), layout, auth + RBAC | Login & kerangka |
| 3. Fitur publik | Minggu 3 | Beranda, formulir + validasi + upload, nomor otomatis | Pendaftaran berjalan |
| 4. Pembayaran | Minggu 4 | Integrasi Midtrans sandbox, webhook, simulator, cek status | Alur bayar otomatis |
| 5. Back office | Minggu 5 | Dashboard, pendaftar, verifikasi, master data, ekspor | Panel panitia |
| 6. Seleksi & pengumuman | Minggu 6 | Algoritma peringkat, kuota, cadangan, kontrol pengumuman | Seleksi otomatis |
| 7. Pengujian & hardening | Minggu 7 | Uji fungsional, uji keamanan, uji beban ringan, perbaikan | Laporan uji |
| 8. Deploy & pelatihan | Minggu 8 | Hosting + HTTPS, ganti akun default, pelatihan panitia, go-live | Sistem produksi |

## 9. Risiko & Penanganan
| Risiko | Penanganan |
|---|---|
| Lonjakan pendaftar di hari terakhir | Indeks DB, pagination, uji beban, hosting memadai |
| Webhook gagal diterima | Midtrans mengirim ulang; pemrosesan idempoten; halaman admin untuk cek manual |
| Kebocoran data pribadi | HTTPS wajib, file di luar web root, RBAC, audit log, batasi akses server |
| Salah input data | Validasi ketat + panitia dapat menolak dengan alasan |

## 10. Kriteria Penerimaan
- Calon siswa dapat daftar → bayar → cek status tanpa bantuan.
- Pembayaran sukses otomatis mengubah status menjadi *Terbayar*.
- Seleksi menghasilkan lulus/cadangan/tidak lulus sesuai aturan B8.
- Panitia/keuangan tidak dapat membuka menu di luar perannya.
- Seluruh uji keamanan pada §6.4 lolos.

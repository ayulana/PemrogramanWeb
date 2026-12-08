-- PPDB Online SMK Nusantara v2
CREATE DATABASE IF NOT EXISTS ppdb_smk_nusantara CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ppdb_smk_nusantara;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('superadmin','panitia','keuangan') NOT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE settings (
  k VARCHAR(50) PRIMARY KEY,
  v VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE jurusan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  kuota INT NOT NULL DEFAULT 36,
  aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE gelombang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(50) NOT NULL,
  tgl_mulai DATE NOT NULL,
  tgl_selesai DATE NOT NULL,
  biaya INT NOT NULL DEFAULT 0,
  aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE pendaftar (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_pendaftaran VARCHAR(20) NOT NULL UNIQUE,
  token_akses CHAR(10) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  nik CHAR(16) NOT NULL,
  tempat_lahir VARCHAR(60) NOT NULL,
  tgl_lahir DATE NOT NULL,
  jenis_kelamin ENUM('L','P') NOT NULL,
  agama VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  no_hp VARCHAR(20) NOT NULL,
  email VARCHAR(100) NOT NULL,
  sekolah_asal VARCHAR(100) NOT NULL,
  nilai_rata DECIMAL(5,2) NOT NULL,
  jurusan_id INT NOT NULL,
  gelombang_id INT NOT NULL,
  status ENUM('menunggu_pembayaran','terbayar','terverifikasi','ditolak','lulus','cadangan','tidak_lulus') NOT NULL DEFAULT 'menunggu_pembayaran',
  catatan TEXT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX idx_status (status), INDEX idx_nik (nik),
  CONSTRAINT fk_p_jurusan FOREIGN KEY (jurusan_id) REFERENCES jurusan(id),
  CONSTRAINT fk_p_gelombang FOREIGN KEY (gelombang_id) REFERENCES gelombang(id)
) ENGINE=InnoDB;

CREATE TABLE dokumen (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pendaftar_id INT NOT NULL,
  jenis ENUM('foto','kk','ijazah','rapor') NOT NULL,
  nama_file VARCHAR(100) NOT NULL,
  nama_asli VARCHAR(150) NOT NULL,
  mime VARCHAR(50) NOT NULL,
  ukuran INT NOT NULL,
  UNIQUE KEY uq_doc (pendaftar_id, jenis),
  CONSTRAINT fk_d_p FOREIGN KEY (pendaftar_id) REFERENCES pendaftar(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE pembayaran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pendaftar_id INT NOT NULL,
  order_id VARCHAR(50) NOT NULL UNIQUE,
  jumlah INT NOT NULL,
  status ENUM('pending','settlement','expire','cancel','deny') NOT NULL DEFAULT 'pending',
  metode VARCHAR(30) NULL,
  gateway VARCHAR(20) NOT NULL,
  snap_token VARCHAR(100) NULL,
  redirect_url VARCHAR(255) NULL,
  raw_notif TEXT NULL,
  paid_at DATETIME NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT fk_b_p FOREIGN KEY (pendaftar_id) REFERENCES pendaftar(id)
) ENGINE=InnoDB;

CREATE TABLE login_attempts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  ip VARCHAR(45) NOT NULL,
  username VARCHAR(50) NOT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_ip_waktu (ip, waktu)
) ENGINE=InnoDB;

CREATE TABLE audit_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NULL,
  aksi VARCHAR(50) NOT NULL,
  detail VARCHAR(255) NULL,
  ip VARCHAR(45) NOT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ===== Data awal =====
INSERT INTO settings (k, v) VALUES ('tahun_ajaran','2027/2028'), ('pengumuman_dibuka','0');

INSERT INTO jurusan (kode, nama, kuota) VALUES
 ('RPL','Rekayasa Perangkat Lunak',72), ('TKJ','Teknik Komputer dan Jaringan',72),
 ('DKV','Desain Komunikasi Visual',36), ('AKL','Akuntansi dan Keuangan Lembaga',36);

INSERT INTO gelombang (nama, tgl_mulai, tgl_selesai, biaya) VALUES
 ('Gelombang 1', CURDATE() - INTERVAL 7 DAY, CURDATE() + INTERVAL 60 DAY, 250000);

-- Akun awal (WAJIB diganti saat produksi)
-- superadmin / Admin@12345 ; panitia / Panitia@12345 ; keuangan / Keuangan@12345
INSERT INTO users (nama, username, password, role) VALUES
 ('Super Admin','admin','$2y$10$51cS.sInTy91cJZZ9r2AzejDeCH6SeTPFm8empPvM9.KJYB8T91KS','superadmin'),
 ('Panitia PPDB','panitia','$2y$10$nv6RLHBlT1v3ka8WB2wRne1vIZWncVivk0.mC.sLWYmYQr8r59vUi','panitia'),
 ('Bagian Keuangan','keuangan','$2y$10$5AhHQ5SNXJzN2a8CzcMZXOpRRCd.0zM6HlcJ/QGCsGzz8ERuqUGHG','keuangan');

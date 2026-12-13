-- LaundryCrafty - skema database (MySQL / MariaDB)
-- Cara pakai: phpMyAdmin > Import, atau: mysql -u root < database.sql
CREATE DATABASE IF NOT EXISTS laundrycrafty CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE laundrycrafty;

DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS user;
DROP TABLE IF EXISTS layanan;
DROP TABLE IF EXISTS pelanggan;

CREATE TABLE pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama         VARCHAR(100) NOT NULL,
  alamat       VARCHAR(255) NOT NULL DEFAULT '',
  no_hp        VARCHAR(20)  NOT NULL,
  created_at   TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  INDEX idx_nama (nama)
) ENGINE=InnoDB;

CREATE TABLE layanan (
  id_layanan    INT AUTO_INCREMENT PRIMARY KEY,
  nama_layanan  VARCHAR(50) NOT NULL UNIQUE,
  harga_per_kg  INT NOT NULL,
  estimasi_hari TINYINT NOT NULL DEFAULT 3    -- tambahan: dipakai untuk mengisi tanggal selesai otomatis
) ENGINE=InnoDB;

CREATE TABLE user (
  id_user      INT AUTO_INCREMENT PRIMARY KEY,
  username     VARCHAR(25) NOT NULL UNIQUE,
  password     VARCHAR(255) NOT NULL,
  role         ENUM('admin','kasir','pelanggan') NOT NULL DEFAULT 'kasir',
  id_pelanggan INT NULL,                      -- tambahan: menghubungkan akun role pelanggan ke data pelanggan
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE transaksi (
  id_transaksi    INT AUTO_INCREMENT PRIMARY KEY,
  id_pelanggan    INT NOT NULL,
  id_layanan      INT NOT NULL,
  tanggal_masuk   DATE NOT NULL,
  tanggal_selesai DATE NOT NULL,
  berat           DECIMAL(6,2) NOT NULL,
  total_harga     INT NOT NULL,
  status          ENUM('Proses','Selesai','Sudah Diambil') NOT NULL DEFAULT 'Proses',
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON DELETE RESTRICT,
  FOREIGN KEY (id_layanan)   REFERENCES layanan(id_layanan)     ON DELETE RESTRICT,
  INDEX idx_tgl (tanggal_masuk),
  INDEX idx_status (status)
) ENGINE=InnoDB;

-- ===== Data awal =====
INSERT INTO layanan (nama_layanan, harga_per_kg, estimasi_hari) VALUES
 ('Cuci Kering', 4000, 2), ('Cuci Setrika', 6000, 3), ('Express', 10000, 1);

INSERT INTO pelanggan (nama, alamat, no_hp) VALUES
 ('Budi Santoso', 'Jl. Mawar No. 5, Gresik', '081234567890'),
 ('Siti Aminah',  'Jl. Melati No. 12, Gresik', '082345678901'),
 ('Andi Wijaya',  'Perum Indah Blok C2, Gresik', '085612345678');

-- Password: admin123 / kasir123 / pelanggan123 (disimpan dengan password_hash)
INSERT INTO user (username, password, role, id_pelanggan) VALUES
 ('admin',   '$2y$10$EdIDf0Cwx7PxsbYklYK15u1KiedaEBmYOPZdWaXytYidkJm75VWKW', 'admin', NULL),
 ('kasir',   '$2y$10$muqCO2TZK5J2dLh.zHKJ/.I5rUg25O3DbzFPyCDazKoGemFvIvoNO', 'kasir', NULL),
 ('budi',    '$2y$10$SkAnnpgp5BUPFHtFXEKNNO1tf48RmOG2djZt5DU81173J7V0Imic2', 'pelanggan', 1);

INSERT INTO transaksi (id_pelanggan,id_layanan,tanggal_masuk,tanggal_selesai,berat,total_harga,status) VALUES
 (1,2,CURDATE()-INTERVAL 6 DAY, CURDATE()-INTERVAL 3 DAY, 3.5, 21000,'Sudah Diambil'),
 (2,1,CURDATE()-INTERVAL 5 DAY, CURDATE()-INTERVAL 3 DAY, 5.0, 20000,'Sudah Diambil'),
 (3,3,CURDATE()-INTERVAL 3 DAY, CURDATE()-INTERVAL 2 DAY, 2.0, 20000,'Selesai'),
 (1,1,CURDATE()-INTERVAL 2 DAY, CURDATE(),                 4.0, 16000,'Selesai'),
 (2,2,CURDATE()-INTERVAL 1 DAY, CURDATE()+INTERVAL 2 DAY,  6.5, 39000,'Proses'),
 (3,2,CURDATE(),                CURDATE()+INTERVAL 3 DAY,  3.0, 18000,'Proses');
-- Soal 1: Database Pendaftaran Siswa Baru v1
CREATE DATABASE IF NOT EXISTS pendaftaran_siswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE pendaftaran_siswa;

CREATE TABLE IF NOT EXISTS calon_siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  alamat TEXT NOT NULL,
  jenis_kelamin ENUM('laki-laki','perempuan') NOT NULL,
  agama VARCHAR(30) NOT NULL,
  sekolah_asal VARCHAR(100) NOT NULL,
  dokumen VARCHAR(255) DEFAULT NULL,
  tanggal_daftar TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

-- Akun awal: admin / admin123 (hash bcrypt via password_hash)
INSERT INTO admin (username, password) VALUES ('admin', '$2y$10$gGrPauBOboDey2DPnxPyqeF6QshxmzE5y0HBinx56WO0.ALOL0qwO')
  ON DUPLICATE KEY UPDATE username = username;

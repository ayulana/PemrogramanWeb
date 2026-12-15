DROP DATABASE IF EXISTS db_atk;
CREATE DATABASE db_atk;
USE db_atk;
CREATE TABLE users(id INT AUTO_INCREMENT PRIMARY KEY, username VARCHAR(50) UNIQUE NOT NULL, password VARCHAR(255) NOT NULL, role ENUM('admin','staf') NOT NULL DEFAULT 'staf');
CREATE TABLE kategori(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) UNIQUE NOT NULL);
CREATE TABLE supplier(id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, telepon VARCHAR(20) NOT NULL, alamat VARCHAR(200) NOT NULL);
CREATE TABLE barang(id INT AUTO_INCREMENT PRIMARY KEY, kode VARCHAR(20) UNIQUE NOT NULL, nama VARCHAR(100) NOT NULL,
 kategori_id INT NOT NULL, supplier_id INT NOT NULL, satuan VARCHAR(20) NOT NULL, stok INT NOT NULL DEFAULT 0, stok_min INT NOT NULL DEFAULT 5, foto VARCHAR(40) NULL,
 FOREIGN KEY(kategori_id) REFERENCES kategori(id), FOREIGN KEY(supplier_id) REFERENCES supplier(id));
CREATE TABLE transaksi(id INT AUTO_INCREMENT PRIMARY KEY, barang_id INT NOT NULL, jenis ENUM('masuk','keluar') NOT NULL, jumlah INT NOT NULL,
 keterangan VARCHAR(200), user VARCHAR(50), tanggal DATETIME DEFAULT CURRENT_TIMESTAMP, FOREIGN KEY(barang_id) REFERENCES barang(id));
INSERT INTO kategori(nama) VALUES('Alat Tulis'),('Kertas'),('Pengarsipan');
INSERT INTO supplier(nama,telepon,alamat) VALUES('CV Sumber Tulis','0310000001','Surabaya'),('Toko Kertas Jaya','0310000002','Sidoarjo');
INSERT INTO barang(kode,nama,kategori_id,supplier_id,satuan,stok,stok_min) VALUES
('ATK001','Pulpen Hitam',1,1,'pcs',50,10),('ATK002','Pensil 2B',1,1,'pcs',4,10),('ATK003','Kertas A4 80gsm',2,2,'rim',20,5),('ATK004','Map Plastik',3,1,'pcs',30,10);
INSERT INTO transaksi(barang_id,jenis,jumlah,keterangan,user,tanggal) VALUES(1,'keluar',8,'Pemakaian divisi','admin',NOW()-INTERVAL 1 DAY),(2,'keluar',12,'Ujian','admin',NOW()-INTERVAL 2 DAY),(3,'masuk',10,'Pembelian','admin',NOW()-INTERVAL 3 DAY),(4,'keluar',6,'Arsip','admin',NOW()-INTERVAL 4 DAY),(1,'masuk',20,'Pembelian','admin',NOW()-INTERVAL 5 DAY),(3,'keluar',4,'Kantor','admin',NOW()-INTERVAL 1 DAY);

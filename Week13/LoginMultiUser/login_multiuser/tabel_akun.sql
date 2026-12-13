USE ppdb_smk_nusantara;

CREATE TABLE IF NOT EXISTS akun (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_lengkap VARCHAR(100) NOT NULL,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  level ENUM('admin','pegawai','pengurus') NOT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO akun (nama_lengkap, username, password, level) VALUES
 ('Administrator PPDB', 'admin',    '$2y$10$PgXOR2p03KC/dgor6VgEVuH75dDtbtj2C9G79VafLsFvPVlzBSUAq', 'admin'),
 ('Pegawai Tata Usaha', 'pegawai',  '$2y$10$ZKXXf35pz68SZj/RGruYauQFsbY7QojXHbrcWcidbn47yZi7mQeXe', 'pegawai'),
 ('Pengurus Sekolah',   'pengurus', '$2y$10$nlT87knat6Q22W6qnp5TpeoQW6ZoJ5AfxQUJRDAEjTV3/eAkf8qqy', 'pengurus');
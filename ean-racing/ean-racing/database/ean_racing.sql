-- EAN Racing: basis data (3NF). Import via phpMyAdmin.
CREATE DATABASE IF NOT EXISTS ean_racing CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ean_racing;
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS preorder, booking, pelanggan, mekanik, sparepart, layanan, kategori, admin;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE admin (
  id_admin INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL,
  username VARCHAR(40) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id_kategori INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10) NOT NULL UNIQUE,      -- daily / race
  nama VARCHAR(40) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE layanan (
  id_layanan INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  kode VARCHAR(10) NOT NULL UNIQUE,
  nama VARCHAR(80) NOT NULL,
  detail VARCHAR(160) NOT NULL,
  durasi VARCHAR(30) NULL,
  harga_mulai INT NULL,                  -- NULL = quote setelah inspeksi
  aktif TINYINT(1) NOT NULL DEFAULT 1,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE sparepart (
  id_sparepart INT AUTO_INCREMENT PRIMARY KEY,
  id_kategori INT NOT NULL,
  nama VARCHAR(80) NOT NULL,
  jenis VARCHAR(40) NOT NULL,
  satuan VARCHAR(30) NOT NULL,
  harga INT NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  estimasi_po VARCHAR(30) NOT NULL DEFAULT '5-7 hari',
  foto VARCHAR(80) NULL,
  FOREIGN KEY (id_kategori) REFERENCES kategori(id_kategori) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE mekanik (
  id_mekanik INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL,
  peran VARCHAR(40) NOT NULL,
  keahlian VARCHAR(120) NOT NULL,
  deskripsi VARCHAR(200) NOT NULL,
  foto VARCHAR(80) NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB;

CREATE TABLE pelanggan (
  id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(80) NOT NULL,
  no_hp VARCHAR(20) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE booking (
  id_booking INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(12) NOT NULL UNIQUE,
  id_pelanggan INT NOT NULL,
  id_layanan INT NOT NULL,
  id_mekanik INT NULL,
  jenis_motor ENUM('Skuter matik','Motor bebek / sport') NOT NULL,
  waktu ENUM('Pagi (08:30-11:30)','Siang (13:00-16:00)') NOT NULL,
  tanggal DATE NOT NULL,
  keluhan VARCHAR(255) NULL,
  status ENUM('Menunggu','Dikonfirmasi','Dikerjakan','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu',
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON UPDATE CASCADE,
  FOREIGN KEY (id_layanan) REFERENCES layanan(id_layanan) ON UPDATE CASCADE,
  FOREIGN KEY (id_mekanik) REFERENCES mekanik(id_mekanik) ON UPDATE CASCADE ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE preorder (
  id_preorder INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(12) NOT NULL UNIQUE,
  id_pelanggan INT NOT NULL,
  id_sparepart INT NOT NULL,
  jumlah INT NOT NULL DEFAULT 1,
  dp INT NOT NULL,                       -- 30% dari harga x jumlah
  catatan VARCHAR(255) NULL,
  status ENUM('Menunggu DP','Dipesan ke supplier','Barang tiba','Diambil','Dibatalkan') NOT NULL DEFAULT 'Menunggu DP',
  dibuat_pada TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan) ON UPDATE CASCADE,
  FOREIGN KEY (id_sparepart) REFERENCES sparepart(id_sparepart) ON UPDATE CASCADE
) ENGINE=InnoDB;

-- ===== Data contoh =====
-- login admin: admin / admin123
INSERT INTO admin (nama, username, password_hash) VALUES
('Administrator', 'admin', '$2b$12$o/pfTw.N921Cw3/lKBMjN.xqLwqUp9vPkL0Prsl0mQLxMkC.fMdPy');
INSERT INTO kategori (kode, nama) VALUES ('daily','Daily'), ('race','Race');
INSERT INTO layanan (id_kategori, kode, nama, detail, durasi, harga_mulai) VALUES
(1,'D-01','Ganti Oli & Cairan','Oli mesin, filter, cek cairan','30-45 mnt',285000),
(1,'D-02','Servis CVT (transmisi matik)','Bersihkan CVT, cek belt & roller','45-75 mnt',220000),
(1,'D-03','Servis Rem','Cek kampas, kaliper & minyak rem','30-60 mnt',180000),
(1,'D-04','Bersihkan Injektor','Uji pola semprot & bersihkan EFI','45-60 mnt',250000),
(2,'R-01','Poles Saluran Mesin (Porting)','Rapikan profil port dan sesuaikan aliran udara dengan kebutuhan mesin.',NULL,NULL),
(2,'R-02','Setel ECU (Mapping)','Atur bahan bakar dan pengapian sesuai beban dan putaran mesin (RPM).',NULL,1450000),
(2,'R-03','Knalpot Custom','Sesuaikan panjang dan diameter pipa dengan target tenaga.',NULL,NULL),
(2,'R-04','Tuning di Dyno','Ukur tenaga dan torsi sebelum dan sesudah penyetelan.',NULL,350000);
INSERT INTO sparepart (id_kategori, nama, jenis, satuan, harga, stok, estimasi_po, foto) VALUES
(1,'Oli Sintetis 10W-40','Oli mesin','1 L',165000,24,'3-5 hari','sp-oli.jpg'),
(1,'Kampas Rem Sinter','Kampas rem','1 set',230000,12,'3-5 hari','sp-kampas.jpg'),
(2,'ECU Programmable','ECU tambahan / 155 cc','1 pc',1850000,3,'7-10 hari','sp-ecu.jpg'),
(2,'Shockbreaker Belakang (bisa disetel)','Peredam bisa disetel','1 pc',2450000,0,'7-10 hari','sp-shock.jpg'),
(2,'Kopling Set Racing','Transmisi','1 set',380000,0,'7-10 hari',NULL);
INSERT INTO mekanik (nama, peran, keahlian, deskripsi, foto) VALUES
('Kepala Mekanik','Kepala mekanik','Servis standar pabrik / Rakit mesin / Cek di sirkuit','Menangani diagnosis komuter, perakitan mesin, dan inspeksi pra-balap.','crew-mekanik.jpg'),
('Penyetel Utama','Penyetel utama','Kalibrasi ECU / Uji dyno / Data lintasan','Membaca data dyno dan menyesuaikan kalibrasi ECU berdasarkan umpan balik dari lintasan.','crew-tuner.jpg');
INSERT INTO pelanggan (nama, no_hp) VALUES ('Rahmat','081200000001'), ('Siti','081200000002');
INSERT INTO booking (kode, id_pelanggan, id_layanan, id_mekanik, jenis_motor, waktu, tanggal, keluhan, status) VALUES
('BK-A1B2C',1,1,1,'Skuter matik','Pagi (08:30-11:30)',CURDATE(),'Ganti oli rutin','Dikerjakan'),
('BK-D3E4F',2,6,NULL,'Motor bebek / sport','Siang (13:00-16:00)',DATE_ADD(CURDATE(), INTERVAL 1 DAY),'Tarikan atas berat','Menunggu');
INSERT INTO preorder (kode, id_pelanggan, id_sparepart, jumlah, dp, status) VALUES
('PO-X9Y8Z',1,5,1,114000,'Dipesan ke supplier');

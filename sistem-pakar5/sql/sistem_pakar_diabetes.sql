
-- Struktur dasar database sistem pakar diabetes
CREATE DATABASE IF NOT EXISTS sistem_pakar_diabetes;
USE sistem_pakar_diabetes;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255),
  level ENUM('admin','dokter','user')
);

CREATE TABLE gejala (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(10),
  nama_gejala VARCHAR(100)
);

CREATE TABLE penyakit (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_penyakit VARCHAR(100),
  keterangan TEXT
);

CREATE TABLE aturan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_penyakit INT,
  id_gejala INT,
  bobot INT
);

CREATE TABLE hasil_konsultasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  id_penyakit INT,
  tanggal DATETIME
);

CREATE TABLE jadwal_konsultasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_dokter INT,
  hari VARCHAR(20),
  jam_mulai TIME,
  jam_selesai TIME,
  keterangan TEXT
);

CREATE TABLE hasil_lab (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  nama_file VARCHAR(255),
  tanggal DATETIME,
  keterangan TEXT
);

INSERT INTO users (username, password, level) VALUES
('admin', 'admin123', 'admin'),
('dokter1', 'admin123', 'dokter'),
('user1', 'admin123', 'user');

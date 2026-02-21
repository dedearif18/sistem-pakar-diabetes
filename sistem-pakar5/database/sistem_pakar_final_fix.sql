
-- DROP TABEL JIKA SUDAH ADA
DROP TABLE IF EXISTS aturan;
DROP TABLE IF EXISTS gejala;
DROP TABLE IF EXISTS penyakit;
DROP TABLE IF EXISTS users;
DROP TABLE IF EXISTS riwayat;

-- Tabel users
CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50),
  password VARCHAR(255),
  nama_lengkap VARCHAR(100),
  level ENUM('admin','dokter','user') NOT NULL
);

-- Data user login
INSERT INTO users (username, password, nama_lengkap, level) VALUES
('admin', '$2y$10$e0NRcoJk0P5/N70jWmjTPuJ4c2eP9a3vQXmj4uEJY63gO53DsG8m2', 'Administrator', 'admin'),
('dokter1', '$2y$10$e0NRcoJk0P5/N70jWmjTPuJ4c2eP9a3vQXmj4uEJY63gO53DsG8m2', 'Dr. Siti', 'dokter'),
('user1', '$2y$10$e0NRcoJk0P5/N70jWmjTPuJ4c2eP9a3vQXmj4uEJY63gO53DsG8m2', 'Budi Santoso', 'user');

-- Tabel gejala
CREATE TABLE gejala (
  id_gejala VARCHAR(5) PRIMARY KEY,
  nama_gejala VARCHAR(255)
);

INSERT INTO gejala (id_gejala, nama_gejala) VALUES
('G01', 'Sering merasa haus'),
('G02', 'Sering buang air kecil'),
('G03', 'Penurunan berat badan drastis'),
('G04', 'Luka sulit sembuh'),
('G05', 'Pandangan kabur'),
('G06', 'Mudah lelah'),
('G07', 'Kesemutan di kaki dan tangan'),
('G08', 'Sering merasa lapar berlebihan'),
('G09', 'Infeksi kulit berulang'),
('G10', 'Mual dan muntah'),
('G11', 'Sering sakit kepala'),
('G12', 'Detak jantung cepat'),
('G13', 'Mudah cemas dan gelisah'),
('G14', 'Kesemutan saat duduk lama'),
('G15', 'Kulit kering dan gatal');

-- Tabel penyakit
CREATE TABLE penyakit (
  id_penyakit VARCHAR(5) PRIMARY KEY,
  nama_penyakit VARCHAR(255),
  solusi TEXT
);

INSERT INTO penyakit (id_penyakit, nama_penyakit, solusi) VALUES
('P01', 'Diabetes Melitus Tipe 1', 'Terapi insulin, diet seimbang, olahraga, pemeriksaan rutin'),
('P02', 'Diabetes Melitus Tipe 2', 'Diet, olahraga teratur, obat oral, dan gaya hidup sehat'),
('P03', 'Diabetes Gestasional', 'Diet sehat ibu hamil, kontrol glukosa darah, dan pemantauan kehamilan'),
('P04', 'Hipertensi', 'Batasi garam, olahraga, obat tekanan darah'),
('P05', 'Hipertiroidisme', 'Terapi hormon, diet khusus'),
('P06', 'Gangguan Kecemasan', 'Terapi kognitif, manajemen stres'),
('P07', 'Saraf Kejepit', 'Fisioterapi, relaksasi, hindari posisi tertentu'),
('P08', 'Dermatitis', 'Salep kulit, hindari pemicu alergi');

-- Tabel aturan
CREATE TABLE aturan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_gejala VARCHAR(5),
  id_penyakit VARCHAR(5),
  FOREIGN KEY (id_gejala) REFERENCES gejala(id_gejala),
  FOREIGN KEY (id_penyakit) REFERENCES penyakit(id_penyakit)
);

INSERT INTO aturan (id_gejala, id_penyakit) VALUES
('G01', 'P01'), ('G02', 'P01'), ('G03', 'P01'),
('G04', 'P02'), ('G05', 'P02'), ('G06', 'P02'),
('G07', 'P03'), ('G08', 'P03'), ('G09', 'P03'),
('G11', 'P04'), ('G12', 'P05'), ('G13', 'P06'),
('G14', 'P07'), ('G15', 'P08');

-- Tabel riwayat konsultasi (untuk diagnosis)
CREATE TABLE riwayat (
  id INT AUTO_INCREMENT PRIMARY KEY,
  id_user INT,
  tgl_konsultasi DATETIME,
  gejala_dipilih TEXT,
  hasil_diagnosa VARCHAR(255),
  solusi TEXT,
  FOREIGN KEY (id_user) REFERENCES users(id)
);

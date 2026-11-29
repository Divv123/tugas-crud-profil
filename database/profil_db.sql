CREATE DATABASE IF NOT EXISTS profil_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE profil_db;

DROP TABLE IF EXISTS biodata, pendidikan, pengalaman, keahlian, publikasi, hobi, sosmed;

CREATE TABLE biodata (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nim VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  agama VARCHAR(30) NOT NULL,
  tanggal_lahir DATE NOT NULL,
  tempat_lahir VARCHAR(50) NOT NULL
);
CREATE TABLE pendidikan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  jenjang VARCHAR(30) NOT NULL,
  institusi VARCHAR(100) NOT NULL,
  tahun VARCHAR(20) NOT NULL
);
CREATE TABLE pengalaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  posisi VARCHAR(100) NOT NULL,
  instansi VARCHAR(100) NOT NULL,
  periode VARCHAR(30) NOT NULL
);
CREATE TABLE keahlian (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_keahlian VARCHAR(100) NOT NULL,
  tingkat VARCHAR(30) NOT NULL
);
CREATE TABLE publikasi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  judul VARCHAR(200) NOT NULL,
  penerbit VARCHAR(100) NOT NULL,
  tahun VARCHAR(10) NOT NULL
);
CREATE TABLE hobi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_hobi VARCHAR(100) NOT NULL
);
CREATE TABLE sosmed (
  id INT AUTO_INCREMENT PRIMARY KEY,
  platform VARCHAR(30) NOT NULL,
  akun VARCHAR(60) NOT NULL
);

-- Data contoh (ganti dengan data kelompok Anda lewat halaman admin)
INSERT INTO biodata (nim, nama, agama, tanggal_lahir, tempat_lahir) VALUES
('0423087102', 'Nama Mahasiswa, S.Kom.', 'Islam', '2003-08-23', 'Jakarta');
INSERT INTO pendidikan (jenjang, institusi, tahun) VALUES
('SMA', 'SMA Negeri 1 Jakarta', '2018 - 2021'),
('S1', 'Universitas Contoh - Sistem Informasi', '2021 - sekarang');
INSERT INTO pengalaman (posisi, instansi, periode) VALUES
('Asisten Laboratorium', 'Lab Pemrograman Web', '2023'),
('Magang Web Developer', 'PT Contoh Teknologi', '2024');
INSERT INTO keahlian (nama_keahlian, tingkat) VALUES
('HTML & CSS', 'Menengah'), ('PHP & MySQL', 'Menengah'), ('JavaScript', 'Dasar');
INSERT INTO publikasi (judul, penerbit, tahun) VALUES
('Rancang Bangun Sistem Informasi Akademik', 'Jurnal Contoh', '2024');
INSERT INTO hobi (nama_hobi) VALUES ('Bulutangkis'), ('Bola'), ('Pemrograman');
INSERT INTO sosmed (platform, akun) VALUES
('Twitter', '@akun'), ('FB', '@akun'), ('Instagram', '@akun');

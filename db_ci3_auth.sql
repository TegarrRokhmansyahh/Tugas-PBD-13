
CREATE DATABASE db_ci3_auth;
USE db_ci3_auth;

CREATE TABLE users (
  id               INT AUTO_INCREMENT PRIMARY KEY,
  name             VARCHAR(100) NOT NULL,
  email            VARCHAR(100) NOT NULL UNIQUE,
  password         VARCHAR(255) NOT NULL,
  reset_token      VARCHAR(64)  DEFAULT NULL,
  reset_expires_at DATETIME     DEFAULT NULL,
  created_at       TIMESTAMP    DEFAULT CURRENT_TIMESTAMP
);

-- Pertemuan 12-13: AJAX dan JSON (pencarian dan update data mahasiswa)
CREATE TABLE mahasiswa (
  id    INT AUTO_INCREMENT PRIMARY KEY,
  nim   VARCHAR(20)  NOT NULL,
  nama  VARCHAR(100) NOT NULL,
  email VARCHAR(100) NOT NULL
);

INSERT INTO mahasiswa (nim, nama, email) VALUES
('2110010001', 'Andi Pratama',  'andi@kampus.ac.id'),
('2110010002', 'Siti Rahma',    'siti@kampus.ac.id'),
('2110010003', 'Budi Santoso',  'budi@kampus.ac.id'),
('2110010004', 'Dewi Lestari',  'dewi@kampus.ac.id'),
('2110010005', 'Rizky Ramadhan','rizky@kampus.ac.id');

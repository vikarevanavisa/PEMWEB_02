-- DROP dan RECREATE Database
DROP DATABASE IF EXISTS db_porto_vika;
CREATE DATABASE db_porto_vika CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_porto_vika;

-- Table: tb_admin
CREATE TABLE tb_admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  role ENUM('admin','user') DEFAULT 'admin',
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_admin (username, password, nama, role) VALUES
('admin', MD5('admin123'), 'Administrator', 'admin'),
('vika', MD5('vika123'), 'Vika', 'user');

-- Table: tb_sekolah (Level: TK, SD, SMP, SMA, dst)
CREATE TABLE tb_sekolah (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_sekolah (nama) VALUES
('TK'),
('SD'),
('SMP'),
('SMA'),
('D3'),
('S1'),
('S2');

-- Table: tb_input (Studies/Portfolio)
CREATE TABLE tb_input (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(150) NOT NULL,
  idlevel INT NOT NULL,
  keterangan TEXT,
  tahun_lulus YEAR,
  foto_sekolah VARCHAR(255),
  FOREIGN KEY (idlevel) REFERENCES tb_sekolah(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_input (nama, idlevel, keterangan, tahun_lulus, foto_sekolah) VALUES
('TK/PAUD Merpati', 1, 'Taman Kanak-Kanak pertama saya', 2010, 'tk.jpg'),
('SDN Tugu 4', 2, 'Sekolah Dasar Negeri tempat belajar dasar', 2018, 'sd.jpg'),
('SMPN 8 Depok', 3, 'Sekolah Menengah Pertama favorit', 2021, 'smp.jpg'),
('SMK Harapan Bangsa', 4, 'Sekolah Menengah Kejuruan favorit', 2024, 'smk.jpg'),
('STT Terpadu Nurul Fikri', 6, 'S1 Sistem Informasi', 2029, 'kuliah.jpg');

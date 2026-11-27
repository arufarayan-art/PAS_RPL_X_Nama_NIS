-- PAS Praktik RPL Kelas X Paket 6
-- Database dan Halaman Daftar Kitab Toko Pondok

CREATE DATABASE IF NOT EXISTS db_tokokitab_x
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_tokokitab_x;

CREATE TABLE IF NOT EXISTS bidang (
    id_bidang INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nama_bidang VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS kitab (
    id_kitab INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(10) NOT NULL UNIQUE,
    judul_kitab VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    id_bidang INT UNSIGNED NOT NULL,
    CONSTRAINT fk_kitab_bidang
        FOREIGN KEY (id_bidang) REFERENCES bidang(id_bidang)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

INSERT INTO bidang (nama_bidang) VALUES
('Fiqih'),
('Bahasa Arab'),
('Akhlak');

INSERT INTO kitab (kode, judul_kitab, harga, id_bidang) VALUES
('FQH-01', 'Safinatun Najah', 15000, 1),
('FQH-02', 'Fathul Qarib', 35000, 1),
('BAR-01', 'Al-Ajurumiyah', 12000, 2),
('BAR-02', 'Al-Amtsilah At-Tashrifiyah', 18000, 2),
('AKH-01', 'Akhlaq lil Banin', 14000, 3);

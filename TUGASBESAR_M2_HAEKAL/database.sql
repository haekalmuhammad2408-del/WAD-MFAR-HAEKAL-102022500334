CREATE DATABASE IF NOT EXISTS toko_online;
USE toko_online;

DROP TABLE IF EXISTS vouchers;

CREATE TABLE vouchers (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    jenis_diskon ENUM('Persen', 'Nominal') NOT NULL,
    nilai_diskon DECIMAL(12,2) NOT NULL,
    minimal_belanja DECIMAL(12,2) NOT NULL DEFAULT 0,
    kuota INT NOT NULL DEFAULT 0,
    tanggal_mulai DATE NOT NULL,
    tanggal_berakhir DATE NOT NULL,
    status ENUM('Aktif', 'Nonaktif') NOT NULL DEFAULT 'Aktif',
    syarat TEXT
);

INSERT INTO vouchers (kode, nama, jenis_diskon, nilai_diskon, minimal_belanja, kuota, tanggal_mulai, tanggal_berakhir, status, syarat) VALUES
('HEMAT10', 'Diskon Hemat', 'Persen', 10, 50000, 100, '2026-01-01', '2026-12-31', 'Aktif', 'Minimal belanja Rp50.000'),
('POTONG20', 'Potongan Belanja', 'Nominal', 20000, 100000, 50, '2026-01-01', '2026-12-31', 'Aktif', 'Minimal belanja Rp100.000');
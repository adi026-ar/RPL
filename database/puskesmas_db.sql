-- Database Puskesmas
-- Buat database
CREATE DATABASE IF NOT EXISTS puskesmas_db;
USE puskesmas_db;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Dokter
CREATE TABLE IF NOT EXISTS dokter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    spesialisasi VARCHAR(100),
    no_telepon VARCHAR(20),
    email VARCHAR(100),
    jadwal_praktik VARCHAR(255),
    status ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pasien
CREATE TABLE IF NOT EXISTS pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    no_rm VARCHAR(20) NOT NULL UNIQUE,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    nik VARCHAR(20),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P'),
    alamat TEXT,
    no_telepon VARCHAR(20),
    email VARCHAR(100),
    golongan_darah VARCHAR(5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Pendaftaran/Antrian
CREATE TABLE IF NOT EXISTS pendaftaran (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pasien INT NOT NULL,
    id_dokter INT NOT NULL,
    tanggal_daftar DATE NOT NULL,
    no_antrian INT NOT NULL,
    keluhan TEXT,
    status ENUM('menunggu', 'diperiksa', 'selesai', 'batal') DEFAULT 'menunggu',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pasien) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (id_dokter) REFERENCES dokter(id) ON DELETE CASCADE
);

-- Tabel Rekam Medis
CREATE TABLE IF NOT EXISTS rekam_medis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pendaftaran INT NOT NULL,
    id_pasien INT NOT NULL,
    id_dokter INT NOT NULL,
    tanggal_periksa DATE NOT NULL,
    diagnosa TEXT,
    tindakan TEXT,
    resep_obat TEXT,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pendaftaran) REFERENCES pendaftaran(id) ON DELETE CASCADE,
    FOREIGN KEY (id_pasien) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (id_dokter) REFERENCES dokter(id) ON DELETE CASCADE
);

-- Tabel Obat
CREATE TABLE IF NOT EXISTS obat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_obat VARCHAR(100) NOT NULL,
    jenis VARCHAR(50),
    satuan VARCHAR(20),
    stok INT DEFAULT 0,
    harga DECIMAL(10,2),
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data default admin
INSERT INTO admin (username, password, nama_lengkap, email) VALUES
('admin', MD5('admin123'), 'Administrator Puskesmas', 'admin@puskesmas.com');

-- Insert data default dokter
INSERT INTO dokter (username, password, nama_lengkap, spesialisasi, no_telepon, jadwal_praktik) VALUES
('dokter1', MD5('dokter123'), 'Dr. Ahmad Yani', 'Umum', '081234567890', 'Senin-Jumat: 08:00-14:00'),
('dokter2', MD5('dokter123'), 'Dr. Siti Aminah', 'Anak', '081234567891', 'Senin-Jumat: 08:00-12:00');

-- Insert data sample pasien
INSERT INTO pasien (no_rm, username, password, nama_lengkap, nik, tanggal_lahir, jenis_kelamin, alamat, no_telepon) VALUES
('RM001', 'pasien1', MD5('pasien123'), 'Budi Santoso', '3201234567890001', '1990-05-15', 'L', 'Jl. Merdeka No. 10', '082345678901'),
('RM002', 'pasien2', MD5('pasien123'), 'Ani Wijaya', '3201234567890002', '1985-08-20', 'P', 'Jl. Sudirman No. 25', '082345678902');

-- Insert sample obat
INSERT INTO obat (nama_obat, jenis, satuan, stok, harga) VALUES
('Paracetamol 500mg', 'Tablet', 'Strip', 100, 5000),
('Amoxicillin 500mg', 'Kapsul', 'Strip', 50, 15000),
('OBH Combi', 'Sirup', 'Botol', 30, 25000),
('Vitamin C 500mg', 'Tablet', 'Strip', 80, 8000),
('Antasida', 'Tablet', 'Strip', 60, 10000);

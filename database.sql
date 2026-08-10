-- Database untuk Aplikasi Manajemen Beasiswa
CREATE DATABASE IF NOT EXISTS beasiswa_db;
USE beasiswa_db;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel Beasiswa (harus dibuat sebelum siswa karena foreign key)
CREATE TABLE IF NOT EXISTS beasiswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_beasiswa VARCHAR(100) NOT NULL,
    kuota INT NOT NULL,
    jumlah_dana DECIMAL(15,2) NOT NULL,
    syarat_minimal_nilai DECIMAL(4,2) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS siswa (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nis VARCHAR(20) NOT NULL UNIQUE,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(20) NOT NULL,
    jurusan VARCHAR(50) NOT NULL,
    nilai_rata_rata DECIMAL(4,2) NOT NULL,
    prestasi TEXT,
    beasiswa_id INT NULL,
    semester VARCHAR(20) DEFAULT 'Ganjil 2024',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (beasiswa_id) REFERENCES beasiswa(id) ON DELETE SET NULL
);

-- Insert default admin (username: admin, password: admin123)
INSERT INTO admin (username, password, nama) VALUES 
('admin', '$2y$10$I/IJQ63lZ6JW6BhUQRLANeerxXvlScw7YLinE4u1FctnubPFUb/KG', 'Administrator');
-- Password: admin123

-- Insert sample data beasiswa
INSERT INTO beasiswa (nama_beasiswa, kuota, jumlah_dana, syarat_minimal_nilai, deskripsi) VALUES
('Beasiswa Prestasi Akademik', 10, 5000000.00, 85.00, 'Beasiswa untuk siswa dengan prestasi akademik tinggi'),
('Beasiswa Berprestasi', 5, 3000000.00, 80.00, 'Beasiswa untuk siswa yang berprestasi di berbagai bidang'),
('Beasiswa Khusus', 3, 7000000.00, 90.00, 'Beasiswa khusus untuk siswa dengan nilai sangat tinggi');


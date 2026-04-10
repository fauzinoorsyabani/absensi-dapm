-- ============================================
--  DATABASE: db_absensi_dapm
--  UPK DAPM Gunungtanjung
--  Sistem Informasi Absensi Karyawan
-- ============================================

CREATE DATABASE IF NOT EXISTS `db_absensi_dapm` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `db_absensi_dapm`;

-- =====================
-- Tabel users (Admin)
-- =====================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    nama VARCHAR(100),
    password VARCHAR(255) NOT NULL,
    role ENUM('admin') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================
-- Tabel karyawan
-- =====================
CREATE TABLE IF NOT EXISTS karyawan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE,
    password VARCHAR(255),
    nama_karyawan VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100),
    jenis_kelamin ENUM('L','P'),
    no_telepon VARCHAR(15),
    alamat TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================
-- Tabel absensi
-- =====================
CREATE TABLE IF NOT EXISTS absensi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    karyawan_id INT NOT NULL,
    tanggal DATE NOT NULL,
    status ENUM('hadir','izin','sakit','alpha') NOT NULL,
    jam_masuk TIME NULL,
    keterangan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (karyawan_id) REFERENCES karyawan(id) ON DELETE CASCADE,
    UNIQUE KEY unique_absensi (karyawan_id, tanggal)
) ENGINE=InnoDB;

-- =====================
-- Data awal admin
-- Password: password
-- =====================
INSERT INTO users (username, nama, password, role) VALUES
('admin', 'Administrator', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin')
ON DUPLICATE KEY UPDATE username=username;

-- =====================
-- Data karyawan contoh
-- =====================
INSERT INTO karyawan (nama_karyawan, jabatan, jenis_kelamin, no_telepon, alamat) VALUES
('Budi Santoso', 'Kepala UPK', 'L', '081234567890', 'Gunungtanjung, Tasikmalaya'),
('Siti Rahayu', 'Bagian Keuangan', 'P', '082345678901', 'Gunungtanjung, Tasikmalaya'),
('Ahmad Fauzi', 'Bagian Pembukuan', 'L', '083456789012', 'Gunungtanjung, Tasikmalaya'),
('Dewi Lestari', 'Bagian Verifikasi', 'P', '084567890123', 'Gunungtanjung, Tasikmalaya'),
('Rudi Hartono', 'Bagian Pelayanan', 'L', '085678901234', 'Gunungtanjung, Tasikmalaya'),
('Neni Suryani', 'Bagian Penagihan', 'P', '086789012345', 'Gunungtanjung, Tasikmalaya'),
('Dedi Kurniawan', 'Juru Tagih', 'L', '087890123456', 'Gunungtanjung, Tasikmalaya')
ON DUPLICATE KEY UPDATE nama_karyawan=nama_karyawan;

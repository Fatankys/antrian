-- ==========================================
-- Database untuk Sistem Antrian Rumah Sakit
-- ==========================================
CREATE DATABASE IF NOT EXISTS `db_antrian_rs`;
USE `db_antrian_rs`;

-- ==========================================
-- TABEL USERS (Pengguna Sistem)
-- ==========================================
CREATE TABLE IF NOT EXISTS `users` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nama` VARCHAR(100) NOT NULL,
    `role` ENUM('admin', 'petugas_loket', 'dokter', 'petugas_resep') NOT NULL,
    `status` ENUM('aktif', 'nonaktif') DEFAULT 'aktif',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_role` (`role`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABEL PASIEN (Data Pasien)
-- ==========================================
CREATE TABLE IF NOT EXISTS `pasien` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `no_pendaftaran` VARCHAR(20) NOT NULL UNIQUE,
    `nama_pasien` VARCHAR(100) NOT NULL,
    `no_hp` VARCHAR(15),
    `alamat` TEXT,
    `tanggal_lahir` DATE,
    `jenis_kelamin` ENUM('laki-laki', 'perempuan'),
    `tanggal_daftar` DATE NOT NULL,
    `jam_daftar` TIME NOT NULL,
    `status` ENUM('menunggu', 'sedang_diperiksa', 'selesai_diperiksa', 'resep_diterima', 'batal') DEFAULT 'menunggu',
    `nomor_antrian` INT(11),
    `petugas_loket_id` INT(11),
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_no_pendaftaran` (`no_pendaftaran`),
    INDEX `idx_status` (`status`),
    INDEX `idx_tanggal_daftar` (`tanggal_daftar`),
    CONSTRAINT `fk_pasien_petugas_loket` FOREIGN KEY (`petugas_loket_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABEL PEMERIKSAAN (Hasil Pemeriksaan Dokter)
-- ==========================================
CREATE TABLE IF NOT EXISTS `pemeriksaan` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `pasien_id` INT(11) NOT NULL,
    `dokter_id` INT(11) NOT NULL,
    `keluhan` TEXT,
    `diagnosis` TEXT,
    `resep_obat` TEXT,
    `catatan_tambahan` TEXT,
    `tanggal_periksa` DATE,
    `jam_periksa` TIME,
    `status` ENUM('belum_diperiksa', 'sedang_diperiksa', 'selesai') DEFAULT 'belum_diperiksa',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_pasien` (`pasien_id`),
    INDEX `idx_dokter` (`dokter_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_tanggal_periksa` (`tanggal_periksa`),
    CONSTRAINT `fk_pemeriksaan_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_pemeriksaan_dokter` FOREIGN KEY (`dokter_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABEL RESEP (Resep Obat)
-- ==========================================
CREATE TABLE IF NOT EXISTS `resep` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `pemeriksaan_id` INT(11) NOT NULL,
    `pasien_id` INT(11) NOT NULL,
    `resep_obat` TEXT NOT NULL,
    `petugas_resep_id` INT(11),
    `tanggal_resep` DATE,
    `jam_resep` TIME,
    `status` ENUM('belum_diberikan', 'sudah_diberikan') DEFAULT 'belum_diberikan',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_pasien` (`pasien_id`),
    INDEX `idx_pemeriksaan` (`pemeriksaan_id`),
    INDEX `idx_status` (`status`),
    INDEX `idx_tanggal_resep` (`tanggal_resep`),
    CONSTRAINT `fk_resep_pemeriksaan` FOREIGN KEY (`pemeriksaan_id`) REFERENCES `pemeriksaan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_resep_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT `fk_resep_petugas` FOREIGN KEY (`petugas_resep_id`) REFERENCES `users` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- TABEL LOG ANTRIAN (Tracking Status Antrian)
-- ==========================================
CREATE TABLE IF NOT EXISTS `log_antrian` (
    `id` INT(11) NOT NULL AUTO_INCREMENT,
    `pasien_id` INT(11) NOT NULL,
    `status_dari` VARCHAR(50),
    `status_ke` VARCHAR(50),
    `waktu_perubahan` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    INDEX `idx_pasien` (`pasien_id`),
    INDEX `idx_waktu_perubahan` (`waktu_perubahan`),
    CONSTRAINT `fk_log_antrian_pasien` FOREIGN KEY (`pasien_id`) REFERENCES `pasien` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ==========================================
-- INSERT DATA USER DEFAULT
-- ==========================================
INSERT INTO `users` (`username`, `password`, `nama`, `role`, `status`) VALUES
('admin', MD5('admin123'), 'Admin Rumah Sakit', 'admin', 'aktif'),
('loket1', MD5('loket123'), 'Petugas Loket 1', 'petugas_loket', 'aktif'),
('loket2', MD5('loket123'), 'Petugas Loket 2', 'petugas_loket', 'aktif'),
('dokter1', MD5('dokter123'), 'Dr. Budi Santoso', 'dokter', 'aktif'),
('dokter2', MD5('dokter123'), 'Dr. Siti Nurhaliza', 'dokter', 'aktif'),
('resep1', MD5('resep123'), 'Petugas Resep 1', 'petugas_resep', 'aktif'),
('resep2', MD5('resep123'), 'Petugas Resep 2', 'petugas_resep', 'aktif');

-- ==========================================
-- INSERT DATA PASIEN SAMPLE
-- ==========================================
INSERT INTO `pasien` (`no_pendaftaran`, `nama_pasien`, `no_hp`, `alamat`, `tanggal_lahir`, `jenis_kelamin`, `tanggal_daftar`, `jam_daftar`, `status`, `nomor_antrian`, `petugas_loket_id`) VALUES
('311024-001', 'Budi Rahmat', '081234567890', 'Jl. Merdeka No. 10, Jakarta', '1985-05-15', 'laki-laki', CURDATE(), '09:00:00', 'menunggu', 1, 2),
('311024-002', 'Siti Aminah', '081234567891', 'Jl. Ahmad Yani No. 5, Jakarta', '1990-08-20', 'perempuan', CURDATE(), '09:15:00', 'menunggu', 2, 2),
('311024-003', 'Ahmad Wijaya', '081234567892', 'Jl. Sudirman No. 15, Jakarta', '1980-03-10', 'laki-laki', CURDATE(), '09:30:00', 'menunggu', 3, 2);

-- ==========================================
-- INSERT DATA PEMERIKSAAN SAMPLE
-- ==========================================
INSERT INTO `pemeriksaan` (`pasien_id`, `dokter_id`, `keluhan`, `diagnosis`, `tanggal_periksa`, `jam_periksa`, `status`) VALUES
(1, 4, 'Demam tinggi dan batuk', 'Influenza', CURDATE(), '10:00:00', 'selesai'),
(2, 5, 'Sakit kepala', 'Migrain', CURDATE(), '10:30:00', 'selesai'),
(3, 4, 'Sakit perut', 'Gastritis', CURDATE(), '11:00:00', 'selesai');

-- ==========================================
-- INSERT DATA RESEP SAMPLE
-- ==========================================
INSERT INTO `resep` (`pemeriksaan_id`, `pasien_id`, `resep_obat`, `petugas_resep_id`, `tanggal_resep`, `jam_resep`, `status`) VALUES
(1, 1, 'Paracetamol 500mg x 3 / hari, Obat batuk sirup', 6, CURDATE(), '11:30:00', 'belum_diberikan'),
(2, 2, 'Aspirin 500mg x 2 / hari', 6, CURDATE(), '11:45:00', 'belum_diberikan'),
(3, 3, 'Antasida tablet x 3 / hari', 7, CURDATE(), '12:00:00', 'belum_diberikan');

-- ==========================================
-- Selesai
-- ==========================================

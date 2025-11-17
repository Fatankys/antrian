-- ==========================================
-- Script Menghapus Semua Data Pasien
-- ==========================================

-- Hapus data resep terlebih dahulu (karena ada foreign key)
DELETE FROM `resep` WHERE `pemeriksaan_id` IN (SELECT `id` FROM `pemeriksaan` WHERE `pasien_id` IN (SELECT `id` FROM `pasien`));

-- Hapus data log antrian
DELETE FROM `log_antrian` WHERE `pasien_id` IN (SELECT `id` FROM `pasien`);

-- Hapus data pemeriksaan
DELETE FROM `pemeriksaan` WHERE `pasien_id` IN (SELECT `id` FROM `pasien`);

-- Hapus data pasien
DELETE FROM `pasien`;

-- Reset auto increment untuk pasien
ALTER TABLE `pasien` AUTO_INCREMENT = 1;

-- Konfirmasi
SELECT COUNT(*) as total_pasien FROM `pasien`;
SELECT COUNT(*) as total_pemeriksaan FROM `pemeriksaan`;
SELECT COUNT(*) as total_resep FROM `resep`;

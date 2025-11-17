-- Script untuk menghapus semua data pasien (bukan structure)
-- Jalankan script ini setiap 24 jam untuk reset data

-- Hapus data dari log_antrian terlebih dahulu (dependency)
DELETE FROM log_antrian WHERE 1=1;

-- Hapus data dari resep
DELETE FROM resep WHERE 1=1;

-- Hapus data dari pemeriksaan
DELETE FROM pemeriksaan WHERE 1=1;

-- Hapus data dari pasien
DELETE FROM pasien WHERE 1=1;

-- Reset auto increment counter untuk pasien
ALTER TABLE pasien AUTO_INCREMENT = 1;
ALTER TABLE pemeriksaan AUTO_INCREMENT = 1;
ALTER TABLE resep AUTO_INCREMENT = 1;
ALTER TABLE log_antrian AUTO_INCREMENT = 1;

-- Konfirmasi bahwa data sudah direset
SELECT 'Data pasien telah berhasil direset!' as status,
       (SELECT COUNT(*) FROM pasien) as total_pasien,
       (SELECT COUNT(*) FROM pemeriksaan) as total_pemeriksaan,
       (SELECT COUNT(*) FROM resep) as total_resep;

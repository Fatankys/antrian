<?php
/**
 * Script untuk auto-reset data pasien setiap 24 jam
 * Tempat di file ini dan jalankan dengan CRON JOB
 * Contoh CRON: 0 0 * * * /usr/bin/php /path/to/api/auto_reset_daily.php
 */

require '../config.php';

// Set timezone
date_default_timezone_set('Asia/Jakarta');

// Function untuk clear data pasien
function clearPatientData($conn) {
    try {
        // Mulai transaction
        $conn->begin_transaction();
        
        // Hapus data dengan urutan yang benar (respek foreign key)
        $conn->query("DELETE FROM log_antrian");
        $conn->query("DELETE FROM resep");
        $conn->query("DELETE FROM pemeriksaan");
        $conn->query("DELETE FROM pasien");
        
        // Reset auto increment
        $conn->query("ALTER TABLE pasien AUTO_INCREMENT = 1");
        $conn->query("ALTER TABLE pemeriksaan AUTO_INCREMENT = 1");
        $conn->query("ALTER TABLE resep AUTO_INCREMENT = 1");
        $conn->query("ALTER TABLE log_antrian AUTO_INCREMENT = 1");
        
        // Commit transaction
        $conn->commit();
        
        // Log success
        logReset('SUCCESS', 'Data pasien berhasil direset');
        return true;
    } catch (Exception $e) {
        $conn->rollback();
        logReset('ERROR', $e->getMessage());
        return false;
    }
}

// Function untuk log reset activity
function logReset($status, $message) {
    $logFile = '../logs/reset_log.txt';
    
    // Buat folder logs jika belum ada
    if (!is_dir('../logs')) {
        mkdir('../logs', 0755, true);
    }
    
    $logMessage = "[" . date('Y-m-d H:i:s') . "] $status: $message\n";
    file_put_contents($logFile, $logMessage, FILE_APPEND);
}

// Jalankan reset
if (clearPatientData($conn)) {
    echo "SUCCESS: Data pasien telah direset pada " . date('Y-m-d H:i:s');
} else {
    echo "FAILED: Gagal melakukan reset data pasien";
}

$conn->close();
?>

<?php
/**
 * Helper function untuk mengelola sistem antrian
 * Includes reset otomatis nomor antrian setiap hari
 */

function resetAntrianHarian($conn) {
    $today = date('Y-m-d');
    
    // Check if reset for today already exists
    $check = $conn->query("SELECT id FROM reset_antrian WHERE tanggal = '$today'");
    
    if ($check->num_rows == 0) {
        // Reset belum dilakukan hari ini
        // Get highest nomor_antrian from yesterday or earlier
        $last_reset = $conn->query("SELECT MAX(nomor_antrian_terakhir) as max_no FROM reset_antrian");
        $last_data = $last_reset->fetch_assoc();
        $last_no = $last_data['max_no'] ?? 0;
        
        // Insert record untuk reset hari ini
        $conn->query("INSERT INTO reset_antrian (tanggal, nomor_antrian_terakhir) VALUES ('$today', 0)");
        
        // Archive pasien dari kemarin (move status if needed)
        // Data pasien lama tetap tersimpan, hanya nomor antrian baru mulai dari 1
        
        return true;
    }
    
    return false;
}

function getNextAntrianNumber($conn) {
    $today = date('Y-m-d');
    
    resetAntrianHarian($conn);
    
    // Get the next nomor antrian for today
    $count = $conn->query("SELECT COUNT(*) as total FROM pasien WHERE tanggal_daftar = '$today'");
    $result = $count->fetch_assoc();
    
    // Next number is count + 1
    $next_no = $result['total'] + 1;
    
    return $next_no;
}

function generateNoPendaftaran($conn) {
    $today = date('Y-m-d');
    $date_format = date('dmy');
    
    $no_urut = getNextAntrianNumber($conn);
    
    // Format: DDMMYY-NNN (e.g., 011025-001)
    $no_pendaftaran = $date_format . '-' . str_pad($no_urut, 3, '0', STR_PAD_LEFT);
    
    return array(
        'no_pendaftaran' => $no_pendaftaran,
        'nomor_antrian' => $no_urut
    );
}

function validateNoHPIndonesia($no_hp) {
    $no_hp = preg_replace('/[^0-9]/', '', $no_hp);
    
    if (strlen($no_hp) < 10) {
        return false;
    }
    
    // Allow Indonesian format: 08xx or +628xx
    if (strpos($no_hp, '62') === 0) {
        $no_hp = '0' . substr($no_hp, 2);
    }
    
    if (strpos($no_hp, '0') !== 0) {
        return false;
    }
    
    return $no_hp;
}
?>

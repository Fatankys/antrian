<?php
session_start();
require '../config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['pasien_id']) && isset($_POST['status'])) {
        // Update pasien status
        $pasien_id = intval($_POST['pasien_id']);
        $status = $conn->real_escape_string($_POST['status']);
        
        $query = "UPDATE pasien SET status = '$status' WHERE id = $pasien_id";
        
        if ($conn->query($query)) {
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Status pasien berhasil diperbarui']);
        } else {
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $conn->error]);
        }
    } elseif (isset($_POST['resep_id'])) {
        $resep_id = intval($_POST['resep_id']);
        $petugas_id = isset($_SESSION['user_id']) ? intval($_SESSION['user_id']) : 0;
        
        // Validasi petugas_id harus ada
        if ($petugas_id <= 0) {
            http_response_code(400);
            echo json_encode(['success' => false, 'error' => 'Session user tidak valid']);
            exit;
        }
        
        // Start transaction
        $conn->begin_transaction();
        
        try {
            // Update resep status dengan petugas yang valid
            $query = "UPDATE resep 
                     SET status = 'sudah_diberikan', 
                         petugas_resep_id = $petugas_id, 
                         tanggal_resep = CURDATE(), 
                         jam_resep = CURTIME() 
                     WHERE id = $resep_id";
            
            if (!$conn->query($query)) {
                throw new Exception("Error updating resep: " . $conn->error);
            }
            
            // Get pasien id to update status
            $result = $conn->query("SELECT pasien_id FROM resep WHERE id = $resep_id");
            if (!$result) {
                throw new Exception("Error getting pasien id: " . $conn->error);
            }
            
            $resep_data = $result->fetch_assoc();
            $pasien_id = $resep_data['pasien_id'];
            
            // Update pasien status
            $update_pasien = "UPDATE pasien SET status = 'resep_diterima' WHERE id = $pasien_id";
            if (!$conn->query($update_pasien)) {
                throw new Exception("Error updating pasien: " . $conn->error);
            }
            
            // Commit transaction
            $conn->commit();
            
            http_response_code(200);
            echo json_encode(['success' => true, 'message' => 'Resep berhasil diberikan']);
        } catch (Exception $e) {
            $conn->rollback();
            http_response_code(500);
            echo json_encode(['success' => false, 'error' => $e->getMessage()]);
        }
    } else {
        http_response_code(400);
        echo json_encode(['success' => false, 'error' => 'Parameter tidak lengkap']);
    }
} else {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method tidak diizinkan']);
}
?>

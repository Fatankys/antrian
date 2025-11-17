<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'petugas_loket') {
    header("Location: ../login.php");
    exit;
}

require '../config.php';
require '../includes/antrian_helper.php';

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama_pasien = trim($conn->real_escape_string($_POST['nama_pasien']));
    $no_hp = trim($_POST['no_hp'] ?? '');
    $alamat = trim($conn->real_escape_string($_POST['alamat'] ?? ''));
    $tanggal_lahir = $_POST['tanggal_lahir'] ?? NULL;
    $jenis_kelamin = $_POST['jenis_kelamin'] ?? NULL;
    
    // Validate nama_pasien
    if (empty($nama_pasien)) {
        $message = "✗ Nama pasien tidak boleh kosong";
    } else {
        // Validate dan format no_hp
        $no_hp_valid = validateNoHPIndonesia($no_hp);
        if (!$no_hp_valid) {
            $message = "✗ Nomor HP tidak valid (format: 08xx atau +628xx)";
        } else {
            $no_hp = $conn->real_escape_string($no_hp_valid);
            
            // Get nomor antrian dan no_pendaftaran
            $antrian_info = generateNoPendaftaran($conn);
            $no_pendaftaran = $antrian_info['no_pendaftaran'];
            $nomor_antrian = $antrian_info['nomor_antrian'];
            
            $tanggal_daftar = date('Y-m-d');
            $jam_daftar = date('H:i:s');
            $petugas_id = $_SESSION['user_id'];
            
            // Prepare jenis_kelamin
            $jenis_kelamin_val = ($jenis_kelamin && in_array($jenis_kelamin, ['laki-laki', 'perempuan'])) ? $conn->real_escape_string($jenis_kelamin) : NULL;
            
            // Prepare tanggal_lahir
            $tanggal_lahir_val = (strtotime($tanggal_lahir ?? '')) ? date('Y-m-d', strtotime($tanggal_lahir)) : NULL;
            
            // Check jika no_pendaftaran sudah ada (very rare case)
            $check = $conn->query("SELECT id FROM pasien WHERE no_pendaftaran = '$no_pendaftaran'");
            if ($check->num_rows > 0) {
                $message = "✗ Nomor pendaftaran sudah terdaftar, silakan coba lagi";
            } else {
                // Insert data pasien
                $query = "INSERT INTO pasien (no_pendaftaran, nama_pasien, no_hp, alamat, tanggal_lahir, jenis_kelamin, tanggal_daftar, jam_daftar, petugas_loket_id, nomor_antrian, status) 
                          VALUES ('$no_pendaftaran', '$nama_pasien', '$no_hp', '$alamat', " . ($tanggal_lahir_val ? "'$tanggal_lahir_val'" : "NULL") . ", " . ($jenis_kelamin_val ? "'$jenis_kelamin_val'" : "NULL") . ", '$tanggal_daftar', '$jam_daftar', $petugas_id, $nomor_antrian, 'menunggu')";
                
                if ($conn->query($query)) {
                    $message = "✓ Pasien berhasil didaftarkan! | No. Antrian: " . str_pad($nomor_antrian, 2, '0', STR_PAD_LEFT) . " | No. Pendaftaran: $no_pendaftaran";
                } else {
                    $message = "✗ Error: " . $conn->error;
                }
            }
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Daftar Antrian - Loket</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .header {
            margin-bottom: 30px;
        }
        
        .header a {
            color: #667eea;
            text-decoration: none;
            margin-bottom: 20px;
            display: inline-block;
        }
        
        .header h2 {
            color: #333;
            margin-top: 15px;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }
        
        .form-group input, .form-group textarea, .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: Arial;
        }
        
        .form-group textarea {
            resize: vertical;
            min-height: 80px;
        }
        
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }
        
        .btn {
            width: 100%;
            padding: 12px;
            background: #667eea;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: bold;
            font-size: 16px;
        }
        
        .btn:hover {
            background: #5568d3;
        }
        
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid;
        }
        
        .success {
            background: #d4edda;
            border-color: #28a745;
            color: #155724;
        }
        
        .error {
            background: #f8d7da;
            border-color: #dc3545;
            color: #721c24;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <a href="../dashboard.php">← Kembali</a>
            <h2>📋 Daftar Antrian Pasien Baru</h2>
        </div>
        
        <?php if($message) {
            $type = strpos($message, '✓') === 0 ? 'success' : 'error';
            echo "<div class='message $type'>$message</div>";
        } ?>
        
        <form method="POST">
            <div class="form-group">
                <label for="nama_pasien">Nama Pasien *</label>
                <input type="text" id="nama_pasien" name="nama_pasien" required>
            </div>
            
            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" placeholder="08xx atau +628xx">
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir">
                </div>
                <div class="form-group">
                    <label for="jenis_kelamin">Jenis Kelamin</label>
                    <select id="jenis_kelamin" name="jenis_kelamin">
                        <option value="">-- Pilih --</option>
                        <option value="laki-laki">Laki-laki</option>
                        <option value="perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
            
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat"></textarea>
            </div>
            
            <button type="submit" class="btn">Daftar Pasien</button>
        </form>
    </div>
</body>
</html>
